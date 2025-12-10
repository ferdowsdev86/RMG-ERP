<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body" style="min-height: 600px;">
                    <div class="row">
                        <div class="col-md-12 text-center mb-5 border-bottom-dashed">
                            <h3 class="font-weight-bold">Monthly Performance Report</h3>
                        </div>
                        <div class="col-md-5">
                            <ol class="custom-list">
                                <li v-for="(report,i) in reports" :key="i" :class="['list-item', selected_report_value === report.value ? 'border-success text-success' : '']">
                                    <a @click="setData(report)" ><i class="fa fa-angle-double-right font-weight-bold" aria-hidden="true"></i> {{ report.key }}</a>
                                </li>
                            </ol>
                        </div>
                        <div class="col-md-7 text-center" style="display: flex;justify-content: center;align-items: center;">
                            <img :src="`${url}/assets/business-chart.png`" style="width: 40%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div v-if="reportModal" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header d-flex justify-content-start">
                        <a class="view prev_btn-job float-left" @click="closeModal()" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize float-left font-weight-bold" id="modal-title-right">{{ selected_report_title }}</h5>
                    </div>
                    <div class="modal-body">
                        <OperatingAndNetProfit v-if="['operating_profit','net_profit'].includes(selected_report_value)" :report_type="selected_report_value" />
                        <ProductionPerformance v-if="['production_vs_export','wash_production'].includes(selected_report_value)" :report_type="selected_report_value" />
                        <OperationalKPI v-if="selected_report_value === 'operational_kpi'" :units="units.filter(u => [1,2,3].includes(Number(u.hr_unit_id)))" :report_type="selected_report_value" />
                        <ProfitAndLossReport v-if="selected_report_value === 'profit_loss'" :units="units" :exchange_rate_view="exchange_rate_view" :report_type="selected_report_value" />
                        <IncomeStatementReport v-if="['month_wise_income_statement','group_income_statement','all_unit_income_statement'].includes(selected_report_value)" :units="units.filter(u => Number(u.hr_unit_id) !== 9)" :exchange_rate_view="exchange_rate_view" :unit_id="selected_report_value === 'all_unit_income_statement' ? -1 : (selected_report_value === 'month_wise_income_statement' ? 1 : null)" :report_type="selected_report_value === 'group_income_statement' ? 1 : 2" />
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import ProfitAndLossReport from '../MonthlyBudgetReport/Report.vue';
import OperatingAndNetProfit from '../MonthlyBudgetReport/OperatingAndNetProfitReport/Index.vue';
import OperationalKPI from '../OperationalReport/OperationalKPI.vue';
import ProductionPerformance from '../OperationalReport/ProductionPerformance.vue';
import IncomeStatementReport from '../IncomeStatement/Index.vue';
export default {
    name:'MonthlyPerformanceReport',
    components:{ProfitAndLossReport,IncomeStatementReport,OperatingAndNetProfit,ProductionPerformance,OperationalKPI},
    data() {
        return {
            url:window.origin,
            reportModal:false,
            selected_report_value:null,
            selected_report_title:null,
            reports:[
                {key:'Summary Report & Head Wise Details Report',value:'profit_loss'},
                {key:'Month Wise Performance Report',value:'month_wise_income_statement'},
                {key:'Group Performance Report',value:'group_income_statement'},
                {key:"SBU's YTD Performance Report",value:'all_unit_income_statement'},
                {key:'Operational KPI MTD & YTD',value:'operational_kpi'},
                {key:'Group Performance Operating Profit',value:'operating_profit'},
                {key:'Group Performance Net Profit',value:'net_profit'},
                {key:'Production Vs Export Sewing',value:'production_vs_export'},
                // {key:'Washing',value:'wash_production'},
            ]
        };
    },
    props: ['units','exchange_rate_view'],
    methods: {
        setData(report)
        {
            this.selected_report_title=report.key;
            this.selected_report_value=report.value;
            this.reportModal = true;
        },
        closeModal()
        {
            this.selected_report_title=null;
            this.selected_report_value=null;
            this.reportModal = false;
        }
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
.cursor-pointer{cursor: pointer;position: absolute;left: -30px;}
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
    font-size: 12px !important;
    padding: 0px 2px !important;
}
.custom-list {
    list-style: none;     /* remove default numbers */
    padding-left: 50px;
}

.custom-list .list-item {
    border: 1px solid #089aaa;
    padding: 5px 10px;
    margin-bottom: 12px;
    border-radius: 5px;
    font-size: 15px;
    font-weight: bold;
}
.custom-list .list-item:hover{
    background-color: #089aaa;
    color: white;
}
.custom-list .list-item:hover a{
    color: white;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #d8d8d8 !important;
}
</style>
