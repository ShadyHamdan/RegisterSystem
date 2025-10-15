<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\Storage;


class MangeProducts extends Controller
{
    public function __construct()
    {
        $this->middleware('admin'); // only for admin
    }

    //show product list
    public function index()
    {
        $products = Product::all();
        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'data' => $products,
        ], 200);
    }

    // save new product
    public function store(Request $request)
{
    $request->validate([
        'store_id' => 'required',
        'name' => 'required',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'price' => 'required|numeric',
        'quantity' => 'required|integer',
        'has_discount'=> 'required|boolean',
        'discount_amount'=>'required|numeric',
    ]);

    $data = $request->all();

    // photo upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imagePath = $image->store('images/products', 'public');
        $data['image'] = $imagePath;
    }

    $product = Product::create($data);

    return response()->json([
        'success' => true,
        'message' => 'Product added successfully!',
        'data' => $product,
    ], 201);
}

    // update product
    public function update(Request $request, $id)
{
    // check information
    $request->validate([
        'store_id' => 'nullable|integer',
        'name' => 'nullable',
        'description' => 'nullable',
        'price' => 'nullable|numeric',
        'quantity' => 'nullable|integer',
        'has_discount' => 'nullable|boolean',
        'discount_amount' => 'nullable|numeric',
    ]);

    //find product by index
    $product = Product::find($id);

    // check if product exsist
    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found!',
        ], 404);
    }

    // update product information
    $product->update([
        'store_id' => $request->store_id??$product->store_id,
        'name' => $request->name??$product->name,
        'description' => $request->description??$product->description,
        'price' => $request->price??$product->price,
        'quantity' => $request->quantity??$product->quantity,
        'has_discount' => $request->has_discount??$product->has_discount,
        'discount_amount' => $request->discount_amount??$product->discount_amount,
    ]);


    return response()->json([
        'success' => true,
        'message' => 'Product updated successfully!',
        'data' => $product,
    ], 200);
}

    // delete product
    public function destroy($id)
    {

        $product = Product::find($id);


        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found!',
            ], 404);
        }

        // store the product info before deleting it
        $productDetails = $product;

        // delete the product
        $product->delete();


        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully!',
            'data' => $productDetails,
        ], 200);
    }

    public function Addstore(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_open' => 'nullable|boolean',
            'category_id' => 'required|integer|exists:categories,id',
        ]);


        $imagePath = null;
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('store_images', 'public');
        }


        $store = Store::create([
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
            'image_path' => $imagePath,
            'is_open' => $request->is_open ?? true,
            'category_id' => $request->category_id,
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Store added successfully!',
            'data' => [
                'id' => $store->id,
                'name' => $store->name,
                'location' => $store->location,
                'description' => $store->description,
                'image_path' => $store->image_path ? asset('storage/' . $store->image_path) : null,
                'is_open' => $store->is_open,
                'category_id' => $store->category_id,
                'created_at' => $store->created_at,
                'updated_at' => $store->updated_at,
            ],
        ], 201);
    }


    public function destroystore($id)
    {
        $store = Store::find($id);

        if (!$store) {
            return response()->json([
                'success' => false,
                'message' => 'Store not found!',
            ], 404);
        }


        if ($store->image_path && Storage::exists($store->image_path)) {
            Storage::delete($store->image_path);
        }

        $store->delete();

        return response()->json([
            'success' => true,
            'message' => 'Store deleted successfully!',
            'data' => [
                'id' => $store->id,
                'name' => $store->name,
                'location' => $store->location,
                'description' => $store->description,
                'image_path' => $store->image_path ? asset('storage/' . $store->image_path) : null,
                'is_open' => $store->is_open,
                'category_id' => $store->category_id,
                'created_at' => $store->created_at,
                'updated_at' => $store->updated_at,
            ],
        ], 200);
    }

public function updatestore(Request $request, $id)
{
    $store = Store::find($id);

    if (!$store) {
        return response()->json([
            'success' => false,
            'message' => 'Store not found!',
        ], 404);
    }

    $request->validate([
        'name' => 'nullable|string|max:255',
        'location' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'is_open' => 'nullable|boolean',
        'category_id' => 'nullable|integer|exists:categories,id',
    ]);

    if ($request->hasFile('image_path')) {

        if ($store->image_path && Storage::exists('public/' . $store->image_path)) {
            Storage::delete('public/' . $store->image_path);
        }

        $store->image_path = $request->file('image_path')->store('store_images', 'public');
    }

    //update new fields only
    $store->name = $request->name ?? $store->name;
    $store->location = $request->location ?? $store->location;
    $store->description = $request->description ?? $store->description;
    $store->is_open = $request->is_open ?? $store->is_open;
    $store->category_id = $request->category_id ?? $store->category_id;


    $store->save();


    return response()->json([
        'success' => true,
        'message' => 'Store updated successfully!',
        'data' => $store,
    ], 200);
}



public function rechargeBalance(Request $request)
{

    $request->validate([
        'id' => 'required|integer|exists:users,id',
        'balance' => 'required|numeric|min:1',
    ]);


    $user = User::find($request->id);

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found!',
        ], 404);
    }


    $user->balance += $request->balance;
    $user->save();


    return response()->json([
        'success' => true,
        'message' => 'Balance recharged successfully!',
        'data' => [
            'user_id' => $user->id,
            'new_balance' => $user->balance,
        ],
    ], 200);
}



}
