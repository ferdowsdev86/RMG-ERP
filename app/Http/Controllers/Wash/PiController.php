<?php

namespace App\Http\Controllers\Wash;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Models\Wash\Booking;
use App\Models\Wash\BookingDetails;
use App\Models\Wash\BookingMaster;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\CmPiDetail;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\MrCommonApproval;
use App\Notifications\Merch\PITTPaymentApprovalNotification;
use Illuminate\Support\Facades\Cache;
use DB, Auth, File;
class PiController extends Controller{

    public function index(){
    	return view('wash.pi.index');
    }

    public function getData(Request $req){
        $qry = DB::table('cm_pi_master as pm')
        ->join('wash.booking_masters as bm', 'bm.cm_pi_master_id', 'pm.id')
        ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'pm.unit_id')
        ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'pm.mr_buyer_b_id')
        ->leftJoin('mr_supplier as supplier', 'supplier.sup_id', 'pm.mr_supplier_sup_id')
        ->leftJoin('users as u', 'u.id', 'pm.created_by')
        ->leftJoin('users as aud', 'aud.id', 'pm.audited_by')        
        ->leftJoin('mbmcomm.import_child as ic', 'ic.cm_pi_master_id', 'pm.id')
        ->select(
            'pm.id',
            'pm.status',
            'pm.pi_no',
            'pm.total_pi_qty as pi_qty',
            'pm.total_pi_value as pi_value',
            'pm.pi_category',
            'pm.pi_date',
            'pm.btb_status',
            'pm.pi_type',
            'pm.freight_charge',
            'pm.remarks',
            'bm.booking_no',
            'u.name as created_by',
            'aud.name as audited_by',
            'ic.cm_pi_master_id as cons',
            'unit.hr_unit_short_name as unit',
            'buyer.b_name as buyer',
            'supplier.sup_name as supplier',
        )
        ->whereIn('pm.pi_type', [4, 6])
        ->when($req->from && $req->to, function($q) use($req){
            $q->whereBetween('pm.pi_date', [$req->from, $req->to]);
        })
        ->when($req->unit_id, function($q) use($req){
            $q->where('pm.unit_id', $req->unit_id);
        })
        ->when($req->buyer_id, function($q) use($req){
            $q->where('pm.buyer_id', $req->buyer_id);
        })
        ->when($req->supplier_id, function($q) use($req){
            $q->where('pm.mr_supplier_sup_id', $req->supplier_id);
        });

        if ($req->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($req->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $req->per_page;
        }
        
        $query = $qry->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function create($id = null){
        $data['dinfo'] = [
            'title' => 'PI Create',
            'summary' => 'Booking Summary',
            'details' => 'Booking Details',
            'status' => 0
        ];
        $data['info'] = '';
        $data['qry'] = $id ? BookingMaster::with(['bookings.item.mr_material_sub_category', 'bookings.item.size_attr','bookings.item.color_attr','bookings.uom', 'booking_details.order.style', 'booking_details.item.mr_material_sub_category', 'booking_details.item.size_attr', 'booking_details.item.color_attr'])->find($id) : null;
        // return $data['qry'];
        $collection = collect($data['qry']['booking_details']);
        // Group by stone_type_id and sum the order_qty (as integer)
        $data['order_qty'] = $collection->groupBy('stone_type_id')->mapWithKeys(function ($group, $key) {
            return [
                $key => [
                    'stone_type_id'   => $key,
                    'total_order_qty' => $group->sum(function ($item) {
                        return (int) $item['order_qty'];
                    }),
                ]
            ];
        });
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['currencies'] = currency_by_id();
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        $data['uoms'] = DB::table('uom')->select('id', 'measurement_short_name', 'rhinestone_uom')->get();
        return view ('wash.pi.create', compact('data'));
    }

    public function show($id){
        $data = $this->edit($id, 1);
        return view ('wash.pi.view', compact('data'));
    }

    public function edit($id, $type = null){
        $data['dinfo'] = [
            'title' => 'PI Edit',
            'summary' => 'PI Summary',
            'details' => 'PI Details',
            'status' => 1
        ];
        $data['info'] = CmPiMaster::with(['pi_details.item.mr_material_sub_category', 'sales_contract', 'mr_files'])->find($id);
        $qry = BookingMaster::with([
            'bookings.item.mr_material_sub_category', 
            'bookings.item.size_attr', 
            'bookings.item.color_attr',
            'bookings.uom', 
            'booking_details.order.style', 
            'booking_details.item.mr_material_sub_category',
            'booking_details.item.size_attr', 
            'booking_details.item.color_attr',
        ])->where('cm_pi_master_id', $id)->first();
        $data['qry'] = $qry ?? null;
        $collection = collect($data['qry']['booking_details']);
        // Group by stone_type_id and sum the order_qty (as integer)
        $data['order_qty'] = $collection->groupBy('stone_type_id')->mapWithKeys(function ($group, $key) {
            return [
                $key => [
                    'stone_type_id'   => $key,
                    'total_order_qty' => $group->sum(function ($item) {
                        return (int) $item['order_qty'];
                    }),
                ]
            ];
        });        
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['currencies'] = currency_by_id();
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        $data['uoms'] = DB::table('uom')->select('id', 'measurement_short_name')->get();
        if($type){
            $data['show'] = 'yes';
            return $data;
        }
        return view ('wash.pi.create', compact('data'));
    }

    public function store(Request $e){
        DB::beginTransaction();
        try {
            $files                = $e->files;            
            $req = (array) json_decode($e->fields);
            $bookings           = $req['bookings'];
            $booking_details    = $req['booking_details'];
            $total_pi_qty       = collect($bookings)->sum('pi_qty');
            $total_pi_value = collect($bookings)->sum(function ($item) {
                $item = (array) $item;
                return (float) $item['pi_qty'] * (float) $item['pi_unit_price'];
            });

            $bmQry = BookingMaster::find($bookings[0]->bm_id);
            $bmQry->pi_qty              = $total_pi_qty;
            $bmQry->pi_value            = $total_pi_value;
            $bmQry->pi_no               = trim($req['pi_no']);
            $bmQry->unit_id             = $req['unit_id'];
            $bmQry->pi_date             = $req['pi_date'];
            $bmQry->supplier_id         = $req['supplier_id'];            
            $bmQry->pi_category         = $req['pi_category'];
            $bmQry->ship_mode           = $req['ship_mode'];
            $bmQry->hs_code             = isset($req['hs_code']) ?? '';
            $bmQry->last_shipment_date  = $req['last_shipment_date'];
            $bmQry->pi_payment_category = $req['tt_payment_type'];
            $bmQry->tt_status           = $req['tt_status'];
            $bmQry->updated_by          = auth()->user()->id;
            if($bmQry->save()){
                $pim = $req['id'] > 0 ? CmPiMaster::find($req['id']) : new CmPiMaster;
                $pim->pi_no                 = trim($req['pi_no']); 
                $pim->ship_mode             = $req['ship_mode'];
                $pim->pi_date               = $req['pi_date'];
                $pim->pi_category           = $req['pi_category'];
                $pim->last_shipment_date    = $req['last_shipment_date'];
                $pim->tt_payment_type       = $req['tt_payment_type'];
                $pim->total_pi_qty          = $total_pi_qty;
                $pim->total_pi_value        = $total_pi_value;
                $pim->unit_id               = $req['unit_id'];
                $pim->mr_buyer_b_id         = $bmQry->buyer_id;
                $pim->mr_supplier_sup_id    = $req['supplier_id'];
                $pim->pi_status             = "Active";
                $pim->created_by            = auth()->user()->id;                
                $pim->tt_foc_type           = $req['tt_status'];
                $pim->pi_type               = 4;
                $pim->wash_pi               = 1;
                $pim->freight_charge        = $req['freight_charge'] ?? 0;
                $pim->freight_charge_currency_id    = $req['freight_charge_currency_id'];
                $pim->remarks               = $req['remarks'];
                $pim->conversion_rate       = $req['conversion_rate'];
                if(isset($req['contract_info'])){
                    $pim->contract_id           = $req['contract_info']->id;
                }
                $pim->save();

                if($req['tt_status'] > 0){
                    // $this->ttApprovalProcess($pim->id, $req, 0);
                    $this->ttApprovalProcess($pim->id, $req, 1);
                }

                $old_ids = DB::table('mr_file')->where('subject_id', $pim->id)->pluck('id');

                $mr_files = []; 
                foreach ($files as $file_ftc) {
                    foreach ($file_ftc as $file) {
                        $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                        $directory = 'assets/files/pi/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 0755, true);
                        }

                        $directory = '/' . $directory;
                        $file->move(public_path($directory), $filename);
                        $dir = $directory . $filename;
                        
                        $mr_files[] = [
                            'subject_id' => $pim->id,
                            'subject_type' => 'PI',
                            'file' => $dir,
                            'original_file' => $file->getClientOriginalName()
                        ];
                    }
                }

                DB::table('mr_file')->insert($mr_files);
                if(count($mr_files) > 0){
                    DB::table('mr_file')->whereIn('id', $old_ids)->delete();
                }                
                BookingMaster::where('id', $bmQry->id)->update([
                    'cm_pi_master_id' => $req['id'] > 0 ? $req['id'] : $pim->id
                ]);

                if(count($bookings) > 0){
                    foreach($bookings as $stn_type){
                        $bQry = Booking::find($stn_type->id);
                        $bQry->hs_code      = $stn_type->hs_code;
                        $bQry->uom_id       = $stn_type->uom_id;
                        $bQry->pi_qty       = $stn_type->pi_qty;
                        $bQry->pi_unit_price    = $stn_type->pi_unit_price;
                        $bQry->updated_by   = auth()->user()->id;
                        if($bQry->save()){

                        } else {
                            DB::rollback();
                            $data['error'] = true;
                            $data['msg'] = 'Unable to Save PI Info';
                            return response()->json($data);
                        }
                    }
                }

                if(count($booking_details) > 0){
                    if($req['id'] > 0){
                        $old_pids = CmPiDetail::where('pi_id', $pim->id)->get();
                        $old_pids = collect($old_pids)->pluck('id');    
                    }

                    foreach($booking_details as $stn_dt){
                        $bdQry = BookingDetails::find($stn_dt->id);
                        $bdQry->hs_code         = $stn_dt->hs_code;
                        $bdQry->pi_qty          = $stn_dt->pi_qty;
                        $bdQry->pi_unit_price   = $stn_dt->pi_unit_price;
                        $bdQry->updated_by      = auth()->user()->id;
                        if($bdQry->save()){
                            $pid = new CmPiDetail;
                            $pid->pi_id = $pim->id;
                            $pid->hs_code = $stn_dt->hs_code;
                            $pid->booking_id = 0;
                            $pid->order_id = $stn_dt->order_id;
                            $pid->mr_supplier_sup_id = $req['supplier_id'];
                            $pid->mr_order_bom_costing_booking_id = 0;
                            $pid->mr_cat_item_mcat_id = 6;
                            $pid->mr_cat_item_id = $stn_dt->stone_type_id;
                            $pid->req_qty       = $stn_dt->qty;
                            $pid->booking_qty   = $stn_dt->qty;
                            $pid->garments_qty  = $stn_dt->order_qty;
                            $pid->pi_qty        = $stn_dt->pi_qty;
                            $pid->pi_unit_price = $stn_dt->pi_unit_price;
                            $pid->bk_unit_price = $stn_dt->unit_price;
                            $pid->bk_value      = $stn_dt->qty * $stn_dt->unit_price;
                            $pid->pi_value      = $stn_dt->pi_qty * $stn_dt->pi_unit_price;
                            $pid->bom_type      = 'wash-stone-type';
                            $pid->uom           = $stn_dt->uom_id;
                            $pid->save();
                        } else {
                            DB::rollback();
                            $data['error'] = true;
                            $data['msg'] = 'Unable to Save PI Details';
                            return response()->json($data);
                        }
                    }

                    if($req['id'] > 0){
                        CmPiDetail::whereIn('id', $old_pids)->delete();
                    }                    
                }

                DB::commit();
                $data['error'] = false;
                $data['msg'] = 'PI Successfully Saved';
                return response()->json($data);
            } else {
                DB::rollback();
                $data['error'] = true;
                $data['msg'] = 'Unable to Save PI Info';
                return response()->json($data);
            }
        } catch (\Exception $e) {
            DB::rollback();
            $data['error'] = true;
            $data['msg'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function ttApprovalProcess($pi_master_id, $input, $index){
        $getProcess = CmPiMaster::getTTProcess();
        $flag = 1;
        if($getProcess != null && count($getProcess->active_process) > 0){
            $firstStage = $getProcess->active_process[$index];

            $users = User::permission($firstStage->permission)->get();
            $userIds = array_column($users->toArray(), 'id');
            $userIds = array_values(array_diff($userIds, [110]));
            if(count($users) == 0 || in_array(auth()->user()->id, $userIds)){
                if(isset($getProcess->active_process[1])){
                    $firstStage = $getProcess->active_process[1];
                }else{
                    $flag = 0;
                }
            }
            // dd($firstStage);
            if($flag == 0){
                return 'no data found!';
            }
            $approval = [
                'process_id' => $firstStage->id,
                'approval_name' => 'pi_tt_payment',
                'description' => 'PI TT Payment Approval',
                'subject_type' => 'App\Models\Commercial\CmPiMaster',
                'subject_id' => $pi_master_id,
                'causer_type' => 'App\User',
                'position' => 1,
                'stage_status' => $firstStage->serial,
                'permission' => $firstStage->permission,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $mail_notification_data = $approval;
            $mail_notification_data['notifiable_type'] = 'pi_tt_payment';
            $mail_notification_data['mail_subject'] = $input['pi_no'].' TT Payment Approval Notification';
            $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"'.$input['pi_no'].'"</b> is
            pending for TT payment approval process. Please kindly click the below button to complete the approval process.';

            $notified_users = [];

            $users = User::permission($firstStage->permission)->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                    $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email='.$user->email.'&&_token='.base64_encode('pi_tt_payment'));
                    $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                }
            }
            $approval['notified_id'] = implode(",",$notified_users);
            MrCommonApproval::insertOrIgnore($approval);
            Cache::forget('typewise_approval_count');
        }
    }
}