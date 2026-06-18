<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WeeklyMenuController extends Controller
{

    public function calendar()
    {
        $isActive = 'weekly_menu';
        $issActive = 'menu_calendar';

        $menus = DB::table('weekly_menus')
                    ->where('status',1)
                    ->orderBy('week_start_date')
                    ->get();

        return view(
            'admin.weekly-menus.calendar',
            compact('menus', 'isActive', 'issActive')
        );
    }

    // List Page
    public function index()
    {
        $isActive = 'weekly_menu';
        $issActive = 'weekly_menu';

        $menus = DB::table('weekly_menus')
                    ->orderBy('id','DESC')
                    ->get();

        return view(
            'admin.weekly-menus.index',
            compact('menus', 'isActive', 'issActive'    )
        );
    }

    // Add Form
    public function create()
    {
        $isActive = 'weekly_menu';
        $issActive = 'add_weekly_menu';

        return view(
            'admin.weekly-menus.create',
            compact('isActive', 'issActive')
        );
    }

    // Save Data
    public function store(Request $request)
    {
        DB::table('weekly_menus')
            ->insert([

                'title' =>
                    $request->title,

                'week_start_date' =>
                    $request->week_start_date,

                'week_end_date' =>
                    $request->week_end_date,

                'description' =>
                    $request->description,

                'status' =>
                    $request->status,

                'created_at' => now(),

                'updated_at' => now()

            ]);

        return redirect('/admin/weekly-menus')
                ->with(
                    'success',
                    'Weekly Menu Added Successfully'
                );
    }

    // Edit Form
    public function edit($id)
    {
        $menu = DB::table('weekly_menus')
                    ->where('id',$id)
                    ->first();

        return view(
            'admin.weekly-menus.edit',
            compact('menu')
        );
    }

    // Update Data
    public function update(Request $request,$id)
    {
        DB::table('weekly_menus')
            ->where('id',$id)
            ->update([

                'title' =>
                    $request->title,

                'week_start_date' =>
                    $request->week_start_date,

                'week_end_date' =>
                    $request->week_end_date,

                'description' =>
                    $request->description,

                'status' =>
                    $request->status,

                'updated_at' => now()

            ]);

        return redirect('/admin/weekly-menus')
                ->with(
                    'success',
                    'Weekly Menu Updated Successfully'
                );
    }

    // Delete
    public function delete($id)
    {
        DB::table('weekly_menus')
            ->where('id',$id)
            ->delete();

        return redirect('/admin/weekly-menus')
                ->with(
                    'success',
                    'Weekly Menu Deleted Successfully'
                );
    }
}
