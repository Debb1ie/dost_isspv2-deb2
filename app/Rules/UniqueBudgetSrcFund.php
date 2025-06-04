<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;

class UniqueBudgetSrcFund implements Rule
{
    public function passes($attribute, $value, $validator)
    {
        $budgetSrcFunds = request()->input('budget.*.budget_src_fund');
        $duplicates = array_count_values($budgetSrcFunds);

        // Check if the current value has duplicates
        if (isset($duplicates[$value]) && $duplicates[$value] > 1) {
            // Get the last index of the current value
            $lastIndex = $this->array_last_index_of($budgetSrcFunds, $value);
            // Add error for the last index directly to the validator
            $validator->errors()->add("budget.$lastIndex.budget_src_fund", 'This source of fund is already selected.');
            return false; // Return false as validation fails
        }
        return true; // Validation passes if no duplicates found
    }

    public function message()
    {
        return 'This source of fund is already selected.';
    }

    private function array_last_index_of(array $array, $value)
    {
        $index = -1;
        foreach ($array as $key => $val) {
            if ($val === $value) {
                $index = $key;
            }
        }
        return $index;
    }
}
