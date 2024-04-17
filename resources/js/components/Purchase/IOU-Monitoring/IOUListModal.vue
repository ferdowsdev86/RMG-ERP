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
                           <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">IOU List</h5>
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
                                               <th class="text-center sticky-head font-weight-bold">IOU No</th>
                                               <th class="text-center sticky-head font-weight-bold">Date</th>
                                               <th class="text-center sticky-head font-weight-bold">Outstanding Amount</th>
                                           </tr>
                                       </thead>
                                       <tbody>
                                           <template v-if="iou_list.length > 0">
                                               <tr v-for="(iou,i) in iou_list" :key="i">
                                                   <td class="text-center">{{i+1}}</td>
                                                   <td class="text-center">{{ iou.iou_code }}</td>
                                                   <td class="text-center">{{ $parent.dateFormat(iou.iou_date) }}</td>
                                                   <td class="text-right">{{ $parent.numberFormat(iou.due_amount) }}</td>
                                               </tr>
                                               <tr>
                                                    <td colspan="3" class="text-right"><b>Total</b></td>
                                                    <td class="text-right"><b>{{ $parent.numberFormat(iou_list.reduce((total,item) => parseFloat(total) + parseFloat(item.due_amount||0),0)) }}</b></td>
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
   name: "IOUListModal",
   props: ["iou_list"],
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
