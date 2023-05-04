<?php

namespace App\Http\Controllers\Merch\ProformaInvoice;

use App\Repository\Merch\BookingPiRepository;
use App\Services\Merch\BookingPiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator, DB;


class BlockPiController extends Controller
{
    protected $bookingPiService;
    protected $bookingPiRepository;
    public function __construct(BookingPiService $bookingPiService, BookingPiRepository $bookingPiRepository)
    {
        $this->bookingPiService = $bookingPiService;
        $this->bookingPiRepository = $bookingPiRepository;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['buyer'] = buyer_by_id();
        $data['unit'] = unit_by_id();
        $data['supplier'] = supplier_by_id();
        $data['item'] = item_by_id();
        $data['sales_contract'] = DB::table('cm_sales_contract')->get();
        return view('merch.proforma_invoice.block_pi.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $inputField = json_decode($request->inputField, true);
        $validator = Validator::make($inputField, [
            'pi_no' => 'required|unique:cm_pi_master,pi_no',
            'unit_id' => 'required',
            'buyer_id' => 'required',
            'supplier_id' => 'required',
            'total_value' => 'required',
            'contract_id' => 'required',
            'order_ids' => 'required',
            'files.*' => 'mimes:csv,txt,xlx,xls,xlsx,pdf,tif,doc,docx'
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        $validator1 = Validator::make($request->all(), [
            'files.*' => 'mimes:csv,txt,xlx,xls,xlsx,pdf,tif,doc,docx'
        ]);
        if ($validator1->fails()) {
            foreach ($validator1->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        DB::beginTransaction();
        try {
            $inputField = (object) $inputField;

            $cm_pi_master_id = DB::table('cm_pi_master')->insertGetId([
                'pi_no' => $inputField->pi_no,
                'unit_id' => $inputField->unit_id,
                'mr_buyer_b_id' => $inputField->buyer_id,
                'mr_supplier_sup_id' => $inputField->supplier_id,
                'booking_sup_id' => $inputField->supplier_id,
                'total_pi_qty' => $inputField->total_qty ?? null,
                'total_pi_value' => $inputField->total_value,
                'block_remaining_value' => $inputField->total_value,
                'contract_id' => $inputField->contract_id,
                'block_status' => 1,
                'created_by' => auth()->user()->id,
            ]);
            if (isset($inputField->order_ids)) {
                $items = item_by_id();
                foreach ($inputField->order_ids as $order_id) {
                    if (isset($inputField->item_ids)) {
                        foreach ($inputField->item_ids as $item_id) {
                            DB::table('cm_pi_details')->insert([
                                'order_id' => $order_id,
                                'mr_supplier_sup_id' => $inputField->supplier_id,
                                'mr_cat_item_mcat_id' => $items[$item_id]->mcat_id ?? null,
                                'mr_cat_item_id' => $item_id,
                                'pi_id' => $cm_pi_master_id,
                            ]);
                        }
                    }
                }
            }

            foreach ($request->files as $files) {
                foreach ($files as $file) {

                    $filePath = $this->bookingPiService->fileProcess($file);
                    $this->bookingPiRepository->piFileSore($cm_pi_master_id, $filePath, 'PI');
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Block PI insert';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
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
        $data['buyer'] = buyer_by_id();
        $data['unit'] = unit_by_id();
        $data['supplier'] = supplier_by_id();
        $data['item'] = item_by_id();
        $data['sales_contract'] = DB::table('cm_sales_contract')->get();
        $data['pi'] = DB::table('cm_pi_master')->where('id', $id)->first();
        $data['pi_details'] = DB::table('cm_pi_details')->where('pi_id', $id)->get();
        $data['item_ids'] = $data['pi_details']->pluck('mr_cat_item_id')->unique();
        $data['order_ids'] = $data['pi_details']->pluck('order_id')->unique();
        return view('merch.proforma_invoice.block_pi.edit', compact('data'));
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
        $inputField = json_decode($request->inputField, true);
        // dd($inputField);
        $validator = Validator::make($inputField, [
            'pi_no' => 'required|unique:cm_pi_master,pi_no,' . $inputField['id'] . ',id',
            'unit_id' => 'required',
            'buyer_id' => 'required',
            'supplier_id' => 'required',
            'total_value' => 'required',
            'contract_id' => 'required',
            'order_ids' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }
        
        $validator1 = Validator::make($request->all(), [
            'files.*' => 'mimes:csv,txt,xlx,xls,xlsx,pdf,tif,doc,docx'
        ]);
        if ($validator1->fails()) {
            foreach ($validator1->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        DB::beginTransaction();
        try {
            $inputField = (object) $inputField;

            $cm_pi_master_id = $inputField->id;
            $block_child_pi = DB::table('cm_pi_master')->where('id', $cm_pi_master_id)->get();
            $total_pi_value = $block_child_pi->sum('total_pi_value') ?? 0;
            DB::table('cm_pi_master')->where('id', $cm_pi_master_id)->update([
                'pi_no' => $inputField->pi_no,
                'unit_id' => $inputField->unit_id,
                'mr_buyer_b_id' => $inputField->buyer_id,
                'mr_supplier_sup_id' => $inputField->supplier_id,
                'booking_sup_id' => $inputField->supplier_id,
                'total_pi_qty' => $inputField->total_qty ?? null,
                'total_pi_value' => $inputField->total_value,
                'block_remaining_value' => $inputField->total_value - $total_pi_value,
                'contract_id' => $inputField->contract_id,
                'block_status' => 1,
                'updated_by' => auth()->user()->id,
            ]);
            DB::table('cm_pi_details')->where('pi_id', $cm_pi_master_id)->delete();
            if (isset($inputField->order_ids)) {
                $items = item_by_id();
                foreach ($inputField->order_ids as $order_id) {
                    if (isset($inputField->item_ids)) {
                        foreach ($inputField->item_ids as $item_id) {
                            DB::table('cm_pi_details')->insert([
                                'order_id' => $order_id,
                                'mr_supplier_sup_id' => $inputField->supplier_id,
                                'mr_cat_item_mcat_id' => $items[$item_id]->mcat_id ?? null,
                                'mr_cat_item_id' => $item_id,
                                'pi_id' => $cm_pi_master_id,
                            ]);
                        }
                    }
                }
            }

            foreach ($request->files as $files) {
                foreach ($files as $file) {

                    $filePath = $this->bookingPiService->fileProcess($file);
                    $this->bookingPiRepository->piFileSore($cm_pi_master_id, $filePath, 'PI');
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Block PI Update';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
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
    public function get_contract_wise_order($id)
    {
        try {
            $data['order'] = DB::table('mr_order_entry')->where('sales_contract_id', $id)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function get_block_pi()
    {
        try {
            $data['block_pi'] = DB::table('cm_pi_master')->where('block_status', 1)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
