<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\Custom;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Hr\Area;
use App\Models\Hr\Benefits;
use App\Models\Hr\Department;
use App\Models\Hr\Floor;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\SalaryAudit;
use App\Models\Hr\SalaryAuditHistory;
use App\Models\Hr\SalaryIndividualAudit;
use App\Models\Hr\Section;
use App\Models\Hr\Subsection;
use App\Models\Hr\Unit;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\SalaryRepository;
use App\Services\Common\CommonService;
use App\Services\Finance\FinanceService;
use Auth, DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MonthlySalaryProcess extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'salary-process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monthly Salary Process - Provision and Real';

    /**
     * Create a new command instance.
     *
     * @return void
     */

     protected $salary;
    protected $employee;
    protected $commService;
    protected $financeService;
    public function __construct(SalaryRepository $salary, EmployeeRepository $employee, CommonService $commService, FinanceService $financeService){
        parent::__construct();
        ini_set('zlib.output_compression', 1);
        $this->salary = $salary;
        $this->employee = $employee;
        $this->commService = $commService;
        $this->financeService = $financeService;
    }

    // public function __construct()
    // {
    //     parent::__construct();
    // }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(){
        $year = date('Y');
        $month = date('m');        
        $units = HrMonthlySalary::groupBy('unit_id')->where('month', $month)->where('year', $year)->whereNotNull('unit_id')->pluck('unit_id');        
        $arr = [];
        for($i = 0; $i < count($units); $i++){
            $aduitHistory['month'] = $month; 
            $aduitHistory['year'] = $year;
            $aduitHistory['unit_id'] = $units[$i];
            $aduitHistory['year_month'] = $aduitHistory['year'].'-'.$aduitHistory['month'];
            $arr[] = $this->salary->makeHrSalaryProvisionJournal($aduitHistory);
        }
        return $arr;
    }
}
