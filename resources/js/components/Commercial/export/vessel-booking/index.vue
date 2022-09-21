<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addVesselBooking"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      Vessel Booking List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify"
                                            v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body ">
                                    <v-data-table
                                    :headers="headers"
                                    :items="filteredData"
                                    :items-per-page="15"
                                    :search="search"
                                    class="elevation-2"
                                    >

                                    <template v-slot:header.bank_name="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterNameInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterNameInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the bank name"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterNameInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>

                                    
                                    <template v-slot:header.mobile="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterShortCodeInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 200px">
                                            <v-text-field
                                            v-model="filterShortCodeInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the short code"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterShortCodeInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.bank_email="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterEmailInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterEmailInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the type"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterEmailInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>

                                    <template v-slot:header.bank_type="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterTypeInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterTypeInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the search term"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterTypeInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>

                                    <template #item.date_type="{ item }">
                                       <span v-if="item.date_type==1">
                                           {{item.week_no}}
                                       </span>
                                        <span v-if="item.date_type==2">
                                       {{item.from_date}} To {{item.to_date}}
                                       </span>
                                    </template>
                                    <template #item.buyer_id="{ item }">
                                        {{item.buyer_id !=null?data.buyer[item.buyer_id].b_name:''}}
                                    </template>
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) +1 }}
                                    </template>
                                    <template #item.unit_id="{ item }">
                                        {{item.unit_id !=null?data.unit[item.unit_id].hr_unit_short_name:''}}
                                    </template>
                             
                                   
                                    <template v-slot:item.booking_qty="{ item }">
                                   <a  class='btn btn-xs btn-link ' @click="viewVesselBooking(item, tableData.indexOf(item))" >{{item.booking_qty}}</a>
                                    </template>
                                    <template v-slot:item.actions="{ item }">
                                    <a  class='btn btn-xs btn-info text-white' @click="editVesselBooking(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                   <a  class='btn btn-xs btn-danger text-white' @click="deleteVesselBooking(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                    </template>
                                 
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                                        <!-- delete modal -->
                                    <v-dialog v-model="dialogDelete" max-width="500px">
                                        <v-card>
                                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.booking_no}}?</v-card-title>
                                            <v-card-actions>
                                            <v-spacer></v-spacer>
                                            <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                                            <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                                            <v-spacer></v-spacer>
                                            </v-card-actions>
                                        </v-card>
                                    </v-dialog>
                                    <!-- delete modal -->

                                    <!-- view modal -->
                <v-row justify="center">
                    <v-dialog
                    v-model="dialogView"
                    persistent
                    max-width="700px"
                    >

                    <v-card>

                        <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">PO Booking List</h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                        <v-container>

                                   <div class="row">
                                    <div class="col">
                                             <div class="row" id="address" >
                                                <div class="col-sm-12">
															<div class="row">
                                                                <div class="col">
                                                            <table class="table table-bordered table-sm text-center">
                                                                 <thead>
                                                                       <tr>
                                                                          <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                           <th scope="col" style="background-color: #e5faff;">Booking NO</th>
                                                                          <th scope="col" style="background-color: #e5faff;">Booking Date</th>
                                                                          <th scope="col" style="background-color: #e5faff;">Country</th>
                                                                          <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                          <th scope="col" style="background-color: #e5faff;">PO NO</th>
                                                                          <th scope="col" style="background-color: #e5faff;">PO Qty</th>
                                                                      </tr>
                                                                  </thead>
                                                                  <tbody>
                                                                        <tr v-for="(bookingQty,i) in viewField.details" :key="i">
                                                                        <td>{{i=i+1}}</td>
                                                                        <td>{{bookingQty.booking_no}}</td>
                                                                        <td>{{bookingQty.booking_date}}</td>
                                                                        <td>{{bookingQty.po.po_delivery_country !=null?data.getCountry[bookingQty.po.po_delivery_country]:''}}</td>
                                                                        <td>{{bookingQty.po.clr_id !=null?data.getColor[bookingQty.po.clr_id]:''}}</td>
                                                                        <td>{{bookingQty.po.po_no}}</td>
                                                                        <td>{{bookingQty.po_qty}}</td>
                                                                        </tr>
                                                                        <tr>
                                                                       <td colspan="6" class="text-left" ><b>Total</b> </td>
                                                                        <td  class="text-center">{{viewField.booking_qty}}</td>
                                                                        </tr>
                                                                 </tbody>
                                                                 </table>                        
                                                                    </div>
                                                                 </div>
                                                      
                                                </div>
                                            </div>
                                             </div>
                                </div>
                        </v-container>
                        </v-card-text>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialogView= false">
                            Close
                        </v-btn>
                     
                        </v-card-actions>
                    </v-card>
                    </v-dialog>
                </v-row>
                                   

            <!-- edit modal -->
                <v-row justify="center">
                    <v-dialog
                    v-model="dialogEdit"
                    persistent
                    max-width="800px"
                    >

                    <v-card>

                        <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">Edit</h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                        <v-container>

                                   <div class="row">
                                    <div class="col">
                                             <div class="row" id="address" >
                                                <div class="col-sm-12">
															<div class="row">
                                                                <div class="col">
                                                            <table class="table table-bordered table-sm text-center">
                                                                 <thead>
                                                                       <tr>
                                                                          <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                          <th scope="col" style="background-color: #e5faff;">Country</th>
                                                                          <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                          <th scope="col" style="background-color: #e5faff;">PO NO</th>
                                                                          <th scope="col" style="background-color: #e5faff;">PO Qty</th>
                                                                          <th scope="col" style="background-color: #e5faff;">Booking NO</th>
                                                                          <th scope="col" style="background-color: #e5faff;">Booking Date</th>
                                                                      </tr>
                                                                  </thead>
                                                                 <tbody>
                                                                        <tr v-for="(bookingQty,i) in editField.details" :key="i">
                                                                        <td>{{i=i+1}}</td>
                                                                        <td>{{bookingQty.po.po_delivery_country !=null?data.getCountry[bookingQty.po.po_delivery_country]:''}}</td>
                                                                        <td>{{bookingQty.po.clr_id !=null?data.getColor[bookingQty.po.clr_id]:''}}</td>
                                                                        <td>{{bookingQty.po.po_no}}</td>
                                                                        <td>{{bookingQty.po_qty}}</td>
                                                                        <td>
                                                                           
                                                                        <input type="text" v-model="bookingQty.booking_no" class="form-control"/>
                                                                        </td>
                                                                        <td>
                                                                        <input type="date" v-model="bookingQty.booking_date" class="form-control"/>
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
                        </v-container>
                        </v-card-text>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                         <v-btn
                            color="blue darken-1"
                            text
                            @click="update()">
                            Update
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialogEdit= false">
                            Close
                        </v-btn>
                     
                        </v-card-actions>
                    </v-card>
                    </v-dialog>
                </v-row>
                                    <!-- Edit modal -->

                </v-app>
            </div>
        </div>
         <!-- Add modal -->
        <div id="right_modal_item" v-if="vesselBookingModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="closeModel" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close"  @click="closeModel" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col">
                                        <form  enctype="multipart/form-data">
                                         <div class="row ml-3">
                                                <div class="col-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select
                                                            id="unit"
                                                            class="select-data"
                                                            v-model="inputField.unit"
                                                            :options="Object.values(resultData.unit)"
                                                            label="hr_unit_short_name"
                                                            :reduce="
                                                                (hr_unit_short_name) =>
                                                                    hr_unit_short_name.hr_unit_id
                                                            "
                                                            placeholder="Select Unit..."
                                                            
                                                        ></v-select>
                                                        <label for="unit">Unit</label>
                                                    </div>
                                                    </div>
						                        <div class="col-4">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select
                                                            id="buyer"
                                                            class="select-data"
                                                            v-model="inputField.buyer"
                                                            :options="Object.values(resultData.buyer)"
                                                            label="b_name"
                                                            :reduce="(b_name) => b_name.b_id"
                                                            placeholder="Select Buyer..."
                                                        ></v-select>
                                                        <label for="buyer">Buyer</label>
                                                    </div>
						                    </div>
                                            <div class="col-2 text-center">
                                                <div
                                                    class="custom-control custom-radio custom-control-inline"
                                                >
                                                    <input
                                                        type="radio"
                                                        id="form-week"
                                                        class="date_type custom-control-input"
                                                        v-model="inputField.date_type"
                                                        value="1"
                                                        checked
                                                    />
                                                    <label
                                                        class="custom-control-label cursor-pointer"
                                                        for="form-week"
                                                    >
                                                        Week
                                                    </label>
                                                </div>

                                                <div
                                                    class="custom-control custom-radio custom-control-inline"
                                                >
                                                    <input
                                                        type="radio"
                                                        id="form-range"
                                                        class="date_type custom-control-input"
                                                        v-model="inputField.date_type"
                                                        value ="2"
                                                    />
                                                    <label
                                                        class="custom-control-label cursor-pointer"
                                                        for="form-range"
                                                    >
                                                        Range
                                                    </label>
                                                </div>
                                            </div> 
                                            <div class="col-3">
                            
                                            <div
                                                class="form-group has-required has-float-label"
                                                v-if="inputField.date_type === '1' "
                                            >
                                                <input
                                                    type="week"
                                                    id="week"
                                                    v-model="inputField.week_no"
                                                    placeholder="Enter week"
                                                    required="required"
                                                    autocomplete="off"
                                                    class="form-control"
                                                />
                                                <label for="week">Week</label>
                                            </div>
                                            <div
                                                id="range-form"
                                                v-if="inputField.date_type === '2'"
                                            >
                                                <div
                                                    class="form-group has-required has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        v-model="inputField.from_date"
                                                        @change="setFromDate"
                                                        class="report_date datepicker form-control"
                                                        id="from_date"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label for="from_date">From Date</label>
                                                </div>
                                                <div
                                                    class="form-group has-required has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        v-model="inputField.to_date"
                                                        @change="setToDate"
                                                        class="report_date datepicker form-control"
                                                        id="to_date"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label for="to_date">To Date</label>
                                                </div>
                                            </div>
                                            
                                            </div>
                                            <div class="row mr-3">
                                                <div class="col-12">
                                                    <div class="form-group text-center pull-right ">
                                                        <button
                                                            type="button"
                                                            class="btn btn-success btn-sm"
                                                            @click="generate"
                                                        >
                                                            <i class="fa fa-search"></i> Generate
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            </div>
                                            </form>
                                            <div class="row">
                                                <div class="col-12">
                                                <div class="panel panel-info" >
                                                <div class="panel-heading ">
                                        
                                            </div>
                                            <div class="panel-body ">
                                                
                                                <div class="row">
                                                        <div class="col-9 border-right border-info" style="height: 400px">
                                                          
                                                        <div
                                                            class="d-flex justify-content-between"
                                                            style="align-items: center; padding-bottom: 5px"
                                                        >
                                                            <div>
                                                                
                                                            </div>
                                                            <div>
                                                                <input
                                                                    v-model="searchValue"
                                                                    type="text"
                                                                    name="filter"
                                                                    id="filter_no"
                                                                    class="form-control"
                                                                    autocomplete="off"
                                                                    placeholder="Search"
                                                                />
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive" style="height: 400px">
                                                    <table
                                                        class="table table-sm table-bordered table-hover text-center"
                                                    >
                                                        <thead>
                                                            <tr>
                                                                 
                                                                <th scope="col" style="background-color: #e5faff;">Style</th>
                                                                <th scope="col" style="background-color: #e5faff;">Order</th>
                                                                <th scope="col" style="background-color: #e5faff;">Country</th>
                                                                <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                <th scope="col" style="background-color: #e5faff;">Date</th>
                                                                <th scope="col" style="background-color: #e5faff;" v-if="inputField.buyer==49" >Store Location</th>
                                                                <th scope="col" style="background-color: #e5faff;">PO NO</th>
                                                                <th scope="col" style="background-color: #e5faff;">PO Qty</th>
                                                                 <th scope="col" style="width: 5% !important; background-color: #e5faff;"></th>     
                                                                
                                                            </tr>
                                                         </thead>
                                                        <tbody>
                                                            <tr v-if="po_data.length != 0"
                                                                v-for="(
                                                                    po, index
                                                                ) in filteredPoData"
                                                                :key="index"
                                                            >
                                                            <td>{{ po.stl_no}}</td>
                                                            <td>{{ po.order_code}}</td>
                                                            <td>{{ po.po_delivery_country !=null?data.getCountry[po.po_delivery_country]:'' }}</td>
                                                            <td>{{ po.clr_id !=null?data.getColor[po.clr_id]:'' }}</td>
                                                            <td>{{ po.po_ex_fty}}</td>
                                                            <td  v-if="inputField.buyer==49">{{ po.country_address?po.country_address.split(",")[1]:''}}</td>
                                                            <td>{{ po.po_no }}</td>
                                                            <td>{{ po.po_qty }}</td>
                                                            <td>
                                                                    <input
                                                                        type="checkbox"
                                                                        @input="
                                                                            selectedPo(
                                                                                po.po_id,
                                                                                po,
                                                                                $event)"
                                                                        name="po_checkbox[]"
                                                                    />
                                                                </td>
                
                                                            </tr>
                                                            <tr v-if="po_data.length == 0">
                                                            <td colspan="9"  v-if="inputField.buyer==49" >No Record Found</td>
                                                            <td colspan="9" v-else >No Record Found</td>
                                                         
                                                           
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-3 text-center">
                                               <form  enctype="multipart/form-data">
                                                 <div class="row">
                                                                <div class="col-12 pb-0">
                                                                <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <input type="date" class="form-control"
                                                                        id="good_handover_date" v-model="fields.good_handover_date"
                                                                        placeholder="Good Handover Date" autocomplete="off" />
                                                                        <label for="good_handover_date">Good Handover Date</label>
                                                                    <small v-if="errors.good_handover_date" class="text-danger">{{ errors.good_handover_date[0] }}</small>                  
                                                                                        </div>
                                                                                    </div> 
                                                            <div class="col-12 pb-0">
                                                            <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <input type="text" class="form-control"
                                                                        id="shipping_name" v-model="fields.shipping_name"
                                                                        placeholder="Shipping Name" autocomplete="off" />
                                                                        <label for="shipping_name">Shipping Name</label>
                                                                    <small v-if="errors.shipping_name" class="text-danger">{{ errors.shipping_name[0] }}</small>                  
                                                                                        </div>
                                                            </div>
                                                            <div class="col-12 pb-0">
                            
                                                            <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <input type="text" class="form-control"
                                                                    id="shipping_line" v-model="fields.shipping_line"
                                                                    placeholder="Shipping Line" autocomplete="off" />
                                                                    <label for="shipping_line">Shipping Line</label>
                                                                    <small v-if="errors.shipping_line" class="text-danger">{{ errors.shipping_line[0] }}</small>                  
                                                            </div>
                                                           </div>
                                            <div class="col-6">
                                            <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <input type="number" class="form-control"
                                                                        id="booking_qty" v-model="fields.booking_qty"
                                                                        placeholder="Booking Qty" autocomplete="off" readonly/>
                                                                        <label for="booking_qty">Booking Qty</label>
                                                                    <small v-if="errors.booking_qty" class="text-danger">{{ errors.booking_qty[0] }}</small>                  
                                                                                        </div>
                                            </div>
                                            <div class="col-6">
                                            <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <input type="numer" class="form-control"
                                                                        id="total_po" v-model="fields.total_po"
                                                                        placeholder="Total PO Qty" autocomplete="off" readonly/>
                                                                        <label for="total_po">Total PO</label>
                                                                    <small v-if="errors.total_po" class="text-danger">{{ errors.total_po[0] }}</small>                  
                                             </div>
                                            </div>
                                            <div class="row mr-3">
                                                <div class="col-12">
                                                    <div class="form-group text-center pull-right ">
                                                        <button
                                                            type="button"
                                                            class="btn btn-success btn-sm"
                                                            @click="save"
                                                        >
                                                            <i class="fa fa-floppy-o"></i> Save
                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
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
                </div>
            </div>
        </div>
        <!-- start add modal -->
    </div>
</template>
<script>
export default {
    name: "Vessel_booking",
    data() {
        return {
            resultData: null,
            increment: 1,
            filterNameInput: "",
            searchValue: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            vesselBookingModal: false,
            dialogDelete: false,
            dialog: false,
            dialogEdit: false,
            dialogView:false,
            modalType:'Add',
            modalTitle:'',
            po_data: [],
            select_po_data: [],
            fields: {
                good_handover_date: "",
                shipping_name: "",
                shipping_line: "",
                booking_qty: "",
                total_po: "",
            },
             fieldsEdit:{
                good_handover_date: "",
                shipping_name: "",
                shipping_line: "",
                booking_qty: "",
                total_po: "",
            },
                info:{
                po_id:"",
                po_no:"",
                order_code:"",
                po_delivery_date:"",
                po_qty:"",
                qty:"",
            },
               inputField: {
                unit: null,
                buyer: null,
                date_type: '1',
                week_no: "",
                from_date: "",
                to_date: "",
            },

            viewField: {
                total_po: "",
                booking_qty: "",
                details:[],
            },
             editField: {
                details:[],
            },
          
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                //   width: "7%",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Unit",
                    value: "unit_id",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "Buyer",
                    value: "buyer_id",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                  {
                    text: "Time",
                    value: "date_type",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Good Handover Date",
                    value: "good_handover_date",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "Shipping Name",
                    value: "shipping_name",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Shipping Line",
                    value: "shipping_line",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "Booking Qty",
                    value: "booking_qty",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                //   width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            errors:{}
        };
    },
    props: ["data"],
    created() {
       this.resultData = this.data;
       this.tableData = this.data.vesselBooking;

        // current week number calculation
        let currentDate = new Date();
        let startDate = new Date(currentDate.getFullYear(), 0, 1);
        let days = Math.floor(
            (currentDate - startDate) / (24 * 60 * 60 * 1000)
        );
        let weekNumber = Math.ceil(days / 7);

        this.inputField.week_no = currentDate.getFullYear() + "-W" + weekNumber;
    },
    computed: {
            filteredPoData: function () {
            let filteredPo = this.po_data;
            if (this.searchValue && this.searchValue.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                   
                    return (
                        value.stl_no?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || value.order_code
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || value.po_no
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || this.data.getCountry[value.po_delivery_country]
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim())|| this.data.getColor[value.clr_id]
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim())
                );

                    
                });
            }

            return filteredPo;
        },
  
        filteredData() {

            let conditions = [];

             if (this.filterShortCodeInput) {
           if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterPhoneInput) {
                conditions.push(this.filterPhone);
            }
                conditions.push(this.filterShortCode);
            }
            if (this.filterEmailInput) {
                conditions.push(this.filterEmail);
            }
            if (this.filterTypeInput) {
                conditions.push(this.filterType);
            }
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    })
                })
            }
            return this.tableData;
        }
    },
    methods: {
        filterName(item) {
            return item.bank_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
        closeModel(){
                              this.fields= {
                                            good_handover_date: "",
                                            shipping_name: "",
                                            shipping_line: "",
                                            booking_qty: 0,
                                            total_po: 0,
                                                };
                                        this.info={
                                                po_id:"",
                                                po_no:"",
                                                order_code:"",
                                                po_delivery_date:"",
                                                po_qty:"",
                                                qty:"",
                                            },
                                            this.inputField={
                                                unit: null,
                                                buyer: null,
                                                date_type: '1',
                                                week_no: "",
                                                from_date: "",
                                                to_date: "",
                                                },
                                            this.po_data = [];
                                            this.select_po_data=[];

                            this.vesselBookingModal = false;
        },
        editVesselBooking(data,k){
            this.editField.details = data.vessel_booking_details;
            this.dialogEdit= true;
        },
        addVesselBooking()
        {
            this.fields= {
               good_handover_date: new Date().toJSON().slice(0,10).replace(/-/g,'-'),
               shipping_name: "",
               shipping_line: "",
               booking_qty: 0,
               total_po: 0,
            };
            this.vesselBookingModal = true;
            this.modalType = 'Add';
            this.modalTitle = `Vessel Booking`;
        },
        viewVesselBooking(data, k){
            this.viewField.total_po = data.total_po;
            this.viewField.booking_qty = data.booking_qty;
            this.viewField.details = data.vessel_booking_details;
            this.dialogView = true
        },
        deleteVesselBooking(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.booking_no = data.booking_no;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/commercial/export/vessel_booking/'+this.fields.id)
                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },

        setFromDate() {
            if (this.inputField.from_date) {
                this.inputField.to_date = this.inputField.from_date;
            }
        },
        setToDate() {
            if (this.inputField.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.inputField.from_date && this.inputField.to_date) {
                if (
                    Date.parse(this.inputField.to_date) <
                    Date.parse(this.inputField.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
         generate() {
            if (!this.inputField.unit) {
                $.notify("Unit is required", "error");
            } else if (!this.inputField.buyer) {
                $.notify("Buyer is required", "error");
            } else if (
                this.inputField.date_type == '1' &&
                this.inputField.week_no == ""
            ) {
                $.notify("Week is required", "error");
            } else if (
                this.inputField.date_type == '2' &&
                (this.inputField.from_date == "" ||
                    this.inputField.to_date == "")
            ) {
                if (this.inputField.from_date == "") {
                    $.notify("From Date is required", "error");
                } else if (this.inputField.to_date == "") {
                    $.notify("To Date is required", "error");
                }
            } else {
                axios
                    .get("/commercial/export/get_po_data", {
                        params: {
                            unit: this.inputField.unit,
                            buyer: this.inputField.buyer,
                            date_type: this.inputField.date_type,
                            week: this.inputField.week_no,
                            from_date: this.inputField.from_date,
                            to_date: this.inputField.to_date,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            console.log(response.data.value);
                            this.po_data = response.data.value;
                            if((response.data.value).length == 0){
                             $.notify("No Record Find", "error");
                            }
                        } else {
                            this.po_data = [];
                        }
                    });
            }
        },
        
        save()
        {
           if (!this.fields.good_handover_date) {
                $.notify("Good handover Date is required", "error");
            }
            else if (!this.fields.shipping_name) {
                $.notify("Shipping Name is required", "error");
            } 
             else if (!this.fields.shipping_line) {
                $.notify("Shipping line is required", "error");
            } 
             else if (this.fields.booking_qty==0) {
                $.notify("Booking qty is required", "error");
            } 
             else if (this.fields.total_po==0) {
                $.notify("Total PO is required", "error");
            }  
            else{

                const config = {
                headers: {
                'content-type': 'multipart/form-data',
                }
            }
            let formData = new FormData();
            formData.append('booking',JSON.stringify(this.fields));
            formData.append('po',JSON.stringify(this.select_po_data));
            formData.append('inputField',JSON.stringify(this.inputField));
            this.errors = {};
                  axios.post("/commercial/export/vessel_booking",formData, config)
                   .then((response) => {
                    console.log(this.filteredData);
                        if(response.data.status === true)
                        {
                            
                            this.filteredData.unshift(response.data.value);
                            this.closeModel();
                          
                        }
                        $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                   })
               }        
        },
        selectedPo(po_id, po, element) {
                    if (element.target.checked) {

                    this.fields.booking_qty = parseInt(parseInt(this.fields.booking_qty) + parseInt(po.po_qty));
                    this.fields.total_po= parseInt(parseInt(this.fields.total_po) + parseInt(1));
                             this.select_po_data.push(po);   
                            
                                                }
                    else {
                    this.fields.booking_qty = parseInt(parseInt(this.fields.booking_qty) - parseInt(po.po_qty));
                    this.fields.total_po= parseInt(parseInt(this.fields.total_po) - parseInt(1));

                      this.select_po_data.forEach((val, index) => {
                    if (val.po_no == po.po_no) {
                        this.select_po_data.splice(index, 1);
                              }
                });
                        
                        }
                                      },
                 update(){
        
            try{
                axios.put('/commercial/export/vessel_booking/'+this.fields.id, this.editField.details)
                     .then(response => {

                        var k = this.fields.index;
                        if(response.data.status === true){
                            console.log(response.data);
                            this.dialogEdit= false;
                        }
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },                     

                                        
                    }

};
</script>
<style>
.vs__search,
.vs__search:focus {
 -webkit-appearance:none;
 -moz-appearance:none;
 appearance:none;
 background:none;
 border:1px solid transparent;
 border-left:none;
 box-shadow:none;
 color:var(--vs-search-input-color);
 flex-grow:1;
 font-size:var(--vs-font-size);
 line-height:var(--vs-line-height);
 margin:4px 0 0;
 max-width:100%;
 outline:none;
 padding:0 7px;
 width:0;
 z-index:1;
 height: 20px;
}
</style>