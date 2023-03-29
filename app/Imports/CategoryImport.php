<?php

namespace App\Imports;

use App\Models\PmsModels\Category;
use App\Models\PmsModels\CategoryDepartment;
use App\Models\PmsModels\HrDepartment;
use App\Models\PmsModels\RequisitionType;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class CategoryImport implements ToCollection, WithStartRow, WithHeadingRow,WithValidation
{
    use Importable;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function Collection(Collection $rows)
    {
        foreach ($rows as $values)
        {
            $departmentNames = explode(',', $values['hr_department_name']);
            $parentCategory = Category::where('name', $values['parent_category'])->first();

            $category = Category::create([
                'code' => uniqueCode(7,'CT-','pms.categories','id'),
                'name' => $values['name'],
                'type' => $values['type'],
                'parent_id' => (isset($parentCategory->id) ? $parentCategory->id : 0),
                'created_at'=>date('Y-m-d h:i:s'),
            ]);

            if(isset($departmentNames[0])){
                foreach($departmentNames as $departmentName){
                    $department = HrDepartment::where(['hr_department_name' => trim($departmentName)])->first(['hr_department_id']);
                    if(isset($category->id) && isset($department->hr_department_id)){
                        CategoryDepartment::create([
                            'category_id' => $category->id,
                            'hr_department_id' => $department->hr_department_id,
                            'created_at' => date('Y-m-d h:i:s'),
                        ]);
                    }
                }
            }
        }
    }

    public function startRow(): int
    {
        return 2;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','max:255'],
            'hr_department_name' => ['required','string'],
            'type' => ['required','max:255'],
        ];
    }
}
