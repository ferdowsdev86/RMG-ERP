<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-6 d-flex py-0">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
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
                                        <input type="number" v-model="fields.total_value" id="total_value" class="form-control text-right">
                                        <label for="total_value">TTL Value</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.payment_due_date" id="payment_due_date"
                                            class="form-control">
                                        <label for="payment_due_date">Date</label>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-12 py-0" style="height: 550px;overflow: scroll;">
                                    <table class="table table-sm table-bordered m-0" style="width: 100% !important;">
                                        <thead>
                                            <tr class="text-center sticky-head">
                                                <th>SL</th>
                                                <th>Unit</th>
                                                <th>Buyer</th>
                                                <th>Bank</th>
                                                <th>L/C No</th>
                                                <th>L/C Date</th>
                                                <th>Invoice No</th>
                                                <th>Invoice Dt.</th>
                                                <th>Country</th>
                                                <th>Ex-Fty Dt.</th>
                                                <th>Invoice Value ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="sticky-head2">
                                                <td class="sticky-head2 text-center"><input type="checkbox" :checked="checkAll"
                                                        @change="checkAllInvoices" /></td>
                                                <td class="sticky-head2">
                                                    <input type="text" class="form-control bg-white" style="width:120px;" id="unit"
                                                        v-model="search_params.unit" autocomplete="off" />
                                                </td>
                                                <td class="sticky-head2">
                                                    <input type="text" class="form-control bg-white" style="width:120px;" id="b_shortname"
                                                        v-model="search_params.b_shortname" autocomplete="off" />
                                                </td>
                                                <td class="sticky-head2">
                                                    <input type="text" class="form-control bg-white" style="width:120px;" id="bank_name"
                                                        v-model="search_params.bank_name" autocomplete="off" />
                                                </td>
                                                <td colspan="2" class="text-center"><b>Total Invoice: {{ checkedInvoices.length }}</b></td>
                                                <td class="sticky-head2">
                                                    <textarea rows="1" style="height: 30px;width:100%;overflow: hidden;" @keydown.enter="checkGivenInvoices()"
                                                        id="invoice_no" v-model="invoice_no"
                                                        autocomplete="off" class="form-control styled-textarea bg-white"></textarea>
                                                </td>
                                                <td></td>
                                                <td class="sticky-head2">
                                                    <input type="text" class="form-control bg-white" style="width:100%;"
                                                        id="cnt_name" v-model="search_params.cnt_name"
                                                        autocomplete="off" />
                                                </td>
                                                <td class="sticky-head2"><b>Total</b></td>
                                                <td class="sticky-head2 text-right"><b>{{ totalSelectedValue }}</b></td>
                                            </tr>
                                            <template v-if="$parent.loader">
                                                <tr>
                                                    <td colspan="11" class="text-center"><i
                                                            class="fa fa-spinner fa-spin fa-3x text-primary"></i></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="invoiceListData.length > 0">
                                                    <template v-for="(invoices,i) in invoiceListData">
                                                        <tr v-for="(inv,j) in invoices" :key="i+'_'+j"
                                                            :style="`background:${inv.checked ? '#c6e7c6' : ''}`">
                                                            <td class="text-center">
                                                                <input type="checkbox" :id="`bci_id_${inv.id}`"
                                                                :name="`inv_id_${inv.id}`" v-model="inv.checked"
                                                                @change="selectInvoice()" :checked="inv.checked" />
                                                                {{ (i*100) + (j+1) }}</td>
                                                            <td class="text-center">{{ inv.unit }}</td>
                                                            <td class="text-center">{{ inv.b_shortname }}</td>
                                                            <td class="text-center">{{ inv.bank_name }}</td>
                                                            <td class="text-center">{{ inv.elc_no }}</td>
                                                            <td class="text-center">{{ inv.elc_date }}</td>
                                                            <td class="text-center">{{ inv.invoice_no }}</td>
                                                            <td class="text-center">{{ inv.invoice_date }}</td>
                                                            <td class="text-center">{{ inv.cnt_name }}</td>
                                                            <td class="text-center">{{ inv.ex_factory_date }}</td>
                                                            <td class="text-right">{{ inv.total_invoice_value }}</td>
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
            totalDisplay:0,
            fields:{
                id:null,
                code:null,
                payment_due_date:null,
                total_value:null,
                invoices:[],
            },
            search_params:{
                unit:null,
                b_shortname:null,
                bank_name:null,
                cnt_name:null,
            },
            invoice_no:null,
        }
    },
    computed:{
        invoiceListData()
        {
            if (this.invoices.length > 0) {
                let invoices = this.invoices.filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
                        if(value) {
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

                this.totalDisplay = invoices.length;
                this.checkedInvoices = invoices.filter(inv => inv.checked);
                this.checkAll = this.checkedInvoices.length == invoices.length;

                return _.chunk(invoices,100);
            }
            return [];
        },
        totalSelectedValue()
        {
            return this.checkedInvoices.length > 0 ? this.checkedInvoices.reduce((total,{total_invoice_value}) => parseFloat(total)+parseFloat(total_invoice_value||0),0).toFixed(2) : '0.00';
        }
    },
    mounted() {
        this.fields.payment_due_date = this.item?.payment_due_date ?? this.$parent.attributes.current_date;
        this.fields.id =  this.item?.id;
        this.fields.code =  this.item?.code;
        this.fields.total_value =  this.item?.total_value;
        this.fields.invoices =  [];
        this.getInvoices();
    },
    methods: {
        checkGivenInvoices()
        {
            const invoices = this.invoice_no.split(/\r?\n/).filter(line => line.trim() !== '');
            if(this.invoices.length > 0 && invoices.length > 0)
            {
                this.invoices.map(inv => {
                    inv.checked = false;
                    return inv;
                });
                this.invoices.filter(inv => invoices.includes(inv.invoice_no)).map(inv => {
                    inv.checked = true;
                    return inv;
                });
                this.checkedInvoices = this.invoices.length > 0 ? this.invoices.filter(inv => inv.checked) : [];
                this.checkAll = this.checkedInvoices.length == this.invoices.length ? true : false;
                this.invoice_no = null;
            }
        },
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
            if(!this.fields.total_value)
            {
                flag = true;
                $.notify('The ttl value is required','error');
            }
            if(!this.fields.payment_due_date)
            {
                flag = true;
                $.notify('The date is required','error');
            }
            if(this.checkedInvoices.length === 0)
            {
                flag = true;
                $.notify('Please select invoice','error');
            }
            if(!flag)
            {
                this.$parent.btnDisable = this.$parent.btnLoader = true;
                this.fields.invoices = this.checkedInvoices.map(item => item.id);
                axios
                .post(`/commercial/bank/apparel-invoice`,this.fields)
                .then((response) => {
                    this.$parent.btnDisable = this.$parent.btnLoader = false;
                    $.notify(response.data.message,response.data.status);
                    if(response.data.status === 'success')
                    {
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
.sticky-head2{
    position: sticky;
    top: 30px;
    background: white;
    z-index: 999;
}

</style>
