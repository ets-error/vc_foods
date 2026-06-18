<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
public function newOrders()
{

    $orders = DB::table('orders')

        ->leftJoin(
            'customers',
            'customers.id',
            '=',
            'orders.customer_id'
        )

        ->select(

            'orders.*',

            'customers.name as customer_name',

            'customers.mobile',

            'customers.email',
            'customers.address'

        )

        ->where(
            'orders.order_status',
            'New'
        )

        ->orderBy(
            'orders.id',
            'DESC'
        )

        ->get();

    return view(

        'admin.orders.new-orders',

        compact('orders')

    );

}

public function processingOrders()
{

    $orders = DB::table('orders')

        ->leftJoin(
            'customers',
            'customers.id',
            '=',
            'orders.customer_id'
        )

        ->select(
            'orders.*',
            'customers.name as customer_name',
            'customers.mobile'
        )

        ->where(
            'orders.order_status',
            'Processing'
        )

        ->orderBy(
            'orders.id',
            'DESC'
        )

        ->get();

    return view(
        'admin.orders.processing-orders',
        compact('orders')
    );

}

public function outForDelivery()
{
    $orders = DB::table('orders')

        ->leftJoin(
            'customers',
            'customers.id',
            '=',
            'orders.customer_id'
        )

        ->select(

            'orders.*',

            'customers.name as customer_name',

            'customers.mobile',

            'customers.address',

            'customers.city',

            'customers.province',

            'customers.postal_code'

        )

        ->where(
            'orders.order_status',
            'Out For Delivery'
        )

        ->orderBy(
            'orders.id',
            'DESC'
        )

        ->get();

    return view(
        'admin.orders.out-for-delivery',
        compact('orders')
    );
}


public function deliveredOrders()
{

    $orders = DB::table('orders')

        ->leftJoin(
            'customers',
            'customers.id',
            '=',
            'orders.customer_id'
        )

        ->select(

            'orders.*',

            'customers.name as customer_name',

            'customers.mobile'

        )

        ->where(
            'orders.order_status',
            'Delivered'
        )

        ->orderBy(
            'orders.id',
            'DESC'
        )

        ->get();

    return view(
        'admin.orders.delivered-orders',
        compact('orders')
    );

}


public function cancelledOrders()
{
    $orders = DB::table('orders')

        ->leftJoin(
            'customers',
            'customers.id',
            '=',
            'orders.customer_id'
        )

        ->select(

            'orders.*',

            'customers.name as customer_name',

            'customers.mobile'

        )

        ->where(
            'orders.order_status',
            'Cancelled'
        )

        ->orderBy(
            'orders.id',
            'DESC'
        )

        ->get();

    return view(
        'admin.orders.cancelled-orders',
        compact('orders')
    );
}

public function reports()
{

    $totalSales = DB::table('orders')
        ->where('order_status','Delivered')
        ->sum('grand_total');

    $totalOrders = DB::table('orders')
        ->count();

    $deliveredOrders = DB::table('orders')
        ->where('order_status','Delivered')
        ->count();

    $cancelledOrders = DB::table('orders')
        ->where('order_status','Cancelled')
        ->count();

    $topPackages = DB::table('order_items')

        ->selectRaw('
            package_name,
            COUNT(*) as total_orders
        ')

        ->groupBy('package_name')

        ->orderByDesc('total_orders')

        ->limit(10)

        ->get();

    $recentOrders = DB::table('orders')

        ->latest()

        ->limit(10)

        ->get();

    $months =
        "'Jan','Feb','Mar',
         'Apr','May','Jun',
         'Jul','Aug','Sep',
         'Oct','Nov','Dec'";

    $sales =
        "1200,1800,2200,
         1500,3000,2500,
         3400,2700,3200,
         2900,4100,5000";

    return view(

        'admin.orders.order-reports',

        compact(

            'totalSales',

            'totalOrders',

            'deliveredOrders',

            'cancelledOrders',

            'topPackages',

            'recentOrders',

            'months',

            'sales'

        )

    );

}


public function tracking()
{

    $orders = DB::table('orders')

        ->leftJoin(
            'customers',
            'customers.id',
            '=',
            'orders.customer_id'
        )

        ->select(

            'orders.*',

            'customers.name as customer_name'

        )

        ->whereIn(

            'orders.order_status',

            [

                'New',

                'Processing',

                'Out For Delivery'

            ]

        )

        ->orderBy(
            'orders.id',
            'DESC'
        )

        ->get();

    return view(

        'admin.orders.order-tracking',

        compact('orders')

    );

}

public function refundRequests()
{

    $refunds = DB::table(
        'refund_requests'
    )

    ->leftJoin(

        'orders',

        'orders.id',

        '=',

        'refund_requests.order_id'

    )

    ->leftJoin(

        'customers',

        'customers.id',

        '=',

        'refund_requests.customer_id'

    )

    ->select(

        'refund_requests.*',

        'orders.order_no',

        'orders.grand_total',

        'customers.name as customer_name',

        'customers.mobile'

    )

    ->latest()

    ->get();

    return view(

        'admin.orders.refund-requests',

        compact('refunds')

    );

}

public function viewOrder($id)
{

    $order = DB::table('orders')

        ->leftJoin(
            'customers',
            'customers.id',
            '=',
            'orders.customer_id'
        )

        ->select(

            'orders.*',

            'customers.name',

            'customers.mobile',

            'customers.email',

            'customers.address',

            'customers.city',

            'customers.province',

            'customers.postal_code'

        )

        ->where(
            'orders.id',
            $id
        )

        ->first();

    $items = DB::table('order_items')

        ->where(
            'order_id',
            $id
        )

        ->get();

    return view(

        'admin.orders.view-order',

        compact(
            'order',
            'items'
        )

    );

}

public function changeStatus(
    Request $request
)
{
    DB::table('orders')

        ->where(
            'id',
            $request->order_id
        )

        ->update([

            'order_status' =>
                $request->status,

            'updated_at' =>
                now()

        ]);

    return redirect()

        ->back()

        ->with(

            'success',

            'Order Status Updated'

        );
}

}
