<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::with('role')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['is_active' => true, 'role_id' => Role::where('slug', 'editor')->value('id')]),
            'roles' => $this->roles(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($this->assigningSuperAdmin($request, (int) $data['role_id'])) {
            return back()->withInput()->with('error', 'Só um Super Administrador pode atribuir o perfil Super Administrador.');
        }
        $user = User::create($data);
        ActivityLogger::log('created', "Criou o utilizador {$user->email} ({$user->roleLabel()})", $user);

        return redirect()->route('admin.users.index')->with('success', 'Utilizador criado.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user, 'roles' => $this->roles()]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($this->assigningSuperAdmin($request, (int) $data['role_id']) || ($user->isSuperAdmin() && ! $request->user()->isSuperAdmin())) {
            return back()->withInput()->with('error', 'Só um Super Administrador pode gerir contas de Super Administrador.');
        }
        if ($response = $this->guardLastSuperAdmin($request, $user, $data)) {
            return $response;
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        // Desactivar ou mudar a password termina as sessões abertas desse utilizador.
        if (! $user->is_active || isset($data['password'])) {
            DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        }

        ActivityLogger::log('updated', "Editou o utilizador {$user->email}", $user);

        return redirect()->route('admin.users.index')->with('success', 'Utilizador actualizado.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Não pode eliminar a sua própria conta.');
        }
        if ($user->isSuperAdmin() && ! $request->user()->isSuperAdmin()) {
            return back()->with('error', 'Só um Super Administrador pode eliminar outro Super Administrador.');
        }
        if ($user->isSuperAdmin() && $this->activeSuperAdmins() <= 1) {
            return back()->with('error', 'Tem de existir pelo menos um Super Administrador activo.');
        }

        $user->delete();
        ActivityLogger::log('deleted', "Eliminou o utilizador {$user->email}");

        return redirect()->route('admin.users.index')->with('success', 'Utilizador eliminado.');
    }

    private function roles(): array
    {
        return Role::orderBy('id')->pluck('name', 'id')->all();
    }

    private function assigningSuperAdmin(Request $request, int $roleId): bool
    {
        return (bool) Role::find($roleId)?->isSuperAdmin() && ! $request->user()->isSuperAdmin();
    }

    private function activeSuperAdmins(): int
    {
        return User::where('is_active', true)->whereHas('role', fn ($q) => $q->where('slug', config('permissions.super_admin_role')))->count();
    }

    /** Impede que o sistema fique sem Super Administradores activos. */
    private function guardLastSuperAdmin(Request $request, User $user, array $data): ?RedirectResponse
    {
        $losing = $user->isSuperAdmin() && (! Role::find($data['role_id'])?->isSuperAdmin() || ! $data['is_active']);
        if (! $losing) {
            return null;
        }
        if ($user->id === $request->user()->id) {
            return back()->withInput()->with('error', 'Não pode retirar o seu próprio acesso de Super Administrador.');
        }
        if ($this->activeSuperAdmins() <= 1) {
            return back()->withInput()->with('error', 'Tem de existir pelo menos um Super Administrador activo.');
        }

        return null;
    }
}
