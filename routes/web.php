<?php
use illuminate\Support\Facades\Route ;
Route::get("/", function(){
    return view('home');
});
Route::get("/about", function(){
    return "welcome to about";
});
Route::get("/products",function(){
   return "Products List" ;
});
Route::post("/products",function(){
   return "Product Created" ;
});
Route::get("/categories/{category}" , function($category){
    return "category : $category " ;
});
Route::get("/prod/{id?}" , function($id =null){
    return $id ? "Category  : $id " : "All Categories" ;
});
Route::get('/URI/contact' ,function(){
    return view("contact");
})->name('contact');
// ?===============GROUPED===============
// ?===================ROUTES============
// ?======================prefix()=======
// !======= ======= ========Problem To Name All Routes Manually===== ========
// ?=============== Solution add name after prefix===============
// ?alert : name() don't change URI change only names of  Routes.

Route::prefix("shop")->name("shop.")->group(function(){

    Route::get('/products' , function(){
        return "products";
    })->name("products");
    Route::get('/categories' , function(){
        return "categories";
    })->name("categories");
    Route::get('/latest' , function(){
        return "latest";
    })->name("latest");

});
// !======= ======= ========Problem params maybe not like what we want ===== ========
// ?=============== Solution add Constraints  after last name===============
// ===============
Route::get("/Number/{num?}",function($num = null){
    return "we should get Only number : $num" ;
})->name("number")->whereNumber("num");
// ===============
Route::get("Alpha/{string}" , function($string){
    return "we should get Only string : $string" ;
})->whereAlpha("string");
// ===============
Route::get("Both/{AlphaNumber?}" , function($AlphaNumber=null){
    return "we should get Only string || number : $AlphaNumber" ;
})->whereAlphaNumeric("AlphaNumber");
// ! =======Route Matching ? ========
//?! Static Routes {{ before }} Dynamic Routes
