<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">

                        </h5>
                        <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 40px;">
                        <div class="row">
                            <div class="col-sm-12 py-0">
                                <div class="panel-body py-0">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td><b>File No.</b></td>
                                                <td>{{ item.file.file_no  }} </td>
                                                <td><b>L/C Status</b></td>
                                                <td>{{ item.lc_status }} L/C</td>
                                            </tr>
                                            <tr>
                                                <td><b>Bank</b></td>
                                                <td>{{ item.bank.bank_name  }} </td>
                                                <td><b>Item</b></td>
                                                <td>{{ item.item }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>L/C No.</b></td>
                                                <td>{{ item.lc_number  }} </td>
                                                <td><b>L/C Date</b></td>
                                                <td>{{ item.lc_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Supplier</b></td>
                                                <td>{{ item.supplier.sup_name  }} </td>
                                                <td><b>Payment By</b></td>
                                                <td>{{ item.lc_currency }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Period</b></td>
                                                <td>{{ item.lc_period  }} </td>
                                                <td><b>From the Date of</b></td>
                                                <td>{{ item.from_date.from_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>B/L Date</b></td>
                                                <td>{{ item.bl_date  }} </td>
                                                <td><b>Airway B/L Date</b></td>
                                                <td>{{ item.airway_bl_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Interest</b></td>
                                                <td>{{ item.interest_text  }} </td>
                                                <td><b>L/C Type</b></td>
                                                <td>{{ item.lc_type.lc_type_name }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Suuplier Period</b></td>
                                                <td>{{ item.supplier_period  }} </td>
                                                <td><b>BBK Reference</b></td>
                                                <td>{{ item.bbk_reference_no }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Insurance Company</b></td>
                                                <td>{{ item.insurance_company  }} </td>
                                                <td><b>Insurance Company Address</b></td>
                                                <td>{{ item.insurance_company_address }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Remarks</b></td>
                                                <td colspan="3">{{ item.remarks  }} </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-sm-12 py-0">
                                <div class="panel-body py-0">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td><b>Cancel Amount</b></td>
                                                <td>{{ item.cancel_amount }} </td>
                                                <td><b>Cancel Date</b></td>
                                                <td>{{ item.cancel_date }}</td>
                                                <td><b>File Close Date</b></td>
                                                <td>{{ item.close_date }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="col-sm-12 py-0">
                                <div class="panel-body py-0">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Amendment No</th>
                                                <th class="text-center">Amendment Date</th>
                                                <th class="text-center">TOT L/C Amount</th>
                                                <th class="text-center">Increase/Decrease</th>
                                                <th class="text-center">{{ item.has_btb_child[0].amend_reason }} Amount</th>
                                                <th class="text-center">Exchange Rate</th>
                                                <th class="text-center">Credit Report</th>
                                                <th class="text-center">Currency</th>
                                                <th class="text-center">Marine Cover No.</th>
                                                <th class="text-center">Marine Cover Date</th>
                                                <th class="text-center">LCA No.</th>
                                                <th class="text-center">Last Shipment Date</th>
                                                <th class="text-center">Expiry Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="item.has_btb_child.length > 0">
                                                <tr v-for="(amend,i) in item.has_btb_child" :key="i">
                                                    <td class="text-center">{{ amend.amend_no }}</td>
                                                    <td class="text-center">{{ amend.amend_date }}</td>
                                                    <td class="text-right">{{ parseFloat(amend.amend_value ? amend.amend_value : 0).toFixed(2) }}</td>
                                                    <td class="text-center">{{ amend.amend_reason }}</td>
                                                    <td class="text-right">{{ parseFloat(amend.amount ? amend.amount : 0).toFixed(2) }}</td>
                                                    <td class="text-right">{{ parseFloat(amend.exchange_rate ? amend.exchange_rate : 0).toFixed(2) }}</td>
                                                    <td class="text-center">{{ amend.credit_report }}</td>
                                                    <td class="text-center">{{ amend.currency.currency_name }}</td>
                                                    <td class="text-center">{{ amend.marine_cover_no }}</td>
                                                    <td class="text-center">{{ amend.marine_cover_date }}</td>
                                                    <td class="text-center">{{ amend.lca_no }}</td>
                                                    <td class="text-center">{{ amend.last_ship_date }}</td>
                                                    <td class="text-center">{{ amend.expiry_date }}</td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr><td class="text-center text-danger" colspan="13">No Data Found</td></tr>
                                            </template>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="col-sm-12 py-0">
                                <div class="panel-body py-0">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td><b>LC Open <br>Charge USD</b></td>
                                                <td>{{ item.lc_open_charge }} </td>
                                                <td><b>Stamp Charge <br>BDT</b></td>
                                                <td>{{ item.stamp_charge }}</td>
                                                <td><b>Credit Report <br>Charge USD</b></td>
                                                <td>{{ item.credit_report_charge }}</td>
                                                <td><b>Vat on Credit <br>Charge BDT</b></td>
                                                <td>{{ item.vat_on_credit_report_charge }} </td>
                                                <td><b>LC Clause <br>Charge BDT</b></td>
                                                <td>{{ item.lc_clause_charge }}</td>
                                                <td><b>DC Amendment <br>Charge</b></td>
                                                <td>{{ item.dc_amendment_charge }}</td>
                                                <td><b>Minimum <br>Charge</b></td>
                                                <td colspan="5">{{ item.minimum_charge  }} </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</template>

<script>
export default {
    name:"ViewModal",
    props:['item'],
    created(){
        // console.log(this.item);    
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
</style>