<?php

namespace App\Http\Controllers\Merch;

use DB;
use App\User;
use App\Models\Merch\PoBOM;
use App\Models\Merch\PoFile;
use Illuminate\Http\Request;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\OrderEntry;
use Yajra\DataTables\DataTables;
use App\Models\Merch\ProductSize;
use App\Services\Merch\PoService;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Models\Merch\StyleSizeGroup;
use App\Models\Merch\MrPoOperationNCost;
use App\Models\Merch\MrPoBomOtherCosting;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderBomCostingBooking;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\Bank\SalesContract;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Notifications\Merch\NotifyWithEmail;
use Illuminate\Support\Facades\Config;
use Barryvdh\DomPDF\Facade as PDF;


class POController extends Controller
{
    protected $poService;

    public function __construct(PoService $poService)
    {
        ini_set("zlib.output_compression", 1);
        $this->poService = $poService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $d = $this->poService->poOrcMultiStore();
        // $d = $this->poService->poOrcStoreUpdate(11940);
        // $d = $this->poService->poOrcMultiStoreUpd();
        // return $d;

        // $super_admin = auth()->user()->hasRole("Super Admin");
        // $view_po_action = auth()->user()->can("View Po Action");
        // $order_wise_po_list = auth()->user()->can("Order wise PO List");
        // $edit_po = auth()->user()->can("Edit Po");
        // $view_po = auth()->user()->can("View Po");
        // $po_costing = auth()->user()->can("PO Costing");
        // $po_details_costing = auth()->user()->can("PO Details Costing");
        // $po_syn = auth()->user()->can("PO Data Syn");
        // $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        // $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        // $buyerPermission = auth()->user()->buyer_permissions();
        // $countries = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
        // $colors = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
        // $ports = collect(port_by_id())->pluck('port_name', 'id');
        // // return $ports;
        // return view('merch.po.new-list', compact('ports', 'countries', 'colors', 'super_admin', 'view_po_action', 'order_wise_po_list', 'edit_po', 'view_po', 'po_costing', 'po_details_costing', 'po_syn', 'unitList', 'buyerList', 'buyerPermission'));
        // return view("merch.po.new-list");
        return view("merch.index");
    }

    public function listAttributes()
    {
        $result['type'] = 'error';
        try {
            $data['super_admin'] = auth()->user()->hasRole("Super Admin");
            $data['view_po_action'] = auth()->user()->can("View Po Action");
            $data['order_wise_po_list'] = auth()->user()->can("Order wise PO List");
            $data['edit_po'] = auth()->user()->can("Edit Po");
            $data['view_po'] = auth()->user()->can("View Po");
            $data['po_costing'] = auth()->user()->can("PO Costing");
            $data['po_details_costing'] = auth()->user()->can("PO Details Costing");
            $data['po_syn'] = auth()->user()->can("PO Data Syn");
            $data['unit_list'] = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyer_list'] = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $data['buyer_permission'] = auth()->user()->buyer_permissions();
            $data['countries'] = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
            $data['colors'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $data['ports'] = collect(port_by_id())->pluck('port_name', 'id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function newIndex()
    {
        return view("merch.po.list");
        $orderPoQty = PurchaseOrder::orderWisePoQty();
        $poFiles = DB::table('mr_po_file')
            ->select('po_id', 'file')
            ->latest('po_id')
            ->distinct()
            ->get()
            ->keyBy('po_id');
        $super_admin = auth()->user()->hasRole("Super Admin");
        $view_po_action = auth()->user()->can("View Po Action");
        $order_wise_po_list = auth()->user()->can("Order wise PO List");
        $edit_po = auth()->user()->can("Edit Po");
        $view_po = auth()->user()->can("View Po");
        $po_costing = auth()->user()->can("PO Costing");
        $po_details_costing = auth()->user()->can("PO Details Costing");
        $po_syn = auth()->user()->can("PO Data Syn");
        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $countries = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
        $colors = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
        $ports = collect(port_by_id())->pluck('port_name', 'id');
        return view('merch.po.new-list', compact('orderPoQty', 'poFiles', 'ports', 'countries', 'colors', 'super_admin', 'view_po_action', 'order_wise_po_list', 'edit_po', 'view_po', 'po_costing', 'po_details_costing', 'po_syn', 'unitList', 'buyerList'));
    }

    public function newData(Request $request)
    {
        $query = DB::table("mr_purchase_order as po")
            ->select("po.po_no", 'po.ref_po_no', "po.po_qty", "po.remarks", "po.po_ex_fty", "po.po_delivery_country", "po.priority_flag","po.others", 'po.cutting_status',
            "po.country_fob", "po.clr_id", "po.po_id", "po.sent_commercial", "po.po_status", "po.port_id","po.rfid_requirement",
            "po.selling_fob","o.order_code","o.unit_id","o.prod_unit", "o.mr_buyer_b_id", "o.order_qty", "o.lsa_status", "po.hanger_status", "po.vendor_code","po.ship_priority_flag", 
            DB::raw("CONCAT(s.stl_no,'-', ms.se_name) AS stl_no"), "ms.se_name", "po.mr_order_entry_order_id as order_id")
            ->leftJoin("mr_order_entry as o", "po.mr_order_entry_order_id", "o.order_id")
            ->leftJoin("mr_style as s", "o.mr_style_stl_id", "s.stl_id")
            ->leftJoin("mr_season as ms", "s.mr_season_se_id", "ms.se_id")
            ->whereIn('o.mr_buyer_b_id', auth()->user()->buyer_permissions())
            // For DataTable
            ->when($request->filled('search'), function ($q) use ($request) {
                $value = $request->search;
                $colors = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
                $filteredColors = $colors->filter(function ($clr_name) use ($value) {
                    return stripos($clr_name, $value) !== false;
                })->keys()->toArray();

                $q->where('o.order_code', 'like', "%{$value}%")
                ->orWhere('s.stl_no', 'like', "%{$value}%")
                ->orWhere('po.po_no', 'like', "%{$value}%")
                ->orWhereIn('po.clr_id', $filteredColors);
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                $q->orderByDesc('po_id');
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);

                if ($filter && isset($filter['mr_buyer_b_id'])) {
                    $value = trim($filter['mr_buyer_b_id']);
                    if (!empty($value)) {
                        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                        $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                            return stripos($shortname, $value) !== false;
                        })->keys()->toArray();
                        $q->whereIn('o.mr_buyer_b_id', $filteredBuyerIds);
                    }
                }

                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('o.unit_id', $value);
                                    break;
                                case 'mr_buyer_b_id':
                                    $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                    $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('o.mr_buyer_b_id', $filteredBuyerIds);
                                    break;
                                case 'po_delivery_country':
                                    $countries = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
                                    $filteredCountries = $countries->filter(function ($cnt_name) use ($value) {
                                        return stripos($cnt_name, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('po.po_delivery_country', $filteredCountries);
                                    break;
                                case 'clr_id':
                                    $colors = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
                                    $filteredColors = $colors->filter(function ($clr_name) use ($value) {
                                        return stripos($clr_name, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('po.clr_id', $filteredColors);
                                    break;
                                case 'others':
                                    $ports = collect(port_by_id())->pluck('port_name', 'id');
                                    $filteredPorts = $ports->filter(function ($clr_name) use ($value) {
                                        return stripos($clr_name, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('po.port_id', $filteredPorts)
                                    ->orWhere($name, 'like', "%{$value}%");
                                    break;
                                case 'priority_flag':
                                        $q->where(function ($query) use ($value) {
                                            $strings_to_match = ['D8', 'd', 'D', '8'];
                                            $inv = 0;
                                            foreach ($strings_to_match as $str) {
                                                if (stripos($value, $str) !== false) {
                                                    $inv = 1;
                                                    break;
                                                }
                                            }
                                            $query->where('po.priority_flag', '=', $inv);
                                        });
                                        break;
                                case 'rfid':
                                        $q->where(function ($query) use ($value) {
                                            $strings_to_match = ['Yes', 'YES', 'Y', 'E', 'S', 'Ye', 'YE', 'y', 'e', 's','yes','ye'];
                                            $inv = 0;
                                            foreach ($strings_to_match as $str) {
                                                if (stripos($value, $str) !== false) {
                                                    $inv = 1;
                                                    break;
                                                }
                                            }
                                            $query->where('po.rfid_requirement', '=', $inv);
                                        });
                                        break;
                                case 'hanger_status':
                                        $q->where(function ($query) use ($value) {
                                            $strings_to_match = ['Yes', 'YES', 'Y', 'E', 'S', 'Ye', 'YE', 'y', 'e', 's','yes','ye'];
                                            $inv = 0;
                                            foreach ($strings_to_match as $str) {
                                                if (stripos($value, $str) !== false) {
                                                    $inv = 1;
                                                    break;
                                                }
                                            }
                                            $query->where('po.hanger_status', '=', $inv);
                                        });
                                        break;
                                case 'stl_no':
                                    $q->where(function ($query) use ($value) {
                                        $query->where('s.stl_no', 'like', "%{$value}%")
                                            ->orWhere('ms.se_name', 'like', "%{$value}%")
                                            ->orWhereRaw("CONCAT(s.stl_no, '-', ms.se_name) LIKE ?", ["%{$value}%"]);
                                    });
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->when($request->filled('range'), function ($q) use ($request) {
                $range = json_decode($request->range, true);

                if ($range && isset($range['from']) && isset($range['to']) && !empty($range['from']) && !empty($range['to'])) {
                    $q->whereBetween('po_ex_fty', [$range['from'], $range['to']]);
                }
            });

        $unitList = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $countries = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
        $colors = collect(material_color_by_id())->pluck('clr_name', 'clr_id');

        if($request->export == 'excel'){
            $filename = 'PO-List.xlsx';
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($unitList, $buyerList, $countries, $colors) {
                return [
                    'Order No' => $row->order_code,
                    'Unit' => $unitList[$row->unit_id] ?? "",
                    'Prod Unit' => $unitList[$row->prod_unit] ?? "",
                    'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                    'Style Season' => $row->stl_no,
                    'PO No' => $row->po_no,
                    'Color' => $colors[$row->clr_id] ?? "",
                    'Country' => $countries[$row->po_delivery_country] ?? "",
                    'Qty' => $row->po_qty,
                    'Value' => $row->country_fob,
                    'Price' => $row->selling_fob,
                    'Ex-fty' => $row->po_ex_fty,
                    'PO Status' => $row->po_status == 3?'Cancel':'Active',
                    'Sent Commercial' => ($row->sent_commercial == 1 && $row->po_status == 0)
                                         ? 'PO Sent Commercial'
                                         : (($row->sent_commercial == 2 && $row->po_status == 2)
                                            ? 'Commercial return for Shipment Issue'
                                            : 'PO Not Sent Commercial')
                ];
            });
            // return response()->json(['download' => $filename]);
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').'/'.$fileName]);
        } elseif ($request->export == 'print') {
            $columns = json_decode(request()->get('columns'), true);
            foreach ($columns as $key => $column) {
                if (isset($column['key']) && $column['key'] == 'po_status') {
                    unset($columns[$key]);
                    break;
                }
            }
            $data = $query->get();
            $output = view('common.dataTablePrint', compact('data', 'columns', 'unitList', 'buyerList', 'countries', 'colors'))->render();
            return response()->json(['html' => $output]);
        }

        $perPage = $request->filled('per_page') ? $request->per_page : 20;

        if ($perPage === 'All' && $query->count() > 0) {
            $perPage = $query->count();
        } else if ($perPage === 'All' && $query->count() == 0) {
            $perPage = 1;
        }
        $results = $query->paginate($perPage);
        $poIds = collect($results->items())->pluck('po_id')->toArray();
        $ordIds = collect($results->items())->pluck('order_id')->toArray();
        if(count($poIds) > 0){
            $ordPoQty = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id as order_id', DB::raw('SUM(po_qty) as qty'))
                ->whereIn('mr_order_entry_order_id', $ordIds)
                ->groupBy('mr_order_entry_order_id')
                ->pluck('qty', 'order_id');

            $poFiles = DB::table('mr_po_file')
                ->select('po_id', 'file')
                ->whereIn('po_id', $poIds)
                ->latest('po_id')
                ->distinct()
                ->pluck('file', 'po_id');

            $results->getCollection()->transform(function ($q) use ($poFiles, $ordPoQty) {
                $q->po_file = $poFiles[$q->po_id]??null;
                $q->total_po_qty = $ordPoQty[$q->order_id]??0;
                return $q;
            });
        }
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function list()
    {
        $team = [];
        $getBuyer = buyer_by_id();
        $getUnit = unit_by_id();
        $getSeason = season_by_id();
        $getCountry = country_by_id();
        $getColor = material_color_by_id();
        $buyer_team = login_user_team();

        $view_po_action = auth()->user()->can("View Po Action");
        $order_wise_po_list = auth()->user()->can("Order wise PO List");
        $edit_po = auth()->user()->can("Edit Po");
        $view_po = auth()->user()->can("View Po");
        $po_costing = auth()->user()->can("PO Costing");
        $po_details_costing = auth()->user()->can("PO Details Costing");
        $po_syn = auth()->user()->can("PO Data Syn");
        $queryStyle = DB::table("mr_style")
            ->select('stl_id', 'stl_no', 'mr_season_se_id', 'stl_year');
        // if (
        //     !$buyer_team->isEmpty() &&
        //     !auth()
        //         ->user()
        //         ->hasRole("Super Admin")
        // ) {
        //     $queryStyle->whereIn("mr_team_id", $buyer_team);
        // }
        $getStyle = $queryStyle->get()->keyBy('stl_id');

        $queryOrder = DB::table("mr_order_entry")->select(
            "order_id",
            "mr_style_stl_id",
            "order_code",
            "mr_buyer_b_id",
            "unit_id",
            "created_by",
            "order_qty"
        );
        if (
            !auth()
                ->user()
                ->hasRole("Super Admin")
        ) {
            $queryOrder->whereIn(
                "mr_buyer_b_id",
                auth()
                    ->user()
                    ->buyer_permissions()
            );
        }
        $getOrder = $queryOrder->get()->keyBy("order_id");
        $getPoOtherCosting = DB::table("mr_po_bom_other_costing")->pluck(
            "agent_fob",
            "po_id"
        );

        $purchaseOrder = DB::table("mr_purchase_order")
            ->select( "mr_order_entry_order_id", "po_no", "po_qty", "remarks", "po_ex_fty", "po_delivery_country", "country_fob", "clr_id", "po_id", "sent_commercial", "po_status", "selling_fob")
            ->get();
        $getPurchase = collect($purchaseOrder)
            ->map(function ($q) use ($getOrder, $getStyle, $getPoOtherCosting, $getSeason) {
                $order = $getOrder[$q->mr_order_entry_order_id] ?? "";
                if ($order != "") {
                    $style = $getStyle[$order->mr_style_stl_id]??"";
                    if ($style != "") {
                        $seasonName = $getSeason[$style->mr_season_se_id]->se_name??'';
                        $styleNo = $getStyle[$order->mr_style_stl_id]->stl_no ?? "";
                        $p = (object) [];
                        $p = (object) array_merge((array) $q, (array) $order);
                        $p->stl_no = $styleNo.'-'.$seasonName;
                        $p->agent_fob = $getPoOtherCosting[$q->po_id] ?? 0;
                        $p->order_sl = $p->order_id . $p->po_id;
                        return $p;
                    }
                }
            })
            ->sortByDesc("order_sl");
        $data = array_filter($getPurchase->toArray());
        $poFiles = DB::table('mr_po_file')
            ->select('po_id', 'file')
            ->latest('po_id')
            ->distinct()
            ->get()
            ->keyBy('po_id');

        $orderPoQty = PurchaseOrder::orderWisePoQty();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn("b_name", function ($data) use ($getBuyer) {
                return $getBuyer[$data->mr_buyer_b_id]->b_shortname ?? "";
            })
            ->addColumn("hr_unit_name", function ($data) use ($getUnit) {
                return $getUnit[$data->unit_id]["hr_unit_short_name"] ?? "";
            })
            ->addColumn("po_color", function ($data) use ($getColor) {
                return $getColor[$data->clr_id]->clr_name ?? "";
            })
            ->addColumn("po_country", function ($data) use ($getCountry) {
                $country =
                    $getCountry[$data->po_delivery_country]->cnt_name ?? "";
                $remarks = $data->remarks ? "-" . $data->remarks : "";
                return $country . $remarks;
            })

            ->editColumn("po_ex_fty", function ($data) {
                return custom_date_format($data->po_ex_fty);
            })
            ->editColumn("country_fob", function ($data) {
                return $data->agent_fob ?? 0;
            })
            ->addColumn("po_status", function ($data) use ($orderPoQty) {
                $totalPoQty = $orderPoQty[$data->order_id] ?? 0;
                if ($totalPoQty == 0) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Not Entry"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>';
                } elseif ($totalPoQty != $data->order_qty) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Order & PO Qty Mismatched, PO won\'t be transferred to planning!"><i class="lar la-times-circle text-red f-25"></i></a>';
                } else {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Completed"><i class="las la-check-circle text-green f-25"></i></a>';
                }
            })
            ->addColumn("ship_status", function ($data) {
                if($data->sent_commercial == 1 && $data->po_status == 0) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Sent Commercial"><i class="las la-check-circle text-green f-25"></i></a>';
                } elseif ($data->sent_commercial == 2 && $data->po_status == 2) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Commercial return for Shipment Issue"><i class="lar la-times-circle text-red f-25"></i></a>';
                }else{
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Not Sent to Commercial for shipment"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>';
                }
            })
            ->addColumn("action", function ($data) use ($orderPoQty,$view_po_action,$order_wise_po_list,$edit_po,$view_po,$po_costing,$po_details_costing) {
                $totalPoQty = $orderPoQty[$data->order_id] ?? 0;
                $action_buttons = "";
                if (
                    auth()
                        ->user()
                        ->hasRole("Super Admin") || $view_po_action
                ) {
                    $action_buttons .= "<center><div class=\"btn-group\">

                    <a type=\"button\" class=\" dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" title=\"Action\">
                    <i class=\"las la-cog\"></i>
                    </a>
                    <div class=\"dropdown-menu\">";
                    if ($order_wise_po_list) {
                        $action_buttons .=
                            "<a href='" .
                            url("merch/po-order?order_id=") .
                            $data->order_id .
                            "' class=\" dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"Order wise PO List\">
                    <center>
                    <i class=\" ace-icon fa fa-list bigger-120\"></i>
                    </center>
                    </a>";
                    }
                    if ($data->sent_commercial != 1) {
                        if ($edit_po) {
                            $action_buttons .=
                                "<a href='" .
                                url("merch/po/") .
                                "/" .
                                $data->po_id .
                                "/edit" .
                                "' class=\" dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"Edit PO \">
                            <center>
                            <i class=\" ace-icon fa fa-pencil bigger-120\"></i>
                            </center>
                            </a>";
                        }
                        if ($po_details_costing) {
                            $action_buttons .=
                                "<a href='" .
                                url(
                                    "merch/purchase-order-costing/$data->po_id"
                                ) .
                                "' class=\" dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"PO Details Costing\">
                            <center>
                            <i class=\"las la-dollar-sign icon-action\"></i>
                            </center>
                            </a>";
                        }
                    }
                    if ($view_po) {
                        $action_buttons .=
                            "<a href='" .
                            url("merch/po-profile/$data->po_id") .
                            "' class=\"dropdown-item btn btn-sm text-white \" data-toggle=\"tooltip\" title=\"View PO\">
                        <center>
                        <i class=\"las la-eye icon-action\"></i>
                        </center>
                        </a>";
                    }

                    $action_buttons .= "</div>
                    </div>
                    </center>";
                }

                return $action_buttons;
            })
            ->addColumn("hidden_action", function ($data) use ($orderPoQty,$view_po_action,$order_wise_po_list,$edit_po,$view_po,$po_costing,$po_details_costing, $poFiles, $po_syn) {
                $return = '';
                if ($order_wise_po_list) {
                    $return .=
                        '<a href="' .
                        url("merch/po-order?order_id=$data->order_id") .
                        '" class="add-new dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-list icon-action"></i> Order wise PO List</a>';
                }
                $editClass = "disabled-color";
                $editDisble = "disabled";
                if ($data->sent_commercial != 1) {
                    $editClass = "";
                    $editDisble = "";
                }
                if ($edit_po) {
                    $return .=
                        '<a href="' .
                        url("merch/po/$data->po_id/edit") .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $editClass .
                        '"' .
                        $editDisble .
                        '><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Edit PO </a>';
                }
                $costClass = "disabled-color";
                $costDisble = "disabled";
                if ($data->sent_commercial != 1) {
                    $costClass = "";
                    $costDisble = "";
                }
                if ($po_costing) {
                    $return .=
                        '<a href="' .
                        url("merch/purchase-order-costing/$data->po_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $costClass .
                        '"' .
                        $costDisble .
                        '><i class="las la-dollar-sign icon-action"></i> PO Costing</a>';
                }
                if ($view_po) {
                    $return .=
                        '<a href="' .
                        url("merch/po-profile/$data->po_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> View PO</a>';
                }
                if ($po_syn) {
                    $return .= '<a data-poid="'.$data->po_id.'" data-byrid="'.$data->mr_buyer_b_id.'" class="dropdown-item btn btn-md iq-header popover-text po_syn_data"><i class="las la-sync-alt icon-action"></i> PO Syn</a>';
                }
                $fileClass = "disabled-color";
                $fileDisble = "disabled";
                $file = $poFiles[$data->po_id]??'';
                $filePath = url('merch/po');
                $fileIcon = 'fa-file-pdf-o';
                if ($file != '') {
                    $fileExteEx = explode('.', $file->file);
                    $fileEx = end($fileExteEx);
                    if(in_array($fileEx, ['xlsx', 'xls', 'XLSX', 'XLS'])){
                        $fileIcon = 'fa-file-excel-o';
                    }else{
                        $fileIcon = 'fa-file-pdf-o';
                    }
                    $filePath = url($file->file);
                    $fileClass = "";
                    $fileDisble = "";
                }
                $return .= '<a href="'.$filePath.'" target="_blank" class="dropdown-item btn btn-md popover-text ' .$fileClass .'"' .$fileDisble .'><i class="fa '.$fileIcon.' icon-action"></i> PO File</a>';
                return $return;
            })
            ->rawColumns([
                "order_code",
                "order_ref_no",
                "hr_unit_name",
                "b_name",
                "se_name",
                "stl_no",
                "order_qty",
                "order_delivery_date",
                "action",
                "po_status",
                "ship_status",
                "hidden_action",
            ])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("merch.po.create");
    }

    public function orderWise(Request $request)
    {
        $input = $request->all();

        try {
            $order = OrderEntry::orderInfoWithStyle($input["order_id"]);

            if ($order == null || $order->style == null) {
                toastr()->error("Order Not Found!");
                return back();
            }
            $order['sales_contract_no'] = null;
            if((int)$order['sales_contract_id'] > 0) {
                $order['sales_contract_no'] = DB::table('cm_sales_contract')
                    ->select('lc_contract_no')
                    ->where('id', $order['sales_contract_id'])
                    ->pluck('lc_contract_no')->first()??null;
            }
            
            $sizeGroup = StyleSizeGroup::getSizeGroupIdStyleWise(
                $order->style->stl_id
            );

            $getSizeGroup = [];
            $sizeValue = [];
            if ($sizeGroup != null) {
                $getSizeGroup = ProductSize::getProductSizeGroupIdWiseInfo(
                    $sizeGroup
                );
                $sizeValue = collect($getSizeGroup)->pluck(
                    "value",
                    "mr_product_pallete_name"
                );
            }

            $orderOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($input["order_id"]);

            $polist = PurchaseOrder::getPOListOrderIdWise(
                $input["order_id"],
                [
                    "po_id as id",
                    "po_no",
                    "ref_po_no",
                    "po_qty",
                    "po_ex_fty",
                    "clr_id",
                    "po_delivery_country as country_id",
                    "port_id",
                    "mr_order_entry_order_id as order_id",
                    "country_address",
                    "others",
                    "remarks",
                    "sent_commercial",
                    "lock_status",
                    'selling_fob',
                    'priority_flag',
                    're_cycle_flag',
                    'rfid_requirement',
                    'hanger_status',
                    'ship_priority_flag',
                    'vendor_code',
                    'seller',
                    'cutting_status',
                    'season_code',
                    'ship_mode',
                    'inco_term',
                    'buyer_contract',
                ],
                "desc"
            );

            $polist = collect($polist)->sortBy('po_ex_fty');
            $poIds = collect($polist)->pluck("id");
            $poFile = PoFile::getPoFileByMultiPoId($poIds);
            $checkProdIds = $polist->pluck('id')->unique();
            // dd($polist, $checkProdIds);
            if(count($checkProdIds) > 0){
                /*$poCutting = DB::table('mbm_production.cut_plan_po_size as cpps')
                    ->select('cpps.po_id', 'cpps.cpm_id', 'cpms.st_marker_no')
                    ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'cpps.cpm_id', 'cpms.cpm_id')
                    ->whereIn('cpps.po_id', $checkProdIds)
                    ->get()
                    ->keyBy('po_id');*/
                $poCutting = [];

                // check production
                $poProduction = DB::table('daily_productions')
                    ->whereIn('po_id', $checkProdIds)
                    ->where('prod_qty', '>', 0)
                    ->pluck('po_id', 'po_id')
                    ->unique();
            }else{
                $poCutting = [];
                $poProduction = [];
            }

            $polist = collect($polist)->map(function ($q) use ($poFile, $poCutting, $poProduction) {
                $q->files = $poFile[$q->id] ?? [];
                $q->po_plan = 0;
                if($q->cutting_status != 0){
                    if($q->cutting_status == 2){
                        $q->error_message = 'This PO has already completed cutting';
                        $q->po_plan = 2;
                    }else{
                        $q->error_message = 'This PO is already planning to cut';
                        $q->po_plan = 1;
                    }
                }elseif(isset($poProduction[$q->id])){
                    $q->error_message = 'This PO has already completed cutting';
                    $q->po_plan = 3;
                }
                return $q;
            });
            // dd($polist);
            $totalPoQty = collect($polist)->sum("po_qty") ?? 0;

            $getColor = collect(material_color_by_id())->pluck(
                "clr_name",
                "clr_id"
            );
            $getCountry = collect(country_by_id())->pluck("cnt_name", "cnt_id");
            $getUnit = unit_by_id();
            $getBuyer = buyer_by_id();
            $getPort = port_by_id();
            $getSeason = season_by_id();
        
            $is_sample = $order->order_type == 2;

            return view("merch.po.create", compact("input","order","getSizeGroup","sizeValue","totalPoQty","polist","getColor","getCountry","getBuyer","getPort","getSeason","orderOtherCosting", "getUnit", "is_sample"));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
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
       // dd($request->all());
        $input = $request->all();
        $data["type"] = "error";
        $data["value"] = [];
        // return $input;
        DB::beginTransaction();
        try {
            $getOrd = DB::table('mr_order_entry')
            ->select('order_id', 'mr_buyer_b_id', 'order_qty', 'pcd')
            ->where('order_id', $input['order_id'])
            ->first();
            $poPcdSet = date('Y-m-d', strtotime('+21 days', strtotime($getOrd->pcd)));
            if($input['po_ex_fty'] != null && $poPcdSet > $input['po_ex_fty']){
                $data['message'] = "PO No - ".$input['po_no'].", PO Ex-factory date(".$input['po_ex_fty'].") PCD date (".$getOrd->pcd.") must be at least 21 days(".$poPcdSet.")";
                return $data;
            }

            // PO create
            if(in_array((int)$getOrd->mr_buyer_b_id, [49, 68, 102, 184, 182])){
                $getPo = PurchaseOrder::getPOCheckOrderUniqueWiseExists($input);
            }else{
                $getPo = PurchaseOrder::getPOCheckUniqueWiseExists($input);
            }

            if ($getPo == true) {
                $data["message"] = "PO Already Exists";
                return $data;
            }
            // check order qty < po qty

            $getOrdPo = DB::table('mr_purchase_order')
            ->where('mr_order_entry_order_id', $input['order_id'])
            ->sum('po_qty')??0;
            $poSum = (int)$getOrdPo + (int)$input['po_qty'];

            if((int)$poSum > (int)$getOrd->order_qty){
                $result['message'] = "Total PO Qty Can't be exists Order Qty! Order Qty - $getOrd->order_qty, Total PO Qty - $poSum";
                DB::rollback();
                return $result;
            }
            // Order BOM other costing
            $orderOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting(
                $input["order_id"]
            );
            // dd($request->all());
            // PO create
            $input["country_fob"] = $orderOtherCosting->agent_fob??0;
            $input["selling_fob"] = $input["selling_fob"];
            $input["mr_order_entry_order_id"] = $input["order_id"];
            $input['entry_status'] = 0;
            $input["created_by"] = auth()->user()->id;
            $poId = PurchaseOrder::create($input)->po_id;

            // purchase order file
            if ($request->file("attached_file")) {
                $poName = str_replace('/','', $input['po_no']);
                $fname = $poName . '-size-color-breakdown.' . pathinfo($request->file("attached_file")->getClientOriginalName(), PATHINFO_EXTENSION);
                $filePath = $this->poService->fileSore($request->file("attached_file"), $fname);
                DB::table("mr_po_file")->insert([
                    "po_id" => $poId,
                    "file" => $filePath,
                    "name" => "size color breakdown",
                ]);
            }
            // mr_po_size_qty create & check
            foreach ($input["size_group"] as $key => $value) {
                if ($value != "0" || $value != 0) {
                    DB::table("mr_po_size_qty")->insert([
                        "po_id" => $poId,
                        "mr_product_size_id" => $key,
                        "qty" => $value,
                    ]);
                }
            }
            // Order BOM & Costing info
            $getOrderBOMCosting = OrderBomCostingBooking::getOrderWiseItem(
                $input["order_id"],
                "all"
            )->toArray();

            // PO BOM create
            $poBOMCosting = collect($getOrderBOMCosting)->map(function (
                $q
            ) use ($poId) {
                $data = collect($q)->toArray();
                $data["ord_bom_id"] = $data["id"];
                $data["gmt_qty"] = $data["garments_qty"];
                $data["po_id"] = $poId;
                $data["created_by"] = auth()->user()->id;
                unset($data["id"], $data["stl_bom_id"]);
                return $data;
            });
            PoBOM::insert($poBOMCosting->toArray());

            // Order Special operation
            $getOrderSP = OrderOperationNCost::getOrderIdWiseOperation(
                $input["order_id"],
                2
            )->toArray();
            // PO Special operation create
            $poSP = collect($getOrderSP)->map(function ($q) use (
                $input,
                $poId
            ) {
                $data = collect($q)->toArray();
                $data["po_id"] = $poId;
                $data["clr_id"] = $input["clr_id"];
                $data["created_by"] = auth()->user()->id;
                unset($data["order_op_id"]);
                return $data;
            });
            MrPoOperationNCost::insert($poSP->toArray());

            // PO BOM other costing
            $poOtherCosting = collect($orderOtherCosting)->toArray();
            $poOtherCosting["po_id"] = $poId;
            $poOtherCosting["clr_id"] = $input["clr_id"];
            unset($poOtherCosting["id"]);

            MrPoBomOtherCosting::insert($poOtherCosting);
            // total PO qty
            $data["poqty"] = PurchaseOrder::getPoOrderSumQtyOrderIdWise(
                $input["order_id"]
            );
            // oracle insert
            if(config('app.env') != 'local'){
                $this->poService->poOrcStoreUpdate($poId);
                $this->poService->poOrcStore($input['po_no']);
            }

            $data['type'] = 'success';
            $data['message'] = "PO Successfully Save.";
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            //dd($e);
            $bug = $e->getMessage();
            $data["message"] = $bug;
            return response()->json($data);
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
        try {
            $po = PurchaseOrder::findOrFail($id);
            $getPorts = DB::table("cm_port")
                ->where("cnt_id", $po->po_delivery_country)
                ->pluck("port_name", "id");

            $order = OrderEntry::orderInfoWithStyle(
                $po->mr_order_entry_order_id
            );

            $polist = PurchaseOrder::getPOListOrderIdWise(
                $order->order_id,
                [
                    "po_id as id",
                    "po_no",
                    "ref_po_no",
                    "po_qty",
                    "po_ex_fty",
                    "clr_id",
                    "po_delivery_country as country_id",
                    "port_id",
                    "mr_order_entry_order_id as order_id",
                    "country_address",
                    "others",
                    "remarks",
                    "lock_status",
                    'selling_fob',
                    'priority_flag',
                    're_cycle_flag',
                    'vendor_code'
                ],
                "desc"
            );
            $checkProdIds = $polist->pluck('id')->unique();
            $polist = collect($polist)->whereNotIn("id", [$id]);
            $poIds = collect($polist)->pluck("id");

            $poFile = PoFile::getPoFileByMultiPoId($poIds);

            // dd($polist, $checkProdIds);
            if(count($checkProdIds) > 0){
                $poCutting = DB::table('mbm_production.cut_plan_po_size as cpps')
                    ->select('cpps.po_id', 'cpps.cpm_id', 'cpms.st_marker_no')
                    ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'cpps.cpm_id', 'cpms.cpm_id')
                    ->whereIn('cpps.po_id', $checkProdIds)
                    ->get()
                    ->keyBy('po_id');
                // check production
                $poProduction = DB::table('daily_productions')
                    ->whereIn('po_id', $checkProdIds)
                    ->pluck('po_id', 'po_id')
                    ->unique();
            }else{
                $poCutting = [];
                $poProduction = [];
            }

            $polist = collect($polist)->map(function ($q) use ($poFile, $poCutting, $poProduction) {
                $q->files = $poFile[$q->id] ?? [];
                $q->po_plan = 0;
                if(isset($poProduction[$q->id])){
                    $q->error_message = 'This PO has already completed cutting';
                    $q->po_plan = 3;
                }elseif(isset($poCutting[$q->id])){
                    if(isset($poCutting[$q->id]->st_marker_no) && $poCutting[$q->id]->st_marker_no != null){
                        $q->error_message = 'This PO has already completed cut marker';
                        $q->po_plan = 2;
                    }else{
                        $q->error_message = 'This PO is already planning to cut';
                        $q->po_plan = 1;
                    }
                }
                return $q;
            });
            // dd($polist);
            // $polist = collect($polist)->map(function ($q) use ($poFile) {
            //     $q->files = $poFile[$q->id] ?? [];
            //     return $q;
            // });

            if ($order == null || $order->style == null) {
                toastr()->error("Order Not Found!");
                return back();
            }

            $getSize = size_by_id();
            $poSizeQty = PoSizeQty::getPoSizeQtyPoIdWise($id);

            $poSizeQty = collect($poSizeQty)->map(function ($q) use ($getSize) {
                $q->size_name =
                    $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??
                    "";
                return $q;
            });
            // dd($getSize, $poSizeQty);
            $getSize = collect($getSize)->values();
            $poSizeKey = collect($poSizeQty)->keyBy("mr_product_size_id");

            $totalPoValue = collect($poSizeQty)->sum("qty");

            $sizeValue = collect($poSizeQty)->pluck("qty", "size_name");
            $totalPoQty = PurchaseOrder::getPoOrderSumQtyOrderIdWise(
                $order->order_id
            );
            $totalPoQty = $totalPoQty ?? 0;
            if(isset($poProduction[$id])){
                $po->error_message = 'This PO has already completed cutting';
                $po->po_plan = 3;
            }elseif(isset($poCutting[$id])){
                if(isset($poCutting[$po->id]->st_marker_no) && $poCutting[$po->id]->st_marker_no != null){
                    $po->error_message = 'This PO has already completed cut marker';
                    $po->po_plan = 2;
                }else{
                    $po->error_message = 'This PO is already planning to cut';
                    $po->po_plan = 1;
                }
            }else{
                $po->po_plan = 0;
            }
            $getSeason = season_by_id();
            return view("merch.po.edit", compact("polist","po","order","sizeValue","totalPoQty","totalPoValue","getPorts","getSize","poSizeQty", "getSeason"));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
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

        $data["type"] = "error";
        $data["value"] = [];
        DB::beginTransaction();
        try {
            // PO create
            $checkPo = PurchaseOrder::getPoInfoConditionWise($input);
            if ($checkPo != null) {
                if ($checkPo->po_id != $id) {
                    $data["message"] = "PO Already Exists";
                    return $data;
                }
            }

            // PO create
            $getPo = PurchaseOrder::findOrFail($id);
            $poNo = $getPo->po_no;
            $poExFac = $getPo->po_ex_fty;
            $getPo->update($input);

            $getPoSize = DB::table("mr_po_size_qty")
                ->where("po_id", $id)
                ->pluck("mr_product_size_id", "id")
                ->toArray();

            $sizeGroupKey = array_keys($input["size_group"]);
            $sizeDiff = array_diff($getPoSize, $sizeGroupKey);

            // mr_po_size_qty update, delete & check
            foreach ($input["size_group"] as $key => $value) {
                if ($value != "0" && $value != 0) {
                    PoSizeQty::updateOrCreate(
                        [
                            "po_id" => $id,
                            "mr_product_size_id" => $key,
                        ],
                        [
                            "qty" => $value,
                        ]
                    );
                } else {
                    DB::table("mr_po_size_qty")
                        ->where("po_id", $id)
                        ->where("mr_p\roduct_size_id", $key)
                        ->delete();
                }
            }

            // other size remove
            if (count($sizeDiff) > 0) {
                $getPoSize = DB::table("mr_po_size_qty")
                    ->where("po_id", $id)
                    ->whereIn("mr_product_size_id", $sizeDiff)
                    ->delete();
            }
            if(!isset($input['po_no'])){
                $input['po_no'] = $getPo->po_no;
            }
            if(!isset($input['po_ex_fty'])){
                $input['po_ex_fty'] = $getPo->po_ex_fty;
            }
            if(config('app.env') != 'local'){
                $this->poService->poOrcStoreUpdate($id);
                $this->poService->poOrcStore($input['po_no']);
                if($poNo != $input['po_no'] || $poExFac != $input['po_ex_fty']){
                    $this->poService->poOrcStore($poNo, $getPo->order->order_code);
                }
            }
            $data['type'] = 'success';
            $data['message'] = "PO Successfully Update.";
            $data['url'] = url()->previous();
            DB::commit();
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["message"] = $bug;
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
        DB::beginTransaction();
        try {
            $purchaseOrder = PurchaseOrder::findOrFail($id);
            // check cutting mail
            $this->poDeleteMail($purchaseOrder->po_id, $purchaseOrder->po_no);
            // delete mr_po_size_qty in po_id
            PoSizeQty::deletePoSizeQtyByPoId($purchaseOrder->po_id);
            // delete mr_po_bom_costing_booking in po_id
            PoBOM::deletePoBomCostingBookingByPoId($purchaseOrder->po_id);
            // delete mr_po_operation_n_cost in po_id
            MrPoOperationNCost::deleteRowPOWise($purchaseOrder->po_id);
            // delete mr_po_bom_other_costing in po_id
            MrPoBomOtherCosting::deleteRowPOWise($purchaseOrder->po_id);
            // delete po
            $purchaseOrder->delete();
            // oracle delete
            if(config('app.env') != 'local'){
                $this->poService->poOrcDelete($id);
                $this->poService->poOrcStore($purchaseOrder->po_no, $purchaseOrder->order->order_code);
            }
            DB::commit();

            toastr()->success("Purchase Order  Deleted Successfully!!");
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function allPoDelete(Request $request)
    {
        DB::beginTransaction();
        try {
            $getPurchase = DB::table("mr_purchase_order")
                ->select("po_id")
                ->where("mr_order_entry_order_id", $request->order_id)
                ->where("cutting_status", 0)
                ->where("sent_commercial", "!=", 1)
                ->where("lock_status", "!=", 1)
                ->get();
            $checkProdIds = collect($getPurchase)->pluck('po_id')->unique();

            if(count($checkProdIds) > 0){
                $poCutting = DB::table('mbm_production.cut_plan_po_size as cpps')
                    ->select('cpps.po_id', 'cpps.cpm_id', 'cpms.st_marker_no')
                    ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'cpps.cpm_id', 'cpms.cpm_id')
                    ->whereIn('cpps.po_id', $checkProdIds)
                    ->whereNotNull('cpms.st_marker_no')
                    ->pluck('cpps.po_id')
                    ->unique();
                if(count($poCutting) > 0){
                    $getPurchase = $getPurchase->whereNotIn('po_id', $poCutting);
                }

                // check production
                $poProduction = DB::table('daily_productions')
                    ->whereIn('po_id', $checkProdIds)
                    ->pluck('po_id')
                    ->unique();
                if(count($poProduction) > 0){
                    $getPurchase = $getPurchase->whereNotIn('po_id', $poProduction);
                }
            }

            if (count($getPurchase) > 0) {
                foreach ($getPurchase as $key => $po) {
                    $purchaseOrder = PurchaseOrder::findOrFail($po->po_id);
                    // check cutting mail
                    $this->poDeleteMail($purchaseOrder->po_id, $purchaseOrder->po_no);
                    // delete mr_po_size_qty in po_id
                    PoSizeQty::deletePoSizeQtyByPoId($purchaseOrder->po_id);
                    // delete mr_po_bom_costing_booking in po_id
                    PoBOM::deletePoBomCostingBookingByPoId(
                        $purchaseOrder->po_id
                    );
                    // delete mr_po_operation_n_cost in po_id
                    MrPoOperationNCost::deleteRowPOWise($purchaseOrder->po_id);
                    // delete mr_po_bom_other_costing in po_id
                    MrPoBomOtherCosting::deleteRowPOWise($purchaseOrder->po_id);
                    if(config('app.env') != 'local'){
                        $this->poService->poOrcDelete($purchaseOrder->po_id);
                    }
                    // delete po
                    $purchaseOrder->delete();
                }
                // oracle delete
                if(config('app.env') != 'local'){
                    $order_code = OrderEntry::where('order_id', $request->order_id)->pluck('order_code')->first();
                    $this->poService->poOrcOrdWiseDelete($order_code);
                }
                DB::commit();
                $poIds = implode(
                    ",",
                    array_column($getPurchase->toArray(), "po_id")
                );
                $this->logFileWrite(
                    "Purchase Order Deleted order id - " .
                        $poIds .
                        auth()->user()->id,
                    $request->order_id
                );
                toastr()->success("Purchase Order Deleted Successfully!!");
            } else {
                toastr()->warning("No Purchase Order Found!!");
            }
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function poDeleteMail($poId, $poNo)
    {
        $flag = 0;
        $poCutting = DB::table('mbm_production.cut_plan_po_size')
            ->where('po_id', $poId)
            ->exists();
        if($poCutting){
            $flag = 1;
        }else{
            $poProduction = DB::table('daily_productions')
                ->where('po_id', $poId)
                ->exists();
            if($poProduction){
                $flag = 1;
            }
        }
        if($flag == 1){
            $mail["btn_link"] = url('/');
            $mail["subject"] = "PO(".$poNo.") deleted in ERP";
            $mail['body'] = 'This is to inform you that <b>PO('.$poNo.')</b>, deleted by '.auth()->user()->name.'('.auth()->user()->associate_id.')';
            $users = User::whereIn('email',['ferdows.alam@mbm.group', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'ashiqur.rahman@mbm.group', 'zobayear@mbmdhaka.com', 'mamun.mia@cuttingedgebd.com', 'cutting.section@aql-bd.com', 'samiul.alim@mbmdhaka.com', 'cutting.section@cuttingedgebd.com', 'cutting@mbmdhaka.com'])->get();

            foreach ($users as $user) {
                $user->notify(
                    (new NotifyWithEmail($mail))->delay(
                        now()->addSeconds(2)
                    )
                );
            }
        }
    }

    public function allPoDeleteManual($orderId)
    {

        DB::beginTransaction();
        try {
            $getPurchase = DB::table('mr_purchase_order')
                ->select('po_id')
                ->where('mr_order_entry_order_id', $orderId)
                // ->where('sent_commercial', '!=' , 1)
                // ->where('lock_status', '!=' , 1)
                ->get();
            $order_code = OrderEntry::where('order_id', $orderId)->pluck('order_code')->first();

            if(count($getPurchase) > 0){
                foreach ($getPurchase as $key => $po) {
                    $purchaseOrder = PurchaseOrder::findOrFail($po->po_id);
                    // delete mr_po_size_qty in po_id
                    PoSizeQty::deletePoSizeQtyByPoId($purchaseOrder->po_id);
                    // delete mr_po_bom_costing_booking in po_id
                    PoBOM::deletePoBomCostingBookingByPoId($purchaseOrder->po_id);
                    // delete mr_po_operation_n_cost in po_id
                    MrPoOperationNCost::deleteRowPOWise($purchaseOrder->po_id);
                    // delete mr_po_bom_other_costing in po_id
                    MrPoBomOtherCosting::deleteRowPOWise($purchaseOrder->po_id);
                    if(config('app.env') != 'local'){
                        $this->poService->poOrcDelete($purchaseOrder->po_id);
                    }
                    // delete po
                    $purchaseOrder->delete();

                }
            }
            if(config('app.env') != 'local'){
                $this->poService->poOrcOrdWiseDelete($order_code);
            }
            DB::commit();
            return 'success';
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
            return 'error '.$e->getMessage();
        }
    }

    public function process(Request $request)
    {
        return $this->poService->pdfProcessNUpload($request);
    }

    public function importSampleOrderPoExcel(Request $request)
    {
        return $this->poService->importSampleOrderPoExcel($request);
    }

    public function download_report_pdf(int $id)
    {
        try {
            // PO Information
            $po = PurchaseOrder::where("po_id", $id)->first();
            $country = collect(country_by_id())
                ->where("cnt_id", $po->po_delivery_country)
                ->first();
            $materialColor = collect(material_color_by_id());
            $color = $materialColor->where("clr_id", $po->clr_id)->first();
            $port = DB::table("mr_port")
                ->where("id", $po->port_id)
                ->first();

            $buyer = collect(buyer_by_id())->pluck("b_name", "b_id");
            $unit = collect(unit_by_id())->pluck("hr_unit_name", "hr_unit_id");
            $orderData = DB::table("mr_order_entry as moe")
                    ->join(
                        "mr_style as ms",
                        "moe.mr_style_stl_id",
                        "=",
                        "ms.stl_id"
                    )
                    ->join("hr_unit as hu", "hu.hr_unit_id", "=", "moe.unit_id")
                    ->where("moe.order_id", $po->mr_order_entry_order_id)
                    ->select("moe.*", "ms.stl_no as style_no","hu.hr_unit_name","hu.hr_unit_address")
                    ->first();



            if ($orderData != null) {
                $orderData->unit_name = $unit[$orderData->unit_id] ?? "";
                $orderData->buyer_name =
                    $buyer[$orderData->mr_buyer_b_id] ?? "";
            }

            $style = DB::table("mr_style as ms")
                ->select('ms.prd_type_id','mpt.prd_type_name', 'ms.gender')
                ->leftJoin('mr_product_type as mpt', 'mpt.prd_type_id', '=', 'ms.prd_type_id')
                ->where("ms.stl_id", $orderData->mr_style_stl_id)
                ->first();

            //Size Breakdown
            $poSizeQty = collect(
                DB::table("mr_po_size_qty")
                    ->where("po_id", $id)
                    ->get()
            );
            $product_size_ids = $poSizeQty->pluck("mr_product_size_id");
            $productSize = collect(size_by_id())->whereIn(
                "id",
                $product_size_ids
            );

            $sizeQty = $productSize->map(function ($item) use ($poSizeQty) {
                $q = collect($item)->toArray();
                $q["qty"] =
                    $poSizeQty->where("mr_product_size_id", $item->id)->first()
                        ->qty ?? null;
                return $q;
            });

            //bom information
            // $poBoms = PoBOM::with('category', 'item', 'supplier', 'article', 'materialColor')->where('po_id', $po->po_id)->get();

            // bom and costing information;
            $poBomNCosting = DB::table("mr_po_bom_costing_booking")
                ->where("mr_po_bom_costing_booking.po_id", $id)
                ->get();

            $materialCategory = collect(item_category_by_id());
            $catItem = collect(item_by_id());
            $supplier = collect(supplier_by_id());
            $article = collect(article_by_id());

            if ($poBomNCosting != null) {
                $poBomNCosting = $poBomNCosting->map(function ($item) use (
                    $materialCategory,
                    $catItem,
                    $supplier,
                    $article,
                    $materialColor
                ) {
                    $q = collect($item)->toArray();
                    $q["mcat_id"] =
                        $materialCategory[$q["mr_material_category_mcat_id"]]
                            ->mcat_id ?? "0";
                    $q["mcat_name"] =
                        $materialCategory[$q["mr_material_category_mcat_id"]]
                            ->mcat_name ?? "";

                    $q["item_name"] =
                        $catItem[$q["mr_cat_item_id"]]->item_name ?? "";
                    $q["item_code"] =
                        $catItem[$q["mr_cat_item_id"]]->item_code ?? "";
                    $q["dependent_on"] =
                        $catItem[$q["mr_cat_item_id"]]->dependent_on ?? "";
                    $q["mr_material_sub_cat_id"] =
                        $catItem[$q["mr_cat_item_id"]]
                            ->mr_material_sub_cat_id ?? "";
                    $q["description"] =
                        $catItem[$q["mr_cat_item_id"]]->description ?? "";
                    $q["tab_index"] =
                        $catItem[$q["mr_cat_item_id"]]->tab_index ?? "";

                    $q["sup_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_id ?? "";
                    $q["cnt_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->cnt_id ?? "";
                    $q["sup_name"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_name ?? "";
                    $q["sup_address"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_address ?? "";
                    $q["sup_type"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_type ?? "";
                    $q["status"] =
                        $supplier[$q["mr_supplier_sup_id"]]->status ?? "";
                    $q["unit_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->unit_id ?? "";

                    $q["art_name"] =
                        $article[$q["mr_article_id"]]->art_name ?? "";
                    $q["composition"] =
                        $article[$q["mr_article_id"]]->composition ?? "";
                    $q["construction"] =
                        $article[$q["mr_article_id"]]->construction ?? "";

                    $q["clr_name"] =
                        $materialColor[$q["clr_id"]]->clr_name ?? "";
                    $q["clr_code"] =
                        $materialColor[$q["clr_id"]]->clr_code ?? "";
                    $q["clr_description"] =
                        $materialColor[$q["clr_id"]]->clr_description ?? "";

                    return $q;
                });
            }
            $poBomCost = collect($poBomNCosting)->groupBy("mcat_name", true);
            $poCatMcatFabs = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                1
            );
            $poCatMcatSwings = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                2
            );
            $poCatMcatFinishing = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                3
            );

            $special_operations = DB::table("mr_po_operation_n_cost AS oc")
                ->leftJoin(
                    "mr_operation AS o",
                    "oc.mr_operation_opr_id",
                    "=",
                    "o.opr_id"
                )
                ->where("oc.po_id", $id)
                ->where("oc.opr_type", 2)
                ->get();

            $other_cost = MrPoBomOtherCosting::getOpIdWisePoOtherCosting($id);

            $bom = DB::table('mr_order_bom_costing_booking as mobcb')
                                  ->select(DB::raw('MAX(mobcb.consumption) as max_consumption'), 'mobcb.mr_article_id', 'ma.composition')
                                  ->leftJoin('mr_article as ma', 'ma.id', '=', 'mobcb.mr_article_id')
                                  ->where('mobcb.order_id', $po->mr_order_entry_order_id)
                                  ->first();

            $pdf = PDF::loadView("merch.po.lsa_sheet",compact(
                "po",
                "country",
                "color",
                "orderData",
                "bom",
                "sizeQty",
                "poCatMcatFabs",
                "poCatMcatSwings",
                "poCatMcatFinishing",
                "special_operations",
                "other_cost",
                "style",
                "poBomCost"
            ));

            // return response()->json($bom);
            // return view("merch.po.lsa_sheet",compact(
            //     "po",
            //     "country",
            //     "color",
            //     "orderData",
            //     "bom",
            //     "sizeQty",
            //     "poCatMcatFabs",
            //     "poCatMcatSwings",
            //     "poCatMcatFinishing",
            //     "special_operations",
            //     "other_cost",
            //     "style",
            //     "poBomCost"
            // ));
            return $pdf->stream( "lsa-sheet-" . $id . ".pdf" );
        } catch (\Exception $e) {
            return $e;
            $data["type"] = "error";
            $data["message"] = $e->getMessage();
            return "error";
        }
    }

    public function download_report_pdf1(int $id,Request $request)
    {
        $type = $request['type'];
        $sales = SalesContract::with("mr_buyer","mr_unit","approver", "buyer_contact")
            ->where("id", $id)
            ->first();

        $pdf = PDF::loadView("merch.po.lsa_sheet",compact("sales") );
        return $pdf->stream( "lsa-sheet-" . $id . ".pdf" );
        // return view("merch.po.lsa_sheet");
    }

    public function poSyn(Request $request)
    {
        return $this->poService->poFileReProcess($request);
    }

    public function sizeBreakdown(Request $request)
    {
        $input = $request->all();

        try {
            $getPoList = PurchaseOrder::getPOListOrderIdWise(
                $input["order_id"]
            );
            $order = OrderEntry::orderInfoWithStyle($input["order_id"]);
            $pagesize = "size-breakdown";
            $sizeGroup = StyleSizeGroup::getSizeGroupIdStyleWise(
                $order->style->stl_id
            );
            // $getSizeGroup = [];
            // if($sizeGroup != null){
            //     $getSizeGroup= ProductSize::getProductSizeGroupIdWiseInfo($sizeGroup);
            // }
            // $getSizeGroup = array_chunk($getSizeGroup->toArray(), 5);
            $getPoId = collect($getPoList)->pluck("po_id");
            // PO id wise size qty
            // $getPOSize = DB::table('mr_po_size_qty')
            // ->whereIn('po_id', $getPoId)
            // ->get()
            // ->groupBy('po_id', true)
            // ->map(function($q) {
            //     return collect($q)->pluck('qty','mr_product_size_id');
            // });
            $getPoSizeQty = DB::table("mr_po_size_qty")
                ->whereIn("po_id", $getPoId)
                ->get();
            $getPOSize = collect($getPoSizeQty)
                ->groupBy("po_id", true)
                ->map(function ($q) {
                    return collect($q)->pluck("qty", "mr_product_size_id");
                });
            $uniqueSizeQty = collect($getPoSizeQty)
                ->groupBy("mr_product_size_id", true)
                ->map(function ($q) {
                    return collect($q)->sum("qty");
                });

            // Color wise size qty
            $colorWiseSizeQty = DB::table('mr_purchase_order as o')
            ->select('c.clr_name','o.po_id', 'o.clr_id', 's.qty', 's.mr_product_size_id', 'ps.mr_product_pallete_name as size')
            ->leftJoin('mr_material_color as c','o.clr_id','c.clr_id')
            ->leftJoin('mr_po_size_qty as s','o.po_id','s.po_id')
            ->leftJoin('mr_product_size as ps','s.mr_product_size_id','ps.id')
            ->whereIn('o.po_id', $getPoId)
            ->where('s.qty', '!=', 0)
            ->get()
            ->groupBy('clr_name')->map(function($q){
                return (Object)[
                    'total_po' => collect($q)->pluck('po_id')->unique()->count(),
                    'total_qty' => collect($q)->sum('qty'),
                    'sizes' => collect($q)->groupBy('size')->map(function($s,$size){
                        return (Object)[
                            'size' => $size,
                            'size_qty' => collect($s)->sum('qty')
                        ];
                    })->values(),
                ];
            });
            // dd($colorWiseSizeQty);
            return view(
                "merch.po.order_wise_list",
                compact(
                    "getPoList",
                    "order",
                    "pagesize",
                    "getPOSize",
                    "uniqueSizeQty",
                    "colorWiseSizeQty"
                )
            );
        } catch (\Exception $e) {
            $data["type"] = "error";
            $data["message"] = $e->getMessage();
            return $data;
        }
    }

    public function poSizeQty(Request $request)
    {
        $input = $request->all();
        try {
            $getPoSizeQty = DB::table("mr_po_size_qty")
                ->where("po_id", $input["po_id"])
                ->pluck("qty", "mr_product_size_id");

            // $poQty = array_sum(array_values($getPoSizeQty->toArray()));
            $productSize = size_by_id();
            return view(
                "merch.po.po_size_breakdown",
                compact("getPoSizeQty", "productSize", "input")
            );
        } catch (\Exception $e) {
            $data["type"] = "error";
            $data["message"] = $e->getMessage();
            return $data;
            return "error";
        }
    }

    public function getPoProfile($id)
    {
        try {
            // PO Information
            $po = PurchaseOrder::where("po_id", $id)->first();
            $country = collect(country_by_id())
                ->where("cnt_id", $po->po_delivery_country)
                ->first();
            $materialColor = collect(material_color_by_id());
            $color = $materialColor->where("clr_id", $po->clr_id)->first();
            $port = DB::table("mr_port")
                ->where("id", $po->port_id)
                ->first();

            $buyer = collect(buyer_by_id())->pluck("b_name", "b_id");
            $unit = collect(unit_by_id())->pluck("hr_unit_name", "hr_unit_id");
            $orderData = DB::table("mr_order_entry")
                ->join(
                    "mr_style",
                    "mr_order_entry.mr_style_stl_id",
                    "=",
                    "mr_style.stl_id"
                )
                ->where("mr_order_entry.order_id", $po->mr_order_entry_order_id)
                ->select("mr_order_entry.*", "mr_style.stl_no as style_no")
                ->first();
            if ($orderData != null) {
                $orderData->unit_name = $unit[$orderData->unit_id] ?? "";
                $orderData->buyer_name =
                    $buyer[$orderData->mr_buyer_b_id] ?? "";
            }

            $styleImages = DB::table("mr_style_image")
                ->where("mr_stl_id", $orderData->mr_style_stl_id)
                ->get();

            //Size Breakdown
            $poSizeQty = collect(
                DB::table("mr_po_size_qty")
                    ->where("po_id", $id)
                    ->get()
            );
            $product_size_ids = $poSizeQty->pluck("mr_product_size_id");
            $productSize = collect(size_by_id())->whereIn(
                "id",
                $product_size_ids
            );

            $sizeQty = $productSize->map(function ($item) use ($poSizeQty) {
                $q = collect($item)->toArray();
                $q["qty"] =
                    $poSizeQty->where("mr_product_size_id", $item->id)->first()
                        ->qty ?? null;
                return $q;
            });

            //bom information
            // $poBoms = PoBOM::with('category', 'item', 'supplier', 'article', 'materialColor')->where('po_id', $po->po_id)->get();

            // bom and costing information;
            $poBomNCosting = DB::table("mr_po_bom_costing_booking")
                ->where("mr_po_bom_costing_booking.po_id", $id)
                ->get();

            $materialCategory = collect(item_category_by_id());
            $catItem = collect(item_by_id());
            $supplier = collect(supplier_by_id());
            $article = collect(article_by_id());

            if ($poBomNCosting != null) {
                $poBomNCosting = $poBomNCosting->map(function ($item) use (
                    $materialCategory,
                    $catItem,
                    $supplier,
                    $article,
                    $materialColor
                ) {
                    $q = collect($item)->toArray();
                    $q["mcat_id"] =
                        $materialCategory[$q["mr_material_category_mcat_id"]]
                            ->mcat_id ?? "0";
                    $q["mcat_name"] =
                        $materialCategory[$q["mr_material_category_mcat_id"]]
                            ->mcat_name ?? "";

                    $q["item_name"] =
                        $catItem[$q["mr_cat_item_id"]]->item_name ?? "";
                    $q["item_code"] =
                        $catItem[$q["mr_cat_item_id"]]->item_code ?? "";
                    $q["dependent_on"] =
                        $catItem[$q["mr_cat_item_id"]]->dependent_on ?? "";
                    $q["mr_material_sub_cat_id"] =
                        $catItem[$q["mr_cat_item_id"]]
                            ->mr_material_sub_cat_id ?? "";
                    $q["description"] =
                        $catItem[$q["mr_cat_item_id"]]->description ?? "";
                    $q["tab_index"] =
                        $catItem[$q["mr_cat_item_id"]]->tab_index ?? "";

                    $q["sup_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_id ?? "";
                    $q["cnt_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->cnt_id ?? "";
                    $q["sup_name"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_name ?? "";
                    $q["sup_address"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_address ?? "";
                    $q["sup_type"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_type ?? "";
                    $q["status"] =
                        $supplier[$q["mr_supplier_sup_id"]]->status ?? "";
                    $q["unit_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->unit_id ?? "";

                    $q["art_name"] =
                        $article[$q["mr_article_id"]]->art_name ?? "";
                    $q["composition"] =
                        $article[$q["mr_article_id"]]->composition ?? "";
                    $q["construction"] =
                        $article[$q["mr_article_id"]]->construction ?? "";

                    $q["clr_name"] =
                        $materialColor[$q["clr_id"]]->clr_name ?? "";
                    $q["clr_code"] =
                        $materialColor[$q["clr_id"]]->clr_code ?? "";
                    $q["clr_description"] =
                        $materialColor[$q["clr_id"]]->clr_description ?? "";

                    return $q;
                });
            }
            $poBomCost = collect($poBomNCosting)->groupBy("mcat_name", true);
            $poCatMcatFabs = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                1
            );
            $poCatMcatSwings = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                2
            );
            $poCatMcatFinishing = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                3
            );

            $special_operations = DB::table("mr_po_operation_n_cost AS oc")
                ->leftJoin(
                    "mr_operation AS o",
                    "oc.mr_operation_opr_id",
                    "=",
                    "o.opr_id"
                )
                ->where("oc.po_id", $id)
                ->where("oc.opr_type", 2)
                ->get();

            $other_cost = MrPoBomOtherCosting::getOpIdWisePoOtherCosting($id);

            return view(
                "merch.po.po_profile",
                compact(
                    "po",
                    "country",
                    "color",
                    "orderData",
                    "port",
                    "sizeQty",
                    "poCatMcatFabs",
                    "poCatMcatSwings",
                    "poCatMcatFinishing",
                    "special_operations",
                    "other_cost",
                    "styleImages",
                    "poBomCost"
                )
            );
        } catch (\Exception $e) {
            $data["type"] = "error";
            $data["message"] = $e->getMessage();
            return "error";
        }
    }

    public function manualUpdate(Request $request, $id)
    {
        $input = $request->all();
        $data["type"] = "error";
        $data["value"] = [];
        DB::beginTransaction();
        try {

            // PO create
            $checkPo = PurchaseOrder::getPoInfoConditionWise($input);
            if ($checkPo != null) {
                if ($checkPo->po_id != $id) {
                    $data["message"] = "PO Already Exists";
                    return $data;
                }
            }
            $logActivity = 0;
            // PO create
            $getPo = PurchaseOrder::findOrFail($id);
            if(!isset($input['po_no'])){
                $input['po_no'] = $getPo->po_no;
            }
            if(!isset($input['po_ex_fty'])){
                $input['po_ex_fty'] = $getPo->po_ex_fty;
            }

            if($getPo->po_no != $input['po_no'] || $getPo->po_qty != $input['po_qty'] || $getPo->po_ex_fty != $input['po_ex_fty']){
                $logActivity = 1;
                // check mail eligible or not
                if(isset($input['po_plan']) && $input['po_plan'] != 0){
                    $logActivity = 2;
                    $orderInfo = DB::table('mr_order_entry as o')->select('o.order_code', 'o.mr_buyer_b_id', 'b.b_name', 's.stl_no')->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')->where('order_id', $request->order_id)->first();
                    // $mail["btn_link"] = url('/');
                    // $mail["subject"] = "PO(".$getPo->po_no.") Information update";
                    // $mail['body'] = 'This is to inform you that <b>PO('.$getPo->po_no.')</b>, PO No/PO qty/PO Ex-factory changed by '.auth()->user()->name.'('.auth()->user()->associate_id.')<br></br>PO NO - '.$getPo->po_no.' - '.$input['po_no'].'<br> PO Qty - '.$getPo->po_qty.' - '.$input['po_qty'].'<br> PO Ex-factory - '.$getPo->po_ex_fty.' - '.$input['po_ex_fty'].'<br> Order No - '.$orderInfo->order_code.'<br> Buyer - '.$orderInfo->b_name;


                    if($getPo->po_qty != $input['po_qty']){
                        $mailHead = 'PO Qty';
                    }else if($getPo->po_ex_fty != $input['po_ex_fty']){
                        $mailHead = 'Ex-Factory';
                    }else if($getPo->po_no != $input['po_no']){
                        $mailHead = 'PO No';
                    }else{
                        $mailHead = 'PO Information';
                    }
                    $mailHeadLine = $mailHead.' Changed Of PO-'.$getPo->po_no.', stl no- '.$orderInfo->stl_no;
                    $mail["subject"] = $mailHeadLine;
                    $body = 'This is to inform you that PO No -'.$getPo->po_no.',<br>Order No -'.$orderInfo->order_code.',<br>Style No -'.$orderInfo->stl_no.' information updated by '.auth()->user()->name.'('.auth()->user()->associate_id.'). <br> Here are the details:';
                    $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
                    $body .= '<thead><tr><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Factors</th><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Previous Information</th><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Current/Updated Information</th></tr></thead>';
                    $body .= '<tbody><tr>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">PO No</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$getPo->po_no.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$input['po_no'].'</td>';
                    $body .= '</tr><tr>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Ex-Factory</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$getPo->po_ex_fty.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$input['po_ex_fty'].'</td>';
                    $body .= '</tr><tr>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">PO Qty</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$getPo->po_qty.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$input['po_qty'].'</td>';
                    $body .= '</tr>';
                    $body .= '</tbody></table>';
                    $mail['body'] = $body;
                    $users = User::whereIn('email',['ferdows.alam@mbm.group', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'ashiqur.rahman@mbm.group', 'zobayear@mbmdhaka.com', 'mamun.mia@cuttingedgebd.com', 'cutting.section@aql-bd.com', 'samiul.alim@mbmdhaka.com', 'cutting.section@cuttingedgebd.com', 'cutting@mbmdhaka.com'])->get();
                    // dd($users);
                    foreach ($users as $user) {
                        $user->notify(
                            (new NotifyWithEmail($mail))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }
            }

            $poNo = $getPo->po_no;
            $poExFac = $getPo->po_ex_fty;
            if($logActivity == 2){
                if($getPo->po_no != $input['po_no'] && $getPo->ref_po_no == null){
                    $input['ref_po_no'] = $getPo->ref_po_no != null?$getPo->ref_po_no:$getPo->po_no;
                    $input['ref_po_id'] = $getPo->ref_po_id != null?$getPo->ref_po_id:$getPo->po_id;
                }
                if($getPo->po_qty != $input['po_qty'] && $getPo->ref_po_qty == null){
                    $input['ref_po_qty'] = $getPo->po_qty;
                }
            }
            $getPo->update($input);
            // change file
            if($request->hasFile('attached_file')){
                if ($request->file("attached_file")) {
                    $poName = str_replace('/','', $poNo);
                    $fname = uniqid().'-'.$poName . '-size-color-breakdown.' . pathinfo($request->file("attached_file")->getClientOriginalName(), PATHINFO_EXTENSION);
                    $filePath = $this->poService->fileSore($request->file("attached_file"), $fname);
                    if(DB::table("mr_po_file")->where('po_id', $getPo->po_id)->exists()){
                        DB::table("mr_po_file")->where('po_id', $getPo->po_id)
                        ->update([
                            "file" => $filePath,
                            "updated_by" => auth()->user()->id,
                        ]);
                    }else{
                        DB::table("mr_po_file")
                        ->insert([
                            "po_id" => $getPo->po_id,
                            "file" => $filePath,
                            "created_by" => auth()->user()->id,
                        ]);
                    }
                }
            }
            // mr_po_size_qty update, delete & check
            if (isset($input["size_group"])) {
                foreach ($input["size_group"] as $key => $value) {
                    if ($logActivity == 2 || $value != "" && $value > 0 || $value == '00') {

                        PoSizeQty::updateOrCreate(
                            [
                                "po_id" => $id,
                                "mr_product_size_id" => $key,
                            ],
                            [
                                "qty" => $value,
                            ]
                        );
                    } else {
                        DB::table("mr_po_size_qty")
                            ->where("po_id", $id)
                            ->where("mr_product_size_id", $key)
                            ->delete();
                    }
                }
            }

            // insert new size
            if(isset($input['new_size_group'])){
                for ($i=0; $i < count($input['new_size_group']); $i++) {
                    if((int)$input['new_size_qty'][$i] > 0){
                        DB::table('mr_po_size_qty')
                            ->insert([
                                'po_id' => $id,
                                'mr_product_size_id' => $input['new_size_group'][$i],
                                'qty' => (int)$input['new_size_qty'][$i],
                            ]);
                    }
                }
            }

            if(config('app.env') != 'local'){
                $this->poService->poOrcStoreUpdate($id);
                $this->poService->poOrcStore($input['po_no']);
                if($poNo != $input['po_no'] || $poExFac != $input['po_ex_fty']){
                    $this->poService->poOrcStore($poNo, $getPo->order->order_code);
                }
            }
            $data["type"] = "success";
            $data["message"] = "PO Successfully Update.";
            $data["url"] = url()->previous();
            DB::commit();

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["message"] = $bug;
            return response()->json($data);
        }
    }
    public function activityIndex()
    {
        $unitList = unit_by_id();
        $unitList = collect($unitList)->pluck(
            "hr_unit_short_name",
            "hr_unit_id"
        );
        return view("merch.po.activity-list", compact("unitList"));
    }


    public function activityList(Request $request){
        $unitList = unit_by_id();
        $buyerList = buyer_by_id();
        $styles = style_by_id();
        $countrys = country_by_id();
        $color = material_color_by_id();
        // dd($styles);
        $data = DB::table('activity_log as a')
                ->select(
                    'a.log_name',
                    'a.description as status',
                    'a.subject_id as po_id',
                    'a.causer_id',
                    'a.properties',
                    DB::raw("DATE_FORMAT(a.created_at, '%d %M, %Y %h:%i:%s %p') as created_at")
                )
                // ->where('a.subject_id',2572)
                ->where('a.log_name', 'po')
                ->whereRaw("JSON_LENGTH(a.properties) > 0") // Optimized JSON filtering
                ->orderBy('a.id', 'desc')

                ->when($request->filled('filter'), function ($q) use ($request, $styles) {
                    $filter = json_decode($request->filter, true);
                    if ($filter) {
                        foreach ($filter as $name => $value) {
                            $value = trim($value);
                            if (!empty($value)) {
                                switch ($name) {
                                    case 'order_code':
                                        $orderInfo = DB::table('mr_purchase_order as po')
                                                    ->leftJoin('mr_order_entry as o','o.order_id','po.mr_order_entry_order_id' )
                                                    ->select('o.order_code','o.order_id','po.po_id','po.po_no','o.mr_buyer_b_id', 'o.mr_style_stl_id','o.unit_id')
                                                    ->where('o.order_code', 'like', "%{$value}%")
                                                    ->first();
                                        if(!empty($orderInfo)){
                                            $q->where('a.subject_id', $orderInfo->po_id);
                                        }
                                        break;

                                    case 'style_name':
                                        $sid =  collect($styles)->where('stl_no', 'like', "%{$value}%")->first();
                                        $orderInfo = '';
                                        if(!empty($sid)){
                                            $orderInfo = DB::table('mr_purchase_order as po')
                                            ->leftJoin('mr_order_entry as o','o.order_id','po.mr_order_entry_order_id' )
                                            ->select('o.order_code','o.order_id','po.po_id','po.po_no','o.mr_buyer_b_id', 'o.mr_style_stl_id','o.unit_id')
                                            ->where('o.mr_style_stl_id', $sid->stl_id)
                                            ->first();
                                        }

                                        if(!empty($orderInfo)){
                                            $q->where('a.subject_id', $orderInfo->po_id);
                                        }
                                        break;

                                    case 'po_no':
                                            $orderInfo = DB::table('mr_purchase_order')
                                                        ->where('po_no', 'like', "%{$value}%")
                                                        ->first();
                                            if(!empty($orderInfo)){
                                                $q->where('a.subject_id', $orderInfo->po_id);
                                            }
                                            break;

                                    case 'user_name':
                                        $userInfo = DB::table('users')
                                                    ->where('name', 'like', "%{$value}%")
                                                    ->first();
                                        if(!empty($userInfo)){
                                            $q->where('a.causer_id', $userInfo->id);
                                        }
                                        break;
                                    default:
                                        $q->where($name, 'like', "%{$value}%");
                                        break;
                                }
                            }
                        }
                    }
                });


            if ($request->filled('per_page') && $request->per_page === 'All') {
                $results = $data->get();
            } else {
                $perPage = $request->per_page ?? 20;
                $results = $data->paginate($perPage);
            }

            $poIds = collect($results->items())->pluck('po_id')->filter()->values()->toArray();
            $orderData = DB::table('mr_purchase_order as po')
                        ->leftJoin('mr_order_entry as o','o.order_id','po.mr_order_entry_order_id' )
                        ->whereIn('po.po_id',$poIds)
                        ->select('o.order_code','o.order_id','po.po_id','po.po_no','po.po_qty','o.mr_buyer_b_id', 'o.mr_style_stl_id','o.unit_id')
                        ->get()
                        ->keyBy('po_id');

            $poFiles = DB::table('mr_po_file')
            ->select('po_id', 'file')
            ->whereIn('po_id',$poIds)
            ->distinct()
            ->get()
            ->keyBy('po_id');
            // dd( $results);
            $userIds = collect($results->items())->pluck('causer_id')->filter()->values()->toArray();
            $users = DB::table("users")
                    ->wherein('id',$userIds)
                    ->select("id", "name")
                    ->get()
                    ->keyBy("id");

            $deleteOrderIds = [];
            $results->getCollection()->transform(function ($q) use ($orderData, &$deleteOrderIds, $unitList, $buyerList, $styles, $users, $countrys, $color, $poFiles) {
                $q->order_code = isset($orderData[$q->po_id]) ? $orderData[$q->po_id]->order_code : '';
                $q->order_id = isset($orderData[$q->po_id]) ? $orderData[$q->po_id]->order_id : '';
                $q->po_no = isset($orderData[$q->po_id]) ? $orderData[$q->po_id]->po_no : $q->po_id;
                $q->mr_buyer_b_id = isset($orderData[$q->po_id]) ? $orderData[$q->po_id]->mr_buyer_b_id : 'null';
                $q->buyer = isset($buyerList[$q->mr_buyer_b_id]) ? $buyerList[$q->mr_buyer_b_id]->b_name : 'N/A';
                $q->mr_style_stl_id = isset($orderData[$q->po_id]) ? $orderData[$q->po_id]->mr_style_stl_id : 'null';
                $q->unit_id = isset($orderData[$q->po_id]) ? $orderData[$q->po_id]->unit_id : 'null';
                $q->unit_name = isset($unitList[$q->unit_id]) ? $unitList[$q->unit_id]['hr_unit_short_name'] : 'N/A';
                $q->style_name = isset($styles[$q->mr_style_stl_id]) ? $styles[$q->mr_style_stl_id]['stl_no'] : 'N/A';
                $q->user_name = isset($users[$q->causer_id]) ? $users[$q->causer_id]->name : 'N/A';
                $q->file = isset($poFiles[$q->po_id]) ? $poFiles[$q->po_id]->file: null;
                $q->po_file = 'https://erp.mbm.group'.$q->file;


                $filteredAttributes = [];
                if($q->status === 'created'){
                    $attributes = json_decode($q->properties, true);
                    $filteredAttributes = [array_intersect_key($attributes['attributes'], array_flip(['po_qty', 'po_ex_fty', 'mr_order_entry_order_id','po_no','po_delivery_country','selling_fob','clr_id','po_type']))];
                    // dd($q->properties);
                } else if($q->status === 'deleted'){
                    $attributes = json_decode($q->properties, true);
                    $filteredAttributes = [array_intersect_key($attributes['attributes'], array_flip(['po_qty', 'po_ex_fty', 'mr_order_entry_order_id','po_no','po_delivery_country','selling_fob','clr_id','po_type']))];
                }else{
                    $filteredAttributes = json_decode($q->properties, true);
                }

                $q->properties = collect($filteredAttributes)->map(function($e) use ($unitList, $buyerList, $styles, $users, $countrys, $color, $poFiles) {

                    if(!empty($e['sent_commercial'])){
                        $sent_commercial_name = ($e['sent_commercial'] == 1) ? 'Yes' : (($e['sent_commercial'] == 2) ? 'No': 'Unknown');
                        $e['sent_commercial'] = $sent_commercial_name;
                    }
                    if(!empty($e['export_status'])){
                        $export_status_name = ($e['export_status'] == 1) ? 'Full' : (($e['export_status'] == 2) ? 'Partial': 'Not Yet');
                        $e['export_status'] = $export_status_name;
                    }
                    if(!empty($e['vessel_book'])){
                        $vessel_book_name = ($e['vessel_book'] == 0) ? 'Not Done' : (($e['vessel_book'] == 1) ? 'Ok': 'Unknown');
                        $e['vessel_book'] = $vessel_book_name;
                    }
                    if(!empty($e['packing_status'])){
                        $packing_status_name = ($e['packing_status'] == 0) ? 'Initial' : (($e['packing_status'] == 1) ? 'Done' : (($e['packing_status'] == 2) ? 'Short' : (($e['packing_status'] == 3) ? 'Overed' : 'Unknown')));
                        $e['packing_status'] = $packing_status_name;
                    }

                    if(!empty($e['entry_status'])){
                        $entry_status_name = ($e['entry_status'] == 0) ? 'Manual Entry' : (($e['entry_status'] == 1) ? 'File Upload': 'Unknown');
                        $e['entry_status'] = $entry_status_name;
                    }

                    if(!empty($e['lock_status'])){
                        $lock_status_name = ($e['lock_status'] == 0) ? 'open' : (($e['lock_status'] == 1) ? 'Lock': 'Unknown');
                        $e['lock_status'] = $lock_status_name;
                    }

                    if(!empty($e['request_status'])){
                        $request_status_name = ($e['request_status'] == 0) ? 'Not Request' : (($e['request_status'] == 1) ? 'Request': 'Unknown');
                        $e['request_status'] = $request_status_name;
                    }

                    if(!empty($e['amend_status'])){
                        $amend_status_name = ($e['amend_status'] == 0) ? 'Not Amend' : (($e['amend_status'] == 1) ? 'Amend': 'Unknown');
                        $e['amend_status'] = $amend_status_name;
                    }
                    if(!empty($e['elc_status'])){
                        $elc_status_name = ($e['elc_status'] == 0) ? 'No' : (($e['elc_status'] == 1) ? 'Yes': 'Unknown');
                        $e['elc_status'] = $elc_status_name;
                    }
                    if(!empty($e['hanger_status'])){
                        $hanger_status_name = ($e['hanger_status'] == 0) ? 'No' : (($e['hanger_status'] == 1) ? 'Yes': 'Unknown');
                        $e['hanger_status'] = $hanger_status_name;
                    }
                    if(!empty($e['ss_status'])){
                        $ss_status_name = ($e['ss_status'] == 0) ? 'No' : (($e['ss_status'] == 1) ? 'Yes Sample Shipment Status': 'Unknown');
                        $e['ss_status'] = $ss_status_name;
                    }
                    if(!empty($e['wash_report_status'])){
                        $wash_report_status_name = ($e['wash_report_status'] == 1) ? 'Open' : (($e['wash_report_status'] == 2) ? 'Closed': 'Unknown');
                        $e['wash_report_status'] = $wash_report_status_name;
                    }
                    if(!empty($e['sample_courier_document'])){
                        $sample_courier_document_name = ($e['sample_courier_document'] == 0) ? 'No' : (($e['sample_courier_document'] == 1) ? 'Yes Sample Courier Document': 'Unknown');
                        $e['sample_courier_document'] = $sample_courier_document_name;
                    }
                    if(!empty($e['cutting_close_status'])){
                        $cutting_close_status_name = ($e['cutting_close_status'] == 0) ? 'No' : (($e['cutting_close_status'] == 1) ? 'Yes': 'Unknown');
                        $e['cutting_close_status'] = $cutting_close_status_name;
                    }
                    if(!empty($e['ship_priority_flag'])){
                        $ship_priority_flag_name = ($e['ship_priority_flag'] == 0) ? 'Regular' : (($e['ship_priority_flag'] == 1) ? 'Hot': 'Unknown');
                        $e['ship_priority_flag'] = $ship_priority_flag_name;
                    }
                    if(!empty($e['close_type'])){
                        $close_type_name = ($e['close_type'] == 0) ? 'Production' : (($e['close_type'] == 1) ? 'Direct Closed By Merchandiser': 'Unknown');
                        $e['close_type'] = $close_type_name;
                    }
                    if(!empty($e['po_status'])){
                        $po_status_name = ($e['po_status'] == 0) ? 'PO Sent Commercial' : (($e['po_status'] == 1) ? 'Commercial return for Shipment Issue': 'PO Not Sent to Commercial for shipment');
                        $e['po_status'] = $po_status_name;
                    }

                    if (!empty($e['po_delivery_country'])) {
                        $po_delivery_country = isset($countrys[$e['po_delivery_country']])
                            ? $countrys[$e['po_delivery_country']]->cnt_name
                            : 'N/A';
                        $e['po_delivery_country'] = $po_delivery_country;
                    }

                    if (!empty($e['clr_id'])) {
                        $clr_name = isset($color[$e['clr_id']])
                            ? $color[$e['clr_id']]->clr_name.'[ '. $color[$e['clr_id']]->clr_code. ' ]'
                            : 'N/A';
                        $e['clr_id'] = $clr_name;
                    }




                    // $poFiles





                    return $e;
                });

                $attr = $q->properties;
                $a = "";
                if(isset($attr['old'])){
                    $a .= '<table class="table"><tr><th></th>';

                    foreach ($attr['old'] as $key => $value) {
                        $a .= "<th>" . $key . "</th>";
                    }
                    $a .= "</tr><tr><td>Before</td>";
                    foreach ($attr['old'] as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr><tr><td>After</td>";
                    foreach ($attr['attributes'] as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr></table>";
                }else if($q->status === 'created'){

                    $a .= '<table class="table"><tr><th></th>';

                    $attrs = collect($attr)->first();
                    if($attrs['po_qty'] == 0){
                        $attrs['po_qty'] = isset($orderData[$q->po_id]) ? $orderData[$q->po_id]->po_qty : '0';
                        $q->order_id = $attrs['mr_order_entry_order_id'];
                        $q->po_no = $attrs['po_no'];
                    }

                    foreach ($attrs as $key => $value) {
                        $a .= "<th>" . $key . "</th>";
                    }
                    $a .= "</tr><tr><td>Created</td>";
                    // dd($attr);
                    foreach ($attrs as $key => $value) {

                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr></table>";

                }else if($q->status === 'deleted'){
                    // dd($attr);

                    $a .= '<table class="table"><tr><th></th>';

                    $attrs = collect($attr)->first();
                    $deleteOrderIds [] = $attrs['mr_order_entry_order_id'];
                    $q->order_id = $attrs['mr_order_entry_order_id'];
                    $q->po_no = $attrs['po_no'];
                    foreach ($attrs as $key => $value) {
                        $a .= "<th>" . $key . "</th>";
                    }
                    $a .= "</tr><tr><td>Deleted</td>";
                    // dd($attr);
                    foreach ($attrs as $key => $value) {

                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr></table>";

                }

                $q->properties_tabel = $a;

                return $q;
            });

            if(!empty($deleteOrderIds)){
                $orderDatas = DB::table('mr_order_entry as o')
                ->whereIn('o.order_id',$deleteOrderIds)
                ->select('o.order_code','o.order_id','o.mr_buyer_b_id', 'o.mr_style_stl_id','o.unit_id')
                ->get()
                ->keyBy('order_id');
                // dd($results);

                $results->getCollection()->transform(function ($q) use ($orderDatas, $unitList, $buyerList, $styles, $users,$poFiles) {
                    $q->order_code = isset($orderDatas[$q->order_id]) ? $orderDatas[$q->order_id]->order_code : '';
                    $q->mr_buyer_b_id = isset($orderDatas[$q->order_id]) ? $orderDatas[$q->order_id]->mr_buyer_b_id : 'null';
                    $q->buyer = isset($buyerList[$q->mr_buyer_b_id]) ? $buyerList[$q->mr_buyer_b_id]->b_name : 'N/A';
                    $q->mr_style_stl_id = isset($orderDatas[$q->order_id]) ? $orderDatas[$q->order_id]->mr_style_stl_id : 'null';
                    $q->unit_id = isset($orderDatas[$q->order_id]) ? $orderDatas[$q->order_id]->unit_id : 'null';
                    $q->unit_name = isset($unitList[$q->unit_id]) ? $unitList[$q->unit_id]['hr_unit_short_name'] : 'N/A';
                    $q->style_name = isset($styles[$q->mr_style_stl_id]) ? $styles[$q->mr_style_stl_id]['stl_no'] : 'N/A';
                    $q->user_name = isset($users[$q->causer_id]) ? $users[$q->causer_id]->name : 'N/A';
                    $q->file = isset($poFiles[$q->po_id]) ? $poFiles[$q->po_id]->file: null;
                    $q->po_file = 'https://erp.mbm.group'.$q->file;
                    return $q;
                });
            }
            $searchParams = [];
            // $filter = json_decode($request->filter, true);
            if ($request->has('filter')) {
                $searchParams = !is_array($request->filter) ? json_decode($request->filter) : $request->filter;
            }

            // $search = strtolower($request->search ?? '');

            // $results = collect($results)->filter(function ($item) use ($search) {
            //     return
            //         str_contains(strtolower($item['po_no'] ?? ''), $search) ||
            //         str_contains(strtolower($item['buyer'] ?? ''), $search) ||
            //         str_contains(strtolower($item['style_name'] ?? ''), $search) ||
            //         str_contains(strtolower($item['user_name'] ?? ''), $search) ||
            //         str_contains(strtolower($item['order_code'] ?? ''), $search);
            // })->values();



            // $results = $results->filter(function ($_data) use ($searchParams) {

            //     $po_no = strtolower($_data->po_no ?? '');
            //     $buyer = strtolower($_data->buyer ?? '');
            //     $style_name = strtolower($_data->style_name ?? '');
            //     $user_name = strtolower($_data->user_name ?? '');
            //     $orderCode = strtolower($_data->order_code ?? '');

            //     $searchOrderCode = isset($searchParams->order_code) ? strtolower($searchParams->order_code) : '';
            //     $searchPoNo = isset($searchParams->po_no) ? strtolower($searchParams->po_no) : '';
            //     $searchStyleName = isset($searchParams->style_name) ? strtolower($searchParams->style_name) : '';
            //     $searchUserName = isset($searchParams->user_name) ? strtolower($searchParams->user_name) : '';

            //     return (empty($searchBuyer) || strpos($buyer, $searchBuyer) !== false) &&
            //         (empty($searchPoNo) || strpos($po_no, $searchPoNo) !== false) &&
            //         (empty($searchStyleName) || strpos($style_name, $searchStyleName) !== false) &&
            //         (empty($searchUserName) || strpos($user_name, $searchUserName) !== false) &&
            //         (empty($searchOrderCode) || strpos($orderCode, $searchOrderCode) !== false);
            // });
            // echo"<pre>";
            // print_r($results);
            // exit();



        return new QueryBuilderBaseDataTableCollection($results);

    }

    public function activityListOld()
    {
        $getBuyer = buyer_by_id();

        $data = DB::table('activity_log as a')
            ->select('a.log_name', 'a.description as status', 'a.subject_id as po_id', 'a.causer_id', 'a.properties', 'a.created_at', 'p.mr_order_entry_order_id as order_id', 'p.po_no')
            ->where('a.log_name', 'po')
            ->where('a.description', '!=', 'created')
            ->where('a.properties', '!=', '{"attributes":[],"old":[]}')
            ->leftJoin('mr_purchase_order as p', 'p.po_id', 'a.subject_id')
            ->orderBy('a.id', 'desc')
            ->get();

        $user = DB::table('users')->select('id', 'name')->get()->keyBy('id');
        $getOrder = DB::table('mr_purchase_order')
                ->select('order_id', 'order_code', 'mr_buyer_b_id', 'mr_style_stl_id')
                ->get()
                ->keyBy('order_id');
        $data = collect($data)->map(function($q)use($getOrder){
            if($q->status=='deleted'){
                $attr = json_decode($q->properties);
                $q->order_id = $attr->attributes->mr_order_entry_order_id;
                $q->po_no = $attr->attributes->po_no;
                $q->po_qty = $attr->attributes->po_qty;
            } else {
                $q->po_qty = 0;
            }
            $q->order_code = $getOrder[$q->order_id]->order_code ?? "";
            $q->mr_buyer_b_id = $getOrder[$q->order_id]->mr_buyer_b_id ?? "";
            return $q;
        });
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn("b_name", function ($data) use ($getBuyer) {
                return $getBuyer[$data->mr_buyer_b_id]->b_shortname ?? "";
            })
            ->addColumn("attr", function ($data) {
                $attr = json_decode($data->properties);
                $a = "";
                if (isset($attr->old) && $data->status != "deleted") {
                    $a = '<table class="table"><tr><th></th>';
                    foreach ($attr->old as $key => $value) {
                        $a .= "<th>" . $key . "</th>";
                    }

                    $a .= "</tr><tr><td>Before</td>";
                    foreach ($attr->old as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr><tr><td>After</td>";
                    foreach ($attr->attributes as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }
                    $a .= "</tr></table>";
                } elseif ($data->status == "deleted") {
                    $a = "Deleted PO Qty: " . $data->po_qty;
                }

                return $a;
            })
            ->addColumn("user", function ($data) use ($user) {
                return $user[$data->causer_id]->name ?? "";
            })
            ->addColumn("action_date", function ($data) {
                return date("Y-m-d", strtotime($data->created_at));
            })
            ->rawColumns([
                "order_code",
                "b_name",
                "attr",
                "user",
                "action_date",
            ])
            ->make(true);
    }

    public function synIndex()
    {
        return view("merch.po.syn-list");
    }

    public function synList()
    {
        $team = [];
        $getBuyer = buyer_by_id();
        $getUnit = unit_by_id();
        $getSeason = season_by_id();
        $getCountry = country_by_id();
        $getColor = material_color_by_id();
        $buyer_team = login_user_team();

        $view_po_action = auth()->user()->can("View Po Action");
        $order_wise_po_list = auth()->user()->can("Order wise PO List");
        $edit_po = auth()->user()->can("Edit Po");
        $view_po = auth()->user()->can("View Po");
        $po_costing = auth()->user()->can("PO Costing");
        $po_details_costing = auth()->user()->can("PO Details Costing");
        $po_syn = auth()->user()->can("PO Data Syn");
        $queryStyle = DB::table("mr_style");

        $getStyle = $queryStyle->pluck("stl_no", "stl_id");

        $queryOrder = DB::table("mr_order_entry")->select("order_id","mr_style_stl_id","order_code","mr_buyer_b_id","unit_id","created_by","order_qty")->where('mr_buyer_b_id', 68);
        if (!auth()->user()->hasRole("Super Admin")) {
            $queryOrder->whereIn("mr_buyer_b_id",auth()->user()->buyer_permissions());
        }
        $getOrder = $queryOrder->get()->keyBy("order_id");

        $purchaseOrder = DB::table("mr_purchase_order")
            ->select("mr_order_entry_order_id", "po_no", "po_qty", "remarks", "po_ex_fty", "po_delivery_country", "country_fob", "clr_id", "po_id", "sent_commercial", "po_status", "selling_fob")
            ->where('po_ex_fty', '>', '2023-02-01')
            ->get()
            ->take(100);
        $poFiles = DB::table('mr_po_file')
            ->select('po_id', 'file')
            ->latest('po_id')
            ->distinct()
            ->get()
            ->keyBy('po_id');
        $parser = new \Smalot\PdfParser\Parser();

        $getPurchase = collect($purchaseOrder)
            ->map(function ($q) use ($getOrder, $getStyle, $poFiles, $parser) {
                $order = $getOrder[$q->mr_order_entry_order_id] ?? "";
                if ($order != "") {
                    $styleNo = $getStyle[$order->mr_style_stl_id] ?? "";
                    if ($styleNo != "") {
                        $p = (object) [];
                        $p = (object) array_merge((array) $q, (array) $order);
                        $p->stl_no = $styleNo;
                        $p->agent_fob = $p->selling_fob;
                        $p->order_sl = $p->order_id . $p->po_id;
                        $fileInfo = $poFiles[$p->po_id]??'';
                        if($fileInfo != ''){
                            $filePath = 'https://erp.mbm.group'.$fileInfo->file;
                            $pdf = $parser->parseFile($filePath);
                            $pages = $pdf->getPages();
                            $flag = 0;
                            $p->type = 'regular';
                            foreach ($pages as $key => $page) {
                                if(strpos($page->getText(), 'PPK PO ') !== false){
                                    $p->type = 'ppk';
                                }
                            }
                            $summery = $this->poService->levisSummery($pages);
                            if($summery['type'] == 'success' && $summery['value']['selling_fob'] != $p->selling_fob){
                                $p->selling_fob = $summery['value']['selling_fob'];
                                return $p;
                            }

                        }
                    }
                }
            })
            ->sortByDesc("order_sl");
        $data = array_filter($getPurchase->toArray());
        dd($data);
        $orderPoQty = PurchaseOrder::orderWisePoQty();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn("b_name", function ($data) use ($getBuyer) {
                return $getBuyer[$data->mr_buyer_b_id]->b_shortname ?? "";
            })
            ->addColumn("hr_unit_name", function ($data) use ($getUnit) {
                return $getUnit[$data->unit_id]["hr_unit_short_name"] ?? "";
            })
            ->addColumn("po_color", function ($data) use ($getColor) {
                return $getColor[$data->clr_id]->clr_name ?? "";
            })
            ->addColumn("po_country", function ($data) use ($getCountry) {
                return $getCountry[$data->po_delivery_country]->cnt_name ?? "";
                $remarks = $data->remarks ? "-" . $data->remarks : "";
                return $country . $remarks;
            })

            ->editColumn("po_ex_fty", function ($data) {
                return custom_date_format($data->po_ex_fty);
            })
            ->editColumn("country_fob", function ($data) {
                return $data->agent_fob ?? 0;
            })
            ->addColumn("po_status", function ($data) use ($orderPoQty) {
                $totalPoQty = $orderPoQty[$data->order_id] ?? 0;
                if ($totalPoQty == 0) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Not Entry"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>';
                } elseif ($totalPoQty != $data->order_qty) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Order & PO Qty Mismatched, PO won\'t be transferred to planning!"><i class="lar la-times-circle text-red f-25"></i></a>';
                } else {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Completed"><i class="las la-check-circle text-green f-25"></i></a>';
                }
            })
            ->addColumn("type", function ($data) {
                return 'regular';
            })
            ->addColumn("ship_status", function ($data) {
                if($data->sent_commercial == 1 && $data->po_status == 0) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Sent Commercial"><i class="las la-check-circle text-green f-25"></i></a>';
                } elseif ($data->sent_commercial == 2 && $data->po_status == 2) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Commercial return for Shipment Issue"><i class="lar la-times-circle text-red f-25"></i></a>';
                }else{
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Not Sent to Commercial for shipment"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>';
                }
            })

            ->addColumn("hidden_action", function ($data) use ($orderPoQty,$view_po_action,$order_wise_po_list,$edit_po,$view_po,$po_costing,$po_details_costing, $poFiles, $po_syn) {
                $return = '';
                if ($order_wise_po_list) {
                    $return .=
                        '<a href="' .
                        url("merch/po-order?order_id=$data->order_id") .
                        '" class="add-new dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-list icon-action"></i> Order wise PO List</a>';
                }
                $editClass = "disabled-color";
                $editDisble = "disabled";
                if ($data->sent_commercial != 1) {
                    $editClass = "";
                    $editDisble = "";
                }
                if ($edit_po) {
                    $return .=
                        '<a href="' .
                        url("merch/po/$data->po_id/edit") .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $editClass .
                        '"' .
                        $editDisble .
                        '><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Edit PO </a>';
                }
                $costClass = "disabled-color";
                $costDisble = "disabled";
                if ($data->sent_commercial != 1) {
                    $costClass = "";
                    $costDisble = "";
                }
                if ($po_costing) {
                    $return .=
                        '<a href="' .
                        url("merch/purchase-order-costing/$data->po_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $costClass .
                        '"' .
                        $costDisble .
                        '><i class="las la-dollar-sign icon-action"></i> PO Costing</a>';
                }
                if ($view_po) {
                    $return .=
                        '<a href="' .
                        url("merch/po-profile/$data->po_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> View PO</a>';
                }
                if ($po_syn) {
                    $return .= '<a data-poid="'.$data->po_id.'" data-byrid="'.$data->mr_buyer_b_id.'" class="dropdown-item btn btn-md iq-header popover-text po_syn_data"><i class="las la-sync-alt icon-action"></i> PO Syn</a>';
                }
                $fileClass = "disabled-color";
                $fileDisble = "disabled";
                $file = $poFiles[$data->po_id]??'';
                $filePath = url('merch/po');
                $fileIcon = 'fa-file-pdf-o';
                if ($file != '') {
                    $fileExteEx = explode('.', $file->file);
                    $fileEx = end($fileExteEx);
                    if(in_array($fileEx, ['xlsx', 'xls', 'XLSX', 'XLS'])){
                        $fileIcon = 'fa-file-excel-o';
                    }else{
                        $fileIcon = 'fa-file-pdf-o';
                    }
                    // $filePath = url($file->file);
                    $filePath = 'https://erp.mbm.group/'.$file->file;
                    $fileClass = "";
                    $fileDisble = "";
                }
                $return .= '<a href='.$filePath.' target="_blank" class="dropdown-item btn btn-md popover-text ' .$fileClass .'"' .$fileDisble .'><i class="fa '.$fileIcon.' icon-action"></i> PO File</a>';
                return $return;
            })
            ->rawColumns([
                "order_code",
                "order_ref_no",
                "hr_unit_name",
                "b_name",
                "se_name",
                "stl_no",
                "order_qty",
                "order_delivery_date",
                "type",
                "po_status",
                "ship_status",
                "hidden_action",
            ])
            ->make(true);
    }

    public function delayCodeUpdate(Request $request)
    {
        try {
            if($request->priority_flag == ''){
                toastr()->error('Something Wrong, Please try again!');
                return back();
            }
            $po = PurchaseOrder::findOrFail($request->po_id);
            $po->update(['priority_flag'=>$request->priority_flag]);
            toastr()->success("Successfully update delay code");
            return back();
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function poRfidUpdate(Request $request)
    {
        // return $request->all();
        try {
            if($request->rfid_requirement == ''){
                toastr()->error('Something Wrong, Please try again!');
                return back();
            }
            $po = PurchaseOrder::findOrFail($request->po_id);
            $po->update(['rfid_requirement'=>$request->rfid_requirement]);
            toastr()->success("Successfully update rfid requirement");
            return back();
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function poHangerStatusUpdate(Request $request)
    {
        // return $request->all();
        try {
            if($request->hanger_status == ''){
                toastr()->error('Something Wrong, Please try again!');
                return back();
            }
            $po = PurchaseOrder::findOrFail($request->po_id);
            $po->update(['hanger_status'=>$request->hanger_status]);
            toastr()->success("Successfully update hanger status");
            return back();
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function poQuickUpdate(Request $request)
    {
        // if ($request->file('size_color_file')) {
        //     dd("HI");
        // }
        // dd($request->all());
        try {
            if(isset($request->hanger_status) && $request->hanger_status == ''){
                toastr()->error('Hanger Status can not be empty!');
                return back();
            }
            if(isset($request->priority_flag) && $request->priority_flag == ''){
                toastr()->error('Delay Code can not be empty!');
                return back();
            }
            if(isset($request->rfid_requirement) && $request->rfid_requirement == ''){
                toastr()->error('RFID Status can not be empty!');
                return back();
            }
            if(isset($request->ship_priority_flag) && $request->ship_priority_flag == ''){
                toastr()->error('Shipment Priority Status can not be empty!');
                return back();
            }
            $po = PurchaseOrder::findOrFail($request->po_id);
            if($po->sent_commercial == 1) {
                toastr()->error("This PO already sent to commercial");
                return back();
            }
            $seller = $request->seller??null;
            $po->update(['hanger_status'=>$request->hanger_status, 'priority_flag'=>$request->priority_flag, 'rfid_requirement'=>$request->rfid_requirement, 'ship_priority_flag'=>$request->ship_priority_flag, 'seller'=>$seller, 
                'season_code'=> $request->season_code,
                'ship_mode'=> $request->ship_mode,
                'inco_term'=> $request->inco_term,
                'vendor_code'=> $request->vendor_code,
                'selling_fob'=> $request->selling_fob,
                'buyer_contract'=> $request->buyer_contract,
            ]);
            toastr()->success("Successfully update");
            return back();
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }
}
