<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use App\Models\Inventory\MrSupplier;
use Illuminate\Http\Request;
use App\Models\Merch\ThreadTexConsumptionMaster;
use App\Models\Merch\ThreadTexConsumptionChild;
use App\Models\Merch\MrThreadBrand;
use DB, Validator;


class ThreadTexConsumptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        // $data['colors'] = material_color_by_id();
       // $data['suppliers'] = supplier_by_id();

        $data['colors'] = collect(material_color_by_id())->where('status',1)->keyBy('clr_id');
        $data['suppliers'] = collect(supplier_by_id())->where('status',1)->keyBy('sup_id');

        $data['buyers'] = collect(buyer_by_id())->whereIn('b_id', auth()->user()->buyer_permissions())
        ->all();

        $data['shades'] = DB::table('mr_supplier_shades as a')
            ->leftJoin('mr_supplier as b', 'a.supplier_id', 'b.sup_id')
            ->select('a.id', 'a.supplier_id', 'b.sup_name', DB::raw("CONCAT(a.shade_name,'-',b.sup_name) AS shade_name"))
            ->get();

        $data['tex_list'] = DB::table('mr_tex_count as a')
            ->leftJoin('mr_supplier as b', 'a.supplier_id', 'b.sup_id')
            ->leftJoin('mr_buyer as byr', 'a.b_id', 'byr.b_id')
           ->select('a.id','b.sup_id', DB::raw("CONCAT(CONCAT(a.tex_name,'-',a.tex_type,'-',byr.b_shortname),'-',b.sup_name) AS tex_name"))
            ->whereIn('a.b_id', auth()->user()->buyer_permissions())
            ->get();

        $data['thread_brands'] = MrThreadBrand::get();

        $data['items'] = ThreadTexConsumptionMaster::select('clr_id','shade_id','type','remarks','mr_supplier_id',DB::raw("CONCAT_WS('-', clr_id, mr_supplier_id) as group_key"))->orderBy('id', 'desc')->get();

//        $data['items'] = $data['items']->groupBy('mr_supplier_id');
        $data['items'] = $data['items']->groupBy('group_key');
  //      dd($data['items'][3098]);
        $data['remarks'] = DB::table('thread_tex_consumption_remarks')->pluck('remarks');
        $items = [];
        foreach ($data['items'] as $key => $value) {

            $numItems = count($value);
            $i = 0;
            $shade_name = '';

            foreach ($value as $shade) {
                $shade_name .= collect($data['shades'])->where('id', $shade->shade_id)->where('supplier_id', $value->first()->mr_supplier_id)->first()->shade_name ?? '---';
                if (++$i != $numItems) {
                    $shade_name .= ',';
                }
            }

            $supplier = collect($data['shades'])->where('supplier_id', $value->first()->mr_supplier_id)->first();

            $items[] = [
                'clr_id' => $value->first()->clr_id ?? null,
                'clr_name' => $data['colors'][$value->first()->clr_id]->clr_name ?? null,
                'shade_name' => $shade_name,
                'mr_supplier_id' => $value->first()->mr_supplier_id ?? '',
                'mr_supplier_name' => $data['suppliers'][$value->first()->mr_supplier_id]->sup_name ?? null,
            ];
        }

        $data['items'] = $items;



        return view("merch.setup.thread_tex_consumption", compact("data"));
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        $data["status"] = false;

        $validator = Validator::make(
            $request->all(),
            [
                "clr_id" => "required",
                // "shade_id" => "required|unique:thread_tex_consumption_master,shade_id," . null . ",id,clr_id," . $request->clr_id,

            ]
        // , [
        //     'shade_id.unique' => 'Color & Shade must be Unique',
        // ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {
            $shade_ids = [];
            // commons
            foreach ($request->commons as $common) {

                $thread_tex_consumption_master = new ThreadTexConsumptionMaster();
                $thread_tex_consumption_master->clr_id = $request->clr_id;
                $thread_tex_consumption_master->mr_supplier_id = $request->mr_supplier_id;
                $thread_tex_consumption_master->shade_id = $common['shade_id'] ?? null;
                $thread_tex_consumption_master->remarks = $common['remarks'] ?? null;
                $thread_tex_consumption_master->type = 1;
                $thread_tex_consumption_master->created_by = auth()->id();
                $thread_tex_consumption_master->save();

                foreach ($common['tex_and_consumptions'] as $t_a_c) {
                    $thread_tex_consumption_child = new ThreadTexConsumptionChild();
                    $thread_tex_consumption_child->t_t_c_master_id = $thread_tex_consumption_master->id;
                    $thread_tex_consumption_child->tex_id = $t_a_c['tex_id'] ?? null;
                    $thread_tex_consumption_child->brand_id = $t_a_c['thread_brand_id'] ?? null;
                    $thread_tex_consumption_child->consumption = $t_a_c['consumption'] ?? null;
                    $thread_tex_consumption_child->save();
                }
                $shade_ids[] = $common['shade_id'] ?? null;
            }

            // additional
            foreach ($request->additional as $additional) {

                $thread_tex_consumption_master = new ThreadTexConsumptionMaster();
                $thread_tex_consumption_master->clr_id = $request->clr_id;
                $thread_tex_consumption_master->mr_supplier_id = $request->mr_supplier_id;
                $thread_tex_consumption_master->shade_id = $additional['shade_id'] ?? null;
                $thread_tex_consumption_master->remarks = $additional['remarks'] ?? null;
                $thread_tex_consumption_master->type = 2;
                $thread_tex_consumption_master->created_by = auth()->id();
                $thread_tex_consumption_master->save();

                foreach ($additional['tex_and_consumptions'] as $t_a_c) {
                    $thread_tex_consumption_child = new ThreadTexConsumptionChild();
                    $thread_tex_consumption_child->t_t_c_master_id = $thread_tex_consumption_master->id;
                    $thread_tex_consumption_child->tex_id = $t_a_c['tex_id'] ?? null;
                    $thread_tex_consumption_child->brand_id = $t_a_c['thread_brand_id'] ?? null;
                    $thread_tex_consumption_child->consumption = $t_a_c['consumption'] ?? null;
                    $thread_tex_consumption_child->save();
                }
                $shade_ids[] = $additional['shade_id'] ?? null;
            }

            $return_data = (object)[];
            $return_data->clr_name = material_color_by_id()[$request->clr_id]->clr_name ?? null;
            $return_data->clr_id = $request->clr_id ?? null;

            $numItems = count($shade_ids);
            $i = 0;
            $shade_name = '';

            $shades = DB::table('mr_supplier_shades as a')
            ->leftJoin('mr_supplier as b', 'a.supplier_id', 'b.sup_id')
            ->select(DB::raw("CONCAT(a.shade_name,'-',b.sup_name) AS shade_name"))
            ->whereIn('a.id',$shade_ids)
            ->pluck('shade_name');

             $shades = array_values( (array) $shades);

            $shade_name = implode(",",$shades[0]);

            $supplier = MrSupplier::where('sup_id', $request->mr_supplier_id)->first();
            $return_data->mr_supplier_id = $supplier->sup_id ?? null;
            $return_data->mr_supplier_name = $supplier->sup_name ?? null;
            $return_data->shade_name = $shade_name ?? null;

            $data["status"] = true;
            $data["message"] = "Data Saved Successfully";
            $data["value"] = $return_data;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $data["status"] = false;
        try {
            $thread_tex_consumption_master = ThreadTexConsumptionMaster::with('tex_and_consumptions')->where('id', $id)->get();

            $data['brand_id'] = $thread_tex_consumption_master->first()->tex_and_consumptions->first()->brand_id ?? '';
            $data['mr_supplier_id'] = $thread_tex_consumption_master->first()->mr_supplier_id ?? '';
            $data['commons'] = $thread_tex_consumption_master->where('type', 1);
            $data['additional'] = $thread_tex_consumption_master->where('type', 2);

            $data["status"] = true;
        } catch (\Throwable $th) {
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data["status"] = false;

        $validator = Validator::make($request->all(), [
            "clr_id" => "required|unique:thread_tex_consumption_master,clr_id," . $request->prev_clr_id . ",clr_id",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {

            $thread_tex_consumption_master_ids = ThreadTexConsumptionMaster::where('clr_id', $request->prev_clr_id)->where('mr_supplier_id', $request->mr_supplier_id)->pluck('id');
            $new_thread_tex_consumption_master_ids = [];

            $thread_tex_consumption_child_ids = ThreadTexConsumptionChild::whereIn('t_t_c_master_id', $thread_tex_consumption_master_ids)->pluck('id');
            $new_thread_tex_consumption_child_ids = [];

            $shade_ids = [];
            foreach ($request->commons as $common) {

                $new_thread_tex_consumption_master_ids[] = $common['id'] ?? null;

                $thread_tex_consumption_master = ThreadTexConsumptionMaster::updateOrCreate(
                    ['id' => $common['id'] ?? null],
                    [
                        'clr_id' => $request->clr_id,
                        'shade_id' => $common['shade_id'] ?? null,
                        'mr_supplier_id' => $request->mr_supplier_id ?? null,
                        'remarks' => $common['remarks'] ?? null,
                        'type' => 1,
                        'updated_by' => auth()->id(),
                    ]
                );


                foreach ($common['tex_and_consumptions'] as $t_a_c) {
                    $new_thread_tex_consumption_child_ids[] = $t_a_c['id'] ?? null;

                    $thread_tex_consumption_child = ThreadTexConsumptionChild::updateOrCreate(
                        ['id' => $t_a_c['id'] ?? null],
                        [
                            't_t_c_master_id' => $thread_tex_consumption_master->id,
                            'tex_id' => $t_a_c['tex_id'] ?? null,
                            'brand_id' => $t_a_c['thread_brand_id'] ?? null,
                            'consumption' => $t_a_c['consumption'] ?? null,
                        ]
                    );
                }
                $shade_ids[] = $common['shade_id'] ?? null;
            }

            // additional
            foreach ($request->additional as $additional) {
                $new_thread_tex_consumption_master_ids[] = $additional['id'] ?? null;

                $thread_tex_consumption_master = ThreadTexConsumptionMaster::updateOrCreate(
                    ['id' => $additional['id'] ?? null],
                    [
                        'clr_id' => $request->clr_id,
                        'shade_id' => $additional['shade_id'] ?? null,
                        'remarks' => $additional['remarks'] ?? null,
                        'type' => 2,
                        'updated_by' => auth()->user()->id,
                    ]
                );


                foreach ($additional['tex_and_consumptions'] as $t_a_c) {
                    $new_thread_tex_consumption_child_ids[] = $t_a_c['id'] ?? null;

                    $thread_tex_consumption_child = ThreadTexConsumptionChild::updateOrCreate(
                        ['id' => $t_a_c['id'] ?? null],
                        [
                            't_t_c_master_id' => $thread_tex_consumption_master->id,
                            'tex_id' => $t_a_c['tex_id'] ?? null,
                            'brand_id' => $t_a_c['thread_brand_id'] ?? null,
                            'consumption' => $t_a_c['consumption'] ?? null,
                        ]
                    );
                }
                $shade_ids[] = $additional['shade_id'] ?? null;
            }

            $removed_thread_tex_consumption_master_ids = array_diff($thread_tex_consumption_master_ids->toArray(), $new_thread_tex_consumption_master_ids);
            ThreadTexConsumptionMaster::whereIn('id', $removed_thread_tex_consumption_master_ids)->delete();

            $removed_thread_tex_consumption_child_ids = array_diff($thread_tex_consumption_child_ids->toArray(), $new_thread_tex_consumption_child_ids);
            ThreadTexConsumptionChild::whereIn('id', $removed_thread_tex_consumption_child_ids)->delete();

            $return_data = (object)[];
            $return_data->clr_name = material_color_by_id()[$request->clr_id]->clr_name ?? null;
            $return_data->clr_id = $request->clr_id ?? null;

            $numItems = count($shade_ids);
            $i = 0;
            $shade_name = '';


            $shades = DB::table('mr_supplier_shades as a')
            ->leftJoin('mr_supplier as b', 'a.supplier_id', 'b.sup_id')
            ->select(DB::raw("CONCAT(a.shade_name,'-',b.sup_name) AS shade_name"))
            ->whereIn('a.id',$shade_ids)
            ->pluck('shade_name');

            $shades = array_values( (array) $shades);
            $shade_name = implode(",",$shades[0]);

            $supplier = MrSupplier::where('sup_id', $request->mr_supplier_id)->first();
            $return_data->mr_supplier_id = $supplier->sup_id ?? null;
            $return_data->mr_supplier_name = $supplier->sup_name ?? null;
            $return_data->shade_name = $shade_name ?? null;

            $data["status"] = true;
            $data["message"] = "Data Update Successfully";
            $data["value"] = $return_data;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data["type"] = "error";
        try {
            $thread_tex_consumption_master_ids = ThreadTexConsumptionMaster::where('clr_id', $id)->pluck('id');


            ThreadTexConsumptionChild::whereIn('t_t_c_master_id', $thread_tex_consumption_master_ids)->delete();
            ThreadTexConsumptionMaster::whereIn('id', $thread_tex_consumption_master_ids)->delete();


            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function checkColorExistence(Request $request)
    {
        $data["status"] = false;
        try {
            $thread_tex_consumption_master = ThreadTexConsumptionMaster::where(['clr_id' => $request->clr_id, 'mr_supplier_id' => $request->mr_supplier_id])->exists();

            $data["status"] = $thread_tex_consumption_master;
            if ($thread_tex_consumption_master) {
                $data["message"] = 'Same Color & Supplier already exist. please edit';
            }
        } catch (\Throwable $th) {
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function get_supplier_by_id()
    {
        $data["status"] = false;
        try {
            $data["status"] = true;
            $data['value'] = collect(supplier_by_id())->where('status', 1)->values();
        } catch (\Throwable $th) {
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function get_data(Request $request)
    {
       $data["status"] = false;
       try {
           $thread_tex_consumption_master = ThreadTexConsumptionMaster::with('tex_and_consumptions')->where('clr_id', $request->clr_id)->where('mr_supplier_id', $request->supplier_id)->get();
           $data['brand_id'] = $thread_tex_consumption_master->first()->tex_and_consumptions->first()->brand_id ?? '';
           $data['mr_supplier_id'] = $thread_tex_consumption_master->first()->mr_supplier_id ?? '';
           $data['commons'] = $thread_tex_consumption_master->where('type', 1);
           $data['additional'] = $thread_tex_consumption_master->where('type', 2);

           $data["status"] = true;
       } catch (\Throwable $th) {
           $data["message"] = $th->getMessage();
       }

       return response()->json($data);
    }

    public function storeRemarks(Request $request)
    {
        $data['status'] = 'error';
        try {
            if(!DB::table('thread_tex_consumption_remarks')->where('remarks', $request->remarks)->exists())
            {
                $result = DB::table('thread_tex_consumption_remarks')->insert(['remarks' => $request->remarks]);
                if($result)
                {
                    $data['remarks'] = DB::table('thread_tex_consumption_remarks')->pluck('remarks');
                    $data['status'] = 'success';
                    $data['message'] = 'New remarks added successfully';
                }else{
                    $data['message'] = 'Something went wrong';
                }
            }else{
                $data['message'] = 'Remarks already exists';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
