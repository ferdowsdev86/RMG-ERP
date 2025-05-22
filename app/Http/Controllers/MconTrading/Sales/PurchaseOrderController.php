<?php

namespace App\Http\Controllers\MconTrading\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MconTrading\SalesPo;
use App\Models\MconTrading\SalesPoDetails;
use App\Models\MconTrading\Product;
use Facade\FlareClient\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;


class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response`
     */
    public function index(Request $request)
    {
        $data = [];

         return view('mcontrading.sales.index', compact('data'));
       
    }
    public function dataList(Request $request){
        $query = DB::table("mcontrading.sales_po as sp")
                ->leftJoin('mcontrading.customers as c', 'sp.customer_id', '=', 'c.id')
                ->leftJoin('pms.warehouses as w', 'sp.warehouse_id', '=', 'w.id')
                ->leftJoin('users as u', 'sp.created_by', '=', 'u.id')
                ->select(
                    "sp.*",
                    'c.name as customer_name',
                    'w.name as warehouse_name',
                    'u.name as created_by',
                    DB::raw("DATE_FORMAT(sp.created_at, '%d %M %Y %H:%i %p') as created_at"),
                    DB::raw("DATE_FORMAT(sp.po_date, '%d %M %Y') as po_date")
                )
                ->where('w.unit_id', 20)

                ->when($request->filled('search'), function ($q) use ($request) {
                    $searchValue = "%{$request->search}%";
                    $q->where(function ($q) use ($searchValue) {
                        $q->where('sp.po_code', 'like', $searchValue)
                        ->orWhere('c.name', 'like', $searchValue)
                        ->orWhere('w.name', 'like', $searchValue)
                        ->orWhere('u.name', 'like', $searchValue);
                    });
                })

                ->when($request->filled('orderBy'), function ($q) use ($request) {
                    $q->orderBy($request->get('orderBy'), $request->get('orderDir', 'asc'));
                }, function ($q) {
                    $q->orderByDesc('sp.id');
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
        $data['warehouse_list'] = DB::table('pms.warehouses')
            ->select('id', 'code', 'name')
            ->where('unit_id', 20)
            ->get();

        $data['customers'] = DB::table('mcontrading.customers')
            ->select('id','name','mobile_no')
            ->get();

        $data['categoriesList'] = DB::table('pms.categories')
            ->select('id','name')
            // ->where('type', 'type')
            ->get();
        
        $data['productsList'] = DB::table('pms.products as p')->leftJoin('pms.product_units as pu', 'p.product_unit_id', '=', 'pu.id')
                                ->select('p.id','p.category_id','p.product_unit_id','pu.unit_name','p.sku','p.name', 'p.unit_price','p.tax')
            ->get();
        // dd( $data['productsList']);    

        return view('mcontrading.sales.po_create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    public function store(Request $request)
    {
        $validated = $request->validate([
            'po_date' => 'required|date',
            'customer_id' => 'required|integer',
            'warehouse_id' => 'required|integer',
            'total_amount' => 'required|numeric',
            'vat_amount' => 'nullable|numeric',
            'discount_amount' => 'nullable|numeric',
            'net_amount' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $po = SalesPo::create([
                'po_code' => $this->poCodeGenerator(),
                'po_date' => $request->po_date,
                'customer_id' => $request->customer_id,
                'warehouse_id' => $request->warehouse_id,
                'unit_id' => auth()->user()->unit_id,
                'total_amount'=> $request->total_amount,
                'vat_amount' => $request->vat_amount,
                'discount_amount' => $request->discount_amount,
                'net_amount' => $request->net_amount,
                'created_by'  => auth()->user()->id,
            ]);

            $poDetails = [];

            foreach ($request->products as $value) {
                $poDetails[] = [
                    'po_id' => $po->id,
                    'date' => $request->po_date,
                    'product_id' => $value['id'],
                    'category_id' => $value['category_id'],
                    'uom_id' => $value['uom_id'],
                    'unit_price' => $value['unit_price'],  
                    'po_qty' => $value['po_qty'],
                    'price_segment' => $value['price_segment'] ?? null,
                    'unit_cost_price' => $value['unit_cost_price'] ?? 0,
                    'avg_unit_price' => $value['avg_unit_price'] ?? 0,
                    'avg_unit_cost_price' => $value['avg_unit_cost_price'] ?? 0,
                    'vat_amount' => $value['vat_amount'] ?? 0,
                    'discount_amount' => $value['discount_amount'] ?? 0,
                    'created_by' => auth()->user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            SalesPoDetails::insert($poDetails);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Purchase Order Saved Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    public function store_old(Request $request)
    {
        // $this->poCodeGenerator();
        $status = 'error';
        try {
            $validator = Validator::make($request->all(), [
                'warehouse_id' => 'required',
                'customer_id' => 'required',
                'po_date' => 'required',
                'total_amount' => 'required',
                'discount_amount' => 'required',
                'vat_amount' => 'required',
                'net_amount' => 'required',
                'discount' => 'required',
                'vat' => 'required',
            ]);

            DB::beginTransaction();

            if($request->id) { // Update the data in the database
                // McatItem::where('id', $request->id)->update([
                //     'mcat_id' => $request->mcat_id,
                //     'mr_material_sub_cat_id' => $request->msubcat_id,
                //     //'item_name' => $this->quoteReplaceHtmlEntry($request->item_name),
                //     'item_name' => $request->item_name,
                //     //'item_code'    => $item_code,
                //     'description' => $request->description,
                //     'dependent_on' => $request->depends,

                //     'inventory_account_id'      => $request->inventory_account_id,
                //     'cwip_asset_account_id'     => $request->cwip_asset_account_id,
                //     'expense_account_id'        => $request->expense_account_id,
                //     'asset_account_id'          => $request->asset_account_id,
                //     'asset_acc_dep_account_id'  => $request->asset_acc_dep_account_id,
                //     'asset_dep_exp_account_id'  => $request->asset_dep_exp_account_id,

                //     // 'cogs_account_id' => $request->cogs_account_id,
                //     // 'debit_account' => $request->debit_account,
                // ]);
                // CatItemUom::where('mr_cat_item_id', $request->id)->update([
                //     'uom_id' => $request->uom,
                // ]);

                // if (Cache::has('item_category_by_id')) {
                //     Cache::forget('item_category_by_id');
                // }
                // Cache::forget('item_by_id');
                // $this->logFileWrite("Material Category Item Saved", $request->id);
                // $statusCode = 200;
            }else {
                // SalesPoDetails  SalesPo
                SalesPo::insert([
                    'po_code' => $this->poCodeGenerator(),
                    'po_date' => $request->po_date,
                    'customer_id' => $request->customer_id,
                    'warehouse_id' => $request->warehouse_id,
                    'unit_id' => auth()->user()->unit_id,
                    'total_amount'=> $request->total_amount,
                    'vat_amount' => $request->vat_amount,
                    'discount_amount' => $request->discount_amount,
                    'net_amount' => $request->net_amount,
                    'created_by'  => auth()->user()->id,
                ]);

                $id = DB::getPdo()->lastInsertId();
                foreach ($request->product_id as $key => $value) {
                    SalesPoDetails::insert([
                        'po_id' => $id,
                        'date' => $request->po_date,
                        'product_id' => $value->id,
                        'category_id' => $value->category_id,
                        'uom_id' => $value->uom_id,
                        'unit_price' => $value->unit_price,  
                        'po_qty' => $value->po_qty,
                        'price_segment' => $value->price_segment ?? null,
                        'unit_cost_price' => $value->unit_cost_price ?? 0,
                        'avg_unit_price' => $value->avg_unit_price ?? 0,
                        'avg_unit_cost_price' =>$value->avg_unit_cost_price ?? 0,
                        'vat_amount' => $value->vat_amount ?? 0,
                        'discount_amount' => $value->discount_amount ?? 0,
                        'created_by'  => auth()->user()->id,
                    ]);
                }

                if (Cache::has('item_category_by_id')) {
                    Cache::forget('item_category_by_id');
                }
                Cache::forget('item_by_id');

                $this->logFileWrite("Material Category Item Saved", $id);
                $statusCode = 201;
            }
            DB::commit();
            $status = 'success';
            $message = 'Data saved successfully';
        } catch (\Exception $e) {
            $status = 'error';
            $statusCode = 400;
            $message = $e->getMessage();
        }

        return response()->json(['status' => $status, 'message' => $message], $statusCode);
    }

    function poCodeGenerator(): string {
        $toDays = date('Y-m-d');
        $lastPo = SalesPo::where('unit_id', auth()->user()->unit_id)
        ->where('po_date', $toDays)->orderBy('id', 'desc')->first();
        if (!$lastPo) {
            $poCode = (int)(date('y') . date('m') . date('d') . '0001');
        } else {
            $poCode = $lastPo->po_code + 1;
        }
        return $poCode;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        dd("HI");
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
}
