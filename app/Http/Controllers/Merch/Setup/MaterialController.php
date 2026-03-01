<?php

namespace App\Http\Controllers\Merch\Setup;

use Validator, DB;
use App\Models\Merch\Buyer;
use Illuminate\Http\Request;
use App\Models\Merch\McatItem;
use App\Models\Merch\CatItemUom;
use Yajra\DataTables\DataTables;
use App\Models\Merch\MrTapeColor;
use App\Models\Merch\Article;
use App\Models\Merch\SubCategory;
use App\Models\Merch\MainCategory;
use App\Models\Merch\MaterialSize;
use App\Models\Merch\MaterialColor;
use App\Http\Controllers\Controller;
use Facade\FlareClient\Http\Response;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MaterialColorAttach;
use App\Models\Merch\MrMaterialSubCategory;
use App\Models\PmsModels\Accounts\AccountGroup;
use App\Http\Controllers\Merch\ShortCodeLib as ShortCodeLib;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Rap2hpoutre\FastExcel\FastExcel;

class MaterialController extends Controller
{
    public function index()
    {
        return view('merch.setup.colors');
    }

    public function itemFormOld()
    {
        $groups = AccountGroup::where('code', 10201)->get();
        $categoryList = MainCategory::get();
        $cat_list = MainCategory::pluck('mcat_name', 'mcat_id');
        $itemList = DB::table('mr_cat_item AS mi')
            ->select([
                'mi.*',
                'mc.*',
                'msub.msubcat_id as mr_material_sub_cat_id',
                'msub.msubcat_name'
            ])
            ->leftJoin('mr_material_category AS mc', 'mc.mcat_id', 'mi.mcat_id')
            ->leftJoin('mr_material_sub_cat AS msub', 'msub.msubcat_id', 'mi.mr_material_sub_cat_id')
            ->get();

        $uom = DB::table('uom')->pluck('measurement_name', 'id');
        $buyerList = Buyer::pluck("b_name", "b_id");
        $accounts = chartOfAccountsOptions(!$groups->isEmpty() ? $groups : [], 0, 2, getAllGroupAndLedgers());

        return view('merch.setup.item', compact('categoryList', 'cat_list', 'itemList', 'uom', 'buyerList', 'accounts'));
    }
    public function itemForm()
    {
        // $account_groups = DB::table('pms.account_groups')->selectRaw("id,CONCAT(CONCAT(name,' [',code),']') as name,parent_id")->orderBy('code','asc')->get()->keyBy('id');
        // $data['coas'] = '';
        if(request()->has('xl')){
            $qry = McatItem::with([
                'inventoryAccount', 
                'CWIPAccount', 
                'expenseAccount', 
                'assetAccount', 
                'assetAccDepAccount', 
                'assetDepExpAccount',
                'mr_material_category',
                'mr_material_sub_category'
            ])->orderBy('item_name', 'asc')->get();

            $d = [];
            foreach ($qry as $k => $ftc) {
                $d[] = array(
                    'Sl' => $k+1,
                    'Item ID' => $ftc->id,
                    'Item Name' => $ftc->item_name,                    
                    'Category' => $ftc->mr_material_category ? $ftc->mr_material_category->mcat_name : '',
                    'Sub Category' => $ftc->mr_material_sub_category ? $ftc->mr_material_sub_category->msubcat_name : '',
                    'Inventory ACC Code' => $ftc->inventoryAccount ? $ftc->inventoryAccount->code : '',
                    'Inventory ACC' => $ftc->inventoryAccount ? $ftc->inventoryAccount->name : '',
                    'Expense ACC Code' => $ftc->expenseAccount ? $ftc->expenseAccount->code : '',
                    'Expense ACC' => $ftc->expenseAccount ? $ftc->expenseAccount->name : '',
                    'CWIP ACC Code' => $ftc->CWIPAccount ? $ftc->CWIPAccount->code : '',
                    'CWIP ACC' => $ftc->CWIPAccount ? $ftc->CWIPAccount->name : '',
                    'Asset ACC Code' => $ftc->assetAccount ? $ftc->assetAccount->code : '',
                    'Asset ACC' => $ftc->assetAccount ? $ftc->assetAccount->name : '',
                    'Asset Accumulated ACC Code' => $ftc->assetAccDepAccount ? $ftc->assetAccDepAccount->code : '',
                    'Asset Accumulated ACC' => $ftc->assetAccDepAccount ? $ftc->assetAccDepAccount->name : '',
                    'Asset Depreciation Expense ACC Code' => $ftc->assetDepExpAccount ? $ftc->assetDepExpAccount->code : '',
                    'Asset Depreciation Expense ACC' => $ftc->assetDepExpAccount ? $ftc->assetDepExpAccount->name : '',
                );
            }
            return (new FastExcel(collect($d)))->download('material-items.xlsx');
        }
        return view('merch.setup.items');
    }

    public function indexItems(){
        $data['groups'] = AccountGroup::where('code', 10201)->get();
        $data['categoryList'] = MainCategory::get();
        $data['cat_list'] = MainCategory::pluck('mcat_name', 'mcat_id');
        // where('status',1)->
        $data['subCategoryList'] = SubCategory::where('status',1)->orderBy('subcat_index', 'asc')->get()->groupBy('mcat_id')->all();
        $data['itemList'] = DB::table('mr_cat_item AS mi')
        ->select([
            'mi.*',
            'mc.*',
            'msub.msubcat_id as mr_material_sub_cat_id',
            'msub.msubcat_name'
        ])
        ->leftJoin('mr_material_category AS mc', 'mc.mcat_id', 'mi.mcat_id')
        ->leftJoin('mr_material_sub_cat AS msub', 'msub.msubcat_id', 'mi.mr_material_sub_cat_id')
        ->get();
        
        // McatItem::with([
        //     'inventoryAccount', 
        //     'CWIPAccount', 
        //     'expenseAccount', 
        //     'assetAccount', 
        //     'assetAccDepAccount', 
        //     'assetDepExpAccount',
        //     'mr_material_category',
        //     'mr_material_sub_category'
        // ])->get();

        $data['uom'] = DB::table('uom')->get();
        $data['dependsOn'] = [
            [
                'id' => 1,
                'name' => 'Color',
            ],
            [
                'id' => 2,
                'name' => 'Size',
            ],
            [
                'id' => 3,
                'name' => 'Size & Color',
            ],
            [
                'id' => 4,
                'name' => 'Country',
            ],
            [
                'id' => 5,
                'name' => 'PO',
            ],
            [
                'id' => 6,
                'name' => 'Waist Wise',
            ],
            [
                'id' => 0,
                'name' => 'None',
            ],
        ];

        $data['buyerList'] = Buyer::pluck("b_name", "b_id");

        return response()->json($data);
    }
    public function itemsData(Request $request)
    {

        $query = DB::table('mr_cat_item AS mi')
            ->select([
                'mi.*',
                'mc.*',
                'mi.id',
                'msub.msubcat_id as mr_material_sub_cat_id',
                'msub.msubcat_name',

                DB::raw("CONCAT('[', inv_acc.code, '] ', inv_acc.name) AS inv_acc"),
                DB::raw("CONCAT('[', exp_acc.code, '] ', exp_acc.name) AS exp_acc"),
                DB::raw("CONCAT('[', cwip_acc.code, '] ', cwip_acc.name) AS cwip_acc"),
                DB::raw("CONCAT('[', asset_acc.code, '] ', asset_acc.name) AS asset_acc"),
                DB::raw("CONCAT('[', asset_acc_acc.code, '] ', asset_acc_acc.name) AS asset_acc_acc"),
                DB::raw("CONCAT('[', asset_dep_exp_acc.code, '] ', asset_dep_exp_acc.name) AS asset_dep_exp_acc"),

                // 'uom.measurement_name',
                DB::raw("
                        CASE
                            WHEN mi.dependent_on = 1 THEN 'Color'
                            WHEN mi.dependent_on = 2 THEN 'Size'
                            WHEN mi.dependent_on = 3 THEN 'Color & Size'
                            WHEN mi.dependent_on = 4 THEN 'Country'
                            WHEN mi.dependent_on = 5 THEN 'PO'
                            WHEN mi.dependent_on = 6 THEN 'Waist Wise'
                            ELSE 'None'
                        END as dependent
                    ")
            ])

            ->leftJoin('pms.chart_of_accounts AS inv_acc', 'inv_acc.id', 'mi.inventory_account_id')
            ->leftJoin('pms.chart_of_accounts AS exp_acc', 'exp_acc.id', 'mi.expense_account_id')
            ->leftJoin('pms.chart_of_accounts AS cwip_acc', 'cwip_acc.id', 'mi.cwip_asset_account_id')
            ->leftJoin('pms.chart_of_accounts AS asset_acc', 'asset_acc.id', 'mi.asset_account_id')
            ->leftJoin('pms.chart_of_accounts AS asset_acc_acc', 'asset_acc_acc.id', 'mi.asset_acc_dep_account_id')
            ->leftJoin('pms.chart_of_accounts AS asset_dep_exp_acc', 'asset_dep_exp_acc.id', 'mi.asset_dep_exp_account_id')

            ->leftJoin('mr_material_category AS mc', 'mc.mcat_id', 'mi.mcat_id')
            ->leftJoin('mr_material_sub_cat AS msub', 'msub.msubcat_id', 'mi.mr_material_sub_cat_id')
            // ->leftJoin('mr_cat_item_uom AS iu', 'iu.mr_cat_item_id', 'mi.id')
            // ->leftJoin('uom', 'iu.uom_id', '=', 'uom.id')


            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('mi.item_name', 'like', $searchValue)
                        ->orWhere('mc.mcat_name', 'like', $searchValue)
                        ->orWhere('msub.msubcat_name', 'like', $searchValue);
                        // ->orWhere('ma.art_name', 'like', $searchValue);
                });
            })

            // Order functionality (if provided)
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })

            // Default ordering by 'id' descending
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                $q->orderByDesc('mi.id');
            });


            if ($request->per_page == 'All' && $query->count() > 0) {
                $per_page = $query->count();
            } else if ($request->per_page == 'All' && $query->count() == 0) {
                $per_page = 1;
            } else {
                $per_page = $request->per_page;
            }

            $uoms = DB::table('mr_cat_item_uom as item')
            ->select('measurement_name', 'mr_cat_item_id')
            ->leftJoin('uom', 'item.uom_id', '=', 'uom.id')
            ->groupBy('mr_cat_item_id')
            ->get()->keyby('mr_cat_item_id');

            $results = $query->paginate($per_page);
            $results->getCollection()->transform(function ($q) use ($uoms) {
                $q->uom = isset($uoms[$q->id]) ?  $uoms[$q->id]->measurement_name : '';
                return $q;
            });


            return new QueryBuilderBaseDataTableCollection($results);

        // $query = DB::table("mr_material_color as mmc")
        //     ->select(
        //         "mmc.clr_name",
        //         "mmc.clr_code",
        //         "mmc.clr_addt_name",
        //         "mmc.tape_clr_id",
        //         "mmc.article",
        //         "mmc.clr_id as id",
        //         "mtc.tape_color",
        //         "ma.art_name",
        //         "mmca.*"
        //     )
        //     ->leftJoin('mr_tape_color as mtc', 'mmc.tape_clr_id', 'mtc.id')
        //     ->leftJoin('mr_article as ma', 'mmc.article', 'ma.id')
        //     ->leftJoin('mr_mat_color_attach as mmca', 'mmc.clr_id', 'mmca.clr_id')

        //     // Search functionality
        //     ->when($request->filled('search'), function ($q) use ($request) {
        //         $searchValue = "%{$request->search}%";
        //         $q->where(function ($q) use ($searchValue) {
        //             $q->where('mmc.clr_name', 'like', $searchValue)
        //                 ->orWhere('mmc.clr_code', 'like', $searchValue)
        //                 ->orWhere('mmc.clr_addt_name', 'like', $searchValue)
        //                 ->orWhere('mtc.tape_color', 'like', $searchValue)
        //                 ->orWhere('ma.art_name', 'like', $searchValue);
        //         });
        //     })

        //     // Order functionality (if provided)
        //     ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
        //         $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        //     })

        //     // Default ordering by 'id' descending
        //     ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
        //         $q->orderByDesc('mmc.clr_id');
        //     });


        // if ($request->per_page == 'All' && $query->count() > 0) {
        //     $per_page = $query->count();
        // } else if ($request->per_page == 'All' && $query->count() == 0) {
        //     $per_page = 1;
        // } else {
        //     $per_page = $request->per_page;
        // }

        // $results = $query->paginate($per_page);


        // return new QueryBuilderBaseDataTableCollection($results);
    }

    public function itemData(Request $request)
    {
        DB::statement(DB::raw('set @rownum=0'));
        $data = DB::table('mr_cat_item AS mi')
            ->select([
                'mi.*',
                'mc.*',
                'msub.msubcat_id as mr_material_sub_cat_id',
                'msub.msubcat_name'
            ])
            ->leftJoin('mr_material_category AS mc', 'mc.mcat_id', 'mi.mcat_id')
            ->leftJoin('mr_material_sub_cat AS msub', 'msub.msubcat_id', 'mi.mr_material_sub_cat_id')
            ->orderBy('id', 'desc')
            ->get();
        $uoms = DB::table('mr_cat_item_uom as item')
            ->select('measurement_name', 'mr_cat_item_id')
            ->leftJoin('uom', 'item.uom_id', '=', 'uom.id')
            ->get()->toArray();
        $getUoms = collect($uoms)->groupBy('mr_cat_item_id', true)->map(function ($row) {
            return collect($row)->pluck('measurement_name')->toArray();
        });

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('main_category', function ($data) {
                return $data->mcat_name;
            })
            ->addColumn('sub_category', function ($data) {
                return $data->msubcat_name;
            })
            ->addColumn('uom', function ($data) use ($getUoms) {
                if (isset($getUoms[$data->id]) && count($getUoms[$data->id]) > 0) {
                    return implode(', ', $getUoms[$data->id]);
                }
                return '';
            })
            ->addColumn('depends', function ($data) {
                if ($data->dependent_on == 1) {
                    return 'Color';
                } elseif ($data->dependent_on == 2) {
                    return 'Size';
                } elseif ($data->dependent_on == 3) {
                    return 'Color & Size';
                } elseif ($data->dependent_on == 4) {
                    return 'Country';
                } elseif ($data->dependent_on == 5) {
                    return 'PO';
                } elseif ($data->dependent_on == 6) {
                    return 'Waist Wise';
                } else {
                    return 'None';
                }
            })
            ->addColumn('action', function ($data) {

                // return '<div class="btn-group"><a type="button" class="btn btn-sm btn-primary generate-drawer text-white" title="Update" data-url="'.url('merch/setup/item_edit_ajax/'.$data->id).'" data-headline="'.$data->item_name.'"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                // <a  href="'.url('merch/setup/item_delete/'.$data->id).'" type="button" class="btn btn-sm btn-danger" onclick=\'return confirm("Are you sure you want to delete this Item?");\' title="Delete"><i class="ace-icon fa fa-trash bigger-120"></i></a></div>';
                return '<div class="btn-group"><a type="button" class="btn btn-sm btn-primary generate-drawer text-white" title="Update" data-url="' . url('merch/setup/item_edit_ajax/' . $data->id) . '" data-headline="' . $data->item_name . '"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
            </div>';
            })
            ->rawColumns([
                'DT_RowIndex',
                'main_category',
                'sub_category',
                'item_name',
                'uom',
                'depends',
                'action'
            ])
            ->make(true);
    }

    public function getMaterialSubcategorySuggestion(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $getSubCatName = MrMaterialSubCategory::where('msubcat_name', 'LIKE', '%' . $input['name_startsWith'] . '%')
            ->where(function ($query) use ($request) {
                if (!is_null($request->mcat_id)) {
                    return $query->where('mcat_id', $request->mcat_id);
                }
            })
            ->get();
        // dd($getSubCatName);
        $data = array();

        if (count($getSubCatName) > 0) {
            foreach ($getSubCatName as $sub) {
                $data[] = $sub->msubcat_name . '|' . $sub->id;
            }
        }
        //dd($data);
        return $data;
    }

    public function itemStoreNew(Request $request)
    {
        // dd($request->all());
        $status = 'error';
        try {
            $validator = Validator::make($request->all(), [
                'mcat_id' => 'required',
                'msubcat_id' => 'required',
                'item_name' => 'required',
                'uom' => 'required',
                'dependent_on' => 'required',
                'inventory_account_id' => 'required',
                'cogs_account_id' => 'required',
                'debit_account' => 'required',
            ]);

            DB::beginTransaction();

            if($request->id) { // Update the data in the database
                McatItem::where('id', $request->id)->update([
                    'mcat_id' => $request->mcat_id,
                    'mr_material_sub_cat_id' => $request->msubcat_id,
                    //'item_name' => $this->quoteReplaceHtmlEntry($request->item_name),
                    'item_name' => $request->item_name,
                    //'item_code'    => $item_code,
                    'description' => $request->description,
                    'dependent_on' => $request->depends,

                    'inventory_account_id'      => $request->inventory_account_id,
                    'cwip_asset_account_id'     => $request->cwip_asset_account_id,
                    'expense_account_id'        => $request->expense_account_id,
                    'asset_account_id'          => $request->asset_account_id,
                    'asset_acc_dep_account_id'  => $request->asset_acc_dep_account_id,
                    'asset_dep_exp_account_id'  => $request->asset_dep_exp_account_id,

                    // 'cogs_account_id' => $request->cogs_account_id,
                    // 'debit_account' => $request->debit_account,
                ]);
                CatItemUom::where('mr_cat_item_id', $request->id)->update([
                    'uom_id' => $request->uom,
                ]);

                if (Cache::has('item_category_by_id')) {
                    Cache::forget('item_category_by_id');
                }
                Cache::forget('item_by_id');
                $this->logFileWrite("Material Category Item Saved", $request->id);
                $statusCode = 200;
            }else {

                McatItem::insert([
                    'mcat_id' => $request->mcat_id,
                    'mr_material_sub_cat_id' => $request->msubcat_id,
                    //'item_name' => $this->quoteReplaceHtmlEntry($request->item_name),
                    'item_name' => $request->item_name,
                    //'item_code'    => $item_code,
                    'description' => $request->description,
                    'dependent_on' => $request->depends,

                    'inventory_account_id'      => $request->inventory_account_id,
                    'cwip_asset_account_id'     => $request->cwip_asset_account_id,
                    'expense_account_id'        => $request->expense_account_id,
                    'asset_account_id'          => $request->asset_account_id,
                    'asset_acc_dep_account_id'  => $request->asset_acc_dep_account_id,
                    'asset_dep_exp_account_id'  => $request->asset_dep_exp_account_id,

                    // 'cogs_account_id' => $request->cogs_account_id,
                    // 'debit_account' => $request->debit_account,
                ]);

                $id = DB::getPdo()->lastInsertId();
                McatItem::where('id', $id)->update([
                    'tab_index' => $id
                ]);

                $CatItemUom = new CatItemUom;
                $CatItemUom->mr_cat_item_id = $id;
                $CatItemUom->uom_id = $request->uom;
                $CatItemUom->save();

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

    public function itemStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mcat_name' => 'required',
            'item_name*' => 'required',
            'depends*' => 'required|max:45'
        ]);
        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {

            $i = 0;
            foreach ($request->item_name as $key => $value) {

                $existing = McatItem::where('mcat_id', $request->mcat_name)->orderBy('id', 'DESC')->value('id');
                // $item_code= "0".$request->mcat_name.((($existing!=null)? $existing:0)+1);
                //dd($request->uom[$key]);
                $sub_cat_exists = MrMaterialSubCategory::where('msubcat_name', $request->subcategory_name)
                    ->value('msubcat_id');
                if (empty($sub_cat_exists) || is_null($sub_cat_exists)) {
                    // dd("if", $sub_cat_exists);
                    $new = new MrMaterialSubCategory();
                    $new->mcat_id = $request->mcat_name;
                    //$new->msubcat_name = $this->quoteReplaceHtmlEntry($request->subcategory_name);
                    $new->msubcat_name = $request->subcategory_name;
                    $new->save();
                    $msub_cat_id = $new->id;

                    MrMaterialSubCategory::where('msubcat_id', $msub_cat_id)->update([
                        'subcat_index' => $msub_cat_id
                    ]);
                } else {
                    // dd("else",$sub_cat_exists);
                    $msub_cat_id = $sub_cat_exists;
                }

                McatItem::insert([
                    'mcat_id' => $request->mcat_name,
                    'mr_material_sub_cat_id' => $msub_cat_id,
                    //'item_name' => $this->quoteReplaceHtmlEntry($value),
                    'item_name' => $value,
                    //'item_code'    => $item_code,
                    'description' => $request->description[$i++],
                    'dependent_on' => $request->depends[$key]
                ]);

                $id = DB::getPdo()->lastInsertId();
                McatItem::where('id', $id)->update([
                    'tab_index' => $id
                ]);

                if (isset($request->uom[$key]) && isset($id)) {
                    foreach ($request->uom[$key] as $uom) {
                        $CatItemUom = new CatItemUom;
                        $CatItemUom->mr_cat_item_id = $id;
                        $CatItemUom->uom_id = $uom;
                        $CatItemUom->save();
                    }
                }

                if (Cache::has('item_category_by_id')) {
                    Cache::forget('item_category_by_id');
                }
                Cache::forget('item_by_id');

                $this->logFileWrite("Material Category Item Saved", $id);
            }
            return back()
                ->with('success', " Saved Successfully!!");
            // return view('my_view')->withErrors(['Duplicate Record.']);
        }
    }

    public function itemStoreAjax(Request $request)
    {

        $request->validate([
            'mcat_id' => 'required',
            'item_name' => 'required',
            'depends' => 'required',
            'inventory_account_id' => 'required',
            'debit_account' => 'required',
            // 'cogs_account_id' => 'required',
        ]);
        $data = array();
        $data['type'] = 'error';
        $input = $request->all();

        // check existing item
        // $input['mcat_id'] = $request->mcat_name;
        $item = McatItem::checkExistItem($input);
        if ($item != null) {
            $data['message'] = ' This Item already exists';
            return response()->json($data);
        }
        DB::beginTransaction();
        try {

            // if($input['item_code'] == null){
            //   $existing= McatItem::where('mcat_id',$request->mcat_name)->orderBy('id','DESC')->value('id');
            //   $item_code= "0".$request->mcat_name.((($existing!=null)? $existing:0)+1);
            // }else{
            //   $item_code = $input['item_code'];
            // }

            if ($request->subcategory_name != null) {
                $sub_cat_exists = MrMaterialSubCategory::where('msubcat_name', $request->subcategory_name)
                    ->value('msubcat_id');
                if (empty($sub_cat_exists) || is_null($sub_cat_exists)) {

                    $new = new MrMaterialSubCategory();
                    $new->mcat_id = $request->mcat_id;
                    //$new->msubcat_name = $this->quoteReplaceHtmlEntry($request->subcategory_name);
                    $new->msubcat_name = $request->subcategory_name;
                    $new->save();
                    $msub_cat_id = $new->id;

                    MrMaterialSubCategory::where('msubcat_id', $msub_cat_id)->update([
                        'subcat_index' => $msub_cat_id
                    ]);
                } else {
                    // dd("else",$sub_cat_exists);
                    $msub_cat_id = $sub_cat_exists;
                }
            } else {
                $msub_cat_id = null;
            }


            $id = McatItem::insertGetId([
                'mcat_id' => $request->mcat_id,
                'mr_material_sub_cat_id' => $msub_cat_id,
                //'item_name' => $this->quoteReplaceHtmlEntry($input['item_name']),
                'item_name' => $input['item_name'],
                'description' => $request->description,
                'dependent_on' => $request->depends,
                'inventory_account_id' => $request->inventory_account_id,
                'cogs_account_id' => $request->cogs_account_id,
                'debit_account' => $request->debit_account,
                // 'buyer_id'     => $request->buyer_id,
                'created_by' => auth()->user()->id
            ]);

            McatItem::where('id', $id)->update([
                'tab_index' => $id
            ]);

            if (isset($request->uom) && isset($id)) {
                foreach ($request->uom as $uom) {
                    $CatItemUom = new CatItemUom;
                    $CatItemUom->mr_cat_item_id = $id;
                    $CatItemUom->uom_id = $uom;
                    $CatItemUom->save();
                }
            }

            $this->logFileWrite("Material Category Item Saved", $id);

            $data['type'] = 'success';
            $data['url'] = url()->previous();
            $data['message'] = "Material Item successfully done.";
            DB::commit();

            if (Cache::has('item_category_by_id')) {
                Cache::forget('item_category_by_id');
            }
            Cache::forget('item_by_id');
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }
    }

    public function mainCategoryStore(Request $request)
    {

        for ($i = 0; $i < sizeof($request->msubcat_name); $i++) {
            $data = new SubCategory();
            $data->mcat_id = $request->mcat_id;
            $data->msubcat_name = $request->msubcat_name[$i];
            $data->save();
        }
        $this->logFileWrite("Material Sub Category Saved", $data->msubcat_id);
        if (Cache::has('item_category_by_id')) {
            Cache::forget('item_category_by_id');
        }

        return back()
            ->with('success', "Material Category Saved Successfully!!");
    }

    public function itemEdit($id)
    {

        $maincategory = MainCategory::where('mcat_id', $id)->first();
        $item = McatItem::where('id', $id)->first();
        $cat_list = MainCategory::pluck('mcat_name', 'mcat_id');

        $mitem = DB::table('mr_cat_item as m')
            ->Select(
                'm.*',
                'mc.mcat_name',
                'mc.mcat_id',
                'msc.msubcat_name',
                'msc.msubcat_id'
            )
            ->leftJoin('mr_material_category AS mc', 'mc.mcat_id', '=', 'm.mcat_id')
            ->leftJoin('mr_material_sub_cat AS msc', 'msc.msubcat_id', '=', 'm.mr_material_sub_cat_id')
            ->where('m.id', $id)
            ->first();
        $uomThis = CatItemUom::where('mr_cat_item_id', $id)
            ->pluck('uom_id');
        $uom = DB::table('uom')->pluck('measurement_name', 'id');

        //dd($uomThis);

        return view('merch/setup/item_edit', compact('uomThis', 'uom', 'maincategory', 'item', 'cat_list', 'mitem'));
    }

    public function itemEditAjax($id)
    {
        $maincategory = MainCategory::get();
        $item = McatItem::where('id', $id)->first();
        $cat_list = MainCategory::pluck('mcat_name', 'mcat_id');
        $groups = AccountGroup::where('code', 10201)->get();
        $accounts = chartOfAccountsOptions(!$groups->isEmpty() ? $groups : [], 0, 2, getAllGroupAndLedgers());
        $mitem = DB::table('mr_cat_item as m')
            ->Select(
                'm.*',
                'mc.mcat_name',
                'mc.mcat_id',
                'msc.msubcat_name',
                'msc.msubcat_id'
            )
            ->leftJoin('mr_material_category AS mc', 'mc.mcat_id', '=', 'm.mcat_id')
            ->leftJoin('mr_material_sub_cat AS msc', 'msc.msubcat_id', '=', 'm.mr_material_sub_cat_id')
            ->where('m.id', $id)
            ->first();
        $uomThis = CatItemUom::where('mr_cat_item_id', $id)
            ->pluck('uom_id');
        $uom = DB::table('uom')->pluck('measurement_name', 'id');
        $buyerList = Buyer::pluck("b_name", "b_id");

        if (Cache::has('item_category_by_id')) {
            Cache::forget('item_category_by_id');
        }
        Cache::forget('item_by_id');
        return view('merch/setup/item_edit_drawer', compact('id', 'uomThis', 'uom', 'maincategory', 'item', 'cat_list', 'mitem', 'buyerList', 'accounts'));
    }

    public function itemUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mcat_id' => 'required',
            'item_name' => 'required|max:45',
            // 'item_code' => 'required|max:45',
            'depends' => 'required',
            'inventory_account_id' => 'required',
            'debit_account' => 'required',
            // 'cogs_account_id' => 'nullable',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                toastr()->error($message);
            }
            return back();
        }
        $input = $request->all();
        DB::beginTransaction();
        // return $input;
        try {
            if ($request->subcategory_name != null) {
                $sub_cat_exists = MrMaterialSubCategory::where('msubcat_name', $request->subcategory_name)
                    ->value('msubcat_id');
                if (empty($sub_cat_exists) || is_null($sub_cat_exists)) {

                    $new = new MrMaterialSubCategory();
                    $new->mcat_id = $request->mcat_id;
                    //$new->msubcat_name = $this->quoteReplaceHtmlEntry($request->subcategory_name);
                    $new->msubcat_name = $request->subcategory_name;
                    $new->save();
                    $msub_cat_id = $new->id;

                    MrMaterialSubCategory::where('msubcat_id', $msub_cat_id)->update([
                        'subcat_index' => $msub_cat_id
                    ]);
                } else {
                    // dd("else",$sub_cat_exists);
                    $msub_cat_id = $sub_cat_exists;
                }
            } else {
                $msub_cat_id = null;
            }


            // if($request->msubcat_id == '' || $request->msubcat_id == null){
            //   $sub_cat_exists = MrMaterialSubCategory::where('msubcat_name', $request->subcategory_name)
            //                                               ->value('msubcat_id');

            //   if(empty($sub_cat_exists) || is_null($sub_cat_exists)){

            //       $new = new MrMaterialSubCategory();
            //       $new->mcat_id      = $request->mcat_name;
            //       $new->msubcat_name = $this->quoteReplaceHtmlEntry($request->subcategory_name);
            //       $new->save();
            //       $msub_cat_id = $new->id;
            //     }
            //     else{
            //       $msub_cat_id = $sub_cat_exists;
            //     }
            // }
            // else{
            //   if($request->choice == 'rename'){
            //       MrMaterialSubCategory::where('msubcat_id', $request->msubcat_id)->update([
            //             'msubcat_name' => $request->subcategory_name
            //       ]);

            //       $msub_cat_id = $request->msubcat_id;
            //   }else{
            //       $new = new MrMaterialSubCategory();
            //       $new->mcat_id      = $request->mcat_name;
            //       $new->msubcat_name = $this->quoteReplaceHtmlEntry($request->subcategory_name);
            //       $new->save();
            //       $msub_cat_id = $new->id;
            //   }
            // }

            McatItem::where('id', $request->id)->update([
                'mcat_id' => $request->mcat_id,
                //'item_name' => $this->quoteReplaceHtmlEntry($request->item_name),
                'item_name' => $request->item_name,
                'mr_material_sub_cat_id' => $msub_cat_id,
                // 'item_code'    => $request->item_code,
                'description' => $request->description,
                'dependent_on' => $request->depends,
                'inventory_account_id' => $request->inventory_account_id,
                'cogs_account_id' => $request->cogs_account_id,
                'debit_account' => $request->debit_account,
                'updated_by' => auth()->user()->id
            ]);
            //dd($request->uom);
            if (isset($request->uom)) {
                $prevUom = CatItemUom::where('mr_cat_item_id', $request->mcat_id)
                    ->pluck('uom_id')
                    ->toArray();
                $toDel = array_diff($prevUom, $request->uom);
                $toInsert = array_diff($request->uom, $prevUom);

                foreach ($toDel as $uom) {
                    CatItemUom::where([
                        'mr_cat_item_id' => $request->mcat_id,
                        'uom_id' => $uom
                    ])
                        ->delete();
                }

                foreach ($toInsert as $uom) {
                    $CatItemUom = new CatItemUom;
                    $CatItemUom->mr_cat_item_id = $request->mcat_id;
                    $CatItemUom->uom_id = $uom;
                    $CatItemUom->save();
                }
            } else {
                CatItemUom::where('mr_cat_item_id', $request->mcat_id)->delete();
            }
            $this->logFileWrite("Material Category Item Updated", $request->mcat_id);
            toastr()->success("Item updated Successfully!!!");
            DB::commit();

            if (Cache::has('item_category_by_id')) {
                Cache::forget('item_category_by_id');
            }
            Cache::forget('item_by_id');
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    /// Product Size  Delete

    public function itemDelete($id)
    {
        DB::beginTransaction();
        try {
            McatItem::where('id', $id)->delete();
            CatItemUom::where('mr_cat_item_id', $id)->delete();
            $this->logFileWrite("Material Category Item Deleted", $id);
            DB::commit();
            toastr()->success('Item  Deleted Successfully!!');

            if (Cache::has('item_category_by_id')) {
                Cache::forget('item_category_by_id');
            }

            Cache::forget('item_by_id');
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    // Sub category list by Category..
    public function getSubCatByMainCat(Request $request)
    {

        if ($request->mcat_id) {
            $subList = SubCategory::where('mcat_id', $request->mcat_id)
                ->pluck('msubcat_name', 'msubcat_id');
            $data = "<option value=\"\">Select Sub Category</option>";
            foreach ($subList as $key => $subcatname) {
                $data .= "<option value=\"$key\">$subcatname</option>";
            }
            if (!empty($data)) {
                return $data;
            }
        }
        return "<option value=\"\">No SubCategory Available!</option>";
    }

    public function color()
    {
        $color = MaterialColor::with('attached_files')->orderBy('clr_id', 'desc')->get();
        $tape_color = MrTapeColor::pluck('tape_color', 'id');
        $article = Article::whereNotNull('art_name')->pluck('art_name', 'id');
        return view('merch.setup.color', compact('color', 'tape_color', 'article'));
    }
    public function indexColor()
    {
        $data['color'] = MaterialColor::with('attached_files')->orderBy('clr_id', 'desc')->get();
        $data['tape_color'] = MrTapeColor::select('tape_color', 'id')->get()->toArray();
        $data['article'] = Article::whereNotNull('art_name')->select('art_name', 'id')->get()->toArray();
        $data['hs_codes'] = DB::table('mbmcomm.garment_hs_code')
            ->select('id', 'hs_code')
            ->orderBy('id', 'asc')
            ->get();
        return response()->json($data);
    }

    public function colorDataOld(Request $request)
    {
        $colors = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
        // dd($colors);
        $query = DB::table("mr_material_color as mmc")
            ->select("mmc.*", "mmc.clr_id as id", "mmca.*")
            ->leftJoin('mr_mat_color_attach as mmca', 'mmc.clr_id', 'mmca.clr_id')
            ->when($request->filled('search'), function ($q) use ($request, $colors) {
                $value = $request->search;
                $filteredColors = $colors->filter(function ($clr_name) use ($value) {
                    return stripos($clr_name, $value) !== false;
                })->keys()->toArray();

                $q->WhereIn('mmc.clr_id', $filteredColors);
            })
            ->when($request->filled('filter'), function ($q) use ($request, $colors) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'clr_name':
                                    $filteredColors = $colors->filter(function ($cnt_name) use ($value) {
                                        return stripos($cnt_name, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('mmc.clr_id', $filteredColors);
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('mmc.clr_id');
            });

        $perPage = $request->filled('per_page') ? $request->per_page : 20;

        if ($perPage === 'All' && $query->count() > 0) {
            $perPage = $query->count();
        } else if ($perPage === 'All' && $query->count() == 0) {
            $perPage = 1;
        }

        $results = $query->paginate($perPage);

        return new QueryBuilderBaseDataTableCollection($results);
    }
    public function colorData(Request $request)
    {
        $query = DB::table("mr_material_color as mmc")
            ->select(
                "mmc.clr_name",
                "mmc.clr_code",
                "mmc.clr_addt_name",
                "mmc.tape_clr_id",
                "mmc.article",
                "mmc.clr_id as id",
                "mtc.tape_color",
                "ma.art_name",
                "mmc.fabric_composition",
                "mmc.description_of_goods",
                "hsc.hs_code",
                "mmca.*"
            )
            ->leftJoin('mr_tape_color as mtc', 'mmc.tape_clr_id', 'mtc.id')
            ->leftJoin('mr_article as ma', 'mmc.article', 'ma.id')
            ->leftJoin('mr_mat_color_attach as mmca', 'mmc.clr_id', 'mmca.clr_id')
            ->leftJoin('mbmcomm.garment_hs_code as hsc', 'mmc.hs_code', 'hsc.id')

            // Search functionality
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('mmc.clr_name', 'like', $searchValue)
                        ->orWhere('mmc.clr_code', 'like', $searchValue)
                        ->orWhere('mmc.clr_addt_name', 'like', $searchValue)
                        ->orWhere('mtc.tape_color', 'like', $searchValue)
                        ->orWhere('ma.art_name', 'like', $searchValue)
                        ->orWhere('mmc.fabric_composition', 'like', $searchValue)
                        ->orWhere('mmc.description_of_goods', 'like', $searchValue)
                        ->orWhere('hsc.hs_code', 'like', $searchValue);
                });
            })

            // Order functionality (if provided)
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })

            // Default ordering by 'id' descending
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                $q->orderByDesc('mmc.clr_id');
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


    /// Color Store
    public function colorStore(Request $request)
    {

        if ($request->id) {
            $data = $this->colorUpdate($request);
            $statusCode = $data['statusCode'];
            $status =   $data['status'];
            $message =  $data['message'];
        } else {

            $validator = Validator::make($request->all(), [
                'march_color' => 'required|max:50|unique:mr_material_color,clr_name'
            ]);


            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    toastr()->error($message);
                }
                return back();
            }
            DB::beginTransaction();
            $status = 'error';
            try {

                $data = new MaterialColor();
                // $data->clr_name = $this->quoteReplaceHtmlEntry($request->march_color);
                // $data->clr_code = $this->quoteReplaceHtmlEntry($request->march_color_code);
                // $data->clr_addt_name = $this->quoteReplaceHtmlEntry($request->march_additional_name);
                // $data->article = $this->quoteReplaceHtmlEntry($request->art_name);
                // $data->tape_clr_id = $this->quoteReplaceHtmlEntry($request->tape_color);
                $data->clr_name = $request->march_color;
                $data->clr_code = $request->march_color_code;
                $data->clr_addt_name = $request->march_additional_name;
                $data->article = $request->art_name;
                $data->tape_clr_id = $request->tape_color;
                $data->fabric_composition = $request->fabric_composition;
                $data->description_of_goods = $request->description_of_goods;
                $data->hs_code = $request->hs_code;
                $data->created_by = auth()->user()->id;

                // dd($data);

                $data->save();

                $last_id = $data->id;

                $this->logFileWrite("Material Color Saved", $last_id);

                if (isset($request->march_file) && !empty($request->march_file)) {
                    if (sizeof($request->march_file) > 0) {
                        for ($i = 0; $i < sizeof($request->march_file); $i++) {
                            ///File upload///
                            $march_file = null;
                            if ($request->hasFile('march_file.' . $i)) {

                                $file = $request->file('march_file.' . $i);
                                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                                $dir = '/assets/files/materialcolor/';
                                $file->move(public_path($dir), $filename);
                                $march_file = $dir . $filename;
                                MaterialColorAttach::insert([
                                    'clr_id' => $last_id,
                                    'col_attach_url' => $march_file
                                ]);
                            }
                        }
                    }
                }

                if (Cache::has('material_color_by_id')) {
                    Cache::forget('material_color_by_id');
                }
                if (Cache::has('unique_material_color_by_id')) {
                    Cache::forget('unique_material_color_by_id');
                }

                DB::commit();
                $statusCode = 201;
                $status = 'success';
                $message = 'Data saved successfully';
            } catch (\Exception $e) {
                DB::rollback();
                $status = 'error';
                $statusCode = 400;
                $message = $e->getMessage();
            }
        }
        return response()->json(['status' => $status, 'message' => $message], $statusCode);
    }

    /// Color Delete

    public function colorDelete($id)
    {
        DB::beginTransaction();
        try {
            MaterialColor::where('clr_id', $id)->delete();
            MaterialColorAttach::where('clr_id', $id)->delete();

            $this->logFileWrite("Material Color Deleted", $id);
            toastr()->success("Material Color Saved Successfully!!");
            DB::commit();
            if (Cache::has('material_color_by_id')) {
                Cache::forget('material_color_by_id');
            }
            if (Cache::has('unique_material_color_by_id')) {
                Cache::forget('unique_material_color_by_id');
            }
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    /// Color Update
    public function colorEdit($id)
    {


        $color = MaterialColor::where('clr_id', $id)->first();
        $filesearch = MaterialColorAttach::where('clr_id', $id)->first();
        $colorfile = MaterialColorAttach::where('clr_id', $id)->get();
        return view('merch/setup/color_edit', compact('color', 'colorfile', 'filesearch'));
    }

    public function colorUpdate(Request $request)
    {
        //    	dd(Rule::unique('users'));

        #-----------------------------------------------------------#

        $validator = Validator::make($request->all(), [
            'march_color' => 'required|max:50'
        ]);
        DB::beginTransaction();
        $status = 'error';
        try {
            if ($validator->fails()) {
                $status = 'error';
                $statusCode = 400;
                $message = 'Incorrect Input!';;

                // back()
                //     ->withInput()
                //     ->with('error', "Incorrect Input!");
            } else {

                $datas = [
                    // 'clr_name' => $this->quoteReplaceHtmlEntry($request->march_color),
                    // 'clr_code' => $this->quoteReplaceHtmlEntry($request->march_color_code),
                    // 'clr_addt_name' => $this->quoteReplaceHtmlEntry($request->march_additional_name),
                    // 'article' => $this->quoteReplaceHtmlEntry($request->art_name),
                    // 'tape_clr_id' => $this->quoteReplaceHtmlEntry($request->tape_color),

                    'clr_name' => $request->march_color,
                    'clr_code' => $request->march_color_code,
                    'clr_addt_name' => $request->march_additional_name,
                    'article' => $request->art_name,
                    'tape_clr_id' => $request->tape_color,
                    'fabric_composition' => $request->fabric_composition,
                    'description_of_goods' => $request->description_of_goods,
                    'hs_code' => $request->hs_code,

                    'updated_by' => auth()->user()->id,
                ];
                $color = MaterialColor::where('clr_id', $request->id)->update($datas);

                if ($request->march_file != "") {
                    $dir = '/assets/files/materialcolor/';
                    $colorfile = MaterialColorAttach::where('clr_id', $request->color_id)->delete();
                    for ($i = 0; $i < sizeof($request->march_file); $i++) {

                        //dd($request->all());
                        $march_file = null;
                        if (!empty($request->march_file[$i])) {

                            $path = $request->march_file[$i];
                            if (substr($path, 0, 14) == '/assets/files/') {
                                $march_file = $path;
                            } else {
                                $filename1 = uniqid() . '.' . $path->getClientOriginalExtension();

                                $path->move(public_path($dir), $filename1);
                                $march_file = $dir . $filename1;
                            }
                        }

                        ///File Url Store //////////

                        MaterialColorAttach::insert([
                            'clr_id' => $request->color_id,
                            'col_attach_url' => $march_file
                        ]);
                    }
                }
                //Log Entry
                $this->logFileWrite("Material Color Updated", $request->color_id);
                Cache::forget('material_color_by_id');
                if (Cache::has('unique_material_color_by_id')) {
                    Cache::forget('unique_material_color_by_id');
                }

                $statusCode = 200;
                $status = 'success';
                $message = 'Data saved successfully';;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            // $bug = $e->getMessage();
            // toastr()->error($bug);
            // return back();
            $status = 'error';
            $statusCode = 400;
            $message = $e->getMessage();
        }
        return ['status' => $status, 'message' => $message, 'statusCode' => $statusCode];
    }


    //drag items to change item order-rkb
    public function itemTabIndex()
    {
        $modalCats = MainCategory::get();
        $catItem = [];
        $cat = [];
        foreach ($modalCats as $category) {
            $subItem = DB::table('mr_cat_item as i')
                ->select(
                    'i.id',
                    'i.item_name',
                    'i.mr_material_sub_cat_id'
                )
                ->leftJoin('mr_material_sub_cat as s', 'i.mr_material_sub_cat_id', 's.msubcat_id')
                ->where("i.mcat_id", $category->mcat_id)
                ->orderBy('i.tab_index', 'ASC')
                ->orderBy('s.subcat_index', 'ASC')
                ->get();

            $cat[$category->mcat_id] = $category;
            $catItem[$category->mcat_id] = collect($subItem)->groupBy('mr_material_sub_cat_id', true)->toArray();
        }
        //dd($catItem);
        $subcat = SubCategory::pluck('msubcat_name', 'msubcat_id');
        return view('merch/setup/item_tab_index', compact('cat', 'catItem', 'subcat'));
    }

    public function storeItemTabIndex(Request $request)
    {
        try {

            //dd($request->subcat);

            if (!empty($request->item_tab)) {
                foreach ($request->item_tab as $key => $value) {
                    $item = McatItem::find($value);
                    $item->tab_index = $key;
                    $item->save();
                }
            }
            if (!empty($request->subcat)) {
                //dd($request->subcat);
                foreach ($request->subcat as $key1 => $value) {
                    $subcat = SubCategory::where('msubcat_id', $value)
                        ->update([
                            'subcat_index' => $key1
                        ]);
                }
            }
            return back()
                ->with('success', " Saved Successfully!!");
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
        }
    }

    public function updateAjax(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'main_reference' => 'required|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()], 400);
        }
        $data['type'] = 'error';
        // $id = $this->quoteReplaceHtmlEntry($input['clr_id']);
        // $input2['clr_name'] = $this->quoteReplaceHtmlEntry($input['main_reference']);
        // $input2['clr_code'] = $this->quoteReplaceHtmlEntry($input['second_reference']);
        // $input2['tape_clr_id'] = $this->quoteReplaceHtmlEntry($input['tape_color']);
        // $input2['clr_addt_name'] = $this->quoteReplaceHtmlEntry($input['additional_reference']);
        // $input2['article'] = $this->quoteReplaceHtmlEntry($input['march_article']);

        $id = $input['clr_id'];
        $input2['clr_name'] = $input['main_reference'];
        $input2['clr_code'] = $input['second_reference'];
        $input2['tape_clr_id'] = $input['tape_color'];
        $input2['clr_addt_name'] = $input['additional_reference'];
        $input2['article'] = $input['march_article'];
        $input2['updated_by'] = auth()->user()->id;
        try {
            $hasColor = DB::table('mr_material_color')->where('clr_name', $input2['clr_name'])->where('clr_id', '!=', $id)->count();
            if ($hasColor) {
                throw new \Exception("Same color name already exist.");
            }
            DB::table('mr_material_color')->where('clr_id', $id)
                ->update($input2);

            $data['type'] = 'success';
            $data['msg'] = 'Color Successfully updated';
            Cache::forget('material_color_by_id');
            if (Cache::has('unique_material_color_by_id')) {
                Cache::forget('unique_material_color_by_id');
            }
            return $data;
        } catch (\Exception $e) {
            $data['msg'] = $e->getMessage();
            return $data;
        }
    }
}
