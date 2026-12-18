<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;

class FrontController extends Controller
{
 public function index(){
    $products=Product::all();
    $categories=Category::all();
  //$products=Product::take(3)->get(); //لجلب 3منتجات من قاعدة البيانات
    if(request('category') == 0){
        $products = Product::all();
    }else{
       $category = request('category'); //استقبل رقم التصنيف من القائمة وخزّنه في متغير $category.

$products = Product::where('category_id', $category)->get(); // جيب المنتجات اللي رقم تصنيفها يساوي قيمة المتغير $category
    }
    return view('home.index', compact('products', 'categories'));
 }
}
