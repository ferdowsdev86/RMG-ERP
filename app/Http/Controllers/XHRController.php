<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class XHRController extends Controller
{
    public function getUsers(Request $request)
    {
        $users = User::query();

        $users = $users->select('id', 'name', 'associate_id');

        if ($request->has('s')) {
            $users = $users->where('name', 'like', '%'.$request->s.'%')->orWhere('associate_id', 'like', '%'.$request->s.'%');
        }

        $users = $users->limit(10)->get();
        // dd($users->toArray());
        $data = [];
        $users->map(function($user) use (&$data) {
            $data[] = [
                'value' => $user->id,
                'text' => $user->associate_id . ' | ' . $user->name
            ];
        });

        return response()->json($data);
    }
}