@extends('layouts.app')

@section('content')
<div class="w-full max-w-6xl mx-auto bg-gradient-to-br from-red-900 via-red-700 to-red-500 p-10 rounded-3xl shadow-2xl border-2 border-red-800 mt-8">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <h1 class="text-3xl font-extrabold text-white tracking-wide mb-4 md:mb-0 drop-shadow-lg">
            <span class="inline-block border-b-4 border-white pb-1">Daftar Siswa</span>
        </h1>
        <a href="{{ route('siswa.create') }}"
           class="inline-block bg-white text-red-800 font-bold px-6 py-2 rounded-full shadow-lg hover:bg-red-100 hover:text-red-900 transition">
            + Tambah Siswa
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-600/90 text-white px-4 py-3 rounded-xl mb-6 border-l-8 border-green-900 shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-2xl shadow-lg bg-red">
        <table class="w-full text-base text-red-900" id="myTable">
            <thead>
                <tr class="bg-red-800 text-white">
                    <th class="px-5 py-3 text-left font-semibold">NISN</th>
                    <th class="px-5 py-3 text-left font-semibold">Nama</th>
                    <th class="px-5 py-3 text-left font-semibold">Jurusan</th>
                    <th class="px-5 py-3 text-left font-semibold">Angkatan</th>
                    <th class="px-5 py-3 text-left font-semibold">No HP</th>
                    <th class="px-5 py-3 text-left font-semibold">Alamat</th>
                    <th class="px-5 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $siswa)
                <tr class="even:bg-red-100/60 odd:bg-white hover:bg-red-200/80 transition">
                    <td class="px-5 py-3 border-b border-red-200">{{ $siswa->nisn }}</td>
                    <td class="px-5 py-3 border-b border-red-200">{{ $siswa->nama_lengkap }}</td>
                    <td class="px-5 py-3 border-b border-red-200">{{ $siswa->jurusan }}</td>
                    <td class="px-5 py-3 border-b border-red-200">{{ $siswa->angkatan }}</td>
                    <td class="px-5 py-3 border-b border-red-200">{{ $siswa->no_hp }}</td>
                    <td class="px-5 py-3 border-b border-red-200">{{ $siswa->alamat }}</td>
                    <td class="px-5 py-3 border-b border-red-200 text-center space-x-1">
                        <a href="{{ route('siswa.show', $siswa->id) }}"
                           class="inline-block bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-full shadow transition font-semibold">
                            Lihat
                        </a>
                        <a href="{{ route('siswa.edit', $siswa->id) }}"
                           class="inline-block bg-yellow-400 hover:bg-yellow-500 text-red-900 px-3 py-1 rounded-full shadow transition font-semibold">
                            Edit
                        </a>
                        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin mau hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="inline-block bg-red-900 hover:bg-black text-white px-3 py-1 rounded-full shadow transition font-semibold">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-red-400 font-semibold">Tidak ada data siswa</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8 flex justify-center">
        <div class="bg-white/80 rounded-xl px-6 py-3 shadow">
            {{ $data->links() }}
        </div>
    </div>
</div>
@endsection
