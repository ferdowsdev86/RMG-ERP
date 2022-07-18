<?php

namespace App\Http\Controllers\Commercial\Import\ChalanData;

use App\Models\Commercial\CmFile;
use App\Models\Commercial\CmPiBom;
use App\Models\Commercial\CmPiMaster;
use App\Models\Commercial\CmInvoicePiBom;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Merch\ShortCodeLib as ShortCodeLib;
use App\Models\Merch\Supplier;
use App\Models\Commercial\Port;
use App\Models\Commercial\Item;
use App\Models\Commercial\CommBank;
use App\Models\Commercial\ImportDataEntry;
use App\Models\Commercial\Vessel;
use App\Models\Commercial\VesselVoyage;
use App\Models\Commercial\ImportInvoice;
use App\Models\Commercial\fabPocket;
use App\Models\Commercial\ImportInvFabric;
use App\Models\Commercial\ImportDataHistory;
use App\Models\Hr\Unit;
use App\Models\Merch\Country;
use App\Http\Controllers\Commercial\Import\ImportData\ImportDataController as ImportController;

use Validator, DB, ACL, Auth, DataTables;

class ChalanController extends Controller
{

    //Show Entry Form
    public function showForm(){
        $data=[];
        $data['ship_mode']=DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['shipping_company']=DB::table('mbmcomm.setup_shipping_company_name')->get();
        $data['document_type']=document_type();
        // $data['bankList']= CommBank::select('bank_name', 'id')->get();
        $data['countryList']= Country::select('cnt_name', 'cnt_id')->get();
        $data['unit']=unit_authorization_by_id();
        $data['importCode']= $this->autoCode();
        $data['vesselList']= DB::table('mbmcomm.setup_vessel_name')->get();
        $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
        ->select('btb.*','i.item_name','s.sup_name','f.file_no','u.hr_unit_short_name','b.short_code as bank_short_name')
        ->join('mr_cat_item as i','btb.mr_cat_item_id','=','i.id')
        ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->join('cm_file as f','btb.file_id','=','f.id')
        ->leftJoin('hr_unit as u','f.hr_unit','=','u.hr_unit_id')
        ->leftJoin('cm_bank as b','btb.bank_id','=','b.id')
        ->whereNull('btb.close_date')
        ->orderByDesc('btb.id')
        ->get();

        return view('commercial/import/consignment_data/consignment_data_entry', compact('data'));

        // $bankList= CommBank::pluck('bank_name', 'id');
        // $countryList= Country::pluck('cnt_name', 'cnt_id');
        // $portList= Port::pluck('port_name', 'id');
        // $vesselList= Vessel::pluck('vessel_name', 'id');
        // $fileList= DB::table('cm_pi_master AS cpm')
        //                 ->distinct('cpm.cm_file_id')
        //                 ->leftJoin('cm_file AS cf', 'cf.id', 'cpm.cm_file_id')
        //                 ->orderBy('cf.id', 'desc')
        //                 ->pluck('cf.file_no', 'cf.id');
        // $new_file_list= [];
        // foreach ($fileList as $key => $value) {
        //     if($key && $value){
        //         $new_file_list[$key]= $value;
        //     }
        // }
        // $fileList= $new_file_list;

        // $importCode= $this->autoCode();

        // return view('commercial/import/local_chalan/chalan_data_entry', compact('bankList', 'countryList', 'portList', 'vesselList', 'fileList', 'importCode'));
    }

    //generate improt data auto code
    public function autoCode(){
        $length=8;
        $randstr = "";
        srand((double)microtime() * 1000000);
        //our array add all letters and numbers if you wish
        $chars = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        for ($rand = 1; $rand <= $length; $rand++) {
            $random = rand(0, count($chars) - 1);
            $randstr .= $chars[$random];
        }
        return ($randstr.'/'.date('y'));
    }

    public function checkPiQtyByLc($ilc_no){
        $cm_pi = DB::table('cm_pi_master AS cpm')
                    ->select('cpm.*')
                    ->Join('cm_pi_forwarding_details AS cd','cd.cm_pi_master_id','cpm.id')
                    ->leftJoin('cm_btb AS b', 'b.cm_pi_forwarding_master_id','cd.cm_pi_forwarding_master_id')
                    ->where('b.id', $ilc_no)
                    ->get();
        $total_rem = 0;
        foreach ($cm_pi as $key => $pi) {
            $master = DB::table('cm_pi_bom')->where('cm_pi_master_id', $pi->id)->sum('pi_qty');
            $invoice = DB::table('cm_invoice_pi_bom')->where('cm_pi_master_id',$pi->id)->sum('shipped_qty');

            $total_rem +=($master-$invoice);
        }

        return $total_rem;

    }


    public function storeForm(Request $request){
        $validator= Validator::make($request->all(), [
            'country' => 'required',
            'port' => 'required',
            'freight' => 'required',
            'transport_doc_no' => 'required',
            'transport_doc_date' => 'required',
            'package' => 'required',
            'ilc_nbr' => 'required|unique:mysql_commercial.mbmcomm.import_master,btb_master_id',
            'ship_mode' => 'required',
            'ship_co' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        DB::beginTransaction();
        try{
            $import_id = DB::table('mbmcomm.import_master')->insertGetId([
                'imp_code' => $request->import_code,
                'btb_master_id' => $request->ilc_nbr,
                'country_id' => $request->country,
                'port_id' => $request->port,
                'ship_company_id' => $request->ship_co,
                'ship_mode_id' => $request->ship_mode,
                'freight' => $request->freight,
                'fcl' => $request->fcl,
                'doc_type' => $request->doc_type,
                'doc_recv_date' => $request->rcv_date,
                'transp_doc_no1' => $request->transport_doc_no,
                'transp_doc_no2' => $request->transport_doc_ref,
                'transp_doc_date' => $request->transport_doc_date,
                'weight' => $request->weight,
                'cubic_measurement' => $request->cbm,
                'package' => $request->package,
                'res_no' => $request->res_no,
                'fab_qty' => $request->fab_qty,
                'assesment_value' => $request->value,
                'remarks' => $request->rmks,
                'voyage_vessel_no' => $request->voyage_no,
                'container_1' => $request->container1,
                'container_2' => $request->container2,
                'container_3' => $request->container3,
                'vessel_id' => $request->mother_vessel,
                'vessel_id_1' => $request->mother_vessel1,
                'created_by' => auth()->user()->id,

            ]);
            if($import_id){
                $import_child=[];
                foreach($request->pi as $pi){
                    $import_child[]=[
                        'import_id' => $import_id,
                        'cm_pi_details_id' => $pi['cm_pi_details_id']??null,
                        'inv_no' => $pi['inv_no']??null,
                        'inv_date' => $pi['inv_date']??null,
                        'pi_qty' => $pi['f_qty']??null,
                        'unit_id' => $pi['unit']??null,
                        'value' => $pi['value']??null,
                        'pi_unit_price' => $pi['u_price']??null,
                        'created_by' => auth()->user()->id,
                    ];

                }

                DB::table('mbmcomm.import_child')->insert($import_child);
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Consignment insert';
            return $data;
        }catch(\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }


        // if ($request->isMethod('post'))
        // {
        //    DB::beginTransaction();
        //     try {
        //         $data = $request->all();

        //         $remaining = $this->checkPiQtyByLc($data['ilc_no']);

        //         if($data['quantity'] <= $remaining){

        //             $newimp= new ImportDataEntry();

        //             $newimp->imp_code = $data['importcode'];
        //             $newimp->cm_file_id = $data['file_no'];
        //             $newimp->mr_supplier_sup_id = $data['supplier_no'];
        //             $newimp->cm_btb_id = $data['ilc_no'];
        //             $newimp->hr_unit = $data['unit_id'];
        //             $newimp->cm_bank_id = $data['bank'];
        //             $newimp->imp_lc_type = $data['impdatatype'];
        //             $newimp->data_type = 1;
        //             $newimp->arriving_date = $data['arriving_date'];
        //             $newimp->transp_doc_no1 = $data['tr_doc1'];
        //             $newimp->transp_doc_date = $data['tr_doc_date'];
        //             $newimp->carrier = $data['carrier'];
        //             $newimp->package     = $data['package'];
        //             $newimp->doc_type    = $data['doc_type'];
        //             $newimp->qty           = $data['quantity'];
        //             $newimp->value         = $data['value'];
        //             $newimp->save();



        //             $new_import = [];
        //             $input = $request->all();
        //             $last_id = $newimp->id;

        //             $invoice['cm_imp_data_entry_id']= $last_id;
        //             $invoice['invoice_no']= $request->invoice_no;
        //             $invoice['invoice_date']= $request->invoice_date;

        //             $last_invoice = DB::table('cm_imp_invoice')->insertGetId($invoice);

        //             //Store Invoice Data Import Invoice Table
        //             if(isset($request->shipped) && sizeof($request->shipped)>0){

        //                 foreach ($request->shipped as $pi_key => $pi_value) {

        //                     if(count($pi_value)>0){

        //                         foreach ($pi_value as $bom_key => $bom_value) {
        //                             //if($bom_value['shipped_qty']>0){
        //                                 $pi['cm_imp_invoice_id'] = $last_invoice;
        //                                 $pi['cm_pi_master_id'] = $pi_key;
        //                                 $pi['cm_pi_bom_id'] = $bom_key;
        //                                 $pi['shipped_qty'] = $bom_value['shipped_qty'];
        //                                 DB::table('cm_invoice_pi_bom')->insert($pi);
        //                             //}
        //                         }
        //                     }
        //                 }
        //             }

        //             // $this->logFileWrite("Commercial-> Import Data Entry Saved", $last_id );
        //            DB::commit();
        //             return back()->with('success', "Chalan  Information Successfully Added!!!");
        //         }else{
        //             return back()->with('error', 'Remaining quantity is less!');
        //         }
        //     } catch (\Exception $e) {
        //        DB::rollback();
        //       return back()->with('error', $e->getMessage());
        //     }
        // }
    }

    #----Imort Data List----------/
    public function showList(){

        $data  = DB::table('mbmcomm.import_master AS a')

        ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name','f.short_name AS shipping_company_name')
        ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
        ->join('mr_country AS c','a.country_id','c.cnt_id')
        ->join('cm_port AS d','a.port_id','d.id')
        ->join('mbmcomm.setup_shipping_mode AS e','a.ship_mode_id','e.id')
        ->join('mbmcomm.setup_shipping_company_name AS f','a.ship_company_id','f.id')




        ->orderByDesc('a.id')
        ->get();



        return view('commercial/import/local_chalan/local_chalan_list', compact('data'));
    }

    //get Import Data List Data
    public function getChalanListData(){

        $data = DB::table('cm_imp_data_entry as cmpde')
            ->select(
                "cmpde.id",
                "cb.bank_name",
                "cmpde.imp_lc_type",
                "cmpde.transp_doc_no1",
                "cmpde.transp_doc_date",
                "cmpde.value",
                "cmpde.qty",
                "cf.file_no",
                "hu.hr_unit_name",
                "cmpde.cm_btb_id",
                "ms.sup_name"
            )
            ->leftJoin("cm_bank AS cb", "cb.id", "=",  "cmpde.cm_bank_id")
            ->leftJoin("cm_file As cf", "cf.id","=","cmpde.cm_file_id")
            ->leftJoin("hr_unit As hu", "hu.hr_unit_id","=", "cmpde.hr_unit")
            ->leftJoin("mr_supplier As ms","ms.sup_id","=","cmpde.mr_supplier_sup_id")
            ->where('cmpde.imp_lc_type', 'Local')
            ->groupBy('cmpde.id')
            ->orderBy('cmpde.id','DESC')
            ->get();

            // dd($data);

        return DataTables::of($data)->addIndexColumn()

            /// Query for Action

            ->editColumn('action', function ($data) {

                $action_buttons= "<div class=\"btn-group\">
                            <a href=".url('commercial/import/local_chalan/edit/'.$data->id)." class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"Edit Import Data\" style=\"height:25px; width:26px;\">
                                <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
                            </a>
                            <a href=".url('commercial/import/local_chalan/'.$data->id.'/delete')." class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Delete\" style=\"height:25px; width:26px;\"  onclick=\"return confirm('Are you sure?')\" >
                                <i class=\"ace-icon fa fa-trash bigger-120\"></i>
                            </a> ";
                        $action_buttons.= "</div>";

                return $action_buttons;

            })
            ->rawColumns(['action'])
            ->toJson();

    }

    //delete Import Data
    public function deleteEntry($id){
        // dd($id);
        try {
            DB::beginTransaction();
            DB::table('cm_imp_data_entry')->where('id', $id)->delete();
            $invoiceList= DB::table('cm_imp_invoice')->where('cm_imp_data_entry_id', $id)->pluck('id');
            DB::table('cm_imp_invoice')->where('cm_imp_data_entry_id', $id)->delete();
            DB::table('cm_invoice_pi_bom')->whereIn('cm_imp_invoice_id', $invoiceList)->delete();

            DB::commit();
            $this->logFileWrite("Chalan Data Deleted", $id);
            return redirect('commercial/import/local_chalan/list')
                    ->with('success', "Chalan Data Deleted Successfully!");

        } catch (\Exception $e) {
            $msg= $e->getMessage();
            return redirect('commercial/import/local_chalan/list')
                    ->with('error', $msg);
        }
    }

    //edit form
    public function editForm($id){
        $import_master = DB::table('mbmcomm.import_master')->where('id',$id)->first();
        $data=[];
        $data['ship_mode']=DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['shipping_company']=DB::table('mbmcomm.setup_shipping_company_name')->get();
        $data['document_type']=document_type();
        // $data['bankList']= CommBank::select('bank_name', 'id')->get();
        $data['countryList']= Country::select('cnt_name', 'cnt_id')->get();
        $data['unit']=unit_authorization_by_id();
        $data['importCode']= $import_master->imp_code;

        $data['vesselList']= DB::table('mbmcomm.setup_vessel_name')->get();

        $data['import_master'] = $import_master;

        $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
        ->select('btb.*','i.item_name','s.sup_name','f.file_no','u.hr_unit_short_name','b.short_code as bank_short_name')
        ->join('mr_cat_item as i','btb.mr_cat_item_id','=','i.id')
        ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->join('cm_file as f','btb.file_id','=','f.id')
        ->leftJoin('hr_unit as u','f.hr_unit','=','u.hr_unit_id')
        ->leftJoin('cm_bank as b','btb.bank_id','=','b.id')
        ->where('btb.id',$import_master->btb_master_id)
        ->orderByDesc('btb.id')
        ->get();

        return view('commercial/import/consignment_data/consignment_data_edit', compact('data'));
        // $importData= DB::table('cm_imp_data_entry AS de')
        //                 ->where('de.id', $id)
        //                 ->leftJoin('hr_unit AS u', 'u.hr_unit_id', 'de.hr_unit')
        //                 ->select([
        //                     'de.*',
        //                     'u.hr_unit_name'
        //                 ])
        //                 ->first();
        // // dd($importData);
        // $bankList= CommBank::pluck('bank_name', 'id');
        // $countryList= Country::pluck('cnt_name', 'cnt_id');
        // $portList= Port::pluck('port_name', 'id');
        // $vesselList= Vessel::pluck('vessel_name', 'id');
        // $fileList= DB::table('cm_pi_master AS cpm')
        //                 ->distinct('cpm.cm_file_id')
        //                 ->leftJoin('cm_file AS cf', 'cf.id', 'cpm.cm_file_id')
        //                 ->orderBy('cf.id', 'desc')
        //                 ->pluck('cf.file_no', 'cf.id');
        // $new_file_list= [];
        // foreach ($fileList as $key => $value) {
        //     if($key && $value){
        //         $new_file_list[$key]= $value;
        //     }
        // }
        // $fileList= $new_file_list;

        // $voyageList= VesselVoyage::where('cm_vessel_id', $importData->cm_vessel_id)
        //                             ->pluck('voyage_name', 'id');

        // $suppliers = DB::table('cm_btb')
        //             ->where('cm_file_id', $importData->cm_file_id)
        //             ->leftJoin('mr_supplier','mr_supplier.sup_id','cm_btb.mr_supplier_sup_id')
        //             ->pluck('sup_name','sup_id');

        // $ilcs= ImportController::ilcList($importData->cm_file_id, $importData->mr_supplier_sup_id);


        // //dd($ilcs);
        // //get invoice information
        // $invoiceInfo= DB::table('cm_imp_invoice')
        //                 ->where('cm_imp_data_entry_id', $id)
        //                 ->first();



        // //get All Pi List
        // $cm_pi=DB::table('cm_invoice_pi_bom as cipb')
        //         ->select(
        //             'cpm.id',
        //             'cpm.pi_no',
        //             'cpm.pi_date',
        //             DB::raw('sum(cipb.shipped_qty) as shipped_qty')
        //             )
        //         ->where('cipb.cm_imp_invoice_id', $invoiceInfo->id)
        //         ->Join('cm_pi_master as cpm', 'cpm.id', 'cipb.cm_pi_master_id')
        //         ->groupBy('cipb.cm_pi_master_id')
        //         ->get();



        // $piBomList= $this->getPIBomListEdit($importData->cm_btb_id, $invoiceInfo->id);
        // //dd($piBomList);

        // return view('commercial/import/local_chalan/chalan_data_edit', compact('importData', 'bankList', 'countryList', 'portList', 'vesselList', 'fileList', 'voyageList', 'suppliers', 'ilcs', 'invoiceInfo',  'cm_pi', 'piBomList'));
    }

     public function getCatItemsConsClr($where, $groupBy){
        $categories = DB::table('mr_order_booking As mob')
                        ->Join("cm_pi_bom as cpb","mob.id" ,"cpb.mr_order_booking_id")
                        ->leftJoin('mr_order_bom_costing_booking AS b','b.id','mob.mr_order_bom_costing_booking_id')
                        ->leftJoin("mr_cat_item AS i", function($join) {
                            $join->on("i.mcat_id", "=", "b.mr_material_category_mcat_id");
                            $join->on("i.id", "=", "b.mr_cat_item_id");
                        })
                        ->LeftJoin('cm_pi_forwarding_details AS cd','cd.cm_pi_master_id','cpb.cm_pi_master_id')
                        ->leftJoin('cm_btb AS btb', 'btb.cm_pi_forwarding_master_id','cd.cm_pi_forwarding_master_id')
                        ->where($where)
                        ->groupBy($groupBy)
                        ->pluck($groupBy);
        return $categories;

    }

    public  function getPIBomListEdit($ilc_no,$invoice_id){
        $categories = DB::table('mr_order_booking As mob')
                        ->Join("cm_pi_bom as cpb","mob.id" ,"cpb.mr_order_booking_id")
                        ->Join("cm_invoice_pi_bom as cipb", "cipb.cm_pi_bom_id" ,"cpb.id")
                        ->leftJoin('mr_order_bom_costing_booking AS b','b.id','mob.mr_order_bom_costing_booking_id')
                        ->leftJoin("mr_cat_item AS i", function($join) {
                            $join->on("i.mcat_id", "=", "b.mr_material_category_mcat_id");
                            $join->on("i.id", "=", "b.mr_cat_item_id");
                        })
                        ->LeftJoin('cm_pi_forwarding_details AS cd','cd.cm_pi_master_id','cpb.cm_pi_master_id')
                        ->leftJoin('cm_btb AS btb', 'btb.cm_pi_forwarding_master_id','cd.cm_pi_forwarding_master_id')
                        ->where('btb.id', $ilc_no)
                        ->where('cipb.cm_imp_invoice_id', $invoice_id)
                        ->groupBy('b.mr_material_category_mcat_id')
                        ->pluck('b.mr_material_category_mcat_id');

        $bomList = '';
        $bom = [];
        foreach ($categories as $key => $category) {
            $items = $this->getCatItemsConsClr(['btb.id'=>$ilc_no,'b.mr_material_category_mcat_id'=>$category],'b.mr_cat_item_id');
            foreach ($items as $key => $item) {
                $constructions = $this->getCatItemsConsClr(['btb.id'=>$ilc_no,'b.mr_material_category_mcat_id'=>$category,'b.mr_cat_item_id'=>$item],'b.mr_construction_id');
                foreach ($constructions as $key => $con) {
                    $depends = $this->getCatItemsConsClr(['btb.id'=>$ilc_no,'b.mr_material_category_mcat_id'=>$category,'b.mr_cat_item_id'=>$item,'b.mr_construction_id'=>$con],'b.depends_on');
                    $bomList .= $this->getCatItemsConsClrWiseBomEdit(['btb.id'=>$ilc_no,'b.mr_material_category_mcat_id'=>$category,'b.mr_cat_item_id'=>$item,'b.mr_construction_id'=>$con,'cipb.cm_imp_invoice_id'=>$invoice_id],$ilc_no,$invoice_id);
                    //$bom[$category][$item][$con]= 'hi';

                }
            }
        }

        return $bomList;
    }

    public function getCatItemsConsClrWiseBomEdit($where,$btb,$invoice_id){
        $booking = DB::table('mr_order_booking As mob')
                        ->select(
                          "mc.clr_name",
                          DB::raw('SUM(mob.booking_qty) AS booking_qty'),
                          "mob.size",
                          "sz.mr_product_pallete_name",
                          "mob.id",
                          "c.mcat_name",
                          "c.mcat_id",
                          "i.item_name",
                          "i.item_code",
                          "i.id as item_id",
                          "i.dependent_on",
                          "s.sup_name",
                          "a.art_name",
                          "com.comp_name",
                          "con.construction_name",
                          "b.item_description",
                          "b.uom",
                          "b.consumption",
                          "b.extra_percent",
                          "b.precost_unit_price",
                          "cpb.currency",
                          DB::raw('SUM(cpb.pi_qty) AS pi_qty'),
                          "cpb.shipped_date",
                          "cpb.mr_po_booking_id",
                          "cpb.id AS cm_pi_bom_id",
                          "mob.mr_order_bom_costing_booking_id",
                          "mob.mr_cat_item_id",
                          "b.order_id",
                          "b.depends_on",
                          "b.mr_construction_id",
                          "mc.clr_id",
                          "mob.size",
                          "cipb.shipped_qty",
                          "cipb.id as cipb_id"
                        )
                        ->leftJoin('mr_order_bom_costing_booking AS b','b.id','mob.mr_order_bom_costing_booking_id')
                        ->leftJoin("mr_material_category AS c", function($join) {
                          $join->on("c.mcat_id", "=", "b.mr_material_category_mcat_id");
                        })
                        ->leftJoin("mr_cat_item AS i", function($join) {
                            $join->on("i.mcat_id", "=", "b.mr_material_category_mcat_id");
                            $join->on("i.id", "=", "b.mr_cat_item_id");
                        })
                        ->leftJoin("mr_material_color AS mc", "mc.clr_id", "mob.mr_material_color_id")
                        ->leftJoin("mr_supplier AS s", "s.sup_id", "b.mr_supplier_sup_id")
                        ->leftJoin("mr_article AS a", "a.id", "b.mr_article_id")
                        ->leftJoin("mr_composition AS com", "com.id", "b.mr_composition_id")
                        ->leftJoin("mr_construction AS con", "con.id", "b.mr_construction_id")
                        ->leftJoin("mr_product_size AS sz", "sz.id","mob.size")
                        ->Join("cm_pi_bom as cpb","mob.id" ,"cpb.mr_order_booking_id")
                        ->Join("cm_invoice_pi_bom as cipb", "cipb.cm_pi_bom_id" ,"cpb.id")
                        ->Join('cm_pi_forwarding_details AS cd','cd.cm_pi_master_id','cpb.cm_pi_master_id')
                        ->leftJoin('cm_btb AS btb', 'btb.cm_pi_forwarding_master_id','cd.cm_pi_forwarding_master_id')
                        ->where($where)
                        ->groupBy("mob.mr_material_color_id","mob.size")
                        ->orderBy("mob.id")
                        ->get();

        return view("commercial/import/import_data/pi_bom_edit", compact('booking','btb','invoice_id'))->render();

    }


    //Import Data Update
    public function updateData(Request $request){
        // dd($request->all());
        if ($request->isMethod('post'))
        {
           DB::beginTransaction();
            try {
                $data = $request->all();
                ImportDataEntry::where('id', $data['data_entry_id'])
                    ->update([
                        'cm_bank_id'            => $data['bank'],
                        'imp_lc_type'           => $data['impdatatype'],
                        'transp_doc_no1'        => $data['tr_doc1'],
                        'transp_doc_date'       => $data['tr_doc_date'],
                        'imp_lc_type'           => $data['impdatatype'],
                        'carrier'               => $data['carrier'],
                        'package'               => $data['package'],
                        'doc_type'              => $data['doc_type'],
                        'doc_recv_date'         => $data['docdate'],
                        'qty'                   => $data['quantity'],
                        'value'                 => $data['value'],
                        'arriving_date'         => $data['arriving_date']
                    ]);

                DB::table('cm_imp_invoice')
                    ->where('id', $data['invoice_id'])
                    ->update([
                        'invoice_no'    => $data['invoice_no'],
                        'invoice_date'  => $data['invoice_date']
                    ]);


                $new_import = [];
                $input = $request->all();

                $last_invoice = $data['invoice_id'];

                if(isset($request->shipped) && sizeof($request->shipped)>0){
                    foreach ($request->shipped as $key => $value) {
                        $up = CmInvoicePiBom::find($key);
                        $up->shipped_qty = $value;
                        $up->save();
                    }
                }


                // $this->logFileWrite("Commercial-> Import Data Entry Saved", $last_id );
               DB::commit();
                return back()->with('success', "Import Data Information Successfully Updated!!!");
            } catch (\Exception $e) {
               DB::rollback();
              return back()->with('error', $e->getMessage());
            }
        }
    }
    public function getPiData(Request $request){
        try {
            $pi_ids=DB::table('mbmcomm.btb_child')->where('btb_master_id',$request->btb_id)->pluck('cm_pi_master_id')->toArray();
            $pi = DB::table('cm_pi_master as a')
            ->join('cm_pi_details as b','a.id','b.pi_id')
            ->join('mr_order_entry as f', 'b.order_id','f.order_id')
            // ->leftJoin('mr_material_category as c', 'b.mr_cat_item_mcat_id','c.mcat_id')
            ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id','d.id')
            ->leftJoin('mr_material_color as e', 'b.clr_id','e.clr_id')
            ->leftJoin('hr_unit as g', 'a.unit_id','g.hr_unit_id')
            ->leftJoin('mr_style as h', 'f.mr_style_stl_id','h.stl_id')
            ->select([
                    'a.*',
                    'b.id as cm_pi_details_id',
                    'b.pi_qty as f_qty',
                    'b.pi_value as value',
                    'b.pi_unit_price as u_price',
                    // 'c.mcat_name',
                    'd.item_name',
                    'e.clr_name',
                    'f.order_code',
                    'g.hr_unit_short_name',
                    'g.hr_unit_id',
                    'h.stl_no as byr_ref1',
                    'h.stl_product_name as byr_ref2',
                ])

            ->whereIn('a.id',$pi_ids)
            ->orderBy('a.pi_no','ASC')
            // ->where('a.pi_no', 'like',  $request->pi_no . '%')
            ->get();
            $data['value'] = $pi;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function getCountryWisePortData(Request $request){
        try {
            $portList= Port::where('cnt_id',$request->cnt_id)->select('port_name', 'id')->get();
            $data['value'] = $portList;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    // public function getBankWiseBtbData(Request $request){
    //     try {
    //         $btb_list = DB::table('mbmcomm.btb_master as btb')
    //             ->select('btb.*','i.item_name','s.sup_name','f.file_no','u.hr_unit_short_name')
    //             ->join('mr_cat_item as i','btb.mr_cat_item_id','=','i.id')
    //             ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
    //             ->join('cm_file as f','btb.file_id','=','f.id')
    //             ->leftJoin('hr_unit as u','f.hr_unit','=','u.hr_unit_id')
    //             ->where('btb.bank_id',$request->bank_id)
    //             ->whereNull('btb.close_date')
    //             ->orderByDesc('btb.id')
    //             ->get();
    //         $data['value'] = $btb_list;
    //         $data['type'] = 'success';
    //         return $data;
    //     } catch (\Exception $e) {
    //         $data['value'] = [];
    //         $data['type'] = 'error';
    //         return $data;
    //     }
    // }
}
