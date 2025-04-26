<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2 pb-0">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="unit-input-div">
                                    <template v-for="(unit,i) in units">
                                        <input type="radio" :id="`unit_${i}`"
                                            :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.buyer_id"
                                    :options="buyer_list" label="name" :reduce="b=>b.id" id="buyer_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search buyer ...
                                    </template>
                                </v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true"
                                    :options="styleList" label="stl_no" :reduce="style=>style.stl_id" id="ind_style_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="ind_style_id">Style</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 has-float-label">
                                <v-select v-model="fields.order_id" :filterable="true" :options="order_list"
                                    label="order_code" :reduce="(order) =>order.order_id" id="order_id"
                                    @search="onOrderSearch" placeholder="Search order No. ...">
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order_id">Order No.</label>
                            </div>
                        </div>

                        <div style="width:240px;padding-top: 5px;margin-right:15px;">
                            <div class="form-group has-float-label mb-0">
                                <label>Production Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="cut_from_start_date" type="date"
                                            v-model="fields.from_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="cut_to_start_date" type="date"
                                            v-model="fields.to_date"
                                            style="height: 28px !important;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-10 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.po_id" @search="onPOSearch" :filterable="true"
                                    :options="po_list" label="label" :reduce="po=>po.po_id" id="po_id"
                                    placeholder="Type to search po ...">
                                    <template slot="no-options">
                                        Type to search po ...
                                    </template>
                                </v-select>
                                <label for="po_id">PO</label>
                            </div>
                        </div>

                        <div class="text-right" style="width: 150px;padding-left: 10px;padding-top: 10px;">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-primary mr-3" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-danger" @click="refreshTable()"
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
                                    <div class="panel">
                                        <div class="panel-body " id="report-section">
                                            <div class="headline pl-40">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 28%;text-align: left;">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning mr-2 hidden-print"
                                                                    @click="printReport"><i
                                                                        class="fa fa-print"></i></button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success mr-2 hidden-print"
                                                                    @click="excelDownload"><i
                                                                        class="fa fa-file-excel-o"></i></button>
                                                                <!-- <a :href="`/accounting/profit-loss-report-data?${url()}&pdf=download`" target="_blank"
                                                                    class="btn btn-sm btn-danger mr-2 hidden-print"><i
                                                                        class="fa fa-file-pdf-o"></i></a> -->
                                                            </td>
                                                            <td colspan="7"
                                                                style="text-align: center;padding: 0;width: 50%;">
                                                                <template v-if="report_data.unit_id">
                                                                    <h4 class="unit_name"
                                                                        style="font-weight:bold;margin: 0;"
                                                                        v-if="report_data.unit_id === '-1'">All Unit
                                                                    </h4>
                                                                    <h4 class="unit_name"
                                                                        style="font-weight:bold;margin: 0;" v-else>
                                                                        {{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}
                                                                    </h4>
                                                                </template>

                                                            </td>
                                                            <td style="width: 22%;text-align: right;">

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h5 class="report_name"
                                                                    style="font-weight:bold;margin: 0;">PO Short Cutting Monitoring  Report
                                                                </h5>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h6 class="date_range"
                                                                    v-if="report_data.cut_from_start_date && report_data.cut_to_start_date"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;">Date:
                                                                    {{ dateFormat(report_data.from_date)+' To '+dateFormat(report_data.to_date )}}
                                                                </h6>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" style="padding: 0;text-align: left;">
                                                                <h6 class="date_time"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;">
                                                                    Generated At: {{ report_data.generated_at }}</h6>
                                                            </td>
                                                            <td colspan="6" style="padding: 0;text-align: right;">
                                                                <h6 class="date_time"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">
                                                                    Generated By: {{ report_data.generated_by }}</h6>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40">
                                                <table class="table table-bordered table-hover table-sm custom-table"
                                                    border="1" style="width:100%;">
                                                    <thead>
                                                        <tr class="bg-primary sticky-head">
                                                            <th style="text-align: center;">SL</th>
                                                            <th style="text-align: center;">Unit</th>
                                                            <th style="text-align: center;">Buyer</th>
                                                            <th style="text-align: center;">Style</th>
                                                            <th style="text-align: center;">Order</th>
                                                            <th style="text-align: center;">PO No</th>
                                                            <th style="text-align: center;">Country</th>
                                                            <th style="text-align: center;">Color</th>
                                                            <th style="text-align: center;">PO Qty (Pcs)</th>
                                                            <th style="text-align: center;">Cutting <br>Plan Qty (Pcs)</th>
                                                            <th style="text-align: center;">Cutting Qty (Pcs)</th>
                                                            <th style="text-align: center;">Cut. Percentage (%)</th>
                                                            <th style="text-align: center;">Sewing In Qty (Pcs)</th>
                                                        </tr>

                                                    </thead>
                                                    <tbody>
                                                        <template v-if="report_data.short_cutting_po.length > 0">
                                                            <tr v-for="(oc,i) in report_data.short_cutting_po" :key="i">
                                                                <td style="text-align: center;">{{ i+1 }}</td>
                                                                <td style="text-align: center;">
                                                                    {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(oc.unit_id))?.hr_unit_short_name }}
                                                                </td>
                                                                <td style="text-align: left;white-space: nowrap;">
                                                                    {{ buyers[report_data.po_data[oc.po_id].buyer_id] }}</td>
                                                                <td style="text-align: left;white-space: nowrap;">
                                                                    {{ report_data.po_data[oc.po_id].stl_no }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">
                                                                    {{ report_data.po_data[oc.po_id].order_code }}</td>
                                                                <td style="text-align: center;">{{ report_data.po_data[oc.po_id].po_no }}</td>
                                                                <td style="text-align: center;">{{ report_data.po_data[oc.po_id].cnt_name }}</td>
                                                                <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"
                                                                    :title="report_data.po_data[oc.po_id].clr_name">{{ report_data.po_data[oc.po_id].clr_name }}</td>
                                                                <td style="text-align: center;background: #d1f7ff;">{{ report_data.po_data[oc.po_id].po_qty }}</td>
                                                                <td style="text-align: center;background: #deffb8;">{{ oc.cut_plan_qty }}</td>
                                                                <td style="text-align: center;background: #ffe1e1;">{{ oc.prod_qty }}</td>
                                                                <td style="text-align: center;color: red;">{{ oc.pct }}%</td>
                                                                <td style="text-align: center;cursor:pointer;" class="text-primary" @click="showSewingLines(oc)">{{ oc.sewing_in_qty }}</td>

                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="13" style="text-align: center;color: red;">No Data Available</td>
                                                            </tr>
                                                        </template>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade show" v-if="sewingLineModal" id="sewingLineModal" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="sewingLineModalLabel">PO {{ report_data.po_data[sewingLinesData.po_id].po_no }} - Sewing Line Details</h5>
                        <button type="button" class="close"  aria-label="Close" @click="sewingLineModal = false">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-hover table-sm custom-table"
                                    border="1" style="width:100%;">
                                    <thead>
                                        <tr class="bg-primary sticky-head">
                                            <th style="text-align: center;">SL</th>
                                            <th style="text-align: center;">Floor</th>
                                            <th style="text-align: center;">Line No.</th>
                                            <th style="text-align: center;">Sewing In Qty (Pcs)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="sewingLinesData.sewing_in_lines.length > 0">
                                            <tr v-for="(line,i) in sewingLinesData.sewing_in_lines" :key="i">
                                                <td style="text-align: center;">{{ i+1 }}</td>
                                                <td style="text-align: center;">{{ line.floor_name }}</td>
                                                <td style="text-align: center;">{{ line.hr_line_name }}</td>
                                                <td style="text-align: center;">{{ line.total_qty }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" style="text-align: right;font-weight: bold;">Total</td>
                                                <td style="text-align: center;font-weight: bold;">{{ sewingLinesData.sewing_in_qty }}</td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="4" style="text-align: center;color: red;">No Data Available</td>
                                            </tr>
                                        </template>
                                    </tbody>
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
export default {
    name: 'PoShortCuttingMonitoringReport',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                unit_id:null,
                buyer_id:null,
                from_date:null,
                to_date:null,
                stl_id:null,
                order_id:null,
                po_id:null
            },
            styleList:[],
            order_list:[],
            buyer_list:[],
            po_list:[],
            sewingLinesData:{},
            sewingLineModal:false
        };
    },
    props: ['units','default_unit','buyers'],
    created() {
        this.buyer_list = Object.entries(this.buyers).map(([key, value]) => ({
            name: value,
            id: key
        }));
    },
    mounted() {
        this.refreshTable();
        this.getData();
    },
    computed:{
        orderColorRollList()
        {
            if (this.partReplaceRolls.length > 0) {
                const rollData = Array.from(this.partReplaceRolls).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.rollSearch).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.rollSearch).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return rollData;
            }
            return [];
        },

    },
    methods: {
        showSewingLines(oc)
        {
            this.sewingLinesData = oc;
            this.sewingLineModal = true;
        },
        defaultValueSet()
        {
            this.fields.unit_id = this.default_unit;
            this.fields.to_date =  moment().format('YYYY-MM-DD');
            this.fields.from_date =  moment(this.fields.to_date).startOf('month').format('YYYY-MM-DD');
        },
        refreshTable()
        {
            this.fields = {
                unit_id:null,
                buyer_id:null,
                stl_id:null,
                order_id:null,
                po_id:null,
                from_date:null,
                to_date:null
            };
            this.defaultValueSet();
            this.report_data = {};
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
        async getData() {
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Please select unit!','error');
            }

            if(!flag)
            {
                this.loader = true;
                this.report_data = {};
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );
                await axios
                    .get('/po-short-cutting-monitoring-report-data', {params:this.fields})
                    .then((res) => {
                        this.report_data = res.data;
                        this.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "PO-Short-Cutting-Monitoring-Report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.styleList = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            this.styleList = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            this.order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        onPOSearch(search, loading) {
            if (search.length >= 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.po_list = [];
                    axios.get(`/po-size-breakdown-reconciliation-report/po-list?search_text=${search}`)
                        .then((response) => {
                            this.po_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
    },

};
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    top:30px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-1{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-4{
    position: sticky;
    top: 32px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-footer{
    position: sticky;
    bottom:0;
    z-index: 999;
    background: #089bab;
    color:white;
    border: 1px solid #dee2e6;
}
th, td{
    vertical-align: middle !important;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.unit-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
    width: 240px;
}
.amount-head{
    position: absolute;
    top: -2px;
    left: 1px !important;
    height: 15px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.custom-table th,
.custom-table td{
    font-size: 11px !important;
}
</style>
