<?php

namespace App\Packages\Loan;

use Carbon\Carbon;
use App\Exceptions\ShortTermLoanException;

class CalcShortTermLoan
{
    private $_interest_rates;

    private $_daily_interest_rate = 0;

    private $_principal_amount;

    private $_draw_date;

    private $_draw_day;
    private $_draw_month;

    private $_draw_year;

    private $_maturity_date;

    private $_maturity_day;
    private $_maturity_month;
    private $_maturity_year;
    private $_method_actual;

    private $quarter_months = [ 3, 6, 9, 12, 3, 6, 9, 12, 3, 6, 9, 12 ];

    private $months = [ 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3, 4, 5, 6 ];

    private $_days_in_quarter = [];
    private $_days_in_month = [];

    private $_daysInAQuarter = 90;
    private $_daysInAMonth = 30;

    private $_quarter_end_dates = [];
    private $_month_end_dates = [];

    public function __invoke(array $data, \Closure $next)
    {
        $this->_setVariables($data);

        $this->_generateQuarterEndDate();
        $this->_generateMonthEndDate();

        $data['short_term_loan_interest'] = $this->_generateShortTermLoanRow();
        $data['daily_interest_rate'] = $this->_daily_interest_rate;
        return $next($data);
    }

    private function _generateShortTermLoanRow()
    {
        $startDate = $this->_draw_date;
        
        for($i = 0; $i <= count($this->_quarter_end_dates) - 1; $i++) {
            $this->_days_in_quarter[$i] = $startDate->diffInDays($this->_quarter_end_dates[$i]);
            $startDate = Carbon::parse($this->_quarter_end_dates[$i]);
        }

        $startDate = $this->_draw_date;
        for($i = 0; $i <= count($this->_month_end_dates) - 1; $i++) {
            $this->_days_in_month[$i] = $startDate->diffInDays($this->_month_end_dates[$i]);
            $startDate = Carbon::parse($this->_month_end_dates[$i]);
        }

        $row = [];

        $this->_daily_interest_rate = number_format(($this->_principal_amount * ($this->_interest_rates / 100)) / 360, 2, '.', '');

        $row['quarterly'] = [];
        for($i = 0; $i <= count($this->_quarter_end_dates) - 1; $i++) {
            $row['quarterly'][$i] = [
                'installment_at' => $this->_quarter_end_dates[$i],
                'installment_no' => $i + 1,
                'num_of_days' => $this->_days_in_quarter[$i],
                'interest_amount' => number_format($this->_daily_interest_rate * $this->_days_in_quarter[$i], 2, '.', ''),
                'cycle' => 'quarterly',
                'remarks' => '',
                'status' => 1
            ];
        }

        $row['monthly'] = [];
        for($i = 0; $i <= count($this->_month_end_dates) - 1; $i++) {
            $row['monthly'][$i] = [
                'installment_at' => $this->_month_end_dates[$i],
                'installment_no' => $i + 1,
                'num_of_days' => $this->_days_in_month[$i],
                'interest_amount' => number_format($this->_daily_interest_rate * $this->_days_in_month[$i], 2, '.', ''),
                'cycle' => 'monthly',
                'remarks' => '',
                'status' => 1
            ];
        }
        
        return $row;
    }

    private function _generateQuarterEndDate()
    {
        $year = $this->_draw_year;
        $quarterQuantity = ceil($this->_method_actual / $this->_daysInAQuarter);

        // cheek draw month matches any quarter month
        $quarterStartAtKey = array_search($this->_draw_month, $this->quarter_months);
        // dd($this->_draw_month, $this->quarter_months);
        // dd($this->_draw_month, $this->quarter_months, $quarterStartAtKey);
        // if ($quarterStartAtKey === false) throw new \App\Exceptions\UserDisplayableException("Something went wrong while calculating quarter dates");
        
        if (!$quarterStartAtKey) {
            foreach ($this->quarter_months as $key => $qtrMonth) {
                if ($qtrMonth > $this->_draw_month) {
                    $quarterStartAtKey = $key;
                    break;
                }
            }
        }

        for ($i = $quarterStartAtKey; $i <= count($this->quarter_months) - 1; $i++) {
            $month = $this->quarter_months[$i];
            if ($i == 4) $year++;
            if ($i == 8) $year++;
            $date = Carbon::createFromDate($year, $month, 1)->lastOfMonth();
            if ($date->gte($this->_draw_date) && $date->lte($this->_maturity_date)) {
                $this->_quarter_end_dates[] = $date->format('Y-m-d');
            }
        }
        
        $quarter_month_count = count($this->_quarter_end_dates);
        if ($this->_quarter_end_dates[$quarter_month_count - 1] != $this->_maturity_date) {
            $this->_quarter_end_dates[] = $this->_maturity_date;
        }
        // dd($this->_quarter_end_dates);
        // dd($quarterStartAtKey,count($this->quarter_months),$this->quarter_months);
        
        // // generate available quarter end date
        // for($i = 0; $i <= 11; $i++) {
        //     if (count($this->_quarter_end_dates) == $quarterQuantity) break;

        //     $month = $this->quarter_months[$i];
        //     if ($i == 4) $year++;
        //     if ($i == 8) $year++;
        //     $date = Carbon::createFromDate($year, $month, 1)->lastOfMonth();
        //     if ($date->gte($this->_draw_date)) {
        //         $this->_quarter_end_dates[] = $date->format('Y-m-d');
        //     }
        // }

        // $lastKey = count($this->_quarter_end_dates) - 1;

        // $diffInDays = Carbon::parse($this->_quarter_end_dates[$lastKey])->diffInDays($this->_maturity_date);
        // if ($diffInDays != 0) {
        //     $this->_quarter_end_dates[$lastKey] = $this->_maturity_date;

        //     $this->_days_in_quarter[$lastKey] = $diffInDays;
        // };

        // dd($this->_quarter_end_dates, $this->_days_in_quarter);
    }

    private function _generateMonthEndDate()
    {
        $year = $this->_draw_year;
        $monthQuantity = ceil($this->_method_actual / $this->_daysInAMonth);
        // generate available quarter end date
        for($i = 0; $i <= 29; $i++) {
            if (count($this->_month_end_dates) == $monthQuantity) break;

            $month = $this->months[$i];
            if ($i == 12) $year++;
            if ($i == 24) $year++;
            $date = Carbon::createFromDate($year, $month, 1)->lastOfMonth();
            if ($date->gte($this->_draw_date)) {
                $this->_month_end_dates[] = $date->format('Y-m-d');
            }
        }

        $lastKey = count($this->_month_end_dates) - 1;

        $diffInDays = Carbon::parse($this->_month_end_dates[$lastKey])->diffInDays($this->_maturity_date);
        if ($diffInDays != 0) {
            $this->_month_end_dates[$lastKey] = $this->_maturity_date;

            $this->_days_in_month[$lastKey] = $diffInDays;
        };
    }

    private function _setVariables(array $data)
    {
        $this->_interest_rates = floatval($data['interest_rate']);
        $this->_principal_amount = floatval($data['principal']);
        $this->_draw_date = Carbon::parse($data['draw_date']);
        $this->_draw_day = intval(Carbon::parse($data['draw_date'])->format('d'));
        $this->_draw_month = intval(Carbon::parse($data['draw_date'])->format('m'));
        $this->_draw_year = intval(Carbon::parse($data['draw_date'])->format('Y'));
        $this->_maturity_date = Carbon::parse($data['maturity_date'])->format('Y-m-d');
        $this->_maturity_day = intval(Carbon::parse($data['maturity_date'])->format('d'));
        $this->_maturity_month = intval(Carbon::parse($data['maturity_date'])->format('m'));
        $this->_maturity_year = intval(Carbon::parse($data['maturity_date'])->format('Y'));
        $this->_method_actual = Carbon::parse($data['draw_date'])->diffInDays(Carbon::parse($data['maturity_date']));
    }
}