<h2>Data Ekstrakurikuler</h2>

<a href="/ekstra/create">Tambah Data</a>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif

<table border="1">
<tr>
<th>Nama</th>
<th>Kelas</th>
<th>Ekstra</th>
<th>Hari</th>
<th>Status</th>
<th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
<td>{{ $d->nama_siswa }}</td>
<td>{{ $d->kelas }}</td>
<td>{{ $d->ekstrakurikuler }}</td>
<td>{{ $d->hari_latihan }}</td>
<td>{{ $d->status }}</td>
<td>
<a href="/ekstra/{{ $d->id }}/edit">Edit</a>

<form action="/ekstra/{{ $d->id }}" method="POST">
@csrf
@method('DELETE')
<button type="submit">Hapus</button>
</form>
</td>
</tr>
@endforeach
</table>