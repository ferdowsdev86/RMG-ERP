<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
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


                        <div style="width:240px;padding-top: 5px;">
                            <div class="form-group has-float-label">
                                <label>Cutting Close Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="cut_from_end_date" type="date"
                                            v-model="fields.cut_from_end_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="cut_to_end_date" type="date"
                                            v-model="fields.cut_to_end_date"
                                            style="height: 28px !important;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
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
                                                                    style="font-weight:bold;margin: 0;">Fabric Saved/Excess Report
                                                                </h5>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h6 class="date_range"
                                                                    v-if="report_data.cut_from_start_date && report_data.cut_to_start_date"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;">Cutting
                                                                    Start Date:
                                                                    {{ dateFormat(report_data.cut_from_start_date)+' To '+dateFormat(report_data.cut_to_start_date )}}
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
                                                    <thead class="bg-primary text-center">
                                                        <tr>
                                                        <th>Sl</th>
                                                        <th>Unit</th>
                                                        <th>Buyer</th>
                                                        <th>Order Color Qty</th>
                                                        <th>Cutting Plan Qty</th>
                                                        <th>Costing Consumption</th>
                                                        <th>Costing Fabric <br>Required Qty</th>
                                                        <th>Booking Consumption</th>
                                                        <th>Booking Fabric <br>Required Qty</th>
                                                        <th>Actual Fabric <br>Booking Qty</th>
                                                        <th>Costing To Booking<br> Fabric Saved/Excess</th>
                                                        <th>Received Qty</th>
                                                        <th>Bulk Consumption</th>
                                                        <th>Required Qty</th>
                                                        <th>Booking To Bulk<br> Fabric Saved/Excess</th>
                                                        <th>Issued Qty</th>
                                                        <th>Used Qty</th>
                                                        <th>Remaining Qty</th>
                                                        <th>Cutting Qty</th>
                                                        <th>Cutting Saved/Excess</th>
                                                        <th>Cutting Percentage</th>
                                                        <th>Cutting Incomplete</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="report_data.order_colors.length > 0">
                                                            <tr v-for="(oc,i) in report_data.order_colors" :key="i">
                                                                <td>{{ i+1 }}</td>
                                                                 <td style="text-align: center;">
                                                                    {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(oc.unit_id))?.hr_unit_short_name }}
                                                                </td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ buyers[oc.buyer_id] }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.color_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.cut_plan_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.costing_consumption }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.as_per_costing_consumption_req_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.booking_consumption }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.as_per_booking_consumption_req_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.booking_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;font-weight: bold;" :style="Number(costing_to_booking_diff) === 0 ? '' : (Number(costing_to_booking_diff) > 0 ? 'color:red;' : 'color:green;')">{{ Math.abs(oc.costing_to_booking_diff) }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.received_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.bulk_consumption }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.as_per_bulk_consumption_req_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;font-weight: bold;" :style="Number(booking_to_cad_diff) === 0 ? '' : (Number(booking_to_cad_diff) > 0 ? 'color:red;' : 'color:green;')">{{ Math.abs(oc.booking_to_cad_diff) }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.issued_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.used_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.remaining_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.cutting_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;font-weight: bold;" :style="Number(issued_to_cutting_diff) === 0 ? '' : (Number(issued_to_cutting_diff) > 0 ? 'color:red;' : 'color:green;')">{{ oc.issued_to_cutting_diff ? (Number(oc.issued_to_cutting_diff) === 0 ? '' : Math.abs(oc.issued_to_cutting_diff)) : null }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.cutting_percentage }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.incomplete_cutting }}</td>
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
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name: 'FabricSavedExcessReport',
    data() {
        return {
            loader:false,
            orderDetailsModal:false,
            actualQtyModal:false,
            colorPoDetailsModal:false,
            colorPoDetailsData:{},
            order_title:null,
            order_details:null,
            order_allocated_data:[],
            actualQtyData:{},
            report_data:{},
            fields:{
                unit_id:null,
                buyer_id:null,
                cut_from_end_date:null,
                cut_to_end_date:null,
            },
            buyer_list:[],
            btnDisable:false,
            btnLoader:false,
            unit_list:[]
        };
    },
    props: ['units','default_unit','buyers', 'input'],
    created() {
        this.buyer_list = Object.entries(this.buyers).map(([key, value]) => ({
            name: value,
            id: key
        }));

    },
    mounted() {
        this.refreshTable();
        // this.getData();
    },
    computed:{

    },
    methods: {


        defaultValueSet()
        {
            this.fields.unit_id = this.default_unit;
            // this.fields.to_shipment_date =  moment().format('YYYY-MM-DD');
            // this.fields.from_shipment_date =  moment(this.fields.to_shipment_date).startOf('month').format('YYYY-MM-DD');
        },
        refreshTable()
        {
            this.fields = {
                unit_id:null,
                buyer_id:null,
                cut_from_start_date:null,
                cut_to_start_date:null,
                cut_from_end_date:null,
                cut_to_end_date:null,
                stl_id:null,
                order_id:null,
                clr_id:null,
                from_shipment_date:null,
                to_shipment_date:null,
                from_order_delivery_date:null,
                to_order_delivery_date:null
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
                    .get('/fabric-saved-excess-report-data', {params:this.fields})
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
            a.download = (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '')+"-Fabric-Saved-Excess-Report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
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
.sticky-sub-head{
    position:sticky;
    top:28px;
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
.order-table th,
.order-table b,
.order-table td{
     font-size: 10px !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 220px;
}
.align-top{
    vertical-align: top !important;
}
</style>
