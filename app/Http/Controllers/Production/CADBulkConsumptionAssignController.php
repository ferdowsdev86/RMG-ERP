<?php
namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\OrderColorConsumption;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;

class CADBulkConsumptionAssignController extends Controller
{
    public function index()
    {
        // \App\Jobs\RollLaysheetMonitoringEmail::dispatch();
        // \App\Jobs\PoShipmentMonitoringEmail::dispatch()->onQueue('po_shipment_failed');
        $buyers = DB::table('mr_buyer')->select('b_id','b_name')->get()->keyBy('b_id');
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id');
        $brands = DB::table('mr_brand')->select('br_id','br_name')->get()->keyBy('br_id');
        $seasons = DB::table('mr_season')->select('se_id','se_name')->get()->keyBy('se_id');
        return view('production.cad-bulk-consumptrion', compact('buyers','units','brands','seasons'));
    }

    public function dataTable(Request $request)
    {
        $query = OrderEntry::with(['style','color_bulk_consumption'])
                // ->whereHas('po_list')
                ->whereNoTNull('order_delivery_date')
                ->where('order_qty', '>', 0)
                ->where('order_type',1)

                ->when($request->filled('search'), function ($q) use ($request) {
                    $q->where('order_code', 'like', "%{$request->search}%")
                    ->orWhere(function($q) use ($request){
                        $q->whereHas('style',function($s) use ($request){
                            $s->where('stl_no', 'like', "%{$request->search}%");
                        });
                    })
                    ->orWhere(function($q) use ($request){
                        $q->whereHas('season',function($s) use ($request){
                            $s->where('se_name', 'like', "%{$request->search}%");
                        });
                    });
                })
                ->when($request->filled('filter'), function ($q) use ($request) {
                    $filter = json_decode($request->filter, true);
                    if ($filter) {
                        foreach ($filter as $name => $value) {
                            $value = trim($value);
                            if (!empty($value)) {
                                switch ($name) {
                                    case 'order_consumption_code':
                                        $q->where('order_code','LIKE',"%". $value."%");
                                        break;
                                    case 'unit_id':
                                        $q->where('unit_id', $value);
                                        break;
                                    case 'prod_unit':
                                        $q->where('prod_unit', $value);
                                        break;
                                    case 'mr_buyer_b_id':
                                        $q->where('mr_buyer_b_id', $value);
                                        break;
                                    case 'mr_brand_br_id':
                                        $q->where('mr_brand_br_id', $value);
                                        break;
                                    case 'mr_season_se_id':
                                        $q->where('mr_season_se_id', $value);
                                        break;
                                    case 'bulk_consumption':
                                        $q->where('bulk_consumption', $value);
                                        break;
                                    case 'order_qty':
                                        $q->where('bulk_consumption', $value);
                                        break;
                                    case 'stl_no':
                                        $q->whereHas('style',function($s) use ($value){
                                            $s->where('stl_no', 'like', "%{$value}%");
                                        });
                                        break;
                                }
                            }
                        }
                    }
                })
                ->when($request->filled('range'),function($q) use ($request){
                    $range = json_decode($request->range, true);
                    if(!empty($range['from']) && !empty($range['to']))
                    {
                        $q->whereBetween('order_delivery_date',[$range['from'],$range['to']]);
                    }

                })
                ->when($request->filled('orderBy'),function($q) use ($request){
                    $q->orderBy($request->orderBy,$request->orderDir);
                })
                ->when(!$request->filled('orderBy'),function($q){
                    $q->orderByDesc('order_delivery_date');
                });



        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }

        $perPage = $request->input('per_page', 15);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($results);
    }

    private function exportToExcel($query)
    {
        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $brandList = collect(brand_by_id())->pluck('br_name', 'br_id');
        $seasonList = collect(season_by_id())->pluck('se_name', 'se_id');

        $filename = 'Order-Bulk-Consumption-List.xlsx';

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($buyerList, $unitList, $brandList, $seasonList) {
            return [
                'Order No' => $row->order_code,
                'Order Unit' => $unitList[$row->unit_id] ?? "",
                'Production Unit' => $unitList[$row->prod_unit] ?? "",
                'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                'Brand' => $brandList[$row->mr_brand_br_id] ?? "",
                'Season' => $seasonList[$row->mr_season_se_id] ?? "",
                'Style' => optional($row->style)->stl_no,
                'Qty' => $row->order_qty,
                'ODD' => $row->order_delivery_date,
                'PCD' => $row->pcd,
                'Bulk Consumption' => !$row->color_bulk_consumption->isEmpty() ? 'Complete' : 'Pending',
            ];
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }

    public function orderData($order_id)
    {
        try {
            $ord_bom_cost_bk = collect(DB::table('mr_order_bom_costing_booking as bom')
            ->select('mr_cat_item_id', 'bom.id as bom_cost_bk_id', 'consumption','order_id',
            'extra_percent', DB::raw('FORMAT(((consumption * IFNULL(extra_percent,0))/100) + consumption, 4) as unit_consumption'),'size')
            ->leftJoin('mr_cat_item as mci', 'bom.mr_cat_item_id', '=', 'mci.id')
            ->where('order_id', $order_id)
            ->where('mci.ref_item', 'fabric')
            // ->where('mr_material_category_mcat_id', 1)
            ->get()
            ->groupBy('order_id'))->map(function($q){
                return $q->sortByDesc('unit_consumption')->first();
            })->first();

            $others_ord_bom_cost_bk = collect(DB::table('mr_order_bom_costing_booking as bom')
                ->select(
                    'mr_cat_item_id',
                    'mci.item_name',
                    'ms.sup_name',
                    'ma.art_name',
                    'bom.id as bom_cost_bk_id',
                    'consumption',
                    'order_id',
                    'extra_percent',
                    DB::raw('FORMAT(((consumption * IFNULL(extra_percent,0))/100) + consumption, 4) as unit_consumption'),
                    'size'
                )
                ->leftJoin('mr_cat_item as mci', 'bom.mr_cat_item_id', '=', 'mci.id')
                ->leftJoin('mr_supplier as ms', 'bom.mr_supplier_sup_id', '=', 'ms.sup_id')
                ->leftJoin('mr_article as ma', 'bom.mr_article_id', '=', 'ma.id')
                ->where('order_id', $order_id)
                ->where(function($q){
                    $q->where('mci.ref_item', '!=', 'fabric')
                    ->orWhereNull('mci.ref_item');
                })
                ->where('mr_material_category_mcat_id', 1)
                ->get()
                ->groupBy('mr_cat_item_id')
            )->map(function($q){
                return $q->sortByDesc('unit_consumption')->first();
            });

            $order_item_consumption = DB::table('order_color_consumption')
                ->where('order_id', $order_id)
                ->where('clr_id', NULL)
                ->selectRaw("order_id,item_id,bulk_consumption,CONCAT_WS('_',order_id,item_id) as order_item")
                ->get()
                ->keyBy('order_item');
            
            // dd($order_item_consumption);


            // Merge bulk_consumption into main collection
            $others_ord_bom_cost_bk = $others_ord_bom_cost_bk->map(function($item) use ($order_item_consumption) {

                $key = $item->order_id . '_' . $item->mr_cat_item_id;

                $item->bulk_consumption = isset($order_item_consumption[$key])
                    ? $order_item_consumption[$key]->bulk_consumption
                    : 0;

                return $item;
            });

            // dd($others_ord_bom_cost_bk);

            $booking_width = DB::table('cm_pi_details')->where([
                "mr_cat_item_id"=> $ord_bom_cost_bk->mr_cat_item_id,
                "mr_order_bom_costing_booking_id" => $ord_bom_cost_bk->bom_cost_bk_id,
                "order_id" => $order_id
            ])->value('size');

            $order_color_consumption = DB::table('order_color_consumption')
            ->where('order_id',$order_id)
            ->selectRaw("order_id,clr_id,bulk_consumption,CONCAT_WS('_',order_id,clr_id) as order_color")
            ->get()->keyBy('order_color');
            $order_colors = DB::table('mr_purchase_order as po')
            ->join('mr_material_color as c','po.clr_id','c.clr_id')
            ->where('po.mr_order_entry_order_id',$order_id)
            ->select('c.clr_id','c.clr_name','c.clr_code','c.clr_addt_name')
            ->get();
            if(count($order_colors) == 0) {
                $order_colors = DB::table('mr_style_color as s')
                    ->join('mr_order_entry as o', 's.stl_id', 'o.mr_style_stl_id')
                    ->join('mr_material_color as c','s.clr_id','c.clr_id')
                    ->where('o.order_id',$order_id)
                    ->select('c.clr_id','c.clr_name','c.clr_code','c.clr_addt_name')
                    ->get();
            }

            // dd($order_colors);
            $total_po = count($order_colors);
            $order_colors=$order_colors->groupBy('clr_id')->map(function($q){
                return $q->first();
            })->values();
            $colors = [];
            foreach ($order_colors as $key => $clr) {
                $size_sorting = ['XXXS' => '0','XXS' => '1','XS' => '2','S' => '3','M' => '4','L' => '5','XL' => '6',
                'XXL' => '7','XXXL' => '8','CH' => '3','M' => '4','G' => '5','EG' => '6','ECH' => '7'];
                $po = DB::table('mr_purchase_order as po')
                    ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
                    ->where('po.mr_order_entry_order_id',$order_id)
                    ->where('po.clr_id',$clr->clr_id)
                    ->select('po.po_id',
                    DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"), DB::raw('CASE WHEN po.ref_po_no != "" THEN CASE WHEN po.po_type = "ppk" THEN CONCAT(po.ref_po_no, " (PPK)") ELSE po.ref_po_no END ELSE po.ref_po_no END AS ref_po_no'),'po.ref_po_qty',
                    'po.po_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name','po.po_type')
                    ->orderByRaw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) ASC")
                    ->get();

                $pr_cutting_size =  DB::table('mbm_production.pr_cutting_size as pcs')
                ->join('mr_country as c','pcs.country_id','c.cnt_id')
                ->selectRaw("c.cnt_name,pcs.ref_size,pcs.digit_size,pcs.text_size")
                ->whereIn('c.cnt_name',collect($po)->pluck('cnt_name')->unique()->all())
                ->get();

                $po_size_list = DB::table('mr_po_size_qty as psq')
                ->join('mr_product_size as ps','psq.mr_product_size_id','ps.id')
                ->whereIn('psq.po_id',collect($po)->pluck('po_id')->all())
                ->where('psq.qty', '>', 0)
                ->selectRaw("psq.po_id,SUM(psq.qty) as qty,ps.id as size_id,REPLACE(ps.mr_product_pallete_name,'/P','') as size_no,null as inseam")
                ->groupBy('psq.po_id','ps.mr_product_pallete_name')
                ->get();

                $size_alphabet_count = collect($po_size_list)->whereIn('size_no',array_keys($size_sorting))->count();
                $size_numeric_count = collect($po_size_list)->whereNotIn('size_sorting',array_keys($size_sorting))->count();
                $po_id_wise = collect($po)->keyBy('po_id');
                $pr_cutting_size = !$pr_cutting_size->isEmpty() ? collect($pr_cutting_size)->groupBy(['cnt_name','ref_size']) : [];
                $sizeCategory = DB::table('mbm_production.size_category')->pluck('category_name', 'size_name');

                if($size_alphabet_count >= $size_numeric_count)
                {
                    $po_size_list = collect($po_size_list)->map(function($q) use ($po_id_wise,$pr_cutting_size,$size_sorting, $sizeCategory){
                        $country = $po_id_wise[$q->po_id]->cnt_name;
                        $q->size_category = $sizeCategory[$q->size_no]??'REG';
                        $q->actual_size = $q->size_no;
                        $q->size_no = isset($pr_cutting_size[$country][$q->size_no][0]) ? $pr_cutting_size[$country][$q->size_no][0]->text_size : $q->size_no;
                        $q->sorting_no = isset($size_sorting[$q->size_no]) ? $size_sorting[$q->size_no] : 9;
                        return $q;
                    })->sortBy('sorting_no');
                }else{
                    $po_size_list = collect($po_size_list)->map(function($q) use ($po_id_wise,$pr_cutting_size,$size_sorting, $sizeCategory){
                        $country = $po_id_wise[$q->po_id]->cnt_name;
                        $q->size_category = $sizeCategory[$q->size_no]??'REG';
                        $q->actual_size = $q->size_no;
                        $q->size_no = isset($pr_cutting_size[$country][$q->size_no][0]) ? $pr_cutting_size[$country][$q->size_no][0]->digit_size : $q->size_no;
                        $size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no)[0];
                        // dd(preg_split("/(\/| \?|=|X|x|-)/", $q->size_no, -1, PREG_SPLIT_DELIM_CAPTURE));
                        if(preg_match('/^\d+\s\d+$/', $q->size_no))
                        {
                            $check_size = explode(" ",$q->size_no);
                            $size = $check_size[0];
                        }else{
                            $check_size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no);
                        }
                        $check_size_integer = end($check_size);
                        if (count($check_size) > 1 && is_numeric($check_size_integer)) {
                            $actual_size = preg_split("/(\/| \?|=|X|x|-)/", $q->actual_size, -1, PREG_SPLIT_DELIM_CAPTURE);
                            $q->size_no = $size;
                            $q->inseam =  $check_size_integer;
                            $q->ins_group = $q->size_category.'-'.$check_size_integer;
                            $actual_size[0] = $q->size_no;
                            $actual_size[count($actual_size) - 1] = $q->inseam;
                            $q->actual_size = implode('',$actual_size);
                        }
                        return $q;
                    })->sortBy('size_no');
                    // dd($po_size_list);
                }
                // dd($po_size_list);
                $inseamPluck = collect($po_size_list)->pluck('inseam');
                $totalInseamCount = count($inseamPluck)??0;
                $inseamCount = collect($inseamPluck)->filter()->count()??0;
                $nonInseamCount = ($totalInseamCount - $inseamCount)??0;
                // dd($inseamPluck, $inseamCount, $nonInseamCount);
                // $nonInseamCount = collect($po_size_list)->pluck('')
                $sizeCategory = array_values(array_unique(array_column($po_size_list->toArray(), 'size_category')));
                if($inseamCount > $nonInseamCount){
                    $inseam = collect($po_size_list)->whereNotNull('ins_group')->groupBy('ins_group')->map(function($q,$inseam){
                        $sizes = collect($q)->pluck('size_no')->unique()->all();
                        $group_no = preg_replace("/[^0-9]/", '', $inseam);
                        return (Object)[
                            'ins_group' => $inseam,
                            'group_no' => $group_no,
                            'size_category' => str_replace([$group_no, '-'], '', $inseam),
                            'sizes' => $sizes,
                            'colspan'  => count($sizes)
                        ];
                    })->sortBy('ins_group');
                }else{
                    $inseam = [];
                }


                $po_size = [];

                if(count($inseam) > 0 && $inseamCount > $nonInseamCount)
                {

                    $allSizes = $inseam->flatMap(function ($group) use ($po_size_list){
                        static $sizeIdCounter = 0;
                        $groupNo = $group->group_no;
                        $sizes = $group->sizes;
                        $ins_group = $group->ins_group;
                        $size_category = $group->size_category;
                        // Add group number to each size
                        return collect($sizes)->map(function ($size,$size_index) use ($groupNo, $ins_group, $size_category,&$sizeIdCounter,$po_size_list) {
                            $sizeIdCounter++;
                            return (Object)[
                                'inseam' => $groupNo,
                                'ins_group' => $ins_group,
                                'size_index' => $sizeIdCounter,
                                'size_no'=> $size,
                                'size_category'=> $size_category,
                                'size_order_qty'=> collect($po_size_list)->where('size_no',$size)->where('inseam',$groupNo)->sum('qty'),
                            ];
                        });
                    })->values()->all();

                    // foreach ($po as $key => $value) {
                    //     $po_size[$value->po_id] = (Object)[
                    //         'po_id'=> $value->po_id,
                    //         'po_no'=> $value->po_no,
                    //         'ref_po_no'=> $value->ref_po_no,
                    //         'ref_po_qty'=> $value->ref_po_qty,
                    //         'delivery_dt'=> date('d-M-y',strtotime($value->delivery_dt)),
                    //         'country'=> $value->cnt_name,
                    //         'total_qty'=> (int) $value->po_qty,
                    //         'total_extra_qty'=> (int) $value->po_qty,
                    //         'sizes' => collect($allSizes)->map(function($q) use ($po_size_list,$value){
                    //             $po_size = collect($po_size_list)->where('po_id',$value->po_id)->where('size_no',$q->size_no)->where('inseam',$q->inseam);
                    //             return (Object)[
                    //                 'size_index'=>$q->size_index,
                    //                 'size_id'=>$po_size->count() > 0 ? $po_size->first()->size_id : '',
                    //                 'size_no'=>$q->size_no,
                    //                 'size_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                    //                 'size_extra_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                    //                 'inseam'=> $q->inseam,
                    //                 'ins_group'=> $q->ins_group,
                    //                 'size_category'=> $q->size_category,
                    //                 'actual_size'=> $po_size->count() > 0 ? $po_size->first()->actual_size : 0,
                    //             ];
                    //         })->values()->all()
                    //     ];
                    // }
                }else{
                    static $sizeIdCounter = 0;
                    $allSizes = collect($po_size_list)->pluck('size_no')->unique()->map(function($size) use(&$sizeIdCounter,$po_size_list){
                        $sizeIdCounter++;
                        return (Object)[
                            'inseam' => '',
                            'ins_group' => '',
                            'size_category' => 'REG',
                            'size_index' => $sizeIdCounter,
                            'size_no'=>$size,
                            'size_order_qty'=> collect($po_size_list)->where('size_no',$size)->sum('qty'),
                        ];
                    })->values()->all();

                    // foreach ($po as $key => $value) {
                    //     $po_size[$value->po_id] = (Object)[
                    //         'po_id'=> $value->po_id,
                    //         'po_no'=> $value->po_no,
                    //         'delivery_dt'=> date('d-M-y',strtotime($value->delivery_dt)),
                    //         'country'=> $value->cnt_name,
                    //         'total_qty'=> (int) $value->po_qty,
                    //         'total_extra_qty'=> (int) $value->po_qty,
                    //         'sizes' => collect($allSizes)->map(function($q) use ($po_size_list,$value){
                    //             $po_size = collect($po_size_list)->where('po_id',$value->po_id)->where('size_no',$q->size_no);
                    //             return (Object)[
                    //                 'size_index'=>$q->size_index,
                    //                 'size_id'=>  $po_size->count() > 0 ? $po_size->first()->size_id : '',
                    //                 'size_no'=>  $q->size_no,
                    //                 'size_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                    //                 'size_extra_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                    //                 'inseam'=> $q->inseam,
                    //                 'ins_group'=> $q->ins_group,
                    //                 'size_category'=> $q->size_category,
                    //                 'actual_size'=> $po_size->count() > 0 ? $po_size->first()->actual_size : '',
                    //             ];
                    //         })->values()->all()
                    //     ];

                    // }
                }



                $sizeColspan = [];
                if(count($sizeCategory) > 1){
                    $sizeColspan = collect($inseam)->groupBy('size_category', true)->map(function($q){
                        return $q->sum('colspan')??1;
                    });
                }
                $colors[$key]['clr_id'] = $clr->clr_id;
                // $colors[$key]['po_no'] = $clr->po_no;
                $colors[$key]['name'] = $clr->clr_addt_name ? $clr->clr_name.' ('.$clr->clr_addt_name.')' : $clr->clr_name;
                $colors[$key]['inseams'] = $inseam;
                $colors[$key]['sizes'] = collect($allSizes)->values();
                // $data['po_sizes'] = collect($po_size)->values()->all();
                $colors[$key]['size_category'] = $sizeCategory;
                $colors[$key]['size_colspan'] = $sizeColspan;
                $colors[$key]['bulk_consumption'] = $order_color_consumption[$order_id.'_'.$clr->clr_id]->bulk_consumption ?? null;
                $colors[$key]['item_id'] = $ord_bom_cost_bk->mr_cat_item_id;
            }

            $data['colors'] = $colors;
            $data['booking_width'] = $booking_width;
            $data['total_po'] = $total_po;
            $data['cost_cons'] = $ord_bom_cost_bk ? number_format($ord_bom_cost_bk->unit_consumption ?? 0,4,'.','') : 0;
            $data['others_ord_bom_cost_bk'] = $others_ord_bom_cost_bk;

            $data['message'] = count($colors) > 0 ? 'success' : 'error';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    // public function update(Request $request)
    // {
    //     dd($request->all());
    //     $data['status'] = 'error';
    //     try {
    //         $counter = 0;
    //         $userId = auth()->user()->id;
    //         foreach ($request->colors as $color) {
    //             $result = OrderColorConsumption::updateOrCreate([
    //                 'order_id' => $request->order_id,
    //                 'clr_id' => $color['clr_id'],
    //                 'item_id' =>$request->item_id
    //             ],[
    //                 'order_id' => $request->order_id,
    //                 'clr_id' => $color['clr_id'],
    //                 'item_id' =>$request->item_id,
    //                 'bulk_consumption' => $color['bulk_consumption'],
    //                 'created_by' => $userId,
    //                 'updated_by' => $userId,
    //             ]);
    //             if($result)
    //             {
    //                 $counter++;
    //             }
    //         }

    //         if($counter > 0)
    //         {
    //             $order = OrderEntry::find($request->order_id)->update([
    //                 'bulk_consumption' => $request->bulk_consumption,
    //                 'cons_updated_by' => $userId,
    //                 'cons_updated_at' => date('Y-m-d H:i:s'),
    //             ]);
    //             if($order)
    //             {
    //                 $data['status'] = 'success';
    //                 $data['message'] = 'Order bulk consumption updated';
    //             }else{
    //                 $data['message'] = 'Failed to update order bulk consumption';
    //             }

    //         }else{
    //             $data['message'] = 'Failed to update order bulk consumption';
    //         }
    //     } catch (\Throwable $th) {
    //         $data['message'] = $th->getMessage();
    //     }
    //     return response()->json($data);
    // }

    public function update(Request $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();
            
            $userId = auth()->user()->id;
            $colorsUpdated = 0;
            $otherItemsUpdated = 0;
            
            // Update color consumptions based on clr_id
            if ($request->has('colors') && is_array($request->colors)) {
                foreach ($request->colors as $color) {
                    if (!isset($color['clr_id'])) {
                        continue;
                    }
                    $checkExists = OrderColorConsumption::where('order_id', $request->order_id)
                        ->where('clr_id', $color['clr_id'])
                        ->whereNull('item_id')
                        ->first();
                    if($checkExists){
                        $checkExists->update([
                            'item_id' => $color['item_id'],
                            'bulk_consumption' => $color['bulk_consumption'] ?? 0,
                            'updated_by' => $userId,
                        ]);
                        $colorsUpdated++;
                        continue;
                    }else{
                        $result = OrderColorConsumption::updateOrCreate(
                            [
                                'order_id' => $request->order_id,
                                'clr_id' => $color['clr_id'],
                                'item_id' => $color['item_id']
                            ],
                            [
                                'order_id' => $request->order_id,
                                'clr_id' => $color['clr_id'],
                                'item_id' => $color['item_id'],
                                'bulk_consumption' => $color['bulk_consumption'] ?? 0,
                                'created_by' => $userId,
                                'updated_by' => $userId,
                            ]
                        );
                        if ($result) {
                            $colorsUpdated++;
                        }
                    }
                }
            }
            
            // Update other BOM items based on item_id
            if ($request->has('other_items') && is_array($request->other_items)) {
                foreach ($request->other_items as $item) {
                    if (!isset($item['item_id'])) {
                        continue;
                    }
                    
                    // Update based on item_id instead of bom_cost_bk_id
                    $result = OrderColorConsumption::updateOrCreate(
                        [
                            'order_id' => $request->order_id,
                            'item_id' => $item['item_id'],
                        ],
                        [
                            'order_id' => $request->order_id,
                            'item_id' => $item['item_id'],
                            'bulk_consumption' => $item['bulk_consumption'] ?? 0,
                            'created_by' => $userId,
                            'updated_by' => $userId,
                        ]
                    );
                    
                    if ($result) {
                        $otherItemsUpdated++;
                    }
                }
            }
            
            // Update the main order
            $orderUpdated = false;
            if ($colorsUpdated > 0 || $otherItemsUpdated > 0 || $request->has('bulk_consumption')) {
                $order = OrderEntry::find($request->order_id);
                if ($order) {
                    $updateData = [
                        'cons_updated_by' => $userId,
                        'cons_updated_at' => now(),
                    ];
                    
                    if ($request->has('bulk_consumption')) {
                        $updateData['bulk_consumption'] = $request->bulk_consumption;
                    }
                    
                    $orderUpdated = $order->update($updateData);
                }
            }
            
            if ($colorsUpdated > 0 || $otherItemsUpdated > 0 || $orderUpdated) {
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Order bulk consumption updated successfully'
                ]);
            }
            
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'No records were updated'
            ]);
            
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error('Bulk consumption update error: ' . $th->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred: ' . $th->getMessage()
            ]);
        }
    }

    public function styleIndex()
    {
        $buyers = DB::table('mr_buyer')->select('b_id','b_name')->get()->keyBy('b_id');
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id');
        $brands = DB::table('mr_brand')->select('br_id','br_name')->get()->keyBy('br_id');
        $seasons = DB::table('mr_season')->select('se_id','se_name')->get()->keyBy('se_id');
        return view('production.cad-style-costing-consumption', compact('buyers','units','brands','seasons'));
    }

    public function styleData(Request $request)
    {
        $query = DB::table('mr_style as s')
            ->select('stl_id', 'stl_no', 'stl_type', 'mr_buyer_b_id', 'prd_type_id', 'gmt_id', 'stl_product_name', 'mr_season_se_id', 'stl_smv', 'gender', 'mr_brand_br_id', 'stl_year', 'costing_consumption', 'ie_unit_id')
            ->orderBy('stl_id', 'desc')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('stl_no', 'like', "%{$request->search}%")
                    ->orWhere('stl_product_name', 'like', "%{$request->search}%")
                    ->orWhere('stl_year', 'like', "%{$request->search}%")
                    ->orWhere('gender', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'stl_no':
                                    $q->where('stl_no','LIKE',"%". $value."%");
                                    break;
                                case 'ie_unit_id':
                                    $q->where('ie_unit_id', $value);
                                    break;
                                case 'mr_buyer_b_id':
                                    $q->where('mr_buyer_b_id', $value);
                                    break;
                                case 'stl_year':
                                    $q->where('stl_year', $value);
                                    break;
                                case 'mr_brand_br_id':
                                    $q->where('mr_brand_br_id', $value);
                                    break;
                                case 'mr_season_se_id':
                                    $q->where('mr_season_se_id', $value);
                                    break;
                                case 'costing_consumption':
                                    $q->where('costing_consumption', $value);
                                    break;
                            }
                        }
                    }
                }
            });

        /*if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }*/

        $perPage = $request->input('per_page', 15);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        // $buyerIds = collect($results->items())->pluck('mr_buyer_b_id')->toArray();
        // $getBuyer = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        // $getBrand = collect(brand_by_id())->pluck('br_name', 'br_id');
        $getProductType = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        $getGarment = collect(product_type_by_id())->pluck('gmt_name', 'gmt_id');
        // $getSeason = collect(season_by_id())->pluck('se_name', 'se_id');
        $getUnit = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');

        $results->getCollection()->transform(function ($q) use ($getProductType, $getGarment){
            // $q->buyer_name = $getBuyer[$q->mr_buyer_b_id]??null;
            // $q->brand_name = $getBrand[$q->mr_brand_br_id]??null;
            $q->product_type = $getProductType[$q->prd_type_id]??null;
            $q->garment_name = $getGarment[$q->gmt_id]??null;
            // $q->season_name = $getSeason[$q->mr_season_se_id]??null;
            // $q->responsible_ie_unit = $getUnit[$q->ie_unit_id]??null;
            return $q;
        });

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function styleConsUpdate(Request $request)
    {
        $data['type'] = 'error';
        try {
            $style = Style::findOrFail($request->stl_id);

            $style->update([
                'costing_consumption' => $request->costing_consumption ?? null
            ]);
            $data['type'] = 'success';
            $data['message'] = 'Successfully updated';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
