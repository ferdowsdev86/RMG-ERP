<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Report Type </label>
                                <div class="custom-input-div">
                                    <template v-for="(type,i) in report_types">
                                        <input type="radio" :id="`type_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.report_type" :value="type.value"  @change="fields.unit_id=null;fields.sub_unit_id = null;" :key="`type_${i}`">
                                        {{ type.key }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" v-if="Number(fields.report_type) === 2">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="custom-input-div">
                                    <template v-for="(unit,i) in units">
                                        <input type="radio" :id="`unit_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id"  @change="fields.sub_unit_id = null" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2" v-if="Number(fields.report_type) === 2 && Number(fields.unit_id) === -2">
                            <div class="form-group has-float-label">
                                <label for="unit">Wash Unit </label>
                                <div class="custom-input-div">
                                    <template v-for="option in options">
                                           
                                            <input
                                                type="checkbox"
                                                :value="option.id"
                                                :checked="fields.sub_unit_id === option.id" :class="option.id === 17 ? 'ml-3' : ''"
                                                @change="selectOption(option.id)"  :key="`wash_unit_${option.id}`"
                                            />
                                            {{ option.name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <input type="month" v-model="month" id="month" @change="getFromDate" class="form-control">
                                <label for="month">Month</label>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group has-float-label">
                                <label for="month">Currency</label>
                                <div class="custom-input-div">
                                    <input type="radio" id="usd" v-model="fields.currency" value="USD">
                                    USD
                                    <input type="radio" id="bdt" v-model="fields.currency" value="BDT"  style="margin-left: 3px;">
                                    BDT
                                </div>
                            </div>
                        </div>
                        <div class="col-md-1 text-left">
                            <div class="form-group">
                                <button type="button" class="btn btn-sm btn-primary mr-3" @click="getData"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-sm btn-danger" @click="refreshTable"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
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
                                    <AllUnitIncomeStatement :report_data="report_data" v-if="Number(report_data.report_type) === 2 && Number(report_data.unit_id) === -1" />
                                    <UnitMonthWiseIncomeStatement :report_data="report_data" v-else-if="Number(report_data.report_type) === 2 && Number(report_data.unit_id) !== -1" />
                                    <GroupIncomeStatement :report_data="report_data" v-else-if="Number(report_data.report_type) === 1" />
                                </div>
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
import UnitMonthWiseIncomeStatement from './UnitMonthWiseIncomeStatement.vue';
import GroupIncomeStatement from './GroupIncomeStatement.vue';
import AllUnitIncomeStatement from './AllUnitIncomeStatement.vue';
export default {
    components: { GroupIncomeStatement,UnitMonthWiseIncomeStatement,AllUnitIncomeStatement },
    name:'IncomeStatementVariance',
    data() {
        return {
            loader:false,
            groupLoader:false,
            ledgerDetailsModal:false,
            groupDetailsModal:false,
            report_data:{},
            fields:{
                report_type:null,
                unit_id:'',
                sub_unit_id:'',
                from_date:'',
                to_date:'',
                currency:'',
                show_ledger:false
            },
            ledgerData:{},
            groupData:{},
            month:null,
            report_types:[{value:1,key:"Group Report"},{value:2,key:"Unit Wise Report"}],
            options:[
                { id: 8, name: "CEW-1" },
                { id: 17, name: "CEW-2" }
            ]
        };
    },
    props: ['units','exchange_rate_view','report_type','unit_id'],
    created() {
       this.defaultSetValue();
    },
    mounted() {
        if(this.report_type)
        {
            this.fields.report_type = this.report_type;
            if(this.unit_id)
            {
                this.fields.unit_id = this.unit_id;
            }
            this.getData();
        }
    },
    watch: {
        'fields.show_ledger': function(newVal, oldVal) {
            this.report_data.expense_ledger_data.forEach(group=>{
                group.expand = newVal;
            });
        }
    },
    methods: {
        selectOption(optionId) {
            this.fields.sub_unit_id = this.fields.sub_unit_id === optionId ? null : optionId;
        },
        url() {
            // return new URLSearchParams(params).toString();
            const params = new URLSearchParams();
            Object.entries(this.fields).forEach(([key, value]) => {
                if (value !== null && value !== undefined) { // Exclude null or undefined
                    params.append(key, value);
                }
            });
            return params.toString();
        },
        defaultSetValue()
        {
            this.fields.to_date = moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).startOf('year').format('YYYY-MM-DD');
            this.fields.currency = 'USD';
            this.month = moment().subtract(1, 'months').format('YYYY-MM');
        },
        async getData() {
            let flag = false;
            
            if(!this.fields.report_type)
            {
                flag = true;
                $.notify('Please select report type!','error');
            }
            if(Number(this.fields.report_type) === 2 && !this.fields.unit_id)
            {
                flag = true;
                $.notify('Please select unit!','error');
            }
            if(!flag)
            {
                this.loader = true;
                this.report_data = {};

                if(!this.report_type)
                {
                    $("html, body").animate(
                        {
                            scrollTop: $("#report-section-container").offset().top,
                        },
                        2000
                    );
                }
                await axios
                    .get('/accounting/income-statement-report-data', {params:this.fields})
                    .then((res) => {
                        this.report_data = res.data;
                        this.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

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
            this.fields.to_date =  moment().subtract(1, 'months').format('YYYY-MM') === this.month ? moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD') : moment(this.month, 'YYYY-MM').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).startOf('year').format('YYYY-MM-DD');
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
