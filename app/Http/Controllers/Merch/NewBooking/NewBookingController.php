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

    }

    public function show(int $id)
    {

    }

    public function update(Request $request,int $id)
    {

    }

    public function destroy(int $id)
    {

    }
}