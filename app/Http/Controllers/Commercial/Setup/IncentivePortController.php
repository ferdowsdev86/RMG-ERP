<?php

namespace App\Http\Controllers\Commercial\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\CmIncentivePort;

class IncentivePortController extends Controller
{
    public function index()
    {

        $ports = collect(DB::table('mr_port')->select('id', 'port_name', 'cnt_id')->orderBy('cnt_id', 'asc')->get())->groupBy('cnt_id')->all();
        $data['countries'] = collect(DB::table('mr_country')
            ->select('cnt_id', 'cnt_name')
            ->orderBy('cnt_id', 'asc')
            ->get())->map(function ($q) use ($ports) {
                $q->ports = isset($ports[$q->cnt_id]) ? collect($ports[$q->cnt_id])->all() : [];
                return $q;
            });

        $data['incentive_ports'] = DB::table('mbmcomm.cm_incentive_ports as ip')
        ->select('ip.*','p.port_name','c.cnt_name',DB::raw("(CASE WHEN is_eligible = '0' THEN 'No' ELSE 'Yes' END) as status"))
        ->leftJoin('mr_port as p','ip.port_id','p.id')
        ->leftJoin('mr_country as c','ip.country_id','c.cnt_id')
        ->orderByDesc('ip.id')
        ->get();
        return view('commercial.setup.incentive_port', compact('data'));

    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $ports = [];
            foreach ($request->ports as $key => $port)
            {
                $ports[] = collect($port)->merge(['country_id'=>$request->country_id,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')])->all();
                DB::table('users')
            }
            $incentive_port = CmIncentivePort::insert($ports);
            if($incentive_port)
            {
                $data['type'] = 'success';
                $data['message'] = "Data has been saved successfully";
            }
            $data['type'] = 'error';
            $data['message'] = $incentive_port ? "Data has been saved successfully" : "Failed to save data";
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
