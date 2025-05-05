<?php

namespace App\Http\Controllers\MconTrading\Product;

use App\Models\MconTrading\Product;
use App\Models\MconTrading\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller{
    
    public function index(){
        $data =[
            'categories' => Category::orderBy('name', 'asc')->get()
        ];
        return view('mcontrading.product.list', compact('data'));
    }
    
    public function data(){
        //
    }
    
    public function store(Request $request){
        //
    }
    
    public function show(Product $product){
        //
    }
    
    public function edit(Product $product){
        //
    }
    
    public function update(Request $request, Product $product){
        //
    }
    
    public function destroy(Product $product){
        //
    }
}
