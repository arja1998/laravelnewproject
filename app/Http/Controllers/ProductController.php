<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Show product list
    public function index(Request $request)
    {
        $products = DB::table('products')->paginate(1);
        return view('index', compact('products'));
    }

    // Show add-product form
    public function add()
    {
        return view('add');
    }

    // Handle POST /create
    public function create(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'title' => 'required',
            'subtitle' => 'required',
            'content' => 'required',
            'image' => 'required|file|mimes:jpg,png,pdf,docx|max:10240'
        ]);

        // Prepare data array
        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'content' => $request->content,
            'created_at' => now(),   
            'updated_at' => now()    
        ];

        // Handle file upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads', $filename, 'public');
            $data['image'] = $path;
        }

        // Save to database
        Product::create($data);

        // Redirect back
        return redirect()->route('products.index')->with('success', 'Product added');
    }
    public function edit( Request $request, $id){
        $products = Product::findOrFail($id);
        return view('edit',compact('products'));
    }
    public function update(Request $request,$id){
          $product = Product::findOrFail($id);

    // Validate fields
    $request->validate([
        'title' => 'required',
        'subtitle' => 'required',
        'content' => 'required',
        'image' => 'nullable|file|mimes:jpg,jpeg,png|max:10240'
    ]);

    // Update basic fields
    $product->title = $request->title;
    $product->subtitle = $request->subtitle;
    $product->content = $request->content;

    // If new image uploaded
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

        // Upload new file
        $path = $file->storeAs('uploads', $filename, 'public');

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
            
        }

        // Save new path
        $product->image = $path;
    }

    $product->save();

    return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }
  public function delete($id)
{
    $product = Product::findOrFail($id);

    
    if ($product->image && Storage::disk('public')->exists($product->image)) {
        Storage::disk('public')->delete($product->image);
    }

   
    $product->delete();

    return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
}
}

