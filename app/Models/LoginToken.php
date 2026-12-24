<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginToken extends Model
{
    protected $table = 'login_tokens';

    protected $primaryKey = 'ID_Login_Token';

    protected $fillable = ['Tipe', 'Pengguna_ID', 'Token_Hash', 'Kedaluwarsa_Pada'];

    protected function casts(): array
    {
        return ['Kedaluwarsa_Pada' => 'datetime'];
    }
}
