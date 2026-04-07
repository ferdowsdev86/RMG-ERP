<?php
namespace App\Http\Controllers\IndustrialEngineering\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Hr\Operation;
use App\Models\MachineInventory\OperationLibrary;
use App\Models\MachineInventory\OperationList;

class NewOperationLibraryController extends Controller
{
    public function index()
    {
        return view('machine_inventory.setup.new_operation_library');
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_ie.operation_libraries')
            ->select('id','operation_name','operation_type')
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('operation_name', 'like', $searchValue);
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'operation_name':
                                    $q->where('operation_name', 'like', "%{$value}%");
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

    // private function codeGenerate()
    // {
    //     $lastRow = OperationLibrary::latest()->first();
    //     if($lastRow)
    //     {
    //         $code = $lastRow->code;
    //         $code = explode('-',$code);
    //         $code = $code[0].'-'.sprintf('%02d',(int) $code[1]+1);
    //         if(OperationLibrary::where('code',$code)->exists())
    //         {
    //             return $this->codeGenerate();
    //         }else{
    //             return $code;
    //         }
    //     }else{
    //         $code = 'CP-01';
    //         return $code;
    //     }

    // }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        try {
            if(OperationLibrary::where('operation_name', $request->operation_name)->exists())
            {
                $data['message'] = $request->operation_name." already exist";
                return response()->json($data);
            }
            if(empty($request->id))
            {
                $result = OperationLibrary::create([
                    'operation_name' => $request->operation_name,
                    'operation_type' => $request->operation_type,
                    'created_by' => auth()->user()->id
                ]);
            }else{
                $result = OperationLibrary::findOrFail($request->id)->update([
                    'operation_name' => $request->operation_name,
                    'operation_type' => $request->operation_type,
                    'updated_by' => auth()->user()->id
                ]);
            }
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved';
            }else{
                $data['status'] = 'error';
                $data['message'] = 'Failed to save';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
