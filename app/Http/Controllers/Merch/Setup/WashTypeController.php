<?php

namespace App\Http\Controllers\Merch\Setup;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\WashType;
use App\Models\Merch\WashCategory;
use Validator, DB;
class WashTypeController extends Controller
{
    public function showForm(){

    	$washList= WashType::with('mr_wash_category')->orderBy('id', "DESC")->get();
    	//$washList= WashType::orderBy('id', "DESC")->get();
        
        $washCategory = WashCategory::pluck('category_name','id')->toArray();
        //dd($washList);
    	return view('merch.setup.wash_type', compact('washList','washCategory'));
    }
    
    public function saveForm(Request $request){
    	$validator= Validator::make($request->all(),[
            'wash_category'=>'required',
            'wash_name'=>'required'
            
    	]);
    	if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                toastr()->error($message);
            }
            return back();
        }
        $input = $request->all();
        try {
            $id = WashType::insertGetId([
                'mr_wash_category_id'=>$request->wash_category,
                'wash_name' => $request->wash_name,
                'process_time'=>$request->process_time,
                'chemical'=>$request->chemical,
                'consumption_rate' => $request->consumption_rate,
                'created_by' => auth()->user()->id
            ]);

            $this->logFileWrite("Wash Type Entry Saved", $id );
            toastr()->success("Wash Type Saved Successfully!");
            return back();
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }
    public function editForm($id){
    	$wash= WashType::where('id', $id)->first();
        // dd($wash);exit;
        $category_name=DB::table('mr_wash_category')->select('id','category_name')->get();
        //dd($category_name);exit;
        $s_id = $wash->mr_wash_category_id;


    	return view('merch/setup/wash_type_edit', compact('wash','category_name','s_id'));
    }

    public function updateForm(Request $request){
    	// dd($request->all());
    	$validator= Validator::make($request->all(),[
    		'wash_name' => 'required|max:45|unique:mr_wash_type,wash_name,'.$request->id
    	]);
    	if($validator->fails())
    	{
    		return back()
    			->withInput()
    			->with('error', "Incorrect Input!!");
    	}
    	else{
    		WashType::where('id', $request->id)
		    		->update([
                        'mr_wash_category_id'=>$request->wash_category,
		    			'wash_name' => $request->wash_name,
		    			'process_time'=>$request->process_time,
                        'chemical'=>$request->chemical,
                        'consumption_rate' => $request->consumption_rate
		    		]);

            $this->logFileWrite("Wash Type Entry Updated", $request->id );
    		return back()
    			->with('success', "Wash Type updated Successfully!");
    	}
    }

    public function updateAjax(Request $request)
    {
        $input = $request->all();
       //dd($input);
        $data['type'] = 'error';
        $input['wash_type_name'] = $this->quoteReplaceHtmlEntry($input['wash_type_name']);
        $input['updated_by'] = auth()->user()->id;
        try {
          $getType = WashType::where('id', $input['wash_type_id'])
          ->update([
              'wash_name' => $input['wash_type_name'],
              'mr_wash_category_id' => $input['wash_category_id'],
              'process_time' => $input['process_time'],
              'chemical' => $input['chemical_time'],
              'consumption_rate' => $input['consumption_time'],
              'updated_by' =>auth()->user()->id
        ]);

          $this->logFileWrite("Wash Type Updated",  $input['wash_type_id']);
          $data['category_name'] = DB::table('mr_wash_category')
                ->where('id', $input['wash_category_id'])
                ->pluck('category_name')
                ->first();
          $data['type'] = 'success';
          $data['msg'] = 'Wash Type Successfully updated';
            
          return $data;
        } catch (\Exception $e) {
          $data['msg'] = $e->getMessage();
          return $data;
        }
    }
    public function deleteWash($id){
    	WashType::where('id', $id)->delete();

        $this->logFileWrite("Wash Type Deleted", $id );
    	return redirect('merch/setup/wash_type')
    			->with('Success', "Wash Type deleted Successfully!!");
    }



    public function saveWashCategory(Request $request){
        $validator= Validator::make($request->all(),[
            'wash_category' => 'required'
            
        ]);
        if($validator->fails())
        {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!!");
        }
        else{
            WashCategory::insert([
                'category_name' => $request->wash_category
                
            ]);

            $this->logFileWrite("Wash Category Saved", DB::getPdo()->lastInsertId() );
            return back()->with('success', "Wash Category Added!");
            }
        }
}
