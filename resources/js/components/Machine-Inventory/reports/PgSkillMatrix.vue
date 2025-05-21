<template>
    <div class="col-sm-12" id="printarea">
        <div class="panel">
            <div class="panel-body" id="report-section">
                <div class="headline">
                    <div class="row">
                        <div class="col-sm-3" style="width: 25%; float: left">
                            <button type="button" class="btn btn-sm btn-warning hidden-print" @click="printFunction"
                                data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 14px">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download" style="font-size: 14px">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>
                        <div class="col-sm-6" style="width: 50%; float: left">
                            <h4 style="
                                            margin: 4px 10px;
                                            font-weight: bold;
                                            text-align: center;
                                            text-transform: capitalize;
                                        ">
                               PG Skill Matrix Report
                            </h4>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                </div>
                <div class="report-section-fixed" v-on:scroll="onScroll">
                    <table class="table table-bordered table-hover table-sm" border="1" style="table-layout: fixed; width: 100%">
                        <thead>
                            <tr class="main_header_top text-center">
                                <th style="width: 70px;background: #dee2e6;border: 1px solid #0000003d;">Process Grade</th>
                                <th style="width: 200px;background: #dee2e6;border: 1px solid #0000003d;">Process</th>
                                <th style="width: 90px;background: #dee2e6;border: 1px solid #0000003d;">Item</th>
                                <th style="width: 50px;background: #dee2e6;border: 1px solid #0000003d;" v-for="line in item.lines">L-{{ line.name }}</th>
                                <th style="width: 70px;background: #dee2e6;border: 1px solid #0000003d;">Req</th>
                                <th style="width: 70px;background: #dee2e6;border: 1px solid #0000003d;">Avail</th>
                                <th style="width: 70px;background: #dee2e6;border: 1px solid #0000003d;">Shoratge</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(pg, i) in item.pgData" :key="i">
                                <td style="text-align: center;white-space: nowrap;">{{ pg.name }}</td>
                                <!-- <td style="text-align: left;"> <p v-for="(ps,ii) in pg.process"> {{ ii+1 }}. {{ ps }}</p></td> -->
                                <td style="text-align: left;">
                                    <p v-for="(ps, ii) in pg.process" :key="ii" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" :title="ps">
                                        {{ ii + 1 }}. {{ ps }}
                                    </p>
                                </td>
                                <td style="text-align: center;white-space: nowrap;">{{ pg.type_name }}</td>
                                <td v-for="li in pg.lineData" class="text-center">{{ li['lineQty'] }}</td>
                                <td style="text-align: center;white-space: nowrap; background: #dee2e6;border: 1px solid #0000003d;">{{ pg.availQty }}</td>
                                <td style="text-align: center;white-space: nowrap;background: #dee2e6;border: 1px solid #0000003d;">{{ pg.totalLineQty }}</td>

                                <td v-if="pg.shoratgeQty < 0" style="text-align: center;white-space: nowrap;background: red;color: #fff;border: 1px solid #0000003d;">{{ pg.shoratgeQty }}</td>
                                <td v-else-if="pg.shoratgeQty >= 0" style="text-align: center;white-space: nowrap;background: #dee2e6;border: 1px solid #0000003d;">{{ pg.shoratgeQty }}</td>
                            </tr>
                            <tr class="main_header_top text-center">
                                <th colspan="3" style="background: #dee2e6;border: 1px solid #0000003d;">Total</th>
                                <th style="width: 50px;background: #dee2e6;border: 1px solid #0000003d;" v-for="line in item.lines">
                                    {{ line.tQty }}
                                </th>
                                <th style="width: 70px;background: #dee2e6;border: 1px solid #0000003d;">{{ totalAvailQty(item.pgData)}}</th>
                                <th style="width: 70px;background: #dee2e6;border: 1px solid #0000003d;">{{
                                    totalLineQty(item.pgData) }}</th>
                                <th style="width: 70px;background: #dee2e6;border: 1px solid #0000003d;">{{ totalShoratgeQty(item.pgData)}}</th>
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
        name:"PgSkillMatrix",
        props: ["item"],
        data() {
            return {
                base_url: window.location.origin,
                summary:false
            };
        },
        computed:{

        },
        methods: {

            onScroll: function (event) {

            },

            totalLineQty: function (data) {
                return data.reduce((i, val) => {
                    return i + parseInt(val.totalLineQty);
                }, 0);
            },
            totalAvailQty: function (data) {
                return data.reduce((i, val) => {
                    return i + parseInt(val.availQty);
                }, 0);
            },
            totalShoratgeQty: function (data) {
                return data.reduce((i, val) => {
                    return i + parseInt(val.shoratgeQty);
                }, 0);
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
                var myBlob =  new Blob( [$("#printarea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "import-payment-monitoring.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            },
            numberFormat(value)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            },
            truncateString(str) {
                return str.length > 20 ? str.substring(0, 20) + '...' : str;
            }
        },
    }
</script>

<style scoped>
.summary-btn{
    border-radius: 5px;
    box-shadow: 13px 9px 26px -7px rgba(0, 0, 0, 0.16), -2px -3px 26px -7px rgba(255, 255, 255, 1);
    background: #eee;
    border: 0;
    position: relative;
}
.summary-btn:active,
.summary-btn:focus {
    border: 0;
    outline: none;
}

.summary-btn.active {
    box-shadow: inset 7px 6px 15px -7px rgba(0, 0, 0, 0.17), inset -6px -5px 26px -6px rgba(255, 255, 255, 0.6);
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.wrap-text {
  max-width: 200px;
  word-wrap: break-word;
  white-space: normal;
}
.table thead th {
    vertical-align: middle !important;
}
</style>
