<?php

namespace Database\Seeders;

use App\Models\Famille;
use App\Models\Member;
use App\Models\MemberCategory;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Crée le compte admin et assigne le rôle Spatie « administrateur-general » (créé par les migrations).
     * Exécuter après : RegionSeeder, VilleSeeder, FamilleSeeder, MemberCategorySeeder, et migrations Spatie.
     */
    public function run(): void
    {
        $ville = Ville::first();
        $famille = Famille::first();
        $category = MemberCategory::first();

        if (! $ville || ! $famille || ! $category) {
            $this->command->error('Exécutez d\'abord : RegionSeeder, VilleSeeder, FamilleSeeder, MemberCategorySeeder');
            return;
        }

        $email = env('ADMIN_EMAIL', config('app.admin_email', 'admin@mudep.ci'));
        $password = env('ADMIN_PASSWORD', 'password');

        $user = User::where('email', $email)->first();

        if ($user) {
            $this->command->info("Un utilisateur avec l'email {$email} existe déjà.");
            return;
        }

        // Fiche membre pour l'admin (obligatoire : 1 User = 1 Member)
        $member = Member::create([
            'registration_number' => 'MUDEP-ADMIN-001',
            'lastname' => 'Administrateur',
            'firstname' => 'MUDEP',
            'phone' => '0000000000',
            'email' => $email,
            'ville_id' => $ville->id,
            'famille_id' => $famille->id,
            'category_id' => $category->id,
            'status' => 'approved',
            'adhesion_validated_at' => now(),
        ]);

        $user = User::create([
            'name' => 'Admin MUDEP',
            'email' => $email,
            'password' => Hash::make($password),
            'member_id' => $member->id,
            'is_active' => true,
        ]);

        $roleAdmin = Role::query()
            ->where('name', 'administrateur-general')
            ->where('guard_name', 'web')
            ->first();

        if (! $roleAdmin) {
            $this->command->error('Rôle « administrateur-general » introuvable. Exécutez les migrations (tables permissions Spatie + seed des rôles).');

            return;
        }

        $user->assignRole($roleAdmin);

        $this->command->info("Compte admin créé : {$email} / {$password}");
        $this->command->warn('Changez le mot de passe après la première connexion.');
    }
}
