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
        $supplier= DB::table('mr_supplier')
        ->where('status', 1)
        ->pluck('sup_name','sup_id');
        

        return view('merch/setup/booking_terms', compact('supplier'));
    }

    public function bookingTermsStore(Request $request){
        
        //  dd($request->all());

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

    public function bookingTermsEdit($sup_id)
    {
        $supplier= DB::table('mr_supplier')
        ->where('status', 1)
        ->pluck('sup_name','sup_id')
        ->toArray();

        $bookingTerms = DB::table('mr_booking_terms')
        ->select([
            'id',
            'supplier_id',
            'term_title',
            'term_details',
            'status'
            ])
        ->where('supplier_id',$sup_id)
        ->get();
        
        
        //  dd($bookingTerms);
        return view('merch/setup/booking_terms_edit_drawer', compact('supplier','bookingTerms'));
    }

    public function bookingTermsUpdate(Request $request)
    {
            //   dd($request->all());
        $validator = Validator::make($request->all(), [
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
                // update if terms already in the database
            if($request->terms_title_old){
                if (!empty($request->terms_title_old) && is_array($request->terms_title_old)) {


                    for ($i = 0; $i < sizeof($request->terms_title_old); $i++) {
                        $termStatus = isset($input['term_status_old'.$i])?$input['term_status_old'.$i]:0;

                        MrBookingTerms::where('id', $request->term_id[$i])
                            ->update([
                                'term_title' => $request->terms_title_old[$i],
                                'term_details' => $request->terms_details_old[$i],
                                'status' => $termStatus,
                                'updated_by' => auth()->user()->id
                            ]);
                    }
                }
            }
            // delete if deleted
            if($request->remove_id){
                MrBookingTerms::whereIn('id', $request->remove_id)
                    ->delete();
            }
            // create if new
            if($request->terms_title_new){
                if (!empty($request->terms_title_new) && is_array($request->terms_title_new)) {
                    for ($i = 0; $i < sizeof($request->terms_title_new); $i++) {
                        $termStatus = isset($input['term_status_New'.$i])?$input['term_status_New'.$i]:0;
                        $bookingTerms = new MrBookingTerms();
                            $bookingTerms->supplier_id = $request->supplier_id_update;
                            $bookingTerms->created_by = \Auth::User()->id;
                            $bookingTerms->status = $termStatus;
                        if ($request->terms_title_new[$i] != null) {
                            $bookingTerms->term_title =$request->terms_title_new[$i];     
                        }
                        if($request->terms_details_new[$i] != null){
                            $bookingTerms->term_details =$request->terms_details_new[$i]; 
                        }
                        $bookingTerms->save();
    
                    }
                }
            }
            $last_id = DB::getPDO()->lastInsertId();
            $this->logFileWrite("Booking Terms Updated", $last_id);
            
            toastr()->success("Booking Terms Updated Successfully");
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
