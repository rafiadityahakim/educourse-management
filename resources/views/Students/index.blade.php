@extends('layouts.app')
@section('content')
<h2>Data Mahasiswa</h2>
<table class="table">
<thead><tr><th>No</th><th>Nama</th><th>NIM</th><th>Jurusan</th><th>Angkatan</th><th>Status</th></tr></thead>
<tbody>
@foreach($students as $i=>$s)
<tr>
<td>{{ $i+1 }}</td><td>{{ $s['nama'] }}</td><td>{{ $s['nim'] }}</td><td>{{ $s['jurusan'] }}</td><td>{{ $s['angkatan'] }}</td>
<td>@if($s['status']=='Aktif')<span class="badge bg-success">Aktif</span>@else<span class="badge bg-danger">Nonaktif</span>@endif</td>
</tr>
@endforeach
</tbody>
</table>
@endsection
