<?php
class StudentController extends Controller {
  public function index() {
    $students = [
      ['nama'=>'Budi','nim'=>'220001','jurusan'=>'Informatika','angkatan'=>'2022','status'=>'Aktif'],
      ['nama'=>'Ani','nim'=>'220002','jurusan'=>'Sistem Informasi','angkatan'=>'2021','status'=>'Nonaktif'],
      // Tambahkan minimal 15 data dummy
    ];
    return view('students.index', compact('students'));
  }
}

