<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Hr\Unit;
use App\Models\Merch\Brand;
use App\Models\Merch\Buyer;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\ProductType;
use App\Models\Merch\Reservation;
use App\Models\Merch\Season;
use App\Models\Merch\Style;
use DB,Excel;
use Illuminate\Http\Request;
use App\Exports\Merch\ReservationReportExport;
use Yajra\DataTables\DataTables;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Auth;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $unitList = unit_by_id();
        // $unitList = collect($unitList)->pluck('hr_unit_name', 'hr_unit_id');
        // $buyerList = buyer_by_id();
        // $buyerList = collect($buyerList)->pluck('b_name', 'b_id');
        // $prdtypList = product_type_by_id();
        // $prdtypLists = collect($prdtypList)->pluck('prd_type_name', 'prd_type_id');
        // return view('merch.reservation.index_new');
        return view('merch.index');
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $unitList = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');
            $buyerList = collect(buyer_by_id())->pluck('b_name', 'b_id');
            $prdtypLists = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
            $data = ['current_month' => date('Y-m'),
                'title' => 'Reservation',
                'unitList' => $unitList,
                'buyerList' => $buyerList,
                'prdtypList' => $prdtypLists,
                'date' => date("Y-m")
            ];
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function dataTable(Request $request)
    {
        $buyer_permissions = auth()->user()->buyer_permissions();
        //    dd($request->all());

        // $month_year = date('F', mktime(0, 0, 0, $data->res_month, 10)) . "-" . $data->res_year;
        // $data = DB::table('mr_capacity_reservation as mcr')
        $buyers = buyer_by_id();

        $data = DB::table('mr_capacity_reservation as mcr')
        ->leftJoin('hr_unit as hu', 'mcr.hr_unit_id', '=', 'hu.hr_unit_id')
        ->leftJoin('mr_product_type as mpt', 'mcr.prd_type_id', '=', 'mpt.prd_type_id')
        ->select(
            'mcr.id',
            'mcr.res_sah as sah_name',
            'hu.hr_unit_name',
            'mcr.hr_unit_id as unit_id',
            'mcr.b_id as mr_buyer_b_id',
            'mcr.prd_type_id',
            'mpt.prd_type_name',
            'mcr.res_month',
            'mcr.res_year',
            'mcr.res_sewing_smv',
            'mcr.res_quantity',
            'mcr.res_sah',
            DB::raw("CONCAT(DATE_FORMAT(STR_TO_DATE(CONCAT(mcr.res_month, '-', mcr.res_year), '%m-%Y'), '%M'), '-', mcr.res_year) AS month_year"),
            'mcr.res_quantity AS projection',
        )
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('hu.hr_unit_name', 'like', "%{$request->search}%")
                    ->orWhere('mcr.hr_unit_id', 'like', "%{$request->search}%")
                    ->orWhere(DB::raw("CONCAT(DATE_FORMAT(STR_TO_DATE(CONCAT(mcr.res_month, '-', mcr.res_year), '%m-%Y'), '%M'), '-', mcr.res_year)"), 'like', "%{$request->search}%")
                    ->orWhere('mcr.res_quantity', 'like', "%{$request->search}%")
                    ->orWhere('mpt.prd_type_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('filter'), function ($q) use ($request, $buyers) {
            $filter = json_decode($request->filter, true);
            if ($filter) {
                foreach ($filter as $name => $value) {
                    $value = trim($value);
                    if (!empty($value)) {
                        switch ($name) {
                            case 'unit_id':
                                $q->where('mcr.hr_unit_id', $value);
                                break;
                            case 'mr_buyer_b_id':
                                $buyer = collect($buyers)->filter(function ($item) use ($value) {
                                    return stripos($item->b_shortname, $value) !== false || stripos($item->b_name, $value) !== false;
                                })->first();
                                $q->where('mcr.b_id', $buyer->b_id);
                                break;
                            case 'month_year':
                                $q->whereRaw("
                                        CONCAT(DATE_FORMAT(STR_TO_DATE(CONCAT(mcr.res_month, '-', mcr.res_year), '%m-%Y'), '%M'), '-', mcr.res_year) LIKE ?",
                                        ["%{$value}%"]
                                    );
                                break;
                            case 'prd_type_id':
                                $q->where('mcr.prd_type_id', $value);
                                break;

                            case 'projection':
                                $q->where('mcr.res_quantity', $value);
                                break;
                            default:
                                $q->where($name, 'like', "%{$value}%");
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
            $q->orderByDesc('mcr.id');
        });

        $perPage = $request->filled('per_page') ? $request->per_page : 20;
        if ($perPage === 'All' && $data->count() > 0) {
            $perPage = $data->count();
        } else if ($perPage === 'All' && $data->count() == 0) {
            $perPage = 1;
        }

        $paginatedData =  $data->paginate($perPage);

        $res_id = collect($paginatedData->items())->pluck('id')->filter()->values()->toArray();
        $orderData = DB::table('mr_order_entry as moe')
                    ->whereIn('moe.res_id', $res_id)
                    ->select('moe.res_id', DB::raw("SUM(moe.order_qty) AS confirmed"))
                    ->groupBy('moe.res_id')
                    ->get()
                    ->keyBy('res_id');

        $paginatedData->getCollection()->transform(function ($q) use ($orderData) {
            $q->confirmed =  isset($orderData[$q->id]) ? $orderData[$q->id]->confirmed : 0;
            $q->balance =  ($q->res_quantity - $q->confirmed);

            return $q;
        });


        return new QueryBuilderBaseDataTableCollection($paginatedData);
    }


    public function indexOld()
    {
        $unitList = unit_by_id();
        $unitList = collect($unitList)->pluck('hr_unit_name', 'hr_unit_id');
        $buyerList = buyer_by_id();
        $buyerList = collect($buyerList)->pluck('b_name', 'b_id');
        $prdtypList = product_type_by_id();
        $prdtypList = collect($prdtypList)->pluck('prd_type_name', 'prd_type_id');
        return view('merch/reservation/index', compact('unitList', 'buyerList', 'prdtypList'));
    }
    public function getData()
    {

        $team = [];
        $data = Reservation::getReservationData($team);
        $ordered = OrderEntry::getReservationWiseOrderQty();
        // dd($ordered);
        $getUnit = unit_by_id();
        $getBuyer = buyer_by_id();
        $getProductType = product_type_by_id();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('hr_unit_name', function ($data) use ($getUnit) {
                return $getUnit[$data->hr_unit_id]['hr_unit_name'] ?? '';
            })
            ->addColumn('b_name', function ($data) use ($getBuyer) {
                return $getBuyer[$data->b_id]->b_name ?? '';
            })
            ->addColumn('month_year', function ($data) {
                $month_year = date('F', mktime(0, 0, 0, $data->res_month, 10)) . "-" . $data->res_year;
                return $month_year;
            })
            ->addColumn('prd_type_name', function ($data) use ($getProductType) {
                return $getProductType[$data->prd_type_id]->prd_type_name ?? '';
            })
            ->addColumn('projection', function ($data) {
                return $data->res_quantity;
            })
            ->addColumn('confirmed', function ($data) use ($ordered) {
                return $ordered[$data->id]->qty ?? 0;
            })
            ->addColumn('balance', function ($data) use ($ordered) {
                return $data->res_quantity - (isset($ordered[$data->id]) ? ($ordered[$data->id]->qty ?? 0) : 0);
            })

            // ->addColumn('action', function($data) use ($ordered){
            //     $yearMonth = $data->res_year.'-'.$data->res_month;
            //     $resLastMonth = date('Y-m', strtotime('-1 month', strtotime($yearMonth)));
            //     $flag = 0;
            //     if(strtotime(date('Y-m')) > strtotime($resLastMonth)){
            //         $flag = 1;
            //     }
            //     $action_buttons= '<div>
            //         <a class="btn btn-sm btn-primary add-new text-white" data-id="'.$data->id.'" data-type="Edit reservation" data-toggle="tooltip" title="Edit Reservation">
            //             <i class="ace-icon fa fa-pencil"></i>
            //         </a>';
            //         if($data->res_quantity > (isset($ordered[$data->id])?($ordered[$data->id]->qty??0):0) && $flag == 0) {
            //             $action_buttons.= '<a class="btn btn-sm add-new btn-success text-white" data-toggle="tooltip" title="Order Entry" data-type="Order Entry" data-resid="'.$data->id.'">
            //                 <i class="ace-icon fa fa-cart-plus "></i>
            //             </a>';
            //         }
            //         $action_buttons.= '<a class="btn btn-sm add-new btn-secondary text-white" data-toggle="tooltip" title="Order List" data-type="Order List" data-resid="'.$data->id.'">
            //                 <i class="ace-icon fa fa-list"></i>
            //             </a>';
            //     $action_buttons.= "</div>";
            //     return $action_buttons;
            // })

            ->addColumn('action', function ($data) use ($ordered) {
                $yearMonth = $data->res_year . '-' . $data->res_month;
                $resLastMonth = date('Y-m', strtotime('-1 month', strtotime($yearMonth)));
                $flag = 0;
                if (strtotime(date('Y-m')) > strtotime($resLastMonth)) {
                    $flag = 1;
                }
                $action_buttons = "<center><div class=\"btn-group\">
                <a type=\"button\" class=\" dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" title=\"Action\">
                    <i class=\"las la-cog action-icon-group\"></i>
                </a>";
                $action_buttons .= "<div class=\"dropdown-menu\">
                    <a class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-id=\"$data->id\" data-type=\"Edit reservation\" data-toggle=\"tooltip\" title=\"Edit Reservation\">
                    <center><i class=\"ace-icon fa fa-pencil icon-color-edit\"></i></center>
                    </a>";


                // if($data->res_quantity > (isset($ordered[$data->id])?($ordered[$data->id]->qty??0):0) && $flag == 0) {
                //     $action_buttons.= "<a class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Order Entry\" data-type=\"Order Entry\" data-resid=\"$data->id\">
                //     <center><i class=\"ace-icon fa fa-cart-plus icon-color-orderTOpo\"></i></center>
                //     </a>";
                // }
                $action_buttons .= "<a class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Order List\" data-type=\"Order List\" data-resid=\"$data->id\">
                    <center><i class=\"ace-icon fa fa-list icon-color-edit\"></i></center>
                        </a>";
                $action_buttons .= "</div></div></center>";
                return $action_buttons;
            })



            ->rawColumns(['hr_unit_name', 'b_name', 'month_year', 'prd_type_name', 'res_sah', 'projection', 'confirmed', 'balance', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $unitList= unit_by_id();
        $unitList = collect($unitList)->whereIn('hr_unit_id', [1,2,3,16])->pluck('hr_unit_name','hr_unit_id');
        return view('merch/reservation/create', compact('unitList'));
    }

    public function createNew()
    {
        // $unitList = unit_by_id();
        $data['unit'] = unit_by_id();
        // $buyerList = buyer_by_id();
        $data['buyerList'] = buyer_by_id();
        // $prdtypList = product_type_by_id();
        $data['prdtypList'] = product_type_by_id();
        $data['res_quantity'] = 0;
        $data['res_sewing_smv'] = 0;
        $data['res_sah'] = 0;
        $data['res_year_month'] = date('Y-m', strtotime('+1 months'));

        return response()->json($data);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';

        DB::beginTransaction();
        try {
            $resYearMonth = explode('-', $input['res_year_month']);
            $input['res_month'] = $resYearMonth[1];
            $input['res_year'] = $resYearMonth[0];
            // check reservation exists
            $getRes = Reservation::checkReservationExists($input);
            if($getRes == true){
                $data['message'] = "Reservation already exists.";
                return response()->json($data);
            }
            // create reservation
            $input['created_by'] = auth()->user()->id;
            $resId = Reservation::create($input)->id;

            $data['url'] = url()->previous();
            $data['message'] = "Reservation Successfully Save.";

            DB::commit();
            $data['type'] = 'success';
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }
    }

    public function storeNew(Request $request)
    {
        $status = 'error';
        try {
            $dateMonth = date("Y-m", strtotime($request->res_year_month));
            $request->res_year_month = $dateMonth;
            if($request->id) { // Update the data in the database
                $validatedData = $request->validate([
                    'hr_unit_id' => 'required',
                    'b_id' => 'required|integer',
                    'prd_type_id' => 'required',
                    'res_year_month' => 'required',
                    'res_quantity' => 'required',
                    'res_sewing_smv' => 'required',
                    'res_sah' => 'required',
                ]);
                $validatedData['res_year'] = date("Y", strtotime($request->res_year_month));
                $validatedData['res_month'] = date("m", strtotime($request->res_year_month));
                $data = Reservation::find($request->id);
                $validatedData['updated_by'] = Auth::user()->id;
                $validatedData['updated_at'] = date('Y-m-d H:i:s');
                $data->update($validatedData);
                $statusCode = 200;
            } else { // Store the data in the database
                $validatedData = $request->validate([
                    'hr_unit_id' => 'required',
                    'b_id' => 'required|integer',
                    'prd_type_id' => 'required',
                    'res_year_month' => 'required',
                    'res_quantity' => 'required',
                    'res_sewing_smv' => 'required',
                    'res_sah' => 'required',
                ]);



                $data = Reservation::create([
                    'hr_unit_id' => $request->hr_unit_id,
                    'b_id' => $request->b_id,
                    'prd_type_id' => $request->prd_type_id,
                    'res_year_month' => $request->res_year_month,
                    'res_quantity' => $request->res_quantity,
                    'res_sewing_smv' => $request->res_sewing_smv,
                    'res_sah' => $request->res_sah,
                    'created_by' => Auth::user()->id,
                    'res_year' => date("Y", strtotime($request->res_year_month)),
                    'res_month' => date("m", strtotime($request->res_year_month)),
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => auth()->user()->id,
                    'res_status' => 1,
                ]);
                $statusCode = 201;
            }

            $status = 'success';
            $message = 'Data saved successfully';
        } catch (\Exception $e) {
            $status = 'error';
            $statusCode = 400;
            $message = $e->getMessage();
        }

        return response()->json(['status' => $status, 'message' => $message], $statusCode);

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
        $unitList= unit_by_id();
        $unitList = collect($unitList)->whereIn('hr_unit_id', [1,2,3,16])->pluck('hr_unit_name','hr_unit_id');
        $buyerList= buyer_by_id();
        $buyerList = collect($buyerList)->pluck('b_name','b_id');
        $reservation = Reservation::findOrFail($id);
        $prdtypList= product_type_by_id();
        $orderQty = OrderEntry::getOrderQtySumResIdWise($id);
        $orderQty = $orderQty->qty??0;
        $prdtypList = collect($prdtypList)->pluck('prd_type_name','prd_type_id');

        return view('merch/reservation/edit', compact('unitList', 'reservation', 'buyerList', 'prdtypList', 'orderQty'));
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
        $input = $request->all();
        $data['type'] = 'error';
        $yearMonth = explode('-', $input['res_year_month']);
        $input['res_month'] = $yearMonth[1];
        $input['res_year'] = $yearMonth[0];
        // return $input;
        DB::beginTransaction();
        try {
            // check reservation exists
            $getRes = Reservation::checkReservationIdWise($input);
            if($getRes != ''){
                if($getRes->id != $id){
                    $data['message'] = "Reservation already exists.";
                    return response()->json($data);
                }

            }
            $reservation = Reservation::findOrFail($id);

            // update reservation
            $input['updated_by'] = auth()->user()->id;
            $reservation->update($input);
            $data['url'] = url()->previous();
            $data['message'] = "Reservation Successfully Update.";

            DB::commit();
            $data['type'] = 'success';
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }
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

    public function orderEntry($resid)
    {
        try {
            $reservation = Reservation::getReservationIdWiseReservation($resid);
            $reservation->res_month = date('F', mktime(0, 0, 0, $reservation->res_month, 10));

            $ordered = OrderEntry::getOrderQtySumResIdWise($resid);
            $reservation->res_quantity = $reservation->res_quantity - $ordered->qty;

            $seasonList = Style::getSeasonStyleBuyerIdWise($reservation->b_id);
            $seasonList = collect($seasonList)->pluck('text', 'id');
            //dd($reservation);
            return view('merch/order/res_order', compact('reservation', 'seasonList'));
        } catch (\Exception $e) {
            return 'error';
        }

    }

    public function orderStore(Request $request)
    {
        $input = $request->all();
        // dd($input);

        $data['type'] = 'error';
        $yearMonth = explode('-', $input['order_year_month']);
        $input['order_month'] = $yearMonth[1];
        $input['order_year'] = $yearMonth[0];
        // return $input;
        DB::beginTransaction();
        try {
            // check order qty > reservation qty
            if($input['order_qty'] > $input['res_quantity']){
                DB::rollback();
                $data['message'] = "Order quantity can't large then "+$input['res_quantity']+" Quantity!";
                return response()->json($data);
            }

            // order entry & check
            $orderNo = make_order_number($input, $input['order_year']);
            $order = [
                'order_code'          => $orderNo,
                'res_id'              => $input['res_id'],
                'unit_id'             => $input['unit_id'],
                'mr_buyer_b_id'       => $input['b_id'],
                'order_month'         => $input['order_month'],
                'order_year'          => $input['order_year'],
                'mr_style_stl_id'     => $input['mr_style_stl_id'],
                'order_ref_no'        => $input['order_ref_no'],
                'order_qty'           => $input['order_qty'],
                'order_delivery_date' => $input['order_delivery_date'],
                'pcd'                 => $input['pcd'],
                'order_status'        => 1,
                'order_entry_source'  => 0,
                'created_by'          => auth()->user()->id
            ];
            $checkOrder = OrderEntry::getCheckOrderExists($order);
            if($checkOrder == true){
                DB::rollback();
                $data['message'] = "Order Already Exists";
                return response()->json($data);
            }

            $orderId = OrderEntry::insertGetId($order);
            $data['url'] = url('/merch/order/bom/').'/'.$orderId;
            $data['message'] = "Order Entry Successfully.";

            DB::commit();
            $data['type'] = 'success';
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }
    }

    public function orderList($resId)
    {
        try {
            $reservation = Reservation::findOrFail($resId);
            $orderQty = OrderEntry::getOrderQtySumResIdWise($resId);
            $orderQty = $orderQty->qty??0;
            $getOrder = OrderEntry::getOrderListWithStyleResIdWise($resId);
            $getBuyer = buyer_by_id();
            $getUnit = unit_by_id();
            $getSeason = season_by_id();
            $getBrand = brand_by_id();
            return view('merch/reservation/order_list', compact('getOrder', 'getBuyer', 'getUnit', 'getSeason', 'getBrand', 'reservation', 'orderQty'));
        } catch (\Exception $e) {
            return 'error';
        }
    }
    public function checkForOrder(Request $request)
    {
        $input = $request->all();
        try {
            // check reservation
            $reservation = Reservation::getReservationForOrder($input);
            if($reservation != null){
                $order = OrderEntry::getResIdWiseOrder($reservation->id);
                $orderQty = $order->sum??0;
                $balance = $reservation->res_quantity - $orderQty;
                $reservationQty = $balance;
                if($balance >= $input['order_qty']){
                    $reservationQty = $balance;
                }
            }else{
                $reservationQty = $input['order_qty'];
            }
            return view('merch.reservation.for_order', compact('reservation', 'input', 'reservationQty'));

        } catch (\Exception $e) {
            // return $e->getMessage();
            return 'error';
        }
    }

    public function resFilter(Request $request)
    {
        $data['type'] = 'error';
        try {
            $input = $request->all();
            // dd($input);
            // dd($request->all());
            $unit = unit_by_id();
            $buyer = buyer_by_id();
            $productType = product_type_by_id();
            $query = DB::table('mr_capacity_reservation')
                ->select('id', 'b_id', 'hr_unit_id', 'res_month', 'res_year', 'res_quantity', 'res_sah', 'res_sewing_smv', 'prd_type_id');
                if(isset($request->buyer)){
                    $query->whereIn('b_id', $request->buyer);
                }

            $getRes = $query->get();

            $ordered = OrderEntry::getReservationWiseOrderQty();
            $getRes = collect($getRes)->map(function($q)use($unit, $ordered, $productType, $buyer){
                $q->month_year = date('M-Y', strtotime($q->res_year.'-'.$q->res_month.'-01'));
                $q->buyer_name = $buyer[$q->b_id]->b_shortname??'';
                $q->unit_name = $unit[$q->hr_unit_id]['hr_unit_short_name']??'';
                $q->prod_type_name = $productType[$q->prd_type_id]->prd_type_name??'';
                $q->ordered = $ordered[$q->id]->qty??0;
                $q->balance = ($q->res_quantity - $q->ordered);
                return $q;
            });
            if(is_array($request->unit)){
                $getRes = collect($getRes)->whereIn('unit_name', $request->unit)->where('month_year', $request->month_year)->sortByDesc('unit_name')->values();
                if(isset($request->filter_unit)){
                    $getRes = collect($getRes)->whereIn('hr_unit_id', $request->filter_unit)->values();
                }
            }else{
                $getRes = collect($getRes)->where('unit_name', $request->unit)->where('month_year', $request->month_year)->values();
            }
            $totalResQty = collect($getRes)->sum('res_quantity')??0;
            $data['value'] = $getRes;
            $data['totalResQty'] = $totalResQty;

            $urldata = http_build_query($input) . "\n";
            $data['url_data'] = url("/merch/filter-wise-reservation?$urldata&excel=download");
            $data['type'] = 'success';
            if ($request->excel == 'download') {
                $filename = 'Reservation-Report.xlsx';
                return Excel::download(new ReservationReportExport($data), $filename);
            }
            if(isset($input['buyer_group']) && $input['buyer_group'] == 'Yes'){
                $data['buyers'] = collect($getRes)->where('res_quantity','>',0)->groupBy('buyer_name')->map(function($q,$buyer){
                    return (Object)[
                        'name' => $buyer,
                        'total_res_qty' => collect($q)->sum('res_quantity'),
                        'res_list' => $q
                    ];
                })->values();
            }
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }


}
