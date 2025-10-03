<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Post extends Model
{
 use HasFactory;

 //$fillable に入れたカラムだけ create() や update() でまとめて代入できる。
 // これを設定しないと、セキュリティ上の理由で一括代入ができない

    protected $fillable = [
        'user_name',
        'contents',
        'user_id',
    ];


// ユーザーとのリレーション
    public function user()
    {
        return $this->belongsTo(User::class);
    }



}
