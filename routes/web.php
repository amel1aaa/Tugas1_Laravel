<?php

use App\Http\Controller\GenresController;
use App\Models\Genres;
use App\Models\author;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/author', function () {
    $model = new author();
    $reflection = new ReflectionClass($model);
    $property = $reflection->getProperty('author');
    $property->setAccessible(true);
    $author = $property->getValue($model);

    return view('author', compact('author'));
});


Route::get('/genres', function (){
    $model = new Genres();
    $genres = $model->getGenres();
    return view('genres', compact('genres'));
});