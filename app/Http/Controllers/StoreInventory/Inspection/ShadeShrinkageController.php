<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Packages\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;

class ShadeShrinkageController extends Controller
{
    /**
     * Return the Template file
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $data = [];
        $data['units'] = unit_by_id()->map(function ($unit) {
            return [
                'label' => $unit['hr_unit_short_name'],
                'value' => $unit['hr_unit_id'],
            ];
        })->toArray();

        return view('store_inventory.inspection.fabric.shade_shrinkage', compact('data'));
    }

    /**
     * Return clr and art list
     *
     * @param \Illuminate\Http\Request $request
     * @throws \App\Exceptions\UserDisplayableException
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function getColorsByChallans(Request $request)
    {
        if (!$request->has('challan_id')) {
            throw new UserDisplayableException("Challan required!");
        }

        $gateIns = collect($request->challan_id)->pluck('gi_id');

        $articles = article_by_id();
        $arts = [];
        $clrs = [];
        DB::table('mbm_store_inventory.fabric_colors as fc')->select('art_id', 'pm_clr_id', 'pm_clr_name', 'pm_clr_addt_name')->get()->map(function ($clrRow) use ($articles, &$arts, &$clrs) {
            $arts[] = [
                'value' => $clrRow->art_id,
                'label' => isset($articles[$clrRow->art_id]) ? $articles[$clrRow->art_id]->art_name : '',
            ];

            $clrs[] = [
                'value' => $clrRow->pm_clr_id,
                'label' => $clrRow->pm_clr_name . (!is_null($clrRow->pm_clr_addt_name) && strlen($clrRow->pm_clr_addt_name) > 0 ? ' ('.$clrRow->pm_clr_addt_name.')' : '')
            ];
        });

        $data['arts'] = $arts;
        unset($arts);
        $data['clrs'] = $clrs;
        unset($clrs);

        return response()->json($data, 200);
    }

    /**
     * Save Shade Shrinkage as file
     * 
     * @param \Illuminate\Http\Request $request
     * @return mixed
     */
    public function saveAsFile(Request $request)
    {
        try {
            $filename = '';
            DB::table('mbm_store_inventory.cca_shade_shrinkage_file')->create([
                'name' => $filename,
                'file_path' => '',
                'hash' => '',
                'challans' => implode(', ', collect($request->challan_id)->pluck('gi_id')->unique()->toArray()),
                'colors' => implode(',', $request->color_id),
                'articles' => implode(',', $request->article_id),
                'created_by' => auth()->user()->id,
                'created_at' => Carbon::now(),
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'type' => 'error',
                'message' => $exception->getMessage()
            ], 400);
        }
        

        dd($request->all());
    }

    /**
     * Return paginated response 
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function list()
    {
        $query = DB::table('mbm_store_24.cca_shade_shrinkage_files ss')
            ->select('ss.name as filename', 'ss.path', 'ss.hash', 'ss.challans', 'ss.orders', 'ss.articles', 'colors', 'u.name as created_by', DB::raw("DATE_FORMAT('created_at', '%d %M %Y %h %i') as created_at"))
            ->leftJoin('users as u', 'u.id', 'ss.created_by');

        $orderById = order_by_id();
        $articleById = article_by_id();
        $colorById = material_color_by_id();

        $paginator = new Paginator();
        $data = $paginator->paginateWithCallback(request(), $query, url()->current(), function($data) use ($orderById, $articleById, $colorById)  {

            $challans = [];
            $data->pluck('challans')->unique()->map(function($item) use (&$challans) {
                $explodedItem = explode(',', $item);
                foreach($explodedItem as $i) {
                    $challans[] = $i;
                }
            });

            $challanById = DB::table('mbm_store_inventory.gate_in')->select('id', 'challan_no')->whereIn('id', $challans)->get()->keyBy('id');
            // Mapping for challan, order, article and color names
            $data->map(function ($d) use ($challanById, $orderById, $articleById, $colorById) {
                // Challans
                $explodedChallan = explode(',', $d->challans);
                $chaln = [];
                foreach($explodedChallan as $chln) {
                    if (isset($challanById[$chln])) {
                        $chaln[] = $challanById[$chaln]->challan_no;
                    }
                }
    
                $d->challans = implode(',', $chaln);
    
                // Orders
                $explodedOrder = explode(',', $d->orders);
                $odr = [];
                foreach($explodedOrder as $o) {
                    if (isset($orderById[$o])) {
                        $odr[] = $orderById[$o]->order_code;
                    }
                }
    
                $d->orders = implode(',', $odr);
    
                // Articles
                $explodedArticle = explode(',', $d->articles);
                $art = [];
                foreach($explodedArticle as $a) {
                    if (isset($articleById[$a])) {
                        $art[] = $articleById[$a]->art_name;
                    }
                }
    
                $d->articles = implode(',', $art);
    
                // Colors
                $explodedColor = explode(',', $d->colors);
                $clr = [];
                foreach($explodedColor as $c) {
                    if (isset($colorById[$c])) {
                        $clr[] = $colorById[$c]->clr_name . (!is_null($colorById[$c]->clr_addt_name) && strlen($colorById[$c]->clr_addt_name) > 0) ? "(" . $colorById[$c]->clr_addt_name . ")" : "";
                    }
                }
    
                $d->colors = implode(',', $clr);
    
                return $d;
            });
        });

        $data = $paginator->extract_paginated_response($data->toArray());

        return JsonResource::collection($data);
    }

    /**
     * Gather and return all the folls for shade shrinkage
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create(Request $request)
    {
        // gather the rolls accordint to parameter for shade shrinkage
        $gateIns = collect($request->challan_id)->pluck('gi_id')->unique()->toArray();
        $unitId = $request->unit_id;
        $arts = $request->article_id;
        $clrs = $request->color_id;
        
        
        $rows = collect($request->rows)->map(function ($row) {
            return collect(json_decode($row));
        });

        // dd($rows, $rows->pluck('gate_in_id'));

        $gateInIds = $gateIns;
        $referenceClrIds = $clrs;

        $data['type'] = 'error';
        // try {
            $data['inspection_data'] = DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')
                                            ->select(
                                                "fcr.id",
                                                "fcr.fc_id",
                                                "fcr.sup_roll_no",
                                                // "ir.binable",
                                                "fcr.shrinkage_group",
                                                "fcr.shade",
                                                "fcr.roll_no",
                                                "fcr.inv_width",
                                                "fcr.act_width",
                                                "fcr.inv_yds",
                                                DB::raw("CASE WHEN `fcr`.`inv_mtr` != NULL THEN `fcr`.`inv_yds` ELSE cast(`fcr`.`inv_yds` * 0.9144 as decimal(10,2)) END as inv_mtr"),
                                                // "fcr.inv_mtr",
                                                "fcr.remarks",
                                                "fc.pm_clr_id",
                                                "fc.pm_clr_name",
                                                "fcr.po_id",
                                                "fc.aw_clr_id",
                                                "fcr.cutable_width",
                                                "fcr.avg_shrinkage_length",
                                                "fcr.avg_shrinkage_width",
                                                "fcr.stl_id",
                                                "fcr.order_id",
                                                "fcr.art_id",
                                                DB::raw('IFNULL(fws.before_wash_length, 50) AS before_wash_length'),
                                                DB::raw('IFNULL(fws.before_wash_width, 50) AS before_wash_width'),
                                                'g.d_gate_in_master_id',
                                                'g.import_master_id',
                                                'g.mr_buyer_b_id as b_id',
                                                'g.package',
                                                'g.challan_no',
                                                'g.receiver_unit_id as unit_id',
                                                'g.inv_no',
                                                'g.mr_supplier_id',
                                                'g.shrinkage_sheet',
                                                DB::raw("DATE_FORMAT(g.created_at, '%M-%Y') monthyear"),
                                                'fc.aw_clr_name as ref_clr_name',
                                                'fc.gi_id as gate_in_id',
                                                DB::raw("CONCAT_WS('-', g.id, fc.aw_clr_id, IFNULL (fcr.art_id, 'A'), fcr.stl_id) as gca"),
                                                'fcr.aw_clr_id',
                                                'fcr.aw_clr_name',
                                                'fcr.aw_clr_addt_name',
                                            )
                                            ->leftJoin('mbm_store_inventory.fabric_colors AS fc', 'fcr.fc_id', 'fc.id')
                                            ->leftJoin('mbm_store_inventory.gate_in AS g', 'fc.gi_id', 'g.id')
                                            // ->leftJoin('mbm_store_inventory.inspection_results as ir', 'ir.id', 'fcr.inspection_result_id')
                                            ->leftJoin('mbm_store_inventory.fabric_wash_shrinkages as fws', 'fws.fcr_id', 'fcr.id')
                                            ->whereIn('fc.gi_id', $gateInIds)
                                            ->whereIn('fc.pm_clr_id', $referenceClrIds)
                                            ->orderBy('g.challan_no')
                                            ->get();//->groupBy('gca');

            $serial = 1;
            $data['inspection_data'] = collect($data['inspection_data'])->map(function ($data) use (&$serial) {
                $data->serial = $serial;

                $serial++;

                return $data;
            });

            $directGateInIds = $data['inspection_data']->pluck('d_gate_in_master_id')->unique()->filter(function ($x) {
                return !is_null($x);
            })->toArray();

            // dd($directGateInIds);

            $orders = [];
            $colors = [];
            if (count($directGateInIds) > 0) {
                $colors = DB::table('mbm_store_inventory.direct_gate_in_master as m')
                    ->select('pd.clr_id')
                    ->leftJoin('mbm_store_inventory.direct_gate_in_child as c', 'c.d_gate_in_master_id', 'm.id')
                    ->leftJoin('cm_pi_master as pm', 'pm.id', 'c.pi_id')
                    ->leftJoin('cm_pi_details as pd', 'pd.pi_id', 'pm.id')
                    ->whereIn('m.id', $directGateInIds)
                    ->where('pd.clr_id', '!=', 0)
                    ->get()->keyBy('clr_id')->pluck('clr_id')->unique()->toArray();

                if (count($colors) == 0) {
                    $orders = DB::table('mbm_store_inventory.direct_gate_in_master as m')
                    ->select('pd.order_id')
                    ->leftJoin('mbm_store_inventory.direct_gate_in_child as c', 'c.d_gate_in_master_id', 'm.id')
                    ->leftJoin('cm_pi_master as pm', 'pm.id', 'c.pi_id')
                    ->leftJoin('cm_pi_details as pd', 'pd.pi_id', 'pm.id')
                    ->whereIn('m.id', $directGateInIds)
                    // ->where('pd.clr_id', '=', 0)
                    ->get()->keyBy('order_id')->unique()->toArray();

                    // dd($orders);
                }
            }
            // dd($colors);

            $importMasterIds = $data['inspection_data']->pluck('import_master_id')->unique()->filter(function ($x) {
                return !is_null($x);
            })->toArray();
            // dd($importMasterIds);

            if (count($importMasterIds) > 0) {
                $orders = array_merge(
                    $orders, 
                    DB::table('mbmcomm.import_child as ic')
                    ->select('icp.order_id')
                    ->leftJoin('mbmcomm.import_child_pi as icp', 'icp.import_child_id', 'ic.id')
                    // ->leftJoin('cm_pi_details as cpd', 'cpd.id', 'icp.cm_pi_details_id')
                    ->whereIn('ic.import_id', $importMasterIds)
                    ->get()->keyBy('order_id')->unique()->toArray() // array from query result
                );
            }
            // dd($orders);

            $orderFromCache = order_by_id();
            // dd($orderFromCache);
            $data['orders'] = collect($orders)->map(function($order) use ($orderFromCache) {
                if (isset($orderFromCache[$order->order_id])) {
                    return [
                        'label' => $orderFromCache[$order->order_id]['order_code'],
                        'value' => $order->order_id
                    ];
                }

                return false;
            })->filter()->toArray();
            // dd($data['orders']);

            $colorIds = DB::table('mr_purchase_order as po')
            ->select('po.clr_id')
            ->whereIn('po.mr_order_entry_order_id', collect($orders)->pluck('order_id')->toArray())->get()->pluck('clr_id')->unique()->toArray();

            $colorFromCache = material_color_by_id();

            $data['color'] = collect($colorIds)->map(function ($clr) use ($colorFromCache) {
                if (isset($colorFromCache[$clr])) {
                    return [
                        'label' => $colorFromCache[$clr]->clr_name . (!is_null($colorFromCache[$clr]->clr_addt_name) && strlen($colorFromCache[$clr]->clr_addt_name) > 0 ? '('. $colorFromCache[$clr]->clr_addt_name .')' : ""),
                        'value' => $clr,
                    ];
                }

                return false;
            })->filter()->toArray();
            // dd($data['color']);

            $supplierIds = $data['inspection_data']->pluck('mr_supplier_id')->unique()->filter(function ($x) {
                return !is_null($x);
            })->toArray();

            $data['articles'] = DB::table("mr_article as a")->select('a.id as value', 'a.art_name as label')->whereIn('a.mr_supplier_sup_id', $supplierIds)->get()->map(function ($art) {
                return collect($art)->toArray();
            })->toArray();
            // dd($data['articles']);
            
            // dd($data['orders'], $data['colors'], $data['articles']);
            
            $buyers = array_unique($data['inspection_data']->pluck('b_id')->toArray());
            
            $articls = article_by_id();
            $d = $data['inspection_data']->map(function($data) use ($articls) {
                $data->art_name = $articls[$data->art_id]->art_name;

                $data->ica = $data->inv_no . ' | ' . $data->pm_clr_name . ' | ' . $data->art_name;

                return $data;
            })->pluck('ica');
            // dd($d);

            $data['title'] = implode(', ', array_unique($d->toArray()));

            if (count($buyers) > 1) {
                throw new UserDisplayableException('You can not perform shade shirnkage with multiple buyer\'s fabrics!');
            }

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $data['inspection_data']->pluck('id'))->get();

            // dd($st_inspection_fabric_child);
            // $data['gate_id_details'] = DB::table('mbm_store_inventory.gate_in_details as gid')
            //                                 ->join('cm_pi_details as cpd', 'gid.cm_pi_details_id', 'cpd.id')
            //                                 ->join('cm_pi_master as cpm', 'cpd.pi_id', 'cpm.id')
            //                                 ->join('mr_order_entry as o', 'gid.order_id', 'o.order_id')
            //                                 ->join('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
            //                                 ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
            //                                 ->whereIn('gid.gate_in_id', $gateInIds)
            //                                 ->select(
            //                                     'gid.gate_in_id',
            //                                     'gid.id',
            //                                     'cpm.pi_no',
            //                                     'gid.order_id',
            //                                     DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"),
            //                                     'art.id as art_id', 'art.art_name', 'o.order_code', 'o.order_qty', 'art.composition', 'gst.stl_no'
            //                                 )
            //                                 ->get();//->groupBy('gate_in_id')

            // // dd($data['gate_id_details']);
            // $orderIds = $data['gate_id_details']->pluck('order_id')->unique()->toArray();

            // $clrs = DB::table('mr_purchase_order AS po')->select('c.clr_id as value', DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as label"))
            //             ->leftJoin('mr_material_color AS c', 'c.clr_id', 'po.clr_id')
            //             ->whereIn('po.mr_order_entry_order_id', $orderIds)
            //             ->get()->unique();
    
            // if ($clrs->count() == 0) {
            //     $clrs = DB::table('mr_order_entry AS o')->select('c.clr_id as value', DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as label"))
            //                 // ->leftJoin('mr_style AS s', 's.stl_id', 'o.stl_id')
            //                 ->leftJoin('mr_style_color AS sc', 'sc.stl_id', 'o.mr_style_stl_id')
            //                 ->leftJoin('mr_material_color AS c', 'c.clr_id', 'sc.clr_id')
            //                 ->whereIn('order_id', $orderIds)->get()->unique();
            // }

            // $ordWiseInfo = collect($data['gate_id_details'])->keyBy('order_id');

            $buyers = buyer_by_id();

            collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $buyers) {
                $child = $st_inspection_fabric_child->where('fcr_id', $q->id)->sortBy('serial');
                
                if ($child->count() == 0) {
                    $wash = [];
                    array_push($wash, [
                        'id' => null,
                        'before_wash_length' => '50',
                        'length_1' => null,
                        'length_2' => null,
                        'length_3' => null,
                        'before_wash_width' => '50',
                        'width_1' => null,
                        'width_2' => null,
                        'width_3' => null,
                        'avg_length' => null,
                        'avg_width' => null,
                        'shrinkage_length' => null,
                        'shrinkage_width' => null,
                    ]);

                    $q->wash_data = collect($wash);
                } else {
                    $q->wash_data = $child->values();
                }
               

                // $q->po_id = isset($roll_po[$q->id]) ? $roll_po[$q->id] : '';
                // $q->order_code = $ordWiseInfo[$q->order_id]->order_code??'';
                // $q->order_qty = $ordWiseInfo[$q->order_id]->order_qty??0;
                $q->article = $ordWiseInfo[$q->order_id]->art_name??0;
                $q->composition = $ordWiseInfo[$q->order_id]->composition??0;
                // $q->stl_no = $ordWiseInfo[$q->order_id]->stl_no??0;
                // $q->po_id = isset($roll_po[$q->id]) ? $roll_po[$q->id] : '';
                $q->buyer_name = $buyers[$q->b_id]->b_shortname??'';

                return $q;
            });

            $shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group');

            $data['shrinkage_group'] = $shrinkage_group->get();

            // $colors = collect(material_color_by_id())->map(function ($color) {
            //     $color->label = $color->clr_name . ' | ' . $color->clr_addt_name;
            //     $color->label = trim($color->label, ' | ');
    
            //     return $color;
            // })->toArray();

            // $data['color'] = $clrs;

            if(isset($data['inspection_data'][0])){
                $data['gate_in_data'] = collect($data['inspection_data'][0])->only(['inv_no', 'challan_no', 'package', 'monthyear']);
                $data['gate_in_data']['hr_unit_short_name'] = unit_by_id()[$data['inspection_data'][0]->unit_id]['hr_unit_short_name']??'';
                $data['gate_in_data']['sup_name'] = supplier_by_id()[$data['inspection_data'][0]->mr_supplier_id]->sup_name??'';
            } else {
                $data['gate_in_data'] = [];
            }

            // $data['order_list'] = collect($data['gate_id_details'])->unique('order_id');

            // $data['po_list'] = DB::table('mr_purchase_order as po')->leftJoin('mr_material_color as m', 'po.clr_id', '=', 'm.clr_id')->whereIn('po.mr_order_entry_order_id', collect($data['gate_id_details'])->pluck('order_id')->unique()->all())->selectRaw("po.po_id,CONCAT(po.po_no,' | ',m.clr_name) as po_no")->get();

            $data['type'] = 'success';
            // dd($data);

            // return $data;
        // } catch (\Exception $e) {
        //     $data['message'] = $e->getMessage();

        //     return response()->json($data, 400);
        // }


        return view('store_inventory.inspection.fabric.shade_shrinkage_create', compact('data'));
    }

    public function saveShadeShrinkage(Request $request)
    {
        DB::beginTransaction();
        try{
            $fabricColorRolls = $request->inspection_data;
            // dd($fabricColorRolls);
            // update gate in shrinkage sheet
            $rolls = collect($fabricColorRolls)->pluck('roll_no')->unique()->toArray();
            // $giIds = DB::table('mbm_store_inventory.fabric_color_rolls')->select('gi_id')->whereIn('roll_no', $rolls)->get()->pluck('gi_id')->unique()->toArray();
            // dd($giIds);
            DB::table("mbm_store_inventory.gate_in as g")->leftJoin('mbm_store_inventory.fabric_color_rolls as r', 'r.gi_id', 'g.id')->whereIn('roll_no', $rolls)->update([
                'shrinkage_sheet' => $request->shrinkage_sheet
            ]);

            $colors = material_color_by_id();
            // dd($colors);
            // update fabric color rolls
            foreach($request->inspection_data as $data) {
                $roll = DB::table('mbm_store_inventory.fabric_color_rolls')->where('roll_no', $data['roll_no'])->first();
                $clrCode = $roll->aw_clr_code;;
                if ($roll->aw_clr_id != $data['aw_clr_id']) {
                    $clrCode = DB::table('mbm_store_inventory.fabric_color_rolls')->where('roll_no', $data['roll_no'])->max('aw_clr_code') + 1;
                }
                // dd($clrCode);
                DB::table('mbm_store_inventory.fabric_color_rolls')->where('roll_no', $data['roll_no'])->update([
                    'shrinkage_group' => $data['shrinkage_group'],
                    'shade' => $data['shade'],
                    'act_width' => $data['act_width'],
                    'remarks' => $data['remarks'],
                    'po_id' => $data['po_id'],
                    'cutable_width' => $data['cutable_width'],
                    'avg_shrinkage_length' => $data['avg_shrinkage_length'],
                    'avg_shrinkage_width' => $data['avg_shrinkage_width'],
                    'art_id' => $data['art_id'],
                    'aw_clr_id' => $data['aw_clr_id'],
                    'aw_clr_name' => isset($colors[$data['aw_clr_id']]) ? $colors[$data['aw_clr_id']]->clr_name : '',
                    'aw_clr_addt_name' => isset($colors[$data['aw_clr_id']]) ? $colors[$data['aw_clr_id']]->clr_addt_name : '',
                    'aw_clr_code' => $clrCode,
                    'updated_by' => auth()->user()->id,
                    'updated_at' => Carbon::now(),
                ]);

                // update fabric wash shrinkage
                foreach($data['wash_data'] as $wKey => $wData) {
                    DB::table('mbm_store_inventory.fabric_wash_shrinkages')->where('fcr_id', $data['id'])->where('serial', $wData['serial'])->updateOrCreate([
                        'id' => $wData['id']
                    ],[
                        'before_wash_width' => $wData['before_wash_width'],
                        'before_wash_length' => $wData['before_wash_length'],
                        'length_1' => $wData['length_1'],
                        'length_2' => $wData['length_2'],
                        'length_3' => $wData['length_3'],
                        'width_1' => $wData['width_1'],
                        'width_2' => $wData['width_2'],
                        'width_3' => $wData['width_3'],
                        'avg_length' => $wData['avg_length'],
                        'avg_width' => $wData['avg_width'],
                        'shrinkage_length' => $wData['shrinkage_length'],
                        'shrinkage_width' => $wData['shrinkage_width'],
                        'serial' => $wKey,
                        'updated_by' => auth()->user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                }

                // DB::raw('IFNULL(fws.before_wash_length, 50) AS before_wash_length'),
                // DB::raw('IFNULL(fws.before_wash_width, 50) AS before_wash_width'),
            }

            DB::commit();

            return response()->json(['message' => 'Shade shrinkage data has been updated', 'type' => 'success'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'type' => 'error'], 400);
        } 
    }

    /**
     * Response success after creation
     * 
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // create the file
        // store the file
        // create the row

        return response()->json([], 201);
    }

    /**
     * Download the shade shrinkage file
     * 
     * @param mixed $hash
     * @return mixed
     */
    public function download($hash)
    {
        $file = DB::table('mbm_store_24.st_shade_shrinkage')->select('path', 'name')->where('hash', $hash)->first();
        if ($file) {
            return Storage::download($file->path.'/'.$file->name);
        }

        return response()->json(['message' => 'Unable to find the shade shrinkage file'], 400);
    }

    public function delete(Request $request, $ssId)
    {
        $ss = DB::table('mbm_store_24.st_shade_shrinkage')->select('path', 'name')->where('id', $ssId)->first();
        
        // drop the file
        Storage::delete($ss->path . '/' . $ss->name);

        // drop the row
        DB::table('mbm_store_24.st_shade_shrinkage')->where('id', $ssId)->delete();

        return response()->json([], 204);
    }
}