<?php

namespace App\Http\Controllers\Api;

use App\Complain;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use App\Models\Hr\LeaveApproval;
use Illuminate\Http\Request;
use App\User;
use Auth;
use DB;
use Hash;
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

        // Determine if the input is an email or associate_id
        $loginField = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'associate_id';

        if(Auth::attempt([$loginField => $request->email, 'password' => $request->password])){ 
            $token = auth()->user()->createApiToken();
            $user = auth()->user();
            if ($request->has('device_token') && $user->device_token !== $request->device_token) {
                $user->device_token = $request->device_token;
                $user->save();
            }
            
            $dbUser = DB::table('users')->where('id', auth()->user()->id)->first();
            $habi = DB::table('hr_as_basic_info')->where('associate_id', $dbUser->associate_id)->first();

            $menuPermissions = auth()->user()->getAllPermissions();
            $menuPermissionNames = $menuPermissions->pluck('name')->all();

            $noti_count = DB::table('notifications')
                            ->where('notifiable_id', auth()->user()->id)
                            ->where('type', 'App\Notifications\HR\LeaveApprovalNotification')
                            ->whereNull('app_read_at')
                            ->count();

            return response()->json([
                'status' => true ,
                'message' => "Success",
                'access_token' => $token,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->name,
                'as_ot' => $habi->as_ot ?? 0,
                'as_pic' => $habi->as_pic ?? '',
                'as_gender' => $habi->as_gender ?? '',
                'noti_count' => $noti_count,
                'menu_permission' => $menuPermissionNames,
                'superadmin' => auth()->user()->hasRole('Super Admin')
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
    
    public function passwordReset(Request $request) {
        $validator = Validator::make($request->all(), [
            'oldPassword' => 'required|string|min:6',
            'newPassword' => 'required|string|min:6|confirmed',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['type' => 'error', 'msg' => 'Validation failed', 'errors' => $validator->errors()], 400);
        }
    
        $user = auth()->user();
    
        if (!Hash::check($request->oldPassword, $user->password)) {
            return response()->json(['type' => 'error', 'msg' => 'Old password is incorrect'], 400);
        }
    
        $user->password = Hash::make($request->newPassword);
        $user->save();
    
        return response()->json(['type' => 'success', 'msg' => 'Password updated successfully']);
    }    
    
    public function profile() {
        $user = DB::table('hr_as_basic_info')
                    ->select('as_pic','as_name','associate_id','as_gender')
                    ->where('associate_id', auth()->user()->associate_id)
                    ->first();

        if($user) {
            return response()->json(['status' => 200 ,'data' => $user], 200);
        } else{ 
            return response()->json(['status' => 'false'], 401);
        }
    }

    public function permission($associateId)
    {
        $data['type'] = 'error';
        try {
            $getUser = User::where('associate_id', $associateId)->first();
            if($getUser == null){
                $data['message'] = 'No user found!';
                return response()->json($data);
            }
            $user = $user = User::find($getUser->id);
            $directPermissions = $user->permissions;

            // Permissions via roles
            $rolePermissions = $user->getRoleNames();

            // All permissions (direct + via roles)
            $allPermissions = $user->getAllPermissions();

            // Output results
            $data = [
                'direct_permissions' => collect($directPermissions)->pluck('name')->values(),
                'roles' => $rolePermissions,
                'permissions' => collect($allPermissions)->pluck('name')->values(),
            ];
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

}
