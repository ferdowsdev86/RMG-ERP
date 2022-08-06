<?php

namespace App\Http\Controllers\Compliance;

use DB, Cache,Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Compliance\ComplianceItemModel;
use App\Models\Compliance\ComplianceItemDependency;
use App\Models\Compliance\ComplianceSubCategoryModel;


class ItemController extends Controller
{

    public function index()
    {
        
        $data['sub_categories'] = ComplianceSubCategoryModel::get();
        $item_dependencies = ComplianceItemDependency::select('dependency_id','item_id')->get();

        $data['item_list'] = collect(DB::table('compliance_item_models as i')
        ->select('i.*','s.sub_category_name')
        ->leftJoin('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
        ->orderByDesc('i.id')
        ->get())->map(function($q) use ($item_dependencies){
            $q->dependencies = [];
            if(!$item_dependencies->isEmpty())
            {
                $dependencies = collect($item_dependencies)->groupBy('item_id')->map(function($q){
                    return $q->pluck('dependency_id')->all();
                })->all();
                $q->dependencies = isset($dependencies[$q->id]) ? $dependencies[$q->id] : [];
            }
            return $q;
        });
        // dd($data['item_list']);
        return view('compliance.item',compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function item_list()
    {
        $items = ComplianceItemModel::orderBy('id','asc')->orderBy('sub_category_id','asc')->get();
        return response()->json($items);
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

        $validator = Validator::make($request->all(),[
            'sub_category_id' => 'required',
            'name' => 'required|unique:compliance_item_models,name',

        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {

            $item = ComplianceItemModel::create(collect($request->all())->except('dependecies','id')->merge([
                'created_by' => auth()->user()->id
            ])->all());

            if(count($request->dependecies) > 0)
            {
                $item->item_dependency()->sync($request->dependecies);
            }
            $item_dependencies = ComplianceItemDependency::get();
            $value = DB::table('compliance_item_models as i')
            ->select('i.*','s.sub_category_name')
            ->leftJoin('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
            ->where('i.id',$item->id)
            ->first();
            if(!$item_dependencies->isEmpty())
            {
                $dependencies = collect($item_dependencies)->pluck('dependency_id','item_id')->all();
                $value->dependencies = isset($dependencies[$value->id]) ? $dependencies[$value->id] : [];
            }
            $data['value'] = $value;
            $data['status'] = true;
            $data['message']= 'Successfully Created';
            $this->logFileWrite("Item Saved", $item->id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            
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
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'sub_category' => 'required'
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }else{
            $check_item_code = ComplianceItemModel::where('id', '!=' , $id)->where('name',$request->name)->where('sub_category_id',$request->sub_category)->first();
            if($check_item_code){
                $data['message'][] = 'This SubCategory, Item Name Already exist!';
                return $data;
            }
        }

        try {
            $item = ComplianceItemModel::findOrFail($id);
            $item->sub_category_id = $request->sub_category;
            $item->name = $request->name;
            $item->description = $request->description;
            $item->save();

            $this->logFileWrite("Item Updated", $id);
            // Cache::forget('store_item_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $subcategory = DB::table('compliance_sub_category_models')->get();
            $item->sub_category_name=$subcategory->where('id',$item->sub_category_id)->first()->sub_category_name??null;
            $data['value'] = $item;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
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
        $data['type'] = 'error';
        try {
            $item = ComplianceItemModel::findOrFail($id);
            $item->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
