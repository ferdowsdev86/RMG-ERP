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
                            ERP {{  data.report_name || ''}} ISSUE REPORT
                        </h4>
                        <h6 style=" font-weight: bold; text-align: center;" v-if="fields.from_date">
                            From {{ fields.from_date }} to {{ fields.to_date }}
                        </h6>
                        <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                            Total Qty: {{ new Intl.NumberFormat('en-IN').format(data.total_qty) }}
                        </h6>
                        <div class="report-gsp-fixed" id="printArea">
                            <table v-if="fields.category == 1" class="table table-bordered table-sm table-responsive" border="1">
                                <thead class="bg-primary">
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>Floor</th>
                                        <th>Requisition&nbsp;No</th>
                                        <th>Requisition&nbsp;Type</th>
                                        <th>&nbsp;&nbsp;Issue&nbsp;No&nbsp;&nbsp;</th>
                                        <th>Unit</th>
                                        <th>Buyer</th>
                                        <th>Style</th>
                                        <th>Order</th>
                                        <th>Ref Order</th>
                                        <th>Order&nbsp;Qty</th>
                                        <th>Item</th>
                                        <th>Color</th>
                                        <th>Article</th>
                                        <th>UOM</th>
                                        <th>Issued Roll</th>
                                        <th>Qty</th>
                                        <th>App. Cons.</th>
                                        <th>Issue&nbsp;Date</th>
                                        <th>Issue By</th>
                                        <th>Received&nbsp;Date</th>
                                        <th>Received By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="data.values.length === 0">
                                        <tr><td colspan="11" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(item,i) in data.values" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ item.floor }}</td>
                                            <td class="text-center">
                                                <a target="_blank" :href="base_url+'/store_inventory/requisition/requisition-operation/'+item.requisition_id+'?send=requisition'">{{ item.requisition_no }}</a>
                                            </td>
                                            <td class="text-center">{{ item.requisition_type }}</td>
                                            <td class="text-center">
                                                <!-- <a target="_blank" :href="base_url+'/store_inventory/store-issue/'+item.id+'?send=issue'">{{ item.issue_no }}</a> -->
                                                <template v-if="item.issue_no && item.issue_id">
                                                    <!-- Split issue_no and issue_id into arrays, trim spaces -->
                                                    <template v-for="(issueNo, index) in item.issue_no.split(',').map(s => s.trim())">
                                                    <a  :key="index"
                                                        :href="base_url + '/store_inventory/store-issue/' + (item.issue_id.split(',').map(id => id.trim())[index] || '') + '?send=issue'"
                                                        target="_blank"
                                                        class="text-primary text-decoration-none me-1"
                                                    >
                                                        {{ issueNo }}
                                                    </a>
                                                    <!-- Add comma separator except after the last item -->
                                                    <span v-if="index < item.issue_no.split(',').length - 1" class="text-muted">, </span>
                                                    </template>
                                                </template>
                                                <span v-else class="text-muted">-</span>
                                            </td>
                                            <td class="text-center">{{ item.unit_name }}</td>
                                            <td class="text-center">{{ item.b_name }}</td>
                                            <td class="text-center">{{ item.stl_no }}</td>
                                            <!-- <td class="text-center">{{ item.order_code }}</td> -->
                                            <td class="text-center">{{ item.order_no }}</td>
                                            <td class="text-center">{{ item.ref_order_code }}</td>
                                            <td class="text-center">{{ item.order_qty }}</td>
                                            <td class="text-center">{{ item.item_name }}</td>
                                            <td class="text-center">{{ item.clr_name }}</td>
                                            <td class="text-center">{{ item.article }}</td>
                                            <td class="text-center">{{ item.uom }}</td>
                                            <td class="text-center" style="cursor: pointer; font-weight: 700;" @click="getRollDetails(item.fcr_ids, item.issue_id)">{{ item.roll_count }}</td>
                                            <td class="text-center">{{ new Intl.NumberFormat('en-IN').format(item.qty) }}</td>
                                            <td class="text-center">{{ item.approved_consumption }}</td>
                                            <td class="text-center">{{ item.issue_date }}</td>
                                            <td class="text-center">
                                                <a target="_blank" :href="base_url+'/hr/recruitment/employee/show/'+item.associate_id">{{ item.issue_by }}</a>
                                            </td>
                                            <td class="text-center">{{ item.created_at }}</td>
                                            <td class="text-center">
                                                {{ item.employee_name }}
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                            <table v-if="fields.category == 2" class="table table-bordered table-sm" border="1">
                                <thead class="bg-primary">
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>Requisition&nbsp;No</th>
                                        <th>&nbsp;&nbsp;Issue&nbsp;No&nbsp;&nbsp;</th>
                                        <th>Unit</th>
                                        <th>Buyer</th>
                                        <th>Style</th>
                                        <th>Order</th>
                                        <th>Ref Order</th>
                                        <th>Order&nbsp;Qty</th>
                                        <th>Item</th>
                                        <th>Color</th>
                                        <th>UOM</th>
                                        <th>Qty</th>
                                        <th>App. Cons.</th>
                                        <th>Issue&nbsp;Date</th>
                                        <th>Issue By</th>
                                        <th>Received&nbsp;Date</th>
                                        <th>Received By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="data.values.lenght === 0">
                                        <tr><td colspan="11" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(item,i) in data.values" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">
                                                <a target="_blank" :href="base_url+'/store_inventory/requisition/requisition-operation/'+item.requisition_id+'?send=requisition'">{{ item.requisition_no }}</a>
                                            </td>
                                            <td class="text-center">
                                                <a target="_blank" :href="base_url+'/store_inventory/store-issue/'+item.id+'?send=issue'">{{ item.issue_no }}</a>
                                            </td>
                                            <td class="text-center">{{ item.unit_name }}</td>
                                            <td class="text-center">{{ item.b_name }}</td>
                                            <td class="text-center">{{ item.stl_no }}</td>
                                            <!-- <td class="text-center">{{ item.order_code }}</td> -->
                                            <td class="text-center">{{ item.order_no }}</td>
                                            <td class="text-center">{{ item.ref_order_code }}</td>
                                            <td class="text-center">{{ item.order_qty }}</td>
                                            <td class="text-center">{{ item.item_name }}</td>
                                            <td class="text-center">{{ item.clr_name }}</td>
                                            <td class="text-center">{{ item.uom }}</td>
                                            <td class="text-center">{{ new Intl.NumberFormat('en-IN').format(item.qty) }}</td>
                                            <td class="text-center">{{ item.approved_consumption }}</td>
                                            <td class="text-center">{{ item.issue_date }}</td>
                                            <td class="text-center">
                                                <a target="_blank" :href="base_url+'/hr/recruitment/employee/show/'+item.associate_id">{{ item.issue_by }}</a>
                                            </td>
                                            <td class="text-center">{{ item.created_at }}</td>
                                            <td class="text-center">
                                                {{ item.employee_name }}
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
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" data-backdrop="false"  aria-hidden="true">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="rolls = []">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                Issued Rolls
                                </h5>
                                
                                &nbsp; &nbsp; &nbsp;
                                <button type="button" class="btn btn-xs btn-success hidden-print"
                                    @click="rollDownload" data-toggle="tooltip" data-placement="top"
                                    title="Download Details" data-original-title="Excel Download"
                                    style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                            <div class="col-4 p-0 text-center">

                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                        <div class="modal-content-result" id="content-result-common">
                            <div v-if="loading" class="animationLoading">
                                <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                            </div>
                            <div v-else class="item_section">
                                <div class="panel">
                                    <div class="panel-body pl-0 pr-0" style="position: relative;">
                                        <div class="table-responsive" id="roll-details">
                                            <!-- <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                            Issue Roll Details
                                            </h5>
                                            <p class="text-center" v-if="issue_details != null"><b>Issue No: {{ issue_details.header.issue_no }} | Date: {{ issue_details.header.issue_date }}</b></p>
                                            <br> -->
                                            <table class="table table-borderless" v-if="issue_details != null">
                                                <tr>
                                                    <th colspan="8" class="text-center" style="font-size: 20px;">Issue Roll Details</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="8">
                                                        <p class="text-center" v-if="issue_details != null"><b>Issue No: {{ issue_details.header.issue_no }} | Date: {{ issue_details.header.issue_date }}</b></p>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" clsss="text-left"><b>Order: </b> {{ issue_details.summary.order }}</td>
                                                    <td rowspan="3">&nbsp;</td>
                                                    <td colspan="2" clsss="text-left"><b>Style: </b> {{ issue_details.summary.style }}</td>
                                                    <td rowspan="3">&nbsp;</td>
                                                    <td colspan="2" clsss="text-left"><b>Item: </b> {{ issue_details.summary.item }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-left"><b>Buyer: </b> {{ issue_details.summary.buyer }}</td>
                                                    <td colspan="2" class="text-left"><b>Color: </b> {{ issue_details.summary.color }}</td>
                                                    <td colspan="2" class="text-left"><b>Category: </b> {{ issue_details.summary.category }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-left"><b>Article: </b> {{ issue_details.summary.article }}</td>
                                                    <td colspan="2" class="text-left"><b>Order Qty: </b> {{ issue_details.summary.order_qty }}</td>
                                                    <td colspan="2" class="text-left"><b>App Cons: </b> {{ issue_details.summary.consumption }}</td>
                                                </tr>
                                            </table>
                                            <table class="table table-bordered table-sm" v-if="issue_details != null">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 150px;" class="text-center">Serial</th>
                                                        <th style="width: 150px;" class="text-center">ERP Roll</th>
                                                        <th style="width: 150px;" class="text-center">Sup Roll</th>
                                                        <th style="width: 150px;" class="text-center">Pkg</th>
                                                        <th style="width: 150px;" class="text-center">Shrinkage</th>
                                                        <th style="width: 150px;" class="text-center">Width</th>
                                                        <th style="width: 150px;" class="text-center">Shade</th>
                                                        <th style="width: 150px;" class="text-center">Qty (Yds)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-if="issue_details.data.length > 0" v-for="(roll, r) in issue_details.data" :key="r">
                                                        <td>{{ r + 1 }}</td>
                                                        <td class="text-center">{{ roll.roll_no }}</td>
                                                        <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                        <td class="text-center">{{ roll.package }}</td>
                                                        <td class="text-center">{{ roll.shrinkage }}</td>
                                                        <td class="text-center">{{ roll.width }}</td>
                                                        <td class="text-center">{{ roll.shade }}</td>
                                                        <td class="text-center">{{ roll.issued_qty }}</td>
                                                    </tr>
                                                    <tr v-if="issue_details.total">
                                                        <th colspan="3" class="text-right">Total Rolls</th>
                                                        <th class="text-center">{{ issue_details.total.roll_count }}</th>
                                                        <th colspan="3" class="text-right">Total Yds</th>
                                                        <th class="text-center">{{ issue_details.total.total }}</th>
                                                    </tr>
                                                    <tr v-else>
                                                        <th colspan="11" class="text-center">No Roll Found!</th>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <table class="table table-borderless" v-if="issue_details != null">
                                                <tr>
                                                    <td colspan="8"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="8"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-center">{{ issue_details.signature.requisition_by }}</td>
                                                    <td colspan="2" class="text-center">{{ issue_details.signature.approved_by }}</td>
                                                    <td colspan="2" class="text-center">{{ issue_details.signature.received_by }}</td>
                                                    <td colspan="2" class="text-center">{{ issue_details.signature.issued_by }}</td>
                                                </tr>
                                                <tr>
                                                    <th colspan="2" class="text-center"><p style="border-top: 1px solid black; min-width: 120px; max-width: 120px; margin: 0 auto; text-align: center;">Requisition By</p></th>
                                                    <th colspan="2" class="text-center"><p style="border-top: 1px solid black; min-width: 120px; max-width: 120px; margin: 0 auto; text-align: center;">Approved By</p></th>
                                                    <th colspan="2" class="text-center"><p style="border-top: 1px solid black; min-width: 120px; max-width: 120px; margin: 0 auto; text-align: center;">Received By</p></th>
                                                    <th colspan="2" class="text-center"><p style="border-top: 1px solid black; min-width: 120px; max-width: 120px; margin: 0 auto; text-align: center;">Issued By</p></th>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        
                        <div style="display: flex; justify-content: center;">

                        </div>
                        <div style="display: flex; justify-content: center;">
                            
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
            loading: false,
            issue_details: null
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
        rollDownload() {
            const table = document.getElementById('roll-details');
            if (!table) {
                alert('Table not found!');
                return;
            }

            // Skip if no data
            if (this.issue_details == null) {
                alert('No data to export!');
                return;
            }

            // Create HTML table string with Excel-friendly formatting
            let tableHTML = `
                <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
                <head>
                    <meta charset="UTF-8">
                    <!--[if gte mso 9]>
                    <xml>
                        <x:ExcelWorkbook>
                        <x:ExcelWorksheets>
                            <x:ExcelWorksheet>
                            <x:Name>Roll Details</x:Name>
                            <x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions>
                            </x:ExcelWorksheet>
                        </x:ExcelWorksheets>
                        </x:ExcelWorkbook>
                    </xml>
                    <![endif]-->
                    <style>
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid black; padding: 8px; text-align: center; }
                    th { background-color: #f2f2f2; }
                    </style>
                </head>
                <body>
                    ${table.outerHTML}
                </body>
                </html>
            `;

            // Create Blob with correct MIME type
            const blob = new Blob([tableHTML], { type: 'application/vnd.ms-excel' });

            // Create download link
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'roll_details.xls'; // Note: .xls extension (works perfectly in modern Excel)
            document.body.appendChild(a);
            a.click();

            // Cleanup
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        },
        async getRollDetails(fcrIds, issueId) {
            $("#right_modal_common").modal('show');
            this.loading = true;
            let inheritedInput = this.$parent.getData.input;

            await axios.get('/store_inventory/get-issued-roll-details', { 
                    params: { 
                        fcrs: fcrIds,
                        issue_id: issueId,
                        unit: inheritedInput.unit,
                        from_date: inheritedInput.from_date,
                        to_date: inheritedInput.to_date 
                    },
                })
                .then(res => {
                    this.issue_details = res.data;

                    this.loading = false;
                })
        },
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
<style scoped></style>
