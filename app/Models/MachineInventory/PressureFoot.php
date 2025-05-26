<?php
namespace App\Models\MachineInventory;
use Illuminate\Database\Eloquent\Model;

class PressureFoot extends Model
{
    protected $table = 'mbm_ie.pressure_foots';
    protected $primaryKey = 'id';
    protected $fillable = ['name','created_by','updated_by'];
     protected $dates = [
        'created_at', 'updated_at'
    ];


}