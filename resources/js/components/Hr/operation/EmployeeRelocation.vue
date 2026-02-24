<template>
	<div>
        <div class="panel panel-info border-panel">
            <div class="panel-body mt-2">
                <div class="row">
                    <div class="col-sm-2 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.unit_id" :options="attributes.unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit" @input="onChange('unit_id', 'hr_line')"></v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.as_line_id" :options="attr.hr_line" label="hr_line_name" :reduce="(line) => line.hr_line_id" placeholder="Choose line..." id="line" :disabled="field_loading.hr_line || !fields.unit_id" :loading="field_loading.hr_line"></v-select>
                            <label for="line">Existing Line</label>
                        </div>
                    </div>
                    <div class="col-sm-3 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.as_department_id" :options="attributes.department" label="hr_department_name" :reduce="(department) => department.hr_department_id" placeholder="Choose Department..." id="hr_department_id" @input="onChange('as_department_id', 'hr_section')"></v-select>
                            <label for="hr_department_id">Existing Department</label>
                        </div>
                    </div>
                    <div class="col-sm-3 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.as_section_id" :options="attr.hr_section" label="hr_section_name" :reduce="(section) => section.hr_section_id" placeholder="Choose Section..." id="hr_section_id" :disabled="field_loading.hr_section || !fields.as_department_id" :loading="field_loading.hr_section" @input="onChange('as_section_id', 'hr_subsection')"></v-select>
                            <label for="hr_section_id">Existing Section</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.as_subsection_id" :options="attr.hr_subsection" label="hr_subsec_name" :reduce="(subsec) => subsec.hr_subsec_id" placeholder="Choose subsection..." id="subsec" :disabled="field_loading.hr_subsection || !fields.as_section_id" :loading="field_loading.hr_subsection"></v-select>
                            <label for="subsec">Existing SubSection</label>
                        </div>
                    </div>
                    <div class="col-sm-4 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.new_department_id" :options="attributes.new_department" label="hr_department_name" :reduce="(department) => department.hr_department_id" placeholder="Choose Department..." id="new_department_id" @input="onChange('new_department_id', 'hr_section_new')"></v-select>
                            <label for="new_department_id">New Department</label>
                        </div>
                    </div>
                    <div class="col-sm-3 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.new_section_id" :options="attr.hr_section_new" label="hr_section_name" :reduce="(section) => section.hr_section_id" placeholder="Choose Section..." id="new_section_id" @input="onChange('new_section_id', 'hr_subsection_new')" :disabled="field_loading.hr_section_new" :loading="field_loading.hr_section_new"></v-select>
                            <label for="new_section_id">New Section</label>
                        </div>
                    </div>
                    <div class="col-sm-3 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.new_subsection_id" :options="attr.hr_subsection_new" label="hr_subsection_name" :reduce="(subsec) => subsec.hr_subsection_id" placeholder="Choose subsection..." id="new-subsec" :disabled="field_loading.hr_subsection_new" :loading="field_loading.hr_subsection_new"></v-select>
                            <label for="new-subsec">New SubSection</label>
                        </div>
                    </div>
                    
                    <div class="col-sm-2 pb-0">
                        <button type="button" @click="loadEmployees" class="btn btn-outline-success btn-sm" :disabled="tableLoader"><i class="fa fa-search"></i> Search</button>
                    </div>
                    
                </div>
            </div>
        </div>
        <div v-if="resultFlag">
            <div class="panel panel-info border-panel">
                
                <div v-if="summary_expand" class="panel-body">
                    <div class="row">
                        <div class="col-7 p-1">
                            <div class="panel border-1 p-1 m-0 mb-1">
                                <div class="panel-heading p-1"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="summary_expand = !summary_expand" :class="summary_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>Summary Info</b></div>
                                <div class="panel-body p-0" v-if="summary_expand">
                                    <table class="table table-bordered table-sm mb-0" id="app-table" >
                                        
                                        
                                    </table>
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>
                       
                </div>
            </div>
            <div class="panel panel-info border-panel">
                <div class="panel-heading">
                    <div class="row">
                        <!-- <div class="col-3">
                            Details
                        </div> -->
                        <div class="col-2 pr-0 text-center">
                        	<a @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Excel Download" data-original-title="Excel Download" class="btn btn-success"><i class="fa fa-file-excel-o"></i></a> &nbsp;
                            <b class="text-success">Total Employees: 
                            	<!-- {{ allRecords.length }} -->
                            	{{ hasActiveFilters ? filteredRecords.length : allRecords.length }}
                            </b>
                            <br>
                            <b class="text-red">Selected Employee: {{ selectedCount }}</b>
                        </div>
                        <template>
	                        <div class="col-sm-3 pr-0 pb-2">
		                        <div class="form-group has-float-label">
		                            <v-select v-model="fields.set_department_id" :options="attributes.new_department" label="hr_department_name" :reduce="(department) => department.hr_department_id" placeholder="Choose Department..." id="set_department_id" @input="onChange('set_department_id', 'set_section_new')"></v-select>
		                            <label for="set_department_id">Set Department</label>
		                        </div>
		                    </div>
		                    <div class="col-sm-3 pr-0 pb-2">
		                        <div class="form-group has-float-label">
		                            <v-select v-model="fields.set_section_id" :options="attr.set_section_new" label="hr_section_name" :reduce="(section) => section.hr_section_id" placeholder="Choose Section..." id="set_section_id" @input="onChange('set_section_id', 'set_subsection_new')" :disabled="field_loading.set_section_new" :loading="field_loading.set_section_new"></v-select>
		                            <label for="set_section_id">Set Section</label>
		                        </div>
		                    </div>
		                    <div class="col-sm-2 pr-0 pb-2">
		                        <div class="form-group has-float-label">
		                            <v-select v-model="fields.set_subsection_id" :options="attr.set_subsection_new" label="hr_subsection_name" :reduce="(subsec) => subsec.hr_subsection_id" placeholder="Choose subsection..." id="set-subsec" :disabled="field_loading.set_subsection_new" :loading="field_loading.set_subsection_new"></v-select>
		                            <label for="set-subsec">Set SubSection</label>
		                        </div>
		                    </div>
	                        <div class="col-2 pa-7">
	                        	<button type="button" class="btn btn-sm btn-outline-danger pull-left" @click="loadEmployees"> <i class="fa fa-times"></i>Reset</button>
	                        	&nbsp;
	                            <button v-if="fields?.set_department_id?.length > 0" type="button" class="btn btn-sm btn-outline-success pull-right" @click="updateEmployee"> <i class="fa fa-save"></i>Update</button>
	                        </div>
	                    </template>
                    </div>
                    <p class="text-red text-center">{{ eff_message }}</p>
                </div>
                <div class="panel-body pa-5"> 
                    <div class="report-section-fixed">
                        <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section excel-table" id="itemList">
                       		<tr class="table-info">
                       			<!-- <th class="resizable-th nowrap"
				                  style="position: sticky; top: 0; background: #089bab; z-index: 2; color:white; padding:5px;" 
				                  > -->
				                <th class="sticky-col sticky-header" style="top:0; background:#089bab; color:white; padding:5px;">
				                  	<!-- <input type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)"> -->
				                  	<input
									  type="checkbox"
									  :checked="isAllVisibleChecked"
									  @change="toggleCheckAll($event)"
									  style="width:20px;height:20px"
									/>
				                </th>
                                <th v-for="col in visibleColumns" :key="col.key" 
				                  class="resizable-th- text-center"
				                  :style="{
				                    width: col.width + 'px',
				                    minWidth: col.width + 'px',
				                    maxWidth: col.width + 'px'
				                  }"
				                  style="position: sticky; top: 0; background: #089bab; z-index: 2; color:white; padding:5px;" 
				                  >
				                  {{ col.label || col.key }}

				                  <!-- filter icon -->
				                  <i
				                    v-if="col.filter"
				                    class="fa fa-filter ms-1 fz-14"
				                    :class="(
				                      (filters[col.key]?.selected?.length) ||
				                      (filters[col.key]?.search && filters[col.key].search.length >= 1)
				                    ) ? 'text-warning' : 'text-white'"
				                    style="cursor:pointer;"
				                    @click.stop="toggleFilter(col.key)"
				                  ></i>
				                  <!--  -->
				                  <span
				                    class="resize-handle"
				                    @mousedown.prevent="startResize($event, col)"
				                    @dblclick="autoFit(col)"
				                  ></span>

				                  <!-- Excel-style filter popover (replace existing popover markup) -->
				                  <div v-if="showFilterFor === col.key" class="excel-filter-popover" @mousedown.stop @click.stop>
				                    <!-- <div class="ef-header">
				                      <div class="ef-title">{{ col.label || col.key }}</div>
				                      <div class="ef-actions">
				                        <button class="ef-sort-btn" @click="applySort(col.key,'asc')" title="Sort Asc"><i class="fa fa-sort-amount-asc"></i></button>
				                        <button class="ef-sort-btn" @click="applySort(col.key,'desc')" title="Sort Desc"><i class="fa fa-sort-amount-desc"></i></button>
				                      </div>
				                    </div> -->

				                    <div class="ef-search">
				                      <div class="input-group input-group-sm">
				                        <input
				                          type="text"
				                          class="form-control form-control-sm border-1"
				                          v-model="filterTemp[col.key].search"
				                          placeholder="Search"
				                          @input="onFilterSearch(col.key)"
				                          @keydown.enter.prevent="applyFilter(col.key)"
				                        >
				                        <button class="btn btn-danger btn-md" type="button" v-if="filterTemp[col.key].search" @click="clearSearch(col.key)">
				                          <i class="fa fa-times"></i>
				                        </button>
				                      </div>
				                    </div>

				                    <div v-if="!isTextFilter(col.key)" class="ef-select-all">
				                      <label class="form-check mb-0">
				                        <input class="form-check-input check-box-position" type="checkbox" :id="col.key + '-select-all'"
				                              :checked="isAllSelected(col.key)" @change="toggleSelectAll(col.key,$event)"
				                              :ref="'selectAll_' + col.key">
				                        <span class="form-check-label d-inline"> Select All</span>
				                      </label>
				                      <div class="ef-summary">
				                        <span v-if="(filters[col.key]?.selected || []).length === 0">All</span>
				                        <span v-else-if="(filters[col.key]?.selected || []).length === getAllFilterValues(col.key).length">All selected</span>
				                        <span v-else>{{ (filters[col.key]?.selected || []).length }} selected</span>
				                      </div>
				                    </div>

				                    <div class="ef-values1">
				                      <!-- TEXT FILTER -->
				                      <div v-if="isTextFilter(col.key)" class="p-2">
				                        <small class="text-muted d-block mb-1">
				                          Type at least 3 characters
				                        </small>
				                      </div>

				                      <!-- VALUE FILTER  -->
				                      <div v-else class="ef-values">
				                        <div
				                          v-for="valueObj in filteredColumnValueObjects(col.key)"
				                          :key="col.key + '-' + valueObj.value"
				                          class="ef-value-row"
				                        >
				                          <label class="form-check mb-0 d-flex align-items-center">
				                            <input
				                              class="form-check-input"
				                              type="checkbox"
				                              :value="valueObj.value"
				                              v-model="filterTemp[col.key].selected"
				                            >
				                            <span class="ef-value-text">
				                              {{ valueObj.display }}
				                            </span>
				                          </label>
				                          <small class="ef-count">({{ valueObj.count }})</small>
				                        </div>
				                      </div>
				                      <!-- CHECKBOX FILTER (Yes / No) -->
				                      <div v-if="col.type === 'checkbox'" class="ef-values">
				                        <div
				                          v-for="opt in checkboxFilterOptions(col.key)"
				                          :key="col.key + '-' + opt.value"
				                          class="ef-value-row"
				                        >
				                          <label class="form-check mb-0 d-flex align-items-center">
				                            <input
				                              class="form-check-input"
				                              type="checkbox"
				                              :value="opt.value"
				                              v-model="filterTemp[col.key].selected"
				                            />
				                            <span class="ef-value-text">{{ opt.label }}</span>
				                          </label>
				                        </div>
				                      </div>
				                      <div v-if="!isTextFilter(col.key) && filteredColumnValueObjects(col.key).length === 0" class="ef-no-values">
				                        No matching values
				                      </div>
				                    </div>

				                    <div class="ef-footer pb-2">
				                      <button class="btn btn-sm btn-default pull-left" @click="clearFilter(col.key)">Clear</button>
				                      <button class="btn btn-sm btn-primary pull-right" @click="applyFilter(col.key)">Apply</button>
				                    </div>
				                  </div>
				                </th>
                            </tr>
                            <tr v-for="(row, rIndex) in filteredTableData" :key="row.id ?? rIndex">
                            	<td class="sticky-col sticky-body">
                            		<!-- <input
									  type="checkbox"
									  :value="row.as_id"
									  v-model="employee_ids"
									  :id="'checkbox_' + row.as_id"
									  style="width:20px; height:20px"
									/> -->
								  	<input
									    type="checkbox"
									    v-model="row.checked"
									    :id="'checkbox_' + row.as_id"
									    style="width:20px; height:20px"
								  	/>
								</td>
				                <td v-for="col in visibleColumns" :class="cellClass(row, col.key)" :key="col.key">
				                  	<span class="fz-12">
				                  		{{ row[col.key] || '' }}
				                  	</span>
				                </td>
				              </tr>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
        <div v-if="tableLoader"class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="animationLoading">
                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                </div>
            </div>
        </div>
        
    </div>
</template>
<script>
	const BLANK_VALUE = "__BLANK__";
	import * as XLSX from "xlsx-js-style";
    export default {
        name: "EmployeeRelocation",
        components: { 
        	//
        },
        data() {
            return {
            	base_url: window.location.origin,
            	main_columns: [
			        { key: "unit", label: "Unit", visible: true, filter: true, type: 'multi-select', valueKey: "as_unit_id", width: 80 },
			        { key: "location", label: "Location", visible: true, filter: true, type: 'multi-select', valueKey: "as_location", width: 80 },
			        { key: "id", label: "Employee ID", visible: true, filter: true, type: 'input', width: 130 },
			        { key: "name", label: "Employee Name", visible: true, filter: true, type: 'input', width: 130 },
			        { key: "gender", label: "Gender", visible: false, filter: true, type: 'select', width: 80},
			        { key: "ot_nonot", label: "OT Status", visible: false, filter: true, type: 'select', width: 80},
			        { key: "designation", label: "Designation", visible: true, filter: true, type: 'multi-select', valueKey: "as_designation_id", width: 160 },
			        { key: "department", label: "Existing Department", visible: true, filter: true, type: 'multi-select', valueKey: "as_department_id", width: 120 },
			        { key: "section", label: "Existing Section", visible: true, filter: true, type: 'multi-select', valueKey: "as_section_id", width: 120 },
			        { key: "sub_section", label: "Existing Subsection", visible: true, filter: true, type: 'multi-select', valueKey: "as_subsection_id", width: 120 },
			        { key: "new_department", label: "New Department", visible: true, filter: true, type: 'multi-select', valueKey: "new_department_id", width: 120 },
			        { key: "new_section", label: "New Section", visible: true, filter: true, type: 'multi-select', valueKey: "new_section_id", width: 120 },
			        { key: "new_subsection", label: "New Sub Section", visible: true, filter: true, type: 'multi-select', valueKey: "new_subsection_id", width: 120 },
			        { key: "salary", label: "Salary", visible: true, filter: false, type: 'multi-select', width: 80 },
			        { key: "floor", label: "Floor", visible: false, filter: false, type: 'multi-select', width: 80 },
			        { key: "line", label: "Line", visible: false, filter: false, type: 'multi-select', width: 80 },
			        
			    ],
			    eff_message: null,
			    isCheckAll: false,
			    tableLoader: false,
      			showColumnMenu: false,
      			summary_expand: false,
      			employee_ids: [],
                resultFlag: false,
                fields: {
                    unit_id:null,
                    as_line_id:null,
                    as_department_id: null,
                    as_section_id: null,
                    as_subsection_id: null,

                    new_department_id: null,
                    new_section_id: null,
                    new_subsection_id: null,

                    set_department_id: null,
                    set_section_id: null,
                    set_subsection_id: null,
                },
                inputs: {
                    new_department_id: null,
                    new_section_id: null,
                    new_subsection_id: null,
                },
                field_loading: {
                    hr_line: false,
                    hr_section: false,
                    hr_subsection: false,
                    hr_section_new: false,
                    hr_subsection_new: false,
                    set_section_new: false,
                    set_subsection_new: false,
                },
                attr: {
                    hr_section: [],
                    hr_line: [],
                    hr_subsection: [],
                    hr_section_new: [],
                    hr_subsection_new: [],
                    set_section_new: [],
                    set_subsection_new: [],
                },
                
                pi_info:[],
                table_data: [],
                // filters
		      	filters: {}, // applied
		      	filterTemp: {}, // temp when popover open
		      	showFilterFor: null,
		      	filteredRecords: [],

		      	// saves
		      	saveTimeouts: {},
		      	// load
		      	allRecords: [], // Will be frozen after fetch
		      	displayedRecords: [], // Subset of records to render
		      	isLoading: true,
		      	chunkSize: 50, // Adjust based on testing (e.g., 200-1000)
		      	currentIndex: 0
            };
        },
        props:['attributes'],
        created() {
            if(this.attributes.new_section.length > 0) {
            	this.attr.hr_section_new = this.attributes.new_section;
            }
            if(this.attributes.new_subsection.length > 0) {
            	this.attr.hr_subsection_new = this.attributes.new_subsection;
            }
        },
        watch: {
		  /*employee_ids(newVal) {
		    const visibleIds = this.filteredTableData.map(r => r.as_id);
		    this.isCheckAll =
		      visibleIds.length > 0 &&
		      visibleIds.every(id => newVal.includes(id));
		  },*/
        	'fields.set_department_id'(val) {
			    if (!val) return;
			    this.applyToCheckedRows('department', val);
			},

			'fields.set_section_id'(val) {
			    if (!val) return;
			    this.applyToCheckedRows('section', val);
			},

			'fields.set_subsection_id'(val) {
			    if (!val) return;
			    this.applyToCheckedRows('subsection', val);
			},
		},
        computed: {
            filteredTableData() {
		      return this.displayedRecords;
		    },
		    visibleColumns() {
		      return this.main_columns.filter(col => col.visible);
		    },

		    hasActiveFilters() {
		      return Object.values(this.filters).some(f =>
		        (f?.selected && f.selected.length > 0) ||
		        (f?.search && f.search.trim().length >= 1)
		      );
		    },
		    /*isAllVisibleChecked() {
			  const source = this.hasActiveFilters
			    ? this.filteredRecords   // ALL filtered rows
			    : this.allRecords;       // ALL rows

			  if (!source.length) return false;

			  return source.every(r =>
			    this.employee_ids.includes(r.as_id)
			  );
			},*/
			isAllVisibleChecked() {
			    const source = this.hasActiveFilters
			      ? this.filteredRecords
			      : this.allRecords;

			    if (!source.length) return false;

			    return source.every(r => r.checked === true);
			},
			selectedCount() {
			    return this.allRecords.filter(r => r.checked).length;
			},
        },
        mounted() {
		    this.onFilterSearch = this.debounce(this.onFilterSearch, 300);
		    window.addEventListener("keydown", this.onEsc);
		},

		beforeUnmount() {
		    window.removeEventListener("keydown", this.onEsc);
		},
        methods: {
        	async onChange(current_section, next_section, dependent_section=null) {
        		const value = this.fields[current_section];

				const isEmpty =
				    value === null ||
				    value === undefined ||
				    (Array.isArray(value) && value.length === 0);
				const resetMap = {
			      as_department_id: ['as_section_id', 'as_subsection_id'],
			      as_section_id: ['as_subsection_id'],
			      unit_id: ['as_line_id'],
			      set_department_id: ['set_section_id', 'set_subsection_id'],
			      set_section_id: ['set_subsection_id'],
			      new_department_id: ['new_section_id', 'new_subsection_id'],
			      new_section_id: ['new_subsection_id'],
			    };
			    (resetMap[current_section] || []).forEach(f => {
			      this.fields[f] = null;
			    });
				if (isEmpty) {
				    
				    // pre loading
				    if (current_section === 'new_department_id') {
					  // reset both section & subsection options
					  this.attr.hr_section_new    = this.attributes.new_section || [];
					  this.attr.hr_subsection_new = this.attributes.new_subsection || [];
					}

					if (current_section === 'new_section_id') {
					  // reset only subsection options
					  this.attr.hr_subsection_new = this.attributes.new_subsection || [];
					}

				    return;
				} else {
					if (current_section === 'new_department_id') {
					  this.attr.hr_section_new    = [];
					  this.attr.hr_subsection_new = [];
					}

					if (current_section === 'new_section_id') {
					  this.attr.hr_subsection_new = [];
					}
				}
        		
            	this.field_loading[next_section] = true;
            	axios.get(this.base_url+'/hr/operation/get-next-section',{
            		params:{
            			fields: this.fields,
            			current_section: current_section,
            			next_section: next_section
            		}
            	})
                .then((response) => {
                    if(response.data.type == 'success') {
                    	this.attr[next_section] = response.data.values;
                    	this.field_loading[next_section] = false;
                    	if (current_section === 'new_department_id') {
						  this.attr.set_section_new    = response.data.values;
						  this.attr.set_subsection_new = [];
						}

						if (current_section === 'new_section_id') {
						  this.attr.set_subsection_new    = response.data.values;
						}
                    } else{
                    	$.notify(response.data.message, response.data.type)
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
            },
            
            isTextFilter(key) {
		      return ['id', 'name'].includes(key);
		    },
		    /* =====================
		       LOAD EMPLOYEES
		    ====================== */
		    async loadEmployees() {
		      this.tableLoader = true;
		      this.resultFlag = false;
		      this.eff_message = null;
		      try {
		        const res = await axios.get(
		          this.base_url + "/hr/operation/get-load-employee",
		          { params: this.fields }
		        );

		        const rows = Array.isArray(res.data.employees)
		          ? res.data.employees.map(r => ({ ...r }))
		          : [];

		        this.prepareData(rows);
		        this.applyAllFilters();

		      } catch (e) {
		        console.error(e);
		      } finally {
		        this.tableLoader = false;
		        this.resultFlag = true;
		        this.$nextTick(this.attachScroll);
		      }
		    },

		    prepareData(rows) {
		      this.allRecords = Object.freeze(rows);
		      this.filteredRecords = [];
		      this.displayedRecords = [];
		      this.currentIndex = 0;
		      this.isLoading = false;
		    },
		    applyToCheckedRows(type, value) {
		    	let totalSelected = this.selectedCount;
			    this.allRecords.forEach(row => {
			      	if (!row.checked) return;

				    if (type === 'department') {
				        row.set_department_id = value;
				        row._hl_new_department = true;
				        row.new_department =
						    value != null
						      ? this.attributes?.newDepartmentByKey?.[value] ?? null
						      : null;
				    }

				    if (type === 'section') {
				        row.set_section_id = value;
				        row._hl_new_section = true;
				        row.new_section =
						    value != null
						      ? this.attributes?.newSectionByKey?.[value] ?? null
						      : null;
				    }

				    if (type === 'subsection') {
				        row.set_subsection_id = value;
				        row._hl_new_subsection = true;
				        row.new_subsection =
						    value != null
						      ? this.attributes?.newSubSectionByKey?.[value] ?? null
						      : null;
				    }
				    row.checked = false;
			    });
			    this.eff_message = totalSelected+' Employees transferred to New '+type;
			},
			cellClass(row, colKey) {
			    return {
			      'cell-highlight':
			        (colKey === 'new_department' && row._hl_new_department) ||
			        (colKey === 'new_section' && row._hl_new_section) ||
			        (colKey === 'new_subsection' && row._hl_new_subsection)
			    };
			},
		    /* =====================
		       INFINITE SCROLL
		    ====================== */
		    attachScroll() {
		      const el = this.$el.querySelector(".report-section-fixed");
		      if (!el) return;
		      el.removeEventListener("scroll", this.handleScroll);
		      el.addEventListener("scroll", this.handleScroll);
		    },

		    handleScroll() {
		      const el = this.$el.querySelector(".report-section-fixed");
		      if (!el || this.isLoading) return;

		      if (el.scrollHeight - el.scrollTop - el.clientHeight < 100) {
		        const src = this.hasActiveFilters ? this.filteredRecords : this.allRecords;
		        if (this.currentIndex < src.length) {
		          this.isLoading = true;
		          requestAnimationFrame(this.loadChunk);
		        }
		      }
		    },

		    loadChunk() {
		      const src = this.hasActiveFilters ? this.filteredRecords : this.allRecords;
		      const end = Math.min(this.currentIndex + this.chunkSize, src.length);

		      this.displayedRecords.push(...src.slice(this.currentIndex, end));
		      this.currentIndex = end;
		      this.isLoading = false;
		    },

		    /* =====================
		       CHECKBOX
		    ====================== */
		    /*checkAll() {
		    	this.$nextTick(() => {
				    this.employee_ids = this.isCheckAll
				        ? this.filteredTableData.map(r => r.as_id)
				        : [];
				});
		    },*/
		    /*toggleCheckAll(event) {
			  const checked = event.target.checked;

			  const source = this.hasActiveFilters
			    ? this.filteredRecords   // ALL filtered rows
			    : this.allRecords;       // ALL rows

			  const ids = source.map(r => r.as_id);

			  if (checked) {
			    // select all (filtered or all)
			    this.employee_ids = Array.from(
			      new Set([...this.employee_ids, ...ids])
			    );
			  } else {
			    // unselect only current scope
			    this.employee_ids = this.employee_ids.filter(
			      id => !ids.includes(id)
			    );
			  }
			},*/
			toggleCheckAll(event) {
			  const checked = event.target.checked;

			  const source = this.hasActiveFilters
			    ? this.filteredRecords
			    : this.allRecords;

			  source.forEach(row => {
			    row.checked = checked;
			  });
			},

		    /* =====================
		       FILTER CORE
		    ====================== */
		    toggleFilter(key) {
			  if (!this.filters[key]) {
			    this.filters[key] = { search: "", selected: [] };
			  }

			  // SYNC temp state from applied state
			  this.filterTemp[key] = {
			    search: this.filters[key].search || "",
			    selected: [...(this.filters[key].selected || [])],
			  };

			  this.showFilterFor = this.showFilterFor === key ? null : key;
			},
		    isAllSelected(key) {
			  const temp = this.filterTemp[key];
			  if (!temp) return false;

			  const allValues = this.getAllFilterValues(key).map(String);

			  return (
			    allValues.length > 0 &&
			    allValues.every(v => temp.selected.includes(v))
			  );
			},
			
			/*getAllFilterValues(key) {
			  const col = this.main_columns.find(c => c.key === key);
			  if (!col) return [];

			  const valueKey = col.valueKey || key;
			  const rows = this.getRowsExcludingFilter(key);
			  const set = new Set();

			  rows.forEach(r => {
			    if (r[valueKey] != null) {
			      set.add(String(r[valueKey]));
			    }
			  });

			  return Array.from(set);
			},*/
			getAllFilterValues(key) {
			  const col = this.main_columns.find(c => c.key === key);
			  if (!col) return [];

			  const valueKey = col.valueKey || key;
			  const rows = this.getRowsExcludingFilter(key);
			  const set = new Set();

			  rows.forEach(row => {
			    let value = row[valueKey];

			    if (
			      value === null ||
			      value === undefined ||
			      value === ""
			    ) {
			      set.add(BLANK_VALUE);
			    } else {
			      set.add(String(value));
			    }
			  });

			  return Array.from(set);
			},
			uniqueColumnValues(key) {
			  return this.filteredColumnValueObjects(key).map(v => v.value);
			},
			clearSearch(key) {
			  if (!this.filterTemp[key]) return;
			  this.filterTemp[key].search = "";
			  this.$forceUpdate();
			},

			toggleSelectAll(key, event) {
			  // ENSURE TEMP FILTER EXISTS
			  if (!this.filterTemp[key]) {
			    this.filterTemp[key] = {
			      search: this.filters[key]?.search || "",
			      selected: [...(this.filters[key]?.selected || [])],
			    };
			  }

			  const checked = event.target.checked;
			  const allValues = this.getAllFilterValues(key).map(String);

			  this.filterTemp[key].selected = checked ? [...allValues] : [];

			  // APPLY IMMEDIATELY
			  this.filters[key] = {
			    search: this.filterTemp[key].search,
			    selected: [...this.filterTemp[key].selected],
			  };

			  this.applyAllFilters();
			},

			clearFilter(key) {
			  // reset applied filter
			  if (this.filters[key]) {
			    this.filters[key] = { search: "", selected: [] };
			  }

			  // reset temp (popover) filter
			  if (this.filterTemp[key]) {
			    this.filterTemp[key].search = "";
			    this.filterTemp[key].selected = [];
			  }

			  // close popover
			  this.showFilterFor = null;

			  // re-apply filters
			  this.applyAllFilters();
			},

		    applyFilter(key) {
		      this.filters = { ...this.filters };

		      this.filters[key] = {
		        search: this.filterTemp[key].search,
		        selected: [...this.filterTemp[key].selected]
		      };

		      this.showFilterFor = null;
		      this.applyAllFilters();
		    },

		    /*applyAllFilters() {
			  let rows = [...this.allRecords];

			  for (const key in this.filters) {
			    const filter = this.filters[key];
			    const selected = filter.selected || [];
			    if (!selected.length) continue;

			    const col = this.main_columns.find(c => c.key === key);
			    const valueKey = col?.valueKey || key;

			    rows = rows.filter(row =>
			      selected.map(Number).includes(Number(row[valueKey]))
			    );
			  }

			  this.filteredRecords = rows;
			  this.currentIndex = 0;
			  this.displayedRecords = [];
			  this.loadChunk();
			},*/
			applyAllFilters() {
			  let rows = [...this.allRecords];

			  for (const key in this.filters) {
			    const filter = this.filters[key];
			    const col = this.main_columns.find(c => c.key === key);
			    if (!col) continue;

			    const valueKey = col.valueKey || key;

			    // 🔹 TEXT FILTER (Employee ID, Name)
			    if (this.isTextFilter(key)) {
			      const search = (filter.search || "").trim().toLowerCase();
			      if (search.length < 3) continue;

			      rows = rows.filter(row =>
			        String(row[valueKey] || "")
			          .toLowerCase()
			          .includes(search)
			      );
			    }

			    // 🔹 MULTI SELECT FILTER
			    else {
			      	const selected = (filter.selected || []).map(String);
			      	if (!selected.length) continue;

			      	/*rows = rows.filter(row =>
			        	selected.includes(String(row[valueKey]))
			      	);*/
			      	rows = rows.filter(row => {
					  const value = row[valueKey];

					  // BLANK MATCH
					  if (
					    (value === null || value === undefined || value === "") &&
					    selected.includes(BLANK_VALUE)
					  ) {
					    return true;
					  }

					  return selected.includes(String(value));
					});
			    }
			  }

			  this.filteredRecords = rows;
			  this.currentIndex = 0;
			  this.displayedRecords = [];
			  this.loadChunk();
			},

		    onFilterSearch(key) {
			  if (!this.filterTemp[key]) return;

			  // remove values that are no longer visible
			  const visibleValues = this.filteredColumnValueObjects(key).map(v =>
			    String(v.value)
			  );

			  this.filterTemp[key].selected = this.filterTemp[key].selected.filter(v =>
			    visibleValues.includes(String(v))
			  );

			  this.$forceUpdate();
			},

		    /* =====================
		       FILTER VALUES (GENERIC)
		    ====================== */
		    
			/*filteredColumnValueObjects(key) {
			  const col = this.main_columns.find(c => c.key === key);
			  if (!col || !col.filter) return [];

			  const valueKey = col.valueKey || key;
			  const displayKey = col.key;
			  const search = (this.filterTemp[key]?.search || "").toLowerCase();

			  const rows = this.getRowsExcludingFilter(key);
			  const map = {};

			  rows.forEach(r => {
			    const value = r[valueKey];
			    const display = r[displayKey];

			    if (value == null || display == null) return;

			    if (!map[value]) {
			      map[value] = { value, display, count: 1 };
			    } else {
			      map[value].count++;
			    }
			  });

			  let list = Object.values(map);

			  if (search) {
			    list = list.filter(o =>
			      String(o.display).toLowerCase().includes(search)
			    );
			  }

			  return list;
			},*/
			filteredColumnValueObjects(key) {
			  const col = this.main_columns.find(c => c.key === key);
			  if (!col || !col.filter) return [];

			  const valueKey = col.valueKey || key;
			  const displayKey = col.key;
			  const search = (this.filterTemp[key]?.search || "").toLowerCase();

			  const rows = this.getRowsExcludingFilter(key);
			  const map = {};

			  rows.forEach(row => {
			    let value = row[valueKey];
			    let display = row[displayKey];

			    // HANDLE BLANK VALUES
			    if (
			      value === null ||
			      value === undefined ||
			      value === ""
			    ) {
			      value = BLANK_VALUE;
			      display = "(Blank)";
			    }

			    if (!map[value]) {
			      map[value] = {
			        value,
			        display,
			        count: 1
			      };
			    } else {
			      map[value].count++;
			    }
			  });

			  let list = Object.values(map);

			  // SEARCH SUPPORT
			  if (search) {
			    list = list.filter(item =>
			      String(item.display).toLowerCase().includes(search)
			    );
			  }

			  // KEEP BLANK ON TOP
			  list.sort((a, b) => {
			    if (a.value === BLANK_VALUE) return -1;
			    if (b.value === BLANK_VALUE) return 1;
			    return String(a.display).localeCompare(String(b.display));
			  });

			  return list;
			},

		    getRowsExcludingFilter(skipKey) {
			  let rows = [...this.allRecords];

			  for (const key in this.filters) {
			    if (key === skipKey) continue;

			    const selected = (this.filters[key]?.selected || []).map(String);
			    if (!selected.length) continue;

			    const col = this.main_columns.find(c => c.key === key);
			    const valueKey = col?.valueKey || key;

			    rows = rows.filter(r =>
			      selected.includes(String(r[valueKey]))
			    );
			  }

			  return rows;
			},

		    /* =====================
		       UTILS
		    ====================== */
		    debounce(fn, delay) {
		      let t;
		      return (...args) => {
		        clearTimeout(t);
		        t = setTimeout(() => fn.apply(this, args), delay);
		      };
		    },

		    onEsc(e) {
		      if (e.key === "Escape") this.showFilterFor = null;
		    },
		    // resize
		    startResize(e, col) {
			  this.resizingCol = col;
			  this.startX = e.clientX;
			  this.startWidth = col.width;

			  document.addEventListener("mousemove", this.onResizeMove);
			  document.addEventListener("mouseup", this.stopResize);
			},

			onResizeMove(e) {
			  if (!this.resizingCol) return;
			  const diff = e.clientX - this.startX;
			  this.resizingCol.width = Math.max(50, this.startWidth + diff);
			},

			stopResize() {
			  document.removeEventListener("mousemove", this.onResizeMove);
			  document.removeEventListener("mouseup", this.stopResize);
			  this.resizingCol = null;
			},

			autoFit(col) {
			  col.width = 150;
			},
		    async updateEmployee() {
				// if (!this.employee_ids.length) {
				//     $.notify("Please select at least one employee", "warning");
				//     return;
				// }
				if (!this.fields.set_department_id.length) {
				    $.notify("Please select at least one department", "warning");
				    return;
				}
				/*if (!this.fields.set_section_id.length) {
				    $.notify("Please select at least one section", "warning");
				    return;
				}
				if (!this.fields.set_subsection_id.length) {
				    $.notify("Please select at least one subsection", "warning");
				    return;
				}*/

				$('.app-loader').show();

				try {
				    const rsp = await axios.post(
				      this.base_url + "/hr/operation/employee-relocation-save",
				      {
				        employees: this.allRecords,
				        fields: this.fields
				      }
				    );

				    if (rsp.data && rsp.data.success) {
				      	$.notify(rsp.data.message || "Updated successfully", "success");

				      	// OPTIONAL: reset selection after save
				      	this.employee_ids = [];
				      	this.isCheckAll = false;
				      	this.loadEmployees();

				    } else {
				      $.notify(
				        rsp.data?.message || "Something went wrong",
				        rsp.data?.type || "error"
				      );
				    }

				} catch (err) {
				    console.error(err);
				    $.notify("Save failed", "error");

				} finally {
				    $('.app-loader').hide();
				}
			},

			excelDownload() {
			  const rows = this.hasActiveFilters
			    ? this.filteredRecords
			    : this.allRecords;

			  if (!rows.length) {
			    $.notify("No data to export", "error");
			    return;
			  }

			  const excelData = [];

			  /* =========================
			     HEADER
			  ========================== */
			  excelData.push([
			    'Unit',
			    'Location',
			    'Employee ID',
			    'Employee Name',
			    'Designation',
			    'Existing Department',
			    'Existing Section',
			    'Existing SubSection',
			    'New Department',
			    'New Section',
			    'New SubSection',
			    'Salary'
			  ]);

			  /* =========================
			     DATA ROWS
			  ========================== */
			  rows.forEach(row => {
			    excelData.push([
			      row.unit || '',
			      row.location || '',
			      row.id || '',
			      row.name || '',
			      row.designation || '',
			      row.department || '',
			      row.section || '',
			      row.sub_section || '',
			      row.new_department || '',
			      row.new_section || '',
			      row.new_subsection || '',
			      row.salary || ''
			    ]);
			  });

			  /* =========================
			     TOTAL ROW
			  ========================== */
			  excelData.push([]);
			  excelData.push([
			    'Total Employees:',
			    rows.length,
			    '', '', '', '', '', '', '', '', '', ''
			  ]);

			  /* =========================
			     CREATE SHEET
			  ========================== */
			  const ws = XLSX.utils.aoa_to_sheet(excelData);

			  /* =========================
			     HEADER STYLE
			  ========================== */
			  const headerRow = 0;
			  const headerCols = 12;

			  for (let c = 0; c < headerCols; c++) {
			    const cell = XLSX.utils.encode_cell({ r: headerRow, c });
			    if (ws[cell]) {
			      ws[cell].s = {
			        fill: {
			          patternType: "solid",
			          fgColor: { rgb: "28A745" } // green
			        },
			        font: {
			          bold: true,
			          color: { rgb: "FFFFFF" }
			        },
			        alignment: {
			          vertical: "center",
			          horizontal: "center"
			        }
			      };
			    }
			  }

			  /* =========================
			     TOTAL ROW STYLE
			  ========================== */
			  const totalRowIndex = excelData.length - 1;
			  const totalCell = XLSX.utils.encode_cell({ r: totalRowIndex, c: 0 });

			  if (ws[totalCell]) {
			    ws[totalCell].s = { font: { bold: true } };
			  }

			  /* =========================
			     EXPORT
			  ========================== */
			  const wb = XLSX.utils.book_new();
			  XLSX.utils.book_append_sheet(wb, ws, "Employee Relocation");
			  XLSX.writeFile(wb, "employee-relocation-data.xlsx");
			},
		}
        
    };
</script>
<style scoped>
    .panel{
        margin-bottom: 5px;
        margin-top: 5px;
    }
    .report-section-fixed{
        height: calc(60vh);
        overflow: auto;
    }
    /* Popover container */
	.excel-filter-popover {
	  width: 320px;
	  max-width: calc(100vw - 32px);
	  position: absolute;
	  top: 53px;              /* sits beneath the header cell */
	  right: 0; 
	  left: 0;              /* anchored to the right edge of <th>; adjust later if needed */
	  background: #fff;
	  border-radius: 8px;
	  border: 1px solid rgba(0,0,0,0.06);
	  box-shadow: 0 10px 28px rgba(0,0,0,0.12);
	  z-index: 1200;
	  overflow: hidden;
	  font-size: 13px;
	}

	/* header */
	.ef-header {
	  display:flex;
	  align-items:center;
	  justify-content:space-between;
	  padding:10px 12px;
	  background:#fafafa;
	  border-bottom:1px solid #eee;
	}
	.ef-title { font-weight:600; font-size:14px; }

	/* compact sort buttons */
	.ef-actions { display:flex; gap:6px; }
	.ef-sort-btn {
	  border: none;
	  background: transparent;
	  padding:6px;
	  border-radius:6px;
	  cursor:pointer;
	}
	.ef-sort-btn i { font-size:14px; color:#555; }

	/* search area */
	.ef-search { padding:10px 12px; border-bottom:1px solid #f5f5f5; }
	.ef-search .form-control { height:34px; font-size:13px; }

	/* select all row */
	.ef-select-all {
	  display:flex;
	  align-items:center;
	  justify-content:space-between;
	  padding:8px 12px;
	  background:#fff;
	  border-bottom:1px solid #f5f5f5;
	}
	.ef-summary { color:#777; font-size:12px; }

	/* values list - scrollable */
	.ef-values {
	  max-height:220px;
	  overflow-y:auto;
	  padding:8px 6px;
	  background:#fff;
	}
	.ef-value-row {
	  display:flex;
	  align-items:center;
	  justify-content:space-between;
	  gap:8px;
	  padding:6px 10px;
	  border-radius:6px;
	}
	.ef-value-row:hover { background:rgba(0,0,0,0.02); }
	.ef-value-text {
	  margin-left:8px;
	  white-space:nowrap;
	  overflow:hidden;
	  text-overflow:ellipsis;
	  max-width:200px;
	  display:inline-block;
	}
	.ef-count { color:#888; font-size:12px; margin-left:8px; }

	/* no values */
	.ef-no-values { padding:10px 12px; color:#888; font-size:13px; }

	/* footer actions */
	.ef-footer {
	  /* display:flex; */
	  justify-content:flex-start;
	  gap:8px;
	  padding:10px 12px;
	  border-top:1px solid #f5f5f5;
	  background:#fff;
	  height: 50px;
	}
	.ef-footer .btn { min-width:84px; }

	/* highlighted match */
	.ef-value-text mark {
	  background:#ffe58f;
	  color:#222;
	  padding:0 2px;
	  border-radius:2px;
	}
	.fz-14{
	  font-size: 14px;
	}
	.bg-white{
	  background-color: #fff;
	}
	.border-1{
	  border: 1px solid #ccc !important;
	}
	.table-striped th {
	  position: relative;
	  vertical-align: middle;
	}

	.popover {
	  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
	}

	.panel-body {
	    padding: 7px;
	}
	
	.bulk-manager {
	  width: 100%;
	}

	.bulk-manager button {
	    padding: 7px 7px;
	    border-radius: 5px;
	}

	.excel-table {
	  width: 100%;
	  border-collapse: collapse;
	}

	.excel-table th,
	.excel-table td {
	  border: 1px solid #ccc;
	  padding: 1px 2px;
	  text-align: center;
	}

	.excel-table .table-input {
	  width: 100%;
	  border: none;
	  outline: none;
	  box-sizing: border-box;
	}
	input {
	  font-family: "Inter";
	  font-size: 12px;
	}
	.excel-table th{
	    padding: 2px 4px;
	    background: #ccc;
	}
	.d-inline{
	  display: inline;
	}
	/* responsive tweaks */
	@media (max-width:480px) {
	  .excel-filter-popover { width: calc(100vw - 24px); left:12px; right:12px; top:40px; }
	  .ef-values { max-height:180px; }
	}
	.report-section-fixed {
	    height: calc(100vh - 150px);
	    padding-bottom: 10px;
	    overflow: auto;
	    top: 0;
	}
	.ef-value-row label{
	  color: #000;
	}
	.vs__search{
	  z-index: 0;
	  height: 25px;
	  border-color: #fff;
	}
	/* filter */
	.view i {
	    font-size: 25px;
	    border: 1px solid #000;
	    border-radius: 3px;
	    padding: 3px 6px;
	}
	.navbar-modal{width: 276px !important; box-shadow: -2px 0px 6px 1px; }
	.custom-control-label {line-height: 18px;}
	.group-checkbox{margin-top: 5px; margin-left: 5px;}
	.fixed-head{position: fixed; padding-bottom: 5px; width: 100%; background: #fff; z-index: 11; box-shadow: 0px 0px 4px #ccc;}
	.navbar-modal .modal-content .modal-footer { position: fixed; width: 100%; bottom: 0; overflow: hidden; background: #fff; z-index: 5;}
	.modal.left .modal-dialog,
	.modal.right .modal-dialog,
	.modal.top .modal-dialog,
	.modal.bottom .modal-dialog {
	  -webkit-transform: translate3d(0%, 0, 0);
	  -ms-transform: translate3d(0%, 0, 0);
	  -o-transform: translate3d(0%, 0, 0);
	  transform: translate3d(0%, 0, 0);
	}

	/* Left & Right */

	.modal.left .modal-dialog,
	.modal.right .modal-dialog {
	  position: fixed;
	  margin: auto;
	  width: 500px;
	  max-width: 100%;
	  height: 100%;
	}

	.modal.left .modal-content,
	.modal.right .modal-content {
	  height: 100%;
	  overflow-y: auto;
	}

	.modal.left .modal-body,
	.modal.right .modal-body {
	  padding: 15px 15px 80px;
	}

	.modal.left.fade .modal-dialog {
	  left: -500px;
	  -webkit-transition: opacity 0.3s linear, left 0.3s ease-out;
	  -moz-transition: opacity 0.3s linear, left 0.3s ease-out;
	  -o-transition: opacity 0.3s linear, left 0.3s ease-out;
	  transition: opacity 0.3s linear, left 0.3s ease-out;
	}

	.modal.left.fade.show .modal-dialog {
	  left: 0;
	}

	.modal.right.fade .modal-dialog {
	  right: -500px;
	  -webkit-transition: opacity 0.3s linear, right 0.3s ease-out;
	  -moz-transition: opacity 0.3s linear, right 0.3s ease-out;
	  -o-transition: opacity 0.3s linear, right 0.3s ease-out;
	  transition: opacity 0.3s linear, right 0.3s ease-out;
	}

	.modal.right.fade.show .modal-dialog {
	  right: 0;
	}

	.modal.left .modal-content,
	.modal.right .modal-content,
	.modal.top .modal-content,
	.modal.bottom .modal-content,
	.modal.full .modal-content {
	  border-radius: 0;
	  border: none;
	}

	.right-modal-title{
	    line-height: 1.9;
	    margin-left: 20px;
	    text-align: right;
	    display: inline-block;
	}
	div.dataTables_wrapper, div.dataTables_processing {
	    background-color: transparent !important;
	    z-index: 999 !important;
	    border-color: transparent !important;
	}

	.progress[data-percent]:after {
	    color: #000 !important;
	}

	.active .iq-arrow-right {
	    color: rgba(8, 155, 171, 1) !important;
	}

	.search-result-all{margin: 0;}
	.w-100 {
	  width: 100%;
	}
	hr.mt-7{
	  margin-top: 7px;
	  margin-bottom: 7px;
	}

	.has-float-label label{
	    color: #9a9a9a !important;
	}
	.has-float-label.has-required label:before {
	    content:"*";
	    color:red;
	}

	.select-search-group .select {
	    width: 100% !important;
	    top: 0px !important;
	    left: 0px !important;
	}
	.select-search-group.has-float-label label{
	    top: -6px;
	    left: 15px;
	    outline: none;
	    background: #fff;
	}
	.select-container .select-selection--single {
	    height: 35px;
	}
	.select-container--default .select-selection--single .select-selection__rendered {
	    color: #414141;
	    line-height: 35px;
	}
	.vs__dropdown-toggle {
	    height: 35px;
	}
	.select-container--default .select-selection--single {
	    border: 1px solid #c6c6c6;
	    border-radius: 10px;
	}
	.has-float-label label{
	    color: #9a9a9a !important;
	}
	.has-float-label.has-required label:before {
	    content:"*";
	    color:red;
	}
	.has-float-label .form-control:placeholder-shown:not(:focus)+* {
	    top: .9em;
	    font-size: 12px;
	    opacity: 1;
	}
	.has-float-label label, .has-float-label>span {
	    font-size: 12px;
	}
	.form-group{
		margin-bottom: 12px;
	}
	.form-control {
	    height: 35px;
	    line-height: 35px;
	    font-size: 12px;
	        color: #000;
	}
	.capitalize{
		text-transform: capitalize;
	}
	.ltr .Toastify__toast-container--top-right {
	    width: 50px;
	}

	.resizable-th {
	  position: relative;
	  user-select: none;
	  white-space: nowrap;
	}

	/* resize bar */
	.resize-handle {
	  position: absolute;
	  right: 0;
	  top: 0;
	  width: 6px;
	  height: 100%;
	  cursor: col-resize;
	  background: transparent;
	}

	.resize-handle:hover {
	  background: rgba(255, 255, 255, 0.4);
	}
	.check-box-position {
		margin-top: -0.3rem !important;
	}
	.cell-highlight {
	  background-color: #eee6c4;
	  box-shadow: inset 0 0 0 1px #ffc107;
	}

	/* Header cell */
	.sticky-header {
	  position: sticky;
	  left: 0;
	  z-index: 5;           /* above other headers */
	}

	/* Body cells */
	.sticky-body {
	  position: sticky;
	  left: 0;
	  z-index: 3;           /* above normal cells */
	  background: #e6e6e6; /* #dedede; */
	}

	/* Optional: border fix when scrolling */
	.sticky-col {
	  box-shadow: 2px 0 2px -1px rgba(0,0,0,0.1);
	}

	/* Ensure table allows horizontal scroll */
	.report-section-fixed {
	  overflow: auto;
	}

	/* Prevent table from shrinking */
	.excel-table {
	  min-width: max-content;
	}
</style>