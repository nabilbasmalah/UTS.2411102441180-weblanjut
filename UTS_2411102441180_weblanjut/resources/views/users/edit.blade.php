@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="max-w-lg">
    <h1 class="text-2xl font-semibold mb-6">Edit Pengguna</h1>

    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" id="name" name="name" value="{{ $user->name }}" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ $user->email }}" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400">
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select id="role" name="role" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400">
                    <option value="">Pilih Role</option>
                    <option value="mahasiswa" {{ $user->role == 'mahasiswa' ? 'selected' : '' }}>mahasiswa</option>
                    <option value="dosen_pembimbing" {{ $user->role == 'dosen_pembimbing' ? 'selected' : ''
                        }}>dosen_pembimbing</option>
                    <option value="admin_prodi" {{ $user->role == 'admin_prodi' ? 'selected' : '' }}>admin_prodi
                    </option>
                    <option value="perusahaan_mitra" {{ $user->role == 'perusahaan_mitra' ? 'selected' : ''
                        }}>perusahaan_mitra</option>
                </select>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input type="password" id="password" name="password"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi
                    Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="bg-gray-800 text-white px-5 py-2 rounded text-sm hover:bg-gray-700 transition">Simpan</button>
                <a href="{{ route('users.index') }}" class="text-sm text-gray-500 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
