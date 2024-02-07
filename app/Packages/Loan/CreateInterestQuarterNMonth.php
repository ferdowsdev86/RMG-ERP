<?php

namespace App\Packages\Loan;

use Illuminate\Support\Facades\Log;
use App\Models\PmsModels\Accounts\Loan;

class CreateInterestQuarterNMonth
{
    public function __invoke(array $data, \Closure $next)
    {
        // Quarterly
        foreach($data['data']['short_term_loan_interest']['quarterly'] as $item) {
            $x = $data['loan']->interests()->create($item);
            Log::debug(print_r($x->toArray(), true));
        }

        // Monthly
        // foreach($data['data']['short_term_loan_interest']['monthly'] as $item) {
        //     $data['loan']->stlInterests()->create($item);
        // }

        return $next($data);
    }
}
