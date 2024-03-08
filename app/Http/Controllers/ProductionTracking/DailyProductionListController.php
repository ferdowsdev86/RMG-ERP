<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exports\DailyProduction\DailyProductionReportExcel;
use App\Exports\DailyProduction\DailyProductionTableExcel;
use App\Http\Controllers\Controller;
use App\Models\Merch\Operation;
use App\Models\Merch\Buyer;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Common\CommonService;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Models\Merch\PoSizeQty;

use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Excel, DB;

class DailyProductionListController extends Controller
{
    public $services;
    public $commonService;

    public function __construct(DailyProductionListService $dailyProductionListService, CommonService $commonService)
    {
        $this->services = $dailyProductionListService;
        $this->commonService = $commonService;
    }

    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        try {
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->get();
            $data['units'] = collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortByDesc('hr_unit_name')->values();
           // return view('production_tracking.daily-production-list.index', compact('data'));
            return view('production.daily-production-list.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function getDailyProductionData()
    {
        try {
            return $this->services->getListData();

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function getDailyProductionReport(Request $request)
    {
        try {
            $dailyProductionReportData = $this->services->getDailyProductionReportData();

            $buyer = Buyer::pluck('b_shortname','b_id');

            if ($request->filled('export_excel')) {
                return Excel::download(
                    new DailyProductionReportExcel($dailyProductionReportData,$buyer),
                    'daily-production-report.xlsx'
                );
            } elseif ($request->filled('table_excel_export')) {
                return Excel::download(
                    new DailyProductionTableExcel($dailyProductionReportData),
                    'daily-production-table-report.xlsx'
                );
            }
            $dailyProductionReportContentView = view('production.report.daily-production-report-content', compact('dailyProductionReportData','buyer'))->render();
            
            return view('production.report.daily-production-list-report-master', compact('dailyProductionReportContentView'));
        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function getDailyProductionExcelExport(Request $request)
    {
        try {
            $dailyProductionExcelData = $this->services->getDailyProductionExcelData();
            $filterHeader = collect(json_decode(request()->filterHeader))->groupBy('text');
           //return view('production_tracking.report.daily-production-report', compact('dailyProductionExcelData', 'filterHeader'));

            if ($request->type == 'excel') {
                return Excel::download(
                    new DailyProductionTableExcel($dailyProductionExcelData, $filterHeader),
                    'daily-production-table-report.xlsx'
                );
            } elseif ($request->type == 'pdf') {
                $pdf = PDF::loadView('production_tracking.report.daily-production-report', compact('dailyProductionExcelData', 'filterHeader'));
                return $pdf->download('daily-production-table-report' . rand(111, 9999) . '.pdf');
            }

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DailyProduction::find($id)->delete();
            return response()->json([
                'success' => true,
                'message' => 'Production item delete successful.'
            ]);
        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }
    }

    public function getDailyProductionSizeQty(Request $request)
    {
        try {
          $getSize = size_by_id();
          $poSizeQty = PoSizeQty::getPoSizeQtyPoIdWise($request->po_id);

          $poSizeQty = collect($poSizeQty)->map(function ($q) use ($getSize) {
              $q->size_name =
                  $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??
                  "";
              return $q;
          });

          $data['getSize'] = collect($getSize)->values();
          $data['poSizeKey'] = collect($poSizeQty)->keyBy("mr_product_size_id");
         
         
        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }
        return response()->json($data);
    }

    public function defectIndex()
    {
        $data = [
            'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
            'operation_types' => Operation::query()->whereIn('opr_name', ['Sewing'])->select('opr_id', 'opr_name')->get(),
            'current_date' => date('Y-m-d', strtotime('-1 day')),
            'category' => ['hourly', 'daily'],
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
        ];
        return view('production.defect.index', compact('data'));
    }
    public function defectReport(Request $request)
    {
        // dd($request->all());
        try {
            $unit = unit_by_id();
            $line = line_by_id();
            $floor = floor_by_id();
            $color = material_color_by_id();
            $buyer = buyer_by_id();
            $unitName = collect($unit)[$request->unit_id]['hr_unit_name']??'';
            
            if($request->floor_id==null){
                $floorName = 'ALL FlOORS';
            }
            else{
                $floorName = collect($floor)[$request->floor_id]['hr_floor_name'];
            }

            $defectList = DB::table('pt_defect')->select('id', 'name')->where('status', 1)->orderBy('sl', 'asc')->get()->keyBy('id');
            $defectPartList = DB::table('mbm_production.defect_parts')->select('id', 'name')->where('status', 1)->orderBy('sl', 'asc')->get()->keyBy('id');
            // dd($defectPartList);
            $dailyProd = DB::table('daily_productions as p')
                ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
                ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
                ->select('p.id', 'p.prod_unit_id', 'p.stl_id', 'p.order_id', 'p.clr_id', 'p.clr_qty', 'p.prod_qty', 'p.defect_qty', 'p.reject_qty', 'p.prod_date','oe.mr_buyer_b_id','s.stl_no','oe.order_code', 'pt.hr_line_id')
                ->where('p.defect_qty', '>', 0)
                ->when($request->unit_id, function($q) use ($request){
                    $q->where('p.prod_unit_id',$request->unit_id);
                })
                ->when($request->production_date, function($q) use ($request){
                    $q->where('p.prod_date',$request->production_date);
                })
                ->when(isset($request->floor_id) && $request->floor_id!=null, function($q) use ($request){
                    $q->where('pt.hr_floor_id',$request->floor_id);
                })
                ->when(isset($request->po_ids) && count($request->po_ids) > 0, function($q) use ($request){
                    $q->whereIn('p.po_id',$request->po_ids);
                })
                ->when(isset($request->stl_ids) && count($request->stl_ids) > 0, function($q) use ($request){
                    $q->whereIn('p.stl_id',$request->stl_ids);
                })
                ->where('p.mr_operation_type_id',2)
                ->where('p.status','Out')
                ->get()
                ->toArray();
            // dd($dailyProd);
            $dailyProdIds = array_unique(array_column($dailyProd, 'id'));
            $orderWiseReport = collect($dailyProd)->groupBy('order_id', true);
            $defectProd = DB::table('pt_prod_defect as p')
                ->select('p.id', 'p.production_date', 'p.defect_point', 'po.order_id', 'p.type', 'p.created_at', DB::raw('HOUR(p.created_at)-7 as hour'))
                ->leftJoin('daily_productions as po','p.daily_production_id', 'po.id')
                ->whereIn('daily_production_id', $dailyProdIds)
                ->where('p.production_date',$request->production_date)
                ->get()
                ->groupBy('order_id', true);
            // dd($defectProd);
            $passProd = DB::table('hourly_production_outputs as p')
                ->select('p.id', 'p.production_date', 'p.nth_hour', 'p.prod_qty', 'po.order_id', 'p.created_at')
                ->leftJoin('daily_productions as po','p.daily_production_id', 'po.id')
                ->whereIn('daily_production_id', $dailyProdIds)
                ->where('p.production_date',$request->production_date)
                ->get()
                ->groupBy('order_id', true);
            $orderWiseReport = collect($orderWiseReport)->map(function($prod)use($passProd, $defectProd, $unit, $line, $color, $buyer){
                $p = (object)[];
                $p = clone $prod->first();
                $defect = [];
                $defectWiseParts = [];
                $reject = [];
                if(isset($defectProd[$p->order_id])){
                    $defect = collect($defectProd[$p->order_id])->where('type', 1);
                    $reject = collect($defectProd[$p->order_id])->where('type', 2);
                }
                // defect category part
                foreach ($defect as $key => $defValue) {
                    $defectData = json_decode($defValue->defect_point);
                    foreach ($defectData as $key => $valueDefect) {
                        $valueEx = explode('-', $valueDefect);
                        // $value = $valueEx[0];
                        $part = $valueEx[1]??'';
                        // $hourDefe[]['category'] = $value;
                        if($part != ''){
                            // $hourDefe[]['category']['parts'] = $value;
                            $defectWiseParts[$valueEx[0]][] = $part;
                        }
                    }
                }
                $p->defect_parts = collect($defectWiseParts)->map(function($dps){
                    $pfs = (object)[];
                    $pfs->parts = collect($dps)->unique()->toArray();
                    // dd($pfs->parts);
                    if(count($pfs->parts) > 0){
                        sort($pfs->parts);
                    }
                    $pfs->count = count($pfs->parts)??0;
                    return $pfs;
                });
                // dd($p->defect_parts);
                $pass = $passProd[$p->order_id]??[];
                $p->unit_name = $unit[$p->prod_unit_id]['hr_unit_name']??'';
                $p->line_name = $line[$p->hr_line_id]['hr_line_name']??'';
                $p->buyer_name = $buyer[$p->mr_buyer_b_id]->b_shortname??'';
                $p->clr_qty = $prod->sum('clr_qty')??0;
                $p->prod_qty = $prod->sum('prod_qty')??0;
                $p->defect_qty = $prod->sum('defect_qty')??0;
                $p->reject_qty = $prod->sum('reject_qty')??0;
                $passMaxHour = (int)collect($pass)->max('nth_hour')??0;
                $p->pass_hour = collect($pass)->groupBy('nth_hour', true)->map(function($h){
                    return $h->sum('prod_qty')??0;
                });
                $p->reject_hour = collect($reject)->groupBy('hour', true)->map(function($h){
                    return $h->count()??0;
                });
                $p->defect_hour = collect($defect)->groupBy('hour', true)->map(function($h){
                    $hour = (object)[];
                    // $hour->count = $h->count();
                    $hourDefe = [];
                    $hourDefePart = [];
                    foreach ($h as $key => $d) {
                        $defectData = json_decode($d->defect_point);
                        foreach ($defectData as $key => $valueDefect) {
                            $valueEx = explode('-', $valueDefect);
                            $value = $valueEx[0];
                            $part = $valueEx[1]??'';
                            $hourDefe[]['category'] = $value;
                            if($part != ''){
                                // $hourDefe[]['category']['parts'] = $value;
                                $hourDefePart[$value][]['parts'] = $part;
                            }
                        }
                        /*dd($hourDefe);
                        if(count($hourDefe) == 0){
                            $hourDefe = json_decode($d->defect_point);
                        }else{
                            $hourDefe = array_merge($hourDefe, json_decode($d->defect_point));
                        }*/
                    }
                    $hour->count = count($hourDefe);
                    // dd($hourDefePart, $hourDefe);
                    $hour->category = collect($hourDefe)->groupBy('category', true)->map(function($hdp, $key)use($hourDefePart){
                        // return $hdp->count()??0;
                        $parts = $hourDefePart[$key]??'';
                        $hdv = (object)[];
                        $hdv->name = $key;
                        if($parts != ''){
                            // dd($parts);
                            $hdv->parts = collect($parts)->groupBy('parts', true)->map(function($par){
                                return $par->count()??0;
                            });
                        }else{
                            $hdv->parts = [];
                        }
                        $hdv->count = $hdp->count()??0;
                        return $hdv;
                    });
                    // dd($hour->category);
                    return $hour;
                });
                // dd($p->defect_hour);
                $defectMaxHour = array_keys($p->defect_hour->toArray());
                $defectMaxHour = max($defectMaxHour);
                $p->max_hour = $passMaxHour > $defectMaxHour?$passMaxHour:$defectMaxHour;
                // dd($passMaxHour, $defectMaxHour);
                return $p;
            });
            $headerData =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName];
            $maxHour = collect($orderWiseReport)->max('max_hour');
            $getHour = range(1, $maxHour);
            // dd($orderWiseReport);
            $dailyProductionReportContentView = view('production.report.defect-production-report', compact('orderWiseReport','headerData', 'defectList', 'getHour', 'defectPartList'))->render();

            $data['value'] = $dailyProductionReportContentView;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function dailyQuality()
    {
        $data = [
            'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
            'operation_types' => Operation::query()->whereIn('opr_name', ['Sewing'])->select('opr_id', 'opr_name')->get(),
            'current_date' => date('Y-m-d', strtotime('-1 day')),
            'category' => ['hourly', 'daily'],
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
        ];
        return view('production.defect.daily-quality', compact('data'));
    }
    public function dailyQualityReport(Request $request)
    {
        // dd($request->all());
        try {
            $unit = unit_by_id();
            $line = line_by_id();
            $floor = floor_by_id();
            $color = material_color_by_id();
            $buyer = buyer_by_id();
            $unitName = collect($unit)[$request->unit_id]['hr_unit_name']??'';
            
            if($request->floor_id==null){
                $floorName = 'ALL FlOORS';
            }
            else{
                $floorName = collect($floor)[$request->floor_id]['hr_floor_name'];
            }

            $defectData = DB::table('pt_prod_defect as p')
                ->select('p.production_date', 'line.hr_line_name', 's.stl_no', 's.stl_description', 'b.b_name')
                ->leftJoin('daily_productions as po','p.daily_production_id', 'po.id')
                ->leftJoin('pt_sewing_daily_line_targets as psd','po.pt_daily_line_target_id', 'psd.id')
                ->leftJoin('hr_line as line','psd.hr_line_id', 'line.hr_line_id')
                ->leftJoin('mr_order_entry as o','po.order_id', 'o.order_id')
                ->leftJoin('mr_style AS s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_buyer AS b', 'o.mr_buyer_b_id', 'b.b_id')
                ->where('p.production_date',$request->production_date)
                ->get();
            $data['value'] = $defectData;
            $data['unit'] = $unitName;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function cutPlanReport(Request $request)
    {
        // dd($request->all());
        try {
            $unit = unit_by_id();
            $line = line_by_id();
            $floor = floor_by_id();
            $color = material_color_by_id();
            $buyer = buyer_by_id();
            $unitName = collect($unit)[$request->unit_id]['hr_unit_name']??'';
            
            if($request->floor_id==null){
                $floorName = 'ALL FlOORS';
            }
            else{
                $floorName = collect($floor)[$request->floor_id]['hr_floor_name'];
            }

            $defectData = DB::table('pt_prod_defect as p')
                ->select('p.production_date', 'line.hr_line_name', 's.stl_no', 's.stl_description', 'b.b_name')
                ->leftJoin('daily_productions as po','p.daily_production_id', 'po.id')
                ->leftJoin('pt_sewing_daily_line_targets as psd','po.pt_daily_line_target_id', 'psd.id')
                ->leftJoin('hr_line as line','psd.hr_line_id', 'line.hr_line_id')
                ->leftJoin('mr_order_entry as o','po.order_id', 'o.order_id')
                ->leftJoin('mr_style AS s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_buyer AS b', 'o.mr_buyer_b_id', 'b.b_id')
                ->where('p.production_date',$request->production_date)
                ->get();
            $data['value'] = $defectData;
            $data['unit'] = $unitName;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
