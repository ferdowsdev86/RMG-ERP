<?php

namespace App\Repository\Hr;

use App\Models\Employee;
use App\Models\Hr\Leave;
use App\Models\Hr\Shift;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;

class AttendanceRepository 
{
	protected $employeeRepository;

	protected $shiftRepository;

	public function __construct(EmployeeRepository $employeeRepository, ShiftRepository $shiftRepository)
	{
		$this->shiftRepository = $shiftRepository;
		$this->employeeRepository = $employeeRepository;
	}

	public function getSummary($request)
	{
		dd($request);
	}


}