<template>
    <div>
        <div class="row mb-4">

            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <v-select required v-model="$parent.fields.unit_id" :options="$parent.hr_units"
                            label="hr_unit_short_name" @input="$parent._getFloors"
                            :reduce="unit=>unit.hr_unit_id" id="unit_id"
                            placeholder="Type to search unit ...">
                        <template slot="no-options">
                            Type to search unit ...
                        </template>
                    </v-select>
                    <label for="unit_id">Unit <span
                        class="text-danger">*</span></label>
                    <small v-if="$parent.errors.unit_id"
                        class="text-danger">{{ $parent.errors.unit_id[0] }}</small>
                </div>
            </div>

            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <v-select required v-model="$parent.fields.opr_id" :options="$parent.allowed_operation" label="label" :reduce="opr=>opr.value" id="opr_type" @input="$parent._getFloors" placeholder="Type to search operation type ...">
                        <template slot="no-options">
                            Type to search operation type
                        </template>
                    </v-select>
                    <label for="opr_type">Operation Type <span
                        class="text-danger">*</span></label>
                </div>
            </div>

            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label">
                    <input
                        type="date"
                        v-model="$parent.fields.production_date"
                        class="report_date datepicker form-control"
                        id="production_date"
                        placeholder="Y-m-d"
                        autocomplete="off"
                        @change="$parent.errors.production_date = []"
                        required
                    />
                    <label for="from_date">Production Date <span
                        class="text-danger">*</span></label>
                    <small v-if="$parent.errors.production_date"
                        class="text-danger">{{
                            $parent.errors.production_date[0]
                        }}</small>
                </div>
            </div>

            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <v-select required v-model="$parent.fields.floor_id" :options="$parent.floors"
                            label="hr_floor_name" @input="$parent.getFloorLines"
                            :reduce="floor=>floor.hr_floor_id" id="unit_floor"
                            placeholder="Type to search unit floor ...">
                        <template slot="no-options">
                            Type to search unit floor ...
                        </template>
                    </v-select>
                    <label for="unit_floor">Unit Floors </label>
                    <small v-if="$parent.errors.floor_id"
                        class="text-danger">{{ $parent.errors.floor_id[0] }}</small>
                </div>
            </div>

            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <v-select required v-model="$parent.fields.shift_id" :options="[{'label': 'Day', 'value': 1}, {'label': 'Night', 'value': 2}]"
                            label="label"
                            :reduce="item => item.value" id="shift"
                            placeholder="Select a Shift">
                        
                    </v-select>
                    <label for="unit_floor">Shift </label>
                    <small v-if="$parent.errors.shift_id"
                        class="text-danger">{{ $parent.errors.shift_id[0] }}</small>
                </div>
            </div>
            <div class="col-sm-12 col-md-2 px-1">
                <div class="form-group m-0 has-float-label select-search-group">
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Generate" @click="$parent.generate">
                        Generate
                    </a>
                </div>
            </div>
            </div>

            <div class="row mt-4">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th colspan="3">&nbsp;</th>
                        <th class="day-shift text-center" colspan="4" v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 1">Day</th>
                        <th class="night-shift text-center" colspan="4" v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 2">Night</th>
                    </tr>
                    <tr>
                        <th>Serial</th>
                        <th>Line</th>
                        <th>Floor</th>
                        <template v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 1">
                            <th>Target Hour <small style="color: red">*</small></th>
                            <th>Floor Line Target</th>
                            <th>{{ $parent.fields.opr_id == 2 ? 'Worker In Intial Hr' : 'Actual Number of Worker' }}</th>
                            <th v-if="$parent.fields.opr_id == 2">Man Hour</th>
                            <th v-else>Actual Hour</th>
                        </template>
                        
                        <template v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 2">
                            <th class="night">Target Hour <small style="color: red">*</small></th>
                            <th class="night">Floor Line Target</th>
                            <th class="night">{{ $parent.fields.opr_id == 2 ? 'Worker In Intial Hr' : 'Actual Number of Worker' }}</th>
                            <th class="night" v-if="$parent.fields.opr_id == 2">Man Hour</th>
                            <th class="night" v-else>Actual Hour</th>
                        </template>
                    </tr>
                    <!-- <tr v-if="$parent.fields.shift_id == null">
                        <th colspan="3">&nbsp;</th>
                        <th>Day</th>
                        <th>Night</th>
                        <th>Day</th>
                        <th>Night</th>
                        <th>Day</th>
                        <th>Night</th>
                        <th>Day</th>
                        <th>Night</th>
                        <th>&nbsp;</th>
                    </tr> -->
                </thead>

                <tbody>
                    <template v-if="$parent.fields.lines_for_target.length > 0">
                        <template v-for="(line, k) in $parent.fields.lines_for_target" >
                            <tr :key="k">
                                <td>{{ k + 1 }}</td>
                                <td>{{ line.hr_line_name }}</td>
                                <td>{{ line.hr_floor_name }}</td>

                                <td style="width: 200px; position: relative;" v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 1">
                                    <input :style="parseInt($parent.fields.lines_for_target[k].day_target_hour) > 0 && ($parent.fields.lines_for_target[k].day_floor_quantity == null || $parent.fields.lines_for_target[k].day_floor_quantity == '' || $parent.fields.lines_for_target[k].day_floor_quantity == undefined) ? 'width: 40%' : ''" class="form-control" v-model="$parent.fields.lines_for_target[k].day_target_hour">
                                    <span style="position: absolute; top: 10px; right: 15px;" v-if="parseInt($parent.fields.lines_for_target[k].day_target_hour) > 0 && ($parent.fields.lines_for_target[k].day_floor_quantity == null || $parent.fields.lines_for_target[k].day_floor_quantity == '' || $parent.fields.lines_for_target[k].day_floor_quantity == undefined)"><input type="checkbox" v-model="$parent.fields.lines_for_target[k].day_production_without_target" checked> WOP</span>
                                </td>
                                <template v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 1">
                                    <td style="width: 200px" v-if="$parent.fields.opr_id == 1 || $parent.fields.opr_id == 9">
                                        <input class="form-control" style="float: left;"  v-model="$parent.fields.lines_for_target[k].day_floor_quantity">
                                    </td>
                                    <td style="width: 200px" v-else>
                                        <input class="form-control" style="float: left; width: 65%;" readonly v-model="$parent.fields.lines_for_target[k].day_floor_quantity">
                                        <button type="button" style="float: right;" @click="openStyleModal(line, k, 'day')" class="btn btn-sm btn-success pull-center">
                                            <i style="font-size: 20px;" class="las la-plus-square"></i>
                                        </button>
                                    </td>
                                </template>
                                <td style="width: 200px" v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 1">
                                    <input class="form-control"  v-model="$parent.fields.lines_for_target[k].day_actual_worker" @input="updateManHrs(line, k)" :disabled="$parent.fields.lines_for_target[k].day_id != null">
                                </td>
                                <template v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 1">
                                    <td style="width: 200px;" v-if="$parent.fields.opr_id == 2">
                                        {{ line.day_total_man_hrs??0 }}
                                    </td>
                                    <td v-else style="width: 200px">
                                        <input class="form-control" v-model="$parent.fields.lines_for_target[k].day_actual_hour">
                                    </td>
                                </template>

                                <td style="width: 200px; position: relative;" v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 2">
                                    <input :style="parseInt($parent.fields.lines_for_target[k].night_target_hour) > 0 && ($parent.fields.lines_for_target[k].night_floor_quantity == null || $parent.fields.lines_for_target[k].night_floor_quantity == '' || $parent.fields.lines_for_target[k].night_floor_quantity == undefined) ? 'width: 40%' : ''" class="form-control" v-model="$parent.fields.lines_for_target[k].night_target_hour">
                                    <span style="position: absolute; top: 10px; right: 15px;" v-if="parseInt($parent.fields.lines_for_target[k].night_target_hour) > 0 && ($parent.fields.lines_for_target[k].night_floor_quantity == null || $parent.fields.lines_for_target[k].night_floor_quantity == '' || $parent.fields.lines_for_target[k].night_floor_quantity == undefined)"><input type="checkbox" v-model="$parent.fields.lines_for_target[k].night_production_without_target" checked> WOP</span>
                                </td>
                                <template v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 2">
                                    <td style="width: 200px" v-if="$parent.fields.opr_id == 1 || $parent.fields.opr_id == 9">
                                        <input class="form-control" style="float: left;"  v-model="$parent.fields.lines_for_target[k].night_floor_quantity">
                                    </td>
                                    <td style="width: 200px" v-else>
                                        <input class="form-control" style="float: left; width: 65%;" readonly v-model="$parent.fields.lines_for_target[k].night_floor_quantity">
                                        <button type="button" style="float: right;" @click="openStyleModal(line, k, 'night')" class="btn btn-sm btn-success pull-center">
                                            <i style="font-size: 20px;" class="las la-plus-square"></i>
                                        </button>
                                    </td>
                                </template>
                                <td style="width: 200px" v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 2">
                                    <input class="form-control"  v-model="$parent.fields.lines_for_target[k].night_actual_worker" @input="updateManHrs(line, k)" :disabled="$parent.fields.lines_for_target[k].night_id != null">
                                </td>
                                <template v-if="$parent.fields.shift_id == null || $parent.fields.shift_id == 1">
                                    <td style="width: 200px;" v-if="$parent.fields.opr_id == 2">
                                        {{ line.night_total_man_hrs??0 }}
                                    </td>
                                    <td v-else style="width: 200px">
                                        <input class="form-control" v-model="$parent.fields.lines_for_target[k].night_actual_hour">
                                    </td>
                                </template>
                                
                            </tr>
                        </template>
                    </template>
                    <template v-else>
                        <tr>
                            <td colspan="10" class="text-center">No Lines Found</td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <!-- <div class="form-group m-0 has-float-label select-search-group">
                <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Generate line target" @click="$parent.generateLineTarget">
                    Save
                </a>
            </div> -->
        </div>
        <!-- Show style Modal -->
          <transition name="slide">
            <div v-if="displayStyleForm" class="custom-offcanvas">
                <div class="offcanvas-header d-flex justify-between items-center p-3 border-bottom">
                    <button type="button" class="btn-close" @click="closeStyleModal" aria-label="Close"> <i class="las la-chevron-circle-right" style="margin: -3px 10px 0px 0px; font-size: 28px;"></i> </button>
                    <h5 class="offcanvas-title">Style Lists</h5>
                </div>
                <div class="offcanvas-body p-3">
                    <form v-if="styleloading" id="report-section-container">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <form v-else>
                        <!-- <input type="text" v-model="style_id" @input="searchStyle" placeholder="Search Style" class="form-control" />
                        <button type="button" @click="searchStyle" class="btn btn-primary">Search</button> -->
                        <div class="input-group" v-if="!newStyleSerchView">
                            <input type="text" v-model="style_id" @input="searchStyle" placeholder="Search Style" class="form-control" />
                            <div class="input-group-append">
                                <button type="button" @click="newStyleSerch" class="btn btn-primary p-0">
                                <i class="las la-plus-square" style="font-size: x-large;padding: 4px;"></i>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2" v-if="newStyleSerchView">
                            <v-select
                                v-model="styleNameGet"
                                :filterable="false"
                                :options="stylesDatas"
                                label="stl_no_name"
                                :reduce="style => style.stl_id"
                                @input="onStyleAdd"
                                @search="onSearchStyle"
                                id="style_id"
                                placeholder="Type to search style..."
                                >
                                <template #no-options>
                                    Type at least 3 characters to search style ...
                                </template>
                            </v-select>
                            <!-- <input type="text" v-model="styleData.style_id"  placeholder="Search Style"  class="form-control" /> -->
                            <!-- <v-select v-model="styleNameGet" :filterable="false" :options="stylesDatas" label="e_stl_no"
                                                :reduce="style=>style.stl_id" @search="onSearchStyle" id="employee_id" placeholder="Type to search style ...">
                                <template slot="no-options">
                                Type to search style ...
                                </template>
                            </v-select> -->
                            <!-- <label for="employee_id">Employee ID</label> -->
                            <input type="text" v-model="styleData.lines_style_for_target" placeholder="Style Target" class="form-control text-center" style="margin-left: 2px; margin-right: 2px; width: 72px;"/>

                            <button type="button" @click="addStyle(styleData, lineData)" class="btn btn-primary d-flex align-items-center justify-content-center" style="height: 38px;    padding-left: 2px; padding-right: 2px;margin-left: 2px; margin-right: 2px;">
                               <i class="las la-arrow-circle-up" style="font-size: x-large;"></i>
                            </button>

                            <button type="button" @click="backStyleSerch" class="btn btn-primary d-flex align-items-center justify-content-center" style="height: 38px; padding-left: 2px; padding-right: 2px;margin-left: 2px; margin-right: 2px;">
                                <i class="las la-undo"></i>
                            </button>
                        </div>

                        <h4 class="capilize">Floor: {{ lineData.hr_floor_name }}</h4>
                        <table class="table table-bordered table-hover table-head">
                            <thead data-v-36abebfb>
                                <tr class="table-active text-center">
                                    <th data-v-36abebfb="" class="capitalize cursor-pointer text-center" style="width: 100px;padding: 12px !important; font-size: 12px !important;">Style</th>
                                    <th data-v-36abebfb="" class="capitalize cursor-pointer text-center" style="width: 100px;padding: 12px !important; font-size: 12px !important;">Line Style Target</th>
                                </tr>
                            </thead>
                               <tbody>
                                <!-- Line Header Row -->
                                <tr class="type-active" style="background: #e8e6d3;">
                                    <td colspan="10">
                                    <h4 class="capitalize">Line: {{ lineData.hr_line_name }}</h4>
                                    <input type="hidden" v-model="lineData.hr_floor_id" class="form-control" />
                                    <input type="hidden" v-model="lineData.hr_line_id" class="form-control" />
                                    </td>
                                </tr>
                                <!-- Style List Row -->
                                <template v-if="result_data_all && result_data_all.length">
                                    <tr v-for="(styleData, fk) in result_data_all" :key="`style-${fk}`">
                                        <td>{{ styleData.e_stl_no }}</td>
                                        <td>
                                            <input type="hidden" v-model="styleData.stl_id" class="form-control" />
                                            <input type="hidden" v-model="styleData.hr_line_id" class="form-control" />
                                            <input type="hidden" v-model="styleData.hr_line_floor_id" class="form-control" />
                                            <input
                                            type="text"
                                            v-model="styleData.lines_style_for_target"
                                            class="form-control"
                                            placeholder="Style Target"
                                            />
                                        </td>
                                    </tr>
                                </template>
                                </tbody>
                            </table>
                    </form>
                </div>
                <div class="offcanvas-footer p-3 border-top"  style="position: fixed; bottom: 0px; background: #fff; width: 100%; padding: 6px 16px !important;">
                    <button type="button" style="width: 12%;" class="btn btn-secondary" @click="closeStyleModal">Close</button>
                    <button type="button" style="width: 12%;" class="btn btn-primary" @click="saveStyleTarget(result_data_all)">Save</button>
                </div>
            </div>
         </transition>

        <!-- Show Hourly Output Modal -->
        <div v-if="$parent.fields.opr_id == 2" class="modal fade apps-modal" id="hourVsWorkerModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 75%; left: 8%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <button type="button" class="close" @click="closeHourVsWorkerModal" aria-label="Close"><i
                            class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <div v-if="loading" class="animationLoading">
                            <div id="container-loader">
                                <div id="one"></div>
                                <div id="two"></div>
                                <div id="three"></div>
                            </div>
                            <div id="four"></div>
                            <div id="five"></div>
                            <div id="six"></div>
                            <div id="seven"></div>
                        </div>
                        <template v-else>
                            <table class="table table-borderless" v-if="line">
                                <thead>
                                    <tr>
                                        <th>N<sup>th</sup> Hour</th>
                                        <th>Workers</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(i, k) in line.man_hrs" :key="k">
                                        <td>
                                            <input type="number" class="form-control" step="1" v-model="$parent.fields.lines_for_target[key].man_hrs[k].hour" @input="hourChange(key, k)">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" step="1" v-model="$parent.fields.lines_for_target[key].man_hrs[k].worker" @input="hourChange(key, k)">
                                        </td>
                                        <td>
                                            {{ $parent.fields.lines_for_target[key].man_hrs[k].calcTex }}
                                        </td>
                                        <td>
                                            <a v-if="k != 0" @click="removeHourWorkerRow(key, k)">
                                                <i class="las la-minus-square" style="font-size: 40px;"></i>
                                            </a>
                                            <a @click="addNewHourWorkerRow()" v-if="k == line.man_hrs.length - 1">
                                                <i class="las la-plus-square" style="font-size: 40px;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr style="border-top: 1px solid #ccc;">
                                        <td colspan="2" class="text-right">Total</td>
                                        <td>{{ totalManHrs }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <a @click="closeHourVsWorkerModal()" class="btn btn-sm btn-success" style="position: absolute; right: 20px; bottom: 20px;">Close</a>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "TargetFormComponents",
    data() {
        return {
            loading: false,
            styleloading: false,
            newStyleSerchView: false,
            line: null,
            key: null,
            displayStyleForm: false,
            lineData: [],
            styleNameGet: '',
            lineLists: [],
            result_data: [],
            stylesDatas: [],
            result_data_all: [],
            result_data_allList: [],
            closed_po: [],
            exported_po: [],
            style_id: null,
            outside_production: [],
            isAllFloorActive: false,
            styleData:{
                lines_style_for_target:0,
                hr_line_id:0,
                hr_line_floor_id:0,
                hr_floor_id:0,
                style_id:0,
            },
            availableColumn: [
                { name: 'LINE', isVisible: true },
                { name: 'STYLE', isVisible: true },
                { name: 'COLOR', isVisible: true },
                { name: 'TOTAL IN', isVisible: true },
                { name: 'PROD.', isVisible: true },
                { name: 'TOTAL PROD.', isVisible: true },
                { name: 'WIP', isVisible: true }
            ],
            fields:{
                unit_id: null,
                opr_id: null,
                production_date: null,  
                floor_id: null,
                status: null,
                hour: null,
                floors: [],
                with_color: null,  
                grp_by: [],
                mode: null,
            },
            openStyleModalShift: null,
        }
    },
    created() {
        // console.log(this.$parent.fields.lines_for_target[key]);
    },
    computed: {
        totalManHrs() {
            let calc = this.$parent.fields.lines_for_target[this.key].man_hrs.reduce((a, b) => parseFloat(a) + parseFloat(b.calcResMin), 0);
            let total = 0
            this.$parent.fields.lines_for_target[this.key].man_hrs.map(hr => {
                total += hr.calcResMin
            });

            let calcInHr = parseFloat(total/60);
            let splitedCalcInHr = calcInHr.toString().split('.');
            let remainingDicimalHrPart = calcInHr - parseInt(splitedCalcInHr[0]);
            let minPart = (parseFloat(remainingDicimalHrPart) * 60).toFixed(0);
            
            let _total = splitedCalcInHr[0] + '.' + minPart;
            this.$parent.fields.lines_for_target[this.key].total_man_hrs = _total;
            
            return _total;
        }
    },
    methods: {
        highlight(text) {
            if (!this.search) return text;
            const pattern = new RegExp(`(${this.escapeRegex(this.search)})`, "gi");
            return text.replace(pattern, `<mark style="font-size: 22px; background-color: #fad61a;">$1</mark>`);
        },
        newStyleSerch() {
            this.newStyleSerchView = true;
        },
        onSearchStyle(search, loading) {
            console.log("Search Term:", search);

            if (search.length >= 3) {
                this.stylesDatas = [];
                loading(true);

                axios.post(`/production-tracking/style-wise-finish-hourly-production/style-search`, { search: search })
                    .then(response => {
                        console.log("Search Result:", response.data);
                        this.stylesDatas = response.data;
                    })
                    .catch(error => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }
        },
        backStyleSerch() {
            this.newStyleSerchView = false;
        },
        onStyleAdd(stl_id) {
            this.styleData.stl_id = stl_id;
            const selected = this.stylesDatas.find(style => style.stl_id === stl_id);
            this.styleData.e_stl_no = selected.e_stl_no;
        },
        addStyle(styleData) {
            this.result_data_allList.push({
                    e_stl_no: styleData.e_stl_no ?? null,
                    lines_style_for_target: styleData.lines_style_for_target,
                    po_id: styleData.po_id ?? null,
                    stl_id: styleData.stl_id,
                });
            
            this.result_data_all = this.result_data_allList.sort((a, b) => b.lines_style_for_target - a.lines_style_for_target);
            this.styleNameGet = '';
            this.styleData.lines_style_for_target = 0;
        },

       // updateStyleTarget(styleData) {
            // alert('update');
            // console.log(styleData);
            // this.styleData.push({
            //     lines_style_for_target: styleData.lines_style_for_target,
            //     hr_line_id: styleData.hr_line_id,
            //     hr_line_floor_id: styleData.hr_line_floor_id,
            //     hr_floor_id: styleData.hr_floor_id,
            // });
        //},
        openStyleModal(row, key, shift = 'day') {
            this.openStyleModalShift = shift;
            this.key = key;
            this.displayStyleForm = true;
            this.lineData = row;
            this.fields.unit_id = this.$parent.fields.unit_id;
            this.fields.opr_id = this.$parent.fields.opr_id;
            this.fields.production_date = this.$parent.fields.production_date;
            this.fields.status = 'Out';
            this.fields.hour = row.target_hour;
            this.fields.floors = [row.hr_floor_id];
            this.fields.hr_line_id = row.hr_line_id;
            this.fields.with_color = 'true';
            this.fields.grp_by = ['hr_line_floor_id','hr_line_id', 'lsc_key'];
            this.fields.mode = 'all_mode';
            this.loadProductions(shift);
            this.styleData = {
                lines_style_for_target:0,
                hr_line_id:0,
                hr_line_floor_id:0,
                hr_floor_id:0,
                shift: shift
            };
        },
        closeStyleModal() {
            this.openStyleModalShift = null;
            this.displayStyleForm = false;
        },
       saveStyleTarget(data){ 
        // let result_data = Object.values(data);   
        // const allValues1 = result_data.flatMap(item => item.values); 
        // const allValues2 = allValues1.flatMap(item => item.values); 
        // const allValues = allValues2.flatMap(item => item.values); 
        // console.log(allValues);
        let stylesTarget = data.filter(item =>
            item.lines_style_for_target !== null &&
            item.lines_style_for_target !== "0" &&
            item.lines_style_for_target !== 0 &&
            item.lines_style_for_target !== "" &&
            item.lines_style_for_target !== undefined
        );  
        // console.log(stylesTarget)

        this.styleData = [];
        let totalQtys = 0;

        stylesTarget.forEach(item => {
            totalQtys += parseFloat(item.lines_style_for_target); 
            this.styleData.push({
                lines_style_for_target: item.lines_style_for_target,
                hr_line_id: item.hr_line_id || 0,
                hr_line_floor_id: item.hr_line_floor_id || 0,
                style_id: item.stl_id || 0,
                'stl_no': item.e_stl_no
            });
        });

        if (this.openStyleModalShift == 'day') {
            this.$parent.fields.lines_for_target[this.key].day_floor_quantity = totalQtys;
            this.$parent.fields.lines_for_target[this.key].day_lines_style_for_target = this.styleData;
        }

        if (this.openStyleModalShift == 'night') {
            this.$parent.fields.lines_for_target[this.key].night_floor_quantity = totalQtys;
            this.$parent.fields.lines_for_target[this.key].night_lines_style_for_target = this.styleData;
        }
        
        this.closeStyleModal();

       },
        openModalStyle() {
            this.$parent.openModalStyle();
        },
        searchStyle() {
            const keyword = this.style_id.toLowerCase();
            this.result_data_all = this.result_data_allList.filter(item =>
                item.e_stl_no.toLowerCase().includes(keyword)
            );
        },

        loadProductions(shift = 'day') {
            let flag = 0;
            let self = this;

            if (this.fields.unit_id === null) {
                flag = 1;
            }
            if (this.fields.opr_id === null) {
                flag = 1;
            }
            if (this.fields.production_date === null) {
                flag = 1;
            }
            if (flag === 0) {
                this.isAllFloorActive = false;
                this.original_result_data = null;
                this.result_data_all = [];
                this.result_data = [];
                this.closed_po = [];
                this.exported_po = [];
                this.outside_production = [];
                this.styleloading = true;
                let result_data_all = null;
                
                axios.get('/production-tracking/style-wise-finish-hourly-production/create-list', {
                        params: { 
                            ...self.fields, 
                            shift 
                        }
                    })
                    .then(response => {
                            this.result_data_all = response.data;
                            this.result_data_allList = response.data;
                        // console.log(response.data);
                            // let result_data = Object.values(response.data);   
                            // const allValues1 = result_data.flatMap(item => item.values); 
                            // const allValues2 = allValues1.flatMap(item => item.values); 
                            // const dataList = allValues2.flatMap(item => item.values); 
                            // const result = [];
                            // const seen = new Set();
                            // dataList.forEach(item => {
                            //     const id = item.stl_id;
                            //     if (!seen.has(id)) {
                            //         seen.add(id);
                            //         result.push({
                            //         stl_id: id,
                            //         hr_line_id: item.hr_line_id,
                            //         hr_line_floor_id: item.hr_line_floor_id,
                            //         e_stl_no: item.e_stl_no,
                            //         lines_style_for_target: 0,
                            //         });
                            //     }
                            // });
                            // this.result_data_all = result;
                             this.styleloading = false;
                    })
                    .catch(error => {
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");
                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }
                    });
            } else {
                $.notify('Please select required fields', 'error');
            }

        },

        showHourVsWorkerModal(line, key) {
            this.line = line;
            this.key = key
            let x = this.$parent.fields.lines_for_target[key];
            
            $("#hourVsWorkerModal").modal('show');
        },
        closeHourVsWorkerModal() {
            this.line = null;
            this.key = null;
            $("#hourVsWorkerModal").modal('hide');
        },

        addNewHourWorkerRow() {
            let hour = this.$parent.fields.lines_for_target[this.key].man_hrs.length + 1
            this.$parent.fields.lines_for_target[this.key].man_hrs.push(
                {
                    'hour': 0,
                    'worker': 0,
                    'calcTex': '...',
                    'calcResMin': 0,
                    'calcResHr': 0,
                }
            );
        },

        removeHourWorkerRow(key, k) {
            this.$parent.fields.lines_for_target[key].man_hrs.splice( k, 1);
            let len = this.$parent.fields.lines_for_target[key].man_hrs.length;

            for(let i = 0; i <= len - 1; i++) {
                this.hourChange(key, i)
            }
        },

        updateManHrs(line, k) {
            this.$parent.fields.lines_for_target[k].man_hrs[0].worker = this.$parent.fields.lines_for_target[k].actual_worker;
            this.$parent.fields.lines_for_target[k].total_man_hrs = this.$parent.fields.lines_for_target[k].man_hrs[0].worker * this.$parent.fields.lines_for_target[k].man_hrs[0].hour;
        },

        hourChange(key, k) {

            let prevHrInMin = 0;
            let worker = parseFloat(this.$parent.fields.lines_for_target[key].man_hrs[k].worker);
            if (k > 0) {
                let prevHr = parseFloat(this.$parent.fields.lines_for_target[key].man_hrs[k-1].hour);
                let splitedPrevHr = prevHr.toString().split('.');
                prevHrInMin = parseFloat(parseInt(splitedPrevHr[0]) * 60);
                if (splitedPrevHr[1] != undefined) {
                    if (splitedPrevHr[1].length == 1) splitedPrevHr[1] = parseFloat(splitedPrevHr[1]) * 10;
                    prevHrInMin += parseFloat(splitedPrevHr[1])
                }
            }
            
            let curHr = parseFloat(this.$parent.fields.lines_for_target[key].man_hrs[k].hour);
            let splitedCurHr = curHr.toString().split('.');
            
            let curHrInMin = parseFloat((parseInt(splitedCurHr[0]) * 60));
            if (splitedCurHr[1] != undefined) {
                if (splitedCurHr[1].length == 1) splitedCurHr[1] = parseFloat(splitedCurHr[1]) * 10;
                curHrInMin += parseFloat(splitedCurHr[1])
            }
            
            let differenceInMin = curHrInMin - prevHrInMin;
            
            let differenceInHr = parseFloat(differenceInMin) / 60;
            let splitedDifferenceInHr = differenceInHr.toString().split('.');
            splitedDifferenceInHr[0]
            if (splitedDifferenceInHr[1] != undefined) {
                splitedDifferenceInHr[1] = Math.round(parseFloat(splitedDifferenceInHr[1]) * 60)
            }

            let difference = parseFloat(splitedDifferenceInHr[0] + '.' + splitedDifferenceInHr[1]).toFixed(2);

            let res = (differenceInMin * worker)/60;
            let splitedRes = res.toString().split('.');
            
            let minPartIn100 = res - parseFloat(splitedRes[0]);
            
            if (splitedRes[1] != undefined && splitedRes[1].length == 1) {
                splitedRes[1] = parseFloat(splitedRes[1]) * 10;
            } else {
                splitedRes[1] = 0
            }

            this.$parent.fields.lines_for_target[key].man_hrs[k].calcTex = `${difference} x ${worker} = ${splitedRes[0] + '.' + (minPartIn100 * 60).toFixed(0)}`
            this.$parent.fields.lines_for_target[key].man_hrs[k].calcResHr = splitedRes[0] + '.' + splitedRes[1].toFixed(0);
            this.$parent.fields.lines_for_target[key].man_hrs[k].calcResMin = differenceInMin * worker;

            let len = this.$parent.fields.lines_for_target[key].man_hrs.length;
            if (k < len - 1) {
                for(let i = k + 1; i <= len - 1; i++) {
                    this.hourChange(key, i)
                }
            }
            
        },
        
    }
}
</script>

<style scoped>
    .vs--open .vs__dropdown-toggle{
         width: 150% !important;
    }
    .vs__dropdown-toggle > ul{
        width: 150% !important;
    }
    .vs__dropdown-menu {
        width: 200% !important;
            z-index: 999999 !important;

    }
    .vs--single {
        width: 100% !important;
    }
    .custom-offcanvas {
        position: fixed;
        top: 0;
        right: 0;
        width: 476px;
        height: 100vh;
        background-color: white;
        box-shadow: -4px 0 10px rgba(0, 0, 0, 0.1);
        z-index: 1050;
        overflow-y: auto;
        }

        /* Slide Animation */
        .slide-enter-active,
        .slide-leave-active {
        transition: transform 0.3s ease;
        }
        .slide-enter-from,
        .slide-leave-to {
        transform: translateX(100%);
    }
    .day-shift, .night-shift {
        position: relative;
    }

    .night-shift, .night {
        background: #717171;
        color: white;
    }

    .day-shift::before {
        content: "\f185"; /* the icon unicode */
        font-family: "Line Awesome Free"; /* line awesome font */
        font-weight: 900; /* solid */
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%); /* vertical center */
        font-size: 2rem;
        color: #333;
    }
    .night-shift::before {
        content: "\f186"; /* the icon unicode */
        font-family: "Line Awesome Free"; /* line awesome font */
        font-weight: 900; /* solid */
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%); /* vertical center */
        font-size: 2rem;
        color: #ffffff;
    }
</style>
