<?php
namespace App\Models\MachineInventory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    protected $table = 'mbm_ie.folders';
    protected $primaryKey = 'id';
    protected $fillable = ['name','created_by','updated_by'];
     protected $dates = [
        'created_at', 'updated_at'
    ];


}