<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Unicité (member_id, annee) : une même année ne peut pas apparaître deux fois
     * pour un même membre, quel que soit le statut de la cotisation.
     */
    public function up(): void
    {
        $isSqlite = DB::getDriverName() === 'sqlite';

        if (! Schema::hasColumn('cotisation_details', 'member_id')) {
            Schema::table('cotisation_details', function (Blueprint $table) {
                $table->foreignId('member_id')->nullable()->after('cotisation_id')->constrained()->cascadeOnDelete();
            });

            if ($isSqlite) {
                DB::statement('
                    UPDATE cotisation_details
                    SET member_id = (
                        SELECT member_id FROM cotisations
                        WHERE cotisations.id = cotisation_details.cotisation_id
                    )
                ');
            } else {
                DB::statement('
                    UPDATE cotisation_details d
                    INNER JOIN cotisations c ON c.id = d.cotisation_id
                    SET d.member_id = c.member_id
                ');
            }

            // SQLite : ->change() NOT NULL exige doctrine/dbal — inutile en tests in-memory
            if (! $isSqlite) {
                Schema::table('cotisation_details', function (Blueprint $table) {
                    $table->foreignId('member_id')->nullable(false)->change();
                });
            }
        }

        // Supprimer les doublons (member_id, annee) en conservant la ligne avec le plus petit id
        if ($isSqlite) {
            DB::statement('
                DELETE FROM cotisation_details
                WHERE id NOT IN (
                    SELECT MIN(id) FROM cotisation_details GROUP BY member_id, annee
                )
            ');
        } else {
            DB::statement('
                DELETE d1 FROM cotisation_details d1
                INNER JOIN cotisation_details d2
                ON d1.member_id = d2.member_id AND d1.annee = d2.annee AND d1.id > d2.id
            ');
        }

        $indexName = 'cotisation_details_member_id_annee_unique';

        $indexExists = $isSqlite
            ? collect(DB::select("PRAGMA index_list(cotisation_details)"))->contains('name', $indexName)
            : (bool) DB::selectOne("
                SELECT 1 FROM information_schema.statistics
                WHERE table_schema = DATABASE() AND table_name = 'cotisation_details' AND index_name = ?
              ", [$indexName]);

        if (! $indexExists) {
            Schema::table('cotisation_details', function (Blueprint $table) {
                $table->unique(['member_id', 'annee']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotisation_details', function (Blueprint $table) {
            $table->dropUnique(['member_id', 'annee']);
            $table->dropForeign(['member_id']);
        });
    }
};
