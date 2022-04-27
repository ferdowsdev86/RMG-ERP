<?php

namespace App\Http\Controllers\Merch;


use App\Exports\Merch\StyleBomExport;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrPoBomOtherCosting;
use App\Models\Merch\MrPoOperationNCost;
use App\Models\Merch\OrderBOM;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\PoBOM;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\ProductSize;
use App\Models\Merch\PurchaseOrder;
use App\Models\Merch\StyleSizeGroup;
use App\Repository\Merch\PoRepository;
use DB, Validator;
use Illuminate\Http\Request;

use Yajra\DataTables\DataTables;

class POController extends Controller
{
    protected $po;

    public function __construct(PoRepository $po)
    {
        ini_set('zlib.output_compression', 1);
        $this->po = $po;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view("merch.po.list");
    }

    public function list()
    {

        if (auth()->user()->hasRole('merchandiser')) {
            $lead_associateId[] = auth()->user()->associate_id;
            $team_members = DB::table('hr_as_basic_info as b')
                ->where('associate_id', auth()->user()->associate_id)
                ->leftJoin('mr_excecutive_team', 'b.as_id', 'mr_excecutive_team.team_lead_id')
                ->leftJoin('mr_excecutive_team_members', 'mr_excecutive_team.id', 'mr_excecutive_team_members.mr_excecutive_team_id')
                ->pluck('member_id');
            $team_members_associateId = DB::table('hr_as_basic_info as b')
                ->whereIn('as_id', $team_members)
                ->pluck('associate_id');
            $team = array_merge($team_members_associateId->toArray(), $lead_associateId);
        } elseif (auth()->user()->hasRole('merchandising_executive')) {
            $executive_associateId[] = auth()->user()->associate_id;

            $teamid = DB::table('hr_as_basic_info as b')
                ->where('associate_id', auth()->user()->associate_id)
                ->leftJoin('mr_excecutive_team_members', 'b.as_id', 'mr_excecutive_team_members.member_id')
                ->pluck('mr_excecutive_team_id');
            $team_lead = DB::table('mr_excecutive_team')
                ->whereIn('id', $teamid)
                ->leftJoin('hr_as_basic_info as b', 'mr_excecutive_team.team_lead_id', 'b.as_id')
                ->pluck('associate_id');
            $team_members_associateId = DB::table('mr_excecutive_team_members')
                ->whereIn('mr_excecutive_team_id', $teamid)
                ->leftJoin('hr_as_basic_info as b', 'mr_excecutive_team_members.member_id', 'b.as_id')
                ->pluck('associate_id');
            $team = array_merge($team_members_associateId->toArray(), $team_lead->toArray());
        } else {
            $team = [];
        }
        $getBuyer = buyer_by_id();
        $getUnit = unit_by_id();
        $getSeason = season_by_id();
        $getCountry = country_by_id();
        $getColor = material_color_by_id();

        $orderData = DB::table('mr_order_entry');
        $getOrderSql = $orderData->toSql();

        $styleData = DB::table('mr_style');
        $styleSqlData = $styleData->toSql();

        $queryData = DB::table('mr_purchase_order AS po')
            ->select([
                "o.order_id", "o.order_code", "o.mr_buyer_b_id", "o.unit_id", "o.created_by", 'po.po_no', 'po.po_qty', 'po.remarks', 'po.po_ex_fty', 'po.po_delivery_country', 'po.country_fob', 'po.clr_id', 'po.po_id', 'stl.stl_no'
            ])
            ->whereIn('o.mr_buyer_b_id', auth()->user()->buyer_permissions());
        if (!empty($team)) {
            $queryData->whereIn('o.created_by', $team);
        }
        $queryData->join(DB::raw('(' . $getOrderSql . ') AS o'), function ($join) use ($orderData) {
            $join->on('o.order_id', 'po.mr_order_entry_order_id')->addBinding($orderData->getBindings());
        })->join(DB::raw('(' . $styleSqlData . ') AS stl'), function ($join) use ($styleData) {
            $join->on('stl.stl_id', "o.mr_style_stl_id")->addBinding($styleData->getBindings());
        })->orderBy('o.order_id', 'DESC')->orderBy('po.po_id', 'desc');

        $data = $queryData->get();
        // dd($data);
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('b_name', function ($data) use ($getBuyer) {
                return $getBuyer[$data->mr_buyer_b_id]->b_name ?? '';
            })
            ->addColumn('hr_unit_name', function ($data) use ($getUnit) {
                return $getUnit[$data->unit_id]['hr_unit_name'] ?? '';
            })
            ->addColumn('po_color', function ($data) use ($getColor) {
                return $getColor[$data->clr_id]->clr_name ?? '';
            })
            ->addColumn('po_country', function ($data) use ($getCountry) {
                $country = $getCountry[$data->po_delivery_country]->cnt_name ?? '';
                $remarks = $data->remarks ? '-' . $data->remarks : '';
                return $country . $remarks;
            })

            ->editColumn('po_ex_fty', function ($data) {
                return custom_date_format($data->po_ex_fty);
            })
            /*            ->addColumn('action', function ($data) {
                            $action_buttons = "<div class=\"btn-group\">
                                <a href='".url('merch/po/').'/'.$data->po_id.'/edit'."' class=\"btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"PO Edit\">
                                <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
                                </a>
                                <a href='".url("merch/po-bom/$data->po_id")."' class=\"btn btn-xs btn-primary\" data-toggle=\"tooltip\" title=\"PO BOM\">
                                <i class=\"las la-clipboard-list\"></i>
                                </a>
                                <a href='".url("merch/po-costing/$data->po_id")."' class=\"btn btn-xs btn-primary text-white\" data-toggle=\"tooltip\" title=\"PO Costing\">
                                <i class=\"las la-file-invoice-dollar\"></i>
                                </a>

                                </div>";
                            return $action_buttons;
                        })*/

            ->addColumn('action', function ($data) {

                $action_buttons = "<center><div class=\"btn-group\">

        <a type=\"button\" class=\" dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" title=\"Action\">
            <i class=\"las la-cog\"></i>
        </a>
                    <div class=\"dropdown-menu\">
                    <a href='" . url('merch/po/') . '/' . $data->po_id . '/edit' . "' class=\" dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"PO Edit\">
                    <center>
                    <i class=\" ace-icon fa fa-pencil bigger-120\"></i>
                    </center>
                    </a>
                    <a href='" . url("merch/po-bom/$data->po_id") . "' class=\"dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"PO BOM\">
                    <center>
                    <i class=\"las la-clipboard-list\"></i>
                    </center>
                    </a>
                    <a href='" . url("merch/po-costing/$data->po_id") . "' class=\" dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"PO Costing\">
                    <center>
                    <i class=\"las la-file-invoice-dollar\"></i>
                    </center>
                    </a>
                    <a href='" . url("merch/po-profile/$data->po_id") . "' class=\"dropdown-item btn btn-sm text-white \" data-toggle=\"tooltip\" title=\"View PO\">
                    <center>
                    <i class=\"las la-eye icon-action\"></i>
                    </center>
                    </a>
        </div>
      </div>
      </center>";

                return $action_buttons;
            })
            ->rawColumns(['order_code', 'order_ref_no', 'hr_unit_name', 'b_name', 'se_name', 'stl_no', 'order_qty', 'order_delivery_date', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('merch.po.create');
    }

    public function orderWise(Request $request)
    {
        $input = $request->all();
        if (!isset($input['order_id']) || $input['order_id'] == null) {
            toastr()->error("Order Not Found!");
            return back();
        }
        try {
            $order = OrderEntry::orderInfoWithStyle($input['order_id']);
            if ($order == null || $order->style == null) {
                toastr()->error("Order Not Found!");
                return back();
            }

            $sizeGroup = StyleSizeGroup::getSizeGroupIdStyleWise($order->style->stl_id);
            $getSizeGroup = [];
            if ($sizeGroup != null) {
                $getSizeGroup = ProductSize::getProductSizeGroupIdWiseInfo($sizeGroup);
            }
            $sizeValue = collect($getSizeGroup)->pluck('value', 'mr_product_pallete_name');
            $totalPoQty = PurchaseOrder::getPoOrderSumQtyOrderIdWise($order->order_id);
            $totalPoQty = $totalPoQty ?? 0;
            $orderNo = $input['order_id'];


            $polist = DB::table('mr_purchase_order as a')
                ->select('a.po_id as id', 'a.po_no as PO', 'b.clr_name as Color', 'c.cnt_name as Country', 'd.port_name as Port', 'a.po_qty as Quantity', 'a.po_ex_fty as Exfactory_Date')
                ->leftjoin('mr_material_color as b', 'b.clr_id', 'a.clr_id')
                ->leftjoin('mr_country as c', 'c.cnt_id', 'a.po_delivery_country')
                ->leftjoin('cm_port as d', 'd.id', 'a.port_id')
                ->where('a.mr_order_entry_order_id', $orderNo)
                ->orderBy('a.po_id', 'desc')
                ->get();



            return view('merch.po.create', compact('input', 'order', 'getSizeGroup', 'sizeValue', 'totalPoQty', 'polist'));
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
        $data['type'] = 'error';
        $data['value'] = [];
        //         return $input;
        DB::beginTransaction();
        try {
            // PO create
            $getPo = PurchaseOrder::getPOCheckUniqueWiseExists($input);
            if ($getPo == true) {
                $data['message'] = "PO Already Exists";
                return $data;
            }
            // dd($getPo);
            // Order BOM other costing
            $orderOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($input['order_id']);
            // PO create
            $input['country_fob'] = $orderOtherCosting->agent_fob;
            $input['mr_order_entry_order_id'] = $input['order_id'];
            $poId = PurchaseOrder::create($input)->po_id;
            // mr_po_size_qty create & check
            foreach ($input['size_group'] as $key => $value) {
                if ($value != "0" || $value != 0) {
                    DB::table('mr_po_size_qty')->insert([
                        'po_id' => $poId,
                        'mr_product_size_id' => $key,
                        'qty' => $value
                    ]);
                }
            }
            // Order BOM & Costing info
            $getOrderBOMCosting = OrderBOM::getOrderWiseItem($input['order_id'], 'all')->toArray();

            // PO BOM create
            $poBOMCosting = collect($getOrderBOMCosting)->map(function ($q) use ($poId) {
                $data = collect($q)->toArray();
                $data['ord_bom_id'] = $data['id'];
                $data['gmt_qty'] = $data['garments_qty'];
                $data['po_id'] = $poId;
                $data['created_by'] = auth()->user()->id;
                unset($data['id'], $data['stl_bom_id']);
                return $data;
            });
            PoBOM::insert($poBOMCosting->toArray());

            // Order Special operation
            $getOrderSP = OrderOperationNCost::getOrderIdWiseOperation($input['order_id'], 2)->toArray();
            // PO Special operation create
            $poSP = collect($getOrderSP)->map(function ($q) use ($input, $poId) {
                $data = collect($q)->toArray();
                $data['po_id'] = $poId;
                $data['clr_id'] = $input['clr_id'];
                $data['created_by'] = auth()->user()->id;
                unset($data['order_op_id']);
                return $data;
            });
            MrPoOperationNCost::insert($poSP->toArray());

            // PO BOM other costing
            $poOtherCosting = collect($orderOtherCosting)->toArray();
            $poOtherCosting['po_id'] = $poId;
            $poOtherCosting['clr_id'] = $input['clr_id'];
            unset($poOtherCosting['id']);

            MrPoBomOtherCosting::insert($poOtherCosting);
            // total PO qty
            $data['poqty'] = PurchaseOrder::getPoOrderSumQtyOrderIdWise($input['order_id']);
            $data['type'] = 'success';
            $data['message'] = "PO Successfully Save.";
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            //dd($e);
            $bug = $e->getMessage();
            $data['message'] = $bug;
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
            $getPort = DB::table('cm_port')
                ->where('cnt_id', $po->po_delivery_country)
                ->pluck('port_name', 'id');

            $order = OrderEntry::orderInfoWithStyle($po->mr_order_entry_order_id);

            $polist = DB::table('mr_purchase_order as a')
                ->select('a.po_id as id', 'a.po_no as PO', 'b.clr_name as Color', 'c.cnt_name as Country', 'd.port_name as Port', 'a.po_qty as Quantity', 'a.po_ex_fty as Exfactory_Date')
                ->leftjoin('mr_material_color as b', 'b.clr_id', 'a.clr_id')
                ->leftjoin('mr_country as c', 'c.cnt_id', 'a.po_delivery_country')
                ->leftjoin('cm_port as d', 'd.id', 'a.port_id')
                ->where('a.mr_order_entry_order_id', $order->order_id)
                ->orderBy('a.po_id', 'desc')
                ->get();


            if ($order == null || $order->style == null) {
                toastr()->error("Order Not Found!");
                return back();
            }
            $sizeGroup = StyleSizeGroup::getSizeGroupIdStyleWise($order->style->stl_id);

            $getSizeGroup = [];
            if ($sizeGroup != null) {
                $getSizeGroup = ProductSize::getProductSizeGroupIdWiseInfo($sizeGroup);
            }

            $poSizeQty = PoSizeQty::getPoSizeQtyPoIdWise($id);
            $poSizeKey = collect($poSizeQty)->keyBy('mr_product_size_id');
            $getSizeGroup = collect($getSizeGroup)->map(function ($size) use ($poSizeKey) {
                if (isset($poSizeKey[$size->id])) {
                    // return ($size);
                    $size->value = $poSizeKey[$size->id]->qty;
                }

                return $size;
            });
            $totalPoValue = collect($getSizeGroup)->sum('value');

            $sizeValue = collect($getSizeGroup)->pluck('value', 'mr_product_pallete_name');
            $totalPoQty = PurchaseOrder::getPoOrderSumQtyOrderIdWise($order->order_id);
            $totalPoQty = $totalPoQty ?? 0;

            return view('merch.po.edit', compact('polist', 'po', 'order', 'getSizeGroup', 'sizeValue', 'totalPoQty', 'totalPoValue', 'getPort'));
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
        $data['type'] = 'error';
        $data['value'] = [];
        DB::beginTransaction();
        try {
            // PO create
            $checkPo = PurchaseOrder::getPoInfoConditionWise($input);
            if ($checkPo != null) {
                if ($checkPo->po_id != $id) {
                    $data['message'] = "PO Already Exists";
                    return $data;
                }
            }
            // Order BOM other costing
            $orderOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($input['order_id']);
            // PO create
            $getPo = PurchaseOrder::findOrFail($id);
            $getPo->update($input);
            // mr_po_size_qty update, delete & check

            foreach ($input['size_group'] as $key => $value) {
                if ($value != "0" && $value != 0) {
                    PoSizeQty::updateOrCreate(
                        [
                            'po_id' => $id,
                            'mr_product_size_id' => $key
                        ],
                        [
                            'qty' => $value
                        ]
                    );
                } else {
                    DB::table('mr_po_size_qty')
                        ->where('po_id', $id)
                        ->where('mr_product_size_id', $key)
                        ->delete();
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
        DB::beginTransaction();
        try {
            $purchaseOrder = PurchaseOrder::findOrFail($id);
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
            DB::commit();
            $this->logFileWrite("Purchase Order Deleted - ".auth()->user()->id, $id);
            toastr()->success("Purchase Order  Deleted Successfully!!");
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }



    public function process(Request $request)
    {
        $result['type'] = 'error';
        if(isset($request->multi_file)){
            $validator = Validator::make($request->all(), [
                'size_color_file' => 'required|mimes:xlsx,pdf',
                'purchase_order_file' => 'required|mimes:xlsx,pdf',
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'size_color_file' => 'required|mimes:xlsx,pdf'
            ]);
        }

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $result['message'] = $message;
            }
            return $result;
        }

        try {
            return $this->po->pdfProcess($request);
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
            return $result;
        }







        $input = $request->all();
        $result['type'] = 'error';
        // return $input;
        try {
            if ($request->file('file')) {
                $parser = new \Smalot\PdfParser\Parser();
                $pdf    = $parser->parseFile($request->file('file'));

                $data = [];
                $pages  = $pdf->getPages();
                $flag = 0;
                foreach ($pages as $page) {
                    if (strpos($page->getText(), 'Comp Sizes Comp Qty') !== false) {
                        $variable = $page->getText();
                        $b = explode('size level', $variable);
                        $d = $b[1];
                        if (strpos($d, 'This Purchase Order') !== false) {
                            $l = substr($d, 0, strpos($d, "This Purchase Order"));
                        } else {
                            $l = $d;
                        }
                        if ($l != ' ') {
                            $dataReplace = preg_replace('~-{2,}~', '--', $l);
                            $dataExlode = explode('--', $dataReplace);
                            $dataFilter = array_filter(array_map('trim', $dataExlode));
                            if ($flag == 0) {
                                $flag = 1;
                                $firstIndex = explode(' ', $dataFilter[0]);
                                $dataFilter[0] = end($firstIndex);
                                if (count($dataFilter) > 4) {
                                    $newArray = [];
                                    $firstReInd = $this->replaceVal(count($dataFilter), 5, 1);
                                    $otherReInd = $firstReInd * 2;
                                    for ($i = 0; $i < count($dataFilter); $i++) {
                                        if ($i == $firstReInd) {
                                            $firstExlop = explode(' ', $dataFilter[$i]);
                                            if (count($firstExlop) > 0) {
                                                $newArray[] = ($firstExlop[0]);
                                                array_shift($firstExlop);
                                                $newArray[] = implode(' ', $firstExlop);
                                            } else {
                                                $newArray[] = $dataFilter[$i];
                                            }
                                        } elseif ($i == $otherReInd) {
                                            $otherReInd = $otherReInd + $firstReInd;
                                            $otherExlop = explode(' ', $dataFilter[$i]);
                                            if (count($otherExlop) > 0) {
                                                $lastIn = end($otherExlop);
                                                array_pop($otherExlop);
                                                $newArray[] = implode(' ', $otherExlop);
                                                $newArray[] = $lastIn;
                                            } else {
                                                $newArray[] = $dataFilter[$i];
                                            }
                                        } else {
                                            $newArray[] = $dataFilter[$i];
                                        }
                                    }

                                    $dataFilter = array_filter($newArray);
                                }
                                $fidata = $dataFilter;
                            } else {
                                $fidata = $dataFilter;
                            }
                            $datasi = preg_replace('/-+/', '', $fidata);
                            $datarspace = array_map('rtrim', $datasi);
                            $data[] = preg_replace('/\s\s+/', 'x', $datarspace);
                        }
                    }
                }
                $data = array_filter($data); // remove empty array
                // return $data;
                $result = [];
                foreach ($data as $key => $value) {
                    $arrayDivision = count($value) / 4;
                    $arraySeperate = array_chunk($value, $arrayDivision);
                    $arrayCombine = array_combine($arraySeperate[1], $arraySeperate[2]);
                    $result = array_replace_recursive($result, $arrayCombine);
                }
                // return $result;
                $result['value'] = $result;
            } else {
                $data = $input['pdf_data'];
                $checkSpace = str_replace(' ', 'x', $data);
                $checkNewLine = trim(preg_replace('/\s\s+/', '-', $checkSpace));
                $checkCharacterRemove = preg_replace('~-{2,}~', '-', $checkNewLine);
                $checkCharacterRemove = str_replace(array("\n", "\r"), '-', $checkCharacterRemove);

                $textExplode = array_filter(explode('-', $checkCharacterRemove));
                $arrayDivision = count($textExplode) / 2;
                $arraySeperate = array_chunk($textExplode, $arrayDivision);
                $arrayCombine = array_combine($arraySeperate[0], $arraySeperate[1]);
                $result['value'] = $arrayCombine;
            }

            $result['type'] = 'success';
            return $result;
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function replaceVal($countValue, $inc, $num)
    {
        if ($countValue == $inc) {
            return $num;
        } else {
            $inc = $inc + 4;
            $num = $num + 1;
            return $this->replaceVal($countValue, $inc, $num);
        }
    }

    public function sizeBreakdown(Request $request)
    {
        $input = $request->all();
        try {
            $getPoList = PurchaseOrder::getPOListOrderIdWise($input['order_id']);
            $order = OrderEntry::orderInfoWithStyle($input['order_id']);
            $pagesize = 'size-breakdown';
            $sizeGroup = StyleSizeGroup::getSizeGroupIdStyleWise($order->style->stl_id);
            // $getSizeGroup = [];
            // if($sizeGroup != null){
            //     $getSizeGroup= ProductSize::getProductSizeGroupIdWiseInfo($sizeGroup);
            // }
            // $getSizeGroup = array_chunk($getSizeGroup->toArray(), 5);
            $getPoId = collect($getPoList)->pluck('po_id');
            // PO id wise size qty
            // $getPOSize = DB::table('mr_po_size_qty')
            // ->whereIn('po_id', $getPoId)
            // ->get()
            // ->groupBy('po_id', true)
            // ->map(function($q) {
            //     return collect($q)->pluck('qty','mr_product_size_id');
            // });
            $getPoSizeQty = DB::table('mr_po_size_qty')
                ->whereIn('po_id', $getPoId)
                ->get();
            $getPOSize = collect($getPoSizeQty)->groupBy('po_id', true)->map(function ($q) {
                return collect($q)->pluck('qty', 'mr_product_size_id');
            });
            $uniqueSizeQty = collect($getPoSizeQty)->groupBy('mr_product_size_id', true)->map(function ($q) {
                return collect($q)->sum('qty');
            });
            return view('merch.po.order_wise_list', compact('getPoList', 'order', 'pagesize', 'getPOSize', 'uniqueSizeQty'));
        } catch (\Exception $e) {

            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return 'error';
        }
    }

    public function getPoProfile($id)
    {
        try {
            // PO Information
            $po = PurchaseOrder::where('po_id', $id)->first();
            $country = collect(country_by_id())->where('cnt_id', $po->po_delivery_country)->first();
            $materialColor = collect(material_color_by_id());
            $color = $materialColor->where('clr_id', $po->clr_id)->first();
            $port = DB::table('mr_port')->where('id', $po->port_id)->first();

            $buyer = collect(buyer_by_id())->pluck('b_name', 'b_id');
            $unit = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $orderData = DB::table('mr_order_entry')
                ->join('mr_style', 'mr_order_entry.mr_style_stl_id', '=', 'mr_style.stl_id')
                ->where('mr_order_entry.order_id', $po->mr_order_entry_order_id)
                ->select('mr_order_entry.*',  'mr_style.stl_no as style_no')
                ->first();
            if ($orderData != null) {
                $orderData->unit_name = $unit[$orderData->unit_id] ?? '';
                $orderData->buyer_name = $buyer[$orderData->mr_buyer_b_id] ?? '';
            }

            //Size Breakdown
            $poSizeQty = collect(DB::table('mr_po_size_qty')->where('po_id', $id)->get());
            $product_size_ids = $poSizeQty->pluck('mr_product_size_id');
            $productSize = collect(size_by_id())->whereIn('id', $product_size_ids);

            $sizeQty = $productSize->map(function ($item) use ($poSizeQty) {
                $q = collect($item)->toArray();
                $q['qty'] = $poSizeQty->where('mr_product_size_id', $item->id)->first()->qty ?? null;
                return $q;
            });



            //bom information
            // $poBoms = PoBOM::with('category', 'item', 'supplier', 'article', 'materialColor')->where('po_id', $po->po_id)->get();






            // bom and costing information;
            $poBomNCosting = DB::table("mr_po_bom_costing_booking")
                ->where('mr_po_bom_costing_booking.po_id', $id)
                ->get();

            $materialCategory = collect(item_category_by_id());
            $catItem = collect(item_by_id());
            $supplier = collect(supplier_by_id());
            $article = collect(article_by_id());

            if ($poBomNCosting != null) {
                $poBomNCosting = $poBomNCosting->map(function ($item) use ($materialCategory, $catItem, $supplier, $article, $materialColor) {
                    $q = collect($item)->toArray();
                    $q['mcat_id'] = $materialCategory[$q['mr_material_category_mcat_id']]->mcat_id ?? '0';
                    $q['mcat_name'] = $materialCategory[$q['mr_material_category_mcat_id']]->mcat_name ?? '';

                    $q['item_name'] = $catItem[$q['mr_cat_item_id']]->item_name ?? '';
                    $q['item_code'] = $catItem[$q['mr_cat_item_id']]->item_code ?? '';
                    $q['dependent_on'] = $catItem[$q['mr_cat_item_id']]->dependent_on ?? '';
                    $q['mr_material_sub_cat_id'] = $catItem[$q['mr_cat_item_id']]->mr_material_sub_cat_id ?? '';
                    $q['description'] = $catItem[$q['mr_cat_item_id']]->description ?? '';
                    $q['tab_index'] = $catItem[$q['mr_cat_item_id']]->tab_index ?? '';

                    $q['sup_id'] = $supplier[$q['mr_supplier_sup_id']]->sup_id ?? '';
                    $q['cnt_id'] = $supplier[$q['mr_supplier_sup_id']]->cnt_id ?? '';
                    $q['sup_name'] = $supplier[$q['mr_supplier_sup_id']]->sup_name ?? '';
                    $q['sup_address'] = $supplier[$q['mr_supplier_sup_id']]->sup_address ?? '';
                    $q['sup_type'] = $supplier[$q['mr_supplier_sup_id']]->sup_type ?? '';
                    $q['status'] = $supplier[$q['mr_supplier_sup_id']]->status ?? '';
                    $q['unit_id'] = $supplier[$q['mr_supplier_sup_id']]->unit_id ?? '';

                    $q['art_name'] = $article[$q['mr_article_id']]->art_name ?? '';
                    $q['composition'] = $article[$q['mr_article_id']]->composition ?? '';
                    $q['construction'] = $article[$q['mr_article_id']]->construction ?? '';

                    $q['clr_name'] = $materialColor[$q['clr_id']]->clr_name ?? '';
                    $q['clr_code'] = $materialColor[$q['clr_id']]->clr_code ?? '';
                    $q['clr_description'] = $materialColor[$q['clr_id']]->clr_description ?? '';





                    return $q;
                });
            }


            $poCatMcatFabs = $poBomNCosting->where('mr_material_category_mcat_id', 1);
            $poCatMcatSwings = $poBomNCosting->where('mr_material_category_mcat_id', 2);
            $poCatMcatFinishing = $poBomNCosting->where('mr_material_category_mcat_id', 3);

            $special_operations = DB::table("mr_po_operation_n_cost AS oc")
                ->leftJoin("mr_operation AS o", "oc.mr_operation_opr_id", "=", "o.opr_id")
                ->where("oc.po_id", $id)
                ->where("oc.opr_type", 2)
                ->get();

            $other_cost = MrPoBomOtherCosting::getOpIdWisePoOtherCosting($id);

            return view('merch.po.po_profile', compact(
                'po',
                'country',
                'color',
                'orderData',
                'port',

                'sizeQty',

                'poCatMcatFabs',
                'poCatMcatSwings',
                'poCatMcatFinishing',
                'special_operations',
                'other_cost'
            ));
        } catch (\Exception $e) {

            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return 'error';
        }
    }



    // public function bomSingleView(Request $request, $id){
    //     try {
    //         $data = [];


    //         $data['po_bom'] = DB::table('mr_po_bom_costing_booking as p')
    //             ->join('mr_order_bom_costing_booking as o', 'o.id', '=', 'p.ord_bom_id')
    //             ->join('mr_stl_bom_n_costing as s', 'o.stl_bom_id', '=', 's.id')

    //             ->join('mr_material_category as c', 'p.mr_material_category_mcat_id', '=', 'c.mcat_id')
    //             ->join('mr_cat_item as d', 'p.mr_cat_item_id', '=', 'd.id')
    //             ->join('mr_material_color as  mmc', 'p.clr_id', '=', 'mmc.clr_id')
    //             ->join('mr_supplier as ms', 'p.mr_supplier_sup_id', '=', 'ms.sup_id')
    //             ->join('mr_article as ma', 'p.mr_article_id', '=', 'ma.id')
    //             ->select('p.depends_on','p.id', 'c.mcat_name', 'mmc.clr_name', 'ms.sup_name', 'ma.art_name',
    //                 'd.item_name', 'p.mr_material_category_mcat_id AS mcat_id', 'p.mr_cat_item_id', 'p.item_description', 'p.clr_id', 'p.size', 'p.mr_supplier_sup_id', 'p.mr_article_id', 'p.uom', 'p.consumption', 'p.bom_term', 'p.precost_fob', 'p.precost_lc', 'p.precost_freight', 'p.precost_unit_price', 'p.extra_percent','p.gmt_qty', DB::raw('(p.consumption/100)*p.extra_percent AS qty'), DB::raw('((p.consumption/100)*p.extra_percent)+p.consumption AS total'),DB::raw('ceil((((p.consumption/100)*p.extra_percent)+p.consumption)*p.gmt_qty) AS requiredqty'), 'p.sl', 'p.depends_on', 'p.order_id', 'p.ord_bom_id', 'p.po_id','p.thread_brand', DB::raw('(((s.consumption / 100) * s.extra_percent) + s.consumption) + s.precost_unit_price as style_cost'), 's.precost_unit_price as style_unit_price', 'o.stl_bom_id', DB::raw('(((o.consumption / 100) * o.extra_percent) + o.consumption) + o.precost_unit_price as order_cost'))
    //             ->where('p.po_id', $id)
    //             ->orderBy('p.sl', 'asc')
    //             ->get();

    //         $getOrderID = $data['po_bom'][1]->order_id;


    /*            $data['order'] =  DB::table('mr_order_entry as a')
                ->join('mr_buyer as b','b.b_id', '=', 'a.mr_buyer_b_id')
                ->join('hr_unit as c','c.hr_unit_id', '=', 'a.unit_id')
                ->join('mr_season as d','d.se_id', '=', 'a.mr_season_se_id')
                ->join('mr_style as e','e.stl_id', '=', 'a.mr_style_stl_id')
                //->join('mr_purchase_order as p','p.po_id', '=', '38')
                ->join('mr_material_color as m','m.clr_id', '=', 'p.clr_id')
                ->join('mr_country as n','n.cnt_id', '=', 'p.po_delivery_country')
                ->join('cm_port as cp','cp.id', '=', 'p.port_id')
                ->select('a.order_code', 'a.order_qty', 'b.b_name', 'a.order_ref_no',
                    'c.hr_unit_name', 'a.order_delivery_date', 'd.se_name', 'e.stl_no', 'p.po_no',
                    'p.po_qty', 'p.po_ex_fty', 'n.cnt_name', 'm.clr_name', 'cp.port_name')
                ->where("order_id", $getOrderID)
                ->where("p.po_id", $id)
                ->first();*/

    // $data['orderCollect'] = DB::select(DB::raw("select a.order_code, a.order_qty, b.b_name, a.order_ref_no,
    // c.hr_unit_name, a.order_delivery_date, d.se_name, e.stl_no,
    // p.po_no, p.po_qty, p.po_ex_fty, n.cnt_name, m.clr_name, cp.port_name
    // from `mr_order_entry` as a
    // inner join mr_buyer as b on b.b_id = a.mr_buyer_b_id
    // inner join hr_unit as c on c.hr_unit_id = a.unit_id
    // inner join mr_season as d on d.se_id = a.mr_season_se_id
    // inner join mr_style as e on e.stl_id = a.mr_style_stl_id
    // inner join mr_purchase_order as p on p.po_id = $id
    // inner join mr_material_color as m on m.clr_id = p.clr_id
    // inner join mr_country as n on n.cnt_id = p.po_delivery_country
    // inner join cm_port as cp on cp.id = p.port_id
    // where  `order_id` = $getOrderID"));

    //            $data['order'] = collect($data['orderCollect'])->first();

    //             //dd($orderInfo);

    //             if(isset($request->export)){
    //                 $filename = 'po-Bom';
    //                 $filename .= '.xlsx';
    //                 return Excel::download(new PoBomExport($data), $filename);
    //             }

    //         } catch (\Exception $e) {
    //             $bug = $e->getMessage();
    //             toastr()->error($bug);
    //             return back();
    //         }
    //     }
}
