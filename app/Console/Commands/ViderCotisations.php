<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ViderCotisations extends Command
{
    protected $signature = 'cotisations:vider {--force : Sans demande de confirmation}';

    protected $description = 'Vide les tables cotisation_details et cotisations.';

    public function handle(): int
    {
        if (! $this->option('force')) {
            if (! $this->confirm('Vider toutes les cotisations et leurs détails ? Cette action est irréversible.')) {
                $this->info('Annulé.');
                return 0;
            }
        }

        Schema::disableForeignKeyConstraints();

        $detailsCount = DB::table('cotisation_details')->count();
        $cotisationsCount = DB::table('cotisations')->count();

        DB::table('cotisation_details')->truncate();
        DB::table('cotisations')->truncate();

        Schema::enableForeignKeyConstraints();

        $this->info("Tables vidées : {$detailsCount} détail(s) et {$cotisationsCount} cotisation(s) supprimés.");

        return 0;
    }
}
