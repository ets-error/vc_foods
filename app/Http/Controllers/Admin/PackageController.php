<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    public function create()
{
    $isActive = 'packages';
    $issActive = 'add_packages';

    $categories = DB::table('categories')
                    ->where('status',1)
                    ->orderBy('name')
                    ->get();

    return view(
        'admin.packages.create',
        compact('categories', 'isActive', 'issActive')
    );
}

public function index()
{
    $isActive = 'packages';
    $issActive = 'packages_list';

    $packages = DB::table('packages')
                    ->leftJoin(
                        'categories',
                        'categories.id',
                        '=',
                        'packages.category_id'
                    )
                    ->select(
                        'packages.*',
                        'categories.name as category_name'
                    )
                    ->orderBy('packages.id','DESC')
                    ->get();

    return view(
        'admin.packages.index',
        compact('packages', 'isActive', 'issActive')
    );
}
public function store(Request $request)
{
    $image='';

    if($request->hasFile('image'))
    {
        $image=time().'.'.$request->image->extension();

        $request->image->move(
            public_path('uploads/packages'),
            $image
        );
    }

    DB::table('packages')->insert([

        'category_id' => $request->category_id,

        'package_name' => $request->package_name,

        'price' => $request->price,

        'image' => $image,

        'short_description' =>
            $request->short_description,

        'description' =>
            $request->description,

        'status' =>
            $request->status,

        'created_at' => now(),

        'updated_at' => now()

    ]);

    return redirect('/admin/packages')
        ->with('success',
        'Package Added Successfully');
}

public function edit($id)
{
    $isActive = 'packages';
    $issActive = 'packages_list';

    $package = DB::table('packages')
                    ->where('id',$id)
                    ->first();

    $categories = DB::table('categories')
                        ->where('status',1)
                        ->orderBy('name')
                        ->get();

    return view(
        'admin.packages.edit',
        compact(
            'package',
            'categories',
            'isActive',
            'issActive'
        )
    );
}

public function update(Request $request,$id)
{
    $package = DB::table('packages')
                    ->where('id',$id)
                    ->first();

    $image = $package->image;

    if($request->hasFile('image'))
    {
        if(
            $image!='' &&
            file_exists(
                public_path('uploads/packages/'.$image)
            )
        )
        {
            unlink(
                public_path('uploads/packages/'.$image)
            );
        }

        $image=time().'.'.$request->image->extension();

        $request->image->move(
            public_path('uploads/packages'),
            $image
        );
    }

    DB::table('packages')
        ->where('id',$id)
        ->update([

            'category_id'=>$request->category_id,

            'package_name'=>$request->package_name,

            'price'=>$request->price,

            'short_description'=>
                $request->short_description,

            'description'=>
                $request->description,

            'status'=>$request->status,

            'image'=>$image,

            'updated_at'=>now()

        ]);

    return redirect('/admin/packages')
        ->with(
            'success',
            'Package Updated Successfully'
        );
}


public function delete($id)
{
    $package = DB::table('packages')
                    ->where('id',$id)
                    ->first();

    if($package)
    {
        if(
            $package->image!='' &&
            file_exists(
                public_path(
                    'uploads/packages/'.$package->image
                )
            )
        )
        {
            unlink(
                public_path(
                    'uploads/packages/'.$package->image
                )
            );
        }

        DB::table('packages')
            ->where('id',$id)
            ->delete();
    }

    return redirect('/admin/packages')
        ->with(
            'success',
            'Package Deleted Successfully'
        );
}

}
