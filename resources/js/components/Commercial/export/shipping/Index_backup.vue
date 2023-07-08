<template>
    <div class="panel panel-info">
        <div class="row">
            <div class="col-md-12">
                <!-- <div class="panel panel-info"> -->
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Shipping Info List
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
                                        :items-per-page="15"
                                        :search="search"
                                        class="elevation-2 table table-bordered masterTable"
                                    >
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }"
                                            ><div class="btn-group">
                                                <a
                                                    type="button"
                                                    class="action-btn dropdown-toggle"
                                                    data-toggle="dropdown"
                                                    aria-haspopup="true"
                                                    aria-expanded="false"
                                                    title="Action"
                                                >
                                                    <i
                                                        class="las la-cog action-icon-group"
                                                    ></i>
                                                </a>
                                                <div class="dropdown-menu">
                                                    <a
                                                        @click="view(item.id)"
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="ace-icon fa fa-eye bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >View</span
                                                        >
                                                    </a>
                                                    <a
                                                        @click="edit(item.id)"
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="text-warning fa fa-pencil bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Edit</span
                                                        >
                                                    </a>

                                                    <!-- <a
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Bill Of Draft"
                                                        @click="
                                                            billOfDraftReport(
                                                                item,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "
                                                        ><i
                                                            class="text-warning fa fa-file bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Bill Of Draft</span
                                                        >
                                                    </a> -->
                                                </div>
                                            </div>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                    <UpdateModal
                        v-if="viewModalUpdate"
                        :data="shippingInfoData"
                        @hideModal="viewModalUpdate = false"
                    />
                    <ViewModal
                        v-if="viewModal"
                        :data="shippingInfoData"
                        @hideModalview="viewModal = false"
                    />
                    <BillOfDraftModal
                        v-if="BillOfDraftModal"
                        :item="billOfDraftData"
                        @hideModal="BillOfDraftModal = false"
                    />
                </v-app>
                <!-- </div> -->
            </div>
        </div>
        <!-- /.page-content -->
    </div>
</template>

<script>
import UpdateModal from "./ShippingInfoEntryOrUpdateModal";
import BillOfDraftModal from "./BIllOfDraftModal";
import ViewModal from "./ShippingInfoEntryOrViewModal";
export default {
    name: "Shipping_List",
    components: {
        UpdateModal,
        BillOfDraftModal,
        ViewModal,
    },
    data() {
        return {
            viewModalUpdate: false,
            viewModal: false,
            shippingInfoData: {},
            BillOfDraftModal: false,
            billOfDraftData: [],
            tableData: [],
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7%",
                    divider: true,
                    class: "custom-header font12",
                },
                {
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Invoice No.",
                    value: "invoice_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Invoice Date",
                    value: "invoice_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Exp. No.",
                    value: "exp_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Exp. Date",
                    value: "exp_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "ELC No.",
                    value: "elc_no",
                    align: "left",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "ELC Date",
                    value: "elc_date",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "ELC Bank",
                    value: "bank_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class: "font12",
                },
                {
                    text: "Country",
                    value: "cnt_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class: "font12",
                },
                {
                    text: "BL date",
                    value: "bl_date",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class: "font12",
                },
                {
                    text: "Value",
                    value: "total_invoice_value",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class: "font12",
                },
                {
                    text: "Shipping Bill NO",
                    value: "shipping_bill_no",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class: "font12",
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "20%",
                    align: "center",
                    sortable: false,
                    divider: true,
                    class: "hidden-print font12",
                },
            ],
        };
    },
    props: ["attributes"],

    created() {
        this.tableData = this.attributes.export;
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
        billOfDraftReport(data, k) {
            try {
                this.BillOfDraftModal = true;

                var export_master_id = data.id;

                axios
                    .get(
                        "/commercial/export/export-document/bill-of-lading/" +
                            export_master_id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.billOfDraftData = response.data.export;
                            console.log(this.billOfDraftData);
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        edit(id) {
            let self = this;
            this.shippingInfoData = [];
            try {
                axios
                    .get("/commercial/export/shipping_info/" + id + "/edit")
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.shippingInfoData = response.data;
                            this.shippingInfoData.permission = this.attributes.permission;
                            self.viewModalUpdate = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        view(id) {
            let self = this;
            this.shippingInfoData = [];
            try {
                axios
                    .get("/commercial/export/shipping_info/" + id + "/view")
                    .then((response) => {

                        if (response.data.type === "success") {
                            this.shippingInfoData = response.data;
                            self.viewModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>

<style scoped>
.report-header {
    display: none;
}
.wd100 {
    width: 100px !important;
}
.form-control {
    height: 35px !important;
}
.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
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
}
#amendment_section td {
    vertical-align: middle !important;
}
#amendment_section th,
#charge_section td {
    vertical-align: baseline !important;
}
.cancel_section {
    border: 1px solid #eee;
}
.cursor-pointer {
    cursor: pointer;
}
.font12 {
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
    font-size: 12px !important;
}
.delete_title {
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after {
    display: none !important;
}
.card {
    z-index: 0;
    border: none;
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border-radius: 0.25rem;
}
.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding-top: 20px !important;
    padding-bottom: 0px !important;
}
.bordered {
    border: 1px #ccc solid;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.form-group {
    margin-bottom: 0px !important;
}
</style>
