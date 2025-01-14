<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0" id="report-section" style="">
                <div class="row">
                    <div class="col pr-0">
                        <div class="iq-card">
                           <div class="iq-card-body iq-bg-primary rounded-4">
                              <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle iq-card-icon">
                                    <!-- <i class="las la-cut icon-size"></i> -->
                                    <img :src="url+'/assets/images/operation/cutting-opr-clr.png'" alt="">
                                    <h5 class="icon-btn-font">CUTTING</h5>
                                </div>
                                <div class="text-end">
                                    <!-- <h2 class="mb-0"><span class="counter">5600</span></h2> -->
                                    <!-- <table class="table table-bordered table-hover">
                                        <tr style="background:#fff">
                                            <th>Prod</th>
                                            <th>1000</th>
                                        </tr>
                                        <tr style="background:#fff">
                                            <th>WIP</th>
                                            <th>1000</th>
                                        </tr>
                                    </table> -->
                                    <h5 class="">Prod - {{ resultData.order_cutting }}</h5>
                                    <h5 class="">WIP&nbsp; - {{ resultData.cutting_wip }}</h5>
                                </div>
                              </div>
                           </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="iq-card">
                           <div class="iq-card-body iq-bg-success rounded-4">
                              <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle iq-card-icon">
                                    <img :src="url+'/assets/images/operation/sewing-opr-clr.png'" alt="">
                                    <h5 class="icon-btn-font">SEWING</h5>
                                </div>
                                <div class="text-end">
                                    <!-- <h2 class="mb-0"><span class="counter">3450</span></h2> -->
                                    <h5 class="">Input : {{ resultData.sewing_in }}</h5>
                                    <h5 class="">Prod&nbsp; : {{ resultData.order_sewing }}</h5>
                                    <h5 class="">WIP&nbsp;&nbsp; : {{ resultData.sewing_wip }}</h5>
                                </div>
                              </div>
                           </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="iq-card">
                           <div class="iq-card-body iq-bg-danger rounded-4">
                              <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle iq-card-icon">
                                    <img :src="url+'/assets/images/operation/washing-opr-clr.png'" alt="">
                                    <h5 class="icon-btn-font">WASH</h5>
                                </div>
                                 <div class="text-end">
                                    <!-- <h2 class="mb-0"><span class="counter">3500</span></h2> -->
                                    <h5 class="">Send&nbsp;&nbsp;&nbsp; : {{ resultData.wash_in }}</h5>
                                    <h5 class="">Receive : {{ resultData.order_wash }}</h5>
                                    <h5 class="">WIP&nbsp;&nbsp;&nbsp;&nbsp; : {{ resultData.wash_wip }}</h5>
                                 </div>
                              </div>
                           </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="iq-card">
                           <div class="iq-card-body iq-bg-primary rounded-4">
                              <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle iq-card-icon">
                                    <img :src="url+'/assets/images/operation/finishing-opr-clr.png'" alt="">
                                    <h5 class="icon-btn-font">FINISHING</h5>
                                </div>
                                 <div class="text-end">
                                    <!-- <h2 class="mb-0"><span class="counter">4500</span></h2> -->
                                    <h5 class="">Input : {{ resultData.finishing_in }}</h5>
                                    <h5 class="">Prod&nbsp; : {{ resultData.order_finishing }}</h5>
                                    <h5 class="">WIP&nbsp;&nbsp; : {{ resultData.finishing_wip }}</h5>
                                 </div>
                              </div>
                           </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="iq-card">
                           <div class="iq-card-body iq-bg-warning rounded-4">
                              <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle iq-card-icon">
                                    <img :src="url+'/assets/images/operation/packing-opr-clr.png'" alt="">
                                    <h5 class="icon-btn-font">PACKING</h5>
                                </div>
                                 <div class="text-end">
                                    <h2 class="mb-0"><span class="counter f-14 fwb">{{ resultData.order_packing }}</span></h2>
                                 </div>
                              </div>
                           </div>
                        </div>
                    </div>
                    <div class="col pr-0">
                        <div class="iq-card">
                           <div class="iq-card-body iq-bg-info rounded-4">
                              <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle iq-card-icon">
                                    <img :src="url+'/assets/images/operation/shipment-opr-clr.png'" alt="">
                                    <h5 class="icon-btn-font">SHIPMENT</h5>
                                </div>
                                <div class="text-end">
                                    <h2 class="mb-0" style="line-height: 10px; text-align: center;"><span class="counter f-14 fwb">{{ resultData.order_ship_qty }}</span></h2>
                                    
                                    <h5 class="f-12"><a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Based On Cut Qty">Cut : {{ resultData.cut_to_ship_percent }} %</a></h5>
                                    <h5 class="f-12"><a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Based On Order Qty">Order : {{ resultData.ord_to_ship_percent }} %</a></h5>
                                </div>
                              </div>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="panel" style="background:#eff7f8">
            <div class="panel-body" id="report-section">
                <div class="row">
                    <!-- <div class="col-3">
                        <div class="iq-card">
                           <div class="iq-card-header d-flex justify-content-between">
                              <div class="iq-header-title">
                                 <h4 class="card-title">Activity</h4>
                              </div>
                              
                           </div>
                           <div class="iq-card-body">
                              <ul class="iq-timeline">
                                 <li>
                                    <div class="timeline-dots-fill"></div>
                                    <h6 class="float-start mb-2 text-dark"><i class="ri-user-fill"></i> 5 min ago</h6>
                                    <small class="float-end mt-1">Active</small>
                                    <div class="d-inline-block w-100">
                                       <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque scelerisque
                                       </p>
                                    </div>
                                 </li>
                                 <li>
                                    <div class="timeline-dots-fill bg-success"></div>
                                    <h6 class="float-start mb-2 text-dark"><i class="ri-user-fill"></i> 6 min ago</h6>
                                    <small class="float-end mt-1">Away</small>
                                    <div class="d-inline-block w-100">
                                       <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque scelerisque
                                       </p>
                                    </div>
                                 </li>
                                 <li>
                                    <div class="timeline-dots-fill bg-info"></div>
                                    <h6 class="float-start mb-2 text-dark"><i class="ri-user-fill"></i> 10 min ago</h6>
                                    <small class="float-end mt-1">Active</small>
                                    <div class="d-inline-block w-100">
                                       <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque scelerisque
                                       </p>
                                    </div>
                                 </li>
                                 <li>
                                    <div class="timeline-dots-fill bg-warning"></div>
                                    <h6 class="float-start mb-2 text-dark"><i class="ri-user-fill"></i> 15 min ago</h6>
                                    <small class="float-end mt-1">Offline</small>
                                    <div class="d-inline-block w-100">
                                       <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque scelerisque
                                       </p>
                                    </div>
                                 </li>
                                 <li>
                                    <div class="timeline-dots-fill bg-danger"></div>
                                    <h6 class="float-start mb-2 text-dark"><i class="ri-user-fill"></i> 18 min ago</h6>
                                    <small class="float-end mt-1">Away</small>
                                    <div class="d-inline-block w-100">
                                       <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque scelerisque
                                       </p>
                                    </div>
                                 </li>
                              </ul>
                           </div>
                        </div>    
                    </div> -->
                    <div class="col-12">
                        <div class="iq-card">
                            <div class="iq-card-body table-responsive">
                                <table class="table table-striped table-bordered">
                                  <thead class="table-dark">
                                     <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">PO&nbsp;No</th>
                                        <th scope="col">Color&nbsp;Name</th>
                                        <th scope="col">ExFactory&nbsp;Date</th>
                                        <th scope="col">PO&nbsp;Qty</th>
                                        <th scope="col">Cutting</th>
                                        <th scope="col">Cutting&nbsp;WIP</th>
                                        <th scope="col">Sewing</th>
                                        <th scope="col">Sewing&nbsp;WIP</th>
                                        <th scope="col">Wash</th>
                                        <th scope="col">Wash&nbsp;WIP</th>
                                        <th scope="col">Finishing</th>
                                        <th scope="col">Finishing&nbsp;WIP</th>
                                        <th scope="col">Packing</th>
                                        <th scope="col">Ship</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                     <tr v-for="(po,j) in resultData.po_list">
                                        <td>{{++j}}</td>
                                        <td>{{ po.po_no }}</td>
                                        <td>{{ po.clr_name }}</td>
                                        <td>{{ po.po_ex_fty }}</td>
                                        <td>{{ po.po_qty }}</td>
                                        <td>{{ po.po_cutting }}</td>
                                        <td>{{ po.cutting_wip }}</td>
                                        <td>
                                            <a v-if="parseInt(po.po_sewing) > parseInt(po.po_cutting)" class="text-red fwb" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" :data-original-title="'Sewing Qty('+po.po_sewing+') is more than Cutting Qty('+po.po_cutting+')'">
                                                {{ po.po_sewing }}
                                            </a>
                                            <p v-else>
                                                {{ po.po_sewing }}
                                            </p>
                                            
                                        </td>
                                        <td>{{ po.sewing_wip }}</td>
                                        <td>
                                            <a v-if="parseInt(po.po_wash) > parseInt(po.po_sewing)" class="text-red fwb" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" :data-original-title="'Wash Qty('+po.po_wash+') is more than Sewing Qty('+po.po_sewing+')'">
                                                {{ po.po_wash }}
                                            </a>
                                            <p v-else>
                                                {{ po.po_wash }}
                                            </p>
                                        </td>
                                        <td>{{ po.wash_wip }}</td>
                                        <td>
                                            <a v-if="parseInt(po.po_finishing) > parseInt(po.po_wash)" class="text-red fwb" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" :data-original-title="'Finishing Qty('+po.po_finishing+') is more than Wash Qty ('+po.po_wash+')'">
                                                {{ po.po_finishing }}
                                            </a>
                                            <p v-else>
                                                {{ po.po_finishing }}
                                            </p>
                                        </td>
                                        <td>{{ po.finishing_wip }}</td>
                                        <td>
                                            <a v-if="parseInt(po.po_packing) > parseInt(po.po_finishing)" class="text-red fwb" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" :data-original-title="'Packing Qty('+po.po_packing+') is more than Finishing Qty ('+po.po_finishing+')'">
                                                {{ po.po_packing }}
                                            </a>
                                            <p v-else>
                                                {{ po.po_packing }}
                                            </p>
                                        </td>
                                        <td>
                                            <a v-if="parseInt(po.po_ship_qty) > parseInt(po.po_packing)" class="text-red fwb" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" :data-original-title="'Shipment Qty('+po.po_ship_qty+') is more than Packing Qty ('+po.po_packing+')'">
                                                {{ po.po_ship_qty }}
                                            </a>
                                            <p v-else>
                                                {{ po.po_ship_qty }}
                                            </p>
                                        </td>
                                     </tr>
                                     <tr v-if="resultData.po_list.length > 0">
                                        <td colspan="4"><h4 class="text-center">Total</h4></td>
                                        <td><h4>{{ resultData.po_qty }}</h4></td>
                                        <td><h4 class="">{{ resultData.order_cutting }}</h4></td>
                                        <td><h4 class="">{{ resultData.cutting_wip }}</h4></td>
                                        <td><h4 :class="resultData.order_sewing > resultData.order_cutting?'text-red fwb':''">{{ resultData.order_sewing }}</h4></td>
                                        <td><h4 class="">{{ resultData.sewing_wip }}</h4></td>
                                        <td><h4 :class="resultData.order_wash > resultData.order_sewing?'text-red fwb':''">{{ resultData.order_wash }}</h4></td>
                                        <td><h4 class="">{{ resultData.wash_wip }}</h4></td>
                                        <td><h4 :class="resultData.order_finishing > resultData.order_wash?'text-red fwb':''">{{ resultData.order_finishing }}</h4></td>
                                        <td><h4 class="">{{ resultData.finishing_wip }}</h4></td>
                                        <td><h4 :class="resultData.order_packing > resultData.order_finishing?'text-red fwb':''">{{ resultData.order_packing }}</h4></td>
                                        <td><h4 :class="resultData.order_ship_qty > resultData.order_packing?'text-red fwb':''">{{ resultData.order_ship_qty }}</h4></td>
                                     </tr>
                                     <tr v-if="resultData.po_list.length == 0">
                                        <td colspan="15" class="text-center">No data found!</td>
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
    name: "ProductionCountReport",
    components: {
        
    },
    data() {
        return {
            url: window.location.origin,
        };
    },
    filters: {},
    props: ["resultData"],
    mounted() { },
    methods: {
        
    },
};
</script>

<style scoped>
.float-end {
    float: right !important;
}
.float-start {
    float: left !important;
}
.icon-btn-font{
    font-size: 12px;
    font-weight: bold;
    line-height: 21px;
}
.rounded-4 {
    border-radius: var(--bs-border-radius-xl) !important;
    border-radius: 8px !important;
}
.text-end h5{
    font-weight: bold;
    font-size: 11px;
    font-style: normal;
}
.iq-card-icon {
    height: 50px;
    width: 50px;
    display: inline-block;
    line-height: 48px;
}
.iq-card-icon img{
    height:45px;
}
.icon-size{
    font-size:48px;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

table.table-head th {
    position: static !important;
}
.table-customization-flat {
    color: #fff;
    background: #089bab;
}
</style>
