<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <!-- <button class="btn btn-primary btn-sm" @click="addFile"><i class="las la-plus-circle"></i> Add New</button> -->
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Bank Submission List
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
                                            v-slot:header.File_name="{ header }"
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
                                                                filterNameInput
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
                                                            filterNameInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the File name"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterNameInput = ''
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
                                            v-slot:header.File_email="{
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
                                                                filterEmailInput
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
                                                            filterEmailInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the type"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterEmailInput =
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
                                            v-slot:header.File_type="{ header }"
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
                                                                filterTypeInput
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
                                                            filterTypeInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterTypeInput = ''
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
                                                class="btn btn-xs btn-info text-white"
                                                @click="
                                                    editBankSubmission(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a>
                                            <a
                                                class="btn btn-xs btn-warning text-white"
                                                @click="
                                                    viewBankSubmission(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i
                                                    class="ace-icon fa fa-eye bigger-120"
                                                ></i
                                            ></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                    <!-- Start :: Veiw Modal -->
                    <div
                        id="splTrack-modal"
                        v-if="dialogView"
                        role="dialogView"
                        aria-labelledby="sizeLabel"
                        class="modal fade show"
                        style="
                            display: block;
                            padding-left: 0px;
                            background: rgba(0, 0, 0, 0.5);
                            overflow: scroll;
                        "
                        aria-modal="true"
                    >
                        <div role="document" class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title text-primary">
                                        Bank Document Submission
                                    </h4>
                                    <!-- <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printReport()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button> -->
                                </div>
                                <form id="sampleModal">
                                    <div
                                        class="modal-body"
                                        style="padding: 0px 15px"
                                    >
                                        <div
                                            class="container"
                                            id="printArea"
                                            style="width: 100%"
                                        >
                                            <div class="row">
                                                <div class="col-12">
                                                    <div
                                                        class="table-responsive"
                                                    >
                                                        <table
                                                            class="table table-sm table-bordered table-hover"
                                                        >
                                                            <tbody>
                                                                <tr>
                                                                    <th>
                                                                        Bank
                                                                        Submission
                                                                        Date
                                                                    </th>
                                                                    <td>
                                                                        {{
                                                                            fields.bank_sub_date
                                                                        }}
                                                                    </td>
                                                                    <th>
                                                                        Bank
                                                                        Bill No
                                                                    </th>
                                                                    <td>
                                                                        {{
                                                                            fields.bank_bill_no
                                                                        }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>
                                                                        Courier
                                                                        No
                                                                    </th>
                                                                    <td>
                                                                        {{
                                                                            fields.courier_no
                                                                        }}
                                                                    </td>
                                                                    <th>
                                                                        Courier
                                                                        Date
                                                                    </th>
                                                                    <td>
                                                                        {{
                                                                            fields.negotiation_date
                                                                        }}
                                                                    </td>
                                                                 
                                                                </tr>
                                                                <tr>
                                                                   
                                                                    <th>
                                                                    Discrepancy Date
                                                                    </th>
                                                                    <td>
                                                                        {{
                                                                            fields.description_date
                                                                        }}
                                                                    </td>
                                                                    <th>
                                                                       Payment Due Date
                                                                    </th>
                                                                    <td>
                                                                        {{
                                                                            fields.payment_due_date
                                                                        }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                   <th>
                                                                       Statement
                                                                       Date
                                                                   </th>
                                                                   <td>
                                                                       {{
                                                                           fields.statement_date
                                                                       }}
                                                                   </td>
                                                               </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button
                                            type="button"
                                            data-dismiss="modal"
                                            class="btn btn-danger btn-sm text-white mr-2"
                                            @click="dialogView = false"
                                        >
                                            Close
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End :: Veiw Modal -->

                    <!-- Start :: Edit Modal -->
                    <div
                        id="splTrack-modal"
                        v-if="dialog"
                        role="dialog"
                        aria-labelledby="sizeLabel"
                        class="modal fade show"
                        style="
                            display: block;
                            padding-left: 0px;
                            background: rgba(0, 0, 0, 0.5);
                            overflow: scroll;
                        "
                        aria-modal="true"
                    >
                        <div role="document" class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title text-primary">
                                        Bank Submission
                                    </h4>
                                    <a
                                        data-toggle="tooltip"
                                        data-dismiss="modal"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Back"
                                        class="btn btn-danger btn-sm"
                                        @click="dialog = false"
                                        ><i
                                            class="fa fa-window-close text-white"
                                        ></i
                                    ></a>
                                </div>
                                <form id="sampleModal">
                                    <div
                                        class="modal-body"
                                        style="padding: 0px 15px"
                                    >
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div
                                                        class="form-group has-float-label"
                                                        style="
                                                            margin-bottom: 0px;
                                                        "
                                                    >
                                                        <input
                                                            type="date"
                                                            class="form-control"
                                                            id="bank_sub_date"
                                                            v-model="
                                                                fields.bank_sub_date
                                                            "
                                                            placeholder="B.S. Date"
                                                            autocomplete="off"
                                                        />
                                                        <label
                                                            for="bank_sub_date"
                                                            >Bank Doc Submission
                                                            Date</label
                                                        >
                                                        <small
                                                            v-if="
                                                                errors.bank_sub_date
                                                            "
                                                            class="text-danger"
                                                            >{{
                                                                errors
                                                                    .bank_sub_date[0]
                                                            }}</small
                                                        >
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group has-float-label"
                                                        style="
                                                            margin-bottom: 0px;
                                                        "
                                                    >
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="bank_bill_no"
                                                            v-model="
                                                                fields.bank_bill_no
                                                            "
                                                            placeholder="Bank Bill No"
                                                            autocomplete="off"
                                                        />
                                                        <label
                                                            for="bank_bill_no"
                                                            >Bank Bill No</label
                                                        >
                                                        <small
                                                            v-if="
                                                                errors.bank_bill_no
                                                            "
                                                            class="text-danger"
                                                            >{{
                                                                errors
                                                                    .bank_bill_no[0]
                                                            }}</small
                                                        >
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group has-float-label"
                                                        style="
                                                            margin-bottom: 0px;
                                                        "
                                                    >
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="courier_no"
                                                            v-model="
                                                                fields.courier_no
                                                            "
                                                            placeholder="Courier No"
                                                            autocomplete="off"
                                                        />
                                                        <label for="courier_no"
                                                            >Courier No</label
                                                        >
                                                        <small
                                                            v-if="
                                                                errors.courier_no
                                                            "
                                                            class="text-danger"
                                                            >{{
                                                                errors
                                                                    .courier_no[0]
                                                            }}</small
                                                        >
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div
                                                        class="form-group has-float-label"
                                                        style="
                                                            margin-bottom: 0px;
                                                        "
                                                    >
                                                        <input
                                                            type="date"
                                                            class="form-control"
                                                            id="negotiation_date"
                                                            v-model="
                                                                fields.negotiation_date
                                                            "
                                                            placeholder="Negotiation Date"
                                                            autocomplete="off"
                                                        />
                                                        <label
                                                            for="negotiation_date"
                                                            >Courier Date</label
                                                        >
                                                        <small
                                                            v-if="
                                                                errors.negotiation_date
                                                            "
                                                            class="text-danger"
                                                            >{{
                                                                errors
                                                                    .negotiation_date[0]
                                                            }}</small
                                                        >
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div
                                                        class="form-group has-float-label"
                                                        style="
                                                            margin-bottom: 0px;
                                                        "
                                                    >
                                                        <input
                                                            type="date"
                                                            class="form-control"
                                                            id="description_date"
                                                            v-model="
                                                                fields.description_date
                                                            "
                                                            placeholder="Discrepancy Date"
                                                            autocomplete="off"
                                                        />
                                                        <label
                                                            for="description_date"
                                                            >Discrepancy
                                                            Date</label
                                                        >
                                                        <small
                                                            v-if="
                                                                errors.description_date
                                                            "
                                                            class="text-danger"
                                                            >{{
                                                                errors
                                                                    .description_date[0]
                                                            }}</small
                                                        >
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div
                                                        class="form-group has-float-label"
                                                        style="
                                                            margin-bottom: 0px;
                                                        "
                                                    >
                                                        <input
                                                            type="date"
                                                            class="form-control"
                                                            id="payment_due_date"
                                                            v-model="
                                                                fields.payment_due_date
                                                            "
                                                            placeholder="Payment Due Date"
                                                            autocomplete="off"
                                                        />
                                                        <label
                                                            for="payment_due_date"
                                                            >Payment Due Date</label
                                                        >
                                                        <small
                                                            v-if="
                                                                errors.description_date
                                                            "
                                                            class="text-danger"
                                                            >{{
                                                                errors
                                                                    .description_date[0]
                                                            }}</small
                                                        >
                                                    </div>
                                                </div>

                                            
                                                <div class="col-6">
                                                    <div
                                                        class="form-group has-float-label"
                                                        style="
                                                            margin-bottom: 0px;
                                                        "
                                                    >
                                                        <input
                                                            type="date"
                                                            class="form-control"
                                                            id="statement_date"
                                                            v-model="
                                                                fields.statement_date
                                                            "
                                                         
                                                            placeholder="Statement Date"
                                                            autocomplete="off"
                                                        />
                                                        <label
                                                            for="statement_date"
                                                            >Statement
                                                            Date</label
                                                        >
                                                        <small
                                                            v-if="
                                                                errors.statement_date
                                                            "
                                                            class="text-danger"
                                                            >{{
                                                                errors
                                                                    .statement_date[0]
                                                            }}</small
                                                        >
                                                    </div>
                                                </div>

                                               
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button
                                            type="button"
                                            data-dismiss="modal"
                                            class="btn btn-success btn-sm text-white mr-2"
                                            @click="update()"
                                        >
                                            Update
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End :: Edit Modal -->
                </v-app>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "exportMaster",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            dialogDelete: false,
            dialog: false,
            dialogEdit: false,
            dialogView: false,
            modalType: "Add",
            modalTitle: "",
            message: "",
            units: "",
            fields: {
                bank_sub_date: "",
                bank_bill_no: "",
                negotiation_date: "",
                courier_no: "",
                statement_date: "",
                description_date: "",
                payment_due_date: ""
            },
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
                 
                },
                {
                    text: "ELC Bank",
                    value: "bank_name",
                    align: "center",
                     width: "30%",
                    filterable: true,
                    divider: true,
                   
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                   
                },
                {
                    text: "Invoice No.",
                    value: "invoice_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                   
                },
                {
                    text: "ELC/Contact No.",
                    value: "elc_no",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                   
                },
                {
                    text: "Bank Sub Date",
                    value: "bank_sub_date",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                  
                },
                {
                    text: "Bank Bill No",
                    value: "bank_bill_no",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                   
                },

                {
                    text: "Courier No",
                    value: "courier_no",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                
                },
            
                {
                    text: "Courier Date",
                    value: "negotiation_date",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                   
                },
                {
                    text: "Discrepancy Date",
                    value: "description_date",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                  
                },
                {
                    text: "Payment Due Date",
                    value: "payment_due_date",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                 
                },
                {
                    text: "Statement Date",
                    value: "statement_date",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                 
                },
               
                {
                    text: "Actions",
                    value: "actions",
                    // width: "20%",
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
        this.tableData = this.attributes.export;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterPhoneInput) {
                conditions.push(this.filterPhone);
            }
            if (this.filterShortCodeInput) {
                conditions.push(this.filterShortCode);
            }
            if (this.filterEmailInput) {
                conditions.push(this.filterEmail);
            }
            if (this.filterTypeInput) {
                conditions.push(this.filterType);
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
        filterName(item) {
            return item.File_name?.toLowerCase().includes(
                this.filterNameInput.toLowerCase()
            );
        },
        filterShortCode(item) {
            return item.short_code
                ?.toLowerCase()
                .includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type
                ?.toLowerCase()
                .includes(this.filterTypeInput.toLowerCase());
        },
        editBankSubmission(data, k) {
            this.fields.id = data.id;
            this.fields.bank_sub_date = data.bank_sub_date;
            this.fields.bank_bill_no = data.bank_bill_no;
            this.fields.negotiation_date = data.negotiation_date;
            this.fields.courier_no = data.courier_no;
            this.fields.statement_date = data.statement_date;
            this.fields.description_date = data.description_date;
            this.fields.payment_due_date = data.payment_due_date;
            this.fields.index = k;
            this.dialog = true;
        },
        viewBankSubmission(data, k) {
            this.fields.id = data.id;
            this.fields.bank_sub_date = data.bank_sub_date;
            this.fields.bank_bill_no = data.bank_bill_no;
            this.fields.negotiation_date = data.negotiation_date;
            this.fields.courier_no = data.courier_no;
            this.fields.statement_date = data.statement_date;
            this.fields.description_date = data.description_date;
            this.fields.payment_due_date = data.payment_due_date;
            this.fields.index = k;
            this.dialogView = true;
        },
        update() {
            try {
                axios
                    .put(
                        "/commercial/export/bank_submission/" + this.fields.id,
                        this.fields
                    )
                    .then((response) => {
                        var k = this.fields.index;
                        if (response.data.status === true) {
                            console.log(response.data);
                            this.filteredData[k].bank_sub_date =
                                response.data.value.bank_sub_date;
                            this.filteredData[k].bank_bill_no =
                                response.data.value.bank_bill_no;
                            this.filteredData[k].negotiation_date =
                                response.data.value.negotiation_date;
                            this.filteredData[k].courier_no =
                                response.data.value.courier_no;
                            this.filteredData[k].statement_date =
                                response.data.value.statement_date;
                            this.filteredData[k].description_date =
                                response.data.value.description_date;
                                this.filteredData[k].payment_due_date =
                                response.data.value.payment_due_date;
                             
                            this.fields = {
                                bank_sub_date: "",
                                bank_bill_no: "",
                                negotiation_date: "",
                                courier_no: "",
                                statement_date: "",
                                description_date: "",
                                payment_due_date: ""
                            };
                            this.dialog = false;
                        }
                        $.notify(
                            response.data.message,
                            response.data.status === true ? "success" : "error"
                        );
                    });
            } catch (e) {
                console.log(e);
            }
        },
        save() {},
        //  printReport(){
        //      var base_url = window.location.origin;
        //     // console.log(base_url + "/assets/css/your.css");
        //     var print = new SimplePrint({
        //         styles: [
        //             // base_url + "/assets/css/bootstrap-5-2-0.css",
        //             base_url + "/assets/css/print/commercial/export-invoice.css",
        //         ],
        //     });
        //     print.render(document.getElementById("printArea"));
        // },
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
