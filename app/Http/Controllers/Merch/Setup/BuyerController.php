<?php

namespace App\Http\Controllers\Merch\Setup;

use Validator, DB, PDF;
use App\Models\Merch\Brand;
use App\Models\Merch\Buyer;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\Merch\ProductSize;
use App\Models\Merch\BrandContact;
use App\Models\Merch\BuyerContact;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\BaseController;

class BuyerController extends BaseController
{

    public function __construct(Buyer $model)
    {
        $this->model = $model;
    }

    public function showForm()
    {
        $brand = Brand::pluck('br_name', 'br_id');
        $buyers = DB::table('mr_buyer')->orderBy('b_id', 'desc')->get();
        $productType = DB::table('mr_product_type')->pluck('prd_type_name', 'prd_type_id');
        $getContact = DB::table('mr_buyer_contact AS bc')
            ->get()->toArray();
        $getBuyerContact = collect($getContact)->groupBy('b_id', true)->map(function ($row) {
            return collect($row)->pluck('bcontact_person')->toArray();
        });

        $country = Country::pluck('cnt_name', 'cnt_name');

        $sizeModalData = array();


        $sizeTypes = DB::table('mr_prdz_size_pallete')
            ->orderBy('size', 'ASC')
            ->get();

        $digit = [];
        foreach ($sizeTypes as $k => $sizeT) {
            if ($sizeT->size_type == 'Digit') {
                $digit[$k] = $sizeT;
                unset($sizeTypes[$k]);
            }
        }
        usort($digit, function ($a, $b) {
            return $a->size - $b->size;
        });
        foreach ($digit as $k => $dig) {
            $sizeTypes[] = $dig;
        }

        foreach ($sizeTypes as $size1) {
            $dataGroup[$size1->size_type][] = $size1;
        }

        $sizeModalData[] = view('merch.setup.psize', compact('dataGroup'))->render();


        if (Cache::has('buyer_by_id')) {
            Cache::forget('buyer_by_id');
        }

        return view('merch/setup/buyer_info', compact('buyers', 'country', 'sizeModalData', 'brand', 'productType', 'getBuyerContact'));
    }

    public function buyerInfoStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'march_b_name' => 'required|max:50',
            'march_buyer_short_name' => 'required|max:50',
            'country' => 'required|max:128',
            'march_buyer_address' => 'required|max:128',
            'march_buyer_contact' => 'required|max:128'
        ]);
        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {

            $buyerName = $this->quoteReplaceHtmlEntry($request->march_b_name);

            $newBuyer = new Buyer();
            $newBuyer->b_name = $buyerName;
            $newBuyer->b_shortname = $this->quoteReplaceHtmlEntry($request->march_buyer_short_name);
            $newBuyer->b_country = $request->country;
            $newBuyer->b_address = $this->quoteReplaceHtmlEntry($request->march_buyer_address);
            $newBuyer->save();
            $last_id = $newBuyer->id;

            // update buyer permission in database user table
            $updateBuyerPermission = auth()->user()->buyer_permissions . "," . $last_id;
                DB::table('users')
                ->where('id', auth()->user()->id)
                ->update(['buyer_permissions' => $updateBuyerPermission]);

            for ($i = 0; $i < sizeof($request->march_buyer_contact); $i++) {
                     BuyerContact::insert([
                    'b_id' => $last_id,
                    'bcontact_person' => $this->quoteReplaceHtmlEntry($request->march_buyer_contact[$i])
                ]);
            }


            if (!empty($request->brand_name) && is_array($request->brand_name)) {
                for ($i = 0; $i < sizeof($request->brand_name); $i++) {
                    Brand::insert([
                        'b_id' => $last_id,
                        'br_name' => $this->quoteReplaceHtmlEntry($request->brand_name[$i])
                    ]);
                }
            } else {

            }

            //add sample type

            if (!empty($last_id)) {
                
                foreach ($request->sample_name as $sampleName) {
                    if (!empty($sampleName)) {
                        try {
                            DB::table("mr_sample_type")->insert([
                                "sample_name" => $this->quoteReplaceHtmlEntry($sampleName),
                                "b_id" => $last_id,
                            ]);

                        } catch (\Exception $e) {
                            return back()
                                ->withInput()
                                ->with('error', "Sample Type Already Exists! Please Try Again Using New Sample Name.");
                        }
                    }
                }

            }


            //add product size group
            if (!empty($last_id) && !empty($request->product_type) && !empty($request->gender) && !empty($request->sg_name)) {
                $productType = DB::table('mr_product_type')->pluck('prd_type_name', 'prd_type_id');

                $mr_product_size_group_id = DB::table("mr_product_size_group")->insertGetId([
                    "size_grp_product_type" => $productType[$request->product_type],
                    "size_grp_gender" => $request->gender,
                    "size_grp_name" => $this->quoteReplaceHtmlEntry($request->sg_name),
                    "b_id" => $last_id,
                ]);
                if (!empty($mr_product_size_group_id)) {
                    foreach ($request->seleted_sizes as $size) {
                        DB::table("mr_product_size")->insert([
                            "mr_product_size_group_id" => $mr_product_size_group_id,
                            "mr_product_pallete_name" => $size,
                        ]);
                    }
                }

            }


            //add season info
            if (!empty($last_id) && !empty($request->se_name) && !empty($request->se_mm_start) && !empty($request->se_mm_end)) {
                $brandid = DB::table("mr_season")->insert([
                    "se_name" => $this->quoteReplaceHtmlEntry($request->se_name),
                    "se_start" => date('Y-m-d', strtotime($request->se_mm_start)),
                    "se_end" => date('Y-m-d', strtotime($request->se_mm_end)),
                    "b_id" => $last_id,
                ]);


            }

            $this->logFileWrite("Buyer Added", $last_id); //log entry

            $preUrl = redirect()->back()->getTargetUrl();
            if (strpos($preUrl, '?pre=')) {
                $exPreUrl = explode('=', $preUrl);
                $preUrlPath = $exPreUrl[1];

                if (Cache::has('buyer_by_id')) {
                    Cache::forget('buyer_by_id');
                }

                return redirect($preUrlPath . '?bNewId=' . $last_id . '#buyerSection')
                    ->with('success', 'New buyer add success!!');
            } else {
                return back()
                    ->with('success', "Buyer Information saved successfully!");
            }
        }
    }

    public function ajaxSaveBuyer(Request $request)
    {
         $request->validate([
            'march_b_name' => 'required',
            'march_buyer_short_name' => 'required',
            'country' => 'required',
            'march_buyer_address' => 'required',
            'march_buyer_contact' => 'required'
        ]);
        $data = array();
        $data['type'] = 'error';
        $input = $request->all();
        // check existing buyer
        $input['march_b_name'] = $this->quoteReplaceHtmlEntry($request->march_b_name);
        $buyer = Buyer::checkExistBuyer($input);

        if ($buyer != null) {
            $data['message'] = ' This Buyer already exists';
            return response()->json($data);
        }
        // return $input;
        DB::beginTransaction();
        try {
            $buyerName = $this->quoteReplaceHtmlEntry($request->march_b_name);
            $newBuyer = new Buyer();
            $newBuyer->b_name = $buyerName;
            $newBuyer->local_agent = $this->quoteReplaceHtmlEntry($request->march_buyer_agent);
            $newBuyer->b_shortname = $this->quoteReplaceHtmlEntry($request->march_buyer_short_name);
            $newBuyer->b_country = $request->country;
            $newBuyer->b_address = $this->quoteReplaceHtmlEntry($request->march_buyer_address);
            $newBuyer->terms_conditions_one = $request->terms_conditions_one;
            $newBuyer->terms_conditions_two = $request->terms_conditions_two;
            $newBuyer->terms_conditions_three = $request->terms_conditions_three;
            //$newBuyer->created_by = auth()->user()->id;
            $newBuyer->save();
            $last_id = $newBuyer->b_id;

            // update buyer permission in database user table
            $updateBuyerPermission = auth()->user()->buyer_permissions . "," . $last_id;
            DB::table('users')
                ->where('id', auth()->user()->id)
                ->update(['buyer_permissions' => $updateBuyerPermission]);

            for ($i = 0; $i < sizeof($request->march_buyer_contact); $i++) {
                if ($request->march_buyer_contact[$i] != null) {
                    BuyerContact::insert([
                        'b_id' => $last_id,
                        'bcontact_person' => $this->quoteReplaceHtmlEntry($request->march_buyer_contact[$i])
                    ]);
                }
            }

            if (!empty($request->brand_name) && is_array($request->brand_name)) {
                for ($i = 0; $i < sizeof($request->brand_name); $i++) {
                    if ($request->brand_name[$i] != null) {
                        Brand::insert([
                            'b_id' => $last_id,
                            'br_name' => $this->quoteReplaceHtmlEntry($request->brand_name[$i])
                        ]);
                    }
                }
            }

            //add sample type
            if (!empty($last_id)) {
                foreach ($request->sample_name as $sampleName) {
                    if (!empty($sampleName)) {
                        DB::table("mr_sample_type")->insert([
                            "sample_name" => $this->quoteReplaceHtmlEntry($sampleName),
                            "b_id" => $last_id,
                        ]);
                    }
                }
            }

            //add product size group
            if (!empty($last_id) && !empty($request->product_type) && !empty($request->gender) && !empty($request->sg_name)) {
                $productType = DB::table('mr_product_type')->pluck('prd_type_name', 'prd_type_id');

                $mr_product_size_group_id = DB::table("mr_product_size_group")->insertGetId([
                    "size_grp_product_type" => $productType[$request->product_type],
                    "size_grp_gender" => $request->gender,
                    "size_grp_name" => $this->quoteReplaceHtmlEntry($request->sg_name),
                    "b_id" => $last_id,
                ]);
                if (!empty($mr_product_size_group_id)) {
                    foreach ($request->selected_size as $size) {
                        DB::table("mr_product_size")->insert([
                            "mr_product_size_group_id" => $mr_product_size_group_id,
                            "mr_product_pallete_name" => $size,
                        ]);
                    }
                }
            }

            //add season info
            if (!empty($last_id) && !empty($request->se_name) && !empty($request->se_mm_start) && !empty($request->se_mm_end)) {
                $brandid = DB::table("mr_season")->insert([
                    "se_name" => $this->quoteReplaceHtmlEntry($request->se_name),
                    "se_start" => date('Y-m-d', strtotime($request->se_mm_start)),
                    "se_end" => date('Y-m-d', strtotime($request->se_mm_end)),
                    "b_id" => $last_id,
                ]);
            }

            $this->logFileWrite("Buyer Added", $last_id); //log entry
            $data['type'] = 'success';
            $data['message'] = "Buyer successfully done.";
            $data['url'] = url()->previous();
            DB::commit();

            if (Cache::has('buyer_by_id')) {
                Cache::forget('buyer_by_id');
            }

            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }

    }

    public function buyerUpdate($id)
    {

        $brand = Brand::pluck('br_name', 'br_id');
        $buyer = Buyer::where('b_id', $id)->first();
        $productType = DB::table('mr_product_type')->pluck('prd_type_name', 'prd_type_id');
        $sampleTypes = DB::table('mr_sample_type')->where('b_id', $id)->get();
        $productSizeGroups = DB::table('mr_product_size_group')
            ->leftJoin('mr_product_size', 'mr_product_size_group.id', '=', 'mr_product_size.mr_product_size_group_id')
            ->where('b_id', $id)
            ->get()
            ->toArray();
        $s_id = array_column($productSizeGroups, 'mr_product_pallete_name');
        $size_grp_name = array_column($productSizeGroups, 'size_grp_name');
        $getSizeGroup = array_unique($size_grp_name);
        //Buyer List
        $buyerBrands = Brand::where('b_id', $id)
            ->select('br_name', 'br_id')
            ->orderBy('br_id', "ASC")
            ->get();
        //Maximun Buyer ID, for update
        $brandMax = Brand::where('b_id', $id)
            ->value(DB::raw("max(br_id)"));

        $seasons = DB::table('mr_season')->where('b_id', $id)->get();
        // dd($getSizeGroup);exit;

        $buyer_contact = BuyerContact::where('b_id', $id)->get();
        $country = Country::pluck('cnt_name', 'cnt_name');

        $sizeModalData = array();

        $sizeItems = DB::table('mr_prdz_size_pallete')
            ->select([
                DB::raw("DISTINCT(sl)"),
                "size"
            ])
            ->get();
        $sizeTypes = DB::table('mr_prdz_size_pallete')->get();
        foreach ($sizeTypes as $size1) {
            $dataGroup[$size1->size_type][] = $size1;
        }

        $sizeModalData[] = view('merch.setup.bsize_edit', compact('dataGroup', 's_id'))->render();

        if (Cache::has('buyer_by_id')){
            Cache::forget('buyer_by_id');
        }

        return view('merch/setup/buyer_info_edit', compact('buyer', 'buyer_contact', 'country', 'sizeModalData', 'brand', 'sampleTypes', 'productSizeGroups', 'buyerBrands', 'brandMax', 'seasons', 'productType', 'getSizeGroup'));

    }

    public function buyerUpdateAction(Request $request)
    {

        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'march_b_name' => 'required|max:50',
            'march_buyer_short_name' => 'required|max:50',
            'country' => 'required|max:128',
            'march_buyer_address' => 'required|max:128',
            'march_buyer_contact' => 'required|max:128',
 
        ]);
        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {
            $buyerName = $this->quoteReplaceHtmlEntry($request->march_b_name);
            //update Buyer Information
            $buyer_record = Buyer::where('b_id', $request->buyer_id)->update([
                'b_name' => $buyerName,
                'b_shortname' => $this->quoteReplaceHtmlEntry($request->march_buyer_short_name),
                'b_country' => $request->country,
                'b_address' => $this->quoteReplaceHtmlEntry($request->march_buyer_address),
                'terms_conditions_one' => $request->terms_conditions_one,
                'terms_conditions_two' => $request->terms_conditions_two,
                'terms_conditions_three' => $request->terms_conditions_three,
            ]);
            //dd($request->brand_name);exit;
            //If request has Brand Name then Update brand Information
            if ($request->has('brand_name') && is_array($request->brand_name)) {

                //Get Existing Brands
                $brands = Brand::where('b_id', $request->buyer_id)->pluck('br_id');

                //If any existing brand is removed while updating then delete it from database
                for ($i = 0; $i < sizeof($brands); $i++) {
                    $chk = false;
                    foreach ($request->brand_name as $key => $value) {
                        if ($brands[$i] == $key) {
                            $chk = true;
                            break;
                        }
                    }
                    if ($chk == false) {
                        Brand::where('br_id', $brands[$i])->delete();
                    }
                }

                //Now Insert Or update Brand Name
                foreach ($request->brand_name as $key => $value) {
                    $br_exists = Brand::where('br_id', $key)->exists();

                    if ($br_exists) {
                        Brand::where('br_id', $key)
                            ->update([
                                'b_id' => $request->buyer_id,
                                'br_name' => $value,
                            ]);
                    } else {
                        Brand::insert([
                            'b_id' => $request->buyer_id,
                            'br_name' => $value,
                        ]);
                    }

                }
            } else {
                $brands = Brand::where('b_id', $request->buyer_id)->get();
                foreach ($brands as $brand) {
                    Brand::where('br_id', $brand->br_id)->delete();
                }
            }


            $buyer_contact = BuyerContact::where('b_id', $request->buyer_id)->delete();

            for ($i = 0; $i < sizeof($request->march_buyer_contact); $i++) {
                BuyerContact::insert([
                    'b_id' => $request->buyer_id,
                    'bcontact_person' => $this->quoteReplaceHtmlEntry($request->march_buyer_contact[$i]),
                ]);
            }

            


            

            
            

            $this->logFileWrite("Buyer Updated", $request->buyer_id);

            if (Cache::has('buyer_by_id')){
                Cache::forget('buyer_by_id');
            }

            return redirect('merch/setup/buyer_info')
                ->with('success', "Buyer Info Updated successfully!!");
        }
    }

    public function buyerDelete($id)
    {
        DB::beginTransaction();
        try {
            Buyer::where('b_id', $id)->delete();
            BuyerContact::where('b_id', $id)->delete();
            Brand::where('b_id', $id)->delete();
            DB::table("mr_season")->where('b_id', $id)->delete();
            DB::table("mr_sample_type")->where('b_id', $id)->delete();
            $getSize = DB::table('mr_product_size_group')->where('b_id', $id)->get();
            foreach ($getSize as $size) {
                DB::table('mr_product_size')->where('mr_product_size_group_id', $size->id)->delete();
            }
            DB::table('mr_product_size_group')->where('b_id', $id)->delete();
            $this->logFileWrite("Buyer Deleted", $id);
            DB::commit();

            if (Cache::has('buyer_by_id')){
                Cache::forget('buyer_by_id');
            }

            toastr()->success('Buyer Deleted Successfully!!');
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }


    public function brand()
    {
        $b_permissions = auth()->user()->buyer_permissions();
        $buyers = DB::table('mr_buyer as b')
            ->whereIn('b.b_id', $b_permissions)
            ->pluck('b.b_name', 'b.b_id')
            ->toArray();

        $brands = DB::table('mr_brand as br')
            ->Select(
                'br.br_id',
                'br.br_name',
                'br.b_id',
                'br.br_shortname',
                'br.br_country',
                'b.b_id',
                'b.b_name'
            )
            ->leftJoin('mr_buyer AS b', 'b.b_id', '=', 'br.b_id')
            ->whereIn('b.b_id', $b_permissions)
            ->get();

        foreach ($brands as $brand) {
            $contacts = DB::table('mr_brand_contact AS bc')
                ->where('bc.br_id', $brand->br_id)
                ->get();
            $contact_person = "";
            $i = 1;
            foreach ($contacts as $cp) {
                $contact_person .= '<b style="font-size: 14px">' . $i . '</b>' . ". " . $cp->brcontact_person . "<br>";
                $i = $i + 1;
            }
            $brand->contact_person = $contact_person;
        }

        $country = Country::pluck('cnt_name', 'cnt_name');

        // dd($brands);

        return view('merch/setup/brand', compact('buyers', 'brands', 'country'));

    }

    public function brandStore(Request $request)
    {
      // dd($request->all());
        // $validator = Validator::make($request->all(), [
        //     'march_b_name2' => 'required|max:11',
        //     'march_brand_name2' => 'required|max:50',
        //     'march_brand_short_name2' => 'required|max:50',
        //     'march_brand_contact' => 'required|max:128',
        //     'country' => 'required|max:128'
        // ]);
        // if ($validator->fails()) {
        //     return back()
        //         ->withInput()
        //         ->with('error', "Incorrect Input!");
        // } else {
            $newBrand = new Brand();
            $newBrand->b_id = $request->march_b_name2;
            $newBrand->br_name = $request->march_brand_name2;
            $newBrand->br_shortname = $request->march_brand_short_name2;
            $newBrand->br_country = $request->country;

            $newBrand->save();
            $last_id = $newBrand->id;

            for ($i = 0; $i < sizeof($request->march_brand_contact); $i++) {
                BrandContact::insert([
                    'br_id' => $last_id,
                    'brcontact_person' => $request->march_brand_contact[$i]
                ]);
            }
            //return
            //return redirect('merch/setup/brand');
            $this->logFileWrite("Brand Saved", $last_id);

            if (Cache::has('brand_by_id')){
                Cache::forget('brand_by_id');
            }

            return back()
                ->with('success', "Brand Saved Successfully !!!");
        // }

    }

    public function brandUpdate($id)
    {


        $brand = Brand::where('br_id', $id)->first();
        // $b_name=Buyer::pluck('b_name', 'b_id');
        $b_permissions = auth()->user()->buyer_permissions();
        $b_name = DB::table('mr_buyer as b')
            ->whereIn('b.b_id', $b_permissions)
            ->pluck('b.b_name', 'b.b_id')
            ->toArray();
        $brand_contact = BrandContact::where('br_id', $id)->get();
        $country = Country::pluck('cnt_name', 'cnt_name');

        return view('merch/setup/brandUpdate', compact('brand', 'b_name', 'brand_contact', 'country'));

    }

    public function brandUpdateAction(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'march_b_name2' => 'required|max:11',
            'march_brand_name2' => 'required|max:50',
            'march_brand_short_name2' => 'required|max:50',
            'march_brand_contact' => 'required|max:128',
            'country' => 'required|max:128'
        ]);
        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {

            $brand_record = Brand::where('br_id', $request->brand_id)->update([
                'b_id' => $request->march_b_name2,
                'br_name' => $request->march_brand_name2,
                'br_shortname' => $request->march_brand_short_name2,
                'br_country' => $request->country
            ]);

            $brand_contact = BrandContact::where('br_id', $request->brand_id)->delete();

            for ($i = 0; $i < sizeof($request->march_brand_contact); $i++) {
                BrandContact::insert([
                    'br_id' => $request->brand_id,
                    'brcontact_person' => $request->march_brand_contact[$i],
                ]);
            }


            if ($brand_record || $brand_contact) {
                $this->logFileWrite("Brand Updated", $request->brand_id);
                /*return redirect('merch/setup/infoBrand')
                  ->with('success', "Brand Information Update successful.");*/

                if (Cache::has('brand_by_id')){
                    Cache::forget('brand_by_id');
                }

                return redirect('merch/setup/brand')
                    ->with('success', "Brand Info updated successfully!!");

            } else {
                return back()
                    ->with('error', "Please try again.");
            }

        }
    }

    public function brandDelete($id)
    {
        Brand::where('br_id', $id)->delete();
        BrandContact::where('br_id', $id)->delete();

        $this->logFileWrite("Brand Deleted", $id);

        if (Cache::has('brand_by_id')){
            Cache::forget('brand_by_id');
        }

        return back()
            ->with('success', "Brand Deleted Successfully!!");
    }

    public function styletype()
    {
        return view('merch/setup/styletype');
    }

    public function getBuyerProfile($buyer_id)
    {
        $data['buyer'] = Buyer::with('buyer_contacts','agents','brands','seasons')->find($buyer_id);
        $data['page_title'] = $data['buyer'] ? $data['buyer']->b_name : 'Buyer Profile';
        return view('merch/setup/buyerProfile', $data);
    }


    public function buyer_style_list(Request $request)
    {
        if($request->ajax()){
            // dd($request->all());
            if (!empty($request->buyer_id)) {
                $this->model->setBuyerID($request->buyer_id);
            }
            if (!empty($request->stl_no)) {
                $this->model->setStlNo($request->stl_no);
            }
            if (!empty($request->product)) {
                $this->model->setProduct($request->product);
            }
            if (!empty($request->brand)) {
                $this->model->setBrand($request->brand);
            }
            if (!empty($request->smv)) {
                $this->model->setSMV($request->smv);
            }
            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getStyleDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $imageUrl = style_picture($value);
                $img = '<img src="' . asset($imageUrl) . '" width="30" height="40">';
                $styleStatus= 'pending';
                $backgroundColor='';
                if($value->bom_status == 1 && $value->costing_status ==2){
                    $styleStatus = 'Approval Process';
                    $backgroundColor = 'bg-warning';
                }else if($value->bom_status == 1 && $value->costing_status ==1){
                    $styleStatus = 'Costing Approved';
                    $backgroundColor = 'bg-success';
                }else if($value->bom_status == 1 && $value->costing_status ==3){
                    $styleStatus = 'Costing Rejected';
                     $backgroundColor = 'bg-danger';
                }else{
                    $styleStatus = 'Incomplete';
                     $backgroundColor = 'bg-primary';
                }
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = $img;
                $row[] = $value->prd_type_name;
                $row[] = '<a href="' . url('merch/style/style_profile/' . $value->stl_id) . '" data-toggle="tooltip" title="View Style" target="_blank">'.$value->stl_no.'</a>';
                $row[] = $value->se_name. '-' . $value->stl_year ?? '';
                $row[] = $value->br_name;
                $row[] = $value->stl_product_name;
                $row[] = $value->stl_smv;
                $row[] = $value->agent_fob;
                $row[] = $value->agent_name;
                $row[] = '<a  style="color:white !important;padding: 15px 0;cursor:pointer;" class="'.$backgroundColor.' m-0 d-flex justify-content-center" onClick="showCostingApprovalHistory('.$value->stl_id.')">'.$styleStatus.'</a>';
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->style_count_all(),
            $this->model->style_count_filtered(), $data);
        }
    }          

    public function buyer_sample_list(Request $request)
    {
        if($request->ajax())
        {
            if (!empty($request->buyer_id)) {
                $this->model->setBuyerID($request->buyer_id);
            }
            if (!empty($request->stl_no)) {
                $this->model->setStlNo($request->stl_no);
            }
            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getSampleDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = $value->hr_unit_name;
                $row[] = $value->stl_no;
                $row[] = $value->sample_name;
                $row[] = $value->prd_type_name;
                $row[] = $value->gmt_name;
                $row[] = $value->session;
                $row[] = $value->color;
                $row[] = $value->size;
                $row[] = $value->supplier;
                $row[] = $value->quantity;
                $row[] = $value->requisition_date;
                $row[] = $value->send_date;
                $row[] = $value->test_send_date;
                $row[] = $value->test_status;
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->sample_count_all(),
            $this->model->sample_count_filtered(), $data);
        }
    }

    public function buyer_order_list(Request $request)
    {
        if($request->ajax())
        {
            if (!empty($request->buyer_id)) {
                $this->model->setBuyerID($request->buyer_id);
            }
            if (!empty($request->order_code)) {
                $this->model->setOrderCode($request->order_code);
            }
            if (!empty($request->order_ref_no)) {
                $this->model->setOrderRefNo($request->order_ref_no);
            }
            if (!empty($request->stl_no)) {
                $this->model->setOrderStlNo($request->stl_no);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getBuyerOrderDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = '<a class="add-new" id="order-view-' . $value->order_id . '" data-orderid="' . $value->order_id . '" data-type="Order View" data-toggle="tooltip" data-placement="top" title="" data-original-title="Order View">' .$value->order_code.'</a>';
                $row[] = $value->order_ref_no;
                $row[] = $value->hr_unit_name;
                $row[] = $value->brand;
                $row[] = $value->session;
                $row[] = $value->stl_no;
                $row[] = $value->order_qty;
                $row[] = $value->order_delivery_date;
                $row[] = $value->fob;
                $row[] = $value->change_status;
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->buyer_order_count_all(),
            $this->model->buyer_order_count_filtered(), $data);
        }
    }

    public function pdfBuyer($buyer_id)
    {
        $getUnit          = unit_by_id();
        $getSeason        = season_by_id();
        $getBrand         = brand_by_id();
        $getProductType   = product_type_by_id();
        $getGarmentType   = garment_type_by_id();
        $getSupplier      = supplier_by_id();
        $getSampleType    = sample_type_by_id();
        $getArticle       = article_by_id();

        $buyer = Buyer::with('buyer_contacts','agents','brands','seasons')->find($buyer_id);

        $styles = DB::table('mr_style as st')
        ->leftJoin('mr_brand as br','st.mr_brand_br_id','=','br.br_id')
        ->leftJoin('mr_product_type as pt','st.prd_type_id','=','pt.prd_type_id')
        ->leftJoin('mr_season as s','st.mr_season_se_id','=','s.se_id')
        ->leftJoin('mr_agents as a','st.local_agent','=','a.id')
        ->leftJoin('mr_stl_bom_other_costing as st_bom','st.stl_id','=','st_bom.mr_style_stl_id')
        ->select('st.*','br.br_name','pt.prd_type_name','s.se_name','st_bom.agent_fob','a.agent_name')
        ->where('st.mr_buyer_b_id',$buyer_id)
        ->get();

        $styles = collect($styles)->map(function($q){
            $styleStatus= 'pending';
            $backgroundColor='';
            if($q->bom_status == 1 && $q->costing_status ==2){
                $styleStatus = 'Approval Process';
                $backgroundColor = 'bg-warning';
            }else if($q->bom_status == 1 && $q->costing_status ==1){
                $styleStatus = 'Costing Approved';
                $backgroundColor = 'bg-success';
            }else if($q->bom_status == 1 && $q->costing_status ==3){
                $styleStatus = 'Costing Rejected';
                    $backgroundColor = 'bg-danger';
            }else{
                $styleStatus = 'Incomplete';
                    $backgroundColor = 'bg-primary';
            }
            $q->style_status = $styleStatus;
            $q->bg_color = $backgroundColor;
            return $q;
        });

        $samples = DB::table('mr_sample_requisition as sr')
        ->leftJoin('mr_style as s','sr.style','=','s.stl_id')
        ->select('sr.*','s.stl_no')
        ->where('sr.buyer',$buyer_id)
        ->whereNull('sr.deleted_at')
        ->get();

        $samples = collect($samples)->map(function($q) use ($getSeason,$getProductType,$getUnit,$getGarmentType,$getSupplier,$getSampleType,$getArticle){
            $q->sample_name   = isset($getSampleType[$q->sample_type]) ? $getSampleType[$q->sample_type]->sample_name : '';
            $q->prd_type_name = isset($getProductType[$q->product_type]) ? $getProductType[$q->product_type]->prd_type_name : '';
            $q->gmt_name      = isset($getGarmentType[$q->garment_type]) ? $getGarmentType[$q->garment_type]->gmt_name : '';
            $q->session       = isset($getSeason[$q->season]) ? $getSeason[$q->season]->se_name : '';
            $q->suppplier     = isset($getSupplier[$q->supplier]) ? $getSupplier[$q->supplier]->sup_name : '';
            $q->hr_unit_name  = isset($getUnit[$q->hr_unit_id]) ? $getUnit[$q->hr_unit_id]['hr_unit_name'] : '';
            $q->artical       = isset($getArticle[$q->artical]) ? $getArticle[$q->artical]->art_name : '';
            $q->construction  = isset($getArticle[$q->artical]) ? $getArticle[$q->artical]->construction : '';
            $q->composition   = isset($getArticle[$q->artical]) ? $getArticle[$q->artical]->composition : '';
            return $q;
        });

        $orders = DB::table('mr_order_entry as o')
        ->leftJoin('mr_style as s','o.mr_style_stl_id','=','s.stl_id')
        ->select('o.*','s.stl_no','s.stl_year','s.mr_brand_br_id as brand_id','s.mr_season_se_id as season_id')
        ->where('o.mr_buyer_b_id',$buyer_id)
        ->get();
        $orderIds = collect($orders)->pluck('order_id');
        $orderFOB = DB::table('mr_order_bom_other_costing')
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->pluck('agent_fob', 'mr_order_entry_order_id');

        $orders = collect($orders)->map(function($q) use ($getSeason,$getUnit,$getBrand,$orderFOB){
            $backgroundColor        = '';
            $changeStatus           = 'No Change';
            if($q->unit_change_status ==1){
                $backgroundColor    = 'bg-warning';
                $changeStatus       = 'Approval Process';
            }else if($q->unit_change_status ==2){
                $backgroundColor    = 'bg-success';
                $changeStatus       = 'Change Approved';
            }else if($q->unit_change_status ==3){
                $backgroundColor    = 'bg-danger';
                $changeStatus       = 'Change Rejected';
            }else{
                $backgroundColor    = 'bg-primary';
            }

            $q->session         = (isset($getSeason[$q->season_id]) ? $getSeason[$q->season_id]->se_name : ''). '-' . $q->stl_year ?? '';
            $q->hr_unit_name    = isset($getUnit[$q->unit_id]) ? $getUnit[$q->unit_id]['hr_unit_name'] : '';
            $q->brand           = isset($getBrand[$q->brand_id]) ? $getBrand[$q->brand_id]->br_name : '';
            $q->fob             = isset($orderFOB[$q->order_id]) ? $orderFOB[$q->order_id] : '';
            $q->change_status   = $changeStatus;
            $q->bg_color        = $backgroundColor;
            return $q;
        });

        ini_set("pcre.backtrack_limit", "5000000"); // Increase PDF HTML Load Size
        $pdf = PDF::loadView('merch.setup.pdf_buyer', [
            'buyer'           => $buyer,
            'styles'          => collect($styles)->chunk(25),
            'samples'          => collect($samples)->chunk(25),
            'orders'          => collect($orders)->chunk(25),

        ]);
        return $pdf->download('Buyer_Profile_'.$buyer->b_id.'_'.date('d_F_Y').'.pdf');
    }
    /// Buyer Brand info

    public function Buyer_brand()
    {
        // $brand = Brand::pluck('br_name', 'br_id');
        $brand = DB::table('mr_brand')->select('mr_brand.br_id','mr_buyer.b_name','mr_brand.br_name','mr_buyer.b_country')
        ->leftJoin('mr_buyer','mr_buyer.b_id','=','mr_brand.b_id')
        ->orderBy('br_id', 'desc')->get();
         // dd($brand);

        // $buyers = DB::table('mr_buyer')->orderBy('b_id', 'desc')->get();
        $buyers = DB::table('mr_buyer')->pluck('b_name','b_id');
        // dd($buyers);
        $productType = DB::table('mr_product_type')->pluck('prd_type_name', 'prd_type_id');
        $getContact = DB::table('mr_buyer_contact AS bc')
            ->get()->toArray();
        $getBuyerContact = collect($getContact)->groupBy('b_id', true)->map(function ($row) {
            return collect($row)->pluck('bcontact_person')->toArray();
        });

        $country = Country::pluck('cnt_name', 'cnt_name');

        $sizeModalData = array();


        $sizeTypes = DB::table('mr_prdz_size_pallete')
            ->orderBy('size', 'ASC')
            ->get();

        $digit = [];
        foreach ($sizeTypes as $k => $sizeT) {
            if ($sizeT->size_type == 'Digit') {
                $digit[$k] = $sizeT;
                unset($sizeTypes[$k]);
            }
        }
        usort($digit, function ($a, $b) {
            return $a->size - $b->size;
        });
        foreach ($digit as $k => $dig) {
            $sizeTypes[] = $dig;
        }

        foreach ($sizeTypes as $size1) {
            $dataGroup[$size1->size_type][] = $size1;
        }

        $sizeModalData[] = view('merch.setup.psize', compact('dataGroup'))->render();


        if (Cache::has('buyer_by_id')) {
            Cache::forget('buyer_by_id');
        }

        return view('merch/setup/buyer_brand', compact('buyers', 'country', 'sizeModalData', 'brand', 'productType', 'getBuyerContact'));
    }

    public function ajaxSaveBuyerBrand(Request $request)
    {
        // dd($request->all());
        // $request->validate([
        //     'march_b_name' => 'required',
        //     'march_buyer_short_name' => 'required',
        //     'country' => 'required',
        //     'march_buyer_address' => 'required',
        //     'march_buyer_contact' => 'required'
        // ]);
        $data = array();
        $data['type'] = 'error';
        $input = $request->all();
        // check existing buyer
        $input['march_b_name'] = $this->quoteReplaceHtmlEntry($request->march_b_name);
        // $buyer = Buyer::checkExistBuyer($input);

        // if ($buyer != null) {
        //     $data['message'] = ' This Buyer already exists';
        //     return response()->json($data);
        // }
        // return $input;
        DB::beginTransaction();
        try {
            $buyerName = $this->quoteReplaceHtmlEntry($request->march_b_name);

            $newBuyer = new Brand();
            $newBuyer->b_id = $buyerName;
            // $newBuyer->local_agent = $this->quoteReplaceHtmlEntry($request->march_buyer_agent);
            $newBuyer->br_name = $this->quoteReplaceHtmlEntry($request->brand_name);
            // $newBuyer->br_country = $request->country;
            // $newBuyer->b_address = $this->quoteReplaceHtmlEntry($request->march_buyer_address);
            //$newBuyer->created_by = auth()->user()->id;
            $newBuyer->save();
        // $this->logFileWrite("Buyer Added", $last_id); //log entry
        //     $data['type'] = 'success';
        //     $data['message'] = "Buyer successfully done.";
        //     $data['url'] = url()->previous();
            DB::commit();

            // if (Cache::has('buyer_by_id')) {
            //     Cache::forget('buyer_by_id');
            // }

            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }

    }


    public function index()
    {
        $sizeModalData = array();

        $sizeTypes = DB::table('mr_prdz_size_pallete')
            ->orderBy('size', 'ASC')
            ->get();
        $digit = [];
        foreach ($sizeTypes as $k => $sizeT) {
            if ($sizeT->size_type == 'Digit') {
                $digit[$k] = $sizeT;
                unset($sizeTypes[$k]);
            }
        }
        usort($digit, function ($a, $b) {
            return $a->size - $b->size;
        });
        foreach ($digit as $k => $dig) {
            $sizeTypes[] = $dig;
        }

        foreach ($sizeTypes as $size1) {
            $dataGroup[$size1->size_type][] = $size1;
        }

        $sizeData1=[];
        foreach($dataGroup as $dataGroup1){
            $sizeData1[]=$dataGroup1;
        }

        $data['sizeModalData'] =$sizeData1;
        $data['buyers'] = DB::table('mr_buyer')->orderBy('b_id', 'desc')->get();
        $data['productType'] = DB::table('mr_product_type')->get();
        $data['countries'] = Country::select('cnt_name', 'cnt_id')->orderBy('cnt_name','asc')->get();
        $data['payment_terms'] = DB::table('payment_terms')->where('status',1)->get();
        $data['currencies'] = DB::table('currencies')->select('id','currency_name')->where('status',1)->get();
        return view('merch.setup.buyer', compact('data'));
    }

    public function store(Request $request)
    {
    

    }

    private function input_validation($input,$step)
    {

        $rules = [
            "b_name" => "required|unique:mr_buyer,b_name",
            "buyer_email" => "nullable|email|unique:mr_buyer,buyer_email",
            "trade" => "required",
            "cnt_id" => "required",
        ];

        if(!empty($input['id']))
        {
            $rules['b_name'][1] = "unique:mr_buyer,b_name,".$input['id'];
            $rules['buyer_email'][2] = "unique:mr_buyer,buyer_email,".$input['id'];
        }
        $messages = [
            "b_name.required" => 'The buyer name field is required',
            "cnt_id.required" => 'The country field is required',
        ];
        if($step->step2 == true || $step->step3 == true || $step->step4 == true || $step->step5 == true || $step->step6 == true
        || $step->step7 == true || $step->step8 == true || $step->step9 == true)
        {
            foreach ($input['buyer_address'] as $key => $value) {
                $rules["buyer_address.$key.type"] = ['required'];
                $rules["buyer_address.$key.road"] = ['required'];
                $rules["buyer_address.$key.city"] = ['required'];
                $rules["buyer_address.$key.zip"] = ['required'];
                $rules["buyer_address.$key.country"] = ['required'];

                $messages["buyer_address.$key.type.required"] = "The address type field is required";
                $messages["buyer_address.$key.road.required"] = "The road field is required";
                $messages["buyer_address.$key.city.required"] = "The city field is required";
                $messages["buyer_address.$key.zip.required"] = "The zip field is required";
                $messages["buyer_address.$key.country.required"] = "The country field is required";
            }
        }

        if($step->step3 == true || $step->step4 == true || $step->step5 == true || $step->step6 == true || $step->step7 == true || $step->step8 == true || $step->step9 == true)
        {
            foreach ($input['buyer_brand_name'] as $key => $value) {
                $rules["buyer_brand_name.$key.br_name"] = ['required'];
                $messages["buyer_brand_name.$key.br_name.required"] = "The brand name field is required";
            }
        }


        if($step->step4 == true || $step->step5 == true || $step->step6 == true|| $step->step7 == true || $step->step8 == true || $step->step9 == true)
        {
            foreach ($input['buyer_contact_person'] as $key => $value) {
                $rules["buyer_contact_person.$key.bcontact_person"] = ['required'];
                $messages["buyer_contact_person.$key.bcontact_person.required"] = "The contact person field is required";
            }
        }

        if($step->step5 == true || $step->step6 == true || $step->step7 == true || $step->step8 == true || $step->step9 == true)
        {
            $rules = [
                "terms_conditions_one" => "required",
                "terms_conditions_two" => "required",
                "terms_conditions_three" => "required",
            ];

            $messages = [
                "terms_conditions_one.required" => 'The terms_conditions_one field is required',
                "terms_conditions_two.required" => 'The terms_conditions_two field is required',
                "terms_conditions_three.required" => 'The terms_conditions_three field is required',
            ];
          
        }

        if($step->step6 == true|| $step->step7 == true || $step->step8 == true || $step->step9 == true)
        {
            foreach ($input['buyer_sample'] as $key => $value) {
                $rules["buyer_sample.$key.scp_details"] = ['required'];
                $messages["buyer_sample.$key.scp_details.required"] = "The buyer sample field is required";
            }
        }

        if($step->step7 == true || $step->step8 == true || $step->step9 == true)
        {
            $rules = [
                "product_type" => "required",
                "gender" => "required",
                "size_group" => "required",
            ];
            $messages = [
                "product_type.required" => 'The product type field is required',
                "gender.required" => 'The gender field is required',
                "size_group.required" => 'The size group field is required',
                
            ];
            
        }

        if($step->step8 == true || $step->step9 == true)
        {
            $rules = [
                "season_name" => "required",
                "start_month_year" => "required",
                "end_month_year" => "required",
            ];

            $messages = [
                "season_name.required" => 'The season name field is required',
                "start_month_year.required" => 'The start month year field is required',
                "end_month_year.required" => 'The end month year field is required',
            ];
        }

        if($step->step9 == true)
        {

            $rules = [
                "account_name" => "required",
                "account_no" => "required",
                "swift_code" => "required",
                "bank_name" => "required",
                "branch" => "required",
            ];

            $messages = [
                "account_name.required" => 'The account name field is required',
                "account_no.required" => 'The account no field is required',
                "swift_code.required" => 'The swift code field is required',
                "bank_name.required" => 'The swift code field is required',
                "branch.required" => 'The branch field is required',
            ];

        }



        return ['rules'=>$rules,'messages'=>$messages];
    }
}
