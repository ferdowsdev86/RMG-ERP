<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\PassbookVolume;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Cache,Validator;
use App\Services\Common\CommonService;


class PassbookVolumeController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $unit = collect(unit_by_id())->values();
       // $passBookVolume = PassbookVolume::with(['unit'])->orderBy('id', 'desc')->get();
        $passBookVolume =[];
        return view('commercial.setup.passbook_volume',compact('unit','passBookVolume'));
    }
    public function list(Request $request)
    {
        $query = PassbookVolume::with(['unit']);
        return $this->commService->sortPaginate($query, $request);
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
        $validator= Validator::make($request->all(),[
            'unit' => 'required',
            'page_no' => 'required',
            'volume_no' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);
        }
        $data['type'] = 'error';

        try {
            $pass_book_volume = new PassbookVolume();
            $pass_book_volume->unit_id = $request->unit;
            $pass_book_volume->page_no = $request->page_no;
            $pass_book_volume->volume_no = $request->volume_no;
            $pass_book_volume->created_by = auth()->user()->id;
            $pass_book_volume->save();
            $last_id  = $pass_book_volume->id;
            $this->logFileWrite("Pass Book Volume Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $passBookVolume = PassbookVolume::with(['unit'])->orderBy('id', 'desc')->first();
            $data['value'] = $passBookVolume;
            Cache::forget('unit_by_id');
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = $e->errorInfo[2];
              }else{
                $data['message'] = $e->getMessage();
              }
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\PassbookVolume  $passbookVolume
     * @return \Illuminate\Http\Response
     */
    public function show(PassbookVolume $passbookVolume)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\PassbookVolume  $passbookVolume
     * @return \Illuminate\Http\Response
     */
    public function edit(PassbookVolume $passbookVolume)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\PassbookVolume  $passbookVolume
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PassbookVolume $passbookVolume)
    {
        // dd($request->all());
        $validator= Validator::make($request->all(),[
            'unit' => 'required',
            'page_no' => 'required',
            'volume_no' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);

        }
        $data['type'] = 'error';
        try {
            
            $pass_book_volume = PassbookVolume::find($request->id);
            $pass_book_volume->unit_id = $request->unit;
            $pass_book_volume->page_no = $request->page_no;
            $pass_book_volume->volume_no = $request->volume_no;
            $pass_book_volume->updated_by = auth()->user()->id;
            $pass_book_volume->save();
            $id = $request->id;
            $this->logFileWrite("Passbook volume Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $passBookVolume = PassbookVolume::with(['unit'])->where('id',$request->id)->get();
            $data['value'] = $passBookVolume;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = $e->errorInfo[2];
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\PassbookVolume  $passbookVolume
     * @return \Illuminate\Http\Response
     */
    public function destroy(PassbookVolume $passbookVolume)
    {
        $data['type'] = 'error';
        try {
            $pass_book_volume = PassbookVolume::findOrFail($passbookVolume->id);
            $pass_book_volume->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
