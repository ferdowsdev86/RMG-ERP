<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="add"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        B/L Surrender List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2 table table-bordered masterTable">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="edit(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-warning text-white" @click="view(item)"><i class="ace-icon fa fa-file-text bigger-120"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>

            <!-- Add modal -->
            <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="dialog= false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                            <button type="button" class="close" @click="dialog= false" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="modal-body" style="padding: 20px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col">
                                            <div class="row mx-2" style="display: flex; justify-content: space-between;">
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label">
                                                        <v-select
                                                            v-model="invoice_id"
                                                            :filterable="false"
                                                            @input="setInvoiceData"
                                                            :options="invoices"
                                                            label="invoice_no"
                                                            :reduce="(invoice) => invoice.id"
                                                            @search="onSearch"
                                                            id="invoice_no"
                                                            placeholder="Search Invoice No. ... ..."
                                                        >
                                                            <template slot="no-options">
                                                                Type to search Invoice No. ...
                                                            </template>
                                                        </v-select>
                                                        <label for="invoice_no">Invoice</label>
                                                    </div>
                                                </div>
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <v-select v-model="fields.type" :options="types" label="value" :reduce="types=>types.value" id="type"> </v-select>
                                                        <label for="type">Type</label>
                                                    </div>
                                                </div>
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="date" id="date" v-model="fields.date" class="form-control" />
                                                        <label for="date">Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label has-required">
                                                        <v-select
                                                            id="exportForwarderId"
                                                            class="select-data"
                                                            v-model="fields.export_forwarder_id"
                                                            :options="Object.values(exportForwarderList)"
                                                            label="name"
                                                            :reduce="
                                                            (forwarder) =>
                                                            forwarder.id"
                                                            placeholder="Select Forwarder..."
                                                        ></v-select>
                                                        <label for="exportForwarderId">Export Forwarder</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-0">
                                                <div class="col-12">
                                                    <div class="panel panel-info">
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-12 border-right border-info">
                                                                    <div class="table-responsive" style="height: 250px; padding-bottom: 0px; margin-bottom: 0px;">
                                                                        <table class="table table-sm table-bordered table-hover text-center">
                                                                            <thead>
                                                                                <tr class="sticky-top bg-primary">
                                                                                    <th scope="col" class="bg-primary text-center">Bank</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice No</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice Date</th>
                                                                                    <th scope="col" class="bg-primary text-center">B/L No</th>
                                                                                    <th scope="col" class="bg-primary text-center">B/L Date</th>
                                                                                    <th scope="col" class="bg-primary text-center">Notify Party</th>
                                                                                    <th scope="col" class="bg-primary text-center">Country</th>
                                                                                    <th scope="col" class="bg-primary text-center">CTNS</th>

                                                                                    <th scope="col" class="bg-primary text-center"><i class="ace-icon fa fa-trash text-white"></i></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="fields.invoices.length > 0">
                                                                                    <tr v-for="(invoice,i) in fields.invoices" :key="i">
                                                                                        <td>{{ invoice.negotiating_bank }}</td>
                                                                                        <td class="text-center">{{ invoice.invoice_no }}</td>
                                                                                        <td class="text-center">{{ invoice.invoice_date }}</td>
                                                                                        <td class="text-center">{{ invoice.bl_no }}</td>
                                                                                        <td class="text-center">{{ invoice.bl_date }}</td>
                                                                                        <td class="text-center">{{ invoice.notify_party_name }}</td>
                                                                                        <td class="text-center">{{ invoice.cnt_name }}</td>
                                                                                        <td class="text-center">{{ invoice.export_qty }}</td>
                                                                                        <td class="text-center">
                                                                                            <button type="button" class="btn btn-danger btn-sm" @click="removeInvoice(i)"><i class="ace-icon fa fa-trash text-white"></i></button>
                                                                                        </td>
                                                                                    </tr>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <tr>
                                                                                        <td colspan="10" class="text-center text-danger">No Record Inserted</td>
                                                                                    </tr>
                                                                                </template>
                                                                            </tbody>
                                                                        </table>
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
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                        <i v-if="save_btn_loading" class="fa fa-spinner fa-spin"></i> <i class="fa fa-floppy-o"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- start add modal -->
            <apmReport v-if="apmReport" :export_data="apmReportData" @hideModal="apmReport = false" />
            <dsvReport v-if="dsvReport" :export_data="dsvReportData" @hideModal="dsvReport = false" />
            <maerskReport v-if="maerskReport" :export_data="maerskReportData" @hideModal="maerskReport = false" />
            <maersk2Report v-if="maersk2Report" :export_data="maersk2ReportData" @hideModal="maersk2Report = false" />
        </div>
    </div>
</template>
<script>
    import apmReport from "./apmReport.vue";
    import dsvReport from "./dsvReport.vue";
    import maerskReport from "./maerskReport.vue";
    import maersk2Report from "./maersk2Report.vue";

    export default {
        name: "declaration",
        components: {
            apmReport,
            dsvReport,
            maerskReport,
            maersk2Report,
        },
        data() {
            return {
                url: window.location.origin,
                apmReportData: {},
                apmReport: false,

                dsvReportData: {},
                dsvReport: false,

                maerskReportData: {},
                maerskReport: false,

                maersk2ReportData: {},
                maersk2Report: false,

                dialog: false,
                loader: false,
                save_btn_loading: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    date: "",
                    type: "",
                    invoices: [],
                    export_forwarder_id: "",
                },
                search: "",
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
                        text: "Code",
                        value: "code",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Forwarder",
                        value: "export_forwarder_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Bank",
                        value: "bank_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Invoice No",
                        value: "invoice_no",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Type",
                        value: "type",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Submission Date",
                        value: "date",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Actions",
                        value: "actions",
                        //   width: "25%",
                        align: "center",
                        sortable: false,
                        divider: true,
                    },
                ],
                tableData: [],
                errors: {},
                invoice_id: "",
                invoices: [],
                exportForwarderList: [],
                types: [
                    { key: 1, value: "MAERSK" },
                    { key: 2, value: "DSV" },
                    { key: 3, value: "APM" },
                    { key: 4, value: "MAERSK2" },
                ],
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.bl_surrender;
            this.exportForwarderList = this.attributes.export_forwarder;
            this.fields.date = this.attributes.date;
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
            onSearch(search, loading) {
                this.invoices = [];
                if (search.length) {
                    loading(true);
                    axios
                        .get(`/commercial/export/bl_surrender/invoice_list/${search}`)
                        .then((response) => {
                            this.invoices = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }
            },
            setInvoiceData() {
                if (this.invoices.filter((invoice) => parseInt(invoice.id) === parseInt(this.invoice_id)).length > 0) {
                    let invoice = this.invoices.filter((invoice) => {
                        return parseInt(invoice.id) == parseInt(this.invoice_id);
                    })[0];
                    const found = this.fields.invoices.some(inv => inv.id === this.invoice_id);
                    if(found)
                    {
                        $.notify('This invoices is already enlisted','error');
                    }
                    if(!found)
                    {
                        this.fields.invoices.push(invoice);
                    }
                    this.invoice_id = "";
                }
            },

            removeInvoice(i) {
                this.fields.invoices.splice(i, 1);
            },
            view(item) {
                this.apmReportData = {};
                this.dsvReportData = {};
                this.maerskReportData = {};

                try {
                    axios.get("/commercial/export/bl_surrender/view/" + item.id).then((response) => {
                        if (item.type == "MAERSK") {
                            this.maerskReportData = response.data;
                            this.maerskReport = true;
                        }
                        if (item.type == "MAERSK2") {
                            this.maersk2ReportData = response.data;
                            this.maersk2Report = true;
                        }
                        if (item.type == "DSV") {
                            this.dsvReportData = response.data;
                            this.dsvReport = true;
                        }
                        if (item.type == "APM") {
                            this.apmReportData = response.data;
                            this.apmReport = true;
                        }
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            add() {
                this.fields = {
                    invoices: [],
                    date: this.attributes.date,
                    type: "",
                    export_forwarder_id: "",
                };

                this.save_btn_loading = false;
                this.modalType = "Add";
                this.modalTitle = `Add B/L Surrender`;
                this.dialog = true;
            },
            edit(data, k) {
                this.fields = {
                    id: data.id,
                    date: data.date,
                    export_forwarder_id: parseInt(data.forwarded_id),
                    type: data.type,
                    invoices: [],
                };
                this.save_btn_loading = false;
                this.fields.index = k;

                try {
                    axios.get("/commercial/export/bl_surrender/edit/" + data.id).then((response) => {
                        this.fields.invoices = response.data;
                        this.modalType = "Update";
                        this.modalTitle = `Edit B/L Surrender`;
                        this.dialog = true;
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            update() {
                if (this.fields.invoices.length === 0) {
                    $.notify("Please Insert Invoice", "error");
                } else if (this.fields.date === "" || this.fields.date === null) {
                    $.notify("Please select date", "error");
                } else if (this.fields.type === "" || this.fields.type === null) {
                    $.notify("Please Insert Type", "error");
                } else if (this.fields.export_forwarder_id === "" || this.fields.export_forwarder_id === null) {
                    $.notify("Please Insert Export Forwarder", "error");
                } else {
                    this.save_btn_loading = true;
                    try {
                        axios.post("/commercial/export/bl_surrender/update", this.fields).then((response) => {
                            if (response.data.status === true) {
                                this.dialog = false;
                                this.save_btn_loading = false;
                                var k = this.fields.index;
                                this.filteredData[k].code = response.data.value.code;
                                this.filteredData[k].export_forwarder_name = response.data.value.export_forwarder_name;
                                this.filteredData[k].bank_name = response.data.value.bank_name;
                                this.filteredData[k].invoice_no = response.data.value.invoice_no;
                                this.filteredData[k].type = response.data.value.type;
                            }

                            $.notify(response.data.message, response.data.status === true ? "success" : "error");
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }
            },

            save() {
                if (this.fields.invoices.length === 0) {
                    $.notify("Please Insert Invoice", "error");
                } else if (this.fields.date === "" || this.fields.date === null) {
                    $.notify("Please select date", "error");
                } else if (this.fields.type === "" || this.fields.type === null) {
                    $.notify("Please Insert Type", "error");
                } else if (this.fields.export_forwarder_id === "" || this.fields.export_forwarder_id === null) {
                    $.notify("Please Insert Export Forwarder", "error");
                } else {
                    this.save_btn_loading = true;

                    axios.post("/commercial/export/bl_surrender/store", this.fields).then((response) => {
                        this.save_btn_loading = false;
                        if (response.data.status === true) {
                            this.dialog = false;
                            this.save_btn_loading = false;
                            this.filteredData.unshift(response.data.value);
                        }

                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                }
            },
        },
    };
</script>
<style scoped>
    .v-tag-custom-style .vue-tags-input .ti-input {
        width: 102% !important;
        border-radius: 6px !important;
        height: auto !important;
    }
    .sticky-heading {
        position: sticky;
        top: 0;
        background: #fff;
    }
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
    .modal-footer {
        position: fixed;
        bottom: 0;
        right: 0;
        width: 100%;
        background-color: inherit;
        z-index: 1055;
        background: #fff;
    }
    .modal-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom-right-radius: calc(0.3rem - 1px);
        border-bottom-left-radius: calc(0.3rem - 1px);
        z-index: 99999;
    }
</style>
