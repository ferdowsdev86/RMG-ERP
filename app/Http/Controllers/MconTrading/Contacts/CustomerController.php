<?php

namespace App\Http\Controllers\MconTrading\Contacts;

use App\Models\MconTrading\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB;

class CustomerController extends Controller
{
    protected function CustomerCode($customer = false)
    {
        $count = Customer::when($customer, function($query) use($customer) {
                return $query->where('id', '<', $customer->id)
                    ->where(DB::raw('substr(`created_at`, 1, 4)'), date('Y', strtotime($customer->created_at)));
            })
            ->when(!$customer, function($query) {
                return $query->where(DB::raw('substr(`created_at`, 1, 4)'), date('Y'));
            })
            ->count();

        return ($customer ? date('y', strtotime($customer->created_at)) : date('y')) . sprintf("%04d", $count + 1);
    }
    public function index(){

        //first load blade file
        //2nd call vue file in blade file
        //3rd call ajax/datat
        return view('mcontrading.customers.list');
        
    }

    public function data(Request $request)
    {
        $query = Customer::query();
    
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
    
        if($request->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($request->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $qry = $query->paginate($per_page);

        // Return paginated data
        return new QueryBuilderBaseDataTableCollection($qry);
    }
    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        $customerCode = $this->CustomerCode();

        Customer::create(collect($request)->only(['name', 'owner_name', 'email', 'mobile_no', 'address'])->merge([
            'code' => $customerCode,
            'created_by' => auth()->user()->id
        ])->all());

        return redirect()->back()->with('message', 'Customer created successfully.');
    }
    public function show(Customer $customer)
    {
        //
    }
    public function edit(Customer $customer)
    {
        //
    }

    public function update(Request $request, Customer $customer)
    {
        try {
            $customer->update(
                collect($request)->only(['name', 'owner_name', 'email', 'mobile_no', 'address'])->merge([
                    'updated_by' => auth()->user()->id
                ])->all()
            );
    
            return response()->json(['message' => 'Customer updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();
            return response()->json(['message' => 'Customer deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
