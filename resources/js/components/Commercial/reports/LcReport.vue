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
                                    style="width: 50%; float: left">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printLc()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                </div>
                                
                            </div>
                        </div>
                        <h4 class="text-center">LC Report</h4>
                        <hr>
                        <div class="report-lcaf-fixed"
                            id="printArea">
                            <table class="table table-borderless branchAddress">
                                <tr>
                                    <th class="lcaf-th">{{ data.branch != null?data.branch.branch_name:'' }} <br>
                                    <br>{{ data.branch != null?data.branch.address:'' }}</th>
                                </tr>
                            </table>
                            
                            <table class="table table-borderless beneficiaryAddress">
                                <tr>
                                    <th class="lcaf-th">{{ data.supplier.sup_name }} <br>{{ data.supplier.sup_address }}</th>
                                </tr>
                            </table>
                            <table class="table table-borderless openersAddress">
                                <tr>
                                    <th class="lcaf-th">{{ data.unit.hr_unit_name }} <br>{{ data.unit.hr_unit_address }}</th>
                                </tr>
                            </table>
                            
                            <table class="table table-borderless draftUnit">
                                <tr>
                                    <th class="lcaf-th">US$ {{ data.total_amend_amount }}</th>
                                    <th class="lcaf-th draftMid" >U.S.Dollars {{ data.amount_word }}</th>
                                    <th class="lcaf-th draftLas" >{{ data.supplier_period }}</th>
                                    <th class="lcaf-th " >&nbsp;</th>
                                </tr>
                            </table>
                            <table class="table table-borderless shipmentOfAddress">
                                <tr>
                                    <th class="lcaf-th">
                                        <br>
                                        AS PER PROFORMA INVOICE NOS.
                                        <span v-for="pi in data.pi_info">
                                            {{ pi.pi_no }} DT-{{ pi.pi_date }},
                                        </span> OF THE BENEFICIARY.
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless portOfCountryDes">
                                <tr>
                                    <th>
                                        <span class="lcaf-th" style="text-transform:uppercase">
                                            {{ fields.from_address }}
                                        </span>
                                        <span class="lcaf-th" style="text-transform:uppercase;margin-left: 400px !important;">
                                            {{ fields.to_address }}
                                        </span>
                                    </th>
                                </tr>
                                
                            </table>
                            <table class="table table-borderless coverPolicyAmount">
                                <tr>
                                    <th>
                                        <span class="lcaf-th" style="text-transform:uppercase">
                                            {{ data.btb_info !== null?data.btb_info.marine_cover_date:'' }}
                                        </span>
                                        <span class="lcaf-th" style="text-transform:uppercase;margin-left: 300px !important;">
                                            {{ data.insurance_company }}
                                            <br>
                                            {{ data.insurance_company_address }}
                                        </span>
                                    </th>
                                </tr>
                                
                            </table>
                            <table class="table table-borderless lastShipNnegDate">
                                <tr>
                                    <th>
                                        <span class="lcaf-th" style="text-transform:uppercase">
                                            {{ data.btb_info !== null?data.btb_info.last_ship_date:'' }}
                                        </span>
                                        <span class="lcaf-th" style="text-transform:uppercase;margin-left: 400px !important;">
                                            {{ data.btb_info !== null?data.btb_info.expiry_date:'' }}
                                        </span>
                                    </th>
                                </tr>
                                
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
    name: "filterLCReport",
    data() {
        return {
            base_url: window.location.origin,
            alphabets:['A','B','C','D','E','F','G','H','I']
        };
    },
    props: ["data", "fields"],

    methods: {
        
        onScroll: function (event) {
            
        },
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        
        
        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },

        printLc() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/gsp-print-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
    mounted() {

    },
};
</script>
<style scoped>
table,
th,
tr,
td {
    border: 1px solid black;
}
.empty-cell {
    border: none;
    background: white;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}

#printArea table thead tr th {
    border-bottom: none !important;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
</style>
