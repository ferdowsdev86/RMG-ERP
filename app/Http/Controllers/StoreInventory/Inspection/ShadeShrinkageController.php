<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Exception;
use Carbon\Carbon;
use TableActivityLog;
use App\Models\Hr\Unit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Commercial\MrBuyer;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\StoreInventory\GateIn;
use App\Mail\ShadeShrinkageReportMail;
use App\Packages\Pagination\Paginator;
use App\Models\StoreInventory\StStocks;
use App\Packages\QueryExtra\QueryExtra;
use Illuminate\Support\Facades\Storage;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\FabricColorRoll;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\FabricWashShrinkage;
use App\Exports\StoreInventory\ExportFabricInspectionNew;
use App\Exports\StoreInventory\ExportFabricInspectionMultiNew;
use App\Exports\StoreInventory\ExportFabricInspectionCutMultiNew;
use Maatwebsite\Excel\Excel as ExcelFormat;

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
            ->select("f.id", "f.name", "u.name as created_by", "f.challans", "f.hash", "f.articles", "f.colors", "f.unit_id", DB::raw("DATE_FORMAT(f.created_at, '%d %M %u %H:%i') as created_at"))
            ->leftJoin('users as u', 'u.id', 'f.created_by');

        if (request()->search) {
            $query = $query->where('f.name', 'like', '%' . request()->search . '%');
        }

        $query = $query->orderBy('f.id', 'desc');

        $fileIds = $query->pluck('id')->toArray();

        $rollInfos = DB::table('mbm_store_inventory.cca_shade_shrinkage_rolls')->whereIn('cca_shade_shrinkage_file_id', $fileIds)->get()->groupBy('cca_shade_shrinkage_file_id');

        // dd($rollInfos);

        $paginator = new Paginator();
        $results = $paginator->paginatewithCallback(request(), $query, url()->current(), function ($_data) use ($rollInfos) {
            $clns = [];
            $_data->pluck('challans')->unique()->map(function ($cln) use (&$clns, $rollInfos) {
                $clns = array_merge($clns, json_decode($cln));
            });
            $gateIn = DB::table('mbm_store_inventory.gate_in')->select('id', 'challan_no')->whereIn('id', $clns)->get()->keyBy('id')->toArray();

            $articles = article_by_id();

            $colors = material_color_by_id();

            return $_data->map(function ($item) use ($gateIn, $articles, $colors, $rollInfos) {
                $item->rolls = isset($rollInfos[$item->id]) ? implode(',', $rollInfos[$item->id]->pluck('roll_no')->toArray()) : '';

                // $item->challans = explode(',', $item->challans);
                // $item->articles = explode(',', $item->articles);
                // $item->colors = explode(',', $item->colors);

                $item->_challans = $_challans = json_decode($item->challans);
                $cln = [];
                foreach ($_challans as $a) {
                    $cln[] = isset($gateIn[$a]) ? $gateIn[$a]->challan_no : '';
                }

                $item->challans = implode(', ', $cln);

                // articles
                $item->_articles = $_articles = explode(',', $item->articles);
                $art = [];
                foreach ($_articles as $a) {
                    $art[] = isset($articles[$a]) ? $articles[$a]->art_name : '';
                }
                $item->articles = implode(', ', $art);

                $item->_colors = $_colors = explode(',', $item->colors);
                $clr = [];
                foreach ($_colors as $a) {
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
        foreach ($gateIns as $gi) {
            $x = explode(',', $gi);
            foreach ($x as $_x) {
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
                'label' => $clrRow->aw_clr_name . (!is_null($clrRow->aw_clr_addt_name) && strlen($clrRow->aw_clr_addt_name) > 0 ? ' (' . $clrRow->aw_clr_addt_name . ')' : '')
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

        DB::beginTransaction();
        try {
            $checkedRolls = collect($request->inspection_data)->filter(function ($_data) {
                return $_data['checked'];
            })->values()->pluck('roll_no')->unique()->toArray();
            // save operation first
            $savedRolls = $this->saveShadeShrinkage($request, 'array');
            $checkedRollsInCollection = collect($savedRolls)->whereIn('roll_no', $checkedRolls);
            $challanIds = null_clean_array($checkedRollsInCollection->pluck('challan')->unique()->filter()->values()->toArray());
            $orderIds = null_clean_array($checkedRollsInCollection->pluck('order_id')->unique()->filter()->values()->toArray());
            $awClrIds = null_clean_array($checkedRollsInCollection->pluck('aw_clr_id')->unique()->filter()->values()->toArray());
            $artIds = null_clean_array($checkedRollsInCollection->pluck('art_id')->unique()->filter()->values()->toArray());
            // dd($challanIds, $orderIds, $awClrIds, $artIds);
            // dd(collect($savedRolls)->whereIn('roll_no', $checkedRolls));

            // $data = $this->_excelDownload($request, true, $checkedRolls); // return data

            // $path = Str::random(96);

            // Excel::store(new ExportFabricInspectionMultiNew($data), $path.'/'.$request->filename.'.xlsx');
            // $content = Storage::get($path.'/'.$request->filename.'.xlsx');

            // $hash = hash('md5', $content);

            $filename = str_replace('  ', ' ', $request->filename . '.xlsx');
            $insert = DB::table('mbm_store_inventory.cca_shade_shrinkage_files')->updateOrInsert([
                'unit_id' => $request->unit_id,
                'name' => $filename,
                // 'file_path' => $path,
                'challans' => json_encode($challanIds),
                'orders' => implode(',', $orderIds),
                'colors' => implode(',', $awClrIds),
                'articles' => implode(',', $artIds),
                'created_by' => auth()->user()->id,
                'created_at' => Carbon::now(),
            ]);
            // dd($insert);

            if ($insert) {
                $inserts = [];
                $lastInsertedRow = DB::table('mbm_store_inventory.cca_shade_shrinkage_files')->select('id')->where([
                    'unit_id' => $request->unit_id,
                    'name' => $filename,
                    // 'file_path' => $path,
                    'challans' => json_encode($challanIds),
                    'orders' => implode(',', $orderIds),
                    'colors' => implode(',', $awClrIds),
                    'articles' => implode(',', $artIds),
                    'created_by' => auth()->user()->id,
                    'created_at' => Carbon::now(),
                ])->get()->first();

                $lastInsertedFileId = $lastInsertedRow->id;

                collect($checkedRolls)->map(function ($roll) use ($lastInsertedFileId, &$inserts, $savedRolls) {
                    if (!isset($savedRolls[$roll])) {
                        throw new UserDisplayableException("Something went wrong!");
                    }
                    $inserts[] = [
                        'cca_shade_shrinkage_file_id' => $lastInsertedFileId,
                        'roll_no' => $savedRolls[$roll]->roll_no,
                        'order_id' => $savedRolls[$roll]->order_id,
                        'clr_id' => $savedRolls[$roll]->aw_clr_id,
                        'art_id' => $savedRolls[$roll]->art_id,
                        'created_by' => auth()->user()->id,
                        'created_at' => Carbon::now(),
                    ];
                });

                DB::table("mbm_store_inventory.cca_shade_shrinkage_rolls")->insert($inserts);

                DB::commit();

                return response()->json([
                    'message' => 'The file has been saved!',
                    // 'downloadable' => route('shade-shirnkage-download',$hash),
                    'downloadable' => route('shade-shrinkage-excel') . '?rolls=' . implode(',', $checkedRolls) . '&unit=' . $request->unit_id,
                ], 201);
            }
        } catch (Exception $exception) {
            DB::rollBack();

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
        $data = $paginator->paginateWithCallback(request(), $query, url()->current(), function ($data) use ($orderById, $articleById, $colorById) {

            $challans = [];
            $data->pluck('challans')->unique()->map(function ($item) use (&$challans) {
                $explodedItem = explode(',', $item);
                foreach ($explodedItem as $i) {
                    $challans[] = $i;
                }
            });

            $challanById = DB::table('mbm_store_inventory.gate_in')->select('id', 'challan_no')->whereIn('id', $challans)->get()->keyBy('id');
            // Mapping for challan, order, article and color names
            $data->map(function ($d) use ($challanById, $orderById, $articleById, $colorById) {
                // Challans
                $explodedChallan = explode(',', $d->challans);
                $chaln = [];
                foreach ($explodedChallan as $chln) {
                    if (isset($challanById[$chln])) {
                        $chaln[] = $challanById[$chaln]->challan_no;
                    }
                }

                $d->challans = implode(',', $chaln);

                // Orders
                $explodedOrder = explode(',', $d->orders);
                $odr = [];
                foreach ($explodedOrder as $o) {
                    if (isset($orderById[$o])) {
                        $odr[] = $orderById[$o]->order_code;
                    }
                }

                $d->orders = implode(',', $odr);

                // Articles
                $explodedArticle = explode(',', $d->articles);
                $art = [];
                foreach ($explodedArticle as $a) {
                    if (isset($articleById[$a])) {
                        $art[] = $articleById[$a]->art_name;
                    }
                }

                $d->articles = implode(',', $art);

                // Colors
                $explodedColor = explode(',', $d->colors);
                $clr = [];
                foreach ($explodedColor as $c) {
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

        if ($request->has('action') && $request->action == 'download') { // return download response
            return $this->_excelDownload($request);
        }

        if ($request->has('action') && $request->action == 'dispatch-email') { // return download response
            return $this->_dispatchEmail($request);
        }

        // gather the rolls accordint to parameter for shade shrinkage
        $gateIns = collect($request->challan_id)->pluck('gi_id')->unique()->toArray();

        $_gateIns = [];
        foreach ($gateIns as $gi) {
            $x = explode(',', $gi);
            foreach ($x as $_x) {
                $_gateIns[] = $_x;
            }
        }

        $unitId = $request->unit_id;
        $arts = $request->article_id;
        $clrs = $request->color_id;

        if (is_null($clrs) || count($clrs) == 0) {
            $message = "Back to previous tab and make sure you have select at least one color.";
            return response()->view('error-page', compact('message'))->setStatusCode(400);
        }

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

        $rows = collect($request->rows)->map(function ($row) {
            return collect(json_decode($row));
        });

        $gateInIds = $gateIns;
        $referenceClrIds = $clrs;

        DB::enableQueryLog();
        $query = DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')
            ->select(
                "fcr.unit_id",
                "fcr.id",
                "fcr.fc_id",
                "fcr.sup_roll_no",
                "fcr.wash_type",
                "fcr.shrinkage_group",
                "fcr.shrinkage_group as original_shrinkage_group",
                "fcr.shade",
                "fcr.shade as original_shade",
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
                DB::raw("COALESCE(fcr.order_id, fcr.gi_order_id) as order_id"),
                // "fcr.order_id",
                "fcr.art_id",
                'g.d_gate_in_master_id',
                'g.import_master_id',
                'g.mr_buyer_b_id as b_id',
                'g.package',
                'g.challan_no',
                // 'g.receiver_unit_id as unit_id',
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
                DB::raw("COALESCE(b.name, '-') as bin_name")
            )
            // ->leftJoin('mbm_store_inventory.fabric_colors AS fc', 'fcr.fc_id', 'fc.id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'fcr.gi_id', 'g.id')
            ->leftJoin("mbm_store_inventory.st_bin as b", "b.id", "fcr.bin_id")
            ->where('fcr.unit_id', $unitId)
            ->whereIn('fcr.gi_id', $_gateIns)
            ->whereIn('fcr.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE]);

        if (!isset($request->rolls) && (!is_null($referenceClrIds) && count($referenceClrIds) > 0)) {
            $query = $query->whereIn('fcr.aw_clr_id', $referenceClrIds);
        }

        if (isset($request->rolls)) {
            $rolls = explode(',', $request->rolls);

            $query = $query->whereIn('fcr.roll_no', $rolls);
        }

        if (!isset($request->rolls) && (!is_null($arts) && count($arts) > 0)) {
            $query = $query->whereIn('fcr.art_id', $arts);
        }

        $data['inspection_data'] = $query->orderBy('g.challan_no')
            ->orderBy('fcr.roll_no')
            ->get()->map(function ($_data) {
                $_data->checked = false;

                return $_data;
            });

        // dd($data['inspection_data'], $data['inspection_data']->pluck('unit_id')->unique()->first(), $data['inspection_data']->pluck('order_id')->unique()->first(), $data['inspection_data']->pluck('aw_clr_id')->unique()->first(), $data['inspection_data']->pluck('art_id')->unique()->first(), $data['inspection_data']->pluck('gate_in_id')->unique()->first());

        $data['email_dispatch_count'] = DB::table("mbm_store_inventory.shade_shrinkage_email_dispatch")
                                ->where('unit_id', $data['inspection_data']->pluck('unit_id')->unique()->first())
                                ->where('order_id', $data['inspection_data']->pluck('order_id')->unique()->first())
                                ->where('clr_id', $data['inspection_data']->pluck('aw_clr_id')->unique()->first())
                                ->where('art_id', $data['inspection_data']->pluck('art_id')->unique()->first())
                                ->where('gi_id', $data['inspection_data']->pluck('gate_in_id')->unique()->first())->count();

                                // dd($emailDispatchCount);

        $rollsBuyer = $data['inspection_data']->pluck('b_id')->unique();
        $rollsUnit = $data['inspection_data']->pluck('unit_id')->unique();

        $washBiStretch = "1";
        $washAllConnton = "0";

        // if all the roll is in cutting edge, buyer is levis then it is updated as bi stretch
        if ($rollsBuyer->count() == 1 // roll buyer count 1 represent all the roll has same buyer
            && $rollsUnit->count() == 1 // roll unit count 1 represent all the roll has same unit
            && (int)$rollsBuyer->first() == MrBuyer::LEVIS // the only one buyer is levis
            && (int)$rollsUnit->first() == Unit::CEIL) { // the only one unit is ceil
            DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')->whereIn('id', $data['inspection_data']->pluck('id')->toArray())->update(['fcr.wash_type' => 1]);

            $data['inspection_data'] = $data['inspection_data']->map(function ($_data) use ($washBiStretch) {
                $_data->wash_type = $washBiStretch;

                return $_data;
            });
        }

        $data['rolls'] = $data['inspection_data']->pluck('roll_no')->unique()->toArray();

        $data['gca'] = $data['inspection_data']->groupBy('gca')->map(function($_d) {
            return ['gate_in_id' => $_d->first()->gate_in_id, 'ref_clr_id' => $_d->first()->aw_clr_id, 'art_id' => $_d->first()->art_id];
        })->values()->toArray();

        $rolls = $data['inspection_data']->pluck('roll_no')->unique()->toArray();

        $rollFileData = [];
        $rollFiles = DB::table("mbm_store_inventory.cca_shade_shrinkage_rolls as r")
            ->select("r.roll_no", "f.name")
            ->leftJoin('mbm_store_inventory.cca_shade_shrinkage_files as f', 'f.id', 'r.cca_shade_shrinkage_file_id')
            ->whereIn("r.roll_no", $rolls)->get()->groupBy('roll_no')->map(function ($rolls) use (&$rollFileData) {
                $rollFileData[$rolls->first()->roll_no] = implode(',', $rolls->pluck('name')->toArray());
            });

        $data['inspection_data'] = $data['inspection_data']->map(function ($roll) use ($rollFileData) {
            $roll->files = $rollFileData[$roll->roll_no] ?? '-';

            return $roll;
        });

        if ($data['inspection_data']->count() == 0) {
            $message = "No roll found! Please back to previous tab and make sure you have correctly select unit, challan, color and article. Thank you!";

            return response()->view('error-page', compact('message'))->setStatusCode(400);
        }

        $colorLib = material_color_by_id();
        $colorsInRolls = $data['inspection_data']->pluck('aw_clr_id')->unique();

        $directGateInIds = $data['inspection_data']->pluck('d_gate_in_master_id')->unique()->filter(function ($x) {
            return !is_null($x);
        })->toArray();

        $orders = [];
        // dd($data['inspection_data']->pluck('order_id')->unique()->toArray());
        $orders = null_clean_array($data['inspection_data']->pluck('order_id')->unique()->toArray());
        $orders = array_merge($orders, null_clean_array($data['inspection_data']->pluck('gi_order_id')->unique()->toArray()));
        // dd($orders);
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
                    ->get()->keyBy('order_id')->pluck('order_id')->unique()->toArray();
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
                    ->get()->keyBy('order_id')->pluck('order_id')->unique()->toArray() // array from query result
            );
        }
        // dd($orders);

        $orderRef = DB::table('mr_order_ref_liability')
            ->select('order_id')
            ->whereIn('master_order_id', $orders)
            // ->where('qty', '<', 0)
            ->get()->pluck('order_id')->unique()->toArray();

        $orders = array_merge($orders, $orderRef);

        $data['orders'] = DB::table('mr_order_entry')->select('order_code as label', 'order_id as value')->whereIn('order_id', $orders)->get();

        $orderFromCache = order_by_id();

        // $data['orders'] = collect($orders)->map(function($order) use ($orderFromCache) {
        //     if (isset($orderFromCache[$order->order_id])) {
        //         return [
        //             'label' => $orderFromCache[$order->order_id]['order_code'],
        //             'value' => $order->order_id
        //         ];
        //     }

        //     return false;
        // })->filter()->toArray();

        // dd($data['orders']);
        $colorIds = DB::table('mr_purchase_order as po')
            ->select('po.clr_id')
            ->whereIn('po.mr_order_entry_order_id', collect($orders))->get()->pluck('clr_id')->unique()->toArray();

        if (count($colorIds) == 0) {
            $colorIds = DB::table('mr_style as stl')
                ->select('sc.clr_id')
                ->leftJoin('mr_order_entry as o', 'o.mr_style_stl_id', 'stl.stl_id')
                ->leftJoin('mr_style_color as sc', 'sc.stl_id', 'stl.stl_id')
                ->whereIn('o.order_id', $orders)
                ->get()->pluck('clr_id')->unique()->toArray();
        }

        // merge with pm color
        $colorIds = array_merge($colorIds, $data['inspection_data']->pluck('aw_clr_id')->unique()->toArray());
        $nullClrKey = array_search(null, $colorIds);
        if ($nullClrKey != false) {
            unset($colorIds[$nullClrKey]);
        }

        $colorFromCache = material_color_by_id();

        $_clr = [];
        foreach ($colorIds as $z) {
            $_clr[$z] = $z;
        }

        $clr = [];
        foreach ($_clr as $c) {
            $clr[] = $c;
        }
        $colorIds = $clr;

        $data['color'] = collect($colorIds)->map(function ($clr) use ($colorFromCache) {
            if (isset($colorFromCache[$clr])) {
                return [
                    'label' => $colorFromCache[$clr]->clr_name . (!is_null($colorFromCache[$clr]->clr_addt_name) && strlen($colorFromCache[$clr]->clr_addt_name) > 0 ? '(' . $colorFromCache[$clr]->clr_addt_name . ')' : ""),
                    'value' => $clr,
                ];
            }

            return false;
        })->filter()->toArray();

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
        $d = $data['inspection_data']->map(function ($data) use ($articls, &$titleTable, &$fileSettings) {
            $data->art_name = isset($articls[$data->art_id]) ? $articls[$data->art_id]->art_name .' ['.$articls[$data->art_id]->composition.' | '.$articls[$data->art_id]->construction.']' : '';

            $data->ica = $data->inv_no . ' | ' . $data->aw_clr_name . ' | ' . $data->art_name;

            $titleTable['invoice'][$data->challan_no] = $data->challan_no;
            $titleTable['color'][$data->aw_clr_name] = $data->aw_clr_name;
            $titleTable['article'][$data->art_name] = $data->art_name;

            $fileSettings['challan_id'][$data->gate_in_id] = $data->gate_in_id;
            $fileSettings['color_id'][$data->aw_clr_id] = $data->aw_clr_id;
            $fileSettings['article_id'][$data->art_id] = $data->art_id;

            return $data;
        })->pluck('ica');

        $titleTable['invoice'] = implode(', ', $titleTable['invoice']);
        $titleTable['color'] = implode(', ', $titleTable['color']);
        $titleTable['article'] = implode(', ', $titleTable['article']);
        $data['title_table'] = $titleTable;
        $data['file_settings'] = $fileSettings;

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
            $q->buyer_name = $buyers[$q->b_id]->b_shortname ?? '';

            $q->article = isset($articlesFromCache[$q->art_id]) ? $articlesFromCache[$q->art_id]->art_name : '';
            $q->composition = isset($articlesFromCache[$q->art_id]) ? $articlesFromCache[$q->art_id]->composition : '';
            // $q->order_code = isset($ordersFromCache[$q->order_id]) ? $ordersFromCache[$q->order_id]['order_code'] : '';
            // $q->order_qty = isset($ordersFromCache[$q->order_id]) ? $ordersFromCache[$q->order_id]['order_qty'] : '';

            return $q;
        });

        $shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group');

        $data['shrinkage_group'] = $shrinkage_group->get();

        $units = unit_by_id();
        $suppliers = supplier_by_id();
        if (isset($data['inspection_data'][0])) {
            $data['gate_in_data'] = collect($data['inspection_data'][0])->only(['inv_no', 'challan_no', 'package', 'monthyear']);
            $data['gate_in_data']['hr_unit_short_name'] = $units[$data['inspection_data'][0]->unit_id]['hr_unit_short_name'] ?? '';
            $data['gate_in_data']['sup_name'] = $suppliers[$data['inspection_data'][0]->mr_supplier_id]->sup_name ?? '';
        } else {
            $data['gate_in_data'] = [];
        }

        // $data['inspection_data'] = collect($data['inspection_data'])->where('aw_clr_id', $activeColor)->toArray();
        // dd($data['inspection_data']);
        $serial = 1;
        $data['inspection_data'] = collect($data['inspection_data'])->map(function ($data) use (&$serial, $units, $suppliers) {
            $data->serial = $serial;
            $data->hr_unit_short_name = $units[$data->unit_id]['hr_unit_short_name'] ?? '';
            $data->sup_name = $suppliers[$data->mr_supplier_id]->sup_name ?? '';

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
        $data['filters']['act_width'] = $forFilter->pluck('act_width')->unique()->map(function ($x) {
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

        $data['filters']['rolls'] = array_values($data['filters']['rolls']);
        $data['filters']['shrinkage_group'] = array_values($data['filters']['shrinkage_group']);
        $data['filters']['shade'] = array_values($data['filters']['shade']);
        $data['filters']['aw_clr_addt_name'] = array_values($data['filters']['aw_clr_addt_name']);
        $data['filters']['art_name'] = array_values($data['filters']['art_name']);

        $orderIds = null_clean_array($data['inspection_data']->pluck('order_id')->unique()->toArray());

        $_orders = [];
        if (count($orderIds) > 0) {
            $_orders = DB::table("mr_order_entry as o")
                ->select('o.order_id', 'o.order_code', 'o.unit_id', 'o.order_month', 'o.order_year', DB::raw("DATE_FORMAT(o.order_delivery_date, '%d-%m-%y') as ex_factory_date"), 'o.order_qty', DB::raw("DATE_FORMAT(o.pcd, '%d-%m-%y') as pcd"), 's.stl_no')
                ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                ->whereIn('o.order_id', $orderIds)
                ->get()->keyBy('order_id')->toArray();
        }

        $serial = 1;
        $data['inspection_data'] = $data['inspection_data']->map(function ($row) use ($inventory, &$serial, $_orders) {
            // dump($row);
            $row->serial = $serial;
            $row->is_disabled = isset($inventory[$row->roll_no]);

            $row->is_disabled_shrinkage_group = isset($inventory[$row->roll_no]);

            $row->is_disabled_shade = isset($inventory[$row->roll_no]);

            $key = $row->order_id;

            $row->order_code = !is_null($key) && isset($_orders[$key]) ? $_orders[$key]->order_code : null;
            if (!is_null($key) && isset($_orders[$key])) {
                $row->stl_no = $_orders[$key]->stl_no;
            }
            $row->order_qty = !is_null($key) && isset($_orders[$key]) ? $_orders[$key]->order_qty : null;

            $serial++;

            return $row;
        })->values()->toArray();

        // dd($data['inspection_data']);

        // $gateInId = $request->challan_id[0]['gi_id'];
        // $colorId = $request->color_id[0];
        // $articleId = $request->article_id[0];

        // // DB::enableQueryLog();
        // $data['additional_info'] = DB::table("mbm_store_inventory.st_inspection_fabric_additional_info")
        //                             ->select('gate_in_id', 'ref_clr_name', 'reference_clr_id', 'reference_clr_code', 'stl_id', 'garments_qty', 'group_qty', 'ex_factory_dt', 'season', 'pc9_or_style', 'wash_detail', 'fabric_content', 'fabric_stretchability', 'fabric_weight', 'measurement_complete_dt')
        //                             ->where('gate_in_id', $gateInId)
        //                             ->where('reference_clr_id', $colorId)
        //                             ->where('art_id', $articleId)
        //                             ->get()->first();

        // dd(DB::getQueryLog());

        // dd($data['additional_info']);
        // $data['inspection_data'] = $paginator->extract_paginated_response($results->toArray());

        if (request()->wantsJson()) { // in case of axios request
            // dd(request()->all());
            return response()->json($data, 200);
        }

        return view('store_inventory.inspection.fabric.shade_shrinkage_create', compact('data'));
    }

    private function _excelDownload(Request $request, $saveStatus = false, $checkedRolls = [])
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $gateIns = $request->challan_id;
            $clrIds = $request->color_id;
            $articles = $request->article_id;
            $unit = $request->unit_id;

            $referenceClrIds = $clrIds;

            // DB::enableQueryLog();
            $query = DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')
                ->select(
                    'fcr.*',
                    DB::raw("COALESCE(fcr.order_id, fcr.gi_order_id) as order_id"),
                    DB::raw("COALESCE((CASE WHEN fcr.stl_id = '0' THEN NULL ELSE fcr.stl_id END),fcr.stl_id) as stl_id"),
                    'im.imp_code',
                    'im.inv_no',
                    'g.inv_no',
                    's.sup_name',
                    'b.b_name',
                    'g.package',
                    'st.stl_no',
                    'g.challan_no',
                    'clr.clr_name',
                    'fcr.aw_clr_name',
                    'fcr.aw_clr_id',
                    'fcr.gi_id',
                    'art.composition',
                    'art.art_name',
                    'g.shrinkage_sheet',
                    'g.mr_buyer_b_id',
                    DB::raw("COALESCE(b.name, '-') as bin_name")
                )
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'fcr.gi_id', 'g.id')
                ->leftJoin("mbm_store_inventory.st_bin as b", "b.id", "fcr.bin_id")
                ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
                ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_material_color AS clr', 'fcr.aw_clr_id', 'clr.clr_id')
                ->leftJoin('mr_article AS art', 'fcr.art_id', 'art.id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'fcr.order_id')
                ->leftJoin('mr_style AS st', 'o.mr_style_stl_id', 'st.stl_id')
                ->where('fcr.unit_id', $request->unit_id)
                ->whereIn('fcr.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE]);

            // if (count($checkedRolls) > 0) {
            //     $query = $query->whereIn('fcr.roll_no', $checkedRolls);
            // }

            if (!isset($request->rolls) && (!is_null($referenceClrIds) && count($referenceClrIds) > 0)) {
                $query = $query->whereIn('fcr.aw_clr_id', $referenceClrIds);
            }

            if (isset($request->rolls)) {
                // $rolls = explode(',', $request->rolls);

                $query = $query->whereIn('fcr.roll_no', $request->rolls);
            }

            if (count($gateIns) > 0) {
                $query = $query->whereIn('g.id', $gateIns);
            }

            // if (!is_null($clrIds) && count($clrIds) > 0) {
            //     $query = $query->whereIn('fcr.aw_clr_id', $clrIds);
            // }

            // if (!is_null($articles) && count($articles) > 0) {
            //     $query = $query->whereIn('fcr.art_id', $articles);
            // }

            if (!isset($request->rolls) && (!is_null($articles) && count($articles) > 0)) {
                $query = $query->whereIn('fcr.art_id', $articles);
            }

            if (isset($request->order_id)) {
                $query = $query->whereIn('fcr.order_id', $request->order_id);
            }

            $data['inspection_data'] = $query->orderBy('shrinkage_group', 'asc')
                                            ->orderBy('shade', 'asc')
                                            ->get();

            // dd($data['inspection_data']);
            if (count(null_clean_array($data['inspection_data']->pluck('wash_type')->unique()->toArray())) > 1) {
                throw new UserDisplayableException('This shrinkage sheet contains multiple Shrinkage Sheet data. It is allowed only either all cotton or bi stretch. Please save on one type and try again. Thank you!');
            }

            if ($request->has('with_use_n_use_balance') && $request->with_use_n_use_balance === 'true') {
                $rolls = $data['inspection_data']->pluck('roll_no')->unique()->toArray();
                $laySheetRolls = DB::table('mbm_production.laysheet_rolls')
                    ->select('used_qty', 'remaining_qty', 'roll_no')
                    ->whereIn('roll_no', $rolls)->get()->keyBy('roll_no');

                $data['inspection_data'] = $data['inspection_data']->map(function($d) use ($laySheetRolls) {
                    $d->used = isset($laySheetRolls[$d->roll_no]) ? $laySheetRolls[$d->roll_no]->used_qty : 0;
                    $d->use_balance = isset($laySheetRolls[$d->roll_no]) ? $laySheetRolls[$d->roll_no]->remaining_qty : 0;

                    return $d;
                });
            }

            $orderIds = null_clean_array($data['inspection_data']->pluck('order_id')->unique()->toArray());

            $orders = [];
            if (count($orderIds) > 0) {
                $orders = DB::table("mr_order_entry as o")
                    ->select('o.order_id', 'o.order_code', 'o.unit_id', 'o.order_month', 'o.order_year', DB::raw("DATE_FORMAT(o.order_delivery_date, '%d-%m-%y') as ex_factory_date"), 'o.order_qty', DB::raw("DATE_FORMAT(o.pcd, '%d-%m-%y') as pcd"), 's.stl_no')
                    ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                    ->whereIn('o.order_id', $orderIds)
                    ->get()->keyBy('order_id')->toArray();
            }

            $data['inspection_data'] = $data['inspection_data']->map(function ($_data) use ($orders) {
                $key = $_data->order_id;

                $_data->order_code = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_code : null;
                $_data->stl_no = !is_null($key) && isset($orders[$key]) ? $orders[$key]->stl_no : $_data->stl_no;

                return $_data;
            });
            $artIds = null_clean_array($data['inspection_data']->pluck('art_id')->unique()->toArray());
            $constructions = '';
            $compositions = '';
            if (count($artIds) > 0) {
                $articles = DB::table("mr_article")->select('construction', 'composition')->whereIn('id', $artIds)->get();
                $constructions = implode(', ', $articles->pluck('construction')->unique()->toArray());
                $compositions = implode(', ', $articles->pluck('composition')->unique()->toArray());
            }

            $data['orders'] = implode(', ', array_unique($data['inspection_data']->pluck('order_code')->toArray()));

            $color = material_color_by_id();

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $data['inspection_data']->pluck('id'))->get();

            $maxCreatedAt = $st_inspection_fabric_child->max('created_at');

            // Format the date
            $data['measurement_date'] = Carbon::parse($maxCreatedAt)->format('d F, Y');
            // dd($data['measurement_date']);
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

            $no_of_wash = 0;
            $data['inspection_data']->map(function ($data) use (&$no_of_wash) {
                if ($data->wash_data->count() > $no_of_wash) {
                    $no_of_wash = $data->wash_data->count();
                }
            });

            $shrinkage_sheet = null;
            $buyer_id = null;
            if (isset($data['inspection_data'][0])) {
                $shrinkage_sheet = $data['inspection_data'][0]->wash_type;
                $buyer_id = $data['inspection_data'][0]->mr_buyer_b_id;
            }

            $shrinkage_group_id =  collect($data['inspection_data'])->unique('shrinkage_group')->whereNotNull('shrinkage_group')->pluck('shrinkage_group');

            if (count($shrinkage_group_id) > 0) {
                $data_shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group')
                    ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if ($no_of_wash == 1) {
                    $data_shrinkage_group->where('stage', 'one');
                } else {
                    $data_shrinkage_group->where('stage', 'many');
                }

                if (in_array($buyer_id, ['68', '44']) && $shrinkage_sheet == '1') {
                    $data_shrinkage_group->where('buyer_id', $buyer_id);
                } else {
                    $data_shrinkage_group->where('buyer_id', 0);
                }
                $data_shrinkage_group = $data_shrinkage_group->orderBy('group', 'ASC')->get()->keyBy('group');

                $inspection_data_all = $data['inspection_data'];

                $data['shrinkageGroupData'] = collect($data['inspection_data']->unique('shrinkage_group')->whereNotNull('shrinkage_group')->groupBy(['shrinkage_group']))->map(function ($value, $key) use ($data_shrinkage_group, $inspection_data_all) {

                    $data = $value[0];
                    $countAllData = collect($inspection_data_all)->where('shrinkage_group', $key)->count();

                    $data_sg = $data_shrinkage_group[$data->shrinkage_group] ?? '';
                    if ($data_sg != '') {
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . $data_sg->min_length_percentage . ' to ' . $data_sg->max_length_percentage . ' %, ' . 'W= ' . $data_sg->min_width_percentage . ' to ' . $data_sg->max_width_percentage . ' %= ' . $countAllData . ' rl ';
                    } else {
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . '' . ' to ' . '' . ' %, ' . 'W= ' . '' . ' to ' . '' . ' %= ' . $countAllData . ' rl ';
                    }

                    return $value->shrinkage_string;
                });
            } else {
                $data['shrinkageGroupData'] = collect([]);
            }


            if ($data['shrinkageGroupData']->count() > 0) {
                $data['shrinkageGroupData'] = $data['shrinkageGroupData']->sortKeys();
            }

            $color = material_color_by_id();

            $po_list = DB::table('mr_purchase_order')->whereIn('po_id', collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id', 'po_no', 'clr_id')->get();

            collect($po_list)->map(function ($q) use ($color) {
                $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
                return $q;
            })->values()->all();

            $po_list = $po_list->keyBy('po_id');
            $data['invoice_no'] = collect($data['inspection_data'])->first() ? collect($data['inspection_data'])->first()->inv_no : '';
            $data['clr_name'] = collect($data['inspection_data'])->first() ? collect($data['inspection_data'])->first()->aw_clr_name : '';

            $data['gate'] = DB::table('mbm_store_inventory.gate_in')->whereIn('id', $gateIns)->get()->map(function ($x) {
                return collect($x);
            });

            if (count($data['inspection_data']) == 0) {
                throw new UserDisplayableException("No record found!");
            }

            $receiverUnitId = $data['inspection_data'][0]->unit_id;

            $unit_data = unit_by_id()[$receiverUnitId] ?? null;

            $data['gate']->shrinkage_sheet = implode(',', $data['gate']->pluck('shrinkage_sheet')->unique()->map(function ($x) {
                if ($x == '0') {
                    return 'All Cotton & Spandex';
                }

                if ($x == '1') {
                    return 'Bi-stretch';
                }
            })->toArray());

            $data['gate']->packages = implode(', ', $data['gate']->pluck('package')->unique()->toArray());
            $data['gate']->challan_no = implode(', ', $data['gate']->pluck('challan_no')->unique()->toArray());
            // dd($data['gate']->packages, $data['gate']->challan_no);
            $data['gate']->unit_name = $unit_data['hr_unit_name'] ?? null;
            $data['gate']->hr_unit_logo = $unit_data['hr_unit_logo'] ?? null;
            $data['gate']->pkg_uom_name = uom_by_id()[$data['gate']->first()['pkg_uom_id']]->measurement_name ?? null;
            $data['gate']->current_date = date('d-M-y');
            $data['gate']->buyer_name = buyer_by_id()[$data['gate']->first()['mr_buyer_b_id']]->b_shortname ?? null;
            $data['gate']->supplier_name = supplier_by_id()[$data['gate']->first()['mr_supplier_id']]->sup_name ?? null;

            $data['gate']->art_name = $data['inspection_data']->first()->art_name ?? null;
            $data['gate']->color = implode(', ', null_clean_array($data['inspection_data']->pluck('aw_clr_addt_name')->unique()->toArray()));
            $data['exp_type'] = $request->type;

            $funitId     = $request->unit_id;
            $fchallanIds = $request->challan_id ?? [];
            $forderIds   = $request->order_id ?? [];
            $farticleIds = $request->article_id ?? [];
            $fcolorIds   = $request->color_id ?? [];

            $getFunitId = unit_by_id()[$funitId] ?? null;
            $getForderId = !empty($forderIds) ? DB::table('mr_order_entry')->where('order_id', $forderIds[0])->first() : null;
            $getFarticleId = article_by_id()[$farticleIds[0]] ?? null;
            $getFcolorId = material_color_by_id()[$fcolorIds[0]] ?? null;
            
            // Define invalid characters for filenames (cross-platform safe)
            $invalidChars = ['/', '\\', ':', '*', '?', '"', '<', '>', '|'];

            // Sanitize each component individually or the full filename
            $filename = 'Ins_PKG_' . str_replace($invalidChars, '_', $data['gate']->first()['package']) 
                . '_Unit_' . str_replace($invalidChars, '_', $getFunitId['hr_unit_short_name']) 
                . '_Order_' . str_replace($invalidChars, '_', $getForderId->order_code ?? 'n/a') 
                . '_Article_' . str_replace($invalidChars, '_', $getFarticleId->art_name) 
                . '_Color_' . str_replace($invalidChars, '_', $getFcolorId->clr_name);

            // Or sanitize the complete filename at once (recommended)
            $filename = str_replace($invalidChars, '_', $filename); // Add extension if needed


            // dd($filename);

            // $gateInId = collect($request->challan_id)->values()->toArray()[0];
            // $colorId = collect($request->color_id)->values()->toArray()[0];
            // $articleId = collect($request->article_id)->values()->toArray()[0];
            $gateInIds = collect($request->challan_id)->values()->toArray();
            $colorIds = collect($request->color_id)->values()->toArray();
            $articleIds = collect($request->article_id)->values()->toArray();

            $data['additional_info'] = DB::table("mbm_store_inventory.st_inspection_fabric_additional_info")
                ->select('gate_in_id', 'ref_clr_name', 'reference_clr_id', 'reference_clr_code', 'stl_id', 'garments_qty', 'group_qty', 'ex_factory_dt', 'season', 'pc9_or_style', 'wash_detail', 'fabric_content', 'fabric_stretchability', 'fabric_weight', 'measurement_complete_dt')
                ->whereIn('gate_in_id', $gateInIds)
                ->whereIn('reference_clr_id', $colorIds)
                ->whereIn('art_id', $articleIds)
                ->get()->first();

            if (is_null($data['additional_info'])) {
                $data['additional_info'] = (object)[];
                $data['additional_info']->pc9_or_style = implode(', ', null_clean_array($data['inspection_data']->pluck('aw_clr_name')->unique()->toArray()));
            }

            $data['gate']->composition = $compositions;
            $data['gate']->construction = $constructions;

            // dd($data);

            if ($saveStatus) {
                return $data;
            }

            if ($request->type == FabricWashShrinkage::CEIL_SS_REPORT_EXCEL_MAIN) { // CEIL MAIN

                // dd($data);
                $data['inspection_data1'] = $data['inspection_data']->groupBy(['shrinkage_group', 'shade']);

                $data['inspection_data_grouped'] = $data['inspection_data']->groupBy([
                    'shrinkage_group',
                    'package',
                    'stl_no',
                    'order_code',
                    'aw_clr_name',
                    'shade',
                    'inv_width',
                ]);

            
                $data['inspection_data_grouped'] = $data['inspection_data_grouped']->map(function ($packages) {
                    $packages = $packages->map(function ($styles) {
                        $styles = $styles->map(function ($orders) {
                            $orders = $orders->map(function ($colors) {
                                $colors = $colors->map(function ($shades) {
                                    $shade = $shades->map(function ($widths) {
                                        $widths = $widths->map(function ($items) {
                                            return ['rowspan' => $items->count(), 'details' => $items];
                                        });
                                        return [
                                            'rowspan' => $widths->sum('rowspan'),
                                            'details'    => $widths->values(), // keep the collection for Blade loop
                                        ];
                                    });
                                    return [
                                        'rowspan' => $shade->sum('rowspan'),
                                        'details' => $shade->values(),
                                    ];
                                });

                                return [
                                    'rowspan' => $colors->sum('rowspan'),
                                    'details' => $colors->values(),
                                ];
                            });

                            return [
                                'rowspan' => $orders->sum('rowspan'),
                                'details' => $orders->values(),
                            ];
                        });

                        return [
                            'rowspan' => $styles->sum('rowspan'),
                            'details' => $styles->values(),
                        ];
                    });

                    return [
                        'rowspan' => $packages->sum('rowspan'),
                        'details' => $packages->values(),
                    ];
                });
                // return $data['inspection_data'];

                $filename .= '.xlsx';

                return Excel::download(new ExportFabricInspectionCutMultiNew($data), $filename);
            }
            if ($request->type == FabricWashShrinkage::MBM_SS_REPROT_EXCEL) { // MBM MAIN
                $filename .= '.xlsx';

                return Excel::download(new ExportFabricInspectionMultiNew($data,  $request->with_use_n_use_balance), $filename);
            }
            if ($request->type == FabricWashShrinkage::MBM_SS_REPORT_PDF) {
                $filename .= '.pdf';
                $export = $data;
                $export['pivot_data'] = $data['inspection_data']->groupBy(['shrinkage_group', 'shade', 'act_width']);

                $pdf = PDF::loadView('store_inventory.inspection.fabric.fabric_inspection_export_type_two_pdf_grp_new', compact('export'));

                return $pdf->stream($filename);
            }

            $filename .= '.xlsx';

            return Excel::download(new ExportFabricInspectionNew($data), $filename);
        } catch (Exception $e) {
            unset($data);

            $data['status'] = 'error';
            $data['message'] = $e->getMessage();

            return abort(403, $e->getMessage());
        }
    }

    private function _dispatchEmail(Request $request, $saveStatus = false, $checkedRolls = [])
    {
        $data['type'] = 'error';
        try {
            $gateIns = $request->challan_id;
            $clrIds = $request->color_id;
            $articles = $request->article_id;
            $unit = $request->unit_id;

            $referenceClrIds = $clrIds;

            $query = DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')
                ->select(
                    'fcr.*',
                    DB::raw("COALESCE(fcr.order_id, fcr.gi_order_id) as order_id"),
                    DB::raw("COALESCE((CASE WHEN fcr.stl_id = '0' THEN NULL ELSE fcr.stl_id END),fcr.stl_id) as stl_id"),
                    'im.imp_code',
                    'im.inv_no',
                    'g.inv_no',
                    's.sup_name',
                    'b.b_name',
                    'g.package',
                    'st.stl_no',
                    'g.challan_no',
                    'clr.clr_name',
                    'fcr.aw_clr_name',
                    'fcr.aw_clr_id',
                    'fcr.gi_id',
                    'art.composition',
                    'art.art_name',
                    'g.shrinkage_sheet',
                    'g.mr_buyer_b_id',
                    DB::raw("COALESCE(b.name, '-') as bin_name")
                )
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'fcr.gi_id', 'g.id')
                ->leftJoin("mbm_store_inventory.st_bin as b", "b.id", "fcr.bin_id")
                ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
                ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_material_color AS clr', 'fcr.aw_clr_id', 'clr.clr_id')
                ->leftJoin('mr_article AS art', 'fcr.art_id', 'art.id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'fcr.order_id')
                ->leftJoin('mr_style AS st', 'o.mr_style_stl_id', 'st.stl_id')
                ->where('fcr.unit_id', $request->unit_id)
                ->whereIn('fcr.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE]);

            if (!isset($request->rolls) && (!is_null($referenceClrIds) && count($referenceClrIds) > 0)) {
                $query = $query->whereIn('fcr.aw_clr_id', $referenceClrIds);
            }

            if (isset($request->rolls)) {
                $query = $query->whereIn('fcr.roll_no', $request->rolls);
            }

            if (count($gateIns) > 0) {
                $query = $query->whereIn('g.id', $gateIns);
            }

            if (!isset($request->rolls) && (!is_null($articles) && count($articles) > 0)) {
                $query = $query->whereIn('fcr.art_id', $articles);
            }

            if (isset($request->order_id)) {
                $query = $query->whereIn('fcr.order_id', $request->order_id);
            }

            $data['inspection_data'] = $query->orderBy('shrinkage_group', 'asc')
                                            ->orderBy('shade', 'asc')
                                            ->get();

            if (count(null_clean_array($data['inspection_data']->pluck('wash_type')->unique()->toArray())) > 1) {
                throw new UserDisplayableException('This shrinkage sheet contains multiple Shrinkage Sheet data. It is allowed only either all cotton or bi stretch. Please save on one type and try again. Thank you!');
            }

            if ($request->has('with_use_n_use_balance') && $request->with_use_n_use_balance === 'true') {
                $rolls = $data['inspection_data']->pluck('roll_no')->unique()->toArray();
                $laySheetRolls = DB::table('mbm_production.laysheet_rolls')
                    ->select('used_qty', 'remaining_qty', 'roll_no')
                    ->whereIn('roll_no', $rolls)->get()->keyBy('roll_no');

                $data['inspection_data'] = $data['inspection_data']->map(function($d) use ($laySheetRolls) {
                    $d->used = isset($laySheetRolls[$d->roll_no]) ? $laySheetRolls[$d->roll_no]->used_qty : 0;
                    $d->use_balance = isset($laySheetRolls[$d->roll_no]) ? $laySheetRolls[$d->roll_no]->remaining_qty : 0;

                    return $d;
                });
            }

            $orderIds = null_clean_array($data['inspection_data']->pluck('order_id')->unique()->toArray());

            $orders = [];
            if (count($orderIds) > 0) {
                $orders = DB::table("mr_order_entry as o")
                    ->select('o.order_id', 'o.order_code', 'o.unit_id', 'o.order_month', 'o.order_year', DB::raw("DATE_FORMAT(o.order_delivery_date, '%d-%m-%y') as ex_factory_date"), 'o.order_qty', DB::raw("DATE_FORMAT(o.pcd, '%d-%m-%y') as pcd"), 's.stl_no')
                    ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                    ->whereIn('o.order_id', $orderIds)
                    ->get()->keyBy('order_id')->toArray();
            }

            $data['inspection_data'] = $data['inspection_data']->map(function ($_data) use ($orders) {
                $key = $_data->order_id;

                $_data->order_code = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_code : null;
                $_data->stl_no = !is_null($key) && isset($orders[$key]) ? $orders[$key]->stl_no : $_data->stl_no;

                return $_data;
            });
            $artIds = null_clean_array($data['inspection_data']->pluck('art_id')->unique()->toArray());
            $constructions = '';
            $compositions = '';
            if (count($artIds) > 0) {
                $articles = DB::table("mr_article")->select('construction', 'composition')->whereIn('id', $artIds)->get();
                $constructions = implode(', ', $articles->pluck('construction')->unique()->toArray());
                $compositions = implode(', ', $articles->pluck('composition')->unique()->toArray());
            }

            $data['orders'] = implode(', ', array_unique($data['inspection_data']->pluck('order_code')->toArray()));

            $color = material_color_by_id();

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $data['inspection_data']->pluck('id'))->get();

            $maxCreatedAt = $st_inspection_fabric_child->max('created_at');

            // Format the date
            $data['measurement_date'] = Carbon::parse($maxCreatedAt)->format('d F, Y');
            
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

                return $q;
            });

            $no_of_wash = 0;
            $data['inspection_data']->map(function ($data) use (&$no_of_wash) {
                if ($data->wash_data->count() > $no_of_wash) {
                    $no_of_wash = $data->wash_data->count();
                }
            });

            $shrinkage_sheet = null;
            $buyer_id = null;
            if (isset($data['inspection_data'][0])) {
                $shrinkage_sheet = $data['inspection_data'][0]->wash_type;
                $buyer_id = $data['inspection_data'][0]->mr_buyer_b_id;
            }

            $shrinkage_group_id =  collect($data['inspection_data'])->unique('shrinkage_group')->whereNotNull('shrinkage_group')->pluck('shrinkage_group');

            if (count($shrinkage_group_id) > 0) {
                $data_shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group')
                    ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if ($no_of_wash == 1) {
                    $data_shrinkage_group->where('stage', 'one');
                } else {
                    $data_shrinkage_group->where('stage', 'many');
                }

                if (in_array($buyer_id, ['68', '44']) && $shrinkage_sheet == '1') {
                    $data_shrinkage_group->where('buyer_id', $buyer_id);
                } else {
                    $data_shrinkage_group->where('buyer_id', 0);
                }
                $data_shrinkage_group = $data_shrinkage_group->orderBy('group', 'ASC')->get()->keyBy('group');

                $inspection_data_all = $data['inspection_data'];

                $data['shrinkageGroupData'] = collect($data['inspection_data']->unique('shrinkage_group')->whereNotNull('shrinkage_group')->groupBy(['shrinkage_group']))->map(function ($value, $key) use ($data_shrinkage_group, $inspection_data_all) {

                    $data = $value[0];
                    $countAllData = collect($inspection_data_all)->where('shrinkage_group', $key)->count();

                    $data_sg = $data_shrinkage_group[$data->shrinkage_group] ?? '';
                    if ($data_sg != '') {
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . $data_sg->min_length_percentage . ' to ' . $data_sg->max_length_percentage . ' %, ' . 'W= ' . $data_sg->min_width_percentage . ' to ' . $data_sg->max_width_percentage . ' %= ' . $countAllData . ' rl ';
                    } else {
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . '' . ' to ' . '' . ' %, ' . 'W= ' . '' . ' to ' . '' . ' %= ' . $countAllData . ' rl ';
                    }

                    return $value->shrinkage_string;
                });
            } else {
                $data['shrinkageGroupData'] = collect([]);
            }


            if ($data['shrinkageGroupData']->count() > 0) {
                $data['shrinkageGroupData'] = $data['shrinkageGroupData']->sortKeys();
            }

            $color = material_color_by_id();

            $po_list = DB::table('mr_purchase_order')->whereIn('po_id', collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id', 'po_no', 'clr_id')->get();

            collect($po_list)->map(function ($q) use ($color) {
                $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
                return $q;
            })->values()->all();

            $po_list = $po_list->keyBy('po_id');
            $data['invoice_no'] = collect($data['inspection_data'])->first() ? collect($data['inspection_data'])->first()->inv_no : '';
            $data['clr_name'] = collect($data['inspection_data'])->first() ? collect($data['inspection_data'])->first()->aw_clr_name : '';

            $data['gate'] = DB::table('mbm_store_inventory.gate_in')->whereIn('id', $gateIns)->get()->map(function ($x) {
                return collect($x);
            });

            if (count($data['inspection_data']) == 0) {
                throw new UserDisplayableException("No record found!");
            }

            $receiverUnitId = $data['inspection_data'][0]->unit_id;

            $unit_data = unit_by_id()[$receiverUnitId] ?? null;

            $data['gate']->shrinkage_sheet = implode(',', $data['gate']->pluck('shrinkage_sheet')->unique()->map(function ($x) {
                if ($x == '0') {
                    return 'All Cotton & Spandex';
                }

                if ($x == '1') {
                    return 'Bi-stretch';
                }
            })->toArray());

            $data['gate']->packages = implode(', ', $data['gate']->pluck('package')->unique()->toArray());
            $data['gate']->challan_no = implode(', ', $data['gate']->pluck('challan_no')->unique()->toArray());
            // dd($data['gate']->packages, $data['gate']->challan_no);
            $data['gate']->unit_name = $unit_data['hr_unit_name'] ?? null;
            $data['gate']->hr_unit_logo = $unit_data['hr_unit_logo'] ?? null;
            $data['gate']->pkg_uom_name = uom_by_id()[$data['gate']->first()['pkg_uom_id']]->measurement_name ?? null;
            $data['gate']->current_date = date('d-M-y');
            $data['gate']->buyer_name = buyer_by_id()[$data['gate']->first()['mr_buyer_b_id']]->b_shortname ?? null;
            $data['gate']->supplier_name = supplier_by_id()[$data['gate']->first()['mr_supplier_id']]->sup_name ?? null;

            $data['gate']->art_name = $data['inspection_data']->first()->art_name ?? null;
            $data['gate']->color = implode(', ', null_clean_array($data['inspection_data']->pluck('aw_clr_addt_name')->unique()->toArray()));
            $data['exp_type'] = $request->type;

            $gateInIds = collect($request->challan_id)->values()->toArray();
            $colorIds = collect($request->color_id)->values()->toArray();
            $articleIds = collect($request->article_id)->values()->toArray();

            $data['additional_info'] = DB::table("mbm_store_inventory.st_inspection_fabric_additional_info")
                ->select('gate_in_id', 'ref_clr_name', 'reference_clr_id', 'reference_clr_code', 'stl_id', 'garments_qty', 'group_qty', 'ex_factory_dt', 'season', 'pc9_or_style', 'wash_detail', 'fabric_content', 'fabric_stretchability', 'fabric_weight', 'measurement_complete_dt')
                ->whereIn('gate_in_id', $gateInIds)
                ->whereIn('reference_clr_id', $colorIds)
                ->whereIn('art_id', $articleIds)
                ->get()->first();

            if (is_null($data['additional_info'])) {
                $data['additional_info'] = (object)[];
                $data['additional_info']->pc9_or_style = implode(', ', null_clean_array($data['inspection_data']->pluck('aw_clr_name')->unique()->toArray()));
            }

            $data['gate']->composition = $compositions;
            $data['gate']->construction = $constructions;

            if ($saveStatus) {
                return $data;
            }

            if ($request->type == FabricWashShrinkage::CEIL_SS_REPORT_EXCEL_MAIN) { // CEIL MAIN
                $data['inspection_data1'] = $data['inspection_data']->groupBy(['shrinkage_group', 'shade']);

                $data['inspection_data_grouped'] = $data['inspection_data']->groupBy([
                    'shrinkage_group',
                    'package',
                    'stl_no',
                    'order_code',
                    'aw_clr_name',
                    'shade',
                    'inv_width',
                ]);

                $data['inspection_data_grouped'] = $data['inspection_data_grouped']->map(function ($packages) {
                    $packages = $packages->map(function ($styles) {
                        $styles = $styles->map(function ($orders) {
                            $orders = $orders->map(function ($colors) {
                                $colors = $colors->map(function ($shades) {
                                    $shade = $shades->map(function ($widths) {
                                        $widths = $widths->map(function ($items) {
                                            return ['rowspan' => $items->count(), 'details' => $items];
                                        });
                                        return [
                                            'rowspan' => $widths->sum('rowspan'),
                                            'details'    => $widths->values(), // keep the collection for Blade loop
                                        ];
                                    });
                                    return [
                                        'rowspan' => $shade->sum('rowspan'),
                                        'details' => $shade->values(),
                                    ];
                                });

                                return [
                                    'rowspan' => $colors->sum('rowspan'),
                                    'details' => $colors->values(),
                                ];
                            });

                            return [
                                'rowspan' => $orders->sum('rowspan'),
                                'details' => $orders->values(),
                            ];
                        });

                        return [
                            'rowspan' => $styles->sum('rowspan'),
                            'details' => $styles->values(),
                        ];
                    });

                    return [
                        'rowspan' => $packages->sum('rowspan'),
                        'details' => $packages->values(),
                    ];
                });

                $dispatchId = DB::table("mbm_store_inventory.shade_shrinkage_email_dispatch")->insertGetId([
                    'unit_id' => $request->unit_id,
                    'gi_id' => $data['inspection_data']->first()->gi_id,
                    'order_id' => $data['inspection_data']->first()->order_id,
                    'clr_id' => $data['inspection_data']->first()->aw_clr_id,
                    'art_id' => $data['inspection_data']->first()->art_id,
                    'dispatch_by' => auth()->user()->id,
                    'dispatch_at' => Carbon::now(),
                    'status' => 1
                ]);

                $buyer = $data['gate']->buyer_name;
                $order = $data['orders'];
                $brand = DB::table("mr_order_entry as o")
                            ->select("br.br_name")
                            ->leftJoin("mr_brand as br", "br.br_id", "o.mr_brand_br_id")
                            ->where('o.order_code', $order)
                            ->first();
                $brand = $brand->br_name ?? null;
                $styles = $data['inspection_data']->pluck('stl_no')->unique()->sort()->implode(', ');
                $color = $data['clr_name'];
                $supplier = $data['gate']->supplier_name;
                $package = $data['gate']->packages;
                $rollCount = $data['inspection_data']->count();
                $subject = "Shade and shrinkage report for Buyer: $buyer ($brand), Style: $styles, Color: $color, Fabric Supplier: $supplier. Consignment: $package, Roll: $rollCount";

                $filename = "$subject.xlsx";

                $excelData = Excel::raw(new ExportFabricInspectionCutMultiNew($data), ExcelFormat::XLSX);

                // $tos = ["sabbir.ahmed@mbm.group", "major.sabbir@gmail.com"];
                // $tos = ["marker@cuttingedgebd.com", "shohel.rana@cuttingedgebd.com", "saiful.islam@cuttingedgebd.com", "neloy.mohanta@cuttingedgebd.com", "moyaj.siddique@cuttingedgebd.com"];
                // $tos = ["marker@cuttingedgebd.com", "Shohel.Rana@cuttingedgebd.com", "saiful.islam@cuttingedgebd.com", "neloy.mohanta@cuttingedgebd.com", "Moyaj.Siddique@cuttingedgebd.com"];
                $tos = [
                    "marker@cuttingedgebd.com",
                    "shohel.Rana@cuttingedgebd.com",
                    "saiful.islam@cuttingedgebd.com",
                    "neloy.mohanta@cuttingedgebd.com",
                    "moyaj.Siddique@cuttingedgebd.com"
                ];
                // $ccs = ["ariful.islam@cuttingedgebd.com","gazi.kamruzzaman@cuttingedgebd.com","sium@cuttingedgebd.com","sukkur.mia@cuttingedgebd.com","hasnat.rana@cuttingedgebd.com","rana@cuttingedgebd.com","cutting.section@cuttingedgebd.com","firoz.kabir@cuttingedgebd.com","ashraf@cuttingedgebd.com","store@cuttingedgebd.com","store.inventory@cuttingedgebd.com","mahfuzur.rahman@cuttingedgebd.com","pre-production@cuttingedgebd.com","cad4.ceil@cuttingedgebd.com","cad2.ceil@cuttingedgebd.com","cad1.ceil@cuttingedgebd.com","cad3.ceil@cuttingedgebd.com","mis@mbm.group","rafez@cuttingedgebd.com","homayun.kabir@fcltdbd.com","shafikul.islam@cuttingedgebd.com","sample@cuttingedgebd.com","montagar_cad@cuttingedgebd.com","salam.cutting@cuttingedgebd.com","manik.hossain@cuttingedgebd.com","babul.store@cuttingedgebd.com","tibro.sarker@mbm.group","monir.hossain@cuttingedgebd.com","dipok.mondal@cuttingedgebd.com","store.import@cuttingedgebd.com","bayzid.hossain@fcltdbd.com","tushar.sarker@fcltdbd.com","shohel.rana@mbm.group","gpq.inditex@cuttingedgebd.com","ceil.store@cuttingedgebd.com"];
                // $ccs = ["ariful.islam@cuttingedgebd.com", "gazi.kamruzzaman@cuttingedgebd.com", "sium@cuttingedgebd.com", "sukkur.mia@cuttingedgebd.com", "hasnat.rana@cuttingedgebd.com", "rana@cuttingedgebd.com", "cutting.section@cuttingedgebd.com", "firoz.kabir@cuttingedgebd.com", "ashraf@cuttingedgebd.com", "store@cuttingedgebd.com", "store.inventory@cuttingedgebd.com", "mahfuzur.rahman@cuttingedgebd.com", "Pre-production@cuttingedgebd.com", "cad4.ceil@cuttingedgebd.com", "cad2.ceil@cuttingedgebd.com", "cad1.ceil@cuttingedgebd.com", "cad3.ceil@cuttingedgebd.com", "mis@mbm.group", "rafez@cuttingedgebd.com", "homayun.kabir@fcltdbd.com", "shafikul.islam@cuttingedgebd.com", "cad4.ceil@cuttingedgebd.com", "cad1.ceil@cuttingedgebd.com", "cad2.ceil@cuttingedgebd.com", "ashraf@cuttingedgebd.com", "sample@cuttingedgebd.com", "montagar_cad@cuttingedgebd.com", "salam.cutting@cuttingedgebd.com", "manik.hossain@cuttingedgebd.com", "babul.store@cuttingedgebd.com", "tibro.sarker@mbm.group", "monir.hossain@cuttingedgebd.com", "dipok.mondal@cuttingedgebd.com", "babul.store@cuttingedgebd.com", "store.import@cuttingedgebd.com", "bayzid.hossain@fcltdbd.com", "tushar.sarker@fcltdbd.com", "shohel.rana@mbm.group", "ceil.store@cuttingedgebd.com", "gpq.inditex@cuttingedgebd.com", "gpq.stv@cuttingedgebd.com", "rocky.rokibul@cuttingedgebd.com", "ahmed.merch@cuttingedgebd.com", "kaishar@mbmdhaka.com", "mostakim@cuttingedgebd.com", "mustafiz.merch@mbmdhaka.com", "mahbubur.rahman@mbm.group", "salam.cutting@cuttingedgebd.com", "ranzu.rahman@cuttingedgebd.com", "saikat.shah@cuttingedgebd.com", "alamin.mia@cuttingedgebd.com", "arif.lqmp@cuttingedgebd.com", "nqa.levis@cuttingedgebd.com", "salahuddin@mbmdhaka.com", "islam.mamun@mbmdhaka.com", "arafat@mbmdhaka.com", "sadaf.merch@cuttingedgebd.com", "mahamud.mia@mbmdhaka.com", "bashudeb.kundu@cuttingedgebd.com", "robiul@cuttingedgebd.com", "shibly.shadique@cuttingedgebd.com", "kaishar@mbmdhaka.com", "pallab.mallick@cuttingedgebd.com", "abir.basak@cuttingedgebd.com", "suraya.akter@cuttingedgebd.com", "noby.iftakhar@mbmdhaka.com", "mehedi.hassan@cuttingedgebd.com", "al.amin@cuttingedgebd.com", "Shahariyar.Shuvo@mbm.group", "gpq.gstar@cuttingedgebd.com", "disha@mbmdhaka.com", "yeasin.prodhan@cuttingedgebd.com", "mahbubur.rahman@mbm.group", "jcp_gpq@cuttingedgebd.com", "zakaria.saikat@cuttingedgebd.com", "Sabbir.Alam@cuttingedgebd.com", "rony.merch@cuttingedgebd.com", "gpq_1@cuttingedgebd.com", "gpq.ovs@cuttingedgebd.com", "arif.lqmp@cuttingedgebd.com", "nqa.levis@cuttingedgebd.com"];
                $ccs = [
                    "ariful.islam@cuttingedgebd.com",
                    "gazi.kamruzzaman@cuttingedgebd.com",
                    "sium@cuttingedgebd.com",
                    "sukkur.mia@cuttingedgebd.com",
                    "hasnat.rana@cuttingedgebd.com",
                    "rana@cuttingedgebd.com",
                    "cutting.section@cuttingedgebd.com",
                    "firoz.kabir@cuttingedgebd.com",
                    "ashraf@cuttingedgebd.com",
                    "store@cuttingedgebd.com",
                    "store.inventory@cuttingedgebd.com",
                    "mahfuzur.rahman@cuttingedgebd.com",
                    "Pre-production@cuttingedgebd.com",
                    "cad4.ceil@cuttingedgebd.com",
                    "cad2.ceil@cuttingedgebd.com",
                    "cad1.ceil@cuttingedgebd.com",
                    "cad3.ceil@cuttingedgebd.com",
                    "mis@mbm.group",
                    "rafez@cuttingedgebd.com",
                    "homayun.kabir@fcltdbd.com",
                    "shafikul.islam@cuttingedgebd.com",
                    "cad4.ceil@cuttingedgebd.com",
                    "cad1.ceil@cuttingedgebd.com",
                    "cad2.ceil@cuttingedgebd.com",
                    "ashraf@cuttingedgebd.com",
                    "sample@cuttingedgebd.com",
                    "montagar_cad@cuttingedgebd.com",
                    "salam.cutting@cuttingedgebd.com",
                    "manik.hossain@cuttingedgebd.com",
                    "babul.store@cuttingedgebd.com",
                    "tibro.sarker@mbm.group",
                    "monir.hossain@cuttingedgebd.com",
                    "dipok.mondal@cuttingedgebd.com",
                    "babul.store@cuttingedgebd.com",
                    "store.import@cuttingedgebd.com",
                    "bayzid.hossain@fcltdbd.com",
                    "tushar.sarker@fcltdbd.com",
                    "shohel.rana@mbm.group",
                    "ceil.store@cuttingedgebd.com",
                    "gpq.inditex@cuttingedgebd.com",
                    "gpq.stv@cuttingedgebd.com",
                    "rocky.rokibul@cuttingedgebd.com",
                    "ahmed.merch@cuttingedgebd.com",
                    "kaishar@mbmdhaka.com",
                    "mostakim@cuttingedgebd.com",
                    "mustafiz.merch@mbmdhaka.com",
                    "mahbubur.rahman@mbm.group",
                    "salam.cutting@cuttingedgebd.com",
                    "ranzu.rahman@cuttingedgebd.com",
                    "saikat.shah@cuttingedgebd.com",
                    "alamin.mia@cuttingedgebd.com",
                    // "arif.lqmp@cuttingedgebd.com",
                    // "nqa.levis@cuttingedgebd.com",
                    "salahuddin@mbmdhaka.com",
                    "islam.mamun@mbmdhaka.com",
                    "arafat@mbmdhaka.com",
                    "sadaf.merch@cuttingedgebd.com",
                    "mahamud.mia@mbmdhaka.com",
                    "bashudeb.kundu@cuttingedgebd.com",
                    "robiul@cuttingedgebd.com",
                    "shibly.shadique@cuttingedgebd.com",
                    "kaishar@mbmdhaka.com",
                    "pallab.mallick@cuttingedgebd.com",
                    "abir.basak@cuttingedgebd.com",
                    "suraya.akter@cuttingedgebd.com",
                    "noby.iftakhar@mbmdhaka.com",
                    "mehedi.hassan@cuttingedgebd.com",
                    "al.amin@cuttingedgebd.com",
                    "Shahariyar.Shuvo@mbm.group",
                    "gpq.gstar@cuttingedgebd.com",
                    "disha@mbmdhaka.com",
                    "yeasin.prodhan@cuttingedgebd.com",
                    "mahbubur.rahman@mbm.group",
                    "jcp_gpq@cuttingedgebd.com",
                    "zakaria.saikat@cuttingedgebd.com",
                    "Sabbir.Alam@cuttingedgebd.com",
                    "rony.merch@cuttingedgebd.com",
                    "gpq_1@cuttingedgebd.com",
                    "gpq.ovs@cuttingedgebd.com",
                    "arif.lqmp@cuttingedgebd.com",
                    "nqa.levis@cuttingedgebd.com"
                ];
                try {
                    Mail::to($tos)                // Multiple emails in To:
                        ->cc($ccs)
                        // ->bcc(["sabbir.ahmed@mbm.group"])
                        ->send(new ShadeShrinkageReportMail($excelData, $filename, $subject, $data));

                    DB::table("mbm_store_inventory.shade_shrinkage_email_dispatch")->where('id', $dispatchId)->update(['status' => 2]);
                } catch (Exception $exception) {
                    DB::table("mbm_store_inventory.shade_shrinkage_email_dispatch")->where('id', $dispatchId)->update(['status' => 3]);

                    return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
                }
                
                return response()->json(['status' => 'success', 'message' => 'Email has been dispatched!'], 200);
            }
        } catch (Exception $e) {
            unset($data);

            $data['status'] = 'error';
            $data['message'] = $e->getMessage();

            return abort(403, $e->getMessage());
        }
    }

    /**
     * Return the bin roll from given array
     *
     * @param array $rolls
     * @return array
     */
    private function _rollExistsInInventory(Array $rolls)
    {
        return DB::table("mbm_store_inventory.st_inventory")->select('roll')->whereIn('roll', $rolls)->get()->pluck('roll')->toArray();
    }

    public function saveShadeShrinkage(Request $request, $response = 'http')
    {
        // dd($request->shrinkage_color);
        // dd($request->inspection_data[0]);
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            $fabricColorRolls = $request->inspection_data;
            // dd($fabricColorRolls);
            // update gate in shrinkage sheet
            $rolls = collect($fabricColorRolls)->pluck('roll_no')->unique()->toArray();
     
            $initialData = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                                ->select('i.*', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id) as order_id"), 'f.aw_clr_id', 'f.art_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id')
                                ->leftJoin('mbm_store_inventory.st_inventory as i', 'f.roll_no', 'i.roll')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id)"))
                                ->whereIn('f.roll_no', $rolls)
                                ->get();

            $alreadyBinnedRolls = $this->_rollExistsInInventory($rolls);
            // dd($alreadyBinnedRolls);
            if (auth()->user()->canAny([
                'Shade Shrinkage On Bin Roll [If Blank]',
                'Shade Shrinkage On Bin Roll',
            ])) {
                $alreadyBinnedRolls = [];
            }
            if (count($fabricColorRolls) == count($alreadyBinnedRolls)) {
                throw new UserDisplayableException("All the rolls in this shade shrinkage batch you are trying to update/ create has already been in the inventory.");
            }

            $rolls = array_values(array_diff($rolls, $alreadyBinnedRolls));
            // $giIds = DB::table('mbm_store_inventory.fabric_color_rolls')->select('gi_id')->whereIn('roll_no', $rolls)->get()->pluck('gi_id')->unique()->toArray();
            // dd($giIds);

            $initialGateIn = DB::table("mbm_store_inventory.gate_in as g")
                ->select("g.*")
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as r', 'r.gi_id', 'g.id')
                ->whereIn('roll_no', $rolls)->get()->keyBy("id");

            $gateIns = DB::table("mbm_store_inventory.gate_in as g")
                ->select('g.id', 'g.challan_no', 'g.shrinkage_sheet')
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as r', 'r.gi_id', 'g.id')
                ->whereIn('roll_no', $rolls)->get();

            // $gateIns->map(function ($gateIn) use ($request) {
            // if ($gateIn->shrinkage_sheet != $request->shrinkage_sheet) {
            //         $anyRollBin = DB::table("mbm_store_inventory.fabric_color_rolls as f")
            //             ->leftJoin("mbm_store_inventory.st_inventory as s", "s.roll", "f.roll_no")
            //             ->where('f.gi_id', $gateIn->id)
            //             ->whereNotNull('s.roll')->exists();

            //         if ($anyRollBin) {
            //             throw new UserDisplayableException("You can not save this operation with another shrinkage sheet, some of the rolls are already been approved with other sheet.");
            //         }
            //     }
            // });

            // DB::table("mbm_store_inventory.gate_in as g")
            //     ->leftJoin('mbm_store_inventory.fabric_color_rolls as r', 'r.gi_id', 'g.id')
            //     ->whereIn('roll_no', $rolls)
            //     ->update([
            //         'shrinkage_sheet' => $request->shrinkage_sheet
            //     ]);

            $mutateGateIn = DB::table("mbm_store_inventory.gate_in as g")
                ->select("g.*")
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as r', 'r.gi_id', 'g.id')
                ->whereIn('roll_no', $rolls)->get()->keyBy("id");

            TableActivityLog::createLog($operationId, GateIn::class, 'Gate In', 'Roll', $mutateGateIn, $initialGateIn, 'id', ['description' => 'Update wash type']);

            $initialRolls = DB::table("mbm_store_inventory.fabric_color_rolls")
                ->select("*")
                ->whereIn('roll_no', $rolls)
                ->get()
                ->keyBy('id');

            $colors = material_color_by_id();
            // dd($colors);
            // update fabric color rolls

            $fcrIds = collect($request->inspection_data)->pluck('id')->unique()->toArray();

            // INITIAL WASH DATA
            $initialWashData = DB::table("mbm_store_inventory.fabric_wash_shrinkages")->select("*")->whereIn('fcr_id', $fcrIds)->get()->keyBy('id');

            if (intval(collect($request->inspection_data)->first()['unit_id']) == 2) {
                DB::table("mbm_store_inventory.fabric_wash_shrinkages")->whereIn('fcr_id', $fcrIds)->where('serial' , '>', 0)->delete();
            }

            $colorFromCache = material_color_by_id();
            if (isset($colorFromCache[$request->shrinkage_color])) {
                $colorId = $colorFromCache[$request->shrinkage_color];
            } else {
                $colorId = null; // or handle fallback
            }

            $ordIds = collect($request->inspection_data)->pluck('order_id')->unique()->toArray();
            $stQuery = StStocks::whereIn('order_id', $ordIds)
            ->select('id', 'qty', 'receive_qty', 'garment_qty', 'order_qty', DB::raw("CONCAT(unit_id, '-', bom_id) as unit_bom_id"), 'bom_id', DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"), DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(unit_id, '-', order_id), '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as unit_item_clr"))
            //->whereIn('item_id', $itemIds)
            ->get();

            $stItemClr = $stQuery->groupBy('unit_item_clr', true);
            // dd($initialStocks);
            $stockInsert = [];
            $stockUpdate = [];
            // dd(->where('roll_no','2410009967'));
            foreach ($request->inspection_data as $data) {

                $roll = DB::table('mbm_store_inventory.fabric_color_rolls')->where('roll_no', $data['roll_no'])->first();

                $clrCode = $roll->aw_clr_code;
                if ($roll->aw_clr_id != $data['aw_clr_id']) {
                    $clrCode = DB::table('mbm_store_inventory.fabric_color_rolls')->where('roll_no', $data['roll_no'])->max('aw_clr_code') + 1;
                }

                if (!empty($colorId) && $data['checked'] === true && $roll) {
                    $preGroupKey = $roll->unit_id . '-' . $roll->order_id . '-' . $roll->item_id . '-' . $roll->aw_clr_id . '-' . $roll->art_id;
                    $groupKey = $roll->unit_id . '-' . $roll->order_id . '-' . $roll->item_id . '-' . $colorId->clr_id . '-' . $roll->art_id;
                    $aw_clr_id = $colorId->clr_id;
                    $aw_clr_name = $colorId->clr_name;
                    $aw_clr_addt_name = $colorId->clr_addt_name;
                    $aw_clr_code = $colorId->clr_code;
                    DB::table('mbm_store_inventory.st_inventory')->where('roll', $data['roll_no'])->update([
                        'clr_id' => $aw_clr_id,
                    ]);
                    $inventory = DB::table('mbm_store_inventory.st_inventory')->where('roll', $data['roll_no'])->first();
                    $oldStock = isset($stItemClr[$preGroupKey]) ? $stItemClr[$preGroupKey]->first() : null;
                    if ($oldStock && $inventory->remaining_qty > 0) { //update olde stock
                        if($inventory->roll_stage == 1){
                            $updateQty = max(0, $oldStock->qty - $inventory->remaining_qty);
                            $updateStock = 0;
                            $leftover_qty = 0;
                        }else if($inventory->roll_stage == 2){
                            $updateQty = 0;
                            $updateStock =  max(0, $oldStock->stock - $inventory->remaining_qty);
                            $leftover_qty = 0;
                        }else if($inventory->roll_stage == 3){
                            $updateQty = 0;
                            $updateStock = 0;
                            $leftover_qty = max(0, $oldStock->leftover_qty - $inventory->remaining_qty);
                        }

                        DB::table('mbm_store_inventory.st_stocks')
                            ->where('id', $oldStock->id)
                            ->update(['stock' => $updateStock,'qty' => $updateQty, 'leftover_qty' => $leftover_qty]);
                    }

                    $newstock =  isset($stItemClr[$groupKey]) ? $stItemClr[$groupKey]->first() : null;
                    if ($newstock) { //update New stock
                        if($inventory->roll_stage == 1){
                            $updateQty = max(0, $newstock->qty + $inventory->remaining_qty);
                            $updateStock = 0;
                            $leftover_qty = 0;
                        }else if($inventory->roll_stage == 2){
                            $updateQty = 0;
                            $updateStock =  max(0, $newstock->stock + $inventory->remaining_qty);
                            $leftover_qty = 0;
                        }else if($inventory->roll_stage == 3){
                            $updateQty = 0;
                            $updateStock = 0;
                            $leftover_qty = max(0, $newstock->leftover_qty + $inventory->remaining_qty);
                        }
                        DB::table('mbm_store_inventory.st_stocks')
                            ->where('id', $newstock->id)
                            ->update(['stock' => $updateStock,'qty' => $updateQty, 'leftover_qty' => $leftover_qty]);
                    }else{
                        if (!empty($inventory && $inventory->remaining_qty > 0)) {  // st_stocks insert or update
                            if($inventory->roll_stage == 1){
                                $stock = 0;
                                $qty = $inventory->remaining_qty ?? 0;
                                $leftover_qty = 0;
                            }else if($inventory->roll_stage == 2){
                                $stock = $inventory->remaining_qty ?? 0;
                                $qty = 0;
                                $leftover_qty = 0;
                            }else if($inventory->roll_stage == 3){
                                $leftover_qty = $inventory->remaining_qty ?? 0;
                                $qty = 0;
                                $stock = 0;
                            }
                            $st = [
                                'order_id'        => $data['order_id'],
                                'item_id'         => $roll->item_id,
                                'qty'             => $qty,
                                'leftover_qty'    => $leftover_qty,
                                'clr_id'          => $aw_clr_id,
                                'art_id'          => $data['art_id'] ?? null,
                                'garment_qty'     => $data['garment_qty'] ?? 0,
                                'pi_consumption'  => $data['pi_consumption'] ?? '',
                                'uom_id'          => $data['uom_id'] ?? '',
                                'item_type'       => 1,
                                'acc_type'        => '',
                                'bin_id'          => $data['bin_id'] ?? '',
                                'unit_id'         => $data['unit_id'],
                                'created_by'      => auth()->id(),
                                'receive_qty'     => $data['inv_yds'] ?? 0,
                                'issued_qty'      => 0,
                                'order_qty'       => $data['order_qty'],
                                'bom_id'          => $data['bom_id'] ?? '',
                                'stock'           => $stock,
                            ];
                            DB::table('mbm_store_inventory.st_stocks')->insert($st);
                        }
                    }

                }else{   //st_stocks insert or Update
                    $aw_clr_id = $data['aw_clr_id'];
                    $aw_clr_name = isset($colors[$data['aw_clr_id']]) ? $colors[$data['aw_clr_id']]->clr_name : '';
                    $aw_clr_addt_name = isset($colors[$data['aw_clr_id']]) ? $colors[$data['aw_clr_id']]->clr_addt_name : '';
                    $aw_clr_code = $clrCode;
                }

                // dd($clrCode);
                DB::table('mbm_store_inventory.fabric_color_rolls')->where('roll_no', $data['roll_no'])->update([
                    'wash_type' => $request->shrinkage_sheet,
                    'shrinkage_group' => $data['shrinkage_group'],
                    'shade' => $data['shade'],
                    'act_width' => $data['act_width'],
                    'remarks' => $data['remarks'],
                    'po_id' => $data['po_id'],
                    'cutable_width' => $data['cutable_width'],
                    'avg_shrinkage_length' => $data['avg_shrinkage_length'],
                    'avg_shrinkage_width' => $data['avg_shrinkage_width'],
                    'art_id' => $data['art_id'],
                    'aw_clr_id' => $aw_clr_id,
                    'aw_clr_name' => $aw_clr_name,
                    'aw_clr_addt_name' => $aw_clr_addt_name,
                    'aw_clr_code' => $aw_clr_code,
                    'wash_shrinkage_status' => 1,
                    'updated_by' => auth()->user()->id,
                    'updated_at' => Carbon::now(),
                ]);



                // update fabric wash shrinkage
                foreach ($data['wash_data'] as $wKey => $wData) {
                    FabricWashShrinkage::updateOrCreate([
                        'id' => $wData['id'],
                        'fcr_id' => $data['id'],
                        'gi_id' => $data['gate_in_id']
                    ], [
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

            $mutateData = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                                ->select('i.*', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id) as order_id"), 'f.aw_clr_id', 'f.art_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id', 'f.inp_from_unit_id', 'f.inp_to_unit_id')
                                ->leftJoin('mbm_store_inventory.st_inventory as i', 'f.roll_no', 'i.roll')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id)"))
                                ->whereIn('f.roll_no', $rolls)
                                ->get();

            \RollTracker::orderChange($operationId, $initialData->toArray(), $mutateData->toArray(), null);

            // MUTATE WASH DATA
            $mutateWashData = DB::table("mbm_store_inventory.fabric_wash_shrinkages")->select("*")->whereIn('fcr_id', $fcrIds)->get()->keyBy('id');

            TableActivityLog::createLog($operationId, FabricWashShrinkage::class, 'Wash Data', 'Roll', $mutateWashData, $initialWashData, 'id', ['description' => 'Shade Shrinkage Wash data']);

            $mutateRolls = DB::table("mbm_store_inventory.fabric_color_rolls")
                ->select("*")
                ->whereIn('roll_no', $rolls)
                ->get()
                ->keyBy('id');

            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateRolls, $initialRolls, 'roll_no', ['description' => 'Update Shade Shrinkage']);

            DB::commit();

            if ($response == 'array') {
                return DB::table('mbm_store_inventory.fabric_color_rolls')->select('gi_id as challan', 'roll_no', 'order_id', 'aw_clr_id', 'art_id')->whereIn('roll_no', $rolls)->get()->keyBy('roll_no')->toArray();
            }

            if ($response == 'http') {
                return response()->json(['message' => 'Shade shrinkage data has been updated', 'type' => 'success'], 200);
            }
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
            return Storage::download($file->file_path . '/' . $file->name, $file->name, ['Content-Type' => 'application/octet-stream', 'Content-Disposition' => 'attachment; filename="' . $file->name . '"']);
        }

        return response()->json(['message' => 'Unable to find the shade shrinkage file'], 400);
    }

    public function downloadExcel(Request $request)
    {
        // dd("hi");
        $data['type'] = 'error';
        try {
            $rolls = explode(',', $request->rolls);
            $unit = $request->unit;

            $query = DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')
                ->select(
                    'fcr.*',
                    DB::raw("COALESCE(fcr.order_id, fcr.gi_order_id) as order_id"),
                    DB::raw("COALESCE((CASE WHEN fcr.stl_id = '0' THEN NULL ELSE fcr.stl_id END),fcr.stl_id) as stl_id"),
                    'im.imp_code',
                    'im.inv_no',
                    's.sup_name',
                    'b.b_name',
                    'g.package',
                    'st.stl_no',
                    'g.challan_no',
                    'clr.clr_name',
                    'fcr.aw_clr_name',
                    'fcr.aw_clr_id',
                    'fcr.gi_id',
                    'art.composition',
                    'art.art_name',
                    'g.shrinkage_sheet',
                    'g.mr_buyer_b_id',
                )
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'fcr.gi_id', 'g.id')
                ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
                ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_material_color AS clr', 'fcr.aw_clr_id', 'clr.clr_id')
                ->leftJoin('mr_article AS art', 'fcr.art_id', 'art.id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'fcr.order_id')
                ->leftJoin('mr_style AS st', 'o.mr_style_stl_id', 'st.stl_id');

            if (count($rolls) > 0) {
                $query = $query->whereIn('fcr.roll_no', $rolls);
            }

            // if(count($gateIns) > 0) {
            //     $query = $query->whereIn('g.id', $gateIns);
            // }

            // if(!is_null($clrIds) && count($clrIds) > 0) {
            //     $query = $query->whereIn('fcr.aw_clr_id', $clrIds);
            // }

            // if(!is_null($articles) && count($articles) > 0) {
            //     $query = $query->whereIn('fcr.art_id', $articles);
            // }

            $data['inspection_data'] = $query->get();
            $gateIns = $data['inspection_data']->pluck('gi_id')->unique()->filter()->values()->toArray();
            $colorIds = $data['inspection_data']->pluck('aw_clr_id')->unique()->filter()->values()->toArray();
            $articleIds = $data['inspection_data']->pluck('art_id')->unique()->filter()->values()->toArray();

            $orderIds = null_clean_array($data['inspection_data']->pluck('order_id')->unique()->toArray());

            $orders = [];
            if (count($orderIds) > 0) {
                $orders = DB::table("mr_order_entry as o")
                    ->select('o.order_id', 'o.order_code', 'o.unit_id', 'o.order_month', 'o.order_year', DB::raw("DATE_FORMAT(o.order_delivery_date, '%d-%m-%y') as ex_factory_date"), 'o.order_qty', DB::raw("DATE_FORMAT(o.pcd, '%d-%m-%y') as pcd"), 's.stl_no')
                    ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                    ->whereIn('o.order_id', $orderIds)
                    ->get()->keyBy('order_id')->toArray();
            }

            $data['inspection_data'] = $data['inspection_data']->map(function ($_data) use ($orders) {
                $key = $_data->order_id;

                $_data->order_code = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_code : null;
                $_data->stl_no = !is_null($key) && isset($orders[$key]) ? $orders[$key]->stl_no : $_data->stl_no;

                return $_data;
            });

            $artIds = null_clean_array($data['inspection_data']->pluck('art_id')->unique()->toArray());
            $constructions = '';
            $compositions = '';
            if (count($artIds) > 0) {
                $articles = DB::table("mr_article")->select('construction', 'composition')->whereIn('id', $artIds)->get();
                $constructions = implode(', ', $articles->pluck('construction')->unique()->toArray());
                $compositions = implode(', ', $articles->pluck('composition')->unique()->toArray());
            }

            $data['orders'] = implode(', ', array_unique($data['inspection_data']->pluck('order_code')->toArray()));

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

            $no_of_wash = 0;
            $data['inspection_data']->map(function ($data) use (&$no_of_wash) {
                if ($data->wash_data->count() > $no_of_wash) {
                    $no_of_wash = $data->wash_data->count();
                }
            });

            $shrinkage_sheet = null;
            $buyer_id = null;
            if (isset($data['inspection_data'][0])) {
                $shrinkage_sheet = $data['inspection_data'][0]->wash_type;
                $buyer_id = $data['inspection_data'][0]->mr_buyer_b_id;
            }

            $shrinkage_group_id =  collect($data['inspection_data'])->unique('shrinkage_group')->whereNotNull('shrinkage_group')->pluck('shrinkage_group');

            if (count($shrinkage_group_id) > 0) {
                $data_shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group')
                    ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if (in_array($buyer_id, ['68', '44']) && $shrinkage_sheet == '1') {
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

                    $data_sg = $data_shrinkage_group[$data->shrinkage_group] ?? '';
                    if ($data_sg != '') {
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . $data_sg->min_length_percentage . ' to ' . $data_sg->max_length_percentage . ' %, ' . 'W= ' . $data_sg->min_width_percentage . ' to ' . $data_sg->max_width_percentage . ' %= ' . $countAllData . ' rl ';
                    } else {
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . '' . ' to ' . '' . ' %, ' . 'W= ' . '' . ' to ' . '' . ' %= ' . $countAllData . ' rl ';
                    }

                    return $value->shrinkage_string;
                });
            } else {
                $data['shrinkageGroupData'] = [];
            }

            $color = material_color_by_id();

            $po_list = DB::table('mr_purchase_order')->whereIn('po_id', collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id', 'po_no', 'clr_id')->get();

            collect($po_list)->map(function ($q) use ($color) {
                $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
                return $q;
            })->values()->all();

            $po_list = $po_list->keyBy('po_id');
            $data['invoice_no'] = collect($data['inspection_data'])->first()->inv_no;
            $data['clr_name'] = collect($data['inspection_data'])->first()->aw_clr_name;

            $data['gate'] = DB::table('mbm_store_inventory.gate_in')->whereIn('id', $gateIns)->get()->map(function ($x) {
                return collect($x);
            });

            $receiverUnitId = $data['inspection_data'][0]->unit_id;

            $unit_data = unit_by_id()[$receiverUnitId] ?? null;

            $washType = $data['inspection_data']->pluck('wash_type')->unique()->toArray();
            if (count($washType) > 1) {
                throw new UserDisplayableException('Both All Cotton & Spandex and Bi-stretch washed roll can\'t be download together. Please make their Shrinkage Sheet same by Shade Shrinkage and  try again. Thank you!');
            }

            $data['gate']->shrinkage_sheet = implode(',', $washType);

            $data['gate']->packages = implode(',', $data['gate']->pluck('package')->unique()->toArray());
            $data['gate']->challan_no = implode(',', $data['gate']->pluck('challan_no')->unique()->toArray());
            $data['gate']->unit_name = $unit_data['hr_unit_name'] ?? null;
            $data['gate']->hr_unit_logo = $unit_data['hr_unit_logo'] ?? null;
            $data['gate']->pkg_uom_name = uom_by_id()[$data['gate']->first()['pkg_uom_id']]->measurement_name ?? null;
            $data['gate']->current_date = date('d-M-y');
            $data['gate']->buyer_name = buyer_by_id()[$data['gate']->first()['mr_buyer_b_id']]->b_shortname ?? null;
            $data['gate']->supplier_name = supplier_by_id()[$data['gate']->first()['mr_supplier_id']]->sup_name ?? null;

            $data['gate']->art_name = $data['inspection_data']->first()->art_name ?? null;
            $data['gate']->color = $request->ref_clr_name ?? null;
            $data['exp_type'] = $request->type;

            $filename = 'Ins_PKG_' . $data['gate']->first()['package'] . '_' . str_replace('/', '-', $data['gate']->color);

            // dd($gateIns, $colorIds, $articleIds);
            $gateInId = $gateIns[0];
            $colorId = $colorIds[0];
            $articleId = $articleIds[0];

            $data['additional_info'] = DB::table("mbm_store_inventory.st_inspection_fabric_additional_info")
                ->select('gate_in_id', 'ref_clr_name', 'reference_clr_id', 'reference_clr_code', 'stl_id', 'garments_qty', 'group_qty', 'ex_factory_dt', 'season', 'pc9_or_style', 'wash_detail', 'fabric_content', 'fabric_stretchability', 'fabric_weight', 'measurement_complete_dt')
                ->where('gate_in_id', $gateInId)
                ->where('reference_clr_id', $colorId)
                ->where('art_id', $articleId)
                ->get();

                // dd(collect($data['additional_info']->first()));
            $firstAdditionalInfo = collect($data['additional_info']->first());

            if (!isset($firstAdditionalInfo['measurement_complete_dt'])) {
                throw new UserDisplayableException('Please mention "MEASUREMENT COMPLETE DATE" on additional information form on shade shrinkage');
            }

            $data['measurement_date'] = collect($data['additional_info']->first())['measurement_complete_dt'];

            // dd($data['additional_info']);

            $data['gate']->composition = $compositions;
            $data['gate']->construction = $constructions;

            // if ($saveStatus) {
            //     return $data;
            // }

            if ($unit == 2 || $unit == 16) {
                $filename .= '.xlsx';

                // dd($data);
                return Excel::download(new ExportFabricInspectionCutMultiNew($data), $filename);
            }
            if ($unit == 1) {
                $filename .= '.xlsx';

                return Excel::download(new ExportFabricInspectionMultiNew($data), $filename);
            }
            // if ($request->type == '3') {
            //     $filename .= '.pdf';
            //     $export = $data;
            //     $export['pivot_data'] = $data['inspection_data']->groupBy(['shrinkage_group', 'shade', 'act_width']);

            //     $pdf = PDF::loadView('store_inventory.inspection.fabric.fabric_inspection_export_type_two_pdf_grp_new', compact('export'));

            //     return $pdf->stream($filename);
            // }

            // $filename .= '.xlsx';

            // return Excel::download(new ExportFabricInspectionNew($data), $filename);
        } catch (Exception $e) {
            unset($data);

            $data['status'] = 'error';
            $data['message'] = $e->getMessage();

            return abort(403, $e->getMessage());
        }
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
        if (isset($request->unit_id)) {
            $query->where('fcr.unit_id', $request->unit_id);
        }
        $seachText = trim($request->search_text);
        $query->where(function ($q) use ($seachText) {
            $q->where('gi.challan_no', 'LIKE', "%{$seachText}%")
                ->orWhere('gi.inv_no', 'LIKE', "%{$seachText}%");
        })
            ->select('gi.id as gi_id', 'gi.challan_no', 'gi.inv_no', 'gi.package', 'gi.mr_supplier_id', 'gi.total_receive_qty', 'gi.total_roll_qty', DB::raw("CONCAT_WS(', package#', gi.challan_no, gi.package) as challan_key"), 'gi.shrinkage_sheet', 'gi.mr_buyer_b_id as b_id')
            ->orderBy('gi.id', 'desc');
        $challans = $query->get();

        $challanIds = collect($challans)->pluck('gi_id')->unique();

        if (count($challanIds) > 0) {
            $piInfos = DB::table('mbm_store_inventory.gate_in_details as d')
                ->select('d.gate_in_id', 'pid.order_id', 'o.order_code', 'o.order_qty')
                ->leftJoin('cm_pi_details as pid', 'pid.id', 'd.cm_pi_details_id')
                ->leftJoin('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                ->whereIn('gate_in_id', $challanIds)->groupBy('pid.order_id')->get()->groupBy('gate_in_id', true);

            $challans = collect($challans)->map(function ($q) use ($piInfos) {
                $q->order_list = $piInfos[$q->gi_id] ?? [];
                return $q;
            });
            // dd($challans);
            $challans = collect($challans)->groupBy('challan_key', true)
                ->map(function ($q) {
                    // dd($q);
                    $p = $q->first();
                    $giIds = collect($q)->pluck('gi_id')->unique()->toArray();
                    $p->gi_id = implode(',', $giIds);
                    $order_list = array_column($q->toArray(), 'order_list');
                    $orderData = [];
                    foreach ($order_list as $key => $orders) {
                        if (count($orders) > 0) {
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
