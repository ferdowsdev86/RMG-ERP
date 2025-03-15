<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Merch\MrSupplierShade;
use Validator, DB, Cache;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;


class SupplierShadeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('merch.setup.supplier_shade');
    }

    public function attributes()
    {
        $data['supplier_list'] = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
        return response()->json($data);
    }

    public function indexList(Request $request)
    {

        $query = MrSupplierShade::with('supplier')
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";

                $q->where('shade_name', 'like', $searchValue)
                    ->orWhereHas('supplier', function ($supplierQuery) use ($searchValue) {
                        $supplierQuery->where('sup_name', 'like', $searchValue);
                    });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                $q->orderByDesc('id');
            });


        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $results = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($results);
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
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "supplier_id" => 'required'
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

            if (collect($request->shade)->duplicates('shade_name')->isNotEmpty()) {
                $data["message"] = "Duplicate record entry!";
                return $data;
            }

            foreach ($request->shade as $x => $val) {
                if (DB::table('mr_supplier_shades')->where([['supplier_id', $request->supplier_id], ['shade_name', $val['shade_name']]])->exists()) {
                    $data["message"] = "This record already used!";
                    return $data;
                } else {
                    $validator = Validator::make($val, [
                        "shade_name" => 'required'
                    ]);

                    if ($validator->fails()) {
                        foreach ($validator->errors()->all() as $message) {
                            $data["message"][] = $message;
                        }
                        return $data;
                    }
                }
                $SupplierShade = new MrSupplierShade();
                $SupplierShade->supplier_id = $request->supplier_id;
                $SupplierShade->shade_name = $val['shade_name'];
                $SupplierShade->created_by = auth()->user()->id;
                $SupplierShade->created_at = date('Y-m-d H:i:s');
                $SupplierShade->save();
                $getId[] = $SupplierShade->id;
            }
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = MrSupplierShade::with('supplier')
                ->whereIn('id', $getId)
                ->where('supplier_id', $request->supplier_id)
                ->get();
            $data['shades'] = DB::table('mr_supplier_shades as a')
                ->leftJoin('mr_supplier as b', 'a.supplier_id', 'b.sup_id')
                ->select('a.id', 'a.supplier_id', 'b.sup_name', DB::raw("CONCAT(a.shade_name,'-',b.sup_name) AS shade_name"))
                ->get();

            if (Cache::has('thread_shade_by_id')) {
                Cache::forget('thread_shade_by_id');
            }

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
            "supplier_id" => 'required'

        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        } else {
            if (DB::table('mr_supplier_shades')->where([['supplier_id', $request->supplier_id], ['shade_name', $request->shade_name], ['id', '<>', $id]])->exists()) {
                $data["message"] = "This record already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $supplierShade = MrSupplierShade::find($id);
            $supplierShade->update(collect($request->all())->except(['id', 'index', 'shade'])->merge([
                'updated_by' => auth()->user()->id
            ])->all());
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = MrSupplierShade::with('supplier')->findOrFail($supplierShade->id);
            if (Cache::has('thread_shade_by_id')) {
                Cache::forget('thread_shade_by_id');
            }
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
        //
        $supplierShade["type"] = "error";
        try {
            $supplierShade = MrSupplierShade::findOrFail($id);
            $supplierShade->delete();
            if (Cache::has('thread_shade_by_id')) {
                Cache::forget('thread_shade_by_id');
            }
            $supplierShade["type"] = "success";
            $supplierShade["message"] = "Successfully Deleted";
            return response($supplierShade);
        } catch (\Exception $e) {
            $supplierShade["message"] = $e->getMessage();
            return response($supplierShade);
        }
    }
}
