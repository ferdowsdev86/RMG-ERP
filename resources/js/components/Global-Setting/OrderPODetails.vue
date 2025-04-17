<template>
    <div role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
           class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
           <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
               <div class="modal-content">
                   <div class="modal-header">
                       <div class="col-md-6 d-flex py-0">
                           <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                               data-placement="top" title="" data-original-title="Back to List">
                               <i class="las la-chevron-left"></i>
                           </a>
                           <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">{{ $parent.order_po_flag === 1 ? 'Closed PO List' : 'Pending PO List' }}</h5>

                       </div>
                       <div class="col-md-6 text-right py-0">
                           <button type="button" class="btn btn-sm btn-success hidden-print pull-right"
                               @click="excelDetailsDownload()" data-toggle="tooltip" data-placement="top" title="Download Excel"
                               data-original-title="Excel Download">
                               <i class="fa fa-file-excel-o"></i>
                           </button>
                       </div>
                   </div>
                   <div class="modal-body p-3">
                       <div id="report-section-fixed" style="height: 85vh;overflow: scroll;width: 100% !important;">

                               <table class="table fabric-dashboard-table-responsive table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100 erp-received"  border="1">
                                   <thead class="bg-primary">
                                       <tr class="text-center sticky-head">
                                        <th style="text-align: center;">SL</th>
                                            <th style="text-align: center;">Unit</th>
                                            <th style="text-align: center;">Buyer</th>
                                            <th style="text-align: center;">Style</th>
                                            <th style="text-align: center;">Order</th>
                                            <th style="text-align: center;">Order Qty</th>
                                            <th style="text-align: center;">Color</th>
                                            <th style="text-align: center;">Color Qty (Pcs)</th>
                                            <th style="text-align: center;">Cutting Qty (%) (Pcs)</th>
                                            <th style="text-align: center;"></th>
                                            <th style="text-align: center;">PO NO</th>
                                            <th style="text-align: center;">Country</th>
                                            <th style="text-align: center;">Ex-Fty</th>
                                            <th style="text-align: center;">PO Qty</th>
                                       </tr>
                                   </thead>
                                   <tbody>
                                       <template v-for="(order,i) in item">
                                            <tr v-for="(po,j) in order.po_list" :key="i">
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;">{{ i+1 }}</td>
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;">{{ $parent.attributes.units[order.unit_id] }} </td>
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;">{{ $parent.attributes.buyers[order.buyer_id] }} </td>
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: left;white-space: nowrap;">{{ order.stl_no }}</td>
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;white-space: nowrap;">{{ order.order_code }}</td>
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;">{{ order.order_qty }}</td>
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="order.clr_name">{{ order.clr_name }}</td>
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;">{{ order.clr_qty }}</td>
                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;">{{ order.total_plan_cut_qty }}</td>
                                                <td style="text-align: center;">{{ j+1 }}</td>
                                                <td style="text-align: center;">{{ po.po_no }}</td>
                                                <td style="text-align: center;">{{ po.cnt_name }}</td>
                                                <td style="text-align: center;">{{ po.po_ex_fty }}</td>
                                                <td style="text-align: center;">{{ po.po_qty }}</td>

                                            </tr>
                                       </template>
                                   </tbody>
                               </table>
                       </div>
                   </div>
               </div>
           </div>
       </div>
</template>

<script>
export default {
   name:"LaysheetDetails",
   data() {
       return {
       }
   },
   props:['item'],
   methods: {
       excelDetailsDownload() {
           var myBlob =  new Blob( [$("#report-section-fixed").html()] , {type:'application/vnd.ms-excel'});
           var url = window.URL.createObjectURL(myBlob);
           var a = document.createElement("a");
           document.body.appendChild(a);
           a.href = url;
           a.download = (this.$parent.order_po_flag === 1 ? 'closed-po-list' : 'pending-po-list')+".xls";
           a.click();
           setTimeout(function() {window.URL.revokeObjectURL(url);},0);
       },
   },
}
</script>

<style scoped>
.sticky-head{
   position:sticky;
   top:0;
   color: #fff;
   background: #089bab;
   z-index: 999;
}
</style>
