<?php

namespace App\Http\Controllers\Compliance;

use App\Models\Compliance\ComplianceCategoryModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    public function complianceCategory()
    {
        $data['category'] = ComplianceCategoryModel::orderBy('id', 'desc')->get();
        return view('compliance.category',compact('data'));
       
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
       

        $input = $request->all();
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'category_name' => 'required|unique:compliance_category_models,category_name',
            
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        $data['type'] = 'error';
        try {

            $category = new ComplianceCategoryModel();
            $category->category_name = $request->category_name;
            $category->remarks = $request->remarks;
            $category->status = $request->status;
            $category->created_at = date('Y-m-d H:i:s');
            $category->created_by = auth()->user()->id;
            $category->save();

            $last_id = $category->id;
            $this->logFileWrite("Category Saved", $last_id);
            $data['value'] = $category;
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';

            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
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
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "category_name" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('compliance_category_models')->where([['category_name',$request->category_name],['id','<>',$request->id]])->exists())
            {
                $data["message"] = "The name is already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $category = ComplianceCategoryModel::find($id);
            $category->update(collect($request->all())->except(['id','index'])->merge([
                'update_by'=>auth()->user()->id  
            ])->all());
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
    
            $data["value"] = $category;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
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
            $bank = ComplianceCategoryModel::findOrFail($id);
            $bank->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
