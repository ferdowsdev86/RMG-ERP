<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header" style="position: sticky; top: 0; background-color: inherit; z-index: 1055;">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to BTB List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ invoice_no }}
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
                            <table class="table table-sm table-bordered table-hover table-sm " style="display: table;">
                                <thead>
                                    <tr class="sticky-top">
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

                                        <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Style No
                                        </th>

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
                                            {{ row.stl_no }}
                                        </td>

                                        <td :class="row.act_width ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`actual-width_${index}`"
                                                @input="calculate_avg_length(row)" :name="`actual-width_${index}`"
                                                @keydown.up="focusPrevious($event, row, 5)"
                                                @keydown.enter="focusNext($event, row, 5)"
                                                @keydown.down="focusNext($event, row, 5)"
                                                @keydown.right="focusRight($event, row, 5)"
                                                @keydown.left="focusLeft($event, row, 5)"
                                                class="form-control text-center bg-white" v-model="row.act_width"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.before_wash_length ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`before-wash-length_${index}`"
                                                @input="calculate_avg_length(row)" :name="`before-wash-length_${index}`"
                                                @keydown.up="focusPrevious($event, row, 6)"
                                                @keydown.enter="focusNext($event, row, 6)"
                                                @keydown.down="focusNext($event, row, 6)"
                                                @keydown.right="focusRight($event, row, 6)"
                                                @keydown.left="focusLeft($event, row, 6)"
                                                class="form-control text-center bg-white" v-model="row.before_wash_length"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.length_1 ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`length-1_${index}`" :name="`length-1_${index}`"
                                                @input="length_1_input(row)" @keydown.up="focusPrevious($event, row, 7)"
                                                @keydown.enter="focusNext($event, row, 7)"
                                                @keydown.down="focusNext($event, row, 7)"
                                                @keydown.right="focusRight($event, row, 7)"
                                                @keydown.left="focusLeft($event, row, 7)"
                                                class="form-control text-center bg-white" v-model="row.length_1"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.length_2 ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`length-2_${index}`" :name="`length-2_${index}`"
                                                @input="calculate_avg_length(row)"
                                                @keydown.up="focusPrevious($event, row, 8)"
                                                @keydown.enter="focusNext($event, row, 8)"
                                                @keydown.down="focusNext($event, row, 8)"
                                                @keydown.right="focusRight($event, row, 8)"
                                                @keydown.left="focusLeft($event, row, 8)"
                                                class="form-control text-center bg-white" v-model="row.length_2"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.length_3 ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`length-3_${index}`" :name="`length-3_${index}`"
                                                @keydown.up="focusPrevious($event, row, 9)"
                                                @keydown.enter="focusNext($event, row, 9)"
                                                @keydown.down="focusNext($event, row, 9)"
                                                @keydown.right="focusRight($event, row, 9)"
                                                @keydown.left="focusLeft($event, row, 9)" @input="calculate_avg_length(row)"
                                                class="form-control text-center bg-white" v-model="row.length_3"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.before_wash_width ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`before-wash-width_${index}`"
                                                @input="calculate_avg_width(row)" :name="`before-wash-width_${index}`"
                                                @keydown.up="focusPrevious($event, row, 10)"
                                                @keydown.enter="focusNext($event, row, 10)"
                                                @keydown.down="focusNext($event, row, 10)"
                                                @keydown.right="focusRight($event, row, 10)"
                                                @keydown.left="focusLeft($event, row, 10)"
                                                class="form-control text-center bg-white" v-model="row.before_wash_width"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.width_1 ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`width-1_${index}`" :name="`width-1_${index}`"
                                                @input="width_1_input(row)" @keydown.up="focusPrevious($event, row, 11)"
                                                @keydown.enter="focusNext($event, row, 11)"
                                                @keydown.down="focusNext($event, row, 11)"
                                                @keydown.right="focusRight($event, row, 11)"
                                                @keydown.left="focusLeft($event, row, 11)"
                                                class="form-control text-center bg-white" v-model="row.width_1"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.width_2 ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`width-2_${index}`" :name="`width-2_${index}`"
                                                @keydown.up="focusPrevious($event, row, 12)"
                                                @keydown.enter="focusNext($event, row, 12)"
                                                @keydown.down="focusNext($event, row, 12)"
                                                @keydown.right="focusRight($event, row, 12)"
                                                @keydown.left="focusLeft($event, row, 12)" @input="calculate_avg_width(row)"
                                                class="form-control text-center bg-white" v-model="row.width_2"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.width_3 ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`width-3_${index}`" :name="`width-3_${index}`"
                                                @keydown.up="focusPrevious($event, row, 13)"
                                                @keydown.enter="focusNext($event, row, 13)"
                                                @keydown.down="focusNext($event, row, 13)"
                                                @keydown.right="focusRight($event, row, 13)"
                                                @keydown.left="focusLeft($event, row, 13)" @input="calculate_avg_width(row)"
                                                class="form-control text-center bg-white" v-model="row.width_3"
                                                style="width: 110px;">
                                        </td>
                                        <td class="text-center" :class="row.avg_length ? 'table-warning' : 'table-danger'">
                                            {{ row.avg_length }}
                                        </td>
                                        <td class="text-center" :class="row.avg_width ? 'table-warning' : 'table-danger'">
                                            {{ row.avg_width }}
                                        </td>
                                        <td class="text-center"
                                            :class="row.shrinkage_length ? 'table-warning' : 'table-danger'">
                                            {{ row.shrinkage_length }}
                                        </td>
                                        <td class="text-center"
                                            :class="row.shrinkage_width ? 'table-warning' : 'table-danger'">
                                            {{ row.shrinkage_width }}
                                        </td>
                                        <td class="text-center"
                                            :class="row.after_clr_id ? 'table-warning' : 'table-danger'">
                                            <v-select :id="`after-clr-id_${index}`" :name="`after-clr-id_${index}`"
                                                v-model="row.after_clr_id" :options="Object.values(color)" label="clr_name"
                                                :reduce="(clr) => clr.clr_id" placeholder="After Color"></v-select>
                                        </td>
                                        <td :class="row.shrinkage_group ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`shrinkage-group_${index}`"
                                                :name="`shrinkage-group_${index}`"
                                                @keydown.up="focusPrevious($event, row, 19)"
                                                @keydown.enter="focusNext($event, row, 19)"
                                                @keydown.down="focusNext($event, row, 19)"
                                                @keydown.right="focusRight($event, row, 19)"
                                                @keydown.left="focusLeft($event, row, 19)"
                                                class="form-control text-center bg-white" v-model="row.shrinkage_group"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.shade ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`shade_${index}`" :name="`shade_${index}`"
                                                @keydown.up="focusPrevious($event, row, 20)"
                                                @keydown.enter="focusNext($event, row, 20)"
                                                @keydown.down="focusNext($event, row, 20)"
                                                @keydown.right="focusRight($event, row, 20)"
                                                @keydown.left="focusLeft($event, row, 20)"
                                                class="form-control text-center bg-white" v-model="row.shade"
                                                style="width: 110px;">
                                        </td>
                                        <td :class="row.remarks ? 'table-warning' : 'table-danger'">
                                            <input type="text" :id="`remarks_${index}`" :name="`remarks_${index}`"
                                                @keydown.up="focusPrevious($event, row, 21)"
                                                @keydown.enter="focusNext($event, row, 21)"
                                                @keydown.down="focusNext($event, row, 21)"
                                                @keydown.right="focusRight($event, row, 21)"
                                                @keydown.left="focusLeft($event, row, 21)"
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
                        @click="$emit('hideModal')"><i class="las la-times"></i> Cancel
                    </a>
                    <button type="button" class="btn btn-primary btn-sm" :disabled="loader" @click="save" tabindex="0">
                        <i class="fa fa-save"></i> Save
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
            inspection_data: null,
            invoice_no: null,
            color: null,
            tableData: [
                {
                    column: 0,
                    input_name_prefix: null,
                },
                {
                    column: 1,
                    input_name_prefix: null,
                },
                {
                    column: 2,
                    input_name_prefix: null,
                },
                {
                    column: 3,
                    input_name_prefix: null,
                },
                {
                    column: 4,
                    input_name_prefix: null,
                },
                {
                    column: 5,
                    input_name_prefix: 'actual-width-length',
                },
                {
                    column: 6,
                    input_name_prefix: 'before-wash-length',
                },
                {
                    column: 7,
                    input_name_prefix: 'length-1',
                },
                {
                    column: 8,
                    input_name_prefix: 'length-2',
                },
                {
                    column: 9,
                    input_name_prefix: 'length-3',
                },
                {
                    column: 10,
                    input_name_prefix: 'before-wash-width',
                },
                {
                    column: 11,
                    input_name_prefix: 'width-1',
                },
                {
                    column: 12,
                    input_name_prefix: 'width-2',
                },
                {
                    column: 13,
                    input_name_prefix: 'width-3',
                },
                {
                    column: 14,
                    input_name_prefix: null,
                },
                {
                    column: 15,
                    input_name_prefix: null,
                },
                {
                    column: 16,
                    input_name_prefix: null,
                },
                {
                    column: 17,
                    input_name_prefix: null,
                },
                {
                    column: 18,
                    input_name_prefix: null,
                },
                {
                    column: 19,
                    input_name_prefix: 'shrinkage-group',
                },
                {
                    column: 20,
                    input_name_prefix: 'shade',
                },
                {
                    column: 21,
                    input_name_prefix: 'remarks',
                },
            ]
        };
    },
    props: ["item"],

    mounted() {
    },
    created() {
        axios
            .get(
                "/store_inventory/inspection/fabric-inspection-entry",
                {
                    params: {
                        challan_no: this.item.challan_no,
                        clr_id: this.item.clr_id,
                        art_id: this.item.art_id,
                    },
                }
            )
            .then((response) => {
                if (response.data.type === "success") {
                    this.inspection_data = response.data.inspection_data;
                    this.invoice_no = response.data.invoice_no;
                    this.color = response.data.color;
                    this.loader = false;
                } else {
                    this.inspection_data = null;
                    this.invoice_no = null;
                    this.color = null;
                    this.loader = false;
                }
            });
    },
    computed: {},
    methods: {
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
            axios
                .post("/store_inventory/inspection/fabric-inspection-bulk-store", { inspection_data: this.inspection_data })
                .then(function (response) {
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            window.location.href =
                                window.location.origin +
                                "/store_inventory/inspection/fabric-inspection";
                        }, 500);
                    }

                    $.notify(response.data.message, response.data.type);
                });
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
</style>
