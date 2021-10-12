<?php

namespace App\Http\Controllers\Merch\Setup;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\MrBookingTerms;
use Validator,DB;

class MrBookingTermsController extends Controller
{
    public function index()
    {
        //     $supplier= DB::table('mr_supplier')
        //   ->leftJoin('mr_country', 'mr_country.cnt_id', 'mr_supplier.cnt_id')
        //   ->pluck(DB::raw('CONCAT_WS(" - ", sup_name, cnt_name) AS sup_name'), 'sup_id');

        
        $supplier= DB::table('mr_supplier')
        ->pluck('sup_name','sup_id');
        

        return view('merch/setup/booking_terms', compact('supplier'));
    }

    public function bookingTermsStore(Request $request){
        
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required',
            'terms_title.*' => 'required',
            'terms_details.*' => 'required'

        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                toastr()->error($message);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        
        DB::beginTransaction();
        try {
            $input = $request->all();

            if (!empty($request->terms_title) && is_array($request->terms_title)) {
                for ($i = 0; $i < sizeof($request->terms_title); $i++) {
                    $termStatus = isset($input['term_status_'.$i])?$input['term_status_'.$i]:0;
                        $bookingTerms = new MrBookingTerms();
                        $bookingTerms->supplier_id = $request->supplier_id;
                        $bookingTerms->created_by = \Auth::User()->id;
                        $bookingTerms->status = $termStatus;
                    if ($request->terms_title[$i] != null) {
                        $bookingTerms->term_title =$request->terms_title[$i];     
                    }
                    if($request->terms_details[$i] != null){
                        $bookingTerms->term_details =$request->terms_details[$i]; 
                    }
                    $bookingTerms->save();
                }
            }
            

            
            $last_id = DB::getPDO()->lastInsertId();
            $this->logFileWrite("Booking Terms Saved", $last_id);
            
            toastr()->success("Booking Terms Saved Successfully");
            DB::commit();
            return back();

        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
        
    }
}
