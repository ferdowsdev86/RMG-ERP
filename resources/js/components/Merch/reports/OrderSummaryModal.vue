<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                                data-dismiss="modal" data-placement="top" title=""
                                data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                Order No - {{ item.order_no }}
                            </h5>
                        </div>
                        <div class="col-md-4 text-right"
                            style="display: flex;justify-content: end;align-items: center;">

                        </div>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-9 pr-0">
                            <div class="widget-body" style="border-radius:0;">
                                <table class="m-0 table custom-font-table detailTable" cellpadding="0"
                                cellspacing="0" border="0">
                                    <tr class="border">
                                        <td class="py-1 table-active font-weight-bold">Unit </td>
                                        <th class="border-right py-1 fwn"> {{ item.unit_name }}</th>

                                        <td class="py-1 table-active font-weight-bold">Style </td>
                                        <th class="border-right py-1 fwn"> {{ item.style }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Buyer </td>
                                        <th class="border-right py-1 fwn"> {{ item.buyer_name }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order </td>
                                        <th class="border-right py-1 fwn"> {{ item.order_no }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Brand </td>
                                        <th class="border-right py-1 fwn"> {{ item.brand }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order Quantity </td>
                                        <th class="border-right py-1 fwn"> {{ item.order_qty }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Item </td>
                                        <th class="border-right py-1 fwn"> {{ item.gender }} {{ item.product_type }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order Month Year </td>
                                        <th class="border-right py-1 fwn"> {{ item.month }} {{ item.order_year }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Garment Type </td>
                                        <th class="border-right py-1 fwn"> {{ item.garment_type }}</th>

                                        <td class="py-1 table-active font-weight-bold"> Delivery Date </td>
                                        <th class="border-right py-1 fwn"> {{ item.ex_factory_date }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Season </td>
                                        <th class="border-right py-1 fwn"> {{ item.season }}</th>

                                        <td class="py-1 table-active font-weight-bold"> PCD </td>
                                        <th class="border-right py-1 fwn"> {{ item.pcd_date }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">SAH </td>
                                        <th class="border-right py-1 fwn"> {{ item.sah }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">SMV </td>
                                        <th class="border-right py-1 fwn"> {{ item.smv }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">File </td>
                                        <th class="border-right py-1 fwn"> {{ item.file_no }}</th>

                                        <td class="border-0 py-1 table-active font-weight-bold">Wash Type </td>
                                        <th class="border-right py-1 fwn">
                                            <template v-for="(wash, i) in item.wash_type_data">
                                                <span>{{ wash.name }}</span>
                                                (<span v-for="(w, k) in wash.types">{{ w }}, </span>),
                                            </template>
                                        </th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Sales Contract </td>
                                        <th class="border-right py-1 fwn"> {{ item.sales_contract_no }}</th>

                                        <td class="py-1 table-active font-weight-bold">Total Fob</td>
                                        <th class="border-right py-1 fwn"> {{ item.total_fob }}</th>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            
                        </div>
                    </div>
                    <div style="width:100%">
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
                        <div v-else>
                            
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import moment from 'moment';
    export default {
        name: "OrderSummaryModal",
        props: ['item'],
        data() {
            return {
                hide_section: true,
                loader:true,
            }
        },
        created() {
            this.loader = true;
            this.previewReport();
        },
        
        methods: {
            previewReport() {
                
            },

        },
        mounted() {
            

        },

    }
</script>

<style scoped>
    .right-modal-width{
      width:93% !important;
    }
    .search_radio_inline{
        position: relative;
        top: -15px;
        left: 8px;
    }
    .modal-header {
      position: sticky;
      top: 0;
      background-color: inherit;
      z-index: 1055;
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
    .available-column{
        position: absolute;
      left: 0px;
      top: 69px;
      z-index: 999;
      border: 1px solid #dee2e6;
      background: white;
      height: 100%;
    }
    .sticky-heading{
        position: sticky;
        top:0;
        z-index: 999;

    }
    .keeptogether {
        page-break-inside:avoid;
        break-inside: avoid;
        overflow-wrap: break-word;
        word-wrap: break-word;
        -ms-word-break: keep-all;
        word-break: keep-all;
        -ms-hyphens: auto;
        -moz-hyphens: auto;
        -webkit-hyphens: auto;
        hyphens: auto;
    }
    .width_date{
      width:100px;
      display:inline-block;
    }
</style>
