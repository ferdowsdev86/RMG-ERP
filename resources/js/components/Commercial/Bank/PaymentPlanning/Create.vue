<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Payment Planning"
                    >
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    >
                        Create
                    </h5>
                    <button
                        type="button"
                        class="close"
                        @click="$emit('hideModal')"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body py-2" style="padding-top: 20px">
                    <div class="container-fluid">
                        <!-- <div class="row">
                            <div class="col-3">
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <v-select
                                        id="unit"
                                        class="select-data"
                                        v-model="inputField.unit_id"
                                        :options="
                                            Object.values(resultData.unit)
                                        "
                                        label="hr_unit_short_name"
                                        :reduce="
                                            (hr_unit_short_name) =>
                                                hr_unit_short_name.hr_unit_id
                                        "
                                        placeholder="Select Unit..."
                                    ></v-select>
                                    <label for="unit">Unit</label>
                                </div>
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <v-select
                                        class="select-data"
                                        id="lc_bank_branch_id"
                                        v-model="inputField.lc_bank_branch_id"
                                        :options="lc_bank_branch"
                                        label="branch_name"
                                        :reduce="
                                            (branch_name) => branch_name.id
                                        "
                                        placeholder="Select Branch..."
                                    ></v-select>
                                    <label for="lc_bank_branch_id"
                                        >Bank Branch</label
                                    >
                                </div>
                            </div>
                            <div class="col-3">
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <v-select
                                        id="buyer"
                                        class="select-data"
                                        v-model="inputField.buyer_id"
                                        :options="
                                            Object.values(resultData.buyer)
                                        "
                                        label="b_shortname"
                                        :reduce="
                                            (b_shortname) => b_shortname.b_id
                                        "
                                        placeholder="Select Buyer..."
                                    ></v-select>
                                    <label for="buyer">Buyer</label>
                                </div>
                            </div>
                            <div class="col-3">
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <v-select
                                        id="file"
                                        class="select-data"
                                        v-model="inputField.file_id"
                                        @input="get_export_info"
                                        :options="
                                            Object.values(resultData.file_list)
                                        "
                                        label="file_no"
                                        :reduce="(file_no) => file_no.id"
                                        placeholder="Select File No..."
                                    ></v-select>
                                    <label for="file">File No</label>
                                </div>
                            </div>
                            <div class="col-3">
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <v-select
                                        class="select-data"
                                        id="supplier_bank"
                                        v-model="inputField.lc_open_bank_id"
                                        :options="resultData.bank"
                                        label="bank_name"
                                        :reduce="(bank_name) => bank_name.id"
                                        placeholder="Choose Bank..."
                                        @input="bankToBranch"
                                    ></v-select>
                                    <label for="supplier_bank">Bank</label>
                                </div>
                                <div class="form-group text-center pull-right">
                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        @click="generate"
                                    >
                                        <i class="fa fa-search"></i>
                                        Generate
                                    </button>
                                </div>
                            </div>
                        </div> -->
                        <div style="display: flex; justify-content: flex-end">
                            <div>
                                <input
                                    v-model="filter_text"
                                    type="text"
                                    name="filter"
                                    id="filter_text"
                                    class="form-control mb-1"
                                    autocomplete="off"
                                    placeholder="Filter Data"
                                    style="width: auto !important"
                                />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col pull-right"></div>
                        </div>
                        <div class="row" v-if="loader">
                            <div class="col">
                                <div class="panel">
                                    <div class="panel-body pt-5">
                                        <div
                                            class="pageload report-section-fixed"
                                        >
                                            <div class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            v-else
                            class="w-100 table-responsive"
                            style="max-height: 380px; z-index: 0"
                        >
                            <table
                                class="table table-sm table-bordered table-hover table-striped custom-table"
                                style="display: table"
                            >
                                <thead>
                                    <tr
                                        class="sticky-top"
                                    >
                                        <th style="text-align: center" class="bg-primary">
                                            <input
                                                v-if="
                                                    inputField.export_bills
                                                        .length > 0 &&
                                                    filter_text.trim().length ==
                                                        0
                                                "
                                                v-model="export_select_all"
                                                id="export_select_all"
                                                name="export_select_all"
                                                @change="export_data_select_all"
                                                type="checkbox"
                                                style="vertical-align: middle"
                                            />
                                        </th>
                                        <th scope="col" class="text-center bg-primary">Bank</th>
                                        <th scope="col" class="text-center bg-primary">File No.</th>
                                        <th scope="col" class="text-center bg-primary">L/C No</th>
                                        <th scope="col" class="text-center bg-primary">Invoice No</th>
                                        <th scope="col" class="text-center bg-primary">Invoice Date</th>
                                        <th scope="col" class="text-center bg-primary">Bank Bill No</th>
                                        <th scope="col" class="text-center bg-primary">Bill Date</th>
                                        <th scope="col" class="text-center bg-primary">Statement Date</th>
                                        <th scope="col" class="text-center bg-primary" style="width: 102px">
                                            Value
                                        </th>
                                        <th scope="col" class="text-center bg-primary">Currency</th>
                                        <th scope="col" class="text-center bg-primary" style="width: 102px">
                                            Realize Amount
                                        </th>
                                        <th scope="col" class="text-center bg-primary">FCC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-if="
                                            inputField.export_bills.length == 0
                                        "
                                        style="text-align: center"
                                    >
                                        <td colspan="13">No data Found!</td>
                                    </tr>
                                    <tr
                                        v-for="(
                                            exp_bill, index
                                        ) in filteredExportData"
                                        :key="index"
                                    >
                                        <td style="text-align: center">
                                            <input
                                                type="checkbox"
                                                v-model="exp_bill.check"
                                                @change="
                                                    calculate_total_export_value
                                                "
                                                style="vertical-align: middle"
                                            />
                                        </td>
                                        <td>{{ exp_bill.bank_name }}</td>
                                        <td>{{ exp_bill.file_no }}</td>
                                        <td>{{ exp_bill.lc_contract_no }}</td>
                                        <td>{{ exp_bill.invoice_no }}</td>

                                        <td class="text-center">{{ exp_bill.invoice_date }}</td>
                                        <td>{{ exp_bill.bill_no }}</td>
                                        <td class="text-center">{{ exp_bill.bill_date }}</td>
                                        <td class="text-center">{{ exp_bill.statement_date }}</td>
                                        <td>
                                            <input
                                                type="number"
                                                v-model="exp_bill.value"
                                                class="form-control"
                                                autocomplete="off"
                                                style="text-align: right"
                                                readonly
                                            />
                                        </td>
                                        <td class="text-center">{{ exp_bill.currency }}</td>
                                        <td class="p-1">
                                            <input
                                                type="number"
                                                v-model="
                                                    exp_bill.realize_amount
                                                "
                                                class="form-control"
                                                autocomplete="off"
                                                style="text-align: right"
                                                :readonly="
                                                    exp_bill.check
                                                        ? false
                                                        : true
                                                "
                                            />
                                        </td>
                                        <td class="text-right">
                                            <span
                                                v-if="
                                                    exp_bill.realize_amount !=
                                                        null &&
                                                    exp_bill.realize_amount !=
                                                        ''
                                                "
                                            >
                                                {{
                                                    (
                                                        exp_bill.value -
                                                        exp_bill.realize_amount
                                                    ).toFixed(2)
                                                }}</span
                                            >
                                        </td>
                                    </tr>
                                    <tr
                                        v-if="
                                            inputField.export_bills.length > 0
                                        "
                                        style="font-weight: bold !important"
                                    >
                                        <td
                                            colspan="8"
                                            class="sticky-footer bg-primary"
                                        ></td>
                                        <td class="sticky-footer bg-primary text-white text-center">Total</td>
                                        <td class="sticky-footer bg-primary text-right text-white">
                                            {{ inputField.total_export_value }}
                                        </td>
                                        <td
                                            colspan="4"
                                            class="sticky-footer bg-primary"
                                        ></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row pt-5">
                            <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="number"
                                        id="fc_percantage"
                                        v-model="inputField.fc_percantage"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Enter FC %"
                                    />
                                    <label for="fc_percantage">FC %</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="number"
                                        id="cd_percantage"
                                        v-model="inputField.cd_percantage"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Enter CD %"
                                    />
                                    <label for="cd_percantage">CD %</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="number"
                                        id="tax_at_source"
                                        v-model="inputField.tax_at_source"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Enter Tax At Source %"
                                    />
                                    <label for="tax_at_source"
                                        >Tax At Source %</label
                                    >
                                </div>
                            </div>

                            <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="number"
                                        id="rmg_fund"
                                        v-model="inputField.rmg_fund"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Enter RMG Fund %"
                                    />
                                    <label for="rmg_fund">RMG Fund %</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">
                                <div class="form-group has-float-label mb-0">
                                    <textarea
                                        id="short_note"
                                        v-model="inputField.short_note"
                                        placeholder="Enter Short Note"
                                        style="
                                            border-radius: 6px;
                                            border: 1px solid #d7dbda;
                                            height: 35px;
                                            border-color: #d7dbda;
                                            width: 100%;
                                            padding: 5px 12px;
                                        "
                                        autocomplete="off"
                                        rows="1"
                                    ></textarea>
                                    <label for="short_note">Short Note</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">

                                <div class="form-group has-float-label mb-0">
                                    <textarea
                                        id="attn_name"
                                        v-model="inputField.attn_name"
                                        placeholder="Enter Attn Name"
                                        style="
                                            border-radius: 6px;
                                            border: 1px solid #d7dbda;
                                            height: 35px;
                                            border-color: #d7dbda;
                                            width: 100%;
                                            padding: 5px 12px;
                                        "
                                        autocomplete="off"
                                        rows="1"
                                    ></textarea>
                                    <label for="attn_name">Attn Name</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">

                                <div class="form-group has-float-label mb-0">
                                    <textarea
                                        id="amount"
                                        v-model="inputField.amount"
                                        placeholder="Enter Amount"
                                        style="
                                            border-radius: 6px;
                                            border: 1px solid #d7dbda;
                                            height: 35px;
                                            border-color: #d7dbda;
                                            width: 100%;
                                            padding: 5px 12px;
                                        "
                                        autocomplete="off"
                                        rows="1"
                                    ></textarea>
                                    <label for="amount">Amount</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">

                                <div class="form-group has-float-label mb-0">
                                    <textarea
                                        id="description"
                                        v-model="inputField.description"
                                        placeholder="Enter Description"
                                        style="
                                            border-radius: 6px;
                                            border: 1px solid #d7dbda;
                                            height: 35px;
                                            border-color: #d7dbda;
                                            width: 100%;
                                            padding: 5px 12px;
                                        "
                                        autocomplete="off"
                                        rows="1"
                                    ></textarea>
                                    <label for="description">Description</label>
                                </div>
                            </div>
                            <div class="col-6 pb-0">

                                <div class="form-group has-float-label mb-0">
                                    <textarea
                                        id="terms"
                                        v-model="inputField.additional_terms"
                                        placeholder="Enter Addiotional Terms"
                                        style="
                                            border-radius: 6px;
                                            border: 1px solid #d7dbda;
                                            height: 35px;
                                            border-color: #d7dbda;
                                            width: 100%;
                                            padding: 5px 12px;
                                        "
                                        autocomplete="off"
                                        rows="1"
                                    ></textarea>
                                    <label for="terms">Addiotional Terms</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            data-dismiss="modal"
                            class="btn btn-danger btn-sm text-white mr-2"
                            @click="$emit('hideModal')"
                        >
                            <i class="las la-times"></i> Close
                        </button>
                        <button
                            type="button"
                            id="splTrackDone"
                            class="btn btn-primary btn-sm text-white"
                            @click="store"
                        >
                            <i class="las la-check"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Payment_Planning_Create",
    props: ["data"],
    data() {
        return {
            filter_text: "",
            lc_bank_branch: [],
            resultData: null,
            loader: false,
            export_select_all: false,
            inputField: {
                fc_percantage: "",
                cd_percantage: "",
                tax_at_source: "",
                rmg_fund: "",
                unit_id: null,
                buyer_id: null,
                file_id: null,
                currency_id: null,
                lc_open_bank_id: null,
                lc_bank_branch_id: null,
                export_bills: [],
                total_export_value: null,
                additional_terms:""
            },
        };
    },
    created() {
        this.resultData = this.data;
        this.inputField.export_bills = Object.values(
            this.resultData.export_bills
        );
    },
    computed: {
        filteredExportData: function () {
            let filteredExport = this.inputField.export_bills;
            if (this.filter_text && this.filter_text.lenght != 0) {
                filteredExport = filteredExport.filter((value) => {
                    value.check = false;
                    this.export_select_all = false;
                    return (
                        value.lc_contract_no?.toLowerCase().includes(this.filter_text.toLowerCase().trim()) ||
                        value.invoice_no?.toLowerCase().includes(this.filter_text.toLowerCase().trim()) ||
                        value.bill_no?.toLowerCase().includes(this.filter_text.toLowerCase().trim()) ||
                        value.bank_name?.toLowerCase().includes(this.filter_text.toLowerCase().trim()) ||
                        value.file_no?.toLowerCase().includes(this.filter_text.toLowerCase().trim()) ||
                        JSON.stringify(value.value)
                                    ?.toLowerCase()
                                    .includes(
                                        this.filter_text.toLowerCase().trim()
                                    )

                        // value.lc_contract_no.search(this.filter_text.trim()) !=
                        //     -1 ||
                        // value.invoice_no.search(this.filter_text.trim()) !=
                        //     -1 ||
                        // value.bill_no.search(this.filter_text.trim()) != -1 ||

                        // // value.file_no.search(this.filter_text.trim()) != -1 ||
                        // JSON.stringify(value.file_no)?.toLowerCase().includes(
                        //                 this.filter_text.toLowerCase().trim()
                        //             ) ||
                        // value.statement_date.search(this.filter_text.trim()) != -1 ||

                        // JSON.stringify(value.value.search(this.filter_text.trim()) != -1)
                    );
                });
            }

            return filteredExport;
        },
    },

    methods: {
        bankToBranch() {
            axios
                .get(
                    "/commercial/bank/payment_planning/get_bank_wise_branch/" +
                        this.inputField.lc_open_bank_id
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        this.lc_bank_branch = response.data.value;
                    } else {
                        this.lc_bank_branch = [];
                    }
                });
        },
        // generate() {
        //     if (this.inputField.unit_id == null) {
        //         $.notify("Unit is required", "error");
        //     } else if (this.inputField.buyer_id == null) {
        //         $.notify("Buyer is required", "error");
        //     } else if (this.inputField.file_id == null) {
        //         $.notify("File is required", "error");
        //     } else if (this.inputField.lc_open_bank_id == null) {
        //         $.notify("Bank is required", "error");
        //     } else if (this.inputField.lc_bank_branch_id == null) {
        //         $.notify("Branch is required", "error");
        //     } else {
        //         this.loader = true;
        //         axios
        //             .get(
        //                 "/commercial/bank/payment_planning/get_export_info/" +
        //                     this.inputField.unit_id +
        //                     "/" +
        //                     this.inputField.buyer_id +
        //                     "/" +
        //                     this.inputField.file_id +
        //                     "/" +
        //                     this.inputField.lc_open_bank_id +
        //                     "/" +
        //                     this.inputField.lc_bank_branch_id
        //             )
        //             .then((response) => {
        //                 if (response.data.type === "success") {
        //                     this.inputField.export_bills = Object.values(
        //                         response.data.export_bills
        //                     );
        //                 } else {
        //                     this.inputField.export_bills = [];
        //                 }
        //                 this.loader = false;
        //             });
        //     }
        // },
        export_data_select_all() {
            if (this.export_select_all) {
                let totalValue = 0;
                this.inputField.export_bills.forEach((val) => {
                    val.check = true;
                    totalValue += val.value ? parseFloat(val.value) : 0;
                });
                this.inputField.total_export_value = totalValue.toFixed(2);
            } else {
                this.inputField.export_bills.forEach((val) => {
                    val.check = false;
                });
                this.inputField.total_export_value = null;
            }
        },
        calculate_total_export_value() {
            let totalValue = 0;
            this.inputField.export_bills.forEach((val) => {
                if (val.check == true) {
                    totalValue += val.value ? parseFloat(val.value) : 0;
                }
            });
            this.inputField.total_export_value = totalValue.toFixed(2);
        },
        store() {
            if (this.inputField.fc_percantage == "") {
                $.notify("FC % is required", "error");
            } else if (this.inputField.cd_percantage == "") {
                $.notify("CD % is required", "error");
            } else if (this.inputField.tax_at_source == "") {
                $.notify("Tax at Source is required", "error");
            } else if (this.inputField.rmg_fund == "") {
                $.notify("RMG Fund is required", "error");
            } else {
                let check = false;
                Object.values(this.inputField.export_bills).forEach((val) => {
                    if (val.check == true) {
                        check = true;
                    }
                });
                if (check) {
                    axios
                        .post(
                            "/commercial/bank/payment_planning",
                            this.inputField
                        )
                        .then(function (response) {
                            if (response.data.type === "success") {
                                setTimeout(function () {
                                    window.location.href =
                                        window.location.origin +
                                        "/commercial/bank/payment_planning";
                                }, 500);
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } else {
                    $.notify("Please Check at least one Invoice", "error");
                }
            }
        },
    },
};
</script>
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>

<style scoped>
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
.form-control {
    height: 35px !important;
    width: 100% !important;
}
.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}
/* .v-select.select-data.vs--single.vs--searchable {
    width: 95px;
} */

.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}

/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type="number"] {
    -moz-appearance: textfield;
}
.sticky-footer {
    background: aliceblue;
    position: sticky;
    bottom: 0;
    box-shadow: 0 1px 2px 1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 99;
}
.custom-table th,.custom-table td{
    white-space: nowrap;
}
</style>
