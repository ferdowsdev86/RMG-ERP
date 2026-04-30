<?php

namespace App\Http\Controllers\Merch\Sample;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SampleDashboardController extends Controller
{
    private function dateRange($month, $year): array
    {
        return [
            Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString(),
            Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString(),
        ];
    }

    private function resolvedUnitFilter($requestedUnit = null)
    {
        $user = auth()->user();

        if (!$user) {
            return [-1];
        }

        $allowedUnitsRaw = method_exists($user, 'unit_permissions')
            ? $user->unit_permissions()
            : [];

        $allowedUnits = collect(is_array($allowedUnitsRaw) ? $allowedUnitsRaw : explode(',', (string) $allowedUnitsRaw))
            ->map(fn($id) => (int) $id)
            ->filter(fn($id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        if (empty($allowedUnits)) {
            return [-1];
        }

        // If user selected a unit, it must belong to allowed unit permissions.
        if ($requestedUnit) {
            $requestedUnit = (int) $requestedUnit;
            return in_array($requestedUnit, $allowedUnits, true) ? $requestedUnit : [-1];
        }

        // No selected unit: allow only units from user's permissions.
        return $allowedUnits;
    }

    private function applyUnitFilter($query, string $column, $unitFilter)
    {
        if (is_array($unitFilter)) {
            return $query->whereIn($column, $unitFilter);
        }

        return $query->where($column, $unitFilter);
    }

    public function summary(Request $request)
    {
        $month = (int) ($request->month ?? Carbon::now()->month);
        $year  = (int) ($request->year  ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;

        // Total orders: requisitions with required_date in the selected month
        $totalOrders = DB::table('mr_sample_requisition')
            ->whereNull('deleted_at')
            ->whereBetween('required_date', [$start, $end])
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('buyer', $buyer))
            ->sum('quantity');

        // Submissions: Buyer Submission stage action_date within the month
        $submitted = DB::table('mr_sample_requisition as msr')
            ->join('mr_sample_requisition_stage as s', function ($j) use ($start, $end) {
                $j->on('s.requisition_id', '=', 'msr.req_id')
                  ->where('s.stage', 'Buyer Submission')
                  ->whereBetween('s.action_date', [$start, $end]);
            })
            ->whereNull('msr.deleted_at')
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->sum('s.qty');


            $thismonthreqsub = DB::table('mr_sample_requisition as msr')
            ->join('mr_sample_requisition_stage as s', function ($j) use ($start, $end) {
                $j->on('s.requisition_id', '=', 'msr.req_id')
                  ->where('s.stage', 'Buyer Submission')
                  ->whereBetween('s.action_date', [$start, $end])
                  ->whereBetween('msr.required_date', [$start, $end]);
            })
            ->whereNull('msr.deleted_at')
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->sum('s.qty');

        // PCD fail count: distinct SRF that has stage = PCD Failed in selected period
        $pcdFailCount = DB::table('mr_sample_requisition_stage as s')
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
            ->whereNull('msr.deleted_at')
            ->where('s.stage', 'PCD Failed')
            ->whereBetween('s.action_date', [$start, $end])
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->distinct('s.requisition_id')
            ->count('s.requisition_id');

        // Rejections: sum of reject_qty from stages with action_date in the month
        $rejectionCount = DB::table('mr_sample_requisition_stage as s')
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
            ->whereNull('msr.deleted_at')
            ->where('s.reject_qty', '>', 0)
            ->whereBetween('s.action_date', [$start, $end])
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->sum('s.reject_qty');

        // Wash pending: send qty within the month minus received qty for those same requisitions
        $washSendQty = DB::table('mr_sample_requisition_stage as ws')
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 'ws.requisition_id')
            ->whereNull('msr.deleted_at')
            ->where('ws.stage', 'Wash Send')
            ->whereBetween('ws.action_date', [$start, $end])
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->sum('ws.qty');

        $washReqIds = DB::table('mr_sample_requisition_stage as ws')
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 'ws.requisition_id')
            ->whereNull('msr.deleted_at')
            ->where('ws.stage', 'Wash Send')
            ->whereBetween('ws.action_date', [$start, $end])
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->pluck('ws.requisition_id');

        $washRecvQty = $washReqIds->isEmpty() ? 0 :
            DB::table('mr_sample_requisition_stage')
                ->where('stage', 'Wash Receive')
                ->whereIn('requisition_id', $washReqIds)
                ->sum('qty');

        return response()->json([
            'total_orders'      => (int) $totalOrders,
            'total_submissions' => (int) $submitted,
            'balance'           => (int) ($totalOrders - $thismonthreqsub),
            'pcd_fail_count'    => $pcdFailCount,
            'rejection_count'   => (int) $rejectionCount,
            'wash_pending'      => max(0, (int) $washSendQty - (int) $washRecvQty),
        ]);
    }

    public function orderSubmission(Request $request)
    {
        $year  = (int) ($request->year ?? Carbon::now()->year);
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;

        // Orders by month using required_date
        $orders = DB::table('mr_sample_requisition')
            ->selectRaw('MONTH(required_date) as m, SUM(quantity) as cnt')
            ->whereNull('deleted_at')
            ->whereYear('required_date', $year)
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('buyer', $buyer))
            ->groupByRaw('MONTH(required_date)')
            ->pluck('cnt', 'm');

        // Stage-based counts by action_date
        $stageQty = function (string $stage) use ($year, $unit, $buyer) {
            return DB::table('mr_sample_requisition_stage as s')
                ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
                ->selectRaw('MONTH(s.action_date) as m, COUNT(DISTINCT s.requisition_id) as cnt')
                ->where('s.stage', $stage)
                ->whereYear('s.action_date', $year)
                ->whereNull('msr.deleted_at')
                ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
                ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
                ->groupByRaw('MONTH(s.action_date)')
                ->pluck('cnt', 'm');
        };

        $submissions = $stageQty('Buyer Submission');
        $pcdFailed   = $stageQty('PCD Failed');
        $washSend    = $stageQty('Wash Send');
        $washRecv    = $stageQty('Wash Receive');

        $rejections = DB::table('mr_sample_requisition_stage as s')
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
            ->selectRaw('MONTH(s.action_date) as m, COUNT(DISTINCT s.requisition_id) as cnt')
            ->where('s.reject_qty', '>', 0)
            ->whereYear('s.action_date', $year)
            ->whereNull('msr.deleted_at')
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->groupByRaw('MONTH(s.action_date)')
            ->pluck('cnt', 'm');

        $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $rows = [];
        for ($m = 1; $m <= 12; $m++) {
            $rows[] = [
                'label'      => $labels[$m - 1],
                'orders'     => (int) ($orders[$m]      ?? 0),
                'submission' => (int) ($submissions[$m] ?? 0),
                'pcd_failed' => (int) ($pcdFailed[$m]   ?? 0),
                'wash_send'  => (int) ($washSend[$m]    ?? 0),
                'wash_recv'  => (int) ($washRecv[$m]    ?? 0),
                'rejection'  => (int) ($rejections[$m]  ?? 0),
            ];
        }

        return response()->json($rows);
    }

    public function pcdFails(Request $request)
    {
        $month = (int) ($request->month ?? Carbon::now()->month);
        $year  = (int) ($request->year  ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;

        $details = DB::table('mr_sample_requisition_stage as s')
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
            ->select('msr.req_no', 'mb.b_shortname as buyer', 'ms.stl_no as style',
                     'mbr.br_name as brand', 'msr.quantity', 'msr.pcd',
                     DB::raw("(
                        SELECT ss.action_date
                        FROM mr_sample_requisition_stage ss
                        WHERE ss.requisition_id = msr.req_id
                          AND ss.stage = 'Sewing Start'
                        ORDER BY ss.id DESC
                        LIMIT 1
                     ) as sewing_start_date"),
                     DB::raw("(
                        SELECT sc.action_date
                        FROM mr_sample_requisition_stage sc
                        WHERE sc.requisition_id = msr.req_id
                          AND sc.stage = 'Sewing Completed'
                        ORDER BY sc.id DESC
                        LIMIT 1
                     ) as sewing_completed_date"),
                     DB::raw('COALESCE(s.remarks, "") as remark'),
                     DB::raw('DATEDIFF(CURDATE(), COALESCE(msr.pcd, s.action_date)) as days_overdue'))
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->whereNull('msr.deleted_at')
            ->where('s.stage', 'PCD Failed')
            ->whereBetween('s.action_date', [$start, $end])
            ->whereRaw('s.id = (
                SELECT MAX(s2.id)
                FROM mr_sample_requisition_stage s2
                WHERE s2.requisition_id = s.requisition_id
                  AND s2.stage = "PCD Failed"
            )')
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->orderBy('s.action_date', 'desc')
            ->get();

        return response()->json([
            'summary' => ['count' => $details->count(), 'total_qty' => $details->sum('quantity')],
            'details' => $details,
        ]);
    }

    public function submissionDetail(Request $request)
    {
        $month = (int) ($request->month ?? Carbon::now()->month);
        $year  = (int) ($request->year  ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;

        $details = DB::table('mr_sample_requisition as msr')
            ->select('msr.req_no', 'mb.b_shortname as buyer', 'ms.stl_no as style',
                     'mbr.br_name as brand', DB::raw('SUM(s.qty) as qty'),
                     's.action_date', 'msr.required_date')
            ->join('mr_sample_requisition_stage as s', 's.requisition_id', '=', 'msr.req_id')
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->where('s.stage', 'Buyer Submission')
            ->whereBetween('s.action_date', [$start, $end])
            ->whereNull('msr.deleted_at')
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->groupBy('msr.req_id', 'msr.req_no', 'mb.b_shortname', 'ms.stl_no', 'mbr.br_name', 's.action_date', 'msr.required_date')
            ->orderBy('s.action_date', 'desc')
            ->get();

        return response()->json([
            'summary' => ['count' => $details->count(), 'total_qty' => $details->sum('qty')],
            'details' => $details,
        ]);
    }

    public function rejections(Request $request)
    {
        $month = (int) ($request->month ?? Carbon::now()->month);
        $year  = (int) ($request->year  ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;

        $details = DB::table('mr_sample_requisition as msr')
            ->select('msr.req_no', 'mb.b_shortname as buyer', 'ms.stl_no as style',
                     'mbr.br_name as brand', 's.stage',
                     DB::raw('SUM(s.reject_qty) as reject_qty'))
            ->join('mr_sample_requisition_stage as s', 's.requisition_id', '=', 'msr.req_id')
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->where('s.reject_qty', '>', 0)
            ->whereBetween('s.action_date', [$start, $end])
            ->whereNull('msr.deleted_at')
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->groupBy('msr.req_id', 'msr.req_no', 'mb.b_shortname', 'ms.stl_no', 'mbr.br_name', 's.stage')
            ->orderByDesc(DB::raw('SUM(s.reject_qty)'))
            ->get();

        return response()->json([
            'summary' => ['count' => $details->count(), 'total_reject_qty' => $details->sum('reject_qty')],
            'details' => $details,
        ]);
    }

    public function washTracking(Request $request)
    {
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;

        $details = DB::table('mr_sample_requisition as msr')
            ->selectRaw("
                msr.req_no                         as requisition_no,
                COALESCE(mb.b_shortname, '—')      as buyer,
                COALESCE(ms.stl_no, '—')           as style,
                COALESCE(mbr.br_name, '—')         as brand,
                (SELECT MIN(ws.action_date) FROM mr_sample_requisition_stage ws
                    WHERE ws.requisition_id = msr.req_id AND ws.stage = 'Wash Send') as send_date,
                COALESCE((SELECT SUM(ws.qty) FROM mr_sample_requisition_stage ws
                    WHERE ws.requisition_id = msr.req_id AND ws.stage = 'Wash Send'), 0) as send_qty,
                COALESCE((SELECT SUM(wr.qty) FROM mr_sample_requisition_stage wr
                    WHERE wr.requisition_id = msr.req_id AND wr.stage = 'Wash Receive'), 0) as receive_qty,
                DATEDIFF(CURDATE(),
                    (SELECT MIN(ws.action_date) FROM mr_sample_requisition_stage ws
                     WHERE ws.requisition_id = msr.req_id AND ws.stage = 'Wash Send')
                ) as days_pending
            ")
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->whereNull('msr.deleted_at')
            ->whereExists(fn($q) => $q->select(DB::raw(1))
                ->from('mr_sample_requisition_stage as ws')
                ->whereColumn('ws.requisition_id', 'msr.req_id')
                ->where('ws.stage', 'Wash Send'))
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->orderByRaw("
                (SELECT MIN(ws.action_date) FROM mr_sample_requisition_stage ws
                 WHERE ws.requisition_id = msr.req_id AND ws.stage = 'Wash Send') ASC
            ")
            ->get()
            ->map(function ($row) {
                $row->balance = (int) $row->send_qty - (int) $row->receive_qty;
                $row->status  = ($row->balance > 0 && $row->days_pending >= 3) ? 'overdue'
                              : ($row->balance > 0 ? 'pending' : 'complete');
                return $row;
            })
            ->filter(fn($row) => $row->balance > 0)
            ->sortByDesc('days_pending')
            ->values();

        return response()->json([
            'summary' => [
                'total_send'    => $details->sum('send_qty'),
                'total_receive' => $details->sum('receive_qty'),
                'balance'       => $details->sum('balance'),
                'overdue_count' => $details->where('status', 'overdue')->count(),
            ],
            'details' => $details,
        ]);
    }

    public function production(Request $request)
    {
        $month = (int) ($request->month ?? Carbon::now()->month);
        $year  = (int) ($request->year  ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;

        // ── Query 1: Required Qty grouped by required_date ──────────────────
        $requiredByDate = DB::table('mr_sample_requisition as msr')
            ->selectRaw('DATE(msr.required_date) as d, SUM(msr.quantity) as required_qty')
            ->whereBetween('msr.required_date', [$start, $end])
            ->whereNull('msr.deleted_at')
            ->whereNotNull('msr.required_date')
            ->where('msr.quantity', '>', 0)
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->groupByRaw('DATE(msr.required_date)')
            ->pluck('required_qty', 'd');

        // ── Query 2: Achievement (Sewing Completed) grouped by action_date ──
        $achievementByDate = DB::table('mr_sample_requisition_stage as s')
    ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
    ->selectRaw(
        'DATE(s.action_date) as d,
         SUM(CASE WHEN s.exclude_status = 0 THEN s.qty ELSE 0 END) as sewing_completed,
         SUM(s.qty) as total_achievement,
         SUM( msr.stl_smv * s.qty) as total_produce_minute,
         ROUND(
           SUM(msr.stl_smv * s.qty) /
           NULLIF(SUM(CASE WHEN s.exclude_status = 0 THEN s.qty ELSE 0 END), 0)
         , 2) as avg_smv'
    )
    ->where('s.stage', 'Sewing Completed')
    ->where('s.qty', '>', 0)
    ->whereBetween('s.action_date', [$start, $end])
    ->whereNull('msr.deleted_at')
    ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
    ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
    ->groupByRaw('DATE(s.action_date)')
    ->get()
    ->keyBy('d');

    // dd($achievementByDate);
    // $xx=array_sum($achievementByDate->all('total_produce_minute'));

        // ── Target (manpower & working hours) ────────────────────────────────
        $targetRecords = DB::table('mr_sample_daily_targets as msdt')
            ->whereBetween('msdt.target_date', [$start, $end])
            ->when($unit, fn($q) => $this->applyUnitFilter($q, 'msdt.unit_id', $unit))
            ->get()
            ->groupBy(fn($item) => date('Y-m-d', strtotime($item->target_date)));

        // ── Merge: iterate every date in the month ───────────────────────────
        $allDates = collect();
        $cursor   = Carbon::parse($start);
        $endDate  = Carbon::parse($end);
        while ($cursor->lte($endDate)) {
            $allDates->push($cursor->toDateString());
            $cursor->addDay();
        }

        $totalSmvQty   = 0;
        $totalCapacity = 0;

        $rows = $allDates->map(function ($date) use ($requiredByDate, $achievementByDate, $targetRecords, &$totalSmvQty, &$totalCapacity) {
            $req  = $requiredByDate->get($date, 0);
            $ach  = $achievementByDate->get($date);
            $dailyTargets     = $targetRecords->get($date, collect());
            $target           = $dailyTargets->sum('target');
            $mp               = (float) $dailyTargets->sum('manpower');
            $wh               = (float) $dailyTargets->sum('working_hr');
            $sewingCompleted  = $ach ? (float) $ach->sewing_completed  : 0;
            $totalAchievement = $ach ? (float) $ach->total_achievement : 0;
            $totalProduceMinute = $ach ? (float) $ach->total_produce_minute : 0;
            $avgSmv           = $ach ? (float) $ach->avg_smv : 0;
            $requiredQty      = (float) $req;
            $remarks          = (string) $dailyTargets->pluck('remarks')->filter()->implode(', ');

            $capacity = $mp * $wh * 60;
            $smvQty   = $avgSmv * $sewingCompleted;

            if ($capacity > 0 && $smvQty > 0) {
                $totalSmvQty   += $smvQty;
                $totalCapacity += $capacity;
            }

            return [
                'date'              => Carbon::parse($date)->format('d-M'),
                'required_qty'      => $requiredQty,
                'target'            => $target,
                'sewing_completed'  => $sewingCompleted,
                'total_achievement' => $totalAchievement,
                'avg_smv'           => $avgSmv,
                'mp'                => round($mp, 2),
                'wh'                => round($wh, 2),
                'output_person'     => $mp > 0 ? round($sewingCompleted / $mp, 2) : 0,
                'remarks'           => $remarks,
                'balance'           => $target - $sewingCompleted,
                'efficiency'        => ($mp > 0 && $wh > 0 && $avgSmv > 0 && $sewingCompleted > 0)
                    ? round($smvQty / $capacity * 100, 2)
                    : 0,
            ];
        })->filter(fn($r) => $r['required_qty'] > 0 || $r['sewing_completed'] > 0)->values();
        $totalRequired  = $requiredByDate->sum();
        $totalTarget    = $targetRecords->flatten()->sum('target');
        $totalCompleted = $achievementByDate->sum('sewing_completed');
        $totalAch       = $achievementByDate->sum('total_achievement');
        $totalProduceMinute = $achievementByDate->sum('total_produce_minute');
        $totalAvgSmv = ($totalCompleted > 0 && $totalProduceMinute > 0)
            ? round($totalProduceMinute / $totalCompleted, 2)
            : 0;
    //   dd($achievementByDate,$totalProduceMinute,$totalAvgSmv,$totalCompleted);
        return response()->json([
            'summary' => [
                'total_production' => (int) $totalCompleted,
                'total_required'   => (int) $totalRequired,
                'totalTarget'      => (int) $totalTarget,
                'total_achievement'=> (int) $totalAch,
                'avg_smv'          => $totalAvgSmv,
                'balance'          => (int) ($totalTarget - $totalCompleted),
                'efficiency'       => $totalCapacity > 0
                    ? round($totalSmvQty / $totalCapacity * 100, 2)
                    : 0,
            ],
            'details' => $rows,
        ]);
    }

    public function buyerBrandSummary(Request $request)
    {
        $month = (int) ($request->month ?? Carbon::now()->month);
        $year  = (int) ($request->year  ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;
        $prevEnd   = Carbon::parse($start)->subDay()->toDateString();
        $prevStart = Carbon::parse($prevEnd)->startOfMonth()->toDateString();

// ── Query 1: Required qty per buyer+brand ──
$required = DB::table('mr_sample_requisition as msr')
    ->selectRaw("
        mb.b_id                       as buyer_id,
        mbr.br_id                     as brand_id,
        COALESCE(mb.b_shortname, '—') as buyer,
        COALESCE(mbr.br_name, '—')    as brand,
        SUM(msr.quantity)             as required_qty
    ")
    ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
    ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
    ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
    ->whereNull('msr.deleted_at')
    ->whereBetween('msr.required_date', [$start, $end])
    ->where('msr.quantity', '>', 0)
    ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
    ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
    ->groupByRaw('mb.b_id, mb.b_shortname, mbr.br_id, mbr.br_name')
    ->get();

// ── Query 2: This month submissions ──
$thisMonthSubs = DB::table('mr_sample_requisition_stage as s')
    ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
    ->selectRaw('mb.b_id as buyer_id, mbr.br_id as brand_id, SUM(s.qty) as this_month_sub')
    ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
    ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
    ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
    ->where('s.stage', 'Buyer Submission')
    ->whereBetween('s.action_date', [$start, $end])
    ->whereBetween('msr.required_date', [$start, $end])
    ->whereNull('msr.deleted_at')
    ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
    ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
    ->groupByRaw('mb.b_id, mbr.br_id')
    ->get()
    ->keyBy(fn($r) => ($r->buyer_id ?? '') . '_' . ($r->brand_id ?? ''));

// ── Query 3: Previous month submissions ──
$subs = DB::table('mr_sample_requisition_stage as s')
    ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
    ->selectRaw('mb.b_id as buyer_id, mbr.br_id as brand_id, SUM(s.qty) as sub_qty')
    ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
    ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
    ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
    ->where('s.stage', 'Buyer Submission')
    ->whereBetween('s.action_date', [$start, $end])
    ->whereBetween('msr.required_date', [$prevStart, $prevEnd])
    ->whereNull('msr.deleted_at')
    ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
    ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
    ->groupByRaw('mb.b_id, mbr.br_id')
    ->get()
    ->keyBy(fn($r) => ($r->buyer_id ?? '') . '_' . ($r->brand_id ?? ''));

// ── Query 4: All balance ──
$allbalance = DB::table('mr_sample_requisition as msr')
    ->selectRaw('
        mb.b_id   as buyer_id,
        mbr.br_id as brand_id,
        SUM(GREATEST(msr.quantity - COALESCE(msr.delivery_qty, 0), 0)) as quantity
    ')
    ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
    ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
    ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
    ->where('msr.required_date', '<=', $end)
    ->whereNull('msr.deleted_at')
    ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
    ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
    ->groupByRaw('mb.b_id, mbr.br_id')
    ->get()
    ->keyBy(fn($r) => ($r->buyer_id ?? '') . '_' . ($r->brand_id ?? ''));

// ── Merge ──
$rows = $required->map(function ($r) use ($thisMonthSubs, $subs, $allbalance) {
    $key           = ($r->buyer_id ?? '') . '_' . ($r->brand_id ?? '');
    $thismonthSub  = (int) ($thisMonthSubs->get($key)->this_month_sub ?? 0);
    $prevSub       = (int) ($subs->get($key)->sub_qty ?? 0);
    $allbalanceqty = (int) ($allbalance->get($key)->quantity ?? 0); // ✅ ঠিক করা

    return [
        'buyer_id'            => $r->buyer_id,
        'brand_id'            => $r->brand_id,
        'buyer'               => $r->buyer,
        'brand'               => $r->brand,
        'required_qty'        => (int) $r->required_qty,
        'prev_month_sub'      => $prevSub,
        'present_month_sub'   => $thismonthSub,
        'this_month_balance'  => (int) $r->required_qty - $thismonthSub,
        'total_submission'    => $prevSub + $thismonthSub,
        'allbalance'          => $allbalanceqty, // ✅ ঠিক করা (আগে পুরো collection ছিল)
    ];
})
->sort(function ($a, $b) {
    $cmp = strcmp($a['buyer'], $b['buyer']);
    return $cmp !== 0 ? $cmp : ((int) $b['required_qty'] - (int) $a['required_qty']);
})
->values();

        return response()->json($rows);
    }

    public function balanceDetails(Request $request)
    {
        $month   = (int) ($request->month    ?? Carbon::now()->month);
        $year    = (int) ($request->year     ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit    = $this->resolvedUnitFilter($request->unit);
        $buyerId = $request->buyer_id ?: null;
        $brandId = $request->brand_id ?: null;

        $stageQty = fn(string $stage) => "COALESCE((
            SELECT SUM(s.qty) FROM mr_sample_requisition_stage s
            WHERE s.requisition_id = msr.req_id AND s.stage = '{$stage}'
        ), 0)";

        $rows = DB::table('mr_sample_requisition as msr')
            ->selectRaw("
                msr.req_no,
                msr.required_date,
                COALESCE(mb.b_shortname, '—') as buyer,
                COALESCE(ms.stl_no, '—')      as style,
                COALESCE(mbr.br_name, '—')    as brand,
                msr.quantity,
                COALESCE(msr.delivery_qty, 0) as delivery_qty,
                {$stageQty('Cutting')}          as cutting,
                {$stageQty('Sewing Completed')} as sewing,
                {$stageQty('Wash Send')}        as wash_send,
                {$stageQty('Wash Receive')}     as wash_recv,
                {$stageQty('Finishing')}        as finishing,
                {$stageQty('Buyer Submission')} as submitted_qty,
                COALESCE((
                    SELECT s.remarks FROM mr_sample_requisition_stage s
                    WHERE s.requisition_id = msr.req_id
                    ORDER BY s.id DESC LIMIT 1
                ), '') as remarks
            ")
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->whereNull('msr.deleted_at')
            ->where('msr.required_date', '<=', $end)
            ->where('msr.quantity', '>', 0)
            ->when($unit,    fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyerId, fn($q) => $q->where('msr.buyer', $buyerId))
            ->when($buyerId && $brandId,  fn($q) => $q->where('ms.mr_brand_br_id', $brandId))
            ->when($buyerId && !$brandId, fn($q) => $q->whereNull('ms.mr_brand_br_id'))
            ->orderBy('msr.required_date')
            ->orderBy('msr.req_no')
            ->get()
            ->map(fn($r) => [
                'req_no'        => $r->req_no,
                'required_date' => $r->required_date,
                'buyer'         => $r->buyer,
                'style'         => $r->style,
                'brand'         => $r->brand,
                'quantity'      => (int) $r->quantity,
                'cutting'       => (int) $r->cutting,
                'sewing'        => (int) $r->sewing,
                'wash_send'     => (int) $r->wash_send,
                'wash_recv'     => (int) $r->wash_recv,
                'finishing'     => (int) $r->finishing,
                'submitted_qty' => (int) $r->delivery_qty,
                'balance'       => (int) $r->quantity - (int) $r->delivery_qty,
                'remarks'       => $r->remarks ?? '',
            ])
            ->filter(fn($r) => $r['balance'] > 0)
            ->values();

        return response()->json($rows);
    }

    public function submissionDetails(Request $request)
    {
        $month   = (int) ($request->month    ?? Carbon::now()->month);
        $year    = (int) ($request->year     ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit    = $this->resolvedUnitFilter($request->unit);
        $buyerId = $request->buyer_id ?: null;
        $brandId = $request->brand_id ?: null;

        $prevEnd   = Carbon::parse($start)->subDay()->toDateString();
        $prevStart = Carbon::parse($prevEnd)->startOfMonth()->toDateString();

        $rows = DB::table('mr_sample_requisition_stage as s')
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
            ->selectRaw("
                msr.req_no,
                msr.required_date,
                COALESCE(mb.b_shortname, '—') as buyer,
                COALESCE(ms.stl_no, '—')      as style,
                COALESCE(mbr.br_name, '—')    as brand,
                msr.quantity,
                SUM(s.qty)                    as submitted_qty,
                MAX(s.action_date)            as submission_date
            ")
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->where('s.stage', 'Buyer Submission')
            ->whereBetween('s.action_date', [$start, $end])
            ->whereNull('msr.deleted_at')
            ->where(function ($q) use ($start, $end, $prevStart, $prevEnd) {
                $q->whereBetween('msr.required_date', [$start, $end])
                  ->orWhereBetween('msr.required_date', [$prevStart, $prevEnd]);
            })
            ->when($unit,    fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyerId, fn($q) => $q->where('msr.buyer', $buyerId))
            ->when($buyerId && $brandId,  fn($q) => $q->where('ms.mr_brand_br_id', $brandId))
            ->when($buyerId && !$brandId, fn($q) => $q->whereNull('ms.mr_brand_br_id'))
            ->groupBy('msr.req_id', 'msr.req_no', 'msr.required_date',
                      'mb.b_shortname', 'ms.stl_no', 'mbr.br_name', 'msr.quantity')
            ->orderBy('s.action_date', 'desc')
            ->orderBy('msr.req_no')
            ->get()
            ->map(fn($r) => [
                'req_no'          => $r->req_no,
                'required_date'   => $r->required_date,
                'buyer'           => $r->buyer,
                'style'           => $r->style,
                'brand'           => $r->brand,
                'quantity'        => (int) $r->quantity,
                'submitted_qty'   => (int) $r->submitted_qty,
                'submission_date' => $r->submission_date,
            ]);

        return response()->json($rows->values());
    }

    public function buyers()
    {
        $unit = $this->resolvedUnitFilter();

        return response()->json(
            DB::table('mr_buyer')
              ->select('b_id as id', 'b_shortname as name',
                  DB::raw('(SELECT COUNT(*) FROM mr_sample_requisition
                            WHERE buyer = mr_buyer.b_id AND deleted_at IS NULL) as req_count'))
              ->whereExists(fn($q) => $q->select(DB::raw(1))
                  ->from('mr_sample_requisition')
                  ->whereColumn('buyer', 'mr_buyer.b_id')
                  ->when($unit, fn($qr) => $this->applyUnitFilter($qr, 'hr_unit_id', $unit))
                  ->whereNull('deleted_at'))
              ->orderByDesc('req_count')->get()
        );
    }

    public function prevRequiredCurrentSub(Request $request)
    {
        $month = (int) ($request->month ?? Carbon::now()->month);
        $year  = (int) ($request->year  ?? Carbon::now()->year);
        [$start, $end] = $this->dateRange($month, $year);
        $unit  = $this->resolvedUnitFilter($request->unit);
        $buyer = $request->buyer ?: null;

        // Previous month window (the month immediately before the selected month)
        $prevEnd   = Carbon::parse($start)->subDay()->toDateString();
        $prevStart = Carbon::parse($prevEnd)->startOfMonth()->toDateString();

        // ── Query 1: Required qty from the previous month ────────────────────
        $required = DB::table('mr_sample_requisition as msr')
            ->selectRaw("
                mb.b_id                       as buyer_id,
                mbr.br_id                     as brand_id,
                COALESCE(mb.b_shortname, '—') as buyer,
                COALESCE(mbr.br_name, '—')    as brand,
                SUM(msr.quantity)             as required_qty
            ")
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->whereNull('msr.deleted_at')
            ->whereBetween('msr.required_date', [$prevStart, $prevEnd])
            ->where('msr.quantity', '>', 0)
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->groupByRaw('mb.b_id, mb.b_shortname, mbr.br_id, mbr.br_name')
            ->get();

        // ── Query 2: Submissions made THIS month for those prev-month requisitions ──
        $subs = DB::table('mr_sample_requisition_stage as s')
            ->join('mr_sample_requisition as msr', 'msr.req_id', '=', 's.requisition_id')
            ->selectRaw('mb.b_id as buyer_id, mbr.br_id as brand_id, SUM(s.qty) as sub_qty')
            ->leftJoin('mr_buyer as mb',  'mb.b_id',   '=', 'msr.buyer')
            ->leftJoin('mr_style as ms',  'ms.stl_id', '=', 'msr.style')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'ms.mr_brand_br_id')
            ->where('s.stage', 'Buyer Submission')
            ->whereBetween('s.action_date', [$start, $end])
            ->whereBetween('msr.required_date', [$prevStart, $prevEnd])
            ->whereNull('msr.deleted_at')
            ->when($unit,  fn($q) => $this->applyUnitFilter($q, 'msr.hr_unit_id', $unit))
            ->when($buyer, fn($q) => $q->where('msr.buyer', $buyer))
            ->groupByRaw('mb.b_id, mbr.br_id')
            ->get()
            ->keyBy(fn($r) => ($r->buyer_id ?? '') . '_' . ($r->brand_id ?? ''));

        // ── Merge — only rows that have some activity ────────────────────────
        $rows = $required->map(function ($r) use ($subs) {
            $key    = ($r->buyer_id ?? '') . '_' . ($r->brand_id ?? '');
            $subQty = (int) ($subs->get($key)->sub_qty ?? 0);
            return [
                'buyer'        => $r->buyer,
                'brand'        => $r->brand,
                'required_qty' => (int) $r->required_qty,
                'sub_qty'      => $subQty,
                'balance'      => (int) $r->required_qty - $subQty,
            ];
        })->filter(fn($r) => $r['sub_qty'] > 0 || $r['balance'] > 0)
          ->sortByDesc('required_qty')
          ->values();

        $prevMonthLabel = Carbon::parse($prevStart)->format('M Y');

        return response()->json([
            'prev_month' => $prevMonthLabel,
            'summary'    => [
                'total_required' => (int) $rows->sum('required_qty'),
                'total_sub'      => (int) $rows->sum('sub_qty'),
                'total_balance'  => (int) $rows->sum('balance'),
            ],
            'details' => $rows,
        ]);
    }

    public function units()
    {
        $unit = $this->resolvedUnitFilter();

        return response()->json(
            DB::table('hr_unit')
              ->select('hr_unit_id as id', 'hr_unit_short_name as name',
                  DB::raw('(SELECT COUNT(*) FROM mr_sample_requisition
                            WHERE hr_unit_id = hr_unit.hr_unit_id AND deleted_at IS NULL) as req_count'))
              ->when($unit, fn($q) => $this->applyUnitFilter($q, 'hr_unit.hr_unit_id', $unit))
              ->whereExists(fn($q) => $q->select(DB::raw(1))
                  ->from('mr_sample_requisition')
                  ->whereColumn('hr_unit_id', 'hr_unit.hr_unit_id')
                  ->when($unit, fn($qr) => $this->applyUnitFilter($qr, 'hr_unit_id', $unit))
                  ->whereNull('deleted_at'))
              ->orderByDesc('req_count')->get()
        );
    }
}
