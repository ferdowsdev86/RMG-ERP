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
                                        Issue Pending List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            class="search-modify"
                                            autofocus
                                            @input="onSearchInput()"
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
                                            v-slot:header.unit.hr_unit_name="{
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
                                                                filterUnitInput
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
                                                            filterUnitInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterUnitInput = ''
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
                                            v-slot:header.supplier.sup_name="{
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
                                                                filterDepartmentInput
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
                                                            filterDepartmentInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterDepartmentInput =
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
                                            v-slot:header.requisition_no="{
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
                                                                filterInvoiceInput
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
                                                        v-model="
                                                            filterInvoiceInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterInvoiceInput =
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
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template v-slot:item.requisition_no="{ item }">
                                            
                                            <a class="" :href="
                                                    '/store/requisition/' +
                                                    item.id +
                                                    '?send=issue'
                                                "
                                                >
                                                    {{ item.requisition_no }}
                                                </a>
                                        </template>
                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            
                                            
                                            <a v-if="parseInt(item.delivery_status) === 3" :href="
                                                    url +
                                                    '/store/issue-pending/' +
                                                    item.id
                                                "
                                                class="btn btn-xs btn-success text-white"
                                                ><i class="fa fa-edit"></i
                                            ></a>
                                            <button
                                                type="button"
                                                class="btn btn-xs btn-primary"
                                                @click="printFunction(item)"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                            >
                                                <i class="las la-print"></i>
                                            </button>
                                            
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- edit-modal -->

                        <!-- </v-container> -->
                    </v-main>
                    <!-- export button -->
                    <div
                        class="table-footer-prepend d-flex pl-2 align-center"
                    ></div>
                    <!-- export button -->
                </v-app>
            </div>
            <!-- delete modal -->
            <v-dialog v-model="dialogApproval" max-width="500px">
                <v-card>
                    <v-card-title class="font-weight-bold text-center"
                        >You want to approve this requisition?</v-card-title
                    >
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialogApproval = false"
                            >Cancel</v-btn
                        >
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="approvalConfirm"
                            >OK</v-btn
                        >
                        <v-spacer></v-spacer>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- delete modal -->
        </div>
        <!-- <div class="isseueslip" id="printArea">
            <div
                class="card mb-3"
                style="max-width: 30rem; border: 1px dashed black"
            >
                <div
                    class="card-header bg-transparent border-success text-center"
                >
                    MBM ERP
                </div>
                <div class="card-body text-success">
                    <h5 class="card-title">
                        <table>
                            <tr>
                                <td>Requisition&nbsp;By</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Department</td>
                                <td></td>
                            </tr>
                        </table>
                    </h5>
                    <table class="table table-bordered">
                        <thead class="table-head">
                            <tr>
                                <th class="text-110 w-50">Item</th>
                                <th class="text-110 w-25">UOM</th>
                                <th class="text-110 w-25">Qty</th>
                            </tr>
                        </thead>
                        <tbody class="text-95 text-secondary-d3">
                            <tr>
                                <td>Albatex DBC</td>
                                <td>LBS</td>
                                <td class="text-right">2</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th>Total</th>
                                <th class="text-right">1000</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div
                    class="card-footer bg-transparent border-success text-center"
                >
                    <barcode
                        style="height: 100px !important"
                        :value="12345"
                        tag="svg"
                        :options="{
                            height: 20,
                            width: 3,
                            displayValue: false,
                        }"
                    ></barcode>
                </div>
            </div>
        </div> -->

        <issueslip :dbdata="slipdata" v-if="slipstatus" class="slippart" style="display:none;"></issueslip>
    </div>

    <!-- /.page-content -->
</template>

<script>
import issueslip from "./RequisitionIsseueSlip.vue";
import SimplePrint from "simple-print";
export default {
    name: "StoreIssueList",
    data() {
        return {
            url: window.location.origin,
            filterUnitInput: "",
            filterDepartmentInput: "",
            filterInvoiceInput: "",
            dialogApproval: false,
            voicetext: "",
            slipdata: {},
            slipstatus: false,
            // dialog: false,
            item: {
                id: "",
            },
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    width: "3%",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Requisition No",
                    value: "requisition_no",
                    align: "center",
                    width: "10%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "unit.hr_unit_name",
                    align: "center",
                    width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Department",
                    value: "department.hr_department_name",
                    align: "center",
                    width: "15%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Requisition Date",
                    value: "requisition_date",
                    align: "center",
                    width: "10%",
                    divider: true,
                },
                {
                    text: "Approve By",
                    value: "approve.name",
                    align: "center",
                    width: "15%",
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    width: "15%",
                    align: "right",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
        };
    },
    components: {
        issueslip,
    },
    props: ["dbdata"],
    mounted() {
        // this.$nextTick(() => {
        //     setTimeout(() => {
        //             this.$refs.focusSearch.$refs.input.focus()
        //         })
        //     })
    },
    created() {
        this.tableData = this.dbdata;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterUnitInput) {
                conditions.push(this.filterUnit);
            }
            if (this.filterDepartmentInput) {
                conditions.push(this.filterSupplier);
            }
            if (this.filterInvoiceInput) {
                conditions.push(this.filterInvoice);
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
        searchModify() {},
    },
    methods: {
        filterUnit(item) {
            return item.unit.hr_unit_name
                .toLowerCase()
                .includes(this.filterUnitInput.toLowerCase());
        },
        filterSupplier(item) {
            return item.department.hr_department_name
                .toLowerCase()
                .includes(this.filterDepartmentInput.toLowerCase());
        },
        filterInvoice(item) {
            return item.requisition_no
                .toLowerCase()
                .includes(this.filterInvoiceInput.toLowerCase());
        },

        approvalStatus(data, k) {
            this.dialogApproval = true;
            this.item.id = data.id;
            this.item.index = k;
            // console.log(this.item.id);
        },

        approvalConfirm() {
            try {
                axios
                    .get("/store/requisition-approval/" + this.item.id)

                    .then((response) => {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            location.reload();
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        onSearchInput() {
            let req_no = this.search;
            if (req_no.length === 10 && req_no !== " ") {
                axios
                    .get(this.url + "/store/requisition-auto-redirect", {
                        params: { req_no: req_no },
                    })
                    .then((response) => {

                        // $.notify(response.data.message, response.data.type);
                        if (typeof response.data.voicetext !== 'undefined') {
                            var SpeechRecognition =
                                window.SpeechRecognition ||
                                window.webkitSpeechRecognition;
                            var recognition = new SpeechRecognition();
                            recognition.continuous = true;
                            recognition.start();

                            $("#player").html(response.data.voicetext);
                        }

                        if (response.data.type === "success") {
                            // $.notify(response.data.message, response.data.type);
                            let req_id = response.data.value.id;
                            let req_url =
                                this.url + "/store/issue-pending/" + req_id;
                                setTimeout(()=> {
                                    window.location.href = req_url;
                                },1000);
                        } else {
                            $.notify(response.data.message, response.data.type);
                            this.search = "";
                        }
                    });
            } else {
                console.log("Something wrong!!");
            }
        },
        // ,
        // onItemCodeChange(item, k){
        //     let item_length = item.item_code.length;
        //     if(item_length === 10 && item.item_code !== ' '){
        //         console.log(item,k);
        //         axios.get(this.url+'/store/item-code-autocomplete', {
        //             params: {item_code: item.item_code}
        //         })
        //         .then(response => {
        //             // console.log(response.data)
        //             if(response.data.type === 'success'){
        //                 let resultArray = $.map(response.data.value, function(value, index) { return [value]; });
        //                 this.getItems = resultArray;
        //             }else{
        //                 $.notify(response.data.message, response.data.type);
        //                 this.getItems = [];
        //             }
        //         })
        //     }else{
        //         this.getItems = [];
        //     }
        // }
        printFunction(item) {
            console.log(item.delivery_status);
            if(parseInt(item.delivery_status) === 0)
            {
                axios.get(this.url + '/store/update-delivery-status', {
                    params: {
                        requisition_id: item.id,
                        delivery_status: 2
                    }
                })
                .then(response => {
                    console.log(response.data);
                })
                .catch(error => {
                    console.log(error);
                    this.errors = true;
                });
            }
            this.slipstatus = false;
            axios
                .get(this.url + "/store/requisition-isseue-slip", {
                    params: { req_id: item.id },
                })
                .then((response) => {
                    console.log(response);
                    this.slipdata = response.data;
                    this.slipstatus = true;
                });
            
        },
    },
};
</script>

<style scoped>
.isseueslip {
    size: 78mm; /* normal width */
    width: 295px;
}
@media print {
    .isseueslip {
        size: 78mm;
        width: 295px;
        margin: 0;
    }
}
</style>
