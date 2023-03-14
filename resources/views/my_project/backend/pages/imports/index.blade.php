@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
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
                        'project' => $project,
                        'btn' => 'sm'
                    ])
				</li>
			</ul>
		</div>
		<div class="page-content">
			<div class="">
				<div class="row">
					<div class="col-md-8 offset-md-2">
						@can(['project-manage-file-manage','project-manage-file-upload'])
						<div class="panel panel-info">
							<div class="panel-body">
								<form id="brandForm" enctype="multipart/form-data" action="{{route('my_project.project.import.store')}}" method="POST">
									@csrf
									<div class="row">
										<div class="col-md-12">
											<p class="font-weight-bold">
												<label for="code">Select File for Upload:</label> <code>Expected file is .xls , .xslx</code> <span class="text-danger"></span>
											</p> 
											<div class="input-group input-group-md mb-3">
												<input type="file" name="project_file" id="project_file" required="required" aria-label="Large" aria-describedby="inputGroup-sizing-sm" class="form-control rounded">
											</div>
											<input type="hidden" name="project_id" value="{{$project->id}}">
										</div> 
										<div class="col-md-8">
											<a href="{{ url('pms/project-import/'.$project->id.'/export') }}" class="text-primary"><i class="las la-download"></i>Click Here To Download Existing Project Data</a>
										</div>
										<div class="col-md-4">
											<button type="submit" class="btn btn-sm btn-success text-white" style="float: right;"><i class="las la-cloud-upload-alt">Upload Xls File</i></button>
										</div>
									</div>
								</form>
							</div> 
						</div>
						@endcan
					</div>

				</div>
			</div>
		</div>
	</div>
</div>

@endsection
@section('page-script')
@endsection