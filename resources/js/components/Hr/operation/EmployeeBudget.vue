<template>
	<div @click="showColumnMenu=false">
        <div class="panel panel-info border-panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <div class="col-sm-2 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.unit_id" :options="attributes.unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" @input="resultFlag=false; modifyFlag=false; fields.new_department_id=null; fields.new_section_id=null; fields.new_subsection_id=null" placeholder="Choose unit..." id="unit"></v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.new_department_id" :options="departmentOptions" label="name" :reduce="d => d.id" placeholder="Department..." id="dept"></v-select>
                            <label for="dept">Department</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.new_section_id" :options="sectionOptions" label="name" :reduce="s => s.id" placeholder="Section..." id="sec"></v-select>
                            <label for="sec">Section</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0 pb-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.new_subsection_id" :options="subsectionOptions" label="name" :reduce="s => s.id" placeholder="Sub Section..." id="subsec"></v-select>
                            <label for="subsec">Sub Section</label>
                        </div>
                    </div>
                    <div class="col-sm-1 pb-0">
                        <button type="button" @click="loadEmployees" class="btn btn-outline-primary btn-sm" :disabled="tableLoader"><i class="fa fa-search"></i> Search</button>
                    </div>
                    <div class="col-sm-1 pa-7">
                        <button v-if="attributes.budget_modify_flag && modifyFlag" type="button" class="btn btn-sm btn-outline-success pull-right" @click="updateBudget"> <i class="fa fa-save"></i>Update</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="resultFlag">
            <div class="panel panel-info border-panel">
                <div class="panel-body py-2 px-2">
                    <div class="d-flex align-items-center" style="gap:6px; flex-wrap:wrap;">
                        <button type="button" class="btn btn-sm btn-success" @click="excelDownload">
                            <i class="fa fa-file-excel-o"></i> Excel
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" @click="pdfDownload">
                            <i class="fa fa-file-pdf-o"></i> PDF
                        </button>
                        <div style="position:relative;">
                            <button type="button" class="btn btn-sm btn-secondary" @click.stop="showColumnMenu=!showColumnMenu">
                                <i class="fa fa-columns"></i> Columns
                            </button>
                            <div v-if="showColumnMenu" class="column-menu" @click.stop>
                                <div class="column-menu-header">Show / Hide Columns</div>
                                <label v-for="col in main_columns" :key="col.key" class="column-menu-item">
                                    <input type="checkbox" v-model="col.visible"> {{ col.label }}
                                </label>
                                <div class="column-menu-footer">
                                    <button class="btn btn-xs btn-default btn-sm" @click="resetColumns">Reset All</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel panel-info border-panel">
                <!-- <div class="panel-heading">
                    <div class="row">
                        
                        <div class="col-2 pr-0 text-center">
                        	
                        </div>
                        <template>
	                        
	                        
	                    </template>
                    </div>
                    <p class="text-red text-center">{{ eff_message }}</p>
                </div> -->
                <div class="panel-body pa-5"> 
                    <div class="report-section-fixed">
                        <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section excel-table" id="itemList">
                       		<tr class="table-info">
                       			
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
				                  <!-- <i
				                    v-if="col.filter"
				                    class="fa fa-filter ms-1 fz-14"
				                    :class="(
				                      (filters[col.key]?.selected?.length) ||
				                      (filters[col.key]?.search && filters[col.key].search.length >= 1)
				                    ) ? 'text-warning' : 'text-white'"
				                    style="cursor:pointer;"
				                    @click.stop="toggleFilter(col.key)"
				                  ></i> -->
				                  <!--  -->
				                  <span
				                    class="resize-handle"
				                    @mousedown.prevent="startResize($event, col)"
				                    @dblclick="autoFit(col)"
				                  ></span>

				                  <!-- Excel-style filter popover (replace existing popover markup) -->
				                  <div v-if="showFilterFor === col.key" class="excel-filter-popover" @mousedown.stop @click.stop>
				                    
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
                            <tr class="table-secondary sticky-sec">
                            	<td v-for="col in visibleColumns" :key="col.key">
				                	<div class="fwb" v-if="col.key == 'onroll_non_ot'">
				                		{{ summary.onroll_non_ot || 0 }}
				                	</div>
				                	<div class="fwb" v-if="col.key == 'onroll_ot'">
				                		{{ summary.onroll_ot || 0 }}
				                	</div>
				                	<div class="fwb" v-if="col.key == 'onroll_total'">
				                		{{ summary.onroll_total || 0 }}
				                	</div>
				                	<div class="fwb" v-if="col.key == 'non_ot_emp'">
				                		{{ summary.total_non_ot || 0 }}
				                	</div>
				                	<div class="fwb" v-if="col.key == 'ot_emp'">
				                		{{ summary.total_ot || 0 }}
				                	</div>
				                	<div class="fwb" v-if="col.key == 'man_power'">
				                		{{ summary.total_budget || 0 }}
				                	</div>
				                </td>
                            </tr>
                            <tr v-for="(row, rIndex) in filteredTableData" :key="row.id ?? rIndex">
                            	
				                <td v-for="col in visibleColumns" :class="row.change_bgcolor" :key="col.key">
				                	<div class="" v-if="col.type == 'input'">
				                		<input @input="onChangeInput(row)" type="text" v-model="row[col.key]" class="form-control">
				                	</div>
				                  	<span v-else class="fz-12">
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
        name: "EmployeeBudget",
        components: { 
        	//
        },
        data() {
            return {
            	base_url: window.location.origin,
            	main_columns: [
			        // { key: "unit", label: "Unit", visible: true, filter: true, type: 'multi-select', valueKey: "as_unit_id", width: 80 },
			        { key: "new_department", label: "Department", visible: true, filter: true, type: 'multi-select', valueKey: "new_department_id", width: 120 },
			        { key: "new_section", label: "Section", visible: true, filter: true, type: 'multi-select', valueKey: "new_section_id", width: 120 },
			        { key: "new_subsection", label: "Sub Section", visible: true, filter: true, type: 'multi-select', valueKey: "new_subsection_id", width: 120 },

			        { key: "onroll_non_ot", label: "Non OT On-roll", visible: true, filter: false, type: 'text', width: 80 },
			        { key: "onroll_ot", label: "OT On-roll", visible: true, filter: false, type: 'text', width: 80 },
			        { key: "onroll_total", label: "Total On-roll", visible: true, filter: false, type: 'text', width: 80 },

			        { key: "non_ot_emp", label: "Non OT Budget", visible: true, filter: false, type: 'input', width: 80 },
			        { key: "ot_emp", label: "OT Budget", visible: true, filter: false, type: 'input', width: 80 },
			        { key: "man_power", label: "Total Budget", visible: true, filter: false, type: 'text', width: 80 },
			        
			    ],
			    eff_message: null,
			    tableLoader: false,
      			showColumnMenu: false,
      			summary_expand: false,
                resultFlag: false,
                modifyFlag: false,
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
                // filters
		      	filters: {}, // applied
		      	filterTemp: {}, // temp when popover open
		      	showFilterFor: null,
		      	filteredRecords: [],
		      	/*summary:{
		      		total_non_ot: 0,
		      		total_ot: 0,
		      		total_budget: 0,
		      	},*/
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
            
        },
        watch: {
		  'fields.new_department_id'() {
		    this.fields.new_section_id = null;
		    this.fields.new_subsection_id = null;
		    if (this.resultFlag) this.applyAllFilters();
		  },
		  'fields.new_section_id'() {
		    this.fields.new_subsection_id = null;
		    if (this.resultFlag) this.applyAllFilters();
		  },
		  'fields.new_subsection_id'() {
		    if (this.resultFlag) this.applyAllFilters();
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
		    summary() {
		        return this.allRecords.reduce((acc, row) => {
		            acc.total_non_ot += Number(row.non_ot_emp) || 0;
		            acc.total_ot += Number(row.ot_emp) || 0;
		            acc.total_budget += Number(row.man_power) || 0;
		            acc.onroll_non_ot += Number(row.onroll_non_ot) || 0;
		            acc.onroll_ot += Number(row.onroll_ot) || 0;
		            acc.onroll_total += Number(row.onroll_total) || 0;
		            return acc;
		        }, {
		            total_non_ot: 0,
		            total_ot: 0,
		            total_budget: 0,
		            onroll_non_ot: 0,
		            onroll_ot: 0,
		            onroll_total: 0,
		        });
		    },
		    departmentOptions() {
		      const map = {};
		      this.attributes.department.forEach(r => {
		        if (r.hr_department_id != null && !map[r.hr_department_id])
		          map[r.hr_department_id] = { id: r.hr_department_id, name: r.hr_department_name || '(Blank)' };
		      });
		      return Object.values(map).sort((a, b) => String(a.name).localeCompare(String(b.name)));
		    },
		    sectionOptions() {
		      const rows = this.fields.new_department_id
		        ? this.attributes.section.filter(r => r.department_id == this.fields.new_department_id)
		        : this.attributes.section;
		      const map = {};
		      rows.forEach(r => {
		        if (r.hr_section_id != null && !map[r.hr_section_id])
		          map[r.hr_section_id] = { id: r.hr_section_id, name: r.hr_section_name || '(Blank)' };
		      });
		      return Object.values(map).sort((a, b) => String(a.name).localeCompare(String(b.name)));
		    },
		    subsectionOptions() {
		      let rows = this.attributes.subsection;
		      if (this.fields.new_department_id)
		        rows = rows.filter(r => r.department_id == this.fields.new_department_id);
		      if (this.fields.new_section_id)
		        rows = rows.filter(r => r.section_id == this.fields.new_section_id);
		      const map = {};
		      rows.forEach(r => {
		        if (r.hr_subsection_id != null && !map[r.hr_subsection_id])
		          map[r.hr_subsection_id] = { id: r.hr_subsection_id, name: r.hr_subsection_name || '(Blank)' };
		      });
		      return Object.values(map).sort((a, b) => String(a.name).localeCompare(String(b.name)));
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
        	
            isTextFilter(key) {
		      return ['id', 'name'].includes(key);
		    },
		    /* =====================
		       LOAD EMPLOYEES
		    ====================== */
		    async loadEmployees() {
		      
		      this.resultFlag = false;
		      this.modifyFlag = false;
		      this.eff_message = null;
		      if(this.fields.unit_id == null) {
		      	$.notify("Unit fields is required", "error");
		      	return ;
		      }
		      this.tableLoader = true;
		      try {
		        const res = await axios.get(
		          this.base_url + "/hr/operation/get-load-budget-section",
		          { params: this.fields }
		        );

		        const rows = Array.isArray(res.data.data)
		          ? res.data.data.map(r => ({ ...r }))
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
		    
			cellClass(row, colKey) {
			    return {
			      'cell-highlight':
			        (colKey === 'new_department' && row.change_bgcolor)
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

			applyAllFilters() {
			  let rows = [...this.allRecords];

			  // search panel cascade filters
			  if (this.fields.new_department_id)
			    rows = rows.filter(r => r.new_department_id == this.fields.new_department_id);
			  if (this.fields.new_section_id)
			    rows = rows.filter(r => r.new_section_id == this.fields.new_section_id);
			  if (this.fields.new_subsection_id)
			    rows = rows.filter(r => r.new_subsection_id == this.fields.new_subsection_id);

			  for (const key in this.filters) {
			    const filter = this.filters[key];
			    const col = this.main_columns.find(c => c.key === key);
			    if (!col) continue;

			    const valueKey = col.valueKey || key;

			    // TEXT FILTER (Employee ID, Name)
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
		    async updateBudget() {
				$('.app-loader').show();

				try {
				    const rsp = await axios.post(
				      this.base_url + "/hr/operation/budget-update",
				      {
				        employees: this.allRecords,
				        fields: this.fields
				      }
				    );

				    if (rsp.data && rsp.data.type) {
				      	$.notify(rsp.data.message || "Updated successfully", "success");

				      	// OPTIONAL: reset selection after save
				      	this.employee_ids = [];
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
			  const rows = this.hasActiveFilters ? this.filteredRecords : this.allRecords;
			  if (!rows.length) { $.notify("No data to export", "error"); return; }

			  const cols = this.visibleColumns;
			  const excelData = [];

			  excelData.push(cols.map(c => c.label));

			  rows.forEach(row => {
			    excelData.push(cols.map(c => row[c.key] ?? ''));
			  });

			  excelData.push([]);
			  excelData.push(['Total Rows:', rows.length]);

			  const ws = XLSX.utils.aoa_to_sheet(excelData);

			  cols.forEach((_, c) => {
			    const cell = XLSX.utils.encode_cell({ r: 0, c });
			    if (ws[cell]) {
			      ws[cell].s = {
			        fill: { patternType: "solid", fgColor: { rgb: "089BAB" } },
			        font: { bold: true, color: { rgb: "FFFFFF" } },
			        alignment: { vertical: "center", horizontal: "center" }
			      };
			    }
			  });

			  const totalRowIndex = excelData.length - 1;
			  const totalCell = XLSX.utils.encode_cell({ r: totalRowIndex, c: 0 });
			  if (ws[totalCell]) ws[totalCell].s = { font: { bold: true } };

			  const wb = XLSX.utils.book_new();
			  XLSX.utils.book_append_sheet(wb, ws, "Unit Budget");
			  XLSX.writeFile(wb, "unit-budget-data.xlsx");
			},

			pdfDownload() {
			  const rows = this.hasActiveFilters ? this.filteredRecords : this.allRecords;
			  if (!rows.length) { $.notify("No data to export", "error"); return; }

			  const cols = this.visibleColumns;

			  let tableRows = rows.map(row =>
			    `<tr>${cols.map(c => `<td>${row[c.key] ?? ''}</td>`).join('')}</tr>`
			  ).join('');

			  const html = `<!DOCTYPE html><html><head><meta charset="utf-8">
			  <title>Unit Budget Report</title>
			  <style>
			    body { font-family: Arial, sans-serif; font-size: 11px; margin: 16px; }
			    h3 { text-align: center; margin-bottom: 10px; }
			    table { width: 100%; border-collapse: collapse; }
			    th { background: #089bab; color: #fff; padding: 5px 7px; text-align: center; border: 1px solid #ccc; }
			    td { border: 1px solid #ccc; padding: 3px 6px; text-align: center; }
			    tr:nth-child(even) td { background: #f5f5f5; }
			    .summary-row td { font-weight: bold; background: #e0f7fa; }
			    @media print { @page { margin: 10mm; } }
			  </style></head><body>
			  <h3>Unit Budget Report</h3>
			  <table>
			    <thead><tr>${cols.map(c => `<th>${c.label}</th>`).join('')}</tr></thead>
			    <tbody>
			      ${tableRows}
			      <tr class="summary-row">
			        <td colspan="${cols.length}" style="text-align:right; padding:5px 8px;">
			          Total Rows: ${rows.length}
			        </td>
			      </tr>
			    </tbody>
			  </table>
			  <script>window.onload=function(){window.print();window.onafterprint=function(){window.close();};}<\/script>
			  </body></html>`;

			  const blob = new Blob([html], { type: 'text/html' });
			  const url = URL.createObjectURL(blob);
			  const win = window.open(url, '_blank', 'width=900,height=700');
			  win.onload = () => URL.revokeObjectURL(url);
			},

			resetColumns() {
			  this.main_columns.forEach(col => { col.visible = true; });
			},
			onChangeInput(row) {
				row.man_power = parseInt(row.ot_emp) + parseInt(row.non_ot_emp);
				row.change_bgcolor = 'bg-warning';
				this.modifyFlag = true;
			}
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
	  top: 53px;
	  right: 0; 
	  left: 0;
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
	.sticky-sec {
		position: sticky;
		top: 30px;
		z-index: 1;
	}
	.column-menu {
	  position: absolute;
	  top: 34px;
	  left: 0;
	  min-width: 200px;
	  background: #fff;
	  border: 1px solid #ddd;
	  border-radius: 6px;
	  box-shadow: 0 6px 18px rgba(0,0,0,0.12);
	  z-index: 1300;
	  padding: 0;
	  overflow: hidden;
	}
	.column-menu-header {
	  font-size: 12px;
	  font-weight: 600;
	  color: #555;
	  padding: 8px 12px;
	  background: #f7f7f7;
	  border-bottom: 1px solid #eee;
	}
	.column-menu-item {
	  display: flex;
	  align-items: center;
	  gap: 8px;
	  padding: 5px 12px;
	  font-size: 12px;
	  cursor: pointer;
	  color: #333;
	  margin: 0;
	}
	.column-menu-item:hover { background: #f0f9fa; }
	.column-menu-footer {
	  padding: 6px 12px;
	  border-top: 1px solid #eee;
	  background: #fafafa;
	}
</style>