<?php

namespace App\Http\Controllers\Commercial\Export\ExportEntry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExportEntryController extends Controller
{
    public function index()
    {
        $data = [];
        return view('commercial.export.export_data.index', compact('data'));
    }
}
