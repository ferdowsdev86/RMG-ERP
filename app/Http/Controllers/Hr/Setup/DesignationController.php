<?php

namespace App\Http\Controllers\Hr\Setup;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Hr\Designation;
use App\Models\Hr\designation_tree;
use App\Models\Hr\EmpType;
use Validator,DB, ACL, Cache, stdClass;

class DesignationController extends Controller
{
    #show department
    public function designation()
    {
        //ACL::check(["permission" => "hr_setup"]);
        #-----------------------------------------------------------#
        $hr_grade = DB::table('hr_grade')
                    ->orderBy('grade_sequence' ,'asc')
                    ->pluck('grade_name','id');

                    // dd($parent_id);

        $emp_type= EmpType::where('hr_emp_type_status','1')
                   ->pluck('hr_emp_type_name','emp_type_id');

        $designations= DB::table('hr_designation AS d')
            ->select(
                'd.hr_designation_id',
                'd.hr_designation_name',
                'd.hr_designation_name_bn',
                'd.hr_designation_position',
                'd.hr_designation_grade',
                'emp.hr_emp_type_name'
            )
            ->leftJoin('hr_emp_type AS emp', 'emp.emp_type_id', '=', 'd.hr_designation_emp_type')
            ->orderBy('d.hr_designation_position', 'DESC')
            ->get();
    	return view ('hr.setup.designation',compact('emp_type', 'designations','hr_grade'));
    }

public function parentget(Request $request)
    {

                $list = "<option value=\"\">Select Department Name </option>";
        if (!empty($request->hr_designation_emp_type))
        {
            $lineList  =DB::table('hr_designation')
                    ->where('hr_designation_emp_type',$request->hr_designation_emp_type)
                    ->orderBy('hr_designation_name' ,'asc')
                    ->pluck('hr_designation_name','hr_designation_id');

            foreach ($lineList as $key => $value)
            {
                $list .= "<option value=\"$key\">$value</option>";
            }
        }
        return $list;


    }


public function hierarchynew()
    {

            // $designation_master = DB::table('hr_designation')
            //         ->where('parent_id','=',0)
            //         ->get();

            $designation_for_top_managenent =designation_tree::with('subcategory')
                                ->where('parent_id',0)
                                ->get();

            $designation_for_managenent_staff=designation_tree:://setEmptype([1])
                                with('subcategory')
                                ->where('parent_id',-1)
                                ->get();

           $designation_for_worker=designation_tree:://setEmptype([1])
                    with('subcategory')
                    ->where('parent_id',-8)
                    ->get();
            // dd($designation_for_worker);

                    $hr_grade = DB::table('hr_grade')
                    ->orderBy('grade_sequence' ,'asc')
                    ->pluck('grade_name','id');

                    $emp_type= EmpType::where('hr_emp_type_status','1')
                   ->pluck('hr_emp_type_name','emp_type_id');


        return view('hr.setup.designation_hierarchy',compact( 'designation_for_top_managenent','designation_for_managenent_staff','designation_for_worker','hr_grade','emp_type'));
    }


    

// public function Tree_show(Request $request)
//  {
//             $designation_master = DB::table('hr_designation')
//                     ->where('parent_id','=',0)
//                     ->orderBy('hr_designation_name' ,'asc')
//                     ->get();
//             $data = [];
//             $parent_id=0;
//             foreach($designation_master as $key => $designation_master1){  
//             $designation_tree = $this->buildTree($parent_id);
//             }               
//             // return ($designation_tree);
//             // dd ($designation_tree);
//             return Response()->json($designation_tree);
// }


    // public function buildTree($parent_id)

    // {
    //             $designation_child = DB::table('hr_designation')
    //             ->where('parent_id','=',$parent_id)
    //             ->get();
    //             $output=[];
    //             foreach($designation_child as $key => $designation_child1){
    //                 $sub_array = [];
    //                 $sub_array['text'] = $designation_child1->hr_designation_name;
    //                 $sub_array['nodes'] =$this->buildTree($designation_child1->hr_designation_id);
    //                 $output[] = $sub_array;
    //             }
    //                // $sub_array['text'] = '<a href="https://www.w3schools.com/'.$designation_child1->hr_designation_id.'"target="_blank">'.$designation_child1->hr_designation_name.'</a>';
    //             return $output;

    //             // $designation_child = DB::table('hr_designation')
    //             // ->where('parent_id','=',$parent_id)
    //             // ->get();
    //             // $output=[];
    //             // $parentChild = [];
                
    //             // foreach($designation_child as $key => $designation_child1){
    //             // $sub_array=[];
    //             // $sub_array['text']=$designation_child1->hr_designation_name;
    //             // $sub_array['nodes']=$node++;
    //             // $output[]=$sub_array;
    //             // $childData=$this->buildTree($designation_child1->hr_designation_id);
    //             // $parentChild=array_merge_recursive($childData,$parentChild);
    //             // }
    //             //    // $sub_array['text'] = '<a href="https://www.w3schools.com/'.$designation_child1->hr_designation_id.'"target="_blank">'.$designation_child1->hr_designation_name.'</a>';
    //             // if(count($parentChild) > 0){
    //             //     $output=array_merge($output,$parentChild);
    //             // }
    //             // return $output;


    // }

    public function designationStore(Request $request)
    {
        //ACL::check(["permission" => "hr_setup"]);
        #-----------------------------------------------------------#
    	$validator= Validator::make($request->all(),[
            'hr_designation_emp_type'=>'required|max:128',
            'hr_designation_name'=>'required|max:128|unique:hr_designation',
            'hr_designation_name_bn'=>'max:255',
            'hr_designation_grade'=>'required|max:128'
    	]);

    	if($validator->fails()){
    		return back()
    			->withErrors($validator)
    			->withInput()
    			->with('error', 'Please fillup all required fields!');
    	}
    	else
        {
    		$designation= new Designation;
            $designation->hr_designation_emp_type = $request->hr_designation_emp_type;
            $designation->hr_designation_name     = $request->hr_designation_name;
            $designation->hr_designation_name_bn  = $request->hr_designation_name_bn;
            $designation->hr_designation_grade  = $request->hr_designation_grade;

    		if ($designation->save())
            {
                $this->logFileWrite("Designation saved", $designation->hr_designation_id);
                Cache::forget('designation');
                return back()
                    ->withInput()
                    ->with('success', 'Save Successful.');
            }
            else
            {
                return back()
                    ->withInput()->with('error', 'Please try again.');
            }
    	}
    }


    public function hierarchy(Request $request)
    {
        $designation = $request->designation;
        if (!empty($designation) && sizeof($designation) > 0)
        {
            foreach ($designation as $id => $position)
            {
                Designation::where('hr_designation_id', $id)
                ->update(['hr_designation_position' => $position]);

                $this->logFileWrite("Designation Hierarchy(Position) Updated", $id);
            }
        }

        return response()
            ->json(['Designation position change successful.']);
    }

    # Return Designation List by Employee Type ID
    public function getDesignationListByEmployeeTypeID(Request $request)
    {
        $list = "<option value=\"\">Select Designation Name </option>";
        if (!empty($request->employee_type_id))
        {
            $desList  = Designation::where('hr_designation_emp_type', $request->employee_type_id)
                    ->where('hr_designation_status', '1')
                    ->pluck('hr_designation_name', 'hr_designation_id');

            foreach ($desList as $key => $value)
            {
                $list .= "<option value=\"$key\">$value</option>";
            }
        }
        return $list;
    }

    public function designationDelete($id)
    {
        DB::table('hr_designation')->where('hr_designation_id', '=', $id)->delete();
        $this->logFileWrite("Designation Deleted", $id);
        Cache::forget('designation');
        return redirect('/hr/setup/designation')->with('success', "Successfuly deleted Designation");
    }

    public function designationUpdate($id)
    {
        $emp_type= EmpType::where('hr_emp_type_status','1')->pluck('hr_emp_type_name','emp_type_id');
        $designation= DB::table('hr_designation')->where('hr_designation_id', '=', $id)->first();

        $designations= DB::table('hr_designation AS d')
            ->select(
                'd.hr_designation_id',
                'd.hr_designation_name',
                'd.hr_designation_name_bn',
                'd.hr_designation_position',
                'd.hr_designation_grade',
                'emp.hr_emp_type_name'
            )
            ->leftJoin('hr_emp_type AS emp', 'emp.emp_type_id', '=', 'd.hr_designation_emp_type')
            ->orderBy('d.hr_designation_position', 'DESC')
            ->get();
        return view('/hr/setup/designation_update', compact('emp_type', 'designation','designations'));
    }

    public function designationupdateStore(Request $request)
    {
        $validator= Validator::make($request->all(),[
            'hr_designation_emp_type'=>'required|max:128',
            'hr_designation_name'=>'required|max:128',
            'hr_designation_name_bn'=>'max:255',
            'hr_designation_grade'=>'required|max:128'
        ]);


        if($validator->fails()){
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fillup all required fields!');
        }
        else
        {
            DB::table('hr_designation')->where('hr_designation_id', '=', $request->hr_designation_id)
            ->update([
                'hr_designation_emp_type' => $request->hr_designation_emp_type,
                'hr_designation_name'      =>$request->hr_designation_name,
                'hr_designation_name_bn'    =>$request->hr_designation_name_bn,
                'hr_designation_grade'    =>$request->hr_designation_grade
            ]);
            $this->logFileWrite("Designation Updated", $request->hr_designation_id);
            Cache::forget('designation');
            return redirect('/hr/setup/designation')->with('success', "Successfuly updated Designation");
        }
    }

    public function searchDesignation(Request $request)
    {
        $input = $request->all();
        $getDesignation = Designation::where('hr_designation_name', 'LIKE', '%'.$input['keyvalue'].'%')->limit(10)->get();
        $data = array();
        foreach ($getDesignation as $designation) {
            $des = new stdClass();
            $des->id = $designation['hr_designation_id'];
            $des->name = $designation['hr_designation_name'];
            $data[] = $des;
        }
        return $data;
    }

}
