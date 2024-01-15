<?php

namespace App\Http\Controllers\StoreInventory;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\Setup\Bin;
use App\Models\StoreInventory\StInventory;
use App\Exceptions\UserDisplayableException;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\StoreInventory\StoreInventoryStocks;
use App\Exports\StoreInventory\ErpStore\ErpStockReport;
use App\Exports\StoreInventory\ErpStore\ReceiveIssueTransactionReport;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $uom = uom_by_id();
        $item = item_by_id();

      $getSotck = StoreInventoryStocks::select('item_id', 'order_id', DB::raw("SUM(qty) as qty"), 'item_type')->orderBy('id', 'desc')->groupBy('order_id', 'item_id')->get();
      $getStockInventory = StInventory::query()->where('inspection_type', 'Fabric')->get();

        $getSotck = collect($getSotck)->map(function($q)use($uom,$item, $getStockInventory){

            $q->total_roll = $getStockInventory->where('item_id', $q->item_id)->where('order_id', $q->order_id)->count();
            $q->item_type = $q->item_type;
            $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
            $q->item_name = $item[$q->item_id]->item_name??'';

            $getData = DB::table("mr_order_entry as me")
            ->leftJoin("mr_buyer as mb", "mb.b_id", "me.mr_buyer_b_id")
            ->leftJoin("mr_style as ms", "ms.stl_id", "me.mr_style_stl_id")
            ->where("order_id", $q->order_id)
            ->first();

            $q->b_name = $getData->b_name;
            $q->stl_no = $getData->stl_no;
            $q->order_code = $getData->order_code;



            return $q;
        });
       // dd($getSotck);
        $stock_data['regular'] = $getSotck;

        return view("store_inventory.stock.list", compact("stock_data"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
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
        //
    }
    public function stockQty(Request $request)
    {
        $data['value']  = DB::table('mbm_store_inventory.st_inventory as a')
            ->leftJoin('mbm_store_inventory.st_warehouse as b', 'a.ware_house_id', 'b.id')
            ->leftJoin('mbm_store_inventory.st_bin as c', 'a.bin_id', 'c.id')
            ->leftJoin('mbm_store_inventory.st_inspection_fabric as d', 'a.roll', 'd.roll_no')
            ->leftJoin('mr_material_color as e', 'a.clr_id', 'e.clr_id')
            ->leftJoin('mr_supplier_shades as s_sd', 'a.shade_id', 's_sd.id')
            ->leftJoin('mr_tex_count as m_tex', 'a.tex_id', 'm_tex.id')
            ->leftJoin('mr_product_size as siz', 'a.size_id', 'siz.id')
            ->where('a.order_id',$request->order_id)
            ->where('a.item_id',$request->item_id)
            ->where('a.remaining_qty', '<>', '0')
            ->whereNotNull('a.remaining_qty')
            ->select('a.*', 'b.name as warehouse_name', 'm_tex.tex_name', 's_sd.shade_name', 'c.name as bin_name','e.clr_name', 'd.sup_roll_no', 'siz.mr_product_pallete_name')
            ->get();

        /*if ($request->item_id == '167'){
            $stock = StStocks::query()
                ->with(['shade','tex'])
                ->where(['order_id' => $request->order_id, 'item_id' => $request->item_id,])
                ->whereIn('clr_id', $data['value']->pluck('clr_id'))
                ->get(['shade_id', 'tex_id'])
                ->toArray();

            $data['value'] = $data['value']->map(function ($item, $index) use ($stock){
                return array_merge((array)$item, $stock[$index]);
            });
        }*/

        $data['sum']= $data['value']->sum('remaining_qty');

        return response()->json($data);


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

    public function getErpStockItems(Request $request)
    {
        try {
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Please mention Unit.");
            }

            if (!$request->has('type')) {
                throw new UserDisplayableException("Please mention type.");
            }

            // if (!$request->has('category')) {
            //     throw new UserDisplayableException("Please mention category.");
            // }
            DB::enableQueryLog();
            if ($request->has('category')) {
                $items = DB::table("mbm_store_inventory.st_inventory as si")
                            ->select('i.matitem_name as label', 'i.matitem_id as value')
                            ->join('mr_material_item as i', 'i.matitem_id', 'si.item_id')
                            ->where('si.inspection_type', $this->_categoryParser($request->category))
                            ->get()->keyBy('value');

                $items2 = DB::table('mbm_store_inventory.st_issue as si')
                            ->select('i.matitem_name as label', 'i.matitem_id as value')
                            ->join('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'si.id')
                            ->join('mr_material_item as i', 'i.matitem_id', 'sid.item_id');

                if ($request->category != 1) {
                    $items2 = $items2->whereIn('i.mcat_id', [2,3]);
                } else {
                    $items2 = $items2->where('i.mcat_id', 1);
                }

                $items2 = $items2->get()->keyBy('value');

                // dd($items->toArray(), $items2->toArray());

                // dd($items);
                
                $_items = [];
                if ($items) {
                    collect($items)->map(function($item) use (&$_items) {
                        if (gettype($item)  == 'array') {
                            $_items[] = [
                                'label' => $item['label'],
                                'value' => $item['value'],
                            ];
                        }
    
                        if (gettype($item)  == 'object') {
                            $_items[] = [
                                'label' => $item->label,
                                'value' => $item->value,
                            ];
                        }
                    });
                }

                // $_items = array_unique($_items);

                // dd($_items);

                sort($_items);
                if ($request->has('search') && strlen($request->search) > 0) {
                    $_items = collect($_items)->map(function($item) use ($request) {
                        if (strstr($item['label'], $request->search)) {
                            return $item;
                        }
                        return null;
                    })->filter();
                }

                $_items = collect($_items)->take(15)->toArray();
                // dd($_items);

                // dd($_items);
                $returnableItems = [];
                if (count($_items)) {
                    collect($_items)->map(function($item) use (&$returnableItems) {
                        $returnableItems[] = [
                            'label' => $item['label'],
                            'value' => $item['value']
                        ];
                    });
                }
    
                return response()->json($returnableItems);
            }
        } catch (Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function eprStock()
    {
        try {
            $dateString = '01-06-2023';
            $dateTime = date_create($dateString);
            $data = [
                'types' => [
                    [ 'label' => 'Raw Material', 'value' => 'material' ],
                    // [ 'label' => 'Machinary', 'value' => 'machinary' ],
                    // [ 'label' => 'Stationary', 'value' => 'stationary' ],
                ],
                'units' => collect(unit_by_id())->whereIn('hr_unit_id',auth()->user()->unit_permissions())->map(function ($u) { return ['label'=>$u['hr_unit_short_name'], 'value' => $u['hr_unit_id']]; })->values()->all(),
                'start_date' => $dateTime->format('Y-m-d'),
                'end_date' => date('Y-m-d'),
                'current_date' => date('Y-m-d')
            ];

            return view('store_inventory.stock.erp-stock', compact('data'));
        } catch (Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function postStock(Request $request)
    {
        try {
            if (!$request->has('unit') || is_null($request->unit)) {
                throw new UserDisplayableException("Please provide a Unit.");
            }

            if (!$request->has('type') || $request->type != 'material') {
                throw new UserDisplayableException("Please provide a type and it must be Raw Material ");
            }

            if (!$request->has('start_date') || strlen($request->start_date) == 0) {
                throw new UserDisplayableException("Please provide a Date.");
            }

            $unit = $request->unit;
            $type = $request->type;
            $category = $request->category;
            $item = $request->item;
            $search = $request->has('search') ? $request->search : '';
            $startDate = $request->start_date;
            $endDate = $request->end_date;
            $unit_name = unit_by_id()->toArray()[$unit]['hr_unit_short_name'];

            if ($request->report_type == 1) {
                $startDate = $request->start_date;
                $endDate = $request->start_date;
            }

            if ($request->report_type == 3) {
                $dateString = '01-06-2023';
                $dateTime = date_create($dateString);
                $startDate = $dateTime->format('Y-m-d');
                $endDate = $request->start_date;
            }

            $startDate = $startDate . ' 00:00:00';
            $endDate = $endDate . ' 23:59:59';

            $title = (!is_null($category) ? $this->_categoryParser($category) : 'Material') . " ERP Report of " . $unit_name;
            // dd($title);
            // DB::enableQueryLog();

            if (in_array($request->report_type, [1,2])) {
                // Opening balance
                $receiveQueryForOpening = DB::table("mbm_store_inventory.st_inventory as si")
                        ->select('si.inspection_type as category', 'u.hr_unit_short_name', 'b.b_shortname', 'o.order_code', 'i.matitem_name', DB::raw('SUM(si.qty) as qty'), DB::raw("CONCAT_WS('-', si.buyer_id, si.order_id, si.item_id) as grp_key"))
                        ->join('mr_order_entry as o', 'o.order_id', 'si.order_id')
                        ->join('mr_material_item as i', 'i.matitem_id', 'si.item_id')
                        ->join('mbm_store_inventory.st_warehouse as sw', 'sw.id', 'si.ware_house_id')
                        ->join('hr_location as hl', 'hl.hr_location_id', 'sw.location_id')
                        ->join('hr_unit as u', 'u.hr_unit_id', 'hl.hr_location_unit_id')
                        ->join('mr_buyer as b', 'b.b_id', 'si.buyer_id')
                        ->where('hl.hr_location_unit_id', $unit);

                if ($category) {
                    $receiveQueryForOpening = $receiveQueryForOpening->where('si.inspection_type', $this->_categoryParser($request->category));
                }
    
                if ($item) {
                    $receiveQueryForOpening = $receiveQueryForOpening->where('i.matitem_id', $item);
                }
    
                $receiveQueryForOpening = $receiveQueryForOpening->where('si.created_at', '<', $startDate);
    
                $receiveForOpening = $receiveQueryForOpening->groupBy('grp_key')->get()->keyBy('grp_key')->toArray();

                // Issue for opening balance
                $issueQueryForOpenign = DB::table('mbm_store_inventory.st_issue as si')
                                ->select('u.hr_unit_short_name', 'b.b_shortname', 'o.order_code', 'i.matitem_name', 'i.mcat_id as category', DB::raw('SUM(sid.qty) as qty'), DB::raw("CONCAT_WS('-', si.buyer_id, sid.order_id, sid.item_id) as grp_key"))
                                ->join('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'si.id')
                                ->join('mr_material_item as i', 'i.matitem_id', 'sid.item_id')
                                ->join('mr_buyer as b', 'b.b_id', 'si.buyer_id')
                                ->join('hr_unit as u', 'u.hr_unit_id', 'si.unit_id')
                                ->join('mr_order_entry as o', 'o.order_id', 'sid.order_id')
                                ->where('si.unit_id', $unit);

                $issueQuery = $issueQueryForOpenign->where('issue_date', '<', $startDate);

                if ($category) {
                    if ($category != 1) {
                        $issueQueryForOpenign = $issueQueryForOpenign->whereIn('i.mcat_id', [2,3]);
                    } else {
                        $issueQueryForOpenign = $issueQueryForOpenign->where('i.mcat_id', 1);
                    }
                }

                if ($item) {
                    $issueQueryForOpenign = $issueQueryForOpenign->where('i.matitem_id', $item);
                }
                
                $issueForOpening = $issueQueryForOpenign->groupBy('grp_key')->get()->keyBy('grp_key')->toArray();

                $issueForOpening = collect($issueForOpening)->map(function ($iss) {
                    if ($iss->category == 1) {
                        $iss->category = 'Fabric';
                    } else {
                        $iss->category = 'Accessories';
                    }
                    return $iss;
                })->toArray();

                $receiveForOpeningKeys = array_keys($receiveForOpening);
                $issueForOpeningKeys= array_keys($issueForOpening);

                $keysForOpening = array_merge($receiveForOpeningKeys, $issueForOpeningKeys);

                $data = [];
                foreach ($keysForOpening as $key) {
                    $data[$key] = [];
                    if (isset($receiveForOpening[$key])) {
                        $data[$key] = [
                            'unit' => $receiveForOpening[$key]->hr_unit_short_name,
                            'category' => $receiveForOpening[$key]->category,
                            'buyer' => $receiveForOpening[$key]->b_shortname,
                            'order_code' => $receiveForOpening[$key]->order_code,
                            'item_name' => $receiveForOpening[$key]->matitem_name,
                            'prev_rcv' => $receiveForOpening[$key]->qty,
                            'rcv_qty' => 0,
                            'iss_qty' => 0,
                        ];
                    }
                    if (isset($issueForOpening[$key])) {
                        $data[$key] = [
                            'unit' => $issueForOpening[$key]->hr_unit_short_name,
                            'category' => $issueForOpening[$key]->category,
                            'buyer' => $issueForOpening[$key]->b_shortname,
                            'order_code' => $issueForOpening[$key]->order_code,
                            'item_name' => $issueForOpening[$key]->matitem_name,
                            'prev_iss' => $issueForOpening[$key]->qty,
                            'rcv_qty' => 0,
                            'iss_qty' => 0,
                        ];
                    }
                }

                foreach($data as $key => $each) {
                    $data[$key]['opening'] = $each['prev_rcv'] ?? 0 - $each['prev_iss'] ?? 0;
                }
            }

            // dd($data);

            // Receive
            $receiveQuery = DB::table("mbm_store_inventory.st_inventory as si")
                        ->select('si.inspection_type as category', 'u.hr_unit_short_name', 'b.b_shortname', 'o.order_code', 'i.matitem_name', DB::raw('SUM(si.qty) as qty'), DB::raw("CONCAT_WS('-', si.buyer_id, si.order_id, si.item_id) as grp_key"))
                        ->join('mr_order_entry as o', 'o.order_id', 'si.order_id')
                        ->join('mr_material_item as i', 'i.matitem_id', 'si.item_id')
                        ->join('mbm_store_inventory.st_warehouse as sw', 'sw.id', 'si.ware_house_id')
                        ->join('hr_location as hl', 'hl.hr_location_id', 'sw.location_id')
                        ->join('hr_unit as u', 'u.hr_unit_id', 'hl.hr_location_unit_id')
                        ->join('mr_buyer as b', 'b.b_id', 'si.buyer_id')
                        ->where('hl.hr_location_unit_id', $unit);

            if ($category) {
                $receiveQuery = $receiveQuery->where('si.inspection_type', $this->_categoryParser($request->category));
            }

            if ($item) {
                $receiveQuery = $receiveQuery->where('i.matitem_id', $item);
            }

            $receiveQuery = $receiveQuery->whereBetween('si.created_at', [$startDate, $endDate]);

            $receive = $receiveQuery->groupBy('grp_key')->get()->keyBy('grp_key')->toArray();
            // dump(DB::getQueryLog());
            // dump($receive);

            // Issue
            $issueQuery = DB::table('mbm_store_inventory.st_issue as si')
                            ->select('u.hr_unit_short_name', 'b.b_shortname', 'o.order_code', 'i.matitem_name', 'i.mcat_id as category', DB::raw('SUM(sid.qty) as qty'), DB::raw("CONCAT_WS('-', si.buyer_id, sid.order_id, sid.item_id) as grp_key"))
                            ->join('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'si.id')
                            ->join('mr_material_item as i', 'i.matitem_id', 'sid.item_id')
                            ->join('mr_buyer as b', 'b.b_id', 'si.buyer_id')
                            ->join('hr_unit as u', 'u.hr_unit_id', 'si.unit_id')
                            ->join('mr_order_entry as o', 'o.order_id', 'sid.order_id')
                            ->where('si.unit_id', $unit);

            $issueQuery = $issueQuery->whereBetween('issue_date', [$startDate, $endDate]);

            if ($category) {
                if ($category != 1) {
                    $issueQuery = $issueQuery->whereIn('i.mcat_id', [2,3]);
                } else {
                    $issueQuery = $issueQuery->where('i.mcat_id', 1);
                }
            }

            if ($item) {
                $issueQuery = $issueQuery->where('i.matitem_id', $item);
            }
            
            $issue = $issueQuery->groupBy('grp_key')->get()->keyBy('grp_key')->toArray();

            $issue = collect($issue)->map(function ($iss) {
                if ($iss->category == 1) {
                    $iss->category = 'Fabric';
                } else {
                    $iss->category = 'Accessories';
                }
                return $iss;
            })->toArray();

            $receiveKeys = array_keys($receive);
            $issueKeys= array_keys($issue);

            $keys = array_merge($receiveKeys, $issueKeys);
            // dd($keys);


            // $data = [];
            foreach ($keys as $key) {
                // $data[$key] = [];
                if (isset($receive[$key])) {
                    $data[$key] = [
                        'unit' => $receive[$key]->hr_unit_short_name,
                        'category' => $receive[$key]->category,
                        'buyer' => $receive[$key]->b_shortname,
                        'order_code' => $receive[$key]->order_code,
                        'item_name' => $receive[$key]->matitem_name,
                        'rcv_qty' => $receive[$key]->qty,
                        'iss_qty' => 0,
                    ];
                }
                if (isset($issue[$key])) {
                    $data[$key] = [
                        'unit' => $issue[$key]->hr_unit_short_name,
                        'category' => $issue[$key]->category,
                        'buyer' => $issue[$key]->b_shortname,
                        'order_code' => $issue[$key]->order_code,
                        'item_name' => $issue[$key]->matitem_name,
                        'rcv_qty' => isset($data[$key]['rcv_qty']) ? $data[$key]['rcv_qty'] : 0,
                        'iss_qty' => $issue[$key]->qty,
                    ];
                }
            }
            // dd($data);

            $serial = 1;
            foreach ($data as $key => $item) {
                $data[$key]['serial'] = $serial;
                $data[$key]['opening'] = $data[$key]['opening'] ?? 0;
                $data[$key]['closing'] = ($data[$key]['opening'] + $data[$key]['rcv_qty'] ?? 0) - ($data[$key]['iss_qty'] ?? 0);

                $serial++;
            }

            // dd($data);

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Buyer', 'key' => 'buyer', ],
                ['name' => 'Order', 'key' => 'order_code', ],
                ['name' => 'Item Name', 'key' => 'item_name', ],
            ];

            if (in_array($request->report_type, [1,2])) {
                $columns[] = ['name' => 'Opening', 'key' => 'opening', ];
            }

            $columns[] = ['name' => 'Receive Qty.', 'key' => 'rcv_qty', ];
            $columns[] = ['name' => 'Issue Qty.', 'key' => 'iss_qty', ];
            $columns[] = ['name' => 'Closing Balance', 'key' => 'closing', ];

            if ($request->has('action')) {
                $heading = [];

                return Excel::download(new ErpStockReport(
                    $data, 
                    [
                        'title' => $title,
                        'report_type' => $request->report_type,
                        'type' => $type,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'category' => $category,
                        'item' => $item
                    ]
                ), "erp-$type-report-of-$unit_name-receive-issue-transaction.xlsx");
            }

            $page = $request->has('page') ? $request->page : 1;
            $perPage = 14;
            if ($request->has('per_page')) $perPage = $request->per_page;
            
            $offset = max(0, ($page - 1) * $perPage);
            $resultArray = array_slice($data, $offset, $perPage);
            $paginator = new LengthAwarePaginator($resultArray, count($data), $perPage, $page);
            $paginator->setPath(url()->current());
            $paginator->appends(['per_page' => $perPage]);

            $data = [
                'data' => extract_paginated_response($paginator->toArray()),
                'columns' => $columns, 
                'summery' => ['title' => $title]
            ];

            return response()->json($data);
        } catch (Exception $exception) {
            return response()->json(['type' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    /**
     * Category Parser function
     *
     * @param integer $category
     * @return string
     */
    private function _categoryParser(int $category)
    {
        switch ($category) {
            case 1:
                return 'Fabric';
            case 2:
                return 'Accessories';
            default:
                return false;
        }
    }
}
