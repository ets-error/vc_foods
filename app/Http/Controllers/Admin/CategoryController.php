<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\DB as FacadesDB;

class CategoryController extends Controller
{
    public function index()
    {


        $isActive = 'categories';
        $issActive = 'categories';
        $categories = FacadesDB::table('categories')
                        ->latest()
                        ->get();

        return view(
            'admin.categories.index',
            compact('categories','isActive','issActive')
        );
    }

    public function create()
    {
        $isActive = 'categories';
        $issActive = 'create_category';

        return view('admin.categories.create')->with(compact('isActive','issActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $image='';

        if($request->hasFile('image'))
        {
            $image=time().'.'.$request->image->extension();

            $request->image->move(
                public_path('uploads/categories'),
                $image
            );
        }

        FacadesDB::table('categories')->insert([

            'name' => $request->name,

            'description' => $request->description,

            'image' => $image,

            'status' => $request->status,

            'created_at' => now(),

            'updated_at' => now()

        ]);

        return redirect('/admin/categories')
               ->with('success','Category Added Successfully');
    }

    public function edit($id)
{

        $isActive = 'categories';
        $issActive = 'edit_category';
    $category = FacadesDB::table('categories')
                    ->where('id',$id)
                    ->first();

    return view(
        'admin.categories.edit',
        compact('category','isActive','issActive')
    );
}

public function update(Request $request,$id)
{
    $category = FacadesDB::table('categories')
                    ->where('id',$id)
                    ->first();

    $image = $category->image;

    if($request->hasFile('image'))
    {
        if($image!='' && file_exists(public_path('uploads/categories/'.$image)))
        {
            unlink(public_path('uploads/categories/'.$image));
        }

        $image = time().'.'.$request->image->extension();

        $request->image->move(
            public_path('uploads/categories'),
            $image
        );
    }

    FacadesDB::table('categories')
        ->where('id',$id)
        ->update([

            'name'=>$request->name,

            'description'=>$request->description,

            'image'=>$image,

            'status'=>$request->status,

            'updated_at'=>now()

        ]);

    return redirect('/admin/categories')
            ->with('success','Category Updated Successfully');
}

public function delete($id)
{
    $category = FacadesDB::table('categories')
                    ->where('id',$id)
                    ->first();

    if($category)
    {
        if(
            $category->image!='' &&
            file_exists(public_path('uploads/categories/'.$category->image))
        )
        {
            unlink(
                public_path('uploads/categories/'.$category->image)
            );
        }

        FacadesDB::table('categories')
            ->where('id',$id)
            ->delete();
    }

    return redirect('/admin/categories')
            ->with('success','Category Deleted Successfully');
}
}
