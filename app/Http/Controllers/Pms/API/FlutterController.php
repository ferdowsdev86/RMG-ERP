<?php

namespace App\Http\Controllers\Pms\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Flutter;
use DB;

class FlutterController extends Controller
{
    public function index()
    {
        try {
            return response()->json(Flutter::all(), 200);
        }catch (\Throwable $th){
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
