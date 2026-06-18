<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkDeliveryZone(Request $request) {

        $zone = DB::table('delivery_zones')

            ->where(
                'postal_code',
                strtoupper(
                    $request->postal_code
                )
            )

            ->where('status', 1)

            ->first();

        if (!$zone) {
            return response()->json([

                'status' => false,

                'message' =>
                'Delivery Not Available'

            ]);
        }

        return response()->json([

            'status' => true,

            'zone' => $zone

        ]);
    }
    public function placeOrder(Request $request) {

        $orderNo =
            'VCF' .
            date('Ymd') .
            rand(1000, 9999);

        $orderId = DB::table('orders')

            ->insertGetId([

                'order_no' => $orderNo,

                'customer_id' =>
                $request->customer_id,

                'subtotal' =>
                $request->subtotal,

                'delivery_charge' =>
                $request->delivery_charge,

                'discount' => 0,

                'grand_total' =>
                $request->grand_total,

                'payment_method' =>
                $request->payment_method,

                'payment_status' => 'Pending',

                'order_status' => 'New',

                'created_at' => now(),

                'updated_at' => now()

            ]);

        $cart = DB::table('carts')->get();

        foreach ($cart as $item) {

            DB::table('order_items')

                ->insert([

                    'order_id' => $orderId,

                    'package_id' =>
                    $item->package_id,

                    'package_name' =>
                    $item->package_name,

                    'qty' =>
                    $item->qty,

                    'price' =>
                    $item->total_price,

                    'customization' =>
                    $item->customization

                ]);
        }

        DB::table('carts')->truncate();

        return response()->json([

            'status' => true,

            'message' => 'Order Placed',

            'order_no' => $orderNo

        ]);
    }
    public function myOrders(Request $request)
{

    $orders = DB::table('orders')

        ->where(
            'customer_id',
            $request->customer_id
        )

        ->orderBy('id','desc')

        ->get();

    return response()->json([

        'status' => true,

        'orders' => $orders

    ]);

}
}
