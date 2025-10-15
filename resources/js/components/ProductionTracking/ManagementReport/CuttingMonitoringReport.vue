<template>
    <div class="col-md-12">
        <!-- Loader -->
        <div class="row" v-if="$parent.loading">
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

        <!-- Table -->
        <div class="row" v-else>
            <div class="col-md-12 px-3" id="printarea" v-if="Object.keys(tableData).length > 0">
                <div class="headline mb-2">
                    <div class="row">
                        <div class="col-sm-3 p-0" style="width: 25%; float: left;">
                            <button type="button" class="btn btn-sm btn-primary ml-3 mt-3 hidden-print"
                                @click="$parent.filterSectionToggle()">
                                <i class="fa" :class="!$parent.filterSection ? 'fa-filter' : 'fa-times'"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-warning hidden-print mt-3"
                                @click="printFunction()" title="Print Report">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print mt-3"
                                @click="excelDownload()" title="Download Excel">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>

                        <div class="col-sm-6 p-0" style="width: 50%; float: left;">
                            <h4 class="text-center text-capitalize fw-bold mt-2">
                                {{ tableData.unit_name }}
                            </h4>
                            <h5 class="text-center fw-normal">
                                {{ tableData.title }} <br />
                                Date: {{ tableData.date_range }}
                            </h5>
                        </div>
                    </div>
                </div>

                <!-- Report Table -->
                <div class="report-section-fixed pb-0">
                    <table class="table table-bordered table-fixed table-head table-sm" id="reportTable" border="1">
                        <thead>
                            <tr class="sticky-head">
                                <th class="bg-primary text-white text-center text-nowrap">LINE</th>
                                <th class="bg-primary text-white text-center text-nowrap">STYLE</th>
                                <th class="bg-primary text-white text-center text-nowrap">COLOR</th>
                                <th class="bg-primary text-white text-center text-nowrap">ORDER QTY</th>
                                <th class="bg-primary text-white text-center text-nowrap">REQUIRED FABRIC</th>
                                <th class="bg-primary text-white text-center text-nowrap">ISSUED FABRIC</th>
                                <th class="bg-primary text-white text-center text-nowrap">BALANCE TO RECEIVE</th>
                                <th class="bg-primary text-white text-center text-nowrap">REMARKS</th>
                                <th class="bg-primary text-white text-center text-nowrap">EX-Factory</th>
                                <th class="bg-primary text-white text-center text-nowrap">Plan S/S DATE</th>
                                <th class="bg-primary text-white text-center text-nowrap">S/S INPUT DATE</th>
                                <th class="bg-primary text-white text-center text-nowrap">Plan FTL DATE</th>
                                <th class="bg-primary text-white text-center text-nowrap">FTL INPUT DATE</th>
                                <th class="bg-primary text-white text-center text-nowrap">Plan IN START DATE</th>
                                <th class="bg-primary text-white text-center text-nowrap">INPUT START DATE</th>
                                <th class="bg-primary text-white text-center text-nowrap">Plan LAST IN DATE</th>
                                <th class="bg-primary text-white text-center text-nowrap">LAST INPUT DATE</th>
                                <th class="bg-primary text-white text-center text-nowrap">REMARKS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <template v-if="tableData.details.length > 0">
                                <tr v-for="(item, i) in tableData.details" :key="i">
                                    <td class="text-nowrap">{{ item.Line }}</td>
                                    <td class="text-nowrap">{{ item.Style }}</td>
                                    <td class="text-nowrap">{{ item.Color }}</td>
                                    <td class="text-center text-nowrap">{{ item['Order qty'] }}</td>
                                    <td class="text-center text-nowrap">{{ item['Required fabric'] }}</td>
                                    <td class="text-center text-nowrap">{{ item['Issued fabric'] }}</td>
                                    <td class="text-center text-nowrap">{{ item['Balance to receive'] }}</td>
                                    <td class="text-center text-nowrap" @click="openRemarksInputModal(item, 'remarks1', i)">
                                        {{ item.remarks1 }}
                                    </td>
                                    <td class="text-center text-nowrap">{{ item['Ex-factory'] }}</td>
                                    <td class="text-center text-nowrap" style="background-color: #ceebee;">{{ item['plan_s_s_date'] }}</td>
                                    <td class="text-center text-nowrap">{{ item['S/S Input Date'] }}</td>
                                    <td class="text-center text-nowrap" style="background-color: #ceebee;">{{ item['plan_ftl_date'] }}</td>
                                    <td class="text-center text-nowrap">{{ item['FTL Input Date'] }}</td>
                                    <td class="text-center text-nowrap" style="background-color: #ceebee;">{{ item['plan_start_in_date'] }}</td>
                                    <td class="text-center text-nowrap">{{ item['Input start date'] }}</td>
                                    <td class="text-center text-nowrap" style="background-color: #ceebee;">{{ item['plan_last_in_date'] }}</td>
                                    <td class="text-center text-nowrap">{{ item['Last Input date'] }}</td>
                                    <td class="text-center text-nowrap" @click="openRemarksInputModal(item, 'remarks2', i)">
                                        {{ item.remarks2 }}
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr><td colspan="14" class="text-center">No record found!</td></tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div v-else class="text-center mt-4">No data available.</div>
        </div>

        <!-- Modal -->
        <div class="modal fade show" v-if="editingModal" id="remarksModal" tabindex="-1" aria-modal="true" role="dialog" style="display: block;">
            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <!-- Header -->
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Details</h5>
                        <button type="button" class="btn-close" @click="editingModal = false"></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body">
                        <div class="form-group mb-3 has-float-label">
                            <input type="date" v-model="editingRow['plan_s_s_date']" class="form-control" />
                            <label>Plan S/S Input Date</label>
                        </div>

                        <div class="form-group mb-3 has-float-label">
                            <input type="date" v-model="editingRow['plan_ftl_date']" class="form-control" />
                            <label>Plan FTL Input Date</label>
                        </div>

                        <div class="form-group mb-3 has-float-label">
                            <input type="date" v-model="editingRow['plan_start_in_date']" class="form-control" />
                            <label>Plan Input Start Date</label>
                        </div>

                        <div class="form-group mb-3 has-float-label">
                            <input type="date" v-model="editingRow['plan_last_in_date']" class="form-control" />
                            <label>Plan Last Input Date</label>
                        </div>

                        <div class="form-group mb-3">
                            <label>Remarks</label>
                            <input type="text" v-model="editingRow[editingColumn]" class="form-control" />
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-subtle" @click="editingModal = false">Close</button>
                        <button type="button" class="btn btn-primary" @click="saveRemarks()">Update</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "FabricReport",
    props: ["fields", "tableData"],
    data() {
        return {
            editingRow: null,
            editingColumn: null,
            editingModal: false,
            updatingKey: null,
        };
    },
    methods: {
        openRemarksInputModal(editingRow, editingColumn, key) {
            // Deep copy to avoid direct table mutation
            this.editingRow = JSON.parse(JSON.stringify(editingRow));
            this.editingColumn = editingColumn;
            this.editingModal = true;
            this.updatingKey = key;
        },
        saveRemarks() {
            const payload = {
                ...this.editingRow,
                remarks: this.editingRow[this.editingColumn],
            };

            axios.post("/production/management-reports/cutting-monitoring-report/remarks", payload)
                .then(res => {
                    $.notify(res.data.message, "success");

                    // Update the corresponding row in the table
                    this.$parent.tableData.details[this.updatingKey] = { ...this.editingRow };

                    this.editingRow = null;
                    this.editingColumn = null;
                    this.editingModal = false;
                    this.updatingKey = null;
                })
                .catch(err => {
                    console.error("Error saving remarks:", err);
                });
        },
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/hr/head-count-report.css",
                ],
            });
            print.render(document.getElementById("printarea"));
        },
        excelDownload() {
            const params = new URLSearchParams(this.fields);
            params.append("export", true);
            window.open(`/production/management-reports/cutting-monitoring-report?${params.toString()}`, "_blank");
        },
    },
};
</script>

<style scoped>
#reportTable {
    font-size: 11px !important;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    overflow: auto;
    padding-bottom: 10px;
}
</style>
