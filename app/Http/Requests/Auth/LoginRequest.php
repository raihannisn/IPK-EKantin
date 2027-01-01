<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * The resolved rate limiting throttle key.
     */
    protected ?string $throttleKey = null;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->has('login')) {
            return [
                'login' => ['required', 'string'],
                'password' => ['required', 'string'],
            ];
        }

        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $field = $this->errorField();
        $identifier = trim((string) $this->input($field));
        $credentialKey = $this->credentialKey($identifier);
        $credentialValue = $credentialKey === 'email' ? Str::lower($identifier) : $identifier;

        if (! Auth::attempt([$credentialKey => $credentialValue, 'password' => $this->string('password')->toString()], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                $field => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        // Tolak login jika akun sedang dinonaktifkan oleh Admin
        if (! Auth::user()->is_active) {
            Auth::logout();

            throw ValidationException::withMessages([
                $field => 'Akun Anda sedang dinonaktifkan. Hubungi Admin.',
            ]);
        }
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            $this->errorField() => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        if ($this->throttleKey !== null) {
            return $this->throttleKey;
        }

        $field = $this->errorField();
        $identifier = trim((string) $this->input($field));
        $credentialKey = $this->credentialKey($identifier);
        $normalized = $credentialKey === 'email' ? Str::lower($identifier) : $identifier;

        $user = $normalized !== ''
            ? Auth::getProvider()->retrieveByCredentials([$credentialKey => $normalized])
            : null;

        return $this->throttleKey = $user
            ? 'user:'.$user->getAuthIdentifier().'|'.$this->ip()
            : Str::transliterate(Str::lower($identifier).'|'.$this->ip());
    }

    protected function errorField(): string
    {
        return $this->has('login') ? 'login' : 'email';
    }

    protected function credentialKey(string $identifier): string
    {
        return filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    }
}