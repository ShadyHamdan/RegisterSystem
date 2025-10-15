<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use App\Models\Product;
class StoreController extends Controller
{

    public function SerachStores(Request $request)
{

    $query = Store::query();

   //search by name
    if ($request->has('name')) {
        $query->where('name', 'like', '%' . $request->input('name') . '%');
    }

    // search by location
    if ($request->has('location')) {
        $query->where('location', 'like', '%' . $request->input('location') . '%');
    }

    // search by status
    if ($request->has('is_open')) {
        $query->where('is_open', $request->input('is_open'));
    }

    // get stors
    $stores = $query->get();

    return response()->json([
        'success' => true,
        'data' => $stores,
    ]);
}



    public function filterproducts(Request $request, $storeId)
    {
        // get availabel products
        $store = Store::with(['products' => function ($query) use ($request) {
            // search by name
            if ($request->has('name')) {
                $query->where('name', 'like', '%' . $request->input('name') . '%');
            }

            // search by status
            if ($request->has('is_available')) {
                $query->where('is_available', $request->input('is_available'));
            }

            // search by price
            if ($request->has('min_price')) {
                $query->where('price', '>=', $request->input('min_price'));
            }
            if ($request->has('max_price')) {
                $query->where('price', '<=', $request->input('max_price'));
            }
        }])->findOrFail($storeId);

        return response()->json([
            'success' => true,
            'store' => $store,
            'products' => $store->products,
        ]);
    }





    public function searchProducts(Request $request)
    {
        $query = Product::query();

            // search by name
            if ($request->has('name')) {
            $name = $request->query('name');
            $query->where('name', 'LIKE', '%' . $name . '%');
        }

            // search by status
            if ($request->has('is_available')) {
            $isAvailable = $request->query('is_available');
            $query->where('is_available', $isAvailable);
        }

            // search by min price
            if ($request->has('min_price')) {
            $minPrice = $request->query('min_price');
            $query->where('price', '>=', $minPrice);
        }

            // search by max price
        if ($request->has('max_price')) {
            $maxPrice = $request->query('max_price');
            $query->where('price', '<=', $maxPrice);
        }

       //get products after filtering
        $products = $query->get();

        return response()->json([
            'success' => true,
            'products' => $products,
        ]);
    }






    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Store $store)
    {
        //
    }

    public function edit(Store $store)
    {
        //
    }

    public function update(Request $request, Store $store)
    {
        //
    }

    public function destroy(Store $store)
    {
        //
    }
}
