<?php

namespace App\Http\Controllers\OS;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\MrCommonApproval;
use App\Models\OS\OsOrder;
use App\Notifications\Merch\OrderCostingApprovalNotification;
use App\Packages\QueryExtra\QueryExtra;
use Rap2hpoutre\FastExcel\FastExcel;
use App\User;
use Carbon\Carbon;
use DB, Cache;
use Illuminate\Http\Request;

class OsOrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('os.index');
    }

    /**
     * Show the form for list resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listAttributes()
    {
        $result['type'] = 'error';
        try {
            $data['unit_select_list'] = DB::table('mbm_os.os_units')->select('unit_name', 'shortcode', 'fty_code', 'id')->get();
            $data['unit_list'] = collect($data['unit_select_list'])->pluck('shortcode', 'id');
            $data['buyer_list'] = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['color_list'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }
    public function list(Request $request)
    {
        $orderType = order_type_category();
        $orderTypeMap = collect($orderType)->pluck('value', 'key');
        $query = DB::table('mbm_os.os_orders as ord')
            // ->leftJoin('mr_order_entry as moe', 'ord.mr_order_id', '=', 'moe.order_id')
            ->select(
                'ord.mr_order_code as ref_order_no', 'ord.os_order_code', 'ord.style', 'ord.mr_style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ord.order_status', 'ord.type', 'ord.modify_style'
            )
            ->orderBy('ord.id', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('ord.mr_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.os_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.style', 'like', "%{$request->search}%")
                ->orWhere('ord.mr_style', 'like', "%{$request->search}%")
                ->orWhere('ord.modify_style', 'like', "%{$request->search}%")
                ->orWhere('ord.order_qty', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('ord.os_unit_id', $value);
                                    break;
                                case 'ref_order_code':
                                    $q->where('ord.mr_order_code', 'like', "%{$value}%");
                                    break;
                                case 'os_order_code':
                                    $q->where('ord.os_order_code', 'like', "%{$value}%");
                                    break;
                                case 'mr_style':
                                    $q->where('ord.mr_style', 'like', "%{$value}%");
                                    break; 
                                case 'modify_style':
                                    $q->where('ord.modify_style', 'like', "%{$value}%");
                                    break; 
                                case 'style':
                                    $q->where('ord.style', 'like', "%{$value}%");
                                    break;    
                                case 'buyer_id':
                                    $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
                                    $filteredBuyerIds = $unitList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('ord.buyer_id', $filteredBuyerIds);
                                    break;
                                case 'season':
                                    $q->where('ord.season', 'like', "%{$value}%");
                                    break;
                                case 'product_type':
                                    $q->where('ord.product_type', 'like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query, 'order');
        }

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $ordIds = collect($results->items())->pluck('order_id')->toArray();
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function clrList(Request $request)
    {
        $orderType = order_type_category();
        $orderTypeMap = collect($orderType)->pluck('value', 'key');
        $query = DB::table('mbm_os.os_order_color as ordClr')
            ->leftJoin('mbm_os.os_orders as ord', 'ordClr.os_order_id', '=', 'ord.id')
            // ->leftJoin('mr_order_entry as moe', 'ord.mr_order_id', '=', 'moe.order_id')
            ->select(
                'ord.mr_order_code as ref_order_no', 'ord.os_order_code', 'ord.style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ordClr.clr_id', 'ordClr.id as ord_clr_id', 'ordClr.clr_qty', 'ordClr.delivery_date', 'ordClr.status', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.wash_send', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty',
                // DB::raw("CASE WHEN ordClr.status = 1 THEN 'Running' ELSE 'Close' END as status")
            )
            ->orderBy('ord.odd', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('ord.mr_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.os_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.style', 'like', "%{$request->search}%")
                ->orWhere('ord.order_qty', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('ord.os_unit_id', $value);
                                    break;
                                case 'ref_order_no':
                                    $q->where('ord.mr_order_code', 'like', "%{$value}%");
                                    break;
                                case 'os_order_code':
                                    $q->where('ord.os_order_code', 'like', "%{$value}%");
                                    break;    
                                case 'buyer_id':
                                    $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
                                    $filteredBuyerIds = $unitList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('ord.buyer_id', $filteredBuyerIds);
                                    break;
                                case 'season':
                                    $q->where('ord.season', 'like', "%{$value}%");
                                    break;
                                case 'product_type':
                                    $q->where('ord.product_type', 'like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query, 'ord_clr');
        }

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $ordIds = collect($results->items())->pluck('order_id')->toArray();
        return new QueryBuilderBaseDataTableCollection($results);
    }

    private function exportToExcel($query, $category = 'order')
    {
        $unit_list = collect(DB::table('mbm_os.os_units')->select('unit_name', 'shortcode', 'fty_code', 'id')->pluck('shortcode', 'id'));
        $buyer_list = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
        $color_list = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
        $filename = $category.'-list.xlsx';
        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($unit_list, $buyer_list, $color_list, $category) 
        {
            $dataEx = [
                'MR Order No' => $row->ref_order_no,
                'OS Order No' => $row->os_order_code,
                'Unit' => $unit_list[$row->os_unit_id]??null,
                'Buyer' => $buyer_list[$row->buyer_id]??null,
                'Original Style' => $row->mr_style,
                'Plan Style' => $row->modify_style,
                'GSL Style' => $row->style,
                'Season' => $row->season,
                'Product' => $row->product_type,
                'Qty' => $row->order_qty,
                'CM' => $row->cm,
                'Month Year' => $row->month_year,
                'ODD' => $row->odd,
                'PCD' => $row->pcd,
                'Order Category' => $row->type,
                // 'FOB' => $row->cm,
            ];
            if($category == 'ord_clr') {
                $dataEx['Color Name'] = $color_list[$row['clr_id']]??null;
                $dataEx['Color Qty'] = $row['clr_qty']??0;
                $dataEx['Cutting Qty'] = $row['cutting_qty']??0;
                $dataEx['Sewing Qty'] = $row['sewing_qty']??0;
                $dataEx['Wash Send Qty'] = $row['wash_send']??0;
                $dataEx['Wash Receive Qty'] = $row['wash_qty']??0;
                $dataEx['Finish Qty'] = $row['finish_qty']??0;
                $dataEx['Packing Qty'] = $row['packing_qty']??0;
                $dataEx['Ship Qty'] = $row['ship_qty']??0;
            }
            return $dataEx;
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }

    public function poList(Request $request)
    {
        // dd($request->all());
        $orderType = order_type_category();
        $orderTypeMap = collect($orderType)->pluck('value', 'key');
        $query = DB::table('mbm_os.os_order_color as ordClr')
            ->leftJoin('mr_purchase_order as po', 'ordClr.mr_order_id', '=', 'po.mr_order_entry_order_id')
            ->leftJoin('mbm_os.os_orders as ord', 'ordClr.os_order_id', '=', 'ord.id')
            // ->leftJoin('mr_order_entry as moe', 'ord.mr_order_id', '=', 'moe.order_id')
            ->select(
                'ord.mr_order_code as ref_order_no', 'ord.os_order_code', 'ord.style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ordClr.clr_id', 'ordClr.clr_qty', 'ordClr.delivery_date', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty', 'po.po_no', 'po.po_qty', 'po.po_ex_fty'
            )
            ->orderBy('ord.odd', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('ord.mr_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.os_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.style', 'like', "%{$request->search}%")
                ->orWhere('ord.order_qty', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('ord.os_unit_id', $value);
                                    break;
                                case 'ref_order_code':
                                    $q->where('ord.mr_order_code', 'like', "%{$value}%");
                                    break;
                                case 'os_order_code':
                                    $q->where('ord.os_order_code', 'like', "%{$value}%");
                                    break;    
                                case 'buyer_id':
                                    $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
                                    $filteredBuyerIds = $unitList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('ord.buyer_id', $filteredBuyerIds);
                                    break;
                                case 'season':
                                    $q->where('ord.season', 'like', "%{$value}%");
                                    break;
                                case 'product_type':
                                    $q->where('ord.product_type', 'like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query, 'po');
        }
        
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $ordIds = collect($results->items())->pluck('order_id')->toArray();
        return new QueryBuilderBaseDataTableCollection($results);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function transferAttributes()
    {
        $result['type'] = 'error';
        try {
            $data['unit_select_list'] = DB::table('mbm_os.os_units')->select('unit_name', 'shortcode', 'fty_code', 'id')->get();
            $data['os_unit_list'] = collect($data['unit_select_list'])->pluck('unit_name', 'id');
            $data['unitList'] = collect(unit_authorization_by_id())->whereNotIn('hr_unit_id', [4,5,9])->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
                return collect($buyer)->only(['b_id', 'b_name', 'b_shortname']);
            })->values();
            $data['unit_list'] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyer_list'] = collect($data['buyers'])->pluck('b_shortname', 'b_id');
            $data['brand_list'] = collect(brand_by_id())->pluck('br_name', 'br_id');
            $data['product_type'] = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
            $data['season_list'] = collect(season_by_id())->pluck('se_name', 'se_id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }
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
        $data['type'] = 'error';
        // dd($request->all());
        $osUnit = $request->search_data['os_unit'];
        DB::beginTransaction();
        try {
            $orderTransfer = collect($request->order_data)->where('os_order_qty', '>', 0)->values();
            if(count($orderTransfer) == 0){
                $data['message'] = 'Transfer Order Qty can not be 0';
                DB::rollback();
                return $data;
            }
            $ordSumIds = collect($orderTransfer)->whereNull('summary')->pluck('order_id')->unique();
            $ordIds = collect($orderTransfer)->pluck('order_id')->unique();
            $getMrOrds = DB::table('mr_order_entry')
                ->select('order_id', 'order_qty', 'os_qty')
                ->whereIn('order_id', $ordIds)
                ->get()
                ->keyBy('order_id');
            $ordsClr = $this->getOrdsClrData($ordSumIds);
            // dd($orderTransfer);
            $insertOrdClr = [];
            $updateMrOrd = [];
            foreach ($orderTransfer as $key => $ord) {
                // check and get order po clr
                if(!isset($ordsClr[$ord['order_id']]) && count($ord['data']) == 0){
                    $data['message'] = $ord['order_code'].' Order PO Not Found!';
                    DB::rollback();
                    return $data;
                }
                $style = $this->getStyleCode($ord);
                // dd($style);
                $insOrd = collect($ord)->only(['season', 'product_type', 'month_year', 'pcd', 'cm', 'order_fob', 'odd', 'mr_style'])
                    ->merge([
                        'style' => $style,
                        'order_qty' => $ord['os_order_qty'],
                        'type' => $request->search_data['type'],
                        'modify_style' => $ord['style'],
                        'os_unit_id' => $osUnit['id'],
                        'mr_order_id' => $ord['order_id'],
                        'mr_order_code' => $ord['order_code'],
                        'buyer_id' => 16, // 16 = GSL $ord['prod_unit'],
                        'status' => 1,
                        'order_status' => $ord['max_cm'] >= $ord['cm']?'Active':'Approval Pending',
                        'created_by' => auth()->user()->id
                    ]);

                $orderCodeNo = $this->getOrderCode($osUnit);
                $insOrd['os_order_code'] = $orderCodeNo['order_no'];
                $insOrd['order_sl'] = $orderCodeNo['order_sl'];
                $ordId = DB::table('mbm_os.os_orders')->insertGetId($insOrd->toArray());
                // $ordId = 1;
                if($ord['max_cm'] < $ord['cm']) {
                    // approve process
                    $this->orderProcessForApproval($ordId, $ord['order_code']);
                }
                if(isset($ord['data']) && count($ord['data']) > 0){
                    $setClrData = $ord['data'];
                }else{
                    $setClrData = $ordsClr[$ord['order_id']];
                }
                $ordClrData = collect($setClrData)->where('clr_qty', '>', 0)->map(function ($item) use($osUnit, $ordId){
                    return collect($item)->only(['mr_order_id', 'delivery_date', 'clr_id', 'clr_qty'])
                        ->merge([
                            'os_unit_id' => $osUnit['id'],
                            'os_order_id' => $ordId,
                        ]);
                })->toArray();

                $insertOrdClr = array_merge($insertOrdClr, $ordClrData);
                // update order
                $mrOrd = $getMrOrds[$ord['order_id']];
                $osQty = $mrOrd->os_qty+$ord['os_order_qty'];
                $osStatus = $osQty >= $mrOrd->order_qty?1:2;
                $updateMrOrd[] = [
                    'data' => [
                        'os_status' =>  $osStatus,
                        'os_qty' =>  $osQty,
                    ],
                    'keyval' => $ord['order_id']
                ];
            }
            if(count($insertOrdClr) > 0){
                DB::table('mbm_os.os_order_color')->insert($insertOrdClr);
            }
            // update mr order entry
            if(count($updateMrOrd) > 0){
                (new QueryExtra)
                ->table('mr_order_entry')
                ->whereKey('order_id')
                ->bulkup($updateMrOrd);
            }
            $data['message'] = 'Successfully Transfer Order';
            $data['type'] = 'success';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function getOrdsClrData($ordIds='')
    {
        $getPo = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id as order_id', 'clr_id', 'po_ex_fty', 'po_qty',
                DB::raw('CONCAT_WS("_", mr_order_entry_order_id, clr_id) as ord_clr')
            )
            ->whereIn('mr_order_entry_order_id', $ordIds)
            ->get();
        $ordClr = collect($getPo)->groupBy('order_id', true)
            ->map(function($ord){
                return collect($ord)->groupBy('ord_clr', true)
                    ->map(function($ordClr){
                        $ordData = $ordClr->sortBy('po_ex_fty')->first();
                        return [
                            'mr_order_id' => $ordData->order_id,
                            'delivery_date' => $ordData->po_ex_fty,
                            'clr_id' => $ordData->clr_id,
                            'clr_qty' => $ordClr->sum('po_qty')??0,
                        ];
                    });
            });
        return $ordClr;
    }

    public function getStyleCode(array $ord): string
    {
        // Prefix format: GSL{unit_code}-{buyer_id}-
        $stlCode = 'GSL' . $ord['unit_code'] . '-' . $ord['mr_buyer_b_id'] . '-';

        // Try to find existing style code
        $existingCode = DB::table('mbm_os.os_style_code')
            ->where('stl_name', $ord['style'])
            // ->where('buyer_id', $ord['mr_buyer_b_id'])
            ->value('code');
        // dd($existingCode, $ord);
        if (!$existingCode) {
            DB::beginTransaction();
            try {
                // Lock table to prevent race condition
                $maxCode = DB::table('mbm_os.os_style_code')
                    ->lockForUpdate()
                    // ->where('buyer_id', $ord['mr_buyer_b_id'])
                    ->selectRaw('MAX(CAST(code as UNSIGNED)) as max_code')
                    ->value('max_code');

                $nextCode = is_numeric($maxCode) ? (int)$maxCode + 1 : 1;

                // Increment until we find a free code (avoid duplicates)
                while (
                    DB::table('mbm_os.os_style_code')
                        // ->where('buyer_id', $ord['mr_buyer_b_id'])
                        ->where('code', $nextCode)
                        ->exists()
                ) {
                    $nextCode++;
                }

                DB::table('mbm_os.os_style_code')->insert([
                    'stl_name' => $ord['style'],
                    'buyer_id' => $ord['mr_buyer_b_id'],
                    'code' => $nextCode,
                ]);

                DB::commit();
                $existingCode = $nextCode;
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        }

        // Format code as 3-digit string
        $formattedCode = str_pad((string)$existingCode, 3, '0', STR_PAD_LEFT);

        return $stlCode . $formattedCode;
    }


    public function orderProcessForApproval($ordId, $ordCode)
    {
        $getProcess = OsOrder::getApprovalProcess();
        if($getProcess != null && count($getProcess->active_process) > 0){
            $firstStage = $getProcess->active_process[0];
            $approval = [
                'process_id' => $firstStage->id,
                'approval_name' => 'os_orders',
                'description' => 'OS Order CM Approval',
                'subject_type' => 'App\Models\OS\OsOrder',
                'subject_id' => $ordId,
                'causer_type' => 'App\User',
                // 'causer_id' => auth()->user()->id,
                'position' => 1,
                'stage_status' => $firstStage->serial,
                'permission' => $firstStage->permission,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $mail_notification_data = $approval;
            $mail_notification_data['notifiable_type'] = 'os_orders';
            $mail_notification_data['mail_subject'] = 'Os Order CM Approval Notification - '.$ordCode;
            $mail_notification_data['mail_body'] = 'This is to inform you that Order No.: <b>"'.$ordCode.'" CM pending for approval process. Please kindly click the below button to complete the approval process.';
            $notified_users = [];

            $users = User::permission($firstStage->permission)->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                    $mail_notification_data['btn_link'] = url('os-order-cm-approval-url?email='.$user->email.'&&_token='.base64_encode('os_orders'));
                    $user->notify((new OrderCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                }
            }
            $approval['notified_id'] = implode(",",$notified_users);
            MrCommonApproval::insertOrIgnore($approval);

            Cache::forget('typewise_approval_count');
        }else{
            DB::table('mbm_os.os_orders')->where('id', $ordId)->update([
                'order_status' => 'Active',
            ]);
        }
    }

    public function getOrderCode($osUnit)
    {
        $lastOrdNo = DB::table('mbm_os.os_orders')
            // ->where('os_unit_id', $osUnit['id'])
            ->orderByRaw('CAST(order_sl AS UNSIGNED) desc')
            ->pluck('order_sl')
            ->first()??(date('y') . '0000');
        $baseOrderSl = $lastOrdNo + 1;
        while (true) {
            // $orderSl = str_pad($baseOrderSl, 4, "0", STR_PAD_LEFT);
            $orderSl = $baseOrderSl;
            $exists = DB::table('mbm_os.os_orders')
                // ->where('os_unit_id', $osUnit['id'])
                ->where('order_sl', $orderSl)
                ->exists();

            if (!$exists) {
                return [
                    // 'order_no' => $osUnit['fty_code'] . '-' . $orderSl,
                    'order_no' => 'GSL-' . $orderSl,
                    'order_sl' => $orderSl
                ];
            }
            $baseOrderSl++;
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function brandList(Request $request)
    {
        $data['brands'] = [];
        if(isset($request->buyer) && count($request->buyer) > 0){
            $data['brands'] = DB::table('mr_brand')
                ->select('br_id', 'br_name')
                ->whereIn('b_id',$request->buyer)
                ->get();
        }
        return $data;
    }

    public function ordFilter(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $queryOrder = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.prod_unit', 'o.unit_id', 'o.order_code', 
                    'o.order_qty', 'o.mr_buyer_b_id', 'o.order_delivery_date', 'o.pcd', 'o.mr_brand_br_id', 'o.os_status', 'o.os_qty',
                    DB::raw("(o.order_qty-o.os_qty) as os_order_qty"),
                    's.stl_no', 's.stl_product_name', 's.mr_season_se_id', 's.prd_type_id',
                    DB::raw("CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0')) as ord_month_year"),
                    DB::raw("'0' as checked"),
                )
                ->whereIn('o.mr_buyer_b_id', $request->buyer)
                ->where('o.order_qty', '>', 0)
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id');
            if (isset($request->report_type)) {
                if($request->report_type == 1){
                $queryOrder->leftJoin('mbm_os.os_orders as ord', 'o.order_id', 'ord.mr_order_id')
                    ->addSelect('ord.style', 'ord.season', 'ord.product_type', 'ord.cm','ord.order_fob', 'ord.odd', 'ord.month_year as month_year');
                }
                $request->report_type == 1
                    ? $queryOrder->whereNotNull('ord.mr_order_id')
                    : $queryOrder->whereNotIn('o.os_status', [1]);
                // $request->report_type == 1
                //     ? $queryOrder->whereNotNull('ord.mr_order_id')
                //     : $queryOrder->whereNull('ord.mr_order_id');
            }
            if (isset($request->date_type)) {
                if ($request->date_type === 'range' && !empty($request->from_date) && !empty($request->to_date)) {
                    $queryOrder->whereBetween('o.order_delivery_date', [$request->from_date, $request->to_date]);
                } elseif ($request->date_type === 'month' && !empty($request->month)) {
                    $queryOrder->where('o.order_delivery_date', 'like', $request->month . '%');
                } elseif ($request->date_type === 'year' && !empty($request->year)) {
                    $queryOrder->where('o.order_delivery_date', 'like', $request->year . '%');
                }
            }
            if (!empty($request->unit)) {
                $queryOrder->whereIn('o.prod_unit', $request->unit);
            }
            if(isset($request->brand) && count($request->brand) > 0){
                $queryOrder->whereIn('o.mr_brand_br_id', $request->brand);
            }
            if(!empty($request->stl_id)){
                $queryOrder->where('o.mr_style_stl_id', $request->stl_id);
            }
            if(!empty($request->order_id)){
                $queryOrder->where('o.order_id', $request->order_id);
            }
            $orderData = $queryOrder->get();
            if(count($orderData) > 0){
                $getOrderIds = collect($orderData)->pluck('order_id');
                $productType = product_type_by_id();
                $seasons = season_by_id();
                $units = collect(unit_by_id())->pluck('hr_unit_code', 'hr_unit_id');
                $reportType = $request->report_type;
                $bomOthCosting = DB::table('mr_order_bom_other_costing')
                    ->select('mr_order_entry_order_id as order_id', 'cm', 'agent_fob as order_fob')
                    ->whereIn('mr_order_entry_order_id', $getOrderIds)
                    ->get()
                    ->keyBy('order_id');
                $orderData = collect($orderData)->map(function($q)use($productType, $seasons, $bomOthCosting, $reportType, $units){
                    $q->order_cm = $bomOthCosting[$q->order_id]->cm??0;
                    $q->unit_code = $units[$q->unit_id]??'';
                    $q->style_unique = '';
                    if($reportType == 2){
                        $q->season = $seasons[$q->mr_season_se_id]->se_name??null;
                        $q->product_type = $productType[$q->prd_type_id]->prd_type_name??null;
                        $q->order_fob = $bomOthCosting[$q->order_id]->order_fob??0;
                        $q->style = $q->stl_product_name == null?$q->stl_no:$q->stl_product_name;
                        $q->month_year = $q->ord_month_year;
                        $q->odd = date('Y-m-d', strtotime('-7 days', strtotime($q->order_delivery_date)));

                        $q->max_cm = round(($q->order_cm * .80), 2);
                        $q->cm = $q->max_cm;
                        $q->style_unique = 'GSL'.$q->unit_code.'-'.$q->mr_buyer_b_id.'-';
                    }
                    // $minMonYr = date('Y-m-d', strtotime('-60 days', strtotime($q->order_delivery_date)));
                    $minMonYr = date('Y-m-d', strtotime($q->pcd));
                    if(date('d', strtotime($minMonYr)) >= 25){
                        $minMonYr = date('Y-m-d', strtotime('+1 month', strtotime($minMonYr)));
                    }

                    $q->order_delivery_date = date('m/d/Y', strtotime($q->order_delivery_date));
                    $q->mr_style = $q->style;
                    $q->min_month_year = date('Y-m', strtotime($minMonYr));
                    $q->max_month_year = date('Y-m', strtotime($q->month_year));
                    $q->data = [];
                    $q->summary = null;
                    return $q;
                });
            }

            $data['type'] = 'success';
            $data['values'] = $orderData;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function changeStatus(Request $request)
    {
        $data['type'] = 'error';
        try {
            DB::table('mbm_os.os_order_color')
            ->where('id', $request->ord_clr_id)
            ->update([
                'status' => DB::raw("CASE WHEN status = 1 THEN 2 ELSE 1 END")
            ]);
            $data['type'] = 'success';
            $data['message'] = 'Successfully update status';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function transfreOrdClrData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $po = DB::table('mr_purchase_order as p')
                ->select('p.clr_id', 'clr.clr_name','p.po_ex_fty as delivery_date', 'p.mr_order_entry_order_id as mr_order_id', 
                    DB::raw('SUM(p.po_qty) as po_clr_qty'),
                    DB::raw('CONCAT_WS("_", p.mr_order_entry_order_id, p.clr_id) as ord_clr')
                )
                ->leftJoin('mr_material_color as clr', 'p.clr_id', 'clr.clr_id')
                ->where('p.mr_order_entry_order_id', $request->order_id)
                ->groupBy('p.po_id')
                ->orderBy('p.po_ex_fty', 'asc')
                ->get(); 

            $transferOrder = DB::table('mbm_os.os_order_color')
                ->where('mr_order_id', $request->order_id)
                ->pluck('clr_qty', DB::raw('CONCAT_WS("_", mr_order_id, clr_id) as ord_clr'));
            $po = collect($po)->map(function($q)use($transferOrder){
                $q->already_transfer = $transferOrder[$q->ord_clr]??0;
                $q->clr_qty = $q->po_clr_qty - $q->already_transfer;
                $q->max_transfer_qty = $q->clr_qty;
                return $q;
            });
            $summary = [
                'clr_qty' => collect($po)->sum('po_clr_qty')??0,
                'already_transfer' => collect($po)->sum('already_transfer')??0,
                'total_qty' => collect($po)->sum('clr_qty')??0,
            ];
            $data['values'] = [
                'data' => $po,
                'summary' => $summary
            ];
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
