<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller {

    public function index(){
        return '<h1>all products</h1>';
    }
    public function test( $t = null){
        return view('home' , ["t"=>$t] ?? "empty para"); // left if not null else right
    }
    public function category(string $cat){
        return view('home',["category"=> $cat]);
    }
    public function info(){
        $name = "LARAVEL";
        $version = "v1";
        //? return view("info",["name"=>$name ,"version" => $version]);
        return view('info' , compact('name' , 'version'));// variable Alpha
    }
}
