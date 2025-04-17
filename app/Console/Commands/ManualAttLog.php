<?php

namespace App\Console\Commands;

use App\Notifications\Merch\NotifyWithEmail;
use App\User;
use Illuminate\Console\Command;
use DB;

class ManualAttLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:manual-log';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manual Attendance modify logs';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $date = date('Y-m-d', strtotime('-1 days'));

        $getAtt = DB::table('activity_log')
            ->select('subject_type', 'causer_id', 'created_at', 
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(properties, \'$.attributes.as_id\')) as as_id'),
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(properties, \'$.attributes.in_date\')) as in_date'),
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(properties, \'$.attributes.in_time\')) as new_in_time'),
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(properties, \'$.attributes.out_time\')) as new_out_time'),
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(properties, \'$.old.in_time\')) as old_in_time'),
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(properties, \'$.old.out_time\')) as old_out_time')
            )
            ->whereDate('created_at', $date)
            ->where(function ($query) {
                $query->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(activity_log.properties, \'$.attributes.in_time\')) != JSON_UNQUOTE(JSON_EXTRACT(activity_log.properties, \'$.old.in_time\'))')
                      ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(activity_log.properties, \'$.attributes.out_time\')) != JSON_UNQUOTE(JSON_EXTRACT(activity_log.properties, \'$.old.out_time\'))');
            })
            ->whereIn('subject_type', ['App\Models\Hr\AttMBM'])
            ->where('log_name', 'attendance')
            ->where('description', 'updated')
            ->get();

        if ($getAtt->isNotEmpty()) {
            $userIds = $getAtt->pluck('causer_id')->unique();
            $asIds = $getAtt->pluck('as_id')->unique();
            $users = DB::table('users')
                ->select('id', 'name', 'associate_id')
                ->whereIn('id', $userIds)
                ->get()
                ->keyBy('id');
            $getEmp = DB::table('hr_as_basic_info')
                ->select('as_id', 'associate_id', 'as_name', 'as_department_id', 'as_designation_id', 'as_unit_id')
                ->whereIn('as_id', $asIds)
                ->get()
                ->keyBy('as_id');
            $record = [];
            $unitWiseAtt = collect($getAtt)->groupBy('subject_type', true);
            $getUnit = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $getDepartment = DB::table('hr_department')->pluck('hr_department_name', 'hr_department_id');
            // dd($unitWiseAtt);
            foreach ($unitWiseAtt as $key => $uAtt) {
                $parts = explode('\\', $key);
                $unitKey = end($parts);
                $mail["subject"] = "Manual Attendance Change Log-". $date;
                $body = 'This is to inform you that, here are the details of the attendance manual change list:';
                $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
                $body .= '<thead><tr>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Unit</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Employee Name</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Department</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Employee Id</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Att Date</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Previous Intime</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Updated Intime</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Previous Outtime</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Updated Outtime</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Updated At</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Updated By</th>';
                $body .= '</tr></thead><tbody>';
                $unitAtt = [];
                foreach ($uAtt as $key => $att) {
                    $emp = $getEmp[$att->as_id];
                    $unitName = $getUnit[$emp->as_unit_id]??null;
                    $depName = $getDepartment[$emp->as_department_id]??null;
                    $oldInTime = $att->old_in_time != 'null'?date('H:i:s', strtotime($att->old_in_time)):'-';
                    $newInTime = $att->new_in_time != 'null'?date('H:i:s', strtotime($att->new_in_time)):'-';
                    $oldOutTime = $att->old_out_time != 'null'?date('H:i:s', strtotime($att->old_out_time)):'-';
                    $newOutTime = $att->new_out_time != 'null'?date('H:i:s', strtotime($att->new_out_time)):'-';
                    $body .= '<tr>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$unitName.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$emp->as_name.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$depName.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$emp->associate_id.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$att->in_date.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$oldInTime.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$newInTime.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$oldOutTime.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$newOutTime.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$att->created_at.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$users[$att->causer_id]->name."<br>".$users[$att->causer_id]->associate_id.'</td>';
                    $body .= '</tr>';
                    $unitAtt[] = [
                        'unit_name' => $unitName,
                        'emp_name' => $emp->as_name,
                        'department' => $depName,
                        'associate_id' => $emp->associate_id,
                        'att_date' => $att->in_date,
                        'pre_intime' => $att->old_in_time,
                        'update_intime' => $att->new_in_time,
                        'pre_outtime' => $att->old_out_time,
                        'update_outtime' => $att->new_out_time,
                        'created_at' => $att->created_at,
                        'created_by' => $users[$att->causer_id]->name.'-'.$users[$att->causer_id]->associate_id,
                    ];
                }
                $body .= '</tbody></table>';

                $mail['body'] = $body;
                $mail['data']['body'] = $unitAtt;
                $mail['data']['head'] = [
                    'Unit', 'Employee Name', 'Department', 'Employee Id', 'Att Date', 'Previous Intime', 'Updated Intime', 'Previous Outtime', 'Updated Outtime', 'Updated At', 'Updated By'
                ];
                $mail['attach_file_path'] = $unitKey.'-attendance-modify-list('.date('y-m-d').').xlsx';
                
                $userList = ['shohrab.hossain@mbmdhaka.com', 'hrd.mamun@mbmdhaka.com','ali.zinnah@mbm.group'];
                // $userList = ['ali.zinnah@mbm.group'];
                $users = User::whereIn('email',$userList)->get();
                foreach ($users as $user) {
                    $user->notify(
                        (new NotifyWithEmail($mail))->delay(
                            now()->addSeconds(2)
                        )
                    );
                }
                $record[$unitKey] = $mail;
            }
        }
    }
}
