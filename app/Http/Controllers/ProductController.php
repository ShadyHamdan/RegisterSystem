<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {



            $products = Product::all();


            return response()->json($products);
        }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }


    /**
     * Display the specified resource.
     */
    public function showProduct($id)
    {
        $product = Product::findOrFail($id);

        // Check if the product has a discount
        $hasDiscount = $product->has_discount;
        $isfavourite= $product->is_favourite;
        $originalPrice = $product->price;
        $quantity = $product->quantity;
        $discountAmount = $hasDiscount ? $product->discount_amount : 0;
        $priceAfterDiscount = $hasDiscount ? $originalPrice - $discountAmount : $originalPrice;
        $imagePath=$product->image;
        return response()->json([
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'is_available' => $product->is_available,
                'quantity'=>$quantity,
                'is_favourite' => $isfavourite,
                'has_discount' => $hasDiscount,
                'original_price' => $originalPrice,
                'discount_applied' => $hasDiscount ? $discountAmount : null,
                'price_after_discount' => $hasDiscount ? $priceAfterDiscount : null,
                'image_path' => $imagePath,
            ]
        ]);
    }



    public function getToporderProducts()
{

    $topSellingProducts = Product::orderBy('sales_count', 'desc')
                                  ->take(5)
                                  ->get(['id', 'name', 'sales_count', 'price','image']);

    return response()->json([
        'success' => true,
        'status_code' => 200,
        'message' => 'Top 5 selling products retrieved successfully.',
        'top_selling_products' => $topSellingProducts
    ], 200);
}




public function toggleFavourite(Request $request)
    {

        $user_id = auth()->id();

        $favorite = Favorite::where('user_id', $user_id)
                             ->where('product_id', $request->product_id)
                             ->first();

        if ($favorite) {

            $favorite->delete();

          Product::where('id', $request->product_id)->update(['is_favourite' => 0]);

            return response()->json(['message' => 'Success ... Removed from favourites']);
        } else {

            Favorite::create([
                'user_id' => $user_id,
                'product_id' => $request->product_id
            ]);

        Product::where('id', $request->product_id)->update(['is_favourite' => 1]);
        }

        return response()->json(['message' => 'Success ... Added to favourites']);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }



}
