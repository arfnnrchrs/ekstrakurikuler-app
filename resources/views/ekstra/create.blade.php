<form action="/ekstra" method="POST">
@csrf

<input type="text" name="nama_siswa" placeholder="Nama">
<input type="text" name="kelas" placeholder="Kelas">

<select name="ekstrakurikuler">
<option>Pramuka</option>
<option>Kesenian</option>
<option>Olahraga</option>
</select>

<input type="text" name="hari_latihan" placeholder="Hari">

<select name="status">
<option>Aktif</option>
<option>Tidak Aktif</option>
</select>

<button type="submit">Simpan</button>
</form>