@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Pindah Kamar - {{ $santri->nama }}</h3>

    <form action="{{ route('santri.pindah.form', $santri->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="kamar_id" class="form-label">Pilih Kamar Baru</label>
            <select name="kamar_id" id="kamar_id" class="form-select" required>
                @foreach($kamars as $kamar)
                    <option value="{{ $kamar->id }}" 
                        {{ $santri->kamar_id == $kamar->id ? 'selected' : '' }}>
                        {{ $kamar->nama_kamar }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Pindahkan</button>
        <a href="{{ route('santri.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
