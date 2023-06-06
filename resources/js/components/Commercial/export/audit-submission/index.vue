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
                                        Audit Submission List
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
                                                    <div class="form-group has-float-label">
                                                        <input type="date" id="date" v-model="fields.date" class="form-control" />
                                                        <label for="date">Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-0">
                                                <div class="col-12">
                                                    <div class="panel panel-info">
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="table-responsive" style="height: 250px; padding-bottom: 0px; margin-bottom: 0px;">
                                                                        <table class="table table-sm table-bordered table-hover text-center">
                                                                            <thead>
                                                                                <tr class="sticky-top bg-primary">
                                                                                    <th scope="col" class="bg-primary text-center">SL</th>
                                                                                    <th scope="col" class="bg-primary text-center">FNO</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice No</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice Value</th>
                                                                                    <th scope="col" class="bg-primary text-center">Item</th>
                                                                                    <th scope="col" class="bg-primary text-center">Ship Date</th>
                                                                                    <th scope="col" class="bg-primary text-center">Qty PCS</th>
                                                                                    <th scope="col" class="bg-primary text-center">Freight Taka</th>
                                                                                    <th scope="col" class="bg-primary text-center">Exchange Rate</th>
                                                                                    <th scope="col" class="bg-primary text-center">Freight usd</th>
                                                                                    <th scope="col" class="bg-primary text-center">Freight Rcv Pcs</th>
                                                                                    <th scope="col" class="bg-primary text-center">Freight Rcv Usd</th>
                                                                                    <th scope="col" class="bg-primary text-center">Carrier</th>
                                                                                    <th scope="col" class="bg-primary text-center">Country</th>
                                                                                    <th scope="col" class="bg-primary text-center"><i class="ace-icon fa fa-trash text-white"></i></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="fields.invoices.length > 0">
                                                                                    <tr v-for="(invoice,i) in fields.invoices" :key="i">
                                                                                        <td>{{i+1}}</td>
                                                                                        <td class="text-center">{{invoice.file_no}}</td>
                                                                                        <td class="text-center">{{invoice.invoice_no}}</td>
                                                                                        <td class="text-right">${{invoice.total_invoice_value}}</td>
                                                                                        <td class="text-center">{{invoice.item}}</td>
                                                                                        <td class="text-center">{{invoice.vessel_sail}}</td>
                                                                                        <td class="text-right">{{invoice.total_invoice_qty}}</td>
                                                                                        <td class="text-right">Tk&nbsp;{{invoice.feeder_amount}}</td>
                                                                                        <td class="text-right">{{invoice.feeder_exc_rate}}</td>
                                                                                        <td class="text-right">${{invoice.feeder_dollar_amount}}</td>
                                                                                        <td class="text-right">${{invoice.freight_rcv_usd}}</td>
                                                                                        <td class="text-right">${{invoice.total_freight_rcv }}</td>
                                                                                        <td class="text-center">{{invoice.shipping_company_name}}</td>
                                                                                        <td class="text-center">{{invoice.country_name}}</td>
                                                                                        <td class="text-center">
                                                                                            <button type="button" class="btn btn-danger btn-sm" @click="removeInvoice(i)"><i class="ace-icon fa fa-trash text-white fa-sm"></i></button>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td colspan="3" class="text-right">Total :</td>
                                                                                        <td class="text-right">${{new Intl.NumberFormat('en-IN').format(total_invoice_value)}}</td>
                                                                                        <td colspan="2" class="text-right"></td>
                                                                                        <td class="text-right">{{ this.total_qty_pcs}}</td>
                                                                                        <td class="text-right">Tk&nbsp;{{new Intl.NumberFormat('en-IN').format(total_freight_taka)}}</td>
                                                                                        <td class="text-right"></td>
                                                                                        <td class="text-right">${{new Intl.NumberFormat('en-IN').format(total_freight_usd)}}</td>
                                                                                        <td class="text-right"></td>
                                                                                        <td class="text-right">${{new Intl.NumberFormat('en-IN').format(total_freight_rcv_usd)}}</td>
                                                                                        <td colspan="3"></td>
                                                                                    </tr>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <tr>
                                                                                        <td colspan="15" class="text-center text-danger">No Record Inserted</td>
                                                                                    </tr>
                                                                                </template>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <table class="table table-sm table-bordered table-hover text-center" style="width: 50%;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td colspan="2" scope="col" class="bg-primary text-center">Summary</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text-right">Total Expenses :</td>
                                                                                <td class="text-right">${{new Intl.NumberFormat('en-IN').format(Math.round(fields.total_expenses))}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text-right">Total Freight Receive :</td>
                                                                                <td class="text-right">${{new Intl.NumberFormat('en-IN').format(fields.total_freight_receive)}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 70%;" class="text-right">Over Freight Receive :</td>
                                                                                <td style="width: 30%;" class="text-right">${{new Intl.NumberFormat('en-IN').format(fields.over_freight_receive)}}</td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="text-right">Per Pcs Expenses (Freight) :</td>
                                                                                <td class="text-right">${{this.fields.per_pcs_expenses}}</td>
                                                                            </tr>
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
            <auditSubmissionReport v-if="auditSubmissionReport" :item="auditSubmissionReportData" @hideModal="auditSubmissionReport = false" />
        </div>
    </div>
</template>
<script>
    import auditSubmissionReport from "./auditSubmissionReport.vue";
    export default {
        name: "auditSubmission",
        components: {
            auditSubmissionReport,
        },
        data() {
            return {
                url: window.location.origin,
                auditSubmissionReportData: {},
                auditSubmissionReport: false,
                dialog: false,
                loader: false,
                save_btn_loading: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    total_expenses: 0,
                    total_freight_receive: 0,
                    over_freight_receive: 0,
                    per_pcs_expenses: 0,
                    date: "",
                    invoices: [],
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
                        text: "Total Expenses",
                        value: "total_expenses",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Total Freight Receive",
                        value: "total_freight_receive",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Over Freight Receive",
                        value: "over_freight_receive",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Per Pcs Expenses",
                        value: "per_pcs_expenses",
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
                total_invoice_value: 0,
                total_qty_pcs: 0,
                total_freight_taka: 0,
                total_freight_usd: 0,
                total_freight_rcv_usd: 0,
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.audit_submission;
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
                        .get(`/commercial/export/audit_submission/invoice_list/${search}`)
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
                    this.setCalculationData();
                }
            },
            setCalculationData() {
                this.total_invoice_value = 0;
                this.total_qty_pcs = 0;
                this.total_freight_taka = 0;
                this.total_freight_usd = 0;
                this.total_freight_rcv_usd = 0;

                this.fields.total_expenses = 0;
                this.fields.total_freight_receive = 0;
                this.fields.over_freight_receive = 0;
                this.fields.per_pcs_expenses = 0;

                this.fields.invoices.filter((invoice) => {
                    this.total_invoice_value = !isNaN(invoice.total_invoice_value) && invoice.total_invoice_value != null ? this.total_invoice_value + parseFloat(invoice.total_invoice_value) : this.total_invoice_value;
                    this.total_qty_pcs = !isNaN(invoice.total_invoice_qty) && invoice.total_invoice_qty != null ? this.total_qty_pcs + parseInt(invoice.total_invoice_qty) : this.total_qty_pcs;
                    this.total_freight_taka = !isNaN(invoice.feeder_amount) && invoice.feeder_amount != null ? this.total_freight_taka + parseFloat(invoice.feeder_amount) : this.total_freight_taka;
                    this.total_freight_usd = !isNaN(invoice.feeder_dollar_amount) && invoice.feeder_dollar_amount != null ? this.total_freight_usd + parseFloat(invoice.feeder_dollar_amount) : this.total_freight_usd;
                    this.total_freight_rcv_usd = !isNaN(invoice.total_freight_rcv) && invoice.total_freight_rcv != null ? this.total_freight_rcv_usd + parseFloat(invoice.total_freight_rcv) : this.total_freight_rcv_usd;
                });

                this.total_invoice_value = Math.round(this.total_invoice_value);
                // this.total_qty_pcs = Math.round(this.total_qty_pcs);
                this.total_freight_taka = !isNaN(this.total_freight_taka) ? Math.round(this.total_freight_taka) : 0;
                this.total_freight_usd = !isNaN(this.total_freight_usd) ? Math.round(this.total_freight_usd) : 0;
                this.total_freight_rcv_usd = !isNaN(this.total_freight_rcv_usd) ? Math.round(this.total_freight_rcv_usd) : 0;
                this.total_qty_pcs = !isNaN(this.total_qty_pcs) ? this.total_qty_pcs : 0;

                this.fields.total_expenses = !isNaN(this.total_freight_usd) ? Math.round(this.total_freight_usd) : 0;
                this.fields.total_freight_receive = !isNaN(this.total_freight_rcv_usd) ? Math.round(this.total_freight_rcv_usd) : 0;
                this.fields.over_freight_receive = this.total_freight_rcv_usd - this.total_freight_usd;
                this.fields.per_pcs_expenses = !isNaN(this.total_freight_rcv_usd) && this.total_qty_pcs != 0 ? (this.total_freight_usd / this.total_qty_pcs).toFixed(2) : 0;
                this.fields.per_pcs_expenses = !isNaN(this.fields.per_pcs_expenses) ? this.fields.per_pcs_expenses : 0;
            },
            removeInvoice(i) {
                this.fields.invoices.splice(i, 1);
                this.setCalculationData();
            },
            view(item) {
                this.auditSubmissionReportData = {};

                try {
                    axios.get("/commercial/export/audit_submission/view/" + item.id).then((response) => {
                        this.auditSubmissionReportData = response.data;
                        this.auditSubmissionReport = true;
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            add() {
                this.fields = {
                    invoices: [],
                    date: this.attributes.date,
                    total_expenses: 0,
                    total_freight_receive: 0,
                    over_freight_receive: 0,
                    per_pcs_expenses: 0,
                };

                this.save_btn_loading = false;
                this.modalType = "Add";
                this.modalTitle = `Add Audit Submission`;
                this.dialog = true;
            },
            edit(data, k) {
                this.fields = {
                    id: data.id,
                    date: data.date,
                    total_expenses: parseFloat(data.total_expenses),
                    total_freight_receive: parseFloat(data.total_freight_receive),
                    over_freight_receive: parseFloat(data.over_freight_receive),
                    per_pcs_expenses: parseFloat(data.per_pcs_expenses),
                    invoices: [],
                };
                this.save_btn_loading = false;
                this.fields.index = k;

                try {
                    axios.get("/commercial/export/audit_submission/edit/" + data.id).then((response) => {
                        this.fields.invoices = response.data;
                        this.setCalculationData();
                        this.modalType = "Update";
                        this.modalTitle = `Edit Audit Submission`;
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
                    $.notify("Please select Date", "error");
                } else {
                    this.save_btn_loading = true;
                    try {
                        axios.post("/commercial/export/audit_submission/update", this.fields).then((response) => {
                            if (response.data.status === true) {
                                this.dialog = false;
                                this.save_btn_loading = false;
                                var k = this.fields.index;
                                this.filteredData[k].code = response.data.value.code;
                                this.filteredData[k].total_expenses = response.data.value.total_expenses;
                                this.filteredData[k].over_freight_receive = response.data.value.over_freight_receive;
                                this.filteredData[k].per_pcs_expenses = response.data.value.per_pcs_expenses;
                                this.filteredData[k].invoice_no = response.data.value.invoice_no;
                                this.filteredData[k].total_freight_receive = response.data.value.total_freight_receive;
                                this.filteredData[k].date = response.data.value.date;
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
                    $.notify("Please select Date", "error");
                } else {
                    this.save_btn_loading = true;

                    axios.post("/commercial/export/audit_submission/store", this.fields).then((response) => {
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
    table td {
        white-space: nowrap;
    }
    table td,
    th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 10;
        background: #fff;
    }
</style>
