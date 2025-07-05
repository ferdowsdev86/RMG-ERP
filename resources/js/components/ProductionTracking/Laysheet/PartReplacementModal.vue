<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="hideModalConfirm()" >
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                LS-{{ item.id }} Laysheet Part Replacement</h5>
                        </div>
                        <div class="col-md-4 text-right"
                            style="display: flex;justify-content: end;align-items: center;">
                            <button type="button" class="btn btn-sm btn-outline-danger mr-2"
                                @click="hideModalConfirm()">
                                <i class="fa fa-times-circle" aria-hidden="true"></i> Close
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-primary" @click="save()"
                                :disabled="btnDisable">
                                <i v-if="btnLoader" class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                                <i v-else class="fa fa-floppy-o" aria-hidden="true"></i> Save
                            </button>

                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div v-if="loading" class="animationLoading row">
                        <div id="container-loader">
                            <div id="one"></div>
                            <div id="two"></div>
                            <div id="three"></div>
                        </div>
                        <div id="four"></div>
                        <div id="five"></div>
                        <div id="six"></div>
                        <div id="seven"></div>
                    </div>
                    <div class="" id="printArea" v-else>
                        <div class="modal-body row" style="padding: 10px 0 0 0;">
                            <div class="col-md-12 heading-table py-0">
                                <table class="table table-borderless table-sm mb-0 table-heading" style="width:100%;">
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;" colspan="8">
                                                <b
                                                    style="text-transform: uppercase;font-size: 16px !important;">{{ item.hr_unit_name }}</b><br>
                                                <b style="text-transform: uppercase;font-size: 14px !important;">Part
                                                    Replacement</b>
                                                <br><br>
                                                <b
                                                    style="border: 2px solid black;padding: 0px 15px; border-radius: 5px;margin-top: 5px;">{{ parseInt(item.shade_type) === 1 ? 'TWILL' : 'COT' }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" style="height: 15px;"></td>
                                        </tr>
                                        <tr>
                                            <td><b>BUYER</b></td>
                                            <td><b>:</b>
                                                {{ $parent.attributes.buyers[item.mr_buyer_b_id]?.b_shortname }}</td>
                                            <td><b>ORDER</b></td>
                                            <td><b>:</b>
                                                {{ JSON.parse(item.order_data).length > 0 ? JSON.parse(item.order_data).map(r => r.order_code).join(', ') : '' }}
                                            </td>
                                            <td><b>QTY</b></td>
                                            <td><b>:</b> {{ item.clr_qty }}</td>
                                            <td><b>DATE</b></td>
                                            <td><b>:</b> {{ item.laysheet_date }}</td>
                                        </tr>
                                        <tr>

                                            <td><b>COLOR</b></td>
                                            <td><b>:</b>
                                                {{ JSON.parse(item.clr_data).length > 0 ? (parseInt(item.mr_buyer_b_id) === 68 ? JSON.parse(item.clr_data).map(c => c.clr_addt_name).join(', ') : JSON.parse(item.clr_data).map(c => c.clr_name).join(', ') ): '' }}
                                            </td>
                                            <td><b>CUTTING NO</b></td>
                                            <td><b>:</b> {{ item.cut_no }}</td>
                                            <td><b>TABLE</b></td>
                                            <td><b>:</b>
                                                {{ item.cp_table_id ? $parent.attributes.cutting_tables[item.cp_table_id].type : null }}
                                            </td>
                                            <td><b>MARKER NO</b></td>
                                            <td><b>:</b> {{ item.marker_no }}</td>
                                        </tr>
                                        <tr>


                                            <td><b>MARKER WIDTH</b></td>
                                            <td><b>:</b> {{ item.marker_width }}</td>
                                            <td><b>MARKER LENGTH</b></td>
                                            <td><b>:</b> {{ item.marker_length_yds }}Y{{ item.marker_length_inch }}"
                                            </td>
                                            <td><b>LAY LENGTH</b></td>
                                            <td><b>:</b> {{ item.lay_length_yds }}Y{{ item.lay_length_inch }}"</td>
                                            <td><b>PATTERN GROUP</b></td>
                                            <td><b>:</b>{{ item.pattern_group }}</td>
                                        </tr>
                                        <tr>

                                            <td><b>S.G. GROUP</b></td>
                                            <td><b>:</b> {{ JSON.parse(item.sg_group).sort().join('+') }}</td>
                                            <td><b>MARKER EFFICIENCY</b></td>
                                            <td><b>:</b> {{ item.marker_efficiency }}</td>
                                            <td><b>PARIMETER</b></td>
                                            <td><b>:</b> {{ item.parimeter }}</td>
                                            <td><b>TOTAL CUT QTY</b></td>
                                            <td><b>:</b> {{ item.total_fabric_cutting_qty }}</td>


                                        </tr>
                                        <tr>
                                            <td><b>STYLE</b></td>
                                            <td colspan="3"><b>:</b> {{ item.gsl_style ? item.gsl_style :  item.stl_no+' '+item.se_name }}</td>
                                            <td><b>STYLE DESCRIPTION</b></td>
                                            <td colspan="3"><b>:</b> {{ item.stl_description }}</td>

                                        </tr>
                                    </tbody>
                                </table>
                                <br>
                                <div class="row">
                                    <div class="col-md-3 col-sm-3">
                                        <div class="form-group has-float-label has-required">
                                            <v-select v-model="fields.part" multiple :options="parts" id="part"
                                                placeholder="Search Part ..."></v-select>
                                            <label for="part">Part</label>
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-lg-1 col-sm-2">
                                        <div class="form-group has-float-label">
                                            <input type="number" v-model="fields.panel_no" class="form-control"
                                                id="panel_no" />
                                            <label for="panel_no">Panel No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-sm-2">
                                        <div class="form-group has-float-label has-required">
                                            <input type="number" v-model="fields.total_panel" class="form-control">
                                            <label for="shade">Total Panel</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-sm-2">
                                        <div class="form-group has-float-label has-required">
                                            <input type="number" v-model="fields.defect_panel" class="form-control">
                                            <label for="shade">Defect Panel</label>
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-lg-1 col-sm-2">
                                        <div class="form-group has-float-label">
                                            <input type="number" :value="(parseFloat(fields.total_panel) > 0 ? ((parseFloat(fields.defect_panel)/parseFloat(fields.total_panel))*100).toFixed(2) : 0)"  class="form-control">
                                            <label for="shade">Defect (%)</label>
                                        </div>
                                    </div>

                                </div>
                                <table class="table table-bordered table-sm" id="cut-table" border="1"
                                    style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th colspan="9" style="text-align: center;"><b>Size</b></th>
                                            <th colspan="2" v-for="(size,i) in sizes" :key="i"
                                                style="text-align: center;"><b>{{ size }}</b></th>
                                        </tr>
                                        <tr>
                                            <th style="text-align: center;text-transform: uppercase;"><b>Roll No</b></th>
                                            <th style="text-align: center;text-transform: uppercase;"><b>Shade</b></th>
                                            <th style="text-align: center;text-transform: uppercase;"><b>Shrinkage</b></th>
                                            <th style="text-align: center;text-transform: uppercase;"><b>Used Qty (Yds)</b></th>
                                            <th style="text-align: center;text-transform: uppercase;"><b>End Bit (Yds)</b></th>
                                            <th style="text-align: center;text-transform: uppercase;"><b>No Of Lay</b></th>
                                            <th style="text-align: center;text-transform: uppercase;"><b>New Roll</b></th>
                                            <th style="text-align: center;text-transform: uppercase;"><b>Total Replaced (Yds)</b></th>
                                            <!-- <th style="text-align: center;text-transform: uppercase;width:85px;"><b>Defect Panel</b></th> -->
                                            <th style="text-align: center;text-transform: uppercase;width:85px;"><b>Replaced Qty (Yds)</b></th>

                                            <template v-for="(size,i) in sizes">
                                                <th :key="i+'_start'"
                                                    style="text-align: center;text-transform: uppercase;"><b>Start</b>
                                                </th>
                                                <th :key="i+'_end'"
                                                    style="text-align: center;text-transform: uppercase;"><b>End</b>
                                                </th>
                                            </template>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(roll,i) in filteredRolls">
                                            <tr :key="i" >
                                                <td style="text-align: center;">{{ roll.roll_no }}</td>
                                                <td style="text-align: center;">{{ roll.shade }}</td>
                                                <td style="text-align: center;">{{ roll.shrinkage }}</td>
                                                <td style="text-align: center;">{{ roll.used_qty }}</td>
                                                <td style="text-align: center;">{{ roll.stock_qty }}</td>
                                                <td style="text-align: center;">{{ roll.lay }}</td>

                                                <td style="text-align: center;white-space: nowrap;">
                                                    <span v-if="!roll.extra_roll_no" @click="showRollModal(roll,i)"><i
                                                            class="fa fa-plus-square text-primary"></i> Use New Roll</span>
                                                    <span @click="showRollModal(roll,i)" class="text-primary" v-else>
                                                        {{ roll.extra_roll_no }}
                                                        {{ parseFloat(roll.extra_roll_qty) > 0 ? '('+roll.extra_roll_qty+' Yds)' : null }} <i class="fa fa-times-circle" @click="RemoveExtraRoll(roll)"></i>
                                                    </span>
                                                </td>
                                                <td style="text-align: center;background: #e2ffe2;">{{ roll.total_replaced_qty }}</td>
                                                <!-- <td style="text-align: center;">
                                                    <div class="d-flex">
                                                        <button type="button"
                                                        class="btn btn-outline-danger btn-sm"
                                                        @click="(roll.defect_panel > 0 ? roll.defect_panel-- : 0);calculateQty(roll)"
                                                        :disabled="parseInt(roll.defect_panel) === 0 ? true : false"><i
                                                        class="fa fa-chevron-down"></i></button>
                                                        <input type="number" v-model="roll.defect_panel"
                                                        @input="calculateQty(roll)" class="form-control text-center"
                                                        style="width: 85px;margin: 0 3px;" />
                                                        <button type="button"
                                                        class="btn btn-outline-success btn-sm"
                                                        @click="roll.defect_panel++;calculateQty(roll)"><i
                                                        class="fa fa-chevron-up"></i></button>
                                                    </div>
                                                </td> -->
                                                <td style="text-align: center;">
                                                    <input type="number" v-model="roll.replaced_qty"
                                                        @input="checkQty(roll)" class="form-control text-center"
                                                        style="width: 85px;" />
                                                </td>

                                                <template v-for="(size,j) in sizes">
                                                    <td style="text-align: center;" :key="i+'_start_'+j">
                                                        {{ roll.sizes.find(s => parseInt(s.size_index) === parseInt(j))?.start || null }}
                                                    </td>
                                                    <td style="text-align: center;" :key="i+'_end_'+j">
                                                        {{ roll.sizes.find(s => parseInt(s.size_index) === parseInt(j))?.end || null }}
                                                    </td>
                                                </template>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="rollModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="rollModal = false" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Roll List</h5>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12  col-lg-12 table-responsive pt-0" style="height: 650px;">
                                            <table class="table table-bordered table-sm roll-table" style="width:100%;">
                                                <thead>
                                                    <tr class="text-center sticky-1">
                                                        <th>Confirm</th>
                                                        <th>SL</th>
                                                        <th>Roll No</th>
                                                        <th>Supplier Roll No</th>
                                                        <th>Shade</th>
                                                        <th>Shrinkage Group</th>
                                                        <th>Qty (Yds)</th>
                                                        <th>Order No.</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="sticky-4">
                                                            <td colspan="2"></td>
                                                            <td><input type="text" v-model="rollSearch.roll_no" class="form-control" placeholder="Search Roll No"/></td>
                                                            <td><input type="text" v-model="rollSearch.sup_roll_no" class="form-control" placeholder="Search Supplier Roll No"/></td>
                                                            <td><input type="text" v-model="rollSearch.shade" class="form-control" placeholder="Search Shade"/></td>
                                                            <td><input type="text" v-model="rollSearch.shrinkage_group" class="form-control" placeholder="Search Shrinkage Group"/></td>
                                                            <td colspan="2" class="text-right"><button type="button" class="btn btn-sm btn-outline-danger" @click="resetRollSearch"><i class="fa fa-undo" aria-hidden="true"></i> Reset</button></td>
                                                        </tr>
                                                    <template v-if="orderColorExtraRollList.length > 0">

                                                        <tr v-for="(roll,i) in orderColorExtraRollList" :key="i">
                                                            <td class="text-center">
                                                               <button :class="fields.rolls.map(r => r.extra_roll_no).includes(roll.roll_no) ? 'bg-success text-whtie' : ''" :disabled="fields.rolls.map(r => r.extra_roll_no).includes(roll.roll_no) ? true : false" type="button" class="btn btn-sm btn-outline-success" @click="confirmRolls(roll)"><i class="fa fa-check-circle"></i></button>
                                                            </td>
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td class="text-center">{{ roll.roll_no }}</td>
                                                            <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                            <td class="text-center">{{ roll.shade }}</td>
                                                            <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                            <td class="text-center">{{ roll.qty }}</td>
                                                            <td class="text-center">{{ roll.order_code }}</td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td colspan="8" class="text-center text-danger">No Roll Data Found</td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from 'moment-timezone';
export default {
    name:"PartReplacementModal",
    props:['item'],
    data(){
        return {
            loading:false,
            btnDisable:false,
            btnLoader:false,
            fields:{
                id:'',
                part:[],
                panel_no:null,
                total_panel:null,
                defect_panel:null,
                rolls:[]
            },
            parts:[],
            shades:[],
            sizes:[],
            roll_size:[],
            orderExtraRolls:[],
            rollModal:false,
            rollSearch:{
                roll_no:null,
                sup_roll_no:null,
                shade:null,
                shrinkage_group:null
            },
            roll_index:null,
        }
    },
    created(){
        this.partReplacementData();
        this.orderRolls();
        this.fields.id = this.item.id;
    },
    mounted() {
        this.$parent.startKeepAlive();
        let touchStartY = 0;

        const onTouchStart = (e) => {
            touchStartY = e.touches[0].clientY;
        };

        const onTouchMove = (e) => {
            const currentY = e.touches[0].clientY;
            const scrollTop = document.body.scrollTop || document.documentElement.scrollTop;

            if (scrollTop <= 0 && currentY > touchStartY) {
                // User is pulling down from top — block it
                e.preventDefault();
            }
        };

        // Add listeners to the body, not just window
        document.body.addEventListener('touchstart', onTouchStart, { passive: false });
        document.body.addEventListener('touchmove', onTouchMove, { passive: false });

        // Clean up to avoid memory leaks
        this.$once('hook:beforeDestroy', () => {
            document.body.removeEventListener('touchstart', onTouchStart);
            document.body.removeEventListener('touchmove', onTouchMove);
        });

    },
    watch: {
        // 'fields.rolls': {
        //     handler(newRolls) {
        //     const totalDefect = newRolls.reduce((sum, roll) => {
        //         const value = parseFloat(roll.defect_panel);
        //         return sum + (isNaN(value) ? 0 : value);
        //     }, 0);
        //     this.fields.defect_panel = totalDefect;
        //     },
        //     deep: true,
        //     immediate: true
        // }
    },
    computed:{
        orderColorExtraRollList()
        {
            if (this.orderExtraRolls.length > 0) {
                const rollData = Array.from(this.orderExtraRolls).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.rollSearch).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.rollSearch).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return rollData;
            }
            return [];
        },
        filteredRolls() {
            const panelNo = Number(this.fields.panel_no);
            if (!panelNo) {
                return this.fields.rolls;
            }
            return this.fields.rolls.filter(roll =>
                roll.sizes.some(size =>
                    size.start <= panelNo && panelNo <= size.end
                )
            );
        }
    },
    methods: {
        hideModalConfirm(){
           if(confirm('Are you sure you want to close this?'))
           {
                this.$parent.barcode = null;
                this.$emit('hideModal');
           }
        },
        RemoveExtraRoll(roll)
        {
            roll.extra_roll_no = null;
            roll.extra_roll_qty = null;
            roll.replaced_qty = null;
        },
        calculateQty(roll)
        {
            if(parseInt(roll.defect_panel) > 0)
            {
                if(this.fields.part.length > 0)
                {
                    roll.replaced_qty = this.fields.part.length === 1 ? this.calculateYardage(parseInt(roll.defect_panel),4) : this.calculateYardage(parseInt(roll.defect_panel),3)
                }else{
                    roll.replaced_qty = null;
                    $.notify('Please select part first','error');
                }
                if(!roll.extra_roll_no)
                {
                    if(parseFloat(roll.stock_qty) <= 0 || !roll.stock_qty)
                    {
                        roll.defect_panel = null;
                        roll.replaced_qty = null;
                        $.notify('Roll end bit qty is not available','error');
                    }else{
                        roll.replaced_qty = parseFloat(roll.replaced_qty||0) <= parseFloat(roll.stock_qty) ? roll.replaced_qty : null;
                    }


                }else{
                    if(parseFloat(roll.extra_roll_qty) <= 0 || !roll.extra_roll_qty)
                    {
                        roll.defect_panel = null;
                        roll.replaced_qty = null;
                        $.notify('Roll end bit qty is not available','error');
                    }else{
                        roll.replaced_qty = parseFloat(roll.replaced_qty||0) <= parseFloat(roll.extra_roll_qty) ? roll.replaced_qty : null;
                    }
                }

            }else{
                roll.replaced_qty = null;
            }
        },
        calculateYardage(panelCount,panelsPerUnit) {
            const yardsPerUnit = 1.5;
            const unitsNeeded = Math.ceil(panelCount / panelsPerUnit);
            return unitsNeeded * yardsPerUnit;
        },
        searchRolls() {
            // if(this.fields.start && this.fields.end)
            // {
            //     let roll_size = JSON.parse(JSON.stringify(this.roll_size));
            //     this.fields.rolls = roll_size
            //         .filter(roll =>
            //             (!this.fields.roll_no || roll.roll_no === this.fields.roll_no) &&
            //             (!this.fields.shade || roll.shade === this.fields.shade) &&
            //             (!this.fields.shrinkage || roll.shrinkage === this.fields.shrinkage)
            //         )
            //         .map(roll => {
            //             if (this.fields.start !== null && this.fields.end !== null) {
            //                 const filteredSizes = roll.sizes.filter(size =>
            //                     size.start >= this.fields.start  &&  size.end <= this.fields.end
            //                 );

            //                 if (filteredSizes.length > 0) {
            //                     return { ...roll, sizes: filteredSizes };
            //                 }
            //                 return null;
            //             }
            //             return roll;
            //         })
            //         .filter(roll => roll !== null);

            //     return this.fields.rolls;
            // }
            // return [];

        },
        resetAll(){
            this.fields = {
                part:[],
                start:null,
                end:null,
                total_panel:null,
                defect_panel:null,
                rolls:[]
            };
        },
        resetRollSearch()
        {
            this.rollSearch = {
                roll_no:null,
                shade:null,
                shrinkage_group:null
            };
        },
        showRollModal(roll,i)
        {
            this.rollSearch = {
                roll_no:null,
                shade:null,
                shrinkage_group:null
            };
            this.roll_index = i;
            this.rollModal = true;
        },
        confirmRolls(roll)
        {
            this.fields.rolls[this.roll_index].extra_roll_no = roll.roll_no;
            this.fields.rolls[this.roll_index].extra_roll_qty = roll.qty;
            this.rollModal = false;
        },

        checkQty(roll)
        {
            if(!roll.extra_roll_no)
            {
                roll.replaced_qty = parseFloat(roll.replaced_qty||0) <= parseFloat(roll.stock_qty) ? roll.replaced_qty : null;
            }else{
                roll.replaced_qty = parseFloat(roll.replaced_qty||0) <= parseFloat(roll.extra_roll_qty) ? roll.replaced_qty : null;
            }
        },
        async orderRolls()
        {
            await axios.post(`/production/order-color-issued-rolls`, {order_ids:[...new Set(JSON.parse(this.item.order_data).map(order => order.order_id))],
            os_order_ids:[...new Set(JSON.parse(this.item.order_data).map(order => order.os_order_id))],
            clr_id:[...new Set(JSON.parse(this.item.clr_data).map(clr => clr.clr_id))]})
                    .then((response) => {
                        this.orderExtraRolls = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                        reject(error);
                    });
        },
        async partReplacementData()
        {
            this.loading = true;
            this.viewData = {};
            await axios.get(`/production/laysheet-part-replacement/${this.item.id}`)
                .then(res => {
                    this.parts = res.data.parts;
                    this.shades = res.data.shades;
                    this.sizes = res.data.panelSheet.sizes;
                    this.fields.rolls = res.data.panelSheet.roll_size;
                    this.fields.rolls.forEach(item => {
                        item.defect_panel   = null;
                        item.replaced_qty   = null;
                        item.extra_roll_no  = null;
                        item.extra_roll_qty = null;
                    })
                    this.fields.total_panel  = res.data.total_panel;
                    this.fields.defect_panel = null;
                    this.loading = false;
                })
                .catch(err => console.log(err));
        },
        async save()
        {
            if(this.btnDisable)
            {
                return;
            }
            if(confirm("Are you sure save this data"))
            {
                let error = 0;
                if(!this.fields.part)
                {
                    error++;
                    $.notify("Please select part no",'error');
                }
                if(!this.fields.defect_panel)
                {
                    error++;
                    $.notify("Defect panel is required",'error');
                }

                if(this.fields.rolls.length > 0)
                {
                    const replaced_qty = this.fields.rolls.reduce((total,{replaced_qty}) => parseFloat(total) + parseFloat(replaced_qty||0),0);
                    if(parseFloat(replaced_qty) <= 0)
                    {
                        error++;
                        $.notify("Replaced qty is required",'error');
                    }
                }

                if(error === 0)
                {
                    this.btnDisable = this.btnLoader = true;
                    await axios.post(`/production/update-laysheet-part-replacement-data`,this.fields)
                    .then(res => {
                        this.btnDisable = this.btnLoader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.resetAll();
                            this.$parent.barcode = null;
                            this.$emit('hideModal');
                        }
                    })
                    .catch(err => console.log(err));
                }
            }
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
    },

}
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.icon-input {
    margin-bottom: 10px;
    position: relative;
    top: 0px;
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
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

</style>
