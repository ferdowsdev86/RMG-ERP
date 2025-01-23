<?php

namespace App\Http\Controllers\Commercial;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(){
        $data['permission'] = [
            'monthly_received_paid' => auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management') || auth()->user()->canany(['Current Month Received Vs Paid']),
            'monthly_receivable_payable' => auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management') || auth()->user()->canany(['Monthly Receivable Vs Payable']),
            'monthly_receivable_as_per_plan' => auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management') || auth()->user()->canany(['Monthly Receivable As Per Plan']),
            'six_month_received_paid' => auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management') || auth()->user()->canany(['Six Month Received Vs Paid']),
            'shipment_date_failed' => auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management') || auth()->user()->canany(['Shipment Date Failed']),
            'payment_overdue' => auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management') || auth()->user()->canany(['Payment Overdue']),
            'action_perform' => auth()->user()->employee->hr_department_id == 53 || auth()->user()->hasRole('Super Admin') ||  auth()->user()->hasRole('Top Management')  ? true : false
        ];
    	return view('commercial.dashboard',compact('data'));
    }
}
