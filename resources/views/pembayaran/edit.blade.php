<h1>Edit Data Kendaraan</h1>

<a href="{{ route('kendaraan.index') }}">Kembali</a>

<form action="{{ route('kendaraan.update', $kendaraan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        Plat Nomor <br>
        <input type="text" name="plat_nomor" value="{{ $kendaraan->plat_nomor }}">
    </p>

    <p>
        Jenis <br>
        <select name="jenis">
            <option value="motor" {{ $kendaraan->jenis == 'motor' ? 'selected' : '' }}>Motor</option>
            <option value="mobil" {{ $kendaraan->jenis == 'mobil' ? 'selected' : '' }}>Mobil</option>
        </select>
    </p>

    <p>
        Merk <br>
        <input type="text" name="merk" value="{{ $kendaraan->merk }}">
    </p>

    <p>
        Warna <br>
        <input type="text" name="warna" value="{{ $kendaraan->warna }}">
    </p>

    <button type="submit">Update</button>
</form>