<?php

namespace App\Imports;

use App\Models\PmsModels\Suppliers;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SupplierImport implements ToModel, WithStartRow,WithHeadingRow,WithValidation
{
    
    public function model(array $row)
    {
        return new Suppliers([
            'sup_name'  => $row['name'],
            'email'   => $row['email'],
            'mobile'   => $row['mobile_no'],
            'phone'   => $row['phone'],
            'created_at'=>date('Y-m-d h:i'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:200'],
            'email' => ['required','string','unique:mr_supplier'],
            'mobile_no' => ['required','unique:mr_supplier'],
            'phone' => ['required','unique:mr_supplier']
        ];
    }

    public function startRow(): int
    {
        return 2;
    }
}
