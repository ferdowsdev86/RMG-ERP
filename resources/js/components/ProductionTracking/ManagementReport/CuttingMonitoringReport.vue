<template>
  <div class="col-md-12">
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
    <div class="row " v-else>
        <div class="col-md-12 px-3" id="printarea" v-if="Object.keys(tableData).length > 0">
            
            <div class="headline mb-2">
                <div class="row">
                    <div class="col-sm-3 p-0" style="width: 25%; float: left;">
                        <button type="button" class="btn btn-sm btn-primary ml-3 mt-3 hidden-print"  @click="$parent.filterSectionToggle()"><i class="fa" :class="!$parent.filterSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
                         <button type="button" class="btn btn-sm btn-warning hidden-print mt-3"
                                @click="printFunction()" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 14px">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print mt-3"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download" style="font-size: 14px">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                    </div>
                    <div class="col-sm-6 p-0" style="width: 50%; float: left;">
                        <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ tableData.unit_name }} <br /></h4>
                        <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                            {{ tableData.title }} <br />
                            Date : {{ tableData.date_range }}
                        </h5>
                    </div>
                    <div class="col-sm-3 p-0">
                        <!-- <span style="background-color: #25c825; width: 100px; height: 30px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Production by Scanning -->
                    </div>
                </div>
            </div>
            <div class="report-section-fixed pb-0">
                <table class="table table-bordered table-fixed table-head table-sm" id="reportTable" border="1">
                    <thead>
                        <tr class="sticky-head">
                            <th class="bg-primary text-white text-center">LINE</th>
                            <th class="bg-primary text-white text-center">STYLE</th>
                            <th class="bg-primary text-white text-center">COLOR</th>
                            <th class="bg-primary text-white text-center">ORDER QTY</th>
                            <th class="bg-primary text-white text-center">REQUIRED FABRIC</th>
                            <th class="bg-primary text-white text-center">ISSUED FABRIC</th>
                            <th class="bg-primary text-white text-center">BALANCE TO RECEIVE</th>
                            <th class="bg-primary text-white text-center">REMARKS</th>
                            <th class="bg-primary text-white text-center">EX-Factory</th>
                            <th class="bg-primary text-white text-center">S/S INPUT DATE</th>
                            <th class="bg-primary text-white text-center">FTL INPUT DATE</th>
                            <th class="bg-primary text-white text-center">INPUT START DATE</th>
                            <th class="bg-primary text-white text-center">LAST INPUT DATE</th>
                            <th class="bg-primary text-white text-center">REMARKS</th>
                        </tr>
                    </thead>

                    <tbody style="position: relative;">
                        <template v-if="tableData.details.length > 0">
                            <tr v-for="(item, i) in tableData.details" :key="i">
                                <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ item.Line }}</td>
                                <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ item.Style }}</td>
                                <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ item.Color }}</td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['Order qty'] }}</td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['Required fabric'] }}</td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['Issued fabric'] }}</td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['Balance to receive'] }}</td>
                                <td style="text-align: center;" @click="openRemarksInputModal(item, 'remarks1', i)">
                                    {{ item.remarks1 }}
                                </td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['Ex-factory'] }}</td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['S/S Input Date'] }}</td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['FTL Input Date'] }}</td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['Input start date'] }}</td>
                                <td style="text-align: center;white-space: nowrap;">{{ item['Last Input date'] }}</td>
                                <td style="text-align: center;" @click="openRemarksInputModal(item, 'remarks2', i)">
                                    {{ item.remarks2 }}
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="14" class="text-center">No record found!</td>
                            </tr>
                        </template>
                    </tbody>

                </table>
            </div>
        </div>
        <div v-else class="text-center mt-4">No data available.</div>
    </div>

    <div class="modal fade show" v-if="editingModal" id="remarksModal" tabindex="-1" aria-modal="true" role="dialog" style="display: block;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="remarksModalLabel">Editing Remarks</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="editingModal = false">
                    </button>
                </div>
                <div class="modal-body">
                    <input type="text" v-model="editingRow[editingColumn]" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-subtle" data-bs-dismiss="modal" @click="editingModal = false">Close</button>
                    <button type="button" class="btn btn-primary" @click="saveRemarks()">Update</button>
                </div>
            </div>
        </div>
    </div>

  </div>
</template>

<script>
export default {
    name:"FabricReport",
    props:['fields','tableData'],
    data() {
        return {
            filters: {
                unit_id: '',
                start_date: '',
                end_date: ''
            },
            excelInProgress: false,
            excelDownloaded: false,
            opened: [],
            editingRow: null,
            editingColumn: null,
            editingModal: false,
            updatingKey: null,
        }
    },
    watch:{

    },
    methods: {
        openRemarksInputModal(editingRow, editingColumn, key) {
            this.editingRow = editingRow;
            this.editingColumn = editingColumn;
            this.editingModal = true;
            this.updatingKey = key;
        },
        saveRemarks() {
            axios.post('/production/management-reports/cutting-monitoring-report/remarks', this.editingRow)
                .then(res => {
                    $.notify(res.data.message, "success");

                    this.$parent.tableData.details[this.updatingKey].remarks1 = this.editingRow.remarks1;
                    this.$parent.tableData.details[this.updatingKey].remarks2 = this.editingRow.remarks2;

                    this.editingRow = null;
                    this.editingColumn = null;
                    this.editingModal = false;
                    this.updatingKey = null;
                })
                .catch(err => {
                    console.log(err)
                });
        },
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/hr/head-count-report.css",
                ],
            });

            print.render(document.getElementById("printarea"));
        },

        excelDownload() {
            const params = new URLSearchParams(this.fields);
            params.append('export', true);
            window.open(`/production/management-reports/cutting-monitoring-report?${params.toString()}`, '_blank');
        },
    }
}
</script>

<style scoped>
.opened {
    background: #d5ffc2;
}
#reportTable{
    font-size: 11px !important;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: rgb(255, 251, 215);
}
.fs-18{font-size: 18px;}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
</style>