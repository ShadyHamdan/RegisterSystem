<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $user = $request->user(); // Logged-in user

        DB::beginTransaction();

        try {
            // Fetch cart items for the user
            $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'status_code' => 400,
                    'message' => 'Your cart is empty. Please add items to your cart before checking out.',
                ], 400);
            }

            $totalPrice = $cartItems->sum(function ($cart) {
                $product = Product::find($cart->product_id); // Retrieve the product using its ID

                // Calculate the final price after applying the discount (if applicable)
                $originalPrice = $product->price;
                $discountAmount = $product->has_discount ? $product->discount_amount : 0;

                // Ensure the discount does not make the price negative
                $finalPrice = max($originalPrice - $discountAmount, 0);

                // Return the total price for this product (price * quantity)
                return $finalPrice * $cart->quantity;
            });

            // Check if the user has enough balance

            if ($user->balance < $totalPrice) {
                $cartDetails = $cartItems->map(function ($cart) {
                    $product = Product::find($cart->product_id);

                    if (!$product) {
                        return null; // Skip if product not found (shouldn't happen normally)
                    }

                    $originalPrice = $product->price;
                    $discountAmount = $product->has_discount ? $product->discount_amount : 0;
                    $finalPrice = max($originalPrice - $discountAmount, 0);

                    return [
                        'product_name' => $product->name,
                        'original_price' => $originalPrice,
                        'price_after_discount' => $finalPrice,
                        'discount_amount' => $discountAmount,
                        'quantity' => $cart->quantity,
                        'total_price' => $finalPrice * $cart->quantity,
                    ];
                })->filter(); // Remove any null values

                return response()->json([
                    'success' => false,
                    'status_code' => 400,
                    'message' => 'Insufficient balance to complete the checkout process.',
                    'details' => [
                        'your_balance' => $user->balance,
                        'total_price' => $totalPrice,
                        'cart_details' => $cartDetails,
                    ],
                ], 400);
            }


            // Create the order
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
            ]);

            // Create order items and update product stock
            foreach ($cartItems as $cart) {
                $product = $cart->product;

                if ($product->quantity < $cart->quantity) {
                    throw new \Exception("Insufficient stock for product: {$product->name}");
                }

                // Deduct the quantity from stock
                $product->quantity -= $cart->quantity;
                $product->save();

                // Add order item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $cart->quantity,
                    'price' => $product->price,
                ]);
            }

            // Deduct the total price from the user's balance
            $user->balance -= ($totalPrice+5);
            $user->save();

            // Clear the cart
            Cart::where('user_id', $user->id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'status_code' => 200,
                'message' => 'Your order has been successfully created, and the amount has been deducted from your balance.',
                'order' => [
                    'order_id' => $order->id,
                    'total_price' => $order->total_price,
                    'items' => $order->items->map(function ($item) {
                        $product = $item->product;
                        $originalPrice = $product->price;
                        $discountAmount = $product->has_discount ? $product->discount_amount : 0;
                        $finalPrice = max($originalPrice - $discountAmount, 0);

                        return [
                            'product_name' => $product->name,
                            'original_price' => $originalPrice,
                            'price_after_discount' => $finalPrice,
                            'discount_amount' => $discountAmount,
                            'quantity' => $item->quantity,
                            'total_price' => $finalPrice * $item->quantity,
                            
                        ];
                    }),
                ],
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'status_code' => 500,
                'message' => 'An error occurred during the checkout process. Please try again later.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}