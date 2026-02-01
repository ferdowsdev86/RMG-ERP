<?php
namespace App\Http\Controllers\Merch\NewBooking;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrBookingMaster;
use App\Services\Merch\NewPIService;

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
        if(auth()->user()->can('Edit PI') || auth()->user()->hasRole("Super Admin"))
        {
            $data = $this->newPIService->editData($id);
            if($data['status'] == 'success'){
                return view('merch.new-pi.edit',$data);
            }else{
                return redirect()->back()->with('error',$data['message']);
            }
        }else{
            return redirect()->back();
        }
    }

    public function editPiItems(int $id)
    {
        $data = $this->newPIService->editPiItems($id);
        return response()->json($data);
    }

    public function show(int $id)
    {

    }

    public function update(Request $request,int $id)
    {
        $data = $this->newPIService->updateData($request,$id);
        return response()->json($data);
    }

    public function revisePI(int $id)
    {
        if(auth()->user()->can('Edit PI') || auth()->user()->hasRole("Super Admin"))
        {
            $data = $this->newPIService->editData($id);
            if($data['status'] == 'success'){
                return view('merch.new-pi.revise',$data);
            }else{
                return redirect()->back()->with('error',$data['message']);
            }
        }else{
            return redirect()->back();
        }
    }

    public function revisePiItems(int $id)
    {
        $data = $this->newPIService->editPiItems($id);
        return response()->json($data);
    }

    public function createRevisePI(Request $request)
    {
        $data = $this->newPIService->createRevisePI($request);
        return response()->json($data);
    }

    public function cancelPiItems(int $id)
    {
        $data = $this->newPIService->cancelPiItems($id);
        return response()->json($data);
    }

    public function destroy(int $id)
    {

    }
}