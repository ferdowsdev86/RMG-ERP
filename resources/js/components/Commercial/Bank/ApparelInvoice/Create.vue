<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-6 d-flex py-0">
                        <a class="view prev_btn-job" @click="closeModal()" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Apparel Invoice
                        </h5>
                    </div>
                    <div class="col-md-6 py-0">
                        <button type="button" style="float: right;" id="splTrackDone"
                        class="btn btn-primary btn-sm text-white" @click="save()" :disabled="$parent.btnDisable"><i v-if="$parent.btnLoader"
                            class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Save</button>
                    </div>

                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 10px 0 0 0;">
                        <div class="container-fluid pt-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.code" id="code" class="form-control">
                                        <label for="code">Reference Code</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="number" v-model="fields.tt_value" id="total_value" class="form-control text-right">
                                        <label for="total_value">TT Value</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.payment_due_date" id="payment_due_date"
                                            class="form-control">
                                        <label for="payment_due_date">Date</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <label for="payment_due_date">Payment Gateway</label>
                                        <div class="custom-input-div">
                                            <template v-for="(pg,i) in payment_gateways">
                                                <input type="radio" :id="`pg_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                    v-model="fields.payment_gateway" :value="pg.value"  :key="`pg_${i}`">
                                                {{ pg.key }}
                                            </template>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-12 py-0" style="height: 550px;overflow: scroll;">
                                    <table class="table table-sm table-bordered m-0" id="invoiceTable" style="width: 100% !important;">
                                        <thead>
                                            <tr class="text-center sticky-head">
                                                <th class="bg-primary">
                                                    <input type="checkbox" :checked="checkAll"
                                                        @change="checkAllInvoices" />
                                                </th>
                                                <th class="bg-primary">SL</th>
                                                <th class="bg-primary">Unit</th>
                                                <th class="bg-primary">Buyer</th>
                                                <th class="bg-primary">Apparel <br>Bank</th>
                                                <th class="bg-primary">Lien Bank</th>
                                                <th class="bg-primary">Invoice No</th>
                                                <th class="bg-primary">Country</th>
                                                <th class="bg-primary">Claimed <br>Value</th>
                                                <th class="bg-primary">Price Inc. (+)/Dec. (-)</th>
                                                <th class="bg-primary">Buyer Adjustment <br>Value</th>
                                                <th class="bg-primary">Price Adjustment</th>
                                                <th class="bg-primary">VCOM Charge</th>
                                                <th class="bg-primary">Penalty</th>
                                                <th class="bg-primary">Buyer Approved <br>Value</th>
                                                <th class="bg-primary">{{ parseInt(fields.payment_gateway) === 1 ? 'IFC' : 'Bank' }} Receive <br> Value</th>
                                                <th class="bg-primary">{{ parseInt(fields.payment_gateway) === 1 ? 'EPP' : 'FCC' }} Charge <br>Value</th>
                                                <th class="bg-primary">Apparel Custom <br>Value</th>
                                                <th class="bg-primary">Price Inc. (+)/Dec. (-)</th>
                                                <th class="bg-primary">Apparel <br>Adjustment Value</th>
                                                <th class="bg-primary">RIM Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="sticky-head2">
                                                <td class="sticky-head2 text-center" colspan="2"></td>
                                                <td class="sticky-head2">
                                                    <!-- <input type="text" class="form-control bg-white" style="width:80px;" id="unit"
                                                        v-model="search_params.unit" autocomplete="off" /> -->
                                                </td>
                                                <td class="sticky-head2">
                                                    <!-- <input type="text" class="form-control bg-white" style="width:80px;" id="b_shortname"
                                                        v-model="search_params.b_shortname" autocomplete="off" /> -->
                                                </td>
                                                <td class="sticky-head2">
                                                    <!-- <input type="text" class="form-control bg-white" style="width:80px;" id="bank_name"
                                                        v-model="search_params.apparel_bank_name" autocomplete="off" /> -->
                                                </td>
                                                <td class="sticky-head2">
                                                    <!-- <input type="text" class="form-control bg-white" style="width:80px;" id="bank_name"
                                                        v-model="search_params.bank_name" autocomplete="off" /> -->
                                                </td>
                                                <td class="sticky-head2">
                                                    <textarea rows="1" style="height: 30px;width:100%;overflow: hidden;"
                                                        id="invoice_no" v-model="invoice_no"
                                                        autocomplete="off" class="form-control styled-textarea bg-white"></textarea>
                                                </td>
                                                <td class="sticky-head2">
                                                    <!-- <input type="text" class="form-control bg-white" style="width:100%;"
                                                        id="cnt_name" v-model="search_params.cnt_name"
                                                        autocomplete="off" /> -->
                                                </td>
                                                <td class="sticky-head2">
                                                    <!-- <input type="text" class="form-control bg-white" style="width:100%;"
                                                        id="cnt_name" v-model="search_params.cnt_name"
                                                        autocomplete="off" /> -->
                                                </td>
                                                <td colspan="2"></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-warning" @click="copyBuyerAdjustment(1)"><i class="fa fa-files-o"></i></button></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-warning" @click="copyBuyerAdjustment(2)"><i class="fa fa-files-o"></i></button></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-warning" @click="copyBuyerAdjustment(3)"><i class="fa fa-files-o"></i></button></td>
                                                <td class="sticky-head2">
                                                    <textarea rows="1" style="height: 30px;width:100%;overflow: hidden;"
                                                        id="buyer_approved_value" v-model="buyer_approved_value"
                                                        autocomplete="off" class="form-control styled-textarea bg-white"></textarea>
                                                </td>
                                                <td class="sticky-head2">
                                                    <textarea rows="1" style="height: 30px;width:100%;overflow: hidden;"
                                                        id="ifc_received_value" v-model="ifc_received_value"
                                                        autocomplete="off" class="form-control styled-textarea bg-white"></textarea>
                                                </td>
                                                <td colspan="5"></td>
                                            </tr>
                                            <template v-if="$parent.loader">
                                                <tr>
                                                    <td colspan="20" class="text-center"><i
                                                            class="fa fa-spinner fa-spin fa-3x text-primary"></i></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="invoiceListData.length > 0">
                                                    <tr v-for="(inv,i) in invoiceListData" :key="i"
                                                        :style="`background:${inv.checked ? '#c6e7c6' : ''}`">
                                                        <td class="text-center">
                                                            <input type="checkbox" :id="`bci_id_${inv.id}`"
                                                            :name="`inv_id_${inv.id}`" v-model="inv.checked"
                                                            @change="selectInvoice()" :checked="inv.checked" />
                                                        </td>
                                                        <td class="text-center">{{ i+1 }}</td>
                                                        <td class="text-center">{{ inv.unit }}</td>
                                                        <td class="text-center">{{ inv.b_shortname }}</td>
                                                        <td class="text-center">{{ inv.apparel_bank_name }}</td>
                                                        <td class="text-center">{{ inv.bank_name }}</td>
                                                        <td class="text-center">{{ inv.invoice_no }}</td>
                                                        <td class="text-center">{{ inv.cnt_name }}</td>
                                                        <td class="text-right">{{ inv.total_actual_invoice_value }}</td>
                                                        <td class="text-center">
                                                            <label class="switch">
                                                                <input type="checkbox"  :id="`buyer_adjustment_type_${i}`" @click="toggleCheckbox(inv,1)"
                                                                    :checked="parseInt(inv.buyer_adjustment_type) === 2 ? true : false">
                                                                <div class="slider round"></div>
                                                            </label>
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" @input="rowBuyerAdjustment(inv)" style="width: 95px;" :id="`buyer_adjustment_value_${i}`" v-model="inv.buyer_adjustment_value">
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" style="width: 95px;" :id="`buyer_price_adjustment_${i}`" v-model="inv.buyer_price_adjustment">
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" style="width: 95px;" :id="`buyer_vcom_value_${i}`" v-model="inv.buyer_vcom_value">
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" style="width: 95px;" :id="`buyer_penalty_value_${i}`" v-model="inv.buyer_penalty_value">
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" @input="rowBuyerApproved(inv)" style="width: 95px;"  :id="`buyer_approved_value_${i}`" v-model="inv.buyer_approved_value">
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" @input="rowIfcReceive(inv)" style="width: 95px;"  :id="`ifc_received_value_${i}`" v-model="inv.ifc_received_value">
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" @input="rowIfcCharge(inv)" style="width: 95px;"  :id="`ifc_charge_value_${i}`" v-model="inv.ifc_charge_value">
                                                        </td>
                                                        <td class="text-right">{{ inv.total_invoice_value }}</td>
                                                        <td class="text-center">
                                                            <label class="switch">
                                                                <input type="checkbox"  :id="`apparel_adjustment_type_${i}`" @click="toggleCheckbox(inv,2)"
                                                                    :checked="parseInt(inv.apparel_adjustment_type) === 2 ? true : false">
                                                                <div class="slider round"></div>
                                                            </label>
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" @input="rowApparelAdjustment(inv)" style="width: 95px;"  :id="`apparel_adjustment_value_${i}`" v-model="inv.apparel_adjustment_value">
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" class="text-right form-control bg-white" style="width: 95px;"  :id="`apparel_paid_value_${i}`" v-model="inv.apparel_paid_value">
                                                        </td>
                                                    </tr>
                                                    <tr class="sticky-footer">
                                                        <td colspan="8" class="text-right"><b>Total</b></td>
                                                        <td class="text-right"><b>{{ totalClaimedValue }}</b></td>
                                                        <td colspan="3"></td>
                                                        <td class="text-right"><b>{{ totalBuyerVcomValue }}</b></td>
                                                        <td class="text-right"><b>{{ totalBuyerPenaltyValue }}</b></td>
                                                        <td class="text-right"><b>{{ totalBuyerApprovedValue }}</b></td>
                                                        <td class="text-right"><b>{{ totalIfcReleasedValue }}</b></td>
                                                        <td class="text-right"><b>{{ totalIfcChargeValue }}</b></td>
                                                        <td class="text-right"><b>{{ totalApparelValue }}</b></td>
                                                        <td colspan="2"></td>
                                                        <td class="text-right"><b>{{ totalApparelPaidValue }}</b></td>

                                                    </tr>
                                                </template>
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
</template>

<script>
export default {
    name:"ApparelInvoiceEntryForm",
    props:['item'],
    data() {
        return {
            invoices:[],
            checkedInvoices:[],
            checkAll:false,
            totalDisplay:0,
            fields:{
                id:null,
                code:null,
                payment_due_date:null,
                tt_value:null,
                tt_charge:null,
                payment_gateway:1,
                claimed_value:null,
                buyer_vcom_value:null,
                buyer_penalty_value:null,
                buyer_approved_value:null,
                ifc_received_value:null,
                ifc_charge_value:null,
                apparel_value:null,
                apparel_paid_value:null,
                invoices:[],
            },
            search_params:{
                unit:null,
                b_shortname:null,
                bank_name:null,
                cnt_name:null,
            },
            invoice_no:null,
            buyer_approved_value:null,
            ifc_received_value:null,
            payment_gateways:[
                {key:'IFC',value:1},
                {key:'Bank',value:2}
            ]
        }
    },
    computed:{
        invoiceListData() {
            if (this.invoices.length > 0) {
                const inputInvoices = this.invoice_no ? this.invoice_no.split(/\r?\n/).map(line => line.trim()).filter(line => line !== '') : [];
                const approvedValues = this.buyer_approved_value ? this.buyer_approved_value.split(/\r?\n/)
                    .map(line => line.trim().replace(/,/g, ''))
                    .filter(line => line !== '') : [];
                const ifcReceivedValues = this.ifc_received_value ? this.ifc_received_value.split(/\r?\n/)
                    .map(line => line.trim().replace(/,/g, ''))
                    .filter(line => line !== '') : [];
                this.invoices.forEach(inv => {
                    const index = inputInvoices.indexOf(inv.invoice_no);
                    if(inputInvoices.length > 0)
                    {
                        inv.checked = index !== -1;
                    }

                    if(inv.checked === true)
                    {
                        let flag = false;
                        if(approvedValues.length > 0)
                        {
                            flag = true;
                            inv.buyer_approved_value = index !== -1 ? (approvedValues[index] !== undefined && approvedValues[index] !== '' ? approvedValues[index] : inv.total_actual_invoice_value) : '';
                        }
                        if(ifcReceivedValues.length > 0)
                        {
                            flag = true;
                            inv.ifc_received_value = index !== -1 ? (ifcReceivedValues[index] !== undefined && ifcReceivedValues[index] !== '' ? ifcReceivedValues[index] : '') : '';
                        }

                        if(flag)
                        {
                            const buyer_adjustment_value = parseFloat(inv.buyer_approved_value) > 0 ? (parseFloat(inv.total_actual_invoice_value) - parseFloat(inv.buyer_approved_value)).toFixed(2) : '';
                            inv.buyer_adjustment_type = parseFloat(buyer_adjustment_value) >= 0 ? '2' : '1';
                            inv.buyer_adjustment_value = Math.abs(buyer_adjustment_value);
                            inv.ifc_charge_value = parseFloat(inv.ifc_received_value) > 0 ? (parseFloat(inv.buyer_approved_value||0) - parseFloat(inv.ifc_received_value || 0)).toFixed(2) : 0;
                            const apparel_adjustment_value = (parseInt(inv.buyer_adjustment_type) === 1 ? 0 : parseFloat(inv.buyer_adjustment_value||0))+([80,230,55,110,384,44,99,167].includes(parseInt(inv.country_id)) ? (inv.total_invoice_value*0.03) : 0);
                            inv.apparel_adjustment_type = '2';
                            inv.apparel_adjustment_value = apparel_adjustment_value.toFixed(2);
                            inv.apparel_paid_value = (parseFloat(inv.total_invoice_value) - parseFloat(inv.apparel_adjustment_value||0)).toFixed(2);
                        }

                    }
                    // else{
                    //     inv.buyer_adjustment_type = 2;
                    //     inv.buyer_adjustment_value = null;
                    //     inv.buyer_approved_value = inv.total_actual_invoice_value;
                    //     inv.ifc_received_value = null;
                    //     inv.ifc_charge_value = null;
                    //     inv.apparel_adjustment_type = 2;
                    //     const apparel_adjustment_value = ([80,230,55,110,384,44,99,167].includes(parseInt(inv.country_id)) ? (inv.total_invoice_value*0.03) : 0);
                    //     inv.apparel_adjustment_value = apparel_adjustment_value.toFixed(2);
                    //     inv.apparel_paid_value = (parseFloat(inv.total_invoice_value) - parseFloat(inv.apparel_adjustment_value||0)).toFixed(2);
                    // }
                });
                this.buyer_approved_value = null;
                this.ifc_received_value = null;

                // Step 2: Filter based on search_params (if any)
                let filteredInvoices = this.invoices.filter(item => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(
                        value => value && value.trim() !== ''
                    );

                    if (!anyConditionNonEmpty) return true;

                    return Object.entries(this.search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase();
                        return conditionValue
                            ? itemValue.includes(conditionValue.toLowerCase().trim())
                            : true;
                    });
                });

                // Step 3: Sort to match the order of inputInvoices, unmatched follow later
                filteredInvoices.sort((a, b) => {
                    const indexA = inputInvoices.indexOf(a.invoice_no);
                    const indexB = inputInvoices.indexOf(b.invoice_no);

                    // If not found, push to bottom
                    return (indexA === -1 ? Infinity : indexA) - (indexB === -1 ? Infinity : indexB);
                });
                // this.invoice_no = null;
                return filteredInvoices;
            }
            return [];
        },
        totalClaimedValue()
        {
            const total =   this.invoiceListData.length > 0 ? this.invoiceListData.filter(inv => inv.checked).reduce((total,{total_actual_invoice_value}) => parseFloat(total)+parseFloat(total_actual_invoice_value||0),0).toFixed(2) : '0.00';
            this.fields.claimed_value = total;
            return total;
        },
        totalBuyerVcomValue()
        {
            const total =  this.invoiceListData.length > 0 ? this.invoiceListData.filter(inv => inv.checked).reduce((total,{buyer_vcom_value}) => parseFloat(total)+parseFloat(buyer_vcom_value||0),0).toFixed(2) : '0.00';
            this.fields.buyer_vcom_value = total;
            return total;
        },
        totalBuyerPenaltyValue()
        {
            const total =  this.invoiceListData.length > 0 ? this.invoiceListData.filter(inv => inv.checked).reduce((total,{buyer_penalty_value}) => parseFloat(total)+parseFloat(buyer_penalty_value||0),0).toFixed(2) : '0.00';
            this.fields.buyer_penalty_value = total;
            return total;
        },
        totalBuyerApprovedValue()
        {
            const total =  this.invoiceListData.length > 0 ? this.invoiceListData.filter(inv => inv.checked).reduce((total,{buyer_approved_value}) => parseFloat(total)+parseFloat(buyer_approved_value||0),0).toFixed(2) : '0.00';
            this.fields.buyer_approved_value = total;
            return total;
        },
        totalIfcReleasedValue()
        {
            const total_value =  this.invoiceListData.length > 0 ? this.invoiceListData.filter(inv => inv.checked).reduce((total,{ifc_received_value}) => parseFloat(total)+parseFloat(ifc_received_value||0),0).toFixed(2) : '0.00';
            this.fields.total_value = total_value;
            this.fields.ifc_received_value = total_value;
            return total_value;
        },
        totalIfcChargeValue()
        {
            const total =   this.invoiceListData.length > 0 ? this.invoiceListData.filter(inv => inv.checked).reduce((total,{ifc_charge_value}) => parseFloat(total)+parseFloat(ifc_charge_value||0),0).toFixed(2) : '0.00';
            this.fields.ifc_charge_value = total;
            return total;
        },
        totalApparelValue()
        {
            const total =  this.invoiceListData.length > 0 ? this.invoiceListData.filter(inv => inv.checked).reduce((total,{total_invoice_value}) => parseFloat(total)+parseFloat(total_invoice_value||0),0).toFixed(2) : '0.00';
            this.fields.apparel_value = total;
            return total;
        },
        totalApparelPaidValue()
        {
            const total =  this.invoiceListData.length > 0 ? this.invoiceListData.filter(inv => inv.checked).reduce((total,{apparel_paid_value}) => parseFloat(total)+parseFloat(apparel_paid_value||0),0).toFixed(2) : '0.00';
            this.fields.apparel_paid_value = total;
            return total;
        }
    },
    mounted() {
        this.fields.payment_due_date = this.item?.payment_due_date ?? this.$parent.attributes.current_date;
        this.fields.id =  this.item?.id;
        this.fields.code =  this.item?.code;
        this.fields.total_value =  this.item?.total_value;
        this.fields.tt_charge =  this.item?.tt_charge;
        this.fields.invoices =  [];
        this.getInvoices();
    },
    methods: {
        copyBuyerAdjustment(type)
        {
            this.invoiceListData.forEach(inv => {
                if(inv.checked)
                {
                    if(type === 1)
                    {
                        inv.buyer_price_adjustment = inv.buyer_adjustment_value;
                    }else if(type===2){
                        inv.buyer_vcom_value = inv.buyer_adjustment_value;
                    }else{
                        inv.buyer_penalty_value = inv.buyer_adjustment_value;
                    }
                }

            });
        },
        closeModal()
        {
            if(confirm("Are you sure to close this?"))
            {
                this.$emit('hideModal')
            }
        },
        setTotalValue()
        {
            this.fields.total_value = (parseFloat(this.totalIfcReleasedValue) - parseFloat(this.fields.tt_charge||0)).toFixed(2);
        },
        toggleCheckbox(inv,type) {
            if(type === 1)
            {
                inv.buyer_adjustment_type = inv.buyer_adjustment_type === '1' ? '2' : '1';
                this.rowBuyerAdjustment(inv);
            }else{
                inv.apparel_adjustment_type =  inv.apparel_adjustment_type === '1' ? '2' : '1';
                this.rowApparelAdjustment(inv);
            }
        },
        rowBuyerAdjustment(inv)
        {
            if(parseInt(inv.buyer_adjustment_type) === 1)
            {
                inv.buyer_approved_value = parseFloat(inv.total_actual_invoice_value) + parseFloat(inv.buyer_adjustment_value||0);
            }else{
                inv.buyer_approved_value = parseFloat(inv.total_actual_invoice_value) - parseFloat(inv.buyer_adjustment_value||0);
            }
            this.rowIfcReceive(inv);
            this.apparelAdjustment(inv);
        },

        rowBuyerApproved(inv)
        {
            if(parseFloat(inv.buyer_approved_value) > 0)
            {
                const approvedValue = parseFloat(inv.total_actual_invoice_value) - parseFloat(inv.buyer_approved_value);
                if(parseFloat(approvedValue) > 0)
                {
                    inv.buyer_adjustment_value = approvedValue.toFixed(2);
                    inv.buyer_adjustment_type = '2';
                }else{
                    inv.buyer_adjustment_value = Math.abs(approvedValue).toFixed(2);
                    inv.buyer_adjustment_type = '1';
                }
            }else{
                inv.buyer_adjustment_value = null;
                inv.buyer_adjustment_type = '2';
            }
            this.rowIfcReceive(inv);
            this.apparelAdjustment(inv);
        },

        rowIfcReceive(inv)
        {
            inv.ifc_charge_value = parseFloat(inv.ifc_received_value) > 0 ? (parseFloat(inv.buyer_approved_value||0) - parseFloat(inv.ifc_received_value)).toFixed(2) : null;
        },
        rowIfcCharge(inv)
        {
            inv.ifc_received_value = parseFloat(inv.ifc_charge_value) > 0 ? (parseFloat(inv.buyer_approved_value||0) - parseFloat(inv.ifc_charge_value)).toFixed(2) : null;
        },
        apparelAdjustment(inv)
        {
            const apparel_adjustment_value = (parseInt(inv.buyer_adjustment_type) === 1 ? 0 : parseFloat(inv.buyer_adjustment_value||0))+([80,230,55,110,384,44,99,167].includes(parseInt(inv.country_id)) ? (inv.total_invoice_value*0.03) : 0);
            inv.apparel_adjustment_type = '2';
            inv.apparel_adjustment_value = apparel_adjustment_value.toFixed(2);
            this.rowApparelAdjustment(inv);
        },
        rowApparelAdjustment(inv)
        {
            if(parseInt(inv.apparel_adjustment_type) === 1)
            {
                inv.apparel_paid_value = parseFloat(inv.total_invoice_value) + parseFloat(inv.apparel_adjustment_value||0);
            }else{
                inv.apparel_paid_value = parseFloat(inv.total_invoice_value) - parseFloat(inv.apparel_adjustment_value||0);
            }
        },
        // checkGivenInvoices()
        // {
        //     const invoices = this.invoice_no.split(/\r?\n/).filter(line => line.trim() !== '');
        //     if(this.invoices.length > 0 && invoices.length > 0)
        //     {
        //         this.invoices.map(inv => {
        //             inv.checked = false;
        //             return inv;
        //         });
        //         this.invoices.filter(inv => invoices.includes(inv.invoice_no)).map(inv => {
        //             inv.checked = true;
        //             return inv;
        //         });
        //         this.checkedInvoices = this.invoices.length > 0 ? this.invoices.filter(inv => inv.checked) : [];
        //         this.checkAll = this.checkedInvoices.length == this.invoices.length ? true : false;
        //         this.invoice_no = null;
        //     }
        // },
        async getInvoices()
        {
            this.$parent.loader = true;
            this.invoices = [];
            await axios
                .get('/commercial/bank/apparel-invoice-list'+(this.item?.hasOwnProperty('id') ? '?id=' + this.item.id : ''))
                .then((res) => {
                    this.invoices = res.data;
                    this.$parent.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        checkAllInvoices()
        {
            this.checkAll = !this.checkAll;
                console.log(this.checkAll);

            if (this.invoices.length > 0) {
                let invoices = this.invoices.filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
                        if (value) {
                            return value.trim() !== ''
                        }
                        return false;
                    });
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {

                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue && conditionValue.trim() === '') {
                            return true;
                        }
                        return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
                    });
                });

                invoices = invoices.map(inv => {
                    inv.checked = this.checkAll;
                    return inv;
                });

                this.checkedInvoices = invoices.length > 0 ? invoices.filter(inv => inv.checked) : [];
                this.checkAll = this.checkedInvoices.length == invoices.length ? true : false;

                return _.chunk(rolls,100);
            }
        },
        selectInvoice()
        {
            this.checkAll = this.checkedInvoices.length === this.invoices.flatMap(chunk => chunk).length ? true : false;
        },
        save()
        {
            if(this.$parent.btnDisable)
            {
                return;
            }
            let flag  = false;
            if(!this.fields.code)
            {
                flag = true;
                $.notify('The reference code is required','error');
            }
            if(!this.fields.tt_value)
            {
                flag = true;
                $.notify('The ttl value is required','error');
            }
            if(!this.fields.payment_due_date)
            {
                flag = true;
                $.notify('The date is required','error');
            }
            if(!this.fields.payment_gateway)
            {
                flag = true;
                $.notify('The payment gateway is required','error');
            }
            if(this.invoices.filter(inv => inv.checked).length === 0)
            {
                flag = true;
                $.notify('Please select invoice','error');
            }
            if(!flag)
            {
                this.$parent.btnDisable = this.$parent.btnLoader = true;
                this.fields.invoices = this.invoiceListData.filter(inv => inv.checked);
                axios
                .post(`/commercial/bank/apparel-invoice`,this.fields)
                .then((response) => {
                    this.$parent.btnDisable = this.$parent.btnLoader = false;
                    $.notify(response.data.message,response.data.status);
                    if(response.data.status === 'success')
                    {
                        this.fields = {
                            id:null,
                            code:null,
                            payment_due_date:null,
                            total_value:null,
                            invoices:[],
                        };
                        this.invoices = [];
                        this.$parent.getListData();
                        this.$emit('hideModal');
                    }

                });
            }
        }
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
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.sticky-head{
    position: sticky;
    top: 0;
    background: white;
    z-index: 999;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: #089bab;
    color:white;
    z-index: 999;
}
.sticky-head2{
    position: sticky;
    top: 74px;
    background: white;
    z-index: 999;
}
#invoiceTable tbody td{white-space: nowrap !important;}
#invoiceTable th,
#invoiceTable td{font-size:12px !important;}
.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 25px;
    margin: 0;
    vertical-align: middle;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #101010;
    -webkit-transition: 0.4s;
    transition: 0.4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked+.slider {
    background-color: #089bab;
}

input:focus+.slider {
    box-shadow: 0 0 1px #101010;
}

input:checked+.slider:before {
    -webkit-transform: translateX(24px);
    -ms-transform: translateX(24px);
    transform: translateX(24px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
</style>
