<?php

namespace App\Http\Controllers\MKT;

use App\Http\Controllers\Controller;
use App\Http\Requests\mkt\StyleInfoSampleRequest;
use App\Models\MKT\StyleInfoSample;
use App\Models\MKT\StyleInfoSampleFeature;
use Illuminate\Support\Facades\Storage;

class StyleInfoSampleController extends Controller
{
    public function index()
    {
        $styleInfoSamples = StyleInfoSample::query()->with('styleInfoSampleFeatures')->where('status', 1)->orderBy('sl', 'asc')->paginate(1000);
        return view('mkt.list')->with(['styleInfoSamples' => $styleInfoSamples]);
    }

    public function create()
    {
        return view("mkt.create");
    }

    public function store(StyleInfoSampleRequest $request)
    {
        $styleInfo = $request->except('feature');

        if ($request->hasFile('image')) $styleInfo['image'] = Storage::disk('public')->put('style', $request->image);


        $styleInfoSample = StyleInfoSample::create($styleInfo);

        foreach (explode(",", $request->feature) as $feature) {
            $styleInfoSample->styleInfoSampleFeatures()->save(new StyleInfoSampleFeature(["features" => $feature]));
        }

        return response()->json(['message' => 'Style Info Sample Store successfully.', 'status' => 200]);
    }

}
