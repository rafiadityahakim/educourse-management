<?php
class ProfileController extends Controller {
  public function index() {
    $profile = [
      'nama'=>'Laptop','kelas'=>'TI-2022',
      'skills'=>[['nama'=>'Laravel','progress'=>80],['nama'=>'PHP','progress'=>70]],
      'social'=>['github'=>'https://github.com/username','linkedin'=>'https://linkedin.com/in/username']
    ];
    return view('profile.index', compact('profile'));
  }
}
