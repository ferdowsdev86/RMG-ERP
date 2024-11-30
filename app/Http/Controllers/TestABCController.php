<?php

namespace App\Http\Controllers;

use DateTime;
use Exception;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\Finance\LTLService;
use App\Models\PmsModels\Requisition;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\RequisitionItem;
use App\Models\Production\DailyProduction;
use App\Models\StoreInventory\FabricColor;
use App\Exceptions\UserDisplayableException;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\StoreInventory\InspectionResult;
use App\Models\PmsModels\Accounts\LTLInstallment;
use App\Models\Commercial\Import\StInspectionFabric;
use App\Models\PmsModels\Accounts\LTLMonthlyInterest;
use App\Models\PmsModels\Accounts\LTLMonthlyPrincipal;

class TestABCController extends Controller
{

    private function _test()
    {
        $rolls = DB::table('mbm_store_inventory.st_inventory as inv')
        ->join('mbm_store_inventory.st_inspection_fabric as f', 'inv.item_inspection_id', 'f.id')
        ->join('mr_order_entry as o', 'inv.order_id', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->join('mr_material_color as c', 'inv.clr_id', 'c.clr_id')
        ->join('mbm_store_inventory.gate_in_details as gid', 'f.gi_child_id', 'gid.id')
        ->join('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
        ->join('mbm_store_inventory.st_inspection_fabric_child as ic', 'ic.inspection_fabric_id', 'f.id')
        ->join('mr_article as a', 'gid.art_id', 'a.id')
        ->join('mbm_store_inventory.po_roll as pr', 'f.id', 'pr.st_inspection_fabric_id')
        ->join('mr_purchase_order as po', 'pr.po_id', 'po.po_id')
        ->selectRaw("b.b_shortname,s.stl_no,o.order_code,inv.roll,c.clr_name,a.art_name,po.po_no,
            AVG(ic.avg_length) as length,
            AVG(ic.avg_width) as width,
            AVG(ic.shrinkage_length) as shrinkage_length,
            AVG(ic.shrinkage_width) as shrinkage_width")
        ->whereNotNull('ic.shrinkage_length')
        ->groupBy('inv.item_inspection_id')
        ->orderBy('inv.id', 'asc')
        // ->whereBetween('inv.id',[3504,9504])
        ->take(1000)
        ->get();
        header("Content-Type: application/xls");
        header("Content-Disposition: attachment; filename=fabric-rolls.xls");
        header("Pragma: no-cache");
        header("Expires: 0");
        $table = '<table border="1">
        <thead>
        <tr>
        <th>SL</th>
        <th>Buyer</th>
        <th>Style</th>
        <th>Order</th>
        <th>Article/th>
        <th>PO/th>
        <th>Roll No/th>
        <th>Color/th>
        <th>Length/th>
        <th>Width/th>
        <th>Shrinkage Length/th>
        <th>Shrinkage Widthth>
        </tr>
        </thead>
        <tbody>';
        foreach ($rolls as $key => $value) {
           $table .= "<tr>
           <td>".(++$key)."</td>
           <td>".$value->b_shortname."</td>
           <td>".$value->stl_no."</td>
           <td>".$value->order_code."</td>
           <td>".$value->art_name."</td>
           <td>".$value->po_no."</td>
           <td>".$value->roll."</td>
           <td>".$value->clr_name."</td>
           <td>".$value->length."</td>
           <td>".$value->width."</td>
           <td>".$value->shrinkage_length."</td>
           <td>".$value->shrinkage_width."</td>
           </tr>";
        }
        $table .= ' </tbody>
        </table>';
        echo $table;
        dd($rolls);
    }

    public function index()
    {
        // return $this->_ltlCurrentMonthProvisionJournal();
        // return $this->_migrateInspectionResult();
        // return $this->_newInspectionResultIdToStInspectionFabricTable();

        // return $this->_y();
        // return $this->_shrinkageGroupRefresh();
    }

    public function getUploadAttachmentOnRequisition () {
        if (!auth()->user()->hasRole(['Super Admin', 'Developer'])) {
            throw new UserDisplayableException("Your need super admin permission");
        }
        return view('test-abc.req-file-attach-form',);
    }

    public function postUploadAttachmentOnRequisition(Request $request)
    {
        if($request->hasFile('edit_file')){
            $this->validate($request, [
                'edit_file' => ['max:10000'],
            ]);
        }

        //Begin db transaction.
        DB::beginTransaction();
        try {

            $requisition = Requisition::findOrFail($request->requisition_id);

            if (!auth()->user()->hasRole(['Super Admin', 'Developer'])) {
                throw new UserDisplayableException("Your need super admin permission");
            }

            $total_amount = 0;
            // if($request->type == 0)
            // {
            //     $requisition->total_amount = $request->total_amount;
            // }elseif ($request->type == 1) {
            //     $requisition->total_amount = $request->stotal_amount;
            // }elseif ($request->type == 2) {
            //     $requisition->total_amount = $request->ctotal_amount;
            // }
            if ($requisition->status==1) {
                // $requisition->remarks = $request->remarks;
                if($request->hasFile('edit_file')){
                    if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment))){
                        unlink(public_path($requisition->attachment));
                    }
                    $requisition->attachment = $this->fileUpload($request->file('edit_file'), 'upload/requisition-attachments');
                }
                $requisition->save();
            }else{
                // RequisitionItem::where('requisition_id',$requisition->id)->delete();

                // $requisition->requisition_date = date('Y-m-d h:i:s', strtotime($request->requisition_date));

                // $requisition->remarks = $request->remarks;
                if($request->hasFile('edit_file')){
                    if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment))){
                        unlink(public_path($requisition->attachment));
                    }

                    $requisition->attachment = $this->fileUpload($request->file('edit_file'), 'upload/requisition-attachments');
                }

                $requisition->save();
                // if(!in_array($request->type,[1,2]))
                // {
                //     foreach ($request->product_id as $key => $product_id){
                //         $requisitionItemInput[]=[
                //             'requisition_id' => $requisition->id,
                //             'product_id' => $request->product_id[$key],
                //             'qty' => $request->qty[$key],
                //             'requisition_qty' => (request()->has('editor') && request()->get('editor') == "boss" ? $request->old_qty[$key] : $request->qty[$key]),
                //             'created_at' => date('Y-m-d h:i:s'),
                //         ];
                //     }
                // }else{
                //     if(in_array($request->type,[1,2]))
                //     {
                //         $service_product = accountDefaultSettings();
                //         foreach($request->form_data as $key => $value){
                //             $requisitionItemInput[] = [
                //                 'requisition_id'  => $requisition->id,
                //                 'product_id'      => $service_product['service_product_id'],
                //                 'qty'             => 1,
                //                 'requisition_qty' => 1,
                //                 'particulars'     => $request->type == 1 ? $value['sparticulars'] : $value['particulars'],
                //                 'import_bill_tc_id' => isset($value['import_bill_tc_id']) ? $value['import_bill_tc_id'] : '',
                //                 'amount'          => $request->type == 1 ? $value['samount'] : $value['amount'],
                //                 'updated_at'      => date('Y-m-d h:i:s'),
                //                 'updated_by'      => ($request->approval_qty=='true') ? $request->author_id : Auth::user()->id,
                //             ];
                //         }
                //     }elseif (in_array($request->type,[3])) {
                //         foreach($request->form_data as $key => $value){
                //             $requisitionItemInput[] = [
                //                 'requisition_id'  => $requisition->id,
                //                 'product_id'      => $value['material_id'],
                //                 'price'           => $value['mprice'],
                //                 'qty'             => $value['mqty'],
                //                 'requisition_qty' => $value['mqty'],
                //                 'uom'             => $value['muom'],
                //                 'amount'          => $value['mamount'],
                //                 'updated_at'      => date('Y-m-d h:i:s'),
                //                 'updated_by'      => ($request->approval_qty=='true') ? $request->author_id : Auth::user()->id,
                //             ];
                //         }
                //     }
                // }

                // RequisitionItem::insert($requisitionItemInput);
            }

            DB::commit();

            return response()->json(['message' => 'Upload Successful!'], 200);

            // if (request()->has('redirect') && request()->get('redirect') == 'list-view'){
            //     return $this->redirectBackWithSuccess('Requisition has been successfully Updated','pms.requisition.list.view.index');
            // }else{
            //     return $this->redirectBackWithSuccess('Requisition has been successfully Updated','pms.requisition.requisition.index');
            // }

        }
        catch (\Throwable $th){
            DB::rollback();
            return response()->json(['message' => $th->getMessage()], 400);
        }
    }

    private function _shrinkageGroupRefresh()
    {
        $shrinkageGroup = DB::table("mbm_store_inventory.st_shrinkage_group")
        ->select('unit_id', 'buyer_id', 'group', 'min_length_percentage', 'adjust_length_percentage', 'max_length_percentage', 'min_width_percentage', 'adjust_width_percentage', 'max_width_percentage')
        ->get()->groupBy(['unit_id', 'buyer_id']);
        dd($shrinkageGroup);

        $rolls = DB::table("mbm_store_inventory.fabric_color_rolls AS f")
            ->select('g.id as gi_id', 'f.unit_id', 'g.shrinkage_sheet', 'f.roll_no', 'g.mr_buyer_b_id as buyer_id', 'f.avg_shrinkage_length', 'f.avg_shrinkage_width')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'g.id', 'f.gi_id')->get()->groupBy(['unit_id', 'buyer_id']);

        dd($rolls);

        $rolls->map(function ($unitRolls) use ($shrinkageGroup) {
            $unitRolls->map(function ($roll) use ($shrinkageGroup) {
                dd($shrinkageGroup[$roll->unit_id]);
            });
        });
    }
    
    private function _x () {
        DB::beginTransaction();
        try {
            $rolls = collect(DB::select("SELECT
                        f.id,
                        g.id as gi_id,
                        COALESCE(f.art_id, 0) as art_id,
                        -- Handles NULL art_id
                        f.clr_group_id as pm_clr_id,
                        f.clr_group_name as pm_clr_name,
                        c.clr_addt_name as pm_clr_addt_name,
                        f.clr_group_code as pm_clr_code,
                        f.inv_yds,
                        f.inv_mtr,
                        CONCAT_WS('_',g.id,f.clr_group_id,'0') as gca
                    FROM
                        mbm_store_inventory.st_inspection_fabric f
                    LEFT JOIN mbm_store_inventory.st_inspection_master m ON
                        m.id = f.inspection_id
                    LEFT JOIN mbm_store_inventory.gate_in g ON
                        g.id = m.gi_id
                    LEFT JOIN cuttingedgedb.mr_material_color c ON
                        c.clr_id = f.clr_group_id
                    WHERE
                        g.challan_no IN ('40591')"))->groupBy('gca');

                    $userID = 399;
                    $counter = 0;
                            
                        foreach(collect($rolls)->values()->all() as $key => $value) {
                            // dd($value);
                            $total_yds = collect($value)->sum('inv_yds');
                            $cdata =  $value->first();
                            $clr = collect($value->first())->except(['id','gca','inv_yds','inv_mtr','pm_clr_code'])->merge([
                                'pm_clr_code' => $key,
                                // 'aw_clr_id' => $cdata->pm_clr_id,
                                // 'aw_clr_name' => $cdata->pm_clr_name,
                                // 'aw_clr_addt_name' => $cdata->pm_clr_addt_name,
                                // 'aw_clr_code' => $key,
                                'total_roll' => count($value),
                                'total_inv_yds' => $total_yds,
                                'total_inv_mtr' => number_format($total_yds * 0.9144,2,'.',''),
                                'created_by' => $userID
                            ])->all();
                            // dd($clr);
                            $clr_data = FabricColor::updateOrCreate(['gi_id' => $cdata->gi_id,'pm_clr_id' => $cdata->pm_clr_id,'art_id'=>$cdata->art_id],$clr);
                            $updated = DB::table('mbm_store_inventory.st_inspection_fabric')->whereIn('id',collect($value)->pluck('id')->all())->update(['fc_id' => $clr_data->id]);
                            // dd($updated);
                            if($clr_data && $updated)
                            {
                                $counter++;
                            }

                        }

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            dd($exception->getMessage());
        }
                        dd($counter);
    }

    private function _y () {  // stuffing inspection result
        DB::beginTransaction();
        try {
            $rolls = collect(DB::select("SELECT
	f.id,
	g.id as gi_id,
	COALESCE(f.art_id, 0) as art_id,
	f.clr_group_id as clr_id,
	f.receiver_unit_id as unit_id,
	CONCAT_WS('_',f.receiver_unit_id, g.id,f.clr_group_id,COALESCE(f.art_id, 0)) as gca
FROM
	mbm_store_inventory.st_inspection_fabric as f	
LEFT JOIN mbm_store_inventory.st_inspection_master m ON
	m.id = f.inspection_id
LEFT JOIN mbm_store_inventory.gate_in as g ON
	g.id = m.gi_id 
WHERE
	g.challan_no IN ('40591')"))->groupBy('gca');
                                        $userID = 399;
                                        $counter = 0;

                                        // dd($rolls);
                            
                        foreach(collect($rolls)->values()->all() as $key => $value) {
                            // dd($value);
                            $cdata =  $value->first();
                            $clr = collect($value->first())->except(['id','gca'])->merge([
                                // 'pm_clr_code' => $key,
                                // 'aw_clr_id' => $cdata->pm_clr_id,
                                // 'aw_clr_name' => $cdata->pm_clr_name,
                                // 'aw_clr_addt_name' => $cdata->pm_clr_addt_name,
                                // 'aw_clr_code' => $key,
                                // 'total_roll' => count($value),
                                // 'total_inv_yds' => $total_yds,
                                // 'total_inv_mtr' => number_format($total_yds * 0.9144,2,'.',''),
                                'created_by' => $userID
                            ])->all();
                            $clr_data = InspectionResult::updateOrCreate(['unit_id'=> $cdata->unit_id,'gi_id' => $cdata->gi_id,'clr_id' => $cdata->clr_id,'art_id'=>$cdata->art_id],$clr);
                            // dump($clr_data);
                            $updated = DB::table('mbm_store_inventory.st_inspection_fabric')->whereIn('id',collect($value)->pluck('id')->all())->update(['inspection_result_id' => $clr_data->id]);
                            if($clr_data && $updated)
                            {
                                $counter++;
                            }

                        }

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            dd($exception->getMessage());
        }
                        dd($counter);
    }

    /**
     * http://localhost:8000/alpha-check
     * 
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    private function _stuffingUnitNGiIdOnStInspection() {
        DB::beginTransaction();
        try {
            $gateIn = DB::table("mbm_store_inventory.gate_in")->select('id as gi_id', 'receiver_unit_id')->limit(request()->limit)->offset(request()->offset)->get()->keyBy('gi_id');

            $gateInIds = $gateIn->pluck('id')->unique()->toArray();

            $inspectionMaster = DB::table("mbm_store_inventory.st_inspection_master")->select('id as inspection_id', 'gi_id')->whereIn('gi_id', $gateInIds)->get()->keyBy('gi_id');

            $inspMasterIds = $inspectionMaster->pluck('inspection_id')->unique()->toArray();

            $rolls = DB::table('st_inspection_fabric')->select('inspection_id','roll_no')->whereIn('inspection_id', $inspMasterIds)->get()->keyBy('inspection_id');

            $count = $rolls->count();
            $serial = 1;
            $rolls->map(function ($roll) use ($inspectionMaster, $gateIn, &$serial, $count) {
                DB::table('st_inspection_fabric')->where('roll_no', $roll)->update([
                    'receiver_unit_id' => $gateIn[$inspectionMaster[$roll->inspection_id]->gi_id]->receiver_unit_id,
                    'gi_id' => $gateIn[$inspectionMaster[$roll->inspection_id]->gi_id]->gi_id
                ]);

                print("$serial of $count operation successful!\n\r");
            });

            DB::commit();

            return response(['message' => "$serial of $count successful!"]);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage()]);
        }
    }

    private function _newInspectionResultIdToStInspectionFabricTable()
    {
        DB::beginTransaction();
        DB::enableQueryLog();
        try {
            $res = DB::table("mbm_store_inventory.inspection_results")->whereIn('id', [5441, 5442, 5443, 5444, 5445, 5446, 5447, 5448, 5449, 5450, 5451, 5452, 5453, 5454, 5455, 5456, 5457, 5458, 5459, 5460, 5461, 5462, 5463, 5464, 5465, 5466, 5467, 5468, 5469, 5470, 5471])->get()->keyBy('id');

            // dd($res);
            $res->map(function($r) {
                DB::enableQueryLog();
                dump($r->art_id, $r->clr_id, $r->unit_id);
                $x = DB::table('mbm_store_inventory.st_inspection_fabric')
                                    ->where('gi_id', $r->gi_id)
                                    // ->where('art_id', $r->art_id == 0 ? null : $r->art_id)
                                    ->where('art_id', null)
                                    ->where('clr_group_id', $r->clr_id)
                                    ->where('receiver_unit_id', $r->unit_id)
                                    // ->get();
                                    ->update([
                                        'inspection_result_id' => $r->id
                                    ]);
                                    // dump(DB::getQueryLog());
                                    // dump($x->toArray());
                print($x . '<br />');
                // dd($rolls);
                // dd(DB::getQueryLog());
            });

            DB::commit();

            dd('--DONE--');
        } catch (Exception $exception) {
            DB::rollBack();

            dd($exception->getMessage());
        }
    }

    private function _migrateFabricRolls()
    {
        DB::beginTransaction();
        try {
            $rolls = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                        ->select("f.*", "r.is_passed")
                        ->leftJoin('mbm_store_inventory.st_inspection_results as r', 'r.st_inspection_id', 'f.inspection_id')
                        ->get()->toArray();

            $colors = material_color_by_id();

            $dataForFabricColorRolls = [];
            $dataForFabricFourPointDefect = [];
            foreach($rolls as $roll) {
                $dataForFabricColorRolls[] = [
                    'id'                    => $roll->id,
                    'unit_id'               => $roll->receiver_unit_id,
                    'gi_id'                 => $roll->gi_id,
                    'fc_id'                 => $roll->fc_id,
                    'inspection_result_id'  => $roll->inspection_result_id,
                    'art_id'                => $roll->art_id,
                    'stl_id'                => $roll->stl_id,
                    'order_id'              => $roll->order_id,
                    'po_id'                 => $roll->po_id,
                    'roll_no'               => $roll->roll_no,
                    'sup_roll_no'           => $roll->sup_roll_no,
                    'cutable_width'         => $roll->cutable_witdh,
                    'inv_width'             => $roll->inv_width,
                    'act_width'             => $roll->act_width,
                    'inv_yds'               => $roll->inv_yds,
                    'act_yds'               => $roll->act_yds,
                    'inv_mtr'               => $roll->inv_mtr,
                    'lot_no'                => $roll->lot_no,
                    'shrinkage_group'       => $roll->shrinkage_group,
                    'shade'                 => $roll->shade,
                    'total_point'           => $roll->total_point,
                    'avg_point'             => $roll->avg_point,
                    'fabric_length'         => $roll->fabric_length,
                    'fp_status'             => $roll->inspection_status,
                    'fp_comment'            => $roll->comment,
                    'fp_by'                 => $roll->inspected_by,
                    'fp_date'               => $roll->inspection_date,
                    'total_first_pt'        => $roll->total_first_pt,
                    'total_second_pt'       => $roll->total_second_pt,
                    'total_third_pt'        => $roll->total_third_pt,
                    'avg_point_per_100sq'   => $roll->avg_point_per_100sq,
                    'inv_point'             => $roll->inv_point,
                    'inv_weight'            => $roll->inv_weight,
                    'inv_net_weight'        => $roll->inv_net_weight,
                    'fab_weight'            => $roll->fab_weight,
                    'fabric_width_first'   => $roll->fabric_width_first,
                    'fabric_width_middle'  => $roll->fabric_width_middle,
                    'fabric_width_last'    => $roll->fabric_width_last,
                    'declaration_weight'    => $roll->declaration_weight,
                    'physical_weight'       => $roll->physical_weight,
                    'weight'                => $roll->weight,
                    'weight_remarks'        => $roll->weight_remarks,
                    'weight_record_date'    => $roll->weight_record_date,
                    'roll_no_year_month'    => $roll->roll_no_year_month,
                    'roll_no_unique'        => $roll->roll_no_unique,
                    'avg_shrinkage_length'  => $roll->avg_shrinkage_length,
                    'avg_shrinkage_width'   => $roll->avg_shrinkage_width,
                    'binable'               => $roll->binable,
                    'remarks'               => $roll->remarks,
                    'wash_shrinkage_status' => !is_null($roll->avg_shrinkage_length)??false,
                    'gi_details_id'         => $roll->gi_child_id,
                    'fp_result'             => $roll->result,
                    'aw_clr_id'             => $roll->after_clr_group_id,
                    'aw_clr_name'           => $roll->after_clr_group_name,
                    'aw_clr_addt_name'      => isset($colors[$roll->after_clr_group_id]) ? $colors[$roll->after_clr_group_id]->clr_addt_name : null,
                    'aw_clr_code'           => $roll->after_clr_group_code ?? '',
                    'group_name'            => null
                ];

            }


            foreach (array_chunk($dataForFabricColorRolls, 5000) as $chunk) {
                DB::table("mbm_store_inventory.fabric_color_rolls")->insert($chunk);
                print('first chunk done <br />');
            }

            DB::commit();

            dd('--');
        } catch (Exception $exception) {
            DB::rollBack();

            dd($exception->getMessage());
        }
    }

    private function _migrateInspectionResult() {
        DB::beginTransaction();
        // dd('dad');
        try {
            // transfer existing 
            $data = DB::table("mbm_store_inventory.st_inspection_fabric AS f")
            ->select("f.st_inspection_result_id", "f.receiver_unit_id as unit_id", "f.gi_id", "fc.pm_clr_id", "fc.art_id", "m.is_passed as fp_passed", "m.notes", "m.binable",
            DB::raw("CONCAT_WS('_', f.receiver_unit_id, f.gi_id, fc.pm_clr_id, fc.art_id) AS grp"))
            ->leftJoin('mbm_store_inventory.fabric_colors AS fc', 'f.fc_id', 'fc.id')
            ->leftJoin('mbm_store_inventory.st_inspection_results AS m', 'f.inspection_id', 'm.id')
            // ->where('f.fc_id', '!=', NULL)
            ->whereIn('f.fc_id', [5300, 5296, 5305, 5306, 5307, 5295, 5293, 5294, 5297, 5298, 5299, 5308, 5304, 5303, 5312, 5311, 5310, 5309, 5314, 5315, 5316, 5323, 5321, 5322, 5326, 5324, 5325, 5320, 5317, 5319, 5318])
            // ->whereIn('f.fc_id', [5300])
            // ->orderBy('f.gi_id', 'ASC')
            ->get()->groupBy('grp')->map(function ($x) {
                $arr = [
                    'gi_id' => $x->first()->gi_id,
                    'unit_id' => $x->first()->unit_id,
                    'art_id' => $x->first()->art_id,
                    'clr_id' => $x->first()->pm_clr_id,
                    'fp_passed' => $x->first()->fp_passed,
                    'weight_passed' => null,
                    'subsidiary_passed' => null,
                    'binable' => $x->first()->binable??0,
                    'created_by' => 399,
                    'updated_by' => null,
                    'created_at' => Carbon::now(),
                    'updated_at' => null,
                    'fp_passed_by' => $x->first()->fp_passed ? 399 : null,
                    'fp_passed_date' => $x->first()->fp_passed ? Carbon::now() : null 
                ];
                // dump($arr);
                
                $c = InspectionResult::create($arr);

                dump($arr);
                print_r($c->toArray()['id']);
                print('Inserted \n\r ');
            });

            // dd($data);

            DB::commit();

            dd('done');
        } catch (Exception $ex) {
            DB::rollBack();

            dd($ex->getMessage());
        }
        

        // stuff new that are missing

    }

    private function _ltlCurrentMonthProvisionJournal()
    {
        DB::beginTransaction();
        try {
            $financeService = new FinanceService;
            $today = Carbon::now()->format('Y-m-d');
            $today = '2025-12-31';
            $todays = ['2022-02-28', '2022-03-31', '2022-04-30', '2022-05-09', '2022-05-31', '2022-06-30', '2022-07-31', 
                        '2022-08-07', '2022-08-31', '2022-09-30', '2022-10-31', '2022-11-05', '2022-11-30', '2022-12-31', 
                        '2023-01-31', '2023-02-03', '2023-02-28', '2023-03-31', '2023-04-30', '2023-05-04', '2023-05-31', 
                        '2023-06-30', '2023-07-31', '2023-08-02', '2023-08-31', '2023-09-30', '2023-10-31', '2023-11-30', 
                        '2023-12-31', '2024-01-29', '2024-01-31', '2024-02-29', '2024-03-31', '2024-04-28', '2024-04-30', 
                        '2024-05-31'];

            foreach($todays as $today) {
                $intetestInstallments = LTLMonthlyInterest::where('porvision_date', $today)
                                                        ->where('amount', '>', 0)
                                                        ->where('journal_master_id', NULL)
                                                        ->with('loan')->get();

                $intetestInstallments->map(function($intetestInstallment) use ($financeService) {
                    // dump($intetestInstallment->toArray());
                    $bank = BankAccount::with('chartOfAccount')->findOrFail($intetestInstallment->loan->bank_id);
                    $bank_loan_account =  DB::table('bank_coa as b')
                                            ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                            ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                            ->select('b.*','coa.name','coa.code')
                                            ->first();

                    if (is_null($bank_loan_account)) {
                        throw new UserDisplayableException("Bank COA not set up yet.");
                    }
                    
                    foreach (['ltl_acc_id', 'ltl_interest_acc_id', 'ltl_interest_payable_acc_id'] as $o => $key) {
                        if (is_null(collect($bank_loan_account)->toArray()[$key]) || collect($bank_loan_account)->toArray()[$key] == '') {
                            throw new UserDisplayableException("Long term loan ledger account is not set up yet.");
                        }
                    }

                    $rate = getExchangeRates($intetestInstallment->loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                    $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                    $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

                    $principal = number_format((int)$intetestInstallment->loan->principal * $exchangeRate,2,'.','');

                    $cost_center = $financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

                    $json_data = (object)[
                        'source_point' => 'LONG TERM LOAN',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'LOAN CODE','value'=> $intetestInstallment->loan->code],
                            ['key'=> 'BANK','value'=> $bank->bank_name],
                            ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                            ['key'=> 'INTEREST RATE','value'=> $intetestInstallment->loan->interest_rate],
                            ['key'=> 'PROVISION TYPE','value'=> 'MONTHLY'],
                            ['key'=> 'PROVISION NO','value'=> $intetestInstallment->provision_no],
                            ['key'=> 'PROVISION DATE','value'=> $intetestInstallment->porvision_date],
                            ['key'=> 'NUMBER OF DAYS','value'=> $intetestInstallment->number_of_days],
                            ['key'=> 'PROVISION TYPE','value'=> 'INTEREST PROVISION'],
                            ['key'=> 'PROVISION AMOUNT','value'=> $intetestInstallment->amount],
                            ['key'=> 'TOTAL QUARTER','value'=> $intetestInstallment->loan->total_quarter],
                            ['key'=> 'ONLY INTEREST QUARTER','value'=> $intetestInstallment->loan->grace_period_quarter],
                            ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $intetestInstallment->loan->interest_amount],
                            ['key'=> 'GRACE PERIOD','value'=> $intetestInstallment->loan->grace_period],
                            ['key'=> 'LOAN PERIOD','value'=> $intetestInstallment->loan->loan_period],
                            ['key'=> 'DRAW DATE','value'=> $intetestInstallment->loan->start_date],
                            ['key'=> 'MATURITY DATE','value'=> $intetestInstallment->loan->end_date],
                            ['key'=> 'CURRENCY','value'=> $intetestInstallment->loan->currency],
                        ],
                        'subject_id' => $intetestInstallment->id,
                        'subject_type' => 'ltl monthly interest provision'
                    ];

                    $loanCode = $intetestInstallment->loan->code;

                    $item_data = [];
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $bank_loan_account->ltl_interest_acc_id,
                        'debit' => $intetestInstallment->amount,
                        'credit' => 0,
                        'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                        'type' => 'ltl installment',
                        'source' => $intetestInstallment->id,
                    ]);
                    
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
                        'debit' => 0,
                        'credit' => $intetestInstallment->amount,
                        'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                        'type' => 'ltl installemtn',
                        'source' => $intetestInstallment->id
                    ]);

                    $x = $financeService->saveLedgerEntries(5, 
                                                                date('Y-m-d H:i:s',strtotime($intetestInstallment->loan->start_date)), 
                                                                1, 
                                                                '', 
                                                                "LTL :: Code-$loanCode Monthly Interest Provision | Provision No. $intetestInstallment->provision_no", 
                                                                $item_data,
                                                                $exchangeRateId, 
                                                                0, 
                                                                0, 
                                                                0, 
                                                                $cost_center ? $cost_center->id : null, 
                                                                $json_data);

                    $intetestInstallment->journal_master_id = $x['entry']->id;

                    $intetestInstallment->save();

                    Log::debug(print_r($x, true));

                    return $x;
                });

                $principalInstallments = LTLMonthlyPrincipal::where('porvision_date', $today)
                                                            ->where('amount', '>', 0)
                                                            ->where('journal_master_id', NULL)
                                                            ->with('loan')->get();

                $principalInstallments->map(function($principalInstallment) use ($financeService) {
                    $bank = BankAccount::with('chartOfAccount')->findOrFail($principalInstallment->loan->bank_id);
                    $bank_loan_account =  DB::table('bank_coa as b')
                                            ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                            ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                            ->select('b.*','coa.name','coa.code')
                                            ->first();

                    if (is_null($bank_loan_account)) {
                        throw new UserDisplayableException("Bank COA not set up yet.");
                    }
                    
                    foreach (['ltl_acc_id', 'ltl_interest_acc_id', 'ltl_interest_payable_acc_id'] as $o => $key) {
                        if (is_null(collect($bank_loan_account)->toArray()[$key]) || collect($bank_loan_account)->toArray()[$key] == '') {
                            throw new UserDisplayableException("Long term loan ledger account is not set up yet.");
                        }
                    }

                    $rate = getExchangeRates($principalInstallment->loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                    $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                    $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

                    $principal = number_format((int)$principalInstallment->loan->principal * $exchangeRate,2,'.','');

                    $cost_center = $financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

                    $json_data = (object)[
                        'source_point' => 'LONG TERM LOAN',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'LOAN CODE','value'=> $principalInstallment->loan->code],
                            ['key'=> 'BANK','value'=> $bank->bank_name],
                            ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                            ['key'=> 'INTEREST RATE','value'=> $principalInstallment->loan->interest_rate],
                            ['key'=> 'PROVISION TYPE','value'=> 'MONTHLY'],
                            ['key'=> 'PROVISION NO','value'=> $principalInstallment->provision_no],
                            ['key'=> 'PROVISION DATE','value'=> $principalInstallment->porvision_date],
                            ['key'=> 'NUMBER OF DAYS','value'=> $principalInstallment->number_of_days],
                            ['key'=> 'PROVISION TYPE','value'=> 'PRINCIPAL PROVISION'],
                            ['key'=> 'PROVISION AMOUNT','value'=> $principalInstallment->amount],
                            ['key'=> 'TOTAL QUARTER','value'=> $principalInstallment->loan->total_quarter],
                            ['key'=> 'ONLY INTEREST QUARTER','value'=> $principalInstallment->loan->grace_period_quarter],
                            ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $principalInstallment->loan->interest_amount],
                            ['key'=> 'GRACE PERIOD','value'=> $principalInstallment->loan->grace_period],
                            ['key'=> 'LOAN PERIOD','value'=> $principalInstallment->loan->loan_period],
                            ['key'=> 'DRAW DATE','value'=> $principalInstallment->loan->start_date],
                            ['key'=> 'MATURITY DATE','value'=> $principalInstallment->loan->end_date],
                            ['key'=> 'CURRENCY','value'=> $principalInstallment->loan->currency],
                        ],
                        'subject_id' => $principalInstallment->id,
                        'subject_type' => 'ltl monthly interest provision'
                    ];

                    $loanCode = $principalInstallment->loan->code;

                    $item_data = [];
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
                        'debit' => $principalInstallment->amount,
                        'credit' => 0,
                        'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                        'type' => 'ltl installment',
                        'source' => $principalInstallment->id,
                    ]);
                    
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
                        'debit' => 0,
                        'credit' => $principalInstallment->amount,
                        'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                        'type' => 'ltl installemtn',
                        'source' => $principalInstallment->id
                    ]);

                    $x = $financeService->saveLedgerEntries(5, 
                                                                date('Y-m-d H:i:s',strtotime($principalInstallment->loan->start_date)), 
                                                                1, 
                                                                '', 
                                                                "LTL :: Code-$loanCode Monthly Principal Provision | Provision No. $principalInstallment->provision_no", 
                                                                $item_data,
                                                                $exchangeRateId, 
                                                                0, 
                                                                0, 
                                                                0, 
                                                                $cost_center ? $cost_center->id : null, 
                                                                $json_data);

                    $principalInstallment->journal_master_id = $x['entry']->id;

                    $principalInstallment->save();

                    Log::debug(print_r($x, true));

                    return $x;
                });
            }
            

            DB::commit();

            return response()->json(['message' => 'Provision created please check the log'], 200);
        } catch (Exception $exception) {
            DB::rollback();

            return response()->json(['message' => $exception->getMessage()], 400);
        }
        
    }
    
    public function ltlMonthlySchedule()
    {
        $quarterlyInstallments = DB::table("pms.ltl_installments")->where('ltl_id', 20)->get();

        $insterestProvisions = [];
        $principalProvisions = [];
        
        $ltl = DB::table("pms.ltl")->select('id', 'start_date', 'end_date')->where('id', 20)->get()->first();
        
        $startDate = $ltl->start_date;
        $startDate = date('Y-m-d', strtotime($ltl->start_date.' +1 day'));
        $ltlId = $ltl->id;
        
        $provisionNo = 1;
        $quarterlyInstallments->map(function($installment) use (&$insterestProvisions, &$principalProvisions, &$startDate, &$provisionNo, $ltlId) {
            $_startDate = $startDate;
            
            $dates = [];
            $totalDaysInQuarter = 0;
            do {
                $monthEnd = Carbon::parse($_startDate)->endOfMonth()->gte(Carbon::parse($installment->installment_date)) 
                                ? Carbon::parse($installment->installment_date) 
                                : Carbon::parse($_startDate)->endOfMonth();

                $date1 = new DateTime(date('Y-m-d',strtotime($_startDate)));
                $date2 = new DateTime(date('Y-m-d',strtotime($monthEnd.' +1 day')));
                $days  = $date2->diff($date1)->format('%a');
                $totalDaysInQuarter += $days;
                // dump([
                //     'start_date' => $_startDate,
                //     'end_date' => $monthEnd->format('Y-m-d'),
                //     'days' => $days
                // ]);

                $perDayInterest = (float)$installment->interest / 90;
                $perDayPrincipal = (float)$installment->principal / 90;

                $insterestProvisions[] = [
                    'ltl_id' => $ltlId,
                    'provision_no' => $provisionNo,
                    'ltl_installment_id' => $installment->id,
                    'porvision_date' => $monthEnd->format('Y-m-d'),
                    'number_of_days' => $days,
                    'amount' => $days * $perDayInterest,
                    'journal_master_id' => NULL
                ];

                $principalProvisions[] = [
                    'ltl_id' => $ltlId,
                    'provision_no' => $provisionNo,
                    'ltl_installment_id' => $installment->id,
                    'porvision_date' => $monthEnd->format('Y-m-d'),
                    'number_of_days' => $days,
                    'amount' => $days * $perDayPrincipal,
                    'journal_master_id' => NULL
                ];

                $dates[] = $monthEnd->format('Y-m-d');
                $_startDate = $monthEnd->addDay()->format('Y-m-d');
                $provisionNo++;
            } while (Carbon::parse($_startDate)->lte(Carbon::parse($installment->installment_date)));
            
            $startDate = Carbon::parse($installment->installment_date)->addDay()->format('Y-m-d');
        });

        DB::table('pms.ltl_interest_provisions')->insert($insterestProvisions);
        DB::table('pms.ltl_principal_provisions')->insert($principalProvisions);

        // dd($insterestProvisions, $principalProvisions);
    }

    // public function index()
    // {
    //     $this->_test();
    //     dd('--');
    //     $dps = DB::table('daily_productions as dp')
    //         ->select('dp.id', 's.stl_no', 'o.order_code', 'p.po_no', 'c.clr_name')
    //         ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
    //         ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
    //         ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
    //         ->leftJoin('mr_material_color as c', 'c.clr_id', 'dp.clr_id')
    //         ->where('prod_unit_id', 2)
    //         ->where('prod_date', '2024-05-21')
    //         ->get()->toSQL();

    //     dd($dps);
    //     $dps->map(function($dp) {
    //         // dd($dp->clr_name);
    //         $x = DailyProduction::find($dp->id);
    //         $x->stl_no = $dp->stl_no;
    //         $x->order_code = $dp->order_code;
    //         $x->po_no = $dp->po_no;
    //         $x->clr_name = $dp->clr_name;
    //         $x->save();
    //         // DB::table('daily_productions')->where('id', $dp->id)->update([
    //         //     'stl_no' => $dp->stl_no,
    //         //     'order_code' => $dp->order_code,
    //         //     'po_no' => $dp->po_no,
    //         //     'clr_name' => $dp->clr_name
    //         // ]);
    //     });
    //     // dd($dps);
    // }

    // public function index()
    // {
    //     $results = DB::table('mbm_store_inventory.st_inspection_results')
    //                     ->where('st_inspection_id', '<>', 0)
    //                     ->limit(50)
    //                     ->get();

    //     $results->map(function($result) {
    //         $clrId = $result->clr_id;
    //         $inspectionId = $result->st_inspection_id;

    //         $arts1 = DB::table("mbm_store_inventory.st_inspection_fabric as f")
    //             ->select('gd.art_id', 'gd.clr_id')
    //             ->distinct()
    //             ->leftJoin("mbm_store_inventory.gate_in_details as gd", "gd.id", "f.gi_child_id")
    //             ->where('f.inspection_id', $inspectionId)
    //             ->where('f.reference_clr_id', $clrId)
    //             ->get();

    //         if ($arts1->count() > 0) {
    //             dump("finding color: " . $clrId . " inspection: " . $inspectionId);
    //         }
    //         if ($arts1->count() == 0) {
    //             dump("missing color: " . $clrId . " inspection: " . $inspectionId);
    //         }
    //         dump('By ART 1');

    //         dump($arts1);

    //         dump("--------------");
    //         dump('By ART 2');

    //         $arts = DB::table("mbm_store_inventory.st_inspection_master as m")
    //                     ->select('d.art_id', 'd.clr_id')
    //                     // ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'm.gi_id')
    //                     ->leftJoin('mbm_store_inventory.gate_in_details as d', 'd.gate_in_id', 'm.gi_id')
    //                     ->where('d.clr_id', $clrId)
    //                     ->where("m.id", $inspectionId)->get();

    //         if ($arts->count() > 0) {
    //             dump("finding color: " . $clrId . " inspection: " . $inspectionId);
    //         }
    //         if ($arts->count() == 0) {
    //             dump("missing color: " . $clrId . " inspection: " . $inspectionId);
    //         }
    //         dump($arts);
    //     });

    //     dd($results);

        
    // }
}