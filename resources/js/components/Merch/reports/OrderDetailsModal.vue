<template>
  <div
    id="right_modal_item"
    tabindex="-1"
    role="dialog"
    aria-labelledby="right_modal_item"
    class="modal right fade show"
    style="display: block"
    aria-modal="true"
  >
    <div role="document" class="modal-dialog modal-lg right-modal-details">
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
              <h5 style="float:left;"
                id="modal-title-right"
                class="modal-title right-modal-title text-center">
                Order Details Report
              </h5>

            </div>
            <div class="col-md-4">
              <!-- <div class="icon-input">
                <input
                  class="form-control float-right"
                  style="width: 250px"
                  type="text"
                  v-model="searchValue"
                  @input="setSearchBoxTextToUrlParam"
                />
                <i class="fa fa-search"></i>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal-body">
          <div id="content-result" class="modal-content-result">
            <div class="panel">
              <div class="panel-body pb-5" id="panel-body-section">
                <div class="filter col-12">
                  <div class="row" v-if="searchColumnSection">
                    <div class="col-3"></div>
                    <div class="col-1 p-0">
                      <div class="form-inline search_radio_inline">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="pcd_search" class="custom-control-input" v-model="fields.search_date_type" value="pcd"/>
                            <label class="custom-control-label cursor-pointer" for="pcd_search">
                                PCD
                            </label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="ex_factory_search" class="custom-control-input" v-model="fields.search_date_type" value="order_delivery_date"/>
                            <label class="custom-control-label cursor-pointer" for="ex_factory_search">
                                Ex-factory
                            </label>
                        </div>
                      </div>
                    </div>
                    <div class="col-2">
                      <div class="form-group has-float-label select-search-group">
                          <input type="date" class="form-control" id="from_search" v-model="fields.search_from_date" placeholder=" From Date"/>
                          <label  for="from_search"> From Date </label>
                      </div>
                    </div>
                    <div class="col-2">
                      <div class="form-group has-float-label select-search-group">
                          <input type="date" class="form-control" id="to_search" v-model="fields.search_to_date" placeholder=" To Date"/>
                          <label  for="to_search"> To Date </label>
                      </div> 
                    </div>
                    <div class="col-2">
                      <div class="form-group has-float-label select-search-group">
                          <input type="month" class="form-control" id="month" v-model="fields.search_ord_month_year" placeholder=" Month-Year"/>
                          <label  for="month"> Order Month Year </label>
                      </div>  
                    </div>
                    <div class="col-2">
                      <a @click="searchFilter()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Filter Data" class="btn btn-outline-success btn-md"><i class="fa fa-search"></i></a>
                      <a @click="resetFilter()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Reset Filter" class="btn btn-outline-primary btn-md"><i class="fa fa-refresh"></i></a>
                    </div>
                  </div>
                </div>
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
                <div v-else class="row" >
                  <div class="pr-0"
                      :class="availableColumnSection === true ? 'col-md-2' : ''"
                      v-if="availableColumnSection"
                      >
                      <div class="panel" style="height: 98%">
                          <div class="panel-body">
                              <div class="form-group mb-2 report-section-fixed">
                                  <label for="" class="m-0 fwb"
                                      ><h5>Available Column</h5></label
                                  >
                                  <hr class="mt-2" />
                                  <div
                                      class="custom-control custom-checkbox custom-checkbox-color-check"
                                      v-for="column in availcolumn"
                                      :key="column.sl"
                                  >
                                      <input
                                          type="checkbox"
                                          v-model="fields.columns"
                                          :value="column"
                                          :id="column.sl"
                                          checked="checked"
                                          class="custom-control-input bg-primary sta"
                                          @change="availableColumnChange"
                                      />
                                      <label
                                          :for="column.sl"
                                          class="custom-control-label capitalize"
                                          v-html="columnName(column)"
                                      ></label>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                  <div :class="availableColumnSection === true ? 'col-md-10' : 'col-md-12'" id="printArea">
                    <div class="row mt-1">
                      <div class="col-md-4">
                        <button
                          data-html2canvas-ignore="true"
                          type="button"
                          class="btn btn-sm btn-success hidden-print mr-3"
                          @click="
                              availableColumnSection =
                                  !availableColumnSection
                          "
                          data-toggle="tooltip"
                          data-placement="top"
                          title=""
                          data-original-title="Available Column"
                          style="font-size: 14px;">
                          <i :class="!availableColumnSection ? 'las la-bars' : 'las la-times'"></i>
                        </button>
                        <button
                          data-html2canvas-ignore="true"
                          type="button"
                          class="btn btn-sm btn-primary hidden-print mr-3"
                          @click="printReport"
                          data-toggle="tooltip"
                          data-placement="top"
                          title=""
                          data-original-title="Print Report"
                          style="font-size: 14px;">
                          <i class="las la-print"></i>
                        </button>

                        <a
                          data-html2canvas-ignore="true"
                          :href="urldata+'&excel=download'"
                          target="_blank"
                          class="btn btn-sm btn-info hidden-print mr-3"
                          id="excel"
                          data-toggle="tooltip"
                          data-placement="top"
                          title=""
                          data-original-title="Excel Download"

                          ><i class="fa fa-file-excel-o"></i
                        ></a>

                        <a data-html2canvas-ignore="true"
                          :href="urldata+'&pdf=download'"
                          target="_blank"
                          class="btn btn-sm btn-danger hidden-print mr-3"
                          id="excel"
                          data-toggle="tooltip"
                          data-placement="top"
                          title=""
                          data-original-title="PDF Download"

                          ><i class="fa fa-file-pdf-o"></i
                        ></a>
                        <!-- <pdf-btn
                          data-html2canvas-ignore="true"
                          class="btn btn-primary"
                          dom="#printArea"
                          :name="'Order Details Report - '+getData.month_year+'.pdf'"
                          avoid="tr"
                          type="button"
                          target="_blank"
                          orientation="landscape" /> -->
                          <button
                          data-html2canvas-ignore="true"
                          type="button"
                          class="btn btn-sm btn-warning hidden-print mr-3 text-white"
                          @click="searchColumnSection = !searchColumnSection"
                          data-toggle="tooltip"
                          data-placement="top"
                          title=""
                          data-original-title="Filter"
                          style="font-size: 14px;">
                          <i :class="!searchColumnSection ? 'las la-search' : 'las la-times'"></i>
                        </button>
                      </div>
                      <div class="col-md-4 text-center">
                        <h5 class="font-weight-bold">Order Details Report - {{ getData.month_year }}</h5>
                        <h5 >Unit: <span class="font-weight-bold">{{ getData.unit }}</span> </h5>
                      </div>
                      <div class="col-md-4"></div>
                      <div class="col-md-12 text-center"
                        v-if="total_order_qty"
                      >
                        <b>Total Order Quantity: {{ total_order_qty }}</b>
                      </div>
                      <div class="col-md-12" v-if="getData.check_modify > 0">
                        <div style="width:30%; float:left;">
                          <table cellpadding="0" cellspacing="0" border="0" class="m-0 table custom-font-table detailTable">
                            <tr class="border">
                              <td class="py-1 table-active font-weight-bold">Total Qty </td>
                              <th class="border-right py-1 fwn"> {{ getData.total_qty }}</th> 
                              <td class="py-1 table-active font-weight-bold">Total SAH </td> 
                              <th class="border-right py-1 fwn"> {{ getData.total_sah }}</th>
                            </tr>
                            <tr class="border">
                              <td class="py-1 table-active font-weight-bold">Total Fob </td>
                              <th class="border-right py-1 fwn"> {{ getData.total_fob }}</th> 
                              <td class="py-1 table-active font-weight-bold">Total CM </td> 
                              <th class="border-right py-1 fwn"> {{ getData.total_cm }}</th>
                            </tr>
                            <tr class="border">
                              <td class="py-1 table-active font-weight-bold">Total Wash</td>
                              <th class="border-right py-1 fwn">{{ getData.total_wash }}</th>
                              <td class="py-1 table-active font-weight-bold">Priority Order Qty</td> 
                              <th class="border-right py-1 fwn"> 
                                {{ getData.priority_order_qty }}
                                ({{ (getData?.priority_percent ?? 0).toFixed(2) }}%)
                              </th>
                            </tr>
                          </table>
                          
                        </div>
                        <div style="width:69%; float:left; margin-left:1%;">
                          <table class="table table-bordered" style="border:none;">
                            <thead class="table-success thead">
                              <tr>
                                <th class="center" rowspan="2">Buyer</th>
                                <th class="center" rowspan="2">Total Order</th>
                                <th class="center" colspan="3">Order Qty</th>
                                <th class="center" colspan="3">SAH</th>
                                <th class="center" colspan="3">Fob</th>
                                <th class="center" colspan="3">CM</th>
                              </tr>
                              <tr>
                                <th class="center">Last&nbsp;Week</th>
                                <th class="center">Current</th>
                                <th class="center">Divi</th>
                                <th class="center">Last&nbsp;Week</th>
                                <th class="center">Current</th>
                                <th class="center">Divi</th>
                                <th class="center">Last&nbsp;Week</th>
                                <th class="center">Current</th>
                                <th class="center">Divi</th>
                                <th class="center">Last&nbsp;Week</th>
                                <th class="center">Current</th>
                                <th class="center">Divi</th>
                              </tr>
                            </thead>
                            <tbody>
                              <template v-for="(sum, bk) in groupResultData">
                                <tr v-if="sum.modify_status > 0">
                                  <td class="center">{{ bk }}</td>
                                  <td class="center">{{ sum.count }}</td>
                                  <td class="center">{{ sum.old_summary.order_qty }}</td>
                                  <td class="center">{{ sum.summary.order_qty }}</td>
                                  <td class="center fwb" :class="parseInt(sum.div.order_qty) < 0?'text-red':'text-success'">
                                    <a @click="onClickHistory(groupResultData[bk], 'single', 'order_qty')">{{ Math.abs(sum.div.order_qty) }}</a>
                                  </td>
                                  <td class="center">{{ sum.old_summary.sah }}</td>
                                  <td class="center">{{ sum.summary.sah }}</td>
                                  <td class="center fwb" :class="parseInt(sum.div.sah) < 0?'text-red':'text-success'">
                                    <a @click="onClickHistory(groupResultData[bk], 'single', 'sah')">{{  Math.abs(sum.div.sah) }}</a>
                                  </td>
                                  <td class="center">{{ sum.old_summary.total_fob }}</td>
                                  <td class="center">{{ sum.summary.total_fob }}</td>
                                  <td class="center fwb" :class="parseInt(sum.div.total_fob) < 0?'text-red':'text-success'">
                                    <a @click="onClickHistory(groupResultData[bk], 'single', 'total_fob')">{{  Math.abs(sum.div.total_fob) }}</a>
                                  </td>
                                  <td class="center">{{ sum.old_summary.cm }}</td>
                                  <td class="center">{{ sum.summary.cm }}</td>
                                  <td class="center fwb" :class="parseInt(sum.div.cm) < 0?'text-red':'text-success'">
                                    <a @click="onClickHistory(groupResultData[bk], 'single', 'cm')">{{  Math.abs(sum.div.cm) }}</a>
                                  </td>
                                  
                                </tr>
                                
                              </template>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="col-md-12" v-else>
                        <table class="table table-borderless">
                          <tr>
                            <!-- <td style="text-align: left;">
                              <b>Unit: </b> {{ getData.unit }}
                            </td> -->
                            <td style="text-align: left; font-size: 14px; font-weight: 600;">
                              Total Qty: {{ getData.total_qty }}
                            </td>
                            <td style="text-align: center; font-size: 14px; font-weight: 600;">
                              Total SAH: {{ getData.total_sah }}
                            </td>
                            <td style="text-align: center; font-size: 14px; font-weight: 600;">
                              Total Fob: {{ getData.total_fob }}
                            </td>
                            <td style="text-align: center; font-size: 14px; font-weight: 600;">
                              Total CM: {{ getData.total_cm }}
                            </td>
                            <td style="text-align: center; font-size: 14px; font-weight: 600;">
                              Total Wash: {{ getData.total_wash }}
                            </td>

                            <!-- <td style="text-align: right;">
                              <b>Year: </b> {{ getData.month_year }}
                            </td> -->
                          </tr>
                        </table>
                      </div>

                      <div class="col-md-12" style="width:100%;">
                         <div class="report-section-fixed table-responsive" style="width:100%; max-height: calc(100vh - 160px)">

                            <!-- <groupWiseDetails :serach_params="serach_params" :resultdata="resData" :keydata="k" ></groupWiseDetails> -->
                              <table  class="table table-bordered table-hover table-head"
                                  style=" width: 100%;border: 0 !important; margin-bottom: 0;font-size: 14px;text-align: left;" border="1" cellpadding="5">
                                  <thead>
                                      <tr class="sticky-top">
                                          <th nowrap v-for="(col, key) in columnSequence" :key="key" class="capitalize cursor-pointer text-center bg-primary text-white" :class="col.name === 'pcd_date' || col.name === 'ex_factory_date'?'width_date':''">
                                              <span v-if="col.name === 'pcd_date' || col.name === 'ex_factory_date' || col.name === 'order_qty'" v-html="columnName(col)" @click="sortBy(col.name)"></span>
                                              <span v-else v-html="columnName(col)"></span>
                                              <span v-if="col.name === 'pcd_date' || col.name === 'ex_factory_date' || col.name === 'order_qty'" class="dataTables_filter" @click="sortBy(col.name)">
                                                  <i :class="sort.field === col.name && sort.desc ? 'las la-sort-amount-down' : 'las la-sort-amount-up'"
                                                  ></i>
                                              </span>
                                          </th>
                                      </tr>
                                  </thead>
                                  <tbody v-for="(resultda, keydata) in groupResultData">
                                      <tr class="keeptogether">
                                        <td colspan="16"><h4>{{ keydata }}</h4></td>
                                      </tr>
                                      <!-- <tr v-for="(d, key) in resultda.data" :key="key" :class="d.order_qty != d.po_qty?'highlight':''">
                                          <td v-for="(col, key2) in columnSequence" :key="key2">

                                                <p v-if="col.name === 'order_no'" @click="showOrderCosting(d)" style="cursor:pointer;" class="text-primary">
                                                      {{ d[col.name] }}
                                                </p>
                                                
                                                <p v-else-if="col.name === 'po_qty'" @click="showOrderPoReportModal(d)" style="cursor:pointer;" :class="d.order_qty != d.po_qty?'text-red':'text-primary'">
                                                  {{ d[col.name] }}
                                                </p>
                                                <p v-else-if="col.name === 'lead_time'" style="cursor:pointer;" :class="d.lead_day < 20 || d.lead_day > 50?'text-red':''">
                                                  {{ d[col.name] }}
                                                </p>
                                                <p v-else-if="col.name === 'wash_type'" @click="washTypeData(d)" style="cursor:pointer;" class="text-success">
                                                  {{ d[col.name] }}
                                                </p>
                                                <p v-else>
                                                    {{ d[col.name] }}
                                                </p>

                                          </td>
                                      </tr> -->
                                      <template v-for="(ymData, ymK) in resultda.monthWiseData">
                                        <tr class="keeptogether table-space-gray">
                                          <td v-for="(col, key3) in columnSequence" :key="key3">
                                            <p v-if="col.name === 'order_no'" style="cursor:pointer;" class="fwb nowrap">
                                                {{ ymK }}
                                            </p>
                                            <p v-else-if="col.name === 'priority_label'" style="cursor:pointer;" class="fwb nowrap">
                                                {{
                                                  (ymData?.summary?.priority_order_qty ?? 0)
                                                }}
                                                ({{ (ymData?.summary?.priority_percent ?? 0).toFixed(2) }}%)
                                            </p>
                                            <p v-else class="fwb">
                                                {{ ymData.summary[col.name] }}
                                            </p>

                                          </td>
                                        </tr>
                                        <tr v-for="(d, key) in ymData.data" :key="key" :class="d.priority_label !== 'Regular'
                                            ? ''
                                            : ((d.order_qty != d.po_qty) ? 'highlight' : '')">
                                          <td nowrap v-for="(col, key2) in columnSequence" :key="key2" :class="col.name === 'order_no' && d.priority_label !== 'Regular' ? 'bg-gray' : ''">

                                                <p v-if="col.name === 'order_no'" @click="showOrderCosting(d)" style="cursor:pointer;" class="text-primary nowrap" :class="d.priority_label !== 'Regular' ? 'text-white' : ''">
                                                      {{ d[col.name] }}
                                                </p>
                                                <p v-else-if="col.name === 'style' && d.priority_label !== 'Regular'" class="text-underline">
                                                  {{ d[col.name] }}
                                                </p>
                                                <p v-else-if="col.name === 'po_qty'" @click="showOrderPoReportModal(d)" style="cursor:pointer;" :class="d.order_qty != d.po_qty?'text-red':'text-primary'">
                                                  {{ d[col.name] }}
                                                </p>
                                                <p v-else-if="col.name === 'lead_time'" style="cursor:pointer;" :class="d.lead_day < 20 || d.lead_day > 50?'text-red':''">
                                                  {{ d[col.name] }}
                                                </p>
                                                <p v-else-if="col.name === 'wash_type'" @click="washTypeData(d)" style="cursor:pointer;" class="text-success">
                                                  {{ d[col.name] }}
                                                </p>
                                                <p v-else>
                                                    {{ d[col.name] }}
                                                </p>

                                          </td>
                                        </tr>
                                      </template>
                                      <tr>
                                        <td v-for="(col, key3) in columnSequence" :key="key3">
                                          <p v-if="col.name === 'order_no'" style="cursor:pointer;" class="fwb">
                                              Total:
                                          </p>
                                          <p v-else-if="col.name === 'priority_label'" style="cursor:pointer;" class="fwb nowrap">
                                                {{
                                                  (resultda?.summary?.priority_order_qty ?? 0)
                                                }}
                                                ({{ (resultda?.summary?.priority_percent ?? 0).toFixed(2) }}%)
                                            </p>
                                          <p v-else class="fwb">
                                              {{ resultda.summary[col.name] }}
                                          </p>

                                        </td>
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
    </div>
    <div id="splTrack-modal" v-if="washTypeModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg" style="width: 500px;
                margin: 50px auto;
                left: 0;">
                <div class="modal-content" style="height: auto !important;">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ washTypeModalTitle }}</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px;">
                            <div class="container">
                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr v-for="(wash,i) in washType" :key="i" style="cursor:pointer;">
                                            <td>{{ wash.name }}</td>
                                            <td>
                                                <ol style="margin: 0;padding: 0 15px;">
                                                    <li v-for="(w,k) in wash.types" :key="k">{{ w }}</li>
                                                </ol>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                             <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="washTypeModal = false">Close</button>
                        </div>
                    </form>
                </div>
            </div>
    </div>

    <!-- details view modal -->
    <div class="modal fade apps-modal" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="appsbomModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content"
                style="height:auto; width: 70%; left: 10%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                <div class="content-area pt-4 pl-4 pb-0">
                    <h4 class="font-weight-bold text-left">
                        Details - 
                        <strong v-if="viewInfo.category == 'total_fob'"> Total FOB</strong>
                        <strong v-else-if="viewInfo.category == 'order_qty'"> Order Quantity</strong>
                        <strong v-else>{{ viewInfo.category }}</strong>
                    </h4>
                </div>
                <div class="modal-body-content" id="printId">
                    <div class="row1">
                        <div class="col pt-0">
                            <div v-if="viewInfo.loader">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                            <div v-else class="panel panel-info">
                                <div class="panel-body p-0 table-responsive" style="height:400px;overflow:auto">
                                    <table class="table table-striped table-bordered">
                                      <thead class="table-dark">
                                         <tr>
                                            <th class="sticky-head-no-bg" scope="col">Buyer</th>
                                            <th class="sticky-head-no-bg" scope="col">Order No</th>
                                            <th class="sticky-head-no-bg" scope="col">Current</th>
                                            <th class="sticky-head-no-bg" scope="col">Last&nbsp;Week</th>
                                            <th class="sticky-head-no-bg" scope="col">Divi&nbsp;</th>
                                            <th class="sticky-head-no-bg" scope="col">Updated&nbsp;By</th>
                                            <th class="sticky-head-no-bg" scope="col">Updated&nbsp;At</th>
                                         </tr>
                                      </thead>
                                      <tbody>
                                        <template v-for="(lists,key) in viewInfo.data" v-if="lists.modify_status == 1">
                                            <!-- <tr class="sticky-top" style="top:45px;height: 35px; z-index: 0;">
                                                <th scope="col" colspan="6" style="background-color: #c6e0f5; padding:5px;">
                                                  {{ key }} &nbsp; &nbsp;
                                                </th>
                                                
                                            </tr> -->
                                            <tr v-for="(d,j) in lists.data" v-if="d.modify_flag == 1">
                                                <template v-if="viewInfo.category == 'sah'">
                                                  <td>{{ d.buyer }}</td>
                                                  <td>{{ d.order_no }}</td>
                                                  <td>{{ d.sah }}</td>
                                                  <td>{{ d.old_sah }}</td>
                                                  <td>
                                                    <a :class="(d.sah - d.old_sah) < 0?'text-red':'text-green'">{{ Math.abs(d.sah - d.old_sah) }}</a>
                                                  </td>
                                                </template>
                                                <template v-else-if="viewInfo.category == 'total_fob'">
                                                  <td>{{ d.buyer }}</td>
                                                  <td>{{ d.order_no }}</td>
                                                  <td>{{ Math.round(d.t_order_fob) }}</td>
                                                  <td>{{ Math.round(d.t_old_order_fob) }}</td>
                                                  <td>
                                                    <a :class="(d.t_order_fob - d.t_old_order_fob) < 0?'text-red':'text-green'">{{ Math.abs(Math.round(d.t_order_fob - d.t_old_order_fob)) }}</a>
                                                  </td>
                                                </template>
                                                <template v-else-if="viewInfo.category == 'cm'">
                                                  <td>{{ d.buyer }}</td>
                                                  <td>{{ d.order_no }}</td>
                                                  <td>{{ Math.round(d.t_order_cm) }}</td>
                                                  <td>{{ Math.round(d.t_old_order_cm) }}</td>
                                                  <td>
                                                    <a :class="(d.t_order_cm - d.t_old_order_cm) < 0?'text-red':'text-green'">{{ Math.abs(Math.round(d.t_order_cm - d.t_old_order_cm)) }}</a>
                                                  </td>
                                                </template>
                                                <template v-else>
                                                  <td>{{ d.buyer }}</td>
                                                  <td>{{ d.order_no }}</td>
                                                  <td>{{ d.order_qty }}</td>
                                                  <td>{{ d.order_old_qty }}</td>
                                                  <td>
                                                    <a :class="(d.order_qty - d.order_old_qty) < 0?'text-red':'text-green'">{{ Math.abs(d.order_qty - d.order_old_qty) }}</a>
                                                  </td>
                                                </template>
                                                <td>{{ d.modify_user }}</td>
                                                <td>{{ d.modify_at }}</td>
                                            </tr>
                                        </template>
                                        <tr>
                                          <td colspan="4" class="text-center"><h5>Total Divi</h5> </td>
                                          <td colspan="3">
                                            <h5 :class="(viewInfo.data[0].div[viewInfo.category] < 0)?'text-red':'text-success'" >{{ Math.abs(viewInfo.data[0].div[viewInfo.category]) }}</h5>
                                          </td>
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

    <OrderPODetailsModal v-if="orderPoListModal" :order_data="order_data" @hideModal="orderPoListModal = false" />
    <OrderCostingViewModal v-if="orderCostingModal" :order_data="order_data" @hideModal="orderCostingModal = false" />

  </div>
</template>

<script>
import moment from "moment";
import OrderPODetailsModal from "./OrderPODetailsModal";
import OrderCostingViewModal from "../order_costing/View";
import groupWiseDetails from "./GroupWiseDetails";
// import PdfBtn from "./../../Common/PdfBtn";
export default {
  name: "OrderDetailsModal",
  components: {
    OrderPODetailsModal,
    groupWiseDetails,
    OrderCostingViewModal,
    // PdfBtn
  },
  props: ["serach_params"],
  data() {
    return {
      base_url: window.location.origin,
      loader: true,
      availableColumnSection: false,
      searchColumnSection: false,
      washTypeModal: false,
      washTypeModalTitle: false,
      orderPoListModal: false,
      orderCostingModal: false,
      resultData: [],
      groupResultData: [],
      getData: [],
      sort: {
        field: "",
        format: "text",
        desc: false,
      },
      searchValue: "",
      fields: {
        buyer: [],
        unit: "",
        month_year: "",
        excel: "",
        from_month: '',
        to_month: '',
        search_ord_month_year: '',
        search_date_type: 'pcd',
        search_from_date: '',
        search_to_date: '',
        columns: []
      },
      urldata: "",
      order_data:{},
      total_order_qty:0,
      total_cm:0,
      total_wash:0,
      total_fob:0,
      total_sah:0,
      viewInfo:{
          loader:true,
          info:[],
          category:'order_qty'
      },
      availcolumn:[{ sl: 1, name: "unit" },
            { sl: 2, name: "order_no" },
            { sl: 3, name: "file_no" },
            // { sl: 4, name: "month" },
            // { sl: 5, name: "year" },
            // { sl: 6, name: "buyer" },
            { sl: 5, name: "brand" },
            { sl: 6, name: "product" },
            { sl: 7, name: "garment" },
            { sl: 8, name: "style" },
            { sl: 9, name: "season" },
            { sl: 10, name: "order_qty" },
            { sl: 12, name: "ex_factory_date" },
            { sl: 13, name: "month_year" },
            { sl: 14, name: "po_qty" },
            { sl: 15, name: "smv" },
            { sl: 16, name: "sah" },
            { sl: 17, name: "cm" },
            { sl: 18, name: "cm_smv" },
            { sl: 19, name: "total_fob" },
            { sl: 20, name: "wash_cm" },
            { sl: 21, name: "wash_type" },
            { sl: 22, name: "lead_time" },
            { sl: 23, name: "pcd_date" }]
    };
  },
  computed: {
    columnSequence() {
        $(".app-loader").hide();
        return _.orderBy(this.fields.columns, "sl", "asc");
    },
    sortedData: function () {
      let self = this;
      let field = self.sort.field;
      $(".app-loader").hide();
      this.$nextTick(() => {
        $('[data-toggle="tooltip"]').tooltip();
      });
      try {
        let resultArray = $.map(self.resultData, function (value, index) {
          return [value];
        });
        if (this.searchValue != "" && this.searchValue) {
          // console.log(this.searchValue);
          resultArray = resultArray.filter((item) => {
            return (
              item.order_no
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.brand
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
                item.buyer
                  ?.toLowerCase()
                  .includes(
                      this.searchValue.toLowerCase().trim()) ||
              item.style
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim())
            );
          });
        }
        $(".app-loader").hide();
        let total_order_qty = 0;
        let total_cm = 0;
        let total_wash = 0;
        let total_sah = 0;
        let total_fob = 0;
        Object.values(resultArray).forEach((item) => {
            total_order_qty += item.order_qty ? parseFloat(item.order_qty) : 0;
            total_cm += item.cm ? parseFloat(item.cm * item.order_qty) : 0;
            total_wash += item.wash ? parseFloat(item.wash * item.order_qty) : 0;
            total_sah += item.sah ? parseFloat(item.sah) : 0;
            total_fob += item.total_fob ? parseFloat(item.total_fob) : 0;
        });
        this.total_order_qty = total_order_qty;
        this.total_cm = total_cm;
        this.total_wash = total_wash;
        this.total_sah = total_sah;
        this.total_fob = total_fob;
        return resultArray.sort((a, b) => {
          let modifier = 1;
          if (self.sort.desc) modifier = -1;
          if (self.sort.format === "digit") {
            if (self.sort.desc) {
              return a[field] - b[field];
            } else {
              return b[field] - a[field];
            }
          } else {
            if (a[field] < b[field]) return -1 * modifier;
            if (a[field] > b[field]) return 1 * modifier;
            return 0;
          }
        });
      } catch (error) {
        console.log(error);
      }
    },
  },
  methods: {
    sortBy: function (field) {

      // $(".app-loader").show();
      if ([
            "year",
            "order_qty",
            "cm",
            "total_fob",
            "po_quantity",
            "total_po",
          ].includes(field)
      ) {
          this.sort.format = "digit";
      } else {
          this.sort.format = "text";
      }
      
      if (field == this.sort.field) {
          this.sort.desc = !this.sort.desc;
      } else {
          this.sort.field = field;
          this.sort.desc = true;
      }
      this.fields.sortable = this.sort;
      this.report_preview()
    },
    columnName(text) {
      if(text.name === 'cm_smv'){
        return 'CM/SMV';
      }else if(text.name === 'pcd_date'){
        return 'PCD';
      }else if(text.name === 'ex_factory_date'){
        return 'Ex factory';
      }else if(text.name === 'wash_cm'){
        return 'Wash CM';
      }else if(text.name === 'wash_type'){
        return 'Wash Type';
      }else if(text.name === 'month_year'){
        return 'mon_yr';
      }else if(text.name === 'order_qty'){
        return 'QTY';
      }else if(text.name === 'lead_time'){
        return 'Lead Time';
      }else if(text.name === 'po_qty'){
        return 'PO QTY';
      }else if(text.name === 'total_fob'){
        return 'Total FOB';
      }else{
        return text.name.replace(/(?:_)/g, " ");
      }
    },
    report_preview() {
      let self = this;
      self.loader = true;
      axios
        .get("builder/capacity_utilization_order_details_report_data", {
          params: self.fields,
        })
        .then((response) => {
          self.resultData = [];
          if (response.data.type === "success") {
            setTimeout(function () {
              self.getData = response.data;
              self.resultData = response.data.report;
              self.groupResultData = response.data.group_report;
              // console.log(self.groupResultData);
              self.loader = false;
              // self.dataCount = self.dataLimit;
              self.availableColumnChange();
              // console.log(response.data.input)
              // this.fields.columns = response.data.input.columns;
              $(".app-loader").hide();
            }, 1000);
          } else {
            $.notify(response.data.message, response.data.type);
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    availableColumnChange() {
        $(".app-loader").show();
        let self = this;
        var query = $.param(self.fields);
        self.urldata =
            "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
            query +
            "&global_search=" +
            encodeURIComponent(this.searchValue);
    },
    download_excel() {
      this.fields.excel = "download";
      // this.report_preview();
      let self = this;
      var query = $.param(self.fields);
      self.urldata =
        "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
        query;
    },
    printReport() {
      var base_url = window.location.origin;
      // console.log(base_url + "/assets/css/your.css");
      var print = new SimplePrint({
        styles: [
          base_url + "/assets/css/bootstrap-5-2-0.css",
          base_url + "/assets/css/print/merch/order-details-report.css",
        ],
      });
      print.render(document.getElementById("printArea"));
    },
    setSearchBoxTextToUrlParam() {
      // this.fields.excel = "download";
      // this.report_preview();
      let self = this;
      var query = $.param(self.fields);
      self.urldata =
        "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
        query +
        "&global_search=" +
        encodeURIComponent(this.searchValue);
    },
    washTypeData(wash)
        {
            if(wash.wash_type_data.length)
            {
                this.washTypeModalTitle = `${wash.style}, ${wash.order_no} Wash Type`;
                this.washType = [];
                this.washType = wash.wash_type_data;
                this.washTypeModal = true;
            }
        },
    showOrderPoReportModal(order){
        this.order_data = order;
        this.orderPoListModal = true;

    },
    showOrderCosting(order){
        this.order_data = order;
        this.order_data.unit = this.serach_params.unit;
        this.orderCostingModal = true;

    },
    resetFilter(){
      this.fields.search_from_date = '';
      this.fields.search_to_date = '';
      this.fields.search_ord_month_year = '';
      this.report_preview()
    },
    searchFilter(){
      this.report_preview()
    },
    onClickHistory(data, opr, category){
      // console.log(data, opr)
      let self = this;
      self.viewInfo.loader = true;
      self.viewInfo.category = category;
      $("#viewModal").modal('show');
      self.viewInfo.data = null;
      if(opr == 'single'){
        self.viewInfo.data = [data];
      }else{
        self.viewInfo.data = data;
      }
      self.viewInfo.loader = false;
      
    },
  },
  created() {
    this.fields.buyer = this.serach_params.buyer;
    this.fields.unit = this.serach_params.unit;
    this.fields.month_year = this.serach_params.month_year;
    this.fields.from_month = this.serach_params.from_month;
    this.fields.to_month = this.serach_params.to_month;
    this.fields.unit_category = this.serach_params.unit_category;

    if(typeof this.fields.month_year !== 'undefined' && this.fields.month_year !== null){
      this.fields.columns = [
      { sl: 2, name: "order_no" },
      { sl: 8, name: "style" },
      { sl: 10, name: "priority_label" },
      { sl: 11, name: "order_qty" },
      { sl: 12, name: "ex_factory_date" },
      { sl: 14, name: "po_qty" },
      { sl: 15, name: "smv" },
      { sl: 16, name: "sah" },
      { sl: 17, name: "cm" },
      { sl: 18, name: "cm_smv" },
      { sl: 19, name: "total_fob" },
      { sl: 20, name: "wash_cm" },
      { sl: 21, name: "wash_type" },
      { sl: 22, name: "lead_time" },
      { sl: 23, name: "pcd_date" }];
    }else{
      this.fields.columns = [{ sl: 1, name: "unit" },
      { sl: 2, name: "order_no" },
      { sl: 8, name: "style" },
      { sl: 10, name: "order_qty" },
      { sl: 12, name: "ex_factory_date" },
      { sl: 13, name: "month_year" },
      { sl: 14, name: "po_qty" },
      { sl: 15, name: "smv" },
      { sl: 16, name: "sah" },
      { sl: 17, name: "cm" },
      { sl: 18, name: "cm_smv" },
      { sl: 19, name: "total_fob" },
      { sl: 20, name: "wash_cm" },
      { sl: 21, name: "wash_type" },
      { sl: 22, name: "lead_time" },
      { sl: 23, name: "pcd_date" }];
    }
    
    // this.fields.columns = this.availcolumn;
    this.report_preview();
    // this.fields.excel = "download";
    this.urldata =
      "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
      $.param(this.fields);
  },
};
</script>

<style scoped>
.thead tr th{
  padding: 5px;
}
.right-modal-details{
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
.table-space-gray, .table-space-gray > th, .table-space-gray > td {
    background-color: #00000013;
    color: #000;
}
</style>
