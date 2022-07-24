<?php

namespace App\Http\Controllers\Commercial\SeasOrPort\Import;

use App\Http\Controllers\Controller;
use App\Models\Commercial\Agent;
use App\Models\Commercial\ImportDataEntry;
use App\Models\Commercial\ConsignmentSeaPort;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\Commercial\Vessel;
use App\Models\Commercial\Port;
use DB, Validator;

class ImportDataUpdateController extends Controller
{
    public function index($id)
    {
        try {
            $data=[];
            $data['import_master'] = DB::table('mbmcomm.import_master')->where('id', $id)->first();
            $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
            ->select('btb.*', 's.sup_name', 's.sup_code','f.file_no','u.hr_unit_short_name','b.short_code as bank_short_name')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->leftJoin('hr_unit as u','f.hr_unit','=','u.hr_unit_id')
            ->leftJoin('bank as b','btb.bank_id','=','b.id')
            ->where('btb.id', $data['import_master']->btb_master_id)
            ->orderByDesc('btb.id')
            ->first();
            $item_cat_id = explode(',',$data['btb_list']->mr_cat_id);
            $data['fab_item'] = false;
            $data['acc_item'] = false;

            foreach($item_cat_id as $cat_id){
                if($cat_id=='1'){
                    $data['fab_item'] =true;
                }else{
                    $data['acc_item'] =true;
                }
            }
            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
            $data['uomList']= DB::table('uom')->get();
            $data['currencyList']= DB::table('currencies')->get();
            $data['import_child_container'] = DB::table('mbmcomm.import_child_container')->select('name AS container_name', 'size AS container_size')->where('import_id',$id)->get()->toArray();





            // $data['vesselList']= Vessel::select('vessel_name', 'id')->get();
            $data['portList']= Port::select('port_name', 'id')->get();
            $data['document_type']=document_type();

            return view('commercial/import/import_data_update/consignment_on_high_seas', compact('data'));
        } catch (\Exception $e) {
            $msg= $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }

  public function fileWiseValue($fId)
  {
  	$getValues = ImportDataEntry::getValueFileIdWise($fId);
  	return view('commercial.xinnah.import.data_update.fileid_wise_value', compact('getValues'));
  }

  public function valueWisePackage($vId)
  {
  	$getPackages = ImportDataEntry::getPackageValueWise($vId);
  	return view('commercial.xinnah.import.data_update.value_wise_package', compact('getPackages'));
  }

  public function ConsignmentSeasPortSearch(Request $request)
  {
  	$input = $request->all();
  	try {
  		$getResult = ImportDataEntry::getConsignmentHighSeasSearchWise($input);

  		return view('commercial.xinnah.import.data_update.search_result' , compact('getResult'));
  	} catch (\Exception $e) {
    	return 'error';
  	}
  }
  public function checkDataLoad(Request $request)
  {
    $data = $request->all();
    $consignmentSeaPort = ConsignmentSeaPort::checkExistsDB($data);
    $getDataEntry = ImportDataEntry::getIdWise($data['cm_imp_data_entry_id']);
    $getAgent = Agent::get();
    try {
      if($data['page_type'] == 'seas'){
        $url = 'commercial.xinnah.import.data_update.consignment_sea_entry';
      }elseif($data['page_type'] == 'port'){
        if($consignmentSeaPort != null){
          $url = 'commercial.xinnah.import.data_update.consignment_port_entry';
        }else{
          return '<h4 class="text-center">No Sea Data Found! <br> Please entry sea data</h4>';
        }
      }else{
        $url = 'commercial.xinnah.import.data_update.404';
      }
      return view($url, compact('data','consignmentSeaPort', 'getAgent', 'getDataEntry'));
    } catch (\Exception $e) {
      return 'error';
    }
  }

    public function saveData(Request $request)
    {


        // dd($request->all(),$request->import_master_id);

        $validator= Validator::make($request->all(), [
            // 'country' => 'required',
            // 'port' => 'required',
            // 'freight' => 'required',
            'master_bL' => 'required',
            'vsl_berth' => 'required',
            // 'transport_doc_date' => 'required',
            // 'package' => 'required',
            // 'ship_mode' => 'required',
            // 'ship_co' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }else{
            $inp_val = ($request->fab_qty??0)+($request->acc_qty??0);
            $totalValue =  (double)DB::table('mbmcomm.import_master AS a')
            ->join('mbmcomm.btb_master as b', 'a.btb_master_id', 'b.id')
            ->where('a.id', $request->import_master_id)->select('b.total_amend_amount')->first()->total_amend_amount ?? 0;
            if($inp_val > $totalValue){
                $data['message'] = 'Quantity exced total Quantity!';
                $data['type'] = 'error';
                return $data;
            }
        }

        DB::beginTransaction();
        try{
            $import_master_id = $request->import_master_id;
            DB::table('mbmcomm.import_master')->where('id', $import_master_id)->update([
                // 'country_id' => $request->country,
                // 'port_id' => $request->port,
                // 'ship_company_id' => $request->ship_co,
                // 'ship_mode_id' => $request->ship_mode,
                // 'freight' => $request->freight,
                'fcl' => $request->fcl_lcl,
                'doc_type' => $request->doc_type,

                // 'doc_recv_date' => $request->rcv_date,
                'transp_doc_no1' => $request->master_bL,
                'transp_doc_no2' => $request->house_bL,
                // 'transp_doc_date' => $request->transport_doc_date,
                'weight' => $request->weight,
                'cubic_measurement' => $request->cbm,
                'vsl_berth' => $request->vsl_berth,
                'eta_ctg' => $request->eta_ctg,
                'document_dsp' => $request->document_dsp,

                // 'package' => $request->package,
                'fab_qty' => $request->fab_qty,
                'fab_uom_id' => $request->f_uom,
                'fab_value' => $request->fab_value,

                'fab_currency_id' => $request->f_currency,
                'acc_qty' => $request->acc_qty,
                'acc_uom_id' => $request->acc_uom,
                'acc_value' => $request->acc_value,
                'acc_currency_id' => $request->acc_currency,
                // 'voyage_vessel_no' => $request->voyage_no,
                'vessel_id' => $request->mother_vessel,
                'vessel_id_1' => $request->feeder_vessel,

            ]);



            DB::table('mbmcomm.import_child_container')->where('import_id',$import_master_id)->delete();
            $import_child_container=[];
            foreach($request->container as $container){
                $import_child_container[]=[
                    'import_id' => $import_master_id,
                    'name' => $container['container_name']??null,
                    'size' => $container['container_size']??null,
                ];
            }
            DB::table('mbmcomm.import_child_container')->insert($import_child_container);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Consignment on High Seas Saved';
            return $data;
        }catch(\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }







        // dd($request->all(),$request->import_master_id);
        // exit;
        // $input = $request->except(['_token']);
        // $consignmentSeaPort = ConsignmentSeaPort::checkExistsDB($input);
        // //return $input;

        // try {
        //   if($consignmentSeaPort != null){
        //     $consignmentSeaPortId = $consignmentSeaPort->id;
        //     if($input['page_type'] == 'seas'){

        //       $getData = ConsignmentSeaPort::updateConsignmentSeaInfo($consignmentSeaPortId, $input);
        //       $msg = 'Successfull consignment sea updated info';
        //     }elseif($input['page_type'] == 'port'){
        //       $getData = ConsignmentSeaPort::updateConsignmentPortInfo($consignmentSeaPortId, $input);
        //       $msg = 'Successfull consignment port updated info';
        //     }

        //   }else{
        //     $input = $request->except(['_token', 'page_type']);
        //     $consignmentSeaPortId = ConsignmentSeaPort::insertGetId($input);
        //     $msg = 'Successfull consignment sea create';
        //   }
        //   $this->logFileWrite($msg, $consignmentSeaPortId);
        //   return redirect()->back()->with('success', $msg);
        // } catch (\Exception $e) {
        //   $bug1 = $e->errorInfo[2];
        //   return redirect()->back()->with('error', $bug1);
        // }
    }
    public function list()
    {
        $data  = DB::table('mbmcomm.import_master AS a')
            ->select('a.*', DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value' ), 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name','f.short_name AS shipping_company_name','g.file_no AS file', 's.sup_name')
            ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
            ->join('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
            ->join('mr_country AS c','a.country_id','c.cnt_id')
            ->join('cm_port AS d','a.port_id','d.id')
            ->join('mbmcomm.setup_shipping_mode AS e','a.ship_mode_id','e.id')
            ->join('mbmcomm.setup_shipping_company_name AS f','a.ship_company_id','f.id')
            ->join('cm_file as g', 'b.file_id', 'g.id')
            ->orderByDesc('a.id')
            ->get();
        return view('commercial/import/import_data_update/consignment_list', compact('data'));

    }

  public function listOfSeaData()
  {
    $data = ConsignmentSeaPort::getListOfSeas();
    return DataTables::of($data)->addIndexColumn()
    ->addColumn('action', function($data){
     $action_buttons= "<div class=\"btn-group\">
            <a href=".url('comm/import/import-data-update/consignment/seas/'.$data->id.'/edit')." class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"Edit\" style=\"height:25px; width:26px;\">
                <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
            </a>
            <a onclick=\"deleteData($data->id)\" class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Delete\" style=\"height:25px; width:26px;\">
                <i class=\"ace-icon fa fa-trash bigger-120\"></i>
            </a> ";
        $action_buttons.= "</div>";

        return $action_buttons;
    })
    ->make(true);
  }

  public function listOfPortData()
  {
    $data = ConsignmentSeaPort::getListOfPort();
    return DataTables::of($data)->addIndexColumn()
    ->addColumn('action', function($data){
     $action_buttons= "<div class=\"btn-group\">
            <a href=".url('comm/import/import-data-update/consignment/port/'.$data->id.'/edit')." class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"Edit\" style=\"height:25px; width:26px;\">
                <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
            </a>
            <a onclick=\"deleteData($data->id)\" class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Delete\" style=\"height:25px; width:26px;\">
                <i class=\"ace-icon fa fa-trash bigger-120\"></i>
            </a> ";
        $action_buttons.= "</div>";

        return $action_buttons;
    })
    ->make(true);
  }

  public function edit($type, $id)
  {
    // dd($type, $id);exit;

    $consignmentSeaPort = ConsignmentSeaPort::findOrFail($id);
    $data['cm_imp_data_entry_id'] = $consignmentSeaPort->cm_imp_data_entry_id;
    $data['page_type'] = $type;
    $getDataEntry = ImportDataEntry::getIdWise($data['cm_imp_data_entry_id']);
    // dd($getDataEntry);
    //for showing the port name on blade screen
    $port_name = DB::table('cm_port')->where('id', $getDataEntry->cm_port_id)->value('port_name');
    $getDataEntry->port_name = $port_name;

    $getAgent = Agent::get();
    if($type == 'seas'){
      return view('commercial.xinnah.import.data_update.edit_of_sea', compact('consignmentSeaPort', 'data', 'getAgent', 'getDataEntry'));
    }elseif($type == 'port'){
      return view('commercial.xinnah.import.data_update.edit_of_port', compact('consignmentSeaPort', 'data', 'getAgent', 'getDataEntry'));
    }
  }
    public function portInfo($id)
    {
        try {
            $data=[];
            $data['import_master'] = DB::table('mbmcomm.import_master')->where('id', $id)->first();
            $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
            ->select('btb.*', 's.sup_name', 's.sup_code','f.file_no','u.hr_unit_short_name','b.short_code as bank_short_name')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->leftJoin('hr_unit as u','f.hr_unit','=','u.hr_unit_id')
            ->leftJoin('bank as b','btb.bank_id','=','b.id')
            ->where('btb.id', $data['import_master']->btb_master_id)
            ->orderByDesc('btb.id')
            ->first();
            $item_cat_id = explode(',',$data['btb_list']->mr_cat_id);
            $data['fab_item'] = false;
            $data['acc_item'] = false;

            foreach($item_cat_id as $cat_id){
                if($cat_id=='1'){
                    $data['fab_item'] =true;
                }else{
                    $data['acc_item'] =true;
                }
            }
            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
            $data['uomList']= DB::table('uom')->get();
            $data['currencyList']= DB::table('currencies')->get();
            $data['import_child_container'] = DB::table('mbmcomm.import_child_container')->select('name AS container_name', 'size AS container_size')->where('import_id',$id)->get()->toArray();





            // $data['vesselList']= Vessel::select('vessel_name', 'id')->get();
            $data['portList']= Port::select('port_name', 'id')->get();
            $data['document_type']=document_type();

            return view('commercial/import/import_data_update/consignment_on_port', compact('data'));
        } catch (\Exception $e) {
            $msg= $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }

  public function actionWiseDelete(Request $request)
  {
    $input = $request->all();
    try {
      $getData = ConsignmentSeaPort::findOrFail($input['id']);
      $getData->delete();
      $msg = 'Successfull consignment sea port deleted data';
      $this->logFileWrite($msg, $input['id']);
      return redirect()->back()->with('success', $msg);
    } catch (\Exception $e) {
      return redirect()->back()->with('error', 'Something wrong, please try again');
    }
  }
}
