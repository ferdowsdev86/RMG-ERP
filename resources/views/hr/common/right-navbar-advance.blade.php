<!----
   | Include instruction
   | Pass variable either you want to keep that filtering or not
   |
   | Example: include('common.right-navbar', ['filter_status' => 0 ])
   | 
   | Unit : filter_unit
   | Location : filter_location
   | 
----->


@push('css')
  <style>
    .navbar-modal-adv{width: 450px !important; box-shadow: -2px 0px 6px 1px; }
    .custom-control-label {line-height: 18px;}
    .group-checkbox{margin-top: 5px; margin-left: 5px;}
    .fixed-head{position: fixed; padding-bottom: 5px; width: 100%; background: #fff; z-index: 11; box-shadow: 0px 0px 4px #ccc;}
    .navbar-modal-adv .modal-content .modal-footer { position: fixed; width: 100%; bottom: 0; overflow: hidden; background: #fff; z-index: 5;}
  </style>
@endpush
<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg navbar-modal-adv" role="document" >
    <div class="modal-content">
      <div class="modal-header fixed-head">
        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
          <i class="las la-chevron-left"></i>
        </a>
        <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> &nbsp; </h5>
        {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button> --}}
      </div>
      <form id="filterForm">
        <div class="modal-body" style="margin-top: 45px;">
          <div class="modal-content-result" id="content-result">
            
            <div class="filter-section">

              <!--- yeild extra options in the top -->
              @yield('right-nav-top')


              <!--- check unit is passed or not --->
              @if(!isset($filter_unit))
              <div class="form-group mb-2">
                <label for="" class="m-0 fwb">Unit <input type='checkbox' id="unit" class="unit-group group-checkbox bg-primary" checked onclick="checkAllGroup(this)" /></label>
                <hr class="mt-2">
                <div class="row">
                  @foreach(unit_by_id()->chunk(2) as $unitList)
                    <div class="col pr-0">
                      @foreach($unitList as $unit)
                      <div class="custom-control custom-checkbox custom-checkbox-color-check ">
                        <input type="checkbox" name="unit[]" class="custom-control-input bg-primary unit" value="{{ $unit['hr_unit_id'] }}" id="unit-{{ $unit['hr_unit_id'] }}" checked>
                        <label class="custom-control-label" for="unit-{{ $unit['hr_unit_id'] }}"> {{ $unit['hr_unit_short_name'] }}</label>
                      </div>
                      @endforeach
                    </div>
                  @endforeach
                </div>
              </div>
              @endif
              <!--- end unit filter -->

              <!--- check location is passed or not --->
              @if(!isset($filter_location))
              <div class="form-group mb-2">
                <label for="" class="m-0 fwb">Location <input type='checkbox' id="location" class="location-group group-checkbox bg-primary" checked onclick="checkAllGroup(this)" /></label>
                <hr class="mt-2">
                <div class="row">
                  @foreach(location_by_id()->chunk(3) as $locationList)
                    <div class="col pr-0">
                      @foreach($locationList as $location)
                      <div class="custom-control custom-checkbox custom-checkbox-color-check location-group">
                        <input type="checkbox" name="location[]" class="custom-control-input bg-primary location" value="{{ $location['hr_location_id'] }}" id="location-{{ $location['hr_location_id'] }}" checked>
                        <label class="custom-control-label" for="location-{{ $location['hr_location_id'] }}"> {{ $location['hr_location_short_name'] }}</label>
                      </div>
                      @endforeach
                    </div>
                  @endforeach
                </div>
              </div>

              @endif
              <!-- end filter location -->

              <hr class="mt-2">
              <div class="form-group has-float-label select-search-group">
                <select name="area" class="form-control capitalize select-search" id="area">
                    <option selected="" value="">Choose Area...</option>
                    @foreach(area_by_id() as $key => $area)
                    <option value="{{ $key }}">{{ $area['hr_area_name'] }}</option>
                    @endforeach
                </select>
                <label for="area">Area</label>
              </div>
              <hr class="mt-2">
              <div class="form-group has-float-label select-search-group">
                <select name="department" class="form-control capitalize select-search" id="department">
                    <option selected="" value="">Choose Department...</option>
                    @foreach(department_by_id() as $key => $department)
                    <option value="{{ $key }}">{{ $department['hr_department_name'] }}</option>
                    @endforeach
                </select>
                <label for="department">Department</label>
              </div>
              <hr class="mt-2">
              <div class="form-group has-float-label select-search-group">
                <select name="section" class="form-control capitalize select-search " id="section">
                    <option selected="" value="">Choose Section...</option>
                    @foreach(section_by_id() as $key => $section)
                    <option value="{{ $key }}">{{ $section['hr_section_name'] }}</option>
                    @endforeach
                </select>
                <label for="section">Section</label>
              </div>
              <hr class="mt-2">
              <div class="form-group has-float-label select-search-group">
                <select name="subSection" class="form-control capitalize select-search" id="subSection">
                    <option selected="" value="">Choose Sub Section...</option>
                    @foreach(subSection_by_id() as $key => $subSection)
                    <option value="{{ $key }}">{{ $subSection['hr_subsec_name'] }}</option>
                    @endforeach
                </select>
                <label for="subSection">Sub Section</label>
              </div>
              <hr class="mt-2">
              <div class="form-group has-float-label select-search-group">
                <select name="floor_id" class="form-control capitalize select-search" id="floor_id" >
                    <option selected="" value="">Choose Floor...</option>
                    @foreach(floor_by_id() as $key => $floor)
                    <option value="{{ $key }}">{{ $floor['hr_floor_name'] }}</option>
                    @endforeach
                </select>
                <label for="floor_id">Floor</label>
              </div>
              <hr class="mt-2">
              <div class="form-group has-float-label select-search-group">
                <select name="line_id" class="form-control capitalize select-search" id="line_id" >
                    <option selected="" value="">Choose Line...</option>
                    @foreach(line_by_id() as $key => $line)
                    <option value="{{ $key }}">{{ $line['hr_line_name'] }}</option>
                    @endforeach
                </select>
                <label for="line_id">Line</label>
              </div>
              <hr class="mt-2">
              <div class="form-group has-float-label select-search-group">
                <select name="designation" class="form-control capitalize select-search" id="designation" >
                    <option selected="" value="">Choose Designation...</option>
                    @foreach(designation_by_id() as $key => $designation)
                    <option value="{{ $key }}">{{ $designation['hr_designation_name'] }}</option>
                    @endforeach
                </select>
                <label for="designation">Designation</label>
              </div>

              <!--- check otnonot is passed or not --->
              @if(!isset($filter_otnonot))
              <hr class="mt-2">
              <div class="form-group has-float-label select-search-group">
                <select name="otnonot" class="form-control capitalize select-search" id="otnonot" >
                    <option selected="" value="">Choose...</option>
                    <option value="0">Non-OT</option>
                    <option value="1">OT</option>
                </select>
                <label for="otnonot">OT/Non-OT</label>
              </div>
              @endif
              <!-- end ot/nonot filter -->


              <!--- check status is passed or not --->
              @if(!isset($filter_status))
              <hr class="mt-2">
              
              <div class="form-group mb-2">
                <label for="" class="m-0 fwb"><h5>Employee Status </h5></label>
                <hr class="mt-2">
                <div class="row">
                  <div class="col pr-0">
                    <div class="custom-control custom-checkbox custom-checkbox-color-check ">
                      <input type="checkbox" name="emp_status[]" class="custom-control-input bg-primary sta" value="1" id="sta-1" checked >
                      <label class="custom-control-label" for="sta-1">Active</label>
                    </div>
                    
                    <div class="custom-control custom-checkbox custom-checkbox-color-check ">
                      <input type="checkbox" name="emp_status[]" class="custom-control-input bg-primary sta" value="6" id="sta-6" >
                      <label class="custom-control-label" for="sta-6">Maternity</label>
                    </div>
                  </div>
                  <div class="col pr-0">
                    <div class="custom-control custom-checkbox custom-checkbox-color-check ">
                      <input type="checkbox" name="emp_status[]" class="custom-control-input bg-primary sta" value="5" id="sta-5" >
                      <label class="custom-control-label" for="sta-5">Left</label>
                    </div>
                    <div class="custom-control custom-checkbox custom-checkbox-color-check ">
                      <input type="checkbox" name="emp_status[]" class="custom-control-input bg-primary sta" value="2" id="sta-2" >
                      <label class="custom-control-label" for="sta-2">Resign</label>
                    </div>
                    <div class="custom-control custom-checkbox custom-checkbox-color-check ">
                      <input type="checkbox" name="emp_status[]" class="custom-control-input bg-primary sta" value="3" id="sta-3" >
                      <label class="custom-control-label" for="sta-3">Terminate</label>
                    </div>
                  </div>
                  
                </div>
              </div>
              @endif
              <!-- end status section -->


              @yield('right-nav')
              
              <hr class="mt-2">
              {{-- <div class="form-group">

                <button class="btn btn-primary nextBtn btn-lg pull-right filterBtnSubmit" type="button" ><i class="fa fa-filter"></i> Filter</button>
              </div> --}}

            </div>
            
          </div>
        </div>
        <div class="modal-footer">
          <div class="form-group">

            <button class="btn btn-primary nextBtn btn-lg pull-right filterBtnSubmit" type="button" ><i class="fa fa-filter"></i> Filter</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@push('js')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script src="{{ asset('assets/js/advance-filter.js')}}"></script>
<script type="text/javascript">
  let section = @json(section_by_id());
  let subSection = @json(subSection_by_id());
  let department = @json(department_by_id());
  $(document).on('click', '.filterBtnSubmit', function(e) {
    e.preventDefault();
    advFilter();
  });
  function advFilter(){
    var data = $("#filterForm").serialize() + '&' + $("#formReport").serialize();
    // check require fields
    var curMeInputs = $("#filterForm").find("input[type='text'],input[type='email'],input[type='password'],input[type='url'],input[type='date'],input[type='checkbox'],input[type='radio'],textarea,select"),
    isValid = true;
    jQuery(".form-group").removeClass("has-error");
    for (var i = 0; i < curMeInputs.length; i++) {
       if (!curMeInputs[i].validity.valid) {
          isValid = false;
          jQuery(curMeInputs[i]).closest(".form-group").addClass("has-error");
       }
    }

    var curMeInputs = $("#formReport").find("input[type='text'],input[type='email'],input[type='password'],input[type='url'],input[type='date'],input[type='checkbox'],input[type='radio'],textarea,select");
    jQuery(".form-group").removeClass("has-error");
    for (var i = 0; i < curMeInputs.length; i++) {
       if (!curMeInputs[i].validity.valid) {
          isValid = false;
          jQuery(curMeInputs[i]).closest(".form-group").addClass("has-error");
       }
    }
    // console.log(isValid);
    if(isValid === true){
      $(".prev_btn").click();
      $("#result-data").html(loaderContent);
      $("#single-employee-search").hide();
      var format = $('input[name="report_format"]').val();
      $('html, body').animate({
          scrollTop: $("#result-data").offset().top
      }, 2000);
      var formAction = $("#formReport").attr("action"), formType = $("#formReport").attr("method");
      
      $.ajax({
          type: formType,
          url: formAction,
          data: data, // serializes the form's elements.
          success: function(response)
          {
            // console.log(response);
            if(response !== 'error'){
              $("#result-data").html(response);
            }else{
              $("#result-data").html('');
            }
            if(format == 0 && response !== 'error'){
              $("#single-employee-search").show();
              $('.list_view').addClass('active').attr('disabled', true);
              $('.grid_view').removeClass('active').attr('disabled', false);
            }else{
              $("#single-employee-search").hide();
              $('.grid_view').addClass('active').attr('disabled', true);
              $('.list_view').removeClass('active').attr('disabled', false);
            }
          },
          error: function (reject) {
              console.log(reject);
          }
      });
    }else{
      $.notify('Some field are required!', 'error');
    }
  }
</script>
@endpush
