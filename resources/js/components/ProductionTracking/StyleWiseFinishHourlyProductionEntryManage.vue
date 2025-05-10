<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="accordion-title" style="position: relative;">
                        <div class="row">
                            <div class="col-md-4 col-sm-4 pb-0 pr-0">
                                <span class="header-title">Finish Hourly Production </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2 col-sm-4 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.unit_id" label="hr_unit_short_name"
                                        :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                        :filterable="false" :options="attributes.units" @input="onSearch" id="unit"
                                        placeholder="Type to search unit ...">
                                    </v-select>
                                    <label for="unit"> Unit</label>
                                </div>
                            </div>
                           
                           <div class="col-md-2 col-sm-4 pb-0 pr-0">
                               <div class="form-group has-float-label">
                                   <v-select
                                       v-model="fields.opr_id"
                                       :options="[{'label': 'Sewing', 'value': 2}, {'label': 'Finishing', 'value': 3}]"
                                       label="label"
                                       :reduce="(item) => item.value"
                                       placeholder="Choose Operation"
                                   ></v-select>
                               </div>
                           </div>
                           
                           <div class="col-md-2 col-sm-4 pb-0 pr-0">
                               <div class="form-group has-float-label">
                                   <v-select
                                        v-if="fields.unit_id != null && attributes.floors_n_lines[fields.opr_id] != undefined && attributes.floors_n_lines[fields.opr_id][fields.unit_id] != undefined && fields.opr_id != null"
                                       v-model="fields.floors" multiple
                                       :options="attributes.floors_n_lines[fields.opr_id][fields.unit_id].floors"
                                       label="label"
                                       :reduce="(item) => item.value"
                                       placeholder="Choose Floor"
                                   ></v-select>
                               </div>
                           </div>
                           
                           <!-- <div class="col-md-2 col-sm-4 pb-0 pr-0">
                               <div class="form-group has-float-label">
                                   <v-select
                                       v-model="fields.mode"
                                       :options="[{'value': 'line_mode', 'label': 'Line Mode'}, {'value': 'all_mode', 'label': 'All Mode'}]"
                                       label="label"
                                       :reduce="(item) => item.value"
                                       placeholder="Choose Mode"
                                   ></v-select>
                               </div>
                           </div> -->
                            
                            <div class="col-md-2 col-sm-3 pb-0 pr-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" @input="onSearchDate" v-model="fields.production_date"
                                        class="form-control" id="incentive-date" required>
                                    <label for="incentive-date">Date</label>
                                </div>
                            </div>
                            <div class="col-md-1 col-sm-1 pb-0 pl-0">
                                <div class="form-group text-center">
                                    <button type="button" class="btn btn-success" @click="loadProductions()"><i
                                            class="fa fa-search"></i> </button>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-1 pb-0 pl-0">
                                <div class="form-group has-float-label has-required select-search-group" style="position: relative;">
                                    <input 
                                        style="padding-right: 27px;" 
                                        type="text" 
                                        class="form-control pull-right" 
                                        placeholder="search by style, order, po" 
                                        v-model="search" 
                                        @keyup.enter="filter(search)">
                                    <i 
                                        style="font-size: 22px; position: absolute; top: 6px; right: 6px; background-color: white; cursor: pointer;"
                                        class="las la-times-circle" 
                                        v-if="search && search.length > 0" 
                                        @click="search = ''" ></i>
                                </div>
                            </div>
                            <!-- <div class="col-md-1 pb-0" style="position: absolute; top: 10px; right: 10px;">
                                <div class="btn-group column-hide-show" role="group" style="position:absolute; right:10px; top:10px;">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="lar la-eye-slash"></i>
                                    </button>
                                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px" @click.stop>
                                        <div class="dropdown-item">
                                            <h6 class="bold">
                                                You can show or hide your specific column
                                            </h6>
                                        </div>
                                        <hr>
                                        <div class="dropdown-item scroll">
                                            <div class="row pt-2">
                                                <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in availableColumn" :key="column_index" style="padding-bottom: 0px; padding-top: 3px">
                                                    <h6 :style="column.isDisabled ? 'text-decoration: line-through;' : ''">{{ column.name }}</h6>
                                                    <div
                                                        class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                        <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible;" :id="column_index" :checked="column.isVisible" :disabled="column.isDisabled">
                                                        <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="dropdown-item">
                                            <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">
                                                Clear
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 pb-0">
                                
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <form>
                    <div class="panel">
                        <div class="panel-body" style="padding-top: 0px;">
                            <!-- <div v-if="fields.opr_id === null || fields.unit_id === null">
                                <h4 v-if="fields.unit_id === null" class="text-center text-red">Please Select Unit</h4>
                                <h4 v-else-if="fields.opr_id === null" class="text-center text-red">Please Select Operation Type
                                </h4>
                            </div> -->
                            <div>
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
                                <div v-else class="">

                                    <div class="cost_making">
                                        <template v-if="fields.grp_by[0] == 'hr_line_id'">
                                            <!-- <div class="btn-grp">
                                                <button v-for="(lineData, lk) in result_data" type="button" class="btn btn-outline-primary mb-3" :key="lk">{{ lineData.name }}</button>
                                            </div> -->

                                            <div>
                                                <ul class="nav nav-tabs justify-content-center" id="myTab-2" role="tablist">
                                                    <li v-for="(lineData, lk) in result_data" class="nav-item" role="presentation" :key="lk">
                                                        <!-- <a class="nav-link" id="home-tab-justify" data-bs-toggle="tab" href="#home-justify" role="tab" aria-controls="home" aria-selected="true">{{ lineData.name }}</a> -->
                                                        <a class="nav-link" :class="lineData.tab_button_class" :id="`tab-${lk}`" data-bs-toggle="tab" :href="`#data-${lk}`" role="tab" aria-controls="home" aria-selected="true" @click="activateTab(lk)">{{ lineData.name }}</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content" id="myTabContent-3">
                                                    <div v-for="(lineData, lk) in result_data" class="tab-pane fade" :class="lineData.tab_content_class" :id="`#data-${lk}`" role="tabpanel" :aria-labelledby="`tab-${lk}`">
                                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                                            <thead>
                                                                <tr>
                                                                    <th v-if="(availableColumn.find(({ name }) => name === 'STYLE')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">STYLE</th>
                                                                    <th v-if="(availableColumn.find(({ name }) => name === 'COLOR')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">COLOR</th>
                                                                    <th v-if="(availableColumn.find(({ name }) => name === 'TOTAL IN')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">TOTAL IN</th>
                                                                    <th v-if="(availableColumn.find(({ name }) => name === 'PROD.')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">PROD.</th>
                                                                    <th v-if="(availableColumn.find(({ name }) => name === 'TOTAL PROD.')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">TOTAL PROD.</th>
                                                                    <th v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible" style="vertical-align: middle; z-index: 2;" width="8%">WIP</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <template v-if="lineData.values && lineData.values.length">
                                                                    <tr>
                                                                        <td colspan="2">Line: {{ lineData.name }} </td>
                                                                    </tr>
                                                                    <tr v-for="(styleData, sk) in lineData.values" :key="`${fk}_${lk}_${sk}`" :style="`background-color: ${styleData.background_color};`">

                                                                        <td 
                                                                            :data-po-list="styleData.po_list" 
                                                                            style="font-size: 22px; position: relative;" 
                                                                            v-if="(availableColumn.find(({ name }) => name === 'STYLE')).isVisible"
                                                                            v-html="highlight(styleData.values.e_stl_no)"></td>
                                                                        <td 
                                                                            style="font-size: 22px;" 
                                                                            v-if="(availableColumn.find(({ name }) => name === 'COLOR')).isVisible" 
                                                                            v-html="highlight(styleData.values.e_clr_name)"></td>
                                                                        
                                                                        <td style="font-size: 22px;" v-if="(availableColumn.find(({ name }) => name === 'TOTAL IN')).isVisible">{{ styleData.total_in }}</td>
                                                                        <td style="font-size: 22px; padding: 10px;" v-if="(availableColumn.find(({ name }) => name === 'PROD.')).isVisible">
                                                                            {{ styleData.production }}
                                                                            <button :disabled="styleData.wip < 0 || (styleData.wip == 0 && styleData.production == 0)" type="button" class="btn btn-sm btn-success pull-right" @click="openHrModal(styleData, fk, lk, sk, fields.unit_id, fields.production_date)">
                                                                                <i style="font-size: 30px;" class="las" :class="styleData.hour_modal_loading ? 'la-spinner la-spin' : 'la-plus-square'"></i>
                                                                            </button>
                                                                        </td>
                                                                        <td style="font-size: 22px;" v-if="(availableColumn.find(({ name }) => name === 'TOTAL PROD.')).isVisible">{{ styleData.total_out }}</td>
                                                                        <td style="font-size: 22px;" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                                                            {{ styleData.wip }}
                                                                            <!-- <button type="button" class="btn btn-danger btn-sm pull-right" @click="completeProduction(styleData, fk, lk, sk, fields.unit_id, fields.production_date)">Complete Production</button> -->
                                                                        </td>
                                                                    </tr>
                                                                </template>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </template>
                                        

                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick"  v-if="fields.grp_by[0] == 'hr_line_floor_id'">
                                            <thead>
                                                <tr>
                                                    <th v-if="(availableColumn.find(({ name }) => name === 'LINE')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">LINE</th>
                                                    <th v-if="(availableColumn.find(({ name }) => name === 'STYLE')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">STYLE</th>
                                                    <th v-if="(availableColumn.find(({ name }) => name === 'COLOR')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">COLOR</th>
                                                    <th v-if="(availableColumn.find(({ name }) => name === 'TOTAL IN')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">TOTAL IN</th>
                                                    <th v-if="(availableColumn.find(({ name }) => name === 'PROD.')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">PROD.</th>
                                                    <th v-if="(availableColumn.find(({ name }) => name === 'TOTAL PROD.')).isVisible" style="vertical-align: middle; z-index: 2;" width="5%">TOTAL PROD.</th>
                                                    <th v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible" style="vertical-align: middle; z-index: 2;" width="8%">WIP</th>
                                                </tr>
                                            </thead>

                                            <template v-for="(floorData, fk) in result_data">
                                                <!-- <tbody class="auto_fixed_sec" :key="fk"> -->
                                                <tbody :key="fk">
                                                    <tr class="type-active" style="background: #e8e6d3;" v-if="floorData.values[0].values.length > 0">
                                                        <td colspan="10">
                                                            <h4 class="capilize">Floor: {{ floorData.name }}</h4>
                                                        </td>
                                                    </tr>

                                                    <template v-if="floorData.values && floorData.values.length">
                                                        <template v-for="(lineData, lk) in floorData.values">

                                                            <template v-if="lineData.values && lineData.values.length">
                                                                <tr :key="`${fk}_${lk}`">
                                                                    <td colspan="10"><strong>LINE:</strong> {{ lineData.name }}</td>
                                                                </tr>
                                                                <tr v-for="(styleData, sk) in lineData.values" :key="`${fk}_${lk}_${sk}`" :style="`background-color: ${styleData.background_color};`">
                                                                    <!-- <td>{{ styleData.values }}</td> -->
                                                                    <td style="font-size: 22px;" v-if="(availableColumn.find(({ name }) => name === 'LINE')).isVisible">{{ lineData.name }}</td>
                                                                    <td 
                                                                        :data-po-list="styleData.po_list" 
                                                                        style="font-size: 22px; position: relative;" 
                                                                        v-if="(availableColumn.find(({ name }) => name === 'STYLE')).isVisible" 
                                                                        v-html="highlight(styleData.values.e_stl_no)"></td>
                                                                    <td 
                                                                        style="font-size: 22px;"
                                                                        v-if="(availableColumn.find(({ name }) => name === 'COLOR')).isVisible" 
                                                                        v-html="highlight(styleData.values.e_clr_name)"></td>
                                                                    
                                                                    <td style="font-size: 22px;" v-if="(availableColumn.find(({ name }) => name === 'TOTAL IN')).isVisible">{{ styleData.total_in }}</td>
                                                                    <td style="font-size: 22px; padding: 10px;" v-if="(availableColumn.find(({ name }) => name === 'PROD.')).isVisible">
                                                                        {{ styleData.production }}
                                                                        <button :disabled="styleData.wip < 0 || (styleData.wip == 0 && styleData.production == 0)" type="button" class="btn btn-sm btn-success pull-right" @click="openHrModal(styleData, fk, lk, sk, fields.unit_id, fields.production_date)">
                                                                            <i style="font-size: 30px;" class="las" :class="styleData.hour_modal_loading ? 'la-spinner la-spin' : 'la-plus-square'"></i>
                                                                        </button>
                                                                    </td>
                                                                    <td style="font-size: 22px;" v-if="(availableColumn.find(({ name }) => name === 'TOTAL PROD.')).isVisible">{{ styleData.total_out }}</td>
                                                                    <td style="font-size: 22px;" v-if="(availableColumn.find(({ name }) => name === 'WIP')).isVisible">
                                                                        {{ styleData.wip }}
                                                                        <!-- <button type="button" class="btn btn-danger btn-sm pull-right" @click="completeProduction(styleData, fk, lk, sk, fields.unit_id, fields.production_date)">Complete Production</button> -->
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                    </template>
                                                </tbody>
                                            </template>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <StyleWiseFinishHrsModal v-if="finishHrsData" :data="finishHrsData" @closeModal="finishHrsData = null" @saveSuccess="saveSuccess"></StyleWiseFinishHrsModal>
    </div>
</template>
<!-- <script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip()
})
</script> -->

<script>
import StyleWiseFinishHrsModal from './StyleWiseFinishHrsModal.vue';

export default {
    name: "StyleWiseFinishHourlyProductionEntryManage",
    props: ['attributes'],
    components: { StyleWiseFinishHrsModal },
    data() {
        return {
            search: null,
            original_result_data: null,
            finishHrsData: null,

            availableColumn: [
                { sl: 1, name: "LINE", isVisible: true, isDisabled: true },
                { sl: 2, name: "STYLE", isVisible: true, isDisabled: false },
                // { sl: 3, name: "ORDER", isVisible: false, isDisabled: false },
                // { sl: 4, name: "PO", isVisible: true, isDisabled: false },
                { sl: 5, name: "COLOR", isVisible: true, isDisabled: false },
                // { sl: 6, name: "PO QTY", isVisible: false, isDisabled: false },
                { sl: 3, name: "TOTAL IN", isVisible: true, isDisabled: false },
                { sl: 4, name: "PROD.", isVisible: true, isDisabled: false },
                { sl: 5, name: "TOTAL PROD.", isVisible: true, isDisabled: false },
                { sl: 6, name: "WIP", isVisible: true, isDisabled: false },
            ],

            url: window.location.origin,
            lineLoadingLoader: false,
            poModal: false,
            selected_target: [],
            line_loading: [],
            show_line_target: {},
            loading: false,
            po_loading: false,
            fields: {
                unit_id: null,
                opr_id: 3,
                status: 'Out',
                hour: 1,
                production_date: '',
                floors: [],
                with_color: true,
                grp_by: ['hr_line_floor_id', 'hr_line_id', 'lsc_key'],
                // grp_by: ['hr_line_id', 'lsc_key'],
                mode: 'all_mode'
            },
            hours: [
                {'label': '1st', 'value': 1},
                {'label': '2nd', 'value': 2},
                {'label': '3rd', 'value': 3},
                {'label': '4th', 'value': 4},
                {'label': '5th', 'value': 5},
                {'label': '6th', 'value': 6},
                {'label': '7th', 'value': 7},
                {'label': '8th', 'value': 8},
                {'label': '9th', 'value': 9},
                {'label': '10th', 'value': 10},
                {'label': '11th', 'value': 11},
                {'label': '12th', 'value': 12},
                {'label': '13th', 'value': 13},
                {'label': '14th', 'value': 14},
                {'label': '15th', 'value': 15},
            ],
            floors: [],
            in_disable: false,
            out_disable: false,
            show_in: false,
            show_out: false,
            result_data: [],
            //exported_po: [],
            outside_production: [],
            po_data: [],
            prev_item: [],
            selected_po: [],
            searchPo: "",
            searchPDD: "",
            searchStyle: "",
            searchOrder: "",
            po_id: "",
            po_size: [],
            currentIndex: '',
            productionData: '',
            totalOutputQty: '',
            displayHourlyOutputTable: false,
            hourlyOutputHeadingData: [],
            hourlyOutputData: [],
            hourlyModalData: {},
            hourOutputTotal: 0,
            hourlyTarget: 0,
            outputUpdateKeyMap: {},
            isLast: false,
            hourlyOutputLoading: false,
            autoSaveFlag: false, // on hourly modal close
            po_info: [],
            shade: '',
            shrinkage: '',
            targetFloorKey: null,
            targetLineKey: null,
            firstOperandQty: null,
            deletable: [],
            deleteConcentMessage: '',
            panelFlag: 1,
            print_po: {},
            shade_info: [],
            empty_shade: { shade: '', qty: '' },
            lineData: null,
            reqType: null,
            po_loading_in_table: false,
            outSidePoModal:false,
            outSidePoList:[],
            checkAllPo:false,
            outSidePoLoader:false,
            outSideSelectedPo:[],
            removedPo:[],
            removedDp:[],
            searchParams:{
                po:'',
                order:'',
                style:'',
                date:''
            }
        }
    },
    computed: {
        poList() {
            let resultArray = $.map(
                this.po_data,
                function (value, index) {
                    return [value];
                }
            );

            // if ((this.searchOrder && this.searchOrder.lenght != 0) ||
            //     (this.searchStyle && this.searchStyle.lenght != 0) || (this.searchPo && this.searchPo.lenght != 0) || (this.searchPDD && this.searchPDD.lenght != 0)) {
            //     resultArray = resultArray.filter((item) => {
            //         return ((item.order_code?.toLowerCase().includes(this.searchOrder.toLowerCase().trim())) && (item.stl_no?.toLowerCase().includes(this.searchStyle.toLowerCase().trim())) && (item.po_no?.toLowerCase().includes(this.searchPo.toLowerCase().trim())) && (item.po_ex_fty?.toLowerCase().includes(this.searchPDD.toLowerCase().trim()))
            //         );
            //     });
            // }
            return resultArray;
        },
        // displayHourlyOutputTable() {
        //     return this.hourlyOutputData.length > 0;
        // }

        oprName() {
            let oprs = [{"value": 1, 'label': 'Cutting'}, {"value": 2, 'label': 'Sewing'}, {"value": 3, 'label': 'Finish'}];
            let index = oprs.findIndex(x => x.value == this.fields.opr_id)

            if (index != -1) {
                return oprs[index].label;
            }

            return 'Sewing';
        }
    },
    created() {
        this.fields.production_date = this.attributes.current_date;
    },
    mounted() {
        this.fields.hour = this.attributes.nth_hour;
    },
    watch: {
        'fields.unit_id'(newVal, oldVal) {
            this.result_data = [];
            this.original_result_data = null;
            this.fields.floors = [];
        },
        'fields.opr_id'(newVal, oldVal) {
            this.result_data = [];
            this.original_result_data = null;
            this.fields.floors = [];
        },
        'fields.floors'(newVal, oldVal) {
            this.result_data = [];
            this.original_result_data = null;
            this.fields.grp_by = [];
            if (this.fields.floors.length > 0) {
                this.fields.grp_by = ['hr_line_id', 'lsc_key']
            } else {
                this.fields.grp_by = ['hr_line_floor_id', 'hr_line_id', 'lsc_key']
            }
        },
        'fields.mode'(newVal, oldVal) {
            this.result_data = [];
            this.original_result_data = null;
            if (this.fields.mode == 'all_mode') {
                this.fields.grp_by = ['hr_line_floor_id', 'hr_line_id', 'lsc_key']
            }

            if (this.fields.mode == 'line_mode') {
                this.fields.grp_by = ['hr_line_id', 'lsc_key']
            }
        },
        'search'(newVal, oldVal) {
            if (this.search.length == 0) {
                this.filter(this.search);
            }

            if (this.search.length > 0) {
                this.search = this.search.trim();
            }
        }
    }, 

    methods: {
        highlight(text) {
            if (!this.search) return text;
            const pattern = new RegExp(`(${this.escapeRegex(this.search)})`, "gi");
            return text.replace(pattern, `<mark style="font-size: 22px; background-color: #fad61a;">$1</mark>`);
        },
        escapeRegex(str) {
            return str.replace(/[-[\]/{}()*+?.\\^$|]/g, '\\$&');
        },
        activateTab(key) {
            this.result_data = this.result_data.map(data => {
                data.tab_button_class = ''
                data.tab_content_class = ''
                
                return data;
            });

            this.result_data[key].tab_button_class = 'active';
            this.result_data[key].tab_content_class = 'active show';
        },
        resetColumnHide() {
            this.availableColumn.map(item => {
                return item.isVisible = true
            })
        },
        // filter(search) {
        //     if (this.original_result_data == null) {
        //         this.original_result_data = this.result_data
        //     }

        //     if (this.original_result_data != null) {
        //         this.result_data = this.original_result_data
        //     }
            
        //     if (search.trim() === '') {
        //         // this.filteredResultData = this.result_data;
        //         return;
        //     }

        //     const keyword = search.toLowerCase();

        //     if (this.fields.grp_by[0] == 'hr_line_floor_id') {
        //         this.result_data = this.result_data
        //             .map(floor => {
        //                 const filteredLines = floor.values
        //                     .map(line => {
        //                         const filteredPOs = line.values.filter(po =>
        //                             po.values?.search_string?.toLowerCase().includes(keyword)
        //                         );
        //                         return filteredPOs.length
        //                             ? { ...line, values: filteredPOs }
        //                             : null;
        //                     })
        //                     .filter(Boolean);

        //                 return filteredLines.length
        //                     ? { ...floor, values: filteredLines }
        //                     : null;
        //             })
        //             .filter(Boolean);
        //     } 

        //     if (this.fields.grp_by[0] == 'hr_line_id') {
        //         // search within line wise
        //     }
            
        // },
        filter(search) {
            if (this.original_result_data == null) {
                this.original_result_data = this.result_data;
            }

            if (this.original_result_data != null) {
                this.result_data = this.original_result_data;
            }

            if (search.trim() === '') {
                return;
            }

            const keyword = search.toLowerCase();

            if (this.fields.grp_by[0] == 'hr_line_floor_id') {
                this.result_data = this.result_data
                    .map(floor => {
                        const filteredLines = floor.values
                            .map(line => {
                                const filteredPOs = line.values.filter(po =>
                                    po.values?.search_string?.toLowerCase().includes(keyword)
                                );
                                return filteredPOs.length
                                    ? { ...line, values: filteredPOs }
                                    : null;
                            })
                            .filter(Boolean);

                        return filteredLines.length
                            ? { ...floor, values: filteredLines }
                            : null;
                    })
                    .filter(Boolean);
            } else if (this.fields.grp_by[0] == 'hr_line_id') {
                this.result_data = this.result_data
                    .map(line => {
                        const filteredPOs = line.values.filter(po =>
                            po.values?.search_string?.toLowerCase().includes(keyword)
                        );
                        return filteredPOs.length
                            ? { ...line, values: filteredPOs }
                            : null;
                    })
                    .filter(Boolean);
            }
        },

        completeProduction(data, fk, lk, sk, unit, date) {
            if (confirm("Are you sure you want to complete the production of " + data.values.e_po_no + " having Qty: " + data.values.clr_qty + " on line no: " + data.values.hr_line_name + "?")) {
                axios.post('/production-tracking/complete-finish-productions', {
                    params: {
                        po_data: data.values, 
                        unit: unit,
                        date: date
                    }
                }).then(res => {
                    if (res.status == 200) {
                        $.notify(res.data.message, res.data.status)

                        this.$delete(this.result_data[fk].values[lk].values, sk);
                    }
                }).catch(err => {
                    if (err && err.response && err.response.status == 400) {
                        $.notify(err.response.data.message, err.response.data.status)
                    }
                })
            }
        },

        // saveSuccess(data) {
        //     console.log(data)
        //     this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.pk].background_color = '#ffe09d'
        //     this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.pk].production = data.today_prod

        //     this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.pk].total_out = data.total_out

        //     this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.pk].total_in = data.total_in
            
        //     this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.pk].wip = data.total_in - data.total_out

        //     this.finishHrsData = null;
        // },
        saveSuccess(data) {
            if (data != 0) {
                this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.sk].background_color = '#ffe09d'
                this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.sk].production = data.today_prod

                this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.sk].total_out = data.total_out
                
                this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.sk].total_in = data.total_in
                                                                                                                                
                this.result_data[this.finishHrsData.fk].values[this.finishHrsData.lk].values[this.finishHrsData.sk].wip = data.total_in - data.total_out

                this.finishHrsData = null;
            }
            
        },
        openHrModal(styleData, fk, lk, sk, unit, date) {
            this.result_data[fk].values[lk].values[sk].hour_modal_loading = true;

            // this.finishHrsData = true;
            axios.get(`${this.url}/production-tracking/swg-finish-hourly-productions`, {
                params: {
                    style_data: styleData.values, 
                    unit: unit,
                    date: date,
                    opr_id: this.fields.opr_id
                }
            })
                .then(response => {
                    this.finishHrsData = {
                        'data' :response.data.data,
                        'style_data': styleData,
                        'fk': fk,
                        'lk': lk,
                        'sk': sk,
                        'unit': unit,
                        'unit_name': unit == 1 ? 'MBM' : unit == 2 ? 'CEIL' : unit == 3 ? 'AQL' : '',
                        'date': date,
                        'opr_id': this.fields.opr_id,
                        'with_color': this.fields.with_color
                    };
                })
                .finally(() => {
                    this.result_data[fk].values[lk].values[sk].hour_modal_loading = false;
                });
            // console.log(styleData, sk, unit, date)
        },
        
        // onLoad() {
        //     //this.fields.status = 'In';
        //     this.in_disable = false;
        //     this.out_disable = false;
        // },
        onSearch() {
            this.result_data = [];
            setTimeout(() => {
                if (this.fields.opr_id !== null) {
                    if (this.fields.opr_id === '1') {
                        this.fields.status = 'Out';
                        this.in_disable = true;
                    } else {
                        this.in_disable = false;
                        this.out_disable = false;
                    }
                    // this.dailyProductionLoad();
                }
            }, 800);
            // if (this.fields.unit_id != null && this.fields.opr_id == '1' || this.fields.opr_id == '2' || this.fields.opr_id == '3') {
            //     axios.post('/xhr-get-lines-by-unit-n-operation', { unit_id: this.fields.unit_id, opr_id: this.fields.opr_id })
            //         .then(res => {
            //             let data = Object.values(res.data);
            //             data.unshift({'label': 'All Floor', 'value': 'all'})
            //             this.floors = data;
            //             if (this.fields.unit_id == 1 || this.fields.unit_id == 3) {
            //                 this.fields.floors = ['all']
            //             }
            //         })
            //         .catch(err => {
            //             console.log(err)
            //         });
            // }
        },
        onSearchDate() {
            this.result_data = [];
            // this.dailyProductionLoad();
        },
        loadDisable() {
            if (this.fields.status === 'In') {
                this.show_in = false;
                this.show_out = true;
            } else {
                this.show_in = true;
                this.show_out = false;
            }
        },
        loadProductions() {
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
                this.original_result_data = null;
                this.result_data = [];
                this.closed_po = [];
                this.exported_po = [];
                this.outside_production = [];
                this.loading = true;
                axios
                    .get(this.url + '/production-tracking/style-wise-finish-hourly-production/create', {
                        params: self.fields
                    })
                    .then(response => {
                        // if (response.data.type === 'success') {
                            
                            this.result_data = Object.values(response.data);
                            
                            // console.log(response.data.value);
                            this.loading = false;
                            this.loadDisable();
                        // } else {
                        //     $.notify(response.data.message, response.data.type);
                        // }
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
        // okModal() {
        //     this.lineData = null;
        //     let self = this;
        //     let fk = this.prev_item.fk;
        //     let lk = this.prev_item.lk;
        //     let totalLength = this.selected_po.length;
        //     let prevRowCount = self.result_data[fk][lk].row_count;
        //     let totalRow = totalLength;

        //     if (prevRowCount === 2) {
        //         if (totalRow === 1) {
        //             totalRow = totalLength + 3;
        //         } else {
        //             totalRow = totalLength + 2;
        //         }
        //     } else if (prevRowCount === 1) {
        //         if (totalLength === 1) {
        //             totalRow = totalLength + 1;
        //         } else {
        //             totalRow = totalLength + 2;
        //         }
        //     } else {
        //         totalRow = totalLength + prevRowCount + 1;
        //     }
        //     if (totalLength > 0) {
        //         $.each(this.selected_po, function (index, val) {
        //             if (val.pt_daily_line_target_id === null) {
        //                 val.pt_daily_line_target_id = self.result_data[fk][lk].id;
        //             }
        //             val.wpInQty = val.wp = parseFloat(val.clr_qty) - (parseFloat(val.in_qty) + parseFloat(val.out_qty));

        //             self.result_data[fk][lk].value.push(val)
        //         });
        //         self.result_data[fk][lk].row_count = totalRow
        //     }
        //     $("#poModal").modal('hide');
        // },
        // calculateTotal(prd_data, pro) {
        //     let opr_id = this.fields.opr_id;
        //     let po_id = pro.po_id;
        //     let error = 0;
        //     let total_qty = 0;
        //     let col = 'in_qty'
        //     if (this.fields.status === 'Out') {
        //         col = 'out_qty'
        //     }

        //     let flag = 0; // 0 = cut
        //     if (this.fields.opr_id !== '1' && this.fields.status === 'Out') {
        //         flag = 1;
        //     }

        //     if (flag === 1 && pro.in_qty === 0) {
        //         $.notify("You can't exists In Quantity!", 'error');
        //         pro.out_qty = 0;
        //         return;
        //     }

        //     let po_qty = 0;
        //     if (flag === 1) {
        //         po_qty = this.poCalculation(po_id, col);
        //     }
        //     /*if(po_qty > pro.clr_qty){
        //         pro[col] = 0;
        //         po_qty = this.poCalculation(po_id, col);
        //         $.notify("You can't exists Color Quantity!", 'error');
        //     }*/
        //     $.each(this.result_data, function (index, floor_data) {
        //         $.each(floor_data, function (index, lineWise) {
        //             $.each(lineWise.value, function (index, val) {
        //                 if (flag === 1 && (val.in_qty === 0)) {
        //                     val.out_qty = 0;
        //                     error = 1;
        //                 }
        //                 if (flag === 1) {
        //                     if (val.po_id === po_id) {
        //                         val.remaining_qty = val.clr_qty - po_qty;
        //                     }
        //                 } else if (opr_id === '1') {
        //                     val.remaining_qty = val.clr_qty - val[col];
        //                 }
        //                 if (val[col] !== '') {
        //                     total_qty += parseFloat(val[col]);
        //                 }

        //             });
        //         });
        //     });

        //     prd_data[col] = total_qty;

        // },
        // poCalculation(po_id, col) {
        //     let po_qty = 0;
        //     $.each(this.result_data, function (index, floor_data) {
        //         $.each(floor_data, function (index, lineWise) {
        //             $.each(lineWise.value, function (index, val) {
        //                 if (val.po_id === po_id) {
        //                     if (val[col] !== '') {
        //                         po_qty += parseFloat(val[col]);
        //                     }
        //                 }
        //             });
        //         });
        //     });
        //     return po_qty;
        // },
        // saveProd() {
        //     $('.app-loader').show();
        //     if(this.fields.status === 'outside_Out')
        //     {
        //         axios.post(this.url + '/production-tracking/daily-outside-production', { data: this.outside_production, input: this.fields })
        //         .then(response => {
        //             $('.app-loader').hide();
        //             $.notify(response.data.message, response.data.status);
        //             if (response.data.status === 'success') {
        //                 this.dailyProductionLoad();
        //             }
        //         })
        //         .catch(error => {
        //             $('.app-loader').hide();
        //             if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
        //                 $.notify("Your session has expired. Redirect to login in 3 second.", "error");

        //                 setTimeout(() => {
        //                     window.location.replace(`${window.location.origin}/login`);
        //                 }, 3000);
        //             }

        //             if (error && error.response && error.response.status == 422) {
        //                 let x = error.response.data.messages;

        //                 x.forEach(function (y) {
        //                     $.notify(y, "error");
        //                 });
        //                 // console.log(error.response.data.messages);
        //             }
        //         });
        //     }else{
        //         axios.post(this.url + '/production-tracking/daily-production', { data: this.result_data, input: this.fields })
        //         .then(response => {
        //             $('.app-loader').hide();
        //             $.notify(response.data.message, response.data.type);
        //             if (response.data.type === 'success') {
        //                 this.dailyProductionLoad();
        //             }
        //         })
        //         .catch(error => {
        //             $('.app-loader').hide();
        //             if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
        //                 $.notify("Your session has expired. Redirect to login in 3 second.", "error");

        //                 setTimeout(() => {
        //                     window.location.replace(`${window.location.origin}/login`);
        //                 }, 3000);
        //             }

        //             if (error && error.response && error.response.status == 422) {
        //                 let x = error.response.data.messages;

        //                 x.forEach(function (y) {
        //                     $.notify(y, "error");
        //                 });
        //                 // console.log(error.response.data.messages);
        //             }
        //         });
        //     }

        // },
        // checkLineLoading(prd_data, po_id, production_id, fkey, lkey, pokey) {
        //     this.show_line_target = {
        //         'fkey': fkey,
        //         'lkey': lkey,
        //         'pokey': pokey,
        //     };
        //     this.lineLoadingLoader = true;
        //     this.line_loading = [];
        //     // console.log(prd_data.line_loading_plan_target);
        //     this.selected_target = prd_data.line_loading_plan_target;
        //     $("#addNewItemModal").modal('show');
        //     axios.get(this.url + '/production-tracking/production-line-loading-check', {
        //         params: {
        //             po_id: po_id,
        //             production_id: production_id
        //         }
        //     })
        //         .then(response => {
        //             if (response.data.type === 'success') {
        //                 this.line_loading = response.data.value;
        //                 this.lineLoadingLoader = false;
        //             } else {
        //                 $.notify(response.data.message, response.data.type)
        //             }

        //         })

        // },
        // targetOkModal() {
        //     let total = 0;
        //     $.each(this.selected_target, function (index, val) {
        //         total += parseInt(val.plan_target);
        //     });
        //     let d = this.show_line_target;
        //     this.result_data[d.fkey][d.lkey].value[d.pokey].total_plan_target = total;
        //     this.result_data[d.fkey][d.lkey].value[d.pokey].line_loading_plan_target = this.selected_target;
        //     $("#addNewItemModal").modal('hide');
        // },
        // sizeQtyCalculation(prd_data, pro) {
        //     // console.log(this.fields.status);
        //     this.currentIndex = pro;
        //     this.po_size = pro.po_size;
        //     this.productionData = prd_data;

        //     this.totalQtyCalculate();
        //     $("#sizeQtyDialog").modal("show");
        //     // axios.post(this.url+'/production-tracking/daily-production-size-qty', {po_id:pro.po_id})
        //     //     .then(response => {
        //     //          console.log(response.data);
        //     //          this.po_size = response.data.poSizeKey;
        //     //         $("#sizeQtyDialog").modal("show");
        //     //     });
        // },
        // totalQtyCalculate() {
        //     this.totalOutputQty = Object.values(this.po_size).reduce((total, size) => parseInt(total) + parseInt(size.output_qty ? size.output_qty : 0), 0);
        //     this.fields.status == 'Out' ? this.currentIndex.out_qty = this.totalOutputQty : this.currentIndex.in_qty = this.totalOutputQty;
        //     // this.calculateTotal(this.productionData,this.currentIndex);
        //     this.currentIndex.po_status = this.fields.status == 'Out' ? this.currentIndex.out_qty > 0 ? '1' : '0' : this.currentIndex.in_qty > 0 ? '1' : '0';
        //     this.fields.status == 'Out' ? this.currentIndex.wp = this.currentIndex.wpInQty - this.totalOutputQty : this.currentIndex.wp = this.totalOutputQty - this.currentIndex.out_qty;
        //     this.productionData['in_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
        //     this.productionData['out_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);

        // },
        // sizeQtyStatus(prd_data, pro) {
        //     // console.log(prd_data, pro)
        //     this.currentIndex = pro;
        //     this.productionData = prd_data;
        //     // this.calculateTotal(this.productionData,this.currentIndex);
        //     pro.po_status = this.fields.status == 'Out' ? pro.out_qty > 0 ? '2' : '0' : pro.in_qty > 0 ? '2' : '0';
        //     this.fields.status == 'Out' ? pro.wp = pro.wpInQty - pro.out_qty : pro.wp = pro.in_qty - pro.out_qty;
        //     this.productionData['in_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
        //     this.productionData['out_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);

        // },
        outStatus(status, data, lineId) {
            // console.log(status, data, lineId);
            if (confirm("Are you sure?")) {
                var statusMode = this.fields.status;
                var opr_id = this.fields.opr_id;
                var productionDate = this.fields.production_date;

                axios.post(this.url + '/production-tracking/out-status-change', { productionDate: productionDate, statusMode: statusMode, opr_id: opr_id, po_id: data.po_id, clr_id: data.clr_id, clr_qty: data.clr_qty, stl_id: data.stl_id, order_id: data.order_id, hr_unit_id: data.hr_unit_id, prod_unit_id: data.prod_unit_id, status: status, line_id: lineId })
                    .then(response => {
                        data.out_status = parseInt(status);
                    })
                    .catch(error => {
                        // console.log(error.response.status)
                        if (error && error.response && (error.response.status == 400)) {
                            $.notify(error.response.data, "error");
                        }
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }
                    });
            }
        },
        // floorWiseTotalIn(tar_data) {
        //     return Object.values(tar_data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
        // },
        // floorWiseTotalOut(tar_data) {
        //     return Object.values(tar_data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);
        // },
        // showHourlyOutput(data, floor, line, isLast, outputUpdateKeyMap, prevQty) {
        //     // console.log(data);
        //     // console.log(outputUpdateKeyMap)
        //     this.targetFloorKey = outputUpdateKeyMap.floor_key
        //     this.targetLineKey = outputUpdateKeyMap.line_key
        //     this.firstOperandQty = prevQty

        //     this.autoSaveFlag = false;
        //     if (data.id === '') {
        //         this.autoSaveFlag = true;
        //     }
        //     this.hourlyOutputLoading = true;
        //     // let obj = { data: this.result_data, input: this.fields };
        //     // console.log(data, floor, line, isLast)
        //     this.hourlyModalData.daily_production_id = data.id;
        //     this.hourlyModalData.production_date = this.fields.production_date;
        //     this.hourlyModalData.hr_line_id = line.id;

        //     this.floor = null;
        //     this.line = {};
        //     this.displayHourlyOutputTable = false;
        //     this.hourlyOutputData = [];
        //     this.isLast = isLast;
        //     let dailyProduction = {};
        //     let resultDataValues = Object.values(this.result_data);
        //     let mapTreminator = false;
        //     resultDataValues.map(resultData => {
        //         if (mapTreminator) {
        //             return;
        //         }
        //         let resDataVal = Object.values(resultData);
        //         resDataVal.map((res, keys) => {
        //             if (mapTreminator) {
        //                 return;
        //             }
        //             if (res.value.length > 0) {
        //                 let value = Object.values(res.value)
        //                 let index = value.findIndex(v => {
        //                     // console.log(v);
        //                     // console.log(data);
        //                     return v.po_id == data.po_id && v.pt_daily_line_target_id == data.pt_daily_line_target_id;
        //                 })

        //                 if (index != -1) {
        //                     dailyProduction = {
        //                         ...value[index],
        //                         prod_qty: resDataVal[keys].out_qty,
        //                         pt_daily_line_target_id: resDataVal[keys].id,
        //                         status: this.fields.status,
        //                         prod_date: resDataVal[keys].production_date,
        //                         prod_unit_id: resDataVal[keys].hr_unit_id,
        //                     }
        //                     mapTreminator = true;
        //                 }
        //             }
        //         });
        //     })

        //     // console.log(dailyProduction);
        //     let dataToBeSent = { daily_production_id: data.id }
        //     if (data.id == null || data.id == "") {
        //         dataToBeSent = {
        //             ...dataToBeSent,
        //             daily_production: dailyProduction,
        //             input: this.fields
        //         }
        //     }
        //     axios
        //         .post(this.url + '/production-tracking/hourly-production-outputs', dataToBeSent)
        //         .then(response => {
        //             this.displayHourlyOutputTable = true;
        //             if (response.data.type == 'success') {
        //                 this.hourlyModalData.daily_production_id = response.data.data.daily_production_id;
        //                 this.hourlyOutputData = response.data.value.hourly_outputs;
        //                 let hour = parseFloat(response.data.value.target.hour);
        //                 let targetQty = parseFloat(response.data.value.target.target_qty);
        //                 let targetPerHour = targetQty / hour;
        //                 this.hourlyTarget = Math.ceil(targetPerHour);
        //                 this.hourOutputTotal = response.data.data.daily_production.prod_qty;

        //                 // console.log('dfasdf');
        //                 // find selected unit index
        //                 let unitIndex = this.attributes.units.findIndex(unit => {
        //                     return unit.hr_unit_id == this.fields.unit_id
        //                 });
        //                 // console.log("unit index: " + unitIndex);

        //                 let operationIndex = this.attributes.operation_types.findIndex(operation => {
        //                     return operation.opr_id == this.fields.opr_id;
        //                 });

        //                 // console.log("operation index: " + operationIndex);
        //                 if (unitIndex != -1) {
        //                     this.hourlyOutputHeadingData.unit = this.attributes.units[unitIndex].hr_unit_name;
        //                 }

        //                 if (operationIndex != -1) {
        //                     this.hourlyOutputHeadingData.operation = this.attributes.operation_types[operationIndex].opr_name;
        //                 }

        //                 this.hourlyOutputHeadingData.current_date = this.attributes.current_date;
        //                 this.hourlyOutputHeadingData.production_date = this.fields.production_date;
        //                 this.hourlyOutputHeadingData.floor = this.attributes.floors[parseInt(response.data.value.target.hr_floor_id)];
        //                 this.hourlyOutputHeadingData.line = line.name;
        //                 this.hourlyOutputHeadingData.per_hour_target = this.hourlyTarget;
        //                 this.hourlyOutputHeadingData.stl_no = data.stl_no;
        //                 this.hourlyOutputHeadingData.order_code = data.order_code;
        //                 this.hourlyOutputHeadingData.po_no = data.po_no;
        //                 this.hourlyOutputHeadingData.clr_name = data.clr_name;
        //                 this.hourlyOutputHeadingData.clr_qty = data.clr_qty;
        //                 this.hourlyOutputHeadingData.in_qty = data.in_qty;
        //                 // console.log(this.hourlyOutputHeadingData);
        //                 // this.po_loading = false;
        //                 this.outputUpdateKeyMap = outputUpdateKeyMap;
        //                 this.hourlyOutputLoading = false;
        //                 $("#hourlyOutputModal").modal('show');
        //             } else {
        //                 $.notify(response.data.message, response.data.type);
        //             }
        //         })
        //         .catch(error => {
        //             this.hourlyOutputLoading = false;
        //             $("#hourlyOutputModal").modal('hide');
        //             // console.log(error);
        //             if (error && error.response && error.response.status == 500) {
        //                 $.notify(error.response.data.message);
        //             }

        //             if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
        //                 $.notify("Your session has expired. Redirect to login in 3 second.", "error");

        //                 setTimeout(() => {
        //                     window.location.replace(`${window.location.origin}/login`);
        //                 }, 3000);
        //             }
        //         });
        // },
        // closeHourlyOutputModal() {

        //     this.displayHourlyOutputTable = false;
        //     let daily_production_id = this.hourlyModalData.daily_production_id;
        //     this.hourlyOutputData = [];
        //     this.hourlyTarget = 0;
        //     this.isLast = false;
        //     this.hourlyModalData = {}
        //     this.floor = null;
        //     this.line = {};
        //     this.hourlyOutputHeadingData = {};

        //     axios
        //         .get(`/production-tracking/daily-production/${daily_production_id}`)
        //         .then(response => {

        //             // console.log("floor:"+this.targetFloorKey);
        //             // console.log("line:" + this.targetLineKey);
        //             // console.log("--------------");

        //             let firstOperandQty = this.firstOperandQty;

        //             let floor = parseInt(this.targetFloorKey);
        //             let line = parseInt(this.targetLineKey);

        //             let floorTotalRef = this.$refs[`floorTotal_${floor}`];
        //             let lineTotalRef = this.$refs[`lineTotal_${line}`];

        //             if (floorTotalRef != undefined && floorTotalRef.length > 0) {
        //                 let floorTotalValue = parseInt(floorTotalRef[0].getAttribute('data-ref-value'));
        //                 let floorTotalNewValue = floorTotalValue - firstOperandQty + parseInt(response.data.prod_qty);

        //                 floorTotalRef[0].innerHTML = floorTotalNewValue;
        //                 floorTotalRef[0].setAttribute('data-ref-value', floorTotalNewValue);
        //             }

        //             if (lineTotalRef != undefined && lineTotalRef.length > 0) {
        //                 let lineTotalValue = parseInt(lineTotalRef[0].getAttribute('data-ref-value'));
        //                 let lineTotalNewValue = lineTotalValue - firstOperandQty + parseInt(response.data.prod_qty);

        //                 lineTotalRef[0].innerHTML = lineTotalNewValue
        //                 lineTotalRef[0].setAttribute('data-ref-value', lineTotalNewValue)
        //             }

        //             // console.log(floorTotalRef[0].getAttribute('data-ref-value'));
        //             // console.log(lineTotalRef[0].getAttribute('data-ref-value'));
        //             // console.log(this.firstOperandQty)
        //             // console.log("--------------");
        //             // console.log(floorTotalNewValue);
        //             // console.log(lineTotalNewValue);

        //             this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].out_qty = response.data.prod_qty;
        //             if (this.autoSaveFlag === true) {
        //                 this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].id = daily_production_id;
        //             }

        //             this.outputUpdateKeyMap = {};
        //         })
        //         .catch(error => {
        //             if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
        //                 $.notify("Your session has expired. Redirect to login in 3 second.", "error");

        //                 setTimeout(() => {
        //                     window.location.replace(`${window.location.origin}/login`);
        //                 }, 3000);
        //             }
        //         });

        //     /*if(this.autoSaveFlag === true){
        //         this.dailyProductionLoad();
        //     }else{
        //         this.displayHourlyOutputTable = false;
        //         let daily_production_id = this.hourlyModalData.daily_production_id;
        //         this.hourlyOutputData = [];
        //         this.hourlyTarget = 0;
        //         this.isLast = false;
        //         this.hourlyModalData = {}
        //         this.floor = null;
        //         this.line = {};
        //         this.hourlyOutputHeadingData = {};

        //         axios.get(`/production-tracking/daily-production/${daily_production_id}`)
        //             .then(response => {
        //                 this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].out_qty = response.data.prod_qty;
        //                 this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].id = daily_production_id;

        //                 this.outputUpdateKeyMap = {};
        //             });
        //     }*/


        // },
        // updateLineTotal(prd_data)
        // {
        //     prd_data.out_qty = prd_data.value.reduce((total,val) => parseInt(total) + parseInt(val.out_qty||0),0);
        // },
        // checkAll()
        // {
        //     this.checkAllPo = !this.checkAllPo;
        //     if(this.checkAllPo)
        //     {
        //         this.outSideSelectedPo = [...this.outSidePoList];
        //     }else{
        //         this.outSideSelectedPo = [];
        //     }
        // },
        // confirmSelectedPo()
        // {
        //     if(this.outSideSelectedPo.length > 0)
        //     {
        //         this.outside_production = [...this.outside_production,...this.outSideSelectedPo];
        //         this.outSidePoModal = false;
        //     }else{
        //         $.notify('Please select at least one PO','error');
        //     }
        // },
        // showPOList()
        // {
        //     this.checkAllPo = false;
        //     this.outSidePoLoader = false;
        //     this.outSidePoModal = true;
        //     this.outSidePoList = [];
        //     this.outSideSelectedPo = [];
        //     this.searchParams = {
        //         po:'',
        //         order:'',
        //         style:'',
        //         date:''
        //     };
        // },
        // focusNext(event) {
        //     const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
        //     const index = inputs.indexOf(event.target);
        //     if (index < inputs.length) {
        //             inputs[index + 1].focus();
        //     }
        // },

        // searchPO()
        // {

        //     if(this.searchParams.po.length > 0 || this.searchParams.order.length > 0 || this.searchParams.style.length > 0)
        //     {
        //         this.outSidePoLoader = true;
        //         axios
        //         .post(this.url + '/production-tracking/daily-production-po', { input: this.fields, search: this.searchParams })
        //         .then(response => {
        //             if (response.data.type === 'success') {
        //                 this.outSidePoList = response.data.value;
        //                 if(this.outside_production.length > 0)
        //                 {
        //                     const poIds = this.outside_production.map(item => parseInt(item.po_id));
        //                     this.outSidePoList = this.outSidePoList.filter(item => !poIds.includes(parseInt(item.po_id)));
        //                 }
        //                 this.outSidePoLoader = false;
        //             } else {
        //                 this.outSidePoLoader = false;
        //                 $.notify(response.data.message, response.data.type);
        //             }
        //         })
        //         .catch(error => {

        //             this.outSidePoLoader = false;
        //             if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
        //                 $.notify("Your session has expired. Redirect to login in 3 second.", "error");

        //                 setTimeout(() => {
        //                     window.location.replace(`${window.location.origin}/login`);
        //                 }, 3000);
        //             }
        //         });
        //     }
        // }

    }
}
</script>
<style scoped>
.modal-open .apps-modal .modal-dialog {
    max-width: 89%;
    left: 140px;
}

.add-new-line {
    padding-top: 4px !important;
}

.prod-relative {
    position: relative;
}

.prod-relative button {
    position: absolute;
    left: -8px;
    top: 7px;
    color: #089bab;
    cursor: pointer;
}

.table-quick thead tr th {
    position: sticky;
    top: 0;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}

.auto_fixed_sec {
    position: sticky;
    top: 45px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    background: #f9f9f9;
    z-index: 2;
    border-bottom: 1px solid #ccc;
}

.cost_making {
    height: calc(100vh - 305px);
    overflow: auto;
}

th {
    white-space: nowrap !important;
}

td {
    white-space: nowrap !important;
}

.flex-space-between {
    display: flex;
    justify-content: space-between;
}

.flex-space-between>span {
    line-height: 31px;
}
.sticky-head2{
    position: sticky;
    top: 30px;
    background: white;
    z-index: 999;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: white;
    z-index: 999;
}
@media print {
    .pagebreak {
        page-break-before: always !important;
    }
}

a.nav-link {
    border: 2px solid #5294a9; 
    min-width: 100px; 
    text-align: center; 
    border-radius: 24px; 
    margin: 0 10px 10px;
}

a.nav-link.active {
    background-color: rgb(82, 148, 169);
    color: white;
    font-weight: 700;
}

mark {
    font-size: 22px; background-color: #fad61a !important;
}
.accordion-title::before {
    content: "" !important;
    display: none !important;
}
</style>

