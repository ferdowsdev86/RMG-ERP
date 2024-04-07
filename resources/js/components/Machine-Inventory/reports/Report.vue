<template>
    <div>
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
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 25%; float: left;">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px;">
                                        <i class="las la-print"></i>
                                    </button>

                                    <!-- <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a> -->
                                </div>
                                <div class="col-sm-6" style="width: 50%; float: left;">
                                    <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ fields.report_type }} Report</h4>
                                    <h5 style="text-align: center;" >
                                        Unit <b>: <span v-for="u in getData.input.unit"> {{ getData.unit[u].hr_unit_short_name }}, </span></b>
                                    </h5>
                                    <h5 style="text-align: center;" v-if="!lineWiseDesignation && !lineWiseOperation">Total Employee <b>: {{ getData.totalEmployees }}</b></h5>
                                </div>
                                <div class="col-sm-3" style="width: 25%; float: left;"></div>
                            </div>
                        </div>

                        <div class="report-section-fixed" v-on:scroll="onScroll">
                            <table
                                v-if="fields.report_type === 'skill-matrix'"
                                class="table table-bordered table-hover table-head table-sm skill-report-table"
                                style="width: 100%; border: 0 !important; margin-bottom: 0; font-size: 14px; text-align: left;"
                                border="1"
                                cellpadding="5"
                            >
                                <thead>
                                    <tr>
                                        <th :colspan="columnSequence.length" class="text-center text-white bg-primary left-fixed-header">Operator Detail</th>
                                        <th :colspan="getData.columnOprCount" class="text-center text-white bg-success">Operation Skill Detail</th>
                                        <th :colspan="getData.columnSumCount" class="text-center text-white bg-info">Operator Summary</th>
                                    </tr>
                                    <tr class="left-fixed-row">
                                        <th v-for="col in columnSequence" class="capitalize cursor-pointer text-center bg-primary text-white left-fixed" @click="sortBy(col.name)">
                                            <span v-html="columnName(col)"></span>
                                            <!-- <span class="dataTables_filter">
                                                <i :class="sort.field === col.name && sort.desc?'las la-sort-amount-down':'las la-sort-amount-up'"></i>
                                            </span> -->
                                        </th>
                                        <th v-if="fields.report_type === 'skill-matrix'" v-for="(addcol,k) in getData.addColumnInfo" class="capitalize cursor-pointer text-center bg-success text-white">
                                            <span>{{ addcol }}</span>
                                        </th>
                                        <th v-if="fields.report_type === 'skill-matrix'" v-for="addcolsum in getData.addColumnSummary" class="capitalize cursor-pointer text-center bg-info text-white">
                                            <span v-html="columnSumName(addcolsum)"></span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(d) in sortedData">
                                        <td class="left-fixed" v-for="col in columnSequence">
                                            <p v-if="col.name === 'name' ||col.name === 'designation' ||col.name === 'department'||col.name === 'service_length'" class="">
                                                <a
                                                    class="text-black"
                                                    v-if="col.name === 'name'"
                                                    :href="base_url+'/hr/recruitment/employee/show/'+d.id"
                                                    target="_blank"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title=""
                                                    data-original-title="Employee Details"
                                                >
                                                    {{ d[col.name] }}
                                                </a>
                                                <a v-else>
                                                    {{ d[col.name] }}
                                                </a>
                                            </p>
                                            <p v-else>
                                                {{ d[col.name] }}
                                            </p>
                                        </td>
                                        <td v-if="fields.report_type === 'skill-matrix'" v-for="(addcol,dk) in getData.addColumnInfo" class="capitalize">
                                            <span>
                                                {{ d.skill_details[dk]?d.skill_details[dk].efficiency_level+' %':'' }}
                                            </span>
                                        </td>
                                        <td v-if="fields.report_type === 'skill-matrix'" v-for="adcolsum in getData.addColumnSummary">
                                            {{ d[adcolsum]?d[adcolsum]:'' }}
                                        </td>
                                    </tr>
                                    <tr v-if="resultData.length === 0">
                                        <td :colspan="parseInt(fields.columns.length) + parseInt(getData.columnOprCount) + parseInt(getData.columnSumCount)"><p class="text-center">No Data Found!</p></td>
                                    </tr>
                                </tbody>
                            </table>
                            <template v-else>
                                <div class="row m-0" id="report-section-print">
                                    <div class="col-12" style="margin-bottom: 20px;" v-if="!lineWiseDesignation && !lineWiseOperation">
                                        <table class="table table-bordered table-hover table-head table-sm skill-report-table" style="width: 100%; border: 0 !important; margin-bottom: 0; font-size: 14px; text-align: left;" border="1" cellpadding="5">
                                            <thead>
                                                <!-- <tr>
                                                    <th class="bg-success text-white text-center" :colspan="4">Unit Wise Summary</th>
                                                </tr> -->
                                                <tr>
                                                    <th class="bg-info text-white text-center">Line</th>
                                                    <th class="bg-info text-white text-center">Designation</th>
                                                    <th class="bg-info text-white text-center">Person</th>
                                                    <th class="bg-info text-white text-center">Average Efficiency</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-for="(designationWiseAllData,key1) in lineWiseAllData">
                                                    <template v-for="(employeeWiseAllData, key2 ,index) in designationWiseAllData">
                                                        <tr>
                                                            <td class="text-center" v-if="index===0" :rowspan="Object.values(designationWiseAllData).length">{{key1}}</td>
                                                            <td class="text-center">{{designationForReport[key2]}}</td>
                                                            <td class="text-center text-info" @click="emplyeeList(employeeWiseAllData)"> <b>{{employeeWiseAllData[0].total_person}}</b></td>
                                                            <td class="text-center">{{employeeWiseAllData[0].average}}%</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="col-12" style="margin-bottom: 20px;" v-if="lineWiseDesignation || lineWiseOperation">
                                        <table class="table table-bordered table-hover table-head table-sm skill-report-table" style="width: 100%; border: 0 !important; margin-bottom: 0; font-size: 14px; text-align: left;" border="1" cellpadding="5">
                                            <thead>
                                                <tr>
                                                    <th class="bg-info text-white text-center">Line</th>
                                                    <th class="bg-info text-white text-center">Operation</th>
                                                    <th class="bg-info text-white text-center">Person</th>
                                                    <th class="bg-info text-white text-center">Average Efficiency</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-for="(operationWiseAllData,key1) in designationWiseAllData">
                                                    <template v-for="(employeeWiseAllData,key2,index) in operationWiseAllData">
                                                        <tr>
                                                            <td class="text-center" v-if="index===0" :rowspan="Object.values(operationWiseAllData).length">{{key1}}</td>
                                                            <td class="text-center">{{key2}}</td>
                                                            <td class="text-center text-info" @click="emplyeefilterList(key1,key2)"><b>{{employeeWiseAllData[0].total_person}}</b></td>
                                                            <td class="text-center">{{employeeWiseAllData[0].average}}%</td>
                                                        </tr>
                                                    </template>
                                                   
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <!-- model -->
                        <div class="modal fade apps-modal" id="emplyeeModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content" style="height: auto; width: 75%; left: 8%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                                    <div class="content-area p-4">
                                        <h4 class="font-weight-bold text-center">Employees List</h4>
                                        <hr />
                                        <div class="item_section quick-bom-table">
                                            <div v-if="emplyee_loading" class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                                <div id="seven"></div>
                                            </div>
                                            <div v-else>
                                                <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList" style="width: 100%;">
                                                    <thead>
                                                        <tr class="text-center active">
                                                            <th width="10" class="vertical-align bg-primary text-white">SL</th>
                                                            <th width="100" class="vertical-align bg-primary text-white">Name</th>
                                                            <th width="100" class="vertical-align bg-primary text-white">Id</th>
                                                            <th width="100" class="vertical-align bg-primary text-white">Unit</th>
                                                            <th width="100" class="vertical-align bg-primary text-white">Designation</th>
                                                            <th width="100" class="vertical-align bg-primary text-white">DOJ</th>
                                                            <th width="100" class="vertical-align bg-primary text-white">Contract No</th>
                                                            <th width="100" class="vertical-align bg-primary text-white">Avg. Efficiency</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody class="xyz-body">
                                                        <template v-for="(employee,key) in emplyee_information"> 
                                                        <tr>
                                                            <td class="text-center">{{key+1}}</td>
                                                            <td class="text-center">{{employee.name}}</td>
                                                            <td class="text-center">{{employee.employee_id}}</td>
                                                            <td class="text-center">{{employee.hr_unit_short_name}}</td>
                                                            <td class="text-center">{{designationForReport[employee.designation_id]}}</td>
                                                            <td class="text-center">{{employee.doj}}</td>
                                                            <td class="text-center">{{employee.contract_no}}</td>
                                                            <td class="text-center">{{employee.average_efficiency}}%</td>
                                                        </tr>
                                                    </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="row" style="margin-top: 20px !important;">
                                            <div class="col-sm-8"></div>
                                            <div class="col-sm-2"></div>
                                            <div class="col-sm-2"></div>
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
    import moment from "moment";

    export default {
        name: "IE-Adv-Filter-Report",
        data() {
            return {
                base_url: window.location.origin,
                loader: true,
                emplyee_loading:false,
                resultData: [],
                emplyee_information:[],
                filterEmployeeData:[],
                designationForReport: [],
                lineWiseAllData: [],
                lineWiseUnit: [],
                lineWiseDesignation: [],
                lineWiseOperation: [],
                getData: [],
                sort: {
                    field: "",
                    format: "text",
                    desc: false,
                },
                dataCount: 0,
                dataLimit: 100,
                clientHeight: 0,
                urldata: "",
            };
        },
        props: ["attributes", "fields", "availcolumn"],

        computed: {
            columnSequence() {
                $(".app-loader").hide();
                return _.orderBy(this.fields.columns, "sl", "asc");
            },
            sortedData: function () {
                let self = this;
                let field = self.sort.field;
                if (field === "designation") {
                    field = "grade_sequence";
                } else if (field === "unit") {
                    field = "unit_sequence";
                } else if (field === "service_length") {
                    field = "service_count";
                }
                $(".app-loader").hide();
                this.$nextTick(() => {
                    $('[data-toggle="tooltip"]').tooltip();
                });
                try {
                    let resultArray = $.map(self.resultData, function (value, index) {
                        return [value];
                    });
                    $(".app-loader").hide();
                    return resultArray.sort((a, b) => {
                        let modifier = 1;
                        if (self.sort.desc) modifier = -1;
                        if (self.sort.format === "digit") {
                            if (self.sort.desc) {
                                return a[field] - b[field];
                            } else {
                                return b[field] - a[field];
                            }
                        } else {
                            if (a[field] < b[field]) return -1 * modifier;
                            if (a[field] > b[field]) return 1 * modifier;
                            return 0;
                        }
                    });
                } catch (error) {
                    console.log(error);
                }
            },
        },

        methods: {
            reportPreview() {
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );

                let self = this;
                self.fields.export = "";
                self.reportShow = true;
                self.loader = true;

                axios
                    .get("/ie/reports/builder-data", {
                        params: self.fields,
                    })
                    .then((response) => {
                        self.resultData = [];
                        // $('.app-loader').hide();
                        // console.log(response.data)
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                self.getData = response.data;

                                self.lineWiseUnit = response.data.lineWiseReportUnit;
                                self.lineWiseDesignation = response.data.lineWiseReportDesignation;
                                self.lineWiseOperation = response.data.lineWiseReportOperation;
                                self.resultData = response.data.data;
                                self.designationForReport = response.data.designationForReport;
                                self.filterEmployeeData = response.data.filterEmployeeData;
                                self.lineWiseAllData = response.data.lineWiseAllData;
                                self.designationWiseAllData = response.data.designationWiseAllData;
                                self.loader = false;

                                self.dataCount = self.dataLimit;
                                if (self.fields.report_type !== "line-wise-summary") {
                                    self.availableColumnChagne();
                                }
                            }, 1000);
                        } else {
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },
            availableColumnChagne() {
                $(".app-loader").show();
                let self = this;
                var query = $.param(self.fields);
                self.urldata = "/ie/reports/builder-data?" + query + "&export=excel";
            },
            columnName(text) {
                return text.name.replace(/(?:_)/g, " ");
            },
            columnSumName(text) {
                return text.replace(/(?:_)/g, " ");
            },
            sortBy: function (field) {
                if (this.fields.report_type === "employee") {
                    $(".app-loader").show();
                    if (["designation", "unit", "salary", "service_length"].includes(field)) {
                        this.sort.format = "digit";
                    } else {
                        this.sort.format = "text";
                    }

                    if (field == this.sort.field) {
                        this.sort.desc = !this.sort.desc;
                    } else {
                        this.sort.field = field;
                        this.sort.desc = true;
                    }
                }
            },
            onScroll: function (event) {},

            infinityScroll() {
                let self = this;
                if (self.getData.data.length > self.dataCount) {
                    setTimeout(function () {
                        let start = self.dataCount;
                        let end = start + self.dataLimit;
                        let data = self.getData.data.slice(start, end);
                        self.resultData = self.resultData.concat(data);
                        self.dataCount = self.resultData.length;
                    }, 400);
                } else {
                    console.log("No data found!");
                }
            },

            printReport() {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/machine/print.css"],
                });
                if (this.fields.report_type === "skill-matrix") {
                    print.render(document.getElementById("report-section"));
                } else {
                    print.render(document.getElementById("report-section-print"));
                }
            },
            emplyeeList(emplyeeInfo)
            {
            this.emplyee_information = emplyeeInfo;
            $("#emplyeeModal").modal('show');
                },
            emplyeefilterList(line,operation){
                console.log(line,operation,this.filterEmployeeData);

                this.emplyee_information = Object.values(this.filterEmployeeData).filter((item) => 
                    {
                    if( (item.operation_name == operation)&&(item.line_no == line))
                    {
                        return item;
                    }
                    
                    });
              console.log(this.emplyee_information,);
                  $("#emplyeeModal").modal('show');
                },
               
        },
      
        mounted() {
            this.loader = true;
            this.reportPreview();
        },
    };
</script>
<style scoped>
    .skill-report-table th span, .skill-report-table td span, .skill-report-table a.text-black, .skill-report-table p {
        font-size: 10px;
    }
    .skill-report-table th.left-fixed:nth-child(1), .skill-report-table td.left-fixed:nth-child(1) {
        left: 0;
    }
    .skill-report-table th.left-fixed:nth-child(2), .skill-report-table td.left-fixed:nth-child(2) {
        left: 105.7px;
    }
    .skill-report-table th.left-fixed:nth-child(3), .skill-report-table td.left-fixed:nth-child(3) {
        left: 212px;
    }
    .skill-report-table th.left-fixed:nth-child(4), .skill-report-table td.left-fixed:nth-child(4) {
        left: 317.5px;
    }
    .skill-report-table th.left-fixed:nth-child(5), .skill-report-table td.left-fixed:nth-child(5) {
        left: 423px;
    }
    .skill-report-table th.left-fixed:nth-child(6), .skill-report-table td.left-fixed:nth-child(6) {
        left: 529px;
    }
    .skill-report-table th.left-fixed:nth-child(7), .skill-report-table td.left-fixed:nth-child(7) {
        left: 634.5px;
    }
    .skill-report-table th.left-fixed:nth-child(8), .skill-report-table td.left-fixed:nth-child(8) {
        left: 741px;
    }
    .skill-report-table th.left-fixed:nth-child(9), .skill-report-table td.left-fixed:nth-child(9) {
        left: 846px;
    }
    .skill-report-table th.left-fixed:nth-child(10), .skill-report-table td.left-fixed:nth-child(10) {
        left: 952px;
    }
    .skill-report-table th.left-fixed:nth-child(11), .skill-report-table td.left-fixed:nth-child(11) {
        left: 1058px;
    }
    .skill-report-table th.left-fixed:nth-child(12), .skill-report-table td.left-fixed:nth-child(12) {
        left: 1163px;
    }
    .skill-report-table th.left-fixed:nth-child(13), .skill-report-table td.left-fixed:nth-child(13) {
        left: 1269px;
    }
    .skill-report-table th.left-fixed:nth-child(14), .skill-report-table td.left-fixed:nth-child(14) {
        left: 1375px;
    }
    .skill-report-table th.left-fixed:nth-child(15), .skill-report-table td.left-fixed:nth-child(15) {
        left: 1480px;
    }
    .skill-report-table th.left-fixed:nth-child(16), .skill-report-table td.left-fixed:nth-child(16) {
        left: 1586px;
    }
    .skill-report-table{
      table-layout: auto;
    }
    td.left-fixed {
        background: white;
    }
    th.left-fixed-header {
        position: sticky;
        left: 0;
        z-index: 999 !important;
    }
    td.left-fixed, th.left-fixed {
        position: sticky;
    }
    .skill-report-table th.left-fixed {
        z-index: 999 !important;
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
        min-width: 105.7px;
        text-wrap: nowrap;
        position: sticky;
        top: 0;
        border-bottom: 1px solid #ccc;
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
    }
    .text-block {
        white-space: nowrap;
        width: 80px;
    }
    .text-block-extra {
        width: 200px;
    }
</style>
