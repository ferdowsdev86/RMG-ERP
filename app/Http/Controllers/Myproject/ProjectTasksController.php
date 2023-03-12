<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\MyProject\ProjectTask;
use \App\Models\MyProject\ProjectTaskAttachment;
use \App\User;
use DB, DataTables;

class ProjectTasksController extends Controller
{
    public function headerColumns($closed)
    {
        $array = array(
            ['SL', 'SL', 'text-center'],
            ['title', 'title'],
            ['description', 'description'],
            ['attachments', 'attachments'],
            ['uploader', 'uploader'],
        );

        if(!$closed){
            array_push($array, ['actions', 'actions', 'text-center']);
        }

        return $array;
    }

    public function show($task_id)
    {
        try{
            $task = ProjectTask::with([
                'subDeliverable.deliverable.project',
                'user',
            ])->findOrFail($task_id);

            $closed = ($task->subDeliverable->deliverable->project->is_paused == 1 || $task->subDeliverable->deliverable->project->is_closed != 0 ? true : ( $task->subDeliverable->deliverable->is_closed == 1 ? true : false));

            if (request()->ajax()) {
                $attachments = ProjectTaskAttachment::with([
                    'uploader'
                ])->where('project_task_id', $task->id);

                return DataTables::of($attachments)
                    ->addIndexColumn()
                    ->addColumn('attachments', function ($attachment) {
                        $fileInfo = json_decode($attachment->attachment_info, true);
                        return '<h5 class="text-primary">
                                    <a href="'.url($attachment->attachment).'" target="_blank">'.$fileInfo['name'].'</a>
                                </h5>
                                <ul class="pl-3">
                                    <li>Type: <strong>'.$fileInfo['type'].'</strong></li>
                                    <li>Size: <strong>'.formatBytes($fileInfo['size']).'</strong></li>
                                </ul>';
                    })
                    ->addColumn('uploader', function ($attachment) {
                        return $attachment->uploader->name.'<br><small>'.date('l M jS Y g:i a', strtotime($attachment->created_at)).'</small>';
                    })
                    ->filterColumn('uploader', function ($query, $keyword) {
                        return $query->whereHas('uploader', function ($query) use ($keyword) {
                            $query->where('name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('uploader', function ($query, $order) {
                        return pleaseSortMe($query, $order, User::select('users.name')
                            ->whereColumn('users.id', 'project_task_attachments.created_by')
                            ->take(1)
                        );
                    })
                    ->addColumn('actions', function ($attachment) use($closed) {
                        if(!$closed){
                            return '<a class="btn btn-success" onclick="editAttachement($(this))" data-attachment-id="'.$attachment->id.'">
                                        <i class="la la-edit"></i>
                                    </a>
                                    <a class="btn btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('my_project.tasks.destroy', $attachment->id).'">
                                        <i class="la la-trash"></i>
                                    </a>';
                        }
                    })
                    ->rawColumns(['attachments', 'uploader', 'actions'])
                    ->toJson();
            }

            return view('my_project.backend.pages.tasks.index', [
                'title' => 'Project Task :: '.$task->name,
                'task' => $task,
                'closed' => $closed,
                'headerColumns' => $this->headerColumns($closed),
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function store(Request $request, ProjectTaskAttachment $attachment)
    {
        $request->validate([
            'project_task_id' => 'required',
            'title' => 'required',
            'attachment_file' => 'required|max:10000'
        ]);

        DB::beginTransaction();
        try{
            $fileInfo = $this->fileInfo($request->file('attachment_file'));
            $attachment->fill($request->all());
            $attachment->attachment = $this->fileUpload($request->file('attachment_file'),'upload/project/tasks/attachments');
            $attachment->attachment_info = json_encode($fileInfo);
            $attachment->save();
            
            DB::commit();
            return $this->backWithSuccess("Task Attachment uploaded successfully");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function edit($attachment_id)
    {
        try{
            $data = [
                'attachment' => ProjectTaskAttachment::findOrFail($attachment_id),
            ];
            return view('my_project.backend.pages.tasks.edit', $data);
        }catch (\Throwable $th){
            return '';
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
        ]);

        if($request->hasFile('attachment_file')){
            $request->validate([
                'attachment_file' => 'required|max:10000'
            ]);
        }

        DB::beginTransaction();
        try{
            $attachment = ProjectTaskAttachment::findOrFail($id);
            $attachment->fill($request->all());
            $attachment->save();

            if($request->hasFile('attachment_file')){
                unlink(public_path($attachment->attachment));

                $fileInfo = $this->fileInfo($request->file('attachment_file'));
                $attachment->attachment = $this->fileUpload($request->file('attachment_file'),'upload/project/tasks/attachments');
                $attachment->attachment_info = json_encode($fileInfo);
                $attachment->save();
            }
            
            DB::commit();
            return $this->backWithSuccess("Task Attachment updated successfully");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            $attachment = ProjectTaskAttachment::findOrFail($id);
            unlink(public_path($attachment->attachment));
            $attachment->delete();
            
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Task Attachment has been deleted successfully."
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
