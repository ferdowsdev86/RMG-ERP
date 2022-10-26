<?php

namespace App\Http\Controllers\IndentTracking;

use App\Http\Controllers\Controller;
use App\Models\Indent\Indent;
use App\Models\Indent\IndentChild;
use App\Models\Indent\IndentGRN;
use App\Models\Indent\IndentDepartment;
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
        $data["department"] = IndentDepartment::get();
        $collection = Indent::whereHas("indent_child", function ($q) {
            $q->whereBetween("input_date", [
                (new Carbon())
                    ->subDays(3)
                    ->startOfDay()
                    ->toDateString(),
                (new Carbon())
                    ->now()
                    ->endOfDay()
                    ->toDateString(),
            ]);
        })
            ->with("forGetDepartmentName", "indent_child")
            ->orderBy("input_date", "desc")
            ->get();

        $data["indent"] = $collection->map(function ($item, $key) {
            $c = 0;
            $p = 0;
            foreach ($item->indent_child as $indentChild) {
                $check = $indentChild->indent_no;

                $indentGRN = IndentGRN::where(
                    "indent_no",
                    $indentChild->indent_no
                )
                    ->where("item_code", $indentChild->item_code)
                    ->first();
                $indentGRNTotal = IndentGRN::where(
                    "indent_no",
                    $indentChild->indent_no
                )
                    ->where("item_code", $indentChild->item_code)
                    ->get();

                if (!empty($indentGRN)) {
                    $totalIndentQuantity = $indentGRN->indent_quantity;
                    if (count($indentGRNTotal) > 1) {
                        $totalReceiveQuantity = $indentGRNTotal->sum(
                            "receive_quantity"
                        );
                    } else {
                        $totalReceiveQuantity = $indentGRN->receive_quantity;
                    }

                    $totalReceiveQuantity == 0
                        ? ($result = 0)
                        : ($result =
                            ($totalReceiveQuantity / $totalIndentQuantity) *
                            100);
                } else {
                    $result = 0;
                }

                if ($result == 0) {
                    $status = "Pending";
                    $p++;
                }
                if ($result >= 90) {
                    $status = "Complete";
                    $c++;
                }
            }

            if (count($item->indent_child) == $c) {
                $status = "Complete";
            } elseif (count($item->indent_child) == $p) {
                $status = "Pending";
            } else {
                $status = "Partial Complete";
            }

            if ($item->priority == "V") {
                $priorityStatus = "Very important";
            } elseif ($item->priority == "U") {
                $priorityStatus = "Urgent";
            } else {
                $priorityStatus = "Normal";
            }
            $department = IndentDepartment::pluck("name", "code");
            $item->department = $item->forGetDepartmentName->department_code
                ? $department[
                    (int) $item->forGetDepartmentName->department_code
                ]
                : "";
            $item->result = $result;
            $item->status = $status;
            $item->priorityStatus = $priorityStatus;
            $item->indentData = date_format(
                date_create($item->indent_date),
                "d-m-Y"
            );

            return $item;
        });
        return view("indent_tracking.indent", compact("data"));
    }
    public function list(Request $request)
    {
        $data["indent"] = Indent::whereHas("indent_child", function ($q) {
            $q->whereBetween("input_date", [
                (new Carbon())
                    ->subDays(3)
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
        $department = $request->department;

        $collection = Indent::whereHas("indent_child", function ($q) use (
            $fromDate,
            $toDate,
            $unit
        ) {
            $q->whereBetween("input_date", [$fromDate, $toDate]);

            if (isset($unit)) {
                $q->whereIn("unit", $unit);
            }
        })
            ->with("forGetDepartmentName", "indent_child")
            ->orderBy("input_date", "desc")
            ->get();
           

          

        $data["indent"] = $collection->map(function ($item, $key) {
            $c = 0;
            $p = 0;
          
            foreach ($item->indent_child as $indentChild) {
                $check = $indentChild->indent_no;

                $indentGRN = IndentGRN::where(
                    "indent_no",
                    $indentChild->indent_no
                )
                    ->where("item_code", $indentChild->item_code)
                    ->first();
                $indentGRNTotal = IndentGRN::where(
                    "indent_no",
                    $indentChild->indent_no
                )
                    ->where("item_code", $indentChild->item_code)
                    ->get();

                if (!empty($indentGRN)) {
                    $totalIndentQuantity = $indentGRN->indent_quantity;
                    if (count($indentGRNTotal) > 1) {
                        $totalReceiveQuantity = $indentGRNTotal->sum(
                            "receive_quantity"
                        );
                    } else {
                        $totalReceiveQuantity = $indentGRN->receive_quantity;
                    }
                    $totalReceiveQuantity == 0
                        ? ($result = 0)
                        : ($result =
                            ($totalReceiveQuantity / $totalIndentQuantity) *
                            100);
                } else {
                    $result = 0;
                }

                if ($result == 0) {
                    $status = "Pending";
                    $p++;
                }
                if ($result >= 90) {
                    $status = "Complete";
                    $c++;
                }
            }

            if (count($item->indent_child) == $c) {
                $status = "Complete";
            } elseif (count($item->indent_child) == $p) {
                $status = "Pending";
            } else {
                $status = "Partial Complete";
            }

            if ($item->priority == "V") {
                $priorityStatus = "Very important";
            } elseif ($item->priority == "U") {
                $priorityStatus = "Urgent";
            } else {
                $priorityStatus = "Normal";
            }
            $department = IndentDepartment::pluck("name", "code");
            $item->department = $item->forGetDepartmentName->department_code
                ? $department[
                    (int) $item->forGetDepartmentName->department_code
                ]
                : "";
            $item->result = $result;
            $item->status = $status;
            $item->priorityStatus = $priorityStatus;
            $item->indentData = date_format(
                date_create($item->indent_date),
                "d-m-Y"
            );

            return $item;
        });


        if ($department && $status) {
            $data["indent"] = collect($data["indent"])
                ->where("department", $department)
                ->where("status", $status);
        } elseif ($department) {
            $data["indent"] = collect($data["indent"])->where(
                "department",
                $department
            );
        } elseif ($status) {
            $data["indent"] = collect($data["indent"])->where(
                "status",
                $status
            );
        } else {
        }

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

        $collection = IndentChild::whereHas("indent_library", function (
            $q
        ) use ($indent_no) {
            $q->where("indent_no", $indent_no);
        })
            ->with("indent_library")
            ->orderBy("input_date", "desc")
            ->get();

        $data["indent_item_list"] = $collection->map(function (
            $item,
            $key
        ) use ($indent_no) {
            $indentGRN = IndentGRN::where("indent_no", $indent_no)
                ->where("item_code", $item->item_code)
                ->first();
            $indentGRNTotal = IndentGRN::where("indent_no", $indent_no)
                ->where("item_code", $item->item_code)
                ->get();

            if (!empty($indentGRN)) {
                $totalIndentQuantity = $indentGRN->indent_quantity;
                if (count($indentGRNTotal) > 1) {
                    $totalReceiveQuantity = $indentGRNTotal->sum(
                        "receive_quantity"
                    );
                } else {
                    $totalReceiveQuantity = $indentGRN->receive_quantity;
                }

                $totalReceiveQuantity == 0
                    ? ($result = 0)
                    : ($result =
                        ($totalReceiveQuantity / $totalIndentQuantity) * 100);
                $item->totalReceiveQuantity = $totalReceiveQuantity;
                $item->totalIndentQuantity = $totalIndentQuantity;
            } else {
                $result = 0;
                $item->totalReceiveQuantity = 0;
                $item->totalIndentQuantity = 0;
            }

            if ($result == 0) {
                $status = "Pending";
            } elseif ($result >= 90) {
                $status = "Complete";
            } else {
                $status = "Partial Complete";
            }

            $item->result = $result;
            $item->status = $status;

            return $item;
        });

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
        $department = $request->department;

        if ($type == "excel") {
            $collection = Indent::whereHas("indent_child", function ($q) use (
                $fromDate,
                $toDate,
                $unit
            ) {
                $q->whereBetween("input_date", [$fromDate, $toDate]);

                if (!empty($unit)) {
                    $q->whereIn("unit", $unit);
                }
            })
                ->with("forGetDepartmentName","indent_child")
                ->orderBy("input_date", "desc")
                ->get();

            $data["indent"] = $collection->map(function ($item, $key) {
                $c = 0;
                $p = 0;
                foreach ($item->indent_child as $indentChild) {
                    $check = $indentChild->indent_no;

                    $indentGRN = IndentGRN::where(
                        "indent_no",
                        $indentChild->indent_no
                    )
                        ->where("item_code", $indentChild->item_code)
                        ->first();
                    $indentGRNTotal = IndentGRN::where(
                        "indent_no",
                        $indentChild->indent_no
                    )
                        ->where("item_code", $indentChild->item_code)
                        ->get();

                    if (!empty($indentGRN)) {
                        $totalIndentQuantity = $indentGRN->indent_quantity;
                        if (count($indentGRNTotal) > 1) {
                            $totalReceiveQuantity = $indentGRNTotal->sum(
                                "receive_quantity"
                            );
                        } else {
                            $totalReceiveQuantity =
                                $indentGRN->receive_quantity;
                        }
                        $totalReceiveQuantity == 0
                            ? ($result = 0)
                            : ($result =
                                ($totalReceiveQuantity / $totalIndentQuantity) *
                                100);
                    } else {
                        $result = 0;
                    }

                    if ($result == 0) {
                        $status = "Pending";
                        $p++;
                    }
                    if ($result >= 90) {
                        $status = "Complete";
                        $c++;
                    }
                }

                if (count($item->indent_child) == $c) {
                    $status = "Complete";
                } elseif (count($item->indent_child) == $p) {
                    $status = "Pending";
                } else {
                    $status = "Partial Complete";
                }

                if ($item->priority == "V") {
                    $priorityStatus = "Very important";
                } elseif ($item->priority == "U") {
                    $priorityStatus = "Urgent";
                } else {
                    $priorityStatus = "Normal";
                }

                $department = IndentDepartment::pluck("name", "code");
                $item->department = $item->forGetDepartmentName->department_code
                    ? $department[
                        (int) $item->forGetDepartmentName->department_code
                    ]
                    : "";
                $item->result = $result;
                $item->status = $status;
                $item->priorityStatus = $priorityStatus;
                $item->indentData = date_format(
                    date_create($item->indent_date),
                    "d-m-Y"
                );

                return $item;
            });

            if ($department && $status) {
                $data["indent"] = collect($data["indent"])
                    ->where("department", $department)
                    ->where("status", $status);
            } elseif ($department) {
                $data["indent"] = collect($data["indent"])->where(
                    "department",
                    $department
                );
            } elseif ($status) {
                $data["indent"] = collect($data["indent"])->where(
                    "status",
                    $status
                );
            } else {
            }

            $filename = "indentReport.xlsx";
            return Excel::download(new IndentReportExport($data), $filename);
        }

        if ($type == "pdf") {
            $collection = Indent::whereHas("indent_child", function ($q) use (
                $fromDate,
                $toDate,
                $unit
            ) {
                $q->whereBetween("input_date", [$fromDate, $toDate]);

                if (!empty($unit)) {
                    $q->whereIn("unit", $unit);
                }
            })
                ->with("forGetDepartmentName", "indent_child")
                ->orderBy("input_date", "desc")
                ->get();

            $indent = $collection->map(function ($item, $key) {
                $c = 0;
                $p = 0;
                foreach ($item->indent_child as $indentChild) {
                    $check = $indentChild->indent_no;

                    $indentGRN = IndentGRN::where(
                        "indent_no",
                        $indentChild->indent_no
                    )
                        ->where("item_code", $indentChild->item_code)
                        ->first();
                    $indentGRNTotal = IndentGRN::where(
                        "indent_no",
                        $indentChild->indent_no
                    )
                        ->where("item_code", $indentChild->item_code)
                        ->get();

                    if (!empty($indentGRN)) {
                        $totalIndentQuantity = $indentGRN->indent_quantity;
                        if (count($indentGRNTotal) > 1) {
                            $totalReceiveQuantity = $indentGRNTotal->sum(
                                "receive_quantity"
                            );
                        } else {
                            $totalReceiveQuantity =
                                $indentGRN->receive_quantity;
                        }
                        $totalReceiveQuantity == 0
                            ? ($result = 0)
                            : ($result =
                                ($totalReceiveQuantity / $totalIndentQuantity) *
                                100);
                    } else {
                        $result = 0;
                    }

                    if ($result == 0) {
                        $status = "Pending";
                        $p++;
                    }
                    if ($result >= 90) {
                        $status = "Complete";
                        $c++;
                    }
                }

                if (count($item->indent_child) == $c) {
                    $status = "Complete";
                } elseif (count($item->indent_child) == $p) {
                    $status = "Pending";
                } else {
                    $status = "Partial Complete";
                }

                if ($item->priority == "V") {
                    $priorityStatus = "Very important";
                } elseif ($item->priority == "U") {
                    $priorityStatus = "Urgent";
                } else {
                    $priorityStatus = "Normal";
                }

                $department = IndentDepartment::pluck("name", "code");
                $item->department = $item->forGetDepartmentName->department_code
                    ? $department[
                        (int) $item->forGetDepartmentName->department_code
                    ]
                    : "";
                $item->result = $result;
                $item->status = $status;
                $item->priorityStatus = $priorityStatus;
                $item->indentData = date_format(
                    date_create($item->indent_date),
                    "d-m-Y"
                );

                return $item;
            });

            if ($department && $status) {
                $indent = collect($indent)
                    ->where("department", $department)
                    ->where("status", $status);
            } elseif ($department) {
                $indent = collect($indent)->where("department", $department);
            } elseif ($status) {
                $indent = collect($indent)->where("status", $status);
            } else {
            }
            $pdf = PDF::loadView(
                "indent_tracking.reports.indent_report_pdf",
                compact("indent")
            );
            return $pdf->stream("indentReport.pdf");
        }
    }
}
