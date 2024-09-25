<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Packages\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\FabricWashShrinkage;
use App\Exports\StoreInventory\ExportFabricInspectionNew;
use App\Exports\StoreInventory\ExportFabricInspectionMultiNew;
use App\Exports\StoreInventory\ExportFabricInspectionCutMultiNew;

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

        $query = DB::table('mbm_store_inventory.cca_shade_shrinkage_files as f')
                    ->select("f.name", "u.name as created_by", "f.challans", "f.hash", "f.articles", "f.colors", "f.unit_id", DB::raw("DATE_FORMAT(f.created_at, '%d %M %u %H:%i') as created_at"))
                    ->leftJoin('users as u', 'u.id', 'f.created_by');
        
        if (request()->search) {
            $query = $query->where('f.name', 'like', '%'.request()->search.'%');
        }

        $query = $query->orderBy('f.id', 'desc');

        $paginator = new Paginator();
        $results = $paginator->paginatewithCallback(request(), $query, url()->current(), function ($_data) {
            $clns = [];
            $_data->pluck('challans')->unique()->map(function ($cln) use (&$clns) {
                $clns = array_merge($clns, explode(',', $cln));
            });
            $gateIn = DB::table('mbm_store_inventory.gate_in')->select('id', 'challan_no')->whereIn('id', $clns)->get()->keyBy('id')->toArray();

            $articles = article_by_id();

            $colors = material_color_by_id();
            
            return $_data->map(function ($item) use ($gateIn, $articles, $colors) {


                // $item->challans = explode(',', $item->challans);
                // $item->articles = explode(',', $item->articles);
                // $item->colors = explode(',', $item->colors);

                $item->_challans = $_challans = explode(',', $item->challans);
                $cln = [];
                foreach($_challans as $a) {
                    $cln[] = isset($gateIn[$a]) ? $gateIn[$a]->challan_no : '';
                }
                $item->challans = implode(', ', $cln);

                // articles
                $item->_articles = $_articles = explode(',', $item->articles);
                $art = [];
                foreach($_articles as $a) {
                    $art[] = isset($articles[$a]) ? $articles[$a]->art_name : '';
                }
                $item->articles = implode(', ', $art);

                $item->_colors = $_colors = explode(',', $item->colors);
                $clr = [];
                foreach($_colors as $a) {
                    $clr[] = isset($colors[$a]) ? $colors[$a]->clr_name : '';
                }
                $item->colors = implode(', ', $clr);

                $_challan = [];
                collect($item->_challans)->map(function ($gi) use (&$_challan) {
                    $_challan[] = [
                        'gi_id' => $gi
                    ];
                });
                $item->_challans =  $_challan;

                return $item;
            });
        });

        $data['data'] = $paginator->extract_paginated_response($results->toArray());

        if (request()->wantsJson()) {
            return response()->json($data['data'], 200);
        }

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

        $_gateIns = [];
        foreach($gateIns as $gi) {
            $x = explode(',', $gi);
            foreach($x as $_x) {
                $_gateIns[] = $_x;
            }
        }

        $articles = article_by_id();
        $arts = [];
        $clrs = [];
        // DB::table('mbm_store_inventory.fabric_colors as fc')->select('fc.art_id', 'fc.pm_clr_id', 'fc.pm_clr_name', 'fc.pm_clr_addt_name', 'fcr.art_id as fcr_art_id', 'fcr.aw_clr_id', 'fcr.aw_clr_name', 'fcr.aw_clr_addt_name')
        // ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.fc_id', 'fc.id')->whereIn('fc.gi_id', $_gateIns)->get();
        DB::table('mbm_store_inventory.fabric_color_rolls as fcr')->select('fcr.art_id', 'fcr.aw_clr_id', 'fcr.aw_clr_name', 'fcr.aw_clr_addt_name')->whereIn('fcr.gi_id', $_gateIns)->get()->map(function ($clrRow) use ($articles, &$arts, &$clrs) {
            // article stuffing
            $arts[$clrRow->art_id] = [
                'value' => $clrRow->art_id,
                'label' => isset($articles[$clrRow->art_id]) ? $articles[$clrRow->art_id]->art_name : '',
            ];
            // $arts[$clrRow->fcr_art_id] = [
            //     'value' => $clrRow->fcr_art_id,
            //     'label' => isset($articles[$clrRow->fcr_art_id]) ? $articles[$clrRow->fcr_art_id]->art_name : '',
            // ];

            // color stuffing
            // $clrs[$clrRow->pm_clr_id] = [
            //     'value' => $clrRow->pm_clr_id,
            //     'label' => $clrRow->pm_clr_name . (!is_null($clrRow->pm_clr_addt_name) && strlen($clrRow->pm_clr_addt_name) > 0 ? ' ('.$clrRow->pm_clr_addt_name.')' : '')
            // ];

            $clrs[$clrRow->aw_clr_id] = [
                'value' => $clrRow->aw_clr_id,
                'label' => $clrRow->aw_clr_name . (!is_null($clrRow->aw_clr_addt_name) && strlen($clrRow->aw_clr_addt_name) > 0 ? ' ('.$clrRow->aw_clr_addt_name.')' : '')
            ];
        });

        $data['arts'] = collect($arts)->values()->toArray();
        unset($arts);
        $data['clrs'] = collect($clrs)->values()->toArray();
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
            $data = $this->_excelDownload($request, true); // return data

            $path = Str::random(96);
            
            Excel::store(new ExportFabricInspectionMultiNew($data), $path.'/'.$request->filename.'.xlsx');
            $content = Storage::get($path.'/'.$request->filename.'.xlsx');

            $hash = hash('md5', $content);
  
            $filename = $request->filename . '.xlsx';
            $insert = DB::table('mbm_store_inventory.cca_shade_shrinkage_files')->updateOrInsert([
                'hash' => $hash
            ], [
                'unit_id' => $request->unit_id,
                'name' => $filename,
                'file_path' => $path,
                'challans' => implode(',', $request->challan_id),
                'colors' => implode(',', $request->color_id),
                'articles' => implode(',', $request->article_id),
                'created_by' => auth()->user()->id,
                'created_at' => Carbon::now(),
            ]);

            if ($insert) {
                return response()->json(['message' => 'The file has been saved!', 'downloadable' => route('shade-shirnkage-download',$hash)], 201);
            }
        } catch (Exception $exception) {
            return response()->json(['type' => 'error', 'message' => $exception->getMessage()], 400);
        }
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
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View|\Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // dd($request->all());
        if ($request->has('action') && $request->action == 'download') {
            // return download response;
            return $this->_excelDownload($request);
        }

        // dd($request->all());
        // gather the rolls accordint to parameter for shade shrinkage
        $gateIns = collect($request->challan_id)->pluck('gi_id')->unique()->toArray();
        
        $_gateIns = [];
        foreach($gateIns as $gi) {
            $x = explode(',', $gi);
            foreach($x as $_x) {
                $_gateIns[] = $_x;
            }
        }
        // dd($_gateIns);
        // dd($gateIns, $request->all());
        $unitId = $request->unit_id;
        $arts = $request->article_id;
        $clrs = $request->color_id;
        
        if (is_null($clrs) || count($clrs) == 0) {
            $message = "Back to previous tab and make sure you have select at least one color.";
            return response()->view('error-page', compact('message'))->setStatusCode(400);
        }

        // dd($arts);
        if (!is_null($arts)) {
            $artKey = array_search('null', $arts);
            if ($artKey !== false) {
                unset($arts[$artKey]);
            }
        }
        

        if (!is_null($clrs)) {
            $clrKey = array_search('null', $clrs);
            if ($clrKey !== false) {
                unset($clrs[$clrKey]);
            }
        }
        
        // dd($unitId, $gateIns, $arts, $clrs);
        
        $rows = collect($request->rows)->map(function ($row) {
            return collect(json_decode($row));
        });

        $gateInIds = $gateIns;
        $referenceClrIds = $clrs;
        // dd($request->all());
        // DB::enableQueryLog();
        $query = DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')
                                        ->select(
                                            "fcr.id",
                                            "fcr.fc_id",
                                            "fcr.sup_roll_no",
                                            "fcr.shrinkage_group",
                                            "fcr.shade",
                                            "fcr.roll_no",
                                            "fcr.inv_width",
                                            "fcr.act_width",
                                            "fcr.inv_yds",
                                            "fcr.act_yds",
                                            DB::raw("CASE WHEN `fcr`.`inv_mtr` != NULL THEN `fcr`.`inv_yds` ELSE cast(`fcr`.`inv_yds` * 0.9144 as decimal(10,2)) END as inv_mtr"),
                                            "fcr.remarks",
                                            // "fc.pm_clr_id",
                                            // "fc.pm_clr_name",
                                            "fcr.po_id",
                                            "fcr.aw_clr_id",
                                            "fcr.cutable_width",
                                            "fcr.avg_shrinkage_length",
                                            "fcr.avg_shrinkage_width",
                                            "fcr.stl_id",
                                            "fcr.order_id",
                                            "fcr.art_id",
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
                                            'fcr.aw_clr_name as ref_clr_name',
                                            'fcr.gi_id as gate_in_id',
                                            DB::raw("CONCAT_WS('-', g.id, fcr.aw_clr_id, IFNULL (fcr.art_id, 'A'), fcr.stl_id) as gca"),
                                            'fcr.aw_clr_id',
                                            'fcr.aw_clr_name',
                                            'fcr.aw_clr_addt_name',
                                        )
                                        // ->leftJoin('mbm_store_inventory.fabric_colors AS fc', 'fcr.fc_id', 'fc.id')
                                        ->leftJoin('mbm_store_inventory.gate_in AS g', 'fcr.gi_id', 'g.id')
                                        ->where('fcr.unit_id', $unitId)
                                        ->whereIn('fcr.gi_id', $_gateIns);

        if (!is_null($referenceClrIds) && count($referenceClrIds) > 0) {
            $query = $query->whereIn('fcr.aw_clr_id', $referenceClrIds);
        }

        if (!is_null($arts) && count($arts) > 0) {
            $query = $query->whereIn('fcr.art_id', $arts);
        }
                                        
        $data['inspection_data'] = $query->orderBy('g.challan_no')
                                        ->orderBy('fcr.roll_no')
                                        ->get();

                                        // dd(DB::getQueryLog());

        if ($data['inspection_data']->count() == 0)
        {   
            $message = "No roll found! Please back to previous tab and make sure you have correctly select unit, challan, color and article. Thank you!";

            return response()->view('error-page', compact('message'))->setStatusCode(400);
        }

        $colorLib = material_color_by_id(); 
        $colorsInRolls = $data['inspection_data']->pluck('aw_clr_id')->unique();

        // $data['color_tab_title'] = [];
        // $colorsInRolls->map(function ($color) use ($colorLib, &$data) {
        //     if (isset($colorLib[$color])) {
        //         // dd($colorLib[$color]->clr_name);
        //         $data['color_tab_title'][] = [
        //             'value' => $color,
        //             'label' => $colorLib[$color]->clr_name . (!is_null($colorLib[$color]->clr_addt_name) && strlen($colorLib[$color]->clr_addt_name) > 0 ? '('. $colorLib[$color]->clr_addt_name .')' : ""),
        //             'is_active' => false
        //         ];// . !is_null($colorLib[$color]->clr_addt_name) && strlen($colorLib[$color]->clr_addt_name) > 0 ? '(' . $colorLib[$color]->clr_addt_name . ')' : '';
        //     }
        // });

        // $activeKey = 0;
        // if ($request->has('active_color') && $request->active_color) {
        //     $activeColor = $request->active_color;
        //     // dd($activeColor);
        //     collect($data['color_tab_title'])->map(function ($clr, $k) use ($activeColor, &$activeKey) {
        //         if ($clr['value'] == $activeColor) {
        //             $activeKey = $k;
        //         }
        //     });
        // }

        // $data['color_tab_title'][$activeKey]['is_active'] = true;
        // $activeColor = $data['color_tab_title'][$activeKey]['value'];

        // dd($colorTabTitle);
        // dd(DB::getQueryLog());
        // dd($data);
        // dump($data['inspection_data']);
        

        $directGateInIds = $data['inspection_data']->pluck('d_gate_in_master_id')->unique()->filter(function ($x) {
            return !is_null($x);
        })->toArray();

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
                ->get()->keyBy('order_id')->unique()->toArray();
            }
        }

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
                ->whereIn('ic.import_id', $importMasterIds)
                ->get()->keyBy('order_id')->unique()->toArray() // array from query result
            );
        }

        $orderFromCache = order_by_id();
        
        $data['orders'] = collect($orders)->map(function($order) use ($orderFromCache) {
            if (isset($orderFromCache[$order->order_id])) {
                return [
                    'label' => $orderFromCache[$order->order_id]['order_code'],
                    'value' => $order->order_id
                ];
            }

            return false;
        })->filter()->toArray();

        $colorIds = DB::table('mr_purchase_order as po')
        ->select('po.clr_id')
        ->whereIn('po.mr_order_entry_order_id', collect($orders)->pluck('order_id')->toArray())->get()->pluck('clr_id')->unique()->toArray();

        if (count($colorIds) == 0) {
            $colorIds = DB::table('mr_style as stl')
                ->select('sc.clr_id')
                ->leftJoin('mr_order_entry as o', 'o.mr_style_stl_id', 'stl.stl_id')
                ->leftJoin('mr_style_color as sc', 'sc.stl_id', 'stl.stl_id')
                ->whereIn('o.order_id', collect($orders)->pluck('order_id')->toArray())
                ->get()->pluck('clr_id')->unique()->toArray();
        }

        // merge with pm color
        // dd($data['inspection_data']->pluck('pm_clr_id')->unique()->toArray());
        // $colorIds = array_merge($colorIds, $data['inspection_data']->pluck('pm_clr_id')->unique()->toArray());
        $colorIds = array_merge($colorIds, $data['inspection_data']->pluck('aw_clr_id')->unique()->toArray());
        $nullClrKey = array_search(null, $colorIds);
        if ($nullClrKey != false) {
            unset($colorIds[$nullClrKey]);
        }

        $colorFromCache = material_color_by_id();
        // dd($colorIds);
        $_clr = [];
        foreach($colorIds as $z) {
            $_clr[$z] = $z;
        }
    
        $clr= [];
        foreach($_clr as $c) {
            $clr[] = $c;
        }
        $colorIds = $clr;
        // dd($colorIds);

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

        // dd($data['color']);

        $supplierIds = $data['inspection_data']->pluck('mr_supplier_id')->unique()->filter(function ($x) {
            return !is_null($x);
        })->toArray();

        $data['articles'] = DB::table("mr_article as a")->select('a.id as value', 'a.art_name as label')->whereIn('a.mr_supplier_sup_id', $supplierIds)->get()->map(function ($art) {
            return collect($art)->toArray();
        })->toArray();
        
        $buyers = array_unique($data['inspection_data']->pluck('b_id')->toArray());
        
        $articls = article_by_id();
        $titleTable = [];
        $titleTable['invoice'] = [];
        $titleTable['color'] = [];
        $titleTable['article'] = [];
        $fileSettings = [
            'challan_id' => [],
            'color_id' => [],
            'article_id' => [],
            'unit_id' => $request->unit_id,
        ];
        $d = $data['inspection_data']->map(function($data) use ($articls, &$titleTable, &$fileSettings) {
            $data->art_name = isset($articls[$data->art_id]) ? $articls[$data->art_id]->art_name : '';

            $data->ica = $data->inv_no . ' | ' . $data->aw_clr_name . ' | ' . $data->art_name;

            $titleTable['invoice'][$data->challan_no] = $data->challan_no;
            $titleTable['color'][$data->aw_clr_name] = $data->aw_clr_name;
            $titleTable['article'][$data->art_name] = $data->art_name;

            $fileSettings['challan_id'][$data->gate_in_id] = $data->gate_in_id;
            $fileSettings['color_id'][$data->aw_clr_id] = $data->aw_clr_id;
            $fileSettings['article_id'][$data->art_id] = $data->art_id;

            return $data;
        })->pluck('ica');

        // dd($data['inspection_data']->pluck('challan_no'));
        $titleTable['invoice'] = implode(', ', $titleTable['invoice']);
        $titleTable['color'] = implode(', ', $titleTable['color']);
        $titleTable['article'] = implode(', ', $titleTable['article']);
        $data['title_table'] = $titleTable;
        $data['file_settings'] = $fileSettings;
        // dd($data['file_settings']);

        $data['title'] = implode(', ', array_unique($d->toArray()));

        if (count($buyers) > 1) {
            throw new UserDisplayableException('You can not perform shade shirnkage with multiple buyer\'s fabrics!');
        }

        $st_inspection_fabric_child = DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $data['inspection_data']->pluck('id'))->get();

        $buyers = buyer_by_id();
        $ordersFromCache = order_by_id();
        $articlesFromCache = article_by_id();

        collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $buyers, $ordersFromCache, $articlesFromCache) {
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

            $_x = collect($q->wash_data->first());
            
            $q->length_1 = $_x['length_1'];
            $q->width_1 = $_x['width_1'];
            

            // $q->article = $ordWiseInfo[$q->order_id]->art_name??0;
            // $q->composition = $ordWiseInfo[$q->order_id]->composition??0;
            $q->buyer_name = $buyers[$q->b_id]->b_shortname??'';

            $q->article = isset($articlesFromCache[$q->art_id]) ? $articlesFromCache[$q->art_id]->art_name : '';
            $q->composition = isset($articlesFromCache[$q->art_id]) ? $articlesFromCache[$q->art_id]->composition : '';
            $q->order_code = isset($ordersFromCache[$q->order_id]) ? $ordersFromCache[$q->order_id]['order_code'] : '';
            $q->order_qty = isset($ordersFromCache[$q->order_id]) ? $ordersFromCache[$q->order_id]['order_qty'] : '';

            return $q;
        });

        $shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group');

        $data['shrinkage_group'] = $shrinkage_group->get();

        if(isset($data['inspection_data'][0])){
            $data['gate_in_data'] = collect($data['inspection_data'][0])->only(['inv_no', 'challan_no', 'package', 'monthyear']);
            $data['gate_in_data']['hr_unit_short_name'] = unit_by_id()[$data['inspection_data'][0]->unit_id]['hr_unit_short_name']??'';
            $data['gate_in_data']['sup_name'] = supplier_by_id()[$data['inspection_data'][0]->mr_supplier_id]->sup_name??'';
        } else {
            $data['gate_in_data'] = [];
        }

        // $data['inspection_data'] = collect($data['inspection_data'])->where('aw_clr_id', $activeColor)->toArray();
        // dd($data['inspection_data']);
        $serial = 1;
        $data['inspection_data'] = collect($data['inspection_data'])->map(function ($data) use (&$serial) {
            $data->serial = $serial;

            $serial++;

            return $data;
        });

        // pluck roll no
        $rollNos = $data['inspection_data']->pluck('roll_no')->unique()->toArray();

        $inventory = DB::table("mbm_store_inventory.st_inventory as i")->whereIn('roll', $rollNos)->get()->keyBy('roll')->toArray();

        // dd($data['inspection_data']);
        $length_1 = [];
        $width_1 = [];
        $forFilter = $data['inspection_data'];

        $_washs = [];
        $forFilter->map(function ($roll) use (&$_washs) {
            // dd($roll['wash_data']);
            return collect($roll->wash_data)->map(function ($r) use (&$_washs) {
                $_washs[] = $r;
            });
        });

        // $data['filters']['rolls'] = [
        //     'value' => '',
        //     'label' => 'Select a roll'
        // ];
        // $data['filters']['shrinkage_group'] = [
        //     'value' => '',
        //     'label' => 'Select a shrinkage group'
        // ];
        // $data['filters']['shade'] = [
        //     'value' => '',
        //     'label' => 'Select a shade'
        // ];
        // $data['filters']['aw_clr_addt_name'] = [
        //     'value' => '',
        //     'label' => 'Select a color'
        // ];
        // $data['filters']['art_name'] = [
        //     'value' => '',
        //     'label' => 'Select an article'
        // ];
        // $data['filters']['length_1'] = [
        //     'value' => '',
        //     'label' => 'Select a length'
        // ];
        // $data['filters']['width_1'] = [
        //     'value' => '',
        //     'label' => 'Select a width'
        // ];

        
        $data['filters']['rolls'] = $forFilter->pluck('roll_no')->unique()->map(function ($x) {
            return [
                'label' => $x,
                'value' => $x
            ];
        })->filter()->toArray();
        $data['filters']['shrinkage_group'] = $forFilter->pluck('shrinkage_group')->unique()->map(function ($x) {
            return [
                'label' => is_null($x) ? '(blank)' : $x,
                'value' => is_null($x) ? '' : $x
            ];
        })->filter()->toArray();
        $data['filters']['shade'] = $forFilter->pluck('shade')->unique()->map(function ($x) {
            return [
                'label' => is_null($x) ? '(blank)' : $x,
                'value' => is_null($x) ? '' : $x
            ];
        })->filter()->toArray();
        $data['filters']['aw_clr_addt_name'] = $forFilter->pluck('aw_clr_addt_name')->unique()->map(function ($x) {
            return [
                'label' => is_null($x) ? '(blank)' : $x,
                'value' => is_null($x) ? '' : $x
            ];
        })->filter()->toArray();
        $data['filters']['art_name'] = $forFilter->pluck('art_name')->unique()->map(function ($x) {
            return [
                'label' => is_null($x) ? '(blank)' : $x,
                'value' => is_null($x) ? '' : $x
            ];
        })->toArray();
        $data['filters']['length_1'] = collect($_washs)->pluck('length_1')->unique()->map(function ($x) {
            return [
                'label' => is_null($x) ? '(blank)' : $x,
                'value' => is_null($x) ? '' : $x
            ];
        })->toArray();
        $data['filters']['width_1'] = collect($_washs)->pluck('width_1')->unique()->map(function ($x) {
            return [
                'label' => is_null($x) ? '(blank)' : $x,
                'value' => is_null($x) ? '' : $x
            ];
        })->toArray();
            // 'length_1' => $data['inspection_data']->map(function ($roll) use ($length_1) {
            //     return $roll->wash_data->map(function ($ws)  use ($length_1) {  
            //         if ($ws->length_1) {
            //             $length_1[] = $ws->langth_1; 
            //         }
            //     });
            // }),
            // 'width_1' => $data['inspection_data']->map(function ($roll) use ($width_1) {
            //     return $roll->wash_data->map(function ($ws)  use ($width_1)  { 
            //         if ($ws->width_1) {
            //             $width_1[] = $ws->width_1; 
            //         }
            //     });
            // }),
        // ];

        $data['filters']['rolls'] = array_values($data['filters']['rolls']);
        $data['filters']['shrinkage_group'] = array_values($data['filters']['shrinkage_group']);
        $data['filters']['shade'] = array_values($data['filters']['shade']);
        $data['filters']['aw_clr_addt_name'] = array_values($data['filters']['aw_clr_addt_name']);
        $data['filters']['art_name'] = array_values($data['filters']['art_name']);
        // dd($data['filters']);
        // dd($data['filters']['length_1']);
        // $data['filters']['length_1'] = array_values($data['filters']['length_1']);
        // $data['filters']['width_1'] = array_values($data['filters']['width_1']);
        // dd($data['filters']);

        // pagination
        // $paginator = new Paginator();
        // $results = $paginator->paginationOnArray(request(), $data['inspection_data']->toArray(), url()->current(), function ($row) use (&$inventory) {
        //     return collect($row)->map(function ($r) use ($inventory)  {
        //         $r->is_disabled = isset($inventory[$r->roll_no]);

        //         return $r;
        //     })->toArray();
        // });

        $serial = 1;
        $data['inspection_data'] = $data['inspection_data']->map(function ($row) use ($inventory, &$serial) {
            $row->serial = $serial;
            $row->is_disabled = isset($inventory[$row->roll_no]);

            $serial++;
            
            return $row;
        })->values()->toArray();
        //dd($data['inspection_data']);
        // $data['inspection_data'] = $paginator->extract_paginated_response($results->toArray());

        if (request()->wantsJson()) { // in case of axios request
            // dd(request()->all());
            return response()->json($data, 200);
        }
            
        return view('store_inventory.inspection.fabric.shade_shrinkage_create', compact('data'));
    }

    private function _excelDownload(Request $request, $saveStatus = false)
    {
        // dd($request->all());
        $data['type'] = 'error';
        // try {
            // if (!$request->has('rows')) {
            //     throw new UserDisplayableException('Invalid Request');
            // }
            // ;
            $gateIns = $request->challan_id;
            $clrIds = $request->color_id;
            $articles = $request->article_id;
            $unit = $request->unit_id;

            DB::enableQueryLog();
            $query = DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')
                                            ->select(
                                                'fcr.*',
                                                'o.order_code',
                                                'fcr.order_id',
                                                DB::raw("COALESCE((CASE WHEN fcr.stl_id = '0' THEN NULL ELSE fcr.stl_id END),fcr.stl_id) as stl_id"),
                                                // DB::raw('IFNULL(fcr.before_wash_length, 50) AS before_wash_length'),
                                                // DB::raw('IFNULL(fcr.before_wash_width, 50) AS before_wash_width'),
                                                'im.imp_code',
                                                'im.inv_no',
                                                's.sup_name',
                                                'b.b_name',
                                                'g.package',
                                                'st.stl_no',
                                                'g.challan_no',
                                                'clr.clr_name',
                                                // 'fcr.clr_name as ref_clr_name',
                                                'fcr.aw_clr_name',
                                                'fcr.aw_clr_id',
                                                'fcr.gi_id',
                                                // 'pim.pi_no',
                                                // 'pr.po_id',
                                                'art.composition',
                                                'art.art_name',
                                                'g.shrinkage_sheet',
                                                'g.mr_buyer_b_id',
                                            )
                                            // ->leftJoin('cm_pi_master AS pim', 'pim.id', 'g.pi_id')
                                            ->leftJoin('mbm_store_inventory.gate_in AS g', 'fcr.gi_id', 'g.id')
                                            ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
                                            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                                            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                            ->leftJoin('mr_style AS st', 'fcr.stl_id', 'st.stl_id')
                                            ->leftJoin('mr_material_color AS clr', 'fcr.aw_clr_id', 'clr.clr_id')
                                            // ->leftJoin('mbm_store_inventory.po_roll as pr', 'fcr.id', 'pr.st_inspection_fabric_id')
                                            ->leftJoin('mr_article AS art', 'fcr.art_id', 'art.id')
                                            ->leftJoin('mr_order_entry as o', 'o.order_id', 'fcr.order_id');

            if(count($gateIns) > 0) {
                $query = $query->whereIn('g.id', $gateIns);
            }
            
            if(!is_null($clrIds) && count($clrIds) > 0) {
                $query = $query->whereIn('fcr.aw_clr_id', $clrIds);
            }
            
            if(!is_null($articles) && count($articles) > 0) {
                $query = $query->whereIn('fcr.art_id', $articles);
            }

            $data['inspection_data'] = $query->get();
            // dd(DB::getQueryLog());

            // dd($data['inspection_data']);

            $data['orders'] = implode(', ', array_unique($data['inspection_data']->pluck('order_code')->toArray()));
            // dd($data);
            
            $color = material_color_by_id();

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $data['inspection_data']->pluck('id'))->get();

            collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $color) {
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

                // $q->color_addt_name = isset($color[$q->ref_clr_id]) && isset($color[$q->ref_clr_id]->clr_addt_name) ? $color[$q->ref_clr_id]->clr_addt_name : '';

                return $q;
            });

            // dd($data['inspection_data']);

            $no_of_wash = 0;
            $data['inspection_data']->map(function($data) use (&$no_of_wash) {
                if ($data->wash_data->count() > $no_of_wash) {
                    $no_of_wash = $data->wash_data->count();
                }
            });

            // $no_of_wash = $data['inspection_data'][0]->wash_data->count();
            $shrinkage_sheet = null;
            $buyer_id = null;
            if (isset($data['inspection_data'][0])) {
                $shrinkage_sheet = $data['inspection_data'][0]->shrinkage_sheet;
                $buyer_id = $data['inspection_data'][0]->mr_buyer_b_id;
            }

            $shrinkage_group_id =  collect($data['inspection_data'])->unique('shrinkage_group')->whereNotNull('shrinkage_group')->pluck('shrinkage_group');

            if (count($shrinkage_group_id) > 0) {
                $data_shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group')
                ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if ($buyer_id == '68' && $shrinkage_sheet == '1') {
                    $data_shrinkage_group->where('buyer_id', $buyer_id);
                } else {
                    $data_shrinkage_group->where('buyer_id', 0);
                }
                if ($no_of_wash == 1) {
                    $data_shrinkage_group->where('stage', 'one');
                } else {
                    $data_shrinkage_group->where('stage', 'many');
                }
                $data_shrinkage_group = $data_shrinkage_group->get()->keyBy('group');

                $inspection_data_all = $data['inspection_data'];

                $data['shrinkageGroupData'] = collect($data['inspection_data']->unique('shrinkage_group')->whereNotNull('shrinkage_group')->groupBy(['shrinkage_group']))->map(function ($value, $key) use ($data_shrinkage_group, $inspection_data_all) {

                    $data = $value[0];
                    $countAllData = collect($inspection_data_all)->where('shrinkage_group', $key)->count();

                    $data_sg = $data_shrinkage_group[$data->shrinkage_group]??'';
                    if($data_sg != ''){
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . $data_sg->min_length_percentage . ' to ' . $data_sg->max_length_percentage . ' %, ' . 'W= ' . $data_sg->min_width_percentage . ' to ' . $data_sg->max_width_percentage . ' %= ' . $countAllData . ' rl ';
                    }else{
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . '' . ' to ' . '' . ' %, ' . 'W= ' . '' . ' to ' . '' . ' %= ' . $countAllData . ' rl ';
                    }

                    return $value->shrinkage_string;
                });
            } else {
                $data['shrinkageGroupData'] = [];
            }

            $color = material_color_by_id();
            // $gate_id_details = DB::table('mbm_store_inventory.gate_in_details as gid')
            //                         ->leftJoin('cm_pi_details as cpd', 'gid.cm_pi_details_id', 'cpd.id')
            //                         ->leftJoin('cm_pi_master as cpm', 'cpd.pi_id', 'cpm.id')
            //                         ->leftJoin('mr_order_entry as o', 'gid.order_id', 'o.order_id')
            //                         ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
            //                         ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
            //                         ->whereIn('gid.gate_in_id', $gateIns)
            //                         ->select('gid.id', 'cpm.pi_no', 'gid.order_id', 'o.order_code', 'gid.stl_id', 'gst.stl_no', DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"), 'art.art_name')
            //                         ->get()->keyBy('id');

            // $order_list = collect($gate_id_details)->unique('order_id')->keyBy('order_id');
            $po_list = DB::table('mr_purchase_order')->whereIn('po_id', collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id', 'po_no', 'clr_id')->get();

            collect($po_list)->map(function ($q) use ($color) {
                $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
                return $q;
            })->values()->all();
            
            $po_list = $po_list->keyBy('po_id');
            $data['invoice_no'] = collect($data['inspection_data'])->first()->inv_no;
            $data['clr_name'] = collect($data['inspection_data'])->first()->aw_clr_name;

            // collect($data['inspection_data'])->map(function ($q) use ($order_list, $po_list, $gate_id_details, $color) {
            //     $q->style_order = $order_list[$q->order_id]->style_order ?? null;
            //     $q->po_no = $po_list[$q->po_id]->po_no ?? null;
            //     $q->pi_no = $gate_id_details[$q->gi_child_id]->pi_no ?? null;
            //     $q->after_clr_name = $color[$q->after_clr_id]->clr_name ?? null;
            //     return $q;
            // });

            $data['gate'] = DB::table('mbm_store_inventory.gate_in')->whereIn('id', $gateIns)->get()->map(function($x) {
                return collect($x);
            });
            // dd($data['gate']);
            
            $receiverUnitId = $data['gate']->first()['receiver_unit_id'];
            // dd(unit_by_id(), $receiverUnitId);
            $unit_data = unit_by_id()[$receiverUnitId] ?? null;
            // if (is_null($unit_data)) {
            //     throw new UserDisplayableException("You do not have the unit permission to download this Shade Shrinkage Report. Challan: " . $data['gate']->challan_no . " and Color: " . $request->ref_clr_name);
            // }

            // dd($data['gate']->pluck('package'));
            $data['gate']->packages = implode(',', $data['gate']->pluck('package')->unique()->toArray());
            $data['gate']->challan_no = implode(',', $data['gate']->pluck('challan_no')->unique()->toArray());
            $data['gate']->unit_name = $unit_data['hr_unit_name'] ?? null;
            $data['gate']->hr_unit_logo = $unit_data['hr_unit_logo'] ?? null;
            $data['gate']->pkg_uom_name = uom_by_id()[$data['gate']->first()['pkg_uom_id']]->measurement_name ?? null;
            $data['gate']->current_date = date('d-M-y');
            $data['gate']->buyer_name = buyer_by_id()[$data['gate']->first()['mr_buyer_b_id']]->b_shortname ?? null;
            $data['gate']->supplier_name = supplier_by_id()[$data['gate']->first()['mr_supplier_id']]->sup_name ?? null;
            $data['gate']->composition = $data['inspection_data']->first()->composition ?? null;
            $data['gate']->art_name = $data['inspection_data']->first()->art_name ?? null;
            $data['gate']->color = $request->ref_clr_name ?? null;
            $data['exp_type'] = $request->type;
            // dd($data['gate'],$data['gate']->first(), $data['gate']->first()['package']);
            $filename = 'Ins_PKG_' . $data['gate']->first()['package'] . '_' . str_replace('/', '-', $data['gate']->color);

            // $data['additional_info'] = DB::table('mbm_store_inventory.st_inspection_fabric_additional_info')->whereIn('gate_in_id', $gateIns)->whereIn('ref_clr_name', $clrNames)->whereIn('reference_clr_id', $clrIds)->whereIn('reference_clr_code', $clrCodes)->whereIn('stl_id', $styles)->first();
            


            if ($saveStatus) {
                return $data;
            }

            if ($request->type == '4') {
                $filename .= '.xlsx';

                return Excel::download(new ExportFabricInspectionCutMultiNew($data), $filename);
            }
            if ($request->type == '2') {
                $filename .= '.xlsx';
                
                return Excel::download(new ExportFabricInspectionMultiNew($data), $filename);
            }
            if ($request->type == '3') {
                $filename .= '.pdf';
                $export = $data;
                $export['pivot_data'] = $data['inspection_data']->groupBy(['shrinkage_group', 'shade', 'act_width']);
                
                $pdf = PDF::loadView('store_inventory.inspection.fabric.fabric_inspection_export_type_two_pdf_grp_new', compact('export'));

                return $pdf->stream($filename);
            }

            $filename .= '.xlsx';

            // return $data;
            return Excel::download(new ExportFabricInspectionNew($data), $filename);
        // } catch (\Exception $e) {
        //     unset($data);

        //     $data['status'] = 'error';
        //     $data['message'] = $e->getMessage();

        //     return abort(403, $e->getMessage());
        // }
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
                    'wash_shrinkage_status' => 1,
                    'updated_by' => auth()->user()->id,
                    'updated_at' => Carbon::now(),
                ]);

                // update fabric wash shrinkage
                foreach($data['wash_data'] as $wKey => $wData) {
                    FabricWashShrinkage::updateOrCreate([
                        'id' => $wData['id'],
                        'fcr_id' => $data['id'],
                        'gi_id' => $data['gate_in_id']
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
        $hash = explode('.', $hash)[0];
        $file = DB::table('mbm_store_inventory.cca_shade_shrinkage_files')->select('file_path', 'name')->where('hash', $hash)->first();
        if ($file) {
            return Storage::download($file->file_path.'/'.$file->name, $file->name, ['Content-Type' => 'application/octet-stream', 'Content-Disposition' => 'attachment; filename="' . $file->name . '"']);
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

    public function challanSearch(Request $request)
    {
        // dd($request->all());
        $query = DB::table('mbm_store_inventory.gate_in as gi')
        ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.gi_id', 'gi.id');
        if(isset($request->unit_id)){
            $query->where('fcr.unit_id',$request->unit_id);
        }
        $seachText = trim($request->search_text);
        $query->where(function($q)use($seachText){
            $q->where('gi.challan_no','LIKE',"%{$seachText}%")
            ->orWhere('gi.inv_no','LIKE',"%{$seachText}%");
        })
        ->select('gi.id as gi_id', 'gi.challan_no','gi.inv_no', 'gi.package', 'gi.mr_supplier_id', 'gi.total_receive_qty', 'gi.total_roll_qty', DB::raw("CONCAT_WS(', package#', gi.challan_no, gi.package) as challan_key"), 'gi.shrinkage_sheet', 'gi.mr_buyer_b_id as b_id')
            ->orderBy('gi.id', 'desc');
        $challans = $query->take(20)->get();
        
        $challanIds = collect($challans)->pluck('gi_id')->unique();

        if(count($challanIds) > 0){
            $piInfos = DB::table('mbm_store_inventory.gate_in_details as d')
                ->select('d.gate_in_id', 'pid.order_id', 'o.order_code', 'o.order_qty')
                ->leftJoin('cm_pi_details as pid', 'pid.id', 'd.cm_pi_details_id')
                ->leftJoin('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                ->whereIn('gate_in_id', $challanIds)->groupBy('pid.order_id')->get()->groupBy('gate_in_id', true);
            
            $challans = collect($challans)->map(function($q)use($piInfos){
                $q->order_list = $piInfos[$q->gi_id]??[];
                return $q;
            });
            // dd($challans);
            $challans = collect($challans)->groupBy('challan_key', true)
                ->map(function($q){
                    // dd($q);
                    $p = $q->first();
                    $giIds = collect($q)->pluck('gi_id')->unique()->toArray();
                    $p->gi_id = implode(',', $giIds);
                    $order_list = array_column($q->toArray(), 'order_list');
                    $orderData = [];
                    foreach ($order_list as $key => $orders) {
                        if(count($orders) > 0){
                            $orderData = array_merge($orderData, $orders->toArray());
                        }
                    }
                    $p->order_list = collect($orderData)->keyBy('order_id')->toArray();
                    return $p;
                })->values();

        }
        return response()->json($challans);
    }

}