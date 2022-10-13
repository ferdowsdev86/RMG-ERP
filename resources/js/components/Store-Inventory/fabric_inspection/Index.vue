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
                                        Roll List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="tableData" :options.sync="options" :items-per-page="25" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template #item.clr_id="{ item }">
                                            {{ item.clr_id }}
                                        </template>

                                        <template #item.actions="{ item }">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Initial Stage" @click="billReceiveHistory(item, tableData.indexOf(item))">
                                                <i class="las la-clipboard-list text-yellow f-25"></i>
                                            </a>
                                            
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

    </div>
</template>
<script>
    export default {
        name: "Fabric-Inspection",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                search: "",
                headers: [
                    {
                        text: "SL.",
                        align: "center",
                        sortable: false,
                        value: "index",
                        divider: true,
                    },
                    // {
                    //     text: "Invoice Roll",
                    //     value: "supplier.sup_name",
                    //     align: "center",
                    //     filterable: true,
                    //     divider: true,
                    //     sortable: false
                    // },
                    {
                        text: "Factory Roll",
                        value: "roll_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Color",
                        value: "clr_id",
                        align: "center",
                        filterable: false,
                        divider: true,
                    },

                    {
                        text: "Invoice Yds",
                        value: "inv_yds",
                        align: "center",
                        filterable: true,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "LOT",
                        value: "lot_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Actual Width",
                        value: "act_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Before Wash Length",
                        value: "before_wash_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Before Wash width",
                        value: "before_wash_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Average Length",
                        value: "avg_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Average width",
                        value: "avg_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    
                    {
                        text: "Shrinkage Length",
                        value: "shrinkage_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shrinkage Width",
                        value: "shrinkage_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shrinkage Group",
                        value: "shrinkage_group",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shade",
                        value: "shade",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Actions",
                        value: "actions",
                        align: "center",
                        sortable: false,
                        divider: true,
                    },
                ],
                tableData: [],
            };
        },
        //props: [""],
        created() {
            //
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
            //
        },
        methods: {
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios.get(this.url + "/store_inventory/inspection/fabric-inspection-roll", {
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
    .modal-main-containers{
        height:238px;
        overflow:auto;
    }
</style>
