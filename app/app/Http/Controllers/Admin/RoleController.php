<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Perfis e permissões. O Super Administrador tem sempre acesso total e não é editável. */
class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', ['roles' => Role::withCount(['users', 'permissions'])->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.roles.form', ['role' => new Role, 'groups' => $this->groups()]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $role = Role::create([
            'name' => $data['name'], 'description' => $data['description'] ?? null,
            'slug' => $this->uniqueSlug($data['name']), 'is_system' => false,
        ]);
        $role->permissions()->sync(Permission::whereIn('key', $data['permissions'] ?? [])->pluck('id'));
        ActivityLogger::log('created', "Criou o perfil «{$role->name}»", $role);

        return redirect()->route('admin.roles.index')->with('success', 'Perfil criado.');
    }

    public function edit(Role $role): View
    {
        abort_if($role->isSuperAdmin(), 403, 'O perfil Super Administrador não pode ser alterado.');

        return view('admin.roles.form', ['role' => $role->load('permissions'), 'groups' => $this->groups()]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        abort_if($role->isSuperAdmin(), 403);
        $data = $request->validated();
        $role->update(['name' => $data['name'], 'description' => $data['description'] ?? null]);
        $role->permissions()->sync(Permission::whereIn('key', $data['permissions'] ?? [])->pluck('id'));
        ActivityLogger::log('updated', "Editou as permissões do perfil «{$role->name}»", $role);

        return redirect()->route('admin.roles.index')->with('success', 'Perfil guardado.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_system || $role->isSuperAdmin()) {
            return back()->with('error', 'Os perfis de sistema não podem ser eliminados.');
        }
        if ($role->users()->exists()) {
            return back()->with('error', 'Este perfil tem utilizadores associados. Atribua-lhes outro perfil antes de o eliminar.');
        }
        $role->permissions()->detach();
        $role->delete();
        ActivityLogger::log('deleted', "Eliminou o perfil «{$role->name}»");

        return redirect()->route('admin.roles.index')->with('success', 'Perfil eliminado.');
    }

    private function groups()
    {
        return Permission::orderBy('sort_order')->get()->groupBy('group');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'perfil';
        $slug = $base;
        for ($i = 2; Role::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
