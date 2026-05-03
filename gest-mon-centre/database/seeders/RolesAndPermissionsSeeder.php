<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Center;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder pour les rôles et permissions
 */
class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser les rôles et permissions en cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Création des permissions
        $permissions = [
            // Gestion des membres
            'manage members',
            'view members',
            'create members',
            'edit members',
            'delete members',
            
            // Gestion des abonnements
            'manage subscriptions',
            'view subscriptions',
            'create subscriptions',
            'edit subscriptions',
            'delete subscriptions',
            
            // Gestion des séances
            'manage sessions',
            'view sessions',
            'create sessions',
            'edit sessions',
            'delete sessions',
            'register to sessions',
            
            // Gestion des salles
            'manage rooms',
            'view rooms',
            'create rooms',
            'edit rooms',
            'delete rooms',
            
            // Facturation
            'manage billing',
            'view invoices',
            'create invoices',
            'edit invoices',
            'delete invoices',
            'process payments',
            
            // Rapports et statistiques
            'view reports',
            'export data',
            
            // Paramètres
            'manage settings',
            'manage centers',
            'manage users',
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Création des rôles
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $employee = Role::firstOrCreate(['name' => 'employee']);
        $member = Role::firstOrCreate(['name' => 'member']);

        // Attribution des permissions au Super Admin (toutes les permissions)
        $superAdmin->givePermissionTo(Permission::all());

        // Attribution des permissions au Gérant
        $manager->givePermissionTo([
            'manage members',
            'view members',
            'create members',
            'edit members',
            'manage subscriptions',
            'view subscriptions',
            'create subscriptions',
            'edit subscriptions',
            'manage sessions',
            'view sessions',
            'create sessions',
            'edit sessions',
            'manage rooms',
            'view rooms',
            'manage billing',
            'view invoices',
            'create invoices',
            'process payments',
            'view reports',
            'export data',
        ]);

        // Attribution des permissions à l'Employé
        $employee->givePermissionTo([
            'view members',
            'view subscriptions',
            'view sessions',
            'register to sessions',
            'view rooms',
            'view invoices',
            'process payments',
        ]);

        // Attribution des permissions au Membre (client)
        $member->givePermissionTo([
            'register to sessions',
        ]);

        // Création du Super Admin par défaut
        $center = Center::first();
        
        $admin = User::firstOrCreate(
            ['email' => 'admin@gestmoncentre.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'center_id' => $center?->id,
                'email_verified_at' => now(),
            ]
        );
        
        $admin->assignRole('super-admin');

        $this->command->info('Rôles et permissions créés avec succès !');
        $this->command->info('Super Admin créé : admin@gestmoncentre.com / password');
    }
}
