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
                    <div
                        class="modal-content-result content-result"
                        id="body_result_section"
                    >
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col">
                                        <a
                                            type="button"
                                            class="btn btn-outline-success"
                                            @click="addRoll"
                                        >
                                            <i
                                                class="ace-icon fa fa-plus bigger-120"
                                            ></i>
                                            Add New Roll
                                        </a>
                                        <hr />
                                        <div
                                            class="w-100 table-responsive"
                                            style="
                                                height: calc(100vh - 262px);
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
                                                        style="
                                                            background: aliceblue;
                                                        "
                                                    >
                                                        <th
                                                            scope="col"
                                                            style="width: 45px"
                                                        >
                                                            Sl&nbsp;NO
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 110px"
                                                        >
                                                            Shade/LOT
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 110px"
                                                        >
                                                            Colour
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 95px"
                                                        >
                                                            Weight
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 110px"
                                                        >
                                                            Net Weight
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 110px"
                                                        >
                                                            Qty
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 110px"
                                                        >
                                                            Act&nbsp;Qty
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 82px"
                                                        >
                                                            Point
                                                        </th>
                                                        <th scope="col">
                                                            Width
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 62px"
                                                        >
                                                            Act&nbsp;Width
                                                        </th>
                                                        <th scope="col">
                                                            Inv Roll&nbsp;No
                                                        </th>
                                                        <th scope="col">
                                                            Factory Roll&nbsp;No
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            style="width: 110px"
                                                        >
                                                            Barcode
                                                        </th>

                                                        <th
                                                            style="
                                                                text-align: center;
                                                                width: 50px;
                                                            "
                                                        ></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr
                                                        v-for="(
                                                            roll_item, index
                                                        ) in roll"
                                                        :key="index"
                                                    >
                                                        <td>
                                                            {{ index + 1 }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.lot_no
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.clr_name
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.inv_weight
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.inv_net_weight
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.inv_yds
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.act_yds
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.inv_point
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.inv_width
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.act_width
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                roll_item.sup_roll_no
                                                            }}
                                                        </td>
                                                        <td>
                                                            <b>
                                                                {{ roll_item.roll_no }}
                                                            </b>
                                                        </td>
                                                        <td
                                                            @click="
                                                                printSlip(
                                                                    roll_item.roll_no
                                                                )
                                                            "
                                                        >
                                                            <barcode
                                                                :value="
                                                                    roll_item.roll_no
                                                                "
                                                                tag="svg"
                                                                :options="{
                                                                    height: 25,
                                                                    width: 0.8,
                                                                    displayValue: false,
                                                                }"
                                                            ></barcode>
                                                        </td>

                                                        <td
                                                            style="
                                                                text-align: center;
                                                            "
                                                        >
                                                            <a
                                                                type="button"
                                                                class="btn btn-xs btn-outline-danger"
                                                                @click="
                                                                    removeRoll(
                                                                        roll_item,index
                                                                    )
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
                                    </div>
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
                    <!-- <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        tabindex="0"
                    >
                        <i class="fa fa-print"></i> Print
                    </button> -->
                </div>
            </div>
        </div>
        <v-app>
            <!-- start pi modal -->
            <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <div
                            class="d-flex justify-content-between"
                            style="
                                align-items: center;
                                padding-bottom: 5px;
                                width: 100%;
                            "
                        >
                            <div>
                                <h6><b>Roll</b></h6>
                            </div>
                        </div>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container class="px-0">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <v-select
                                            id="colour"
                                            class="select-data"
                                            v-model="inputField.clr_id"
                                            :options="Object.values(data.color)"
                                            label="clr_name"
                                            :reduce="
                                                (clr_name) => clr_name.clr_id
                                            "
                                            placeholder="Choose Colour..."
                                        ></v-select>
                                        <label for="colour">Colour</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="inputField.shade"
                                            class="form-control"
                                            id="shade"
                                            placeholder="Shade/LOT Type"
                                        />
                                        <label for="shade">Shade/LOT :</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.weight"
                                            class="form-control"
                                            id="weight"
                                            autocomplete="off"
                                        />
                                        <label for="weight">Weight</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.net_weight"
                                            class="form-control"
                                            id="net_weight"
                                            autocomplete="off"
                                        />
                                        <label for="net_weight"
                                            >Net Weight</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.act_width"
                                            class="form-control"
                                            id="act_width"
                                            autocomplete="off"
                                        />
                                        <label for="act_width">Act Width</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="inputField.roll_no"
                                            class="form-control"
                                            id="roll_no"
                                            autocomplete="off"
                                        />
                                        <label for="roll_no">Roll No</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.point"
                                            class="form-control"
                                            id="point"
                                            autocomplete="off"
                                        />
                                        <label for="point">Point</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.qty"
                                            class="form-control"
                                            id="qty"
                                            autocomplete="off"
                                        />
                                        <label for="qty">Qty</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.act_qty"
                                            class="form-control"
                                            id="act_qty"
                                            autocomplete="off"
                                        />
                                        <label for="act_qty">Act Qty</label>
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
                            @click="save"
                        >
                            Save
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- end pi modal -->
        </v-app>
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
            dialog: false,
            printDialog: false,
            slip_data: {},
            inputField: {
                clr_id: null,
                shade: null,
                weight: null,
                net_weight: null,
                roll_no: null,
                point: null,
                qty: null,
                act_qty: null,
                act_width: null,
                item: null,
                master_data: null,
            },
            roll: [],
        };
    },
    created() {
        this.inputField.item = this.item;
        this.inputField.master_data = this.data.st_inspection_master;
        this.roll = Object.values(this.data.inspection_roll);
    },
    filters: {},
    props: ["data", "item"],
    mounted() {},
    methods: {
        addRoll() {
            this.dialog = true;
        },
        removeRoll(item,index) {
            console.log(this.inputField.master_data);
            if (confirm("Want to delete?")) {
                axios
                    .delete("/store_inventory/initial_inventory/roll_delete/" + item.id, { data: this.inputField.master_data })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.roll.splice(index, 1);
                        }
                    });
            }
        },
        save() {
            axios
                .post(
                    "/store_inventory/initial_inventory/roll_store",
                    this.inputField
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);
                        this.roll.push(response.data.roll_data);

                        this.inputField.clr_id = null;
                        this.inputField.shade = null;
                        this.inputField.weight = null;
                        this.inputField.net_weight = null;
                        this.inputField.roll_no = null;
                        this.inputField.point = null;
                        this.inputField.qty = null;
                        this.inputField.act_qty = null;
                        this.inputField.act_width = null;
                        this.dialog = false;
                        this.printSlip(response.data.roll_data.roll_no);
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
