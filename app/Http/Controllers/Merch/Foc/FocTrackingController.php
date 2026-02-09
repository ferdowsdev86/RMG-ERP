<?php

namespace App\Http\Controllers\Merch\Foc;

use Illuminate\Support\Facades\DB;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\User;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Merch\MrFocItem;
use App\Models\Merch\CmPiDetail;
use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Models\Inventory\MrOrderBomCostingBooking;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\MrBooking;
use App\Models\Commercial\SalesContract;
use App\Notifications\Merch\NotifyWithEmail;
use App\Models\Commercial\SalesContractAmend;
use App\Models\Commercial\SalesContractOrder;
use App\Notifications\Merch\PITTPaymentApprovalNotification;
use PDF;
use Rap2hpoutre\FastExcel\FastExcel;

class FocTrackingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [];
        return view('merch.foc_booking.index_new', compact('data'));
    }

    public function index_old(Request $request)
    {
        $buyer = buyer_by_id();
        $unit = DB::table('hr_unit')->get()->keyBy('hr_unit_id');
        $supplier = supplier_by_id();
        $import_foc = DB::table('mbmcomm.import_foc')->where('mr_foc_id', '!=', null)->get()->keyBy('mr_foc_id');
        $data = DB::table('mr_foc as a')
            ->leftJoin('mr_style as b', 'a.style_id', 'b.stl_id')
            ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
            ->leftJoin('cm_file as d', 'c.file_no_id', 'd.id')
            ->leftJoin('mr_booking_masters as e', 'a.mr_booking_master_id', 'e.id')
            ->leftJoin('mr_order_entry as f', 'a.order_id', 'f.order_id')
            ->leftJoin('cm_pi_master as g', 'a.cm_pi_master_id', 'g.id')
            ->select('a.*', 'b.stl_no', 'c.lc_contract_no', 'd.file_no', 'e.mr_booking_id as booking_no', 'f.order_code', 'g.tt_approval_status')
            ->orderBy('a.id', 'desc')
            ->get();

        collect($data)->map(function ($q) use ($buyer, $unit, $supplier, $import_foc) {
            $q->created_at = isset($q->created_at) ? date('Y-m-d', strtotime($q->created_at)) : null;
            $q->buyer_name = $buyer[$q->buyer_id]->b_name ?? null;
            $q->unit_name = $unit[$q->unit_id]->hr_unit_short_name ?? null;
            $q->supplier_name = $supplier[$q->supplier_id]->sup_name ?? null;
            $q->status = $import_foc->contains('mr_foc_id', $q->id);
            $q->delivery_date = $import_foc[$q->id]->delivery_date ?? null;
            $q->approximate_delivery_date = $import_foc[$q->id]->approximate_delivery_date ?? null;
            $q->challan_no = $import_foc[$q->id]->challan_no ?? null;
            $q->delivery_unit = isset($import_foc[$q->id]->unit_id) ? $unit[$import_foc[$q->id]->unit_id]->hr_unit_short_name : null;
            return $q;
        });

        return view('merch.foc_booking.index', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $buyer = buyer_by_id();
        $unit = DB::table('hr_unit')->get()->keyBy('hr_unit_id');
        $supplier = supplier_by_id();

        $data = DB::table('mr_foc as a')
                ->leftJoin('mr_style as b', 'a.style_id', 'b.stl_id')
                ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
                ->leftJoin('cm_file as d', 'c.file_no_id', 'd.id')
                ->leftJoin('mr_booking_masters as e', 'a.mr_booking_master_id', 'e.id')
                ->leftJoin('mr_order_entry as f', 'a.order_id', 'f.order_id')
                ->leftJoin('cm_pi_master as g', 'a.cm_pi_master_id', 'g.id')
                ->select('a.*', 'b.stl_no', 'c.lc_contract_no', 'd.file_no',
                        'e.mr_booking_id as booking_no', 'f.order_code', 'g.tt_approval_status',
                        DB::raw("DATE_FORMAT(a.created_at, '%Y-%m-%d') as created_at")
                )
                ->when($request->filled('search'), function ($q) use ($request) {
                    $q->where(function ($o) use ($request) {
                        $o->where('b.stl_no', 'like', "%{$request->search}%")
                            ->orWhere('c.lc_contract_no', 'like', "%{$request->search}%")
                            ->orWhere('d.file_no', 'like', "%{$request->search}%")
                            ->orWhere('e.mr_booking_id', 'like', "%{$request->search}%")
                            ->orWhere('f.order_code', 'like', "%{$request->search}%")
                            ->orWhere('courier_no', 'like', "%{$request->search}%")
                            ->orWhere('foc_no', 'like', "%{$request->search}%")
                            ->orWhere('g.tt_approval_status', 'like', "%{$request->search}%");
                    });
                })
                ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                    $q->orderBy($request->orderBy, $request->orderDir);
                }, function ($q) {
                    $q->orderBy('a.id', 'desc');
                });

            // Pagination
            if ($request->filled('per_page') && $request->per_page === 'All') {
                $results = $data->get();
            } else {
                $perPage = $request->per_page ?? 15;
                $results = $data->paginate($perPage);
            }

            // dd(collect($results->items())->pluck('order_id'))

            $importFoc = collect($results->items())->pluck('id')->filter()->values()->toArray();
            $mrFocdata = DB::table('mbmcomm.import_foc as f')
                ->select('f.id', 'f.delivery_date', 'f.approximate_delivery_date', 'f.challan_no', 'f.mr_foc_id', 'f.unit_id',
                    DB::raw("
                        CASE
                            WHEN f.mr_foc_id IS NOT NULL THEN 'Complete'
                            ELSE 'Incomplete'
                        END as status
                    ")
                )
                ->whereIn('f.mr_foc_id', $importFoc)
                ->get()->keyBy('mr_foc_id')->all();

            $mrFocOrders = DB::table('mr_order_entry')
                ->select('mr_foc_id', 'order_code')
                ->whereIn('mr_foc_id', $importFoc)
                ->get()
                ->groupBy('mr_foc_id');

            $results->getCollection()->transform(function ($q) use ($buyer, $unit, $supplier, $mrFocdata, $mrFocOrders) {
                $q->buyer_name = $buyer[$q->buyer_id]->b_name ?? null;
                $q->unit_name = $unit[$q->unit_id]->hr_unit_short_name ?? null;
                $q->supplier_name = $supplier[$q->supplier_id]->sup_name ?? null;
                $q->mr_foc = $mrFocdata[$q->id]->mr_foc_id ?? '';
                $q->delivery_date = $mrFocdata[$q->id]->delivery_date ?? '';
                $q->approximate_delivery_date = $mrFocdata[$q->id]->approximate_delivery_date ?? '';
                $q->challan_no = $mrFocdata[$q->id]->challan_no ?? '';
                $q->status = $mrFocdata[$q->id]->status ?? '';
                $q->delivery_unit = isset($mrFocdata[$q->id]) ? $unit[$mrFocdata[$q->id]->unit_id]->hr_unit_short_name : '';
                $q->order_no = collect($mrFocOrders[$q->id])->pluck('order_code')->implode(', ') ?? '';
                return $q;
            });

            // dd($results);

            // if ($request->filled('search')) {
            //     $results->getCollection()->transform(function ($q) use ($request) {
            //         if (
            //             stripos($q->buyer_name, $request->search) !== false ||
            //             stripos($q->unit_name, $request->search) !== false ||
            //             stripos($q->supplier_name, $request->search) !== false ||
            //             stripos($q->mr_foc, $request->search) !== false ||
            //             stripos($q->delivery_date, $request->search) !== false ||
            //             stripos($q->approximate_delivery_date, $request->search) !== false ||
            //             stripos($q->challan_no, $request->search) !== false ||
            //             stripos($q->status, $request->search) !== false
            //         ) {
            //             return $q;
            //         }
            //     });
            // }


            // Export to Excel
            if ($request->export == 'excel') {
                $datas = $results->toArray();
                return $this->exportToExcel($datas);
            }


        return new QueryBuilderBaseDataTableCollection($results);

    }

    private function exportToExcel($query)
    {
        $filename = 'Order-List.xlsx';
        $exportedFilePath = (new FastExcel($query))->export($filename, function($row){
            return [
                'FOC No' => $row->foc_no ?? "",
                'Courier No / BL / AWB' => $row->courier_no ?? "",
                'Buyer' => $row->buyer_name ?? "",
                'M. Delivery Unit' => $row->unit_name ?? "",
                'Supplier' => $row->mr_season_se_id ?? "",
                'Booking No' => $row->booking_no ?? "",
                'Contract No' => $row->lc_contract_no ?? "",
                'File No' => $row->file_no ?? "",
                'Create Date' => $row->created_at,
                'Status' => $row->status,
                'Challan No' => $row->challan_no ?? "",
                'C. Delivery Unit' => $row->delivery_unit ?? "",
                'Delivery Date' => $row->delivery_date ?? "",
                'AP. Delivery DT' => $row->approximate_delivery_date ?? "",
            ];
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }


    public function dataIndex()
    {
        return view('merch.foc_booking.index-data');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data['buyer'] = buyer_by_id();
            $data['unit'] = unit_by_id();
            $data['supplier'] = collect(supplier_by_id())->where('status', 1);
            $data['items'] = collect(item_by_id())->whereNotIn('item_name', ['Thread', 'Zipper', 'Hidden Zipper', 'Drawcord', 'D-CORE']);
            $data['uom'] = uom_by_id();
            $data['color'] = material_color_by_id();
            $data["productType"] = product_type_by_id();
            $data["garmentsType"] = garment_type_by_id();
            //1 for bulk, 2 for sample, 3 for combine, 4 for chemical, 5 for SMS, 6 for Sample Courier, 7 for 2nd quality, 8 for Liability, 9 for Excess Quantity, 10 for replenishment, 11 for development, 99 for Dummy
            $data['foc_type'] = [
                [
                    'id' => 1,
                    'name' => 'Bulk'
                ],
                [
                    'id' => 2,
                    'name' => 'Sample'
                ],
                [
                    'id' => 10,
                    'name' => 'Replenishment'
                ],
                [
                    'id' => 11,
                    'name' => 'Development'
                ]
            ];
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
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
        // dd($request->all());
        DB::beginTransaction();
        try {
            $item = item_by_id();

            if (!empty($request->pi_no)) {
                $piData = DB::table('cm_pi_master')->where('pi_no', $request->pi_no)->exists();

                if ($piData) {
                    return [
                        'type' => 'error',
                        'message' => 'Duplicate PI NO!'
                    ];
                }

                $bookingID = $request->pi_no;
            } else {
                // $bookingID = uniqid(rand(0, 10000)) . date('ymd') . $request->supplier;
                // $bookingID = ($request->unit??0).uniqid(rand(10000, 99999)) . date('ymd') . $request->supplier;
                $bookingID =
                    ($request->unit ?? 0) .
                    substr(uniqid('', true), -5) .
                    date('ymd') .
                    ($request->supplier ?? '');
            }

            $booking_master_id = DB::table('mr_booking_masters')->insertGetId([
                'unit_id' => $request->unit ?? null,
                'mr_booking_id' => $bookingID ?? null,
                'mr_buyer_b_id' => $request->buyer ?? null,
                'mr_supplier_sup_id' => $request->supplier ?? null,
                'created_by' => auth()->user()->id,
            ]);

            $sales_contract = SalesContract::where('id', $request->contract_id)->first();
            // $cm_pi_master_id = null;
            // if (isset($request->tt) && $request->tt == "Yes") {
            $cm_pi_master_id = DB::table('cm_pi_master')->insertGetId([
                'pi_no' => $bookingID,
                'mr_supplier_sup_id' => $request->supplier ?? null,
                'pi_date' => date("Y-m-d"),
                'pi_category' => supplier_by_id()[$request->supplier]->sup_type ?? null,
                'pi_status' => 'Active',
                'created_at' => date('Y-m-d H:i:s'),
                'mr_buyer_b_id' => $request->buyer,
                'unit_id' => $request->unit,
                'created_by' => auth()->user()->id,
                'status' => 3,
                'foc_type' => in_array($request->foc_type, [1, 10]) ? 1 : 2,
                'booking_master_id' => $booking_master_id,
                'booking_sup_id' => $request->supplier,
                'tt_foc_type' => 2, // (isset($request->tt) && $request->tt == "Yes") ? 2 : 3,
                'tt_payment_type' => isset($request->payment) && $request->payment == "Yes" ? 1 : 0,
                'contract_id' => $sales_contract ? $sales_contract->id : NULL,
                'create_status' => 2,
                'remarks' => $request->remarks ?? ''
            ]);

            $total_pi_qty = 0;
            $total_pi_value = 0;
            // }
            
            //1 for bulk, 2 for sample, 3 for combine, 4 for chemical, 5 for SMS, 6 for Sample Courier, 7 for 2nd quality, 8 for Liability, 9 for Excess Quantity, 10 for replenishment, 11 for development, 99 for Dummy
            // if($request->foc_type == 1){//bulk
            //     $order_type = 1;
            // } elseif($request->foc_type == 10){//replenishment
            //     $order_type = 10;
            // } elseif($request->foc_type == 11){//development
            //     $order_type = 11;//development
            // } else {
            //     $order_type = 2;//sample
            // }

            $order_type = $request->foc_type;

            $foc_no = $this->autoCode();
            $foc_id = DB::table('mr_foc')->insertGetId([
                'foc_no' => $foc_no,
                'courier_no' => $request->courier_no ?? null,
                'buyer_id' => $request->buyer,
                'supplier_id' => $request->supplier,
                'unit_id' => $request->unit,
                'tt_type' => (isset($request->tt) && $request->tt == "Yes") ? 1 : 0,
                'tt_payment_type' => (isset($request->payment) && $request->payment == "Yes") ? 1 : 0,
                // 'style_id' => $style->stl_id,
                'foc_type' => $request->foc_type,
                'cm_sales_contract_id' => $sales_contract ? $sales_contract->id : '',
                'mr_booking_master_id' => $booking_master_id,
                'cm_pi_master_id' => $cm_pi_master_id ?? null,
                // 'order_id' =>  $order_id,
                'created_by' => auth()->user()->id,
                'remarks' => $request->remarks ?? ''
            ]);
            
            foreach ($request->style as $style_key => $style_data) {
                $style = Style::where('stl_no', $style_data["stl_no"])->where('mr_buyer_b_id', $request->buyer)->first();
                // dd($style_data['hs_code']);
                if (!isset($style)) {
                    $mssg_id = DB::table('mr_product_size_group as mpsg')
                    ->join('mr_stl_size_group as mssg', 'mssg.mr_product_size_group_id', 'mpsg.id')
                    ->where('mpsg.b_id', $request->buyer)
                    ->select(
                        'mssg.id as mssg_id'
                    )
                    ->inRandomOrder()
                    ->first();

                    $style = new Style();
                    $style->stl_no = ($mssg_id ? $mssg_id->mssg_id.'-' : '') . $style_data["stl_no"];
                    $style->mr_season_se_id = $style_data["season_id"];
                    if(isset($style_data["brand_id"])){
                        $style->mr_brand_br_id = $style_data["brand_id"];
                    }
                    if(isset($style_data["product_type"])){
                        $style->prd_type_id = $style_data["product_type"];
                    }
                    if(isset($style_data["garments_type"])){
                        $style->gmt_id = $style_data["garments_type"];
                    }
                    $style->mr_buyer_b_id = $request->buyer;
                    $style->created_by = auth()->user()->id;
                    $style->save();

                    //insert to style wise size group
                    DB::table('mr_stl_size_group')->insert([
                        'mr_product_size_group_id' => ($mssg_id ? $mssg_id->mssg_id : ''),
                        'mr_style_stl_id' => $style->stl_id,
                    ]);

                    DB::table('mr_stl_bom_other_costing')->insert([
                        'mr_style_stl_id' => $style->stl_id,
                    ]);
                    foreach ($style_data['items'] as $item_value) {
                        DB::table('mr_stl_bom_n_costing')->insert([
                            'mr_style_stl_id' => $style->stl_id,
                            'mr_material_category_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                            'mr_cat_item_id' => $item_value['item_id'] ?? null,
                            'mr_supplier_sup_id' => $request->supplier ?? null,
                            'clr_id' => $item_value['color_id'] ?? null,
                            'mr_article_id' => $item_value['article_id'] ?? null,
                        ]);
                    }
                }

                $order_data['b_id'] = $request->buyer;
                $order_code = make_order_number($order_data);

                $order_id = DB::table('mr_order_entry')->insertGetId([
                    'order_code' => $order_code ?? null,
                    'unit_id' => $request->unit ?? null,
                    'prod_unit' => $request->unit ?? null,
                    'mr_buyer_b_id' => $request->buyer ?? null,
                    'mr_style_stl_id' => $style->stl_id ?? null,
                    'created_by' => auth()->user()->id,
                    'mr_foc_id' => $foc_id,
                    'order_type' => $order_type,
                    'order_qty' => collect($style_data['items'])->sum('garments_qty')
                ]);
                DB::table('mr_order_bom_other_costing')->insert([
                    'mr_style_stl_id' => $style->stl_id,
                    'mr_order_entry_order_id' => $order_id,
                    'mr_foc_id' => $foc_id,
                ]);
                foreach ($style_data['items'] as $item_value) {

                    $order_bom_costing_booking_id = DB::table('mr_order_bom_costing_booking')->insertGetId([
                        'mr_style_stl_id' => $style->stl_id,
                        'mr_material_category_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                        'mr_cat_item_id' => $item_value['item_id'] ?? null,
                        'order_id' => $order_id,
                        'mr_supplier_sup_id' => $request->supplier ?? null,
                        'clr_id' => $item_value['color_id'] ?? null,
                        'mr_article_id' => $item_value['article_id'] ?? null,
                    ]);
                    $mr_booking_id = DB::table('mr_booking')->insertGetId([
                        'mr_booking_id' => $bookingID,
                        'mr_order_bom_costing_booking_id' => $order_bom_costing_booking_id,
                        'mr_cat_item_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                        'mr_cat_item_id' => $item_value['item_id'] ?? null,
                        'qty' => $item_value['qty'] ?? null,
                        'order_id' => $order_id,
                        'mr_supplier_sup_id' => $request->supplier ?? null,
                        'mr_material_color_id' => $item_value['color_id'] ?? null,
                        'art_id' => $item_value['article_id'] ?? null,
                    ]);
                    $mr_foc_item_id = DB::table('mr_foc_item')->insertGetId([
                        'mr_foc_id' => $foc_id,
                        'item_id' => $item_value['item_id'],
                        'article_id' => $item_value['article_id'],
                        'color_id' => $item_value['color_id'],
                        'description' => $item_value['description'],
                        'unit_price' => $item_value['unit_price'],
                        'qty' => $item_value['qty'],
                        'garments_qty' => $item_value['garments_qty'] ?? null,
                        'uom_id' => $item_value['uom_id'],
                        'value' => $item_value['value'],
                        'order_id' =>  $order_id,
                        'booking_id' => $mr_booking_id,
                        'mr_order_bom_costing_booking_id' => $order_bom_costing_booking_id,
                        'style_id' => $style->stl_id,
                        'group' => $style_key,
                    ]);

                    // if (isset($request->tt) && $request->tt == "Yes") {
                    $total_pi_qty += isset($item_value['qty']) ? (float)$item_value['qty'] : 0;
                    $total_pi_value += isset($item_value['value']) ? (float)$item_value['value'] : 0;

                    DB::table('cm_pi_details')->insert([
                        'order_id' => $order_id,
                        'mr_supplier_sup_id' => $request->supplier ?? null,
                        'mr_order_bom_costing_booking_id' => $order_bom_costing_booking_id ?? null,
                        'mr_cat_item_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                        'mr_cat_item_id' => $item_value['item_id'] ?? null,
                        'clr_id' => $item_value['color_id'] ?? null,
                        'art_id' => $item_value['article_id'] ?? null,
                        'uom' => $item_value['uom_id'] ?? null,
                        'consumption' => 1,
                        'req_qty' => $item_value['qty'] ?? null,
                        'booking_qty' => $item_value['qty'] ?? null,
                        'pi_qty' => $item_value['qty'] ?? null,
                        'booking_id' => $mr_booking_id ?? null,
                        'pi_id' => $cm_pi_master_id ?? null,
                        'pi_unit_price' => $item_value['unit_price'] ?? null,
                        'hs_code' => $style_data['hs_code'] ?? null,
                        'pi_value' => $item_value['value'] ?? null,
                        'bk_consumption' => 1,
                        'bk_unit_price' => $item_value['unit_price'] ?? null,
                        'bk_value' => $item_value['value'] ?? null,
                        'depends_on' => 0,
                        'garments_qty' => $item_value['garments_qty'] ?? null,
                        'description' => $item_value['description'],
                        'foc_item_id' => $mr_foc_item_id,
                    ]);
                    // }
                }

                $create_po = collect($style_data['items'])->where('color_article_req', true)->groupBy('color_id');
                $po_insert_data = [];
                foreach($create_po as $k => $create_po_item){
                    if($k > 0){
                        $po_insert_data[] = [
                            'mr_order_entry_order_id' => $order_id,
                            'po_no' => time().'-'.$k,
                            'po_qty' => collect($create_po_item)->sum('garments_qty'),
                            'clr_id' => $k
                        ];    
                    }
                }

                DB::table('mr_purchase_order')->insert($po_insert_data);
            }

            DB::table('cm_pi_master')->where('id', $cm_pi_master_id)->update([
                'total_pi_value' => $total_pi_value,
                'total_pi_qty' => $total_pi_qty,
            ]);
            if (isset($request->tt) && $request->tt == "Yes") {
                $getProcess = CmPiMaster::getTTProcess();
                if ($getProcess != null && count($getProcess->active_process) > 0) {
                    $firstStage = $getProcess->active_process[0];
                    $approval = [
                        'process_id' => $firstStage->id,
                        'approval_name' => 'pi_tt_payment',
                        'description' => 'PI TT Payment Approval',
                        'subject_type' => 'App\Models\Commercial\CmPiMaster',
                        'subject_id' => $cm_pi_master_id,
                        'causer_type' => 'App\User',
                        'position' => 1,
                        'stage_status' => $firstStage->serial,
                        'permission' => $firstStage->permission,
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                    $mail_notification_data = $approval;
                    $mail_notification_data['notifiable_type'] = 'pi_tt_payment';
                    $mail_notification_data['mail_subject'] = $bookingID . ' TT Payment Approval Notification';
                    $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"' . $bookingID . '"</b> is
                    pending for TT payment approval process. Please kindly click the below button to complete the approval process.';

                    $notified_users = [];

                    $users = User::permission($firstStage->permission)->get();
                    if (!$users->isEmpty()) {
                        foreach ($users as $user) {
                            array_push($notified_users, $user->id);
                            $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email=' . $user->email . '&&_token=' . base64_encode('pi_tt_payment'));
                            $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                        }
                    }
                    $approval['notified_id'] = implode(",", $notified_users);
                    MrCommonApproval::insertOrIgnore($approval);
                    Cache::forget('typewise_approval_count');
                }
            }




            // if (!isset($sales_contract)) {
            //     $sales_contract = new SalesContract();
            //     $sales_contract->mr_buyer_b_id = $request->buyer;
            //     $sales_contract->hr_unit_id = $request->unit;
            //     $sales_contract->contract_no_by = $request->contract_source;
            //     $sales_contract->lc_contract_no = $request->contract_no;
            //     $sales_contract->contract_issue_date = date('Y-m-d');
            //     $sales_contract->lc_contract_type = 'FOC';
            //     $sales_contract->created_by = auth()->user()->id;
            //     $sales_contract->save();

            //     $sales_contract_amend = new SalesContractAmend();
            //     $sales_contract_amend->amend_no = 0;
            //     $sales_contract_amend->elc_amend_date = date('Y-m-d');
            //     $sales_contract_amend->contract_qty = 0;
            //     $sales_contract_amend->cm_sales_contract_id = $sales_contract->id;
            //     $sales_contract_amend->created_by = auth()->user()->id;
            //     $sales_contract_amend->save();

            //     $sales_contract_order = new SalesContractOrder();
            //     $sales_contract_order->cm_sales_contract_id = $sales_contract->id;
            //     $sales_contract_order->mr_order_entry_order_id = $order_id;
            //     $sales_contract_order->cm_sales_contract_amend_id = $sales_contract_amend->id;
            //     $sales_contract_order->stl_id = $style->stl_id;
            //     $sales_contract_order->order_type = 2;
            //     $sales_contract_order->save();
            // }



            $data["btn_link"] = url("commercial/import/foc_entry_list");

            $data["subject"] = "New FOC No. $foc_no";
            $data['body'] = 'This is to inform you that a new FOC No. <b>"' . $foc_no . '"</b> has been created by <b>' . auth()->user()->name . '</b>.';
            $users = User::permission("FOC Created Notification")->get();

            if (!$users->isEmpty()) {
                foreach ($users as $user) {
                    $user->notify(
                        (new NotifyWithEmail($data))->delay(
                            now()->addSeconds(2)
                        )
                    );
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Foc Tracking inserted';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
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
            $data['buyer'] = buyer_by_id();
            $data['unit'] = unit_by_id();
            $data['supplier'] = supplier_by_id();
            $data['items'] = item_by_id();
            $data['uom'] = uom_by_id();
            $data['color'] = material_color_by_id();
            $data["productType"] = product_type_by_id();
            $data["garmentsType"] = garment_type_by_id();
            $data['foc_type'] = [
                [
                    'id' => 1,
                    'name' => 'Bulk'
                ],
                [
                    'id' => 2,
                    'name' => 'Sample'
                ],
                [
                    'id' => 10,
                    'name' => 'Replenishment'
                ],
                [
                    'id' => 11,
                    'name' => 'Development'
                ]
            ];

            // $data['foc_type'] = [
            //     '0'=>[
            //         'id' => 0,
            //         'name' => 'Bulk'
            //     ],
            //     '1'=>[
            //         'id' => 1,
            //         'name' => 'Sample'
            //     ]
            // ];
            $focm = DB::table('mr_foc')->where('id', $id)->first();
            $data['remarks'] = $focm->remarks ?? '';
            $pim = DB::table('cm_pi_master')->where('id',$focm->cm_pi_master_id)->first();
            $piDetails = DB::table('cm_pi_details')->where('pi_id',$focm->cm_pi_master_id)->get()->keyBy('foc_item_id');
            // dd( $pim);
            $data['pi_no'] = $pim->pi_no ?? "";
            $data['pi_no'] = $pim->pi_no ?? "";
            $foc_items = DB::table('mr_foc_item')->where('mr_foc_id', $id)->get();
            $style = DB::table('mr_style')->whereIn('stl_id', $foc_items->pluck('style_id')->unique())->get()->keyBy('stl_id') ?? null;
            $foc_items = $foc_items->groupBy('group') ?? null;
            $data['foc_items'] = collect($foc_items)->map(function ($q) use ($style, $piDetails) {
                $p = collect([
                    'stl_no'            => $style[$q->first()->style_id]->stl_no ?? null,
                    'mr_season_se_id'   => (int) $style[$q->first()->style_id]->mr_season_se_id ?? null,
                    'mr_brand_br_id'    => (int) $style[$q->first()->style_id]->mr_brand_br_id ?? null,
                    'prd_type_id'       => (int) $style[$q->first()->style_id]->prd_type_id ?? null,
                    'gmt_id'            => (int) $style[$q->first()->style_id]->gmt_id ?? null,
                    'hs_code'           => $piDetails[$q->first()->id]->hs_code ?? null,
                    'items'             => $q
                ]);
                // $p = collect(['hs_code' => $piDetails[$q->first()->id]->hs_code ?? null, 'items' => $q]);
                return $p;
            });
            // $data['foc_items'] = collect($foc_items)->map(function ($q) use ($style, $piDetails) {
            //     $p = collect(['stl_no' => $style[$q->first()->style_id]->stl_no ?? null, 'items' => $q]);
            //     $p = collect(['hs_code' => $piDetails[$q->first()->id]->hs_code ?? null, 'items' => $q]);
            //     return $p;
            // });
            $data['type'] = 'success';
            // dd($data);
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
            return $data;
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {

            $item = item_by_id();
            $mr_foc = DB::table('mr_foc')->where('id', $id)->first();
            $cm_pi_master_id = $mr_foc->cm_pi_master_id ?? null;

            if (!empty($request->pi_no)) {
                $piData = DB::table('cm_pi_master')->where('id','!=',$cm_pi_master_id)->where('pi_no', $request->pi_no)->exists();

                if ($piData) {
                    return [
                        'type' => 'error',
                        'message' => 'Duplicate PI NO!'
                    ];
                }

                $bookingID = $request->pi_no;
            } else {
                $bookingID = uniqid(rand(0, 10000)) . date('ymd') . $request->supplier;
            }

            $pi_master =  CmPiMaster::findOrFail($cm_pi_master_id);
            $pi_master->mr_supplier_sup_id = $request->supplier ?? null;
            $pi_master->pi_category = supplier_by_id()[$request->supplier]->sup_type ?? null;
            $pi_master->updated_at = date('Y-m-d H:i:s');
            $pi_master->mr_buyer_b_id = $request->buyer;
            $pi_master->unit_id = $request->unit;
            $pi_master->updated_by = auth()->user()->id;
            $pi_master->booking_sup_id = $request->supplier;
            $pi_master->tt_foc_type = (isset($request->tt) && $request->tt == "Yes") ? 2 : 3;
            $pi_master->tt_payment_type = isset($request->payment) && $request->payment == "Yes" ? 1 : 0;
            $pi_master->contract_id = $request->contract_id;
            $pi_master->pi_no = $bookingID;
            $pi_master->foc_type  = $request->foc_type ?? null;

            $pi_master->remarks = $request->remarks ?? '';
            $pi_master->update();

            $booking_master_id = DB::table('mr_booking_masters')->where('id',$pi_master->booking_master_id)->update([
                'unit_id' => $request->unit ?? null,
                'mr_booking_id' => $bookingID ?? null,
                'mr_buyer_b_id' => $request->buyer ?? null,
                'mr_supplier_sup_id' => $request->supplier ?? null,
                'updated_by' => auth()->user()->id,
            ]);

            $total_pi_qty = 0;
            $total_pi_value = 0;

            DB::table('cm_pi_details')->where('pi_id', $cm_pi_master_id)->update(
                [
                    'mr_supplier_sup_id' => $request->supplier ?? null,
                ]
            );

            DB::table('mr_foc')->where('id', $id)->update([
                'courier_no' => $request->courier_no ?? null,
                'buyer_id' => $request->buyer,
                'supplier_id' => $request->supplier,
                'unit_id' => $request->unit,
                'tt_type' => (isset($request->tt) && $request->tt == "Yes") ? 1 : 0,
                'tt_payment_type' => (isset($request->payment) && $request->payment == "Yes") ? 1 : 0,
                'cm_sales_contract_id' => $request->contract_id,
                'cm_pi_master_id' => $cm_pi_master_id ?? null,
                'foc_type' => $request->foc_type ?? null,
                'remarks' => $request->remarks ?? '',
                'updated_by' => auth()->user()->id,
            ]);

            $mr_foc_item_ids = DB::table('mr_foc_item')->where('mr_foc_id', $id)->pluck('id');
            $new_mr_foc_item_ids = [];

            foreach ($request->style as $style_key => $style_data) {
                $style = Style::where('stl_no', $style_data["stl_no"])->where('mr_buyer_b_id', $request->buyer)->first();
                if (!isset($stl_cq)) {
                    $mssg_id = DB::table('mr_product_size_group as mpsg')
                    ->join('mr_stl_size_group as mssg', 'mssg.mr_product_size_group_id', 'mpsg.id')
                    ->where('mpsg.b_id', $request->buyer)
                    ->select(
                        'mssg.id as mssg_id'
                    )
                    ->inRandomOrder()
                    ->first();

                    $style = new Style();
                    $style->stl_no = ($mssg_id ? $mssg_id->mssg_id.'-' : '') . $style_data["stl_no"];
                    $style->mr_season_se_id = $style_data["mr_season_se_id"];
                    if(isset($style_data["mr_brand_br_id"])){
                        $style->mr_brand_br_id = $style_data["mr_brand_br_id"];
                    }
                    if(isset($style_data["prd_type_id"])){
                        $style->prd_type_id = $style_data["prd_type_id"];
                    }
                    if(isset($style_data["gmt_id"])){
                        $style->gmt_id = $style_data["gmt_id"];
                    }
                    
                    $style->mr_buyer_b_id = $request->buyer;
                    $style->created_by = auth()->user()->id;
                    $style->save();

                    //insert to style wise size group
                    DB::table('mr_stl_size_group')->insert([
                        'mr_product_size_group_id' => ($mssg_id ? $mssg_id->mssg_id : ''),
                        'mr_style_stl_id' => $style->stl_id,
                    ]);

                    DB::table('mr_stl_bom_other_costing')->insert([
                        'mr_style_stl_id' => $style->stl_id,
                    ]);
                    foreach ($style_data['items'] as $item_value) {
                        DB::table('mr_stl_bom_n_costing')->insert([
                            'mr_style_stl_id' => $style->stl_id,
                            'mr_material_category_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                            'mr_cat_item_id' => $item_value['item_id'] ?? null,
                            'mr_supplier_sup_id' => $request->supplier ?? null,
                        ]);
                    }
                } else {
                    $data = [];
                    $data['mr_season_se_id'] = $style_data["mr_season_se_id"];
                    if(isset($style_data["mr_brand_br_id"])){
                        $data['mr_brand_br_id'] = $style_data["mr_brand_br_id"];
                    }
                    if(isset($style_data["prd_type_id"])){
                        $data['prd_type_id'] = $style_data["prd_type_id"];
                    }
                    if(isset($style_data["gmt_id"])){
                        $data['gmt_id'] = $style_data["gmt_id"];
                    }
                    
                    Style::where('stl_no', $style_data["stl_no"])->where('mr_buyer_b_id', $request->buyer)->update($data);
                }

                $order_data['b_id'] = $request->buyer;
                $order_code = make_order_number($order_data);
                $mrorderEnty = DB::table('mr_order_entry')->where('mr_foc_id',$id)->first();
                $order_id = DB::table('mr_order_entry')
                ->where('order_id',$mrorderEnty->order_id)
                ->where('mr_foc_id',$id)->update([
                    'order_code' => $order_code ?? null,
                    'unit_id' => $request->unit ?? null,
                    'prod_unit' => $request->unit ?? null,
                    'mr_buyer_b_id' => $request->buyer ?? null,
                    'mr_style_stl_id' => $style->stl_id ?? null,
                    'updated_by' => auth()->user()->id,
                    // 'mr_foc_id' => $id,
                ]);
                DB::table('mr_order_bom_other_costing')->where('mr_order_entry_order_id',$mrorderEnty->order_id)->update([
                    'mr_style_stl_id' => $style->stl_id,
                    // 'mr_order_entry_order_id' => $mrorderEnty->order_id,
                    // 'mr_foc_id' => $id,
                ]);

                foreach ($style_data['items'] as $item_value) {

                    $obcb = DB::table('mr_order_bom_costing_booking')->where('mr_cat_item_id', $item_value['item_id'])
                    ->where('order_id',$mrorderEnty->order_id)->first();
                    $order_bom_costing_booking_id = MrOrderBomCostingBooking::updateOrCreate(
                        ['id' => $obcb->id ?? null, 'order_id' =>  $mrorderEnty->order_id],
                        [
                        'mr_style_stl_id' => $style->stl_id,
                        'mr_material_category_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                        'mr_cat_item_id' => $item_value['item_id'] ?? null,
                        'mr_supplier_sup_id' => $request->supplier ?? null,
                    ]);

                    $obcb = DB::table('mr_order_bom_costing_booking')->where('mr_cat_item_id', $item_value['item_id'])
                    ->where('order_id',$mrorderEnty->order_id)->first();

                    $mrbookin = DB::table('mr_booking')->where('mr_order_bom_costing_booking_id',$obcb->id)->first();
                    $mr_booking_id = MrBooking::updateOrCreate(
                        ['id' => $mrbookin->id ?? null, 'mr_booking_id' =>  $bookingID],
                        [
                        'mr_order_bom_costing_booking_id' => $obcb->id,
                        'mr_cat_item_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                        'mr_cat_item_id' => $item_value['item_id'] ?? null,
                        'qty' => $item_value['qty'] ?? null,
                        'order_id' =>$mrorderEnty->order_id,
                        'mr_supplier_sup_id' => $request->supplier ?? null,
                    ]);

                    $mrbookin = DB::table('mr_booking')->where('mr_order_bom_costing_booking_id',$obcb->id)->first();
                    $mr_foc_item = MrFocItem::updateOrCreate(
                        ['id' => $item_value['id'] ?? null, 'mr_foc_id' => $id],
                        [
                            'item_id' => $item_value['item_id'],
                            'article_id' => $item_value['article_id'],
                            'color_id' => $item_value['color_id'],
                            'description' => $item_value['description'],
                            'unit_price' => $item_value['unit_price'],
                            'qty' => $item_value['qty'],
                            'garments_qty' => $item_value['garments_qty'] ?? null,
                            'uom_id' => $item_value['uom_id'],
                            'mr_order_bom_costing_booking_id' => $obcb->id,
                            'value' => $item_value['value'],
                            'style_id' => $style->stl_id,
                            'order_id' =>  $mrorderEnty->order_id,
                            'booking_id' => $mrbookin->id,
                            'group' => $style_key,
                        ]
                    );

                $total_pi_qty += isset($item_value['qty']) ? (float)$item_value['qty'] : 0;
                $total_pi_value += isset($item_value['value']) ? (float)$item_value['value'] : 0;

                $cmpd = DB::table('cm_pi_details')->where('mr_cat_item_id',$item_value['item_id'])->where('pi_id',$cm_pi_master_id)->first();
                // dd([$item_value, $cmpd]);
                $focItem = DB::table('mr_foc_item')->where('item_id',$item_value['item_id'])->where('mr_foc_id',$id)->first();
                $cmPm = CmPiDetail::updateOrCreate(
                        ['id' => $cmpd->id ?? null, 'pi_id' => $cm_pi_master_id],
                        [
                        'order_id' => $mrorderEnty->order_id,
                        'mr_supplier_sup_id' => $request->supplier ?? null,
                        'mr_order_bom_costing_booking_id' => $obcb->id ?? null,
                        'mr_cat_item_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                        'mr_cat_item_id' => $item_value['item_id'] ?? null,
                        'clr_id' => $item_value['color_id'] ?? null,
                        'art_id' => $item_value['article_id'] ?? null,
                        'uom' => $item_value['uom_id'] ?? null,
                        'consumption' => 1,
                        'req_qty' => $item_value['qty'] ?? null,
                        'booking_qty' => $item_value['qty'] ?? null,
                        'pi_qty' => $item_value['qty'] ?? null,
                        'booking_id' => $mrbookin->id ?? null,
                        'pi_id' => $cm_pi_master_id ?? null,
                        'pi_unit_price' => $item_value['unit_price'] ?? null,
                        'hs_code' => $style_data['hs_code'] ?? null,
                        'pi_value' => $item_value['value'] ?? null,
                        'bk_consumption' => 1,
                        'bk_unit_price' => $item_value['unit_price'] ?? null,
                        'bk_value' => $item_value['value'] ?? null,
                        'depends_on' => 0,
                        'garments_qty' => $item_value['garments_qty'] ?? null,
                        'description' => $item_value['description'],
                        'foc_item_id' => $focItem->id,
                    ]);
                    if (isset($item_value['id'])) {
                        $new_mr_foc_item_ids[] = $item_value['id'];
                    }
                }
            }
            DB::table('cm_pi_master')->where('id', $cm_pi_master_id)->update([
                'total_pi_value' => $total_pi_value,
                'total_pi_qty' => $total_pi_qty,
            ]);
            $removed_mr_foc_item_ids = array_diff($mr_foc_item_ids->toArray(), $new_mr_foc_item_ids);
            DB::table('mr_foc_item')->whereIn('id', $removed_mr_foc_item_ids)->delete();
            if (isset($request->tt) && $request->tt == "Yes") {
                if ($mr_foc->tt_type == "0") {
                    $getProcess = CmPiMaster::getTTProcess();
                    if ($getProcess != null && count($getProcess->active_process) > 0) {
                        $firstStage = $getProcess->active_process[0];
                        $approval = [
                            'process_id' => $firstStage->id,
                            'approval_name' => 'pi_tt_payment',
                            'description' => 'PI TT Payment Approval',
                            'subject_type' => 'App\Models\Commercial\CmPiMaster',
                            'subject_id' => $cm_pi_master_id,
                            'causer_type' => 'App\User',
                            'position' => 1,
                            'stage_status' => $firstStage->serial,
                            'permission' => $firstStage->permission,
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s')
                        ];

                        $mail_notification_data = $approval;
                        $mail_notification_data['notifiable_type'] = 'pi_tt_payment';
                        $mail_notification_data['mail_subject'] = $pi_master->pi_no . ' TT Payment Approval Notification';
                        $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"' . $pi_master->pi_no . '"</b> is
                        pending for TT payment approval process. Please kindly click the below button to complete the approval process.';

                        $notified_users = [];

                        $users = User::permission($firstStage->permission)->get();
                        if (!$users->isEmpty()) {
                            foreach ($users as $user) {
                                array_push($notified_users, $user->id);
                                $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email=' . $user->email . '&&_token=' . base64_encode('pi_tt_payment'));
                                $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                            }
                        }
                        $approval['notified_id'] = implode(",", $notified_users);
                        MrCommonApproval::insertOrIgnore($approval);
                        Cache::forget('typewise_approval_count');
                    }
                }
            }

            $data["btn_link"] = url("commercial/import/foc_entry_list");

            $data["subject"] = "FOC No. $mr_foc->foc_no Update";
            $data['body'] = 'This is to inform you that a new FOC No. <b>"' . $mr_foc->foc_no . '"</b> has been updated by <b>' . auth()->user()->name . '</b>.';
            $users = User::permission("FOC Created Notification")->get();

            if (!$users->isEmpty()) {
                foreach ($users as $user) {
                    $user->notify(
                        (new NotifyWithEmail($data))->delay(
                            now()->addSeconds(2)
                        )
                    );
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Foc Tracking Updated';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }



    public function update1(Request $request, $id){
        // dd([$request, $id]);
        DB::beginTransaction();
        try {
            // Fetch the existing FOC data
            $focData = DB::table('mr_foc')->where('id', $id)->first();
            if (!$focData) {
                return [
                    'type' => 'error',
                    'message' => 'FOC not found!',
                ];
            }

            // Check for duplicate PI NO (only if changing PI NO)
            if (!empty($request->pi_no) && $request->pi_no != $focData->pi_no) {
                $piExists = DB::table('cm_pi_master')->where('pi_no', $request->pi_no)->exists();
                if ($piExists) {
                    return [
                        'type' => 'error',
                        'message' => 'Duplicate PI NO!',
                    ];
                }
            }

            // Update booking master
            // DB::table('mr_booking_masters')->where('id', $focData->mr_booking_master_id)->update([
            //     'unit_id' => $request->unit ?? null,
            //     'mr_booking_id' => $request->pi_no ?? $focData->mr_booking_id,
            //     'mr_buyer_b_id' => $request->buyer ?? null,
            //     'mr_supplier_sup_id' => $request->supplier ?? null,
            //     'updated_by' => auth()->user()->id,
            //     'updated_at' => now(),
            // ]);

            // Update PI Master
            DB::table('cm_pi_master')->where('id', $focData->cm_pi_master_id)->update([
                'pi_no' => $request->pi_no ?? $focData->pi_no,
                'mr_supplier_sup_id' => $request->supplier ?? null,
                'pi_category' => supplier_by_id()[$request->supplier]->sup_type ?? null,
                'remarks' => $request->remarks ?? '',
                'updated_at' => now(),
            ]);

            // Update FOC Entry
            DB::table('mr_foc')->where('id', $id)->update([
                'courier_no' => $request->courier_no ?? null,
                'buyer_id' => $request->buyer,
                'supplier_id' => $request->supplier,
                'unit_id' => $request->unit,
                'foc_type' => $request->foc_type,
                'updated_by' => auth()->user()->id,
                'updated_at' => now(),
            ]);

            // // Update order details
            // DB::table('mr_order_entry')->where('mr_foc_id', $id)->update([
            //     'unit_id' => $request->unit ?? null,
            //     'mr_buyer_b_id' => $request->buyer ?? null,
            //     'updated_by' => auth()->user()->id,
            //     'updated_at' => now(),
            // ]);

            // Loop through styles and update details
            foreach ($request->style as $style_data) {
                $style = Style::where('stl_no', $style_data["stl_no"])
                    ->where('mr_buyer_b_id', $request->buyer)
                    ->first();

                if (!$style) {
                    $style = new Style();
                    $style->stl_no = $style_data["stl_no"];
                    $style->mr_buyer_b_id = $request->buyer;
                    $style->created_by = auth()->user()->id;
                    $style->save();
                }

                // Update BOM & Costing data
                DB::table('mr_stl_bom_n_costing')->where('mr_style_stl_id', $style->stl_id)->update([
                    'mr_supplier_sup_id' => $request->supplier ?? null,
                ]);

                // Update order BOM costing
                foreach ($style_data['items'] as $item) {
                    DB::table('mr_order_bom_costing_booking')
                        ->where('mr_style_stl_id', $style->stl_id)
                        ->update([
                            'mr_supplier_sup_id' => $request->supplier ?? null,
                            'updated_at' => now(),
                        ]);
                }
            }

            DB::commit();
            return [
                'type' => 'success',
                'message' => 'FOC Tracking updated successfully!',
            ];
        } catch (\Exception $e) {
            DB::rollback();
            return [
                'type' => 'error',
                'message' => $e->getMessage(),
            ];
        }

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateOld(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $item = item_by_id();
            $mr_foc = DB::table('mr_foc')->where('id', $id)->first();
            $cm_pi_master_id = $mr_foc->cm_pi_master_id ?? null;

            $pi_master =  CmPiMaster::findOrFail($cm_pi_master_id);
            $pi_master->mr_supplier_sup_id = $request->supplier ?? null;
            $pi_master->pi_category = supplier_by_id()[$request->supplier]->sup_type ?? null;
            $pi_master->updated_at = date('Y-m-d H:i:s');
            $pi_master->mr_buyer_b_id = $request->buyer;
            $pi_master->unit_id = $request->unit;
            $pi_master->updated_by = auth()->user()->id;
            $pi_master->booking_sup_id = $request->supplier;
            $pi_master->tt_foc_type = (isset($request->tt) && $request->tt == "Yes") ? 2 : 3;
            $pi_master->tt_payment_type = isset($request->payment) && $request->payment == "Yes" ? 1 : 0;
            $pi_master->contract_id = $request->contract_id;
            $pi_master->remarks = $request->remarks ?? '';
            $pi_master->update();

            DB::table('cm_pi_details')->where('pi_id', $cm_pi_master_id)->update(
                [
                    'mr_supplier_sup_id' => $request->supplier ?? null,
                ]
            );
            // if (isset($request->tt) && $request->tt == "Yes") {
            //     if (!isset($mr_foc->cm_pi_master_id)) {
            //         $pi_no = rand(0, 10000) . date('ymd') . $request->supplier;
            //         $cm_pi_master_id = DB::table('cm_pi_master')->insertGetId([
            //             'pi_no' => $pi_no,
            //             'mr_supplier_sup_id' => $request->supplier ?? null,
            //             'pi_date' => date("Y-m-d"),
            //             'pi_category' => supplier_by_id()[$request->supplier]->sup_type ?? null,
            //             'pi_status' => 'Active',
            //             'created_at' => date('Y-m-d H:i:s'),
            //             'mr_buyer_b_id' => $request->buyer,
            //             'unit_id' => $request->unit,
            //             'created_by' => auth()->user()->id,
            //             'status' => 0,
            //             'booking_master_id' => $mr_foc->mr_booking_master_id,
            //             'booking_sup_id' => $request->supplier,
            //             'tt_foc_type' => 2,
            //             'tt_payment_type' => isset($request->payment) && $request->payment == "Yes" ? 1 : 0,
            //             'contract_id' => $request->contract_id,
            //         ]);

            //         $total_pi_qty = 0;
            //         $total_pi_value = 0;
            //     }
            // }

            DB::table('mr_foc')->where('id', $id)->update([
                'courier_no' => $request->courier_no ?? null,
                'buyer_id' => $request->buyer,
                'supplier_id' => $request->supplier,
                'unit_id' => $request->unit,
                'tt_type' => (isset($request->tt) && $request->tt == "Yes") ? 1 : 0,
                'tt_payment_type' => (isset($request->payment) && $request->payment == "Yes") ? 1 : 0,
                // 'style_id' => $style->stl_id,
                'cm_sales_contract_id' => $request->contract_id,
                'cm_pi_master_id' => $cm_pi_master_id ?? null,
                'remarks' => $request->remarks ?? '',
                'updated_by' => auth()->user()->id,
            ]);

            $mr_foc_item_ids = DB::table('mr_foc_item')->where('mr_foc_id', $id)->pluck('id');
            $new_mr_foc_item_ids = [];

            foreach ($request->style as $style_key => $style_data) {
                $style = Style::where('stl_no', $style_data["stl_no"])->where('mr_buyer_b_id', $request->buyer)->first();
                if (!isset($style)) {
                    $style = new Style();
                    $style->stl_no = $style_data["stl_no"];
                    $style->mr_buyer_b_id = $request->buyer;
                    $style->created_by = auth()->user()->id;
                    $style->save();
                    DB::table('mr_stl_bom_other_costing')->insert([
                        'mr_style_stl_id' => $style->stl_id,
                    ]);
                    foreach ($style_data['items'] as $item_value) {
                        DB::table('mr_stl_bom_n_costing')->insert([
                            'mr_style_stl_id' => $style->stl_id,
                            'mr_material_category_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                            'mr_cat_item_id' => $item_value['item_id'] ?? null,
                            'mr_supplier_sup_id' => $request->supplier ?? null,
                        ]);
                    }
                }

                foreach ($style_data['items'] as $item_value) {
                    $mr_foc_item = MrFocItem::updateOrCreate(
                        ['id' => $item_value['id'] ?? null, 'mr_foc_id' => $id],
                        [
                            'item_id' => $item_value['item_id'],
                            'article_id' => $item_value['article_id'],
                            'color_id' => $item_value['color_id'],
                            'description' => $item_value['description'],
                            'unit_price' => $item_value['unit_price'],
                            'qty' => $item_value['qty'],
                            'garments_qty' => $item_value['garments_qty'] ?? null,
                            'uom_id' => $item_value['uom_id'],
                            'value' => $item_value['value'],
                            'style_id' => $style->stl_id,
                            'group' => $style_key,
                        ]
                    );
                    if (isset($item_value['id'])) {
                        $new_mr_foc_item_ids[] = $item_value['id'];
                    }

                    // if (isset($request->tt) && $request->tt == "Yes") {
                    //     if (!isset($mr_foc->cm_pi_master_id)) {
                    //         $total_pi_qty += isset($item_value['qty']) ? (float)$item_value['qty'] : 0;
                    //         $total_pi_value += isset($item_value['value']) ? (float)$item_value['value'] : 0;

                    //         DB::table('cm_pi_details')->insert([
                    //             'order_id' => $mr_foc_item->order_id,
                    //             'mr_supplier_sup_id' => $request->supplier ?? null,
                    //             'mr_order_bom_costing_booking_id' => $mr_foc_item->mr_order_bom_costing_booking_id,
                    //             'mr_cat_item_mcat_id' => $item[$item_value['item_id']]->mcat_id ?? null,
                    //             'mr_cat_item_id' => $item_value['item_id'] ?? null,
                    //             'clr_id' => $item_value['color_id'] ?? null,
                    //             'art_id' => $item_value['article_id'] ?? null,
                    //             'uom' => $item_value['uom_id'] ?? null,
                    //             'consumption' => 1,
                    //             'req_qty' => $item_value['qty'] ?? null,
                    //             'booking_qty' => $item_value['qty'] ?? null,
                    //             'pi_qty' => $item_value['qty'] ?? null,
                    //             'booking_id' => $mr_foc_item->booking_id ?? null,
                    //             'pi_id' => $cm_pi_master_id ?? null,
                    //             'pi_unit_price' => $item_value['unit_price'] ?? null,
                    //             'pi_value' => $item_value['value'] ?? null,
                    //             'bk_consumption' => 1,
                    //             'bk_unit_price' => $item_value['unit_price'] ?? null,
                    //             'bk_value' => $item_value['value'] ?? null,
                    //             'depends_on' => 0,
                    //             'garments_qty' => $item_value['qty'],
                    //             'description' => $item_value['description'],
                    //             'foc_item_id' => $mr_foc_item->id,
                    //         ]);
                    //     }
                    // }
                }
            }

            $removed_mr_foc_item_ids = array_diff($mr_foc_item_ids->toArray(), $new_mr_foc_item_ids);
            DB::table('mr_foc_item')->whereIn('id', $removed_mr_foc_item_ids)->delete();
            if (isset($request->tt) && $request->tt == "Yes") {
                if ($mr_foc->tt_type == "0") {
                    // DB::table('cm_pi_master')->where('id', $cm_pi_master_id)->update([
                    //     'total_pi_value' => $total_pi_value,
                    //     'total_pi_qty' => $total_pi_qty,
                    // ]);
                    $getProcess = CmPiMaster::getTTProcess();
                    if ($getProcess != null && count($getProcess->active_process) > 0) {
                        $firstStage = $getProcess->active_process[0];
                        $approval = [
                            'process_id' => $firstStage->id,
                            'approval_name' => 'pi_tt_payment',
                            'description' => 'PI TT Payment Approval',
                            'subject_type' => 'App\Models\Commercial\CmPiMaster',
                            'subject_id' => $cm_pi_master_id,
                            'causer_type' => 'App\User',
                            'position' => 1,
                            'stage_status' => $firstStage->serial,
                            'permission' => $firstStage->permission,
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s')
                        ];

                        $mail_notification_data = $approval;
                        $mail_notification_data['notifiable_type'] = 'pi_tt_payment';
                        $mail_notification_data['mail_subject'] = $pi_master->pi_no . ' TT Payment Approval Notification';
                        $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"' . $pi_master->pi_no . '"</b> is
                        pending for TT payment approval process. Please kindly click the below button to complete the approval process.';

                        $notified_users = [];

                        $users = User::permission($firstStage->permission)->get();
                        if (!$users->isEmpty()) {
                            foreach ($users as $user) {
                                array_push($notified_users, $user->id);
                                $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email=' . $user->email . '&&_token=' . base64_encode('pi_tt_payment'));
                                $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                            }
                        }
                        $approval['notified_id'] = implode(",", $notified_users);
                        MrCommonApproval::insertOrIgnore($approval);
                        Cache::forget('typewise_approval_count');
                    }
                }
            }

            $data["btn_link"] = url("commercial/import/foc_entry_list");

            $data["subject"] = "FOC No. $mr_foc->foc_no Update";
            $data['body'] = 'This is to inform you that a new FOC No. <b>"' . $mr_foc->foc_no . '"</b> has been updated by <b>' . auth()->user()->name . '</b>.';
            $users = User::permission("FOC Created Notification")->get();

            if (!$users->isEmpty()) {
                foreach ($users as $user) {
                    $user->notify(
                        (new NotifyWithEmail($data))->delay(
                            now()->addSeconds(2)
                        )
                    );
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Foc Tracking Updated';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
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

    public function get_style(Request $request)
    {
        try {
            $data['style'] = Style::
            leftJoin('mr_season as s','mr_style.mr_season_se_id','s.se_id')
            ->select('mr_style.*',DB::raw("CONCAT_WS('-', stl_no, s.se_name, stl_year) as stl_no"))
            ->where('mr_buyer_b_id', $request->buyer_id)->get();

            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
            return $data;
        }
    }
    public function get_article(Request $request)
    {
        try {
            $data['article'] = collect(article_by_id())->where('mr_supplier_sup_id', $request->supplier_id) ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
            return $data;
        }
    }
    public function get_sales_contract(Request $request)
    {
        try {
            $data['sales_contract'] = DB::table('cm_sales_contract')->where('mr_buyer_b_id', $request->buyer_id)
                // ->where('hr_unit_id', $request->unit_id)
                ->get();
            if ($data['sales_contract']->count() == 0) {
                $data['sales_contract'] = DB::table('cm_sales_contract')->get();
            }
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
            return $data;
        }
    }
    public function autoCode()
    {
        $length = 8;
        $randstr = "";
        srand((float) microtime() * 1000000);
        //our array add all letters and numbers if you wish
        $chars = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        for ($rand = 1; $rand <= $length; $rand++) {
            $random = rand(0, count($chars) - 1);
            $randstr .= $chars[$random];
        }
        return ($randstr . date('ymd'));
    }
}
