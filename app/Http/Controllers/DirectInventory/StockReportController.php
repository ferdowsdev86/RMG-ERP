<?php

namespace App\Http\Controllers\DirectInventory;

use Carbon\Carbon;
use App\Models\Hr\Unit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
        
        $openingStocks = $openingStocksQuery->where('cb.closing_date', $closingDay->format('Y-m-d'))->get()->keyBy('stock_id');
                     
        $openingStockIds = $openingStocks->pluck('stock_id')->toArray();

        $openingStocks = $openingStocks->toArray();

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
                                ->where('m.unit_id', $unit)
                                ->get()->keyBy('stock_id')->toArray();
        }
    
        if ($type == 'machinary') {
            $issueDetails = DB::table('st_dir_issue_details as d')
                                ->select('d.stock_id', 'd.item_name', 'd.issue_qty', 's.model', 's.type', 's.uom', DB::raw("CONCAT_WS('-', d.item_name, s.model, s.type, s.uom) AS search_string"))
                                ->leftJoin('st_dir_machinary_stock as s', 's.id', 'd.stock_id')
                                ->leftJoin('st_dir_issue as m', 'm.id', 'd.issue_id')
                                ->whereIn('d.stock_id', $openingStockIds)
                                ->where('d.stock_type', $stockType)
                                ->whereBetween('m.issue_date', [$start, $end])
                                ->where('m.unit_id', $unit)
                                ->get()->keyBy('stock_id')->toArray();
        }

        if ($type == 'stationary') {
            $issueDetails = DB::table('st_dir_issue_details as d')
                                ->select('d.stock_id', 'd.item_name', 'd.issue_qty', 's.uom', DB::raw("CONCAT_WS('-', d.item_name, s.uom) AS search_string"))
                                ->leftJoin('st_dir_stationary_stock as s', 's.id', 'd.stock_id')
                                ->leftJoin('st_dir_issue as m', 'm.id', 'd.issue_id')
                                ->whereIn('d.stock_id', $openingStockIds)
                                ->where('d.stock_type', $stockType)
                                ->whereBetween('m.issue_date', [$start, $end])
                                ->where('m.unit_id', $unit)
                                ->get()->keyBy('stock_id')->toArray();
        }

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
                            ->whereBetween('r.receive_date', [$start, $end])
                            ->get()->keyBy('stock_id')->toArray();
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
                            ->whereBetween('r.receive_date', [$start, $end])
                            ->get()->keyBy('stock_id')->toArray();
        }

        if ($type == 'stationary') {
            $receives = DB::table("st_dir_stationary_rcv as r")
                            ->select('r.item_name', 's.category', 's.id as stock_id', 'r.quantity as rcv_qty', 's.uom', DB::raw("CONCAT_WS('-', r.item_name, s.category, s.uom) AS search_string"))
                            ->join("st_dir_stationary_stock as s", "s.item_name", "r.item_name")
                            ->whereColumn('s.category', 'r.category')
                            ->whereColumn('s.hr_unit_id', 'r.hr_unit_id')
                            ->whereColumn('s.uom', 'r.uom')
                            ->whereBetween('r.receive_date', [$start, $end])
                            ->get()->keyBy('stock_id')->toArray();
        }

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
}
