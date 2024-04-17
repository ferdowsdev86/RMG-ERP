<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
       <div class="modal-dialog modal-lg right-modal-width" role="document" >
           <div class="modal-content">
               <div class="modal-header">
                   <div class="row w-100">
                       <div class="col-md-12">
                           <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                               title="" data-original-title="Back" class="view prev_btn"
                               @click="$emit('hideModal')"><i class="las la-chevron-left"></i></a>
                           <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">
                               <template v-if="parseInt(type) === 1">Initial Stage Bills</template>
                               <template v-if="parseInt(type) === 2">Audit Stage Bills</template>
                               <template v-if="parseInt(type) === 3">Finance Stage Bills</template>
                           </h5>
                       </div>
                   </div>
               </div>
               <div class="modal-body">
                   <div class="row">
                       <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                           <div class="panel">
                               <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                   <table class="table table-bordered table-sm w-100" id="dataTable">
                                       <thead class="bg-primary">
                                           <tr>
                                               <th class="text-center sticky-head font-weight-bold">SL</th>
                                               <th class="text-center sticky-head font-weight-bold">Bill No</th>
                                               <th class="text-center sticky-head font-weight-bold">Date</th>
                                               <th class="text-center sticky-head font-weight-bold">Amount</th>
                                               <th class="text-center sticky-head font-weight-bold">Type</th>
                                           </tr>
                                       </thead>
                                       <tbody>
                                           <template v-if="bill_list.length > 0">
                                               <tr v-for="(bill,i) in bill_list" :key="i">
                                                   <td class="text-center">{{i+1}}</td>
                                                   <td class="text-center">{{ bill.bill_no }}</td>
                                                   <td class="text-center">{{ $parent.dateFormat(bill.bill_date) }}</td>
                                                   <td class="text-right">{{ $parent.numberFormat(bill.amount) }}</td>

                                                   <td class="text-center">
                                                    <button type="button" v-if="bill.source === 'pms'" class="btn btn-sm btn-outline-primary">Purchase Bill</button>
                                                    <button type="button" class="btn btn-sm btn-outline-success" v-else>Service Bill</button>
                                                   </td>
                                               </tr>
                                               <tr>
                                                    <td colspan="3" class="text-right"><b>Total</b></td>
                                                    <td class="text-right"><b>{{ $parent.numberFormat(bill_list.reduce((total,item) => parseFloat(total) + parseFloat(item.amount||0),0)) }}</b></td>
                                                    <td></td>
                                                </tr>
                                           </template>

                                       </tbody>
                                   </table>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
               <div class="modal-footer">
                   <div class="inner_buttons">
                       <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip"
                           data-dismiss="modal" @click="$emit('hideModal')"><i class="las la-times"></i> Close
                       </a>
                   </div>
               </div>
           </div>
       </div>
   </div>
</template>

<script>
export default {
   name: "BillStageModal",
   props: ["bill_list","type"],
   data() {
       return {

       };
   },
   methods: {

   },

};
</script>

<style scoped>
.modal-header {
   position: sticky;
   top: 0;
   background-color: inherit;
   z-index: 1055;
}

.modal-footer {
   position: fixed;
   bottom: 0;
   right: 0;
   width: 100%;
   background-color: inherit;
   z-index: 1055;
   background: #fff;
   z-index: 99999;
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
.sticky-head{
   position: sticky;
   top:0 !important;
   z-index:999;
   background: #0796a5;
   color: white;
}
#dataTable thead th,
#dataTable tbody td{font-size: 11px;}
</style>
