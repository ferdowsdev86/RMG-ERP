<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
           <ul class="breadcrumb">
                <li>
                   <a :href="url+'/'" class="f-25"><i class="ace-icon fa fa-home home-icon"></i></a>
                </li>
                <li>
                 <div class="main-circle  ml-5">
                     <a @click="onClickOpenNav"><i class="las la-ellipsis-h f-25"></i></a>
                 </div>
                </li>
                <li>
                    <!-- <div id="unitShow" class="sidepanel production-sidepa">
                        <div class="row">
                            <div class="col p-0 mr-1">
                                
                                <a data-toggle="tooltip" @click="unitCheckAllBtn" data-placement="top" title="" data-original-title="ALL Unit" :class="unit_check_all === true?'nav-year-active':''" class="nav-year nav-year-all">
                                    ALL
                                </a>
                            </div>
                            <div class="col p-0 mr-1" v-for="(unit, key) in unitList">
                                
                                <a @click="unitChangeBtn(unit.id)" :class="['nav-year', { 'nav-year-active': fields.unit.includes(unit.id) && fields.unit.length !== unitList.length }]" data-toggle="tooltip" data-placement="top" title="" :data-original-title="unit.name">
                                   {{ unit.name }}
                                </a>
                            </div>
                        </div>
                    </div> -->
                </li>
                <li style="width:70%">
                    <div class="panel-body text-center">
                        <h4 class="text-primary"><i class="fa fa-file"></i> HR Dashboard Report</h4>
                    </div>
                </li>
           </ul>
       </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            
            <div class="month_selection">
                <input type="date" v-model="fields.report_date" class="form-control top-search-month" @input="onChangeDate" style="font-size: 18px; font-weight: bold;" />
            </div>
            <!-- section start -->
            <div class="row mt-2">
                <div class="col pr-1 pb-2">
                    <div class="card bg-primary-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-primary"><i class="las la-users"></i>
                                </div>
                                <div class="text-end">
                                    <h3 class="mb-0 text-primary">{{ load_data?.summary?.budget || 0 }}</h3>
                                    <h5 class="text-primary"> Budget</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col pr-1">
                    <div class="card bg-light-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-light1"><i class="las la-user-shield"></i>
                                </div>
                                <div class="text-end text-light1">
                                    <h3 class="mb-0 text-light">{{ load_data?.summary?.employees || 0 }}</h3>
                                    <h5 class="text-light"> On-Roll</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col pr-1 pb-2">
                    <div class="card bg-info-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-info"><i class="las la-file-powerpoint"></i>
                                </div>
                                <div class="text-end text-info1">
                                    <h3 class="mb-0 text-info1">{{ load_data?.summary?.present || 0 }}</h3>
                                    <h5 class="text-info1"> Present</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col pr-1 pb-2">
                    <div class="card bg-danger-subtle ">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-danger"><i class="las la-user-times"></i>
                                </div>
                                <div v-if="load_data?.summary?.night_absent > 0" class="text-center text-danger" style="border-right: 1px solid #ae6d6d; padding-right: 4px;">
                                    <h3 class="mb-0 text-danger">
                                        {{ load_data?.summary?.night_absent || 0 }}
                                    </h3>
                                    <h5 class="text-danger nowrap"> Night Shift</h5>
                                </div>
                                <div class="text-end text-danger">
                                    <h3 class="mb-0 text-danger">
                                        {{ load_data?.summary?.absent || 0 }}
                                    </h3>
                                    <h5 class="text-danger"> Absent</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col pr-1 pb-2">
                    <div class="card bg-dark-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-dark1"><i class="las la-user-minus"></i>
                                </div>
                                <div class="text-end text-white">
                                    <h3 class="mb-0 text-white">{{ load_data?.summary?.leave_holiday || 0 }}</h3>
                                    <h5 class="text-white"> Leave & Holiday</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col pr-1 pb-2">
                    <div class="card bg-warning-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-warning"><i class="las la-users-cog"></i>
                                </div>
                                <div class="text-end">
                                    <h3 class="mb-0 text-warning1">{{ load_data?.summary?.absent_percent || 0 }}</h3>
                                    <h5 class="text-warning1"> Absent %</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- section -->
            <div class="row">
                <div class="col-2 pr-0">
                    <div class="panel panel-info">
                        <!-- <div class="panel-heading"><h4>Department Wise Details</h4></div> -->
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white"><a @click="unitCheckAllBtn" data-placement="top" title="" data-original-title="ALL Unit">All Units</a></th>
                                            <th class="text-center bg-custom text-white">Budget</th>
                                            <th class="text-center bg-custom text-white">On-Roll</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr v-for="(unit, u) in unitList">
                                            <td class="text-center"><a @click="unitChangeBtn(unit.id)" :class="['nav-year', { 'nav-year-active': fields.unit.includes(unit.id) && fields.unit.length !== unitList.length }]">{{ unit.name || null }}</a></td>
                                            <td class="text-center">{{ load_data?.data?.unitWiseEmp[unit.id]?.budget || 0 }}</td>
                                            <td class="text-center">{{ load_data?.data?.unitWiseEmp[unit.id]?.employees || 0 }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>        
                        </div>
                    </div>
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Cost Analysis</h4></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white">&nbsp;</th>
                                            <th class="text-center bg-custom text-white">Emp.</th>
                                            <th class="text-center bg-custom text-white">Cost</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td class="text-center">On-Roll</td>
                                            <td class="text-center">{{ load_data?.summary?.employees || 0 }}</td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.total_salary) || 0 }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Present</td>
                                            <td class="text-center">{{ load_data?.summary?.present || 0 }}</td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.present_salary) || 0 }}</td>
                                        </tr>
                                        <tr class="table-danger">
                                            <td class="text-center">Absent</td>
                                            <td class="text-center">{{ load_data?.summary?.absent || 0 }}</td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.absent_salary) || 0 }}</td>
                                        </tr>
                                    </tbody>
                                </table>    
                            </div>        
                        </div>
                    </div>
                </div>
                <div class="col-3 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Employee by Business Unit</h4></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive" style="max-height: 280px;  overflow: auto">
                                <div ref="departmentChart" style="height: 500px; width: 100%;"></div>    
                            </div>        
                        </div>
                    </div>
                </div>
                <div class="col-3 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Employee by Location</h4></div>
                        <div class="panel-body">
                            <div ref="locationChart" style="height:260px; width:100%;"></div>
                            <div class="location-legend ms-3"></div>        
                        </div>
                    </div>
                </div>
                <div class="col-2 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Employee by Gender</h4></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                <!-- Female -->
                                  <div class="row align-items-center mb-3">
                                    <div class="col-3 text-center">
                                      <i class="las la-female gender-icon female"></i>
                                    </div>
                                    <div class="col-9">
                                      <h3 class="mb-0 text-female">
                                        {{ genderStats.female.percent }}%
                                      </h3>
                                      <small class="f-14">
                                        {{ genderStats.female.count }} Employees
                                      </small>
                                      <div class="fwb text-primary f-16">Female</div>
                                    </div>
                                  </div>
                                  <hr>
                                  <!-- Male -->
                                  <div class="row align-items-center">
                                    <div class="col-3 text-center">
                                      <i class="las la-male gender-icon male"></i>
                                    </div>
                                    <div class="col-9">
                                      <h3 class="mb-0 text-male">
                                        {{ genderStats.male.percent }}%
                                      </h3>
                                      <small class="f-14">
                                        {{ genderStats.male.count }} Employees
                                      </small>
                                      <div class="fwb text-primary f-16">Male</div>
                                    </div>
                                  </div>        
                            </div>        
                        </div>
                    </div>
                </div>
                <div class="col-2 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h5>Employee by OT/Non-OT</h5></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                <!-- OT -->
                                <div class="row align-items-center mb-3">
                                    <div class="col-3 text-center">
                                      <i class="las la-user-clock gender-icon ot"></i>
                                    </div>
                                    <div class="col-9">
                                      <h3 class="mb-0 text-ot">
                                        {{ otStats.ot.percent }}%
                                      </h3>
                                      <small class="f-14">
                                        {{ otStats.ot.count }} Employees
                                      </small>
                                      <div class="fwb text-primary f-16">OT</div>
                                    </div>
                                </div>
                                <hr>
                                  <!-- Non-OT -->
                                <div class="row align-items-center">
                                    <div class="col-3 text-center">
                                      <i class="las la-user gender-icon non-ot"></i>
                                    </div>
                                    <div class="col-9">
                                      <h3 class="mb-0 text-non-ot">
                                        {{ otStats.non_ot.percent }}%
                                      </h3>
                                      <small class="f-14">
                                        {{ otStats.non_ot.count }} Employees
                                      </small>
                                      <div class="fwb text-primary f-16">Non-OT</div>
                                    </div>
                                </div>
                            </div>        
                        </div>
                    </div>
                </div>
            </div>
            <!-- details -->
            <div class="row">
                <div class="col-12">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Department Wise Details</h4></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                <table class="table table-bordered" id="main-summary-table">
                                    <thead class="table-info">
                                        <tr>
                                            <th class="center vertical-align">Unit</th>
                                            <th class="center vertical-align">Department</th>
                                            <th class="center vertical-align">Section</th>
                                            <th class="center vertical-align">Sub-Section</th>
                                            <th class="center vertical-align">Employee</th>

                                            <th class="center vertical-align">OT</th>
                                            <th class="center vertical-align">Non OT</th>
                                            <th class="center vertical-align">Salary</th>
                                            <th class="center vertical-align">Present</th>
                                            <th class="center vertical-align">Absent</th>
                                            <th v-if="nightAllow" class="center vertical-align">Night Shift</th>
                                            <th class="center vertical-align nowrap">Holiday & Leave</th>
                                            <th class="center vertical-align">Absent%</th>
                                            <th class="center vertical-align nowrap">Salary Absent</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                      <template v-for="unitId in fields.unit">
                                        <template
                                          v-if="load_data?.data?.getDepartmentSummary?.[unitId]"
                                        >
                                          <template
                                            v-for="(dept, deptIndex) in load_data.data.getDepartmentSummary[unitId].data"
                                            
                                          >
                                            <template
                                              v-for="(sec, secIndex) in dept.data"
                                              
                                            >
                                              <tr
                                                v-for="(sub, subIndex) in sec.data"
                                                
                                              >

                                                <!-- UNIT -->
                                                <td
                                                  v-if="deptIndex === 0 && secIndex === 0 && subIndex === 0"
                                                  :rowspan="load_data.data.getDepartmentSummary[unitId].rowspan"
                                                  class="center align-middle"
                                                >
                                                  {{ load_data.data.getDepartmentSummary[unitId].unit_name }}
                                                </td>

                                                <!-- DEPARTMENT -->
                                                <td
                                                  v-if="secIndex === 0 && subIndex === 0"
                                                  :rowspan="dept.rowspan"
                                                  class="align-middle"
                                                >
                                                  {{ dept.department_name }}
                                                </td>

                                                <!-- SECTION -->
                                                <td
                                                  v-if="subIndex === 0"
                                                  :rowspan="sec.rowspan"
                                                  class="align-middle"
                                                >
                                                  {{ sec.section_name }}
                                                </td>

                                                <!-- SUB-SECTION -->
                                                <td>
                                                  {{ sub.subsection_name }}
                                                </td>

                                                <!-- EMPLOYEE -->
                                                <td class="text-right">
                                                  {{ sub.employee }}
                                                </td>

                                                <td class="text-center">{{ sub.ot }}</td>
                                                <td class="text-center">{{ sub.nonot }}</td>
                                                <td class="text-right">{{ numberFormat(sub.salary) }}</td>
                                                <td class="text-center">{{ sub.present }}</td>
                                                <td class="text-center">{{ sub.absent }}</td>
                                                <td v-if="nightAllow" class="text-center">{{ sub.night_absent }}</td>
                                                <td class="text-center">{{ sub.holiday_leave }}</td>
                                                <td class="text-center">{{ sub.absent_pct }}</td>
                                                <td class="text-right text-danger">{{ numberFormat(sub.absent_salary) }}</td>

                                              </tr>
                                            </template>
                                          </template>
                                        </template>
                                      </template>
                                    </tbody>
                                    <tfoot class="table-info">
                                        <tr>
                                            <th class="text-center" colspan="4">Total</th>
                                            <th class="text-center">{{ load_data?.summary?.employees || 0 }}</th>
                                            <th class="text-center">{{ otStats.ot.count }}</th>
                                            <th class="text-center">{{ otStats.non_ot.count }}</th>
                                            <th class="text-right">{{ numberFormat(load_data?.summary?.total_salary) || 0 }}</th>
                                            <th class="text-center">{{ load_data?.summary?.present || 0 }}</th>
                                            <th class="text-center">{{ load_data?.summary?.absent || 0 }}</th>
                                            <th v-if="nightAllow" class="text-center">{{ load_data?.summary?.night_absent || 0 }}</th>
                                            <th class="text-center">{{ load_data?.summary?.leave_holiday || 0 }}</th>
                                            <th class="text-center">{{ load_data?.summary?.absent_percent || 0 }}</th>
                                            <th class="text-right text-danger">
                                                {{ numberFormat(load_data?.summary?.absent_salary) || 0 }}
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>        
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</template>

<script>
import moment from 'moment';
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
import { GraphicComponent } from 'echarts/components';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent, GraphicComponent ]);

export default {
    name: "HrDashboardReport",
    components: {
        
    },
    props: ["attributes"],
    data() {
        return {
            url: window.location.origin,
            modalLoading:false,
            pageLoader: false,
            unitList: [],
            fields: {
                report_date: '',
                unit: [1,2,3],
            },
            load_data: {
                loader: true,
                data: {},
                summary: {}
            },
            
            unit_check_all: true,
            unitById:[]
        };
    },
    created() {
        this.unitList = this.attributes.unit_list;
        // this.unitById = this.unitList.reduce((o, u) => {
        //       o[u.id] = u;
        //       return o;
        //     }, {});
        this.fields.unit = this.unitList.map(unit => Number(unit.id));
        /*if(typeof this.attributes.report_date !== 'undefined') {
            this.fields.report_date = this.attributes.report_date;
        } else {
            var now = moment(new Date());
            var reportDate = moment(now).subtract(1, 'day');

            // Check if the day is Friday
            if (reportDate.format('ddd') === 'Fri') {
              reportDate = reportDate.subtract(1, 'day');
            }

            this.fields.report_date = reportDate.format('YYYY-MM-DD');

        }*/
        var now = moment(new Date());
        var reportDate = moment(now);

        // Check if the day is Friday
        if (reportDate.format('ddd') === 'Fri') {
          reportDate = reportDate.subtract(1, 'day');
        }

        this.fields.report_date = reportDate.format('YYYY-MM-DD');
        this.loadData()
    },
    mounted() {
        
    },
    computed: {
        genderStats() {
            const g = this.load_data.summary.gender || { Male: 0, Female: 0 };
            const total = g.Male + g.Female || 1;

            return {
              female: {
                count: g.Female,
                percent: ((g.Female / total) * 100).toFixed(0)
              },
              male: {
                count: g.Male,
                percent: ((g.Male / total) * 100).toFixed(0)
              }
            };
        },
        otStats() {
            const o = this.load_data.summary.ot || { ot: 0, non_ot: 0 };
            const total = o.ot + o.non_ot || 1;

            return {
              ot: {
                count: o.ot,
                percent: ((o.ot / total) * 100).toFixed(0)
              },
              non_ot: {
                count: o.non_ot,
                percent: ((o.non_ot / total) * 100).toFixed(0)
              }
            };
        },
        departmentSummary() {
            const deptMap = {};

            this.fields.unit.forEach(unit => {
              const unitDept = this.load_data.data?.unitWiseDepartment?.[unit];
              if (!unitDept) return;

              Object.values(unitDept).forEach(d => {
                if (!deptMap[d.name]) {
                  deptMap[d.name] = 0;
                }
                deptMap[d.name] += d.count || 0;
              });
            });

            // convert to sorted array (descending)
            return Object.entries(deptMap)
              .map(([name, count]) => ({ name, count }))
              .sort((a, b) => b.count - a.count);
        },
        locationSummary() {
            const map = {};

            this.fields.unit.forEach(unit => {
              const locations = this.load_data.data?.unitWiseLocation?.[unit];
              if (!locations) return;

              Object.values(locations).forEach(l => {
                if (!map[l.name]) {
                  map[l.name] = 0;
                }
                map[l.name] += l.count || 0;
              });
            });

            return Object.entries(map).map(([name, value]) => ({
              name,
              value
            }));
        },
        total_salary(){
            this.fields.unit.forEach(unit => {
                const unitDept = this.load_data.data?.unitWiseDepartment?.[unit];
                if (!unitDept) return;
                // console.log(unitDept);

                // Object.values(unitDept).forEach(d => {
                //     d.sec.forEach(c => {
                //         c.sub.forEach((sum, item) => {
                //             return sum + Number(item.ot || 0);
                //         });
                //     });
                // });
            });
        },
        nightAllow() {
          const today = new Date()
          const currentDate = today.toISOString().split('T')[0]
          const currentHour = today.getHours()

          return this.fields.report_date === currentDate && currentHour < 22
        }
    },
    methods: {
        urlEncode(){
            const params = new URLSearchParams(this.fields);
            return params.toString();
        },
        onClickOpenNav() {
            $('.iq-sidebar').addClass('sidebar-none');
            $('.iq-sidebar').removeClass('hide');
        },
        async loadData(){
            this.pageLoader = true;
            this.load_data.loader = true;
            await axios.get(this.url+'/hr/hr-all-summary-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_data.data = response.data.values;
                    this.load_data.loader = false;
                    this.pageLoader = false;
                    this.loadUnitLoadWiseData();
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_data.loader = false;
            })
        },
        loadUnitLoadWiseData() {
            if (this.fields.unit.length > 0) {
                const summary = {
                    employees: 0,
                    budget: 0,
                    total_salary: 0,
                    present_salary: 0,
                    absent_salary: 0,
                    present: 0,
                    absent: 0,
                    total_absent: 0,
                    night_absent: 0,
                    leave_holiday: 0,
                    absent_percent: 0,
                    // other
                    gender: {
                        Male: 0,
                        Female: 0
                    },
                    ot: {
                        ot: 0,
                        non_ot: 0
                    }
                };

                this.fields.unit.forEach(unit => {
                    const u = this.load_data.data?.unitWiseEmp[unit];
                    if (!u) return;

                    summary.employees      += u.employees || 0;
                    summary.budget         += parseInt(u.budget) || 0;
                    summary.total_salary   += u.total_salary || 0;
                    summary.present_salary += u.present_salary || 0;
                    summary.absent_salary  += u.absent_salary || 0;
                    summary.present        += u.present || 0;
                    summary.absent         += u.absent || 0;
                    summary.total_absent   += u.total_absent || 0;
                    summary.night_absent   += u.night_absent || 0;
                    summary.leave_holiday  += u.leave_holiday || 0;
                    /* ------------------------------
                     | Gender summary
                     * ------------------------------*/
                    const g = this.load_data.data?.unitWiseGender?.[unit];
                    if (g) {
                        summary.gender.Male += g.Male || 0;
                        summary.gender.Female += g.Female || 0;
                    }

                    /* ------------------------------
                     | OT / Non-OT summary
                     * ------------------------------*/
                    const ot = this.load_data.data?.unitWiseOtNonOt?.[unit];
                    if (ot) {
                        summary.ot.ot     += ot[1] || 0; // OT
                        summary.ot.non_ot += ot[0] || 0; // Non-OT
                    }
                });

                // IMPORTANT: recalculate percent (never sum percent)
                summary.absent_percent = summary.employees > 0
                    ? ((summary.absent / summary.employees) * 100).toFixed(2)
                    : 0;

                this.load_data.summary = summary;
            }
            // 
            this.$nextTick(() => {
              this.renderDepartmentChart();
            });
            // 
            this.$nextTick(() => {
              this.renderLocationChart();
            });
        },
        wrapLabel(text, maxLineLength = 16) {
          if (!text) return '';

          const words = text.split(' ');
          let lines = [];
          let current = '';

          words.forEach(word => {
            if ((current + ' ' + word).trim().length <= maxLineLength) {
              current = (current + ' ' + word).trim();
            } else {
              lines.push(current);
              current = word;
            }
          });

          if (current) lines.push(current);

          return lines.join('\n');
        },
        renderDepartmentChart() {
            const chart = echarts.init(this.$refs.departmentChart);
            const COLORS = [
              '#b5c86b', // olive
              '#6db57f', // green
              '#8dbc6f', // light green
              '#ffc94a', // yellow
              '#ff8a5b', // orange
              '#f2d046', // gold
              '#ffa64d', // orange soft
              '#ffd24a', // yellow soft
              '#ff8c5a'
            ];
          const departments = this.departmentSummary.map(d => ({
            name: d.name && d.name.trim() !== '' ? d.name : '(Blank)',
            value: d.count || 0
          }));

          const names = departments.map(d => d.name);
          const values = departments.map(d => d.value);

          chart.setOption({
            grid: {
              left: 220,
              right: 50,
              top: 20,
              bottom: 20
            },

            tooltip: {
              trigger: 'item',
              formatter: ({ name, value }) =>
                `<b>${name}</b><br/>Employees: ${value}`
            },

            xAxis: {
              type: 'value',
              splitLine: {
                show: true,
                lineStyle: {
                  color: '#e5e7eb'
                }
              },
              axisLabel: {
                // formatter: v => v.toLocaleString()
                show: false
              }
            },

            yAxis: {
              type: 'category',
              inverse: true,
              data: names,
              axisTick: { show: false },
              axisLine: { show: false },

              axisLabel: {
                align: 'right',
                width: 210,
                lineHeight: 18,
                overflow: 'truncate',
                formatter: v => v && v.trim() ? v : '(Blank)',
                color: '#6b7280',
                fontSize: 13
              }
            },

            // SCROLL SUPPORT
            /*dataZoom: [
                { type: 'inside', yAxisIndex: 0, start: 0, end: 40 },
                {
                  type: 'slider',
                  yAxisIndex: 0,
                  right: 0,
                  width: 14,
                  start: 0,
                  end: 40,
                  showDetail: false
                }
            ],*/

            series: [{
              type: 'bar',
              barHeight: 10,

              data: values.map((v, i) => ({
                value: v,
                itemStyle: {
                  // use COLORS array + hide tiny bars
                  color: v <= 1 ? 'transparent' : COLORS[i % COLORS.length]
                }
              })),

              label: {
                show: true,
                position: 'right',
                formatter: p => p.value.toLocaleString(),
                fontWeight: 'bold',
                color: '#374151'
              },

              itemStyle: {
                borderRadius: [0, 6, 6, 0]
              }
            }]
          });

          // 🔹 Resize safety
          window.addEventListener('resize', () => {
            chart.resize();
          });
        },
        renderLocationChart() {
          const chart = echarts.init(this.$refs.locationChart);

          chart.setOption({
            tooltip: {
              trigger: 'item',
              formatter: ({ name, value, percent }) =>
                `<b>${name}</b><br/>Employees: ${value}<br/>${percent}%`
            },

            legend: {
              orient: 'vertical',
              right: 10,
              top: 'middle',
              width: 140,
              icon: 'rect',
              itemWidth: 14,
              itemHeight: 14,
              itemGap: 14,
              textStyle: {
                fontSize: 14,
                color: '#374151'
              }
            },

            series: [{
              name: 'Employee by Location',
              type: 'pie',
              radius: ['35%', '80%'],
              center: ['32%', '50%'],
              avoidLabelOverlap: true,

              label: {
                show: true,
                position: 'inside',
                fontSize: 13,
                fontWeight: 'bold',
                color: '#fff',
                formatter: p => (p.percent >= 6 ? `${p.percent}%` : '')
              },

              labelLine: {
                show: false
              },

              data: this.locationSummary,

              itemStyle: {
                borderWidth: 2,
                borderColor: '#fff'
              }
            }]
          });

          // Center pin icon (aligned with donut)
          chart.setOption({
            graphic: {
              type: 'image',
              left: '26%',
              top: '50%',
              z: 10,
              // style: {
              //   image: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
              //   width: 36,
              //   height: 36
              // }
            }
          });
        },


        onChangeDate() {
            this.fields.unit = this.unitList.map(unit => Number(unit.id));
            this.unit_check_all = true;
            this.loadData();
        },
        unitChange() {
            this.unit_check_all = this.fields.unit.length === this.unitList.length;
            this.loadUnitLoadWiseData();
        },
        unitChangeBtn(unitId) {
            this.fields.unit = [unitId];
            this.unit_check_all = this.fields.unit.length === this.unitList.length;
            this.loadUnitLoadWiseData();
        },
        unitCheckAllBtn() {
            /*if(this.unit_check_all) {
                this.unit_check_all = false;
                this.fields.unit = [];
            } else {
                this.unit_check_all = true;
                this.fields.unit = this.unitList.map(unit => Number(unit.id));
            }*/
            this.unit_check_all = true;
            this.fields.unit = this.unitList.map(unit => Number(unit.id));
            this.loadUnitLoadWiseData();
        },
        unitCheckAll(event) {
            const isChecked = event.target.checked;

            if (isChecked) {
                this.unit_check_all = true;
                this.fields.unit = this.unitList.map(unit => Number(unit.id));

            } else {
                this.unit_check_all = false;
                this.fields.unit = [];
            }
            this.loadUnitLoadWiseData();
        },
        
    },
};
</script>
<style scoped>
    .table-bordered thead th, .table-bordered thead td {
        border-bottom-width: 1px;
    }
    .position-relative {
        position: relative !important;
    }
    .overlay {
        position: absolute;
        top: 5px;
        left: 5px;
        z-index: 1;
        width: 99%;
        height: 98%;
        background: #ccc;
        opacity: .6;
    }
    .panel-body {
        padding: 5px 5px;
    }
    .panel-heading {
        padding: 5px 15px;
    }
    .bg-custom {
        background: #0796a6;
        padding-left:5px;
        padding-right:5px;
    }
    .top-search-month{
        width: 200px;
        position: absolute;
        right: 0px;
        margin: 0 auto;
        right: 25px;
        margin-top: -43px;
    }
    .bg-primary-subtle {
        background-color: #ceebee !important;
        color: #089bab;
    }
    .bg-warning-subtle {
        background-color: #fce1d1 !important;
        color: #765b1a !important;
    }
    .bg-danger-subtle {
        background-color: #fbdddd !important;
        color: #eb5757;
    }
    .bg-info-subtle {
        background-color: #9eeaf9 !important;
        color: #089bab;
    }
    .bg-success-subtle {
        background-color: #20c997 !important;
        color: #089bab;
    }
    .bg-dark-subtle {
        background-color: #4dd2e1 !important;
        color: #fff;
    }
    .bg-light-subtle {
        background-color: #70afee !important;
        color: #fff;
    }
    .bg-dark1{
        background-color: #089bab !important;
    }
    .bg-light1 {
        background-color: #05519d !important;
    }
    .card-body {
        padding: 1rem;
    }
    .card-icon i{
        font-size: 40px;
        padding: 7px;
    }

    .bg-custom1 {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
    }
    .production-sidepa {
        margin-left: .5rem !important;
    }
    .efficiency-section {
        min-height: 224px;
    }
    .col-sm-3-5 {
        flex: 0 0 31%;
        max-width: 31%;
    }
    .col-sm-4-5 {
        flex: 0 0 35.65%;
        max-width: 35.65%;
    }
    .prod-min-height {
        min-height: 330px;
    }
    @media (max-width: 479px) {
        .prod-min-height {
            min-height: 70px;
        }
        .col-sm-3-5 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        .col-sm-4-5 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        .right-modal-width {
            width: 93% !important;
        }
        .top-search-month {
            width: 150px;
            position: absolute;
            margin: 0 auto;
            right: 25px;
            z-index: 1;
            top: 10px;
        }
        .production-sidepa {
            margin-left: 0rem !important;
            margin-bottom: 10px;
        }
        .efficiency-section {
            min-height: 135px;
        }
    }
    .breadcrumb {
        padding: 0.2rem 0.7rem;
        margin-bottom: 0px;

    }
   .breadcrumb>li+li:before {
      display: none;
    }
    .nav-year {
        border-radius: 5px;
        min-width: 65px;
        text-align: center;
    }
    .table-head-menu {
        font-size: 16px;
        padding: 5px;
    }
    .panel {
        border-radius: 7px;
    }
    .table-indigo {
        /*background-color: #b792ff;*/
        background-color: #bfa8ea;
        color: #fff;
        border: 1px solid #b188ff !important;
    }
    .middle-tr td {
        padding-top: 5px;
        padding-bottom: 5px;
    }
    .relative_section {
        position: relative
    }
    .nav-year-active {
        background: #0db5c8;
        background: -moz-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: -webkit-linear-gradient(left, #0db5c8 0, #089bab 100%);
        background: -o-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -ms-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        color: #fff !important;
    }
    .nav-year-all:hover {
        background: unset !important;
        color: unset !important;
    }
    .nav-year-all-default {
        background: unset;
        color: #fff;
        border-color: #d3d3d3;
    }
    .nav-year-all-default:hover {
        background: #0db5c8;
        background: -moz-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: -webkit-linear-gradient(left, #0db5c8 0, #089bab 100%);
        background: -o-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -ms-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        border-color: #027581;
    }
    .text-warning {
        --bs-text-opacity: 1;
        color: rgba(var(--bs-warning-rgb), var(--bs-text-opacity)) !important;
    }
    .echarts-mark-line path {
      stroke: red !important;
    }
    .row {
        margin-left: 0px;
        margin-right: 0px;
    }
    .bg-light-success-subtle {
        background-color: #bbf2d5db !important;
        color: #089bab;
    }
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .sticky-head-sec {
        position: sticky;
        top: 28px;
        background: #c3c3c3;
    }
    .text-black1{
        color: #3d3d3d !important;
    }

    .text-uppercase {
        text-transform: uppercase;
    }

    .gap-x-5 {
        column-gap: calc(var(--spacing) * 5);
    }
    .items-baseline {
        align-items: baseline;
    }
    .text-balance {
        text-wrap: balance;
    }
    .bg-stroke {
        background-color: #dddddd;
    }
    .flex-1 {
        flex: 1;
    }
    .h-px {
        height: 1px;
    }
    .block {
        display: block;
    }
    .nav-year-heading {
        border-radius: 5px;
        width: 100%;
        text-align: center;
        border: 1px solid #a0b6b9;
        box-shadow: 2px 2px 6px 2px #ccc;
        background: #0db5c8;
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        color: #fff !important;
    }
    .nav-year-heading .text-balance {
        color: #067581;
    }
    .sticky-head-dark {
        position: sticky;
        top: 0;
        background: #343a40;
        color: #fff;
    }
    .top-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .percentage {
      font-size: 17px;
      font-weight: bold;
      color: #003366;
      flex-shrink: 0;
      margin-right: 10px;
    }

    .mini-chart {
      width: 100%;
      height: 50px;
      flex-grow: 1;
    }

    .target-row {
      display: flex;
      justify-content: space-between;
      width: 100%;
      margin-top: 5px;
      align-items:center;
    }

    .target-label {
      background: #fff6a0;
      padding: 2px 7px;
      border-radius: 4px;
      font-size: 13px;
      color: #555;
      width:57%;
      border: 1px solid #dedede;
    }

    .target-label span {
      color: red;
      font-weight: bold;
    }
    .change-box {
      color: #fff;
      font-weight: bold;
      border-radius: 4px;
      padding: 1px 12px;
      display: flex;
      align-items: center;
      width:40%;
    }

    .change-box i {
      font-style: normal;
      font-size: 14px;
    }
    .month-btn{
        font-size: 10px;
        font-weight: bold;
        white-space: nowrap;
    }

    .gender-card {
      background: #f7f7f7;
      border-radius: 12px;
      padding: 15px;
    }

    .gender-icon {
      font-size: 48px;
    }

    .female {
      color: #0b7285;
    }

    .male {
      color: #c9b000;
    }

    .ot {
      color: #0b7285;
    }

    .non-ot {
      color: #c9b000;
    }

    .text-female,
    .text-ot {
      color: #0b7285;
      font-weight: bold;
    }

    .text-male,
    .text-non-ot {
      color: #c9b000;
      font-weight: bold;
    }
</style>
