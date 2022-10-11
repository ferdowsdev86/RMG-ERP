<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Four Point Inspection List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            class="search-modify"
                                            v-model="search"
                                            append-icon="mdi-magnify"
                                            label="Search"
                                            single-line
                                            hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :options.sync="options"
                                        :items-per-page="10"
                                        :search="search"
                                        :server-items-length="totalDesserts"
                                        :loading="loading"
                                        class="elevation-2"
                                    >
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template
                                            #item.inspection_result="{ item }"
                                        >
                                            <span
                                                class="bg-success p-2 text-white"
                                                v-if="parseInt(item.inspection_result) == 1">
                                                Pass
                                            </span>
                                            <span
                                                class="bg-danger p-2 text-white"
                                                v-if="parseInt(item.inspection_result) == 2">
                                                Fail
                                            </span>
                                            <span class="p-2" v-else></span>
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-primary text-white"
                                                @click="showRollList(item,tableData.indexOf(item))" title="Show ROll List"><i class="fa fa-eye"></i></a>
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
        </div>

        <!-- Start :: Roll List Modal -->
         <div id="right_modal_item" v-if="rollListModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="rollListModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalType }} Skill Matrix</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="rollListModal = false"><i class="las la-times"></i> Close</button>
                                <!-- <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }} -->
                            </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Roll List Modal -->
    </div>
</template>
<script>
export default {
    name: "FourPointInspectionList",
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            options: {},
            // filterNameInput: "",
            // filterPhoneInput: "",
            // filterShortCodeInput: "",
            // filterEmailInput: "",
            // filterTypeInput: "",
            // bankModal: false,
            // tags: [],
            rollListModal: false,
            inspection_master:{
                challan_no:'',
                invoice_no:'',
                buyer:'',
                style:'',
                supplier:'',

            },
            fields: {
                receive_qty: 0,
                previously_receive_qty: 0,
                total_received_qty: 0,
                package: 0,
                challan_no: "",
                receive_date: null,
                button_disable: false,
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
                    text: "Challan No",
                    value: "challan_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Invoice No",
                    value: "inv_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_shortname",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Style",
                    value: "stl_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "center",
                    // width: "60px",
                    filterable: false,
                    divider: true,
                },
                {
                    text: "Rolls Qty",
                    value: "total_receive_qty",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Qty",
                    value: "qty",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Total Avg Point",
                    value: "total_avg_point",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Result",
                    value: "inspection_result",
                    align: "center",
                    // width: "105px",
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
    created() {
        this.tableData = this.data;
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
            // let conditions = [];

            // if (this.filterNameInput) {
            //     conditions.push(this.filterName);
            // }
            // if (this.filterPhoneInput) {
            //     conditions.push(this.filterPhone);
            // }
            // if (this.filterShortCodeInput) {
            //     conditions.push(this.filterShortCode);
            // }
            // if (this.filterEmailInput) {
            //     conditions.push(this.filterEmail);
            // }
            // if (this.filterTypeInput) {
            //     conditions.push(this.filterType);
            // }
            // if (conditions.length > 0) {
            //     return this.tableData.filter((data) => {
            //         return conditions.every((condition) => {
            //             return condition(data);
            //         });
            //     });
            // }
            return this.tableData;
        },
    },
    methods: {
        getDataLoad() {
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options;
            axios
                .get(this.url + "/store_inventory/inspection/four-point-inspection-table-data", {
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
        // filterName(item) {
        //     return item.bank_name
        //         ?.toLowerCase()
        //         .includes(this.filterNameInput.toLowerCase());
        // },
        // filterShortCode(item) {
        //     return item.short_code
        //         ?.toLowerCase()
        //         .includes(this.filterShortCodeInput.toLowerCase());
        // },
        // filterType(item) {
        //     return item.type
        //         ?.toLowerCase()
        //         .includes(this.filterTypeInput.toLowerCase());
        // },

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
