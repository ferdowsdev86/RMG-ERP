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
                                        Insurance Submission List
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
                                                            v-model="fields.insurance_company_id"
                                                            :filterable="false"
                                                            :options="insurance_company_data"
                                                            label="company_name"
                                                            :reduce="(insurance_company) => insurance_company.id"
                                                            id="insurance_company"
                                                            placeholder="Search Insurance Company. ... ..."
                                                        >
                                                            <template slot="no-options">
                                                                Type to search Insurance Company. ...
                                                            </template>
                                                        </v-select>
                                                        <label for="insurance_company">Insurance Company</label>
                                                    </div>
                                                </div>

                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label">
                                                        <v-select
                                                            v-model="invoice_id"
                                                            :filterable="false"
                                                            @input="setInvoiceData"
                                                            :options="invoices"
                                                            label="marine_cover_no"
                                                            :reduce="(invoice) => invoice.id"
                                                            @search="onSearch"
                                                            id="Marine_id"
                                                            placeholder="Search Marine No. ... ..."
                                                        >
                                                            <template slot="no-options">
                                                                Type to search Marine No. ...
                                                            </template>
                                                        </v-select>
                                                        <label for="Marine_no">Marine No</label>
                                                    </div>
                                                </div>
                                                <div class="col-3 pb-0"></div>

                                                <div class="col-3 pb-0"></div>
                                            </div>
                                            <div class="row mt-0">
                                                <div class="col-12">
                                                    <div class="panel panel-info">
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="table-responsive" style="padding-bottom: 0px; margin-bottom: 0px;">
                                                                        <table class="table table-sm table-bordered table-hover text-center">
                                                                            <thead>
                                                                                <tr class="sticky-top bg-primary">
                                                                                    <th scope="col" class="bg-primary text-center">SL</th>
                                                                                    <th scope="col" class="bg-primary text-center">MC -ADN.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice Value</th>
                                                                                    <th scope="col" class="bg-primary text-center">Premium(BDT)</th>
                                                                                    <th scope="col" class="bg-primary text-center">COVER NO DT.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Receipt no.</th>
                                                                                    <th scope="col" class="bg-primary text-center"></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="fields.invoices.length > 0">
                                                                                    <tr v-for="(invoice,i) in fields.invoices" :key="i">
                                                                                        <td>{{i+1}}</td>
                                                                                        <td class="text-center">{{invoice.marine_cover_no}}</td>
                                                                                        <td class="text-right">$&nbsp;{{new Intl.NumberFormat('en-IN').format(invoice.total_amend_amount)}}</td>
                                                                                        <td class="text-right">
                                                                                            <input
                                                                                                type="number"
                                                                                                class="form-control"
                                                                                                @input="setCalculationData"
                                                                                                v-model="invoice.insurance_value"
                                                                                                :id="'premium-amount-'+i"
                                                                                                style="margin: 0 auto;"
                                                                                                min="0"
                                                                                            />
                                                                                        </td>
                                                                                        <td class="text-center">{{invoice.marine_cover_date}}</td>
                                                                                        <td class="text-center"><input type="text" class="form-control" v-model="invoice.receipt_no" :id="'receipt-no-'+i" style="margin: 0 auto;" /></td>
                                                                                        <td class="text-center">
                                                                                            <button type="button" class="btn btn-danger btn-sm" @click="removeInvoice(i)"><i class="ace-icon fa fa-trash text-white fa-sm"></i></button>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td></td>
                                                                                        <td class="text-center"></td>
                                                                                        <td class="text-right">$&nbsp;{{new Intl.NumberFormat('en-IN').format(total_invoice_value)}}</td>
                                                                                        <td class="text-right">TK&nbsp;{{new Intl.NumberFormat('en-IN').format(total_premium_amount)}}</td>
                                                                                        <td class="text-center"></td>
                                                                                        <td class="text-center"></td>
                                                                                        <td class="text-center"></td>
                                                                                    </tr>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <tr>
                                                                                        <td colspan="7" class="text-center text-danger">No Record Inserted</td>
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
            <InsuranceSubmissionReport v-if="insuranceSubmissionReport" :item="insuranceSubmissionReportData" @hideModal="insuranceSubmissionReport = false" />
        </div>
    </div>
</template>
<script>
    import InsuranceSubmissionReport from "./InsuranceSubmissionReport.vue";
    export default {
        name: "insuranceSubmission",
        components: {
            InsuranceSubmissionReport,
        },
        data() {
            return {
                url: window.location.origin,
                insuranceSubmissionReportData: {},
                insuranceSubmissionReport: false,
                dialog: false,
                loader: false,
                save_btn_loading: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    total_invoice_value: 0,
                    total_premium_amount: 0,
                    date: "",
                    invoices: [],
                    insurance_company_id: "",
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
                        text: "Date",
                        value: "date",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Invoice Value ",
                        value: "total_invoice_value",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Premium Amount",
                        value: "total_premium_amount",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Marine Cover No",
                        value: "marine_cover_no",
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
                total_premium_amount: 0,
                insurance_company_data: [],
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.insurance_submission;
            this.fields.date = this.attributes.date;
            this.insurance_company_data = this.attributes.insurance_company_name;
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
                let insurance_company_id = this.fields.insurance_company_id;
                if (search.length) {
                    loading(true);
                    axios
                        .get(this.url + "/commercial/import/insurance_submission/invoice_list", {
                            params: {
                                search_text: search,
                                insurance_company_id: insurance_company_id,
                            },
                        })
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
                    const found = this.fields.invoices.some((inv) => inv.id === this.invoice_id);
                    if (found) {
                        $.notify("This invoices is already enlisted", "error");
                    }
                    if (!found) {
                        this.fields.invoices.push(invoice);
                    }

                    this.invoice_id = "";
                    this.setCalculationData();
                }
            },
            setCalculationData() {
                this.total_invoice_value = 0;
                this.total_premium_amount = 0;
                this.fields.total_invoice_value = 0;
                this.fields.total_premium_amount = 0;

                this.fields.invoices.filter((invoice) => {
                    this.total_invoice_value = !isNaN(invoice.total_amend_amount) && invoice.total_amend_amount != null ? this.total_invoice_value + parseFloat(invoice.total_amend_amount) : this.total_invoice_value;
                    this.total_premium_amount = !isNaN(invoice.insurance_value) && invoice.insurance_value != null ? this.total_premium_amount + parseFloat(invoice.insurance_value) : this.total_premium_amount;
                });

                this.fields.total_invoice_value = this.total_invoice_value;
                this.fields.total_premium_amount = this.total_premium_amount;
            },
            removeInvoice(i) {
                this.fields.invoices.splice(i, 1);
                this.setCalculationData();
            },
            view(item) {
                this.insuranceSubmissionReportData = {};

                try {
                    axios.get("/commercial/import/insurance_submission/view/" + item.id).then((response) => {
                        this.insuranceSubmissionReportData = response.data;
                        this.insuranceSubmissionReport = true;
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            add() {
                this.fields = {
                    invoices: [],
                    date: this.attributes.date,
                    total_invoice_value: 0,
                    total_premium_amount: 0,
                };

                this.save_btn_loading = false;
                this.modalType = "Add";
                this.modalTitle = `Add Insurance Submission`;
                this.dialog = true;
            },
            edit(data, k) {
                this.fields = {
                    id: data.id,
                    date: data.date,
                    total_invoice_value: parseFloat(data.total_invoice_value),
                    total_premium_amount: parseFloat(data.total_premium_amount),
                    invoices: [],
                };
                this.save_btn_loading = false;
                this.fields.index = k;

                try {
                    axios.get("/commercial/import/insurance_submission/edit/" + data.id).then((response) => {
                        this.fields.invoices = response.data;
                        this.setCalculationData();
                        this.modalType = "Update";
                        this.modalTitle = `Edit Insurance Submission`;
                        this.dialog = true;
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            update() {
                if (!this.fields.invoices.length === 0) {
                    $.notify("Please Insert Invoice", "error");
                } else if (this.fields.date === "" || this.fields.date === null) {
                    $.notify("Please select date", "error");
                } else {
                    this.save_btn_loading = true;
                    try {
                        axios.post("/commercial/import/insurance_submission/update", this.fields).then((response) => {
                            if (response.data.status === true) {
                                this.dialog = false;
                                this.save_btn_loading = false;
                                var k = this.fields.index;
                                this.filteredData[k].code = response.data.value.code;
                                this.filteredData[k].total_invoice_value = response.data.value.total_invoice_value;
                                this.filteredData[k].total_premium_amount = response.data.value.total_premium_amount;
                                this.filteredData[k].invoice_no = response.data.value.invoice_no;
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
                if (!this.fields.invoices.length === 0) {
                    $.notify("Please Insert Invoice", "error");
                } else if (this.fields.date === "" || this.fields.date === null) {
                    $.notify("Please select date", "error");
                } else {
                    this.save_btn_loading = true;

                    axios.post("/commercial/import/insurance_submission/store", this.fields).then((response) => {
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
