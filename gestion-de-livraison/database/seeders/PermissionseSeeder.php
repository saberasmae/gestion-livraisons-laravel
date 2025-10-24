<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class PermissionseSeeder extends Seeder
{
    public function run()
    {
        // Nettoie le cache Spatie au début pour éviter les conflits
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Définition de toutes les permissions utilisées dans l’application
        $permissions = [
            // Gestion des rôles et utilisateurs
            'role-list', 'role-show', 'role-create', 'role-edit', 'role-delete',
            'user-list', 'user-show', 'user-create', 'user-edit', 'user-delete',

            // Gestion des livraisons
            'livraison-list', 'livraison-show', 'livraison-create', 'livraison-edit', 'livraison-delete',

            // Gestion des coliers
            'colier-list', 'colier-show', 'colier-create', 'colier-edit', 'colier-delete',

            // Gestion des factures
            'facture-list', 'facture-show', 'facture-create', 'facture-edit', 'facture-delete',

            // Gestion des clients 
            'client-list', 'client-show', 'client-create', 'client-edit', 'client-delete',

            // Gestion des poids et tarifs 
            'poids-tarif-list', 'poids-tarif-show', 'poids-tarif-create', 'poids-tarif-edit', 'poids-tarif-delete',

            // Gestion des moyens de transport
            'moyn-transp-list', 'moyn-transp-show', 'moyn-transp-create', 'moyn-transp-edit', 'moyn-transp-delete',

            // Gestion des statuts de coliers 
            'statut-colier-list', 'statut-colier-show', 'statut-colier-create', 'statut-colier-edit', 'statut-colier-delete',
        ];

        // Crée toutes les permissions si elles n'existent pas déjà
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Création des rôles Admin et Livreur
        $adminRole   = Role::firstOrCreate(['name' => 'Admin']);
        $livreurRole = Role::firstOrCreate(['name' => 'Livreur']);

        // Donne toutes les permissions à l'Admin
        $adminRole->syncPermissions(Permission::all());

        // Permissions spécifiques au Livreur (accès limité)
        $livreurRole->syncPermissions([
            'livraison-list', 'livraison-show',
            'colier-list', 'colier-show',
            'poids-tarif-list',
            'moyn-transp-list',
            'client-list', 'client-show',
            'statut-colier-list', 'statut-colier-show', 'statut-colier-edit',
        ]);

        // Création d'un utilisateur Admin par défaut
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Saber Asma',
                'password' => Hash::make('123456'),
                'telephone' => '0600000000',
                'CNI' => 'AA123456',
                'adresse' => 'Siège',
                'jour_de_repos' => 'Dimanche',
                'horaire_de_travail' => '9h-18h'
            ]
        );
        if (!$adminUser->hasRole('Admin')) {
            $adminUser->assignRole('Admin');
        }

        // Création d'un utilisateur Livreur par défaut
        $livreurUser = User::firstOrCreate(
            ['email' => 'livreur@gmail.com'],
            [
                'name' => 'Livreur',
                'password' => Hash::make('123456'),
                'telephone' => '0611111111',
                'CNI' => 'BB654321',
                'adresse' => 'Zone 1',
                'jour_de_repos' => 'Samedi',
                'horaire_de_travail' => '8h-16h'
            ]
        );
        if (!$livreurUser->hasRole('Livreur')) {
            $livreurUser->assignRole('Livreur');
        }

        $livreurUser = User::firstOrCreate(
    ['email' => 'soufiane@gmail.com'],
    [
        'name' => 'soufiane',
        'password' => Hash::make('123456'), // mets un mot de passe sécurisé
        'telephone' => '067755438',
        'CNI' => 'JC682446',
        'adresse' => 'Casablanca',
        'jour_de_repos' => 'Dimanche',
        'horaire_de_travail' => '9h-18h',
    ]
);

if (!$livreurUser->hasRole('Livreur')) {
    $livreurUser->assignRole('Livreur');
}

        // Nettoie le cache à la fin pour que les rôles/permissions soient actifs immédiatement
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
