<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TodolistController extends Controller
{
 
    public function login(Request $request)
    {
        if (Auth::attempt([
            'email' => $request->username,
            'password' => $request->password
        ])) {
            return response()->json(['status' => 'success']);
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }


    public function index()
    {
        $task=DB::table('makothir.todolist')->orderByDesc('created_at')->get();
        return response()->json([
            'tasks' => $task
        ], 200);
    }

    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //     ]);

    //     try {

    //     DB::table('makothir.todolist')->insert([
    //         'name' => $request->name,
    //         'task' => $request->task,
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);
    //     return response()->json([
    //         'message' => 'Task added successfully'
    //     ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'message' => 'Failed to add task',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }

        
    // }    

    public function store(Request $request)
    {
    $data = $request->all(); // 🔥 important debug

    // dd($data); // test করুন

    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    DB::table('makothir.todolist')->insert([
        'name' => $request->input('name'),
        'task' => $request->input('task'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'message' => 'Task added successfully'
    ], 200);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'task' => 'required|string|max:255',
        ]);

        $updated = DB::table('makothir.todolist')
            ->where('id', $id)
            ->update([
                'name' => $request->input('name'),
                'task' => $request->input('task'),
                'complete_date' => $request->input('complete_date'),
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return response()->json([
                'message' => 'Task not found or no changes'
            ], 404);
        }

        return response()->json([
            'message' => 'Task updated successfully'
        ]);
    }

    // 🔹 DELETE
    public function destroy($id)
    {
        $deleted = DB::table('makothir.todolist')
            ->where('id', $id)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'message' => 'Task not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }
    
}
