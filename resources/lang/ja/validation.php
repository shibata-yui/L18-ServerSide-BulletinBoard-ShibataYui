<?php
return [
    'required'   => ':attribute を入力してください。',
    'string'     => ':attribute は文字列で入力してください。',
    'email'      => '正しいメールアドレスを入力してください。',
    'unique'     => 'この :attribute は既に登録されています。',
    'min'        => [
        'string' => ':attribute は :min 文字以上で入力してください。',
    ],
    'confirmed'  => ':attribute が確認用と一致しません。',
    'not_regex'  => ':attribute は空白だけでは入力できません。',

    // カスタム属性名
    'attributes' => [
        'name'     => 'ユーザー名',
        'email'    => 'メールアドレス',
        'password' => 'パスワード',
    ],
];
