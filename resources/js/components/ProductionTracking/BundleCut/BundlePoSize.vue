<template>
    <div>
        <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div v-if="pageloader" class="panel modal-content">
                    <div class="panel-body">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                </div>
                <div v-else class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Bundle
                                    Record - {{ bundle_recode.code }}</h5>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Cut No. {{ bundle_recode.cut_no }}</h5>
                                
                            </div>
                            <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">

                            </div>
                        </div>

                    </div>
                    <div class="modal-body pt-0">
                        <div class="mt-2" id="printArea">
                            <div>
                                <div class="panel panel-info border-panel mb-2">
                                    <div class="panel-heading p-1"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="po_expand = !po_expand" :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>PO Info</b></div>
                                    <div class="panel-body p-0" v-if="po_expand">
                                        <table class="table table-bordered table-sm" style="width:100%;">
                                            <thead>
                                                <tr>
                                                  <th style="text-align: center;">PO No</th>
                                                  <th style="text-align: center;" v-for="(label, key) in item.po_sizes" :key="key">{{ label }}</th>
                                                  <th style="text-align: center;">Total</th>
                                                  <th style="text-align: center;">Delivery Date</th>
                                                  <th style="text-align: center;">Country</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="(po, index) in item.po_data" :key="index">
                                                  <td>{{ po.po_no }}</td>
                                                  <td style="text-align: center;" v-for="(label, key) in item.po_sizes" :key="key">
                                                    {{ po.sizes?.[key]?.size_qty ?? '-' }}/{{ po.sizes?.[key]?.size_extra_qty ?? '-' }}
                                                  </td>
                                                  <td style="text-align: center;">{{ po.total_qty }}/{{ po.total_extra_qty }}</td>
                                                  <td style="text-align: center;">{{ po.delivery_dt }}</td>
                                                  <td style="text-align: center;">{{ po.country }}</td>
                                                </tr>

                                                <!-- Summary Rows -->
                                                <tr>
                                                  <td><strong>Total PO Qty</strong></td>
                                                  <td style="text-align: center;" v-for="(label, key) in item.po_sizes" :key="key">
                                                    <strong>{{ getTotalOrderQtyBySize(key) }}</strong>
                                                  </td>
                                                  <td style="text-align: center;"><strong>{{ getColumnTotal('total_qty') }}</strong></td>
                                                  <td colspan="2"></td>
                                                </tr>

                                                <tr>
                                                  <td><strong>Total Excess Cut Qty</strong></td>
                                                  <td style="text-align: center;" v-for="(label, key) in item.po_sizes" :key="key">
                                                    {{ getTotalExtraQtyBySize(key) }}
                                                  </td>
                                                  <td style="text-align: center;">{{ getTotalExtraQtyAll() }}</td>
                                                  <td colspan="2"></td>
                                                </tr>

                                                <tr>
                                                  <td><strong>Total Planned Cut Qty</strong></td>
                                                  <td style="text-align: center;" v-for="(label, key) in item.po_sizes" :key="key">
                                                    <strong>{{ getPlannedCutQtyBySize(key) }}</strong>
                                                  </td>
                                                  <td style="text-align: center;"><strong>{{ getPlannedCutTotal() }}</strong></td>
                                                  <td colspan="2"></td>
                                                </tr>

                                                <tr>
                                                  <td colspan="2"><strong>Excess %</strong></td>
                                                  <td><strong>{{ getExcessPercent() }}</strong></td>
                                                  <td colspan="2"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="panel panel-info border-panel">
                                    <div class="panel-heading" >
                                       <b><i class="fa fa-hand-o-right" aria-hidden="true"></i> Bundle Info</b>
                                    </div>
                                    <div class="panel-body">
                                        <table class="table table-bordered table-sm" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th width="20px" nowrap>{{ bundle_recode.cut_no }}{{ bundle_recode.st_marker_no }} / CL#{{bundle_recode.st_ls}}</th>
                                                    <th style="text-align: center;">PO</th>
                                                    <th style="text-align: center;" v-for="size in item.bundle_sizes" :key="size.size_no">
                                                        {{ size.size_no }}
                                                    </th>
                                                    <th style="text-align: center;">Total</th>
                                                    <th style="text-align: center;">Delivery Date</th>
                                                    <th style="text-align: center;">Country</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(po, index) in item.bundle_info" :key="index">
                                                    <td style="text-align: center;">{{ index + 1 }}</td>
                                                    <td>
                                                        {{ po.po_no }}
                                                        <span v-if="po.split_po_no && po.split_po_no != null" class="text-red">
                                                            <br>
                                                            Split-{{ po.split_po_no }}
                                                        </span>
                                                    </td>
                                                    <td style="text-align: center;" v-for="size in item.bundle_sizes" :key="size.size_no">
                                                        {{ po.size[size.size_no] ?? 0 }}
                                                    </td>
                                                    <td style="text-align: center;">{{ po.total_qty }}</td>
                                                    <td style="text-align: center;">{{ po.delivery_dt }}</td>
                                                    <td style="text-align: center;">{{ po.country }}</td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center;" colspan="2"><strong>Total</strong></td>
                                                    <td style="text-align: center;" v-for="size in item.bundle_sizes" :key="'total-' + size.size_no">
                                                        <strong>{{ size.size_qty }}</strong>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <strong>{{ item.total_bundle_qty }}</strong>
                                                    </td>
                                                    <td style="text-align: center;" colspan="2"></td>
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
        </div>
    </div>
</template>

<script>
import moment from 'moment';

export default {
    name: "BundlePoSize",
    components: {
        //
    },
    props: ['bundle_recode'],
    data() {
        return {
            url: window.location.origin,
            pageloader: false,
            po_expand: false,
            attributes: {},
            item: {},
        }
    },
    created() {
        this.bundle_info();
    },
    computed: {
        //
    },
    methods: {
        bundle_info() {
            this.pageloader = true;
            axios.get(this.url+'/production/bundle-po-size-st/'+this.bundle_recode.id)
                .then(res => {
                    if(res.data.type == 'success') {
                        this.item = res.data.data;
                    }else {
                        $.notify(res.data.message, res.data.type)
                    }
                    this.pageloader = false;
                })
                .catch(err => console.log(err));
        },
        getTotalOrderQtyBySize(key) {
          return this.item.po_data.reduce((total, po) => {
            return total + parseInt(po.sizes?.[key]?.size_qty || 0);
          }, 0);
        },
        getTotalExtraQtyBySize(key) {
          return this.item.po_data.reduce((total, po) => {
            const qty = parseInt(po.sizes?.[key]?.size_qty || 0);
            const extra = parseInt(po.sizes?.[key]?.size_extra_qty || 0);
            return total + (extra - qty);
          }, 0);
        },
        getPlannedCutQtyBySize(key) {
          return this.item.po_data.reduce((total, po) => {
            return total + parseInt(po.sizes?.[key]?.size_extra_qty || 0);
          }, 0);
        },
        getTotalExtraQtyAll() {
          return Object.keys(this.item.po_sizes).reduce((sum, key) => {
            return sum + this.getTotalExtraQtyBySize(key);
          }, 0);
        },
        getColumnTotal(key) {
          return this.item.po_data.reduce((total, po) => {
            return total + parseInt(po[key] || 0);
          }, 0);
        },
        getPlannedCutTotal() {
          return Object.keys(this.item.po_sizes).reduce((sum, key) => {
            return sum + this.getPlannedCutQtyBySize(key);
          }, 0);
        },
        getExcessPercent() {
          const orderTotal = this.getColumnTotal('total_qty');
          const plannedTotal = this.getPlannedCutTotal();
          if (orderTotal === 0) return '0%';
          const percent = ((plannedTotal - orderTotal) / orderTotal) * 100;
          return percent.toFixed(2) + '%';
        }
        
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
    .bg-printed{
        background: #dbfe9e;
    }
    .right-modal-width {
        width: 95% !important;
    }
    .fixed_making{
        height: calc(70vh);
        overflow: auto;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 28px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .modal.left .modal-body, .modal.right .modal-body {
        padding: 15px;
    }
    
</style>
