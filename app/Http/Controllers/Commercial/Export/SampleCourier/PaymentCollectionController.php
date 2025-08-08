<?php

namespace App\Http\Controllers\Commercial\Export\SampleCourier;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB,Excel;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class PaymentCollectionController extends Controller{
    
    public function index(){
        $data = [
            'units'  => unit_by_id()->values(),
            'buyers' => buyer_by_id()->values(),
            'couriers' => $this->get_couriers()
        ];

        return view('commercial.export.sample-courier.payment-collection', compact('data'));
    }

    public function getInfo(Request $req){
        $type = $req->type;
        $data = $req->data;
        $qry = DB::table('mr_sample_courier as msc')
        ->where($type, 'like', '%'.$data.'%')
        ->select(
            'msc.*'
        )
        ->get();
        return $qry;
    }

    public function getData(Request $req){
        $qry = DB::table('mr_sample_courier as msc')
        ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
        ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        ->leftJoin('mr_country as mc', 'mc.cnt_id', 'msc.destination_id')
        ->leftJoin('users as u', 'u.id', 'msc.created_by')
        ->leftJoin('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'msc.courier_company_id')
        ->where('msc.payment_receive_from_buyer', 1)
        ->when($req->shipper_id, function($q) use ($req){
            $q->whereIn('msc.shipper_id', [$req->shipper_id]);
        })
        ->when($req->receiver_id, function($q) use ($req){
            $q->whereIn('msc.receiver_id', [$req->receiver_id]);
        })
        ->when($req->courier_id, function($q) use ($req){
            $q->where('msc.courier_company_id', $req->courier_id);
        })
        ->when($req->way_bill_number, function($q) use ($req){
            $q->where('msc.way_bill_number', $req->way_bill_number);
        })
        ->when($req->invoice_number, function($q) use ($req){
            $q->where('msc.invoice_number', $req->invoice_number);
        })
        ->select(
            'msc.*',
            'unit.hr_unit_short_name as shipper',
            'buyer.b_shortname as buyer',
            'mc.cnt_name as destination',
            'scsn.short_name as courier',
            'u.name as invoice_created_by',
            'u.associate_id'
        )
        ->latest();

        if ($req->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($req->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $req->per_page;
        }

        $qry = $qry->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function get_couriers(){
        return DB::table('mbmcomm.setup_shipping_company_name as sscn')
        ->join('mbmcomm.courier_charges as cc', 'cc.courier_id', 'sscn.id')
        ->select(
            'sscn.id',
            'sscn.short_name as courier_code'
        )
        ->groupBy('cc.courier_id')
        ->get();
    }
}