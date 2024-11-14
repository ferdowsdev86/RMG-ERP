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
                               <template>IJO List {{ parseInt(type) === 1 ? 'Available For Gate In' : 'Available For Bill Submit' }}</template>
                           </h5>
                       </div>
                   </div>
               </div>
               <div class="modal-body">
                   <div class="row" v-if="$parent.ijoListLoader">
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
                   <div v-else class="row">
                       <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                           <div class="panel">
                               <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                   <table class="table table-bordered table-sm w-100" id="dataTable">
                                       <thead class="bg-primary">
                                           <tr>
                                               <th class="text-center sticky-head font-weight-bold">SL</th>
                                               <th class="text-center sticky-head font-weight-bold">Unit</th>
                                               <th class="text-center sticky-head font-weight-bold">Reference No</th>
                                               <th class="text-center sticky-head font-weight-bold">Amount</th>
                                               <th class="text-center sticky-head font-weight-bold">IOU No.</th>
                                               <th class="text-center sticky-head font-weight-bold">{{ parseInt(type) === 1 ? 'Sent Date' : 'Challan Date' }}</th>
                                           </tr>
                                       </thead>
                                       <tbody>
                                           <template v-if="ijo_list.length > 0">
                                               <tr v-for="(ijo,i) in ijo_list" :key="i">
                                                   <td class="text-center">{{i+1}}</td>
                                                   <td class="text-center">{{ ijo.unit.hr_unit_short_name }}</td>
                                                   <td class="text-center">{{ ijo.reference_no }}</td>
                                                   <td class="text-right" v-if="parseInt(type) === 1">{{ parseInt(ijo.send_to_gate_in) === 1 ? $parent.numberFormat(ijo.rel_purchase_order_items.filter(item => parseInt(item.send_to_gate_in) === 1).reduce((total,{total_price}) => parseFloat(total) + parseFloat(total_price||0),0)) : $parent.numberFormat(ijo.gross_price) }}</td>
                                                   <td class="text-right" v-else>{{ $parent.numberFormat(ijo.rel_good_receive_note.reduce((total,item) => parseFloat(total) + parseFloat(item.gross_price||0),0))}}</td>
                                                   <td class="text-center">{{ijo.iou?.iou_code}}</td>
                                                   <td class="text-center">{{ parseInt(type) === 1 ? $parent.dateFormat(ijo.updated_at) : $parent.dateFormat(ijo.rel_good_receive_note[0].received_date) }}</td>
                                               </tr>
                                               <tr>
                                                    <td colspan="3" class="text-right"><b>Total</b></td>
                                                    <td class="text-right"><b>{{ parseInt(type) === 1 ? $parent.numberFormat(ijo_list.reduce((total,item) => parseFloat(total) + (parseInt(item.send_to_gate_in) === 1 ? item.rel_purchase_order_items.filter(ijo_item => parseInt(ijo_item.send_to_gate_in) === 1).reduce((total_item_price,{total_price}) => parseFloat(total_item_price) + parseFloat(total_price||0),0) : parseFloat(item.gross_price||0)),0)) : totalGrossPrice() }}</b></td>
                                                    <td colspan="2"></td>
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
   name: "IJOListModal",
   props: ["ijo_list","type"],
   data() {
       return {

       };
   },
   methods: {
        totalGrossPrice() {
            if(parseInt(this.type) === 2)
            {
                return this.$parent.numberFormat(this.ijo_list.reduce((acc, item) => {
                    const sumPerItem = item.rel_good_receive_note.reduce((innerAcc, note) => innerAcc + parseFloat(note.gross_price||0), 0);
                    return acc + sumPerItem;
                }, 0));
            }else{
                return 0;
            }

        }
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
