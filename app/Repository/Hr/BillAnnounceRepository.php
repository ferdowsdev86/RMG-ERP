<?php

namespace App\Repository\Hr;

use App\Contracts\Hr\BillAnnounceInterface;
use App\Models\Employee;
use App\Models\Hr\BillSettings;
use App\Models\Hr\BillSpecialSettings;
use App\Models\Hr\Bills;
use App\Models\Hr\Shift;
use DB;
use Illuminate\Support\Collection;

class BillAnnounceRepository implements BillAnnounceInterface
{
    public function billAnnounceStoreProcess($value='')
    {
        $value['code'] = $this->getBillCode($value);
        // update preview bill unit base
        BillSettings::updatePreviousBillUnitWiseStatus($value);
        // bill store
        $value['bill_setup_id'] = $this->billStore($value);
        // bill special
        $this->billSpecialStore($value);
    }

    public function billStore($input)
    {
        $input['created_by'] = auth()->user()->id;
        return BillSettings::create($input)->id;
    }

    public function billSpecialStore($input)
    {
        $specialData = [];
        if(isset($input['special_rule'])){
            foreach ($input['special_rule'] as $key => $value) {
                $special['adv_type'] = $key;
                $totalKey = count($value);
                for ($s=0; $s < $totalKey; $s++) { 
                    $keyValue = $value[$s];
                    if($key == 'out_time'){
                        $keyValue['pay_type'] = 0;
                        $keyValue['duration'] = 0;
                    }
                    $special['parameter'] = $keyValue['id'];
                    $special['amount'] = $keyValue['amount'];
                    $special['pay_type'] = $keyValue['pay_type'];
                    $special['duration'] = $keyValue['duration'];
                    $special['start_date'] = $input['start_date'];
                    $special['end_date']  = $input['end_date'];
                    $special['created_by']  = auth()->user()->id;
                    $specialData[] = $special;
                }
            }
            if(count($specialData) > 0){
                BillSpecialSettings::insert($specialData);
            }
        }
    }

    protected function getBillCode($value='')
    {
        $lastCode = BillSettings::checkUnitTypeWiseExistsCode($value);
        $unitTypeMix = $value['unit_id'].$value['bill_type_id'];
        if($lastCode != null){
            $billCode = explode($unitTypeMix, $lastCode);
            $adjustNo = ((int)$billCode[1]+1)??1;
        }else{
            $adjustNo = 1;
        }
        return $this->getCheckUniqueCode($unitTypeMix, $adjustNo);
    }

    protected function getCheckUniqueCode($value, $no)
    {
        $code = $value.$no;
        $checkCode = BillSettings::checkExistsCode($code);
        if(empty($checkCode)){
            return $code;
        }else{
            $no = ($no+1);
            return $this->getCheckUniqueCode($value, $no);
        }
    }

    public function processBillAnncement($value='')
    {
        $employee = Employee::getEmployeeAsIdWiseSelectedField($value['as_id'], ['associate_id', 'as_unit_id', 'as_location', 'as_department_id', 'as_designation_id', 'as_section_id', 'as_subsection_id']);
        $value = array_merge($value, (array) $employee);
        return $this->makeBillProcess($value);
    }

    protected function makeBillProcess($value='')
    {

        try {
            $shift = Shift::where('hr_shift_unit_id', $value['as_unit_id'])->where('hr_shift_code', $value['hr_shift_code'])->pluck('hr_shift_id')->first();
            $value['hr_shift_id'] = $shift;
            $billTypeId = $this->getBillTypes($value);
            // remove extra bill
            $this->removeUndeclearBill($billTypeId, $value);
            // bill entry
            $this->getBillData($billTypeId, $value);
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => $value['as_id'].' - bill - '.$e->getMessage()]);
            return 'error';
        }
    }

    protected function getBillTypes($value='')
    {
        return DB::table('hr_shift_bills')
        ->select('hr_shift_id', 'hr_bill_type_id')
        ->where('hr_shift_id', $value['hr_shift_id'])
        ->where('start_date', '<=', $value['in_date'])
        ->whereNull('end_date')
        ->orWhere('end_date', '>=', $value['in_date'])
        ->orderBy('id', 'desc')
        ->groupBy(['hr_shift_id', 'hr_bill_type_id'])
        ->pluck('hr_bill_type_id');
    }

    protected function removeUndeclearBill($billTypes, $value)
    {
        return DB::table('hr_bill')
        ->where('as_id', $value['as_id'])
        ->where('bill_date', $value['in_date'])
        ->whereNotIn('bill_type', $billTypes)
        ->delete();
    }

    protected function removeBillAnncement($value)
    {
        return DB::table('hr_bill')
        ->where('as_id', $value['as_id'])
        ->where('bill_date', $value['in_date'])
        ->delete();
    }

    protected function getBillData($billTypes, $value)
    {
        $bills = BillSettings::with('available_special')
        ->where('unit_id', $value['as_unit_id'])
        ->whereIn('bill_type_id', $billTypes)
        ->where('start_date', '<=', $value['in_date'])
        ->whereNull('end_date')
        ->orWhere('end_date', '>=', $value['in_date'])
        ->where('status', 1)
        ->groupBy('bill_type_id')
        ->orderBy('id', 'desc')
        ->get();
        foreach($bills as $bill){
            $prePriority = 0;
            $payAmount = $this->billProcessRuleBaseAmount($bill, $value);
            foreach($bill->available_special as $special){
                $amount = 0;
                $priority = 0;
                if($special->adv_type == 'out_time'){
                    if(strtotime($special->parameter) >= strtotime(date('H:i:s', strtotime($value['out_time'])))){
                        $priority = 1;
                        $amount = $this->billProcessRuleBaseAmount($special, $value);
                    }
                }

                if($special->adv_type == 'as_location'){
                    if($special->parameter == $value['as_location']){
                        $priority = 2;
                        $amount = $this->billProcessRuleBaseAmount($special, $value);
                    }
                }

                if($special->adv_type == 'as_department_id'){
                    if($special->parameter == $value['as_department_id']){
                        $priority = 3;
                        $amount = $this->billProcessRuleBaseAmount($special, $value);
                    }
                }

                if($special->adv_type == 'as_designation_id'){
                    if($special->parameter == $value['as_designation_id']){
                        $priority = 4;
                        $amount = $this->billProcessRuleBaseAmount($special, $value);
                    }
                }

                if($special->adv_type == 'as_section_id'){
                    if($special->parameter == $value['as_section_id']){
                        $priority = 5;
                        $amount = $this->billProcessRuleBaseAmount($special, $value);
                    }
                }

                if($special->adv_type == 'as_subsection_id'){
                    if($special->parameter == $value['as_subsection_id']){
                        $priority = 6;
                        $amount = $this->billProcessRuleBaseAmount($special, $value);
                    }
                }
                if($priority > 0 && $prePriority < $priority){
                    $payAmount = $amount;
                    $prePriority = $priority;
                }
            }

            // dd($payAmount, $prePriority);
            
            // insert/update/delete data
            if($payAmount > 0){
                Bills::updateOrCreate([
                    'as_id' => $value['as_id'],
                    'bill_date' => $value['in_date'],
                    'bill_type' => $bill->bill_type_id
                ],
                [
                    'amount' => $payAmount
                ]);
            }else{
                dd($value);
                DB::table('hr_bill')
                ->where('as_id', $value['as_id'])
                ->where('bill_date', $value['in_date'])
                ->where('bill_type', $bill->bill_type_id)
                ->delete();
            } 
        }
        return 'success';
    }

    protected function billProcessRuleBaseAmount($bill, $value='')
    {
        $payBill = 0;
        // 1 = present
        if($bill->pay_type == 1){
            if(($value['in_time'] != null && $value['in_time'] != '') || ($value['out_time'] != null && $value['out_time'] != '')){
                $payBill = $bill->amount;
            }
        }

        // 2 = Working Hour
        if($bill->pay_type == 2){
            if(($value['in_time'] != null && $value['in_time'] != '') && ($value['out_time'] != null && $value['out_time'] != '')){
                $timestamp1 = strtotime($value['in_time']);
                $timestamp2 = strtotime($value['out_time']);
                $hour = abs($timestamp2 - $timestamp1)/(60*60);
                if($hour >= $bill->duration){
                    $payBill = $bill->amount;
                }
            }
            
        }

        // 3 = OT Hour
        if($bill->pay_type == 3){
            if($value['ot_hour'] >= $bill->duration){
                $payBill = $bill->amount;
            }
        }

        // 4 = Out-time
        if($bill->pay_type == 4){
            if(strtotime(date('H:i:s', strtotime($value['out_time']))) >= strtotime($bill->duration)){
                $payBill = $bill->amount;
            }
        }
        return $payBill;
    }

    // report
    public function getBillByRange($value='')
    {
        return DB::table('hr_bill')
        ->whereBetween('bill_date', [$value->from_date, $value->to_date])
        ->get();
    }

    public function getBillByFilter($input, $dataRow, $employee)
    {
        $subSection = subSection_by_id();
        
        return collect($dataRow)->map(function($q) use ($subSection, $employee) {
            $q->as_section_id = $subSection[$q->sub_section_id]['hr_subsec_section_id']??'';
            
            return $q;
        });
    }
}