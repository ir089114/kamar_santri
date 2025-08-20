@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Data Santri</h1>
    <table class="table">
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kamar</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($santris as $santri)
                <tr>
                    <td>{{ $santri->nis }}</td>
                    <td>{{ $santri->nama }}</td>
                    <td>{{ $santri->kamar?->nama ?? '-' }}</td>

                    <td>{{ $santri->tanggal_lahir }}</td>
                    <td>
                        <a href="{{ route('santri.pindah.form', $santri->id) }}" class="btn btn-warning btn-sm">
                            Pindah Kamar
                        </a>
                        <a href="{{ route('santri.riwayat', $santri->id) }}" class="btn btn-info btn-sm">
                            Lihat Riwayat
                        </a>
                        
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
