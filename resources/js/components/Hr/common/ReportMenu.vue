<template>
    <div>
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