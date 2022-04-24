<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-9 report-top-section">
                        <!-- Start :: Unit Select Box -->
                        <div class="row">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p btn-outline-primary" @click="openNav('unit', 'click')" @mouseover="openNav('unit', 'mouseover')" @mouseleave="openNav('unit', 'mouseleave')">Unit</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="departShow" class="sidepanel z-index-3 w-100" v-if="showAttributes.unit.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select v-model="fields.unit" :options="attributes.unitList" label="hr_unit_short_name" :reduce="hr_unit=>hr_unit.hr_unit_short_name" placeholder="Choose Unit..." >
                                                    
                                                </v-select>
                                                <label for="unit"> Unit </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Unit Select Box -->
                        <!-- Start :: Buyer Select Box -->
                        <div class="row pt-4">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p btn-outline-primary" @click="openNav('buyer', 'click')" @mouseover="openNav('buyer', 'mouseover')" @mouseleave="openNav('buyer', 'mouseleave')">Buyer</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="departShow" class="sidepanel z-index-3 w-100" v-if="showAttributes.buyer.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select v-model="fields.buyer" :options="attributes.buyers" label="b_name" :reduce="buyer=>buyer.b_name" placeholder="Choose Buyer..." >
                                                    
                                                </v-select>
                                                <label for="buyer">Buyer</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Buyer Select Box -->
                        <!-- Start :: Style Select Box -->
                        <div class="row pt-4">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p btn-outline-primary" @click="openNav('style', 'click')" @mouseover="openNav('style', 'mouseover')" @mouseleave="openNav('style', 'mouseleave')">Style</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="departShow" class="sidepanel z-index-3 w-100" v-if="showAttributes.style.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select v-model="fields.style" :options="attributes.styles" label="stl_no" :reduce="style=>style.stl_no" placeholder="Choose Style..." >
                                                    
                                                </v-select>
                                                <label for="style">Style</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Style Select Box -->
                        <!-- Start :: Brand Select Box -->
                        <div class="row pt-4">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p btn-outline-primary" @click="openNav('brand', 'click')" @mouseover="openNav('brand', 'mouseover')" @mouseleave="openNav('brand', 'mouseleave')">Brand</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="departShow" class="sidepanel z-index-3 w-100" v-if="showAttributes.brand.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select v-model="fields.brand" :options="attributes.brands" label="br_name" :reduce="brand=>brand.br_name" placeholder="Choose Brand..." >
                                                    
                                                </v-select>
                                                <label for="brand">Brand</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Brand Select Box -->
                        <!-- Start :: Year Input Box -->
                        <div class="row pt-4">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p btn-outline-primary" @click="openNav('year', 'click')" @mouseover="openNav('year', 'mouseover')" @mouseleave="openNav('year', 'mouseleave')">Year</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="departShow" class="sidepanel z-index-3 w-100" v-if="showAttributes.year.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <input type="text" id="year" v-model="fields.year" autocomplete="off" class="form-control">
                                                <label for="year"> Year </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Year Input Box -->
                        <!-- Start :: Month Select Box -->
                        <div class="row pt-4">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p btn-outline-primary" @click="openNav('month', 'click')" @mouseover="openNav('month', 'mouseover')" @mouseleave="openNav('month', 'mouseleave')">Month</button> 
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="departShow" class="sidepanel z-index-3 w-100" v-if="showAttributes.month.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select v-model="fields.month" :options="attributes.months" label="name" :reduce="month=>month.value" placeholder="Choose Month..." >
                                                    
                                                </v-select>
                                                <label for="month">Month</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Month Select Box -->
                    </div>

                    <!-- Left Side End:: Search Input Fileds -->

                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                    <div class="col-sm-3">
                        <!-- Start :: Report Type Select Box -->
                        <div v-if="attributes.lastSegment === 'builder'" class="form-group has-float-label select-search-group capitalize">
                            <v-select v-model="fields.report_type" :options="getType" label="key" :reduce="report_type => report_type.value" placeholder="Choose report type..." @input="reportChange">
                              </v-select>
                            <label for="report_type">Report Type </label>
                        </div>
                        <!-- End :: Report Type Select Box -->
                        <!-- Start :: Available Columns Checkbox -->
                        <div class="report_format_section">
                            <hr>
                            <div class="column_section" v-if="columnSection">
                                <div class="form-group mb-2">
                                    <label for="" class="m-0 fwb"><h5>Available Column </h5></label> 
                                    <hr class="mt-2"> 
                                    <div :class="fields.report_type === 'attendance'?'scolumn_section_content':'column_section_content'" id="column-section">
                                        <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availableColumn" :key="column.sl">
                                            <input type="checkbox" v-model="fields.columns" :value="column" :id="'top-'+column.sl" checked="checked" class="custom-control-input bg-primary sta"> 
                                            <label :for="'top-'+column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                         <!-- End :: Available Columns Checkbox -->
                    </div>
                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                </div>
                
                <div class="row ">
                    <div class="col">
                        <div class="form-group text-center pull-right">
                            <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-search"></i> Generate</button>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <router-view :key="$route.path" :attributes="attributes" :fields="fields" :availcolumn="availableColumn" ></router-view>
        </div>
    </div>
</template>
<script>
import VueRouter from 'vue-router';
import Report from './Report';
const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/merch/reports/builder?:report_type',
            name: 'filterReport', 
            component: Report,
            props: true
        }
    ],
    linkActiveClass:'active'
});
const originalPush = VueRouter.prototype.push
VueRouter.prototype.push = function push(location) {
    return originalPush.call(this, location).catch(err => err)
}
export default {
    name: "Report",
    data() {
        return {
            base_url: window.location.origin,
            errors:[],
            reportShow:false,
            columnSection:true,
            showAttributes:{
                unit:{'show':false},
                year:{'show':false},
                buyer:{'show':false},
                style:{'show':false},
                month:{'show':false},
                brand:{'show':false},
                ex_factory_date:{'show':false},
            },
            fields: {
                report_type:'load_vs_capacity',
                unit: '',
                year: '',
                buyer: '',
                style: '',
                month: '',
                brand: '',
                ex_factory_date: '',

                columns:[
                    {'sl':1,'name':'month_year'},
                    {'sl':2,'name':'reserve_planed'},
                    {'sl':3,'name':'grand_total_qty'},
                    {'sl':4,'name':'total_capacity'},
                    {'sl':5,'name':'total_utilised'},
                    {'sl':6,'name':'total_sah'}
                ],
            },
            availableColumn:[
                {'sl':1,'name':'month_year'},
                {'sl':2,'name':'reserve_planed'},
                {'sl':3,'name':'grand_total_qty'},
                {'sl':4,'name':'total_capacity'},
                {'sl':5,'name':'total_utilised'},
                {'sl':6,'name':'total_sah'},
                {'sl':7,'name':'order_no'},
                {'sl':8,'name':'file_no'},
                {'sl':9,'name':'buyer'},
                {'sl':10,'name':'style'},
                {'sl':11,'name':'style_ref_2'},
                {'sl':12,'name':'brand'},
                {'sl':13,'name':'month'},
                {'sl':14,'name':'year'},
                {'sl':15,'name':'season'},
                {'sl':16,'name':'order_quantity'},
                {'sl':17,'name':'pcd_date'},
                {'sl':18,'name':'ex_factory_date'},
                {'sl':19,'name':'smv'},
                {'sl':20,'name':'sah'},
                {'sl':21,'name':'cm'},
                {'sl':22,'name':'wash_cm'},
                {'sl':23,'name':'total_fob'},
                {'sl':24,'name':'po_no'},
                {'sl':25,'name':'po_quantity'},
                {'sl':26,'name':'po_color'},
                {'sl':27,'name':'po_ex_factory_date'},
                {'sl':28,'name':'total_po'},
                {'sl':29,'name':'product_type'},
                {'sl':30,'name':'garment_type'},
                {'sl':31,'name':'gender'},
                {'sl':32,'name':'style_description'},
                {'sl':33,'name':'total_cutting'},
                {'sl':34,'name':'total_sewing'},
                {'sl':35,'name':'total_wash_send'},
                {'sl':36,'name':'total_wash_receive'},
                {'sl':37,'name':'total_finishing'},
                {'sl':38,'name':'total_packing'},
                {'sl':39,'name':'total_ship'}
            ],

            getType:[
                {'key':'Load VS Capacity','value':'load_vs_capacity'},
                {'key':'Capacity Utilization','value':'capacity_utilization'},
                {'key':'Style Details','value':'style_details'},
                {'key':'Production Status','value':'production_status'},
                {'key':'Order Details','value':'order_details'},
                {'key':'Order PO Details','value':'order_po_details'}
            ],
        }
    },
    props:['attributes'],
    router,
    computed: {
        columnSequence(){
            return _.orderBy(this.fields.columns, 'sl', 'asc');
        },
    },
    methods:{
        //On Click, Mouse Over and Mouse Leave Show Hide Search Input Fields
        openNav(type, category){
            let flag = 0;
            let set = 0;
            if(category === 'click'){
                flag = 1;
            }
            if(this.showAttributes[type].flag === 1){
                set = 1;
            }
            if(flag === 1 || set === 0){
                if(flag === 1 && set === 0){
                    this.showAttributes[type].show = true;
                }else{
                    if(category === 'mouseover'){
                        this.showAttributes[type].show = true;
                    }else if(category === 'mouseleave'){
                        this.showAttributes[type].show = false;
                    }else{
                        this.showAttributes[type].show = this.showAttributes[type].show?false:true;
                    }
                }

                if(category === 'click'){
                    this.showAttributes[type].flag = this.showAttributes[type].show?1:0;
                }
            }
        },
        //Available Columns Name Replace Specila Characters with Space
        columnName(text){
            return text.name.replace(/(?:_)/g, ' ');
        },

        filter(){
            let data = $.param(this.fields);
            console.log(data);
            this.$router.push({ name: 'filterReport', params: { report_type: data } });
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange(){
            let type = this.fields.report_type;

            if(type === 'load_vs_capacity'){
                this.fields.columns =[
                    {'sl':1,'name':'month_year'},
                    {'sl':2,'name':'reserve_planed'},
                    {'sl':3,'name':'grand_total_qty'},
                    {'sl':4,'name':'total_capacity'},
                    {'sl':5,'name':'total_utilised'},
                    {'sl':6,'name':'total_sah'}
                ];
            }else if(type === 'capacity_utilization'){
                this.fields.columns =[];
            }else if(type === 'style_details'){
                this.fields.columns =[
                    {'sl':9,'name':'buyer'},
                    {'sl':10,'name':'style'},
                    {'sl':12,'name':'brand'},
                    {'sl':29,'name':'product_type'},
                    {'sl':30,'name':'garment_type'},
                    {'sl':15,'name':'season'},
                    {'sl':19,'name':'smv'},
                    {'sl':14,'name':'year'},
                    {'sl':31,'name':'gender'}
                ];
            }else if(type === 'production_status'){
                this.fields.columns =[
                    {'sl':7,'name':'order_no'},
                    {'sl':9,'name':'buyer'},
                    {'sl':10,'name':'style'},
                    {'sl':32,'name':'style_description'},
                    {'sl':24,'name':'po_no'},
                    {'sl':18,'name':'ex_factory_date'},
                    {'sl':25,'name':'po_quantity'},
                    {'sl':33,'name':'total_cutting'},
                    {'sl':34,'name':'total_sewing'},
                    {'sl':35,'name':'total_wash_send'},
                    {'sl':36,'name':'total_wash_receive'},
                    {'sl':37,'name':'total_finishing'},
                    {'sl':38,'name':'total_packing'},
                    {'sl':39,'name':'total_ship'}
                ];
            }else if(type === 'order_details'){
                this.fields.columns =[
                    {'sl':7,'name':'order_no'},
                    {'sl':8,'name':'file_no'},
                    {'sl':13,'name':'month'},
                    {'sl':14,'name':'year'},
                    {'sl':9,'name':'buyer'},
                    {'sl':12,'name':'brand'},
                    {'sl':10,'name':'style'},
                    {'sl':15,'name':'season'},
                    {'sl':16,'name':'order_quantity'},
                    {'sl':17,'name':'pcd_date'},
                    {'sl':18,'name':'ex_factory_date'},
                    {'sl':19,'name':'smv'},
                    {'sl':21,'name':'cm'},
                    {'sl':22,'name':'wash_cm'},
                    {'sl':23,'name':'total_fob'},
                    {'sl':20,'name':'sah'}
                ];
            }else if(type === 'order_po_details'){
                this.fields.columns =[
                    {'sl':7,'name':'order_no'},
                    {'sl':8,'name':'file_no'},
                    {'sl':13,'name':'month'},
                    {'sl':14,'name':'year'},
                    {'sl':9,'name':'buyer'},
                    {'sl':12,'name':'brand'},
                    {'sl':10,'name':'style'},
                    {'sl':11,'name':'style_ref_2'},
                    {'sl':15,'name':'season'},
                    {'sl':16,'name':'order_quantity'},
                    {'sl':18,'name':'ex_factory_date'},
                    {'sl':17,'name':'pcd_date'},
                    {'sl':21,'name':'cm'},
                    {'sl':22,'name':'wash_cm'},
                    {'sl':23,'name':'total_fob'},
                    {'sl':24,'name':'po_no'},
                    {'sl':26,'name':'po_color'},
                    {'sl':27,'name':'po_ex_factory_date'},
                    {'sl':25,'name':'po_quantity'},
                    {'sl':28,'name':'total_po'}
                ];
            }
            
        },
    },
    mounted(){
        this.fields.year = this.attributes.year;
        if(this.attributes.input.report_type !== undefined && this.attributes.input.report_type !== ''){
            this.fields.report_type = this.attributes.input.report_type;
            this.reportChange();
            // this.filter();
            console.log(this.fields);

        }
    }
}
</script>
<style scoped>
    .custom-control-label{
        min-width: 45px;
    }
    .sidepanel  {
        width: auto;
        position: absolute;
        z-index: 1;
        height: auto;
        top: 0;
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