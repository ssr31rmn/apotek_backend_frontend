<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /** Role admin untuk kedua apotek. */
    private const ROLE_ADMIN = ['admin_apotek_a', 'admin_apotek_b'];

    /** Role kasir untuk kedua apotek. */
    private const ROLE_KASIR = ['kasir_apotek_a', 'kasir_apotek_b'];

    public function index(Request $request): View
    {
        $users = User::query()->forUser($request->user());

        return view('admin.users.index', [
            'users' => (clone $users)->with('roles')->latest()->paginate(10),
            'totalUser' => (clone $users)->count(),
            'totalAdmin' => (clone $users)->role(self::ROLE_ADMIN)->count(),
            'totalKasir' => (clone $users)->role(self::ROLE_KASIR)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['apotek'] = $request->user()->apotek;
        $role = $this->namaRole($data['jabatan'], $data['apotek']);
        unset($data['jabatan']);

        $user = User::create($data);
        $user->syncRoles($role);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(Request $request, User $user): View
    {
        $user = User::query()->forUser($request->user())->findOrFail($user->getKey());

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $user = User::query()->forUser($request->user())->findOrFail($user->getKey());
        $data = $this->validated($request, $user);
        $data['apotek'] = $request->user()->apotek;
        $role = $this->namaRole($data['jabatan'], $data['apotek']);

        if (
            $user->isAdmin()
            && str_starts_with($role, 'kasir_')
            && User::query()->where('apotek', $user->apotek)->role(self::ROLE_ADMIN)->count() <= 1
        ) {
            return back()->withInput()->with('error', 'Admin terakhir apotek tidak dapat diturunkan perannya.');
        }

        unset($data['jabatan']);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);
        $user->syncRoles($role);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $user = User::query()->forUser($request->user())->findOrFail($user->getKey());

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if (
            $user->isAdmin()
            && User::query()->where('apotek', $request->user()->apotek)->role(self::ROLE_ADMIN)->count() <= 1
        ) {
            return back()->with('error', 'Admin terakhir apotek tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->getKey())],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'apotek' => ['required', Rule::in(['Apotek A', 'Apotek B'])],
            'jabatan' => ['required', Rule::in(['admin', 'kasir'])],
        ]);
    }

    /**
     * Gabungkan jabatan dan apotek menjadi nama role, misalnya "kasir_apotek_b".
     */
    private function namaRole(string $jabatan, string $apotek): string
    {
        return $jabatan.'_apotek_'.strtolower(str_replace('Apotek ', '', $apotek));
    }
}
