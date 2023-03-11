@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
    <style type="text/css">
        .deliverableView{
            overflow-x: scroll;
        }
        .projectTable, .projectTable-tbody, .projectTable-tr {
            display:table;
            width: 2000px;
            table-layout:fixed;
        }
        .projectTable-thead {
            width: calc( 2000px)
        }
        .project-sub-Table, .project-sub-Table-tbody, .project-sub-Table-tr {
            display:table;
            width: 1640px;
            table-layout:fixed;
        }
        .project-task-Table, .project-task-Table-tbody, .project-task-Table-tr {
            display:table;
            width: 1100px;
            table-layout:fixed;
        }
        td, th {
            border-left: 1px solid #c1d7e3;
        }
        td:first-child, th:first-child{
            border-left: none;
        }
        #contextMenu .item {
            cursor: pointer;
            transition: 1s;
        }
        #contextMenu .item:hover{
            background: #fff5f4;
            transition: 1s;
        }
        .panel-body{
            max-height: 85vh;
            padding: 10px;
        }
        tbody {
            border: none;
        }
    </style>
    @include('yajra.css')
@endsection
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                    </li>
                    <li>
                        <a href="{{route('my_project.grid')}}">PMD</a>
                    </li>
                    <li class="active">{{__($title)}}</li>

                    <li class="top-nav-btn">
                        @include('my_project.backend.layouts.options', [
                            'project' => $task->subDeliverable->deliverable->project,
                            'btn' => 'sm'
                        ])

                        <a href="{{ url('pms/my-project/'.$task->subDeliverable->deliverable->project_id) }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Project Grid View"> <i class="las la-undo">{{ __('Back') }}</i></a>
                    </li>
                </ul>

            </div>

            <div class="page-content">
                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th>Project</th>
                                        <th>Phase</th>
                                        <th>Milstone</th>
                                        <th>Task</th>
                                        <th>Duration</th>
                                        <th>Assigned to</th>
                                        <th>Weightage (%)</th>
                                        <th>Budget</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ isset($task->subDeliverable->deliverable->project->name)?$task->subDeliverable->deliverable->project->name:'' }}</td>
                                        <td>{{ isset($task->subDeliverable->deliverable->name)?$task->subDeliverable->deliverable->name:'' }}</td>
                                        <td>{{ isset($task->subDeliverable->name)?$task->subDeliverable->name:'' }}</td>
                                        <td>{{ $task->name }}</td>
                                        <td>
                                            <strong>{{ date('M jS, Y', strtotime($task->initiate_time_line)) }}</strong> to <strong>{{ date('M jS, Y', strtotime($task->end_time_line)) }}</strong>
                                        </td>
                                        <td>{{ isset($task->user->name)?$task->user->name:'' }}</td>
                                        <td class="text-center">{{ $task->weightage }}</td>
                                        <td class="text-right">{{ isset($task->budget)?systemMoneyFormat($task->budget):'' }}</td>
                                        <td class="text-center">{{ ucwords($task->status) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <ul class="nav nav-tabs">
                              <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#attachments">
                                    <h5 class="text-dark mb-0"><i class="las la-paperclip"></i>&nbsp;&nbsp;Attachments</h5>
                                </a>
                              </li>
                            </ul>

                            <div class="tab-content">
                              <div class="tab-pane active" id="attachments">
                                  <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info p-3">
                                            @include('yajra.datatable')
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="upload">
      <div class="modal-dialog modal-lg">
        <div class="modal-content modal-lg">

          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title text-dark"><i class="la la-upload"></i>&nbsp;&nbsp;Upload Attachment</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>

          <!-- Modal body -->
          <div class="modal-body">
            <form action="{{ route('my_project.tasks.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="project_task_id" value="{{ $task->id }}">
                <div class="form-group">
                    <label for="title"><strong>Title:</strong></label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Write a Title..." class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="description"><strong>Description:</strong></label>
                    <textarea name="description" placeholder="Write a Description..." class="form-control" rows="5">{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="attachment_file"><strong>Attachment:</strong></label>
                    <input type="file" name="attachment_file" id="attachment_file" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success"><i class="la la-upload"></i>&nbsp;Upload Attachement</button>
            </form>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal" id="edit-modal">
      <div class="modal-dialog modal-lg">
        <div class="modal-content modal-lg">

          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title text-dark"><i class="la la-edit"></i>&nbsp;&nbsp;Edit Attachment</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>

          <!-- Modal body -->
          <div class="modal-body">
            
          </div>

          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          </div>

        </div>
      </div>
    </div>
@endsection
@section('page-script')
    @include('yajra.js')
    <script type="text/javascript">
        $(document).ready(function() {
            var closed = "{{ $closed }}";
            if(closed == 0){
                $('.dt-buttons').append('<a class="btn btn-success" data-toggle="modal" data-target="#upload"><i class="la la-upload"></i>&nbsp;&nbsp;Upload Attachment</a>');
            }
        });

        function editAttachement(element) {
            var modal = $('#edit-modal');
            modal.find('.modal-body').html('<h5 class="text-center text-dark">Please wait...</h5>');
            $.ajax({
                url: "{{ url('pms/tasks') }}/"+element.attr('data-attachment-id')+"/edit",
                type: 'GET',
                data: {},
            })
            .done(function(response) {
                modal.find('.modal-body').html(response);
                modal.modal('toggle');
            });
        }
    </script>
@endsection
