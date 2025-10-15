<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $user = Auth::user(); // GET user

        // CHECK IF PRODUCT EXISTS IN DATABASE
        $product = Product::find($request->product_id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'status_code' => 404,
                'message' => 'The requested product does not exist.'
            ], 404);
        }

        // CHECK IF PRODUCT IS AVAILABLE
        if (!$product->is_available) {
            return response()->json([
                'success' => false,
                'status_code' => 400,
                'message' => 'The product is currently not available.',
                'product_name' => $product->name,
                'store_id' => $product->store_id,
            ], 400);
        }

        // CHECK IF QUANTITY REQUESTED IS AVAILABLE
        $requestedQuantity = $request->quantity;
        if ($requestedQuantity > $product->quantity) {
            return response()->json([
                'success' => false,
                'status_code' => 400,
                'message' => 'The requested quantity exceeds the available stock.',
                'details' => [
                    'product_name' => $product->name,
                    'store_id' => $product->store_id,
                    'requested_quantity' => $requestedQuantity,
                    'available_quantity' => $product->quantity,
                ]
            ], 400);
        }

        // Calculate the price with and without discount
        $originalPrice = $product->price;
        $discountAmount = $product->has_discount ? $product->discount_amount : 0;
        $finalPrice = $originalPrice - $discountAmount;

        // CHECK IF PRODUCT IS ALREADY IN CART
        $cartItem = Cart::where('user_id', $user->id)
                        ->where('product_id', $product->id)
                        ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $requestedQuantity;

            // CHECK IF NEW QUANTITY EXCEEDS AVAILABLE STOCK
            if ($newQuantity > $product->quantity) {
                return response()->json([
                    'success' => false,
                    'status_code' => 400,
                    'message' => 'The total quantity in your cart exceeds the available stock.',
                    'details' => [
                        'product_name' => $product->name,
                        'store_id' => $product->store_id,
                        'requested_quantity' => $newQuantity,
                        'available_quantity' => $product->quantity,
                    ]
                ], 400);
            }

            $cartItem->update([
                'quantity' => $newQuantity,
                'price' => $finalPrice,
            ]);
        } else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $requestedQuantity,
                'price' => $finalPrice,

            ]);
        }

        // Update the sales count in the product
        $product->increment('sales_count', $requestedQuantity);

        return response()->json([
            'success' => true,
            'status_code' => 200,
            'message' => 'The product has been added to your cart successfully.',
            'product' => [
                'id' => $product->id,                 // ID of the added product
                'product_name' => $product->name,     // Name of the product
                'store_id' => $product->store_id,     // Store ID where the product is from
                'quantity_added' => $requestedQuantity, // The quantity added to the cart
                'remaining_quantity_in store' => $product->quantity-$requestedQuantity,
                'original_price' => $originalPrice,    // Original price of the product
                'discount_applied' => $discountAmount, // Discount applied to the product
                'price_per_item' => $finalPrice,      // Price per item after discount
                'total_price' => $finalPrice*$requestedQuantity, // Total price of the product

                'total_sales_count' => $product->sales_count, // Total sales count for this product
            ]
        ], 200);
    }


    public function getUserOrders()
    {
        $user = auth()->user(); //GET request USER
        if (!$user) {
            return response()->json([
                'success' => false,
                'status_code' => 401,
                'message' => 'MUST LOGIN TO SEE THE PRODUCTS'
            ], 401);
        }

        $orders = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'There are no items in the cart',
                'data' => [],
            ]);
        }

        return response()->json([
            'success' => true,
            'status_code' => 200,
           'data' => $orders->map(function ($order) {
    // Calculate the total price without shipping fee
    $totalPrice = $order->quantity * $order->product->price;

    // Check if product has a fixed discount (e.g., a discount amount)
    $discountAmount = $order->product->discount_amount ?? 0; // Default to 0 if no discount

    // Apply discount if applicable
    $discountedPrice = $totalPrice - ($discountAmount * $order->quantity); // Apply discount per product quantity

    // Calculate discount percentage
    $discountPercentage = $order->product->price > 0 ? ($discountAmount / $order->product->price) * 100 : 0; // Ensure no division by zero

    // Calculate remaining quantity in store
    $remainingQuantityInStore = $order->product->quantity - $order->quantity;

    return [
        'id' => $order->product->id, // Adding product ID
        'product_name' => $order->product->name,
        'product_description' => $order->product->description,
        'image' => $order->product->image,
        'quantity' => $order->quantity,
        'remaining_quantity_in_store' => $remainingQuantityInStore,
        'price' => $order->product->price,
        'discount_amount' => $discountAmount, // Discount amount applied
        'discount_percentage' => $discountPercentage, // Discount percentage for the product
        'total_price' => $discountedPrice, // Total price after applying discount
    ];
}),
'total_price' => $orders->sum(function ($order) {
    // Calculate the total price for each order with discount applied
    $totalPrice = $order->quantity * $order->product->price;

    // Check if product has a fixed discount
    $discountAmount = $order->product->discount_amount ?? 0; // Default to 0 if no discount

    // Apply discount if applicable
    return $totalPrice - ($discountAmount * $order->quantity); // Apply discount for each product's total
}),
'shipping_fee' => 5, // Fixed shipping fee for the entire order
'total_price_with_shipping' => $orders->sum(function ($order) {
    // Calculate the total price for each order with discount applied
    $totalPrice = $order->quantity * $order->product->price;

    // Check if product has a fixed discount
    $discountAmount = $order->product->discount_amount ?? 0; // Default to 0 if no discount

    // Apply discount if applicable
    return $totalPrice - ($discountAmount * $order->quantity); // Sum of total price after applying discount
}) + 5, // Adding shipping fee only once to the total price

            ], 200);





    }


    public function updateCart(Request $request)
{
    $user = Auth::user();

    //check if user input product _id ,quantity
    if (!$request->has('product_id') || !$request->has('quantity')) {
        return response()->json([
            'success' => false,
            'status_code' => 400,
            'message' => 'MUST SEND PRODUCT_ID AND QUANTITY'
        ], 400);
    }

    $productId = $request->input('product_id');
    $quantity = $request->input('quantity');

    // check if product in cart
    $cartItem = Cart::where('user_id', $user->id)
                    ->where('product_id', $productId)
                    ->first();

    if (!$cartItem) {
        return response()->json([
            'success' => false,
            'status_code' => 404,
            'message' => "This product is not in the cart."
        ], 404);
    }

    //check quantity grater than 0
    if ($quantity <= 0) {
        return response()->json([
            'success' => false,
            'status_code' => 400,
            'message' => 'QUANTITY must be greater than 0'
        ], 400);
    }

    // check availabil quantity in database
    $product = Product::find($productId);
    if (!$product || $quantity > $product->quantity) {
        return response()->json([
            'success' => false,
            'status_code' => 400,
            'message' => 'The quantity you requested exceeds the available stock.',
            'details' => [
                'product_name' => $product->name,
                'requested_quantity' => $quantity,
                'available_quantity' => $product->quantity,
            ]
        ], 400);
    }

    // update quantitiy in cart after check
    $cartItem->update([
        'quantity' => $quantity,
    ]);

    return response()->json([
        'success' => true,
        'status_code' => 200,
        'message' => 'QUANTITY UPDATE COMPLETED SUCCESSFULLY',
        'cart_item' => $cartItem,
    ], 200);
}


public function removeProduct(Request $request)
{
    $cartItem = Cart::where('user_id', auth()->id())
                    ->where('product_id', $request->product_id)
                    ->first();

    if (!$cartItem) {
        return response()->json([
            'success' => false,
            'status_code' => 404,
            'message' => 'The product is not in your cart. Please check your cart and try again.',
        ], 404);
    }

    // Get product details before deletion
    $product = Product::find($cartItem->product_id);
    $productName = $product ? $product->name : 'Unknown Product';

    $cartItem->delete();

    return response()->json([
        'success' => true,
        'status_code' => 200,
        'message' => "The product '$productName' has been removed from your cart successfully.",
        'details' => [
            'product_name' => $productName,
        ],
    ], 200);
}



public function getMyOrders(Request $request)
{
    $user = Auth::user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'status_code' => 404,
            'message' => 'User not found.',
        ], 404);
    }


    $orders = $user->orders()->with('orderItems.product')->get();

    if ($orders->isEmpty()) {
        return response()->json([
            'success' => false,
            'status_code' => 404,
            'message' => 'No orders found for this user.',
        ], 404);
    }


    $orderDetails = $orders->map(function ($order) {
        return [
            'order_id' => $order->id,
            'created_at' => $order->created_at,
            'total_price' => $order->total_price,
            'items' => $order->orderItems->map(function ($orderItem) {
                $product = $orderItem->product;


                $originalPrice = $product->price;
                $discountAmount = $product->has_discount ? $product->discount_amount : 0;
                $finalPrice = max($originalPrice - $discountAmount, 0);

                return [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $orderItem->quantity,
                    'original_price' => $originalPrice,
                    'discount_amount' => $discountAmount,
                    'price_after_discount' => $finalPrice,
                    'subtotal' => $orderItem->quantity * $finalPrice,
                ];
            }),
        ];
    });


    $totalPrice = $orders->sum('total_price');

    return response()->json([
        'success' => true,
        'message' => 'Orders retrieved successfully.',
        'data' => $orderDetails,

    ], 200);
}



}
