<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="row p-2">
                    <div class="col-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="inputField.unit" :options="unitList" label="value" :reduce="(unit) => unit.value" multiple @input="dataChange()" placeholder="Choose Unit..."></v-select>
                            <label for="from_date">Unit</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="inputField.department" :options="departmentData" label="name" :reduce="(department) => department.name" @input="dataChange()" placeholder="Choose Department..."></v-select>
                            <label for="from_date">Department</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-float-label">
                            <v-select v-model="inputField.status" :options="statusList" label="value" :reduce="(status) => status.value" @input="dataChange()" placeholder="Choose Status..."></v-select>
                            <label for="from_date">Status</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-required has-float-label">
                            <input type="date" v-model="inputField.from_date" @change="setFromDate" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" autocomplete="off" />
                            <label for="from_date">From Date</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-required has-float-label">
                            <input type="date" v-model="inputField.to_date" @change="setToDate" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" autocomplete="off" />
                            <label for="to_date">To Date</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" v-if="enableReport">
                            <i class="fa fa-file-excel-o"></i>
                        </a>

                        <a :href="urldata2" target="_blank" class="btn btn-sm btn-danger hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="PDF Download" v-if="enableReport">
                            <i class="fa fa-file-pdf-o"></i>
                        </a>
                    </div>

                    <div class="col-md-2 text-right"></div>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Indent List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" :loading="loading" class="elevation-2">
                                        <template v-slot:item.indent_no="{ item }">
                                            <a class="btn btn-xs btn-link" @click="itemListViewMethod(item, tableData.indexOf(item))">{{item.indent_no}}</a>
                                        </template>

                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <!-- <template #item.indent_date="{ item }">
                                            {{ dateFormat(item.indent_date) }}
                                        </template> -->

                                        <!-- <template #item.department="{ item }">
                                            {{ item.for_get_department_name.department_code !=null? departmentData[parseInt(item.for_get_department_name.department_code)]:'' }}
                                       </template> -->
                                        <template #item.status="{ item }">
                                            <p v-if="item.status=='Complete'" style="color: green; margin-bottom: 0px !important; font-size: 15px; font-weight: bold;">Complete</p>
                                            <p v-if="item.status=='Partial Complete'" style="color: orange; margin-bottom: 0px !important; font-size: 15px; font-weight: bold;">Partial Complete</p>
                                            <p v-if="item.status=='Pending'" style="color: red; margin-bottom: 0px !important; font-size: 15px; font-weight: bold;">Pending</p>
                                        </template>
                                        <template #item.result="{ item }">
                                            {{ item.result }}
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- edit modal -->
                        <v-row justify="center">
                            <v-dialog v-model="itemListView" persistent max-width="600px">
                                <v-card>
                                    <v-card-title class="modal-card-title">
                                        <h6 class="font-weight-bold modal-h4 text-center">Indent No : {{indentNo}}</h6>
                                    </v-card-title>

                                    <v-card-text class="card-padding">
                                        <v-container>
                                            <div class="row" v-if="itemListLoader">
                                                <div class="col">
                                                    <div class="panel">
                                                        <div class="panel-body pt-5">
                                                            <div class="pageload report-section-fixed" style="height: 200px !important; padding-bottom: 5px;">
                                                                <div class="animationLoading" style="padding: 0px; margin: 0px auto;">
                                                                    <div id="container-loader">
                                                                        <div id="one"></div>
                                                                        <div id="two"></div>
                                                                        <div id="three"></div>
                                                                        <div id="four"></div>
                                                                        <div id="five"></div>
                                                                        <div id="six"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-else class="row">
                                                <div class="col">
                                                    <div class="row" id="address">
                                                        <div class="col-sm-12">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <table class="table table-bordered table-sm text-center">
                                                                        <thead>
                                                                            <tr>
                                                                                <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Item Name</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Indent Qty</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Receive Qty</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Status</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr v-for="(item,i) in itemList" :key="i">
                                                                                <td>{{i=i+1}}</td>
                                                                                <td>{{item.indent_library.item_name !=null ? item.indent_library.item_name:''}}</td>
                                                                                <td>{{item.totalIndentQuantity !=null ? item.totalIndentQuantity:''}}</td>
                                                                                <td>{{item.totalReceiveQuantity !=null ? item.totalReceiveQuantity:''}}</td>
                                                                                <td>
                                                                                    <p v-if="item.status=='Complete'" style="color: green; margin-bottom: 0px !important; font-size: 15px; font-weight: bold;">Complete</p>
                                                                                    <p v-if="item.status=='Partial Complete'" style="color: orange; margin-bottom: 0px !important; font-size: 15px; font-weight: bold;">Partial Complete</p>
                                                                                    <p v-if="item.status=='Pending'" style="color: red; margin-bottom: 0px !important; font-size: 15px; font-weight: bold;">Pending</p>
                                                                                </td>
                                                                            </tr>
                                                                            <tr v-if="itemList.length == 0">
                                                                                <td colspan="5">No Record Found</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </v-container>
                                    </v-card-text>
                                    <v-card-actions>
                                        <v-spacer></v-spacer>
                                        <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                                        <v-btn color="blue darken-1" text @click="closeAction()">
                                            Close
                                        </v-btn>
                                    </v-card-actions>
                                </v-card>
                            </v-dialog>
                        </v-row>
                        <!-- Edit modal -->
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        name: "indent",
        data() {
            return {
                url: window.location.origin,
                dialogDelete: false,
                itemListView: false,
                enableReport: false,
                loading: false,
                itemListLoader: true,
                search: "",
                indentNo: "",
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        //   width: "7%",
                        divider: true,
                        class: "custom-header",
                    },
                    {
                        text: "Unit",
                        value: "unit",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Department",
                        value: "department",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Indent No",
                        value: "indent_no",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Indent Date",
                        value: "indentData",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Priority",
                        value: "priorityStatus",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Status",
                        value: "status",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    // {
                    //     text: "Result",
                    //     value: "result",
                    //     align: "center",
                    //     //   width: "25%",
                    //     filterable: true,
                    //     divider: true,
                    // },
                ],
                statusList: [
                    { key: 1, value: "Complete" },
                    { key: 2, value: "Partial Complete" },
                    { key: null, value: "Pending" },
                ],
                unitList: [{ value: "CEG" }, { value: "CEW" }, { value: "MBM" }, { value: "MBW" }, { value: "AQL" }],
                inputField: {
                    from_date: "",
                    to_date: "",
                    unit: [],
                    status: "",
                    department: "",
                },
                tableData: [],

                itemList: [],
                selectItemList: {
                    listData: [],
                    departmentData: [],
                },
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.indent;
            this.departmentData = Object.values(this.attributes.department);
        },
        computed: {
            filteredData() {
                let conditions = [];

                if (conditions.length > 0) {
                    return this.tableData.filter((data) => {
                        return conditions.every((condition) => {
                            return condition(data);
                        });
                    });
                }
                return this.tableData;
            },
        },

        methods: {
            dataChange() {
                this.enableReport = false;
                this.inputField.to_date = null;
                this.inputField.from_date = null;
            },
            setFromDate() {
                this.inputField.to_date = null;
                this.enableReport = false;
            },
            // dateFormat(date = null) {
            // let formatedDate = "";
            // if (date) {
            //     var datePart = date.match(/\d+/g),
            //         year = datePart[0],
            //         month = datePart[1],
            //         day = datePart[2];
            //     formatedDate = day + "-" + month + "-" + year;
            // }
            // return formatedDate;
            // },

            setToDate() {
                let self = this;
                if (this.inputField.from_date === "") {
                    $.notify("From date is required", "error");
                    this.inputField.to_date = null;
                    this.inputField.unit = null;
                    this.inputField.status = null;
                } else if (this.inputField.from_date && this.inputField.to_date) {
                    if (Date.parse(this.inputField.to_date) < Date.parse(this.inputField.from_date)) {
                        $.notify("To date must be greater than or equal from date", "error");
                        self.enableReport = false;
                    } else {
                        this.reportDataLoad();

                        var query = $.param(self.inputField);
                        self.enableReport = true;
                        self.urldata = this.url + "/indent_tracking/indent/excel?" + query;
                        self.urldata2 = this.url + "/indent_tracking/indent/pdf?" + query;
                    }
                }
            },

            getDataLoad() {
                this.loading = true;
                let self = this;

                axios
                    .get(this.url + "/indent_tracking/indent/list")
                    .then((response) => {
                        this.tableData = response.data.indent;
                        this.loading = false;
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },

            reportDataLoad() {
                this.loading = true;

                axios
                    .get(this.url + "/indent_tracking/indent/report", {
                        params: {
                            unit: this.inputField.unit,
                            status: this.inputField.status,
                            from_date: this.inputField.from_date,
                            to_date: this.inputField.to_date,
                            department: this.inputField.department,
                        },
                    })
                    .then((response) => {
                        this.tableData = Object.values(response.data.indent);
                        this.loading = false;
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },

            itemListViewMethod(data, k) {
                console.log(data.indent_no);
                this.itemListLoader = true;
                this.indentNo = data.indent_no;

                this.itemList = [];
                axios
                    .get(this.url + "/indent_tracking/indent/indent_no", {
                        params: {
                            indentNo: data.indent_no,
                        },
                    })
                    .then((response) => {
                        console.log(response.data.indent_item_list);
                        this.itemList = response.data.indent_item_list;
                        this.selectItemList.listData.push(response.data.indent_item_list);
                        this.itemListLoader = false;
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
                this.itemListView = true;
            },
            closeAction() {
                this.itemListView = false;
                this.selectItemList.listData = [];
            },

            checBoxData(item_name, item, element, status) {
                if (element.target.checked) {
                    if (status == 1) {
                        item.cash_status = 1;
                    }

                    if (status == 2) {
                        item.po_status = 1;
                    }
                } else {
                    if (status == 1) {
                        item.cash_status = null;
                    }

                    if (status == 2) {
                        item.po_status = null;
                    }
                }
            },

            update() {
                try {
                    axios.patch(this.url + "/indent_tracking/indent/indent_status_update/" + this.indentNo, this.selectItemList).then((response) => {
                        this.itemListView = false;
                        this.selectItemList.listData = [];
                        if (this.inputField.to_date) {
                            this.reportDataLoad();
                        } else {
                            this.getDataLoad();
                        }
                    });
                } catch (e) {
                    console.log(e);
                }
            },
        },
    };
</script>
<style>
    .vs__search,
    .vs__search:focus {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background: none;
        border: 1px solid transparent;
        border-left: none;
        box-shadow: none;
        color: var(--vs-search-input-color);
        flex-grow: 1;
        font-size: var(--vs-font-size);
        line-height: var(--vs-line-height);
        margin: 4px 0 0;
        max-width: 100%;
        outline: none;
        padding: 0 7px;
        width: 0;
        z-index: 1;
        height: 20px;
    }
</style>
