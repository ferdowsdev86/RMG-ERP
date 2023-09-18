<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use App\Models\Merch\Country;
use App\Models\Merch\McatItem;
use App\Models\Merch\PaymentTerm;
use App\Models\Merch\Supplier;
use App\Models\Merch\SupplierAddress;
use App\Models\Merch\SupplierBankAccount;
use App\Models\Merch\SupplierContact;
use App\Models\Merch\SupplierItemType;
use App\Models\Merch\SupplierPaymentTerm;
use App\Services\Common\CommonService;
use App\Traits\FileUpload;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Validator, DB;
use Yajra\DataTables\DataTables;

class SupplierController extends Controller
{
    use FileUpload;
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    public function showForm()
    {

        $unit_id = DB::table('users')
            ->select('hr_as_basic_info.as_unit_id')
            ->join('hr_as_basic_info','users.associate_id','=','hr_as_basic_info.associate_id')
            ->where('id',Auth::id())
            ->pluck('as_unit_id')
            ->first();
    	$countryList= Country::pluck('cnt_name', 'cnt_id');

        $itemList = DB::table("mr_material_category")
                ->get();
    	return view('merch.setup.supplier', compact('countryList','itemList','unit_id'));
    }

    public function getData(Request $request)
    {
        DB::statement(DB::raw('set @rownum=0'));
        $data = DB::table('mr_supplier AS s')
                ->select(
                    's.*',
                    'c.cnt_name')
                ->leftJoin('mr_country AS c', 's.cnt_id', 'c.cnt_id')
                ->orderBy('sup_id', 'DESC')
                ->get();
                //dd($data);
        $supContactPerson= DB::table('mr_sup_contact_person_info')
            ->get()->toArray();
        $getContactPerson = collect($supContactPerson)->groupBy('sup_id',true)->map(function($row) {
            return collect($row)->pluck('scp_details')->toArray();
        });

        $items = DB::table('mr_supplier_item_type as itemtype')
        ->leftJoin('mr_material_category AS c','itemtype.mcat_id','=','c.mcat_id')
        ->get()->toArray();
        $getItems = collect($items)->groupBy('mr_supplier_sup_id',true)->map(function($row) {
            return collect($row)->pluck('mcat_name')->toArray();
        });

        return DataTables::of($data)
        ->addIndexColumn()
        ->addColumn('item_type', function ($data) use ($getItems) {
            if(isset($getItems[$data->sup_id]) && count($getItems[$data->sup_id]) > 0){
              return implode(', ',$getItems[$data->sup_id]);
            }
            return '';
        })
        ->addColumn('contact_person', function ($data) use ($getContactPerson) {
            if(isset($getContactPerson[$data->sup_id]) && count($getContactPerson[$data->sup_id]) > 0){
              return implode(', ',$getContactPerson[$data->sup_id]);
            }
            return '';
        })

        // ->addColumn('status', function ($data) {
        //     return $data->status == 2 ? 'Approved' : "Pending";
        // })

        ->addColumn('action', function ($data) {
            if(auth()->user()->hasRole('Super Admin')){
                // return '<div class="btn-group"><a type="button" class="btn btn-sm btn-primary generate-drawer text-white" title="Update" data-url="'.url('merch/setup/supplier_edit/'.$data->sup_id).'" data-headline="'.$data->sup_name.'"><i class="ace-icon fa fa-pencil bigger-120"></i></a><a href="'.url('merch/setup/supplier_delete/'.$data->sup_id).'" type="button" class="btn btn-sm btn-danger" onclick=\'return confirm("Are you sure you want to delete this supplier?");\' title="Delete"><i class="ace-icon fa fa-trash bigger-120"></i></a></div>';
            return '<div class="btn-group"><a type="button" class="btn btn-sm btn-primary generate-drawer text-white" title="Update" data-url="'.url('merch/setup/supplier_edit/'.$data->sup_id).'" data-headline="'.$data->sup_name.'"><i class="ace-icon fa fa-pencil bigger-120"></i></a></div>';
            }
            
        })
        ->rawColumns(['DT_RowIndex', 'supplier_name', 'sup_type', 'item_type','sup_address', 'contact_person','action'])
        ->make(true);
    }

    public function saveData(Request $request){

        $validator= Validator::make($request->all(),[
            'sup_name' => 'required|max:150',
            'cnt_id' => 'required|max:11',
            'sup_address' => 'required|max:128',
            'sup_type' => 'required|max:11'
        ]);
        if($validator->fails()){
            return back()
            ->withInput()
            ->withErrors($validator);
        }

        try {
            $data= new Supplier();
            $data->cnt_id = $request->cnt_id ;
            $data->unit_id = $request->unit_id;
            $data->sup_name = $this->quoteReplaceHtmlEntry($request->sup_name) ;
            $data->sup_address = $this->quoteReplaceHtmlEntry($request->sup_address) ;
            $data->sup_type = $request->sup_type ;

            if($data->save()){
                $last_id = $data->id;
                $id= Supplier::orderBy('sup_id', 'DESC')->pluck('sup_id')->first();
                for($i=0; $i<sizeof($request->scp_details); $i++){
                    SupplierContact::insert([
                        'sup_id' => $id,
                        'scp_details' => $request->scp_details[$i],
                    ]);
                }

                if(!empty($request->items)){
                    for($i=0; $i<sizeof($request->items); $i++){
                        SupplierItemType::insert([
                            'mr_supplier_sup_id' => $last_id,
                            'mcat_id' => $request->item_id[$i],
                        ]);
                    }

                  $this->logFileWrite("Supplier Saved", $last_id);

                }

                if (Cache::has('supplier_by_id')){
                    Cache::forget('supplier_by_id');
                }
                return back()->with('success', "Saved Successfully!!");
            }
            else{
                return back()->with('error', 'Error saving data!!');
            }
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
            $bug1 = $e->errorInfo[2];
            if($bug == 1062){
                return back()->with('error', "Supplier Name Already Exists");
            }
            return back()->with('error', $bug1);
        }

    }
    public function ajaxSaveSupplier(Request $request){

        $request->validate([
            'sup_name'    => 'required',
            'cnt_id'      => 'required',
            'sup_address' => 'required',
            'sup_type'    => 'required'
        ]);
        $data = array();
        $data['type'] = 'error';
        $input = $request->all();
        // check existing supplier
        $input['sup_name'] = $this->quoteReplaceHtmlEntry($request->sup_name);
        $supplier = Supplier::checkExistSupplier($input);

        if($supplier != null){
            $data['message'] = ' This Supplier already exists';
            return response()->json($data);
        }

        DB::beginTransaction();
        try {
            $sup= new Supplier();
            $sup->cnt_id = $request->cnt_id ;
            $sup->sup_name = $this->quoteReplaceHtmlEntry($request->sup_name);
            $sup->sup_address = $this->quoteReplaceHtmlEntry($request->sup_address);
            $sup->sup_type = $request->sup_type;
            $sup->created_by = auth()->user()->id;

            if($sup->save()){
                $last_id = $sup->id;
                if(count($request->scp_details) > 0){
                    for($i=0; $i<sizeof($request->scp_details); $i++){
                        if($request->scp_details[$i] != null){
                            SupplierContact::insert([
                                'sup_id' => $last_id,
                                'scp_details' => $request->scp_details[$i],
                            ]);
                        }
                    }
                }
                if(count($request->items) > 0){
                    for($i=0; $i<sizeof($request->items); $i++){
                        SupplierItemType::insert([
                            'mr_supplier_sup_id' => $last_id,
                            'mcat_id' => $request->items[$i],
                        ]);
                    }
                }
                if (Cache::has('supplier_by_id')){
                    Cache::forget('supplier_by_id');
                }
                $this->logFileWrite("Supplier Saved", $last_id);
                $data['type'] = 'success';
                $data['message'] = "Supplier successfully done.";
                DB::commit();
            }
            else{
                $data['message'] = "Something Wrong!, Please try again!";
            }

            $data['url'] = url()->previous();
            $data['value'] = $sup;
            return response()->json($data);

        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }
    }
    public function SupplierDelete($id){

        DB::beginTransaction();
        try {
            Supplier::where('sup_id', $id)->delete();
            SupplierContact::where('sup_id', $id)->delete();
            SupplierItemType::where('mr_supplier_sup_id', $id)->delete();
            $this->logFileWrite("Supplier Deleted", $id);
            DB::commit();
            toastr()->success('Supplier  Deleted Successfully!!');
            if (Cache::has('supplier_by_id')){
                Cache::forget('supplier_by_id');
            }
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }

    }
    public function SupplierEdit($id){

        #-----------------------------------------------------------#
        $countryList= Country::pluck('cnt_name', 'cnt_id');
        $supplier= Supplier::where('sup_id', $id)->first();
        $sup_contact= SupplierContact::where('sup_id', $id)->get();
        $sup_category = DB::table("mr_supplier_item_type")
                     ->where('mr_supplier_sup_id',$id)
                     ->pluck('mcat_id')->toArray();

        $unit_id = DB::table('users')
            ->select('hr_as_basic_info.as_unit_id')
            ->join('hr_as_basic_info','users.associate_id','=','hr_as_basic_info.associate_id')
            ->where('id',Auth::id())
            ->get();

        $buttons = $this->approvalButtons($id);
        //dd($sup_contact);exit;


        // BOM Items
        $itemList = DB::table("mr_material_category")
                ->get();
                
        $supplier_name = DB::table("mr_supplier_item_type")
            ->get();

        // $check = [];
        // foreach ($supplier_name as $sn)
        // {
        //     $check[$sn->mr_supplier_sup_id][] = $sn->mcat_id;
        // }

        //dd($check);exit;

        

        // $itemList = "";
        // //Loop  for category list
        // foreach ($items as $cat)
        // {

        //     //dd($items);exit;

        //    // $itemList .= "<div class=\"col-sm-4\">";


        //     //$mcatList = array_column($check[$id], 'mcat_id');
        //     // $itemList .= "<div class=\"col-sm-4\">
        //     //     <h4>$cat->mcat_name</h4>";
        //     $itemList .= "<div class=\"col-sm-4\">";

        //     //Query  for category item list
        //     // $subItem = DB::table("mr_cat_item")
        //     //     ->where("mcat_id", $cat->mcat_id)
        //     //     ->get();

        //     $name = strtolower(str_replace(" ", "_", $cat->mcat_name));

        //     $sl = 1;
        //     $itemList .= "<ul class=\"list-unstyled\" style=\"padding-top: 15px;\">";


        //     // check mcat_id exist
        //     if(isset($check[$id])) {
        //         $checked = in_array($cat->mcat_id, $check[$id]) !== false? 'checked':'';
        //     } else {
        //         $checked = '';
        //     }
        //     $itemList .= "<li>
        //         <label>
        //             <input name=\"selected_item[]\" type=\"checkbox\" value=\" $cat->mcat_id \" $checked class=\"ace checkbox-input\">
        //                        <span class=\"lbl\" style=\"font-size: 14px;\">$cat->mcat_name</span>
        //                   </label>

        //          </li>";

        //     $itemList .= "</ul>";
        //     $itemList .= "</div>";
        // }


        return view('merch/setup/supplier_edit_drawer', compact('sup_category','unit_id','supplier', 'sup_contact', 'countryList','buttons','itemList'));
    }

    public function ajaxUpdateSupplier(Request $request){

        $request->validate([
            'sup_name'    => 'required',
            'cnt_id'      => 'required',
            'sup_address' => 'required',
            'sup_type'    => 'required'
        ]);
        
        //dd($request->all());
        DB::beginTransaction();
        try {
            Supplier::where('sup_id', $request->sup_id)
                ->update([
                    'cnt_id' => $request->cnt_id,
                    
                    'sup_name' => $this->quoteReplaceHtmlEntry($request->sup_name),
                    'sup_address' => $this->quoteReplaceHtmlEntry($request->sup_address),
                    'sup_type' => $request->sup_type
                    
                ]);


                

                
                if(count($request->scp_details) > 0){
                    for($i=0; $i<sizeof($request->scp_details); $i++){
                        if($request->scp_id[$i] != null){
                            SupplierContact::where('sup_id',$request->sup_id)
                            ->where('scp_id', $request->scp_id[$i])
                            ->update([
                                'sup_id' => $request->sup_id,
                                'scp_details' => $request->scp_details[$i],
                            ]);
                        }else{
                            SupplierContact::insert([
                                'sup_id' => $request->sup_id,
                                'scp_details' => $request->scp_details[$i],
                            ]);
                        }
                        
                    }
                }
                
                $item_count = SupplierItemType::get()->count();
                if ($item_count>0){
                    SupplierItemType::where('mr_supplier_sup_id', $request->sup_id)
                        ->delete();
                        if(count($request->items) > 0){
                            for($i=0; $i<sizeof($request->items); $i++){
                                SupplierItemType::insert([
                                    'mr_supplier_sup_id' => $request->sup_id,
                                    'mcat_id' => $request->items[$i],
                                ]);
                            }
                        }
                }else{
                    if(count($request->items) > 0){
                        for($i=0; $i<sizeof($request->items); $i++){
                            SupplierItemType::insert([
                                'mr_supplier_sup_id' => $request->sup_id,
                                'mcat_id' => $request->items[$i],
                            ]);
                        }
                    }
                }
                $this->logFileWrite("Supplier Updated", $request->sup_id);
                if (Cache::has('supplier_by_id')){
                    Cache::forget('supplier_by_id');
                }

                DB::commit();
                toastr()->success('Supplier  Updated Successfully!!');
                return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            
    		toastr()->error($bug);
    		return back();
        }
    }

    public function approvalButtons($id = null)
    {
		$buttons = "";

		$AppovalStatus = DB::select("
			SELECT
				CASE
					WHEN l.`status` = 2 THEN CONCAT(b.as_name, ' (Approved)')
					WHEN l.`status` = 1 THEN CONCAT(b.as_name, ' (Approval pending)')
					WHEN l.`status` = 0 THEN CONCAT(b.as_name, ' (Decline)')
				END AS name,
				l.status,
				l.comments
			FROM mr_supplier_approval AS l
			LEFT JOIN hr_as_basic_info AS b
				ON b.associate_id = l.submit_to
			WHERE l.sup_id = $id
			GROUP BY submit_to
			ORDER BY l.id ASC
		");

		$buttons .= "<table class=\"table table-bordered bg-info\"><tr>";
		foreach ($AppovalStatus as $s)
		{
			$buttons .= "<td width=\"33.33%\" class='".($s->status==2?'bg-info':'bg-danger')."'><h5 class='text-center'>$s->name</h5><p class='text-center'>$s->comments</p></td>";
		}
		$buttons .= "</tr></table>";

		/*
    	* check style costing status == 0
    	* --------------------------------
    	*/
    	$checkStyle = DB::table("mr_supplier")
    		->where("sup_id", $id)
    		->where("status", null)
    		->orWhere("status", "0")
    		->orWhere("status", "1")
    		->exists();


    	if ($checkStyle)
    	{
    		// get hierarchy level
			$levelHierarchy = DB::table("mr_approval_hirarchy")
				->where("mr_approval_type", "Supplier Approval")
				->first();


			/*
			* CHECK APPROVAL STATUS
			* --------------------------------------
			*/
			$checkStyleCost = DB::table("mr_supplier_approval")
				->where("sup_id", $id)
				->where("status", "1");

			if ($checkStyleCost->exists())
			{
				$checkStyleCostData = $checkStyleCost->first();

				$approve_id = $checkStyleCostData->id;
				$level     = $checkStyleCostData->level;
				$submit_by = $checkStyleCostData->submit_by;
				$submit_to = $checkStyleCostData->submit_to;
				$comments  = $checkStyleCostData->comments;
				$associate_id = auth()->user()->associate_id;

				if ($submit_to == $associate_id)
				{
					// approve button
					$buttons .= "
						<div class=\"col-sm-9\">
							<textarea name=\"comments\" class=\"form-control\" placeholder=\"Comments\"></textarea>
							<input type=\"hidden\" name=\"approve_id\" value=\"$approve_id\"/>
							<input type=\"hidden\" name=\"level\" value=\"$level\"/>
						</div>
						<div class=\"col-sm-3\">
							<button name=\"confirm_approval_request\" type=\"submit\" class=\"btn btn-success btn-sm\">Approved</button>
						</div>
					";
				}
				else if ($submit_by == $associate_id)
				{
					// submit button
					$buttons .= "<div class=\"col-sm-12\"><button type=\"button\" disabled class=\"btn btn-warning btn-sm\">Submit (Approval pending)</button></div>";
				}
			}
			else
			{
				// show only submit button
				// create submitted to
				$checkAppReq = DB::table("mr_supplier_approval")
					->where("sup_id", $id)
					->exists();


				if (!$checkAppReq)
				{
					$new_submit_to = $levelHierarchy->level_1??'';
					$buttons .= "
						<div class=\"col-sm-4\">
							<input type=\"hidden\" name=\"level\" value=\"1\"/>
							<input type=\"hidden\" name=\"submit_to\" value=\"$new_submit_to\"/>
						</div>
						<div class=\"col-sm-8\">
							<button type=\"submit\" name=\"request_for_approve\" class=\"btn btn-success btn-sm\">Request for Approval</button>
						</div>
					";
				}

			}
    	}

		return $buttons;
    }

    public function SupplierUpdate(Request $request){

        $validator= Validator::make($request->all(),[
            'sup_name' => 'required|max:150',
            'cnt_id' => 'required|max:11',
            'sup_address' => 'required|max:128',
            'sup_type' => 'required|max:11'
        ]);
        if($validator->fails()){
            return back()
            ->withInput()
            ->with('error', "Incorrect Input!");
        }
        try {
            Supplier::where('sup_id', $request->sup_id)
                ->update([
                    'cnt_id' => $request->cnt_id,
                    'unit_id' => $request->unit_id,
                    'sup_name' => $this->quoteReplaceHtmlEntry($request->sup_name),
                    'sup_address' => $this->quoteReplaceHtmlEntry($request->sup_address),
                    'sup_type' => $request->sup_type
                ]);


                //SupplierContact::where('sup_id', $request->sup_id)->delete();

                for($i=0; $i<sizeof($request->scp_details); $i++){
                    SupplierContact::where('sup_id',$request->sup_id)
                    ->update([
                        'sup_id' => $request->sup_id,
                        'scp_details' => $request->scp_details[$i],
                    ]);
                }

                $item_count = SupplierItemType::get()->count();
                if ($item_count>0){
                    SupplierItemType::where('mr_supplier_sup_id', $request->sup_id)
                        ->delete();
                        if(!empty($request->items)){
                    for($j=0; $j<sizeof($request->items); $j++){
                        SupplierItemType::insert([
                            'mr_supplier_sup_id' => $request->sup_id,
                            'mcat_id' => $request->item_id[$j]
                        ]);
                    }
                  }
                }else{
                  if(!empty($request->items)){
                    for($j=0; $j<sizeof($request->items); $j++){
                        SupplierItemType::insert([
                            'mr_supplier_sup_id' => $request->sup_id,
                            'mcat_id' => $request->item_id[$j]
                        ]);
                    }
                  }
                }
                $this->logFileWrite("Supplier Updated", $request->sup_id);


                if ($request->has("request_for_approve") && !empty($request->submit_to))
                {
                  DB::table("mr_supplier_approval")
                    ->insert([
                      "title" => "precost",
                      "sup_id" => $request->sup_id,
                      "level"     => $request->level,
                      "submit_by" => auth()->user()->associate_id,
                      "submit_to" => $request->submit_to,
                      "comments"  => $request->comments,
                      "status"    => 1,
                      "created_on"  => date("Y-m-d H:i:s"),
                    ]);
                    //log entry
                    $app_id = DB::getPdo()->lastInsertId();
                    $this->logFileWrite("Request(supplier) for approval saved", $app_id);

                      return redirect("merch/setup/supplier")
                          ->with('success', 'Request for approval successful.');
                }
                /*
                *----------------------------------------------------
                */

                /*----------------------------------------------------
                * confirm_approval_request
                *----------------------------------------------------
                */
                if ($request->has("confirm_approval_request") && !empty($request->approve_id) && !empty($request->level))
                {

                  // get approval access level
                  $approvalLevel = DB::table("mr_approval_hirarchy")
                    ->where("mr_approval_type", "Supplier Approval")
                    ->first();

                  // update approval status = 2 [request approved]
                  $approvalData = DB::table("mr_supplier_approval")
                    ->where("id", $request->approve_id)
                    ->update([
                      "comments" => $request->comments,
                      "status" => 2
                    ]);

                  if ($request->level == 1)
                  {
                    // insert new approval record
                  DB::table("mr_supplier_approval")
                  ->insert([
                    "title" => "precost",
                    "sup_id" => $request->sup_id,
                    "level"     => 2,
                    "submit_by" => auth()->user()->associate_id,
                    "submit_to" => $approvalLevel->level_2,
                    "comments"  => null,
                    "status"    => 1,
                    "created_on"  => date("Y-m-d H:i:s"),
                  ]);
                  }
                  else if ($request->level == 2)
                  {
                    // insert new approval record
                  DB::table("mr_supplier_approval")
                  ->insert([
                    "title" => "precost",
                    "sup_id" => $request->sup_id,
                    "level"     => 3,
                    "submit_by" => auth()->user()->associate_id,
                    "submit_to" => $approvalLevel->level_3,
                    "comments"  => null,
                    "status"    => 1,
                    "created_on"  => date("Y-m-d H:i:s"),
                  ]);
                  }
                  else if ($request->level == 3)
                  {
                    // update mr style table status = 2
                  DB::table("mr_supplier")
                  ->where("sup_id",  $request->sup_id)
                  ->update([
                    "status" => 2
                  ]);
                  }

                  $this->logFileWrite("Request(supplier) for approval status Updated", $request->approve_id);

                        return redirect("merch/setup/supplier")
                            ->with('success', 'Approved successful.');

                }
            if (Cache::has('supplier_by_id')){
                Cache::forget('supplier_by_id');
            }
            return back()->with('success', "Updated Successfully!!");
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
            $bug1 = $e->errorInfo[2];
            if($bug == 1062){
                return back()->with('error', "Supplier Name Already Exists");
            }
            return back()->with('error', $bug1);
        }
    }

    public function index()
    {
        /*$data['suppliers'] = DB::table('mr_supplier AS s')
        ->select(
            's.*',
            'c.cnt_name')
        ->leftJoin('mr_country AS c', 's.cnt_id', 'c.cnt_id')
        ->orderBy('sup_id', 'DESC')
        ->get();*/
        $data['suppliers'] = [];
    	$data['countries'] = Country::select('cnt_name', 'cnt_id')->orderBy('cnt_name','asc')->get();
        $data['payment_terms'] = PaymentTerm::where('status',1)->get();
        $data['items'] = DB::table("mr_material_category")->get();
        $data['currencies'] = DB::table('currencies')->select('id','currency_name')->where('status',1)->get();
        $banks = DB::table('bank')->select('id','bank_name')->get();
        $data['banks'] = collect($banks)->map(function($q){
            $q->branches = collect(DB::table('bank_branch')->select('id','bank_id','branch_name')->where('bank_id',$q->id)->get())->all();
            return $q;
        });
        $data['add'] = false;
        $data['edit'] = false;
        $data['view'] = false;
        $data['status_edit'] = false;
        $data['supplier_name_edit'] = false;
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
        {
            $data['add'] = true;
            $data['edit'] = true;
            $data['view'] = true;
            $data['status_edit'] = true;
            $data['supplier_name_edit'] = true;
        }
        if(auth()->user()->canany(['Supplier Add']))
        {
            $data['add'] = true;
        }
        if(auth()->user()->canany(['Supplier Edit']))
        {
            $data['edit'] = true;
        }
        if(auth()->user()->canany(['Supplier View']))
        {
            $data['view'] = true;
        }
        if(auth()->user()->canany(['Supplier Name Edit']))
        {
            $data['supplier_name_edit'] = true;
        }
      
        return view('merch.setup.supplier', compact('data'));
    }

    public function list(Request $request)
    {
        $query = DB::table('mr_supplier AS s')
        ->select(
            's.*',
            'c.cnt_name')
        ->leftJoin('mr_country AS c', 's.cnt_id', 'c.cnt_id');

        return $this->commService->sortPaginate($query, $request, 'sup_id');
        
    }

    public function statusChange(Request $request,$id)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            DB::table("mr_supplier")
            ->where("sup_id",$id)
            ->update([
              "status" => $request->status,
              'updated_by'=>auth()->user()->id,
               'updated_at' => date('Y-m-d H:i:s')
            ]);
            $data['value'] =  DB::table("mr_supplier")->where("sup_id",$id)->first();
            $data['status'] = true;
            if (Cache::has('supplier_by_id')){
                Cache::forget('supplier_by_id');
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        
        return response()->json($data);
        SupplierPaymentTerm::findOrFail($value->id)->update([
            'mr_supplier_id' => $supplier->sup_id,
            'type' => $value->type,
            'payment_term_id' => $value->term, 
            'payment_percent' => $value->percentage, 
            'day_duration' => $value->days,
            'updated_by'=>auth()->user()->id,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
       
        
    }

    public function store(Request $request)
    {

        $data['status'] = false;
        $collection = collect(json_decode($request->supplier_info));
        $step = json_decode($request->step);

        DB::beginTransaction();
        try {
            $unit_id = DB::table('users')
            ->select('hr_as_basic_info.as_unit_id')
            ->join('hr_as_basic_info','users.associate_id','=','hr_as_basic_info.associate_id')
            ->where('id',Auth::id())
            ->pluck('as_unit_id')
            ->first();
            $supplier_data = $collection->except(['id','payment_term','supllier_address',
            'supllier_contact_person','supllier_bank_account','supplier_item'])->merge(['unit_id'=>$unit_id ?? '']);

            if ($request->hasFile("supplier_photo")) {
                $owner_photo = $this->upload_file($request->file('supplier_photo'), 'supplier-photo/');
                $supplier_data = collect($supplier_data)->merge(['owner_photo'=>$owner_photo]);
            }

            $supplier = Supplier::create($supplier_data->all());
            
            
            if($collection['payment_term'])
            {
                $payment = [];
                foreach ($collection['payment_term'] as $key => $value) {
           
                    if(!empty($value->term) && !empty($value->percentage) && !empty($value->days) && !empty($value->type))
                    {
                        $payment[] = [
                            'mr_supplier_id' => $supplier->sup_id,
                            'type' => $value->type,
                            'payment_term_id' => $value->term, 
                            'payment_percent' => $value->percentage, 
                            'day_duration' => $value->days,
                            'created_by'=>auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                    }
                }
                if(count($payment) > 0)
                {
                    SupplierPaymentTerm::insert($payment);
                }
            }

            if($step->step2 == true || $step->step3 == true || $step->step4 == true || $step->step5 == true || $step->step6 == true)
            {
                $address = [];
                foreach ($collection['supllier_address'] as $key => $value) {
           
                    if(!empty($value->type) && !empty($value->address) && !empty($value->city) && !empty($value->zip) && !empty($value->country_id))
                    {
                        // dd($value);
                        $address[] = [
                            'mr_supplier_id' => $supplier->sup_id,
                            'type' => $value->type,
                            'road' => $value->road,
                            'village' => $value->village,
                            'city' => $value->city,
                            'zip' => $value->zip,
                            'country_id' => $value->country_id,
                            'address' => $value->address,
                            'created_by'=>auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                    }
                }
                if(count($address) > 0)
                {
                    SupplierAddress::insert($address);
                }
            }
            
            if($step->step3 == true || $step->step4 == true || $step->step5 == true || $step->step6 == true)
            {
                $contact_person = [];
                foreach ($collection['supllier_contact_person'] as $key => $value) {
                
                    if(!empty($value->scp_details))
                    {
                        $contact_person[] = [
                            'sup_id' => $supplier->sup_id,
                            'scp_details' => $value->scp_details,
                            'contact_no' => $value->contact_no,
                        ];
                    }
                }
                if(count($contact_person) > 0)
                {
                    SupplierContact::insert($contact_person);
                }
            }
            if($step->step4 == true || $step->step5 == true || $step->step6 == true)
            {
                $bank_guarantee = '';
                if ($request->hasFile("bank_guarantee")) {
                    $bank_guarantee = $this->upload_file($request->file('bank_guarantee'), 'supplier-bank-guarantee/');
                }
                SupplierBankAccount::create(collect($collection['supllier_bank_account'])->merge([
                    'mr_supplier_id' => $supplier->sup_id,
                    'created_by'=>auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'bank_guarantee'=>$bank_guarantee
                ])->all());
            }
            if($step->step5 == true || $step->step6 == true)
            {
                $item = [];
                foreach ($collection['supplier_item'] as $key => $value) {

                    if(!empty($value))
                    {
                        $item[] = [
                            'mr_supplier_sup_id' => $supplier->sup_id,
                            'mcat_id' => $value,
                        ];
                    }
                }
                if(count($item) > 0)
                {
                    SupplierItemType::insert($item);
                }
            }
            
            $data['value'] = DB::table('mr_supplier AS s')
            ->select(
                's.*',
                'c.cnt_name')
            ->leftJoin('mr_country AS c', 's.cnt_id', 'c.cnt_id')
            ->where('sup_id',$supplier->sup_id)
            ->first();
            if (Cache::has('supplier_by_id')){
                Cache::forget('supplier_by_id');
            }
            $data['status'] = true;
            $data['message'] = "Supplier Data Has Been Saved Successfully";
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
        

    }
    public function create()
    {
        $data['status'] = false;
        try {
            $accountDefaultSettings = accountDefaultSettings();
            $getAllGroupAndLedgers = getAllGroupAndLedgers();
            // $data['payable_account'] = '<select name="payable_account_id" v-model="fields.payable_account_id" id="payable_account_id" class="form-control rounded">';
            $data['payable_account'] = chartOfAccounts([],  $accountDefaultSettings['supplier_payable_account'], 0, $getAllGroupAndLedgers, []);
            // $data['payable_account'] .= '</select>';

            // $data['advance_account'] = '<select name="advance_account_id" v-model="fields.advance_account_id" id="advance_account_id" class="form-control rounded">';
            $data['advance_account'] = chartOfAccounts([],  $accountDefaultSettings['supplier_advance_account'], 0, $getAllGroupAndLedgers, []);
            // $data['advance_account'] .= '</select>';

            $data['status'] = true;
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }
    public function edit($supplier)
    {
        $data['status'] = false;
        try {
            $supplier_item = SupplierItemType::where('mr_supplier_sup_id',$supplier)->get();
            $data['supplier'] = DB::table('mr_supplier')->selectRaw('sup_id AS id, payable_account_id, advance_account_id,
            cnt_id,sup_name,sup_email,sup_address,sup_type,tenor_day,phone,
            mobile,tin,trade,bin,vat,website,owner_name,owner_nid,owner_contact,terms_conditions')->where('sup_id',$supplier)->first();
            $supplier_address = SupplierAddress::selectRaw('id, mr_supplier_id,  type, road, village, city, zip, country_id,address')
            ->where('mr_supplier_id',$supplier)->get();
            $data['supplier_address'] = !$supplier_address->isEmpty() ? collect($supplier_address)->map(function($q){
                $q->country_id = (int) $q->country_id;
                return $q;
            }) : [];
            $data['supplier_contact'] = SupplierContact::where('sup_id',$supplier)->get();
            $data['supplier_bank'] = SupplierBankAccount::where('mr_supplier_id',$supplier)->first();
            $data['supplier_item'] = !$supplier_item->isEmpty() ? collect($supplier_item)->pluck('mcat_id')->all() : [];
            $data['supplier_payment_term'] = collect(SupplierPaymentTerm::select('mr_supplier_id', 'payment_term_id as term', 'payment_percent as percentage', 
            'day_duration as days', 'type')->where('mr_supplier_id',$supplier)->get())->map(function($q){
                $q->type = (int) $q->type;
                return $q;
            });

            $accountDefaultSettings = accountDefaultSettings();
            $getAllGroupAndLedgers = getAllGroupAndLedgers();

            $data['payable_account'] = chartOfAccounts([], (isset($data['supplier']->payable_account_id) ? $data['supplier']->payable_account_id : $accountDefaultSettings['supplier_payable_account']), 0, $getAllGroupAndLedgers,[]);
            $data['advance_account'] = chartOfAccounts([], (isset($data['supplier']->advance_account_id) ? $data['supplier']->advance_account_id : $accountDefaultSettings['supplier_advance_account']), 0, $getAllGroupAndLedgers,[]);
            // $data['payable_account'] = '<select name="payable_account_id" v-model="fields.payable_account_id" id="payable_account_id" class="form-control rounded">';
            // $data['payable_account'] .= chartOfAccountsOptions([], (isset($data['supplier']->payable_account_id) ? $data['supplier']->payable_account_id : $accountDefaultSettings['supplier_payable_account']), 0, $getAllGroupAndLedgers);
            // $data['payable_account'] .= '</select>';
            
            // $data['advance_account'] = '<select name="advance_account_id" v-model="fields.advance_account_id" id="advance_account_id" class="form-control rounded">';
            // $data['advance_account'] .= chartOfAccountsOptions([], (isset($data['supplier']->advance_account_id) ? $data['supplier']->advance_account_id : $accountDefaultSettings['supplier_advance_account']), 0, $getAllGroupAndLedgers);
            // $data['advance_account'] .= '</select>';

            $data['status'] = true;
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        
        return response()->json($data);
        
    }
    public function show($supplier)
    {
        $data['status'] = false;
        try {

            $data['supplier'] = DB::table('mr_supplier as s')
            ->join('mr_country as c','s.cnt_id','=','c.cnt_id')
            ->selectRaw('s.*,c.cnt_name')->where('s.sup_id',$supplier)->first();
            

            $data['supplier_address'] = DB::table('mr_supplier_address as a')
            ->join('mr_country as c','a.country_id','=','c.cnt_id')
            ->selectRaw('a.*,c.cnt_name')
            ->where('a.mr_supplier_id',$supplier)->get();

            $data['supplier_contact'] = SupplierContact::select('scp_details','contact_no')->where('sup_id',$supplier)->get();

            $data['supplier_bank'] = DB::table('supplier_bank_accounts as a')
            ->select('a.*','b.bank_name','bb.branch_code','bb.branch_name','bb.routing_no','bb.swift_code','bb.address','c.currency_name')
            ->join('bank as b','a.bank_id','=','b.id')
            ->leftJoin('bank_branch as bb','a.bank_branch_id','=','bb.id')
            ->leftJoin('currencies as c','a.currency_id','=','c.id')
            ->where('a.mr_supplier_id',$supplier)->first();

            $data['supplier_item'] = DB::table('mr_supplier_item_type as i')
            ->join('mr_material_category as c','i.mcat_id','=','c.mcat_id')
            ->select('mcat_name')
            ->where('i.mr_supplier_sup_id',$supplier)
            ->get();

            $data['supplier_payment_term'] = DB::table('mr_supplier_payments as s')
            ->join('payment_terms as p','s.payment_term_id','=','p.id')
            ->select('s.*','p.term')->where('s.mr_supplier_id',$supplier)->get();
            
            $data['status'] = true;
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
       
        return response()->json($data);
        
    }

    public function update(Request $request)
    {
        $data['status'] = false;
        $collection = collect(json_decode($request->supplier_info));
        $step = json_decode($request->step);
        DB::beginTransaction();
        try {
            
            $supplier = Supplier::findOrFail($collection['id']);
            $supplier_data = $collection->except(['id','payment_term','supllier_address',
            'supllier_contact_person','supllier_bank_account','supplier_item','index']);

            if ($request->hasFile("supplier_photo")) {
                $owner_photo = $this->upload_file($request->file('supplier_photo'), 'supplier-photo/');
                $supplier_data = collect($supplier_data)->merge(['owner_photo'=>$owner_photo]);
            }
            $supplier->update($supplier_data->all());

            if($collection['payment_term'])
            {
                $old_payment_terms = collect(SupplierPaymentTerm::where('mr_supplier_id',$supplier->sup_id)->pluck('id'))->all();
                $new_payment_terms    = collect($collection['payment_term'])->pluck('id')->all();
                $remove_payment_terms = array_diff($old_payment_terms,$new_payment_terms);
              
                foreach ($collection['payment_term'] as $key => $value) {

                    if(!empty($value->id))
                    {
                        SupplierPaymentTerm::findOrFail($value->id)->update([
                            'mr_supplier_id' => $supplier->sup_id,
                            'type' => $value->type,
                            'payment_term_id' => $value->term, 
                            'payment_percent' => $value->percentage, 
                            'day_duration' => $value->days,
                            'updated_by'=>auth()->user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }else{
                        if(!empty($value->term) && !empty($value->percentage) && !empty($value->days) && !empty($value->type))
                        {
                            
                            SupplierPaymentTerm::create([
                                'mr_supplier_id' => $supplier->sup_id,
                                'type' => $value->type,
                                'payment_term_id' => $value->term, 
                                'payment_percent' => $value->percentage, 
                                'day_duration' => $value->days,
                                'created_by'=>auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }
                    }
           

                }

                if(!empty($remove_payment_terms) && count($remove_payment_terms) > 0)
                {
                    SupplierPaymentTerm::whereIn('id',$remove_payment_terms)->delete();
                }
            }

            if($step->step2 == true || $step->step3 == true || $step->step4 == true || $step->step5 == true || $step->step6 == true)
            {
                $old_supllier_address = collect(SupplierAddress::where('mr_supplier_id',$supplier->sup_id)->pluck('id'))->all();
                $new_supllier_address    = collect($collection['supllier_address'])->pluck('id')->all();
                $remove_supllier_address = array_diff($old_supllier_address,$new_supllier_address);
                $address = [];
                foreach ($collection['supllier_address'] as $key => $value) {
                    if(!empty($value->id))
                    {
                        SupplierAddress::find($value->id)->update([
                            'type' => $value->type,
                            'road' => $value->road,
                            'village' => $value->village,
                            'city' => $value->city,
                            'zip' => $value->zip,
                            'country_id' => $value->country_id,
                            'address' => $value->address,
                            'updated_by'=>auth()->user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }else{
                        if(!empty($value->type) && !empty($value->address) && !empty($value->city) && !empty($value->zip) && !empty($value->country_id))
                        {
                            SupplierAddress::create([
                                'mr_supplier_id' => $supplier->sup_id,
                                'type' => $value->type,
                                'road' => $value->road,
                                'village' => $value->village,
                                'city' => $value->city,
                                'zip' => $value->zip,
                                'country_id' => $value->country_id,
                                'address' => $value->address,
                                'created_by'=>auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }
                    }
                    
                }
                if(!empty($remove_supllier_address) && count($remove_supllier_address) > 0)
                {
                    SupplierAddress::whereIn('id',$remove_supllier_address)->delete();
                }
            }
            
            if($step->step3 == true || $step->step4 == true || $step->step5 == true || $step->step6 == true)
            {
                $old_contact_person = collect(SupplierContact::where('sup_id',$supplier->sup_id)->pluck('scp_id'))->all();
                $new_contact_person    = collect($collection['supllier_contact_person'])->pluck('scp_id')->all();
                $remove_contact_person = array_diff($old_contact_person,$new_contact_person);
                $contact_person = [];
                foreach ($collection['supllier_contact_person'] as $key => $value) {
                    if(!empty($value->scp_id))
                    {
                        SupplierContact::where('scp_id',$value->scp_id)->update(['scp_details' => $value->scp_details,'contact_no' => $value->contact_no]);
                    }else{
                        SupplierContact::create([
                            'sup_id' => $supplier->sup_id,
                            'scp_details' => $value->scp_details,
                            'contact_no' => $value->contact_no,
                        ]);
                    }
                }
                if(!empty($remove_contact_person) && count($remove_contact_person) > 0)
                {
                    SupplierContact::whereIn('scp_id',$remove_contact_person)->delete();
                }
            }
            if($step->step4 == true || $step->step5 == true || $step->step6 == true)
            {
                $bank = SupplierBankAccount::find($collection['supllier_bank_account']->id);
                if($bank){
                    $bank_guarantee = $bank->bank_guarantee;
                    if ($request->hasFile("bank_guarantee")) {
                        $bank_guarantee = $this->upload_file($request->file('bank_guarantee'), 'supplier-bank-guarantee/');
                    }
                    $bank->update(collect($collection['supllier_bank_account'])->merge([
                        'updated_by'=>auth()->user()->id,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'bank_guarantee'=>$bank_guarantee
                    ])->all());
                }else{
                    $bank_guarantee = '';
                    if ($request->hasFile("bank_guarantee")) {
                        $bank_guarantee = $this->upload_file($request->file('bank_guarantee'), 'supplier-bank-guarantee/');
                    }
                    SupplierBankAccount::create(collect($collection['supllier_bank_account'])->merge([
                        'mr_supplier_id' => $supplier->sup_id,
                        'created_by'=>auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'bank_guarantee'=>$bank_guarantee
                    ])->all());
                }
               
            }
            if($step->step5 == true || $step->step6 == true)
            {
                $old_item = collect( SupplierItemType::where('mr_supplier_sup_id',$supplier->sup_id)
                ->pluck('mcat_id'))->all();
                $new_item    = $collection['supplier_item'];
                $remove_item = array_diff($old_item,$new_item);
                // dd($old_item,$new_item,$remove_item,$collection['supplier_item']);
                foreach ($collection['supplier_item'] as $key => $value) {
                    if($value)
                    {
                        $value_data = SupplierItemType::where([
                            'mr_supplier_sup_id' => $supplier->sup_id,
                            'mcat_id' => $value,
                        ])->exists();
                        if(!$value_data)
                        {
                            SupplierItemType::create([
                                'mr_supplier_sup_id' => $supplier->sup_id,
                                'mcat_id' => $value,
                            ]);
                        }
                    }
                }
                if(!empty($remove_item) && count($remove_item) > 0)
                {
                    SupplierItemType::where('mr_supplier_sup_id',$supplier->sup_id)->whereIn('mcat_id',$remove_item)->delete();
                }
            }
            
            $data['value'] = DB::table('mr_supplier AS s')
            ->select(
                's.*',
                'c.cnt_name')
            ->leftJoin('mr_country AS c', 's.cnt_id', 'c.cnt_id')
            ->where('sup_id',$supplier->sup_id)
            ->first();
            if (Cache::has('supplier_by_id')){
                Cache::forget('supplier_by_id');
            }
            $data['status'] = true;
            $data['message'] = "Supplier Data Has Been Saved Successfully";

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }

    private function input_validation($input,$step)
    {

        $rules = [
            "sup_name" => "required|unique:mr_supplier,sup_name",
            "sup_email" => "nullable|email|unique:mr_supplier,sup_email",
            "trade" => "required",
            "cnt_id" => "required",
            "sup_type" => "required",
            "tenor_day" => "required|numeric",
            
        ];
        if(!empty($input['id']))
        {
            $rules['sup_name'][1] = "unique:mr_supplier,sup_name,".$input['id'];
            $rules['sup_email'][2] = "unique:mr_supplier,sup_email,".$input['id'];
        }
        $messages = [
            "sup_name.required" => 'The supplier name field is required',
            "cnt_id.required" => 'The country field is required',
        ];
        if($step->step2 == true || $step->step3 == true || $step->step4 == true || $step->step5 == true)
        {
            foreach ($input['supllier_address'] as $key => $value) {
                $rules["supllier_address.$key.type"] = ['required'];
                $rules["supllier_address.$key.road"] = ['required'];
                $rules["supllier_address.$key.city"] = ['required'];
                $rules["supllier_address.$key.zip"] = ['required'];
                $rules["supllier_address.$key.country"] = ['required'];

                $messages["supllier_address.$key.type.required"] = "The address type field is required";
                $messages["supllier_address.$key.road.required"] = "The road field is required";
                $messages["supllier_address.$key.city.required"] = "The city field is required";
                $messages["supllier_address.$key.zip.required"] = "The zip field is required";
                $messages["supllier_address.$key.country.required"] = "The country field is required";
            }
        }
        if($step->step3 == true || $step->step4 == true || $step->step5 == true)
        {
            foreach ($input['supllier_contact_person'] as $key => $value) {
                $rules["supllier_contact_person.$key.scp_details"] = ['required'];
                $messages["supllier_contact_person.$key.scp_details.required"] = "The contact person field is required";
            }
        }
        if($step->step4 == true || $step->step5 == true)
        {
            $rules["account_name"]="required";
            $rules["account_no"]="required";
            $rules["swift_code"]="required";
            $rules["bank_name"]="required";
            $rules["branch"]="required";
        }



        return ['rules'=>$rules,'messages'=>$messages];
    }

}
