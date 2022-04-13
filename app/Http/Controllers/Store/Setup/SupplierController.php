<?php

namespace App\Http\Controllers\Store\Setup;

use App\Models\Store\Setup\Supplier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $supplier = Supplier::orderBy('id', 'desc')->get();
        return view('store.setup.supplier',compact('supplier'));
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
        // dd($request->all());
        $input = $request->all();
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'address' => 'required',
            'sup_type' => 'required',
            'phone' => 'required'
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        $data['type'] = 'error';
        try {

            $check = Supplier::checkSupplierUnique($input);
            if($check == true){
                $data['message'] = "Supplier Already Exists";
                return $data;
            }

            $supplier = new Supplier();
            $supplier->sup_name = $request->name;
            $supplier->sup_address = $request->address;
            $supplier->phone = $request->phone;
            $supplier->email = $request->email;
            $supplier->sup_type = $request->sup_type;
            $supplier->created_by = auth()->user()->id;
            $supplier->save();
            $last_id = $supplier->id;
            $this->logFileWrite("Supplier Saved", $last_id);
            Cache::forget('store_supplier_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $supplier;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Store\Setup\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show(Supplier $supplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\Setup\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\Setup\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'address' => 'required',
            'sup_type' => 'required',
            'phone' => 'required'
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->sup_name = $request->name;
            $supplier->sup_address = $request->address;
            $supplier->sup_type = $request->sup_type;
            $supplier->phone = $request->phone;
            $supplier->email = $request->email;
            $supplier->save();

            $this->logFileWrite("Supplier Updated", $id);
            Cache::forget('store_supplier_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $supplier;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\Setup\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data['type'] = 'error';
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
