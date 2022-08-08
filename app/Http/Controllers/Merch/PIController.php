<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\MrFile;
use App\Repository\Merch\BookingPiRepository;
use App\Services\Merch\BookingPiService;
use DB, Validator;
use Illuminate\Http\Request;

class PIController extends Controller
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
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        
        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->values();
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');

        return view('merch.pi.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = json_decode($request->inputs);

        $result['type'] = 'error';
        $validator = Validator::make(collect($input)->all(), [
            'pi_no' => 'required',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $result['message'][] = $message;
            }
            return $result;
        }
        return $this->bookingPiService->piStoreProcess($request);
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
        $pi = CmPiMaster::findOrFail($id);
        $piDetails = DB::table('cm_pi_details as p')
            ->select('p.*', 'p.clr_id as mr_material_color_id', 'c.tex_count as texcount', 'c.extra_percent')
            ->leftjoin('mr_order_bom_costing_booking as c', 'p.mr_order_bom_costing_booking_id', 'c.id')
            ->where('pi_id', $id)
            ->get();
        // dd($piDetails);
        $piDetails = $this->bookingPiService->getItemInfos($piDetails);
        
        return $piDetails;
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

    public function bookingInfo(Request $request)
    {
        return $this->bookingPiService->bookingInfo($request);
    }

    public function selectedBook(Request $request)
    {
        return $this->bookingPiService->selectedItemBookingInfo($request);
    }

    public function piFile($id)
    {
        try {
            $valeus['subject_id'] = $id;
            $valeus['subject_type'] = 'PI';
            $fileName = MrFile::files($valeus);
            return view('merch.pi.pi_files', compact('fileName', 'id'));
        } catch (\Exception $e) {
            return 'error';
        }
    }

    public function piFileStore(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $validatedData = $request->validate([
                'files' => 'required',
                'files.*' => 'mimes:csv,txt,xlx,xls,pdf'
            ]);

            if($request->TotalFiles > 0)
            {  
                for ($x = 0; $x < $request->TotalFiles; $x++) 
                {
                    if ($request->hasFile('files'.$x)) 
                    {
                        $file = $request->file('files'.$x);
                        $filePath = $this->bookingPiService->fileProcess($file);
                        $this->bookingPiRepository->piFileSore($request->pi_id, $filePath, 'PI');
                    }
                }
                DB::commit();
                $data['message'] = 'File Save Successfully!';
                $data['type'] = 'success';
            }
            else
            {
               $data['message'] = 'No file choose!';
            }
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
