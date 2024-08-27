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
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Manual Package Entry</h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body p-0">
                                <div class="col-md-12 py-0">
                                    <div class="form-inline mb-0 px-4 pb-0 float-right">
                                        <label><b>Send To</b></label>
                                        <div class="custom-control custom-radio custom-control-inline ml-3">
                                            <input type="radio" name="send_to" id="send_to_inspection" class="custom-control-input" v-model="fields.send_status" value="inspection"/>
                                            <label class="custom-control-label cursor-pointer" for="send_to_inspection">Inspection</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" name="send_to" id="send_to_inventory" class="custom-control-input" v-model="fields.send_status" value="inventory" />
                                            <label class="custom-control-label cursor-pointer" for="send_to_inventory">Inventory</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="sticky-top">
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="white-space:nowrap;">SL</th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="white-space:nowrap;">Color Group</th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="white-space:nowrap;">Total Roll</th>
                                                <th scope="col" class="text-center bg-primary vam" colspan="2" style="white-space:nowrap;">Total Qty</th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="width:180px;">Color <i class="fa fa-refresh refresh-btn" @click="refresh_color_list" title="Refresh Color List" style="cursor: pointer;"></i></th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="width:180px;">Color Roll</th>
                                                <th scope="col" class="text-center bg-primary vam" colspan="2" style="width:180px;">Color Qty</th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="width:180px;">Already Rcv. Roll Qty.</th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="width:180px;">Already Rcv. Roll Yds.</th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="width:200px;">Order</th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2" style="white-space:nowrap;">Order Roll</th>
                                                <th scope="col" class="text-center bg-primary vam" colspan="2" style="white-space:nowrap;">Order Qty</th>
                                                <th scope="col" class="text-center bg-primary vam" rowspan="2"></th>
                                            </tr>
                                            <tr>
                                                <th scope="col" class="text-center bg-primary vam">Yds.</th>
                                                <th scope="col" class="text-center bg-primary vam">Mtr.</th>
                                                <th scope="col" class="text-center bg-primary vam">Yds.</th>
                                                <th scope="col" class="text-center bg-primary vam">Mtr.</th>
                                                <th scope="col" class="text-center bg-primary vam">Yds.</th>
                                                <th scope="col" class="text-center bg-primary vam">Mtr.</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <template v-for="(color,i) in fields.manual_colors">
                                            <template v-for="(roll_color,j) in color.colors">
                                                <tr v-for="(order,k) in roll_color.orders" :key="i+'_'+j+'_'+k">
                                                    <td class="text-center" style="white-space:nowrap;" v-if="j === 0 && k === 0" :rowspan="color.colors.reduce((n, {row}) => parseInt(n) + parseInt(row), 0)">{{ i+1 }}</td>
                                                    <td class="text-center" style="white-space:nowrap;" v-if="j === 0 && k === 0" :rowspan="color.colors.reduce((n, {row}) => parseInt(n) + parseInt(row), 0)">{{ color.clr_name }}</td>
                                                    <td class="text-center" style="white-space:nowrap;" v-if="j === 0 && k === 0" :rowspan="color.colors.reduce((n, {row}) => parseInt(n) + parseInt(row), 0)">{{ color.total_roll }}</td>
                                                    <td class="text-center" style="white-space:nowrap;" v-if="j === 0 && k === 0" :rowspan="color.colors.reduce((n, {row}) => parseInt(n) + parseInt(row), 0)">{{ color.total_roll_qty }}</td>
                                                    <td class="text-center" style="white-space:nowrap;" v-if="j === 0 && k === 0" :rowspan="color.colors.reduce((n, {row}) => parseInt(n) + parseInt(row), 0)">{{ color.total_roll_qty_mtr }}</td>
                                                    <td v-if="k===0" style="position:relative;padding-left:25px;" :rowspan="roll_color.orders.length">
                                                        <a v-if="j === 0" data-toggle="tooltip" data-placement="top"
                                                        title="" data-original-title="Add More Color"
                                                        @click="addMoreManualColor(color)">
                                                            <i class="fa fa-plus-circle text-success add-more-icon"></i>
                                                        </a>
                                                        <a v-else data-toggle="tooltip" data-placement="top"
                                                        title="" data-original-title="Remove" @click="removeManualColor(color,j)">
                                                            <i class="fa fa-minus-circle text-danger add-more-icon"></i>
                                                        </a>

                                                        <v-select v-model="roll_color.clr_id" 
                                                            style="width:200px;background:white;" :id="`item-color-${i}-${j}`" 
                                                            :options="piColors" label="label" :reduce="color=>color.value" placeholder="Select Color">

                                                        </v-select>

                                                    </td>
                                                    <td v-if="k===0" style="text-align:center;" :rowspan="roll_color.orders.length">
                                                        {{ roll_color.total_roll }}
                                                    </td>
                                                    <td v-if="k===0" style="text-align:center;" :rowspan="roll_color.orders.length">
                                                        {{ roll_color.receive_qty }}
                                                    </td>
                                                    <td v-if="k===0" style="text-align:center;" :rowspan="roll_color.orders.length">
                                                        {{ roll_color.receive_qty > 0 ? parseFloat(roll_color.receive_qty * 0.9144).toFixed(2) : '' }}
                                                    </td>
                                                        <td class="text-center">{{ roll_color.existing_roll_count }}</td>
                                                        <td class="text-center">{{ roll_color.existing_roll_yds }}</td>
                                                    <td style="position:relative;padding-left:25px;">
                                                        <a v-if="k === 0" data-toggle="tooltip" data-placement="top"
                                                        title="" data-original-title="Add More Color"
                                                        @click="addMoreManualColorStyle(roll_color)">
                                                            <i class="fa fa-plus-circle text-success add-more-icon"></i>
                                                        </a>
                                                        <a v-else data-toggle="tooltip" data-placement="top"
                                                        title="" data-original-title="Remove" @click="removeManualColorStyle(roll_color,k)">
                                                            <i class="fa fa-minus-circle text-danger add-more-icon"></i>
                                                        </a>

                                                        <v-select 
                                                            v-model="order.order_id" 
                                                            style="width:300px;background:white;" 
                                                            :id="`item-style-${i}-${j}-${k}`" 
                                                            :options="Object.values(fields.order_list)" label="order_style" 
                                                            :reduce="order=>order.order_id" 
                                                            placeholder="Select Order"
                                                            @input="setExistingRollCountAndYds(order.order_id, fields.order_list, [i,j])">

                                                        </v-select>

                                                    </td>
                                                    <td class="text-center" style="white-space:nowrap;">{{ order.total_roll }}</td>
                                                    <td class="text-center" style="white-space:nowrap;width: 100px;">
                                                        <input type="number" min="0" class="form-control text-center" readonly style="width: 100px;" :id="`item-style_yds-${i}-${j}-${k}`" v-model="order.receive_qty">
                                                    </td>
                                                    <td class="text-center" style="white-space:nowrap;width: 100px;">
                                                        <input type="number" min="0" class="form-control text-center" readonly style="width: 100px;" :id="`item-style_mtr-${i}-${j}-${k}`" :value="order.receive_qty > 0 ? parseFloat(order.receive_qty * 0.9144).toFixed(2) : ''">
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button"
                                                        :disabled="(order.order_id && roll_color.clr_id) ? false : true"
                                                        :style="(!order.order_id && !roll_color.clr_id) ? 'color:white !important;' : ''"
                                                                class="btn btn-xs btn-warning"
                                                                @click="showColorRollList(color,i,j,k)"
                                                                data-toggle="tooltip"
                                                                data-placement="top"
                                                                :title="`Show Roll List`"
                                                                data-original-title="Show Roll List">
                                                                <i class="ace-icon fa fa-th-list"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Close </a>
                    <a class="btn btn-primary btn-sm" @click="savePkgModal = true"><i class="las la-save"></i> Save</a>
                </div>
            </div>
        </div>

         <!-- Start :: Manual Color Roll List Modal -->
        <div id="splTrack-modal" v-if="manual_color_roll_dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
              class="modal fade show" style="
                  display: block;
                  padding-left: 0px;
                  background: rgba(0, 0, 0, 0.5);
                  overflow: scroll;
              " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important;margin: 50px auto;left: 0;">
                <div class="modal-content" style="height: auto !important;">
                    <div class="modal-header row m-0 bg-primary">
                            <h4 class="modal-title text-white">Roll List</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="
                                padding: 0px;
                            height: 50vh;overflow: scroll;
                            ">
                            <div class="container p-o">
                                <table class="table table-bordered table-sm table-hovered">
                                    <thead>
                                        <tr class="sticky-head">
                                            <th scope="col" class="text-center bg-primary" style="width:50px !important;">SL NO </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.roll_no" placeholder="Factory Roll No.">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.cutable_width" placeholder="Cutable Witdh">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.inv_width" placeholder="Supplier Width">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.act_width" placeholder="Actual Width">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.sup_roll_no" placeholder="Supplier Roll No.">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.inv_yds" placeholder="Length Yds">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.inv_mtr" placeholder="Length Mtr">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.lot_no" placeholder="Lot No.">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">
                                                <input type="text" class="form-control bg-white text-dark" v-model.trim="btb_filter.shade" placeholder="Shade">
                                            </th>
                                            <th scope="col" class="text-center bg-primary">Barcode</th>
                                            <th scope="col" class="text-center bg-primary" style="padding-bottom: 0px;">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAllManualRoll()' />
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(roll, i) in colorRollList" :key="i" :style="manual_color_checked_rolls.includes(roll.id) && !order_checked_rolls.includes(roll.id) ? 'background:#ffc3c3;' : ''">
                                            <td class="text-center">{{ i + 1 }}</td>
                                            <td class="text-center">{{ roll.roll_no ?? '' }}</td>
                                            <td class="text-center">
                                                <!-- <input type="text" v-model="roll.cutable_width" class="form-control text-center" :id="`cutable_width_${roll.id}`"> -->
                                                {{ roll.cutable_width }}
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="roll.inv_width" class="form-control text-center bg-white" :id="`inv_width_${roll.id}`">
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="roll.act_width" class="form-control text-center bg-white" :id="`act_width_${roll.id}`">
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="roll.sup_roll_no" class="form-control text-center bg-white" :id="`sup_roll_no_${roll.id}`">
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="roll.inv_yds" @input="convertYdsToMtr(roll)" class="form-control text-center bg-white" :id="`inv_yds_${roll.id}`">
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="roll.inv_mtr" @input="convertMtrToYds(roll)" class="form-control text-center bg-white" :id="`inv_mtr_${roll.id}`">
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="roll.lot_no" class="form-control text-center bg-white" :id="`lot_no_${roll.id}`">
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="roll.shade" class="form-control text-center bg-white" :id="`shade_${roll.id}`" :disabled="!order_checked_rolls.includes(roll.id) ? true : false">
                                            </td>
                                            <td v-if="roll.roll_no" @click="printSlip(roll)" class="text-center">
                                                <barcode :value="roll.roll_no" tag="svg"
                                                    :options="{ height: 25, width: 0.8, displayValue: false, }">
                                                </barcode>
                                            </td>
                                            <td style="text-align: center;">
                                                <input type="checkbox" :disabled="manual_color_checked_rolls.includes(roll.id) && !order_checked_rolls.includes(roll.id)" v-model="order_checked_rolls" :value="roll.id" @change="updateCheckAllManualRoll"
                                                    name="roll_no" :id="`roll_no_${roll.id}`" />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <table class="table table-borderless m-0 c-table table-sm">
                                <tbody>
                                    <tr>
                                        <td width="70%"></td>
                                        <td width="30%">
                                            <div class="form-group has-float-label m-0" style="display: flex;justify-content: space-evenly;">
                                                <label for="total_qty" >Total Qty Yds.</label>
                                                <input type="text" id="total_qty" style="width:120px;height: 30px;margin-right: 10px;" class="form-control text-right" v-model="total_roll_qty" autocomplete="off" readonly />
                                                <label for="total_qty ml-2" >Total Qty Mtr.</label>
                                                <input type="text" id="total_qty" style="width:120px;height: 30px;margin-right: 10px;" class="form-control text-right" :value="total_roll_qty > 0 ? parseFloat(total_roll_qty * 0.9144).toFixed(2) : ''" autocomplete="off" readonly />
                                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                                    @click="manual_color_roll_dialog = false">
                                                    Close
                                                </button>
                                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                                    @click="confirmSelectedRoll()">
                                                    Confirm
                                                </button>
                                            </div>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Manual Color Roll List Modal -->
        <v-dialog v-model="savePkgModal" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center">
                    <h6 class="delete_title">Are you sure to submit data?</h6>
                </v-card-title>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button text @click="savePkgBtn()" class="btn btn-success btn-sm text-white mr-5">
                        <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-check-circle"></i> Yes, Submit
                    </button>
                    <button text @click="savePkgModal = false" class="btn btn-danger btn-sm text-white mr-5">
                        <i class="fa fa-times-circle"></i> Close
                    </button>
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display: none;"></slip_print>
    </div>
</template>

<script>
import { readonly } from "vue";
import slip_print from "./SlipPrint.vue";
export default {
    name: "ManualPackageEntry",
    components: {
        slip_print,
    },
    props: ['fields','color_list'],
    data() {
        return {
            loading: false,
            btnLoader: false,
            savePkgModal: false,
            manual_color_roll_dialog: false,
            manual_group_color_index: '',
            manual_color_index: '',
            manual_color_order_index: '',
            manual_color_rolls: [],
            manual_color_checked_rolls: [],
            order_checked_rolls: [],
            isCheckAll: false,
            total_roll_qty: 0,
            btb_filter: {
                roll_no: null,
                cutable_width: null,
                inv_width: null,
                act_width: null,
                sup_roll_no: null,
                inv_yds: null,
                inv_mtr: null,
                lot_no: null,
                shade: null
            },
            slip_data: {},
            printDialog: false,
            piColors: [],
        };
    },
    computed: {
        colorRollList() {
            let resultArray = this.manual_color_rolls;
            if (this.btb_filter.sup_roll_no && this.btb_filter.sup_roll_no.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.sup_roll_no
                            ?.toLowerCase()
                            .includes(this.btb_filter.sup_roll_no.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.roll_no && this.btb_filter.roll_no.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.roll_no
                            ?.toLowerCase()
                            .includes(this.btb_filter.roll_no.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.cutable_width && this.btb_filter.cutable_width.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.cutable_width
                            ?.toLowerCase()
                            .includes(this.btb_filter.cutable_width.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.inv_width && this.btb_filter.inv_width.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.inv_width
                            ?.toLowerCase()
                            .includes(this.btb_filter.inv_width.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.act_width && this.btb_filter.act_width.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.act_width
                            ?.toLowerCase()
                            .includes(this.btb_filter.act_width.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.inv_yds && this.btb_filter.inv_yds.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.inv_yds
                            ?.toLowerCase()
                            .includes(this.btb_filter.inv_yds.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.inv_mtr && this.btb_filter.inv_mtr.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.inv_mtr
                            ?.toLowerCase()
                            .includes(this.btb_filter.inv_mtr.toLowerCase().trim())
                    );
                });
            }
            if (this.btb_filter.lot_no && this.btb_filter.lot_no.trim().length != 0) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.lot_no
                            ?.toLowerCase()
                            .includes(this.btb_filter.lot_no.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
    },
    mounted() {
        console.log('khlkjlkj')
        let params = $.param({'pi_data': this.fields.pi_data});
        axios.get("/xhr-get-color-from-pi-data?pi_data="+params)
            .then(res => {
                this.piColors = res.data;
                console.log(res.data)
            })
    },
    methods: {
        setExistingRollCountAndYds(orderId, allOrder, [a, b]) {
            this.$emit('setExistingRollCountAndYds', orderId, allOrder, [a, b])
        },
        savePkgBtn(){
            this.btnLoader = true;
            axios
                .post("/store_inventory/initial_inventory/manual_package_store", this.fields)
                .then((response) => {
                    this.btnLoader = false;
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === "success") {
                        this.savePkgModal = false;
                        this.$emit('hideModal')
                        this.$emit('rollModel', this.fields.gi_id);
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        addMoreManualColor(color)
        {
            color.colors.push({
                            clr_id:'',
                            clr_name:'',
                            receive_qty:'',
                            total_roll:'',
                            row:1,
                            orders:[{
                                order_id:'',
                                receive_qty:'',
                                total_roll:'',
                                rolls:[]
                            }]
                        });
        },
        removeManualColor(color,k)
        {
            color.colors.splice(k, 1);
        },
        addMoreManualColorStyle(roll_color)
        {
            roll_color.orders.push({
                                order_id:'',
                                receive_qty:'',
                                total_roll:'',
                                rolls:[]
                            });
            roll_color.row = parseInt(roll_color.row) + 1;
        },
        removeManualColorStyle(roll_color,k)
        {
            roll_color.orders.splice(k, 1);
            roll_color.row = parseInt(roll_color.row) - 1;
        },

        showColorRollList(color,group_color_index,color_index,order_index)
        {
            this.isCheckAll = false;
            this.manual_group_color_index = group_color_index;
            this.manual_color_index = color_index;
            this.manual_color_order_index = order_index;
            this.manual_color_rolls = color.rolls;
            this.order_checked_rolls = color.colors[color_index].orders[order_index].rolls.map(roll => roll.id);
            this.updateCheckAllManualRoll();
            this.calculateCheckedRollQty();
            this.manual_color_roll_dialog = true;
        },
        confirmSelectedRoll()
        {
            if(this.order_checked_rolls.length > 0)
            {
                this.fields.manual_colors[this.manual_group_color_index].colors[this.manual_color_index].orders[this.manual_color_order_index].rolls = [];
                this.updateColorStyleRolls();
                this.manualAllCheckedRolls();
                this.caclculateAllManualColorQty();
                this.manual_color_roll_dialog = false;
            }else{
                $.notify('Please check at least one roll','error');
            }
        },
        updateColorStyleRolls()
        {
            this.fields.manual_colors[this.manual_group_color_index].colors[this.manual_color_index].orders[this.manual_color_order_index].rolls = [];
            Object.values(this.manual_color_rolls).forEach((roll) => {
                if((this.order_checked_rolls).includes(roll.id))
                {
                    this.fields.manual_colors[this.manual_group_color_index].colors[this.manual_color_index].orders[this.manual_color_order_index].rolls.push(roll);
                }
            });
        },
        caclculateAllManualColorQty()
        {
            Object.values(this.fields.manual_colors[this.manual_group_color_index].colors).forEach((color) => {
                Object.values(color.orders).forEach((order) => {
                    order.receive_qty = order.rolls.reduce((n, {inv_yds}) => parseInt(n) + parseInt(inv_yds), 0);
                    order.total_roll  = order.rolls.length;
                });
                color.receive_qty = color.orders.reduce((n, {receive_qty}) => parseInt(n) + parseInt(receive_qty), 0);
                color.total_roll  = color.orders.reduce((n, {total_roll}) => parseInt(n) + parseInt(total_roll), 0);
            });
        },
        checkAllManualRoll()
        {
            this.isCheckAll = !this.isCheckAll;
            this.order_checked_rolls = [];
            if(this.isCheckAll)
            {
                Object.values(this.manual_color_rolls).forEach((roll) => {
                    if(!(this.manual_color_checked_rolls).includes(roll.id))
                    {
                        this.order_checked_rolls.push(roll.id);
                    }
                });
            }
            this.updateColorStyleRolls();
            this.calculateCheckedRollQty();
            this.manualAllCheckedRolls();
        },
        updateCheckAllManualRoll()
        {
            if(this.manual_color_rolls.length === this.order_checked_rolls.length){
                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
            this.updateColorStyleRolls();
            this.calculateCheckedRollQty();
            this.manualAllCheckedRolls();
        },
        convertYdsToMtr(roll){
            roll.inv_mtr = roll.inv_yds > 0 ? parseFloat(roll.inv_yds  * 0.9144).toFixed(2) : 0;
            this.calculateCheckedRollQty();
        },
        convertMtrToYds(roll){
            roll.inv_yds = roll.inv_mtr > 0 ? parseFloat(roll.inv_mtr * 1.093613).toFixed(2) : 0;
            this.calculateCheckedRollQty();
        },
        calculateCheckedRollQty()
        {
            let total_qty = 0;
            Object.values(this.manual_color_rolls).forEach((roll) => {
                if((this.order_checked_rolls).includes(roll.id))
                {
                    total_qty += parseFloat(roll.inv_yds);
                }
            });
            this.total_roll_qty = parseFloat(total_qty).toFixed(2);
        },
        manualAllCheckedRolls()
        {
            this.manual_color_checked_rolls = [];
            Object.values(this.fields.manual_colors).forEach((item) => {
                Object.values(item.colors).forEach((color) => {
                    Object.values(color.orders).forEach((order) => {
                        Object.values(order.rolls).forEach((roll) => {
                            this.manual_color_checked_rolls.push(roll.id);
                        });
                    });
                });
            });
        },
        refresh_color_list()
        {
            this.color_list = [];
            axios
                .get("/store_inventory/initial_inventory/color-list")
                .then((response) => {
                    this.color_list = response.data;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        printSlip(roll)
        {
            let color = this.fields.manual_colors[this.manual_group_color_index].colors[this.manual_color_index].clr_name;
            this.printDialog = false;
            setTimeout(() => {
                this.slip_data.roll = roll;
                this.slip_data.roll_no = roll.roll_no;
                this.slip_data.inv_yds = roll.inv_yds;
                this.slip_data.sup_roll_no = roll.sup_roll_no;
                this.slip_data.article = '';
                this.slip_data.color = color;
                this.slip_data.gate_in_data = {
                    hr_unit_short_name:this.fields.hr_unit_short_name,
                    sup_name:this.fields.sup_name,
                    inv_no:this.fields.inv_no,
                    package:this.fields.package,
                };
                this.printDialog = true;
            }, 10);
        }
    },
}
</script>

<style scoped>
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.refresh-btn{
    color: red;
    background: white;
    padding: 4px 5px;
    border-radius: 50%;
    box-shadow: 0 2px 3px rgba(0,0,0,0.5);
}
.refresh-btn:active{
    box-shadow: none;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
    z-index: 9999999;
}
.vam{
    vertical-align: middle;
}
</style>
