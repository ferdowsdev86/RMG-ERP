<?php

namespace App\Http\Controllers\Merch\Sample;

use App\Exports\Merch\SampleExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DateTime;
use App\Models\Merch\MrTeam;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\SampleRequisition;
use App\Models\Merch\SampleType;
use App\Models\Merch\Style;
use App\Models\Merch\WashCategory;
use App\Notifications\Merch\SampleNotification;
use App\User;
use Rap2hpoutre\FastExcel\FastExcel;
use DB, Str;
use DataTables;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Packages\QueryExtra\QueryExtra;
use App\Models\Hr\Unit;
use App\Models\Merch\Buyer;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class sampleRequisitionController extends Controller
{   
    public function index(){
        return redirect(url('merch/sample/dash-view'));
    }

    public function dashView(){
        return view('merch.sample.sample_dash_view');
    }

    public function productionView(){
        return view('merch.sample.sample_production_view');
    }

    public function newDashboardData(Request $request)
    {
        $month = $request->month ?? Carbon::now()->month;
        $year  = $request->year  ?? Carbon::now()->year;

        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $end   = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        // 1. Total orders vs submission
        $totalOrders = DB::table('mr_sample_requisition')
            ->whereNull('deleted_at')
            ->whereYear('requisition_date', $year)
            ->whereMonth('requisition_date', $month)
            ->count();

    

        $submitted = DB::table('mr_sample_requisition as msr')
            ->join('mr_sample_requisition_stage as msrs', function ($j) use ($start, $end) {
                $j->on('msrs.requisition_id', '=', 'msr.req_id')
                  ->where('msrs.stage', 'Buyer Submission')
                  ->whereBetween('msrs.action_date', [$start, $end]);
            })
            ->whereNull('msr.deleted_at')
            ->distinct('msr.req_id')
            ->count('msr.req_id');

        // 2. PCD Failed – orders in the month where pcd < today and not closed/submitted
        $pcdFailed = DB::table('mr_sample_requisition as msr')
            ->select('msr.req_no', 'mb.b_shortname as buyer', 'ms.stl_no as style',
                     'mbr.br_name as brand', 'msr.quantity', 'msr.pcd')
            ->leftJoin('mr_buyer as mb',  'mb.b_id',        '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id',      '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id',      '=', 'ms.mr_brand_br_id')
            ->whereNull('msr.deleted_at')
            ->whereYear('msr.requisition_date', $year)
            ->whereMonth('msr.requisition_date', $month)
            ->whereNotNull('msr.pcd')
            ->where('msr.pcd', '<', Carbon::today()->toDateString())
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('mr_sample_requisition_stage')
                  ->whereColumn('requisition_id', 'msr.req_id')
                  ->whereIn('stage', ['Buyer Submission', 'Sample Close', 'Sample Cancel']);
            })
            ->orderBy('msr.pcd')
            ->get();

        // 3. Submissions this month
        $submissions = DB::table('mr_sample_requisition as msr')
            ->select('msr.req_no', 'mb.b_shortname as buyer', 'ms.stl_no as style',
                     'mbr.br_name as brand', DB::raw('SUM(msrs.qty) as qty'), 'msrs.action_date')
            ->join('mr_sample_requisition_stage as msrs', 'msrs.requisition_id', '=', 'msr.req_id')
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->where('msrs.stage', 'Buyer Submission')
            ->whereBetween('msrs.action_date', [$start, $end])
            ->whereNull('msr.deleted_at')
            ->groupBy('msr.req_id', 'msr.req_no', 'mb.b_shortname', 'ms.stl_no', 'mbr.br_name', 'msrs.action_date')
            ->orderBy('msrs.action_date', 'desc')
            ->get();

        // 4. Rejections this month
        $rejections = DB::table('mr_sample_requisition as msr')
            ->select('msr.req_no', 'mb.b_shortname as buyer', 'ms.stl_no as style',
                     'mbr.br_name as brand', 'msrs.stage',
                     DB::raw('SUM(msrs.reject_qty) as reject_qty'))
            ->join('mr_sample_requisition_stage as msrs', 'msrs.requisition_id', '=', 'msr.req_id')
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->where('msrs.reject_qty', '>', 0)
            ->whereBetween('msrs.action_date', [$start, $end])
            ->whereNull('msr.deleted_at')
            ->groupBy('msr.req_id', 'msr.req_no', 'mb.b_shortname', 'ms.stl_no', 'mbr.br_name', 'msrs.stage')
            ->orderByDesc(DB::raw('SUM(msrs.reject_qty)'))
            ->get();

        // 5. Wash send/receive/balance
        $washDetails = DB::table('mr_sample_requisition_stage as ws')
            ->select(
                'msr.req_no', 'mb.b_shortname as buyer', 'ms.stl_no as style', 'mbr.br_name as brand',
                DB::raw('SUM(ws.qty) as send_qty'),
                'ws.action_date as send_date',
                DB::raw("COALESCE((SELECT SUM(wr.qty) FROM mr_sample_requisition_stage wr
                    WHERE wr.requisition_id = msr.req_id AND wr.stage = 'Wash Receive'), 0) as receive_qty")
            )
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 'ws.requisition_id')
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->where('ws.stage', 'Wash Send')
            ->whereBetween('ws.action_date', [$start, $end])
            ->whereNull('msr.deleted_at')
            ->groupBy('msr.req_id', 'msr.req_no', 'mb.b_shortname', 'ms.stl_no', 'mbr.br_name', 'ws.action_date')
            ->orderBy('ws.action_date', 'desc')
            ->get();

        // Wash not received after 3 days
        $washPending = DB::table('mr_sample_requisition_stage as ws')
            ->select(
                'msr.req_no', 'mb.b_shortname as buyer', 'ms.stl_no as style', 'mbr.br_name as brand',
                DB::raw('SUM(ws.qty) as send_qty'), 'ws.action_date as send_date',
                DB::raw('DATEDIFF(CURDATE(), ws.action_date) as days_pending')
            )
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 'ws.requisition_id')
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->where('ws.stage', 'Wash Send')
            ->where('ws.action_date', '<=', Carbon::today()->subDays(3)->toDateString())
            ->whereNull('msr.deleted_at')
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('mr_sample_requisition_stage as wr')
                  ->whereColumn('wr.requisition_id', 'msr.req_id')
                  ->where('wr.stage', 'Wash Receive');
            })
            ->groupBy('msr.req_id', 'msr.req_no', 'mb.b_shortname', 'ms.stl_no', 'mbr.br_name', 'ws.action_date')
            ->orderBy('ws.action_date')
            ->get();

        return response()->json([
            'summary' => [
                'total_orders' => $totalOrders,
                'submitted'    => $submitted,
                'balance'      => $totalOrders - $submitted,
            ],
            'pcd_failed'   => $pcdFailed,
            'submissions'  => $submissions,
            'rejections'   => $rejections,
            'wash' => [
                'details'     => $washDetails,
                'pending'     => $washPending,
                'total_send'  => $washDetails->sum('send_qty'),
                'total_recv'  => $washDetails->sum('receive_qty'),
                'balance'     => $washDetails->sum('send_qty') - $washDetails->sum('receive_qty'),
            ],
        ]);
    }

    public function report_sample_req(Request $request){
        $request->validate([
            'query' => 'required|string|min:3',
        ]);
        $query = $request->input('query');
        $sampleReq = SampleRequisition::select('req_id','req_no')->where('req_no', 'like', '%' . $query . '%')->take(20)->get();
        return response()->json($sampleReq);
    }

    public function dailyTarget()
    {
        $data['unit'] = Unit::all();
        return view('merch.sample.sample_daily_target',compact('data'));
    }

    public function dailyTargetData(Request $request)
    {
        $query = DB::table('mr_sample_daily_targets as msdt')
        ->select(
            'msdt.*', 'hu.hr_unit_short_name as unit')
        ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', 'msdt.unit_id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where('msdt.target_date', 'like', "%{$request->search}%")
                ->orWhere('hu.hr_unit_short_name', 'LIKE', "%{$request->search}%");
        })
        ->when($request->filled('target_date'), function ($q) use ($request) {
            $q->where('msdt.target_date', 'LIKE', "%{$request->target_date}%");
        })
        ->when($request->filled('unit'), function ($q) use ($request) {
            $q->where('hu.hr_unit_short_name', 'LIKE', "%{$request->unit}%");
        });
        // ->when($request->filled('filter'), function ($q) use ($request) {
        //     $filter = json_decode($request->filter, true);
        //     if ($filter) {
        //         foreach ($filter as $name => $value) {
        //             $value = trim($value);
        //             if (!empty($value)) {
        //                 switch ($name) {
        //                     case 'unit':
        //                         $q->where('hu.hr_unit_short_name', 'LIKE', $value);
        //                         break;
        //                     case 'target_date':
        //                         $q->where('msdt.target_date', 'like', "%{$value}%");
        //                         break;
        //                     default:
        //                         $q->where($name, 'like', "%{$value}%");
        //                         break;
        //                 }
        //             }
        //         }
        //     }
        // });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function dailyTargetCreate(Request $request)
    {
        $data['status'] = 'error';

        // Validation
        $request->validate([
            'unit_id'   => 'required|integer',
            'target_date'  => 'required|date',
            'target'       => 'required|numeric|min:0',
            'manpower'     => 'required|numeric|min:0',
            'working_hr'   => 'required|numeric|min:0',
        ]);

        // Check duplicate for same unit + date
        $exists = DB::table('mr_sample_daily_targets')
            ->where('unit_id', $request->unit_id)
            ->where('target_date', $request->target_date)
            ->exists();

        if ($exists && !$request->id) {
            $data['message'] = "This unit already has a target for this date";
            return response()->json($data);
        }

        // Insert or update
        $result = DB::table('mr_sample_daily_targets')->updateOrInsert(
            ['id' => $request->id],
            [
                'unit_id' => $request->unit_id,
                'target_date' => $request->target_date,
                'target' => $request->target,
                'manpower' => $request->manpower,
                'working_hr' => $request->working_hr,
                'created_by' => auth()->user()->id,
                'updated_by' => auth()->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        if ($result) {
            $data['status'] = 'success';
            $data['message'] = $request->id ? "Data updated successfully" : "Data saved successfully";
        } else {
            $data['message'] = "Failed to save data";
        }

        return response()->json($data);
    }

    public function dailyTargetDelete($id)
    {
        $data['status']='error';
        $result = DB::table('mr_sample_daily_targets')->where('id', $id)->delete();
        if($result)
        {
            $data['status']='success';
            $data['message'] = "Data has been deleted";
        }else{
            $data['message'] = "Failed to delete data";
        }

        return response()->json($data);
    }

    public function monthWiseData(Request $request){
        $monthYear = $request->month_year;

        if (!$monthYear) {
            return response()->json(['message' => 'month_year required'], 422);
        }

        // Convert start & end dates
        $startDate = $monthYear . '-01';
        $endDate   = date("Y-m-t", strtotime($startDate));  // last day of month
        $deliveryReq = DB::table('mr_sample_requisition_stage')
            ->where('stage', 'Sewing Completed')
            ->whereBetween('action_date', [$startDate, $endDate])
            ->pluck('requisition_id')
            ->unique()
            ->values();

        // dd($deliveryReq);
        $sewingSub = DB::table('mr_sample_requisition_stage')
            ->select(
                'requisition_id',
                DB::raw('SUM(qty) AS sewing_qty'),
                DB::raw('MAX(action_date) AS action_date')
            )
            ->where('stage', 'Sewing Completed')
            ->whereBetween('action_date', [$startDate, $endDate])
            ->groupBy('requisition_id', 'action_date');

        $dataQuery = DB::table('mr_sample_requisition as msr')
            ->select(
                // 'msr.req_id',
                // 'msr.quantity',
                // 'msr.required_date',
                'msr.*',
                'hu.hr_unit_short_name',
                'hu.hr_unit_name',
                'mb.b_shortname',
                'mb.b_name',
                'mst.sample_name',
                // DB::raw("(SELECT SUM(srs.qty) FROM mr_sample_requisition_stage as srs WHERE msr.req_id = srs.requisition_id AND srs.stage = 'Sewing Completed') as sewing_qty"),
                'srs.sewing_qty',
                'srs.action_date',
            )
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'msr.hr_unit_id')
            ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'msr.buyer')
            ->leftJoin('mr_sample_type as mst', 'mst.sample_id', '=', 'msr.sample_type_id')
            ->leftJoinSub($sewingSub, 'srs', function ($join) {
                $join->on('srs.requisition_id', '=', 'msr.req_id');
            });
        $dataQuery->where(function($q) use ($startDate, $endDate, $deliveryReq) {
            $q->whereBetween('msr.required_date', [$startDate, $endDate])
                ->orWhereBetween('srs.action_date', [$startDate, $endDate]);

            // OR: requisitions that delivered within the month
            if ($deliveryReq->count() > 0) {
                $q->orWhereIn('msr.req_id', $deliveryReq);
            }
        });
            
            // ---- REQUIRED SORTING ----
        $data = $dataQuery->groupBy('msr.req_id', 'msr.required_date', 'srs.action_date')->orderBy('msr.hr_unit_id', 'asc')
            ->orderBy('msr.buyer', 'asc')
            ->orderBy('msr.required_date', 'asc')
            ->get();

        // dd(collect($data)->where('hr_unit_id', 10)->where('required_date', '2025-12-03'));
        return response()->json([
            'month' => $monthYear,
            'data'  => $data
        ]);
    }

    public function dayWiseDetails(Request $request)
    {
        $unitId = $request->unit_id;
        $buyer  = $request->buyer;
        $date   = $request->date;

        if(!$unitId || !$date){
            return response()->json(['message'=>'Missing params'],422);
        }

        // ------- same color mapping -------
        $colors = collect(material_color_by_id())
            ->mapWithKeys(function ($item) {
                $label = trim(($item->clr_name ?? '') . '-' . ($item->clr_addt_name ?? ''), ' -');
                return [$item->clr_id => $label];
            });
        $sewingSub = DB::table('mr_sample_requisition_stage')
            ->select(
                'requisition_id',
                'exclude_status',
                DB::raw('SUM(qty) as sewing_qty'),
                DB::raw("MAX(action_date) as action_date")
            )
            ->where('stage', 'Sewing Completed')
            ->whereDate('action_date', '=', $date)
            ->groupBy('requisition_id');

        $data = DB::table('mr_sample_requisition as msr')
            ->select(
                'msr.*',
                'hu.hr_unit_short_name',
                'mb.b_shortname',
                'mst.sample_name',
                'ms.stl_no',
                'srs.exclude_status',
                'srs.sewing_qty',
                'srs.action_date'
            )
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'msr.hr_unit_id')
            ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'msr.buyer')
            ->leftJoin('mr_sample_type as mst', 'mst.sample_id', '=', 'msr.sample_type_id')
            ->leftJoin('mr_style as ms', 'ms.stl_id', '=', 'msr.style')
            ->leftJoinSub($sewingSub, 'srs', function ($join) {
                $join->on('srs.requisition_id', '=', 'msr.req_id');
            })
            // ->whereDate('msr.required_date', '=', $date)
            ->where(function($q) use ($date) {
                $q->whereDate('msr.required_date', '=', $date)
                  ->orWhereDate('srs.action_date', '=', $date);
            })
            ->where('msr.hr_unit_id', $unitId)
            ->when($buyer, function($q) use ($buyer){
                return $q->where('msr.buyer', $buyer);
            }) 
            ->orderBy('msr.required_date','ASC')
            ->orderBy('srs.action_date','ASC')
            ->get();

        // ---- transform color & size ---
        $data->transform(function ($q) use ($colors) {

            /** COLOR --- same code */
            if (!empty($q->color)) {
                $decoded = json_decode($q->color, true);
                $values = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : [$q->color];

                $q->color = collect($values)
                    ->map(fn($v) => $colors[$v] ?? null)
                    ->filter()
                    ->implode(', ');
            }

            /** SIZE --- NEW CODE */
            if (!empty($q->size)) {
                $decodedSize = json_decode($q->size, true);

                if(json_last_error() === JSON_ERROR_NONE && is_array($decodedSize)){
                    $q->size = collect($decodedSize)
                        ->map(function($item){
                            $name = $item['name'] ?? '';
                            $qty  = $item['size_qty'] ?? '';
                            return trim("$name - $qty", "-");
                        })
                        ->filter()
                        ->implode(', ');
                }
            }

            return $q;
        });
        // dd($data);
        return response()->json([
            'date'=>$date,
            'unit'=>$unitId,
            'buyer'=>$buyer,
            'data'=>$data
        ]);
    }

    public function weekWiseDetails(Request $request)
    {
        $unitId = $request->unit_id;
        $buyer  = $request->buyer;
        $weekData  = $request->week_data; // Should contain {week: 1, year: 2024, month: 03}
        $monthYear = $request->month_year; // Format: Y-m

        // dd($weekData, $unitId, $buyer, $monthYear);

        if (!$unitId || !$weekData || !$monthYear) {
            return response()->json(['message' => 'Missing params'], 422);
        }

        $weekInfo = json_decode($weekData, true);
        $weekNumber = $weekInfo['week'] ?? null;
        $year = $weekInfo['year'] ?? null;
        $month = $weekInfo['month'] ?? null;

        // dd($weekInfo,$weekNumber, $year, $month);

        if (!$weekNumber || !$year || !$month) {
            return response()->json(['message' => 'Invalid week data'], 422);
        }

        // Calculate date range for the week
        $firstDay = new DateTime("$year-$month-01");
        $firstDay->modify('first day of this month');
        
        // Find the first day of the given week
        $weekStartDay = (($weekNumber - 1) * 7) + 1;
        $startDate = new DateTime("$year-$month-" . str_pad($weekStartDay, 2, '0', STR_PAD_LEFT));
        
        // End day might exceed month days
        $weekEndDay = min($weekStartDay + 6, $firstDay->format('t'));
        $endDate = new DateTime("$year-$month-" . str_pad($weekEndDay, 2, '0', STR_PAD_LEFT));
        
        $startDateStr = $startDate->format('Y-m-d');
        $endDateStr = $endDate->format('Y-m-d');

        // ------- color mapping -------
        $colors = collect(material_color_by_id())
            ->mapWithKeys(function ($item) {
                $label = trim(($item->clr_name ?? '') . '-' . ($item->clr_addt_name ?? ''), ' -');
                return [$item->clr_id => $label];
            });
        $sewingSub = DB::table('mr_sample_requisition_stage')
            ->select(
                'requisition_id',
                DB::raw('SUM(qty) AS sewing_qty'),
                DB::raw('MAX(action_date) AS action_date')
            )
            ->where('stage', 'Sewing Completed')
            ->whereBetween('action_date', [$startDateStr, $endDateStr])
            ->groupBy('requisition_id');

        $data = DB::table('mr_sample_requisition as msr')
            ->select(
                'msr.*',
                'hu.hr_unit_short_name',
                'mb.b_shortname',
                'mst.sample_name',
                'ms.stl_no',
                // DB::raw("(SELECT SUM(srs.qty) FROM mr_sample_requisition_stage as srs WHERE msr.req_id = srs.requisition_id AND srs.stage = 'Sewing Completed') as sewing_qty")
                'srs.sewing_qty',
                'srs.action_date'
            )
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'msr.hr_unit_id')
            ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'msr.buyer')
            ->leftJoin('mr_sample_type as mst', 'mst.sample_id', '=', 'msr.sample_type_id')
            ->leftJoin('mr_style as ms', 'ms.stl_id', '=', 'msr.style')
            ->leftJoinSub($sewingSub, 'srs', function ($join) {
                $join->on('srs.requisition_id', '=', 'msr.req_id');
            })
            // ->whereBetween('msr.required_date', [$startDateStr, $endDateStr])
            ->where(function($q) use ($startDateStr, $endDateStr) {
                $q->whereBetween('msr.required_date', [$startDateStr, $endDateStr])
                  ->orWhereBetween('srs.action_date', [$startDateStr, $endDateStr]);
            })
            ->where('msr.hr_unit_id', $unitId)
            ->when($buyer, function($q) use ($buyer){
                return $q->where('msr.buyer', $buyer);
            }) 
            ->orderBy('msr.required_date', 'ASC')
            ->get();
        
        // dd($data);

        // ---- transform color & size ---
        $data->transform(function ($q) use ($colors) {
            /** COLOR */
            if (!empty($q->color)) {
                $decoded = json_decode($q->color, true);
                $values = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : [$q->color];

                $q->color = collect($values)
                    ->map(fn($v) => $colors[$v] ?? null)
                    ->filter()
                    ->implode(', ');
            }

            /** SIZE */
            if (!empty($q->size)) {
                $decodedSize = json_decode($q->size, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedSize)) {
                    $q->size = collect($decodedSize)
                        ->map(function ($item) {
                            $name = $item['name'] ?? '';
                            $qty  = $item['size_qty'] ?? '';
                            return trim("$name - $qty", "-");
                        })
                        ->filter()
                        ->implode(', ');
                }
            }

            return $q;
        });

        return response()->json([
            'week' => $weekNumber,
            'date_range' => "$startDateStr to $endDateStr",
            'unit' => $unitId,
            'buyer' => $buyer,
            'data' => $data
        ]);
    }

    public function monthWiseDetails(Request $request)
    {
        $unitId = $request->unit_id;       // single unit
        $buyer  = $request->buyer;
        $monthYear = $request->month;      // example: "2025-12"

        if (!$unitId || !$monthYear) {
            return response()->json(['message' => 'unit_id and month required'], 422);
        }

        // Convert month → start & end dates
        $startDate = $monthYear . '-01';
        $endDate   = date("Y-m-t", strtotime($startDate));

        // ------- color mapping -------
        $colors = collect(material_color_by_id())
            ->mapWithKeys(function ($item) {
                $label = trim(($item->clr_name ?? '') . '-' . ($item->clr_addt_name ?? ''), ' -');
                return [$item->clr_id => $label];
            });

        // ------- fetch records -------
        $records = DB::table('mr_sample_requisition as msr')
            ->select(
                'msr.*',
                'hu.hr_unit_short_name',
                'mb.b_shortname',
                'mst.sample_name',
                'ms.stl_no',
                DB::raw("(SELECT SUM(srs.qty) FROM mr_sample_requisition_stage as srs WHERE msr.req_id = srs.requisition_id AND srs.stage = 'Sewing Completed') as sewing_qty")
            )
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'msr.hr_unit_id')
            ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'msr.buyer')
            ->leftJoin('mr_sample_type as mst', 'mst.sample_id', '=', 'msr.sample_type_id')
            ->leftJoin('mr_style as ms', 'ms.stl_id', '=', 'msr.style')
            ->whereBetween('msr.required_date', [$startDate, $endDate])
            ->where('msr.hr_unit_id', $unitId)
            ->when($buyer, function($q) use ($buyer){
            return $q->where('msr.buyer', $buyer);
            }) 
            ->orderBy('msr.hr_unit_id', 'asc')
            ->orderBy('msr.buyer', 'asc')
            ->orderBy('msr.required_date', 'asc')
            ->get();

        // ------- transform color & size -------
        $records->transform(function ($q) use ($colors) {

            // COLOR
            if (!empty($q->color)) {
                $decoded = json_decode($q->color, true);
                $values = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : [$q->color];

                $q->color = collect($values)
                    ->map(fn($v) => $colors[$v] ?? null)
                    ->filter()
                    ->implode(', ');
            }

            // SIZE
            if (!empty($q->size)) {
                $decodedSize = json_decode($q->size, true);

                if(json_last_error() === JSON_ERROR_NONE && is_array($decodedSize)){
                    $q->size = collect($decodedSize)
                        ->map(function($item){
                            $name = $item['name'] ?? '';
                            $qty  = $item['size_qty'] ?? '';
                            return trim("$name - $qty", "-");
                        })
                        ->filter()
                        ->implode(', ');
                }
            }

            return $q;
        });

        return response()->json([
            'unit_id' => $unitId,
            'month' => $monthYear,
            'data' => $records
        ]);
    }

    public function dailySampleProduction(Request $request)
    {
        $unitId = $request->unit_id;
        $monthYear = $request->month;

        if (!$unitId || !$monthYear) {
            return response()->json(['message' => 'unit_id and month required'], 422);
        }

        $startDate = $monthYear . '-01';
        $endDate   = date("Y-m-t", strtotime($startDate));

        // --- Fetch sample requisition records for QUANTITY data ---
        $msrQtyRecords = DB::table('mr_sample_requisition as msr')
            ->select('msr.req_id', 'msr.required_date', 'msr.quantity')
            ->whereBetween('msr.required_date', [$startDate, $endDate])
            ->where('msr.hr_unit_id', $unitId)
            ->whereNull('msr.deleted_at')
            ->whereNotNull('msr.required_date')
            ->where('msr.quantity', '>', 0)
            ->orderBy('msr.required_date', 'asc')
            ->get();

        // ---- Fetch sample requisition records for SMV data ----
        /*$msrRecords = DB::table('mr_sample_requisition as msr')
            ->select(
                'msr.req_id',
                'msr.required_date',
                'ms.stl_smv',
                'msr.quantity'
            )
            ->leftJoin('mr_style as ms', 'ms.stl_id', '=', 'msr.style')
            ->whereBetween('msr.required_date', [$startDate, $endDate])
            ->where('msr.hr_unit_id', $unitId)
            ->whereNotNull('ms.stl_smv')
            ->where('ms.stl_smv', '>', 0)
            ->orderBy('msr.required_date', 'asc')
            ->get();*/
        $msrRecords = [];
        
        // dd($msrRecords);

        // ---- Fetch sample requisition stage records for achievement/qty data ----
        $msrsRecords = DB::table('mr_sample_requisition_stage as msrs')
            ->select(
                'msrs.requisition_id',
                'msrs.action_date',
                'msrs.qty',
                'msrs.exclude_status',
                'msr.stl_smv',
                DB::raw("msr.stl_smv*msrs.qty as produce_minute")
            )
            ->leftJoin('mr_sample_requisition as msr', 'msr.req_id', '=', 'msrs.requisition_id')
            ->whereBetween('msrs.action_date', [$startDate, $endDate])
            ->where('msr.hr_unit_id', $unitId)
            ->where('msrs.stage', "Sewing Completed")
            ->where('msrs.qty', '>', 0)
            ->orderBy('msrs.action_date', 'asc')
            ->get();
        
        // dd($msrsRecords);

        $targetRecords = DB::table('mr_sample_daily_targets as msdt')
            ->select(
                'msdt.*',               
            )
            ->whereBetween('msdt.target_date', [$startDate, $endDate])
            ->where('msdt.unit_id', $unitId)
            ->orderBy('msdt.target_date', 'asc')
            ->get();
        
        // dd($targetRecords);

        // ---- Generate all dates of the month ----
        $allDates = [];
        $current = new DateTime($startDate);
        $end = new DateTime($endDate);

        while ($current <= $end) {
            $allDates[] = $current->format('Y-m-d');
            $current->modify('+1 day');
        }

        // ---- Group SMV records by required_date ----
        /*$smvByDate = $msrRecords->groupBy(function ($item) {
            return date('Y-m-d', strtotime($item->required_date));
        });*/
        $smvByDate = [];

        // ---- Group achievement records by action_date ----
        $achievementByDate = $msrsRecords->groupBy(function ($item) {
            return date('Y-m-d', strtotime($item->action_date));
        });
        // dd($achievementByDate);

        $targetByDate = $targetRecords->groupBy(function ($item) {
            return date('Y-m-d', strtotime($item->target_date));
        });

        $requiredQtyByDate = $msrQtyRecords->groupBy(function ($item) {
            return date('Y-m-d', strtotime($item->required_date));
        });

        // dd($achievementByDate, $allDates);

        // ---- Build final dataset ----
        $grouped = collect($allDates)->map(function ($date) use ($achievementByDate, $targetByDate, $requiredQtyByDate) {
            $achievementItems = $achievementByDate->get($date, collect());
            $targetItems      = $targetByDate->get($date, collect());
            $reqQtyItems      = $requiredQtyByDate->get($date, collect());

            // Split achievement: non-excluded = real production, total = includes lag panel
            $nonExcluded       = $achievementItems->filter(fn($i) => (int)$i->exclude_status === 0);
            $achievement       = round($nonExcluded->sum('qty'), 2);
            $total_achievement = round($achievementItems->sum('qty'), 2);

            // AVG SMV: weighted avg using ONLY non-excluded items (same base as achievement)
            // so efficiency = (avg_smv * achievement) / (mp * wh * 60) stays consistent
            $totalProduceMinute = (float)($nonExcluded->sum('produce_minute') ?? 0);
            $avgSmv = ($achievement > 0 && $totalProduceMinute > 0)
                ? round($totalProduceMinute / $achievement, 2)
                : 0;

            // Target, MP, WH from mr_sample_daily_targets
            $target = round($targetItems->sum('target'), 2);
            $mp     = round($targetItems->sum('manpower'), 2);
            $wh     = round($targetItems->sum('working_hr'), 2);

            // Required qty (requisitions whose required_date falls on this date)
            $requiredQty = round($reqQtyItems->sum('quantity'), 2);

            // Daily efficiency: (achievement × avg_smv) / (mp × wh × 60) × 100
            $efficiency   = ($mp > 0 && $wh > 0 && $avgSmv > 0 && $achievement > 0)
                ? round(($avgSmv * $achievement) / ($mp * $wh * 60) * 100, 2)
                : 0;

            // Output per person
            $outputPerson = $mp > 0 ? round($achievement / $mp, 2) : 0;

            // Row highlight: yellow when any key metric is missing on a past/today date
            $statusBg = '';
            if ($achievement > 0 || date('Y-m-d') >= $date) {
                if ($achievement == 0 || $target == 0 || $mp == 0 || $wh == 0 || $avgSmv == 0) {
                    $statusBg = 'table-warning';
                }
            }

            return [
                'date'              => date('d-M', strtotime($date)),
                'required_qty'      => $requiredQty,
                'target'            => $target,
                'total_achievement' => $total_achievement,
                'achievement'       => $achievement,
                'avg_smv'           => $avgSmv,
                'mp'                => $mp,
                'output_person'     => $outputPerson,
                'wh'                => $wh,
                'efficiency'        => $efficiency,
                'bg_color'          => $statusBg,
                'remarks'           => null,
            ];
        })->values();

        // Monthly average efficiency: avg of days that had actual production
        $productionDays = $grouped->filter(fn($r) => $r['efficiency'] > 0);
        $avgMonthlyEfficiency = $productionDays->count() > 0
            ? round($productionDays->avg('efficiency'), 2)
            : 0;

        // Monthly totals for summary row
        $totalAchievement     = $grouped->sum('achievement');
        $totalRequiredQty     = $grouped->sum('required_qty');
        $totalTarget          = $grouped->sum('target');
        $totalProduceMinutes  = $grouped->sum(fn($r) => $r['avg_smv'] * $r['achievement']);
        $overallAvgSmv        = $totalAchievement > 0
            ? round($totalProduceMinutes / $totalAchievement, 2) : 0;
        $totalMp              = $productionDays->count() > 0
            ? round($productionDays->avg('mp'), 2) : 0;
        $totalWh              = $productionDays->count() > 0
            ? round($productionDays->avg('wh'), 2) : 0;

        return response()->json([
            'unit_id' => $unitId,
            'month'   => $monthYear,
            'summary' => [
                'total_required_qty'   => $totalRequiredQty,
                'total_target'         => $totalTarget,
                'total_achievement'    => $totalAchievement,
                'overall_avg_smv'      => $overallAvgSmv,
                'avg_mp'               => $totalMp,
                'avg_wh'               => $totalWh,
                'avg_monthly_efficiency' => $avgMonthlyEfficiency,
                'production_days'      => $productionDays->count(),
            ],
            'data'    => $grouped
        ]);
    }

    public function unitDailySampleProduction(Request $request)
    {
        $unitId = Unit::whereIn('hr_unit_id', [1, 2, 3, 10])->get();

        $unitIds = $unitId->pluck('hr_unit_id')->toArray();

        // dd($unitIds);
        $monthYear = $request->month;

        if (!$monthYear) {
            return response()->json(['message' => 'month required'], 422);
        }

        $startDate = $monthYear . '-01';
        $endDate   = date("Y-m-t", strtotime($startDate));

        // ---- Generate all dates of the month ----
        $allDates = [];
        $current = new DateTime($startDate);
        $end = new DateTime($endDate);

        while ($current <= $end) {
            $allDates[] = $current->format('Y-m-d');
            $current->modify('+1 day');
        }

        $finalData = [];

        foreach ($unitIds as $unitId) {

            // ---- Required Qty ----
            $msrQtyRecords = DB::table('mr_sample_requisition as msr')
                ->select('msr.required_date','msr.quantity')
                ->whereBetween('msr.required_date', [$startDate, $endDate])
                ->where('msr.hr_unit_id', $unitId)
                ->where('msr.quantity', '>', 0)
                ->get()
                ->groupBy(fn($item) => date('Y-m-d', strtotime($item->required_date)));

            // ---- Achievement ----
            $msrsRecords = DB::table('mr_sample_requisition_stage as msrs')
                ->select(
                    'msrs.action_date',
                    'msrs.qty',
                    'msrs.exclude_status',
                    'msr.stl_smv',
                    DB::raw("msr.stl_smv*msrs.qty as produce_minute")
                )
                ->leftJoin('mr_sample_requisition as msr', 'msr.req_id', '=', 'msrs.requisition_id')
                ->whereBetween('msrs.action_date', [$startDate, $endDate])
                ->where('msr.hr_unit_id', $unitId)
                ->where('msrs.stage', "Sewing Completed")
                ->where('msrs.qty', '>', 0)
                ->get()
                ->groupBy(fn($item) => date('Y-m-d', strtotime($item->action_date)));

            // ---- Target ----
            $targetRecords = DB::table('mr_sample_daily_targets as msdt')
                ->whereBetween('msdt.target_date', [$startDate, $endDate])
                ->where('msdt.unit_id', $unitId)
                ->get()
                ->groupBy(fn($item) => date('Y-m-d', strtotime($item->target_date)));

            // ---- Build Date Wise Data ----
            $unitData = collect($allDates)->map(function ($date) use ($msrQtyRecords, $msrsRecords, $targetRecords) {

                $achievementItems = $msrsRecords->get($date, collect());

                $filteredQty = $achievementItems->pluck('qty')->filter(fn($v) => $v > 0);

                $achievement = $achievementItems->where('exclude_status', 0)->sum('qty');
                $total_achievement = $filteredQty->sum();

                $totalProduceMinute = $achievementItems->sum('produce_minute');
                $avgSmv = ($achievement > 0 && $totalProduceMinute > 0)
                    ? round($totalProduceMinute / $achievement, 2)
                    : 0;

                $target = $targetRecords->get($date, collect())->sum('target');
                $mp = $targetRecords->get($date, collect())->sum('manpower');
                $wh = $targetRecords->get($date, collect())->sum('working_hr');
                $requiredQty = $msrQtyRecords->get($date, collect())->sum('quantity');

                $statusBg = '';
                if($achievement > 0 || ($achievement == 0 && date('Y-m-d') >= $date)) {
                    if($achievement == 0 || $target == 0 || $mp == 0 || $wh == 0 || $avgSmv == 0) {
                        $statusBg = 'table-warning';
                    }
                }

                return [
                    'date'              => date('d-M', strtotime($date)),
                    'required_qty'      => round($requiredQty,2),
                    'target'            => round($target,2),
                    'total_achievement' => round($total_achievement,2),
                    'achievement'       => round($achievement,2),
                    'avg_smv'           => $avgSmv,
                    'mp'                => round($mp,2),
                    'wh'                => round($wh,2),
                    'bg_color'          => $statusBg,
                    'remarks'           => null
                ];
            });

            $finalData[] = [
                'unit_id' => (string) $unitId,
                'data'    => $unitData
            ];
        }

        return response()->json([
            'month' => $monthYear,
            'units' => $finalData
        ]);
    }

    public function sampleTrackingReport(Request $request){
        $data['unit'] = Unit::whereIn('hr_unit_id', [1, 2, 3, 10])->get();
        $data['buyer'] = Buyer::all();
        return view('merch.sample.sample_tracking_report', compact('data'));
    }

    public function sampleTrackingReportData(Request $request)
    {
        $request->validate([
            'unit_id'   => 'nullable|integer',
            'b_id'      => 'nullable|integer',
            'requisition_type' => 'nullable|string',
            'from_date' => 'nullable|date',
            'to_date'   => 'nullable|date',
            'from_pcd' => 'nullable|date',
            'to_pcd'   => 'nullable|date',
        ]);

        $unitId   = $request->unit_id;
        $buyerId  = $request->b_id;
        $fromDate = $request->from_date;
        $toDate   = $request->to_date;
        $fromPcd = $request->from_pcd;
        $toPcd   = $request->to_pcd;
        $requisition_type = $request->requisition_type;
        $fromSRF = $request->from_srf;
        $toSRF   = $request->to_srf;
        $style   = $request->style;
        $reqId   = data_get($request->selectedReq, 'req_id');

        // dd($reqId);
        // dd($request->all(), $requisition_type);
        // =============================
        // SUBQUERY: Sample Start
        // =============================
        $sampleStartSub = DB::table('mr_sample_requisition_stage')
            ->select(
                'requisition_id',
                DB::raw('SUM(qty) AS total_sample_start_qty'),
                DB::raw('MAX(action_date) AS sample_start_date'),
            )
            ->where('stage', 'Sample Start')
            ->groupBy('requisition_id');

        // SUBQUERY: PCD Failed
        // =============================
        $samplePcdSub = DB::table('mr_sample_requisition_stage')
            ->select(
                'requisition_id',
                'stage',
                DB::raw('MIN(action_date) AS sample_start_date'),
            )
            ->where('stage', 'PCD Failed')
            ->groupBy('requisition_id');
        
        // =============================
        // SUBQUERY: Cutting
        // =============================

        $cuttingSub = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select(
                's.requisition_id',
                DB::raw('SUM(s.qty) AS total_cutting_qty'),
                DB::raw("
                    JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'stage', s.stage,
                            'qty', s.qty,
                            'reject_qty', s.reject_qty,
                            'action_date', s.action_date,
                            'remarks', remarks,
                            'user', u.name
                        )
                    ) AS stage_details
                ")
            )
            ->where('s.stage', 'Cutting')
            ->groupBy('s.requisition_id');

        // =============================
        // SUBQUERY: Wash Send
        // =============================

        $washSendSub = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select(
                's.requisition_id',
                DB::raw('SUM(s.qty) AS total_wash_qty'),
                DB::raw("
                    JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'stage', stage,
                            'qty', qty,
                            'reject_qty', s.reject_qty,
                            'action_date', action_date,
                            'remarks', remarks,
                            'user', u.name
                        )
                    ) AS stage_details
                ")
            )
            ->where('s.stage', 'Wash Send')
            ->groupBy('s.requisition_id');
        
        // =============================
        // SUBQUERY: Finishing
        // =============================

        $finishingSub = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select(
                's.requisition_id',
                DB::raw('SUM(s.qty) AS total_finishing_qty'),
                DB::raw("
                    JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'stage', stage,
                            'qty', qty,
                            'reject_qty', s.reject_qty,
                            'action_date', action_date,
                            'remarks', remarks,
                            'user', u.name
                        )
                    ) AS stage_details
                ")
            )
            ->where('s.stage', 'Finishing')
            ->groupBy('s.requisition_id');
        
        // =============================
        // SUBQUERY: Wash Receive
        // =============================

        $washReceiveSub = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select(
                's.requisition_id',
                DB::raw('SUM(s.qty) AS total_wash_receive_qty'),
                DB::raw("
                    JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'stage', stage,
                            'qty', qty,
                            'reject_qty', s.reject_qty,
                            'action_date', action_date,
                            'remarks', remarks,
                            'user', u.name
                        )
                    ) AS stage_details
                ")
            )
            ->where('s.stage', 'Wash Receive')
            ->groupBy('s.requisition_id');
        
        // =============================
        // SUBQUERY: Sewing In
        // =============================

        $sewStartSub = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select(
                's.requisition_id',
                DB::raw('MIN(s.action_date) AS start_date'),
                DB::raw("
                    JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'stage', stage,
                            'qty', qty,
                            'reject_qty', s.reject_qty,
                            'action_date', action_date,
                            'remarks', remarks,
                            'user', u.name
                        )
                    ) AS stage_details
                ")
            )
            ->where('s.stage', 'Sewing In')
            ->groupBy('s.requisition_id');

        // =============================
        // SUBQUERY: Sewing Completed (sum qty, latest date)
        // =============================
        $sewCompleteSub = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select(
                's.requisition_id',
                DB::raw('SUM(s.qty) AS total_production_qty'),
                DB::raw('MAX(s.action_date) AS last_production_date'),
                DB::raw("
                    JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'stage', stage,
                            'qty', qty,
                            'reject_qty', s.reject_qty,
                            'action_date', action_date,
                            'remarks', remarks,
                            'user', u.name
                        )
                    ) AS stage_details
                ")
            )
            ->where('s.stage', 'Sewing Completed')
            ->groupBy('s.requisition_id'); 
        // =============================
        // SUBQUERY: Total Reject (sum qty, latest date)
        // =============================
        $rejectSub = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select(
                's.requisition_id',
                DB::raw('SUM(s.reject_qty) AS total_reject_qty'),
                DB::raw('MAX(s.action_date) AS last_production_date'),
                DB::raw("
                    JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'stage', stage,
                            'qty', qty,
                            'reject_qty', s.reject_qty,
                            'action_date', action_date,
                            'remarks', remarks,
                            'user', u.name
                        )
                    ) AS stage_details
                ")
            )
            ->where('s.reject_qty', '>', 0)
            ->groupBy('s.requisition_id'); 
        
        // =============================
        // SUBQUERY: Buyer Submission (latest date + total delivery)
        // =============================
        $buyerSubmitSub = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select(
                's.requisition_id',
                DB::raw('SUM(s.qty) AS total_delivery_qty'),
                DB::raw('MAX(s.action_date) AS submission_date'),
                DB::raw("
                    JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'stage', stage,
                            'qty', qty,
                            'reject_qty', s.reject_qty,
                            'action_date', action_date,
                            'remarks', remarks,
                            'user', u.name
                        )
                    ) AS stage_details
                ")
            )
            ->where('s.stage', 'Buyer Submission')
            ->groupBy('s.requisition_id');
        
        $latestRemarkSub = DB::table(DB::raw("
            (
                SELECT
                    s.requisition_id,
                    s.remarks,
                    s.stage,
                    s.action_date,
                    ROW_NUMBER() OVER (
                        PARTITION BY s.requisition_id
                        ORDER BY 
                            s.action_date DESC,
                            CASE s.stage
                                WHEN 'Sample Start' THEN 1
                                WHEN 'Cutting' THEN 2
                                WHEN 'Sewing In' THEN 3
                                WHEN 'Sewing Completed' THEN 4
                                WHEN 'Wash Send' THEN 5
                                WHEN 'Wash Receive' THEN 6
                                WHEN 'Finishing' THEN 7
                                WHEN 'Buyer Submission' THEN 8
                                WHEN 'Sample Cancel' THEN 9
                                WHEN 'Sample Close' THEN 10
                                ELSE 0
                            END DESC
                    ) AS rn
                FROM mr_sample_requisition_stage s
                WHERE s.remarks IS NOT NULL
            ) t
        "))
        ->select(
            'requisition_id',
            'remarks as latest_remark',
            'stage as latest_stage',
            'action_date as latest_remark_date'
        )
        ->where('rn', 1);

        // =============================
        // MAIN QUERY (Now Zero Duplicates)
        // =============================
        $query = DB::table('mr_sample_requisition as msr')
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'msr.hr_unit_id')
            ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'msr.buyer')
            ->leftJoin('mr_style as ms', 'ms.stl_id', '=', 'msr.style')
            ->leftJoin('users as u', 'msr.entry_user', 'u.associate_id')

            // SAFE LEFT JOIN SUBQUERIES
            ->leftJoinSub($sampleStartSub, 'sample_start', function ($join) {
                $join->on('sample_start.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($samplePcdSub, 'sample_pcd', function ($join) {
                $join->on('sample_pcd.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($cuttingSub, 'cutting', function ($join) {
                $join->on('cutting.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($washSendSub, 'wash_send', function ($join) {
                $join->on('wash_send.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($washReceiveSub, 'wash_receive', function ($join) {
                $join->on('wash_receive.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($finishingSub, 'finishing', function ($join) {
                $join->on('finishing.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($sewStartSub, 'sew_start', function ($join) {
                $join->on('sew_start.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($sewCompleteSub, 'sew_complete', function ($join) {
                $join->on('sew_complete.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($rejectSub, 'reject', function ($join) {
                $join->on('reject.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($buyerSubmitSub, 'buyer_submit', function ($join) {
                $join->on('buyer_submit.requisition_id', '=', 'msr.req_id');
            })
            ->leftJoinSub($latestRemarkSub, 'latest_remark', function ($join) {
                $join->on('latest_remark.requisition_id', '=', 'msr.req_id');
            });
        
        // FILTERS
        $query->when($unitId, function ($q) use ($unitId) {
            $q->where('msr.hr_unit_id', $unitId);
        });
        // SRF
        $query->when($fromSRF && $toSRF, function ($q) use ($fromSRF, $toSRF) {
            $q->whereBetween('msr.requisition_date', [$fromSRF, $toSRF]);
        });
        $query->when($fromSRF && !$toSRF, function ($q) use ($fromSRF) {
            $q->whereDate('msr.requisition_date', '>=', $fromSRF);
        });
        $query->when(!$fromSRF && $toSRF, function ($q) use ($toSRF) {
            $q->whereDate('msr.requisition_date', '<=', $toSRF);
        });
        // PCD
        $query->when($fromPcd && $toPcd, function ($q) use ($fromPcd, $toPcd) {
            $q->whereBetween('msr.pcd', [$fromPcd, $toPcd]);
        });
        $query->when($fromPcd && !$toPcd, function ($q) use ($fromPcd) {
            $q->whereDate('msr.pcd', '>=', $fromPcd);
        });
        $query->when(!$fromPcd && $toPcd, function ($q) use ($toPcd) {
            $q->whereDate('msr.pcd', '<=', $toPcd);
        });
        // submission date 
        $query->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
            $q->whereBetween('msr.required_date', [$fromDate, $toDate]);
        });
        $query->when($fromDate && !$toDate, function ($q) use ($fromDate) {
            $q->whereDate('msr.required_date', '>=', $fromDate);
        });
        $query->when(!$fromDate && $toDate, function ($q) use ($toDate) {
            $q->whereDate('msr.required_date', '<=', $toDate);
        });
        $query->when($buyerId, function ($q) use ($buyerId) {
            $q->where('msr.buyer', $buyerId);
        });
        $query->when($requisition_type, function ($q) use ($requisition_type) {
            $q->where('msr.requisition_type', $requisition_type);
        });
        $query->when($reqId, function ($q) use ($reqId) {
            $q->where('msr.req_id', $reqId);
        });
        // style
        $query->when($style, function ($q) use ($style) {
            $q->where('ms.stl_no', 'LIKE', '%'.$style.'%');
        });

        // SELECT FINAL DATA (NO DUPLICATES)
        $query->select([
            'hu.hr_unit_short_name as unit',
            'mb.b_shortname as buyer',
            'ms.stl_no as style_no',
            'msr.req_id',  
            'msr.req_no',
            'msr.requisition_type',
            'msr.quantity',
            'msr.pcd',
            'u.name as employee',
            // Delivery updated from buyer submission stage
            DB::raw("COALESCE(buyer_submit.total_delivery_qty, 0) AS delivery_qty"),

            'msr.requisition_date',
            'msr.required_date',

            // FIRST sewing start date OR sewing completed date
            DB::raw("
                COALESCE(
                    sew_start.start_date,
                    sew_complete.last_production_date
                ) as production_start_date
            "),

            // Final buyer submission date
            'buyer_submit.submission_date',

            // Total sewing completed qty
            DB::raw("COALESCE(sew_complete.total_production_qty, 0) AS production_qty"),

            // Total reject qty
            DB::raw("COALESCE(reject.total_reject_qty, 0) AS reject_qty"),

            // Total sample start qty
            DB::raw("COALESCE(sample_start.total_sample_start_qty, 0) AS sample_start_qty"),

            // Sample start date
            DB::raw("COALESCE(sample_start.sample_start_date, '') as sample_start_date"),

            // Total cutting qty
            DB::raw("COALESCE(cutting.total_cutting_qty, 0) AS cutting_qty"),

            // Total wash send qty
            DB::raw("COALESCE(wash_send.total_wash_qty, 0) AS wash_send_qty"),

            // Total wash receive qty
            DB::raw("COALESCE(wash_receive.total_wash_receive_qty, 0) AS wash_receive_qty"),

            // Total finishing qty
            DB::raw("COALESCE(finishing.total_finishing_qty, 0) AS finishing_qty"),
            // latest remarks
            DB::raw("COALESCE(latest_remark.latest_remark, '') AS latest_remark"),
            DB::raw("COALESCE(latest_remark.latest_stage, '') AS latest_remark_stage"),
            DB::raw("latest_remark.latest_remark_date"),

            // stage details
            DB::raw("COALESCE(cutting.stage_details, JSON_ARRAY()) AS cutting_stage_details"),
            DB::raw("COALESCE(sew_complete.stage_details, JSON_ARRAY()) AS sew_complete_stage_details"),
            DB::raw("COALESCE(wash_send.stage_details, JSON_ARRAY()) AS wash_send_stage_details"),
            DB::raw("COALESCE(wash_receive.stage_details, JSON_ARRAY()) AS wash_receive_stage_details"),
            DB::raw("COALESCE(finishing.stage_details, JSON_ARRAY()) AS finishing_stage_details"),
            // Sample pcd failed
            DB::raw("COALESCE(sample_pcd.stage, '') as pcd_failed"),
            // DB::raw("
            //     CASE
            //         WHEN 
            //             msr.pcd < CURDATE()
            //             AND COALESCE(cutting.total_cutting_qty, 0) = 0
            //             AND COALESCE(sew_complete.total_production_qty, 0) = 0
            //         THEN 'PCD Failed'
            //         ELSE NULL
            //     END AS message
            // "),
        ]);

        // ORDERING (NO DUPLICATES ANYMORE)
        if ($buyerId) {
            $query->orderBy('mb.b_shortname', 'asc');
        } else {
            $query->orderBy('hu.hr_unit_short_name', 'asc')
                  ->orderBy('mb.b_shortname', 'asc');
        }

        $query->orderBy('msr.requisition_date', 'desc');

        // dd($query->where('msr.req_id', 195)->get());

        $data = $query->get();
        // dd($data);
        return response()->json([
            'data'  => $data,
            'total' => $data->count(),
        ]);
    }

    public function getOrderCode(Request $req){
        $buyer = DB::table('mr_buyer')->where('b_id', $req->b_id)->first();
        $yearShort = date('y');
        $monthShort = date('m');
        $buyerName = substr($buyer->b_name, 0, 3);
        $code = strtoupper($yearShort.$monthShort.$buyerName);
        $orderNo = OrderEntry::getCheckLastOrderNumber($code);

        $sl = 1;
        if($orderNo != null){
            $sl = $orderNo + 1;
        }
        $sl = str_pad(($sl), 3, "0", STR_PAD_LEFT);
        return checkOrderNumber($code, $sl);
    }

    public function getBuyerStyles($buyer_id)
    {
        $qry = DB::table('mr_style')
            ->where('mr_buyer_b_id', $buyer_id)
            ->where('wash_recipe_status', 0)
            ->select('stl_id', 'stl_no', 'gender', 'prd_type_id')
            ->get();
        return $qry;
    }

    public function updateStatus(Request $req){
        // dd($req->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $sampleReq = SampleRequisition::findOrFail($req->req_id);
            $getStage = DB::table('mr_sample_requisition_stage')
                ->select(
                    'stage',
                    'exclude_status',
                    DB::raw('SUM(qty) as total_qty'),
                    DB::raw('SUM(reject_qty) as total_reject_qty')
                )
                ->where('requisition_id', $req->req_id)
                ->where('action_date', $req->delivery_date)
                ->groupBy('stage')
                ->get()
                ->keyBy('stage');
            // dd($getStage);
            
            /*if (!empty($req->pcd_failed) && !isset($getStage['PCD Failed'])) {
                DB::table('mr_sample_requisition_stage')->insert([
                    'requisition_id' => $req->req_id,
                    'stage'          => 'PCD Failed',
                    'action_date'    => $req->delivery_date,
                    'qty'            => 0,
                    'remarks'        => null,
                    'delivery_status'=> 1,
                    'created_by'     => auth()->id(),
                    'created_at'     => now(),
                    'updated_at'     => now()
                ]);

                // update local cache
                $getStage->put('PCD Failed', (object)[
                    'stage'             => 'PCD Failed',
                    'total_qty'         => 0,
                    'total_reject_qty'  => 0,
                ]);
            }
            // Insert or update stage sample start row
            if (!empty($req->sample_start) && !isset($getStage['Sample Start'])) {
                DB::table('mr_sample_requisition_stage')->insert([
                    'requisition_id' => $req->req_id,
                    'stage'          => 'Sample Start',
                    'action_date'    => $req->delivery_date,
                    'qty'            => 0,
                    'remarks'        => null,
                    'delivery_status'=> 1,
                    'created_by'     => auth()->id(),
                    'created_at'     => now(),
                    'updated_at'     => now()
                ]);

                // update local cache

                $getStage->put('Sample Start', (object)[
                    'stage'             => 'Sample Start',
                    'total_qty'         => 0,
                    'total_reject_qty'  => 0,
                ]);
            }*/
            // sample cancel
            if (!empty($req->sample_cancel) && !isset($getStage['Sample Cancel'])) {
                DB::table('mr_sample_requisition_stage')->insert([
                    'requisition_id' => $req->req_id,
                    'stage'          => 'Sample Cancel',
                    'action_date'    => $req->delivery_date,
                    'qty'            => 0,
                    'remarks'        => 'The sample has been canceled',
                    'delivery_status'=> 1,
                    'created_by'     => auth()->id(),
                    'created_at'     => now(),
                    'updated_at'     => now()
                ]);

                // update local cache
                $getStage->put('Sample Cancel', (object)[
                    'stage'             => 'Sample Cancel',
                    'total_qty'         => 0,
                    'total_reject_qty'  => 0,
                ]);
            }
            // sample close
            if (!empty($req->sample_close) && !isset($getStage['Sample Close'])) {
                DB::table('mr_sample_requisition_stage')->insert([
                    'requisition_id' => $req->req_id,
                    'stage'          => 'Sample Close',
                    'action_date'    => $req->delivery_date,
                    'qty'            => 0,
                    'remarks'        => 'The sample has been Close',
                    'delivery_status'=> 1,
                    'created_by'     => auth()->id(),
                    'created_at'     => now(),
                    'updated_at'     => now()
                ]);

                // update local cache
                $getStage->put('Sample Close', (object)[
                    'stage'             => 'Sample Close',
                    'total_qty'         => 0,
                    'total_reject_qty'  => 0,
                ]);
            }

            // dd($req->stages);
            foreach ($req->stages as $stage) {
                if($stage['stage'] == 'PCD Failed' && $req->pcd_failed == true) {
                    DB::table('mr_sample_requisition_stage')->updateOrInsert(
                        [
                            'requisition_id' => $req->req_id,
                            'stage'          => $stage['stage'],
                            'action_date'    => $req->delivery_date,
                        ],
                        [
                            'qty'             => null,
                            'reject_qty'      => null,
                            'remarks'         => $stage['remarks'] ?? null,
                            'delivery_status' => 0,
                            'created_by'      => auth()->id(),
                            'updated_at'      => now(),
                        ]
                    );
                } else if($stage['stage'] != 'PCD Failed') {
                    $rowStage = $getStage->get($stage['stage']);
                    // dd($getStage);
                    $currentQty      = (int) ($rowStage->total_qty ?? 0);
                    $totalRejectQty  = (int) ($rowStage->total_reject_qty ?? 0);

                    $newQty    = (int) ($stage['qty'] ?? 0);
                    $rejectQty = (int) ($stage['reject_qty'] ?? 0);
                    $excludeStatus = isset($stage['exclude_status']) && $stage['exclude_status'] == true?1: 0;
                    $oldExcludeStatus = $rowStage->exclude_status??0;

                    if (
                        $newQty > 0 ||
                        $currentQty > 0 ||
                        $rejectQty > 0 ||
                        $totalRejectQty > 0 ||
                        $oldExcludeStatus != $excludeStatus
                    ) {

                        $stageTotalQty = $currentQty + $newQty;

                        DB::table('mr_sample_requisition_stage')->updateOrInsert(
                            [
                                'requisition_id' => $req->req_id,
                                'stage'          => $stage['stage'],
                                'action_date'    => $req->delivery_date,
                            ],
                            [
                                'qty'             => $newQty,
                                'reject_qty'      => $rejectQty,
                                'remarks'         => $stage['remarks'] ?? null,
                                'exclude_status'  => isset($stage['exclude_status']) && $stage['exclude_status'] == true?1: 0,
                                'delivery_status' => $sampleReq->quantity >= $stageTotalQty ? 1 : 0,
                                'created_by'      => auth()->id(),
                                'updated_at'      => now(),
                            ]
                        );
                    }    
                }   
            }

            // Only for Buyer Submission stage

            $totalSubQty = DB::table('mr_sample_requisition_stage')
                ->where('requisition_id', $req->req_id)
                ->where('stage', 'Buyer Submission')
                ->sum('qty')??0;
            if($totalSubQty > 0 || $sampleReq->delivery_qty > 0) {
                $updateData = [
                    'delivery_qty' => $totalSubQty,
                ];

                // If delivery_status == 1, also set delivery date
                if ($sampleReq->quantity >= $totalSubQty) {
                    $updateData['sample_delevary_date'] = $req->delivery_date;
                    $updateData['tracking_status'] = 1;
                } else{
                    $updateData['sample_delevary_date'] = null;
                    $updateData['tracking_status'] = 0;
                }

                $sampleReq->update($updateData);
            }

            $sampleReq['sample_name'] = DB::table('mr_sample_type')
                ->where('sample_id', $sampleReq->sample_type_id)
                ->pluck('sample_name')
                ->first()??null;

            $sampleReq['stl_no'] = $sampleReq['style_code']??null;
            $sampleReq['id'] = $sampleReq['req_id'];
            $colors = collect(material_color_by_id())
                ->mapWithKeys(function ($item) {
                    $label = trim(($item->clr_name ?? '') . '-' . ($item->clr_addt_name ?? ''), ' -');
                    return [$item->clr_id => $label];
                });
            if (!empty($sampleReq['color'])) {
                $colorsMap = $colors ?? [];

                $decoded = json_decode($sampleReq['color'], true);
                $values = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : [$sampleReq['color']];

                $sampleReq['color'] = collect($values)
                    ->map(fn($v) => $colorsMap[$v] ?? null)
                    ->filter()
                    ->implode(', ');
            }

            DB::commit();
            $data['type']    = 'success';
            $data['message'] = 'Stage updated successfully.';
            $data['value']   = $sampleReq;
        } catch (\Throwable $e) {
            DB::rollback();
            $data['type']    = 'error';
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
        // old option
        $sampleReq = SampleRequisition::findOrFail($req->req_id);
        $history = $sampleReq->log_history ? $sampleReq->log_history : SampleRequisition::LOG_HISTORY;
        
        $stage = [];
        if($req->stage == 'Goods Collection'){
            $history['goods_collection']['date']= date('d-M-Y h:i: A');
            $history['goods_collection']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['goods_collection']['value']= $req->delivery_qty;
            $stage = [
                'delivery_qty'          => $req->delivery_qty,
                'sample_delevary_date'  => $req->delivery_date,
                'tracking_status'       => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Pattern Collection'){
            //pattern_collection_qty, pattern_collection_date, pattern_collection_status
            $history['pattern_collection']['date']= date('d-M-Y h:i: A');
            $history['pattern_collection']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['pattern_collection']['value']= $req->delivery_qty;
            $stage = [
                'pattern_collection_qty' => $req->delivery_qty,
                'pattern_collection_date' => $req->delivery_date,
                'pattern_collection_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Sewing'){
            $history['sewing']['date']= date('d-M-Y h:i: A');
            $history['sewing']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['sewing']['value']= $req->delivery_qty;
            $stage = [
                'delivery_qty'          => $req->delivery_qty,
                'sample_delevary_date'  => $req->delivery_date,
                'tracking_status'       => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Send To Wash'){
            //wash_send_qty, wash_send_date, wash_send_status
            $history['wash_send']['date']= date('d-M-Y h:i: A');
            $history['wash_send']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['wash_send']['value']= $req->delivery_qty;
            $stage = [
                'wash_send_qty' => $req->delivery_qty,
                'wash_send_date' => $req->delivery_date,
                'wash_send_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Receive From Wash'){
            //wash_receive_qty, wash_receive_date, wash_receive_status
            $history['wash_receive']['date']= date('d-M-Y h:i: A');
            $history['wash_receive']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['wash_receive']['value']= $req->delivery_qty;
            $stage = [
                'wash_receive_qty' => $req->delivery_qty,
                'wash_receive_date' => $req->delivery_date,
                'wash_receive_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Finishing'){
            //finishing_qty, finishing_date, finishing_status
            $history['finishing']['date']= date('d-M-Y h:i: A');
            $history['finishing']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['finishing']['value']= $req->delivery_qty;
            $stage = [
                'finishing_qty' => $req->delivery_qty,
                'finishing_date' => $req->delivery_date,
                'finishing_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Buyer Submission'){
            //buyer_submission_qty, buyer_submission_date, buyer_submission_status
            $history['buyer_submission']['date']= date('d-M-Y h:i: A');
            $history['buyer_submission']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['buyer_submission']['value']= $req->delivery_qty;
            $stage = [
                'buyer_submission_qty' => $req->delivery_qty,
                'buyer_submission_date' => $req->delivery_date,
                'buyer_submission_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        }
        // dd($stage);

        $sampleReq->update($stage);
        return 1;
    }

    public function updateStatusOld2(Request $req){
        // dd($req->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $sampleReq = SampleRequisition::findOrFail($req->req_id);
            $getStage = DB::table('mr_sample_requisition_stage')
                ->select(
                    'stage',
                    DB::raw('SUM(qty) as total_qty'),
                    DB::raw('SUM(reject_qty) as total_reject_qty')
                )
                ->where('requisition_id', $req->req_id)
                ->where('action_date', $req->delivery_date)
                ->groupBy('stage')
                ->get()
                ->keyBy('stage');
            // dd($getStage);
            
            if (!empty($req->pcd_failed) && !isset($getStage['PCD Failed'])) {
                DB::table('mr_sample_requisition_stage')->insert([
                    'requisition_id' => $req->req_id,
                    'stage'          => 'PCD Failed',
                    'action_date'    => $req->delivery_date,
                    'qty'            => 0,
                    'remarks'        => null,
                    'delivery_status'=> 1,
                    'created_by'     => auth()->id(),
                    'created_at'     => now(),
                    'updated_at'     => now()
                ]);

                // update local cache
                $getStage->put('PCD Failed', (object)[
                    'stage'             => 'PCD Failed',
                    'total_qty'         => 0,
                    'total_reject_qty'  => 0,
                ]);
            }
            // Insert or update stage sample start row
            if (!empty($req->sample_start) && !isset($getStage['Sample Start'])) {
                DB::table('mr_sample_requisition_stage')->insert([
                    'requisition_id' => $req->req_id,
                    'stage'          => 'Sample Start',
                    'action_date'    => $req->delivery_date,
                    'qty'            => 0,
                    'remarks'        => null,
                    'delivery_status'=> 1,
                    'created_by'     => auth()->id(),
                    'created_at'     => now(),
                    'updated_at'     => now()
                ]);

                // update local cache

                $getStage->put('Sample Start', (object)[
                    'stage'             => 'Sample Start',
                    'total_qty'         => 0,
                    'total_reject_qty'  => 0,
                ]);
            }


            foreach ($req->stages as $stage) {
                $rowStage = $getStage->get($stage['stage']);

                $currentQty      = (int) ($rowStage->total_qty ?? 0);
                $totalRejectQty  = (int) ($rowStage->total_reject_qty ?? 0);

                $newQty    = (int) ($stage['qty'] ?? 0);
                $rejectQty = (int) ($stage['reject_qty'] ?? 0);

                if (
                    $newQty > 0 ||
                    $currentQty > 0 ||
                    $rejectQty > 0 ||
                    $totalRejectQty > 0
                ) {

                    $stageTotalQty = $currentQty + $newQty;

                    DB::table('mr_sample_requisition_stage')->updateOrInsert(
                        [
                            'requisition_id' => $req->req_id,
                            'stage'          => $stage['stage'],
                            'action_date'    => $req->delivery_date,
                        ],
                        [
                            'qty'             => $newQty,
                            'reject_qty'      => $rejectQty,
                            'remarks'         => $stage['remarks'] ?? null,
                            'delivery_status' => $sampleReq->quantity >= $stageTotalQty ? 1 : 0,
                            'created_by'      => auth()->id(),
                            'updated_at'      => now(),
                        ]
                    );
                }
            }
            

            // Only for Buyer Submission stage

            $totalSubQty = DB::table('mr_sample_requisition_stage')
                ->where('requisition_id', $req->req_id)
                ->where('stage', 'Buyer Submission')
                ->sum('qty')??0;
            if($totalSubQty > 0 || $sampleReq->delivery_qty > 0) {
                $updateData = [
                    'delivery_qty' => $totalSubQty,
                ];

                // If delivery_status == 1, also set delivery date
                if ($sampleReq->quantity >= $totalSubQty) {
                    $updateData['sample_delevary_date'] = $req->delivery_date;
                    $updateData['tracking_status'] = 1;
                } else{
                    $updateData['sample_delevary_date'] = null;
                    $updateData['tracking_status'] = 0;
                }

                $sampleReq->update($updateData);
            }

            $sampleReq['sample_name'] = DB::table('mr_sample_type')
                ->where('sample_id', $sampleReq->sample_type_id)
                ->pluck('sample_name')
                ->first()??null;

            $sampleReq['stl_no'] = $sampleReq['style_code']??null;
            $sampleReq['id'] = $sampleReq['req_id'];
            $colors = collect(material_color_by_id())
                ->mapWithKeys(function ($item) {
                    $label = trim(($item->clr_name ?? '') . '-' . ($item->clr_addt_name ?? ''), ' -');
                    return [$item->clr_id => $label];
                });
            if (!empty($sampleReq['color'])) {
                $colorsMap = $colors ?? [];

                $decoded = json_decode($sampleReq['color'], true);
                $values = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : [$sampleReq['color']];

                $sampleReq['color'] = collect($values)
                    ->map(fn($v) => $colorsMap[$v] ?? null)
                    ->filter()
                    ->implode(', ');
            }

            DB::commit();
            $data['type']    = 'success';
            $data['message'] = 'Stage updated successfully.';
            $data['value']   = $sampleReq;
        } catch (\Throwable $e) {
            DB::rollback();
            $data['type']    = 'error';
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
        // old option
        $sampleReq = SampleRequisition::findOrFail($req->req_id);
        $history = $sampleReq->log_history ? $sampleReq->log_history : SampleRequisition::LOG_HISTORY;
        
        $stage = [];
        if($req->stage == 'Goods Collection'){
            $history['goods_collection']['date']= date('d-M-Y h:i: A');
            $history['goods_collection']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['goods_collection']['value']= $req->delivery_qty;
            $stage = [
                'delivery_qty'          => $req->delivery_qty,
                'sample_delevary_date'  => $req->delivery_date,
                'tracking_status'       => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Pattern Collection'){
            //pattern_collection_qty, pattern_collection_date, pattern_collection_status
            $history['pattern_collection']['date']= date('d-M-Y h:i: A');
            $history['pattern_collection']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['pattern_collection']['value']= $req->delivery_qty;
            $stage = [
                'pattern_collection_qty' => $req->delivery_qty,
                'pattern_collection_date' => $req->delivery_date,
                'pattern_collection_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Sewing'){
            $history['sewing']['date']= date('d-M-Y h:i: A');
            $history['sewing']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['sewing']['value']= $req->delivery_qty;
            $stage = [
                'delivery_qty'          => $req->delivery_qty,
                'sample_delevary_date'  => $req->delivery_date,
                'tracking_status'       => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Send To Wash'){
            //wash_send_qty, wash_send_date, wash_send_status
            $history['wash_send']['date']= date('d-M-Y h:i: A');
            $history['wash_send']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['wash_send']['value']= $req->delivery_qty;
            $stage = [
                'wash_send_qty' => $req->delivery_qty,
                'wash_send_date' => $req->delivery_date,
                'wash_send_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Receive From Wash'){
            //wash_receive_qty, wash_receive_date, wash_receive_status
            $history['wash_receive']['date']= date('d-M-Y h:i: A');
            $history['wash_receive']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['wash_receive']['value']= $req->delivery_qty;
            $stage = [
                'wash_receive_qty' => $req->delivery_qty,
                'wash_receive_date' => $req->delivery_date,
                'wash_receive_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Finishing'){
            //finishing_qty, finishing_date, finishing_status
            $history['finishing']['date']= date('d-M-Y h:i: A');
            $history['finishing']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['finishing']['value']= $req->delivery_qty;
            $stage = [
                'finishing_qty' => $req->delivery_qty,
                'finishing_date' => $req->delivery_date,
                'finishing_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Buyer Submission'){
            //buyer_submission_qty, buyer_submission_date, buyer_submission_status
            $history['buyer_submission']['date']= date('d-M-Y h:i: A');
            $history['buyer_submission']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['buyer_submission']['value']= $req->delivery_qty;
            $stage = [
                'buyer_submission_qty' => $req->delivery_qty,
                'buyer_submission_date' => $req->delivery_date,
                'buyer_submission_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        }
        // dd($stage);

        $sampleReq->update($stage);
        return 1;
    }

    public function updateStatusOld(Request $req){
        // dd($req->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $sampleReq = SampleRequisition::findOrFail($req->req_id);

            // Insert or update stage history row
            DB::table('mr_sample_requisition_stage')->updateOrInsert(
                [
                    'requisition_id' => $req->req_id,
                    'stage'          => $req->stage,
                    'action_date'    => $req->delivery_date,
                ],
                [
                    'qty'             => (int) ($req->delivery_qty ?? 0),
                    'remarks'         => $req->remarks,
                    'delivery_status' => $req->delivery_status,
                    'created_by'      => auth()->id(),
                    'updated_at'      => now(),
                ]
            );

            // Only for Buyer Submission stage
            if ($req->stage === 'Buyer Submission') {

                $totalSubQty = DB::table('mr_sample_requisition_stage')
                    ->where('requisition_id', $req->req_id)
                    ->where('stage', $req->stage)
                    ->where('action_date', $req->delivery_date)
                    ->sum('qty');

                $updateData = [
                    'delivery_qty' => $totalSubQty,
                ];

                // If delivery_status == 1, also set delivery date
                if ((int) $req->delivery_status === 1) {
                    $updateData['sample_delevary_date'] = $req->delivery_date;
                    $updateData['tracking_status'] = 1;
                }

                $sampleReq->update($updateData);
            }
            $sampleReq['sample_name'] = DB::table('mr_sample_type')
                ->where('sample_id', $sampleReq->sample_type_id)
                ->pluck('sample_name')
                ->first()??null;

            $sampleReq['stl_no'] = $sampleReq['style_code']??null;
            $sampleReq['id'] = $sampleReq['req_id'];
            $colors = collect(material_color_by_id())
                ->mapWithKeys(function ($item) {
                    $label = trim(($item->clr_name ?? '') . '-' . ($item->clr_addt_name ?? ''), ' -');
                    return [$item->clr_id => $label];
                });
            if (!empty($sampleReq['color'])) {
                $colorsMap = $colors ?? [];

                $decoded = json_decode($sampleReq['color'], true);
                $values = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : [$sampleReq['color']];

                $sampleReq['color'] = collect($values)
                    ->map(fn($v) => $colorsMap[$v] ?? null)
                    ->filter()
                    ->implode(', ');
            }

            DB::commit();
            $data['type']    = 'success';
            $data['message'] = 'Stage updated successfully.';
            $data['value']   = $sampleReq;
        } catch (\Throwable $e) {
            DB::rollback();
            $data['type']    = 'error';
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
        // old option
        $sampleReq = SampleRequisition::findOrFail($req->req_id);
        $history = $sampleReq->log_history ? $sampleReq->log_history : SampleRequisition::LOG_HISTORY;
        
        $stage = [];
        if($req->stage == 'Goods Collection'){
            $history['goods_collection']['date']= date('d-M-Y h:i: A');
            $history['goods_collection']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['goods_collection']['value']= $req->delivery_qty;
            $stage = [
                'delivery_qty'          => $req->delivery_qty,
                'sample_delevary_date'  => $req->delivery_date,
                'tracking_status'       => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Pattern Collection'){
            //pattern_collection_qty, pattern_collection_date, pattern_collection_status
            $history['pattern_collection']['date']= date('d-M-Y h:i: A');
            $history['pattern_collection']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['pattern_collection']['value']= $req->delivery_qty;
            $stage = [
                'pattern_collection_qty' => $req->delivery_qty,
                'pattern_collection_date' => $req->delivery_date,
                'pattern_collection_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Sewing'){
            $history['sewing']['date']= date('d-M-Y h:i: A');
            $history['sewing']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['sewing']['value']= $req->delivery_qty;
            $stage = [
                'delivery_qty'          => $req->delivery_qty,
                'sample_delevary_date'  => $req->delivery_date,
                'tracking_status'       => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Send To Wash'){
            //wash_send_qty, wash_send_date, wash_send_status
            $history['wash_send']['date']= date('d-M-Y h:i: A');
            $history['wash_send']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['wash_send']['value']= $req->delivery_qty;
            $stage = [
                'wash_send_qty' => $req->delivery_qty,
                'wash_send_date' => $req->delivery_date,
                'wash_send_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Receive From Wash'){
            //wash_receive_qty, wash_receive_date, wash_receive_status
            $history['wash_receive']['date']= date('d-M-Y h:i: A');
            $history['wash_receive']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['wash_receive']['value']= $req->delivery_qty;
            $stage = [
                'wash_receive_qty' => $req->delivery_qty,
                'wash_receive_date' => $req->delivery_date,
                'wash_receive_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Finishing'){
            //finishing_qty, finishing_date, finishing_status
            $history['finishing']['date']= date('d-M-Y h:i: A');
            $history['finishing']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['finishing']['value']= $req->delivery_qty;
            $stage = [
                'finishing_qty' => $req->delivery_qty,
                'finishing_date' => $req->delivery_date,
                'finishing_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        } else if($req->stage == 'Buyer Submission'){
            //buyer_submission_qty, buyer_submission_date, buyer_submission_status
            $history['buyer_submission']['date']= date('d-M-Y h:i: A');
            $history['buyer_submission']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            $history['buyer_submission']['value']= $req->delivery_qty;
            $stage = [
                'buyer_submission_qty' => $req->delivery_qty,
                'buyer_submission_date' => $req->delivery_date,
                'buyer_submission_status' => $req->delivery_status,
                'log_history' => $history   
            ];
        }
        // dd($stage);

        $sampleReq->update($stage);
        return 1;
    }

    //sample requisition update
    public function requisitionUpdate(Request $req){
        // dd($req->all());
        $data['status'] = false;
        DB::beginTransaction();
        try {
            if(isset($req->selected_orders) && count($req->selected_orders)){
                $orders = $req->selected_orders;
                foreach($orders as $k => $order){
                    if($order['new_stl']){
                        DB::table('mr_style')->where('stl_id', $order['mr_style_stl_id'])->update([
                            'stl_no' => $order['stl_no']
                        ]);
                    }
                    if($order['new_sample']){
                        $sample_id = DB::table('mr_sample_type')->insertGetId([
                            'sample_name' => $order['new_sample_name'],
                            'b_id' => $req->buyer_id
                        ]);
                        $order['sample_type_id'] = $sample_id;
                    }

                    $orderData = [
                        "order_id"          => isset($order['order_id']) ? $order['order_id'] : '',
                        "parent_order_id"   => isset($order['parent_order_id']) ? $order['parent_order_id'] : '',
                        "order_code"        => isset($order['order_code']) ? $order['order_code'] : '',
                        "buyer"             => isset($req->buyer_id) ? $req->buyer_id : '',
                        "style"             => isset($order['style']) ? $order['style'] : '',
                        "style_code"        => isset($order['style_code']) ? $order['style_code'] : '',
                        "brand"             => isset($order['brand']) ? $order['brand'] : '',
                        "product_type"      => isset($order['product_type']) ? $order['product_type'] : '',
                        "garment_type"      => isset($order['garment_type']) ? $order['garment_type'] : '',
                        "season"            => isset($order['season']) ? $order['season'] : '',
                        "quantity"          => isset($order['quantity']) ? $order['quantity'] : '',
                        "requisition_date"  => isset($order['requisition_date']) ? $order['requisition_date'] : '',
                        "stl_smv"           => isset($order['stl_smv']) ? $order['stl_smv'] : '',
                        "hr_unit_id"        => isset($req['unit_id']) ? $req['unit_id'] : '',
                        "sample_types"      => isset($order['sample_types']) ? $order['sample_types'] : '',
                        "sample_type_id"    => isset($order['sample_type_id']) ? $order['sample_type_id'] : '',
                        "good_better"       => isset($order['good_better']) ? $order['good_better'] : '',
                        "color"             => isset($order['color']) ? json_encode($order['color']) : '',
                        "supplier"          => isset($order['supplier']) ? $order['supplier'] : '',
                        "artical"           => isset($order['artical']) ? $order['artical'] : '',
                        "fabric_content"    => isset($order['fabric_content']) ? $order['fabric_content'] : '',
                        "fa_code"           => isset($order['fa_code']) ? $order['fa_code'] : '',
                        "required_date"     => isset($order['required_date']) ? $order['required_date'] : '',
                        "wash"              => isset($order['wash']) ? $order['wash'] : '',
                        "size"              => isset($order['size']) ? $order['size'] : ''
                    ];
                    
                    $reqData = DB::table('mr_sample_requisition')->where('req_id', $order['req_id'])->update($orderData);
                    if(!$reqData){
                        DB::rollback();
                        $data['message'] = 'Unable to update requisition';
                        return $data;
                    }
                }

                DB::commit();
                $data['message'] = "Requisition Successfully Updated";
                return $data;
            } else if(isset($req->new_orders) && count($req->new_orders) > 0){
                $orders = $req->new_orders;
                foreach($orders as $k => $order){
                    $orderData = [
                        "style"         => isset($order['style']) ? $order['style'] : '',
                        "quantity"      => isset($order['qty']) ? $order['qty'] : ''
                    ];
                    
                    $reqData = DB::table('mr_sample_requisition')->where('req_id', $order['id'])->update($orderData);
                    if(!$reqData){
                        DB::rollback();
                        $data['message'] = 'Unable to update requisition';
                        return $data;
                    }
                }

                DB::commit();
                $data['message'] = "Requisition Successfully Updated";
                return $data;
            }
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
        
    }

    // old Sample Requisition save
    public function requisitionSave(Request $req){
        // dd($req->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            /*$req_no = DB::table("mr_sample_requisition")->where('req_no', 'like', '%'.date('ym').'%')->count() + 1;
            $code = date('ym');
            if($req_no < 100){
                $code = $code.'0'.$req_no;
            } else if($req_no < 10){
                $code = $code.'00'.$req_no;
            }*/
            $prefix = 'SMP-' . date('ym'); // e.g. SMP-2512

            // start position of numeric suffix in req_no (1-based for SQL SUBSTRING)
            $startPos = strlen($prefix) + 1;

            // get the maximum numeric suffix (as integer) for rows that start with prefix
            $maxSerial = DB::table('mr_sample_requisition')
                ->where('req_no', 'like', $prefix . '%')
                ->selectRaw("MAX(CAST(SUBSTRING(req_no, {$startPos}) AS UNSIGNED)) as max_serial")
                ->value('max_serial');

            $maxSerial = (int) ($maxSerial ?: 0);

            // compute next serial
            $nextSerial = $maxSerial + 1;

            // decide padding length: keep same length as previous numeric part if exists, otherwise default to 3
            $padding = $maxSerial > 0 ? strlen((string) $maxSerial) : 3;

            // build candidate req_no
            $newReqNo = $prefix . str_pad($nextSerial, $padding, '0', STR_PAD_LEFT);

            // ensure uniqueness (in case of race or odd existing values)
            while (DB::table('mr_sample_requisition')->where('req_no', $newReqNo)->exists()) {
                $nextSerial++;
                $newReqNo = $prefix . str_pad($nextSerial, $padding, '0', STR_PAD_LEFT);
            }

            $insertBom = [];
            if($req->with_new_order){
                //create new order first
                $orders = $req->new_orders;
                // dd($orders);
                $res_info = DB::table('mr_capacity_reservation')->where('b_id', $req['buyer_id'])->first();
                $buyer_info = DB::table('mr_buyer')->where('b_id', $req['buyer_id'])->first();
                $od_code = date('ym').$buyer_info->b_shortname;
                $buyer_order_count = DB::table('mr_order_entry')
                ->where('mr_buyer_b_id', $req['buyer_id'])
                ->where('order_code', 'like', '%'.$od_code.'%')
                ->count() + 1;
                if($buyer_order_count < 10){
                    $od_code = $od_code.'000'.$buyer_order_count;
                } else if($buyer_order_count < 100){
                    $od_code = $od_code.'00'.$buyer_order_count;
                } else if($buyer_order_count < 1000){
                    $od_code = $od_code.'0'.$buyer_order_count;
                }

                foreach($orders as $k => $order){
                    $brand_id = $se_id = $prd_type_id = $gmt_id = $stl_smv = $stl_no = "";
                    $stl_id = $order['style'];
                    if($stl_id){
                        $stlInfo = Style::where('stl_id', $stl_id)->first();
                        $stl_no = $stlInfo ? $stlInfo->stl_no : '';
                    }

                    if($order['new_stl'] == true && isset($order['new_style_no'])){
                        /*$new_stl = new Style;
                        $new_stl->stl_no = $order['new_style_no'];
                        $new_stl->mr_buyer_b_id = $req['buyer_id'];
                        $new_stl->stl_addedby = auth()->user()->id;
                        $new_stl->save();*/
                        $style = Style::firstOrCreate(
                            [
                                'stl_no'        => $order['new_style_no'],
                                'mr_buyer_b_id' => $req['buyer_id'],
                            ],
                            [
                                'stl_addedby'   => auth()->id(),
                            ]
                        );

                        $stl_id = $style->stl_id;
                        $stl_no = $style->stl_no;
                        
                    }
                    if($stl_id == null) {
                        DB::rollback();
                        $data['message'] = 'Style Not found!';
                        return $data;
                    }

                    $ex_ord_info = DB::table('mr_order_entry as moe')
                        ->join('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
                        ->join('mr_product_type as prod', 'prod.prd_type_id', 'stl.prd_type_id')
                        ->where('moe.order_code', $order['order_code'])
                        ->select(
                            'moe.*',
                            'stl.stl_no',
                            'stl.mr_brand_br_id as brand_id',
                            'prod.prd_type_name as item',
                            'stl.prd_type_id as prd_type_id',
                            'stl.gmt_id as gmt_id',
                            'stl.mr_season_se_id as se_id',
                            'stl.stl_smv as stl_smv'
                        )
                        ->first();
                    $se_id = isset($order['season']) ? $order['season'] : ($ex_ord_info->se_id??null);
                    if($ex_ord_info){
                        $brand_id = $ex_ord_info->brand_id;
                        // $se_id = $ex_ord_info->se_id;
                        // $stl_id = $ex_ord_info->mr_style_stl_id;
                        $prd_type_id = $ex_ord_info->prd_type_id;
                        $gmt_id = $ex_ord_info->gmt_id;
                        $stl_smv = $ex_ord_info->stl_smv;
                        // $stl_no = $ex_ord_info->stl_no;
                    }
                    
                    $orderData = [
                        'order_code'        => $od_code.$k,
                        'unit_id'           => $req['unit_id'],
                        'mr_buyer_b_id'     => $req['buyer_id'],
                        'order_qty'         => $order['qty'],
                        'order_month'       => date('m'),
                        'order_year'        => date('Y'),
                        'res_id'            => $res_info ? $res_info->id : 0,
                        'mr_brand_br_id'    => $brand_id,
                        'mr_season_se_id'   => $se_id??null,
                        'mr_style_stl_id'   => $stl_id,                        
                        'order_status'      => 'Active',
                        'product_no'        => 1,
                        'order_type'        => 2,
                        'parent_code'       => $order['order_code'],
                        'created_by'        => auth()->user()->id
                    ];
                    $orderDataInsert = DB::table('mr_order_entry')->insertGetId($orderData, 'order_id');
                    //DB::table('mr_order_entry')->insert($orderData);
                    if(!$orderDataInsert){
                        DB::rollback();
                        $data['message'] = 'Unable to create Order';
                        return $data;
                    }
                    if(isset($order['new_sample']) && $order['new_sample']){
                        $sample_id = DB::table('mr_sample_type')->insertGetId([
                            'sample_name' => $order['new_sample_name'],
                            'b_id' => $order['mr_buyer_b_id']??$req['buyer_id']
                        ]);
                        $order['sample_type_id'] = $sample_id;
                    }
                    $color = null;

                    if (isset($order['color'])) {

                        // always force into array
                        $colors = is_array($order['color']) ? $order['color'] : [$order['color']];

                        // convert each element to string
                        $colors = array_map('strval', $colors);

                        // encode
                        $color = json_encode($colors);
                    }
                    $sizeJson = collect($order['sizes'])->where('size_qty', '>', 0)->values();
                    $sizeForDb = '[]';
                    if ($sizeJson && $sizeJson->count() > 0) {
                        $sizeForDb = json_encode($sizeJson->toArray());
                    }
                    $orderData = [
                        "order_id"          => $orderDataInsert,
                        "order_code"        => $od_code.$k,
                        "buyer"             => $req['buyer_id'],
                        "style"             => $stl_id,
                        "style_code"        => $stl_no,
                        "brand"             => $brand_id,
                        "product_type"      => $prd_type_id,
                        "garment_type"      => $gmt_id,
                        "season"            => $se_id??null,
                        "quantity"          => $order['qty'],
                        "requisition_date"  => date("Y-m-d"),
                        "stl_smv"           => isset($order['smv']) ? $order['smv'] : '',
                        "hr_unit_id"        => $req['unit_id'],
                        "requisition_type"  => $req['requisition_type']??null,
                        "entry_user"        => auth()->user()->associate_id,
                        "sample_types"      => 2,
                        "tracking_status"   => 0,
                        "req_no"            => $newReqNo,
                        "parent_order_id"   => $order['ex_order_id'],
                        "new_order"         => 1,
                        "sample_type_id"    => isset($order['sample_type_id']) ? $order['sample_type_id'] : '',
                        "good_better"       => isset($order['good_better']) ? $order['good_better'] : '',
                        "color"             => $color,
                        "supplier"          => isset($order['supplier']) ? $order['supplier'] : '',
                        "artical"           => isset($order['article']) ? $order['article'] : '',
                        "fabric_content"    => isset($order['fabric_content']) ? $order['fabric_content'] : '',
                        "fa_code"           => isset($order['fa_code']) ? $order['fa_code'] : '',
                        "required_date"     => isset($order['required_date']) ? $order['required_date'] : '',
                        "wash"              => isset($order['wash']) ? json_encode($order['wash']) : '',
                        "size"              => $sizeForDb,
                        "remark"            => isset($order['remark']) ? $order['remark'] : '',
                        "log_history"       => SampleRequisition::LOG_HISTORY
                    ];
                    // dd($orderData);
                    $reqData = SampleRequisition::create($orderData);
                    if(!$reqData){
                        DB::rollback();
                        $data['message'] = 'Unable to create requisition';
                        return $data;
                    }
                    // requisition bom
                    $bomData = collect($order['bom_info'])->where('status', true)->values();
                    
                    foreach ($bomData as $key => $value) {
                        $bom = is_array($value) ? $value : (array) $value;
                        unset($bom['status']);
                        unset($bom['order_id']);
                        unset($bom['stl_id']);
                        unset($bom['selectedItem']);
                        $bom['requisition_id'] = $reqData->req_id;
                        $insertBom[] = $bom;
                    }
                }
            } else {
                $orders = $req->selected_orders;
                foreach($orders as $k => $order){
                    $sizeJson = collect($order['sizes'])->where('size_qty', '>', 0)->values();
                    if($order['new_stl']){
                        DB::table('mr_style')->where('stl_id', $order['mr_style_stl_id'])->update([
                            'stl_no' => $order['stl_no']
                        ]);
                    }
                    if($order['new_sample']){
                        $sample_id = DB::table('mr_sample_type')->insertGetId([
                            'sample_name' => $order['new_sample_name'],
                            'b_id' => $order['mr_buyer_b_id']??$req['buyer_id']
                        ]);
                        $order['sample_type_id'] = $sample_id;
                    }
                    $color = null;

                    if (isset($order['color'])) {

                        // always force into array
                        $colors = is_array($order['color']) ? $order['color'] : [$order['color']];

                        // convert each element to string
                        $colors = array_map('strval', $colors);

                        // encode
                        $color = json_encode($colors);
                    }
                    $sizeForDb = '[]';
                    if ($sizeJson && $sizeJson->count() > 0) {
                        $sizeForDb = json_encode($sizeJson->toArray());
                    }
                    $orderData = [
                        "order_id"          => isset($order['order_id']) ? $order['order_id'] : '',
                        "parent_order_id"   => isset($order['order_id']) ? $order['order_id'] : '',
                        "order_code"        => isset($order['order_code']) ? $order['order_code'] : '',
                        "buyer"             => isset($order['mr_buyer_b_id']) ? $order['mr_buyer_b_id'] : ($req['buyer_id']??''),
                        "style"             => isset($order['mr_style_stl_id']) ? $order['mr_style_stl_id'] : '',
                        "style_code"        => isset($order['stl_no']) ? $order['stl_no'] : '',
                        "brand"             => isset($order['mr_brand_br_id']) ? $order['mr_brand_br_id'] : '',
                        "product_type"      => isset($order['prd_type_id']) ? $order['prd_type_id'] : '',
                        "garment_type"      => isset($order['gmt_id']) ? $order['gmt_id'] : '',
                        "season"            => isset($order['season']) ? $order['season'] : '',
                        "quantity"          => isset($order['qty']) ? $order['qty'] : '',
                        "requisition_date"  => date("Y-m-d"),
                        "stl_smv"           => isset($order['smv']) ? $order['smv'] : '',
                        "hr_unit_id"        => isset($req['unit_id']) ? $req['unit_id'] : '',
                        "entry_user"        => auth()->user()->associate_id,
                        "sample_types"      => isset($order['order_type']) ? $order['order_type'] : '',
                        "sample_type_id"    => isset($order['sample_type_id']) ? $order['sample_type_id'] : '',
                        "good_better"       => isset($order['good_better']) ? $order['good_better'] : '',
                        "color"             => $color,
                        "supplier"          => isset($order['supplier']) ? $order['supplier'] : '',
                        "artical"           => isset($order['article']) ? $order['article'] : '',
                        "fabric_content"    => isset($order['fabric_content']) ? $order['fabric_content'] : '',
                        "fa_code"           => isset($order['fa_code']) ? $order['fa_code'] : '',
                        "required_date"     => isset($order['required_date']) ? $order['required_date'] : '',
                        "wash"              => isset($order['wash']) ? json_encode($order['wash']) : '',
                        "size"              => $sizeForDb,
                        "req_no"            => $newReqNo,
                        "remark"            => isset($order['remark']) ? $order['remark'] : '',
                        "tracking_status"   => 0,
                        "requisition_type"  => $req['requisition_type']??null,
                        "log_history"       => SampleRequisition::LOG_HISTORY,
                    ];
                    // dd($orderData);
                    $reqData = SampleRequisition::create($orderData);

                    if(!$reqData){
                        DB::rollback();
                        $data['message'] = 'Unable to create requisition';
                        return $data;
                    }
                    // requisition bom
                    $bomData = collect($order['bom_info'])->where('status', true)->values();
                    
                    foreach ($bomData as $key => $value) {
                        $bom = is_array($value) ? $value : (array) $value;
                        unset($bom['status']);
                        unset($bom['order_id']);
                        unset($bom['selectedItem']);
                        $bom['requisition_id'] = $reqData->req_id;
                        $insertBom[] = $bom;
                    }
                }
            }
            // dd($insertBom);
            // if bom item
            if(count($insertBom) > 0){
                $chunk = collect($insertBom)->chunk(70);
                foreach ($chunk as $key => $n) {        
                    DB::table('mr_sample_requisition_bom')->insertOrIgnore(collect($n)->toArray());
                }
            }
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = "Requisition Successfully Saved";
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    // new Sample Requisition save
    public function sampleSave(Request $req){
        $data['status']  = 'error';
        $validator = Validator::make($req->all(), [
            'requisition_date' => 'required|date',
        ],[
            'requisition_date.required' => 'SRF Date is required',
            'requisition_date.date'     => 'SRF Date must be a valid date',
        ]);
        if ($validator->fails()) {
            $data['message'] = $validator->errors()->first();
            return response()->json($data, 422);
        }
        // dd(json_decode($req->sample_data, true));
        DB::beginTransaction();
        try {
            $sampleData = json_decode($req->sample_data, true);
            // dd($sampleData);
            $techpacks  = $req->file('techpacks', []);
            $requisition_date = $req->requisition_date??date('Y-m-d');
            if($requisition_date == null) {
                $requisition_date = date('Y-m-d');
            }

            if(isset($req->form) && $req->form == 'edit') {
                $newReqNo = $req->req_no;
            } else {
                $prefix = 'SMP-'. $req->buyer_id.'-'. date('ym');

                // start position of numeric suffix in req_no (1-based for SQL SUBSTRING)
                $startPos = strlen($prefix) + 1;

                // get the maximum numeric suffix (as integer) for rows that start with prefix
                $maxSerial = DB::table('mr_sample_requisition')
                    ->where('req_no', 'like', $prefix . '%')
                    ->selectRaw("MAX(CAST(SUBSTRING(req_no, {$startPos}) AS UNSIGNED)) as max_serial")
                    ->value('max_serial');

                $maxSerial = (int) ($maxSerial ?: 0);

                // compute next serial
                $nextSerial = $maxSerial + 1;

                // decide padding length: keep same length as previous numeric part if exists, otherwise default to 3
                $padding = $maxSerial > 0 ? strlen((string) $maxSerial) : 3;

                // build candidate req_no
                $newReqNo = $prefix . str_pad($nextSerial, $padding, '0', STR_PAD_LEFT);

                // ensure uniqueness (in case of race or odd existing values)
                while (DB::table('mr_sample_requisition')->where('req_no', $newReqNo)->exists()) {
                    $nextSerial++;
                    $newReqNo = $prefix . str_pad($nextSerial, $padding, '0', STR_PAD_LEFT);
                }
            }

            // order create info
            $checkNewOrder = collect($sampleData)->where('order_category', 'new')->count();
            // dd($checkNewOrder);
            $ex_ord_info = [];
            if($checkNewOrder > 0) {
                $res_info = DB::table('mr_capacity_reservation')->select('id')->where('b_id', $req['buyer_id'])->first();
                $buyer_info = DB::table('mr_buyer')->select('b_shortname')->where('b_id', $req['buyer_id'])->first();
                $od_code = date('ym').$buyer_info->b_shortname;
                /*$brandId = DB::table('mr_brand')->where('b_id', $req['buyer_id'])->pluck('br_id')->first()??null;
                if($brandId ==  null) {
                    $data['message'] = $buyer_info->b_shortname. ' buyer brand not found, please create a brand then save';
                    return response()->json($data, 422);
                }*/
                $buyer_order_count = DB::table('mr_order_entry')
                    ->where('mr_buyer_b_id', $req['buyer_id'])
                    ->where('order_code', 'like', '%'.$od_code.'%')
                    ->where('order_type', 2)
                    ->count() + 1;

                if($buyer_order_count < 10){
                    $od_code = $od_code.'000'.$buyer_order_count;
                } else if($buyer_order_count < 100){
                    $od_code = $od_code.'00'.$buyer_order_count;
                } else if($buyer_order_count < 1000){
                    $od_code = $od_code.'0'.$buyer_order_count;
                }

                $newOrderCode = collect($sampleData)->where('order_category', 'new')->pluck('order_code')->unique()->filter()->values();
                if(count($newOrderCode) > 0) {
                    $ex_ord_info = DB::table('mr_order_entry as moe')
                        ->join('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
                        ->whereIn('moe.order_code', $newOrderCode)
                        ->select(
                            'moe.order_id', 'moe.order_code',
                            'stl.stl_no',
                            'stl.mr_brand_br_id as brand_id',
                            'stl.prd_type_id as prd_type_id',
                            'stl.gmt_id as gmt_id',
                        )
                        ->get()
                        ->keyBy('order_code');
                }
                // dd($ex_ord_info);
            }
            $getDBbomIds = [];
            // delete update form if remove
            if(isset($req->form) && $req->form == 'edit') {
                $getDBreq = DB::table('mr_sample_requisition')
                    ->where('req_no', $req->req_no)
                    ->pluck('req_id')
                    ->unique();
                // all bom id
                $getDBbomIds = DB::table('mr_sample_requisition_bom')
                    ->select('id', 'requisition_id')
                    ->whereIn('requisition_id', $getDBreq)
                    ->get()
                    ->groupBy('requisition_id')->map(function($q){
                        return collect($q)->pluck('id')->values();
                    });

                $getExisReqId = collect($sampleData)->pluck('req_id')->unique()->filter()->values();
                $deleteReqIds = array_diff($getDBreq->toArray(), $getExisReqId->toArray());
                if(count($deleteReqIds) > 0) {
                    // delete stage
                    DB::table('mr_sample_requisition_stage')
                        ->whereIn('requisition_id', $deleteReqIds)
                        ->delete();
                    // delete bom
                    DB::table('mr_sample_requisition_bom')
                        ->whereIn('requisition_id', $deleteReqIds)
                        ->delete();
                    // delete requisition
                    DB::table('mr_sample_requisition')
                    ->whereIn('req_id', $deleteReqIds)
                    ->delete();
                }
            }
            // dd("HI");
            $year  = date('Y');
            $month = date('m');
            $insertBom = [];
            $updateBom = [];
            $updateReq = [];
            foreach ($sampleData as $key => $row) {
                // check new style
                if(isset($row['new_stl']) && $row['new_stl']) {
                    $gender = $row['gender']??null;
                    if($gender == null && isset($row['gender_new']) && $row['gender_new'] != null) {
                        $gender = $row['gender_new'];
                    }
                    $style = Style::firstOrCreate(
                        [
                            'stl_no'        => $row['new_style_no'],
                            'mr_buyer_b_id' => $req['buyer_id'],
                        ],
                        [
                            'prd_type_id'   => $row['prd_type_id']??10, // 10 = overall
                            'gender'        => $gender,
                            'stl_addedby'   => auth()->id(),
                            'ie_unit_id'    => $req['unit_id'] == 10?1:$req['unit_id']
                        ]
                    );

                    $stl_id = $style->stl_id;
                    $stl_no = $style->stl_no;
                    /*$stl_id = 1;
                    $stl_no = null;*/
                } else {
                    if(!is_array($row['style'])) {
                        $row['style'] = (array)$row['style'];
                    }
                    $stl_id = $row['style']['stl_id'];
                    $stl_no = $row['style']['stl_no']??null;
                }
                $prdTypeId = $row['prd_type_id']??null;
                // order category
                if(isset($row['order_category']) && $row['order_category'] == 'new') {
                    $sinOrd = $ex_ord_info[$row['order_code']]??null;
                    $brandId = $sinOrd->brand_id??$row['brand'];
                    if($prdTypeId == null) {
                        $prdTypeId = $sinOrd->prd_type_id;
                    }
                    $gmtId = $sinOrd->gmt_id??null;
                    $createOrderCode = $od_code.$key;
                    $orderData = [
                        'order_code'        => $createOrderCode,
                        'unit_id'           => $req['unit_id'],
                        'mr_buyer_b_id'     => $req['buyer_id'],
                        'order_qty'         => $row['qty'],
                        'order_month'       => date('m'),
                        'order_year'        => date('Y'),
                        'res_id'            => $res_info ? $res_info->id : 0,
                        'mr_brand_br_id'    => $row['brand'],
                        'mr_season_se_id'   => $row['season']??null,
                        'mr_style_stl_id'   => $stl_id,                        
                        'order_status'      => 'Active',
                        'product_no'        => 1,
                        'order_type'        => 2,
                        'parent_code'       => $row['order_code'],
                        'created_by'        => auth()->user()->id
                    ];
                    $row['order_code'] = $createOrderCode;
                    $orderId = DB::table('mr_order_entry')->insertGetId($orderData, 'order_id');
                    $orderType = 2;
                } else {
                    $orderId = $row['order_id'];
                    if(isset($row['req_id']) && $row['req_id'] != null) {
                        $orderType = $row['order_type']??$row['sample_types'];
                        $brandId = $row['mr_brand_br_id']??$row['brand'];
                        $prdTypeId = $row['prd_type_id']??$row['product_type'];
                        $gmtId = $row['gmt_id']??$row['garment_type'];
                    } else {
                        $orderType = $row['order_type']??2;
                        $brandId = $row['mr_brand_br_id']??null;
                        $prdTypeId = $row['prd_type_id']??null;
                        $gmtId = $row['gmt_id']??null;
                    }
                }
                
                // if new sample
                if(isset($row['new_sample']) && $row['new_sample']){
                    $sample = SampleType::updateOrCreate(
                        [
                            'sample_name' => $row['new_sample_name'],
                            'b_id'        => $row['mr_buyer_b_id'] ?? $req['buyer_id'],
                        ],
                        [
                            'status' => 2
                        ]
                    );

                    $row['sample_type_id'] = $sample->sample_id;
                }
                // color
                $color = null;

                if (isset($row['color'])) {
                    // always force into array
                    $colors = is_array($row['color']) ? $row['color'] : [$row['color']];

                    // convert each element to string
                    $colors = array_map('strval', $colors);

                    // encode
                    $color = json_encode($colors);
                }
                $sizeJson = collect($row['sizes'])->where('size_qty', '>', 0)->values();
                $sizeForDb = '[]';
                if ($sizeJson && $sizeJson->count() > 0) {
                    $sizeForDb = json_encode($sizeJson->toArray());
                }
                $fabricContent = $row['fabric_content']??null;
                if($fabricContent != null) {
                    $fabricContent = str_replace(["'", '"', ","], "", $fabricContent);
                }
                $stl_no = $stl_no??null;
                if($stl_no != null) {
                    $stl_no = str_replace(["'", '"', ","], "", $stl_no);
                }
                // wash info
                $washInfo = null;

                if (!empty($row['wash']) && is_array($row['wash'])) {

                    $cleanWash = array_map(function ($item) {

                        // Format 1: object/array with wash_name
                        if (is_array($item) && isset($item['wash_name'])) {
                            $item['wash_name'] = str_replace(["'", '"', ","], "", $item['wash_name']);
                            return $item;
                        }

                        // Format 2: simple string
                        if (is_string($item)) {
                            return str_replace(["'", '"', ","], "", $item);
                        }

                        return $item;

                    }, $row['wash']);

                    $washInfo = json_encode($cleanWash);
                }
                if(!empty($row['existing_order_id'])) {
                    $orderId = $row['existing_order_id']??$orderId;
                    $row['order_code'] = $row['existing_order_code']??$row['order_code'];
                }
                $parentOrdId = $row['order']['order_id']
                    ?? $row['order_id']
                    ?? null;
                    
                // create sample
                $orderData = [
                    "order_id"          => $orderId??null,
                    "parent_order_id"   => $parentOrdId,
                    "order_code"        => $row['order_code']??null,
                    "style"             => $stl_id??null,
                    "style_code"        => $stl_no??null,
                    "brand"             => $row['brand']??null,
                    "product_type"      => $prdTypeId,
                    "garment_type"      => $gmtId,
                    "season"            => $row['season']??null,
                    "quantity"          => $row['qty']??null,
                    "stl_smv"           => $row['smv']??null,
                    "hr_unit_id"        => $req['unit_id']??null,
                    "sample_types"      => $orderType??null,
                    "sample_type_id"    => $row['sample_type_id']??null,
                    "good_better"       => $row['good_better']??null,
                    "color"             => $color,
                    "supplier"          => $row['supplier']??null,
                    "artical"           => $row['article']??null,
                    "fabric_content"    => $fabricContent,
                    "fa_code"           => $row['fa_code']??null,
                    "required_date"     => $row['required_date']??null,
                    "wash"              => $washInfo,
                    "size"              => $sizeForDb,
                    "req_no"            => $newReqNo,
                    "remark"            => $row['remark']??null,
                    "pcd"               => $row['pcd']??null,
                    "requisition_type"  => $req['requisition_type']??null,
                    "requisition_date"  => $requisition_date,
                ];
                // dd($orderData);
                if(isset($row['req_id']) && $row['req_id'] != null) {
                    // update
                    $reqId = $row['req_id'];
                    $updateReq[] = [
                        'data' => $orderData,
                        'keyval' => $row['req_id']
                    ];
                } else {
                    $orderData['tracking_status'] = 0;
                    $orderData["entry_user"] = auth()->user()->associate_id;
                    // $orderData["requisition_date"] = $requisition_date;
                    $orderData["buyer"] = isset($row['mr_buyer_b_id']) ? $row['mr_buyer_b_id'] : ($req['buyer_id']??'');
                    $orderData["log_history"] = SampleRequisition::LOG_HISTORY;
                    $reqData = SampleRequisition::create($orderData);
                    $reqId = $reqData->req_id;
                    if(!$reqData){
                        DB::rollback();
                        $data['message'] = 'Unable to create requisition';
                        return $data;
                    }
                }

                // requisition bom
                if(isset($row['bom_info'])) {
                    $bomData = collect($row['bom_info'])->where('status', true)->values();
                    // delete
                    if(isset($row['req_id']) && $row['req_id'] != null) {
                        $dbBomIds = $getDBbomIds[$row['req_id']]??null;
                        if($dbBomIds != null) {
                            $bomDataIds = $bomData->pluck('id')->filter()->values();
                            $deleteBomIds = array_diff($bomDataIds->toArray(), $dbBomIds->toArray());
                            if(count($deleteBomIds) > 0) {
                                DB::table('mr_sample_requisition_bom')
                                    ->whereIn('id', $deleteBomIds)
                                    ->delete();
                            }
                        }
                    }
                    foreach ($bomData as $value) {
                        $bom = is_array($value) ? $value : (array) $value;
                        if(isset($bom['id']) && isset($row['req_id']) && $bom['id'] != null && $reqId == $row['req_id']) {
                            // update bom
                            $updateBom[] = [
                                'data' => [
                                    'in_house_status' => $bom['in_house_status'],
                                    'hand_over_date' => $bom['hand_over_date'],
                                    'item_description' => str_replace(["'", '"', ","], "", $bom['item_description']),
                                ],
                                'keyval' => $bom['id']
                            ];
                        } else {
                            unset($bom['status']);
                            unset($bom['order_id']);
                            unset($bom['selectedItem']);
                            unset($bom['id']);
                            $bom['requisition_id'] = $reqId;
                            $insertBom[] = $bom;
                        }
                        
                    }
                }
                // ===============================
                // TECHPACK FILE SAVE (CORE FIX)
                // ===============================
                $techpackFile = null;

                // Existing row
                if (!empty($row['req_id']) && isset($techpacks[$row['req_id']])) {
                    $techpackFile = $techpacks[$row['req_id']];
                }

                // New row
                elseif (isset($techpacks["new_{$key}"])) {
                    $techpackFile = $techpacks["new_{$key}"];
                }

                if ($techpackFile) {

                    // delete old file if exists
                    $old = DB::table('mr_sample_requisition')
                        ->where('req_id', $reqId)
                        ->value('techpack');

                    $relativeDir = "assets/files/sample/techpack/{$year}/{$month}";
                    $absoluteDir = public_path($relativeDir);

                    // create directory if not exists
                    if (!is_dir($absoluteDir)) {
                        mkdir($absoluteDir, 0755, true);
                    }

                    // delete old file if exists
                    if (!empty($old)) {
                        $oldPath = public_path($old);
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }

                    // generate filename
                    $filename = uniqid('techpack_') . '.' . $techpackFile->getClientOriginalExtension();

                    // move file
                    $techpackFile->move($absoluteDir, $filename);

                    // final path to save in DB
                    $path = $relativeDir . '/' . $filename;

                    DB::table('mr_sample_requisition')
                        ->where('req_id', $reqId)
                        ->update([
                            'techpack' => $path
                        ]);
                }
            }

            // dd($updateReq, $insertBom, $updateBom);

            // if bom item
            if(count($insertBom) > 0) {
                $chunk = collect($insertBom)->chunk(70);
                foreach ($chunk as $key => $n) {        
                    DB::table('mr_sample_requisition_bom')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // update bom
            if(count($updateBom) > 0){
                $chunked = array_chunk($updateBom, 70);
                foreach ($chunked as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mr_sample_requisition_bom')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }

            // update req
            if(count($updateReq) > 0){
                $chunked = array_chunk($updateReq, 70);
                foreach ($chunked as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mr_sample_requisition')
                        ->whereKey('req_id')
                        ->bulkup($update);
                    }
                }
            }
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = "Requisition Successfully Saved";
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function sampleSplit(Request $req){
        $data['status']  = 'error';
        $validator = Validator::make($req->all(), [
            'requisition_date' => 'required|date',
        ],[
            'requisition_date.required' => 'SRF Date is required',
            'requisition_date.date'     => 'SRF Date must be a valid date',
        ]);
        if ($validator->fails()) {
            $data['message'] = $validator->errors()->first();
            return response()->json($data, 422);
        }
        // dd($req->all(),json_decode($req->sample_data, true));
        DB::beginTransaction();
        try {
            $sampleData = json_decode($req->sample_data, true);
            $techpacks  = $req->file('techpacks', []);
            $requisition_date = $req->requisition_date??date('Y-m-d');
            if($requisition_date == null) {
                $requisition_date = date('Y-m-d');
            }
           
            $prefix = 'SMP-'. $req->buyer_id.'-'. date('ym');

            // start position of numeric suffix in req_no (1-based for SQL SUBSTRING)
            $startPos = strlen($prefix) + 1;

            // get the maximum numeric suffix (as integer) for rows that start with prefix
            $maxSerial = DB::table('mr_sample_requisition')
                ->where('req_no', 'like', $prefix . '%')
                ->selectRaw("MAX(CAST(SUBSTRING(req_no, {$startPos}) AS UNSIGNED)) as max_serial")
                ->value('max_serial');

            $maxSerial = (int) ($maxSerial ?: 0);

            // compute next serial
            $nextSerial = $maxSerial + 1;

            // decide padding length: keep same length as previous numeric part if exists, otherwise default to 3
            $padding = $maxSerial > 0 ? strlen((string) $maxSerial) : 3;

            // build candidate req_no
            $newReqNo = $prefix . str_pad($nextSerial, $padding, '0', STR_PAD_LEFT);

            // ensure uniqueness (in case of race or odd existing values)
            while (DB::table('mr_sample_requisition')->where('req_no', $newReqNo)->exists()) {
                $nextSerial++;
                $newReqNo = $prefix . str_pad($nextSerial, $padding, '0', STR_PAD_LEFT);
            }
            
  
            // order create info
            $checkNewOrder = collect($sampleData)->where('order_category', 'new')->count();
            // dd($checkNewOrder);
            $ex_ord_info = [];
            if($checkNewOrder > 0) {
                $res_info = DB::table('mr_capacity_reservation')->select('id')->where('b_id', $req['buyer_id'])->first();
                $buyer_info = DB::table('mr_buyer')->select('b_shortname')->where('b_id', $req['buyer_id'])->first();
                $od_code = date('ym').$buyer_info->b_shortname;
                $brandId = DB::table('mr_brand')->where('b_id', $req['buyer_id'])->pluck('br_id')->first()??null;
                if($brandId ==  null) {
                    $data['message'] = $buyer_info->b_shortname. ' buyer brand not found, please create a brand then save';
                    return response()->json($data, 422);
                }
                $buyer_order_count = DB::table('mr_order_entry')
                    ->where('mr_buyer_b_id', $req['buyer_id'])
                    ->where('order_code', 'like', '%'.$od_code.'%')
                    ->where('order_type', 2)
                    ->count() + 1;

                if($buyer_order_count < 10){
                    $od_code = $od_code.'000'.$buyer_order_count;
                } else if($buyer_order_count < 100){
                    $od_code = $od_code.'00'.$buyer_order_count;
                } else if($buyer_order_count < 1000){
                    $od_code = $od_code.'0'.$buyer_order_count;
                }

                $newOrderCode = collect($sampleData)->where('order_category', 'new')->pluck('order_code')->unique()->filter()->values();
                if(count($newOrderCode) > 0) {
                    $ex_ord_info = DB::table('mr_order_entry as moe')
                        ->join('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
                        ->whereIn('moe.order_code', $newOrderCode)
                        ->select(
                            'moe.order_id', 'moe.order_code',
                            'stl.stl_no',
                            'stl.mr_brand_br_id as brand_id',
                            'stl.prd_type_id as prd_type_id',
                            'stl.gmt_id as gmt_id',
                        )
                        ->get()
                        ->keyBy('order_code');
                }
                // dd($ex_ord_info);
            }
            $getDBbomIds = [];
            // delete update form if remove
            // if(isset($req->form) && $req->form == 'edit') {
            //     $getDBreq = DB::table('mr_sample_requisition')
            //         ->where('req_no', $req->req_no)
            //         ->pluck('req_id')
            //         ->unique();
            //     // all bom id
            //     $getDBbomIds = DB::table('mr_sample_requisition_bom')
            //         ->select('id', 'requisition_id')
            //         ->whereIn('requisition_id', $getDBreq)
            //         ->get()
            //         ->groupBy('requisition_id')->map(function($q){
            //             return collect($q)->pluck('id')->values();
            //         });

            //     $getExisReqId = collect($sampleData)->pluck('req_id')->unique()->filter()->values();
            //     $deleteReqIds = array_diff($getDBreq->toArray(), $getExisReqId->toArray());
            //     if(count($deleteReqIds) > 0) {
            //         // delete stage
            //         DB::table('mr_sample_requisition_stage')
            //             ->whereIn('requisition_id', $deleteReqIds)
            //             ->delete();
            //         // delete bom
            //         DB::table('mr_sample_requisition_bom')
            //             ->whereIn('requisition_id', $deleteReqIds)
            //             ->delete();
            //         // delete requisition
            //         DB::table('mr_sample_requisition')
            //         ->whereIn('req_id', $deleteReqIds)
            //         ->delete();
            //     }
            // }
            // dd("HI");
            $year  = date('Y');
            $month = date('m');
            $insertBom = [];
            $updateBom = [];
            $updateReq = [];
            foreach ($sampleData as $key => $row) {
                // check new style
                if(isset($row['new_stl']) && $row['new_stl']) {
                    $gender = $row['gender']??null;
                    if($gender == null && isset($row['gender_new']) && $row['gender_new'] != null) {
                        $gender = $row['gender_new'];
                    }
                    $style = Style::firstOrCreate(
                        [
                            'stl_no'        => $row['new_style_no'],
                            'mr_buyer_b_id' => $req['buyer_id'],
                        ],
                        [
                            'prd_type_id'   => $row['prd_type_id']??10, // 10 = overall
                            'gender'        => $gender,
                            'stl_addedby'   => auth()->id(),
                            'ie_unit_id'    => $req['unit_id'] == 10?1:$req['unit_id']
                        ]
                    );

                    $stl_id = $style->stl_id;
                    $stl_no = $style->stl_no;
                    /*$stl_id = 1;
                    $stl_no = null;*/
                } else {
                    if(!is_array($row['style'])) {
                        $row['style'] = (array)$row['style'];
                    }
                    $stl_id = $row['style']['stl_id'];
                    $stl_no = $row['style']['stl_no']??null;
                }
                $prdTypeId = $row['prd_type_id']??null;
                // order category
                if(isset($row['order_category']) && $row['order_category'] == 'new') {
                    $sinOrd = $ex_ord_info[$row['order_code']]??null;
                    $brandId = $sinOrd->brand_id??$brandId;
                    if($prdTypeId == null) {
                        $prdTypeId = $sinOrd->prd_type_id;
                    }
                    $gmtId = $sinOrd->gmt_id??null;
                    $createOrderCode = $od_code.$key;
                    $orderData = [
                        'order_code'        => $createOrderCode,
                        'unit_id'           => $req['unit_id'],
                        'mr_buyer_b_id'     => $req['buyer_id'],
                        'order_qty'         => $row['qty'],
                        'order_month'       => date('m'),
                        'order_year'        => date('Y'),
                        'res_id'            => $res_info ? $res_info->id : 0,
                        'mr_brand_br_id'    => $brandId,
                        'mr_season_se_id'   => $row['season']??null,
                        'mr_style_stl_id'   => $stl_id,                        
                        'order_status'      => 'Active',
                        'product_no'        => 1,
                        'order_type'        => 2,
                        'parent_code'       => $row['order_code'],
                        'created_by'        => auth()->user()->id
                    ];
                    $row['order_code'] = $createOrderCode;
                    $orderId = DB::table('mr_order_entry')->insertGetId($orderData, 'order_id');
                    $orderType = 2;
                } else {
                    $orderId = $row['order_id'];
                    if(isset($row['req_id']) && $row['req_id'] != null) {
                        $orderType = $row['order_type']??$row['sample_types'];
                        $brandId = $row['mr_brand_br_id']??$row['brand'];
                        $prdTypeId = $row['prd_type_id']??$row['product_type'];
                        $gmtId = $row['gmt_id']??$row['garment_type'];
                    } else {
                        $orderType = $row['order_type']??2;
                        $brandId = $row['mr_brand_br_id']??null;
                        $prdTypeId = $row['prd_type_id']??null;
                        $gmtId = $row['gmt_id']??null;
                    }
                }
                
                // if new sample
                if(isset($row['new_sample']) && $row['new_sample']){
                    $sample = SampleType::updateOrCreate(
                        [
                            'sample_name' => $row['new_sample_name'],
                            'b_id'        => $row['mr_buyer_b_id'] ?? $req['buyer_id'],
                        ],
                        [
                            'status' => 2
                        ]
                    );

                    $row['sample_type_id'] = $sample->sample_id;
                }
                // color
                $color = null;

                if (isset($row['color'])) {
                    // always force into array
                    $colors = is_array($row['color']) ? $row['color'] : [$row['color']];

                    // convert each element to string
                    $colors = array_map('strval', $colors);

                    // encode
                    $color = json_encode($colors);
                }
                $sizeJson = collect($row['sizes'])->where('size_qty', '>', 0)->values();
                $sizeForDb = '[]';
                if ($sizeJson && $sizeJson->count() > 0) {
                    $sizeForDb = json_encode($sizeJson->toArray());
                }
                $fabricContent = $row['fabric_content']??null;
                if($fabricContent != null) {
                    $fabricContent = str_replace(["'", '"', ","], "", $fabricContent);
                }
                $stl_no = $stl_no??null;
                if($stl_no != null) {
                    $stl_no = str_replace(["'", '"', ","], "", $stl_no);
                }
                // wash info
                $washInfo = null;

                if (!empty($row['wash']) && is_array($row['wash'])) {

                    $cleanWash = array_map(function ($item) {

                        // Format 1: object/array with wash_name
                        if (is_array($item) && isset($item['wash_name'])) {
                            $item['wash_name'] = str_replace(["'", '"', ","], "", $item['wash_name']);
                            return $item;
                        }

                        // Format 2: simple string
                        if (is_string($item)) {
                            return str_replace(["'", '"', ","], "", $item);
                        }

                        return $item;

                    }, $row['wash']);

                    $washInfo = json_encode($cleanWash);
                }

                // create sample
                $orderData = [
                    "order_id"          => $orderId??null,
                    "parent_order_id"   => $row['order_id']??null,
                    "order_code"        => $row['order_code']??null,
                    "style"             => $stl_id??null,
                    "style_code"        => $stl_no??null,
                    "brand"             => $brandId,
                    "product_type"      => $prdTypeId,
                    "garment_type"      => $gmtId,
                    "season"            => $row['season']??null,
                    "quantity"          => $row['qty']??null,
                    "stl_smv"           => $row['smv']??null,
                    "hr_unit_id"        => $req['unit_id']??null,
                    "sample_types"      => $orderType??null,
                    "sample_type_id"    => $row['sample_type_id']??null,
                    "good_better"       => $row['good_better']??null,
                    "color"             => $color,
                    "supplier"          => $row['supplier']??null,
                    "artical"           => $row['article']??null,
                    "fabric_content"    => $fabricContent,
                    "fa_code"           => $row['fa_code']??null,
                    "required_date"     => $row['required_date']??null,
                    "wash"              => $washInfo,
                    "size"              => $sizeForDb,
                    "req_no"            => $newReqNo,
                    "remark"            => $row['remark']??null,
                    "pcd"               => $row['pcd']??null,
                    "requisition_type"  => $req['requisition_type']??null,
                    "requisition_date"  => $requisition_date,
                ];
                // dd($orderData);
                if(isset($row['req_id']) && $row['req_id'] != null) {
                    // update
                    $reqId = $row['req_id'];
                    $reqData = SampleRequisition::findOrFail($reqId);
                    $oldSize = collect(json_decode($reqData->size))->keyBy('name') ?? [];
                    foreach (json_decode($sizeForDb) as $key => $size) {
                        if(isset($oldSize[$size->name]) && $size->size_qty > 0)
                        {
                            if($size->size_qty >= $oldSize[$size->name]->size_qty)
                            {
                                $oldSize[$size->name]->size_qty = 0;
                            }else{
                                $oldSize[$size->name]->size_qty -= $size->size_qty;
                            }
                             if($oldSize[$size->name]->size_qty == 0)
                            {
                                unset($oldSize[$size->name]);
                            }
                        }
                       
                    }

                    $updateReq[] = [
                        'data' => $oldSize,
                        'keyval' => $row['req_id'],
                        'status' => count($oldSize) > 0 ? 'update' : 'delete'
                    ];
                }
                
                $orderData['tracking_status'] = 0;
                $orderData["entry_user"] = auth()->user()->associate_id;
                // $orderData["requisition_date"] = $requisition_date;
                $orderData["buyer"] = isset($row['mr_buyer_b_id']) ? $row['mr_buyer_b_id'] : ($req['buyer_id']??'');
                $orderData["log_history"] = SampleRequisition::LOG_HISTORY;
                $reqData = SampleRequisition::create($orderData);
                $reqId = $reqData->req_id;
                if(!$reqData){
                    DB::rollback();
                    $data['message'] = 'Unable to create requisition';
                    return $data;
                }
                
                // requisition bom
                if(isset($row['bom_info'])) {
                    $bomData = collect($row['bom_info'])->where('status', true)->values();
                    // delete
                    // if(isset($row['req_id']) && $row['req_id'] != null) {
                    //     $dbBomIds = $getDBbomIds[$row['req_id']]??null;
                    //     if($dbBomIds != null) {
                    //         $bomDataIds = $bomData->pluck('id')->filter()->values();
                    //         $deleteBomIds = array_diff($bomDataIds->toArray(), $dbBomIds->toArray());
                    //         if(count($deleteBomIds) > 0) {
                    //             DB::table('mr_sample_requisition_bom')
                    //                 ->whereIn('id', $deleteBomIds)
                    //                 ->delete();
                    //         }
                    //     }
                    // }
                    foreach ($bomData as $value) {
                        $bom = is_array($value) ? $value : (array) $value;
                        // if(isset($bom['id']) && isset($row['req_id']) && $bom['id'] != null && $reqId == $row['req_id']) {
                        //     // update bom
                        //     $updateBom[] = [
                        //         'data' => [
                        //             'in_house_status' => $bom['in_house_status'],
                        //             'hand_over_date' => $bom['hand_over_date'],
                        //             'item_description' => str_replace(["'", '"', ","], "", $bom['item_description']),
                        //         ],
                        //         'keyval' => $bom['id']
                        //     ];
                        // } else {
                            unset($bom['status']);
                            unset($bom['order_id']);
                            unset($bom['selectedItem']);
                            unset($bom['id']);
                            $bom['requisition_id'] = $reqId;
                            $insertBom[] = $bom;
                        // }
                        
                    }
                }
                // ===============================
                // TECHPACK FILE SAVE (CORE FIX)
                // ===============================
                $techpackFile = null;
                if (isset($techpacks["new_{$key}"])) {
                    $techpackFile = $techpacks["new_{$key}"];
                }
                if ($techpackFile) {

                    // delete old file if exists
                    $old = DB::table('mr_sample_requisition')
                        ->where('req_id', $reqId)
                        ->value('techpack');

                    $relativeDir = "assets/files/sample/techpack/{$year}/{$month}";
                    $absoluteDir = public_path($relativeDir);

                    // create directory if not exists
                    if (!is_dir($absoluteDir)) {
                        mkdir($absoluteDir, 0755, true);
                    }

                    // delete old file if exists
                    if (!empty($old)) {
                        $oldPath = public_path($old);
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }

                    // generate filename
                    $filename = uniqid('techpack_') . '.' . $techpackFile->getClientOriginalExtension();

                    // move file
                    $techpackFile->move($absoluteDir, $filename);

                    // final path to save in DB
                    $path = $relativeDir . '/' . $filename;

                    DB::table('mr_sample_requisition')
                        ->where('req_id', $reqId)
                        ->update([
                            'techpack' => $path
                        ]);
                }
            }
    
            // dd($updateReq, $insertBom, $updateBom);

            // if bom item
            if(count($insertBom) > 0) {
                $chunk = collect($insertBom)->chunk(70);
                foreach ($chunk as $key => $n) {        
                    DB::table('mr_sample_requisition_bom')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // update bom
            if(count($updateBom) > 0){
                $chunked = array_chunk($updateBom, 70);
                foreach ($chunked as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mr_sample_requisition_bom')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }

            // update req
            if(count($updateReq) > 0){
                foreach ($updateReq as $key => $item) {
                    if($item['status'] == 'update')
                    {
                        SampleRequisition::findOrFail($item['keyval'])->update(['size' => json_encode($item['data'])]);
                    }elseif($item['status'] == 'delete')
                    {
                        SampleRequisition::where('req_id',$item['keyval'])->forceDelete();
                    }
                }
            }
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = "Requisition Successfully Saved";
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function getOrders(Request $req){
        $unitId = $req->unit_id;
        $units = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql',
        ];
        $unitName = $units[$unitId]??null;
        $orders = DB::table('mr_order_entry as moe')
            ->join('mr_buyer as br', 'br.b_id', 'moe.mr_buyer_b_id')
            ->join('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
            ->leftJoin('mr_product_type as prod', 'prod.prd_type_id', 'stl.prd_type_id')

            ->leftJoin(DB::raw('(
                SELECT 
                    sc.stl_id, 
                    GROUP_CONCAT(
                        CONCAT("{\"id\":", mc.clr_id, ",\"name\":\"", mc.clr_name, "\"}")
                        SEPARATOR ","
                    ) AS style_colors
                FROM mr_style_color AS sc
                JOIN mr_material_color AS mc ON mc.clr_id = sc.clr_id
                GROUP BY sc.stl_id
            ) as color_data'), 'color_data.stl_id', '=', 'moe.mr_style_stl_id')
            
            ->where('moe.order_type', 2)
            // ->where('moe.unit_id', $unitId)
            ->where('moe.mr_buyer_b_id', $req->buyer_id)
            ->where('moe.order_status', 'Active')
            ->select(
                'moe.*',
                'stl.stl_no',
                'stl.stl_description',
                'prod.prd_type_name as item',
                'stl.prd_type_id as prd_type_id',
                'stl.gmt_id as gmt_id',
                'stl.mr_season_se_id as se_id',
                'stl.gender',
                // 'stl.unit_wise_stl_smv',
                // DB::raw("JSON_UNQUOTE(JSON_EXTRACT(stl.unit_wise_stl_smv, '$.$unitName')) as smv"),
                DB::raw("
                    JSON_UNQUOTE(
                        JSON_EXTRACT(
                            stl.unit_wise_stl_smv,
                            CONCAT('$.', 
                                CASE moe.prod_unit
                                    WHEN 1 THEN 'mbm'
                                    WHEN 2 THEN 'ceil'
                                    WHEN 3 THEN 'aql'
                                END
                            )
                        )
                    ) as smv
                "),
                'br.b_shortname as buyer',
                DB::raw('CONCAT("[", color_data.style_colors, "]") as style_colors_json')
            )
            ->get();
        return $orders;
    }

    public function getOrderLists(Request $req){
        // dd($req->all());
        $data['type'] = 'error';
        try {
            $brandSearch = (isset($req->brand) && $req->brand != null)?$req->brand:null;
            $orderSearch = (isset($req->order_code) && $req->order_code != null)?$req->order_code:null;
            $styleSearch = (isset($req->style_no) && $req->style_no != null)?$req->style_no:null;
            $itemSearch = (isset($req->item) && $req->item != null)?$req->item:null;
            $alreadSelected = (isset($req->alreadyCheckIds) && $req->alreadyCheckIds != null)?$req->alreadyCheckIds:[];
            $query = DB::table('mr_order_entry as moe')
                ->select(
                    // 'moe.*',
                    'moe.order_id', 'moe.order_code', 'moe.unit_id', 'moe.mr_buyer_b_id', 'moe.mr_brand_br_id', 'moe.mr_season_se_id', 'moe.mr_style_stl_id', 'moe.order_qty', 'moe.order_type',
                    'stl.stl_no',
                    'stl.stl_description',
                    'prod.prd_type_name as item',
                    'stl.prd_type_id',
                    'stl.gmt_id as gmt_id',
                    'stl.mr_season_se_id as se_id',
                    'stl.gender',
                    'bra.br_name',
                    DB::raw("
                        JSON_UNQUOTE(
                            JSON_EXTRACT(
                                stl.unit_wise_stl_smv,
                                CONCAT('$.', 
                                    CASE moe.prod_unit
                                        WHEN 1 THEN 'mbm'
                                        WHEN 2 THEN 'ceil'
                                        WHEN 3 THEN 'aql'
                                    END
                                )
                            )
                        ) as smv
                    "),
                    'br.b_shortname as buyer',
                    DB::raw('CONCAT("[", color_data.style_colors, "]") as style_colors_json')
                )
                ->join('mr_buyer as br', 'br.b_id', 'moe.mr_buyer_b_id')
                ->join('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
                ->leftJoin('mr_product_type as prod', 'prod.prd_type_id', 'stl.prd_type_id')
                ->leftJoin('mr_brand as bra', 'moe.mr_brand_br_id', 'bra.br_id')
                ->leftJoin(DB::raw('(
                    SELECT 
                        sc.stl_id, 
                        GROUP_CONCAT(
                            CONCAT("{\"id\":", mc.clr_id, ",\"name\":\"", mc.clr_name, "\"}")
                            SEPARATOR ","
                        ) AS style_colors
                    FROM mr_style_color AS sc
                    JOIN mr_material_color AS mc ON mc.clr_id = sc.clr_id
                    GROUP BY sc.stl_id
                ) as color_data'), 'color_data.stl_id', '=', 'moe.mr_style_stl_id')
                ->where('moe.mr_buyer_b_id', $req->buyer_id)
                ->orderBy('moe.order_id', 'desc');
            if(isset($req->brand) && $req->brand != null) {
                $query->where('bra.br_name', 'like', '%'.$req->brand.'%');
            }
            if(isset($req->order_code) && $req->order_code != null) {
                $query->where('moe.order_code', 'like', '%'.$req->order_code.'%');
            }
            if(isset($req->style_no) && $req->style_no != null) {
                $query->where('stl.stl_no', 'like', '%'.$req->style_no.'%');
            }
            if(isset($req->item) && $req->item != null) {
                $query->where('prod.prd_type_name', 'like', '%'.$req->item.'%');
            }
            if($brandSearch == null && $orderSearch == null && $styleSearch == null && $itemSearch == null && count($alreadSelected) > 0) {
                $query->orWhereIn('moe.order_id', $alreadSelected);
            }
            /*if($brandSearch == null && $orderSearch == null && $styleSearch == null && $itemSearch == null) {
                $orders = $query->limit(50)->get();
            } else {
                $orders = $query->get();
            }*/
            $orders = $query->limit(50)->get();
            $orders = collect($orders)->map(function($q)use($alreadSelected){
                if(in_array($q->order_id, $alreadSelected)) {
                    $q->selected = true;
                }else{
                    $q->selected = false;
                }
                return $q;
            });
            $data['values'] = $orders;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    // all list of value
    public function insertForm()
    {
        // $qry = DB::table('mr_sample_requisition as sr')
        // ->whereNull('parent_order_id')
        // ->whereNotNull('order_id')
        // ->select('sr.order_id', 'sr.req_id')
        // ->get();
        // foreach($qry as $ftc){
        //     DB::table('mr_sample_requisition')->where('req_id', $ftc->req_id)->update([
        //         'parent_order_id' => $ftc->order_id
        //     ]);
        // }
        // return 3;
        $data['requisition_date'] = date('Y-m-d');
        $data["units"]  = collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                            ->whereIn('hr_unit_id', [1,2,3,10]);
        $data["colors"] = DB::table('mr_material_color')
                            ->select(
                                'clr_id as id',
                                DB::raw("CONCAT(clr_name, IF(clr_addt_name IS NOT NULL AND clr_addt_name != '', CONCAT(' ', clr_addt_name), '')) as name"),
                                'clr_addt_name as add_name'
                            )
                            ->whereNotNull('clr_name')
                            ->where('clr_name', '!=', '')
                            ->get();
        $data["buyers"] = DB::table('mr_buyer')
                            ->select('b_id as id', 'b_name as name', 'b_shortname as buyer_short_name')
                            ->whereIn(
                                "b_id", auth()->user()->buyer_permissions()
                            )
                            ->get();
        $data["seasons"]      = DB::table('mr_season')->select('se_id as id', 'se_name as name', 'b_id as buyer_id')->get();
        $data["suppliers"]    = DB::table('mr_supplier')->select('sup_id as id', 'sup_name as name')->where('status', 1)->orderBy('sup_name', 'asc')->get();
        $data["articles"]     = DB::table('mr_article')->select('id', 'art_name as name', 'mr_supplier_sup_id as supplier_id', 'composition', 'construction', DB::raw("CONCAT_WS(', ', composition, construction) as fabric_content"))->get();
        $data["items"]        = DB::table('mr_cat_item')
                                ->select('id', 'item_name')
                                ->get();
        $data["sample_types"] = DB::table('mr_sample_type')->where('status', 2)->select('sample_id as id', 'sample_name as name', 'b_id as buyer_id')->get();
        $data["buyerList"] = DB::table("mr_buyer")
            ->select("b_id", "b_shortname")
            ->get();
        $data["uomList"] = DB::table("uom")
            ->select("id", "measurement_name", "measurement_short_name")
            ->get();
        $data["prdType"] = DB::table("mr_product_type")
            ->where('status', 1)
            ->select("prd_type_id", "prd_type_name")
            ->get();
        $data["genders"] = gender_list();
        $items = collect([]);
        $this->pushItem($items, 0, 23, 'Shell', 1);
        $trimsItems = [
            26 => "Zipper",
            167 => "Thread",
            203 => "Button",
        ];
        // dd($trimsItems);
        foreach ($trimsItems as $key => $id) {
            $this->pushItem($items, 0, $key, $trimsItems[$key], 2);
        }
        $data['base_bom'] = $items;
        $unitIds = array_column($data["units"]->toArray(), 'hr_unit_id');
        
        $data['unit_id'] = '';
        $data['buyer_id'] = '';
        if(in_array(1, $unitIds)){
            $data['unit_id'] = '1';
            $data['buyer_id'] = '68';
        }elseif(in_array(2, $unitIds)){
            $data['unit_id'] = '2';
        }elseif(in_array(3, $unitIds)){
            $data['unit_id'] = '3';
        }elseif(in_array(8, $unitIds)){
            $data['unit_id'] = '8';
        }
        if($data['buyer_id'] == '') {
            $data['buyer_id'] = collect($data["buyers"])->pluck('id')->first()??'';
        }

        /*$data['sizes'] = DB::table('mr_product_size')
            ->select(DB::raw('MIN(id) as id'), 'mr_product_pallete_name as name')
            ->whereNotNull('mr_product_pallete_name')
            ->where('mr_product_pallete_name', '!=', '-')
            ->groupBy('mr_product_pallete_name')
            ->orderBy('mr_product_pallete_name', 'asc')
            ->get();*/
        $data['sizes'] = [];
        $data['form']  = 'create';
        return view("merch/sample/sample_requisition_new", compact('data'));

        /*$data["unit"] = collect(unit_by_id())
            ->pluck("hr_unit_name", "hr_unit_id")
            ->toArray();
        $data["buyer"] = collect(buyer_by_id())
            ->pluck("b_name", "b_id")
            ->toArray();
        $data["productType"] = collect(product_type_by_id())->pluck(
            "prd_type_name",
            "prd_type_id"
        );
        $data["machine"] = collect(special_machine_by_id())->pluck(
            "spmachine_name",
            "spmachine_id"
        );
        $data["garmentsType"] = collect(garment_type_by_id())->pluck(
            "gmt_name",
            "gmt_id"
        );
        $data["country"] = collect(country_by_id())->pluck(
            "cnt_name",
            "cnt_name"
        );
        $data["brand"] = collect(brand_by_id())->pluck("br_name", "br_id");
        $data["sampleType"] = collect(sample_type_by_id())->pluck(
            "sample_name",
            "sample_id"
        );

        $data["style"] = DB::table("mr_style")
            ->whereIn(
                "mr_buyer_b_id",
                auth()
                    ->user()
                    ->buyer_permissions()
            )
            ->pluck("stl_no", "stl_id")
            ->toArray();
        $data["season"] = DB::table("mr_season")
            ->pluck("se_name", "se_id")
            ->toArray();
        $data["supplier"] = collect(supplier_by_id())
            ->pluck("sup_name", "sup_id")
            ->toArray();

        $data["artical"] = DB::table("mr_article")
            ->pluck("art_name", "id")
            ->toArray();
        $data["sample_man"] = DB::table("hr_as_basic_info as spl")
            ->select("spl.as_name", "spl.associate_id")
            ->whereIn("spl.as_section_id", ["181", "131", "173"])
            ->pluck("as_name", "associate_id");

        return view("merch/sample/sample_requisition", $data);*/
    }

    // sample requisition list

    public function list(){
        $data["units"] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data["brands"] = collect(brand_by_id())->pluck('br_name', 'br_id');
        $data["buyers"] = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $data['sample_update_flag'] = auth()->user()->can("Update Sample");
        $data['sample_edit_flag'] = auth()->user()->can("Sample Edit");
        $data['sample_delete_flag'] = auth()->user()->can("Sample Delete");
        return view("merch.sample.sample_requisition_list_new", compact('data'));
    }

    //  sample requisition data table query
    public function editSampleReq($req_no)
    {
        $reqData = $this->getRequisitionDetails($req_no, 'req_no', 'edit');
        // dd($reqData);
        if(count($reqData) == 0) {
            toastr()->error('No record found');
            return back();
        }
        // dd($req_no);
        $data["sample_types"] = DB::table('mr_sample_type')
                                ->where('status', 2)->select('sample_id as id', 'sample_name as name', 'b_id as buyer_id')->get();
        $data["buyerList"]    = DB::table("mr_buyer")
                                    ->select("b_id", "b_shortname")
                                    ->get();
        $data["units"]        = collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                                ->whereIn('hr_unit_id', [1,2,3,10]);
        $data["colors"]       = DB::table('mr_material_color')
                                ->select(
                                    'clr_id as id',
                                    DB::raw("CONCAT(clr_name, IF(clr_addt_name IS NOT NULL AND clr_addt_name != '', CONCAT(' ', clr_addt_name), '')) as name"),
                                    'clr_addt_name as add_name'
                                )
                                ->whereNotNull('clr_name')
                                ->where('clr_name', '!=', '')
                                ->get();
        $data["buyers"]       = DB::table('mr_buyer')
                                ->select('b_id as id', 'b_name as name', 'b_shortname as buyer_short_name')
                                ->whereIn(
                                    "b_id", auth()->user()->buyer_permissions()
                                )
                                ->get();
        $data["seasons"]      = DB::table('mr_season')->select('se_id as id', 'se_name as name', 'b_id as buyer_id')->get();
        $data["suppliers"]    = DB::table('mr_supplier')->select('sup_id as id', 'sup_name as name')->where('status', 1)->orderBy('sup_name', 'asc')->get();
        $data["articles"]     = DB::table('mr_article')
                                ->select('id', 'art_name as name', 'mr_supplier_sup_id as supplier_id', 'composition', 'construction', DB::raw("CONCAT_WS(', ', composition, construction) as fabric_content"))->get();
        $data["items"]        = DB::table('mr_cat_item')
                                ->select('id', 'item_name')
                                ->get();
        $data["uomList"]      = DB::table("uom")
                                ->select("id", "measurement_name", "measurement_short_name")
                                ->get();
        $data["prdType"]      = DB::table("mr_product_type")
                                ->where('status', 1)
                                ->select("prd_type_id", "prd_type_name")
                                ->get();
        $data["genders"]      = gender_list();
        $data['sizes']        = [];
        $data['form']         = 'edit';
        
        $unitIds = array_column($data["units"]->toArray(), 'hr_unit_id');
        
        
        $data['info'] = (array)collect($reqData)->first();
        // dd($data['info']);
        $data['unit_id']  = $data['info']['hr_unit_id'];
        $data['buyer_id'] = $data['info']['b_id'];
        $reqIds = collect($reqData)->pluck('req_id')->unique()->values();
        $ordIds = collect($reqData)->pluck('order_id')->unique()->values();
        $stlIds = collect($reqData)->pluck('style')->unique()->values();
        // Get BOM 
        $getBom = DB::table('mr_sample_requisition_bom')
            ->select('id', 'requisition_id', 'item_name', 'item_description', 'in_house_status', 'hand_over_date', 
                DB::raw("'0' as bom_id")
            )
            ->whereIn('requisition_id', $reqIds)
            ->get()
            ->groupBy('requisition_id');

        // Get styles once
        $getStyle = DB::table('mr_style as s')
            ->select(
                's.stl_id',
                's.stl_no',
                's.stl_description as style_description',
                's.gender',
                'p.prd_type_name as item',
                's.prd_type_id'
            )
            ->leftJoin('mr_product_type as p', 's.prd_type_id', 'p.prd_type_id')
            ->whereIn('s.stl_id', $stlIds)
            ->get()
            ->keyBy('stl_id');

        // Prepare grouped lookups
        $supArts  = collect($data["articles"])->groupBy('supplier_id');
        $getBuyer = collect($data["buyers"])->pluck('b_shortname', 'b_id');
        $getArt   = collect($data["articles"])->groupBy('id');
        $getBom   = $getBom ?? collect();

        // get issue order info
        $issueOrdIds = collect($reqData)->pluck('parent_order_id')->unique()->filter()->values();
        $getIssueOrd = [];
        if(count($issueOrdIds) > 0) {
            $getIssueOrd = DB::table('mr_order_entry')
                ->whereIn('order_id', $issueOrdIds)
                ->select('order_id', 'order_code', 'mr_style_stl_id as stl_id')
                ->get()
                ->keyBy('order_id');
        }

        // Final transformed data
        $data['data'] = collect($reqData)->map(function ($q) use ($supArts, $getBom, $getBuyer, $getArt, $getStyle, $data, $getIssueOrd) {
            $q->qty = $q->quantity;
            // ARTICLES LIST FOR SUPPLIER
            $q->articles = $supArts->has($q->supplier)
                ? array_values($supArts[$q->supplier]->toArray())
                : [];

            // BOM INFO
            $q->bom_info = $getBom->get($q->req_id, collect())
                    ->map(function($b){
                        $b->status = true;
                        return $b;
                    })
                    ->values()
                    ->toArray();

            $q->bom_status = !empty($q->bom_info);

            // Buyer Name
            $q->mr_buyer_b_id = $q->b_id;
            $q->buyer         = $getBuyer[$q->b_id] ?? null;

            // Color JSON decode
            $q->color = json_decode($q->color, true) ?? [];

            // Fabric content limit fix
            $q->fabric_content_limit = $q->fabric_content
                ? substr($q->fabric_content, 0, 20)
                : null;

            // Fabric contents (article-based)
            $q->fabric_contents = $getArt->has($q->artical)
                ? array_values($getArt[$q->artical]->toArray())
                : [];

            // Style data (gender, item, description, stl_no)
            $style = $getStyle[$q->style] ?? null;
            $q->gender          = $style->gender           ?? null;
            $q->item            = $style->item             ?? null;
            $q->stl_description = $style->style_description ?? null;
            $q->stl_no          = $style->stl_no           ?? null;
            
            // Other fields
            $q->gmt_id  = $q->garment_type;
            $q->se_id   = $q->season;
            $q->smv     = $q->stl_smv;
            $q->style_colors_json = $data['colors'];
            if(!isset($q->prd_type_id) && !empty($q->product_type)) {
                $q->prd_type_id = $q->product_type;
            }
            // order info
            /*$q->order = [
                'order_code' => $q->order_code,
                'order_id' => $q->order_id,
                'stl_id' => $q->style,
            ];*/
            // $q->order = (array)$getIssueOrd[$q->parent_order_id]??[];
            $q->order = isset($getIssueOrd[$q->parent_order_id])
            ? (array) $getIssueOrd[$q->parent_order_id]
            : [];

            $q->existing_order_id = $q->order_id;
            $q->existing_order_code = $q->order_code;
            // Supplier info
            $q->sup_info = [
                'art_id' => $q->artical,
                'sup_id' => $q->supplier
            ];

            // Boolean and state fields
            $q->new_sample      = false;
            $q->new_sample_name = '';
            $q->order_category  = 'existing';
            $q->selected        = true;

            // JSON decode for size + wash
            $q->sizes = json_decode($q->size, true) ?? [];
            $q->wash  = json_decode($q->wash, true) ?? [];
            $q->article = $q->artical;
            // Unit ID
            $q->unit_id = $q->hr_unit_id;
            $q->style   = $style;
            return $q;
        });
        $data['total_qty'] = collect($reqData)->sum('quantity')??0;
        // dd($data['data']);
        return view("merch/sample/sample_requisition_new", compact('data'));
    }
    public function splitSampleReq($req_no)
    {
        $reqData = $this->getRequisitionDetails($req_no, 'req_no', 'edit');
        if(count($reqData) == 0) {
            toastr()->error('No record found');
            return back();
        }
        // dd($req_no);
        $data["units"]        = collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                                ->whereIn('hr_unit_id', [1,2,3,10]);
        $data["colors"]       = DB::table('mr_material_color')
                                ->select(
                                    'clr_id as id',
                                    DB::raw("CONCAT(clr_name, IF(clr_addt_name IS NOT NULL AND clr_addt_name != '', CONCAT(' ', clr_addt_name), '')) as name"),
                                    'clr_addt_name as add_name'
                                )
                                ->whereNotNull('clr_name')
                                ->where('clr_name', '!=', '')
                                ->get();
        $data["buyers"]       = DB::table('mr_buyer')
                                ->select('b_id as id', 'b_name as name', 'b_shortname as buyer_short_name')
                                ->whereIn(
                                    "b_id", auth()->user()->buyer_permissions()
                                )
                                ->get();
        $data["seasons"]      = DB::table('mr_season')->select('se_id as id', 'se_name as name', 'b_id as buyer_id')->get();
        $data["suppliers"]    = DB::table('mr_supplier')->select('sup_id as id', 'sup_name as name')->where('status', 1)->orderBy('sup_name', 'asc')->get();
        $data["articles"]     = DB::table('mr_article')
                                ->select('id', 'art_name as name', 'mr_supplier_sup_id as supplier_id', 'composition', 'construction', DB::raw("CONCAT_WS(', ', composition, construction) as fabric_content"))->get();
        $data["items"]        = DB::table('mr_cat_item')
                                ->select('id', 'item_name')
                                ->get();
        $data["sample_types"] = DB::table('mr_sample_type')
                                ->where('status', 2)->select('sample_id as id', 'sample_name as name', 'b_id as buyer_id')->get();
        $data["buyerList"]    = DB::table("mr_buyer")
                                    ->select("b_id", "b_shortname")
                                    ->get();
        $data["uomList"]      = DB::table("uom")
                                ->select("id", "measurement_name", "measurement_short_name")
                                ->get();
        $data["prdType"]      = DB::table("mr_product_type")
                                ->where('status', 1)
                                ->select("prd_type_id", "prd_type_name")
                                ->get();
        $data["genders"]      = gender_list();
        $data['sizes']        = [];
        $data['form']         = 'edit';
        
        $unitIds = array_column($data["units"]->toArray(), 'hr_unit_id');
        
        
        $data['info'] = (array)collect($reqData)->first();
        // dd($data['info']);
        $data['unit_id']  = $data['info']['hr_unit_id'];
        $data['buyer_id'] = $data['info']['b_id'];
        $reqIds = collect($reqData)->pluck('req_id')->unique()->values();
        $ordIds = collect($reqData)->pluck('order_id')->unique()->values();
        $stlIds = collect($reqData)->pluck('style')->unique()->values();
        // Get BOM 
        $getBom = DB::table('mr_sample_requisition_bom')
            ->select('id', 'requisition_id', 'item_name', 'item_description', 'in_house_status', 'hand_over_date', 
                DB::raw("'0' as bom_id")
            )
            ->whereIn('requisition_id', $reqIds)
            ->get()
            ->groupBy('requisition_id');

        // Get styles once
        $getStyle = DB::table('mr_style as s')
            ->select(
                's.stl_id',
                's.stl_no',
                's.stl_description as style_description',
                's.gender',
                'p.prd_type_name as item',
                's.prd_type_id'
            )
            ->leftJoin('mr_product_type as p', 's.prd_type_id', 'p.prd_type_id')
            ->whereIn('s.stl_id', $stlIds)
            ->get()
            ->keyBy('stl_id');

        // Prepare grouped lookups
        $supArts  = collect($data["articles"])->groupBy('supplier_id');
        $getBuyer = collect($data["buyers"])->pluck('b_shortname', 'b_id');
        $getArt   = collect($data["articles"])->groupBy('id');
        $getBom   = $getBom ?? collect();

        // Final transformed data
        $data['data'] = collect($reqData)->map(function ($q) use ($supArts, $getBom, $getBuyer, $getArt, $getStyle, $data) {
            $q->qty = $q->quantity;
            // ARTICLES LIST FOR SUPPLIER
            $q->articles = $supArts->has($q->supplier)
                ? array_values($supArts[$q->supplier]->toArray())
                : [];

            // BOM INFO
            $q->bom_info = $getBom->get($q->req_id, collect())
                    ->map(function($b){
                        $b->status = true;
                        return $b;
                    })
                    ->values()
                    ->toArray();

            $q->bom_status = !empty($q->bom_info);

            // Buyer Name
            $q->mr_buyer_b_id = $q->b_id;
            $q->buyer         = $getBuyer[$q->b_id] ?? null;

            // Color JSON decode
            $q->color = json_decode($q->color, true) ?? [];

            // Fabric content limit fix
            $q->fabric_content_limit = $q->fabric_content
                ? substr($q->fabric_content, 0, 20)
                : null;

            // Fabric contents (article-based)
            $q->fabric_contents = $getArt->has($q->artical)
                ? array_values($getArt[$q->artical]->toArray())
                : [];

            // Style data (gender, item, description, stl_no)
            $style = $getStyle[$q->style] ?? null;
            $q->gender          = $style->gender           ?? null;
            $q->item            = $style->item             ?? null;
            $q->stl_description = $style->style_description ?? null;
            $q->stl_no          = $style->stl_no           ?? null;
            
            // Other fields
            $q->gmt_id  = $q->garment_type;
            $q->se_id   = $q->season;
            $q->smv     = $q->stl_smv;
            $q->style_colors_json = $data['colors'];

            // order info
            $q->order = [
                'order_code' => $q->order_code,
                'order_id' => $q->order_id,
                'stl_id' => $q->style,
            ];

            // Supplier info
            $q->sup_info = [
                'art_id' => $q->artical,
                'sup_id' => $q->supplier
            ];

            // Boolean and state fields
            $q->new_sample      = false;
            $q->new_sample_name = '';
            $q->order_category  = 'existing';
            $q->selected        = true;

            // JSON decode for size + wash
            $q->sizes = json_decode($q->size, true) ?? [];
            $q->wash  = json_decode($q->wash, true) ?? [];
            $q->article = $q->artical;
            // Unit ID
            $q->unit_id = $q->hr_unit_id;
            $q->style   = $style;
            return $q;
        });
        $data['total_qty'] = collect($reqData)->sum('quantity')??0;
        $data['split'] = true;
        // dd($data['data']);
        return view("merch/sample/sample_requisition_new", compact('data'));
    }

    public function getRequisitionDetails($filterValue, $filterType = 'req_no', $source_path=null)
    {
        $qry = DB::table("mr_sample_requisition as a")
            ->leftJoin("hr_unit as u", "u.hr_unit_id", "a.hr_unit_id")
            ->leftJoin("mr_buyer as b", "a.buyer", "b.b_id")
            ->leftJoin("mr_style as c", "a.style", "c.stl_id")
            ->leftJoin("mr_brand as bra", "c.mr_brand_br_id", "bra.br_id")
            ->leftJoin("mr_supplier as sp", "sp.sup_id", "a.supplier")
            ->leftJoin("mr_article as art", "art.id", "a.artical")
            ->leftJoin("mr_sample_type as smp", "smp.sample_id", "a.sample_type_id")
            ->leftJoin("mr_season as ssn", "ssn.se_id", "a.season")
            // ->leftJoin("mr_product_size as size", "size.id", "a.size")
            ->leftJoin('mr_product_type as prod', 'prod.prd_type_id', 'a.product_type')
            // ->where('req_no', $req_no)
            ->when($filterType === 'req_id', fn($q) => $q->where('req_id', $filterValue))
            ->when($filterType === 'req_no', fn($q) => $q->where('req_no', $filterValue))
            ->select(
                "a.*",
                "u.hr_unit_short_name as unit",
                "b.b_shortname as buyer",
                "b.b_id",
                "c.stl_no",
                "bra.br_name",
                "c.gender",
                'prod.prd_type_name as item',
                "sp.sup_name",
                "art.art_name",
                "art.composition",
                "smp.sample_name",
                "ssn.se_name",
                // "size.mr_product_pallete_name as size_name",
                DB::raw("(
                    SELECT GROUP_CONCAT(clr.clr_name SEPARATOR ', ')
                    FROM mr_material_color clr
                    WHERE JSON_CONTAINS(a.color, JSON_QUOTE(CAST(clr.clr_id AS CHAR)), '$')
                ) AS color_name")
            )
            ->orderBy('req_id', 'desc')
            ->get();
        if(isset($source_path) && $source_path == 'edit') {
            return $qry;
        }
        // dd($qry);
        if($qry == null) {
            return $qry;
        }
        $totalQty = collect($qry)->sum('quantity')??0;
        $reqIds = collect($qry)->pluck('req_id')->unique();
        // requisition wise bom data
        $getBom = DB::table('mr_sample_requisition_bom')
            ->select('requisition_id', 'item_name', 'item_description', 'in_house_status', 'hand_over_date')
            ->whereIn('requisition_id', $reqIds)
            ->get()
            ->groupBy('requisition_id');
        $reqFirst = $qry->first();
        // dd($reqFirst);
        $unitInfo = collect(unit_by_id())->where('hr_unit_id', $reqFirst->hr_unit_id)->first();
        $userName = DB::table('users')->where('associate_id', $reqFirst->entry_user)->pluck('name')->first();
        // dd($unitInfo);
        $issueOrdIds = collect($qry)->pluck('parent_order_id')->unique()->filter()->toArray();
        $getIssueOrds = [];
        if(count($issueOrdIds) > 0) {
            $getIssueOrds = DB::table('mr_order_entry')
                ->select('order_id', 'order_code')
                ->whereIn('order_id', $issueOrdIds)
                ->pluck('order_code', 'order_id');
        }
        $getSeason = collect(season_by_id())->pluck('se_name', 'se_id');
        $qry = collect($qry)->map(function($q)use($getBom, $unitInfo, $userName, $getIssueOrds, $getSeason){
            $q->unit_name = $unitInfo['hr_unit_name'];
            $q->unit_logo = url('/').$unitInfo['hr_unit_logo'];
            $q->prepared_by = $userName;
            $q->bom_info = $getBom[$q->req_id]??[];
            $q->issue_order = $getIssueOrds[$q->parent_order_id]??null;
            $q->season_name = $getSeason[$q->season]??null;
            $q->wash_names = json_decode($q->wash)??$q->wash;
            $q->size_qty = json_decode($q->size)??$q->size;
            return $q;
        });
        $qryData = [];
        if($reqFirst->b_id == 68) {
            foreach ($qry as $key => $req) {
                if(is_array($req->size_qty) && count($req->size_qty) > 0) {
                    foreach ($req->size_qty as $key => $value) {
                        $sizeData = clone $req;
                        $sizeData->qty = $value->size_qty;
                        $sizeData->size = $value->name;
                        unset($sizeData->size_qty);

                        $qryData[] = $sizeData;
                    }
                }else{
                    $qryData[] = $req;
                }
                
            }
            $qry = $qryData;
        }
        // dd($qry);
        return [
            'data' => $qry,
            'total_qty' => $totalQty,
            'b_id' => $reqFirst->b_id,
            'unit_name' => $unitInfo['hr_unit_name'],
            'unit_logo' => url('/').$unitInfo['hr_unit_logo'],
            'prepared_by' => $userName,
        ];
    }

    public function reqViewDetails($req_id){
        return $this->getRequisitionDetails($req_id, 'req_id');
    }

    public function listSelect(Request $request)
    {
        // =============================
        // SUBQUERY: Sewing Completed (sum qty, latest date)
        // =============================
        

        /*$lastStageSub = DB::table('mr_sample_requisition_stage as ms')
            ->select(
                'ms.requisition_id',
                'ms.stage'
            )
            // ->where('ms.qty', '>', 0)
            ->where(function($q){
                $q->where('ms.qty', '>', 0)
                  ->orWhere('ms.stage', 'Sample Start');
            })
            ->whereRaw("
                ms.action_date = (
                    SELECT MAX(action_date)
                    FROM mr_sample_requisition_stage
                    WHERE requisition_id = ms.requisition_id
                      AND (qty > 0 OR stage = 'Sample Start')
                )
            ");*/
        $sewCompleteSub = DB::table('mr_sample_requisition_stage')
            ->select(
                'requisition_id',
                DB::raw('SUM(qty) AS total_production_qty'),
                DB::raw('MAX(action_date) AS last_production_date')
            )
            ->where('stage', 'Sewing Completed')
            ->groupBy('requisition_id');

        $lastStageSub = DB::table(DB::raw("
            (
                SELECT 
                    requisition_id,
                    stage,
                    ROW_NUMBER() OVER (
                        PARTITION BY requisition_id
                        ORDER BY action_date DESC,
                        CASE stage
                            WHEN 'Sample Start' THEN 1
                            WHEN 'Cutting' THEN 2
                            WHEN 'Sewing In' THEN 3
                            WHEN 'Sewing Completed' THEN 4
                            WHEN 'Wash Send' THEN 5
                            WHEN 'Wash Receive' THEN 6
                            WHEN 'Finishing' THEN 7
                            WHEN 'Buyer Submission' THEN 8
                            WHEN 'Sample Cancel' THEN 9
                            WHEN 'Sample Close' THEN 10
                            ELSE 0
                        END DESC
                    ) AS rn
                FROM mr_sample_requisition_stage
                WHERE (qty > 0 OR stage = 'Sample Start' OR stage = 'Sample Cancel' OR stage = 'Sample Close')
            ) AS t
        "))
        ->select('requisition_id','stage')
        ->where('rn', 1);

        $baseQry = DB::table("mr_sample_requisition as a")
            ->leftJoin("mr_style as c", "a.style", "c.stl_id")
            ->leftJoin("mr_sample_type as smp", "smp.sample_id", "a.sample_type_id")
            ->leftJoin("mr_product_type as mpt", "mpt.prd_type_id", "a.product_type")
            // SAFE LEFT JOIN SUBQUERIES 
            ->leftJoinSub($sewCompleteSub, 'sew_complete', function ($join) { $join->on('sew_complete.requisition_id', '=', 'a.req_id'); })
            ->leftJoinSub($lastStageSub, 'last_stage', function ($join) {
                $join->on('last_stage.requisition_id', '=', 'a.req_id');
            })
            ->select(
                "a.*",
                'a.req_id as id',
                "c.stl_no",
                "c.mr_brand_br_id as brand_id",
                "smp.sample_name",
                "mpt.prd_type_name as item_name",
                DB::raw("COALESCE(sew_complete.total_production_qty, 0) AS production_qty"),
                DB::raw("COALESCE(last_stage.stage, 'Pending') AS last_stage")
            )
            ->whereIn('a.buyer', auth()->user()->buyer_permissions())
            ->orderBy('req_id', 'desc')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('a.order_code', 'like', "%{$request->search}%")
                ->orWhere('c.stl_no', "%{$request->search}%")
                ->orWhere('a.req_no', 'like', "%{$request->search}%")
                ->orWhere('a.requisition_type', 'like', "%{$request->search}%")
                ->orWhere('smp.sample_name', 'like', "%{$request->search}%")
                ->orWhere('a.requisition_date', 'like', "%{$request->search}%")
                ->orWhere('a.sample_delevary_date', 'like', "%{$request->search}%")
                ->orWhere('a.quantity', "{$request->search}")
                ->orWhere('mpt.prd_type_name', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'hr_unit_id':
                                    $q->where('a.hr_unit_id', $value);
                                    break;
                                case 'tracking_status':
                                    if ($value === 'Pending') {
                                        $q->whereNull('last_stage.stage');
                                    } else {
                                        $q->where('last_stage.stage', $value);
                                    }
                                    break;
                                case 'order_code':
                                    $q->where('a.order_code', 'like', "%{$value}%");
                                    break;
                                case 'requisition_type':
                                    $q->where('a.requisition_type', 'like', "%{$value}%");
                                    break;
                                case 'buyer':
                                    $q->where('a.buyer', $value);
                                    break;
                                case 'stl_no':
                                    $q->where('c.stl_no', 'like', "%{$value}%");
                                    break;
                                case 'req_no':
                                    $q->where('a.req_no', 'like', "%{$value}%");
                                    break;
                                case 'sample_name':
                                    $q->where('smp.sample_name', 'like', "%{$value}%");
                                    break;
                                case 'requisition_date':
                                    $q->where('a.requisition_date', 'like', "%{$value}%");
                                    break;
                                case 'pcd':
                                    $q->where('a.pcd', 'like', "%{$value}%");
                                    break;
                                case 'required_date':
                                    $q->where('a.required_date', 'like', "%{$value}%");
                                    break;
                                case 'sample_delevary_date':
                                    $q->where('a.sample_delevary_date', 'like', "%{$value}%");
                                    break;
                                case 'quantity':
                                    $q->where('a.quantity', "{$value}");
                                    break;
                                case 'item_name':
                                    $q->where('mpt.item_name', 'like', "%{$value}%");
                                    break;
                                case 'users':
                                    $userInfo = DB::table('users')
                                        ->where('name', 'like', "%{$value}%")
                                        ->pluck('associate_id')
                                        ->unique();
                                    if(!empty($userInfo)){
                                        $q->whereIn('a.entry_user', $userInfo);
                                    }
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });
            // SRF Date Range
            if ($request->requisition_date_from || $request->requisition_date_to) {
                $from = $request->requisition_date_from;
                $to   = $request->requisition_date_to;

                $baseQry->when($from && $to, fn($q) =>
                    $q->whereBetween('a.requisition_date', [$from, $to])
                );

                $baseQry->when($from && !$to, fn($q) =>
                    $q->whereDate('a.requisition_date', '>=', $from)
                );

                $baseQry->when(!$from && $to, fn($q) =>
                    $q->whereDate('a.requisition_date', '<=', $to)
                );
            }
            // tracking status
            if ($request->filled('tracking_status') && is_array($request->tracking_status)) {
                $baseQry->whereIn(
                    DB::raw("COALESCE(last_stage.stage, 'Pending')"),
                    $request->tracking_status
                );
            }
            // PCD
            if ($request->pcd_from || $request->pcd_to) {
                $from = $request->pcd_from;
                $to   = $request->pcd_to;

                $baseQry->when($from && $to, fn($x)=>$x->whereBetween('a.pcd', [$from,$to]));
                $baseQry->when($from && !$to, fn($x)=>$x->whereDate('a.pcd','>=',$from));
                $baseQry->when(!$from && $to, fn($x)=>$x->whereDate('a.pcd','<=',$to));
            }

            // Submission Date
            if ($request->required_date_from || $request->required_date_to) {
                $from = $request->required_date_from;
                $to   = $request->required_date_to;

                $baseQry->when($from && $to, fn($x)=>$x->whereBetween('a.required_date',[$from,$to]));
                $baseQry->when($from && !$to, fn($x)=>$x->whereDate('a.required_date','>=',$from));
                $baseQry->when(!$from && $to, fn($x)=>$x->whereDate('a.required_date','<=',$to));
            }

        $colors = collect(material_color_by_id())
            ->mapWithKeys(function ($item) {
                $label = trim(($item->clr_name ?? '') . '-' . ($item->clr_addt_name ?? ''), ' -');
                return [$item->clr_id => $label];
            });

        if ($request->per_page == 'All') {
            // clone the query for counting to avoid resetting builder
            $count = (clone $baseQry)->count();
            $per_page = $count > 0 ? $count : 1;
        } else {
            $per_page = $request->per_page ?? 100;
        }
        $users = DB::table('users')
            ->pluck('name','associate_id')
            ->toArray();
        $getSeason = collect(season_by_id())->pluck('se_name', 'se_id');
        if($request->export == 'excel'){
            $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $brandList = collect(buyer_by_id())->pluck('br_name', 'br_id');
            $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $supplier = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
            $articals = collect(article_by_id())->pluck('art_name', 'id');
            // $colors = 
            $filename = 'Sample-List.xlsx';
            $getFullData = $baseQry->get();
            $issueOrdIds = collect($getFullData)->pluck('parent_order_id')->unique()->filter()->toArray();
            $getIssueOrds = [];
            if(count($issueOrdIds) > 0) {
                $getIssueOrds = DB::table('mr_order_entry')
                    ->select('order_id', 'order_code')
                    ->whereIn('order_id', $issueOrdIds)
                    ->pluck('order_code', 'order_id');
            }
            $exportedFilePath = (new FastExcel($getFullData))->export($filename, function($row) use ($unitList, $buyerList, $colors, $supplier, $articals, $users, $brandList, $getSeason, $getIssueOrds) {
                $created_date = date('Y-m-d', strtotime($row->created_at));
                $color = $row->color;
                if (!empty($row->color)) {
                    $colorsMap = $colors ?? [];

                    $decoded = json_decode($row->color, true);
                    $values = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                        ? $decoded
                        : [$row->color];
                    // dd($colorsMap);
                    $color = collect($values)
                        ->map(fn($v) => $colorsMap[$v] ?? null)
                        ->filter()                 // remove nulls / unknown keys
                        ->implode(', ');
                    // dd($color);
                }
                
                return [
                    'Unit' => $unitList[$row->hr_unit_id]??null,
                    'Buyer' => $buyerList[$row->buyer]??null,
                    'Brand' => $brandList[$row->brand_id]??null,
                    'Sample No' => $row->req_no,
                    'Sample Category' => $row->requisition_type,
                    'Sample Type' => $row->sample_name,
                    'Order No' => $row->order_code,
                    'Goods Issue Order' => $getIssueOrds[$row->parent_order_id]??null,
                    'Fa Code' => $row->fa_code,
                    'Good/Better' => $row->good_better,
                    'Supplier' => $supplier[$row->supplier]??null,
                    'Article' => $articals[$row->artical]??null,
                    'Style' => $row->stl_no,
                    'SMV' => $row->stl_smv,
                    'Season' => $getSeason[$row->season]??null,
                    'Color' => $color,
                    'item' => $row->item_name??null,
                    'SRF Date' => $row->requisition_date,
                    'PCD' => $row->pcd,
                    'Submission Date' => $row->required_date,
                    'Required Qty' => $row->quantity,
                    'Production Qty' => $row->production_qty,
                    'Delivery Qty' => $row->delivery_qty,
                    'Delivery Date' => $row->sample_delevary_date,
                    'Creator' => $users[$row->entry_user]??null,
                    'Status' => $row->last_stage
                ];
            });
            // return response()->json(['download' => $filename]);
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').'/'.$fileName]);
        }

        $qry = $baseQry->paginate($per_page);
        // dd($baseQry->get());
        $issueOrdIds = collect($qry->items())->pluck('parent_order_id')->unique()->filter()->toArray();
        $getIssueOrds = [];
        if(count($issueOrdIds) > 0) {
            $getIssueOrds = DB::table('mr_order_entry')
                ->select('order_id', 'order_code')
                ->whereIn('order_id', $issueOrdIds)
                ->pluck('order_code', 'order_id');
        }
        
        // dd($getIssueOrds);
        $qry->getCollection()->transform(function ($q) use ($colors, $users, $getIssueOrds, $getSeason) {
            // dd($q);
            $q->goods_issue_order = $getIssueOrds[$q->parent_order_id]??null;
            $q->season = $getSeason[$q->season]??null;
            if (!empty($q->color)) {
                $colorsMap = $colors ?? [];

                $decoded = json_decode($q->color, true);
                $values = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : [$q->color];

                $q->color = collect($values)
                    ->map(fn($v) => $colorsMap[$v] ?? null)
                    ->filter()
                    ->implode(', ');

            }
            // if($q->color != null) {
            //     $q->color = Str::limit($q->color, 20); 
            // }
            // dd($q);
            if(isset($q->last_stage) && in_array($q->last_stage, ['Sample Cancel', 'Sample Close'])) {
                $q->last_status_class = 'badge badge-danger text-white';
            }elseif(isset($q->last_stage) && $q->last_stage != 'Pending') {
                $q->last_status_class = 'badge badge-success text-white';
            }else{
                $q->last_status_class = 'badge badge-warning text-white';
            }
            // $q->stl_no = Str::limit($q->stl_no, 25);
            $q->users = $users[$q->entry_user]??null;
            return $q;
        });
        
        return new QueryBuilderBaseDataTableCollection($qry);

        $sample_edit = auth()->user()->can("Sample Edit");
        $view_sample = auth()->user()->can("View Sample");
        $sample_delete = auth()->user()->can("Sample Delete");

        if ($request->ajax()) {
            $team = login_user_team();
            $data = DB::table("mr_sample_requisition as a")
                ->leftJoin("mr_buyer as b", "a.buyer", "b.b_id")
                ->leftJoin(
                    "mr_sample_type as c",
                    "a.sample_type",
                    "c.sample_id"
                )
                ->leftJoin("mr_style as d", "a.style", "d.stl_id")
                ->leftJoin(
                    "mr_product_type as e",
                    "a.product_type",
                    "e.prd_type_id"
                )
                ->leftJoin("mr_garment_type as f", "a.garment_type", "f.gmt_id")
                ->where("a.deleted_at", null)
                ->whereIn(
                    "a.buyer",
                    auth()->user()->buyer_permissions()
                );
            

            $data = $data
                ->orderBy("a.req_id", "desc")
                ->select(
                    "b.b_name as buyer",
                    "d.stl_no as style",
                    "e.prd_type_name as product",
                    "f.gmt_name as garment_description",
                    "a.color as color",
                    "a.quantity as quantity",
                    "a.requisition_date as requisition_date",
                    "a.send_date as sample_delevary_date",
                    "a.req_id as req_id",
                    "a.tracking_status as tracking_status",
                    "a.order_code",
                    "a.req_no as smp_id"
                )
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn("smp_id", function ($data) {
                    $class = "spl_req_history";
                    return '<a   class="text-dark ' .
                        $class .
                        '"
                    data-splid="' .
                        $data->req_id .
                        '"

                    >' .
                        $data->smp_id .
                        "</a>";
                })
                ->editColumn("style", function ($data) {
                    $class = "splTrack";
                    if ($data->tracking_status == 1) {
                        $class = "tracking_status";
                    }
                    return '<a   class="text-dark ' .
                        $class .
                        '"
                    data-spltrackingid="' .
                        $data->req_id .
                        '"

                    >' .
                        $data->style .
                        "</a>";
                })
                ->editColumn("status_color", function ($data) {
                    $backgroundColor = "bg-info";
                    if ($data->tracking_status == 1) {
                        $backgroundColor = "bg-success";
                    }
                    return $backgroundColor;
                })
       
                ->addColumn("action", function ($data) use (
                    $sample_edit,
                    $view_sample,
                    $sample_delete
                ) {
                    $return = " <center><div class='btn-group '>
                                <a type='button'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='true' title='Action'>
                                <i class='las la-cog icon-action action-icon-group'></i>
                                </a>
                            <div class='dropdown-menu '>";
                    $return .= "<a href=". url("production/raw-material/foc-requisitions/create?rq=".$data->req_id)." class='dropdown-item btn btn-xs btn-secondary add-new' data-toggle='tooltip' target='_blank'><i class='fa fa-reply'></i> Good Requisition</a>";

                    if ($sample_edit) {
                        $return .= "<a href=".url("merch/sample/sample_requisition_edit/".$data->req_id)." class='dropdown-item btn btn-xs btn-secondary add-new' data-toggle='tooltip' title='Edit'><i class='fa fa-edit'></i> Edit</a>";
                    }

                    if ($view_sample) {
                        $return .= "<a href=".url("merch/sample/sample_requisition_view/".$data->req_id)." class='dropdown-item btn btn-xs btn-secondary add-new' data-toggle='tooltip' title='View'><i class='fa fa-eye'></i> View</a>";
                    }
                    if ($sample_delete) {
                        $return .= "<a href=" .url("merch/sample/sample_requisition_delete/".$data->req_id) ." onclick='return confirm('Are you sure you want to delete this Sample?');' class='dropdown-item btn btn-xs btn-secondary add-new' data-toggle='tooltip' title='Delete'><i class='fa fa-trash'></i> Delete</a>";
                    }

                    $return .= "</div>
                        </div></center>";
                    return $return;
                })
                ->rawcolumns(["action", "style", "smp_id"])
                ->make(true);
        }
    }

    public function savetData(Request $request)
    {
        try {
            if (isset($request->size_val) && isset($request->qty_id)) {
                $count = 0;
                foreach ($request->size_val as $key => $value) {
                    if (!empty($value[0])) {
                        $count += $value[0];
                    }
                }
                if ($count > (int) $request->qty_id) {
                    toastr()->error("Total size must be equal quantity!");
                    return back();
                }
            }
            $sampleStyle = "";
            $splWash = "";
            $splType = "";
            if (isset($request->mr_sample_style)) {
                $splType = implode(",", $request->mr_sample_style);
            }

            if (isset($request->wash)) {
                $splWash = implode(",", $request->wash);
            }

            $req_id = DB::table("mr_sample_requisition")->max("req_id") + 1;

            $insert = DB::table("mr_sample_requisition")->insert([
                "buyer" => $request->buyer,
                "style" => $request->mr_style,
                "style_code" => $request->stl_code,
                "brand" => $request->mr_brand_br_id,
                "description" => $request->stl_des,
                "sample_type" => $splType,
                "wash" => $splWash,
                "product_type" => $request->prd_type_id,
                "garment_type" => $request->gmt_id,
                "season" => $request->se_id,
                "product_category" => $request->product_category,
                "color" => $request->color,
                "size" => $request->size,
                "supplier" => $request->Supplier_id,
                "artical" => $request->artical_id,
                "quantity" => $request->qty_id,
                "send_date" => $request->send_date,
                "sample_man_name" => $request->sample_man,
                "requisition_date" => date("Y-m-d"),
                "stl_smv" => $request->smv,
                "hr_unit_id" => $request->unit,
                "entry_user" => auth()->user()->associate_id,
                "req_id" => $req_id,
                "sample_types" => $request->s_type,
                "tracking_status" => 0,
            ]);

            $lastid = $req_id;

            if (isset($request->size_val)) {
                foreach ($request->size_val as $key => $value) {
                    if (!empty($value[0])) {
                        DB::table("sample_req_size")->insert([
                            "size_qty" => implode("", $value),
                            "size_id" => $key,
                            "sql_req_id" => $lastid,
                        ]);
                    }
                }
            }

            // notification
            if (
                isset($request->s_type) &&
                ($request->s_type == "2" || $request->s_type == "3")
            ) {
                $type = "Development";
                if ($request->s_type == "3") {
                    $type = "Bulk & Development";
                }

                $buyerId = $request->buyer;

                $stage = "Raw Material Availability Check";
                $message = "sample has been created and available in";

                $this->buyerWiseNotification(
                    $buyerId,
                    $type,
                    $req_id,
                    $stage,
                    $message
                );
            } elseif (isset($request->s_type) && $request->s_type == "1") {
                //bulk notification
            }

            toastr()->success("Successfully Saved");

            return redirect("merch/sample/sample_requisition_list");
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function sampleDelete($reqId)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // check operation status/not
            $checkStage = DB::table('mr_sample_requisition_stage')
                ->where('requisition_id', $reqId)
                ->exists();
            if($checkStage) {
                $data['message'] = 'Already Start operation';
                return $data;
            }
            DB::table('mr_sample_requisition_stage')
                ->where('requisition_id',$reqId)
                ->delete();

            DB::table('mr_sample_requisition_bom')
                ->where('requisition_id',$reqId)
                ->delete();

            DB::table('mr_sample_requisition')
                ->where('req_id',$reqId)
                ->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = "Successfully delete this requisition";
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    // Modal show wash type
    public function washGroup(Request $request)
    {
        $washCategoryList = WashCategory::get();
        $data =
            '<div class="col-sm-12 mb-3"><div class="checkbox"><div class="row">';
        if ($washCategoryList) {
            if (count($washCategoryList) > 0) {
                foreach ($washCategoryList as $key => $value) {
                    $data .=
                        "<label class='col-sm-3' style='padding:0px;'>
        <span class='lbl'> " .
                        $value->category_name .
                        "</span>";
                    if (count($value->mr_wash_type) > 0) {
                        $data .= '<ul class="pl-2">';
                        foreach ($value->mr_wash_type as $k => $wash) {
                            $checked = "";
                            if (!empty($request->checkedWash)) {
                                $checked =
                                    in_array(
                                        $wash->id,
                                        $request->checkedWash
                                    ) !== false
                                        ? 'checked="checked"'
                                        : "";
                            }
                            $washName = $wash->wash_name;
                            $data .= "<li style='list-style-type: none;'>";
                            $data .= "<label style='padding:0px;'>";
                            $data .=
                                "<input name='washType[]' type='checkbox' class='ace' value='" .
                                $wash->id .
                                "' " .
                                $checked .
                                ">";
                            $data .=
                                "<span class='lbl'> " . $washName . "</span>";
                            $data .= "</label>";
                            $data .= "</li>";
                        }
                        $data .= "</ul>";
                    }
                    $data .= "</label>";
                }
            } else {
                $data .=
                    '<div class="row"><h4 class="center" style="padding: 15px;">No Wash Group Found</h4></div>';
            }
            $data .= "</div></div></div>";
        } else {
            $data .=
                '<div class="row"><h4 class="center" style="padding: 15px;">No Wash Group Found</h4></div>';
        }
        return json_encode($data);
    }

    // Sample Requisition edit

    public function splreqedit(Request $request)
    {
        $id = $request->id;

        $data["req_data"] = DB::table("mr_sample_requisition")
            ->where("req_id", $id)
            ->first();
        $req = DB::table("mr_sample_requisition")
            ->where("req_id", $id)
            ->first();
        $data["unit"] = collect(unit_by_id())
            ->pluck("hr_unit_name", "hr_unit_id")
            ->toArray();
        $data["buyer"] = collect(buyer_by_id())
            ->pluck("b_name", "b_id")
            ->toArray();
        $data["productType"] = collect(product_type_by_id())->pluck(
            "prd_type_name",
            "prd_type_id"
        );
        $data["machine"] = collect(special_machine_by_id())->pluck(
            "spmachine_name",
            "spmachine_id"
        );
        $data["garmentsType"] = collect(garment_type_by_id())->pluck(
            "gmt_name",
            "gmt_id"
        );
        $data["country"] = collect(country_by_id())->pluck(
            "cnt_name",
            "cnt_name"
        );
        $data["brand"] = collect(brand_by_id())->pluck("br_name", "br_id");
        $data["sampleType"] = collect(sample_type_by_id())->pluck(
            "sample_name",
            "sample_id"
        );
        $data["style"] = DB::table('mr_style')->where('mr_buyer_b_id', $req->buyer)
        ->pluck("stl_no", "stl_id")
        ->toArray();
        // $data["style"] = collect(
        //     DB::Select('call mrf_style("' . $req->buyer . '")')
        // )
        //     ->pluck("stl_no", "stl_id")
        //     ->toArray();
        $data["season"] = DB::table('mr_season')->where('b_id', $req->buyer)
            ->pluck("se_name", "se_id")
            ->toArray();
        // $data["season"] = collect(
        //     DB::Select('call mrf_season("' . $req->buyer . '")')
        // )
        //     ->pluck("se_name", "se_id")
        //     ->toArray();
        $data["supplier"] = collect(supplier_by_id())
            ->pluck("sup_name", "sup_id")
            ->toArray();

        $data["artical"] = DB::table("mr_article")
            ->pluck("art_name", "id")
            ->toArray();
        $data["sample_man"] = DB::table("hr_as_basic_info as spl")
            ->select("spl.as_name", "spl.associate_id")
            ->whereIn("spl.as_designation_id", [
                "278",
                "346",
                "347",
                "348",
                "349",
                "359",
                "443",
                "465",
            ])
            ->pluck("as_name", "associate_id");

        //Selected Wash Type Show
        $data["selectedWahsData"] = "";
        $selectedWashes = explode(",", $req->wash);
        $tr_end1 = 0;
        $data["selectedWahsData"] .=
            '<table class="table table-bordered" style="margin-bottom:0px;  display: table;">';
        $data["selectedWahsData"] .= "<tbody>";

        foreach ($selectedWashes as $k => $selW) {
            $wname =
                DB::table("mr_wash_type")
                    ->where("id", $selW)
                    ->first()->wash_name ?? "";

            $data["selectedWahsData"] .=
                '<td style="border-bottom: 1px solid lightgray;">' .
                $wname .
                "</td>";
            $data["selectedWahsData"] .=
                '<input class="washType" type="hidden" name="wash[]" value="' .
                $selW .
                '"></input>';

            if ($tr_end1 == 1 || $tr_end1 == 2 || $tr_end1 == 4) {
                $data["selectedWahsData"] .= "</tr>";
            }
        }
        $data["selectedWahsData"] .= "</tbody>";
        $data["selectedWahsData"] .= "</table>";

        $allsz = DB::table("mr_stl_size_group as a")
            ->leftJoin(
                "mr_product_size as b",
                "a.mr_product_size_group_id",
                "b.mr_product_size_group_id"
            )
            ->leftJoin("sample_req_size as c", "b.id", "c.size_id")
            ->leftJoin("mr_sample_requisition as d", "d.req_id", "c.sql_req_id")
            ->where("a.mr_style_stl_id", $req->style)
            ->pluck("b.mr_product_pallete_name", "b.id");

        $sz = DB::table("mr_stl_size_group as a")
            ->leftJoin(
                "mr_product_size as b",
                "a.mr_product_size_group_id",
                "b.mr_product_size_group_id"
            )
            ->leftJoin("sample_req_size as c", "b.id", "c.size_id")
            ->where("c.sql_req_id", $id)
            ->where("a.mr_style_stl_id", $req->style)
            ->pluck("c.size_qty", "b.id")
            ->toArray();

        $data["sizeGroupDatatoShow"] = view(
            "merch/sample/sample_requisition_size_edit",
            compact("sz", "allsz")
        )->render();

        return view("merch/sample/sample_requisition_edit", $data);
    }

    // Sample requisition update
    public function splupdate(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            if (isset($request->size_val) && isset($request->qty_id)) {
                $count = 0;
                foreach ($request->size_val as $key => $value) {
                    if (!empty($value[0])) {
                        $count += $value[0];
                    }
                }
                if ($count > (int) $request->qty_id) {
                    toastr()->error("Total size must be equal quantity!");
                    return back();
                }
            }

            $currentValue = $request->size_val;
            $currentValue = array_filter($currentValue);

            $getSampleSize = DB::table("sample_req_size")
                ->where("sql_req_id", $id)
                ->pluck("sql_req_id", "size_id")
                ->toArray();

            // delete
            $deleteSize = array_diff_key($getSampleSize, $currentValue);
            foreach ($deleteSize as $key => $d) {
                DB::table("sample_req_size")
                    ->where("size_id", $key)
                    ->where("sql_req_id", $d)
                    ->delete();
            }

            // create
            $insertSize = array_diff_key($currentValue, $getSampleSize);
            foreach ($insertSize as $key => $i) {
                DB::table("sample_req_size")->insert([
                    "sql_req_id" => $id,
                    "size_id" => $key,
                    "size_qty" => $i,
                ]);
            }

            $sampleStyle = "";
            $splWash = "";
            $splType = "";
            if (isset($request->mr_sample_style)) {
                $splType = implode(",", $request->mr_sample_style);
            }

            if (isset($request->wash)) {
                $splWash = implode(",", $request->wash);
            }
            DB::table("mr_sample_requisition")
                ->where("req_id", $id)
                ->update([
                    "buyer" => $request->buyer,
                    "brand" => $request->mr_brand_br_id,
                    "style" => $request->mr_style,
                    "style_code" => $request->stl_code,
                    "description" => $request->stl_des,
                    "sample_type" => $splType,
                    "wash" => $splWash,
                    "product_type" => $request->prd_type_id,
                    "garment_type" => $request->gmt_id,
                    "season" => $request->se_id,
                    "product_category" => $request->product_category,
                    "color" => $request->color,
                    "size" => $request->size,
                    "supplier" => $request->Supplier_id,
                    "artical" => $request->artical_id,
                    "quantity" => $request->qty_id,
                    "send_date" => $request->send_date,
                    "sample_man_name" => $request->sample_man,
                    "stl_smv" => $request->smv,
                    "hr_unit_id" => $request->unit,
                    "entry_user" => auth()->user()->associate_id,
                ]);

            if (isset($request->size_val)) {
                foreach ($request->size_val as $key => $value) {
                    if ($value != null || $value != 0) {
                        DB::table("sample_req_size")
                            ->where("sql_req_id", $id)
                            ->where("size_id", $key)
                            ->update([
                                "size_qty" => $value,
                                "size_id" => $key,
                                "sql_req_id" => $id,
                            ]);
                    }
                }
            }

            DB::commit();

            toastr()->success("Successfully Saved");
            return redirect("merch/sample/sample_requisition_list");
        } catch (\Exception $e) {
            DB::rollback();
            toastr()->error($e->getMessage());
            return back();
        }
    }
    public function splreqdelete(Request $request, $id)
    {
        try {
            $delete = SampleRequisition::where(
                "req_id",
                $request->id
            )->delete();
            toastr()->success("Successfully delete");
            return back();
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function splreqview(Request $request, $id)
    {
        $data = [];
        $data["id"] = $id;
        $data["unit"] = DB::table("mr_sample_requisition as a")
            ->select("b.hr_unit_name")
            ->leftJoin("hr_unit as b", "a.hr_unit_id", "b.hr_unit_id")
            ->where("a.req_id", $id)
            ->first();
        $data["splview"] = DB::table("mr_sample_requisition as a")
            ->join("mr_buyer as b", "a.buyer", "b.b_id")
            ->leftJoin("mr_sample_type as c", "a.sample_type", "c.sample_id")
            ->join("mr_style as d", "a.style", "d.stl_id")
            ->join("mr_product_type as e", "a.product_type", "e.prd_type_id")
            ->join("mr_garment_type as f", "a.garment_type", "f.gmt_id")
            ->join("mr_season as g", "a.season", "g.se_id")
            ->join("mr_supplier as h", "a.supplier", "h.sup_id")
            ->join("mr_article as i", "a.artical", "i.id")
            ->join("hr_unit as j", "a.hr_unit_id", "j.hr_unit_id")
            ->where("a.deleted_at", null)
            ->where("a.req_id", $id)
            ->select(
                "b.b_name AS buyer",
                "d.stl_no AS style",
                "a.style_code AS style_code",
                "a.description AS style_description",
                "c.sample_name AS sample_name",
                "e.prd_type_name AS prd_type_name",
                "f.gmt_name AS gmt_name",
                "g.se_name AS session",
                "a.product_category AS product_category",
                "a.color AS color",
                "a.size AS size",
                "h.sup_name AS suppplier",
                "i.art_name AS artical",
                "i.construction AS construction",
                "i.composition AS composition",
                "a.wash AS wash",
                "a.quantity AS quantity",
                "a.send_date AS send_date",
                "a.requisition_date AS requisition_date",
                "a.test_send_date AS test_send_date",
                "a.test_status AS test_status",
                "a.req_id AS req_id",
                "a.sample_man_name AS sample_man",
                "a.entry_user AS entry_user",
                "j.hr_unit_name AS hr_unit_name",
                "a.deleted_at AS deleted_at"
            )
            ->first();

        $data["requsitsize"] = DB::table("mr_stl_size_group as a")
            ->leftJoin(
                "mr_product_size as b",
                "a.mr_product_size_group_id",
                "b.mr_product_size_group_id"
            )
            ->leftJoin("sample_req_size as c", "b.id", "c.size_id")
            ->where("c.sql_req_id", $id)
            ->pluck("c.size_qty", "b.mr_product_pallete_name");
        $data["spl_man"] = DB::table("hr_as_basic_info as sample_man")
            ->select("as_name")
            ->where("associate_id", $data["splview"]->sample_man)
            ->first();
        $data["req_merchandiser"] = DB::table("hr_as_basic_info as sample_man")
            ->select("as_name")
            ->where("associate_id", $data["splview"]->entry_user)
            ->first();
        $data["stl"] = DB::table("mr_style as style")
            ->select("stl_img_link", "stl_id")
            ->where("stl_no", $data["splview"]->style)
            ->first();

        $data["styleImages"] = DB::table("mr_style_image")
            ->where("mr_stl_id", $id)
            ->get();

        /// BOM single view add /////////////
        $stylebom_id = $data["stl"]->stl_id;

        $data["stylebom_id"] = $stylebom_id;
        $data["style"] = DB::table("mr_style AS s")
            ->select(
                "s.stl_id",
                "s.stl_type",
                "s.stl_no",
                "b.b_name",
                "t.prd_type_name",
                "g.gmt_name",
                "s.stl_product_name",
                "s.stl_description",
                "se.se_name",
                "s.stl_smv",
                "s.stl_img_link",
                "s.stl_addedby",
                "s.stl_added_on",
                "s.updated_by",
                "s.updated_at",
                "s.stl_status",
                "s.techpack"
            )
            ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
            ->whereIn(
                "b.b_id",
                auth()
                    ->user()
                    ->buyer_permissions()
            )
            ->leftJoin(
                "mr_product_type AS t",
                "t.prd_type_id",
                "=",
                "s.prd_type_id"
            )
            ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
            ->leftJoin("mr_season AS se", "se.se_id", "=", "s.mr_season_se_id")
            ->where("s.stl_id", $stylebom_id)
            ->first();

        $data["styleImages"] = DB::table("mr_style_image")
            ->where("mr_stl_id", $stylebom_id)
            ->get();

        $data["samples"] = DB::table("mr_stl_sample AS ss")
            ->select(
                DB::raw("GROUP_CONCAT(st.sample_name SEPARATOR ', ') AS name")
            )
            ->leftJoin("mr_sample_type AS st", "st.sample_id", "ss.sample_id")
            ->where("ss.stl_id", $stylebom_id)
            ->first();
        $selW = explode(",", $data["splview"]->wash);
        $data["wname"] =
            DB::table("mr_wash_type")
                ->whereIn("id", $selW)
                ->pluck("wash_name") ?? null;
        //operations

        $data["operations"] = DB::table("mr_style_operation_n_cost AS oc")
            ->select("o.opr_name")
            ->select(DB::raw("GROUP_CONCAT(o.opr_name SEPARATOR ', ') AS name"))
            ->leftJoin(
                "mr_operation AS o",
                "o.opr_id",
                "oc.mr_operation_opr_id"
            )
            ->where("oc.mr_style_stl_id", $stylebom_id)
            ->first();

        //machines

        $data["machines"] = DB::table("mr_style_sp_machine AS sm")
            ->select(
                DB::raw("GROUP_CONCAT(m.spmachine_name SEPARATOR ', ') AS name")
            )
            ->leftJoin(
                "mr_special_machine AS m",
                "m.spmachine_id",
                "sm.spmachine_id"
            )
            ->where("sm.stl_id", $stylebom_id)
            ->first();

        //style bom information

        $data["styleCatMcats"] = DB::table("mr_stl_bom_n_costing")
            ->leftJoin(
                "mr_material_category",
                "mr_stl_bom_n_costing.mr_material_category_mcat_id",
                "=",
                "mr_material_category.mcat_id"
            )
            ->leftJoin(
                "mr_cat_item",
                "mr_stl_bom_n_costing.mr_cat_item_id",
                "=",
                "mr_cat_item.id"
            )
            ->leftJoin(
                "mr_supplier",
                "mr_stl_bom_n_costing.mr_supplier_sup_id",
                "=",
                "mr_supplier.sup_id"
            )
            ->leftJoin(
                "mr_article",
                "mr_stl_bom_n_costing.mr_article_id",
                "=",
                "mr_article.id"
            )
            ->leftJoin(
                "mr_composition",
                "mr_stl_bom_n_costing.mr_composition_id",
                "=",
                "mr_composition.id"
            )
            ->leftJoin(
                "mr_construction",
                "mr_stl_bom_n_costing.mr_construction_id",
                "=",
                "mr_construction.id"
            )
            ->leftJoin(
                "mr_material_color",
                "mr_stl_bom_n_costing.clr_id",
                "=",
                "mr_material_color.clr_id"
            )
            ->where("mr_stl_bom_n_costing.mr_style_stl_id", $stylebom_id)
            ->get()
            ->groupBy("mcat_name");

        $styleImages = [];

        $data["BomRender"] = view(
            "merch/sample/sampal_bom_add",
            $data
        )->render();

        if (isset($request->export)) {
            $filename = "Sample-Requisition";
            $filename .= ".xlsx";
            return Excel::download(new SampleExport($data), $filename);
        }

        return view("merch/sample/sample_requisition_view", $data);
    }

    public function consumption(Request $request)
    {
        $data = DB::table("mr_style")
            ->select(
                "unit_id",
                "mr_buyer_b_id",
                "stl_id",
                "stl_no",
                "mr_brand_br_id",
                "stl_product_name",
                "prd_type_id",
                "gmt_id",
                "stl_smv",
                "gender",
                "mr_season_se_id",
                "stl_year",
                "stl_img_link",
                "techpack"
            )
            ->where("stl_id", $request->mr_style)
            ->first();
        if ($data != "") {
            $data->sample_id = DB::table("mr_stl_sample")
                ->where("stl_id", $request->mr_style)
                ->pluck("sample_id");

            $data->wash_names = DB::table("mr_stl_wash_type as p")
                ->leftjoin("mr_wash_type as z", "z.id", "p.mr_wash_type_id")
                ->where("p.mr_style_stl_id", $request->mr_style)
                ->pluck("wash_name", "mr_wash_type_id");

            $data->product_size = DB::table("mr_stl_size_group as a")
                ->leftJoin(
                    "mr_product_size as b",
                    "a.mr_product_size_group_id",
                    "b.mr_product_size_group_id"
                )
                ->where("a.mr_style_stl_id", $request->mr_style)
                ->pluck("mr_product_pallete_name", "b.id");
        }

        $data->viewRender = view(
            "merch/sample/sample_requisition_wash",
            compact("data")
        )->render();
        $data->viewRendersize = view(
            "merch/sample/sample_requisition_size",
            compact("data")
        )->render();
        return response()->json($data);
    }

    public function stltrack(Request $request)
    {
        DB::beginTransaction();
        try {
            $status_message = "";
            $trackin_status = false;
            $trackin_status_for_dev = false;
            $trackin_status_for_bulk = false;
            $sample = DB::table("mr_sample_requisition")
                ->where("req_id", $request->splid)
                ->first();
            if (
                $request->sample_types == "2" ||
                $request->sample_types == "3"
            ) {
                $type = "Development";
                if ($request->sample_types == "3") {
                    $type = "Bulk & Development";
                }

                $dev_query = DB::table(
                    "mr_sample_tracking_development_status_history"
                );
                if (isset($request->rawStatus)) {
                    $dev_query->insert([
                        "status" => $request->rawStatus,
                        "role" => 1,
                        "req_id" => $request->splid,
                    ]);

                    $status_message =
                        "Raw Material Availability Check status update";

                    // notification
                    if ($request->rawStatus == "1") {
                        $users = User::permission("Sample Production")->get();
                        if (count($users) != 0) {
                            foreach ($users as $user) {
                                $notification_data = [];
                                $notification_data["sample"] =
                                    $type . " SMP-" . $request->splid;
                                $notification_data["stage"] =
                                    "Sample Production Complete";
                                $notification_data["message"] =
                                    "sample  available in";
                                $notification_data["notifiable_type"] =
                                    "Sample Created";
                                $user->notify(
                                    (new SampleNotification(
                                        $notification_data
                                    ))->delay(now()->addSeconds(2))
                                );
                            }
                        }
                    }
                }
                if (
                    isset($request->productionStatus) &&
                    $request->sample_types != "3"
                ) {
                    $dev_query->insert([
                        "status" => $request->productionStatus,
                        "role" => 2,
                        "req_id" => $request->splid,
                    ]);

                    $status_message =
                        "Sample Production Complete status update";

                    // notification
                    if ($request->productionStatus == "1") {
                        $stage =
                            "Sample Dispatch to buyer and Sample send to test";
                        $message = "sample  available in";

                        $this->buyerWiseNotification(
                            $sample->buyer,
                            $type,
                            $request->splid,
                            $stage,
                            $message
                        );
                    }
                }
                if (isset($request->buyerDispatchStatus)) {
                    $dev_query->insert([
                        "status" => $request->buyerDispatchStatus,
                        "role" => 3,
                        "req_id" => $request->splid,
                    ]);

                    $status_message = "Sample Dispatch to buyer status update";

                    // notification
                    if ($request->buyerDispatchStatus == "1") {
                        $stage = "Buyer Status";
                        $message = "sample  available in";

                        $this->buyerWiseNotification(
                            $sample->buyer,
                            $type,
                            $request->splid,
                            $stage,
                            $message
                        );
                    }
                }
                if (isset($request->testSendStatus)) {
                    $dev_query->insert([
                        "status" => $request->testSendStatus,
                        "role" => 4,
                        "req_id" => $request->splid,
                    ]);

                    $status_message = "Sample send to test status update";

                    // notification
                    if ($request->testSendStatus == "1") {
                        $stage = "Test Status";
                        $message = "sample  available in";

                        $this->buyerWiseNotification(
                            $sample->buyer,
                            $type,
                            $request->splid,
                            $stage,
                            $message
                        );
                    }
                }
                if (isset($request->testStatus)) {
                    $insert_data = [];
                    $insert_data[] = [
                        "status" => $request->testStatus,
                        "role" => 5,
                        "req_id" => $request->splid,
                        "comment" => $request->testComment,
                    ];
                    if ($request->testStatus == "0") {
                        $insert_data[] = [
                            "status" => null,
                            "role" => 2,
                            "req_id" => $request->splid,
                            "comment" => "failed from test",
                        ];
                        $insert_data[] = [
                            "status" => null,
                            "role" => 4,
                            "req_id" => $request->splid,
                            "comment" => "failed from test",
                        ];
                    }
                    $dev_query->insert($insert_data);

                    $status_message = "Test status update";

                    // notification
                    if ($request->testStatus == "1") {
                        $stage = "Test Status";
                        $message = "sample Pass in";

                        $this->buyerWiseNotification(
                            $sample->buyer,
                            $type,
                            $request->splid,
                            $stage,
                            $message
                        );
                    }
                }
                if (isset($request->buyerStatus)) {
                    $insert_data = [];
                    $insert_data[] = [
                        "status" => $request->buyerStatus,
                        "role" => 6,
                        "req_id" => $request->splid,
                        "comment" => $request->buyerComment,
                    ];
                    if ($request->buyerStatus == "0") {
                        $insert_data[] = [
                            "status" => null,
                            "role" => 2,
                            "req_id" => $request->splid,
                            "comment" => "failed from buyer",
                        ];
                        $insert_data[] = [
                            "status" => null,
                            "role" => 3,
                            "req_id" => $request->splid,
                            "comment" => "failed from buyer",
                        ];
                    }
                    $dev_query->insert($insert_data);

                    $status_message = "Buyer Status update";

                    // notification
                    if ($request->buyerStatus == "1") {
                        $stage = "Buyer Status";
                        $message = "sample Pass in";

                        $this->buyerWiseNotification(
                            $sample->buyer,
                            $type,
                            $request->splid,
                            $stage,
                            $message
                        );
                    }
                }

                $dev_data = $dev_query->where("req_id", $request->splid)->get();
                $dev_data = collect($dev_data);
                $test_status =
                    $dev_data->where("role", 5)->last()->status ?? null;
                $buyer_status =
                    $dev_data->where("role", 6)->last()->status ?? null;
                if ($test_status == "1" && $buyer_status == "1") {
                    $trackin_status = true;
                    $trackin_status_for_dev = true;
                }
            }
            if (
                $request->sample_types == "1" ||
                $request->sample_types == "3"
            ) {
                $bulk_query = DB::table(
                    "mr_sample_tracking_bulk_status_history"
                );
                if (isset($request->productionStatus)) {
                    $bulk_query->insert([
                        "status" => $request->productionStatus,
                        "role" => 1,
                        "req_id" => $request->splid,
                    ]);
                    DB::table("mr_sample_tracking_bulk_fail_trace")
                        ->where("req_id", $request->splid)
                        ->delete();

                    $status_message =
                        "Sample Production Complete Status update";
                }
                if (isset($request->bulk_status)) {
                    $sample_data = sample_type_by_id();

                    $insert_data = [];
                    $trace_data = [];

                    foreach ($request->bulk_status as $key => $status) {
                        $comment = $request->comment[$key] ?? null;
                        $insert_data[] = [
                            "sample_id" => $key,
                            "status" => $status,
                            "role" => 2,
                            "comment" => $comment,
                            "req_id" => $request->splid,
                        ];

                        if ($status == "0") {
                            $insert_data[] = [
                                "sample_id" => $key,
                                "status" => null,
                                "role" => 1,
                                "req_id" => $request->splid,
                                "comment" =>
                                    "failed from " .
                                    $sample_data[$key]->sample_name,
                            ];
                            $trace_data[] = [
                                "sample_id" => $key,
                                "req_id" => $request->splid,
                            ];
                        }
                        $status_message =
                            $sample_data[$key]->sample_name . " Status update";
                    }
                    $bulk_query->insert($insert_data);
                    if (!empty($trace_data)) {
                        DB::table("mr_sample_tracking_bulk_fail_trace")->insert(
                            $trace_data
                        );
                    }
                }
                $sample_ids = DB::table("mr_sample_requisition")
                    ->where("req_id", $request->splid)
                    ->first()->sample_type;
                $sample_ids = explode(",", $sample_ids);
                if (!empty($sample_ids)) {
                    $trackin_status = true;
                    $trackin_status_for_bulk = true;
                    $bulk_data = $bulk_query
                        ->where("req_id", $request->splid)
                        ->where("role", 2)
                        ->get();
                    $bulk_data = collect($bulk_data);

                    foreach ($sample_ids as $sample_id) {
                        $sample_status =
                            $bulk_data->where("sample_id", $sample_id)->last()
                                ->status ?? 0;
                        if ($sample_status == 0) {
                            $trackin_status = false;
                            $trackin_status_for_bulk = false;
                        }
                    }
                }
            }
            if ($request->sample_types == "3") {
                $trackin_status = false;
                if ($trackin_status_for_bulk && $trackin_status_for_dev) {
                    $trackin_status = true;
                }
            }
            if ($trackin_status) {
                DB::table("mr_sample_requisition")
                    ->where("req_id", $request->splid)
                    ->update(["tracking_status" => 1]);
            }

            DB::commit();
            return [
                "status" => "success",
                "message" => $status_message,
                "tracking_complete" => $trackin_status,
            ];
        } catch (Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function getArtical(Request $request)
    {
        $artical = collect(
            DB::Select('call mrf_artical("' . $request->sup_id . '")')
        )
            ->pluck("art_name", "id")
            ->toArray();

        return json_encode($artical);
    }
    public function getSampleTypes(Request $request)
    {
        $dev_data = [];
        $bulk_data = [];

        $data = DB::table("mr_sample_requisition")
            ->where("req_id", $request->splid)
            ->first();
        $data->sample_types = isset($data->sample_types)
            ? $data->sample_types
            : 1;

        if ($data->sample_types == 2 || $data->sample_types == 3) {
            $development_data = DB::table(
                "mr_sample_tracking_development_status_history"
            )
                ->where("req_id", $data->req_id)
                ->get();
            $development_data = collect($development_data);

            $dev_data["material_status"] = $development_data
                ->where("role", 1)
                ->last();
            $dev_data["production_status"] = $development_data
                ->where("role", 2)
                ->last();
            $dev_data["buyer_dispatch_status"] = $development_data
                ->where("role", 3)
                ->last();
            $dev_data["test_send_status"] = $development_data
                ->where("role", 4)
                ->last();
            $dev_data["test_status"] = $development_data
                ->where("role", 5)
                ->last();
            $dev_data["buyer_status"] = $development_data
                ->where("role", 6)
                ->last();

            $dev_data["development_data"] = $development_data;
        }

        if ($data->sample_types == 1 || $data->sample_types == 3) {
            $bulk = DB::table("mr_sample_tracking_bulk_status_history as a")
                ->leftJoin("mr_sample_type as b", "a.sample_id", "b.sample_id")
                ->where("a.req_id", $data->req_id)
                ->select("a.*", "b.sample_name")
                ->get();
            $bulk = collect($bulk);

            $sample_ids = explode(",", $data->sample_type);
            $bulk_data["sample_types"] = DB::table("mr_sample_type")
                ->whereIn("sample_id", $sample_ids)
                ->get();
            $bulk_data["production_status"] = $bulk->where("role", 1)->last();
            $bulk_data["other_status"] = $bulk->where("role", 2);

            $bulk_data["fail_sample"] = DB::table(
                "mr_sample_tracking_bulk_fail_trace"
            )
                ->where("req_id", $data->req_id)
                ->get();

            $bulk_data["bulk"] = $bulk;
        }
        $html = view(
            "merch/sample/sample_requisition_tracking",
            compact("data", "dev_data", "bulk_data")
        )->render();

        return $html;
    }

    public function getSampleTypesId(Request $request)
    {
        if (
            isset($request->sample_type) &&
            $request->sample_type != "2" &&
            isset($request->buyer)
        ) {
            return DB::table("mr_sample_type")
                ->where("b_id", $request->buyer)
                ->groupBy("sample_id")
                ->pluck("sample_id");
        }
        return [];
    }

    public function getSampleTrackingHistory(Request $request)
    {
        $dev_data = [];
        $bulk_data = [];

        $data = DB::table("mr_sample_requisition")
            ->where("req_id", $request->splid)
            ->first();
        $data->sample_types = isset($data->sample_types)
            ? $data->sample_types
            : 1;

        if ($data->sample_types == 2 || $data->sample_types == 3) {
            $development_data = DB::table(
                "mr_sample_tracking_development_status_history"
            )
                ->where("req_id", $data->req_id)
                ->get();
            $development_data = collect($development_data);

            $dev_data["development_data"] = $development_data;
        }

        if ($data->sample_types == 1 || $data->sample_types == 3) {
            $bulk = DB::table("mr_sample_tracking_bulk_status_history as a")
                ->leftJoin("mr_sample_type as b", "a.sample_id", "b.sample_id")
                ->where("a.req_id", $data->req_id)
                ->select("a.*", "b.sample_name")
                ->get();
            $bulk = collect($bulk);

            $bulk_data["bulk"] = $bulk;
        }
        $html = view(
            "merch/sample/sample_requisition_tracking_history",
            compact("data", "dev_data", "bulk_data")
        )->render();

        return $html;
    }
    public function sizeGroupAdd(Request $request)
    {
        DB::beginTransaction();
        try {
            DB::table("mr_stl_size_group")->updateOrInsert(
                ["mr_style_stl_id" => $request->mr_style_stl_id],
                [
                    "mr_product_size_group_id" =>
                        $request->mr_product_size_group_id,
                ]
            );

            $data["message"] = "Size Group add Successfully.";
            $data["type"] = "success";
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["message"] = $bug;
            $data["type"] = "error";
            return response()->json($data);
        }
    }
    protected function buyerWiseNotification(
        $buyerId,
        $type,
        $req_id,
        $stage,
        $message
    ) {
        $teams = MrTeam::with("users")
            ->where("mr_buyer_id", $buyerId)
            ->get();

        if (count($teams) == 0) {
            $users = User::where("buyer_permissions", "!=", null)->get();

            $users = collect($users)
                ->map(function ($q) use ($buyerId) {
                    $buyerData = explode(",", $q->buyer_permissions);
                    if (in_array($buyerId, $buyerData)) {
                        return $q;
                    }
                    return null;
                })
                ->filter();
        } else {
            $user_ids = [];
            foreach ($teams as $team) {
                if (isset($team->users)) {
                    foreach ($team->users as $teamuser) {
                        if ($teamuser->user_id) {
                            $user_ids[] = $teamuser->user_id;
                        }
                    }
                }
            }
            $user_ids = array_unique($user_ids);
            $users = [];
            if (count($user_ids) != 0) {
                $users = User::whereIn("id", $user_ids)->get();
            }
        }
        if (count($users) != 0) {
            foreach ($users as $user) {
                $notification_data = [];
                $notification_data["sample"] = $type . " SMP-" . $req_id;
                $notification_data["stage"] = $stage;
                $notification_data["message"] = $message;
                $notification_data["notifiable_type"] = "Sample Created";
                $user->notify(
                    (new SampleNotification($notification_data))->delay(
                        now()->addSeconds(2)
                    )
                );
            }
        }
    }
    public function getSplReqHistory(Request $request)
    {
        $data = [];
        $getSample = DB::table("mr_sample_requisition as a")
            ->join("mr_buyer as b", "a.buyer", "b.b_id")
            ->leftJoin("mr_sample_type as c", "a.sample_type", "c.sample_id")
            ->join("mr_style as d", "a.style", "d.stl_id")
            ->join("mr_product_type as e", "a.product_type", "e.prd_type_id")
            ->join("mr_garment_type as f", "a.garment_type", "f.gmt_id")
            ->where("a.req_id", $request->splid)
            ->where("a.tracking_status", 1)
            ->where("a.deleted_at", null)
            ->orderBy("a.req_id", "desc")
            ->select(
                "b.b_name as buyer",
                "d.stl_no as style",
                "e.prd_type_name as product",
                "f.gmt_name as garment_description",
                "a.color as color",
                "c.sample_name as sample_type",
                "a.quantity as quantity",
                "a.requisition_date as requisition_date",
                "a.send_date as sample_delevary_date",
                "a.req_id as req_id",
                "a.tracking_status as tracking_status",
                "a.sample_types as types"
            )
            ->get();
        $development_data = DB::table(
            "mr_sample_tracking_development_status_history"
        )
            ->where("req_id", $request->splid)
            ->get();
        $development_data = collect($development_data);

        $bulk_data = DB::table("mr_sample_tracking_bulk_status_history as a")
            ->leftJoin("mr_sample_type as b", "a.sample_id", "b.sample_id")
            ->where("req_id", $request->splid)
            ->select("a.*", "b.sample_name")
            ->get();
        $bulk_data = collect($bulk_data);

        $getSample->map(function ($q, $key) use (
            $bulk_data,
            $development_data
        ) {
            $p = [];
            $q->types = $q->types ?? "1";
            if ($q->types == "2" || $q->types == "3") {
                $material_status = "Material Status";
                $production_status = "Production Status";
                $dispatch_buyer = "Dispatch to Buyer";
                $send_test = "Send to Test";
                $test_status = "Test Status";
                $buyer_status = "Buyer Status";
                $p[$material_status] =
                    $development_data
                        ->where("req_id", $q->req_id)
                        ->where("role", 1) ?? null;
                $p[$production_status] =
                    $development_data
                        ->where("req_id", $q->req_id)
                        ->where("role", 2) ?? null;
                $p[$dispatch_buyer] =
                    $development_data
                        ->where("req_id", $q->req_id)
                        ->where("role", 3) ?? null;
                $p[$send_test] =
                    $development_data
                        ->where("req_id", $q->req_id)
                        ->where("role", 4) ?? null;
                $p[$test_status] =
                    $development_data
                        ->where("req_id", $q->req_id)
                        ->where("role", 5) ?? null;
                $p[$buyer_status] =
                    $development_data
                        ->where("req_id", $q->req_id)
                        ->where("role", 6) ?? null;
            }
            if ($q->types == "1" || $q->types == "3") {
                $bulk_o =
                    $bulk_data
                        ->where("req_id", $q->req_id)
                        ->where("role", 2)
                        ->groupBy("sample_name") ?? null;
                $production_status = "Production Status";
                $p[$production_status] =
                    $bulk_data->where("req_id", $q->req_id)->where("role", 1) ??
                    null;
                if (isset($bulk_o)) {
                    foreach ($bulk_o as $key => $item) {
                        $p[$key] = $item;
                    }
                }
            }
            $q->sample = collect($p);
            return $q;
        });
        $data = $getSample;

        $html = view("merch.reports.sample_table", compact("data"))->render();

        return $html;
    }

    public function tna_data(int $req_id)
    {
        $sampleReq = SampleRequisition::findOrFail($req_id);
        // basic tna
        /*$stages = [
            'pattern_collection' => "Pattern Collection",
            'sewing_start' => "Sewing Start",
            'sewing_completed' => "Sewing Completed",
            'buyer_submission' => "Buyer Submission",
        ];*/
        $stages = $this->sample_stage();
        // dd($stages);
        $logs = DB::table('mr_sample_requisition_stage as s')
            ->leftJoin('users as u', 's.created_by', '=', 'u.id')
            ->where('s.requisition_id', $req_id)
            ->select([
                's.stage as name',
                's.action_date as date',
                's.qty',
                's.reject_qty',
                's.remarks',
                's.delivery_status',
                'u.name as created_by',
                's.created_at',
                DB::raw("LOWER(REPLACE(s.stage, ' ', '_')) as stage_key"),
                DB::raw("
                    CASE s.stage
                        WHEN 'Sample Start' THEN 1
                        WHEN 'Cutting' THEN 2
                        WHEN 'Sewing In' THEN 3
                        WHEN 'Sewing Completed' THEN 4
                        WHEN 'Wash Send' THEN 5
                        WHEN 'Wash Receive' THEN 6
                        WHEN 'Finishing' THEN 7
                        WHEN 'Buyer Submission' THEN 8
                        WHEN 'Sample Cancel' THEN 9
                        WHEN 'Sample Close' THEN 10
                        ELSE 0
                    END as status_position
                "),
            ])
            ->get();

        // ---- GROUP + SUM + LATEST PER STAGE ----
        $logsStage = $logs->groupBy('name')
            ->map(function ($items, $stageName) {
                $latest = $items->sortByDesc('date')->first();

                return [
                    'name'       => $stageName,
                    'qty'        => $stageName === 'Sample Start'
                                    ? '-' 
                                    : ($items->sum('qty') ?? 0),
                    'reject_qty' => $stageName === 'Sample Start'
                                    ? '-' 
                                    : ($items->sum('reject_qty') ?? 0),
                    'date'       => $latest->date,
                    'status'     => $latest->delivery_status ?? null,
                    'history'    => $items,
                    'created_by' => $latest->created_by ?? null,
                ];
            });
            

        // ---- BUILD FINAL HISTORY STRUCTURE ----
        $log_history = collect($stages)
            ->mapWithKeys(fn($st) => [
                $st => $logsStage[$st] ?? [
                    'name'       => $st,
                    'qty'        => 0,
                    'reject_qty' => 0,
                    'date'       => null,
                    'status'     => null,
                    'history'    => [],
                    'created_by' => null
                ]
            ])
            ->toArray();


        // ---- INVOICE DATA ----
        $invoice_data = DB::table('mr_sample_courier as c')
            ->leftJoin('users as u','c.created_by','=','u.id')
            ->where('c.order_json_data', 'LIKE', "%".$sampleReq->order_id."%")
            ->select('c.invoice_number','u.name','u.associate_id','c.created_at')
            ->get();

        if ($invoice_data->isNotEmpty()) {

            $first = $invoice_data->first();

            $invoiceItem = [
                'name'       => 'Invoice',
                'date'       => $first->created_at,
                'created_at' => $first->created_at,
                'qty'        => 0,
                'reject_qty' => 0,
                'created_by' => "{$first->name} ({$first->associate_id})",
                'value'      => $invoice_data->pluck('invoice_number')->unique()->implode(', '),
            ];

            $log_history['invoice'] = $invoiceItem;

            $logs->push((object) $invoiceItem);
        }


        // ---- FINAL SORTED HISTORY ----
        $logsHistory = $logs->sortByDesc('created_at')->sortByDesc('status_position')->values();
        // dd($logsHistory);
        $sampleReq->history =  (Object) $log_history;
        $sampleReq->logs = $logsHistory;
        // dd($sampleReq->history);
        return response()->json($sampleReq);
    }

    public function getBuyerSize($bId)
    {
        $getSize = DB::table('mr_product_size as ps')
            ->select(DB::raw('MIN(ps.id) as id'), 'ps.mr_product_pallete_name as name')
            ->leftJoin('mr_product_size_group as psg', 'ps.mr_product_size_group_id', 'psg.id')
            ->where('psg.b_id', $bId)
            ->whereNotNull('ps.mr_product_pallete_name')
            ->where('ps.mr_product_pallete_name', '!=', '-')
            ->groupBy('ps.mr_product_pallete_name')
            ->orderBy('ps.mr_product_pallete_name', 'asc')
            ->get();
        if(count($getSize) == 0 || $bId = 200) {
            $getSize = DB::table('mr_product_size')
            ->select(DB::raw('MIN(id) as id'), 'mr_product_pallete_name as name')
            ->whereNotNull('mr_product_pallete_name')
            ->where('mr_product_pallete_name', '!=', '-')
            ->groupBy('mr_product_pallete_name')
            ->orderBy('mr_product_pallete_name', 'asc')
            ->get();
        }
        return $getSize;
    }

    public function getBuyerBrand($bId)
    {
        $getBrand = DB::table('mr_brand as bra')
            ->select('bra.br_name as name', 'bra.br_id as id')
            ->where('bra.b_id', $bId)
            ->get();
        
        return $getBrand;
    }

    public function ordersOtherData(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $stlWiseWash = DB::table('mr_stl_wash_type as swt')
                ->select('swt.mr_style_stl_id as stl_id', 'wt.id', 'wt.wash_name')
                ->leftJoin('mr_wash_type as wt', 'swt.mr_wash_type_id', 'wt.id')
                ->whereIn('swt.mr_style_stl_id', $request->stl_ids)
                ->get()
                ->groupBy('stl_id');
            // style wise size
            $stlWiseSize = DB::table('mr_stl_size_group as ssg')
                ->select('ssg.mr_style_stl_id as stl_id', 'pz.id as id', 'pz.mr_product_pallete_name as name',
                    DB::raw("'0' as size_qty")
                )
                ->leftJoin('mr_product_size as pz', 'ssg.mr_product_size_group_id', 'pz.mr_product_size_group_id')
                ->whereIn('ssg.mr_style_stl_id', $request->stl_ids)
                ->get()
                ->groupBy('stl_id');

            $getBOM = DB::table('mr_order_bom_costing_booking as bom')
                ->select('bom.order_id', 'i.item_name', 'bom.mr_cat_item_id as item_id', 'bom.id as bom_id', 'bom.item_description', 'bom.mr_supplier_sup_id as sup_id', 'bom.mr_article_id as art_id', 'bom.mr_material_category_mcat_id as cat_id', 
                    DB::raw('((consumption/100)*extra_percent)+consumption AS total_consumption'),
                    DB::raw('NULL as id'),
                    DB::raw('false as status'),
                    DB::raw("'' as in_house_status"),
                    DB::raw("'' as hand_over_date"),
                )
                ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
                ->whereIn('bom.order_id', $request->order_ids)
                ->get()
                ->map(function ($row) {
                    $row->status = false;
                    return $row;
                });

            $orderWiseSupInfo = collect($getBOM)
                ->where('cat_id', 1)
                ->groupBy('order_id')
                ->map(function($items){
                    $fabricItem = $items->sortByDesc('total_consumption')->first();
                    if($fabricItem != null) {
                        return [
                            'sup_id' => $fabricItem->sup_id,
                            'art_id' => $fabricItem->art_id,
                        ];
                    }
                })->filter();

            $orderWiseBOM = collect($getBOM)->groupBy('order_id');

            $orderWisePoSize = DB::table('mr_purchase_order as p')
                ->select(
                    'p.mr_order_entry_order_id as order_id',
                    'pz.id as id',
                    'pz.mr_product_pallete_name as name',
                    DB::raw('0 as size_qty')
                )
                ->leftJoin('mr_po_size_qty as psq', 'p.po_id', '=', 'psq.po_id')
                ->leftJoin('mr_product_size as pz', 'psq.mr_product_size_id', '=', 'pz.id')
                ->whereIn('p.mr_order_entry_order_id', $request->order_ids)
                ->groupBy('p.mr_order_entry_order_id', 'pz.mr_product_pallete_name')
                ->get()
                ->groupBy('order_id');

            $order_info = [];
            foreach ($request->order_style as $key => $ord) {
                $ordStl = json_decode($ord);
                $ordId = $ordStl->order_id;
                $stlId = $ordStl->style_id;
                // bom info
                $bomInfo = $orderWiseBOM[$ordId]??[];
                $items = collect($bomInfo);
                $existingIds = $items->pluck('item_id')->unique()->toArray();
                $fabricItems = [23,739,227];
                $trimsItems = [
                    26 => "Zipper",
                    167 => "Thread",
                    203 => "Button",
                ];
                if (!array_intersect($fabricItems, $existingIds)) {
                    $this->pushItem($items, $ordId, 23, 'Shell', 1);
                }
                
                $trimItemIds = array_keys($trimsItems);
                foreach ($trimItemIds as $key => $id) {
                    if(!in_array($id, $existingIds)) {
                        $this->pushItem($items, $ordId, $id, $trimsItems[$id], 2);
                    }
                }
                $order_info[$ordId] = [
                    'order_id' => $ordId,
                    'sizes' => isset($orderWisePoSize[$ordId])?$orderWisePoSize[$ordId]:($stlWiseSize[$stlId]??[]),
                    'wash_info' => $stlWiseWash[$stlId]??[],
                    'bom_info' => $items->values()->all(),
                    'sup_info' => $orderWiseSupInfo[$ordId]??[]
                ];
            }
            // dd($items->values()->all());
            $data['type'] = 'success';
            $data['values'] = $order_info;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        // dd($data['values']);
        return response()->json($data);
    }

    protected function pushItem(&$items, $orderId, $itemId, $itemName, $catId = 1)
    {
        $items->push((object)[
            'id'               => null,
            'order_id'         => $orderId,
            'item_name'        => $itemName,
            'item_id'          => $itemId,
            'bom_id'           => 0,
            'item_description' => '',
            'sup_id'           => null,
            'art_id'           => null,
            'cat_id'           => $catId,
            'total_consumption'=> 0,
            'status'           => false,
            'in_house_status'  => '',
            'hand_over_date'   => '',
        ]);
    }

    public function styleOtherData(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $unitId = $request->unit_id;
            $units = [
                1 => 'mbm',
                2 => 'ceil',
                3 => 'aql',
            ];
            $unitName = $units[$unitId]??null;
            $stlWiseWash = DB::table('mr_stl_wash_type as swt')
                ->select('swt.mr_style_stl_id as stl_id', 'wt.id', 'wt.wash_name')
                ->leftJoin('mr_wash_type as wt', 'swt.mr_wash_type_id', 'wt.id')
                ->where('swt.mr_style_stl_id', $request->stl_id)
                ->get();

            // style wise size
            $stlWiseSize = DB::table('mr_stl_size_group as ssg')
                ->select('ssg.mr_style_stl_id as stl_id', 'pz.id as id', 'pz.mr_product_pallete_name as name',
                    DB::raw("'0' as size_qty")
                )
                ->leftJoin('mr_product_size as pz', 'ssg.mr_product_size_group_id', 'pz.mr_product_size_group_id')
                ->where('ssg.mr_style_stl_id', $request->stl_id)
                ->get();

            $getBOM = DB::table('mr_stl_bom_n_costing as bom')
                ->select('bom.mr_style_stl_id as stl_id', 'i.item_name', 'bom.mr_cat_item_id as item_id', 'bom.id as bom_id', 'bom.item_description', 'bom.mr_supplier_sup_id as sup_id', 'bom.mr_article_id as art_id', 'bom.mr_material_category_mcat_id as cat_id', 
                    DB::raw('((consumption/100)*extra_percent)+consumption AS total_consumption'),
                    DB::raw('false as status'),
                    DB::raw("'' as in_house_status"),
                    DB::raw("'' as hand_over_date"),
                )
                ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
                ->where('bom.mr_style_stl_id', $request->stl_id)
                ->get()
                ->map(function ($row) {
                    $row->status = false;
                    return $row;
                });

            $fabricItem = collect($getBOM)
                ->where('cat_id', 1)
                ->sortByDesc('total_consumption')->first();
            $stlWiseSupInfo = [
                'sup_id' => $fabricItem->sup_id,
                'art_id' => $fabricItem->art_id,
            ];
            $stlInfo = DB::table('mr_style as stl')
                ->join('mr_product_type as prod', 'prod.prd_type_id', 'stl.prd_type_id')
                ->leftJoin(DB::raw('(
                    SELECT 
                        sc.stl_id, 
                        GROUP_CONCAT(
                            CONCAT("{\"id\":", mc.clr_id, ",\"name\":\"", mc.clr_name, "\"}")
                            SEPARATOR ","
                        ) AS style_colors
                    FROM mr_style_color AS sc
                    JOIN mr_material_color AS mc ON mc.clr_id = sc.clr_id
                    GROUP BY sc.stl_id
                ) as color_data'), 'color_data.stl_id', '=', 'stl.stl_id')
                ->where('stl.stl_id', $request->stl_id)
                ->select(
                    'stl.mr_buyer_b_id as buyer_id',
                    'stl.stl_description',
                    'prod.prd_type_name as item',
                    'stl.prd_type_id as prd_type_id',
                    'stl.gmt_id as gmt_id',
                    'stl.mr_season_se_id as se_id',
                    'stl.gender',
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(stl.unit_wise_stl_smv, '$.$unitName')) as smv"),
                    DB::raw('CONCAT("[", color_data.style_colors, "]") as style_colors_json')
                )
                ->first();

            $style_info = [
                'stl_info' => $stlInfo,
                'sizes' => ($stlWiseSize??[]),
                'wash_info' => $stlWiseWash??[],
                'bom_info' => $getBOM??[],
                'sup_info' => $stlWiseSupInfo??[]
            ];
            $data['type'] = 'success';
            $data['values'] = $style_info;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        // dd($data['values']);
        return response()->json($data);
    }

    public function orderOtherData(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $ordId = $request->order_id;
            $unitId = $request->unit_id;
            $units = [
                1 => 'mbm',
                2 => 'ceil',
                3 => 'aql',
            ];
            $unitName = $units[$unitId]??null;
            $stlWiseWash = DB::table('mr_stl_wash_type as swt')
                ->select('swt.mr_style_stl_id as stl_id', 'wt.id', 'wt.wash_name')
                ->leftJoin('mr_wash_type as wt', 'swt.mr_wash_type_id', 'wt.id')
                ->where('swt.mr_style_stl_id', $request->stl_id)
                ->get();

            // style wise size
            $stlWiseSize = DB::table('mr_stl_size_group as ssg')
                ->select('ssg.mr_style_stl_id as stl_id', 'pz.id as id', 'pz.mr_product_pallete_name as name',
                    DB::raw("'0' as size_qty")
                )
                ->leftJoin('mr_product_size as pz', 'ssg.mr_product_size_group_id', 'pz.mr_product_size_group_id')
                ->where('ssg.mr_style_stl_id', $request->stl_id)
                ->get();

            $getBOM = DB::table('mr_order_bom_costing_booking as bom')
                ->select('bom.order_id', 'i.item_name', 'bom.mr_cat_item_id as item_id', 'bom.id as bom_id', 'bom.item_description', 'bom.mr_supplier_sup_id as sup_id', 'bom.mr_article_id as art_id', 'bom.mr_material_category_mcat_id as cat_id', 
                    DB::raw('((consumption/100)*extra_percent)+consumption AS total_consumption'),
                    DB::raw('NULL as id'),
                    DB::raw('false as status'),
                    DB::raw("'' as in_house_status"),
                    DB::raw("'' as hand_over_date"),
                )
                ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
                ->where('bom.order_id', $request->order_id)
                ->get()
                ->map(function ($row) {
                    $row->status = false;
                    return $row;
                });

            $fabricItem = collect($getBOM)
                ->where('cat_id', 1)
                ->sortByDesc('total_consumption')->first();
            $stlWiseSupInfo = [
                'sup_id' => $fabricItem->sup_id??null,
                'art_id' => $fabricItem->art_id??null,
            ];
            $stlInfo = DB::table('mr_style as stl')
                ->join('mr_product_type as prod', 'prod.prd_type_id', 'stl.prd_type_id')
                ->leftJoin(DB::raw('(
                    SELECT 
                        sc.stl_id, 
                        GROUP_CONCAT(
                            CONCAT("{\"id\":", mc.clr_id, ",\"name\":\"", mc.clr_name, "\"}")
                            SEPARATOR ","
                        ) AS style_colors
                    FROM mr_style_color AS sc
                    JOIN mr_material_color AS mc ON mc.clr_id = sc.clr_id
                    GROUP BY sc.stl_id
                ) as color_data'), 'color_data.stl_id', '=', 'stl.stl_id')
                ->where('stl.stl_id', $request->stl_id)
                ->select(
                    'stl.mr_buyer_b_id as buyer_id',
                    'stl.stl_description',
                    'prod.prd_type_name as item',
                    'stl.prd_type_id as prd_type_id',
                    'stl.gmt_id as gmt_id',
                    'stl.mr_season_se_id as se_id',
                    'stl.gender',
                    'stl.mr_brand_br_id',
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(stl.unit_wise_stl_smv, '$.$unitName')) as smv"),
                    DB::raw('CONCAT("[", color_data.style_colors, "]") as style_colors_json')
                )
                ->first();
            $orderWisePoSize = DB::table('mr_purchase_order as p')
                ->select(
                    'p.mr_order_entry_order_id as order_id',
                    'pz.id as id',
                    'pz.mr_product_pallete_name as name',
                    DB::raw('0 as size_qty')
                )
                ->leftJoin('mr_po_size_qty as psq', 'p.po_id', '=', 'psq.po_id')
                ->leftJoin('mr_product_size as pz', 'psq.mr_product_size_id', '=', 'pz.id')
                ->where('p.mr_order_entry_order_id', $request->order_id)
                ->groupBy('p.mr_order_entry_order_id', 'pz.mr_product_pallete_name')
                ->get();
            // bom info
            $items = collect($getBOM);
            $existingIds = $items->pluck('item_id')->unique()->toArray();
            $fabricItems = [23,739,227];
            $trimsItems = [
                26 => "Zipper",
                167 => "Thread",
                203 => "Button",
            ];
            if (!array_intersect($fabricItems, $existingIds)) {
                $this->pushItem($items, $ordId, 23, 'Shell', 1);
            }
            
            $trimItemIds = array_keys($trimsItems);
            foreach ($trimItemIds as $key => $id) {
                if(!in_array($id, $existingIds)) {
                    $this->pushItem($items, $ordId, $id, $trimsItems[$id], 2);
                }
            }

            $style_info = [
                'stl_info' => $stlInfo,
                'sizes' => (isset($orderWisePoSize) && count($orderWisePoSize) > 0)?$orderWisePoSize:($stlWiseSize??[]),
                'wash_info' => $stlWiseWash??[],
                'bom_info' => $items->values()->all(),
                'sup_info' => $stlWiseSupInfo??[]
            ];
            $data['type'] = 'success';
            $data['values'] = $style_info;
            // dd($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        // dd($data['values']);
        return response()->json($data);
    }

    public function getReqHistory(Request $request)
    {
        $data['type'] = 'error';
        try {
            $getStage = DB::table('mr_sample_requisition_stage')
                ->where('requisition_id', $request->req_id)
                ->where('stage', $request->stage)
                ->where('action_date', $request->delivery_date)
                ->pluck('qty')
                ->first()??0;
            $data['type'] = 'success';
            $data['value'] = $getStage;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function sample_stage()
    {
        return [
            'Sample Start',
            'Cutting',
            'Sewing In',
            'Sewing Completed',
            'Wash Send',
            'Wash Receive',
            'Finishing',
            'Buyer Submission',
        ];
    }

    public function getReqStatus(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $stageData = [
                // 'Sample Start',
                'PCD Failed',
                // 'Sample Cancel',
                // 'Sample Close',
                'Cutting',
                'Sewing In',
                'Sewing Completed',
                'Wash Send',
                'Wash Receive',
                'Finishing',
                'Buyer Submission',
            ];

            $getStage = DB::table('mr_sample_requisition_stage as s')
                ->select(
                    's.stage',
                    's.action_date',
                    DB::raw("SUM(s.qty) as total_qty"),
                    DB::raw("SUM(s.reject_qty) as total_reject_qty"),
                    DB::raw("
                        CASE 
                            WHEN s.action_date = '{$request->delivery_date}' 
                            THEN s.exclude_status
                            ELSE 0 
                        END as exclude_status
                    "),
                    DB::raw("
                        SUM(
                            CASE 
                                WHEN s.action_date = '{$request->delivery_date}' 
                                THEN s.qty 
                                ELSE 0 
                            END
                        ) as qty
                    "),
                    DB::raw("
                        SUM(
                            CASE 
                                WHEN s.action_date = '{$request->delivery_date}' 
                                THEN s.reject_qty 
                                ELSE 0 
                            END
                        ) as reject_qty
                    "),
                    DB::raw("
                        MAX(
                            CASE 
                                WHEN s.action_date = '{$request->delivery_date}' 
                                THEN s.remarks 
                            END
                        ) as remarks
                    ")
                ) 
                ->selectRaw("
                    MAX(CASE WHEN s.action_date = ? THEN s.exclude_status ELSE 0 END) as exclude_status
                ", [
                    $request->delivery_date
                ])
                ->where('s.requisition_id', $request->req_id)
                ->groupBy('s.stage')
                ->get()
                ->keyBy('stage');
            // dd($getStage);
            $stages = [];
            foreach ($stageData as $key => $value) {
                if(isset($getStage[$value])) {
                    $stage = $getStage[$value];

                    if($stage->exclude_status == '0') {
                        $stage->exclude_status = false;
                    } else {
                        $stage->exclude_status = true;
                    }
                }else{
                    $stage = [
                        'stage' => $value,
                        'remarks' => null,
                        'qty' => null,
                        'reject_qty' => null,
                        'total_qty' => null,
                        'total_reject_qty' => null,
                        'exclude_status' => 0
                    ];
                }
                $stages[] = $stage;

            }
            // dd($stages);
            $data['type'] = 'success';
            $data['stages'] = $stages;
            $data['sample_start'] = 0;
            $data['sample_start_date'] = isset($getStage['Sample Start'])?$getStage['Sample Start']->action_date:null;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
