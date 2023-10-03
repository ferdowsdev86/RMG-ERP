<?php
namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BnkBtbDad;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BFDadController extends Controller
{
    public function index()
    {
        $months = [];
        $editable_months = [];

        $start = date('Y-m-d');
        $end   = date("Y-m-d", strtotime("+4 month", strtotime($start)));
        while ($start < $end) {
            $months[] = [
                'month' => sprintf("%02d", date('m',strtotime($start))),
                'year' => date('Y',strtotime($start)),
                'month_year_value' => sprintf("%02d", date('m',strtotime($start))).'-'.date('Y',strtotime($start)),
                'month_year_text' => date('F-Y',strtotime($start))
            ];
            $editable_months[] = date('F-Y',strtotime($start));
            $start = date("Y-m-d", strtotime("+1 month", strtotime($start)));

        }
        $data['months'] = $months;
        $data['editable_month'] = $editable_months;
        return view('general_setting.bf_dad', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.bnk_btb_dad')
        ->selectRaw("id,btb_liability,dad_balance,expense,month,year,DATE_FORMAT(CONCAT(CONCAT(year,'-',month),'-','01'),'%M-%Y') as month_year")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('month', 'like', "%{$request->search}%")
                ->orWhere('year', 'like', "%{$request->search}%")
                ->orWhereRaw("DATE_FORMAT(CONCAT(CONCAT(year,'-',month),'-','01'),'%M-%Y') LIKE ?", ['%'.$request->search.'%']);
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
        $data['status']='error';
        try {
            $result = BnkBtbDad::updateOrCreate([
                'month' => $request->month,
                'year'  => $request->year,
            ],
            collect($request->all())->only(['month','year','btb_liability','dad_balance','expense'])->merge([
                'created_by'=> auth()->user()->id,
                'updated_by'=> $request->id ? auth()->user()->id : null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => $request->id ? date('Y-m-d H:i:s') : null
            ])->all());
            if($result)
            {
                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = "Failed to save data";
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }



}
