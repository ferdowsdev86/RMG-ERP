<?php
namespace App\Http\Controllers\Merch\NewBooking;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Merch\MrBookingMaster;
use Illuminate\Support\Facades\Storage;
use App\Services\Merch\NewBookingService;
use App\Exports\Merch\OrderPOBookingReportExcel;
use App\Exports\Merch\OrderPOBookingReportOtherExcel;
use App\Exports\Merch\OrderPOBookingReportThreadExcel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewBookingController extends Controller
{
    private $newBookingService;
    private $replace_key = [
        "{BOOKING_DATE}",
        "{DELIVERY_DATE}",
        "{BANK_NAME}",
        "{BANK_ADDRESS}",
        "{BANK_BRANCH}",
        "{SWIFT_CODE}",
    ];

    public function __construct(NewBookingService $newBookingService) {
        $this->newBookingService = $newBookingService;
    }

    public function attributes()
    {
        $data = $this->newBookingService->attributes();
        return response()->json($data);
    }

    public function threadStockData(Request $request)
    {
        $data = $this->newBookingService->threadStockData($request);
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
    public function downloadFiles(MrBookingMaster $booking)
    {
        return $this->_downloadFilesAsZip($booking->files->pluck('file'), 'booking-files-'.$booking->mr_booking_id.'.zip');
    }

    private function _downloadFilesAsZip(Collection $filePaths, string $zipName = 'booking-files.zip')
    {
        // Validate that all files exist (optional but recommended)
        $missing = $filePaths->filter(fn($path) => !Storage::disk('public')->exists($path));
        if ($missing->isNotEmpty()) {
            abort(404, 'Some files not found.');
        }

        return new StreamedResponse(function () use ($filePaths) {
            $zip = new \ZipArchive();
            $tmpFile = tempnam(sys_get_temp_dir(), 'zip');
            $zip->open($tmpFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

            foreach ($filePaths as $path) {
                $fileContent = Storage::disk('public')->get($path);
                // Use only the filename (not full path) inside the ZIP for cleaner structure
                $fileName = basename($path);
                $zip->addFromString($fileName, $fileContent);
            }

            $zip->close();

            // Stream the zip file to the browser
            readfile($tmpFile);
            
            // Clean up temp file after streaming
            unlink($tmpFile);
        }, 200, [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $zipName . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function bookingReport(Request $request, MrBookingMaster $booking)
    {
        // dd($booking);
        $booking_id = $booking->mr_booking_id;
        $data = $this->bookingReportData($booking_id);

        $view_type = $request["view_type"];
        $supply_send = $request->supply_send ?? 0;
        $booking_info = $data["booking_info"];
        // $booking_items_id = $booking_info->mr_cat_item_id;
       // $booking_order_id = $booking_info->order_id;
        $bookingMaster = $data["bookingMaster"];
        $bookingDetails = $data["bookingDetails"];
       // dd($bookingDetails);
        $buyer_id = $bookingMaster[0]->mr_buyer_b_id;
        $mr_booking_garment_qty = collect($bookingDetails)
            ->unique("order_code")
            ->sum("mr_booking_garment_qty");
        $greige_order_qty = $bookingDetails->first()->greige_order_qty ?? "";
        $depends_on = $bookingDetails->first()->depends_on ?? "";

        $booking_category = $data["booking_category"];
        $reportType = $data["reportType"];
        $getTex = thread_tex_by_id();
        $getShade = thread_shade_by_id();
        $color = material_color_by_id();
        $size = size_by_id();
        $brandList = brand_by_id();
        $getSeason = season_by_id();
        $tape_color = tape_color_by_id();
        $article = article_by_id();
        $uom = uom_by_id();
        $carton_type = carton_by_id();
        $getCountry = country_by_id();
        $po_no_list = [];

        $thread_brand = DB::table("mr_thread_brand")
            ->get()
            ->keyBy("id");
        // dd($thread_brand);
        $total_booking_qty_master = $bookingMaster->first()->total_booking_qty;
        // dd($total_booking_qty_master);

        $zipper_uom = "";
        if ($bookingMaster->first()->zipper_uom != 0) {
            $zipper_uom = isset($bookingMaster->first()->zipper_uom)
                ? $uom[$bookingMaster->first()->zipper_uom]->measurement_name
                : "";
        }

        // dd($booking_item_id,$bookingDetails);
        $mr_booking_ids = collect($bookingDetails)
            ->pluck("id")
            ->unique();
        $items = collect($bookingDetails)
            ->pluck("item_name", "mr_cat_item_id")
            ->unique();
        if (sizeof($items) > 1) {
            $item_name = implode(", ", $items->all());
        } else {
            $item_name = $items->first();
        }
        $booking_items_id = $items->keys();

        $order_codes = collect($bookingDetails)
            ->pluck("order_code", "order_id")
            ->unique();

        $order_ref_no = implode(", ", $order_codes->all());
        // if(sizeof($order_codes)>1){
        //     $order_ref_no = implode(', ', $order_codes->all());
        // }else{
        //     $order_ref_no = $order_codes->first();
        // }

        $order_ids = $order_codes->keys();

        $product_no_info = collect($bookingDetails)
            ->pluck("product_no", "order_id")
            ->unique();

        $product_no = implode(",", $product_no_info->all());

        $po_info = DB::table("mr_purchase_order")
            ->whereIn("mr_order_entry_order_id", $order_ids)
            ->select("po_no")
            ->get()
            ->unique()
            ->values();

        // $po_info = new stdClass();
        $po_no = implode(",", array_column($po_info->all(), "po_no"));

        $order_style = collect($bookingDetails)
            ->pluck("stl_id")
            ->unique();
        $style_info = DB::table("mr_style")
            ->whereIn("stl_id", $order_style)
            ->select("stl_no", "mr_season_se_id", "stl_year")
            ->get();

        // dd($style_info);

        $stl_no = implode(",", array_column($style_info->all(), "stl_no"));

        if (sizeof($style_info) > 1) {
            $season_info = [];
            for ($i = 0; $i < sizeof($style_info); $i++) {
                $season_info[] =
                    $getSeason[$style_info[$i]->mr_season_se_id]->se_name .
                    "-" .
                    $style_info[$i]->stl_year;
            }
            $season = array_unique($season_info);
            $season = implode(",", $season);
        } else {
            $season =
                isset($getSeason[$style_info->first()->mr_season_se_id]) ? $getSeason[$style_info->first()->mr_season_se_id]->se_name : '' .
                "-" .
                $style_info->first()->stl_year;
        }

        if ($reportType == "Fabric") {
            $booking_date = date(
                "d-M-y",
                strtotime($bookingMaster->first()->created_at)
            );
            if ($booking_category == "Assort") {
                $greige_date = !empty($bookingMaster->first()->ref_date)
                    ? $bookingMaster->first()->ref_date
                    : "";
            } else {
                $greige_date = $booking_date;
                $assort_date = !empty($bookingMaster->first()->ref_date)
                    ? $bookingMaster->first()->ref_date
                    : "";
            }
        }

        if ($reportType == "Thread") {
            $getDetails = [];
            foreach ($booking_info->toArray() as $key => $single_booking_info) {
                $query = DB::table("mr_booking_details as mbd")
                    ->where("booking_id", $single_booking_info->id)
                    ->select(
                        "mbd.crl_id",
                        "mbd.tape_id",
                        "mbd.size_id",
                        "mbd.size_length",
                        "mbd.shade_id",
                        "mbd.tex_id",
                        "mbd.req_qty",
                        "mbd.qty",
                        "mbd.stock_booking_qty",
                        "mbd.garment_qty",
                        "mbd.unit_consumption",
                        "mbd.price",
                        "mbd.description",
                        "mbd.brand",
                        "mbd.po_id",
                        "mbd.remarks",
                        'mbd.percentage',
                        'mbd.extra_qty',
                        'mbd.value'
                    );
                if ($booking_category == "Assort") {
                    $query
                        ->leftJoin(
                            "mr_purchase_order as mpo",
                            "mbd.po_id",
                            "=",
                            "mpo.po_id"
                        )
                        ->addSelect(
                            "mpo.remarks as pc_nine",
                            "mpo.clr_id as pcnine_color_id",
                            "mpo.po_qty as po_garment_qty"
                        );
                }
                $query = $query->get();
                $getDetails[$single_booking_info->id] = $query
                    ->groupBy("crl_id")
                    ->map(function ($q, $key) {
                        $colorGroup = new \stdClass();
                        $colorGroup->colors = collect($q)
                            ->groupBy("shade_id")
                            ->map(function ($i) {
                                $shadeGroup = new \stdClass();
                                $shadeGroup->shades = collect($i);
                                $shadeGroup->shadeRowSpan = collect($i)->count();
                                return $shadeGroup;
                            })
                            ->values()
                            ->all();
                        $colorGroup->colorRowSpan = collect($q)->count();
                        return $colorGroup;
                    })
                    ->values();
            }

            // dd($getDetails);
        } elseif ($reportType == "Others" || $reportType == "Fabric") {
            $getDetails = $bookingDetails;
            // dd($getDetails);
        } else {
            if ($reportType == "Zipper" || $reportType == "Hidden Zipper") {
                $getDetails = [];
                foreach ($booking_info->toArray() as $key => $single_booking_info) {
                    $getItems = DB::table("mr_booking_size_details as mbd")
                        ->select("mbd.*", "mpo.remarks as pc_nine","mpo.po_no")
                        ->leftJoin(
                            "mr_purchase_order as mpo",
                            "mbd.po_id",
                            "=",
                            "mpo.po_id"
                        )
                        ->where("mbd.booking_id", $single_booking_info->id)
                        ->orderBy("mbd.id", "asc")
                        ->get();

                    $po_no_list = collect($po_no_list)->merge($getItems->pluck('po_no')->unique())->values()->all();

                    $getDetails[$single_booking_info->id]['items'] = collect($getItems)
                        ->groupBy("clr_id")
                        ->map(function ($q) use ($single_booking_info){
                            $color = (object)[];
                            $color->clr_id = collect($q)->first()->clr_id;
                            $color->pc_nine = collect($q)->first()->pc_nine;
                            $color->description = collect($q)->first()->description;
                            $color->teeth_color = collect($q)->first()->teeth_color;
                            $color_po = json_decode($single_booking_info->po_details,true) ?? [];
                            $po = $color_po[$color->clr_id] ?? [];
                            
                            $color->po_no = count($po) > 0 ? implode(', ',collect($po)->pluck('po_no')->toArray()) : '';
                            $color->puller_color = collect(
                                $q
                            )->first()->puller_color;
                            $color->teeth_color_reference = collect(
                                $q
                            )->first()->teeth_color_reference;
                            $color->puller_color_reference = collect(
                                $q
                            )->first()->puller_color_reference;
                            $color->tape = collect($q)
                                ->groupBy("tape_id")
                                ->map(function ($t) {
                                    $tape = (object)[];
                                    $tape->tape_id = collect($t)->first()->tape_id;
                                    $tape->sizes = collect($t)->map(function ($s) {
                                        $product_size = explode(
                                            ",",
                                            $s->mr_product_size_name
                                        );
                                        $sizes = [];
                                        if (count($product_size) > 0) {
                                            foreach (
                                                $product_size
                                                as $key => $value
                                            ) {
                                                $size_name = preg_split(
                                                    "/(\/| \?|=|X|x|-)/",
                                                    $value
                                                )[0];
                                                $check_size = preg_split(
                                                    "/(\/| \?|=|X|x|-)/",
                                                    $value
                                                );
                                                $check_size_integer = end(
                                                    $check_size
                                                );
                                                $sizes[] = !(int)$check_size_integer
                                                    ? $value
                                                    : $check_size_integer;
                                            }
                                        }

                                        $s->mr_product_size_name =
                                            count($sizes) > 0
                                                ? rtrim(implode(", ", $sizes), ",")
                                                : "";

                                        return $s;
                                    });
                                    $tape->rowSpan = count($t);
                                    return $tape;
                                })
                                ->values();
                            $color->rowSpan = count($q);
                            return $color;
                        })
                        ->values();

                    $getDetails[$single_booking_info->id]['rowSpan'] = collect($getDetails[$single_booking_info->id]['items'])->sum("rowSpan");
                }
                $getDetails = collect($getDetails);
            //    dd($getDetails);
            }
            else {
                $query = DB::table("mr_booking_details as mbd")
                    ->where("mbd.booking_id", $booking_info->id)
                    ->select(
                        "mbd.crl_id",
                        "mbd.tape_id",
                        "mbd.size_id",
                        "mbd.size_length",
                        "mbd.shade_id",
                        "mbd.tex_id",
                        "mbd.qty",
                        "mbd.garment_qty",
                        "mbd.unit_consumption",
                        "mbd.price",
                        "mbd.description",
                        "mbd.brand",
                        "mbd.po_id",
                        "mbd.teeth_color",
                        "mbd.puller_color",
                        "mbd.remarks",
                        'mbd.percentage',
                        'mbd.extra_qty',
                        'mbd.value'
                    );
                if ($booking_category == "Assort") {
                    $query
                        ->leftJoin(
                            "mr_purchase_order as mpo",
                            "mbd.po_id",
                            "=",
                            "mpo.po_id"
                        )
                        ->addSelect(
                            "mpo.remarks as pc_nine",
                            "mpo.clr_id as pcnine_color_id",
                            "mpo.po_qty as po_garment_qty"
                        );
                }
                $getDetails = $query->get();
            }

            // dd($request->export);
            if (
                $request->export != "mesaurementPdf" &&
                $request->export != "mesaurementExcel" &&
                $request->export != "pdf" &&
                $reportType != "Zipper" &&
                $reportType != "Hidden Zipper"
            ) {
                $getDetails = collect($getDetails)->chunk(10);
            }

        }
       
        $po_numbers = count($po_no_list) > 0 ? implode(', ',array_unique($po_no_list)) : null;
        $styleWash = $data["styleWash"];
        $poNo = $data["poNo"];
        $garment_exfactory_date = $data["garment_exfactory_date"];
        $bookingTerms = $data["bookingTerms"];
        $userName = $data["userName"];
        // $totalBooking = $data['totalBooking'];
        // $totalPrice = $data['totalPrice'];
        $uniqueBooking = $data["uniqueBooking"];
        $orderQty = $data["orderQty"];
        $export = $request->export;
        $notify_unit = $bookingMaster[0]->notify_unit_id ? DB::table('hr_unit')->where('hr_unit_id',$bookingMaster[0]->notify_unit_id)->first() : [];
        // dd($notify_unit);
        $bookingMasterInformation = view(
            "merch.order_booking.order_po_booking.get_other_booking_master_information",
            compact(
                "bookingMaster",
                "booking_category",
                "styleWash",
                "userName",
                "item_name",
                "product_no",
                "buyer_id",
                "booking_id",
                "poNo",
                "order_ref_no",
                "garment_exfactory_date",
                "season",
                "stl_no",
                'notify_unit',
                'po_numbers'
            )
        )->render();
        $reportDetailsSupllyer = '';

        // dd($booking_category,
        //     $styleWash,
        //     $userName,
        //     $item_name,
        //     $product_no,
        //     $buyer_id,
        //     $booking_id,
        //     $poNo,
        //     $order_ref_no,
        //     $garment_exfactory_date,
        //     $season,
        //     $stl_no,
        //     $notify_unit,
        //     $po_numbers);
      
        // helper (optional)
        function deep_copy($value) {
            return unserialize(serialize($value));
        }

        switch ($reportType) {
            case 'Fabric':
                $reportDetails = view(
                    "merch.order_booking.order_po_booking.get_fabric_booking_master_information",
                    array_merge(
                        compact('stl_no', 'season', 'order_ref_no', 'po_no', 'garment_exfactory_date', 'bookingMaster', 'booking_category', 'styleWash', 'userName', 'item_name', 'greige_date', 'buyer_id', 'booking_date', 'product_no'),
                        ['getDetails' => deep_copy($getDetails)]
                    )
                )->render();

                $reportDetails = view(
                    'merch.order_booking.order_po_booking.get_fabric_report',
                    array_merge(
                        compact('bookingDetails', 'uniqueBooking', 'orderQty', 'size', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'greige_order_qty','mr_booking_garment_qty'),
                        ['getDetails' => deep_copy($getDetails)]
                    )
                )->render();
                break;

            case 'Zipper':
                $reportDetails = view(
                    'merch.order_booking.order_po_booking.get_zipper_report',
                    array_merge(
                        compact('zipper_uom','bookingDetails', 'uniqueBooking', 'orderQty', 'size', 'tape_color','booking_category','brandList','getSeason','color','buyer_id','article','export','greige_order_qty','mr_booking_garment_qty','po_numbers','bookingMaster'),
                        ['getDetails' => deep_copy($getDetails)]
                    )
                )->render();
                break;

            case 'Thread':
                // make *separate* deep copies for each view (each view might mutate)
                $getDetailsCopy1 = deep_copy($getDetails);
                $reportDetails = view(
                    'merch.order_booking.order_po_booking.get_thread_report',
                    array_merge(
                        compact('bookingDetails', 'uniqueBooking', 'supply_send','orderQty', 'size', 'getTex', 'getShade', 'booking_category', 'brandList', 'getSeason', 'color', 'buyer_id', 'article', 'greige_order_qty', 'total_booking_qty_master', 'thread_brand','mr_booking_garment_qty'),
                        ['getDetails' => $getDetailsCopy1]
                    )
                )->render();

                $getDetailsCopy2 = deep_copy($getDetails);
                $reportDetailsSupllyer = view(
                    'merch.order_booking.order_po_booking.get_thread_report_for_supllyer',
                    array_merge(
                        compact('bookingDetails', 'uniqueBooking','orderQty','size','getTex','getShade','booking_category','brandList','getSeason','color','buyer_id','article','greige_order_qty','total_booking_qty_master','thread_brand','mr_booking_garment_qty','supply_send'),
                        ['getDetails' => $getDetailsCopy2]
                    )
                )->render();
                break;

            default:
                $reportDetails = view(
                    'merch.order_booking.order_po_booking.get_others_report',
                    array_merge(
                        compact('bookingDetails','uniqueBooking','orderQty','size','getTex','booking_category','brandList','getSeason','color','buyer_id','article','greige_order_qty','depends_on','carton_type','uom','mr_booking_garment_qty'),
                        ['getDetails' => deep_copy($getDetails)]
                    )
                )->render();
        }


        // dd($getDetails);


        if ($request->export == 'pdf') {
            $pdf = PDF::loadView('merch.order_booking.order_po_booking.order_po_booking_report_pdf', compact('bookingMaster', 'bookingMasterInformation', 'reportDetails', 'bookingTerms', 'styleWash', 'userName', 'export'));
            return $pdf->download('order-po-booking-' . $booking_id . '.pdf');
        }
        if ($request->export == "mesaurementPdf") {
            $pdf = PDF::loadView(
                "merch.order_booking.order_po_booking.order_po_booking_report_pdf",
                compact(
                    "bookingMaster",
                    "bookingMasterInformation",
                    "reportDetails",
                    "reportDetailsSupllyer",
                    "bookingTerms",
                    "styleWash",
                    "userName",
                    "export"
                )
            );
            return $pdf->download("order-po-booking-" . $booking_id . ".pdf");
        }

        if ($request->export == "mesaurementExcel") {
            $itemName = collect($bookingDetails)->pluck('item_name')->unique()->implode(' ')??'';
            $order_ref_no = collect($bookingDetails)->pluck('order_code')->unique()->implode('_')??'';
            $garment_exfactory_date = collect($bookingDetails)->pluck('order_delivery_date')->unique()->implode('_')??'';
            $garmentQty = collect($bookingDetails)->unique('order_code')->pluck('mr_booking_garment_qty')->implode('_')??'';
            // dd($garmentQty, $bookingDetails);
            $excel_data["bookingMaster"] = $bookingMaster;
            $excel_data["booking_category"] = $booking_category;
            $excel_data["styleWash"] = $styleWash;
            $excel_data["userName"] = $userName;
            $excel_data["item_name"] = $item_name;
            $excel_data["product_no"] = $product_no;
            $excel_data["buyer_id"] = $buyer_id;
            $excel_data["booking_id"] = $booking_id;
            $excel_data["zipper_uom"] = $zipper_uom;
            $excel_data["bookingDetails"] = $bookingDetails;
            $excel_data["uniqueBooking"] = $uniqueBooking;
            $excel_data["orderQty"] = $orderQty;
            $excel_data["getDetails"] = $getDetails;
            $excel_data["color"] = $color;
            $excel_data["size"] = $size;
            $excel_data["tape_color"] = $tape_color;
            $excel_data["booking_category"] = $booking_category;
            $excel_data["brandList"] = $brandList;
            $excel_data["getSeason"] = $getSeason;
            $excel_data["article"] = $article;
            $excel_data["reportType"] = $reportType;
            $excel_data["greige_order_qty"] = $greige_order_qty;

            $filename = $itemName." booking_".$garment_exfactory_date.'_' . $order_ref_no . "_" . $garmentQty . ".xlsx";
            // $filename = "order-po-booking-Report.xlsx";
            return Excel::download(
                new OrderPOBookingReportExcel($excel_data),
                $filename
            );
        }

        if ($request->export == "thread") {

            $excel_data["bookingMaster"] = $bookingMaster;
            $excel_data["bookingMasterInformation"] = $bookingMasterInformation;
            $excel_data["styleWash"] = $styleWash;
            $excel_data["userName"] = $userName;
            $excel_data["item_name"] = $item_name;
            $excel_data["product_no"] = $product_no;
            $excel_data["buyer_id"] = $buyer_id;
            $excel_data["booking_id"] = $booking_id;
            $excel_data["zipper_uom"] = $zipper_uom;
            $excel_data["bookingDetails"] = $bookingDetails;
            $excel_data["order_ref_no"] = $order_ref_no;
            $excel_data["reportDetails"] = $reportDetails;
            $excel_data["uniqueBooking"] = $uniqueBooking;
            $excel_data["orderQty"] = $orderQty;
            $excel_data["getDetails"] = $getDetails;
            $excel_data["size"] = $size;
            $excel_data["getTex"] = $getTex;
            $excel_data["getShade"] = $getShade;
            $excel_data["booking_category"] = $booking_category;
            $excel_data["brandList"] = $brandList;
            $excel_data["getSeason"] = $getSeason;
            $excel_data["color"] = $color;
            $excel_data["article"] = $article;
            $excel_data["thread_brand"] = $thread_brand;
            $excel_data["total_booking_qty_master"] = $total_booking_qty_master;
            $excel_data["greige_order_qty"] = $greige_order_qty;
            $excel_data["supply_send"] = $supply_send;

            // dd($excel_data["reportDetails"]);
            $filename =
                $item_name .
                "_" .
                $stl_no .
                "_" .
                $bookingMaster[0]->delivery_date .
                "_" .
                $order_ref_no .
                "_" .
                $greige_order_qty .
                ".xlsx";
            $filename = str_replace("/", "-", $filename);

            return Excel::download(
                new OrderPOBookingReportThreadExcel($excel_data),
                $filename
            );
        }

        if ($request->export == "other") {
            $itemName = collect($bookingDetails)->pluck('item_name')->unique()->implode(' ')??'';
            $excel_data["bookingMaster"] = $bookingMaster;
            $excel_data["bookingMasterInformation"] = $bookingMasterInformation;
            $excel_data["styleWash"] = $styleWash;
            $excel_data["userName"] = $userName;
            $excel_data["item_name"] = $item_name;
            $excel_data["product_no"] = $product_no;
            $excel_data["booking_id"] = $booking_id;
            $excel_data["zipper_uom"] = $zipper_uom;
            $excel_data["uom"] = $uom;
            $excel_data["order_ref_no"] = $order_ref_no;
            $excel_data["uniqueBooking"] = $uniqueBooking;
            $excel_data["reportDetails"] = $reportDetails;
            $excel_data["bookingDetails"] = $bookingDetails;
            $excel_data["orderQty"] = $orderQty;
            $excel_data["getDetails"] = $getDetails;
            $excel_data["size"] = $size;
            $excel_data["getTex"] = $getTex;
            $excel_data["getShade"] = $getShade;
            $excel_data["booking_category"] = $booking_category;
            $excel_data["brandList"] = $brandList;
            $excel_data["getSeason"] = $getSeason;
            $excel_data["color"] = $color;
            $excel_data["country"] = $getCountry;
            $excel_data["carton_type"] = $carton_type;
            $excel_data["buyer_id"] = $buyer_id;
            $excel_data["article"] = $article;
            $excel_data["depends_on"] = $depends_on;
            $excel_data["garment_exfactory_date"] = $garment_exfactory_date;
            $excel_data["total_booking_qty_master"] = $total_booking_qty_master;
            $excel_data["greige_order_qty"] = $greige_order_qty;
            $filename = $itemName." booking_".$garment_exfactory_date.'_' . $order_ref_no . "_" . $greige_order_qty . ".xlsx";

            $filename = str_replace('/', '-', $filename);
            return Excel::download(
                new OrderPOBookingReportOtherExcel($excel_data),
                $filename
            );
        }

        // DB::enableQueryLog();
        $data = [];
        $data['zipper_data'] = [];
        // $data['zipper_data'] = DB::table("mr_booking_masters as m")
        //             ->select(
        //                 DB::raw('ROW_NUMBER() OVER (ORDER BY d.id) as serial'),
        //                 'i.item_name as item',
        //                 'd.qty',
        //                 'd.garment_qty',
        //                 'd.size_length',
        //                 'po.po_no as po',
        //                 'cnt.cnt_name as country',
        //                 'c.clr_name as color1',
        //                 'c.clr_addt_name as color2',
        //                 'o.order_code as order',
        //                 's.stl_no as style',
        //                 'se.se_name as season',
        //                 'a.art_name as article',
        //                 'a.construction',
        //                 'a.composition',
        //                 'u.measurement_name as uom',
        //                 'tc.tape_color',
        //                 DB::raw('CASE WHEN m.mr_buyer_b_id = 49 THEN d.teeth_color_reference ELSE d.teeth_color END as teeth_color'),
        //                 DB::raw('CASE WHEN m.mr_buyer_b_id = 49 THEN d.puller_color_reference ELSE d.puller_color END as puller_color'),
        //                 DB::raw('CASE WHEN m.mr_buyer_b_id = 49 THEN "Referance" ELSE "" END as color_suffix'),
        //                 'm.zipper_library_type', 'd.po_id', 'd.clr_id', 'd.tape_id'
        //             )
        //             ->leftJoin("mr_booking as b", "b.booking_master_id", "m.id")
        //             ->leftJoin("mr_booking_details as d", "d.booking_id", "b.id")
        //             ->leftJoin("mr_tape_color as tc", "tc.id", "d.tape_id")
        //             ->leftJoin("mr_cat_item as i", "i.id", "b.mr_cat_item_id")
        //             ->leftJoin("mr_purchase_order as po", "po.po_id", "d.po_id")
        //             ->leftJoin("mr_country as cnt", "d.country_id", "cnt.cnt_id")
        //             ->leftJoin("mr_material_color as c", "d.clr_id", "c.clr_id")
        //             ->leftJoin("mr_order_entry as o", "b.order_id", "o.order_id")
        //             ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
        //             ->leftJoin("mr_season as se", "se.se_id", "o.mr_season_se_id")
        //             ->leftJoin("mr_article as a", "b.art_id", "a.id")
        //             ->leftJoin("uom as u", "b.uom", "u.id")
        //             ->where('m.new_booking', 1)
        //             ->where('m.id', $booking->id)
        //             ->whereIn('b.mr_cat_item_id', [26,189,586,636])
        //             // ->where('b.depends_on', 9)
        //             ->get()->toArray();
        // rdump($data['zipper_data']);

        $zipperQuery = DB::table("mr_booking_masters as m")
                            ->select(
                                DB::raw('ROW_NUMBER() OVER (ORDER BY d.id) as serial'),
                                'i.item_name as item',
                                // DB::raw('SUM(d.qty) as qty'),
                                // DB::raw('SUM(d.garment_qty) as garment_qty'),
                                DB::raw('d.qty as qty'),
                                DB::raw('d.garment_qty as garment_qty'),
                                'b.description',
                                'd.size_length',
                                // 'po.po_no as po',
                                DB::raw("
                                    CASE 
                                        WHEN m.zipper_library_type = 1 
                                        THEN GROUP_CONCAT(DISTINCT po.po_no ORDER BY po.po_no SEPARATOR ', ')
                                        WHEN m.zipper_library_type = 2 
                                        THEN GROUP_CONCAT(DISTINCT d.po_no ORDER BY d.po_no SEPARATOR ', ')
                                        ELSE NULL 
                                    END AS po
                                "),
                                'cnt.cnt_name as country',
                                'c.clr_name as color1',
                                'c.clr_addt_name as color2',
                                // 'o.order_code as order',
                                // 's.stl_no as style',
                                // 'se.se_name as season',
                                // 'a.art_name as article',
                                // DB::raw("GROUP_CONCAT(DISTINCT a.art_name ORDER BY a.art_name SEPARATOR ', ') AS article"),
                                DB::raw("a.art_name AS article"),
                                'a.construction',
                                'a.composition',
                                'd.unit_consumption as consumption',
                                'u.measurement_name as uom',
                                'tc.tape_color',
                                DB::raw('CASE WHEN m.mr_buyer_b_id = 49 THEN d.teeth_color_reference ELSE d.teeth_color END as teeth_color'),
                                DB::raw('CASE WHEN m.mr_buyer_b_id = 49 THEN d.puller_color_reference ELSE d.puller_color END as puller_color'),
                                DB::raw('CASE WHEN m.mr_buyer_b_id = 49 THEN "Referance" ELSE "" END as color_suffix'),
                                'm.zipper_library_type',
                                'd.po_id',
                                'd.clr_id',
                                'd.tape_id',
                                DB::raw("CONCAT_WS('-', d.clr_id, d.tape_id, d.size_length) as ct_key"),
                                DB::raw("CONCAT_WS('-', d.po_id, d.clr_id, d.tape_id, d.size_length) as pct_key"),
                                'obb.bom_term as trade_term',
                                // DB::raw("GROUP_CONCAT(DISTINCT d.size_name ORDER BY d.size_name SEPARATOR ',') AS size_name"),
                                DB::raw("d.size_name AS size_name"),
                                // DB::raw("GROUP_CONCAT(DISTINCT d.mr_product_size_name ORDER BY d.mr_product_size_name SEPARATOR ',') AS mr_product_size_name"),
                                DB::raw("d.mr_product_size_name AS mr_product_size_name"),
                                // 'd.size_name',
                                // 'd.mr_product_size_name',
                            )
                            ->leftJoin("mr_booking as b", "b.booking_master_id", "m.id")
                            ->leftJoin("mr_booking_details as d", "d.booking_id", "b.id")
                            ->leftJoin("mr_tape_color as tc", "tc.id", "d.tape_id")
                            ->leftJoin("mr_cat_item as i", "i.id", "b.mr_cat_item_id")
                            ->leftJoin("mr_purchase_order as po", "po.po_id", "d.po_id")
                            ->leftJoin("mr_country as cnt", "d.country_id", "cnt.cnt_id")
                            ->leftJoin("mr_material_color as c", "d.clr_id", "c.clr_id")
                            // ->leftJoin("mr_order_entry as o", "b.order_id", "o.order_id")
                            // ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                            // ->leftJoin("mr_season as se", "se.se_id", "o.mr_season_se_id")
                            ->leftJoin("mr_article as a", "b.art_id", "a.id")
                            ->leftJoin("uom as u", "b.uom", "u.id")
                            ->leftJoin("mr_order_bom_costing_booking as obb", function($join){
                                $join->on('obb.id', '=', 'b.mr_order_bom_costing_booking_id');
                            })
                            ->where('m.new_booking', 1)
                            ->where('m.id', $booking->id)
                            ->whereIn('b.mr_cat_item_id', [26, 189, 586, 636])
                            // ->when($booking->zipper_library_type == 1, function ($q) {
                            //     return $q->groupBy(DB::raw("CONCAT_WS('-', d.po_id, d.clr_id, d.tape_id, d.size_length)"));
                            // })
                            // ->when($booking->zipper_library_type == 2, function ($q) {
                            //     return $q->groupBy(DB::raw("CONCAT_WS('-', d.clr_id, d.tape_id, d.size_length)"));
                            // })
                            ->groupBy('d.id')
                            ->orderBy('d.id');

        $rawZipperData = $zipperQuery->get();
        // dd($rawZipperData);

        // $rawZipperData = $zipperQuery->get()->map(function ($item) {
        //     $item->size_name;
        //     $sizeItm = explode(',', $item->mr_product_size_name);
        //     // dd($sizeItm);

        //     // Group by the part before 'x'
        //     $grouped = [];
        //     foreach ($sizeItm as $size) {
        //         if (preg_match('/^(\d+)x(\d+)$/', $size, $matches)) {
        //             $base = $matches[1];  // e.g., "28"
        //             $length = $matches[2]; // e.g., "30"

        //             if (!isset($grouped[$base])) {
        //                 $grouped[$base] = [];
        //             }
        //             $grouped[$base][] = (int)$length;
        //         }
        //     }

        //     // Build the formatted strings
        //     $result = [];
        //     foreach ($grouped as $base => $lengths) {
        //         // Remove duplicates, sort numerically
        //         $uniqueLengths = array_unique($lengths);
        //         sort($uniqueLengths, SORT_NUMERIC);

        //         $result[] = $base . 'x(' . implode(',', $uniqueLengths) . ')';
        //     }

        //     // Sort by base size (optional, but looks nice)
        //     sort($result, SORT_NATURAL);

        //     $item->size = implode(', ', $result);
        //     // foreach($sizeItm as $key => $size) {
        //     //     $sizeItm[$key] = str_replace($item->size_name.'x', '', $size);
        //     // }
        //     // $item->size = $item->size_name . "x(" . implode(',', $sizeItm) . ")";

        //     return $item;
        // });

        // $libraryType = $rawZipperData->isNotEmpty() ? $rawZipperData->first()->zipper_library_type : null;

        // $groupedData = collect();

        // if ($libraryType == 2) {
        //     // Group by clr_id + tape_id → sum qty and garment_qty
        //     $serial = 1;
        //     $groupedData = $rawZipperData->groupBy(['ct_key'])->map(function ($group) use (&$serial) {
        //         return $group->groupBy('size_length')->map(function ($_group) use (&$serial) {
        //             $first = $_group->first();

        //             return (object) [
        //                 'serial'             => $serial++,
        //                 'item'               => $first->item,
        //                 'qty'                => $_group->sum('qty'),
        //                 'garment_qty'        => $_group->sum('garment_qty'),
        //                 'size_length'        => $first->size_length,
        //                 'size'               => $first->size,
        //                 'po'                 => $first->po,
        //                 'country'            => $first->country,
        //                 'color1'             => $first->color1,
        //                 'color2'             => $first->color2,
        //                 'order'              => $first->order,
        //                 'style'              => $first->style,
        //                 'season'             => $first->season,
        //                 'article'            => $first->article,
        //                 'construction'       => $first->construction,
        //                 'composition'        => $first->composition,
        //                 'consumption'        => $first->consumption,
        //                 'uom'                => $first->uom,
        //                 'tape_color'         => $first->tape_color,
        //                 'teeth_color'        => $first->teeth_color,
        //                 'puller_color'       => $first->puller_color,
        //                 'color_suffix'       => $first->color_suffix,
        //                 'zipper_library_type'=> $first->zipper_library_type,
        //                 'po_id'              => $first->po_id,
        //                 'clr_id'             => $first->clr_id,
        //                 'tape_id'            => $first->tape_id,
        //                 'trade_term'         => $first->trade_term,
        //             ];
        //         })->values();
        //         // $first = $group->first();

        //         // return (object) [
        //         //     'serial'             => '-', // or generate new serial if needed
        //         //     'item'               => $first->item,
        //         //     'qty'                => $group->sum('qty'),
        //         //     'garment_qty'        => $group->sum('garment_qty'),
        //         //     'size_length'        => $first->size_length,
        //         //     'po'                 => '-', // or collect all POs
        //         //     'country'            => $first->country,
        //         //     'color1'             => $first->color1,
        //         //     'color2'             => $first->color2,
        //         //     'order'              => $first->order,
        //         //     'style'              => $first->style,
        //         //     'season'             => $first->season,
        //         //     'article'            => $first->article,
        //         //     'construction'       => $first->construction,
        //         //     'composition'        => $first->composition,
        //         //     'uom'                => $first->uom,
        //         //     'tape_color'         => $first->tape_color,
        //         //     'teeth_color'        => $first->teeth_color,
        //         //     'puller_color'       => $first->puller_color,
        //         //     'color_suffix'       => $first->color_suffix,
        //         //     'zipper_library_type'=> $first->zipper_library_type,
        //         //     'po_id'              => $first->po_id,
        //         //     'clr_id'             => $first->clr_id,
        //         //     'tape_id'            => $first->tape_id,
        //         // ];
        //     })->first()->values();

        // } elseif ($libraryType == 3) {
        //     // Group by po_id + clr_id + tape_id
        //     $groupedData = $rawZipperData->groupBy(['pct_key'])->map(function ($group) {
        //         return $group->groupBy('size_length')->map(function ($_group) use (&$serial) {
        //             $first = $_group->first();

        //             return (object) [
        //                 'serial'             => '-',
        //                 'item'               => $first->item,
        //                 'qty'                => $_group->sum('qty'),
        //                 'garment_qty'        => $_group->sum('garment_qty'),
        //                 'size_length'        => $first->size_length,
        //                 'size'               => $first->size,
        //                 'po'                 => $first->po,
        //                 'country'            => $first->country,
        //                 'color1'             => $first->color1,
        //                 'color2'             => $first->color2,
        //                 'order'              => $first->order,
        //                 'style'              => $first->style,
        //                 'season'             => $first->season,
        //                 'article'            => $first->article,
        //                 'construction'       => $first->construction,
        //                 'composition'        => $first->composition,
        //                 'consumption'        => $first->consumption,
        //                 'uom'                => $first->uom,
        //                 'tape_color'         => $first->tape_color,
        //                 'teeth_color'        => $first->teeth_color,
        //                 'puller_color'       => $first->puller_color,
        //                 'color_suffix'       => $first->color_suffix,
        //                 'zipper_library_type'=> $first->zipper_library_type,
        //                 'po_id'              => $first->po_id,
        //                 'clr_id'             => $first->clr_id,
        //                 'tape_id'            => $first->tape_id,
        //                 'trade_term'         => $first->trade_term,
        //             ];
        //         })->values();

        //         // $first = $group->first();

        //         // return (object) [
        //         //     'serial'             => '-',
        //         //     'item'               => $first->item,
        //         //     'qty'                => $group->sum('qty'),
        //         //     'garment_qty'        => $group->sum('garment_qty'),
        //         //     'size_length'        => $first->size_length,
        //         //     'po'                 => $first->po,
        //         //     'country'            => $first->country,
        //         //     'color1'             => $first->color1,
        //         //     'color2'             => $first->color2,
        //         //     'order'              => $first->order,
        //         //     'style'              => $first->style,
        //         //     'season'             => $first->season,
        //         //     'article'            => $first->article,
        //         //     'construction'       => $first->construction,
        //         //     'composition'        => $first->composition,
        //         //     'uom'                => $first->uom,
        //         //     'tape_color'         => $first->tape_color,
        //         //     'teeth_color'        => $first->teeth_color,
        //         //     'puller_color'       => $first->puller_color,
        //         //     'color_suffix'       => $first->color_suffix,
        //         //     'zipper_library_type'=> $first->zipper_library_type,
        //         //     'po_id'              => $first->po_id,
        //         //     'clr_id'             => $first->clr_id,
        //         //     'tape_id'            => $first->tape_id,
        //         // ];
        //     })->values();

        // } else {
            // No grouping — keep original rows
            $groupedData = $rawZipperData;
        // }

        // dd($groupedData);

        // Re-add serial numbers after grouping
        $data['zipper_data'] = $groupedData->map(function ($item, $index) {
            $item->serial = $index + 1;
            return $item;
        })->toArray();

        // rdd($data['zipper_data']);

        $data['thread_data'] = [];
        $data['thread_data'] = DB::table("mr_booking_masters as m")
                    ->select(
                        DB::raw('ROW_NUMBER() OVER (ORDER BY d.id) as serial'),
                        'i.item_name as item',
                        'd.qty',
                        'd.garment_qty',
                        'sz.mr_product_pallete_name as size',
                        'd.size_length',
                        'po.po_no as po',
                        'cnt.cnt_name as country',
                        'c.clr_name as color1',
                        'c.clr_addt_name as color2',
                        'o.order_code as order',
                        's.stl_no as style',
                        'se.se_name as season',
                        'a.art_name as article',
                        'a.construction',
                        'a.composition',
                        'u.measurement_name as uom',
                        'sd.shade_name',
                        'txc.tex_name',
                        'd.remarks',
                        'bnd.name as brand_name',
                        'd.req_qty',
                        'd.stock_booking_qty',
                        'd.qty',
                        'obb.bom_term as trade_term',
                        'd.percentage'
                    )
                    ->leftJoin("mr_booking as b", "b.booking_master_id", "m.id")
                    ->leftJoin("mr_booking_details as d", "d.booking_id", "b.id")
                    ->leftJoin("mr_cat_item as i", "i.id", "b.mr_cat_item_id")
                    ->leftJoin("mr_product_size as sz", "d.size_id", "sz.id")
                    ->leftJoin("mr_purchase_order as po", "po.po_id", "d.po_id")
                    ->leftJoin("mr_country as cnt", "d.country_id", "cnt.cnt_id")
                    ->leftJoin("mr_material_color as c", "d.clr_id", "c.clr_id")
                    ->leftJoin("mr_order_entry as o", "b.order_id", "o.order_id")
                    ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                    ->leftJoin("mr_season as se", "se.se_id", "o.mr_season_se_id")
                    ->leftJoin("mr_article as a", "b.art_id", "a.id")
                    ->leftJoin("uom as u", "b.uom", "u.id")
                    ->leftJoin("mr_supplier_shades as sd", "sd.id", "d.shade_id")
                    ->leftJoin("mr_tex_count as txc", "txc.id", "d.tex_id")
                    ->leftJoin("mr_thread_brand as bnd", "bnd.id", "d.brand")
                    ->leftJoin("mr_order_bom_costing_booking as obb", function($join){
                        $join->on('obb.id', '=', 'b.mr_order_bom_costing_booking_id');
                    })
                    ->where('m.new_booking', 1)
                    ->where('m.id', $booking->id)
                    ->whereIn('b.mr_cat_item_id', [38,167,632])
                    // ->where('b.depends_on', 9)
                    ->get()->toArray();
        // dd($data['thread_data']);

        $data['custom_data'] = [];
        // $data['custom_data'] = DB::table("mr_booking_masters as m")
        //             ->select(
        //                 DB::raw('ROW_NUMBER() OVER (ORDER BY d.id) as serial'),
        //                 'i.item_name as item',
        //                 'd.qty',
        //                 'd.garment_qty',
        //                 'sz.mr_product_pallete_name as size',
        //                 'd.size_length',
        //                 'po.po_no as po',
        //                 'cnt.cnt_name as country',
        //                 'c.clr_name as color1',
        //                 'c.clr_addt_name as color2',
        //                 'o.order_code as order',
        //                 's.stl_no as style',
        //                 'se.se_name as season',
        //                 'a.art_name as article',
        //                 'a.construction',
        //                 'a.composition',
        //                 'u.measurement_name as uom'
        //             )
        //             ->leftJoin("mr_booking as b", "b.booking_master_id", "m.id")
        //             ->leftJoin("mr_booking_details as d", "d.booking_id", "b.id")
        //             ->leftJoin("mr_cat_item as i", "i.id", "b.mr_cat_item_id")
        //             ->leftJoin("mr_product_size as sz", "d.size_id", "sz.id")
        //             ->leftJoin("mr_purchase_order as po", "po.po_id", "d.po_id")
        //             ->leftJoin("mr_country as cnt", "d.country_id", "cnt.cnt_id")
        //             ->leftJoin("mr_material_color as c", "d.clr_id", "c.clr_id")
        //             ->leftJoin("mr_order_entry as o", "b.order_id", "o.order_id")
        //             ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
        //             ->leftJoin("mr_season as se", "se.se_id", "o.mr_season_se_id")
        //             ->leftJoin("mr_article as a", "b.art_id", "a.id")
        //             ->leftJoin("uom as u", "b.uom", "u.id")
        //             ->where('m.new_booking', 1)
        //             ->where('m.id', $booking->id)
        //             ->where('b.depends_on', 9)
        //             ->get()->toArray();

        $data['other_data'] = [];
        $data['other_data'] = DB::table("mr_booking_masters as m")
                    ->select(
                        DB::raw('ROW_NUMBER() OVER (ORDER BY d.id) as serial'),
                        'i.item_name as item',
                        'd.qty',
                        'd.garment_qty',
                        'sz.mr_product_pallete_name as size',
                        // 'd.size_length',
                        DB::raw("CASE 
                            WHEN d.size_length REGEXP '^[0-9]+(\\.[0-9]+)?$' 
                            THEN CAST(d.size_length AS DECIMAL(10,2))
                            ELSE NULL 
                        END as size_length"),
                        'po.po_no as po',
                        'cnt.cnt_name as country',
                        'c.clr_name as color1',
                        'c.clr_addt_name as color2',
                        'o.order_code as order',
                        's.stl_no as style',
                        'se.se_name as season',
                        'a.art_name as article',
                        'a.construction',
                        'a.composition',
                        'u.measurement_name as uom',
                        'd.unit_consumption as consumption',
                        DB::raw('COALESCE(d.stock_booking_qty, 0) AS stock_booking_qty')
                    )
                    ->leftJoin("mr_booking as b", "b.booking_master_id", "m.id")
                    ->leftJoin("mr_booking_details as d", "d.booking_id", "b.id")
                    ->leftJoin("mr_cat_item as i", "i.id", "b.mr_cat_item_id")
                    ->leftJoin("mr_product_size as sz", "d.size_id", "sz.id")
                    ->leftJoin("mr_purchase_order as po", "po.po_id", "d.po_id")
                    ->leftJoin("mr_country as cnt", "d.country_id", "cnt.cnt_id")
                    ->leftJoin("mr_material_color as c", "d.clr_id", "c.clr_id")
                    ->leftJoin("mr_order_entry as o", "b.order_id", "o.order_id")
                    ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                    ->leftJoin("mr_season as se", "se.se_id", "o.mr_season_se_id")
                    ->leftJoin("mr_article as a", "b.art_id", "a.id")
                    ->leftJoin("uom as u", "b.uom", "u.id")
                    ->where('m.new_booking', 1)
                    ->where('m.id', $booking->id)
                    // ->where('b.depends_on', '<>', 9) // not custom
                    ->whereNotIn('b.mr_cat_item_id', [38,167,632, 26,189,586,636]) // not thread, not zipper
                    ->get()->toArray();

        // rdd($data['other_data']);

        // dump(DB::getQueryLog());
        // dd($data['custom_data']);

        return view(
            "merch.order_booking.order_po_booking.order_po_booking_report_new",
            compact(
                "data",
                "bookingMaster",
                "bookingMasterInformation",
                "reportDetails",
                "reportDetailsSupllyer",
                "bookingTerms",
                "styleWash",
                "userName",
                "booking_id",
                "reportType",
                'view_type',
                "booking_category",
                "styleWash",
                "userName",
                "item_name",
                "product_no",
                "buyer_id",
                "booking_id",
                "poNo",
                "order_ref_no",
                "garment_exfactory_date",
                "season",
                "stl_no",
                "notify_unit",
                "po_numbers"
            )
        );
    }

    protected function bookingReportData($booking_id)
    {
        $data = [];
        $bookingMaster = DB::table("mr_booking_masters as a")
            ->select([
                "a.*",'nu.hr_unit_name as notify_unit',
                "b.sup_id",
                "b.sup_name",
                "mscpi.scp_details",
                "c.b_name",
                "d.hr_unit_name",
                "d.hr_unit_address",
                "d.hr_unit_telephone",
                "d.hr_unit_logo",
            ])
            ->leftJoin("mr_supplier as b", "a.booking_supplier_id", "b.sup_id")
            ->leftJoin(
                "mr_sup_contact_person_info as mscpi",
                "b.sup_id",
                "mscpi.sup_id"
            )
            ->leftJoin("mr_buyer as c", "a.mr_buyer_b_id", "c.b_id")
            ->leftJoin("hr_unit as d", "a.unit_id", "d.hr_unit_id")
            ->leftJoin("hr_unit as nu", "a.notify_unit_id", "nu.hr_unit_id")
            ->where("a.mr_booking_id", $booking_id)
            ->get();

        $booking_category = $bookingMaster->first()->category ?? '';
        $booking_info = DB::table("mr_booking as a")
            ->where("a.mr_booking_id", $booking_id)
            ->get();

        $booking_type = $booking_info->first()->booking_type ?? '';
        $booking_cat_id = $booking_info->first()->mr_cat_item_mcat_id ?? '';
        $booking_item_id = $booking_info->first()->mr_cat_item_id ?? '';
        $reportType = "Others";

        switch (true) {
            case $booking_cat_id == 1:
                $reportType = "Fabric";
                break;
            case $booking_cat_id == 2 &&
                ($booking_item_id == 26 || $booking_item_id == 586 || $booking_item_id == 189):
                //zipper
                $reportType = "Zipper";
                break;
            case $booking_cat_id == 2 && ($booking_item_id == 167 || $booking_item_id == 632):
                //Thread
                $reportType = "Thread";
                break;
            default:
                //Others
                $reportType = "Others";
        }

        $query = DB::table("mr_booking as a")
            ->leftJoin("mr_order_entry as b", "a.order_id", "b.order_id")
            ->leftJoin("mr_style as c", "b.mr_style_stl_id", "c.stl_id")
            ->leftJoin("mr_cat_item as f", "a.mr_cat_item_id", "f.id")
            ->where("a.mr_booking_id", $booking_id);

        if ($booking_type == "order_costing") {
            $query
                ->leftJoin(
                    "mr_order_bom_costing_booking as h",
                    "a.mr_order_bom_costing_booking_id",
                    "h.id"
                )
                ->leftJoin("mr_article as i", "h.mr_article_id", "i.id");
        }

        if ($booking_type == "po_costing") {
            $query
                ->leftJoin(
                    "mr_po_bom_costing_booking as h",
                    "a.mr_order_bom_costing_booking_id",
                    "h.id"
                )
                ->leftJoin("mr_article as i", "h.mr_article_id", "i.id");
        }

        $query->select([
            "a.id",
            "a.mr_booking_id",
            "a.booking_qty",
            "a.booking_value",
            "a.size as greige_size",
            "a.booking_unit_price as greige_unit_price",
            "a.created_by",
            "a.mr_material_color_id",
            "a.mr_cat_item_id",
            "a.order_id",
            "a.qty as mr_booking_garment_qty",
            "a.delivery_date",
            "a.description",
            "a.booking_consumption",
            "a.uom as booking_uom",
            "b.order_code",
            "b.order_qty as greige_order_qty",
            "b.mr_season_se_id",
            "b.order_delivery_date",
            "b.product_no",
            "c.stl_id",
            "c.stl_no",
            "c.stl_year",
            "c.mr_brand_br_id",
            "f.item_name",
            "h.consumption as greige_consumption",
            "h.extra_percent",
            "h.uom",
            "h.size as assort_size",
            "h.clr_id as assort_clr_id",
            "h.bom_term",
            "h.depends_on",
            "i.id as art_id",
            "i.construction","a.po_details"
        ]);

        if ($reportType == "Others" || $reportType == "Fabric") {
            $query
                ->leftJoin(
                    "mr_booking_details as mbd",
                    "a.id",
                    "mbd.booking_id"
                )
                ->leftJoin(
                    "mr_purchase_order as mpo",
                    "mbd.po_id",
                    "mpo.po_id"
                )
                ->addSelect(
                    "mbd.crl_id",
                    "mbd.tape_id",
                    "mbd.size_id",
                    "mbd.size_length",
                    "mbd.shade_id",
                    "mbd.tex_id",
                    "mbd.qty",
                    "mbd.garment_qty as details_gmt_qty",
                    "mbd.unit_consumption as details_consumption",
                    "mbd.price",
                    "mbd.description as details_description",
                    "mbd.brand",
                    "mbd.po_id",
                    "mpo.po_no",
                    "mpo.vendor_code",
                    "mpo.po_delivery_country as country_id",
                    "mpo.remarks as pc_nine",
                    "mbd.stock_booking_qty",
                    "mbd.carton_type_id",
                    "mbd.remarks"
                );
        }

        $bookingDetails = $query->get();

        $garment_exfactory_date = $bookingDetails->first()->order_delivery_date;

        $styleId = $bookingDetails[0]->stl_id;
        $orderId = $bookingDetails[0]->order_id;
        $orderId = collect($bookingDetails)
            ->pluck("order_id")
            ->unique();

        $poNo = DB::table("mr_purchase_order as a")
            ->select(["a.po_no"])
            ->whereIn("a.mr_order_entry_order_id", $orderId)
            ->get()
            ->pluck("po_no")
            ->unique()
            ->toArray();

        $poNo = implode(",", $poNo);
        // dd($orderId,$poNo);
        $styleWash = DB::table("mr_stl_wash_type as a")
            ->select(["b.wash_name"])
            ->leftJoin("mr_wash_type as b", "b.id", "a.mr_wash_type_id")
            ->where("a.mr_style_stl_id", $styleId)
            ->get()
            ->pluck("wash_name")
            ->toArray();
        $styleWash = implode(",", $styleWash);

        $supplier_id = $bookingMaster[0]->booking_supplier_id;
        if (!empty($bookingMaster[0]->booking_supplier_id)) {
            $supplier_id = $bookingMaster[0]->booking_supplier_id;
        } else {
            $supplier_id = $bookingMaster[0]->mr_supplier_sup_id;
        }
        $delivery_date =
            date("d-M-y", strtotime($bookingDetails[0]->delivery_date)) ?? "";

        $supplier_data = Supplier::findOrFail($supplier_id);
        $supplier_bank = DB::table("supplier_bank_accounts as sb")
            ->select(
                "sb.*",
                "b.bank_name",
                "br.branch_name",
                "br.address",
                "br.swift_code"
            )
            ->join("bank as b", "sb.bank_id", "=", "b.id")
            ->join("bank_branch as br", "sb.bank_branch_id", "=", "br.id")
            ->where("sb.mr_supplier_id", $supplier_id)
            ->first();

        $bank_name = $bank_address = $bank_branch = $swift_code = "";
        $bank_name = $supplier_bank ? $supplier_bank->bank_name : "";
        $bank_address = $supplier_bank ? $supplier_bank->address : "";
        $bank_branch = $supplier_bank ? $supplier_bank->branch_name : "";
        $swift_code = $supplier_bank ? $supplier_bank->swift_code : "";
        $booking_date = $bookingMaster[0]->created_at
            ? date("d-M-y", strtotime($bookingMaster[0]->created_at))
            : "";
        $replace_key_value = [
            $booking_date,
            $delivery_date,
            $bank_name,
            $bank_address,
            $bank_branch,
            $swift_code,
        ];

        $bookingTerms = $supplier_data
            ? ($supplier_data->terms_conditions
                ? str_replace(
                    $this->replace_key,
                    $replace_key_value,
                    $supplier_data->terms_conditions
                )
                : "")
            : "";

        $findUser = DB::table("users as a")
            ->select(["a.name"])
            ->where("a.id", $bookingDetails[0]->created_by)
            ->get();
        $userName = isset($findUser[0]) ? $findUser[0]->name : '';

        $uniqueBooking = array_unique(
            collect($bookingDetails)
                ->sortBy("order_code")
                ->pluck("order_code")
                ->toArray()
        );
        $orderQty = collect($bookingDetails)
            ->sortBy("order_code")
            ->pluck("order_qty")
            ->toArray();

        $data["bookingMaster"] = $bookingMaster;
        $data["bookingDetails"] = $bookingDetails;
        $data["booking_category"] = $booking_category;
        $data["reportType"] = $reportType;
        $data["styleWash"] = $styleWash;
        $data["poNo"] = $poNo;
        $data["bookingTerms"] = $bookingTerms;

        $data["userName"] = $userName;
        $data["garment_exfactory_date"] = $garment_exfactory_date;
        // $data['totalBooking'] = $totalBooking;
        // $data['totalPrice'] = $totalPrice;
        $data["booking_info"] = in_array($reportType,[ "Zipper","Hidden Zipper",'Thread','D-CORE']) ? $booking_info : $booking_info->first();

        $data["uniqueBooking"] = $uniqueBooking;
        $data["orderQty"] = $orderQty;

        return $data;
    }

    public function colorList()
    {
        $all_colors = collect(unique_material_color_by_id())->filter(function ($q) {
            return !empty($q->clr_name);
        })->unique('clr_name')->map(function($q){
            return ['id'=> $q->clr_id,'name'=>$q->clr_combine_name];
        })->values()->toArray();
        return response()->json($all_colors);
    }
}