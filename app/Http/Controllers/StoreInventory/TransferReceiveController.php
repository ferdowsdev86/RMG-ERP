<?php

namespace App\Http\Controllers\StoreInventory;

use Image;
use Exception;
use Validator;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\StoreInventory\GateIn;
use App\Services\Common\CommonService;
use App\Models\Commercial\ImportMaster;
use App\Exceptions\UserDisplayableException;
use App\Exports\StoreInventory\GateInExport;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionMaster;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\AccessoriesInspection;
use App\Exports\StoreInventory\TransferReceiveExport;
use App\Models\StoreInventory\InspectionFabricSummary;
use App\Exports\StoreInventory\GateIn\GateInDetailsExport;
use App\Http\Resources\StoreInventory\GateInDataTableCollection;

class TransferReceiveController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        return view('store_inventory/transfer_receives');
    }

    public function listData(Request $request)
    {
        // Start implementing manual pagination
        $page = 1;
        if ($request->has('page')) {
            $page = (int)$request->page;
        }

        $perPage = 10;
        $offset = ($perPage * $page) - $perPage;

        if ($request->has('per_page')) {
            $perPage = (int)$request->per_page;
        }

        $limit = $page * $perPage;

        $data = DB::table('mbm_production.pr_challan_master as m')
                    ->select(DB::raw("CASE WHEN m.unit_id = 1 THEN 'MBM' WHEN m.unit_id = 2 THEN 'CEIL' WHEN m.unit_id = 3 THEN 'AQL' END as source_unit"), 
                            "m.challan_no as transfer_challan_no", "m.challan_date", "m.destination", "m.total_rolls", "m.total_roll_qty", "m.gi_id", 
                            "m.new_gi_id", "gi.gate_in_code as new_gate_in_code", "gi.challan_no as gate_in_challan_no", "gi.status",
                            DB::raw("CASE WHEN gi.status = 0 THEN false ELSE true END as is_received"))
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "m.new_gi_id", "gi.id")
                    ->where('challan_type', 3) // transfered
                    ->where('gi.status', '<>', NULL)
                    ->orderBy('gi.status', 'ASC')
                    ->orderBy('m.created_at', 'DESC')
                    ->orderBy('m.challan_date', 'ASC');

        $totalRecords = $data->count();
        
        $data = $data->offset($offset)
                    ->limit($limit)
                    ->get();

        $sourceGateIn = $data->pluck('gi_id')->toArray();

        $sourceGateInCodes = DB::table("mbm_store_inventory.gate_in as gi")
                                ->select("id", "gate_in_code")->whereIn("gi.id", $sourceGateIn)
                                ->get()->keyBy('id')->toArray();
        
        $serial = $offset + 1;
        $data = $data->map(function ($_data) use ($sourceGateInCodes, &$serial) {
            $_data->serial = $serial;
            $_data->source_gate_in_code = $sourceGateInCodes[$_data->gi_id]->gate_in_code;
            $_data->source = (object)[
                'unit' => $_data->source_unit,
                'gate_in' => $_data->source_gate_in_code,
            ];
            $_data->destination = (object)[
                'unit' => $_data->destination,
                'gate_in' => $_data->new_gate_in_code,
            ];

            $serial++;

            return $_data;
        });

        $paginator = new LengthAwarePaginator($data, $totalRecords, $perPage, $page);
        $paginator->setPath(url()->current());
        $paginator->appends(['per_page' => $perPage]);

        return response()->json(extract_paginated_response($paginator->toArray()), 200);
    }

    private function _getData()
    {
        $data = DB::table('mbm_production.pr_challan_master as m')
                    ->select(DB::raw("CASE WHEN m.unit_id = 1 THEN 'MBM' WHEN m.unit_id = 2 THEN 'CEIL' WHEN m.unit_id = 3 THEN 'AQL' END as source_unit"), "m.challan_no as transfer_challan_no", "m.challan_date", "m.destination", "m.total_rolls", "m.total_roll_qty", "m.gi_id", "m.new_gi_id", "gi.gate_in_code as new_gate_in_code", "gi.challan_no as gate_in_challan_no", "gi.status")
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "m.new_gi_id", "gi.id")
                    ->where('challan_type', 3) // transfered
                    ->where('gi.status', '<>', NULL)
                    ->orderBy('gi.status', 'ASC')
                    ->orderBy('m.created_at', 'DESC')
                    ->orderBy('m.challan_date', 'ASC')->get();

        $sourceGateIn = $data->pluck('gi_id')->toArray();

        $sourceGateInCodes = DB::table("mbm_store_inventory.gate_in as gi")
                                ->select("id", "gate_in_code")->whereIn("gi.id", $sourceGateIn)
                                ->get()->keyBy('id')->toArray();

        $serial = 1;
        return collect($data)->map(function ($_data) use ($sourceGateInCodes, &$serial) {
            $_data->serial = $serial;
            $_data->source_gate_in_code = $sourceGateInCodes[$_data->gi_id]->gate_in_code;
            $_data->source = (object)[
                'unit' => $_data->source_unit,
                'gate_in' => $_data->source_gate_in_code,
            ];
            $_data->destination = (object)[
                'unit' => $_data->destination,
                'gate_in' => $_data->new_gate_in_code,
            ];

            $serial++;

            return $_data;
        });
    }

    public function exportCsv(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = $this->_getData();

        return Excel::download(new TransferReceiveExport($data), 'transfer-receive.csv');
    }

    public function exportExcel(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = $this->_getData();

        return Excel::download(new TransferReceiveExport($data), 'transfer-receive.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = $this->_getData();

        $pdf = Pdf::loadView('store_inventory.transferReceives.pdf', compact('data'))
                    ->setPaper('a4', 'landscape');

        return $pdf->download('transfer-receive.pdf');
    }

    public function exportPrint(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = $this->_getData();

        return view('store_inventory.transferReceives.print', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'challan_no' => 'required | unique:mysql_store_inventory.mbm_store_inventory.gate_in,challan_no,' . $id . ',import_master_id',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }
        DB::beginTransaction();
        try {
            $master_data = DB::table('mbmcomm.import_master as a')
                ->join('mbmcomm.btb_master as b', 'a.btb_master_id', 'b.id')
                ->leftJoin('mbmcomm.import_child as c', 'a.id', 'c.import_id')
                ->leftJoin('mbmcomm.import_child_pi as d', 'c.id', 'd.import_child_id')
                ->leftJoin('cm_pi_details as e', 'd.cm_pi_details_id', 'e.id')
                ->leftJoin('mr_order_entry as f', 'e.order_id', 'f.order_id')
                // ->leftJoin('mr_style as g', 'f.mr_style_stl_id', 'g.stl_id')
                // ->leftJoin('mr_article as h', 'e.art_id', 'h.id')

                ->select(
                    'a.*',
                    'b.mr_supplier_id',
                    'b.mr_cat_id',
                    // 'c.inv_no',
                    // 'c.inv_date',
                    // 'e.pi_id',
                    // 'f.mr_style_stl_id',
                    'f.mr_buyer_b_id',
                    'f.unit_id',
                    // 'g.stl_description',
                    // 'h.construction'
                )
                ->where('a.id', $id)->first();
            $gate_in_code = date('ymdHis') . substr(number_format(time() * rand(), 0, '', ''), 0, 3);
            $cat_id = $master_data->mr_cat_id == 1 ? 1 : 2;
            // dd($request->gate_in_id);
            $sData = GateIn::updateOrCreate(
                ['id' => $request->gate_in_id],
                [
                    'challan_no' => $request->challan_no,
                    'gate_in_code' => $gate_in_code,
                    'import_master_id' => $id,
                    'mr_cat_id' => $cat_id,
                    'mr_supplier_id' => $master_data->mr_supplier_id ?? null,
                    // 'mr_style_stl_id' => $master_data->mr_style_stl_id ?? null,
                    'mr_buyer_b_id' => $master_data->mr_buyer_b_id ?? null,
                    'unit_id' => $master_data->unit_id ?? null,
                    'receiver_unit_id' => auth()->user()->unit_permissions()[0]??1,
                    // 'pi_id' => $master_data->pi_id ?? null,
                    'package' => $master_data->package ?? null,
                    'inv_no' => $master_data->inv_no ?? null,
                    'inv_date' => $master_data->inv_date ?? null,
                    'delivery' => $master_data->delivery ?? null,
                    // 'stl_description' => $master_data->stl_description ?? null,
                    // 'construction' => $master_data->construction ?? null,
                    'pkg_uom_id' => $master_data->pkg_uom_id ?? null,
                    'receive_date' => $request->receive_date,
                    'received_by' => auth()->user()->id,
                ]
            );

            $gate_in_id = $sData->id;
            DB::table('mbmcomm.import_master')->where('id', $id)->update(['store_receive_status' => 3]);

            $file = [];
            $folderPath = "assets/images/gate_in/";
            if ($request->images) {
                DB::table('mbm_store_inventory.st_file')
                    ->where('subject_id', $gate_in_id)
                    ->where('subject_type', 'gate_in')
                    ->delete();

                foreach ($request->images as $key => $value) {
                    $matches = explode(";base64,", $value);
                    $imageData = base64_decode($matches[1]);
                    $image = imagecreatefromstring($imageData);
                    $img = Image::make($imageData);

                    $filename = rand(1, 1000) . date('dmyhis') . ".jpg";
                    $directory = $folderPath . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                    //If the directory doesn't already exists.
                    if (!is_dir($directory)) {
                        //Create our directory.
                        mkdir($directory, 755, true);
                    }

                    $as_pic = '/' . $directory . $filename;
                    // $img->resize(800, null, function ($constraint) {
                    //     $constraint->aspectRatio();
                    // })
                    $img->save(public_path($as_pic));
                    DB::table('mbm_store_inventory.st_file')
                        ->insert([
                            'subject_id' => $gate_in_id,
                            'subject_type' => 'gate_in',
                            'file' => $as_pic,
                            'created_by' => auth()->user()->id,
                        ]);
                }
            }
            $dateTime = date('Y-m-d H:i:S');
            $createdBy = auth()->user()->id;
            //packing info update
            if ($master_data->gi_type == '1') {
                if(!InspectionMaster::where('gi_id', $gate_in_id)->exists())
                {
                    $cm_st_inspection_master = DB::table('mbmcomm.st_inspection_master')->where('import_master_id', $master_data->id)->first();
                    // $cm_st_inspection_fabric_summery = DB::table('mbmcomm.gate_in_details_fabric_summary')->where('import_master_id', $master_data->id)->get();
                    $cm_st_inspection_fabric = DB::table('mbmcomm.st_inspection_fabric as fab')
                        ->leftJoin('mbmcomm.po_roll as pr', 'fab.id', 'pr.st_inspection_fabric_id')
                        ->select('fab.*', 'pr.po_id', 'pr.po_qty', 'pr.roll_qty')
                        ->where('fab.import_master_id', $master_data->id)->get();
                    if($cm_st_inspection_master && count($cm_st_inspection_fabric) > 0)
                    {
                        //Inspection Master
                        $inspection_master = InspectionMaster::create(collect($cm_st_inspection_master)
                        ->only(['qty', 'act_qty', 'uom', 'inspection_result', 'package_qty'])
                        ->merge(['gi_id' => $gate_in_id, 'gi_type' => 2,'type'=>1, 'inspection_date' => date('Y-m-d'), 'created_by' => $createdBy])
                        ->all());

                        //Inspection Fabric
                        $count = 0;
                        $chunk = collect($cm_st_inspection_fabric)->chunk(20);
                        foreach ($chunk as $key => $n) {
                            foreach (collect($n)->toArray() as $rollInfo) {
                                $rollMonthYear = date('ym');
                                $maxUniqueNumber = (int)(InspectionFabric::query()
                                    ->where('roll_no_year_month', $rollMonthYear)
                                    ->max('roll_no_unique')) + 1;

                                $newRollNo = $rollMonthYear . str_pad($maxUniqueNumber, 6, 00, STR_PAD_LEFT);
                                $rollInfo = collect($rollInfo)->except(["po_id", "po_qty", "roll_qty","import_master_id","id"])->merge([
                                    'inspection_id' => $inspection_master->id,
                                    'roll_no' => $newRollNo,
                                    'roll_no_year_month' => $rollMonthYear,
                                    'roll_no_unique' => $maxUniqueNumber,
                                    'created_by' => $createdBy,
                                    'clr_group_id' => $rollInfo->reference_clr_id,
                                    'clr_group_name' => $rollInfo->clr_name,
                                    'clr_group_code' => $rollInfo->reference_clr_code,
                                ])->all();
                                $roll = InspectionFabric::create($rollInfo);
                                if($roll)
                                {
                                    $count++;
                                }
                            }
                        }
                        GateIn::findOrFail($gate_in_id)->update(['gi_type' => 2,'status' => 1,'package_status'=>0]);//gi_type = 2 package wise roll entry, status=1 inventory, package_status = 0 Initial Stage
                    }
                }
            }

            if ($master_data->gi_type == '2') {
                $cm_st_inspection_master = DB::table('mbmcomm.st_inspection_master')->where('import_master_id', $master_data->id)->first();
                $cm_st_accessories_inspection = DB::table('mbmcomm.st_accessories_inspection')->where('import_master_id', $master_data->id)->get()->keyBy('gi_child_id');
                $cm_st_accessories_details = DB::table('mbmcomm.st_accessories_details')->where('import_master_id', $master_data->id)->get()->groupBy('gate_in_details_id');
                //Inspection Master
                $inspection_master = InspectionMaster::create(collect($cm_st_inspection_master)
                    ->only(['qty', 'act_qty', 'uom', 'inspection_result', 'package_qty'])->merge(['gi_id' => $gate_in_id, 'gi_type' => 2,'type' => 2, 'inspection_date' => date('Y-m-d'), 'created_by' => $createdBy])->all());

                $cm_st_gate_in_details = collect(DB::table('mbmcomm.gate_in_details')->where('import_master_id', $master_data->id)->get())->map(function ($q) use ($cm_st_accessories_inspection, $cm_st_accessories_details, $inspection_master, $gate_in_id) {
                    return collect($q)->merge(['gate_in_id' => $gate_in_id, 'accessories_inspection' => $cm_st_accessories_inspection[$q->id] ?? null, 'accessories_details' => $cm_st_accessories_details[$q->id] ?? null, 'inspection_id' => $inspection_master->id])->all();
                });

                foreach ($cm_st_gate_in_details as $key => $gi_details) {

                    $gi_child = GateInDetails::create(collect($gi_details)->except(['id', 'inspection_id', 'accessories_inspection', 'accessories_details'])->all());

                    $last_acc_data = DB::table('mbm_store_inventory.st_accessories_inspection')->orderBy('id', 'desc')->first();
                    $acc_code = $this->acc_code($last_acc_data->id);
                    $acc_ins = AccessoriesInspection::create(collect($gi_details['accessories_inspection'])->merge([
                        'gi_child_id' => $gi_child->id,
                        'acc_code' => $acc_code, 'import_master_id' => $master_data->id, 'inspection_id' => $inspection_master->id
                    ])->except(['id', 'import_master_id', 'accessories_details'])->all());
                    if (isset($gi_details['accessories_details'])) {

                        foreach ($gi_details['accessories_details'] as $accessories_details) {
                            $acc_details = StAccessoriesDetail::create(collect($accessories_details)->merge([
                                'gate_in_id' => $gate_in_id,
                                'gate_in_details_id' => $gi_child->id,
                                'st_acc_inspection_id' => $acc_ins->id,
                            ])->except(['id', 'import_master_id'])->all());
                        }
                    }
                }

                GateIn::findOrFail($gate_in_id)->update(['gi_type' => 1, 'status' => 2]);
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Receive data Has Been Updated Successfully';
            $data['gate_in_code'] = $gate_in_code;
            $data['gate_in_id'] = $gate_in_id;
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    private function acc_code($id)
    {
        $acc_code = (int) (substr(number_format(time() * rand(), 0, '', ''), 0, 3) . date('ymd')) + (int) $id;
        if (DB::table('mbm_store_inventory.st_accessories_inspection')->where('acc_code', $acc_code)->exists()) {
            $acc_code = $this->acc_code($id);
        }
        return $acc_code;
    }

    public function receive($id)
    {
        try {
            $gateIn = GateIn::findOrFail($id);
            if ($gateIn->status == GateIn::STATUS_INVENTORY) {
                throw new UserDisplayableException("This challan has already been received.");
            }
            $gateIn->status = GateIn::STATUS_INVENTORY;
            $gateIn->save();

            return new JsonResource($gateIn);
        } catch (Exception $exception) {
            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    public function downloadDetails()
    {
        try {
            $permittedUnit = auth()->user()->unit_permissions();
            $query = DB::table('mbm_store_inventory.gate_in_details as gid')
                        ->select('gi.receive_date', 'gi.id as gi_id', 'gi.unit_id', 'gi.mr_supplier_id', 'gi.mr_buyer_b_id', 'gi.inv_no', 'btb.lc_number', 'gid.pi_id', 'gid.clr_id', 'moe.order_code', 'stl.stl_no as stl', 'gid.art_id', 'ms.stl_no', 'gid.mr_cat_item_id', 'gid.receive_qty', 'gi.package', 'gi.pkg_uom_id', 'gid.roll_qty', 'gid.garment_qty', 'gi.gate_in_code', DB::raw("CASE WHEN gi.direct_status = 0 THEN 'Gate In' ELSE 'Direct Gate In' END as `gate_in_type`"))
                        ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', 'gid.gate_in_id')
                        ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'gid.order_id')
                        ->leftJoin('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
                        ->leftJoin('mr_style as ms', 'ms.stl_id', 'gid.stl_id')
                        ->leftJoin('mbmcomm.import_master as im', 'im.id', 'gi.import_master_id')
                        ->leftJoin('mbmcomm.btb_master as btb', 'btb.id', 'im.btb_master_id')
                        ->whereIn('gi.unit_id', $permittedUnit);

            $suppliers = supplier_by_id();
            $colors = material_color_by_id();
            $items = item_by_id();
            $buyers = buyer_by_id();
            $uoms = uom_by_id();

            $articles = article_by_id();

            $results = $query->get();

            $piIds = collect(array_unique($results->pluck('pi_id')->toArray()))->values()->toArray();

            $pis = DB::table('cm_pi_master')->select('id', 'pi_no', 'total_pi_qty')->whereIn('id', $piIds)->get()->keyBy('id')->map(function($pi) { return collect($pi)->toArray(); })->toArray();

            $giIds = collect(array_unique($results->pluck('gi_id')->toArray()))->values()->toArray();

            $fabricGIds = [];
            $accessoriesGIds = [];

            DB::table('mbm_store_inventory.st_inspection_master as sim')
                                        ->select('sim.gi_id', 'sim.type')
                                        ->whereIn('sim.gi_id', $giIds)
                                        ->get()->map(function ($item) use (&$fabricGIds, &$accessoriesGIds) {
                                            if ($item->type == 1) {
                                                $fabricGIds[] = $item->gi_id;
                                            }
                                            if ($item->type == 2) {
                                                $accessoriesGIds[] = $item->gi_id;
                                            }
                                        });

            $accessoriesDetails = DB::table('mbm_store_inventory.st_accessories_details as d')
                                    ->select('d.gate_in_id', 'd.tape_id', 'd.shade_id', 'd.tex_id', 'o.po_no', 'd.size_id')
                                    ->join('mr_purchase_order as o', 'o.po_id', 'd.po_id')
                                    ->whereIn('d.gate_in_id', $accessoriesGIds)
                                    ->get()->keyBy('gate_in_id')->map(function($detail) {
                                        return collect($detail)->toArray();
                                    })->toArray();

            $tapes = tape_color_by_id();
            $sizes = size_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $units = unit_by_id();

            $data = [];
            $serial = 1;
            $results = $results->map(function ($result) use ($units, $pis, $uoms, $fabricGIds, $accessoriesGIds, $accessoriesDetails, $tapes, $sizes, $shades, $texs, $suppliers, $colors, $items, $buyers, $articles, &$serial, &$data) {
                $result->unit = $units[$result->unit_id]['hr_unit_short_name'];
                $result->supplier = $suppliers[$result->mr_supplier_id]->sup_name;
                $result->category = isset($fabricGIds[$result->gi_id]) ? 'Fabric' : 'Accessories';
                $result->invoice = $result->inv_no;
                $result->pi = !is_null($result->pi_id) && isset($pis[$result->pi_id]) ? $pis[$result->pi_id]['pi_no'] : null;
                $result->booking = !is_null($result->pi_id) && isset($pis[$result->pi_id]) ? $pis[$result->pi_id]['total_pi_qty'] : null;
                $color = $colors[$result->clr_id]??null;
                $clr_name = '';
                if ($color) {
                    if (!is_null($color->clr_name) && strlen($color->clr_name) > 0) {
                        $clr_name .= $color->clr_name;
                    }
                    if (!is_null($color->clr_code) && strlen($color->clr_code) > 0) {
                        $clr_name .= '['.$color->clr_code.']';
                    }
                    if (!is_null($color->clr_addt_name) && strlen($color->clr_addt_name) > 0) {
                        $clr_name .= '-'.$color->clr_addt_name;
                    }
                }
                $result->color = $clr_name;
                $item = $items[$result->mr_cat_item_id];
                $result->item = $item->item_name;
                $result->description = $item->description;
                $result->category = $item->mcat_id == '1' ? 'Fabric' : 'Accessories';
                $result->buyer = $buyers[$result->mr_buyer_b_id]->b_shortname;
                $result->article = $result->art_id ? $articles[$result->art_id]->art_name : null;
                $result->construction = $result->art_id ? $articles[$result->art_id]->construction : null;
                $result->composition = $result->art_id ? $articles[$result->art_id]->composition : null;
                $result->tape = isset($accessoriesDetails[$result->gi_id]) && isset($tapes[$accessoriesDetails[$result->gi_id]['tape_id']]) ? $tapes[$accessoriesDetails[$result->gi_id]['tape_id']]->tape_color : null;
                $result->size = isset($accessoriesDetails[$result->gi_id]) && isset($sizes[$accessoriesDetails[$result->gi_id]['size_id']]) ? $sizes[$accessoriesDetails[$result->gi_id]['size_id']]->mr_product_pallete_name : null;
                $result->shade = isset($accessoriesDetails[$result->gi_id]) && isset($shades[$accessoriesDetails[$result->gi_id]['shade_id']]) ? $shades[$accessoriesDetails[$result->gi_id]['shade_id']]->shade_name : null;
                $result->tex = isset($accessoriesDetails[$result->gi_id]) && isset($shades[$accessoriesDetails[$result->gi_id]['tex_id']]) ? $texs[$accessoriesDetails[$result->gi_id]['tex_id']]->tex_name : null;
                $result->po = isset($accessoriesDetails[$result->gi_id]) ? $accessoriesDetails[$result->gi_id]['po_no'] : null;
                $result->serial = $serial;

                $serial++;

                $data[] = [
                    'Serial' => $result->serial,
                    'Receive Date' => $result->receive_date,
                    'Unit' => $result->unit,
                    'Category' => $result->category,
                    'Supplier' => $result->supplier,
                    'Buyer' => $result->buyer,
                    'Gate In Type' => $result->gate_in_type,
                    'Invoice' => $result->invoice,
                    'Style' => $result->stl_no ?? $result->stl,
                    'PO' => $result->po,
                    'PI' => $result->pi,
                    'Order' => $result->order_code,
                    'LC No' => $result->lc_number,
                    'Booking' => $result->booking,
                    'Garments' => $result->garment_qty,
                    'GRN No.' => $result->gate_in_code,
                    'Item' => $result->item,
                    'Description' => $result->description,
                    'Color' => $result->color,
                    'Shade' => $result->shade,
                    'Size' => $result->size,
                    'Tex' => $result->tex,
                    'Tape Color' => $result->tape,
                    'Article' => $result->article,
                    'Construction' => $result->construction,
                    'Composition' => $result->composition,
                    'Roll' => $result->roll_qty,
                    'Package' => $result->package,
                    'UOM' => isset($uoms[$result->pkg_uom_id]) ? $uoms[$result->pkg_uom_id]->measurement_short_name : null,
                    'Quantity' => $result->receive_qty
                ];

                return collect($result)->toArray();
            })->toArray();

            return (new FastExcel(collect($data)))->download('gate-in-details-report.xlsx');

        } catch (\Exception $exception) {
            return new UserDisplayableException($exception->getMessage());
        }
    }
}
