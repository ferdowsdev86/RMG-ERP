<?php
namespace App\Models\FixedAssets;

use App\User;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use App\Models\FixedAssets\MajorCategory;
use App\Models\FixedAssets\MinorCategory;

class DataImport implements ToCollection, WithHeadingRow, WithCalculatedFormulas
{
    public function randomLetters(int $len = 3): string {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $out = '';
        for ($i = 0; $i < $len; $i++) {
            $out .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $out;
    }

    public function collection(Collection $rows)
    {
        $rows = json_decode(json_encode($rows));
        foreach ($rows as $row) {
            $data = [
                'name' => $row->name,
                'depreciation_rate' => $row->depreciation_rate,
                'major_code' => $row->major_code,
                'minor_code' => $row->minor_code,
                'major_category_id' => $row->major_category_id,
                'minor_category_id' => $row->minor_category_id,
                'product_id' => $row->product_id,
                'cwip_account_id' => $row->cwip_account_id,
                'asset_account_id' => $row->asset_account_id,
                'accumulated_account_id' => $row->accumulated_account_id,
                'expense_account_id' => $row->expense_account_id,
                'unit_id' => $row->unit_id,
                'assign_date' => $row->assign_date,
                'purchase_date' => date('Y-m-d', strtotime($row->purchase_date)),
                'product_unit_id' => $row->product_unit_id,
                'qty' => $row->qty,
                'unit_price' => $row->unit_price,
                'price' => $row->price,
                'serial_number' => $row->serial_number,
                'model_no' => $row->model_no,
                'subject_id' => $row->subject_id,
                'brand' => $row->brand,
                'hr_location_id' => $row->hr_location_id,
                'specification'=>  $row->specification
            ];

            $qry = DB::table('pms.fixed_asset_batches_dummy')->insert($data);
            // $minor_code = $row->minor_code;
            // if($row->minor_code == '' || $row->minor_code == NULL){
            //     $minor_code_cq = DB::table('pms.asset_minor_category')->where('name', $row->minor_category);
            //     $major_cat_id = DB::table('pms.asset_major_category')->where('code', $row->major_code);
            //     if($minor_code_cq->exists()){
            //         $minor_code = $minor_code_cq->code;
            //     } else {
            //         $dt = new MinorCategory;
            //         $dt->major_category_id = $major_cat_id ? $major_cat_id->id : '';
            //         $dt->name = ucwords($row->minor_category);
            //         $dt->code = $this->randomLetters(3);
            //         $dt->save();
            //         $minor_code = $dt->code;
            //     }
            // }
        }
        return 3;

        $hr_units = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id');
        $product_ids = collect($rows)->pluck('product_id');
        $products = DB::table('pms.products')->whereIn('id', $product_ids)->get()->keyBy('id');
        foreach ($rows as $row) {
            // dd($row);
            //product_id, assign_date, value, subject_type 
            if($row->subject_id && $row->product_id && $row->major_code && $row->minor_code){
                if($row->type == 'floor'){
                    $subject_type = 'App\Models\Hr\Floor';
                } else if($row->type == 'employee'){
                    $subject_type = 'App\Models\Employee';
                }
                // dd($row->associate_id);
                // $user = Employee::where('associate_id', $row->associate_id)->first();
                $code = $row->major_code.$row->minor_code;
                $unit = $hr_units[$row->unit_id]->hr_unit_short_name;
                $count_batch = FixedAssetBatch::where('batch','LIKE',"%".$code."%")->count();
                $batchStartNo = ($count_batch+1);
                $batchNo =  $unit.'-'.$code.'-'.date('ymd').'-'.$batchStartNo;
                // dd($batchStartNo);
                $cost_center = NULL;
                if(isset($row->unit_id) && isset($row->department_id)){
                    $cost_center = DB::table('pms.cost_centres')->where('hr_unit_id', $row->unit_id)->where('hr_department_id', $row->department_id)->first();
                    $cost_center = $cost_center ? $cost_center->id : NULL;
                }
                $product_info = $products[$row->product_id];
                $expense_account_id = $product_info->asset_dep_exp_account_id ?? $product_info->expense_account_id;
                $accumulated_account_id = $product_info->asset_acc_dep_account_id;
                $cwip_account_id = $product_info->cwip_asset_account_id;
                $asset_account_id = $product_info->asset_account_id;
                $description = NULL;
                if(isset($row->expense_account_id)){
                    $expense_account_id = $row->expense_account_id;
                }
                if(isset($row->accumulated_account_id)){
                    $accumulated_account_id = $row->accumulated_account_id;
                }
                if(isset($row->cwip_account_id)){
                    $cwip_account_id = $row->cwip_account_id;
                }
                if(isset($row->asset_account_id)){
                    $asset_account_id = $row->asset_account_id;
                }
                if(isset($row->description)){
                    $description = $row->description;
                }
                if(isset($row->model_no)){
                    $description .= ' Model: '. $row->model_no;
                }
                if(isset($row->brand)){
                    $description = ' Brand: '.$row->brand;
                }
                
                // if($user && $cost_center){
                    // dd($row->associate_id, $user->id);
                    $purchase_date = $row->purchase_date; //Date::excelToDateTimeObject($row->purchase_date)->format('Y-m-d');
                    $assign_date = $row->assign_date; //Date::excelToDateTimeObject($row->assign_date)->format('Y-m-d');
//major_code,minor_code,product_id,subject_type,subject_id,purchase_date,assign_date,depreciation_start_date,cost_centre_id,depreciation_rate,expense_account_id,accumulated_account_id,cwip_account_id,asset_account_id,unit_id,product_unit_id,qty,value,price,hr_location_id
                    $qry = new FixedAssetBatch;
                    $qry->product_id  = $row->product_id;//
                    $qry->subject_type = $subject_type;//
                    $qry->subject_id = $row->subject_id;//
                    $qry->requisition_delivery_item_id = 0;
                    $qry->created_by = auth()->user()->id;
                    $qry->description = $description;//
                    $qry->purchase_date = $purchase_date;//
                    $qry->assign_date = $assign_date;//
                    $qry->depreciation_start_date = $assign_date;//
                    $qry->vendor = isset($row->vendor) ?? NULL;
                    $qry->serial_number = $row->serial_number;//
                    $qry->batch = $batchNo;
                    $qry->cost_centre_id = isset($row->cost_centre_id) ?? $cost_center;//
                    $qry->depreciation_rate = $row->depreciation_rate;//

                    $qry->expense_account_id = $expense_account_id;
                    $qry->accumulated_account_id = $accumulated_account_id;
                    $qry->cwip_account_id = $cwip_account_id;
                    $qry->asset_account_id = $asset_account_id;

                    $qry->depreciation_method_id = 1;
                    $qry->unit_id = $row->unit_id;//
                    $qry->product_unit_id = $row->product_unit_id;//
                    $qry->qty =$row->qty;//
                    $qry->value = $row->price;//
                    $qry->price = $row->price;//
                    $qry->hr_location_id = isset($row->hr_location_id) ?? NULL;//
                    $qry->version = isset($row->version) ?? NULL;
                    $qry->invoice_number = isset($row->invoice_number) ?? NULL;
                    $qry->save();

                    for($qi = 1; $qi <= $row->qty; $qi++){
                        $fabi = new FixedAssetBatchItem;
                        $fabi->fixed_asset_batch_id = $qry->id;
                        $fabi->asset_code = $code . '-' . ($batchStartNo * 100000 + $qi);
                        $fabi->asset_value = isset($row->unit_price) ? $row->unit_price : $row->price;
                        $fabi->created_by = auth()->user()->id;
                        $fabi->save();    
                    }
                    
                // }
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