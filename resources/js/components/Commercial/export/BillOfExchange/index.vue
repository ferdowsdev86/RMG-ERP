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
                                        Bill of Exchange List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <!-- <th>Serial</th> -->
                                                <th>Date</th>
                                                <th>Code</th>
                                                <th>File</th>
                                                <th>Buyer Bank</th>
                                                <th>Lean Bank</th>
                                                <th class="text-right">Total Value</th>
                                                <th>Invoices</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="tableData.length > 0">
                                                <template v-for="(item, k) in tableData">
                                                    <tr :key="k">
                                                        <!-- <td class="text-right">{{ k+1 }}</td> -->
                                                        <td>{{ item.date }}</td>
                                                        <td>{{ item.code }}</td>
                                                        <td>{{ item.file }}</td>
                                                        <td>{{ item.buyer_bank }}</td>
                                                        <td>{{ item.lean_bank }}</td>
                                                        <td class="text-right">{{ currencyAsUsd(item.total_value) }}</td>
                                                        <td>{{ item.invoices }}</td>
                                                        <td>
                                                            <a class="btn btn-xs btn-info text-white" @click="edit(item, k)"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                            <a class="btn btn-xs btn-warning text-white" @click="view(item)"><i class="ace-icon fa fa-file-text bigger-120"></i></a>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td colspan="8" class="text-center">No Data Found!</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                    <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="doSearch"/>
                                    <!-- <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2 table table-bordered masterTable">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="edit(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-warning text-white" @click="view(item)"><i class="ace-icon fa fa-file-text bigger-120"></i></a>
                                        </template>
                                    </v-data-table> -->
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
                                                    <div class="form-group has-float-label has-required">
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
                                                    <div class="form-group has-float-label has-required">
                                                        <input type="date" v-model="fields.exchange_date"
                                                            class="form-control" id="date" required>
                                                        <label for="date">Date</label>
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
                                                                                    <th scope="col" class="bg-primary text-center">File No.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice No</th>
                                                                                    <th scope="col" class="bg-primary text-center">Buyer</th>
                                                                                    <th scope="col" class="bg-primary text-center">Lean Bank</th>
                                                                                    <th scope="col" class="bg-primary text-center">Buyer Bank</th>
                                                                                    <th scope="col" class="bg-primary text-center">LC. No.</th>
                                                                                    <th scope="col" class="bg-primary text-center">LC. Data</th>
                                                                                    <th scope="col" class="bg-primary text-center">Country</th>
                                                                                    <th scope="col" class="bg-primary text-center">Value</th>

                                                                                    <th scope="col" class="bg-primary text-center"><i class="ace-icon fa fa-trash text-white"></i></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="fields.invoices.length > 0">
                                                                                    <tr v-for="(invoice,i) in fields.invoices" :key="i">
                                                                                        <td class="text-center">{{ invoice.file_no }}</td>
                                                                                        <td class="text-center">{{ invoice.invoice_no }}</td>
                                                                                        <td class="text-center">{{ invoice.b_name }}</td>
                                                                                        <td>{{ invoice.lean_bank }}</td>
                                                                                        <td class="text-center">{{ invoice.buyer_bank }}</td>
                                                                                        <td class="text-center">{{ invoice.elc_no }}</td>
                                                                                        <td class="text-center">{{ invoice.elc_date }}</td>
                                                                                        <td class="text-center">{{ invoice.country }}</td>
                                                                                        <td class="text-right">{{ currencyAsUsd(invoice.total_invoice_value) }}</td>
                                                                                        <td class="text-center">
                                                                                            <button type="button" class="btn btn-danger btn-sm" @click="removeInvoice(i)"><i class="ace-icon fa fa-trash text-white"></i></button>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td colspan="8">&nbsp;</td>
                                                                                        <td class="text-right">{{ currencyAsUsd(fields.invoices.reduce((accumulator, currentValue) => { return accumulator + parseFloat(currentValue.total_invoice_value); }, 0)) }}</td>
                                                                                        <td>&nbsp;</td>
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

        </div>
        <BillOfExchange v-if="billOfExchangeView" :item="billOfExchangeViewData" @hideModal="billOfExchangeView = false" />
    </div>
</template>
<script>
    import BillOfExchange from "./BillOfExchangeView.vue";
    import Pagination from 'vue-pagination-2';
    export default {
        name: "declaration",
        components: {
            BillOfExchange,
            Pagination
        },
        data() {
            return {
                url: window.location.origin,
                billOfExchangeViewData: {},
                billOfExchangeView: false,
                dialog: false,
                loader: false,
                save_btn_loading: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    invoices: [],
                    exchange_date: "",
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
                        text: "Date",
                        value: "date",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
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
                        text: "File",
                        value: "file",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Buyer Bank",
                        value: "buyer_bank",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Lean Bank",
                        value: "lean_bank",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Invoices",
                        value: "invoices",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Total Value",
                        value: "total_value",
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
                doc_headings: [],
                page: 1,
                links: {},
                meta: {
                    per_page: 10,
                    total: 0,
                },
            };
        },
        props: ["attributes"],
        created() {
            this.doSearch();
        },
        watch: {
            search(prevVal, newVal) {
                this.doSearch();
            }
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
            doSearch() { // initial fetch/ search/ pagination
                axios.get('/commercial/export/bill_of_exchanges/search', {
                    params: {
                        page: this.page,
                        search: this.search
                    }
                })
                        .then(response => {
                            this.tableData = response.data.data
                            this.links = response.data.links;
                            this.meta = response.data.meta;
                        })
                        .catch(error => {
                            console.log(error)
                        });
            },
            currencyAsUsd(number) {
                return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', currencySign: 'accounting' }).format(number);
            },
            onSearch(search, loading) { // search for export master data on insert or edit form
                this.invoices = [];
                if (search && search.length) {
                    loading(true);
                    axios
                        .get(`/commercial/export/bill_of_exchanges/invoice_list/${search}`)
                        .then((response) => {
                            this.invoices = response.data;
                        })
                        .catch((error) => {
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
                this.billOfExchangeViewData = {};

                try {
                    axios.get("/commercial/export/bill_of_exchanges/view/" + item.id).then((response) => {
                        // console.log(response);
                        this.billOfExchangeViewData = response.data;
                        this.billOfExchangeView = true;
                        // console.log(this.billOfExchangeViewData)
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            add() {
                this.fields = {
                    invoices: [],
                };
                this.save_btn_loading = false;
                this.modalType = "Add";
                this.modalTitle = `Add Bill of Exchange`;
                this.dialog = true;
            },
            edit(data, k) {
                // console.log(k)
                this.fields = {
                    id: data.id,
                    invoices: [],
                };
                this.save_btn_loading = false;
                this.fields.index = k;

                try {
                    axios.get("/commercial/export/bill_of_exchanges/edit/" + data.id).then((response) => {
                        this.fields.invoices = response.data;
                        this.fields.exchange_date = response.data[0].date;
                        this.modalType = "Update";
                        this.modalTitle = `Edit Bill of Exchange`;
                        this.dialog = true;
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            update() {
                if (this.fields.invoices.length === 0) {
                    $.notify("Please Insert Invoice", "error");
                } else if (this.fields.exchange_date == "") {
                    $.notify("Please specify date", "error");
                }  else {
                    this.save_btn_loading = true;

                    try {
                        axios.post("/commercial/export/bill_of_exchanges/update", this.fields).then((response) => {
                            if (response.data.status === true) {
                                this.dialog = false;
                                this.save_btn_loading = false;
                                var k = this.fields.index;

                                this.doSearch();
                            }

                            $.notify(response.data.message, response.data.status === true ? "success" : "error");
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }
            },

            save() { // called when insert
                if (this.fields.invoices.length === 0) {
                    $.notify("Please Insert Invoice", "error");
                } else if (this.fields.exchange_date == "") {
                    $.notify("Please specify date", "error");
                } else {
                    this.save_btn_loading = true;

                    axios.post("/commercial/export/bill_of_exchanges/store", this.fields)
                    .then((response) => {
                        this.save_btn_loading = false;
                        if (response.data.status === true) {
                            this.dialog = false;
                            this.save_btn_loading = false;
                            this.doSearch();
                            // this.filteredData.unshift(response.data.value);
                        }

                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    })
                    .catch((error) => {
                        if (error && error.response && error.response.status == 500) {
                            this.save_btn_loading = false;
                            $.notify(error.response.data.message, 'error');
                        }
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
