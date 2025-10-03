@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-transparent">
    <div class="w-full max-w-xl bg-white/90 shadow-2xl rounded-2xl border-2 border-red-600 p-0 overflow-hidden">
        <div class="bg-red-700 py-6 px-8">
            <h1 class="text-3xl font-extrabold text-white tracking-wide text-center">
                Formulir Siswa Baru
            </h1>
        </div>
        <form action="{{ route('siswa.store') }}" method="POST" class="px-8 py-8 space-y-6">
            @csrf
            <div class="flex flex-col gap-2">
                <label for="nisn" class="text-red-800 font-semibold">NISN</label>
                <input type="text" name="nisn" id="nisn"
                    class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                    placeholder="Masukkan NISN" required>
            </div>
            <div class="flex flex-col gap-2">
                <label for="nama_lengkap" class="text-red-800 font-semibold">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap"
                    class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                    placeholder="Masukkan Nama Lengkap" required>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="tempat_lahir" class="text-red-800 font-semibold">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                        class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                        placeholder="Masukkan Tempat Lahir">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="tanggal_lahir" class="text-red-800 font-semibold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                        class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50">
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="alamat" class="text-red-800 font-semibold">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2"
                    class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                    placeholder="Masukkan Alamat"></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="jurusan" class="text-red-800 font-semibold">Jurusan</label>
                    <input type="text" name="jurusan" id="jurusan"
                        class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                        placeholder="Masukkan Jurusan">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="angkatan" class="text-red-800 font-semibold">Angkatan</label>
                    <input type="text" name="angkatan" id="angkatan"
                        class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                        placeholder="Masukkan Angkatan">
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="no_hp" class="text-red-800 font-semibold">No HP</label>
                <input type="text" name="no_hp" id="no_hp"
                    class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                    placeholder="Masukkan Nomor HP">
            </div>
            <div class="flex justify-between items-center pt-6">
                <a href="{{ route('siswa.index') }}"
                    class="inline-block px-5 py-2 rounded-md border-2 border-red-500 text-red-700 font-semibold bg-white hover:bg-red-50 hover:text-red-900 transition">
                    &#8592; Kembali
                </a>
                <button type="submit"
                    class="inline-block px-8 py-2 rounded-md bg-gradient-to-r from-red-600 to-red-500 text-white font-bold shadow-lg hover:from-red-700 hover:to-red-600 transition">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
