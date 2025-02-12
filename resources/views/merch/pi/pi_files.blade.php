<div class="panel panel-info">
	<div class="panel-body" style="min-height: 60px;overflow-y: auto;">
		@if(!in_array($pi->status, [1,3,6]) || auth()->user()->hasRole("Super Admin") || auth()->user()->hasRole("Developer") || ($pi->status == 3 && $pi->create_status == 2))
		<form id="multi-file-upload-ajax" method="POST"  action="javascript:void(0)" accept-charset="utf-8" enctype="multipart/form-data">
			@csrf

			<div class="form-group file-zone ">

				<label> Pi Upload </label>
				<input type="file" name="files[]" id="files" multiple="multiple" data-validation="mime size"
					data-validation-allowing="docx, doc, pdf, jpg, png, jpeg"
					data-validation-max-size="1M"
					data-validation-error-msg-size="You can not upload file larger than 1MB"
					data-validation-error-msg-mime="You can only upload docx, doc, pdf, jpeg, jpg or png type file">
				<span id="upload_error" class="red"
					style="display: none; font-size: 14px;">You
					can only upload <strong>docx, doc, pdf, jpeg, jpg or png</strong> type file(
					<1 MB).</span>
				<input type="hidden" name="pi_id" id="pi_id" value="{{ $id }}">
			</div>
			<table class="table table-borderless " style="margin-bottom:0 !important;">
				
				<tbody>
					<tr>
						@foreach ($fileName as $key => $fName)
						@php
							$ext = $fName['extension'];
							switch ($ext) {
								case 'pdf':
								$fileClass = 'fa fa-file-pdf-o text-danger fa-2x';
									break;
									case 'xlsx':
								$fileClass =  'fa fa-file-excel-o text-success fa-2x';
									break;
									case 'csv':
								$fileClass =  'fa fa-file-excel-o text-success fa-2x';
									break;
									
								default:
								$fileClass =  'fa fa-file-image-o fa-2x';
								}
						@endphp
						
						<td class="">
							<a href="{{ asset($fName['url']) }}" target="blank" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{{$fName['name']}}">
								<i class="{{$fileClass}}"></i>
							</a>
							<a style="vertical-align:17px !important; border:1px solid red; border-radius:25px !important; background: red !important; color:#fff !important" type="button" onclick="deleteFile({{$fName['id']}}, {{ $id }})"  class="fa fa-times">
							</a>
						</td>
						  
						@endforeach
					</tr>
				</tbody>
			</table>
			<hr>
			<div class="submit-invoice invoice-save-btn pull-right">
	            <button type="submit" class="btn btn-outline-success"> <i class="fa fa-save"></i> Save</button> 
	        </div>
	    </form>
	    @else
	    <h5 class="text-danger">PI has already been sent, file cannot be changed for it.</h5>
	    <br>
	    <hr>
	    <table class="table table-borderless " style="margin-bottom:0 !important;">
			<tbody>
				<tr>
					@foreach ($fileName as $key => $fName)
					@php
						$ext = $fName['extension'];
						switch ($ext) {
							case 'pdf':
							$fileClass = 'fa fa-file-pdf-o text-danger fa-2x';
								break;
								case 'xlsx':
							$fileClass =  'fa fa-file-excel-o text-success fa-2x';
								break;
								case 'csv':
							$fileClass =  'fa fa-file-excel-o text-success fa-2x';
								break;
								
							default:
							$fileClass =  'fa fa-file-image-o fa-2x';
							}
					@endphp
					
					<td class="">
						<a href="{{ asset($fName['url']) }}" target="blank" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{{$fName['name']}}">
							<i class="{{$fileClass}}"></i>
						</a>
					</td>
					  
					@endforeach
				</tr>
			</tbody>
		</table>
	    @endif
	</div>
</div>