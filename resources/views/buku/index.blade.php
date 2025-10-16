@extends('layouts.main')

@section('title', 'Daftar Buku')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Buku</h2>
        <a href="{{ route('books.create') }}"
           class="bg-gray-800 text-white py-2 px-4 rounded-md 
                  hover:bg-gray-700 focus:outline-none focus:ring-2 
                  focus:ring-gray-500 focus:ring-opacity-50 transition duration-200">
            Tambah Buku
        </a>
    </div>

    <!-- Tabel Daftar Buku -->
    <div class="overflow-x-auto">
        <table class="w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-3 px-6 text-left font-semibold text-gray-700">No</th>
                    <th class="py-3 px-6 text-left font-semibold text-gray-700">Judul</th>
                    <th class="py-3 px-6 text-left font-semibold text-gray-700">Penulis</th>
                    <th class="py-3 px-6 text-left font-semibold text-gray-700">Tahun</th>
                    <th class="py-3 px-6 text-left font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="py-4 px-6">{{ $books->firstItem() +$loop->index }}
                </td>
                        <td class="py-4 px-6">{{ $loop->iteration }}</td>
                        <td class="py-4 px-6">{{ $book->judul }}</td>
                        <td class="py-4 px-6">{{ $book->penulis }}</td>
                        <td class="py-4 px-6">{{ $book->tahun_terbit }}</td>
                        <td class="py-4 px-6 flex items-center space-x-3">
                            <a href="{{ route('books.edit', $book->id) }}" 
                               class="text-yellow-500 hover:underline">
                                Edit
                            </a>
                            <form action="{{ route('books.destroy', $book->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 px-6 text-center text-gray-500">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination mt-6">
        {{ $books->links() }}
    </div>
</div>
@endsection
