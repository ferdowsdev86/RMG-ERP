<template>
    <div>
        <div class="panel">
            <div class="panel-body py-1">
                <template v-if="attributes.input.type == 1">
                    <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                        <li class="nav-item" style="position:relative;margin-right: 20px;margin-bottom: 10px;">
                            <a @click="reportChange('skillMatrix')" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true">
                                {{ 'Skill Matrix' }}
                            </a>
                        </li>
                        <li class="nav-item" style="position:relative;margin-right: 20px;margin-bottom: 10px;">
                            <a @click="reportChange('pgSkillMatrix')" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true">
                                {{ 'PG Skill Matrix' }}
                            </a>
                        </li>
                        <!-- <li class="nav-item" style="position:relative;margin-right: 20px;margin-bottom: 10px;">
                            <a @click="reportChange('operationWiseManpower')" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true">
                                {{ 'Operation Wise Manpower' }}
                            </a>
                        </li> -->

                    </ul>
                </template>
                <template v-if="attributes.input.type == 2">
                    <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                        <li class="nav-item" style="position:relative;margin-right: 20px;margin-bottom: 10px;">
                            <a @click="reportChange('dayEfficiency')" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true">
                                {{ 'Day Efficiency' }}
                            </a>
                        </li>
                        <li class="nav-item" style="position:relative;margin-right: 20px;margin-bottom: 10px;">
                            <a @click="reportChange('topSheet')" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true">
                                {{ 'Top Sheet' }}
                            </a>
                        </li>
                        <li class="nav-item" style="position:relative;margin-right: 20px;margin-bottom: 10px;">
                            <a @click="reportChange('lineWiseEfficiency')" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true">
                                {{ 'Line Wise Efficiency' }}
                            </a>
                        </li>
                    </ul>
                </template>
            </div>
        </div>
        <!-- reportType -->
        <!-- {{ attributes.units }} -->

        <template v-if="fields.reportType === 'dayEfficiency'">
            <dayEfficiencys :data="attributes" />
        </template>
        <template v-if="fields.reportType === 'topSheet'">
            <topSheets :data="attributes" />
        </template>
        <template v-if="fields.reportType === 'lineWiseEfficiency'">
            <lineWiseEfficiencys :data="attributes" />
        </template>
        <template v-if="fields.reportType === 'skillMatrix'">
            <skillMatrixs :attributes="attributes" />
        </template>
        <template v-if="fields.reportType === 'operationWiseManpower'">
            <skillMatrixs :attributes="attributes" ref="operationWiseManpower" />
        </template>
        <template v-if="fields.reportType === 'pgSkillMatrix'">
            <div class="col-md-12">
                <div class="panel panel-info">
                    <div class="panel-body pb-0">
                        <div class="row">
                            <div class="col-sm-2 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <!-- {{ hr_units }} -->
                                    <v-select v-model="fields.unit" :options="hr_units" label="hr_unit_short_name"
                                                        :reduce="unit=>unit.hr_unit_id" id="unit_id" @input="onChangeUnit" placeholder="Type to search unit ...">
                                                    <template slot="no-options">
                                                    Type to search unit ...
                                                    </template>
                                                    </v-select>
                                    <label for="unit_id">Unit</label>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-2 px-1" style="flex: 0 0 11.666667%">
                                <div class="form-group m-0 has-float-label">
                                    <input
                                        type="date"
                                        v-model="fields.from_date"
                                        class="report_date datepicker form-control"
                                        id="from_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    <label for="from_date">Date</label>
                                </div>
                            </div>
                            <div class="col-sm-5 col-md-2" >
                                <div class="form-group m-0 text-center" style="width: 50%;float: left;">
                                    <button
                                        type="button"
                                        class="btn btn-success btn-sm mr-3 text-white" title="Search"
                                        @click="getDataOperation()"
                                    >
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <!-- <button
                                        type="button"
                                        class="btn btn-danger btn-sm  text-white" title="Reset"
                                        @click="reload()"
                                    >
                                        <i class="fa fa-refresh"></i>
                                    </button> -->
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" v-if="loader">
                <div class="col">
                    <div class="panel">
                        <div class="panel-body pt-5">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading">
                                    <div id="container-loader">
                                        <div id="one"></div>
                                        <div id="two"></div>
                                        <div id="three"></div>
                                    </div>
                                    <div id="four"></div>
                                    <div id="five"></div>
                                    <div id="six"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="row">
            <pgSkillMatrixs :item="resultData" ref="pgSkillMatrix" />
            </div>
        </template>






        <!-- <div class="report-section" id="report-section-container">
            <router-view :key="$route.path" :attributes="attributes" :fields="fields" :availcolumn="availableColumn" ></router-view>
        </div> -->
    </div>
</template>
<script>
    import Report from './Report';
    import dayEfficiencys from './../day-efficiency/index.vue';
    import topSheets from './../top-sheet/index.vue';
    import lineWiseEfficiencys from './../line-wise-efficiency/index.vue';
    import skillMatrixs from './../SkillMatrix/IndexNew.vue';
    import pgSkillMatrixs from './../reports/PgSkillMatrix.vue';

    // import lineEfficiencyAnalysiss from './../line-efficiency-analysis/index.vue';
    import { data } from 'jquery';

    export default {
        name: "IE-Adv-Report",
        components:{dayEfficiencys,topSheets,lineWiseEfficiencys,skillMatrixs,pgSkillMatrixs},
        data() {
            return {
                base_url: window.location.origin,
                errors:[],
                reportShow:false,
                loader:false,
                resultData: [],
                monthSection:false,
                columnSection:true,
                eojSection: false,
                query:{
                    unit_id:'',
                },
                dataRow:{
                    auth_user_unit:[],
                    units:[],
                },

                fields: {
                    reportType:this.attributes.reportType,
                    report_type:'skill-matrix',
                    unit: [],
                    from_date:'',
                    location: [],
                    otnonot:['1'],
                    emp_type:['3'],
                    emp_status:['1'],
                    report_format: 0,
                    report_group:'as_unit_id',
                    year_month: '',
                    to_date: '',
                    from_date: '',
                    date_type: 'month',
                    columns:[{'sl':3,'name':'id'},{'sl':4,'name':'name'},{'sl':8,'name':'designation'},{'sl':12,'name':'doj'},{'sl':17,'name':'line'},{'sl':18,'name':'salary'},{'sl':19,'name':'basic'},{'sl':34,'name':'last_increment'},{'sl':35,'name':'last_update'}],
                    department:[],
                    designation:[],
                    to_designation:'',
                    section:[],
                    min_sal: 0,
                    max_sal: 0,
                    min_len: 0,
                    max_len: null,
                    designation_condition: '=',
                    operation:[],
                    floor_ids:[],
                    order_id:null,
                    stl_id:null
                },
            }
        },
        props:['attributes'],
        // router,
        computed: {
            columnSequence(){
                return _.orderBy(this.fields.columns, 'sl', 'asc');
            },
            yearYear(){
                const current = new Date();
                const month = ((current.getMonth()+1) < 10 ? '0' : '') + (current.getMonth()+1);
                return current.getFullYear()+'-'+month;
            }
        },
    methods: {

        reportChange(type){


            this.fields.reportType = type;
            // activeTab
            if(type === 'skillMatrix'){
                this.attributes.activeTab = '';
                this.attributes.activeTab = 'skll-matrix';

            } else if(type === 'operationWiseManpower'){
                this.attributes.activeTab = '';
                this.attributes.activeTab = 'operation-skll-matrix';
                this.$refs.operationWiseManpower.getDataOperation(this.query);
            } else if(type === 'pgSkillMatrix'){

                this.fields.report_type = 'pg-skill-matrix';
                this.getDataOperation();
            }



            this.dataRow.auth_user_unit = this.attributes.auth_user_unit;
            this.dataRow.units = this.attributes.units;
        },
        onChangeUnit(selectedUnit) {
            this.fields.unit = [];
            this.fields.unit.push (selectedUnit);
        },

        getDataOperation(){
            this.loader = true;
            // if(this.fields.unit){
            //     this.fields.unit
            //     this.fields.unit = this.fields.unit;
            // }else{
            //     this.fields.unit.push (this.attributes.auth_user_unit);
            // }
            this.fields.otnonot.push (1);
            this.fields.emp_type.push (3);
            this.fields.emp_status.push (1);
            this.fields.to_date = this.fields.from_date;
            axios.get("/ie/reports/builder-data",{params: this.fields,})
                .then((response) => {
                    this.resultData = response.data.data;
                    console.log(this.resultData);
                    this.loader = false;
                })
                .catch((error) => {
                    console.log(error);
                });
        }


        },
        mounted(){
            this.query.unit_id = this.attributes.auth_user_unit;
            this.fields.from_date = this.attributes.date;
            this.hr_units = this.attributes.hr_units;
            // this.fields.unit =  this.attributes.auth_user_unit;
            this.fields.unit.push (this.attributes.auth_user_unit)
            // this.getOperation = this.attributes.operation;
            // this.getDesignation = this.attributes.designation;
            // this.fields.min_sal = this.attributes.salaryMin;
            // this.fields.max_sal = this.attributes.salaryMax;
            // this.fields.year_month = this.attributes.yearMonth;
            // this.fields.to_date = this.attributes.date;
            // this.fields.from_date = this.attributes.date;
            // if(this.attributes.input.report_type !== undefined && this.attributes.input.report_type !== ''){
            //     this.fields.report_type = this.attributes.input.report_type;
            //     this.reportChange();

            // }
        }
    }
</script>
<style scoped>

    .nav-pills .nav-link[data-v-18f368e2] {
        color: #089bab;
        background: #ceebee;
        border-radius: 25px;
    }
    a{
        border: 1px solid #089bab;
    }
    .nav-pills .nav-item a {
        color: #393c52;
        font-family: Poppins, sans-serif;
        border: 1px solid #089bab;
    }
    .custom-control-label{
        min-width: 45px;
    }
    .sidepanel  {
        width: auto;
        position: absolute;
        z-index: 1;
        height: auto;
        top: 20px;
        left: 0;
        display: inline-block;
    }
    .form-control {
        height: 28px;
    }
    .custom-control {
        padding-top: 4px;
    }
    .report-top-section{
        border-right:1px solid #ccc;
    }
    .input-col {
        z-index:0;
    }
    .z-index-1{
        z-index:1
    }
    .z-index-2{
        z-index:2
    }
    .z-index-3{
        z-index:3
    }
    .column_section_content{
        height: 355px;
        overflow: auto;
        width: auto;
    }
    .scolumn_section_content{
        height: 278px;
        overflow: auto;
        width: auto;
    }
</style>
