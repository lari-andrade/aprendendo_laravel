<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pessoa extends Model
{
    use HasFactory;

    protected $table = 'pessoa';
    protected $fillable = ['nome', 'email', 'cpf', 'data_nascimento'];
    protected $appends = ['idade'];
    protected $with = ['telefones'];
    public function getIdadeAttribute(){
        return Carbon::parse($this->data_nascimento)->age;
    }
    public function telefones(){
        return $this->hasMany(Telefone::class, 'pessoa_id', 'id');
    }
}
