<?php

namespace App\Http\Controllers\StoreInventory;

use Image;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\StoreInventory\GateIn;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class DirectGateInController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {

            // return view('store_inventory.directGateIn.index');
            return view('store_inventory.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function list(Request $request)
    {
        $data = DB::table('mbm_store_inventory.direct_gate_in_master AS a')
            ->leftJoin('mr_buyer as b', 'b.b_id', 'a.mr_buyer_b_id')
            ->leftJoin('mr_supplier as c', 'c.sup_id', 'a.mr_supplier_id')
            ->leftJoin('hr_unit as d', 'd.hr_unit_id', 'a.unit_id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.challan_no', 'a.challan_no')
            ->leftJoin('mbm_store_inventory.st_inspection_master as im', 'gi.id', 'im.gi_id')
            ->select(
                'a.*',
                'b.b_shortname as buyer_name',
                'c.sup_name',
                'd.hr_unit_short_name as unit_name',
                'im.qty as im_qty',
                DB::raw("CASE WHEN a.item = '1' THEN 'Fabric' ELSE 'Accessories' END AS item_name")
            )
            ->when($request->filled('challan_no'), function ($q) use ($request) {
                $q->where('a.challan_no', 'like', "%{$request->challan_no}%");
            })
            ->when($request->filled('gate_in_code'), function ($q) use ($request) {
                $q->where('a.gate_in_code', 'like', "%{$request->gate_in_code}%");
            })
            ->when($request->filled('unit_name'), function ($q) use ($request) {
                $q->where('d.hr_unit_short_name', 'like', "%{$request->unit_name}%");
            })
            ->when($request->filled('buyer_name'), function ($q) use ($request) {
                $q->where('b.b_shortname', 'like', "%{$request->buyer_name}%");
            })
            ->when($request->filled('item_name'), function ($q) use ($request) {
                if ((false !== stripos("Fabric", $request->item_name)) && (false !== stripos("Accessories", $request->item_name))) {
                    $q->whereIn('a.item', [1, 2]);
                } elseif (false !== stripos("Fabric", $request->item_name)) {
                    $q->where('a.item', 1);
                } elseif (false !== stripos("Accessories", $request->item_name)) {
                    $q->where('a.item', 2);
                }
            })
            ->when($request->filled('receive_date'), function ($q) use ($request) {
                $q->where('a.receive_date', 'like', "%{$request->receive_date}%");
            })
            ->when($request->filled('sup_name'), function ($q) use ($request) {
                $q->where('c.sup_name', 'like', "%{$request->sup_name}%");
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('a.challan_no', 'like', "%{$request->search}%")
                    ->orWhere('a.gate_in_code', 'like', "%{$request->search}%")
                    ->orWhere('d.hr_unit_short_name', 'like', "%{$request->search}%")
                    ->orWhere('b.b_shortname', 'like', "%{$request->search}%")
                    ->orWhere('a.receive_date', 'like', "%{$request->search}%")
                    ->orWhere('c.sup_name', 'like', "%{$request->search}%");
                if ((false !== stripos("Fabric", $request->search)) && (false !== stripos("Accessories", $request->search))) {
                    $q->orWhereIn('a.item', [1, 2]);
                } elseif (false !== stripos("Fabric", $request->search)) {
                    $q->orWhere('a.item', 1);
                } elseif (false !== stripos("Accessories", $request->search)) {
                    $q->orWhere('a.item', 2);
                }
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('a.id');
            });

        if ($request->per_page == 'All' && $data->count() > 0) {
            $per_page = $data->count();
        } else if ($request->per_page == 'All' && $data->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        if ($request->excel == true || $request->csv == true) {
            if ($request->excel == 'true') {
                $filename = 'direct-gate-in-report.xlsx';
            } else if ($request->csv == 'true') {
                $filename = 'direct-gate-in-report.csv';
            }
            $exportedFilePath = (new FastExcel($data->get()))->export($filename, function ($row) {
                return [
                    'Challan No.' => $row->challan_no,
                    'Get In No.' => $row->gate_in_code,
                    'Unit' => $row->unit_name,
                    'Buyer' => $row->buyer_name,
                    'Item' => $row->item_name,
                    'Receive Date' => $row->receive_date,
                    'Supplier' => $row->sup_name
                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url') . '/' . $fileName]);
        }

        $data = $data->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data['supplier'] = collect(supplier_by_id())->values()->all();
            return $data;
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->supplier_id);
        $token = $request->unit_id.$request->token;
        $validator = Validator::make($request->all(), [
            'challan_no' => 'required',
        ]);

        $validator->after(function ($validator) use ($request) {

            if (
                DB::table('mbm_store_inventory.direct_gate_in_master')
                    ->where('challan_no', $request->challan_no)
                    ->exists()
            ) {
                $validator->errors()->add(
                    'challan_no',
                    'This challan number already exists in Direct Gate In!'
                );
            }

            if (
                DB::table('mbm_store_inventory.gate_in')
                    ->where('challan_no', $request->challan_no)
                    ->exists()
            ) {
                $validator->errors()->add(
                    'challan_no',
                    'This challan number already exists in Gate In!'
                );
            }
        });

        if ($validator->fails()) {
            return [
                'type' => 'error',
                'message' => $validator->errors()->first(),
            ];
        }

        if ($validator->fails()) {
            return [
                'type' => 'error',
                'message' => $validator->errors()->first(),
            ];
        }

        $data['type'] = 'error';
        
        DB::beginTransaction();
        try {

            $gate_in_code = date('ymdHis') . substr(number_format(time() * rand(), 0, '', ''), 0, 3);
            $master_id = DB::table('mbm_store_inventory.direct_gate_in_master')->insertGetId([
                'gate_in_code' => $gate_in_code,
                'item' => $request->item,
                'challan_no' => $request->challan_no,
                'receive_date' => $request->receive_date ?? null,
                'mr_supplier_id' => $request->supplier_id,
                'mr_buyer_b_id' => $request->mr_buyer_b_id,
                'unit_id' => $request->unit_id,
                'receiver_unit_id' => auth()->user()->unit_permissions()[0] ?? 1,
                'created_by' => auth()->user()->id,
                'created_at' => now()
            ]);
            $pi_type = 0;
            $pi_types = isset($request->pi[0]['foc_type']) ? $request->pi[0]['foc_type']:0;
            $pi_types = isset($request->pi[0]['foc_type']) ? $request->pi[0]['foc_type']:0;
            if($pi_types == 1 || $pi_types == 2){
                $pi_type = 1;
            }

            $focType = DB::table("cm_pi_master")->select('foc_type')->where("id", $request->pi[0]['id'])->pluck('foc_type')->first();

            if (is_null($focType) || $focType == 0) {
                $pi_type = 0;
            } else {
                $pi_type = 1;
            }

            $gate_in = GateIn::create([
                'challan_no' => $request->challan_no,
                'gate_in_code' => $gate_in_code,
                'd_gate_in_master_id' => $master_id,
                'mr_cat_id' => $request->item,
                'mr_supplier_id' => $request->supplier_id,
                'mr_buyer_b_id' => $request->mr_buyer_b_id,
                'unit_id' => $request->unit_id,
                'receiver_unit_id' => auth()->user()->unit_permissions()[0] ?? 1,
                'receive_date' => $request->receive_date,
                'status' => 1,
                'pi_type' => $pi_type,
                'direct_status' => 1,
                'received_by' => auth()->user()->id,
                'created_at' => now()
            ]);
            
            if ($master_id) {
                if (!empty($request->images)) {
                    $folderPath = "assets/images/direct_gate_in/";
                    foreach ($request->images as $key => $value) {
                        $matches = explode(";base64,", $value);
                        $imageData = base64_decode($matches[1]);
                        $image = imagecreatefromstring($imageData);
                        $img = Image::make($imageData);
                        $filename = rand(1, 1000) . date('dmyhis') . ".jpg";
                        $directory = $folderPath . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 755, true);
                        }

                        $as_pic = '/' . $directory . $filename;

                        $img->save(public_path($as_pic));

                        DB::table('mbm_store_inventory.st_file')
                            ->insert([
                                'subject_id' => $gate_in->id,
                                'subject_type' => 'gate_in',
                                'file' => $as_pic,
                                'created_by' => auth()->user()->id,
                            ]);
                    }
                }

                foreach ($request->pi as $key => $pi) {
                    $child_id = DB::table('mbm_store_inventory.direct_gate_in_child')->insertGetId([
                        'd_gate_in_master_id' => $master_id,
                        'gate_in_id' => $gate_in->id,
                        'pi_id' => $pi['source_point'] == 'pi'?$pi['id']:null,
                        'booking_id' => $pi['source_point'] == 'booking'?$pi['id']:null,
                        'source_point' => $pi['source_point'],
                        'unit_id' => $pi['unit_id'] ?? null,
                        'mr_buyer_b_id' => $pi['mr_buyer_b_id'] ?? null,
                        'mr_supplier_sup_id' => $pi['mr_supplier_sup_id'] ?? null,
                        'booking_master_id' => $pi['booking_master_id'] ?? null,
                        'ship_mode_id' => $pi['ship_mode'] ?? null,
                        'pi_type' => $pi['foc_type']??0,
                    ]);
                }
            }
            // update booking/pi store receive status
            $bookingId = collect($request->pi)->where('source_point', 'booking')->pluck('id')->unique();
            // if(!empty($bookingId)) {
            //     DB::table('mr_booking_masters')->whereIn('id', $bookingId)
            //         ->update([
            //             'store_rcv_status' => 1
            //         ]);
            // }
            $piId = collect($request->pi)->where('source_point', 'pi')->pluck('id')->unique();
            // if(!empty($piId)) {
            //     DB::table('cm_pi_master')->whereIn('id', $piId)
            //         ->update([
            //             'store_rcv_status' => 1
            //         ]);
            // }
            $firstPi = collect($request->pi)->first();
            $master = DB::table('mbm_store_inventory.direct_gate_in_master')
                ->where('id', $master_id)
                ->first();

            DB::commit();
            return [
                'type'    => 'success',
                'message' => 'Direct Gate In has been stored successfully',
                'value'   => array_merge((array) $master, [
                    'buyer_name' => $firstPi['buyer_name'] ?? null,
                    'sup_name'   => supplier_by_id()[$master->mr_supplier_id]->sup_name ?? null,
                    'unit_name'  => $firstPi['unit_name'] ?? null,
                    'item_name'  => $request->item == 1 ? 'Fabric' : 'Accessories',
                ]),
            ];
        } catch (\Exception $e) {
            DB::rollback();
            return [
                'type'    => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $master = DB::table('mbm_store_inventory.direct_gate_in_master as a')
            ->leftJoin('mr_buyer as b', 'b.b_id', 'a.mr_buyer_b_id')
            ->leftJoin('mr_supplier as c', 'c.sup_id', 'a.mr_supplier_id')
            ->leftJoin('hr_unit as d', 'd.hr_unit_id', 'a.unit_id')
            ->leftJoin('users as e', 'e.id', 'a.created_by')
            ->select('a.*', 'b.b_name', 'c.sup_name', 'd.hr_unit_short_name', 'e.name as creator_name')
            ->where('a.id', $id)->first();
        /*$master->child_data = DB::table('mbm_store_inventory.direct_gate_in_child as din')
            ->join('cm_pi_master as a', 'a.id', 'din.pi_id')
            // ->leftJoin('mr_supplier as b', 'a.mr_supplier_sup_id', 'b.sup_id')
            ->leftJoin('mr_booking_masters as c', 'a.booking_master_id', 'c.id')
            ->leftJoin('mbmcomm.setup_shipping_mode as d', 'a.ship_mode', 'd.id')
            ->leftJoin('users as e', 'a.sent_by', 'e.id')
            ->select(['a.*',  'c.mr_booking_id as booking_no', 'd.shipping_mode_name', 'e.name as sender'])
            ->where('din.d_gate_in_master_id', $id)
            ->orderBy('a.id', 'DESC')
            ->get();*/
        $master->child_data = DB::table('mbm_store_inventory.direct_gate_in_child as din')

            // PI join (source_point = 'pi' OR NULL)
            ->leftJoin('cm_pi_master as pi', function ($join) {
                $join->on('pi.id', '=', 'din.pi_id')
                     ->where(function ($q) {
                         $q->where('din.source_point', '=', 'pi')
                           ->orWhereNull('din.source_point');
                     });
            })

            // Booking join (ONLY booking)
            ->leftJoin('mr_booking_masters as bm', function ($join) {
                $join->on('bm.id', '=', 'din.booking_id')
                     ->where('din.source_point', '=', 'booking');
            })

            // Booking from PI (for PI + NULL)
            ->leftJoin('mr_booking_masters as pbm', function ($join) {
                $join->on('pbm.id', '=', 'pi.booking_master_id')
                     ->where(function ($q) {
                         $q->where('din.source_point', '=', 'pi')
                           ->orWhereNull('din.source_point');
                     });
            })

            ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'sm.id', '=', 'pi.ship_mode')

            // Conditional sender (NULL-safe)
            ->leftJoin('users as u', function ($join) {
                $join->on('u.id', '=', DB::raw("
                    CASE 
                        WHEN din.source_point = 'booking' THEN bm.sent_by
                        ELSE pi.sent_by
                    END
                "));
            })

            ->where('din.d_gate_in_master_id', $id)
            ->orderByDesc('din.id')

            ->select([
                'din.id',
                'din.unit_id',

                DB::raw("
                    CASE 
                        WHEN din.source_point = 'booking' THEN NULL
                        ELSE pi.pi_category
                    END AS pi_category
                "),

                DB::raw("
                    CASE 
                        WHEN din.source_point = 'booking' THEN NULL
                        ELSE pi.pi_no
                    END AS pi_no
                "),

                DB::raw("
                    CASE 
                        WHEN (din.source_point IS NULL OR din.source_point = 'pi') AND pi.new_pi = 1 
                            THEN pi.booking_no
                        WHEN (din.source_point IS NULL OR din.source_point = 'pi') AND pi.new_pi = 0
                            THEN pbm.mr_booking_id
                        WHEN din.source_point = 'booking'
                            THEN bm.mr_booking_id
                        ELSE NULL
                    END AS booking_no
                "),

                // CORRECT & NULL-SAFE source label
                DB::raw("
                    CASE 
                        WHEN din.source_point = 'booking' THEN 'Booking'
                        ELSE 'PI'
                    END AS source_point
                "),

                'pi.foc_type',
                'sm.shipping_mode_name',
                'u.name as sender'
            ])
            ->get();
        return response()->json($master);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $master = DB::table('mbm_store_inventory.direct_gate_in_master as a')
            ->leftJoin('mr_supplier as c', 'c.sup_id', 'a.mr_supplier_id')
            ->select('a.*', 'c.sup_name')
            ->where('a.id', $id)->first();
        $master->child_data = DB::table('mbm_store_inventory.direct_gate_in_child as din')
            ->where('din.d_gate_in_master_id', $id)
            ->select(
                'din.id',
                'din.source_point',
                'din.pi_id',
                'din.booking_id',
                DB::raw("
                    CASE
                        WHEN din.source_point = 'booking'
                            THEN CONCAT('booking-', din.booking_id)
                        ELSE
                            CONCAT('pi-', din.pi_id)
                    END AS unique_key
                ")
            )
            ->get();
        return response()->json($master);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // dd($id, $request->all());
        $validator = Validator::make($request->all(), [
            'challan_no' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        DB::beginTransaction();
        try {
            DB::table('mbm_store_inventory.direct_gate_in_master')
                ->where('id', $id)
                ->update([
                    'item' => $request->item,
                    'challan_no' => $request->challan_no,
                    'receive_date' => $request->receive_date ?? null,
                    'updated_by' => auth()->user()->id,
                    'updated_at' => null,
                ]);

                // dd(collect($request->pi)->where('check', true)->first()['mr_buyer_b_id']);
            $gate_in = DB::table('mbm_store_inventory.gate_in')->where('d_gate_in_master_id', $id)->first();
            if (!empty($gate_in)){
                DB::table('mbm_store_inventory.gate_in')
                    ->where('id', $gate_in->id)
                    ->update([
                        'mr_cat_id' => $request->item,
                        'challan_no' => $request->challan_no,
                        'receive_date' => $request->receive_date,
                        'status' => 1,
                        'direct_status' => 1,
                        'received_by' => auth()->user()->id,
                    ]);
            }

            if (!empty($gate_in) && !empty($request->images)) {
                //update image by gate in id
                $folderPath = "assets/images/direct_gate_in/";
                foreach ($request->images as $key => $value) {
                    $matches = explode(";base64,", $value);
                    $imageData = base64_decode($matches[1]);
                    $image = imagecreatefromstring($imageData);
                    $img = Image::make($imageData);
                    $filename = rand(1, 1000) . date('dmyhis') . ".jpg";
                    $directory = $folderPath . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                    if (!is_dir($directory)) {
                        mkdir($directory, 755, true);
                    }

                    $as_pic = '/' . $directory . $filename;

                    $img->save(public_path($as_pic));

                    DB::table('mbm_store_inventory.st_file')
                        ->where('subject_id', $gate_in->id)
                        ->update([
                            'subject_type' => 'gate_in',
                            'file' => $as_pic,
                            'updated_by' => auth()->user()->id,
                        ]);
                }
            }

            DB::table('mbm_store_inventory.direct_gate_in_child')->where('d_gate_in_master_id', $id)->delete();
            foreach ($request->pi as $key => $pi) {
                $child_id = DB::table('mbm_store_inventory.direct_gate_in_child')->insertGetId([
                    'd_gate_in_master_id' => $id,
                    'gate_in_id' => $gate_in->id??0,
                    'pi_id' => $pi['source_point'] == 'pi'?$pi['id']:null,
                    'booking_id' => $pi['source_point'] == 'booking'?$pi['id']:null,
                    'source_point' => $pi['source_point'],
                    'unit_id' => $pi['unit_id'] ?? null,
                    'mr_buyer_b_id' => $pi['mr_buyer_b_id'] ?? null,
                    'mr_supplier_sup_id' => $pi['mr_supplier_sup_id'] ?? null,
                    'booking_master_id' => $pi['booking_master_id'] ?? null,
                    'ship_mode_id' => $pi['ship_mode'] ?? null,
                    'pi_type' => $pi['foc_type']??0,
                ]);
            }

            $bookingId = collect($request->pi)->where('source_point', 'booking')->pluck('id')->unique();
            // if(!empty($bookingId)) {
            //     DB::table('mr_booking_masters')->whereIn('id', $bookingId)
            //         ->update([
            //             'store_rcv_status' => 1
            //         ]);
            // }
            $piId = collect($request->pi)->where('source_point', 'pi')->pluck('id')->unique();
            // if(!empty($piId)) {
            //     DB::table('cm_pi_master')->whereIn('id', $piId)
            //         ->update([
            //             'store_rcv_status' => 1
            //         ]);
            // }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Direct Gate in Has Been Updated Successfully';
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function getSupplierWisePiData(Request $request)
    {
        try {
            $get_supplier = supplier_by_id();
            $unit = unit_by_id();
            $buyer = buyer_by_id();


            $supplier_name = $request->supplier_name;
            // dd($request->all());


            // $filtered_supplier = collect($get_supplier)->filter(function ($item) use ($supplier_name) {
            //     return false !== stripos($item->sup_name, $supplier_name);
            // });
            // $filtered_supplier = collect($get_supplier)->where('sup_name', 'LIKE', '%' .  $supplier_name . '%')->pluck('sup_id');
            $supplierIds = [];
            // dd('ss');
            if(!empty($supplier_name)){
                $supplierIds = collect($get_supplier)
                ->filter(function ($item) use ($supplier_name) {
                    return stripos($item->sup_name, $supplier_name) !== false;
                })
                ->pluck('sup_id');
            }
            // dd($supplierIds);
            $focId = [];
            if(!empty($request->courier_no)){
                $focId = DB::table('mr_foc')
                        ->where('courier_no', 'LIKE', '%' . $request->courier_no . '%')
                        ->pluck('cm_pi_master_id')
                        ->toArray();
            }
                    // dd([$supplierIds,$focId]);

            $pi1 = DB::table('cm_pi_master as a')
                    ->leftJoin('mr_booking_masters as c', 'a.booking_master_id', 'c.id')
                    ->leftJoin('mbmcomm.setup_shipping_mode as d', 'a.ship_mode', 'd.id')
                    ->leftJoin('users as e', 'a.sent_by', 'e.id')
                    ->select([
                        'a.*',
                        'c.mr_booking_id as booking_no',
                        'd.shipping_mode_name',
                        'e.name as sender',
                        DB::raw("
                            CASE
                                WHEN a.foc_type = 0 THEN 'Bulk'
                                WHEN a.foc_type = 1 THEN 'FOC Bulk'
                                WHEN a.foc_type = 2 THEN 'Sample'
                                WHEN a.foc_type = 10 THEN 'Replenishment'
                                WHEN a.foc_type = 11 THEN 'Development'
                                ELSE 'Unknown'
                            END AS foc_type_name
                        ")
                    ])
                    ->whereIn('a.status', [3, 5])
                    ->where('a.c_n_b_approval', 1)
                    ->when(!empty($supplierIds), function ($query) use ($supplierIds) {
                        if(count($supplierIds) > 0){
                            $query->whereIn('a.mr_supplier_sup_id', $supplierIds);
                        }
                    })
                    ->when(!empty($focId), function ($query) use ($focId) {
                        if(count($focId) > 0){
                            $query->whereIn('a.id', $focId);
                        }

                    })
                    ->orderBy('a.id', 'DESC')
                    ->get()
                    ->toArray();

            // dd($pi1);
            //local pi which consignment delivery date in not given
            $pi2 = DB::table('cm_pi_master as a')
                ->leftJoin('mr_booking_masters as c', 'a.booking_master_id', 'c.id')
                ->leftJoin('mbmcomm.setup_shipping_mode as d', 'a.ship_mode', 'd.id')
                ->leftJoin('mbmcomm.import_child as ic', 'a.id', 'ic.cm_pi_master_id')
                ->leftJoin('mbmcomm.import_master as im', 'ic.import_id', 'im.id')
                ->leftJoin('users as e', 'a.sent_by', 'e.id')
                ->select(['a.*', 'c.mr_booking_id as booking_no', 'd.shipping_mode_name', 'e.name as sender',
                        DB::raw("
                            CASE
                                WHEN a.foc_type = 0 THEN 'Bulk'
                                WHEN a.foc_type = 1 THEN 'FOC Bulk'
                                WHEN a.foc_type = 2 THEN 'Sample'
                                WHEN a.foc_type = 10 THEN 'Replenishment'
                                WHEN a.foc_type = 11 THEN 'Development'
                                ELSE 'Unknown'
                            END AS foc_type_name
                        ")])
                ->where('a.status', 1)
                ->where('a.pi_category', 'Local')
                // ->where(function ($query) {
                //     $query->whereNull('ic.id')
                //         ->orWhereNull('im.delivery');
                // })
                ->where('a.c_n_b_approval', 1)
                ->when(!empty($supplierIds), function ($query) use ($supplierIds) {
                    if(count($supplierIds) > 0){
                        $query->whereIn('a.mr_supplier_sup_id', $supplierIds);
                    }
                })
                ->when(!empty($focId), function ($query) use ($focId) {
                    if(count($focId) > 0){
                        $query->whereIn('a.id', $focId);
                    }
                })
                // ->whereIn('a.mr_supplier_sup_id', $filtered_supplier->pluck('sup_id'))
                ->orderBy('a.id', 'DESC')
                ->get()->toArraY();

            //already exist on direct gate in local pi
            $pi3 = DB::table('cm_pi_master as a')
                ->join('mbm_store_inventory.direct_gate_in_child as dgi', 'a.id', 'dgi.pi_id')
                ->leftJoin('mr_booking_masters as c', 'a.booking_master_id', 'c.id')
                ->leftJoin('mbmcomm.setup_shipping_mode as d', 'a.ship_mode', 'd.id')
                ->leftJoin('mbmcomm.import_child as ic', 'a.id', 'ic.cm_pi_master_id')
                ->leftJoin('users as e', 'a.sent_by', 'e.id')
                ->select(['a.*', 'c.mr_booking_id as booking_no', 'd.shipping_mode_name', 'e.name as sender',
                        DB::raw("
                            CASE
                                WHEN a.foc_type = 0 THEN 'Bulk'
                                WHEN a.foc_type = 1 THEN 'FOC Bulk'
                                WHEN a.foc_type = 2 THEN 'Sample'
                                WHEN a.foc_type = 10 THEN 'Replenishment'
                                WHEN a.foc_type = 11 THEN 'Development'
                                ELSE 'Unknown'
                            END AS foc_type_name
                        ")])
                ->where('a.status', 1)
                ->where('a.pi_category', 'Local')
                ->where('a.c_n_b_approval', 1)
                ->whereNotIn('a.id', collect($pi2)->pluck('id'))
                ->when(!empty($supplierIds), function ($query) use ($supplierIds) {
                    if(count($supplierIds) > 0){
                        $query->whereIn('a.mr_supplier_sup_id', $supplierIds);
                    }
                })
                ->when(!empty($focId), function ($query) use ($focId) {
                    if(count($focId) > 0){
                     $query->whereIn('a.id', $focId);
                    }
                })
                // ->whereIn('a.mr_supplier_sup_id', $filtered_supplier->pluck('sup_id'))
                ->groupBy('a.id')
                ->orderBy('a.id', 'DESC')
                ->get()->toArraY();

            $pi = collect(array_merge($pi1, $pi2, $pi3))->values();
            $pis = $pi->pluck('id')->unique()->toArray();

            $piStyles = DB::table("cm_pi_details as d")
                ->select(
                    'd.pi_id',
                    DB::raw("GROUP_CONCAT(DISTINCT s.stl_no ORDER BY s.stl_no SEPARATOR ', ') as style_numbers")
                )
                ->leftJoin("mr_order_entry as o", "o.order_id", "d.order_id")
                ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                ->whereIn('d.pi_id', $pis)
                ->groupBy('d.pi_id')
                ->get()
                ->keyBy('pi_id');

            // dd($piStyles);


            $data['pi'] = collect($pi)->map(function ($q) use ($get_supplier, $unit, $buyer, $piStyles) {
                $q->check = false;
                $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
                $q->buyer_name = $buyer[$q->mr_buyer_b_id]->b_shortname ?? null;
                $q->sup_id = $get_supplier[$q->mr_supplier_sup_id]->sup_id ?? null;
                $q->sup_name = $get_supplier[$q->mr_supplier_sup_id]->sup_name ?? null;
                $q->styles = isset($piStyles[$q->id]) ? explode(', ', $piStyles[$q->id]->style_numbers) : null;
                $styleNo = '';
                if(isset($piStyles[$q->id]) && isset($piStyles[$q->id]->style_numbers)) {
                    $styleNo = implode('-', explode(', ', $piStyles[$q->id]->style_numbers));
                }
                $q->search_string = $q->unit_name. '-' . $q->buyer_name . '-' . $q->sup_name . '-' . $q->booking_no . '-'. $q->pi_no . '-' . $styleNo . '-' . $q->shipping_mode_name . '-' . $q->pi_category;
                // $q->pi_type = $q->pi_type;
                // $q->pi_type = $q->pi_type;
                return $q;
            });
            
            return $data;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function supplierBookingPiData(Request $request)
    {
        // dd($request->all());
        try {
            $get_supplier = supplier_by_id();
            $unit = unit_by_id();
            $buyer = buyer_by_id();

            $supplier_name = $request->supplier_name;
            $supplierIds = [];
            
            if(!empty($supplier_name)){
                $supplierIds = collect($get_supplier)
                ->filter(function ($item) use ($supplier_name) {
                    return stripos($item->sup_name, $supplier_name) !== false;
                })
                ->pluck('sup_id');
            }
            // dd($supplierIds);
            $focId = [];
            if(!empty($request->courier_no)){
                $focId = DB::table('mr_foc')
                    ->where('courier_no', 'LIKE', '%' . $request->courier_no . '%')
                    ->pluck('cm_pi_master_id')
                    ->toArray();
            }
            $getBooking = [];
            // get booking
            if(count($supplierIds) > 0) {
                $getBooking = DB::table('mr_booking_masters as bm')
                    ->select(
                        'bm.id', 'bm.unit_id', 'bm.mr_booking_id as booking_no', 'bm.mr_buyer_b_id', 'bm.booking_supplier_id as mr_supplier_sup_id', 'bm.created_by', 'bm.sent_by', 'bm.total_booking_qty as total_qty',
                        DB::raw("'booking' as source_point"),
                        DB::raw("'Booking' as foc_type_name"),
                        DB::raw("'' as pi_no"),
                        DB::raw("'4' as ship_mode"),
                    )
                    ->where('bm.sent_status', 1)
                    ->whereIn('bm.pi_status', [0,2])
                    ->whereIn('bm.booking_supplier_id', $supplierIds)
                    ->when($request->for_form == 'create', function ($query) {
                        $query->whereIn('bm.store_rcv_status', [0,2]);
                    })
                    ->orderBy('bm.id', 'DESC')
                    ->get()
                    ->toArray();
            }
            
            // get pi
            $getPi = DB::table('cm_pi_master as pm')
                ->select(
                    'pm.id', 'pm.pi_no', 'pm.booking_no', 'pm.new_pi', 'pm.booking_master_id', 'pm.mr_supplier_sup_id', 'pm.pi_category', 'pm.mr_buyer_b_id', 'pm.unit_id', 'pm.created_by', 'pm.sent_by', 'pm.total_pi_qty as total_qty', 'pm.ship_mode',
                    DB::raw("'pi' as source_point"),
                    DB::raw("
                        CASE
                            WHEN pm.foc_type = 0 THEN 'Bulk'
                            WHEN pm.foc_type = 1 THEN 'FOC Bulk'
                            WHEN pm.foc_type = 2 THEN 'Sample'
                            WHEN pm.foc_type = 10 THEN 'Replenishment'
                            WHEN pm.foc_type = 11 THEN 'Development'
                            ELSE 'Unknown'
                        END AS foc_type_name
                    ")
                )
                ->whereIn('pm.status', [1,3,5])
                ->when($request->for_form == 'create', function ($query) {
                    $query->whereIn('pm.store_rcv_status', [0,2]);
                })
                ->when(!empty($supplierIds), function ($query) use ($supplierIds) {
                    if(count($supplierIds) > 0){
                        $query->whereIn('pm.mr_supplier_sup_id', $supplierIds);
                    }
                })
                ->when(!empty($focId), function ($query) use ($focId) {
                    if(count($focId) > 0){
                        $query->whereIn('pm.id', $focId);
                    }

                })
                ->orderBy('pm.id', 'DESC')
                ->get()
                ->toArray();
            
            $pi = collect(array_merge($getPi, $getBooking))->values();
            $bookingIds = collect($getPi)->where('new_pi', 0)->pluck('booking_master_id')->unique()->values();
            // dd($bookingIds);
            $getBookingNo = [];
            if(!empty($bookingIds)) {
                $getBookingNo = DB::table('mr_booking_masters')
                    ->select('mr_booking_id', 'id')
                    ->whereIn('id', $bookingIds)
                    ->pluck('mr_booking_id', 'id');
            }

            $sendByIds = collect($pi)->pluck('sent_by')->unique()->values();
            $getUser = [];
            if(!empty($sendByIds)) {
                $getUser = DB::table('users')
                    ->select('id', 'name')
                    ->whereIn('id', $sendByIds)
                    ->pluck('name', 'id');
            }
            $data['pi'] = collect($pi)->map(function ($q) use ($get_supplier, $unit, $buyer, $getBookingNo, $getUser) {
                $q->check = false;
                $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
                $q->buyer_name = $buyer[$q->mr_buyer_b_id]->b_shortname ?? null;
                $q->sup_id = $get_supplier[$q->mr_supplier_sup_id]->sup_id ?? null;
                $q->sup_name = $get_supplier[$q->mr_supplier_sup_id]->sup_name ?? null;
                if($q->source_point == 'booking') {
                    $q->pi_category = $get_supplier[$q->mr_supplier_sup_id]->sup_type ?? null;
                }
                if($q->source_point == 'pi' && $q->new_pi == 0) {
                    $q->booking_no = $getBookingNo[$q->booking_master_id]??null;
                }
                $q->unique_key = $q->source_point.'-'.$q->id;
                $q->sender = $getUser[$q->sent_by]??null;
                $styleNo = '';
                $q->search_string = $q->unit_name. '-' . $q->buyer_name . '-' . $q->sup_name . '-' . $q->booking_no . '-'. $q->pi_no . '-' . $styleNo . '-' . $q->pi_category;
                return $q;
            });

            return $data;
        } catch (\Exception $e) {
            // dd($e->getMessage());
            return [];
        }
    }

    public function getItemWisePiData($pi_id)
    {
        try {
            $getColor = material_color_by_id();
            $getCountry = country_by_id();
            $pi = DB::table('cm_pi_master as a')
                ->join('cm_pi_details as b', 'a.id', 'b.pi_id')
                ->join('mr_order_entry as f', 'b.order_id', 'f.order_id')
                ->leftJoin('mr_style as h', 'f.mr_style_stl_id', 'h.stl_id')
                ->leftJoin('uom as g', 'b.uom', 'g.id')
                ->leftJoin('mr_article as i', 'b.art_id', 'i.id')
                ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id', 'd.id')
                ->leftJoin('mr_product_size as e', 'b.size', 'e.id')
                ->select([
                    'a.*',
                    'b.id as cm_pi_details_id',
                    'b.pi_qty',
                    'b.pi_value',
                    'b.pi_unit_price',
                    'b.depends_on',
                    'b.mr_cat_item_id',
                    'b.clr_id',
                    'b.size as mr_product_size_id',
                    'b.mr_cat_item_mcat_id',
                    'b.uom',
                    'b.order_id',
                    'b.consumption',
                    'b.garments_qty as garment_qty',
                    'b.pi_revision_price',
                    'b.pi_revision_value',
                    DB::raw('false AS imp_uom'),
                    DB::raw('null AS imp_value'),
                    'd.item_name',
                    'e.mr_product_pallete_name as mr_product_size_name',
                    'g.measurement_short_name',
                    'h.stl_description',
                    'i.construction',
                ])
                ->where('a.id', $pi_id)
                ->orderBy('a.pi_no', 'ASC')
                ->distinct('a.id')
                ->get();
            collect($pi)->map(function ($q) use ($getColor) {
                $q->pi_unit_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_unit_price;
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                return $q;
            });

            $details_size = DB::table('cm_pi_size_details as a')
                ->leftJoin('mr_product_size as c', 'a.size_id', 'c.id')
                ->whereIn('cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                ->select([
                    'a.*',
                    'c.mr_product_pallete_name as mr_product_size_name',
                ])
                ->get();
            collect($details_size)->map(function ($q) use ($getColor, $getCountry) {
                $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
                return $q;
            });
            $pi_size_details = DB::table('cm_pi_size_details as sd')
                ->leftJoin('mr_product_size as s', 'sd.size_id', 's.id')
                ->leftJoin('mr_purchase_order as mpo', 'sd.po_id', '=', 'mpo.po_id')
                ->leftJoin('mr_supplier_shades as t', 'sd.shade_id', 't.id')
                ->leftJoin('mr_thread_brand as b', 'sd.brand', 'b.id')
                ->leftJoin('mr_tex_count as tx', 'sd.tex_id', 'tx.id')
                ->select(
                    'sd.*',
                    'mpo.remarks as pc_nine',
                    's.mr_product_pallete_name as size',
                    't.shade_name',
                    'b.id as brand_id',
                    'b.name as brand',
                    'tx.tex_name',
                    'tx.length'
                )
                ->whereIn('sd.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                ->get();
            collect($pi_size_details)->map(function ($q) use ($getColor, $getCountry) {
                $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
                return $q;
            });
            if (!$pi_size_details->isEmpty()) {
                $pi_size_details = collect($pi_size_details)->groupBy('cm_pi_details_id', true);
            }

            $zipper_details = DB::table('cm_pi_zipper_details as zd')
                ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
                ->leftJoin('mr_purchase_order as mpo', 'zd.po_id', '=', 'mpo.po_id')
                ->select(
                    'zd.*',
                    't.tape_color',
                    'mpo.remarks as pc_nine'
                )
                ->whereIn('zd.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                ->get();
            collect($zipper_details)->map(function ($q) use ($getColor) {
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                return $q;
            });
            if (!$zipper_details->isEmpty()) {
                $zipper_details = collect($zipper_details)->groupBy('cm_pi_details_id', true);
            }
            $con_imp_pi_data = DB::table('mbmcomm.import_child_pi')->whereIn('cm_pi_master_id', $pi->pluck('id'))->get();
            $pi = $pi->toArray();
            $new_pi = [];
            foreach ($pi as $item) {
                if ($item->item_name == 'Thread' && $item->depends_on != '0') {
                    $new_item = new \StdClass();
                    $new_item = clone $item;
                    $details = collect([]);
                    $size_details = isset($pi_size_details[$new_item->cm_pi_details_id]) ? $pi_size_details[$new_item->cm_pi_details_id] : [];
                    $with_color  = collect($size_details)->where('clr_id', '<>', 0);
                    if (count($with_color) > 0) {
                        $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) {
                            $sd = (object)[];
                            $sd->clr_id = collect($q)->first()->clr_id;
                            $sd->clr_name = collect($q)->first()->clr_name;
                            $sd->pc_nine = collect($q)->first()->pc_nine;
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function ($sd) {
                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function ($sd) {
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->remarks = collect($sd)->first()->remarks;
                                $shade->texes = collect($sd);

                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                $shade->rowSpan = count($shade->texes);
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                            return $sd;
                        });
                        $details = collect($details)->merge($with_color);
                    }

                    $without_color = collect($size_details)->where('clr_id', 0);
                    if (count($without_color) > 0) {
                        $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) {
                            $sd = (object)[];
                            $sd->clr_id = '';
                            $sd->clr_name = '';
                            $sd->pc_nine = '';
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function ($sd) {
                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function ($sd) {
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->texes = collect($sd);
                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                $shade->rowSpan = count($shade->texes);
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                            return $sd;
                        });
                        $details = collect($details)->merge($without_color);
                    }
                    $new_item->pi_size_details = $details;
                    foreach ($new_item->pi_size_details as $dtl1) {
                        foreach ($dtl1->shades as $dtl2) {
                            foreach ($dtl2->texes as $dtl3) {
                                $new_item->check = false;
                                $new_item->clr_id = $dtl3->clr_id ?? null;
                                $new_item->clr_name = $dtl3->clr_name ?? null;
                                $new_item->tape_id = null;
                                $new_item->tape_color = null;
                                $new_item->size_length = $dtl3->length ?? null;
                                $new_item->mr_product_size_name = $dtl3->size ?? null;
                                $new_item->mr_product_size_id = $dtl3->size_id ?? null;
                                $new_item->pi_qty = $dtl3->pi_qty ?? null;
                                $new_item->pi_value = $dtl3->pi_value ?? null;
                                $new_item->pi_unit_price = $dtl3->pi_price ?? null;
                                $new_item->pc_nine = $dtl3->pc_nine ?? null;
                                $new_item->zipper_details_id = null;
                                $new_item->size_details_id = $dtl3->id ?? null;
                                $new_item->stl_description = $dtl3->remarks ?? null;
                                $new_item->shade_name = $dtl3->shade_name ?? null;
                                $new_item->shade_id = $dtl3->shade_id ?? null;
                                $new_item->brand = $dtl3->brand ?? null;
                                $new_item->brand_id = $dtl3->brand_id ?? null;
                                $new_item->tex_name = $dtl3->tex_name ?? null;
                                $new_item->tex_id = $dtl3->tex_id ?? null;
                                $new_item->qty = null;
                                $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_size_details_id', $dtl3->id)->sum('qty') ?? null;
                                $new_item->garment_qty = $dtl3->garment_qty ?? null;
                                $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                                $new_item->teeth_color =  null;
                                $new_item->puller_color =  null;
                                $new_item->teeth_color_reference =  null;
                                $new_item->puller_color_reference =  null;
                                $new_item->country_id = $dtl3->country_id ?? null;
                                $new_item->country_name = $dtl3->country_name ?? null;
                                $xy = clone $new_item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                } elseif (($item->item_name == 'Zipper' || $item->item_name == 'Hidden Zipper') && ($item->depends_on != '0')) {
                    $new_item = new \StdClass();
                    $new_item = clone $item;
                    $size_dtls = isset($zipper_details[$new_item->cm_pi_details_id]) ? $zipper_details[$new_item->cm_pi_details_id] : [];
                    $new_item->pi_size_details = collect($size_dtls)->groupBy('clr_id')->map(function ($z) {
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
                                $sizes =  [];
                                if (count($product_size) > 0) {

                                    foreach ($product_size as $key => $value) {
                                        $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                        $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                        $check_size_integer = end($check_size);
                                        $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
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
                    foreach ($new_item->pi_size_details as $dtl1) {
                        foreach ($dtl1->tape as $dtl2) {
                            foreach ($dtl2->sizes as $dtl3) {
                                $new_item->check = false;
                                $new_item->clr_id = $dtl3->clr_id ?? null;
                                $new_item->clr_name = $dtl3->clr_name ?? null;
                                $new_item->tape_id = $dtl3->tape_id ?? null;
                                $new_item->tape_color = $dtl3->tape_color ?? null;
                                $new_item->size_length = $dtl3->size_length ?? null;
                                $new_item->mr_product_size_name = $dtl3->size_name ?? null;
                                $new_item->mr_product_size_id = null;
                                $new_item->pi_qty = $dtl3->pi_qty ?? null;
                                $new_item->pi_value = $dtl3->pi_value ?? null;
                                $new_item->pi_unit_price = $dtl3->pi_price ?? null;
                                $new_item->pc_nine = $dtl3->pc_nine ?? null;
                                $new_item->zipper_details_id = $dtl3->id ?? null;
                                $new_item->size_details_id = null;
                                $new_item->shade_name = null;
                                $new_item->shade_id = null;
                                $new_item->brand = null;
                                $new_item->brand_id = null;
                                $new_item->tex_name = null;
                                $new_item->tex_id = null;
                                $new_item->qty = null;
                                $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_zipper_details_id', $dtl3->id)->sum('qty') ?? null;
                                $new_item->garment_qty = $dtl3->qty ?? null;
                                $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                                $new_item->teeth_color = $dtl3->teeth_color ?? null;
                                $new_item->puller_color = $dtl3->puller_color ?? null;
                                $new_item->teeth_color_reference = $dtl3->teeth_color_reference ?? null;
                                $new_item->puller_color_reference = $dtl3->puller_color_reference ?? null;
                                $new_item->country_id = null;
                                $new_item->country_name = null;
                                $xy = clone $new_item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                } else {
                    if ($item->depends_on == '0') {
                        $item->check = false;
                        $item->tape_id = null;
                        $item->tape_color = null;
                        $item->size_length = null;
                        $item->pc_nine = null;
                        $item->zipper_details_id = null;
                        $item->size_details_id = null;
                        $item->shade_name = null;
                        $item->shade_id = null;
                        $item->brand = null;
                        $item->brand_id = null;
                        $item->tex_name = null;
                        $item->tex_id = null;
                        $item->qty = null;
                        $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $item->id)->where('cm_pi_details_id', $item->cm_pi_details_id)->sum('qty') ?? null;
                        $item->teeth_color =  null;
                        $item->puller_color =  null;
                        $item->teeth_color_reference =  null;
                        $item->puller_color_reference =  null;
                        $item->country_id = null;
                        $item->country_name = null;

                        $xy = clone $item;
                        $new_pi[] = $xy;
                    } else {
                        if ($item->depends_on == '1' || $item->depends_on == '4') {
                            if ($item->depends_on == '1') {
                                $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id');
                            } else {
                                $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('country_name');
                            }
                            foreach ($details as $detail) {
                                $item->check = false;
                                $item->clr_id = $detail->first()->clr_id ?? null;
                                $item->clr_name = $detail->first()->clr_name ?? null;
                                $item->tape_id = null;
                                $item->tape_color = null;
                                $item->size_length = null;
                                $item->pc_nine = null;
                                $item->zipper_details_id = null;
                                $item->size_details_id = $detail->first()->id ?? null;
                                $item->shade_name = null;
                                $item->shade_id = null;
                                $item->brand = null;
                                $item->brand_id = null;
                                $item->tex_name = null;
                                $item->tex_id = null;
                                $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                                $item->mr_product_size_id = $detail->first()->size_id ?? null;
                                $item->pi_qty = $detail->sum('pi_qty') ?? null;
                                $item->pi_value = $detail->sum('pi_value') ?? null;
                                $item->pi_unit_price = $detail->avg('pi_price') ?? null;
                                $item->qty = null;
                                $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                $item->garment_qty = $detail->first()->garment_qty ?? null;
                                $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                                $item->teeth_color =  null;
                                $item->puller_color =  null;
                                $item->teeth_color_reference =  null;
                                $item->puller_color_reference =  null;
                                $item->country_name =  $detail->first()->country_name ?? null;
                                $item->country_id =  $detail->first()->country_id ?? null;

                                $xy = clone $item;
                                $new_pi[] = $xy;
                            }
                        } elseif ($item->depends_on == '2') {
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('size_id');
                            foreach ($details as $detail) {
                                $item->check = false;
                                $item->clr_id = $detail->first()->clr_id ?? null;
                                $item->clr_name = $detail->first()->clr_name ?? null;
                                $item->tape_id = null;
                                $item->tape_color = null;
                                $item->size_length = null;
                                $item->pc_nine = null;
                                $item->zipper_details_id = null;
                                $item->size_details_id = $detail->first()->id ?? null;
                                $item->shade_name = null;
                                $item->shade_id = null;
                                $item->brand = null;
                                $item->brand_id = null;
                                $item->tex_name = null;
                                $item->tex_id = null;
                                $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                                $item->mr_product_size_id = $detail->first()->size_id ?? null;
                                $item->pi_qty = $detail->sum('pi_qty') ?? null;
                                $item->pi_value = $detail->sum('pi_value') ?? null;
                                $item->pi_unit_price = $detail->avg('pi_price') ?? null;
                                $item->qty = null;
                                $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                $item->garment_qty = $detail->first()->garment_qty ?? null;
                                $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                                $item->teeth_color =  null;
                                $item->puller_color =  null;
                                $item->teeth_color_reference =  null;
                                $item->puller_color_reference =  null;
                                $item->country_name =  $detail->first()->country_name ?? null;
                                $item->country_id =  $detail->first()->country_id ?? null;
                                $xy = clone $item;
                                $new_pi[] = $xy;
                            }
                        } elseif ($item->depends_on == '3' || $item->depends_on == '5') {
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id', 'size_id');
                            foreach ($details as $detail) {
                                foreach ($detail as $dtl) {
                                    $item->check = false;
                                    $item->clr_id = $dtl->clr_id ?? null;
                                    $item->clr_name = $dtl->clr_name ?? null;
                                    $item->tape_id = null;
                                    $item->tape_color = null;
                                    $item->size_length = null;
                                    $item->pc_nine = null;
                                    $item->zipper_details_id = null;
                                    $item->size_details_id = $dtl->id ?? null;;
                                    $item->shade_name = null;
                                    $item->shade_id = null;
                                    $item->brand = null;
                                    $item->brand_id = null;
                                    $item->tex_name = null;
                                    $item->tex_id = null;
                                    $item->mr_product_size_name = $dtl->mr_product_size_name ?? null;
                                    $item->mr_product_size_id = $dtl->size_id ?? null;
                                    $item->pi_qty = $dtl->pi_qty ?? null;
                                    $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                    $item->pi_value = $dtl->pi_value ?? null;
                                    $item->pi_unit_price = $dtl->pi_price ?? null;
                                    $item->qty = null;
                                    $item->garment_qty = $dtl->garment_qty ?? null;
                                    $item->consumption = $dtl->pi_unit_consumption ?? null;
                                    $item->teeth_color =  null;
                                    $item->puller_color =  null;
                                    $item->teeth_color_reference =  null;
                                    $item->puller_color_reference =  null;
                                    $item->country_name =  $detail->first()->country_name ?? null;
                                    $item->country_id =  $detail->first()->country_id ?? null;
                                    $xy = clone $item;
                                    $new_pi[] = $xy;
                                }
                            }
                        }
                    }
                }
            }
            $data['pi_info'] = new \StdClass();
            $data['pi_info']->pi_data = $new_pi;
            $data['pi_info']->total_receive_qty = null;
            $data['pi_info']->total_pi_qty = null;
            $data['pi_info']->pi_id = $pi_id;
            $data['pi_info']->pi_no = collect($pi)->first()->pi_no;
            return $data;
        } catch (\Exception $e) {
            return [];
        }
    }
}
