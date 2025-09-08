<template>
    <div>
        <div class="modal right fade show" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Order Details </h5>
                            </div>
                            <div class="col-4 p-0 text-center">
                                
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                            <div class="modal-content-result" id="content-result-common">
                                <div class="panel">
                                    <div v-if="!modalLoading" class="panel-body pl-0 pr-0">
                                        <h5 class="text-center font-weight-bold">Order Details Report</h5>
                                        <h5 class="text-center">Unit: <span class="font-weight-bold">{{ modal_result.unit }}</span> </h5>
                                        <div>
                                            <table class="table table-borderless">
                                              <tr>
                                                <td>
                                                  <h5 class="fwb">Total Qty {{ modal_result.summary?.total_order }}</h5>
                                                </td>
                                                <td>
                                                  <h5 class="fwb">Total Fob {{ modal_result.summary?.total_fob }}</h5>
                                                </td>
                                                <td>
                                                  <h5 class="fwb">Total CM {{ modal_result.summary?.total_cm }}</h5>
                                                </td>
                                                <td>
                                                  <h5 class="fwb">Total Cutting {{ modal_result.summary?.total_cutting }}</h5>
                                                </td>
                                                <td>
                                                  <h5 class="fwb">Total Ship {{ modal_result.summary?.total_ship }}</h5>
                                                </td>
                                              </tr>
                                            </table>
                                        </div>
                                        <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                        <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                            <thead>
                                                <tr class="text-center sticky-top active">
                                                    <th class="bg-custom text-white">Order No </th>
                                                    <th nowrap class="bg-custom text-white" style= "width:6% !important">Order Delivery</th>
                                                    <th class="bg-custom text-white">Style</th>
                                                    <th class="bg-custom text-white">Season </th>
                                                    <th class="bg-custom text-white">Product </th>
                                                    <!-- <th nowrap class="bg-custom text-white">OS Unit</th> -->
                                                    <!-- <th class="bg-custom text-white">Buyer</th> -->
                                                    <th nowrap class="bg-custom text-white">Order Qty</th>
                                                    <th nowrap class="bg-custom text-white">Clr Name</th>
                                                    <th class="bg-custom text-white">Transfer Type</th>
                                                    <th class="bg-custom text-white">CM</th>
                                                    <th class="bg-custom text-white">FOB</th>
                                                    <th nowrap class="bg-custom text-white">PO No</th>
                                                    <th nowrap class="bg-custom text-white">Qty</th>
                                                    <th class="bg-custom text-white">Cutting</th>
                                                    <th class="bg-custom text-white">Sewing</th>
                                                    <th class="bg-custom text-white">Wash Send</th>
                                                    <th class="bg-custom text-white">Wash Receive</th>
                                                    <th class="bg-custom text-white">Finish</th>
                                                    <th class="bg-custom text-white">Packing</th>
                                                    <th class="bg-custom text-white">Ship</th>
                                                </tr>
                                            </thead>

                                            <tbody class="xyz-body">
                                                <template v-for="mn_data in modal_result.data">
                                                    <tr class="fwb text-center">
                                                        <td nowrap="">{{ mn_data.month_year }}</td>
                                                        <td colspan="7"></td>
                                                        <!-- <td>{{ mn_data.summary.total_order }}</td> -->
                                                        <td></td>
                                                        <td></td>
                                                        <!-- <td>{{ mn_data.summary.total_cm }}</td> -->
                                                        <td></td>
                                                        <td>{{ mn_data.summary.total_clr_qty }}</td>
                                                        <td>{{ mn_data.summary.total_cutting }}</td>
                                                        <td>{{ mn_data.summary.total_sewing }}</td>
                                                        <td>{{ mn_data.summary.total_wash_send }}</td>
                                                        <td>{{ mn_data.summary.total_wash }}</td>
                                                        <td>{{ mn_data.summary.total_finish }}</td>
                                                        <td>{{ mn_data.summary.total_packing }}</td>
                                                        <td>{{ mn_data.summary.total_ship }}</td>
                                                    </tr>
                                                    <tr v-for="(item, f) in mn_data.data" :key="f" class="">
                                                        <td nowrap class="bg-custom1">{{ item.os_order_code }}</td>
                                                        <td class="bg-custom1">{{ item.delivery_date }}</td>
                                                        <td class="bg-custom1" nowrap>
                                                            <a data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a>
                                                        </td>
                                                        <td class="bg-custom1">{{ item.season }}</td>
                                                        <td class="bg-custom1">{{ item.product_type }}</td>
                                                        <!-- <td>{{ item.os_unit_id }}</td> -->
                                                        <!-- <td>{{ item.buyer_id }}</td> -->
                                                        <td class="bg-custom1">{{ item.order_qty }}</td>
                                                        <td class="bg-custom1">{{ modal_result.color_data[item.clr_id] || '-' }}</td>
                                                        <td class="bg-custom1">{{ item.type }}</td>
                                                        <td class="bg-custom1">{{ item.cm }}</td>
                                                        <td class="bg-custom1">{{ item.order_fob }}</td>
                                                        <td class="bg-custom1">{{ item.po_no }}</td>
                                                        <td class="bg-custom1">{{ item.clr_qty }}</td>
                                                        <td class="bg-custom1">{{ item.cutting_qty }}</td>
                                                        <td class="bg-custom1" :class="item.sewing_achive_status == false?'bg-danger':''">
                                                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" :title="item.lastSewQty" :data-original-title="item.lastSewQty">{{ item.sewing_qty }}</a>
                                                        </td>
                                                        <td class="bg-custom1">{{ item.wash_send }}</td>
                                                        <td class="bg-custom1">{{ item.wash_qty }}</td>
                                                        <!-- <td class="bg-custom1">{{ item.finish_qty }}</td> -->
                                                        <td class="bg-custom1" :class="item.finish_achive_status == false?'bg-danger':''">
                                                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" :title="item.lastFinishQty" :data-original-title="item.lastFinishQty">{{ item.finish_qty }}</a>
                                                        </td>
                                                        <td class="bg-custom1">{{ item.packing_qty }}</td>
                                                        <td class="bg-custom1">{{ item.ship_qty }}</td>
                                                    </tr>
                                                </template>
                                                
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                    <div v-else class="panel-body pl-0 pr-0">
                                        <div class="pageload report-section-fixed">
                                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                        </div>    
                                    </div>
                                </div>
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
        name: "OSNTbaDetailsModal",
        props: ['data'],
    }
</script>