<?php

namespace App\Http\Controllers\OS;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\MrCommonApproval;
use App\Models\OS\OsOrder;
use App\Notifications\Merch\OrderCostingApprovalNotification;
use App\Packages\QueryExtra\QueryExtra;
use App\Services\BaseService;
use App\User;
use Carbon\Carbon;
use DB, Cache;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class OsOrdersController extends Controller
{
    protected $response;

    public function __construct(BaseService $response)
    {
        ini_set('zlib.output_compression', 1);
        $this->response = $response;
    }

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
            $data['buyer_list'] = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
            $data['color_list'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $data['season_list'] = collect(season_by_id())->pluck('se_name', 'se_id');
            $data['all_stage'] = $this->all_stage();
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
                'ord.mr_order_code as ref_order_no', 'ord.master_order_code', 'ord.master_order_id', 'ord.os_order_code', 'ord.style', 'ord.mr_style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ord.id as os_order_id', 'ord.order_status', 'ord.type', 'ord.category', 'ord.modify_style', 'ord.order_qty as previous_qty',
                DB::raw("'0' as liability_qty")
            )
            ->orderBy('ord.id', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('ord.mr_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.os_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.master_order_code', 'like', "%{$request->search}%")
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
                                case 'ref_order_no':
                                    $q->where('ord.mr_order_code', 'like', "%{$value}%");
                                    break;
                                case 'os_order_code':
                                    $q->where('ord.os_order_code', 'like', "%{$value}%")
                                        ->orWhere('ord.master_order_code', 'like', "%{$value}%");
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
                                    $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                    $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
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
            ->select(
                'ord.mr_order_code as ref_order_no', 'ord.os_order_code', 'ord.style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.category', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ordClr.os_order_id', 'ordClr.clr_id', 'ordClr.id as ord_clr_id', 'ordClr.delivery_date', 'ordClr.status',
                DB::raw("CONCAT(ordClr.os_order_id, '-', ordClr.clr_id) as ord_clr"),
                DB::raw("'color' as category_name"),
                DB::raw('SUM(ordClr.clr_qty) as clr_qty'),
                DB::raw('SUM(ordClr.cutting_qty) as cutting_qty'),
                DB::raw('SUM(ordClr.sewing_qty) as sewing_qty'),
                DB::raw('SUM(ordClr.wash_qty) as wash_qty'),
                DB::raw('SUM(ordClr.wash_send) as wash_send'),
                DB::raw('SUM(ordClr.finish_qty) as finish_qty'),
                DB::raw('SUM(ordClr.packing_qty) as packing_qty'),
                DB::raw('SUM(ordClr.ship_qty) as ship_qty')
            )
            ->orderBy('ord.odd', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('ord.mr_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.os_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.style', 'like', "%{$request->search}%")
                ->orWhere('ord.order_qty', 'like', "%{$request->search}%");
            })
            ->groupBy(DB::raw("CONCAT(ordClr.os_order_id, '-', ordClr.clr_id)"))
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
                                    $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                    $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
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
        $buyer_list = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
        $color_list = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
        $allOrder = $query->get();
        
        $ordIds = collect($allOrder)->pluck('mr_order_id')->unique()->values();
        $originalCM = DB::table('mr_order_bom_other_costing')
            ->select('cm', 'mr_order_entry_order_id')
            ->whereIn('mr_order_entry_order_id', $ordIds)
            ->pluck('cm', 'mr_order_entry_order_id');
            
        $filename = $category.'-list.xlsx';
        $exportedFilePath = (new FastExcel($allOrder))->export($filename, function($row) use ($unit_list, $buyer_list, $color_list, $category, $originalCM) 
        {
            $dataEx = [
                'MR Order No' => $row->ref_order_no,
                'OS Order No' => $row->os_order_code,
                'Unit' => $unit_list[$row->os_unit_id]??null,
                'Buyer' => $buyer_list[$row->buyer_id]??null,
                'Original Style' => $row->mr_style??null,
                'Plan Style' => $row->modify_style,
                'GSL Style' => $row->style,
                'Season' => $row->season,
                'Product' => $row->product_type,
                'Qty' => $row->order_qty,
                'Original CM' => $originalCM[$row->mr_order_id]??0,
                'CM' => $row->cm,
                'Month Year' => $row->month_year,
                'ODD' => $row->odd,
                'PCD' => $row->pcd,
                'Order Category' => $row->type,
                // 'FOB' => $row->cm,
            ];
            if(in_array($category, ['ord_clr', 'ord_po'])) {
                $dataEx['Color Name'] = $color_list[$row->clr_id]??null;
            }
            if($category == 'ord_clr') {
                $dataEx['Color Qty'] = $row->clr_qty??0;
            }
            if($category == 'ord_po') {
                $dataEx['PO No'] = $row->po_no;
                $dataEx['Qty'] = $row->clr_qty??0;
            }
            if(in_array($category, ['ord_clr', 'ord_po'])) {
                $dataEx['Cutting Qty'] = $row->cutting_qty??0;
                $dataEx['Sewing Qty'] = $row->sewing_qty??0;
                $dataEx['Wash Send Qty'] = $row->wash_send??0;
                $dataEx['Wash Receive Qty'] = $row->wash_qty??0;
                $dataEx['Finish Qty'] = $row->finish_qty??0;
                $dataEx['Packing Qty'] = $row->packing_qty??0;
                $dataEx['Ship Qty'] = $row->ship_qty??0;
            }
            return $dataEx;
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }

    public function poList(Request $request)
    {
        $orderType = order_type_category();
        $orderTypeMap = collect($orderType)->pluck('value', 'key');
        $query = DB::table('mbm_os.os_order_color as ordClr')
            ->leftJoin('mbm_os.os_orders as ord', 'ordClr.os_order_id', '=', 'ord.id')
            // ->leftJoin('mr_purchase_order as po', 'ordClr.po_id', '=', 'po.po_id')
            ->select(
                'ord.mr_order_code as ref_order_no', 'ord.os_order_code', 'ord.style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.category', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ordClr.os_order_id', 'ordClr.clr_id', 'ordClr.id as ord_clr_id', 'ordClr.po_no', 'ordClr.clr_qty', 'ordClr.delivery_date', 'ordClr.status', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.wash_send', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty', 'ord.mr_style', 'ord.modify_style', 'ord.type',
                DB::raw("'po' as category")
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
            return $this->exportToExcel($query, 'ord_po');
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
    public function transferAttributes(Request $request)
    {
        // dd($request->all());
        $result['type'] = 'error';
        try {
            $data['unit_select_list'] = DB::table('mbm_os.os_units')->select('unit_name', 'shortcode', 'fty_code', 'id')->get();
            $data['os_unit_list'] = collect($data['unit_select_list'])->pluck('unit_name', 'id');
            $data['unitList'] = collect(unit_authorization_by_id())->whereNotIn('hr_unit_id', [4,5,9])->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
                return collect($buyer)->only(['b_id', 'b_name', 'b_shortname']);
            })->values();
            $data['unit_list'] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['color_list'] = DB::table('mr_material_color')
                ->select('clr_id', 'clr_name')
                ->whereNotNull('clr_name')
                ->distinct()
                ->get();
            
            $data['buyer_list'] = collect($data['buyers'])->pluck('b_shortname', 'b_id');
            $data['brand_list'] = collect(brand_by_id())->pluck('br_name', 'br_id');
            $data['product_type'] = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
            $data['season_list'] = collect(season_by_id())->pluck('se_name', 'se_id');
            $data['all_stage'] = $this->all_stage();
            $data['tba_flag'] = 0;
            $data['getOrder'] = [];
            $data['ordIds'] = [];

            $buyer = $request->buyer ?? null;
            $monthYear = $request->month_year ?? null;
            if (!empty($buyer) && !empty($monthYear)) {
                $getOrder = DB::table('mr_order_entry')
                    ->select('order_id', 'order_code')
                    ->where('mr_buyer_b_id', $buyer)
                    ->where('is_tba', 1)
                    ->whereRaw("CONCAT(order_year, '-', LPAD(order_month, 2, '0')) = ?", [$monthYear])
                    ->get();

                $ordIds = $getOrder->pluck('order_id')->unique();
                if ($ordIds->isNotEmpty()) {
                    $data['tba_flag'] = 1;
                }

                $data['getOrder'] = $getOrder;
                $data['ordIds'] = $ordIds->values();
            }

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
        $osUnit = $request->search_data['os_unit'];
        $category = $request->search_data['category'];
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
            // dd($ordsClr);
            $insertOrdClr = [];
            $updateMrOrd = [];
            foreach ($orderTransfer as $key => $ord) {
                // check and get order po clr
                /*if(!isset($ordsClr[$ord['order_id']]) && count($ord['data']) == 0){
                    $data['message'] = $ord['order_code'].' Order PO Not Found!';
                    DB::rollback();
                    return $data;
                }*/
                if($category == 2) {
                    $style = $ord['stl_no'];
                    $byrId = $ord['mr_buyer_b_id'];
                } else {
                    $style = $this->getStyleCode($ord);
                    $byrId = 186;  // 186 = GSL $ord['prod_unit'],
                }
                
                // dd($style);
                $insOrd = collect($ord)->only(['season', 'product_type', 'month_year', 'pcd', 'cm', 'order_fob', 'odd', 'mr_style'])
                    ->merge([
                        'style' => $style,
                        'order_qty' => $ord['os_order_qty'],
                        'type' => $request->search_data['type'],
                        'modify_style' => $ord['style'],
                        'os_unit_id' => $osUnit['id'],
                        'mr_order_id' => $ord['order_id'],
                        'mr_buyer_id' => $ord['mr_buyer_b_id'],
                        'mr_order_code' => $ord['order_code'],
                        'buyer_id' => $byrId,
                        'status' => 1,
                        'category' => $category,
                        'order_status' => $ord['max_cm'] >= $ord['cm']?'Active':'Approval Pending',
                        'created_by' => auth()->user()->id
                    ]);
                if($category == 2) {
                    $insOrd['os_order_code'] = $ord['order_code'];
                    $insOrd['order_sl'] = 0;
                } else {
                    $orderCodeNo = $this->getOrderCode($osUnit);
                    $insOrd['os_order_code'] = $orderCodeNo['order_no'];
                    $insOrd['order_sl'] = $orderCodeNo['order_sl'];
                }
                
                $ordId = OsOrder::create($insOrd->toArray())->id;
                // $ordId = 1;
                if($ord['max_cm'] < $ord['cm']) {
                    // approve process
                    $this->orderProcessForApproval($ordId, $ord['order_code']);
                }
                if(isset($ord['data']) && count($ord['data']) > 0){
                    $setClrData = $ord['data'];
                }else{
                    $setClrData = $ordsClr[$ord['order_id']]??null;
                    if($setClrData == null) {
                        $ord['ex_factory'] = $ord['order_delivery_date'];
                        $setClrData = $this->makeColorData((object)$ord);
                    }
                }
                
                $ordClrData = collect($setClrData)->where('clr_qty', '>', 0)->map(function ($item) use($osUnit, $ordId){
                    return collect($item)->only(['mr_order_id', 'delivery_date', 'clr_id', 'clr_qty', 'po_id', 'po_no'])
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
                // if($osQty > $mrOrd->order_qty) {
                //     $data['message'] = $ord['order_code'].' actual order qty '.$mrOrd->order_qty.' can not be less than OS order qty'.$osQty;
                //     DB::rollback();
                //     return $data;
                // }
                $updateMrOrd[] = [
                    'data' => [
                        'os_status' =>  $osStatus,
                        'os_qty' =>  $osQty,
                    ],
                    'keyval' => $ord['order_id']
                ];
            }
            // dd($insOrd, $insertOrdClr, $updateMrOrd);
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
            ->select('po_id', 'po_no', 'mr_order_entry_order_id as order_id', 'clr_id', 'po_ex_fty', 'po_qty',
                DB::raw('CONCAT_WS("_", mr_order_entry_order_id, clr_id) as ord_clr')
            )
            ->whereIn('mr_order_entry_order_id', $ordIds)
            ->get();
        $ordClr = collect($getPo)->groupBy('order_id', true)
            ->map(function($ord){
                return collect($ord)->groupBy('po_id', true)
                    ->map(function($ordClr){
                        $ordData = $ordClr->sortBy('po_ex_fty')->first();
                        return [
                            'mr_order_id' => $ordData->order_id,
                            'po_id' => $ordData->po_id,
                            'po_no' => $ordData->po_no,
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
        // dd($request->all());
        DB::beginTransaction();
        try {
            $ordInfo = $request->order_data;
            $poInfo = $request->order_po_info ?? [];
            $newOrders = $request->bucket ?? [];

            $ord = OsOrder::findOrFail($id);

            // Prevent update if production already started
            if (($ord->os_unit_id != $ordInfo['os_unit_id']) || ((int)$ordInfo['previous_qty'] != (int)$ordInfo['order_qty'])) {
                $productionExists = DB::table('mbm_os.os_daily_productions')
                    ->where('os_order_id', $ordInfo['os_order_id'])
                    ->exists();

                if ($productionExists) {
                    return $this->response->jsonRespond([], 'This order has already been entered into production.', 'error', 200);
                }

                // Update unit ID if changed
                if ($ord->os_unit_id != $ordInfo['os_unit_id']) {
                    DB::table('mbm_os.os_order_color')
                        ->where('os_order_id', $ordInfo['os_order_id'])
                        ->update(['os_unit_id' => $ordInfo['os_unit_id']]);
                }

                // Update PO qty if changed
                $updatePoData = [];
                if ((int)$ordInfo['previous_qty'] != (int)$ordInfo['order_qty'] && count($poInfo)) {
                    foreach ($poInfo as $po) {
                        $updatePoData[] = [
                            'data' => [
                                'clr_qty' => $po['remaining_transfer'] ?? 0,
                                // 'updated_by' => auth()->id()
                            ],
                            'keyval' => $po['id']
                        ];
                    }
                }

                // Validate and insert new orders
                $insertNewOrdPo = [];
                foreach ($newOrders as $order) {
                    if ((int)$order['order_qty'] === 0) continue;

                    if (empty($order['os_unit_id']) || empty($order['month_year']) || empty($order['odd']) || empty($order['cm'])) {
                        DB::rollBack();
                        return $this->response->jsonRespond([], 'Some fields are required for new orders', 'error', 200);
                    }

                    $insOrd = collect($order)->only([
                        'os_unit_id', 'mr_order_id', 'buyer_id', 'style', 'season',
                        'product_type', 'order_qty', 'month_year', 'pcd', 'cm',
                        'order_fob', 'odd', 'mr_style', 'modify_style', 'type', 'category'
                    ])->merge([
                        'mr_order_code' => $order['ref_order_no'],
                        'status' => 1,
                        'order_status' => 'Active',
                        'created_by' => auth()->id(),
                    ]);
                    if((int)$order['category'] == 2) {
                        $insOrd['os_order_code'] = $order['os_order_code'];
                        $insOrd['order_sl'] = 0;
                    } else {
                        $orderCodeNo = $this->getOrderCode($order);
                        $insOrd['os_order_code'] = $orderCodeNo['order_no'];
                        $insOrd['order_sl'] = $orderCodeNo['order_sl'];
                    }

                    $ordId = OsOrder::create($insOrd->toArray())->id;

                    foreach ($order['po_info'] ?? [] as $po) {
                        if ($po['remaining_transfer'] > 0) {
                            $insertNewOrdPo[] = [
                                'delivery_date' => $po['delivery_date'],
                                'po_no' => $po['po_no'],
                                'po_id' => $po['po_id'],
                                'clr_id' => $po['clr_id'],
                                'os_order_id' => $ordId,
                                'os_unit_id' => $order['os_unit_id'],
                                'mr_order_id' => $order['mr_order_id'],
                                'clr_qty' => $po['remaining_transfer'],
                                // 'created_by' => auth()->id()
                            ];
                        }
                    }
                }
            }

            // Update main os order record
            $ord->update([
                'type' => $ordInfo['type'],
                'pcd' => $ordInfo['pcd'],
                'month_year' => $ordInfo['month_year'],
                'odd' => $ordInfo['odd'],
                'cm' => $ordInfo['cm'],
                'order_qty' => $ordInfo['order_qty'],
                'os_unit_id' => $ordInfo['os_unit_id'],
                'updated_by' => auth()->id()
            ]);

            // Perform PO bulk update
            if (!empty($updatePoData)) {
                (new QueryExtra)
                    ->table('mbm_os.os_order_color')
                    ->whereKey('id')
                    ->bulkup($updatePoData);
            }

            // Insert new PO records
            if (!empty($insertNewOrdPo)) {
                DB::table('mbm_os.os_order_color')->insert($insertNewOrdPo);
            }

            // Update MR Order Entry Summary
            $osOrderQty = DB::table('mbm_os.os_orders')
                ->where('mr_order_id', $ordInfo['mr_order_id'])
                ->whereNull('master_order_id')
                ->sum('order_qty');

            $mrOrderQty = DB::table('mr_order_entry')
                ->where('order_id', $ordInfo['mr_order_id'])
                ->value('order_qty') ?? 0;

            $osStatus = $osOrderQty === 0 ? 0 : ($osOrderQty < $mrOrderQty ? 2 : 1);
            // if($osOrderQty > $mrOrderQty) {
            //     return $this->response->jsonRespond([], $ordInfo['os_order_code']. ' actual order qty '.$mrOrderQty.' can not be less than OS order qty '.$osOrderQty, 'error', 200);
            // }
            DB::table('mr_order_entry')
                ->where('order_id', $ordInfo['mr_order_id'])
                ->update(['os_status' => $osStatus, 'os_qty' => $osOrderQty]);

            DB::commit();
            return $this->response->jsonRespond([], 'Successfully Updated Order');
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 200);
        }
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
        if (
            empty($request->from_date) &&
            empty($request->to_date) &&
            empty($request->month) &&
            empty($request->year) &&
            empty($request->unit) &&
            (empty($request->brand) || count($request->brand) === 0) &&
            empty($request->stl_id) &&
            empty($request->order_id) &&
            empty($request->orders)
        ) {
            return response()->json([
                'type' => 'error',
                'message' => 'At least one filter (date/month/year/unit/buyer/brand/stl_id/order) is required.'
            ]);
        }
        try {
            $queryOrder = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.prod_unit', 'o.unit_id', 'o.order_code', 
                    'o.order_qty', 'o.mr_buyer_b_id', 'o.order_delivery_date', 'o.pcd', 'o.mr_brand_br_id', 'o.os_status', 'o.os_qty',
                    DB::raw("(o.order_qty-o.os_qty) as os_order_qty"),
                    's.stl_no', 's.stl_product_name', 's.mr_season_se_id', 's.prd_type_id',
                    DB::raw("CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0')) as ord_month_year"),
                    DB::raw("'0' as checked"),
                )
                ->where('o.order_qty', '>', 0)
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id');
            if(!empty($request->buyer)) {
                $queryOrder->whereIn('o.mr_buyer_b_id', $request->buyer);
            }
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
            if(!empty($request->orders)){
                $queryOrder->whereIn('o.order_id', $request->orders);
            }
            $orderData = $queryOrder->get();
            // dd($orderData);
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
                    $q->os_order_qty = 0;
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
            $query = DB::table('mbm_os.os_order_color');

            if ($request->category === 'po') {
                $query->where('id', $request->ord_clr_id);
            } else {
                $query->where('os_order_id', $request->os_order_id)
                    ->where('clr_id', $request->clr_id);
            }

            $updatedRows = $query->update([
                'status' => DB::raw('CASE WHEN status = 1 THEN 2 ELSE 1 END'),
            ]);
            // dd($request->all(), $updatedRows);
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
        // dd($request->all());
        try {
            $po = DB::table('mr_purchase_order as p')
                ->select('p.clr_id as act_clr_id', 'clr.clr_name as act_clr_name','p.po_ex_fty as delivery_date', 'p.mr_order_entry_order_id as mr_order_id', 
                    DB::raw('SUM(p.po_qty) as po_clr_qty'),
                    'p.po_id', 'p.po_no as act_po_no', 'p.po_ex_fty',
                    DB::raw('CONCAT(p.mr_order_entry_order_id, "_", p.clr_id, "_", p.po_id) as ord_clr')
                )
                ->leftJoin('mr_material_color as clr', 'p.clr_id', 'clr.clr_id')
                ->where('p.mr_order_entry_order_id', $request->order_id)
                ->where('p.po_qty', '>', 0)
                ->groupBy(DB::raw('CONCAT(p.mr_order_entry_order_id, "_", p.clr_id, "_", p.po_id)'))
                ->orderBy('p.po_ex_fty', 'asc')
                ->get(); 
            if ($po->isEmpty()) {
                $po = $this->makeColorData($request);
            }
            
            $transferOrder = DB::table('mbm_os.os_order_color')
                ->where('mr_order_id', $request->order_id)
                ->pluck('clr_qty', DB::raw('CONCAT(mr_order_id, "_", clr_id, "_", po_id) as ord_clr'))
                ->toArray();
            $po = collect($po)->map(function($q)use($transferOrder){
                $q->already_transfer = $transferOrder[$q->ord_clr]??0;
                $q->clr_qty = $q->po_clr_qty - $q->already_transfer;
                $q->max_transfer_qty = $q->clr_qty;
                $q->clr_name = '-';
                $q->clr_id = $q->act_clr_id;
                $q->clr_qty = 0;
                $q->po_no = $this->modifyStringRandomly($q->act_po_no);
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

    public function modifyStringRandomly($input)
    {
        // Convert input to array of characters
        $input = preg_replace('/[^A-Za-z0-9]/', '', $input);
        $chars = str_split($input);

        // Shuffle the array
        shuffle($chars);

        if (count($chars) > 2) {
            for ($i = 0; $i < 2; $i++) {
                unset($chars[array_rand($chars)]);
            }
            $chars = array_values($chars); // Re-index after unset
        }

        $pool = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        for ($i = 0; $i < 2; $i++) {
            $newChar = $pool[random_int(0, strlen($pool) - 1)];
            $insertPos = random_int(0, count($chars));
            array_splice($chars, $insertPos, 0, $newChar);
        }

        return implode('', $chars);
    }

    public function makeColorData($request='')
    {
        return collect([
            (object)[
                'po_id' => 0,
                'act_clr_id' => 0,
                'act_clr_name' => '-',
                'clr_id' => null,
                'clr_name' => '-',
                'act_po_no' => '00000',
                'po_no' => '',
                'delivery_date' => date('Y-m-d', strtotime($request->ex_factory)),
                'mr_order_id' => $request->order_id,
                'po_clr_qty' => $request->order_qty,
                'clr_qty' => $request->order_qty,
                'ord_clr' => $request->order_id . '_0',
            ]
        ]);
    }

    public function transferCreate(Request $request)
    {
        // dd($request->all());
        try {
            $remainingStage = $this->order_stage($request->order_type);
            $data['getOsOrders'] = DB::table('mbm_os.os_orders as ord')
                ->select('ord.mr_order_code as ref_order_no', 'ord.master_order_code', 'ord.os_order_code', 'ord.style', 'ord.mr_style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ord.id as os_order_id', 'ord.order_status', 'ord.type', 'ord.modify_style')
                // ->where('ord.id', $request->os_order_id)
                ->where('ord.id', $request->master_order_id)
                ->orWhere('ord.master_order_id', $request->master_order_id)
                ->get();
            $data['error_msg'] = '';
            if(count($remainingStage) == 0) {
                $data['error_msg'] = 'All Production Stage Done';
            }
            $data['order_stage'] = $remainingStage;
            
            $data['spentCm'] = number_format(collect($data['getOsOrders'])->sum('cm'), 2)??0;
            $data['order'] = DB::table('mr_order_entry as o')
                ->select('o.order_delivery_date', 'o.pcd', 'oboc.cm', DB::raw("CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0')) as ord_month_year"))
                ->join('mr_order_bom_other_costing as oboc', 'o.order_id', 'oboc.mr_order_entry_order_id')
                ->where('o.order_id', $request->mr_order_id)
                ->first();
            $minMonYr = date('Y-m-d', strtotime($data['order']->pcd));
            if(date('d', strtotime($minMonYr)) >= 25){
                $minMonYr = date('Y-m-d', strtotime('+1 month', strtotime($minMonYr)));
            }

            $data['trans_order'] = [
                'order_qty' => 0,
                'type' => null,
                'os_unit_id' => null,
                'month_year' => date('Y-m', strtotime($data['order']->ord_month_year)),
                'order_delivery_date' => date('Y-m-d', strtotime($data['order']->order_delivery_date)),
                'min_month_year' => date('Y-m', strtotime($minMonYr)),
                'max_month_year' => date('Y-m', strtotime($data['order']->ord_month_year)),
                'cm' => null,
                'order_qty' => 0,
            ];
            
            return $this->response->jsonRespond($data, null);
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 200);
        }
    }

    public function all_stage($value='')
    {
        return ['C2P', 'C2S', 'C', 'S', 'W', 'F', 'F2P', 'P'];
    }

    public function order_stage($value='')
    {
        $stageOrder = [
            'C' => ['S', 'W', 'F', 'F2P', 'P'],
            'C2S' => ['W', 'F', 'F2P', 'P'],
            'S' => ['W', 'F', 'F2P', 'P'],
            'W' => ['F', 'F2P', 'P'],
            'F' => ['P'],
            'F2P' => ['P'],
            'P' => ['P'],
            'C2P' => ['C', 'C2S', 'S', 'W', 'F', 'F2P', 'P'],
        ];
        return $stageOrder[$value];
    }

    public function transferClrInfo(Request $request)
    {
        // dd($request->all());
        try {
            $masterOrderId = $request->master_order_id;
            
            // Get the transferred quantities
            $transferredQuantities = DB::table('mbm_os.os_order_color as oc')
                ->join('mbm_os.os_orders as o', 'oc.os_order_id', '=', 'o.id')
                ->where('o.master_order_id', $masterOrderId)
                ->where('o.type', $request->order_type)
                ->select(
                    DB::raw('CONCAT_WS("_", IFNULL(oc.po_id, ""), IFNULL(oc.clr_id, "")) as po_clr_key'),
                    DB::raw('IFNULL(SUM(oc.clr_qty), 0) as total_qty')
                )
                ->groupBy(DB::raw('CONCAT_WS("_", oc.po_id, oc.clr_id)'))
                ->pluck('total_qty', 'po_clr_key')
                ->filter(fn($qty, $key) => !empty($key) && $qty > 0)
                ->toArray();

            // Get the detailed order color data and map the results
            $data['clr_data'] = DB::table('mbm_os.os_order_color as oc')
                ->select(
                    'oc.id', 'oc.delivery_date', 'oc.clr_id', 'oc.po_id', 'oc.clr_qty', 'oc.po_no',
                    DB::raw('CONCAT_WS("_", IFNULL(oc.po_id, ""), IFNULL(oc.clr_id, "")) as po_clr_key')
                )
                // ->leftJoin('mr_purchase_order as po', 'oc.po_id', '=', 'po.po_id')
                ->where('oc.os_order_id', $masterOrderId)
                ->get()
                ->map(function ($item) use ($transferredQuantities) {
                    // Retrieve already transferred quantity or set to 0 if not found
                    $alreadyTransferred = $transferredQuantities[$item->po_clr_key] ?? 0;
                    // Calculate remaining quantity
                    $remaining = max(0, $item->clr_qty - $alreadyTransferred); // Avoid negative remaining

                    return (object) [
                        'id'                 => $item->id,
                        'delivery_date'      => $item->delivery_date,
                        'po_no'              => $item->po_no,
                        'po_id'              => $item->po_id,
                        'clr_id'             => $item->clr_id,
                        'clr_qty'            => $item->clr_qty,
                        'already_transfer'   => $alreadyTransferred,
                        'bucket_transfer_qty' => 0,
                        'remaining_transfer' => $remaining,
                        'max_transfer_qty'   => $remaining,
                    ];
                });

            $data['clr_total'] = collect($data['clr_data'])->sum('remaining_transfer')??0;
            return $this->response->jsonRespond($data, null);
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 200);
        }
    }

    public function transferStore(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $orderTransfer = $request->order_info;
            $masterOrder = $request->master_order_info;
            $clrData = $request->clr_info;
            if((int)$orderTransfer['order_qty'] == 0){
                $data['message'] = 'Transfer Order Qty can not be 0';
                DB::rollback();
                return $data;
            }

            $insOrd = collect($masterOrder)->only(['season', 'product_type', 'style', 'pcd', 'order_fob', 'mr_style', 'buyer_id', 'mr_order_id', 'mr_buyer_id', 'modify_style', 'category'])
                ->merge([
                    'month_year' => $orderTransfer['month_year'],
                    'odd' => $orderTransfer['order_delivery_date'],
                    'cm' => $orderTransfer['cm'],
                    'order_qty' => $orderTransfer['order_qty'],
                    'type' => $orderTransfer['type'],
                    'os_unit_id' => $orderTransfer['os_unit_id'],
                    'mr_order_code' => $masterOrder['ref_order_no'],
                    'master_order_id' => $masterOrder['master_order_id'] != null?$masterOrder['master_order_id']:$masterOrder['os_order_id'],
                    'master_order_code' => $masterOrder['master_order_code'] != null?$masterOrder['master_order_code']:$masterOrder['os_order_code'],
                    'status' => 1,
                    'order_status' => 'Active',
                    'created_by' => auth()->user()->id
                ]);
            if((int)$masterOrder['category'] == 2) {
                $insOrd['os_order_code'] = $masterOrder['os_order_code'];
                $insOrd['order_sl'] = 0;
            }else {
                $orderCodeNo = $this->getOrderCode($orderTransfer['os_unit_id']);
                $insOrd['os_order_code'] = $orderCodeNo['order_no'];
                $insOrd['order_sl'] = $orderCodeNo['order_sl'];
            }
            
            // dd($insOrd);
            $ordId = OsOrder::create($insOrd->toArray())->id;
            // $ordId = 1;
            $insertOrdClr = collect($clrData)->where('remaining_transfer', '>', 0)->map(function ($item) use($orderTransfer, $masterOrder, $ordId){
                return collect($item)->only(['delivery_date', 'clr_id', 'po_id', 'po_no'])
                    ->merge([
                        'clr_qty' => $item['remaining_transfer'],
                        'mr_order_id' => $masterOrder['mr_order_id'],
                        'os_unit_id' => $orderTransfer['os_unit_id'],
                        'os_order_id' => $ordId,
                    ]);
            })->toArray();

            if(count($insertOrdClr) > 0){
                DB::table('mbm_os.os_order_color')->insert($insertOrdClr);
            }
            DB::commit();
            $data = [];
            return $this->response->jsonRespond($data, 'Successfully Transfer Order');
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 200);
        }
    }
}
