<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{

public function updateQty(Request $request)
{
    $cart = DB::table('carts')
        ->where('id',$request->cart_id)
        ->first();

    if(!$cart)
    {
        return response()->json([
            'status'=>false,
            'message'=>'Cart Not Found'
        ]);
    }

    $qty = (int)$request->qty;

    $pricePerQty =
        $cart->total_price /
        $cart->qty;

    $newTotal =
        $pricePerQty * $qty;

    DB::table('carts')
        ->where('id',$request->cart_id)
        ->update([

            'qty'=>$qty,

            'total_price'=>$newTotal,

            'updated_at'=>now()

        ]);

    return response()->json([
        'status'=>true,
        'message'=>'Qty Updated'
    ]);
}


public function deleteCart(Request $request)
{
    DB::table('carts')
        ->where('id',$request->cart_id)
        ->delete();

    return response()->json([
        'status'=>true,
        'message'=>'Item Removed'
    ]);
}
    public function cartList()
{
    $cart = DB::table('carts')
        ->orderBy('id','desc')
        ->get();

    foreach($cart as $row)
    {
        if(!empty($row->package_image))
        {
            $row->package_image =
                url('uploads/packages/'.$row->package_image);
        }
    }

    return response()->json([
        'status'=>true,
        'cart'=>$cart
    ]);
}

public function addCart(Request $request)
{
    DB::table('carts')->insert([

        'package_id' =>
            $request->package_id,

        'package_name' =>
            $request->package_name,

        'package_image' =>
            basename(
                $request->package_image
            ),

        'base_price' =>
            $request->base_price,

        'extra_price' =>
            $request->extra_price,

        'total_price' =>
            $request->total_price,

        'qty' =>
            $request->qty,

        'customization' =>
            json_encode(
                $request->customization
            ),

        'created_at' => now(),

        'updated_at' => now()

    ]);

    return response()->json([

        'status' => true,

        'message' =>
            'Added To Cart'

    ]);
}


}
