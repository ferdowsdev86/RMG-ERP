<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Validator;

class FactoryCapacityController extends Controller
{
    public function index()
    {
        $data['units'] = unit_authorization_by_id();
        $months = [];
        for ($i=0;$i < 12; $i++) { 
            $months[] = ["key"=>sprintf("%02d", $i+1),"value"=>date('M',strtotime('January +'.$i.' Month'))];
        }
        $data['months'] = $months;
        $data['year'] = date('Y');
        return view('merch.setup.factory-capacity', compact('data'));
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        $validator = Validator::make($request->all(), [
            'team_name' => 'required|unique:mr_teams,team_name',
            'buyer_id' => 'required',

        ], ['buyer_id.required' => 'The buyer field is required']);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['msg'][] = $message;
            }
            return response()->json($data);
        }
        DB::beginTransaction();
        try {
            $team = MrTeam::create([
                'team_name' => $request->team_name,
                'mr_buyer_id' => $request->buyer_id,
                'created_by' => auth()->user()->id,
            ]);

            if ($request->has('team_users') && count($request->team_users) > 0) {
                $users = [];
                foreach ($request->team_users as $key => $value) {
                    if (!empty($value['user_id']) && !empty($value['team_lead'])) {
                        $users[$value['user_id']] = ['team_lead' => $value['team_lead']];
                    }
                }
                $team->team_user()->sync($users);
            }
            $data['status'] = 'success';
            $data['msg'] = 'Team Data Saved Successfully';
            $data['value'] = MrTeam::with('buyer', 'users')->findOrFail($team->id);
            Cache::forget('team_permission');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['msg'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update($id, Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        $validator = Validator::make($request->all(), [
            'team_name' => 'required|unique:mr_teams,team_name,' . $id,
            'buyer_id' => 'required',

        ], ['buyer_id.required' => 'The buyer field is required']);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['msg'][] = $message;
            }
            return response()->json($data);
        }
        DB::beginTransaction();
        try {
            $team = MrTeam::with('buyer', 'team_user')->findOrFail($request->id);
            $team->update([
                'team_name' => $request->team_name,
                'mr_buyer_id' => $request->buyer_id,
                'updated_by' => auth()->user()->id,
            ]);

            if ($request->has('team_users') && count($request->team_users) > 0) {
                $users = [];
                foreach ($request->team_users as $key => $value) {
                    if (!empty($value['user_id']) && !empty($value['team_lead'])) {
                        $users[$value['user_id']] = ['team_lead' => $value['team_lead']];
                    }
                }
                $team->team_user()->sync($users);
            }
            $data['status'] = 'success';
            $data['msg'] = 'Team Data Updated Successfully';
            $data['value'] = MrTeam::with('buyer', 'users')->findOrFail($team->id);
            Cache::forget('team_permission');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['msg'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function destroy($id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $team = MrTeam::with('team_user')->findOrFail($id);

            if (!$team->team_user->isEmpty()) {
                $team->team_user()->detach();
            }
            $data['status'] = 'success';
            $data['msg'] = 'Team Data Deleted Successfully';
            Cache::forget('team_permission');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['msg'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function buyer_wise_user_list($buyer_id)
    {
        try {
            $users = User::whereNotNull('buyer_permissions')->get();
            $users = collect($users)->filter(function ($q) use ($buyer_id) {
                return in_array($buyer_id, explode(",", $q->buyer_permissions));
            })->map(function ($q) {
                $q->user_name = $q->associate_id . ' - ' . $q->name;
                return $q;
            })->values();
            return response()->json($users);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }

    public function user_wise_team_list(Request $request)
    {
        try {
            $teams = collect(DB::table('mr_team_user')
                    ->join('mr_teams', 'mr_team_user.mr_team_id', '=', 'mr_teams.id')
                    ->where('mr_team_user.user_id', auth()->user()->id)
                    ->select('mr_teams.id', 'mr_teams.team_name')
                    ->get())->pluck('team_name', 'id');
            return response()->json($teams);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }
    public function buyer_wise_team_list(Request $request)
    {
        try {
            $teams = MrTeam::toBase()->whereIn('mr_buyer_id',$request->buyers)->pluck('team_name','id');
            return response()->json($teams);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }
}
