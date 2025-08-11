<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Module;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        "Note",
        'Type',
        'module_id',
        'module_nom',
        'eleve_id',
    ];

    public function note(){
        return $this -> belongsTo(Module::class);
    }

}
