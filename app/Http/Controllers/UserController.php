<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin,user',
            'status' => 'required|in:Aktif,Nonaktif',
            'nip' => 'nullable|string|max:50|unique:users,nip',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jabatan' => 'nullable|string|max:150',
            'nama_instansi' => 'nullable|string|max:255',
            'alamat_instansi' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tanda_tangan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoProfil = null;
        $tandaTangan = null;

        if ($request->hasFile('foto_profil')) {
            $fotoProfil = $request->file('foto_profil')->store('foto_profil', 'public');
        }

        if ($request->hasFile('tanda_tangan')) {
            $tandaTangan = $request->file('tanda_tangan')->store('tanda_tangan', 'public');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
            'nip' => $request->nip,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jabatan' => $request->jabatan,
            'nama_instansi' => $request->nama_instansi,
            'alamat_instansi' => $request->alamat_instansi,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'foto_profil' => $fotoProfil,
            'tanda_tangan' => $tandaTangan,
        ]);

        return redirect()->route('user.index')->with('success', 'Data user berhasil ditambahkan.');
    }

        public function show($id)
    {
        $user = User::findOrFail($id);

        return view('user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:users,name,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
            'status' => 'required|in:Aktif,Nonaktif',
            'nip' => 'nullable|string|max:50|unique:users,nip,' . $user->id,
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jabatan' => 'nullable|string|max:150',
            'nama_instansi' => 'nullable|string|max:255',
            'alamat_instansi' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tanda_tangan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $user->foto_profil = $request->file('foto_profil')->store('foto_profil', 'public');
        }

        if ($request->hasFile('tanda_tangan')) {
            if ($user->tanda_tangan && Storage::disk('public')->exists($user->tanda_tangan)) {
                Storage::disk('public')->delete($user->tanda_tangan);
            }

            $user->tanda_tangan = $request->file('tanda_tangan')->store('tanda_tangan', 'public');
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = $request->status;
        $user->nip = $request->nip;
        $user->jenis_kelamin = $request->jenis_kelamin;
        $user->tempat_lahir = $request->tempat_lahir;
        $user->tanggal_lahir = $request->tanggal_lahir;
        $user->jabatan = $request->jabatan;
        $user->nama_instansi = $request->nama_instansi;
        $user->alamat_instansi = $request->alamat_instansi;
        $user->no_hp = $request->no_hp;
        $user->alamat = $request->alamat;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui.');
    }

        public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Data user berhasil dipindahkan ke Trash.');
    }

    public function trash()
    {
        $users = User::onlyTrashed()->latest()->get();

        return view('user.trash', compact('users'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $user->restore();

        return redirect()->route('user.trash')->with('success', 'Data user berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        if ($user->tanda_tangan && Storage::disk('public')->exists($user->tanda_tangan)) {
            Storage::disk('public')->delete($user->tanda_tangan);
        }

        $user->forceDelete();

        return redirect()->route('user.trash')->with('success', 'Data user berhasil dihapus permanen.');
    }
}