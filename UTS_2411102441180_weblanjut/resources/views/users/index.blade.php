@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Daftar Pengguna</h1>

<a href="{{ route('users.create') }}"
    class="bg-gray-800 text-white text-sm px-4 py-2 rounded hover:bg-gray-700 transition">
    + Tambah Pengguna
</a>

@if (session('success'))
<div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden mt-2">
    <table class="w-full text-sm ">
        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-3 text-left">ID</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Role</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach ($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-500">{{ $user->id }}</td>
                <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                <td class="px-4 py-3">
                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">{{ $user->role }}</span>
                </td>
                <td class="px-4 py-3 flex items-center gap-3">
                    <a href="{{ route('users.edit', $user->id) }}"
                        class="text-blue-600 hover:underline text-sm">Edit</a>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')"
                            class="text-red-500 hover:underline text-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
