<?php

namespace App\Http\Controllers\IndentTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
class IndentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


    //     $indent_no = '15CE00039';
    //     $data['indent'] = DB::connection('oracle')->select("SELECT C.INDENT_NO,
    //     C.INDENT_DATE,
    //     C.DEPARTMENT_CODE,
    //     C.MACHINE_OTH,
    //     C.ITEM_CODE,
    //     C.QUANTITY,
    //     C.QTY_UNIT,
    //     C.APPROVE_QTY,
    //     C.STATUS,
    //     C.PURCHASE_STATUS,
    //     C.UNIT,
    //    N.ITEM_NAME,
    //    N.ITEM_CODE
    //    FROM INDENT_CHILD C
    //    INNER JOIN INDENT_LIBRARY N ON
    //     N.ITEM_CODE = C.ITEM_CODE
    //    WHERE C.INDENT_NO = ?

    //    ",[$indent_no]);

      // dd($data['indent']);
   


        $user='';

        $sql = "SELECT COMPANY_CODE  FROM APEX_COMPANY_PREVILISE A,APEX_USER B WHERE A.USER_ID =B.USER_ID";

        if($user)
        {
            $sql .= " AND B.LOGIN_NAME = $user";
        }
        //
    $data['indent'] = DB::connection('oracle')->select(DB::raw("select INDENT_NO,INDENT_DATE,UNIT,PRIORITY,
        PLACED_BY,
        INPUT_DATE,
        INDENT_STATUS,
        REISED_BY
   from INDENT_MASTER
   WHERE INPUT_DATE > SYSDATE-3
   AND UNIT IN ($sql)
   ORDER BY INPUT_DATE DESC"));

   return view('indent_tracking.indent',compact('data'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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

    public function indentNo(Request $request)
    {
        //
      
        $indent_no = $request->indentNo;
        $data['indent_item_list'] = DB::connection('oracle')->select("SELECT C.INDENT_NO,
        C.INDENT_DATE,
        C.DEPARTMENT_CODE,
        C.MACHINE_OTH,
        C.ITEM_CODE,
        C.QUANTITY,
        C.QTY_UNIT,
        C.APPROVE_QTY,
        C.STATUS,
        C.PURCHASE_STATUS,
        C.UNIT,
       N.ITEM_NAME,
       N.ITEM_CODE
       FROM INDENT_CHILD C
       INNER JOIN INDENT_LIBRARY N ON
        N.ITEM_CODE = C.ITEM_CODE
       WHERE C.INDENT_NO = ?

       ",[$indent_no]);

      

       return response()->json($data);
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
