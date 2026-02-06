<?php
declare(strict_types=1);

namespace App\Rules;

use App\Libraries\DisposableDomainList;
use Cache;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

use function in_array;
use function is_string;

class TempEmail implements ValidationRule
{
    protected $blacklistedDomains;

    public function __construct()
    {
        $seconds = 60 * 60 * 24; // 24 hours

        $this->blacklistedDomains = (array) Cache::rememberForever('TempEmailBlackList', function () {
            $disposableDomainList = new DisposableDomainList;

            return $disposableDomainList->getBlacklistedDomains();
        });
    }

    /**
     * Run the validation rule.
     *
     * @param  Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! str_contains($value, '@')) {
            $fail('The :attribute must be a valid email address.');

            return;
        }

        $emailDomain = substr(strrchr($value, '@'), 1);
        if (in_array($emailDomain, $this->blacklistedDomains, true)) {
            $fail('The :attribute domain is not allowed.');
        }
    }
}
