<?php
namespace App\Http\Controllers;
class HomeController extends Controller {
  public function index() {
    $stats = ['students'=>15,'lecturers'=>5,'courses'=>10];
    return view('home', compact('stats'));
  }
}
