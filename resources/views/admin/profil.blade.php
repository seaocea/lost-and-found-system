@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page_title', 'Profil Saya')

@section('content')
<div class="max-w-2xl mx-auto fade-in-up">
    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4">
        {{ session('error') }}
    </div>
    @endif

    <!-- Informasi Profil - SEMUA BISA DIEDIT -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="font-semibold text-lg text-gray-800 mb-4 pb-2 border-b">Informasi Profil</h3>
        <form method="POST" action="{{ route('admin.update.profil') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $admin->nama }}" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Identitas (ID, NIM, NIP)</label>
                <input type="text" name="nim_nip" value="{{ $admin->nim_nip ?? '' }}" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-400 mt-1">Isi Nomor Identitas jika Anda memiliki</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                <input type="text" value="Administrator" class="w-full border border-gray-200 rounded-lg p-2.5 bg-gray-50 text-gray-500" disabled>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP</label>
                <input type="text" name="nomor_hp" value="{{ $admin->nomor_hp }}" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ $admin->email ?? '' }}" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" placeholder="Masukkan email (opsional)">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Akun</label>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">{{ ucfirst($admin->status) }}</span>
                </div>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200">
                Update Profil
            </button>
        </form>
    </div>

    <!-- Ganti Password -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-lg text-gray-800 mb-4 pb-2 border-b">Ganti Password</h3>
        <form method="POST" action="{{ route('admin.update.password') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                <input type="password" name="password_lama" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                <input type="password" name="password_baru" maxlength="8" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
                <p class="text-xs text-gray-400 mt-1">Maksimal 8 karakter</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi_password" maxlength="8" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
            </div>
            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200">
                Ganti Password
            </button>
        </form>
    </div>
</div>
@endsection