<?php
namespace App\Http\Controllers\Merch\NewBooking;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrBookingMaster;
use App\Services\Merch\newPIService;

class NewPIController extends Controller
{
    private $newPIService;

    public function __construct(NewPIService $newPIService) {
        $this->newPIService = $newPIService;
    }

    public function attributes()
    {
        $data = $this->newPIService->attributes();
        return response()->json($data);
    }

    public function create(Request $request)
    {
        if(auth()->user()->can('Create PI') || auth()->user()->hasRole("Super Admin"))
        {
            $booking_no = isset($request->booking_no) ? $request->booking_no : null;
            return view('merch.new-pi.create',compact('booking_no'));
        }else{
            return redirect()->back();
        }
    }
    
    public function generateItemPIData(Request $request)
    {
        $data = $this->newPIService->generateItemPIData($request);
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data = $this->newPIService->storeData($request);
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