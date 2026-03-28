<template>
  <div
    id="costing_modal_item"
    tabindex="-1"
    role="dialog"
    aria-labelledby="costing_modal_item"
    class="modal right fade show"
    style="display: block"
    aria-modal="true"
  >
    <div role="document" class="modal-dialog modal-lg right-modal-width">
      <div class="modal-content">
        <div class="modal-header">
          <div class="row w-100">
            <div class="col-md-8">
              <a style="float:left;"
            data-toggle="tooltip"
            data-dismiss="modal"
            data-placement="top"
            title=""
            data-original-title="Back"
            class="view prev_btn"
            @click="$emit('hideModal', '')"
            ><i class="las la-chevron-left"></i
          ></a>
          <h5  style="float:left;"
            id="modal-title-right"
            class="modal-title right-modal-title text-center"
          >
            Order Costing View - {{ order_data.order_no }}
          </h5>
            </div>
            <div class="col-md-4">
              
            </div>
          </div>
        </div>
        <div class="modal-body pb-0 pt-0">
          <div id="content-result" class="modal-content-result">
            <div class="panel">
              <div class="panel-body p-0" id="panel-body-section">
                <div class="row" v-if="loader">
                  <div class="col">
                    <div class="pageload report-section-fixed">
                      <div class="animationLoading">
                        <div id="container-loader">
                          <div id="one"></div><div id="two"></div><div id="three"></div>
                        </div>
                        <div id="four"></div><div id="five"></div><div id="six"></div>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else class="report-section-fixed">
                  <!-- top section -->
                  <div class="row">
                    <div class="col-md-12 pl-0">
                      <div class="row">
                        <!-- LEFT COLUMN (Report Data) -->
                        <div class="col-9" style="padding-left:30px; align-self:center; text-align:justify;">
                          <div class="row mb-1">
                            <div class="col-md-12">
                              <div class="widget-body" style="border-radius:2px;">
                                <table class="m-0 table custom-font-table detailTable" cellpadding="0" cellspacing="0" border="0">
                                  <!-- TABLE ROWS GO HERE -->
                                  <tbody>
                                    <!-- Row 1 -->
                                    <tr class="border">
                                      <td class="py-1 table-active font-weight-bold">Unit&nbsp;</td>
                                      <th class="border-right py-1">
                                        {{ order_data.unit || '' }}
                                      </th>
                                      <td class="py-1 table-active font-weight-bold">Order Status</td>
                                      <th class="border-right py-1">
                                        <span :class="['badge', 'badge-' + orderStatusBadge]">{{ order.order_status }}</span>
                                      </th>
                                      <td class="border-0 py-1 table-active font-weight-bold text-red">Order Qty</td>
                                      <th class="border-right py-1 text-red">{{ order.order_qty || '' }}</th>
                                    </tr>
                                    <tr class="border">
                                      <td  class="border-0 py-1 table-active font-weight-bold">Buyer&nbsp;</td>
                                      <th class="border-right py-1">{{ order_data.buyer }}</th>
                                      <td  class="border-0 py-1 table-active font-weight-bold">SMV&nbsp;</td>
                                      <th class="border-right py-1">
                                          {{ order.style.stl_smv }}
                                      </th>
                                      <td class="border-0 py-1 table-active  fwb text-red" style="width:12%">Shipped Qty</td>
                                      <th class="border-right py-1 fwb text-red">
                                          {{ prodOrd.ship_qty || 0 }}</th>
                                    </tr>
                                    <tr class="border">
                                      <td class="py-1 table-active font-weight-bold">Style&nbsp;</td>
                                      <th class="border-right py-1">{{ order.style?.stl_no || '' }}</th>
                                      <td class="py-1 table-active font-weight-bold">Season&nbsp;</td>
                                      <th class="border-right py-1">{{ order_data.season }}-{{ order_data.year }}</th>

                                      <td class="border-0 py-1 table-active font-weight-bold">Cutting Qty</td>
                                      <th class="border-right py-1">{{ prodOrd.cutting || 0 }}</th>
                                    </tr>
                                    <tr class="border">
                                      <td  class="border-0 py-1 table-active font-weight-bold">Order&nbsp;No&nbsp;</td>
                                      <th id="order_code" class="border-right py-1">{{ order.order_code }}</th>
                                      <td class="py-1 table-active font-weight-bold">Delivery Date&nbsp;</td>
                                      <th class="border-right py-1">{{ order.order_delivery_date }}</th>

                                      <td class="border-0 py-1 table-active font-weight-bold">Sewing Qty</td>
                                      <th class="border-right py-1">{{ prodOrd.sewing || 0 }}</th>
                                    </tr>
                                    <tr class="border">
                                      <td class="py-1 table-active font-weight-bold">Item&nbsp;</td>
                                      <th class="border-right py-1">{{ order.style.gender }} {{ order.style.prd_type_name }}</th>
                                      <td class="py-1 table-active font-weight-bold">Wash Type</td>
                                      <th class="border-right py-1" style="width:300px">
                                        {{ washTypeList }}
                                      </th>
                                      <td class="py-1 table-active font-weight-bold">Wash Qty</td>
                                      <th class="border-right py-1">{{ prodOrd.wash || 0 }}</th>
                                    </tr>
                                    <tr class="border">
                                      <td class="py-1 table-active font-weight-bold">File&nbsp;</td>
                                      <th class="border-right py-1">{{ order.file_no }}</th>

                                      <td class="py-1 table-active font-weight-bold">Total Fob</td>
                                      <th class="border-right py-1">
                                        {{ other_cost.agent_fob ? Number(other_cost.agent_fob).toFixed(4) : '' }}
                                      </th>

                                      <td class="border-0 py-1 table-active font-weight-bold">Finishing Qty</td>
                                      <th class="border-right py-1">{{ prodOrd.finishing || 0 }}</th>
                                    </tr>

                                    <tr class="border">
                                      <td class="py-1 table-active font-weight-bold">Sales Contract&nbsp;</td>
                                      <th class="border-right py-1">{{ order.sales_contract_no }}</th>

                                      <td class="py-1 table-active font-weight-bold">CM</td>
                                      <th class="border-right py-1">{{ other_cost.cm || 0 }}</th>

                                      <td class="border-0 py-1 table-active font-weight-bold">Packing</td>
                                      <th class="border-right py-1">{{ prodOrd.packing || 0 }}</th>
                                    </tr>

                                    <tr class="border">
                                      <td class="py-1 table-active font-weight-bold">Concern Merchandiser&nbsp;</td>
                                      <th class="border-right py-1">{{ order.prepared_by?.name || '' }}</th>

                                      <td class="py-1 table-active font-weight-bold">WASH</td>
                                      <th class="border-right py-1">
                                        {{ getWashOperationPrice('Wash') }}
                                      </th>

                                      <td class="border-0 py-1 table-active font-weight-bold" style="width:13%;">CutToShip Ratio</td>
                                      <th class="border-right py-1">{{ prodOrd.cut_to_ship_ratio || 0 }}</th>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- RIGHT COLUMN (Carousel) -->
                        <div class="col-3" style="padding-right:30px; align-self:center;">
                          <div class="d-flex justify-content-center w-100 img-thumbnail" style="height: 190px;">
                            <img
                              class="img-fluid align-middle slide-image"
                              :src="getImageUrl(order.style.stl_img_link)"
                              :alt="order.style.stl_no"
                              @error="onImageError($event)"
                              style="width: auto; height: 100%; object-fit: cover;"
                            />
                          </div>
                        </div>
                        <!-- END RIGHT COLUMN -->
                      </div>
                    </div>
                  </div>
                  <!-- content section -->
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="widget-body table-responsive cost_making" style="border-radius: 2px;">
                        <table id="bomCostingTableView" class="custom-font-table table table-bordered m-0">
                          <thead class="sticky-top" style="background: aliceblue;">
                            <tr>
                              <th width="5%" class="text-center" rowspan="2">SL</th>
                              <th width="6%" class="text-center sticky-left-col" rowspan="2" style="background: #f0f8ff">Item</th>
                              <th width="9%" class="text-center" rowspan="2">Supplier</th>
                              <th width="4%" class="text-center" rowspan="2">UOM</th>
                              <th class="text-center bg-warning border-0" colspan="5">Pre Costing</th>
                              <th class="text-center bg-primary border-0" colspan="9">Booking/PI</th>
                              <th class="text-center bg-success border-0" colspan="4">POST</th>
                              <th class="text-left" rowspan="2">Booking/PI</th>
                            </tr>
                            <tr class="nowrap">
                              <!-- pre costing -->
                              <th width="6%" class="text-center bg-warning">Unit&nbsp;Cons.</th>
                              <th width="4%" class="text-center bg-warning">Unit&nbsp;Price</th>
                              <th width="7%" class="text-center bg-warning">GMT Price</th>
                              <th width="7%" class="text-center bg-warning">Req.&nbsp;Qty</th>
                              <th width="7%" class="text-center bg-warning">Total&nbsp;Value</th>
                              <!-- booking/pi -->
                              <th width="6%" class="text-center pi-bg">Unit&nbsp;Cons.</th>
                              <th width="4%" class="text-center pi-bg">Unit&nbsp;Price</th>
                              <th width="6%" class="text-center pi-bg">GMT Price</th>
                              <th width="6%" class="text-center pi-bg">PI Qty</th>
                              <th width="6%" class="text-center pi-bg">Total Value</th>
                              <!-- correction -->
                              <th width="10%" class="text-center correction-bg">Unit Cons.</th>
                              <th width="10%" class="text-center correction-bg">GMT Price</th>
                              <th width="10%" class="text-center correction-bg">PI Qty</th>
                              <th width="10%" class="text-center correction-bg">Total Value</th>
                              <!-- post -->
                              <th width="10%" class="text-center bg-success">GMT Price Divi</th>
                              <th width="10%" class="text-center bg-success">Total Issue Qty</th>
                              <th width="10%" class="text-center bg-success">Total Issue Value</th>
                              <th width="10%" class="text-center bg-success">Total Ship Value</th>
                            </tr>
                          </thead>

                          <tbody v-if="other_cost && other_cost.agent_fob != 0">
                            <template v-if="detailsFlag">
                              <template v-for="(poCatMact, key) in normalizedOrderBomCost">
                                <template v-for="(poCatMcat, i) in poCatMact">
                                  <tr :class="'table-' + poCatMcat.pi_bg_color">
                                    <td class="text-center">
                                      {{ poCatMcat.sl }}
                                    </td>
                                    <td class="sticky-left-col">{{ poCatMcat.item_name }}</td>
                                    <td style="word-wrap: break-word;">
                                      <p class="nowrap">{{ poCatMcat.sup_name }}</p>
                                      <p class="nowrap">{{ poCatMcat.art_name }}</p>
                                    </td>
                                    <td>{{ poCatMcat.uom }}</td>

                                    <td :class="'con_'+poCatMcat.id" @dblclick="handleDblClick($event)">
                                      {{ calculateTotalConsumption(poCatMcat.consumption, poCatMcat.extra_percent) }}
                                    </td>
                                    <td :class="'unit_price_'+poCatMcat.id" @dblclick="handleDblClick($event)">
                                      {{ roundNumber(poCatMcat.precost_unit_price, 4) }}
                                    </td>
                                    <th :class="'gmt_price_'+poCatMcat.id" @dblclick="handleDblClick($event)">
                                      {{ roundNumber(poCatMcat.total_price, 4) }}
                                    </th>

                                    <td :class="'gmt_qty_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.precost_req_qty, 4) }}</td>
                                    <td :class="'t_value_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.precost_value, 4) }}</td>

                                    <td :class="'con_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.pi_consumption, 4) }}</td>
                                    <td :class="'unit_price_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.pi_unit_price, 4) }}</td>
                                    <td :class="'gmt_price_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.pi_total_price, 4) }}</td>
                                    <td :class="'gmt_qty_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.pi_qty, 4) }}</td>
                                    <td :class="'t_value_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.pi_value, 4) }}</td>

                                    <td :class="'con_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.post_pi_consumption, 4) }}</td>
                                    <td :class="'gmt_price_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.post_price, 4) }}</td>
                                    <td :class="'gmt_qty_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.post_pi_qty, 4) }}</td>
                                    <td :class="'t_value_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.post_value, 4) }}</td>

                                    <td>
                                      <a
                                        :class="{
                                          'text-success': poCatMcat.price_diff > 0,
                                          'text-red': poCatMcat.price_diff < 0
                                        }"
                                      >
                                        {{ poCatMcat.price_diff === 0 ? '0.0000' : roundNumber(poCatMcat.price_diff, 4) }}
                                      </a>
                                    </td>

                                    <td :class="'gmt_qty_'+poCatMcat.id" @dblclick="handleDblClick($event)">
                                      <a @click="onClickIssueHistory(poCatMcat)" class="text-success">
                                        {{ poCatMcat.issue_qty }}
                                      </a>
                                    </td>
                                    <td :class="'t_value_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.issue_value, 4) }}</td>
                                    <td :class="'t_value_'+poCatMcat.id" @dblclick="handleDblClick($event)">{{ roundNumber(poCatMcat.ship_value, 4) }}</td>

                                    <td nowrap>
                                      <template v-for="(pi, idx) in poCatMcat.pi_info">
                                        <a
                                          class="text-primary"
                                          target="_blank"
                                          :href="`/merch/proforma_invoice/pi_report/${pi.id}`"
                                        >
                                          {{ limitText(pi.pi_no, 15) }}&nbsp;({{ pi.pi_value }})
                                        </a>
                                        <span v-if="idx !== poCatMcat.pi_info.length - 1">, </span>
                                      </template>
                                    </td>
                                  </tr>
                                </template>

                                <tr>
                                  <th></th>
                                  <th class="text-left capitalize nowrap sticky-left-col">{{ key == 1?'Fabric':(key == 2?'Sewing Accessories':'Finishing Accessories') }} Cost</th>
                                  <th colspan="4"></th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'total_price'), 4) }}</th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'precost_req_qty'), 4) }}</th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'precost_value'), 4) }}</th>
                                  <!-- pi part -->
                                  <th>{{ roundNumber(sumBy(poCatMact, 'pi_consumption'), 4) }}</th>
                                  <td></td>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'pi_total_price'), 4) }}</th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'pi_qty'), 2) }}</th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'pi_value'), 2) }}</th>
                                  <!-- pi collection part -->
                                  <th>{{ roundNumber(sumBy(poCatMact, 'post_pi_consumption'), 4) }}</th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'post_price'), 4) }}</th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'post_pi_qty'), 2) }}</th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'post_value'), 2) }}</th>
                                  <!-- post part -->
                                  <th></th>
                                  <th></th>
                                  <th></th>
                                  <th>{{ roundNumber(sumBy(poCatMact, 'ship_value'), 2) }}</th>
                                  <th></th>
                                </tr>
                              </template>
                            </template>
                            <tr>
                              <td class="sticky-left-col"><i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="detailsFlag = !detailsFlag" :class="detailsFlag ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> </td>
                              <td colspan="19"></td>
                            </tr>
                            <template>
                              <!-- Fabric Cost Row -->
                              <tr>
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Fabric Cost</th>
                                <th colspan="4"></th>
                                <th class="fab_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'total_price'), 4) }}</th>
                                <th class="fab_req_qty" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'precost_req_qty'), 4) }}</th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'precost_value'), 4) }}</th>

                                <th></th>
                                <td></td>
                                <th class="fab_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'pi_total_price'), 4) }}</th>
                                <th class="fab_req_qty" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'pi_qty'), 2) }}</th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'pi_value'), 2) }}</th>

                                <th></th>
                                <th class="fab_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'post_price'), 4) }}</th>
                                <th class="fab_req_qty" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'post_pi_qty'), 2) }}</th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'post_price')*order.order_qty, 4) }}</th>

                                <th :class="sumBy(fabricData, 'price_diff') < 0 ? 'text-red' : 'text-success'">
                                  {{ roundNumber(sumBy(fabricData, 'price_diff'), 4) }}
                                </th>
                                <th class="fab_req_qty" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'issue_qty'), 2) }}</th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'issue_value'), 2) }}</th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(fabricData, 'ship_value'), 2) }}</th>
                                <th></th>
                              </tr>

                              <!-- Trims Cost Row -->
                              <tr>
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Trims Cost</th>
                                <th colspan="4"></th>
                                <th class="trims_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'total_price'), 4) }}</th>
                                <th class="trims_req_qty" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'precost_req_qty'), 4) }}</th>
                                <th class="trims_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'precost_value'), 4) }}</th>

                                <th></th>
                                <td></td>
                                <th class="trims_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'pi_total_price'), 4) }}</th>
                                <th class="trims_req_qty" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'pi_qty'), 2) }}</th>
                                <th class="trims_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'pi_value'), 2) }}</th>

                                <th></th>
                                <th class="trims_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'post_price'), 4) }}</th>
                                <th class="trims_req_qty" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'post_pi_qty'), 2) }}</th>
                                <th class="trims_total_value" @dblclick="handleDblClick($event)">
                                  <!-- {{ roundNumber(sumBy(trimsData, 'post_value'), 2) }} -->
                                  {{ roundNumber(sumBy(trimsData, 'post_price')*order.order_qty, 4) }}
                                </th>

                                <th :class="sumBy(trimsData, 'price_diff') < 0 ? 'text-red' : 'text-success'">
                                  {{ roundNumber(sumBy(trimsData, 'price_diff'), 4) }}
                                </th>
                                <th class="trims_req_qty" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'issue_qty'), 2) }}</th>
                                <th class="trims_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'issue_value'), 2) }}</th>
                                <th class="trims_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(trimsData, 'ship_value'), 2) }}</th>
                                <th></th>
                              </tr>

                              <!-- Special Operations -->
                              <tr v-for="special_operation in special_operations" :key="special_operation.id">
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">{{ special_operation.opr_name }} Cost</th>
                                <td class='text-center'></td>
                                <td>{{ special_operation.uom }}</td>
                                <td></td>
                                <td>{{ special_operation.unit_price }}</td>

                                <th :class="'sp_cost_' + special_operation.opr_name" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(special_operation.unit_price, 4) }}
                                </th>
                                <th>{{ order.order_qty }}</th>
                                <th :class="'sp_value_' + special_operation.opr_name" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(special_operation.unit_price * order.order_qty, 2) }}
                                </th>

                                <td colspan="2"></td>

                                <th :class="'sp_cost_' + special_operation.opr_name" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(special_operation.unit_price, 4) }}
                                </th>
                                <td></td>
                                <th :class="'sp_value_' + special_operation.opr_name" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(special_operation.unit_price * order.order_qty, 2) }}
                                </th>

                                <td></td>

                                <th :class="'sp_cost_' + special_operation.opr_name" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(special_operation.post_price, 4) }}
                                </th>
                                <td></td>
                                <th :class="'sp_value_' + special_operation.opr_name" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(special_operation.post_price * order.order_qty, 4) }}
                                </th>

                                <td colspan="3"></td>

                                <th :class="'sp_value_' + special_operation.opr_name" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(special_operation.unit_price * (prodOrd.ship_qty || 0), 2) }}
                                </th>

                                <td></td>
                              </tr>
                              <!-- Extra Costs -->
                              <tr v-for="(extra, key) in summary.extra.pre_cost" v-if="extra > 0" :key="key">
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">
                                  {{ key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase()) }}
                                </th>
                                <td></td>
                                <td>Piece</td>
                                <td></td>
                                <td>{{ extra }}</td>

                                <th :class="'extra_' + key" @dblclick="handleDblClick($event)">{{ extra }}</th>
                                <th>{{ order.order_qty }}</th>
                                <th :class="'extra_value_' + key" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(extra * order.order_qty, 2) }}
                                </th>
                                <td></td>
                                <td></td>
                                <th :class="'extra_' + key" @dblclick="handleDblClick($event)">{{ extra }}</th>
                                <td></td>
                                <th :class="'extra_value_' + key" @dblclick="handleDblClick($event)">
                                  {{ roundNumber(extra * order.order_qty, 4) }}
                                </th>
                                <td></td>
                                <th :class="'extra_' + key" @dblclick="handleDblClick($event)">{{summary.extra.post_cost[`post_${key}`] }}</th>
                                <td colspan="7"></td>
                              </tr>
                              <!-- Material Cost Row -->
                              <tr>
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Material Cost</th>
                                <th colspan="4"></th>
                                <th class="fab_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(gmtPerPrice, 4) }}</th>
                                <th></th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ matTotalValue }}</th>

                                <th></th>
                                <td></td>
                                <th class="fab_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(gmtPiPrice, 4) }}</th>
                                <th></th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ matPiTotalValue }}</th>

                                <th></th>
                                <th class="fab_gmt_price" @dblclick="handleDblClick($event)">{{ roundNumber(gmtPostPrice, 4) }}</th>
                                <th></th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ matPostTotalValue }}</th>

                                <th :class="materialData.length && sumBy(materialData, 'price_diff') < 0 ? 'text-red' : 'text-success'">
                                  {{ roundNumber(sumBy(materialData, 'price_diff'), 4) }}
                                </th>
                                <th>{{ roundNumber(sumBy(materialData, 'issue_qty'), 2) }}</th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ roundNumber(sumBy(materialData, 'issue_value'), 2) }}</th>
                                <th class="fab_total_value" @dblclick="handleDblClick($event)">{{ matShipTotalValue }}</th>
                                <th></th>
                              </tr>

                              <!-- CM Cost Row -->
                              <tr>
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">CM Cost</th>
                                <td></td>
                                <td>Piece</td>
                                <td></td>
                                <td></td>

                                <th class="cm_column" @dblclick="handleDblClick($event)" nowrap>
                                  {{ other_cost.cm !== undefined ? roundNumber(other_cost.cm, 4) : '' }} / {{ preCostCM }}
                                </th>
                                <td></td>
                                <th class="cm_value" @dblclick="handleDblClick($event)">{{ roundNumber(preCostCM * order.order_qty, 4) }}</th>
                                <td colspan="2"></td>

                                <td class="cm_column" @dblclick="handleDblClick($event)">
                                  <b :class="piCostCM < 0 ? 'text-red' : 'text-success'">{{ piCostCM }}</b>
                                </td>
                                <td></td>
                                <th class="cm_value" @dblclick="handleDblClick($event)">{{ roundNumber(piCostCM * order.order_qty, 4) }}</th>
                                <td></td>

                                <td class="cm_column" @dblclick="handleDblClick($event)">
                                  <b :class="postCostCM < 0 ? 'text-red' : 'text-success'">{{ other_cost.post_cm }}</b>
                                </td>

                                <td></td>
                                <th class="cm_value" @dblclick="handleDblClick($event)">{{ roundNumber(other_cost.post_cm * order.order_qty, 4) }}</th>

                                <td>
                                  <b :class="calPostCM < 0 ? 'text-red' : 'text-success'">{{ calPostCM }}</b>
                                </td>
                                <th>POST CM</th>
                                <td class="cm_column" @dblclick="handleDblClick($event)">
                                  <b :class="shipCostCM < 0 ? 'text-red' : 'text-success'">{{ shipCostCM }}</b>
                                </td>
                                <th class="cm_value" @dblclick="handleDblClick($event)">{{ roundNumber(shipCostCM * prodOrd.ship_qty, 4) }}</th>
                              </tr>

                              <!-- Net FOB -->
                              <tr>
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Net FOB</th>
                                <td></td>
                                <th colspan="3" class="text-center"></th>
                                <th class="net_fob" @dblclick="handleDblClick($event)">{{ netFob }}</th>
                                <td></td>
                                <th class="net_value" @dblclick="handleDblClick($event)">{{ roundNumber(totalPreValue, 4) }}</th>
                                <td></td>
                                <td></td>
                                <th class="net_fob" @dblclick="handleDblClick($event)">{{ piNetFob }}</th>
                                <td></td>
                                <th class="net_value" @dblclick="handleDblClick($event)">{{ roundNumber(totalPiValue, 4) }}</th>
                                <td></td>
                                <th class="net_fob" @dblclick="handleDblClick($event)">{{ resultData.selling_fob }}</th>
                                <td></td>
                                <th class="net_value" @dblclick="handleDblClick($event)">{{ roundNumber(resultData.selling_fob*order.order_qty, 4) }}</th>
                                <td colspan="2"></td>
                                <th class="net_value" @dblclick="handleDblClick($event)">{{ roundNumber(totalIssueValue, 4) }}</th>
                                <th class="net_value" @dblclick="handleDblClick($event)">{{ roundNumber(totalShipValue, 4) }}</th>
                              </tr>

                              <!-- Buyer Commission -->
                              <tr>
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Buyer Commission</th>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ buyerCommission }}</td>
                                <th class="buyer_commission" @dblclick="handleDblClick($event)">{{ buyerCommission }}</th>
                                <td colspan="4"></td>
                                <th class="buyer_commission" @dblclick="handleDblClick($event)">{{ buyerCommission }}</th>
                                <td colspan="3"></td>
                                <th class="buyer_commission" @dblclick="handleDblClick($event)">{{ buyerCommission }}</th>
                                <td colspan="7"></td>
                              </tr>

                              <!-- Buyer FOB -->
                              <tr>
                                <th colspan="6" class="text-center">Buyer FOB</th>
                                <th class="buyer_fob" @dblclick="handleDblClick($event)">{{ buyerFob }}</th>
                                <td colspan="4"></td>
                                <th class="buyer_fob" @dblclick="handleDblClick($event)">{{ buyerFob }}</th>
                                <td colspan="3"></td>
                                <th class="buyer_fob" @dblclick="handleDblClick($event)">{{ resultData.selling_fob }}</th>
                                <td colspan="7"></td>
                              </tr>

                              <!-- Agent Commission -->
                              <tr>
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Agent Commission</th>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ agentCommission }}</td>
                                <th class="agent_commission" @dblclick="handleDblClick($event)">{{ agentCommission }}</th>
                                <td colspan="4"></td>
                                <th class="agent_commission" @dblclick="handleDblClick($event)">{{ agentCommission }}</th>
                                <td colspan="3"></td>
                                <th class="agent_commission" @dblclick="handleDblClick($event)">{{ agentCommission }}</th>
                                <td colspan="7"></td>
                              </tr>

                              <!-- Agent FOB -->
                              <tr>
                                <th colspan="6" class="text-center">Agent FOB</th>
                                <th class="agent_fob" @dblclick="handleDblClick($event)">{{ agentFob }}</th>
                                <td colspan="4"></td>
                                <th class="agent_fob" @dblclick="handleDblClick($event)">{{ agentFob }}</th>
                                <td colspan="3"></td>
                                <th class="agent_fob" @dblclick="handleDblClick($event)">{{ resultData.selling_fob }}</th>
                                <td colspan="7"></td>
                              </tr>

                              <!-- Total FOB -->
                              <tr>
                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Total FOB</th>
                                <td colspan="4"></td>
                                <th class="total_fob" @dblclick="handleDblClick($event)">{{ totalFob }}</th>
                                <td></td>
                                <th class="total_fob_value" @dblclick="handleDblClick($event)">{{ totalFobValueRounded }}</th>
                                <td colspan="2"></td>
                                <th class="total_fob" @dblclick="handleDblClick($event)">{{ totalFob }}</th>
                                <td></td>
                                <th class="total_fob_value" @dblclick="handleDblClick($event)">{{ totalFobValueRounded }}</th>
                                <td></td>
                                <th class="total_fob" @dblclick="handleDblClick($event)">{{ resultData.selling_fob }}</th>
                                <td></td>
                                <th class="total_fob_value" @dblclick="handleDblClick($event)">{{ roundNumber(resultData.selling_fob*order.order_qty, 4) }}</th>
                                <td colspan="3"></td>
                                <th class="total_fob_value" @dblclick="handleDblClick($event)">{{ totalFobShipValueRounded }}</th>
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
            </div>
          </div>
        </div>
        <!-- issue modal -->
        <div class="modal fade apps-modal" id="issue-modal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:350px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-center">Issue Details</h4>
                        <h5 class="text-center">Item: <b id="item-no-issue">{{ issueModal.item_name }}</b></h5>
                        <h5 class="text-center">Total Qty: <b id="item-issue-qty">{{ issueModal.total_qty }}</b></h5>
                    </div>
                    <div id="issue-priority" class="pb-1" style="overflow:auto">
                        <div class="panel">
                            <div class="panel-body">
                                <div id="issue-content">
                                  <table class="table table-bordered table-hover table-fixed preview-po">
                                    <thead>
                                      <tr class="bg-success">
                                        <th>Order</th>
                                        <th>Quantity</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                      <tr v-for="entry in issueModal.data">
                                        <td>{{ entry.order_no }}</td>
                                        <td>{{ entry.total_issue_qty }}</td>
                                      </tr>
                                      <tr>
                                        <td><strong>Total</strong></td>
                                        <td><strong>{{ issueModal.total_qty }}</strong></td>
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
  </div>
</template>

<script>
export default {
  name: "OrderCostingView",
  props: ["order_data"],
  data() {
    return {
      url: window.location.origin,
      loader: true,
      detailsFlag: false,
      resultData: [],
      globalCounter: 0,
      highlightedCells: {},
      issueModal: {
        data: [],
        item_name: null,
        total_qty: 0
      },
      fields: {
        buyer: [],
        unit: "",
        month_year: "",
        excel: "",
      },
    };
  },
  created() {
    $("#costing_modal_common").modal('show')
    this.loadPreview();
  },
  computed: {
    postCm() {
      let postCalCM = this.agentFob - (this.sumBy(this.fabricData, 'post_price') + this.sumBy(this.trimsData, 'post_price') + this.spCosting + this.extraCosting);

      console.log(postCalCM, this.agentFob, this.sumBy(this.fabricData, 'post_price'), this.sumBy(this.trimsData, 'post_price'), this.spCosting, this.extraCosting);
      return postCalCM.toFixed(4);
    },
    postNetFob() {
      // fabric cost + trims cost + cm + post cm + special cost + extra cost
      let postCM = 0;

      this.resultData.poBomNCosting.forEach(val => {
          const priceDiff = parseFloat(val.price_diff) || 0;

          if (val.price_diff !== '') {
              postCM += priceDiff;
          }
      });
      console.log("fab: "+ this.sumBy(this.fabricData, 'post_price'), "trims: "+ this.sumBy(this.trimsData, 'post_price'), "Cm: "+parseFloat(this.order_data.cm), "postCm: "+ postCM, "spCost: "+ this.spCosting, "extraCost: "+ this.extraCosting)
      return this.roundNumber(this.sumBy(this.fabricData, 'post_price') + this.sumBy(this.trimsData, 'post_price') + parseFloat(this.order_data.cm) + postCM + this.spCosting + this.extraCosting, 4);
    },
    spCosting() {
        if (!Array.isArray(this.special_operations)) return 0;
        return this.special_operations.reduce((sum, item) => {
            const price = parseFloat(item.post_price);
            return sum + (isNaN(price) ? 0 : price);
        }, 0);
    },

    /** 2. Sum of all values inside post_cost */
    extraCosting() {
        const post = this.summary?.extra?.post_cost;
        if (!post || typeof post !== 'object') return 0;

        return Object.values(post).reduce((sum, item) => {
            console.log('extra item →', item);          // you will see each string
            const num = parseFloat(item);
            return sum + (isNaN(num) ? 0 : num);
        }, 0);
    },
    specialOperationPostCostPrice() {
      // console.log(this.resultData.special_operations);
      return this.resultData.special_operations.reduce((sum, item) => {
                const price = parseFloat(item.post_price);
        // console.log(price);
                return sum + (isNaN(price) ? 0 : price);
            }, 0);
    },
    specialOperationPostCostValue() {
      return this.resultData.special_operations.reduce((sum, item) => {
                const price = parseFloat(item.post_price);
                return sum + (isNaN(price) ? 0 : price);
            }, 0) * parseFloat(this.resultData.order.order_qty);
    },
    normalizedOrderBomCost() {
      const result = {};
      for (const [key, value] of Object.entries(this.orderBomCost)) {
        // Always make it an array
        result[key] = Array.isArray(value)
          ? value
          : Object.values(value); // Convert object to array
      }
      return result;
    },
    washTypeList() {
      return (this.order.wash_name || [])
        .map(wash => wash.wash_name)
        .join(', ');
    },
    order() {
      return this.resultData.order || {};
    },
    orderBomCost() {
      return this.resultData.orderBomCost || {};
    },
    other_cost() {
      return this.resultData.other_cost || {};
    },
    poBomNCosting() {
      return this.resultData.poBomNCosting || [];
    },
    fabricData() {
      return this.poBomNCosting.filter(item => item.mcat_id == 1);
    },
    trimsData() {
      return this.poBomNCosting.filter(item => item.mcat_id != 1);
    },
    materialData() {
      return this.poBomNCosting;
    },
    prodOrd() {
      return this.resultData.prodOrd || {};
    },
    special_operations() {
      return this.resultData.special_operations || [];
    },
    styleImages() {
      return this.resultData.styleImages || [];
    },
    summary() {
      return this.resultData.summary || {};
    },
    orderStatusBadge() {
      return this.order.order_status === 'Completed' ? 'primary' : 'warning';
    },
    gmtPerPrice() {
      return (this.sumBy(this.materialData, 'total_price') || 0) + (this.summary.sp_costing || 0) + (this.summary.extra_costing || 0);
    },
    gmtPiPrice() {
      return (this.sumBy(this.materialData, 'pi_total_price') || 0) + (this.summary.sp_costing || 0) + (this.summary.extra_costing || 0);
    },
    gmtPostPrice() {
      return (this.sumBy(this.materialData, 'post_price') || 0) + (this.specialOperationPostCostPrice || 0) + (this.summary.extra_costing || 0);
    },
    totalPreValue() {
      return this.sumBy(this.materialData, 'precost_value') || 0;
    },
    totalPiValue() {
      return this.sumBy(this.materialData, 'pi_value') || 0;
    },
    totalPostValue() {
      return this.sumBy(this.materialData, 'post_value') || 0;
    },
    totalShipValue() {
      return this.sumBy(this.materialData, 'ship_value') || 0;
    },
    totalIssueValue() {
      return this.sumBy(this.materialData, 'issue_value') || 0;
    },
    extraTotalValue() {
      return this.roundNumber(this.summary.extra_costing * this.order.order_qty, 2);
    },
    extraShipValue() {
      return this.roundNumber(this.summary.extra_costing * this.prodOrd.ship_qty, 2);
    },
    spTotalValue() {
      return this.roundNumber(this.summary.sp_costing * this.order.order_qty, 2);
    },
    spShipValue() {
      return this.roundNumber(this.summary.sp_costing * this.prodOrd.ship_qty, 2);
    },
    matTotalValue() {
      return this.roundNumber(this.totalPreValue + this.spTotalValue + this.extraTotalValue, 2);
    },
    matPiTotalValue() {
      return this.roundNumber(this.totalPiValue + this.spTotalValue + this.extraTotalValue, 2);
    },
    matPostTotalValue() {
      // console.log(this.totalPostValue, this.specialOperationPostCostValue, this.extraTotalValue)
      // return this.roundNumber(this.totalPostValue + this.specialOperationPostCostValue + this.extraTotalValue, 4);
      return this.roundNumber(this.gmtPostPrice *this.order.order_qty, 4);
    },
    matShipTotalValue() {
      return this.roundNumber(this.totalShipValue + this.spShipValue + this.extraShipValue, 2);
    },
    totalFobValue() {
      return this.roundNumber(this.other_cost.agent_fob * this.order.order_qty, 2);
    },
    totalFobShipValue() {
      return this.roundNumber(this.other_cost.agent_fob * this.prodOrd.ship_qty, 2);
    },
    totalShipQty() {
      return this.prodOrd.ship_qty === 0 ? 1 : this.prodOrd.ship_qty;
    },
    totalOrdQty() {
      return this.order.order_qty === 0 ? 1 : this.order.order_qty;
    },
    preCostCM() {
      return this.roundNumber((this.totalFobValue - this.matTotalValue) / this.order.order_qty, 4);
    },
    piCostCM() {
      return this.roundNumber((this.totalFobValue - this.matPiTotalValue) / this.order.order_qty, 4);
    },
    postCostCM() {
      return this.roundNumber((this.totalFobValue - this.matPostTotalValue) / this.order.order_qty, 4);
    },
    shipCostCM() {
      if((this.totalFobShipValue - this.matShipTotalValue) == 0 || this.totalShipQty == 0) {
        return 0;
      }
      return this.roundNumber((this.totalFobShipValue - this.matShipTotalValue) / this.totalShipQty, 4);
    },
    calPostCM() {
      return this.roundNumber(this.sumBy(this.poBomNCosting, 'price_diff'), 4);
    },
    netFob() {
      return this.other_cost?.net_fob !== undefined ? this.roundNumber(this.other_cost.net_fob, 4) : '';
    },
    piNetFob() {
      return this.other_cost?.pi_net_fob !== undefined ? this.roundNumber(this.other_cost.pi_net_fob, 4) : '';
    },
    buyerCommission() {
      if (this.other_cost?.net_fob && this.other_cost.buyer_comission_percent !== undefined) {
        const comm = (this.other_cost.net_fob * (this.other_cost.buyer_comission_percent / 100));
        return this.roundNumber(comm, 4);
      }
      return 0;
    },
    agentCommission() {
      if (this.other_cost?.buyer_fob && this.other_cost.agent_comission_percent !== undefined) {
        const comm = (this.other_cost.buyer_fob * (this.other_cost.agent_comission_percent / 100));
        return this.roundNumber(comm, 4);
      }
      return 0;
    },
    buyerFob() {
      return this.other_cost?.buyer_fob !== undefined ? this.roundNumber(this.other_cost.buyer_fob, 4) : '';
    },
    agentFob() {
      return this.other_cost?.agent_fob !== undefined ? this.roundNumber(this.other_cost.agent_fob, 4) : '';
    },
    totalFob() {
      return this.agentFob || '';
    },
    totalFobValueRounded() {
      return this.roundNumber(this.totalFobValue, 4);
    },
    totalFobShipValueRounded() {
      return this.roundNumber(this.totalFobShipValue, 4);
    }
  },
  
  methods: {
    loadPreview(){
      axios.get(this.url+'/merch/order-costing-view/'+this.order_data.order_id)
      .then(response => {
        if(response.data.type === 'success'){
          this.resultData = response.data.values;
          
        }else{
          $.notify(response.data.message, response.data.type);
        }
        setTimeout(() => this.loader = false, 200);
      })
      .catch(error => {
          console.log(error)
          this.errors = true;
      })
    },
    getImageUrl(path) {
      if (!path) {
        return this.url+'/assets/files/style/placeholder.png';
      }
      return this.url+path;
    },
    onImageError(event) {
      event.target.src = '/assets/files/style/placeholder.png';
    },
    getWashOperationPrice(oprName) {
      const washOp = this.special_operations.find(op => op.opr_name === oprName);
      return washOp ? washOp.unit_price : 0;
    },
    roundNumber(value, decimals = 2) {
      if (value === undefined || value === null) return 0;
      return Number(parseFloat(value).toFixed(decimals));
    },

    calculateTotalConsumption(consumption, extraPercent) {
      const cons = Number(consumption) || 0;
      const extra = Number(extraPercent) || 0;
      const extraQty = (cons / 100) * extra;
      return (cons + extraQty).toFixed(4);
    },

    limitText(text, length) {
      if (!text) return '';
      return text.length > length ? text.substring(0, length) + '...' : text;
    },

    sumBy(array, key) {
      // if (!Array.isArray(array)) return 0;
      return array.reduce((sum, item) => {
        const val = parseFloat(item[key]) || 0;
        if(val === 0) {
          // console.log(`Missing or zero value for key ${key} in item`, item);
        }
        return sum + val;
      }, 0);
    },
    globalIndex(currentCategory, itemIndex) {
      let index = 0;
      for (const [category, items] of Object.entries(this.normalizedOrderBomCost)) {
        if (category === currentCategory) {
          return parseInt(index) + 1;
        }
        index += items.length;
      }
      return index;
    },

    handleDblClick(event) {
      event.stopPropagation();

      const clickedCell = event.currentTarget;
      const row = clickedCell.closest("tr");

      // Meaningless classes to exclude
      const excludeClasses = [
        "text-left",
        "text-center",
        "capitalize",
        "nowrap",
        "sticky-left-col",
        "colspan-2"
      ];

      // Get first meaningful class from clicked cell
      const classList = Array.from(clickedCell.classList).filter(
        (cls) => !excludeClasses.includes(cls)
      );

      if (classList.length === 0) return;

      const targetClass = classList[0];

      // Remove previous highlights in the row
      // row.querySelectorAll("th, td").forEach((cell) =>
      //   cell.classList.remove("selected-highlight")
      // );
      this.clearHighlights()

      // Add highlight to all cells in this row with the targetClass
      row.querySelectorAll(`th.${targetClass}, td.${targetClass}`).forEach((cell) => {
        cell.classList.add("selected-highlight");
      });
    },
    clearHighlights() {
      const table = document.getElementById('bomCostingTableView');
      if (!table) return;

      const highlighted = table.querySelectorAll("th.selected-highlight, td.selected-highlight");
      highlighted.forEach(cell => cell.classList.remove("selected-highlight"));
    },
    onClickIssueHistory(bom) {
      this.issueModal.item_name = bom.item_name;
      this.issueModal.total_qty = bom.issue_qty;
      this.issueModal.data = bom.issue_history;
      $('#issue-modal').modal('show');
    }

  },
  mounted() {
    document.addEventListener('click', this.clearHighlights);
  },

  beforeUnmount() {
    document.removeEventListener('click', this.clearHighlights);
  }
};
</script>

<style scoped>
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
.right-modal-width {
    width: 94.5% !important;
}
.table thead th {
  vertical-align: inherit;
  padding: 2px 5px;
}
.pi-bg {
  background: #1909b38f;
  color: white;
}
.correction-bg {
  background: #1865d3e8;
  color: white;
}
.table-bordered thead th, .table-bordered thead td {
  border-bottom-width: 1px;
}
.cost_making{
  height: calc(100vh - 300px);
  overflow: auto;
}
.sticky-bottom {
  position: sticky;
  bottom: 0;
  background: #fff;
  border-top: 1px solid #ccc;
  z-index: 20
}
.sticky-bottom-sec {
  position: sticky;
  bottom: 26px;
  background: #fff;
  border-top: 1px solid #ccc;
  z-index: 20
}
.sticky-left-col {
  position: sticky;
  background-color: #fff;
  left: 0;
  z-index: 2;
}
.sticky-right-col {
  position: sticky;
  background-color: #f0f8ff;
  right: 0;
  z-index: 10;
}
table#bomCostingTableView tr th.sticky-left-col {
z-index: 12;
}
.table-bordered thead th, .table-bordered thead td {
  border-bottom-width: 0px !important;
}
.table thead th {
  border-bottom: 1px solid #dee2e6;
}
.selected-highlight {
  background-color: #089bab !important;
  color: white !important;
  transition: background-color 0.3s ease;
}
.selected-highlight b{
  color: white !important;
}
.table td {
    padding: 1px 10px;
}
tr,td,th {
  font-size: 11px !important;
  padding: 2px 5px !important;
}
.table-warning th, .table-warning td, .table-warning thead th, .table-warning tbody + tbody {
  border-color: #dfd46a;
}
</style>