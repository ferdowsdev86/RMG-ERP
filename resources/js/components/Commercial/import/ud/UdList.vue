<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addUd"><i class="las la-plus-circle"></i> Add New Ud</button>
                    <button class="btn btn-success btn-sm" @click="addFoc"><i class="las la-plus-circle"></i> Add New Foc</button>
                </div>
                <v-app>
                    <v-main>
                        <v-row>
                            <v-col>
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Ud List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            class="search-modify"
                                            v-model="search"
                                            append-icon="mdi-magnify"
                                            label="Search"
                                            single-line
                                            hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body">
                                    <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :items-per-page="5"
                                        :search="search"
                                        class="elevation-2"
                                    >
                                        <template
                                            v-slot:header.file.file_no="{
                                                header,
                                            }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterFileNo
                                                                    ? '#089bab'
                                                                    : ''
                                                            "
                                                        >
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div
                                                    style="
                                                        background-color: white;
                                                        width: 280px;
                                                    "
                                                >
                                                    <v-text-field
                                                        v-model="
                                                            filterFileNo
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterFileNo =
                                                                ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>



                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>

                                        <template
                                            v-slot:item.actions="{ item }"
                                        >

                                            <a v-if="item.ud_type == 'PI'"
                                                :href="
                                                    '/commercial/import/ud/amendment/amendment_view/' +
                                                    item.id
                                                "
                                                type="button"
                                                class="btn btn-xs btn-warning text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud View"
                                                ><i
                                                    class="ace-icon fa fa-eye bigger-120"
                                                ></i
                                            ></a>
                                            <a v-if="item.ud_type == 'FOC'"
                                                :href="
                                                    '/commercial/import/ud/amendment/foc_view/' +
                                                    item.id
                                                "
                                                type="button"
                                                class="btn btn-xs btn-warning text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Foc View"
                                                ><i
                                                    class="ace-icon fa fa-eye bigger-120"
                                                ></i
                                            ></a>
                                        
                                            <a v-if="item.ud_type == 'PI'"
                                                
                                                @click="amendUd(item.id)"
                                                type="button"
                                                class="btn btn-xs btn-primary text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud Amend"
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a>
                                            
                                        </template>
                                        
                                    </v-data-table>
                                </div>
                            </v-col>
                        </v-row>
                    </v-main>
                </v-app>
            </div>
        </div>
        <!--Add Ud Modal Start -->
    <div
      class="modal right fade"
      id="addUdInfoModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="right_modal_lg-group"
    >
      <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <a
              class="view prev_btn"
              data-toggle="tooltip"
              data-dismiss="modal"
              data-placement="top"
              title=""
              data-original-title="Back to Report"
            >
              <i class="las la-chevron-left"></i>
            </a>
            <h5
              class="modal-title right-modal-title text-center"
              id="modal-title-right-group"
            >UD Entry</h5>
            <div class="form-group has-float-label select-search-group">
              <!-- search code will be added here-->
            </div>

            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div
              class="modal-content-result content-result"
              id="body_result_section"
            >
              <div class="panel">
                <div class="panel-body">
                  <div class="row">
                    <div class="col-3">
                      <div class="form-group has-required has-float-label">
                        <input
                          type="text"
                          id="ud_no"
                          placeholder="Enter UD No"
                          class="form-control"
                          v-model="fields.ud_no"
                          autocomplete="off"
                          required
                        />
                        <label for="ud_no"> UD NO </label>
                      </div>

                      <div class="form-group has-required has-float-label">
                        <input
                          type="date"
                          id="ud_date"
                          placeholder="Enter UD Date"
                          class="form-control"
                          v-model="fields.ud_date"
                          autocomplete="off"
                          required
                        />
                        <label for="ud_date"> UD Date </label>
                      </div>
                    </div>
                    <div class="col-3">
                      <div class="form-group has-float-label">
                        <input
                          type="text"
                          id="ud_remarks"
                          placeholder="Enter Remarks"
                          class="form-control"
                          v-model="fields.remarks"
                          autocomplete="off"
                          required
                        />
                        <label for="ud_remarks"> Remarks </label>
                      </div>
                      <div class="form-group has-float-label">
                        <input
                          type="text"
                          id="ud_gmt_qty"
                          
                          class="form-control"
                          v-model="fields.garment_qty"
                          autocomplete="off"
                          readonly
                        />
                        <label for="ud_gmt_qty"> Garment Qty </label>
                      </div>
                    </div>
                    <div class="col-3">
                      <div class="form-group has-float-label">
                        <v-select
                          v-model="file_id"
                          :options="files"
                          label="file_no"
                          :reduce="(file_no) => file_no.id"
                          placeholder="Select File No"
                          @input="slectFileNo"
                        
                        >
                          
                        </v-select>
                        <label for="file_no"> File</label>
                      </div>
                      <div class="form-group has-float-label">
                        <v-select
                          v-model="fields.lc"
                          :options="btbMaster"
                          label="lc_number"
                          :reduce="(lc_number) => lc_number.id"
                          placeholder="Select Lc No"
                          @input="slectLcNo"
                          multiple
                        >
                          
                        </v-select>
                        <label for="lc"> Lc No </label>
                      </div>
                      
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <button
                          type="button"
                          class="btn btn-outline-success btn-md"
                          @click="searchItem()"
                          style="width: 100%; border-radius: 5px"
                        >
                          <i class="fa fa-refresh"></i> Search
                        </button>
                      </div>
                      <div class="form-group">
                        <!-- <button type="button" class="btn btn-primary btn-sm" id="add_order_button" data-toggle="modal" data-target="#right_modal_lg-group" style="width:100%;border-radius: 5px;">Add Order</button> -->
                        <button
                          type="button"
                          class="btn btn-primary btn-sm"
                          @click="saveUd()"
                          style="width: 100%; border-radius: 5px"
                        >
                          Save
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.end panel body -->
            </div>

    <div class="panel">
      <div class="panel-heading">
        <h6>Pi Info</h6>
      </div>

      <div class="panel-body">
        <div class="row">
          <div class="col">
            <table
              class="table custom-font-table detailTable table-bordered"
              width="50%"
              cellpadding="0"
              cellspacing="0"
              border="0"
            >
              <thead>
                <tr>
                  <th style="vertical-align: middle" width="10%">PI No</th>
                    <th style="vertical-align: middle" width="10%">Category</th>
                    <th style="vertical-align: middle" width="10%">Item</th>
                    <th style="vertical-align: middle" width="10%">Supplier</th>
                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                    <th style="vertical-align: middle" width="10%">UOM</th>
                    <th style="vertical-align: middle" width="10%">Garment Qty</th>
                    <th style="vertical-align: middle" width="10%">Pi Qty</th>
                    <th style="vertical-align: middle" width="10%">Consumption</th>
                    <th style="vertical-align: middle" width="10%">Unit Price</th>
                    <th style="vertical-align: middle" width="10%">PI Value</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, k) in fields.items" v-bind:key="k">
                  <td>{{item.pi_no}}</td>
                  <td>
                    {{ item.mcat_name }}
                  </td>
                  <td>{{ item.item_name }}</td>
                  <td>{{ item.sup_name }}</td>
                  <td>{{item.order_delivery_date}}</td>
                  <td>{{item.measurement_name}}</td>
                  
                  <td> 
                    <input
                      type="text"
                      v-model="item.req_garment_qty"
                      class="form-control"
                      autocomplete="off"
                      required
                     @input="uniqueItemsOnChange()"
                    />
                  </td> 
                  <td>{{ item.total_pi_qty }}</td>
                  <td> 
                    <input
                      type="text"
                      v-model="item.consumption"
                      class="form-control"
                      
                      autocomplete="off"
                      required
                    />
                  </td>                  
                  <td>{{ item.pi_unit_price }}</td>
                  <td>{{ item.total_pi_value }}</td>
                </tr>
              </tbody>
              <tfoot>
                    <th colspan="7"><b>Total :</b></th>
                    <th>
                        {{ calculateTotalQty(fields.items) }}
                    </th>
                    <th colspan="3">
                                        
                    </th>
                </tfoot>
            </table>
          </div>
        </div>
      </div>
      <!-- /.end panel body -->
    </div>
            </div>
          </div>
          <div class="modal-footer">
            
              
              <a
                class="prev_btn btn btn-outline-danger btn-sm"
                data-toggle="tooltip"
                data-dismiss="modal"
                ><i class="las la-times"></i> Cancel
              </a>
            
          </div>
        </div>
      </div>
    </div>
    <!--Add Ud Modal End -->
    
    <!--Add Ud Amend Modal Start -->
    <div
      class="modal right fade"
      id="amendUdInfoModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="right_modal_lg-group"
    >
      <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <a
              class="view prev_btn"
              data-toggle="tooltip"
              data-dismiss="modal"
              data-placement="top"
              title=""
              data-original-title="Back to Report"
            >
              <i class="las la-chevron-left"></i>
            </a>
            <h5
              class="modal-title right-modal-title text-center"
              id="modal-title-right-group"
            >UD Amend</h5>
            <div class="form-group has-float-label select-search-group">
              <!-- search code will be added here-->
            </div>

            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div
              class="modal-content-result content-result"
              id="body_result_section"
            >
              <div class="panel">
                <div class="panel-body">
                    <div class="row">
                    <div class="col-3">
                        <div class="form-group has-required has-float-label">
                        <input
                            type="text"
                            id="ud_no"
                            placeholder="Enter UD No"
                            class="form-control"
                            v-model="fieldsAmend.ud.ud_no"
                            autocomplete="off"
                            required
                            readonly
                        />
                        <label for="ud_no"> UD NO </label>
                        </div>

                        <div class="form-group has-required has-float-label">
                        <input
                            type="date"
                            id="ud_date"
                            placeholder="Enter UD Date"
                            class="form-control"
                            v-model="fieldsAmend.ud.ud_date"
                            autocomplete="off"
                            required
                            readonly
                        />
                        <label for="ud_date"> UD Date </label>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group has-float-label">
                        <input
                            type="text"
                            id="ud_remarks"
                            placeholder="Enter Remarks"
                            class="form-control"
                            v-model="fieldsAmend.ud.remarks"
                            autocomplete="off"
                            readonly
                        />
                        <label for="ud_remarks"> Remarks </label>
                        </div>
                        <div class="form-group has-float-label">
                        <input
                            type="text"
                            id="ud_gmt_qty"
                            
                            class="form-control"
                            v-model="fieldsAmend.ud.garment_qty"
                            autocomplete="off"
                            readonly
                        />
                        <label for="ud_gmt_qty"> Garment Qty </label>
                        </div>
                    </div>
                    <div class="col-3">
                      <div class="form-group has-float-label">
                        <input
                          type="text"
                          id="ud_file_no"
                          class="form-control"
                          v-model="fieldsAmend.file_no"
                          autocomplete="off"
                          readonly
                        />
                        <label for="ud_file_no"> File No </label>
                      </div>
                        <div class="form-group has-float-label">
                          <v-select
                            v-model="fieldsAmend.lc"
                            :options="btbMaster"
                            label="lc_number"
                            :reduce="(lc_number) => lc_number.id"
                            placeholder="Select Lc No"
                            @input="slectLcNoAmend"
                            multiple
                          >
                            
                          </v-select>
                          <label for="lc"> Lc No </label>
                        </div>
            
                    </div>
                    <div class="col-md-3">
                        <div class="row">
                        <div class="col-8" style="padding-bottom: 0px !important">
                            <div class="form-group" style="margin-bottom: 0px !important">
                            <button
                                type="button"
                                class="btn btn-outline-success btn-md"
                                @click="searchItem()"
                                style="width: 100%; border-radius: 5px"
                            >
                                <i class="fa fa-refresh"></i> Search
                            </button>
                            </div>
                        </div>
                        <div
                            class="col-4"
                            style="
                            padding-bottom: 0px !important;
                            margin-top: 7px !important;
                            "
                        >
                            <div
                            class="
                                custom-control custom-checkbox custom-control-inline
                                move-checkbox
                            "
                            >
                            <input
                                type="checkbox"
                                class="custom-control-input"
                                :id="'amend_checkBox'"
                                v-model="fieldsAmend.isAmend"
                            />
                            <label
                                class="custom-control-label"
                                style="padding-left: 15px"
                                :for="'amend_checkBox'"
                                >Amendment</label
                            >
                            </div>
                        </div>
                        </div>
                        <div class="row">
                        <div class="col">
                            <div class="form-group">
                            <button
                                type="button"
                                class="btn btn-primary btn-sm"
                                @click="saveAmend()"
                                style="width: 100%; border-radius: 5px"
                            >
                                Save
                            </button>
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                <!-- /.end panel body -->
                </div>

                <div class="panel">
                <div class="panel-heading">
                    <h6>Pi Info</h6>
                </div>

                <div class="panel-body">
                    <div class="row">
                    <div class="col">
                        <table
                        class="table custom-font-table detailTable table-bordered"
                        width="50%"
                        cellpadding="0"
                        cellspacing="0"
                        border="0"
                        >
                        <thead>
                            <tr>
                            <th style="vertical-align: middle" width="10%">PI No</th>
                                <th style="vertical-align: middle" width="10%">Category</th>
                                <th style="vertical-align: middle" width="10%">Item</th>
                                <th style="vertical-align: middle" width="10%">Supplier</th>
                                <th style="vertical-align: middle" width="10%">Delivery Date</th>
                                <th style="vertical-align: middle" width="10%">UOM</th>
                                <th style="vertical-align: middle" width="10%">Garment Qty</th>
                                <th style="vertical-align: middle" width="10%">Pi Qty</th>
                                <th style="vertical-align: middle" width="10%">Consumption</th>
                                <th style="vertical-align: middle" width="10%">Unit Price</th>
                                <th style="vertical-align: middle" width="10%">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, k) in fields.items" v-bind:key="k">
                            <td>{{item.pi_no}}</td>
                            <td>
                                {{ item.mcat_name }}
                            </td>
                            <td>{{ item.item_name }}</td>
                            <td>{{ item.sup_name }}</td>
                            <td>{{item.order_delivery_date}}</td>
                            <td>{{item.measurement_name}}</td>
                            <td> 
                              <input
                                type="text"
                                v-model="item.req_garment_qty"
                                class="form-control"
                                autocomplete="off"
                                required
                              @input="uniqueItemsOnChange()"
                              />
                            </td> 
                            <td>{{ item.total_pi_qty }}</td>
                            <td> 
                              <input
                                type="text"
                                v-model="item.consumption"
                                class="form-control"
                                
                                autocomplete="off"
                                required
                              />
                            </td>                   
                            <td>{{ item.pi_unit_price }}</td>
                            <td>{{ item.total_pi_value }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <th colspan="7"><b>Total :</b></th>
                            <th>
                            {{ calculateTotalQty(fields.items) }}
                            </th>
                            <th colspan="3">
                                        
                            </th>
                        </tfoot>
                        </table>
                    </div>
                    </div>

                    <br/>
                    <div class="row">
                    <div class="col form-horizontal">
                        <div class="p-3">
                        <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                            <li v-for="(item, k) in amendMentData.amend" class="nav-item">
                            <a
                                data-toggle="tab"
                                class="amend-active-tav nav-link"
                                role="tab"
                                @click="setAmendId(item)"
                                aria-controls="home"
                                aria-selected="true"
                                :href="'#tab_' + item.amend_no"
                                :class="[item.amend_no == 0 ? 'active' : '']"
                            >
                                <i class="green ace-icon fa fa-list bigger-120"></i>
                                Amend No:
                                <span style="font-weight: 600">{{ item.amend_no }}</span>
                            </a>
                            </li>
                        </ul>
                        <hr />
                        <div class="tabbable">
                            <div class="tab-content no-border">
                            <div
                                v-for="(pi, key) in amendMentData.amendData"
                                :id="'tab_' + pi.amend_no"
                                class="tab-pane"
                                :class="[pi.amend_no == 0 ? ' in active' : '']"
                            >
                                <div class="col-sm-12 table-responsive p-0">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th width="10%">PI</th>
                                        <th width="10%">Category</th>
                                        <th width="10%">Item</th>
                                        <th width="10%">Supplier</th>
                                        <th width="10%">Delivery Date</th>
                                        <th width="10%">UOM</th>
                                        <th width="10%">Garment Qty</th>
                                        <th width="10%">PI Qty</th>
                                        <th width="10%">Consumption</th>
                                        <th width="10%">Unit Price</th>
                                        <th width="10%">Value</th>
                                        
                                        
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr
                                        v-for="(detailsData, detailsKey) in pi.details"
                                        class="edit_rows"
                                    >
                                        <td width="10%">{{ detailsData.pi_no }}</td>
                                        <td width="10%">{{ detailsData.mcat_name }}</td>
                                        <td width="10%">{{ detailsData.item_name }}</td>
                                        <td width="10%">{{ detailsData.sup_name }}</td>
                                        <td width="10%">{{ detailsData.order_delivery_date }}</td>
                                        <td width="10%">{{ detailsData.measurement_name }}</td>
                                        <td width="10%">{{ detailsData.ud_garment_qty }}</td>
                                        <td width="10%">{{ detailsData.total_pi_qty }}</td>
                                        <td width="10%">{{ detailsData.ud_consumption }}</td>
                                        <td width="10%">{{ detailsData.pi_unit_price }}</td>
                                        <td width="10%">
                                        {{ detailsData.total_pi_value }}
                                        </td>
                                    </tr>
                                    </tbody>

                                    <tfoot>
                                    <th width="20%" align="right" colspan="7">
                                        <b>Total :</b>
                                    </th>
                                    <th>
                                        {{ calculateAmendQty(pi.details) }}
                                    </th>
                                    <th colspan="3">
                                        
                                    </th>
                                    </tfoot>
                                </table>
                                </div>
                            </div>

                            <!-- /#home -->
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                <!-- /.end panel body -->
                </div>
            </div>
          </div>
          <div class="modal-footer">
            
              
              <a
                class="prev_btn btn btn-outline-danger btn-sm"
                data-toggle="tooltip"
                data-dismiss="modal"
                ><i class="las la-times"></i> Cancel
              </a>
            
          </div>
        </div>
      </div>
    </div>
    <!--Amend Ud Modal End -->

    <!--Pi Info Start -->
    <div
      class="modal right fade"
      id="piItemInfoModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="right_modal_lg-group"
    >
      <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <a
              class="view prev_btn"
              data-toggle="tooltip"
              data-dismiss="modal"
              data-placement="top"
              title=""
              data-original-title="Back to Report"
            >
              <i class="las la-chevron-left"></i>
            </a>
            <h5
              class="modal-title right-modal-title text-center"
              id="modal-title-right-group"
            ></h5>
            <div class="form-group has-float-label select-search-group">
              <!-- search code will be added here-->
            </div>

            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div
              class="modal-content-result content-result"
              id="body_result_section"
            >
              <table
                class="table table-responsive table-bordered table-striped"
                width="50%"
                cellpadding="0"
                cellspacing="0"
                border="0"
              >
                <thead>
                  <tr>
                    <th style="vertical-align: middle" width="10%">PI No</th>
                    <th style="vertical-align: middle" width="10%">Category</th>
                    <th style="vertical-align: middle" width="10%">Item</th>
                    <th style="vertical-align: middle" width="10%">Supplier</th>
                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                    <th style="vertical-align: middle" width="10%">UOM</th>
                    <th style="vertical-align: middle" width="10%">Garment Qty</th>
                    <th style="vertical-align: middle" width="10%">Pi Qty</th>
                    <th style="vertical-align: middle" width="10%">Consumption</th>
                    <th style="vertical-align: middle" width="10%">Unit Price</th>
                    <th style="vertical-align: middle" width="10%">Value</th>
                    <th style="vertical-align: middle" width="2%">
                      &nbsp; &nbsp;
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, k) in piData" v-bind:key="k">
                    <td>{{item.pi_no}}</td>
                  <td>
                    {{ item.mcat_name }}
                  </td>
                  <td>{{ item.item_name }}</td>
                  <td>{{ item.sup_name }}</td>
                  <td>{{item.order_delivery_date}}</td>
                  <td>{{item.measurement_name}}</td>
                  <td>{{ item.req_garment_qty }}</td>
                  <td>{{ item.total_pi_qty }}</td>
                  <td>{{item.consumption }}</td>
                  <td>{{ item.pi_unit_price }}</td>
                  <td>{{ item.total_pi_value }}</td>
                    <td class="">
                      <div
                        class="
                          custom-control custom-checkbox custom-control-inline
                          move-checkbox
                        "
                      >
                        <input
                          type="checkbox"
                          class="custom-control-input"
                          :id="'item-check-' + item.item_id + item.pi_id + k"
                          v-model="checkedItems"
                          :value="item"
                        />
                        <label
                          class="custom-control-label"
                          :for="'item-check-' + item.item_id + item.pi_id + k"
                        ></label>
                      </div>
                    </td>
                  </tr>
                  
                </tbody>
                
              </table>
            </div>
          </div>
          <div class="modal-footer">
           
              <button
                class="btn btn-sm btn-outline-success confirm-disbursed"
                @click="selectItem()"
                tabindex="0"
              >
                <i class="las la-check"></i> Done
              </button>
              <a
                class="prev_btn btn btn-outline-danger btn-sm"
                data-toggle="tooltip"
                data-dismiss="modal"
                ><i class="las la-times"></i> Cancel
              </a>
            
          </div>
        </div>
      </div>
    </div>
    <!-- Pi Info Modal End-->
    <FocModal v-if="FocModal" :item="focData" @hideModal="FocModal = false"  />
    </div>
</template>

<script>
  import FocModal from './FocModal';
export default {
    name: "SalesContract",
    components: {
      FocModal
    },
    data() {
        return {
            filterFileNo: "",
            search: "",
            btb_master_id: [],
            lc_id: [],
            file_id: "",
            prev_order_info: [],
            FocModal:false,
            focData:[],
            fields: {
                file: {},
                file_no: "",
                garment_qty: "",
                ud_no: "",
                remarks: "",
                ud_date: "",
                ud_amend_qty: 0,
                items: [
                  

                ],
                lc:''
                
            },
            checkedItems: [],
            piData: [],
            btbMaster: [],
            files: [],

        
        fieldsAmend: {
            
            btb_master_id: "",
            file_no: "",
            lc_no: "",
            ud_id: "",
            ud_no: "",
            garment_qty: "",
            remarks: "",
            ud_date: "",
            ud_amend_id: "",
            ud_amend_no: "",
            ud_amend_qty: 0,
            ud:{},
            isAmend: "",
            items: [],
            lc:''
        },
        amendMentData: {},

            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",

                    divider: true,
                    class: "custom-header",
                },
                
                {
                    text: "Ud No",
                    value: "ud_no",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Ud Date",
                    value: "ud_date",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Ud Type",
                    value: "ud_type",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Garment",
                    value: "garment_qty",
                    align: "center",

                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    align: "center",
                    width: "130px",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
        };
    },

    props: ["data"],

    mounted() {
        // console.log('hi');
    },
    created() {
        this.tableData = this.data.ud_master;
        // this.btbMaster = this.data.btb_master;
        this.files = this.data.file_no;
        // console.log(this.tableData);
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterFileNo) {
                conditions.push(this.filterFileNoData);
            }
            

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }

            return this.tableData;
        },
    },
    methods: {
        filterFileNoData(item) {
            return item.file.file_no
                .toLowerCase()
                .includes(this.filterFileNo.toLowerCase());
        },
        addUd(){
            
            $("#addUdInfoModal").modal("show");
        },
        addFoc(){
          this.FocModal= true;
          axios({
              url: '/commercial/import/ud/get_foc_info',
              method: 'post',
             
            })
          .then((response) => {
            
            this.focData = response.data.foc_info;
            
          })
          .catch((error) => {
            console.log(error);
            this.errors = true;
          });


        },
        searchItem() {          
        // axios.get(`/commercial/import/ud/get_pi_info/${this.file_id}`)
        axios({
              url: '/commercial/import/ud/get_pi_info',
              method: 'post',
              data: this.btb_master_id
            })
          .then((response) => {
            this.piData = response.data.pi_data;
            this.fields.garment_qty = response.data.order_qty;
            // console.log(this.piData);
          })
          .catch((error) => {
            console.log(error);
            this.errors = true;
          });

        $("#piItemInfoModal").modal("show");
    },
    selectItem() {
      if (this.checkedItems.length > 0) {
        this.fields.items = this.checkedItems;
        this.fieldsAmend.items = this.checkedItems;
        this.uniqueItems();
        $("#piItemInfoModal").modal("hide");
      }
    },
    slectFileNo() {

        axios.get(`/commercial/import/ud/filter/${this.file_id}`)
        .then((response) => {
            
            this.btbMaster = response.data;
            this.fields.file_no = this.file_id;    
            console.log(this.btbMaster);                                                                             
                    
        })
        .catch((error) => {
          console.log(error);
          this.errors = true;
        });
            
            
        
    },
    slectLcNo() {
      this.btb_master_id = this.fields.lc; 
    },
    slectLcNoAmend() {
      this.btb_master_id = this.fieldsAmend.lc; 
    },
    uniqueItems () {

      
      
      var checkque_items = [...new Set(this.checkedItems.map(x => x.order_id))];
      var checkque_items = checkque_items.map(order_id => this.checkedItems.find(x => x.order_id === order_id));


      if(this.prev_order_info.length > 0){
        
          var unique_items_checked = checkque_items.map(function (item) {
              return {
                order_id: item.order_id,
                order_qty: item.order_qty
              }; 
          })

          var merged_items = unique_items_checked.concat(this.prev_order_info);

          var checkque_items = [...new Set(merged_items.map(x => x.order_id))];
          var unique_items = checkque_items.map(order_id => merged_items.find(x => x.order_id === order_id));

          
      }else{
        var unique_items = checkque_items.map(function (item) {
              return {
                order_id: item.order_id,
                order_qty: item.order_qty
              }; 
          })
      }
      this.calculateGarmentQty(unique_items );
      
      
    },
    uniqueItemsOnChange () {

      
    var checkque_items = [...new Set(this.fields.items.map(x => x.order_id))];
    var checkque_items = checkque_items.map(order_id => this.fields.items.find(x => x.order_id === order_id));


    if(this.prev_order_info.length > 0){
      
        var unique_items_checked = checkque_items.map(function (item) {
            return {
              order_id: item.order_id,
              order_qty: item.req_garment_qty
            }; 
        })

        var merged_items = unique_items_checked.concat(this.prev_order_info);


        var checkque_items = [...new Set(merged_items.map(x => x.order_id))];
        var unique_items = checkque_items.map(order_id => merged_items.find(x => x.order_id === order_id));

        
    }else{
      var unique_items = checkque_items.map(function (item) {
            return {
              order_id: item.order_id,
              order_qty: item.req_garment_qty
            }; 
        })
    }
    this.calculateGarmentQty(unique_items );


},
    calculateGarmentQty(unique_items){

        var totalGermentQty = unique_items.reduce((acc, ele) => {
          return acc + parseInt(ele.order_qty);
        }, 0);

        this.fields.garment_qty = totalGermentQty;
        this.fieldsAmend.garment_qty = totalGermentQty;
        this.fieldsAmend.ud.garment_qty = totalGermentQty;

        console.log(totalGermentQty);
        
    },

    saveUd() {
      try {
        axios
          .post("/commercial/import/ud", this.fields)

          .then((response) => {
            //    console.log(response.data);
            if (response.data.type === "success") {
              this.fields = {
                ud_no: "",
                ud_amend_no: "",
              };
              this.fields.items = [];
              this.fieldsAmend.items = [];
              this.checkedItems = [];
              this.piData = [];

              $("#addUdInfoModal").modal("hide");
            
            window.location.href = "/commercial/import/ud";
            }
            
            $.notify(response.data.message, response.data.type);
          });
      } catch (e) {
        $.notify(response.data.message, response.data.type);
        console.log(e);
      }
    },
        
        amendUd(id){
            
        $("#amendUdInfoModal").modal("show");
        axios.get(`/commercial/import/ud/amendment/${id}`)
        .then((response) => {
            // console.log(response.data);
                this.amendMentData = response.data;
                
                this.fieldsAmend.ud = this.amendMentData.ud;
                this.fieldsAmend.ud_amend_id =this.amendMentData.amend_0_id.id;
                this.btb_master_id = response.data.btb_master_id;                                                                                  
                this.fieldsAmend.lc = response.data.btb_lc_no;                                                                                  
                this.prev_order_info = response.data.prev_order_info;
                this.file_id = this.fieldsAmend.ud.cm_file_id;
                this.fieldsAmend.file_no = this.files.filter((file) => {
                  return file.id === parseInt(this.fieldsAmend.ud.cm_file_id);
                })[0].file_no;

                this.slectFileNo();
                    
        })
        .catch((error) => {
          console.log(error);
          this.errors = true;
        });
            
            
        }
        ,
    
    
    saveAmend() {
      if(this.fields.items.length > 0){
          try {
          axios
            .post("/commercial/import/ud/amendment", this.fieldsAmend)

            .then((response) => {
              if (response.data.type === "success") {
                this.fields.items = [];
                this.fieldsAmend.items = [];
                this.checkedItems = [];
                this.amendMentData = response.data.updated_data;
                
              }

              $.notify(response.data.message, response.data.type);
            });
        } catch (e) {
          $.notify(response.data.message, response.data.type);
          console.log(e);
        }
      }else{
        $.notify('Please Select Items', 'error');
      }
      
    },

    calculateTotalQty: function (values) {
      var pi_qty = 0;
      if (typeof values !== "undefined") {
        pi_qty = values.reduce((acc, val) => {
          return acc + parseInt(val.total_pi_qty);
        }, 0);
      } else {
        pi_qty = parseInt(0);
      }

      this.fields.ud_amend_qty = pi_qty;
      this.fieldsAmend.ud_amend_qty = pi_qty;
      return pi_qty;
    },
    calculateAmendQty: function (values) {
      var amend_qty = values.reduce((acc, val) => {
        return acc + parseInt(val.total_pi_qty);
      }, 0);

      return amend_qty;
    },
    setAmendId(item) {
        this.fieldsAmend.ud_amend_id = item.id;
        this.fieldsAmend.ud_amend_no = item.amend_no;
      
      
      },
    },
    
};
</script>
<style scoped>
.modal-footer{
        position: sticky;
        bottom: 0;
        background-color: inherit; /* [1] */
        z-index: 1055; /* [2] */
    }
</style>