<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\MrNotifyPartyContact;
use App\Models\Merch\MrBuyerNotifyParty;
use App\Services\Common\CommonService;
use Validator,DB;

class BuyerNotifyContactsController extends Controller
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
       //$data['notifyContact'] = MrNotifyPartyContact::with('notify_party')->orderBy('id', 'desc')->get();
       $data['notifyContact'] = [];
       $data['notifyParty'] = MrBuyerNotifyParty::get();
       return view('commercial.setup.buyer_notify_contact',compact('data'));
    }

    public function list(Request $request)
    {
     $query = MrNotifyPartyContact::with('notify_party');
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
       $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "notify_party_id" => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            $getId = array();
            
            foreach($request->contact_information as $x => $val) 
            {
                if(DB::table('mr_notify_party_contacts')->where([['notify_party_id',$request->notify_party_id],['name',$val['name']]])->exists())
                {
                    $data["message"] = "This record already used!";
                    return $data;
                }else{
                    $validator = Validator::make($val,[
                        "name" => 'required'
                    ]);
            
                    if ($validator->fails()) {
                        foreach ($validator->errors()->all() as $message) {
                            $data["message"][] = $message;
                        }
                        return $data;
                    }
                }
                $NotifyPartyContact = new MrNotifyPartyContact();
                $NotifyPartyContact->notify_party_id = $request->notify_party_id;
                $NotifyPartyContact->name = $val['name'];
                $NotifyPartyContact->contact_no = $val['contact_no'];
                $NotifyPartyContact->address = $val['address'];
                $NotifyPartyContact->created_by = auth()->user()->id;
                $NotifyPartyContact->created_at = date('Y-m-d H:i:s');
                $NotifyPartyContact->save();
                $getId[] = $NotifyPartyContact->id;
              }
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = MrNotifyPartyContact::with('notify_party')
            ->whereIn('id', $getId)
            ->where('notify_party_id',$NotifyPartyContact->notify_party_id)
            ->get();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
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
          $input = $request->all();
          $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "notify_party_id" => 'required',
            "name" => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mr_notify_party_contacts')->where([['name',$request->name],['notify_party_id',$request->notify_party_id],['id','<>',$id]])->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }
          DB::beginTransaction();
          try {
              $notifyPartyContact = MrNotifyPartyContact::find($id);
              $notifyPartyContact->update(collect($request->all())->except(['id','index'])->merge([
                  'updated_by'=>auth()->user()->id
              ])->all());
              $data['status'] = true;
              $data['message'] = 'Data Update Successfully';
              $data["value"] = MrNotifyPartyContact::with('notify_party')->findOrFail($notifyPartyContact->id);
              DB::commit();
          } catch (\Throwable $th) {
              DB::rollback();
              $data['message'] = $th->getMessage();
          }
          return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $notifyPartyContact["type"] = "error";
        try {
            $notifyPartyContact = MrNotifyPartyContact::findOrFail($id);
            $notifyPartyContact->delete();
            $notifyPartyContact["type"] = "success";
            $notifyPartyContact["message"] = "Successfully Deleted";
            return response($notifyPartyContact);
        } catch (\Exception $e) {
            $file["message"] = $e->getMessage();
            return response($notifyPartyContact);
        }
    }
}
