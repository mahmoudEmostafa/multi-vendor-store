<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidCategoryName implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $forbiddenNames = ['test', 'admin', 'trash', 'dummy','laravel','php','javascript','html','css','sql','database','server','api','backend','frontend'];
        if(is_string ($value) && in_array(strtolower($value), $forbiddenNames)) {
            $fail('The :attribute field contains a forbidden value.');
        }
    }
}
