<?php

namespace App\Http\Controllers\MconTrading\Category;
use App\Models\MconTrading\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class CategoryController extends Controller
{
    protected function categoryCode($category = false)
    {
        $count = Category::when($category, function($query) use($category) {
                return $query->where('id', '<', $category->id)
                    ->where(DB::raw('substr(`created_at`, 1, 4)'), date('Y', strtotime($category->created_at)));
            })
            ->when(!$category, function($query) {
                return $query->where(DB::raw('substr(`created_at`, 1, 4)'), date('Y'));
            })
            ->count();

        return ($category ? date('y', strtotime($category->created_at)) : date('y')) . sprintf("%04d", $count + 1);
    }
    public function index()
    {
        return view('mcontrading.categories.list');
    }

    public function data(Request $request)
    {
        $query = Category::query();
    
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
    
        // Handle "All" option
        if ($request->per_page === "All") {
            return $query->orderBy('id', 'desc')->get();
        }
    
        $perPage = $request->per_page ?? 10;
        return $query->orderBy('id', 'desc')->paginate($perPage);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $categoryCode = $this->categoryCode();

        Category::create(collect($request)->only(['name'])->merge([
            'code' => $categoryCode,
            'created_by' => auth()->user()->id
        ])->all());

        return redirect()->back()->with('message', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        //
    }

    public function edit(Category $category)
    {
        //
    }

    public function update(Request $request, Category $category)
    {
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

    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return response()->json(['message' => 'Category deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
