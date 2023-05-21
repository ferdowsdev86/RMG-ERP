<?php

namespace App\Http\Controllers\Commercial\Import\ChalanData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Import\StInspectionMaster;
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
}
