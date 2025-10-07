<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
        'name' => [
            'required',
            'string',
            'max:255',
            'not_regex:/^\s*$/u', // 空白だけを禁止
        ],
        'email' => [
            'required',
            'string',
            'lowercase',
            'email',
            'max:255',
            'unique:users',
            'not_regex:/^\s*$/u',
        ],
        'password' => [
            'required',
            'string',
            'min:6',          // 6文字以上
            'confirmed',      // 確認用と一致
            'not_regex:/^\s*$/u',
        ],
    ], [
        // ユーザー名
        'name.required'   => 'ユーザー名を入力してください。',
        'name.not_regex'  => 'ユーザー名は空白だけでは登録できません。',

        // メールアドレス
        'email.required'  => 'メールアドレスを入力してください。',
        'email.email'     => '正しいメールアドレスの形式で入力してください。',
        'email.unique'    => 'このメールアドレスは既に登録されています。',
        'email.not_regex' => 'メールアドレスは空白だけでは登録できません。',

        // パスワード
        'password.required'   => 'パスワードを入力してください。',
        'password.min'        => 'パスワードは6文字以上で入力してください。',
        'password.confirmed'  => '確認用パスワードが一致しません。',
        'password.not_regex'  => 'パスワードは空白だけでは登録できません。',
    ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // 新規登録後は自動ログインせず、ログイン画面へリダイレクト。
        // Auth::login($user);

        return redirect()->route('login')->with('success', '登録が完了しました。ログインしてください。');
    }
}
