<?php

namespace App\Packages\Loan;

use App\Exceptions\ShortTermLoanException;
use Illuminate\Http\Request;

class VerifiesInputForShortTermLoan
{
    public function __invoke(array $data, \Closure $next)
    {
        // dd(3);
        // if (!$request->has('principal') || $request->principal == 0) throw new ShortTermLoanException('Principal amount requried');
        // if (!$request->has('interest_rate') || $request->interest_rate == 0) throw new ShortTermLoanException('Interest rete requried');
        // if (!$request->has('draw_date')) throw new ShortTermLoanException('Draw date requried');
        // if (!$request->has('maturity_date')) throw new ShortTermLoanException('Maturity date requried');
        if (!isset($data['principal']) || intval($data['principal']) == 0) throw new ShortTermLoanException('Principal amount requried');
        if (!isset($data['interest_rate']) || intval($data['interest_rate']) == 0) throw new ShortTermLoanException('Interest rete requried');
        if (!isset($data['draw_date'])) throw new ShortTermLoanException('Draw date required');
        if (!isset($data['maturity_date'])) throw new ShortTermLoanException('Maturity date required');

        return $next($data);
    }
}
