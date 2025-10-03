@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-red-900 via-red-700 to-red-500 p-6">
    <div class="w-full max-w-xl bg-white/90 shadow-2xl rounded-2xl border-2 border-red-600 p-0 overflow-hidden">
        <div class="bg-red-700 py-6 px-8">
            <h1 class="text-3xl font-extrabold text-white tracking-wide text-center">
                {{ isset($siswa) ? 'Edit Data Siswa' : 'Tambah Data Siswa' }}
            </h1>
        </div>
        <form action="{{ isset($siswa) ? route('siswa.update', $siswa->id) : route('siswa.store') }}" 
              method="POST" 
              class="px-8 py-8 space-y-6">
            @csrf
            @if(isset($siswa)) @method('PUT') @endif

            <div class="flex flex-col gap-2">
                <label for="nisn" class="text-red-800 font-semibold">NISN</label>
                <input type="text" name="nisn" id="nisn"
                    value="{{ old('nisn', $siswa->nisn ?? '') }}"
                    class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                    placeholder="Masukkan NISN" required>
            </div>
            <div class="flex flex-col gap-2">
                <label for="nama_lengkap" class="text-red-800 font-semibold">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap"
                    value="{{ old('nama_lengkap', $siswa->nama_lengkap ?? '') }}"
                    class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                    placeholder="Masukkan Nama Lengkap" required>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="tempat_lahir" class="text-red-800 font-semibold">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                        value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}"
                        class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                        placeholder="Masukkan Tempat Lahir">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="tanggal_lahir" class="text-red-800 font-semibold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                        value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ?? '') }}"
                        class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50">
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="alamat" class="text-red-800 font-semibold">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2"
                    class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                    placeholder="Masukkan Alamat">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="jurusan" class="text-red-800 font-semibold">Jurusan</label>
                    <input type="text" name="jurusan" id="jurusan"
                        value="{{ old('jurusan', $siswa->jurusan ?? '') }}"
                        class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                        placeholder="Masukkan Jurusan">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="angkatan" class="text-red-800 font-semibold">Angkatan</label>
                    <input type="text" name="angkatan" id="angkatan"
                        value="{{ old('angkatan', $siswa->angkatan ?? '') }}"
                        class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                        placeholder="Masukkan Angkatan">
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="no_hp" class="text-red-800 font-semibold">No HP</label>
                <input type="text" name="no_hp" id="no_hp"
                    value="{{ old('no_hp', $siswa->no_hp ?? '') }}"
                    class="rounded-md border-2 border-red-400 focus:border-red-700 focus:ring-2 focus:ring-red-200 px-4 py-2 text-gray-900 bg-red-50 placeholder-red-300"
                    placeholder="Masukkan Nomor HP">
            </div>
            <div class="flex justify-between items-center pt-6">
                <a href="{{ route('siswa.index') }}"
                    class="inline-block px-5 py-2 rounded-md border-2 border-red-500 text-red-700 font-semibold bg-white hover:bg-red-50 hover:text-red-900 transition">
                    &#8592; Kembali
                </a>
                <button type="submit"
                    class="inline-block px-6 py-2 rounded-md bg-red-700 text-white font-bold border-2 border-red-800 shadow hover:bg-red-800 hover:border-black transition">
                    {{ isset($siswa) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
