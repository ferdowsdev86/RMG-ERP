<?php

namespace App\Http\Controllers\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;
use App\Models\Compliance\ComplianceMasterModel;

use App\Models\Compliance\ComplianceCategoryModel;
use App\Models\Compliance\ComplianceSubCategoryModel;
use App\Models\Compliance\ComplianceItemModel;

class MasterController extends Controller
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }


    public function complianceMaster()
    {
       $unit= DB::table('hr_unit')->get();
       $item= DB::table('compliance_item_models')->get();  
      // $master_report= DB::table('compliance_master_models')->get();
       $master_report = ComplianceMasterModel::with('item')->orderBy('id', 'desc')->get();



        return view('compliance.master',compact('unit','item','master_report'));
    }

    public function complianceItemListSearch(Request $request)
    {


  $master= ComplianceMasterModel::where('unit',$request->unit)->pluck('item');



return ComplianceItemModel::whereIn('id',$master)->get();

// dd()
// return $request->itemSearch;
//return ComplianceItemModel::get();

    // $master = ComplianceMasterModel::where('item',$k)->get();

      // return $master;

        foreach($request as $k => $value){
            
           return  ComplianceMasterModel::where('item',$k)->pluck('item');
            
        }


   return dd($request->all());
      
        return $data = ComplianceItemModel::where('name',$request)->get();
   
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


     // return $request;
    //  return $request->expiry_date;
    // dd($input->fields-);

   //  return $fields = json_decode($request->fields);


   

     
     $input =  json_decode($request->fields);

    //  dd($input);

//return $input->unit;

  

        $data['type'] = 'error';

        $validator = Validator::make(collect($input)->all(),[
            'unit' => 'required',
            'item' => 'required',
           'renewal_data' => 'required'

        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        

       // DB::beginTransaction();
        try {
            // dd($request->all());
            $ComplianceMasterModel = new ComplianceMasterModel();
            $ComplianceMasterModel->unit = $input->unit;
            $ComplianceMasterModel->item = $input->item;
            $ComplianceMasterModel->renewal_date = $input->renewal_data;
            $ComplianceMasterModel->expiry_date = $input->expiry_data;
            $ComplianceMasterModel->status = $input->status;
            $ComplianceMasterModel->remarks = $input->remarks;

            if ($request->hasFile('file1')) {
                $filename = pathinfo($request->file1->getClientOriginalName(), PATHINFO_FILENAME);
                 $extension = $request->file1->getClientOriginalExtension();
                 $fileNameToStore = $ComplianceMasterModel->unit.$ComplianceMasterModel->item.'.'.$extension;
                 $request->file1->storeAs('fileUploadMasterReport',$fileNameToStore,'public');
                $ComplianceMasterModel->file = $fileNameToStore;
                 ///return $fileNameToStore;
                }
            $ComplianceMasterModel->update_by = auth()->user()->id;
            $ComplianceMasterModel->created_by = auth()->user()->id;
            $ComplianceMasterModel->save();

            if ($request->hasFile('file1')) {
                $filename = pathinfo($request->file1->getClientOriginalName(), PATHINFO_FILENAME);
                 $extension = $request->file1->getClientOriginalExtension();
                 $fileNameToStore = $ComplianceMasterModel->id.'.'.$extension;
                 $request->file1->storeAs('fileUploadMasterReport',$fileNameToStore,'public');
            }
            
            $last_id = $ComplianceMasterModel->id;
        
            
            $this->logFileWrite("Item Saved", $last_id);
            Cache::forget('store_item_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';

            $data['value'] = ComplianceMasterModel::with('item')->findOrFail($last_id);
            //DB::commit();
            return response($data);
        } catch (\Exception $e) {
          //  DB::rollback();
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

    public function masterData(Request $request)
    {

return $master= ComplianceMasterModel::where('item',$request->item)->where('unit',$request->unit)->get();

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
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'unit' => "required"
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }else{
            $check_sub_category_name = ComplianceMasterModel::where('id', '!=' , $id)->where('unit',$request->unit)->where('item',$request->item)->first();
            if($check_sub_category_name){
                $data['message'][] = 'Unit Name Already exist!';
                return $data;
            }
        }

        try {
            $complianceMasterModel = ComplianceMasterModel::findOrFail($id);
            $complianceMasterModel->unit = $request->unit;
            $complianceMasterModel->item = $request->item;
            $complianceMasterModel->renewal_date = $request->renewal_data;
            $complianceMasterModel->expiry_date = $request->expiry_data;
            $complianceMasterModel->status = $request->status;
            $complianceMasterModel->remarks = $request->remarks;
            $complianceMasterModel->save();

            $this->logFileWrite("Master Updated", $id);

            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = ComplianceMasterModel::with('item')->findOrFail($complianceMasterModel->id);
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    public function mbmUnit(Request $request)
    {
        
      return $data = ComplianceMasterModel::where('item',$request->item_name)->whereIn('unit',$request->unit)->get();
   
    
    }

    public function fileUpload(Request $request)
    {

 if ($request->hasFile('file1')) {
        $filename = pathinfo($request->file1->getClientOriginalName(), PATHINFO_FILENAME);
         $extension = $request->file1->getClientOriginalExtension();
         $fileNameToStore = $request->id.'.'.$extension;
         $request->file1->storeAs('fileUploadMasterReport',$fileNameToStore,'public');
    } 
   

    }

    public function complianceReport(){


    $item = ComplianceItemModel::with('sub_category')->orderBy('id', 'desc')->get();
    $unit= DB::table('hr_unit')->get();



 //$item = ComplianceItemModel::get();

//return $item;


//dd($item);
//foreach($item as $items){

 // return $items->sub_category->category->category_name;
  
//}




// ComplianceItemModel

  //return  $comments = ComplianceCategoryModel::get();

 // return  $comments = ComplianceCategoryModel::find(1)->sub_category;

        return view('compliance.report',compact('item','unit'));

    }





    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data['type'] = 'error';
        try {
            $item = ComplianceMasterModel::findOrFail($id);
            $item->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
