<?php

namespace App\Http\Controllers\Transport;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transport\TrVehicle;
use App\Http\Controllers\Controller;
use App\Exceptions\UserDisplayableException;
use App\Services\Transport\TransportVehicleService;
use App\Services\Transport\TransportSupplierService;
use App\Http\Requests\Transport\TransportVehicleRequest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class VehicleController extends Controller
{
    protected $transportVehicleService;
    protected $transportSupplierService;

    public function __construct(TransportVehicleService $transportVehicleService, TransportSupplierService $transportSupplierService)
    {
        $this->transportVehicleService = $transportVehicleService;
        $this->transportSupplierService = $transportSupplierService;
    }

    public function index()
    {
        if (auth()->user()->canany(['Transport Vehicle'])) {
            $getAllGroupAndLedgers = getAllGroupAndLedgers();
            $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
            $data['suppliers'] = $this->transportSupplierService->supplier_list();
            return view('transport.vehicle.index',compact('data'));
        }else{
            return redirect('/')->with('Unautorized Access');
        }
    }

    public function dataTable(Request $request)
    {
        return new QueryBuilderBaseDataTableCollection($this->transportVehicleService->dataTable($request));
    }

    public function store(TransportVehicleRequest $request)
    {
        return response()->json($this->transportVehicleService->store($request));
    }

    public function getLocationsByUnit(Request $request) 
    {
        try {
            if (!$request->has('unit_id')) {
                throw new UserDisplayableException('Unit required!');
            }

            $locations = DB::table('hr_location')->select('hr_location_short_name as key', 'hr_location_id as value')->where('hr_location_unit_id', $request->unit_id)->get();

            return response()->json($locations);
        } catch(Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'type' => 'error'], 400);
        }
    }

    public function getUsers(Request $request) 
    {
        try {
            if (!$request->has('search_text')) {
                throw new UserDisplayableException('Search input required!');
            }

            $users = DB::table('hr_as_basic_info')
                            ->select(DB::raw("CONCAT_WS('-',associate_id, as_name) as label"), "as_id as value")
                            ->where('associate_id', 'LIKE', '%'.$request->search_text.'%')
                            ->orWhere('as_name', 'LIKE', '%'.$request->search_text.'%')
                            ->get();

            return response()->json($users);
        } catch(Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'type' => 'error'], 400);
        }
    }

    public function getUserNLocation(Request $request) 
    {
        try {
            if (!$request->has('id')) {
                throw new UserDisplayableException('Wrong request!');
            }

            $vehicle = TrVehicle::find($request->id);

            $users = DB::table('hr_as_basic_info')
                            ->select(DB::raw("CONCAT_WS('-',associate_id, as_name) as label"), "as_id as value")
                            ->where('as_id', $vehicle->used_by)
                            ->get();

            $locations = DB::table('hr_location')
                            ->select('hr_location_short_name as key', 'hr_location_id as value')
                            ->where('hr_location_id', $vehicle->location_id)
                            ->get();

            return response()->json(['users' => $users, 'locations' => $locations], 200);
        } catch(Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'type' => 'error'], 400);
        }
    }
}
