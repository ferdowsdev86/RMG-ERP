<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div class="modal-content">
                <div class="modal-header row py-0">
                    <div class="col-md-5 d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Payment Planning">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Create
                        </h5>
                    </div>
                    <div class="col-md-7 text-right">
                         <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                             @click="save()" :disabled="btnLoader">
                             <i :class="btnLoader ? 'fa fa-spinner fa-spin' : 'fa fa-save'"></i> Save
                         </button>
                    </div>
                    

                </div>
                <div class="modal-body" style="margin-top: 20px;">
                    <div class="container-fluid">
                        <div class="row pt-1">
                            <div class="col-2 pb-0">
                                <div class="form-group has-required has-float-label mb-0">
                                   <v-select v-model="field.type"
                                    :options="$parent.types"
                                    label="name"
                                    :reduce="(item) => item.value" id="type"
                                    placeholder="Type">
                                    </v-select>
                                    <label for="type">Type</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-required has-float-label mb-0">
                                   <v-select v-model="field.unit_id"
                                    :options="Object.values($parent.attributes.units)"
                                    label="name"
                                    :reduce="(item) => item.id" id="unit_id"
                                    placeholder="Unit">
                                    </v-select>
                                    <label for="unit_id">Unit</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-required has-float-label mb-0">
                                   <v-select v-model="field.buyer_id"
                                    :options="Object.values($parent.attributes.buyers)"
                                    label="name"
                                    :reduce="(item) => item.id" id="buyer_id"
                                    placeholder="Buyer">
                                    </v-select>
                                    <label for="buyer_id">Buyer</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-required has-float-label mb-0">
                                   <v-select v-model="field.bank_id"
                                    :options="Object.values($parent.attributes.banks)"
                                    label="name"
                                    :reduce="(item) => item.id" id="bank_id"
                                    placeholder="Bank">
                                    </v-select>
                                    <label for="bank_id">Bank</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-required has-float-label mb-0">
                                   <v-select v-model="field.file_id"
                                    :options="Object.values($parent.attributes.files)"
                                    label="name"
                                    :reduce="(item) => item.id" id="file_id"
                                    placeholder="File No.">
                                    </v-select>
                                    <label for="file_id">File No.</label>
                                </div>
                            </div>
                            
                            <div class="col-2 pb-0">
                                <button type="button" class="btn btn-success btn-sm" @click="fetchInvoices()">Search</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2 pb-0">
                                <div class="form-group has-required has-float-label mb-0">
                                    <input type="date" class="form-control" id="discount_date"
                                        v-model="field.discount_date" placeholder="Date" autocomplete="off" />
                                    <label for="discount_date">Discount Date</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label mb-0">
                                    <input type="number" class="form-control text-right" id="interest_rate"
                                        v-model.number="field.interest_rate" placeholder="Interest Rate" autocomplete="off" />
                                    <label for="interest_rate">Interest Rate (%)</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label mb-0">
                                    <input type="number" class="form-control text-right" id="total_value"
                                        v-model.number="field.total_value" placeholder="Total Value" autocomplete="off" />
                                    <label for="total_value">Total Value ($)</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="field.type">
                                <div class="form-group has-float-label mb-0">
                                    <input type="number" class="form-control text-right" id="total_discount_value"
                                        v-model.number="field.total_discount_value" :placeholder="`Total ${field.type === 2 ? 'Discount' : 'RF'} Value`" autocomplete="off" />
                                    <label for="total_discount_value">Total {{ field.type === 2 ? 'Discount' : 'RF' }} Value ($)</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="Number(field.type) === 3">
                                <div class="form-group has-float-label mb-0">
                                    <input type="number" class="form-control text-right" id="total_bank_charge"
                                        v-model.number="field.total_bank_charge" :placeholder="`Total Bank Charge`" autocomplete="off" />
                                    <label for="total_bank_charge">Total Bank Charge ($)</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="Number(field.type) === 3">
                                <div class="form-group has-float-label mb-0">
                                    <input type="number" class="form-control text-right" id="total_prepaid_interest"
                                        v-model.number="field.total_prepaid_interest" :placeholder="`Total Prepaid Interest`" autocomplete="off" />
                                    <label for="total_prepaid_interest">Total Prepaid Interest ($)</label>
                                </div>
                            </div>
                        </div>


                        <div class="row" v-if="loader">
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
                        <div v-else class="w-100 table-responsive" style="height: calc(100dvh - 80px); margin-top: 25px;">
                            <div class="mb-2 d-flex justify-content-between align-items-center">
                                <input type="text" class="form-control form-control-sm"
                                    v-model="invoiceSearch" placeholder="Search invoice / bill no / value..." />
                            </div>

                            <table class="table table-sm table-bordered w-100 custom-table">
                                <thead class="bg-primary">
                                    <tr class="text-center">
                                        <th style="width: 40px" class="text-center">
                                            <input
                                                type="checkbox"
                                                v-model="checkAll"
                                                @change="toggleCheckAll"
                                            />
                                        </th>
                                        <th>Invoice No</th>
                                        <th>Bank Bill No</th>
                                        <th>Statement Date</th>
                                        <th class="text-right">Invoice Value</th>
                                        <th class="text-right">{{ field.type === 2 ? 'Discount' : 'RF' }} Value ($)</th>
                                        <th class="text-right" v-if="Number(field.type) === 3">Bank Charge ($)</th>
                                        <th class="text-right" v-if="Number(field.type) === 3">Prepaid Interest ($)</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-if="filteredInvoices.length === 0">
                                        <td colspan="8" class="text-center text-danger">
                                            No invoice found
                                        </td>
                                    </tr>

                                    <tr v-for="invoice in filteredInvoices" :key="invoice.id">
                                        <td class="text-center">
                                            <input
                                                type="checkbox"
                                                v-model="invoice.checked"
                                                @change="toggleSingleInvoice"
                                            />
                                        </td>

                                        <td>{{ invoice.invoice_no }}</td>
                                        <td>{{ invoice.bank_bill_no }}</td>
                                        <td>{{ invoice.statement_date }}</td>

                                        <td class="text-right">
                                            {{ Number(invoice.value || 0).toFixed(2) }}
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                class="form-control form-control-sm text-right"
                                                v-model.number="invoice.discount_value"
                                                @input="syncSelectedInvoices"
                                                :disabled="!invoice.checked"
                                            />
                                        </td>

                                        <td v-if="Number(field.type) === 3">
                                            <input
                                                type="number"
                                                class="form-control form-control-sm text-right"
                                                v-model.number="invoice.bank_charge"
                                                @input="syncSelectedInvoices"
                                                :disabled="!invoice.checked"
                                            />
                                        </td>

                                        <td v-if="Number(field.type) === 3">
                                            <input
                                                type="number"
                                                class="form-control form-control-sm text-right"
                                                v-model.number="invoice.prepaid_interest"
                                                @input="syncSelectedInvoices"
                                                :disabled="!invoice.checked"
                                            />
                                        </td>
                                    </tr>
                                </tbody>

                                <tfoot v-if="field.invoices.length">
                                    <tr class="font-weight-bold">
                                        <td colspan="4" class="text-right">Total</td>
                                        <td class="text-right">{{ selectedInvoiceTotal.toFixed(2) }}</td>
                                        <td class="text-right">{{ selectedDiscountTotal.toFixed(2) }}</td>
                                        <td class="text-right" v-if="Number(field.type) === 3">
                                            {{ selectedBankChargeTotal.toFixed(2) }}
                                        </td>
                                        <td class="text-right" v-if="Number(field.type) === 3">
                                            {{ selectedPrepaidInterestTotal.toFixed(2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "DiscountingCreate",
    data() {
        return {
            loader: false,
            btnLoader:false,
            invoiceSearch: "",
            field: {
                type: null,
                unit_id: null,
                buyer_id: null,
                bank_id: null,
                file_id: null,
                discount_date: null,
                interest_rate: null,
                total_value: 0,
                total_discount_value: 0,
                total_bank_charges: 0,
                total_prepaid_interest: 0,
                invoices: []
            },
            checkAll: null,
            export_invoices: []
        };
    },
    created() {

    },
    computed: {
        filteredInvoices() {
            let search = String(this.invoiceSearch || "").toLowerCase();

            if (!search) {
                return this.export_invoices;
            }

            return this.export_invoices.filter((item) => {
                return (
                    String(item.invoice_no || "").toLowerCase().includes(search) ||
                    String(item.bank_bill_no || "").toLowerCase().includes(search) ||
                    String(item.statement_date || "").toLowerCase().includes(search) ||
                    String(item.value || "").toLowerCase().includes(search)
                );
            });
        },

        selectedInvoiceTotal() {
            return this.field.invoices.reduce((total, item) => {
                return total + Number(item.value || 0);
            }, 0);
        },

        selectedDiscountTotal() {
            return this.field.invoices.reduce((total, item) => {
                return total + Number(item.discount_value || 0);
            }, 0);
        },

        selectedBankChargeTotal() {
            return this.field.invoices.reduce((total, item) => {
                return total + Number(item.bank_charge || 0);
            }, 0);
        },

        selectedPrepaidInterestTotal() {
            return this.field.invoices.reduce((total, item) => {
                return total + Number(item.prepaid_interest || 0);
            }, 0);
        }
    },

    methods: {
        fetchInvoices() {
            if(this.field.type && this.field.unit_id && this.field.buyer_id && this.field.bank_id && this.field.file_id){
                this.loader = true;
                this.export_invoices = [];
                axios.get('/commercial/bank/discounting/create', {
                    params: {
                        type: this.field.type,
                        unit_id: this.field.unit_id,
                        buyer_id: this.field.buyer_id,
                        bank_id: this.field.bank_id,
                        file_id: this.field.file_id,
                }})
                .then(res => {
                    this.loader = false;
                    if(res.data.status === 'error')
                    {
                        $.notify(res.data.message,res.data.status);
                        return;
                    }
                    this.export_invoices = (res.data.invoices || []).map((item) => {
                            return {
                                ...item,
                                checked: false
                            };
                        });
                })
                .catch(err => {
                    this.loader = false;
                    console.log(err);
                })
            }else{
                $.notify('Please select all the fields to fetch invoices','error');
            }
        },
        toggleCheckAll() {
            this.filteredInvoices.forEach((invoice) => {
                invoice.checked = this.checkAll;
            });

            this.syncSelectedInvoices();
        },

        toggleSingleInvoice() {
            this.checkAll =
                this.filteredInvoices.length > 0 &&
                this.filteredInvoices.every((invoice) => invoice.checked);

            this.syncSelectedInvoices();
        },

        syncSelectedInvoices() {
            this.field.invoices = this.export_invoices
                .filter((invoice) => invoice.checked)
                .map((invoice) => {
                    return {
                        id: invoice.id,
                        invoice_no: invoice.invoice_no,
                        value: Number(invoice.value || 0),
                        unit_id: invoice.unit_id,
                        file_id: invoice.file_id,
                        buyer_id: invoice.buyer_id,
                        bank_id: invoice.bank_id,
                        bank_bill_no: invoice.bank_bill_no,
                        statement_date: invoice.statement_date,
                        discount_value: Number(invoice.discount_value || 0),
                        bank_charge: Number(invoice.bank_charge || 0),
                        prepaid_interest: Number(invoice.prepaid_interest || 0)
                    };
                });

            this.field.total_value = this.selectedInvoiceTotal;
            this.field.total_discount_value = this.selectedDiscountTotal;
            this.field.total_bank_charge = this.selectedBankChargeTotal;
            this.field.total_prepaid_interest = this.selectedPrepaidInterestTotal;
        },
        save()
        {
            if(this.btnLoader) return;
            if(confirm("Are you sure to save?")) {
                if(!this.field.type){
                    $.notify('Please select type','error');
                    return;
                }
                if(!this.field.unit_id){
                    $.notify('Please select unit','error');
                    return;
                }
                if(!this.field.buyer_id){
                    $.notify('Please select buyer','error');
                    return;
                }
                 if(!this.field.bank_id){
                    $.notify('Please select bank','error');
                    return;
                }
                 if(!this.field.file_id){
                    $.notify('Please select file no','error');
                    return;
                }
                if(!this.field.discount_date){
                    $.notify('Please select discount date','error');
                    return;
                }
                if(Number(this.field.total_discount_value) <= 0){
                    $.notify(`Total ${Number(this.field.type) === 2 ? 'Discount' : 'RF'} value must be greater than zero`,'error');
                    return;
                }
                if(this.field.invoices.length === 0){
                    $.notify('Please select at least one invoice','error');
                    return;
                }
                const result = new Date().toISOString().slice(0,10).replace(/-/g,'') + Math.floor(Math.random() * 900000 + 100000);
                this.field.ref_no = result;
                this.btnLoader = true;
                axios.post('/commercial/bank/discounting', this.field)
                .then(res => {
                    this.btnLoader = false;
                    if(res.data.status === 'error')
                    {
                        $.notify(res.data.message,res.data.status);
                        return;
                    }
                    $.notify(res.data.message,res.data.status);
                    this.$parent.getListData();
                    this.$emit('hideModal', true);
                })
                .catch(err => {
                    this.btnLoader = false;
                    console.log(err);
                })
            }
            
        }

    },
};
</script>
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>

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
.form-control {
    height: 35px !important;
    width: 100% !important;
}
.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}
/* .v-select.select-data.vs--single.vs--searchable {
    width: 95px;
} */

.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}

/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type="number"] {
    -moz-appearance: textfield;
}
.sticky-footer {
    background: aliceblue;
    position: sticky;
    bottom: 0;
    box-shadow: 0 1px 2px 1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 99;
}
.custom-table th,.custom-table td{
    white-space: nowrap;
    vertical-align: middle !important;
}
</style>
