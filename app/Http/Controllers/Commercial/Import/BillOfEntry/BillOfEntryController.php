<?php

namespace App\Http\Controllers\Commercial\Import\BillOfEntry;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BillOfEntry;
use App\Models\Commercial\ImportMaster;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Commercial\BillOfEntryChemicalDuty;
use App\Http\Requests\Commercial\BillOfEntryRequest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BillOfEntryController extends Controller
{
    public function index()
    {
        try {
            // $data['bill_entry'] = DB::table('mbmcomm.import_master AS a')
            // ->select(
            //     'a.*',
            //     DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value'),
            //     'b.lc_number',
            //     'c.cnt_name',
            //     'd.port_name',
            //     'e.shipping_mode_name',
            //     'f.short_name AS shipping_company_name',
            //     'g.file_no',
            //     's.sup_name',
            //     's.sup_code',
            //     'bill.id as bill_id',
            //     'bill.control_bank_sub_date'
            // )
            // ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            // ->join('mr_supplier AS s', 'b.mr_supplier_id', '=', 's.sup_id')
            // ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            // ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            // ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            // ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            // ->leftJoin('cm_file AS g', 'b.file_id', 'g.id')
            // ->leftJoin('mbmcomm.bill_of_entries AS bill', 'a.id', '=', 'bill.import_master_id')
            // ->orderByDesc('a.id')
            // ->get();

            $data['bill_entry'] = [];
            $data['entry_date'] = date('Y-m-d');
            $data['suppliers'] = DB::table('mr_supplier')->select('sup_id as id','sup_name as name')->get();
            $data['mcon_suppliers'] = DB::table('mcontrading.suppliers')->select('id','name')->get();
            $data['shipmodes'] = DB::table('mbmcomm.setup_shipping_mode')->select('id','shipping_mode_name as name')->get();
            return view('commercial/import/Bill_Of_Entry/index', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }

    public function import_bill_entry_data($import_id)
    {
        $data['status'] = false;
        try {
            $bill_entry = BillOfEntry::where('import_master_id',$import_id)->first();
            if($bill_entry)
            {
                $data['value'] = $bill_entry;
                $data['status'] = true;
            }else{
                $data['value'] = "";
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function store(BillOfEntryRequest $request)
    {
        // dd($request->all());
        $data['status'] = false;
        DB::beginTransaction();
        try {

            $import_data = DB::table('mbmcomm.import_master AS a')
            ->select(DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value' ))
            ->where('id',$request->import_master_id)
            ->first();
            if($request->id)
            {
                $bill_entry = BillOfEntry::findOrFail($request->id);
                $bill_entry->update(
                    collect($request->all())->except(['id', 'pi_n_duty_info'])->merge([
                        'updated_by' => auth()->user()->id,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'due_amount' => (($import_data->value ?? 0) - ($bill_entry->paid_amount ?? 0))
                    ])->all()
                );

            }else{
                $bill_entry = BillOfEntry::create(collect($request->all())->except(['id','pi_n_duty_info'])->merge([
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'due_amount' => $import_data->value ?? 0
                ])->all());
            }

            if(isset($request->pi_n_duty_info))
            {
                if($request->has('pi_n_duty_info') && gettype($request->pi_n_duty_info) && count($request->pi_n_duty_info) > 0) {
                    collect($request->pi_n_duty_info)->map(function ($item) use ($bill_entry) {
                        $becd = BillOfEntryChemicalDuty::updateOrCreate(
                            [
                                'cm_pi_details_id' => $item['cm_pi_details_id'], 
                                'item_id' => $item['item_id'],
                                'be_id' => $bill_entry->id,
                            ], // Search condition
                            [
                                'dec_unit_price' => $item['dec_unit_price'],
                                'ass_unit_price' => $item['ass_unit_price'],
                                'adjustment' => $item['adjustment'],
                                'ass_value' => $item['ass_value'],
                                'total_duty_rate' => $item['total_duty_rate']??0,
                                'total_duty_amount' => $item['total_duty_amount'],
                                'additional_price' => $item['additional_price'],
                                'df_vat' => $item['df_vat'],
                                'item_value' => $item['item_value'],
                            ] // Update or insert data
                        );

                        // dd($becd);

                        collect($item['duties'])->map(function ($duty) use ($becd) {
                            DB::table('mbmcomm.chemical_duty_details')->updateOrInsert(
                                [
                                    'becd_id' => $becd->id,
                                    'cd_id' => $duty['cd_id']
                                ], // Condition
                                [
                                    'base' => $duty['base'],
                                    'rate' => $duty['rate'],
                                    'amount' => $duty['amount'],
                                ] // Values to update/insert
                            );
                        });
                    });
                }
            }

            if($bill_entry)
            {
                $data['value'] = $bill_entry;
                $data['status'] = true;
                $data['message'] = 'Data Has Been Saved';
            }else{
                $data['message'] = 'Failed To Save Data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getPiNDutyInfo(ImportMaster $import_id)
    {
        $imp_type = $import_id->load('btb_master');
        $btb_type = $imp_type->btb_master->btb_type;
        if($btb_type == '7'){
            $import = $import_id->load('import_child.import_child_pi.mcon_item');
        } else {
            $import = $import_id->load('import_child.import_child_pi.item');
        }

        // Extract the PI list
        $piList = $import->import_child->flatMap->import_child_pi;
        // return $piList;
        // Debugging: Check if the item relationship is loaded
        foreach ($piList as $pi) {
            logger()->info('Item:', ['mr_cat_item_id' => $pi->mr_cat_item_id, 'item' => ($btb_type == '7' ? $pi->mcon_item : $pi->item)]);
        }

        // Extract only required data
        $filteredPiList = $piList->map(function ($pi) use($btb_type) {
            $item_name = "";            
            if((int) $btb_type == '7'){
                $item_name = $pi->mcon_item->name;
            } else {
                if($pi->item){
                    $item_name = $pi->item->item_name;
                }
            }
            
            return [
                'cm_pi_details_id' => $pi->cm_pi_details_id,
                'mr_cat_item_id'   => $pi->mr_cat_item_id,
                'item_name'        => $item_name, // Debugging fallback
                'pi_item_key'      => $pi->cm_pi_details_id . '-' . $pi->mr_cat_item_id
            ];
        })->keyBy('pi_item_key');

        $piItemKeys = $filteredPiList->pluck('pi_item_key')->unique()->toArray();

        $data = [];
        // ✅ Corrected query using whereRaw()
        if (!empty($piItemKeys)) {
            // Format values for SQL IN clause (wrap each in single quotes)
            $piItemKeys = implode(',', array_map(fn($v) => "'$v'", $piItemKeys));

            $alreadyExistsDutyEntires = DB::table("mbmcomm.bill_of_entry_chemical_duties as becd")
                ->select(
                    DB::raw("CONCAT_WS('-', becd.cm_pi_details_id, becd.item_id) as pi_item_key"),
                    'becd.dec_unit_price', 'becd.ass_unit_price', 'becd.adjustment', 'becd.ass_value', 'becd.total_duty_rate', 'becd.total_duty_amount', 'becd.additional_price', 'becd.df_vat', 'becd.item_value', 'cdd.becd_id',
                    'cdd.base', 'cdd.rate', 'cdd.amount', 'cdd.cd_id', 'cd.name'
                )
                ->leftJoin("mbmcomm.chemical_duty_details as cdd", "cdd.becd_id", "=", "becd.id")
                ->leftJoin("mbmcomm.chemical_duties as cd", "cd.id", "=", "cdd.cd_id") // ✅ Fixed alias
                ->whereRaw("CONCAT_WS('-', becd.cm_pi_details_id, becd.item_id) IN ($piItemKeys)")
                ->get();

                $filteredPiList->map(function ($piItem) use (&$data) {
                    $data[$piItem['pi_item_key']] = [];
                });

            if ($alreadyExistsDutyEntires->count() > 0) {
                $results = $alreadyExistsDutyEntires->groupBy(['pi_item_key']);
                $data = collect($data)->map(function ($item, $k) use ($results, $filteredPiList) {

                    $item['cm_pi_details_id'] = $filteredPiList[$k]['cm_pi_details_id'];
                    $item['item_id'] = $filteredPiList[$k]['mr_cat_item_id'];
                    $item['item_name'] = $filteredPiList[$k]['item_name'];
                    $item['dec_unit_price'] = 0.0;
                    $item['ass_unit_price'] = 0.0;
                    $item['adjustment'] = 0.0;
                    $item['ass_value'] = 0.0;
                    $item['total_duty_rate'] = 0.0;
                    $item['total_duty_amount'] = 0.0;
                    $item['additional_price'] = 0.0;
                    $item['df_vat'] = 0.0;
                    $item['item_value'] = 0.0;
                    $item['duties'] = $this->_setMissingDutyValues([]);

                    if (isset($results[$k])) {
                        $_data = $results[$k];
                        $_firstDuty = $results[$k]->first();
                        $item['dec_unit_price'] = $_firstDuty->dec_unit_price;
                        $item['ass_unit_price'] = $_firstDuty->ass_unit_price;
                        $item['adjustment'] = $_firstDuty->adjustment;
                        $item['ass_value'] = $_firstDuty->ass_value;
                        $item['total_duty_rate'] = $_firstDuty->total_duty_rate;
                        $item['total_duty_amount'] = $_firstDuty->total_duty_amount;
                        $item['additional_price'] = $_firstDuty->additional_price;
                        $item['df_vat'] = $_firstDuty->df_vat;
                        $item['item_value'] = $_firstDuty->item_value;
                        $item['duties'] = $results[$k]->keyBy('cd_id')->toArray();

                        $item['duties'] = $this->_setMissingDutyValues($item['duties']);
                    }

                    return $item;
                });
            } else {
                $data = collect($data)->map(function ($item, $k) use ($filteredPiList) {
                    $item['cm_pi_details_id'] = $filteredPiList[$k]['cm_pi_details_id'];
                    $item['item_id'] = $filteredPiList[$k]['mr_cat_item_id'];
                    $item['item_name'] = $filteredPiList[$k]['item_name'];
                    $item['dec_unit_price'] = 0.0;
                    $item['ass_unit_price'] = 0.0;
                    $item['adjustment'] = 0.0;
                    $item['ass_value'] = 0.0;
                    $item['total_duty_rate'] = 0.0;
                    $item['total_duty_amount'] = 0.0;
                    $item['additional_price'] = 0.0;
                    $item['df_vat'] = 0.0;
                    $item['item_value'] = 0.0;
                    $item['duties'] = $this->_setMissingDutyValues([]);

                    return $item;
                });
            }
        }

        return JsonResource::collection($data->values());
    }

    private function _setMissingDutyValues($items)
    {
        DB::table("mbmcomm.chemical_duties")->get()->keyBy('id')->map(function ($_item, $id) use (&$items) {
            if (!isset($items[$id])) {
                $items[$id] = [
                    'rate' => 0.0,
                    'base' => 0.0,
                    'amount' => 0.0,
                    'name' => $_item->name,
                    'cd_id' => $_item->id
                ];
            }
        });

        // dump($items);

        return $items;
    }


    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.import_master AS a')
        ->select(
            'a.pkg_value',
            'a.package',
            'a.id',
            DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value'),
            'b.lc_number','b.mr_supplier_id','a.ship_mode_id','a.transp_doc_no1 as bl_no',
            // 'c.cnt_name',
            // 'd.port_name',
            // 'e.shipping_mode_name',
            // 'f.short_name AS shipping_company_name',
            'g.file_no',
            // 's.sup_name',
            // 's.sup_code',
            'bill.id as bill_id',
            'bill.control_bank_sub_date','bill.entry_no','bill.entry_date','bill.hs_code',
            'b.btb_type',
            DB::raw("CASE WHEN b.btb_type = 3 THEN true ELSE false END as is_chemical"),
        )
        ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
        // ->join('mr_supplier AS s', 'b.mr_supplier_id', '=', 's.sup_id')
        // ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
        // ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
        // ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
        // ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
        ->join('cm_file AS g', 'b.file_id', 'g.id')
        ->leftJoin('mbmcomm.bill_of_entries AS bill', 'a.id', '=', 'bill.import_master_id')
        ->when(isset($request->file_no) && !empty($request->file_no),function($q) use ($request){
            $q->where('g.file_no','like', "%{$request->file_no}%");
        })
        ->when(isset($request->lc_number) && !empty($request->lc_number),function($q) use ($request){
            $q->where('b.lc_number','like', "%{$request->lc_number}%");
        })
        ->when(isset($request->bl_no) && !empty($request->bl_no),function($q) use ($request){
            $q->where('a.transp_doc_no1','like', "%{$request->bl_no}%");
        })
        ->when(isset($request->pkg_value) && !empty($request->pkg_value),function($q) use ($request){
            $q->where('a.pkg_value','like', "%{$request->pkg_value}%");
        })
        ->when(isset($request->entry_no) && !empty($request->entry_no),function($q) use ($request){
            $q->where('bill.entry_no','like', "%{$request->entry_no}%");
        })
        ->when(isset($request->supplier_id) && !empty($request->supplier_id),function($q) use ($request){
            $q->where('b.mr_supplier_id',$request->supplier_id);
        })
        ->when(isset($request->shipping_mode_id) && !empty($request->shipping_mode_id),function($q) use ($request){
            $q->where('a.ship_mode_id',$request->shipping_mode_id);
        })
         ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('g.file_no', 'like', "%{$request->search}%")
                ->orWhere('b.lc_number', 'like', "%{$request->search}%")
                ->orWhere('a.pkg_value', 'like', "%{$request->search}%")
                ->orWhere('a.package', 'like', "%{$request->search}%")
                // ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                // ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
                ->orWhere('bill.control_bank_sub_date', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('a.id');
        })->get();



        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);


        return new QueryBuilderBaseDataTableCollection($query);
    }


}
