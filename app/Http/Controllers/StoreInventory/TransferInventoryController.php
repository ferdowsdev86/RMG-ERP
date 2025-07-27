<?php
namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\StoreInventory\TransferInventoryService;

class TransferInventoryController extends Controller
{
    protected $transferInventory;
    public function __construct(TransferInventoryService $transferInventory)
    {
          $this->transferInventory = $transferInventory;
    }
    public function index()
    {

        return redirect('/production/newchallan/list');
        // $data = $this->transferInventory->index();
        // $data['transferPermission'] = auth()->user()->canany(['Transfer Inventory With Existing Data']);
        // return view('store_inventory.transfer-inventory.index');
        return view('store_inventory.index');
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data = $this->transferInventory->index();
            $data['transferPermission'] = auth()->user()->canany(['Transfer Inventory With Existing Data']);
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function dataTable(Request $request)
    {
        return $this->transferInventory->dataTable($request);
    }

    public function show(int $id)
    {
        return response()->json($this->transferInventory->show($id));
    }

    public function store(Request $request)
    {
        return response()->json($this->transferInventory->store($request));
    }

    public function challan_list(Request $request)
    {
        return response()->json($this->transferInventory->challan_list($request));
    }

    public function roll_list(Request $request,int $gi_id)
    {
        return response()->json($this->transferInventory->roll_list($request,$gi_id));
    }
}
