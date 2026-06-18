<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryZoneController extends Controller
{

    public function index()
    {
        $isActive = 'customers';
        $issActive = 'delivery_zones';
        $zones = DB::table('delivery_zones')
            ->orderBy('id','desc')
            ->get();

        return view(
            'admin.delivery-zones.index',
            compact('zones', 'isActive', 'issActive')
        );
    }

    public function create()
    {
        $isActive = 'customers';
        $issActive = 'delivery_zones';

        return view(
            'admin.delivery-zones.create',
            compact('isActive', 'issActive')
        );
    }

    public function store(Request $request)
    {
        DB::table('delivery_zones')
            ->insert([

                'zone_name' =>
                    $request->zone_name,

                'postal_code' =>
                    strtoupper(
                        $request->postal_code
                    ),

                'delivery_charge' =>
                    $request->delivery_charge,

                'minimum_order' =>
                    $request->minimum_order,

                'delivery_time' =>
                    $request->delivery_time,

                'status' =>
                    $request->status,

                'created_at' => now(),

                'updated_at' => now()

            ]);

        return redirect(
            '/admin/delivery-zones'
        )->with(
            'success',
            'Zone Added Successfully'
        );
    }

    public function edit($id)
    {
        $isActive = 'customers';
        $issActive = 'delivery_zones';
        $zone = DB::table('delivery_zones')
            ->where('id',$id)
            ->first();

        return view(
            'admin.delivery-zones.edit',
            compact('zone', 'isActive', 'issActive')
        );
    }

    public function update(Request $request,$id)
    {
        DB::table('delivery_zones')
            ->where('id',$id)
            ->update([

                'zone_name' =>
                    $request->zone_name,

                'postal_code' =>
                    strtoupper(
                        $request->postal_code
                    ),

                'delivery_charge' =>
                    $request->delivery_charge,

                'minimum_order' =>
                    $request->minimum_order,

                'delivery_time' =>
                    $request->delivery_time,

                'status' =>
                    $request->status,

                'updated_at' => now()

            ]);

        return redirect(
            '/admin/delivery-zones'
        )->with(
            'success',
            'Zone Updated Successfully'
        );
    }

    public function delete($id)
    {
        DB::table('delivery_zones')
            ->where('id',$id)
            ->delete();

        return back();
    }

}
