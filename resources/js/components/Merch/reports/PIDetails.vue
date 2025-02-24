<template>
    <div  >
       
        <div class="row">
            <div class="col-sm-12 report-gsp-fixed report-section-fixed">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-12 row"
                                    style="width: 50%; float: left"
                                ><div class="col-md-6">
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
                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                            <input type="checkbox" id="has_po_details" class="custom-control-input bg-primary unit" v-model="has_po_details" @change="poDetailsToggle()" value="1">
                                            <label for="has_po_details" class="custom-control-label" ><span style="position: absolute; top: 0.2rem;width: 80px;font-weight: bolder;line-height: initial;">PO Details</span></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center font-weight-bold">
                           PI Details Report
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
                                        <th>Pi No</th>
                                        <th>Buyer</th>
                                        <th>Supplier</th>
                                        <th>Pi Date</th>
                                        <th>Sales Contract</th>
                                        <th>File No</th>
                                        <th>Stl No</th>
                                        <th>Order Code</th>
                                        <th>Item Category</th>
                                        <th>Sub Category</th>
                                        <th>Item Name</th>
                                        <th>Pi Qty</th>
                                        <th>Pi Value</th>
                                        <th>Garments Qty</th>
                                        <th>Uom</th>
                                    </tr>
                                </thead>
                                <tbody >
                                    <template v-if="data.length === 0">
                                        <tr>
                                            <td colspan="16" class="text-center text-danger"><b>No Data Found</b></td>
                                        </tr>
                                    </template>
                                    
                                    <template v-else>
                                        <!-- <tr class="text-center" style="background: #eff7f8;">
                                            <td colspan="5"></td>
                                            <td> {{ new Intl.NumberFormat('en-IN').format(  data.totalStlQty ) }}</td>
                                            <td></td>
                                            <td> {{ new Intl.NumberFormat('en-IN').format( data.totalOrderQty ) }}</td>
                                            <template v-if="has_po_details">
                                            <td></td>
                                            </template>
                                            <td>{{ new Intl.NumberFormat('en-IN').format( data.totalPoQty) }}</td>
                                            <td>{{ new Intl.NumberFormat('en-IN').format( data.totalCuttQty) }}</td>
                                            <td></td>
                                            <td>{{ new Intl.NumberFormat('en-IN').format( data.totalInvQty) }}</td>
                                            <td></td>
                                        </tr> -->
                                        <template v-for="(item, index) in data" >
                                            <tr>

                                                <td class="text-center">
                                                {{ index + 1 }}
                                                </td>
                                                <td class="text-center">
                                                {{ item.pi_no }}
                                                </td>
                                                <td class="text-center">
                                                {{ item.buyer }}
                                                </td>
                                                <td class="text-left">
                                                {{ item.supplier }}
                                                </td>
                                                <td class="text-left">
                                                {{ item.pi_date }}
                                                </td>
                                                <td class="text-left">
                                                {{ item.sales_contract }}
                                                </td>
                                                <td class="text-center">
                                                {{ item.file_no }}
                                                </td> 

                                                <td class="text-center">
                                                {{ item.stl_no }}
                                                </td>
                                                <td class="text-center">
                                                {{ item.order_code }}
                                                </td> 

                                                <td class="text-center">{{ item.item_category }}</td>
                                                <td class="text-center">{{item.sub_category }}</td>
                                                <td class="text-center">{{item.item_name }}</td>
                                                <td class="text-center">{{item.pi_qty }}</td>
                                                <td class="text-center">{{item.pi_value }}</td>
                                                <td class="text-center">{{item.garments_qty }}</td>
                                                <td class="text-center">{{item.uom }}</td>
                                                
                                            </tr>
                                        </template>
                                      
                                        <!-- <tr class="text-center" style="background: #eff7f8;">
                                            <th colspan="5">Total</th>
                                            
                                            <th> {{ new Intl.NumberFormat('en-IN').format(  data.totalStlQty ) }}</th>
                                            <th></th>
                                            <th> {{ new Intl.NumberFormat('en-IN').format( data.totalOrderQty ) }}</th>
                                            <template v-if="has_po_details">
                                            <th></th>
                                            </template>
                                            <th>{{ new Intl.NumberFormat('en-IN').format( data.totalPoQty) }}</th>
                                            <th>{{ new Intl.NumberFormat('en-IN').format( data.totalCuttQty) }}</th>
                                            <th></th>
                                            <th>{{ new Intl.NumberFormat('en-IN').format( data.totalInvQty) }}</th>
                                            <th></th>
                                        </tr> -->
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
    name: "PIDetails",
    data() {
        return {
            loader: false,
            base_url: window.location.origin,
            date: new Date(),
            has_po_details: false,
            currentPage: 1,
            pageSize: 1000, // Show only 100 rows at a time
        };
    },
    props: ["data", "fields"],

    created() {
        // this.loaderOff(this.date);
    },

    computed: {
        paginatedData() {
            const start = (this.currentPage - 1) * this.pageSize;
            return this.data.slice(start, start + this.pageSize);
        },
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

        nextPage() {
            if (this.currentPage * this.pageSize < this.data.length) {
                this.currentPage++;
            }
        },
        prevPage() {
            if (this.currentPage > 1) {
                this.currentPage--;
            }
        },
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
            a.download = "erp-issue-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },

    mounted() {
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
    },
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
</style>
