<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Image;
use Validator;

class DirectGateInControllerCopy extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $data = DB::table('mbm_store_inventory.direct_gate_in_master as a')
                ->leftJoin('mr_supplier as b', 'a.mr_supplier_id', 'b.sup_id')
                ->select('a.*', 'sup_name')->orderBy('a.id', 'DESC')->get()->toArray();
            return view('store_inventory.directGateIn.index', compact('data'));
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data['supplier'] = collect(supplier_by_id())->values()->all();
            return $data;
        } catch (\Exception $e) {
            return [];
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
        $validator = Validator::make($request->all(), [
            'challan_no' => 'required | unique:mysql_store_inventory.mbm_store_inventory.direct_gate_in_master,challan_no',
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
            $master_id = DB::table('mbm_store_inventory.direct_gate_in_master')->insertGetId([
                'challan_no' => $request->challan_no,
                'receive_date' => $request->receive_date ?? null,
                'mr_supplier_id' => $request->supplier_id ?? null,
                'created_by' => auth()->user()->id,
            ]);
            if ($master_id) {
                if (!empty($request->images)) {
                    $folderPath = "assets/images/direct_gate_in/";
                    foreach ($request->images as $key => $value) {
                        $matches = explode(";base64,", $value);
                        $imageData = base64_decode($matches[1]);
                        $image = imagecreatefromstring($imageData);
                        $img = Image::make($imageData);
                        $filename = rand(1, 1000) . date('dmyhis') . ".jpg";
                        $directory = $folderPath . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 755, true);
                        }

                        $as_pic = '/' . $directory . $filename;

                        $img->save(public_path($as_pic));
                        DB::table('mbm_store_inventory.direct_gate_in_file')
                            ->insert([
                                'd_gate_in_master_id' => $master_id,
                                'path' => $as_pic,
                            ]);
                    }
                }
                foreach ($request->pi as $key => $pi) {
                    $child_id = DB::table('mbm_store_inventory.direct_gate_in_child')->insertGetId([
                        'd_gate_in_master_id' => $master_id,
                        'pi_id' => $pi['pi_id'],
                        'total_pi_qty' => $pi['total_pi_qty'],
                        'total_receive_qty' => $pi['total_receive_qty'],
                    ]);
                    if ($child_id) {
                        $direct_gate_in_child_pi = [];
                        foreach ($pi['pi_data'] as $item) {
                            if (!$item['check']) {
                                continue;
                            }
                            $direct_gate_in_child_pi[] = [
                                'd_gate_in_master_id' => $master_id,
                                'd_gate_in_child_id' => $child_id,
                                'cm_pi_master_id' => $item['id'] ?? null,
                                'mr_cat_item_id' => $item['mr_cat_item_id'] ?? null,
                                'cm_pi_details_id' => $item['cm_pi_details_id'] ?? null,
                                'mr_cat_item_mcat_id' => $item['mr_cat_item_mcat_id'] ?? null,
                                'clr_id' => $item['clr_id'] ?? null,
                                'tape_id' => $item['tape_id'] ?? null,
                                'size_length' => $item['size_length'] ?? null,
                                'pc_nine' => $item['pc_nine'] ?? null,
                                'shade_id' => $item['shade_id'] ?? null,
                                'brand_id' => $item['brand_id'] ?? null,
                                'brand' => $item['brand'] ?? null,
                                'tex_id' => $item['tex_id'] ?? null,
                                'uom' => $item['uom'] ?? null,
                                'mr_product_size_id' => $item['mr_product_size_id'] ?? null,
                                'mr_product_size_name' => $item['mr_product_size_name'] ?? null,
                                'order_id' => $item['order_id'] ?? null,
                                'pi_qty' => $item['pi_qty'] ?? null,
                                'pi_value' => $item['pi_value'] ?? null,
                                'pi_unit_price' => $item['pi_unit_price'] ?? null,
                                'stl_description' => $item['stl_description'] ?? null,
                                'qty' => $item['qty'] ?? null,
                                'depends_on' => $item['depends_on'] ?? null,
                                'garment_qty' => $item['garment_qty'] ?? null,
                                'consumption' => $item['consumption'] ?? null,
                                'teeth_color' => $item['teeth_color'] ?? null,
                                'puller_color' => $item['puller_color'] ?? null,
                                'teeth_color_reference' => $item['teeth_color_reference'] ?? null,
                                'puller_color_reference' => $item['puller_color_reference'] ?? null,
                                'cm_pi_size_details_id' => $item['size_details_id'] ?? null,
                                'cm_pi_zipper_details_id' => $item['zipper_details_id'] ?? null,
                                'country_id' => $item['country_id'] ?? null,
                            ];
                        }
                        if (!empty($direct_gate_in_child_pi)) {
                            DB::table('mbm_store_inventory.direct_gate_in_child_pi')->insert($direct_gate_in_child_pi);
                        }
                    }
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Direct Gate in Has Been stored Successfully';
            $data['value'] = DB::table('mbm_store_inventory.direct_gate_in_master as a')
                ->leftJoin('mr_supplier as b', 'a.mr_supplier_id', 'b.sup_id')
                ->where('a.id', $master_id)
                ->select('a.*', 'sup_name')->first();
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

    public function getSupplierWisePiData($sup_id)
    {
        try {
            $data['pi'] = DB::table('cm_pi_master as a')
                ->leftJoin('mr_supplier as b', 'a.mr_supplier_sup_id', 'b.sup_id')
                ->select(['a.*'])
                ->whereIn('a.status', [3, 5])
                ->where('b.sup_id', $sup_id)
                ->orderBy('a.id', 'DESC')
                ->get();
            return $data;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getItemWisePiData($pi_id)
    {
        try {
            $getColor = material_color_by_id();
            $getCountry = country_by_id();
            $pi = DB::table('cm_pi_master as a')
                ->join('cm_pi_details as b', 'a.id', 'b.pi_id')
                ->join('mr_order_entry as f', 'b.order_id', 'f.order_id')
                ->leftJoin('mr_style as h', 'f.mr_style_stl_id', 'h.stl_id')
                ->leftJoin('uom as g', 'b.uom', 'g.id')
                ->leftJoin('mr_article as i', 'b.art_id', 'i.id')
                ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id', 'd.id')
                ->leftJoin('mr_product_size as e', 'b.size', 'e.id')
                ->select([
                    'a.*',
                    'b.id as cm_pi_details_id',
                    'b.pi_qty',
                    'b.pi_value',
                    'b.pi_unit_price',
                    'b.depends_on',
                    'b.mr_cat_item_id',
                    'b.clr_id',
                    'b.size as mr_product_size_id',
                    'b.mr_cat_item_mcat_id',
                    'b.uom',
                    'b.order_id',
                    'b.consumption',
                    'b.garments_qty as garment_qty',
                    'b.pi_revision_price',
                    'b.pi_revision_value',
                    DB::raw('false AS imp_uom'),
                    DB::raw('null AS imp_value'),
                    'd.item_name',
                    'e.mr_product_pallete_name as mr_product_size_name',
                    'g.measurement_short_name',
                    'h.stl_description',
                    'i.construction',
                ])
                ->where('a.id', $pi_id)
                ->orderBy('a.pi_no', 'ASC')
                ->distinct('a.id')
                ->get();
            collect($pi)->map(function ($q) use ($getColor) {
                $q->pi_unit_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_unit_price;
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                return $q;
            });

            $details_size = DB::table('cm_pi_size_details as a')
                ->leftJoin('mr_product_size as c', 'a.size_id', 'c.id')
                ->whereIn('cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                ->select([
                    'a.*',
                    'c.mr_product_pallete_name as mr_product_size_name',
                ])
                ->get();
            collect($details_size)->map(function ($q) use ($getColor, $getCountry) {
                $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
                return $q;
            });
            $pi_size_details = DB::table('cm_pi_size_details as sd')
                ->leftJoin('mr_product_size as s', 'sd.size_id', 's.id')
                ->leftJoin('mr_purchase_order as mpo', 'sd.po_id', '=', 'mpo.po_id')
                ->leftJoin('mr_supplier_shades as t', 'sd.shade_id', 't.id')
                ->leftJoin('mr_thread_brand as b', 'sd.brand', 'b.id')
                ->leftJoin('mr_tex_count as tx', 'sd.tex_id', 'tx.id')
                ->select(
                    'sd.*',
                    'mpo.remarks as pc_nine',
                    's.mr_product_pallete_name as size',
                    't.shade_name',
                    'b.id as brand_id',
                    'b.name as brand',
                    'tx.tex_name',
                    'tx.length'
                )
                ->whereIn('sd.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                ->get();
            collect($pi_size_details)->map(function ($q) use ($getColor, $getCountry) {
                $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
                return $q;
            });
            if (!$pi_size_details->isEmpty()) {
                $pi_size_details = collect($pi_size_details)->groupBy('cm_pi_details_id', true);
            }

            $zipper_details = DB::table('cm_pi_zipper_details as zd')
                ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
                ->leftJoin('mr_purchase_order as mpo', 'zd.po_id', '=', 'mpo.po_id')
                ->select(
                    'zd.*',
                    't.tape_color',
                    'mpo.remarks as pc_nine'
                )
                ->whereIn('zd.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                ->get();
            collect($zipper_details)->map(function ($q) use ($getColor) {
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                return $q;
            });
            if (!$zipper_details->isEmpty()) {
                $zipper_details = collect($zipper_details)->groupBy('cm_pi_details_id', true);
            }
            $con_imp_pi_data = DB::table('mbmcomm.import_child_pi')->whereIn('cm_pi_master_id', $pi->pluck('id'))->get();
            $pi = $pi->toArray();
            $new_pi = [];
            foreach ($pi as $item) {
                if ($item->item_name == 'Thread' && $item->depends_on != '0') {
                    $new_item = new \StdClass();
                    $new_item = clone $item;
                    $details = collect([]);
                    $size_details = isset($pi_size_details[$new_item->cm_pi_details_id]) ? $pi_size_details[$new_item->cm_pi_details_id] : [];
                    $with_color  = collect($size_details)->where('clr_id', '<>', 0);
                    if (count($with_color) > 0) {
                        $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) {
                            $sd = (object)[];
                            $sd->clr_id = collect($q)->first()->clr_id;
                            $sd->clr_name = collect($q)->first()->clr_name;
                            $sd->pc_nine = collect($q)->first()->pc_nine;
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function ($sd) {
                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function ($sd) {
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->remarks = collect($sd)->first()->remarks;
                                $shade->texes = collect($sd);

                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                $shade->rowSpan = count($shade->texes);
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                            return $sd;
                        });
                        $details = collect($details)->merge($with_color);
                    }

                    $without_color = collect($size_details)->where('clr_id', 0);
                    if (count($without_color) > 0) {
                        $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) {
                            $sd = (object)[];
                            $sd->clr_id = '';
                            $sd->clr_name = '';
                            $sd->pc_nine = '';
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function ($sd) {
                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function ($sd) {
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->texes = collect($sd);
                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                $shade->rowSpan = count($shade->texes);
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                            return $sd;
                        });
                        $details = collect($details)->merge($without_color);
                    }
                    $new_item->pi_size_details = $details;
                    foreach ($new_item->pi_size_details as $dtl1) {
                        foreach ($dtl1->shades as $dtl2) {
                            foreach ($dtl2->texes as $dtl3) {
                                $new_item->check = false;
                                $new_item->clr_id = $dtl3->clr_id ?? null;
                                $new_item->clr_name = $dtl3->clr_name ?? null;
                                $new_item->tape_id = null;
                                $new_item->tape_color = null;
                                $new_item->size_length = $dtl3->length ?? null;
                                $new_item->mr_product_size_name = $dtl3->size ?? null;
                                $new_item->mr_product_size_id = $dtl3->size_id ?? null;
                                $new_item->pi_qty = $dtl3->pi_qty ?? null;
                                $new_item->pi_value = $dtl3->pi_value ?? null;
                                $new_item->pi_unit_price = $dtl3->pi_price ?? null;
                                $new_item->pc_nine = $dtl3->pc_nine ?? null;
                                $new_item->zipper_details_id = null;
                                $new_item->size_details_id = $dtl3->id ?? null;
                                $new_item->stl_description = $dtl3->remarks ?? null;
                                $new_item->shade_name = $dtl3->shade_name ?? null;
                                $new_item->shade_id = $dtl3->shade_id ?? null;
                                $new_item->brand = $dtl3->brand ?? null;
                                $new_item->brand_id = $dtl3->brand_id ?? null;
                                $new_item->tex_name = $dtl3->tex_name ?? null;
                                $new_item->tex_id = $dtl3->tex_id ?? null;
                                $new_item->qty = null;
                                $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_size_details_id', $dtl3->id)->sum('qty') ?? null;
                                $new_item->garment_qty = $dtl3->garment_qty ?? null;
                                $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                                $new_item->teeth_color =  null;
                                $new_item->puller_color =  null;
                                $new_item->teeth_color_reference =  null;
                                $new_item->puller_color_reference =  null;
                                $new_item->country_id = $dtl3->country_id ?? null;
                                $new_item->country_name = $dtl3->country_name ?? null;
                                $xy = clone $new_item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                } elseif (($item->item_name == 'Zipper' || $item->item_name == 'Hidden Zipper') && ($item->depends_on != '0')) {
                    $new_item = new \StdClass();
                    $new_item = clone $item;
                    $size_dtls = isset($zipper_details[$new_item->cm_pi_details_id]) ? $zipper_details[$new_item->cm_pi_details_id] : [];
                    $new_item->pi_size_details = collect($size_dtls)->groupBy('clr_id')->map(function ($z) {
                        $color = (object)[];
                        $color->clr_id = collect($z)->first()->clr_id;
                        $color->clr_name = collect($z)->first()->clr_name;
                        $color->pc_nine = collect($z)->first()->pc_nine;
                        $color->tape = collect($z)->groupBy('tape_id')->map(function ($t) {
                            $tape = (object)[];
                            $tape->tape_id = collect($t)->first()->tape_id;
                            $tape->tape_color = collect($t)->first()->tape_color;
                            $tape->sizes = collect($t)->map(function ($s) {
                                $product_size = explode(',', $s->mr_product_size_name);
                                $sizes =  [];
                                if (count($product_size) > 0) {

                                    foreach ($product_size as $key => $value) {
                                        $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                        $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                        $check_size_integer = end($check_size);
                                        $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                    }
                                }

                                $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';

                                return $s;
                            });
                            $tape->rowSpan = count($t);
                            return $tape;
                        })->values();
                        $color->rowSpan = count($z);
                        return $color;
                    })->values();
                    foreach ($new_item->pi_size_details as $dtl1) {
                        foreach ($dtl1->tape as $dtl2) {
                            foreach ($dtl2->sizes as $dtl3) {
                                $new_item->check = false;
                                $new_item->clr_id = $dtl3->clr_id ?? null;
                                $new_item->clr_name = $dtl3->clr_name ?? null;
                                $new_item->tape_id = $dtl3->tape_id ?? null;
                                $new_item->tape_color = $dtl3->tape_color ?? null;
                                $new_item->size_length = $dtl3->size_length ?? null;
                                $new_item->mr_product_size_name = $dtl3->size_name ?? null;
                                $new_item->mr_product_size_id = null;
                                $new_item->pi_qty = $dtl3->pi_qty ?? null;
                                $new_item->pi_value = $dtl3->pi_value ?? null;
                                $new_item->pi_unit_price = $dtl3->pi_price ?? null;
                                $new_item->pc_nine = $dtl3->pc_nine ?? null;
                                $new_item->zipper_details_id = $dtl3->id ?? null;
                                $new_item->size_details_id = null;
                                $new_item->shade_name = null;
                                $new_item->shade_id = null;
                                $new_item->brand = null;
                                $new_item->brand_id = null;
                                $new_item->tex_name = null;
                                $new_item->tex_id = null;
                                $new_item->qty = null;
                                $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_zipper_details_id', $dtl3->id)->sum('qty') ?? null;
                                $new_item->garment_qty = $dtl3->qty ?? null;
                                $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                                $new_item->teeth_color = $dtl3->teeth_color ?? null;
                                $new_item->puller_color = $dtl3->puller_color ?? null;
                                $new_item->teeth_color_reference = $dtl3->teeth_color_reference ?? null;
                                $new_item->puller_color_reference = $dtl3->puller_color_reference ?? null;
                                $new_item->country_id = null;
                                $new_item->country_name = null;
                                $xy = clone $new_item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                } else {
                    if ($item->depends_on == '0') {
                        $item->check = false;
                        $item->tape_id = null;
                        $item->tape_color = null;
                        $item->size_length = null;
                        $item->pc_nine = null;
                        $item->zipper_details_id = null;
                        $item->size_details_id = null;
                        $item->shade_name = null;
                        $item->shade_id = null;
                        $item->brand = null;
                        $item->brand_id = null;
                        $item->tex_name = null;
                        $item->tex_id = null;
                        $item->qty = null;
                        $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $item->id)->where('cm_pi_details_id', $item->cm_pi_details_id)->sum('qty') ?? null;
                        $item->teeth_color =  null;
                        $item->puller_color =  null;
                        $item->teeth_color_reference =  null;
                        $item->puller_color_reference =  null;
                        $item->country_id = null;
                        $item->country_name = null;

                        $xy = clone $item;
                        $new_pi[] = $xy;
                    } else {
                        if ($item->depends_on == '1' || $item->depends_on == '4') {
                            if ($item->depends_on == '1') {
                                $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id');
                            } else {
                                $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('country_name');
                            }
                            foreach ($details as $detail) {
                                $item->check = false;
                                $item->clr_id = $detail->first()->clr_id ?? null;
                                $item->clr_name = $detail->first()->clr_name ?? null;
                                $item->tape_id = null;
                                $item->tape_color = null;
                                $item->size_length = null;
                                $item->pc_nine = null;
                                $item->zipper_details_id = null;
                                $item->size_details_id = $detail->first()->id ?? null;
                                $item->shade_name = null;
                                $item->shade_id = null;
                                $item->brand = null;
                                $item->brand_id = null;
                                $item->tex_name = null;
                                $item->tex_id = null;
                                $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                                $item->mr_product_size_id = $detail->first()->size_id ?? null;
                                $item->pi_qty = $detail->sum('pi_qty') ?? null;
                                $item->pi_value = $detail->sum('pi_value') ?? null;
                                $item->pi_unit_price = $detail->avg('pi_price') ?? null;
                                $item->qty = null;
                                $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                $item->garment_qty = $detail->first()->garment_qty ?? null;
                                $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                                $item->teeth_color =  null;
                                $item->puller_color =  null;
                                $item->teeth_color_reference =  null;
                                $item->puller_color_reference =  null;
                                $item->country_name =  $detail->first()->country_name ?? null;
                                $item->country_id =  $detail->first()->country_id ?? null;

                                $xy = clone $item;
                                $new_pi[] = $xy;
                            }
                        } elseif ($item->depends_on == '2') {
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('size_id');
                            foreach ($details as $detail) {
                                $item->check = false;
                                $item->clr_id = $detail->first()->clr_id ?? null;
                                $item->clr_name = $detail->first()->clr_name ?? null;
                                $item->tape_id = null;
                                $item->tape_color = null;
                                $item->size_length = null;
                                $item->pc_nine = null;
                                $item->zipper_details_id = null;
                                $item->size_details_id = $detail->first()->id ?? null;
                                $item->shade_name = null;
                                $item->shade_id = null;
                                $item->brand = null;
                                $item->brand_id = null;
                                $item->tex_name = null;
                                $item->tex_id = null;
                                $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                                $item->mr_product_size_id = $detail->first()->size_id ?? null;
                                $item->pi_qty = $detail->sum('pi_qty') ?? null;
                                $item->pi_value = $detail->sum('pi_value') ?? null;
                                $item->pi_unit_price = $detail->avg('pi_price') ?? null;
                                $item->qty = null;
                                $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                $item->garment_qty = $detail->first()->garment_qty ?? null;
                                $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                                $item->teeth_color =  null;
                                $item->puller_color =  null;
                                $item->teeth_color_reference =  null;
                                $item->puller_color_reference =  null;
                                $item->country_name =  $detail->first()->country_name ?? null;
                                $item->country_id =  $detail->first()->country_id ?? null;
                                $xy = clone $item;
                                $new_pi[] = $xy;
                            }
                        } elseif ($item->depends_on == '3' || $item->depends_on == '5') {
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id', 'size_id');
                            foreach ($details as $detail) {
                                foreach ($detail as $dtl) {
                                    $item->check = false;
                                    $item->clr_id = $dtl->clr_id ?? null;
                                    $item->clr_name = $dtl->clr_name ?? null;
                                    $item->tape_id = null;
                                    $item->tape_color = null;
                                    $item->size_length = null;
                                    $item->pc_nine = null;
                                    $item->zipper_details_id = null;
                                    $item->size_details_id = $dtl->id ?? null;;
                                    $item->shade_name = null;
                                    $item->shade_id = null;
                                    $item->brand = null;
                                    $item->brand_id = null;
                                    $item->tex_name = null;
                                    $item->tex_id = null;
                                    $item->mr_product_size_name = $dtl->mr_product_size_name ?? null;
                                    $item->mr_product_size_id = $dtl->size_id ?? null;
                                    $item->pi_qty = $dtl->pi_qty ?? null;
                                    $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                    $item->pi_value = $dtl->pi_value ?? null;
                                    $item->pi_unit_price = $dtl->pi_price ?? null;
                                    $item->qty = null;
                                    $item->garment_qty = $dtl->garment_qty ?? null;
                                    $item->consumption = $dtl->pi_unit_consumption ?? null;
                                    $item->teeth_color =  null;
                                    $item->puller_color =  null;
                                    $item->teeth_color_reference =  null;
                                    $item->puller_color_reference =  null;
                                    $item->country_name =  $detail->first()->country_name ?? null;
                                    $item->country_id =  $detail->first()->country_id ?? null;
                                    $xy = clone $item;
                                    $new_pi[] = $xy;
                                }
                            }
                        }
                    }
                }
            }
            $data['pi_info'] = new \StdClass();
            $data['pi_info']->pi_data = $new_pi;
            $data['pi_info']->total_receive_qty = null;
            $data['pi_info']->total_pi_qty = null;
            $data['pi_info']->pi_id = $pi_id;
            $data['pi_info']->pi_no = collect($pi)->first()->pi_no;
            return $data;
        } catch (\Exception $e) {
            return [];
        }
    }
}
