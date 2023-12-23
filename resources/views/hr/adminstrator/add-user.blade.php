@extends('hr.layout')
@section('title', 'Add User')
@push('css')
	<style type="text/css">
		#team_data_table .select2-container{width:100% !important;}
	</style>

@endpush
@section('main-content')
  <div class="breadcrumbs ace-save-state" id="breadcrumbs">
      <ul class="breadcrumb">
          <li>
             <a href="/"><i class="ace-icon fa fa-home home-icon"></i>Human Resource</a>
          </li>
          <li>
              <a href="#">Administrator</a>
          </li>
          <li>
              <a href="#">User</a>
          </li>
          <li class="active">Create</li>
          <li class="top-nav-btn">
              <a class="pull-right btn btn-primary bn-sm" href="{{url('hr/adminstrator/users')}}"><i class="fa fa-list"></i> User List</a>
          </li>
      </ul><!-- /.breadcrumb -->
  </div>
  @include('inc/message')
   <div class="panel">
      <div class="panel-body">
         <form class="needs-validation" novalidate method="post" action="{{url('hr/adminstrator/user/store')}}">
            @csrf
            <div class="row">
               <div class="col-md-12">
                  <div class="row">
                     <div class="col-sm-3">
                        <div class="user-details-block" >
                            <div class="user-profile text-center mt-0">
                                <img id="avatar" class="avatar-130 img-fluid" src="{{ asset('assets/images/user/09.jpg') }} " onerror="this.onerror=null;this.src='{{ asset("assets/images/user/09.jpg") }}';">
                            </div>
                            <div class="text-center mt-3">
                             <h4><b id="emp-name">-------------</b></h4>
                             <p class="mb-0" id="designation">
                                --------------------------</p>
                             <p class="mb-0" >
                                Oracle ID: <span id="oracle_id" class="text-success">-------------</span>
                             </p>
                             <p class="mb-0" >
                                Associate ID: <span id="associate_id_emp" class="text-success">-------------</span>
                             </p>
                             <p  class="mb-0">Department: <span id="department" class="text-success">--------------------</span> </p>

                            </div>
                        </div>
                    </div>
                     <div class="col-sm-3 mt-5">
                        <div class="form-group has-float-label select-search-group">
                           {{ Form::select('associate_id', [], null, ['placeholder'=>'Select Associate ID', 'id'=>'associate_id', 'class'=> 'associates form-control']) }}
                           <label  for="associate_id"> Associate's ID </label>
                           <div class="invalid-feedback">
                              Please select associate id!
                           </div>
                        </div>
                        <div class="form-group has-float-label">
                           <label  for="name"> Name<span class="text-danger">*</span> </label>
                           <input type="text" id="name" name="name" placeholder="Enter name" class="form-control"  value="{{ old('name') }}" required>
                           <div class="invalid-feedback">
                              Please enter name!
                           </div>
                        </div>
                        <div class="form-group has-float-label">
                           <label  for="associate_id"> Email<span class="text-danger">*</span></label>
                           <input type="text" id="email" name="email" placeholder="Email Address"  value="{{ old('email') }}" class="form-control" required />
                           <div class="invalid-feedback">
                              Please enter email address!
                           </div>
                        </div>
                        <div class="form-group has-float-label select-search-group">
                           {!! Form::select('role[]', $roles, old('role'), ['class' => 'form-control user_role', 'required' => 'required', 'multiple']) !!}
                           <label  for="role"> Role<span class="text-danger">*</span> </label>
                           <div class="invalid-feedback pt-40">
                              Please select a role!
                           </div>
                        </div>
                        <div class="form-group">
                           <span class="text-muted">Default password for user is </span><strong class="text-success">123456</strong >

                        </div>
                     </div>
                      <div class="col-sm-3 mt-5">
                          <div class="form-group has-float-label select-search-group">
                              {!! Form::select('departments[]', $departments, old('departments'), ['class' => 'form-control department', 'id' => 'departments', 'multiple']) !!}
                              <label  for="department"> Departments</label>
                              <div class="invalid-feedback pt-40">
                                  Please select a Departments!
                              </div>
                          </div>
                          <div class="form-group has-float-label select-search-group">
                              {!! Form::select('sections[]', $departments, old('sections'), ['class' => 'form-control sections', 'id' => 'sections', 'multiple']) !!}
                              <label  for="sections"> Sections</label>
                              <div class="invalid-feedback pt-40">
                                  Please select a Sections!
                              </div>
                          </div>
                          <div class="form-group has-float-label select-search-group">
                              {!! Form::select('warehouses[]', $warehouses, old('warehouses'), ['class' => 'form-control warehouses', 'multiple']) !!}
                              <label  for="warehouses"> Warehouses</label>
                              <div class="invalid-feedback pt-40">
                                  Please select a warehouses!
                              </div>
                          </div>
                          <div class="form-group has-float-label select-search-group">
                              {!! Form::select('cost_center', $cost_center, old('cost_center'), ['class' => 'form-control cost_center', 'placeholder' => 'Select Cost Center']) !!}
                              <label  for="cost_center"> Cost Center</label>
                              <div class="invalid-feedback pt-40">
                                  Please select a cost center!
                              </div>
                          </div>
                      </div>
                      <div class="col-sm-3 mt-5">
                        <div class="form-group has-float-label">
                            <label  for="iou_limit"> IOU Limit Amount (BDT)</label>
                            <input type="text" id="iou_limit" name="iou_limit"   value="{{ old('iou_limit') }}" class="form-control text-right" placeholder="0" min="0" />

                         </div>
                      </div>
                  </div>
               </div>
               <div class="col-md-12 pt-3">
                  <div class="row">
                     <div class="col-sm-2">


                        <div class="form-group ">
                           <label  for="roles" ><b>Unit Permission </b></label>
                           <br>
                           @foreach($units as $key => $unit)
                           <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                              <input class="custom-control-input bg-success unit_permissions" type="checkbox" value="{{ $unit->hr_unit_id }}" id="unit{{ $unit->hr_unit_id }}" name="unit_permissions[]" >
                              <label class="custom-control-label" for="unit{{ $unit->hr_unit_id }}">
                              {{ $unit->hr_unit_short_name }}
                              </label>
                           </div>
                           @endforeach
                        </div>
                     </div>
                     <div class="col-sm-2">
                        <div class="form-group ">
                           <label  for="roles" ><b>Location </b></label>
                           <br>
                           @foreach($locations as $key => $location)
                           <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                              <input class="custom-control-input bg-success location_permission" type="checkbox" value="{{ $location->hr_location_id }}" id="location{{ $location->hr_location_id }}" name="location_permission[]" >
                              <label class="custom-control-label" for="location{{ $location->hr_location_id }}">
                              {{ $location->hr_location_name }}
                              </label>
                           </div>
                           @endforeach
                        </div>

                     </div>
                     <div class="col-sm-3">
                         <div class="form-group px-0">
                           <div class="">
                              <label  for="roles" ><b>Buyer</b> </label>
                              <div class="custom-control custom-checkbox custom-checkbox-color-check">
                                 <input type="checkbox" class="custom-control-input bg-success" id="select_all" onchange="check_all()" >
                                 <label class="custom-control-label" for="select_all">Check All</label>
                              </div>
                           </div>
                           <div class="card card-body px-0 pt-0 mt-0" style="height: 260px;overflow:scroll;">
                              @foreach($buyers as $key => $buyer)
                              <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                 <input class="custom-control-input bg-success select_data" type="checkbox" onchange="on_check_all_item_checked_check_all()" type="checkbox" value="{{ $buyer->b_id }}" id="buyer{{ $buyer->b_id }}" value="{{ $buyer->b_id }}" id="buyer{{ $buyer->b_id }}" name="buyer_permissions[]" >
                                 <label class="custom-control-label" for="buyer{{ $buyer->b_id }}">
                                 {{ $buyer->b_name }}
                                 </label>
                              </div>
                              @endforeach
                           </div>
                        </div>
                     </div>

                     <div class="col-md-5">
                        <div class="form-group col-md-12 has-float-label select-search-group" data-select2-id="3">
                           <select name="team[]" id="team" multiple class="form-control capitalize select-search select2-hidden-accessible"
                           data-select2-id="team" tabindex="-1" aria-hidden="true">
                           <option value="">Select Please </option>
                           </select>
                           <label for="team">Team <span class="text-danger">*</span></label>
                       </div>
                       <div class="form-group col-md-12 px-0" data-select2-id="3">
                        <table class="table table-bordered" id="team_data_table">
                              <thead>
                                 <tr>
                                    <th>Team</th>
                                    <th>Team Lead</th>
                                 </tr>
                              </thead>
                              <tbody> </tbody>
                           </table>
                       </div>
                       <div class="form-group col-md-12 mt-5 text-right">
                           <button class="btn btn-primary btn-100" type="submit">Save</button>
                        </div>
                     </div>
                  </div>
               </div>

            </div>
         </form>
      </div>
   </div>
@push('js')
<script type="text/javascript">
let teams_data = [];
$(document).on('change', '#associate_id', function(){
   var url = '{{url("/")}}';
   if( $(this).val() != ''){
      $.ajax({
            url : "{{ url('hr/timeattendance/station_as_info') }}",
            type: 'json',
            method: 'get',
            data: {associate_id: $(this).val()},
            success: function(data)
            {
               $('#associate_id_emp').text(data['associate_id']);
               $('#oracle_id').text(data['as_oracle_code']);
               $('#name').val(data['as_name']);
               $('#emp-name').text(data['as_name']);
               $('#department').text(data['hr_department_name']);
               $('#designation').text(data['hr_designation_name']);

               $('#avatar').attr('src', url+data['as_pic']);
            },
            error: function()
            {
            }
      });
   }

});
$(document).on('change', '.user_role', function(){
   if($(this).val() === 'Super Admin')
   {
      $('.unit_permissions,.location_permission').prop('checked',true);
      $('#select_all').prop('checked',true);
   }else{
      $('.unit_permissions,.location_permission').prop('checked',false);
      $('#select_all').prop('checked',false);
   }
   check_all();
});

$(document).on('change', '#team', function(){

   const teams = $('#team').val();
   const data = teams_data.filter(function(value){
      return teams.includes(value.id);
   });
   team_data(data)
   // console.log(data);
});

function check_all() {
    if($('#select_all:checked').length == 1){
        $('.select_data').prop('checked',true);
    }else{
        $('.select_data').prop('checked',false);
    }
    getTeamData();
}

function on_check_all_item_checked_check_all(){
    var total = $('.select_data').length; //count total checkbox
    var total_checked =  $('.select_data:checked').length;//count total checked checkbox
    (total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
    getTeamData();
}


function getTeamData()
{
   {{-- let buyers = [];
   let teams = [];
   $('.select_data').each(function() {
      if($(this).is(':checked')){
         buyers.push($(this).val());
      }
   });
   if(buyers.length > 0)
   {
      teams_data = [];
      $.ajax({
         url : "{{ url('merch/setup/buyer_wise_team_list') }}",
         type: 'json',
         method: 'post',
         data: {buyers: buyers,_token:"{{ csrf_token() }}"},
         success: function(data)
         {
            let html = '<option>Select Please</option>';
            let team_html = '';
            $.each(data,function(key,value){
               html += `<option value="${key}">${value}</option>`;
               teams.push(key);
               teams_data.push({id:key,name:value});
            });
            $('#team').empty().html(html).trigger('change');
            (teams.length > 0) ? $('#team').val(teams).trigger('change') : $('#team').val(null).trigger('change');
            team_data(teams_data);
         }
      });
   }else{
      $('#team').empty().trigger('change');
      $('#team').val('').trigger('change');
   } --}}
}
function team_data(teams_data)
{
   let team_html = '';
   if (team_data.length > 0) {
      $.each(teams_data,function(key,value){
         team_html += `<tr id="row_${value.id}">
                     <td>${value.name} <input type="hidden" name="team_data[${key}][team_id]" value="${value.id}" /></td>
                     <td>
                        <select name="team_data[${key}][team_lead]" class="form-control">
                           <option value="">Select Please </option>
                           <option value="1">Yes</option>
                           <option value="2" selected>No</option>
                        </select>
                     </td>
                     </tr>`;
      });
      $('#team_data_table tbody').empty().html(team_html);
   }
}

    $("#departments").on("change", function (){
        let departments = $(this).val()
        $.get("{{ route('department-sections') }}", {'departments': departments}, function (response){
            let options = ''
            response.forEach(item => {
                options += `<option value="${item.hr_section_id}">${item.department.hr_department_name} - ${item.hr_section_name}</option>`
            })
            $("#sections").html(options)
        })
    })


</script>
@endpush
@endsection
