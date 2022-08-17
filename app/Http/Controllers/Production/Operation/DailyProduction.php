<?php

namespace App\Http\Controllers\Production\Operation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Validator;

class DailyProduction extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $unit = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,8])->values();
        $data['unit'] = $unit;
        $data['production_date'] = date('Y-m-d');
        return view('production.operation.daily_production.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        $validator= Validator::make($request->all(), [
            'production_date' => 'required',
            'unit_id' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }
        
        $input = $request->all();
        unset($input['unit_id'], $input['production_date'], $input['sah_deviation'], $input['eff_deviation'], $input['prod_deviation'], $input['cm_deviation']);
        try {
            DB::table('group_production_status')
                ->updateOrInsert(
                ['unit_id' => $request->unit_id, 'production_date' => $request->production_date],
                $input
            );
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Save';
            return response($data);
        } catch (\Exception $e) {
            $data['message'][] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function getProDate(Request $request)
    {
        $data['type'] = 'success';
        try {
            $production = DB::table('group_production_status')
                ->select('prod_plan', 'prod_achive', 'sah_plan', 'sah_achive', 'eff_plan', 'eff_achive', 'hour_plan', 'cm_plan', 'cm_achive')
                ->where('production_date', $request->production_date)
                ->where('unit_id', $request->unit_id)
                ->first();
            if($production == null){
                $production = (object)[];
                $production->prod_plan = 0;
                $production->prod_achive = 0;
                $production->cm_plan = 0;
                $production->cm_achive = 0;
                $production->sah_plan = 0;
                $production->sah_achive = 0;
                $production->eff_plan = 0;
                $production->eff_achive = 0;
                $production->hour_plan = 0;
            }

            $production->prod_deviation = ($production->prod_plan - $production->prod_achive);
            $production->cm_deviation = number_format((float)($production->cm_plan - $production->cm_achive), 2, '.', '');
            // $production->prod_deviation_percent = 0;
            $production->sah_deviation = ($production->sah_plan - $production->sah_achive);
            // $production->sah_deviation_percent = 0;

            $production->eff_deviation = ($production->eff_plan - $production->eff_achive);
            // $production->eff_deviation_percent = 0;
            $production->unit_id = (int)$request->unit_id;
            $production->production_date = $request->production_date;
            $data['value'] = $production;
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'error';
            return $data;
        }
        return $input;
    }
}
