<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{

    public function index()
    {
        $isActive = 'customers';
        $issActive = 'customer_list';

        $customers = DB::table('customers')
            ->orderBy('id','desc')
            ->get();

        return view(
            'admin.customers.index',
            compact('customers', 'isActive', 'issActive')
        );
    }

    public function view($id)
    {
        $isActive = 'customers';
        $issActive = 'customer_list';

        $customer = DB::table('customers')
            ->where('id',$id)
            ->first();

        return view(
            'admin.customers.view',
            compact('customer', 'isActive', 'issActive')
        );
    }

    public function orders($id)
    {
            $isActive = 'customers';
            $issActive = 'customer_list';
        $customer = DB::table('customers')
            ->where('id',$id)
            ->first();

        $orders = DB::table('orders')
            ->where('customer_id',$id)
            ->orderBy('id','desc')
            ->get();

        return view(
            'admin.customers.orders',
            compact(
                'customer',
                'orders',
                'isActive',
                'issActive'
            )
        );
    }

}
