<?php
namespace App\Http\Controllers\IndustrialEngineering\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\MachineInventory\NptProcessLibrary;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class NptProcessLibraryController extends Controller
{
    public function index()
    {
        return view('machine_inventory.setup.npt_process');
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_ie.npt_process_library')
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('process_name', 'like', $searchValue);
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'process_name':
                                    $q->where('process_name', 'like', "%{$value}%");
                                    break;;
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
        try {
            $result = NptProcessLibrary::updateOrCreate(
                ['id' => $request->id],
                collect($request->except('id'))->merge([
                    'created_by' => auth()->user()->id,
                    'updated_by' => empty($request->id) ? null : auth()->user()->id,
                ])->all()
            );
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = 'NPT Process Created Successfully';
            }else{
                $data['status'] = 'error';
                $data['message'] = 'NPT Process Not Created';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
