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
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Freight Certificate"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    ></h5>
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
                <div class="modal-body">
                    <div class="row justify-content-center">
                        <div class="col">
                            <a @click="printSlip(data.acc_inspection !==null?data.acc_inspection.acc_code:'')">
                                <barcode
                                    :value="
                                        data.acc_inspection !==null?data.acc_inspection.acc_code:''
                                    "
                                    tag="svg"
                                    :options="{
                                        height: 25,
                                        width: 0.8,
                                        displayValue: false,
                                    }"
                                ></barcode>
                            </a>
                        </div>
                    </div>      
                    <div class="modal-content-result content-result"
                        id="body_result_section">
                        <div class="panel">
                            <div class="panel-body">
                                <div
                                    class="w-100 table-responsive"
                                    style="
                                        max-height: calc(100vh - 268px);
                                        z-index: 0;
                                    "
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
                                                <th
                                                    scope="col"
                                                    style="width: 45px"
                                                >
                                                    Sl&nbsp;NO
                                                </th>
                                                <th scope="col">Item</th>
                                                <th scope="col">Colour</th>
                                                <th scope="col">Size</th>
                                                <th scope="col">Article</th>
                                                <th scope="col">Tape</th>
                                                <th scope="col">Shade</th>
                                                <th scope="col">Tex</th>
                                                <th scope="col">UOM</th>
                                                <th scope="col">Qty</th>
                                                <th
                                                    scope="col"
                                                    style="width: 105px"
                                                >
                                                    Receive Qty
                                                </th>
                                                <th scope="col">Acc Code</th>

                                                <th scope="col">Barcode</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(
                                                    acc_item, index
                                                ) in inputField.acc_data"
                                                :key="index"
                                            >
                                                <td>
                                                    {{ index + 1 }}
                                                </td>
                                                <td>
                                                    {{ acc_item.item_name }}
                                                </td>
                                                <td>
                                                    {{ acc_item.clr_name }}
                                                </td>
                                                <td>
                                                    {{ acc_item.size }}
                                                </td>
                                                <td>
                                                    {{ acc_item.art_name }}
                                                </td>
                                                <td>
                                                    {{ acc_item.tape_color }}
                                                </td>
                                                <td>
                                                    {{ acc_item.shade_name }}
                                                </td>
                                                <td>
                                                    {{ acc_item.tex_name }}
                                                </td>
                                                <td>
                                                    {{
                                                        acc_item.measurement_short_name
                                                    }}
                                                </td>
                                                <td>
                                                    {{ acc_item.qty }}
                                                </td>
                                                <td>
                                                    <input
                                                        type="number"
                                                        v-model="
                                                            acc_item.receive_qty
                                                        "
                                                        class="form-control p-0"
                                                        style=" text-align: center;"
                                                        autocomplete="off"
                                                    />
                                                </td>
                                                <td>
                                                    {{ acc_item.booking_id }}
                                                </td>
                                                <td
                                                    @click="
                                                        printSlip(
                                                            acc_item.barcode
                                                        )
                                                    "
                                                >
                                                    <barcode
                                                        :value="
                                                            acc_item.barcode
                                                        "
                                                        tag="svg"
                                                        :options="{
                                                            height: 25,
                                                            width: 0.8,
                                                            displayValue: false,
                                                        }"
                                                    ></barcode>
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
                    <a
                        class="prev_btn btn btn-danger btn-sm"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        @click="$emit('hideModal')"
                        ><i class="las la-times"></i> Cancel
                    </a>
                    <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        tabindex="0"
                        :disabled="
                            inputField.acc_data.length == 0 ? true : false
                        "
                        @click="save"
                    >
                        <i class="fa fa-print"></i> Save
                    </button>
                </div>
            </div>
        </div>

        <slip_print
            :data="slip_data"
            v-if="printDialog"
            class="slippart"
            style="display: none"
        ></slip_print>
    </div>
</template>

<script>
import slip_print from "./SlipPrint.vue";
export default {
    name: "Roll_entry",
    components: {
        slip_print,
    },
    data() {
        return {
            printDialog: false,
            slip_data: {},
            inputField: {
                item: null,
                acc_data: null,
            },
        };
    },
    created() {
        this.inputField.item = this.item;
        this.inputField.acc_data = Object.values(this.data.value);
    },
    filters: {},
    props: ["data", "item"],
    mounted() {},
    methods: {
        save() {
            axios
                .post(
                    "/store_inventory/initial_inventory/acc_store",
                    this.inputField
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        printSlip(roll_no) {
            this.printDialog = false;
            setTimeout(() => {
                this.slip_data.roll_no = roll_no;
                this.printDialog = true;
            }, 10);
        },
    },
};
</script>
