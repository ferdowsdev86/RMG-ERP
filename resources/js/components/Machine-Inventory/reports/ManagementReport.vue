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
            <pgSkillMatrixs :item="resultData" ref="pgSkillMatrix" />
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
                this.fields.unit.push (this.attributes.auth_user_unit);
                this.fields.otnonot.push (1);
                this.fields.emp_type.push (3);
                this.fields.emp_status.push (1);
                axios.get("/ie/reports/builder-data",{params: this.fields,})
                    .then((response) => {
                        this.resultData = response.data.data;
                        console.log(this.resultData);
                    })
                    .catch((error) => {
                        console.log(error);
                    });

            }



            this.dataRow.auth_user_unit = this.attributes.auth_user_unit;
            this.dataRow.units = this.attributes.units;
        }

        },
        mounted(){
            this.query.unit_id = this.attributes.auth_user_unit;
            // this.getSection = this.attributes.section;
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
