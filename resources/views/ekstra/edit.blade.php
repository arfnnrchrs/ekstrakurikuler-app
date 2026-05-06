<form action="/ekstra/{{ $data->id }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_siswa" value="{{ $data->nama_siswa }}">
<input type="text" name="kelas" value="{{ $data->kelas }}">

<button type="submit">Update</button>
</form>