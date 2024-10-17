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
                                Operator Skill Summary Report
                            </h4>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                </div>
                <div class="report-section-fixed" v-on:scroll="onScroll">
                    <table class="table table-bordered table-hover table-sm" border="1" style="table-layout: fixed;
    width: 100%;">
                        <thead>
                            <tr>
                                <th rowspan="2" colspan="2"></th>
                                <th style="text-align: center;
    transform: rotate(-90deg);
    height: 200px;
    width: 50px;
    padding: 0px 0px 0px 50px;
    vertical-align: bottom;
    white-space: nowrap;
    transform-origin: bottom right;"
                                    v-for="(pg, i) in  Object.values(item.process_grades)" :key="i">
                                    {{ truncateString(item.process_grade_operations[pg.id]?.map(p => p.operation_name).join(', ') || '') }}
                                </th>
                                <th rowspan="2"></th>
                            </tr>
                            <tr>
                                <th  class="bg-primary" style="text-align: center;white-space: nowrap;" v-for="(pg,i) in Object.values(item.process_grades)" :key="i">{{ pg.grade_name }}</th>
                            </tr>
                            <tr>
                                <th style="text-align: center;" class="bg-primary"><b>Floor</b></th>
                                <th style="text-align: center;" class="bg-primary"><b>Line</b></th>
                                <th style="text-align: center;background: #ffd2b3;" :colspan="Object.values(item.process_grades).filter(pg => parseInt(pg.type) === 2).length">Bottom Process</th>
                                <th style="text-align: center;background: #bdffbd;" :colspan="Object.values(item.process_grades).filter(pg => parseInt(pg.type) === 1).length">Top Process</th>
                                <th style="text-align: center;white-space: nowrap;" class="bg-primary">TTL NO OF OPR.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(floor,i) in item.floor_data">
                                <tr v-for="(line,j) in floor.lines" :key="i+'_'+j">
                                    <td v-if="j===0" :rowspan="Object.values(floor.lines).length" style="text-align: center;transform: rotate(-90deg);"><b>{{ floor.name }}</b></td>
                                    <td style="text-align: center;"><b>{{ line.name }}</b></td>
                                    <td style="text-align: center;" v-for="(pg,k) in Object.values(item.process_grades)" :key="i+'_'+j+'_'+k">{{ line.process_grades[pg.id] }}</td>
                                    <td style="text-align: center;"><b>{{ line.total }}</b></td>
                                </tr>
                                <tr :key="i+'_a'">
                                    <td colspan="2"><b>Available Skill</b></td>
                                    <td style="text-align: center;" v-for="(pg,k) in Object.values(item.process_grades)" :key="i+'_'+k"><b>{{ floor.process_total[pg.id] }}</b></td>
                                    <td style="text-align: center;"><b>{{ Object.values(floor.process_total).reduce((accumulator, currentValue) => accumulator + currentValue, 0) }}</b></td>
                                </tr>
                                <tr :key="i+'_r'">
                                    <td colspan="2"><b>Required Skill</b></td>
                                    <td style="text-align: center;" v-for="(pg,k) in Object.values(item.process_grades)" :key="i+'_'+k"><b>{{ floor.required_total[pg.id] }}</b></td>
                                    <td style="text-align: center;"><b>{{ Object.values(floor.required_total).reduce((accumulator, currentValue) => accumulator + currentValue, 0) }}</b></td>
                                </tr>
                                <tr :key="i+'_se'">
                                    <td colspan="2"><b>Short/Excess</b></td>
                                    <td style="text-align: center;" v-for="(pg,k) in Object.values(item.process_grades)" :key="i+'_'+k"><b>{{ parseInt(floor.required_total[pg.id]) - parseInt(floor.process_total[pg.id])  }}</b></td>
                                    <td style="text-align: center;"><b>{{ parseInt(Object.values(floor.required_total).reduce((accumulator, currentValue) => accumulator + currentValue, 0)) - parseInt(Object.values(floor.process_total).reduce((accumulator, currentValue) => accumulator + currentValue, 0)) }}</b></td>
                                </tr>
                                <tr :key="i+'_b'"><td :colspan="Object.values(item.process_grades).length+3" style="height: 25px;"></td></tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name:"OperatorSkillSummary",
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
</style>
