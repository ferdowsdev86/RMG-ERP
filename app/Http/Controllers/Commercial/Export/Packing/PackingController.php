<?php

namespace App\Http\Controllers\Commercial\Export\Packing;

use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportChildPOInfo;
use App\Models\Merch\PurchaseOrder;
use App\Models\Production\PoPacking;
use App\Services\Commercial\ExportService;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class PackingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['unit'] = unit_by_id();
        $data['buyer'] = buyer_by_id();
        $data['gender'] = DB::table('gender')->get();
        return view('commercial.export.packing.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $packing_no = date("Ymd") . time();
            foreach ($request->field as $key => $value) {
                $pr_po_packing = [];
                //insert or update carton info
                $total_packing_qty = DB::table('mbm_production.pr_po_packing')->where('po_id', $key)->groupBy('po_id')->select(DB::raw('sum(packing_qty) as packing_qty'))->first()->packing_qty ?? 0;

                foreach ($value['size_information'] as $size_info) {
                    if (!isset($size_info['packing_qty'])) {
                        continue;
                    }
                    if ($size_info['packing_qty'] == 0) {
                        continue;
                    }
                    $total_packing_qty += $size_info['packing_qty'];
                }

                $mr_purchase_order = DB::table('mr_purchase_order as a')
                    ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
                    ->select('a.*', 'b.mr_buyer_b_id')
                    ->where('a.po_id', $key)
                    ->first();

                $po_qty = $mr_purchase_order->po_qty ?? null;
                if ($total_packing_qty == $po_qty) {
                    $packing_status = 1;
                } elseif ($total_packing_qty < $po_qty) {
                    $packing_status = 2;
                } elseif ($total_packing_qty > $po_qty) {
                    $packing_status = 3;
                }

                /*DB::table('mr_purchase_order')
                    ->where('po_id', $key)
                    ->update([
                        'carton_qty' => $value['carton_information']['carton_qty'],
                        'carton_size' => $value['carton_information']['carton_size'],
                        'cbm' => $value['carton_information']['cbm'],
                        'net_weight' => $value['carton_information']['net_weight'],
                        'gross_weight' => $value['carton_information']['gross_weight'],
                        'net_net_weight' => $value['carton_information']['net_net_weight'],
                        'carton_weight' => $value['carton_information']['carton_weight'] ?? null,
                        'other_weight' => $value['carton_information']['other_weight'] ?? null,
                        'lot_no' => isset($value['carton_information']['lot_no']) && $mr_purchase_order->mr_buyer_b_id == "51" ? $value['carton_information']['lot_no'] : null,

                        'packing_type' => isset($value['carton_information']['packing_type']) && $mr_purchase_order->mr_buyer_b_id == "51" ? $value['carton_information']['packing_type'] : null,
                        'assort_carton_qty' => isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'assort' || $value['carton_information']['packing_type'] == 'combine') && $mr_purchase_order->mr_buyer_b_id == "51" ? $value['carton_information']['assort_carton_qty'] : null,
                        'assort_cbm' => isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'assort' || $value['carton_information']['packing_type'] == 'combine') && $mr_purchase_order->mr_buyer_b_id == "51" ? $value['carton_information']['assort_cbm'] : null,
                        'assort_net_weight' => isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'assort' || $value['carton_information']['packing_type'] == 'combine') && $mr_purchase_order->mr_buyer_b_id == "51" ? $value['carton_information']['assort_net_weight'] : null,
                        'assort_gross_weight' => isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'assort' || $value['carton_information']['packing_type'] == 'combine') && $mr_purchase_order->mr_buyer_b_id == "51" ? $value['carton_information']['assort_gross_weight'] : null,

                        'packing_status' => $packing_status,
                    ]);*/
                $po = PurchaseOrder::find($key);

                if ($po) {

                    $carton = $value['carton_information'];
                    $buyer51 = ($po->mr_buyer_b_id == 51);
                    $packingType = $carton['packing_type'] ?? null;
                    $isAssort = in_array($packingType, ['assort', 'combine']);

                    $po->update([
                        // 'carton_qty'        => $carton['carton_qty'],
                        // 'carton_size'       => $carton['carton_size'],
                        'cbm'               => $carton['cbm'],
                        'net_weight'        => $carton['net_weight'],
                        'gross_weight'      => $carton['gross_weight'],
                        'net_net_weight'    => $carton['net_net_weight'],
                        'carton_weight'     => $carton['carton_weight'] ?? null,
                        'other_weight'      => $carton['other_weight'] ?? null,

                        // Only for buyer 51
                        'lot_no'            => $buyer51 ? ($carton['lot_no'] ?? null) : null,
                        'packing_type'      => $buyer51 ? ($packingType) : null,

                        'assort_carton_qty' => ($buyer51 && $isAssort) ? ($carton['assort_carton_qty'] ?? null) : null,
                        'assort_cbm'        => ($buyer51 && $isAssort) ? ($carton['assort_cbm'] ?? null) : null,
                        'assort_net_weight' => ($buyer51 && $isAssort) ? ($carton['assort_net_weight'] ?? null) : null,
                        'assort_gross_weight'=>($buyer51 && $isAssort) ? ($carton['assort_gross_weight'] ?? null) : null,

                        'packing_status'    => $packing_status,
                    ]);
                }
                //insert or update packing info
                foreach ($value['size_information'] as $size_info) {
                    if (!isset($size_info['packing_qty'])) {
                        continue;
                    }
                    if ($size_info['packing_qty'] == 0) {
                        continue;
                    }
                    $pr_po_packing_id = DB::table('mbm_production.pr_po_packing')->insertGetId([
                        'po_id' => $size_info['po_id'],
                        'mr_product_size_id' => $size_info['mr_product_size_id'],
                        'pcs_per_ctn' => $size_info['pcs_per_ctn'] ?? null,
                        'carton' => $size_info['carton'] ?? null,
                        'packing_qty' => $size_info['packing_qty'] ?? null,
                        'balance' => $size_info['balance'] ?? null,

                        'gross_weight' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($size_info['gross_weight'])) ? $size_info['gross_weight'] : null,

                        'net_weight' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($size_info['net_weight'])) ? $size_info['net_weight'] : null,

                        'net_net_weight' => $size_info['net_net_weight'] ?? null,
                        'total_weight' => $size_info['total_weight'] ?? null,
                        'total_net_weight' => $size_info['total_net_weight'] ?? null,
                        'kits' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'assort' || $value['carton_information']['packing_type'] == 'combine') && isset($size_info['kits'])) ?  $size_info['kits'] : null,

                        'cbm' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($size_info['cbm'])) ?  $size_info['cbm'] : null,

                        'carton_qty' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($size_info['carton_qty'])) ?  $size_info['carton_qty'] : null,

                        'packing_date' => date("Y-m-d"),
                        'packing_no' => $packing_no,
                        'created_by' => auth()->user()->id,
                    ]);
                    if ($pr_po_packing_id && $mr_purchase_order->mr_buyer_b_id == "51" && isset($size_info['carton_info']) && !empty($size_info['carton_info'])) {
                        foreach ($size_info['carton_info'] as $carton_info) {
                            $packing_type = null;
                            if (isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'assort')) {
                                $packing_type = 'Assort';
                            } else if (isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'solid')) {
                                $packing_type = 'Solid';
                            } else if (isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'combine')) {
                                $packing_type = isset($carton_info['packing_type']) ? $carton_info['packing_type'] : null;
                            }

                            DB::table('mbm_production.pr_po_packing_carton')->insert([
                                'packing_type' => $packing_type,
                                'packing_qty' => isset($value['carton_information']['packing_type']) && ($value['carton_information']['packing_type'] == 'combine') && isset($carton_info['packing_qty']) ? $carton_info['packing_qty'] : null,
                                'pr_po_packing_id' => $pr_po_packing_id,
                                'carton_measurement' => $packing_type == 'Solid' && isset($carton_info['carton_measurement']) ? $carton_info['carton_measurement'] : null,
                                'carton_qty' => $carton_info['carton_qty'] ?? null,
                                'cbm' => isset($carton_info['cbm']) ?  $carton_info['cbm'] : null,
                                'per_ctn_gross_weight' => ($packing_type == 'Solid' && isset($carton_info['per_ctn_gross_weight'])) ? $carton_info['per_ctn_gross_weight'] : null,
                                'gross_weight' => isset($carton_info['gross_weight']) ? $carton_info['gross_weight'] : null,
                                'per_ctn_net_weight' => $packing_type == 'Solid' && isset($carton_info['per_ctn_net_weight']) ? $carton_info['per_ctn_net_weight'] : null,
                                'net_weight' => (isset($carton_info['net_weight'])) ? $carton_info['net_weight'] : null,

                            ]);
                        }
                    }
                }
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Packing Qty Has Been Inserted Successfully';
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

        try {
            $pr_po_file = DB::table('mbm_production.pr_po_file')->where('packing_no', $id)->get();

            collect($pr_po_file)->map(function ($q, $k) {
                $filename = explode('-', $q->path);
                $q->filename = $filename[array_key_last($filename)];
                return $q;
            });

            $data['value'] = $pr_po_file->chunk(3);
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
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
        try {
            $po_sixe_qty = DB::table('mr_po_size_qty AS a')
                ->join('mr_product_size AS b', 'a.mr_product_size_id', 'b.id')
                ->select([
                    'a.*',
                    'b.mr_product_pallete_name',
                    DB::raw("null AS gender"),
                    DB::raw("null AS kits"),
                    DB::raw("null AS cbm"),
                    DB::raw("null AS net_weight"),
                    DB::raw("null AS gross_weight"),
                    DB::raw("null AS carton_qty"),
                    DB::raw("null AS assort_carton_qty"),
                    DB::raw("null AS assort_cbm"),
                    DB::raw("null AS assort_net_weight"),
                    DB::raw("null AS assort_gross_weight"),
                ])
                ->where('a.po_id', $id)
                ->whereNotNull('a.qty')
                ->where('a.qty', '!=', 0)
                ->get()->toArray();
            $packing_qty = DB::table('mbm_production.pr_po_packing')
                ->where('po_id', $id)
                ->groupby('mr_product_size_id')
                ->select('mr_product_size_id', DB::raw('sum(packing_qty) as packing_qty'))
                ->get();
            collect($po_sixe_qty)->map(function ($q, $k) use ($packing_qty) {
                $q->previous_packing_qty = $packing_qty->where('mr_product_size_id', $q->mr_product_size_id)->first()->packing_qty ?? '';
                $q->pcs_per_ctn = null;
                $q->carton = null;
                $q->gross_weight = null;
                $q->carton_info = [['packing_type' => null, 'packing_qty' => null, 'carton_measurement' => null, 'carton_qty' => null, 'cbm' => null, 'net_weight' => null, 'gross_weight' => null, 'per_ctn_net_weight' => null, 'per_ctn_gross_weight' => null]];
                return $q;
            });
            $data['value'] = $po_sixe_qty;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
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
        DB::beginTransaction();
        try {
            $new_packing_info = collect($request->po_data);
            // delete previous packing
            $previous_pr_po_packing = DB::table('mbm_production.pr_po_packing')->where('packing_no', $id)->get();
            $previous_packing_info_ids = $previous_pr_po_packing->pluck('id')->toArray();
            $pr_po_packing_inserted_id = [];

            $pr_po_packing_carton_ids = DB::table('mbm_production.pr_po_packing_carton')->whereIn('pr_po_packing_id', $previous_packing_info_ids)->pluck('id');
            $new_pr_po_packing_carton_ids = [];
            foreach ($new_packing_info as $packing_info) {
                foreach ($packing_info['po_size_qty'] as $packing) {
                    if ($packing['packing_qty'] == 0 || $packing['packing_qty'] == null) {
                        continue;
                    }
                    $pr_po_packing_inserted_id[] = $previous_pr_po_packing->where('packing_no', $id)->where('po_id', $packing['po_id'])->where('mr_product_size_id', $packing['mr_product_size_id'])->first()->id ?? null;
                }
            }
            $removed_ids = array_diff($previous_packing_info_ids, $pr_po_packing_inserted_id);
            DB::table('mbm_production.pr_po_packing')->whereIn('id', $removed_ids)->delete();


            foreach ($new_packing_info as $packing_info) {

                $total_packing_qty = DB::table('mbm_production.pr_po_packing')->where('packing_no', '!=', $id)->where('po_id', $packing_info['po_id'])->groupBy('po_id')->select(DB::raw('sum(packing_qty) as packing_qty'))->first()->packing_qty ?? 0;
                $packing_status = 0;

                foreach ($packing_info['po_size_qty'] as $packing) {
                    if ($packing['packing_qty'] == 0 || $packing['packing_qty'] == null) {
                        continue;
                    }
                    $total_packing_qty += $packing['packing_qty'];
                }

                $mr_purchase_order = DB::table('mr_purchase_order as a')
                    ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
                    ->where('a.po_id', $packing_info['po_id'])
                    ->select('a.*', 'b.mr_buyer_b_id')
                    ->first();

                $po_qty = $mr_purchase_order->po_qty ?? null;
                if ($total_packing_qty == $po_qty) {
                    $packing_status = 1;
                } elseif ($total_packing_qty < $po_qty) {
                    $packing_status = 2;
                } elseif ($total_packing_qty > $po_qty) {
                    $packing_status = 3;
                }
                DB::table('mr_purchase_order')
                    ->where('po_id', $packing_info['po_id'])
                    ->update([
                        'carton_qty' => $packing_info['carton_qty'],
                        'carton_size' => $packing_info['carton_size'],
                        'cbm' => $packing_info['cbm'],
                        'net_weight' => $packing_info['net_weight'],
                        'gross_weight' => $packing_info['gross_weight'],
                        'net_net_weight' => $packing_info['net_net_weight'],
                        'carton_weight' => $packing_info['carton_weight'] ?? null,
                        'other_weight' => $packing_info['other_weight'] ?? null,
                        'lot_no' => isset($packing_info['lot_no']) && $mr_purchase_order->mr_buyer_b_id == "51" ? $packing_info['lot_no'] : null,
                        'packing_type' => isset($packing_info['packing_type']) && $mr_purchase_order->mr_buyer_b_id == "51" ? $packing_info['packing_type'] : null,
                        'packing_status' => $packing_status,
                        'assort_carton_qty' => isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'assort' || $packing_info['packing_type'] == 'combine') && $mr_purchase_order->mr_buyer_b_id == "51" ? $packing_info['assort_carton_qty'] : null,
                        'assort_cbm' => isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'assort' || $packing_info['packing_type'] == 'combine') && $mr_purchase_order->mr_buyer_b_id == "51" ? $packing_info['assort_cbm'] : null,
                        'assort_net_weight' => isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'assort' || $packing_info['packing_type'] == 'combine') && $mr_purchase_order->mr_buyer_b_id == "51" ? $packing_info['assort_net_weight'] : null,
                        'assort_gross_weight' => isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'assort' || $packing_info['packing_type'] == 'combine') && $mr_purchase_order->mr_buyer_b_id == "51" ? $packing_info['assort_gross_weight'] : null,
                    ]);

                //insert or update packing info
                foreach ($packing_info['po_size_qty'] as $packing) {
                    if ($packing['packing_qty'] == 0 || $packing['packing_qty'] == null) {
                        continue;
                    }

                    $pr_po_packing = PoPacking::updateOrCreate(
                        ['packing_no' => $id, 'po_id' => $packing['po_id'], 'mr_product_size_id' => $packing['mr_product_size_id']],
                        [
                            'pcs_per_ctn' => $packing['pcs_per_ctn'] ?? null,
                            'carton' => $packing['carton'] ?? null,
                            'packing_qty' => $packing['packing_qty'],
                            'balance' => $packing['balance'] ?? null,

                            'gross_weight' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($packing['gross_weight'])) ? $packing['gross_weight'] : null,

                            'net_weight' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($packing['net_weight'])) ? $packing['net_weight'] : null,


                            'net_net_weight' => $packing['net_net_weight'] ?? null,
                            'total_weight' => $packing['total_weight'] ?? null,
                            'total_net_weight' => $packing['total_net_weight'] ?? null,
                            'kits' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'assort' || $packing_info['packing_type'] == 'combine') && isset($packing['kits'])) ?  $packing['kits'] : null,

                            'cbm' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($packing['cbm'])) ?  $packing['cbm'] : null,
                            'carton_qty' => ($mr_purchase_order->mr_buyer_b_id == "51" && isset($packing['carton_qty'])) ?  $packing['carton_qty'] : null,

                            'updated_by' => auth()->user()->id,
                        ]
                    );

                    if ($mr_purchase_order->mr_buyer_b_id == "51" && isset($packing['carton_info']) && !empty($packing['carton_info'])) {
                        foreach ($packing['carton_info'] as $carton_info) {

                            $packing_type = null;
                            if (isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'assort')) {
                                $packing_type = 'Assort';
                            } else if (isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'solid')) {
                                $packing_type = 'Solid';
                            } else if (isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'combine')) {
                                $packing_type = isset($carton_info['packing_type']) ? $carton_info['packing_type'] : null;
                            }




                            DB::table('mbm_production.pr_po_packing_carton')
                                ->updateOrInsert(
                                    ['id' => $carton_info['id'] ?? null],
                                    [
                                        'packing_type' => $packing_type,
                                        'packing_qty' => isset($packing_info['packing_type']) && ($packing_info['packing_type'] == 'combine') && isset($carton_info['packing_qty']) ? $carton_info['packing_qty'] : null,
                                        'pr_po_packing_id' => $pr_po_packing->id,

                                        'carton_measurement' =>  $packing_type == 'Solid' && isset($carton_info['carton_measurement']) ? $carton_info['carton_measurement'] : null,



                                        'carton_qty' => $carton_info['carton_qty'] ?? null,

                                        'cbm' => isset($carton_info['cbm']) ?  $carton_info['cbm'] : null,

                                        'per_ctn_net_weight' => $packing_type == 'Solid' && isset($carton_info['per_ctn_net_weight']) ? $carton_info['per_ctn_net_weight'] : null,
                                        'gross_weight' =>  isset($carton_info['gross_weight']) ? $carton_info['gross_weight'] : null,

                                        'per_ctn_gross_weight' =>  ($packing_type == 'Solid' && isset($carton_info['per_ctn_gross_weight'])) ? $carton_info['per_ctn_gross_weight'] : null,
                                        'net_weight' =>  isset($carton_info['net_weight']) ? $carton_info['net_weight'] : null,
                                    ]
                                );
                            if (isset($carton_info['id'])) {
                                $new_pr_po_packing_carton_ids[] = $carton_info['id'];
                            }
                        }
                    }
                }
            }

            $removed_pr_po_packing_carton_ids = array_diff($pr_po_packing_carton_ids->toArray(), $new_pr_po_packing_carton_ids);

            DB::table('mbm_production.pr_po_packing_carton')->whereIn('id', $removed_pr_po_packing_carton_ids)->delete();
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Packing Qty Has Been Update Successfully';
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
        DB::beginTransaction();
        try {
            $previous_pr_po_packing = DB::table('mbm_production.pr_po_packing')->where('packing_no', $id)->distinct()->get();
            $po_ids = $previous_pr_po_packing->pluck('po_id');

            $pr_po_packing_list = DB::table('mbm_production.pr_po_packing_list')->whereIn('packing_id', $previous_pr_po_packing->pluck('id'))->get();

            DB::table('mbm_production.pr_po_packing')->where('packing_no', $id)->delete();
            DB::table('mbm_production.pr_po_packing_carton')->whereIn('pr_po_packing_id', $previous_pr_po_packing->pluck('id'))->delete();
            $pr_po_packing = DB::table('mbm_production.pr_po_packing')->whereIn('po_id', $po_ids)->get();
            if ($pr_po_packing->count() == 0) {
                foreach ($po_ids as $po_id) {
                    DB::table('mr_purchase_order')
                        ->where('po_id', $po_id)
                        ->update([
                            'packing_status' => 0,
                        ]);
                }
            } else {
                $po = DB::table('mr_purchase_order')
                    ->whereIn('po_id', $po_ids)
                    ->get();
                foreach ($po_ids as $po_id) {
                    $packing_status = 0;
                    $total_packing_qty = $pr_po_packing->where('po_id', $po_id)->sum('packing_qty') ?? 0;
                    $po_qty = $po->where('po_id', $po_id)->first()->po_qty ?? null;

                    if ($total_packing_qty == $po_qty) {
                        $packing_status = 1;
                    } elseif ($total_packing_qty < $po_qty) {
                        $packing_status = 2;
                    } elseif ($total_packing_qty > $po_qty) {
                        $packing_status = 3;
                    }

                    DB::table('mr_purchase_order')
                        ->where('po_id', $po_id)
                        ->update([
                            'packing_status' => $packing_status,
                        ]);
                }
            }

            $pr_po_files = DB::table('mbm_production.pr_po_file')->where('packing_no', $id)->get();
            foreach ($pr_po_files as $pr_po_file) {
                if (File::exists(public_path($pr_po_file->path))) {
                    File::delete(public_path($pr_po_file->path));
                }
            }

            DB::table('mbm_production.pr_po_file')->where('packing_no', $id)->delete();

            DB::table('mbm_production.pr_po_packing_lot')->whereIn('pack_list_id', $pr_po_packing_list->pluck('id'))->delete();
            DB::table('mbm_production.pr_po_packing_size')->whereIn('pack_list_id', $pr_po_packing_list->pluck('id'))->delete();
            DB::table('mbm_production.pr_po_packing_list')->whereIn('id', $pr_po_packing_list->pluck('id'))->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'SuccessFully Packing Info delete';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function getPoData(Request $request)
    {
        try {
            $from_date = $request->from_date;
            $to_date = $request->to_date;

            if ($request->date_type == "week") {
                $from_date = date("Y-m-d", strtotime($request->week));
                $to_date = date("Y-m-d", strtotime($from_date . "+ 6 day"));
            }

            $query = DB::table('mr_purchase_order AS a')
                ->leftJoin('mr_order_entry AS b', 'a.mr_order_entry_order_id', 'b.order_id')
                ->leftJoin('mr_style AS c', 'b.mr_style_stl_id', 'c.stl_id')
                ->select([
                    'a.*',
                    'b.order_code',
                    'c.stl_no',
                ])
                ->where('a.sent_commercial', 1);

            if ($request->packing_type == '1') {
                $query->where('packing_status', 0);
            } elseif ($request->packing_type == '2') {
                $query->where('packing_status', 2);
            } elseif ($request->packing_type == '3') {
                $query->whereIn('packing_status', [0, 2]);
            }

            $po = $query->where('b.prod_unit', $request->unit)
                ->where('b.mr_buyer_b_id', $request->buyer)
                ->whereBetween('a.po_ex_fty', [$from_date, $to_date])->get();

            $po_packing = DB::table('mbm_production.pr_po_packing')
                ->groupBy('po_id')
                ->whereIn('po_id', $po->pluck('po_id'))
                ->select('po_id', DB::raw('sum(packing_qty) as total_packing_qty'))
                ->get();
            $getColor = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $getCountry = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
            collect($po)->map(function ($q, $k) use ($po_packing, $getColor, $getCountry) {
                $q->pre_packing_qty = $po_packing->where('po_id', $q->po_id)->first()->total_packing_qty ?? 0;
                $q->lot_no = null;
                $q->packing_type = 'assort';
                $q->total_packing_qty = 0;
                $q->po_delivery_country_name = $getCountry[$q->po_delivery_country] ?? null;
                $q->color = $getColor[$q->clr_id] ?? null;
                return $q;
            });
            $data['value'] = $po;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    function list()
    {
        $data['user'] = auth()->user();
        $data['user']->super_admin = $data['user']->hasRole('Super Admin');
        $data['user']->developer = $data['user']->hasRole('Developer');
        $data['value'] = DB::table('mbm_production.pr_po_packing as a')
            ->leftJoin('mr_purchase_order as b', 'a.po_id', 'b.po_id')
            ->leftJoin('mbm_production.pr_po_file as c', 'a.packing_no', 'c.packing_no')

            ->groupBy('a.packing_no')->select([
                'a.packing_no',
                DB::raw('sum(a.packing_qty) as total_packing_qty'),
                DB::raw("GROUP_CONCAT(distinct  b.po_no SEPARATOR ', ') as po_no"),
                DB::raw("GROUP_CONCAT(distinct  c.path SEPARATOR ', ') as paths"),
                DB::raw("GROUP_CONCAT(distinct  a.lock_status SEPARATOR ',') as lock_status"),
            ])->orderBy('a.id', 'desc')->get();
        collect($data['value'])->map(function ($q) {
            $q->lock_status = in_array('1', explode(',', $q->lock_status)) ?? false;
            return $q;
        });
        return view('commercial.export.packing.list', compact('data'));
    }

    public function uploadFiles(Request $request)
    {
        DB::beginTransaction();
        try {
            $packing_no = $request->packing_no;
            foreach ($request->files as $files) {
                $pr_po_file = [];
                foreach ($files as $file) {
                    $filename = time() . "-" . $file->getClientOriginalName();

                    $directory = 'assets/files/Production/Packing/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    $directory = '/' . $directory;
                    $file->move(public_path($directory), $filename);

                    $dir = $directory . $filename;

                    $pr_po_file[] = [
                        'packing_no' => $packing_no,
                        'path' => $dir,
                    ];
                }
                DB::table('mbm_production.pr_po_file')->insert($pr_po_file);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully File Uploaded';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function download($id)
    {

        $fileName = DB::table('mbm_production.pr_po_file')->where('id', $id)->first()->path ?? '';

        if (File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }
        toastr()->error('File not Found');
        return back();
    }
    public function deleteFile($id)
    {
        DB::beginTransaction();
        try {
            $pr_po_file = DB::table('mbm_production.pr_po_file')->where('id', $id)->first();
            if (File::exists(public_path($pr_po_file->path))) {
                File::delete(public_path($pr_po_file->path));
            }

            DB::table('mbm_production.pr_po_file')->where('id', $id)->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully File delete';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function editPacking($id)
    {
        try {
            $packing_no_wise_packing = DB::table('mbm_production.pr_po_packing')
                ->where('packing_no', $id)->get();
            $po_id = $packing_no_wise_packing->pluck('po_id')->unique();
            $po = DB::table('mr_purchase_order AS a')
                ->leftJoin('mr_order_entry AS b', 'a.mr_order_entry_order_id', 'b.order_id')
                ->leftJoin('mr_style AS c', 'b.mr_style_stl_id', 'c.stl_id')
                ->leftJoin('mr_order_entry AS d', 'a.mr_order_entry_order_id', 'd.order_id')
                ->select([
                    'a.*',
                    'b.order_code',
                    'c.stl_no',
                    'd.mr_buyer_b_id',
                ])->whereIn('a.po_id', $po_id)->get();

            $po_packing = DB::table('mbm_production.pr_po_packing')
                ->whereIn('po_id', $po->pluck('po_id'))
                ->get();

            $packing_carton = DB::table('mbm_production.pr_po_packing_carton')
                ->whereIn('pr_po_packing_id', $po_packing->pluck('id'))
                ->get();
            $po_packing_carton = $packing_carton->groupBy('pr_po_packing_id');
            $getColor = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $getCountry = collect(country_by_id())->pluck('cnt_name', 'cnt_id');

            $po_sixe_qty = DB::table('mr_po_size_qty AS a')
                ->join('mr_product_size AS b', 'a.mr_product_size_id', 'b.id')
                ->select([
                    'a.*',
                    'b.mr_product_pallete_name',
                ])
                ->whereIn('po_id', $po->pluck('po_id'))
                ->whereNotNull('a.qty')
                ->where('a.qty', '!=', 0)
                ->get();

            collect($po_sixe_qty)->map(function ($q, $k) use ($po_packing, $id, $po_packing_carton) {
                $total_packing_qty = $po_packing->where('po_id', $q->po_id)->where('mr_product_size_id', $q->mr_product_size_id)->sum('packing_qty') ?? 0;
                $packing_info = $po_packing->where('po_id', $q->po_id)->where('packing_no', $id)->where('mr_product_size_id', $q->mr_product_size_id);
                if ($packing_info->count() == 0) {
                    $q->carton_info = [['id' => null, 'packing_type' => null, 'packing_qty' => null, 'carton_measurement' => null, 'carton_qty' => null, 'cbm' => null, 'net_weight' => null, 'gross_weight' => null, 'per_ctn_net_weight' => null, 'per_ctn_gross_weight' => null]];
                } elseif ($packing_info->count() > 0) {
                    $q->carton_info = isset($po_packing_carton[$packing_info->values()[0]->id]) ? $po_packing_carton[$packing_info->values()[0]->id]->toArray() : [['id' => null, 'packing_type' => null, 'packing_qty' => null, 'carton_measurement' => null, 'carton_qty' => null, 'cbm' => null, 'net_weight' => null, 'gross_weight' => null, 'per_ctn_net_weight' => null, 'per_ctn_gross_weight' => null]];
                }
                $q->pcs_per_ctn = $packing_info->sum('pcs_per_ctn') ?? 0;
                $q->carton = $packing_info->sum('carton') ?? 0;
                $q->packing_qty = $packing_info->sum('packing_qty') ?? 0;
                $q->gender = $packing_info->first()->gender ?? '';
                $q->kits = $packing_info->first()->kits ?? '';
                $q->carton_qty = $packing_info->first()->carton_qty ?? '';
                $q->cbm = $packing_info->sum('cbm') ?? 0;
                $q->balance = $packing_info->sum('balance') ?? 0;
                $q->gross_weight = $packing_info->sum('gross_weight') ?? 0;
                $q->net_weight = $packing_info->sum('net_weight') ?? 0;
                $q->net_net_weight = $packing_info->sum('net_net_weight') ?? 0;
                $q->total_weight = $packing_info->sum('total_weight') ?? 0;
                $q->total_net_weight = $packing_info->sum('total_net_weight') ?? 0;
                $q->previous_packing_qty = ($total_packing_qty - $q->packing_qty);
                return $q;
            });

            collect($po)->map(function ($q, $k) use ($po_packing, $getColor, $getCountry, $id, $po_sixe_qty, $packing_no_wise_packing) {
                $q->po_size_qty = $po_sixe_qty->where('po_id', $q->po_id) ?? [];
                $total_packing_qty = $po_packing->where('po_id', $q->po_id)->sum('packing_qty') ?? 0;

                $q->total_packing_qty = $po_packing->where('po_id', $q->po_id)->where('packing_no', $id)->sum('packing_qty') ?? 0;
                $q->previous_packing_qty = $total_packing_qty - $q->total_packing_qty;
                $q->po_delivery_country_name = $getCountry[$q->po_delivery_country] ?? null;
                $q->color = $getColor[$q->clr_id] ?? null;
                $q->lock_status = $packing_no_wise_packing->where('po_id', $q->po_id)->first()->lock_status ?? 0;
                return $q;
            });
            $data['gender'] = DB::table('gender')->get();
            $data['value'] = $po;
            $data['packing_no'] = $id;
            $data['buyer_id'] = $po->first()->mr_buyer_b_id ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function getPoAsSuggestion(Request $request)
    {
        try {
            $po_no = $request->po_no;
            $packing_no = $request->packing_no;

            $po = DB::table('mr_purchase_order AS a')
                ->leftJoin('mr_order_entry AS b', 'a.mr_order_entry_order_id', 'b.order_id')
                ->leftJoin('mr_style AS c', 'b.mr_style_stl_id', 'c.stl_id')
                ->select([
                    'a.*',
                    'b.order_code',
                    'c.stl_no',
                ])->where('a.sent_commercial', 1)
                ->whereIn('a.packing_status', [0, 2])
                ->where('b.mr_buyer_b_id', $request->buyer_id)
                ->where('a.po_no', 'like', $po_no . '%')
                ->get();

            $po_packing = DB::table('mbm_production.pr_po_packing')
                ->whereIn('po_id', $po->pluck('po_id'))
                ->get();

            $getColor = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $getCountry = collect(country_by_id())->pluck('cnt_name', 'cnt_id');

            $po_sixe_qty = DB::table('mr_po_size_qty AS a')
                ->join('mr_product_size AS b', 'a.mr_product_size_id', 'b.id')
                ->select([
                    'a.*',
                    'b.mr_product_pallete_name',
                ])
                ->whereIn('po_id', $po->pluck('po_id'))
                ->get();

            collect($po_sixe_qty)->map(function ($q, $k) use ($po_packing, $packing_no) {
                $total_packing_qty = $po_packing->where('po_id', $q->po_id)->where('mr_product_size_id', $q->mr_product_size_id)->sum('packing_qty') ?? 0;
                $q->packing_qty = $po_packing->where('po_id', $q->po_id)->where('packing_no', $packing_no)->where('mr_product_size_id', $q->mr_product_size_id)->sum('packing_qty') ?? 0;
                $q->previous_packing_qty = ($total_packing_qty - $q->packing_qty);
                return $q;
            });

            collect($po)->map(function ($q, $k) use ($po_packing, $getColor, $getCountry, $packing_no, $po_sixe_qty) {
                $q->po_size_qty = $po_sixe_qty->where('po_id', $q->po_id) ?? [];
                $total_packing_qty = $po_packing->where('po_id', $q->po_id)->sum('packing_qty') ?? 0;

                $q->total_packing_qty = $po_packing->where('po_id', $q->po_id)->where('packing_no', $packing_no)->sum('packing_qty') ?? 0;
                $q->previous_packing_qty = $total_packing_qty - $q->total_packing_qty;
                $q->po_delivery_country_name = $getCountry[$q->po_delivery_country] ?? null;
                $q->color = $getColor[$q->clr_id] ?? null;
                return $q;
            });
            $data['value'] = $po;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function viewPacking($packing_no)
    {
        try {
            $po_packing = DB::table('mbm_production.pr_po_packing')
                ->where('packing_no', $packing_no)
                ->get();

            $po_id = $po_packing->pluck('po_id');

            $po = DB::table('mr_purchase_order AS a')
                ->leftJoin('mr_order_entry AS b', 'a.mr_order_entry_order_id', 'b.order_id')
                ->leftJoin('mr_style AS c', 'b.mr_style_stl_id', 'c.stl_id')
                ->select([
                    'a.*',
                    'b.order_code',
                    'b.mr_buyer_b_id',
                    'c.stl_no',
                ])->whereIn('a.po_id', $po_id)->get();

            $getColor = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $getCountry = collect(country_by_id())->pluck('cnt_name', 'cnt_id');

            $po_sixe_qty = DB::table('mbm_production.pr_po_packing AS a')
                ->join('mr_product_size AS b', 'a.mr_product_size_id', 'b.id')
                ->select([
                    'a.*',
                    'b.mr_product_pallete_name',
                ])
                ->where('a.packing_no', $packing_no)
                ->get();
            $mr_po_size_qty = DB::table('mr_po_size_qty')->whereIn('po_id', $po_id)->get();
            collect($po_sixe_qty)->map(function ($q, $k) use ($po_packing, $packing_no, $mr_po_size_qty) {
                $q->qty = $mr_po_size_qty->where('po_id', $q->po_id)->where('mr_product_size_id', $q->mr_product_size_id)->first()->qty ?? null;
                $q->packing_qty = $po_packing->where('po_id', $q->po_id)->where('packing_no', $packing_no)->where('mr_product_size_id', $q->mr_product_size_id)->sum('packing_qty') ?? 0;
                return $q;
            });

            collect($po)->map(function ($q, $k) use ($po_packing, $getColor, $getCountry, $packing_no, $po_sixe_qty) {
                $q->po_size_qty = $po_sixe_qty->where('po_id', $q->po_id) ?? [];
                $q->total_packing_qty = $po_packing->where('po_id', $q->po_id)->where('packing_no', $packing_no)->sum('packing_qty') ?? 0;
                $q->po_delivery_country_name = $getCountry[$q->po_delivery_country] ?? null;
                $q->color = $getColor[$q->clr_id] ?? null;
                return $q;
            });

            $data['value'] = view('commercial.export.packing.packing_view_table', compact('po'))
                ->render();
            $data['packing_no'] = $packing_no;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function sent_to_commercial($packing_no)
    {
        DB::beginTransaction();
        try {

            $getColor = collect(material_color_by_id())->pluck('clr_name', 'clr_id');

            $po_packing = DB::table('mbm_production.pr_po_packing')
                ->where('packing_no', $packing_no)
                ->get();

            $po_packing_po_ids = $po_packing->pluck('po_id')->unique()->values();

            $export_child_po_info = DB::table('mbmcomm.export_child_po_info')->whereIn('mr_purchase_order_id', $po_packing_po_ids)->get();

            $po = DB::table('mr_purchase_order as a')->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')->select('a.*', 'b.mr_buyer_b_id')->whereIn('a.po_id', $po_packing_po_ids)->get();
            $po_wise_packing = $po_packing->groupBy('po_id');
            $export_master_ids = [];
            foreach ($po_wise_packing as $po_id => $packing_data) {
                $po_data = $po->where('po_id', $po_id)->first();
                $export_child_po_info_data = $export_child_po_info->where('mr_purchase_order_id', $po_id)->last() ?? null;

                $export_child_po_info_id = null;

                $total_packing_qty = $packing_data->sum('packing_qty') ?? 0;
                $found_export_master_id = false;
                if (isset($export_child_po_info_data)) {
                    if ($export_child_po_info_data->lock_status == '1') {
                        continue;
                    }
                    $export_child_po_info_id = $export_child_po_info_data->id;
                    $update_data = [];

                    // if ($po_data->mr_buyer_b_id == '68') {
                        $update_data = [
                            'lock_status' => 1,
                        ];
                    // } else {
                    //     $update_data = [
                    //         'cbm' => $po_data->cbm ?? null,
                    //         'net_weight' => $po_data->net_weight ?? null,
                    //         'gross_weight' => $po_data->gross_weight ?? null,
                    //         'net_net_weight' => $po_data->net_net_weight ?? null,
                    //         'inv_qty' => $total_packing_qty ?? null,
                    //         'total_export_qty' => $total_packing_qty ?? null,
                    //         'old_inv_qty' => $export_child_po_info_data->inv_qty ?? null,
                    //         'value' => $total_packing_qty * $po_data->selling_fob ?? null,
                    //         'carton_qty' => $po_data->carton_qty ?? null,
                    //         'size' => $po_data->carton_size ?? null,
                    //         'po_qty' => $po_data->po_qty ?? null,
                    //         'lot_no' => $po_data->lot_no ?? null,
                    //         'clr_code' => $po_data->po_type == 'ppk' ? $po_data->remarks : $getColor[$po_data->clr_id],
                    //         'lock_status' => 1,
                    //     ];
                    // }
                    ExportChildPOInfo::findOrFail($export_child_po_info_data->id)->update($update_data);
                    if (isset($export_child_po_info_data->export_master_id) && $export_child_po_info_data->export_master_id != '0') {
                        $found_export_master_id = true;
                        $export_master_ids[] = $export_child_po_info_data->export_master_id;
                    }
                } else {
                    $export_child_po_info_id = DB::table('mbmcomm.export_child_po_info')->insertGetId([
                        'cbm' => $po_data->cbm ?? null,
                        'net_weight' => $po_data->net_weight ?? null,
                        'gross_weight' => $po_data->gross_weight ?? null,
                        'net_net_weight' => $po_data->net_net_weight ?? null,
                        'inv_qty' => $total_packing_qty ?? null,
                        'total_export_qty' => $total_packing_qty ?? null,
                        'carton_qty' => $po_data->carton_qty ?? null,
                        'size' => $po_data->carton_size ?? null,
                        'mr_purchase_order_id' => $po_id,
                        'mr_order_entry_order_id' => $po_data->mr_order_entry_order_id ?? null,
                        'po_qty' => $po_data->po_qty ?? null,
                        'lot_no' => $po_data->lot_no ?? null,
                        'clr_code' => $po_data->po_type == 'ppk' ? $po_data->remarks : $getColor[$po_data->clr_id],
                        'lock_status' => 1,
                    ]);
                }


                $packing_status = 0;
                $export_status = 3;

                $po_qty = $po_data->po_qty ?? null;
                if ($total_packing_qty == $po_qty) {
                    $packing_status = 1;
                    $export_status = 1;
                } elseif ($total_packing_qty < $po_qty) {
                    $packing_status = 2;
                    $export_status = 2;
                } elseif ($total_packing_qty > $po_qty) {
                    $export_status = 1;
                    $packing_status = 3;
                }
                $export_qty = $total_packing_qty;
                if (!$found_export_master_id) {
                    $export_status = 3;
                    $export_qty = 0;
                }

                DB::table('mr_purchase_order')
                    ->where('po_id', $po_id)
                    ->update([
                        'packing_status' => $packing_status,
                        'export_status' => $export_status,
                        'export_qty' => $export_qty,
                    ]);

                DB::table('mbm_production.pr_po_packing')
                    ->whereIn('id', $packing_data->pluck('id'))
                    ->update(['lock_status' => 1, 'export_child_po_info_id' => $export_child_po_info_id,]);
            }
            // if (!empty($export_master_ids)) {
            //     ExportService::calculateExportMasterData($export_master_ids);
            // }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Sent to Commercial';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
}
