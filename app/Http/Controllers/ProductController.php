<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public function index(){
       
        $products=DB::table('products')->get();
       

       return view('products.index',['data' => $products]);
    }

    public function showProduct(string $id){
      $products = DB::table('products')->where('id', $id)->get();
      return view('products.show', ['data' => $products]);
    }

    public function addView(){
       
        return view('products.create');
    }

    public function addProduct(Request $request)
{
    // Validation
    $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'required|string',
        'price'       => 'required|numeric',
        'size'        => 'required|array',
        'image'       => 'required|file|mimes:jpg,jpeg,png|max:10240'
        
    ]);

     $imageName = null;

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $imageName = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $imageName);
    }

    DB::table('products')->insert([
        'name'        => $request->name,
        'description' => $request->description,
        'price'       => $request->price,
        'size'        => implode(",", $request->size),
        'image'   => $imageName, 
    ]);

    return redirect()->route('home')->with('success', 'Product added.');
}

public function editProduct(string $id) {
    $product = DB::table('products')->where('id',$id)->first();
     //Gate::authorize('isAdmin');
    return view('products.edit', compact('product'));
}

public function updateProduct(Request $request, $id)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'required|string',
        'price'       => 'required|numeric',
        'size'        => 'required|array',
        'image'       => 'nullable|file|mimes:jpg,jpeg,png|max:10240'
        
    ]);

    $oldUser = DB::table('products')->where('id', $id)->first();
    $imageName = $oldUser->image;

    if ($request->hasFile('image')) {
        if ($oldUser->image && file_exists(public_path('uploads/'.$oldUser->image))) {
            unlink(public_path('uploads/'.$oldUser->image));
        }

        $file = $request->file('image');
        $imageName = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $imageName);
    }

   

    DB::table('products')->where('id', $id)->update([
        'name'        => $request->name,
        'description' => $request->description,
        'price'       => $request->price,
        'size'        => implode(",", $request->size),
        'image'       => $imageName
    ]);

    return redirect()->route('home')->with('success', 'Product Updated Successfully');
}



    public function deleteProduct(string $id){
        $products = DB::table('products')->where('id',$id)->delete();
         //Gate::authorize('isAdmin');

         if( $products){
            return redirect()->route('home');
    }
    } 

   
}
