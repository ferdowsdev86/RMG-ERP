<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Hr\Unit;
use App\Models\PmsModels\Category;
use App\Models\FixedAssets\FixedAssetLocation;

use App,DB, DataTables;
use Illuminate\Support\Facades\Auth;

class FixedAssetLocationsController extends Controller
{

    /**
     * Set global data table headers.
     *
     * @return headerColumns
     */
     public function headerColumns($value='')
     {
        $rows =  array(
            ['SL', 'SL'],
            ['code', 'code','text-center'],
            ['unit', 'unit','text-left'],
            ['category', 'category', 'text-left'],
            ['name', 'name', 'text-left'],
            ['contact_for_deliveries', 'contact_for_deliveries', 'text-left'],
            ['address', 'address', 'text-left'],
            ['phone', 'phone', 'text-left'],
            ['mobile', 'mobile', 'text-left'],
            ['email', 'email', 'text-left'],
            ['actions', 'actions', 'text-center'],
        );
        return $rows;
    }

    /**
     * Return list of data.
     *
     * @return index
     */

    public function index()
    {
        if(0){
            $units = Unit::all();
            $categories = Category::doesntHave('category')->doesntHave('fixedAssetLocations')
            ->get();

            foreach($units as $key => $unit){
                foreach($categories as $key => $category){
                    FixedAssetLocation::updateOrCreate([
                        'unit_id' => $unit->hr_unit_id,
                        'category_id' => $category->id,
                        'code' => entryUniqueCode(8,'FAL-','pms.fixed_asset_locations','code'),
                    ], [

                        'name' => ($category->is_cwip == 1 ? 'CWIP' : ($category->is_fixed_asset == 1 ? 'FA' : 'Product')).' - '.$unit->hr_unit_short_name.' - '.$category->name,
                        'contact_for_deliveries' => '01234567890',
                        'address' => 'Dhaka',
                        'phone' => '01234567890',
                        'mobile' => '01234567890',
                        'email' => 'example@email.com',
                        'created_by' => auth()->user()->id,
                        'updated_by' => auth()->user()->id,
                    ]);
                }
            }
        }

        $title = 'Fixed Asset Locations';

        $fixedAssetLocations = FixedAssetLocation::with(['unit','category'])->when(!datatableOrdering(), function($query){
            return $query->orderby('id', 'desc');
        });

        $options=[
            'fixed-asset-location-edit'=>auth()->user()->hasPermissionTo('fixed-asset-location-edit'),
            'fixed-asset-location-delete'=>auth()->user()->hasPermissionTo('fixed-asset-location-delete'),
        ];

        try {

            if (request()->ajax()) {
                return Datatables::of($fixedAssetLocations)
                ->addIndexColumn()
                ->addColumn('unit', function($faLocation){
                    return isset($faLocation->unit->hr_unit_short_name)?$faLocation->unit->hr_unit_short_name:'';
                })
                ->filterColumn('unit', function ($query, $keyword) {
                    return $query->whereHas('unit', function ($query) use($keyword) {
                        $query->where('hr_unit_short_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('category', function($faLocation){
                    return isset($faLocation->category->name)?$faLocation->category->name:'';
                })
                ->filterColumn('category', function ($query, $keyword) {
                    return $query->whereHas('category', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('actions', function($faLocation) use($options){
                    $actions='';

                    if($options['fixed-asset-location-edit']){
                        $actions.='<a class="btn btn-xs btn-primary" href="'.url('accounting/fixed-asset-locations/'.$faLocation->id.'/edit') .'"><i class="la la-edit"></i></a>';
                    }
                    if($options['fixed-asset-location-delete']){
                        $actions.='<a class="btn btn-xs btn-danger deleteBtn ml-2" onclick="deleteFromCRUD($(this))" data-src="'.route('accounting.fixed-asset-locations.destroy', $faLocation->id).'"><i class="la la-trash"></i></a>';
                    }
                    return $actions;
                })
                ->rawColumns(['restriction','actions'])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'headerColumns' => $this->headerColumns(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetLocations.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Fixed Asset Location',
            'units' => Unit::all(),
            'categories' => Category::where('is_fixed_asset', 1)
            ->doesntHave('category')
            ->get(),
            'code' => entryUniqueCode(8,'FAL-','pms.fixed_asset_locations','code')
        ];

        return view('accounting.backend.pages.fixedAssets.fixedAssetLocations.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required',
            'category_id' => 'required',
            'code' => 'required|unique:pms.fixed_asset_locations',
            'name' => 'required|unique:pms.fixed_asset_locations',
            'contact_for_deliveries' => 'required',
            'address' => 'required',
            'mobile' => 'required',
            'phone' => 'required',
            'email' => 'required',
        ]);

        if($this->exists($request->unit_id, $request->category_id)){
            return $this->backWithError("A Location already exists!");
        }

        DB::beginTransaction();
        try{
            $fixedAssetLocation = FixedAssetLocation::create($request->all());

            DB::commit();
            return $this->redirectBackWithSuccess("Fixed Asset Location has been created successfully", 'accounting.fixed-asset-locations.index');
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {

    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Fixed Asset Location',
            'units' => Unit::all(),
            'categories' => Category::where('is_fixed_asset', 1)
            ->doesntHave('category')
            ->get(),
            'faLocation' => FixedAssetLocation::findOrFail($id)
        ];

        return view('accounting.backend.pages.fixedAssets.fixedAssetLocations.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'unit_id' => 'required',
            'category_id' => 'required',
            'code' => 'required|unique:pms.fixed_asset_locations,code,'.$id,
            'name' => 'required|unique:pms.fixed_asset_locations,name,'.$id,
            'contact_for_deliveries' => 'required',
            'address' => 'required',
            'mobile' => 'required',
            'phone' => 'required',
            'email' => 'required',
        ]);

        if($this->exists($request->unit_id, $request->category_id, $id)){
            return $this->backWithError("A Location already exists!");
        }

        DB::beginTransaction();
        try{
            FixedAssetLocation::find($id)->fill($request->all())->save();
            DB::commit();
            return $this->redirectBackWithSuccess("Fixed Asset Location has been updated successfully", 'accounting.fixed-asset-locations.index');
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            FixedAssetLocation::find($id)->delete();
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Fixed Asset Location has been Deleted!"
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function exists($unit_id, $category_id, $id = false)
    {
        $count = FixedAssetLocation::where([
            'unit_id' => $unit_id,
            'category_id' => $category_id,
        ])
        ->when($id, function($query) use($id){
            return $query->where('id', '!=', $id);
        })->count();

        return $count > 0 ? true : false;
    }
}
