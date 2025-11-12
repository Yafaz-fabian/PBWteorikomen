@extends('layouts.app') 

@section('content')

    <h1>Administrasi Komentar</h1>
    <a href="{{ url('/') }}" style="margin-bottom: 20px; display: block;">&larr; Kembali ke Beranda</a>

    {{-- Pesan sukses (jika ada setelah penghapusan) --}}
    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Judul Berita</th>
                <th style="padding: 10px;">Nama Komentator</th>
                <th style="padding: 10px;">Isi Komentar</th>
                <th style="padding: 10px;">Tanggal Posting</th>
                <th style="padding: 10px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($komentar_list as $komentar)
                <tr>
                    <td style="padding: 10px;">{{ $komentar->id }}</td>
                    <td style="padding: 10px;">
                        {{-- Mengakses judul berita melalui relasi news --}}
                        @if ($komentar->news)
                            <a href="{{ route('news.show', $komentar->news->id) }}" target="_blank">
                                {{ Str::limit($komentar->news->judul, 30) }} 
                            </a>
                        @else
                            [Berita Dihapus]
                        @endif
                    </td>
                    <td style="padding: 10px;">{{ $komentar->nama }}</td>
                    <td style="padding: 10px;">{{ Str::limit($komentar->isi, 50) }}</td>
                    <td style="padding: 10px;">{{ $komentar->created_at->format('d M Y H:i') }}</td>
                    <td style="padding: 10px;">
                        {{-- Form Hapus: Menggunakan method DELETE dan Route Model Binding --}}
                        <form action="{{ route('admin.komentar.destroy', $komentar->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komentar ini?');">
                            @csrf
                            @method('DELETE') 
                            <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 10px; text-align: center;">Tidak ada komentar yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection