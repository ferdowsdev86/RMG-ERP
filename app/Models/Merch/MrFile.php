<?php

namespace App\Models\Merch;
use DB;

use Illuminate\Database\Eloquent\Model;

class MrFile extends Model
{
	protected $table = 'mr_file';
	protected $primaryKey = 'id';
    protected $fillable = ['subject_id', 'subject_type', 'subject_type'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function files($values){
        $contract_file = DB::table('mr_file')
            ->where('subject_type',$values['subject_type'])
            ->where('subject_id',$values['subject_id'])
            ->get();

            $fileName= [];
            foreach($contract_file as $cfile){
                $file = explode("-",$cfile->file);
                $fileExtension = explode(".",$cfile->file);
                $fileData = [
                    'id' => $cfile->id,
                    'url' => $cfile->path ? $cfile->path . '/' . $cfile->file : $cfile->file,
                    'name' => end($file),
                    'extension' => end($fileExtension)
                ];
               
                $fileName[] = $fileData;
            }

            return $fileName;
    }
}
