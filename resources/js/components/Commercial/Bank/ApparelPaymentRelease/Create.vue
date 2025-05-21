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
                            Apparel Payment Release
                        </h5>
                    </div>
                    <div class="col-md-6 py-0 text-right">
                        <button type="button" id="splTrackDone"
                        class="btn btn-warning btn-sm text-white mr-3" @click="summary = !summary" :disabled="$parent.btnDisable"><i 
                            class="fa" :class="summary ? 'fa-times-circle' : 'fa-th-list'"></i> {{summary ? 'Hide' : 'Show'}} Summary</button>
                        <button type="button"  id="splTrackDone"
                        class="btn btn-primary btn-sm text-white" @click="save()" :disabled="$parent.btnDisable"><i v-if="$parent.btnLoader"
                            class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Save</button>
                    </div>

                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 10px 0 0 0;">
                        <div class="container-fluid pt-3" style="position: relative;">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.code" id="code" class="form-control">
                                        <label for="code">Reference Code</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.paid_date" id="paid_date"
                                            class="form-control">
                                        <label for="paid_date">Date</label>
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
                                                <th class="bg-primary">Bank</th>
                                                <th class="bg-primary">File No</th>
                                                <th class="bg-primary">Ref. Code</th>
                                                <th class="bg-primary">Invoice No</th>
                                                <th class="bg-primary">Country</th>
                                                <th class="bg-primary">ETA</th>
                                                <th class="bg-primary">Claimed <br>Value</th>
                                                <th class="bg-primary">Inc. (+)/Dec. (-)</th>
                                                <th class="bg-primary">Buyer Adjustment <br>Value</th>
                                                <th class="bg-primary">Buyer Approved <br>Value</th>
                                                <th class="bg-primary">IFC Release <br>Value</th>
                                                <th class="bg-primary">IFC Charge <br>Value</th>
                                                <th class="bg-primary">Custom <br>Value</th>
                                                <th class="bg-primary">Inc. (+)/Dec. (-)</th>
                                                <th class="bg-primary">Apparel <br>Adjustment Value</th>
                                                <th class="bg-primary">Paid Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="sticky-head2">
                                                <td class="sticky-head2 text-center" colspan="2"></td>
                                                <td class="sticky-head2">
                                                    <v-select
                                                            class="select-data flex-grow-1"
                                                            id="part"
                                                            v-model="search.unit_id"
                                                            :options="unit_list"
                                                            label="name"
                                                            :reduce="(itm) => itm.id"
                                                            placeholder="Unit"
                                                        ></v-select>
                                                </td>
                                                <td class="sticky-head2">
                                                    <v-select
                                                            class="select-data flex-grow-1"
                                                            id="part"
                                                            v-model="search.bank_id"
                                                            :options="bank_list"
                                                            label="name"
                                                            :reduce="(itm) => itm.id"
                                                            placeholder="Bank"
                                                        ></v-select>
                                                </td>
                                                <td class="sticky-head2">
                                                    <v-select
                                                            class="select-data flex-grow-1"
                                                            id="part"
                                                            v-model="search.file_id"
                                                            :options="file_list"
                                                            label="name"
                                                            :reduce="(itm) => itm.id"
                                                            placeholder="File No"
                                                        ></v-select>
                                                </td>
                                                <td class="sticky-head2">
                                                    <v-select
                                                            class="select-data flex-grow-1"
                                                            id="part"
                                                            v-model="search.ait_id"
                                                            :options="ait_list"
                                                            label="name"
                                                            :reduce="(itm) => itm.id"
                                                            placeholder="Ref Code"
                                                        ></v-select>
                                                </td>
                                                <td class="sticky-head2">
                                                    <input type="text" class="form-control bg-white" style="width:80px;" id="code"
                                                        v-model="search.code" autocomplete="off" />
                                                </td>
                                                <td class="sticky-head2">
                                                    <input type="text" class="form-control bg-white" style="width:120px;" id="invoice_no"
                                                        v-model="search.invoice_no" autocomplete="off" />
                                                </td>
                                                <td colspan="11"></td>
                                            </tr>
                                            <template v-if="$parent.loader">
                                                <tr>
                                                    <td colspan="19" class="text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i></td>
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
                                                        <td class="text-center">{{ inv.bank_name }}</td>
                                                        <td class="text-center">{{ inv.file_no }}</td>
                                                        <td class="text-center">{{ inv.code }}</td>
                                                        <td class="text-center">{{ inv.invoice_no }}</td>
                                                        <td class="text-center">{{ inv.cnt_name }}</td>
                                                        <td class="text-center">{{ inv.eta_destination_date }}</td>
                                                        <td class="text-right">{{ inv.total_actual_invoice_value }}</td>
                                                        <td class="text-center">
                                                            ({{ parseInt(inv.buyer_adjustment_type) === 1 ? '+' : '-' }})
                                                        </td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ inv.buyer_adjustment_value }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ inv.buyer_approved_value }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ inv.ifc_received_value }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ inv.ifc_charge_value }}</td>
                                                        <td class="text-right">{{ inv.total_invoice_value }}</td>
                                                        <td class="text-center">
                                                            <label class="switch">
                                                                <input type="checkbox" :disabled="inv.checked ? false : true"  :id="`apparel_adjustment_type_${i}`" @click="toggleCheckbox(inv)"
                                                                    :checked="parseInt(inv.apparel_adjustment_type) === 2 ? true : false">
                                                                <div class="slider round"></div>
                                                            </label>
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" :disabled="inv.checked ? false : true" class="text-right form-control bg-white" @input="rowApparelAdjustment(inv)" style="width: 95px;"  :id="`apparel_adjustment_value_${i}`" v-model="inv.apparel_adjustment_value">
                                                        </td>
                                                        <td class="text-right">
                                                            {{ inv.apparel_paid_value }}
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="card" v-if="summary" style="position: absolute;top:80px;left: 30%;width: 40%;z-index: 99999;padding:20px;">
                                <div class="card-header text-center bg-white"><h5 class="font-weight-bold">Payment Summary</h5></div>
                                <div class="card-body">
                                    <table class="table table-bordered table-sm w-100">
                                        <thead>
                                            <tr class="text-center">
                                            <th>Code</th>
                                            <th>Unit</th>
                                            <th>Bank</th>
                                            <th>Total Value</th>
                                            <th>Total Invoices</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(unitGroup, code) in invoiceSummary">
                                                <template v-for="(bankGroup, unit, unitIndex) in unitGroup">
                                                    <template v-for="(data, bank, bankIndex) in bankGroup">
                                                        <tr :key="`${code}_${unit}_${bank}`">
                                                            <td class="text-center" style="vertical-align: top;" v-if="unitIndex === 0 && bankIndex === 0" :rowspan="getCodeRowspan(unitGroup)">
                                                            {{ code }}
                                                            </td>
                                                            <td class="text-center" style="vertical-align: top;" v-if="bankIndex === 0" :rowspan="Object.keys(bankGroup).length">
                                                            {{ unit }}
                                                            </td>
                                                            <td class="text-center" style="vertical-align: top;">{{ bank }}</td>
                                                            <td class="text-right" style="vertical-align: top;">{{ data.total_apparel_paid_value.toFixed(2) }}</td>
                                                            <td class="text-center" style="vertical-align: top;">{{ data.total_selected_invoices }}</td>
                                                        </tr>
                                                    </template>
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
            fields:{
                id:null,
                code:null,
                paid_date:null,
                invoices:[],
            },
            search:{
                ait_id:null,
                unit_id:null,
                bank_id:null,
                file_id:null,
                invoice_no:null,
            },
            unit_list:[],
            bank_list:[],
            file_list:[],
            ait_list:[],
            summary:false
        }
    },
    computed:{
        invoiceListData() {
            if (!this.invoices.length) return [];
            const hasSearch = this.search.ait_id || this.search.unit_id || this.search.bank_id || this.search.file_id || this.search.invoice_no;
            if (!hasSearch) return this.invoices;
            return this.invoices.filter(inv => {
                return (
                    (!this.search.ait_id || String(inv.ait_id).includes(this.search.ait_id)) &&
                    (!this.search.unit_id || String(inv.unit_id).includes(this.search.unit_id)) &&
                    (!this.search.bank_id || String(inv.bank_id).includes(this.search.bank_id)) &&
                    (!this.search.file_id || String(inv.file_id).includes(this.search.file_id)) &&
                    (!this.search.invoice_no || String(inv.invoice_no).includes(this.search.invoice_no))
                );
            });
        },
        invoiceSummary() {
            const summary = {};

            this.invoices
            .filter(inv => inv.checked === true)
            .forEach(inv => {
                const { code, unit, bank_name } = inv;
                const paidValue = parseFloat(inv.apparel_paid_value || 0);

                if (!summary[code]) {
                summary[code] = {};
                }

                if (!summary[code][unit]) {
                summary[code][unit] = {};
                }

                if (!summary[code][unit][bank_name]) {
                summary[code][unit][bank_name] = {
                    total_apparel_paid_value: 0,
                    total_selected_invoices: 0
                };
                }

                summary[code][unit][bank_name].total_apparel_paid_value += paidValue;
                summary[code][unit][bank_name].total_selected_invoices += 1;
            });

            return summary;
        }
    },
    mounted() {
        this.getInvoices();
    },
    methods: {
        getCodeRowspan(unitGroup) {
            return Object.values(unitGroup).reduce((sum, bankGroup) => {
                return sum + Object.keys(bankGroup).length;
            }, 0);
        },
        closeModal()
        {
            if(confirm("Are you sure to close this?"))
            {
                this.$emit('hideModal')
            }
        },

        toggleCheckbox(inv) {

            inv.apparel_adjustment_type =  inv.apparel_adjustment_type === '1' ? '2' : '1';
            this.rowApparelAdjustment(inv);

        },

        apparelAdjustment(inv)
        {
            const apparel_adjustment_value = parseFloat(inv.buyer_adjustment_value||0)+([80,230,55,110,384,44,99,167].includes(parseInt(inv.country_id)) ? (inv.total_invoice_value*0.03) : 0);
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

        async getInvoices()
        {
            this.$parent.loader = true;
            this.invoices = [];
            this.unit_list = [];
            this.bank_list = [];
            this.file_list = [];
            this.ait_list = [];
            await axios
                .get('/commercial/bank/apparel-payment-release-invoice-list')
                .then((res) => {
                    this.invoices = res.data.invoices;
                    this.unit_list = res.data.unit_list;
                    this.file_list = res.data.file_list;
                    this.bank_list = res.data.bank_list;
                    this.ait_list = res.data.ait_list;
                    this.$parent.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        checkAllInvoices()
        {
            this.checkAll = !this.checkAll;
            this.invoiceListData.forEach(inv => inv.checked = this.checkAll);
        },
        selectInvoice()
        {
            this.checkAll = this.invoiceListData.length === this.invoiceListData.filter(inv => inv.checked).length ? true : false;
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
            if(!this.fields.paid_date)
            {
                flag = true;
                $.notify('The date is required','error');
            }
            if(this.invoices.filter(inv => inv.checked).length === 0)
            {
                flag = true;
                $.notify('Please select invoice','error');
            }
            if(!flag)
            {
                this.$parent.btnDisable = this.$parent.btnLoader = true;
                this.fields.invoices = this.invoices.filter(inv => inv.checked);
                axios
                .post(`/commercial/bank/apparel-payment-release`,this.fields)
                .then((response) => {
                    this.$parent.btnDisable = this.$parent.btnLoader = false;
                    $.notify(response.data.message,response.data.status);
                    if(response.data.status === 'success')
                    {
                        this.fields = {
                            id:null,
                            code:null,
                            paid_date:null,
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
</style>
