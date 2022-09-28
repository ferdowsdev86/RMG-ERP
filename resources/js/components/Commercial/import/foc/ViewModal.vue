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
                                            <td>{{ item.file_no  }} </td>
                                            <td><b>Invoice No.</b></td>
                                            <td>{{ item.invoice_no  }} </td>
                                            <td><b>Invoice Date</b></td>
                                            <td>{{ item.invoice_date }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>L/C No.</b></td>
                                            <td>{{ item.lc_contract_no  }} </td>
                                            <td><b>L/C Date</b></td>
                                            <td>{{ item.contract_issue_date }}</td>
                                            <td><b>Item</b></td>
                                            <td>{{ item.item }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Ship Mode</b></td>
                                            <td>{{ item.ship_mode  }} </td>
                                            <td><b>Delivered To</b></td>
                                            <td>{{ item.hr_unit_name }}</td>
                                            <td><b>Challan No.</b></td>
                                            <td>{{ item.challan_no }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>B/L No.</b></td>
                                            <td>{{ item.bl_no  }} </td>
                                            <td><b>H B/L</b></td>
                                            <td>{{ item.hbl_no }}</td>
                                            <td><b>B/L Date</b></td>
                                            <td>{{ item.bl_date }}</td>
                                        </tr>

                                        <tr>
                                            <td><b>Supplier</b></td>
                                            <td>{{ item.sup_name  }} </td>
                                            <td><b>Value</b></td>
                                            <td>{{ item.value }}</td>
                                            <td><b>Quantity</b></td>
                                            <td>{{ item.quantity }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Weight</b></td>
                                            <td>{{ item.weight  }} </td>
                                            <td><b>Package</b></td>
                                            <td>{{ item.package }}</td>
                                            <td><b>Doc. Type</b></td>
                                            <td>{{ item.doc_type }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Doc. Date</b></td>
                                            <td>{{ item.doc_date  }} </td>
                                            <td><b>Doc. Disp. Date</b></td>
                                            <td>{{ item.doc_dispatch_date }}</td>
                                            <td><b>Berth Date</b></td>
                                            <td>{{ item.berth_date }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Examine Date</b></td>
                                            <td>{{ item.examine_date  }} </td>
                                            <td><b>Delivery Date</b></td>
                                            <td>{{ item.delivery_date }}</td>
                                            <td><b>Noting Date</b></td>
                                            <td>{{ item.noting_date }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Assesment Date</b></td>
                                            <td>{{ item.assesment_date  }} </td>
                                            <td><b>Arive Date</b></td>
                                            <td>{{ item.fac_arrive_date }}</td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-12 py-0">
                            <div class="panel-body py-0">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr class="bg-primary">
                                            <td class="text-center">Sl</td>
                                            <td class="text-center">PO No.</td>
                                            <td class="text-center">Order No.</td>
                                            <td class="text-center">Style No.</td>
                                            <td class="text-center">Country</td>
                                            <td class="text-center">Date</td>
                                        </tr>
                                        <tr v-show="item.po_list.length" v-for="(po,i) in item.po_list" :key="i">
                                            <td>{{ i+1 }}</td>
                                            <td>{{ po.po_no }}</td>
                                            <td>{{ po.order_code }}</td>
                                            <td>{{ po.stl_no }}</td>
                                            <td>{{ po.cnt_name }}</td>
                                            <td>{{ po.delivery_date }}</td>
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