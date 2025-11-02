<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        $nama = "Indhana Zulfa Mu'azzizah";
        $email = "indhana57@gmail.com";
        $bio = "Saya adalah mahasiswa TI semester 5 UNSIQ";cd
        return view('profile', compact('nama', 'email', 'bio'));
    }
}
