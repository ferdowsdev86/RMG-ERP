<?php
namespace App\Http\Controllers\Merch\NewBooking;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Merch\NewBookingService;

class NewBookingController extends Controller
{
    private $newBookingService;

    public function __construct(NewBookingService $newBookingService) {
        $this->newBookingService = $newBookingService;
    }

    public function attributes()
    {
        $data = $this->newBookingService->attributes();
        return response()->json($data);
    }

    public function create()
    {
        if(auth()->user()->can('Create Booking') || auth()->user()->hasRole("Super Admin"))
        {
            return view('merch.new-booking.create');
        }else{
            return redirect()->back();
        }
    }

    public function orderWiseItemList(Request $request)
    {
        $data = $this->newBookingService->orderWiseItemList($request);
        return response()->json($data);
    }

    public function generateItemBookingData(Request $request)
    {
        $data = $this->newBookingService->generateItemBookingData($request);
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data = $this->newBookingService->storeData($request);
        return response()->json($data);
    }

    public function edit(int $id)
    {
        if(auth()->user()->can('Edit Booking') || auth()->user()->hasRole("Super Admin"))
        {
            $data = $this->newBookingService->editData($id);
            if($data['status'] == 'success'){
                return view('merch.new-booking.edit',$data);
            }else{
                return redirect()->back()->with('error',$data['message']);
            }
        }else{
            return redirect()->back();
        }
    }

    public function editBookingItems(Request $request,int $id)
    {
        $data = $this->newBookingService->editBookingItems($request,$id);
        return response()->json($data);
    }

    public function show(int $id)
    {

    }

    public function update(Request $request,int $id)
    {
        $data = $this->newBookingService->updateData($request,$id);
        return response()->json($data);
    }

    public function destroy(int $id)
    {

    }

    public function supplierArticles(int $supplierId)
    {
        $data = $this->newBookingService->getArticles($supplierId);
        return response()->json($data);
    }
    public function buyerItems(int $buyerId)
    {
        $data = $this->newBookingService->getBuyerItems($buyerId);
        return response()->json($data);
    }
}