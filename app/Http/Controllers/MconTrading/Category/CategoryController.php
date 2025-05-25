<?php

namespace App\Http\Controllers\MconTrading\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\PmsModels\Category as Category;
class CategoryController extends Controller{

    public function index(){
        return view('mcontrading.categories.list');
    }

    public function data(Request $request){
        $query = Category::orderBy('id', 'desc')->whereUnitId(20)
        ->when($request->name, function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->name . '%');
        });
        
        if($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $qry = $query->paginate($per_page);

        // Return paginated data
        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function store(Request $request){
        $code = Category::whereUnitId(20)->count() + 1;
        $code = $code < 9 ? '0'.$code : $code;

        Category::create(collect($request)->only(['name'])->merge([
            'unit_id' => 20,
            'code' => 'MTL-'.$code,
            'created_by' => auth()->user()->id
        ])->all());

        return redirect()->back()->with('message', 'Category created successfully.');
    }

    public function update(Request $request, Category $category){
        try {
            $category->update(
                collect($request)->only(['name' ])->merge([
                    'updated_by' => auth()->user()->id
                ])->all()
            );
    
            return response()->json(['message' => 'Category updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Category $category){
        try {
            $category->delete();
            return response()->json(['message' => 'Category deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
