<?php

namespace App\Http\Controllers\StoreInventory;

use App\User;
use App\Models\Merch\Brand;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\StoreInventory\SubStoreRequisitionService;

class SubStoreRequisitionController extends Controller
{
    public $service;

    /**
     * Undocumented function
     *
     * @param SubStoreRequisitionService $service
     */
    public function __construct(SubStoreRequisitionService $service)
    {
        $this->service = $service;
    }

    /**
     * Undocumented function
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $data['units'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values();
        $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->where('opr_id', 2)->get();
        $data['current_date'] = now()->format('Y-m-d');
        $users = User::select('id', 'name', 'associate_id')->limit(10)->get();
        
        $data['users'] = [];
        $users->map(function($user) use (&$data) {
            $data['users'][] = [
                'value' => $user->id,
                'text' => $user->associate_id . ' | ' . $user->name
            ];
        });

        return view('store_inventory.sub_store_requisition.index', compact('data'));
    }

    public function getAvailableLines(Request $request)
    {
        try {
            if (!$request->has('unit_id') || intval($request->unit_id) == 0)  throw new UserDisplayableException("Unit required!");
            
            if (!$request->has('opr_id') || intval($request->opr_id) == 0) throw new UserDisplayableException("Operation required!");
            
            if (!$request->has('production_date') || intval($request->production_date) == 0) throw new UserDisplayableException("Production date required!");

            $lines = DB::table('daily_productions as dp')
                ->select('l.hr_line_id', 'l.hr_line_name', 'f.hr_floor_id', 'f.hr_floor_name')
                ->join('pt_sewing_daily_line_targets as lt', 'lt.id', 'dp.pt_daily_line_target_id')
                ->join('hr_line as l', 'l.hr_line_id', 'lt.hr_line_id')
                ->join('hr_floor as f', 'f.hr_floor_id', 'l.hr_line_floor_id')
                ->where('dp.mr_operation_type_id', $request->opr_id)
                ->where('dp.prod_unit_id', $request->unit_id)
                ->where('dp.prod_date', $request->production_date)
                ->where('dp.prod_qty', '<>', 0)
                ->where('dp.status', 'In')->distinct()
                ->get();
            
            $lines = $lines->map(function($line) {
                $tmp = [
                    'hr_line_id' => $line->hr_line_id,
                    'hr_line_name' => $line->hr_line_name . ' of ' . $line->hr_floor_name,
                ];
                
                return $tmp;
            });

            return response()->json($lines);
        } catch (\Exception $e) {
            return response()->json([
                "message" => $e->getMessage()
            ], 400);
        }
    }

    public function getRequisitionables(Request $request)
    {
        $requisitionables = $this->service->getRequisitionables($request->all());

        return response()->json($requisitionables);
    }

    public function getOtherInfo(Request $request)
    {
        $data = $this->service->getOtherInfoData($request->all());
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $requisitions = $this->service->store($request->all());

        $status = 200;
        if (isset($requisitions['type']) && $requisitions['type'] == 'error') {
            $status = 400;
        }
        
        return response()->json($requisitions, $status);
    }

    /**
     * Undocumented function
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function history()
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $data['units'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values();
        $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->where('opr_id', 2)->get();
        $data['current_date'] = now()->format('Y-m-d');

        // $this->service->getAllRequisitions();

        return view('store_inventory.sub_store_requisition.list', compact('data'));
    }

    public function xhrHistory()
    {
        return JsonResource::collection($this->service->getAllRequisitions());
    }
}
