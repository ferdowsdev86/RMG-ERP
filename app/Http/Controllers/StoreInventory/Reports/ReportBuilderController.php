<?php

namespace App\Http\Controllers\StoreInventory\Reports;

use App\Exceptions\UserDisplayableException;
use App\Exports\BillReceive\ReportBuilderExport;
use App\Exports\StoreInventory\DailyFabricDeliveryToCuttingExport;
use App\Exports\StoreInventory\FabricInventoryNInspectionStatusExport;
use App\Exports\StoreInventory\InternalTransferReportExport;
use App\Http\Controllers\Controller;
use App\Http\Controllers\StoreInventory\GateIn2InventoryController;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Hr\Unit;
use App\Models\Merch\McatItem;
use App\Models\Merch\OrderBomCostingBooking;
use App\Models\Merch\Supplier;
use App\Models\Production\PrChallanMaster;
use App\Models\StoreInventory\FabricColor;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\GateIn;
use App\Models\StoreInventory\Headcut as HeadcutModel;
use App\Models\StoreInventory\Headcut as StoreInventoryHeadcut;
use App\Models\StoreInventory\InspectionResult;
use App\Notifications\Merch\NotifyWithEmail;
use App\Packages\ActivityLog\RollActivityLog;
use App\Services\StoreInventory\DailyClosingService;
use App\Services\StoreInventory\HeadCut;
use App\Services\StoreInventory\MonthlyTransactionService;
use App\Services\StoreInventory\RollReceiveService;
use App\Services\StoreInventory\StoreService;
use App\User;
use Carbon\Carbon;
use Excel, PDF;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpParser\Node\Expr\Cast\Object_;
use Symfony\Component\CssSelector\Parser\Shortcut\EmptyStringParser;

class ReportBuilderController extends Controller
{
    protected $storeService;

    protected $fabricTransactionService;

    public function __construct(StoreService $storeService, MonthlyTransactionService $fabricTransactionService)
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
        $this->storeService = $storeService;
        $this->fabricTransactionService = $fabricTransactionService;
    }


    public function index(Request $request)
    {
        // $data['lastSegment']    = request()->segment(count(request()->segments()));
        // $data['input']          = $request->all();
        // $data['unitList']  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        // $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
        //     return collect($buyer)->only(['b_id', 'b_name']);
        // })->values();
        // $data['styles'] = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
        // $data['orders'] = DB::table('mr_order_entry')
        //     ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
        //     ->select('order_id', 'order_code')
        //     ->get();
        // $data['items'] = DB::table('mr_cat_item')
        //     ->select('id', 'item_name')
        //     ->get();
        // $data['colors'] = material_color_by_id();
        // // $data['articles'] = article_by_id();
        // // $data['uoms'] = uom_by_id();
        // // $data['shades'] = thread_shade_by_id();
        // $data['texs'] = thread_tex_by_id();
        // // $data['tapes'] = tape_color_by_id();
        // $data['sizes'] = size_by_id();
        // $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
        return view('store_inventory.reports.index');
    }

    public function attributes(Request $request)
    {
        $result['type'] = 'error';
        try {
            $data['lastSegment']    = request()->segment(count(request()->segments()));
            $data['input']          = $request->all();
            $data['unitList']  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
                return collect($buyer)->only(['b_id', 'b_name']);
            })->values();
            $data['styles'] = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
            $data['orders'] = DB::table('mr_order_entry')
                ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->select('order_id', 'order_code')
                ->get();
            $data['items'] = DB::table('mr_cat_item')
                ->select('id', 'item_name')
                ->get();
            $data['colors'] = material_color_by_id();
            $data['warehouses'] = warehouse_by_id();
            $data['warehouses_by_unit'] = collect(warehouse_by_id())->groupBy('unit_id');
            $data['floors'] = collect(floor_by_id())->groupBy('hr_floor_unit_id')->filter(function ($item, $idx) {
                if (in_array($idx, [1, 2, 3])) {
                    return $item;  // ← This returns the whole group, not true/false
                }

                return false;
            });
            // dd(collect(warehouse_by_id())->groupBy('unit_id'));
            $data['bins'] = bin_by_id();
            // $data['articles'] = article_by_id();
            // $data['uoms'] = uom_by_id();
            // $data['shades'] = thread_shade_by_id();
            $data['texs'] = thread_tex_by_id();
            // $data['tapes'] = tape_color_by_id();
            $data['sizes'] = size_by_id();
            $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function getColorByChallan(Request $request)
    {
        try {
            if (!$request->has('gate_in_id')) {
                throw new UserDisplayableException('Challan no required!');
            }

            $clrs = DB::table("mbm_store_inventory.fabric_colors as f")
                ->join('mr_material_color as c', 'f.pm_clr_id', 'c.clr_id')
                ->select(DB::raw("CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as label"), "pm_clr_id as value")
                ->where('gi_id', $request->gate_in_id)
                ->distinct()
                ->get();

            if ($clrs->count() == 0) {
                throw new UserDisplayableException('No color found!');
            }

            return response()->json($clrs);
        } catch (UserDisplayableException $ex) {
            return response()->json(['message' => $ex->getMessage()], 400);
        }
    }

    public function getArtByClrChallan(Request $request)
    {
        try {
            if (!$request->has('gate_in_id')) {
                throw new UserDisplayableException('Challan no required!');
            } elseif (!$request->has('clr_id')) {
                throw new UserDisplayableException('Color no required!');
            }

            $arts = DB::table("mbm_store_inventory.fabric_colors as fc")
                ->leftJoin('mr_article as art', 'art.id', 'fc.art_id')
                ->select('art.art_name as label', 'art.id as value')
                ->where('fc.gi_id', $request->gate_in_id)
                ->where('fc.pm_clr_id', $request->clr_id)
                ->distinct()
                ->get();

            return response()->json($arts);
        } catch (UserDisplayableException $ex) {
            return response()->json(['message' => $ex->getMessage()], 400);
        }
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        try {
            if ($input['report_type'] == 'four_point_inspection') {
                $bills = $this->four_point_inspection_report($input);
                $result['data']     = $bills['report'];
                $result['summary']  = $bills['summary'];
                $result['date']     = Carbon::parse($bills['date'])->format('Y-m-d');
                $result['results']  = $bills['results'];
                $result['first_inspection_date']  = $bills['first_inspection_date'];
                $result['styles']  = $bills['styles'];
                $result['composition'] = $bills['composition'];
                $result['construction'] = $bills['construction'];
                $result['color_wise_roll_count'] = $bills['color_wise_roll_count'] ?? null;
                $result['color_wise_yds'] = $bills['color_wise_yds'] ?? null;
                // $result['report_type'] = $request->clr_id ? 'color-wise' : 'challan-wise';
                $urldata = http_build_query($input) . "\n";

                $result['input']    = $input;
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'fabric_inspection') {
                $data = $this->fabric_inspection($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'order_status') {
                $data = $this->order_status($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'challan_monitoring') {
                $data = $this->challan_monitoring_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'accessories_status') {
                $data = $this->accessories_status_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'booking_report') {
                $from_date = $input['from_date'] ?? null;
                $to_date   = $input['to_date'] ?? null;
                $units     = $input['unit'] ?? null;
                $order_id  = $input['order_id'] ?? null;

                if (!$order_id && !$units && (!$from_date || !$to_date)) {
                    return [
                        'type' => 'error',
                        'message' => 'Select order or unit or complete date range'
                    ];
                }
                $data = $this->booking_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'erp_issue') {
                if (!empty($input['category']) && $input['category'] == 1) {
                    $data = $this->fabric_issue_report($input);
                } else {
                    $data = $this->erp_issue_report($input);
                }
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'fabric_delivery_report') {
                $data = $this->fabric_delivery_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'updated_roll_details') {
                $data = $this->updated_roll_details_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'erp_stock') {
                $data = $this->erpStock($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            } elseif ($input['report_type'] == 'erp_received') {
                $data = $this->storeService->receivedReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'erp_issue_received') {
                $data = $this->erp_issue_received_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'warehouse_fabric_summary') {
                $data = $this->warehouse_fabric_summary($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'fabric_inventory_n_inspection_status') {
                $data = $this->_fabric_inventory_n_inspection_status($request);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder/data?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    return Excel::download(
                        new FabricInventoryNInspectionStatusExport($data),
                        'fabric_inventory_and_inspection_status.xlsx'
                    );
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'internal_transfer_report_summary') {
                $data = $this->_internal_transfer_report_summary($request);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder/data?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    return Excel::download(
                        new InternalTransferReportExport($data),
                        'internal_transfer_report.xlsx'
                    );
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'daily_fabric_delivery_to_cutting') {
                $unit = unit_by_id()[$request->unit[0]];
                $data = $this->_dailyFabricDeliveryToCutting($request);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder/data?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    return Excel::download(
                        new DailyFabricDeliveryToCuttingExport($data,
                            [
                                'unit_name' => $unit['hr_unit_name'],
                                'from_date' => $request->from_date,
                                'to_date' => $request->to_date,
                            ]
                        ),
                        'daily_fabric_delivery_to_cutting.xlsx'
                    );
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'headcut_report') {
                $data = $this->_headCutReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                // if (isset($input['export']) && $input['export'] == 'excel') {
                //     $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                //     $filename .= '.xlsx';
                //     return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                // }
                return response()->json($result);
            } elseif ($input['report_type'] == 'hourly_headcut_report') {
                $data = $this->_hourlyHeadcutReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                // if (isset($input['export']) && $input['export'] == 'excel') {
                //     $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                //     $filename .= '.xlsx';
                //     return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                // }
                return response()->json($result);
            } elseif ($input['report_type'] == 'fabric_current_inventory') {
                $data = $this->fabric_current_inventory($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'fabric_return') {
                $data = $this->fabric_return($input);
                $result['data']     = $data;
                $result['total_qty']     = number_format(collect($data)->sum('return_qty'),2,'.','');
                $result['total_qty_mtr']     = number_format(collect($data)->sum('return_qty') * 0.9144,2,'.','');
                $result['mtr_qty']     = number_format(collect($data)->sum('inv_mtr'),2,'.','');
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'erp_return') {
                $data = $this->erpReturn($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'direct_issue') {
                $data = $this->direct_issue_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'direct_received') {
                $data = $this->direct_received_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'initial_inventory') {
                $data = $this->initial_inventroy_report($input);
                // dd($data['IE00356433']);
                $result['data']  = $data;
                $result['total_count']  = $data->count() ?? 0;
                $result['input'] = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                // if (isset($input['export']) && $input['export'] == 'excel') {
                //     $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                //     $filename .= '.xlsx';
                //     return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                // }

                return response()->json($result);
            } elseif ($input['report_type'] == 'challan_received') {
                $data = $this->challan_received_report($input, 1);
                $dataAcc = $this->challan_received_report($input, 2);
                $result['data']['fab']  = collect($data['all'])->groupBy('challan_no')->map(function ($q, $key) {
                    return [
                        'challan_no' => $key,
                        'items' => $q,
                        'visible' => false,
                    ];
                })->values()->all();
                $result['data']['fabCount']  = $data['count'];
                $result['data']['acc']  = collect($dataAcc['all'])->groupBy('challan_no')->map(function ($q, $key) {
                    return [
                        'challan_no' => $key,
                        'items' => $q,
                        'visible' => false,
                    ];
                })->values()->all();
                $result['data']['accCount']  = $dataAcc['count'];
                $result['total_count']  = [$data['count'], $dataAcc['count']];
                $result['input'] = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                // if (isset($input['export']) && $input['export'] == 'excel') {
                //     $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                //     $filename .= '.xlsx';
                //     return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                // }

                return response()->json($result);
            } elseif ($input['report_type'] == 'fabric_reconcilition_report') {

                $urldata = http_build_query($input) . "\n";
                // $input['columns']  = collect($input['columns'])->sortBy('sl');

                $result['input']    = $input;

                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (request()->type == 'as_of') {
                    $result['data'] = $this->fabricTransactionService->getMonthlyFabricTransactionAsOf(request()->unit, request()->to_date, request()->orders, MonthlyTransactionService::REPORT_TYPE_AUDIT);

                    return response()->json($result, 200);
                }
                if (request()->type == 'date_range') {
                    $result['data'] = $this->fabricTransactionService->getMonthlyFabricTransactionByDateRange(request()->unit, request()->from_date, request()->to_date, request()->orders, MonthlyTransactionService::REPORT_TYPE_AUDIT);

                    return response()->json($result, 200);
                }
            } elseif ($input['report_type'] == 'fabric_transaction_report') {
                $urldata = http_build_query($input) . "\n";
                // $input['columns']  = collect($input['columns'])->sortBy('sl');

                $result['input']    = $input;

                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (request()->type == 'as_of') {
                    $result['data'] = $this->fabricTransactionService->getMonthlyFabricTransactionAsOf(request()->unit, request()->to_date, request()->orders, MonthlyTransactionService::REPORT_TYPE_STORE);

                    return response()->json($result, 200);
                }
                if (request()->type == 'date_range') {
                    $result['data'] = $this->fabricTransactionService->getMonthlyFabricTransactionByDateRange(request()->unit, request()->from_date, request()->to_date, request()->orders, MonthlyTransactionService::REPORT_TYPE_STORE);

                    return response()->json($result, 200);
                }
            }


            $urldata = http_build_query($input) . "\n";
            $input['columns']  = collect($input['columns'])->sortBy('sl');

            $result['input']    = $input;

            $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                $filename .= '.xlsx';

                return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
            }
        } catch (Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }

        return response()->json($result);
    }

    private function _fabric_inventory_n_inspection_status(Request $request)
    {
        $orderIdExpr = DB::raw("COALESCE(NULLIF(f.order_id, 0), f.gi_order_id)");
        $buyerIdExpr = DB::raw("COALESCE(NULLIF(o.mr_buyer_b_id, 0), g.mr_buyer_b_id)");
        $warehouseIdExpr = DB::raw("COALESCE(NULLIF(f.warehouse_id, 0), bn.warehouse_id)");
        $ydsExpr = "COALESCE(NULLIF(f.act_yds, 0), f.inv_yds)";

        $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
            ->select(
                DB::raw("COALESCE(NULLIF(i.ref_item, ''), i.item_name) as item"),
                "g.challan_no as challan",
                "b.b_shortname as buyer",
                "s.sup_name as supplier",
                "a.art_name as article",
                "c.clr_name",
                "c.clr_addt_name",
                "g.package",
                "f.roll_no",
                "f.sup_roll_no",
                DB::raw("$ydsExpr as yds"),
                DB::raw("($ydsExpr * 0.9144) as mtr"),
                "f.act_width",
                "bn.name as bin",
                "w.name as warehouse",
                "f.headcut_date",
                DB::raw("CASE WHEN f.is_headcut = 1 THEN 'YES' ELSE 'NO' END as headcut_status"),
                "rr.receive_date",
                "f.unit_id"
            )
            ->join("mbm_store_inventory.gate_in as g", function ($join) {
                $join->on("g.id", "=", "f.gi_id")
                    ->where("g.packing_status", 2);
            })
            ->leftJoin("mbm_store_inventory.roll_receives as rr", function ($join) {
                $join->on("rr.unit_id", "=", "f.unit_id")
                    ->on("rr.roll_no", "=", "f.roll_no")
                    ->where("rr.operation", RollReceiveService::OPERATION_INITIAL_INVENTORY);
            })
            ->leftJoin("mr_cat_item as i", "i.id", "=", "f.item_id")
            ->leftJoin("mr_order_entry as o", "o.order_id", "=", $orderIdExpr)
            ->leftJoin("mr_buyer as b", "b.b_id", "=", $buyerIdExpr)
            ->leftJoin("mr_supplier as s", "s.sup_id", "=", "g.mr_supplier_id")
            ->leftJoin("mr_article as a", "a.id", "=", "f.art_id")
            ->leftJoin("mr_material_color as c", "c.clr_id", "=", "f.aw_clr_id")
            ->leftJoin("mbm_store_inventory.st_bin as bn", "bn.id", "=", "f.bin_id")
            ->leftJoin("mbm_store_inventory.st_warehouse as w", "w.id", "=", $warehouseIdExpr)

            ->when(!empty($request->challans), function ($q) use ($request) {
                is_array($request->challans)
                    ? $q->whereIn("g.id", $request->challans)
                    : $q->where("g.id", $request->challans);
            })

            ->when($request->has('headcut_status') && $request->headcut_status !== null && $request->headcut_status !== '', function ($q) use ($request) {
                $q->where("f.is_headcut", (int) $request->headcut_status);
            })

            ->when(!empty($request->from_date) && !empty($request->to_date), function ($q) use ($request) {
                $q->whereBetween("rr.receive_date", [$request->from_date, $request->to_date]);
            })
            ->when(!empty($request->inv_from_date) && !empty($request->inv_to_date), function ($q) use ($request) {
                $q->whereBetween("f.headcut_date", [$request->inv_from_date, $request->inv_to_date]);
            })
            ->where("f.unit_id", $request->unit[0])
            ->whereIn("f.roll_type", [1, 2, 3])
            ->get();

        $unit = unit_by_id()[$data->first()->unit_id];

        return [
            'summary' => [
                'unit_name' => $unit['hr_unit_name'],
                'unit_address' => $unit['hr_unit_address'],
                'unit_logo' => $unit['hr_unit_logo'],
                'roll_count' => number_format($data->count(), 2, '.', ','),
                'total_yds' => number_format($data->sum('yds'), 2, '.', ','),
            ],
            'details' => $data
        ];
    }

    private function _internal_transfer_report_summary(Request $request)
    {
        // // dd($request->all());
        // $request->unit[0];
        // $request->item;
        // $request->from_date;
        // $request->to_date;

        $fromDate = $request->from_date; // 2026-04-01
        $toDate   = $request->to_date;   // 2026-04-30
        $unitId   = $request->unit[0];   // 2

        $receiveSub = DB::table('mbm_store_inventory.roll_receives as rr')
            ->select(
                'rr.unit_id',
                'rr.roll_no',
                DB::raw('MAX(rr.receive_date) as receive_date')
            )
            ->where('rr.operation', 2)
            ->groupBy('rr.unit_id', 'rr.roll_no');

        $receiveData = DB::table('mbm_production.pr_challan_master as pcm')
            ->selectRaw("
                pcm.challan_no as challan,
                itm.item_name,
                itm.ref_item as item,
                b.b_shortname as buyer,
                pccg.clr_name as color,
                a.art_name as article,
                pcm.challan_date as transfer_date,
                rrcv.receive_date,
                u1.hr_unit_short_name as from_unit,
                u2.hr_unit_short_name as to_unit,
                'receive' as type,
                SUM(pccg.inv_yds) as yds,
                COUNT(DISTINCT pccg.roll_no) as rolls,
                g.challan_no as store_challan,
                g.package
            ")
            ->leftJoin('mbm_production.pr_challan_child_general as pccg', 'pccg.pr_challan_master_id', '=', 'pcm.id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', '=', 'pccg.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', '=', 'f.gi_id')
            ->leftJoin('cuttingedgedb.mr_cat_item as itm', 'itm.id', '=', DB::raw('COALESCE(pccg.mr_cat_item_id, f.item_id)'))
            ->leftJoin('cuttingedgedb.mr_article as a', 'a.id', '=', DB::raw('COALESCE(pccg.art_id, f.art_id)'))
            ->leftJoinSub($receiveSub, 'rrcv', function ($join) {
                $join->on('rrcv.unit_id', '=', 'pcm.to_unit_id')
                    ->on('rrcv.roll_no', '=', 'pccg.roll_no');
            })
            ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', '=', 'pccg.order_id')
            ->leftJoin('cuttingedgedb.mr_buyer as b', 'b.b_id', '=', 'o.mr_buyer_b_id')
            ->leftJoin('cuttingedgedb.hr_unit as u1', 'u1.hr_unit_id', '=', 'pcm.unit_id')
            ->leftJoin('cuttingedgedb.hr_unit as u2', 'u2.hr_unit_id', '=', 'pcm.to_unit_id')
            ->whereBetween('rrcv.receive_date', [$fromDate, $toDate])
            ->where('pcm.challan_type', 3)
            ->where('pcm.rm_garment', 1)
            ->where('pcm.material_type', 1)
            ->whereNull('pcm.os_unit_id')
            ->where('pcm.store_rcv_status', 2)
            ->where('pcm.to_unit_id', $unitId)
            ->groupBy(
                'pcm.id',
                'itm.ref_item',
                'pccg.clr_id',
                'pccg.art_id'
            )
            ->orderBy('rrcv.receive_date')
            ->get();

        $transferData = DB::table('mbm_production.pr_challan_master as pcm')
            ->selectRaw("
                pcm.challan_no as challan,
                itm.item_name,
                itm.ref_item as item,
                b.b_shortname as buyer,
                pccg.clr_name as color,
                a.art_name as article,
                pcm.challan_date as transfer_date,
                rrcv.receive_date,
                'transfer' as type,
                u1.hr_unit_short_name as from_unit,
                u2.hr_unit_short_name as to_unit,
                SUM(pccg.inv_yds) as yds,
                COUNT(DISTINCT pccg.roll_no) as rolls,
                g.challan_no as store_challan,
                g.package
            ")
            ->leftJoin('mbm_production.pr_challan_child_general as pccg', 'pccg.pr_challan_master_id', '=', 'pcm.id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', '=', 'pccg.roll_no')
            ->leftJoin('cuttingedgedb.mr_cat_item as itm', 'itm.id', '=', DB::raw('COALESCE(pccg.mr_cat_item_id, f.item_id)'))
            ->leftJoin('cuttingedgedb.mr_article as a', 'a.id', '=', DB::raw('COALESCE(pccg.art_id, f.art_id)'))
            ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', '=', 'f.gi_id')
            ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', '=', 'pccg.order_id')
            ->leftJoin('cuttingedgedb.mr_buyer as b', 'b.b_id', '=', 'o.mr_buyer_b_id')
            ->leftJoinSub($receiveSub, 'rrcv', function ($join) {
                $join->on('rrcv.unit_id', '=', 'pcm.to_unit_id')
                    ->on('rrcv.roll_no', '=', 'pccg.roll_no');
            })
            ->leftJoin('cuttingedgedb.hr_unit as u1', 'u1.hr_unit_id', '=', 'pcm.unit_id')
            ->leftJoin('cuttingedgedb.hr_unit as u2', 'u2.hr_unit_id', '=', 'pcm.to_unit_id')
            ->whereBetween('pcm.challan_date', [$fromDate, $toDate])
            ->where('pcm.challan_type', 3)
            ->where('pcm.rm_garment', 1)
            ->where('pcm.material_type', 1)
            ->whereNull('pcm.os_unit_id')
            ->whereIn('pcm.store_rcv_status', [1, 2])
            ->where('pcm.unit_id', $unitId)
            ->groupBy(
                'pcm.id',
                'itm.ref_item',
                'pccg.clr_id',
                'pccg.art_id'
            )
            ->orderBy('pcm.challan_date')
            ->get();

        $unit = unit_by_id()[$unitId];

        return [
            'receive' => $receiveData,
            'transfer' => $transferData,
            'summary' => [
                'unit_name' => $unit['hr_unit_name'],
                'unit_address' => $unit['hr_unit_address'],
                'unit_logo' => $unit['hr_unit_logo'],
                'receive_total_rolls' => $receiveData->sum('rolls'),
                'receive_total_yds' => round($receiveData->sum('yds'), 2),

                'transfer_total_rolls' => $transferData->sum('rolls'),
                'transfer_total_yds' => round($transferData->sum('yds'), 2),
            ],
            'details' => $receiveData
                ->merge($transferData)
                // ->sortBy([
                //     ['transfer_date', 'asc'],
                //     ['challan', 'asc'],
                // ])
                ->values(),
        ];

        // return response()->json($response);
    }

    private function _dailyFabricDeliveryToCutting(Request $request)
    {
        // dd($request->all());
        if (empty($request->unit)) {
            throw new UserDisplayableException("Please select an Unit");
        }

        if (empty($request->from_date)) {
            throw new UserDisplayableException("Please set the from date.");
        }

        if (empty($request->to_date)) {
            throw new UserDisplayableException("Please set the to date.");
        }

        $unitId = $request->unit[0];
        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        $rawData = DB::table('mbm_store_inventory.st_issue as iss')
            ->select(
                DB::raw("iss.issue_date as raw_date"),
                DB::raw("DATE_FORMAT(iss.issue_date, '%e-%b-%Y') as formatted_date"),
                DB::raw("COALESCE(hf.hr_floor_name, 'Unknown') as floor"),
                DB::raw("COALESCE(i.ref_item, 'unknown') as item"),
                DB::raw("SUM(ir.qty) as issued_qty"),
                DB::raw("
                    SUM(
                        CASE
                            WHEN isd.approved_consumption IS NOT NULL
                                AND isd.approved_consumption > 0
                            THEN ir.qty / isd.approved_consumption
                            ELSE 0
                        END
                    ) as garment_qty
                ")
            )
            ->join('mbm_store_inventory.st_issue_roll as ir', function ($join) {
                $join->on('ir.issue_id', '=', 'iss.id')
                    ->where('ir.qty', '>', 0);
            })
            ->join('mbm_store_inventory.st_issue_details as isd', 'isd.id', '=', 'ir.issue_details_id')
            ->leftJoin('cuttingedgedb.hr_floor as hf', 'hf.hr_floor_id', '=', 'iss.sewing_floor_id')
            ->leftJoin('cuttingedgedb.mr_cat_item as i', 'i.id', '=', 'isd.item_id')
            ->where('iss.unit_id', $unitId)
            ->whereBetween('iss.issue_date', [$fromDate, $toDate])
            ->when($request->filled('orders'), function ($q) use ($request) {
                $q->whereIn('isd.order_id', $request->orders);
            })
            ->groupBy(
                'iss.issue_date',
                'hf.hr_floor_name',
                'i.ref_item'
            )
            ->orderBy('iss.issue_date')
            ->orderBy('hf.hr_floor_name')
            ->orderBy('i.ref_item')
            ->get();

        // dd($rawData);

        return $this->_processFloorWiseIssueData($rawData, $fromDate, $toDate);
    }

    private function _processFloorWiseIssueData($rawData, string $fromDate, string $toDate): array
    {
        $floorMap = [
            '2nd FLOOR-B' => 'team_1',
            '4th FLOOR-D' => 'team_2',
            '5th FLOOR-H' => 'team_3',
            'Sample'      => 'sample',
        ];

        $itemMap = [
            'fabric'      => 'fabric',
            'pocketing'   => 'pocketing',
            'interlining' => 'interlining',
            'contrast'    => 'contrast',
        ];

        $datePeriod = collect();

        $start = Carbon::parse($fromDate);
        $end = Carbon::parse($toDate);

        while ($start->lte($end)) {
            $datePeriod->push($start->copy());
            $start->addDay();
        }

        $grouped = $rawData->groupBy('raw_date');

        $rows = [];
        $workingDay = 1;

        foreach ($datePeriod as $date) {
            $rawDate = $date->format('Y-m-d');

            $row = [
                'working_day' => $workingDay,
                'raw_date' => $rawDate,
                'date' => $date->format('j-M-Y'),

                'team_1' => [
                    'fabric' => 0,
                    'pocketing' => 0,
                    'interlining' => 0,
                    'contrast' => 0,
                ],
                'team_2' => [
                    'fabric' => 0,
                    'pocketing' => 0,
                    'interlining' => 0,
                    'contrast' => 0,
                ],
                'team_3' => [
                    'fabric' => 0,
                    'pocketing' => 0,
                    'interlining' => 0,
                    'contrast' => 0,
                ],
                'sample' => [
                    'fabric' => 0,
                    'pocketing' => 0,
                    'interlining' => 0,
                    'contrast' => 0,
                ],

                'total_fabric_delivery' => 0,
                'total_pocketing_delivery' => 0,
                'total_lining_delivery' => 0,
                'total_contrast_delivery' => 0,
                'total_qty' => 0,
                'garment_qty' => 0,
                'remarks' => '',
            ];

            foreach ($grouped->get($rawDate, collect()) as $item) {
                $floorKey = $floorMap[$item->floor] ?? null;
                $itemKey = $itemMap[strtolower(trim($item->item))] ?? null;

                if (!$floorKey || !$itemKey) {
                    continue;
                }

                $issuedQty = round((float) $item->issued_qty, 2);
                $garmentQty = round((float) $item->garment_qty, 2);

                $row[$floorKey][$itemKey] += $issuedQty;

                if ($itemKey === 'fabric') {
                    $row['total_fabric_delivery'] += $issuedQty;
                    $row['garment_qty'] += $garmentQty;
                }

                if ($itemKey === 'pocketing') {
                    $row['total_pocketing_delivery'] += $issuedQty;
                }

                if ($itemKey === 'interlining') {
                    $row['total_lining_delivery'] += $issuedQty;
                }

                if ($itemKey === 'contrast') {
                    $row['total_contrast_delivery'] += $issuedQty;
                }
            }

            $row['total_qty'] =
                $row['total_fabric_delivery']
                + $row['total_pocketing_delivery']
                + $row['total_lining_delivery']
                + $row['total_contrast_delivery'];

            $rows[] = $row;
            $workingDay++;
        }

        return $rows;
    }

    public function getHeadcutRollDetails(Request $request)
    {
        try {
            if (!$request->has('fcrs')) {
                throw new UserDisplayableException("Roll information required!");
            }

            $fcrIds = explode(', ', $request->fcrs);

            $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                        ->select(
                            "g.id as gate_in_id",
                            "f.roll_no", 
                            "f.sup_roll_no",
                            DB::raw("COALESCE(o1.order_code, o2.order_code) as order_code"),
                            DB::raw("TRIM(
                                CONCAT(
                                    c.clr_name,
                                    IF(
                                        NULLIF(TRIM(c.clr_addt_name), '') IS NOT NULL,
                                        CONCAT(' | ', c.clr_addt_name),
                                        ''
                                    )
                                )
                            ) AS color"),
                            "a.art_name as article",
                            "i.item_name as item",
                            "f.inv_yds as yds",
                            "g.challan_no as challan",
                            "g.package",
                            "g.receive_date",
                            DB::raw("DATEDIFF(CURDATE(), g.receive_date) AS aging"),
                        )
                        ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "f.gi_id")
                        ->leftJoin("mr_order_entry as o1", "o1.order_id", "f.order_id")
                        ->leftJoin("mr_order_entry as o2", "o2.order_id", "f.gi_order_id")
                        ->leftJoin("mr_material_color as c", "c.clr_id", "f.aw_clr_id")
                        ->leftJoin("mr_article as a", "a.id", "f.art_id")
                        ->leftJoin("mr_cat_item as i", "i.id", "f.item_id")
                        ->whereIn("f.id", explode(', ', $request->fcrs))
                        ->get();

            $gateInIds = $data->pluck("gate_in_id")->unique()->values()->toArray();

            $headcut = HeadcutModel::whereHasFcr($request->fcrs)->get();//->first();
            if ($headcut->count() == 1)
            {
                $headcut = $headcut->first();
            } else {
                $headcut = (Object) [
                    'headcut_date' => implode(', ', $headcut->pluck('headcut_date')->toArray()),
                    'table' => implode(', ', $headcut->pluck('table')->toArray()),
                    'time_slot' => implode(', ', $headcut->pluck('time_slot')->toArray()),
                    'target' => implode(', ', $headcut->pluck('target')->toArray()),
                    'remarks' => implode(', ', null_clean_array($headcut->pluck('remarks')->toArray()))
                ];
            }

            $buyers     = buyer_by_id();           // id => buyer object
            $suppliers  = supplier_by_id();        // id => supplier object
            $articles   = article_by_id();         // id => article object
            $styles     = style_by_id();
            // dd($styles);

            $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();

            $fabrics       = $FPIItems[McatItem::ITEM_FABRIC]       ?? []; // Fabric
            $pocketings    = $FPIItems[McatItem::ITEM_POCKETING]    ?? []; // Pocketing
            $interlinings  = $FPIItems[McatItem::ITEM_INTERLINING]  ?? []; // Interlining

            // $this->items = array_merge($this->fabrics, $this->pocketings, $this->interlinings);

            // Get fabric/pocketing/interlining IDs from controller (cached in constructor)
            $fabrics      = $fabrics;
            $pocketings   = $pocketings;
            $interlinings = $interlinings;

            $packageDetails = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select([
                    DB::raw("
                        CASE 
                            WHEN f.item_id IN (" . implode(',', $fabrics) . ") THEN 'Fabric'
                            WHEN f.item_id IN (" . implode(',', $pocketings) . ") THEN 'Pocketing' 
                            WHEN f.item_id IN (" . implode(',', $interlinings) . ") THEN 'Interlining'
                            ELSE 'Other'
                        END as item_type
                    "),
                    DB::raw("COALESCE(b.b_shortname, '') as buyer_name"),
                    DB::raw("COALESCE(s.stl_no, '') as style_no"),
                    DB::raw("COALESCE(a.art_name, '') as article_name"),
                    'gi.package',

                    DB::raw('COUNT(*) as total_rolls'),
                    DB::raw('SUM(COALESCE(f.act_yds, f.inv_yds, 0)) as total_yards'),

                    DB::raw('SUM(CASE WHEN f.is_headcut = 1 THEN 1 ELSE 0 END) as headcut_rolls'),
                    DB::raw('SUM(CASE WHEN f.is_headcut = 1 THEN COALESCE(f.act_yds, f.inv_yds, 0) ELSE 0 END) as headcut_yards'),
                ])
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'f.gi_id')
                ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'gi.mr_buyer_b_id')
                ->leftJoin('mr_article as a', 'a.id', '=', 'f.art_id')
                ->leftJoin('mr_style as s', function ($join) {
                    $join->on('s.stl_id', '=', DB::raw('COALESCE(
                        (SELECT mr_style_stl_id FROM mr_order_entry WHERE order_id = f.order_id LIMIT 1),
                        (SELECT mr_style_stl_id FROM mr_order_entry WHERE order_id = f.gi_order_id LIMIT 1),
                        0
                    )'));
                })
                ->whereIn('gi.id', $gateInIds)
                ->groupBy('item_type', 'buyer_name', 'style_no', 'article_name', 'gi.package')
                ->get()
                ->map(function ($row) use ($headcut) {
                    // dd($headcut->time_slot, $headcut->target, $headcut->remarks);
                    $achieve = $row->headcut_rolls;
                    $short_excess = $row->total_rolls - $achieve;

                    return [
                        'item'         => $row->item_type,
                        'buyer'        => $row->buyer_name,
                        'style'        => $row->style_no,
                        'article'      => $row->article_name,
                        'package'      => $row->package,

                        'time_slot'    => $headcut->time_slot ?? '',
                        'target'       => $headcut->target ?? 0,
                        'achieve'      => $achieve,
                        'headcut_yds' => round($row->headcut_yards, 2),
                        'short_excess' => $short_excess,
                        'remarks'      => $headcut->remarks ?? '',
                    ];
                });
                
            $summary = [
                'item' => implode(', ', $packageDetails->pluck('item')->unique()->values()->toArray()),
                'buyer' => implode(', ', $packageDetails->pluck('buyer')->unique()->values()->toArray()),
                'style' => implode(', ', $packageDetails->pluck('style')->unique()->values()->toArray()),
                'article' => implode(', ', $packageDetails->pluck('article')->unique()->values()->toArray()),
                'package' => implode(', ', $packageDetails->pluck('package')->unique()->values()->toArray()),
                'time_slot' => implode(', ', $packageDetails->pluck('time_slot')->unique()->values()->toArray()),
                'target' => stristr($headcut->target, ",") 
                    ? $headcut->target 
                    : ($headcut->target != '' ? $packageDetails->sum('target') : '-'),
                'achieve' => $packageDetails->sum('achieve'),
                'headcut_yds' => $packageDetails->sum('headcut_yds'),
                'short_excess' => stristr($headcut->target, ",") 
                    ? '-' 
                    : ($headcut->target != '' ? $packageDetails->sum('achieve') - $packageDetails->sum('target') : '-'),
                'remarks' => implode(', ', $packageDetails->pluck('remarks')->unique()->values()->toArray()),
            ];

            return response()->json([
                'summary' => $summary,
                'details' => $data,
            ]);
        } catch (Exception $exception) {
            return response()->json(["status" => "error", "message" => $exception->getMessage()], 400);
        }
    }

    public function setBulkHeadcutTarget(Request $request)
    {
        DB::beginTransaction();
        try {
            collect($request->all())->map(function ($item) {
                $headcut = StoreInventoryHeadcut::find($item['headcut_id']);
                $headcut->target = $item['target_roll'];

                $headcut->save();
            });

            DB::commit();

            return response()->json([], 204);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function setHeadcutTragetRemarks(Request $request)
    {
        DB::beginTransaction();
        try {
            $fcrIds = explode(', ', $request->fcr_ids);

            DB::table("mbm_store_inventory.fabric_color_rolls")
                ->whereIn("id", $fcrIds)
                ->update(["headcut_remarks" => $request->headcut_remarks]);

            if ($request->headcut_id != -1) {
                $headcut = StoreInventoryHeadcut::find($request->headcut_id);
                $headcut->target = $request->target;
                $headcut->remarks = $request->headcut_remarks;
                $headcut->save();
            } else {
                $headcut = StoreInventoryHeadcut::create([
                    'unit_id' => $request->unit_id,
                    'headcut_date' => $request->headcutdate,
                    'time_slot' => $request->time_slot,
                    'table' => $request->headcut_table,
                    'target' => $request->target,
                    'remarks' => $request->headcut_remarks,
                ]);
            }
            

            DB::commit();

            return response()->json($headcut, 200);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    private function _hourlyHeadcutReport($input)
    {
        $headCutService = new HeadCut();

        return $headCutService->getHeadcutByDateRange();
    }

    private function _headCutReport($input)
    {
        try {
            $buyers    = buyer_by_id();
            $suppliers = supplier_by_id();

            // if ($input['from_date'] == $input['to_date']) {
            //     $input['from_date'] = Carbon::parse($input['from_date'])->subDay();
            //     $input['to_date'] = Carbon::parse($input['to_date'])->addDay();
            // }

            $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'fcr.gi_id')
                ->leftJoin('mr_order_entry as o1', 'o1.order_id', '=', 'fcr.order_id')
                ->leftJoin('mr_order_entry as o2', 'o2.order_id', '=', 'fcr.gi_order_id')
                ->leftJoin('mr_article as a', 'a.id', 'fcr.art_id')
                ->leftJoin('mr_cat_item as i', 'i.id', 'fcr.item_id')
                // ->select([
                //     'gi.id as gate_in',
                //     'gi.challan_no AS challan',
                //     'gi.gate_in_code',
                //     'gi.package',
                //     'gi.receive_date',
                //     DB::raw("CASE 
                //         WHEN fcr.unit_id = 1 THEN 'MBM' 
                //         WHEN fcr.unit_id = 2 THEN 'CEIL' 
                //         WHEN fcr.unit_id = 3 THEN 'AQL' 
                //         ELSE 'Unknown'
                //     END AS unit"),
                //     DB::raw("COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, gi.mr_buyer_b_id) AS buyer_id"),
                //     'gi.mr_supplier_id AS supplier_id',
                //     'fcr.roll_no AS roll',
                //     'fcr.sup_roll_no AS sup_roll',
                //     DB::raw("COALESCE(o1.order_code, o2.order_code) AS order_code"),
                //     'fcr.aw_clr_name AS color',
                //     'fcr.aw_clr_addt_name AS color_add',
                //     'a.art_name AS article',
                //     'i.item_name',
                //     'fcr.headcut_date',
                //     'fcr.cutable_width',
                //     DB::raw("COALESCE(NULLIF(fcr.act_width, 0), fcr.inv_width) AS width"),
                //     DB::raw("COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds) AS qty"),
                //     // Challan Summary (same for all rolls in challan)
                //     DB::raw('COUNT(*) OVER (PARTITION BY gi.id) AS challan_total_rolls'),
                //     DB::raw('SUM(CASE WHEN fcr.is_headcut = 1 && fcr.act_width > 0 THEN 1 ELSE 0 END) OVER (PARTITION BY gi.id) AS challan_headcut_rolls'),
                //     DB::raw('ROUND(
                //         SUM(CASE WHEN fcr.is_headcut = 1 && fcr.act_width > 0 THEN 100.0 ELSE 0 END) OVER (PARTITION BY gi.id) 
                //         / NULLIF(COUNT(*) OVER (PARTITION BY gi.id), 0), 2
                //     ) AS challan_headcut_percentage'),
                //     DB::raw('SUM(COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds)) OVER (PARTITION BY gi.id) AS challan_total_yds'),
                //     DB::raw('SUM(CASE WHEN fcr.is_headcut = 1 THEN COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds) ELSE 0 END) OVER (PARTITION BY gi.id) AS challan_headcut_yds'),
                // ])
                ->select([
                    'gi.id as gate_in',
                    'gi.challan_no AS challan',
                    'gi.gate_in_code',
                    'gi.package',
                    'gi.receive_date',

                    DB::raw("CASE 
                        WHEN fcr.unit_id = 1 THEN 'MBM' 
                        WHEN fcr.unit_id = 2 THEN 'CEIL' 
                        WHEN fcr.unit_id = 3 THEN 'AQL' 
                        WHEN fcr.unit_id = 16 THEN 'GSL'
                        ELSE 'Unknown'
                    END AS unit"),

                    DB::raw("COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, gi.mr_buyer_b_id) AS buyer_id"),
                    'gi.mr_supplier_id AS supplier_id',

                    'fcr.roll_no AS roll',
                    'fcr.sup_roll_no AS sup_roll',
                    DB::raw("COALESCE(o1.order_code, o2.order_code) AS order_code"),
                    'fcr.aw_clr_name AS color',
                    'fcr.aw_clr_addt_name AS color_add',
                    'a.art_name AS article',
                    'i.item_name',
                    'fcr.headcut_date',
                    'fcr.cutable_width',
                    DB::raw("COALESCE(NULLIF(fcr.act_width, 0), fcr.inv_width) AS width"),
                    DB::raw("COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds) AS qty"),

                    // Total rolls in challan
                    DB::raw('COUNT(*) OVER (PARTITION BY gi.id) AS challan_total_rolls'),

                    // Headcut rolls only within selected date range
                    DB::raw('SUM(CASE 
                                WHEN fcr.is_headcut = 1 
                                AND fcr.act_width > 0 
                                AND fcr.headcut_date BETWEEN ? AND ? 
                                THEN 1 ELSE 0 
                            END) OVER (PARTITION BY gi.id) AS challan_headcut_rolls'),

                    // Percentage - same logic, safe division
                    DB::raw('ROUND(
                        100.0 * SUM(CASE 
                            WHEN fcr.is_headcut = 1 
                            AND fcr.act_width > 0 
                            AND fcr.headcut_date BETWEEN ? AND ? 
                            THEN 1 ELSE 0 
                        END) OVER (PARTITION BY gi.id) 
                        / NULLIF(COUNT(*) OVER (PARTITION BY gi.id), 0), 2
                    ) AS challan_headcut_percentage'),

                    // Total yards
                    DB::raw('SUM(COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds)) OVER (PARTITION BY gi.id) AS challan_total_yds'),

                    // Headcut yards (only in date range)
                    DB::raw('SUM(CASE 
                                WHEN fcr.is_headcut = 1 
                                AND fcr.act_width > 0 
                                AND fcr.headcut_date BETWEEN ? AND ? 
                                THEN COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds) 
                                ELSE 0 
                            END) OVER (PARTITION BY gi.id) AS challan_headcut_yds'),
                ])
                // Bind parameters: 6 placeholders = 6 values below
                ->addBinding([
                    $input['from_date'], $input['to_date'],  // for headcut_rolls
                    $input['from_date'], $input['to_date'],  // for percentage
                    $input['from_date'], $input['to_date'],  // for headcut_yds
                ], 'select')
                ->whereIn('fcr.unit_id', $input['unit'])
                // ->where('fcr.is_headcut', true)
                // ->whereBetween('fcr.headcut_date', [$input['from_date'], $input['to_date']])
                ->when(!empty($input['challans']), fn($q) => $q->whereIn('gi.challan_no', (array)$input['challans']))
                ->orderBy('gi.receive_date', 'desc')
                ->orderBy('fcr.roll_no')
                ->get();

            // Final grouped result — clean challan info once per group
            $data = $rolls->groupBy('gate_in')->map(function ($challanRolls) use ($buyers, $suppliers) {
                $first = $challanRolls->first(); // Use first row for shared challan data

                return [
                    'gate_in'                   => $first->gate_in,
                    'challan'                   => $first->challan,
                    'gate_in_code'              => $first->gate_in_code,
                    'package'                   => $first->package,
                    'receive_date'              => $first->receive_date ? Carbon::parse($first->receive_date)->format('d-M-Y') : null,
                    'unit'                      => $first->unit,
                    'buyer'                     => $buyers[$first->buyer_id]->b_name ?? 'Unknown Buyer',
                    'supplier'                  => $suppliers[$first->supplier_id]->sup_name ?? 'Unknown Supplier',

                    // Challan Summary
                    'challan_total_rolls'       => (int) $first->challan_total_rolls,
                    'challan_headcut_rolls'     => (int) $first->challan_headcut_rolls,
                    'challan_headcut_percentage'=> $first->challan_headcut_percentage . '%',
                    'challan_total_yds'         => number_format((float) $first->challan_total_yds, 2),
                    'challan_headcut_yds'       => number_format((float) $first->challan_headcut_yds, 2),

                    // All rolls under this challan
                    'rolls' => $challanRolls->map(function ($item) {
                        return [
                            'roll'          => $item->roll,
                            'sup_roll'      => $item->sup_roll,
                            'order_code'    => $item->order_code,
                            'color'         => $item->color,
                            'color_add'     => $item->color_add,
                            'article'       => $item->article,
                            'item_name'     => $item->item_name,
                            'headcut_date'  => $item->headcut_date ? Carbon::parse($item->headcut_date)->format('d-M-Y') : null,
                            'cutable_width' => $item->cutable_width,
                            'width'         => $item->width,
                            'qty'           => number_format((float) $item->qty, 2),
                        ];
                    })->values(),
                ];
            })->values();

            return $data;
        } catch (Exception $exception) {
            throw new UserDisplayableException('Something Went Wrong! ' . $exception->getMessage());
        }
    }

    public function erpStock($input)
    {
        $styles = style_by_id();
        $query = DB::table("mbm_store_inventory.st_stocks as s")
            ->select(
                "hu.hr_unit_short_name as unit",
                "o.mr_style_stl_id",
                "s.item_id",
                "i.item_name",
                "i.item_code",
                "i.mcat_id",
                "o.order_code as order",
                'o.order_qty',
                "c.clr_name as color",
                "a.art_name as article",
                "by.b_shortname as buyer",
                "s.garment_qty",
                "s.thread_brand",
                "u.measurement_short_name as uom",
                "s.item_type",
                "s.acc_type",
                "s.issued_stock",
                's.order_id',
                's.item_id',
                's.clr_id as gi_clr_id',
                DB::raw('SUM(receive_qty) as receive_qty'),
                DB::raw('SUM(receive_stock) as receive_stock'),
                DB::raw('SUM(qty) as inventory_qty'),
                DB::raw('SUM(stock) as stock_qty'),
                DB::raw('SUM(leftover_qty) as leftover_stock'),
                DB::raw('SUM(issued_qty) as issue_qty'),
                DB::raw('MAX(approved_consumption) as issue_consumption'),
            )
            ->leftJoin("mr_cat_item as i", "i.id", "s.item_id")
            ->leftJoin("mr_order_entry as o", "o.order_id", "s.order_id")
            ->leftJoin("mr_material_color as c", "c.clr_id", "s.clr_id")
            ->leftJoin("mr_article as a", "a.id", "s.art_id")
            ->leftJoin("mr_buyer as by", "by.b_id", "o.mr_buyer_b_id")
            ->leftJoin("uom as u", "u.id", "s.uom_id")
            ->join("hr_unit as hu", "hu.hr_unit_id", "s.unit_id")
            ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                $q->whereIn('s.unit_id', $input['unit']);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
            })
            ->when(isset($input['order']), function ($q) use ($input) {
                $q->where('s.order_id', "=", $input['order']);
            })
            ->when(isset($input['orders']) && count($input['orders']) > 0, function ($q) use ($input) {
                $q->whereIn('s.order_id', $input['orders']);
            })
            ->when(isset($input['category']), function ($q) use ($input) {
                if ($input['category'] == 1) {
                    $q->where('i.mcat_id', "=", 1);
                } elseif ($input['category'] == 2) {
                    $q->where('i.mcat_id', ">", 1);
                }
            })
            ->groupBy('s.order_id', 's.item_id')
            ->get();
        $colors = material_color_by_id();
        $query->transform(function ($item) use ($styles, $colors) {
            $styleId = $item->mr_style_stl_id;
            $item->style = isset($styles[$styleId]) ? $styles[$styleId]['stl_no'] : null;
            $item->color = isset($colors[$item->gi_clr_id])
                        ? trim($colors[$item->gi_clr_id]->clr_name .
                            (!empty($colors[$item->gi_clr_id]->clr_addt_name)
                                ? " ({$colors[$item->gi_clr_id]->clr_addt_name})"
                                : ''
                            )
                        )
                        : '';

            return $item;
        });
        return $query;
    }

    public function challan_received_report($input, $itemType)
    {
        $query = DB::table('mbm_store_inventory.gate_in AS gi')
            ->select(
                'gi.id',
                'gi.mr_cat_id',
                'u.hr_unit_short_name',
                'gi.receive_date',
                'gi.receiver_unit_id',
                'gi.gate_in_code',
                'msu.sup_name',
                'mb.b_shortname',
                'gi.challan_no',
                DB::raw('CASE WHEN gi.direct_status = 0 THEN "Commercial" ELSE "Direct" END AS direct_status'),
                'ms.stl_no',
                'pi.pi_no',
                'bm.lc_number',
                'moe.order_code',
                'moe.order_delivery_date',
                'cf.file_no',
                'mc.clr_name',
                'ma.art_name',
                DB::raw("COALESCE(mci.item_name, 'Fabric') as item_name"),
                'mci.description',
                'gi.package',
                'uom.measurement_short_name as pkg_uom',
                'gid.receive_qty',
                'gid.gate_in_id',
                'gid.clr_id',
                DB::raw('(SELECT ROUND(SUM(sif.inv_yds), 2) FROM mbm_store_inventory.st_inspection_fabric as sif LEFT JOIN mbm_store_inventory.st_inspection_master as sim ON sim.id = sif.inspection_id WHERE sim.gi_id = gi.id AND sif.clr_id = gid.clr_id AND sif.order_id = gid.order_id) as challan_qty'),
                DB::raw('(SELECT COUNT(sif.id) FROM mbm_store_inventory.st_inspection_fabric as sif LEFT JOIN mbm_store_inventory.st_inspection_master as sim ON sim.id = sif.inspection_id WHERE sim.gi_id = gi.id) as roll_count'),
                DB::raw('(SELECT SUM(sad.receive_qty) FROM mbm_store_inventory.st_accessories_details AS sad WHERE sad.gate_in_id = gi.id AND sad.clr_id = gid.clr_id) AS acc_received')
            )
            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'gid.gate_in_id', '=', 'gi.id')
            ->leftJoin('mbmcomm.import_master AS im', 'im.id', '=', 'gi.import_master_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master AS sim', 'sim.gi_id', '=', 'gi.id')
            ->leftJoin('mbmcomm.btb_master AS bm', 'bm.id', '=', 'im.btb_master_id')
            ->leftJoin('mr_order_entry AS moe', 'moe.order_id', '=', 'gid.order_id')
            ->leftJoin('uom', 'uom.id', '=', 'gi.pkg_uom_id')
            ->leftJoin('mr_material_color AS mc', 'mc.clr_id', '=', 'gid.clr_id')
            ->leftJoin('mr_article AS ma', 'ma.id', '=', 'gid.art_id')
            ->leftJoin('cm_file AS cf', 'cf.id', '=', 'bm.file_id')
            ->leftJoin('mr_cat_item AS mci', 'mci.id', '=', 'gid.mr_cat_item_id')
            ->leftJoin('mr_style AS ms', 'ms.stl_id', '=', 'gid.stl_id')
            ->leftJoin('mr_supplier AS msu', 'msu.sup_id', '=', 'gi.mr_supplier_id')
            ->leftJoin('mr_buyer AS mb', 'mb.b_id', '=', 'gi.mr_buyer_b_id')
            ->leftJoin('cm_pi_master AS pi', 'pi.id', '=', 'gid.pi_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'gi.unit_id')
            ->where('gi.mr_cat_id', $itemType)
            ->when(isset($input['challans']), function ($query) use ($input) {
                return $query->where('gi.id', $input['challans']);
            })
            ->when(isset($input['unit']), function ($query) use ($input) {
                return $query->whereIn('gi.receiver_unit_id', $input['unit']);
            });

        if (isset($input['from_date']) && isset($input['to_date'])) {
            $fromDate = $input['from_date'] . ' 00:00:01';
            $toDate = $input['to_date'] . ' 23:59:59';
            $query->whereBetween('gi.created_at', [$fromDate, $toDate]);
        }
        $result['all'] = $query->get();
        $result['count'] = collect($result['all'])->groupBy('id')->count();
        return $result;
    }

    public function accessories_status_report($input)
    {
        $inspection_master = DB::table('mbm_store_inventory.st_inspection_master as m')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
            ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS um', 'm.uom', 'um.id')
            ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
            ->select(
                'm.id',
                'g.challan_no',
                'g.stl_description',
                'g.construction',
                'g.direct_status',
                'g.d_gate_in_master_id',
                'm.width',
                'm.weight',
                'h.hr_unit_short_name',
                'g.inv_no',
                'g.gate_in_code',
                'g.created_at',
                's.stl_no',
                'b.b_shortname',
                'sp.sup_name',
                'm.act_qty as total_yds',
                'um.measurement_short_name as uom',
                'm.package_qty as total_rolls',
                'm.comment',
                'm.inspection_result'
            )
            ->where([['g.id', $input['challans']], ['m.type', 2]])
            ->get();
        $st_accessories_info = DB::table(
            "mbm_store_inventory.st_accessories_inspection as a"
        )
            ->leftJoin(
                "mbm_store_inventory.gate_in_details as gd",
                "a.gi_child_id",
                "gd.id"
            )
            ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "gd.gate_in_id")
            ->leftJoin(
                "mr_order_entry as ord",
                "ord.order_id",
                "gd.order_id"
            )
            ->leftJoin(
                "mr_style as stl",
                "stl.stl_id",
                "ord.mr_style_stl_id"
            )
            ->whereIn('a.inspection_id', $inspection_master->pluck('id'))
            ->select(
                "a.id",
                "a.inspection_id",
                "a.nc_inspection_result as nc_inspection_result_status",
                "a.inspection_result as inspection_result_status",
                "a.acc_code",
                "a.id as st_inspection_id",
                "gd.clr_id",
                "gd.id as gate_in_details_id",
                "g.id as gate_in_id",
                "a.acc_code",
                "a.nc_status",
                "a.inspection_result",
                "a.nc_inspection_result",
                "a.checked_qty",
                "a.one_pt_five_status",
                "gd.receive_qty",
                "gd.order_id",
                "gd.mr_cat_item_id",
                "gd.import_child_pi_qty as pi_qty",
                "g.mr_supplier_id",
                "stl.stl_no",
                "g.mr_buyer_b_id",
                "g.challan_no",
                "ord.mr_style_stl_id",
            )
            ->orderByDesc("st_inspection_id")
            ->get();
        foreach ($inspection_master as $ins_master) {
            $st_acc_info = $st_accessories_info->where('inspection_id', $ins_master->id);
            $ins_master->total_pi_qty = $st_acc_info->sum('pi_qty');
            $ins_master->total_receive_qty = $st_acc_info->sum('receive_qty');
            $ins_master->total_final_qty = $st_acc_info->where('inspection_result', 1)->where('nc_inspection_result', '!=', 1)->sum('receive_qty') +
                $st_acc_info->where('nc_inspection_result', 1)->where('inspection_result', '!=', 1)->sum('receive_qty') +
                $st_acc_info->where('nc_inspection_result', 1)->where('inspection_result', 1)->sum('receive_qty');
        }
        return $inspection_master;
    }

    public function getIssuedRollDetails(Request $request)
    {
        $from_date = !empty($request->from_date) ? $request->from_date: '';
        $to_date = !empty($request->to_date) ? $request->to_date: '';

        try {
            $issued = DB::table('mbm_store_inventory.st_issue_roll as sir')
                ->join('mbm_store_inventory.st_issue as si', 'sir.issue_id', 'si.id')
                ->join('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'si.id')
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'sir.roll_no')
                ->leftJoin('mr_article as a', 'a.id', 'f.art_id')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'f.gi_id', 'g.id')
                ->leftJoin('mr_order_entry as o', 'sid.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_cat_item as i', 'sid.item_id', 'i.id')
                ->leftJoin('hr_as_basic_info as habi', 'habi.as_id', 'si.employee_id')
                ->leftJoin('mbm_store_inventory.st_requisition as sr', 'si.requisition_id', 'sr.id')
                ->leftJoin('mr_buyer as b', 'b.b_id', 'si.buyer_id')
                ->leftJoin('mr_material_color as c', 'c.clr_id', 'sid.clr_id')
                ->leftJoin('users as u1', 'u1.id', 'sr.approve_by')
                ->leftJoin('users as u2', 'u2.id', 'si.created_by')
                ->leftJoin('users as u3', 'u3.id', 'sr.created_by')
                ->select([
                    'sir.roll_no',
                    'f.sup_roll_no',
                    'g.package',
                    DB::raw('COALESCE(sid.shrinkage, f.shrinkage_group) as shrinkage'),
                    DB::raw('COALESCE(sid.width, f.act_width) as width'),
                    DB::raw('COALESCE(sid.shade, f.shade) as shade'),
                    'sir.qty as issued_qty',
                    'sid.order_id',
                    'sid.clr_id',
                    'c.clr_name',
                    'c.clr_addt_name',
                    'sid.item_id',
                    'si.created_at as issue_created_at',
                    'si.issue_date',
                    DB::raw("DATE_FORMAT(si.issue_date,'%d-%b-%y') as _issue_date"),
                    'si.issue_no',
                    'si.type as issue_type',
                    'si.requisition_id',
                    'si.buyer_id',
                    'b.b_shortname',
                    'si.unit_id',
                    'si.employee_id',
                    'si.created_by',
                    'sid.stock',
                    'sid.approved_consumption',
                    'sid.uom_id',
                    'f.id as fcr_id',
                    'si.id as issue_id',
                    'sr.requisition_no',
                    'habi.as_name as employee_name',
                    'u1.name as approved_by',
                    'u2.name as issued_by',
                    'u2.name as requisition_by',
                    's.stl_no',
                    'o.order_code',
                    'o.order_qty',
                    'i.mcat_id', // needed for category filter = 2 (ACCESSORIES),
                    'i.item_name',
                    DB::raw("CASE 
                        WHEN sr.requisition_type = 1 THEN 'Initial' 
                        WHEN sr.requisition_type = 2 THEN 'Bulk'
                        WHEN sr.requisition_type = 3 THEN 'Size Set'
                        WHEN sr.requisition_type = 4 THEN 'FTL'
                        WHEN sr.requisition_type = 5 THEN 'Sample'
                    END as requisition_type"),
                    'a.art_name',
                    DB::raw("CONCAT_WS('-', o.order_id, sid.clr_id, sid.item_id) as oci_key")
                ])
                ->when(isset($from_date) && $from_date != '', function ($q) use ($from_date, $to_date) {
                    return $q->whereBetween('si.issue_date', [$from_date, $to_date]);
                })
                ->when(!empty($request->unit ?? []), fn($q) => $q->whereIn('si.unit_id', $request->unit))
                ->where('si.id', $request->issue_id)
                ->orderBy('si.created_at', 'asc')
                ->get();

            // Step 2: Fetch returned quantities with proper filters (date range + unit)
            $returnedQuery = DB::table('mbm_store_inventory.st_return as ret')
                ->join('mbm_store_inventory.st_return_details as rdet', 'rdet.issue_id', 'ret.id')
                ->selectRaw("
                    jt.roll_no,
                    jt.qty AS returned_qty,
                    rdet.order_id,
                    rdet.clr_id,
                    rdet.item_id,
                    ret.unit_id,
                    CONCAT_WS('-', rdet.order_id, rdet.clr_id, rdet.item_id) as oci_key,
                    ret.issue_date as return_date
                ")
                ->crossJoin(DB::raw("JSON_TABLE(
                    rdet.qty_seg,
                    '$[*]' COLUMNS (
                        roll_no VARCHAR(50) PATH '$.roll_no',
                        qty DECIMAL(10,3) PATH '$.qty'
                    )
                ) AS jt"));

            // Apply date range filter on return date (misnamed as issue_date in st_return)
            if (isset($from_date) && $from_date != '' && isset($to_date)) {
                $returnedQuery->whereBetween('ret.issue_date', [$from_date, $to_date]);
            }

            // Apply unit filter if provided (same as issues)
            if (!empty($request->unit ?? [])) {
                $returnedQuery->whereIn('ret.unit_id', $request->unit);
            }

            $returned = collect($returnedQuery->orderBy('ret.created_at', 'ASC')->get());

            // Group returned quantities same way
            $returnedByRollOci = $returned->groupBy(['oci_key']);

            // Group issued quantities: roll_no → order_id → clr_id → item_id → total issued
            $issuedByRollOci = $issued->groupBy(['oci_key'])->map(function ($itemIssue, $key) use ($returnedByRollOci) {
                if (isset($returnedByRollOci[$key])) {
                    $return = $returnedByRollOci[$key]->keyBy('roll_no');

                    return $itemIssue->keyBy('roll_no')->map(function ($issRoll, $issKey) use ($return) {
                        if (isset($return[$issKey])) {
                            $returnRoll = $return[$issKey];

                            $issRoll->issued_qty = $issRoll->issued_qty - $returnRoll->returned_qty;

                            if ($issRoll->issued_qty > 0) {
                                return $issRoll;   
                            } else {
                                return false;
                            }
                        }
                    })->filter();
                } else {
                    return $itemIssue;
                }
                
            })->filter(function ($item) {
                return $item->count() > 0;
            })->values();
                // ->map(fn($group) => $group->sum('issued_qty'));

            $data = $issuedByRollOci->first()->keyBy('roll_no');
            $firstRec = $data->first();
            $returningData = [];
            $returningData['header'] = [
                'title' => 'Issue Roll Details',
                'issue_no' => $firstRec->issue_no,
                'issue_date' => $firstRec->issue_date,
            ];
            $returningData['summary'] = [
                'order' => $firstRec->order_code,
                'style' => $firstRec->stl_no,
                'item' => $firstRec->item_name,
                'buyer' => $firstRec->b_shortname,
                'color' => $firstRec->clr_name . (strlen($firstRec->clr_addt_name) > 0 ? ' | ' . $firstRec->clr_addt_name : ''),
                'category' => $firstRec->requisition_type,
                'article' => $firstRec->art_name,
                'order_qty' => $firstRec->order_qty,
                'consumption' => $firstRec->approved_consumption,
            ];
            $returningData['data'] = $data->values();
            $returningData['total'] = [
                'roll_count' => $returningData['data']->count(),
                'total' => $returningData['data']->sum('issued_qty'),
            ];
            $returningData['signature'] = [
                'requisition_by' => $firstRec->requisition_by,
                'approved_by' => $firstRec->approved_by,
                'received_by' => $firstRec->employee_name,
                'issued_by' => $firstRec->issued_by,
            ];

            return $returningData;
           
        } catch (Exception $exception) {
            return response()->json(["status" => "error", "message" => $exception->getMessage()], 400);
        }
    }

    private function _getActualReturnRolls($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date']: '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date']: '';

        // Fetch ALL issued rolls with full details and filters applied
        $issued = DB::table('mbm_store_inventory.st_issue_roll as sir')
            ->join('mbm_store_inventory.st_issue as si', 'sir.issue_id', 'si.id')
            ->join('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'si.id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'sir.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'f.gi_id', '=', 'gi.id')
            ->leftJoin('mr_article as a', 'a.id', 'f.art_id')
            ->leftJoin('mr_order_entry as o', 'sid.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_cat_item as i', 'sid.item_id', 'i.id')
            ->leftJoin('hr_as_basic_info as habi', 'habi.as_id', 'si.employee_id')
            ->leftJoin('mbm_store_inventory.st_requisition as sr', 'si.requisition_id', 'sr.id')
            ->leftJoin('hr_floor as flr', 'flr.hr_floor_id', 'si.sewing_floor_id')
            ->select([
                'sir.roll_no',
                'sir.qty as issued_qty',
                'sid.order_id',
                'sid.clr_id',
                'sid.item_id',
                'si.created_at as issue_created_at',
                'si.issue_date',
                DB::raw("DATE_FORMAT(si.issue_date,'%d-%b-%y') as _issue_date"),
                'si.issue_no',
                'si.type as issue_type',
                'si.requisition_id',
                'si.buyer_id',
                'si.unit_id',
                'si.employee_id',
                'si.created_by',
                'sid.stock',
                'sid.approved_consumption',
                'sid.uom_id',
                'f.id as fcr_id',
                'si.id as issue_id',
                'sr.requisition_no',
                'habi.as_name as employee_name',
                's.stl_no',
                'o.order_code',
                'o.order_qty',
                'i.mcat_id', // needed for category filter = 2 (ACCESSORIES),
                DB::raw("CASE 
                    WHEN sr.requisition_type = 1 THEN 'Initial' 
                    WHEN sr.requisition_type = 2 THEN 'Bulk'
                    WHEN sr.requisition_type = 3 THEN 'Size Set'
                    WHEN sr.requisition_type = 4 THEN 'FTL'
                    WHEN sr.requisition_type = 5 THEN 'Sample'
                END as requisition_type"),
                'a.art_name',
                DB::raw("CASE WHEN si.sewing_floor_id IS NOT NULL THEN flr.hr_floor_name ELSE '-' END as floor"),
                // 'flr.hr_floor_name as floor',
                DB::raw("CONCAT_WS('-', o.order_id, sid.clr_id, sid.item_id) as oci_key")
            ])
            ->when(isset($from_date) && $from_date != '', function ($q) use ($from_date, $to_date) {
                return $q->whereBetween('si.issue_date', [$from_date, $to_date]);
            })
            ->when(!empty($input['unit'] ?? []), fn($q) => $q->whereIn('si.unit_id', $input['unit']))
            ->when(isset($input['unit']) && in_array(2,$input['unit']), function($q) {
                $q->where("f.checked", 1);
            })
            ->where('gi.packing_status', 2)
            ->when(!empty($input['floors'] ?? []), fn($q) => $q->whereIn('si.sewing_floor_id', $input['floors']))
            ->when(!empty($input['requisition_type'] ?? ''), fn($q) => $q->where('sr.requisition_type', $input['requisition_type']))
            ->when(!empty($input['buyers'] ?? []), fn($q) => $q->whereIn('si.buyer_id', $input['buyers']))
            ->when(!empty($input['styles'] ?? []), fn($q) => $q->whereIn('o.mr_style_stl_id', $input['styles']))
            ->when(!empty($input['orders'] ?? []), fn($q) => $q->whereIn('sid.order_id', $input['orders']))
            ->when(!empty($input['items'] ?? []), fn($q) => $q->whereIn('sid.item_id', $input['items']))
            // ->where('sir.roll_no', 25120016027)
            ->groupBy('sir.roll_no', 'sir.issue_id', 'sir.qty')
            ->orderBy('si.created_at', 'asc')
            ->get();

        // dump($issued);

        // Fetch returned quantities with proper filters (date range + unit)
        $returnedQuery = DB::table('mbm_store_inventory.st_return as ret')
            ->join('mbm_store_inventory.st_return_details as rdet', 'rdet.issue_id', 'ret.id')
            ->selectRaw("
                jt.roll_no,
                jt.qty AS returned_qty,
                rdet.order_id,
                rdet.clr_id,
                rdet.item_id,
                ret.unit_id,
                CONCAT_WS('-', rdet.order_id, rdet.clr_id, rdet.item_id) as oci_key,
                ret.issue_date as return_date
            ")
            ->crossJoin(DB::raw("JSON_TABLE(
                rdet.qty_seg,
                '$[*]' COLUMNS (
                    roll_no VARCHAR(50) PATH '$.roll_no',
                    qty DECIMAL(10,3) PATH '$.qty'
                )
            ) AS jt"));

        // Apply date range filter on return date (misnamed as issue_date in st_return)
        if (isset($from_date) && $from_date != '' && isset($to_date)) {
            $returnedQuery->whereBetween('ret.issue_date', [$from_date, $to_date]);
        }

        // Apply unit filter if provided (same as issues)
        if (!empty($input['unit'] ?? [])) {
            $returnedQuery->whereIn('ret.unit_id', $input['unit']);
        }

        $returned = collect($returnedQuery->orderBy('ret.created_at', 'ASC')->get());

        // dd($returnedQuery->get());
        // dd($returned);

        // Group returned quantities same way
        $returnedByRollOci = $returned->groupBy(['oci_key']);

        // Group issued quantities: roll_no → order_id → clr_id → item_id → total issued
        // dd($issued->groupBy(['oci_key']));
        $issuedByRollOci = $issued->groupBy(['oci_key'])->map(function ($itemIssue, $key) use ($returnedByRollOci) {
            if (isset($returnedByRollOci[$key])) {
                $return = $returnedByRollOci[$key]->groupBy('roll_no');
                // dd($return, $returnedByRollOci[$key], $returnedByRollOci[$key]->keyBy('roll_no'));

                $issue = $itemIssue->groupBy('roll_no');

                return $issue->map(function ($issRollObj, $roll) use ($return) {
                    if (!isset($return[$roll])) {
                        $issueRoll = $issRollObj->first();
                        $issueRoll->issued_qty = $issRollObj->sum('issued_qty');

                        return $issueRoll;
                    } else {
                        if (($issRollObj->sum('issued_qty') - $return[$roll]->sum('returned_qty') ?? 0) > 0) {
                            $issueRoll = $issRollObj->first();
                            $issueRoll->issued_qty = $issRollObj->sum('issued_qty') - $return[$roll]->sum('returned_qty');

                            return $issueRoll;
                        } else {
                            return false;
                        }
                    }                    
                })->filter();
            } else {
                return $itemIssue;
            }
            
        })->filter(function ($item) {
            // dd($item);
            return $item->count() > 0;
        })->values();
    }

    public function fabric_issue_report($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date']: '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date']: '';

        // Fetch ALL issued rolls with full details and filters applied
        $issued = DB::table('mbm_store_inventory.st_issue_roll as sir')
            ->join('mbm_store_inventory.st_issue as si', 'sir.issue_id', 'si.id')
            ->join('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'si.id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'sir.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'f.gi_id', '=', 'gi.id')
            ->leftJoin('mr_article as a', 'a.id', 'f.art_id')
            ->leftJoin('mr_order_entry as o', 'sid.order_id', 'o.order_id')
            ->leftJoin('mr_order_entry as ro', 'ro.order_id', 'si.ref_order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_cat_item as i', 'sid.item_id', 'i.id')
            ->leftJoin('hr_as_basic_info as habi', 'habi.as_id', 'si.employee_id')
            ->leftJoin('mbm_store_inventory.st_requisition as sr', 'si.requisition_id', 'sr.id')
            ->leftJoin('hr_floor as flr', 'flr.hr_floor_id', 'si.sewing_floor_id')
            ->select([
                'sir.roll_no',
                'sir.qty as issued_qty',
                'sid.order_id',
                'sid.clr_id',
                'sid.item_id',
                'si.created_at as issue_created_at',
                'si.issue_date',
                DB::raw("DATE_FORMAT(si.issue_date,'%d-%b-%y') as _issue_date"),
                'si.issue_no',
                'si.type as issue_type',
                'si.requisition_id',
                'si.buyer_id',
                'si.unit_id',
                'si.employee_id',
                'si.created_by',
                'sid.stock',
                'sid.approved_consumption',
                'sid.uom_id',
                'f.id as fcr_id',
                'si.id as issue_id',
                'sr.requisition_no',
                'habi.as_name as employee_name',
                's.stl_no',
                'o.order_code',
                'o.order_qty',
                'si.order_no',
                'ro.order_code as ref_order_code',
                'i.mcat_id', // needed for category filter = 2 (ACCESSORIES),
                DB::raw("CASE 
                    WHEN sr.requisition_type = 1 THEN 'Initial' 
                    WHEN sr.requisition_type = 2 THEN 'Bulk'
                    WHEN sr.requisition_type = 3 THEN 'Size Set'
                    WHEN sr.requisition_type = 4 THEN 'FTL'
                    WHEN sr.requisition_type = 5 THEN 'Sample'
                END as requisition_type"),
                'a.art_name',
                DB::raw("CASE WHEN si.sewing_floor_id IS NOT NULL THEN flr.hr_floor_name ELSE '-' END as floor"),
                // 'flr.hr_floor_name as floor',
                DB::raw("CONCAT_WS('-', o.order_id, sid.clr_id, sid.item_id) as oci_key")
            ])
            ->when(isset($from_date) && $from_date != '', function ($q) use ($from_date, $to_date) {
                return $q->whereBetween('si.issue_date', [$from_date, $to_date]);
            })
            ->when(!empty($input['unit'] ?? []), fn($q) => $q->whereIn('si.unit_id', $input['unit']))
            ->when(isset($input['unit']) && in_array(2,$input['unit']), function($q) {
                $q->where("f.checked", 1);
            })
            ->where('gi.packing_status', 2)
            ->when(!empty($input['floors'] ?? []), fn($q) => $q->whereIn('si.sewing_floor_id', $input['floors']))
            ->when(!empty($input['requisition_type'] ?? ''), fn($q) => $q->where('sr.requisition_type', $input['requisition_type']))
            ->when(!empty($input['buyers'] ?? []), fn($q) => $q->whereIn('si.buyer_id', $input['buyers']))
            ->when(!empty($input['styles'] ?? []), fn($q) => $q->whereIn('o.mr_style_stl_id', $input['styles']))
            ->when(!empty($input['orders'] ?? []), fn($q) => $q->whereIn('sid.order_id', $input['orders']))
            ->when(!empty($input['items'] ?? []), fn($q) => $q->whereIn('sid.item_id', $input['items']))
            // ->where('sir.roll_no', 25120016027)
            ->groupBy('sir.roll_no', 'sir.issue_id', 'sir.qty')
            ->orderBy('si.created_at', 'asc')
            ->get();

        // dd($issued);

        // Fetch returned quantities with proper filters (date range + unit)
        /*$returnedQuery = DB::table('mbm_store_inventory.st_return as ret')
            ->join('mbm_store_inventory.st_return_details as rdet', 'rdet.issue_id', 'ret.id')
            ->selectRaw("
                jt.roll_no,
                jt.qty AS returned_qty,
                rdet.order_id,
                rdet.clr_id,
                rdet.item_id,
                ret.unit_id,
                CONCAT_WS('-', rdet.order_id, rdet.clr_id, rdet.item_id) as oci_key,
                ret.issue_date as return_date
            ")
            ->crossJoin(DB::raw("JSON_TABLE(
                rdet.qty_seg,
                '$[*]' COLUMNS (
                    roll_no VARCHAR(50) PATH '$.roll_no',
                    qty DECIMAL(10,3) PATH '$.qty'
                )
            ) AS jt"));

        // Apply date range filter on return date (misnamed as issue_date in st_return)
        if (isset($from_date) && $from_date != '' && isset($to_date)) {
            $returnedQuery->whereBetween('ret.issue_date', [$from_date, $to_date]);
        }

        // Apply unit filter if provided (same as issues)
        if (!empty($input['unit'] ?? [])) {
            $returnedQuery->whereIn('ret.unit_id', $input['unit']);
        }

        $returned = collect($returnedQuery->orderBy('ret.created_at', 'ASC')->get());*/
        $returnedQuery = DB::table('mbm_store_inventory.st_return as ret')
            ->join('mbm_store_inventory.st_return_details as rdet', 'rdet.issue_id', 'ret.id')
            ->select([
                'rdet.qty_seg',
                'rdet.order_id',
                'rdet.clr_id',
                'rdet.item_id',
                'ret.unit_id',
                DB::raw("CONCAT_WS('-', rdet.order_id, rdet.clr_id, rdet.item_id) as oci_key"),
                'ret.issue_date as return_date',
                'ret.created_at'
            ]);

        // Apply date range filter
        if (!empty($from_date) && !empty($to_date)) {
            $returnedQuery->whereBetween('ret.issue_date', [$from_date, $to_date]);
        }

        // Apply unit filter
        if (!empty($input['unit'] ?? [])) {
            $returnedQuery->whereIn('ret.unit_id', $input['unit']);
        }

        // Fetch and process JSON in PHP
        $returned = $returnedQuery
            ->orderBy('ret.created_at', 'ASC')
            ->get()
            ->flatMap(function ($row) {

                $segments = json_decode($row->qty_seg, true);

                // Safety check
                if (!is_array($segments)) {
                    return [];
                }

                return collect($segments)->map(function ($seg) use ($row) {

                    return [
                        'roll_no'       => $seg['roll_no'] ?? null,
                        'returned_qty'  => $seg['qty'] ?? 0,
                        'order_id'      => $row->order_id,
                        'clr_id'        => $row->clr_id,
                        'item_id'       => $row->item_id,
                        'unit_id'       => $row->unit_id,
                        'oci_key'       => $row->oci_key,
                        'return_date'   => $row->return_date,
                    ];
                });
            })
            ->values(); // reset keys

        // dd($returnedQuery->get());
        // dd($returned);

        // Group returned quantities same way
        $returnedByRollOci = $returned->groupBy(['oci_key']);

        // Group issued quantities: roll_no → order_id → clr_id → item_id → total issued
        // dd($issued->groupBy(['oci_key']));
        $issuedByRollOci = $issued->groupBy(['oci_key'])->map(function ($itemIssue, $key) use ($returnedByRollOci) {
            if (isset($returnedByRollOci[$key])) {
                $return = $returnedByRollOci[$key]->groupBy('roll_no');
                // dd($return, $returnedByRollOci[$key], $returnedByRollOci[$key]->keyBy('roll_no'));

                $issue = $itemIssue->groupBy('roll_no');

                return $issue->map(function ($issRollObj, $roll) use ($return) {
                    if (!isset($return[$roll])) {
                        $issueRoll = $issRollObj->first();
                        $issueRoll->issued_qty = $issRollObj->sum('issued_qty');

                        return $issueRoll;
                    } else {
                        if (($issRollObj->sum('issued_qty') - $return[$roll]->sum('returned_qty') ?? 0) > 0) {
                            $issueRoll = $issRollObj->first();
                            $issueRoll->issued_qty = $issRollObj->sum('issued_qty') - $return[$roll]->sum('returned_qty');

                            return $issueRoll;
                        } else {
                            return false;
                        }
                    }

                    
                })->filter();

                // dd($issue, $return);

                // return $itemIssue->map(function ($issRoll) use ($return) {

                //     $issKey = $issRoll->roll_no;

                // // dd($return, $issRoll, $issKey);
                //     if (isset($return[$issKey])) {
                //         $returnRoll = $return[$issKey];

                //         $issRoll->issued_qty = $issRoll->issued_qty - $returnRoll->returned_qty;

                //         if ($issRoll->issued_qty > 0) {
                //             return $issRoll;   
                //         } else {
                //             return false;
                //         }
                //     } else {
                //         return $issRoll;
                //     }
                // })->filter();
            } else {
                return $itemIssue;
            }
            
        })->filter(function ($item) {
            // dd($item);
            return $item->count() > 0;
        })->values();

        // dd($issuedByRollOci);
        
        $data = [];
        $issuedByRollOci->map(function ($item) use (&$data) {
            $issueGrp = $item->groupBy('issue_id');
            $issueGrp->map(function ($_item) use (&$data) {
                $uniqueRolls = $_item->keyBy('fcr_id');
                $fcrIds = $uniqueRolls->keys()->toArray();

                $first = $_item->first();
                // $fcrIds = $_item->pluck('fcr_id')->unique()->values()->toArray();
                $data[] = (Object) [
                    'fcr_ids' => implode(', ', $fcrIds),
                    'floor' => implode(', ', $_item->pluck('floor')->unique()->filter()->toArray()),
                    'roll_count' => count($fcrIds),
                    'qty' => $uniqueRolls->sum('issued_qty'),
                    'article' => implode(', ', $_item->pluck('art_name')->unique()->filter()->toArray()),
                    'requisition_type' => implode(', ', $_item->pluck('requisition_type')->unique()->filter()->toArray()),
                    'requisition_no' => implode(', ', $_item->pluck('requisition_no')->unique()->filter()->toArray()),
                    'requisition_id' => implode(', ', $_item->pluck('requisition_id')->unique()->filter()->toArray()),
                    'issue_no' => implode(', ', $_item->pluck('issue_no')->unique()->filter()->toArray()),
                    'issue_id' => implode(', ', $_item->pluck('issue_id')->unique()->filter()->toArray()),
                    'order_id' => $first->order_id,
                    'clr_id' => $first->clr_id,
                    'item_id' => $first->item_id,
                    'issueDate' => $first->issue_date,
                    'issue_date' => $first->_issue_date,
                    'category' => $first->mcat_id == 1 ? 'FABRIC' : 'ACCESSORIES',
                    'stl_no' => $first->stl_no,
                    'order_code' => $first->order_code,
                    'order_no' => $first->order_no,
                    'ref_order_code' => $first->ref_order_code,
                    'order_qty' => $first->order_qty,
                    'stock' => $first->stock,
                    'approved_consumption' => $first->approved_consumption,
                    'created_by' => $first->created_by,
                    'uom_id' => $first->uom_id,
                    'item_id' => $first->item_id,
                    'buyer_id' => $first->buyer_id,
                    'unit_id' => $first->unit_id,
                    'employee_id' => $first->employee_id,
                    'created_at' => $first->issue_created_at,
                    'employee_name' => $first->employee_name,
                ];
            });
        });
        
        // dd($data);
        $query = $data;
        unset($data);
        
        $getUserId = collect($query)->pluck('created_by')->unique();
        $users = DB::table('users')->select('id', 'name', 'associate_id')->whereIn('id', $getUserId)->get()->keyBy('id');
        $getColor = material_color_by_id();
        $getUnit = unit_by_id();
        $getUom = uom_by_id();
        $getItem = item_by_id();
        $getBuyer = buyer_by_id();

        $data = collect($query)->map(function ($q) use ($users, $getColor, $getUom, $getUnit, $getItem, $getBuyer) {
            $q->issue_by = $users[$q->created_by]->name ?? '';
            $q->associate_id = $users[$q->created_by]->associate_id ?? '';
            $q->unit_name = $getUnit[$q->unit_id]['hr_unit_short_name'] ?? '';
            $q->b_name = $getBuyer[$q->buyer_id]->b_name ?? '';
            $q->uom = $getUom[$q->uom_id]->measurement_short_name ?? '';
            $q->item_name = $getItem[$q->item_id]->item_name ?? '';
            $q->clr_name = ($getColor[$q->clr_id]->clr_name ?? null) . (strlen(($getColor[$q->clr_id]->clr_addt_name ?? null)) > 0 ? ' (' . ($getColor[$q->clr_id]->clr_addt_name ?? null) . ')' : '') ?? '';
            $q->qty = ($q->qty + $q->stock);
            unset($q->clr_id, $q->created_by, $q->uom_id, $q->item_id, $q->buyer_id, $q->unit_id);
            return $q;
        });

        // dd($data);

        $report_name = 'FABRIC & ACCESSORIES ITEMS';
        if (isset($input['category'])) {
            $report_name = $input['category'] == 1 ? 'FABRIC ITEMS' : ($input['category'] == 2 ? 'ACCESSORIES ITEMS' : 'FABRIC & ACCESSORIES ITEMS');
        }
        return [
            'values' => $data,
            'category' => $input['category']??null,
            'report_name' => $report_name,
            'total_qty' => collect($data)->sum('qty') ?? 0,
        ];
    }

    public function erp_issue_report($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date']: '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date']: '';
        // $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        // $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

        $query = DB::table('mbm_store_inventory.st_issue_details as sid')
            ->leftJoin('mbm_store_inventory.st_issue as si', 'sid.issue_id', 'si.id')
            ->when(isset($from_date) && $from_date != '', function ($q) use ($from_date, $to_date) {
                return $q->whereBetween('si.issue_date', [$from_date, $to_date]);
            })
            ->leftJoin('mbm_store_inventory.st_requisition as sr', 'si.requisition_id', 'sr.id')
            ->leftJoin('mr_order_entry as o', 'sid.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin("mr_cat_item as i", "i.id", "sid.item_id")
            ->leftJoin("hr_as_basic_info as habi", "habi.as_id", "si.employee_id")
            ->leftJoin('mr_order_entry as ro', 'ro.order_id', 'si.ref_order_id')
            ->selectRaw(
                "s.stl_no, o.order_code, o.order_qty, sid.qty, sid.stock,
                si.issue_date as issueDate,
                DATE_FORMAT(si.issue_date,'%d-%b-%y') as issue_date,
                CASE WHEN si.type = 1 THEN 'FABRIC' ELSE 'ACCESSORIES' END as category,
                CONCAT(sid.order_id,'_',CONCAT(sid.item_id,'_',REPLACE(DATE_FORMAT(si.issue_date,'%d-%b-%y'),'-','_'))) as item_date,
                si.issue_no, si.order_no, ro.order_code as ref_order_code, sid.approved_consumption, sid.clr_id, si.created_by, sid.uom_id, sid.item_id,
                si.buyer_id, si.unit_id, si.id, sr.requisition_no, si.requisition_id, si.employee_id, si.created_at, habi.as_name as employee_name"
            )
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('si.unit_id', $input['unit']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('si.buyer_id', $input['buyers']);
            })
            ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                $q->whereIn('o.mr_style_stl_id', $input['styles']);
            })
            ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                $q->whereIn('sid.order_id', $input['orders']);
            })
            ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
                $q->whereIn('sid.item_id', $input['items']);
            });

            // Check for valid date range input
            // if (!empty($from_date) && !empty($to_date)) {
            //     // Ensure the dates are in the correct format (Y-m-d)
            //     $from_date1 = date('Y-m-d', strtotime($from_date));  // Convert to Y-m-d format
            //     $to_date1= date('Y-m-d', strtotime($to_date));
            //     $query->where('si.issue_date', '>=',$from_date1)->where('si.issue_date', '<=',$to_date1) ;
            //     // $query->whereBetween('si.issue_date', [$from_date, $to_date]);
            // }

            // Then apply the category filter conditionally based on the `category` input.
            if(!empty($input['category'])) {
                if ($input['category'] == 1) {
                    $query->where('si.type', 1); // FABRIC
                } elseif($input['category'] == 2) {
                    $query->where('i.mcat_id', '!=', 1); // ACCESSORIES
                }
            }
            

        // Order by `sid.id` and fetch the results.
        $query = $query->orderBy('sid.id', 'asc')
            ->get();
        // dd($query);
        $getUserId = collect($query)->pluck('created_by')->unique();
        $users = DB::table('users')->select('id', 'name', 'associate_id')->whereIn('id', $getUserId)->get()->keyBy('id');
        $getColor = material_color_by_id();
        $getUnit = unit_by_id();
        $getUom = uom_by_id();
        $getItem = item_by_id();
        $getBuyer = buyer_by_id();

        $data = collect($query)->map(function ($q) use ($users, $getColor, $getUom, $getUnit, $getItem, $getBuyer) {
            $q->issue_by = $users[$q->created_by]->name ?? '';
            $q->associate_id = $users[$q->created_by]->associate_id ?? '';
            $q->unit_name = $getUnit[$q->unit_id]['hr_unit_short_name'] ?? '';
            $q->b_name = $getBuyer[$q->buyer_id]->b_name ?? '';
            $q->uom = $getUom[$q->uom_id]->measurement_short_name ?? '';
            $q->item_name = $getItem[$q->item_id]->item_name ?? '';
            $q->clr_name = ($getColor[$q->clr_id]->clr_name ?? null) . (strlen(($getColor[$q->clr_id]->clr_addt_name ?? null)) > 0 ? ' (' . ($getColor[$q->clr_id]->clr_addt_name ?? null) . ')' : '') ?? '';
            $q->qty = ($q->qty + $q->stock);
            unset($q->clr_id, $q->created_by, $q->uom_id, $q->item_id, $q->buyer_id, $q->unit_id);
            return $q;
        });

        // dd($data);

        // $report_name = '';
        $report_name = 'FABRIC & ACCESSORIES ITEMS';
        if (isset($input['category'])) {
            $report_name = $input['category'] == 1 ? 'FABRIC ITEMS' : ($input['category'] == 2 ? 'ACCESSORIES ITEMS' : 'FABRIC & ACCESSORIES ITEMS');
        }
        return [
            'values' => $data,
            'category' => $input['category']??null,
            'report_name' => $report_name,
            'total_qty' => collect($data)->sum('qty') ?? 0,
        ];

    }

    public function fabric_delivery_report($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date']: '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date']: '';

        $query = DB::table('mbm_store_inventory.st_issue_details as sid')
            ->leftJoin('mbm_store_inventory.st_issue as si', 'sid.issue_id', 'si.id')
            ->when(isset($from_date) && $from_date != '', function ($q) use ($from_date, $to_date) {
                return $q->whereBetween('si.issue_date', [$from_date, $to_date]);
            })
            ->leftJoin('mbm_store_inventory.st_requisition as sr', 'si.requisition_id', 'sr.id')
            ->leftJoin('mr_order_entry as o', 'sid.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin("mr_cat_item as i", "i.id", "sid.item_id")
            ->selectRaw(
                "s.stl_no, o.order_code, o.order_qty, sid.qty, sid.stock, sid.req_qty,
                si.issue_date as issueDate,
                DATE_FORMAT(si.issue_date,'%d-%b-%y') as issue_date,
                CASE WHEN si.type = 1 THEN 'FABRIC' ELSE 'ACCESSORIES' END as category,
                CONCAT(sid.order_id,'_',CONCAT(sid.item_id,'_',REPLACE(DATE_FORMAT(si.issue_date,'%d-%b-%y'),'-','_'))) as item_date,
                si.issue_no, sid.approved_consumption, sid.clr_id, si.created_by, sid.uom_id, sid.item_id,
                si.buyer_id, si.unit_id, si.id, sr.requisition_no, si.requisition_id, sr.requisition_date, sr.delivery_status, sr.created_by as sr_created_by, sr.status"
            )
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('si.unit_id', $input['unit']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('si.buyer_id', $input['buyers']);
            })
            ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                $q->whereIn('o.mr_style_stl_id', $input['styles']);
            })
            ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                $q->whereIn('sid.order_id', $input['orders']);
            })
            ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
                $q->whereIn('sid.item_id', $input['items']);
            });

            // Check for valid date range input
            // if (!empty($from_date) && !empty($to_date)) {
            //     // Ensure the dates are in the correct format (Y-m-d)
            //     $from_date1 = date('Y-m-d', strtotime($from_date));  // Convert to Y-m-d format
            //     $to_date1= date('Y-m-d', strtotime($to_date));
            //     $query->where('si.issue_date', '>=',$from_date1)->where('si.issue_date', '<=',$to_date1) ;
            //     // $query->whereBetween('si.issue_date', [$from_date, $to_date]);
            // }

            // Then apply the category filter conditionally based on the `category` input.
            if(!empty($input['category'])) {
                if ($input['category'] == 1) {
                    $query->where('si.type', 1); // FABRIC
                } elseif($input['category'] == 2) {
                    $query->where('i.mcat_id', '!=', 1); // ACCESSORIES
                }
            }
            

        // Order by `sid.id` and fetch the results.
        $query = $query->orderBy('sid.id', 'asc')
            ->get();
        // dd($query);
        $getUserId = collect($query)->pluck('created_by')->unique();
        $users = DB::table('users')->select('id', 'name', 'associate_id')->whereIn('id', $getUserId)->get()->keyBy('id');
        $getCreateReq = collect($query)->pluck('sr_created_by')->unique();
        $reqUsers = DB::table('users')->select('id', 'name', 'associate_id')->whereIn('id', $getCreateReq)->get()->keyBy('id');
        $getColor = material_color_by_id();
        $getUnit = unit_by_id();
        $getUom = uom_by_id();
        $getItem = item_by_id();
        $getBuyer = buyer_by_id();

        $data = collect($query)->map(function ($q) use ($users, $getColor, $getUom, $getUnit, $getItem, $getBuyer, $reqUsers) {
            $q->issue_by = $users[$q->created_by]->name ?? '';
            $q->associate_id = $users[$q->created_by]->associate_id ?? '';
            $q->req_by = $reqUsers[$q->sr_created_by]->name ?? '';
            $q->req_associate_id = $reqUsers[$q->sr_created_by]->associate_id ?? '';
            $q->unit_name = $getUnit[$q->unit_id]['hr_unit_short_name'] ?? '';
            $q->b_name = $getBuyer[$q->buyer_id]->b_name ?? '';
            $q->uom = $getUom[$q->uom_id]->measurement_short_name ?? '';
            $q->item_name = $getItem[$q->item_id]->item_name ?? '';
            $q->clr_name = ($getColor[$q->clr_id]->clr_name ?? null) . (strlen(($getColor[$q->clr_id]->clr_addt_name ?? null)) > 0 ? ' (' . ($getColor[$q->clr_id]->clr_addt_name ?? null) . ')' : '') ?? '';
            $q->qty = ($q->qty + $q->stock);
            $q->del_short = ($q->req_qty - ($q->qty + $q->stock));
            unset($q->clr_id, $q->created_by, $q->uom_id, $q->item_id, $q->buyer_id, $q->unit_id);
            return $q;
        });

        // dd($data);

        // $report_name = '';
        $report_name = 'FABRIC & ACCESSORIES ITEMS';
        if (isset($input['category'])) {
            $report_name = $input['category'] == 1 ? 'FABRIC ITEMS' : ($input['category'] == 2 ? 'ACCESSORIES ITEMS' : 'FABRIC & ACCESSORIES ITEMS');
        }
        return [
            'values' => $data,
            'category' => $input['category']??null,
            'report_name' => $report_name,
            'total_qty' => collect($data)->sum('qty') ?? 0,
            'total_req_qty' => collect($data)->sum('req_qty') ?? 0,
            'total_del_qty' => collect($data)->sum('del_short') ?? 0
        ];

    }

    public function erpReturn($input){
        /*$from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : date('Y-m-d');
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : date('Y-m-d');*/
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

        $unit = $input['unit'] ?? '';
        $orders = $input['orders'] ?? '';
        $getColor = material_color_by_id();
        $getUnit = unit_by_id();
        $getUom = uom_by_id();
        $getItem = item_by_id();
        $getBuyer = buyer_by_id();
        // dd([$from_date, $to_date]);

        $query = DB::table('mbm_store_inventory.st_return_details as srd')
            ->leftJoin('mbm_store_inventory.st_return as sr', 'sr.id', 'srd.issue_id')
            // ->whereBetween('srd.created_at', [$from_date, $to_date])
            ->when(isset($from_date) && $from_date != '', function ($q) use ($from_date, $to_date) {
                return $q->whereBetween('sr.issue_date', [$from_date, $to_date]);
            })
            ->when(isset($input['category']), function ($q) use ($input) {
                if ($input['category'] == 1) {
                    $q->where('sr.type', 1); // FABRIC
                } else {
                    $q->where('sr.type', '!=', 1); // ACCESSORIES
                }
            })
            ->when($unit, fn($q) => $q->whereIn('sr.unit_id', $unit))
            ->when($orders, fn($q) => $q->where('srd.order_id', $orders))
            ->select(
                "srd.id", "sr.issue_no", "sr.id as sr_id", "sr.unit_id", "sr.issue_date",
                "sr.order_no", "sr.style_no as stl_no", "srd.order_id", "srd.clr_id",
                "sr.buyer_id", "sr.created_by", "srd.uom_id", "srd.item_id",
                DB::raw("SUM(srd.stock_qty + srd.leftover_qty + srd.inventory_qty) as qty"),
                DB::raw("CONCAT_WS('-', srd.order_id, srd.clr_id, sr.unit_id) as ocu_key")
            )
            ->groupBy('ocu_key')
            ->get();

        // 🔹 Fetch Related Data in Bulk (Better Performance)
        $getUserId = $query->pluck('created_by')->unique()->toArray();
        $users = DB::table('users')
            ->select('id', 'name', 'associate_id')
            ->whereIn('id', $getUserId)
            ->get()
            ->keyBy('id');

        $orderIds = $query->pluck('order_id')->unique()->toArray();
        $orderData = DB::table('mr_order_entry')
            ->select('order_id', 'order_code', 'order_qty')
            ->whereIn('order_id', $orderIds)
            ->get()
            ->keyBy('order_id');

        // 🔹 Optimize Data Processing
        $query->map(function ($q) use ($getColor, $users, $getUnit, $getUom, $getItem, $getBuyer, $orderData) {
            $q->issue_by = $users[$q->created_by]->name ?? '';
            $q->associate_id = $users[$q->created_by]->associate_id ?? '';
            $q->order_qty = $orderData[$q->order_id]->order_qty ?? 0;
            $q->order_code = $orderData[$q->order_id]->order_code ?? '';
            $q->unit_name = $getUnit[$q->unit_id]['hr_unit_short_name'] ?? '';
            $q->b_name = $getBuyer[$q->buyer_id]->b_name ?? '';
            $q->uom = $getUom[$q->uom_id]->measurement_short_name ?? '';
            $q->item_name = $getItem[$q->item_id]->item_name ?? '';
            $q->clr_name = isset($getColor[$q->clr_id]) ?
                trim($getColor[$q->clr_id]->clr_name .
                (!empty($getColor[$q->clr_id]->clr_addt_name) ?
                " ({$getColor[$q->clr_id]->clr_addt_name})" : '')) : '';
            return $q;
        });

        // 🔹 Set Report Name
        $report_name = $input['category'] == 1 ? 'FABRIC ITEMS' : 'ACCESSORIES ITEMS';

        // 🔹 Return Optimized Response
        return [
            'values' => $query,
            'category' => $input['category'],
            'report_name' => $report_name,
            'total_qty' => $query->sum('qty') ?? 0,
        ];



    }

    public function erp_received_report_old($input){

        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $query = DB::table('mbm_store_inventory.st_inventory as si')
            ->leftJoin('mr_order_entry as o', 'si.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'si.ware_house_id', 'w.id')
            ->leftJoin('hr_unit as u', 'w.unit_id', 'u.hr_unit_id')
            ->leftJoin('mr_cat_item as mci', 'si.item_id', 'mci.id')
            ->leftJoin('uom', 'si.uom_id', 'uom.id')
            ->selectRaw("u.hr_unit_short_name as unit_name,b.b_name,s.stl_no,o.order_code,mci.item_name,si.qty,
             uom.measurement_short_name as uom,DATE_FORMAT(si.created_at,'%d-%b-%y') as receive_date,si.inspection_type as category,
             CONCAT(si.order_id,'_',CONCAT(si.item_id,'_',REPLACE(DATE_FORMAT(si.created_at,'%d-%b-%y'),'-','_'))) as item_date")
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('w.unit_id', $input['unit']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('o.mr_buyer_b_id', $input['buyers']);
            })
            ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                $q->whereIn('o.mr_style_stl_id', $input['styles']);
            })
            ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                $q->whereIn('si.order_id', $input['orders']);
            })
            ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
                $q->whereIn('si.item_id', $input['items']);
            })
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('si.created_at', [$from_date . ' 00:00:01', $to_date . ' 23:59:59']);
            })
            ->orderBy('si.id', 'asc')
            ->get();

        $data = collect([]);
        if (!$query->isEmpty()) {
            $data = collect($query)->groupBy('item_date')->map(function ($q) {
                $item_data = collect($q)->first();
                return (object)[
                    "unit_name" =>  $item_data->unit_name,
                    "b_name" =>  $item_data->b_name,
                    "stl_no" =>  $item_data->stl_no,
                    "order_code" =>  $item_data->order_code,
                    "item_name" =>  $item_data->item_name,
                    "qty" => collect($q)->sum('qty'),
                    "uom" =>  $item_data->uom,
                    "receive_date" =>  $item_data->receive_date,
                    "category" => $item_data->category
                ];
            })->values();
        }
        return $data;
    }

    public function direct_issue_report($input)
    {

        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $query = DB::table('st_dir_issue_details as sid')
            ->leftJoin('st_dir_issue as si', 'sid.issue_id', 'si.id')
            ->leftJoin('mr_order_entry as o', 'si.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer as b', 'si.buyer_id', 'b.b_id')
            ->leftJoin('hr_unit as u', 'si.unit_id', 'u.hr_unit_id')
            ->selectRaw("u.hr_unit_short_name as unit_name,b.b_name,s.stl_no,o.order_code,sid.item_name,sid.issue_qty as qty,
             sid.uom,DATE_FORMAT(si.issue_date,'%d-%b-%y') as issue_date,
             CONCAT(si.order_id,'_',CONCAT(REPLACE(sid.item_name,'','_'),'_',REPLACE(DATE_FORMAT(si.issue_date,'%d-%b-%y'),'-','_'))) as item_date")
            ->whereIn('si.type', [1, 2])
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('si.unit_id', $input['unit']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('si.buyer_id', $input['buyers']);
            })
            ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                $q->whereIn('o.mr_style_stl_id', $input['styles']);
            })
            ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                $q->whereIn('si.order_id', $input['orders']);
            })
            //  ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
            //     $q->whereIn('sid.item_id', $input['items']);
            // })
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('si.issue_date', [$from_date, $to_date]);
            })
            ->orderBy('sid.id', 'asc')
            ->get();
        $data = collect([]);
        if (!$query->isEmpty()) {
            $data = collect($query)->groupBy('item_date')->map(function ($q) {
                $item_data = collect($q)->first();
                return (object)[
                    "unit_name" =>  $item_data->unit_name,
                    "b_name" =>  $item_data->b_name,
                    "stl_no" =>  $item_data->stl_no,
                    "order_code" =>  $item_data->order_code,
                    "item_name" =>  $item_data->item_name,
                    "qty" => collect($q)->sum('qty'),
                    "uom" =>  $item_data->uom,
                    "issue_date" =>  $item_data->issue_date
                ];
            })->values();
        }
        return $data;
    }

    public function direct_received_report($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $query = DB::table('st_dir_material_rcv as si')
            ->leftJoin('mr_buyer as b', 'si.mr_buyer_id', 'b.b_id')
            ->leftJoin('hr_unit as u', 'si.hr_unit_id', 'u.hr_unit_id')
            ->selectRaw("u.hr_unit_short_name as unit_name,b.b_name,si.mr_style_no as stl_no,si.mr_order_no as order_code,si.item_name,si.quantity as qty,
             si.uom,DATE_FORMAT(si.created_at,'%d-%b-%y') as receive_date,
             CASE WHEN si.category = 1 THEN 'FABRIC' ELSE 'ACCESSORIES' END as category,
             CONCAT(si.mr_order_no,'_',CONCAT(REPLACE(si.item_name,'','_'),'_',REPLACE(DATE_FORMAT(si.created_at,'%d-%b-%y'),'-','_'))) as item_date")
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('si.hr_unit_id', $input['unit']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('si.mr_buyer_id', $input['buyers']);
            })
            //  ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
            //     $q->whereIn('o.mr_style_stl_id', $input['styles']);
            // })
            //  ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
            //     $q->whereIn('si.order_id', $input['orders']);
            // })
            //  ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
            //     $q->whereIn('sid.item_id', $input['items']);
            // })
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('si.created_at', [$from_date . ' 00:00:01', $to_date . ' 23:59:59']);
            })
            ->orderBy('si.id', 'asc')
            ->get();
        $data = collect([]);
        if (!$query->isEmpty()) {
            $data = collect($query)->groupBy('item_date')->map(function ($q) {
                $item_data = collect($q)->first();
                return (object)[
                    "unit_name" =>  $item_data->unit_name,
                    "b_name" =>  $item_data->b_name,
                    "stl_no" =>  $item_data->stl_no,
                    "order_code" =>  $item_data->order_code,
                    "item_name" =>  $item_data->item_name,
                    "qty" => collect($q)->sum('qty'),
                    "uom" =>  $item_data->uom,
                    "receive_date" =>  $item_data->receive_date,
                    "category" => $item_data->category
                ];
            })->values();
        }
        return $data;
    }

    public function four_point_inspection_report($input)
    {
        // dd($input);
        $gi_id = $input['challans'];
        $unit_id = $input['unit'][0];
        $from_date = $to_date = '';
        if (isset($input['from_date']) && !empty($input['from_date'])) {
            $from_date = $input['from_date'];
        }

        if (isset($input['to_date']) && !empty($input['to_date'])) {
            $to_date = $input['to_date'];
        }
        $unit_name = DB::table('hr_unit')->where('hr_unit_id', $unit_id)->value('hr_unit_name');
        $inspection_master = DB::table('mbm_store_inventory.gate_in AS g')
            ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS um', 'g.pkg_uom_id', 'um.id')
            ->select(
                'g.id',
                'g.challan_no',
                'g.stl_description',
                'g.construction',
                'g.direct_status',
                'g.d_gate_in_master_id',
                'g.inv_no',
                's.stl_no',
                'b.b_shortname',
                'sp.sup_name',
                'g.package',
                'um.measurement_short_name as uom',
                'g.direct_status',
                'g.import_master_id'
            )
            ->where([['g.id', $gi_id], ['g.mr_cat_id', 1]])
            ->first();
        if ($inspection_master) {
            if ($inspection_master->direct_status == 1) {
                $styles = DB::table('mbm_store_inventory.direct_gate_in_child as dgc')
                    ->join('cm_pi_master as pi', 'dgc.pi_id', 'pi.id')
                    ->join('cm_pi_details as pid', 'pi.id', 'pid.pi_id')
                    ->join('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                    ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                    ->where('dgc.gate_in_id', $gi_id)
                    ->groupBy('s.stl_id')
                    ->pluck('s.stl_no')
                    ->toArray();
            } else {
                $styles = DB::table('mbmcomm.import_child as ic')
                    ->join('cm_pi_master as pi', 'ic.cm_pi_master_id', 'pi.id')
                    ->join('cm_pi_details as pid', 'pi.id', 'pid.pi_id')
                    ->join('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                    ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                    ->where('ic.import_id', $inspection_master->import_master_id)
                    ->groupBy('s.stl_id')
                    ->pluck('s.stl_no')
                    ->toArray();
            }

            $inspection_master->style = count($styles) > 0 ? implode(', ', $styles) : '';
        }
        $inspection_master->unit_id = $unit_id;
        $inspection_master->hr_unit_name = $unit_name;
        $fabric_inspection = DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->leftJoin('mbm_store_inventory.fabric_colors as c', 'f.fc_id', 'c.id')
            ->leftJoin('users as u', 'f.fp_by', 'u.id')
            ->leftJoin('mr_style as st', 'f.stl_id', 'st.stl_id')
            ->leftJoin('mr_article as art', 'c.art_id', 'art.id')
            ->select(
                'st.stl_no',
                'art.art_name',
                'art.composition',
                'art.construction',
                'f.id',
                'f.roll_no',
                'f.sup_roll_no',
                'f.inv_width',
                'f.remarks',
                // DB::raw("( f.fabric_width_first + f.fabric_width_middle + fabric_width_last ) / 3 as fabric_width_avg"),
                'f.fabric_width as fabric_width_avg',
                // DB::raw("CASE WHEN f.act_width = '' THEN f.inv_width ELSE f.act_width END as act_width"),
                DB::raw("COALESCE(f.act_width,f.inv_width) as act_width"),
                // 'f.act_width',
                'f.lot_no',
                'f.inv_yds',
                DB::raw("REPLACE(COALESCE(f.fabric_length,f.inv_yds), '*', '') as act_yds"),
                // 'f.act_yds',
                'c.pm_clr_id as clr_id',
                'c.pm_clr_name as clr_name',
                'c.pm_clr_addt_name as clr_addt_name',
                'u.name as inspected_by',
                'st.stl_no',
                'f.fabric_width_first',
                'f.fabric_width_middle',
                'f.fabric_width_last',
                DB::raw("CASE WHEN f.fp_status = '1' THEN 'Complete' ELSE '' END AS inspection_status_text"),
                'f.fp_status',
                'f.total_point',
                'f.avg_point',
                'f.gi_id',
                'f.fp_date as inspection_date',
                'f.fabric_length',
                'f.total_first_pt',
                'f.total_second_pt',
                'f.total_third_pt',
                'f.total_fourth_pt',
                'f.inspection_result_id',
                'f.fp_comment as comment_four_point'
            )
            ->where([
                ['f.gi_id', $gi_id], 
                // ['f.unit_id', $unit_id]
            ])
            ->when((int)$unit_id == 2, function ($q) {
                $q->whereIn('f.unit_id', [2, 16]);
            })
            ->when((int)$unit_id != 2, function ($q) use ($unit_id) {
                $q->where('f.unit_id', (int) $unit_id);
            })
            ->whereIn('f.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE])
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('f.fp_date', [$from_date, $to_date]);
            });
        $inspection_master->total_yds = number_format(
            $fabric_inspection->get()->map(function ($_data) {
                $_data->act_yds = (float)$_data->act_yds;

                return $_data;
            })->sum('act_yds'),
            2,
            '.',
            ''
        );

        $fabric_inspection = $fabric_inspection->when(isset($input['clr_id']), function ($q) use ($input) {
            $q->where('c.pm_clr_id', $input['clr_id']);
        })
            ->when(isset($input['art_id']) && $input['art_id'] != '', function ($q) use ($input) {
                $q->where('c.art_id', $input['art_id']);
            });
        if (isset($input['clr_id'])) {
            $colorWiseRollCount = $fabric_inspection->get()->count();
            $colorWiseYds = number_format(collect($fabric_inspection->get())->map(function ($_data) {
                $_data->inv_yds = (float)$_data->inv_yds;

                return $_data;
            })->sum('inv_yds'), 2, '.', '');
        }

        $inspection_master->total_rolls = $fabric_inspection->get()->count();

        $fabric_inspection = $fabric_inspection->where('f.fp_status', 1)->orderBy('f.fp_date', 'ASC')->get();

        $inspection_master->total_inspected_yds = collect($fabric_inspection)->map(function ($_data) {
            $_data->act_yds = (float)$_data->act_yds;

            return $_data;
        })->sum('act_yds');
        $inspection_master->total_inspected_rolls = collect($fabric_inspection)->count();
        $total_fab_avg_width = collect($fabric_inspection)->sum('fabric_width_avg');
        $inspection_master->total_avg_width = $total_fab_avg_width > 0 && $inspection_master->total_inspected_rolls > 0 ? ($total_fab_avg_width / $inspection_master->total_inspected_rolls)  : 0;
        $inspection_master->total_defect_points = collect($fabric_inspection)->sum('total_point');
        $total_fab_yds_width = $inspection_master->total_inspected_yds * $inspection_master->total_avg_width;

        $inspection_master->total_point = $total_fab_yds_width > 0 ? number_format(($inspection_master->total_defect_points * 3600) / $total_fab_yds_width, 2, '.', '') : 0;
        $defectTolerablePoint = $unit_id == 1 ? 24 : 18;
        if ($inspection_master->total_point > $defectTolerablePoint) { // fail
            $inspection_master->comment = "As per four point inspection system fail.";
        } else { // pass
            $inspection_master->comment = "As per four point inspection system pass.";
        }


        if ($fabric_inspection->count() == 0) {
            throw new UserDisplayableException("This color not yet inspected!");
        }

        $firstInspectionDate = $fabric_inspection->first()->inspection_date;
        $styles = implode(', ', array_unique($fabric_inspection->filter(function ($item) {
            return !is_null($item);
        })->pluck('stl_no')->toArray()));
        $composition = implode(', ', array_unique($fabric_inspection->pluck('composition')->filter(function ($item) {
            return !is_null($item);
        })->toArray()));
        $construction = implode(', ', array_unique($fabric_inspection->pluck('construction')->filter(function ($item) {
            return !is_null($item);
        })->toArray()));

        $inspectedRolls = collect($fabric_inspection)->groupBy('inspection_result_id');

        $resultIds = array_unique($fabric_inspection->pluck('inspection_result_id')->toArray());
        $_articles = article_by_id();
        $results = collect(DB::table('mbm_store_inventory.inspection_results as r')
            ->select(
                "r.id",
                "r.clr_id",
                "r.art_id",
                DB::raw("CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name"),
                "r.notes",
                "r.fp_passed as is_passed",
                "r.binable",
                DB::raw("CASE WHEN r.binable = 1 THEN 'binable' ELSE 'non binable' END as binable_status"),
                DB::raw("CASE WHEN r.fp_passed = '1' THEN 'Pass' WHEN r.fp_passed = '0' THEN 'Fail' ELSE '' END result")
            )
            ->join("mr_material_color as c", "c.clr_id", "r.clr_id")
            ->whereIn("r.id", $resultIds)
            // ->where('unit_id', $unit_id)
            ->when((int) $unit_id == 2, function ($q) {
                $q->whereIn('unit_id', [2, 16]);
            })
            ->when((int) $unit_id != 2, function ($q) use ($unit_id) {
                $q->where('unit_id', $unit_id);
            })
            ->orderBy('r.id', 'asc')
            ->get())->map(function ($q) use ($_articles, $inspectedRolls, $defectTolerablePoint) {
            $q->art_name = isset($_articles[$q->art_id]) ? $_articles[$q->art_id]->art_name : 'N/A';
            $q->total_inspected_yds = collect($inspectedRolls[$q->id])->sum('act_yds') ?? 0;
            $q->total_inspected_rolls = collect($inspectedRolls[$q->id])->count() ?? 0;
            $total_fab_avg_width = collect($inspectedRolls[$q->id])->sum('fabric_width_avg') ?? 0;
            $q->total_avg_width = $total_fab_avg_width > 0 && $q->total_inspected_rolls > 0 ? ($total_fab_avg_width / $q->total_inspected_rolls)  : 0;
            $q->total_defect_points = collect($inspectedRolls[$q->id])->sum('total_point') ?? 0;
            $total_fab_yds_width = $q->total_inspected_yds * $q->total_avg_width;
            $q->total_point = $total_fab_yds_width > 0 ? number_format(($q->total_defect_points * 3600) / $total_fab_yds_width, 2, '.', '') : 0;
            if ($q->total_defect_points > 0) {
                $q->result = empty($q->result) ? ($q->total_point > $defectTolerablePoint ? 'Fail' : 'Pass') : $q->result;
            } else {
                $q->result = '';
            }

            return $q;
        })->values();

        if ($results->whereNotNull('result')->count() > 0) {
            $finalResult = $results->where('result', 'Pass')->count() == $results->count() ? 'Pass' : 'Fail';
        } else {
            $finalResult = $inspection_master->total_point > $defectTolerablePoint ? 'Fail' : 'Pass';
        }

        $inspection_master->result = $finalResult;

        $data['results'] = $results;
        $inspection_master->article = implode(', ', $results->pluck('art_name')->unique()->all());

        $data['summary'] = [];

        $total_inspected_yds = $total_inspected_rolls = $total_point = $total_defect_points = $total_avg_width =  0;
        if (!$fabric_inspection->isEmpty()) {
            $total_defect_points = collect($fabric_inspection)->sum('total_point');
            $total_inspected_yds = collect($fabric_inspection)->sum('act_yds');
            $total_inspected_rolls = collect($fabric_inspection)->count();

            $total_avg_width = number_format((collect($fabric_inspection)
                ->sum('fabric_width_avg') / $total_inspected_rolls), 2, '.', '');

            if (($total_inspected_yds * $total_avg_width) > 0 && ($total_defect_points * 3600) > 0) {
                $total_point = number_format(($total_defect_points * 3600) / ($total_inspected_yds * $total_avg_width), 2, '.', '');
            } else {
                $total_point = 0;
            }

            $defect_points = DB::table('mbm_store_inventory.st_defect_point')
                ->select('id', 'name')->where('status', 1)->where('unit_id', 'LIKE', '%' . $unit_id . '%')->orderBy('serial', 'asc')->get();

            $fabric_defects = collect(DB::table('mbm_store_inventory.fabric_four_point_defects')
                ->selectRaw('id, gi_id, fcr_id, defect_point_id, first_point,
                            second_point, third_point, fourth_point')
                ->whereIn('fcr_id', collect($fabric_inspection)->pluck('id')->all())
                ->orderBy('id', 'asc')
                ->get())->groupBy('fcr_id');

            $fabric_inspection = collect($fabric_inspection)->map(function ($q) use ($defect_points, $fabric_defects) {
                $fabric_defect_points = isset($fabric_defects[$q->id]) ? collect($fabric_defects[$q->id])->groupBy('defect_point_id') : [];
                $q->defect_points = collect($defect_points)->map(function ($d) use ($fabric_defect_points) {
                    $dp = (object)[];
                    $fdp = isset($fabric_defect_points[$d->id]) ? collect($fabric_defect_points[$d->id][0])->all() : [];
                    $dp->id = $d->id;
                    $dp->name = $d->name;
                    $dp->first_point = isset($fdp['first_point']) ? $fdp['first_point'] : '';
                    $dp->second_point = isset($fdp['second_point']) ? $fdp['second_point'] : '';
                    $dp->third_point = isset($fdp['third_point']) ? $fdp['third_point'] : '';
                    $dp->fourth_point = isset($fdp['fourth_point']) ? $fdp['fourth_point'] : '';
                    return $dp;
                })->values()->all();
                return $q;
            })->values()->all();

            $comment = '';
            $roll_comment = '';
            $defect_fabric_roll = collect($fabric_inspection)->where('avg_point', '>', 24)->sortByDesc('avg_point');

            if (count($defect_fabric_roll) > 0) {
                $highest_defect_fabric_roll = $defect_fabric_roll->first();

                if (!empty($highest_defect_fabric_roll)) {
                    $four_points = [
                        'first_point' => $highest_defect_fabric_roll->total_first_pt,
                        'second_point' => $highest_defect_fabric_roll->total_second_pt,
                        'third_point' => $highest_defect_fabric_roll->total_third_pt,
                        'fourth_point' =>  $highest_defect_fabric_roll->total_fourth_pt,
                    ];

                    $highest_point =  array_keys($four_points, max($four_points));
                    $defect_names  = rtrim(implode(', ', collect($highest_defect_fabric_roll->defect_points)->where($highest_point[0], '<>', 0)->pluck('name')->all()), ',');
                    $roll_comment = "Because Roll No. " . $highest_defect_fabric_roll->roll_no . " fail for $defect_names defect problem.";
                }
            }

            $data['summary']['total_col_grp'] = count($fabric_inspection);
            $data['summary']['total_yds'] = array_sum(array_column($fabric_inspection, 'act_yds'));
            $data['summary']['defect_point'] = array_sum(array_column($fabric_inspection, 'total_point'));
            $data['summary']['shipment_point'] = array_sum(array_column($fabric_inspection, 'avg_point')) / count($fabric_inspection);
            $data['summary']['avg_cut_width'] = (array_sum(array_column($fabric_inspection, 'fabric_width_first')) + array_sum(array_column($fabric_inspection, 'fabric_width_middle')) + array_sum(array_column($fabric_inspection, 'fabric_width_last'))) / (3 * count($fabric_inspection));

            $fabric_inspection = array_chunk($fabric_inspection, 5);
        } else {
            $fabric_inspection = [];
        }

        $inspection_master->fabric_inspection = $fabric_inspection;

        $data['report'] = $inspection_master;
        $data['first_inspection_date'] = $firstInspectionDate;
        $data['styles'] = $styles;
        $data['composition'] = $composition;
        $data['construction'] = $construction;

        if (isset($input['clr_id'])) {
            $data['color_wise_roll_count'] = $colorWiseRollCount;
            $data['color_wise_yds'] = $colorWiseYds;
        }

        if ($from_date && $to_date) {
            $data['date'] = date('d-M-Y', strtotime($from_date)) . ' To ' . date('d-M-Y', strtotime($to_date));
        } else {
            $data['date'] = date('d-M-Y');
        }

        return $data;
    }

    public function markAsBinable(Request $request)
    {
        DB::beginTransaction();

        try {
            $result = DB::table('mbm_store_inventory.st_inspection_results')->select("*")->where('id', $request->result_id)->first();

            if (!$result) {
                throw new UserDisplayableException('The color you are trying to mark as binable has not been process through Result Generation.');
            }

            DB::table('mbm_store_inventory.st_inspection_results')
                ->where('id', $request->result_id)
                ->update(['binable' => 1]);

            $check = DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where('inspection_id', $result->st_inspection_id)
                ->where('st_inspection_result_id', $result->id)
                ->where('reference_clr_id', $result->clr_id)
                ->update(['binable' => 1]);

            // DB::rollback();
            if ($check) {
                $data = [];
                $data['id'] = $result->id;
                $data['notes'] = null;
                $data['is_passed'] = 1;
                $data['clr_id'] = $result->clr_id;
                $data['result'] = "Pass";
                $data['binable'] = "1";
                $data['binable_status'] = "binable";

                DB::commit();

                return response()->json(['type' => 'success', 'message' => "Mark as binable operation successful!", 'data' => $data], 200);
            } else {
                DB::rollBack();
                return response()->json(['type' => 'error', 'message' => 'failed to binable!'], 400);
            }
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(['type' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    public function passThisChallan(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $from_date = $to_date = '';
            if (isset($input['from_date']) && !empty($input['from_date'])) {
                $from_date = $input['from_date'];
            }
            if (isset($input['to_date']) && !empty($input['to_date'])) {
                $to_date = $input['to_date'];
            }
            // dd($input);
            $inpectionResult = InspectionResult::findOrFail($input['result']['id']);
            if ($inpectionResult->update(['fp_passed' => $input['result']['is_passed'], 'fp_passed_by' => auth()->user()->id, 'fp_passed_date' => date('Y-m-d H:i:s')])) {
                $data['status'] = 'success';
                $data['message'] = 'Result generation successful';
            } else {
                $data['message'] = 'Result generation failed!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function store_receive_pi_goods(Request $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $gate_in = DB::table('mbm_store_inventory.gate_in')
                ->where('id', $input['challans'])
                ->first();

            $direct_gate_in_child = DB::table('mbm_store_inventory.direct_gate_in_child as a')
                ->leftJoin('cm_pi_master as b', 'a.pi_id', 'b.id')
                ->where('a.d_gate_in_master_id', $gate_in->d_gate_in_master_id)
                ->where('b.status', 3)
                ->select('a.*', 'b.pi_no')
                ->get();
            if ($direct_gate_in_child->count() == 0) {
                $data['type'] = 'error';
                $data['message'] = 'Already Received';
                return $data;
            }

            DB::table('cm_pi_master')->whereIn('id', $direct_gate_in_child->pluck('pi_id'))->update([
                "status" => '5',
                "sent_by" => auth()->user()->id,
                "sent_date" => date("Y-m-d"),
            ]);

            if (!auth()->user()->hasRole('Data Entry')) {
                $data["btn_link"] = url("merch/proforma_invoice");

                // if ($send == "3") {
                //     $data["btn_link"] = url("store_inventory/pi/view/" . $id . "?view_type=store_view");
                // }
                $numItems = $direct_gate_in_child->pluck('pi_no')->unique()->count();
                $i = 0;
                $pi_nos = '';
                foreach ($direct_gate_in_child->pluck('pi_no')->unique() as $pi_no) {
                    $pi_nos .= $pi_no;
                    if (++$i != $numItems) {
                        $pi_nos .= ", ";
                    }
                }
                $data["subject"] = "Received Proforma Invoice No. $pi_nos";
                $data['body'] = 'This is to inform you that Proforma Invoice No. <b>"' . $pi_nos . '"</b> has been Received by <b>' . auth()->user()->name . '</b> (Store).';
                $users = User::permission("PI Store Receive Notification")->get();
                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify(
                            (new NotifyWithEmail($data))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }
            }

            DB::commit();
            $data["type"] = "success";
            $data["message"] = "PI No. $pi_nos Successfully Store Received";
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function fabric_inspection($input)
    {

        $from_date = $to_date = '';
        if (isset($input['from_date']) && !empty($input['from_date'])) {
            $from_date = $input['from_date'];
        }
        if (isset($input['to_date']) && !empty($input['to_date'])) {
            $to_date = $input['to_date'];
        }
        $inspection_master = DB::table('mbm_store_inventory.st_inspection_master as m')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
            ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
            ->leftJoin('mbmcomm.btb_master AS btb', 'im.btb_master_id', 'btb.id')
            ->join('cm_file as file', 'btb.file_id', '=', 'file.id')
            ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS um', 'm.uom', 'um.id')
            ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
            ->select(
                'm.id',
                'm.package_qty',
                'm.type',
                'g.construction',
                'g.stl_description',
                'g.construction',
                'g.receive_date',
                'file.file_no',
                'm.width',
                'm.weight',
                'h.hr_unit_name',
                'g.inv_no',
                's.stl_no',
                'b.b_shortname',
                'sp.sup_name',
                'm.qty',
                'um.measurement_short_name as uom',
                'g.total_receive_qty'
            )
            ->where('g.id', $input['challans'])
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('g.receive_date', [$from_date, $to_date]);
            })
            ->when(isset($input['unit']) && !empty($input['unit']), function ($q) use ($input) {
                $q->whereIn('g.unit_id', $input['unit']);
            })
            ->first();
        if ($inspection_master) {

            $inspection_master->item = '';

            $mr_cat_ids = explode(',', $inspection_master->type ?? null);


            $numItems = count($mr_cat_ids);
            $i = 0;
            foreach ($mr_cat_ids as $key => $cat_id) {
                if ($cat_id == '1') {
                    $inspection_master->item .= 'Fabric';
                } else {
                    $inspection_master->item .= 'Accessories';
                }
                if (++$i != $numItems) {
                    $inspection_master->item .= ', ';
                }
            }
        }
        $data['master_data'] = $inspection_master;


        $fabric_inspection = DB::table('mbm_store_inventory.st_inspection_fabric as f')
            ->leftJoin('mr_material_color as c', 'f.clr_id', 'c.clr_id')
            ->leftJoin('users as u', 'f.inspected_by', 'u.id')
            ->leftJoin('mr_style as st', 'f.stl_id', 'st.stl_id')
            ->select(
                'f.id',
                'f.roll_no',
                'f.sup_roll_no',
                'f.inv_width',
                'f.act_width',
                'f.lot_no',
                'f.inv_yds',
                'f.act_yds',
                'f.before_wash_length',
                'f.before_wash_width',
                'f.length_1',
                'f.length_2',
                'f.length_3',
                'f.avg_length',
                'f.width_1',
                'f.width_2',
                'f.width_3',
                'f.avg_width',
                'f.shrinkage_length',
                'f.shrinkage_width',
                'f.shrinkage_group',
                'f.shade',
                'f.remarks',
                'c.clr_name',
                'u.name',
                DB::raw("CASE WHEN f.inspection_status = '2' THEN 'Complete'
        WHEN f.inspection_status = '1' THEN 'Processing' ELSE '' END AS inspection_status_text"),
                'f.inspection_status',
                'f.total_point',
                'f.avg_point',
                'f.inspection_id',
                'f.inspection_date',
                'f.fabric_length',
                'f.total_first_pt',
                'f.total_second_pt',
                'f.total_third_pt',
                'f.total_fourth_pt',
                'st.stl_no'
            )
            ->where([['f.inspection_id', $inspection_master->id ?? null]])
            ->get();
        $data['child_data'] = $fabric_inspection;

        if ($from_date && $to_date) {
            $data['date'] = date('d-M-Y', strtotime($from_date)) . ' To ' . date('d-M-Y', strtotime($to_date));
        } else {
            $data['date'] = date('d-M-Y');
        }
        return $data;
    }

    public function order_status($input)
    {
        $getSupplier = supplier_by_id();
        $getArticle = article_by_id();
        $getUom = uom_by_id();
        $getColor = material_color_by_id();
        $items = item_by_id();

        $order_id = (int)$input['order_id'];

        $getOrderCosting = OrderBomCostingBooking::getOrderIdWiseOrderBOM($order_id);
        $getOrderCosting = collect($getOrderCosting)->map(function ($q) use ($items, $getSupplier, $getUom, $getArticle, $getColor, $order_id) {

            $supplier = [];
            if ($q->mr_supplier_sup_id != null) {
                $supplier = (object)[];
                $supplier->id = $q->mr_supplier_sup_id;
                $supplier->text = $getSupplier[$q->mr_supplier_sup_id]->sup_name ?? '';
            }
            $article = [];
            if ($q->mr_article_id != null) {
                $article = (object)[];
                $article->id = $q->mr_article_id;
                $article->text = $getArticle[$q->mr_article_id]->art_name ?? '';
            }
            $unitOfMeasuremant = [];
            if ($q->uom != null) {
                $unitOfMeasuremant = (object)[];
                $unitOfMeasuremant->id = collect($getUom)->where('measurement_name', $q->uom)->pluck('id')->first();
                $unitOfMeasuremant->measurement_name = $q->uom;
            }
            $color = [];
            if ($q->clr_id != null) {
                $color = (object)[];
                $color->id = $q->clr_id;
                $color->text = $getColor[$q->clr_id]->clr_name ?? '';
            }

            $q->qty = DB::table('mbm_store_inventory.st_inventory')
                ->where('order_id', $order_id)
                ->where('item_id', $q->mr_cat_item_id)
                ->sum('qty');
            $q->stock_qty = DB::table('mbm_store_inventory.st_inventory')
                ->where('order_id', $order_id)
                ->where('item_id', $q->mr_cat_item_id)
                ->sum('stock_qty');
            $q->remaining_qty = DB::table('mbm_store_inventory.st_inventory')
                ->where('order_id', $order_id)
                ->where('item_id', $q->mr_cat_item_id)
                ->sum('remaining_qty');


            $q->item_name = $items[$q->mr_cat_item_id]->item_name ?? '';
            $q->supplier = $supplier;
            $q->article = $article;
            $q->color = $color;
            $q->unit_of_measurement = $unitOfMeasuremant;
            $extraQty = ($q->consumption * $q->extra_percent) / 100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->required_qty = number_format((float)$q->unit_consumption * $q->garments_qty, 4, '.', '');
            $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
            $q->total_value = number_format((float)$q->precost_unit_price * $q->required_qty, 4, '.', '');

            return $q;
        });

        $data['fabrics'] = collect($getOrderCosting)->where('mcat_id', 1)->values();
        $data['trims'] = collect($getOrderCosting)->whereNotIn('mcat_id', [1])->values();

        $data['getBooking'] = DB::table('mr_booking as b')
            ->select('b.mr_booking_id', 'b.mr_cat_item_id', 'b.order_id', 'b.mr_cat_item_id', 'b.created_at', 'b.qty', 'b.booking_qty', 'b.req_qty')
            ->where('b.order_id', (int)$input['order_id'])
            ->orderBy('b.id', 'desc')
            ->get()
            ->keyBy('mr_cat_item_id');

        return $data;
    }

    private function _initialQuery($input, $options = [])
    {
        $query = DB::table('mbm_store_inventory.gate_in as g')
            ->select('f.unit_id', 'g.challan_no', 'g.inv_no', 'g.package', 'f.roll_no', 'f.sup_roll_no', 'f.order_id', 'o.order_code as order', 'f.aw_clr_id', 'f.aw_clr_name', 'f.aw_clr_addt_name', 'f.art_id', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', DB::raw("CONCAT_WS('-', g.id, f.order_id, f.aw_clr_id, f.art_id) as goca"), DB::raw("CONCAT_WS('-', f.order_id, f.aw_clr_id, f.art_id) as oca"))
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.gi_id', 'g.id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'f.order_id');

        if (isset($input['challans'])) {
            $query = $query->where('g.id', $input['challans']);
        }

        if (isset($input['order_id'])) {
            $query = $query->where('f.order_id', $input['order_id']);
        }

        if ($input['from_date'] && $input['to_date']) {
            $query = $query->whereBetween('g.created_at', [$input['from_date'], $input['to_date']]);
        }

        if (count($options) > 0) {
            if (isset($options['ocas'])) {
                $query = $query->whereIn(DB::raw("CONCAT_WS('-', f.order_id, f.aw_clr_id, f.art_id)"), $options['ocas']);
            }
            // if (isset($options['rolls'])) {
            //     $query = $query->whereIn('f.roll_no', $options['rolls']);
            // }
            // if (isset($options['orders'])) {
            //     $query = $query->whereIn('f.order_id', $options['orders']);
            // }
            // if (isset($options['colors'])) {
            //     $query = $query->whereIn('f.aw_clr_id', $options['colors']);
            // }
            // if (isset($options['articles'])) {
            //     $query = $query->whereIn('f.art_id', $options['articles']);
            // }
        }

        $pendingRolls = $query->whereIn('f.unit_id', $input['unit'])->orderBy('f.unit_id')->get();

        // dd(DB::getQueryLog());

        return $pendingRolls;
    }

    public function challan_monitoring_report($input)
    {
        try {
            if (!isset($input['unit'])) {
                throw new UserDisplayableException('Please mention at least one unit');
            }

            if (!isset($input['challans']) && !isset($input['order_id']) && (!isset($input['from_date']) && !isset($input['to_date'])) && (!isset($input['inv_from_date']) && !isset($input['inv_to_date']))) {
                throw new UserDisplayableException('Please mention either challan no or order or challan date or inventory date.');
            }

            DB::enableQueryLog();
            $rolls = [];
            $orders = [];
            $pendingRolls = collect([]);
            if (isset($input['challans']) || isset($input['order_id']) || (isset($input['from_date']) && isset($input['to_date']))) {
                $pendingRolls = $this->_initialQuery($input);

                $rolls = $pendingRolls->pluck('roll_no')->unique()->toArray();
                $orders = $pendingRolls->pluck('order_id')->unique()->toArray();
            }

            $inv = DB::table("mbm_store_inventory.st_inventory as i")
                ->select("g.id", "i.roll", "i.clr_id", "i.style_id", "i.buyer_id", "i.order_id", "i.qty", "i.art_id", DB::raw("CONCAT_WS('-', g.id, i.order_id, i.clr_id, i.art_id) as goca"), DB::raw("CONCAT_WS('-', i.order_id, i.clr_id, i.art_id) as oca"), 'i.created_by', 'i.created_at')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'g.challan_no', 'i.challan_no');

            if ($input['inv_from_date'] && $input['inv_to_date']) {
                $inv = $inv->whereBetween('i.created_at', [$input['inv_from_date'], $input['inv_to_date']]);
            }

            if (count($rolls) > 0) {
                $inv = $inv->whereIn('roll', $rolls);
            }

            $inv = $inv->get();
            // dd(DB::getQueryLog());

            if (count($orders) == 0) {
                $orders = $inv->pluck('order_id')->unique()->toArray();
            }

            if ($pendingRolls->count() == 0) {
                // $rolls = $inv->pluck('roll')->unique()->toArray();

                // $orders = $inv->pluck('order_id')->unique()->toArray();
                // $colors = $inv->pluck('aw_clr_id')->unique()->toArray();
                // $articles = $inv->pluck('art_id')->unique()->toArray();
                $ocas = $inv->pluck('oca')->unique()->toArray();

                $pendingRolls = $this->_initialQuery($input, [
                    // 'rolls' => $rolls,
                    // 'orders' => $orders,
                    // 'colors' => $colors,
                    // 'articles' => $articles,
                    'ocas' => $ocas
                ]);

                // dd($pendingRolls);
            }

            $inv = $inv->groupBy('oca');

            $requisitions = DB::table("mbm_store_inventory.st_requisition as r")
                ->select('r.order_id', 'd.qty', 'd.clr_id', 'd.art_id', 'r.approve_by', DB::raw("CONCAT_WS('-', r.order_id, d.clr_id, d.art_id) as oca"))
                ->leftJoin("mbm_store_inventory.st_requisition_details as d", "d.requisition_id", "r.id")
                // st inv order
                ->where('r.unit_id', $input['unit'])
                ->whereIn('r.order_id', $orders)
                ->get()->groupBy('oca');

            $issues = DB::table("mbm_store_inventory.st_issue as i")
                ->select("issue_qty as qty", "d.order_id", "d.clr_id", "d.qty", 'o.order_code as ref_order', DB::raw("CONCAT_WS('-', d.order_id, d.clr_id) as oc"))
                ->leftJoin('mbm_store_inventory.st_issue_details as d', 'd.issue_id', 'i.id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.ref_order_id')
                ->whereIn('d.order_id', $orders)
                ->whereIn('i.unit_id', $input['unit'])->get()->groupBy('oc');

            $articles = article_by_id();
            $units = unit_by_id();
            // dd($units);

            $data = [];

            $users = [];
            $pendingRolls->groupBy('oca')->map(function ($pOca) use (&$data, $inv, $requisitions, $issues, $articles, &$users, $units) {

                $_data = $pOca->first();
                // $pOca->first();
                $_data->unit = $units[$_data->unit_id]['hr_unit_short_name'];
                $_data->total_yds = (float)$pOca->sum('inv_yds');
                $_data->total_roll_count = $pOca->count();
                $_data->is_inventory = isset($inv[$_data->oca]);
                $_data->inventory = isset($inv[$_data->oca]) ? (float)$inv[$_data->oca]->sum('qty') : 0;
                $_data->inv_created_by = isset($inv[$_data->oca]) ? $inv[$_data->oca]->first()->created_by : 0;
                $_data->inv_created_at = isset($inv[$_data->oca]) ? $inv[$_data->oca]->first()->created_at : 0;
                if (!array_search($_data->inv_created_by, $users)) {
                    $users[] = $_data->inv_created_by;
                }
                $_data->is_requisition = isset($requisitions[$_data->oca]);
                $_data->req_qty = isset($requisitions[$_data->oca]) ? (float)$requisitions[$_data->oca]->sum('qty') : 0;

                if ((int)$_data->req_qty == 0) {
                    $_data->cat_approved = '-';
                    $_data->cat_approved_by = '-';
                } else {
                    $approvedBy = isset($requisitions[$_data->oca]) ? $requisitions[$_data->oca]->first()->approve_by : 'no';
                    $_data->cad_approved = $approvedBy ? 'yes' : 'no';
                    $_data->cat_approved_by = isset($requisitions[$_data->oca]) ? $requisitions[$_data->oca]->first()->approve_by : '';

                    if (!array_search($approvedBy, $users)) {
                        $users[] = $approvedBy;
                    }
                }
                $_data->is_issue = isset($issues[$_data->order_id . '-' . $_data->aw_clr_id]);
                $_data->issue_qty = isset($issues[$_data->order_id . '-' . $_data->aw_clr_id]) ? (float)$issues[$_data->order_id . '-' . $_data->aw_clr_id]->first()->qty : 0;
                // $_data->ref_order = isset($issues[$_data->order_id . '-' . $_data->aw_clr_id]) && isset($orderFromDb[$issues[$_data->order_id . '-' . $_data->aw_clr_id]->first()->ref_order_id]) ? $orderFromDb[$issues[$_data->order_id . '-' . $_data->aw_clr_id]->first()->ref_order_id]['order_code'] : '';
                $_data->article = isset($articles[$_data->art_id]) ? $articles[$_data->art_id]->art_name : '';
                $_data->inv_percent = $_data->total_yds > 0 ? 100 - (($_data->total_yds - $_data->inventory) / $_data->total_yds) * 100 : 0;

                $_data->req_percent = $_data->inventory > 0 ? 100 - (($_data->inventory - $_data->req_qty) / $_data->inventory) * 100 : 0;

                $_data->iss_percent = $_data->req_qty > 0 ? 100 - (($_data->req_qty - $_data->issue_qty) / $_data->req_qty) * 100 : 0;


                unset($_data->unit_id);
                unset($_data->roll_no);
                // unset($_data->order_id);
                unset($_data->aw_clr_id);
                unset($_data->art_id);
                unset($_data->inv_yds);
                unset($_data->oca);
                unset($_data->goca);
                unset($_data->shade);
                unset($_data->shrinkage_group);

                $data[] = $_data;
                // dd($issues[$_data->order_id . '-' . $_data->aw_clr_id], $_data);
            });
            unset($pendingRolls);
            $users = DB::table('users')->select('name', 'id')->whereIn('id', $users)->get()->keyBy('id');

            $data = collect($data)->map(function ($_data) use ($users) {
                $_data->inv_created_by = isset($users[$_data->inv_created_by]) ? $users[$_data->inv_created_by]->name : '';
                $_data->cat_approved_by = isset($users[$_data->cat_approved_by]) ? $users[$_data->cat_approved_by]->name : '';

                return $_data;
            });

            if (isset($input['type'])) {
                if ($input['type'] == 'not-inventory') {
                    $data = $data->filter(function ($_data) {
                        return $_data->is_inventory == false;
                    })->values();
                }
                if ($input['type'] == 'not-requisition') {
                    $data = $data->filter(function ($_data) {
                        return $_data->is_inventory == true && $_data->is_requisition == false;
                    })->values();
                }
                if ($input['type'] == 'not-issue') {
                    $data = $data->filter(function ($_data) {
                        return $_data->is_inventory == true && $_data->is_requisition == true && $_data->is_issue == false;
                    })->values();
                }
            }

            // sorting
            // $fieldsToSortBy = ['unit', 'is_inventory', 'is_requisition', 'is_issue'];

            return $data;
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function invoice_list(Request $request)
    {
        $data =  GateIn::where(function ($q) use ($request) {
            $q->where('challan_no', 'LIKE', "%{$request->search_text}%")
                ->orWhere('inv_no', 'LIKE', "%{$request->search_text}%");
        })
            ->select('id as value', DB::raw("CONCAT_WS(' | ', challan_no, inv_no) as label"), 'receiver_unit_id')->get();
        return response()->json($data);
    }

    public function po_search(Request $request)
    {
        $data = DB::table('mr_purchase_order')->where('po_no', 'LIKE', "%{$request->search_text}%")
            ->select('po_id', 'po_no')->get();

        return response()->json($data);
    }

    public function order_search(Request $request)
    {
        $data = DB::table('mr_order_entry')->where('order_code', 'LIKE', "%{$request->search_text}%")
            ->select('order_id', 'order_code')->get();

        return response()->json($data);
    }

    public function inspection_comment(int $gate_in_id)
    {
        $data =  DB::table('mbm_store_inventory.gate_in as gi')
            ->leftJoin('mbm_store_inventory.st_inspection_master as m', 'gi.id', 'm.gi_id')
            ->where('gi.id', $gate_in_id)
            ->where('m.type', 1)
            ->value('m.comment');

        return $data;
    }

    public function initial_inventroy_report($input)
    {
        // dd($input);
        $getItem = item_by_id();
        $getUnit = unit_by_id();
        $getBuyer = buyer_by_id();
        $getSupplier = supplier_by_id();
        $getUom = uom_by_id();
        $getUser = DB::table('users')->pluck('name', 'id');
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $query = DB::table('mbm_store_inventory.gate_in as gi')
            ->select('gi.id', 'gid.id as gid_id', 'gi.challan_no', 'gi.inv_no', 'gi.mr_cat_id', 'gi.mr_supplier_id', 'gi.mr_buyer_b_id', 'gi.receive_date', 'gi.received_by', 'gid.cm_pi_details_id', 'gid.receive_qty', 'gid.depends_on', 'gid.order_id', 'gid.mr_cat_item_id', 'gid.stl_id', 'gid.mr_order_bom_costing_booking_id', 'o.order_code', 's.stl_no', 's.stl_id', 'gid.pi_uom_id', 'gi.unit_id')
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gi.id', 'gid.gate_in_id')
            ->leftJoin('mr_order_entry as o', 'gid.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->whereBetween('gi.receive_date', [$from_date, $to_date])
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('gi.unit_id', $input['unit']);
            })
            ->when(isset($input['category']) && $input['category'] != '', function ($q) use ($input) {
                $q->where('gi.mr_cat_id', $input['category']);
            })
            ->whereNotNull('gid.id')
            ->get();
        $giId = collect($query)->pluck('id')->unique();
        $accGiId = collect($query)->whereNotIn('mr_cat_id', [1])->pluck('id')->unique();
        $fabricGateId = collect($query)->where('mr_cat_id', 1)->pluck('gid_id')->unique();
        $accGateId = collect($query)->whereNotIn('mr_cat_id', [1])->pluck('gid_id')->unique();
        // st inventory
        if (count($giId) > 0) {
            $stInventory = DB::table('mbm_store_inventory.st_inventory')
                ->select('ware_house_id', 'bin_id', 'roll', 'inspection_type', 'item_id', 'gate_in_details_id', DB::raw("CONCAT_WS('-', gate_in_details_id, item_id) as uniq_item"))
                ->whereIn('gate_in_id', $giId)
                ->get()
                ->keyBy('uniq_item');
        } else {
            $stInventory = [];
        }
        // dd($fabricGateId, $accGateId);
        if (count($fabricGateId) > 0) {
            $fabricInfo = DB::table('mbm_store_inventory.st_inspection_fabric')
                ->select('gi_child_id', 'sup_roll_no', 'shrinkage_group', 'shade', 'roll_no', 'act_yds', 'inv_yds')
                ->whereIn('gi_child_id', $fabricGateId)
                ->get()
                ->groupBy('gi_child_id', true);
        } else {
            $fabricInfo = [];
        }

        if (count($accGateId) > 0) {
            $accInfo = DB::table('mbm_store_inventory.st_accessories_details')
                ->select('gate_in_details_id', 'mr_cat_item_id', 'pi_uom_id', 'clr_id', 'tex_id', 'brand', 'size_length', 'size_id', 'size', 'receive_qty', 'qty')
                ->whereIn('gate_in_details_id', $accGateId)
                ->get()
                ->groupBy('gate_in_details_id', true);
            $accInspection = DB::table('mbm_store_inventory.st_accessories_inspection_summary')
                ->select('gate_in_id', DB::raw("CONCAT_WS('-', gi_child_id, mr_cat_item_id) as uniq_item"), 'inspection_result', 'one_pt_five_status')
                ->whereIn('gate_in_id', $accGiId)
                ->get()->keyBy('uniq_item');
        } else {
            $accInfo = [];
            $accInspection = [];
        }

        // dd($fabricInfo[453], $accInfo);
        $query = collect($query)->map(function ($q) use ($getBuyer, $getSupplier, $getItem, $getUser, $getUom, $fabricInfo, $accInfo, $getUnit, $stInventory, $accInspection) {
            $q->unit = $getUnit[$q->unit_id]['hr_unit_short_name'] ?? '';
            $q->uom = $getUom[$q->pi_uom_id]->measurement_name ?? 'Piece';
            $q->buyer_name = $getBuyer[$q->mr_buyer_b_id]->b_shortname;
            $q->supplier_name = $getSupplier[$q->mr_supplier_id]->sup_name;
            $q->user = $getUser[$q->received_by] ?? '';
            $q->item_name = $getItem[$q->mr_cat_item_id]->item_name;
            $q->challan_no = $q->challan_no != '' ? $q->challan_no : $q->inv_no;
            if ($q->mr_cat_id == 1) {
                $q->details = $fabricInfo[$q->gid_id] ?? [];
                $q->total_qty = collect($q->details)->sum('inv_yds') ?? 0;
                $q->fib_bin = $stInventory[$q->gid_id . '-' . $q->mr_cat_item_id] ?? [];
                if (count($q->details) > 0) {
                    $q->mr_cat_id == 2;
                }
            } else {
                $q->details = $accInfo[$q->gid_id] ?? [];
                $q->total_qty = collect($q->details)->sum('qty') ?? 0;
                $acc_inspection = $accInspection[$q->gid_id . '-' . $q->mr_cat_item_id] ?? '';
                $q->acc_inspection = 'Padding';
                if ($acc_inspection != '') {
                    if ($acc_inspection->inspection_result == 1) {
                        $q->acc_inspection = 'Pass';
                    } elseif ($acc_inspection->inspection_result == 2) {
                        $q->acc_inspection = 'Fail';
                    }
                }
                $acc_bin = $stInventory[$q->gid_id . '-' . $q->mr_cat_item_id] ?? '';
                $q->acc_bin = 'Pending';
                if ($acc_bin != '') {
                    $q->acc_bin = 'Done';
                }
            }
            $q->details_count = count($q->details);
            return $q;
        });
        $challanData = collect($query)->groupBy('challan_no', true)
            ->map(function ($q, $k) {
                $pd = $q->first();
                $p = (object)[];
                $p->challan_no = $pd->challan_no;
                $p->unit = $pd->unit;
                $p->receive_date = $pd->receive_date;
                $p->supplier_name = $pd->supplier_name;
                $p->buyer_name = $pd->buyer_name;
                $p->user = $pd->user;
                $p->value = $q;
                return $p;
            });
        return $challanData;
    }

    public function challanItem(Request $request)
    {
        $data['type'] = 'error';
        try {
            if ($request->challan_id == null || $request->challan_id == '') {
                $data['message'] = "Challan Not found!";
            } else {
                $data['value'] = DB::table('mbm_store_inventory.gate_in as gi')
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gi.id', 'gid.gate_in_id')
                    ->leftJoin('mr_cat_item as i', 'gid.mr_cat_item_id', 'i.id')
                    ->where('gi.id', $request->challan_id)
                    ->select('gid.mr_cat_item_id as value', 'i.item_name as label', 'gi.mr_cat_id')
                    ->where('gid.mr_cat_item_id', '!=', NULL)
                    ->get()
                    ->unique('value')
                    ->values()
                    ->toArray();
                $data['type'] = 'success';
            }
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function challanInv(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        $input = $request->all();
        try {
            if ($request->challan_id == null || $request->challan_id == '') {
                $data['message'] = "Challan Not found!";
                return response()->json($data);
            }
            $items = json_decode($request->item);
            if (!isset($items->value) || $items->value == '') {
                $data['message'] = "Item Not found!";
                return response()->json($data);
            }
            $cat = $items->mr_cat_id;
            $getInv = DB::table('mbm_store_inventory.st_inventory as si')
                ->select('id', 'roll', 'acc_code', 'bin_id', 'ware_house_id')
                ->where('si.gate_in_id', $request->challan_id)
                ->whereNotNull('si.bin_id')
                ->whereNotNull('si.ware_house_id')
                ->get();

            if ($items->mr_cat_id == '1') {
                $getInvRoll = collect($getInv)->keyBy('roll');
                $invQuery = DB::table('mbm_store_inventory.fabric_color_rolls as sif')
                    ->select('sif.id', 'sif.sup_roll_no', 'sif.roll_no', 'sif.inv_yds', 'sif.inv_yds as qty', 'sif.inv_mtr as inv_mtr', 'sif.act_yds', 'sif.shrinkage_group', 'sif.shade', 'mr_style.stl_no', 'o.order_code', 'c.clr_name', DB::raw("'0' as checked"), DB::raw("CONCAT_WS('-', c.clr_name, c.clr_addt_name) as clr_add_name"), 'o.order_qty as garments_qty', 'gid.cm_pi_details_id', 'gid.pi_unit_price', 'gid.pi_id', 'c.clr_id', 'sif.order_id', 'gid.mr_cat_item_id as item_id', 'sif.gi_details_id as gid_id', 'sif.gi_id', 'sif.stl_id', 'gi.mr_supplier_id as sup_id', 'gi.mr_buyer_b_id as b_id', 'gid.pi_uom_id as uom_id', 'gi.challan_no', 'sif.art_id', 'gid.mr_order_bom_costing_booking_id as bom_id', DB::raw('CASE WHEN gid.garment_qty > 0 THEN gid.garment_qty ELSE o.order_qty END as item_order_qty'), 'a.art_name', 'gi.send_status', 'sif.binable')
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gid.id', 'sif.gi_details_id')
                    ->leftJoin('mr_article as a', 'a.id', 'sif.art_id')
                    ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', 'gid.gate_in_id')
                    ->leftJoin('mr_style', 'mr_style.stl_id', 'sif.stl_id')
                    ->leftJoin('mr_order_entry as o', 'o.order_id', 'sif.order_id')
                    ->leftJoin('mr_material_color as c', 'sif.aw_clr_id', 'c.clr_id')
                    // ->whereIn('gi.receiver_unit_id', auth()->user()->unit_permissions())

                    ->when(isset($input['unit_id']), function ($q) use ($input) {
                        $q->where('sif.unit_id', $input['unit_id']);
                    })
                    // ->when(function ($q) {
                    //     // if ($q->send_sataus == 1) {
                    //     //     return $q->where('sif.binable', 1);
                    //     // }
                    //     return $q->send_sataus == 1;
                    //     // 'gi.send_status' == 1
                    // }, function($q) {
                    //     return $q->where('sif.binable',1);
                    // })
                    // // ->where('sif.binable',1)
                    ->where('gi.id', $request->challan_id)
                    ->where('gid.mr_cat_item_id', $items->value);
                $invData = $invQuery->get()->filter(function ($roll) {
                    // dd($roll);
                    if ($roll->send_status == 1 || $roll->binable) {
                        return true;
                    } else if ($roll->send_status == 2) {
                        return true;
                    } else {
                        return false;
                    }
                });
                // dd($invData);
                $getBin = DB::table('mbm_store_inventory.st_bin')
                    ->pluck('name', 'id');
                // if(count($getInvRoll) > 0){
                $invData = $invData->map(function ($data) use ($getInvRoll, $getBin) {
                    $invRoll = $getInvRoll[$data->roll_no] ?? '';
                    $data->already_bin = isset($getInvRoll[$data->roll_no]) ? true : false;
                    $data->bin_name = '';
                    if ($invRoll != '') {
                        $data->bin_name = $getBin[$invRoll->bin_id] ?? '';
                    }
                    return $data;
                });
                // }

            } else {
                $getInvAcc = collect($getInv)->pluck('acc_code');
                $invQuery = DB::table("mbm_store_inventory.st_accessories_inspection_summary as a")
                    ->select('a.id', "a.acc_code", "a.inspection_id", "a.received_qty as qty", "stl.stl_no", 'ord.order_code', 'c.clr_name', DB::raw("'0' as checked"), DB::raw("CONCAT_WS('-', c.clr_name, c.clr_addt_name) as clr_add_name"), 'ord.order_qty as garments_qty', 'gd.cm_pi_details_id', 'gd.pi_unit_price', 'gd.pi_id', 'gd.clr_id', 'gd.order_id', 'gd.mr_cat_item_id as item_id', 'a.gi_child_id as gid_id', 'gd.gate_in_id as gi_id', 'a.stl_id', 'g.mr_supplier_id as sup_id', 'g.mr_buyer_b_id as b_id', 'gd.pi_uom_id as uom_id', 'g.challan_no', 'gd.mr_order_bom_costing_booking_id as bom_id', DB::raw('CASE WHEN gd.garment_qty > 0 THEN gd.garment_qty ELSE ord.order_qty END as item_order_qty'))
                    ->leftJoin("mbm_store_inventory.gate_in_details as gd", "a.gi_child_id", "gd.id")
                    ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "gd.gate_in_id")
                    ->leftJoin("mr_order_entry as ord", "ord.order_id", "gd.order_id")
                    ->leftJoin("mr_style as stl", "stl.stl_id", "a.stl_id")
                    ->leftJoin('mr_material_color as c', 'gd.clr_id', 'c.clr_id')
                    ->where(function ($q) {
                        $q->where("a.inspection_result", 1)
                            ->orWhere("a.nc_inspection_result", 1);
                    })
                    ->where('g.id', $request->challan_id)
                    ->where('gd.mr_cat_item_id', $items->value);
                // if(count($getInvAcc) > 0){
                //     $invQuery->whereNotIn('acc_code', $getInvAcc);
                // }
                $invData = $invQuery->get();

                // if(count($getInvAcc) > 0) {
                $invData = $invData->map(function ($data) use ($getInvAcc) {
                    $data->already_bin = in_array($data->roll_no, $getInvAcc->toArray());

                    return $data;
                });
                // }
            }
            $data['value'] = $invData;
            // $data['input'] = $request->all();
            $data['type'] = 'success';

            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function updated_roll_details_report($input)
    {
        $styles             = isset($input['styles']) ? $input['styles'] : [];
        $orders             = isset($input['orders']) ? $input['orders'] : [];
        $from_date          = isset($input['from_date']) ? $input['from_date'] : '';
        $to_date            = isset($input['to_date']) ? $input['to_date'] : '';

        $art_name             = isset($input['art_name']) ? $input['art_name'] : '';
        $clr_name             = isset($input['clr_name']) ? $input['clr_name'] : '';
        $shade              = isset($input['shade'])  ? $input['shade'] : '';
        $shrinkage_group    = isset($input['shrinkage_group']) ? $input['shrinkage_group'] : '';

        $orders = DB::table('mr_order_entry as o')
            ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->join('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
            ->selectRaw("o.order_id,o.order_code,s.stl_no,b.b_shortname")
            ->when(count($styles) > 0, function ($q) use ($styles) {
                $q->whereIn('o.mr_style_stl_id', $styles);
            })
            ->when(count($orders) > 0, function ($q) use ($orders) {
                $q->whereIn('o.order_id', $orders);
            })
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('o.order_delivery_date', [$from_date, $to_date]);
            })
            ->get()
            ->keyBy('order_id');

        $rolls = DB::table('mbm_store_inventory.st_inventory as inv')
            ->join('mbm_store_inventory.st_inspection_fabric as f', 'inv.item_inspection_id', 'f.id')
            ->join('mr_material_color as c', 'inv.clr_id', 'c.clr_id')
            ->join('mbm_store_inventory.gate_in_details as gid', 'f.gi_child_id', 'gid.id')
            ->join('mbm_store_inventory.st_inspection_fabric_child as ic', 'ic.inspection_fabric_id', 'f.id')
            ->join('mr_article as a', 'gid.art_id', 'a.id')
            ->selectRaw("inv.roll,c.clr_name,c.clr_code,c.clr_addt_name,a.art_name,inv.order_id,f.shade,f.shrinkage_group,f.fabric_length,f.fabric_width,f.inv_yds,inv.remaining_qty,
            AVG(ic.shrinkage_length) as shrinkage_length,
            AVG(ic.shrinkage_width) as shrinkage_width")
            ->whereNotNull('ic.shrinkage_length')
            ->whereIn('inv.order_id', collect($orders)->pluck('order_id')->all())
            ->when($clr_name, function ($q) use ($clr_name) {
                $q->where('c.clr_name', 'LIKE', "%{$clr_name}%");
            })
            ->when($art_name, function ($q) use ($art_name) {
                $q->where('a.art_name', 'LIKE', "%{$art_name}%");
            })
            ->when($shade, function ($q) use ($shade) {
                $q->where('f.shade', $shade);
            })
            ->when($shrinkage_group, function ($q) use ($shrinkage_group) {
                $q->where('f.shrinkage_group', $shrinkage_group);
            })
            ->groupBy('inv.item_inspection_id')
            ->orderBy('inv.id', 'asc')
            ->get();


        return compact('orders', 'rolls');
    }

    public function articleList(Request $request)
    {
        $searchText = $request->search_text;
        $articles = DB::table('mr_article')->where('art_name', 'LIKE', "%{$searchText}%")->select('art_name')->distinct()->get();
        return response()->json($articles);
    }

    public function colorList(Request $request)
    {
        $searchText = $request->search_text;
        $colors = DB::table('mr_material_color')
            // ->where(function($c) use ( $searchText){
            // $c
            ->where('clr_name', 'like', "%{$searchText}%")
            // ->orWhere('clr_code','like',"%{$searchText}%")
            // ->orWhere('clr_addt_name','like',"%{$searchText}%");
            // })
            ->select("clr_name")
            // CONCAT_WS(' | ', NULLIF(clr_name, ''), NULLIF(clr_code, ''), NULLIF(clr_addt_name, '')) as clr_name
            ->distinct()
            ->get();
        return response()->json($colors);
    }

    public function erp_issue_received_report($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

        if($input['category'] == 1){
            $query = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->select(
                    'gi.receive_date',
                    'gi.mr_supplier_id',
                    'gi.mr_buyer_b_id as buyer_id',
                    'gi.pkg_uom_id',
                    'gi.challan_no',
                    'gi.package',
                    DB::raw("COALESCE(fcr.gi_order_id,fcr.order_id) as order_id"),
                    'fcr.gi_clr_id as clr_id',
                    'gi.id as gi_id',
                    'gi.direct_status',
                    'gi.gate_in_code',
                    'gi.import_master_id',
                    'fcr.unit_id','fcr.bin_id','b.name as bin','b.warehouse_id','w.name as warehouse',
                    DB::raw("
                    SUM(
                        CASE
                            WHEN fcr.ref_act_yds IS NOT NULL THEN fcr.ref_act_yds
                            ELSE fcr.inv_yds
                        END
                    ) as receive_qty
                "),
                    DB::raw('count(fcr.roll_no) as roll'),
                    DB::raw("CONCAT_WS('-', CASE WHEN fcr.gi_order_id IS NOT NULL THEN fcr.gi_order_id ELSE fcr.order_id END,
                     CASE WHEN fcr.aw_clr_id > 0 THEN fcr.aw_clr_id ELSE 'n/a' END, fcr.unit_id,IFNULL(fcr.bin_id,0)) as ocu_key"),
                    'fcr.art_id'
                )
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as w', 'fcr.warehouse_id', '=', 'w.id')
                ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                    $q->whereBetween('gi.receive_date', [$from_date, $to_date]);
                })
                ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    $q->whereIn('fcr.unit_id', $input['unit']);
                })
                ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                    $q->where('b.warehouse_id', $input['warehouse_id']);
                })
                ->when(isset($input['bin_id']) && count($input['bin_id']), function ($q) use ($input) {
                    $q->whereIn('fcr.bin_id', $input['bin_id']);
                })
                ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                    $q->whereIn('gi.mr_buyer_b_id', $input['buyers']);
                })
                ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                    $q->where(function ($query) use ($input) {
                        $query->whereIn('fcr.gi_order_id', $input['orders'])
                            ->orWhere(function ($q2) use ($input) {
                                $q2->whereNull('fcr.gi_order_id')
                                    ->whereIn('fcr.order_id', $input['orders']);
                            });
                    });
                })->whereIn('fcr.roll_type', [1, 3])
                ->whereNotNull('fcr.created_at')
                ->groupBy('ocu_key')
                ->get();

            $query2 = DB::table('mbm_store_inventory.st_issue_roll as sir')
            ->leftJoin('mbm_store_inventory.st_issue_details as sid','sir.issue_details_id','sid.id')
            ->leftJoin('mbm_store_inventory.st_issue as si', 'sid.issue_id', 'si.id')
            ->leftJoin('mbm_store_inventory.st_requisition as sr', 'si.requisition_id', 'sr.id')
            // ->leftJoin('mr_order_entry as o', 'sid.order_id', 'o.order_id')
            // ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin("mr_cat_item as i", "i.id", "sid.item_id")
            ->join('mbm_store_inventory.st_inventory as sinv','sir.roll_no','sinv.roll')
            ->join('mbm_store_inventory.fabric_color_rolls as fcr','sir.roll_no','fcr.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'fcr.warehouse_id', '=', 'w.id')
            ->selectRaw(
                // "s.stl_no, o.order_code, o.order_qty,
                "gi.receive_date,
                    gi.mr_supplier_id,
                    gi.pkg_uom_id,
                    gi.challan_no,
                    gi.package,
                    gi.id as gi_id,
                    gi.direct_status,
                    gi.gate_in_code,
                    gi.import_master_id,fcr.bin_id,b.name as bin,b.warehouse_id,w.name as warehouse,
                 SUM(sid.qty) as qty, sid.stock,SUM(fcr.inv_yds - IFNULL(sinv.remaining_qty,0)) as issue_qty,
                 sid.order_id,sid.clr_id,count(sir.roll_no) as issue_roll,count(fcr.roll_no) as roll,
                CONCAT_WS('-',sid.order_id,sid.clr_id,si.unit_id,IFNULL(fcr.bin_id,0)) as ocu_key,
                si.issue_date,
                si.issue_no, sid.approved_consumption, sid.clr_id, si.created_by, sid.uom_id, sid.item_id,
                si.buyer_id, si.unit_id, si.id, sr.requisition_no, si.requisition_id, SUM(
                        CASE
                            WHEN fcr.ref_act_yds IS NOT NULL THEN fcr.ref_act_yds
                            ELSE fcr.inv_yds
                        END
                    ) as receive_qty"
            )
            ->where('si.type',1)
             ->when(isset($from_date) && $from_date != '', function ($q) use ($from_date, $to_date) {
                return $q->whereBetween('si.issue_date', [$from_date, $to_date]);
            })
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('si.unit_id', $input['unit']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('si.buyer_id', $input['buyers']);
            })
             ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                $q->where('b.warehouse_id', $input['warehouse_id']);
            })
            ->when(isset($input['bin_id']) && count($input['bin_id']), function ($q) use ($input) {
                $q->whereIn('fcr.bin_id', $input['bin_id']);
            })
            ->groupBy('ocu_key')
            ->get();

            $dirGateIn = array_unique(array_merge(collect($query)->where('direct_status', '1')->pluck('gi_id')->unique()->all(),collect($query2)->where('direct_status', '1')->pluck('gi_id')->unique()->all()));

            $importMasterIds = array_unique(array_merge(collect($query)->where('direct_status', '0')->pluck('import_master_id')->unique()->all(),collect($query2)->where('direct_status', '0')->pluck('import_master_id')->unique()->all()));

            $orderInfo = [];
            if (!empty($dirGateIn)) {
                $dirGateInOrderInfo = DB::table('mbm_store_inventory.direct_gate_in_child as dgic')
                    ->leftJoin('cm_pi_details as cpd', 'dgic.pi_id', 'cpd.pi_id')
                    ->leftJoin('cm_pi_master as pi', 'cpd.pi_id', 'pi.id')
                    ->leftJoin('cm_pi_size_details as cpsd', 'cpd.id', '=', 'cpsd.cm_pi_details_id')
                    ->leftJoin('mbmcomm.btb_child_pi as bcp', 'cpd.pi_id', 'bcp.cm_pi_master_id')
                    ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                    ->whereIn('dgic.gate_in_id', $dirGateIn)
                    ->select('cpd.id as cm_pi_details_id', 'cpd.order_id', 'cpd.garments_qty as qty',
                        DB::raw('COALESCE(cpsd.clr_id, cpd.clr_id) as clr_id'),
                        'cpd.consumption', 'cpd.mr_cat_item_id as item_id', 'cpd.pi_id',
                        DB::raw('COALESCE(cpsd.pi_qty, cpd.pi_qty) as pi_qty'),'pi.pi_no',
                        DB::raw("CONCAT_WS('-',cpd.order_id, COALESCE(cpsd.clr_id, cpd.clr_id)) as group_key"),
                         'bm.lc_number', 'bm.file_id')
                    ->groupBy(DB::raw('COALESCE(cpsd.id, cpd.id)'))
                    ->get()
                    ->toArray();
                $orderInfo = array_merge($orderInfo, $dirGateInOrderInfo);
            }

            if (!empty($importMasterIds)) {
                $consignmentOrderInfo = DB::table('mbmcomm.import_child as ic')
                    ->leftJoin('mbmcomm.import_child_pi as pi', 'ic.id', 'pi.import_child_id')
                    ->leftJoin('cm_pi_master as pim', 'pi.cm_pi_master_id', 'pim.id')
                    ->leftJoin('mbmcomm.import_child_item_details as pid', 'ic.id', 'pid.import_child_id')
                    ->leftJoin('mbmcomm.btb_child_pi as bcp', 'pi.cm_pi_master_id', 'bcp.cm_pi_master_id')
                    ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                    ->whereIn('ic.import_id', $importMasterIds)
                    ->select(
                        'pi.cm_pi_details_id','pim.pi_no',
                        'pi.order_id',
                        'pi.garment_qty as qty',
                        DB::raw('COALESCE(pid.clr_id, pi.clr_id) as clr_id'),
                        'pi.consumption',
                        'pi.mr_cat_item_id as item_id',
                        'pi.cm_pi_master_id as pi_id',
                        DB::raw('COALESCE(pid.pi_qty, pi.pi_qty) as pi_qty'),
                        DB::raw("CONCAT_WS('-', pi.order_id, COALESCE(pid.clr_id, pi.clr_id)) as group_key"),
                        'bm.lc_number',
                        'bm.file_id',
                        DB::raw('COALESCE(pid.id, pi.id) as coalesced_id')
                    )
                    ->groupBy('pi.order_id', 'clr_id', 'pi.cm_pi_master_id', 'coalesced_id')
                    ->get()->toArray();
                $orderInfo = array_merge($orderInfo, $consignmentOrderInfo);
            }
            $details = collect($orderInfo)->groupBy('group_key');

            // $ordIds = collect($orderInfo)->pluck('order_id')->unique()->all();
            // $ordIds = collect($query)->pluck('gi_order_id')->merge($ordIds)->unique()->all();
            // $issueOrderIds = collect($query2)->pluck('order_id')->unique()->all();
            // $ordIds = collect($ordIds)->merge($issueOrderIds)->unique()->all();
            $ordIds = collect([
                ...collect($orderInfo)->pluck('order_id'),
                ...collect($query)->pluck('order_id'),
                ...collect($query2)->pluck('order_id')
            ])->unique()->values()->all();
            $orders = DB::table('mr_order_entry as o')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('o.order_id', $ordIds)
                ->select('o.order_code', 'o.order_id', 'o.pcd', 'o.mr_style_stl_id as stl_id', 's.stl_no', 'o.order_qty',
                 'o.order_delivery_date', 's.mr_season_se_id as se_id','o.mr_buyer_b_id')
                ->get()
                ->keyBy('order_id');

            // dd($query->keyBy('ocu_key'),$query2->keyBy('ocu_key'));
            $collection1 = $query->keyBy('ocu_key');
            $collection2 = $query2->keyBy('ocu_key');

            $merged = collect($collection1->keys()->merge($collection2->keys())->unique())
            ->mapWithKeys(function ($key) use ($collection1, $collection2) {
                $item1 = $collection1->get($key, []);
                $item2 = $collection2->get($key, []);
                return [$key => array_merge((array) $item1, (array) $item2)];
            });

            $data = collect([]);
            if (count($merged) > 0) {
                $supplier = supplier_by_id();
                $colors = material_color_by_id();
                $buyers = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
                $uoms = uom_by_id();
                $seasons = DB::table('mr_season')->pluck('se_name', 'se_id');
                $items = item_by_id();
                $unit = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
                // $pis = pi_by_id();
                // $file = DB::table('cm_file')->pluck('file_no', 'id');
                $articles = article_by_id();
                // dd($merged['17554-18832-1-0']);
                $data = $merged->map(function ($q) use ($supplier, $buyers, $uoms, $orders, $colors, $seasons, $details, $items, $articles, $unit) {

                    $pi_details = $details[$q['order_id'].'-'.$q['clr_id']] ?? [];
                    $order_details = $orders[$q['order_id']] ?? [];
                    return (array) [
                        "unit_name" => $unit[$q['unit_id']]??null,
                        "receive_date" => $q['receive_date'] ?? null,
                        "issue_date" => $q['issue_date'] ?? null,
                        "supplier" => $supplier[$q['mr_supplier_id']]->sup_name ?? '',
                        "buyer_id" => $q['buyer_id'],
                        "buyer" => $buyers[$q['buyer_id']] ?? null,
                        "challan_no" => $q['challan_no'],
                        "stl_no" =>  $order_details->stl_no ?? null,
                        "pi_no" => isset($pi_details[0]) && isset($pi_details[0]->pi_no) ? $pi_details[0]->pi_no : null,
                        // "lc_number" => isset($pi_details[0])?$pi_details[0]->lc_number:null,
                        "se_id" => isset($order_details->se_id) && $order_details->se_id != null?($seasons[$order_details->se_id]??null):null,
                        "order_code" =>  $order_details->order_code ?? null,
                        "order_qty" =>  $order_details->order_qty ?? null,
                        "pcd" =>  $order_details->pcd ?? null,
                        "order_delivery_date" =>  $order_details->order_delivery_date ?? null,
                        "consumption" => isset($pi_details[0]) && $pi_details[0]->consumption?$pi_details[0]->consumption:null,
                        "pi_qty" => isset($pi_details[0]) && $pi_details[0]->pi_qty?$pi_details[0]->pi_qty:$q['receive_qty'],
                        // "file_no" => (isset($pi_details[0]) && isset($pi_details[0]->file_id) && $file[$pi_details[0]->file_id])?$file[$pi_details[0]->file_id]:null,
                        "item_name" => isset($pi_details[0]) && $pi_details[0]->item_id?$items[$pi_details[0]->item_id]->item_name:'',
                        "color" => isset($colors[$q['clr_id']])
                                    ? trim($colors[$q['clr_id']]->clr_name .
                                        (!empty($colors[$q['clr_id']]->clr_addt_name)
                                            ? " ({$colors[$q['clr_id']]->clr_addt_name})"
                                            : ''
                                        )
                                    )
                                    : '',

                        "art_name" => isset($q['art_id']) ? $articles[$q['art_id']]->art_name : '',
                        "roll" => $q['roll'],
                        "issue_roll" => isset($q['issue_roll']) ? $q['issue_roll'] : null,
                        "package" => $q['package'],
                        "uom" => $uoms[$q['pkg_uom_id']]->measurement_short_name??'',
                        "receive_qty" => $q['receive_qty'] ?? 0,
                        "issue_qty" => isset($q['issue_qty']) ? $q['issue_qty'] : 0,
                        "issue_no" => isset($q['issue_no']) ? $q['issue_no'] : null,
                        'warehouse_id' => $q['warehouse_id'],
                        'warehouse' => $q['warehouse'],
                        'bin' => $q['bin']
                    ];
                })->values()->sortBy(function($item) {
                    return strtotime($item['issue_date'] ?? $item['receive_date']);
                })->all();
            }

            return [
                'values' => $data,
                'category' => $input['category'],
                'report_name' => 'ERP ISSUE & RECEIVE',
                'total_received_qty' => collect($data)->whereBetween('receive_date',[$from_date,$to_date])->sum('receive_qty')??0,
                'total_issued_qty' => collect($data)->whereBetween('issue_date',[$from_date,$to_date])->sum('issue_qty')??0,
            ];
        }
    }

    // public function warehouse_fabric_summary($input)
    // {
    //     $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
    //     $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

    //     $date = isset($input['date']) && !empty($input['date']) ? $input['date'] : '';

    //     $fabricRolls = DB::table("mbm_store_inventory.fabric_color_rolls as fcr")
    //         ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
    //         ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
    //         ->leftJoin('mr_order_entry as o','fcr.gi_order_id','o.order_id')
    //         // ->whereNotNull('b.warehouse_id')
    //          ->where('fcr.inv_yds','>',0)
    //         ->when(isset($input['unit']) && in_array(2,$input['unit']),function($q){
    //             $q->where("fcr.checked",1);
    //         })
    //         ->whereNotExists(function ($query) {
    //             $query->select(DB::raw(1))
    //                 ->from('mbm_store_inventory.st_inventory as sinv')
    //                 ->whereColumn('sinv.roll', 'fcr.roll_no');
    //         })
    //         ->selectRaw("COALESCE(o.mr_buyer_b_id,gi.mr_buyer_b_id) as buyer_id,GROUP_CONCAT(fcr.roll_no SEPARATOR ', ') as roll_no,
    //         b.warehouse_id,SUM(CASE WHEN fcr.act_yds > 0 THEN fcr.act_yds ELSE fcr.inv_yds END) as total_qty,COUNT(fcr.roll_no) as total_roll,
    //         CONCAT_WS('_',IFNULL(b.warehouse_id,0),COALESCE(o.mr_buyer_b_id,gi.mr_buyer_b_id)) as wb_key")
    //         ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
    //             $q->whereIn('fcr.unit_id', $input['unit']);
    //         })
    //         ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
    //             $q->where('b.warehouse_id', $input['warehouse_id']);
    //         })
    //         ->when(isset($input['bin_id']) && count($input['bin_id']), function ($q) use ($input) {
    //             $q->whereIn('fcr.bin_id', $input['bin_id']);
    //         })
    //         ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
    //             $q->whereIn(DB::raw("COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)"), $input['buyers']);
    //         })
    //         ->groupBy('wb_key')
    //         ->get();

    //     $stInventoryRolls = DB::table("mbm_store_inventory.st_inventory as sinv")
    //         ->join("mbm_store_inventory.fabric_color_rolls as fcr",'sinv.roll','fcr.roll_no')
    //         ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
    //         // ->join('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
    //         ->leftJoin('mr_order_entry as o','sinv.order_id','o.order_id')
    //         ->selectRaw("o.mr_buyer_b_id as buyer_id,b.warehouse_id,SUM(sinv.remaining_qty) as total_qty,COUNT(sinv.roll) as total_roll,
    //         GROUP_CONCAT(sinv.roll SEPARATOR ', ') as roll_no,
    //         CONCAT_WS('_',IFNULL(b.warehouse_id,0),o.mr_buyer_b_id) as wb_key")
    //         ->where('sinv.remaining_qty','>',0)
    //         //  ->whereNotNull('b.warehouse_id')
    //         ->when(isset($input['unit']) && in_array(2,$input['unit']),function($q){
    //             $q->where("fcr.checked",1);
    //         })
    //         ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
    //             $q->whereIn('sinv.unit_id', $input['unit']);
    //         })
    //         ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
    //             $q->where('b.warehouse_id', $input['warehouse_id']);
    //         })
    //         ->when(isset($input['bin_id']) && count($input['bin_id']), function ($q) use ($input) {
    //             $q->whereIn('fcr.bin_id', $input['bin_id']);
    //         })
    //         ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
    //             $q->whereIn("o.mr_buyer_b_id", $input['buyers']);
    //         })
    //         ->groupBy('wb_key')
    //         ->get();

    //     $currentInventory = collect($fabricRolls)->merge($stInventoryRolls)->groupBy('wb_key')->map(function($q,$wb_key){
    //         $allRolls = $q->flatMap(function ($item) {
    //             return explode(',', $item->roll_no);
    //         })->map(function ($roll) {
    //             return trim($roll); // remove spaces if any
    //         })->unique()->values()->all();
    //         return [
    //             'total_roll' => $q->sum('total_roll'),
    //             'total_qty' => number_format($q->sum('total_qty'),2,'.',''),
    //             'rolls' => base64_encode(gzcompress(json_encode($allRolls)))
    //         ];
    //     });

    //     $rollReceived = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
    //             ->selectRaw(
    //                 "gi.mr_buyer_b_id as buyer_id,
    //                 b.warehouse_id,
    //                 SUM(CASE WHEN fcr.ref_act_yds IS NOT NULL THEN fcr.ref_act_yds ELSE fcr.inv_yds END) as total_qty,
    //                CONCAT_WS('_',IFNULL(b.warehouse_id,0),gi.mr_buyer_b_id) as wb_key
    //             ")
    //             ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
    //             ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
    //             // ->leftJoin('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
    //             //  ->whereNotNull('b.warehouse_id')
    //             ->when($date, function ($q) use ($date) {
    //                 // $q->whereBetween('gi.receive_date', [$from_date, $to_date]);
    //                 $q->where('gi.receive_date', $date);
    //             })
    //             ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
    //                 $q->whereIn('fcr.unit_id', $input['unit']);
    //             })
    //             ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
    //                 $q->where('b.warehouse_id', $input['warehouse_id']);
    //             })
    //             ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
    //                 $q->whereIn('gi.mr_buyer_b_id', $input['buyers']);
    //             })
    //             ->whereIn('fcr.roll_type', [1, 3])
    //             ->groupBy('wb_key')
    //             ->get()->keyBy('wb_key');

    //     $rollIssue = DB::table('mbm_store_inventory.st_issue_roll as sir')
    //         ->join('mbm_store_inventory.st_issue_details as sid','sir.issue_details_id','sid.id')
    //         ->join('mbm_store_inventory.st_issue as si', 'sid.issue_id', 'si.id')
    //         ->join('mbm_store_inventory.st_inventory as sinv','sir.roll_no','sinv.roll')
    //         ->join('mbm_store_inventory.fabric_color_rolls as fcr','sir.roll_no','fcr.roll_no')
    //         ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
    //         ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
    //         // ->leftJoin('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
    //         ->selectRaw(
    //             "b.warehouse_id,si.buyer_id,
    //              SUM(sid.qty) as qty, sid.stock,SUM(sinv.qty - IFNULL(sinv.remaining_qty,0)) as total_qty,
    //             CONCAT_WS('_',IFNULL(b.warehouse_id,0),si.buyer_id) as wb_key"
    //         )
    //         ->where('si.type',1)
    //         // ->whereNotNull('b.warehouse_id')
    //         ->when($date, function ($q) use ($date) {
    //             $q->where('si.issue_date', $date);
    //         })
    //         ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
    //             $q->whereIn('si.unit_id', $input['unit']);
    //         })
    //         ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
    //             $q->whereIn('si.buyer_id', $input['buyers']);
    //         })
    //          ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
    //             $q->where('b.warehouse_id', $input['warehouse_id']);
    //         })
    //         ->groupBy('wb_key')
    //         ->get()->keyBy('wb_key');

    //     $currentGSLIssue = DB::table("mbm_store_inventory.gsl_challans as gc")
    //     ->join('mbm_store_inventory.gsl_challan_rolls as gcr','gc.id','gcr.gc_id')
    //     ->join('mbm_store_inventory.fabric_color_rolls as fcr','gcr.fcr_id','fcr.id')
    //     ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
    //     ->leftJoin('mr_order_entry as o', 'gcr.final_order_id', '=', 'o.order_id')
    //     ->selectRaw(
    //             "b.warehouse_id,o.mr_buyer_b_id as buyer_id,
    //              SUM(gcr.transfer_qty) as total_qty,
    //             CONCAT_WS('_',IFNULL(b.warehouse_id,0),o.mr_buyer_b_id) as wb_key"
    //         )
    //     ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
    //         $q->whereIn('gc.user_unit_id', $input['unit']);
    //     })
    //     ->when($date, function ($q) use ($date) {
    //         $q->whereBetween('gc.challan_date', [$date.' 00:00:01', $date.' 23:59:59']);
    //     })
    //     ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
    //             $q->where('b.warehouse_id', $input['warehouse_id']);
    //         })
    //     ->groupBy('wb_key')
    //     ->get()
    //     ->keyBy('wb_key');

    //     // $currentGSLIssue = DB::table(DB::raw("
    //     //     (
    //     //         SELECT
    //     //             CONCAT_WS('_', IFNULL(b.warehouse_id, 0), gi.mr_buyer_b_id) as wb_key,
    //     //             b.warehouse_id,
    //     //             gi.mr_buyer_b_id as buyer_id,
    //     //             SUM(CAST(JSON_UNQUOTE(JSON_EXTRACT(a.records, '$.record.inv_yds')) AS DECIMAL(10,2))) as total_inv_yds
    //     //         FROM mbm_store_inventory.roll_activity_logs as a
    //     //         JOIN mbm_store_inventory.fabric_color_rolls as fcr ON a.subject_id = fcr.roll_no
    //     //         LEFT JOIN mbm_store_inventory.gate_in as gi ON fcr.gi_id = gi.id
    //     //         LEFT JOIN mbm_store_inventory.st_bin as b ON fcr.bin_id = b.id
    //     //         WHERE JSON_UNQUOTE(JSON_EXTRACT(a.records, '$.differences.unit_id.new')) = '16'
    //     //         AND a.description = 'Unit change by Internal Roll Transfer'
    //     //         AND a.name = 'Roll (Updated)'
    //     //         AND a.acted_at BETWEEN '{$from_date} 00:00:01' AND '{$to_date} 23:59:59'
    //     //         GROUP BY wb_key

    //     //         UNION ALL

    //     //         SELECT
    //     //             CONCAT_WS('_', IFNULL(b.warehouse_id, 0), gi.mr_buyer_b_id) as wb_key,
    //     //             b.warehouse_id,
    //     //             gi.mr_buyer_b_id as buyer_id,
    //     //             SUM(CAST(JSON_UNQUOTE(JSON_EXTRACT(a.records, '$.record.remaining_qty')) AS DECIMAL(10,2))) as total_inv_yds
    //     //         FROM mbm_store_inventory.roll_activity_logs as a
    //     //         JOIN mbm_store_inventory.fabric_color_rolls as fcr ON a.subject_id = fcr.roll_no
    //     //         LEFT JOIN mbm_store_inventory.gate_in as gi ON fcr.gi_id = gi.id
    //     //         LEFT JOIN mbm_store_inventory.st_bin as b ON fcr.bin_id = b.id
    //     //         WHERE JSON_UNQUOTE(JSON_EXTRACT(a.records, '$.differences.unit_id.new')) = '16'
    //     //         AND a.description = 'Unit change by Internal Roll Transfer'
    //     //         AND a.name = 'Inventory (Updated)'
    //     //         AND a.acted_at BETWEEN '{$from_date} 00:00:01' AND '{$to_date} 23:59:59'
    //     //         GROUP BY wb_key
    //     //     ) as merged_data
    //     // "))
    //     // ->select('wb_key','warehouse_id','buyer_id', DB::raw('SUM(total_inv_yds) as total_inv_yds'))
    //     // ->groupBy('wb_key')
    //     // ->get();

    //     $warehouseIds = collect([
    //             ...collect($fabricRolls)->pluck('warehouse_id'),
    //             ...collect($stInventoryRolls)->pluck('warehouse_id'),
    //             ...collect($rollReceived)->pluck('warehouse_id'),
    //             ...collect($rollIssue)->pluck('warehouse_id'),
    //             ...collect($currentGSLIssue)->pluck('warehouse_id')
    //         ])->unique()->values()->all();
    //     $buyerIds = collect([
    //             ...collect($fabricRolls)->pluck('buyer_id'),
    //             ...collect($stInventoryRolls)->pluck('buyer_id'),
    //             ...collect($rollReceived)->pluck('buyer_id'),
    //             ...collect($rollIssue)->pluck('buyer_id'),
    //             ...collect($currentGSLIssue)->pluck('buyer_id')
    //         ])->unique()->values()->all();

    //     $warehosues = DB::table('mbm_store_inventory.st_warehouse')->whereIn('id',$warehouseIds)->pluck('name','id')->toArray() + ['0' => 'No Warehouse'];
    //     $buyers = DB::table('mr_buyer')->whereIn('b_id',$buyerIds)->pluck('b_name','b_id')->toArray();

    //     $currentGSLIssue = $currentGSLIssue->pluck('total_qty', 'wb_key');

    //     $summary_data = [];

    //     foreach ($warehosues as $warehouse_id => $warehouse) {
    //         $warehouse_summary = [
    //             'id' => $warehouse_id,
    //             'name' => $warehouse,
    //             'buyers' => [],
    //             'total_received' => 0,
    //             'total_issued' => 0,
    //             'total_gsl_issued' => 0,
    //             'total_day_issued' => 0,
    //             'total_inv_roll' => 0,
    //             'total_inv_yds' => 0,
    //         ];

    //         foreach ($buyers as $b_id => $b_name) {
    //             $wb_key = $warehouse_id . '_' . $b_id;

    //             $received = $rollReceived[$wb_key]->total_qty ?? 0;
    //             $issued = $rollIssue[$wb_key]->total_qty ?? 0;
    //             $gsl_issued = $currentGSLIssue[$wb_key] ?? 0; // still zero as per your logic
    //             $inv_roll = $currentInventory[$wb_key]['total_roll'] ?? 0;
    //             $inv_yds = $currentInventory[$wb_key]['total_qty'] ?? 0;
    //             $rolls = $currentInventory[$wb_key]['rolls'] ?? null;

    //             if ($received > 0 || $issued > 0 || $inv_roll > 0 || $inv_yds > 0) {
    //                 $warehouse_summary['buyers'][$b_id] = [
    //                     'b_id' => $b_id,
    //                     'b_name' => $b_name,
    //                     'received' => $received,
    //                     'issued' => $issued,
    //                     'gsl_issued' => $gsl_issued,
    //                     'total_day_issued' => $issued + $gsl_issued,
    //                     'inv_roll' => $inv_roll,
    //                     'inv_yds' => $inv_yds,
    //                     'rolls' => $rolls
    //                 ];

    //                 $warehouse_summary['total_received'] += $received;
    //                 $warehouse_summary['total_issued'] += $issued;
    //                 $warehouse_summary['total_gsl_issued'] += $gsl_issued;
    //                 $warehouse_summary['total_day_issued'] += $issued + $gsl_issued;
    //                 $warehouse_summary['total_inv_roll'] += $inv_roll;
    //                 $warehouse_summary['total_inv_yds'] += $inv_yds;
    //             }
    //         }

    //         if (!empty($warehouse_summary['buyers'])) {
    //             $summary_data[$warehouse_id] = $warehouse_summary;
    //         }
    //     }

    //     return array_values($summary_data);
    // }

    public function fabric_current_inventory($input)
    {

        $fabricRolls = DB::table("mbm_store_inventory.fabric_color_rolls as fcr")
            ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->leftJoin('mr_order_entry as o','fcr.gi_order_id','o.order_id')
            // ->whereNotNull('b.warehouse_id')
             ->where('fcr.inv_yds','>',0)
            ->when(isset($input['unit']) && in_array(2,$input['unit']),function($q){
                $q->where("fcr.checked",1);
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('mbm_store_inventory.st_inventory as sinv')
                    ->whereColumn('sinv.roll', 'fcr.roll_no');
            })
            ->selectRaw("COALESCE(o.mr_buyer_b_id,gi.mr_buyer_b_id) as buyer_id,GROUP_CONCAT(fcr.roll_no SEPARATOR ', ') as roll_no,
            b.warehouse_id,SUM(CASE WHEN fcr.act_yds > 0 THEN fcr.act_yds ELSE fcr.inv_yds END) as total_qty,COUNT(fcr.roll_no) as total_roll,
            CONCAT_WS('_',IFNULL(b.warehouse_id,0),COALESCE(o.mr_buyer_b_id,gi.mr_buyer_b_id)) as wb_key")
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('fcr.unit_id', $input['unit']);
            })
            ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                $q->where('b.warehouse_id', $input['warehouse_id']);
            })
            ->when(isset($input['bin_id']) && count($input['bin_id']), function ($q) use ($input) {
                $q->whereIn('fcr.bin_id', $input['bin_id']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn(DB::raw("COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)"), $input['buyers']);
            })
            ->groupBy('wb_key')
            ->get();

        $stInventoryRolls = DB::table("mbm_store_inventory.st_inventory as sinv")
            ->join("mbm_store_inventory.fabric_color_rolls as fcr",'sinv.roll','fcr.roll_no')
            ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            // ->join('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
            ->leftJoin('mr_order_entry as o','sinv.order_id','o.order_id')
            ->selectRaw("o.mr_buyer_b_id as buyer_id,b.warehouse_id,SUM(sinv.remaining_qty) as total_qty,COUNT(sinv.roll) as total_roll,
            GROUP_CONCAT(sinv.roll SEPARATOR ', ') as roll_no,
            CONCAT_WS('_',IFNULL(b.warehouse_id,0),o.mr_buyer_b_id) as wb_key")
            ->where('sinv.remaining_qty','>',0)
            //  ->whereNotNull('b.warehouse_id')
            ->when(isset($input['unit']) && in_array(2,$input['unit']),function($q){
                $q->where("fcr.checked",1);
            })
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('sinv.unit_id', $input['unit']);
            })
            ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                $q->where('b.warehouse_id', $input['warehouse_id']);
            })
            ->when(isset($input['bin_id']) && count($input['bin_id']), function ($q) use ($input) {
                $q->whereIn('fcr.bin_id', $input['bin_id']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn("o.mr_buyer_b_id", $input['buyers']);
            })
            ->groupBy('wb_key')
            ->get();

        $currentInventory = collect($fabricRolls)->merge($stInventoryRolls)->groupBy('wb_key')->map(function($q,$wb_key){
            $allRolls = $q->flatMap(function ($item) {
                return explode(',', $item->roll_no);
            })->map(function ($roll) {
                return trim($roll); // remove spaces if any
            })->unique()->values()->all();
            return [
                'total_roll' => $q->sum('total_roll'),
                'total_qty' => number_format($q->sum('total_qty'),2,'.',''),
                'rolls' => base64_encode(gzcompress(json_encode($allRolls)))
            ];
        });

        $warehouseIds = collect([
                ...collect($fabricRolls)->pluck('warehouse_id'),
                ...collect($stInventoryRolls)->pluck('warehouse_id')
            ])->unique()->values()->all();
        $buyerIds = collect([
                ...collect($fabricRolls)->pluck('buyer_id'),
                ...collect($stInventoryRolls)->pluck('buyer_id')
            ])->unique()->values()->all();

        $warehosues = DB::table('mbm_store_inventory.st_warehouse')->whereIn('id',$warehouseIds)->pluck('name','id')->toArray() + ['0' => 'No Warehouse'];
        $buyers = DB::table('mr_buyer')->whereIn('b_id',$buyerIds)->pluck('b_name','b_id')->toArray();

        $summary_data = [];

        foreach ($warehosues as $warehouse_id => $warehouse) {
            $warehouse_summary = [
                'id' => $warehouse_id,
                'name' => $warehouse,
                'buyers' => [],
                'total_inv_roll' => 0,
                'total_inv_yds' => 0,
            ];

            foreach ($buyers as $b_id => $b_name) {
                $wb_key = $warehouse_id . '_' . $b_id;

                $inv_roll = $currentInventory[$wb_key]['total_roll'] ?? 0;
                $inv_yds = $currentInventory[$wb_key]['total_qty'] ?? 0;
                $rolls = $currentInventory[$wb_key]['rolls'] ?? null;

                if ($inv_roll > 0 || $inv_yds > 0) {
                    $warehouse_summary['buyers'][$b_id] = [
                        'b_id' => $b_id,
                        'b_name' => $b_name,
                        'inv_roll' => $inv_roll,
                        'inv_yds' => $inv_yds,
                        'rolls' => $rolls
                    ];

                    $warehouse_summary['total_inv_roll'] += $inv_roll;
                    $warehouse_summary['total_inv_yds'] += $inv_yds;
                }
            }

            if (!empty($warehouse_summary['buyers'])) {
                $summary_data[$warehouse_id] = $warehouse_summary;
            }
        }

        return array_values($summary_data);
    }

    private function _parseStringAsArray(String $string)
    {
        $string = str_replace(['[', ']', '"', 'null'], '', $string);
        // dump($string, strlen($string), strpos($string, ','));
        if (strlen($string) == 1 && strpos($string, ',') !== false) {
            // dump('Y');
            $string = str_replace(',', '', $string);
        }
        if (strlen($string) == 0) {
            return [];
        }

        return collect(explode(',', $string))->map(function ($item) {
            return trim($item);
        })->toArray();
    }

    public function warehouse_fabric_summary($input)
    {
        $fromDate = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $toDate = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

        $date = isset($input['date']) && !empty($input['date']) ? $input['date'] : '';
        if ($date == '') {
            $date = $fromDate;
        }

        $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();
        $fabrics = $FPIItems[McatItem::ITEM_FABRIC]; // 23 refers to Fabric
        $pocketings = $FPIItems[McatItem::ITEM_POCKETING]; // 24 refers to pocketing
        $interlinings = $FPIItems[McatItem::ITEM_INTERLINING]; // 58 refers to interlining

        $items = array_merge($fabrics, $pocketings, $interlinings);

        $dailyClosingServiceInstance = new DailyClosingService();
        
        $openingStock = $dailyClosingServiceInstance->getOpening(Carbon::parse($fromDate)->subDay(), (int) $input['unit'][0], ['buyer_id' => $input['buyers']??[], 'warehouse_id' => $input['warehouse_id']??[]]);

        // dd(Carbon::parse($fromDate)->subDay(), $openingStock);

        // dd($openingStock);
        $openingStockItemWise = $openingStock->groupBy('wb_key')->map(function ($q, $wb_key) {
            // Yds
            $fabric = $q->sum('fabric_total_yds');
            $pocketing = $q->sum('pocketing_total_yds');
            $interlining = $q->sum('interlining_total_yds');
            $total = $fabric + $pocketing + $interlining;

            // Roll Counts
            $fabricRollCounts = $q->sum('fabric_roll_count');
            $pocketingRollCounts = $q->sum('pocketing_roll_count');
            $interliningRollCounts = $q->sum('interlining_roll_count');

            // Rolls
            $fabricRolls = $this->_parseStringAsArray($q->pluck('fabric_roll_no'));
            $pocketingRolls = $this->_parseStringAsArray($q->pluck('pocketing_roll_no'));
            $interliningRolls = $this->_parseStringAsArray($q->pluck('interlining_roll_no'));
            $interliningRollCounts = $q->sum('interlining_roll_count');

            // DCFs
            $fabricDcfs = $this->_parseStringAsArray($q->pluck('fabric_dcf'));
            $pocketingDcfs = $this->_parseStringAsArray($q->pluck('pocketing_dcf'));
            $interliningDcfs = $this->_parseStringAsArray($q->pluck('interlining_dcf'));
            // dd($fabricRolls, $pocketingRolls, $interliningRolls);

            return [
                McatItem::ITEM_FABRIC => number_format($fabric, 2,'.',''),
                McatItem::ITEM_POCKETING => number_format($pocketing, 2,'.',''),
                McatItem::ITEM_INTERLINING => number_format($interlining, 2,'.',''),
                'other' => number_format($q->sum('other_total_yds'),2,'.',''),
                'total' => number_format($total, 2,'.',''),
                '_total' => number_format($q->sum('total_qty'),2,'.',''),
                'fabric_count' => $fabricRollCounts,
                'pocketing_count' => $pocketingRollCounts,
                'interlining_count' => $interliningRollCounts,
                'fabric_rolls' => $fabricRolls,
                'pocketing_rolls' => $pocketingRolls,
                'interlining_rolls' => $interliningRolls,
                'fabric_dcf' => $fabricDcfs,
                'pocketing_dcf' => $pocketingDcfs,
                'interlining_dcf' => $interliningDcfs,
            ];
        });
        // dd($openingStockItemWise);

        // dd(array_keys($openingStockItemWise->toArray()));

        // rdump($openingStockItemWise);
        // dd($openingStock['2_44'], $openingStockItemWise['2_44']);
        $openingStock = $openingStockItemWise->map(function ($item) {
            return $item['total'];
        });
        // dd($openingStockItemWise, $openingStock);
        // dump($openingStockItemWise, $openingStock);
            
        // dump($openingFabricRolls, $openingInventoryRolls, $openingStock, $openingStockItemWise);

        ///
        $currentDate = date('Y-m-d');
        list($dateRangeFabricRolls,$dateRangeGSLIssue,$dateRangeRollWarehouseBuyer) = [[],[],[]];

        $rollReceiveService = new RollReceiveService();
        
        $initialReceiveSub = $rollReceiveService->getReceiveDateSubQuery($rollReceiveService::OPERATION_INITIAL_INVENTORY, 'MIN');

        $rollReceived = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->selectRaw(
                    "gi.mr_buyer_b_id as buyer_id,
                    b.id as warehouse_id,
                    SUM(CASE WHEN fcr.ref_act_yds IS NOT NULL THEN fcr.ref_act_yds ELSE fcr.inv_yds END) as total_qty,
                   CONCAT_WS('_',IFNULL(b.id,0),gi.mr_buyer_b_id) as wb_key,
                   -- FABRIC
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN fcr.roll_no END SEPARATOR ', ') AS fabric_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") AND fcr.act_yds > 0 THEN fcr.act_yds ELSE 0 END)
                    + SUM(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") AND (fcr.act_yds <= 0 OR fcr.act_yds IS NULL) THEN fcr.inv_yds ELSE 0 END) AS fabric_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN 1 END) AS fabric_roll_count,

                    -- POCKETING
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN fcr.roll_no END SEPARATOR ', ') AS pocketing_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") AND fcr.act_yds > 0 THEN fcr.act_yds ELSE 0 END)
                    + SUM(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") AND (fcr.act_yds <= 0 OR fcr.act_yds IS NULL) THEN fcr.inv_yds ELSE 0 END) AS pocketing_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN 1 END) AS pocketing_roll_count,

                    -- INTERLINING
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN fcr.roll_no END SEPARATOR ', ') AS interlining_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") AND fcr.act_yds > 0 THEN fcr.act_yds ELSE 0 END)
                    + SUM(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") AND (fcr.act_yds <= 0 OR fcr.act_yds IS NULL) THEN fcr.inv_yds ELSE 0 END) AS interlining_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN 1 END) AS interlining_roll_count
                ")
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                // ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as b', 'fcr.warehouse_id', '=', 'b.id')
                ->joinSub($initialReceiveSub, 'rr', function ($join) {
                    $join->on('rr.unit_id', '=', 'fcr.unit_id')
                            ->on('rr.roll_no', '=', 'fcr.roll_no');
                })
                ->whereBetween('rr.receive_date', [$fromDate, $toDate])
                // ->whereBetween('gi.receive_date', [$fromDate, $toDate])
                // ->when(isset($input['unit']) && in_array(2,$input['unit']), function($q) {
                //     $q->where("fcr.checked", 1);
                // })
                ->where('gi.packing_status', 2)
                ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    $q->whereIn('fcr.unit_id', $input['unit']);
                })
                ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                    $q->where('b.id', $input['warehouse_id']);
                })
                ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                    $q->whereIn('gi.mr_buyer_b_id', $input['buyers']);
                })
                // ->where('gi.mr_buyer_b_id', 68)
                ->whereIn('fcr.roll_type', [1, 3])
                ->groupBy('wb_key')
                ->get()->keyBy('wb_key');

                // dd($rollReceived->pluck('nci_rolls'));

        $transferFloatingReceiveRejectInformations = DB::table('mbm_production.pr_challan_master as m')
            ->selectRaw("
                m.unit_id as from_unit,
                m.to_unit_id,
                c.order_id,
                COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id) AS buyer_id,

                -- STATUS TOTAL QTY
                SUM(CASE WHEN m.store_rcv_status = 1 THEN c.inv_yds ELSE 0 END) AS floating_total_yds,
                SUM(CASE WHEN m.store_rcv_status = 2 THEN c.inv_yds ELSE 0 END) AS received_total_yds,
                SUM(CASE WHEN m.store_rcv_status = 3 THEN c.inv_yds ELSE 0 END) AS rejected_total_yds,

                -- STATUS TOTAL ROLLS
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 1 THEN fcr.roll_no END) AS floating_total_rolls,
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 2 THEN fcr.roll_no END) AS received_total_rolls,
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 3 THEN fcr.roll_no END) AS rejected_total_rolls,

                -- STATUS ROLL NUMBERS
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 1 THEN fcr.roll_no END SEPARATOR ', ') AS floating_roll_no,
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 2 THEN fcr.roll_no END SEPARATOR ', ') AS received_roll_no,
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 3 THEN fcr.roll_no END SEPARATOR ', ') AS rejected_roll_no,

                -- FABRIC YDS
                SUM(CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN c.inv_yds ELSE 0 END) AS fabric_floating_yds,
                SUM(CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN c.inv_yds ELSE 0 END) AS fabric_received_yds,
                SUM(CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN c.inv_yds ELSE 0 END) AS fabric_rejected_yds,

                -- FABRIC ROLL COUNT
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN fcr.roll_no END) AS fabric_floating_rolls,
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN fcr.roll_no END) AS fabric_received_rolls,
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN fcr.roll_no END) AS fabric_rejected_rolls,

                -- FABRIC ROLL NUMBERS
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS fabric_floating_roll_no,
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS fabric_received_roll_no,
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS fabric_rejected_roll_no,

                -- POCKETING YDS
                SUM(CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN c.inv_yds ELSE 0 END) AS pocketing_floating_yds,
                SUM(CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN c.inv_yds ELSE 0 END) AS pocketing_received_yds,
                SUM(CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN c.inv_yds ELSE 0 END) AS pocketing_rejected_yds,

                -- POCKETING ROLL COUNT
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN fcr.roll_no END) AS pocketing_floating_rolls,
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN fcr.roll_no END) AS pocketing_received_rolls,
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN fcr.roll_no END) AS pocketing_rejected_rolls,

                -- POCKETING ROLL NUMBERS
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS pocketing_floating_roll_no,
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS pocketing_received_roll_no,
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS pocketing_rejected_roll_no,

                -- INTERLINING YDS
                SUM(CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN c.inv_yds ELSE 0 END) AS interlining_floating_yds,
                SUM(CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN c.inv_yds ELSE 0 END) AS interlining_received_yds,
                SUM(CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN c.inv_yds ELSE 0 END) AS interlining_rejected_yds,

                -- INTERLINING ROLL COUNT
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN fcr.roll_no END) AS interlining_floating_rolls,
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN fcr.roll_no END) AS interlining_received_rolls,
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN fcr.roll_no END) AS interlining_rejected_rolls,

                -- INTERLINING ROLL NUMBERS
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 1 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS interlining_floating_roll_no,

                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS interlining_received_roll_no,

                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 3 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS interlining_rejected_roll_no,

                -- All rolls
                GROUP_CONCAT(DISTINCT fcr.roll_no SEPARATOR ', ') AS roll_no,
                SUM(c.inv_yds) AS total_qty,
                COUNT(DISTINCT fcr.roll_no) AS total_roll,

                -- Unique key: warehouse + buyer
                CONCAT_WS('_', COALESCE(c.warehouse_id, fcr.warehouse_id), COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)) AS wb_key,

                -- OTHER ITEMS (not fabric/pocketing/interlining)
                SUM(CASE WHEN fcr.item_id NOT IN (".implode(',', $items).") THEN c.inv_yds ELSE 0 END) AS other_total_yds,

                -- FABRIC
                GROUP_CONCAT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN fcr.roll_no END SEPARATOR ', ') AS fabric_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN c.inv_yds ELSE 0 END) AS fabric_total_yds,
                COUNT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN fcr.roll_no END) AS fabric_roll_count,

                -- POCKETING
                GROUP_CONCAT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN fcr.roll_no END SEPARATOR ', ') AS pocketing_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN c.inv_yds ELSE 0 END) AS pocketing_total_yds,
                COUNT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN fcr.roll_no END) AS pocketing_roll_count,

                -- INTERLINING
                GROUP_CONCAT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN fcr.roll_no END SEPARATOR ', ') AS interlining_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN c.inv_yds ELSE 0 END) AS interlining_total_yds,
                COUNT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN fcr.roll_no END) AS interlining_roll_count
            ")
            ->leftJoin('mbm_production.pr_challan_child_general as c', 'c.pr_challan_master_id', '=', 'm.id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', '=', 'c.roll_no')
            ->leftJoin('mbm_store_inventory.st_inventory as i', 'i.roll', '=', 'fcr.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'fcr.gi_id')
            ->leftJoin('mbm_store_inventory.st_bin as bin', 'bin.id', '=', DB::raw('COALESCE(c.bin_id, fcr.bin_id)'))
            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'w.id', DB::raw('COALESCE(c.warehouse_id, fcr.warehouse_id)'))
            ->leftJoin('mr_order_entry as o', 'o.order_id', '=', 'c.order_id')
            ->leftJoin('mr_buyer as b', function ($join) {
                $join->on('b.b_id', '=', DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)'));
            })
            ->where('c.inv_yds', '>', 0)
            ->where('m.challan_type', PrChallanMaster::CHALLAN_TYPE_STORE)
            ->whereIn('m.unit_id', [Unit::MBM, Unit::CEIL, Unit::AQL])
            ->whereIn('m.to_unit_id', [Unit::MBM, Unit::CEIL, Unit::AQL])
            ->whereBetween('m.challan_date', [$fromDate, $toDate])  // use whereDate for date-only comparison
            ->groupBy('buyer_id', DB::raw("COALESCE(c.warehouse_id, fcr.warehouse_id)"), 'wb_key')  // Essential!
            ->orderBy('wb_key')
            ->get()->keyBy('wb_key');

            // dump($transferFloatingRejectInformations);

        $transferReceiveSub = $rollReceiveService->getReceiveDateSubQuery($rollReceiveService::OPERATION_RECEIVE_FROM_TRANSFER, 'MAX');
   
        $transferReceiveInformations = DB::table('mbm_production.pr_challan_master as m')
            ->selectRaw("
                m.unit_id as from_unit,
                m.to_unit_id,
                c.order_id,
                COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id) AS buyer_id,
                COUNT(*) as duplicate_rows,
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 2
                    THEN m.challan_no END SEPARATOR ', ') AS challans,

                -- STATUS TOTAL QTY
                SUM(CASE WHEN m.store_rcv_status = 2 THEN c.inv_yds ELSE 0 END) AS received_total_yds,

                -- STATUS TOTAL ROLLS
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 2 THEN fcr.roll_no END) AS received_total_rolls,

                -- STATUS ROLL NUMBERS
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 2 THEN fcr.roll_no END SEPARATOR ', ') AS received_roll_no,

                -- FABRIC YDS
                SUM(CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN c.inv_yds ELSE 0 END) AS fabric_received_yds,

                -- FABRIC ROLL COUNT
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN fcr.roll_no END) AS fabric_received_rolls,

                -- FABRIC ROLL NUMBERS
                GROUP_CONCAT(CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $fabrics).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS fabric_received_roll_no,

                -- POCKETING YDS
                SUM(CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN c.inv_yds ELSE 0 END) AS pocketing_received_yds,

                -- POCKETING ROLL COUNT
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN fcr.roll_no END) AS pocketing_received_rolls,

                -- POCKETING ROLL NUMBERS
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $pocketings).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS pocketing_received_roll_no,

                -- INTERLINING YDS
                SUM(CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN c.inv_yds ELSE 0 END) AS interlining_received_yds,

                -- INTERLINING ROLL COUNT
                COUNT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN fcr.roll_no END) AS interlining_received_rolls,

                -- INTERLINING ROLL NUMBERS
                GROUP_CONCAT(DISTINCT CASE WHEN m.store_rcv_status = 2 AND fcr.item_id IN (".implode(',', $interlinings).") 
                    THEN fcr.roll_no END SEPARATOR ', ') AS interlining_received_roll_no,

                -- All rolls
                GROUP_CONCAT(DISTINCT fcr.roll_no SEPARATOR ', ') AS roll_no,
                SUM(c.inv_yds) AS total_qty,
                COUNT(DISTINCT fcr.roll_no) AS total_roll,

                -- Unique key: warehouse + buyer
                CONCAT_WS('_', COALESCE(c.warehouse_id, fcr.warehouse_id), COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)) AS wb_key,

                -- OTHER ITEMS (not fabric/pocketing/interlining)
                SUM(CASE WHEN fcr.item_id NOT IN (".implode(',', $items).") THEN c.inv_yds ELSE 0 END) AS other_total_yds,

                -- FABRIC
                GROUP_CONCAT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN fcr.roll_no END SEPARATOR ', ') AS fabric_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN c.inv_yds ELSE 0 END) AS fabric_total_yds,
                COUNT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN fcr.roll_no END) AS fabric_roll_count,

                -- POCKETING
                GROUP_CONCAT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN fcr.roll_no END SEPARATOR ', ') AS pocketing_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN c.inv_yds ELSE 0 END) AS pocketing_total_yds,
                COUNT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN fcr.roll_no END) AS pocketing_roll_count,

                -- INTERLINING
                GROUP_CONCAT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN fcr.roll_no END SEPARATOR ', ') AS interlining_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN c.inv_yds ELSE 0 END) AS interlining_total_yds,
                COUNT(DISTINCT CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN fcr.roll_no END) AS interlining_roll_count
            ")
            ->leftJoin('mbm_production.pr_challan_child_general as c', 'c.pr_challan_master_id', '=', 'm.id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', '=', 'c.roll_no')
            ->leftJoin('mbm_store_inventory.st_inventory as i', 'i.roll', '=', 'fcr.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'fcr.gi_id')
            ->leftJoin('mbm_store_inventory.st_bin as bin', 'bin.id', '=', DB::raw('COALESCE(c.bin_id, fcr.bin_id)'))
            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'w.id', DB::raw('COALESCE(c.warehouse_id, fcr.warehouse_id)'))
            ->leftJoin('mr_order_entry as o', 'o.order_id', '=', 'c.order_id')
            ->leftJoin('mr_buyer as b', function ($join) {
                $join->on('b.b_id', '=', DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)'));
            })
            ->joinSub($transferReceiveSub, 'rr', function ($join) {
                $join->on('rr.unit_id', '=', 'fcr.unit_id')
                    ->on('rr.roll_no', '=', 'fcr.roll_no');
            })
            ->where('c.inv_yds', '>', 0)
            ->where('m.challan_type', PrChallanMaster::CHALLAN_TYPE_STORE)
            ->whereIn('m.unit_id', [Unit::MBM, Unit::CEIL, Unit::AQL])
            ->whereIn('m.to_unit_id', [Unit::MBM, Unit::CEIL, Unit::AQL])
            ->whereBetween('rr.receive_date', [$fromDate, $toDate])
            // ->groupBy('m.challan_no', 'c.roll_no')
            ->groupBy('buyer_id', DB::raw("COALESCE(c.warehouse_id, fcr.warehouse_id)"), 'wb_key')  // Essential!
            ->having(DB::raw("COUNT(*)"), '>', 1)
            ->orderBy('wb_key')
            ->get()->keyBy('wb_key');

        // dd($transferReceiveInformations);

        $transferWBKeys = array_unique(array_merge($transferFloatingReceiveRejectInformations->pluck('wb_key')->toArray(), $transferReceiveInformations->pluck('wb_key')->toArray()));

        $transferInformations = [];
        foreach($transferWBKeys as $key) {
            // $transferFloatingRejectInformations[$key];
            // $transferReceiveInformations[$key];

            $transferInformations[$key] = [
                'from_unit' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->from_unit : $transferReceiveInformations[$key]->from_unit,
                'to_unit_id' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->to_unit_id : $transferReceiveInformations[$key]->to_unit_id,

                // Roll yds
                'fabric_floating_yds' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_floating_yds : 0,
                'fabric_received_yds_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_received_yds : 0,
                'fabric_received_yds' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->fabric_received_yds : 0,
                'fabric_rejected_yds' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_rejected_yds : 0,

                'pocketing_floating_yds' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_floating_yds : 0,
                'pocketing_received_yds_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_received_yds : 0,
                'pocketing_received_yds' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->pocketing_received_yds : 0,
                'pocketing_rejected_yds' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_rejected_yds : 0,

                'interlining_floating_yds' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_floating_yds : 0,
                'interlining_received_yds_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_received_yds : 0,
                'interlining_received_yds' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->interlining_received_yds : 0,
                'interlining_rejected_yds' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_rejected_yds : 0,
                
                // Roll count
                'fabric_floating_rolls' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_floating_rolls : 0,
                'fabric_received_rolls_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_received_rolls : 0,
                'fabric_received_rolls' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->fabric_received_rolls : 0,
                'fabric_rejected_rolls' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_rejected_rolls : 0,

                'pocketing_floating_rolls' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_floating_rolls : 0,
                'pocketing_received_rolls_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_received_rolls : 0,
                'pocketing_received_rolls' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->pocketing_received_rolls : 0,
                'pocketing_rejected_rolls' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_rejected_rolls : 0,

                'interlining_floating_rolls' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_floating_rolls : 0,
                'interlining_received_rolls_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_received_rolls : 0,
                'interlining_received_rolls' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->interlining_received_rolls : 0,
                'interlining_rejected_rolls' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_rejected_rolls : 0,
                
                // Roll no separated by comma
                'fabric_floating_roll_no' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_floating_roll_no : '',
                'fabric_received_roll_no_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_received_roll_no : '',
                'fabric_received_roll_no' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->fabric_received_roll_no : '',
                'fabric_rejected_roll_no' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->fabric_rejected_roll_no : '',

                'pocketing_floating_roll_no' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_floating_roll_no : '',
                'pocketing_received_roll_no_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_received_roll_no : '',
                'pocketing_received_roll_no' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->pocketing_received_roll_no : '',
                'pocketing_rejected_roll_no' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->pocketing_rejected_roll_no : '',

                'interlining_floating_roll_no' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_floating_roll_no : '',
                'interlining_received_roll_no_challan' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_received_roll_no : '',
                'interlining_received_roll_no' => isset($transferReceiveInformations[$key]) ? $transferReceiveInformations[$key]->interlining_received_roll_no : '',
                'interlining_rejected_roll_no' => isset($transferFloatingReceiveRejectInformations[$key]) ? $transferFloatingReceiveRejectInformations[$key]->interlining_rejected_roll_no : '',
            ];
        }
        // dd($transferInformations);

        $cuttingReturn = DB::table('mbm_store_inventory.st_return_roll as rr')
            ->leftJoin('mbm_store_inventory.st_return as r', 'r.id', 'rr.return_id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', '=', 'rr.roll_no')
            ->leftJoin('mbm_store_inventory.st_inventory as i', 'i.roll', '=', 'rr.roll_no')
            ->leftJoin('mbm_store_inventory.st_bin as b', 'f.bin_id', '=', 'b.id')
            ->leftJoin('mr_order_entry as o1', 'i.order_id', '=', 'o1.order_id')
            ->leftJoin('mr_order_entry as o2', 'f.order_id', '=', 'o2.order_id')
            ->leftJoin('mr_order_entry as o3', 'f.gi_order_id', '=', 'o3.order_id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'f.gi_id')
            ->selectRaw("
                COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, o3.mr_buyer_b_id) AS buyer_id,
                COALESCE(b.warehouse_id, 0) AS warehouse_id,
                
                -- Total
                SUM(rr.qty) AS total_qty,
                COUNT(rr.roll_no) AS total_roll,
                GROUP_CONCAT(DISTINCT rr.roll_no SEPARATOR ', ') AS roll_no,
                
                -- Key for grouping
                CONCAT_WS('_', COALESCE(b.warehouse_id, 0), COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, o3.mr_buyer_b_id)) AS wb_key,

                -- OTHER
                SUM(CASE WHEN f.item_id NOT IN (" . implode(',', $items) . ") THEN rr.qty ELSE 0 END) AS other_total_yds,

                -- FABRIC
                GROUP_CONCAT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $fabrics) . ") THEN rr.roll_no END SEPARATOR ', ') AS fabric_roll_no,
                SUM(CASE WHEN f.item_id IN (" . implode(',', $fabrics) . ") THEN rr.qty ELSE 0 END) AS fabric_total_yds,
                COUNT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $fabrics) . ") THEN rr.roll_no END) AS fabric_roll_count,

                -- POCKETING
                GROUP_CONCAT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $pocketings) . ") THEN rr.roll_no END SEPARATOR ', ') AS pocketing_roll_no,
                SUM(CASE WHEN f.item_id IN (" . implode(',', $pocketings) . ") THEN rr.qty ELSE 0 END) AS pocketing_total_yds,
                COUNT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $pocketings) . ") THEN rr.roll_no END) AS pocketing_roll_count,

                -- INTERLINING
                GROUP_CONCAT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $interlinings) . ") THEN rr.roll_no END SEPARATOR ', ') AS interlining_roll_no,
                SUM(CASE WHEN f.item_id IN (" . implode(',', $interlinings) . ") THEN rr.qty ELSE 0 END) AS interlining_total_yds,
                COUNT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $interlinings) . ") THEN rr.roll_no END) AS interlining_roll_count
            ")
            ->when(isset($fromDate) && $fromDate != '', function ($q) use ($fromDate, $toDate) {
                $q->whereBetween('r.issue_date', [$fromDate, $toDate]); // assuming issue_date is return date
            })
            ->when(!empty($input['unit'] ?? []), function ($q) use ($input) {
                $q->whereIn('r.unit_id', (array)$input['unit']);
            })
            // ->when(isset($input['unit']) && in_array(2, (array)$input['unit']), function ($q) {
            //     $q->where('f.checked', 1);
            // })
            ->when(!empty($input['buyers'] ?? []), function ($q) use ($input) {
                $q->where(function ($qq) use ($input) {
                    $qq->whereIn('o1.mr_buyer_b_id', (array)$input['buyers'])
                    ->orWhereIn('o2.mr_buyer_b_id', (array)$input['buyers'])
                    ->orWhereIn('o3.mr_buyer_b_id', (array)$input['buyers']);
                });
            })
            ->when(!empty($input['warehouse_id'] ?? []), function ($q) use ($input) {
                $q->whereIn('b.warehouse_id', (array)$input['warehouse_id']);
            })
            ->when(!empty($input['bin_id'] ?? []), function ($q) use ($input) {
                $q->whereIn('f.bin_id', (array)$input['bin_id']);
            })
            ->where('gi.packing_status', 2)
            ->whereNotNull('f.gi_id') // safety
            ->groupBy('wb_key')
            ->get()
            ->keyBy('wb_key');

        $cuttingReturnRelocationOnly = DB::table('mbm_store_inventory.st_return_roll as rr')
            ->leftJoin('mbm_store_inventory.st_return as r', 'r.id', 'rr.return_id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', '=', 'rr.roll_no')
            ->leftJoin('mbm_store_inventory.st_inventory as i', 'i.roll', '=', 'rr.roll_no')
            ->leftJoin('mbm_store_inventory.st_bin as b', 'f.bin_id', '=', 'b.id')
            ->leftJoin('mr_order_entry as o1', 'i.order_id', '=', 'o1.order_id')
            ->leftJoin('mr_order_entry as o2', 'f.order_id', '=', 'o2.order_id')
            ->leftJoin('mr_order_entry as o3', 'f.gi_order_id', '=', 'o3.order_id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'f.gi_id')
            ->selectRaw("
                COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, o3.mr_buyer_b_id) AS buyer_id,
                COALESCE(b.warehouse_id, 0) AS warehouse_id,
                
                -- Total
                SUM(rr.qty) AS total_qty,
                COUNT(rr.roll_no) AS total_roll,
                GROUP_CONCAT(DISTINCT rr.roll_no SEPARATOR ', ') AS roll_no,
                
                -- Key for grouping
                CONCAT_WS('_', COALESCE(b.warehouse_id, 0), COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, o3.mr_buyer_b_id)) AS wb_key,

                -- OTHER
                SUM(CASE WHEN f.item_id NOT IN (" . implode(',', $items) . ") THEN rr.qty ELSE 0 END) AS other_total_yds,

                -- FABRIC
                GROUP_CONCAT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $fabrics) . ") THEN rr.roll_no END SEPARATOR ', ') AS fabric_roll_no,
                SUM(CASE WHEN f.item_id IN (" . implode(',', $fabrics) . ") THEN rr.qty ELSE 0 END) AS fabric_total_yds,
                COUNT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $fabrics) . ") THEN rr.roll_no END) AS fabric_roll_count,

                -- POCKETING
                GROUP_CONCAT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $pocketings) . ") THEN rr.roll_no END SEPARATOR ', ') AS pocketing_roll_no,
                SUM(CASE WHEN f.item_id IN (" . implode(',', $pocketings) . ") THEN rr.qty ELSE 0 END) AS pocketing_total_yds,
                COUNT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $pocketings) . ") THEN rr.roll_no END) AS pocketing_roll_count,

                -- INTERLINING
                GROUP_CONCAT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $interlinings) . ") THEN rr.roll_no END SEPARATOR ', ') AS interlining_roll_no,
                SUM(CASE WHEN f.item_id IN (" . implode(',', $interlinings) . ") THEN rr.qty ELSE 0 END) AS interlining_total_yds,
                COUNT(DISTINCT CASE WHEN f.item_id IN (" . implode(',', $interlinings) . ") THEN rr.roll_no END) AS interlining_roll_count
            ")
            ->when(isset($fromDate) && $fromDate != '', function ($q) use ($fromDate, $toDate) {
                $q->whereBetween('r.issue_date', [$fromDate, $toDate]); // assuming issue_date is return date
            })
            ->when(!empty($input['unit'] ?? []), function ($q) use ($input) {
                $q->whereIn('r.unit_id', (array)$input['unit']);
            })
            // ->when(isset($input['unit']) && in_array(2, (array)$input['unit']), function ($q) {
            //     $q->where('f.checked', 1);
            // })
            ->when(!empty($input['buyers'] ?? []), function ($q) use ($input) {
                $q->where(function ($qq) use ($input) {
                    $qq->whereIn('o1.mr_buyer_b_id', (array)$input['buyers'])
                    ->orWhereIn('o2.mr_buyer_b_id', (array)$input['buyers'])
                    ->orWhereIn('o3.mr_buyer_b_id', (array)$input['buyers']);
                });
            })
            ->when(!empty($input['warehouse_id'] ?? []), function ($q) use ($input) {
                $q->whereIn('b.warehouse_id', (array)$input['warehouse_id']);
            })
            ->when(!empty($input['bin_id'] ?? []), function ($q) use ($input) {
                $q->whereIn('f.bin_id', (array)$input['bin_id']);
            })
            ->where('gi.packing_status', 2)
            ->whereNotNull('f.gi_id') // safety
            ->where('r.issue_no', 'like', 'A%')
            ->groupBy('wb_key')
            ->get()
            ->keyBy('wb_key');

        // Fetch issued rolls with created_at
        $issuedRolls = DB::table('mbm_store_inventory.st_issue_roll as sir')
            ->join('mbm_store_inventory.st_issue_details as sid', 'sir.issue_details_id', 'sid.id')
            ->join('mbm_store_inventory.st_issue as si', 'sid.issue_id', 'si.id')
            ->join('mbm_store_inventory.st_inventory as sinv', 'sir.roll_no', 'sinv.roll')
            ->join('mbm_store_inventory.fabric_color_rolls as fcr', 'sir.roll_no', 'fcr.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            // ->leftJoin('mbm_store_inventory.st_warehoouse as w', function ($q) {
            //     $q->when($q->bin_id == null, 'w.id', 'fcr.warehouse_id')->when($q->bin_id != null, 'w.id', 'b.warehouse_id');
            //     // 'fcr.bin_id', '=', 'b.id'
            // })
            ->leftJoin('mbm_store_inventory.st_warehouse as w', function ($join) {
                $join->on('w.id', '=', DB::raw('COALESCE(b.warehouse_id, fcr.warehouse_id)'));
            })
            ->select([
                'sir.roll_no',
                'sir.qty as qty',
                'sinv.qty as roll_original_qty',
                'sinv.item_id',
                'si.buyer_id',
                'w.id as warehouse_id',
                DB::raw('IFNULL(w.id, 0) as warehouse_id_safe'),
                DB::raw("CONCAT_WS('_', IFNULL(w.id,0), si.buyer_id) as wb_key"),
                'sir.created_at',  // For chronological order
            ])
            ->where('si.type', 1)
            ->whereBetween('si.issue_date', [$fromDate, $toDate])
            // ->when(isset($input['unit']) && in_array(2, $input['unit']), fn($q) => $q->where('fcr.checked', 1))
            ->where('gi.packing_status', 2)
            ->when(!empty($input['unit'] ?? []), fn($q) => $q->whereIn('si.unit_id', $input['unit']))
            ->when(!empty($input['buyers'] ?? []), fn($q) => $q->whereIn('si.buyer_id', $input['buyers']))
            ->when(!empty($input['warehouse_id'] ?? null), fn($q) => $q->where('w.id', $input['warehouse_id']))
            ->get();

        // Fetch returned rolls using st_return_details.created_at
        // $returnedQuery = DB::table('mbm_store_inventory.st_return as ret')
        //     ->join('mbm_store_inventory.st_return_details as rdet', 'rdet.issue_id', 'ret.id')
        //     ->selectRaw("
        //         jt.roll_no,
        //         jt.qty AS qty,
        //         rdet.created_at
        //     ")
        //     ->crossJoin(DB::raw("JSON_TABLE(
        //         rdet.qty_seg,
        //         '$[*]' COLUMNS (
        //             roll_no VARCHAR(50) PATH '$.roll_no',
        //             qty DECIMAL(10,3) PATH '$.qty'
        //         )
        //     ) AS jt"));

        // if ($fromDate && $toDate) {
        //     $returnedQuery->whereBetween('ret.issue_date', [$fromDate, $toDate]);
        // }

        // if (!empty($input['unit'] ?? [])) {
        //     $returnedQuery->whereIn('ret.unit_id', $input['unit']);
        // }

        // if (!empty($input['buyers'] ?? [])) {
        //     $returnedQuery->whereIn('ret.buyer_id', $input['buyers']);
        // }

        // $returnedRolls = $returnedQuery->get();

        // Combine all transactions (issues + returns)
        $transactions = collect();

        // Add issues
        $issuedRolls->each(function ($item) use ($transactions) {
            $transactions->push([
                'roll_no'            => $item->roll_no,
                'wb_key'             => $item->wb_key,
                'created_at'         => $item->created_at,
                'type'               => 'issue',
                'qty'                => (float) $item->qty,
                'roll_original_qty'  => (float) $item->roll_original_qty,
                'item_id'            => $item->item_id,
                'warehouse_id_safe'  => $item->warehouse_id_safe,
                'buyer_id'           => $item->buyer_id,
            ]);
        });

        // dd($transactions);

        // // Add returns
        // $returnedRolls->each(function ($item) use ($transactions) {
        //     $transactions->push([
        //         'roll_no'            => $item->roll_no,
        //         'wb_key'             => null, // Will be resolved from issue data
        //         'created_at'         => $item->created_at,
        //         'type'               => 'return',
        //         'qty'                => (float) $item->qty,
        //         'roll_original_qty'  => 0,
        //         'item_id'            => null,
        //         'warehouse_id_safe'  => null,
        //         'buyer_id'           => null,
        //     ]);
        // });

        // Process chronologically per roll → calculate true net issued
        $netRolls = collect();

        $transactions
            ->groupBy('roll_no')
            ->each(function ($rollTransactions) use (&$netRolls) {
                // Sort by created_at ASC
                $timeline = $rollTransactions->sortBy('created_at');

                $runningBalance = 0.0;
                $currentIssueData = null; // Holds latest issue info for this roll

                foreach ($timeline as $tx) {
                    if ($tx['type'] === 'issue') {
                        $runningBalance += $tx['qty'];

                        // Capture latest issue metadata (wb_key, item_id, etc.)
                        $currentIssueData = [
                            'wb_key'            => $tx['wb_key'],
                            'warehouse_id_safe' => $tx['warehouse_id_safe'],
                            'buyer_id'          => $tx['buyer_id'],
                            'item_id'           => $tx['item_id'],
                            'roll_original_qty' => $tx['roll_original_qty'],
                            'roll_no'           => $tx['roll_no'],
                        ];
                    } elseif ($tx['type'] === 'return') {
                        // Only subtract if there is in-period issued balance
                        if ($runningBalance > 0) {
                            $subtract = min($runningBalance, $tx['qty']);
                            $runningBalance -= $subtract;
                        }
                        // Else: return of pre-period stock → ignore
                    }
                }

                // If net issued > 0, keep this roll
                if ($runningBalance > 0 && $currentIssueData) {
                    $currentIssueData['net_qty'] = $runningBalance;
                    $netRolls->push($currentIssueData);
                }
            });

            // dd($netRolls);

        // Final aggregation by wb_key (same as your original report)
        $rollIssue = $netRolls
            ->groupBy('wb_key')
            ->map(function ($group) use ($fabrics, $pocketings, $interlinings) {
                $first = $group->first();

                return (Object)[
                    'wb_key'           => $first['wb_key'],
                    'warehouse_id'     => $first['warehouse_id_safe'],
                    'buyer_id'         => $first['buyer_id'],
                    'qty'              => (float) $group->sum('net_qty'),
                    'stock'            => 0,
                    'total_qty'        => (float) $group->sum('roll_original_qty'),

                    // FABRIC
                    'fabric_roll_no'     => $group->whereIn('item_id', $fabrics)->pluck('roll_no')->implode(', '),
                    'fabric_qty'         => (float) $group->whereIn('item_id', $fabrics)->sum('roll_original_qty'),
                    'fabric_total_yds'   => (float) $group->whereIn('item_id', $fabrics)->sum('net_qty'),
                    'fabric_roll_count'  => $group->whereIn('item_id', $fabrics)->count(),

                    // POCKETING
                    'pocketing_roll_no'     => $group->whereIn('item_id', $pocketings)->pluck('roll_no')->implode(', '),
                    'pocketing_qty'         => (float) $group->whereIn('item_id', $pocketings)->sum('roll_original_qty'),
                    'pocketing_total_yds'   => (float) $group->whereIn('item_id', $pocketings)->sum('net_qty'),
                    'pocketing_roll_count'  => $group->whereIn('item_id', $pocketings)->count(),

                    // INTERLINING
                    'interlining_roll_no'     => $group->whereIn('item_id', $interlinings)->pluck('roll_no')->implode(', '),
                    'interlining_qty'         => (float) $group->whereIn('item_id', $interlinings)->sum('roll_original_qty'),
                    'interlining_total_yds'   => (float) $group->whereIn('item_id', $interlinings)->sum('net_qty'),
                    'interlining_roll_count'  => $group->whereIn('item_id', $interlinings)->count(),
                ];
            })
            ->keyBy('wb_key');
            // dd($rollIssue);

        // $rollIssue now contains accurate net issued quantities within the date range

        // dd($rollIssue->sum('fabric_total_yds'), $rollIssue->sum('pocketing_total_yds'), $rollIssue->sum('interlining_total_yds'));

        
        $currentGSLIssue = DB::table("mbm_store_inventory.gsl_challans as gc")
            ->join('mbm_store_inventory.gsl_challan_rolls as gcr','gc.id','gcr.gc_id')
            // ->join('mbm_store_inventory.fabric_color_rolls as fcr','gcr.fcr_id','fcr.id')
            ->leftJoin('mbm_store_inventory.st_bin as b', 'gcr.bin_id', '=', 'b.id')
            ->leftJoin('mr_order_entry as o', 'gcr.final_order_id', '=', 'o.order_id')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', 'gcr.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->selectRaw(
                "b.warehouse_id,o.mr_buyer_b_id as buyer_id,
                SUM(gcr.transfer_qty) as total_qty,
                CONCAT_WS('_',IFNULL(b.warehouse_id,0),o.mr_buyer_b_id) as wb_key,
                -- FABRIC
                GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN fcr.roll_no END SEPARATOR ', ') AS fabric_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN gcr.transfer_qty ELSE 0 END) AS fabric_total_yds,
                COUNT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN 1 END) AS fabric_roll_count,

                -- POCKETING
                GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN fcr.roll_no END SEPARATOR ', ') AS pocketing_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN gcr.transfer_qty ELSE 0 END) AS pocketing_total_yds,
                COUNT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN 1 END) AS pocketing_roll_count,

                -- INTERLINING
                GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN fcr.roll_no END SEPARATOR ', ') AS interlining_roll_no,
                SUM(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN gcr.transfer_qty ELSE 0 END) AS interlining_total_yds,
                COUNT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN 1 END) AS interlining_roll_count
                "
            )
            // ->when(isset($input['unit']) && in_array(2,$input['unit']), function($q) {
            //     $q->where("fcr.checked", 1);
            // })
            ->where('gi.packing_status', 2)
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('gc.user_unit_id', $input['unit']);
            })
            ->whereBetween('gc.challan_date', [$fromDate.' 00:00:01', $toDate.' 23:59:59'])
            ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                $q->where('b.warehouse_id', $input['warehouse_id']);
            })
            ->when(!empty(request()->buyers), function ($q) {
                $q->whereIn("gcr.buyer_id", request()->buyers);
            })
            ->groupBy('wb_key')
            ->get()
            ->keyBy('wb_key');
        // dd($currentGSLIssue);
        // dd($openingStockItemWise->keys()->map(fn($key) => Str::before($key, '-')), collect($rollReceived)->pluck('warehouse_id'));
        $currentGSLIssueChallan = DB::table("mbm_production.pr_challan_master as gc")
                ->join('mbm_production.pr_challan_child_general as gcr','gc.id','gcr.pr_challan_master_id')
                // ->join('mbm_store_inventory.fabric_color_rolls as fcr','gcr.fcr_id','fcr.id')
                ->leftJoin('mr_order_entry as o', DB::raw('COALESCE(gcr.final_order_id, gcr.order_id)'), '=', 'o.order_id')
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', 'gcr.roll_no')
                ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                ->selectRaw(
                    "gc.challan_no,gc.challan_date,COALESCE(b.warehouse_id, fcr.warehouse_id) as warehouse_id,o.mr_buyer_b_id as buyer_id,
                    SUM(gcr.transfer_qty) as total_qty,
                    CONCAT_WS('_',IFNULL(COALESCE(b.warehouse_id, fcr.warehouse_id),0),o.mr_buyer_b_id) as wb_key,
                    -- FABRIC
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN gcr.roll_no END SEPARATOR ', ') AS fabric_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN gcr.transfer_qty ELSE 0 END) AS fabric_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") THEN 1 END) AS fabric_roll_count,

                    -- POCKETING
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN gcr.roll_no END SEPARATOR ', ') AS pocketing_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN gcr.transfer_qty ELSE 0 END) AS pocketing_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") THEN 1 END) AS pocketing_roll_count,

                    -- INTERLINING
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN gcr.roll_no END SEPARATOR ', ') AS interlining_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN gcr.transfer_qty ELSE 0 END) AS interlining_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") THEN 1 END) AS interlining_roll_count
                    "
                )
                // ->when(isset($input['unit']) && in_array(2,$input['unit']), function($q) {
                //     $q->where("fcr.checked", 1);
                // })
                ->where('gi.packing_status', 2)
                ->where('gc.to_unit_id', 16)
                ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    $q->whereIn('gc.unit_id', $input['unit']);
                })
                ->whereBetween('gc.challan_date', [$fromDate, $toDate])
                ->where('gc.challan_type', 3)
                ->where('gc.rm_garment', 1)
                ->where('gc.material_type', 1)
                ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                    $q->where('b.warehouse_id', $input['warehouse_id']);
                })
                ->when(!empty(request()->buyers), function ($q) {
                    $q->whereIn("gcr.buyer_id", request()->buyers);
                })
                ->groupBy('wb_key')
                ->get()
                ->keyBy('wb_key');
            // dd($currentGSLIssueChallan);

            // dump($currentGSLIssue['2_44']??0, $currentGSLIssueChallan['2_44']??0);

            $gslReturn = DB::table("mbm_production.pr_challan_master as gc")
                ->join('mbm_production.pr_challan_child_general as gcr','gc.id','gcr.pr_challan_master_id')
                // ->join('mbm_store_inventory.fabric_color_rolls as fcr','gcr.fcr_id','fcr.id')
                ->leftJoin('mr_order_entry as o', DB::raw('COALESCE(gcr.final_order_id, gcr.order_id)'), '=', 'o.order_id')
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', 'gcr.roll_no')
                ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                ->selectRaw(
                    "gc.challan_no,gc.challan_date,COALESCE(b.warehouse_id, fcr.warehouse_id) as warehouse_id,o.mr_buyer_b_id as buyer_id,
                    SUM(gcr.transfer_qty) as total_qty,
                    CONCAT_WS('_',IFNULL(COALESCE(b.warehouse_id, fcr.warehouse_id),0),o.mr_buyer_b_id) as wb_key,
                    -- FABRIC
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") AND gc.store_rcv_status = 1 THEN gcr.roll_no END SEPARATOR ', ') AS floating_fabric_roll_no,
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") AND gc.store_rcv_status = 2 THEN gcr.roll_no END SEPARATOR ', ') AS received_fabric_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") AND gc.store_rcv_status = 1 THEN gcr.transfer_qty ELSE 0 END) AS floating_fabric_total_yds,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") AND gc.store_rcv_status = 2 THEN gcr.transfer_qty ELSE 0 END) AS received_fabric_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") AND gc.store_rcv_status = 1 THEN 1 END) AS floating_fabric_roll_count,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $fabrics).") AND gc.store_rcv_status = 2 THEN 1 END) AS received_fabric_roll_count,

                    -- POCKETING
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") AND gc.store_rcv_status = 1  THEN gcr.roll_no END SEPARATOR ', ') AS floating_pocketing_roll_no,
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") AND gc.store_rcv_status = 2 THEN gcr.roll_no END SEPARATOR ', ') AS received_pocketing_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") AND gc.store_rcv_status = 1  THEN gcr.transfer_qty ELSE 0 END) AS floating_pocketing_total_yds,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") AND gc.store_rcv_status = 2 THEN gcr.transfer_qty ELSE 0 END) AS received_pocketing_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") AND gc.store_rcv_status = 1  THEN 1 END) AS floating_pocketing_roll_count,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $pocketings).") AND gc.store_rcv_status = 2 THEN 1 END) AS received_pocketing_roll_count,

                    -- INTERLINING
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") AND gc.store_rcv_status = 1  THEN gcr.roll_no END SEPARATOR ', ') AS floating_interlining_roll_no,
                    GROUP_CONCAT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") AND gc.store_rcv_status = 2 THEN gcr.roll_no END SEPARATOR ', ') AS received_interlining_roll_no,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") AND gc.store_rcv_status = 1  THEN gcr.transfer_qty ELSE 0 END) AS floating_interlining_total_yds,
                    SUM(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") AND gc.store_rcv_status = 2 THEN gcr.transfer_qty ELSE 0 END) AS received_interlining_total_yds,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") AND gc.store_rcv_status = 1  THEN 1 END) AS floating_interlining_roll_count,
                    COUNT(CASE WHEN fcr.item_id IN (".implode(',', $interlinings).") AND gc.store_rcv_status = 2 THEN 1 END) AS received_interlining_roll_count
                    "
                )
                // ->when(isset($input['unit']) && in_array(2,$input['unit']), function($q) {
                //     $q->where("fcr.checked", 1);
                // })
                ->where('gi.packing_status', 2)
                ->whereNull('gc.unit_id')
                ->whereNotNull('gc.os_unit_id')
                ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    $q->where('gc.to_unit_id', $input['unit']);
                })
                ->whereBetween('gc.challan_date', [$fromDate, $toDate])
                ->where('gc.challan_type', 3)
                ->where('gc.rm_garment', 1)
                ->where('gc.material_type', 1)
                ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                    $q->where('b.warehouse_id', $input['warehouse_id']);
                })
                ->when(!empty(request()->buyers), function ($q) {
                    $q->whereIn("gcr.buyer_id", request()->buyers);
                })
                ->groupBy('wb_key')
                ->get()
                ->keyBy('wb_key');

                // dd($gslReturn);

            $currentGSLIssueMarged = $currentGSLIssue
                ->merge($currentGSLIssueChallan)
                ->groupBy('wb_key')
                ->map(function ($items) {
                    $fabric = $items->sum('fabric_total_yds');
                    $pocketing = $items->sum('pocketing_total_yds');
                    $interlining = $items->sum('interlining_total_yds');
                    $total = $items->sum('total_qty');
                    // $total = $fabric + $pocketing + $interlining;

                    // Roll Counts
                    $fabricRollCounts = $items->sum('fabric_roll_count');
                    $pocketingRollCounts = $items->sum('pocketing_roll_count');
                    $interliningRollCounts = $items->sum('interlining_roll_count');

                    // Rolls
                    $fabricRolls = $this->_parseStringAsArray($items->pluck('fabric_roll_no'));
                    $pocketingRolls = $this->_parseStringAsArray($items->pluck('pocketing_roll_no'));
                    $interliningRolls = $this->_parseStringAsArray($items->pluck('interlining_roll_no'));

                    return [
                        'warehouse_id' => $items->first()->warehouse_id,
                        'buyer_id'     => $items->first()->buyer_id,
                        'wb_key'       => $items->first()->wb_key,
                        'fabric_total_yds' => number_format($fabric, 2,'.',''),
                        'pocketing_total_yds' => number_format($pocketing, 2,'.',''),
                        'interlining_total_yds' => number_format($interlining, 2,'.',''),
                        'other' => number_format($items->sum('other_total_yds'),2,'.',''),
                        'total_qty' => number_format($total, 2,'.',''),
                        'fabric_count' => $fabricRollCounts,
                        'pocketing_count' => $pocketingRollCounts,
                        'interlining_count' => $interliningRollCounts,
                        'fabric_rolls' => $fabricRolls,
                        'pocketing_rolls' => $pocketingRolls,
                        'interlining_rolls' => $interliningRolls,
                    ];


                    // return (object) [
                    //     'warehouse_id' => $items->first()->warehouse_id,
                    //     'buyer_id'     => $items->first()->buyer_id,
                    //     'wb_key'       => $items->first()->wb_key,
                    //     'total_qty'    => $items->sum('total_qty'),
                    //     'fabric_total_yds' => $items->sum('fabric_total_yds'),
                    //     'pocketing_total_yds' => $items->sum('pocketing_total_yds'),
                    //     'interlining_total_yds' => $items->sum('interlining_total_yds'),
                    // ];
                });

            // dd($currentGSLIssueMarged);

            // dump($currentGSLIssueMarged['2_44']);

        $warehouseIds = collect([
        //         ...collect($openingFabricRolls)->pluck('warehouse_id'),
        //         ...collect($openingInventoryRolls)->pluck('warehouse_id'),
                ...$openingStockItemWise->keys()->map(fn($key) => Str::before($key, '_')),
                ...collect($dateRangeFabricRolls)->pluck('warehouse_id'),
                ...collect($dateRangeGSLIssue)->pluck('warehouse_id'),
                ...collect($dateRangeRollWarehouseBuyer)->pluck('warehouse_id'),
                ...collect($rollReceived)->pluck('warehouse_id'),
                ...collect($rollIssue)->pluck('warehouse_id'),
                ...collect($currentGSLIssue)->pluck('warehouse_id')
            ])->unique()->values()->all();

        // dd($warehouseIds);
        $buyerIds = collect([
                // ...collect($openingFabricRolls)->pluck('buyer_id'),
                // ...collect($openingInventoryRolls)->pluck('buyer_id'),
                ...$openingStockItemWise->keys()->map(fn($key) => Str::after($key, '_')),
                ...collect($dateRangeFabricRolls)->pluck('buyer_id'),
                ...collect($dateRangeGSLIssue)->pluck('buyer_id'),
                ...collect($dateRangeRollWarehouseBuyer)->pluck('buyer_id'),
                ...collect($rollReceived)->pluck('buyer_id'),
                ...collect($rollIssue)->pluck('buyer_id'),
                ...collect($currentGSLIssue)->pluck('buyer_id')
            ])->unique()->values()->all();

        $warehosues = DB::table('mbm_store_inventory.st_warehouse')->whereIn('id',$warehouseIds)->pluck('name','id')->toArray() + ['0' => 'No Warehouse'];
        $buyers = DB::table('mr_buyer')->whereIn('b_id',$buyerIds)->pluck('b_name','b_id')->toArray();

        $currentGSLIssue = $currentGSLIssueMarged->pluck('total_qty', 'wb_key');
        $currentGSLIssueFabric = $currentGSLIssueMarged->pluck('fabric_total_yds', 'wb_key');
        $currentGSLIssuePocketing = $currentGSLIssueMarged->pluck('pocketing_total_yds', 'wb_key');
        $currentGSLIssueInterlining = $currentGSLIssueMarged->pluck('interlining_total_yds', 'wb_key');

        $currentGSLIssueFabricCount = $currentGSLIssueMarged->pluck('fabric_roll_count', 'wb_key');
        $currentGSLIssuePocketingCount = $currentGSLIssueMarged->pluck('pocketing_roll_count', 'wb_key');
        $currentGSLIssueInterliningCount = $currentGSLIssueMarged->pluck('interlining_roll_count', 'wb_key');

        // dd($currentGSLIssue);

        $summary_data = [];

        // $openingStockItemWise;//??
        list($openingStk,$rcvStk,$issStk,$gslStk) = [0,0,0,0];
        foreach ($warehosues as $warehouse_id => $warehouse) {
            $warehouse_summary = [
                'id' => $warehouse_id,
                'name' => $warehouse,
                'buyers' => [],
                'total_opening' => 0,
                'total_opening_fabric' => 0,
                'total_opening_pocketing' => 0,
                'total_opening_interlining' => 0,

                'opening_count' => 0,

                'total_received' => 0,
                'total_received_fabric' => 0,
                'total_received_pocketing' => 0,
                'total_received_interlining' => 0,

                'total_issued' => 0,
                'total_issued_fabric' => 0,
                'total_issued_pocketing' => 0,
                'total_issued_interlining' => 0,

                'total_gsl_issued' => 0,
                'total_gsl_issued_fabric' => 0,
                'total_gsl_issued_pocketing' => 0,
                'total_gsl_issued_interlining' => 0,

                'total_day_issued' => 0,
                'total_day_issued_fabric' => 0,
                'total_day_issued_pocketing' => 0,
                'total_day_issued_interlining' => 0,

                'gsl_return_floating' => 0,
                'gsl_return_received' => 0,

                'gsl_return_floating_fabric' => 0,
                'gsl_return_received_fabric' => 0,

                'gsl_return_floating_pocketing' => 0,
                'gsl_return_received_pocketing' => 0,
                
                'gsl_return_floating_interlining' => 0,
                'gsl_return_received_interlining' => 0,

                'total_closing' => 0,
                'total_closing_fabric' => 0,
                'total_closing_pocketing' => 0,
                'total_closing_interlining' => 0,

                'closing_count' => 0,

                'cutting_return_fabric' => 0,
                'cutting_return_pocketing' => 0,
                'cutting_return_interlining' => 0,

                'transfer_from_floating_fabric' => 0,
                'transfer_from_floating_pocketing' => 0,
                'transfer_from_floating_interlining' => 0,
                'transfer_from_received_fabric' => 0,
                'transfer_from_received_pocketing' => 0,
                'transfer_from_received_interlining' => 0,
                'transfer_from_rejected_fabric' => 0,
                'transfer_from_rejected_pocketing' => 0,
                'transfer_from_rejected_interlining' => 0,

                'transfer_to_floating_fabric' => 0,
                'transfer_to_floating_pocketing' => 0,
                'transfer_to_floating_interlining' => 0,
                'transfer_to_received_fabric' => 0,
                'transfer_to_received_pocketing' => 0,
                'transfer_to_received_interlining' => 0,
                'transfer_to_rejected_fabric' => 0,
                'transfer_to_rejected_pocketing' => 0,
                'transfer_to_rejected_interlining' => 0,
            ];

            // dump($warehouse_summary);

            foreach ($buyers as $b_id => $b_name) {
                $wb_key = $warehouse_id . '_' . $b_id;
                $current_received = $dateRangeFabricRolls[$wb_key]->total_qty ?? 0;
                $currentReceivedFabric = $dateRangeFabricRolls[$wb_key]->fabric_total_yds ?? 0;
                $currentReceivedPocketing = $dateRangeFabricRolls[$wb_key]->pocketing_total_yds ?? 0;
                $currentReceivedInterlining = $dateRangeFabricRolls[$wb_key]->interlining_total_yds ?? 0;
                $currentReceivedFabricCount = $dateRangeFabricRolls[$wb_key]->fabric_count ?? 0;
                $currentReceivedPocketingCount = $dateRangeFabricRolls[$wb_key]->pocketing_count ?? 0;
                $currentReceivedInterliningCount = $dateRangeFabricRolls[$wb_key]->interlining_count ?? 0;
                $currenct_issue = $dateRangeRollWarehouseBuyer[$wb_key] ?? 0;
                $currenctIssueFabric = $dateRangeRollWarehouseBuyerFabric[$wb_key] ?? 0;
                $currenctIssueFabricCount = $dateRangeRollWarehouseBuyerFabricCount[$wb_key] ?? 0;
                $currenctIssuePocketing = $dateRangeRollWarehouseBuyerPocketing[$wb_key] ?? 0;
                $currenctIssuePocketingCount = $dateRangeRollWarehouseBuyerPocketingCount[$wb_key] ?? 0;
                $currenctIssueInterlining = $dateRangeRollWarehouseBuyerInterlining[$wb_key] ?? 0;
                $currenctIssueInterliningCount = $dateRangeRollWarehouseBuyerInterliningCount[$wb_key] ?? 0;

                if (isset($cuttingReturnRelocationOnly[$wb_key])) {
                    // dd('lok');
                    $currenctIssueFabric = $currenctIssueFabric - $cuttingReturnRelocationOnly[$wb_key]->fabric_total_yds;
                    $currenctIssueFabricCount = $currenctIssueFabricCount - $cuttingReturnRelocationOnly[$wb_key]->fabric_roll_count;
                    $currenctIssuePocketing = $currenctIssuePocketing - $cuttingReturnRelocationOnly[$wb_key]->pocketing_total_yds;
                    $currenctIssuePocketingCount = $currenctIssuePocketingCount - $cuttingReturnRelocationOnly[$wb_key]->pocketing_roll_count;
                    $currenctIssueInterlining = $currenctIssueInterlining - $cuttingReturnRelocationOnly[$wb_key]->interlining_total_yds;
                    $currenctIssueInterliningCount = $currenctIssueInterliningCount - $cuttingReturnRelocationOnly[$wb_key]->interlining_roll_count;
                }
                
                $currenct_gsl_issue = $dateRangeGSLIssue[$wb_key]['total_qty'] ?? 0;
                // if ($wb_key == '2_44') {
                //     dump($currentGSLIssueMarged[$wb_key]);
                //     dump($dateRangeGSLIssue[$wb_key]);
                //     dd($currenct_gsl_issue);
                // }
                $currenctGslIssueFabric = $dateRangeGSLIssue[$wb_key]['fabric_total_yds'] ?? 0;
                $currenctGslIssuePocketing = $dateRangeGSLIssue[$wb_key]['pocketing_total_yds'] ?? 0;
                $currenctGslIssueInterlining = $dateRangeGSLIssue[$wb_key]['interlining_total_yds'] ?? 0;
                $currenctGslIssueFabricCount = $dateRangeGSLIssue[$wb_key]['fabric_count'] ?? 0;
                $currenctGslIssuePocketingCount = $dateRangeGSLIssue[$wb_key]['pocketing_count'] ?? 0;
                $currenctGslIssueInterliningCount = $dateRangeGSLIssue[$wb_key]['interlining_count'] ?? 0;

                // $openingStockQty = $opening_received - ($opening_issue+$opening_gsl_issue);
                $received = $rollReceived[$wb_key]->total_qty ?? 0;
                $receivedFabric = $rollReceived[$wb_key]->fabric_total_yds ?? 0;
                $receivedPocketing = $rollReceived[$wb_key]->pocketing_total_yds ?? 0;
                $receivedInterlining = $rollReceived[$wb_key]->interlining_total_yds ?? 0;

                $receivedFabricCount = $rollReceived[$wb_key]->fabric_roll_count ?? 0;
                $receivedPocketingCount = $rollReceived[$wb_key]->pocketing_roll_count ?? 0;
                $receivedInterliningCount = $rollReceived[$wb_key]->interlining_roll_count ?? 0;
                $receivedCount = $receivedFabricCount + $receivedPocketingCount + $receivedInterliningCount;

                $transfer = $transferInformations[$wb_key] ?? null;

                // dump($transfer);

                $issued = $rollIssue[$wb_key]->total_qty ?? 0;
                $issuedFabric = $rollIssue[$wb_key]->fabric_total_yds ?? 0;
                $issuedPocketing = $rollIssue[$wb_key]->pocketing_total_yds ?? 0;
                $issuedInterlining = $rollIssue[$wb_key]->interlining_total_yds ?? 0;

                $issuedFabricCount = $rollIssue[$wb_key]->fabric_roll_count ?? 0;
                $issuedPocketingCount = $rollIssue[$wb_key]->pocketing_roll_count ?? 0;
                $issuedInterliningCount = $rollIssue[$wb_key]->interlining_roll_count ?? 0;
                if (isset($cuttingReturnRelocationOnly[$wb_key])) {
                    // dd('lok');
                    $issuedFabric = $issuedFabric - $cuttingReturnRelocationOnly[$wb_key]->fabric_total_yds;
                    $issuedFabricCount = $issuedFabricCount - $cuttingReturnRelocationOnly[$wb_key]->fabric_roll_count;
                    $issuedPocketing = $issuedPocketing - $cuttingReturnRelocationOnly[$wb_key]->pocketing_total_yds;
                    $issuedPocketingCount = $issuedPocketingCount - $cuttingReturnRelocationOnly[$wb_key]->pocketing_roll_count;
                    $issuedInterlining = $issuedInterlining - $cuttingReturnRelocationOnly[$wb_key]->interlining_total_yds;
                    $issuedInterliningCount = $issuedInterliningCount - $cuttingReturnRelocationOnly[$wb_key]->interlining_roll_count;
                }
                $issued = $issuedFabric + $issuedPocketing + $issuedInterlining;
                $issuedCount = $issuedFabricCount + $issuedPocketingCount + $issuedInterliningCount;

                $gsl_issued = $currentGSLIssue[$wb_key] ?? 0; // still zero as per your logic
                $gslIssuedFabric = $currentGSLIssueFabric[$wb_key] ?? 0; // still zero as per your logic
                $gslIssuedPocketing = $currentGSLIssuePocketing[$wb_key] ?? 0; // still zero as per your logic
                $gslIssuedInterlining = $currentGSLIssueInterlining[$wb_key] ?? 0; // still zero as per your logic
                
                $gslIssuedFabricCount = $currentGSLIssueFabricCount[$wb_key] ?? 0; // still zero as per your logic
                $gslIssuedPocketingCount = $currentGSLIssuePocketingCount[$wb_key] ?? 0; // still zero as per your logic
                $gslIssuedInterliningCount = $currentGSLIssueInterliningCount[$wb_key] ?? 0; // still zero as per your logic
                $gslIssuedCount = $gslIssuedFabricCount + $gslIssuedPocketingCount + $gslIssuedInterliningCount;

                $gslReturnFloatingFabric = 0;
                $gslReturnReceivedFabric = 0;
                $gslReturnFloatingPocketing = 0;
                $gslReturnReceivedPocketing = 0;
                $gslReturnFloatingInterlining = 0;
                $gslReturnReceivedInterlining = 0;
                $gslReturnFloating = 0;
                $gslReturnReceived = 0;

                $gslReturnFloatingFabricCount = 0;
                $gslReturnReceivedFabricCount = 0;
                $gslReturnFloatingPocketingCount = 0;
                $gslReturnReceivedPocketingCount = 0;
                $gslReturnFloatingInterliningCount = 0;
                $gslReturnReceivedInterliningCount = 0;
                $gslReturnFloatingCount = 0;
                $gslReturnReceivedCount = 0;

                $gslReturnFloatingFabricRolls = '';
                $gslReturnReceivedFabricRolls = '';
                $gslReturnFloatingPocketingRolls = '';
                $gslReturnReceivedPocketingRolls = '';
                $gslReturnFloatingInterliningRolls = '';
                $gslReturnReceivedInterliningRolls = '';
                $gslReturnFloatingRolls = 0;
                $gslReturnReceivedRolls = 0;

                if (!empty($gslReturn[$wb_key])) {
                    $gslReturnFloatingFabric = $gslReturn[$wb_key]->floating_fabric_total_yds ?? 0;
                    $gslReturnReceivedFabric = $gslReturn[$wb_key]->received_fabric_total_yds ?? 0;
                    $gslReturnFloatingPocketing = $gslReturn[$wb_key]->floating_pocketing_total_yds ?? 0;
                    $gslReturnReceivedPocketing = $gslReturn[$wb_key]->received_pocketing_total_yds ?? 0;
                    $gslReturnFloatingInterlining = $gslReturn[$wb_key]->floating_interlining_total_yds ?? 0;
                    $gslReturnReceivedInterlining = $gslReturn[$wb_key]->received_interlining_total_yds ?? 0;

                    $gslReturnFloating = $gslReturnFloatingFabric + $gslReturnFloatingPocketing + $gslReturnFloatingInterlining;
                    $gslReturnReceived = $gslReturnReceivedFabric + $gslReturnReceivedPocketing + $gslReturnReceivedInterlining;

                    $gslReturnFloatingFabricCount = (int) $gslReturn[$wb_key]->floating_fabric_roll_count ?? 0;
                    $gslReturnReceivedFabricCount = (int) $gslReturn[$wb_key]->received_fabric_roll_count ?? 0;
                    $gslReturnFloatingPocketingCount = (int) $gslReturn[$wb_key]->floating_pocketing_roll_count ?? 0;
                    $gslReturnReceivedPocketingCount = (int) $gslReturn[$wb_key]->received_pocketing_roll_count ?? 0;
                    $gslReturnFloatingInterliningCount = (int) $gslReturn[$wb_key]->floating_interlining_roll_count ?? 0;
                    $gslReturnReceivedInterliningCount = (int) $gslReturn[$wb_key]->received_interlining_roll_count ?? 0;

                    $gslReturnFloatingCount = $gslReturnFloatingFabricCount + $gslReturnFloatingPocketingCount + $gslReturnFloatingInterliningCount;
                    $gslReturnReceivedCount = $gslReturnReceivedFabricCount + $gslReturnReceivedPocketingCount + $gslReturnReceivedInterliningCount;

                    $gslReturnFloatingFabricRolls = $gslReturn[$wb_key]->floating_fabric_roll_no ?? '';
                    $gslReturnReceivedFabricRolls = $gslReturn[$wb_key]->received_fabric_roll_no ?? '';
                    $gslReturnFloatingPocketingRolls = $gslReturn[$wb_key]->floating_pocketing_roll_no ?? '';
                    $gslReturnReceivedPocketingRolls = $gslReturn[$wb_key]->received_pocketing_roll_no ?? '';
                    $gslReturnFloatingInterliningRolls = $gslReturn[$wb_key]->floating_interlining_roll_no ?? '';
                    $gslReturnReceivedInterliningRolls = $gslReturn[$wb_key]->received_interlining_roll_no ?? '';

                    $gslReturnFloatingRolls = array_merge(
                        explode(', ', $gslReturnFloatingFabricRolls),
                        explode(', ', $gslReturnFloatingPocketingRolls),
                        explode(', ', $gslReturnFloatingInterliningRolls)
                    );
                    $gslReturnReceivedRolls = array_merge(
                        explode(', ', $gslReturnReceivedFabricRolls),
                        explode(', ', $gslReturnReceivedPocketingRolls),
                        explode(', ', $gslReturnReceivedInterliningRolls)
                    );
                }
                
                $transfer = null;
                if (isset($transferInformations[$wb_key])) {
                    $transfer = $transferInformations[$wb_key];
                }
                // Fabrics that are transfer from request unit to others
                $transferToFloatingFabric = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['fabric_floating_yds'] : 0;
                $transferToFloatingPocketing = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['pocketing_floating_yds'] : 0;
                $transferToFloatingInterlining = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['interlining_floating_yds'] : 0;
                $transferToFloatingFabricCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['fabric_floating_rolls'] : 0;
                $transferToFloatingPocketingCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['pocketing_floating_rolls'] : 0;
                $transferToFloatingInterliningCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['interlining_floating_rolls'] : 0;
                $transferToReceivedFabric = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['fabric_received_yds'] : 0;
                $transferToReceivedPocketing = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['pocketing_received_yds'] : 0;
                $transferToReceivedInterlining = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['interlining_received_yds'] : 0;
                $transferToReceivedFabricCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['fabric_received_rolls'] : 0;
                $transferToReceivedPocketingCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['pocketing_received_rolls'] : 0;
                $transferToReceivedInterliningCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['interlining_received_rolls'] : 0;
                $transferToRejectedFabric = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['fabric_rejected_yds'] : 0;
                $transferToRejectedPocketing = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['pocketing_rejected_yds'] : 0;
                $transferToRejectedInterlining = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (float) $transfer['interlining_rejected_yds'] : 0;
                $transferToRejectedFabricCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['fabric_rejected_rolls'] : 0;
                $transferToRejectedPocketingCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['pocketing_rejected_rolls'] : 0;
                $transferToRejectedInterliningCount = !is_null($transfer) && $input['unit'][0] == $transfer['to_unit_id'] ? (int) $transfer['interlining_rejected_rolls'] : 0;

                // fabrics that are transfering from other unit to request unit
                $transferFromFloatingFabric = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['fabric_floating_yds'] : 0;
                $transferFromFloatingPocketing = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['pocketing_floating_yds'] : 0;
                $transferFromFloatingInterlining = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['interlining_floating_yds'] : 0;
                $transferFromFloatingFabricCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['fabric_floating_rolls'] : 0;
                $transferFromFloatingPocketingCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['pocketing_floating_rolls'] : 0;
                $transferFromFloatingInterliningCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['interlining_floating_rolls'] : 0;
                $transferFromReceivedFabric = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['fabric_received_yds_challan'] : 0;
                $transferFromReceivedPocketing = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['pocketing_received_yds_challan'] : 0;
                $transferFromReceivedInterlining = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['interlining_received_yds_challan'] : 0;
                $transferFromReceivedFabricCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['fabric_received_rolls_challan'] : 0;
                $transferFromReceivedPocketingCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['pocketing_received_rolls_challan'] : 0;
                $transferFromReceivedInterliningCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['interlining_received_rolls_challan'] : 0;
                $transferFromRejectedFabric = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['fabric_rejected_yds'] : 0;
                $transferFromRejectedPocketing = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['pocketing_rejected_yds'] : 0;
                $transferFromRejectedInterlining = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (float) $transfer['interlining_rejected_yds'] : 0;
                $transferFromRejectedFabricCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['fabric_rejected_rolls'] : 0;
                $transferFromRejectedPocketingCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['pocketing_rejected_rolls'] : 0;
                $transferFromRejectedInterliningCount = !is_null($transfer) && $input['unit'][0] == $transfer['from_unit'] ? (int) $transfer['interlining_rejected_rolls'] : 0;

                $_data = null;
                if (isset($cuttingReturn[$wb_key])) {
                    $_data = $cuttingReturn[$wb_key];
                }
                $fabricIssueReturn = !is_null($_data) && !empty($_data->fabric_total_yds) ? (float) $_data->fabric_total_yds : 0;
                $fabricIssueReturnCount = !is_null($_data) && !empty($_data->fabric_roll_count) ? (int) $_data->fabric_roll_count : 0;
                $pocketingIssueReturn = !is_null($_data) && !empty($_data->pocketing_total_yds) ? (float) $_data->pocketing_total_yds : 0;
                $pocketingIssueReturnCount = !is_null($_data) && !empty($_data->pocketing_roll_count) ? (int) $_data->pocketing_roll_count : 0;
                $interliningIssueReturn = !is_null($_data) && !empty($_data->interlining_total_yds) ? (float) $_data->interlining_total_yds : 0;
                $interliningIssueReturnCount = !is_null($_data) && !empty($_data->interlining_roll_count) ? (int) $_data->interlining_roll_count : 0;

                $totalCuttingReturn = $fabricIssueReturn + $pocketingIssueReturn + $interliningIssueReturn;
                $totalCuttingReturnCount = $fabricIssueReturnCount + $pocketingIssueReturnCount + $interliningIssueReturnCount;
              
                if($date == $currentDate) {
                    // $openingStockQty = (($openingStock[$wb_key] ?? 0) - $received) + ($issued + $gsl_issued);
                    $openingStockQtyFabric = $openingStockItemWise[$wb_key][McatItem::ITEM_FABRIC] ?? 0;
                    $openingStockQtyPocketing = $openingStockItemWise[$wb_key][McatItem::ITEM_POCKETING] ?? 0;
                    $openingStockQtyInterlining = $openingStockItemWise[$wb_key][McatItem::ITEM_INTERLINING] ?? 0;

                    $openingStockQty = $openingStockQtyFabric + $openingStockQtyPocketing + $openingStockQtyInterlining;

                    $openingDcfFabric = $openingStockItemWise[$wb_key]['fabric_dcf']??[];
                    $pocketingDcfFabric = $openingStockItemWise[$wb_key]['pocketing_dcf']??[];
                    $interliningDcfFabric = $openingStockItemWise[$wb_key]['interlining_dcf']??[];
                    
                    $openingStockQtyFabricCount = $openingStockItemWise[$wb_key]['fabric_count'] ?? 0;
                    $openingStockQtyPocketingCount = $openingStockItemWise[$wb_key]['pocketing_count'] ?? 0;
                    $openingStockQtyInterliningCount = $openingStockItemWise[$wb_key]['interlining_count'] ?? 0;

                } else {

                    $openingDcfFabric = $openingStockItemWise[$wb_key]['fabric_dcf']??[];
                    $pocketingDcfFabric = $openingStockItemWise[$wb_key]['pocketing_dcf']??[];
                    $interliningDcfFabric = $openingStockItemWise[$wb_key]['interlining_dcf']??[];
                    $openingStockQtyFabric = $openingStockItemWise[$wb_key][McatItem::ITEM_FABRIC] ?? 0;// - $currentReceivedFabric + ($currenctIssueFabric + $currenctGslIssueFabric);
                    
                    // Adding Transfer Data
                    // $openingStockQtyFabric = $openingStockQtyFabric + ($transferFromFloatingFabric + $transferFromReceivedFabric) - ($transferToReceivedFabric + $transferToFloatingFabric);

                    $openingStockQtyPocketing = $openingStockItemWise[$wb_key][McatItem::ITEM_POCKETING] ?? 0;//  - $currentReceivedPocketing + ($currenctIssuePocketing + $currenctGslIssuePocketing);
                    // Adding Transfer Data
                    // $openingStockQtyPocketing = $openingStockQtyPocketing + ($transferFromFloatingPocketing + $transferFromReceivedPocketing) - ($transferToReceivedPocketing + $transferToFloatingPocketing);

                    $openingStockQtyInterlining = $openingStockItemWise[$wb_key][McatItem::ITEM_INTERLINING] ?? 0;// - $currentReceivedInterlining + ($currenctIssueInterlining + $currenctGslIssueInterlining);
                    // Adding Transfer Data
                    // $openingStockQtyInterlining = $openingStockQtyInterlining + ($transferFromFloatingInterlining + $transferFromReceivedInterlining) - ($transferToReceivedInterlining + $transferToFloatingInterlining);

                    $openingStockQtyFabricCount = $openingStockItemWise[$wb_key]['fabric_count'] ?? 0;// - $currentReceivedFabricCount + ($currenctIssueFabricCount + $currenctGslIssueFabricCount);
                    // Adding Transfer Data
                    // $openingStockQtyFabricCount = $openingStockQtyFabricCount + ($transferFromFloatingFabricCount + $transferFromReceivedFabricCount) - ($transferToReceivedFabricCount + $transferToFloatingFabricCount);

                    $openingStockQtyPocketingCount = $openingStockItemWise[$wb_key]['pocketing_count'] ?? 0;// - $currentReceivedPocketingCount + ($currenctIssuePocketingCount + $currenctGslIssuePocketingCount);
                    // Adding Transfer Data
                    // $openingStockQtyPocketingCount = $openingStockQtyPocketingCount + ($transferFromFloatingPocketingCount + $transferFromReceivedPocketingCount) - ($transferToReceivedPocketingCount + $transferToFloatingPocketingCount);

                    $openingStockQtyInterliningCount = $openingStockItemWise[$wb_key]['interlining_count'] ?? 0;// - $currentReceivedInterliningCount + ($currenctIssueInterliningCount + $currenctGslIssueInterliningCount);
                    // Adding Transfer Data
                    // $openingStockQtyInterliningCount = $openingStockQtyInterliningCount + ($transferFromFloatingInterliningCount + $transferFromReceivedInterliningCount) - ($transferToReceivedInterliningCount + $transferToFloatingInterliningCount);
                    
                    $openingStockQty = $openingStockQtyFabric + $openingStockQtyPocketing + $openingStockQtyInterlining;

                    $openingStockQtyFabric = $openingStockItemWise[$wb_key][McatItem::ITEM_FABRIC] ?? 0;
                    $openingStockQtyPocketing = $openingStockItemWise[$wb_key][McatItem::ITEM_POCKETING] ?? 0;
                    $openingStockQtyInterlining = $openingStockItemWise[$wb_key][McatItem::ITEM_INTERLINING] ?? 0;

                    $openingStockQty = $openingStockQtyFabric + $openingStockQtyPocketing + $openingStockQtyInterlining;

                    $openingStockQtyFabricCount = $openingStockItemWise[$wb_key]['fabric_count'] ?? 0;
                    $openingStockQtyPocketingCount = $openingStockItemWise[$wb_key]['pocketing_count'] ?? 0;
                    $openingStockQtyInterliningCount = $openingStockItemWise[$wb_key]['interlining_count'] ?? 0;
                    // $openingStk += ($openingStock[$wb_key] ?? 0);
                    // $rcvStk += $current_received;
                    // $issStk += $currenct_issue;
                    // $gslStk += $currenct_gsl_issue;
                }

                $closingStockQty = ($openingStockQty + $received) - ($issued + $gsl_issued);

                $closingStockQtyFabric = ($openingStockQtyFabric + $receivedFabric + $fabricIssueReturn) - ($issuedFabric + $gslIssuedFabric);
                // Adding transfer fabric
                $closingStockQtyFabric = $closingStockQtyFabric + $gslReturnReceivedFabric - $transferFromReceivedFabric + $transferToReceivedFabric;
                // dump((float)$transferFromReceivedFabric);
                // if ((float)$transferToReceivedFabric == 186.00) {
                //     dd(($openingStockQtyFabric + $receivedFabric + $fabricIssueReturn) - ($issuedFabric + $gslIssuedFabric), $closingStockQtyFabric);
                // }

                $closingStockQtyPocketing = ($openingStockQtyPocketing + $receivedPocketing + $pocketingIssueReturn) - ($issuedPocketing + $gslIssuedPocketing);
                // Adding transfer fabric
                $closingStockQtyPocketing = $closingStockQtyPocketing + $gslReturnReceivedPocketing - $transferFromReceivedPocketing + $transferToReceivedPocketing;
                
                $closingStockQtyInterlining = ($openingStockQtyInterlining + $receivedInterlining + $interliningIssueReturn) - ($issuedInterlining + $gslIssuedInterlining);
                // Adding transfer fabric
                $closingStockQtyInterlining = $closingStockQtyInterlining + $gslReturnReceivedInterlining - $transferFromReceivedInterlining + $transferToReceivedInterlining;

                $closingStockQty = $closingStockQtyFabric + $closingStockQtyPocketing + $closingStockQtyInterlining;

                $closingStockQtyFabricCount = ($openingStockQtyFabricCount + $receivedFabricCount + $fabricIssueReturnCount) - ($issuedFabricCount + $gslIssuedFabricCount);
                // Adding transfer count
                $closingStockQtyFabricCount = $closingStockQtyFabricCount + $gslReturnReceivedFabricCount - $transferFromReceivedFabricCount + $transferToReceivedFabricCount;
                // dump($gslReturnReceivedFabriCount);
                $closingStockQtyPocketingCount = ($openingStockQtyPocketingCount + $receivedPocketingCount + $pocketingIssueReturnCount) - ($issuedPocketingCount + $gslIssuedPocketingCount);
                // Adding transfer count
                $closingStockQtyPocketingCount = $closingStockQtyPocketingCount + $gslReturnReceivedPocketingCount - $transferFromReceivedPocketingCount + $transferToReceivedPocketingCount;

                $closingStockQtyInterliningCount = ($openingStockQtyInterliningCount + $receivedInterliningCount + $interliningIssueReturnCount) - ($issuedInterliningCount + $gslIssuedInterliningCount);// Adding transfer count
                // Adding transfer count
                $closingStockQtyInterliningCount = $closingStockQtyInterliningCount + $gslReturnReceivedInterliningCount - $transferFromReceivedInterliningCount + $transferToReceivedInterliningCount;

                $closingStockQtyCount = $closingStockQtyFabricCount + $closingStockQtyPocketingCount + $closingStockQtyInterliningCount;

                if ($received > 0 || $issued > 0 || $gsl_issued > 0 || $openingStockQty > 0 || $closingStockQty > 0) {
                    $totalDayIssued = $issued + $gsl_issued;
                    $totalDayIssuedFabric = $issuedFabric + $gslIssuedFabric;
                    $totalDayIssuedPocketing = $issuedPocketing + $gslIssuedPocketing;
                    $totalDayIssuedInterlining = $issuedInterlining + $gslIssuedInterlining;

                    $warehouse_summary['buyers'][$b_id] = [
                        'dcf_id' => array_merge($openingDcfFabric, $pocketingDcfFabric, $interliningDcfFabric),
                        'b_id' => $b_id,
                        'b_name' => $b_name,
                        // Opening
                        'opening' => $openingStockQty,
                        'opening_fabric' => $openingStockQtyFabric,
                        'opening_pocketing' => $openingStockQtyPocketing,
                        'opening_interlining' => $openingStockQtyInterlining,

                        'opening_count' => $openingStockQtyFabricCount + $openingStockQtyPocketingCount + $openingStockQtyInterliningCount,
                        'opening_fabric_count' => $openingStockQtyFabricCount,
                        'opening_pocketing_count' => $openingStockQtyPocketingCount,
                        'opening_interlining_count' => $openingStockQtyInterliningCount,

                        // Received
                        'received' => $received,
                        'received_fabric' => $receivedFabric,
                        'received_pocketing' => $receivedPocketing,
                        'received_interlining' => $receivedInterlining,

                        'received_count' => $receivedCount,
                        'received_fabric_count' => $receivedFabricCount,
                        'received_pocketing_count' => $receivedPocketingCount,
                        'received_interlining_count' => $receivedInterliningCount,

                        // Issued
                        'issued' => $issued,
                        'issued_fabric' => $issuedFabric,
                        'issued_pocketing' => $issuedPocketing,
                        'issued_interlining' => $issuedInterlining,
                        
                        'issued_count' => $issuedCount,
                        'issued_fabric_count' => $issuedFabricCount,
                        'issued_pocketing_count' => $issuedPocketingCount,
                        'issued_interlining_count' => $issuedInterliningCount,

                        // GSL Issued
                        'gsl_issued' => $gsl_issued,
                        'gsl_issued_fabric' => $gslIssuedFabric,
                        'gsl_issued_pocketing' => $gslIssuedPocketing,
                        'gsl_issued_interlining' => $gslIssuedInterlining,
                        
                        'gsl_issued_count' => $gslIssuedCount,
                        'gsl_issued_fabric_count' => $gslIssuedFabricCount,
                        'gsl_issued_pocketing_count' => $gslIssuedPocketingCount,
                        'gsl_issued_interlining_count' => $gslIssuedInterliningCount,

                        // Total Issued
                        'total_day_issued' => $totalDayIssued,
                        'total_day_issued_fabric' => $totalDayIssuedFabric,
                        'total_day_issued_pocketing' => $totalDayIssuedPocketing,
                        'total_day_issued_interlining' => $totalDayIssuedInterlining,

                        'gsl_return_floating_fabric' => $gslReturnFloatingFabric,
                        'gsl_return_received_fabric' => $gslReturnReceivedFabric,
                        'gsl_return_floating_pocketing' => $gslReturnFloatingPocketing,
                        'gsl_return_received_pocketing' => $gslReturnReceivedPocketing,
                        'gsl_return_floating_interlining' => $gslReturnFloatingInterlining,
                        'gsl_return_received_interlining' => $gslReturnReceivedInterlining,
                        
                        'total_day_issued_count' => $issuedCount + $gslIssuedCount,
                        'total_day_issued_fabric_count' => $issuedFabricCount + $gslIssuedFabricCount,
                        'total_day_issued_pocketing_count' => $issuedPocketingCount + $gslIssuedPocketingCount,
                        'total_day_issued_interlining_count' => $issuedInterliningCount + $gslIssuedInterliningCount,

                        // Closing
                        'closing' => $closingStockQty,
                        'closing_fabric' => $closingStockQtyFabric,
                        'closing_pocketing' => $closingStockQtyPocketing,
                        'closing_interlining' => $closingStockQtyInterlining,
                        
                        'closing_count' => $closingStockQtyCount,
                        'closing_fabric_count' => $closingStockQtyFabricCount,
                        'closing_pocketing_count' => $closingStockQtyPocketingCount,
                        'closing_interlining_count' => $closingStockQtyInterliningCount,

                        'transfer_to_floating_fabric' => $transferToFloatingFabric,
                        'transfer_to_floating_pocketing' => $transferToFloatingPocketing,
                        'transfer_to_floating_interlining' => $transferToFloatingInterlining,
                        'transfer_to_floating_fabric_count' => $transferToFloatingFabricCount,
                        'transfer_to_floating_pocketing_count' => $transferToFloatingPocketingCount,
                        'transfer_to_floating_interlining_count' => $transferToFloatingInterliningCount,
                        'transfer_to_received_fabric' => $transferToReceivedFabric,
                        'transfer_to_received_pocketing' => $transferToReceivedPocketing,
                        'transfer_to_received_interlining' => $transferToReceivedInterlining,
                        'transfer_to_received_fabric_count' => $transferToReceivedFabricCount,
                        'transfer_to_received_pocketing_count' => $transferToReceivedPocketingCount,
                        'transfer_to_received_interlining_count' => $transferToReceivedInterliningCount,
                        'transfer_to_rejected_fabric' => $transferToRejectedFabric,
                        'transfer_to_rejected_pocketing' => $transferToRejectedPocketing,
                        'transfer_to_rejected_interlining' => $transferToRejectedInterlining,
                        'transfer_to_rejected_fabric_count' => $transferToRejectedFabricCount,
                        'transfer_to_rejected_pocketing_count' => $transferToRejectedPocketingCount,
                        'transfer_to_rejected_interlining_count' => $transferToRejectedInterliningCount,

                        'transfer_from_floating_fabric' => $transferFromFloatingFabric,
                        'transfer_from_floating_pocketing' => $transferFromFloatingPocketing,
                        'transfer_from_floating_interlining' => $transferFromFloatingInterlining,
                        'transfer_from_floating_fabric_count' => $transferFromFloatingFabricCount,
                        'transfer_from_floating_pocketing_count' => $transferFromFloatingPocketingCount,
                        'transfer_from_floating_interlining_count' => $transferFromFloatingInterliningCount,
                        'transfer_from_received_fabric' => $transferFromReceivedFabric,
                        'transfer_from_received_pocketing' => $transferFromReceivedPocketing,
                        'transfer_from_received_interlining' => $transferFromReceivedInterlining,
                        'transfer_from_received_fabric_count' => $transferFromReceivedFabricCount,
                        'transfer_from_received_pocketing_count' => $transferFromReceivedPocketingCount,
                        'transfer_from_received_interlining_count' => $transferFromReceivedInterliningCount,
                        'transfer_from_rejected_fabric' => $transferFromRejectedFabric,
                        'transfer_from_rejected_pocketing' => $transferFromRejectedPocketing,
                        'transfer_from_rejected_interlining' => $transferFromRejectedInterlining,
                        'transfer_from_rejected_fabric_count' => $transferFromRejectedFabricCount,
                        'transfer_from_rejected_pocketing_count' => $transferFromRejectedPocketingCount,
                        'transfer_from_rejected_interlining_count' => $transferFromRejectedInterliningCount,

                        'total_cutting_return' => $totalCuttingReturn,
                        'fabric_issue_return' => $fabricIssueReturn,
                        'pocketing_issue_return' => $pocketingIssueReturn,
                        'interlining_issue_return' => $interliningIssueReturn,
                        'total_cutting_return_count' => $totalCuttingReturnCount,
                        'fabric_issue_return_count' => $fabricIssueReturnCount,
                        'pocketing_issue_return_count' => $pocketingIssueReturnCount,
                        'interlining_issue_return_count' => $interliningIssueReturnCount,
                    ];

                    $warehouse_summary['total_opening'] += $openingStockQty;
                    $warehouse_summary['total_opening_fabric'] += $openingStockQtyFabric;
                    $warehouse_summary['total_opening_pocketing'] += $openingStockQtyPocketing;
                    $warehouse_summary['total_opening_interlining'] += $openingStockQtyInterlining;
                    $warehouse_summary['opening_count'] += ($openingStockQtyFabricCount + $openingStockQtyPocketingCount + $openingStockQtyInterliningCount);

                    $warehouse_summary['total_received'] += $received;
                    $warehouse_summary['total_received_fabric'] += $receivedFabric;
                    $warehouse_summary['total_received_pocketing'] += $receivedPocketing;
                    $warehouse_summary['total_received_interlining'] += $receivedInterlining;

                    $warehouse_summary['total_issued'] += $issued;
                    $warehouse_summary['total_issued_fabric'] += $issuedFabric;
                    $warehouse_summary['total_issued_pocketing'] += $issuedPocketing;
                    $warehouse_summary['total_issued_interlining'] += $issuedInterlining;

                    $warehouse_summary['total_gsl_issued'] += $gsl_issued;
                    $warehouse_summary['total_gsl_issued_fabric'] += $gslIssuedFabric;
                    $warehouse_summary['total_gsl_issued_pocketing'] += $gslIssuedPocketing;
                    $warehouse_summary['total_gsl_issued_interlining'] += $gslIssuedInterlining;

                    $warehouse_summary['total_day_issued'] += $totalDayIssued;
                    $warehouse_summary['total_day_issued_fabric'] += $totalDayIssuedFabric;
                    $warehouse_summary['total_day_issued_pocketing'] += $totalDayIssuedPocketing;
                    $warehouse_summary['total_day_issued_interlining'] += $totalDayIssuedInterlining;

                    $warehouse_summary['gsl_return_floating_fabric'] += $gslReturnFloatingFabric;
                    $warehouse_summary['gsl_return_received_fabric'] += $gslReturnReceivedFabric;
                    $warehouse_summary['gsl_return_floating_pocketing'] += $gslReturnFloatingPocketing;
                    $warehouse_summary['gsl_return_received_pocketing'] += $gslReturnReceivedPocketing;
                    $warehouse_summary['gsl_return_floating_interlining'] += $gslReturnFloatingInterlining;
                    $warehouse_summary['gsl_return_received_interlining'] += $gslReturnReceivedInterlining;

                    $warehouse_summary['total_closing'] += $closingStockQty;
                    $warehouse_summary['total_closing_fabric'] += $closingStockQtyFabric;
                    $warehouse_summary['total_closing_pocketing'] += $closingStockQtyPocketing;
                    $warehouse_summary['total_closing_interlining'] += $closingStockQtyInterlining;

                    $warehouse_summary['closing_count'] += $closingStockQtyCount;

                    $warehouse_summary['cutting_return_fabric'] += $fabricIssueReturn;
                    $warehouse_summary['cutting_return_pocketing'] += $pocketingIssueReturn;
                    $warehouse_summary['cutting_return_interlining'] += $interliningIssueReturn;

                    $warehouse_summary['transfer_from_floating_fabric'] += $transferFromFloatingFabric;
                    $warehouse_summary['transfer_from_floating_pocketing'] += $transferFromFloatingPocketing;
                    $warehouse_summary['transfer_from_floating_interlining'] += $transferFromFloatingInterlining;
                    $warehouse_summary['transfer_from_received_fabric'] += $transferFromReceivedFabric;
                    $warehouse_summary['transfer_from_received_pocketing'] += $transferFromReceivedPocketing;
                    $warehouse_summary['transfer_from_received_interlining'] += $transferFromReceivedInterlining;
                    $warehouse_summary['transfer_from_rejected_fabric'] += $transferFromRejectedFabric;
                    $warehouse_summary['transfer_from_rejected_pocketing'] += $transferFromRejectedPocketing;
                    $warehouse_summary['transfer_from_rejected_interlining'] += $transferFromRejectedInterlining;

                    $warehouse_summary['transfer_to_floating_fabric'] += $transferToFloatingFabric;
                    $warehouse_summary['transfer_to_floating_pocketing'] += $transferToFloatingPocketing;
                    $warehouse_summary['transfer_to_floating_interlining'] += $transferToFloatingInterlining;
                    $warehouse_summary['transfer_to_received_fabric'] += $transferToReceivedFabric;
                    $warehouse_summary['transfer_to_received_pocketing'] += $transferToReceivedPocketing;
                    $warehouse_summary['transfer_to_received_interlining'] += $transferToReceivedInterlining;
                    $warehouse_summary['transfer_to_rejected_fabric'] += $transferToRejectedFabric;
                    $warehouse_summary['transfer_to_rejected_pocketing'] += $transferToRejectedPocketing;
                    $warehouse_summary['transfer_to_rejected_interlining'] += $transferToRejectedInterlining;
                }
            }

            if (!empty($warehouse_summary['buyers'])) {
                $summary_data[$warehouse_id] = $warehouse_summary;
            }
        }
        //  dd(collect($openingStock)->sum(),
        //  collect($dateRangeFabricRolls)->sum('total_qty'),
        //  collect($dateRangeRollWarehouseBuyer)->sum(),
        // collect($dateRangeGSLIssue),
        //  collect($rollReceived)->sum('total_qty'),
        //  collect($rollIssue)->sum('total_qty'),
        //  $openingStk,$rcvStk,$issStk,$gslStk

        // );

        return array_values($summary_data);
    }

    private function _getOpening()
    {
        // $start = microtime(true);
        $fields = json_decode(request()->fields);
        request()->type;
        request()->buyer;
        request()->warehouse;
        request()->item;

        $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();

        $articles = article_by_id();
        $items = item_by_id();
        $buyers = buyer_by_id();

        $inprocess = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'fcr.warehouse_id', '=', 'w.id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'fcr.gi_id')
            ->leftJoin('mr_order_entry as o1', 'o1.order_id', '=', 'fcr.order_id')
            ->leftJoin('mr_order_entry as o2', 'o2.order_id', '=', 'fcr.gi_order_id')
            ->leftJoin('mbm_store_inventory.st_inventory as invs', 'invs.roll', '=', 'fcr.roll_no')
            ->select([
                'fcr.roll_no as roll',
                DB::raw("COALESCE(o1.order_code, o2.order_code) AS `order`"),
                'fcr.aw_clr_name',
                'fcr.aw_clr_addt_name',
                "fcr.art_id",
                "fcr.item_id",
                DB::raw('COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, gi.mr_buyer_b_id) as buyer_id'),
                'w.name as warehouse',
                'b.name as bin',
                'gi.challan_no as challan',
                'gi.gate_in_code',
                'gi.package',
                'gi.receive_date',
                DB::raw("COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds) as qty"),
                DB::raw("'Inprocess' AS stage"),
                DB::raw("0 AS issued_qty")
            ])
            // Only rolls NOT in inventory
            ->whereNull('invs.roll')
            ->where(DB::raw("COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds)"), '>', 0)
            // Packing status = 2 (in-process)
            ->where('gi.receive_date', '<', $fields->date)
            ->where('gi.packing_status', 2)
            // Unit filters
            ->when(
                !empty($fields->unit ?? []) && in_array(2, $fields->unit ?? []),
                fn($q) => $q->where('fcr.checked', 1)
            )
            ->when(
                !empty($fields->unit ?? []),
                fn($q) => $q->whereIn('fcr.unit_id', $fields->unit)
            )
            // Warehouse filter
            ->when(!empty(request()->warehouse), fn($q) => $q->where('b.warehouse_id', request()->warehouse))
            // Buyer filter
            ->when(!empty(request()->buyer), fn($q) => $q->where(
                DB::raw('COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, gi.mr_buyer_b_id)'),
                request()->buyer
            ))
            // Item category filter (e.g. Fabric, Pocketing)
            ->when(
                !empty(request()->item) && request()->item != -1,
                fn($q) => $q->whereIn('fcr.item_id', $FPIItems[request()->item] ?? [])
            )
            ->get()->map(function($itm) use ($articles, $items, $buyers) {
                $itm->article = isset($articles[$itm->art_id]) && isset($articles[$itm->art_id]->art_name) ? $articles[$itm->art_id]->art_name : '';
                $itm->item = !empty($itm->item_id) ? $items[$itm->item_id]->item_name : '';
                $itm->buyer = isset($buyers[$itm->buyer_id]) && isset($buyers[$itm->buyer_id]->b_shortname) ? $buyers[$itm->buyer_id]->b_shortname : '';

                return $itm;
            })->keyBy('roll');

            // dump($inprocess);

        $inventory = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->join('mbm_store_inventory.st_inventory as invs', 'invs.roll', '=', 'fcr.roll_no') // INNER JOIN
            ->leftJoin('mbm_store_inventory.st_bin as bin', 'fcr.bin_id', '=', 'bin.id')
            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'fcr.warehouse_id', '=', 'w.id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'fcr.gi_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', '=', 'invs.order_id')
            ->select([
                'fcr.roll_no as roll',
                'o.order_code as order',
                'fcr.aw_clr_name',
                'fcr.aw_clr_addt_name',
                "fcr.art_id",
                "fcr.item_id",
                DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id) as buyer_id'),
                'w.name AS warehouse',
                'bin.name AS bin',
                'gi.challan_no as challan',
                'gi.gate_in_code',
                'gi.package',
                'gi.receive_date',
                // DB::raw("CASE WHEN invs.roll_stage = 99 THEN invs.issued_qty ELSE invs.remaining_qty END AS qty"),
                'invs.remaining_qty AS qty',
                'invs.issued_qty AS issued_qty',
                DB::raw("
                    CASE 
                        WHEN invs.roll_stage = 1 THEN 'Inventory'
                        WHEN invs.roll_stage = 2 THEN 'Stock'
                        WHEN invs.roll_stage = 3 THEN 'Leftover'
                        WHEN invs.roll_stage = 99 THEN 'Issued'
                        ELSE 'Unknown'
                    END AS stage
                ")
            ])
            ->where('gi.receive_date', '<', $fields->date)
            // ->where('invs.remaining_qty', '>', 0)
            ->whereIn('invs.roll_stage', [1,2,3,99])
            // Unit filters
            ->when(
                !empty($fields->unit ?? []) && in_array(2, $fields->unit ?? []),
                fn($q) => $q->where('fcr.checked', 1)
            )
            ->when(
                !empty($fields->unit ?? []),
                fn($q) => $q->whereIn('fcr.unit_id', $fields->unit)
            )
            // Warehouse
            ->when(!empty(request()->warehouse), 
                fn($q) => $q->where('bin.warehouse_id', request()->warehouse)
            )
            // Buyer
            ->when(!empty(request()->buyer), 
                fn($q) => $q->where(DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)'), request()->buyer)
            )
            // Item category
            ->when(
                !empty(request()->item) && request()->item != -1,
                fn($q) => $q->whereIn('fcr.item_id', $FPIItems[request()->item] ?? [])
            )
            ->get()->map(function($itm) use ($articles, $items, $buyers) {
                $itm->article = isset($articles[$itm->art_id]) && isset($articles[$itm->art_id]->art_name) ? $articles[$itm->art_id]->art_name : '';
                $itm->item = !empty($itm->item_id) ? $items[$itm->item_id]->item_name : '';
                $itm->buyer = isset($buyers[$itm->buyer_id]) && isset($items[$itm->item_id]->item_name) ? $buyers[$itm->buyer_id]->b_shortname : '';

                return $itm;
            })->keyBy('roll');
            // dump($inventory);

            // dd($inprocess, $inventory);
            $opening = $inprocess->merge($inventory);

            return $opening;
    }

    public function getRollInformations(Request $request)
    {
        try {
            $start = microtime(true);
            $fields = json_decode($request->fields);
            $request->type;
            $request->buyer;
            $request->warehouse;
            $request->item;

            $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();

            $articles = article_by_id();
            $items = item_by_id();
            $buyers = buyer_by_id();

            if ($request->type == 'opening') {
                $articles = article_by_id();
                $items = item_by_id();
                $buyers = buyer_by_id();

                if (empty($request->dcfs)) {
                    throw new UserDisplayableException("Need roll identification!");
                }

                $opening = DB::table("mbm_store_transaction.daily_closing_rolls as dcr")
                            ->select(
                                'dcr.dcf_id',
                                'fcr.roll_no as roll',
                                DB::raw("COALESCE(o1.order_code, o2.order_code) AS `order`"),
                                'fcr.aw_clr_name',
                                'fcr.aw_clr_addt_name',
                                "fcr.art_id",
                                "fcr.item_id",
                                DB::raw('COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, gi.mr_buyer_b_id) as buyer_id'),
                                'w.name as warehouse',
                                'b.name as bin',
                                'gi.challan_no as challan',
                                'gi.gate_in_code',
                                'gi.package',
                                'gi.receive_date',
                                'dcr.inv_yds as qty'
                            )
                            ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', 'dcr.roll_no')
                            ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
                            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'dcr.warehouse_id', '=', 'w.id')
                            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'fcr.gi_id')
                            ->leftJoin('mr_order_entry as o1', 'o1.order_id', '=', 'fcr.order_id')
                            ->leftJoin('mr_order_entry as o2', 'o2.order_id', '=', 'fcr.gi_order_id')
                            ->when(!empty($request->dcfs), function ($q) use ($request) {
                                $q->whereIn('dcr.dcf_id', $request->dcfs);
                            })
                            ->get()
                            ->groupBy('roll')
                            ->map(function ($rows) {
                                return $rows->first();
                            })
                            ->map(function($itm) use ($articles, $items, $buyers) {
                                $itm->article = isset($articles[$itm->art_id]) && isset($articles[$itm->art_id]->art_name) ? $articles[$itm->art_id]->art_name : '';
                                $itm->item = !empty($itm->item_id) ? $items[$itm->item_id]->item_name : '';
                                $itm->buyer = isset($buyers[$itm->buyer_id]) && isset($buyers[$itm->buyer_id]->b_shortname) ? $buyers[$itm->buyer_id]->b_shortname : '';

                                return $itm;
                            })->values();

                $total = round($opening->sum('qty'), 2);
                $count = $opening->count();
                // dd($total, $count);

                
                // echo "parsing data <br />";
                $executionTime = round((microtime(true) - $start) * 1000, 2);

                return response()->json([
                    "execution_time" => 'getRollInformations executed in ' . $executionTime . ' ms', 
                    "status" => "success",
                    "message" => "Opening rolls retrieve successfully!",
                    "data" => [
                        "title" => "Opening Rolls",
                        "details" => $opening->map(function ($item) {
                            return collect($item);
                        }),
                        "summary" => [
                            "details" => [
                                "total" => $total,
                                "count" => $count,
                            ],
                            // "total" => $total->sum(),
                            // "count" => $count->sum(),
                        ]
                    ]
                ], 200);
            }

            if ($request->type == 'closing') {
                $opening = $this->_getOpening()->keyBy('roll');

                $currentDate = date('Y-m-d');

                if ($fields->date < $currentDate) {

                }

                // receive
                $inprocessRcv = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                    ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
                    ->leftJoin('mbm_store_inventory.st_warehouse as w', 'fcr.warehouse_id', '=', 'w.id')
                    ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'fcr.gi_id')
                    ->leftJoin('mr_order_entry as o1', 'o1.order_id', '=', 'fcr.order_id')
                    ->leftJoin('mr_order_entry as o2', 'o2.order_id', '=', 'fcr.gi_order_id')
                    ->leftJoin('mbm_store_inventory.st_inventory as invs', 'invs.roll', '=', 'fcr.roll_no')
                    ->select([
                        'fcr.roll_no as roll',
                        DB::raw("COALESCE(o1.order_code, o2.order_code) AS `order`"),
                        'fcr.aw_clr_name',
                        'fcr.aw_clr_addt_name',
                        "fcr.art_id",
                        "fcr.item_id",
                        DB::raw('COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, gi.mr_buyer_b_id) as buyer_id'),
                        'w.name as warehouse',
                        'b.name as bin',
                        'gi.challan_no as challan',
                        'gi.gate_in_code',
                        'gi.package',
                        'gi.receive_date',
                        DB::raw("COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds) as qty"),
                        DB::raw("'Inprocess' AS stage")
                    ])
                    // Only rolls NOT in inventory
                    ->whereNull('invs.roll')
                    ->where(DB::raw("COALESCE(NULLIF(fcr.act_yds, 0), fcr.inv_yds)"), '>', 0)
                    // Packing status = 2 (in-process)
                    ->where('gi.receive_date', $fields->date)
                    ->where('gi.packing_status', 2)
                    // Unit filters
                    ->when(
                        !empty($fields->unit ?? []) && in_array(2, $fields->unit ?? []),
                        fn($q) => $q->where('fcr.checked', 1)
                    )
                    ->when(
                        !empty($fields->unit ?? []),
                        fn($q) => $q->whereIn('fcr.unit_id', $fields->unit)
                    )
                    // Warehouse filter
                    ->when(!empty(request()->warehouse), fn($q) => $q->where('b.warehouse_id', request()->warehouse))
                    // Buyer filter
                    ->when(!empty(request()->buyer), fn($q) => $q->where(
                        DB::raw('COALESCE(o1.mr_buyer_b_id, o2.mr_buyer_b_id, gi.mr_buyer_b_id)'),
                        request()->buyer
                    ))
                    // Item category filter (e.g. Fabric, Pocketing)
                    ->when(
                        !empty(request()->item) && request()->item != -1,
                        fn($q) => $q->whereIn('fcr.item_id', $FPIItems[request()->item] ?? [])
                    )
                    ->get()->map(function($itm) use ($articles, $items, $buyers) {
                        $itm->article = isset($articles[$itm->art_id]) && isset($articles[$itm->art_id]->art_name) ? $articles[$itm->art_id]->art_name : '';
                        $itm->item = !empty($itm->item_id) ? $items[$itm->item_id]->item_name : '';
                        $itm->buyer = isset($buyers[$itm->buyer_id]) && isset($buyers[$itm->buyer_id]->b_shortname) ? $buyers[$itm->buyer_id]->b_shortname : '';

                        return $itm;
                    })->keyBy('roll');

                $inventoryRcv = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                    ->join('mbm_store_inventory.st_inventory as invs', 'invs.roll', '=', 'fcr.roll_no') // INNER JOIN
                    ->leftJoin('mbm_store_inventory.st_bin as bin', 'fcr.bin_id', '=', 'bin.id')
                    ->leftJoin('mbm_store_inventory.st_warehouse as w', 'fcr.warehouse_id', '=', 'w.id')
                    ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'fcr.gi_id')
                    ->leftJoin('mr_order_entry as o', 'o.order_id', '=', 'invs.order_id')
                    ->select([
                        'fcr.roll_no as roll',
                        'o.order_code as order',
                        'fcr.aw_clr_name',
                        'fcr.aw_clr_addt_name',
                        "fcr.art_id",
                        "fcr.item_id",
                        DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id) as buyer_id'),
                        'w.name AS warehouse',
                        'bin.name AS bin',
                        'gi.challan_no as challan',
                        'gi.gate_in_code',
                        'gi.package',
                        'gi.receive_date',
                        'invs.remaining_qty AS qty',
                        DB::raw("
                            CASE 
                                WHEN invs.roll_stage = 1 THEN 'Inventory'
                                WHEN invs.roll_stage = 2 THEN 'Stock'
                                WHEN invs.roll_stage = 3 THEN 'Leftover'
                                WHEN invs.roll_stage = 99 THEN 'Issued'
                                ELSE 'Unknown'
                            END AS stage
                        ")
                    ])
                    ->where('gi.receive_date', $fields->date)
                    // ->where('invs.remaining_qty', '>', 0)
                    ->whereIn('invs.roll_stage', [1,2,3,99])
                    // Unit filters
                    ->when(
                        !empty($fields->unit ?? []) && in_array(2, $fields->unit ?? []),
                        fn($q) => $q->where('fcr.checked', 1)
                    )
                    ->when(
                        !empty($fields->unit ?? []),
                        fn($q) => $q->whereIn('fcr.unit_id', $fields->unit)
                    )
                    // Warehouse
                    ->when(!empty(request()->warehouse), 
                        fn($q) => $q->where('bin.warehouse_id', request()->warehouse)
                    )
                    // Buyer
                    ->when(!empty(request()->buyer), 
                        fn($q) => $q->where(DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)'), request()->buyer)
                    )
                    // Item category
                    ->when(
                        !empty(request()->item) && request()->item != -1,
                        fn($q) => $q->whereIn('fcr.item_id', $FPIItems[request()->item] ?? [])
                    )
                    ->get()->map(function($itm) use ($articles, $items, $buyers) {
                        $itm->article = isset($articles[$itm->art_id]) && isset($articles[$itm->art_id]->art_name) ? $articles[$itm->art_id]->art_name : '';
                        $itm->item = !empty($itm->item_id) ? $items[$itm->item_id]->item_name : '';
                        $itm->buyer = isset($buyers[$itm->buyer_id]) && isset($items[$itm->item_id]->item_name) ? $buyers[$itm->buyer_id]->b_shortname : '';

                        return $itm;
                    })->keyBy('roll');

                $receive = $inprocessRcv->merge($inventoryRcv)->keyBy('roll');

                $openingPlusReceive = $opening->merge($receive)->keyBy('roll');
                
                $rollIssue = DB::table('mbm_store_inventory.st_issue_roll as sir')
                    ->join('mbm_store_inventory.st_issue_details as sid','sir.issue_details_id','sid.id')
                    ->join('mbm_store_inventory.st_issue as si', 'sid.issue_id', 'si.id')
                    ->join('mbm_store_inventory.st_inventory as sinv','sir.roll_no','sinv.roll')
                    ->join('mbm_store_inventory.fabric_color_rolls as fcr','sir.roll_no','fcr.roll_no')
                    ->leftJoin('mbm_store_inventory.st_bin as bin', 'fcr.bin_id', '=', 'bin.id')
                    ->leftJoin('mbm_store_inventory.st_warehouse as w', 'fcr.warehouse_id', '=', 'w.id')
                    ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                    ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
                    ->leftJoin('mr_order_entry as o', 'o.order_id', '=', 'sinv.order_id')
                    ->select([
                        'fcr.roll_no as roll',
                        'o.order_code as order',
                        'fcr.aw_clr_name',
                        'fcr.aw_clr_addt_name',
                        "fcr.art_id",
                        "fcr.item_id",
                        DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id) as buyer_id'),
                        'w.name AS warehouse',
                        'bin.name AS bin',
                        'gi.challan_no as challan',
                        'gi.gate_in_code',
                        'gi.package',
                        'gi.receive_date',
                        DB::raw('sinv.qty - IFNULL(sinv.remaining_qty,0) AS qty'),
                        DB::raw("
                            CASE 
                                WHEN sinv.roll_stage = 1 THEN 'Inventory'
                                WHEN sinv.roll_stage = 2 THEN 'Stock'
                                WHEN sinv.roll_stage = 3 THEN 'Leftover'
                                WHEN sinv.roll_stage = 99 THEN 'Issued'
                                ELSE 'Unknown'
                            END AS stage
                        ")
                    ])
                    ->where('si.type',1)
                    ->when($fields->date, function ($q) use ($fields) {
                        $q->where('si.issue_date', $fields->date);
                    })
                    ->when(
                        !empty($fields->unit ?? []) && in_array(2, $fields->unit ?? []),
                        fn($q) => $q->where('fcr.checked', 1)
                    )
                    ->when(
                        !empty($fields->unit ?? []),
                        fn($q) => $q->whereIn('fcr.unit_id', $fields->unit)
                    )
                    ->when(
                        !empty($fields->unit ?? []),
                        fn($q) => $q->whereIn('si.unit_id', $fields->unit)
                    )
                    ->where('gi.packing_status', 2)
                    ->when(!empty(request()->buyer), 
                        fn($q) => $q->where(DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)'), request()->buyer)
                    )
                    ->when(!empty(request()->warehouse), 
                        fn($q) => $q->where('bin.warehouse_id', request()->warehouse)
                    )
                    ->when(
                        !empty(request()->item) && request()->item != -1,
                        fn($q) => $q->whereIn('fcr.item_id', $FPIItems[request()->item] ?? [])
                    )
                    ->get()
                    // dd($rollIssue);
                    ->map(function($itm) use ($articles, $items, $buyers) {
                        $itm->article = isset($articles[$itm->art_id]) && isset($articles[$itm->art_id]->art_name) ? $articles[$itm->art_id]->art_name : '';
                        $itm->item = !empty($itm->item_id) ? $items[$itm->item_id]->item_name : '';
                        $itm->buyer = isset($buyers[$itm->buyer_id]) && isset($items[$itm->item_id]->item_name) ? $buyers[$itm->buyer_id]->b_shortname : '';

                        return $itm;
                    })->keyBy('roll');

                $currentGSLIssue = DB::table("mbm_store_inventory.gsl_challans as gc")
                    ->join('mbm_store_inventory.gsl_challan_rolls as gcr','gc.id','gcr.gc_id')
                    // ->join('mbm_store_inventory.fabric_color_rolls as fcr','gcr.fcr_id','fcr.id')
                    ->leftJoin('mbm_store_inventory.st_bin as b', 'gcr.bin_id', '=', 'b.id')
                    ->leftJoin('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
                    ->leftJoin('mr_order_entry as o', 'gcr.final_order_id', '=', 'o.order_id')
                    ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', 'gcr.roll_no')
                    ->leftJoin('mbm_store_inventory.st_inventory as invs', 'invs.roll', 'fcr.roll_no')
                    ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                    ->select([
                        'fcr.roll_no as roll',
                        'o.order_code as order',
                        'fcr.aw_clr_name',
                        'fcr.aw_clr_addt_name',
                        "fcr.art_id",
                        "fcr.item_id",
                        DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id) as buyer_id'),
                        'w.name AS warehouse',
                        'b.name AS bin',
                        'gi.challan_no as challan',
                        'gi.gate_in_code',
                        'gi.package',
                        'gi.receive_date',
                        'gcr.transfer_qty AS qty',
                        DB::raw("
                            CASE 
                                WHEN invs.roll_stage = 1 THEN 'Inventory'
                                WHEN invs.roll_stage = 2 THEN 'Stock'
                                WHEN invs.roll_stage = 3 THEN 'Leftover'
                                WHEN invs.roll_stage = 99 THEN 'Issued'
                                ELSE 'Unknown'
                            END AS stage
                        ")
                    ])
                    ->when(
                        !empty($fields->unit ?? []) && in_array(2, $fields->unit ?? []),
                        fn($q) => $q->where('fcr.checked', 1)
                    )
                    ->when(
                        !empty($fields->unit ?? []),
                        fn($q) => $q->whereIn('gc.user_unit_id', $fields->unit)
                    )
                    ->where('gi.packing_status', 2)
                    // ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    //     $q->whereIn('gc.user_unit_id', $input['unit']);
                    // })
                    ->when($fields->date, function ($q) use ($fields) {
                        $q->whereBetween('gc.challan_date', [$fields->date.' 00:00:01', $fields->date.' 23:59:59']);
                    })
                    ->when(!empty(request()->warehouse), 
                        fn($q) => $q->where('b.warehouse_id', request()->warehouse)
                    )
                    // Buyer
                    ->when(!empty(request()->buyer), 
                        fn($q) => $q->where(DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)'), request()->buyer)
                    )
                    // Item category
                    ->when(
                        !empty(request()->item) && request()->item != -1,
                        fn($q) => $q->whereIn('invs.item_id', $FPIItems[request()->item] ?? [])
                    )
                    // ->when(isset($input['warehouse_id']) && !empty($input['warehouse_id']), function ($q) use ($input) {
                    //         $q->where('b.warehouse_id', $input['warehouse_id']);
                    //     })
                    // ->groupBy('wb_key')
                    ->get()
                    ->keyBy('roll');

                $currentGSLIssueChallan = DB::table("mbm_production.pr_challan_master as gc")
                    ->join('mbm_production.pr_challan_child_general as gcr','gc.id','gcr.pr_challan_master_id')
                    // ->join('mbm_store_inventory.fabric_color_rolls as fcr','gcr.fcr_id','fcr.id')
                    ->leftJoin('mbm_store_inventory.st_bin as b', 'gcr.bin_id', '=', 'b.id')
                    ->leftJoin('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
                    ->leftJoin('mr_order_entry as o', 'gcr.final_order_id', '=', 'o.order_id')
                    ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', 'gcr.roll_no')
                    ->join('mbm_store_inventory.st_inventory as invs', 'invs.roll', '=', 'fcr.roll_no')
                    ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                    ->select([
                        'fcr.roll_no as roll',
                        'o.order_code as order',
                        'fcr.aw_clr_name',
                        'fcr.aw_clr_addt_name',
                        "fcr.art_id",
                        "fcr.item_id",
                        DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id) as buyer_id'),
                        'w.name AS warehouse',
                        'b.name AS bin',
                        'gi.challan_no as challan',
                        'gi.gate_in_code',
                        'gi.package',
                        'gi.receive_date',
                        'gcr.transfer_qty AS qty',
                        DB::raw("
                            CASE 
                                WHEN invs.roll_stage = 1 THEN 'Inventory'
                                WHEN invs.roll_stage = 2 THEN 'Stock'
                                WHEN invs.roll_stage = 3 THEN 'Leftover'
                                WHEN invs.roll_stage = 99 THEN 'Issued'
                                ELSE 'Unknown'
                            END AS stage
                        ")
                    ])
                    ->when(
                        !empty($fields->unit ?? []) && in_array(2, $fields->unit ?? []),
                        fn($q) => $q->where('fcr.checked', 1)
                    )
                    ->when(
                        !empty($fields->unit ?? []),
                        fn($q) => $q->whereIn('gc.unit_id', $fields->unit)
                    )
                    ->where('gi.packing_status', 2)
                    // ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    //     $q->whereIn('gc.unit_id', $input['unit']);
                    // })
                    ->when($fields->date, function ($q) use ($fields) {
                        $q->whereBetween('gc.challan_date', [$fields->date.' 00:00:01', $fields->date.' 23:59:59']);
                    })
                    ->when(!empty(request()->warehouse), 
                        fn($q) => $q->where('b.warehouse_id', request()->warehouse)
                    )
                    // Buyer
                    ->when(!empty(request()->buyer), 
                        fn($q) => $q->where(DB::raw('COALESCE(o.mr_buyer_b_id, gi.mr_buyer_b_id)'), request()->buyer)
                    )
                    // Item category
                    ->when(
                        !empty(request()->item) && request()->item != -1,
                        fn($q) => $q->whereIn('invs.item_id', $FPIItems[request()->item] ?? [])
                    )
                    ->get()
                    ->keyBy('roll');

                $currentGSLIssueMarged = $currentGSLIssue
                    ->merge($currentGSLIssueChallan)->keyBy('roll');

                $issue = $rollIssue->merge($currentGSLIssueMarged)->keyBy('roll');

                $openingPlusReceive = $openingPlusReceive->map(function ($item, $key) use ($issue) {
                    if ($issue->has($key)) {
                        $item->qty = $item->qty + $issue->get($key)->qty;
                    }
                    return $item;
                });

                $closing = $openingPlusReceive->diffKeys($issue);

                $closing = $closing->groupBy('stage')->map(function ($item) {
                    return $item->keyBy('roll');
                });

                $total = $closing->map(fn($q) => round($q->sum('qty'), 2));
                $count = $closing->map(fn($q) => $q->count());
                
                $executionTime = round((microtime(true) - $start) * 1000, 2);

                return response()->json([
                    "execution_time" => 'getRollInformations executed in ' . $executionTime . ' ms', 
                    "status" => "success",
                    "message" => "Opening rolls retrieve successfully!",
                    "data" => [
                        "title" => "Opening Rolls",
                        "details" => $closing->map(function ($item) {
                            return $item->values();
                        }),
                        "summary" => [
                            "details" => [
                                "total" => $total,
                                "count" => $count,
                            ],
                            "total" => round($total->sum(), 2),
                            "count" => $count->sum(),
                        ]
                    ]
                ], 200);
            }
        } catch (\Exception $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 400);
        }
    }

    public function rollInformations(Request $request)
    {
        $json = gzuncompress(base64_decode($request->rolls));
        $rolls = json_decode($json, true);

        $fabricRolls = DB::table("mbm_store_inventory.fabric_color_rolls as fcr")
            ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->leftJoin('mr_order_entry as o','fcr.gi_order_id','o.order_id')
            ->where('fcr.inv_yds','>',0)
            ->when(isset($input['unit']) && in_array(2,$input['unit']),function($q){
                $q->where("fcr.checked",1);
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('mbm_store_inventory.st_inventory as sinv')
                    ->whereColumn('sinv.roll', 'fcr.roll_no');
            })
            ->whereIn('fcr.roll_no',$rolls)
            ->selectRaw("gi.challan_no,gi.gate_in_code,gi.receive_date,gi.package,fcr.roll_no,fcr.sup_roll_no,
            CASE WHEN fcr.act_yds > 0 THEN fcr.act_yds ELSE fcr.inv_yds END as qty, fcr.inv_mtr,
            b.warehouse_id,b.name as bin_name,'0' as roll_stage")
            ->get();
        $stInventoryRolls = DB::table("mbm_store_inventory.st_inventory as sinv")
            ->join("mbm_store_inventory.fabric_color_rolls as fcr",'sinv.roll','fcr.roll_no')
            ->leftJoin('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            ->leftJoin('mr_order_entry as o','sinv.order_id','o.order_id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->where('sinv.remaining_qty','>',0)
            ->whereIn('sinv.roll',$rolls)
            ->when(isset($input['unit']) && in_array(2,$input['unit']),function($q){
                $q->where("fcr.checked",1);
            })
             ->selectRaw("gi.challan_no,gi.gate_in_code,gi.receive_date,gi.package,fcr.roll_no,fcr.sup_roll_no,
            o.mr_buyer_b_id as buyer_id,b.warehouse_id,sinv.remaining_qty as qty,b.name as bin_name,sinv.roll_stage")
            ->get();
        $data = collect($fabricRolls)->merge($stInventoryRolls)->values()->sortBy('roll_no');
        return response()->json($data);

    }

    public function fabric_return($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

        $data = DB::table('mbm_store_inventory.st_return as sr')
            ->join('mbm_store_inventory.st_return_details as srd', 'srd.issue_id', '=', 'sr.id')
            ->crossJoin(DB::raw('JSON_TABLE(
                srd.qty_seg,
                "$[*]" COLUMNS (
                    roll_no VARCHAR(255) PATH "$.roll_no",
                    roll_json JSON PATH "$"
                )
            ) as jt'))
            ->join('mr_order_entry as o', 'o.order_id', '=', 'srd.order_id')
            ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
            ->join('mr_material_color as c', 'c.clr_id', '=', 'srd.clr_id')
            ->join('users as usr', 'usr.id', '=', 'sr.created_by')
            ->leftJoin('mbm_store_inventory.st_inventory as si', 'si.roll', '=', 'jt.roll_no')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', function ($join) {
                $join->on('fcr.roll_no', '=', 'jt.roll_no')
                    ->whereNull('si.roll');
            })
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', DB::raw('COALESCE(si.gate_in_id, fcr.gi_id)'))
            ->leftJoin('mr_supplier as sp', 'sp.sup_id', 'gi.mr_supplier_id')
            ->leftJoin('mr_article as a', 'a.id', '=', DB::raw('COALESCE(si.art_id, fcr.art_id)'))
            ->selectRaw("
                sr.issue_no as return_code,
                sr.issue_date as return_date,
                srd.req_qty as return_qty,
                o.order_code,
                s.stl_no,
                (CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END) as clr_name,
                o.mr_buyer_b_id as buyer_id,
                sr.unit_id,
                JSON_ARRAYAGG(
                    JSON_MERGE_PRESERVE(
                        jt.roll_json,
                        JSON_OBJECT(
                            'challan_no', gi.challan_no,
                            'package', gi.package,
                            'art_name', a.art_name
                        )
                    )
                ) as qty_seg,
                usr.name as inputBy,
                GROUP_CONCAT(DISTINCT CASE 
                    WHEN si.roll_stage = 1 THEN 'inventory'
                    WHEN si.roll_stage = 2 THEN 'stock'
                    WHEN si.roll_stage = 3 THEN 'leftover'
                    WHEN fcr.is_liability = 1 THEN 'liability'
                    WHEN fcr.roll_type = 2 AND fcr.is_liability = 0 THEN 'claim'
                    ELSE 'inprocess' 
                END) as roll_status,
                COALESCE(GROUP_CONCAT(DISTINCT sp.sup_name ORDER BY sp.sup_name SEPARATOR ', '), '') AS supplier
            ")
            ->groupBy(
                'sr.issue_no',
                'sr.issue_date',
                'srd.req_qty',
                'o.order_code',
                's.stl_no',
                'c.clr_name',
                'c.clr_addt_name',
                'o.mr_buyer_b_id',
                'sr.unit_id',
                'usr.name'
            )
            ->when(!empty($from_date) && !empty($to_date), function ($q) use ($from_date, $to_date) {
                return $q->whereBetween('sr.issue_date', [$from_date, $to_date]);
            })
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                return $q->whereIn('sr.unit_id', $input['unit']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                return $q->whereIn('o.mr_buyer_b_id', $input['buyers']);
            })
            ->when(isset($input['order_id']) && !empty($input['order_id']), function ($q) use ($input) {
                return $q->where('srd.order_id', $input['order_id']);
            })
            ->when(isset($input['stl_id']) && !empty($input['stl_id']), function ($q) use ($input) {
                return $q->where('o.mr_style_stl_id', $input['stl_id']);
            })
            ->orderBy('sr.issue_date', 'asc')
            ->get();

        return $data;
    }

    // public function fabric_return($input)
    // {
    //     $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
    //     $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

    //     $data = DB::table('mbm_store_inventory.st_return as sr')
    //         ->join('mbm_store_inventory.st_return_details as srd', 'srd.issue_id', '=', 'sr.id')
    //         ->crossJoin(DB::raw('JSON_TABLE(
    //             srd.qty_seg,
    //             "$[*]" COLUMNS (
    //                 gi_id VARCHAR(255) PATH "$.gi_id",
    //                 art_id VARCHAR(255) PATH "$.art_id",
    //                 roll_no VARCHAR(255) PATH "$.roll_no"
    //             )
    //         ) as jt'))
    //         ->join('mr_order_entry as o', 'o.order_id', '=', 'srd.order_id')
    //         ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
    //         ->join('mr_material_color as c', 'c.clr_id', '=', 'srd.clr_id')
    //         ->join('users as usr', 'usr.id', '=', 'sr.created_by')
    //         ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', DB::raw('CAST(jt.gi_id AS UNSIGNED)'))
    //         ->leftJoin('mr_article as a', 'a.id', '=', DB::raw('CAST(jt.art_id AS UNSIGNED)'))
    //         ->leftJoin('mbm_store_inventory.st_inventory as si', 'si.roll', '=', 'jt.roll_no')
    //         ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', function ($join) {
    //             $join->on('fcr.roll_no', '=', 'jt.roll_no')
    //                 ->whereNull('si.roll');
    //         })
    //         ->selectRaw("
    //             sr.issue_no as return_code,
    //             sr.issue_date as return_date,
    //             srd.req_qty as return_qty,
    //             o.order_code,
    //             s.stl_no,
    //             (CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END) as clr_name,
    //             o.mr_buyer_b_id as buyer_id,
    //             sr.unit_id,
    //             srd.qty_seg,
    //             usr.name as inputBy,
    //             GROUP_CONCAT(DISTINCT gi.challan_no) as challan_no,
    //             GROUP_CONCAT(DISTINCT gi.package) as package,
    //             CASE 
    //                 WHEN COUNT(DISTINCT jt.art_id) = 1 THEN MIN(a.art_name)
    //                 ELSE GROUP_CONCAT(DISTINCT a.art_name)
    //             END as art_name,
    //             GROUP_CONCAT(DISTINCT jt.roll_no) as roll_no
    //         ")
    //         ->groupBy(
    //             'sr.issue_no',
    //             'sr.issue_date',
    //             'srd.req_qty',
    //             'o.order_code',
    //             's.stl_no',
    //             'c.clr_name',
    //             'c.clr_addt_name',
    //             'o.mr_buyer_b_id',
    //             'sr.unit_id',
    //             'srd.qty_seg',
    //             'usr.name'
    //         )
    //         ->when(!empty($from_date) && !empty($to_date), function ($q) use ($from_date, $to_date) {
    //             return $q->whereBetween('sr.issue_date', [$from_date, $to_date]);
    //         })
    //         ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
    //             return $q->whereIn('sr.unit_id', $input['unit']);
    //         })
    //         ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
    //             return $q->whereIn('o.mr_buyer_b_id', $input['buyers']);
    //         })
    //         ->when(isset($input['order_id']) && !empty($input['order_id']), function ($q) use ($input) {
    //             return $q->where('srd.order_id', $input['order_id']);
    //         })
    //         ->when(isset($input['stl_id']) && !empty($input['stl_id']), function ($q) use ($input) {
    //             return $q->where('o.mr_style_stl_id', $input['stl_id']);
    //         })
    //         ->orderBy('sr.issue_date', 'asc')
    //         ->get();

    //     return $data;
    // }

//     public function fabric_return($input)
// {
//     $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
//     $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

//     $data = DB::table('mbm_store_inventory.st_return as sr')
//         ->join('mbm_store_inventory.st_return_details as srd', 'srd.issue_id', '=', 'sr.id')
//         ->crossJoin(DB::raw('JSON_TABLE(
//             srd.qty_seg,
//             "$[*]" COLUMNS (
//                 gi_id VARCHAR(255) PATH "$.gi_id",
//                 art_id VARCHAR(255) PATH "$.art_id",
//                 roll_no VARCHAR(255) PATH "$.roll_no"
//             )
//         ) as jt'))
//         ->join('mr_order_entry as o', 'o.order_id', '=', 'srd.order_id')
//         ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
//         ->join('mr_material_color as c', 'c.clr_id', '=', 'srd.clr_id')
//         ->join('users as usr', 'usr.id', '=', 'sr.created_by')
//         ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', DB::raw('CAST(jt.gi_id AS UNSIGNED)'))
//         ->leftJoin('mr_article as a', 'a.id', '=', DB::raw('CAST(jt.art_id AS UNSIGNED)'))
//         ->leftJoin('mbm_store_inventory.st_inventory as si', 'si.roll', '=', 'jt.roll_no')
//         ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', function ($join) {
//             $join->on('fcr.roll_no', '=', 'jt.roll_no')
//                  ->whereNull('si.roll'); // Only join fcr if si is null
//         })
//         ->selectRaw("
//             sr.issue_no as return_code,
//             sr.issue_date as return_date,
//             srd.req_qty as return_qty,
//             o.order_code,
//             s.stl_no,
//             (CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END) as clr_name,
//             o.mr_buyer_b_id as buyer_id,
//             sr.unit_id,
//             srd.qty_seg,
//             usr.name as inputBy,
//             gi.challan_no,
//             gi.package,
//             a.art_name,
//             jt.roll_no,
//             CASE 
//                 WHEN si.roll_stage = 1 THEN 'inventory'
//                 WHEN si.roll_stage = 2 THEN 'stock'
//                 WHEN si.roll_stage = 3 THEN 'leftover'
//                 WHEN fcr.roll_type = 1 AND fcr.is_liability = 1 THEN 'liability'
//                 WHEN fcr.roll_type = 2 AND fcr.is_liability = 0 THEN 'claim'
//                 ELSE NULL 
//             END as roll_status
//         ")
//         ->when(!empty($from_date) && !empty($to_date), function ($q) use ($from_date, $to_date) {
//             return $q->whereBetween('sr.issue_date', [$from_date, $to_date]);
//         })
//         ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
//             return $q->whereIn('sr.unit_id', $input['unit']);
//         })
//         ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
//             return $q->whereIn('o.mr_buyer_b_id', $input['buyers']);
//         })
//         ->when(isset($input['order_id']) && !empty($input['order_id']), function ($q) use ($input) {
//             return $q->where('srd.order_id', $input['order_id']);
//         })
//         ->when(isset($input['stl_id']) && !empty($input['stl_id']), function ($q) use ($input) {
//             return $q->where('o.mr_style_stl_id', $input['stl_id']);
//         })
//         ->orderBy('sr.issue_date', 'asc')
//         ->orderBy('jt.roll_no', 'asc')
//         ->get();

//     return $data;
// }

    // public function fabric_return($input)
    // {
    //     $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
    //     $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';

    //     $data = DB::table('mbm_store_inventory.st_return as sr')
    //     ->join('mbm_store_inventory.st_return_details as srd','srd.issue_id','sr.id')
    //     ->join('mr_order_entry as o','srd.order_id','o.order_id')
    //     ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
    //     ->join('mr_material_color as c','srd.clr_id','c.clr_id')
    //     ->join('users as usr','usr.id','sr.created_by')
    //     // ->leftJoin('mbm_store_inventory.st_return_roll as rtr', 'rtr.return_id', 'sr.id')
    //     // ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.roll_no', 'rtr.roll_no')
    //     // ->leftJoin('mr_article as a', 'fcr.art_id', 'a.id')
    //     // ->leftJoin('mbm_store_inventory.st_inventory as si', 'si.roll', 'rtr.roll_no')
    //     // ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', 'si.gate_in_id')
    //     ->selectRaw("sr.issue_no as return_code,sr.issue_date as return_date,srd.req_qty as return_qty,o.order_code,s.stl_no,
    //     (CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name,' (',c.clr_addt_name,')') ELSE c.clr_name END) as clr_name,
    //     o.mr_buyer_b_id as buyer_id,sr.unit_id,srd.qty_seg, usr.name as inputBy")
    //     //, a.art_name, gi.package, si.roll_stage, fcr.sup_roll_no as sp_roll, fcr.inv_mtr
    //      ->when(isset($from_date) && $from_date != '', function ($q) use ($from_date, $to_date) {
    //         return $q->whereBetween('sr.issue_date', [$from_date, $to_date]);
    //     })
    //     ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
    //         $q->whereIn('sr.unit_id', $input['unit']);
    //     })
    //     ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
    //         $q->whereIn('o.mr_buyer_b_id', $input['buyers']);
    //     })
    //     ->when(isset($input['order_id']) && !empty($input['order_id']), function ($q) use ($input) {
    //         $q->where('o.order_id', $input['order_id']);
    //     })
    //     ->when(isset($input['stl_id']) && !empty($input['stl_id']), function ($q) use ($input) {
    //         $q->where('o.mr_style_stl_id', $input['stl_id']);
    //     })
    //     ->orderBy('sr.issue_date','asc')
    //     ->get();
    //     return $data;
    // }

    
    public function booking_report($input)
    {
        $from_date = $input['from_date'] ?? null;
        $to_date   = $input['to_date'] ?? null;
        $units     = $input['unit'] ?? null;
        $order_id  = $input['order_id'] ?? null;
        $category  = $input['category'] ?? null;

        if ((!$from_date || !$to_date) && !$units && !$order_id) {
            return null;
        }
        // dd($category);
        $query = DB::table('mbm_store_inventory.stock_bookings as sb')
            ->join('mbm_store_inventory.st_inventory as si', 'sb.ref_sinv_id', '=', 'si.id')
            ->leftJoin('mr_booking_details as bd', 'sb.subject_id', '=', 'bd.id')
            ->leftJoin('mr_supplier as sup', 'si.sup_id', '=', 'sup.sup_id')
            ->leftJoin('mr_booking as b', 'bd.booking_id', '=', 'b.id')
            ->leftJoin('mr_booking_masters as bm', 'b.booking_master_id', '=', 'bm.id')
            ->leftJoin('users as u', 'sb.created_by', '=', 'u.id')
            ->leftJoin('mr_order_entry as o', 'sb.order_id', '=', 'o.order_id')
            ->leftJoin('mr_order_entry as o2', 'sb.previous_order_id', '=', 'o2.order_id')
            ->leftJoin('mr_supplier_shades as s', 'si.shade_id', '=', 's.id')
            ->leftJoin('mr_tex_count as t', 'si.tex_id', '=', 't.id')
            ->leftJoin('mr_thread_brand as tb', 'si.thread_brand', '=', 'tb.id')
            ->leftJoin('mr_material_color as c', function ($join) {
                $join->on('c.clr_id', '=', DB::raw('COALESCE(bd.crl_id, b.mr_material_color_id)'));
            })
            ->join('mr_cat_item as i', 'si.item_id', '=', 'i.id')
            ->when(!empty($units), fn($q) => $q->whereIn('bm.unit_id', $units))

            ->when(!empty($from_date) && !empty($to_date), 
                fn($q) => $q->whereBetween(DB::raw('DATE(sb.created_at)'), [$from_date, $to_date])
            )

            ->when(!empty($category), fn($q) => 
                $category == '1' 
                    ? $q->where('i.mcat_id', 1)
                    : $q->whereNotIn('i.mcat_id', [1])
            )

            ->when(!empty($order_id), fn($q) => $q->where('sb.order_id', $order_id))
            ->select([
                'sb.id',
                'sb.booking_qty',
                'sb.created_at',
                'sb.order_id',
                'sb.previous_order_id',
                'bm.unit_id',
                'bm.id as master_id',
                'bm.new_booking',
                'bm.booking_supplier_id',
                'b.mr_booking_id',
                'b.id as booking_id',
                'o.order_code',
                'o2.order_code as previous_order_code',
                'u.name as created_by',
                'sup.sup_name',
                'si.roll','si.qty','si.stock_qty','si.remaining_qty',
                'si.booking_qty as st_booking_qty',
                'si.acc_code','si.item_id',
                'i.ref_item','i.item_name',
                'si.thread_brand',
                'tb.name as thread_brand_name',
                's.shade_name',
                't.tex_name','t.length',
                'c.clr_name',
                'bd.remarks',
                DB::raw("COALESCE(bd.crl_id, b.mr_material_color_id) as clr_id"),
                DB::raw("CONCAT_WS('-', b.mr_booking_id, sb.order_id, sb.previous_order_id, si.item_id) as group_key")
            ])
            ->orderBy('sb.id')
            ->get();

        $units = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        // dd($query, collect($query)->sum('booking_qty'));
        return $query->groupBy('group_key')->map(function ($items) use ($units) {

            $first = $items->first();

            return (object)[
                'unit' => $units[$first->unit_id] ?? null,
                'master_id' => $first->master_id,
                'booking_id' => $first->booking_id,
                'booking_no' => $first->mr_booking_id,
                'new_booking' => $first->new_booking,
                'supplier_name' => $first->sup_name,
                'booking_supplier_id' => $first->booking_supplier_id,
                'order_code' => $first->order_code,
                'previous_order_code' => $first->previous_order_code,
                'item_name' => $first->item_name,
                'ref_item' => $first->ref_item,
                'created_by' => $first->created_by,
                'created_at' => $first->created_at,
                'total_booked_stock' => $items->sum('booking_qty'),
                'collapse' => false,
                'data' => $items
            ];
        })
        ->sortByDesc('booking_id')
        ->values();

        /*$query = DB::table('mbm_store_inventory.st_stocks as ss')
            ->join('mbm_store_inventory.st_inventory as si', function ($join) {
                $join->on('ss.order_id', '=', 'si.order_id')
                    ->on('ss.shade_id', '=', 'si.shade_id')
                    ->on('ss.tex_id', '=', 'si.tex_id')
                    ->on('ss.thread_brand', '=', 'si.thread_brand')
                    ->where('si.inspection_type', '=', 'Accessories')
                    ->where('si.roll_stage', '=', 2);
            })
            ->join('mr_buyer as b', 'si.buyer_id', 'b.b_id')
            ->join('mr_supplier as sup', 'si.sup_id', 'sup.sup_id')
            ->join('mr_order_entry as o', 'ss.order_id', 'o.order_id')
            ->join('mr_supplier_shades as s', 'ss.shade_id', 's.id')
            ->join('mr_tex_count as t', 'ss.tex_id', 't.id')
            ->join('mr_thread_brand as tb', 'ss.thread_brand', 'tb.id')
            ->leftJoin('mbm_store_inventory.stock_bookings as sb', 'sb.st_stock_id', '=', 'ss.id')
            ->join('hr_unit as u', 'si.unit_id', '=', 'u.hr_unit_id')
            ->where('ss.receive_stock', '>', 0);

        // Filter by unit
        if (!empty($unit)) {
            $query->where('si.unit_id', $unit);
        }

        // ======================================
        // DATE FILTER USING stock_bookings.created_at
        // ======================================
        if (!empty($from_date) && !empty($to_date)) {
            $query->whereExists(function ($q) use ($from_date, $to_date) {
                $q->from('mbm_store_inventory.stock_bookings as f_sb')
                    ->whereColumn('f_sb.st_stock_id', 'ss.id')
                    ->whereDate('f_sb.created_at', '>=', $from_date)
                    ->whereDate('f_sb.created_at', '<=', $to_date);
            });
        }

        // Select raw (with st_stock_id)
        $data = $query->selectRaw("
                ss.id as st_stock_id,
                ss.order_id,
                ss.shade_id,
                ss.tex_id,
                ss.thread_brand,
                s.shade_name,
                t.tex_name,
                t.length,
                tb.name as thread_brand_name,
                b.b_name as buyer_name,
                sup.sup_name as supplier_name,
                o.order_code,
                u.hr_unit_short_name as unit_name,

                TRUNCATE(SUM(ss.stock), 0) as total_stock,
                TRUNCATE(SUM(sb.booking_qty), 0) as total_booking_qty,
                (TRUNCATE(SUM(ss.stock),0) - TRUNCATE(SUM(sb.booking_qty),0)) as balance
            ")
            ->groupBy([
                'ss.id',
                'ss.order_id',
                'ss.shade_id',
                'ss.tex_id',
                'ss.thread_brand',
                's.shade_name',
                't.tex_name',
                't.length',
                'tb.name',
                'b.b_name',
                'sup.sup_name',
                'o.order_code',
                'u.hr_unit_short_name'
            ])
            ->orderBy('ss.shade_id', 'asc')
            ->orderBy('ss.thread_brand', 'asc')
            ->orderBy('ss.tex_id', 'asc')
            ->get();*/

        // ===============================
        // Attach Booking Info (with date filter)
        // ===============================
        foreach ($data as $row) {
            $row->booking_info = DB::table('mbm_store_inventory.stock_bookings as sb')
                ->join('mr_booking_details as bd', 'sb.subject_id', '=', 'bd.id')
                ->join('mr_booking as b', 'bd.booking_id', '=', 'b.id')
                ->join('users as u', 'sb.created_by', '=', 'u.id')
                ->join('mr_order_entry as o', 'sb.order_id', '=', 'o.order_id')
                ->where('sb.st_stock_id', $row->st_stock_id)

                // Apply date filter inside booking list
                ->when(!empty($from_date) && !empty($to_date), function ($q) use ($from_date, $to_date) {
                    $q->whereDate('sb.created_at', '>=', $from_date)
                    ->whereDate('sb.created_at', '<=', $to_date);
                })

                // Apply order_id filter to booking details
                ->when(!empty($order_id), function ($q) use ($order_id) {
                    return $q->where('sb.order_id', $order_id);
                })

                ->select([
                    'sb.id',
                    'sb.booking_qty',
                    'sb.created_at',
                    'b.mr_booking_id',
                    'o.order_code',
                    'u.name as created_by',
                ])
                ->orderBy('sb.id', 'asc')
                ->get();
        }

        return $data;
    }
}
