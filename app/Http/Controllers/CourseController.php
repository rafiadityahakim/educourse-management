<?php
class CourseController extends Controller {
  public function index() {
    $courses = [
      ['nama'=>'Pemrograman Web','sks'=>3,'semester'=>4,'dosen'=>'Prof. Siti','status'=>'Wajib'],
      ['nama'=>'AI Dasar','sks'=>2,'semester'=>6,'dosen'=>'Dr. Andi','status'=>'Pilihan'],
    ];
    return view('courses.index', compact('courses'));
  }
  public function show($id) {
    $courses = [
      1=>['nama'=>'Pemrograman Web','sks'=>3,'semester'=>4,'dosen'=>'Prof. Siti'],
      2=>['nama'=>'AI Dasar','sks'=>2,'semester'=>6,'dosen'=>'Dr. Andi'],
    ];
    if(!array_key_exists($id,$courses)) return response()->view('errors.404',[],404);
    return view('courses.show',['course'=>$courses[$id]]);
  }
}
