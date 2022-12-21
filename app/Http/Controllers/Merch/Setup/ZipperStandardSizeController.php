<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\ZipperStandardSize;
use App\Models\Merch\Article;
use DB, Validator;

class ZipperStandardSizeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['articles'] = article_by_id();
        $data['items'] = ZipperStandardSize::orderBy('id', 'desc')->get();
        collect($data['items'])->map(function ($q) use ($data) {
            $q->art_name =
                $data['articles'][$q->mr_article_id]->art_name ?? null;
            return $q;
        });

        return view("merch.setup.zipper_standard_size", compact("data"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data["status"] = false;

        $validator = Validator::make($request->all(), [
            "article_id" => "required|unique:mr_zipper_article_size,mr_article_id",
            "standard_price" => "required",
            "standard_size" => "required",
            "increment_price" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        try {
            $zipper_standard_size = new ZipperStandardSize();
            $zipper_standard_size->mr_article_id = $request->article_id;
            $zipper_standard_size->standard_size = $request->standard_size;
            $zipper_standard_size->standard_price = $request->standard_price;
            $zipper_standard_size->increment_price = $request->increment_price;
            $zipper_standard_size->created_by = auth()->user()->id;



            $zipper_standard_size->save();
            $zipper_standard_size->art_name = article_by_id()[$zipper_standard_size->mr_article_id]->art_name ?? null;

            $data["status"] = true;
            $data["message"] = "Data Saved Successfully";
            $data["value"] = $zipper_standard_size;
        } catch (\Throwable $th) {
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data["status"] = false;

        $validator = Validator::make($request->all(), [
            "article_id" => "required|unique:mr_zipper_article_size,mr_article_id," . $request->id,
            "standard_price" => "required",
            "standard_size" => "required",
            "increment_price" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        try {
            $zipper_standard_size = ZipperStandardSize::find($request->id);
            $zipper_standard_size->mr_article_id = $request->article_id;
            $zipper_standard_size->standard_size = $request->standard_size;
            $zipper_standard_size->standard_price = $request->standard_price;
            $zipper_standard_size->increment_price = $request->increment_price;
            $zipper_standard_size->updated_by = auth()->user()->id;



            $zipper_standard_size->save();
            $zipper_standard_size->art_name = article_by_id()[$zipper_standard_size->mr_article_id]->art_name ?? null;

            $data["status"] = true;
            $data["message"] = "Data Update Successfully";
            $data["value"] = $zipper_standard_size;
        } catch (\Throwable $th) {
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data["type"] = "error";
        try {
            $zipper_standard_size  = ZipperStandardSize::findOrFail($id);
            $zipper_standard_size ->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
        }
        return response()->json($data);
    }
}
