<?php

namespace App\Imports\MyProject;

use App\User;
use App\Models\Hr\Department;
use App\Models\Hr\Unit;
use App\Models\MyProject\Deliverables;
use App\Models\MyProject\Holiday;
use App\Models\MyProject\Project;
use App\Models\MyProject\ProjectPage;
use App\Models\MyProject\ProjectTask;
use App\Models\MyProject\ProjectType;
use App\Models\MyProject\SubDeliverables;
use App\Models\MyProject\WeeklyStatus;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\Types\This;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ProjectImport implements ToCollection, WithStartRow, WithHeadingRow,WithValidation
{   
    use Importable;
        /**
        * @param array $row
        *
        * @return \Illuminate\Database\Eloquent\Model|null
        */
        public function collection(Collection $rows)
        {
            
        }

        public function startRow(): int
        {
            return 2;
        }

        public function rules(): array
        {
            // return [
            //     'deliverables' => ['required', 'string','max:255'],
            //     'deliverables_weight' => ['required','numeric','max:3'],
            //     'sub_deliverables' => ['required', 'string','max:255'],
            //     'sub_deliverables_weight' => ['required','numeric','max:3'],
            //     'lead_department' => ['required', 'string', 'max:255'],
            //     'task_details' => ['required', 'string'],
            //     'start_date' => ['required', 'string'],
            //     'end_date' => ['required', 'string'],
            //     'task_weight' => ['required', 'string'],
            //     'assign_to' => ['required', 'string'],
            // ];
        }
    }