<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-heading bg-white">
                    <div class="row">
                        <div class="col-md-8 col-sm-12 pb-0">
                            <button type="button" class="btn btn-sm mr-3" :class="fields.report_type === type.value ? 'btn-primary' : 'btn-outline-primary'" v-for="(type,i) in report_types" :key="i" @click="fields.report_type = type.value">{{ type.key }}</button>
                        </div>
                         <div class="col-md-2 col-sm-12 pb-0">
                            <div class="form-group has-float-label mb-0">
                                <input type="month" v-model="fields.month" @change="getFromDate" id="month" class="form-control">
                                <label for="month">Month</label>
                            </div>
                        </div>
                        <div class="col-md-1 col-sm-12 pb-0">
                            <div class="form-group has-float-label mb-0">
                                <label for="month">Currency</label>
                                <div class="custom-input-div">
                                    <input type="radio" id="usd" v-model="fields.currency" value="USD">
                                    USD
                                    <input type="radio" id="bdt" v-model="fields.currency" value="BDT"  style="margin-left: 3px;">
                                    BDT
                                </div>
                            </div>
                        </div>
                        <div class="col-md-1 col-sm-12 pb-0 text-right">
                            <div class="form-group mb-0">
                                <button type="button" class="btn btn-sm btn-primary mr-3" @click="getData"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-sm btn-danger" @click="refreshTable"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="panel-body">
                    <div class="col-md-12 p-0" id="report-section-container" style="min-height: 450px;">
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
                            <div class="col-md-12" v-if="Object.keys(report_data).length !== 0">
                                <OperatingProfit :report_data="report_data" v-if="report_data.report_type === 'operating_profit'" />
                                <NetProfit :report_data="report_data" v-if="report_data.report_type === 'net_profit'" />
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
import OperatingProfit from './OperatingProfit.vue';
import NetProfit from './NetProfit.vue';
export default {
    components: { NetProfit,OperatingProfit},
    name:'OperatingAndNetProfitReport',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                month:null,
                report_type:null,
                month_data:[
                    { month: "Jan-25", amount: 100000 },
                    { month: "Feb-25", amount: 25000 },
                    { month: "Mar-25", amount: 100000 },
                    { month: "Apr-25", amount: 150000 },
                    { month: "May-25", amount: 175000 },
                    { month: "Jun-25", amount: 50000 },
                    { month: "Jul-25", amount: 175000 },
                    { month: "Aug-25", amount: 25000 },
                    { month: "Sep-25", amount: 275000 },
                    { month: "Oct-25", amount: 275000 },
                    { month: "Nov-25", amount: 0 },
                    { month: "Dec-25", amount: 0 }
                ]
            },
            month:null,
            report_types:[{value:'operating_profit',key:"Operating Profit"},{value:'net_profit',key:"Net Profit"}],

            
        };
    },
    created() {
       this.defaultSetValue();
    },
    mounted() {

    },
    methods: {
        defaultSetValue()
        {
            this.fields.month = moment().subtract(1, 'months').format('YYYY-MM');
            this.fields.from_date = moment(this.fields.month).startOf('year').format('YYYY-MM-DD');
            this.fields.to_date = moment(this.fields.month).endOf('month').format('YYYY-MM-DD');
            this.fields.currency = 'USD';
        },
        async getData() {
            if(!this.fields.report_type)
            {
                $.notify('Please select report type!','error');
                return;
            }
            if(!this.fields.month)
            {
                $.notify('Please select year!','error');
                return;
            }
           
            this.loader = true;
            this.report_data = {};
            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );
            await axios
                .get('/accounting/operating-and-net-profit-report-data', {params:this.fields})
                .then((res) => {
                    this.report_data = res.data;
                    this.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
            

        },

        refreshTable() {
            this.fields = {
                report_type:null,
                unit_id:'',
                sub_unit_id:'',
                from_date:'',
                to_date:'',
                currency:'',
                show_ledger:false
            };
            this.defaultSetValue();
            this.report_data = {};
        },
        getFromDate()
        {
            this.fields.to_date =   moment(this.fields.month).endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.month).startOf('year').format('YYYY-MM-DD');
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        numberFormat(value,decimal=0)
        {
            return new Intl.NumberFormat('en-IN', {minimumFractionDigits: decimal}).format(value);
        },
       
    }
}
</script>

<style scoped>
/* .report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
} */
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head-bottom{
    position:sticky;
    top:29px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    bottom:0;
    background: #fff;
}
th, td{
    vertical-align: middle !important;
}
.p-top-30{
    top: 30px !important;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.cursor-pointer{cursor: pointer;position: absolute;left: -45px;}
.fs-18{font-size: 18px;}
.pl-40{padding-left: 40px !important;}
.table-bordered th, .table-bordered td {
    border: 1px solid #888;
}
.ledger-text{cursor: pointer;}
.checkbox-container {
  display: block;
  margin-bottom: 10px;
}
.custom-table th,.custom-table td,.custom-table b,.custom-table strong,.custom-table span {
    white-space: nowrap !important;
    font-size: 11px !important;
    padding: 0px 2px !important;
}
</style>
