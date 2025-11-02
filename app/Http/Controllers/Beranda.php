<?php  
// pembuka kode PHP

namespace App\Http\Controllers;  
// menentukan namespace/class path, artinya class ini ada di folder App/Http/Controllers
// fungsinya: mengelompokkan class agar rapi, mencegah bentrok nama class

use Illuminate\Http\Request;  
// mengimpor class Request dari Laravel (digunakan untuk menangani input dari user, misalnya form)
// di kode ini belum dipakai, tapi biasanya dipakai untuk ambil data dari request

class Beranda extends Controller  
// mendefinisikan class "Beranda" sebagai turunan dari class "Controller" bawaan Laravel
// fungsinya: jadi controller yang mengatur logika halaman Beranda

{  
    function index() {  
        // method "index()" → method default yang biasanya dipanggil dari route
        return view('beranda');  
        // mengembalikan tampilan (view) bernama "beranda.blade.php"
        // fungsinya: menampilkan halaman beranda ke browser
    }  
}  
