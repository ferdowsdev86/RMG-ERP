<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use Auth;
use DB;
use Validator;

class AuthController extends Controller
{
    public function login(Request $request) {

        $validator = Validator::make($request->all(), [ 
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) { 
            return response()->json(['error'=>$validator->errors()], 401);
        }
        

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){ 
            $token = auth()->user()->createApiToken();
            $user = auth()->user();
            if ($request->has('device_token') && $user->device_token !== $request->device_token) {
                $user->device_token = $request->device_token;
                $user->save();
            }
            
            $dbUser = DB::table('users')->where('id', auth()->user()->id)->first();
            $habi = DB::table('hr_as_basic_info')->where('associate_id', $dbUser->associate_id)->first();

            return response()->json([
                'status' => true ,
                'message' => "Success",
                'access_token' => $token,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->name,
                'as_ot' => $habi->as_ot ?? 0,
            ]);

        } else { 
            return response()->json(['status' => false , 'message' => "Invalid credentials provided, Login failed!"]);
        } 
    }

    public function index() {
        $users = User::latest()->paginate(10);

        if($users->count()) { 
            return response()->json(['status' => 'true' ,'data' => $users], 200);
        } else{ 
            return response()->json(['status' => 'false'], 401);
        }
    }  
    
    public function profile() {
        $user = User::find(auth()->user()->id);

        if($user) {
            return response()->json(['status' => 200 ,'data' => $user], 200);
        } else{ 
            return response()->json(['status' => 'false'], 401);
        }
    }  
}
