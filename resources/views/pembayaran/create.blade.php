<h1>Tambah Data Kendaraan</h1>

<a href="{{ route('kendaraan.index') }}">Kembali</a>

<form action="{{ route('kendaraan.store') }}" method="POST">
    @csrf

    <p>
        Plat Nomor <br>
        <input type="text" name="plat_nomor">
    </p>

    <p>
        Jenis <br>
        <select name="jenis">
            <option value="motor">Motor</option>
            <option value="mobil">Mobil</option>
        </select>
    </p>

    <p>
        Merk <br>
        <input type="text" name="merk">
    </p>

    <p>
        Warna <br>
        <input type="text" name="warna">
    </p>

    <button type="submit">Simpan</button>
</form>