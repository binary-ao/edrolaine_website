<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Sincroniza o catálogo de permissões (config/permissions.php) e cria os perfis iniciais.
 * Perfis já existentes não têm as permissões alteradas (podem ter sido ajustadas no CMS).
 */
class AccessControlSeeder extends Seeder
{
    public function run(): void
    {
        $order = 0;
        foreach (config('permissions.permissions') as $group => $permissions) {
            foreach ($permissions as $key => $label) {
                Permission::updateOrCreate(['key' => $key], ['label' => $label, 'group' => $group, 'sort_order' => $order++]);
            }
        }

        foreach (config('permissions.roles') as $slug => $definition) {
            $role = Role::firstOrNew(['slug' => $slug]);
            $isNew = ! $role->exists;
            $role->fill(['name' => $definition['name'], 'description' => $definition['description'], 'is_system' => true])->save();

            if ($isNew && is_array($definition['permissions'])) {
                $role->permissions()->sync(Permission::whereIn('key', $definition['permissions'])->pluck('id'));
            }
        }
    }
}
