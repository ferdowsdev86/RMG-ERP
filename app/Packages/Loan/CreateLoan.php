<?php

namespace App\Packages\Loan;

use App\Models\PmsModels\Accounts\Loan;

class CreateLoan
{
    public function __invoke(array $data, \Closure $next)
    {
        $_data = $data;
        unset($_data['attachments']);
        unset($_data['short_term_loan_interest']);
        $loan = Loan::create($_data);

        return $next(['data' => $data, 'loan' => $loan]);
    }
}