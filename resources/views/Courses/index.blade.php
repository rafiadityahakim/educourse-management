@extends('layouts.app')
@section('content')
<h2>Data Mata Kuliah</h2>
<table class="table">
<thead><tr><th>Nama</th><th>SKS</th><th>Semester</th><th>Dosen</th><th>Status</th></tr></thead>
<tbody>
@foreach($courses as $c)
<tr>
<td>{{ $c['nama'] }}</td><td>{{ $c['sks'] }}</td><td>{{ $c['semester'] }}</td><td>{{ $c['dosen'] }}</td><td><span class="badge bg-info">{{ $c['status'] }}</span></td>
</tr>
@endforeach
</tbody>
</table>
@endsection
