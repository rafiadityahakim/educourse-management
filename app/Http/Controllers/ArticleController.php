<?php
class ArticleController extends Controller {
  public function index() {
    $articles = [
      ['slug'=>'laravel-routing','title'=>'Belajar Routing di Laravel'],
      ['slug'=>'bootstrap-ui','title'=>'Bootstrap UI Modern'],
    ];
    return view('articles.index', compact('articles'));
  }
  public function show($slug) {
    $article = ['slug'=>$slug,'title'=>'Judul Artikel','content'=>'Isi artikel contoh...'];
    return view('articles.show', compact('article'));
  }
}
