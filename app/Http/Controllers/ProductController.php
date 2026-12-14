<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Exception;
use Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();

        return view("crud-image.index", compact("products"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("crud-image.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                "name" => "required|string|min:3",
                "price" => "required|numeric|min:1",
                "qty" => "required|integer|min:0",
                "image" => "required|image|mimes:jpg,jpeg,png,webp|max:2048",
                "description" => "nullable|string"
            ]);

            $name = $request->input("name");
            $price = $request->input("price");
            $qty = $request->input("qty");
            $description = $request->input("description");

            $imagePath = $request->file('image')->store('Uploads', 'public');

            Product::create([
                "name" => $name,
                "price" => $price,
                "qty" => $qty,
                "image" => $imagePath,
                "description" => $description,
            ]);

            return redirect()->route('products.index')
                ->with('success', 'Product create successfully');

        } catch (Exception $e) {

            return redirect()->back()
                ->withInput()
                ->with('error', 'Product create failed: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);

        return view("crud-image.show", compact("product"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        return view("crud-image.update", compact("product"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        try {
            
            $name = $request->input("name");
            $price = $request->input("price");
            $qty = $request->input("qty");
            $description = $request->input("description");


        if ($request->hasFile('image')){
            if($product['image']){
                $oldImage  = $product['image'];

                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
            }

            $image_path = $request->file('image')->store('Uploads', 'public');

            $product->update([
                'name' => $name,
                'price' => $price,
                'qty' => $qty,
                'image' => $image_path,
                'description' => $description,
 
            ]);
        }else {
            $product->update([
                'name'=> $name,
                'price' => $price,
                'description' => $description
            ]);
        }
        return redirect()->route('products.index')->with('success', 'Product Updated Successfully');
        
    } catch (Exception $e){
        return back()->with('error', $e->getMessage());
    }

    }

    public function delete(string $id)
{
    $product = Product::findOrFail($id);

    return view("crud-image.delete", compact("product"));
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id )
    {
        try {
            $product = Product::findOrFail($id);

            // delete the image file from storage
            if ($product->image){
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            return redirect()->route('products.index')
                ->with('success', 'Product delete successfully' );

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Product delete failed: ' . $e->getMessage());
        }

        
    }
}



