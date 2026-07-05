<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $notes = session('notes',[]);
  
   return view('notes', ['notes' => $notes]);
});

Route::view('/create', 'create');

Route::post('/notes', function(){
 
     $note = ['title' => request('title'), 'description' => request('description')];

     session() -> push('notes', $note);


     return redirect('/');
});

//medida temporal para eliminar las notas de la sesion
Route::delete('/eliminar', function(){
  session() -> forget('notes');

  return redirect('/');
});