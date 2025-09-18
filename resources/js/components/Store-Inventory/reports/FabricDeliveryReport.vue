<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left"
                                >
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
                            </div>
                        </div>
                        <h4 class="text-center font-weight-bold">
                            ERP FABRIC DELIVERY REPORT
                        </h4>
                        <h6 style=" font-weight: bold; text-align: center;" v-if="fields.from_date">
                            From {{ fields.from_date }} to {{ fields.to_date }}
                        </h6>
                        <!-- <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                            Total Qty: {{ new Intl.NumberFormat('en-IN').format(data.total_qty) }}
                        </h6> -->
                        <div class="report-gsp-fixed mt-3" id="printArea">
                            <table class="table table-bordered table-sm" border="1">
                                <thead>
                                    <th colspan="9"></th>
                                    <th class="text-center">{{ new Intl.NumberFormat('en-IN').format(data.total_req_qty) }}</th>
                                    <th colspan="1"></th>
                                    <th class="text-center">{{ new Intl.NumberFormat('en-IN').format(data.total_qty) }}</th>
                                    <th class="text-center">{{ new Intl.NumberFormat('en-IN').format(data.total_del_qty) }}</th>
                                    <th colspan="4"></th>
                                </thead>    
                                <thead class="bg-primary">
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>Order</th>
                                        <th>Buyer</th>
                                        <th>Unit</th>
                                        <th>Style</th>
                                        <th>Color</th>
                                        <th>Category</th>
                                        <th>Req.&nbsp;Date</th>
                                        <th>Req.&nbsp;No</th>
                                        <th>Req.&nbsp;Yds</th>
                                        <th>Del.&nbsp;Date</th>
                                        <th>Del.&nbsp;Yds</th>
                                        <th>Del.&nbsp;Short</th>
                                        <th>Req. Created By</th>
                                        <th>Issue By</th>
                                        <th>Review Status</th>
                                        <th>Delivery Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="data.values.lenght === 0">
                                        <tr><td colspan="11" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(item,i) in data.values" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ item.order_code }}</td>
                                            <td class="text-center">{{ item.b_name }}</td>
                                            <td class="text-center">{{ item.unit_name }}</td>
                                            <td class="text-center">{{ item.stl_no }}</td>
                                            <td class="text-center">{{ item.clr_name }}</td>
                                            <td class="text-center">{{ item.category }}</td>
                                            <td class="text-center">{{ item.requisition_date }}</td>
                                            <td class="text-center">
                                                <a target="_blank" :href="base_url+'/store_inventory/requisition/requisition-operation/'+item.requisition_id+'?send=requisition'">{{ item.requisition_no }}</a>
                                            </td>
                                            <td class="text-center">
                                                {{ item.req_qty }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.issueDate }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.qty }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.del_short }}
                                            </td>
                                            <td class="text-center">
                                                <a target="_blank" :href="base_url+'/hr/recruitment/employee/show/'+item.req_associate_id">{{ item.req_by }}</a>
                                            </td>
                                            <td class="text-center">
                                                <a target="_blank" :href="base_url+'/hr/recruitment/employee/show/'+item.associate_id">{{ item.issue_by }}</a>
                                            </td>
                                            <td class="text-center">
                                                 {{ item.status == 0 ? 'Pending' : (item.status == 1 ? 'Approved' : 'Rejected') }}
                                            </td>
                                            <td class="text-center">
                                                {{ item.delivery_status == 0 ? 'Pending' : (item.delivery_status == 1 ? 'Complete' : 'Partial') }}
                                            </td>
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
    name: "ERPIssueReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
        };
    },
    props: ["data", "fields"],

    created() {},

    computed: {
        totalQuantity: function() {
            return this.data.reduce((acc, item) => acc + item.qty, 0);
        }
    },

    methods: {
        onScroll: function (event) {},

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
            a.download = "fabric-delivery-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },

    mounted() {
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
    },
};
</script>
<style scoped></style>
