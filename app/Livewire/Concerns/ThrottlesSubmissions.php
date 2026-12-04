<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

trait ThrottlesSubmissions
{
    /**
     * Anti-spam pour les formulaires publics : $max envois par minute et par IP.
     * L'erreur est affichée sous le champ $field.
     */
    protected function throttleSubmission(string $action, string $field, int $max = 5): void
    {
        $key = 'frontend-submit:'.$action.':'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, $max)) {
            throw ValidationException::withMessages([
                $field => 'Trop de tentatives. Réessayez dans '.RateLimiter::availableIn($key).' secondes.',
            ]);
        }

        RateLimiter::hit($key, 60);
    }
}
