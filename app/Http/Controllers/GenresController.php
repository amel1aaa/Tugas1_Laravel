<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GenresController extends Controller
{
    public function index(){
       $data = new Genres (); // membuat object 
       $genres = $data->getGenres(); // mengakses method getGenres

        return view(['genres' => $genres]); //mengirim data genres ke view
    }
}
