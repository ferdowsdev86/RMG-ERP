<template>
    <div class="panel">
        <div class="panel-body" id="report-section">
            <div class="headline">
                <div class="row">
                    <div class="col-sm-1" style="width: 25%; float: left">
                        <button type="button" @click="excelDownload()" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip"
                            data-placement="top" title="" data-original-title="Excel Download" style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button>
                    </div>
                    <div class="col-sm-2">
                        <label class="mr-2">
                            <input type="checkbox" v-model="gateIn" @change="updateType"> Gate In
                        </label>
                        <label class="mr-2">
                            <input type="checkbox" v-model="grn" @change="updateType"> GRN
                        </label>
                    </div>
                    <div class="col-sm-6" style="width: 50%; float: left">
                        <h4 style="
                                margin: 4px 10px;
                                font-weight: bold;
                                text-align: center;
                                text-transform: capitalize;
                            ">
                            GRN Summary Report
                        </h4>
                        <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;" v-if="resultData.inputs.from_date">
                            ( From {{ resultData.inputs.from_date }} To {{ resultData.inputs.to_date }} )
                        </h6>
                        <h6 class="text-center" style="font-weight: bold;" v-show="resultData.challan_qty_total">Gate In Qty Total : {{ resultData.challan_qty_total }}</h6>
                        <h6 class="text-center" style="font-weight: bold;" v-show="resultData.grn_qty_total">GRN Qty Total : {{ resultData.grn_qty_total }}</h6>
                        <h6 class="text-center" style="font-weight: bold;" v-show="resultData.unitList[resultData.inputs.unit]">Unit : {{ resultData.unitList[resultData.inputs.unit] }}</h6>
                    </div>
                </div>
            </div>
            <div class="report-section-fixed">
                <div class="" id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm table-stripped" border="1" cellpadding="5">
                        <thead>
                            <tr class="sticky-top" style="height: 45px; z-index: 0;">
                                <th scope="col" class="table-customization-flat">SL.</th>
                                <th scope="col" class="table-customization-flat">Item</th>
                                <th scope="col" class="table-customization-flat">PO/IJO</th>
                                <th scope="col" class="table-customization-flat" v-show="resultData.stype == 'gate_in' || resultData.stype == 'na'">Gate In No</th>
                                <th scope="col" class="table-customization-flat" v-show="resultData.stype == 'gate_in' || resultData.stype == 'na'">Gate In Date</th>
                                <th scope="col" class="table-customization-flat" v-show="resultData.stype == 'gate_in' || resultData.stype == 'na'">Gate In Qty</th>
                                <th scope="col" class="table-customization-flat" v-show="resultData.stype == 'grn' || resultData.stype == 'na'">GRN No</th>
                                <th scope="col" class="table-customization-flat" v-show="resultData.stype == 'grn' || resultData.stype == 'na'">GRN Date</th>
                                <th scope="col" class="table-customization-flat" v-show="resultData.stype == 'grn' || resultData.stype == 'na'">GRN Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, i) in reportData" :key="i">
                                <td>{{ i + 1 }}</td>
                                <td>{{ resultData.products_by_id[item.product_id] }}</td>
                                <td>{{ item.po_no }}</td>
                                <td v-show="resultData.stype == 'gate_in' || resultData.stype == 'na'">{{ item.gatein_no }}</td>
                                <td v-show="resultData.stype == 'gate_in' || resultData.stype == 'na'">{{ moment(item.gatein_date).format('DD/MM/YYYY, h:mm a') }}</td>
                                <td v-show="resultData.stype == 'gate_in' || resultData.stype == 'na'">{{ item.challan_qty }}</td>
                                <td v-show="resultData.stype == 'grn' || resultData.stype == 'na'">{{ item.grn_status == 1 ? item.grn_no : '' }}</td>
                                <td v-show="resultData.stype == 'grn' || resultData.stype == 'na'">{{ item.grn_status == 1 ? moment(item.grn_date).format('DD/MM/YYYY, h:mm a') : '' }}</td>
                                <td v-show="resultData.stype == 'grn' || resultData.stype == 'na'">{{ item.grn_status == 1 ? item.qty : 0 }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name: "BomMonitoringDetailReportReport",
    data() {
        return {
            moment: moment,
            gateIn: true,
            grn: true,
        };
    },
    filters: {},
    props: ["resultData"],
    mounted() { },
    computed:{ 
        reportData()
        {
            let report_data = this.resultData.result;
            if(report_data.length > 0)
            {
                console.log('1');
                if(this.grn === true && this.gateIn === false)
                {
                    console.log('2');
                    report_data = report_data.filter(item =>  parseInt(item.grn_status) === 1);
                }
                if(this.grn === false && this.gateIn === true)
                {
                    console.log('2');
                    report_data = report_data.filter(item =>  parseInt(item.grn_status) !== 1);
                }
            }
            return report_data;
        }
    },
    methods: {
        updateType() {
            console.log('updateType', this.gateIn, this.grn);
        },
        excelDownload() {
            var contentClone = $("#printArea").clone();
            var excelContent = "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:x='urn:schemas-microsoft-com:office:excel' xmlns='http://www.w3.org/TR/REC-html40'>";
            excelContent += "<head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Sheet 1</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head>";
            excelContent += "<body>";
            excelContent += contentClone.html();
            excelContent += "</body></html>";
            var blob = new Blob([excelContent], { type: 'application/vnd.ms-excel' });
            var url = window.URL.createObjectURL(blob);
            var a = document.createElement("a");
            a.href = url;
            a.download = "grn-summary-report.xls";
            document.body.appendChild(a);
            a.click();
            setTimeout(function () { window.URL.revokeObjectURL(url); }, 0);
            document.body.removeChild(a);
        },
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            var base_url = window.location.origin;
            var css = "";
            var bootstrap = base_url + "/assets/css/bootstrap-5-2-0.css";

            var myStylesLocation =
                base_url + "/assets/css/print/merch/reports.css";

            $.ajax({
                url: bootstrap,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            $.ajax({
                url: myStylesLocation,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write(
                '<style type="text/css">' + css + "</style>"
            );

            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printArea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
    },
};
</script>

<style scoped>
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

table.table-head th {
    position: static !important;
}
.table-customization-flat {
    color: #fff;
    background: #089bab;
}
</style>
