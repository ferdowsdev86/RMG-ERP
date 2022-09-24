<?php

namespace App\Http\Controllers\Commercial\Export\ShipmentSchedule;

use DateTime;
use stdClass;
use DB, Excel;
use Illuminate\Http\Request;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Exports\Commercial\CommercialShipmentScheduleExport;
use App\Http\Resources\Merchandise\ShipmentScheduleResource;

class ShipmentScheduleController extends Controller
{
    public function index(){

        $data['units']       = DB::table('hr_unit')->get();
        $data['buyers']         = collect(buyer_by_id())->map(function ($buyer) {
                                    return collect($buyer)->only(['b_id', 'b_name']);
                                })->values();
        $data['brands']         = DB::table('mr_brand')->select('br_id', 'br_name')->get();
        $data['styles']         = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
        $data['orders']         = DB::table('mr_order_entry')
                                    ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                                    ->select('order_id','order_code')
                                    ->get();
        $data['po_list'] = DB::table('mr_purchase_order')->select('po_id','po_no')->whereNotNull('po_no')->whereNotNull('po_qty')->where('sent_commercial',1)->get();
        return view('commercial.export.shipment_schedule.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd($request->date_type);
            $limit = 15;
            if($request->has('limit') && !empty($request->limit))
            {
                $limit = $request->limit == "All" ? -1 : $request->limit;
            }
            $from_date = $to_date = "";
            if($request->date_type == 'week')
            {
                if($request->has('week')){
                    if(!empty($request->week))
                    {
                        $year = (int) explode('-W',$request->week)[0];
                        $week = (int) explode('-W',$request->week)[1];
                        $week_dates = $this->getStartAndEndDate($week,$year);
                        $from_date = $week_dates['week_start'];
                        $to_date = $week_dates['week_end'];
                    }
                }
                
            }else{
                if($request->has('from_date') && $request->has('to_date'))
                {
                    if(!empty($request->from_date) && !empty($request->to_date))
                    {
                        $from_date = $request->from_date;
                        $to_date = $request->to_date;
                    }
                }
            }

            $unit = $request->has('unit') && !empty($request->unit) ? $request->unit : [];
            $buyer = $request->has('buyer') && !empty($request->buyer) ? $request->buyer : [];
            $brand = $request->has('brand') && !empty($request->brand) ? $request->brand : [];
            $style = $request->has('style') && !empty($request->style) ? $request->style : [];
            $order = $request->has('order') && !empty($request->order) ? $request->order : [];
            $po_id = $request->has('po_id') && !empty($request->po_id) ? $request->po_id : [];
            // dd($request->all());
            // dd($unit, $buyer,$brand,$style,$order,$po_id);
            // dd(PurchaseOrder::where('sent_commercial',1)->paginate(15));
            $po_data = DB::table('mr_purchase_order as a')
            ->select('a.po_id',
                'e.hr_unit_short_name as unit',
                'b.order_code as order_no',
                'd.b_name as buyer','b.mr_buyer_b_id as b_id',
                'c.stl_no as style',
                'a.po_no',
                'cnt.cnt_name as country','a.country_address',
                'a.po_qty',
                'mc.clr_name as color_name',
                'f.br_name as brand',
                'a.po_qty as color_qty',
                'a.po_ex_fty as final_inspection_date',
                DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
                'a.po_ex_fty','a.carton_qty','a.carton_size',
                'g.cm',
                'g.buyer_fob as fob',
                'c.stl_smv as smv',
                'wsh.unit_price as wash')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
            ->leftJoin('mr_material_color as mc', 'a.clr_id','=','mc.clr_id')
            ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
            ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
            ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
            ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
            ->leftJoin('users as u', 'a.sent_by', '=', 'u.id')
            ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
                $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                    ->where('wsh.mr_operation_opr_id', 9)
                    ->where('wsh.opr_type', 2);
            })
            ->where('a.sent_commercial',1)
            ->when(count($unit) > 0, function($q) use ($unit){
                $q->whereIn('b.unit_id',$unit);
            })
            ->when(count($buyer) > 0, function($q) use ($buyer){
                $q->whereIn('b.mr_buyer_b_id',$buyer);
            })
            ->when(count($brand) > 0, function($q) use ($brand){
                $q->whereIn('b.mr_brand_br_id',$brand);
            })
            ->when(count($style) > 0, function($q) use ($style){
                $q->whereIn('b.mr_style_stl_id',$style);
            })
            ->when(count($order) > 0, function($q) use ($order){
                $q->whereIn('a.mr_order_entry_order_id',$order);
            })
            ->when(count($po_id) > 0, function($q) use ($po_id){
                $q->whereIn('a.po_id',$po_id);
            })
            ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                $q->whereBetween('a.po_ex_fty',[$from_date,$to_date]);
            })
            ->orderByDesc('a.po_ex_fty')
            ->orderByDesc('a.po_id');

            if($limit == -1)
            {
                $po_data = $po_data->get();
                $data['total_po_qty'] = collect($po_data)->sum('po_qty');
                $data['total_cm'] = collect($po_data)->sum('cm');
                $data['total_wash'] = collect($po_data)->sum('wash');
                $data['total_fob'] = collect($po_data)->sum('fob');
                $data['unit'] = count($po_data) > 0 ? rtrim(implode(', ',collect($po_data)->pluck('unit')->unique()->all()),',') : '';
            }else{
                $po_data = $po_data->paginate($limit);

                $poData = tap($po_data,function($q){
                    $collection = $q->getCollection();
                    $q->total_po_qty =  collect($collection)->sum('po_qty');
                    $q->total_cm =  collect($collection)->sum('cm');
                    $q->total_wash =  collect($collection)->sum('wash');
                    $q->total_fob =  collect($collection)->sum('fob');
                    $q->total_fob =  collect($collection)->sum('fob');
                    $q->unit = count($collection) > 0 ? rtrim(implode(', ',collect($collection)->pluck('unit')->unique()->all()),',') : '';
                    return $q;
                });

                $data['total_po_qty'] = $poData->total_po_qty;
                $data['total_cm'] = $poData->total_cm;
                $data['total_wash'] = $poData->total_wash;
                $data['total_fob'] = $poData->total_fob;
                $data['unit'] = $poData->unit;
            }

            
            if ($request->has('excel') && $request->excel == 'download') {
                $data['type'] = 'success';
                $data['report'] = ShipmentScheduleResource::collection($po_data);
                $filename = date('ymd').'_Shipment_Schedule_Report.xlsx';
                return Excel::download(new CommercialShipmentScheduleExport($data), $filename);
            }
            return ShipmentScheduleResource::collection($po_data);

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
            return response()->json($data);
        }
        
    }

    protected function getStartAndEndDate($week, $year) {
        $dto = new DateTime();
        $dto->setISODate($year, $week);
        $ret['week_start'] = $dto->format('Y-m-d');
        $dto->modify('+6 days');
        $ret['week_end'] = $dto->format('Y-m-d');
        return $ret;
    }
}
