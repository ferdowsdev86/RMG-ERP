<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addCifCptCertificate"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        CIF/CPT Certificate List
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
                                            <a class="btn btn-xs btn-info text-white" @click="editCifCptCertificate(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-warning text-white" @click="cifCptCertificateReport(item)"><i class="ace-icon fa fa-file-text bigger-120"></i></a>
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
                            <a class="view prev_btn-job" @click="closeModel" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                            <button type="button" class="close" @click="closeModel" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="modal-body" style="padding: 20px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col">
                                            <form enctype="multipart/form-data">
                                                <div class="row ml-3">
                                                    <div class="col-2">
                                                        <div class="form-group has-float-label">
                                                            <v-select
                                                                id="file"
                                                                class="select-data"
                                                                v-model="fields.file_id"
                                                                :options="Object.values(fileList)"
                                                                label="file_no"
                                                                :reduce="
                                                                (file) =>
                                                                file.id
                                                            "
                                                                placeholder="Select File..."
                                                                @input="fileData"
                                                                :disabled="modalType == 'Update' ? true : false"
                                                            ></v-select>
                                                            <label for="file">File</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-2"></div>
                                                    <div class="col-3"></div>
                                                    <div class="col-2 text-center"></div>
                                                    <div class="col-3"></div>
                                                </div>
                                            </form>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="panel panel-info">
                                                        <div class="panel-heading"></div>
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-12 border-info" style="height: 400px;">
                                                                    <div class="d-flex justify-content-between" style="align-items: center; padding-bottom: 5px;"></div>
                                                                    <div class="table-responsive" style="height: 400px;">
                                                                        <table class="table table-sm table-bordered table-hover text-center">
                                                                            <thead>
                                                                                <tr class="sticky-top">
                                                                                    <th scope="col" style="background-color: #e5faff;">Buyer</th>
                                                                                    <th scope="col" style="background-color: #e5faff;">Bank</th>
                                                                                    <th scope="col" style="background-color: #e5faff;">Invoice No</th>
                                                                                    <th scope="col" style="background-color: #e5faff;">Exp No</th>
                                                                                    <th scope="col" style="background-color: #e5faff;">Exp Data</th>
                                                                                    <th scope="col" style="background-color: #e5faff;">Shipping Mode</th>
                                                                                    <th scope="col" style="width: 5% !important; background-color: #e5faff;">
                                                                                        <input v-if="totalData.length != 0" type="checkbox" v-model="invoice_all_check" @change="checkAll()" :id="'checkAll'" />
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr v-if="totalData.length != 0" v-for="( inv, index ) in totalData" :key="index">
                                                                                    <td>{{ inv.b_name }}</td>
                                                                                    <td>{{ inv.negotiating_bank }}</td>
                                                                                    <td>{{ inv.invoice_no}}</td>
                                                                                    <td>{{ inv.exp_no }}</td>
                                                                                    <td>{{ inv.exp_date }}</td>
                                                                                    <td>{{ inv.shipping_mode_name}}</td>
                                                                                    <td>
                                                                                        <input type="checkbox" v-model="select_invoice_data" :id="'inv-'+index" :value="inv" @change="selectedInvoice()" />
                                                                                    </td>
                                                                                </tr>
                                                                                <tr v-if="totalData.length == 0">
                                                                                    <td colspan="8">No Record Found</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <div class="form-group text-center pull-right">
                                                                            <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                                                                <i class="fa fa-floppy-o"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                                                            </button>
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- start add modal -->
            <cifCptCertificateReport v-if="cifCptCertificateReportModal" :item="cifCptCertificateReportData" @hideModal="cifCptCertificateReportModal = false" />
        </div>
    </div>
</template>
<script>
    import cifCptCertificateReport from "./cifCptCertificateReport.vue";
    export default {
        name: "declaration",
        components: {
            cifCptCertificateReport,
        },
        data() {
            return {
                url: window.location.origin,
                invoice_all_check: false,
                select_invoice_data: [],
                cifCptCertificateReportData: {},
                cifCptCertificateReportModal: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    file_id: "",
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
                        text: "File No",
                        value: "file_no",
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
                        value: "invoice",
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
                countryList: [],
                buyerList: [],
                fileList: [],
                totalData: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.cif_cpt;
            this.fileList = this.attributes.files;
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
            cifCptCertificateReport(item) {
                this.cifCptCertificateReportData = {};

                try {
                    axios
                        .get("/commercial/export/cif_cpt_certificate/view_data", {
                            params: {
                                cifCptMasterId: item.id,
                            },
                        })
                        .then((response) => {
                            this.cifCptCertificateReportData = response.data.value;
                            this.cifCptCertificateReportModal = true;
                            this.viewWeightReportModal = false;
                        });
                } catch (e) {
                    console.log(e);
                }
            },
            checkAll() {
                if (this.invoice_all_check) {
                    this.select_invoice_data = [];
                    Object.values(this.totalData).forEach((item) => {
                        item.checked = "1";
                        this.select_invoice_data.push(item);
                    });
                } else {
                    Object.values(this.totalData).forEach((item) => {
                        item.checked = "0";
                    });
                    this.select_invoice_data = [];
                }
            },
            selectedInvoice() {
                if (Object.values(this.totalData).length == Object.values(this.select_invoice_data).length) {
                    this.invoice_all_check = true;
                } else {
                    this.invoice_all_check = false;
                }
            },
            addCifCptCertificate() {
                (this.fields = {
                    file_id: "",
                }),
                    (this.modalType = "Add");
                this.modalTitle = `Add CIF/CPT Certificate`;
                this.dialog = true;
            },

            fileData() {
                this.select_invoice_data = [];
                this.invoice_all_check = false;
                axios
                    .get("/commercial/export/cif_cpt_certificate/get_data", {
                        params: {
                            file: this.fields.file_id,
                            type: "add",
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            console.log(response.data.value);
                            this.totalData = response.data.value;
                            if (response.data.value.length == 0) {
                                $.notify("No Record Find", "error");
                            }
                        } else {
                        }
                    });
            },

            editCifCptCertificate(data, k) {
                this.select_invoice_data = [];
                this.invoice_all_check = false;
                axios
                    .get("/commercial/export/cif_cpt_certificate/get_data", {
                        params: {
                            file: data.file_id,
                            type: "edit",
                            masterId: data.id,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            console.log(response.data.value);
                            this.totalData = response.data.value;
                            if (response.data.value.length == 0) {
                                $.notify("No Record Find", "error");
                            } else {
                                this.fields.id = data.id;
                                this.fields.file_id = data.file_id;
                                this.fields.bank_id = parseInt(data.bank_id);
                                this.fields.code = parseInt(data.code);
                                Object.values(this.totalData).forEach((item) => {
                                    if (item.cif_cpt_master_id != null) {
                                        item.checked = "1";
                                        this.select_invoice_data.push(item);
                                    } else {
                                        item.checked = "0";
                                    }
                                });
                                this.selectedInvoice();
                                this.fields.index = k;
                                this.modalType = "Update";
                                this.modalTitle = `Edit CIF/CPT Certificate`;
                                this.dialog = true;
                            }
                        } else {
                            $.notify("Something Worng", "error");
                        }
                    });
            },

            update() {
                //console.log(this.fieldsEdit);
                this.fields.select_invoice_data = this.select_invoice_data;
                try {
                    axios.patch("/commercial/export/cif_cpt_certificate/" + this.fields.id, this.fields).then((response) => {
                        if (response.data.status === true) {
                            var k = this.fields.index;

                            this.filteredData[k].file_id = response.data.value.file_id;
                            this.filteredData[k].bank_id = response.data.value.bank_id;
                            this.filteredData[k].code = response.data.value.code;
                            this.filteredData[k].invoice = response.data.value.invoice;
                        }
                        this.closeModel();
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            save() {
                axios.post("/commercial/export/cif_cpt_certificate", this.select_invoice_data).then((response) => {
                    if (response.data.status === true) {
                        this.closeModel();
                        this.filteredData.unshift(response.data.value);
                    }

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },
            closeModel() {
                (this.fields = {
                    file_id: "",
                }),
                    (this.totalData = []),
                    (this.select_invoice_data = []);
                this.invoice_all_check = false;
                this.dialog = false;
            },
        },
    };
</script>
<style>
    .v-tag-custom-style .vue-tags-input .ti-input {
        width: 102% !important;
        border-radius: 6px !important;
        height: auto !important;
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
</style>
