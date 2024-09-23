<template>
  <div class="row">
    <!--Add Ud Modal Start -->
    <div class="modal right fade" id="billOfDraftModal" tabindex="-1" role="dialog"
      aria-labelledby="right_modal_lg-group">
      <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
              data-original-title="Back to Report" @click="$emit('hideModal')">
              <i class="las la-chevron-left"></i>
            </a>
            <h6 class="modal-title right-modal-title text-center" id="modal-title-right-group">
              Export Document
            </h6>
            <div class="form-group has-float-label select-search-group">
              <!-- search code will be added here-->
            </div>

            <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="$emit('hideModal')">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="modal-content-result content-result" id="body_result_section">
              <div class="panel">
                <!-- <div v-if="item.b_id == 47" class="row">
                  <div class="col">
                    <img :src="shipping_logo" alt="" style="height:50px; width: 300px;">
                  </div>
                </div> -->
                <div class="panel-body pb-left-1 pb-right-1" id="printArea">
                  <div class="row m-2" style="border: 1px solid black;">
                    <table class="w-100">
                      <tbody>
                        <tr valign="middle">
                          <td colspan="12"
                            style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                            {{ "BILL OF LADING DRAFT" }}
                          </td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style="font-weight: bold; font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">
                            {{ "SHIPPER (FULL NAME & ADDRESS)" }}
                          </td>
                          <td colspan="2" rowspan="15" style="border:1px solid black;">
                          </td>
                          <td colspan="3" rowspan="1"
                            style=" font-size:9px;border-left:1px solid black;border-top:1px solid black;border-bottom:1px solid black;  background:#fff; text-align:left;text-transform: uppercase !important;">
                            {{ "CARRIER BL NO:" }}</td>
                          <td colspan="3" rowspan="1"
                            style=" font-size:9px;border-right:1px solid black;border-top:1px solid black;border-bottom:1px solid black;  background:#fff; text-align:left;text-transform: uppercase !important;">
                            {{ item.bl_no ?? null }}</td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style="border-top:1px solid black; font-size:9px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">
                            <p>{{ item.hr_unit_name ?? null }}</p>
                          </td>

                          <td colspan="6" rowspan="1" style="border:1px solid black;">
                          </td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="3"
                            style="border-bottom:1px solid black; font-size:9px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">

                            <p>{{ item.hr_unit_address ?? null }}</p>
                          </td>

                          <td colspan="6" rowspan="1"
                            style="font-weight: bold;border:1px solid black; font-size:9px;  background:#fff;text-align:center; text-transform: uppercase;">
                            {{ "EXPORT REFERENCES" }}</td>

                        </tr>
                        <tr valign="middle">

                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ "INV NO:" }}</td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ item.invoice_no ?? null }}</td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ "INV DATE:" }}</td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ item.invoice_date ? item.invoice_date : null }}
                          </td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style="font-weight: bold;font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">

                            <p>{{ "CONSIGNEE : (FULL NAME & ADDRESS)" }}</p>
                          </td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ "EXP NO:" }}</td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ item.exp_no }}</td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style="border-top:1px solid black; font-size:9px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">
                            <p>{{ "TO THE ORDER OF" }}</p>
                          </td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ "EXP DATE:" }}</td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ item.exp_date ? item.exp_date : null }}</td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style="font-size:9px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">
                            <p>{{ item.bank_name }}</p>
                          </td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            <span v-if="item.b_id == '51'">
                              {{ "LC NO:" }}
                            </span>
                            <span v-else>
                              {{ "CNT NO:" }}
                            </span>
                          </td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ item.lc_contract_no ?? null }}</td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="3"
                            style="font-size:9px;border-right:1px solid black; border-left:1px solid black; border-bottom:1px solid black; background:#fff;text-align:left; vertical-align: middle !important;">
                            <p v-html="item.bank_branch_address ? item.bank_branch_address : ''"></p>
                          </td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            <span v-if="item.b_id == '51'">

                              {{ "LC DATE:" }}
                            </span>
                            <span v-else>

                              {{ "CNT DATE:" }}
                            </span>
                          </td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ item.contract_issue_date ? item.contract_issue_date : null }}
                          </td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ "SHIPPING BILL NO:" }}</td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ item.shipping_bill_no ?? null }}</td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ "SHIPPING BILL DATE:" }}</td>
                          <td colspan="3" rowspan="1"
                            style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            {{ item.shipping_bill_date ? item.shipping_bill_date : null }}
                          </td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style="font-weight: bold;font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">

                            <p>{{ "NOTIFY PARTY:" }}</p>
                          </td>
                          <td colspan="6" rowspan="1"
                            style=" font-weight: bold;border:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:center; text-transform: uppercase;">
                            DELIVERY ADDRESS:</td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style="font-size:9px;border:1px solid black;  background:#fff;text-transform: uppercase;">
                            <span v-html="item.notify_party ? Object.values(item.notify_party)[0].address : ''">
                            </span>
                          </td>
                          <td colspan="6" rowspan="1"
                            style="border:1px solid black; font-size:9px;border-right:1px solid black; background:#fff;text-align:left; vertical-align: middle !important;">
                            <span v-html="item.delivery_address"></span>
                          </td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style="font-weight: bold;font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">
                            ALSO NOTIFY PARTY:
                          </td>
                          <td colspan="6" rowspan="2"
                            style="font-weight: bold;font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">
                          </td>
                        </tr>

                        <tr valign="middle">

                          <td colspan="4" rowspan="1"
                            style="border:1px solid black;  font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                            <span v-for="(notify, key) in item.also_notify_party" :key="key">
                              <span v-html="notify.address"></span>
                            </span>
                          </td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            PRE-CARRIGE BY</td>
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">
                            PLACE OF RECIEPT</td>
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;  border-bottom:1px solid black;background:#fff; text-align:left;">
                            SPECIAL INSTRUCTION</td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            {{ item.feeder_vessel ?? '' }} {{ item.feeder_voyage_no }}
                          </td>
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">
                            {{ item.port_of_loading ?? '' }}</td>
                          <td colspan="4" rowspan="5"
                            style=" font-size:11px; border-right:1px solid black;  border-bottom:1px solid black;background:#fff; text-align:left;">
                            <p>THIS B/L IS ISSUED FOR SHIPMENTS UNDER FCR NO. {{ item.fcr_no ?? '' }}
                              ISSUED BY
                              {{ item.forwarder_name ?? '' }}</p>
                          </td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            OCEAN VESSEL / VOYAGE NO</td>
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">
                            PORT OF LOADING</td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            {{ item.mother_vessel ?? '' }} {{ item.mother_voyage_no }}
                          </td>
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">
                            {{ item.port_of_loading ?? '' }}</td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            PORT OF DISCHARGE</td>
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">
                            PORT OF DELIVERY</td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            {{ item.port_name ?? '' }}</td>
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left;">
                            {{ item.port_name ?? '' }}</td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                            SHIPPING MARKS</td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            QUANTITY</td>
                          <td colspan="5" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            DESCRIPTION OF GOODS</td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ "(KGS)" }}</td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ "(CBM)" }}</td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            <p>{{ item.warehouse_address ? item.warehouse_address
                              : item.cnt_name }}</p>
                            <p>C/NO:</p>
                            <p>MADE IN BANGLADESH</p>
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                            {{ item.total_carton ?? '' }} CTNS</td>

                            <td colspan="5" rowspan="1"
                                style="font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left;">
                                <template v-if="parseInt(item.buyer_id) === 49">
                                    <span v-for="(fd, fd_key) in item.fabric_description" :key="fd_key">
                                        <p>
                                            <span v-if="item.garment_description[fd_key]">
                                                {{ item.garment_description[fd_key] }} - {{ fd }}
                                            </span>
                                            <span v-else>
                                                {{ 'Fabric Only: ' + fd }}
                                            </span>
                                        </p>
                                    </span>
                                </template>
                                <template v-else>
                                  <span v-for="(gd, gd_key) in item.garment_description" :key="gd_key">
                                    <p>{{ gd }}</p>
                                  </span>
                                </template>


                            </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                            {{ item.total_weight ? item.total_weight.toFixed(2) : null }}

                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                            {{ item.total_cbm ? item.total_cbm.toFixed(2) : null }}
                          </td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; border-left:1px solid black; background:#fff; text-align:left;">

                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>
                          <td colspan="2" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            MATERIAL
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            PO NO
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            QUANTITY
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            CARTONS
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>

                        </tr>
                        <tr valign="middle" v-for="(po, key) in item.po_info" :key="key">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">

                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>
                          <td colspan="2" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ parseInt(item.buyer_id) === 68 ? po.remarks : po.material }}
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ po.po_no }}
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ po.inv_qty }} PCS
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ po.carton_qty }} CTNS
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">

                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>
                          <td colspan="5" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">

                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                          </td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">

                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                          </td>
                          <td colspan="5" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left; ">
                            <p>Stuffing Location:</p>
                            <p>{{ item.staffing_location ?? '' }}</p>
                            <p></p>

                            <p v-if="parseInt(item.buyer_id) === 68 && parseInt(item.country_id) === 30">NCM CODE:{{ item.hs_code ?? '' }}</p>
                            <p v-else>HS CODE:{{ item.hs_code ?? '' }}</p>
                            <p></p>
                            <p>CUSTOM CODE: {{ item.custom_code ?? '' }}</p>
                            <p v-if="item.buyer_id == 49" style="display: flex;">BOOKING NO:
                              <input v-if="isEdit" class="form-control" type="text" id="booking_no" v-model="item.booking_no" style="width: 150px;margin-left: 5px; width: 150px; height: 20px;" />
                              <span style="margin-left: 5px;" v-else>{{ item.booking_no }}</span>
                            </p>
                            <p></p>
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                          </td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                            CONTAINER NO</td>
                          <td colspan="2" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            SIZE</td>
                          <td colspan="2" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            SEAL NO</td>
                          <td colspan="2" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            QUANTITY</td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ "(KGS)" }}</td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ "(CBM)" }}</td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="4" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                            {{ item.container_no ?? '' }}</td>
                          <td colspan="2" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;vertical-align: baseline;">
                            {{ item.container_size ?? '' }}
                          </td>
                          <td colspan="2" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ item.container_sl ?? '' }}
                          </td>
                          <td colspan="2" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ item.total_po_qty ?? '' }}</td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                            {{ item.total_weight ? item.total_weight.toFixed(2) : null }}
                          </td>
                          <td colspan="1" rowspan="1"
                            style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;vertical-align: baseline;">
                            {{ item.total_cbm ? item.total_cbm.toFixed(2) : null }}
                          </td>

                        </tr>
                        <tr valign="middle">
                          <td colspan="12" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                            FREIGHT: {{ item.feeder_mode ?? '' }}</td>


                        </tr>
                        <tr valign="middle">
                          <td colspan="12" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                            <p>ORIGINAL B/L ISSUE</p>
                            <p>3 {{ "(THREE)" }}</p>
                          </td>


                        </tr>
                        <tr valign="middle">
                          <td colspan="12" rowspan="1"
                            style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            <p style="border-botom:1px solid black !important;text-align: left;">SHIPPED ON BOARD</p>
                          </td>
                        </tr>
                        <tr valign="middle">
                          <td colspan="12" rowspan="1"
                            style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                            <p style="border-botom:1px solid black !important;text-align: left;">
                              Date:{{ item.vessel_sail ? item.vessel_sail : null }}
                            </p>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                <!-- /.end panel body -->
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
              @click="$emit('hideModal')"><i class="las la-times"></i> Cancel
            </a>
            <button v-if="item.buyer_id == 49" type="button" class="btn btn-primary btn-sm" @click="isEdit = !isEdit" tabindex="0">
              <i class="fa fa-edit"></i> {{ isEdit ? 'Cancel Edit' : 'Edit' }}
            </button>
            <button v-if="isEdit" type="button" @click="updateBookingNo()" class="btn btn-primary btn-sm" tabindex="0">
              <i class="fa fa-save"></i> Save
            </button>
            <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0">
              <i class="fa fa-print"></i> Print
            </button>
            <a type="button" class="btn btn-success btn-sm"
              :href="'/commercial/export/export-document/bill-of-lading-dsv/' + item.id + '?export=excel'" tabindex="0">
              <i class="fa fa-file-excel-o"></i>DSV Excel
            </a>
            <a type="button" class="btn btn-success btn-sm"
              :href="'/commercial/export/export-document/bill-of-lading/' + item.id + '?export=excel'" tabindex="0">
              <i class="fa fa-file-excel-o"></i> Excel
            </a>
          </div>
        </div>
      </div>
    </div>
    <!--Add Ud Modal End -->
  </div>
</template>

<script>
export default {
  name: "CustomInfoForm",
  data() {
    return {
      base_url: window.location.origin,
      filterFileNo: "",
      total_carton: "",
      gross_weight: "",
      shipping_logo: "",
      cbm: "",
      total_qty: "",
      search: "",
      isEdit: false
    };
  },

  props: ["item"],

  mounted() {
    this.shipping_logo =
      window.location.origin +
      "/assets/commercial/images/shipping_logo/maersk_line_cropped.jpg";
    setTimeout(() => {
      this.calculateTotalCartons();
    }, 1000);
    $("#billOfDraftModal").modal("show");
  },
  created() { },
  computed: {},
  methods: {
    updateBookingNo(id) {
      console.log('this.item.booking_no', this.item.booking_no);
      try {
          axios
              .post("/commercial/export/export-document/update-booking-no", {
                  id: this.item.id,
                  booking_no: this.item.booking_no,
              })
              .then((response) => {
                if(response.data.type == 'success'){
                  $.notify("Booking Successfully Updated!", "success");
                }else{
                  $.notify("Something Wrong !", "error");
                }
                console.log('response.type', response.data.type);
              });
      } catch (e) {
          console.log(e);
      }
  },
    printFunction() {
      var base_url = window.location.origin;
      var print = new SimplePrint({
        styles: [
          base_url + "/assets/css/bootstrap-5-2-0.css",
          base_url + "/assets/css/print/commercial/bill-of-draft.css",
        ],
      });

      print.render(document.getElementById("printArea"));

      // window.print(document.getElementById("printArea"));
    },
    calculateTotalCartons() {
      let sum_carton_value = 0;
      let sum_weight_value = 0;
      let sum_cbm_value = 0;
      let sum_qty = 0;
      if (typeof this.item.po_info !== 'undefined') {
        Object.values(this.item.po_info).forEach((item) => {
          sum_carton_value += item.carton_qty ? parseInt(item.carton_qty) : 0;
          sum_weight_value += item.gross_weight ? parseFloat(item.gross_weight) : 0;
          sum_cbm_value += item.cbm ? parseFloat(item.cbm) : 0;
          sum_qty += item.po_qty ? parseFloat(item.po_qty) : 0;
        });
        // Object.values(this.item.po_info).forEach((item) => {

        // });
        // Object.values(this.item.po_info).forEach((item) => {

        // });
        // Object.values(this.item.po_info).forEach((item) => {

        // });
      }

      this.total_carton = sum_carton_value;
      this.gross_weight = sum_weight_value;
      this.cbm = sum_cbm_value;
      this.total_qty = sum_qty;
    },
    excelDownload() {
      // step-1
      // var result =
      //     "data:application/vnd.ms-excel," +
      //     encodeURIComponent($("#printarea").html());
      // var link = document.createElement("a");
      // document.body.appendChild(link);
      // link.download = "download.xls"; //You need to change file_name here.
      // link.href = result;
      // link.click();
      // step-2
      // var myWindow = window.open(
      //     "data:application/vnd.ms-excel," + $("#printarea").html()
      // );
      // myWindow.document.title = "mywindow";
      // e.preventDefault();
      // step-3
      // var url =
      //     "data:application/vnd.ms-excel," +
      //     encodeURIComponent($("#printarea").html());
      // location.href = url;
      // return false;

      // step-4
      var tab_text =
        '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
      tab_text =
        tab_text +
        "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
      tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
      tab_text =
        tab_text +
        "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
      tab_text =
        tab_text +
        "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
      tab_text = tab_text + "<table border='1px'>";
      var exportTable = $("#printArea").clone();
      exportTable.find("input").each(function (index, elem) {
        $(elem).remove();
      });
      tab_text = tab_text + exportTable.html();
      tab_text = tab_text + "</table></body></html>";
      var fileName =
        name + "_" + parseInt(Math.random() * 10000000000) + ".xlsx";

      //Save the file
      var blob = new Blob([tab_text], {
        type: "application/vnd.ms-excel;charset=utf-8",
      });

      var link = window.URL.createObjectURL(blob);
      window.location = link;
    }

  },
};
</script>

<style scoped>
.b-1 {
  border: 1px solid #000;
}

.b-left-1 {
  border-left: 1px solid #000;
}

.b-right-1 {
  border-right: 1px solid #000 !important;
}

.b-bottom-1 {
  border-bottom: 1px solid #000 !important;
}

.b-right-bottom-1 {
  border-right: 1px solid #000 !important;
  border-bottom: 1px solid #000 !important;
}

.b-left-right-bottom-1 {
  border-left: 1px solid #000 !important;
  border-right: 1px solid #000 !important;
  border-bottom: 1px solid #000 !important;
}

.height-18-px {
  height: 18px !important;
}

.modal-footer {
  position: sticky;
  bottom: 0;
  background-color: inherit;
  /* [1] */
  z-index: 1055;
  /* [2] */
}
</style>
