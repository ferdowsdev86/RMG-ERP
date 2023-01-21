<?php

namespace App\Http\Controllers;

use Validator, DB, PDF;
use Illuminate\Http\Request;
use App\Models\GlobalSetting\Bank;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\Branch;
use App\Models\Commercial\BankTermsConditions;


class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['bank'] = Bank::with('branch')->orderByDesc('id')->get();
        $data['superAdmin'] = (auth()->user()->hasRole('Super Admin')) ? true : false;

        $data['bank_add'] = false;
        $data['bank_edit'] = false;
        $data['bank_delete'] = false;
        $data['bank_view'] = false;
        $data['bank_tc'] = false;
        $data['bank_branch'] = false;

        if(auth()->user()->hasRole('Super Admin'))
        {
			$data['bank_add'] = true;
            $data['bank_edit'] = true;
            $data['bank_delete'] = true;
            $data['bank_view'] = true;
            $data['bank_tc'] = true;
            $data['bank_branch'] = true;
        }

        if(auth()->user()->canany(['Bank Add']))
        {
            $data['bank_add'] = true;
        }
        if(auth()->user()->canany(['Bank Edit']))
        {
            $data['bank_edit'] = true;
        }
		 if(auth()->user()->canany(['Bank Delete']))
        {
            $data['bank_delete'] = true;
        }
        if(auth()->user()->canany(['Bank View']))
        {
            $data['bank_view'] = true;
        }
        if(auth()->user()->canany(['Bank TC']))
        {
            $data['bank_tc'] = true;
        }
        if(auth()->user()->canany(['Bank Branch']))
        {
            $data['bank_branch'] = true;
        }
        return view('general_setting.bank-account', compact('data'));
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
            "bank_name" => "required",
            "short_code" => "required",
            "type"=>"required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();

        $check = Bank::checkUniqueBank($input);
        if ($check == true) {
            $data["message"] = "Bank Already Exists";
            return $data;
        }
        try {

            $bank = Bank::create(collect($request->all())->except(['branch_informtion'])->all());
            $branch_info = [];
            foreach($request->branch_informtion as $branch) {
                $branch_info[] = collect($branch)->except(['id','bank_id'])->merge(['bank_id'=>$bank->id])->all();
            }
            if(count($branch_info) > 0)
            {

                Branch::insert($branch_info);
            }
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = Bank::with("branch")->findOrFail($bank->id);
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

        $data['status'] = false;
        DB::beginTransaction();
        try {
            $bank = Bank::with('branch')->find($id);
            $bank->update(collect($request->all())->except(['id','branch_informtion','index'])->merge([
                'updated_by'=>auth()->user()->id,
                'updated_at'=> date('Y-m-d H:i:s')
            ])->all());

            foreach($request->branch_informtion as $val){

                if($val['id']==null){
                            DB::table('bank_branch')->insert([
                                'bank_id' => $id,
                                'branch_code' =>$val['branch_code'],
                                'branch_name' => $val['branch_name'],
                                'routing_no' => $val['routing_no'],
                                'swift_code' => $val['swift_code'],
                                'address' => $val['address'],
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);

                }else{
                    $branch = Branch::findOrFail($val['id']);
                    $branch->bank_id = $val['bank_id'];
                    $branch->branch_code = $val['branch_code'];
                    $branch->branch_name = $val['branch_name'];
                    $branch->routing_no = $val['routing_no'];
                    $branch->status = $val['status'];
                    $branch->swift_code = $val['swift_code'];
                    $branch->address = $val['address'];
                    $branch->updated_by = auth()->user()->id;
                    $branch->updated_at = date('Y-m-d H:i:s');
                    $branch->save();
                }

            }
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = Bank::with("branch")->findOrFail($id);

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
        $data["type"] = "error";
        try {
            $bank = Bank::findOrFail($id);
            $bank->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }

    public function bank_terms_conditions($id)
    {
        $bank_terms_conditions = DB::table('mbmcomm.bank_terms_conditions as tc')
        ->leftJoin('bank as b','tc.bank_id','b.id')
        ->where('bank_id',$id)
        ->select('tc.id','b.bank_name','tc.bank_id','tc.title','tc.description')
        ->get();
        return response()->json($bank_terms_conditions);
    }
    public function bank_terms_conditions_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $bank_id = $input[0]['bank_id'];
            $bank_terms_conditions =  DB::table('mbmcomm.bank_terms_conditions')->where('bank_id',$bank_id)->select('id')->get();
            $bank_old_tc    = !$bank_terms_conditions->isEmpty() ?  collect($bank_terms_conditions)->pluck('id')->all() : [];
            $bank_new_tc    = collect($request)->pluck('id')->all();
            $bank_remove_tc = array_diff($bank_old_tc,$bank_new_tc);
            foreach ($input as $key => $value) {
                if($value['id'])
                {
                    BankTermsConditions::findOrFail($value['id'])->update([
                        'bank_id' => $bank_id,
                        'title'   => $value['title'],
                        'description'   => $value['description'],
                    ]);
                }else{
                    BankTermsConditions::create([
                        'bank_id' => $bank_id,
                        'title'   => $value['title'],
                        'description'   => $value['description'],
                    ]);
                }

            }
            $data['type'] = 'success';
            $data['message'] = 'Data has been saved successfully';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
