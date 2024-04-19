<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Fabric Inspection List
                                    <v-spacer></v-spacer>
                                    <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                        label="Search" single-line hide-details></v-text-field>
                                </v-card-title>
                            </div>
                            <div class="panel-body">
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search"
                                    class="elevation-2">
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template v-slot:item.actions="{ item }">
                                        <a data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Fabric Inspection" @click="inspectionAction(item)">
                                            <i class="las la-clipboard-list f-25 btn"
                                                :class="item.inspection_entry_status == '1' ? 'text-green' : 'text-yellow'"></i>
                                        </a>
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>
            </v-app>
        </div>
        <FabricInspectionModal v-if="fabricInspectionModal" :item="fabricInspectionData"
            @hideModal="fabricInspectionModal = false" />
    </div>
</template>

<script>
import FabricInspectionModal from "./FabricInspectionModal";

export default {
    name: "fabric_inspection_List",
    components: {
        FabricInspectionModal,
    },
    data() {
        return {
            fabricInspectionModal: false,
            fabricInspectionData: null,
            search: null,
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Invoice No.",
                    value: "inv_no",
                    align: "center",
                    // width: "20%",
                    divider: true,
                },
                {
                    text: "Challan No.",
                    value: "challan_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Color",
                    value: "ref_clr_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Article",
                    value: "art_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Package Qty",
                    value: "package",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Total Roll",
                    value: "total_roll",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Total Inv Yds",
                    value: "total_inv_yds",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
        };
    },

    props: ["data"],

    mounted() { },
    created() {
        this.tableData = this.data.tableData;
    },
    computed: {
        filteredData() {
            let conditions = [];

            // if (this.filterIlcNbrInput) {
            //     conditions.push(this.filterIlcNbr);
            // }
            // if (this.filterItemNameInput) {
            //     conditions.push(this.filterItemName);
            // }
            // if (this.filterItemCodeInput) {
            //     conditions.push(this.filterItemCode);
            // }
            // if (this.filterDescriptionInput) {
            //     conditions.push(this.filterDescription);
            // }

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
        inspectionAction(item) {
            this.fabricInspectionModal = true;
            this.fabricInspectionData = item;
        },
    },
};
</script>
<style ></style>
