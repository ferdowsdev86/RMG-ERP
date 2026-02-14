<?php
namespace App\Http\Controllers\MachineInventory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\Style;
use App\Models\Merch\ThreadStyleWiseSupplier;
use App\Models\Merch\ThreadSupplierWiseColor;

class ThreadTexConsumptionController extends Controller
{
    public function index()
    {
        $data['suppliers'] = DB::table('mr_supplier')->whereIn('sup_id',[787,72,614])->select('sup_id','sup_name')->get();
        $data['shades'] = DB::table('mr_supplier_shades')->select('id','shade_name','supplier_id')->whereIn('supplier_id',[787,72,614])->whereNull('deleted_at')->get()->groupBy('supplier_id');
        $data['texes'] = DB::table('mr_tex_count')->select('id','tex_name','length','price','supplier_id','tex_type','dcore_price','b_id',
        DB::raw("CONCAT(tex_name,' (',length,'M)',' - ',tex_type) as label"))->whereIn('supplier_id',[787,72,614])->whereNull('deleted_at')->get()->groupBy(['b_id','supplier_id']);
        $data['brands'] = DB::table('mr_thread_brand')->select('id','name')->get();
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_name')->get()->keyBy('b_id');
        return view('machine_inventory.setup.thread-tex-consumption',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mr_style as s')
        ->leftJoin('thread_style_wise_suppliers as tsws','tsws.stl_id','s.stl_id')
        ->leftJoin('mr_supplier as su','tsws.supplier_id','su.sup_id')
        ->leftJoin('thread_supplier_wise_colors as tswc','tsws.id','tswc.tsws_id')
        ->leftJoin('mr_material_color as c','tswc.clr_id','c.clr_id')
        ->leftJoin('users as u','tsws.created_by','u.id')
        ->leftJoin('users as m','s.created_by','m.id')
        ->leftJoin('mr_season as ms','s.mr_season_se_id','ms.se_id')
        ->selectRaw("s.stl_id,CONCAT_WS(' ',s.stl_no,ms.se_name) as stl_no,s.mr_buyer_b_id as buyer_id,
        GROUP_CONCAT(DISTINCT su.sup_name SEPARATOR ', ') as sup_name,
        GROUP_CONCAT(DISTINCT CONCAT_WS(' | ',c.clr_name,c.clr_addt_name) SEPARATOR ', ') as clr_name,
        u.name as creator,m.name as merchant,s.thread_library_status")
        ->whereIn('s.thread_library_status',[1,2,3])
        ->whereIn('s.ie_unit_id',auth()->user()->unit_permissions())
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('s.stl_no', 'like', "%{$request->search}%")
                ->orWhere('c.clr_name', 'like', "%{$request->search}%")
                ->orWhere('c.clr_addt_name', 'like', "%{$request->search}%")
                ->orWhere('su.sup_name', 'like', "%{$request->search}%")
                ->orWhere('ms.se_name', 'like', "%{$request->search}%");
            });
        })
        ->when(isset($request->stl_no) && !empty($request->stl_no), function ($q) use ($request) {
            $q->where('s.stl_no', 'like', "%{$request->stl_no}%");
        })
        ->when(isset($request->buyer_id) && !empty($request->buyer_id), function ($q) use ($request) {
            $q->where('s.mr_buyer_b_id',$request->buyer_id);
        })
        ->when(isset($request->sup_name) && !empty($request->sup_name), function ($q) use ($request) {
            $q->havingRaw("GROUP_CONCAT(DISTINCT su.sup_name SEPARATOR ', ') LIKE ?",["%{$request->sup_name}%"]);
        })
        ->when(isset($request->clr_name) && !empty($request->clr_name), function ($q) use ($request) {
            $q->havingRaw("GROUP_CONCAT(DISTINCT CONCAT_WS(' | ',c.clr_name,c.clr_addt_name) SEPARATOR ', ') LIKE ?",["%{$request->clr_name}%"]);
        })
        ->groupBy('s.stl_id')
        ->orderBy('s.thread_library_status','asc');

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

    public function colorList(int $stl_id)
    {
        $style_colors = DB::table('mr_style_color as sc')
        ->join('mr_material_color as c','sc.clr_id','c.clr_id')
        ->selectRaw("c.clr_id,CONCAT_WS(' | ',REPLACE(REPLACE(clr_name, ',', ''),'+',''),REPLACE(REPLACE(clr_addt_name, ',', ''),'+',''), ' (Style Color)') as clr_name")
        ->where('sc.stl_id',$stl_id)
        ->whereNotNull('c.clr_name')
        ->groupBy('c.clr_id')
        ->get();

        $po_color = DB::table('mr_purchase_order as po')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->selectRaw("c.clr_id,CONCAT_WS(' | ',REPLACE(REPLACE(clr_name, ',', ''),'+',''),REPLACE(REPLACE(clr_addt_name, ',', ''),'+',''), ' (PO Color)') as clr_name")
        ->where('o.mr_style_stl_id',$stl_id)
        ->whereNotNull('c.clr_name')
        ->groupBy('c.clr_id')
        ->get();

        $colors = collect($po_color)->merge($style_colors)->unique('clr_id')->filter()->values()->toArray();
        return response()->json($colors);

    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $counter = 0;
            foreach ($request->stl_data as $supplier) {
                if(!ThreadStyleWiseSupplier::where(['stl_id' => $request->stl_id,'supplier_id' => $supplier['sup_id']])->exists())
                {
                    $tsws = ThreadStyleWiseSupplier::create([
                        'stl_id' => $request->stl_id,
                        'supplier_id' => $supplier['sup_id'],
                        'created_by' => auth()->user()->id
                    ]);
                    if($tsws)
                    {
                        $counter++;
                        $color_data = [];
                        $date = date('Y-m-d H:i:s');
                        foreach ($supplier['colors'] as $color) {
                            $color_data[] = [
                                'tsws_id' => $tsws->id,
                                'clr_id'  => $color['clr_id'],
                                'color_data' => json_encode($color['shades']),
                                'created_at' => $date
                            ];
                        }
                        if(count($color_data) > 0)
                        {
                            ThreadSupplierWiseColor::insert($color_data);
                        }

                    }
                }else{
                    $data['message'] = 'This style and supplier data already exist';
                }

            }
            if($counter == count($request->stl_data))
            {
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved successfully';
            }else{
                DB::rollBack();
                $data['message'] = 'Somerthing wrong!';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show($id)
    {
        // Code to display a specific thread tex consumption record
    }

    public function edit($id)
    {
        $data =  DB::table('thread_style_wise_suppliers as tsws')
        ->join('thread_supplier_wise_colors as tswc','tsws.id','tswc.tsws_id')
        ->where('tsws.stl_id',$id)
        ->selectRaw("tsws.id,tsws.supplier_id as sup_id,tswc.id as tswc_id,tswc.clr_id,tswc.color_data")
        ->get()->groupBy('sup_id')->map(function($q){
            return [
                'id'     => $q->first()->id,
                'sup_id' => $q->first()->sup_id,
                'colors' => $q->map(function($c,$ckey){
                    return [
                        'id' => $c->tswc_id,
                        'clr_id' => $c->clr_id,
                        'expand' => $ckey == 0 ? true : false,
                        'shades' => json_decode($c->color_data)
                    ];
                })->values()->all()
            ];
        })->values()->all();
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $counter = 0;
            $new_tsws_id = [];
        
            foreach ($request->stl_data as $supplier) {
                if(isset($supplier['id']) && !empty($supplier['id']))
                {
                    if(!ThreadStyleWiseSupplier::where([['stl_id',$request->stl_id],['supplier_id', $supplier['sup_id']],['id','<>',$supplier['id']]])->exists())
                    {
                        $tsws = ThreadStyleWiseSupplier::findOrFail($supplier['id']);
                        if($tsws)
                        {
                            $tsws->update([ 'supplier_id' => $supplier['sup_id'],'updated_by' => auth()->user()->id]);
                            $new_tsws_id[] = $tsws->id;
                            $counter++;
                            $color_data = [];
                            $new_tswc_id = [];
                            $date = date('Y-m-d H:i:s');

                            foreach ($supplier['colors'] as $color) {
                                if(isset($color['id']) && !empty($color['id']))
                                {
                                    $tswc = ThreadSupplierWiseColor::findOrFail($color['id']);
                                    $tswc->update([
                                        'clr_id'  => $color['clr_id'],
                                        'color_data' => json_encode($color['shades']),
                                        'updated_at' => $date
                                    ]);
                                    $new_tswc_id[] = $tswc->id;
                                }else{
                                    $tswc = ThreadSupplierWiseColor::create([
                                        'tsws_id' => $tsws->id,
                                        'clr_id'  => $color['clr_id'],
                                        'color_data' => json_encode($color['shades']),
                                        'created_at' => $date
                                    ]);
                                    $new_tswc_id[] = $tswc->id;
                                }
                            }
                            if(count($new_tswc_id) > 0)
                            {
                                ThreadSupplierWiseColor::where('tsws_id',$tsws->id)->whereNotIn('id',$new_tswc_id)->delete();
                            }
                        }
                    }else{
                        DB::rollBack();
                        $data['message'] = 'This style and supplier data already exist';
                    }
                }else{
                    if(!ThreadStyleWiseSupplier::where([['stl_id',$request->stl_id],['supplier_id', $supplier['sup_id']]])->exists())
                    {
                        $tsws = ThreadStyleWiseSupplier::create([
                            'stl_id' => $request->stl_id,
                            'supplier_id' => $supplier['sup_id'],
                            'created_by' => auth()->user()->id
                        ]);
                        if($tsws)
                        {
                            $new_tsws_id[] = $tsws->id;
                            $counter++;
                            $date = date('Y-m-d H:i:s');
                            foreach ($supplier['colors'] as $color) {
                                $color_data[] = [
                                    'tsws_id' => $tsws->id,
                                    'clr_id'  => $color['clr_id'],
                                    'color_data' => json_encode($color['shades']),
                                    'created_at' => $date
                                ];
                            }
                            if(count($color_data) > 0)
                            {
                                ThreadSupplierWiseColor::insert($color_data);
                            }
                        }
                    }else{

                        DB::rollBack();
                        $data['message'] = 'This style and supplier data already exist';
                    }
                }

            }
            if(count($new_tsws_id) > 0)
            {
                $tsws_data = ThreadStyleWiseSupplier::where('stl_id',$request->stl_id)->whereNotIn('id',$new_tsws_id)->get();
                if(!$tsws_data->isEmpty())
                {
                    ThreadSupplierWiseColor::whereIn('tsws_id',collect($tsws_data)->pluck('id')->all())->delete();
                    ThreadStyleWiseSupplier::whereIn('id',collect($tsws_data)->pluck('id')->all())->delete();
                }
            }
            // dd($counter,count($request->stl_data));
            if($counter == count($request->stl_data))
            {
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved successfully';
            }else{
                DB::rollBack();
                $data['message'] = 'Somerthing wrong!';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function updateStatus($stl_id)
    {
        $data['status'] = 'error';
        $result = Style::findOrFail($stl_id)->update(['thread_library_status' => 2]);
        if($result)
        {
            $data['status'] = 'success';
            $data['message'] = 'Sent to merchandiser successfully';
        }else{
            $data['message'] = 'Failed to send';
        }
        return response()->json($data);
    }


}
