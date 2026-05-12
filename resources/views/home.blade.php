@extends('layouts.app')
@section('content')
<h1>EduCourse Management System</h1>
<div class="row mt-4">
  <div class="col-md-4"><div class="card"><div class="card-body">Mahasiswa: {{ $stats['students'] }}</div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body">Dosen: {{ $stats['lecturers'] }}</div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body">Mata Kuliah: {{ $stats['courses'] }}</div></div></div>
</div>
@endsection
