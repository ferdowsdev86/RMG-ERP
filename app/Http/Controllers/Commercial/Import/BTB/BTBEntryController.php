<?php

namespace App\Http\Controllers\Commercial\Import\BTB;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB, ACL, DataTables, Auth, Validator;

class BTBEntryController extends Controller
{

    public function showForm(Request $request,$id)
    {
     try {
            $paymentTypeList= DB::table('mbmcomm.setup_lc_payment_type')->orderBy('type_name','asc') ->pluck('type_name', 'id');
            $incoterm_List= DB::table('mbmcomm.setup_inco_term')->orderBy('name','asc')->pluck('name', 'id');
            $period_List= DB::table('mbmcomm.setup_period')->orderBy('period_days','asc')->pluck('period_days', 'id');
            $from_the_date_of= DB::table('mbmcomm.setup_btb_from_date')->orderBy('name','asc')->pluck('name', 'id');
            $lc_type_list= DB::table('mbmcomm.setup_lc_type')->orderBy('lc_type_name','asc')->pluck('lc_type_name', 'id');
            $CurrencyId= DB::table('mbmcomm.setup_currency')->orderBy('currency_name','asc')->pluck('currency_name', 'id');

            $PiMasterData= DB::table('mbmcomm.pi_forwarding_details_view AS a')
            ->select([
              'a.id',
              'a.supplier_sup_id',
              'a.sup_name' ,
              'a.unit_id',
              'a.hr_unit_short_name as hr_unit_name',
              'a.file_no_id',
              'a.file_number',
              'a.ship_mode',
              'a.currency_id',
              'a.buyer_name',
              'a.pi_category',
              'a.ref_no',
              'a.payment_type_id',
              'a.inco_term_id'
            ])
            ->where('a.id',$id)
            ->groupBy('a.inco_term_id','payment_type_id','ref_no','a.id','a.supplier_sup_id','a.sup_name' ,'a.unit_id' ,'a.hr_unit_name' ,'a.file_no_id' ,'a.ship_mode','a.file_number','a.currency_id','a.buyer_name','a.pi_category')
            ->first();


            $PiFowardingMasterData= DB::table('mbmcomm.pi_forwarding_master')
            ->select([
              'id',
              'ref_no',
              'file_id',
              'supplier_sup_id',
              'payment_type_id',
              'lc_status',
              'inco_term_id',
              'lc_amount',
              'currency_id',
              'remarks',
              'insurance_no',
              'cover_date',
              'lca_no',
              'shipment_date',
              'expiry_date',
              'period_id',
              'from_date_id',
              'lc_type_id',
              'interest_flag'
            ])
            ->where('id',$id)
            ->first();

            $PiFowardingChild=DB::table('mbmcomm.pi_forwarding_child AS a')
            ->select(
              'a.id',
              'a.pi_forwarding_master_id',
              'a.pi_master_id'
            )
            ->where('a.pi_forwarding_master_id',$PiFowardingMasterData->id)
            ->get();


            $PiFowardingId = array_column($PiFowardingChild->toArray(), 'pi_master_id'); 


            $PiQuantity= DB::table('mbm_hr_merch.mr_pi_details_view AS a')
            ->select([
              'a.id',
              'a.pi_no',
              'a.pi_date',
              'a.pi_category',
              'a.ship_mode',
              'a.currency'
              ,DB::raw('sum(a.order_qty) as order_qty')
              ,DB::raw('sum(a.req_qty) as req_qty')
              ,DB::raw('sum(a.pi_qty) as pi_qty')
              ,DB::raw('sum(nvl(a.pi_value,0)) as pi_value')
            ])
            ->where('a.mr_supplier_sup_id',$PiFowardingMasterData->supplier_sup_id)
            ->where('a.unit_id',$PiMasterData->unit_id)
            ->where('a.file_no_id',$PiFowardingMasterData->file_id)
            // ->whereNotIn('', DB::table('mbmcomm.btb_child_details')->pluck('pi_forwarding_master_id')->toArray())
            ->groupBy('a.pi_no','a.pi_date','a.pi_category' ,'a.ship_mode' ,'a.currency','a.id')
            ->orderBy('a.pi_no','asc')
            ->get();

            return view('commercial/import/BTB/btb_create_form',compact('paymentTypeList','incoterm_List',
            'period_List','from_the_date_of','lc_type_list','PiMasterData','CurrencyId','PiQuantity','PiFowardingMasterData','PiFowardingId'));

          } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
          }   
    }

    


}
