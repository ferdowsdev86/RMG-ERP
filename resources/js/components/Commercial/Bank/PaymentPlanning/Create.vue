<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header py-1">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Challan List"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    >
                        Challan Create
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
                        <v-card elevation="2" class="px-3 py-1">
                            <v-card-title
                                class="custom-header"
                                style="font-size: 16px"
                            >
                                Export Bills
                            </v-card-title>
                            <hr class="mt-0" />
                            <div class="row">
                                <div class="col-3">
                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <v-select
                                            id="file"
                                            class="select-data"
                                            v-model="inputField.file_id"
                                            :options="
                                                Object.values(
                                                    resultData.file_list
                                                )
                                            "
                                            label="file_no"
                                            :reduce="(file_no) => file_no.id"
                                            placeholder="Select File No..."
                                        ></v-select>
                                        <label for="file">File No</label>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="w-100 table-responsive"
                                style="height: 160px; z-index: 0"
                            >
                                <table
                                    class="table table-sm table-bordered table-hover"
                                    style="display: table"
                                >
                                    <thead>
                                        <tr
                                            class="sticky-top"
                                            style="background: aliceblue"
                                        >
                                            <th scope="col">Invoice Date</th>
                                            <th scope="col">Bill No</th>
                                            <th scope="col">Bill Date</th>
                                            <th scope="col">Value</th>
                                            <th scope="col">Currency</th>
                                            <th scope="col">Doz.</th>
                                            <th scope="col">
                                                Payment Planning Code
                                            </th>
                                            <th style="text-align: center">
                                                <a
                                                    type="button"
                                                    class="btn btn-xs btn-outline-success"
                                                    @click="addExportBill"
                                                >
                                                    <i
                                                        class="ace-icon fa fa-plus bigger-120"
                                                    ></i>
                                                </a>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(
                                                exp_bill, index
                                            ) in inputField.export_bills"
                                            :key="index"
                                        >
                                            <td>{{ exp_bill.invoice_date }}</td>
                                            <td>{{ exp_bill.bill_no }}</td>
                                            <td>{{ exp_bill.bill_date }}</td>
                                            <td>{{ exp_bill.value }}</td>
                                            <td>{{ exp_bill.currency }}</td>
                                            <td>{{ exp_bill.doz }}</td>
                                            <td>
                                                {{
                                                    exp_bill.payment_planning_code
                                                }}
                                            </td>
                                            <td
                                                class="p-1"
                                                style="text-align: center"
                                            >
                                                <a
                                                    type="button"
                                                    class="btn btn-xs btn-outline-danger"
                                                    @click="
                                                        removeExportBill(index)
                                                    "
                                                >
                                                    <i
                                                        class="ace-icon fa fa-trash"
                                                    >
                                                    </i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </v-card>
                        <br />
                        <v-card elevation="2" class="px-3 py-1">
                            <v-card-title
                                class="custom-header"
                                style="font-size: 16px"
                            >
                                Import Bills
                            </v-card-title>
                            <hr class="mt-0" />
                            <div
                                class="w-100 table-responsive"
                                style="height: 155px; z-index: 0"
                            >
                                <table
                                    class="table table-sm table-bordered table-hover"
                                    style="display: table"
                                >
                                    <thead>
                                        <tr
                                            class="sticky-top"
                                            style="background: aliceblue"
                                        >
                                            <th scope="col">T Doc Number</th>
                                            <th scope="col">Bill No</th>
                                            <th scope="col">Arrival Date</th>
                                            <th scope="col">Due Date</th>
                                            <th scope="col">Value</th>
                                            <th scope="col">Currency</th>
                                            <th scope="col">
                                                Payment Planning Code
                                            </th>
                                            <th style="text-align: center">
                                                <a
                                                    type="button"
                                                    class="btn btn-xs btn-outline-success"
                                                    @click="addImportBill"
                                                >
                                                    <i
                                                        class="ace-icon fa fa-plus bigger-120"
                                                    ></i>
                                                </a>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(
                                                imp_bill, index
                                            ) in inputField.import_bills"
                                            :key="index"
                                        >
                                            <td>{{ imp_bill.t_doc_number }}</td>
                                            <td>{{ imp_bill.bill_no }}</td>
                                            <td>{{ imp_bill.arrival_date }}</td>
                                            <td>{{ imp_bill.due_date }}</td>
                                            <td>{{ imp_bill.value }}</td>
                                            <td>{{ imp_bill.currency }}</td>
                                            <td>
                                                {{
                                                    imp_bill.payment_planning_code
                                                }}
                                            </td>
                                            <td
                                                class="p-1"
                                                style="text-align: center"
                                            >
                                                <a
                                                    type="button"
                                                    class="btn btn-xs btn-outline-danger"
                                                    @click="
                                                        removeImportBill(index)
                                                    "
                                                >
                                                    <i
                                                        class="ace-icon fa fa-trash"
                                                    >
                                                    </i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </v-card>
                    </div>
                    <div class="modal-footer py-1">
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
            resultData: null,
            inputField: {
                file_id: null,
                import_bills: [
                    {
                        t_doc_number: null,
                        bill_no: null,
                        arrival_date: null,
                        due_date: null,
                        value: null,
                        currency: null,
                        payment_planning_code: null,
                    },
                ],
                export_bills: [
                    {
                        invoice_date: null,
                        bill_no: null,
                        bill_date: null,
                        value: null,
                        currency: null,
                        doz: null,
                        payment_planning_code: null,
                    },
                ],
            },
        };
    },
    created() {
        this.resultData = this.data;
    },

    methods: {
        addImportBill() {
            this.inputField.import_bills.push({
                t_doc_number: null,
                bill_no: null,
                arrival_date: null,
                due_date: null,
                value: null,
                currency: null,
                payment_planning_code: null,
            });
        },
        removeImportBill(index) {
            this.inputField.import_bills.splice(index, 1);
        },
        addExportBill() {
            this.inputField.export_bills.push({
                invoice_date: null,
                bill_no: null,
                bill_date: null,
                value: null,
                currency: null,
                doz: null,
                payment_planning_code: null,
            });
        },
        removeExportBill(index) {
            this.inputField.export_bills.splice(index, 1);
        },
    },
};
</script>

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
</style>
