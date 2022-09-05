

@extends('hr.layout')
@section('title', 'Operation')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
				<li>
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="#"> Human Resource </a>
				</li> 
				<li>
					<a href="#"> Setup </a>
				</li>
				<li class="active"> Machine </li>
			</ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <div class="row">
            <div class="col-sm-4">

                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Machine</h6>
                    </div>
                    <div class="panel-body">
                        <form class="form-horizontal" role="form" method="post" action="{{ url('hr/setup/machine')}}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="machine_name" name="machine_name" placeholder="Enter Machine Name" class="form-control"  autocomplete="off" required/>
                                    <label for="machine_name" > Machine Name </label>
                                  <div class="msg" style="color: red"></div>
                                </div>
                              </div>
                            </div>
                            <div class="form-group has-required has-float-label select-search-group">

                                {{ Form::select('opr_id[]', $operations, null, ['id'=>'opr_id','class'=> 'form-control', 'required','multiple'=>'multiple']) }}
                                <label for="opr_id"> Operations  </label>
                            </div>
                            

                            <div class="form-group">
                                <button class="btn btn-outline-success" type="submit">
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="panel panel-info">
                    <div class="panel-body table-responsive"  style="margin-bottom: 5px;">
                        <table id="global-datatable" style="width:100%" class="table table-bordered  table-hover">
                            <thead>
                                <tr>
                                    <th>Sl.</th>
                                    <th>Machine Name</th>
                                    <th>Operations</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                              @php $i=0; @endphp
                                @foreach($machines as $machine)
                                  <tr id="row-{{ $machine->id }}">
                                    <td>{{ ++$i }}</td>
                                    <td id="machine-{{ $machine->id }}">{{ $machine->name }}</td>
                                    <td id="machine-{{ $machine->id }}">{{ $machine->name }}</td>

                                    <td width="20%">
                                        <div class="btn-group">
                                            <a type="button" class='btn btn-sm btn-primary text-white machine-update' title="Update" data-machine="{{ $machine->name }}" data-id="{{ $machine->id }}"  id="machine-click-{{ $machine->id }}"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            
                                        </div>
                                    </td>
                                  </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    <div class="popover bs-popover-left content-section-popover popover-left" id="content-section-popover" role="tooltip" id="popover" x-placement="left" style="display:none;position:absolute;z-index:1; width: 100%;">
                        <div class="arrow" style="top: 37px;"></div>
                        <h3 class="popover-header"><span id="popover-header"></span>  <i class="fa fa-close popover-close"></i></h3>
                        <div class="popover-body">
                            <br>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="machine_name_edit" name="machine_name" placeholder="Enter Machine Name" class="form-control"  autocomplete="off" required/>
                                <label for="machine_name" > Machine Name </label>
                              <div class="msg" style="color: red"></div>
                            </div>
                            <div class="form-group has-float-label has-required select-search-group">
                              {{ Form::select('opr_id_edit[]', $operations, null, ['id'=>'operation_edit','class'=> 'form-control', 'required','multiple'=>'multiple']) }}
                              <label for="operation_edit">Operation</label>
                            </div>
                            <input type="hidden" id="machine_id" value="">
                        </div>
                        <div class="popover-footer">

                            <button type="button" class="btn btn-outline-success btn-sm sample-change-btn" data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i class="fa fa-save"></i> Update</button>
                            <button type="button" class="btn btn-outline-danger btn-sm sample-close-btn" data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i class="fa fa-close"></i> Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@push('js')

<script type="text/javascript">
$(document).ready(function(){

  ///Data TAble Color
  $('#dataTables').DataTable({
      responsive: true,
      dom: "<'row'<'col-sm-6'l><'col-sm-6'f>>tp",
  });

  ///Is Buyer name sample type exists
  $("#sample_name").keyup(function(){

        var msg = $("#msg");
        var bid = $("#bid").val();

        // Action Element list
        $.ajax({
            url : "{{ url('merch/setup/sampletypecheck') }}",
            type: 'get',
            data: {keyword : $(this).val(),b_id: bid},
            success: function(data)
            {
                if(data==1){
                     msg.html("This Sample Type Already exists");
                     $("#sample_name").val("");
                }
               else{ msg.html("");}

            },
            error: function()
            {
                alert('failed...');
            }
        });

  });
  ///
});



$('body').on('click', '.RemoveBtn_bu', function(){
    $(this).parent().parent().remove();
});
$(document).on("click", ".machine-update", function(e) {

  var top = e.pageY-165;
  var left = e.pageX-1000;
  var id = $(this).data('id');

  var name = $("#machine-click-"+id).attr('data-machine');
  var buyerid = $("#machine-click-"+id).attr('data-buyerid');

  $("#popover-header").html(name);
  $("#machine_name_edit").val(name);
  $("#machine_id").val(id);

  $('#operation_edit').val(buyerid).trigger('change');

  // Show context menu
  $("#content-section-popover").toggle(100).css({
     top: top + "px",
     left: left + "px"
  });

  return false;
});
$(document).on("click", ".popover-close, .sample-close-btn", function(e) {
    $(".content-section-popover").hide();
});

$(document).on("click", ".sample-change-btn", function(e) {
    $('.app-loader').show();
    var sample_id = $("#sampleid").val();
    $.ajax({
      url : "{{ url('merch/setup/sampletypeupdate-ajax') }}",
      type: 'post',
      headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
      },
      data: {
        sample_id: $("#sampleid").val(),
        sample_name: $("#edit_sample").val(),
        b_id: $("#buyerEdit").val()
      },
      success: function(data)
      {
        $('.app-loader').hide();
        $.notify(data.msg, data.type);
        if(data.type === 'success'){
          $("#sample-buyer-"+sample_id).html(data.buyer_name);
          $("#sample-name-"+sample_id).html($("#edit_sample").val());
          $("#sample-click-"+sample_id).attr('data-simple', $("#sample").val());
          $("#sample-click-"+sample_id).attr('data-buyerid', $("#buyerEdit").val());

          setTimeout(function() {
            $("#row-"+sample_id).addClass('highlight');
            $(".content-section-popover").hide();
          }, 200);
        }
      },
      error: function(reject)
      {
         $.notify(reject, 'error');
      }
  });
});

</script>
@endpush
@endsection