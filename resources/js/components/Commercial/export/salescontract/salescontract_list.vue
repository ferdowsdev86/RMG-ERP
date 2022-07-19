<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <v-row>
                            <v-col>
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Sales Contract List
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
                                        :items-per-page="5"
                                        :search="search"
                                        class="elevation-2"
                                    >
                                        <template
                                            v-slot:header.lc_contract_no="{
                                                header,
                                            }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterLcContractNo
                                                                    ? '#089bab'
                                                                    : ''
                                                            "
                                                        >
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div
                                                    style="
                                                        background-color: white;
                                                        width: 280px;
                                                    "
                                                >
                                                    <v-text-field
                                                        v-model="
                                                            filterLcContractNo
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterLcContractNo =
                                                                ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template
                                            v-slot:header.b_name="{ header }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterBuyer
                                                                    ? '#089bab'
                                                                    : ''
                                                            "
                                                        >
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div
                                                    style="
                                                        background-color: white;
                                                        width: 200px;
                                                    "
                                                >
                                                    <v-text-field
                                                        v-model="filterBuyer"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterBuyer = ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                        <a
                                                :href="
                                                    '/commercial/export/sales_contract/sales_contract_view/' +
                                                    item.id
                                                "
                                                type="button"
                                                class="btn btn-xs btn-warning text-white article-update"
                                                ><i
                                                    class="ace-icon fa fa-eye bigger-120"
                                                ></i
                                            ></a>
                                            <a
                                                :href="
                                                    '/commercial/export/sales_contract/sales_contract_edit/' +
                                                    item.id
                                                "
                                                type="button"
                                                class="btn btn-xs btn-primary text-white article-update"
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a>
                                            <a
                                                :href="
                                                    item.file_exists
                                                        ? '/commercial/export/sales_contract/sales_contract_download/' +
                                                          item.id
                                                        : '#'
                                                "
                                                type="button"
                                                class="btn btn-xs text-white article-update"
                                                :class="
                                                    item.file_exists
                                                        ? 'btn-success'
                                                        : 'btn-secondary'
                                                "
                                                ><i
                                                    class="ace-icon fa fa-download bigger-120"
                                                ></i
                                            ></a>
                                        </template>
                                    </v-data-table>
                                </div>
                            </v-col>
                        </v-row>
                    </v-main>
                </v-app>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "SalesContract",
    data() {
        return {
            filterLcContractNo: "",
            filterBuyer: "",
            dialogDelete: false,
            dialog: false,
            fields: {
                name: "",
                symbol: "",
            },
            fieldsEdit: {
                name: "",
                symbol: "",
                id: "",
            },
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",

                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Export LC / Contract No",
                    value: "lc_contract_no",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "hr_unit_name",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contract No By",
                    value: "contract_no_by",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contract Qty",
                    value: "contract_qty",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Elc Date",
                    value: "elc_date",
                    align: "center",
                    width: "110px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "LC Type",
                    value: "lc_contract_type",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    align: "center",
                    width: "130px",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
        };
    },

    props: ["dbdata"],

    mounted() {
        // console.log('hi');
    },
    created() {
        this.tableData = this.dbdata;
        // console.log(this.tableData);
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLcContractNo) {
                conditions.push(this.filterLcContractNoData);
            }
            if (this.filterBuyer) {
                conditions.push(this.filterBuyerData);
            }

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
        filterLcContractNoData(item) {
            return item.lc_contract_no
                .toLowerCase()
                .includes(this.filterLcContractNo.toLowerCase());
        },
        filterBuyerData(item) {
            return item.b_name
                .toLowerCase()
                .includes(this.filterBuyer.toLowerCase());
        },
    },
};
</script>
