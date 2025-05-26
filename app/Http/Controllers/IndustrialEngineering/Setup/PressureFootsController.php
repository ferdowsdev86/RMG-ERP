<?php
namespace App\Http\Controllers\IndustrialEngineering\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\MachineInventory\PressureFoot;

class PressureFootsController extends Controller
{
    public function index()
    {
        return view('machine_inventory.setup.pressure_foots');
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_ie.pressure_foots')
            ->select('id', 'name')
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where('name', 'like', $searchValue);
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'name':
                                    $q->where('name', 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                $q->orderByDesc('id');
            });

        $per_page = ($request->per_page === 'All')
            ? max($query->count(), 1)
            : $request->per_page;

        $results = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        $data['message'] = 'Failed to save';
        try {
            $result = PressureFoot::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]
            );
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
