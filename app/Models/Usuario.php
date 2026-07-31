<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
  
    protected $fillable =[
        "nome",
        "email",
        "telefone"
    ];



     public function eventos()
    {
        return $this->belongsToMany(Evento::class);
    }

    public function inscricoes()
    {
        return $this->hasMany(Inscricao::class);
    }
}
