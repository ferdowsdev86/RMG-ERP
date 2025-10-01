<?php

namespace App\Http\Controllers\Merch\Setup;

use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\MrThreadBrand;
use App\Http\Controllers\Controller;
use App\Models\Inventory\MrSupplier;
use App\Models\Merch\ThreadTexConsumptionChild;
use App\Models\Merch\ThreadTexConsumptionMaster;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

use function PHPSTORM_META\type;

class ThreadTexConsumptionController extends Controller
{
    public function attributes()
    {
        $data['colors'] = collect(material_color_by_id())->where('status',1)->keyBy('clr_id');
        $data['suppliers'] = collect(supplier_by_id())->where('status',1)->keyBy('sup_id');
        $data['buyers'] = collect(buyer_by_id())->whereIn('b_id', auth()->user()->buyer_permissions())
        ->all();
        $data['shades'] = DB::table('mr_supplier_shades as a')
            ->leftJoin('mr_supplier as b', 'a.supplier_id', 'b.sup_id')
            ->select('a.id', 'a.supplier_id', 'b.sup_name', DB::raw("CONCAT(a.shade_name,' | ',b.sup_name) AS shade_name"))
            ->whereNull('a.deleted_at')
            ->get();
        $data['tex_list'] = DB::table('mr_tex_count as a')
            ->leftJoin('mr_supplier as b', 'a.supplier_id', 'b.sup_id')
            ->leftJoin('mr_buyer as byr', 'a.b_id', 'byr.b_id')
            ->select('a.id','b.sup_id', DB::raw("CONCAT(a.tex_name,' (',a.tex_type,') | ',byr.b_shortname,' | ',b.sup_name) AS tex_name"))
            ->whereIn('a.b_id', auth()->user()->buyer_permissions())
            ->get();
        $data['thread_brands'] = MrThreadBrand::get();
        $data['items'] = ThreadTexConsumptionMaster::select('clr_id','shade_id','type','remarks','mr_supplier_id',DB::raw("CONCAT_WS('-', clr_id, mr_supplier_id) as group_key"))->orderBy('id', 'desc')->get();
        $data['items'] = $data['items']->groupBy('group_key');
        $data['remarks'] = DB::table('thread_tex_consumption_remarks')->pluck('remarks');
        return response()->json($data);
    }
    public function index()
    {
        return view("merch.setup.thread_tex_consumption");
    }

    public function dataTable(Request $request)
    {
        $query = DB::table("thread_tex_consumption_master as m")
        ->join('mr_material_color as c','m.clr_id','c.clr_id')
        ->join('mr_supplier as s','m.mr_supplier_id','s.sup_id')
        ->join('mr_supplier_shades as sd','m.shade_id','sd.id')
        ->selectRaw("m.clr_id,c.clr_name,m.mr_supplier_id,s.sup_name,
        GROUP_CONCAT(DISTINCT sd.shade_name SEPARATOR ', ') as shade_name,GROUP_CONCAT(DISTINCT m.id SEPARATOR ',') as ids")
        ->whereNull('m.deleted_at')
        ->groupBy(["m.clr_id","m.mr_supplier_id"])
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('c.clr_name', 'like', "%{$request->search}%")
                ->orWhere('s.sup_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('clr_name'), function ($q) use ($request) {
            $q->where('c.clr_name', 'like', "%{$request->clr_name}%");
        })
       ->when($request->filled('shade_name'), function ($q) use ($request) {
            $q->havingRaw("GROUP_CONCAT(sd.shade_name SEPARATOR ', ') LIKE ?", ["%{$request->shade_name}%"]);
        })

        ->when($request->filled('mr_supplier_id'), function ($q) use ($request) {
            $q->where('m.mr_supplier_id', $request->mr_supplier_id);
        })
        ->orderBy('m.id','desc');
        
         if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);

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
            }



            $data["status"] = true;
            $data["message"] = "Data Saved Successfully";
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }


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

    public function update(Request $request)
    {
        $data["status"] = 'error';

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
            // $commonShadeIds = collect($request->commons)->pluck('shade_id');
            // $duplicates = $commonShadeIds->duplicates();
         
            // if ($duplicates->isNotEmpty()) {
            //     // Duplicate shades found
            //     return response()->json([
            //         'status'  => 'error',
            //         'message' => 'In common duplicate shade(s) found'
            //     ]);
            // }
            // $additionalShadeIds = collect($request->additional)->pluck('shade_id');
            // $duplicates = $additionalShadeIds->duplicates();

            // if ($duplicates->isNotEmpty()) {
            //     // Duplicate shades found
            //     return response()->json([
            //         'status'  => 'error',
            //         'message' => 'In additional duplicate shade(s) found'
            //     ]);
            // }
            $old_master_ids = explode(',', $request->ids);
            $new_master_ids = array_merge(collect($request->commons)->pluck('id')->toArray(),collect($request->additional)->pluck('id')->toArray());
            $deleted_master_ids = array_diff($old_master_ids, $new_master_ids);
            ThreadTexConsumptionChild::whereIn('t_t_c_master_id', $deleted_master_ids)->delete();
            ThreadTexConsumptionMaster::whereIn('id', $deleted_master_ids)->delete();
            if(count($request->commons) > 0)
            {
                foreach ($request->commons as $key => $common) {
                    $thread_tex_consumption_master = ThreadTexConsumptionMaster::updateOrCreate(
                        ['id' => $common['id'] ?? null,'type' => 1],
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
                }
            }

            if(count($request->additional) > 0){
                foreach ($request->additional as $key => $additional) {
                    
                    $thread_tex_consumption_master = ThreadTexConsumptionMaster::updateOrCreate(
                        ['id' => $additional['id'] ?? null,'type' => 2],
                        [
                            'clr_id' => $request->clr_id,
                            'shade_id' => $additional['shade_id'] ?? null,
                            'mr_supplier_id' => $request->mr_supplier_id ?? null,
                            'remarks' => $additional['remarks'] ?? null,
                            'type' => 2,
                            'updated_by' => auth()->user()->id,
                        ]
                    );
                    foreach ($additional['tex_and_consumptions'] as $t_a_c) {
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
                }
            }
            DB::commit();
            $data["status"] = 'success';
            $data["message"] = "Data Update Successfully";
           
        } catch (\Exception $th) {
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

           $thread_tex_consumption_master = ThreadTexConsumptionMaster::with('tex_and_consumptions')->whereIn('id', explode(',', $request->ids))->get();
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
