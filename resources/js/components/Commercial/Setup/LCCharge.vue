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
                                        LC Charge List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editLCCharge(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                        </template>
                                        <template v-slot:item.status="{ item }">
                                            <i v-if="item.status=='A'" class="fa fa-check-circle-o text-success" style="font-size: 25px;" aria-hidden="true"></i>
                                            <i v-if="item.status=='D'" class="fa fa-times-circle text-danger" style="font-size: 25px;" aria-hidden="true"></i>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                    <!-- Start :: Update Modal -->
                    <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                        <div role="document" class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title text-primary">LC Charge</h4>
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false">
                                        <i class="fa fa-window-close text-white"></i>
                                    </a>
                                </div>
                                <form id="sampleModal">
                                    <div class="modal-body" style="padding: 0px 15px;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="lc_open_charge" v-model="fields.lc_open_charge" placeholder="LC Open Charge" autocomplete="off" />
                                                        <label for="lc_open_charge">LC Open Charge</label>
                                                        <small v-if="errors.lc_open_charge" class="text-danger">{{ errors.lc_open_charge[0] }}</small>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="stamp_charge" v-model="fields.stamp_charge" placeholder="Stamp Charge" autocomplete="off" />
                                                        <label for="stamp_charge">Stamp Charge</label>
                                                        <small v-if="errors.stamp_charge" class="text-danger">{{ errors.stamp_charge[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="credit_report_charge" v-model="fields.credit_report_charge" placeholder="Credit Report Charge" autocomplete="off" />
                                                        <label for="credit_report_charge">Credit Report Charge</label>
                                                        <small v-if="errors.credit_report_charge" class="text-danger">{{ errors.credit_report_charge[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="vat_on_credit_report_charge" v-model="fields.vat_on_credit_report_charge" placeholder="Vat on Credit Report Charge" autocomplete="off" />
                                                        <label for="vat_on_credit_report_charge">Vat on Credit Report Charge</label>
                                                        <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="dc_amendment_charge" v-model="fields.dc_amendment_charge" placeholder="DC Amendment Charge" autocomplete="off" />
                                                        <label for="dc_amendment_charge">DC Amendment Charge</label>
                                                        <small v-if="errors.dc_amendment_charge" class="text-danger">{{ errors.dc_amendment_charge[0] }}</small>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="lc_clause_charge" v-model="fields.lc_clause_charge" placeholder="LC Clause Charge" autocomplete="off" />
                                                        <label for="lc_clause_charge">LC Clause Charge</label>
                                                        <small v-if="errors.lc_clause_charge" class="text-danger">{{ errors.lc_clause_charge[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="minimum_charge" v-model="fields.minimum_charge" placeholder="Minimum Charge" autocomplete="off" />
                                                        <label for="minimum_charge">Minimum Charge</label>
                                                        <small v-if="errors.minimum_charge" class="text-danger">{{ errors.minimum_charge[0] }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="update()">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End :: Update Modal -->
                </v-app>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        name: "lc_charge",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                dialogDelete: false,
                dialog: false,
                dialogEdit: false,
                modalType: "Add",
                modalTitle: "",
                message: "",
                fields: {
                    lc_open_charge: "",
                    stamp_charge: "",
                    credit_report_charge: "",
                    vat_on_credit_report_charge: "",
                    dc_amendment_charge: "",
                    minimum_charge: "",
                    lc_clause_charge: "",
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
                        text: "Open Charge",
                        value: "lc_open_charge",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Stamp Charge",
                        value: "stamp_charge",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Credit Report Charge",
                        value: "credit_report_charge",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Vat on Credit Report Charge",
                        value: "vat_on_credit_report_charge",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "LC Clause Charge",
                        value: "lc_clause_charge",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "DC Amendment Charge",
                        value: "dc_amendment_charge",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Minimum Charge",
                        value: "minimum_charge",
                        align: "center",
                        //   width: "25%",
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
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.lc_charge;
        },
        watch: {
            options: {
                handler() {
                    this.getDataLoad();
                },
                deep: true,
            },
            search() {
                this.getDataLoad();
            },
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
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios
                    .get(this.url + "/commercial/setup/lc_charge_list", {
                        params: {
                            search: self.search,
                            columns: self.headers,
                            sortBy: sortBy[0],
                            sortDesc: sortDesc[0],
                            page: page,
                            itemsPerPage: itemsPerPage,
                        },
                    })
                    .then((response) => {
                        // console.log(response.data);
                        self.tableData = response.data.data;
                        self.totalDesserts = response.data.total;
                        self.loading = false;
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            editLCCharge(data, k) {
                this.fields.id = data.id;
                this.fields.lc_open_charge = data.lc_open_charge;
                this.fields.stamp_charge = data.stamp_charge;
                this.fields.credit_report_charge = data.credit_report_charge;
                this.fields.vat_on_credit_report_charge = data.vat_on_credit_report_charge;
                this.fields.dc_amendment_charge = data.dc_amendment_charge;
                this.fields.minimum_charge = data.minimum_charge;
                this.fields.lc_clause_charge = data.lc_clause_charge;
                this.fields.index = k;
                this.dialog = true;
            },
            update() {
                try {
                    axios.patch("/commercial/setup/lc_charge/" + this.fields.id, this.fields).then((response) => {
                        var k = this.fields.index;
                        if (response.data.status === true) {
                            console.log(response.data);
                            this.filteredData[k].lc_open_charge = response.data.value.lc_open_charge;
                            this.filteredData[k].stamp_charge = response.data.value.stamp_charge;
                            this.filteredData[k].credit_report_charge = response.data.value.credit_report_charge;
                            this.filteredData[k].vat_on_credit_report_charge = response.data.value.vat_on_credit_report_charge;
                            this.filteredData[k].dc_amendment_charge = response.data.value.dc_amendment_charge;
                            this.filteredData[k].minimum_charge = response.data.value.minimum_charge;
                            this.filteredData[k].lc_clause_charge = response.data.value.lc_clause_charge;

                            this.fields = {
                                lc_open_charge: "",
                                stamp_charge: "",
                                credit_report_charge: "",
                                vat_on_credit_report_charge: "",
                                dc_amendment_charge: "",
                                minimum_charge: "",
                                lc_clause_charge: "",
                            };
                            this.dialog = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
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
