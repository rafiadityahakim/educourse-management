@extends('layouts.app')
@section('content')
<h2>Data Dosen</h2>
<div class="row">
@foreach($lecturers as $l)
<div class="col-md-4">
  <div class="card">
    <img src="https://via.placeholder.com/150" class="card-img-top">
    <div class="card-body">
      <h5>{{ $l['nama'] }}</h5>
      <p>NIDN: {{ $l['nidn'] }}</p>
      <p>Bidang: {{ $l['bidang'] }}</p>
      <a href="#" class="btn btn-primary">Detail</a>
    </div>
  </div>
</div>
@endforeach
</div>
@endsection
