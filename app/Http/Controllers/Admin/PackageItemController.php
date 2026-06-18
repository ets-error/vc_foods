<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PackageItemController extends Controller
{
    public function create()
{
    $isActive = 'package_item';
    $issActive = 'add_package_item';

    $packages = DB::table('packages')
                    ->where('status',1)
                    ->orderBy('package_name')
                    ->get();

    return view(
        'admin.package-items.create',
        compact('packages', 'isActive', 'issActive')
    );
}


public function store(Request $request)
{
    DB::table('package_items')
        ->insert([

            'package_id'=>$request->package_id,

            'item_name'=>$request->item_name,

            'item_type'=>$request->item_type,

            'is_customizable'=>$request->is_customizable,

            'sort_order'=>$request->sort_order,

            'status'=>$request->status,

            'created_at'=>now(),

            'updated_at'=>now()

        ]);

    return redirect('/admin/package-items')
        ->with(
            'success',
            'Item Added Successfully'
        );
}

public function edit($id)
{
    $isActive = 'package_item';
    $issActive = 'add_package_item';

    $item = DB::table('package_items')
                ->where('id',$id)
                ->first();

    $packages = DB::table('packages')->get();

    return view(
        'admin.package-items.edit',
        compact(
            'item',
            'packages',
            'isActive',
            'issActive'
        )
    );
}
public function delete($id)
{
    DB::table('package_items')
        ->where('id',$id)
        ->delete();

    return redirect('/admin/package-items')
            ->with(
                'success',
                'Item Deleted Successfully'
            );
}

public function index()
{
    $isActive = 'package_item';
    $issActive = 'package_item_list';

    $items = DB::table('package_items')
                ->leftJoin(
                    'packages',
                    'packages.id',
                    '=',
                    'package_items.package_id'
                )
                ->select(
                    'package_items.*',
                    'packages.package_name'
                )
                ->orderBy(
                    'package_items.id',
                    'DESC'
                )
                ->get();

    return view(
        'admin.package-items.index',
        compact('items', 'isActive', 'issActive')
    );
}

public function update(Request $request,$id)
{
    DB::table('package_items')
        ->where('id',$id)
        ->update([

            'package_id'=>$request->package_id,

            'item_name'=>$request->item_name,

            'item_type'=>$request->item_type,

            'is_customizable'=>$request->is_customizable,

            'sort_order'=>$request->sort_order,

            'status'=>$request->status,

            'updated_at'=>now()

        ]);

    return redirect('/admin/package-items')
            ->with(
                'success',
                'Item Updated Successfully'
            );
}

}
