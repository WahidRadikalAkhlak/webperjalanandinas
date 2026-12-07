<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function authorizeAccess(): void
    {
        if (!in_array(Auth::user()->role, ['admin', 'ppk', 'bendahara'])) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman Manajemen User.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeAccess();

        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('unit_kerja', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderByRaw("FIELD(role, 'admin', 'ppk', 'bendahara')")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total'     => User::count(),
            'admin'     => User::where('role', 'admin')->count(),
            'ppk'       => User::where('role', 'ppk')->count(),
            'bendahara' => User::where('role', 'bendahara')->count(),
        ];

        $employees = Employee::orderBy('name')
            ->get(['id', 'nip', 'name', 'gelar', 'golongan', 'jabatan', 'unit_kerja']);

        return view('users.index', compact('users', 'stats', 'employees'));
    }

    public function store(Request $request)
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'nip'        => ['required', 'string', 'max:50', 'unique:users,nip'],
            'name'       => ['required', 'string', 'max:255'],
            'gelar'      => ['nullable', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:6', 'confirmed'],
            'jabatan'    => ['nullable', 'string', 'max:255'],
            'golongan'   => ['nullable', 'string', 'max:100'],
            'unit_kerja' => ['nullable', 'string', 'max:255'],
            'role'       => ['required', Rule::in(['admin', 'ppk', 'bendahara'])],
        ], [
            'nip.unique'         => 'NIP tersebut sudah terdaftar pada akun lain.',
            'email.unique'       => 'Email tersebut sudah digunakan oleh akun lain.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', "Akun pengguna {$validated['name']} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'nip'        => ['required', 'string', 'max:50', Rule::unique('users', 'nip')->ignore($user->id)],
            'name'       => ['required', 'string', 'max:255'],
            'gelar'      => ['nullable', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password'   => ['nullable', 'string', 'min:6', 'confirmed'],
            'jabatan'    => ['nullable', 'string', 'max:255'],
            'golongan'   => ['nullable', 'string', 'max:100'],
            'unit_kerja' => ['nullable', 'string', 'max:255'],
            'role'       => ['required', Rule::in(['admin', 'ppk', 'bendahara'])],
        ], [
            'nip.unique'         => 'NIP tersebut sudah terdaftar pada akun lain.',
            'email.unique'       => 'Email tersebut sudah digunakan oleh akun lain.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== $user->role) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun yang sedang digunakan.');
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        $this->authorizeAccess();

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->trips()->exists()) {
            return back()->with('error', "Akun {$user->name} tidak dapat dihapus karena masih memiliki riwayat pengajuan perjalanan dinas.");
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', "Akun pengguna {$name} berhasil dihapus.");
    }
}
