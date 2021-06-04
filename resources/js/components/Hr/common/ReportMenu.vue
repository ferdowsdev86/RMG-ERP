<template>
    <div>
        <div class="row">       
            <div style="width: 10%; float: left; margin-left: 15px; margin-top: 2px;">
              <div id="result-section-btn">
                <button type="button" class="btn btn-sm btn-primary hidden-print" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"><i class="las la-print"></i> </button>
              </div>
            </div>
            <div class="text-center" style="width: 47%; float: left">
              
            </div>
            <div style="width: 40%; float: left">
              <div class="row">
                <div class="col-3 p-0">
                    <div class="form-group has-float-label has-required ">
                      <input type="month" class="report_date form-control month-report" id="yearMonth" name="year_month" placeholder=" Month-Year" required="required" value="" max="" autocomplete="off">
                      <label for="yearMonth">Month</label>
                    </div>
                </div>
                <div class="col-4 pr-0">
                  <div class="format">
                    
                    <div class="form-group has-float-label select-search-group mb-0">
                        <label for="reportGroupHead">Report Format</label>
                    </div>
                  </div>
                </div>
                <div class="col-5 pl-0">
                  <div class="text-right">
                    <a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                      <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>
                    <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter" @click="advFilter()">
                      <i class="fa fa-filter"></i>
                    </a>
                    <a class="btn view grid_view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Summary Report View" id="1">
                      <i class="las la-th-large"></i>
                    </a>
                    <a class="btn view list_view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Details Report View" id="0">
                      <i class="las la-list-ul"></i>
                    </a>
                    
                  </div>
                </div>
              </div>
            </div>
        </div>
        <div class="modal right fade" id="right_modal_navbar" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
            <div class="modal-dialog modal-lg navbar-modal" role="document" >
                <div class="modal-content">
                  <div class="modal-header">
                    <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                      <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> &nbsp; </h5>
                  
                </div>
                <div class="modal-body">
                  <div class="modal-content-result" id="content-result">
                    <form id="filterForm">
                      <div class="filter-section">
                        <slot name="right-nav-top"></slot>
                        <div class="form-group mb-2">
                          <label for="" class="m-0 fwb"><h5>Unit <input type='checkbox' id="unit" class="unit-group group-checkbox bg-primary" checked @click='checkAll("unit")' /></h5></label>
                          <hr class="mt-2">
                          <div class="row">
                            <div class="col pr-0" v-for="unitlist in this.data.unitList">
                                <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="(unit, index) in unitlist">
                                  <input type="checkbox" name="unit[]" class="custom-control-input bg-primary unit" value="" :id="'unit-'+index" checked>
                                  <label class="custom-control-label" :for="'unit-'+index"> {{ unit.hr_unit_short_name }}</label>
                                </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group mb-2">
                          <label for="" class="m-0 fwb"><h5>Location <input type='checkbox' id="location" class="unit-group group-checkbox bg-primary" checked @click='checkAll("location")' /></h5></label>
                          <hr class="mt-2">
                          <div class="row">
                            <div class="col pr-0" v-for="locationList in this.data.locationList">
                                <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="(location, index) in locationList">
                                  <input type="checkbox" name="location[]" class="custom-control-input bg-primary location" value="" :id="'location-'+index" checked>
                                  <label class="custom-control-label" :for="'location-'+index"> {{ location.hr_location_short_name }}</label>
                                </div>
                            </div>
                          </div>
                        </div>
                        <hr class="mt-2">
                        <div class="form-group has-float-label select-search-group">
                          <select name="area" class="form-control capitalize select-search" id="area">
                              <option selected="" value="">Choose Area...</option>
                              <option :value="key" v-for="(area, index, key) in this.data.areaList">{{ area.hr_area_name }}</option>
                          </select>
                          <label for="area">Area</label>
                        </div>
                        <hr class="mt-2">
                        <div class="form-group has-float-label select-search-group">
                          <select name="department" class="form-control capitalize select-search" id="department">
                              <option selected="" value="">Choose Department...</option>
                              <option :value="key" v-for="(department, index, key) in this.data.departmentList">{{ department.hr_department_name }}</option>
                          </select>
                          <label for="department">Department</label>
                        </div>
                        <hr class="mt-2">
                        <div class="form-group has-float-label select-search-group">
                          <select name="section" class="form-control capitalize select-search " id="section">
                              <option selected="" value="">Choose Section...</option>
                              <option :value="key" v-for="(section, index, key) in this.data.sectionList">{{ section.hr_section_name }}</option>
                          </select>
                          <label for="section">Section</label>
                        </div>
                        <hr class="mt-2">
                        <div class="form-group has-float-label select-search-group">
                          <select name="subSection" class="form-control capitalize select-search" id="subSection">
                              <option selected="" value="">Choose Sub Section...</option>
                              <option :value="key" v-for="(subSection, index, key) in this.data.subSectionList">{{ subSection.hr_subsection_name }}</option>
                          </select>
                          <label for="subSection">Sub Section</label>
                        </div>
                        <hr class="mt-2">
                        <div class="form-group has-float-label select-search-group">
                          <select name="floor_id" class="form-control capitalize select-search" id="floor_id" >
                              <option selected="" value="">Choose Floor...</option>
                              <option :value="key" v-for="(floor, index, key) in this.data.floorList">{{ floor.hr_floor_name }}</option>
                          </select>
                          <label for="floor_id">Floor</label>
                        </div>
                        <hr class="mt-2">
                        <div class="form-group has-float-label select-search-group">
                          <select name="line_id" class="form-control capitalize select-search" id="line_id" >
                              <option selected="" value="">Choose Line...</option>
                              <option :value="key" v-for="(line, index, key) in this.data.lineList">{{ line.hr_line_name }}</option>
                          </select>
                          <label for="line_id">Line</label>
                        </div>
                        <hr class="mt-2">
                        <div class="form-group has-float-label select-search-group">
                          <select class="form-control capitalize select-search" id="designation" >
                              <option selected="" value="">Choose Designation...</option>
                              <option :value="key" v-for="(designation, index, key) in this.data.designationList">{{ designation.hr_designation_name }}</option>
                          </select>
                          <label for="designation">Designation</label>
                        </div>
                        <hr class="mt-2">
                        <div class="form-group has-float-label select-search-group">
                          <select name="otnonot" class="form-control capitalize select-search" id="otnonot" >
                              <option selected="" value="">Choose...</option>
                              <option value="0">Non-OT</option>
                              <option value="1">OT</option>
                          </select>
                          <label for="otnonot">OT/Non-OT</label>
                        </div>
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
                        <slot name="right-nav-footer"></slot>
                        
                        <hr class="mt-2">
                        <div class="form-group">

                          <button class="btn btn-primary nextBtn btn-lg pull-right filterBtnSubmit" type="button" ><i class="fa fa-filter"></i> Filter</button>
                        </div>

                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
        </div>
        
    </div>
</template>
<script>

    export default {
        name: "Report-Menu",
        data() {

            return {
                fields: {
                    month_year:'',
                    associate:'',
                },
                errors: {},
            }
        },
        props:['data'],
        methods:{
          advFilter(){
            $('#right_modal_navbar').modal('show');
            $('#navbar-title-right').html('Advanced Filter');
          },
          checkAll(para){
              if($('#'+para).is(':checked')){
                  $('.'+para).each(function() {
                      $(this).prop("checked", true);
                  });
              }else{
                  $('.'+para).each(function() {
                      $(this).prop("checked", false);
                  });
              }
          }
        },
        mounted(){
            
        }
    }
</script>
<style>
  .single-employee-search {
    margin-top: 82px !important;
  }
  .view:hover, .view:hover{
    color: #ccc !important;
    
  }
  .grid_view{

  }
  .view i{
    font-size: 25px;
    border: 1px solid #000;
    border-radius: 3px;
    padding: 0px 3px;
  }
  .view.active i{
    background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
    color: #fff;
    border-color: #089bab;
  }
  .iq-card .iq-card-header {
    margin-bottom: 10px;
    padding: 15px 15px;
    padding-bottom: 0px;
  }
  .modal-h3{
    line-height: 15px !important;
  }
  .select2-container .select2-selection--single, .month-report { height: 30px !important;}
  .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 30px !important;}
  .navbar-modal {
    width: 275px !important;
    box-shadow: -2px 0px 6px 1px;
  }
</style>