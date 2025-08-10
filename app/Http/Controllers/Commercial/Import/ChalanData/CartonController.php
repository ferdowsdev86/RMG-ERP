<?php

namespace App\Http\Controllers\Commercial\Import\ChalanData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Import\StInspectionMaster;
use App\Models\Commercial\Import\StAccessoriesDetails;
use App\Models\Commercial\Import\GateInDetails;
use DB;

class CartonController extends Controller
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

            $gate_in_details = GateInDetails::where('import_master_id', $request->import_id)->get();

            $data['import_master'] = $import_master;
            $color_by_id = material_color_by_id();
            $data['colors'] = $color_by_id;
            $uom_by_id = uom_by_id();
            $pi_data = collect($consignment_pi_info)->map(function ($q) use ($color_by_id, $import_pi_article, $import_master, $uom_by_id, $gate_in_details) {
                $import_pi_article_info = $import_pi_article->where('import_child_item_details_id', $q->id)->where('clr_id', $q->clr_id)->where('cm_pi_master_id', $q->cm_pi_master_id)->where('mr_cat_item_id', $q->mr_cat_item_id)->where('art_name', '!=', null);
                $q->article_id = $import_pi_article_info->pluck('art_id')->unique()->join(', ') ?? null;


                if ($q->mr_cat_item_mcat_id == 1) {


                    $q->reference_clr_name = null;
                    $q->act_qty = null;
                    $q->receive_qty = null;
                    $q->cutable_witdh = null;
                    $q->unit_price = count($import_pi_article_info) > 0 ? collect($import_pi_article_info)->first()->pi_unit_price : 0;
                } else {
                    $q->receive_qty = $gate_in_details->where('import_child_details_id', $q->id)->first()->receive_qty ?? null;
                    $q->act_qty = '';
                }
                $q->article_name = $import_pi_article_info->pluck('art_name')->unique()->join(', ') ?? null;
                $q->clr_name = (isset($q->clr_id) && $q->clr_id != "0" && isset($color_by_id[$q->clr_id])) ? ($color_by_id[$q->clr_id]->clr_name . ' ' . $color_by_id[$q->clr_id]->clr_addt_name) : null;
                $q->pi_uom_id = $q->uom;
                $q->pkg_uom_id = $import_master->pkg_uom_id;
                $q->pi_uom = isset($uom_by_id[$q->uom]) ? $uom_by_id[$q->uom]->measurement_short_name : null;
                $q->pkg_uom = isset($uom_by_id[$import_master->pkg_uom_id]) ? $uom_by_id[$import_master->pkg_uom_id]->measurement_short_name : null;
                return $q;
            });
            $data['pi_data'] = $pi_data;
            // $art_segregate_pi_data = [];
            // $article_by_id = article_by_id();
            // foreach ($pi_data as $dt) {
            //     foreach (explode(',', $dt->article_id) as $art) {
            //         $clone = (object) [];
            //         $clone = clone $dt;
            //         $clone->article_id = (int)$art;
            //         $clone->article_name = $article_by_id[(int)$art]->art_name ?? null;
            //         $art_segregate_pi_data[] = $clone;
            //     }
            // }


            // $item_color_article = collect($art_segregate_pi_data)->sortBy('reference_clr_name')->groupBy(['mr_cat_item_id', 'clr_id', 'article_id', 'unit_price']);
            // $item_color_article_data = [];

            // foreach ($item_color_article as $item_id => $item) {
            //     foreach ($item as $clr_id => $color) {
            //         foreach ($color as $art_id => $article) {
            //             foreach ($article as $price_id => $price) {
            //                 $qty = 0;
            //                 $act_qty = 0;
            //                 $receive_qty = 0;
            //                 foreach ($price as $art) {
            //                     $qty += $art->qty ? $art->qty : 0;
            //                     $act_qty += $art->act_qty ? $art->act_qty : 0;
            //                     $receive_qty = $art->receive_qty ? $art->receive_qty : 0;
            //                 }
            //                 $item_color_article_info = (object)[
            //                     'mr_cat_item_id' => $price->pluck('mr_cat_item_id')->unique()->first() ?? null,
            //                     'item_name' => $price->pluck('item_name')->unique()->first() ?? null,
            //                     'mr_cat_item_mcat_id' => $price->first()->mr_cat_item_mcat_id ?? null,
            //                     'clr_id' => $price->pluck('clr_id')->unique()->first() ?? null,
            //                     'clr_name' => trim($price->pluck('clr_name')->unique()->first()) ?? null,
            //                     'reference_clr_name' => trim($price->pluck('reference_clr_name')->unique()->first()) ?? null,
            //                     'article_id' => $price->pluck('article_id')->unique()->first() ?? null,
            //                     'article_name' => $price->pluck('article_name')->unique()->first() ?? null,
            //                     'cutable_witdh' => $price->pluck('cutable_witdh')->unique()->first() ?? null,
            //                     'pi_uom_id' => $price->pluck('pi_uom_id')->unique()->first() ?? null,
            //                     'pi_uom' => $price->pluck('pi_uom')->unique()->first() ?? null,
            //                     'pi_price' => $price->pluck('unit_price')->unique()->first() ?? null,
            //                     'item_color_price' => $price->pluck('item_name')->unique()->first() . ' | ' . $price->pluck('clr_name')->unique()->first() . ' | ' . $price->pluck('unit_price')->unique()->first(),
            //                     'itcp' => $price->pluck('item_name')->unique()->first() . '_' . str_replace(' ', '_', trim($price->pluck('clr_name')->unique()->first())) . '_' . $price->pluck('unit_price')->unique()->first(),
            //                     'qty' => $qty ?? null,
            //                     'act_qty' => $act_qty ?? null,
            //                     'receive_qty' => $receive_qty ?? null,
            //                 ];

            //                 $item_color_article_data[] = $item_color_article_info;
            //             }
            //         }
            //     }
            // }
            // $data['item_color_article_data'] = collect($item_color_article_data);

            // $gate_in_details = DB::table('mbmcomm.gate_in_details_fabric_summary')->where('import_master_id', $request->import_id)->orderBy('id', 'asc')->get();
            // $data['gate_in_detail_found'] = count($gate_in_details) > 0 ? true : false;
            // $data['package_data'] = $gate_in_details;
            $data['type'] = 'success';
        } catch (\Exception $e) {

            $data['message'] = $e->getMessage();
        }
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
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $import_master = collect($request->import_master);
            $pi_data = collect($request->pi_data);
            $total_receive_qty = $pi_data->sum('receive_qty') ?? 0;

            $inspection = StInspectionMaster::updateOrCreate(['import_master_id' => $import_master['id']], [
                'act_qty' => $total_receive_qty,
                'inspection_date' => date('Y-m-d'),
                'qty' => $total_receive_qty,
                'uom' => $import_master['pkg_uom_id'],
                'package_qty' => $total_receive_qty,
                'type' => '2',
                'created_by' => auth()->user()->id,
                'updated_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $insId = $inspection->id;

            foreach ($pi_data as $key => $details) {
                $st_child_data = GateInDetails::updateOrCreate(
                    [
                        'import_master_id' => $import_master['id'],
                        'import_child_details_id' => $details['id']
                    ],
                    [
                        'pi_id' => $details['cm_pi_master_id'],
                        'clr_id' => $details['clr_id'],
                        'import_child_pi_qty' => $details['pi_qty'],
                        'receive_qty' => $details['receive_qty'] ?? 0,
                        'pi_uom_id' => $details['pi_uom_id'],
                        'mr_cat_item_id' => $details['mr_cat_item_id'],
                        'order_id' => $details['order_id'],
                        'act_qty' => $details['act_qty'],
                        'art_id' => $details['article_id'],
                    ]
                );

                DB::table('mbmcomm.st_accessories_inspection')->updateOrInsert(
                    ['import_master_id' => $import_master['id'], 'gi_child_id' => $st_child_data->id],
                    [
                        'inspection_id' => $insId,
                        'received_qty' => $details['receive_qty'] ?? 0,
                        'acc_code' => substr(number_format(time() * rand(), 0, '', ''), 0, 3) . date('ymd'),
                    ]
                );
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Initial inventory Create';
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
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

    public function get_accessories_data(Request $request)
    {
        $data['type'] = 'error';
        try {
            $item_list = ['Zipper', 'Hidden Zipper', 'Thread'];
            $items = DB::table('mbmcomm.gate_in_details as a')
                ->leftJoin('mbmcomm.st_accessories_inspection as acc', 'a.id', 'acc.gi_child_id')

                // ->leftJoin('mbm_store_inventory.gate_in as g', 'a.gate_in_id', 'g.id')
                ->leftJoin('mbmcomm.import_child_item_details as pid', 'a.import_child_details_id', 'pid.id')
                ->leftJoin('mr_cat_item as j', 'a.mr_cat_item_id', 'j.id')
                ->leftJoin('mr_material_color as c', 'a.clr_id', 'c.clr_id')
                // ->leftJoin('mr_article as k', 'pid.art_id', 'k.id')
                ->leftJoin('uom as i', 'a.pi_uom_id', 'i.id')
                ->select('a.*', 'acc.id as acc_inspection_id', 'acc.acc_code', 'j.item_name', 'c.clr_name', 'i.measurement_short_name as uom', 'pid.pi_qty', 'pid.depends_on', 'acc.received_qty', 'pid.garment_qty', 'pid.consumption')
                ->where([['a.import_master_id', $request->import_id], ['acc.received_qty', '>', 0]])
                ->get();


            $size_data = DB::table('mbmcomm.import_child_pi as zd')
                ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
                ->leftJoin('mbmcomm.st_accessories_details as acc', 'zd.id', 'acc.import_child_pi_id')
                ->leftJoin('mr_supplier_shades as s', 'zd.shade_id', 's.id')
                ->leftJoin('mr_thread_brand as b', 'zd.brand', 'b.id')
                ->leftJoin('mr_tex_count as tx', 'zd.tex_id', 'tx.id')
                ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
                ->leftJoin('mr_product_size as si', 'zd.mr_product_size_id', 'si.id')
                ->leftJoin('uom', 'zd.uom', 'uom.id')
                ->leftJoin('cm_pi_master as pim', 'zd.cm_pi_master_id', 'pim.id')
                ->whereIn('zd.import_child_item_details_id', collect($items)->pluck('import_child_details_id')->all())
                ->select(
                    'zd.*',
                    'uom.measurement_short_name as uom_name',
                    'c.clr_name',
                    't.tape_color',
                    's.shade_name',
                    'tx.tex_name',
                    'tx.length',
                    'acc.receive_qty',
                    'si.mr_product_pallete_name as size_name',
                    'pim.pi_no',
                    'pim.mr_buyer_b_id',
                )
                ->get();

            $mr_buyer_b_id = $size_data->pluck('mr_buyer_b_id')->unique()->first() ?? null;

            collect($items)->map(function ($q) use ($mr_buyer_b_id) {
                $q->challan_no =  null;
                $q->mr_buyer_b_id =  $mr_buyer_b_id;
                $q->direct_status =  null;
                $q->d_gate_in_master_id =  null;
                return $q;
            });
            // dd(collect($size_data)->where('import_child_item_details_id',83));
            foreach ($items as $item) {

                if (in_array($item->item_name, $item_list)) {
                    if ($item->item_name == 'Thread') {
                        $details = collect([]);
                        $with_color = collect($size_data)->where('clr_id', '<>', 0);
                        if (count($with_color) > 0) {
                            $with_color = collect($with_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('clr_id')->map(function ($q) {
                                $sd = (object) [];
                                $sd->clr_id = collect($q)->first()->clr_id;
                                $sd->clr_name = collect($q)->first()->clr_name;
                                $sd->pc_nine = collect($q)->first()->pc_nine;
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->stl_description;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) {
                                    $shade = (object) [];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->stl_description;
                                    $shade->texes = collect($sd)->map(function ($t) {
                                        $t->receive_qty = optional($t)->receive_qty ? optional($t)->receive_qty : 0;
                                        return $t;
                                    });
                                    $shade->rowSpan = count($shade->texes);
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                                return $sd;
                            });
                            $details = collect($details)->merge($with_color);
                        }

                        $without_color = collect($size_data)->where('clr_id', 0);
                        if (count($without_color) > 0) {
                            // dd(collect($without_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('garment_qty'));
                            $without_color = collect($without_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('garment_qty')->map(function ($q) {
                                $sd = (object) [];
                                $sd->clr_id = '';
                                $sd->clr_name = '';
                                $sd->pc_nine = '';
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->stl_description;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) {
                                    $shade = (object) [];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->stl_description;
                                    $shade->texes = collect($sd)->map(function ($t) {
                                        $t->receive_qty = optional($t)->receive_qty ? optional($t)->receive_qty : 0;
                                        return $t;
                                    });
                                    $shade->rowSpan = count($shade->texes);
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                                return $sd;
                            });
                            $details = collect($details)->merge($without_color);
                        }
                        $size_details = $details;
                    } else {

                        $size_details = collect($size_data)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('clr_id')->map(function ($q) {
                            $color = (object) [];
                            $color->clr_id = collect($q)->first()->clr_id;
                            $color->clr_name = collect($q)->first()->clr_name;
                            $color->pc_nine = collect($q)->first()->pc_nine;
                            // $color->teeth_color = collect($q)->first()->teeth_color;
                            // $color->puller_color = collect($q)->first()->puller_color;
                            $color->teeth_color = '';
                            $color->puller_color = '';
                            $color->tape = collect($q)->groupBy('tape_id')->map(function ($t) {
                                $tape = (object) [];
                                $tape->tape_id = collect($t)->first()->tape_id;
                                $tape->tape_color = collect($t)->first()->tape_color;
                                $tape->sizes = collect($t)->map(function ($s) {
                                    $product_size = explode(',', $s->mr_product_size_name);
                                    $sizes = [];
                                    if (count($product_size) > 0) {

                                        foreach ($product_size as $key => $value) {
                                            $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                            $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                            $check_size_integer = end($check_size);
                                            $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                        }
                                    }

                                    $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';
                                    $s->receive_qty = optional($s)->receive_qty ? optional($s)->receive_qty : 0;
                                    return $s;
                                });
                                $tape->rowSpan = count($t);
                                return $tape;
                            })->values();
                            $color->rowSpan = count($q);
                            return $color;
                        })->values();
                    }

                    $item->size_details = $size_details;
                } else {
                    if ($item->depends_on == 2) {

                        $newSizeDetails = collect($size_data)->where('import_child_item_details_id', $item->import_child_details_id)->map(function ($s) {
                            $s->receive_qty = optional($s)->receive_qty ? optional($s)->receive_qty : 0;
                            return $s;
                        });

                        $formatSizeDetails = [];
                        foreach ($newSizeDetails as $key => $newSize) {
                            $formatSizeDetails[] = $newSize;
                        }

                        $item->size_details = $formatSizeDetails;

                        $item->rowSpan = count($size_data);
                    } else {
                        $acc_details = DB::table('mbmcomm.st_accessories_details')->where('import_child_details_id', $item->import_child_details_id)->first();
                        $item->receive_qty = $acc_details ? $acc_details->receive_qty : $item->received_qty;
                        $item->size_details = [];
                    }
                }
            }
            // dd($items);
            $data['items'] = $items;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
    public function acc_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        $getOrdStl = DB::table('mr_order_entry')
            ->select('mr_style_stl_id', 'order_id')
            ->pluck('mr_style_stl_id', 'order_id');
        $purchaseOrd = DB::table('mr_purchase_order')
            ->select('po_id', 'mr_order_entry_order_id as order_id', 'clr_id')
            ->get();
        try {
            $counter = 0;
            $item_name = $request->data[0]['item_name'];
            $st_acc_data = [];

            foreach ($request->data as $acc_data) {
                if(in_array($acc_data['item_name'],['Zipper','Hidden Zipper','Drawcord','Draw Cord']))
                {
                    foreach ($acc_data['size_details'] as $color) {
                        foreach ($color['tape'] as $tape) {
                            foreach ($tape['sizes'] as $size) {
                                $st_acc_data[] = [
                                    'import_master_id' => $request->import_master['id'],
                                    'gate_in_details_id' => $acc_data['id'],
                                    'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
                                    'import_child_pi_id' => $size['id'],
                                    'cm_pi_zipper_details_id' => $size['cm_pi_zipper_details_id'],
                                    'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                                    'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
                                    'type' => 1,
                                    'clr_id' => $color['clr_id'],
                                    'tape_id' => $tape['tape_id'],
                                    'order_id' => $size['order_id'],
                                    'po_id' => collect($purchaseOrd)->where('order_id', $size['order_id'])->where('clr_id', $color['clr_id'])->pluck('po_id')->first() ?? '',
                                    'stl_id' => $getOrdStl[$size['order_id']] ?? '',
                                    'size_length' => $size['size_length'],
                                    'qty' => $size['pi_qty'],
                                    'receive_qty' => $size['receive_qty'],
                                    'pi_uom_id' => $size['uom'],
                                    'depends_on' => $size['depends_on'],
                                    'garments_qty' => $size['garment_qty'],
                                    'consumption' => $size['consumption'],
                                    'created_at' => date('Y-m-d H:i:s'),
                                ];
                            }
                        }
                    }
                }elseif(in_array($acc_data['item_name'],['Thread','D-core']))
                {
                    foreach ($acc_data['size_details'] as $color) {
                        foreach ($color['shades'] as $shade) {
                            foreach ($shade['texes'] as $tex) {

                                $st_acc_data[] = [
                                    'import_master_id' => $request->import_master['id'],
                                    'gate_in_details_id' => $acc_data['id'],
                                    'cm_pi_details_id' => $tex['cm_pi_details_id'] ?? null,
                                    'import_child_pi_id' => $tex['id'],
                                    'cm_pi_size_details_id' => $tex['cm_pi_size_details_id'] ?? null,
                                    'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                                    'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
                                    'type' => 2,
                                    'qty' => $tex['pi_qty'],
                                    'receive_qty' => $tex['receive_qty'],
                                    'clr_id' => $color['clr_id'],
                                    'shade_id' => $shade['shade_id'],
                                    'brand' => $tex['brand_id'],
                                    'tex_id' => $tex['tex_id'],
                                    'order_id' => $tex['order_id'],
                                    'po_id' => collect($purchaseOrd)->where('order_id', $tex['order_id'])->where('clr_id', $color['clr_id'])->pluck('po_id')->first() ?? '',
                                    'stl_id' => $getOrdStl[$tex['order_id']] ?? '',
                                    'pi_uom_id' => $tex['uom'],
                                    'depends_on' => $tex['depends_on'],
                                    'garments_qty' => $tex['garment_qty'],
                                    'consumption' => $tex['consumption'],
                                    'remarks' => $shade['remarks'],
                                    'created_at' => date('Y-m-d H:i:s'),
                                ];
                            }
                        }
                    }
                }else{
                    if (count($acc_data['size_details']) > 0) {
                        foreach ($acc_data['size_details'] as $size) {
                            $poId = '';
                            if (isset($size['id'])) {
                                if (isset($size['clr_id']) && (int) $size['clr_id'] > 0) {
                                    $poId = collect($purchaseOrd)->where('order_id', $size['order_id'])->where('clr_id', $size['clr_id'])->pluck('po_id')->first() ?? '';
                                }
                                $st_acc_data[] = [
                                    'import_master_id' => $request->import_master['id'],
                                    'gate_in_details_id' => $acc_data['id'],
                                    'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
                                    'import_child_pi_id' => $size['id'],
                                    // 'cm_pi_size_details_id' => $size['cm_pi_size_details_id'],
                                    'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                                    'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
                                    'type' => 4,
                                    'qty' => $size['pi_qty'],
                                    'order_id' => $size['order_id'],
                                    'po_id' => $poId,
                                    'stl_id' => $getOrdStl[$size['order_id']] ?? '',
                                    'size_id' => $size['mr_product_size_id'],
                                    'receive_qty' => $size['receive_qty'],
                                    'pi_uom_id' => $size['uom'],
                                    'depends_on' => $size['depends_on'],
                                    'garments_qty' => $size['garment_qty'],
                                    'consumption' => $size['consumption'],
                                    'created_at' => date('Y-m-d H:i:s'),
                                ];
                            }
                        }
                    } else {
                        $poId = '';
                        if (isset($acc_data['clr_id']) && (int) $acc_data['clr_id'] > 0) {
                            $poId = collect($purchaseOrd)->where('order_id', $acc_data['order_id'])->where('clr_id', $acc_data['clr_id'])->pluck('po_id')->first() ?? '';
                        }
                        $st_acc_data[] = [
                            'import_master_id' => $request->import_master['id'],
                            'gate_in_details_id' => $acc_data['id'],
                            'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
                            // 'cm_pi_size_details_id' => $acc_data['cm_pi_size_details_id'],
                            'import_child_details_id' => $acc_data['import_child_details_id'],
                            'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                            'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
                            'type' => 3,
                            'qty' => $acc_data['pi_qty'],
                            'receive_qty' => $acc_data['receive_qty'],
                            'pi_uom_id' => $acc_data['uom'],
                            'order_id' => $acc_data['order_id'],
                            'po_id' => $poId,
                            'stl_id' => $getOrdStl[$acc_data['order_id']] ?? '',
                            'garments_qty' => $acc_data['garment_qty'],
                            'consumption' => $acc_data['consumption'],
                            'created_at' => date('Y-m-d H:i:s'),
                        ];
                    }
                }
            }
            // dd($st_acc_data);
            // if ($item_name == 'Zipper' || $item_name == 'Hidden Zipper') {
            //     foreach ($request->data as $acc_data) {
            //         foreach ($acc_data['size_details'] as $color) {
            //             foreach ($color['tape'] as $tape) {
            //                 foreach ($tape['sizes'] as $size) {
            //                     $st_acc_data[] = [
            //                         'import_master_id' => $request->import_master['id'],
            //                         'gate_in_details_id' => $acc_data['id'],
            //                         'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
            //                         'import_child_pi_id' => $size['id'],
            //                         'cm_pi_zipper_details_id' => $size['cm_pi_zipper_details_id'],
            //                         'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
            //                         'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
            //                         'type' => 1,
            //                         'clr_id' => $color['clr_id'],
            //                         'tape_id' => $tape['tape_id'],
            //                         'order_id' => $size['order_id'],
            //                         'po_id' => collect($purchaseOrd)->where('order_id', $size['order_id'])->where('clr_id', $color['clr_id'])->pluck('po_id')->first() ?? '',
            //                         'stl_id' => $getOrdStl[$size['order_id']] ?? '',
            //                         'size_length' => $size['size_length'],
            //                         'qty' => $size['pi_qty'],
            //                         'receive_qty' => $size['receive_qty'],
            //                         'pi_uom_id' => $size['uom'],
            //                         'depends_on' => $size['depends_on'],
            //                         'garments_qty' => $size['garment_qty'],
            //                         'consumption' => $size['consumption'],
            //                         'created_at' => date('Y-m-d H:i:s'),
            //                     ];
            //                 }
            //             }
            //         }
            //     }
            // } elseif ($item_name == 'Thread') {
            //     foreach ($request->data as $acc_data) {
            //         foreach ($acc_data['size_details'] as $color) {
            //             foreach ($color['shades'] as $shade) {
            //                 foreach ($shade['texes'] as $tex) {

            //                     $st_acc_data[] = [
            //                         'import_master_id' => $request->import_master['id'],
            //                         'gate_in_details_id' => $acc_data['id'],
            //                         'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
            //                         'import_child_pi_id' => $tex['id'],
            //                         'cm_pi_size_details_id' => $tex['cm_pi_size_details_id'],
            //                         'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
            //                         'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
            //                         'type' => 2,
            //                         'qty' => $tex['pi_qty'],
            //                         'receive_qty' => $tex['receive_qty'],
            //                         'clr_id' => $color['clr_id'],
            //                         'shade_id' => $shade['shade_id'],
            //                         'brand' => $tex['brand_id'],
            //                         'tex_id' => $tex['tex_id'],
            //                         'order_id' => $tex['order_id'],
            //                         'po_id' => collect($purchaseOrd)->where('order_id', $tex['order_id'])->where('clr_id', $color['clr_id'])->pluck('po_id')->first() ?? '',
            //                         'stl_id' => $getOrdStl[$tex['order_id']] ?? '',
            //                         'pi_uom_id' => $tex['uom'],
            //                         'depends_on' => $tex['depends_on'],
            //                         'garments_qty' => $tex['garment_qty'],
            //                         'consumption' => $tex['consumption'],
            //                         'remarks' => $shade['remarks'],
            //                         'created_at' => date('Y-m-d H:i:s'),
            //                     ];
            //                 }
            //             }
            //         }
            //     }
            // } else {
            //     foreach ($request->data as $acc_data) {
            //         if (count($acc_data['size_details']) > 0) {
            //             foreach ($acc_data['size_details'] as $size) {
            //                 $poId = '';
            //                 if (isset($size['id'])) {
            //                     if (isset($size['clr_id']) && (int) $size['clr_id'] > 0) {
            //                         $poId = collect($purchaseOrd)->where('order_id', $size['order_id'])->where('clr_id', $size['clr_id'])->pluck('po_id')->first() ?? '';
            //                     }
            //                     $st_acc_data[] = [
            //                         'import_master_id' => $request->import_master['id'],
            //                         'gate_in_details_id' => $acc_data['id'],
            //                         'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
            //                         'import_child_pi_id' => $size['id'],
            //                         'cm_pi_size_details_id' => $size['cm_pi_size_details_id'],
            //                         'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
            //                         'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
            //                         'type' => 4,
            //                         'qty' => $size['pi_qty'],
            //                         'order_id' => $size['order_id'],
            //                         'po_id' => $poId,
            //                         'stl_id' => $getOrdStl[$size['order_id']] ?? '',
            //                         'size_id' => $size['mr_product_size_id'],
            //                         'receive_qty' => $size['receive_qty'],
            //                         'pi_uom_id' => $size['uom'],
            //                         'depends_on' => $size['depends_on'],
            //                         'garments_qty' => $size['garment_qty'],
            //                         'consumption' => $size['consumption'],
            //                         'created_at' => date('Y-m-d H:i:s'),
            //                     ];
            //                 }
            //             }
            //         } else {
            //             $poId = '';
            //             if (isset($acc_data['clr_id']) && (int) $acc_data['clr_id'] > 0) {
            //                 $poId = collect($purchaseOrd)->where('order_id', $acc_data['order_id'])->where('clr_id', $acc_data['clr_id'])->pluck('po_id')->first() ?? '';
            //             }
            //             $st_acc_data[] = [
            //                 'import_master_id' => $request->import_master['id'],
            //                 'gate_in_details_id' => $acc_data['id'],
            //                 'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
            //                 'cm_pi_size_details_id' => $acc_data['cm_pi_size_details_id'],
            //                 'import_child_details_id' => $acc_data['import_child_details_id'],
            //                 'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
            //                 'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
            //                 'type' => 3,
            //                 'qty' => $acc_data['pi_qty'],
            //                 'receive_qty' => $acc_data['receive_qty'],
            //                 'pi_uom_id' => $acc_data['uom'],
            //                 'order_id' => $acc_data['order_id'],
            //                 'po_id' => $poId,
            //                 'stl_id' => $getOrdStl[$acc_data['order_id']] ?? '',
            //                 'garments_qty' => $acc_data['garment_qty'],
            //                 'consumption' => $acc_data['consumption'],
            //                 'created_at' => date('Y-m-d H:i:s'),
            //             ];
            //         }
            //     }
            // }

            if (count($st_acc_data) > 0) {
                foreach ($st_acc_data as $value) {

                    if ($value['type'] == 1) {

                        $st_acc = StAccessoriesDetails::where([
                            'import_master_id' => $request->import_master['id'],
                            'import_child_pi_id' => $value['import_child_pi_id'],
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'cm_pi_details_id' => $value['cm_pi_details_id'],
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            'cm_pi_zipper_details_id' => $value['cm_pi_zipper_details_id'],
                            'type' => 1,
                        ])->first();
                        if ($st_acc) {
                            if ($value['receive_qty'] > 0) {
                                $result = $st_acc->update($value);
                            } else {
                                $result = $st_acc->delete();
                            }
                        } else {
                            if ($value['receive_qty'] > 0) {
                                $result = StAccessoriesDetails::create($value);
                            } else {
                                $result = false;
                            }
                        }
                        if ($result) {
                            $counter++;
                        }
                    } elseif ($value['type'] == 2) {
                        $st_acc = StAccessoriesDetails::where([
                            'import_master_id' => $request->import_master['id'],
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'import_child_pi_id' => $value['import_child_pi_id'],
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            // 'cm_pi_size_details_id' => $value['cm_pi_size_details_id'],
                            'type' => 2,
                        ])->first();
                        if ($st_acc) {
                            if ($value['receive_qty'] > 0) {
                                $result = $st_acc->update($value);
                            } else {
                                $result = $st_acc->delete();
                            }
                        } else {
                            if ($value['receive_qty'] > 0) {
                                $result = StAccessoriesDetails::create($value);
                            } else {
                                $result = false;
                            }
                        }

                        if ($result) {
                            $counter++;
                        }
                    } elseif ($value['type'] == 3) {

                        $result = StAccessoriesDetails::updateOrCreate([
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'import_child_details_id' => $value['import_child_details_id'],
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            'type' => 3,
                        ], $value);
                        if ($result) {
                            $counter++;
                        }
                    } else {
                        $result = StAccessoriesDetails::updateOrCreate([
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'import_child_pi_id' => $value['import_child_pi_id'],
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            'type' => 4,
                        ], $value);
                        if ($result) {
                            $counter++;
                        }
                    }
                }
            }
            DB::table('mbmcomm.import_master')->where('id', $request->import_master['id'])
            ->update([
                'gi_type' => 2,
                'packing_status' => 2
            ]);
            DB::commit();
            if ($counter > 0) {
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            } else {
                $data['message'] = 'Failed To Save Data';
            }
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
}
