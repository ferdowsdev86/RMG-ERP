<?php

namespace App\Http\Controllers\DirectInventory;

use Carbon\Carbon;
use App\Models\Hr\Unit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Exports\StoreInventory\DirectStore\ReceiveIssueTransactionReport;

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = [
                'types' => [
                    [ 'label' => 'Material', 'value' => 'material' ],
                    [ 'label' => 'Machinary', 'value' => 'machinary' ],
                    [ 'label' => 'Stationary', 'value' => 'stationary' ],
                ],
                'units' => collect(unit_by_id())->whereIn('hr_unit_id',auth()->user()->unit_permissions())->map(function ($u) { return ['label'=>$u['hr_unit_short_name'], 'value' => $u['hr_unit_id']]; })->values()->all(),
                'current_date' => date('Y-m')
            ];

            $data['html'] = '<div></div>';
            return view('store_inventory.direct_report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function show(Request $request)
    {
        $unit = $request->unit;
        $type = $request->type;
        $category = $request->category;
        $item = $request->item;
        $search = $request->has('search') ? $request->search : '';
        $thisMonthStartDate = Carbon::now()->startOfMonth();
        $thisMonthEndDate = Carbon::now()->endOfMonth();
        $lastMonthStartDate = $thisMonthStartDate->subDay()->startOfMonth();
        $lastMonthEndDate = $thisMonthStartDate->subDay()->endOfMonth();

        $date = Carbon::parse($request->store_month . "-01");
        $unit_name = unit_by_id()->toArray()[$unit]['hr_unit_short_name'];
        $monthName = $date->format('F');
        $start = $date->startOfMonth()->format('Y-m-d');
        $end = $date->endOfMonth()->format('Y-m-d');

        $closingDay = $date->startOfMonth()->subDay();

        $title = "Monthly " . Str::of($type)->ucfirst() . " Stock Report of " . $unit_name;

        // findout opening balance
        $openingStocksQuery = DB::table('st_dir_closing_balance as cb')
                                ->where('cb.type', $type);

        if ($type == 'material') {
            $openingStocksQuery = $openingStocksQuery->select('cb.stock_id', 's.item_name', 'c.mcat_name as category', 'b.b_shortname', 's.mr_style_no', 's.clr_name', 's.art_name', 's.mr_order_no', 's.mr_po_no', 's.size', 's.shade', 's.unit_price', 's.stock_qty', DB::raw("CONCAT_WS('-', s.item_name, c.mcat_name, b.b_shortname, s.mr_style_no, s.clr_name, s.art_name, s.mr_order_no, s.mr_po_no, s.size, s.shade) as search_string"));
            $openingStocksQuery = $openingStocksQuery->leftJoin('st_dir_material_stocks as s', 's.id', 'cb.stock_id')->where('s.hr_unit_id', $unit)
                                                    ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_id');

            $openingStocksQuery = $openingStocksQuery->join('mr_material_category as c', 'c.mcat_id', 's.category');

            $stockType = 'App\\Models\\StoreInventory\\StoreDirectMatetialStock';
            $receiveTbl = 'st_dir_material_rcv';
            $stockTbl = 'st_dir_material_stocks';

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Item Name', 'key' => 'item', ],
                ['name' => 'Buyer', 'key' => 'buyer', ],
                ['name' => 'Style', 'key' => 'style', ],
                ['name' => 'Color', 'key' => 'color', ],
                ['name' => 'Article', 'key' => 'article', ],
                ['name' => 'Order', 'key' => 'order', ],
                ['name' => 'PO', 'key' => 'po', ],
                ['name' => 'Size', 'key' => 'size', ],
                ['name' => 'Shade', 'key' => 'shade', ],
                ['name' => 'Unit Price', 'key' => 'unit_price', ],
                ['name' => 'Openning Balance', 'key' => 'opening', ],
                ['name' => 'Receive', 'key' => 'receive', ],
                ['name' => 'Issue', 'key' => 'issue', ],
                ['name' => 'Closing Balance', 'key' => 'closing', ]
            ];
        }

        if ($type == 'machinary') {
            $openingStocksQuery = $openingStocksQuery->select('cb.stock_id', 's.item_name', 's.category', 's.model', 's.type', 's.uom', 's.stock_qty', DB::raw("CONCAT_WS('-', s.item_name, s.category, s.model, s.type, s.uom) AS search_string"));
            $openingStocksQuery = $openingStocksQuery->leftJoin('st_dir_machinary_stock as s', 's.id', 'cb.stock_id')->where('s.hr_unit_id', $unit);

            $stockType = 'App\\Models\\StoreInventory\\StoreDirectMachinaryStock';
            $receiveTbl = 'st_dir_machinary_rcv';
            $stockTbl = 'st_dir_machinary_stock';

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Item Name', 'key' => 'item', ],
                ['name' => 'Model', 'key' => 'model', ],
                ['name' => 'Type', 'key' => 'type', ],
                ['name' => 'UOM', 'key' => 'uom', ],
                ['name' => 'Openning Balance', 'key' => 'opening', ],
                ['name' => 'Receive', 'key' => 'receive', ],
                ['name' => 'Issue', 'key' => 'issue', ],
                ['name' => 'Closing Balance', 'key' => 'closing', ]
            ];
        }

        if ($type == 'stationary') {
            $openingStocksQuery = $openingStocksQuery->select('cb.stock_id', 's.item_name', 's.category', 's.uom', 's.stock_qty', DB::raw("CONCAT_WS('-', s.item_name, s.category, s.uom) AS search_string"));
            $openingStocksQuery = $openingStocksQuery->leftJoin('st_dir_stationary_stock as s', 's.id', 'cb.stock_id')->where('s.hr_unit_id', $unit);

            $stockType = 'App\\Models\\StoreInventory\\StoreDirectStationaryStock';
            $receiveTbl = 'st_dir_stationary_rcv';
            $stockTbl = 'st_dir_stationary_stock';

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Item Name', 'key' => 'item', ],
                ['name' => 'UOM', 'key' => 'uom', ],
                ['name' => 'Openning Balance', 'key' => 'opening', ],
                ['name' => 'Receive', 'key' => 'receive', ],
                ['name' => 'Issue', 'key' => 'issue', ],
                ['name' => 'Closing Balance', 'key' => 'closing', ]
            ];
        }
        
        if ($category) {
            $openingStocksQuery = $openingStocksQuery->where('s.category', $category);
        }

        if ($item) {
            $openingStocksQuery = $openingStocksQuery->where('s.item_name', $item);
        }

        $openingStocks = $openingStocksQuery->where('cb.closing_date', $closingDay->format('Y-m-d'))->get()->keyBy('stock_id');
                     
        $openingStockIds = $openingStocks->pluck('stock_id')->toArray();

        $openingStocks = $openingStocks->toArray();

        // issue
        if ($type == 'material') {
            $issueDetails = DB::table('st_dir_issue_details as d')
                                ->select('d.stock_id', 'd.item_name', 'd.issue_qty', 'c.mcat_name as category', 'b.b_shortname', 's.mr_style_no', 's.clr_name', 's.art_name', 's.mr_order_no', 's.mr_po_no', 's.size', 's.shade', 's.unit_price', DB::raw("CONCAT_WS('-', d.item_name, c.mcat_name, b.b_shortname, s.mr_style_no, s.clr_name, s.art_name, s.mr_order_no, s.mr_po_no, s.size, s.shade) as search_string"))
                                ->leftJoin('st_dir_material_stocks as s', 's.id', 'd.stock_id')
                                ->leftJoin('st_dir_issue as m', 'm.id', 'd.issue_id')
                                ->leftJoin('mr_material_category as c', 'c.mcat_id', 's.category')
                                ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_id')
                                ->whereIn('d.stock_id', $openingStockIds)
                                ->where('d.stock_type', $stockType)
                                ->whereBetween('m.issue_date', [$start, $end])
                                ->where('m.unit_id', $unit);
        }
    
        if ($type == 'machinary') {
            $issueDetails = DB::table('st_dir_issue_details as d')
                                ->select('d.stock_id', 'd.item_name', 'd.issue_qty', 's.model', 's.type', 's.uom', DB::raw("CONCAT_WS('-', d.item_name, s.model, s.type, s.uom) AS search_string"))
                                ->leftJoin('st_dir_machinary_stock as s', 's.id', 'd.stock_id')
                                ->leftJoin('st_dir_issue as m', 'm.id', 'd.issue_id')
                                ->whereIn('d.stock_id', $openingStockIds)
                                ->where('d.stock_type', $stockType)
                                ->whereBetween('m.issue_date', [$start, $end])
                                ->where('m.unit_id', $unit);
        }

        if ($type == 'stationary') {
            $issueDetails = DB::table('st_dir_issue_details as d')
                                ->select('d.stock_id', 'd.item_name', 'd.issue_qty', 's.uom', DB::raw("CONCAT_WS('-', d.item_name, s.uom) AS search_string"))
                                ->leftJoin('st_dir_stationary_stock as s', 's.id', 'd.stock_id')
                                ->leftJoin('st_dir_issue as m', 'm.id', 'd.issue_id')
                                ->whereIn('d.stock_id', $openingStockIds)
                                ->where('d.stock_type', $stockType)
                                ->whereBetween('m.issue_date', [$start, $end])
                                ->where('m.unit_id', $unit);
        }

        if ($category) {
            $issueDetails = $issueDetails->where('s.category', $category);
        }
        
        if ($item) {
            $issueDetails = $issueDetails->where('s.item_name', $item);
        }

        $issueDetails = $issueDetails->get()->keyBy('stock_id')->toArray();

        // receive
        if ($type == 'material') {
            $receives = DB::table("st_dir_material_rcv as r")
                            ->select('r.item_name', 's.id as stock_id', 'r.quantity as rcv_qty', 'c.mcat_name as category', 'b.b_shortname', 's.mr_style_no', 's.clr_name', 's.art_name', 's.mr_order_no', 's.mr_po_no', 's.size', 's.shade', 's.unit_price', DB::raw("CONCAT_WS('-', r.item_name, c.mcat_name, b.b_shortname, s.mr_style_no, s.clr_name, s.art_name, s.mr_order_no, s.mr_po_no, s.size, s.shade) AS search_string"))
                            ->leftJoin("st_dir_material_stocks as s", "s.item_name", "r.item_name")
                            ->leftJoin('mr_material_category as c', 'c.mcat_id', 's.category')
                            ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_id')
                            ->whereColumn('s.category', 'r.category')
                            ->whereColumn('s.hr_unit_id', 'r.hr_unit_id')
                            ->whereColumn('s.mr_buyer_id', 'r.mr_buyer_id')
                            ->whereColumn('s.mr_style_no', 'r.mr_style_no')
                            ->whereColumn('s.clr_name', 'r.clr_name')
                            ->whereColumn('s.art_name', 'r.art_name')
                            ->whereColumn('s.mr_order_no', 'r.mr_order_no')
                            ->whereColumn('s.mr_po_no', 'r.mr_po_no')
                            ->whereColumn('s.size', 'r.size')
                            ->whereColumn('s.shade', 'r.shade')
                            ->whereColumn('s.unit_price', 'r.unit_price')
                            ->whereBetween('r.receive_date', [$start, $end]);
        }

        if ($type == 'machinary') {
            $receives = DB::table("st_dir_machinary_rcv as r")
                            ->select('r.item_name', 's.id as stock_id', 'r.quantity as rcv_qty', 's.model', 's.type', 's.uom', DB::raw("CONCAT_WS('-', r.item_name, s.model, s.type, s.uom) AS search_string"))
                            ->join("st_dir_machinary_stock as s", "s.item_name", "r.item_name")
                            ->whereColumn('s.category', 'r.category')
                            ->whereColumn('s.hr_unit_id', 'r.hr_unit_id')
                            ->whereColumn('s.model', 'r.model')
                            ->whereColumn('s.type', 'r.type')
                            ->whereColumn('s.uom', 'r.uom')
                            ->whereBetween('r.receive_date', [$start, $end]);
        }

        if ($type == 'stationary') {
            $receives = DB::table("st_dir_stationary_rcv as r")
                            ->select('r.item_name', 's.category', 's.id as stock_id', 'r.quantity as rcv_qty', 's.uom', DB::raw("CONCAT_WS('-', r.item_name, s.category, s.uom) AS search_string"))
                            ->join("st_dir_stationary_stock as s", "s.item_name", "r.item_name")
                            ->whereColumn('s.category', 'r.category')
                            ->whereColumn('s.hr_unit_id', 'r.hr_unit_id')
                            ->whereColumn('s.uom', 'r.uom')
                            ->whereBetween('r.receive_date', [$start, $end]);
        }

        if ($category) {
            $receives = $receives->where('s.category', $category);
        }
        
        if ($item) {
            $receives = $receives->where('s.item_name', $item);
        }

        $receives = $receives->get()->keyBy('stock_id')->toArray();

        $stockIds = [];
        collect($openingStocks)->map(function($v, $k) use (&$stockIds) {
            if (!in_array($k, $stockIds)) {
                $stockIds[] = $k;
            }
        });
        collect($issueDetails)->map(function($v, $k) use (&$stockIds) {
            if (!in_array($k, $stockIds)) {
                $stockIds[] = $k;
            }
        });
        collect($receives)->map(function($v, $k) use (&$stockIds) {
            if (!in_array($k, $stockIds)) {
                $stockIds[] = $k;
            }
        });

        $rows = [];

        collect($stockIds)->map(function($stockId, $k) use (&$rows, $openingStocks, $receives, $issueDetails, $type) {
            $row = [];
            if (isset($openingStocks[$stockId])) {
                $row['item'] = $openingStocks[$stockId]->item_name;
                $row['category'] = $openingStocks[$stockId]->category;

                if ($type == 'material') {
                    $row['buyer'] = $openingStocks[$stockId]->b_shortname;
                    $row['style'] = $openingStocks[$stockId]->mr_style_no;
                    $row['color'] = $openingStocks[$stockId]->clr_name;
                    $row['article'] = $openingStocks[$stockId]->art_name;
                    $row['order'] = $openingStocks[$stockId]->mr_order_no;
                    $row['po'] = $openingStocks[$stockId]->mr_po_no;
                    $row['size'] = $openingStocks[$stockId]->size;
                    $row['shade'] = $openingStocks[$stockId]->shade;
                    $row['unit_price'] = $openingStocks[$stockId]->unit_price;
                } 

                if ($type == 'machinary') {
                    $row['type'] = $openingStocks[$stockId]->type;
                    $row['model'] = $openingStocks[$stockId]->model;
                    $row['uom'] = $openingStocks[$stockId]->uom;
                }

                if ($type == 'stationary') {
                    $row['uom'] = $openingStocks[$stockId]->uom;
                }

                $row['search_string'] = $openingStocks[$stockId]->search_string;
            } else if (isset($receives[$stockId])) {
                $row['item'] = $receives[$stockId]->item_name;
                $row['category'] = '';//$receives[$stockId]->category;
                
                if ($type == 'material') {
                    $row['buyer'] = $receives[$stockId]->b_shortname;
                    $row['style'] = $receives[$stockId]->mr_style_no;
                    $row['color'] = $receives[$stockId]->clr_name;
                    $row['article'] = $receives[$stockId]->art_name;
                    $row['order'] = $receives[$stockId]->mr_order_no;
                    $row['po'] = $receives[$stockId]->mr_po_no;
                    $row['size'] = $receives[$stockId]->size;
                    $row['shade'] = $receives[$stockId]->shade;
                    $row['unit_price'] = $receives[$stockId]->unit_price;
                } 

                if ($type == 'machinary') {
                    $row['type'] = $receives[$stockId]->type;
                    $row['model'] = $receives[$stockId]->model;
                    $row['uom'] = $receives[$stockId]->uom;
                }

                if ($type == 'stationary') {
                    $row['uom'] = $receives[$stockId]->uom;
                }
                
                $row['search_string'] = $receives[$stockId]->search_string;
            } else if (isset($issueDetails[$stockId])) {
                $row['item'] = $issueDetails[$stockId]->item_name;
                $row['category'] = '';//$issueDetails[$stockId]->category;
                
                if ($type == 'material') {
                    $row['buyer'] = $issueDetails[$stockId]->b_shortname;
                    $row['style'] = $issueDetails[$stockId]->mr_style_no;
                    $row['color'] = $issueDetails[$stockId]->clr_name;
                    $row['article'] = $issueDetails[$stockId]->art_name;
                    $row['order'] = $issueDetails[$stockId]->mr_order_no;
                    $row['po'] = $issueDetails[$stockId]->mr_po_no;
                    $row['size'] = $issueDetails[$stockId]->size;
                    $row['shade'] = $issueDetails[$stockId]->shade;
                    $row['unit_price'] = $issueDetails[$stockId]->unit_price;
                } 

                if ($type == 'machinary') {
                    $row['type'] = $issueDetails[$stockId]->type;
                    $row['model'] = $issueDetails[$stockId]->model;
                    $row['uom'] = $issueDetails[$stockId]->uom;
                }
                
                if ($type == 'stationary') {
                    $row['uom'] = $issueDetails[$stockId]->uom;
                }
                
                $row['search_string'] = $issueDetails[$stockId]->search_string;
            } else {
                $row['item'] = '-';

                if ($type == 'material') {
                    $row['buyer'] = '-';
                    $row['style'] = '-';
                    $row['color'] = '-';
                    $row['article'] = '-';
                    $row['order'] = '-';
                    $row['po'] = '-';
                    $row['size'] = '-';
                    $row['shade'] = '-';
                    $row['unit_price'] = '-';
                } 

                if ($type == 'machinary') {
                    $row['type'] = '-';
                    $row['model'] = '-';
                    $row['uom'] = '-';
                }

                if ($type == 'stationary') {
                    $row['uom'] = '-';
                }
            }

            $row['opening'] = intval($openingStocks[$stockId]->stock_qty ?? 0);
            $row['receive'] = intval($receives[$stockId]->rcv_qty ?? 0);
            $row['issue'] = intval($issueDetails[$stockId]->issue_qty ?? 0);
            $row['closing'] = $row['opening'] + $row['receive'] - $row['issue'];

            array_push($rows, $row);
        });

        $rows = collect($rows)->filter(function($row) use ($search) {
            return strlen($search) > 0 ? strstr($row['search_string'], $search) : true;
        });
        $r = 0;
        $rows = $rows->map(function($row) use (&$r) {
            $r++;
            $row['serial'] = $r;

            return $row;
        });

        if ($rows->count() == 0) {
            return response()->json(['message' => 'No Data Found.']);
        }

        if ($request->has('action')) {
            if ($type == 'material') {
                $exportedFilePath = (new FastExcel($rows))->export("direct-$type-report-of-$unit_name-for-$monthName.xlsx", function ($row) {
                    $returnable = [
                        'Serial' => $row['serial'],
                        'Category' => $row['category'],
                        'Item Name' => $row['item'],
                        'Buyer' => $row['buyer'],
                        'Style' => $row['style'],
                        'Color' => $row['color'],
                        'Article' => $row['article'],
                        'Order' => $row['order'],
                        'PO' => $row['po'],
                        'Size' => $row['size'],
                        'Shade' => $row['shade'],
                        'Unit Price' => $row['unit_price'],
                        'Opening Balance' => $row['opening'],
                        'Receive' => $row['receive'],
                        'Issue' => $row['issue'],
                        'Closing Balance' => $row['closing']
                    ];
            
                    return $returnable;
                });
            }
            
            if ($type == 'machinary') {
                $exportedFilePath = (new FastExcel($rows))->export("direct-$type-report-of-$unit_name-for-$monthName.xlsx", function ($row) {
                    $returnable = [
                        'Serial' => $row['serial'],
                        'Category' => $row['category'],
                        'Item Name' => $row['item'],
                        'Type' => $row['type'],
                        'Model' => $row['model'],
                        'Uom' => $row['uom'],
                        'Opening Balance' => $row['opening'],
                        'Receive' => $row['receive'],
                        'Issue' => $row['issue'],
                        'Closing Balance' => $row['closing']
                    ];

                    return $returnable;
                });
            }
            
            if ($type == 'stationary') {
                $exportedFilePath = (new FastExcel($rows))->export("direct-$type-report-of-$unit_name-for-$monthName.xlsx", function ($row) {
                    $returnable = [
                        'Serial' => $row['serial'],
                        'Category' => $row['category'],
                        'Item Name' => $row['item'],
                        'Uom' => $row['uom'],
                        'Opening Balance' => $row['opening'],
                        'Receive' => $row['receive'],
                        'Issue' => $row['issue'],
                        'Closing Balance' => $row['closing']
                    ];

                    return $returnable;
                });
            }

            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];

            return response()->json(['download' => config('app.url') . '/' . $fileName]);
        }

        $page = $request->has('page') ? $request->page : 1;
        $rows = $rows->toArray();
        $perPage = 10;

        if ($request->has('per_page')) $perPage = $request->per_page;
        
        $offset = max(0, ($page - 1) * $perPage);
        $resultArray = array_slice($rows, $offset, $perPage);
        $paginator = new LengthAwarePaginator($resultArray, count($rows), $perPage, $page);
        $paginator->setPath(url()->current());
        $paginator->appends(['per_page' => $perPage]);

        $data = [
            'data' => extract_paginated_response($paginator->toArray()),
            'columns' => $columns, 
            'summery' => ['title' => $title]
        ];

        return response()->json($data);
    }

    public function getReceiveNIssueTransaction(Request $request)
    {
        try {
            $dateString = '01-06-2023';
            $dateTime = date_create($dateString);
            $data = [
                'types' => [
                    [ 'label' => 'Material', 'value' => 'material' ],
                    [ 'label' => 'Machinary', 'value' => 'machinary' ],
                    [ 'label' => 'Stationary', 'value' => 'stationary' ],
                ],
                'units' => collect(unit_by_id())->whereIn('hr_unit_id',auth()->user()->unit_permissions())->map(function ($u) { return ['label'=>$u['hr_unit_short_name'], 'value' => $u['hr_unit_id']]; })->values()->all(),
                'start_date' => $dateTime->format('Y-m-d'),
                'end_date' => date('Y-m-d'),
                'current_date' => date('Y-m-d')
            ];

            $data['html'] = '<div></div>';

            return view('store_inventory.receive_n_issue_transaction_report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }


    public function postReceiveNIssueTransaction(Request $request)
    {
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

        $title = Str::of($type)->ucfirst() . " Receive/ Issue Transaction Report of " . $unit_name;

        switch($type) {
            case 'material':
                $query = DB::table("st_dir_material_rcv as r")->select('b.b_shortname', 'r.item_name', 'r.category', 'r.mr_order_no', DB::raw("CONCAT_WS('-', b_shortname, item_name, mr_order_no) as grp_key"), DB::raw('SUM(r.quantity) as quantity'))
                                ->join('mr_buyer as b', 'b.b_id', 'r.mr_buyer_id');

                $columns = [
                    ['name' => 'Serial', 'key' => 'serial', ],
                    ['name' => 'Category', 'key' => 'category', ],
                    ['name' => 'Buyer', 'key' => 'buyer', ],
                    ['name' => 'Order', 'key' => 'order_code', ],
                    ['name' => 'Item Name', 'key' => 'item_name', ],
                    ['name' => 'Receive Qty.', 'key' => 'rcv_qty', ],
                    ['name' => 'Issue Qty.', 'key' => 'iss_qty', ],
                    ['name' => 'Closing Balance', 'key' => 'closing', ]
                ];

                break;
            case 'machinary':
                $query = DB::table("st_dir_machinary_rcv as r")->select('r.category', 'r.item_name', 'r.model', 'r.type', DB::raw("CONCAT_WS('-', item_name) as grp_key"), DB::raw('SUM(r.quantity) as quantity'));

                $columns = [
                    ['name' => 'Serial', 'key' => 'serial', ],
                    ['name' => 'Category', 'key' => 'category', ],
                    ['name' => 'Model', 'key' => 'model', ],
                    ['name' => 'Type', 'key' => 'type', ],
                    ['name' => 'Item Name', 'key' => 'item_name', ],
                    ['name' => 'Receive Qty.', 'key' => 'rcv_qty', ],
                    ['name' => 'Issue Qty.', 'key' => 'iss_qty', ],
                    ['name' => 'Closing Balance', 'key' => 'closing', ]
                ];

                break;
            case 'stationary':
                $query = DB::table("st_dir_stationary_rcv as r")->select('r.category', 'r.item_name', DB::raw("CONCAT_WS('-', item_name) as grp_key"), DB::raw('SUM(r.quantity) as quantity'));

                $columns = [
                    ['name' => 'Serial', 'key' => 'serial', ],
                    ['name' => 'Category', 'key' => 'category', ],
                    ['name' => 'Item Name', 'key' => 'item_name', ],
                    ['name' => 'Receive Qty.', 'key' => 'rcv_qty', ],
                    ['name' => 'Issue Qty.', 'key' => 'iss_qty', ],
                    ['name' => 'Closing Balance', 'key' => 'closing', ]
                ];

                break;
        }

        $query = $query->where('hr_unit_id', $unit);

        if ($category) {
            $query = $query->where('category', $category);
        }

        if ($item) {
            $query = $query->where('item_name', $item);
        }

        $query = $query->whereBetween('receive_date', [$startDate, $endDate]);

        $query = $query->groupBy('grp_key');

        $receives = $query->get()->toArray();

        $receives = collect($receives)->map(function($rcv) {
            $rcv->grp_key = strtolower(str_replace(["\n", ' ', '', "'", '"'], '', $rcv->grp_key));

            return $rcv;
        })->keyBy('grp_key');

        // dd($receives);

        $rcvKeys = array_keys($receives->toArray());

        DB::enableQueryLog();
        $issueQuery = DB::table("st_dir_issue as i")
            ->join("st_dir_issue_details as d", 'd.issue_id', 'i.id');
        
        switch($type) {
            case 'material':
                $issueQuery = $issueQuery->select('b.b_shortname', 'o.order_code', 'd.item_name', 'i.type', DB::raw("CONCAT_WS('-', b_shortname, item_name, order_code) as grp_key"), DB::raw('SUM(d.issue_qty) as quantity'))
                                        ->where('stock_type', 'LIKE', '%StoreDirectMatetialStock')
                                        // ->whereIn('type', [1, 2])
                                        ->join('mr_buyer as b', 'b.b_id', 'i.buyer_id')
                                        ->join('mr_order_entry as o', 'o.order_id', 'i.order_id');
                
                if ($category) {
                    $issueQuery = $issueQuery->where('i.type', $category);
                }

                break;
            case 'machinary':
                $issueQuery = $issueQuery->select('d.item_name', DB::raw("CONCAT_WS('-', item_name) as grp_key"), DB::raw('SUM(issue_qty) as quantity'))
                                ->where('stock_type', 'LIKE', '%StoreDirectMachinaryStock')->where('type', 4);

                break;
            case 'stationary':
                $issueQuery = $issueQuery->select('d.item_name', DB::raw("CONCAT_WS('-', item_name) as grp_key"), DB::raw('SUM(issue_qty) as quantity'))
                                ->where('stock_type', 'LINE', '%StoreDirectStationaryStock')->where('type', 3);

                break;
        }

        $issueQuery = $issueQuery->whereBetween('i.issue_date', [$startDate, $endDate]);

        $issueQuery = $issueQuery->where('i.unit_id', $unit);

        if ($item) {
            $issueQuery = $issueQuery->where('d.item_name', $item);
        }

        $issueQuery = $issueQuery->groupBy('grp_key');
        $issues = $issueQuery->get()->toArray();
        
        $issues = collect($issues)->map(function($iss) {
            $iss->grp_key = strtolower(str_replace(["\n", ' ', '', "'", '"'], '', $iss->grp_key));

            return $iss;
        })->keyBy('grp_key');
        // dd($issues);
        
        $issKeys = array_keys($issues->toArray());
        
        $keys = array_merge($rcvKeys, $issKeys);

        $rows = [];
        foreach($keys as $key) {
            if (isset($receives[$key])) {
                switch($type) {
                    case 'material':
                        $rows[$key]['category'] = $this->_rcvCategoryParser($receives[$key]->category);
                        $rows[$key]['buyer'] = $receives[$key]->b_shortname;
                        $rows[$key]['order_code'] = $receives[$key]->mr_order_no;
                        break;
                    case 'machinary':
                        $rows[$key]['category'] = $receives[$key]->category;
                        $rows[$key]['model'] = $receives[$key]->model;
                        $rows[$key]['type'] = $receives[$key]->type;
                        break;
                    case 'stationary':
                        $rows[$key]['category'] = $receives[$key]->category;
                        break;
                }
                
                $rows[$key]['item_name'] = $receives[$key]->item_name;
                $rows[$key]['rcv_qty'] = intval($receives[$key]->quantity);
                $rows[$key]['iss_qty'] = 0;
                $rows[$key]['closing'] = $rows[$key]['rcv_qty'] - $rows[$key]['iss_qty'];
            } else if (isset($issues[$key])) {
                switch($type) {
                    case 'material':
                        $rows[$key]['category'] = $this->_issCategoryParser($issues[$key]->type);
                        $rows[$key]['buyer'] = $issues[$key]->b_shortname;
                        $rows[$key]['order_code'] = $issues[$key]->order_code;
                        break;
                    case 'machinary':
                        $rows[$key]['category'] = 'machinary';
                        $rows[$key]['model'] = '';
                        $rows[$key]['type'] = '';
                        break;
                    case 'stationary':
                        $rows[$key]['category'] = 'stationary';
                        break;
                }

                $rows[$key]['item_name'] = $issues[$key]->item_name;
                $rows[$key]['rcv_qty'] = 0;
                $rows[$key]['iss_qty'] = intval($issues[$key]->quantity);
                $rows[$key]['closing'] = $rows[$key]['rcv_qty'] - $rows[$key]['iss_qty'];
            }
        }
        // dd($rows);

        $_rows = [];
        collect($rows)->map(function ($row) use (&$_rows) {
            // dd($row);
            $_rows[] = $row;
        });
        
        $r = 0;
        $_rows = collect($_rows)->map(function($row) use (&$r) {
            $r++;
            $row['serial'] = $r;

            return $row;
        })->toArray();

        if ($request->has('action')) {
            $heading = [];

            return Excel::download(new ReceiveIssueTransactionReport(
                $_rows, 
                [
                    'title' => $title,
                    'report_type' => $request->report_type,
                    'type' => $type,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'category' => $category,
                    'item' => $item
                ]
            ), "direct-$type-report-of-$unit_name-receive-issue-transaction.xlsx");
        }

        $page = $request->has('page') ? $request->page : 1;
        $perPage = 10;

        if ($request->has('per_page')) $perPage = $request->per_page;
        
        $offset = max(0, ($page - 1) * $perPage);
        $resultArray = array_slice($_rows, $offset, $perPage);
        $paginator = new LengthAwarePaginator($resultArray, count($_rows), $perPage, $page);
        $paginator->setPath(url()->current());
        $paginator->appends(['per_page' => $perPage]);

        $data = [
            'data' => extract_paginated_response($paginator->toArray()),
            'columns' => $columns, 
            'summery' => ['title' => $title]
        ];

        return response()->json($data);
    }

    /**
     * Received item category parser function
     *
     * @param int $categoryId
     * @return string
     */
    private function _rcvCategoryParser($categoryId)
    {
        $returnable = '';
        switch($categoryId) {
            case 1: 
                $returnable = 'Fabric';
                break;
            case 2:
                $returnable = 'Accessories';
                break;
        }

        return $returnable;
    }

    /**
     * Issued item category function
     *
     * @param int $categoryId
     * @return string
     */
    private function _issCategoryParser($categoryId)
    {
        $returnable = '';
        switch($categoryId) {
            case 1: 
                $returnable = 'Fabric';
                break;
            case 2:
                $returnable = 'Accessories';
                break;
            case 3:
                $returnable = 'Stationary';
                break;
            case 4:
                $returnable = 'Machinary';
                break;
        }

        return $returnable;
    }
}
