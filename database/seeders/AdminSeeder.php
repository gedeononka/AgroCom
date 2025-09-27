<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Vérifier si le rôle admin existe
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);

        // Créer l'utilisateur admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@agriecom.com'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('admin123'), // mot de passe par défaut
                'telephone' => '0000000000',
            ]
        );

        // Attribuer le rôle admin
        if(!$admin->hasRole('admin')) {
            $admin->assignRole($roleAdmin);
        }

        $this->command->info('Admin créé avec succès : admin@agriecom.com / admin123');
    }
}
