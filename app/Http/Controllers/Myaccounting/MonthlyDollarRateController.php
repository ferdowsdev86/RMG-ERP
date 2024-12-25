<?php
namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\MonthlyDollarRate;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class MonthlyDollarRateController extends Controller
{
    public function index()
    {
        if(auth()->user()->canany(['Monthly Dollar Rate'])) {
            return view('accounting.backend.pages.monthly-dollar-rate.index');
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('pms.monthly_dollar_rates')
        ->selectRaw("id,month,year,rate,CONCAT(month,'-',year) as month_year,DATE_FORMAT(STR_TO_DATE(CONCAT_WS(' ', month, year), '%b %Y'), '%Y-%m') AS month_year_format")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('month', 'like', "%{$request->search}%")
                ->orWhere('year', 'like', "%{$request->search}%")
                ->orWhere('rate', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        });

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

    public function store(Request $request)
    {
        $collection = [
            'month' => date('M',strtotime($request->month_year)),
            'year' => date('Y',strtotime($request->month_year)),
            'rate' => $request->rate
        ];
        return isset($request->id) && $request->id != null ? $this->updateData($collection, $request->id) : $this->storeData($collection);
    }

    private function storeData($collection)
    {
        $data['status'] = 'error';
        $rate = MonthlyDollarRate::create(array_merge($collection,['created_by' => auth()->user()->id]));
        if ($rate) {
            $data['status'] = 'success';
            $data['message'] = 'Rate added successfully';
        } else {
            $data['message'] = 'Rate not added';
        }
        return response()->json($data);
    }

    private function updateData($collection, $id)
    {
        $data['status'] = 'error';
        $rate = MonthlyDollarRate::findOrFail($id)->update(array_merge($collection,['updated_by' => auth()->user()->id]));
        if ($rate) {
            $data['status'] = 'success';
            $data['message'] = 'Rate updated successfully';
        } else {
            $data['message'] = 'Rate not updated';
        }
        return response()->json($data);
    }


}
