@extends('hr.layout')
@section('title', 'Generate ID card')
@section('main-content')
@push('css')
<style type="text/css">
	@media only screen and (max-width: 771px) {
		
		.id_info{margin-bottom: 10px;}
		.id_card_table{padding-left: 22px; padding-right: 22px;}
	}
</style>
@endpush
<div class="main-content">
	<div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                
                <li class="active">ID CARD</li>
            </ul><!-- /.breadcrumb --> 
        </div>

        <div class="panel">
        	<div class="panel-body">
               	{{ Form::open(['url'=>'', 'class'=>'row', 'id'=>'IdCard']) }}
					
               		<div class="col-sm-2"></div>
					<div class="col-sm-8 id_card_table" style="height: 500px; overflow: auto;"> 
	                    <table id="AssociateTable" class="table header-fixed1 table-compact table-bordered col-sm-12">
	                        <thead>
	                            <tr>
	                                <th class="sticky-th"><input type="checkbox" id="checkAll"/></th>
	                                <th class="sticky-th">Associate ID</th>
	                                <th class="sticky-th">Name</th>
	                                <th class="sticky-th">Unit</th>
	                                <th class="sticky-th">Location</th>
	                            </tr>
	                            <tr>
	                                <th class="sticky-th" colspan="5" id="user_filter" style="top: 40px;"></th>
	                            </tr>
	                        </thead>
	                        <tbody id="associateList">
								@foreach($data as $employee)
								<tr>
									<td><input name="associate_id[]" type="checkbox" class="associate-select" value="{{$employee->associate_id}}"></td>
									<td>{{ $employee->associate_id }}</td>
									<td>{{ $employee->as_name }}</td>
									<td>{{ $employee->hr_unit_short_name }}</td>
									<td>{{ $employee->hr_location_short_name }}</td>
								</tr>
								@endforeach
	                        </tbody>
	                    </table>
	                    <br>
						<div class="btn-group">
                            <button class="btn btn-primary " type="submit">
                                 Generate
                            </button> 
                        </div>
					</div>
					<div class="col-sm-2"></div>
				{{ Form::close() }}
			</div>
        </div>

        <div class="panel">
        	<div class="panel-body">
        			
        		<div id="printBtn" style="display:inline-block;"></div>
        		<div class="main-content" >
        			<hr>
	        		<div  id="idCardPrint" style="overflow-y: auto; height:500px;width: 900px;margin: auto; "></div>
        		</div>
        		
			</div>
		</div>
	</div>
</div> 
@push('js')         
<script type="text/javascript">
$(document).ready(function(){

    $('body').on('click','.ck',function(){
    	  $('#idCardPrint').removeAttr('hidden');	
    	  $('html, body').animate({
          scrollTop: $('#idCardPrint').offset().top
          }, 700);
    });
	//check - uncheck
	$('#checkAll').click(function(){
	   var checked =$(this).prop('checked');
	   $('input:checkbox').prop('checked', checked);
	});  
	$('body').on('click', 'input:checkbox', function() {
	   if(!this.checked) {
	       $('#checkAll').prop('checked', false);
	   }
	   else {
	       var numChecked = $('input:checkbox:checked:not(#checkAll)').length;
	       var numTotal = $('input:checkbox:not(#checkAll)').length;
	       if(numTotal == numChecked) {
	           $('#checkAll').prop('checked', true);
	       }
	   }
	});


	//submit 
	var IdCard = $("#IdCard");
	var idCardPrint = $("#idCardPrint");
	var printBtn = $("#printBtn");
	IdCard.on('submit', function(e){
		e.preventDefault();
		$('.app-loader').show();
    	var formdata = new FormData($(this)[0]);
    	idCardPrint.html('<center><table class"col-sm-12"><thead><th><h4>Please Wait...</th></h4></thead></table></center>');

		$.ajax({
			url  : '{{ url("id-card-access-search") }}',
			type : $(this).attr('method'),
			dataType : 'json',
	        processData: false,
	        contentType: false,
			data : formdata,
			success:function(data)
			{
				// console.log(data);
				printBtn.html(data.printbutton);
				idCardPrint.html(data.idcard).removeAttr('hidden'); 
				$('.app-loader').hide();
				$('html, body').animate({
                    scrollTop: $(idCardPrint).offset().top
                }, 2000);
			},
			error:function()
			{
				$('.app-loader').hide();
				console.log('faild')
			}
		});
	});
});

$(document).on('click', '.issue-type', function(event) {
	if($(this).val() === 'doj'){
		$("#disburse_date").attr('disabled', true);
	}else{
		$("#disburse_date").attr('disabled', false);
	}
});

</script>
@endpush
@endsection