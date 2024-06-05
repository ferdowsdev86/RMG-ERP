<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {   
        $unitList = Unit::where('hr_unit_id','<>',5)->get();
        return view('hr.operation.announcement', compact('unitList'));
    }
    
    public function list(Request $request)
    {
    	$query = DB::table('announcements as a')
                    ->select('u.name', 'a.title', 'a.description', 'a.deadline','a.status','a.id','a.unit_id','a.title_bn')
                    ->leftJoin('users as u', 'u.id', 'a.created_by')
                    ->orderBy('a.id', 'desc');
        
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function store(Request $request)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date'
        ]);

        // Check if ID is provided in the request
        if ($request->has('id') && (int) $request->id > 0) {
            // Update existing announcement
            DB::table('announcements')
                ->where('id', $request->id)
                ->update([
                    'title' => $validatedData['title'],
                    'title_bn' => $request->title_bn,
                    'description' => $validatedData['description'],
                    'deadline' => $validatedData['deadline'],
                    'status' => $request->status,
                    'unit_id' => $request->unit_id,
                    'updated_by' => auth()->user()->id,
                    'updated_at' => now(),
                ]);
            // Return a response indicating success
            return response()->json(['status' => 'success', 'message' => 'Announcement updated successfully'], 200);
        } else {
            // Insert new announcement
            DB::table('announcements')->insert([
                'title' => $validatedData['title'],
                'title_bn' => $request->title_bn,
                'description' => $validatedData['description'],
                'deadline' => $validatedData['deadline'],
                'status' => $request->status,
                'unit_id' => $request->unit_id,
                'created_by' => auth()->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            // Return a response indicating success
            return response()->json(['status' => 'success', 'message' => 'Announcement created successfully'], 201);
        }
    }

}
