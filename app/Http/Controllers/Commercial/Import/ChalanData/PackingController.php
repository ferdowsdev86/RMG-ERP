<?php

namespace App\Http\Controllers\Commercial\Import\ChalanData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Import\StInspectionFabric;
use App\Models\Commercial\Import\StInspectionFabricDraft;
use App\Models\Commercial\Import\GateInDetails;
use App\Models\Commercial\Import\GateInDetailsFabricSummary;
use App\Models\Commercial\Import\StInspectionMasterDraft;
use App\Models\Commercial\Import\StInspectionMaster;
use DB;

class PackingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data['type'] = 'error';
        try {

            $consignment_pi_info = DB::table('mbmcomm.import_child_item_details as icd')
                ->leftJoin('mr_cat_item as i', 'icd.mr_cat_item_id', 'i.id')
                // ->leftJoin('mr_material_color as c', 'icd.clr_id', 'c.clr_id')
                ->leftJoin('cm_pi_master as cm_pi', 'icd.cm_pi_master_id', 'cm_pi.id')
                ->leftJoin('mr_order_entry as o', 'icd.order_id', 'o.order_id')
                ->where('icd.import_id', $request->import_id)
                ->select('icd.*', 'o.mr_style_stl_id as stl_id', 'i.item_name', 'cm_pi.pi_no', 'cm_pi.pi_date')
                ->get();
            $import_pi_article = DB::table("mbmcomm.import_child_pi as a")
                ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')
                ->leftJoin('mr_article as c', 'b.art_id', 'c.id')
                ->select('a.*', 'b.art_id', 'c.art_name')
                ->whereIn('a.import_child_item_details_id', $consignment_pi_info->pluck('id'))->get();
            $import_master = DB::table("mbmcomm.import_master")->where('id', $request->import_id)->first();
            $data['import_master'] = $import_master;
            $color_by_id = material_color_by_id();
            $data['colors'] = $color_by_id;
            $uom_by_id = uom_by_id();

            $pi_data = collect($consignment_pi_info)->map(function ($q) use ($color_by_id, $import_pi_article, $import_master, $uom_by_id) {
                $import_pi_article_info = $import_pi_article->where('import_child_item_details_id', $q->id)
                    ->where('clr_id', $q->clr_id)
                    ->where('cm_pi_master_id', $q->cm_pi_master_id)
                    ->where('mr_cat_item_id', $q->mr_cat_item_id);
                // ->where('art_name', '!=', null);
                $q->article_id = $import_pi_article_info->pluck('art_id')->unique()->join(', ') ?? null;

                // if ($q->mr_cat_item_mcat_id == 1) {


                $q->reference_clr_name = null;
                $q->act_qty = null;
                $q->receive_qty = null;
                $q->cutable_witdh = null;
                // $q->unit_price = count($import_pi_article_info) > 0 ? collect($import_pi_article_info)->first()->pi_unit_price : 0;
                $q->unit_price = $import_pi_article_info->pluck('pi_unit_price')->unique()->join(',') ?? null;;
                $q->qty = $import_pi_article_info->pluck('qty')->unique()->join(',') ?? null;;
                // } else {
                //     $q->receive_qty = null;
                //     $q->act_qty = '';
                // }
                $q->article_name = $import_pi_article_info->pluck('art_name')->unique()->join(', ') ?? null;
                $q->clr_name = (isset($q->clr_id) && $q->clr_id != "0" && isset($color_by_id[$q->clr_id])) ? ($color_by_id[$q->clr_id]->clr_name . ' ' . $color_by_id[$q->clr_id]->clr_addt_name) : null;
                $q->pi_uom_id = $q->uom;
                $q->pkg_uom_id = $import_master->pkg_uom_id;
                $q->pi_uom = isset($uom_by_id[$q->uom]) ? $uom_by_id[$q->uom]->measurement_short_name : null;
                $q->pkg_uom = isset($uom_by_id[$import_master->pkg_uom_id]) ? $uom_by_id[$import_master->pkg_uom_id]->measurement_short_name : null;
                return $q;
            });
            $data['pi_data'] = $pi_data;
            $art_segregate_pi_data = [];
            $article_by_id = article_by_id();
            foreach ($pi_data as $dt) {
                $unit_prices = explode(',', $dt->unit_price);
                $quantities = explode(',', $dt->qty);
                foreach (explode(',', $dt->article_id) as $k => $art) {
                    $clone = (object) [];
                    $clone = clone $dt;
                    $clone->article_id = (int)$art;
                    $clone->unit_price = $unit_prices[$k];
                    $clone->qty = $quantities[$k];
                    $clone->article_name = $article_by_id[(int)$art]->art_name ?? null;
                    $art_segregate_pi_data[] = $clone;
                }
            }
            $data['pi_data']=collect($art_segregate_pi_data);
            $item_color_article = collect($art_segregate_pi_data)->sortBy('reference_clr_name')->groupBy(['mr_cat_item_id', 'clr_id', 'article_id', 'unit_price']);
            $item_color_article_data = [];

            foreach ($item_color_article as $item_id => $item) {
                foreach ($item as $clr_id => $color) {
                    foreach ($color as $art_id => $article) {
                        foreach ($article as $price_id => $price) {
                            $qty = 0;
                            $act_qty = 0;
                            $receive_qty = 0;
                            foreach ($price as $art) {
                                $qty += $art->qty ? $art->qty : 0;
                                $act_qty += $art->act_qty ? $art->act_qty : 0;
                                $receive_qty = $art->receive_qty ? $art->receive_qty : 0;
                            }
                            $item_color_article_info = (object)[
                                'mr_cat_item_id' => $price->pluck('mr_cat_item_id')->unique()->first() ?? null,
                                'item_name' => $price->pluck('item_name')->unique()->first() ?? null,
                                'mr_cat_item_mcat_id' => $price->first()->mr_cat_item_mcat_id ?? null,
                                'clr_id' => $price->pluck('clr_id')->unique()->first() ?? null,
                                'clr_name' => trim($price->pluck('clr_name')->unique()->first()) ?? null,
                                'reference_clr_name' => trim($price->pluck('reference_clr_name')->unique()->first()) ?? null,
                                'article_id' => $price->pluck('article_id')->unique()->first() ?? null,
                                'article_name' => $price->pluck('article_name')->unique()->first() ?? null,
                                'cutable_witdh' => $price->pluck('cutable_witdh')->unique()->first() ?? null,
                                'pi_uom_id' => $price->pluck('pi_uom_id')->unique()->first() ?? null,
                                'pi_uom' => $price->pluck('pi_uom')->unique()->first() ?? null,
                                'pi_price' => $price->pluck('unit_price')->unique()->first() ?? null,
                                'item_color_price' => $price->pluck('item_name')->unique()->first() . ' | ' . $price->pluck('clr_name')->unique()->first() . ' | ' . $price->pluck('unit_price')->unique()->first(),
                                'itcp' => $price->pluck('item_name')->unique()->first() . '_' . str_replace(' ', '_', trim($price->pluck('clr_name')->unique()->first())) . '_' . $price->pluck('unit_price')->unique()->first(),
                                'qty' => $qty ?? null,
                                'act_qty' => $act_qty ?? null,
                                'receive_qty' => $receive_qty ?? null,
                            ];

                            $item_color_article_data[] = $item_color_article_info;
                        }
                    }
                }
            }
            $data['item_color_article_data'] = collect($item_color_article_data);

            $gate_in_details = DB::table('mbmcomm.gate_in_details_fabric_summary as s')
                ->select('s.*', DB::raw("CONCAT(s.reference_clr_id,'_',CONCAT(REPLACE(s.reference_clr_name,' ','_'),'_',s.reference_clr_code)) as ref_code"))
                ->where('import_master_id', $request->import_id)->orderBy('id', 'asc')->get();
            $data['gate_in_detail_found'] = count($gate_in_details) > 0 ? true : false;
            $data['package_data'] = collect($gate_in_details)->groupBy('ref_code')->map(function ($q) {
                $clr = collect($q)->first();
                return (object)[
                    "reference_clr_name" => $clr->reference_clr_name,
                    "act_qty" => collect($q)->sum('act_qty'),
                    "roll_qty" => collect($q)->sum('roll_qty'),
                    "price" => $clr->price,
                ];
            })->values()->all();
            $data['type'] = 'success';
        } catch (\Exception $e) {

            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd(json_decode($request->inputs));
            $inputs = json_decode($request->inputs);

            $colors = json_decode($request->colors);

            $inspection  = StInspectionMaster::where('import_master_id', $inputs->import_master_id)->first();

            $color_data = [];
            $gate_in_details_data = [];

            // dd($inputs->pi_data,$colors);
            foreach ($colors as $ckey => $color) {
                $roll_id = [];
    
                foreach ($color->colors as $key => $clr) {


                    $clr->inv_qty = 0;
                    $clr_qty = $clr->qty;
                    $clr->clr_roll_ids = [];
                    $clr_pi_data = collect($inputs->pi_data)->where('mr_cat_item_id', $clr->mr_cat_item_id)
                        ->where('clr_id', $clr->clr_id)
                        ->where('article_id', $clr->article_id ?? null)
                        ->where('unit_price', $clr->price)
                        ->sortBy('pi_date')
                        ->values()->all();

                    // dd($clr,$clr_pi_data,$inputs->pi_data);

                    foreach ($color->rolls as $roll) {
                        if ($clr_qty >= $roll->inv_yds) {

                            if (!in_array($roll->id, $roll_id)) {

                                if (($key + 1) != count($color->colors)) {
                                    if ($clr_qty >= ($roll->inv_yds * (40 / 100))) {
                                        $clr_qty -= $roll->inv_yds;
                                        $roll_id[] = $roll->id;
                                        $clr->clr_roll_ids[] = $roll;
                                        $clr->inv_qty += $roll->inv_yds;
                                    }
                                } else {
                                    $roll_id[] = $roll->id;
                                    $clr->clr_roll_ids[] = $roll;
                                    $clr->inv_qty += $roll->inv_yds;
                                }
                            }
                        }else {
                            $roll_id[] = $roll->id;
                            $clr->clr_roll_ids[] = $roll;
                            $clr->inv_qty += $roll->inv_yds;
                        }
                    }

                    

                    $color_data[] = [
                        'inspection_id' => $inspection->id,
                        'import_master_id' => $inputs->import_master_id,
                        'mr_cat_item_mcat_id' => $clr->mr_cat_item_mcat_id,
                        'mr_cat_item_id' => $clr->mr_cat_item_id,
                        'cutable_witdh' => $clr->cutable_width ?? null,
                        'pi_uom_id' => $clr->pi_uom_id ?? null,
                        'clr_id' => $clr->clr_id ?? null,
                        'article_id' => $clr->article_id ?? null,
                        'qty' => $clr->qty ?? null,
                        'act_qty' => $clr->inv_qty ?? null,
                        'roll_qty' => count($clr->clr_roll_ids),
                        'reference_clr_id' => $color->clr_id,
                        'reference_clr_name' => $color->clr_name,
                        'reference_clr_code' => $color->clr_ref_code,
                        'price' => $clr->price,
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                    // dd($clr_pi_data);

                    $pi_roll_id = [];
                    foreach ($clr_pi_data as $pkey => $pi) {
                        $pi->inv_qty = 0;
                        $pi->roll_ids = [];
                        $pi_qty = $pi->qty;
                        
                        foreach ($clr->clr_roll_ids as $roll) {
                            // dd($pi, $roll->inv_yds);
                            if ($pi_qty >= $roll->inv_yds) {
                                if (!in_array($roll->id, $pi_roll_id)) {
                                    if (($pkey + 1) != count($clr_pi_data)) {
                                        if ($pi_qty >= ($roll->inv_yds * (40 / 100))) {
                                            $pi_qty -= $roll->inv_yds;
                                            $pi_roll_id[] = $roll->id;
                                            $pi->roll_ids[] = $roll->id;
                                            $pi->inv_qty += $roll->inv_yds;
                                        }
                                    } else {
                                        $pi_roll_id[] = $roll->id;
                                        $pi->roll_ids[] = $roll->id;
                                        $pi->inv_qty += $roll->inv_yds;
                                    }
                                }
                            } else {
                                $pi_roll_id[] = $roll->id;
                                $pi->roll_ids[] = $roll->id;
                                $pi->inv_qty += $roll->inv_yds;
                            }
                        }
                        $gate_in_details_data[] = [
                            'pi_id' => $pi->cm_pi_master_id,
                            'inspection_id' => $inspection->id,
                            'import_master_id' => $inputs->import_master_id,
                            'clr_id' => $pi->clr_id,
                            'cm_pi_details_id' => $pi->cm_pi_details_id,
                            'import_child_details_id' => $pi->id,
                            'import_child_pi_qty' => $pi->pi_qty,
                            'receive_qty' => $pi->inv_qty ?? 0,
                            'pi_uom_id' => $pi->pi_uom_id,
                            'roll_qty' => count($pi->roll_ids),
                            'mr_cat_item_id' => $pi->mr_cat_item_id,
                            'order_id' => $pi->order_id,
                            'stl_id' => $pi->stl_id,
                            'act_qty' => $pi->inv_qty,
                            'cutable_witdh' => $clr->cutable_width ?? null,
                            'art_id' => $pi->article_id,
                            'roll_id' => $pi->roll_ids,
                            'pi_unit_price' => $pi->unit_price,
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                    }
                    $clr->pi_data = $clr_pi_data;
                }

                // dd($color);
            }

            // dd($color_data,$gate_in_details_data);

            $fabric_summary = DB::table('mbmcomm.gate_in_details_fabric_summary')->insert($color_data);

            $po_data = [];

            foreach ($gate_in_details_data as $key => $value) {

                $gi_details = GateInDetails::create(collect($value)->except('roll_id')->all());

                StInspectionFabric::whereIn('id', $value['roll_id'])->update(['gi_child_id' => $gi_details->id, 'order_id' => $gi_details->order_id, 'stl_id' => $gi_details->stl_id, 'clr_id' => $gi_details->clr_id]);

                $pi_rolls = StInspectionFabric::whereIn('id', $value['roll_id'])->get();
                $po_list = DB::table('mr_purchase_order as po')
                    // ->leftJoin('mr_po_bom_costing_booking as pbm','po.po_id','pbm.po_id')
                    ->leftJoin('mr_order_bom_costing_booking as obm', 'po.mr_order_entry_order_id', 'obm.order_id')
                    ->where([
                        ['po.mr_order_entry_order_id', $value['order_id']], ['po.clr_id', $value['clr_id']],
                        ['obm.mr_article_id', $value['art_id']], ['obm.mr_cat_item_id', $value['mr_cat_item_id']]
                    ])
                    ->select('po.po_id', DB::raw("(REPLACE(FORMAT(po.po_qty * obm.consumption,2),',','')) as qty"))
                    ->get();


                // $po_data[] = $po_list;

                if (!$po_list->isEmpty()) {
                    $po_roll_id = [];
                    foreach ($po_list as $pkey => $po) {
                        $po->inv_qty = 0;
                        $po->roll_ids = [];
                        $po_qty = $po->qty;
                        foreach ($pi_rolls as $roll) {
                            if ($po_qty >= $roll->inv_yds) {
                                if (!in_array($roll->id, $po_roll_id)) {
                                    if (($pkey + 1) != count($po_list)) {
                                        if ($po_qty >= ($roll->inv_yds * (40 / 100))) {
                                            $po_qty -= $roll->inv_yds;
                                            $po_roll_id[] = $roll->id;
                                            $po->roll_ids[] = $roll;
                                            $po->inv_qty += $roll->inv_yds;

                                            $po_data[] = [
                                                'import_master_id' => $inputs->import_master_id,
                                                'po_id' => $po->po_id,
                                                'st_inspection_fabric_id' => $roll->id,
                                                'po_qty' => $po->qty,
                                                'roll_qty' => $roll->inv_yds,
                                                'created_by' => auth()->user()->id,
                                                'created_at' => date('Y-m-d H:i:s')
                                            ];
                                        }
                                    } else {
                                        $po_roll_id[] = $roll->id;
                                        $po->roll_ids[] = $roll;
                                        $po->inv_qty += $roll->inv_yds;

                                        $po_data[] = [
                                            'import_master_id' => $inputs->import_master_id,
                                            'po_id' => $po->po_id,
                                            'st_inspection_fabric_id' => $roll->id,
                                            'po_qty' => $po->qty,
                                            'roll_qty' => $roll->inv_yds,
                                            'created_by' => auth()->user()->id,
                                            'created_at' => date('Y-m-d H:i:s')
                                        ];
                                    }
                                }
                            }
                        }
                    }
                }
            }
            // dd(collect($po_data)->pluck('po_id')->unique());
            if (count($po_data) > 0) {
                DB::table('mbmcomm.po_roll')->insert($po_data);
            }

            if ($fabric_summary) {
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }


    public function package_roll_draft(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $inputs = json_decode($request->inputs);


            $rolls = [];
            $old_master_ids = StInspectionMasterDraft::where("import_master_id", $inputs->import_master_id)->pluck('id');
            // dd($inputs->import_master_id,json_decode($request->colors), $old_master_ids);

            $new_master_ids = [];
            foreach (json_decode($request->colors) as $key =>  $colors) {

                $inspection = StInspectionMasterDraft::updateOrCreate([
                    "id"       => isset($colors->id) ? $colors->id : null,
                ], collect($colors)->only(["clr_id", "clr_name", "width", "total_roll"])->merge([
                    'import_master_id'      => $inputs->import_master_id,
                    'code'       => $key + 1,
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ])->all());
                $new_master_ids[] = $inspection->id;
                foreach ($colors->rolls as $roll) {
                    $rolls[] = collect($roll)->merge([
                        'import_master_id'      => $inputs->import_master_id, 'inspection_id' => $inspection->id, 'clr_id' => $colors->clr_id, 'clr_name' => $colors->clr_name, 'created_by' => auth()->user()->id,
                        'updated_by' => auth()->user()->id
                    ])->all();
                }
            }
            $remove_master_ids = array_diff($old_master_ids->toArray(), $new_master_ids);
            if (count($remove_master_ids) > 0) {
                StInspectionMasterDraft::whereIn("id", $remove_master_ids)->delete();
            }
            $prevoius_rolls = StInspectionFabricDraft::where('import_master_id', $inputs->import_master_id)->pluck('id');
            $new_rolls = collect($rolls)->pluck('id')->all();
            $remove_rolls = array_diff($prevoius_rolls->toArray(), $new_rolls);

            $counter = 0;
            $chunk = collect($rolls)->chunk(20);
            foreach ($chunk as $key => $n) {
                foreach (collect($n)->toArray() as $rollInfo) {

                    $result = StInspectionFabricDraft::updateOrCreate([
                        'id' => isset($rollInfo['id']) ? $rollInfo['id'] : null
                    ], collect($rollInfo)->except(['id'])->all());
                    if ($result) {
                        $counter++;
                    }
                }
            }
            if (count($remove_rolls) > 0) {
                StInspectionFabricDraft::whereIn('id', $remove_rolls)->delete();
            }
            if ($counter > 0) {
                $data['type'] = 'success';
                $data['message'] = 'Date has been drafted successfully';
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    public function package_roll_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $inputs = json_decode($request->inputs);

            $rolls = [];
            foreach (json_decode($request->colors) as $colors) {
                // dd()
                foreach ($colors->rolls as $roll) {
                    $rolls[] = collect($roll)->merge([
                        'import_master_id' => $inputs->import_master_id,
                        'cutable_witdh' => $roll->cutable_width,
                        'reference_clr_id' => $colors->clr_id,
                        'clr_name' => $colors->clr_name,
                        'reference_clr_code' => $colors->code
                    ])->except(['cutable_width', 'id'])->all();
                }
            }
            // dd($rolls);
            $total_rolls = collect($rolls)->count();

            $inspection_master = StInspectionMaster::updateOrCreate(['import_master_id' => $inputs->import_master_id], [
                'import_master_id' => $inputs->import_master_id,
                'act_qty' => collect($rolls)->sum('inv_yds'),
                'inspection_date' => date('Y-m-d'),
                'type' => '1',
                'qty' => $total_rolls,
                'uom' => $inputs->pkg_uom_id,
                'package_qty' => $total_rolls,
                'created_by' => auth()->user()->id,
                'updated_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $data['inspection_id'] = $inspection_master->id;
            if ($inspection_master) {
                DB::table('mbmcomm.import_master')->where('id', $inputs->import_master_id)
                    ->update([
                        'gi_type' => 1,
                    ]);
                $counter = 0;
                $chunk = collect($rolls)->chunk(20);

                foreach ($chunk as $key => $n) {
                    foreach (collect($n)->toArray() as $rollInfo) {
                        $rollInfo = collect($rollInfo)->except(['id'])->all();
                        $result = StInspectionFabric::create(collect($rollInfo)->except(['id', ''])->merge(['inspection_id' => $inspection_master->id])->all());
                        if ($result) {
                            $counter++;
                        }
                    }
                }
                if ($counter > 0) {
                    $data['type'] = 'success';
                    $data['message'] = 'Date has been drafted successfully';
                    StInspectionFabricDraft::where('import_master_id', $inputs->import_master_id)->delete();
                    StInspectionMasterDraft::where('import_master_id', $inputs->import_master_id)->delete();
                }
            } else {
                $data['message'] = 'Failed to save data!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }


    public function package_roll_list(Request $request)
    {
        $import_master_id = $request->import_id;
        $rolls_data = DB::table('mbmcomm.st_inspection_fabric as sti')
            ->join('mbmcomm.st_inspection_master as im', 'sti.inspection_id', 'im.id')
            ->where('im.import_master_id', $import_master_id)
            ->select('sti.*', 'im.import_master_id', DB::raw("CONCAT(REPLACE(sti.clr_name,' ','_'),'_',sti.reference_clr_code) as ref_code"))
            ->orderBy('sti.id', 'asc')->get();

        $rolls = collect([]);

        if (count($rolls_data) > 0) {
            $rolls = collect($rolls_data)->groupBy('ref_code')->map(function ($q) {
                $clr_data = collect($q)->first();
                $color = (object)[];
                $color->import_master_id = $clr_data->import_master_id;
                $color->clr_id = $clr_data->reference_clr_id;
                $color->clr_name = $clr_data->clr_name;
                $color->clr_ref_code = $clr_data->reference_clr_code;
                $color->width = collect($q)->first()->cutable_witdh;
                $color->total_roll = collect($q)->count();
                $color->total_roll_qty = number_format(collect($q)->sum('inv_yds'), 2, '.', '');
                $color->rolls = collect($q)->map(function ($r) {
                    $roll = (object)[];
                    $roll->id = $r->id;
                    $roll->roll_no = $r->roll_no;
                    $roll->cutable_width = $r->cutable_witdh;
                    $roll->inv_width = $r->inv_width;
                    $roll->act_width = $r->act_width;
                    $roll->sup_roll_no = $r->sup_roll_no;
                    $roll->inv_yds = $r->inv_yds;
                    $roll->lot_no =  $r->lot_no;
                    return $roll;
                })->values();
                $color->total_inv_qty = 0;
                $color->colors[] = (object)[
                    'act_qty' => '',
                    'article_id' => '',
                    'article_name' => '',
                    'clr_id' => '',
                    'clr_name' => '',
                    'cutable_witdh' => '',
                    'item_name' => '',
                    'mr_cat_item_id' => '',
                    'mr_cat_item_mcat_id' => '',
                    'pi_uom' => '',
                    'pi_uom_id' => '',
                    'qty' => '',
                    'price' => '',
                    'receive_qty' => '',
                    'itcp' => ''
                ];
                return $color;
            })->values();
        } else {
            $rolls_data = DB::table('mbmcomm.st_inspection_fabric_draft as ifd')
                ->leftJoin('mbmcomm.st_inspection_master_draft as imd', 'ifd.inspection_id', 'imd.id')
                ->select('ifd.*', 'imd.code', 'imd.total_roll')
                ->where('ifd.import_master_id', $import_master_id)
                ->orderBy('ifd.id', 'asc')
                ->get();
            // $rolls_data = InspectionFabricDraft::where('import_master_id',$import_master_id)->orderBy('id','asc')->get();
            if (count($rolls_data) > 0) {
                $rolls = collect($rolls_data)->groupBy('inspection_id')->map(function ($q) {
                    $clr_data = collect($q)->first();
                    $color = (object)[];
                    $color->id = $clr_data->inspection_id;
                    $color->import_master_id = $clr_data->import_master_id;
                    $color->clr_id = $clr_data->clr_id;
                    $color->clr_name = $clr_data->clr_name;
                    $color->code = $clr_data->code;
                    $color->width = '';
                    $color->total_roll = collect($q)->count();
                    $color->rolls = collect($q)->map(function ($r) {
                        $roll = (object)[];
                        $roll->id = $r->id;
                        $roll->roll_no = $r->roll_no;
                        $roll->cutable_width = $r->cutable_width;
                        $roll->inv_width = $r->inv_width;
                        $roll->act_width = $r->act_width;
                        $roll->sup_roll_no = $r->sup_roll_no;
                        $roll->inv_yds = $r->inv_yds;
                        $roll->lot_no =  $r->lot_no;
                        return $roll;
                    })->values();
                    return $color;
                })->values();
            }
        }
        // dd($rolls);
        return response()->json($rolls);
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
