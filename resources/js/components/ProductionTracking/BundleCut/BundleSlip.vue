<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                  <div class="modal-content">
                      <div class="modal-header">
                          <div class="row">
                              <div class="col-md-8 text-left d-flex">
                                  <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                                      <i class="las la-chevron-left"></i>
                                  </a>
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Bundle Slip</h5>
                                  <div class="country_section" style="margin:0 auto" v-if="countries.length > 1">
                                    <div class="row">
                                        <div class="col">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                            <input type="checkbox" class="custom-control-input bg-primary cnt" id="cnt-all" v-model="isCheckAll" @click='checkAll($event)'>
                                            <label class="custom-control-label" for="cnt-all"> <p>All</p></label>
                                          </div>
                                        </div>
                                        <div class="col" v-for="(cnt, key) in countries">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                            <input type="checkbox" class="custom-control-input bg-primary cnt" :id="'cnt-'+key" v-model="selected_cnt" :value="cnt.cnt_id" @change='updateCheckall($event, cnt)'>
                                            <label class="custom-control-label" :for="'cnt-'+key"> <p>{{ cnt.cnt_name }}</p></label>
                                          </div>
                                        </div>
                                    </div>
                                  </div>
                              </div>
                              <div class="col-md-2">
                                    <div class="form-group has-float-label">
                                        <label for="unit"> Paper Type </label>
                                        <div class="custom-input-div">
                                             <template v-for="(type,i) in paper_types">
                                                <input type="radio" :id="`paper_type_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                    v-model="paperType" :value="type.value" :key="`paper_type_${i}`">
                                                {{ type.text }}
                                            </template>
                                        </div>
                                    </div>
                              </div>
                              <div class="col-md-2 text-right" style="display: flex;justify-content: end;align-items: center;">

                                   <button
                                      type="button"
                                      class="btn btn-sm btn-primary hidden-print"
                                      @click="printReport()"
                                      data-toggle="tooltip"
                                      data-placement="top"
                                      title=""
                                      data-original-title="Print Report"
                                      style="font-size: 14px;margin-left: 10px;margin-right: 10px;"
                                  >
                                      <i class="las la-print"></i>
                                  </button>

                              </div>
                          </div>

                      </div>
                      <div class="modal-body">
                            <div class="com-md-12" id="printArea" style="width: 100%;display: flex;flex-wrap: wrap;margin:0;padding:0;'">
                                <div v-for="(group,i) in dataList" :key="i" style="width:100%;" :style="i !== 0 ? 'page-break-before: always;padding-top:10px !important;' : ''">
                                    <div v-for="(size,j) in group" :key="j" style="width:100%;" :style="j !== 0 ? 'page-break-before: always;padding-top:10px !important;' : ''">
                                        <table class="table table-borderless table-sm" style="width: 100%;" :key="i+'_'+j">
                                            <tbody>
                                                <tr v-for="(shade,k) in size" :key="i+'_'+j+'_'+k+'_ADC'" v-show="paperType === 'ADC'">
                                                    <td v-for="(part,l) in shade" :key="i+'_'+j+'_'+k+'_'+l+'_ADC'" :style="k !== 0 && size.map((_, index) => index).filter(index => index % 8 === 0).includes(k) ? 'padding: 10px 0 0 0 !important;' : 'padding: 0 !important;'" style="width: 25%;margin: 0 !important;" class="h35mm" :class="part.cnt_id">
                                                        <table class="table table-bordered sub-table" style="margin:0 !important;padding: 0 !important;width: 100%;">
                                                            <tr>
                                                                <td colspan="2" rowspan="2" class="td7" style="vertical-align: middle;">
                                                                    <b style="font-size: 6.5pt;float:left;padding-left: 10px;">{{ part.shade }} {{ part.shade_remarks }}, <span style="font-size:6.5pt">Group-</span>{{ part.group_name }}</b>
                                                                    <b style="font-size: 6.5pt;float:right;padding-right: 2px;">CUT#{{ part.cut_no.replace("CUT#", "") }}</b>
                                                                </td>
                                                                <td colspan="2" class="td7" style="text-align: center;padding-right: 3px;"><b style="font-size: 6pt;">{{ part.delivery_dt }}</b></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td5" style="font-size: 6pt;padding-left: 1px;padding-top:1px;padding-bottom:1px;">Size:</td>
                                                                <td class="td5" style="text-align: center;padding-right: 2px;padding-top:1px;padding-bottom:1px;">
                                                                    <b style="font-size: 6pt;white-space: nowrap;">{{ part.size }} ({{ part.size_group }})</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td5 col1" style="font-size: 6pt;padding-left: 2px;vertical-align: top;" rowspan="2">Style</td>
                                                                <td class="col2" rowspan="2" style="font-size: 5.5pt;vertical-align: top;word-wrap: break-word;white-space: normal;">{{ part.stl_remarks.substr(0,36) }}</td>

                                                                <td class="td5 col3" style="padding-left:1px;"><b style="font-size: 6pt;">Bdl No</b></td>
                                                                <td class="td5 col4" style="text-align: center;padding-right: 2px;"><b style="font-size: 6pt;">{{ part.bundle_no }}</b></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td5 col3" style="font-size: 6pt;padding-left:1px;">Pcs</td>
                                                                <td class="td5 col4" style="text-align: center;white-space: nowrap;padding-right: 2px;"><b style="font-size: 6pt;"> {{ part.qty }}</b></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td5 col1" style="font-size: 6pt;padding-left: 2px;">Color</td>
                                                                <td colspan="3" class="col2" style="font-size: 5.5pt; padding-right:0;word-wrap: break-word;white-space: normal;">
                                                                    <template v-if="part.bundle_category == 2">
                                                                        {{ part.clr_addt_name ? part.clr_addt_name.substr(0,15)+' -':'' }}
                                                                        {{ part.po_remarks.substr(0,12) }}
                                                                    </template>
                                                                    <template v-else>
                                                                        {{ part.clr_addt_name?part.clr_addt_name.substr(0,15)+' -':'' }}{{ (part.po_remarks.toString().slice(-3) || part.po_remarks.substr(0,4))+' (PO:'+part.po_no+') '+part.cnt_name }}
                                                                    </template>
                                                                </td>

                                                            </tr>
                                                            <tr>
                                                                <td class="td5 col1" style="font-size: 6pt;padding-left: 2px;">Body</td>
                                                                <td class="col2" :class="part.stl_remarks.length > 20 ? 'td5p' : 'td5p5'" style="font-size: 6pt;">{{ part.product+part.body }}</td>
                                                                <td class="td5 col3" style="font-size: 6pt;padding-left: 1px;">St. Ply</td>
                                                                <td class="td5 col4" style="text-align: center;padding-right: 2px;"><b style="font-size: 6pt;">{{ part.start_ply }}</b></td>

                                                            </tr>
                                                            <tr>
                                                                <td class="td5" colspan="2" style="text-align: center;font-size: 6pt;">({{k+1}}) {{ part.part }}</td>
                                                                <td class="td5 col3" style="font-size: 6pt;padding-left: 1px;">End Ply</td>
                                                                <td class="td5 col4" style="text-align: center;padding-right: 2px;"><b style="font-size: 6pt;">{{ part.end_ply }}</b></td>
                                                                <!-- <td class="td5" style="font-size: 6pt;padding-left: 1px;">Pcs</td>
                                                                <td class="td5" style="text-align: center;padding-right: 2px;"><b style="font-size: 6pt;"> {{ part.qty }}</b></td> -->
                                                            </tr>
                                                            <tr>
                                                                <!-- <td colspan="2" style="text-align: center;">
                                                                    <barcode :value="part.barcode" tag="svg"
                                                                        :options="{ height: 20, width: 0.8, displayValue: false, }">
                                                                    </barcode>
                                                                </td>
                                                                <td colspan="2" class="td6" style="text-align: center;padding-right: 3px;">{{ part.barcode }}</td> -->
                                                                <td colspan="4" class="td6"  style="text-align: center;">
                                                                    <barcode :value="part.barcode" tag="svg"
                                                                        :options="{ height: 14, width: 1.4, displayValue: true, fontSize: 7 }">
                                                                    </barcode>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <template v-if="Object.values(shade).length < 4">
                                                        <template v-if="k !== 0 && size.map((_, index) => index).filter(index => index % 8 === 0).includes(k)">
                                                            <td v-for="(row,f) in (4-Object.values(shade).length)" :style="`padding: 10px 0 0 0 !important;width:${4-Object.values(shade).length * 25}%`" :key="i+'_'+j+'_'+k+'_'+f+'_extra'"></td>
                                                        </template>
                                                        <template v-else>
                                                            <td v-for="(row,f) in (4-Object.values(shade).length)" :style="`padding: 0 !important;width:${4-Object.values(shade).length * 25}%`" :key="i+'_'+j+'_'+k+'_'+f+'_extra'"></td>
                                                        </template>

                                                    </template>
                                                </tr>
                                                <tr v-for="(shade,k) in size" :key="i+'_'+j+'_'+k+'_A4'" v-show="paperType === 'A4'">
                                                    <template v-for="(part,l) in shade">
                                                        <td :key="i+'_'+j+'_'+k+'_'+l+'_A4'" :style="k !== 0 && size.map((_, index) => index).filter(index => index % 8 === 0).includes(k) ? 'padding: 10px 0 0 0 !important;' : 'padding: 0 !important;'" style="width: 22.75%;margin: 0 !important;" class="h35mm" :class="part.cnt_id">
                                                            <table class="table table-bordered sub-table" style="margin:0 !important;padding: 0 !important;width: 100%;">
                                                                <tr>
                                                                    <td colspan="2" rowspan="2" class="td7" style="vertical-align: middle;">
                                                                        <b style="font-size: 5.5pt;float:left;">CUT#{{part.cut_no.replace("CUT#", "")}}<span style="font-size: 5.5pt;" v-if="part.st_ls">/CL#{{ part.st_ls }},</span></b>
                                                                        <b style="font-size: 5.5pt;float:right; padding-right: 2px;">{{ part.shade }} {{ part.shade_remarks }},<span style="font-size:5.5pt">Group-</span>{{ part.group_name }}</b>
                                                                    
                                                                    </td>
                                                                    <td colspan="2" class="td7" style="text-align: center;padding-right: 3px;"><b style="font-size: 6pt;">{{ part.delivery_dt }}</b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="td5" style="font-size: 6pt;padding-left: 1px;padding-top:1px;padding-bottom:1px;">Size:</td>
                                                                    <td class="td5" style="text-align: center;padding-right: 2px;padding-top:1px;padding-bottom:1px;">
                                                                        <b style="font-size: 6pt;white-space: nowrap;">{{ part.size }} ({{ part.size_group }})</b>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="td5 col1" style="font-size: 6pt;padding-left: 2px;vertical-align: top;" rowspan="2">Style</td>
                                                                    <td class="col2" rowspan="2" style="font-size: 5.5pt;vertical-align: top;word-wrap: break-word;white-space: normal;">{{ part.stl_remarks.substr(0,36) }}</td>

                                                                    <td class="td5 col3" style="padding-left:1px;"><b style="font-size: 6pt;">Bdl No</b></td>
                                                                    <td class="td5 col4" style="text-align: center;padding-right: 2px;"><b style="font-size: 6pt;">{{ part.bundle_no }}</b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="td5 col3" style="font-size: 6pt;padding-left:1px;">Pcs</td>
                                                                    <td class="td5 col4" style="text-align: center;white-space: nowrap;padding-right: 2px;"><b style="font-size: 6pt;"> {{ part.qty }}</b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="td5 col1" style="font-size: 6pt;padding-left: 2px;">Color</td>
                                                                    <td colspan="3" class="col2" style="font-size: 5.5pt; padding-right:0;word-wrap: break-word;white-space: normal;">
                                                                        <template v-if="part.bundle_category == 2">
                                                                            {{ part.clr_addt_name ? part.clr_addt_name.substr(0,15)+' -':'' }}
                                                                            {{ part.po_remarks.substr(0,12) }}
                                                                        </template>
                                                                        <template v-else>
                                                                            {{ part.clr_addt_name?part.clr_addt_name.substr(0,15)+' -':'' }}{{ (part.po_remarks.toString().slice(-3) || part.po_remarks.substr(0,4))+' (PO:'+part.po_no+') '+part.cnt_name }}
                                                                        </template>
                                                                    </td>

                                                                </tr>
                                                                <tr>
                                                                    <td class="td5 col1" style="font-size: 6pt;padding-left: 2px;">Body</td>
                                                                    <td class="col2" :class="part.stl_remarks.length > 20 ? 'td5p' : 'td5p5'" style="font-size: 6pt;">{{ part.product+part.body }}</td>
                                                                    <td class="td5 col3" style="font-size: 6pt;padding-left: 1px;">St. Ply</td>
                                                                    <td class="td5 col4" style="text-align: center;padding-right: 2px;"><b style="font-size: 6pt;">{{ part.start_ply }}</b></td>

                                                                </tr>
                                                                <tr>
                                                                    <td class="td5" colspan="2" style="text-align: center;font-size: 6pt;">({{k+1}}) {{ part.part }}</td>
                                                                    <td class="td5 col3" style="font-size: 6pt;padding-left: 1px;">End Ply</td>
                                                                    <td class="td5 col4" style="text-align: center;padding-right: 2px;"><b style="font-size: 6pt;">{{ part.end_ply }}</b></td>
                                                                    <!-- <td class="td5" style="font-size: 6pt;padding-left: 1px;">Pcs</td>
                                                                    <td class="td5" style="text-align: center;padding-right: 2px;"><b style="font-size: 6pt;"> {{ part.qty }}</b></td> -->
                                                                </tr>
                                                                <tr>
                                                                    <!-- <td colspan="2" style="text-align: center;">
                                                                        <barcode :value="part.barcode" tag="svg"
                                                                            :options="{ height: 20, width: 0.8, displayValue: false, }">
                                                                        </barcode>
                                                                    </td>
                                                                    <td colspan="2" class="td6" style="text-align: center;padding-right: 3px;">{{ part.barcode }}</td> -->
                                                                    <td colspan="4" class="td6"  style="text-align: center;">
                                                                        <barcode :value="part.barcode" tag="svg"
                                                                            :options="{ height: 14, width: 1.4, displayValue: true, fontSize: 7 }">
                                                                        </barcode>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                        <template v-if="Object.values(shade).length < 4">
                                                            <td style="width: 3%;"></td>
                                                        </template>
                                                        <template v-else>
                                                            <td v-if="l !== shade.length - 1"  style="width: 3%;"></td>
                                                        </template>
                                                        

                                                     </template>
                                                    <template v-if="Object.values(shade).length < 4">

                                                        <template v-if="k !== 0 && size.map((_, index) => index).filter(index => index % 8 === 0).includes(k)">
                                                            <template v-for="(row,f) in (4-Object.values(shade).length)">
                                                                <td  :style="`padding: 10px 0 0 0 !important;width:22.75%`" :key="i+'_'+j+'_'+k+'_'+f+'_extra'"></td>
                                                                <td v-if="f !== (4-Object.values(shade).length) - 1" style="width:3%;"></td>
                                                            </template>
                                                            
                                                        </template>
                                                        <template v-else>
                                                            <template v-for="(row,f) in (4-Object.values(shade).length)">
                                                                <td :style="`padding: 0 !important;width:22.75%`" :key="i+'_'+j+'_'+k+'_'+f+'_extra'"></td>
                                                                <td v-if="f !== (4-Object.values(shade).length) - 1" style="width:3%;"></td>
                                                            </template>
                                                            
                                                        </template>
                                                    </template>
                                                   
                                                </tr>
                                                <tr v-for="(shade,k) in size" :key="i+'_'+j+'_'+k+'_A4V'" v-show="paperType === 'A4V'">
                                                    <template v-for="(part,l) in shade">
                                                        <td :key="i+'_'+j+'_'+k+'_'+l+'_A4V'"  :class="part.cnt_id">
                                                            <div style="height: 260px;margin-bottom: 20px;width: 190px;" :style="l === 0 ? 'margin-right: 10px;' : (l === (shade.length - 1) ? 'margin-left: 10px;' : 'margin-left: 10px;margin-right: 10px;') ">

                                                            
                                                                <table class="table table-bordered sub-table" style="margin:0 !important;padding: 0 !important;width: 100%;height: 100%;table-layout: fixed;">
                                                                    <tr>
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 2px;vertical-align: top; white-space: nowrap;" ><span style="font-size: 7.3pt;" v-if="part.st_ls">CUT CL#{{ part.st_ls }}</span></td>
                                                                        <td class="td5" colspan="2" style="font-size: 7.3pt;padding-left: 2px;vertical-align: top; white-space: nowrap;" >Part:</td>
                                                                        <td class="" colspan="5" style="font-size: 7.3pt;vertical-align: top;white-space: nowrap;">{{ part.part }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 2px;vertical-align: top; white-space: nowrap;" >Style</td>
                                                                        <td class="" colspan="7" style="font-size: 7.3pt;vertical-align: top;word-wrap: break-word;">{{ part.stl_remarks.substr(0,36) }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 2px;vertical-align: top; white-space: nowrap;" >Color</td>
                                                                        <td class="" colspan="7" style="font-size: 7.3pt;vertical-align: top;white-space: nowrap;">
                                                                            <template v-if="part.bundle_category == 2">
                                                                                {{ part.clr_addt_name ? part.clr_addt_name.substr(0,15)+' -':'' }}
                                                                                {{ part.po_remarks.substr(0,12) }}
                                                                            </template>
                                                                            <template v-else>
                                                                                {{ part.clr_addt_name?part.clr_addt_name.substr(0,15)+' -':'' }}{{ (part.po_remarks.toString().slice(-3) || part.po_remarks.substr(0,4))+' (PO:'+part.po_no+') '+part.cnt_name }}
                                                                            </template>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 2px; white-space: nowrap;" >Size</td>
                                                                        <td class="" colspan="7" style="font-size: 7.3pt; white-space: nowrap;">
                                                                            <b style="font-size: 7.3pt; white-space: nowrap;text-align: center;">{{ part.size }} ({{ part.size_group }})</b>
                                                                            <!-- (C:{{ part.country?.substr(0, 10) || '' }}) -->, P:
                                                                            <span v-if="part.po_bundle_category == 1" style="font-size: 9px;">
                                                                                {{ part.po_no }}
                                                                            </span>
                                                                            <span v-else-if="part.po_bundle_category == 2 && parsedPoInfo(part.po_info).length" style="font-size: 9px;">
                                                                              <template v-for="(p, ppi) in parsedPoInfo(part.po_info)">
                                                                                {{ String(p.po_no).slice(-3) }} ({{ p.qty }})
                                                                                <span v-if="ppi < parsedPoInfo(part.po_info).length - 1">, </span>
                                                                              </template>
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 2px; white-space: nowrap;">Size Grp.</td>
                                                                        <td class="td5" colspan="2" style="font-size: 7.3pt; white-space: nowrap;text-align: center;">{{ part.group_name }}</td>
                                                                        <td class="td5" colspan="2" style="font-size: 7.3pt;padding-left: 1px; white-space: nowrap;">Shade</td>
                                                                        <td class="td5" colspan="3" style="text-align: center;padding-right: 2px; white-space: nowrap;"><b style="font-size: 7.3pt;">{{ part.shade }}</b></td>
                                                                    </tr>
                                                                    <tr>   
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 1px; white-space: nowrap;">Buyer</td>
                                                                        <td class="td5" colspan="7" style="padding-right: 2px; white-space: nowrap;">
                                                                            <b style="font-size: 7.3pt;">{{ part.buyer }}</b>
                                                                            <!-- (P:{{ part.po_no }}) -->
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 2px; white-space: nowrap;vertical-align: top;">Body</td>
                                                                        <td class="td5" colspan="7"  style="font-size: 7.4pt; vertical-align: top;word-wrap: break-word;">{{ part.product + part.body.replace(/P#(?!\s)/g, "P# ") }}</td>
                                                                    
                                                                    </tr>
                                                                    
                                                                    <tr>
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 2px; white-space: nowrap;">Bdl No.</td>
                                                                        <td class="td5" colspan="2" style="font-size: 7.3pt; white-space: nowrap;text-align: center;">{{ part.bundle_no }}</td>
                                                                        <td class="td5" colspan="2" style="font-size: 7.3pt;padding-left: 1px; white-space: nowrap;">St. Ply</td>
                                                                        <td class="td5" colspan="3" style="text-align: center;padding-right: 2px; white-space: nowrap;"><b style="font-size: 7.3pt;">{{ part.start_ply }}</b></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="td5" colspan="3" style="font-size: 7.3pt;padding-left: 2px; white-space: nowrap;">Bun Qty</td>
                                                                        <td class="td5" colspan="2" style="font-size: 7.3pt; white-space: nowrap;text-align: center;">{{ part.qty }}</td>
                                                                        <td class="td5" colspan="2" style="font-size: 7.3pt;padding-left: 1px; white-space: nowrap;">End Ply</td>
                                                                        <td class="td5" colspan="3" style="text-align: center;padding-right: 2px; white-space: nowrap;"><b style="font-size: 7.3pt;">{{ part.end_ply }}</b></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                            
                                                        </td>
                                                        <!-- <template v-if="Object.values(shade).length < 4">
                                                            <td style="width: 2%;"></td>
                                                        </template>
                                                        <template v-else>
                                                            <td v-if="l !== shade.length - 1"  style="width: 2%;"></td>
                                                        </template> -->
                                                        

                                                     </template>
                                                     <template v-if="Object.values(shade).length < 4">
                                                                <td v-for="(row,f) in (4-Object.values(shade).length)" :key="`${row}_end`">
                                                                    <div style="height: 260px;margin-bottom: 20px;width: 190px;" 
                                                                    :style="row === (4-Object.values(shade).length) ? 'margin-left: 10px;' :  'margin-left: 10px;margin-right: 10px;' "></div>
                                                                </td>
                                                                    
                                                            </template>
                                                    <!-- <template v-if="Object.values(shade).length < 4">

                                                        <template v-if="k !== 0 && size.map((_, index) => index).filter(index => index % 8 === 0).includes(k)">
                                                            <template v-for="(row,f) in (4-Object.values(shade).length)">
                                                                <td  :style="`padding: 10px 0 0 0 !important;width:24%`" :key="i+'_'+j+'_'+k+'_'+f+'_extra'"></td>
                                                                <td v-if="f !== (4-Object.values(shade).length) - 1" style="width:2%;"></td>
                                                            </template>
                                                            
                                                        </template>
                                                        <template v-else>
                                                            <template v-for="(row,f) in (4-Object.values(shade).length)">
                                                                <td :style="`padding: 0 !important;width:24%`" :key="i+'_'+j+'_'+k+'_'+f+'_extra'"></td>
                                                                <td v-if="f !== (4-Object.values(shade).length) - 1" style="width:2%;"></td>
                                                            </template>
                                                            
                                                        </template>
                                                    </template> -->
                                                   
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
  import moment from 'moment';
  export default {
      name:"BundleSlip",
      props:['item', 'countries', 'bundleid'],
      data(){
            return {
                url: window.location.origin,
                exists_item:[],
                isCheckAll: true,
                selected_cnt: [],
                cntids:[],
                paperType: 'ADC',
                paper_types: [
                    { text: 'ADC', value: 'ADC' },
                    { text: 'A4', value: 'A4' },
                    { text: 'A4V', value: 'A4V' },
                ],
            }
      },
      created(){
        this.exists_item = JSON.parse(JSON.stringify(this.item));
        Object.values(this.countries).forEach((item) => {
            this.cntids.push(item.cnt_id);
            this.selected_cnt.push(item.cnt_id);
        });
      },
      computed: {
            dataList()
            {
                return this.exists_item;
            }
            
      },
      methods: {
        parsedPoInfo(part) {
                if (!part) return [];

                try {
                  return typeof part === 'string'
                    ? JSON.parse(part)
                    : part;
                } catch (e) {
                  return [];
                }
            },
            checkAll(event){
                $('.app-loader').show();
                this.selected_cnt = [];
                if (event.target.checked) {
                    this.isCheckAll = true;
                    Object.values(this.countries).forEach((item) => {
                        this.selected_cnt.push(item.cnt_id);
                    });
                }
                this.re_generate_print();
            },
            updateCheckall(event, value){
                $('.app-loader').show();
                if (event.target.checked) {
                    let listA = this.countries.map((t) => t.cnt_id);
                    let allIncluded = listA.every((listA) => this.selected_cnt.includes(listA));
                    if(allIncluded){
                        this.isCheckAll = true;
                    }else{
                        this.isCheckAll = false;
                    }
                } else {
                    if (this.countries.length != this.selected_cnt.length){
                        this.isCheckAll = false;
                    }else{
                        this.isCheckAll = true;
                    }
                    this.selectedData = this.selected_cnt.filter((v) => v !== value.cnt_id);
                }

                if(this.countries.length === 0) {
                    this.isCheckAll = false;
                }
                this.re_generate_print();
            },
            async re_generate_print(){
                if(this.selected_cnt.length > 0){
                    await axios.get(this.url + "/production/bundle-cut-country-wise",{
                        params:{
                            'bundle_id': this.bundleid,
                            'cnt_ids': this.selected_cnt,
                        }
                    })
                    .then((response) => {
                        console.log(response.data)
                        this.exists_item = response.data;
                        $('.app-loader').hide();
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        $('.app-loader').hide();
                        console.log(error);
                    });
                }else{
                    // this.selected_cnt = this.cntids;
                    this.exists_item = JSON.parse(JSON.stringify(this.item));
                    $('.app-loader').hide();
                }
            },
            printReport(){
               var base_url = window.location.origin;
              var print = new SimplePrint({
                  styles: [
                    base_url +
                        (this.paperType === 'ADC'
                        ? '/assets/css/print/production/bundle_slip2.css?v=2.0'
                        : this.paperType === 'A4'
                        ? '/assets/css/print/production/bundle_slip.css?v=2.0'
                        : '/assets/css/print/production/bundle_slip3.css?v=4.0'),
                    ],

              });
              print.render(document.getElementById("printArea"));
            },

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
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
</style>
