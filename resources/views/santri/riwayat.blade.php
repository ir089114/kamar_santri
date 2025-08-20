@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Riwayat Perpindahan - {{ $santri->nama }}</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Dari Kamar</th>
                <th>Ke Kamar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($riwayats as $r)
                <tr>
                    <td>{{ $r->tanggal }}</td>
                    <td>{{ $r->dariKamar->nama_kamar ?? '-' }}</td>
                    <td>{{ $r->keKamar->nama_kamar ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('santri.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
