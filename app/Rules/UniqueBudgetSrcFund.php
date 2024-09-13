<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;

class UniqueBudgetSrcFund implements Rule
{
    public function passes($attribute, $value)
    {
        $budgetSrcFunds = request()->input('budget.*.budget_src_fund');
        return count($budgetSrcFunds) === count(array_unique($budgetSrcFunds));
    }

    public function message()
    {
        return 'This Funding source is already selected.';
    }
}
