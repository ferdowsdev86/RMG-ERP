<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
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
                        <i class="las la-chevron-left"></i>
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
                            <!-- <a @click="printSlip(data.acc_inspection !==null?data.acc_inspection.acc_code:'')">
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
                            </a> -->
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
                                <form>
                                    <template v-for="(item,i) in data">
                                        <template v-if="item.item_name == 'Zipper' || item.item_name == 'Hidden Zipper' || item.item_name == 'Drawcord' || item.item_name == 'Draw Cord'">

                                            <table class="table table-sm table-bordered table-hover" style="display: table" :key="i">
                                                <thead>
                                                    <tr class="sticky-top">
                                                        <th scope="col" class="bg-primary text-center">Tape Color</th>
                                                        <th scope="col" class="bg-primary text-center">Size Measurement</th>
                                                        <th scope="col" class="bg-primary text-center">Teeth Color</th>
                                                        <th scope="col" class="bg-primary text-center">Puller Color</th>
                                                        <th scope="col" class="bg-primary text-center">Qty</th>
                                                        <th scope="col" class="bg-primary text-center" style="width: 105px"> Receive Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-for="(d,dk) in item.size_details">
                                                        <tr :key="dk" class="sticky-heading-2">
                                                            <td colspan="7" style="vertical-align: top !important;background:#ceebee;"> <span v-if="item.mr_buyer_b_id === '68'">{{ d.clr_name }} | {{ d.pc_nine }}</span> <span v-else>{{ d.clr_name }}</span> | PI NO: {{d.tape[0].sizes[0].pi_no ?? null }}</td>
                                                        </tr>
                                                        <template v-for="(t, tk) in d.tape">
                                                            <template v-for="(s, sk) in t.sizes">
                                                                <tr :key="dk+'_'+tk+'_'+sk">
                                                                    <td v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                        {{t.tape_color}}
                                                                    </td>
                                                                    <td class="text-center">{{s.size_length}}</td>
                                                                    <td>{{s.teeth_color}}</td>
                                                                    <td>{{s.puller_color}}</td>
                                                                    <td class="text-center">{{s.pi_qty}}</td>
                                                                    <td :class="s.receive_qty ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" class="form-control text-center bg-white" @keydown.enter="focusNext" @keydown.down="focusNext" @keydown.up="focusPrevious" @input="calc_total_receive_qty" style="width:100px;" v-model="s.receive_qty" :id="`receive_qty_${dk}_${tk}_${sk}`">
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                            <tr class="bg-primary">
                                                                <td colspan="5">Total</td>

                                                                <td class="text-center">
                                                                    {{ t.total_receive_qty }}
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </template>

                                                </tbody>
                                            </table>
                                            <table class="table table-bordered table-sm" :key="i+'_'+1">
                                                <tbody>
                                                    <tr>
                                                        <td @click="printSlip(item.acc_code)" class="text-center">
                                                            <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                                            <p>{{item.acc_code}}</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </template>
                                        <template v-else-if="item.item_name == 'Thread' || item.item_name == 'D-core'">
                                             <table class="table table-sm table-bordered table-hover" style="display: table" :key="i">
                                                <thead>
                                                    <tr class="sticky-top">
                                                        <th scope="col" class="bg-primary text-center">Color</th>
                                                        <th scope="col" class="bg-primary text-center">Shade</th>
                                                        <th scope="col" class="bg-primary text-center">Remarks</th>
                                                        <th scope="col" class="bg-primary text-center">Brand</th>
                                                        <th scope="col" class="bg-primary text-center">Tex</th>
                                                        <th scope="col" class="bg-primary text-center">Qty</th>
                                                        <th scope="col" class="bg-primary text-center" style="width: 105px"> Receive Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-for="(d,dk) in item.size_details">
                                                        <template v-for="(t, tk) in d.shades">
                                                            <template v-for="(s, sk) in t.texes">
                                                                <tr :key="dk+'_'+tk+'_'+sk">
                                                                    <td v-if="sk === 0 && tk === 0" :rowspan="d.rowSpan" style="vertical-align: top !important;background:#ceebee;">
                                                                        <template v-if="d.clr_name">
                                                                            <span v-if="item.mr_buyer_b_id === '68'">{{ d.clr_name }} | {{ d.pc_nine }}</span>
                                                                            <span v-else>{{ d.clr_name }}</span>
                                                                        </template>

                                                                    </td>
                                                                    <td class="text-center" v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                        {{t.shade_name}}
                                                                    </td>
                                                                    <td class="text-center" v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                        {{t.remarks}}
                                                                    </td>

                                                                    <td class="text-center">{{s.brand}}</td>
                                                                    <td class="text-center">{{s.tex_name}} ({{s.length}}M)</td>
                                                                    <td class="text-center">{{s.pi_qty}}</td>
                                                                    <td :class="s.receive_qty ? 'table-warning' : 'table-danger'">
                                                                        <input type="text" class="form-control text-center bg-white" @keydown.enter="focusNext" @keydown.down="focusNext" @keydown.up="focusPrevious" style="width:100px;" v-model="s.receive_qty" :id="`receive_qty_${dk}_${tk}_${sk}`">
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                    </template>

                                                </tbody>
                                            </table>
                                            <table class="table table-bordered table-sm" :key="i+'_'+1">
                                                <tbody>
                                                    <tr>
                                                        <td @click="printSlip(item.acc_code)" class="text-center">
                                                            <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                                            <p>{{item.acc_code}}</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </template>
                                        <template v-else>
                                            <template v-if="item.size_details.length">
                                                 <table class="table table-sm table-bordered table-hover m-0" style="display: table" :key="i">
                                                    <thead>
                                                        <tr class="sticky-top">
                                                            <th scope="col" class="bg-primary text-center" width="30%">Item</th>
                                                            <th scope="col" class="bg-primary text-center" width="15%" v-if="parseInt(item.depends_on) == 1 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">
                                                                Color 
                                                                <span v-if="parseInt(item.depends_on) == 5"> || PO </span>
                                                            </th>
                                                            <th scope="col" class="bg-primary text-center" width="15%" v-if="parseInt(item.depends_on) == 2 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">Size</th>
                                                            <th scope="col" class="bg-primary text-center" width="15%" v-if="parseInt(item.depends_on) == 0">Order</th>
                                                            <th scope="col" class="bg-primary text-center" width="10%">UOM</th>
                                                            <th scope="col" class="bg-primary text-center" width="10%">Qty</th>
                                                            <th scope="col" class="bg-primary text-center" width="15%"> Receive Qty</th>
                                                            <th scope="col" class="bg-primary text-center" width="20%"> Barcode</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(s,sk)  in item.size_details" :key="sk">
                                                            <td width="30%" v-if="sk === 0" :rowspan="item.rowSpan" style="vertical-align: top !important;">{{item.item_name}}</td>
                                                            <td width="15%"  v-if="parseInt(item.depends_on) == 1 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">
                                                                <template v-if="s.clr_name">
                                                                    <span v-if="item.mr_buyer_b_id === '68'">{{ s.clr_name }} | {{ s.pc_nine }}</span>
                                                                     <span v-else>{{ s.clr_name }}</span>
                                                                </template>
                                                                <span v-if="parseInt(item.depends_on) == 5"> | {{ s.po_no }}</span>
                                                            </td>
                                                            <td width="15%" class="text-center" v-if="parseInt(item.depends_on) == 2 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">{{s.size_name}}</td>
                                                            <td width="15%" class="text-center" v-if="parseInt(item.depends_on) == 0">{{s.order_code}}</td>
                                                            <td width="10%" class="text-center">{{s.uom_name}}</td>
                                                            <td width="10%" class="text-center">{{s.pi_qty}}</td>
                                                            <td width="15%" :class="s.receive_qty ? 'table-warning' : 'table-danger'">
                                                                <input type="text" class="form-control text-center bg-white" @keydown.enter="focusNext" @keydown.down="focusNext" @keydown.up="focusPrevious" v-model="s.receive_qty" :id="`receive_qty_${i}`" @input="onChangeReceiveQty(item)">
                                                            </td>
                                                            <td width="20%"  v-if="sk === 0" :rowspan="item.rowSpan" style="vertical-align: top !important;" @click="printSlip(item.acc_code)" class="text-center">
                                                                <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                                                <p>{{item.acc_code}}</p>
                                                            </td>
                                                        </tr>
                                                        <tr v-if="item.total_pi_qty > 0 && item.size_details.length > 1">
                                                            <td colspan="3"><b>Total</b></td>
                                                            <td class="text-center"><b>{{ item.total_pi_qty }}</b></td>
                                                            <td class="text-center"><b>{{ item.total_receive_pi_qty }}</b></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </template>
                                            <template v-else>
                                                <table class="table table-sm table-bordered table-hover m-0" style="display: table" :key="i">
                                                    <thead>
                                                        <tr class="sticky-top">
                                                            <th scope="col" class="bg-primary text-center" width="45%">Item</th>
                                                            <th scope="col" class="bg-primary text-center" width="10%">UOM</th>
                                                            <th scope="col" class="bg-primary text-center" width="10%">Qty</th>
                                                            <th scope="col" class="bg-primary text-center" width="15%"> Receive Qty</th>
                                                            <th scope="col" class="bg-primary text-center" width="20%"> Barcode</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td width="45%">{{item.item_name}}</td>
                                                            <td width="10%" class="text-center">{{item.uom_name}}</td>
                                                            <td width="10%" class="text-center">{{item.pi_qty}}</td>
                                                            <td width="15%" :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                <input type="text" class="form-control text-center bg-white" @keydown.enter="focusNext" @keydown.down="focusNext" @keydown.up="focusPrevious" @input="calc_total_receive_qty" v-model="item.receive_qty" :id="`receive_qty_${i}`">
                                                            </td>
                                                            <td width="20%" @click="printSlip(item.acc_code)" class="text-center">
                                                                <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                                                <p>{{item.acc_code}}</p>
                                                            </td>
                                                        </tr>
                                                        <tr v-if="i+1 === Object.keys(data).length">
                                                            <th scope="col" class="bg-primary" colspan="3">Total</th>
                                                            <th scope="col" class="bg-primary text-center"> {{ data_total_receive_qty }}</th>
                                                            <th scope="col" class="bg-primary text-center"> </th>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </template>
                                        </template>
                                    </template>
                                </form>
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
                    <a class="btn btn-primary btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="save"><i class="las la-save"></i> Save <i v-if="loading" class="fa fa-spinner fa-spin fa-fw text-white"></i></a>
                </div>
            </div>
        </div>
        <!-- roll entry -->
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
    name: "acc_entry",
    components: {
        slip_print,
    },
    data() {
        return {
            loading:false,
            printDialog: false,
            slip_data: {},
            inputField: {
                item: null,
                acc_data: null,
            },
            data_total_receive_qty: 0,
        };
    },
    created() {
        this.calc_total_receive_qty();
    },
    filters: {},
    props: ["data"],
    mounted() {},
    methods: {
        onChangeReceiveQty(items){
            var qty = 0;
            Object.values(items.size_details).forEach(item => {
                qty += parseFloat((typeof item.receive_qty !== 'undefined' && item.receive_qty !== '' && item.receive_qty !== null) ? item.receive_qty : 0);
            });
            if(qty > 0){
                items.total_receive_pi_qty = qty;
            }
        },
        calc_total_receive_qty() {
            var data_total_receive_qty = 0;
            Object.values(this.data).forEach(item => {
                if (typeof item.size_details != 'undefined' && Object.keys(item.size_details).length == 0) {
                    data_total_receive_qty += parseFloat((typeof item.receive_qty !== 'undefined' && item.receive_qty !== '' && item.receive_qty !== null) ? item.receive_qty : 0);
                }
                this.data_total_receive_qty = data_total_receive_qty;
                if (typeof item.size_details != 'undefined') {
                    Object.values(item.size_details).forEach(size_detail => {
                        if (typeof size_detail.tape != 'undefined') {
                            Object.values(size_detail.tape).forEach(tape => {
                                if (typeof tape.sizes != 'undefined') {
                                    var total_receive_qty = 0;
                                    Object.values(tape.sizes).forEach(size => {
                                        total_receive_qty += parseFloat((typeof size.receive_qty !== 'undefined' && size.receive_qty !== '' && size.receive_qty !== null) ? size.receive_qty : 0);
                                    })
                                    tape.total_receive_qty = total_receive_qty;
                                }
                            })
                        }
                    })
                }
            })
        },
        focusNext(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                inputs[index + 1].focus();
            }
        },
        focusPrevious(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                inputs[index - 1].focus();
            }
        },
        save() {
            this.loading = true;
            axios
                .post(
                    "/store_inventory/initial_inventory/acc_store",
                    {data:this.data}
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        this.loading = false;
                        this.$emit('hideModal');
                    }
                    $.notify(response.data.message,response.data.type);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        printSlip(acc_code) {
            this.printDialog = false;
            setTimeout(() => {
                this.slip_data.roll_no = acc_code;
                this.printDialog = true;
            }, 10);
        },
    },
};
</script>
