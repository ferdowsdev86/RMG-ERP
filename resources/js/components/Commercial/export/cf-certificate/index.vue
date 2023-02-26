<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right"></div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        C&F Certificate List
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
                                            <a class="btn btn-xs btn-warning text-white" @click="cfCertificateReport(item)"><i class="ace-icon fa fa-file-text bigger-120"></i></a>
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

            <cfCertificateReport v-if="cfCertificateReportModal" :item="cfCertificateReportData" @hideModal="cfCertificateReportModal = false" />
        </div>
    </div>
</template>
<script>
    import cfCertificateReport from "./cfCertificateReport.vue";
    export default {
        name: "declaration",
        components: {
            cfCertificateReport,
        },
        data() {
            return {
                url: window.location.origin,

                cfCertificateReportData: {},
                cfCertificateReportModal: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    file_id: "",
                },
                fieldsEdit: {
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
            cfCertificateReport(item) {
                this.cfCertificateReportData = {};

                try {
                    axios
                        .get("/commercial/export/cf_certificate/view_data", {
                            params: {
                                cifCptMasterId: item.id,
                            },
                        })
                        .then((response) => {
                            this.cfCertificateReportData = response.data.value;
                            this.cfCertificateReportModal = true;
                            this.viewWeightReportModal = false;
                        });
                } catch (e) {
                    console.log(e);
                }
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
