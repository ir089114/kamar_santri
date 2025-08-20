<form action="{{ route('santri.pindah', $santri->id) }}" method="POST">
    @csrf
    <label for="kamar_tujuan">Pindah ke kamar:</label>
    <select name="kamar_tujuan_id" id="kamar_tujuan" required>
        @foreach($kamars as $kamar)
            <option value="{{ $kamar->id }}">{{ $kamar->nama }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary">Pindahkan</button>
</form>

<h4>Riwayat Perpindahan</h4>
<table class="table">
    <thead>
        <tr>
            <th>Kamar Asal</th>
            <th>Kamar Tujuan</th>
            <th>Dipindahkan Oleh</th>
            <th>Waktu</th>
        </tr>
    </thead>
    <tbody>
        @foreach($santri->riwayatPerpindahan as $riwayat)
            <tr>
                <td>{{ $riwayat->kamarAsal->nama ?? '-' }}</td>
                <td>{{ $riwayat->kamarTujuan->nama ?? '-' }}</td>
                <td>{{ $riwayat->dipindahkan_oleh }}</td>
                <td>{{ $riwayat->waktu_pindah }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
