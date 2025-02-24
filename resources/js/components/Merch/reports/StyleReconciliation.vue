<template>
    <!-- style="height:100vh;padding-bottom: 10px; overflow: auto;" -->
    <div  >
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
            <div class="col-sm-12 report-gsp-fixed report-section-fixed">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-12 row"
                                    style="width: 50%; float: left"
                                ><div class="col-md-1">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printIssueReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success hidden-print"
                                        @click="excelDownload()" data-toggle="tooltip" data-placement="top"
                                        title="Download Details" data-original-title="Excel Download"
                                        style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                                </div>
                                    <div class="col-md-3">
                                        <div class="toggle-container">
                                            <label class="toggle">
                                                <input type="checkbox" v-model="isToggled">
                                                <span class="slider"></span>
                                            </label>
                                            <span>{{ toggleText }}</span>
                                        </div>
                                        <!-- <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                            <input type="checkbox" id="has_po_details" class="custom-control-input bg-primary unit" v-model="has_po_details" @change="poDetailsToggle()" value="1">
                                            <label for="has_po_details" class="custom-control-label" ><span style="position: absolute; top: 0.2rem;width: 80px;font-weight: bolder;line-height: initial;">PO Details</span></label>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center font-weight-bold">
                            Style Reconciliation Report
                            <br>
                        </h4>
                        <h6 style=" font-weight: bold; text-align: center;" v-if="fields.from_date">
                            From {{ fields.from_date }} to {{ fields.to_date }}
                        </h6>
                        <h6 style=" font-weight: bold; text-align: center;" v-if="fields.year">
                            Year: {{ fields.year }}
                        </h6>
                        <!-- <h6 style=" font-weight: bold; text-align: center;" v-if="fields.year">
                            Year: {{ fields.year }}
                        </h6> -->
                        <!-- <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;" v-if="fields.from_date">
                            Total Qty: {{ new Intl.NumberFormat('en-IN').format(data.total_qty) }}
                        </h6> -->
                        <div class="report-gsp-fixed report-section-fixed" id="printArea" style="height:100vh;padding-bottom: 10px; overflow: auto;">
                            <table class="table table-bordered table-head example-test table-sm" border="1">
                                <thead class="bg-primary">
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>Unit</th>
                                        <th>Buyer</th>
                                        <th>Style</th>
                                        <th>Season</th>
                                        <th>Style QTY</th>
                                        <th>Order</th>
                                        <th>Order Qty</th>
                                        <template v-if="isToggled">
                                        <th>PO</th>
                                        <th>PO Qty</th>
                                       </template>
                                        <th>Cutt Qty</th>
                                        <th>Pct(%)</th>
                                        <th>Export Qty</th>
                                        <th>Export Rate(%)</th>
                                    </tr>
                                </thead>
                                <tbody >
                                    <template v-if="data.length === 0">
                                        <tr>
                                            <td colspan="12" class="text-center text-danger"><b>No Data Found</b></td>
                                        </tr>
                                    </template>
                                    
                                    <template v-else>
                                        <tr class="text-center" style="background: #eff7f8;">
                                            <td colspan="5"></td>
                                            <td> {{ new Intl.NumberFormat('en-IN').format(  data.totalStlQty ) }}</td>
                                            <td></td>
                                            <td> {{ new Intl.NumberFormat('en-IN').format( data.totalOrderQty ) }}</td>
                                            <template v-if="isToggled">
                                            <td></td>
                                            <td>{{ new Intl.NumberFormat('en-IN').format( data.totalPoQty) }}</td>
                                          </template>
                                            <td>{{ new Intl.NumberFormat('en-IN').format( data.totalCuttQty) }}</td>
                                            <td></td>
                                            <td>{{ new Intl.NumberFormat('en-IN').format( data.totalInvQty) }}</td>
                                            <td></td>
                                        </tr>
                                        <template v-if="isToggled">
                                            <template v-for="(item, index) in data" >
                                                
                                                <template v-for="(order, oIndex) in item.orders">
                                                
                                                    <template v-for="(po, pIndex) in order.pos">
                                                        <tr>
                                                            
                                                            <td v-if="oIndex === 0 && pIndex === 0" 
                                                                :rowspan="item.orders.reduce((sum, order) => sum + (order.pos.length), 0)" 
                                                                class="text-center">
                                                                {{ index + 1 }}
                                                            </td>
                                                        <td v-if="oIndex === 0 && pIndex === 0" 
                                                                :rowspan="item.orders.reduce((sum, order) => sum + order.pos.length, 0)" 
                                                                class="text-center">
                                                                {{ item.unit_name }}
                                                            </td>
                                                            <td v-if="oIndex === 0 && pIndex === 0" 
                                                                :rowspan="item.orders.reduce((sum, order) => sum + order.pos.length, 0)" 
                                                                class="text-left">
                                                                {{ item.b_name }}
                                                            </td>
                                                            <td v-if="oIndex === 0 && pIndex === 0" 
                                                                :rowspan="item.orders.reduce((sum, order) => sum + order.pos.length, 0)" 
                                                                class="text-left">
                                                                {{ item.stl_no }}
                                                            </td>
                                                            <td v-if="oIndex === 0 && pIndex === 0" 
                                                                :rowspan="item.orders.reduce((sum, order) => sum + order.pos.length, 0)" 
                                                                class="text-left">
                                                                {{ item.se_name }}
                                                            </td>
                                                            <td v-if="oIndex === 0 && pIndex === 0" 
                                                                :rowspan="item.orders.reduce((sum, order) => sum + order.pos.length, 0)" 
                                                                class="text-center">
                                                                {{ new Intl.NumberFormat('en-IN').format(item.stl_qty) }}
                                                            </td> 

                                                        <td v-if="pIndex === 0" 
                                                                :rowspan="order.pos.length" 
                                                                class="text-center">
                                                                {{ order.order_code }}
                                                            </td>
                                                            <td v-if="pIndex === 0" 
                                                                :rowspan="order.pos.length" 
                                                                class="text-center">
                                                                {{ new Intl.NumberFormat('en-IN').format(order.order_qty) }}
                                                            </td> 

                                                            <td class="text-center">{{ po.po_no }}</td>
                                                            <td class="text-center">{{ new Intl.NumberFormat('en-IN').format(po.po_qty) }}</td>
                                                            <td class="text-center">{{ new Intl.NumberFormat('en-IN').format(po.cutt_qty) }}</td>
                                                            <td class="text-center">{{po.pct}}%</td>
                                                            <td class="text-center">{{ new Intl.NumberFormat('en-IN').format(po.inv_qty) }}</td>
                                                            <td class="text-center">{{ po.epp }}%</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <template v-for="(item, index) in data">
                                                <template v-for="(order, oIndex) in item.orders">
                                                    <tr>
                                                        <!-- First Row Should Span Across All Orders -->
                                                        <td v-if="oIndex === 0" 
                                                            :rowspan="item.orders.length" 
                                                            class="text-center">
                                                            {{ (+index) + 1 }}
                                                        </td>
                                                        <td v-if="oIndex === 0" 
                                                            :rowspan="item.orders.length" 
                                                            class="text-center">
                                                            {{ item.unit_name }}
                                                        </td>
                                                        <td v-if="oIndex === 0" 
                                                            :rowspan="item.orders.length" 
                                                            class="text-left">
                                                            {{ item.b_name }}
                                                        </td>
                                                        <td v-if="oIndex === 0" 
                                                            :rowspan="item.orders.length" 
                                                            class="text-left">
                                                            {{ item.stl_no }}
                                                        </td>
                                                        <td v-if="oIndex === 0" 
                                                            :rowspan="item.orders.length" 
                                                            class="text-left">
                                                            {{ item.se_name }}
                                                        </td>
                                                        <td v-if="oIndex === 0" 
                                                            :rowspan="item.orders.length" 
                                                            class="text-center">
                                                            {{ new Intl.NumberFormat('en-IN').format(item.stl_qty) }}
                                                        </td> 

                                                        <!-- Order Data -->
                                                        <td class="text-center">
                                                            {{ order.order_code }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ new Intl.NumberFormat('en-IN').format(order.order_qty) }}
                                                        </td> 
                                                      
                                                        <!-- Display First PO Only (Since Loop is Removed) -->
                                                        <!-- <td class="text-center">{{ new Intl.NumberFormat('en-IN').format(order.order_qty_p) }}</td> -->
                                                        <td class="text-center">{{ new Intl.NumberFormat('en-IN').format(order.order_cutt_qty) }}</td>
                                                        <td class="text-center">{{ order.order_cutt_pct }}%</td>
                                                        <td class="text-center">{{ new Intl.NumberFormat('en-IN').format(order.order_inv_qty)}}</td>
                                                        <td class="text-center">{{ order.order_inv_epp}}%</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </template>
                                        <tr class="text-center" style="background: #eff7f8;">
                                            <th colspan="5">Total</th>
                                            
                                            <th> {{ new Intl.NumberFormat('en-IN').format(  data.totalStlQty ) }}</th>
                                            <th></th>
                                            <th> {{ new Intl.NumberFormat('en-IN').format( data.totalOrderQty ) }}</th>
                                            <template v-if="isToggled">
                                            <th></th>
                                            <th>{{ new Intl.NumberFormat('en-IN').format( data.totalPoQty) }}</th>
                                            </template>
                                            <th>{{ new Intl.NumberFormat('en-IN').format( data.totalCuttQty) }}</th>
                                            <th></th>
                                            <th>{{ new Intl.NumberFormat('en-IN').format( data.totalInvQty) }}</th>
                                            <th></th>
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
</template>
<script>
import moment from "moment";
export default {
    name: "StyleReconciliation",
    data() {
        return {
            loader: false,
            base_url: window.location.origin,
            date: new Date(),
            has_po_details: false,
            isToggled: false
        };
    },
    props: ["data", "fields"],

    created() {
        // this.loaderOff(this.date);
    },

    computed: {
        totalQuantity: function() {
            return this.data.reduce((acc, item) => acc + item.qty, 0);
        },
        toggleText() {
            // this.loader = true;
            return this.isToggled ? "Show PO Details" : "Hide PO Details";
        }
    },

    methods: {
        onScroll: function (event) {},
        poDetailsToggle() {
            if(this.has_po_details){
                this.has_po_details = true;
            }else{
                this.has_po_details = false;
            }
           
        },
        printCo() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/certificate-of-origin.css",
                ],
            });

            print.render(document.getElementById("printArea"));

            // window.print(document.getElementById("printArea"));
        },

        totalStyleqty: function (data) {
            return data.reduce((i, val) => {
                return i + parseInt(val.stl_qty);
            }, 0);
        },
        totalOrderQty: function (data) {
            return data.reduce((i, val) => {
                return i + parseInt(val.order_qty);
            }, 0);
        },
        
        totalPoQty: function (data) {
            return data.reduce((i, val) => {
                return i + parseInt(val.po_qty);
            }, 0);
        },

        // loaderOff(data){
        //     // if(data){
        //     //     this.loader = false;
        //     // }
        //     // console.log('ll');
        //     // if(data.length === undefined){
        //     //     this.loader = false;
        //     // }else{

        //     // }
        //     if(data.length === 0){
        //         this.loader = false;
        //     }
        //     if(data.orders){
        //         this.loader = false;
        //     }
            
        // },
        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },

        printIssueReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/btb-cirtificate-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "style-reconciliation-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
    mounted() 
    {
        // setTimeout(() => {
        //     this.loader = false;
        // }, 100);
    }

};
</script>
<style scoped>

    table.table-head th {
        background: #0cb2c5;
        position: sticky;
        top: 5;
        box-shadow: 0 2px 2px -1px rgba(255, 255, 255, 0.4);
        color: #fff;
        z-index: 1;
    }
    .toggle-container {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .toggle {
            position: relative;
            width: 60px;
            height: 30px;
        }

        .toggle input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 30px;
        }

        .slider::before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #089bab;
        }

        input:checked + .slider::before {
            transform: translateX(28px);
        }
</style>
