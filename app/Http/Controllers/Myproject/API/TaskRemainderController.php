<?php

namespace App\Http\Controllers\Myproject\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hr\Department;
use App\Models\Hr\Unit;
use App\Models\MyProject\Deliverables;
use App\Models\MyProject\Holiday;
use App\Models\MyProject\ProjectObjective;
use App\Models\MyProject\Project;
use App\Models\MyProject\ProjectPage;
use App\Models\MyProject\ProjectTask;
use App\Models\MyProject\ProjectType;
use App\Models\MyProject\SubDeliverables;
use App\Models\MyProject\SubDeliverableUser;
use App\Models\MyProject\ProjectGoal;
use App\Models\MyProject\WeeklyStatus;
use App\Models\MyProject\Dependency;
use App\User;
use Carbon\CarbonImmutable;
use View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class TaskRemainderController extends Controller
{

   public function pushNotification()
   {
      $nextEndDate=date('Y-m-d', strtotime('+5 days'));

      $tasks = ProjectTask::whereHas('subDeliverable.deliverable.project', function($query){
         return $query->where('status','approved');
      })
      ->whereIn('status',['processing','pending'])
      ->where('end_time_line', '>=', date('Y-m-d'))
      ->where('end_time_line', '<=', $nextEndDate)
      ->get();


      try {

        if(isset($tasks[0])){

            foreach($tasks as $task){

                $message = '<span class="notification-links" data-src="'.route('my_project.task.view', $task->id).'" data-title="Project Task Remainder">Your Task: '.$task->name. ',is due '.date('M jS', strtotime($task->end_time_line)).'. Would you like to hand it in?</span>';

                CreateOrUpdateNotification('',$task->user_id,$message,'unread','','');
            }
        }
        
        return response()->json([
            'message' => 'Notification send successfully',
            'tasks' => $tasks,
        ], 200);

      }catch (\Throwable $th){
         return response()->json([
           'message' => $th->getMessage()
        ], 500);
      }
   }


   public function store(Request $request)
   {

   }

   public function show($id)
   {

   }


   public function update(Request $request, $id)
   {

   }

   public function destroy($id)
   {

   }
}
