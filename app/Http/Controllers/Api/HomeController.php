<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{

public function checkDeliveryZone(Request $request)
{
    $zone = DB::table('delivery_zones')

        ->where(
            'postal_code',
            strtoupper(
                $request->postal_code
            )
        )

        ->where('status',1)

        ->first();

    if(!$zone)
    {
        return response()->json([

            'status'=>false,

            'message'=>
                'Delivery Not Available'

        ]);
    }

    return response()->json([

        'status'=>true,

        'zone'=>$zone

    ]);
}

    public function home()
    {
        $categories = DB::table('categories')
                        ->where('status',1)
                        ->get();

        $packages = DB::table('packages')
                        ->where('status',1)
                        ->limit(10)
                        ->get();

        $weekly_menu = DB::table('weekly_menus')
                        ->where('status',1)
                        ->orderBy('id','desc')
                        ->first();





                foreach($categories as $row)
                {
                    $row->image =
                        url('uploads/categories/'.$row->image);
                }

                foreach($packages as $row)
                    {
                        $row->image =
                            url('uploads/packages/'.$row->image);
                    }

        return response()->json([

            'status'=>true,

            'categories'=>$categories,

            'packages'=>$packages,

            'weekly_menu'=>$weekly_menu

        ]);
    }

    public function packageDetails($id)
{
    // Package Details

    $package = DB::table('packages')
                ->where('id',$id)
                ->where('status',1)
                ->first();

    if(!$package)
    {
        return response()->json([

            'status' => false,

            'message' => 'Package Not Found'

        ]);
    }

    // Package Image

    if(!empty($package->image))
    {
        $package->image =
            url('uploads/packages/'.$package->image);
    }

    // Package Items

    $items = DB::table('package_items')
                ->where('package_id',$id)
                ->where('status',1)
                ->orderBy('sort_order')
                ->get();

    foreach($items as $item)
    {
        // Customization Options

        $item->options =
            DB::table('item_options')
                ->where(
                    'package_item_id',
                    $item->id
                )
                ->where('status',1)
                ->get();
    }

    return response()->json([

        'status' => true,

        'package' => $package,

        'items' => $items

    ]);
}

}
