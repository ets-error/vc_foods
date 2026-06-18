<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

public function profile(Request $request)
{

    $customer = DB::table('customers')

        ->where(
            'id',
            $request->customer_id
        )

        ->first();

    return response()->json([

        'status' => true,

        'customer' => $customer

    ]);

}

public function updateProfile(Request $request)
{

    DB::table('customers')

        ->where(
            'id',
            $request->customer_id
        )

        ->update([

            'name' => $request->name,

            'mobile' => $request->mobile,

            'email' => $request->email,

            'address' => $request->address,

            'city' => $request->city,

            'province' => $request->province,

            'postal_code' => strtoupper(
                $request->postal_code
            ),

            'updated_at' => now()

        ]);

    return response()->json([

        'status' => true,

        'message' =>
            'Profile Updated'

    ]);

}

public function register(Request $request)
{

    $check = DB::table('customers')

        ->where('email',$request->email)

        ->first();

    if($check)
    {
        return response()->json([

            'status'=>false,

            'message'=>'Email Already Exists'

        ]);
    }

    $id = DB::table('customers')

        ->insertGetId([

            'name' => $request->name,

            'mobile' => $request->mobile,

            'email' => $request->email,

            'password' => Hash::make(
                $request->password
            ),

            'address' => $request->address,

            'city' => $request->city,

            'province' => $request->province,

            'postal_code' => strtoupper(
                $request->postal_code
            ),

            'status' => 1,

            'created_at' => now(),

            'updated_at' => now()

        ]);

    return response()->json([

        'status' => true,

        'message' => 'Registration Successful',

        'customer_id' => $id

    ]);

}

    public function login(Request $request)
    {

        $customer = DB::table('customers')

            ->where('email',$request->email)

            ->first();

        if(!$customer)
        {
            return response()->json([

                'status'=>false,

                'message'=>'Invalid Email'

            ]);
        }

        if(
            !Hash::check(
                $request->password,
                $customer->password
            )
        )
        {
            return response()->json([

                'status'=>false,

                'message'=>'Invalid Password'

            ]);
        }

        return response()->json([

            'status'=>true,

            'message'=>'Login Success',

            'customer'=>$customer

        ]);

    }

}
