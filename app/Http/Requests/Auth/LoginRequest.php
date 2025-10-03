<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'not_regex:/^\s*$/u'],
            'password' => ['required', 'string', 'min:6', 'not_regex:/^\s*$/u'],
        ];
    }
//not_regex:/^\s*$/u でスペースだけの入力を禁止↑
// min:6 でパスワードが6文字未満の場合に弾く↑


    public function messages(): array
    {
        return [
            // メールアドレス関連
            'email.required'  => 'メールアドレスを入力してください。',
            'email.email'     => '正しいメールアドレスの形式で入力してください。',
            'email.not_regex' => 'メールアドレスは空白だけではログインできません。',

            // パスワード関連
            'password.required'  => 'パスワードを入力してください。',
            'password.min'       => 'パスワードは6文字以上で入力してください。',
            'password.not_regex' => 'パスワードは空白だけではログインできません。',
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'メールアドレスまたはパスワードが正しくありません。',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::lower($this->input('email')).'|'.$this->ip();
    }
}
