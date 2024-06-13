<?php

namespace App\Http\Controllers\Api;

use App\Complain;
use App\Http\Controllers\Controller;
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

            return response()->json([
                'status' => true ,
                'message' => "Success",
                'access_token' => $token,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->name,
                'as_ot' => $habi->as_ot ?? 0,
                'as_pic' => $habi->as_pic ?? '',
                'as_gender' => $habi->as_gender ?? '',
                'menu_permission' => $menuPermissionNames,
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

    private function user_by_id($userId){
        $user = DB::table('users')->find($userId);
        return $user->name ?? '';
    }
    
    private function previousCommentsByComplain($complainId, $offset){
        $previousComments = DB::table('complain_comments')->where('complain_id', $complainId)->where('id', '!=', $offset)->orderBy('id', 'DESC')->pluck('description','created_at')->toArray();
        return $previousComments ?? '';
    }

    public function notification()
    {   
        $habi = DB::table('hr_as_basic_info')->where('associate_id', auth()->user()->associate_id)->first();
        $pending = DB::table('hr_leave_approval')
                            ->select('properties')
                            ->where('user_from', $habi->as_id)
                            ->where('status', 0)
                            ->get()
                            ->pluck('properties');

        $approved = DB::table('notifications')
                            ->select('data')
                            ->where('notifiable_id', auth()->user()->id)
                            ->where('type', 'App\Notifications\HR\LeaveApprovalNotification')
                            ->orderBy('created_at', 'DESC')
                            ->get()
                            ->pluck('data');
                            // return $approved;
        // Process pending notifications
        $pendingNotifications = [];
        foreach ($pending as $pendingItem) {
            $pendingData = json_decode($pendingItem);
            if (is_array($pendingData) && count($pendingData) > 0) {
                foreach ($pendingData as $item) {
                    if (is_object($item) && property_exists($item, 'leave_ass_id') && property_exists($item, 'leave_from') && property_exists($item, 'leave_to')) {
                        $pendingNotifications[] = "New leave application from user '{$item->leave_ass_id}' from date '{$item->leave_from}' to '{$item->leave_to}'";
                    }
                }
            }
        }

        // Process approved notifications
        $approvedNotifications = [];

        foreach ($approved as $approvedItem) {
            $approvedData = json_decode($approvedItem);

            if (is_object($approvedData) && property_exists($approvedData, 'data') && is_object($approvedData->data)) {
                $notification = new \stdClass();
                $notifiableId = $approvedData->notifiable_id;
                $notifiableType = $approvedData->notifiable_type;
                $data = $approvedData->data;
                $createdBy = $this->user_by_id($data->created_by);

                switch ($notifiableType) {
                    case 'complain_comments':
                        $complain = Complain::find($notifiableId);
                        $previousComments = $this->previousCommentsByComplain($complain->id, $data->id) ?? [];
                        $notification->title = "$createdBy comments on your complain about {$complain->emp_name}.";
                        $data->previousComments = $previousComments;
                        break;

                    case 'complain_comments_approve':
                        $complain = Complain::find($notifiableId);
                        $notification->title = "$createdBy approved your complain about {$complain->emp_name}.";
                        break;

                    case 'complain_comments_decline':
                        $complain = Complain::find($notifiableId);
                        $notification->title = "$createdBy declined your complain about {$complain->emp_name}.";
                        break;

                    case 'leave_approval':
                        $leave = LeaveApproval::find($notifiableId);
                        if ($leave->status == 1) {
                            $notification->title = "$createdBy approved your leave of {$data->start_date}.";
                        } elseif ($leave->status == 2) {
                            $notification->title = "$createdBy declined your leave of {$data->start_date}.";
                        }
                        break;

                    default:
                        continue 2; // Skip this iteration if notifiable_type is not recognized
                }

                $notification->notifiable_id = $notifiableId;
                $notification->notifiable_type = $notifiableType;
                $notification->body = $data;
                $approvedNotifications[] = $notification;
            }
        }

        return response()->json($approvedNotifications);

    }

}
