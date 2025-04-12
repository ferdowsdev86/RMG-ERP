<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div style="width: 180px;padding-top: 13px;">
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
                        <div class="col-md-1 px-1">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Type </label>
                                <div class="unit-input-div">
                                    <template v-for="(type,i) in types">
                                        <input type="radio" :id="`type_${i}`"
                                            :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.type" :value="type" :key="`type_${i}`">
                                        {{ type === 'order' ? 'Order' : 'PO' }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-1 px-1 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.buyer_id"
                                    :options="Object.values(buyers)" label="b_shortname" :reduce="b=>b.b_id" id="buyer_id"
                                    placeholder="Type to search buyer ...">
                                    <template slot="no-options">
                                        Type to search buyer ...
                                    </template>
                                </v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true"
                                    :options="styleList" label="stl_no" :reduce="style=>style.stl_id" id="style_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="style_id">Style</label>
                            </div>
                        </div>
                        <div class="col-md-1 px-0 ">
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
                        <div style="width:220px;margin:5px;">
                            <div class="form-group has-float-label">
                                <label>{{ fields.type === 'order' ? 'Order Delivery Date' : 'PO Ex-Fty' }}</label>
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
                        <div style="width:220px;margin:5px;">
                            <div class="form-group has-float-label">
                                <label>Shipment Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="cut_from_start_date" type="date"
                                            v-model="fields.from_shipment_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="cut_to_start_date" type="date"
                                            v-model="fields.to_shipment_date"
                                            style="height: 28px !important;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-right col-md-1">
                            <div class="form-group">
                                <button type="button" class="btn btn-sm btn-primary mr-3" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-sm btn-danger" @click="refreshTable()"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="panel">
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
                                                        <td style="width: 22%;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td colspan="7" style="text-align: center;padding: 0;">
                                                            <h5 class="report_name"
                                                                style="font-weight:bold;margin: 0;">Order
                                                                Reconciliation Report
                                                            </h5>
                                                            <h6>({{ report_meta.type }} wise Report{{ report_meta.buyer != null && report_meta.buyer.length > 0 ? ' , ' + report_meta.buyer : '' }}{{ report_meta.order != null && report_meta.order.length > 0 ? ' , ' + report_meta.order : '' }})</h6>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td colspan="7" style="text-align: center;padding: 0;">
                                                            <h6 class="date_range"
                                                                v-if="report_data.cut_from_start_date && report_data.cut_to_start_date"
                                                                style="font-weight:bold;margin: 0 0 5px 0;">Date:
                                                                {{ dateFormat(report_data.cut_from_start_date)+' To '+dateFormat(report_data.cut_to_start_date )}}
                                                            </h6>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="padding: 0;text-align: left;">
                                                            <h6 class="date_time"
                                                                style="font-weight:bold;margin: 0 0 5px 0;">
                                                                Generated At: {{ report_meta.generated_at }}</h6>
                                                        </td>
                                                        <td colspan="6" style="padding: 0;text-align: right;">
                                                            <h6 class="date_time"
                                                                style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">
                                                                Generated By: {{ report_meta.generated_by }}</h6>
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
                                                        <th style="text-align: right;" rowspan="2">
                                                            Sl
                                                        </th>
                                                        <th style="text-align: center;" rowspan="2">Unit</th>
                                                        <th style="text-align: center;" rowspan="2">Buyer</th>
                                                        <th style="text-align: center;" rowspan="2">Style</th>
                                                        <th style="text-align: center;" rowspan="2">Order</th>
                                                        <th style="text-align: center;" rowspan="2">FOB/Pcs ($)</th>
                                                        <th style="text-align: center;" rowspan="2">Order Qty</th>
                                                        <th style="text-align: center;" rowspan="2">Order Value</th>
                                                        <template v-if="fields.type == 'po'">
                                                            <th style="text-align: center;" rowspan="2">PO</th>
                                                            <th style="text-align: center;" rowspan="2">PO Qty</th>
                                                            <th style="text-align: center;" rowspan="2">PO Value</th>
                                                        </template>
                                                        <th style="text-align: center;" rowspan="2">Cut. Qty</th>
                                                        <th style="text-align: center;" rowspan="2">Sew. Qty</th>
                                                        <th style="text-align: center;" rowspan="2">Fin. Qty</th>
                                                        <th style="text-align: center;" rowspan="2">Ft. Ship Qty.</th>
                                                        <th style="text-align: center;" rowspan="2">Hub Qty.</th>
                                                        <th style="text-align: center;" rowspan="2">Final Ship Qty.</th>
                                                        <th style="text-align: center;" rowspan="2">Ship Value</th>
                                                        <th colspan="4" class="text-center" style="min-width: 315px;">Fabric</th>
                                                        <th colspan="2" class="text-center" style="min-width: 160px;">Trims</th>
                                                        <th colspan="2" class="text-center" style="min-width: 127px;">Value Added Cost</th>
                                                        <th colspan="3" class="text-center" style="min-width: 200px;">Wash</th>
                                                    </tr>

                                                    <tr class="bg-primary sticky-head" style="top: 30px;">
                                                        <th style="text-align: center;">Pre Cost Qty</th>
                                                        <th style="text-align: right;">Pre Cost Value</th>
                                                        <th style="text-align: center;">PI Qty</th>
                                                        <th style="text-align: right;">PI Value</th>
                                                        <th style="text-align: right;">Pre Cost Value</th>
                                                        <th style="text-align: right;">PI Value</th>
                                                        <th style="text-align: right;">Pre Cost Value</th>
                                                        <th style="text-align: right;">Actual Value</th>
                                                        <th style="text-align: right;">Pre Cost Value</th>
                                                        <th style="text-align: right;">Rate</th>
                                                        <th style="text-align: right;">Actual Value</th>
                                                    </tr>
                                                    <!-- <tr class="bg-primary sticky-head">
                                                        <th style="text-align: center;" rowspan="2">SL</th>
                                                        <th style="text-align: center;" rowspan="2">Unit</th>
                                                        <th style="text-align: center;" rowspan="2">Style</th>
                                                        <th style="text-align: center;" rowspan="2">Order</th>
                                                        <th style="text-align: center;" rowspan="2">Order Qty</th>
                                                        <th style="text-align: center;" rowspan="2">Color</th>
                                                        <th style="text-align: center;" rowspan="2">Color Qty (Pcs)
                                                        </th>
                                                        <th style="text-align: center;" rowspan="2">Cutting Qty (%)
                                                            (Pcs)</th>
                                                        <th style="text-align: center;" rowspan="2">Approve Cutting
                                                            (%)</th>
                                                        <th style="text-align: center;" rowspan="2">Bulk
                                                            <br>Consumption</th>
                                                        <th style="text-align: center;" rowspan="2">Required Qty
                                                            (Yds)</th>
                                                        <th style="text-align: center;" rowspan="2">Issued
                                                            <br>Fabric Qty (Yds)</th>

                                                        <th style="text-align: center;white-space: nowrap;"
                                                            colspan="3">Cutting Breakdown</th>
                                                        <th style="text-align: center;" rowspan="2">Actual
                                                            <br>Fabric Qty (Yds)</th>
                                                        <th style="text-align: center;white-space: nowrap;"
                                                            colspan="4">Fabric usage Breakdown including Westage
                                                            (Yds)</th>
                                                        <th style="text-align: center;" rowspan="2">Cutting Qty
                                                            (Pcs)</th>
                                                        <th style="text-align: center;" rowspan="2">Achieve Cutting
                                                            (%)</th>
                                                        <th style="text-align: center;" rowspan="2">Achieve
                                                            <br>Consumption</th>
                                                        <th style="text-align: center;white-space: nowrap;"
                                                            colspan="2">Return Fabric Qty (Yds)</th>
                                                        <th style="text-align: center;" rowspan="2">Start Date</th>
                                                        <th style="text-align: center;" rowspan="2">Close Date</th>
                                                    </tr> -->

                                                </thead>
                                                <tbody>
                                                    <template v-if="report_data.length">
                                                        <tr v-for="(data, idx) in report_data" :index="idx">
                                                            <td>{{ idx + 1 }}</td>
                                                            <td>{{ data.unit }}</td>
                                                            <td>{{ data.buyer }}</td>
                                                            <td>{{ data.style }}</td>
                                                            <td>{{ data.order_code }}</td>
                                                            <td>{{ data.agent_fob }}</td>
                                                            <td>{{ data.order_qty }}</td>
                                                            <td>{{ data.order_value }}</td>
                                                            <template v-if="fields.type == 'po'">
                                                                <td>{{ data.po }}</td>
                                                                <td>{{ data.po_qty }}</td>
                                                                <td>{{ data.po_value }}</td>
                                                            </template>
                                                            <td>{{ data.cutting_qty }}</td>
                                                            <td>{{ data.sewing_qty }}</td>
                                                            <td>{{ data.finishing_qty }}</td>
                                                            <td>{{ data.shipping_qty }}</td>
                                                            <td>{{ data.hub_qty }}</td>
                                                            <td>{{ data.final_ship_qty }}</td>
                                                            <td>{{ data.ship_value }}</td>
                                                            <td class="text-center">{{ data.fabric_precost_qty }}</td>
                                                            <td class="text-right">{{ data.fabric_precost_value }}</td>
                                                            <td class="text-center">{{ data.fabric_pi_qty }}</td>
                                                            <td class="text-right">{{ data.fabric_pi_value }}</td>
                                                            <td class="text-right">{{ data.accessories_precost_value }}</td>
                                                            <td class="text-right">{{ data.accessories_pi_value }}</td>
                                                            <td class="text-center">{{ data.vac_precost_value }}</td>
                                                            <td class="text-center">{{ data.vac_actual_value }}</td>
                                                            <td class="text-right">{{ data.wash_precost_value }}</td>
                                                            <td class="text-right">{{ data.wash_rate }}</td>
                                                            <td class="text-right">{{ data.wash_actual_value }}</td>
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
</template>

<script>
import moment from 'moment';
export default {
    name: 'OrderReconciliationReport',
    data() {
        return {
            loader:false,
            report_data:{},
            report_meta: {
                generated_at: null,
                generated_by: null,
                type: null,
                buyer: null,
                order: null,
            },
            fields:{
                unit_id:null,
                buyer_id:null,
                stl_id:null,
                order_id:null,
                po_id:[],
                from_date:null,
                to_date:null,
                from_shipment_date:null,
                to_shipment_date:null,
                type:'order'
            },
            styleList:[],
            order_list:[],
            po_list:[],
            buyer_list:[],
            types:['order','po']
        };
    },
    props: ['units','default_unit','buyers'],
    mounted() {
        this.refreshTable();
        this.fields.unit_id = this.default_unit;
    },
    methods: {
        refreshTable()
        {
            this.fields = {
                unit_id:null,
                buyer_id:null,
                stl_id:null,
                order_id:null,
                po_id:[],
                from_date:null,
                to_date:null,
                from_shipment_date:null,
                to_shipment_date:null,
                type:'order'
            };
            this.report_data = {};
        },
        url() {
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
                    .get('/order-reconciliation-report-data', {params:this.fields})
                    .then((res) => {
                        this.report_data = res.data.data;
                        this.report_meta.generated_at = res.data.generated_at;
                        this.report_meta.generated_by = res.data.generated_by;
                        this.report_meta.type = res.data.type;
                        this.report_meta.buyer = res.data.buyer;
                        this.report_meta.order = res.data.order;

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
            a.download = (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '')+"-Cutting-Reconciliation-Report.xls";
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
    /* justify-content: space-between; */
    align-items: center;
    padding: 5px;
    /* width: 240px; */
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
