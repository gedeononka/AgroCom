<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Créer les rôles
        $roles = ['admin', 'producteur', 'acheteur'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        
}
}
