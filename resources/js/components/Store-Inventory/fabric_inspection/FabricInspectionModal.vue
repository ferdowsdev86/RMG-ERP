<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width w-100" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header" style="position: sticky; top: 0; background-color: inherit; z-index: 1055;">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to BTB List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ invoice_no }} - {{ clr_name }} - 
                        <span style="font-size: 1.2em;" v-if="(typeof pi_list[0]) !== 'undefined'">
                            {{ pi_list[0].art_name }}
                        </span>
                    </h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div v-if="loader">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
                                    <div class="pageload report-section-fixed">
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
                    <div v-else class="w-100 table-responsive" style="height: calc(100vh - 150px); ">
                        <form>
                            <table class="table table-sm table-bordered table-hover table-sm roll_table" style="display: table;">
                                <thead class="sticky-top">
                                    <tr>
                                        <th scope="col" class="text-center bg-primary" style="width:20px;">
                                            Sl&nbsp;NO
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Roll&nbsp;No.
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Sup&nbsp;Roll&nbsp;No.
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Supplier Length (Yds.)
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                           Style | Order
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                            PO No
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                            PI No
                                        </th>


                                        <!-- <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Style No
                                        </th> -->

                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Actual Width
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Before Wash Length
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Length 1
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Length 2
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Length 3
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Before Wash Width
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Width 1
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Width 2
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Width 3
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Avg Length
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Avg Width
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Shrinkage Length
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Shrinkage Width
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            After Color
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Shrinkage Group
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Shade
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Remarks
                                        </th>

                                    </tr>
                                    <tr>
                                        <th scope="col" class="text-center bg-primary">
                                            
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                            
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                           
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                          
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                          
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                           
                                        </th>
                                        <th scope="col" class="text-center bg-primary">
                                        </th>


                                        <!-- <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Style No
                                        </th> -->

                                        <th scope="col" class="text-center bg-primary">
                                            
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            <input type="text" :id="'common-before-wash-length'"
                                                @input="common_before_wash_length_calc()" :name="'common-before-wash-length'"
                                               
                                                class="form-control text-center bg-white" v-model="common_before_wash_length"
                                                style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            <input type="text" :id="'common-before-wash-width'"
                                                @input="common_before_wash_width_calc()" :name="'common-before-wash-width'"
                                               
                                                class="form-control text-center bg-white" v-model="common_before_wash_width"
                                                style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>
                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                        </th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, index) in inspection_data" :key="index">
                                        <td class="text-center">
                                            {{ index + 1 }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.roll_no ?? '' }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.sup_roll_no ?? '' }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.inv_yds }}
                                        </td>
                                        <td class="text-center">
                                            <v-select :id="`order-id_${index}`" :name="`order-id_${index}`" :style="{width:'400px'}"
                                                v-model="row.order_id" :options="Object.values(order_list)" @input="setStyle(row)" label="style_order"
                                                :reduce="(order) => order.order_id" placeholder="Order No"></v-select>
                                        </td>

                                        <td class="text-center">
                                            <v-select :id="`po-id_${index}`" :name="`po-id_${index}`" :style="{width:'200px'}"
                                                v-model="row.po_id" :options="Object.values(po_list)" label="po_no"
                                                :reduce="(po) => po.po_id" placeholder="PO No"></v-select>
                                        </td>
                                        <td class="text-center">
                                            <v-select :id="`pi-id_${index}`" :name="`pi-id_${index}`" :style="{width:'200px'}"
                                                v-model="row.gi_child_id" :options="Object.values(pi_list)" label="pi_no"
                                                :reduce="(pi) => pi.id" placeholder="PI No"></v-select>
                                        </td>
                                        <!-- <td class="text-center">
                                            {{ row.stl_no }}
                                        </td> -->

                                        <td :class="row.act_width ? '' : 'table-danger'">
                                            <input type="text" :id="`actual-width_${index}`"
                                                @input="calculate_avg_length(row)" :name="`actual-width_${index}`"
                                                @keydown.up="focusPrevious($event, row, 1)"
                                                @keydown.enter="focusNext($event, row, 1)"
                                                @keydown.down="focusNext($event, row, 1)"
                                                @keydown.right="focusRight($event, row, 1)"
                                                @keydown.left="focusLeft($event, row, 1)"
                                                class="form-control text-center bg-white" v-model="row.act_width"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.before_wash_length ? '' : 'table-danger'">
                                            <input type="text" :id="`before-wash-length_${index}`"
                                                @input="calculate_avg_length(row)" :name="`before-wash-length_${index}`"
                                                @keydown.up="focusPrevious($event, row, 2)"
                                                @keydown.enter="focusNext($event, row, 2)"
                                                @keydown.down="focusNext($event, row, 2)"
                                                @keydown.right="focusRight($event, row, 2)"
                                                @keydown.left="focusLeft($event, row, 2)"
                                                class="form-control text-center bg-white" v-model="row.before_wash_length"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.length_1 ? '' : 'table-danger'">
                                            <input type="text" :id="`length-1_${index}`" :name="`length-1_${index}`"
                                                @input="length_1_input(row)" @keydown.up="focusPrevious($event, row, 3)"
                                                @keydown.enter="focusNext($event, row, 3)"
                                                @keydown.down="focusNext($event, row, 3)"
                                                @keydown.right="focusRight($event, row, 3)"
                                                @keydown.left="focusLeft($event, row, 3)"
                                                class="form-control text-center bg-white" v-model="row.length_1"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.length_2 ? '' : 'table-danger'">
                                            <input type="text" :id="`length-2_${index}`" :name="`length-2_${index}`"
                                                @input="calculate_avg_length(row)"
                                                @keydown.up="focusPrevious($event, row, 4)"
                                                @keydown.enter="focusNext($event, row, 4)"
                                                @keydown.down="focusNext($event, row, 4)"
                                                @keydown.right="focusRight($event, row, 4)"
                                                @keydown.left="focusLeft($event, row, 4)"
                                                class="form-control text-center bg-white" v-model="row.length_2"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.length_3 ? '' : 'table-danger'">
                                            <input type="text" :id="`length-3_${index}`" :name="`length-3_${index}`"
                                                @keydown.up="focusPrevious($event, row, 5)"
                                                @keydown.enter="focusNext($event, row, 5)"
                                                @keydown.down="focusNext($event, row, 5)"
                                                @keydown.right="focusRight($event, row, 5)"
                                                @keydown.left="focusLeft($event, row, 5)" @input="calculate_avg_length(row)"
                                                class="form-control text-center bg-white" v-model="row.length_3"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.before_wash_width ? '' : 'table-danger'">
                                            <input type="text" :id="`before-wash-width_${index}`"
                                                @input="calculate_avg_width(row)" :name="`before-wash-width_${index}`"
                                                @keydown.up="focusPrevious($event, row, 6)"
                                                @keydown.enter="focusNext($event, row, 6)"
                                                @keydown.down="focusNext($event, row, 6)"
                                                @keydown.right="focusRight($event, row, 6)"
                                                @keydown.left="focusLeft($event, row, 6)"
                                                class="form-control text-center bg-white" v-model="row.before_wash_width"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.width_1 ? '' : 'table-danger'">
                                            <input type="text" :id="`width-1_${index}`" :name="`width-1_${index}`"
                                                @input="width_1_input(row)" @keydown.up="focusPrevious($event, row, 7)"
                                                @keydown.enter="focusNext($event, row, 7)"
                                                @keydown.down="focusNext($event, row, 7)"
                                                @keydown.right="focusRight($event, row, 7)"
                                                @keydown.left="focusLeft($event, row, 7)"
                                                class="form-control text-center bg-white" v-model="row.width_1"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.width_2 ? '' : 'table-danger'">
                                            <input type="text" :id="`width-2_${index}`" :name="`width-2_${index}`"
                                                @keydown.up="focusPrevious($event, row, 8)"
                                                @keydown.enter="focusNext($event, row, 8)"
                                                @keydown.down="focusNext($event, row, 8)"
                                                @keydown.right="focusRight($event, row, 8)"
                                                @keydown.left="focusLeft($event, row, 8)" @input="calculate_avg_width(row)"
                                                class="form-control text-center bg-white" v-model="row.width_2"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.width_3 ? '' : 'table-danger'">
                                            <input type="text" :id="`width-3_${index}`" :name="`width-3_${index}`"
                                                @keydown.up="focusPrevious($event, row, 9)"
                                                @keydown.enter="focusNext($event, row, 9)"
                                                @keydown.down="focusNext($event, row, 9)"
                                                @keydown.right="focusRight($event, row, 9)"
                                                @keydown.left="focusLeft($event, row, 9)" @input="calculate_avg_width(row)"
                                                class="form-control text-center bg-white" v-model="row.width_3"
                                                style="width: 110px;">
                                        </td>
                                        <td class="text-center" :class="row.avg_length ? '' : 'table-danger'">
                                            {{ row.avg_length }}
                                        </td>
                                        <td class="text-center" :class="row.avg_width ? '' : 'table-danger'">
                                            {{ row.avg_width }}
                                        </td>
                                        <td class="text-center"
                                            :class="row.shrinkage_length ? '' : 'table-danger'">
                                            {{ row.shrinkage_length }}
                                        </td>
                                        <td class="text-center"
                                            :class="row.shrinkage_width ? '' : 'table-danger'">
                                            {{ row.shrinkage_width }}
                                        </td>
                                        <td class="text-center"
                                            :class="row.after_clr_id ? '' : 'table-danger'">
                                            <v-select :id="`after-clr-id_${index}`" :name="`after-clr-id_${index}`" :style="{width:'150px'}"
                                                v-model="row.after_clr_id" :options="Object.values(color)" label="clr_name"
                                                :reduce="(clr) => clr.clr_id" placeholder="After Color"></v-select>
                                        </td>
                                        <td :class="row.shrinkage_group ? '' : 'table-danger'">
                                            <input type="text" :id="`shrinkage-group_${index}`"
                                                :name="`shrinkage-group_${index}`"
                                                @keydown.up="focusPrevious($event, row, 10)"
                                                @keydown.enter="focusNext($event, row, 10)"
                                                @keydown.down="focusNext($event, row, 10)"
                                                @keydown.right="focusRight($event, row, 10)"
                                                @keydown.left="focusLeft($event, row, 10)"
                                                class="form-control text-center bg-white" v-model="row.shrinkage_group"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.shade ? '' : 'table-danger'">
                                            <input type="text" :id="`shade_${index}`" :name="`shade_${index}`"
                                                @keydown.up="focusPrevious($event, row, 11)"
                                                @keydown.enter="focusNext($event, row, 11)"
                                                @keydown.down="focusNext($event, row, 11)"
                                                @keydown.right="focusRight($event, row, 11)"
                                                @keydown.left="focusLeft($event, row, 11)"
                                                class="form-control text-center bg-white" v-model="row.shade"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.remarks ? '' : 'table-danger'">
                                            <input type="text" :id="`remarks_${index}`" :name="`remarks_${index}`"
                                                @keydown.up="focusPrevious($event, row, 12)"
                                                @keydown.enter="focusNext($event, row, 12)"
                                                @keydown.down="focusNext($event, row, 12)"
                                                @keydown.right="focusRight($event, row, 12)"
                                                @keydown.left="focusLeft($event, row, 12)"
                                                class="form-control text-center bg-white" v-model="row.remarks"
                                                style="width: 110px;">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>
                    </div>
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Close
                    </a>
                    <button type="button" class="btn btn-primary btn-sm" :disabled="loader" @click="save" tabindex="0">
                        <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "fabric_inspection",
    data() {
        return {
            loader: true,
            btnLoader:false,
            inspection_data: null,
            invoice_no: null,
            clr_name: null,
            color: [],
            order_list: [],
            po_list: [],
            pi_list: [],
            tableData: [
                {
                    column: 0,
                    input_name_prefix: null,
                },
                {
                    column: 1,
                    input_name_prefix: 'actual-width',
                },
                {
                    column: 2,
                    input_name_prefix: 'before-wash-length',
                },
                {
                    column: 3,
                    input_name_prefix: 'length-1',
                },
                {
                    column: 4,
                    input_name_prefix: 'length-2',
                },
                {
                    column: 5,
                    input_name_prefix: 'length-3',
                },
                {
                    column: 6,
                    input_name_prefix: 'before-wash-width',
                },
                {
                    column: 7,
                    input_name_prefix: 'width-1',
                },
                {
                    column: 8,
                    input_name_prefix: 'width-2',
                },
                {
                    column: 9,
                    input_name_prefix: 'width-3',
                },
                {
                    column: 10,
                    input_name_prefix: 'shrinkage-group',
                },
                {
                    column: 11,
                    input_name_prefix: 'shade',
                },
                {
                    column: 12,
                    input_name_prefix: 'remarks',
                },
            ],
            common_before_wash_length: null,
            common_before_wash_width: null,
        };
    },
    props: ["item"],

    mounted() {
    },
    created() {
        this.invoice_no = this.item.inv_no;
        this.clr_name = this.item.ref_clr_name;
        this.getFabricRollData();
    },
    computed: {},
    methods: {
        common_before_wash_length_calc(){
            Object.values(this.inspection_data).forEach(item =>{
                item.before_wash_length = this.common_before_wash_length;
                this.calculate_avg_length(item);
            });
        },
        common_before_wash_width_calc(){
            Object.values(this.inspection_data).forEach(item =>{
                item.before_wash_width = this.common_before_wash_width;
                this.calculate_avg_width(item);
            });
        },
        setStyle(row)
        {
           let order_data = this.order_list.filter(order => parseInt(order.order_id) === parseInt(row.order_id))[0];
           row.stl_id = order_data.stl_id;
        },
        getFabricRollData()
        {
            this.color      = [],
            this.order_list = [],
            this.po_list    = [],
            this.pi_list    = [],
            axios
            .get(
                "/store_inventory/inspection/fabric-inspection-entry",
                {
                    params: {
                        // challan_no: this.item.challan_no,
                        gate_in_id: this.item.gate_in_id,
                        ref_clr_name: this.item.ref_clr_name,
                        reference_clr_id: this.item.reference_clr_id,
                        reference_clr_code: this.item.reference_clr_code,
                    },
                }
            )
            .then((response) => {
                if (response.data.type === "success") {
                    this.inspection_data = response.data.inspection_data;
                    this.color = response.data.color;
                    this.order_list = response.data.order_list;
                    this.po_list = response.data.po_list;
                    this.pi_list = response.data.gate_id_details;
                    this.loader = false;
                }
            });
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



            if (index < inputs.length) {

                const current_input = event.target.name
                const current_input_prefix = current_input.split('_')[0]
                const current_input_sl = current_input.split('_')[1]
                const new_input_sl = (parseInt(current_input_sl) + 1)
                const new_input = current_input_prefix + '_' + new_input_sl
                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more row are exist !', 'error');
                }
            }
        },
        focusRight(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);


            if (index < inputs.length) {

                const current_input = event.target.name

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column + 1) {
                        new_input = val.input_name_prefix;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementsByName(new_input)[0];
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

                const current_input = event.target.name

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column - 1) {
                        new_input = val.input_name_prefix;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;

                let focusInput = document.getElementsByName(new_input)[0];
                console.log(new_input,focusInput);
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        length_1_input(row) {
            row.length_2 = row.length_3 = row.length_1;
            this.calculate_avg_length(row);
        },
        calculate_avg_length(row) {
            let avg = 0;
            avg = parseFloat(row.length_1 ? row.length_1 : 0) + parseFloat(row.length_2 ? row.length_2 : 0) + parseFloat(row.length_3 ? row.length_3 : 0);
            avg = parseFloat(avg / 3).toFixed(2);
            row.avg_length = avg;

            let shrinkageGroup = 0;
            shrinkageGroup = (((parseFloat(avg) - parseFloat(row.before_wash_length ? row.before_wash_length : 0)) / parseFloat(row.before_wash_length ? row.before_wash_length : 0)) * 100);
            row.shrinkage_length = parseFloat(shrinkageGroup).toFixed(2) + ' %';

        },
        width_1_input(row) {
            row.width_2 = row.width_3 = row.width_1;
            this.calculate_avg_width(row);
        },
        calculate_avg_width(row) {
            let avg = 0;
            avg = parseFloat(row.width_1 ? row.width_1 : 0) + parseFloat(row.width_2 ? row.width_2 : 0) + parseFloat(row.width_3 ? row.width_3 : 0);
            avg = parseFloat(avg / 3).toFixed(2);
            row.avg_width = avg;

            let shrinkageGroup = 0;
            shrinkageGroup = (((parseFloat(avg) - parseFloat(row.before_wash_width ? row.before_wash_width : 0)) / parseFloat(row.before_wash_width ? row.before_wash_width : 0)) * 100);
            row.shrinkage_width = parseFloat(shrinkageGroup).toFixed(2) + ' %';
        },
        save(event) {
            event.preventDefault();
            let self = this;
            let counter = 0;
            Object.values(self.inspection_data).forEach((item) => {
                if(!item.order_id)
                {
                    counter++;
                }
            });
            if(counter === 0)
            {
                self.btnLoader = true;
                axios
                    .post("/store_inventory/inspection/fabric-inspection-bulk-store", { inspection_data: this.inspection_data })
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        self.btnLoader = false;
                        self.$emit('hideModal');
                        // if (response.data.type === "success") {
                        //     setTimeout(function () {
                        //         window.location.href =
                        //             window.location.origin +
                        //             "/store_inventory/inspection/fabric-inspection";
                        //     }, 500);
                        // }


                    });
            }else{
                $.notify('Please select order', 'error');
            }

        },
    },
};
</script>

<style scoped>
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}

.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit;
    /* [1] */
    z-index: 1055;
    /* [2] */
}

span {
    font-size: 12px;
}
.roll_table tr>th:first-child,tr>td:first-child {
  position: sticky;
  left: 0;
  z-index: 999;
  background: white;
}
.roll_table tr>th:nth-child(2),tr>td:nth-child(2) {
  position: sticky;
  left: 42px;
  z-index: 999;
  background: white;
}
.roll_table tr>th:nth-child(3),tr>td:nth-child(3) {
  position: sticky;
  left: 136px;
  z-index: 999;
  background: white;
}
.roll_table tr>th:nth-child(4),tr>td:nth-child(4) {
  position: sticky;
  left: 217px;
  z-index: 999;
  background: white;
}

.roll_table tr:hover td:first-child,
.roll_table tr:hover td:nth-child(2),
.roll_table tr:hover td:nth-child(3),
.roll_table tr:hover td:nth-child(4)
{
    background: #deefbc !important;
}

/* .roll_table tr:nth-child(odd) td {
   background: white;
}

.roll_table tr:nth-child(even) td {
   background: white;
} */
</style>
