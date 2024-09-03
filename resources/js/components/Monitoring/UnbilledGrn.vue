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
                    <div class="col-sm-6" style="width: 50%; float: left">
                        <h4>Unbilled GRN</h4>
                    </div>
                </div>
            </div>
            <div class="report-section-fixed">
                <div class="" id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm table-stripped" border="1" cellpadding="5">
                        <thead>
                            <tr class="sticky-top" style="height: 45px; z-index: 0;">
                                <th scope="col" class="table-customization-flat">SL</th>
                                <th scope="col" class="table-customization-flat">PO/IJO No</th>
                                <th scope="col" class="table-customization-flat">GRN No</th>
                                <th scope="col" class="table-customization-flat">GRN Date</th>
                                <th scope="col" class="table-customization-flat">GRN Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, i) in rspData" :key="i">
                                <td>{{ i + 1 }}</td>
                                <td>{{ rspData.rel_purchase_order[reference_no] }}</td>
                                <td>{{ item.grn_reference_no }}</td>
                                <td>{{ item.grn_date }}</td>
                                <td>{{ item.gross_price }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "UnbilledGRNData",
    data() {
        return {
            
        };
    },
    filters: {},
    props: ["rspData"],
    mounted() { 
        console.log(this.rspData);
    },
    computed:{ 
        
    },
    methods: {
        excelDownload() {
            // var contentClone = $("#printArea").clone();
            // var excelContent = "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:x='urn:schemas-microsoft-com:office:excel' xmlns='http://www.w3.org/TR/REC-html40'>";
            // excelContent += "<head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Sheet 1</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head>";
            // excelContent += "<body>";
            // excelContent += contentClone.html();
            // excelContent += "</body></html>";
            // var blob = new Blob([excelContent], { type: 'application/vnd.ms-excel' });
            // var url = window.URL.createObjectURL(blob);
            // var a = document.createElement("a");
            // a.href = url;
            // a.download = "unbilled-grn-report.xls";
            // document.body.appendChild(a);
            // a.click();
            // setTimeout(function () { window.URL.revokeObjectURL(url); }, 0);
            // document.body.removeChild(a);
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
