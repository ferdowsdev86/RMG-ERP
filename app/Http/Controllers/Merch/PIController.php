<?php

namespace App\Http\Controllers\Merch;

use Validator;
use App\Models\Merch\MrFile;
use Illuminate\Http\Request;
use App\Models\Merch\TexCount;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\MrSupplierShade;
use App\Models\Merch\MrCommonApproval;
use App\Services\Merch\BookingPiService;
use App\Repository\Merch\BookingPiRepository;

class PIController extends Controller
{
    protected $bookingPiService;
    protected $bookingPiRepository;

    public function __construct(BookingPiService $bookingPiService, BookingPiRepository $bookingPiRepository)
    {
        $this->bookingPiService = $bookingPiService;
        $this->bookingPiRepository = $bookingPiRepository;
        // ini_set('max_execution_time', 120);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $booking_no = '';
        if ($request->has('booking_no')) {
            $booking_no = $request->booking_no;
        }

        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');
        $data['booking_no'] = $booking_no;
        $data['carton_types'] = collect(carton_by_id())->values();
        $color_by_id = unique_material_color_by_id();
        $data['colors'] = collect($color_by_id)->filter(function($q){
            return !empty($q->clr_name);
        })->unique('clr_name')->all();

        return view('merch.pi.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = json_decode($request->inputs);
        $result['type'] = 'error';
        $validator = Validator::make(collect($input)->all(), [
            'pi_no' => 'required',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required',
            'hs_code' => 'nullable'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'][] = $message;
            }
            return $result;
        }
        return $this->bookingPiService->piStoreProcess($request);
    }

    public function commonPiStore(Request $request)
    {
        $input = json_decode($request->inputs);
        $result['type'] = 'error';
        $validator = Validator::make(collect($input)->all(), [
            'pi_no' => 'required | unique:cm_pi_master,pi_no',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'][] = $message;
            }
            return $result;
        }
        return $this->bookingPiService->piCommonStoreProcess($request);
    }

    public function commonPiUpdate(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'pi_no' => 'required | unique:cm_pi_master,pi_no,' . $request->id,
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'][] = $message;
            }
            return $result;
        }
        return $this->bookingPiService->piCommonUpdateProcess($request);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        $getSize = size_by_id();
        $countries = country_by_id();
        $pi_master = DB::table('cm_pi_master as bm')
            ->select('bm.*', 's.sup_name','bs.sup_name as booking_supplier', 'b.b_shortname as buyer', 'u.hr_unit_short_name as unit_name')
            ->leftJoin('mr_supplier as bs', 'bm.booking_sup_id', '=', 'bs.sup_id')
            ->leftJoin('mr_supplier as s', 'bm.mr_supplier_sup_id', '=', 's.sup_id')
            ->leftJoin('mr_buyer as b', 'bm.mr_buyer_b_id', '=', 'b.b_id')
            ->leftJoin('hr_unit as u', 'bm.unit_id', '=', 'u.hr_unit_id')
            ->where('bm.id', $id)
            ->first();
        if(in_array($pi_master->status, [1,3,6]) && !auth()->user()->hasRole("Super Admin")){
            if($pi_master->status == 3 && $pi_master->create_status == 2){
                // access
            }else{
                toastr()->error('PI is already locked to edit');
                return back();
            }

        }
        $piDetails = DB::table('cm_pi_details as p')
            ->select('p.*', 'b.mr_booking_id', 'b.art_id', 'o.mr_season_se_id', 's.sup_name', 'o.order_code', 'uom.measurement_short_name as uom_name','bom.thread_brand')
            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
            ->leftJoin('mr_supplier as s', 'p.mr_supplier_sup_id', '=', 's.sup_id')
            ->leftJoin('mr_booking as b', 'p.booking_id', 'b.id')
            ->leftJoin('mr_order_bom_costing_booking as bom', 'p.mr_order_bom_costing_booking_id', 'bom.id')
            ->leftJoin('uom', 'p.uom', 'uom.id')
            ->where('p.pi_id', $id)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        $po_details = collect($piDetails)
        ->pluck('po_details')
        ->map(fn($item) => !empty($item) ? json_decode($item, true) : [])
        ->map(fn($item) => array_filter((array) $item, fn($v) => !empty($v)))
        ->filter()
        ->mapWithKeys(fn($item) => $item) // preserve original keys like 19510
        ->toArray();


        $supplier_texes = DB::table('mr_tex_count')
            ->select('id','tex_type', 'supplier_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
                DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
                DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
            ->where([['supplier_id',$pi_master->mr_supplier_sup_id],['b_id',$pi_master->mr_buyer_b_id]])
            ->get();

        $pi_size_details = DB::table('cm_pi_size_details as sd')
            ->leftJoin('mr_material_color as c', 'sd.clr_id', 'c.clr_id')
            ->leftJoin('mr_product_size as s', 'sd.size_id', 's.id')
            ->leftJoin('mr_purchase_order as mpo', 'sd.po_id', '=', 'mpo.po_id')
            ->leftJoin('mr_supplier_shades as t', 'sd.shade_id', 't.id')
            ->leftJoin('mr_thread_brand as b', 'sd.brand', 'b.id')
            ->leftJoin('mr_tex_count as tx', 'sd.tex_id', 'tx.id')
            ->select('sd.*', 'c.clr_name', 'mpo.remarks as pc_nine',
                's.mr_product_pallete_name as size', 't.shade_name', 'b.name as brand', 'tx.tex_name', 'tx.length')
            ->where('sd.cm_pi_master_id', $id)
            ->get();
        collect($pi_size_details)->map(function ($q) use ($countries) {
            $q->country_name = $countries[$q->country_id]->cnt_name ?? null;
            return $q;
        });
        if (!$pi_size_details->isEmpty()) {
            $pi_size_details = collect($pi_size_details)->groupBy('cm_pi_details_id', true);
        }

        $pi_zipper_details = DB::table('cm_pi_zipper_details as zd')
            ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
            ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
            ->leftJoin('mr_purchase_order as mpo', 'zd.po_id', '=', 'mpo.po_id')
            ->select('zd.*', 'c.clr_name', 't.tape_color', 'mpo.remarks as pc_nine')
            ->where('zd.cm_pi_master_id', $id)
            ->get();

        if(count($po_details)>0){
            $pi_zipper_details = $pi_zipper_details->map(function($q){
                $q->clr_po = $q->clr_id.''.implode('',collect(json_decode($q->po_details,true))->pluck('po_id')->toArray());
                $q->po_no = implode(',',collect(json_decode($q->po_details,true))->pluck('po_no')->toArray());
                return $q;
            })->groupBy('cm_pi_details_id', true)->map(function($q){
                return $q->groupBy('clr_po', true)->values();
            });
        }else{
            if (!$pi_zipper_details->isEmpty()) {
                $pi_zipper_details = collect($pi_zipper_details)->groupBy('cm_pi_details_id', true);
            }
        }
       
        $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $pi_master->mr_buyer_b_id)->get()->keyBy('item_id');
        $piDetails = collect($piDetails)->map(function ($q) use ($supplier_texes, $item, $color, $article, $season, $pi_master, $pi_size_details, $pi_zipper_details, $byrItems,$po_details) {
            $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
            $q->article_name = isset($article[$q->art_id]) ? $article[$q->art_id]->art_name : '';
            $q->composition = isset($article[$q->art_id]) ? $article[$q->art_id]->composition : '';
            $q->construction = isset($article[$q->art_id]) ? $article[$q->art_id]->construction : '';
            $q->color_name = isset($color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
            $q->supplier_name = $pi_master->sup_name ?? '';
            $q->booking_sup_id = $pi_master->booking_sup_id ?? '';
            $q->booking_supplier_name = $pi_master->booking_supplier ?? '';
            $q->category_name = $q->mr_cat_item_mcat_id == 1 ? 'fabric' : 'trims';
            $article_id = $q->art_id == null ? 'N/A' : $q->art_id;
            $color_id = $q->clr_id == null ? 'N/A' : $q->clr_id;
            $size = $q->size == null ? 'N/A' : $q->size;
            $q->item_group = $q->order_id . '-' . $q->mr_cat_item_id . '-' . $article_id . '-' . $color_id . '-' . $size;
            $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
            $q->currency = "USD";
            $q->increase_status = isset($byrItems[$q->mr_cat_item_id]) ? 1 : 0;
            $q->buyer_items = [];
            if ($q->increase_status == 1) {
                $q->buyer_items = json_decode($byrItems[$q->mr_cat_item_id]->qty_seg);
            }
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);

            if (in_array($q->depends_on, [1, 2, 3, 4, 5, 6])) {
                if (in_array($q->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord','Draw Cord'])) {
                    $size_details = isset($pi_zipper_details[$q->id]) ? $pi_zipper_details[$q->id] : [];
                    $q->po_size_details = (count($po_details) > 0 ? collect($size_details) : collect($size_details)->groupBy('clr_id'))->map(function ($z) {
                        $color = (object)[];
                        $clr_data = collect($z)->first();
                        $color->clr_id = $clr_data->clr_id;
                        $color->clr_name = $clr_data->clr_name;
                        $color->pc_nine = $clr_data->pc_nine;
                        $color->po_no = $clr_data->po_no ?? null;
                        $color->tape = collect($z)->groupBy('tape_id')->map(function ($t) {
                            $tape = (object)[];
                            $tape->tape_id = collect($t)->first()->tape_id;
                            $tape->tape_color = collect($t)->first()->tape_color;
                            $tape->sizes = collect($t)->map(function ($s) {
                                $product_size = explode(',', $s->mr_product_size_name);
                                $sizes = [];
                                if (count($product_size) > 0) {

                                    foreach ($product_size as $key => $value) {
                                        $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                        $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                        $check_size_integer = end($check_size);
                                        $sizes[] = !(int)$check_size_integer ? $value : $check_size_integer;
                                    }
                                }

                                $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';

                                return $s;
                            });
                            $tape->rowSpan = count($t);
                            return $tape;
                        })->values();
                        $color->rowSpan = count($z);
                        return $color;

                    })->values();
                } elseif ($q->item_name == 'Thread' || $q->item_name == 'D-CORE') {

                    $details = collect([]);
                    $supTexes = collect($supplier_texes)->where('tex_type',$q->item_name == 'D-CORE' ? 'D-CORE' : 'Thread');
                    $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                    // dd($size_details,$supTexes,$q->item_name);
                    $with_color = collect($size_details)->where('clr_id', '<>', 0);

                    if (count($with_color) > 0) {
                        $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) use ($supTexes,$pi_master) {
                            $sd = (object)[];
                            $sd->clr_id = collect($q)->first()->clr_id;
                            $sd->clr_name = collect($q)->first()->clr_name;
                            $sd->pc_nine = collect($q)->first()->pc_nine;
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            if($pi_master->library_type == 1){
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) use ($supTexes) {
                                    $shade = (object)[];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->remarks;

                                    if (count($supTexes) > 0) {
                                        foreach ($supTexes as $index => $tex) {
                                            $pi_tex = collect($sd)->where('tex_id', $tex->id)->first();

                                            $t = (object)[];
                                            $t = clone $tex;
                                            $t->details_id = $pi_tex ? $pi_tex->id : '';
                                            $t->brand = $pi_tex ? $pi_tex->brand : '';
                                            $t->pi_price = $pi_tex ? $pi_tex->pi_price : '';
                                            $t->pi_unit_consumption = $pi_tex ? $pi_tex->pi_unit_consumption : '';
                                            $t->pi_qty = $pi_tex ? $pi_tex->pi_qty : 0;
                                            $t->pi_value = $pi_tex ? number_format($pi_tex->pi_value, 2, '.', '') : 0;

                                            $shade->texes[$index] = $t;
                                        }
                                    }
                                    $shade->total_qty = collect($sd)->sum('pi_qty');
                                    $shade->total_value = collect($sd)->sum('pi_value');
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->count();
                            }elseif($pi_master->library_type == 2){
                                $sd->texes = $q;
                            }else{
                                $sd->texes = $q;
                                // $sd->shades = collect($q)->groupBy('shade_id')->map(function ($s) {

                                // });
                            }
                            $sd->checked = true;
                            return $sd;
                        });
                        $details = collect($details)->merge($with_color);
                    }

                    $without_color = collect($size_details)->where('clr_id', 0);
                    if (count($without_color) > 0) {
                        $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) use ($supTexes,$pi_master) {
                            $sd = (object)[];
                            $sd->clr_id = '';
                            $sd->clr_name = '';
                            $sd->pc_nine = '';
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            if($pi_master->library_type == 1){
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) use ($supTexes) {
                                    $shade = (object)[];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->remarks;
                                    if (count($supTexes) > 0) {
                                        foreach ($supTexes as $index => $tex) {
                                            $pi_tex = collect($sd)->where('tex_id', $tex->id)->first();

                                            $t = (object)[];
                                            $t = clone $tex;
                                            $t->details_id = $pi_tex ? $pi_tex->id : '';
                                            $t->brand = $pi_tex ? $pi_tex->brand : '';
                                            $t->pi_price = $pi_tex ? $pi_tex->pi_price : '';
                                            $t->pi_unit_consumption = $pi_tex ? $pi_tex->pi_unit_consumption : '';
                                            $t->pi_qty = $pi_tex ? $pi_tex->pi_qty : 0;
                                            $t->pi_value = $pi_tex ? number_format($pi_tex->pi_value, 2, '.', '') : 0;
                                            $shade->texes[$index] = $t;
                                        }
                                    }
                                    $shade->total_qty = collect($sd)->sum('pi_qty');
                                    $shade->total_value = collect($sd)->sum('pi_value');
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->count();
                            }else{
                                $sd->texes = $q;
                            }
                            $sd->checked = true;
                            return $sd;
                        });
                        $details = collect($details)->merge($without_color);
                    }
                    $q->po_size_details = $details;
                    $q->total_tex = count($supTexes);
                } else {
                    if ($q->depends_on == 3) {
                        $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                        $q->po_size_details = collect($size_details)->groupBy('clr_name', true)
                            ->map(function ($z) {
                                return $z;
                            });
                    } else if ($q->depends_on == 5) {

                        $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                        $q->po_size_details = collect($size_details)->groupBy('po_id', true);
                    } else if ($q->depends_on == 4) {

                        $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                        $q->po_size_details = collect($size_details)->groupBy('country_name')
                            ->map(function ($z) {
                                return $z->first();
                            });
                    } else if ($q->depends_on == 6) {
                        $q->po_size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id]->each(fn($psd) => $psd->size = explode('x', $psd->size)[0]) : [];
                    } else {
                        $q->po_size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                    }

                    if($q->pi_unit_price == 0){
                        $piCount = collect($q->po_size_details)->count()??1;
                        $piUnitPrice = collect($q->po_size_details)->sum('pi_price')??0;
                        $piValue = collect($q->po_size_details)->sum('pi_value')??0;
                        if($piUnitPrice > 0 && $piCount > 0){
                            $q->pi_unit_price = number_format((float)$piUnitPrice/$piCount, '2', '.', '');
                        }
                        $q->pi_value = number_format((float)$piValue, '2', '.', '');
                    }
                }
            }
            return $q;
        })->filter();

        $pi_master->piDetails = $piDetails;
        // $pi_master->item_name = collect($piDetails)->first()->item_name;
        $colItem = array_column($piDetails->toArray(), 'item_name');
        $colCategory = array_column($piDetails->toArray(), 'category_name');
        if(array_intersect(['Thread', 'D-CORE'], $colItem)){
            $pi_master->item_name = 'Thread';
        }elseif(array_intersect(['Zipper', 'Hidden Zipper', 'Drawcord'], $colItem)){
            $pi_master->item_name = 'Zipper';
        }elseif(array_intersect(['fabric'], $colCategory)){
            $pi_master->item_name = 'Fabric';
        }else{
            $pi_master->item_name = collect($piDetails)->first()->item_name;
        }

        $data['pi_data'] = $pi_master;
        $data['shades'] = MrSupplierShade::select('id','shade_name')
        ->where('supplier_id',$pi_master->mr_supplier_sup_id)->get();
        $data['texes'] = TexCount::where([['supplier_id',$pi_master->mr_supplier_sup_id],['b_id',$pi_master->mr_buyer_b_id]])
        ->select('id','supplier_id','tex_name','length','price','b_id','dcore_price','tex_type',
        DB::raw("CONCAT(CONCAT(tex_name,' (',length),'','M)') as tex_name_length"))->get();
        $data['thread_brands'] = DB::table('mr_thread_brand')->get();
        $data['tapes'] = DB::table('mr_tape_color')->select('id','tape_color')
        ->where('supplier_id',$pi_master->mr_supplier_sup_id)->get();
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['suppliers'] = collect($supplier)->where('status', 1)->values();
        $data['carton_types'] = collect(carton_by_id())->values();
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['units'] = $unit->values();
        $data['articles'] = collect($article)->where('mr_supplier_sup_id',$pi_master->mr_supplier_sup_id)->all();
        // dd($data);
        return view('merch.pi.edit', compact('data'));

    }


    public function update(Request $request)
    {
        $input = json_decode($request->inputs);

        $result['type'] = 'error';
        $validator = Validator::make(collect($input)->all(), [
            'pi_no' => 'required',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required',
            'hs_code' => 'nullable'
        ]);


        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'][] = $message;
            }
            return $result;
        }

        return $this->bookingPiService->piUpdateProcess($request);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function bookingInfo(Request $request)
    {
        return $this->bookingPiService->booking_pi_info($request->booking_no);
    }

    public function selectedBook(Request $request)
    {
        return $this->bookingPiService->selectedItemBookingInfo($request);
    }

    public function piFile($id)
    {
        try {
            $pi = DB::table('cm_pi_master')->select('id', 'status', 'create_status')->where('id', $id)->first();
            $valeus['subject_id'] = $id;
            $valeus['subject_type'] = 'PI';
            $fileName = MrFile::files($valeus);
            return view('merch.pi.pi_files', compact('fileName', 'id', 'pi'));
        } catch (\Exception $e) {
            return 'error';
        }
    }

    public function piOrdCons($id)
    {
        $data['type'] = 'error';
        try {
            $pi = DB::table('cm_pi_master as p')
                ->select('p.id', 'pd.id as details_id', 'pd.order_id', 'pd.mr_cat_item_id as item_id', 'pd.consumption', 'pd.comment', 'o.order_code', 'i.item_name', 's.stl_no', 'pd.size')
                ->leftJoin('cm_pi_details as pd', 'p.id', 'pd.pi_id')
                ->leftJoin('mr_order_entry as o', 'pd.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_cat_item as i', 'pd.mr_cat_item_id', 'i.id')
                ->where('p.id', $id)
                ->get();
            $data['type'] = 'success';
            $data['value'] = $pi;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function piOrdConsUpdate(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        $piId = collect($request->all())->pluck('id')->first();
        $flag = 0;
        try {
            $comments = '';
            foreach ($request->all() as $key => $value) {
                if($value['comment'] != ''){
                    $flag = 1;
                    $comments .= $value['comment'].', ';
                }
                DB::table('cm_pi_details')->where('id', $value['details_id'])->update(['comment'=>$value['comment']]);
            }

            DB::table('cm_pi_master')->where('id', $piId)->update(['review_status'=>$flag]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully updated';
            $data['comments'] = $comments;
            $data['pi_id'] = $piId;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function piFileStore(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $validatedData = $request->validate([
                'files' => 'required',
                'files.*' => 'mimes:csv,txt,xlx,xls,xlsx,pdf,tif,doc,docx,jpg,jpeg,png'
            ]);

            if ($request->TotalFiles > 0) {
                for ($x = 0; $x < $request->TotalFiles; $x++) {
                    if ($request->hasFile('files' . $x)) {
                        $file = $request->file('files' . $x);
                        $filePath = $this->bookingPiService->fileProcess($file);
                        $this->bookingPiRepository->piFileSore($request->pi_id, $filePath, 'PI');
                    }
                }
                DB::commit();
                $data['message'] = 'File Save Successfully!';
                $data['type'] = 'success';
            } else {
                $data['message'] = 'No file choose!';
            }
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }


    /*** Start :: Manual PI ***/
    public function manual_pi()
    {
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();

        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->values();
        $supItems = DB::table('mr_supplier_item_type')->get();
        $data['supplier_items'] = collect($supItems)->groupBy('mr_supplier_sup_id', true)->map(function ($q) {
            return $q->pluck('mcat_id');
        });
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');
        $data['currencies'] = DB::table('currencies')->select('id', 'currency_name')->get();

        return view('merch.pi.manual-create', compact('data'));
    }

    public function fileProcess($file)
    {
        $extension = $file->getClientOriginalExtension();
        $filename = uniqid() . '-' . $file->getClientOriginalName();

        $directory = 'assets/files/pi/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
        //If the directory doesn't already exists.
        if (!is_dir($directory)) {
            //Create our directory.
            mkdir($directory, 0755, true);
        }
        $directory = '/' . $directory;
        $file->move(public_path($directory), $filename);

        $dir = $directory . $filename;

        return $dir;

    }

    public function manual_pi_store(Request $request)
    {

        $input = json_decode($request->inputs);

        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            $randOrder = rand(0, 10000);
            $total_booking_qty = 0;
            $total_booking_value = 0;

            foreach ($input->data as $bookData) {

                foreach ($bookData->orderDetails as $details) {
                    if ($details->orderBom->item_name == 'Thread' || $details->orderBom->item_name == 'Zipper') {
                        $total_booking_qty += $details->orderBom->total_booking_qty ?? 0;
                    } else {
                        $total_booking_qty += $details->orderBom->booking_qty ?? 0;
                    }

                    $total_booking_value += $details->orderBom->total_booking_value ?? 0;
                }
            }

            $booking_master = DB::table('mr_booking_masters')
                ->insert([
                    'mr_booking_id' => $randOrder . $input->supplier_id,
                    'mr_buyer_b_id' => $input->buyer_id,
                    'unit_id' => $input->unit_id,
                    'mr_supplier_sup_id' => $input->supplier_id,
                    'booking_supplier_id' => $input->supplier_id,
                    'delivery_date' => $input->pi_date,
                    'mr_team_id' => null,
                    'remarks' => $input->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'created_by' => auth()->user()->id,
                    'status' => 1,

                ]);

            $input->pi_no = trim($input->pi_no);
            $pi_master = CmPiMaster::create([
                'pi_no' => $input->pi_no,
                'unit_id' => $input->unit_id,
                'mr_buyer_b_id' => $input->buyer_id,
                'mr_supplier_sup_id' => $input->supplier_id,
                'pi_status' => 'Active',
                'pi_date' => $input->pi_date,
                'pi_category' => $input->pi_category,
                'total_pi_value' => $total_booking_value,
                'total_pi_qty' => $total_booking_qty,
                'ship_mode' => $input->ship_mode,
                'created_by' => auth()->user()->id,

            ]);

            if ($request->hasFile("files")) {
                $filePath = $this->fileProcess($request->file('files'));
                $this->bookingPiRepository->piFileSore($pi_master->id, $filePath, 'PI');
            }

            foreach ($input->data as $bookingdetails) {
                $bookingdetails = collect($bookingdetails)->all();
                $item_description = $bookingdetails['item_description'];
                $bookData = collect($bookData)->all();

                foreach ($bookingdetails['orderDetails'] as $bookItemdetails) {
                    $bookItemdetails = collect($bookItemdetails)->all();
                    $bookingdetail = collect($bookItemdetails['orderBom'])->all();

                    if ($bookingdetail['booking_qty'] > 0) {
                        $bookingID = $randOrder . $input->supplier_id;
                        $order_booking_qty = 0;
                        if ($bookingdetail['item_name'] == 'Thread' || $bookingdetail['item_name'] == 'Zipper') {
                            $order_booking_qty += $bookingdetail['total_booking_qty'] ?? 0;
                        } else {
                            $order_booking_qty += $bookingdetail['booking_qty'] ?? 0;
                        }
                        $id = DB::table('mr_booking')
                            ->insertGetId([
                                'mr_booking_id' => $bookingID,
                                'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                                'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                                'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                                'mr_material_color_id' => $bookingdetail['clr_id'],
                                'size' => $bookingdetail['size'],
                                'qty' => $bookingdetail['garments_qty'],
                                'req_qty' => $bookingdetail['total_booking_require_qty'],
                                'booking_qty' => $order_booking_qty,
                                'booking_value' => $bookingdetail['total_booking_value'],
                                'booking_consumption' => $bookingdetail['total_booking_consumption'],
                                'booking_unit_price' => $bookingdetail['booking_unit_price'],
                                'mr_supplier_sup_id' => $input->supplier_id,
                                'delivery_date' => $input->pi_date,
                                'order_id' => $bookingdetail['order_id'],
                                'currency' => $bookingdetail['currency'],
                                'art_id' => $bookingdetail['mr_article_id'],
                                'created_by' => auth()->user()->id,
                                'booking_type' => $bookingdetail['booking_type'],
                                'description' => $item_description
                            ]);

                        DB::table('cm_pi_details')->insert([
                            'pi_id' => $pi_master->id,
                            'booking_id' => $id, //mr_booking id
                            'order_id' => $bookingdetail['order_id'],
                            'mr_supplier_sup_id' => $input->supplier_id,
                            'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                            'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                            'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                            'clr_id' => $bookingdetail['clr_id'],
                            'art_id' => $bookingdetail['mr_article_id'],
                            'size' => $bookingdetail['size'],
                            'consumption' => $bookingdetail['total_booking_consumption'],
                            'uom' => $bookingdetail['uom'],
                            'req_qty' => $bookingdetail['total_booking_require_qty'],
                            'booking_qty' => $order_booking_qty,
                            'currency' => $bookingdetail['currency'],
                            'delivery_date' => $input->pi_date,
                            'pi_qty' => $order_booking_qty,
                            'pi_unit_price' => $bookingdetail['total_booking_price'],
                            'pi_value' => $bookingdetail['total_booking_value']
                        ]);

                        if ($bookingdetail['item_name'] == 'Zipper') {
                            $booking_status = 2;
                            if ($bookingdetail['total_booking_require_qty'] == $order_booking_qty) {
                                $booking_status = 1;
                            }
                            if ($bookingdetail['booking_type'] == 'po_costing') {
                                DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                            } else {
                                DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                            }
                        }

                        if ($bookingdetail['item_name'] == 'Thread') {
                            if ($bookingdetail['booking_type'] == 'po_costing') {
                                DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => 1]);
                            } else {
                                DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => 1]);
                            }
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                $po = collect($po)->all();
                                foreach ($po['shades'] as $key => $shade) {
                                    $shade = collect($shade)->all();
                                    if (!empty($shade['shade_id'])) {
                                        foreach ($shade['tex'] as $key => $value) {
                                            $value = collect($value)->all();
                                            if (!empty($value['unit_consumption']) && !empty($value['price']) && !empty($value['req_qty'])) {
                                                DB::table('mr_booking_details')
                                                    ->insert([
                                                        'booking_id' => $id,
                                                        'po_id' => $po['po_id'],
                                                        'crl_id' => $po['clr_id'],
                                                        'shade_id' => $shade['shade_id'],
                                                        'unit_consumption' => $value['unit_consumption'],
                                                        'tex_id' => $value['id'],
                                                        'brand' => $value['brand'],
                                                        'qty' => $value['req_qty'],
                                                        'garment_qty' => $po['qty'],
                                                        'price' => $value['price'],
                                                        'description' => $item_description
                                                    ]);
                                            }

                                        }
                                    }

                                }

                            }
                        } else if ($bookingdetail['depends_on'] == '1') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                $po = collect($po)->all();
                                DB::table('mr_booking_details')
                                    ->insert([
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'crl_id' => $po['clr_id'],
                                        'qty' => $po['req_qty'],
                                        'garment_qty' => $po['qty'],
                                        'description' => $item_description
                                    ]);
                            }
                        } else if ($bookingdetail['depends_on'] == '2') {
                            foreach ($bookItemdetails['poSize'] as $key => $po) {
                                $po = collect($po)->all();
                                DB::table('mr_booking_details')
                                    ->insert([
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'size_id' => $po['mr_product_size_id'],
                                        'qty' => $po['req_qty'],
                                        'garment_qty' => $po['qty'],
                                        'description' => $item_description
                                    ]);
                            }
                        } else if ($bookingdetail['depends_on'] == '3') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                $po = collect($po)->all();

                                if ($bookingdetail['item_name'] == 'Zipper') {
                                    if (!empty($po['tape_id'])) {
                                        foreach ($po['poSize'] as $key => $value) {
                                            $value = collect($value)->all();
                                            if (!empty($value['size_length']) && !empty($value['unit_consumption']) && !empty($value['booking_price']) && !empty($value['booking_qty'])) {
                                                DB::table('mr_booking_details')
                                                    ->insert([
                                                        'booking_id' => $id,
                                                        'po_id' => $po['po_id'],
                                                        'crl_id' => $po['clr_id'],
                                                        'tape_id' => $po['tape_id'],
                                                        'size_id' => $value['mr_product_size_id'],
                                                        'size_length' => $value['size_length'],
                                                        'unit_consumption' => $value['unit_consumption'],
                                                        'qty' => $value['booking_qty'],
                                                        'garment_qty' => $po['qty'],
                                                        'price' => $value['booking_price'],
                                                        'description' => $item_description,
                                                        'teeth_color' => $value['teeth_color'],
                                                        'puller_color' => $value['puller_color'],
                                                    ]);
                                            }
                                        }
                                    }
                                } else {
                                    foreach ($bookItemdetails['poSize'] as $key => $value) {
                                        $value = collect($value)->all();
                                        if (!empty($value['unit_consumption']) && !empty($value['booking_price']) && !empty($value['booking_qty'])) {
                                            DB::table('mr_booking_details')
                                                ->insert([
                                                    'booking_id' => $id,
                                                    'po_id' => $po['po_id'],
                                                    'crl_id' => $po['clr_id'],
                                                    'tape_id' => $po['tape_id'],
                                                    'size_id' => $value['mr_product_size_id'],
                                                    'size_length' => $value['size_length'],
                                                    'unit_consumption' => $value['unit_consumption'],
                                                    'qty' => $value['booking_qty'],
                                                    'garment_qty' => $po['qty'],
                                                    'price' => $value['booking_price'],
                                                    'description' => $item_description
                                                ]);
                                        }
                                    }
                                }

                            }
                        }
                        if (isset($bookItemdetails['orderPo'])) {
                            $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                            DB::table('mr_purchase_order')->whereIn('po_id', $po_ids)->update(['po_status' => 1]);
                        }
                    }

                }
            }
            $result['type'] = 'success';
            $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking create successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function getItem(Request $request)
    {
        $data['type'] = 'success';
        try {
            $getItems = $this->bookingPiService->filteredOrderItemsList($request);
            $getItems = collect($getItems)->where('precost_req_qty', '>', 0);
            $data['getItems'] = collect($getItems)->sortBy('mr_material_category_mcat_id');
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function seletedGroupItem(Request $request)
    {
        $data['type'] = 'success';
        try {
            $items = json_decode(json_encode($request->all()), FALSE);//Arman
            $singleItem = collect($items)->first();
            $summary = [
                'supplier_name' => $singleItem->supplier_name,
                'item_description' => $singleItem->item_description,
                'composition' => $singleItem->composition,
                'construction' => $singleItem->construction
            ];

            $bookItems = $this->selectedOrdGroupItemBook($request);
            $data['value'] = $bookItems;
            $data['summary'] = $summary;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function selectedOrdGroupItemBook($request)
    {

        $itemDetails = json_decode(json_encode($request->all()), FALSE);
        $itemDetails = collect($itemDetails)->sortBy('category_name');
        $data = collect($itemDetails)->groupBy('item_group', true)
            ->map(function ($s) {
                $b = (object)[];
                $x = array_values($s->toArray());
                $b = clone $x[0];
                $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');
                $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                $b->garments_qty = $s->sum('garments_qty');
                $b->booking_unit_price = $b->precost_unit_price;
                $b->booking_consumption = $b->unit_consumption;
                $b->total_price = number_format((float)($b->unit_consumption * $b->precost_unit_price), 4, '.', '');
                $b->variation_unit_price = number_format((float)($b->precost_unit_price - $b->booking_unit_price), 4, '.', '');
                $b->total_booking_price = $b->total_price;
                $b->variation_total_price = number_format((float)($b->total_price - $b->total_booking_price), 4, '.', '');
                $b->booking_max_qty = $b->precost_req_qty;
                $b->booking_qty = $b->precost_req_qty;
                $b->booking_value = $b->total_value;
                return $b;
            });
        return $data;
    }

    public function seletedItem(Request $request)
    {
        $data['type'] = 'success';
        try {
            $items = json_decode(json_encode($request->all()), FALSE);//Arman
            $bookItems = $this->selectedOrdItemBook($request);
            $data['value'] = $bookItems;
            $data['shades'] = count($items) > 0 ? MrSupplierShade::select('id', 'shade_name')
                ->where('supplier_id', collect($items)->first()->mr_supplier_sup_id)->get() : []; //Arman
            $data['tapes'] = count($items) > 0 ? DB::table('mr_tape_color')->select('id', 'tape_color')
                ->where('supplier_id', collect($items)->first()->mr_supplier_sup_id)->get() : []; //Arman
            $data['summary'] = [
                'item' => collect($bookItems)->first(),
                'item_key' => array_key_first(collect($bookItems)->all()),
                'item_description' => collect($bookItems)->first()->item_description
            ];
            // dd($data['summary']['item']);
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function selectedOrdItemBook($request)
    {
        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $getColor = material_color_by_id();
        $article = article_by_id();
        $getSize = size_by_id();
        $purchaseOrder = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'remarks')
            ->get()
            ->groupBy('mr_order_entry_order_id', true);

        $poSizes = DB::table('mr_po_size_qty')
            ->select('id', 'po_id', 'mr_product_size_id', 'qty')
            ->get();
        // ->groupBy('po_id', true);

        $getTexCount = DB::table('mr_tex_count')
            ->select('id', 'supplier_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
                DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
                DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
            ->get()
            ->groupBy('supplier_id', true);
        $size_measurements = DB::table('mr_size_measurements')->get();


        $itemDetails = json_decode(json_encode($request->all()), FALSE);
        $itemDetails = collect($itemDetails)->sortBy('category_name');
        // dd(collect($itemDetails)->groupBy('item_group', true));
        $data = collect($itemDetails)->groupBy('item_group', true)
            ->map(function ($s) use ($purchaseOrder, $poSizes, $getSize, $getColor, $getTexCount, $size_measurements) {
                $b = (object)[];
                $x = array_values($s->toArray());
                $b = clone $x[0];
                $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');;
                $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                $b->garments_qty = $s->sum('garments_qty');
                $b->booking_qty = $b->precost_req_qty;
                $b->total_booking_value = 0;//Arman
                $b->total_booking_qty = 0;//Arman

                unset($b->item_group);
                // $b->details = $s;
                $b->orderDetails = collect($s)->map(function ($bd) use ($poSizes, $purchaseOrder, $getSize, $getColor, $getTexCount, $size_measurements, $b) {

                    $bd_data = (object)[];
                    $rowspan = 1;
                    $bd->booking_qty = round($bd->precost_req_qty);
                    $bd->total_price = number_format((float)$bd->precost_unit_price * $bd->unit_consumption, 4, '.', '');
                    $bd->total_booking_price = $bd->item_name == 'Thread' ? 0 : $bd->total_price;
                    $bd->booking_unit_price = $bd->item_name == 'Thread' ? 0 : $bd->precost_unit_price;
                    $bd->total_price_variation = $bd->item_name == 'Thread' ? 0 : number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');
                    $bd->total_booking_require_qty = $bd->item_name == 'Thread' ? 0 : $bd->booking_qty;//Arman
                    $bd->total_booking_qty = $bd->item_name == 'Thread' ? 0 : $bd->booking_qty;//Arman

                    $bd->total_req_value = number_format((float)$bd->booking_qty * $bd->total_price, 4, '.', '');
                    $bd->total_booking_req_value = number_format((float)$bd->booking_qty * $bd->total_price, 4, '.', '');
                    $bd->total_booking_value = $bd->item_name == 'Thread' ? 0 : number_format((float)$bd->total_booking_qty * $bd->total_booking_price, 4, '.', '');
                    $bd->total_booking_consumption = $bd->item_name == 'Thread' ? 0 : number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');

                    $bd_data->orderBom = $bd;
                    if ($bd->depends_on != '0' && $bd->depends_on != '') {

                        $orderPo = $purchaseOrder[$bd->order_id] ?? [];
                        $orderPo = collect($orderPo)->map(function ($op) use ($getColor) {
                            $op->color_name = $getColor[$op->clr_id]->clr_name;
                            $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                            $op->shade_id = '';//Arman
                            $op->brand = '';//Arman
                            return $op;
                        });
                        if (in_array($bd->depends_on, [2, 3])) {
                            if (count($orderPo) > 0) {
                                $poId = array_column($orderPo->toArray(), 'po_id');
                                $poSizeData = collect($poSizes)->whereIn('po_id', $poId)->map(function ($pza) use ($getSize) {
                                    $pza->size_name = $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                    return $pza;
                                });
                                $bd_data->poSize = collect($poSizeData)->groupBy('size_name', true)
                                    ->map(function ($q, $k) use ($bd, $size_measurements, $b) {
                                        $ps = (object)[];
                                        $pzs = array_values($q->toArray());
                                        $ps->size_name = $k;
                                        if (!$size_measurements->isEmpty()) {
                                            $measurement = $k ? collect($size_measurements)->where('supplier_id', $bd->mr_supplier_sup_id)->where('size', preg_split("/(\/| \?|=|X|x|-|,|)/", $k)[0])->first() : '';
                                            $ps->size_length = $measurement ? $measurement->measurement : '';
                                        } else {
                                            $ps->size_length = '';
                                        }

                                        $ps->tex_count = '';
                                        $ps->thread_brand = '';
                                        $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                                        $ps->qty = collect($q)->sum('qty');
                                        $ps->req_qty = $bd->item_name == 'Zipper' ? (int)round($ps->qty * $bd->unit_consumption) : round($ps->qty * $bd->unit_consumption);
                                        $ps->booking_qty = $ps->req_qty;
                                        $ps->booking_max_qty = $ps->req_qty;
                                        $ps->unit_consumption = number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                                        $ps->booking_price = $b->precost_unit_price;
                                        $ps->price_variation = 0;
                                        $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 4, '.', '');
                                        $ps->total_require_value = number_format((float)$ps->booking_max_qty * $ps->booking_price, 4, '.', '');
                                        $ps->booking_qty_status = false;
                                        $ps->unit_consumption_status = false;
                                        $ps->booking_price_status = false;
                                        // additional info
                                        $ps->booking_consumption = $ps->unit_consumption;
                                        $ps->booking_unit_price = $b->precost_unit_price;
                                        $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                                        $ps->req_value = $ps->total_value;
                                        $ps->booking_value = $ps->total_value;
                                        $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                                        $ps->teeth_color = '';
                                        $ps->puller_color = '';
                                        return $ps;
                                    })->sortBy('size_name')->values();
                            }
                        } else {
                            $bd_data->poSize = (object)[];
                        }
                        $poSizeGroup = $bd_data->poSize;
                        $bd_data->orderPo = collect($orderPo)->groupBy('color_name', true)
                            ->map(function ($cn, $ck) use ($bd, $getTexCount, $poSizeGroup, $bd_data) {
                                $cs = (object)[];
                                $cns = array_values($cn->toArray());
                                $cs->color_name = $ck;
                                $cs->clr_id = $cns[0]->clr_id;
                                $cs->remarks = $cns[0]->remarks;
                                $cs->additional_color = $cns[0]->additional_color;
                                $cs->size_length = '';
                                $cs->tex_count = '';
                                $cs->thread_brand = '';
                                $cs->po_id = $cns[0]->po_id;
                                $cs->qty = collect($cn)->sum('po_qty');
                                $cs->req_qty = round($cs->qty * $bd->unit_consumption);
                                $cs->req_value = number_format((float)$cs->req_qty * $bd->total_price, 4, '.', '');
                                $cs->booking_qty = $cs->req_qty;
                                $cs->booking_max_qty = $cs->req_qty;
                                if ($bd->item_name == 'Thread') {
                                    $cs->shades[] = [
                                        'shade_id' => '',
                                        'tex' => $getTexCount[$bd->mr_supplier_sup_id],
                                        'total_price' => 0,
                                        'total_booking_qty' => 0,
                                        'total_value' => 0,
                                    ];
                                    $cs->texCount = $getTexCount[$bd->mr_supplier_sup_id];
                                    $cs->totalTexCount = count($getTexCount[$bd->mr_supplier_sup_id]);
                                }
                                if ($bd->item_name == 'Zipper') {
                                    $cs->tape_id = '';
                                    $cs->poSize = $bd_data->poSize;
                                }
                                // additional info
                                $cs->booking_consumption = $bd->unit_consumption;
                                $cs->booking_unit_price = $bd->precost_unit_price;
                                $cs->variation_unit_price = $bd->precost_unit_price - $cs->booking_unit_price;
                                $cs->booking_value = $cs->req_value;
                                $cs->total_booking_price = number_format((float)$cs->booking_consumption * $cs->booking_unit_price, 4, '.', '');
                                if ($bd->depends_on == 3) {
                                    $cs->poSize = $poSizeGroup;
                                }
                                return $cs;
                            })->sortBy('size_name')->values();
                        // $bd_data->total_garments =  collect($bd_data->orderPo)->sum('qty');
                        // $bd_data->total_book_consum =  number_format((float)(collect($bd_data->orderPo)->sum('booking_consumption')/collect($bd_data->orderPo)->count())??0, 4, '.', '');
                        // $bd_data->total_book_unit_price =  number_format((float)(collect($bd_data->orderPo)->sum('booking_unit_price')/collect($bd_data->orderPo)->count())??0, 4, '.', '');
                        // $bd_data->total_book_price =  number_format((float)(collect($bd_data->orderPo)->sum('total_booking_price')/collect($bd_data->orderPo)->count())??0, 4, '.', '');
                        // $bd_data->total_price_varia =  number_format((float)(collect($bd_data->orderPo)->sum('variation_unit_price')/collect($bd_data->orderPo)->count())??0, 4, '.', '');
                        // $bd_data->total_book_req_qty =  collect($bd_data->orderPo)->sum('booking_qty');
                        // $bd_data->total_book_max_req_qty =  $bd_data->total_book_req_qty;
                        // $bd_data->total_req_qty =  collect($bd_data->orderPo)->sum('req_qty');
                        // $bd_data->total_req_value =  number_format((float)collect($bd_data->orderPo)->sum('req_value'), 4, '.', '');
                        // $bd_data->total_book_value =  number_format((float)collect($bd_data->orderPo)->sum('booking_value'), 4, '.', '');

                        $bd_data->total_garments = collect($bd_data->orderPo)->sum('qty');
                        $totalBookingConsumption = collect($bd_data->orderPo)->sum('booking_consumption') ?? 0;
                        $bd_data->total_book_consum = $totalBookingConsumption > 0 ? number_format((float)($totalBookingConsumption / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                        $totalBookingUnitP = collect($bd_data->orderPo)->sum('booking_unit_price') ?? 0;
                        $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                        $totalBookingTotalP = collect($bd_data->orderPo)->sum('total_booking_price') ?? 0;
                        $bd_data->total_book_price = $totalBookingTotalP > 0 ? number_format((float)($totalBookingTotalP / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                        $totalVariPrice = collect($bd_data->orderPo)->sum('variation_unit_price') ?? 0;
                        $bd_data->total_price_varia = $totalVariPrice > 0 ? number_format((float)($totalVariPrice / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                        $bd_data->total_book_req_qty = collect($bd_data->orderPo)->sum('booking_qty');
                        $bd_data->total_book_max_req_qty = $bd_data->total_book_req_qty;
                        $bd_data->total_req_qty = collect($bd_data->orderPo)->sum('req_qty');
                        $bd_data->total_req_value = number_format((float)collect($bd_data->orderPo)->sum('req_value'), 4, '.', '');
                        $bd_data->total_book_value = number_format((float)collect($bd_data->orderPo)->sum('booking_value'), 4, '.', '');
                    } else {
                        $bd_data->total_req_qty = $bd->booking_qty;
                        $bd_data->total_req_value = number_format((float)$bd->booking_qty * $bd->total_price, 4, '.', '');
                    }
                    $bd_data->rowspan = $rowspan;
                    return $bd_data;
                });

                return $b;
            });

        return $data;
    }

    public function commonStore(Request $request)
    {
        $input = json_decode($request->inputs);

        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            $randOrder = rand(0, 10000);
            $total_booking_qty = 0;
            $total_booking_value = 0;
            foreach ($input->data as $bookData) {
                foreach ($bookData->orderDetails as $details) {
                    $total_booking_qty += $details->orderBom->booking_qty ?? 0;
                    $total_booking_value += $details->orderBom->total_booking_value ?? 0;
                }
            }
            $bookingId = $randOrder;
            // dd($bookingId);

            $booking_master = DB::table('mr_booking_masters')
                ->insert([
                    'mr_booking_id' => $randOrder . $input->supplier_id,
                    'mr_buyer_b_id' => $input->buyer_id,
                    'unit_id' => $input->unit_id,
                    'mr_supplier_sup_id' => $input->supplier_id,
                    'booking_supplier_id' => $input->supplier_id,
                    'delivery_date' => $input->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $input->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'created_by' => auth()->user()->id,
                ]);
            $pi_master = CmPiMaster::create([
                'pi_no' => $input->pi_no,
                'unit_id' => $input->unit_id,
                'mr_buyer_b_id' => $input->buyer_id,
                'mr_supplier_sup_id' => $input->supplier_id,
                'pi_status' => 'Active',
                'pi_date' => $input->pi_date,
                'pi_category' => $input->pi_category,
                'total_pi_value' => $total_booking_value,
                'total_pi_qty' => $total_booking_qty,
                'ship_mode' => $input->ship_mode,
                'created_by' => auth()->user()->id,

            ]);
            if ($request->hasFile("files")) {
                $filePath = $this->fileProcess($request->file('files'));
                $this->bookingPiRepository->piFileSore($pi_master->id, $filePath, 'PI');
            }
            foreach ($input->data as $bookingdetails) {
                $bookingdetails = collect($bookingdetails)->all();
                $item_description = $bookingdetails['item_description'];
                $bookData = collect($bookData)->all();

                foreach ($bookingdetails['orderDetails'] as $bookItemdetails) {
                    $bookItemdetails = collect($bookItemdetails)->all();
                    $bookingdetail = collect($bookItemdetails['orderBom'])->all();

                    if ($bookingdetail['booking_qty'] > 0) {
                        $bookingID = $randOrder . $input->supplier_id;
                        $id = DB::table('mr_booking')
                            ->insertGetId([
                                'mr_booking_id' => $bookingID,
                                'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                                'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                                'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                                'mr_material_color_id' => $bookingdetail['clr_id'],
                                'size' => $bookingdetail['size'],
                                'qty' => $bookingdetail['garments_qty'],
                                // 'req_qty' => $bookingdetail['precost_req_qty'],
                                'req_qty' => $bookingdetail['total_booking_require_qty'],
                                'booking_qty' => $bookingdetail['booking_qty'],
                                'booking_value' => $bookingdetail['total_booking_value'],
                                'booking_consumption' => $bookingdetail['total_booking_consumption'],
                                'booking_unit_price' => $bookingdetail['booking_unit_price'],
                                'mr_supplier_sup_id' => $input->supplier_id,
                                'delivery_date' => $input->pi_date,
                                'order_id' => $bookingdetail['order_id'],
                                'currency' => $bookingdetail['currency'],
                                'art_id' => $bookingdetail['mr_article_id'],
                                'created_by' => auth()->user()->id,
                                // 'booking_type' => 'order_costing'
                                'booking_type' => $bookingdetail['booking_type'],
                                'description' => $item_description
                            ]);
                        DB::table('cm_pi_details')->insert([
                            'pi_id' => $pi_master->id,
                            'booking_id' => $id, //mr_booking id
                            'order_id' => $bookingdetail['order_id'],
                            'mr_supplier_sup_id' => $input->supplier_id,
                            'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                            'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                            'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                            'clr_id' => $bookingdetail['clr_id'],
                            'art_id' => $bookingdetail['mr_article_id'],
                            'size' => $bookingdetail['size'],
                            'consumption' => $bookingdetail['total_booking_consumption'],
                            'uom' => $bookingdetail['uom'],
                            'req_qty' => $bookingdetail['total_booking_require_qty'],
                            'booking_qty' => $bookingdetail['booking_qty'],
                            'currency' => $bookingdetail['currency'],
                            'delivery_date' => $input->pi_date,
                            'pi_qty' => $bookingdetail['booking_qty'],
                            'pi_unit_price' => $bookingdetail['total_booking_price'],
                            'pi_value' => $bookingdetail['total_booking_value']
                        ]);
                        $booking_status = 1;
                        if ($bookingdetail['booking_type'] == 'po_costing') {
                            DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                        } else {
                            DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                        }
                        if ($bookingdetail['depends_on'] == '1') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                $po = collect($po)->all();
                                DB::table('mr_booking_details')
                                    ->insert([
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'crl_id' => $po['clr_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'qty' => $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'description' => $item_description
                                    ]);
                            }
                        } else if ($bookingdetail['depends_on'] == '2') {
                            foreach ($bookItemdetails['poSize'] as $key => $po) {
                                $po = collect($po)->all();
                                DB::table('mr_booking_details')
                                    ->insert([
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'size_id' => $po['mr_product_size_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'qty' => $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'description' => $item_description
                                    ]);
                            }
                        } else if ($bookingdetail['depends_on'] == '3') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                $po = collect($po)->all();
                                foreach ($bookItemdetails['poSize'] as $key => $value) {
                                    $value = collect($value)->all();
                                    if (!empty($value['unit_consumption']) && !empty($value['booking_price']) && !empty($value['booking_qty'])) {
                                        DB::table('mr_booking_details')
                                            ->insert([
                                                'booking_id' => $id,
                                                'po_id' => $po['po_id'],
                                                'crl_id' => $po['clr_id'],
                                                'size_id' => $value['mr_product_size_id'],
                                                'size_length' => $value['size_length'],
                                                'unit_consumption' => $value['unit_consumption'],
                                                'qty' => $value['booking_qty'],
                                                'garment_qty' => $po['qty'],
                                                'price' => $value['booking_price'],
                                                'description' => $item_description
                                            ]);
                                    }
                                }

                            }
                        }
                    }
                    if (isset($bookItemdetails['orderPo'])) {
                        $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                        DB::table('mr_purchase_order')->whereIn('po_id', $po_ids)->update(['po_status' => 1]);
                    }

                }
            }
            $result['type'] = 'success';
            $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking create successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function piEdit($id)
    {
        //dd($id);
    }


    public function piDelete($id)
    {
        DB::beginTransaction();
        try {
            $pi = CmPiMaster::findOrFail($id);
            if($pi->new_pi == 1)
            {
                    DB::table('mr_booking_masters')
                ->whereIn('id', explode(',', $pi->booking_master_ids))
                ->update(['status' => 0]);
            }else{
                    DB::table('mr_booking_masters')
                ->where('id', $pi->booking_master_id)
                ->update(['status' => 0]);
            }

            DB::table('cm_pi_zipper_details')
                ->where('cm_pi_master_id', $id)
                ->delete();
        
            DB::table('cm_pi_size_details')
                ->where('cm_pi_master_id', $id)
                ->delete();
        
            MrCommonApproval::where('subject_id', $id)->where('approval_name', 'pi_tt_payment')->delete();
 
            DB::table('cm_pi_details')
                ->where('pi_id', $id)
                ->delete();
      
            $pi->delete();
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Deleted';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function partialPIBooking($booking_no)
    {


        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        $getSize = size_by_id();

        $pi_master = DB::table('cm_pi_details as p')->select('p.pi_id')->leftJoin('mr_booking as b', 'p.booking_id', 'b.id')
            ->where('b.mr_booking_id', $booking_no)->orderByDesc('p.id')->first();
        $id = $pi_master->pi_id;

        $piDetails = DB::table('cm_pi_details as p')
            ->select('p.*', 'b.mr_booking_id', 'b.art_id', 'o.mr_season_se_id', 's.sup_name', 'o.order_code', 'uom.measurement_short_name as uom_name')
            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
            ->leftJoin('mr_supplier as s', 'p.mr_supplier_sup_id', '=', 's.sup_id')
            ->leftJoin('mr_booking as b', 'p.booking_id', 'b.id')
            ->leftJoin('uom', 'p.uom', 'uom.id')
            ->where('p.pi_id', $id)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        $pi_master = DB::table('cm_pi_master as bm')
            ->select('bm.*', 's.sup_name', 'b.b_shortname as buyer', 'u.hr_unit_short_name as unit_name')
            ->leftJoin('mr_supplier as s', 'bm.mr_supplier_sup_id', '=', 's.sup_id')
            ->leftJoin('mr_buyer as b', 'bm.mr_buyer_b_id', '=', 'b.b_id')
            ->leftJoin('hr_unit as u', 'bm.unit_id', '=', 'u.hr_unit_id')
            ->where('bm.id', $id)
            ->first();

        $supplier_texes = DB::table('mr_tex_count')
            ->select('id', 'supplier_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
                DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
                DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
            ->where('supplier_id', $pi_master->mr_supplier_sup_id)
            ->get();

        $pi_size_details = DB::table('cm_pi_size_details as sd')
            ->leftJoin('mr_material_color as c', 'sd.clr_id', 'c.clr_id')
            ->leftJoin('mr_product_size as s', 'sd.size_id', 's.id')
            ->leftJoin('mr_purchase_order as mpo', 'sd.po_id', '=', 'mpo.po_id')
            ->leftJoin('mr_supplier_shades as t', 'sd.shade_id', 't.id')
            ->leftJoin('mr_thread_brand as b', 'sd.brand', 'b.id')
            ->leftJoin('mr_tex_count as tx', 'sd.tex_id', 'tx.id')
            ->select('sd.*', 'c.clr_name', 'mpo.remarks as pc_nine',
                's.mr_product_pallete_name as size', 't.shade_name', 'b.name as brand', 'tx.tex_name', 'tx.length')
            ->where('sd.cm_pi_master_id', $id)
            ->get();

        if (!$pi_size_details->isEmpty()) {
            $pi_size_details = collect($pi_size_details)->groupBy('cm_pi_details_id', true);
        }

        $pi_zipper_details = DB::table('cm_pi_zipper_details as zd')
            ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
            ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
            ->leftJoin('mr_purchase_order as mpo', 'zd.po_id', '=', 'mpo.po_id')
            ->select('zd.*', 'c.clr_name', 't.tape_color', 'mpo.remarks as pc_nine')
            ->where('zd.cm_pi_master_id', $id)
            ->get();
        if (!$pi_zipper_details->isEmpty()) {
            $pi_zipper_details = collect($pi_zipper_details)->groupBy('cm_pi_details_id', true);
        }
        $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $pi_master->mr_buyer_b_id)->get()->keyBy('item_id');


        $piDetails = collect($piDetails)->map(function ($q) use ($supplier_texes, $item, $color, $article, $season, $pi_master, $pi_size_details, $pi_zipper_details, $byrItems) {
            $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
            $q->article_name = isset($article[$q->art_id]) ? $article[$q->art_id]->art_name : '';
            $q->composition = isset($article[$q->art_id]) ? $article[$q->art_id]->composition : '';
            $q->construction = isset($article[$q->art_id]) ? $article[$q->art_id]->construction : '';
            $q->color_name = isset($color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
            $q->supplier_name = $pi_master->sup_name ?? '';
            $q->category_name = $q->mr_cat_item_mcat_id == 1 ? 'fabric' : 'trims';
            $article_id = $q->art_id == null ? 'N/A' : $q->art_id;
            $color_id = $q->clr_id == null ? 'N/A' : $q->clr_id;
            $size = $q->size == null ? 'N/A' : $q->size;
            $q->item_group = $q->order_id . '-' . $q->mr_cat_item_id . '-' . $article_id . '-' . $color_id . '-' . $size;
            $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
            $q->currency = "USD";
            $q->increase_status = isset($byrItems[$q->mr_cat_item_id]) ? 1 : 0;
            $q->buyer_items = [];
            if ($q->increase_status == 1) {
                $q->buyer_items = json_decode($byrItems[$q->mr_cat_item_id]->qty_seg);
            }
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);

            $q->req_qty = $q->booking_qty - $q->pi_qty;
            $q->booking_qty = $q->req_qty;
            $q->bk_qty = $q->req_qty;
            $q->pi_qty = $q->req_qty;
            $q->pi_unit_price = number_format($q->pi_unit_price, 2, '.', '');
            $q->bk_unit_price = number_format($q->pi_unit_price, 2, '.', '');
            $q->pi_value = number_format($q->req_qty * $q->pi_unit_price, 2, '.', '');
            $q->bk_value = $q->pi_value;

            if (in_array($q->depends_on, [1, 2, 3])) {
                if (in_array($q->item_name, ['Zipper', 'Hidden Zipper'])) {
                    $size_details = isset($pi_zipper_details[$q->id]) ? $pi_zipper_details[$q->id] : [];
                    $q->po_size_details = collect($size_details)->groupBy('clr_id')->map(function ($z) {

                        $color = (object)[];
                        $color->clr_id = collect($z)->first()->clr_id;
                        $color->clr_name = collect($z)->first()->clr_name;
                        $color->pc_nine = collect($z)->first()->pc_nine;
                        $color->tape = collect($z)->groupBy('tape_id')->map(function ($t) {
                            $tape = (object)[];
                            $tape->tape_id = collect($t)->first()->tape_id;
                            $tape->tape_color = collect($t)->first()->tape_color;
                            $tape->sizes = collect($t)->map(function ($s) {

                                $product_size = explode(',', $s->mr_product_size_name);
                                $sizes = [];
                                if (count($product_size) > 0) {

                                    foreach ($product_size as $key => $value) {
                                        $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                        $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                        $check_size_integer = end($check_size);
                                        $sizes[] = !(int)$check_size_integer ? $value : $check_size_integer;
                                    }
                                }
                                $s->bk_qty = $s->bk_qty - $s->pi_qty;
                                $s->pi_qty = $s->bk_qty;
                                $s->pi_price = number_format($s->pi_price, 2, '.', '');
                                $s->bk_price = number_format($s->pi_price, 2, '.', '');
                                $s->bk_value = number_format($s->bk_qty * $s->pi_price, 2, '.', '');
                                $s->pi_value = number_format($s->pi_qty * $s->pi_price, 2, '.', '');
                                $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';

                                return $s;
                            });
                            $tape->rowSpan = count($t);
                            return $tape;
                        })->values();
                        $color->rowSpan = count($z);
                        return $color;

                    })->values();
                } elseif ($q->item_name == 'Thread') {
                    $details = collect([]);

                    $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];

                    $with_color = collect($size_details)->where('clr_id', '<>', 0);
                    if (count($with_color) > 0) {
                        $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) use ($supplier_texes) {
                            $sd = (object)[];
                            $sd->clr_id = collect($q)->first()->clr_id;
                            $sd->clr_name = collect($q)->first()->clr_name;
                            $sd->pc_nine = collect($q)->first()->pc_nine;
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function ($sd) {
                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function ($sd) use ($supplier_texes) {
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->remarks = collect($sd)->first()->remarks;
                                if (count($supplier_texes) > 0) {
                                    foreach ($supplier_texes as $index => $tex) {
                                        $pi_tex = collect($sd)->where('tex_id', $tex->id)->first();

                                        $t = (object)[];
                                        $t = clone $tex;
                                        $t->details_id = $pi_tex ? $pi_tex->id : '';
                                        $t->brand = $pi_tex ? $pi_tex->brand : '';
                                        $t->pi_price = $pi_tex ? $pi_tex->pi_price : '';
                                        $t->pi_unit_consumption = $pi_tex ? $pi_tex->pi_unit_consumption : '';
                                        $t->pi_qty = $pi_tex ? $pi_tex->pi_qty : 0;
                                        $t->pi_value = $pi_tex ? number_format($pi_tex->pi_value, 2, '.', '') : 0;

                                        $shade->texes[$index] = $t;
                                    }
                                }
                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->count();
                            return $sd;
                        });
                        $details = collect($details)->merge($with_color);
                    }

                    $without_color = collect($size_details)->where('clr_id', 0);
                    if (count($without_color) > 0) {
                        $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) use ($supplier_texes) {
                            $sd = (object)[];
                            $sd->clr_id = '';
                            $sd->clr_name = '';
                            $sd->pc_nine = '';
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function ($sd) {
                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function ($sd) use ($supplier_texes) {
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->remarks = collect($sd)->first()->remarks;
                                if (count($supplier_texes) > 0) {
                                    foreach ($supplier_texes as $index => $tex) {
                                        $pi_tex = collect($sd)->where('tex_id', $tex->id)->first();

                                        $t = (object)[];
                                        $t = clone $tex;
                                        $t->details_id = $pi_tex ? $pi_tex->id : '';
                                        $t->brand = $pi_tex ? $pi_tex->brand : '';
                                        $t->pi_price = $pi_tex ? $pi_tex->pi_price : '';
                                        $t->pi_unit_consumption = $pi_tex ? $pi_tex->pi_unit_consumption : '';
                                        $t->pi_qty = $pi_tex ? $pi_tex->pi_qty : 0;
                                        $t->pi_value = $pi_tex ? number_format($pi_tex->pi_value, 2, '.', '') : 0;
                                        $shade->texes[$index] = $t;
                                    }
                                }
                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->count();
                            return $sd;
                        });
                        $details = collect($details)->merge($without_color);
                    }
                    $q->po_size_details = $details;
                    $q->total_tex = count($supplier_texes);
                } else {
                    if ($q->depends_on == 3) {
                        $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                        $q->po_size_details = collect($size_details)->groupBy('clr_name', true)
                            ->map(function ($z) {
                                $z->bk_qty = $z->bk_qty - $z->pi_qty;
                                $z->pi_qty = $z->bk_qty;
                                $z->bk_value = $z->bk_qty * $z->bk_unit_price;
                                $z->pi_value = $z->bk_qty * $z->pi_price;
                                return $z;
                            });
                    } else {
                        $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                        $q->po_size_details = collect($size_details)->map(function ($z) {
                            $z->bk_qty = $z->bk_qty - $z->pi_qty;
                            $z->pi_qty = $z->bk_qty;
                            $z->bk_value = $z->bk_qty * $z->bk_unit_price;
                            $z->pi_value = $z->bk_qty * $z->pi_price;
                            return $z;
                        });
                    }
                }
            }
            return $q;
        })->filter();
        if ($pi_master) {
            $pi_master->pi_no = "";
            $pi_master->pi_date = "";
        }

        $pi_master->piDetails = $piDetails;
        $pi_master->item_name = collect($piDetails)->first()->item_name;
        $data['pi_data'] = $pi_master;
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        // dd($data);
        return view('merch.pi.partial-booking', compact('data'));

    }

    public function partialPIStore(Request $request)
    {
        $input = json_decode($request->inputs);
        $result['type'] = 'error';
        $validator = Validator::make(collect($input)->all(), [
            'pi_no' => 'required|unique:cm_pi_master,pi_no',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required',
            'hs_code' => 'nullable'
        ]);


        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'][] = $message;
            }
            return $result;
        }

        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $input = json_decode($request->inputs);
            // dd($input);
            $item_names = ['Zipper', 'Hidden Zipper', 'Thread'];
            $itemDetail = $input->piDetails;
            // dd($itemDetail);
            $total_bk_qty = 0;
            $total_pi_qty = 0;
            $total_pi_value = 0;
            $item_name = $input->item_name;

            foreach ($itemDetail as $pi_data) {
                $total_pi_qty += in_array($item_name, ['Zipper', 'Hidden Zipper']) ? ($pi_data->total_pi_qty ?? 0) : ($pi_data->pi_qty ?? 0);
                $total_pi_value += $pi_data->pi_value ?? 0;
                $total_bk_qty += $pi_data->booking_qty ?? 0;

            }

            // dd($total_bk_qty,$total_pi_qty,$total_pi_value);


            $pi_master = collect($input)->only([
                "pi_no", "ship_mode", "pi_date", "pi_category", "hs_code", "remarks",
            ])->merge(["total_pi_qty" => $total_pi_qty,
                "total_pi_value" => $total_pi_value,
                "unit_id" => $input->unit_id,
                "mr_buyer_b_id" => $input->mr_buyer_b_id,
                "mr_supplier_sup_id" => $input->mr_supplier_sup_id,
                "booking_master_id" => $input->booking_master_id,
                "pi_status" => "Active",
                'created_by' => auth()->user()->id])->all();
            // process pi master
            $pi_master_id = $this->bookingPiRepository->storePiMaster($pi_master);
            // file upload
            if ($request->hasFile("files")) {
                $filePath = $this->fileProcess($request->file('files'));
                $this->bookingPiRepository->piFileSore($pi_master_id, $filePath, 'PI');
            }

            if ($pi_master_id) {
                $pi_status = $total_bk_qty <= $total_pi_qty ? 1 : 2;
                DB::table('mr_booking_masters as bm')->where('id', $input->booking_master_id)->update(['status' => 1, 'pi_status' => $pi_status]);
            }


            foreach ($itemDetail as $pi_data) {
                $pi_qty = in_array($item_name, ['Zipper', 'Hidden Zipper']) ? ($pi_data->total_pi_qty ?? 0) : ($pi_data->pi_qty ?? 0);
                if ($pi_data->item_name == 'Thread') {
                    $pi_unit_price = number_format($pi_data->pi_value / $pi_data->pi_qty, 4, '.', '');
                } else {
                    $pi_unit_price = $pi_data->pi_unit_price;
                }

                $uom = $pi_data->uom;
                if ($item_name == 'Zipper' || $item_name == 'Hidden Zipper') {
                    $uom = 7;
                    $hs_code = $input->hs_code;
                } else if ($item_name == 'Thread') {
                    $uom = 8;
                    $hs_code = $input->hs_code;
                } else {
                    $hs_code = $pi_data->hs_code;
                }

                $pi_details_id = DB::table('cm_pi_details')->insertGetId([
                    'pi_id' => $pi_master_id,
                    'hs_code' => $hs_code ?? '',
                    'booking_id' => $pi_data->booking_id,
                    'order_id' => $pi_data->order_id,
                    'mr_supplier_sup_id' => $pi_data->mr_supplier_sup_id,
                    'mr_order_bom_costing_booking_id' => $pi_data->mr_order_bom_costing_booking_id,
                    'mr_cat_item_mcat_id' => $pi_data->mr_cat_item_mcat_id,
                    'mr_cat_item_id' => $pi_data->mr_cat_item_id,
                    'depends_on' => $pi_data->depends_on,
                    'clr_id' => $pi_data->clr_id,
                    'art_id' => $pi_data->art_id,
                    'size' => $pi_data->size,
                    'consumption' => $pi_data->consumption,
                    'bk_consumption' => $pi_data->bk_consumption,
                    'uom' => $uom,
                    'req_qty' => $pi_data->booking_qty,
                    'booking_qty' => $pi_data->booking_qty,
                    'currency' => $pi_data->currency,
                    'delivery_date' => $pi_data->delivery_date,
                    'pi_qty' => $pi_qty,
                    'pi_unit_price' => $pi_unit_price,
                    'bk_unit_price' => $pi_data->bk_unit_price,
                    'bk_value' => $pi_data->bk_value,
                    'pi_value' => $pi_data->pi_value,
                    'garments_qty' => $pi_data->garments_qty ?? '',
                ]);

                if ($pi_data->item_name == 'Thread') {

                    foreach ($pi_data->po_size_details as $po) {
                        foreach ($po->shades as $shade) {
                            foreach ($shade->texes as $value) {

                                if (!empty($value->pi_unit_consumption) && !empty($value->pi_price)) {
                                    DB::table('cm_pi_size_details')
                                        ->insert([
                                            'cm_pi_master_id' => $pi_master_id,
                                            'cm_pi_details_id' => $pi_details_id,
                                            'garment_qty' => $po->qty,
                                            'po_id' => $po->po_id,
                                            'clr_id' => $po->clr_id,
                                            'shade_id' => $shade->shade_id,
                                            'brand' => $value->brand,
                                            'tex_id' => $value->id,
                                            'bk_unit_consumption' => $value->unit_consumption,
                                            'pi_unit_consumption' => $value->pi_unit_consumption,
                                            'bk_unit_price' => $value->price,
                                            'pi_price' => $value->pi_price,
                                            'bk_qty' => $value->req_qty,
                                            'pi_qty' => $value->pi_qty,
                                            'bk_value' => $value->total_value,
                                            'pi_value' => $value->pi_value,
                                            'remarks' => $shade->remarks,
                                            'created_at' => date('Y-m-d H:i:s'),
                                        ]);
                                }


                            }
                        }
                    }

                } else if ($pi_data->depends_on == '1') {

                    foreach ($pi_data->po_size_details as $po) {
                        DB::table('cm_pi_size_details')
                            ->insert([
                                'cm_pi_master_id' => $pi_master_id,
                                'cm_pi_details_id' => $pi_details_id,
                                'po_id' => $po->po_id,
                                'clr_id' => $po->clr_id,
                                'bk_unit_consumption' => $po->bk_unit_consumption,
                                'pi_unit_consumption' => $po->pi_unit_consumption,
                                'garment_qty' => $po->garment_qty,
                                'bk_unit_price' => $po->bk_unit_price,
                                'pi_price' => $po->pi_price,
                                'bk_qty' => $po->bk_qty,
                                'pi_qty' => $po->pi_qty,
                                'bk_value' => $po->bk_value,
                                'pi_value' => $po->pi_value,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                    }

                } else if ($pi_data->depends_on == '2') {
                    foreach ($pi_data->po_size_details as $po) {
                        DB::table('cm_pi_size_details')
                            ->insert([
                                'cm_pi_master_id' => $pi_master_id,
                                'cm_pi_details_id' => $pi_details_id,
                                'po_id' => $po->po_id,
                                'clr_id' => $po->clr_id,
                                'bk_unit_consumption' => $po->bk_unit_consumption,
                                'pi_unit_consumption' => $po->pi_unit_consumption,
                                'garment_qty' => $po->garment_qty,
                                'bk_unit_price' => $po->bk_unit_price,
                                'pi_price' => $po->pi_price,
                                'bk_qty' => $po->bk_qty,
                                'pi_qty' => $po->pi_qty,
                                'bk_value' => $po->bk_value,
                                'pi_value' => $po->pi_value,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                } else if ($pi_data->depends_on == '3') {
                    $updated_details_id = [];
                    // dd($pi_data->orderPo);
                    foreach ($pi_data->po_size_details as $po) {

                        if ($pi_data->item_name == 'Zipper' || $pi_data->item_name == 'Hidden Zipper') {

                            foreach ($po->tape as $tape) {
                                foreach ($tape->sizes as $value) {

                                    if (!empty($value->size_length) && !empty($value->pi_unit_consumption) && !empty($value->pi_price)) {
                                        DB::table('cm_pi_zipper_details')
                                            ->insert([
                                                'cm_pi_master_id' => $pi_master_id,
                                                'cm_pi_details_id' => $pi_details_id,
                                                'po_id' => $value->po_id,
                                                'clr_id' => $value->clr_id,
                                                'tape_id' => $value->tape_id,
                                                'size_name' => $value->size_name,
                                                'size_length' => $value->size_length,
                                                'qty' => $value->qty,
                                                'mr_product_size_name' => $value->mr_product_size_name,
                                                'mr_product_size_id' => $value->mr_product_size_id,
                                                'bk_unit_consumption' => $value->bk_unit_consumption,
                                                'bk_price' => $value->bk_price,
                                                'bk_qty' => $value->bk_qty,
                                                'total_bk_price' => $value->total_bk_price,
                                                'bk_value' => $value->bk_value,
                                                'teeth_color' => $value->teeth_color,
                                                'teeth_color_reference' => $value->teeth_color_reference,
                                                'puller_color' => $value->puller_color,
                                                'puller_color_reference' => $value->puller_color_reference,
                                                'pi_unit_consumption' => $value->pi_unit_consumption,
                                                'pi_qty' => $value->pi_qty,
                                                'pi_price' => $value->pi_price,
                                                'total_pi_price' => $value->total_pi_price,
                                                'pi_value' => $value->pi_value,
                                                'price_variation' => $value->pi_price_variation,
                                            ]);
                                    }
                                }
                            }
                        } else {
                            foreach ($pi_data->po_size_details as $po) {

                                DB::table('cm_pi_size_details')
                                    ->insert([
                                        'cm_pi_master_id' => $pi_master_id,
                                        'cm_pi_details_id' => $pi_details_id,
                                        'po_id' => $po->po_id,
                                        'clr_id' => $po->clr_id,
                                        'bk_unit_consumption' => $po->bk_unit_consumption,
                                        'pi_unit_consumption' => $po->pi_unit_consumption,
                                        'garment_qty' => $po->garment_qty,
                                        'bk_unit_price' => $po->bk_unit_price,
                                        'pi_price' => $po->pi_price,
                                        'bk_qty' => $po->bk_qty,
                                        'pi_qty' => $po->pi_qty,
                                        'bk_value' => $po->bk_value,
                                        'pi_value' => $po->pi_value,
                                        'created_at' => date('Y-m-d H:i:s')
                                    ]);


                            }

                        }


                    }


                }

            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Created';
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
        }
    }
    /*
        copy
    */
    public function reviseIndex($id)
    {
        // $data['id'] = $this->bookingPiService->piInfoById($id);
        $data['id'] = $id;
        $data['ship_modes'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['suppliers'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['carton_types'] = collect(carton_by_id())->values();

        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['units'] = $unit->values();
        return view('merch.pi.copy', compact('data'));
    }

    public function reviseData($id)
    {
        return $this->bookingPiService->piInfoById($id);
    }

    public function commonPiRevise(Request $request)
    {
        $res = json_decode($request->res);
        $result['type'] = 'error';
        $validator = Validator::make(collect($res->pi)->all(), [
            'pi_no' => 'required | unique:cm_pi_master,pi_no',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required',
            'contract_id' => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'][] = $message;
            }
            return $result;
        }
        return $this->bookingPiService->piReviseCommonStoreProcess($request);
    }


}
