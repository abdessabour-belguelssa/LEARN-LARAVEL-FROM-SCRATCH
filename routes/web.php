<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route ;
use App\Http\Controllers\ProductController ;
use App\Http\Controllers\AdminController ;
Route::prefix('shop')->name('shop.')->group(function(){
    // !==================BEGIN======================
    Route::get('/',function(){
        return view("shop") ;
    })->name("index") ;
    Route::get('/products',
    [ProductController::class , 'index'])
    ->name("products.index") ;

    // ?========================================
    Route::post('/products',function(){ // they will return page Expired (419) cause CSRF we just testing
        return 'Product Created';
    })->name("products.store") ;
    // ?========================================
    Route::get('/products/latest',function(){
        return 'latest products';
    })->name("products.latest") ;
    // ?========================================
    // Route::get('/products/details',function(Request $request){
        // $id = $request->query("id") ;
        // return   "Product ID : $id" ;
    // })->name("products.show")->whereNumber("id") ; // this whereNumber work only when u use it with route parm not with query
    // ?========================================
    Route::get("/product/details/{id}" ,function($id){
        return $id ? "product Detail for id : $id " : "enter id in url " ;
    })->name("product.show")->whereNumber('id');
    // ?========================================
    Route::get('/categories',function(Request $request){
        $category = $request->query("category");
        return "Category : $category";
    })->name("categories.show")->whereAlpha("category") ;
    // ?========================================
    Route::get("/search" , function(Request $request){
        $term = $request->query("term");
        return $term ? "Search: $term " : "Empty Search" ;
   })->name("search")->whereAlphaNumeric("term");
   // !==================END======================
});
Route::get('/test/{t?}', [ProductController::class , 'test'])->WhereNumber('t');
Route::get('/categories/{category}', [ProductController::class , 'category'])->WhereAlpha('category');
Route::get('/info' , [ProductController::class , "info"]);
// what news
// we learn how to use controller and what is it for under stand look to {{page home.blade.php}} && {{productController}}
// and this syntax ?? mean if the left side null we execute left side example :($name ?? 'default value')
// we learn how to pass data from route and redirect to controller for statments & operation this let web more clean and easy to debug
// (in this page comparete between the previous code and lines {44,45,46})
// !==========layout=========
Route::prefix('admin')->name('admin.')->group(function(){
Route::get("/home",[AdminController::class ,'home'])->name('home');
Route::get("/about",[AdminController::class ,'about'])->name('about');
Route::get("/contact",[AdminController::class ,'contact'])->name('contact');
});
