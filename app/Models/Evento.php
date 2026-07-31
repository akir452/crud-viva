<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $fillable =[
        'nome',
        'categoria',
        'descricao',
        'capacidade'
    ];


    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class);
    }

    public function inscricoes()
    {
        return $this->hasMany(Inscricao::class);
    }
}
