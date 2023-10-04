<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <div class="row">
                            <div class="d-flex flex-row-reverse bd-highlight w-100" style="padding-right: 20px; padding-top: 20px;">
                                <div class="bd-highlight">
                                    <a type="button" class="btn btn-success btn-sm" :href="'/commercial/export/sales_contract/excel/' + search.trim()" tabindex="0" style="color: white;">
                                        <i class="fa fa-file-excel-o"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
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
                                        :items-per-page="15"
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
                                            #item.lc_contract_no="{ item }"
                                        >
                                            <td
                                                class="text-center v-data-table__divider"
                                                :class="
                                                    item.buyer_status == 2
                                                        ? 'bg-warning'
                                                        : ''
                                                "
                                            >
                                                {{ item.lc_contract_no }}
                                            </td>
                                        </template>
                                        
                                        <template
                                            #item.contract_issue_date="{ item }"
                                        >
                                            <td class="text-center v-data-table__divider" >
                                                {{ item.contract_issue_date | moment("DD-MM-YYYY") }}
                                            </td>
                                        </template>
                                        <template
                                            #item.amend_info="{ item }"
                                        >
                                            <td class="text-center v-data-table__divider" 
                                            :class="item.status_color">
                                                {{ item.amend_info }}
                                            </td>
                                        </template>
                                        
                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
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
                                                        :href="
                                                            '/commercial/export/sales_contract/sales_contract_view/' +
                                                            item.id
                                                        "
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
                                                        :href="
                                                            '/commercial/export/sales_contract/sales_contract_edit/' +
                                                            item.id
                                                        "
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="text-warning fa fa-pencil bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Edit</span
                                                        >
                                                    </a>
                                                    <a
                                                        :href="
                                                            item.file_exists
                                                                ? '/commercial/export/sales_contract/sales_contract_download/' +
                                                                  item.id
                                                                : '#'
                                                        "
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="fa fa-download"
                                                            :class="
                                                                item.file_exists
                                                                    ? 'text-success'
                                                                    : 'text-muted'
                                                            "
                                                        ></i>
                                                        <span class="text-black"
                                                            >Download</span
                                                        >
                                                    </a>
                                                    <!-- <a
                                                        @click="
                                                            returnModal(
                                                                item.id,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "
                                                        :disabled="
                                                            item.buyer_status ==
                                                            2
                                                                ? true
                                                                : false
                                                        "
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="fa fa-arrow-circle-left"
                                                            :class="
                                                                item.buyer_status ==
                                                                2
                                                                    ? 'text-muted'
                                                                    : ''
                                                            "
                                                        ></i>
                                                        <span class="text-black"
                                                            >Return</span
                                                        >
                                                    </a> -->
                                                    <a
                                                        @click="
                                                            returnAmendmentModal(
                                                                item,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "
                                                        :disabled="
                                                            item.last_amend_status !=
                                                            0
                                                                ? true
                                                                : false
                                                        "
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                            class="fa fa-arrow-circle-left"
                                                            :class="
                                                                item.last_amend_status !=
                                                                0
                                                                    ? 'text-muted'
                                                                    : ''
                                                            "
                                                        ></i>
                                                        <span class="text-black"
                                                            >Return</span
                                                        >
                                                    </a>
                                                    <a
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="LC Forwarding"
                                                        @click="
                                                            viewLCForwarding(
                                                                item
                                                            )
                                                        "
                                                        ><i
                                                            class="text-warning fa fa-file bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >LC Forwarding</span
                                                        >
                                                    </a>
                                                    <a
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Sales Contract Forwarding"
                                                        @click="
                                                            viewLCAmendmentForwarding(
                                                                item
                                                            )
                                                        "
                                                        ><i
                                                            class="text-warning fa fa-file bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Sales Contract Forwarding</span
                                                        >
                                                    </a>
                                                    <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Sales Contract Bank Guarantee"
                                                    @click="
                                                        scbgDialog = true;
                                                        selectedItemForSCBG =
                                                            item;
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Sales Contract Bank Guarantee</span
                                                    >
                                                </a>
                                                <a   v-if="item.mr_buyer_b_id ==44 && item.comm_sales_contract_pdf !=''"
                                                        :href="url+item.comm_sales_contract_pdf"
                                                        type="button"
                                                        target="_blank"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Sales Contract (Commercial)</span
                                                        >
                                                    </a>
                                                    <a 
                                                        :href="url+item.march_sales_contract_pdf"
                                                        type="button"
                                                        target="_blank"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Sales Contract (Merchandising)</span
                                                        >
                                                    </a>
                                                    <a   v-if="item.mr_buyer_b_id ==47 && item.march_amendment_pdf !=''"
                                                        :href="url+item.march_amendment_pdf"
                                                        type="button"
                                                        target="_blank"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >Amendment Report</span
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
                    <!-- Submission of bank Guarantee modal -->
                    <v-dialog v-model="scbgDialog" persistent max-width="400px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6 class="font-weight-bold modal-h4 text-center">
                                    Sales Contract Bank Guarantee
                                </h6>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">

                                        <div class="col-12">
                                            <div
                                                class="form-group has-required has-float-label"
                                            >
                                                <v-select
                                                    class="select-data"
                                                    v-model="
                                                        scbgInput.bank
                                                    "
                                                    :options="[
                                                        'Citibank'
                                                    ]"
                                                    placeholder="Choose bank..."
                                                ></v-select>

                                                <label for="bank"> Bank </label>
                                            </div>
                                        </div>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn
                                    color="blue darken-1"
                                    text
                                    @click="scbgDialog = false"
                                >
                                    Close
                                </v-btn>
                                <v-btn
                                    color="blue darken-1"
                                    style="color: white"
                                    @click="viewScbg()"
                                >
                                    Done
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- Submission of bank Guarantee modal -->

                    <!-- Return modal -->
                    <!-- <v-dialog v-model="dialog" persistent max-width="500px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6>Return to Merchandiser</h6>
                                <v-spacer></v-spacer>
                                <button
                                    type="button"
                                    class="close"
                                    @click="dialog = false"
                                >
                                    <i class="fa fa-times"></i>
                                </button>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <textarea
                                            rows="3"
                                            v-model="inputField.comment"
                                            class="form-control"
                                            autocomplete="off"
                                        ></textarea>
                                        <label for="comment">Comment</label>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>

                                <v-btn
                                    color="cyan darken-1"
                                    style="color: white"
                                    @click="returnToMerch"
                                >
                                    Return
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog> -->
                    <!-- Return modal -->
                    <!-- Return modal -->
                    <v-dialog v-model="returnAmendmentModalDialog" persistent max-width="500px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6>Return to Merchandiser</h6>
                                <v-spacer></v-spacer>
                                <button
                                    type="button"
                                    class="close"
                                    @click="returnAmendmentModalDialog = false"
                                >
                                    <i class="fa fa-times"></i>
                                </button>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <textarea
                                            rows="3"
                                            v-model="inputField.commentAmendment"
                                            class="form-control"
                                            autocomplete="off"
                                        ></textarea>
                                        <label for="comment">Comment</label>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>

                                <v-btn
                                    color="cyan darken-1"
                                    style="color: white"
                                    @click="returnAmendmentToMerch"
                                >
                                    Return
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- Return modal -->

                </v-app>
            </div>
        </div>
        <LCForwarding
            v-if="lcForwardingModal"
            :item="lcForwardingData"
            @hideModal="lcForwardingModal = false"
        />
        <LCAmendmentForwarding
            v-if="lcAmendmentForwardingModal"
            :item="lcAmendmentForwardingData"
            @hideModal="lcAmendmentForwardingModal = false"
        />
        <SalesContractBankGuaranteeModal
            v-if="ScbgModal"
            :item="ScbgData"
            :scbgInput="scbgInput"
            @hideModal="ScbgModal = false"
        />
    </div>
</template>

<script>
import moment from 'moment'
import LCForwarding from "./LCForwarding";
import LCAmendmentForwarding from "./LCAmendmentForwarding";
import SalesContractBankGuaranteeModal from "./SalesContractBankGuaranteeModal";

export default {
    name: "SalesContract",
     components: {
        LCForwarding,LCAmendmentForwarding,SalesContractBankGuaranteeModal
    },
    data() {
        return {
            url: window.location.origin,
            filterLcContractNo: "",
            filterBuyer: "",
            dialogDelete: false,
            dialog: false,
            returnAmendmentModalDialog: false,
            lcForwardingModal: false,
            lcAmendmentForwardingModal: false,
            lcForwardingData:{},
            lcAmendmentForwardingData:{},
            selectedIndex: "",
            scbgDialog : false,
            selectedItemForSCBG :null,
            scbgInput: {
                bank: "",
            },
            ScbgData:{},
            ScbgModal:false,
            inputField: {
                comment: "",
                commentAmendment: "",
                selected_sales_contact_id: null,
            },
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
                    text: "File No",
                    value: "file_no",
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
                    text: "Buyer",
                    value: "b_name",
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
                    text: "Contract Value",
                    value: "contract_value",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contract Issue Date",
                    value: "contract_issue_date",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "BTB Value",
                    value: "btb_value",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Value Used (%)",
                    value: "percentage",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contract Type",
                    value: "lc_contract_type",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Expiry Date",
                    value: "close_date",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Last Shipment Date",
                    value: "lsd",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer Bank",
                    value: "byr_bank",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Lean Bank",
                    value: "lean_bank",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Amend Status",
                    value: "amend_info",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    align: "center",
                    // width: "130px",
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
        // returnModal(sales_contact_id, index) {
        //     this.selectedIndex = index;
        //     this.inputField.selected_sales_contact_id = sales_contact_id;
        //     if (confirm("Are you sure?")) {
        //         this.dialog = true;
        //     }
        // },
        returnAmendmentModal(item, index) {
            this.selectedIndex = index;
            this.inputField.contractInfo = item;
            this.returnAmendmentModalDialog = true;
        },
        // returnToMerch() {
        //     if (("return", this.inputField.comment.trim() == "")) {
        //         $.notify("Provide a valid Reason", "error");
        //     } else {
        //         try {
        //             axios
        //                 .post(
        //                     "/commercial/export/sales_contract/return_to_merch",
        //                     this.inputField
        //                 )
        //                 .then((response) => {
        //                     $.notify(response.data.message, response.data.type);
        //                     if (response.data.type == "success") {
        //                         this.tableData[
        //                             this.selectedIndex
        //                         ].buyer_status = 2;
        //                         // this.tableData.splice(this.selectedIndex, 1);
        //                         this.dialog = false;
        //                     }
        //                 });
        //         } catch (e) {
        //             console.log(e);
        //         }
        //     }
        // },
        returnAmendmentToMerch() {
            if (("return", this.inputField.commentAmendment.trim() == "")) {
                $.notify("Provide a valid Reason", "error");
            } else {
                try {
                    axios
                        .post(
                            "/commercial/export/sales_contract/return_amend_to_merch",
                            this.inputField
                        )
                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type == "success") {
                                this.tableData[
                                    this.selectedIndex
                                ].last_amend_status = 2;
                                this.tableData[
                                    this.selectedIndex
                                ].status_color = 'bg-warning';
                                if(response.data.amend_no==0){
                                    this.tableData[
                                    this.selectedIndex
                                ].buyer_status = 2;
                                }
                                // this.tableData.splice(this.selectedIndex, 1);
                                this.returnAmendmentModalDialog = false;
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            }
        },

        viewLCForwarding(item) {
            this.lcForwardingData = {};
            try {
                axios
                    .get("/commercial/export/sales_contract/lc_forwarding/" + item.id)
                    .then((response) => {
                        this.lcForwardingData = response.data;
                        this.lcForwardingModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewLCAmendmentForwarding(item) {
            this.lcAmendmentForwardingData = {};
            this.lcAmendmentForwardingData = item;
            this.lcAmendmentForwardingModal = true;
        },
        viewScbg() {
            let data = this.selectedItemForSCBG;
            this.ScbgData = [];
            try {
                axios
                    .get(
                        "/commercial/export/sales_contract/scbg-letter/" + data.id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.ScbgData =
                                response.data;
                            this.scbgDialog = false;
                            this.ScbgModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
