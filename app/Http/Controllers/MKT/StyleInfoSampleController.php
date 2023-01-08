<?php

namespace App\Http\Controllers\MKT;

use App\Http\Controllers\Controller;
use App\Http\Requests\mkt\StyleInfoSampleRequest;
use App\Http\Requests\mkt\StyleInfoSampleUpdateRequest;
use App\Models\MKT\StyleInfoSample;
use App\Models\MKT\StyleInfoSampleFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StyleInfoSampleController extends Controller
{
    public function getStyleSample(Request $request)
    {
        $styleSamples = StyleInfoSample::query();
        if ($request->filled('category')) $styleSamples->where('category', 'like', '%' . $request->category . '%');
        if ($request->filled('style_number')) $styleSamples->where('style_number', 'like', '%' . $request->style_number . '%');
        $styleSamples = $styleSamples->with('styleInfoSampleFeatures')->where('status', 1)->orderBy('sl', 'asc')->paginate(10000);
        return response()->json($styleSamples);
    }

    public function index()
    {
        if (auth()->user() != null) {
            $editable = auth()->user()->can(['Style MKT Edit']) ?? false;
            $deleteable = auth()->user()->can(['Style MKT Delete']) ?? false;
        } else {
            $editable = false;
            $deleteable = false;
        }
        $data['editable'] = $editable;
        $data['deleteable'] = $deleteable;
        return view('mkt.list', compact('data'));
    }


    public function create()
    {
        return view("mkt.create");
    }

    public function store(StyleInfoSampleRequest $request)
    {
        $styleInfo = $request->except('feature');

        if ($request->hasFile('image')) $styleInfo['image'] = Storage::disk('public')->put('style', $request->image);

        $styleInfoSample = StyleInfoSample::query();
        $styleInfo['sl'] = ($styleInfoSample->latest()->first()->sl ?? 0) + 1;
        $styleInfoSample = $styleInfoSample->create($styleInfo);

        foreach ($request->feature as $feature) {
            $styleInfoSample->styleInfoSampleFeatures()->create(["features" => $feature]);
        }

        return response()->json(['message' => 'Style Info Sample Store successfully.', 'status' => 200]);
    }

    public function update(StyleInfoSampleUpdateRequest $request, $id)
    {
        $styleInfo = $request->except(['feature', 'imageUrl']);
        $styleInfoSample = StyleInfoSample::find($id);

        if (isset($request->image) && $request->hasFile('image')) {
            self::deleteImage($styleInfoSample->image);
            $styleInfo['image'] = Storage::disk('public')->put('style', $request->image);
        }

        $styleInfoSample->update($styleInfo);

        $styleInfoSample->styleInfoSampleFeatures()->delete();
        foreach ($request->feature as $feature) {
            $styleInfoSample->styleInfoSampleFeatures()->create(["features" => $feature]);
        }

        return response()->json(['message' => 'Style Info Sample Updated successfully.', 'status' => 200]);
    }

    public function updateImage($id)
    {
        $styleInfoSample = StyleInfoSample::find($id);
        self::deleteImage($styleInfoSample->image);
        $image = Storage::disk('public')->put('style', request('image'));
        $styleInfoSample->update(['image' => $image]);
        return response()->json(['message' => 'Style Info Sample Image Update successfully.', 'status' => 200]);
    }

    public function delete($id)
    {
        $styleInfoSample = StyleInfoSample::find($id);
        self::deleteImage($styleInfoSample->image);
        $styleInfoSample->delete();
        return response()->json(['message' => 'Style Info Sample Delete successfully.', 'status' => 200]);
    }

    private function deleteImage($image)
    {
        if ($image) {
            $array = explode('storage/', $image);
            $image = end($array);
            if (Storage::disk('public')->exists($image)) Storage::disk('public')->delete($image);
        }
    }

}
