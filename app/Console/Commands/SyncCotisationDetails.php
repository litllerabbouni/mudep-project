<?php

namespace App\Console\Commands;

use App\Models\Cotisation;
use Illuminate\Console\Command;

class SyncCotisationDetails extends Command
{
    protected $signature = 'cotisations:sync-details {--dry-run : Afficher sans modifier}';

    protected $description = 'Remplit la table cotisation_details pour les cotisations qui n\'ont pas encore de détails (après migration).';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $query = Cotisation::whereDoesntHave('details');
        $count = $query->count();
        if ($count === 0) {
            $this->info('Aucune cotisation à synchroniser.');
            return 0;
        }
        if ($dryRun) {
            $this->info("Mode dry-run : {$count} cotisation(s) seraient synchronisées.");
            return 0;
        }
        $bar = $this->output->createProgressBar($count);
        $bar->start();
        $query->chunk(100, function ($cotisations) use ($bar) {
            foreach ($cotisations as $cotisation) {
                $cotisation->syncDetails();
                $bar->advance();
            }
        });
        $bar->finish();
        $this->newLine();
        $this->info("{$count} cotisation(s) synchronisées.");
        return 0;
    }
}
