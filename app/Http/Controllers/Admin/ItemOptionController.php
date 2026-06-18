<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemOptionController extends Controller
{

public function index()
{
    $isActive = 'package_item';
    $issActive = 'item_options';

    $options = DB::table('item_options')
                ->leftJoin(
                    'package_items',
                    'package_items.id',
                    '=',
                    'item_options.package_item_id'
                )
                ->select(
                    'item_options.*',
                    'package_items.item_name'
                )
                ->orderBy('item_options.id','DESC')
                ->get();

    return view(
        'admin.item-options.index',
        compact('options', 'isActive', 'issActive')
    );
}

    public function create()
{
    $isActive = 'package_item';
    $issActive = 'add_item_options';


    $items = DB::table('package_items')
                ->where('status',1)
                ->where('is_customizable',1)
                ->orderBy('item_name')
                ->get();

    return view(
        'admin.item-options.create',
        compact('items', 'isActive', 'issActive')
    );
}

public function store(Request $request)
{
    DB::table('item_options')
        ->insert([

            'package_item_id' =>
                $request->package_item_id,

            'option_name' =>
                $request->option_name,

            'extra_price' =>
                $request->extra_price,

            'status' =>
                $request->status,

            'created_at' => now(),

            'updated_at' => now()

        ]);

    return redirect('/admin/item-options')
            ->with(
                'success',
                'Option Added Successfully'
            );
}

public function edit($id)
{
    $isActive = 'package_item';
    $issActive = 'item_options';

    $option = DB::table('item_options')
                ->where('id',$id)
                ->first();

    $items = DB::table('package_items')
                ->where('status',1)
                ->orderBy('item_name')
                ->get();

    return view(
        'admin.item-options.edit',
        compact(
            'option',
            'items',
            'isActive',
            'issActive'
        )
    );
}

public function update(Request $request,$id)
{
    DB::table('item_options')
        ->where('id',$id)
        ->update([

            'package_item_id' =>
                $request->package_item_id,

            'option_name' =>
                $request->option_name,

            'extra_price' =>
                $request->extra_price,

            'status' =>
                $request->status,

            'updated_at' => now()

        ]);

    return redirect('/admin/item-options')
            ->with(
                'success',
                'Option Updated Successfully'
            );
}
public function delete($id)
{
    DB::table('item_options')
        ->where('id',$id)
        ->delete();

    return redirect('/admin/item-options')
            ->with(
                'success',
                'Option Deleted Successfully'
            );
}


}
