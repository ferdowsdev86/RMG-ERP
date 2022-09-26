<?php

namespace App\Http\Controllers\Commercial\Import\Foc;

use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;

class FocController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $data = DB::table('mbmcomm.import_master AS a')

                ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name')
                ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
                ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
                ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
                ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
                ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
                ->orderByDesc('a.id')
                ->get();

            return view('commercial/import/foc/index', compact('data'));
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data['salse_contact'] = DB::table('cm_sales_contract as co')
                ->select(
                    "co.*",
                    "cm_file.file_no"
                )
                ->leftJoin('cm_file', 'co.file_no_id', 'cm_file.id')
                ->whereIn('co.buyer_status', [1, 2])
                ->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
}
