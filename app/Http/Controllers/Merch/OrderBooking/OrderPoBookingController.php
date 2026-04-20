<?php

namespace App\Http\Controllers\Merch\OrderBooking;

use File;
use Excel;
use stdClass;
use Exception;
use DataTables;
use Carbon\Carbon;
use App\Helpers\Custom;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Merch\MrBooking;
use App\Models\Merch\ProductType;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Merch\MrBookingDetail;
use App\Models\Merch\MrBookingMaster;
use App\Models\StoreInventory\StStocks;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Repository\Merch\PoBomRepository;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StockBooking;
use App\Exceptions\UserDisplayableException;
use App\Exports\Merch\OrderPOBookingReportExcel;
use App\Exports\Merch\OrderPOBookingReportOtherExcel;
use App\Exports\Merch\OrderPOBookingReportThreadExcel;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class OrderPoBookingController extends Controller
{
    private $poBomRepository;
    private $replace_key = [
        "{BOOKING_DATE}",
        "{DELIVERY_DATE}",
        "{BANK_NAME}",
        "{BANK_ADDRESS}",
        "{BANK_BRANCH}",
        "{SWIFT_CODE}",
    ];

    public function __construct(PoBomRepository $poBomRepository)
    {
        $this->poBomRepository = $poBomRepository;
    }

    public function showList()
    {

        try {
            $unitList = collect(unit_by_id())->pluck(
                "hr_unit_name",
                "hr_unit_id"
            );
            $buyerList = collect(buyer_by_id())->pluck("b_name", "b_id");

            $prdtypList = ProductType::pluck("prd_type_name", "prd_type_id");
            $bookingList = DB::table("mr_booking")
                ->distinct("mr_booking_id")
                ->pluck("mr_booking_id", "mr_booking_id");

            return view(
                "merch.order_booking.order_po_booking.order_po_booking_list",
                compact("unitList", "buyerList", "prdtypList", "bookingList")
            );
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function showListNew()
    {
        return view("merch.order_booking.order_po_booking.order_po_booking_list_new");
    }

    public function listAttributes()
    {
        $result['type'] = 'error';
        try {
            $data['edit_booking'] = auth()->user()->can("Edit Booking");
            $data['create_assort_booking'] = auth()->user()->can("Create Assort Booking");
            $data['view_booking'] = auth()->user()->can("View Booking");
            $data['delete_sales_contract'] = auth()->user()->can("Delete Sales Contract");
            $data['delete_booking'] = auth()->user()->can("Delete Booking");
            $data['new_booking_po'] = auth()->user()->can("New Booking");
            $data['create_pi'] = auth()->user()->can("Create PI Booking");
            $data['userId'] = auth()->user()->id;
            $data['superAdmin'] = auth()->user()->hasRole("Super Admin");
            $data['user_id'] = auth()->user()->id;
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function showTrackingList()
    {
        try {
            $unitList = collect(unit_by_id())->pluck(
                "hr_unit_name",
                "hr_unit_id"
            );
            $buyerList = collect(buyer_by_id())->pluck("b_name", "b_id");

            $prdtypList = ProductType::pluck("prd_type_name", "prd_type_id");
            $bookingList = DB::table("mr_booking")
                ->distinct("mr_booking_id")
                ->pluck("mr_booking_id", "mr_booking_id");

            return view(
                "merch.order_tracking.order_po_booking.order_po_booking_list",
                compact("unitList", "buyerList", "prdtypList", "bookingList")
            );
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getPoOrderListData()
    {
        $edit_booking = auth()->user()->can("Edit Booking");
        $create_assort_booking = auth()->user()->can("Create Assort Booking");
        $view_booking = auth()->user()->can("View Booking");
        $delete_sales_contract = auth()->user()->can("Delete Sales Contract");
        $delete_booking = auth()->user()->can("Delete Booking");
        $new_booking_po = auth()->user()->can("New Booking");
        $create_pi = auth()->user()->can("Create PI Booking");
        $userId = auth()->user()->id;
        $superAdmin = auth()->user()->hasRole("Super Admin");
        $team = login_user_team();
        $supplier = supplier_by_id();
        $buyer = buyer_by_id();
        $item = item_by_id();
        $queryBooking = DB::table("mr_booking as b")
            ->select(
                "b.mr_cat_item_id",
                "b.mr_booking_id",
                "b.order_id",
                "b.qty",
                "o.order_code",
                "o.order_qty",
                "s.stl_no"
            )
            ->leftJoin("mr_order_entry as o", "o.order_id", "b.order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
        // if (!auth()->user()->hasRole('Super Admin')) {
            // $queryBooking->where("o.order_type", 1);
            ->where('b.tracking_status', 0);
        // }

        $bookingDetails = $queryBooking->get()
            ->groupBy('mr_booking_id', true);
        // dd($bookingDetails);
        $data = DB::table('mr_booking_masters')
            ->select('mr_booking_id', 'delivery_date as order_delivery_date', 'total_booking_qty as booking_qty', 'ref_date', 'category', 'booking_ref_id',
                'mr_buyer_b_id', 'booking_supplier_id', 'created_at', 'status', 'booking_status', 'pi_status', 'created_by')
            ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // if (!login_user_team()->isEmpty()) {
        //     $data->where(function ($q) {
        //         $q->whereIn("mr_team_id", login_user_team())->orWhere(
        //             "mr_team_id",
        //             null
        //         );
        //     });
        // }
        $data = $data->orderBy("id", "DESC")->get();

        $data = collect($data)
            ->map(function ($q) use ($bookingDetails, $item) {
                if ($bookingDetails[$q->mr_booking_id] ?? null) {
                    $getItems = $bookingDetails[$q->mr_booking_id] ?? "";
                    $garment_qty = collect($getItems)
                        ->unique("order_id")
                        ->sum("qty");
                    $stl_no = collect($getItems)->pluck("stl_no");

                    $q->garment_qty = $garment_qty;
                    $style = $stl_no->first();
                    $q->style_no = $style;
                    // $q->style_no =  Str::of($style)->limit(30);

                    $addition = "";
                    if (count($getItems) > 4) {
                        $addition = "...";
                    }
                    $getItems = collect($getItems)->take(4);
                    $orderCode = [];
                    $items = "";
                    if ($getItems != "") {
                        foreach ($getItems as $key => $value) {
                            $getItem =
                                $item[$value->mr_cat_item_id]->item_name ?? "";
                            // $orderCode = $orderCode == ''?$value->order_code:$orderCode.'<br>'.$value->order_code;
                            $orderCode[] = $value->order_code;
                            $items =
                                $items == ""
                                    ? Str::of($getItem)->limit(30)
                                    : $items .
                                    "<br>" .
                                    Str::of($getItem)->limit(30);
                        }
                        $q->item_name = $items . $addition;
                        $q->order_no = "";
                        if (count($orderCode) > 0) {
                            $orderCode = array_unique($orderCode);
                            // if
                            $q->order_no =
                                implode("<br>", $orderCode) . $addition;
                        }
                        return $q;
                    }
                }
            })
            ->filter();
        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn("mr_booking_id", function ($data) {
                return "<a href=" .
                    url(
                        "merch/order_po_booking/booking_report/" .
                        $data->mr_booking_id
                    ) .
                    ">" .
                    $data->mr_booking_id .
                    "</a>";
            })
            ->editColumn("b_name", function ($data) use ($buyer) {
                return $buyer[$data->mr_buyer_b_id]->b_shortname ?? "";
            })
            ->editColumn("sup_name", function ($data) use ($supplier) {
                $sup_name =
                    $supplier[$data->booking_supplier_id]->sup_name ?? "";
                return Str::of($sup_name)->limit(20);
            })
            ->editColumn("ref_date", function ($data) {
                if (
                    $data->category == "Greige" &&
                    $data->booking_ref_id == null
                ) {
                    return '<a type="button" data-toggle="tooltip" data-placement="top" title="" class="text-red" data-original-title="Assort Booking not complete!">' .
                        $data->ref_date .
                        "</a>";
                } else {
                    return date("Y-m-d", strtotime($data->created_at));
                }
            })
            ->addColumn("action", function ($data) use (
                $create_assort_booking,
                $view_booking,
                $delete_sales_contract,
                $delete_booking,
                $new_booking_po,
                $edit_booking,
                $create_pi, $superAdmin
            ) {
                $action_buttons = "<center><div class=\"btn-group \">
                    <a type=\"button\"  data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"true\" title=\"Action\">
                    <i class=\"las la-cog icon-action action-icon-group\"></i>
                    </a>
                <div class=\"dropdown-menu \">";

                /*if ($edit_booking) {
                    $action_buttons .=
                        "<a href=" .
                        url(
                            "merch/order-booking/" .
                            $data->mr_booking_id .
                            "/edit"
                        ) .
                        " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Edit\">
                    <center><i class=\"ace-icon fa fa-pencil icon-color-costing\"></i></center>
                    </a>";
                }*/

                if ($data->category == "Greige" &&
                    $data->booking_ref_id == null &&
                    $create_assort_booking) {
                    $action_buttons .=
                        "<a href=" .
                        url(
                            "merch/order-assort-booking/" . $data->mr_booking_id
                        ) .
                        " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Create Assort Booking\">
                    <center><i class=\"las la-shopping-cart icon-color-orderTOpo\"></i></center>
                    </a>";
                }
                if ($view_booking) {
                    $action_buttons .=
                        "<a href=" .
                        url(
                            "merch/order_po_booking/booking_report/" .
                            $data->mr_booking_id
                        ) .
                        " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"View\">
                    <center><i class=\"ace-icon fa fa-eye icon-color-bom\"></i></center></a>";
                }

                /*if ($superAdmin || $delete_sales_contract) {
                    $action_buttons .= "<a class=\"dropdown-item btn btn-sm btn-dropdown-icon text-white\" data-toggle=\"tooltip\" id=\"delete_booking_$data->mr_booking_id\" title=\"Delete Booking\" data-booking_no=\"$data->mr_booking_id\" onClick='rollBackBooking(\"$data->mr_booking_id\")'>
                    <center>
                    <i class=\"ace-icon fa fa-trash bigger-120 icon-color-delete\"></i>
                    </center>
                        </a></div></div></center>";
                }*/
                return $action_buttons;
            })
            ->addColumn("hidden_action", function ($data) use (
                $edit_booking,
                $create_assort_booking,
                $delete_sales_contract,
                $delete_booking,
                $new_booking_po,
                $create_pi,
                $view_booking, $userId, $superAdmin
            ) {
                $return = '';
                if ($new_booking_po) {
                    $return .=
                        '<a href="' .
                        url("merch/order-booking/create") .
                        '" class="dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-plus icon-action"></i> New Booking</a>';
                }
                if ($data->booking_status == 2 || $data->booking_status == 3) {
                    if ($data->booking_status == 2) {
                        $url = 'order-booking-remaining-qty';
                    } elseif ($data->booking_status == 3) {
                        $url = 'order-booking-increased-qty';
                    }

                    $return = '<a href="' . url("merch/$url/$data->mr_booking_id") . '" class="dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-plus icon-action"></i> Book Remaining Quantity</a>';
                }

                $editClass = 'disabled-color';
                $editDisble = 'disabled';
                if ($data->status == 0) {
                    $editClass = "";
                    $editDisble = "";
                }
                if ($edit_booking) {
                    $return .=
                        '<a href="' .
                        url("merch/order-booking/$data->mr_booking_id/edit") .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $editClass .
                        '"' .
                        $editDisble .
                        '><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Booking Edit</a>';

                }

                if (
                    $data->category == "Greige" &&
                    $data->booking_ref_id == null &&
                    $create_assort_booking) {
                    $return .=
                        '<a href="' .
                        url("merch/order-assort-booking/$data->mr_booking_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text "><i class="las la-shopping-cart icon-action"></i> Create Assort Booking</a>';
                }

                if ($data->pi_status == 2) {
                    $return .= '<a href="' . url("merch/pi-partial-create/$data->mr_booking_id") . '" class="dropdown-item btn btn-md iq-header popover-text"><i class="ace-icon fa fa-plus icon-color-edit bigger-120"></i>  Book PI Remaining Qty</a>';
                }
                //  $return .= '<a href="'.url("merch/order_po_booking/booking_report/$data->mr_booking_id").'" class="dropdown-item btn btn-md popover-text"><i class="las la-eye icon-action"></i> Booking View</a>';

                $piClass = "disabled-color";
                $piDisble = "disabled";
                if ($data->status == 0 && $data->category != "Greige") {
                    $piClass = "";
                    $piDisble = "";
                }
                if ($create_pi) {
                    $return .=
                        '<a href="' .
                        url("merch/pi/create?booking_no=$data->mr_booking_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $piClass .
                        '"' .
                        $piDisble .
                        '><i class="ace-icon fa fa-plus icon-color-edit bigger-120"></i>  Create PI</a>';
                }
                if ($view_booking) {
                    $return .=
                        '<a href="' .
                        url(
                            "merch/order_po_booking/booking_report/$data->mr_booking_id"
                        ) .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Booking View</a>';
                }
                if ($data->status == 0 && ($userId == $data->created_by || $superAdmin || $delete_booking)) {
                    $return .= '<a class="dropdown-item btn btn-md popover-text btn-dropdown-icon data-toggle="tooltip" id="delete_booking_$data->mr_booking_id" title="Delete Booking" data-booking_no="$data->mr_booking_id" onClick="rollBackBooking('.$data->mr_booking_id.')"><i class="ace-icon fa fa-trash-o icon-color-delete bigger-120"></i>  Booking Delete</a>';
                }else{
                    $return .= '<a class="dropdown-item btn btn-md popover-text btn-dropdown-icon disabled-color" disabled data-toggle="tooltip" id="delete_booking_$data->mr_booking_id" title="Delete Booking" data-booking_no="$data->mr_booking_id"><i class="ace-icon fa fa-trash-o icon-color-delete bigger-120"></i>  Booking Delete</a>';
                }

                return $return;
            })
            ->rawColumns([
                "category",
                "mr_booking_id",
                "order_no",
                "item_name",
                "b_name",
                "sup_name",
                "booking_qty",
                "ref_date",
                "order_delivery_date",
                "action",
                "hidden_action",
            ])
            ->make(true);
    }

    /*public function getPoOrderListDataNew(Request $request)
    {
        $item = item_by_id();

        $search = $request->input('search');
        $filter = $request->filled('filter') ? json_decode($request->filter, true) : null;
        if ($search || $filter) {
            // Query to get booking details
            $bookingDetails = DB::table("mr_booking as b")
                ->select(
                    "b.mr_cat_item_id",
                    "b.mr_booking_id",
                    "b.order_id",
                    "b.qty",
                    "o.order_code",
                    "o.order_qty",
                    "s.stl_no"
                )
                ->leftJoin("mr_order_entry as o", "o.order_id", "b.order_id")
                ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                ->where('b.tracking_status', 0)
                ->get()
                ->groupBy('mr_booking_id');
        }
        

        // Query to get booking masters data
        $query = DB::table('mr_booking_masters as mbm')
            ->select(
                'mbm.id',
                'mbm.category',
                'mbm.mr_booking_id',
                'mbm.mr_buyer_b_id',
                'mbm.booking_supplier_id',
                'mbm.total_booking_qty',
                'mbm.booking_ref_id',
                'mbm.ref_date',
                'mbm.delivery_date',
                'mbm.created_by',
                'mbm.created_at',
                'mbm.status',
            )
            ->whereIn('mbm.mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->orderBy("mbm.id", "DESC")
            ->when($request->filled('search'), function ($q) use ($request, $bookingDetails, $item) {
                $search = $request->search;
                $mr_booking_ids = $bookingDetails->filter(function($items) use ($search) {
                    return collect($items)->pluck('order_code')->contains($search);
                })->keys();
                $mr_booking_stl_ids = $bookingDetails->filter(function($items) use ($search) {
                    return collect($items)->pluck('stl_no')->contains($search);
                })->keys();
                $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
                $filteredSupplierIds = $supplierList->filter(function ($shortname) use ($search) {
                    return stripos($shortname, $search) !== false;
                })->keys()->toArray();
                $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($search) {
                    return stripos($shortname, $search) !== false;
                })->keys()->toArray();
                $q->whereIn('mbm.mr_booking_id', $mr_booking_ids)
                  ->orWhereIn('mbm.mr_booking_id', $mr_booking_stl_ids)
                  ->orWhereIn('mbm.booking_supplier_id', $filteredSupplierIds)
                  ->orWhereIn('mbm.mr_buyer_b_id', $filteredBuyerIds)
                  ->orWhere('mbm.delivery_date', 'like', "%{$search}%")
                  ->orWhere('mbm.mr_booking_id', 'like', "%{$search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request, $bookingDetails, $item) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'supplier':
                                    $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
                                    $filteredSupplierIds = $supplierList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('mbm.booking_supplier_id', $filteredSupplierIds);
                                    break;
                                case 'buyer':
                                    $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                    $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('mbm.mr_buyer_b_id', $filteredBuyerIds);
                                    break;
                                case 'item_name':
                                    $mr_booking_ids = $bookingDetails->filter(function($items) use ($value, $item) {
                                        return collect($items)->pluck('mr_cat_item_id')->contains(function($mr_cat_item_id) use ($value, $item) {
                                            return isset($item[$mr_cat_item_id]) && stripos($item[$mr_cat_item_id]->item_name, $value) !== false;
                                        });
                                    })->keys();
                                    $q->whereIn('mbm.mr_booking_id', $mr_booking_ids);
                                    break;
                                case 'mr_booking_id':
                                    $q->where('mbm.mr_booking_id', $value);
                                    break;
                               case 'style_no':
                                    $mr_booking_ids = $bookingDetails->filter(function($items) use ($value) {
                                        return collect($items)->pluck('stl_no')->contains($value);
                                    })->keys();
                                    $q->whereIn('mbm.mr_booking_id', $mr_booking_ids);
                                    break;
                                case 'order_no':
                                    $mr_booking_ids = $bookingDetails->filter(function($items) use ($value) {
                                        return collect($items)->pluck('order_code')->contains($value);
                                    })->keys();
                                    $q->whereIn('mbm.mr_booking_id', $mr_booking_ids);
                                    break;
                                case 'refDate':
                                    $value = str_replace("\t", "", $value);
                                    $q->where(function ($query) use ($value) {
                                        $query->where(function ($subQuery) use ($value) {
                                            $subQuery->where('mbm.category', 'Greige')
                                                ->whereNull('mbm.booking_ref_id')
                                                ->whereDate('mbm.ref_date', 'like', "{$value}%");
                                        })
                                        ->orWhere(function ($subQuery) use ($value) {
                                            $subQuery->where(function ($subQuery2) use ($value) {
                                                $subQuery2->where('mbm.category', '!=', 'Greige')
                                                    ->orWhereNotNull('mbm.booking_ref_id');
                                            })
                                            ->whereDate('mbm.created_at', 'like', "{$value}%");
                                        });
                                    });
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query, $bookingDetails, $item);
        }

        // Paginate results based on request input
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        // return $results['data'];

        // Process the booking masters data
        $bookingIds = collect($results->items())->pluck('mr_booking_id')->toArray();
        if(count($bookingIds) > 0 && $perPage !== 'All') {
            $bookingDetails = DB::table("mr_booking as b")
                ->select(
                    "b.mr_cat_item_id",
                    "b.mr_booking_id",
                    "b.order_id",
                    "b.qty",
                    "o.order_code",
                    "o.order_qty",
                    "s.stl_no"
                )
                ->leftJoin("mr_order_entry as o", "o.order_id", "b.order_id")
                ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                ->whereIn('b.mr_booking_id', $bookingIds)
                ->get()
                ->groupBy('mr_booking_id');
        }
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $suppliers = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
        $results->getCollection()->transform(function ($q) use ($bookingDetails, $item, $buyerList, $suppliers) {
            if (isset($bookingDetails[$q->mr_booking_id])) {
                $getItems = $bookingDetails[$q->mr_booking_id] ?? "";
                $garment_qty = collect($getItems)->unique("order_id")->sum("qty");
                $stl_no = collect($getItems)->pluck("stl_no")->first();

                // $q->getItems = $getItems;
                $refDate = ($q->category == "Greige" && (!property_exists($q, 'booking_ref_id') || $q->booking_ref_id == null))
                ? $q->ref_date
                : $q->created_at;

                $q->refDate = $refDate;
                $q->garment_qty = $garment_qty;
                $q->style_no = $stl_no;
                $q->buyer = $buyerList[$q->mr_buyer_b_id] ?? '';
                $supplierName = $suppliers[$q->booking_supplier_id] ?? '';
                $q->supplier = strlen($supplierName) > 15 ? substr($supplierName, 0, 15) . '...' : $supplierName;

                $addition = count($getItems) > 4 ? "..." : "";
                $getItems = collect($getItems)->take(4);

                $orderCode = [];
                $nameList = [];
                collect($getItems)->map(function ($value) use ($item, &$nameList, &$orderCode) {
                    $nameList[] = $item[$value->mr_cat_item_id]->item_name;
                    $orderCode[] = $value->order_code;
                });

                $q->item_name = implode("<br /> ", array_unique($nameList)) . $addition;
                $q->order_no = implode("<br /> ", array_unique($orderCode)) . $addition;
            }

            return $q;
        });

        return new QueryBuilderBaseDataTableCollection($results);
    }*/

    public function getPoOrderListDataNew(Request $request)
    {
        $item = item_by_id();
        $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
        
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');

        $search = $request->input('search');
        $filter = $request->filled('filter') ? json_decode($request->filter, true) : null;
        if ($filter && is_array($filter)) {
            $allEmpty = collect($filter)->every(function($value) {
                return empty($value) && $value !== '0';
            });

            if ($allEmpty) {
                $filter = null;
            }
        }

        $perPage = $request->input('per_page', 20);

        // Function to get bookingDetails filtered by IDs (to reuse)
        $getBookingDetailsByIds = function(array $bookingIds) {
            return DB::table("mr_booking as b")
                ->select(
                    "b.mr_cat_item_id",
                    "b.mr_booking_id",
                    "b.order_id",
                    "b.qty",
                    "o.order_code",
                    "o.order_qty",
                    "s.stl_no",
                    "m.new_booking",
                    DB::raw("CASE WHEN f.id IS NOT NULL THEN 1 ELSE 0 END as booking_files"),
                    "m.id as master_id"
                )
                ->leftJoin("mr_order_entry as o", "o.order_id", "b.order_id")
                ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                ->leftJoin("mr_booking_masters as m", "m.id", "b.booking_master_id")
                ->leftJoin("mr_booking_files as f", "f.bm_id", "m.id")
                // ->whereIn('b.mr_booking_id', $bookingIds)
                ->whereIn(DB::raw("CAST(b.mr_booking_id AS CHAR)"), $bookingIds)
                ->where('b.tracking_status', 0)
                ->get()->map(function ($item) {
                    $item->new_booking = (int) $item->new_booking == 0 ? false : true;
                    $item->booking_files = (int) $item->booking_files == 0 ? false : true;

                    return $item;
                })
                ->groupBy('mr_booking_id');
        };

        // Initially, $bookingDetails is empty. Only fill it if needed
        $bookingDetails = collect();

        if ($search || $filter) {
            $bookingDetailsQuery = DB::table("mr_booking as b")
                ->select(
                    "b.mr_cat_item_id",
                    "b.mr_booking_id",
                    "b.order_id",
                    "b.qty",
                    "o.order_code",
                    "o.order_qty",
                    "s.stl_no"
                )
                ->leftJoin("mr_order_entry as o", "o.order_id", "b.order_id")
                ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                ->where('b.tracking_status', 0);

            if ($request->filled('search')) {
                $search = $request->search;
                $bookingDetailsQuery->where(function($q) use ($search) {
                    $q->where('o.order_code', 'like', "%{$search}%")
                      ->orWhere('s.stl_no', 'like', "%{$search}%");
                });
            }

            // For filter by style_no or order_no:
            if ($request->filled('filter')) {
                $filter = json_decode($request->filter, true);
                if (!empty($filter['style_no'])) {
                    $styleNo = $filter['style_no'];
                    $bookingDetailsQuery->where('s.stl_no', 'like', "%{$styleNo}%");
                }
                if (!empty($filter['order_no'])) {
                    $orderNo = $filter['order_no'];
                    $bookingDetailsQuery->where('o.order_code', 'like', "%{$orderNo}%");
                }
                // For item_name, it's tricky since it depends on $item array; might need a join or keep as is
            }

            $bookingDetails = $bookingDetailsQuery->get()->groupBy('mr_booking_id');
        }

        // Start the booking master query
        $query = DB::table('mr_booking_masters as mbm')
            ->select(
                'mbm.id',
                'mbm.category',
                'mbm.mr_booking_id',
                'mbm.mr_buyer_b_id',
                'mbm.booking_supplier_id',
                'mbm.total_booking_qty',
                'mbm.booking_ref_id',
                'mbm.ref_date',
                'mbm.delivery_date',
                'mbm.created_by',
                'mbm.created_at',
                'mbm.status',
                'mbm.new_booking',
                'mbm.sent_status',   // already boolean — can alias if needed

                // Sent by: "John Doe return to merch at 1st June, 2026"
                DB::raw("
                    CASE 
                        WHEN mbm.sent_status = 1 AND u1.name IS NOT NULL 
                        THEN CONCAT(
                            u1.name, 
                            ' sent to store at ', 
                            DATE_FORMAT(mbm.store_sent_at, '%D %M, %Y')
                        )
                        ELSE NULL 
                    END as sent_by
                "),

                // Return flag
                DB::raw("
                    CASE 
                        WHEN mbm.sent_status = 0 
                        AND mbm.store_return_by IS NOT NULL 
                        AND mbm.store_return_at IS NOT NULL 
                        THEN TRUE 
                        ELSE FALSE 
                    END as is_store_return
                "),

                // Returned by: "Jane Smith return to merch at 15th July, 2026"
                DB::raw("
                    CASE 
                        WHEN mbm.store_return_by IS NOT NULL 
                        AND u2.name IS NOT NULL 
                        THEN CONCAT(
                            u2.name, 
                            ' return to merch at ', 
                            DATE_FORMAT(mbm.store_return_at, '%D %M, %Y')
                        )
                        ELSE NULL 
                    END as return_by
                ")
            )
            ->leftJoin('users as u1', 'u1.id', 'mbm.sent_by')
            ->leftJoin('users as u2', 'u2.id', 'mbm.store_return_by')
            ->whereIn('mbm.mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->orderBy('mbm.id', 'DESC');

        // Helper: Add a grouped OR where clause for search
        if ($search) {
            $mrBookingIdsByOrderCode = $bookingDetails->filter(function($items) use ($search) {
                return collect($items)->pluck('order_code')->contains($search);
            })->keys()->all();

            $mrBookingIdsByStyleNo = $bookingDetails->filter(function($items) use ($search) {
                return collect($items)->pluck('stl_no')->contains($search);
            })->keys()->all();

            $filteredSupplierIds = $supplierList->filter(function ($supName) use ($search) {
                return stripos($supName, $search) !== false;
            })->keys()->all();

            $filteredBuyerIds = $buyerList->filter(function ($buyerName) use ($search) {
                return stripos($buyerName, $search) !== false;
            })->keys()->all();

            $query->where(function($q) use (
                $mrBookingIdsByOrderCode, 
                $mrBookingIdsByStyleNo, 
                $filteredSupplierIds, 
                $filteredBuyerIds, 
                $search
            ) {
                $q->whereIn('mbm.mr_booking_id', $mrBookingIdsByOrderCode)
                  ->orWhereIn('mbm.mr_booking_id', $mrBookingIdsByStyleNo)
                  ->orWhereIn('mbm.booking_supplier_id', $filteredSupplierIds)
                  ->orWhereIn('mbm.mr_buyer_b_id', $filteredBuyerIds)
                  ->orWhere('mbm.delivery_date', 'like', "%{$search}%")
                  ->orWhere('mbm.mr_booking_id', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($filter && is_array($filter)) {
            foreach ($filter as $name => $value) {
                $value = trim($value);
                if ($value === '') continue;

                switch ($name) {
                    case 'supplier':
                        $filteredSupplierIds = $supplierList->filter(function ($supName) use ($value) {
                            return stripos($supName, $value) !== false;
                        })->keys()->all();

                        $query->whereIn('mbm.booking_supplier_id', $filteredSupplierIds);
                        break;

                    case 'buyer':
                        $filteredBuyerIds = $buyerList->filter(function ($buyerName) use ($value) {
                            return stripos($buyerName, $value) !== false;
                        })->keys()->all();

                        $query->whereIn('mbm.mr_buyer_b_id', $filteredBuyerIds);
                        break;

                    case 'item_name':
                        // Filter bookingDetails by item_name containing value
                        $mrBookingIdsByItem = $bookingDetails->filter(function($items) use ($value, $item) {
                            return collect($items)->pluck('mr_cat_item_id')->contains(function($mr_cat_item_id) use ($value, $item) {
                                return isset($item[$mr_cat_item_id]) && stripos($item[$mr_cat_item_id]->item_name, $value) !== false;
                            });
                        })->keys()->all();

                        $query->whereIn('mbm.mr_booking_id', $mrBookingIdsByItem);
                        break;

                    case 'mr_booking_id':
                        $query->where('mbm.mr_booking_id', $value);
                        break;

                    case 'style_no':
                        $mrBookingIdsByStyle = $bookingDetails->filter(function($items) use ($value) {
                            return collect($items)->pluck('stl_no')->contains($value);
                        })->keys()->all();

                        $query->whereIn('mbm.mr_booking_id', $mrBookingIdsByStyle);
                        break;

                    case 'order_no':
                        $mrBookingIdsByOrder = $bookingDetails->filter(function($items) use ($value) {
                            return collect($items)->pluck('order_code')->contains($value);
                        })->keys()->all();

                        $query->whereIn('mbm.mr_booking_id', $mrBookingIdsByOrder);
                        break;

                    case 'refDate':
                        $value = str_replace("\t", "", $value);
                        $query->where(function ($q) use ($value) {
                            $q->where(function ($sub) use ($value) {
                                $sub->where('mbm.category', 'Greige')
                                    ->whereNull('mbm.booking_ref_id')
                                    ->whereDate('mbm.ref_date', 'like', "{$value}%");
                            })->orWhere(function ($sub) use ($value) {
                                $sub->where(function ($sub2) {
                                    $sub2->where('mbm.category', '!=', 'Greige')
                                        ->orWhereNotNull('mbm.booking_ref_id');
                                })->whereDate('mbm.created_at', 'like', "{$value}%");
                            });
                        });
                        break;

                    default:
                        $query->where($name, 'like', "%{$value}%");
                        break;
                }
            }
        }

        // Handle export case first
        if ($request->input('export') === 'excel') {
            $results = $query->get();

            // dd($results);

            // dd("hi");
            // Get all booking IDs for details
            $bookingIds = $results->pluck('mr_booking_id')->all();

            // dd($bookingIds);
            $bookingDetails = $bookingIds ? $getBookingDetailsByIds($bookingIds) : collect();

            // dd($bookingDetails);

            return $this->exportToExcel($results, $bookingDetails, $item);
        }

        // Pagination
        if (strtolower($perPage) === 'all') {
            $results = $query->get();
        } else {
            $results = $query->paginate($perPage);
        }

        // Fetch booking details for paginated booking masters
        $bookingIds = collect($results->items())->pluck('mr_booking_id')->all();

        if (!empty($bookingIds)) {
            $bookingDetails = $getBookingDetailsByIds($bookingIds);
        } else {
            $bookingDetails = collect();
        }

        // Prepare supplier & buyer lists for transformation
        $buyers = $buyerList;
        $suppliers = $supplierList->filter(function($supName, $supId) {
            // Filter active suppliers only, if possible. Assuming you have 'status' info in original array
            return true;
        });

        // dd($results);

        // Transform results with extra computed fields
        $results->getCollection()->transform(function ($q) use ($bookingDetails, $item, $buyers, $suppliers) {
            if (isset($bookingDetails[$q->mr_booking_id])) {
                $items = $bookingDetails[$q->mr_booking_id];
                $garment_qty = collect($items)->unique('order_id')->sum('qty');
                $style_no = collect($items)->pluck('stl_no')->first();

                $refDate = ($q->category == 'Greige' && (empty($q->booking_ref_id) || $q->booking_ref_id === null))
                    ? $q->ref_date
                    : $q->created_at;

                $q->refDate = $refDate;
                $q->garment_qty = $garment_qty;
                $q->style_no = $style_no;
                $q->buyer = $buyers[$q->mr_buyer_b_id] ?? '';
                $supplierName = $suppliers[$q->booking_supplier_id] ?? '';
                // Clean up malformed UTF-8
                $supplierName = iconv('UTF-8', 'UTF-8//IGNORE', $supplierName);
                $q->supplier = mb_strlen($supplierName, 'UTF-8') > 15
                    ? mb_substr($supplierName, 0, 15, 'UTF-8') . '...'
                    : $supplierName;

                $addition = count($items) > 4 ? '...' : '';
                $items = collect($items)->take(4);

                $itemNames = [];
                $orderCodes = [];
                foreach ($items as $itemEntry) {
                    if (isset($item[$itemEntry->mr_cat_item_id])) {
                        $itemNames[] = $item[$itemEntry->mr_cat_item_id]->item_name;
                    }
                    $orderCodes[] = $itemEntry->order_code;
                }

                $q->item_name = implode("<br />", array_unique($itemNames)) . $addition;
                $q->order_no = implode("<br />", array_unique($orderCodes)) . $addition;
                $q->is_new = $items->first()->new_booking;
                $q->has_files = $items->first()->booking_files;
                $q->master_id = $items->first()->master_id;
            }

            return $q;
        });

        return new QueryBuilderBaseDataTableCollection($results);

    }

    // private function exportToExcel($query, $bookingDetails, $item)
    // {

    //     // dd($bookingDetails);
    //     $filename = 'Booking-List.xlsx';
    //     $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($bookingDetails,$item) {
    //         $stl_no = '';
    //         $refDate = '';
    //         $order_no = '';
    //         $item_name = '';
    //         $buyer = '';
    //         $supplier = '';
    //         $garment_qty = 0;
    //         $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
    //         $suppliers = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
    //         if (isset($bookingDetails[$row->mr_booking_id])) {
    //             $getItems = $bookingDetails[$row->mr_booking_id] ?? "";
    //             $garment_qty = collect($getItems)->unique("order_id")->sum("qty");
    //             $stl_no = collect($getItems)->pluck("stl_no")->first();

    //             if($row->category == "Greige" && $row->booking_ref_id == null){
    //                 $refDate = $row->ref_date;
    //             }else{
    //                 $refDate = $row->created_at;
    //             }
    //             $row->refDate = $refDate;
    //             $row->garment_qty = $garment_qty;
    //             $row->style_no = $stl_no;
    //             $buyer = $buyerList[$row->mr_buyer_b_id] ?? '';
    //             $supplierName = $suppliers[$row->booking_supplier_id] ?? '';
    //             $supplier = strlen($supplierName) > 15 ? substr($supplierName, 0, 15) . '...' : $supplierName;

    //             $addition = count($getItems) > 4 ? "..." : "";
    //             $getItems = collect($getItems)->take(4);

    //             $orderCode = [];
    //             $nameList = [];
    //             collect($getItems)->map(function ($value) use ($item, &$nameList, &$orderCode) {
    //                 $nameList[] = $item[$value->mr_cat_item_id]->item_name;
    //                 $orderCode[] = $value->order_code;
    //             });

    //             $item_name = implode(", ", array_unique($nameList)) . $addition;
    //             $order_no = implode(", ", array_unique($orderCode)) . $addition;
    //         }
    //         return [
    //             'Category' => $row->category,
    //             'Booking Reference' => $row->mr_booking_id,
    //             'Style' => $stl_no,
    //             'Order' => $order_no,
    //             'Items' => $item_name,
    //             'Buyer' => $buyer,
    //             'Supplier' => $supplier,
    //             'Booking Qty' => $row->total_booking_qty,
    //             'Garment Qty' => $garment_qty,
    //             'Assort date' => $refDate,
    //             'Delivery Date' => $row->delivery_date,
    //         ];
    //     });

    //     dd($exportedFilePath);

    //     $explodedPath = explode('/', $exportedFilePath);
    //     $fileName = end($explodedPath);
    //     return response()->json(['download' => config('app.url') . '/' . $fileName]);
    // }

    private function exportToExcel($query, $bookingDetails, $item)
    {
        $filename = 'Booking-List.xlsx';

        // If $query is a Builder, call ->get(), otherwise assume it's already a Collection/array.
        $source = $query instanceof \Illuminate\Database\Eloquent\Builder ? $query->get() : $query;

        $exportedFilePath = (new FastExcel($source))->export($filename, function($row) use ($bookingDetails, $item) {
            $stl_no = '';
            $refDate = '';
            $order_no = '';
            $item_name = '';
            $buyer = '';
            $supplier = '';
            $garment_qty = 0;

            $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $suppliers = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');

            if (isset($bookingDetails[$row->mr_booking_id])) {
                $getItems = $bookingDetails[$row->mr_booking_id] ?? "";
                $garment_qty = collect($getItems)->unique("order_id")->sum("qty");
                $stl_no = collect($getItems)->pluck("stl_no")->first();

                if ($row->category == "Greige" && $row->booking_ref_id == null) {
                    $refDate = $row->ref_date;
                } else {
                    $refDate = $row->created_at;
                }
                $row->refDate = $refDate;
                $row->garment_qty = $garment_qty;
                $row->style_no = $stl_no;
                $buyer = $buyerList[$row->mr_buyer_b_id] ?? '';
                $supplierName = $suppliers[$row->booking_supplier_id] ?? '';
                $supplier = strlen($supplierName) > 15 ? substr($supplierName, 0, 15) . '...' : $supplierName;

                $addition = count($getItems) > 4 ? "..." : "";
                $getItems = collect($getItems)->take(4);

                $orderCode = [];
                $nameList = [];
                collect($getItems)->map(function ($value) use ($item, &$nameList, &$orderCode) {
                    $nameList[] = $item[$value->mr_cat_item_id]->item_name;
                    $orderCode[] = $value->order_code;
                });

                $item_name = implode(", ", array_unique($nameList)) . $addition;
                $order_no = implode(", ", array_unique($orderCode)) . $addition;
            }

            return [
                'Category' => $row->category,
                'Booking Reference' => $row->mr_booking_id,
                'Style' => $stl_no,
                'Order' => $order_no,
                'Items' => $item_name,
                'Buyer' => $buyer,
                'Supplier' => $supplier,
                'Booking Qty' => $row->total_booking_qty,
                'Garment Qty' => $garment_qty,
                'Assort date' => $refDate,
                'Delivery Date' => $row->delivery_date,
            ];
        });

        // dd($exportedFilePath); // remove or keep for debug

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }


    public function getSampleOrderListData()
    {
        $team = login_user_team();
        $supplier = supplier_by_id();
        $buyer = buyer_by_id();
        $item = item_by_id();
        $bookingDetails = DB::table("mr_booking as b")
            ->select(
                "b.mr_booking_id",
                "b.mr_cat_item_id",
                "b.order_id",
                "o.order_code",
                "o.order_qty",
                "s.stl_no"
            )
            ->leftJoin("mr_order_entry as o", "o.order_id", "b.order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            // ->where("o.order_type", 2)
            ->where('b.tracking_status', 1)
            ->get()
            ->groupBy('mr_booking_id', true);
        // dd($bookingDetails);
        $data = DB::table('mr_booking_masters')
            ->select('mr_booking_id', 'delivery_date as order_delivery_date', 'total_booking_qty as booking_qty', 'ref_date', 'category', 'booking_ref_id', 'mr_buyer_b_id', 'booking_supplier_id', 'created_at', 'status', 'sent_status')
            ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // if (!login_user_team()->isEmpty()) {
        //     $data->where(function ($q) {
        //         $q->whereIn("mr_team_id", login_user_team())->orWhere(
        //             "mr_team_id",
        //             null
        //         );
        //     });
        // }
        $data = $data->orderBy("id", "DESC")->get();
        $data = collect($data)
            ->map(function ($q) use ($bookingDetails, $item) {
                if ($bookingDetails[$q->mr_booking_id] ?? null) {
                    $getItems = $bookingDetails[$q->mr_booking_id] ?? "";
                    $garment_qty = collect($getItems)
                        ->unique("order_id")
                        ->sum("order_qty");
                    $stl_no = collect($getItems)->pluck("stl_no");

                    $q->garment_qty = $garment_qty;
                    $style = $stl_no->first();
                    $q->style_no = $style;
                    // $q->style_no =  Str::of($style)->limit(30);

                    $addition = "";
                    // dump($getItems);
                    if (count($getItems) > 4) {
                        $addition = "...";
                    }
                    $getItems = collect($getItems)->take(4);
                    $orderCode = [];
                    $items = "";
                    if ($getItems != "") {
                        foreach ($getItems as $key => $value) {
                            $getItem =
                                $item[$value->mr_cat_item_id]->item_name ?? "";
                            // $orderCode = $orderCode == ''?$value->order_code:$orderCode.'<br>'.$value->order_code;
                            $orderCode[] = $value->order_code;
                            $items =
                                $items == ""
                                    ? Str::of($getItem)->limit(30)
                                    : $items .
                                    "<br>" .
                                    Str::of($getItem)->limit(30);
                        }
                        $q->item_name = $items . $addition;
                        $q->order_no = "";
                        if (count($orderCode) > 0) {
                            $orderCode = array_unique($orderCode);
                            // if
                            $q->order_no =
                                implode("<br>", $orderCode) . $addition;
                        }
                        return $q;
                    }
                }
            })
            ->filter();
        // dd($data);
        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn("mr_booking_id", function ($data) {
                return "<a href=" .
                    url(
                        "merch/order_po_booking/booking_report/" .
                        $data->mr_booking_id
                    ) .
                    ">" .
                    $data->mr_booking_id .
                    "</a>";
            })
            ->editColumn("b_name", function ($data) use ($buyer) {
                return $buyer[$data->mr_buyer_b_id]->b_shortname ?? "";
            })
            ->editColumn("sup_name", function ($data) use ($supplier) {
                $sup_name =
                    $supplier[$data->booking_supplier_id]->sup_name ?? "";
                return Str::of($sup_name)->limit(20);
            })
            ->editColumn("ref_date", function ($data) {
                if (
                    $data->category == "Greige" &&
                    $data->booking_ref_id == null
                ) {
                    return '<a type="button" data-toggle="tooltip" data-placement="top" title="" class="text-red" data-original-title="Assort Booking not complete!">' .
                        $data->ref_date .
                        "</a>";
                } else {
                    return date("Y-m-d", strtotime($data->created_at));
                }
            })
            ->addColumn("action", function ($data) {
                $action_buttons =
                    "<center><div class=\"btn-group \">
                    <a type=\"button\"  data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"true\" title=\"Action\">
                    <i class=\"las la-cog icon-action action-icon-group\"></i>
                    </a>
                <div class=\"dropdown-menu \">
                    <a href=" .
                    url(
                        "merch/order-tracking/" . $data->mr_booking_id . "/edit"
                    ) .
                    " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Edit\">
                    <center><i class=\"ace-icon fa fa-pencil icon-color-costing\"></i></center>
                    </a>";
                if (
                    $data->category == "Greige" &&
                    $data->booking_ref_id == null
                ) {
                    $action_buttons .=
                        "<a href=" .
                        url(
                            "merch/order-assort-tracking/" .
                            $data->mr_booking_id
                        ) .
                        " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Create Assort Booking\">
                    <center><i class=\"las la-shopping-cart icon-color-orderTOpo\"></i></center>
                    </a>";
                }
                $action_buttons .=
                    "<a href=" .
                    url(
                        "merch/order_po_booking/booking_report/" .
                        $data->mr_booking_id
                    ) .
                    " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"View\">
                    <center><i class=\"ace-icon fa fa-eye icon-color-bom\"></i></center></a>";
                if (
                    auth()
                        ->user()
                        ->hasRole("Super Admin") ||
                    auth()
                        ->user()
                        ->can("Sales Contract Delete")
                ) {
                    $action_buttons .= "<a class=\"dropdown-item btn btn-sm btn-dropdown-icon text-white\" data-toggle=\"tooltip\" id=\"delete_booking_$data->mr_booking_id\" title=\"Delete Booking\" data-booking_no=\"$data->mr_booking_id\" onClick='rollBackBooking(\"$data->mr_booking_id\")'>
                    <center>
                    <i class=\"ace-icon fa fa-trash bigger-120 icon-color-delete\"></i>
                    </center>
                        </a></div></div></center>";
                }
                return $action_buttons;
            })
            ->addColumn('hidden_action', function ($data) {

                $return = '<a href="' . url("merch/order-booking/create") . '" class="dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-plus icon-action"></i> New Booking</a>';
                $editClass = 'disabled-color';
                $editDisble = 'disabled';
                if ($data->sent_status == 0) {
                    $editClass = "";
                    $editDisble = "";
                }
                $return .=
                    '<a href="' .
                    url("merch/order-tracking/$data->mr_booking_id/edit") .
                    '" class="dropdown-item btn btn-md iq-header popover-text ' .
                    $editClass .
                    '"' .
                    $editDisble .
                    '><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Tracking Edit</a>';


                if ($data->category == 'Greige' && $data->booking_ref_id == null) {
                    $return .= '<a href="' . url("merch/order-assort-booking/$data->mr_booking_id") . '" class="dropdown-item btn btn-md iq-header popover-text "><i class="las la-shopping-cart icon-action"></i> Create Assort Booking</a>';
                }

                $sentClass = "disabled-color";
                $sentDisble = "disabled";
                if ($data->sent_status == 0) {
                    $sentClass = "";
                    $sentDisble = "";
                }
                $return .=
                    '<a onClick="sendToCommercial('.$data->mr_booking_id.')" class="dropdown-item btn btn-md iq-header popover-text ' .
                    $sentClass .
                    '"' .
                    $sentDisble .
                    '><i class="las la-mail-bulk icon-action"></i> Send To Commercial</a>';

                $piClass = "disabled-color";
                $piDisble = "disabled";
                if ($data->status == 0 && $data->category != "Greige") {
                    $piClass = "";
                    $piDisble = "";
                }
                // $return .=
                //     '<a href="' .
                //     url("merch/pi/create?booking_no=$data->mr_booking_id") .
                //     '" class="dropdown-item btn btn-md iq-header popover-text ' .
                //     $piClass .
                //     '"' .
                //     $piDisble .
                //     '><i class="ace-icon fa fa-plus icon-color-edit bigger-120"></i>  Create PI</a>';

                $return .=
                    '<a href="' .
                    url(
                        "merch/order_po_booking/booking_report/$data->mr_booking_id"
                    ) .
                    '" class="dropdown-item btn btn-md popover-text"><i class="las la-eye icon-action"></i> Booking View</a>';

                return $return;
            })
            ->rawColumns([
                "category",
                "mr_booking_id",
                "order_no",
                "item_name",
                "b_name",
                "sup_name",
                "booking_qty",
                "ref_date",
                "order_delivery_date",
                "action",
                "hidden_action",
            ])
            ->make(true);
    }

    public function bookingReport(Request $request, $booking_id)
    {
        // dd($request->supply_send);
        $data = $this->bookingReportData($booking_id);

        $view_type = $request["view_type"];
        $supply_send = $request->supply_send ?? 0;
        $booking_info = $data["booking_info"];
        // $booking_items_id = $booking_info->mr_cat_item_id;
       // $booking_order_id = $booking_info->order_id;
        $bookingMaster = $data["bookingMaster"];
        $bookingDetails = $data["bookingDetails"];
       // dd($bookingDetails);
        $buyer_id = $bookingMaster[0]->mr_buyer_b_id;
        $mr_booking_garment_qty = collect($bookingDetails)
            ->unique("order_code")
            ->sum("mr_booking_garment_qty");
        $greige_order_qty = $bookingDetails->first()->greige_order_qty ?? "";
        $depends_on = $bookingDetails->first()->depends_on ?? "";

        $booking_category = $data["booking_category"];
        $reportType = $data["reportType"];
        $getTex = thread_tex_by_id();
        $getShade = thread_shade_by_id();
        $color = material_color_by_id();
        $size = size_by_id();
        $brandList = brand_by_id();
        $getSeason = season_by_id();
        $tape_color = tape_color_by_id();
        $article = article_by_id();
        $uom = uom_by_id();
        $carton_type = carton_by_id();
        $getCountry = country_by_id();
        $po_no_list = [];

        $thread_brand = DB::table("mr_thread_brand")
            ->get()
            ->keyBy("id");
        // dd($thread_brand);
        $total_booking_qty_master = $bookingMaster->first()->total_booking_qty;
        // dd($total_booking_qty_master);

        $zipper_uom = "";
        if ($bookingMaster->first()->zipper_uom != 0) {
            $zipper_uom = isset($bookingMaster->first()->zipper_uom)
                ? $uom[$bookingMaster->first()->zipper_uom]->measurement_name
                : "";
        }

        // dd($booking_item_id,$bookingDetails);
        $mr_booking_ids = collect($bookingDetails)
            ->pluck("id")
            ->unique();
        $items = collect($bookingDetails)
            ->pluck("item_name", "mr_cat_item_id")
            ->unique();
        if (sizeof($items) > 1) {
            $item_name = implode(", ", $items->all());
        } else {
            $item_name = $items->first();
        }
        $booking_items_id = $items->keys();

        $order_codes = collect($bookingDetails)
            ->pluck("order_code", "order_id")
            ->unique();

        $order_ref_no = implode(", ", $order_codes->all());
        // if(sizeof($order_codes)>1){
        //     $order_ref_no = implode(', ', $order_codes->all());
        // }else{
        //     $order_ref_no = $order_codes->first();
        // }

        $order_ids = $order_codes->keys();

        $product_no_info = collect($bookingDetails)
            ->pluck("product_no", "order_id")
            ->unique();

        $product_no = implode(",", $product_no_info->all());

        $po_info = DB::table("mr_purchase_order")
            ->whereIn("mr_order_entry_order_id", $order_ids)
            ->select("po_no")
            ->get()
            ->unique()
            ->values();

        // $po_info = new stdClass();
        $po_no = implode(",", array_column($po_info->all(), "po_no"));

        $order_style = collect($bookingDetails)
            ->pluck("stl_id")
            ->unique();
        $style_info = DB::table("mr_style")
            ->whereIn("stl_id", $order_style)
            ->select("stl_no", "mr_season_se_id", "stl_year")
            ->get();

        $stl_no = implode(",", array_column($style_info->all(), "stl_no"));

        if (sizeof($style_info) > 1) {
            $season_info = [];
            for ($i = 0; $i < sizeof($style_info); $i++) {
                $season_info[] =
                    $getSeason[$style_info[$i]->mr_season_se_id]->se_name .
                    "-" .
                    $style_info[$i]->stl_year;
            }
            $season = array_unique($season_info);
            $season = implode(",", $season);
        } else {
            $season =
                isset($getSeason[$style_info->first()->mr_season_se_id]) ? $getSeason[$style_info->first()->mr_season_se_id]->se_name : '' .
                "-" .
                $style_info->first()->stl_year;
        }

        if ($reportType == "Fabric") {
            $booking_date = date(
                "d-M-y",
                strtotime($bookingMaster->first()->created_at)
            );
            if ($booking_category == "Assort") {
                $greige_date = !empty($bookingMaster->first()->ref_date)
                    ? $bookingMaster->first()->ref_date
                    : "";
            } else {
                $greige_date = $booking_date;
                $assort_date = !empty($bookingMaster->first()->ref_date)
                    ? $bookingMaster->first()->ref_date
                    : "";
            }
        }

        // dd($booking_date,$greige_date);
        // dd($booking_ref);
        // dd($reportType);
        if ($reportType == "Thread") {
            $getDetails = [];
            foreach ($booking_info->toArray() as $key => $single_booking_info) {
                $query = DB::table("mr_booking_details as mbd")
                    ->where("booking_id", $single_booking_info->id)
                    ->select(
                        "mbd.crl_id",
                        "mbd.tape_id",
                        "mbd.size_id",
                        "mbd.size_length",
                        "mbd.shade_id",
                        "mbd.tex_id",
                        "mbd.req_qty",
                        "mbd.qty",
                        "mbd.stock_booking_qty",
                        "mbd.garment_qty",
                        "mbd.unit_consumption",
                        "mbd.price",
                        "mbd.description",
                        "mbd.brand",
                        "mbd.po_id",
                        "mbd.remarks",
                        'mbd.percentage',
                        'mbd.extra_qty',
                        'mbd.value'
                    );
                if ($booking_category == "Assort") {
                    $query
                        ->leftJoin(
                            "mr_purchase_order as mpo",
                            "mbd.po_id",
                            "=",
                            "mpo.po_id"
                        )
                        ->addSelect(
                            "mpo.remarks as pc_nine",
                            "mpo.clr_id as pcnine_color_id",
                            "mpo.po_qty as po_garment_qty"
                        );
                }
                $query = $query->get();
                $getDetails[$single_booking_info->id] = $query
                    ->groupBy("crl_id")
                    ->map(function ($q, $key) {
                        $colorGroup = new stdClass();
                        $colorGroup->colors = collect($q)
                            ->groupBy("shade_id")
                            ->map(function ($i) {
                                $shadeGroup = new stdClass();
                                $shadeGroup->shades = collect($i);
                                $shadeGroup->shadeRowSpan = collect($i)->count();
                                return $shadeGroup;
                            })
                            ->values()
                            ->all();
                        $colorGroup->colorRowSpan = collect($q)->count();
                        return $colorGroup;
                    })
                    ->values();
            }

            // dd($getDetails);
        } elseif ($reportType == "Others" || $reportType == "Fabric") {
            $getDetails = $bookingDetails;
            // dd($getDetails);
        } else {
            if ($reportType == "Zipper" || $reportType == "Hidden Zipper") {
                $getDetails = [];
                foreach ($booking_info->toArray() as $key => $single_booking_info) {
                    $getItems = DB::table("mr_booking_size_details as mbd")
                        ->select("mbd.*", "mpo.remarks as pc_nine","mpo.po_no")
                        ->leftJoin(
                            "mr_purchase_order as mpo",
                            "mbd.po_id",
                            "=",
                            "mpo.po_id"
                        )
                        ->where("mbd.booking_id", $single_booking_info->id)
                        ->orderBy("mbd.id", "asc")
                        ->get();

                    $po_no_list = collect($po_no_list)->merge($getItems->pluck('po_no')->unique())->values()->all();

                    $getDetails[$single_booking_info->id]['items'] = collect($getItems)
                        ->groupBy("clr_id")
                        ->map(function ($q) use ($single_booking_info){
                            $color = (object)[];
                            $color->clr_id = collect($q)->first()->clr_id;
                            $color->pc_nine = collect($q)->first()->pc_nine;
                            $color->description = collect($q)->first()->description;
                            $color->teeth_color = collect($q)->first()->teeth_color;
                            $color_po = json_decode($single_booking_info->po_details,true) ?? [];
                            $po = $color_po[$color->clr_id] ?? [];
                            
                            $color->po_no = count($po) > 0 ? implode(', ',collect($po)->pluck('po_no')->toArray()) : '';
                            $color->puller_color = collect(
                                $q
                            )->first()->puller_color;
                            $color->teeth_color_reference = collect(
                                $q
                            )->first()->teeth_color_reference;
                            $color->puller_color_reference = collect(
                                $q
                            )->first()->puller_color_reference;
                            $color->tape = collect($q)
                                ->groupBy("tape_id")
                                ->map(function ($t) {
                                    $tape = (object)[];
                                    $tape->tape_id = collect($t)->first()->tape_id;
                                    $tape->sizes = collect($t)->map(function ($s) {
                                        $product_size = explode(
                                            ",",
                                            $s->mr_product_size_name
                                        );
                                        $sizes = [];
                                        if (count($product_size) > 0) {
                                            foreach (
                                                $product_size
                                                as $key => $value
                                            ) {
                                                $size_name = preg_split(
                                                    "/(\/| \?|=|X|x|-)/",
                                                    $value
                                                )[0];
                                                $check_size = preg_split(
                                                    "/(\/| \?|=|X|x|-)/",
                                                    $value
                                                );
                                                $check_size_integer = end(
                                                    $check_size
                                                );
                                                $sizes[] = !(int)$check_size_integer
                                                    ? $value
                                                    : $check_size_integer;
                                            }
                                        }

                                        $s->mr_product_size_name =
                                            count($sizes) > 0
                                                ? rtrim(implode(", ", $sizes), ",")
                                                : "";

                                        return $s;
                                    });
                                    $tape->rowSpan = count($t);
                                    return $tape;
                                })
                                ->values();
                            $color->rowSpan = count($q);
                            return $color;
                        })
                        ->values();

                    $getDetails[$single_booking_info->id]['rowSpan'] = collect($getDetails[$single_booking_info->id]['items'])->sum("rowSpan");
                }
                $getDetails = collect($getDetails);
            //    dd($getDetails);
            }
            else {
                $query = DB::table("mr_booking_details as mbd")
                    ->where("mbd.booking_id", $booking_info->id)
                    ->select(
                        "mbd.crl_id",
                        "mbd.tape_id",
                        "mbd.size_id",
                        "mbd.size_length",
                        "mbd.shade_id",
                        "mbd.tex_id",
                        "mbd.qty",
                        "mbd.garment_qty",
                        "mbd.unit_consumption",
                        "mbd.price",
                        "mbd.description",
                        "mbd.brand",
                        "mbd.po_id",
                        "mbd.teeth_color",
                        "mbd.puller_color",
                        "mbd.remarks",
                        'mbd.percentage',
                        'mbd.extra_qty',
                        'mbd.value'
                    );
                if ($booking_category == "Assort") {
                    $query
                        ->leftJoin(
                            "mr_purchase_order as mpo",
                            "mbd.po_id",
                            "=",
                            "mpo.po_id"
                        )
                        ->addSelect(
                            "mpo.remarks as pc_nine",
                            "mpo.clr_id as pcnine_color_id",
                            "mpo.po_qty as po_garment_qty"
                        );
                }
                $getDetails = $query->get();
            }

            // dd($request->export);
            if (
                $request->export != "mesaurementPdf" &&
                $request->export != "mesaurementExcel" &&
                $request->export != "pdf" &&
                $reportType != "Zipper" &&
                $reportType != "Hidden Zipper"
            ) {
                $getDetails = collect($getDetails)->chunk(10);
            }

        }
       
        $po_numbers = count($po_no_list) > 0 ? implode(', ',array_unique($po_no_list)) : null;
        $styleWash = $data["styleWash"];
        $poNo = $data["poNo"];
        $garment_exfactory_date = $data["garment_exfactory_date"];
        $bookingTerms = $data["bookingTerms"];
        $userName = $data["userName"];
        // $totalBooking = $data['totalBooking'];
        // $totalPrice = $data['totalPrice'];
        $uniqueBooking = $data["uniqueBooking"];
        $orderQty = $data["orderQty"];
        $export = $request->export;
        $notify_unit = $bookingMaster[0]->notify_unit_id ? DB::table('hr_unit')->where('hr_unit_id',$bookingMaster[0]->notify_unit_id)->first() : [];
        // dd($notify_unit);
        $bookingMasterInformation = view(
            "merch.order_booking.order_po_booking.get_other_booking_master_information",
            compact(
                "bookingMaster",
                "booking_category",
                "styleWash",
                "userName",
                "item_name",
                "product_no",
                "buyer_id",
                "booking_id",
                "poNo",
                "order_ref_no",
                "garment_exfactory_date",
                "season",
                "stl_no",
                'notify_unit',
                'po_numbers'
            )
        )->render();
        $reportDetailsSupllyer = '';
        // dd($bookingMaster);
        // dd($getDetails);
        // switch ($reportType) {
        //     case 'Fabric':
        //         $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_fabric_booking_master_information", compact('stl_no', 'season', 'order_ref_no', 'po_no', 'garment_exfactory_date', 'bookingMaster', 'booking_category', 'styleWash', 'userName', 'item_name', 'greige_date', 'buyer_id', 'booking_date', 'product_no'))->render();
        //         $reportDetails = view('merch.order_booking.order_po_booking.get_fabric_report', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'size', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'greige_order_qty','mr_booking_garment_qty'))->render();
        //         break;
        //     case 'Zipper':
        //         // if($request->export == 'pdf'){
        //         //     $reportDetails = view('merch.order_booking.order_po_booking.get_zipper_report_details', compact('zipper_uom','bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'size', 'tape_color','booking_category','brandList','getSeason','color','buyer_id','article','export','greige_order_qty'))->render();
        //         // }else{
        //         $reportDetails = view('merch.order_booking.order_po_booking.get_zipper_report', compact('zipper_uom', 'bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'size', 'tape_color', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'export', 'greige_order_qty','mr_booking_garment_qty', 'po_numbers','bookingMaster'))->render();
        //         // }
        //         break;
        //     case 'Thread':
        //         $reportDetails = view('merch.order_booking.order_po_booking.get_thread_report', compact('bookingDetails', 'uniqueBooking', 'supply_send','orderQty', 'getDetails', 'size', 'getTex', 'getShade', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'greige_order_qty', 'total_booking_qty_master', 'thread_brand','mr_booking_garment_qty'))->render();
        //         $reportDetailsSupllyer = view('merch.order_booking.order_po_booking.get_thread_report_for_supllyer', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'size', 'getTex', 'getShade', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'greige_order_qty', 'total_booking_qty_master', 'thread_brand','mr_booking_garment_qty','supply_send'))->render();
        //         break;
        //     default:
        //         //Others
        //         $reportDetails = view('merch.order_booking.order_po_booking.get_others_report', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'size', 'getTex', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'greige_order_qty', 'depends_on', 'carton_type','uom','mr_booking_garment_qty'))->render();
        // }

        // helper (optional)
        function deep_copy($value) {
            return unserialize(serialize($value));
        }

        switch ($reportType) {
            case 'Fabric':
                $reportDetails = view(
                    "merch.order_booking.order_po_booking.get_fabric_booking_master_information",
                    array_merge(
                        compact('stl_no', 'season', 'order_ref_no', 'po_no', 'garment_exfactory_date', 'bookingMaster', 'booking_category', 'styleWash', 'userName', 'item_name', 'greige_date', 'buyer_id', 'booking_date', 'product_no'),
                        ['getDetails' => deep_copy($getDetails)]
                    )
                )->render();

                $reportDetails = view(
                    'merch.order_booking.order_po_booking.get_fabric_report',
                    array_merge(
                        compact('bookingDetails', 'uniqueBooking', 'orderQty', 'size', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'greige_order_qty','mr_booking_garment_qty'),
                        ['getDetails' => deep_copy($getDetails)]
                    )
                )->render();
                break;

            case 'Zipper':
                $reportDetails = view(
                    'merch.order_booking.order_po_booking.get_zipper_report',
                    array_merge(
                        compact('zipper_uom','bookingDetails', 'uniqueBooking', 'orderQty', 'size', 'tape_color','booking_category','brandList','getSeason','color','buyer_id','article','export','greige_order_qty','mr_booking_garment_qty','po_numbers','bookingMaster'),
                        ['getDetails' => deep_copy($getDetails)]
                    )
                )->render();
                break;

            case 'Thread':
                // make *separate* deep copies for each view (each view might mutate)
                $getDetailsCopy1 = deep_copy($getDetails);
                $reportDetails = view(
                    'merch.order_booking.order_po_booking.get_thread_report',
                    array_merge(
                        compact('bookingDetails', 'uniqueBooking', 'supply_send','orderQty', 'size', 'getTex', 'getShade', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'greige_order_qty', 'total_booking_qty_master', 'thread_brand','mr_booking_garment_qty'),
                        ['getDetails' => $getDetailsCopy1]
                    )
                )->render();

                $getDetailsCopy2 = deep_copy($getDetails);
                $reportDetailsSupllyer = view(
                    'merch.order_booking.order_po_booking.get_thread_report_for_supllyer',
                    array_merge(
                        compact('bookingDetails', 'uniqueBooking','orderQty','size','getTex','getShade','booking_category','brandList','getSeason','color','buyer_id','article','greige_order_qty','total_booking_qty_master','thread_brand','mr_booking_garment_qty','supply_send'),
                        ['getDetails' => $getDetailsCopy2]
                    )
                )->render();
                break;

            default:
                $reportDetails = view(
                    'merch.order_booking.order_po_booking.get_others_report',
                    array_merge(
                        compact('bookingDetails','uniqueBooking','orderQty','size','getTex','booking_category','brandList','getSeason','color','buyer_id','article','greige_order_qty','depends_on','carton_type','uom','mr_booking_garment_qty'),
                        ['getDetails' => deep_copy($getDetails)]
                    )
                )->render();
        }


        // dd($getDetails);


        if ($request->export == 'pdf') {
            $pdf = PDF::loadView('merch.order_booking.order_po_booking.order_po_booking_report_pdf', compact('bookingMaster', 'bookingMasterInformation', 'reportDetails', 'bookingTerms', 'styleWash', 'userName', 'export'));
            return $pdf->download('order-po-booking-' . $booking_id . '.pdf');
        }
        if ($request->export == "mesaurementPdf") {
            $pdf = PDF::loadView(
                "merch.order_booking.order_po_booking.order_po_booking_report_pdf",
                compact(
                    "bookingMaster",
                    "bookingMasterInformation",
                    "reportDetails",
                    "reportDetailsSupllyer",
                    "bookingTerms",
                    "styleWash",
                    "userName",
                    "export"
                )
            );
            return $pdf->download("order-po-booking-" . $booking_id . ".pdf");
        }

        if ($request->export == "mesaurementExcel") {
            $itemName = collect($bookingDetails)->pluck('item_name')->unique()->implode(' ')??'';
            $order_ref_no = collect($bookingDetails)->pluck('order_code')->unique()->implode('_')??'';
            $garment_exfactory_date = collect($bookingDetails)->pluck('order_delivery_date')->unique()->implode('_')??'';
            $garmentQty = collect($bookingDetails)->unique('order_code')->pluck('mr_booking_garment_qty')->implode('_')??'';
            // dd($garmentQty, $bookingDetails);
            $excel_data["bookingMaster"] = $bookingMaster;
            $excel_data["booking_category"] = $booking_category;
            $excel_data["styleWash"] = $styleWash;
            $excel_data["userName"] = $userName;
            $excel_data["item_name"] = $item_name;
            $excel_data["product_no"] = $product_no;
            $excel_data["buyer_id"] = $buyer_id;
            $excel_data["booking_id"] = $booking_id;
            $excel_data["zipper_uom"] = $zipper_uom;
            $excel_data["bookingDetails"] = $bookingDetails;
            $excel_data["uniqueBooking"] = $uniqueBooking;
            $excel_data["orderQty"] = $orderQty;
            $excel_data["getDetails"] = $getDetails;
            $excel_data["color"] = $color;
            $excel_data["size"] = $size;
            $excel_data["tape_color"] = $tape_color;
            $excel_data["booking_category"] = $booking_category;
            $excel_data["brandList"] = $brandList;
            $excel_data["getSeason"] = $getSeason;
            $excel_data["article"] = $article;
            $excel_data["reportType"] = $reportType;
            $excel_data["greige_order_qty"] = $greige_order_qty;

            $filename = $itemName." booking_".$garment_exfactory_date.'_' . $order_ref_no . "_" . $garmentQty . ".xlsx";
            // $filename = "order-po-booking-Report.xlsx";
            return Excel::download(
                new OrderPOBookingReportExcel($excel_data),
                $filename
            );
        }

        if ($request->export == "thread") {

            $excel_data["bookingMaster"] = $bookingMaster;
            $excel_data["bookingMasterInformation"] = $bookingMasterInformation;
            $excel_data["styleWash"] = $styleWash;
            $excel_data["userName"] = $userName;
            $excel_data["item_name"] = $item_name;
            $excel_data["product_no"] = $product_no;
            $excel_data["buyer_id"] = $buyer_id;
            $excel_data["booking_id"] = $booking_id;
            $excel_data["zipper_uom"] = $zipper_uom;
            $excel_data["bookingDetails"] = $bookingDetails;
            $excel_data["order_ref_no"] = $order_ref_no;
            $excel_data["reportDetails"] = $reportDetails;
            $excel_data["uniqueBooking"] = $uniqueBooking;
            $excel_data["orderQty"] = $orderQty;
            $excel_data["getDetails"] = $getDetails;
            $excel_data["size"] = $size;
            $excel_data["getTex"] = $getTex;
            $excel_data["getShade"] = $getShade;
            $excel_data["booking_category"] = $booking_category;
            $excel_data["brandList"] = $brandList;
            $excel_data["getSeason"] = $getSeason;
            $excel_data["color"] = $color;
            $excel_data["article"] = $article;
            $excel_data["thread_brand"] = $thread_brand;
            $excel_data["total_booking_qty_master"] = $total_booking_qty_master;
            $excel_data["greige_order_qty"] = $greige_order_qty;
            $excel_data["supply_send"] = $supply_send;

            // dd($excel_data["reportDetails"]);
            $filename =
                $item_name .
                "_" .
                $stl_no .
                "_" .
                $bookingMaster[0]->delivery_date .
                "_" .
                $order_ref_no .
                "_" .
                $greige_order_qty .
                ".xlsx";
            $filename = str_replace("/", "-", $filename);

            return Excel::download(
                new OrderPOBookingReportThreadExcel($excel_data),
                $filename
            );
        }

        if ($request->export == "other") {
            $itemName = collect($bookingDetails)->pluck('item_name')->unique()->implode(' ')??'';
            $excel_data["bookingMaster"] = $bookingMaster;
            $excel_data["bookingMasterInformation"] = $bookingMasterInformation;
            $excel_data["styleWash"] = $styleWash;
            $excel_data["userName"] = $userName;
            $excel_data["item_name"] = $item_name;
            $excel_data["product_no"] = $product_no;
            $excel_data["booking_id"] = $booking_id;
            $excel_data["zipper_uom"] = $zipper_uom;
            $excel_data["uom"] = $uom;
            $excel_data["order_ref_no"] = $order_ref_no;
            $excel_data["uniqueBooking"] = $uniqueBooking;
            $excel_data["reportDetails"] = $reportDetails;
            $excel_data["bookingDetails"] = $bookingDetails;
            $excel_data["orderQty"] = $orderQty;
            $excel_data["getDetails"] = $getDetails;
            $excel_data["size"] = $size;
            $excel_data["getTex"] = $getTex;
            $excel_data["getShade"] = $getShade;
            $excel_data["booking_category"] = $booking_category;
            $excel_data["brandList"] = $brandList;
            $excel_data["getSeason"] = $getSeason;
            $excel_data["color"] = $color;
            $excel_data["country"] = $getCountry;
            $excel_data["carton_type"] = $carton_type;
            $excel_data["buyer_id"] = $buyer_id;
            $excel_data["article"] = $article;
            $excel_data["depends_on"] = $depends_on;
            $excel_data["garment_exfactory_date"] = $garment_exfactory_date;
            $excel_data["total_booking_qty_master"] = $total_booking_qty_master;
            $excel_data["greige_order_qty"] = $greige_order_qty;
            $filename = $itemName." booking_".$garment_exfactory_date.'_' . $order_ref_no . "_" . $greige_order_qty . ".xlsx";

            $filename = str_replace('/', '-', $filename);
            return Excel::download(
                new OrderPOBookingReportOtherExcel($excel_data),
                $filename
            );
        }


        return view(
            "merch.order_booking.order_po_booking.order_po_booking_report",
            compact(
                "bookingMaster",
                "bookingMasterInformation",
                "reportDetails",
                "reportDetailsSupllyer",
                "bookingTerms",
                "styleWash",
                "userName",
                "booking_id",
                "reportType",
                'view_type'
            )
        );
    }

    protected function bookingReportData($booking_id)
    {
        $data = [];
        $bookingMaster = DB::table("mr_booking_masters as a")
            ->select([
                "a.*",'nu.hr_unit_name as notify_unit',
                "b.sup_id",
                "b.sup_name",
                "mscpi.scp_details",
                "c.b_name",
                "d.hr_unit_name",
                "d.hr_unit_address",
                "d.hr_unit_telephone",
                "d.hr_unit_logo",
            ])
            ->leftJoin("mr_supplier as b", "a.booking_supplier_id", "b.sup_id")
            ->leftJoin(
                "mr_sup_contact_person_info as mscpi",
                "b.sup_id",
                "mscpi.sup_id"
            )
            ->leftJoin("mr_buyer as c", "a.mr_buyer_b_id", "c.b_id")
            ->leftJoin("hr_unit as d", "a.unit_id", "d.hr_unit_id")
            ->leftJoin("hr_unit as nu", "a.notify_unit_id", "nu.hr_unit_id")
            ->where("a.mr_booking_id", $booking_id)
            ->get();

        $booking_category = $bookingMaster->first()->category ?? '';
        $booking_info = DB::table("mr_booking as a")
            ->where("a.mr_booking_id", $booking_id)
            ->get();

        $booking_type = $booking_info->first()->booking_type ?? '';
        $booking_cat_id = $booking_info->first()->mr_cat_item_mcat_id ?? '';
        $booking_item_id = $booking_info->first()->mr_cat_item_id ?? '';
        $reportType = "Others";

        switch (true) {
            case $booking_cat_id == 1:
                $reportType = "Fabric";
                break;
            case $booking_cat_id == 2 &&
                ($booking_item_id == 26 || $booking_item_id == 586 || $booking_item_id == 189):
                //zipper
                $reportType = "Zipper";
                break;
            case $booking_cat_id == 2 && ($booking_item_id == 167 || $booking_item_id == 632):
                //Thread
                $reportType = "Thread";
                break;
            default:
                //Others
                $reportType = "Others";
        }

        $query = DB::table("mr_booking as a")
            ->leftJoin("mr_order_entry as b", "a.order_id", "b.order_id")
            ->leftJoin("mr_style as c", "b.mr_style_stl_id", "c.stl_id")
            ->leftJoin("mr_cat_item as f", "a.mr_cat_item_id", "f.id")
            ->where("a.mr_booking_id", $booking_id);

        if ($booking_type == "order_costing") {
            $query
                ->leftJoin(
                    "mr_order_bom_costing_booking as h",
                    "a.mr_order_bom_costing_booking_id",
                    "h.id"
                )
                ->leftJoin("mr_article as i", "h.mr_article_id", "i.id");
        }

        if ($booking_type == "po_costing") {
            $query
                ->leftJoin(
                    "mr_po_bom_costing_booking as h",
                    "a.mr_order_bom_costing_booking_id",
                    "h.id"
                )
                ->leftJoin("mr_article as i", "h.mr_article_id", "i.id");
        }

        $query->select([
            "a.id",
            "a.mr_booking_id",
            "a.booking_qty",
            "a.booking_value",
            "a.size as greige_size",
            "a.booking_unit_price as greige_unit_price",
            "a.created_by",
            "a.mr_material_color_id",
            "a.mr_cat_item_id",
            "a.order_id",
            "a.qty as mr_booking_garment_qty",
            "a.delivery_date",
            "a.description",
            "a.booking_consumption",
            "a.uom as booking_uom",
            "b.order_code",
            "b.order_qty as greige_order_qty",
            "b.mr_season_se_id",
            "b.order_delivery_date",
            "b.product_no",
            "c.stl_id",
            "c.stl_no",
            "c.stl_year",
            "c.mr_brand_br_id",
            "f.item_name",
            "h.consumption as greige_consumption",
            "h.extra_percent",
            "h.uom",
            "h.size as assort_size",
            "h.clr_id as assort_clr_id",
            "h.bom_term",
            "h.depends_on",
            "i.id as art_id",
            "i.construction","a.po_details"
        ]);

        if ($reportType == "Others" || $reportType == "Fabric") {
            $query
                ->leftJoin(
                    "mr_booking_details as mbd",
                    "a.id",
                    "mbd.booking_id"
                )
                ->leftJoin(
                    "mr_purchase_order as mpo",
                    "mbd.po_id",
                    "mpo.po_id"
                )
                ->addSelect(
                    "mbd.crl_id",
                    "mbd.tape_id",
                    "mbd.size_id",
                    "mbd.size_length",
                    "mbd.shade_id",
                    "mbd.tex_id",
                    "mbd.qty",
                    "mbd.garment_qty as details_gmt_qty",
                    "mbd.unit_consumption as details_consumption",
                    "mbd.price",
                    "mbd.description as details_description",
                    "mbd.brand",
                    "mbd.po_id",
                    "mpo.po_no",
                    "mpo.vendor_code",
                    "mpo.po_delivery_country as country_id",
                    "mpo.remarks as pc_nine",
                    "mbd.stock_booking_qty",
                    "mbd.carton_type_id",
                    "mbd.remarks"
                );
        }

        // if ($booking_category == 'Assort') {
        //     $query->leftJoin('mr_booking_details as j', 'a.id', 'j.booking_id')
        //     ->addSelect('j.crl_id','j.size_id','j.size_length','j.shade_id','j.tex_id','j.qty','j.unit_consumption','j.price','j.description','j.brand','j.po_id');
        // }

        $bookingDetails = $query->get();
        // dd($bookingDetails);

        //  $garment_exfactory_date = $bookingDetails->first()->order_delivery_date;

        $garment_exfactory_date = $bookingDetails->first()->order_delivery_date;

        $styleId = $bookingDetails[0]->stl_id;
        $orderId = $bookingDetails[0]->order_id;
        $orderId = collect($bookingDetails)
            ->pluck("order_id")
            ->unique();

        $poNo = DB::table("mr_purchase_order as a")
            ->select(["a.po_no"])
            ->whereIn("a.mr_order_entry_order_id", $orderId)
            ->get()
            ->pluck("po_no")
            ->unique()
            ->toArray();

        $poNo = implode(",", $poNo);
        // dd($orderId,$poNo);
        $styleWash = DB::table("mr_stl_wash_type as a")
            ->select(["b.wash_name"])
            ->leftJoin("mr_wash_type as b", "b.id", "a.mr_wash_type_id")
            ->where("a.mr_style_stl_id", $styleId)
            ->get()
            ->pluck("wash_name")
            ->toArray();
        $styleWash = implode(",", $styleWash);

        $supplier_id = $bookingMaster[0]->booking_supplier_id;
        if (!empty($bookingMaster[0]->booking_supplier_id)) {
            $supplier_id = $bookingMaster[0]->booking_supplier_id;
        } else {
            $supplier_id = $bookingMaster[0]->mr_supplier_sup_id;
        }
        $delivery_date =
            date("d-M-y", strtotime($bookingDetails[0]->delivery_date)) ?? "";

        $supplier_data = Supplier::findOrFail($supplier_id);
        $supplier_bank = DB::table("supplier_bank_accounts as sb")
            ->select(
                "sb.*",
                "b.bank_name",
                "br.branch_name",
                "br.address",
                "br.swift_code"
            )
            ->join("bank as b", "sb.bank_id", "=", "b.id")
            ->join("bank_branch as br", "sb.bank_branch_id", "=", "br.id")
            ->where("sb.mr_supplier_id", $supplier_id)
            ->first();

        $bank_name = $bank_address = $bank_branch = $swift_code = "";
        $bank_name = $supplier_bank ? $supplier_bank->bank_name : "";
        $bank_address = $supplier_bank ? $supplier_bank->address : "";
        $bank_branch = $supplier_bank ? $supplier_bank->branch_name : "";
        $swift_code = $supplier_bank ? $supplier_bank->swift_code : "";
        $booking_date = $bookingMaster[0]->created_at
            ? date("d-M-y", strtotime($bookingMaster[0]->created_at))
            : "";
        $replace_key_value = [
            $booking_date,
            $delivery_date,
            $bank_name,
            $bank_address,
            $bank_branch,
            $swift_code,
        ];

        $bookingTerms = $supplier_data
            ? ($supplier_data->terms_conditions
                ? str_replace(
                    $this->replace_key,
                    $replace_key_value,
                    $supplier_data->terms_conditions
                )
                : "")
            : "";

        $findUser = DB::table("users as a")
            ->select(["a.name"])
            ->where("a.id", $bookingDetails[0]->created_by)
            ->get();
        $userName = isset($findUser[0]) ? $findUser[0]->name : '';

        $uniqueBooking = array_unique(
            collect($bookingDetails)
                ->sortBy("order_code")
                ->pluck("order_code")
                ->toArray()
        );
        $orderQty = collect($bookingDetails)
            ->sortBy("order_code")
            ->pluck("order_qty")
            ->toArray();

        $data["bookingMaster"] = $bookingMaster;
        $data["bookingDetails"] = $bookingDetails;
        $data["booking_category"] = $booking_category;
        $data["reportType"] = $reportType;
        $data["styleWash"] = $styleWash;
        $data["poNo"] = $poNo;
        $data["bookingTerms"] = $bookingTerms;

        $data["userName"] = $userName;
        $data["garment_exfactory_date"] = $garment_exfactory_date;
        // $data['totalBooking'] = $totalBooking;
        // $data['totalPrice'] = $totalPrice;
        $data["booking_info"] = in_array($reportType,[ "Zipper","Hidden Zipper",'Thread','D-CORE']) ? $booking_info : $booking_info->first();

        $data["uniqueBooking"] = $uniqueBooking;
        $data["orderQty"] = $orderQty;

        return $data;
    }

    public function deleteBooking($mr_booking_id)
    {
        $data["status"] = "error";
        DB::beginTransaction();
        try {
            $booking_info = MrBooking::select([
                "id",
                "booking_type",
                "mr_order_bom_costing_booking_id",
            ])
                ->where("mr_booking_id", $mr_booking_id)
                ->get();

            $order_costing_booking_id = collect($booking_info)
                ->where("booking_type", "order_costing")
                ->pluck("mr_order_bom_costing_booking_id")
                ->unique()
                ->values();
            $po_costing_booking_id = collect($booking_info)
                ->where("booking_type", "po_costing")
                ->pluck("mr_order_bom_costing_booking_id")
                ->unique()
                ->values();

            $booking_id = collect($booking_info)
                ->pluck("id")
                ->values();
            if (count($order_costing_booking_id) > 0) {
                for ($i = 0; $i < sizeof($order_costing_booking_id); $i++) {
                    DB::table("mr_order_bom_costing_booking")
                        ->where([
                            "id" => $order_costing_booking_id[$i],
                        ])
                        ->update([
                            "booking_status" => 0,
                        ]);
                }
            }
            if (count($po_costing_booking_id) > 0) {
                for ($i = 0; $i < sizeof($po_costing_booking_id); $i++) {
                    DB::table("mr_po_bom_costing_booking")
                        ->where([
                            "id" => $po_costing_booking_id[$i],
                        ])
                        ->update([
                            "booking_status" => 0,
                        ]);
                }
            }

            $bookingMaster = MrBookingMaster::where("mr_booking_id", $mr_booking_id)->first();
            $bookingMasterId = $bookingMaster->id;


            $threadStockBooking = DB::table('mr_booking_details as bd')
                ->join('mbm_store_inventory.stock_bookings as sb',function($join){
                    $join->on('sb.subject_id','=','bd.id')->where('sb.subject_type',MrBookingDetail::class);
                })
                ->join('mr_booking as mb','bd.booking_id','mb.id')
                ->join('mr_booking_masters as bm','mb.mr_booking_id','bm.mr_booking_id')
                ->where('bm.id', $bookingMasterId)
                ->selectRaw("sb.id,sb.st_stock_id,sb.booking_qty,sb.sinv_id,sb.ref_sinv_id")
                ->get();
           if(!$threadStockBooking->isEmpty()){
                // $stockData =  $threadStockBooking->groupBy('st_stock_id')->map(function($q,$stock_id){
                //     return (Object)[
                //         'stock_id' => $stock_id,
                //         'booking_qty' => $q->sum('booking_qty'),
                //         'inventories' => $q
                //     ];
                // })->values();
                // if(count($stockData) > 0)
                // {
                    foreach ($threadStockBooking as $stData) {
                        // $stockReUpdate = StStocks::where('id', $stData->stock_id)->lockForUpdate()->firstOrFail();
                        // $stockReUpdate->stock = $stockReUpdate->stock+$stData->booking_qty;
                        // $stockReUpdate->booking_qty = $stockReUpdate->booking_qty-$stData->booking_qty;
                        // $stockReUpdate->save();
                        // foreach ($stData->inventories as $inv) {
                            $stInventoryReUpdate = StInventory::where('id', $stData->sinv_id)->lockForUpdate()->first();
                            $stInventoryReUpdate->stock_qty = $stInventoryReUpdate->stock_qty+$stData->booking_qty;
                            // $stInventoryReUpdate->booking_qty = $stInventoryReUpdate->booking_qty-$stData->booking_qty;
                            $stInventoryReUpdate->save();
                            $refStInventoryReUpdate = StInventory::where('id', $stData->ref_sinv_id)->lockForUpdate()->first();
                            // $refStInventoryReUpdate->stock_qty = $refStInventoryReUpdate->stock_qty+$stData->booking_qty;
                            if($refStInventoryReUpdate)
                            {
                                $refStInventoryReUpdate->booking_qty = $refStInventoryReUpdate->booking_qty-$stData->booking_qty;
                                $refStInventoryReUpdate->save();
                            }
                            
                        // }
                    
                    }
                    StockBooking::whereIn('id',collect($threadStockBooking)->pluck('id')->all())->delete();
                // }
            }
            $bookingMaster->delete();
            MrBooking::where("mr_booking_id", $mr_booking_id)->delete();

            if (count($booking_id) > 0) {
                for ($i = 0; $i < sizeof($booking_id); $i++) {
                    $bookingDetails = DB::table("mr_booking_details")
                        ->where([
                            "booking_id" => $booking_id[$i],
                        ])
                        ->get();
                    $removeIds = collect($bookingDetails)->pluck('id')->all();
                    
                    MrBookingDetail::whereIn('id', $removeIds)->delete();
                }

                for ($i = 0; $i < sizeof($booking_id); $i++) {
                    DB::table("mr_booking_size_details")
                        ->where([
                            "booking_id" => $booking_id[$i],
                        ])
                        ->delete();
                }
            }
           
           

            $this->logFileWrite("Merch-> Booking Deleted", $mr_booking_id);
       
            DB::commit();
            $data["status"] = "success";
            $data["message"] = "Successfully delete record";
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function sentToStore(MrBookingMaster $bookingMaster)
    {
        try {
            if ($bookingMaster->sent_status == 1) {
                throw new UserDisplayableException("Booking already sent to store.");
            }

            $bookingMaster->sent_status = 1;
            $bookingMaster->sent_by = auth()->user()->id;
            $bookingMaster->store_sent_at = Carbon::now();
            $bookingMaster->save();

            return response()->json(['message' => 'Booking successfully sent to store!', 'status' => 'success', 'data' => $bookingMaster], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function returnToMerch(MrBookingMaster $bookingMaster)
    {
        try {
            if (!$bookingMaster->sent_status) {
                throw new UserDisplayableException("Booking already in merchendising scope.");
            }

            $bookingMaster->sent_status = FALSE;
            $bookingMaster->store_return_by = auth()->user()->id;
            $bookingMaster->store_return_at = Carbon::now();
            $bookingMaster->save();

            return response()->json(['message' => 'Booking successfully return to merchendising!', 'status' => 'success', 'data' => $bookingMaster], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }
}
