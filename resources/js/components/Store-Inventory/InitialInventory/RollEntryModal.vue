<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Freight Certificate">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body p-0">
                                <template v-if="parseInt(inspection.gi_type) === 2">
                                    <v-tabs v-model="tab" background-color="cyan">
                                        <v-tab v-for="(item, key) in data" :key="item.ref_code"
                                            @click="setActive(key); selected_index_item = key;">
                                            {{ item.reference_clr_name }}
                                        </v-tab>
                                    </v-tabs>
                                    <v-tabs-items v-model="tab">
                                        <v-tab-item v-for="(item, h) in data" :key="item.ref_code">
                                            <v-card flat>
                                                <div class="w-100 table-responsive"
                                                    style="height: calc(100vh - 262px); z-index: 0;margin-top:5px;">
                                                    <form>
                                                        <table class="table table-sm table-bordered table-hover table-sm"
                                                            style="display: table;">
                                                            <thead>
                                                                <tr class="sticky-top">
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width:20px;">
                                                                        Sl&nbsp;NO
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Factory Roll No.
                                                                    </th>

                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Cutable Witdh
                                                                    </th>

                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Supplier Width
                                                                        <!-- <input type="text" class="form-control"> -->
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Actual Width
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        <input
                                                                            v-model="filter_supplier_roll_no[parseInt(selected_index_item)]"
                                                                            type="text" name="filter"
                                                                            id="filter_supplier_roll_no"
                                                                            class="form-control" autocomplete="off"
                                                                            placeholder="Supplier Roll No."
                                                                            :readonly="Object.keys(item.rolls).length == 0"
                                                                            style="background: aliceblue;" />
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        <input
                                                                            v-model="filter_supplier_length[parseInt(selected_index_item)]"
                                                                            type="text" name="filter"
                                                                            id="filter_supplier_length" class="form-control"
                                                                            autocomplete="off"
                                                                            placeholder="Supplier Length (Yds./Mtr.)"
                                                                            :readonly="Object.keys(item.rolls).length == 0"
                                                                            style="background: aliceblue;" />
                                                                    </th>
                                                                    <!-- <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                                                    Actual Length
                                                                </th> -->
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        LOT NO
                                                                    </th>

                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Barcode
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(roll, i) in get_roll_item"
                                                                    :class="roll.barcode_status == '1' ? 'bg-success' : ''"
                                                                    :key="item.ref_code + '_' + h + '_' + i">
                                                                    <td class="text-center">
                                                                        {{ i + 1 }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ roll.roll_no ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ roll.cutable_witdh }}
                                                                    </td>

                                                                    <td
                                                                        :class="roll.inv_width ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`inv-width_${h}${i}`"
                                                                            :name="`invWidth${item.ref_code}_${h}${i}`"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.inv_width"
                                                                            @keydown.enter="focusNext($event, roll, '1')"
                                                                            @keydown.down="focusNext($event, roll, '1')"
                                                                            @keydown.up="focusPrevious($event, roll, '1')"
                                                                            @keydown.right="focusRight($event, roll, 1)"
                                                                            @keydown.left="focusLeft($event, roll, 1)">
                                                                    </td>

                                                                    <td
                                                                        :class="roll.act_width ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`act-width_${h}${i}`"
                                                                            :name="`actWidth${item.ref_code}_${h}${i}`"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.act_width"
                                                                            @keydown.enter="focusNext($event, roll, '2')"
                                                                            @keydown.down="focusNext($event, roll, '2')"
                                                                            @keydown.up="focusPrevious($event, roll, '2')"
                                                                            @keydown.right="focusRight($event, roll, 2)"
                                                                            @keydown.left="focusLeft($event, roll, 2)">
                                                                    </td>
                                                                    <td
                                                                        :class="roll.sup_roll_no ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`sup-roll-no_${h}${i}`"
                                                                            :name="`supRollNo${item.ref_code}_${h}${i}`"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.sup_roll_no"
                                                                            @keydown.enter="focusNext($event, roll, '3')"
                                                                            @keydown.down="focusNext($event, roll, '3')"
                                                                            @keydown.up="focusPrevious($event, roll, '3')"
                                                                            @keydown.right="focusRight($event, roll, 3)"
                                                                            @keydown.left="focusLeft($event, roll, 3)">
                                                                    </td>
                                                                    <td
                                                                        :class="roll.inv_yds ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`inv-yds_${h}${i}`"
                                                                            :name="`invYds${item.ref_code}_${h}${i}`"
                                                                            @input="setActYds(roll)"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.inv_yds"
                                                                            @keydown.enter="focusNext($event, roll, '4')"
                                                                            @keydown.down="focusNext($event, roll, '4')"
                                                                            @keydown.up="focusPrevious($event, roll, '4')"
                                                                            @keydown.right="focusRight($event, roll, 4)"
                                                                            @keydown.left="focusLeft($event, roll, 4)">
                                                                    </td>
                                                                    <td
                                                                        :class="roll.lot_no ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`lot-no_${i}`"
                                                                            :name="`lotNo${item.ref_code}_${i}`"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.lot_no"
                                                                            @keydown.enter="focusNext($event, roll, '5')"
                                                                            @keydown.down="focusNext($event, roll, '5')"
                                                                            @keydown.up="focusPrevious($event, roll, '5')"
                                                                            @keydown.right="focusRight($event, roll, 5)"
                                                                            @keydown.left="focusLeft($event, roll, 5)">
                                                                    </td>
                                                                    <td v-if="roll.roll_no"
                                                                        @click="printSlip(roll.roll_no, roll, item.art_name, item.composition, item.reference_clr_name ? item.reference_clr_name : '' + item.clr_name ? item.clr_name : '');"
                                                                        class="text-center">
                                                                        <barcode :value="roll.roll_no" tag="svg"
                                                                            :options="{ height: 25, width: 0.8, displayValue: false, }">
                                                                        </barcode>
                                                                    </td>
                                                                    <td v-else></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </form>
                                                </div>
                                            </v-card>
                                        </v-tab-item>
                                    </v-tabs-items>
                                </template>
                                <template v-else>
                                    <v-tabs v-model="tab" background-color="cyan">
                                        <v-tab v-for="(item, data_i) in data" :key="item.color.clr_name"
                                            @click="selected_index_item = data_i">

                                            {{ item.color.item_name ? item.color.item_name : 'N/A' }}-
                                            ({{ item.color.reference_clr_name }}
                                            {{ item.color.clr_name ? item.color.clr_name : 'N/A' }}
                                            )-
                                            ({{ item.color.article_name ? item.color.article_name : 'N/A' }})
                                        </v-tab>
                                    </v-tabs>

                                    <v-tabs-items v-model="tab">
                                        <v-tab-item v-for="(item, data_i) in data" :key="item.color.clr_name">
                                            <v-card flat>
                                                <div class="w-100 table-responsive"
                                                    style="height: calc(100vh - 262px); z-index: 0;margin-top:5px;">
                                                    <form>
                                                        <table class="table table-sm table-bordered table-hover table-sm"
                                                            style="display: table;">
                                                            <thead>
                                                                <tr class="sticky-top">
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width:20px;">
                                                                        Sl&nbsp;NO
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Factory Roll No.
                                                                    </th>

                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Cutable Witdh
                                                                    </th>

                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Supplier Width
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Actual Width
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">

                                                                        <input
                                                                            v-model="filter_supplier_roll_no[parseInt(selected_index_item)]"
                                                                            type="text" name="filter"
                                                                            id="filter_supplier_roll_no"
                                                                            class="form-control" autocomplete="off"
                                                                            placeholder="Supplier Roll No."
                                                                            :readonly="Object.keys(item.rolls).length == 0"
                                                                            style="background: aliceblue;" />
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        <input
                                                                            v-model="filter_supplier_length[parseInt(selected_index_item)]"
                                                                            type="text" name="filter"
                                                                            id="filter_supplier_length" class="form-control"
                                                                            autocomplete="off"
                                                                            placeholder="Supplier Length (Yds./Mtr.)"
                                                                            :readonly="Object.keys(item.rolls).length == 0"
                                                                            style="background: aliceblue;" />
                                                                    </th>
                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        LOT NO
                                                                    </th>
                                                                    <!-- <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                                                    Actual Length
                                                                </th> -->

                                                                    <th scope="col" class="text-center bg-primary"
                                                                        style="width: 110px;">
                                                                        Barcode
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(roll, i) in get_roll_item"
                                                                    :class="roll.barcode_status == '1' ? 'bg-success' : ''"
                                                                    :key="item.color.clr_name + '_' + i">
                                                                    <td class="text-center">
                                                                        {{ i + 1 }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ roll.roll_no ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ roll.cutable_witdh }}
                                                                    </td>

                                                                    <td
                                                                        :class="roll.inv_width ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`inv-width_${i}`"
                                                                            :name="`invWidth${item.color.clr_name}_${i}`"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.inv_width"
                                                                            @keydown.enter="focusNext($event, roll, '1')"
                                                                            @keydown.down="focusNext($event, roll, '1')"
                                                                            @keydown.up="focusPrevious($event, roll, '1')"
                                                                            @keydown.right="focusRight($event, roll, 1)"
                                                                            @keydown.left="focusLeft($event, roll, 1)">
                                                                    </td>

                                                                    <td
                                                                        :class="roll.act_width ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`act-width_${i}`"
                                                                            :name="`actWidth${item.color.clr_name}_${i}`"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.act_width"
                                                                            @keydown.enter="focusNext($event, roll, '2')"
                                                                            @keydown.down="focusNext($event, roll, '2')"
                                                                            @keydown.up="focusPrevious($event, roll, '2')"
                                                                            @keydown.right="focusRight($event, roll, 2)"
                                                                            @keydown.left="focusLeft($event, roll, 2)">
                                                                    </td>
                                                                    <td
                                                                        :class="roll.sup_roll_no ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`sup-roll-no_${i}`"
                                                                            :name="`supRollNo${item.color.clr_name}_${i}`"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.sup_roll_no"
                                                                            @keydown.enter="focusNext($event, roll, '3')"
                                                                            @keydown.down="focusNext($event, roll, '3')"
                                                                            @keydown.up="focusPrevious($event, roll, '3')"
                                                                            @keydown.right="focusRight($event, roll, 3)"
                                                                            @keydown.left="focusLeft($event, roll, 3)">
                                                                    </td>
                                                                    <td
                                                                        :class="roll.inv_yds ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`inv-yds_${i}`"
                                                                            :name="`invYds${item.color.clr_name}_${i}`"
                                                                            @input="setActYds(roll)"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.inv_yds"
                                                                            @keydown.enter="focusNext($event, roll, '4')"
                                                                            @keydown.down="focusNext($event, roll, '4')"
                                                                            @keydown.up="focusPrevious($event, roll, '4')"
                                                                            @keydown.right="focusRight($event, roll, 4)"
                                                                            @keydown.left="focusLeft($event, roll, 4)">
                                                                    </td>
                                                                    <td
                                                                        :class="roll.lot_no ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" :id="`lot-no_${i}`"
                                                                            :name="`lotNo${item.color.clr_name}_${i}`"
                                                                            class="form-control text-center bg-white"
                                                                            v-model="roll.lot_no"
                                                                            @keydown.enter="focusNext($event, roll, '5')"
                                                                            @keydown.down="focusNext($event, roll, '5')"
                                                                            @keydown.up="focusPrevious($event, roll, '5')"
                                                                            @keydown.right="focusRight($event, roll, 5)"
                                                                            @keydown.left="focusLeft($event, roll, 5)">
                                                                    </td>
                                                                    <!-- <td :class="roll.act_yds ? 'table-warning' : 'table-danger'">
                                                                    <input type="text" :id="`act_yds_${i}`" class="form-control text-center bg-white" v-model="roll.act_yds">
                                                                </td> -->
                                                                    <td v-if="roll.roll_no"
                                                                        @click="printSlip(roll.roll_no, roll, item.color.article_name,'', item.color.reference_clr_name ? item.color.reference_clr_name : '' + item.color.clr_name ? item.color.clr_name : '');"
                                                                        class="text-center">
                                                                        <barcode :value="roll.roll_no" tag="svg"
                                                                            :options="{ height: 25, width: 0.8, displayValue: false, }">
                                                                        </barcode>
                                                                    </td>
                                                                    <td v-else></td>

                                                                    <!-- <td style="text-align: center;">
                                                                    <a type="button" class="btn btn-xs btn-outline-danger"
                                                                        @click="removeRoll(roll_item,index)">
                                                                        <i class="ace-icon fa fa-trash"> </i>
                                                                    </a>
                                                                </td> -->
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </form>
                                                </div>
                                            </v-card>
                                        </v-tab-item>
                                    </v-tabs-items>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="form-group">
                        <div class="form-group has-float-label">
                            <input type="text" v-model="total_supplier_length" class="form-control"
                                id="total_supplier_length" autocomplete="off" readonly />
                            <label for="total_supplier_length">Total Supplier Length</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="all_print" v-model="wantAllPrint">
                            <label class="custom-control-label" for="all_print">I Want to print all barcode at a
                                time.</label>
                        </div>
                    </div>
                    <a class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Cancel </a>
                    <a class="btn btn-primary btn-sm" @click="save"> <i v-if="loading"
                            class="fa fa-spinner fa-spin fa-fw text-white"></i><i v-else class="las la-save"></i> Save</a>
                    <a class="btn btn-success btn-sm" @click="printAllSlip"><i class="las la-print"></i> Print</a>
                </div>
            </div>
        </div>

        <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display: none;"></slip_print>
        <all-roll-slip-print :item="data[selected_index_item]" :gate_in_data="gate_in_data" :gi_type="inspection.gi_type" v-if="allPrint" class="slippart"
            style="display: none;" />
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
            tab: 0,
            dialog: false,
            printDialog: false,
            allPrint: false,
            loading: false,
            slip_data: {},
            wantAllPrint: false,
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
            tableData: [
                {
                    column: 0,
                    input_id_prefix: null,
                },
                {
                    column: 1,
                    input_id_prefix: 'inv-width',
                },
                {
                    column: 2,
                    input_id_prefix: 'act-width',
                },
                {
                    column: 3,
                    input_id_prefix: 'sup-roll-no',
                },
                {
                    column: 4,
                    input_id_prefix: 'inv-yds',
                },
                {
                    column: 5,
                    input_id_prefix: 'lot-no',
                },
            ],
            filter_supplier_roll_no: [],
            filter_supplier_length: [],
            selected_index_item: 0,
            total_supplier_length: 0,
            gate_in_data: null,
        };
    },
    computed: {
        get_roll_item: {
            get() {
                let filtered_rolls = this.data[parseInt(this.selected_index_item)].rolls;

                if (this.filter_supplier_roll_no[parseInt(this.selected_index_item)] && this.filter_supplier_roll_no[parseInt(this.selected_index_item)].trim().lenght != 0) {
                    filtered_rolls = filtered_rolls.filter((value) => {
                        return value.sup_roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter_supplier_roll_no[parseInt(this.selected_index_item)].trim().toLowerCase().trim()
                            );
                    });
                }
                if (this.filter_supplier_length[parseInt(this.selected_index_item)] && this.filter_supplier_length[parseInt(this.selected_index_item)].trim().lenght != 0) {
                    filtered_rolls = filtered_rolls.filter((value) => {
                        return value.inv_yds
                            ?.toLowerCase()
                            .includes(
                                this.filter_supplier_length[parseInt(this.selected_index_item)].trim().toLowerCase().trim()
                            );
                    });
                }
                this.calc_total_supplier_length();
                return filtered_rolls;
            },
            set(data_i) {
                this.selected_index_item = parseInt(data_i);
            }
        },
    },
    created() {
        this.tab = 0;
        console.log('tab created = ' + this.tab);
        this.gate_in_data = this.gate_data;
        // this.inputField.item = this.item;
        // this.inputField.master_data = this.data.st_inspection_master;
        // this.roll = Object.values(this.data.inspection_roll);
    },
    updated() {
        // this.tab = 0;
        //console.log(this.tab)
    },
    filters: {},
    props: ["data", "fields", "inspection", "gate_data"],
    mounted() {
        this.tab = 0;
        console.log('tab mounted = ' + this.tab);
    },
    methods: {
        calc_total_supplier_length() {
            let total_supplier_length = 0;
            Object.values(this.data[parseInt(this.selected_index_item)].rolls).forEach(roll => {
                total_supplier_length += parseFloat((typeof roll.inv_yds !== 'undefined' && roll.inv_yds !== '' && roll.inv_yds !== null) ? roll.inv_yds : 0);
            });
            this.total_supplier_length = total_supplier_length;
        },
        setActive(index) {
            Object.values(this.data).forEach((item, key) => {
                item.active = key === index ? true : false;
            });
        },
        setActYds(roll) {
            roll.act_yds = roll.inv_yds ? roll.inv_yds : '';
            this.calc_total_supplier_length();
        },
        focusPrevious(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);



            if (index < inputs.length) {

                const current_input = event.target.name
                const current_input_prefix = current_input.split('_')[0]
                const current_input_sl = current_input.split('_')[1]
                const new_input_sl = (parseInt(current_input_sl) - 1)
                const new_input = current_input_prefix + '_' + new_input_sl
                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more row are exist !', 'error');
                }
            }
        },
        focusNext(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            // if (column == '4') {
            //     if (roll.roll_no && this.wantAllPrint === false) {
            //         this.printSlip(roll.roll_no, roll);
            //     }
            // }

            /*if (index < inputs.length) {
                if (column == '3') {
                    inputs[index + 1].focus();

                } else if (column == '4') {
                    inputs[index + 3].focus();
                }
            }*/

            if (index < inputs.length) {
                if (column == '5') {
                    inputs[index + 5] ? inputs[index + 5].focus() : $.notify('No more roll are exist !', 'error');
                } else {
                    const current_input = event.target.name
                    const current_input_prefix = current_input.split('_')[0]
                    const current_input_sl = current_input.split('_')[1]
                    const new_input_sl = (parseInt(current_input_sl) + 1)
                    const new_input = current_input_prefix + '_' + new_input_sl
                    let focusInput = document.getElementsByName(new_input)[0];
                    if (focusInput) {
                        focusInput.focus()
                    } else {
                        $.notify('No more roll are exist !', 'error');
                    }
                }
            }
        },
        focusRight(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);

            if (index < inputs.length) {

                const current_input = event.target.id


                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column + 1) {
                        new_input = val.input_id_prefix;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementById(new_input);
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        focusLeft(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);


            if (index < inputs.length) {

                const current_input = event.target.id

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column - 1) {
                        new_input = val.input_id_prefix;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementById(new_input);
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        save() {
            this.loading = true;
            axios
                .post("/store_inventory/initial_inventory/roll_store",
                    {
                        data: this.data,
                        fields: this.fields,
                        inspection: this.inspection
                    }
                )
                .then((response) => {
                    this.loading = false;
                    if (response.data.type === "success") {

                        // this.$emit('hideModal');
                        this.roll_entry_modal(this.fields.id);
                    }
                    $.notify(response.data.message, response.data.type);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        roll_entry_modal(gate_in_id) {
            this.rollEntryData = {};
            // this.inspection_data = {};
            // this.fields.id = gate_in_id;
            axios
                .get("/store_inventory/initial_inventory/get_roll_info/" +
                    gate_in_id
                )
                .then((response) => {
                    console.log(this.tab)
                    if (response.data.type == "success") {
                        //this.rollEntryModal = true;
                        this.rollEntryData = response.data.roll_data;
                        this.gate_in_data = response.data.gate_in_data;
                        //this.inspection_data = response.data.inspection_master;
                        // this.rollEntrySelectedItem = item;
                    }
                });
        },
        printSlip(roll_no, roll, article, composition, color) {
            this.printDialog = false;
            roll.barcode_status = '1';
            // roll.article = article;
            // roll.composition = composition;
            this.updateBarcodeStatus(roll);
            setTimeout(() => {
                this.slip_data.roll = roll;
                this.slip_data.roll_no = roll_no;
                this.slip_data.inv_yds = roll.inv_yds;
                this.slip_data.sup_roll_no = roll.sup_roll_no;
                this.slip_data.article = article;
                this.slip_data.color = color;
                this.slip_data.gate_in_data = this.gate_in_data;
                this.printDialog = true;
            }, 10);
        },
        async updateBarcodeStatus(roll) {
            await axios
                .post(
                    "/store_inventory/initial_inventory/update_barcode_status",
                    roll
                )
                .then(function (response) {

                    console.log(response.data.message, response.data.type);
                });
        },
        printAllSlip() {
            this.allPrint = true
            setTimeout(() => {
                this.allPrint = false;
            }, 10);
        }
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
    z-index: 99999;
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

.v-tabs-slider-wrapper {
    color: #0796a5 !important;
}

.v-tabs:not(.v-tabs--vertical) .v-tab {
    white-space: nowrap !important;
}
</style>
