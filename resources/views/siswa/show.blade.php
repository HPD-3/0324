@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-red-50">
    <div class="w-full max-w-xl bg-white p-8 rounded-3xl shadow-2xl border border-red-200">
        <h1 class="text-2xl font-extrabold text-red-700 mb-8 text-center tracking-wide">Detail Siswa</h1>

        <div class="divide-y divide-red-200">
            <div class="flex items-center py-4">
                <span class="w-40 font-semibold text-red-800">NISN</span>
                <span class="ml-4 text-gray-900">{{ $siswa->nisn }}</span>
            </div>
            <div class="flex items-center py-4">
                <span class="w-40 font-semibold text-red-800">Nama Lengkap</span>
                <span class="ml-4 text-gray-900">{{ $siswa->nama_lengkap }}</span>
            </div>
            <div class="flex items-center py-4">
                <span class="w-40 font-semibold text-red-800">Tempat Lahir</span>
                <span class="ml-4 text-gray-900">{{ $siswa->tempat_lahir }}</span>
            </div>
            <div class="flex items-center py-4">
                <span class="w-40 font-semibold text-red-800">Tanggal Lahir</span>
                <span class="ml-4 text-gray-900">{{ $siswa->tanggal_lahir }}</span>
            </div>
            <div class="flex items-center py-4">
                <span class="w-40 font-semibold text-red-800">Alamat</span>
                <span class="ml-4 text-gray-900">{{ $siswa->alamat }}</span>
            </div>
            <div class="flex items-center py-4">
                <span class="w-40 font-semibold text-red-800">Jurusan</span>
                <span class="ml-4 text-gray-900">{{ $siswa->jurusan }}</span>
            </div>
            <div class="flex items-center py-4">
                <span class="w-40 font-semibold text-red-800">Angkatan</span>
                <span class="ml-4 text-gray-900">{{ $siswa->angkatan }}</span>
            </div>
            <div class="flex items-center py-4">
                <span class="w-40 font-semibold text-red-800">No HP</span>
                <span class="ml-4 text-gray-900">{{ $siswa->no_hp }}</span>
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <a href="{{ route('siswa.index') }}" 
               class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-xl shadow-lg font-semibold transition duration-150">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
