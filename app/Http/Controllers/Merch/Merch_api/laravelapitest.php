<?php

namespace App\Http\Controllers\Merch\Merch_api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class laravelapitest extends Controller
{
    public function buyerinfo(){
    	$buyer=DB::table('mr_buyer')->get();

    	return Response()->json([
            	'success'=> true,
            	'data'=>$buyer
            ]);
    }
}
