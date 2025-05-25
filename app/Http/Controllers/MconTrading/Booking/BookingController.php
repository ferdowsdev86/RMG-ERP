<?php

namespace App\Http\Controllers\MconTrading\Booking;

use DB, Auth;
use Carbon\Carbon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PmsModels\Suppliers as Supplier;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\ProductUnit;
use App\Models\MconTrading\BookingMaster;
use App\Models\MconTrading\BookingChild;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BookingController extends Controller{
    public function index(){
        $data = [
            'categories' => Category::orderBy('name', 'asc')->whereUnitId(20)->get()->keyBy('id'),
            'uom' => ProductUnit::get()->keyBy('id'),
        ];
        return view('mcontrading.bookings.list',compact('data'));
    }

    public function data(Request $request){
        $query =  BookingMaster::with(['supplier', 'category', 'bookingChild.product'])->orderBy('booking_id', 'desc')
        ->when($request->booking_id, function ($q) use ($request) {
            $q->where('booking_id', 'like', '%' . $request->booking_id . '%');
        });

        if($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $qry = $query->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function create()
    {
        $products = Product::with(['category', 'productUnit'])
        ->where('sku', 'like', 'MTL-%')
        ->orderBy('name', 'asc')
        ->get()
        ->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'category_name' => optional($p->category)->name,
                'uom_name' => optional($p->productUnit)->unit_name,
            ];
        });

        $data = [
            'suppliers' => Supplier::orderBy('name', 'asc')->where('code', 'like', 'MTL-%')->get(),
            'products' => $products
        ];

        return view('mcontrading.bookings.create', compact('data'));
    }


    public function store(Request $request)
    {
        DB::beginTransaction();
        
        try {
            // Generate booking ID (format: BOOK-YYYYMMDD-XXXX)
            $datePart = Carbon::now()->format('Ymd');
            $lastBooking = BookingMaster::where('booking_id', 'like', 'MTL-'.$datePart.'-%')
                ->orderBy('booking_id', 'desc')
                ->first();
                        
            $sequence = $lastBooking ? (int)substr($lastBooking->booking_id, -4) + 1 : 1;
            $bookingId = 'MTL-' . $datePart . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            // Calculate total quantity
            $totalQty = array_reduce($request->items, function($carry, $item) {
                return $carry + $item['quantity'];
            }, 0);

            // Create booking master
            $bookingMaster = BookingMaster::create([
                'booking_id' => $bookingId,
                'unit_id' => 20, // Fixed value as per requirement
                'supplier_id' => $request->supplier_id,
                'remarks' => $request->notes,
                'total_booking_qty' => $totalQty,
                'created_by' => Auth::id(),
                'created_at' => $request->dateTime,
                'updated_at' => now(),
            ]);

            // dd($bookingMaster);

            // Create booking child records
            $bookingDetails = [];
            foreach ($request->items as $item) {
                $bookingDetails[] = [
                    'booking_id' => $bookingMaster->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['quantity'],
                    'created_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // dd($bookingDetails);

            BookingChild::insert($bookingDetails);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'booking_id' => $bookingId,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $booking = BookingMaster::with(['bookingChild.product', 'supplier'])->findOrFail($id);
        $suppliers = Supplier::orderBy('name', 'asc')->where('code', 'like', 'MTL-%')->get();
        $products = Product::with(['category', 'productUnit'])
        ->where('sku', 'like', 'MTL-%')
        ->orderBy('name', 'asc')
        ->get()
        ->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'category_name' => optional($p->category)->name,
                'uom_name' => optional($p->productUnit)->unit_name,
            ];
        });

        $data = [
            'booking' => $booking,
            'products' => $products,
            'suppliers' => $suppliers,
        ];
        return view('mcontrading.bookings.edit', compact('data'));
    }


    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $booking = BookingMaster::findOrFail($id);

            $totalQty = array_reduce($request->items, function($carry, $item) {
                return $carry + $item['quantity'];
            }, 0);

            $booking->update([
                'supplier_id' => $request->supplier_id,
                'remarks' => $request->notes,
                'total_booking_qty' => $totalQty,
                'updated_at' => now(),
            ]);

            BookingChild::where('booking_id', $booking->id)->delete();

            $bookingDetails = [];
            foreach ($request->items as $item) {
                $bookingDetails[] = [
                    'booking_id' => $booking->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['quantity'],
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            BookingChild::insert($bookingDetails);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Booking updated.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function destroy($id)
    {
        //
    }
}
