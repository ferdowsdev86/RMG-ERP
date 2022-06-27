<?php
namespace App\Http\Controllers\Commercial\Import\BTB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BTBController extends Controller
{
    public function index()
    {
        $data['data'] = [];
        return view('commercial.import.BTB.index',$data);
    }
}
