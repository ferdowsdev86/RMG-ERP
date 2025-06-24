<?php
namespace App\Models\FixedAssets;

use App\User;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\Employee;

class DataImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        $rows = json_decode(json_encode($rows));
        // dd($rows);
        $hr_units = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id');
        
        foreach ($rows as $row) {            
            if($row->associate_id){
                // dd($row->associate_id);
                $user = Employee::where('associate_id', $row->associate_id)->first();
                $code = $row->major_code.$row->minor_code;
                $unit = $hr_units[$row->unit_id]->hr_unit_short_name;
                $count_batch = FixedAssetBatch::where('batch','LIKE',"%".$code."%")->count();
                $batchStartNo = ($count_batch+1);
                $batchNo =  $unit.'-'.$code.'-'.date('ymd').'-'.$batchStartNo;
                // dd($batchStartNo);
                $cost_center = DB::table('pms.cost_centres')->where('hr_unit_id', $row->unit_id)->where('hr_department_id', $row->department_id)->first();
                if($user && $cost_center){
                    // dd($row->associate_id, $user->id);
                    $purchase_date = Date::excelToDateTimeObject($row->purchase_date)->format('Y-m-d');
                    $assign_date = Date::excelToDateTimeObject($row->assign_date)->format('Y-m-d');
                    $qry = new FixedAssetBatch;
                    $qry->product_id  = $row->product_id;
                    $qry->subject_type = 'App\Models\Employee';
                    $qry->subject_id = $user->as_id;
                    $qry->requisition_delivery_item_id = 0;
                    $qry->created_by = auth()->user()->id;
                    $qry->description = $row->description;
                    $qry->purchase_date = $purchase_date;
                    $qry->assign_date = $assign_date;
                    $qry->depreciation_start_date = $assign_date;
                    $qry->vendor = $row->vendor;
                    $qry->serial_number = $row->serial_number;
                    $qry->batch = $batchNo;
                    $qry->cost_centre_id = $cost_center->id;
                    $qry->depreciation_rate = $row->depreciation_rate;
                    $qry->expense_account_id = $row->expense_account_id;
                    $qry->accumulated_account_id = $row->accumulated_account_id;
                    $qry->cwip_account_id = $row->cwip_account_id;
                    $qry->asset_account_id = $row->asset_account_id;
                    $qry->depreciation_method_id = 1;
                    $qry->unit_id = $row->unit_id;
                    $qry->product_unit_id = 12;
                    $qry->qty = 1;
                    $qry->value = $row->price;
                    $qry->price = $row->price;
                    $qry->hr_location_id = 7;
                    $qry->version = $row->version;
                    $qry->invoice_number = $row->invoice_number;
                    $qry->save();
                    
                    $fabi = new FixedAssetBatchItem;
                    $fabi->fixed_asset_batch_id = $qry->id;
                    $fabi->asset_code = $code . '-' .$batchStartNo.str_pad(1, 5, '0', STR_PAD_LEFT);
                    $fabi->asset_value = $row->price;
                    $fabi->created_by = auth()->user()->id;
                    $fabi->save();
                }                   
            }
        }
    }

    public function model(array $row)
    {
        // dd($row);
        // $data = json_decode(json_encode($row));        
        // if($data->associate_id){
        //     $user = User::where('associate_id', $data->associate_id)->first();
        //     return response()->json([
        //         'product' => $data->product_id,
        //         'subject_type' => 'App\Models\Employee',
        //         'subject_id' => $user->id,
        //     ]);
        // }
        // dd($data->associate_id, $data->sl);
        // $user = User::where('associate_id', $data->associate_id)->first();
        // return response()->json([
        //     'product' => $data->product_id,
        //     'subject_type' => 'App\Models\Employee',
        //     'subject_id' => $user->id,
        // ]);
        // return new FixedAssetBatch([
        //     'product_id'  => $data['product_id'],
        //     'subject_type' => 'App\Models\Employee',
        //     'subject_id' => $user->id,
        // ]);
    }
}