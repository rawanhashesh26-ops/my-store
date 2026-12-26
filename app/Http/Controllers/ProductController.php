<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(){

    $products = Product::all();
    return view('admin.products.index', compact('products'));
    }

    public function create(){
        $categories = Category::all();
        return view('admin.products.create' ,compact('categories'));
    }

    public function store(Request $request){
        Product::create($request->all());
        return redirect()->route('admin.products.index');
    }

    public function edit(Product $product)
{
    $categories = Category::all();
    return view('admin.products.edit', compact('product','categories'));
}

public function update(Request $request, Product $product)
{
    $product->update($request->all());
    return redirect()->route('admin.products.index');
}

public function destroy(Product $product){
    $product->delete();
    return redirect()->route('admin.products.index');
}
}

