<?php

namespace App\Services\StoreInventory;

use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Exports\StoreInventory\ReceiveDataExport;

class StoreService extends BaseService
{
    public function sendMailReceiveReport($input)
    {
        try {
            $input['unit'] = [1];
            // $data = $this->receivedReport($input);
            // dd($data);
            // Generate the Excel file in memory (not stored on the local disk)
            $excelData = Excel::raw(new ReceiveDataExport($input, $this), \Maatwebsite\Excel\Excel::XLSX);

            $subject = 'Store Receive Report - '.$input['from_date'];
            // Send email with the Excel file as an attachment
            $email_users = ['ferdows.alam@mbm.group', 'ali.zinnah@mbm.group'];
            foreach ($email_users as $key => $user) {
                Mail::send('store_inventory.emails.receive_report', [], function ($message) use ($excelData, $subject, $user) {
                    $message->to($user)
                            ->subject($subject)
                            ->attachData($excelData, 'store-receive.xlsx', [
                                'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            ]);
                });
            }


            return "Email sent with Excel attachment!";
        } catch (\Exception $e) {

            DB::table('error')->insert(['msg' => 'store receive auto mail issue '.$e->getMessage()]);
        }
    }

    public function receivedReport($input)
    {

        // $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        // $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] . ' 00:00:00' : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] .' 23:59:59' : '';

            // $from_date = $from_date1 . ' 00:00:00';
            // $to_date = $to_date1 . ' 23:59:59';
        if($input['category'] == 1){
            $query = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->select(
                    'gi.receive_date',
                    'gi.mr_supplier_id',
                    'gi.mr_buyer_b_id',
                    'gi.pkg_uom_id',
                    'gi.challan_no',
                    'gi.package',
                    'fcr.gi_order_id',
                    'fcr.gi_clr_id',
                    'gi.id as gi_id',
                    'gi.direct_status',
                    'gi.gate_in_code',
                    'gi.import_master_id',
                    'fcr.unit_id',
                    // DB::raw('SUM(fcr.inv_yds) as receive_qty'),
                    DB::raw("
                    SUM(
                        CASE
                            WHEN fcr.ref_act_yds IS NOT NULL THEN fcr.ref_act_yds
                            ELSE fcr.inv_yds
                        END
                    ) as receive_qty
                "),
                    DB::raw('count(fcr.roll_no) as roll'),
                    DB::raw("CONCAT_WS('-', CASE WHEN fcr.order_id IS NOT NULL THEN fcr.order_id ELSE fcr.gi_order_id END, CASE WHEN fcr.aw_clr_id > 0 THEN fcr.aw_clr_id ELSE 'n/a' END, fcr.unit_id) as ocu_key"),
                    DB::raw("CONCAT_WS('-', gi.id, CASE WHEN fcr.order_id IS NOT NULL THEN fcr.order_id ELSE fcr.gi_order_id END, CASE WHEN fcr.aw_clr_id > 0 THEN fcr.aw_clr_id ELSE 'n/a' END, fcr.unit_id) as gocu_key"),
                    // 'btb.lc_number',
                    // 'f.file_no',
                    'fcr.art_id',
                )
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                // ->leftJoin('mbmcomm.import_master as im','gi.import_master_id','im.id')
                // ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
                // ->leftJoin('cm_file as f','btb.file_id','f.id')
                // ->whereIn('fcr.unit_id', auth()->user()->unit_permissions())
                ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                    $q->whereBetween('gi.receive_date', [$from_date, $to_date]);
                })
                ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    $q->whereIn('fcr.unit_id', $input['unit']);
                })
                ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                    $q->whereIn('gi.mr_buyer_b_id', $input['buyers']);
                })
                // ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                //     $q->whereIn('o.mr_style_stl_id', $input['styles']);
                // })
                // ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                //     $q->whereIn('fcr.gi_order_id', $input['orders']);
                // })
                ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                    $q->where(function ($query) use ($input) {
                        $query->whereIn('fcr.order_id', $input['orders'])
                            ->orWhere(function ($q2) use ($input) {
                                $q2->whereNull('fcr.order_id')
                                    ->whereIn('fcr.gi_order_id', $input['orders']);
                            });
                    });
                })
                ->whereIn('fcr.roll_type', [1, 3])
                ->whereNotNull('fcr.created_at')
                // ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
                //     $q->whereIn('fcr.item_id', $input['items']);
                // })
                ->groupBy(
                    // 'ocu_key',
                        "gocu_key"
                        // "gi.id",
                        // "fcr.order_id",
                        // "fcr.aw_clr_id",
                        // "fcr.unit_id"
                    )
                ->get();

            // dd(collect($query)->sum('receive_qty'));

            $dirGateIn = collect($query)->where('direct_status', '1')->pluck('gi_id')->flatten()->unique()->all();
            $importMasterIds = collect($query)->where('direct_status', '0')->pluck('import_master_id')->unique()->all();
            // dd($dirGateIn, $importMasterIds);
            $orderInfo = [];
            if (!empty($dirGateIn)) {
                $dirGateInOrderInfo = DB::table('mbm_store_inventory.direct_gate_in_child as dgic')
                    ->leftJoin('cm_pi_details as cpd', 'dgic.pi_id', 'cpd.pi_id')
                    ->leftJoin('cm_pi_size_details as cpsd', 'cpd.id', '=', 'cpsd.cm_pi_details_id')
                    ->leftJoin('mbmcomm.btb_child_pi as bcp', 'cpd.pi_id', 'bcp.cm_pi_master_id')
                    ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                    ->whereIn('dgic.gate_in_id', $dirGateIn)
                    ->select('cpd.id as cm_pi_details_id', 'cpd.order_id', 'cpd.garments_qty as qty',
                        DB::raw('COALESCE(cpsd.clr_id, cpd.clr_id) as clr_id'),
                        'cpd.consumption', 'cpd.mr_cat_item_id as item_id', 'cpd.pi_id', DB::raw('COALESCE(cpsd.pi_qty, cpd.pi_qty) as pi_qty'), DB::raw("CONCAT_WS('-',cpd.order_id, COALESCE(cpsd.clr_id, cpd.clr_id)) as group_key"), 'bm.lc_number', 'bm.file_id')
                    ->groupBy(DB::raw('COALESCE(cpsd.id, cpd.id)'))
                    ->get()
                    ->toArray();
                $orderInfo = array_merge($orderInfo, $dirGateInOrderInfo);
            }

            // Fetch order information for consignment gate-ins
            if (!empty($importMasterIds)) {
                // $consignmentOrderInfo = DB::table('mbmcomm.import_child as ic')
                //     ->leftJoin('mbmcomm.import_child_pi as pi', 'ic.id', 'pi.import_child_id')
                //     ->leftJoin('mbmcomm.import_child_item_details as pid', 'ic.id', 'pid.import_child_id')
                //     ->leftJoin('mbmcomm.btb_child_pi as bcp', 'pi.cm_pi_master_id', 'bcp.cm_pi_master_id')
                //     ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                //     ->whereIn('ic.import_id', $importMasterIds)
                //     ->select('pi.cm_pi_details_id', 'pi.order_id', 'pi.garment_qty as qty', DB::raw('COALESCE(pid.clr_id, pi.clr_id) as clr_id'), 'pi.consumption', 'pi.mr_cat_item_id as item_id', 'pi.cm_pi_master_id as pi_id', DB::raw('COALESCE(pid.pi_qty, pi.pi_qty) as pi_qty'), DB::raw("CONCAT_WS('-',pi.order_id, COALESCE(pid.clr_id, pi.clr_id)) as group_key"), 'bm.lc_number', 'bm.file_id')
                //     // ->groupBy(DB::raw('CASE WHEN pid.id IS NOT NULL THEN pid.id ELSE pi.id END'))
                //     ->groupBy('pid.id')
                //     ->get()
                //     ->toArray();
                $consignmentOrderInfo = DB::table('mbmcomm.import_child as ic')
                    ->leftJoin('mbmcomm.import_child_pi as pi', 'ic.id', 'pi.import_child_id')
                    ->leftJoin('mbmcomm.import_child_item_details as pid', 'ic.id', 'pid.import_child_id')
                    ->leftJoin('mbmcomm.btb_child_pi as bcp', 'pi.cm_pi_master_id', 'bcp.cm_pi_master_id')
                    ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                    ->whereIn('ic.import_id', $importMasterIds)
                    ->select(
                        'pi.cm_pi_details_id',
                        'pi.order_id',
                        'pi.garment_qty as qty',
                        DB::raw('COALESCE(pid.clr_id, pi.clr_id) as clr_id'),
                        'pi.consumption',
                        'pi.mr_cat_item_id as item_id',
                        'pi.cm_pi_master_id as pi_id',
                        DB::raw('COALESCE(pid.pi_qty, pi.pi_qty) as pi_qty'),
                        DB::raw("CONCAT_WS('-', pi.order_id, COALESCE(pid.clr_id, pi.clr_id)) as group_key"),
                        'bm.lc_number',
                        'bm.file_id',
                        DB::raw('COALESCE(pid.id, pi.id) as coalesced_id')
                    )
                    ->groupBy('pi.order_id', 'clr_id', 'pi.cm_pi_master_id', 'coalesced_id')
                    ->get()->toArray();
                $orderInfo = array_merge($orderInfo, $consignmentOrderInfo);
            }
            $details = collect($orderInfo)->groupBy('group_key');
            // return $details;
            $ordIds = collect($orderInfo)->pluck('order_id')->unique()->values();
            $ordIds = collect($query)->pluck('gi_order_id')->merge($ordIds)->unique()->values();
            $orders = DB::table('mr_order_entry as o')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('o.order_id', $ordIds)
                ->select('o.order_code', 'o.order_id', 'o.pcd', 'o.mr_style_stl_id as stl_id', 's.stl_no', 'o.order_qty', 'o.order_delivery_date', 's.mr_season_se_id as se_id')
                ->get()
                ->keyBy('order_id');
            // dd($orders);

            // return $orders;

            $data = collect([]);
            if (!$query->isEmpty()) {
                $supplier = supplier_by_id();
                $colors = material_color_by_id();
                $buyers = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
                $uoms = uom_by_id();
                $seasons = DB::table('mr_season')->pluck('se_name', 'se_id');
                $items = item_by_id();
                $unit = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
                $pis = pi_by_id();
                $file = DB::table('cm_file')->pluck('file_no', 'id');
                $articles = article_by_id();
                $data = $query->map(function ($q) use ($supplier, $buyers, $uoms, $orders, $colors, $seasons, $details, $items, $pis, $articles, $file, $unit) {
                    $pi_details = $details[$q->gi_order_id.'-'.$q->gi_clr_id] ?? [];
                    // dd($q, $details, $pi_details);
                    $order_details = $orders[$q->gi_order_id] ?? [];
                    return (array) [
                        // "unit_id" => $q->unit_id,
                        "unit_name" => $unit[$q->unit_id]??null,
                        "receive_date" => $q->receive_date,
                        "supplier" => $supplier[$q->mr_supplier_id]->sup_name ?? '',
                        "buyer" => $buyers[$q->mr_buyer_b_id] ?? null,
                        "challan_no" => $q->challan_no,
                        "stl_no" =>  $order_details->stl_no ?? null,
                        "pi_no" => isset($pi_details[0]) && intval($pi_details[0]->pi_id) > 0 && isset($pis[$pi_details[0]->pi_id]) ? $pis[$pi_details[0]->pi_id]['pi_no'] : 'n/a',
                        "lc_number" => isset($pi_details[0])?$pi_details[0]->lc_number:null,
                        "se_id" => isset($order_details->se_id) && $order_details->se_id != null?($seasons[$order_details->se_id]??null):null,
                        "order_code" =>  $order_details->order_code ?? null,
                        "order_qty" =>  $order_details->order_qty ?? $q->receive_qty,
                        "pcd" =>  $order_details->pcd ?? null,
                        "order_delivery_date" =>  $order_details->order_delivery_date ?? null,
                        "consumption" => isset($pi_details[0]) && $pi_details[0]->consumption?$pi_details[0]->consumption:null,
                        "pi_qty" => isset($pi_details[0]) && $pi_details[0]->pi_qty?$pi_details[0]->pi_qty:$q->receive_qty,
                        "file_no" => (isset($pi_details[0]) && isset($pi_details[0]->file_id) && $file[$pi_details[0]->file_id])?$file[$pi_details[0]->file_id]:null,
                        "item_name" => isset($pi_details[0]) && $pi_details[0]->item_id?$items[$pi_details[0]->item_id]->item_name:'',
                        'description' => null,
                        "color" => isset($colors[$q->gi_clr_id])
                                    ? trim($colors[$q->gi_clr_id]->clr_name .
                                        (!empty($colors[$q->gi_clr_id]->clr_addt_name)
                                            ? " ({$colors[$q->gi_clr_id]->clr_addt_name})"
                                            : ''
                                        )
                                    )
                                    : '',


                        // $colors[$q->gi_clr_id]->clr_name ?? '',
                        //         $q->clr_name = isset($getColor[$q->clr_id]) ?
                        // trim($getColor[$q->clr_id]->clr_name .
                        // (!empty($getColor[$q->clr_id]->clr_addt_name) ?
                        // " ({$getColor[$q->clr_id]->clr_addt_name})" : '')) : '';
                        // "art_id" => $q->art_id,
                        "art_name" => $articles[$q->art_id]->art_name ?? '',
                        "roll" => $q->roll,
                        "package" => $q->package,
                        "uom" => $uoms[$q->pkg_uom_id]->measurement_short_name??'',
                        "receive_qty" => $q->receive_qty,
                        // "order_details" =>  $order_details ?? [],
                        // "import_master_id" => $q->import_master_id,
                        // "gi_order_id" => $q->gi_order_id,
                        // "item_id" => isset($pi_details[0]) && $pi_details[0]->item_id?$pi_details[0]->item_id:null,
                        // "gate_in_code" => $q->gate_in_code,
                        // "pi_details" => $pi_details,
                        // "pi_id" => isset($pi_details[0]) && $pi_details[0]->pi_id?$pi_details[0]->pi_id:'',
                    ];
                });
            }
            return [
                'values' => $data,
                'category' => $input['category'],
                'report_name' => 'FABRIC ITEMS',
                'total_qty' => collect($data)->sum('receive_qty')??0,
            ];
            return $data;
        }

        if($input['category'] == 2){
            $acc_details = DB::table('mbm_store_inventory.st_accessories_details as sad')
                ->join('mbm_store_inventory.gate_in as gi', 'sad.gate_in_id', 'gi.id')
                ->join('mbm_store_inventory.gate_in_details as gid', 'sad.gate_in_details_id', 'gid.id')
                ->leftJoin('cm_pi_master as pi', 'gid.pi_id', 'pi.id')
                ->leftJoin('mr_booking_masters as bk', 'gid.booking_master_id', 'bk.id')
                ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                    $q->whereBetween('gi.receive_date', [$from_date, $to_date]);
                })
                ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    $q->whereIn('sad.unit_id', $input['unit']);
                })
                ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                    $q->whereIn('gi.mr_buyer_b_id', $input['buyers']);
                })
                ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                    $q->whereIn('sad.order_id', $input['orders']);
                })
                ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                    $q->whereIn('sad.stl_id', $input['styles']);
                })
                ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
                    $q->whereIn('sad.mr_cat_item_id', $input['items']);
                })
                ->select('sad.*', 'gi.receive_date', 'gi.mr_buyer_b_id','gi.pkg_uom_id','gi.challan_no','gi.package','gi.direct_status',
                'gi.gate_in_code','gi.import_master_id','gi.mr_supplier_id','gi.inv_no','pi.pi_no','bk.mr_booking_id as booking_no')
                ->orderByDesc('gi.receive_date')
                ->orderByDesc('gi.id')
                ->get();
            if($acc_details->isEmpty())
            {
                return [
                    'values' => [],
                    'category' => $input['category'],
                    'report_name' => 'ACCESSORIES ITEMS',
                    'total_qty' => 0,
                    'from_date' => $from_date,
                     'to_date' => $to_date
                ];
            }
   
            $data['unit']             = unit_by_id();
            $data['uom']              = uom_by_id();
            $data['buyer_data']       = DB::table('mr_buyer')->whereIn('b_id',$acc_details->pluck('mr_buyer_b_id')->unique()->filter()->toArray())->pluck('b_shortname','b_id')->toArray();
            $data['supplier_data']    = DB::table('mr_supplier')->whereIn('sup_id', $acc_details->pluck('mr_supplier_id')->unique()->filter()->toArray())->pluck('sup_name', 'sup_id')->toArray();
            $data['art_data']         = DB::table('mr_article')->whereIn('id',$acc_details->pluck('art_id')->unique()->filter()->toArray())->pluck('art_name','id')->toArray();
            $data['clr_data']         = DB::table('mr_material_color')->whereIn('clr_id',$acc_details->pluck('clr_id')->unique()->filter()->toArray())->selectRaw("clr_id,(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name")->pluck('clr_name','clr_id')->toArray();
            $data['item_data']        = DB::table('mr_cat_item')->whereIn('id',$acc_details->pluck('mr_cat_item_id')->unique()->filter()->toArray())->pluck('item_name','id')->toArray();
            $data['order_data']       = DB::table('mr_order_entry')->whereIn('order_id',$acc_details->pluck('order_id')->unique()->filter()->toArray())->select('order_code','order_id','order_qty','pcd','order_delivery_date')->get()->keyBy('order_id');
            $data['stl_data']         = DB::table('mr_style as s')->leftJoin('mr_season as se','s.mr_season_se_id','se.se_id')->whereIn('s.stl_id',$acc_details->pluck('stl_id')->unique()->filter()->toArray())->select('s.stl_no','s.stl_id','se.se_name')->get()->keyBy('stl_id');
            $data['tape_clr_data']    = DB::table('mr_tape_color')->whereIn('id',$acc_details->pluck('tape_id')->unique()->filter()->toArray())->pluck('tape_color','id')->toArray();
            $data['shade_data']       = DB::table('mr_supplier_shades')->whereIn('id',$acc_details->pluck('shade_id')->unique()->filter()->toArray())->pluck('shade_name','id')->toArray();
            $data['tex_data']         = DB::table('mr_tex_count')->whereIn('id',$acc_details->pluck('tex_id')->unique()->filter()->toArray())->selectRaw("id,CONCAT(tex_name,' (',length,'M)', tex_type) as name")->get()->pluck('name','id')->toArray();
            $data['po_data']          = DB::table('mr_purchase_order')->whereIn('po_id',$acc_details->pluck('po_id')->unique()->filter()->toArray())->pluck('po_no','po_id')->toArray();
            $data['cnt_data']         = DB::table('mr_country')->whereIn('cnt_id',$acc_details->pluck('cnt_id')->unique()->filter()->toArray())->pluck('cnt_name','cnt_id')->toArray();
            $data['brand_data']       = DB::table('mr_thread_brand')->whereIn('id',$acc_details->pluck('brand')->unique()->filter()->toArray())->pluck('name','id')->toArray();
            $data['size_data']        = DB::table('mr_product_size')->whereIn('id',$acc_details->pluck('size_id')->unique()->filter()->toArray())->pluck('mr_product_pallete_name','id')->toArray();
            $data['bin_data']         = DB::table('mbm_store_inventory.st_bin as b')
            ->join('mbm_store_inventory.st_warehouse as w','b.warehouse_id','w.id')
            ->whereIn('b.id',$acc_details->pluck('bin_id')->unique()->filter()->toArray())
            ->selectRaw('b.id,b.name as bin_name,w.name as warehouse_name')
            ->get()
            ->keyBy('id');
            $data['lc_data']    = DB::table('mbmcomm.import_master as im')
            ->join('mbmcomm.btb_master as btb', 'im.btb_master_id', 'btb.id')
            ->join('cm_file as f', 'btb.file_id', 'f.id')
            ->whereIn('im.id', $acc_details->pluck('import_master_id')->unique()->filter()->toArray())
            ->selectRaw('im.id as import_master_id, btb.lc_number, f.file_no')
            ->get()
            ->keyBy('import_master_id');
            $data['items'] = $acc_details;
            return [
                'values' => $data,
                'category' => $input['category'],
                'report_name' => 'ACCESSORIES ITEMS',
                'total_qty' => $acc_details->sum('receive_qty'),
                'from_date' => $from_date,
                'to_date' => $to_date
            ];





            $query = DB::table('mbm_store_inventory.st_accessories_details as sad')
                ->select(
                    'gi.receive_date',
                    'gi.mr_supplier_id',
                    'gi.mr_buyer_b_id',
                    'gi.pkg_uom_id',
                    'gi.challan_no',
                    'gi.package',
                    'sad.order_id as gi_order_id',
                    'sad.clr_id as gi_clr_id',
                    'sad.mr_cat_item_id as item_id',
                    'gi.id as gi_id',
                    'gi.direct_status',
                    'gi.gate_in_code',
                    'gi.import_master_id',
                    'sad.unit_id',
                    'sad.receive_qty',
                    DB::raw("sum(sad.receive_qty) as receive_qty"),
                    // DB::raw("CONCAT_WS('-', gi.mr_buyer_b_id, sad.clr_id, sad.art_id, sad.mr_cat_item_id, sad.unit_id) as ocu_key"),
                    // DB::raw("CONCAT_WS('-', sad.order_id, sad.mr_cat_item_id, sad.unit_id) as ocu_key"),
                    // DB::raw('count(fcr.roll_no) as roll'),
                    // DB::raw("CONCAT_WS('-', sad.order_id, CASE WHEN sad.clr_id > 0 THEN sad.clr_id ELSE 'n/a' END, sad.unit_id) as ocu_key"),
                    'sad.art_id',
                    'ma.art_name',
                    'mpo.po_no',
                    'mtc.tape_color',
                    'mss.shade_name',
                    'mtex.tex_name',
                    DB::raw("COALESCE(sad.size, size.mr_product_pallete_name) as size"),
                    // 'sad.size',
                    'sad.size_id',
                    'sad.size_length',
                    'mb.name as brand_name',
                    'sad.pi_uom_id',
                    'mrc.cnt_name',
                    // 'gid.pi_id', 'gid.booking_id', 'gid.booking_master_id',
                    DB::raw('CONCAT(
                        sad.order_id,"-",
                        IFNULL(sad.mr_cat_item_id,0),"-",
                        IFNULL(sad.art_id,0),"-",
                        IFNULL(sad.po_id,0),"-",
                        IFNULL(sad.cnt_id,0),"-",
                        IFNULL(sad.clr_id,0),"-",
                        IFNULL(sad.size_id,0),"-",
                        IFNULL(sad.tape_id,0),"-",
                        IFNULL(sad.size,0),"-",
                        IFNULL(sad.size_length,0),"-",
                        IFNULL(sad.shade_id,0),"-",
                        IFNULL(sad.tex_id,0),"-",
                        IFNULL(sad.brand,0)
                    ) as grp_key'),
                )
                ->leftjoin('mr_article as ma', 'sad.art_id', '=', 'ma.id')
                ->leftjoin('mr_product_size as size', 'sad.size_id', '=', 'size.id')
                ->leftjoin('mr_purchase_order as mpo', 'sad.po_id', '=', 'mpo.po_id')
                ->leftjoin('mr_tape_color as mtc', 'sad.tape_id', '=', 'mtc.id')
                ->leftjoin('mr_supplier_shades as mss', 'sad.shade_id', '=', 'mss.id')
                ->leftjoin('mr_tex_count as mtex', 'sad.tex_id', '=', 'mtex.id')
                ->leftjoin('mr_thread_brand as mb', 'sad.brand', '=', 'mb.id')
                ->leftjoin('mr_country as mrc', 'sad.cnt_id', '=', 'mrc.cnt_id')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'sad.gate_in_id', '=', 'gi.id')
                // ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'sad.gate_in_details_id', '=', 'gid.id')
                ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                    $q->whereBetween('gi.receive_date', [$from_date, $to_date]);
                })
                ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                    $q->whereIn('sad.unit_id', $input['unit']);
                })
                ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                    $q->whereIn('gi.mr_buyer_b_id', $input['buyers']);
                })
                ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                    $q->where(function ($query) use ($input) {
                        $query->whereIn('sad.order_id', $input['orders'])
                            ->orWhere(function ($q2) use ($input) {
                                $q2->whereNull('sad.order_id')
                                    ->whereIn('sad.order_id', $input['orders']);
                            });
                    });
                })
                ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
                    $q->whereIn('sad.mr_cat_item_id', $input['items']);
                })
                ->groupBy('grp_key')
                ->get();

            $dirGateIn = collect($query)->where('direct_status', '1')->pluck('gi_id')->flatten()->unique()->all();
            $importMasterIds = collect($query)->where('direct_status', '0')->pluck('import_master_id')->unique()->all();
            $orderInfo = [];
            if (!empty($dirGateIn)) {
                $dirGateInOrderInfo = DB::table('mbm_store_inventory.direct_gate_in_child as dgic')
                    ->leftJoin('cm_pi_details as cpd', 'dgic.pi_id', 'cpd.pi_id')
                    ->leftJoin('cm_pi_size_details as cpsd', 'cpd.id', '=', 'cpsd.cm_pi_details_id')
                    ->leftJoin('mbmcomm.btb_child_pi as bcp', 'cpd.pi_id', 'bcp.cm_pi_master_id')
                    ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                    ->whereIn('dgic.gate_in_id', $dirGateIn)
                    ->select('cpd.id as cm_pi_details_id', 'cpd.order_id', 'cpd.garments_qty as qty',
                        DB::raw('COALESCE(cpsd.clr_id, cpd.clr_id) as clr_id'),
                        'cpd.consumption', 'cpd.mr_cat_item_id as item_id', 'cpd.pi_id',
                        DB::raw('COALESCE(cpsd.pi_qty, cpd.pi_qty) as pi_qty'),
                        // DB::raw("CONCAT_WS('-',cpd.order_id, COALESCE(cpsd.clr_id, cpd.clr_id)) as group_key"),
                        DB::raw("CONCAT_WS('-',cpd.order_id, cpd.mr_cat_item_id, COALESCE(cpsd.clr_id, cpd.clr_id)) as group_key"),
                        'bm.lc_number', 'bm.file_id')
                    ->groupBy(DB::raw('COALESCE(cpsd.id, cpd.id)'))
                    ->get()
                    ->toArray();
                    // DB::raw("CONCAT_WS('-', gi.mr_buyer_b_id, sad.clr_id, sad.art_id, sad.mr_cat_item_id, sad.unit_id) as ocu_key"),
                $orderInfo = array_merge($orderInfo, $dirGateInOrderInfo);
            }

            // Fetch order information for consignment gate-ins
            if (!empty($importMasterIds)) {
                $consignmentOrderInfo = DB::table('mbmcomm.import_child as ic')
                    ->leftJoin('mbmcomm.import_child_pi as pi', 'ic.id', 'pi.import_child_id')
                    ->leftJoin('mbmcomm.import_child_item_details as pid', 'ic.id', 'pid.import_child_id')
                    ->leftJoin('mbmcomm.btb_child_pi as bcp', 'pi.cm_pi_master_id', 'bcp.cm_pi_master_id')
                    ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                    ->leftJoin('cm_pi_master as cpi', 'pi.cm_pi_master_id', 'cpi.id')
                    ->whereIn('ic.import_id', $importMasterIds)
                    ->select(
                        'pi.cm_pi_details_id',
                        'pi.order_id',
                        'pi.garment_qty as qty',
                        DB::raw('COALESCE(pid.clr_id, pi.clr_id) as clr_id'),
                        'pi.consumption',
                        'pi.mr_cat_item_id as item_id',
                        'pi.cm_pi_master_id as pi_id',
                        DB::raw('COALESCE(pid.pi_qty, pi.pi_qty) as pi_qty'),
                        DB::raw("CONCAT_WS('-', pi.order_id, pi.mr_cat_item_id,COALESCE(pid.clr_id, pi.clr_id)) as group_key"),
                        // DB::raw("CONCAT_WS('-', pi.order_id, COALESCE(pid.clr_id, pi.clr_id)) as group_key"),
                        'bm.lc_number',
                        'bm.file_id',
                        DB::raw('COALESCE(pid.id, pi.id) as coalesced_id')
                    )
                    ->groupBy('pi.order_id', 'clr_id', 'pi.cm_pi_master_id', 'coalesced_id')
                    ->get()->toArray();
                $orderInfo = array_merge($orderInfo, $consignmentOrderInfo);
            }
            $details = collect($orderInfo)->groupBy('group_key');
            $ordIds = collect($orderInfo)->pluck('order_id')->unique()->values();
            $ordIds = collect($query)->pluck('gi_order_id')->merge($ordIds)->unique()->values();
            $orders = DB::table('mr_order_entry as o')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('o.order_id', $ordIds)
                ->select('o.order_code', 'o.order_id', 'o.pcd', 'o.mr_style_stl_id as stl_id', 's.stl_no', 'o.order_qty', 'o.order_delivery_date', 's.mr_season_se_id as se_id')
                ->get()
                ->keyBy('order_id');


            $data = collect([]);
            if (!$query->isEmpty()) {
                // 
                $getPiIds = collect($query)->pluck('pi_id')->unique()->filter()->values();
                $getBookingIds = collect($query)->pluck('booking_master_id')->unique()->filter()->values();
                $getPi = [];
                $getBooking = [];
                if(count($getPiIds) > 0) {
                    $getPi = DB::table('cm_pi_master')
                        ->whereIn('id', $getPiIds)
                        ->pluck('pi_no', 'id');
                }
                if(count($getBookingIds) > 0) {
                    $getBooking = DB::table('mr_booking_masters')
                        ->whereIn('id', $getBookingIds)
                        ->pluck('mr_booking_id', 'id');
                }
                $supplier = supplier_by_id();
                $colors = material_color_by_id();
                $buyers = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
                $uoms = uom_by_id();
                $seasons = DB::table('mr_season')->pluck('se_name', 'se_id');
                $items = item_by_id();
                $unit = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
                $pis = pi_by_id();
                $file = DB::table('cm_file')->pluck('file_no', 'id');
                $articles = article_by_id();
                // DB::raw("CONCAT_WS('-', sad.order_id, sad.mr_cat_item_id, sad.unit_id) as ocu_key"),
                $data = $query->map(function ($q) use ($supplier, $buyers, $uoms, $orders, $colors, $seasons, $details, $items, $pis, $articles, $file, $unit, $getPi, $getBooking) {

                    $pi_details = $details[$q->gi_order_id.'-'.$q->item_id.'-'.$q->gi_clr_id] ?? [];
                    $order_details = $orders[$q->gi_order_id] ?? [];
                    return (array) [
                        "gi_id" => $q->gi_id,
                        "order_gi_id" => $q->gi_id.$q->gi_order_id,
                        "unit_name" => $unit[$q->unit_id]??null,
                        "receive_date" => $q->receive_date,
                        "supplier" => $supplier[$q->mr_supplier_id]->sup_name ?? '',
                        "buyer" => $buyers[$q->mr_buyer_b_id] ?? null,
                        "challan_no" => $q->challan_no,
                        "stl_no" =>  $order_details->stl_no ?? null,
                        "pi_no" => isset($pi_details[0]) && intval($pi_details[0]->pi_id) > 0 && isset($pis[$pi_details[0]->pi_id]) ? $pis[$pi_details[0]->pi_id]['pi_no'] : '',
                        // "pi_no" => $q->pi_id != null?($getPi[$q->pi_id]??null):$q->booking_master_id != null?($getBooking[$q->booking_master_id]??null):'',
                        "lc_number" => isset($pi_details[0])?$pi_details[0]->lc_number:null,
                        "se_id" => isset($order_details->se_id) && $order_details->se_id != null?($seasons[$order_details->se_id]??null):null,
                        "order_code" =>  $order_details->order_code ?? null,
                        "order_qty" =>  $order_details->order_qty ?? $q->receive_qty,
                        "pcd" =>  $order_details->pcd ?? null,
                        "order_delivery_date" =>  $order_details->order_delivery_date ?? null,
                        "consumption" => isset($pi_details[0]) && $pi_details[0]->consumption?$pi_details[0]->consumption:null,
                        "pi_qty" => isset($pi_details[0]) && $pi_details[0]->pi_qty?$pi_details[0]->pi_qty:$q->receive_qty,
                        "file_no" => (isset($pi_details[0]) && isset($pi_details[0]->file_id) && $file[$pi_details[0]->file_id])?$file[$pi_details[0]->file_id]:null,
                        // "item_name" => isset($pi_details[0]) && $pi_details[0]->item_id?$items[$pi_details[0]->item_id]->item_name:'',
                        "item_name" => isset($items[$q->item_id]) ? $items[$q->item_id]->item_name : 'N/A',
                        'description' => null,
                        "color" => $colors[$q->gi_clr_id]->clr_name ?? '',
                        // "art_name" => $articles[$q->art_id]->art_name ?? '',
                        "roll" => $q->roll ?? '',
                        "package" => $q->package,
                        "uom" => $uoms[$q->pkg_uom_id]->measurement_short_name??'',
                        "uom_acc" => $uoms[$q->pi_uom_id]->measurement_short_name??'',
                        "receive_qty" => $q->receive_qty,

                        // add some other fields (omee)
                        "cnt_name" => $q->cnt_name ?? '',
                        "art_name" => $q->art_name ?? '',
                        "po_no" => $q->po_no ?? '',
                        "tape_color" => $q->tape_color ?? '',
                        "shade_name" => $q->shade_name ?? '',
                        "tex_name" => $q->tex_name ?? '',
                        "size" => $q->size ?? '',
                        "size_length" => $q->size_length ?? '',
                        "brand_name" => $q->brand_name ?? '',
                    ];
                })->sortBy('order_gi_id')->values();
            }

            // dd($data);
            return [
                'values' => $data,
                'category' => $input['category'],
                'report_name' => 'ACCESSORIES ITEMS',
                'total_qty' => collect($data)->sum('receive_qty')??0,
            ];
            return $data;
        }
    }
}
