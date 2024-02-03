<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right py-0">
                <a class="btn btn-primary btn-sm" @click="create">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <!-- <template v-if="tableData.length <= 2">
                    <style>
                        .dropdown-menu.show {
                            position: absolute;
                            will-change: transform;
                            z-index: 11111;
                            display: flex;
                            top: 32px;
                            left: -70px;
                            transform: translate3d(-271px, -49px, 0px);
                        }
                    </style>
                </template> -->
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Payment Planning List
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
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <!-- <template
                                        v-slot:header.lc_number="{ header }"
                                    >
                                        {{ header.text }}
                                        <v-menu
                                            offset-y
                                            :close-on-content-click="false"
                                        >
                                            <template
                                                v-slot:activator="{ on, attrs }"
                                            >
                                                <v-btn
                                                    icon
                                                    v-bind="attrs"
                                                    v-on="on"
                                                >
                                                    <v-icon
                                                        small
                                                        :color="
                                                            filterIlcNbrInput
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
                                                    v-model="filterIlcNbrInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterIlcNbrInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template> -->

                                    <template v-slot:item.actions="{ item }">
                                        <div class="btn-group">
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
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="edit(item.id)"
                                                    ><i
                                                        class="ace-icon fa fa-pencil bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Edit</span
                                                    >
                                                </a>
                                                <!-- <a
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        deletePlanning(
                                                            item.id,
                                                            tableData.indexOf(
                                                                item
                                                            )
                                                        )
                                                    "
                                                    ><i
                                                        class="fa fa-trash text-danger"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Delete</span
                                                    >
                                                </a> -->
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Latter Print"
                                                    @click="
                                                        viewLetterPrint(item)
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Letter Print</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Bank Noc"
                                                    @click="
                                                        viewInvoiceList(item)
                                                    "
                                                    ><i
                                                        class="text-success fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Bank NOC</span
                                                    >
                                                </a>
                                            </div>
                                        </div>
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>

                <CreateModal
                    v-if="createModal"
                    :data="createData"
                    @hideModal="createModal = false"
                />
                <!-- edit -->
                <EditModal
                    v-if="editModal"
                    :data="editData"
                    @hideModal="editModal = false"
                />
                <!-- end edit -->
                <LetterPrintModal
                    v-if="letterPrintModal"
                    :item="viewLetterPrintData"
                    @hideModal="letterPrintModal = false"
                />
                <NocModal
                    v-if="invoice_noc_modal"
                    :item="invoice_data"
                    @hideModal="invoice_noc_modal = false"
                />
            </v-app>
        </div>
    </div>
</template>

<script>
import CreateModal from "./Create";
import EditModal from "./Edit";
import LetterPrintModal from "./LetterPrint";
import NocModal from "./NocModal";

export default {
    name: "Payment_planning_List",
    components: {
        CreateModal,
        EditModal,
        LetterPrintModal,
        NocModal
    },
    data() {
        return {
            // filterIlcNbrInput: "",
            invoice_noc_modal:false,
            invoice_data:{},
            search: "",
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
                    text: "Letter Code",
                    value: "payment_code",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Bank",
                    value: "bank_name",
                    align: "left",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "File No",
                    value: "file_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "hr_unit_short_name",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_shortname",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Ref No",
                    value: "ref_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Total Value",
                    value: "total_value",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Created At",
                    value: "create_date",
                    align: "center",
                    // width: "60px",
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
            currencyList: [],
            tableData: [],
            createModal: false,
            createData: {},
            editModal: false,
            editData: {},
            viewLetterPrintData: [],
            letterPrintModal: false,
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data;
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
        // filterIlcNbr(item) {
        //     return item.lc_number
        //         ?.toLowerCase()
        //         .includes(this.filterIlcNbrInput.toLowerCase());
        // },

        create() {
            axios
                .get("/commercial/bank/payment_planning/create")
                .then((response) => {
                    if (response.data.type === "success") {
                        this.createData = response.data.value;
                    } else {
                        this.createData = [];
                    }
                    this.createModal = true;
                });
        },
        edit(planning_master_id) {
            let self = this;
            this.editData = [];
            try {
                axios
                    .get(
                        "/commercial/bank/payment_planning/" +
                            planning_master_id +
                            "/edit"
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.editData = response.data;
                            self.editModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewInvoiceList(data) {
            this.invoice_data = {};
            try {
                axios
                    .get(`/commercial/bank/payment_planning/payment-invoice-list/${data.id}`)
                    .then((response) => {
                            this.invoice_data = response.data;
                            this.invoice_noc_modal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        deletePlanning(planning_master_id, index) {
            if (confirm("are you sure?"))
                axios
                    .delete(
                        "/commercial/bank/payment_planning/" +
                            planning_master_id
                    )
                    .then((resp) => {
                        $.notify(
                            "SuccessFully Planning Data delete",
                            "success"
                        );
                        this.tableData.splice(index, 1);
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },

        viewLetterPrint(data) {
            this.viewLetterPrintData = [];
            try {
                axios
                    .get("/commercial/bank/payment_planning/letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewLetterPrintData = response.data;
                            this.letterPrintModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
<style></style>
