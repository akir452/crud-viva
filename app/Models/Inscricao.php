<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscricao extends Model
{
    protected $fillable =[
        'usuario_id',
        'evento_id'
    ];

       public function usuario()
       {
        return $this->belongsTo(Usuario::class);
       }

        public function evento(){
         return $this->belongsTo(Evento::class);
        }

}
