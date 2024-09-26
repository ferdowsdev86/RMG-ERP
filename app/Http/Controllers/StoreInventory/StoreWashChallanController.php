<?php
namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\StoreInventory\StoreWashChallanService;

class StoreWashChallanController extends Controller
{
    protected $washChallan;
    public function __construct(StoreWashChallanService $washChallan)
    {
          $this->washChallan = $washChallan;
    }
    public function index()
    {
        $data = $this->washChallan->index();
        return view('store_inventory.wash-challan.index', compact('data'));
    }

    public function dataTable(Request $request)
    {
        return $this->washChallan->dataTable($request);
    }

    public function show(int $id)
    {
        return response()->json($this->washChallan->show($id));
    }

    public function store(Request $request)
    {
        return response()->json($this->washChallan->store($request));
    }

    public function roll_list(int $gi_id)
    {
        return response()->json($this->washChallan->roll_list($gi_id));
    }
}
