<?php

namespace App\Repository\Hr;

use App\Contracts\Hr\BillAnnounceInterface;
use App\Models\Hr\BillSettings;
use App\Models\Hr\BillSpecialSettings;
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
}