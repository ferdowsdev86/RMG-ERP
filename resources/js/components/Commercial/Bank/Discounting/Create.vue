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
                        <div class="row pt-1">
                            <!-- <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <v-select v-model="inputField.bank" :options="data.bank_coa" label="bank" :reduce="bank_coa=>bank_coa" placeholder="Choose a bank" >
                                        <template slot="option.bank" slot-scope="option">
                                            <div style="display: flex; align-items: baseline">
                                                <p>{{ option.bank }}</p>
                                            </div>
                                        </template>
                                    </v-select>
                                    <label for="bank">Bank </label>
                                </div>
                            </div> -->
                            <!-- <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="number"
                                        id="erq"
                                        v-model="inputField.erq"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Enter ERQ value"
                                    />
                                    <label for="erq">ERQ</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="number"
                                        id="fcy"
                                        v-model="inputField.fcy"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Enter FCY value"
                                    />
                                    <label for="fcy">FCY</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="number"
                                        id="cd_percantage"
                                        v-model="inputField.cd"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Enter CD value"
                                    />
                                    <label for="cd_percantage">CD</label>
                                </div>
                            </div> -->
                            <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="date"
                                        class="form-control"
                                        id="discount_date"
                                        v-model="inputField.discount_date"
                                        placeholder="Date"
                                        autocomplete="off"
                                    />
                                    <label for="discount_date"
                                        >Discount Date</label
                                    >
                                </div>
                            </div>
                            <div class="col-3 pb-0">
                                <div
                                    class="form-group has-required has-float-label mb-0"
                                >
                                    <input
                                        type="text"
                                        class="form-control text-right"
                                        id="interest_rate"
                                        v-model="inputField.interest_rate"
                                        placeholder="Date"
                                        autocomplete="off"
                                    />
                                    <label for="interest_rate"
                                        >Interest Rate (%)</label
                                    >
                                </div>
                            </div>

                        </div>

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
                            style="height: calc(100vh - 260px); z-index: 0;"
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
                                            Discount Amount
                                        </th>
                                        <!-- <th scope="col" class="text-center bg-primary">FCC</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-if="
                                            inputField.export_bills.length == 0
                                        "
                                        style="text-align: center"
                                    >
                                        <td colspan="12">No data Found!</td>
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
                                                    exp_bill.discount_value
                                                "
                                                @keyup="calculate_total_export_value"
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
                                        <!-- <td class="text-right">
                                            <span
                                                v-if="
                                                    exp_bill.discount_amount !=
                                                        null &&
                                                    exp_bill.discount_amount !=
                                                        ''
                                                "
                                            >
                                                {{
                                                    (
                                                        exp_bill.value -
                                                        exp_bill.discount_amount
                                                    ).toFixed(2)
                                                }}</span
                                            >
                                        </td> -->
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
                                        <td class="sticky-footer bg-primary text-right text-white">&nbsp;</td>
                                        <td class="sticky-footer bg-primary text-right text-white">
                                            {{ inputField.total_discount_value }}
                                        </td>
                                        <!-- <td
                                            class="sticky-footer bg-primary"
                                        ></td> -->
                                    </tr>
                                </tbody>
                            </table>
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
    name: "Discounting_Create",
    props: ["data"],
    data() {
        return {
            filter_text: "",
            lc_bank_branch: [],
            resultData: null,
            loader: false,
            export_select_all: false,
            inputField: {
                // bank: "",
                erq: "",
                fcy: "",
                cd: "",
                discount_date: "",
                interest_rate: "",
                // unit_id: null,
                // buyer_id: null,
                // file_id: null,
                // currency_id: null,
                // lc_open_bank_id: null,
                // lc_bank_branch_id: null,
                export_bills: [],
                total_export_value: null,
                total_discount_value: null
            },
            initialCheck: null,
        };
    },
    created() {
        // this.resultData = this.data;
        // console.log(this.data);
        this.inputField.export_bills = Object.values(
            this.data.export_bills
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
                    "/commercial/bank/discounting/get_bank_wise_branch/" +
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
            let discountValue = 0;

            Object.values(this.filteredExportData).forEach((val) => {
                // console.log(val)
                if (this.initialCheck == null && val.check) {
                    this.initialCheck = val.lc_open_bank_id;
                }
                // val.discount_amount = val.discount_amount == undefined || val.discount_amount == null ? 0 : val.discount_amount

                if (val.check === true) {
                    if (this.initialCheck != null && val.lc_open_bank_id != this.initialCheck) {
                        $.notify("Please make sure you select only one \"Vendor Bank\"", "error");
                    } else {
                        totalValue += val.value ? parseFloat(val.value) : 0;
                        discountValue += parseFloat(val.discount_value);
                    }
                }

                if (parseInt(val.value) < parseInt(val.discount_value)) {
                    $.notify("Discount amount can't be greater than value.", "error");
                    val.discount_value = val.value
                }
            });
            this.inputField.total_export_value = totalValue.toFixed(2);
            this.inputField.total_discount_value = discountValue.toFixed(2);
        },
        store() {
            // console.log(this.inputField);
            // if (this.inputField.erq == "") {
            //     $.notify("ERQ is required", "error");
            // } else if (this.inputField.fcy == "") {
            //     $.notify("FCY is required", "error");
            // } else if (this.inputField.cd == "") {
            //     $.notify("CD is required", "error");
            // } else
            if (this.inputField.discount_date == "") {
                $.notify("Date is required", "error");
            } else {
                let check = false;
                Object.values(this.inputField.export_bills).forEach((val) => {
                    if (val.check == true) {
                        check = true;
                    }
                });

                let hasProvidedDiscount = false;
                if (check) {
                    hasProvidedDiscount = true;
                }
                this.inputField.export_bills.map(bill => {
                    if (bill.check) {
                        if (bill.discount_value == undefined || parseFloat(bill.discount_value) == 0.0) {
                            hasProvidedDiscount = false;
                        }
                    }
                });
                // let hasTotalDiscountMatch = false;
                // hasTotalDiscountMatch = parseFloat(this.inputField.erq) + parseFloat(this.inputField.fcy) + parseFloat(this.inputField.cd) == parseFloat(this.inputField.total_discount_value);
                // if (!hasTotalDiscountMatch) {
                //     $.notify("Value of total discount must be  distributed withing ERQ, FCY and CD", "error");
                // }
                if (!hasProvidedDiscount) {
                    $.notify("You must provide the discount amount", "error");
                }
                if (!check) {
                    $.notify("Please Check at least one Invoice", "error");
                }
                if (check && hasProvidedDiscount) {
                    if(!this.inputField.interest_rate)
                    {
                        $.notify("Please enter interest rate", "error");
                    }else{
                        let inputField = {};
                        inputField.export_bills = this.inputField.export_bills.filter(bill => {
                            return bill.check
                        });
                        inputField.discount_date = this.inputField.discount_date;
                        inputField.interest_rate = this.inputField.interest_rate;
                        inputField.total_discount_value = this.inputField.total_discount_value;
                        inputField.total_export_value = this.inputField.total_export_value;
                        // console.log(inputField);
                        axios
                            .post(
                                "/commercial/bank/discounting",
                                inputField
                            )
                            .then(function (response) {
                                if (response.data.type === "success") {
                                    setTimeout(function () {
                                        window.location.href =
                                            window.location.origin +
                                            "/commercial/bank/discounting";
                                    }, 500);
                                }

                                $.notify(response.data.message, response.data.type);
                            });
                    }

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
