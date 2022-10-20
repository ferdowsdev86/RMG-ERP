<?php

namespace App\Http\Controllers\IndentTracking;

use App\Http\Controllers\Controller;
use App\Models\Indent\Indent;
use App\Models\Indent\IndentChild;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade as PDF;
use Validator, Excel;
use App\Exports\Indent\IndentReportExport;
class IndentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data["indent"] = Indent::whereHas("indent_child", function ($q) {
            $q->whereBetween("input_date", [
                (new Carbon())
                    ->subDays(90)
                    ->startOfDay()
                    ->toDateString(),
                (new Carbon())
                    ->now()
                    ->endOfDay()
                    ->toDateString(),
            ]);
        })
            ->with("indent_child")
            ->orderBy("input_date", "desc")
            ->get();

        return view("indent_tracking.indent", compact("data"));
    }
    public function list(Request $request)
    {
        $data["indent"] = Indent::whereHas("indent_child", function ($q) {
            $q->whereBetween("input_date", [
                (new Carbon())
                    ->subDays(90)
                    ->startOfDay()
                    ->toDateString(),
                (new Carbon())
                    ->now()
                    ->endOfDay()
                    ->toDateString(),
            ]);
        })
            ->with("indent_child")
            ->orderBy("input_date", "desc")
            ->get();

        return response()->json($data);
    }

    public function report(Request $request)
    {
        $fromDate = Carbon::create($request->from_date)->toDateTimeString();
        $toDate = Carbon::create($request->to_date)->toDateTimeString();
        $unit = $request->unit;
        $status = $request->status;

        $data["indent"] = Indent::whereHas("indent_child", function ($q) use (
            $fromDate,
            $toDate,
            $unit,
            $status
        ) {
            $q->whereBetween("input_date", [$fromDate, $toDate]);

            if (!empty($unit)) {
                $q->whereIn("unit", $unit);
            }
            if ($status) {
                $q->where("item_status", $status);
            } else {
                $q->whereNull("item_status");
            }
        })
            ->with("indent_child")
            ->orderBy("input_date", "desc")
            ->get();

        return response()->json($data);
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
        $data["indent_item_list"] = DB::connection("oracle")->select(
            "SELECT C.INDENT_NO,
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
        C.PURCHASE_STATUS,
        C.CASH_STATUS,
        C.PO_STATUS,
        C.REMARKS,
       N.ITEM_NAME,
       N.ITEM_CODE
       FROM INDENT_CHILD C
       INNER JOIN INDENT_LIBRARY N ON
        N.ITEM_CODE = C.ITEM_CODE
       WHERE C.INDENT_NO = ?

       ",
            [$indent_no]
        );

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

    public function indentStatusUpdate(Request $request, $id)
    {
        foreach ($request->listData[0] as $x => $val) {
            IndentChild::where("indent_no", $val["indent_no"])
                ->where("item_code", $val["item_code"])
                ->update([
                    "cash_status" => $val["cash_status"],
                    "po_status" => $val["po_status"],
                    "remarks" => $val["remarks"],
                ]);
        }

        $totalItem = IndentChild::where("indent_no", $id)->count();
        $totalCash = IndentChild::where("indent_no", $id)
            ->where("cash_status", "1")
            ->count();
        $totalPO = IndentChild::where("indent_no", $id)
            ->where("po_status", "1")
            ->count();

        if ($totalItem == $totalCash + $totalPO) {
            Indent::where("indent_no", $id)->update(["item_status" => "1"]);
        }

        if ($totalCash + $totalPO != 0 && $totalItem > $totalCash + $totalPO) {
            Indent::where("indent_no", $id)->update(["item_status" => "2"]);
        }

        if ($totalCash + $totalPO == 0) {
            Indent::where("indent_no", $id)->update(["item_status" => null]);
        }
    }

    public function downloadFile($type, Request $request)
    {
        $fromDate = Carbon::create($request->from_date)->toDateTimeString();
        $toDate = Carbon::create($request->to_date)->toDateTimeString();
        $unit = $request->unit;
        $status = $request->status;

        if ($type == "excel") {
            $data["indent"] = Indent::whereHas("indent_child", function (
                $q
            ) use ($fromDate, $toDate, $unit, $status) {
                $q->whereBetween("input_date", [$fromDate, $toDate]);

                if (!empty($unit)) {
                    $q->whereIn("unit", $unit);
                }
                if ($status) {
                    $q->where("item_status", $status);
                }
                else {
                    $q->whereNull("item_status");
                }
            })
                ->with("indent_child")
                ->orderBy("input_date", "desc")
                ->get();
            $filename = "IndentReport.xlsx";
            return Excel::download(new IndentReportExport($data), $filename);
        }

        if ($type == "pdf") {
            $indent = Indent::whereHas("indent_child", function ($q) use (
                $fromDate,
                $toDate,
                $unit,
                $status
            ) {
                $q->whereBetween("input_date", [$fromDate, $toDate]);

                if (!empty($unit)) {
                    $q->whereIn("unit", $unit);
                }
                if ($status) {
                    $q->where("item_status", $status);
                }
                else {
                    $q->whereNull("item_status");
                }
            })
                ->with("indent_child")
                ->orderBy("indent_date", "desc")
                ->get();
            $pdf = PDF::loadView(
                "indent_tracking.reports.indent_report_pdf",
                compact("indent")
            );
            return $pdf->stream("BillReceiveReport.pdf");
        }
    }
}
