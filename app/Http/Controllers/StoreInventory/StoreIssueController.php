<?php

namespace App\Http\Controllers\StoreInventory;

use App\User;
use Validator;
use App\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Services\Common\CommonService;
use App\Services\Finance\FinanceService;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\StoreInventoryIssue;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\StoreInventory\StockBooking;
use App\Models\StoreInventory\StoreInventoryRequisitionDetails;
use App\Packages\QueryExtra\QueryExtra;

class StoreIssueController extends Controller
{
    protected $commService;
    protected $financeService;
    public function __construct(CommonService $commService, FinanceService $financeService)
    {
        $this->commService = $commService;
        $this->financeService = $financeService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function issue()
    {
        return view('store_inventory.issue.list');
    }

    public function issueDisposalList(){
        return view('store_inventory.issue.disposal-list');
    }

    public function issueDisposalListData(){
        $qry = DB::table('mbm_store_inventory.st_disposal as sd')
        ->join('hr_unit as u', 'u.hr_unit_id', 'sd.unit_id')
        ->join('users as us', 'us.id', 'sd.created_by')
        ->whereIn('sd.unit_id', auth()->user()->unit_permissions())
        ->select(
            'us.name as user',
            'u.hr_unit_short_name as unit',
            'sd.*'
        )
        ->get();
        return response()->json($qry);
    }

    public function issueDisposalDetails($id){
        $qry = DB::table('mbm_store_inventory.st_disposal_details as stdd')
        ->leftJoin('mr_cat_item as item', 'item.id', 'stdd.item_id')
        ->leftJoin('mr_order_entry as order', 'order.order_id', 'stdd.order_id')
        ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'order.mr_buyer_b_id')
        ->leftJoin('mr_season as season', 'season.se_id', 'order.mr_season_se_id')
        ->leftJoin('mr_style as style', 'style.stl_id', 'order.mr_style_stl_id')
        ->leftJoin('mr_material_color as color', 'color.clr_id', 'stdd.clr_id')
        ->leftJoin('mr_article as art', 'art.id', 'stdd.art_id')
        ->leftJoin('uom', 'uom.id', 'stdd.uom_id')
        ->where('stdd.disposal_id', $id)
        ->select(
            'stdd.order_qty',
            'stdd.qty',
            'stdd.roll_data',
            'stdd.item_type as type',
            'item.item_name',
            'order.order_code',
            'color.clr_name as color',
            'art.art_name as article',
            'uom.measurement_short_name as uom',
            'season.se_name as season',
            'style.stl_no as style',
            'buyer.b_shortname as buyer',
        )
        ->get();
        if(request()->has('type') && request()->type == 'excel'){
            $info = DB::table('mbm_store_inventory.st_disposal')->where('id', $id)->first();
            $arr = [];
            foreach($qry as $ftc){
                $roll_decode = json_decode($ftc->roll_data);
                $sl = 1;
                foreach($roll_decode as $roll_ftc){
                    $arr[] = [
                        'Sl' => $sl++,
                        'Buyer' => $ftc->buyer,
                        'Style' => $ftc->style,
                        'Season' => $ftc->season,
                        'Order Code' => $ftc->order_code,
                        'Item Name' => $ftc->item_name,
                        'Type' => $ftc->type == 1 ? 'Fabric' : 'Accessories' ,
                        'Color' => $ftc->color,
                        'Article' => $ftc->article,
                        'Order Qty' => $ftc->order_qty,
                        'Qty' => $ftc->qty,
                        'UoM' => $ftc->uom,
                        'Roll No' => $roll_ftc->roll,
                        'Roll Qty' => $roll_ftc->qty
                    ];
                }
            }

            return (new FastExcel(collect($arr)))->download('issue-disposal-roll-history-'.$info->code.'.xlsx');
        }

        return response()->json($qry);
    }

    public function dataTable(Request $request)
    {
        $colors = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
        $query = DB::table('mbm_store_inventory.st_issue as i')
            ->leftJoin('mbm_store_inventory.st_requisition as r','i.requisition_id', 'r.id')
            ->leftJoin('mbm_store_inventory.st_issue_details as sid', 'i.id', 'sid.issue_id')
            ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
            ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
            ->leftJoin('mr_buyer as b', 'r.buyer_id','b.b_id')
            ->leftJoin('users as u', 'r.approve_by','u.id')
            ->leftJoin('mr_material_category as mat','r.item_type','mat.mcat_id')
            ->leftJoin('mr_material_color as c', 'sid.clr_id', 'c.clr_id')
            ->leftJoin('mr_cat_item as mci', 'sid.item_id', 'mci.id')
            ->select('r.requisition_no', 'r.requisition_type', 'r.requisition_date', 'i.issue_qty','mat.mcat_name as item_category','u.name as approval_name','i.issue_no',
            'b.b_shortname as buyer_name', 'sid.clr_id', 'mci.item_name','i.issue_date','s.stl_no', 'o.order_code',
            'i.id as i_id', DB::raw('GROUP_CONCAT(DISTINCT c.clr_name ORDER BY c.clr_name ASC) as color_names'),
            DB::raw('GROUP_CONCAT(DISTINCT c.clr_addt_name ORDER BY c.clr_addt_name ASC) as clr_addt_name'),
            DB::raw("(SELECT as_name FROM hr_as_basic_info WHERE hr_as_basic_info.as_id = i.employee_id) as issued_to"),
            DB::raw("(SELECT name FROM users WHERE users.id = i.created_by) as issued_by"),
            'i.os_order_no','i.os_style_no'
            )
            ->whereIn('r.unit_id', auth()->user()->unit_permissions())
            ->when($request->filled('issue_no'), function ($q) use ($request) {
                $q->where('i.issue_no', 'LIKE',"%".$request->issue_no."%");
            })
            ->when($request->filled('po_no'), function ($q) use ($request) {
                $q->where('i.po_no', 'LIKE',"%".$request->po_no."%");
            })
            ->when($request->filled('item_category'), function ($q) use ($request) {
                $q->where('mat.mcat_name', 'LIKE',"%".$request->item_category."%");
            })
            ->when($request->filled('stl_no'), function ($q) use ($request) {
                $q->where('s.stl_no', 'LIKE',"%".$request->stl_no."%")->orWhere('i.os_style_no', 'LIKE',"%".$request->stl_no."%");
            })
            ->when($request->filled('order_code'), function ($q) use ($request) {
                $q->where('o.order_code', 'LIKE',"%".$request->order_code."%")->orWhere('i.os_order_no', 'LIKE',"%".$request->order_code."%");
            })
            ->when($request->filled('buyer_name'), function ($q) use ($request) {
                $q->where('b.b_shortname','LIKE',"%".$request->buyer_name."%");
            })
            ->when($request->filled('requisition_date'), function ($q) use ($request) {
                $q->where('r.requisition_date', $request->requisition_date);
            })
            ->when($request->filled('issue_date'), function ($q) use ($request) {
                $q->where('i.issue_date', $request->issue_date);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('i.issue_no', 'like', "%{$request->search}%")
                ->orWhere('i.issue_date', 'like', "%{$request->search}%")
                ->orWhere('o.order_code', 'like', "%{$request->search}%")
                ->orWhere('r.po_no', 'like', "%{$request->search}%")
                ->orWhere('s.stl_no', 'like', "%{$request->search}%")
                ->orWhere('b.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('u.name', 'like', "%{$request->search}%")
                ->orWhere('mat.mcat_name', 'like', "%{$request->search}%")
                ->orWhere('r.requisition_date', 'like', "%{$request->search}%");
            });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('i.id');
            })
            ->when($request->filled('range'), function ($q) use ($request) {
                $range = json_decode($request->range, true);
                if ($range && isset($range['from']) && isset($range['to']) && !empty($range['from']) && !empty($range['to'])) {
                    $q->whereBetween('r.requisition_date', [$range['from'], $range['to']])
                      ->orWhereBetween('i.issue_date', [$range['from'], $range['to']]);
                }
            })
            ->groupBy('i.id')
            ->when($request->filled('filter'), function ($q) use ($request, $colors) {
                $filter = json_decode($request->filter, true);
                $getUser = DB::table('users')->pluck('name', 'id');
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'requisition_no':
                                    $q->where('r.requisition_no', $value);
                                    break;
                                case 'issue_qty':
                                    $q->where('i.issue_qty', $value);
                                    break;
                                case 'approval_name':
                                    $filteredBuyerIds = $getUser->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('r.approve_by', $filteredBuyerIds);
                                        break;
                                case 'color_names':
                                    $filteredColors = $colors->filter(function ($clr_name) use ($value) {
                                        return stripos($clr_name, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('sid.clr_id', $filteredColors);
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });
        // dd($query->get());
        // dd($query->get()[0]);

        // Fetch additional data
        $buyer = buyer_by_id();
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');

        if($request->export == 'excel'){
            $filename = 'Issue-list.xlsx';
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($buyer, $itemCat, $user) {
                return [
                    'Issue No' => $row->issue_no,
                    'Requisition No' => $row->requisition_no,
                    'Style' => $row->stl_no,
                    'Color' => $row->color_names . (strlen($row->clr_addt_name) > 0 ? ' (' . $row->clr_addt_name . ')' : ''),
                    'Order' => $row->order_code,
                    'Buyer' => $row->buyer_name,
                    'Requisition Date' => $row->requisition_date,
                    'Issue Date' => $row->issue_date,
                    'Issue Qty' => $row->issue_qty,
                    'Approve By' => $row->approval_name,
                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').'/'.$fileName]);
        }

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function dataTable_old(Request $request)
    {

        // $itemCat = item_category_by_id();

        $query = DB::table('mbm_store_inventory.st_issue as i')
                    ->leftJoin('mbm_store_inventory.st_requisition as r','i.requisition_id', 'r.id')
                    ->leftJoin('mbm_store_inventory.st_issue_details as sid', 'i.id', 'sid.issue_id')
                    ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
                    ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
                    ->leftJoin('mr_buyer as b', 'r.buyer_id','b.b_id')
                    ->leftJoin('users as u', 'r.approve_by','u.id')
                    ->leftJoin('mr_material_category as mat','r.item_type','mat.mcat_id')
                    ->leftJoin('mr_material_color as c', 'sid.clr_id', 'c.clr_id')
                    ->select('r.*','mat.mcat_name as item_category','u.name as approval_name','i.issue_no','b.b_shortname as buyer_name','i.issue_date','s.stl_no', 'o.order_code','i.id as i_id', DB::raw('GROUP_CONCAT(DISTINCT c.clr_name ORDER BY c.clr_name ASC) as color_names'))
                    ->when($request->filled('issue_no'), function ($q) use ($request) {
                        $q->where('i.issue_no', $request->issue_no);
                    })
                    ->when($request->filled('po_no'), function ($q) use ($request) {
                        $q->where('i.po_no', $request->po_no);
                    })
                    ->when($request->filled('item_category'), function ($q) use ($request) {
                        $q->where('mat.mcat_name', $request->item_category);
                    })
                    ->when($request->filled('stl_no'), function ($q) use ($request) {
                        $q->where('s.stl_no', $request->stl_no);
                    })
                    ->when($request->filled('order_code'), function ($q) use ($request) {
                        $q->where('o.order_code', $request->order_code);
                    })
                    ->when($request->filled('buyer_name'), function ($q) use ($request) {
                        $q->where('b.b_shortname', $request->buyer_name);
                    })
                    ->when($request->filled('requisition_date'), function ($q) use ($request) {
                        $q->where('r.requisition_date', $request->requisition_date);
                    })
                    ->when($request->filled('issue_date'), function ($q) use ($request) {
                        $q->where('i.issue_date', $request->issue_date);
                    })
                    ->when($request->filled('search'), function ($q) use ($request) {
                    $q->where(function ($o) use ($request) {
                        $o->where('i.issue_no', 'like', "%{$request->search}%")
                        ->orWhere('i.issue_date', 'like', "%{$request->search}%")
                        ->orWhere('o.order_code', 'like', "%{$request->search}%")
                        ->orWhere('r.po_no', 'like', "%{$request->search}%")
                        ->orWhere('s.stl_no', 'like', "%{$request->search}%")
                        ->orWhere('b.b_shortname', 'like', "%{$request->search}%")
                        ->orWhere('u.name', 'like', "%{$request->search}%")
                        ->orWhere('mat.mcat_name', 'like', "%{$request->search}%")
                        ->orWhere('r.requisition_date', 'like', "%{$request->search}%");
                    });
                    })
                    ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                        $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
                    })
                    ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                        $q->orderByDesc('id');
                    })
                    ->groupBy('i.id');

        // $query = collect($getRequisition)->map(function ($q, $k) use ($itemCat) {
        //     $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
        //     return $q;
        // });

        $units = unit_by_id();

        $issues = $query->get()->each(function ($rcv, $index) use ($units) {
            $rcv->serial = $index + 1;
            $rcv->unit = isset($units[$rcv->unit_id]) && isset($units[$rcv->unit_id]['hr_unit_short_name']) ? $units[$rcv->unit_id]['hr_unit_short_name'] : '';
        });

        if ($request->has('type') && $request->type == 'csv') {
            $exportedFilePath = (new FastExcel($issues))->export('issued-item-gen-by-' . Str::of(auth()->user()->name)->replace(' ', '-') . '.csv', function($issue) use ($units) {
                return [
                    'Serial' => $issue->serial,
                    'Unit' => $issue->unit,
                    'Issue No' => $issue->issue_no,
                    'Requisition' => $issue->requisition_no,
                    'Style' => $issue->stl_no,
                    'Order' => $issue->order_code,
                    'Buyer' => $issue->buyer_name,
                    'Requisition Date' => $issue->requisition_date,
                    'Issue Qty' => $issue->issue_qty,
                    'Issue Date' => $issue->issue_date,
                    'Approve By' => $issue->approval_name
                ];
            });

            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];

            return response()->json(['download' => config('app.url').'/'.$fileName]);
        }

        if ($request->has('type') && $request->type == 'excel') {
            $exportedFilePath = (new FastExcel($issues))->export('issued-item-gen-by-' . Str::of(auth()->user()->name)->replace(' ', '-') . '.xlsx', function($issue) use ($units) {
                return [
                    'Serial' => $issue->serial,
                    'Unit' => $issue->unit,
                    'Issue No' => $issue->issue_no,
                    'Requisition' => $issue->requisition_no,
                    'Style' => $issue->stl_no,
                    'Order' => $issue->order_code,
                    'Buyer' => $issue->buyer_name,
                    'Requisition Date' => $issue->requisition_date,
                    'Issue Qty' => $issue->issue_qty,
                    'Issue Date' => $issue->issue_date,
                    'Approve By' => $issue->approval_name
                ];
            });

            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];

            return response()->json(['download' => config('app.url').'/'.$fileName]);
        }

        $columns = [
            (object)[
                'title' => 'Serial',
                'type' => 'sl',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Unit',
                'type' => 'text',
                'key' => 'unit',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Issue No',
                'type' => 'text',
                'key' => 'issue_no',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Requisition',
                'type' => 'text',
                'key' => 'requisition_no',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Style',
                'type' => 'text',
                'key' => 'stl_no',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Order',
                'type' => 'text',
                'key' => 'order_code',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Buyer',
                'type' => 'text',
                'key' => 'buyer_name',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Requisition Date',
                'type' => 'text',
                'key' => 'requisition_date',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Issue Date',
                'type' => 'text',
                'key' => 'issue_date',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Issue Qty',
                'type' => 'text',
                'key' => 'issue_qty',
                'isVisible' => true,
            ],
            (object)[
                'title' => 'Approve By',
                'type' => 'text',
                'key' => 'approval_name',
                'isVisible' => true,
            ]
        ];

        if ($request->has('type') && $request->type == 'pdf') {
            $query = $issues;
            $pdf = Pdf::loadView('store_inventory.common-pdf', compact('query', 'columns'))->setPaper('a4', 'landscape');

            return $pdf->download('issued-item-gen-by-' . Str::of(auth()->user()->name)->replace(' ', '-') . '.pdf');
        }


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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // return view('store_inventory.issue.create');
        return view('store_inventory.index');
    }

    public function issueAttributes()
    {
        $result['type'] = 'error';
        try {
            $data["buyerList"] = DB::table("mr_buyer")
                ->select("b_id", "b_shortname")
                ->get();
            $data["uomList"] = DB::table("uom")
                ->select("id", "measurement_name", "measurement_short_name")
                ->get();
            $data["unitList"] = DB::table("hr_unit")
                ->select("hr_unit_id", "hr_unit_short_name")
                ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                ->whereIn('hr_unit_id', [1,2,3,8])
                ->get();
            $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
            $data["departments"] = DB::table("hr_department")
                ->select("hr_department_id", "hr_department_name")
                ->get();

            $data['unit_id'] = '';
            $data['buyer_id'] = '';
            if(in_array(1, $unitIds)){
                $data['unit_id'] = '1';
                $data['buyer_id'] = '68';
            }elseif(in_array(2, $unitIds)){
                $data['unit_id'] = '2';
            }elseif(in_array(3, $unitIds)){
                $data['unit_id'] = '3';
            }elseif(in_array(8, $unitIds)){
                $data['unit_id'] = '8';
            }
            $data['current_date'] = date('Y-m-d');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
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
        $validator = Validator::make($request->all(), [
            'issue_date' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        $getItem = item_by_id();
        $getTex = thread_tex_by_id();
        DB::beginTransaction();
        // dd($request->all());
        try {
            $issueNo = $this->getIssueNo($request->unit_id,'A');
            $issue = collect($request)->only([
                "unit_id", "po_no", "buyer_id", "po_id","issue_date",
            ])->merge([
                'issue_no' => $issueNo,
                'requisition_id' => $request->id,
                'type' => $request->item_type,
                'style_no' => $request->stl_no,
                'order_no' => $request->order_code,
                'created_by' => auth()->user()->id
            ])->all();
            // get issue id
            $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);
            $itemDetails = collect($request->details)->where('qty', '>', 0)->values();
            // get issue details
            $inv_details = [];
            $details = [];
            foreach ($itemDetails as $value) {
                $stock = $this->getStockRequestWise($value, $request);
                $checkQty = -1;
                $stockFlag = 0;
                if($stock == null){
                    $stockFlag = 1;
                }
                if($stockFlag == 0){
                    $checkQty = $stock->qty - $value['qty'];
                }
                if($checkQty < 0){
                    $stockFlag = 1;
                }
                if($stockFlag == 1){
                    DB::rollback();
                    $data['message'] = $value['item_name'].' - '.$value['qty'].' stock qty not found';
                    return $data;
                }
                if(count($value['qty_inv_seg']) == 0){
                    $getInv = $this->getInventoryRequestWise($value, $request);
                    if($getInv == null){
                        DB::rollback();
                        $data['message'] = $value['item_name'].' - '.$value['qty'].' stock qty not found';
                        return $data;
                    }
                    $reQty = $value['qty'];
                    $qty_inv_seg = [];
                    foreach ($getInv as $inv) {
                        if($reQty > 0){
                            $remainQty = 0;
                            if((float)$inv->remaining_qty >= (float)$reQty){
                                $remainQty = (float)$inv->remaining_qty - (float)$reQty;
                                $reQty = 0;
                                $qty_inv_seg[] = (array)$inv;
                            }else{
                                $reQty = (float)$reQty - (float)$inv->remaining_qty;
                                $remainQty = 0;
                                $qty_inv_seg[] = (array)$inv;
                            }
                            DB::table('mbm_store_inventory.st_inventory')
                            ->where('id', $inv->id)
                            ->update(['remaining_qty' => $remainQty, 'roll_stage'=>99]);
                            if($reQty == 0){
                                break;
                            }
                        }
                    }
                }else{
                    $qty_inv_seg = $value['qty_inv_seg'];
                    foreach ($value['qty_inv_seg'] as $key => $inv) {
                        $stInv = StInventory::findOrFail($inv['id']);
                        $stInv->update(['remaining_qty' => 0, 'roll_stage'=>99]); // remaining 0
                    }
                }

                $inv_segment = $qty_inv_seg;
                $piDetailsIds = array_column($inv_segment, 'pi_details_id');
                $singleInv = array_values($inv_segment)[0];
                $grn_price = 0;
                $grn_per_price = 0;
                $item_per_price = 0;
                if(count($piDetailsIds)>0){
                    $grnFlag = 0;
                    $grnInfo = DB::table('mbm_store_inventory.gate_in_grn')->select(DB::raw('SUM(amount_bdt) as a'), DB::raw('SUM(qty) as q'))->whereIn('cm_pi_details_id', $piDetailsIds)->groupBy('cm_pi_details_id')->get()->first();
                    // dd($piDetailsIds, $grnInfo, $qty_inv_seg);
                    if(isset($grnInfo->a) && $grnInfo->a > 0 && isset($grnInfo->q) && $grnInfo->q > 0){
                        $grn_price = number_format($grnInfo->a/$grnInfo->q, 3, '.', '');
                        $grnFlag = 1;
                    }
                    if(isset($value['approved_consumption']) && $value['approved_consumption'] > 0){
                        if($grnFlag == 1){
                            $grn_per_price = number_format($grn_price * $value['approved_consumption'], 3, '.', '');
                        }
                        $item_per_price = number_format($singleInv['unit_price'] * $value['approved_consumption'], 3, '.', '');
                    }elseif($request->item_type != 1 && isset($value['uom_name']) && $value['uom_name'] != 'Piece'){
                        if($grnFlag == 1){
                            $grn_per_price = number_format($grn_price * $value['unit_consumption'], 3, '.', '');
                        }
                        $item_per_price = number_format($singleInv['unit_price'] * $value['unit_consumption'], 3, '.', '');
                    }elseif($value['item_name'] == 'Thread'){
                        // per price calculate
                        $texLength = $getTex[$value['tex_id']]->length??1;
                        $texPcs = round($texLength/$value['unit_consumption'])??1;
                        if($grnFlag == 1){
                            $grn_per_price = number_format($grn_price / $texPcs, 3, '.', '');
                        }
                        $item_per_price = number_format($singleInv['unit_price'] / $texPcs, 3, '.', '');
                    }
                }

                $singleInv['group'] = $singleInv['order_id'].$singleInv['item_id'];
                $singleInv['issue_qty'] = $value['qty'];
                $singleInv['grn_price'] = $grn_price;
                $singleInv['grn_per_price'] = $grn_per_price;
                $singleInv['item_per_price'] = $item_per_price == 0?$singleInv['unit_price']:$item_per_price;
                $inv_details[] = $singleInv;
                // issue update
                $issueDetails = [
                    'issue_id' => $issueId,
                    'order_id' => $request->order_id,
                    'item_id' => $value['item_id'],
                    'uom_id' => $value['uom_id'],
                    'qty' => $value['qty'],
                    'req_qty' => $value['req_qty'],
                    'qty_seg' => json_encode($inv_segment),
                    'requisition_details_id' => $value['id']
                ];
                $details[] = $issueDetails;
                // stock update
                $qty = $stock->qty - $value['qty'];
                DB::table('mbm_store_inventory.st_stocks')->where('id', $stock->id)->update(['qty' => $qty]);
            }
            // issue details insert
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_issue_details')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // requisition update
            DB::table('mbm_store_inventory.st_requisition')->where('id', $request->id)->update(['delivery_status'=>1]);
            // create journal item wise
            $inv_journal = collect($inv_details)->groupBy('group', true);
            foreach ($inv_journal as $key => $invJour) {
                $itemJournal = (object)[];
                $itemJournal = collect($invJour)->where('unit_price', '>', 0)->first()??'';
                if($itemJournal != ''){
                    $itemJournal['issue_qty'] = collect($invJour)->sum('issue_qty')??0;
                    // dd($itemJournal);
                    $journal = $this->storeIssueJournal($issueId, $issueNo, $itemJournal, $request);
                    if($journal['type'] == 'error'){
                        DB::rollback();
                        return $journal;
                    }
                }
            }
            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url('/store_inventory/store-issue');
            $data['message'] = 'Successfully Issue';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function getInventoryRequestWise($value, $request)
    {
        $query = DB::table('mbm_store_inventory.st_inventory')
            ->select('id', 'item_inspection_id', 'ware_house_id', 'bin_id', 'roll', 'inspection_id', 'gate_in_id', 'inspection_type', 'clr_id', 'sup_id', 'style_id', 'buyer_id', 'challan_no', 'order_id', 'item_id', 'uom_id', 'qty', 'stock_qty', 'remaining_qty', 'depends_on', 'tape_id', 'size_length', 'acc_code', 'shade_id','thread_brand', 'tex_id', 'size_id', 'gate_in_details_id', 'pi_details_id', 'unit_price')
            ->where('order_id', $request->order_id)
            ->where('item_id', $value['item_id'])
            ->where('remaining_qty', '>', 0);
        if(isset($value['clr_id']) && $value['clr_id'] != null){
            $query->where('clr_id', $value['clr_id']);
        }
        if(isset($value['size_id']) && $value['size_id'] != null){
            $query->where('size_id', $value['size_id']);
        }
        if(isset($value['size_length_size']) && $value['size_length_size'] != null){
            $query->where('size_length', $value['size_length_size']);
        }
        if(isset($value['tape_id']) && $value['tape_id'] != null){
            $query->where('tape_id', $value['tape_id']);
        }
        if(isset($value['shade_id']) && $value['shade_id'] != null){
            $query->where('shade_id', $value['shade_id']);
        }
        if(isset($value['brand_id']) && $value['brand_id'] != null){
            $query->where('thread_brand', $value['brand_id']);
        }
        if(isset($value['tex_id']) && $value['tex_id'] != null){
            $query->where('tex_id', $value['tex_id']);
        }
        $data = $query->get()->toArray();
        return $data;
    }

    public function getStockRequestWise($value, $request)
    {
        $query = DB::table('mbm_store_inventory.st_stocks')
            ->where('order_id', $request->order_id)
            ->where('item_id', $value['item_id'])
            ->where('qty', '>', 0);
        if(isset($value['item_type']) && $value['item_type'] != null){
            $query->where('item_type', $value['item_type']);
        }
        if(isset($value['clr_id']) && $value['clr_id'] != null){
            $query->where('clr_id', $value['clr_id']);
        }
        if(isset($value['size_id']) && $value['size_id'] != null){
            $query->where('size_id', $value['size_id']);
        }
        if(isset($value['size_length']) && $value['size_length'] != null){
            $query->where('size_length', $value['size_length']);
        }
        if(isset($value['tape_id']) && $value['tape_id'] != null){
            $query->where('tape_id', $value['tape_id']);
        }
        if(isset($value['shade_id']) && $value['shade_id'] != null){
            $query->where('shade_id', $value['shade_id']);
        }
        if(isset($value['tex_id']) && $value['tex_id'] != null){
            $query->where('tex_id', $value['tex_id']);
        }
        $data = $query->first();
        return $data;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $article = article_by_id();
            $department = department_by_id();
            $tapeColor = tape_color_by_id();
            $getShade =thread_shade_by_id();
            $size = size_by_id();

            $issue = StoreInventoryIssue::with('details','requisition')->findOrFail($id);
            $issue->requisition_category = requisition_category_by_type($issue->requisition->requisition_type);
            if($issue->requisition->item_type == 1){
                $issue->requisition_item = 'Fabric';
            }elseif($issue->requisition->item_type == 2){
                $issue->requisition_item = 'Accessories';
            }else{
                $issue->requisition_item = 'Both';
            }
            $ordIds = $issue->ref_order_id != null ? [$issue->ref_order_id] : [];

            $detailsRefOrdId = collect($issue->details)
                ->pluck('ref_order_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if (!empty($detailsRefOrdId)) {
                $ordIds = array_merge($ordIds, $detailsRefOrdId);
            }
            $orderInfos = [];
            if(count($ordIds) > 0) {
                $orderInfos = DB::table('mr_order_entry')
                    ->whereIn('order_id', $ordIds)
                    ->pluck('order_code', 'order_id');
            }
            // dd($issue);
            $issue->order_ref_no = $issue->ref_order_id != null ? ($orderInfos[$issue->ref_order_id]??null) : null;
            $po_get= null;

            $buyer_get= DB::table("mr_buyer as mb")->select(
                "mb.b_shortname")
            ->where('b_id',$issue->buyer_id)
            ->first();
            $createdBy = $issue->requisition['created_by']??null;
            $approvedBy = $issue->requisition['approve_by']??null;
            $userIds[] = $createdBy;
            $userIds[] = $approvedBy;
            $empId = $issue['employee_id']??null;
            $userIds[] = $issue['created_by']??null;

            $user = DB::table("users")
                ->whereIn('id', array_filter($userIds))
                ->pluck('name', 'id');

            $issue->req_created_by = $createdBy != null?($user[$createdBy]??null):null;
            $issue->approve_by = $approvedBy != null?($user[$approvedBy]??null):null;
            $issue->issued_by = $issue['created_by'] != null?($user[$issue['created_by']]??null):null;
            $issue->receive_by = $empId != null?(DB::table('hr_as_basic_info')->select('as_name')->where('as_id', $empId)->pluck('as_name')->first()):null;
            $issue->buyer_name = $buyer_get->b_shortname??'';

            // issue floor
            $floorId = $issue->sewing_floor_id != null?$issue->sewing_floor_id:$issue->floor_id;
            $lineId = $issue->line_id;

            if($floorId != null) {
                $issue->floor_name = floor_by_id()[$floorId]['hr_floor_name']??null;
            }

            if($lineId != null) {
                $issue->line_name = line_by_id()[$lineId]['hr_line_name']??null;
            }
            
            $details = collect($issue->details)->map(function ($q) use ($uom,$item,$color, $article,$tapeColor,$getShade,$orderInfos) {
                $requisitionDetails= StoreInventoryRequisitionDetails::where('id', $q->requisition_details_id)->first();
                $q->item_name = $item[$requisitionDetails->item_id]->item_name;
                $q->color_name = $color[$requisitionDetails->clr_id]->clr_name??'';
                $q->article_name = $article[$requisitionDetails->art_id]->art_name??'';
                $q->order_qty = $q->order_qty>0?$q->order_qty:$requisitionDetails->garment_qty;
                $q->issue_req_qty = $q->req_qty??'';
                $q->total_issue_qty = $q->qty??'';
                $q->total_issue_stock = $q->stock??'';
                $q->total_issue_booking = $q->booking_qty??'';
                $q->available_qty = $requisitionDetails->available_qty??'';
                // $q->total_qty = $requisitionDetails->qty??'';
                $q->total_qty = $q->qty??'';
                $q->today_issue = $q->qty??'';
                $seg = [];
                if($q->qty_seg == null){
                    $q->roll_qty = 1;
                }else{
                    $seg = json_decode($q->qty_seg)??[];
                    $q->roll_qty = count($seg)??'';
                }
                $q->roll_data = $seg;
                $q->shade_name = $getShade[$requisitionDetails->shade_id]->shade_name??'';
                $q->tape_color = $tapeColor[$requisitionDetails->tape_id]->tape_color??'';
                $q->size_length = $requisitionDetails->size_length??'';
                $q->remarks = $requisitionDetails->remarks??'';
                $q->ref_order = $q->ref_order_id != null?($orderInfos[$q->ref_order_id])??null:null;
                return $q;
            });

            $totalRolls = [];
            $rollInfo = array_column($details->toArray(), 'roll_data');
            foreach ($rollInfo as $key => $rolls) {
                $totalRolls = array_merge($totalRolls, $rolls);
            }
            $getRollNo = collect($totalRolls)->pluck('roll');
            if(count($getRollNo) > 0){
                $rollWiseSupRoll = DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->select('sup_roll_no', 'roll_no')
                    ->whereIn('roll_no', $getRollNo)
                    ->pluck('sup_roll_no', 'roll_no');
            }else{
                $rollWiseSupRoll = collect([]);
            }
            $issue->roll_wise_sup_roll = $rollWiseSupRoll;
            $issue->roll_data = $totalRolls;
            $issue->total_rolls = count($totalRolls)??0;
            $issue->total_require_qty = collect($details)->sum('issue_req_qty')??0;
            $issue->total_qty = collect($totalRolls)->sum('qty')??0;
            $issue->total_stock = collect($totalRolls)->sum('stock')??0;

            $issue->color_name = collect($details)->pluck('color_name')->unique()->implode(',') ?? '';
            $issue->item_name = collect($details)->pluck('item_name')->unique()->implode(',') ?? '';
            $issue->article_name = collect($details)->pluck('article_name')->unique()->implode(',') ?? '';
            $issue->order_qty = collect($details)->pluck('order_qty')->unique()->implode(',') ?? '';
            $issue->approved_consumption = collect($details)->pluck('approved_consumption')->unique()->implode(',') ?? '';
            
            // dd($issue);
            return view("store_inventory.issue_view", compact("issue"));
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }

    public function issueListDetailsPDFDownload($id)
    {
        try {
            // Fetch all related data (same as in show())
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $article = article_by_id();
            $department = department_by_id();
            $tapeColor = tape_color_by_id();
            $getShade = thread_shade_by_id();
            $size = size_by_id();

            $issue = StoreInventoryIssue::with('details', 'requisition')->findOrFail($id);
            $issue->requisition_category = requisition_category_by_type($issue->requisition->requisition_type);

            if ($issue->requisition->item_type == 1) {
                $issue->requisition_item = 'Fabric';
            } elseif ($issue->requisition->item_type == 2) {
                $issue->requisition_item = 'Accessories';
            } else {
                $issue->requisition_item = 'Both';
            }

            $issue->order_ref_no = DB::table('mr_order_entry')
                ->where('order_id', $issue->ref_order_id)
                ->pluck('order_code')
                ->first() ?? '';

            $buyer_get = DB::table("mr_buyer as mb")
                ->select("mb.b_shortname")
                ->where('b_id', $issue->buyer_id)
                ->first();

            $createdBy = $issue->requisition['created_by'] ?? null;
            $approvedBy = $issue->requisition['approve_by'] ?? null;
            $userIds[] = $createdBy;
            $userIds[] = $approvedBy;
            $empId = $issue['employee_id'] ?? null;
            $userIds[] = $issue['created_by'] ?? null;

            $user = DB::table("users")
                ->whereIn('id', array_filter($userIds))
                ->pluck('name', 'id');

            $issue->req_created_by = $createdBy != null ? ($user[$createdBy] ?? null) : null;
            $issue->approve_by = $approvedBy != null ? ($user[$approvedBy] ?? null) : null;
            $issue->issued_by = $issue['created_by'] != null ? ($user[$issue['created_by']] ?? null) : null;
            $issue->receive_by = $empId != null ? (DB::table('hr_as_basic_info')->select('as_name')->where('as_id', $empId)->pluck('as_name')->first()) : null;
            $issue->buyer_name = $buyer_get->b_shortname ?? '';

            $details = collect($issue->details)->map(function ($q) use ($uom, $item, $color, $article, $tapeColor, $getShade) {
                $requisitionDetails = StoreInventoryRequisitionDetails::where('id', $q->requisition_details_id)->first();
                $q->item_name = $item[$requisitionDetails->item_id]->item_name;
                $q->color_name = $color[$requisitionDetails->clr_id]->clr_name ?? '';
                $q->article_name = $article[$requisitionDetails->art_id]->art_name ?? '';
                $q->order_qty = $q->order_qty > 0 ? $q->order_qty : $requisitionDetails->garment_qty;
                $q->issue_req_qty = $q->req_qty ?? '';
                $q->total_issue_qty = $q->qty ?? '';
                $q->total_issue_stock = $q->stock ?? '';
                $q->total_issue_booking = $q->booking_qty ?? '';
                $q->available_qty = $requisitionDetails->available_qty ?? '';
                $q->total_qty = $requisitionDetails->qty ?? '';
                $q->today_issue = $q->qty ?? '';
                $q->approved_consumption = $q->approved_consumption ?? '';
                $seg = [];
                if ($q->qty_seg == null) {
                    $q->roll_qty = 1;
                } else {
                    $seg = json_decode($q->qty_seg) ?? [];
                    $q->roll_qty = count($seg) ?? '';
                }
                $q->roll_data = $seg;
                $q->shade_name = $getShade[$requisitionDetails->shade_id]->shade_name ?? '';
                $q->tape_color = $tapeColor[$requisitionDetails->tape_id]->tape_color ?? '';
                $q->size_length = $requisitionDetails->size_length ?? '';
                $q->remarks = $requisitionDetails->remarks ?? '';
                return $q;
            });

            // dd($details->toArray());

            $totalRolls = [];
            $rollInfo = array_column($details->toArray(), 'roll_data');
            foreach ($rollInfo as $rolls) {
                $totalRolls = array_merge($totalRolls, $rolls);
            }

            $getRollNo = collect($totalRolls)->pluck('roll');
            if (count($getRollNo) > 0) {
                $rollWiseSupRoll = DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->select('sup_roll_no', 'roll_no')
                    ->whereIn('roll_no', $getRollNo)
                    ->pluck('sup_roll_no', 'roll_no');
            } else {
                $rollWiseSupRoll = collect([]);
            }

            $issue->roll_wise_sup_roll = $rollWiseSupRoll;
            $issue->roll_data = $totalRolls;
            $issue->total_rolls = count($totalRolls) ?? 0;
            $issue->total_require_qty = collect($details)->sum('issue_req_qty') ?? 0;
            $issue->total_qty = collect($totalRolls)->sum('qty') ?? 0;
            $issue->total_stock = collect($totalRolls)->sum('stock') ?? 0;
            $issue->color_name = collect($details)->pluck('color_name')->unique()->implode(',') ?? '';
            $issue->item_name = collect($details)->pluck('item_name')->unique()->implode(',') ?? '';
            $issue->article_name = collect($details)->pluck('article_name')->unique()->implode(',') ?? '';
            $issue->order_qty = collect($details)->pluck('order_qty')->unique()->implode(',') ?? '';
            $issue->approved_consumption = collect($details)->pluck('approved_consumption')->unique()->implode(',') ?? '';

            // dd($issue);

            $pdf = Pdf::loadView('store_inventory.issue.issue-details-pdf', compact('issue'))
                ->setPaper('a4', 'portrait');

            return $pdf->download('Issue_Details_' . $id . '.pdf');

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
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

    public function issuePending($value='')
    {
        $getRequisition = [];
        return view('store_inventory.issue.pending-list');
    }

    public function issuePendingList(Request $request)
    {
        $buyer = buyer_by_id();
        $getRequisition = DB::table('mbm_store_inventory.st_requisition as r')
            ->select('r.*', 's.stl_no', 'o.order_code', 'o.order_qty')
            ->where('r.delivery_status', '!=', 1)
            ->whereIn('r.unit_id', auth()->user()->unit_permissions())
            ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
            ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
            ->get();
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $getRequisition = collect($getRequisition)
            ->map(function($q)use($buyer, $itemCat, $user){
                $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
                $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
                $q->approval_name = $user[$q->approve_by]??'';
                return $q;
            });
        $perPage = $request->itemsPerPage??10;
        // dd($getRequisition);
        return (new Collection($getRequisition))->paginate($perPage);
    }

    public function issuePendingListData(Request $request)
    {
        $searchStyleId = collect();
        $searchOrderId = collect();

        if ($request->search) {
            $searchStyleId = DB::table('mr_style')
                ->where('stl_no', 'like', '%' . $request->search . '%')
                ->pluck('stl_id');

            $searchOrderId = DB::table('mr_order_entry')
                ->where('order_code', 'like', '%' . $request->search . '%')
                ->pluck('order_id');
        }

        // Initial query to fetch the requisitions
        $query = DB::table('mbm_store_inventory.st_requisition as r')
            ->select('r.*', DB::raw('SUBSTRING(s.stl_no, 1, 10) as stl_no'), 'o.order_code', 'o.order_qty', DB::raw('CASE WHEN r.delivery_status = 0 THEN "Pending" WHEN r.delivery_status = 2 THEN "Partial" ELSE "Done" END as status_stage'))
            ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
            ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
            ->whereIn('r.unit_id', auth()->user()->unit_permissions())
            ->where('r.delivery_status', '!=', 1)
            ->orderBy('r.id', 'desc')
            ->when($request->filled('search'), function ($q) use ($searchStyleId, $searchOrderId, $request) {
                if ($searchStyleId->isNotEmpty()) {
                    $q->whereIn('r.style_id', $searchStyleId);
                } else if ($searchOrderId->isNotEmpty()) {
                    $q->whereIn('r.order_id', $searchOrderId);
                } else {
                    $q->where('r.requisition_no', 'like', '%' . $request->search . '%');
                }
            })
            ->when($request->filled('range'), function ($q) use ($request) {
                $range = json_decode($request->range, true);

                if ($range && isset($range['from']) && isset($range['to']) && !empty($range['from']) && !empty($range['to'])) {
                    $q->whereBetween('r.requisition_date', [$range['from'], $range['to']]);
                }
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                $getUser = DB::table('users')->pluck('name', 'id');
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'requisition_no':
                                    $q->where('r.requisition_no', $value);
                                    break;
                                case 'approval_name':
                                    $filteredBuyerIds = $getUser->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('r.approve_by', $filteredBuyerIds);
                                        break;
                                case 'item_category':
                                    if($value == 1){
                                        $q->where('r.item_type', 1);
                                    }else{
                                        $q->where('r.item_type', 2);
                                    }
                                case 'requisition_category':
                                    if($value == 4){
                                        $q->where('r.requisition_type', 4);
                                    }elseif($value == 3){
                                        $q->where('r.requisition_type', 3);
                                    }else{
                                        $q->whereIn('r.requisition_type', '!=', [3,4]);
                                    }
                                    break;
                                case 'delivery_status':
                                    if($value == 2){
                                        $q->where('r.delivery_status', '=', 0);
                                    }else{
                                        $q->where('r.delivery_status', '!=', 0);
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

            // Fetch additional data
            $buyer = buyer_by_id();
            $itemCat = item_category_by_id();
            $user = DB::table('users')->pluck('name', 'id');

            if($request->export == 'excel'){
                $filename = 'Pending-issue-list.xlsx';
                $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($buyer, $itemCat, $user) {
                    $requisition_category = 'Bulk';
                    if ($row->requisition_type == 4) {
                        $requisition_category = 'FTL';
                    }else if ($row->requisition_type == 3) {
                        $requisition_category = 'Size Side';
                    } else {
                        $requisition_category = 'Bulk';
                    }
                    return [
                        'Req. No' => $row->requisition_no,
                        'Item' => $itemCat[$row->item_type]->mcat_name ?? '',
                        'Style' => $row->stl_no,
                        'Order' => $row->order_code,
                        'Group Qty' => $row->order_qty,
                        'Buyer' => $buyer[$row->buyer_id]->b_shortname ?? '',
                        'Req. Date' => $row->requisition_date,
                        'Review By' => $user[$row->approve_by] ?? '',
                        'Category' => $requisition_category,
                        'Req. Qty' => $row->requisition_qty,
                        'Issue' => $row->issue_qty,
                        'Status' => $row->delivery_status == 0 ? 'Pending' : 'Partial'
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];
                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }

        // Pagination handling
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        // Transform the results to include additional details
        $results->getCollection()->transform(function ($q) use ($buyer, $itemCat, $user) {
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname ?? '';
            $q->item_category = $itemCat[$q->item_type]->mcat_name ?? '';
            $q->approval_name = $user[$q->approve_by] ?? '';
            return $q;
        });

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function issueOrdPendingListdataOld(Request $request)
    {
        $searchStyleId = collect();
        $searchOrderId = collect();
        $searchOsOrderId = collect();

        // dd($request->all());
        if ($request->search) {
            $searchStyleId = DB::table('mr_style')
                ->where('stl_no', 'like', '%' . $request->search . '%')
                ->pluck('stl_id');

            $searchOrderId = DB::table('mr_order_entry')
                ->where('order_code', 'like', '%' . $request->search . '%')
                ->pluck('order_id');

            $searchOsOrderId = DB::table('mbm_os.os_orders')
                ->where('os_order_code', 'like', '%' . $request->search . '%')
                ->pluck('id');
        }

        // Initial query to fetch the requisitions
        $query = DB::table('mbm_store_inventory.st_requisition as r')
            ->select('r.unit_id', 'r.item_type', 'r.approve_by', 'r.buyer_id', 'r.style_id', 'r.requisition_type', 'r.status', 'rd.clr_id', 'rd.item_id','s.stl_no as stl_full_name',
                'r.order_id',
                DB::raw("COALESCE(r.ref_order_id,r.order_id) as order_id"),
                DB::raw('SUM(rd.qty) as requisition_qty'),
                DB::raw('SUBSTRING(s.stl_no, 1, 10) as stl_no'), 'o.order_code','os.os_order_code','os.style as os_stl_no','r.os_order_id',
                DB::raw("COALESCE(os.order_qty,o.order_qty) as order_qty"), 'o.order_delivery_date', DB::raw('CASE WHEN r.delivery_status = 0 THEN "Pending" WHEN r.delivery_status = 2 THEN "Partial" ELSE "Done" END as status_stage'),
                DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(r.unit_id, '-', r.order_id), '-', rd.clr_id), '-', IFNULL (rd.item_id, ''), '-', r.status), '-', r.requisition_type) as ord_clr"),
                DB::raw('GROUP_CONCAT(rd.qty_seg) as qty_seg_array'),
                DB::raw('GROUP_CONCAT(DISTINCT r.id ORDER BY r.id) as reqs_id'),
                DB::raw('GROUP_CONCAT(DISTINCT r.requisition_date ORDER BY r.requisition_date) as reqs_requisition_date'),
                DB::raw('GROUP_CONCAT(DISTINCT r.requisition_no ORDER BY r.requisition_no) as reqs_requisition_no'),
                DB::raw('GROUP_CONCAT(DISTINCT r.remarks ORDER BY r.remarks) as reqs_remarks')
            )
            ->leftJoin('mbm_store_inventory.st_requisition_details as rd', 'r.id', 'rd.requisition_id')
            ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
            ->leftJoin('mr_order_entry as o', DB::raw("COALESCE(r.ref_order_id,r.order_id) as order_id"), 'o.order_id')
            ->leftJoin('mbm_os.os_orders as os', 'r.os_order_id', 'os.id')
            // ->where('o.order_code', '24H1LEV1289')
            ->whereIn('r.unit_id', auth()->user()->unit_permissions())
            ->where('r.delivery_status', '!=', 1)
            ->orderBy('r.id', 'desc')
            ->when($request->filled('search'), function ($q) use ($searchStyleId, $searchOrderId, $request,$searchOsOrderId) {
                if ($searchStyleId->isNotEmpty()) {
                    $q->whereIn('r.style_id', $searchStyleId);
                } else if ($searchOsOrderId->isNotEmpty()) {
                    $q->whereIn('r.os_order_id', $searchOsOrderId);
                } else if ($searchOrderId->isNotEmpty()) {
                    $q->whereIn('r.order_id', $searchOrderId)
                        ->orWhereIn('r.ref_order_id', $searchOrderId);
                } else {
                    $q->where('r.requisition_no', 'like', '%' . $request->search . '%');
                }
            })
            ->when($request->filled('range'), function ($q) use ($request) {
                $range = json_decode($request->range, true);

                if ($range && isset($range['from']) && isset($range['to']) && !empty($range['from']) && !empty($range['to'])) {
                    $q->whereBetween('r.requisition_date', [$range['from'], $range['to']]);
                }
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                $getUser = DB::table('users')->pluck('name', 'id');
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'requisition_no':
                                    $q->where('r.requisition_no', $value);
                                    break;
                                case 'approval_name':
                                    $filteredBuyerIds = $getUser->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('r.approve_by', $filteredBuyerIds);
                                        break;
                                case 'item_category':
                                    if($value == 1){
                                        $q->where('r.item_type', 1);
                                    }else{
                                        $q->where('r.item_type', 2);
                                    }
                                case 'requisition_category':
                                    if($value == 5){
                                        $q->where('r.requisition_type', 5);
                                    } else if($value == 4){
                                        $q->where('r.requisition_type', 4);
                                    }elseif($value == 3){
                                        $q->where('r.requisition_type', 3);
                                    }else{
                                        $q->whereIn('r.requisition_type', '!=', [3,4]);
                                    }
                                    break;
                                case 'delivery_status':
                                    if($value == 2){
                                        $q->where('r.delivery_status', '=', 0);
                                    }else{
                                        $q->where('r.delivery_status', '!=', 0);
                                    }
                                    break;
                                case 'order_qty':
                                    $q->where('o.order_qty', $value)
                                        ->orWhere('os.order_qty', $value);
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->groupBy('ord_clr');

        // Fetch additional data
        $unit = unit_by_id();
        $buyer = buyer_by_id();
        $itemCat = item_category_by_id();
        $colors = material_color_by_id();
        $user = DB::table('users')->pluck('name', 'id');

        if($request->export == 'excel'){
            $filename = 'Pending-issue-list.xlsx';
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($buyer, $itemCat, $user) {
                $requisition_category = 'Bulk';
                if ($row->requisition_type == 5) {
                    $requisition_category = 'Sample';
                }else if ($row->requisition_type == 4) {
                    $requisition_category = 'FTL';
                }else if ($row->requisition_type == 3) {
                    $requisition_category = 'Size Side';
                } else {
                    $requisition_category = 'Bulk';
                }
                return [
                    'Req. No' => $row->requisition_no,
                    'Item' => $itemCat[$row->item_type]->mcat_name ?? '',
                    'Style' => $row->stl_no,
                    'Order' => $row->order_code,
                    'Group Qty' => $row->order_qty,
                    'Buyer' => $buyer[$row->buyer_id]->b_shortname ?? '',
                    'Req. Date' => $row->requisition_date,
                    'Review By' => $user[$row->approve_by] ?? '',
                    'Category' => $requisition_category,
                    'Req. Qty' => $row->requisition_qty,
                    'Issue' => $row->issue_qty,
                    'Status' => $row->delivery_status == 0 ? 'Pending' : 'Partial'
                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').'/'.$fileName]);
        }
        // Pagination handling
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $reqIds = collect($results->items())->pluck('reqs_id')->unique();
        $req_ids = collect();
        foreach ($reqIds as $req) {
            $req_ids = $req_ids->merge(explode(',', $req));
        }
        $getIssue = DB::table('mbm_store_inventory.st_issue as si')
            ->select(
                DB::raw('GROUP_CONCAT(sid.qty_seg) as qty_seg_issue'),
                DB::raw("CONCAT(CONCAT(CONCAT(sid.order_id, '-', sid.clr_id), '-', IFNULL (sid.item_id, ''), '-', sr.requisition_type)) as ord_clr")
            )
            ->join('mbm_store_inventory.st_requisition as sr', 'si.requisition_id', 'sr.id')
            ->join('mbm_store_inventory.st_issue_details as sid', 'si.id', 'sid.issue_id')
            ->whereIn('si.requisition_id', $req_ids)
            ->groupBy('ord_clr')
            ->get()
            ->keyBy('ord_clr');

        // Transform the results to include additional details
        $results->getCollection()->transform(function ($q) use ($unit, $buyer, $itemCat, $user, $getIssue, $colors) {
            $seg = json_decode('[' . $q->qty_seg_array . ']', true);
            $q->rolls_no = [];
            if($q->requisition_type == 2 && is_array($seg)){
                $segData = [];
                foreach ($seg as $key => $segItem) {
                    foreach ($segItem as $key => $value) {
                        $segData[$value['roll']] = [
                            'roll' => $value['roll'],
                            'qty' => $value['qty'],
                        ];
                    }
                }
                $q->rolls_no = array_keys($segData);
                $q->requisition_qty = round(collect($segData)->sum('qty'))??0;
            }
            unset($q->qty_seg_array);

            // issue
            $issueSegData = [];
            if(isset($getIssue[$q->order_id.'-'.$q->clr_id.'-'.$q->item_id.'-'.$q->requisition_type])){
                $issueData = $getIssue[$q->order_id.'-'.$q->clr_id.'-'.$q->item_id.'-'.$q->requisition_type];
                $issueExSeg = json_decode('[' . $issueData->qty_seg_issue . ']', true);
                foreach ($issueExSeg as $key => $segItem) {
                    foreach ($segItem as $key => $value) {
                        // dd($value);
                        $issueSegData[$value['roll']] = [
                            'roll' => $value['roll'],
                            'qty' => $value['remaining_qty'],
                            'issuing_qty' => $value['issuing_qty']??0,
                        ];
                    }
                }
            }
            if($q->requisition_type == 2){
                $sumIssuingQty = round(collect($issueSegData)->sum('issuing_qty')) ?? 0;
                // dump($sumIssuingQty);
                $sumQty = round(collect($issueSegData)->sum('qty')) ?? 0;

                $q->issue_qty = ($sumIssuingQty > 0) ? $sumIssuingQty : $sumQty;

                // $q->issue_qty = round(collect($issueSegData)->sum('issuing_qty'))??0;
            }else{
                $q->issue_qty = collect($issueSegData)->count()??0;
            }

            // $q->issue_qty = 100;
            $clrName = $colors[$q->clr_id]->clr_name ?? '';
            $clrAddtName = $colors[$q->clr_id]->clr_addt_name ?? '';
            $q->clr_name = Str::limit($clrAddtName != ''?$clrAddtName:$clrName, 15);
            $q->full_clr_name = $clrName.'/'.$clrAddtName;
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? '';
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname ?? '';
            $q->item_category = $itemCat[$q->item_type]->mcat_name ?? '';
            $q->approval_name = $user[$q->approve_by] ?? '';
            if($q->issue_qty == 0){
                $q->delivery_status = 0;
            }else{
                $q->delivery_status = 1;
            }
            $q->requisition_category = 'Bulk';
            if ($q->requisition_type == 5) {
                $q->requisition_category = 'Sample';
            }else if ($q->requisition_type == 4) {
                $q->requisition_category = 'FTL/Initial';
            }else if ($q->requisition_type == 3) {
                $q->requisition_category = 'Size Side';
            } else {
                $q->requisition_category = 'Bulk';
            }
            return $q;
        });

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function issueOrdPendingListdata(Request $request)
    {

        // dd($request->all());
        $searchStyleId = collect();
        $searchOrderId = collect();
        $searchOsOrderId = collect();

        if ($request->filled('search')) {
            $search = $request->search;

            $searchStyleId = DB::table('mr_style')
                ->where('stl_no', 'like', "%{$search}%")
                ->pluck('stl_id');

            $searchOrderId = DB::table('mr_order_entry')
                ->where('order_code', 'like', "%{$search}%")
                ->pluck('order_id');

            $searchOsOrderId = DB::table('mbm_os.os_orders')
                ->where('os_order_code', 'like', "%{$search}%")
                ->pluck('id');
        }

        // Initial query
        $query = DB::table('mbm_store_inventory.st_requisition as r')
            ->select(
                'r.unit_id', 'r.item_type', 'r.approve_by', 'r.buyer_id', 'r.style_id', 'r.requisition_type', 'r.status',
                'rd.clr_id', 'rd.item_id', 's.stl_no as stl_full_name', 'r.order_id', 'r.ref_order_id', 'r.os_order_id',
                DB::raw("COALESCE(r.ref_order_id, r.order_id) as used_order_id"),
                DB::raw('SUM(rd.qty) as requisition_qty'),
                DB::raw('SUBSTRING(s.stl_no, 1, 10) as stl_no'),
                'o.order_code', 'os.os_order_code', 'os.style as os_stl_no',
                DB::raw("COALESCE(os.order_qty, o.order_qty) as order_qty"),
                'o.order_delivery_date',
                DB::raw('CASE WHEN r.delivery_status = 0 THEN "Pending" WHEN r.delivery_status = 2 THEN "Partial" ELSE "Done" END as status_stage'),
                // DB::raw("CONCAT(r.unit_id, '-', COALESCE(r.ref_order_id, r.order_id), '-', rd.clr_id, '-', IFNULL(rd.item_id, ''), '-', r.status, '-', r.requisition_type) as ord_clr"),
                DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(r.unit_id, '-', r.order_id), '-', rd.clr_id), '-', IFNULL (rd.item_id, ''), '-', r.status), '-', r.requisition_type) as ord_clr"),
                DB::raw('GROUP_CONCAT(rd.qty_seg) as qty_seg_array'),
                DB::raw('GROUP_CONCAT(DISTINCT r.id ORDER BY r.id) as reqs_id'),
                DB::raw('GROUP_CONCAT(DISTINCT r.requisition_date ORDER BY r.requisition_date) as reqs_requisition_date'),
                DB::raw('GROUP_CONCAT(DISTINCT r.requisition_no ORDER BY r.requisition_no) as reqs_requisition_no'),
                DB::raw('GROUP_CONCAT(DISTINCT r.remarks ORDER BY r.remarks) as reqs_remarks'),
                DB::raw('CASE WHEN r.sewing_floor_id IS NOT NULL THEN f.hr_floor_name ELSE "-" END as floor_name')
            )
            ->leftJoin('mbm_store_inventory.st_requisition_details as rd', 'r.id', 'rd.requisition_id')
            ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
            // Join using COALESCE logic
            ->leftJoin('mr_order_entry as o', function ($join) {
                $join->on(DB::raw('COALESCE(r.ref_order_id, r.order_id)'), '=', 'o.order_id');
            })
            ->leftJoin('mbm_os.os_orders as os', 'r.os_order_id', 'os.id')
            ->leftJoin('hr_floor as f', 'r.sewing_floor_id', 'f.hr_floor_id')
            ->whereIn('r.unit_id', auth()->user()->unit_permissions())
            ->where('r.delivery_status', '!=', 1)
            ->when($request->filled('search'), function ($q) use ($searchStyleId, $searchOrderId, $searchOsOrderId, $request) {
                $search = $request->search;

                if ($searchStyleId->isNotEmpty()) {
                    $q->whereIn('r.style_id', $searchStyleId);
                } elseif ($searchOsOrderId->isNotEmpty()) {
                    $q->whereIn('r.os_order_id', $searchOsOrderId);
                } elseif ($searchOrderId->isNotEmpty()) {
                    $q->where(function ($subQuery) use ($searchOrderId) {
                        $subQuery->whereIn('r.order_id', $searchOrderId)
                                 ->orWhereIn('r.ref_order_id', $searchOrderId);
                    });
                } else {
                    $q->where('r.requisition_no', 'like', "%{$search}%");
                }
            })
            ->when($request->filled('range'), function ($q) use ($request) {
                $range = json_decode($request->range, true);
                if ($range && !empty($range['from']) && !empty($range['to'])) {
                    $q->whereBetween('r.requisition_date', [$range['from'], $range['to']]);
                }
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                $users = DB::table('users')->pluck('name', 'id');

                foreach ($filter as $field => $value) {
                    $value = trim($value);
                    if (empty($value)) continue;

                    switch ($field) {
                        case 'requisition_no':
                            $q->where('r.requisition_no', $value);
                            break;

                        case 'approval_name':
                            $ids = $users->filter(fn($name) => stripos($name, $value) !== false)->keys()->toArray();
                            $q->whereIn('r.approve_by', $ids);
                            break;

                        case 'item_category':
                            $q->where('r.item_type', $value == 1 ? 1 : 2);
                            break;

                        case 'requisition_category':
                            if (in_array($value, [3, 4, 5])) {
                                $q->where('r.requisition_type', $value);
                            } else {
                                $q->whereNotIn('r.requisition_type', [3, 4]);
                            }
                            break;

                        case 'delivery_status':
                            $q->where('r.delivery_status', $value == 2 ? 0 : '!=', 0);
                            break;

                        case 'order_qty':
                            $q->where(function ($sub) use ($value) {
                                $sub->where('o.order_qty', $value)
                                    ->orWhere('os.order_qty', $value);
                            });
                            break;

                        case 'floor_name':
                            $q->where('f.hr_floor_name', 'like', "%{$value}%");
                            break;

                        default:
                            $q->where($field, 'like', "%{$value}%");
                            break;
                    }
                }
            })
            ->groupBy('ord_clr')
            ->orderByDesc('r.id');

        // Fetch additional data
        $unit = unit_by_id();
        $buyer = buyer_by_id();
        $itemCat = item_category_by_id();
        $item = item_by_id();

        // dd($item);
        $colors = material_color_by_id();
        $user = DB::table('users')->pluck('name', 'id');

        if($request->export == 'excel'){
            $filename = 'Pending-issue-list.xlsx';
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($buyer, $itemCat, $user) {
                $requisition_category = 'Bulk';
                if ($row->requisition_type == 5) {
                    $requisition_category = 'Sample';
                }else if ($row->requisition_type == 4) {
                    $requisition_category = 'FTL';
                }else if ($row->requisition_type == 3) {
                    $requisition_category = 'Size Side';
                } else {
                    $requisition_category = 'Bulk';
                }
                return [
                    'Req. No' => $row->requisition_no,
                    'Item' => $itemCat[$row->item_type]->mcat_name ?? '',
                    'Style' => $row->stl_no,
                    'Order' => $row->order_code,
                    'Group Qty' => $row->order_qty,
                    'Buyer' => $buyer[$row->buyer_id]->b_shortname ?? '',
                    'Req. Date' => $row->requisition_date,
                    'Review By' => $user[$row->approve_by] ?? '',
                    'Category' => $requisition_category,
                    'Req. Qty' => $row->requisition_qty,
                    'Issue' => $row->issue_qty,
                    'Status' => $row->delivery_status == 0 ? 'Pending' : 'Partial'
                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').'/'.$fileName]);
        }
        // Pagination handling
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $reqIds = collect($results->items())->pluck('reqs_id')->unique();
        $req_ids = collect();
        foreach ($reqIds as $req) {
            $req_ids = $req_ids->merge(explode(',', $req));
        }
        $getIssue = DB::table('mbm_store_inventory.st_issue as si')
            ->select(
                DB::raw('GROUP_CONCAT(sid.qty_seg) as qty_seg_issue'),
                DB::raw("CONCAT(CONCAT(CONCAT(sid.order_id, '-', sid.clr_id), '-', IFNULL (sid.item_id, ''), '-', sr.requisition_type)) as ord_clr")
            )
            ->join('mbm_store_inventory.st_requisition as sr', 'si.requisition_id', 'sr.id')
            ->join('mbm_store_inventory.st_issue_details as sid', 'si.id', 'sid.issue_id')
            ->whereIn('si.requisition_id', $req_ids)
            ->groupBy('ord_clr')
            ->get()
            ->keyBy('ord_clr');

        // Transform the results to include additional details
        $results->getCollection()->transform(function ($q) use ($unit, $buyer, $itemCat, $user, $item, $getIssue, $colors) {
            $seg = json_decode('[' . $q->qty_seg_array . ']', true);
            $q->rolls_no = [];
            if(in_array($q->requisition_type, [2,5]) && is_array($seg)){
                $segData = [];
                foreach ($seg as $key => $segItem) {
                    foreach ($segItem as $key => $value) {
                        $segData[$value['roll']] = [
                            'roll' => $value['roll'],
                            'qty' => $value['qty'],
                        ];
                    }
                }
                $q->rolls_no = array_keys($segData);
                $q->requisition_qty = round(collect($segData)->sum('qty'))??0;
            }
            unset($q->qty_seg_array);

            // issue
            $issueSegData = [];
            if(isset($getIssue[$q->order_id.'-'.$q->clr_id.'-'.$q->item_id.'-'.$q->requisition_type])){
                $issueData = $getIssue[$q->order_id.'-'.$q->clr_id.'-'.$q->item_id.'-'.$q->requisition_type];
                $issueExSeg = json_decode('[' . $issueData->qty_seg_issue . ']', true);
                foreach ($issueExSeg as $key => $segItem) {
                    foreach ($segItem as $key => $value) {
                        if(isset($value['roll'])) {
                            $issueSegData[$value['roll']] = [
                                'roll' => $value['roll'],
                                'qty' => $value['remaining_qty'],
                                'issuing_qty' => $value['issuing_qty']??0,
                            ];
                        }
                        // dd($value);
                    }
                }
            }
            if(in_array($q->requisition_type, [2,5])){
                $sumIssuingQty = round(collect($issueSegData)->sum('issuing_qty')) ?? 0;
                // dump($sumIssuingQty);
                $sumQty = round(collect($issueSegData)->sum('qty')) ?? 0;

                $q->issue_qty = ($sumIssuingQty > 0) ? $sumIssuingQty : $sumQty;

                // $q->issue_qty = round(collect($issueSegData)->sum('issuing_qty'))??0;
            }else{
                $q->issue_qty = collect($issueSegData)->count()??0;
            }

            // $q->issue_qty = 100;
            $clrName = $colors[$q->clr_id]->clr_name ?? '';
            $clrAddtName = $colors[$q->clr_id]->clr_addt_name ?? '';
            $q->clr_name = Str::limit($clrAddtName != ''?$clrAddtName:$clrName, 15);
            $q->full_clr_name = $clrName.'/'.$clrAddtName;
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? '';
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname ?? '';
            $q->item_category = $itemCat[$q->item_type]->mcat_name ?? '';
            $q->item_name = $item[$q->item_id]->item_name ?? '';
            $q->approval_name = $user[$q->approve_by] ?? '';
            if($q->issue_qty == 0){
                $q->delivery_status = 0;
            }else{
                $q->delivery_status = 1;
            }
            $q->requisition_category = 'Bulk';
            if ($q->requisition_type == 5) {
                $q->requisition_category = 'Sample';
            }else if ($q->requisition_type == 4) {
                $q->requisition_category = 'FTL/Initial';
            }else if ($q->requisition_type == 3) {
                $q->requisition_category = 'Size Side';
            } else {
                $q->requisition_category = 'Bulk';
            }
            return $q;
        });

        // dd($results->toArray());

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function pendingView($id)
    {
        try {
            $uom = uom_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $buyer = buyer_by_id();
            $unit = unit_by_id();
            $tape_color = tape_color_by_id();

            $requisition = DB::table('mbm_store_inventory.st_requisition as r')
                ->select('r.*', 's.stl_no', 'o.order_code')
                ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
                ->where([['r.id', $id],['r.delivery_status','<>',1]])
                ->first();
            $requisition->buyer_name = $buyer[$requisition->buyer_id]->b_shortname??'';
            $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_name']??'';

            $details = DB::table('mbm_store_inventory.st_requisition_details')
                ->where('requisition_id', $requisition->id)
                ->get();

            $requisition->details = collect($details)->map(function($q)use($item, $color,$uom, $tape_color){
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->color_name = $color[$q->clr_id]->clr_name??'';
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->req_qty = $q->qty;
                // $q->qty = $q->depend_type != 1?$q->qty:0;
                $q->qty = 0;
                $q->qty_inv_seg = (array)[];
                $q->roll_count = 0;
                $q->roll_lock = 0;
                $q->tape_color_name = $q->tape_id != null?$tape_color[$q->tape_id]->tape_color:'';
                return $q;
            });
            return view('store_inventory.issue.pending', compact('requisition'));
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function getRoll(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        try {
            $inv = StInventory::where('roll', $request->roll)->where('remaining_qty', '>', 0)->first();
            if($inv != null){
                $data['type'] = 'success';
                $data['value'] = $inv;
            }else{
                $data['message'] = 'No Quantity Found!';
            }
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function getOrderWithBuyer(Request $request)
    {
        if (!$request->has('buyer_id') && intval($request->buyer_id) == 0) {
            return response()->json(['message' => 'Please provide a buyer.', 'type' => 'error']);
        }

        try {
            $orderLists = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.order_code', 'o.mr_style_stl_id as stl_id', 's.stl_no')
                ->where('o.mr_buyer_b_id', intval($request->buyer_id))
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id');

            if ($request->has('search') && strlen($request->search) > 0) {
                $orderLists = $orderLists->where('o.order_code', 'LIKE', '%'.$request->search.'%');
            }

            $orderLists = $orderLists->limit(intval($request->limit))->get();

            return collect($orderLists)->map(function($order) {
                $order->label = $order->order_code;
                $order->value = $order->order_id;

                return $order;
            });

        } catch (\Exception $e) {
            $data = [];
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }
    }

    public function getPoWithBuyerNOrder(Request $request)
    {
        if (!$request->has('buyer_id') && intval($request->buyer_id) == 0) {
            return response()->json(['message' => 'Please provide a buyer.', 'type' => 'error']);
        }

        try {
            $poLists = DB::table('mr_order_entry')
                ->select('mr_order_entry.order_id', 'mr_order_entry.order_code', 'mr_purchase_order.po_id', 'mr_purchase_order.po_no', 'mr_material_color.clr_name', 'mr_country.cnt_name')
                ->join('mr_purchase_order', 'mr_purchase_order.mr_order_entry_order_id', 'mr_order_entry.order_id')
                ->join('mr_material_color', 'mr_material_color.clr_id', 'mr_purchase_order.clr_id')
                ->join('mr_country', 'mr_country.cnt_id', 'mr_purchase_order.po_delivery_country');

            if ($request->has('order_id') && intval($request->order_id) > 0) {
                $poLists = $poLists->where('mr_order_entry.order_id', intval($request->order_id));
            }

            $poLists = $poLists->where('mr_buyer_b_id', intval($request->buyer_id));

            if ($request->has('search') && strlen($request->search) > 0) {
                $poLists = $poLists->where('mr_purchase_order.po_no', 'LIKE', '%'.$request->search.'%');
            }

            $poLists = $poLists->limit(intval($request->limit))->get();

            return collect($poLists)->map(function($po) {
                $po->label = $po->po_no . '-' . $po->clr_name . '-' . $po->cnt_name;
                $po->value = $po->po_id;

                return $po;
            });

        } catch (\Exception $e) {
            $data = [];
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }
    }

    public function storeIssueJournal($issueId, $issueNo, $value, $request)
    {
        $data['type'] = 'success';
        // dd($value);
        try {
            $default_coa = accountDefaultSettings();
            $getItem = item_by_id();
            $currencies = DB::table('currencies')->pluck('id','currency_name');
            // account journal
            $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->rate;
            $journalInfo = [];
            $journalInfo['item_name'] = $getItem[$value['item_id']]->item_name??null;
            $grn_status = 0;
            if(isset($value['grn_price']) && $value['grn_price'] > 0){
                $grn_status = 1;
                $value['unit_price'] = $value['grn_price'];
            }else{
                $value['unit_price'] = number_format($value['unit_price'] * $exchangeRate, 3, '.', '');
            }
            $journalInfo['price'] = ($value['unit_price']*$value['issue_qty']);
            $debitAccount = $getItem[$value['item_id']]->debit_account??null;
            $debitAccountInfo = $debitAccount!=null?$debitAccount:$default_coa['cutting_acc_id'];
            $debitAcc = coa_info($debitAccountInfo);
            $issueOpr = strtolower($debitAcc->name)??'';
            $journalInfo['debit_account_id'] = $debitAcc->id??'';
            $journalInfo['credit_account_id'] = $getItem[$value['item_id']]->mcat_id == 1? $default_coa['fabrics_acc_id'] : $default_coa['ta_acc_id'];
            $journalInfo['master_id'] = $issueId;
            $journalInfo['details_id'] = $issueId;
            $journalInfo['name'] = 'Issue';
            $journalInfo['des'] = 'Issue To '.$debitAcc->name??'';
            $costCenter = $this->financeService->cost_center_by_unit_dept($request->unit_id, 65); // 65 = production department
            if($costCenter == null){
                $data['type'] = 'error';
                $data['message'] = 'This Unit '.$request->unit_name.' and Department Production cost center not found, Please contract Finance/IT team';
                return $data;
            }
            $costCenterId = $costCenter->id;
            $companyId = $costCenter->company_id??0;
            $journalInfo['cost_centre_id'] = $costCenterId;
            if($grn_status == 1){
                $currencyId = $currencies['BDT']??0;
            }else{
                $currencyId = $currencies['USD']??0;
            }
            // $unit_currency = $grn_status == 1?'BDT - ':'USD - ';
            $unit_currency = 'BDT - ';
            $journalInfo['item_details'] = [
                [
                    'key' => 'Unit',
                    'value' => $request->unit_name
                ],[
                    'key' => 'Buyer',
                    'value' => $request->buyer_name
                ],[
                    'key' => 'Style No',
                    'value' => $request->stl_no
                ],[
                    'key' => 'Order No',
                    'value' => $request->order_code
                ],[
                    'key' => 'PO No',
                    'value' => $request->po_no??''
                ],[
                    'key' => 'Item Category',
                    'value' => $getItem[$value['item_id']]->mcat_id == 1?'Fabric':'Trims & Accessories'
                ],[
                    'key' => 'Item Name',
                    'value' => $journalInfo['item_name']
                ],[
                    'key' => 'Issue No',
                    'value' => $issueNo
                ],[
                    'key' => 'Issue Qty',
                    'value' => $value['issue_qty']
                ],[
                    'key' => 'Unit Price',
                    'value' => $unit_currency.$value['unit_price']
                ],[
                    'key' => 'Exchange rate',
                    'value' => $exchangeRate
                ]
            ];
            // dd($journalInfo);
            /*if($grn_status == 1){
                $total_amount = number_format($journalInfo['price'], 3, '.', '');
            }else{
                $total_amount = number_format($journalInfo['price'] * $exchangeRate, 3, '.', '');
            }*/
            $total_amount = number_format($journalInfo['price'], 3, '.', '');
            $json_details = $journalInfo['item_details'];
            $item_data = [];
            $json_data = (object)[
                'source_point' => $journalInfo['des'],
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => $journalInfo['master_id'],
                'subject_type' => 'mbm_store_inventory.st_issue',
            ];
            array_push($item_data, [
                'cost_centre_id' => $journalInfo['cost_centre_id'],
                'chart_of_account_id' => $journalInfo['debit_account_id'],
                'debit' => $total_amount,
                'credit' => 0,
                'narration' => '',
                'type' => 'mbm_store_inventory.st_issue_details',
                'source' => $journalInfo['details_id'],
            ]);

            array_push($item_data, [
                'cost_centre_id' => $journalInfo['cost_centre_id'],
                'chart_of_account_id' => $journalInfo['credit_account_id'],
                'debit' => 0,
                'credit' => $total_amount,
                'narration' => 'Item :: '.$journalInfo['item_name'],
                'type' => 'mbm_store_inventory.st_issue_details',
                'source' => $journalInfo['details_id']
            ]);

            $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, $companyId, $json_data);
            // update bom costing table
            $bomId = DB::table('cm_pi_details')->where('id', $value['pi_details_id'])->pluck('mr_order_bom_costing_booking_id')->first();
            $u_price = $value['item_per_price']??$value['unit_price'];
            if(isset($value['grn_per_price']) && $value['grn_per_price'] > 0){
                $u_price = $value['grn_per_price'];
            }
            DB::table('mr_order_bom_costing_booking')->where('id', $bomId)->update(['issue_flag' => 1, 'issue_opr'=> $issueOpr, 'issue_price'=>$u_price, 'currency_id'=>$currencyId]);

            $data['message'] = 'Successfully journal created';
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function getIssueNo($unitId, $category=null)
    {
        $date = date('ymd');
        $getIssueNo = DB::table('mbm_store_inventory.st_issue')
            ->where('unit_id', $unitId)
            ->whereDate('created_at', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->pluck('issue_no')
            ->first();
        $no = $category.$date.'-'.$unitId.'0001';
        if($getIssueNo != ''){
            $noExpl = explode('-', $getIssueNo);
            if(isset($noExpl[1])){
                $newNo = (int)$noExpl[1]+1;
                $no = $category.$date.'-'.$newNo;
            }
        }
        return $this->checkIssueNoExists($no);
    }

    public function checkIssueNoExists($isseNo)
    {
        $checkIssueId = DB::table('mbm_store_inventory.st_issue')
            ->where('issue_no', $isseNo)
            ->exists();
        if(!$checkIssueId){
            return $isseNo;
        }else{
            $noExpl = explode('-', $isseNo);
            if(isset($noExpl[1])){
                $newNo = (int)$noExpl[1]+1;
                $isseNo = $noExpl[0].'-'.$newNo;
            }else{
                $isseNo = (int)$isseNo + 1;
            }
            return $this->checkIssueNoExists($isseNo);
        }
    }

    public function ordItems(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $bulkCon = DB::table('order_color_consumption')
                ->where('order_id', $request->order_id)
                ->max('bulk_consumption')??0;

            /*$getStock = DB::table('mbm_store_inventory.st_stocks as s')
                ->leftJoin('mr_purchase_order as po', 's.po_id', 'po.po_id')
                ->selectRaw("s.id, s.item_id, s.stock, s.qty, s.booking_qty, s.clr_id, s.pi_consumption, s.uom_id, s.size_length, s.art_id, s.shade_id, s.po_id,
                s.thread_brand, s.tex_id, s.depends_on, s.tape_id, s.size_id, s.receive_qty, s.order_qty, s.issued_qty, s.issued_stock, s.approved_consumption,
                $bulkCon as bulk_consumption,s.bom_id,po.po_no,s.po_id, (COALESCE(s.qty,0) + COALESCE(s.booking_qty,0) + COALESCE(s.stock,0)) as item_qty")
                ->where([['s.order_id', $request->order_id],['s.unit_id', $request->unit_id],['s.item_type',2]])
                ->get();*/
            $getStock = DB::table('mbm_store_inventory.st_inventory as inv')
                ->selectRaw("
                    inv.id, inv.qty, inv.stock_qty, inv.leftover_qty, inv.remaining_qty, inv.issued_qty,inv.item_id, inv.clr_id, inv.uom_id, inv.po_id, inv.cnt_id, inv.size_id, inv.shade_id, inv.tex_id, inv.thread_brand, inv.bom_id, inv.art_id, 
                        inv.tape_id,inv.size_length,
                    o.order_qty,
                    (COALESCE(inv.remaining_qty,0) + COALESCE(inv.booking_qty,0) + COALESCE(inv.stock_qty,0)) as item_qty,
                    CONCAT_WS(
                        '-',
                        inv.unit_id,
                        inv.order_id,
                        inv.item_id,
                        IFNULL(inv.po_id, 0),
                        IFNULL(inv.cnt_id, 0),
                        IFNULL(inv.clr_id, 0),
                        IFNULL(inv.size_id, 0),
                        IFNULL(inv.tape_id, 0),
                        IFNULL(inv.size_name, 0),
                        IFNULL(inv.size_length, 0),
                        IFNULL(inv.shade_id, 0),
                        IFNULL(inv.tex_id, 0),
                        IFNULL(inv.thread_brand, 0),
                        IFNULL(inv.bom_id, 0),
                        IFNULL(inv.art_id, 0)
                    ) as group_key
                ")
                ->leftJoin('mr_order_entry as o', 'inv.order_id', 'o.order_id')
                ->whereNotNull('inv.acc_code')
                ->where('inv.unit_id', $request->unit_id)
                ->where('inv.order_id', $request->order_id)
                ->where('inv.lock_status', 0)
                ->get();
                // if(isset($request->type) && $request->type != null) {
                //     $queryStock->where('item_type', $request->type);
                // }
            // $getStock = $queryStock->get();
            // dd($getStock);
            // dd($request->order_qty);
            $getPoIds = collect($getStock)->pluck('po_id')->unique()->filter()->values();
            $getCntIds = collect($getStock)->pluck('cnt_id')->unique()->filter()->values();
            $getPo = [];
            $getCountry = [];
            if(count($getPoIds) > 0) {
                $getPo = DB::table('mr_purchase_order')
                    ->select('po_id', 'po_no')
                    ->whereIn('po_id', $getPoIds)
                    ->pluck('po_no', 'po_id');
            }
            if(count($getPoIds) > 0) {
                $getCountry = collect(country_by_id())->whereIn('cnt_id', $getCntIds)->pluck('cnt_name', 'cnt_id');
            }
            $items = item_by_id();
            $colors = material_color_by_id();
            $articles = article_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $thread_brands = thread_brand_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();

            $getItems = collect($getStock)->where('item_qty', '>', 0)->map(function($q)use($items, $colors, $articles, $uoms, $shades, $texs, $tapes, $sizes, $thread_brands, $request, $getPo, $getCountry){
                $q->item_name = $items[$q->item_id]->item_name;
                $q->item_category = $items[$q->item_id]->mcat_id;
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $colors[$q->clr_id]->clr_name??'';
                    $clrAdd = $colors[$q->clr_id]->clr_addt_name??'';
                    $clr_name = '#Color: '.$clr.' | '.$clrAdd;
                }
                $q->po_no = $getPo[$q->po_id]??null;
                $q->cnt_no = $getCountry[$q->cnt_id]??null;
                $q->clr_name = $clr_name;
                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uoms[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->brand_id =  $q->thread_brand;
                $q->art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->shade_name = $q->shade_id !=null?', #Shade: '.$shades[$q->shade_id]->shade_name:'';
                $q->tex_name = $q->tex_id !=null?', #Tex: '.$texs[$q->tex_id]->tex_name:'';
                $q->thread_brand = $q->thread_brand !=null?', #Brand: '.$thread_brands[$q->thread_brand]->name:'';
                $q->tape_name = $q->tape_id !=null?', #Tape: '.$tapes[$q->tape_id]->tape_color:'';
                $q->size_name = $q->size_id !=null?', #Size: '.($sizes[$q->size_id]->mr_product_pallete_name??''):'';
                $q->size_length_size = $q->size_length;
                $q->size_length = $q->size_length !=null?', #Length: '.$q->size_length:'';
                $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->thread_brand.$q->tex_name;
                $q->description = ltrim($q->description, ', #');
                // $q->groupKey = implode('_', [
                //     $q->clr_id, $q->item_id, $q->uom_id, $q->size_id, $q->tape_id,
                //     $q->shade_id, $q->thread_brand, $q->tex_id, $q->po_id, $q->bom_id,$q->size_length_size
                // ]);
                $q->groupKey = $q->id;
                $q->total_require_qty = 0;
                $q->approved_consumption = 0;
                /*if($q->order_qty > 0 && $q->approved_consumption > 0){
                    $q->required_qty = number_format(($q->order_qty*$q->approved_consumption)-($q->issued_qty + $q->issued_stock), 2, '.', '');
                    $q->total_require_qty = number_format($q->order_qty*$q->approved_consumption, 2, '.', '');
                    if($q->required_qty < 0){
                        $q->required_qty = 0;
                    }
                }else{
                    $q->required_qty = 0;
                }*/
                $q->required_qty = 0;
                $q->issue_qty = 0;
                $q->issue_stock = 0;
                $q->issue_booking = 0;
                $q->pi_consumption = 0;
                unset($q->depends_on, $q->clr_name, $q->shade_name, $q->tex_name, $q->tape_name, $q->size_name);
                return $q;
            })->sortBy('item_id')->groupBy('item_id', true)->map(function($q){
                $item = (object)[];
                $item->item_name = $q->first()->item_name;
                $item->item_category = $q->first()->item_category;
                $item->uom_name = $q->first()->uom_name;
                $item->art_name = $q->first()->art_name;
                $item->pi_consumption = $q->first()->pi_consumption;
                $item->approved_consumption = '';
                $item->values = $q->groupBy('id')->map(function($q){
                    $st_item = (object)[];
                    $st_item  = $q->first();
                    $st_item->stock = $q->sum('stock_qty');
                    $st_item->qty = $q->sum('remaining_qty');
                    $st_item->booking_qty = $q->sum('booking_qty');
                    $st_item->receive_qty = $q->sum('qty');
                    $st_item->total_require_qty = $q->sum('total_require_qty');
                    $st_item->issue_booking = null;
                    return $st_item;
                })->sortBy('group_key')->values()->all();
                $item->t_count = $q->count()??1;
                $item->total_qty = $q->sum('qty')??0;
                $item->total_stock = $q->sum('stock')??0;
                $item->total_booking = $q->sum('booking_qty')??0;
                return $item;
            });
            // dd($getItems);
            $data['value'] = $getItems;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getCuttingNSewingFloors()
    {
        $data['floors'] = DB::table('hr_floor as f')
                            ->select(
                                'f.hr_floor_id as value',
                                'f.hr_floor_name as label',
                                'f.hr_floor_unit_id as unit_id',
                                DB::raw("
                                    CASE 
                                        WHEN l.opr_id = 1 THEN 'Cutting'
                                        WHEN l.opr_id = 2 THEN 'Sewing'
                                        ELSE NULL
                                    END as operation
                                ")
                            )
                            ->leftJoin('hr_line as l', function ($join) {
                                $join->on('l.hr_line_floor_id', '=', 'f.hr_floor_id')
                                    ->whereIn('l.opr_id', [1, 2]);
                            })
                            ->whereExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('hr_line as l2')
                                    ->whereColumn('l2.hr_line_floor_id', 'f.hr_floor_id')
                                    ->whereIn('l2.opr_id', [1, 2]);
                            })
                            ->distinct()
                            ->get()
                            ->groupBy(['unit_id', 'operation']);

        $data['floors'][1]['Sewing'][] = (object)[
            'value' => 113,
            'label' => 'Sample',
            'unit_id' => 1,
            'operation' => 'Sewing'
        ];
        
        $data['floors'][2]['Sewing'][] = (object)[
            'value' => 114,
            'label' => 'Sample',
            'unit_id' => 2,
            'operation' => 'Sewing'
        ];
        return $data;
        /*return ['floors' => DB::table('hr_floor as f')
                            ->select(
                                'f.hr_floor_id as value',
                                'f.hr_floor_name as label',
                                'f.hr_floor_unit_id as unit_id',
                                DB::raw("
                                    CASE 
                                        WHEN l.opr_id = 1 THEN 'Cutting'
                                        WHEN l.opr_id = 2 THEN 'Sewing'
                                        ELSE NULL
                                    END as operation
                                ")
                            )
                            ->leftJoin('hr_line as l', function ($join) {
                                $join->on('l.hr_line_floor_id', '=', 'f.hr_floor_id')
                                    ->whereIn('l.opr_id', [1, 2]);
                            })
                            ->whereExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('hr_line as l2')
                                    ->whereColumn('l2.hr_line_floor_id', 'f.hr_floor_id')
                                    ->whereIn('l2.opr_id', [1, 2]);
                            })
                            ->distinct()
                            ->get()
                            ->groupBy(['unit_id', 'operation'])->toArray()];*/

    }

    public function focFabricData(Request $request)
    {
        $data['type'] = 'error';
        try {
            // requisition
            // dd($request->all());
            if(!empty($request->requisition_category) && $request->requisition_category == 1) {
                $getOrdClr = DB::table('mbm_production.cut_plan_po_size as cppz')
                    ->join('mbm_production.cut_plan_master as cpm', 'cppz.cpm_id', '=', 'cpm.id')
                    ->where('cppz.cpm_id', $request->cpm_id)
                    ->where('cpm.unit_id', $request->unit_id)
                    ->groupBy('cppz.order_id', 'cppz.clr_id')
                    ->selectRaw("
                        MAX(cpm.excess_cut_prctg) as excess_cut_prctg,
                        cppz.order_id,
                        cppz.clr_id,
                        CONCAT_WS('-', cppz.order_id, cppz.clr_id) as ord_clr,
                        SUM(COALESCE(cppz.size_qty, 0)) as gmt_qty,
                        SUM(COALESCE(cppz.size_extra_qty, 0)) as extra_gmt_qty
                    ")
                    ->get()
                    ->keyBy('ord_clr');

                if ($getOrdClr->isEmpty()) {
                    return [
                        'type' => 'success',
                        'value' => []
                    ];
                }
                $orderIds = $getOrdClr->pluck('order_id')->filter()->unique()->values()->toArray();
                $clrIds   = $getOrdClr->pluck('clr_id')->filter()->unique()->values()->toArray();
                $poClr    = [];
            } else {
                $orderIds = [$request->order_id];
                $poClr = DB::table('mr_purchase_order')
                    ->where('mr_order_entry_order_id', $request->order_id)
                    ->distinct()
                    ->pluck('clr_id')
                    ->values()
                    ->toArray();
                $clrIds = $poClr;
                $getOrdClr = [];
            }
            
            // order style info
            $getOrd = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.order_code', 'o.order_qty', 'o.order_type', 's.stl_no')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('o.order_id', $orderIds)
                ->get()
                ->keyBy('order_id');

            $requisitions = DB::table('mbm_store_inventory.st_requisition as sr')
                ->join('mbm_store_inventory.st_requisition_details as srd', 'sr.id', '=', 'srd.requisition_id')
                ->whereIn('sr.order_id', $orderIds)
                ->where('sr.unit_id', $request->unit_id)
                ->select('sr.requisition_no', 'srd.qty_seg')
                ->get();
     
            $reqRolls = [];
            foreach ($requisitions as $key => $req) {
                $seg = json_decode('[' . $req->qty_seg . ']', true);
                foreach ($seg as $key => $segItem) {
                    foreach ($segItem as $key => $value) {
                        $reqRolls[$value['roll']] = [
                            'roll' => $value['roll'],
                            'requisition_no' => $req->requisition_no,
                        ];
                    }
                }
            }
            $colors = material_color_by_id();
            // COALESCE(ac.clr_name,gc.clr_name) as clr_name, 
            // COALESCE(ac.clr_addt_name,gc.clr_addt_name,'') as clr_addt_name,
            /*$fabricRolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->leftJoin('mbm_store_inventory.st_inventory as inv','inv.roll', 'fcr.roll_no')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', 'gi.id')
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'fcr.gi_details_id', 'gid.id')
                ->leftJoin('mr_cat_item as i','fcr.item_id','i.id')
                ->leftJoin('mr_cat_item as si','inv.item_id','si.id')
                ->leftJoin('mr_article as a','fcr.art_id','a.id')
                // ->leftJoin('mr_material_color as ac','fcr.aw_clr_id','ac.clr_id')
                // ->leftJoin('mr_material_color as gc','fcr.gi_clr_id','gc.clr_id')
                ->leftJoin('mr_order_entry as o1','fcr.order_id','o1.order_id')
                ->leftJoin('mr_order_entry as o2','fcr.gi_order_id','o2.order_id')
                // ->whereRaw("COALESCE(fcr.order_id,fcr.gi_order_id) = ?",[$request->order_id])
                ->whereIn(DB::raw('COALESCE(fcr.order_id, fcr.gi_order_id)'), $orderIds)
                ->where('fcr.unit_id', $request->unit_id)
                ->selectRaw("fcr.id,gi.package,fcr.shrinkage_group,CASE WHEN fcr.act_width > 0 THEN fcr.act_width ELSE fcr.inv_width END as fab_width,COALESCE(inv.item_id,fcr.item_id) as item_id,
                CASE WHEN fcr.act_yds > 0 THEN fcr.act_yds ELSE fcr.inv_yds END as fab_yds,inv.remaining_qty,inv.qty,inv.id as inv_id,COALESCE(si.item_name,i.item_name) as item_name,COALESCE(si.ref_item,i.ref_item) as ref_item,a.art_name,fcr.art_id,
                CONCAT_WS('-',COALESCE(fcr.order_id,fcr.gi_order_id),COALESCE(inv.item_id,fcr.item_id),COALESCE(inv.clr_id,fcr.aw_clr_id,fcr.gi_clr_id),IFNULL(fcr.art_id,0)) as item_clr,COALESCE(inv.clr_id,fcr.aw_clr_id,fcr.gi_clr_id) as clr_id,
                CONCAT(IFNULL(fcr.shrinkage_group, 0), '-', (CASE WHEN fcr.act_width > 0 THEN fcr.act_width ELSE fcr.inv_width END)) as shrinkage_width,inv.is_shade_approve,
                inv.roll, fcr.shade, FALSE as checked,COALESCE(fcr.order_id,fcr.gi_order_id) as order_id,COALESCE(o1.order_qty,o2.order_qty) as order_qty, o1.order_type,inv.issued_qty,inv.stock_qty,inv.roll_stage,

                gid.cm_pi_details_id,gid.garment_qty,gid.consumption")
                ->get()*/
            $fabricRolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->leftJoin('mbm_store_inventory.st_inventory as inv', 'inv.roll', '=', 'fcr.roll_no')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'fcr.gi_details_id', '=', 'gid.id')
                ->leftJoin('mr_cat_item as i', 'fcr.item_id', '=', 'i.id')
                ->leftJoin('mr_cat_item as si', 'inv.item_id', '=', 'si.id')
                ->leftJoin('mr_article as a', 'fcr.art_id', '=', 'a.id')
                ->when(!empty($request->requisition_for) && $request->requisition_for == 2, function ($query) {
                    return $query->where('fcr.relaxation_status', 2);
                })
                // ->leftJoin('mr_order_entry as o1', 'fcr.order_id', '=', 'o1.order_id')
                // ->leftJoin('mr_order_entry as o2', 'fcr.gi_order_id', '=', 'o2.order_id')
                ->whereIn(DB::raw('COALESCE(fcr.order_id, fcr.gi_order_id)'), $orderIds)
                ->where('fcr.unit_id', $request->unit_id)
                ->selectRaw("
                    fcr.id, fcr.order_id as assign_order_id, fcr.gi_order_id,
                    gi.package,
                    fcr.shrinkage_group,
                    CASE WHEN fcr.act_width > 0 THEN fcr.act_width ELSE fcr.inv_width END as fab_width,
                    COALESCE(inv.item_id, fcr.item_id) as item_id,
                    CASE WHEN fcr.act_yds > 0 THEN fcr.act_yds ELSE fcr.inv_yds END as fab_yds,
                    inv.remaining_qty,
                    inv.qty,
                    inv.id as inv_id,
                    COALESCE(si.item_name, i.item_name) as item_name,
                    COALESCE(si.ref_item, i.ref_item) as ref_item,
                    a.art_name,
                    fcr.art_id,
                    CONCAT_WS(
                        '-',
                        COALESCE(fcr.order_id, fcr.gi_order_id),
                        COALESCE(inv.item_id, fcr.item_id),
                        COALESCE(inv.clr_id, fcr.aw_clr_id, fcr.gi_clr_id),
                        IFNULL(fcr.art_id, 0)
                    ) as item_clr,
                    COALESCE(inv.clr_id, fcr.aw_clr_id, fcr.gi_clr_id) as clr_id,
                    CONCAT(
                        IFNULL(fcr.shrinkage_group, 0),
                        '-',
                        (CASE WHEN fcr.act_width > 0 THEN fcr.act_width ELSE fcr.inv_width END)
                    ) as shrinkage_width,
                    inv.is_shade_approve,
                    inv.roll,
                    fcr.shade,
                    FALSE as checked,
                    COALESCE(fcr.order_id, fcr.gi_order_id) as order_id,
                    inv.issued_qty, inv.stock_qty, inv.roll_stage, 
                    gid.cm_pi_details_id, gid.garment_qty, gid.consumption, 
                    fcr.relaxation_status
                ")
                ->get()
                ->groupBy('item_clr')->map(function($q,$key) use ($reqRolls, $poClr, $colors, $getOrd, $getOrdClr){
                    $data = $q->first();
                    $ord = $getOrd[$data->order_id];
                    $fabric_data = (Object)[];
                    $fabric_data->group_key = $key;
                    $fabric_data->item_id = $data->item_id;
                    $fabric_data->item_name = $data->item_name;
                    $fabric_data->order_code = $ord->order_code;
                    $fabric_data->order_qty = $ord->order_qty;
                    $fabric_data->order_type = $ord->order_type;
                    $fabric_data->stl_no = $ord->stl_no;
                    $fabric_data->ref_item_name = $data->ref_item;
                    $fabric_data->art_id = $data->art_id;
                    $fabric_data->art_name = $data->art_name;
                    $fabric_data->garment_qty = $q->where('garment_qty','>',0)->count() > 0 ? $q->where('garment_qty','>',0)->first()->garment_qty : 0;
                    $fabric_data->cutting_percentage = 0;
                    if(isset($getOrdClr[$data->order_id.'-'.$data->clr_id])) {
                        $fabric_data->garment_qty = $getOrdClr[$data->order_id.'-'.$data->clr_id]->gmt_qty;
                        $fabric_data->cutting_percentage = $getOrdClr[$data->order_id.'-'.$data->clr_id]->excess_cut_prctg;
                    }
                    $fabric_data->consumption = $q->where('consumption','>',0)->count() > 0 ? $q->where('consumption','>',0)->first()->consumption : 0;
                    $fabric_data->uom_id = 6;
                    $fabric_data->uom_name = 'Yds';
                    $fabric_data->clr_id = $data->clr_id;
                    $color = $colors[$fabric_data->clr_id]??null;
                    $colorName = ($color->clr_name??null).($color->clr_addt_name ? ' | '.$color->clr_addt_name : '');
                    $fabric_data->clr_name = $colorName;
                    $fabric_data->description = 'Color-'.$colorName;
                    $fabric_data->required_qty = number_format(($data->garment_qty * $data->consumption) - $q->sum('issued_qty'),2,'.','');;
                    $fabric_data->total_require_qty = number_format($data->garment_qty * $data->consumption,2,'.','');
                    $fabric_data->receive_qty = number_format($q->sum('fab_yds'),2,'.','');
                    $fabric_data->issue_qty = number_format($q->sum('issued_qty'),2,'.','');
                    $fabric_data->stock_qty = number_format($q->where('roll_stage',2)->sum('remaining_qty'),2,'.','');
                    $fabric_data->relaxation_qty = number_format($q->where('relaxation_status',2)->where('remaining_qty', '>', 0)->sum('remaining_qty'),2,'.','');
                    // dd($q, $fabric_data->relaxation_qty);
                    $fabric_data->non_qc_qty = number_format($q->whereNull('inv_id')->sum('fab_yds'),2,'.','');
                    $totalBinQty = $q->whereIn('roll_stage',[1,99])->where('is_shade_approve',1)->where('remaining_qty','>',0)->sum('remaining_qty') ?? 0;
                    $fabric_data->qc_bin_qty = number_format($totalBinQty, 2, '.', '');
                    $shrinkage_data = $q->whereIn('roll_stage',[1,99])->where('is_shade_approve',1)->where('remaining_qty','>',0)->values() ?? [];
                    $fabric_data->qc_non_bin_qty = 0;
                    if($fabric_data->ref_item_name == 'fabric')
                    {
                        $fabric_data->qc_non_bin_qty = number_format($q->where('roll_stage',1)->where('is_shade_approve','<>',1)->sum('remaining_qty'),2,'.','');   
                    }

                    $fabric_data->clr_checking = true;
                    // dd($fabric_data->clr_id, $data->order_type, $poClr);
                    if($fabric_data->ref_item_name == 'fabric' && in_array($fabric_data->order_type, [1,7]) && count($poClr) > 0) {
                        if(!in_array($fabric_data->clr_id, $poClr)) {
                            $fabric_data->clr_checking = false;
                        }
                    }

                    if(count($shrinkage_data) > 0){
                        $shrinkage_width = collect($shrinkage_data)->sortBy('shrinkage_group')->groupBy('shrinkage_width', true)->map(function($s)use($reqRolls){
                            $shadeData = collect($s)->sortBy('shade')->groupBy('shade', true)
                                ->map(function($q, $sk)use($reqRolls){
                                    $shadeCount = $q->count()??0;
                                    $s = (object)[];
                                    $s->total_roll = $shadeCount;
                                    $s->shade_name = $sk;
                                    $s->shade_count = $sk.'('.$shadeCount.') ';
                                    $s->data = collect($q)->map(function($ro)use($reqRolls){
                                        $ro->requisition_no = $reqRolls[$ro->roll]['requisition_no']??null;
                                        return $ro;
                                    })->all()??[];

                                    $s->pcs = 0;
                                    return $s;
                                })->values()->toArray();
                            $shads = null;
                            if(count($shadeData) > 0){
                                $shadeName = array_column($shadeData, 'shade_count');
                                $shads = implode(',', $shadeName);
                            }
                            $package = null;
                            $packageList = array_unique(array_column($s->toArray(), 'package'));
                            if(count($packageList) > 0){
                                $package = implode(',', $packageList);
                            }

                            return [
                                'shrinkage' => $s->first()->shrinkage_group??null,
                                'width' => $s->first()->fab_width??null,
                                'available_qty' => round($s->sum('remaining_qty'), 2)??0,
                                'no_of_roll' => $s->count()??0,
                                'require_garment' => null,
                                'qty' => 0,
                                'pcs' => 0,
                                'shade_info' => $shads,
                                'package' => $package,
                                'data' => collect($s)->sortBy('shade')->map(function ($item)use($reqRolls){
                                    $item->checked = $item->checked ? true : false;
                                    $item->requisition_no = $reqRolls[$item->roll]['requisition_no']??null;
                                    return $item;
                                })->all()??[],
                                'shade_data' => $shadeData,
                                'check' => false
                            ];
                        });
                    }else{
                        $shrinkage_width[] = [
                            'shrinkage' => null,
                            'package' => null,
                            'width' => null,
                            'available_qty' => 0,
                            'qty' => 0,
                            'pcs' => 0,
                            'no_of_roll' => 0,
                            'shade_info' => null,
                            'data' => [],
                            'shade_data' => [],
                            'require_garment' => null
                        ];
                    }
                    $fabric_data->shrinkage_row = count($shrinkage_width) == 0 ? 1 : count($shrinkage_width)+1;
                    $fabric_data->shrinkage_width = $shrinkage_width;
                    return $fabric_data;
                })->values();
            // dd($fabricRolls);
            $data['value'] = $fabricRolls;
            $data['type'] = 'success';
            $statusCode = 200;
        } catch (\Exception $e) {
            $statusCode = 400;
            $data['message'] = $e->getMessage();
        }
        return response()->json($data, $statusCode);
    }

    public function ordShrinkageItems(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $queryStock = DB::table('mbm_store_inventory.st_stocks')
                ->select('id', 'item_id', 'stock', 'qty', 'clr_id', 'pi_consumption', 'uom_id', 'size_length', 'art_id', 'shade_id', 'thread_brand', 'tex_id', 'depends_on', 'tape_id', 'size_id', 'receive_qty', 'order_qty', 'issued_qty', 'issued_stock', 'approved_consumption', DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"))
                ->where('order_id', $request->order_id)
                ->when(isset($request->os_order_id) && $request->os_order_id != null, function ($query) use ($request) {
                    return $query->where('os_order_id', $request->os_order_id);
                });
                if(isset($request->type) && $request->type != null){
                    $queryStock->where('item_type', $request->type);
                }
            $getStock = $queryStock->get();
            // dd($getStock);
            $getItems = collect($getStock)->pluck('item_id')->unique();
            $getInventory = [];
            if(isset($request->type) && $request->type == 1 && count($getItems) > 0){
                $getInventory = DB::table('mbm_store_inventory.st_inventory as inv')
                    ->select('inv.id', 'sif.shrinkage_group', 'gi.package', DB::raw('CASE WHEN sif.act_width > 0 THEN sif.act_width ELSE sif.inv_width END as fab_width'), DB::raw('CASE WHEN sif.act_yds > 0 THEN sif.act_yds ELSE sif.inv_yds END as fab_yds'), 'inv.remaining_qty', 'inv.qty', DB::raw("CONCAT(CONCAT(CONCAT(inv.order_id, '-', inv.item_id), '-', inv.clr_id), '-', IFNULL (sif.art_id, '')) as item_clr"), DB::raw("CONCAT(IFNULL (sif.shrinkage_group, ''), '-', (CASE WHEN sif.act_width > 0 THEN sif.act_width ELSE sif.inv_width END)) as shrinkage_width"), 'inv.roll', 'sif.shade', DB::raw('FALSE as checked'))
                    ->leftJoin('mbm_store_inventory.fabric_color_rolls as sif', 'inv.roll', 'sif.roll_no')
                    ->leftJoin('mbm_store_inventory.gate_in as gi', 'inv.gate_in_id', 'gi.id')
                    ->where('inv.order_id', $request->order_id)
                    ->whereIn('inv.item_id', $getItems)
                    ->where('inv.unit_id', $request->unit_id)
                    ->where('inv.remaining_qty', '>', 0)
                    ->where('inv.is_shade_approve', true)
                    ->get()
                    ->groupBy('item_clr', true);
                    // dd($getInventory);
            }
            // requisition
            $reqQuery = DB::table('mbm_store_inventory.st_requisition as sr')
                ->select('sr.requisition_no', 'srd.qty_seg')
                ->leftJoin('mbm_store_inventory.st_requisition_details as srd', 'sr.id', '=', 'srd.requisition_id')
                ->where('sr.order_id', $request->order_id);

            $requisitions = $reqQuery->get();
            // dd($requisitions);
            $reqRolls = [];
            foreach ($requisitions as $key => $req) {
                $seg = json_decode('[' . $req->qty_seg . ']', true);
                foreach ($seg as $key => $segItem) {
                    foreach ($segItem as $key => $value) {
                        $reqRolls[$value['roll']] = [
                            'roll' => $value['roll'],
                            'requisition_no' => $req->requisition_no,
                        ];
                    }
                }
            }

            // dd($getStock, $getInventory);
            $items = item_by_id();
            $colors = material_color_by_id();
            $articles = article_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();
            // dd($getStock);
            $getItems = collect($getStock)->map(function($q)use($items, $colors, $articles, $uoms, $shades, $texs, $tapes, $sizes, $request, $getInventory, $reqRolls){
                $q->item_name = $items[$q->item_id]->item_name;
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $colors[$q->clr_id]->clr_name??'';
                    $clrAdd = ' | '.$colors[$q->clr_id]->clr_addt_name??'';
                    $clr_name = '#Color-'.$clr.$clrAdd;
                    $clr_name =  rtrim($clr_name, ' | ');
                }
                $q->clr_name = $clr_name;
                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uoms[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->art_name = $q->art_id !=null && (int)$q->art_id > 0 && isset($articles[$q->art_id]) ? $articles[$q->art_id]->art_name:'';
                $q->shade_name = $q->shade_id !=null?', #shade-'.$shades[$q->shade_id]->shade_name:'';
                $q->tex_name = $q->tex_id !=null?', #tex-'.$texs[$q->tex_id]->tex_name:'';
                $q->tape_name = $q->tape_id !=null?', #tape-'.$tapes[$q->tape_id]->tape_color:'';
                $q->size_name = $q->size_id !=null?', #size-'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                $q->size_length_size = $q->size_length;
                $q->size_length = $q->size_length !=null?', #Length-'.$q->size_length:'';
                $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->tex_name;
                $q->description = ltrim($q->description, ', #');
                // $q->order_qty = $q->order_qty > 0?$q->order_qty:$request->order_qty;
                $q->total_require_qty = 0;
                if($q->order_qty > 0 && $q->approved_consumption > 0){
                    $q->required_qty = number_format(($q->order_qty*$q->approved_consumption)-($q->issued_qty + $q->issued_stock), 2, '.', '');
                    $q->total_require_qty = number_format($q->order_qty*$q->approved_consumption, 2, '.', '');
                    if($q->required_qty < 0){
                        $q->required_qty = 0;
                    }
                }else{
                    $q->required_qty = 0;
                }
                $q->issue_qty = 0;
                $q->issue_stock = 0;
                // shrinkage width
                $shrinkage_data = $getInventory[$q->item_clr]??[];
                // $q->roll_data = $shrinkage_data;
                if(count($shrinkage_data) > 0){
                    $shrinkage_width = collect($shrinkage_data)->sortBy('shrinkage_group')->groupBy('shrinkage_width', true)->map(function($s)use($reqRolls){
                        $shadeData = collect($s)->sortBy('shade')->groupBy('shade', true)
                            ->map(function($q, $sk)use($reqRolls){
                                $shadeCount = $q->count()??0;
                                $s = (object)[];
                                $s->total_roll = $shadeCount;
                                $s->shade_name = $sk;
                                $s->shade_count = $sk.'('.$shadeCount.') ';
                                $s->data = collect($q)->map(function($ro)use($reqRolls){
                                    $ro->requisition_no = $reqRolls[$ro->roll]['requisition_no']??null;
                                    return $ro;
                                })->all()??[];

                                $s->pcs = 0;
                                return $s;
                            })->values()->toArray();
                        $shads = null;
                        if(count($shadeData) > 0){
                            $shadeName = array_column($shadeData, 'shade_count');
                            $shads = implode(',', $shadeName);
                        }
                        $package = null;
                        $packageList = array_unique(array_column($s->toArray(), 'package'));
                        if(count($packageList) > 0){
                            $package = implode(',', $packageList);
                        }

                        return [
                            'shrinkage' => $s->first()->shrinkage_group??null,
                            'width' => $s->first()->fab_width??null,
                            'available_qty' => round($s->sum('remaining_qty'), 2)??0,
                            'no_of_roll' => $s->count()??0,
                            'require_garment' => null,
                            'qty' => 0,
                            'pcs' => 0,
                            'shade_info' => $shads,
                            'package' => $package,
                            'data' => collect($s)->sortBy('shade')->map(function ($item)use($reqRolls){
                                $item->checked = $item->checked ? true : false;
                                $item->requisition_no = $reqRolls[$item->roll]['requisition_no']??null;
                                return $item;
                            })->all()??[],
                            'shade_data' => $shadeData,
                            'check' => false
                        ];
                    });
                }else{
                    $shrinkage_width[] = [
                        'shrinkage' => null,
                        'package' => null,
                        'width' => null,
                        'available_qty' => 0,
                        'qty' => 0,
                        'pcs' => 0,
                        'no_of_roll' => 0,
                        'shade_info' => null,
                        'data' => [],
                        'shade_data' => [],
                        'require_garment' => null
                    ];
                }
                $q->shrinkage_row = count($shrinkage_width) == 0?1:count($shrinkage_width)+1;
                $q->shrinkage_width = $shrinkage_width;
                $q->cutting_percentage = 0;
                unset($q->depends_on, $q->clr_name, $q->shade_name, $q->tex_name, $q->tape_name, $q->size_name);
                return $q;
            })->sortBy('item_id')->groupBy('item_id', true)->map(function($q){
                $item = (object)[];
                $item->item_name = $q->first()->item_name;
                $item->uom_name = $q->first()->uom_name;
                $item->art_name = $q->first()->art_name;
                $item->pi_consumption = $q->first()->pi_consumption;
                $item->approved_consumption = '';
                $item->values = $q->sortBy('description');
                $item->t_count = $q->count()??1;
                $item->total_qty = $q->sum('qty')??0;
                $item->total_stock = $q->sum('stock')??0;
                return $item;
            });
           
            $data['value'] = collect($getItems)->toArray();
            // dd($data['value']);
            $data['type'] = 'success';
            $statusCode = 200;
        } catch (\Exception $e) {
            $statusCode = 400;
            $data['message'] = $e->getMessage();
        }

        return response()->json($data, $statusCode);
    }

    public function manualStore(Request $request)
    {
        $data['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'issue_date' => 'required',
            'employee_id' => 'required',
            'ref_order_id' => 'required',
            'floor_id' => 'required',
            'line_id' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        $getItem = item_by_id();
        $getTex = thread_tex_by_id();
        // dd($request->all());
        DB::beginTransaction();
        try {
            $reqFlag = 0;

            $items = collect($request->items)
                ->pluck('values')
                ->flatten(1);

            if ($items->isEmpty()) {
                return ['message' => 'No items selected'];
            }

            $itemType = $items->pluck('item_category')->contains(1) ? 1 : 2;

            // requisition
            if(isset($request->requisition['req_id'])){
                // update requisition
                $requisition = StoreInventoryRequisition::findOrFail($request->requisition['req_id']);
                $reqFlag = 1;
            }else if(isset($request->requisition['requisition_no']) && $request->requisition['requisition_no'] != null){
                // check requisition exists
                $checkRequisition = StoreInventoryRequisition::where('requisition_no', $request->requisition['requisition_no'])->where('unit_id', $request->unit_id)->exists();
                if($checkRequisition){
                    $data['message'] = $request->requisition['requisition_no'].' requisition no already exists, but you can not select it. Please reload the page and requisition search again';
                    return $data;
                }
                $requisition_no = $request->requisition['requisition_no'];
            }else{
                $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
            }

            // $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
            if($reqFlag == 0){
                $requisition = StoreInventoryRequisition::create(collect($request->all())->only(['style_id','order_id','unit_id', 'buyer_id','remarks'])->merge([
                    'requisition_no' => $requisition_no,
                    'requisition_date' => $request->issue_date,
                    'item_type' => $itemType,
                    'requisition_type' => 0,
                    'approve_by' => auth()->user()->id,
                    'created_by' => auth()->user()->id,
                    'status' => 1,
                    'delivery_status' => 1,
                    'requisition_qty' => $request->requisition['requisition_qty'] > 0?$request->requisition['requisition_qty']:($request->total_issue_qty??0)
                ])->all());
            }else{
                if($request->requisition['requisition_qty'] != $requisition->requisition_qty){
                    $requiQty = $request->requisition['requisition_qty']??$requisition->requisition_qty;
                    $requisition->update(['requisition_qty' => $requiQty]);
                }
            }

            // dd($requisition);
            $issueNo = $this->getIssueNo($request->unit_id, 'M');
            // dd($issueNo);
            $issue = collect($request)->only([
                "unit_id", "buyer_id","issue_date","floor_id","line_id","employee_id","department_id", 'ref_order_id'
            ])->merge([
                'issue_no' => $issueNo,
                'requisition_id' => $requisition->id,
                'type' => $itemType,
                'style_no' => $request->stl_no,
                'order_no' => $request->order['order_code'],
                'created_by' => auth()->user()->id
            ])->all();
            // get issue id
            $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);
            // dd($request->items);
            // get issue details
            $inv_details = [];
            $details = [];
            $totalIssueQty = 0;

            $itemsToIssue = $items->filter(function($item) {
                return ((float)$item['issue_qty'] + (float)$item['issue_booking']) > 0;
            });

            // Get unique inventory IDs from filtered items
            $inventoryIds = $itemsToIssue->pluck('id')->unique();

            // Load only relevant inventories
            $inventories = DB::table('mbm_store_inventory.st_inventory')
                ->whereIn('id', $inventoryIds)
                ->get()
                ->keyBy('id');

            foreach ($items as $value) {
                $issueQty =
                    (float)$value['issue_qty'] +
                    (float)$value['issue_booking'];
                if ($issueQty <= 0) {
                    continue;
                }

                // dd($value);
                /*$getInventory = DB::table('mbm_store_inventory.st_inventory')
                    ->where('id',$value['id'])
                    ->first();*/
                $getInventory = $inventories[$value['id']]??null;
                // dd($getInventory);
                if (!$getInventory) {
                    continue;
                }

                if(((float)$getInventory->remaining_qty < (float)$value['issue_qty']) || ((float)$getInventory->booking_qty < (float)$value['issue_booking'])) {
                    DB::rollback();
                    $data['message'] = $value['item_name'].' - '.$issueQty.' stock / inventory qty not found';
                    return $data;
                }

                // -------------------------
                // UPDATE INVENTORY
                // -------------------------
                $remainingQty =
                    (float)$getInventory->remaining_qty -
                    (float)$value['issue_qty'];

                $booking_qty =
                    (float)$getInventory->booking_qty +
                    (float)$value['issue_booking'];

                $issuedQty =
                    max(0,(float)$getInventory->issued_qty + $issueQty);
                // dd($remainingQty);
                DB::table('mbm_store_inventory.st_inventory')
                    ->where('id',$getInventory->id)
                    ->update([
                        'remaining_qty'=>$remainingQty,
                        'booking_qty'=>$booking_qty,
                        'issued_qty'=>$issuedQty,
                        'roll_stage'=> 99,
                        'updated_at'=>now()
                    ]);

                // -------------------------
                // FIND STOCK
                // -------------------------
                $currentStock = DB::table('mbm_store_inventory.st_stocks')
                    ->whereRaw("
                        CONCAT_WS(
                            '-',
                            unit_id,
                            order_id,
                            item_id,
                            IFNULL(po_id,0),
                            IFNULL(cnt_id,0),
                            IFNULL(clr_id,0),
                            IFNULL(size_id,0),
                            IFNULL(tape_id,0),
                            IFNULL(size_name,0),
                            IFNULL(size_length,0),
                            IFNULL(shade_id,0),
                            IFNULL(tex_id,0),
                            IFNULL(thread_brand,0),
                            IFNULL(bom_id,0),
                            IFNULL(art_id,0)
                        ) = ?
                    ",[$value['group_key']])
                    ->first();

                if ($currentStock) {
                    $booking_qty =
                        (float)$currentStock->booking_qty -
                        (float)$value['issue_booking'];
                    $issued_booking =
                        (float)$currentStock->issued_booking +
                        (float)$value['issue_booking'];

                    $inventory_qty =
                        (float)$currentStock->qty -
                        (float)$value['issue_qty'];

                    $issued_qty =
                        (float)$currentStock->issued_qty +
                        (float)$value['issue_qty'];
                    $appConsumption = $value['approved_consumption'] > 0?$value['approved_consumption']:$currentStock->approved_consumption;
                    DB::table('mbm_store_inventory.st_stocks')
                        ->where('id',$currentStock->id)
                        ->update([
                            'booking_qty'=>$booking_qty,
                            'issued_booking'=>$issued_booking,
                            'issued_qty'=>$issued_qty,
                            'approved_consumption'=>$appConsumption,
                            'qty'=>$inventory_qty,
                            'updated_at'=>now()
                        ]);
                    // 
                    $bookingIssueQty = (float)$value['issue_booking'];
                    if($bookingIssueQty > 0)
                    {
                        $stockBookings = StockBooking::selectRaw("id,booking_qty-delivered_qty as remaining_qty,booking_qty,delivered_qty,delivery_status")
                        ->where([['st_stock_id',$currentStock->id],['delivery_status','<>',2]])
                        ->orderBy('id','asc')
                        ->get();
                        if(!$stockBookings->isEmpty())
                        {
                            $stockBookingQty = $bookingIssueQty;
                            foreach ($stockBookings as $key => $stockBooking) {
                                if($stockBookingQty > 0)
                                {
                                    if($stockBooking->remaining_qty > $stockBookingQty)
                                    {
                                        $stockBookingQty = 0;
                                        $stockBooking->delivered_qty += $stockBookingQty;
                                    }else{
                                        $stockBookingQty -= $stockBooking->remaining_qty;
                                        $stockBooking->delivered_qty += $stockBooking->remaining_qty;
                                    }
                                    $stockBooking->delivery_status = $stockBooking->delivered_qty > 0 ? ($stockBooking->delivered_qty >= $stockBooking->booking_qty ? 2 : 1) : 0;
                                    $stockBooking->save();
                                }
                            }
                        }
                    }

                } else {
                    $req = (object)[
                        'order_id' => $getInventory->order_id,
                        'item_id' => $getInventory->item_id,
                        'bom_id' => $getInventory->bom_id
                    ];

                    $this->syncItem($req);
                }

                $piDetailsIds = $getInventory->pi_details_id??null;
                $bookingDetailsIds = $getInventory->booking_details_id??null;
                $singleInv = (array)$getInventory;
                $grn_price = 0;
                $grn_per_price = 0;
                $item_per_price = 0;
                if($piDetailsIds != null){
                    $grnFlag = 0;
                    $grnInfo = DB::table('mbm_store_inventory.gate_in_grn')->select(DB::raw('SUM(amount_bdt) as a'), DB::raw('SUM(qty) as q'))->where('cm_pi_details_id', $piDetailsIds)->groupBy('cm_pi_details_id')->get()->first();

                    // dd($piDetailsIds, $grnInfo, $qty_inv_seg);
                    if(isset($grnInfo->a) && $grnInfo->a > 0 && isset($grnInfo->q) && $grnInfo->q > 0){
                        $grn_price = number_format($grnInfo->a/$grnInfo->q, 3, '.', '');
                        $grnFlag = 1;
                    }
                    if(isset($value['approved_consumption']) && $value['approved_consumption'] > 0){
                        if($grnFlag == 1){
                            $grn_per_price = number_format($grn_price * $value['approved_consumption'], 3, '.', '');
                        }
                        $item_per_price = number_format($singleInv['unit_price'] * $value['approved_consumption'], 3, '.', '');
                    }elseif($value['item_name'] == 'Thread'){
                        // per price calculate
                        $texLength = $getTex[$value['tex_id']]->length??1;
                        $texPcs = (isset($currentStock->pi_consumption) && (int)$currentStock->pi_consumption > 0) ? round($texLength/$currentStock->pi_consumption) : 1;
                        if($grnFlag == 1){
                            $grn_per_price = number_format($grn_price / $texPcs, 3, '.', '');
                        }
                        $item_per_price = number_format($singleInv['unit_price'] / $texPcs, 3, '.', '');
                    }
                }
                if(count($singleInv)){
                    $singleInv['group'] = $singleInv['order_id'].$singleInv['item_id'];
                    $singleInv['issue_qty'] = $issueQty;
                    $singleInv['grn_price'] = $grn_price;
                    $singleInv['grn_per_price'] = $grn_per_price;
                    $singleInv['item_per_price'] = $item_per_price == 0?$singleInv['unit_price']:$item_per_price;
                    $inv_details[] = $singleInv;
                }

                $totalIssueQty += $issueQty;
                $avaQty = (float)$value['remaining_qty'] + (float)$value['stock_qty'] + (float)$value['leftover_qty'] + (float)$value['booking_qty'];
                
                // check requisition details exits
                $checkReqDetails = StoreInventoryRequisitionDetails::checkRequisitionDetails($value, $requisition->id);
                if($checkReqDetails == null){
                    $reqItem = collect($value)->only([
                        "item_id", "uom_id","clr_id", 'art_id', 'size_id','shade_id', 'size_length','brand_id', 'tex_id','tape_id', 'approved_consumption'
                    ])->merge([
                        'requisition_id' => $requisition->id,
                        'qty' => $issueQty,
                        'unit_consumption' => $value['approved_consumption'],
                        'garment_qty' => $request->order['order_qty'],
                        'total_require_qty' => $issueQty,
                        'final_require_qty' => $issueQty,
                        'available_qty' => $avaQty,
                        'created_by' => auth()->user()->id,
                        'stock_id' => $currentStock->id??null
                    ])->all();
                    // dd($reqItem);
                    $req_id = StoreInventoryRequisitionDetails::insertGetId($reqItem);
                }else{
                    $checkReqDetails->update(['qty'=>$checkReqDetails->qty+$issueQty]);
                    $req_id = $checkReqDetails->id;
                }

                // issue update
                $issueDetails = [
                    'stock_id' => $currentStock->id??null,
                    'issue_id' => $issueId,
                    'order_id' => $request->order_id,
                    'item_id' => $value['item_id'],
                    'clr_id' => $value['clr_id']??null,
                    'uom_id' => $value['uom_id'],
                    'qty' => $value['issue_qty'],
                    'booking_qty' => $value['issue_booking'],
                    'req_qty' => $value['required_qty'],
                    'balance_qty' => $remainingQty,
                    'balance_booking' => $booking_qty,
                    'approved_consumption' => $value['approved_consumption'],
                    'order_qty' => $value['order_qty'],
                    'qty_seg' => null,
                    'requisition_details_id' => $req_id,
                    'description' => $value['description']??null
                ];
                $details[] = $issueDetails;
                if($value['issue_qty'] > 0) {
                    
                }
            }
            // dd($details);
            // update total issue qty
            StoreInventoryIssue::where('id', $issueId)->update(['issue_qty' => $totalIssueQty]);

            // unit_name, buyer_name, stl_no, order_code
            $request->unit_name = unit_by_id()[$request->unit_id]['hr_unit_short_name'];
            $request->buyer_name = buyer_by_id()[$request->buyer_id]->b_shortname;
            $request->order_code = $request->order['order_code'];

            // issue details insert
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_issue_details')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // requisition update

            // create journal item wise
            /*$inv_journal = collect($inv_details)->groupBy('group', true);
            foreach ($inv_journal as $key => $invJour) {
                $itemJournal = (object)[];
                $itemJournal = collect($invJour)->where('unit_price', '>', 0)->first()??'';
                if($itemJournal != ''){
                    $itemJournal['issue_qty'] = collect($invJour)->sum('issue_qty')??0;
                    // dd($itemJournal);
                    $journal = $this->storeIssueJournal($issueId, $issueNo, $itemJournal, $request);
                    if($journal['type'] == 'error'){
                        DB::rollback();
                        return $journal;
                    }
                }
            }*/

            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url("/store_inventory/store-issue/$issueId?send=issue");
            $data['message'] = 'Successfully Issue';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function manualStoreOld(Request $request)
    {
        $data['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'issue_date' => 'required',
            'employee_id' => 'required',
            'ref_order_id' => 'required',
            'floor_id' => 'required',
            'line_id' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        $getItem = item_by_id();
        $getTex = thread_tex_by_id();
        // dd($request->all());
        DB::beginTransaction();
        try {
            $reqFlag = 0;
            $itemType = collect($request->items)->pluck('item_category')->countBy()
                ->sortDesc()
                ->keys()
                ->first();
            $itemType = $itemType == 1?1:2;

            // requisition
            if(isset($request->requisition['req_id'])){
                // update requisition
                $requisition = StoreInventoryRequisition::findOrFail($request->requisition['req_id']);
                $reqFlag = 1;
            }else if(isset($request->requisition['requisition_no']) && $request->requisition['requisition_no'] != null){
                // check requisition exists
                $checkRequisition = StoreInventoryRequisition::where('requisition_no', $request->requisition['requisition_no'])->where('unit_id', $request->unit_id)->exists();
                if($checkRequisition){
                    $data['message'] = $request->requisition['requisition_no'].' requisition no already exists, but you can not select it. Please reload the page and requisition search again';
                    return $data;
                }
                $requisition_no = $request->requisition['requisition_no'];
            }else{
                $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
            }

            // $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
            if($reqFlag == 0){
                $requisition = StoreInventoryRequisition::create(collect($request->all())->only(['style_id','order_id','unit_id', 'buyer_id','remarks'])->merge([
                    'requisition_no' => $requisition_no,
                    'requisition_date' => $request->issue_date,
                    'item_type' => $itemType,
                    'requisition_type' => 0,
                    'approve_by' => auth()->user()->id,
                    'created_by' => auth()->user()->id,
                    'status' => 1,
                    'delivery_status' => 1,
                    'requisition_qty' => $request->requisition['requisition_qty']??0
                ])->all());
            }else{
                if($request->requisition['requisition_qty'] != $requisition->requisition_qty){
                    $requiQty = $request->requisition['requisition_qty']??$requisition->requisition_qty;
                    $requisition->update(['requisition_qty' => $requiQty]);
                }
            }
            // dd($requisition);
            //
            $issueNo = $this->getIssueNo($request->unit_id, 'M');
            $issue = collect($request)->only([
                "unit_id", "buyer_id","issue_date","floor_id","line_id","employee_id","department_id", 'ref_order_id'
            ])->merge([
                'issue_no' => 'M'.$issueNo,
                'requisition_id' => $requisition->id,
                'type' => $itemType,
                'style_no' => $request->stl_no,
                'order_no' => $request->order['order_code'],
                'created_by' => auth()->user()->id
            ])->all();
            // get issue id
            $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);
            // get
            // get issue details
            $inv_details = [];
            $details = [];
            $totalIssueQty = 0;
            foreach ($request->items as $items) {
                foreach ($items['values'] as $key => $value) {
                    if($value['issue_qty'] > 0){
                        // dd($value);
                        // re issue/ stock qty inventory not calculate
                        if(!isset($value['qty_inv_seg']) || count($value['qty_inv_seg']) == 0){
                            $getInv = $this->getInventoryRequestWise($value, $request);
                            // dd($getInv);
                            // if($getInv == null){
                            //     DB::rollback();
                            //     $data['message'] = $value['item_name'].' - '.$value['issue_qty'].' stock qty not found';
                            //     return $data;
                            // }
                            $reQty = $value['issue_qty'];
                            $qty_inv_seg = [];
                            foreach ($getInv as $inv) {
                                if($reQty > 0){
                                    $remainQty = 0;
                                    if((float)$inv->remaining_qty >= (float)$reQty){
                                        $remainQty = (float)$inv->remaining_qty - (float)$reQty;
                                        $reQty = 0;
                                        $qty_inv_seg[] = (array)$inv;
                                    }else{
                                        $reQty = (float)$reQty - (float)$inv->remaining_qty;
                                        $remainQty = 0;
                                        $qty_inv_seg[] = (array)$inv;
                                    }
                                    DB::table('mbm_store_inventory.st_inventory')
                                    ->where('id', $inv->id)
                                    ->update(['remaining_qty' => $remainQty, 'roll_stage'=>99]);
                                    if($reQty == 0){
                                        break;
                                    }
                                }
                            }
                        }else{
                            $qty_inv_seg = $value['qty_inv_seg'];
                            foreach ($value['qty_inv_seg'] as $key => $inv) {
                                $stInv = StInventory::findOrFail($inv['id']);
                                $stInv->update(['remaining_qty' => 0, 'roll_stage'=>99]); // remaining 0
                            }
                        }
                        // dd($qty_inv_seg);
                        $inv_segment = $qty_inv_seg;
                        $piDetailsIds = array_column($inv_segment, 'pi_details_id')??[];
                        $singleInv = array_values($inv_segment)[0]??[];
                        $grn_price = 0;
                        $grn_per_price = 0;
                        $item_per_price = 0;
                        if(count($piDetailsIds)>0){
                            $grnFlag = 0;
                            $grnInfo = DB::table('mbm_store_inventory.gate_in_grn')->select(DB::raw('SUM(amount_bdt) as a'), DB::raw('SUM(qty) as q'))->whereIn('cm_pi_details_id', $piDetailsIds)->groupBy('cm_pi_details_id')->get()->first();
                            // dd($piDetailsIds, $grnInfo, $qty_inv_seg);
                            if(isset($grnInfo->a) && $grnInfo->a > 0 && isset($grnInfo->q) && $grnInfo->q > 0){
                                $grn_price = number_format($grnInfo->a/$grnInfo->q, 3, '.', '');
                                $grnFlag = 1;
                            }
                            if(isset($value['approved_consumption']) && $value['approved_consumption'] > 0){
                                if($grnFlag == 1){
                                    $grn_per_price = number_format($grn_price * $value['approved_consumption'], 3, '.', '');
                                }
                                $item_per_price = number_format($singleInv['unit_price'] * $value['approved_consumption'], 3, '.', '');
                            }elseif($value['item_name'] == 'Thread'){
                                // per price calculate
                                $texLength = $getTex[$value['tex_id']]->length??1;
                                $texPcs = (int)$value['pi_consumption'] > 0 ? round($texLength/$value['pi_consumption']) : 1;
                                if($grnFlag == 1){
                                    $grn_per_price = number_format($grn_price / $texPcs, 3, '.', '');
                                }
                                $item_per_price = number_format($singleInv['unit_price'] / $texPcs, 3, '.', '');
                            }
                        }
                        if(count($singleInv)){
                            $singleInv['group'] = $singleInv['order_id'].$singleInv['item_id'];
                            $singleInv['issue_qty'] = $value['issue_qty'];
                            $singleInv['grn_price'] = $grn_price;
                            $singleInv['grn_per_price'] = $grn_per_price;
                            $singleInv['item_per_price'] = $item_per_price == 0?$singleInv['unit_price']:$item_per_price;
                            $inv_details[] = $singleInv;
                        }
                        $issueQty = (float)$value['issue_qty'];
                        $totalIssueQty += $issueQty;
                        $avaQty = (float)$value['qty'] + (float)$value['stock'] + (float)$value['issue_stock'];
                        // dd($value);
                        // requisition details
                        // check requisition details exits
                        $checkReqDetails = StoreInventoryRequisitionDetails::checkRequisitionDetails($value, $requisition->id);
                        $getStock = StStocks::findOrFail($value['id']);
                        if($checkReqDetails == null){
                            $reqItem = collect($value)->only([
                                "item_id", "uom_id","clr_id", 'art_id', 'size_id','shade_id', 'size_length','brand_id', 'tex_id','tape_id', 'approved_consumption'
                            ])->merge([
                                'requisition_id' => $requisition->id,
                                'qty' => $issueQty,
                                'unit_consumption' => $value['approved_consumption'],
                                'garment_qty' => $request->order['order_qty'],
                                'total_require_qty' => $issueQty,
                                'final_require_qty' => $issueQty,
                                'available_qty' => $avaQty,
                                'created_by' => auth()->user()->id,
                                'stock_id' => $getStock->id??null
                            ])->all();
                            // dd($reqItem);
                            $req_id = StoreInventoryRequisitionDetails::insertGetId($reqItem);
                        }else{
                            $checkReqDetails->update(['qty'=>$checkReqDetails->qty+$issueQty]);
                            $req_id = $checkReqDetails->id;
                        }

                        // stock update

                        // dd($getStock);
                        if($getStock != null && (((float)$getStock->qty+(float)$getStock->booking_qty) >= (float)$value['issue_qty'])){
                            $issue_quantity = (float)$value['issue_qty'];
                            if($getStock->booking_qty > 0)
                            {
                                if($issue_quantity >  ($getStock->booking_qty ?? 0))
                                {
                                    $issue_quantity = $issue_quantity - $getStock->booking_qty;
                                    $stockIssueQty = $issue_quantity;
                                    $qty = $getStock->qty - $issue_quantity;
                                    $booking = 0;
                                    $bookingIssueQty = $getStock->booking_qty;
                                }else{
                                    $booking = $getStock->booking_qty -  $issue_quantity;
                                    $bookingIssueQty = $issue_quantity;
                                    $stockIssueQty = 0;
                                    $qty = $getStock->qty;
                                }
                            }else{
                                $qty = $getStock->qty - $issue_quantity;
                                $stockIssueQty = $issue_quantity;
                                $booking = 0;
                                $bookingIssueQty = 0;
                            }

                            // dd($booking,$stockIssueQty,$bookingIssueQty,$qty);
                            // $qty = (float)$getStock->qty - (float)$value['issue_qty'];
                            $stock = $getStock->stock;
                            // $booking = $getStock->booking_qty - $bookingIssueQty;
                            $appConsumption = $value['approved_consumption'] > 0?$value['approved_consumption']:$getStock->approved_consumption;
                            $ordQty = $value['order_qty'] > 0?$value['order_qty']:$getStock->order_qty;
                            $issuedQty = $getStock->issued_qty+$stockIssueQty;
                            // $issuedStock = ($getStock->issued_stock+$value['issue_stock']);
                            $issuedBooking = $getStock->issued_booking+$bookingIssueQty;
                            // dd( [
                            //     'qty' => $qty,
                            //     // 'stock' => $stock,
                            //     'booking_qty' => $booking,
                            //     'order_qty' => $ordQty,
                            //     'approved_consumption' => $appConsumption,
                            //     'issued_qty' => $issuedQty,
                            //     // 'issued_stock' => $issuedStock,
                            //     'issued_booking' => $issuedBooking,
                            // ]);
                            $getStock->update(
                                [
                                    'qty' => $qty,
                                    // 'stock' => $stock,
                                    'booking_qty' => $booking,
                                    'order_qty' => $ordQty,
                                    'approved_consumption' => $appConsumption,
                                    'issued_qty' => $issuedQty,
                                    // 'issued_stock' => $issuedStock,
                                    'issued_booking' => $issuedBooking,
                                ]);
                            if($bookingIssueQty > 0)
                            {
                                $stockBookings = StockBooking::selectRaw("id,booking_qty-delivered_qty as remaining_qty,booking_qty,delivered_qty,delivery_status")
                                ->where([['st_stock_id',$getStock->id],['delivery_status','<>',2]])
                                ->orderBy('id','asc')
                                ->get();
                                if(!$stockBookings->isEmpty())
                                {
                                    $stockBookingQty = $bookingIssueQty;
                                    foreach ($stockBookings as $key => $stockBooking) {
                                        if($stockBookingQty > 0)
                                        {
                                            if($stockBooking->remaining_qty > $stockBookingQty)
                                            {
                                                $stockBookingQty = 0;
                                                $stockBooking->delivered_qty += $stockBookingQty;
                                            }else{
                                                $stockBookingQty -= $stockBooking->remaining_qty;
                                                $stockBooking->delivered_qty += $stockBooking->remaining_qty;
                                            }
                                            $stockBooking->delivery_status = $stockBooking->delivered_qty > 0 ? ($stockBooking->delivered_qty >= $stockBooking->booking_qty ? 2 : 1) : 0;
                                            $stockBooking->save();
                                        }
                                    }
                                }
                            }
                        }else{
                            DB::rollback();
                            $data['message'] = $value['item_name'].' - '.$issueQty.' stock and inventory qty not found';
                            return $data;
                        }
                        // issue update
                        $issueDetails = [
                            'stock_id' => $getStock->id,
                            'issue_id' => $issueId,
                            'order_id' => $request->order_id,
                            'item_id' => $value['item_id'],
                            'clr_id' => $value['clr_id']??null,
                            'uom_id' => $value['uom_id'],
                            'qty' => $issuedQty,
                            // 'stock' => $value['issue_stock'],
                            'booking_qty' => $issuedBooking,
                            'req_qty' => $value['required_qty'],
                            'balance_qty' => $qty,
                            'balance_stock' => $stock,
                            'balance_booking' => $booking,
                            'approved_consumption' => $value['approved_consumption'],
                            'order_qty' => $value['order_qty'],
                            'qty_seg' => json_encode($inv_segment),
                            'requisition_details_id' => $req_id,
                            'description' => $value['description']??null
                        ];
                        $details[] = $issueDetails;
                    }
                }
            }
            // dd($details);
            // update total issue qty
            StoreInventoryIssue::where('id', $issueId)->update(['issue_qty' => $totalIssueQty]);

            // unit_name, buyer_name, stl_no, order_code
            $request->unit_name = unit_by_id()[$request->unit_id]['hr_unit_short_name'];
            $request->buyer_name = buyer_by_id()[$request->buyer_id]->b_shortname;
            $request->order_code = $request->order['order_code'];

            // issue details insert
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_issue_details')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // requisition update

            // create journal item wise
            /*$inv_journal = collect($inv_details)->groupBy('group', true);
            foreach ($inv_journal as $key => $invJour) {
                $itemJournal = (object)[];
                $itemJournal = collect($invJour)->where('unit_price', '>', 0)->first()??'';
                if($itemJournal != ''){
                    $itemJournal['issue_qty'] = collect($invJour)->sum('issue_qty')??0;
                    // dd($itemJournal);
                    $journal = $this->storeIssueJournal($issueId, $issueNo, $itemJournal, $request);
                    if($journal['type'] == 'error'){
                        DB::rollback();
                        return $journal;
                    }
                }
            }*/

            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url("/store_inventory/store-issue/$issueId?send=issue");
            $data['message'] = 'Successfully Issue';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function issueRawMaterial(Request $request)
    {
        $data['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'issue_date' => 'required',
            'employee_id' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        $getItem = item_by_id();
        $getTex = thread_tex_by_id();
        $requisition = $request->requisition;
        $requisitionId = collect($requisition['details'])->pluck('requisition_id')->unique();
        // dd($requisition);
        DB::beginTransaction();
        try {

            $issueNo = $this->getIssueNo($requisition['unit_id'], 'R');
            $user = DB::table('users')->where('id', $requisition['created_by'])->pluck('associate_id')->first()??'';
            $floorId = null;
            $lineId = null;
            $departmentId = null;
            if($user != ''){
                $employee = DB::table('hr_as_basic_info')->select('as_floor_id', 'as_department_id', 'as_line_id')->where('associate_id', $user)->first();
                $floorId = $employee->as_floor_id??null;
                $lineId = $employee->as_line_id??null;
                $departmentId = $employee->as_department_id??null;
            }

            $issue = collect($requisition)->only([
                "unit_id", "buyer_id","employee_id"
            ])->merge([
                'issue_no' => 'R'.$issueNo,
                'requisition_id' => $requisition['id'],
                'type' => $requisition['item_type'] != null?($requisition['item_type']??1):1,
                'style_no' => $requisition['style_no'],
                'order_no' => $requisition['order_code'],
                'issue_date' => $request->issue_date,
                'floor_id' => $floorId,
                'line_id' => $lineId,
                'department_id' => $departmentId,
                'ref_order_id' => $requisition['order_id'],
                'created_by' => auth()->user()->id
            ])->all();

            // get issue id
            $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);
            // get
            // get issue details
            $inv_details = [];
            $details = [];
            $details_roll = [];
            $totalIssueQty = 0;
            $requiredQty = 0;
            foreach ($requisition['details'] as $key => $value) {
                $requiredQty += (float)$value['require_qty']??0;
                if($value['issue_qty'] > 0 || $value['issue_stock'] > 0){

                    $issueQty = (float)$value['issue_qty'] + (float)$value['issue_stock'];
                    $totalIssueQty += $issueQty;
                    $avaQty = (float)$value['qty'] + (float)$value['stock'];

                    // stock update
                    $getStock = StStocks::findOrFail($value['stock_id']);
                    // dd($getStock);
                    if($getStock != null && ((float)$getStock->qty >= (float)$value['issue_qty']) && ((float)$getStock->stock >= (float)$value['issue_stock'])){
                        $qty = (float)$getStock->qty - (float)$value['issue_qty'];
                        $stock = (float)$getStock->stock - (float)$value['issue_stock'];
                        $appConsumption = $value['approved_consumption'] > 0?$value['approved_consumption']:$getStock->approved_consumption;
                        $ordQty = $value['garment_qty'] > 0?$value['garment_qty']:$getStock->order_qty;
                        $issuedQty = ($getStock->issued_qty+$value['issue_qty']);
                        $issuedStock = ($getStock->issued_stock+$value['issue_stock']);
                        $getStock->update(
                            [
                                'qty' => $qty,
                                'stock' => $stock,
                                'order_qty' => $ordQty,
                                'approved_consumption' => $appConsumption,
                                'issued_qty' => $issuedQty,
                                'issued_stock' => $issuedStock,
                            ]);
                    }else{
                        DB::rollback();
                        $data['message'] = $value['item_name'].' - '.$issueQty.' stock and inventory qty not found';
                        return $data;
                    }
                    $rollInfos = [];
                    if($value['issue_qty'] > 0){
                        $rollInfo = (isset($value['inventory_roll']) && count($value['inventory_roll']) > 0)? collect($value['inventory_roll'])->where('checked', true)->toArray():[];
                        if(count($rollInfo) > 0){
                            $rollInfos = array_merge($rollInfos, $rollInfo);
                        }
                    }

                    if($value['issue_stock'] > 0){
                        $rollInfo = (isset($value['stock_roll']) && count($value['stock_roll']) > 0)? collect($value['stock_roll'])->where('checked', true)->toArray():[];
                        if(count($rollInfo) > 0){
                            $rollInfos = array_merge($rollInfos, $rollInfo);
                        }
                    }

                    if(count($rollInfos) > 0){
                        $invIds = collect($rollInfo)->pluck('id')->toArray();
                        DB::table('mbm_store_inventory.st_inventory')->whereIn('id', $invIds)->update(['remaining_qty'=>0, 'roll_stage'=>99]);
                        $seg = json_encode($rollInfos);
                    }else{
                        $seg = null;
                    }
                    // issue update
                    $issueDetails = [
                        'stock_id' => $getStock->id,
                        'issue_id' => $issueId,
                        'order_id' => $requisition['order_id'],
                        'item_id' => $value['item_id'],
                        'clr_id' => $value['clr_id']??null,
                        'uom_id' => $value['uom_id'],
                        'qty' => $value['issue_qty'],
                        'shrinkage' => $value['shrinkage']??null,
                        'width' => $value['width']??null,
                        'shade' => $value['shade']??null,
                        'stock' => $value['issue_stock'],
                        'req_qty' => $value['require_qty'],
                        'balance_qty' => $qty,
                        'balance_stock' => $stock,
                        'approved_consumption' => $value['approved_consumption'],
                        'order_qty' => $value['garment_qty'],
                        'qty_seg' => $seg,
                        'requisition_details_id' => $value['id'],
                        'description' => $value['description']??null
                    ];
                    $detailsId = DB::table('mbm_store_inventory.st_issue_details')->insertGetId($issueDetails);
                    foreach ($rollInfos as $key => $value) {
                        $details_roll[] = [
                            'issue_id' => $issueId,
                            'issue_details_id' => $detailsId,
                            'roll_no' => $value['roll'],
                            'qty' => $value['remaining_qty']??0,
                        ];
                    }
                    // $details[] = $issueDetails;
                }
            }
            // dd($details);
            // update total issue qty
            StoreInventoryIssue::where('id', $issueId)->update(['issue_qty' => $totalIssueQty]);

            // issue details insert
            /*if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_issue_details')->insertOrIgnore(collect($n)->toArray());
                }
            }*/
            // issue details roll insert
            if(count($details_roll) > 0){
                $chunk = collect($details_roll)->chunk(20);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_issue_roll')->insertOrIgnore(collect($n)->toArray());
                }
            }

            $totalIssue = DB::table('mbm_store_inventory.st_issue as s')
                ->select(DB::raw('SUM(sd.stock+sd.qty) as issue_qty'))
                ->leftJoin('mbm_store_inventory.st_issue_details as sd', 's.id', 'sd.issue_id')
                ->whereIn('s.requisition_id', $requisitionId)
                ->groupBy('requisition_id')
                ->pluck('issue_qty')
                ->first()??0;

            if($requisition['requisition_qty'] > $totalIssue){
                $deliveryStatus = 2;
            }elseif($totalIssue >= $requisition['requisition_qty']){
                $deliveryStatus = 1;
            }else{
                $deliveryStatus = 0;
            }
            // requisition update
            DB::table('mbm_store_inventory.st_requisition')->where('id', $requisition['id'])->update([
                'delivery_status'=>$deliveryStatus,
                'issue_qty' => $totalIssue
            ]);

            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url("/store_inventory/store-issue/$issueId?send=issue");
            $data['message'] = 'Successfully Issue';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function searchRequisition(Request $request)
    {
        $getQuery = StoreInventoryRequisition::with('details')
            // ->select('id as req_id', 'requisition_no', 'requisition_qty', 'req_status')
            ->where('unit_id', $request->unit_id)
            ->where('requisition_no', 'like', '%'.$request->s.'%')
            // ->where('req_status', 0)
            ->limit(15)
            ->get(['id', 'requisition_no', 'requisition_qty', 'req_status']);
        // dd($getQuery);
        if(count($getQuery) > 0){
            $reqIds = array_column($getQuery->toArray(), 'id');
            $issue = DB::table('mbm_store_inventory.st_issue as si')
                ->select('requisition_id', 'order_id', 'o.order_code', DB::raw('SUM(issue_qty) as total_issue_qty'), 'order_qty', 'o.mr_style_stl_id as stl_id', 's.stl_no')
                ->leftJoin('mr_order_entry as o', 'si.order_no', 'o.order_code')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('requisition_id', $reqIds)
                ->groupBy('requisition_id')
                ->get()
                ->keyBy('requisition_id');
            $getQuery = collect($getQuery)->map(function($q)use($issue){
                $p = (object)[];
                $p->req_id = $q->id;
                $p->requisition_no = $q->requisition_no;
                $p->requisition_qty = $q->requisition_qty;
                $p->req_status = $q->req_status;
                $p->req_items = array_unique(array_column($q->details->toArray(), 'item_id'))??[];
                $p->req_status = $q->req_status;
                $p->issue_qty = $issue[$p->req_id]->total_issue_qty??0;
                $p->order_no = $issue[$p->req_id]->order_code??'';
                $p->order_id = $issue[$p->req_id]->order_id??'';
                $p->order_qty = $issue[$p->req_id]->order_qty??'';
                $p->stl_id = $issue[$p->req_id]->stl_id??'';
                $p->stl_no = $issue[$p->req_id]->stl_no??'';
                return $p;
            });
        }
        // dd($getQuery);
        return $getQuery;
    }

    public function issueOrdPendingSave(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $ordClrExp = explode('-', $request->ord_clr);
            $os_order_id = $request->os_order_id ?? null;

            if (count($ordClrExp) != 6) {
                return [
                    'type' => 'error',
                    'message' => 'Something wrong, please reload the page and try again'
                ];
            }
            if(empty($request->token) || $request->token == null) {
                return [
                    'type' => 'error',
                    'message' => 'Token mismatch, please reload and try again'
                ];
            }
            $checkIssueToken = DB::table('mbm_store_inventory.st_issue')
                ->where('token_key', $request->token)
                ->where('unit_id', $ordClrExp[0])
                ->lockForUpdate()
                ->exists();

            if ($checkIssueToken) {
                DB::rollBack();
                return ['type' => 'error', 'message' => 'Duplicate issue detected, please reload and try again'];
            }
            $isBulk = in_array((int) $ordClrExp[5], [2, 5]);

            $issueRolls = collect($request->rolls)
                ->whereIn('roll_no', (array) $request->selected_roll_ids)
                ->where('issuing_qty', '>', 0)
                /*->filter(function ($roll) {
                    return (float) data_get($roll, 'issuing_qty', 0) > 0;
                })*/
                ->values();

            if ($issueRolls->isEmpty()) {
                return [
                    'type' => 'error',
                    'message' => 'Issue Quantity can not be 0'
                ];
            }
            // dd($issueRolls);
            $requisitions = DB::table('mbm_store_inventory.st_requisition as sr')
                ->select(
                    'sr.id', 'sr.requisition_no', 'sr.requisition_qty', 'sr.requisition_date', 'sr.status', 'sr.delivery_status', 'sr.requisition_type', 'sr.unit_id', 'sr.buyer_id', 'sr.item_type', 'sr.order_id', 'sr.os_order_id', 'sr.style_id', 'sr.issue_qty as req_issue_qty', 'srd.id as requisition_details_id', 'srd.qty', 'srd.total_issue_qty', 'srd.clr_id', 'srd.art_id', 'srd.uom_id', 'srd.item_id', 'srd.shrinkage', 'srd.width', 'srd.shade', 'srd.approved_consumption',
                    DB::raw("CONCAT_WS('-', srd.shrinkage, srd.width, IFNULL(srd.shade, '')) as shrinkage_width")
                )
                ->leftJoin('mbm_store_inventory.st_requisition_details as srd', 'sr.id', '=', 'srd.requisition_id')
                ->where('sr.delivery_status', '!=', 1)
                ->where('sr.status', 1)
                ->where('sr.unit_id', $ordClrExp[0])
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('sr.os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($ordClrExp) {
                    return $query->where('sr.order_id', $ordClrExp[1]);
                })
                ->where('sr.requisition_type', $ordClrExp[5])
                ->where('srd.clr_id', $ordClrExp[2])
                ->orderBy('sr.id', 'asc')
                ->orderBy('srd.id', 'asc')
                ->lockForUpdate()
                ->get();

            if ($requisitions->isEmpty()) {
                DB::rollBack();
                return [
                    'type' => 'error',
                    'message' => 'No pending requisition found'
                ];
            }

            $firstReq = $requisitions->first();
            $issueShrinkageGroup = $issueRolls->groupBy('shrinkage_width', true);
            $reqShrinkageGroup = $requisitions->groupBy('shrinkage_width', true);

            $employee = DB::table('hr_as_basic_info')
                ->select('as_floor_id', 'as_department_id', 'as_line_id')
                ->where('as_id', $request->employee_id)
                ->first();

            $floorId = $employee->as_floor_id ?? null;
            $lineId = $employee->as_line_id ?? null;
            $departmentId = $employee->as_department_id ?? null;

            $preparedIssueDetails = [];
            $reqDetailUpdateMap = [];
            $affectedReqIds = [];
            $invUpdate = [];

            foreach ($issueShrinkageGroup as $shrinkageWidth => $rollGroup) {
                $reqRows = collect($reqShrinkageGroup->get($shrinkageWidth, []))->values();

                // fallback by same order/os_order + clr_id
                if ($reqRows->isEmpty()) {
                    $reqRows = $requisitions
                        ->where('clr_id', $ordClrExp[2])
                        ->values();
                }

                if ($reqRows->isEmpty()) {
                    DB::rollBack();
                    return [
                        'type' => 'error',
                        'message' => "No requisition found for shrinkage/width or color group: {$shrinkageWidth}/{$ordClrExp[2]}"
                    ];
                }

                $groupRollInfo = [];
                $groupIssuedQty = 0;
                $groupReqRow = null;
                $lastMatchedReqRow = null;
                foreach ($rollGroup as $roll) {
                    $rollIssueQty = (float) data_get($roll, 'issuing_qty', 0);

                    if ($rollIssueQty <= 0) {
                        continue;
                    }

                    $currentIssueValue = $isBulk ? $rollIssueQty : 1;
                    $matchedReqRow = null;
                    $currentOpenReqRow = null;

                    foreach ($reqRows as $reqRow) {
                        $alreadyIssued = (float) $reqRow->total_issue_qty
                            + ($reqDetailUpdateMap[$reqRow->requisition_details_id] ?? 0);

                        $requiredValue = $isBulk ? (float) $reqRow->qty : 1;
                        $pendingValue = $requiredValue - $alreadyIssued;

                        // first open requisition detail
                        if ($pendingValue > 0) {
                            $currentOpenReqRow = $reqRow;
                            $matchedReqRow = $reqRow;
                            $lastMatchedReqRow = $reqRow;
                            
                            break;
                        }
                        /*else {
                            dd($reqRow, $alreadyIssued, $pendingValue, $requiredValue, $roll);
                        }*/
                    }

                    if (!$matchedReqRow && !$lastMatchedReqRow && count($reqRows) == 0) {
                        DB::rollBack();
                        return [
                            'type' => 'error',
                            'message' => $isBulk
                                ? "Roll {$roll['roll_no']} issuing qty {$rollIssueQty} is bigger than current open requisition detail balance"
                                : "Roll {$roll['roll_no']} can not be matched to current open requisition detail"
                        ];
                    }
                    if (!$matchedReqRow) {
                        if($lastMatchedReqRow) {
                            $matchedReqRow = $lastMatchedReqRow;
                        } else {
                            $matchedReqRow = collect($reqRows)->first();
                            $reqDetailUpdateMap[$matchedReqRow->requisition_details_id] = 0;
                        }
                    }

                    // dd($matchedReqRow);
                    $reqDetailUpdateMap[$matchedReqRow->requisition_details_id] = ($reqDetailUpdateMap[$matchedReqRow->requisition_details_id] ?? 0) + $currentIssueValue;

                    $affectedReqIds[$matchedReqRow->id] = $matchedReqRow->id;
                    $groupIssuedQty += $isBulk ? $rollIssueQty : 1;
                    $groupReqRow = $matchedReqRow;
                    $totalIssueQty = $roll['issuing_qty'] + $roll['issued_qty'];
                    if($totalIssueQty > $roll['qty']) {
                        $totalIssueQty = $roll['qty'];
                    }
                    $groupRollInfo[] = [
                        'gate_in_id' => $roll['gi_id'] ?? null,
                        'inventory_id' => $roll['inv_id'] ?? null,
                        'roll' => $roll['roll_no'] ?? null,
                        'sup_roll_no' => $roll['sup_roll_no'] ?? null,
                        'requisition_details_id' => $matchedReqRow->requisition_details_id,
                        'issuing_qty' => $roll['issuing_qty'],
                        'issue_value' => $isBulk ? $rollIssueQty : 1,
                        'remaining_qty' => max(((float) ($roll['remaining_qty'] ?? 0) - $roll['issuing_qty']), 0),
                        'issued_qty' => $totalIssueQty,
                        'qty' => $roll['qty'] ?? 0,
                        'shade' => $roll['shade'] ?? null,
                        'shrinkage_group' => $roll['shrinkage_group'] ?? null,
                        'fab_width' => $roll['width'] ?? null,
                        'roll_stage' => $roll['roll_stage'] ?? null,
                        'package' => $roll['package'] ?? null,
                    ];

                    $invUpdate[] = [
                        'data' => [
                            'remaining_qty' => max(((float) ($roll['remaining_qty'] ?? 0) - $roll['issuing_qty']), 0),
                            'issued_qty' => $totalIssueQty,
                            'roll_stage' => 99,
                        ],
                        'keyval' => $roll['inv_id']
                    ];
                }
                // dd($groupReqRow);
                if ($groupReqRow) {
                    $preparedIssueDetails[] = [
                        'detail' => [
                            'item_id' => $groupReqRow->item_id,
                            'order_id' => $groupReqRow->order_id,
                            'os_order_id' => $groupReqRow->os_order_id,
                            'clr_id' => $groupReqRow->clr_id,
                            'uom_id' => $groupReqRow->uom_id,
                            'shrinkage' => $groupReqRow->shrinkage,
                            'width' => $groupReqRow->width,
                            'shade' => $groupReqRow->shade,
                            'requisition_details_id' => $groupReqRow->requisition_details_id,
                            'approved_consumption' => $groupReqRow->approved_consumption,
                            'description' => null,
                            'req_qty' => $isBulk ? $groupReqRow->qty : 1,
                            'issue_qty' => $groupIssuedQty,
                        ],
                        'rolls' => $groupRollInfo,
                    ];
                }
            }
            // dd($invUpdate);
            if (empty($preparedIssueDetails)) {
                DB::rollBack();
                return [
                    'type' => 'error',
                    'message' => 'No valid issue details generated'
                ];
            }

            if (!empty($invUpdate)) {
                (new QueryExtra)
                    ->table('mbm_store_inventory.st_inventory')
                    ->whereKey('id')
                    ->bulkup($invUpdate);
            }

            $artIds = $issueRolls->pluck('art_id')->filter()->unique()->values();

            $getInv = DB::table('mbm_store_inventory.st_inventory as inv')
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('inv.os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($ordClrExp) {
                    return $query->where('inv.order_id', $ordClrExp[1]);
                })
                ->where('inv.item_id', $ordClrExp[3])
                ->where('inv.clr_id', $ordClrExp[2])
                ->whereIn('inv.art_id', $artIds)
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'inv.gate_in_details_id', 'gid.id')
                ->selectRaw("
                    COALESCE(inv.inp_from_unit_id, inv.unit_id) AS unit_id,
                    inv.order_id, inv.item_id, inv.clr_id, inv.bom_id, inv.art_id, inv.uom_id, gid.consumption, gid.garment_qty, inv.bin_id, inv.os_order_id,
                    SUM(CASE WHEN inv.roll_stage = 1 THEN inv.remaining_qty ELSE 0 END) as inv_qty,
                    SUM(CASE WHEN inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty,
                    SUM(CASE WHEN inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover_qty,
                    SUM(inv.qty) as receive_qty,
                    SUM(inv.issued_qty) as issued_qty,
                    SUM(inv.booking_qty) as booking_qty
                ")
                ->groupBy(
                    DB::raw("COALESCE(inv.inp_from_unit_id, inv.unit_id)"),
                    'inv.order_id',
                    'inv.item_id',
                    'inv.clr_id',
                    'inv.art_id',
                    'inv.os_order_id'
                )
                ->first();

            if (!$getInv) {
                DB::rollBack();
                return [
                    'type' => 'error',
                    'message' => 'Updated inventory summary not found'
                ];
            }

            $orderQty = DB::table('mr_order_entry')
                ->where('order_id', $ordClrExp[1])
                ->value('order_qty') ?? 0;

            $getStock = StStocks::updateOrCreate(
                [
                    'unit_id' => $getInv->unit_id,
                    'os_order_id' => $getInv->os_order_id,
                    'order_id' => $getInv->order_id,
                    'item_id' => $getInv->item_id,
                    'clr_id' => $getInv->clr_id,
                    'art_id' => $getInv->art_id,
                ],
                [
                    'qty' => $getInv->inv_qty,
                    'leftover_qty' => $getInv->leftover_qty,
                    'garment_qty' => $getInv->garment_qty,
                    'pi_consumption' => $getInv->consumption,
                    'uom_id' => $getInv->uom_id,
                    'item_type' => 1,
                    'receive_qty' => $getInv->receive_qty,
                    'issued_qty' => $getInv->issued_qty,
                    'approved_consumption' => (float) $requisitions->avg('approved_consumption'),
                    'order_qty' => $orderQty,
                    'stock' => $getInv->stock_qty,
                    'booking_qty' => $getInv->booking_qty,
                ]
            );

            $issueNo = $this->getIssueNo($firstReq->unit_id, 'R');

            $issue = [
                'issue_no' => $issueNo,
                'type' => 1,
                'unit_id' => $firstReq->unit_id,
                'buyer_id' => $firstReq->buyer_id,
                'requisition_id' => $firstReq->id,
                'style_no' => $request->style_no,
                'os_style_no' => $request->os_style_no,
                'order_no' => $request->order_no,
                'os_order_no' => $request->os_order_no,
                'issue_date' => $request->issue_date,
                'issue_qty' => collect($issueRolls)->sum('issuing_qty'),
                'employee_id' => $request->employee_id,
                'floor_id' => $floorId,
                'line_id' => $lineId,
                'department_id' => $departmentId,
                'ref_order_id' => $firstReq->order_id,
                'os_order_id' => $firstReq->os_order_id,
                'created_by' => auth()->id(),
                'cutting_floor_id' => $request->cutting_floor ?? null,
                'sewing_floor_id' => $request->sewing_floor ?? null,
                'created_at' => now(),
                'updated_at' => now(),
                'token_key' => $request->token
            ];

            $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);

            $issueRollData = [];

            foreach ($preparedIssueDetails as $row) {
                $detail = $row['detail'];
                $rolls = $row['rolls'];
                $issueDetailsId = DB::table('mbm_store_inventory.st_issue_details')->insertGetId([
                    'stock_id' => $getStock->id,
                    'issue_id' => $issueId,
                    'item_id' => $detail['item_id'],
                    'order_id' => $detail['order_id'],
                    'os_order_id' => $detail['os_order_id'],
                    'clr_id' => $detail['clr_id'],
                    'uom_id' => $detail['uom_id'],
                    'shrinkage' => $detail['shrinkage'],
                    'width' => $detail['width'],
                    'shade' => $detail['shade'],
                    'requisition_details_id' => $detail['requisition_details_id'],
                    'approved_consumption' => $detail['approved_consumption'],
                    'description' => $detail['description'],
                    'qty' => $detail['issue_qty'],
                    'stock' => $getInv->stock_qty,
                    'req_qty' => $detail['req_qty'],
                    'balance_qty' => $getInv->inv_qty,
                    'balance_stock' => $getInv->stock_qty,
                    'order_qty' => $orderQty,
                    'qty_seg' => json_encode($rolls)??[],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                foreach ($rolls as $roll) {
                    $issueRollData[] = [
                        'issue_details_id' => $issueDetailsId,
                        'issue_id' => $issueId,
                        'roll_no' => $roll['roll'],
                        'qty' => $roll['issuing_qty'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (!empty($issueRollData)) {
                DB::table('mbm_store_inventory.st_issue_roll')->insert($issueRollData);
            }

            foreach ($reqDetailUpdateMap as $reqDetailId => $issueValue) {
                DB::table('mbm_store_inventory.st_requisition_details')
                    ->where('id', $reqDetailId)
                    ->update([
                        'total_issue_qty' => DB::raw('COALESCE(total_issue_qty, 0) + ' . (float) $issueValue),
                        'updated_at' => now(),
                    ]);
            }

            if (!empty($affectedReqIds)) {
                $doneCondition = $isBulk
                    ? 'COALESCE(total_issue_qty,0) >= qty'
                    : 'COALESCE(total_issue_qty,0) >= 1';

                foreach (array_values($affectedReqIds) as $reqId) {
                    $summary = DB::table('mbm_store_inventory.st_requisition_details')
                        ->where('requisition_id', $reqId)
                        ->selectRaw("
                            COUNT(*) as total_rows,
                            SUM(CASE WHEN {$doneCondition} THEN 1 ELSE 0 END) as done_rows,
                            SUM(COALESCE(total_issue_qty,0)) as total_issue_qty
                        ")
                        ->first();
                    $totalIssueQty = (float) ($summary->total_issue_qty ?? 0);
                    $isClosed = $summary && $summary->total_rows > 0 && $summary->total_rows == $summary->done_rows;
                    DB::table('mbm_store_inventory.st_requisition')
                        ->where('id', $reqId)
                        ->update([
                            'issue_qty' => $totalIssueQty,
                            'delivery_status' => $isClosed ? 1 : ($totalIssueQty > 0 ? 2 : 0),
                            'updated_at' => now(),
                        ]);
                }
            }

            DB::commit();

            return [
                'type' => 'success',
                'message' => 'Issue completed successfully',
                'url' => url("/store_inventory/store-issue"),
            ];

        } catch (\Throwable $e) {
            DB::rollBack();

            return [
                'type' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    public function issueOrdPendingSaveOld(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // index 0=unit, 1=order_id, 2=clr_id, 3=item_id, 4=approval status, 5=requisition type
            $ordClrExp = explode('-', $request->ord_clr);
            $os_order_id = $request->os_order_id??null;
            if(count($ordClrExp) != 6){
                $data['message'] = 'Something wrong, please reload the page and try again';
                return $data;
            }
            $issueRolls = collect($request->rolls)->where('issuing_qty', '>', 0)->whereIn('roll_no', $request->selected_roll_ids);
            // dd($issueRolls);
            if(count($issueRolls) == 0){
                $data['message'] = 'Issue Quantity can not be 0';
                return $data;
            }
            $issueShrinkageGroup = collect($issueRolls)->groupBy('shrinkage_width', true);

            $requisitions = DB::table('mbm_store_inventory.st_requisition as sr')
                ->select('sr.id', 'sr.requisition_no', 'sr.requisition_qty', 'requisition_date',
                'sr.status', 'sr.delivery_status', 'sr.requisition_type', 'srd.id as requisition_details_id',
                 'srd.qty', 'srd.total_issue_qty','sr.unit_id', 'sr.buyer_id', 'sr.item_type', 'sr.order_id','sr.os_order_id',
                  'srd.clr_id', 'srd.art_id', 'srd.uom_id', 'srd.item_id', 'srd.shrinkage', 'srd.width',
                   'srd.shade', 'sr.style_id', 'srd.approved_consumption','sr.issue_qty as req_issue_qty',
                    DB::raw("CONCAT_WS('-', srd.shrinkage, srd.width, IFNULL(srd.shade, '')) as shrinkage_width"),
                )
                ->leftJoin('mbm_store_inventory.st_requisition_details as srd', 'sr.id', '=', 'srd.requisition_id')
                ->where('sr.delivery_status', '!=', 1)
                ->where('sr.unit_id', $ordClrExp[0])
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('sr.os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($ordClrExp) {
                    return $query->where('sr.order_id', $ordClrExp[1]);
                })
                // ->where('sr.order_id', $ordClrExp[1])
                ->where('sr.requisition_type', $ordClrExp[5])
                ->where('srd.clr_id', $ordClrExp[2])
                // ->whereColumn('srd.qty', '>', 'srd.total_issue_qty')
                ->orderBy('sr.id', 'asc')
                ->get();
            $reqArts = collect($requisitions)->pluck('art_id')->unique()->values();
            $reqShrinkageGroup = collect($requisitions)->groupBy('shrinkage_width', true);
            $issueData = [];
            $rollsData = [];
            // dd($reqShrinkageGroup, $issueShrinkageGroup);
            foreach ($issueShrinkageGroup as $issueGrpkey => $issueShrink) {
                // dd(isset($reqShrinkageGroup[$issueGrpkey]), $issueGrpkey, $issueShrink, $reqShrinkageGroup);
                // Check if the requisition group exists in the requisition shrinkage group
                if (isset($reqShrinkageGroup[$issueGrpkey])) {
                    $requisitionData = $reqShrinkageGroup[$issueGrpkey];

                    // Iterate through each row in the requisition data
                    foreach ($requisitionData as $key => $reqRow) {
                        // Initialize variables
                        $tIssueQty = $reqRow->total_issue_qty;
                        $iQty = 0;
                        $rCount = 0;
                        $iRollInfo = [];
                        $totalIssCount = array_key_last($issueShrink->toArray()); // Get the last key index of issueShrink collection
                        // Iterate through each issue roll in the issue group
                        foreach ($issueShrink as $issuekey => $issueRoll) {
                            // dd($issueRoll);
                            if ($issueRoll['issuing_qty'] > 0 && !isset($rollsData[$issueRoll['roll_no']])) {
                                // Add the remaining quantity to total issue quantity
                                $tIssueQty += $issueRoll['issuing_qty'];
                                $iQty += $issueRoll['issuing_qty'];
                                $rCount += 1;

                                // Optional: If $ordClrExp[5] is not equal to 2, adjust $tIssueQty
                                if ($ordClrExp[5] != 2) {
                                    $tIssueQty = $rCount; // Adjust total issue quantity based on count
                                    if($rCount > $reqRow->qty){
                                        $data['message'] = 'SG#'.$issueRoll['shrinkage_group'].'-W#'.$issueRoll['width'].'-Shade#'.$issueRoll['shade'].' approval qty exists, approve qty '.$reqRow->qty;
                                        return $data;
                                    }
                                }
                                // dd($issueRoll);

                                // Prepare roll information
                                $rData = [
                                    'gate_in_id' => $issueRoll['gi_id'],
                                    'id' => $issueRoll['inv_id'],
                                    'roll' => $issueRoll['roll_no'],
                                    'remaining_qty' => $issueRoll['remaining_qty'] - $issueRoll['issuing_qty'],
                                    'issuing_qty' => $issueRoll['issuing_qty'],
                                    'issued_qty' => $issueRoll['issued_qty'],
                                    'qty' => $issueRoll['qty'],
                                    'shade' => $issueRoll['shade'],
                                    'shrinkage_group' => $issueRoll['shrinkage_group'],
                                    'fab_width' => $issueRoll['width'],
                                    'roll_stage' => $issueRoll['roll_stage'],
                                    'package' => $issueRoll['package'],
                                ];
                                // dd($rData);

                                // Add roll data to rollsData
                                $iRollInfo[] = $rData;
                                $rData['total_roll_count'] = $rCount;
                                $rData['stock_key'] = $reqRow->unit_id . '-' . $reqRow->order_id . '-' . $issueRoll['clr_id'] . '-' . $issueRoll['art_id'];

                                // Add to roll data array
                                $rollsData[$issueRoll['roll_no']] = $rData;

                                // Update the collection's remaining_qty to 0 using map
                                $issueShrink = $issueShrink->map(function ($item, $ikey) use ($issuekey) {
                                    if ($ikey === $issuekey) {
                                        $item['remaining_qty'] = 0;
                                    }
                                    return $item;
                                });
                            }
                        }
                        if(count($iRollInfo) == 0){
                            continue;
                        }

                        // Check if total issue quantity meets the condition and add to issueData
                        if ($reqRow->qty >= $tIssueQty || $totalIssCount == $issuekey) {
                            $issueData[] = [
                                'unit_id' => $reqRow->unit_id,
                                'buyer_id' => $reqRow->buyer_id,
                                'item_type' => $reqRow->item_type,
                                'item_id' => $reqRow->item_id,
                                'order_id' => $reqRow->order_id,
                                'os_order_id' => $reqRow->os_order_id,
                                'clr_id' => $reqRow->clr_id,
                                'uom_id' => $reqRow->uom_id,
                                'art_id' => $reqRow->art_id,
                                'shrinkage' => $reqRow->shrinkage,
                                'width' => $reqRow->width,
                                'shade' => $reqRow->shade,
                                'requisition_id' => $reqRow->id,
                                'requisition_details_id' => $reqRow->requisition_details_id,
                                'approved_consumption' => $reqRow->approved_consumption,
                                'requisition_qty' => $reqRow->requisition_qty,
                                'total_issue_qty' => $tIssueQty,
                                'total_req_qty' => $reqRow->qty,
                                'issue_qty' => $iQty,
                                'req_issue_qty' => $reqRow->req_issue_qty,
                                'total_roll_count' => $rCount,
                                'qty_seg' => $iRollInfo ?? [],
                            ];
                        }
                    }
                }
            }
            // dd($issueData);
            if(count($issueData) == 0){
                $data['message'] = 'Issue data not found';
                return $data;
            }
            // check validator
            // ---

            $updateReqDetails = [];
            $details_roll = [];
            $issueGroup = collect($issueData)->groupBy('requisition_id', true);
            if(count($reqArts) > 0) {
                $artIds = $reqArts;
            } else {
                $artIds = collect($issueData)->pluck('art_id')->unique()->values();
            }
            
            $employee = DB::table('hr_as_basic_info')->select('as_floor_id', 'as_department_id', 'as_line_id')->where('as_id', $request->employee_id)->first();
            $floorId = $employee->as_floor_id??null;
            $lineId = $employee->as_line_id??null;
            $departmentId = $employee->as_department_id??null;
            // get stock id
            $getStock = collect(DB::table('mbm_store_inventory.st_stocks')
                ->select('id', 'qty', 'stock', 'leftover_qty', 'garment_qty')
                ->where('unit_id', $ordClrExp[0])
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($ordClrExp) {
                    return $query->where('order_id', $ordClrExp[1]);
                })
                // ->where('order_id', $ordClrExp[1])
                ->where('item_id', $ordClrExp[3])
                ->where('clr_id', $ordClrExp[2])
                // ->where('art_id', $artId)
                ->whereIn('art_id', $artIds)
                ->first())??null;
            // dd($getStock);
            if($getStock == null){
                $data['message'] = 'Stock Data not found';
                return $data;
            }
            $issueDe = [];
            $masterIssueQty = 0;
            // dd($issueGroup);
            foreach ($issueGroup as $key => $req_details) {
                $requisition = $req_details->first();
                $issueNo = $this->getIssueNo($requisition['unit_id'], 'R');
                $issue = collect($requisition)->only([
                    "unit_id", "buyer_id", "requisition_id"
                ])->merge([
                    'issue_no' => 'R'.$issueNo,
                    'type' => 1,
                    'style_no' => $request->style_no,
                    'os_style_no' => $request->os_style_no,
                    'style_no' => $request->style_no,
                    'order_no' => $request->order_no,
                    'os_order_no' => $request->os_order_no,
                    'issue_date' => $request->issue_date,
                    'employee_id' => $request->employee_id,
                    'floor_id' => $floorId,
                    'line_id' => $lineId,
                    'department_id' => $departmentId,
                    'ref_order_id' => $requisition['order_id'],
                    'os_order_id' => $requisition['os_order_id'],
                    'created_by' => auth()->user()->id,
                    'cutting_floor_id' => $request->cutting_floor ?? null,
                    'sewing_floor_id' => $request->sewing_floor ?? null,
                ])->all();
                // get issue id
                $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);

                $totalIssueQty = 0;
                $totalReqQty = 0;
                $issueTotalQty = 0;
                // $req_details = collect($req_details)->whereNotNull('approved_consumption');
                foreach ($req_details as $dkey => $value) {
                    if($value['issue_qty'] > 0){
                        // stage wise group
                        $rollStageWise = collect($value['qty_seg'])->groupBy('roll_stage')->map(function($q){
                            return $q->sum('qty');
                        });

                        $totalIssueQty += $value['total_issue_qty'];
                        $masterIssueQty += $value['total_issue_qty'];
                        $totalReqQty += $value['total_req_qty'];
                        $issueTotalQty += $value['issue_qty']; 
                        $qty = max(($getStock['qty']??0) - ($rollStageWise[1]??0),0);
                        $stock = max(($getStock['stock']??0) - ($rollStageWise[2]??0),0);
                        $getStock['qty'] = $qty;
                        $getStock['stock'] = $stock;
                        // issue update
                        $issueDetails = [
                            'stock_id' => $getStock['id'],
                            'issue_id' => $issueId,
                            'order_id' => $value['order_id'],
                            'os_order_id' => $value['os_order_id'],
                            'item_id' => $value['item_id'],
                            'clr_id' => $value['clr_id']??null,
                            'uom_id' => $value['uom_id'],
                            'qty' => ($rollStageWise[1]??0),
                            'shrinkage' => $value['shrinkage']??null,
                            'width' => $value['width']??null,
                            'shade' => $value['shade']??null,
                            'stock' => ($rollStageWise[2]??0),
                            'req_qty' => $value['total_req_qty'],
                            'balance_qty' => $qty,
                            'balance_stock' => $stock,
                            'approved_consumption' => $value['approved_consumption']??0,
                            'order_qty' => $getStock['garment_qty'],
                            'qty_seg' => json_encode($value['qty_seg'])??[],
                            'requisition_details_id' => $value['requisition_details_id'],
                            'description' => null
                        ];
                        $issueDe[] = $issueDetails;
                        $updateReqDetails[] = [
                            'data' => [
                                'total_issue_qty' => $value['total_issue_qty']
                            ],
                            'keyval' => $value['requisition_details_id']
                        ];

                        $detailsId = DB::table('mbm_store_inventory.st_issue_details')->insertGetId($issueDetails);
                        foreach ($value['qty_seg'] as $key => $rollS) {
                            $details_roll[$rollS['roll']] = [
                                'issue_id' => $issueId,
                                'issue_details_id' => $detailsId,
                                'roll_no' => $rollS['roll'],
                                'qty' => $rollS['issuing_qty'],
                            ];
                        }
                    }
                }

                // update total issue qty
                StoreInventoryIssue::where('id', $issueId)->update(['issue_qty' => $issueTotalQty]);

                // update requisition
                $reqTotalQty = $requisition['req_issue_qty'] + $totalIssueQty;

                $deliveryStatus = 2;
                if($reqTotalQty >= $requisition['requisition_qty']){
                   $deliveryStatus = 1;
                }

                DB::table('mbm_store_inventory.st_requisition')->where('id', $value['requisition_id'])->update(['issue_qty'=>$totalIssueQty, 'delivery_status' => $deliveryStatus]);
            }
            // dd($issueDe, $details_roll);
            // update requisition details
            $chunkedReqDetails = array_chunk($updateReqDetails, 100);
            foreach ($chunkedReqDetails as $key => $updateReDe) {
                if(count($updateReDe) > 0){
                    (new QueryExtra)
                    ->table('mbm_store_inventory.st_requisition_details')
                    ->whereKey('id')
                    ->bulkup($updateReDe);
                }
            }
            // roll data group unit, order, clr, art
            $stockKeys = collect($rollsData)->pluck('stock_key')->unique()->values();
            $stockData = DB::table('mbm_store_inventory.st_stocks')
                ->select('id', 'qty', 'stock', 'leftover_qty', 'issued_qty', 'issued_stock',
                    DB::raw("CONCAT_WS('-', unit_id, order_id, clr_id, art_id) as stock_keys")
                )
                ->whereIn(DB::raw("CONCAT_WS('-', unit_id, order_id, clr_id, art_id)"), $stockKeys)
                ->where('qty', '>', 0)
                ->get()
                ->keyBy('stock_keys');
            $groupRoll = collect($rollsData)->groupBy('stock_key', true);
            $rollsNo = collect($rollsData)->pluck('roll')->unique()->values();
            foreach ($groupRoll as $key => $gpRoll) {
                $stData = $stockData[$key]??null;
                $rollStageWise = collect($gpRoll)->groupBy('roll_stage')->map(function($q){
                    // dd($q->keyBy('roll')->values());
                    return $q->keyBy('roll')->values()->sum('issuing_qty');
                });
                // dd($rollStageWise);
                if($stData != null){
                    DB::table('mbm_store_inventory.st_stocks')->where('id', $stData->id)
                        ->update([
                            'qty' => $stData->qty - ($rollStageWise[1]??0),
                            'stock' => $stData->stock - ($rollStageWise[2]??0),
                            'leftover_qty' => $stData->leftover_qty - ($rollStageWise[3]??0),
                            'issued_qty' => $stData->issued_qty + ($rollStageWise[1]??0),
                            'issued_stock' => $stData->issued_stock + ($rollStageWise[2]??0),
                        ]);
                }else{
                    DB::rollback();
                    $data['message'] = 'Issue Stock not match data';
                    return $data;
                }
            }

            // dd($rollsData);
            foreach($rollsData as $roll) {
                $invRoll = StInventory::findOrFail($roll['id']);
                if($invRoll->roll_stage == 1 || $invRoll->remaining_qty > 0) {
                    $invRoll->remaining_qty = $roll['remaining_qty'];
                    $invRoll->issued_qty = $invRoll->issued_qty + $roll['issuing_qty'];
                    $invRoll->roll_stage = 99;
                    $invRoll->save();
                }else {
                    DB::rollback();
                    $data['message'] = $invRoll->roll.' this roll already issued, please reload the page and try again!';
                    return $data;
                }
                // dd($invRoll);
            }
            // inventory update
            // DB::table('mbm_store_inventory.st_inventory')
            //     ->whereIn('roll', $rollsNo)
            //     ->update(['remaining_qty'=>0]);
            // re check and update requisition delivery status
            $totalIssueQty = $request->total_issue_qty+$masterIssueQty;
            // if($totalIssueQty >= $request->total_req_qty){
            //     $reqIds = collect($requisitions)->pluck('requisition_id')->unique()->values();
            //     DB::table('mbm_store_inventory.st_requisition')
            //         ->whereIn('id', $reqIds)
            //         ->update(['delivery_status'=>1]);

            // }
            // insert issue details
            if(count($details_roll) > 0){
                $chunk = collect($details_roll)->values()->chunk(20);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_issue_roll')->insertOrIgnore(collect($n)->toArray());
                }
            }
            
            $data["url"] = url("/store_inventory/store-issue");
            $data["type"] = "success";
            $data["message"] = "Data Saved Successfully";
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function syncItem($request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // check item and bom
            $getBom = DB::table('mr_order_bom_costing_booking')
                ->select('id', 'mr_cat_item_id', 'order_id')
                ->where('order_id', $request->order_id)
                ->where('mr_cat_item_id', $request->item_id)
                ->get();
            if(empty($getBom) || count($getBom) == 0) {
                $data['message'] = 'Order Costing item not found!';
                return $data;
            }
            $getItemCat = DB::table('mr_cat_item')
                ->where('id', $request->item_id)
                ->pluck('mcat_id')
                ->first();
            $getBomIds = collect($getBom)->pluck('id')->unique()->values()->toArray();
            if((int)$request->bom_id > 0) {
                if(!in_array($request->bom_id, $getBomIds)) {
                    $data['message'] = 'Order Costing item BOM ID not found!';
                    return $data;
                }
            }else {
                $request->bom_id = $getBomIds[0];
            }
            // dd($request->bom_id);
            $stockInsert = [];
            $stockUpdate = [];

            // update bom id st_inventory and fabric_color_roll
            if($getItemCat == 1) {
                // fabric
                DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->where('order_id', $request->order_id)
                    ->where('item_id', $request->item_id)
                    ->where(function ($q) {
                        $q->whereNull('assign_bom_id')
                          ->orWhere('assign_bom_id', 0);
                                })
                    ->update(['assign_bom_id'=>$request->bom_id]);
            }
            // st inventory
            DB::table('mbm_store_inventory.st_inventory')
                ->where('order_id', $request->order_id)
                ->where('item_id', $request->item_id)
                ->where(function ($q) {
                    $q->whereNull('bom_id')
                      ->orWhere('bom_id', 0);
                })
                ->update(['bom_id'=>$request->bom_id]);
            
            // check item category
            
            // accessories
            $itemCategory = 2;
            
            $getInv = DB::table('mbm_store_inventory.st_inventory as inv')
                ->where('inv.order_id', $request->order_id)
                ->where('inv.item_id', $request->item_id)
                ->selectRaw("
                    inv.unit_id, inv.order_id, inv.item_id, inv.clr_id, inv.bom_id, inv.art_id, inv.uom_id, gid.consumption, inv.bin_id, inv.po_id, inv.cnt_id,inv.size_id, inv.tape_id, inv.size_name, inv.size_length, inv.shade_id, inv.tex_id, inv.thread_brand, 

                    SUM(CASE WHEN inv.roll_stage = 1 THEN inv.remaining_qty ELSE 0 END) as inv_qty,
                    SUM(CASE WHEN inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty,
                    SUM(CASE WHEN inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover_qty,

                    SUM(inv.qty) as receive_qty,
                    SUM(inv.issued_qty) as issued_qty,
                    SUM(inv.booking_qty) as booking_qty,

                    CONCAT_WS(
                        '-',
                        inv.unit_id,
                        inv.order_id,
                        inv.item_id,
                        IFNULL(inv.po_id, 0),
                        IFNULL(inv.cnt_id, 0),
                        IFNULL(inv.clr_id, 0),
                        IFNULL(inv.size_id, 0),
                        IFNULL(inv.tape_id, 0),
                        IFNULL(inv.size_name, 0),
                        IFNULL(inv.size_length, 0),
                        IFNULL(inv.shade_id, 0),
                        IFNULL(inv.tex_id, 0),
                        IFNULL(inv.thread_brand, 0),
                        IFNULL(inv.bom_id, 0),
                        IFNULL(inv.art_id, 0)
                    ) as group_key
                ")
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'inv.gate_in_details_id', 'gid.id')
                ->groupBy(
                    'inv.unit_id',
                    'inv.order_id',
                    'inv.item_id',
                    'inv.po_id',
                    'inv.cnt_id',
                    'inv.clr_id',
                    'inv.size_id',
                    'inv.tape_id',
                    'inv.size_name',
                    'inv.size_length',
                    'inv.shade_id',
                    'inv.tex_id',
                    'inv.thread_brand',
                    'inv.bom_id',
                    'inv.art_id'
                )

                ->get();
            if(count($getInv) > 0) {
                // get order qty and clr qty
                $orderQty = DB::table('mr_order_entry')
                    ->where('order_id', $request->order_id)
                    ->pluck('order_qty')
                    ->first()??0;

                $clrQty = DB::table('mr_purchase_order')
                    ->select('mr_order_entry_order_id', DB::raw("SUM(po_qty) as total_qty"), 'clr_id')
                    ->where('mr_order_entry_order_id', $request->order_id)
                    ->groupBy('clr_id')
                    ->pluck('total_qty', 'clr_id');

                // get stock and update
                $stQuery = DB::table('mbm_store_inventory.st_stocks')
                    ->where('order_id', $request->order_id)
                    ->select(
                        'id', 'qty', 'receive_qty', 'garment_qty', 'order_qty',
                        DB::raw("CONCAT_WS(
                            '-',
                            unit_id,
                            order_id,
                            item_id,
                            IFNULL(po_id, 0),
                            IFNULL(cnt_id, 0),
                            IFNULL(clr_id, 0),
                            IFNULL(size_id, 0),
                            IFNULL(tape_id, 0),
                            IFNULL(size_name, 0),
                            IFNULL(size_length, 0),
                            IFNULL(shade_id, 0),
                            IFNULL(tex_id, 0),
                            IFNULL(thread_brand, 0),
                            IFNULL(bom_id, 0),
                            IFNULL(art_id, 0)
                        ) as group_key")
                    )
                    ->get()
                    ->keyBy('group_key');
                // update if exists stock found 
                DB::table('mbm_store_inventory.st_stocks')
                    ->where('order_id', $request->order_id)
                    ->where('item_id', $request->item_id)
                    ->update([
                        'receive_qty' => 0,
                        'issued_qty' => 0,
                        'qty' => 0,
                        'stock' => 0,
                        'booking_qty' => 0,
                        'leftover_qty' => 0,
                    ]);
                
                $userId = auth()->user()->id;

                foreach ($getInv as $inv) {

                    // Normalize object → array
                    $inv = (array) $inv;

                    $groupKey = $inv['group_key'];
                    $st = [
                        'order_id'       => $inv['order_id'],
                        'item_id'        => $inv['item_id'],
                        'clr_id'         => $inv['clr_id'],
                        'art_id'         => $inv['art_id'] ?? null,
                        'garment_qty'    => $orderQty,
                        'order_qty'      => $clrQty[$inv['clr_id']] ?? $orderQty,
                        'bom_id'         => $inv['bom_id'],
                        'pi_consumption' => $inv['consumption'],
                        'uom_id'         => $inv['uom_id'],
                        'bin_id'         => $inv['bin_id'],
                        'unit_id'        => $inv['unit_id'],
                        'item_type'      => 1,
                        'created_by'     => $userId,
                        'po_id'          => $inv['po_id']??null,
                        'cnt_id'         => $inv['cnt_id']??null,
                        'size_id'        => $inv['size_id']??null,
                        'tape_id'        => $inv['tape_id']??null,
                        'size_name'      => $inv['size_name']??null,
                        'size_length'    => $inv['size_length']??null,
                        'shade_id'       => $inv['shade_id']??null,
                        'tex_id'         => $inv['tex_id']??null,
                        'thread_brand'   => $inv['thread_brand']??null,

                        // quantities (safe defaults)
                        'qty'            => $inv['inv_qty'] ?? 0,
                        'leftover_qty'   => $inv['leftover_qty'] ?? 0,
                        'receive_qty'    => $inv['receive_qty'] ?? 0,
                        'issued_qty'     => $inv['issued_qty'] ?? 0,
                        'stock'          => $inv['stock_qty'] ?? 0,
                        'booking_qty'    => $inv['booking_qty'] ?? 0,
                    ];

                    // Existing stock row
                    if (!empty($stQuery[$groupKey])) {

                        $stockUpdate[] = [
                            'keyval' => $stQuery[$groupKey]->id,
                            'data'   => [
                                'garment_qty'  => $st['garment_qty'],
                                'order_qty'    => $st['order_qty'],
                                'qty'          => $st['qty'],
                                'receive_qty'  => $st['receive_qty'],
                                'leftover_qty' => $st['leftover_qty'],
                                'issued_qty'   => $st['issued_qty'],
                                'stock'        => $st['stock'],
                                'booking_qty'  => $st['booking_qty'],
                                'bom_id'       => $st['bom_id'],
                                'bin_id'       => $st['bin_id'],
                                'updated_by'   => $userId,
                                'updated_at'   => now(),
                            ]
                        ];

                    } else {
                        $stockInsert[] = $st;
                    }
                }

            }
            // dd($stockUpdate, $stockInsert);
            // insert
            if(count($stockInsert) > 0) {
                DB::table('mbm_store_inventory.st_stocks')->insert($stockInsert);
            }

            if(count($stockUpdate) > 0){
                (new QueryExtra)
                ->table('mbm_store_inventory.st_stocks')
                ->whereKey('id')
                ->bulkup($stockUpdate);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully sync order item';

        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
}
