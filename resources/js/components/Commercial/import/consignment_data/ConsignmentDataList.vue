<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right">
                <a class="btn btn-primary btn-sm" :href="`entry`">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Consignment List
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
                                    :items-per-page="10"
                                    :search="search"
                                    class="elevation-2"
                                >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template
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
                                    </template>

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
                                            <div
                                                class="dropdown-menu"
                                                style="
                                                    position: absolute;
                                                    will-change: transform;
                                                    top: -15px;
                                                    left: 0px;
                                                    transform: translate3d(
                                                        -150px,
                                                        -52px,
                                                        0px
                                                    );
                                                "
                                            >
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Consignment View"
                                                    :href="`view/${item.id}`"
                                                    ><i
                                                        class="ace-icon fa fa-eye bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >View</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Consignment Edit"
                                                    :href="`edit/${item.id}`"
                                                    ><i
                                                        class="ace-icon fa fa-pencil bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Edit</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Original Document Latter"
                                                    @click="
                                                        viewOriginalDocument(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Original Document</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="LTR"
                                                    @click="
                                                        viewLtrDocument(item)
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >LTR</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="C&F Forwarding Latter"
                                                    @click="
                                                        viewCFForwardingDocument(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >C&amp;F Forwarding
                                                        Document</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Original Document Latter"
                                                    @click="
                                                        viewFreightCertificateDocument(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Freight
                                                        Certificate</span
                                                    >
                                                </a>

                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Shipping Guarantee Latter"
                                                    @click="
                                                        viewShippingGuarantee(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Shipping
                                                        Guarantee</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Indemnity Bonds Latter"
                                                    @click="
                                                        viewIndemnityBonds(item)
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Indemnity Bonds</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Submission of Bank Guarantee"
                                                    @click="
                                                        dialog = true;
                                                        selectedItemForSubmission =
                                                            item;
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Submission of Bank
                                                        Guarantee</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Indemnity for Shipping Guarantee"
                                                    @click="
                                                        viewIndemnityForShippingGuarantee(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Indemnity for Shipping
                                                        Guarantee</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Inspection Certificate"
                                                    @click="
                                                        viewInspectionCertificate(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Inspection
                                                        Certificate</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Freight Charges Certificate"
                                                    @click="
                                                        viewFreightchargesCertificate(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Freight Charges
                                                        Certificate</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="Assessment
                                                        Purpose Latter"
                                                    @click="
                                                        viewAssessmentPurpose(
                                                            item
                                                        )
                                                    "
                                                    ><i
                                                        class="text-warning fa fa-file bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Assessment
                                                        Purpose</span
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
                <v-dialog v-model="dialog" persistent max-width="500px">
                    <v-card>
                        <v-card-title class="modal-card-title">
                            <h6 class="font-weight-bold modal-h4 text-center">
                                Submission of bank Guarantee
                            </h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="text"
                                                id="attn"
                                                v-model="
                                                    submissionOfBankGuaranteeInput.attn
                                                "
                                                class="form-control"
                                                autocomplete="off"
                                            />
                                            <label for="attn">ATTN</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div
                                            class="form-group has-required has-float-label"
                                        >
                                            <v-select
                                                class="select-data"
                                                v-model="
                                                    submissionOfBankGuaranteeInput.type
                                                "
                                                :options="[
                                                    'RELEASED',
                                                    'CANCELED',
                                                ]"
                                                placeholder="Choose Type..."
                                            ></v-select>

                                            <label for="type"> Type </label>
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
                                @click="dialog = false"
                            >
                                Close
                            </v-btn>
                            <v-btn
                                color="blue darken-1"
                                style="color: white"
                                @click="viewSubmissionOfBankGuarantee()"
                            >
                                Done
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- Submission of bank Guarantee modal -->
            </v-app>
        </div>
        <ShippingGuaranteeModal
            v-if="ShippingGuaranteeModal"
            :item="viewShippingGuaranteeData"
            @hideModal="ShippingGuaranteeModal = false"
        />
        <IndemnityBondsModal
            v-if="IndemnityBondsModal"
            :item="viewIndemnityBondsData"
            @hideModal="IndemnityBondsModal = false"
        />
        <SubmissionOfBankGuaranteeModal
            v-if="SubmissionOfBankGuaranteeModal"
            :item="viewSubmissionOfBankGuaranteeData"
            :inputData="submissionOfBankGuaranteeInput"
            @hideModal="SubmissionOfBankGuaranteeModal = false"
        />
        <IndemnityForShippingGuaranteeModal
            v-if="IndemnityForShippingGuaranteeModal"
            :item="viewIndemnityForShippingGuaranteeData"
            @hideModal="IndemnityForShippingGuaranteeModal = false"
        />
        <InspectionCertificateModal
            v-if="InspectionCertificateModal"
            :item="viewInspectionCertificateData"
            @hideModal="InspectionCertificateModal = false"
        />
        <freightchargesCertificateModal
            v-if="freightchargesCertificateModal"
            :item="viewFreightchargesCertificateData"
            @hideModal="freightchargesCertificateModal = false"
        />
        <FreightCertificate
            v-if="freightCertificateModal"
            :item="freightCertificateData"
            @hideModal="freightCertificateModal = false"
        />
        <CFForwardingDocument
            v-if="cfForwardingModal"
            :item="cfForwardingData"
            @hideModal="cfForwardingModal = false"
        />
        <OriginalDocumentModal
            v-if="originalDocumentModal"
            :item="viewOriginalDocumentData"
            @hideModal="originalDocumentModal = false"
        />
        <LtrDocumentModal
            v-if="ltrDocumentModal"
            :item="viewLtrDocumentData"
            @hideModal="ltrDocumentModal = false"
        />
        <AssessmentPurposeModal
            v-if="assessmentPurposeModal"
            :item="viewAssessmentPurposeData"
            @hideModal="assessmentPurposeModal = false"
        />
    </div>
</template>

<script>
import ShippingGuaranteeModal from "./ShippingGuaranteeModal";
import OriginalDocumentModal from "./OriginalDocumentModal";
import LtrDocumentModal from "./LtrDocumentModal";
import AssessmentPurposeModal from "./AssessmentPurposeModal";
import FreightCertificate from "./FreightCertificate";
import CFForwardingDocument from "./CFForwardingDocument";
import IndemnityBondsModal from "./IndemnityBondsModal";
import SubmissionOfBankGuaranteeModal from "./SubmissionOfBankGuaranteeModal";
import IndemnityForShippingGuaranteeModal from "./IndemnityForShippingGuaranteeModal";
import InspectionCertificateModal from "./InspectionCertificateModal";
import freightchargesCertificateModal from "./freightchargesCertificateModal";

export default {
    name: "Consignment_Data_List",
    components: {
        ShippingGuaranteeModal,
        OriginalDocumentModal,
        AssessmentPurposeModal,
        FreightCertificate,
        CFForwardingDocument,
        IndemnityBondsModal,
        SubmissionOfBankGuaranteeModal,
        IndemnityForShippingGuaranteeModal,
        InspectionCertificateModal,
        freightchargesCertificateModal,
        LtrDocumentModal,
    },
    data() {
        return {
            dialog: false,
            filterIlcNbrInput: "",
            search: "",
            ShippingGuaranteeModal: false,
            IndemnityBondsModal: false,
            SubmissionOfBankGuaranteeModal: false,
            originalDocumentModal: false,
            ltrDocumentModal: false,
            assessmentPurposeModal: false,
            freightCertificateModal: false,
            InspectionCertificateModal: false,
            IndemnityForShippingGuaranteeModal: false,
            freightchargesCertificateModal: false,
            cfForwardingModal: false,
            viewShippingGuaranteeData: [],
            viewOriginalDocumentData: [],
            viewLtrDocumentData: [],
            freightCertificateData: [],
            cfForwardingData: [],
            viewIndemnityBondsData: [],
            viewSubmissionOfBankGuaranteeData: [],
            selectedItemForSubmission: null,
            viewInspectionCertificateData: [],
            viewIndemnityForShippingGuaranteeData: [],
            viewFreightchargesCertificateData: [],
            viewAssessmentPurposeData: [],
            submissionOfBankGuaranteeInput: {
                attn: "",
                type: "",
            },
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
                    text: "File No",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "ILC No",
                    value: "lc_number",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "S. G. Invoice No",
                    value: "imp_code",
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
                // {
                //     text: "Country",
                //     value: "cnt_name",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Port",
                //     value: "port_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Ship Mode",
                //     value: "shipping_mode_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Ship. Co",
                //     value: "shipping_company_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Freight",
                //     value: "freight",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "BL No",
                    value: "transp_doc_no1",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "BL Date",
                    value: "transp_doc_date",
                    align: "center",
                    width: "105px",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "pkg",
                //     value: "package",
                //     align: "center",
                //     // width: "60px",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "Value",
                    value: "pkg_value",
                    align: "center",
                    width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Bill Of Entry Bank Sub Date",
                    value: "control_bank_sub_date",
                    align: "center",
                    width: "105px",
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
            tableData: [],
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data;
        console.log(this.tableData.length);
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterIlcNbrInput) {
                conditions.push(this.filterIlcNbr);
            }
            if (this.filterItemNameInput) {
                conditions.push(this.filterItemName);
            }
            if (this.filterItemCodeInput) {
                conditions.push(this.filterItemCode);
            }
            if (this.filterDescriptionInput) {
                conditions.push(this.filterDescription);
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
        filterIlcNbr(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterIlcNbrInput.toLowerCase());
        },
        viewShippingGuarantee(data) {
            this.viewShippingGuaranteeData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewShippingGuaranteeData = response.data;
                            this.ShippingGuaranteeModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewIndemnityBonds(data) {
            this.viewIndemnityBondsData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/ib-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewIndemnityBondsData = response.data;
                            this.IndemnityBondsModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewSubmissionOfBankGuarantee() {
            let data = this.selectedItemForSubmission;
            this.viewSubmissionOfBankGuaranteeData = [];
            try {
                axios
                    .get(
                        "/commercial/import/local_chalan/sobg-letter/" + data.id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewSubmissionOfBankGuaranteeData =
                                response.data;
                            this.dialog = false;
                            this.SubmissionOfBankGuaranteeModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewIndemnityForShippingGuarantee(data) {
            this.viewIndemnityForShippingGuaranteeData = [];
            try {
                axios
                    .get(
                        "/commercial/import/local_chalan/ifsg-letter/" + data.id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewIndemnityForShippingGuaranteeData =
                                response.data;
                            this.IndemnityForShippingGuaranteeModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewInspectionCertificate(data) {
            this.viewInspectionCertificateData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/ic-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewInspectionCertificateData = response.data;
                            this.InspectionCertificateModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFreightchargesCertificate(data) {
            this.viewFreightchargesCertificateData = [];
            try {
                axios
                    .get(
                        "/commercial/import/local_chalan/fcc-letter/" + data.id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewFreightchargesCertificateData =
                                response.data;
                            this.freightchargesCertificateModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewOriginalDocument(data) {
            this.viewOriginalDocumentData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewOriginalDocumentData = response.data;
                            this.originalDocumentModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewLtrDocument(data) {
            this.viewLtrDocumentData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewLtrDocumentData = response.data;
                            this.ltrDocumentModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewCFForwardingDocument(data) {
            this.cfForwardingData = [];
            try {
                axios
                    .get(
                        "/commercial/import/local_chalan/cf-forwarding/" +
                            data.id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.cfForwardingData = response.data;
                            this.cfForwardingModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFreightCertificateDocument(data) {
            this.freightCertificateData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.freightCertificateData = response.data;
                            this.freightCertificateModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewAssessmentPurpose(data) {
            this.viewAssessmentPurposeData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewAssessmentPurposeData = response.data;
                            this.assessmentPurposeModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
