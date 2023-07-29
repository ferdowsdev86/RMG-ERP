<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="row p-2">
                    <div class="col-md-2">
                        <div class="form-group has-required has-float-label">
                            <input type="date" v-model="inputFieldExcel.excel_from_date" @change="setExcelFromDate" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" autocomplete="off" />
                            <label for="from_date">From Date</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-required has-float-label">
                            <input type="date" v-model="inputFieldExcel.excel_to_date" @change="setExcelToDate" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" autocomplete="off" />
                            <label for="to_date">To Date</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" v-if="enableReport">
                            <i class="fa fa-file-excel-o"></i>
                        </a>
                    </div>

                    <div class="col-md-6 text-right">
                        <!-- <a class="btn btn-primary btn-sm text-white" :href="url+'/commercial/export/vessel_booking'"><i class="fa fa-list"></i>Vessel Booking List</a> -->
                        <button class="btn btn-primary btn-sm" @click="addVesselBooking"><i class="las la-plus-circle"></i> Add New</button>
                    </div>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Vessel Booking List (PO Wise)
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2">
                                        <!-- <template #item.vessel_booking.date_type="{ item }">
                                            <span v-if="item.vessel_booking.date_type==1">
                                                {{item.vessel_booking.week_no}}
                                            </span>
                                            <span v-if="item.vessel_booking.date_type==2">
                                                {{item.vessel_booking.from_date}} To {{item.vessel_booking.to_date}}
                                            </span>
                                        </template> -->
                                        <!-- <template #item.vessel_booking.buyer_id="{ item }">
                                            {{item.vessel_booking.buyer_id !=null?data.buyer[item.vessel_booking.buyer_id].b_name:''}}
                                        </template> -->
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <!-- <template #item.vessel_booking.unit_id="{ item }">
                                            {{item.vessel_booking.unit_id !=null? data.unit[item.vessel_booking.unit_id].hr_unit_short_name:''}}
                                        </template> -->

                                        <template #item.po_delivery_country="{ item }">
                                            {{item.po !=null? data.getCountry[item.po.po_delivery_country]:''}}
                                        </template>
                                        <!-- <template #item.country="{ item }">
                                        {{Object.values(item.country).toString()}}
                                        </template> --> 

                                        <template v-slot:item.booking_no="{ item }">
                                            <template v-if="item.line_status==1">
                                             {{item.key_value}}
                                            </template>
                                            <template v-else>
                                             {{item.booking_no}}
                                            </template>
                                        </template>

                                        <template v-slot:item.booking_qty="{ item }">
                                            <a class="b tn btn-xs btn-link" @click="viewVesselBooking(item, tableData.indexOf(item))">{{item.booking_qty}}</a>
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editVesselBooking(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a v-if="item.deleteButton==true" class="btn btn-xs btn-danger text-white" @click="deleteVesselBooking(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                        <v-dialog v-model="dialogView" persistent max-width="700px">
                            <v-card>
                                <v-card-title class="modal-card-title">
                                    <h6 class="font-weight-bold modal-h4 text-center">PO Booking List</h6>
                                </v-card-title>

                                <v-card-text class="card-padding">
                                    <v-container>
                                        <div class="row">
                                            <div class="col">
                                                <div class="row" id="address">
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
                                                                            <td colspan="6" class="text-left"><b>Total</b></td>
                                                                            <td class="text-center">{{viewField.booking_qty}}</td>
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
                                    <v-btn color="blue darken-1" text @click="dialogView= false">
                                        Close
                                    </v-btn>
                                </v-card-actions>
                            </v-card>
                        </v-dialog>
                    </v-row>

                    <!-- edit modal -->
                    <v-row justify="center">
                        <v-dialog v-model="dialogEdit" persistent max-width="800px">
                            <v-card>
                                <v-card-title class="modal-card-title">
                                    <h6 class="font-weight-bold modal-h4 text-center">Edit</h6>
                                </v-card-title>

                                <v-card-text class="card-padding">
                                    <v-container>

                                        <div class="row">
                                            <div class="col">
                                                <div class="row" id="address">
                                                    <div class="col-sm-6 col-md-6">
                                                                <div class="form-group has-float-label" style="margin-bottom: 0px">
                                                                <v-select v-model="poDetails.line_status" :options="line_status" label="value" :reduce="types=>types.key" id="line_status">
                                                                </v-select>
                                                                <label for="line_status">Line Status</label>
                                                                </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-6">
                                                        <div class="form-group has-float-label" style="margin-bottom: 0px">
                                                            <input type="date" v-model="poDetails.good_handover_date" class="form-control" />
                                                        <label for="line_status">Good Handover Date</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="row">
                                                            <div class="col">
                                                                <table class="table table-bordered table-sm text-center">
                                                                    <thead>
                                                                        <tr>
                                                                            <th scope="col" style="background-color: #e5faff;">Country</th>
                                                                            <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                            <th scope="col" style="background-color: #e5faff;">PO NO</th>
                                                                            <th scope="col" style="background-color: #e5faff;">PO Qty</th>
                                                                            <th v-if="poDetails.line_status==1" scope="col" style="background-color: #e5faff;">Line No</th>
                                                                            <th scope="col" style="background-color: #e5faff;">Booking No</th>
                                                                            <th v-if="poDetails.line_status==1" scope="col" style="background-color: #e5faff;">
                                                                                <button  type="button" class="btn btn-xs btn-success text-white" @click="addLineBooking"> <i class="ace-icon fa fa-plus"></i></button>
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-if="poDetails.line_status==1" v-for="(lineBooking,i) in poDetails.line_booking_no" >
                                                                            <td>{{poDetails.po_delivery_country !=null?data.getCountry[poDetails.po_delivery_country]:''}}</td>
                                                                            <td>{{poDetails.clr_id !=null?data.getColor[poDetails.clr_id]:''}}</td>
                                                                            <td>{{poDetails.po_no}}</td>
                                                                            <td>{{poDetails.po_qty}}</td>
                                                                            <td v-if="poDetails.line_status==1">
                                                                                <input type="text" v-model="lineBooking.key" class="form-control" />
                                                                            </td>
                                                                            <td v-if="poDetails.line_status==1">
                                                                                <input type="text" v-model="lineBooking.value" class="form-control" />
                                                                            </td>
                                                                            <td v-if="poDetails.line_status==0">
                                                                                <input type="text" v-model="poDetails.booking_no" class="form-control" />
                                                                            </td>
                                                                            <td v-if="i!=0 && poDetails.line_status==1">
                                                                                <button type="button" class="btn btn-xs btn-danger text-white" @click="removeLineBooking(i)" ><i class="ace-icon fa fa-trash"></i></button>
                                                                            </td>
                                                                        </tr>

                                                                        <tr v-if="poDetails.line_status==0">
                                                                            <td>{{poDetails.po_delivery_country !=null?data.getCountry[poDetails.po_delivery_country]:''}}</td>
                                                                            <td>{{poDetails.clr_id !=null?data.getColor[poDetails.clr_id]:''}}</td>
                                                                            <td>{{poDetails.po_no}}</td>
                                                                            <td>{{poDetails.po_qty}}</td>
                                                                            <td>
                                                                                <input type="text" v-model="poDetails.booking_no" class="form-control" />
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
                                    <v-btn color="blue darken-1" text @click="update()">
                                        Update
                                    </v-btn>
                                    <!-- <v-btn color="blue darken-1" text @click="dialogEdit= false">
                                        Close
                                    </v-btn> -->
                                    <v-btn color="blue darken-1" text @click="closeModel()">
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
        <div id="right_modal_item" v-if="vesselBookingModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="closeModel" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                        <button type="button" class="close" @click="closeModel" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col">
                                        <form enctype="multipart/form-data">
                                            <div class="row ml-3">
                                                <div class="col-2">
                                                    <div class="form-group has-float-label">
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
                                                <div class="col-2">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select
                                                            id="buyer"
                                                            class="select-data"
                                                            v-model="inputField.buyer"
                                                            :options="Object.values(resultData.buyer)"
                                                            label="b_name"
                                                            :reduce="(b_name) => b_name.b_id"
                                                            @input="poFiltter"
                                                            placeholder="Select Buyer..."
                                                        ></v-select>
                                                        <label for="buyer">Buyer</label>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group has-float-label">
                                                        <v-select v-model="inputField.po_no" multiple :options="resultData.po_list" label="po_no" :reduce="(po) => po.po_id" placeholder="Choose PO..."></v-select>
                                                        <label for="po_no">PO No.</label>
                                                    </div>
                                                </div>
                                                <div class="col-2 text-center">
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="form-week" class="date_type custom-control-input" v-model="inputField.date_type" value="1" checked />
                                                        <label class="custom-control-label cursor-pointer" for="form-week">
                                                            Week
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="form-range" class="date_type custom-control-input" v-model="inputField.date_type" value="2" />
                                                        <label class="custom-control-label cursor-pointer" for="form-range">
                                                            Range
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group has-float-label" v-if="inputField.date_type === '1' ">
                                                        <input type="week" id="week" v-model="inputField.week_no" placeholder="Enter week" required="required" autocomplete="off" class="form-control" />
                                                        <label for="week">Week</label>
                                                    </div>
                                                    <div id="range-form" v-if="inputField.date_type === '2'">
                                                        <div class="form-group has-float-label">
                                                            <input type="date" v-model="inputField.from_date" @change="setFromDate" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" autocomplete="off" />
                                                            <label for="from_date">From Date</label>
                                                        </div>
                                                        <div class="form-group has-float-label">
                                                            <input type="date" v-model="inputField.to_date" @change="setToDate" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" autocomplete="off" />
                                                            <label for="to_date">To Date</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mr-3">
                                                    <div class="col-12">
                                                        <div class="form-group text-center pull-right">
                                                            <button type="button" class="btn btn-success btn-sm" @click="generate"><i class="fa fa-search"></i> Generate</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="panel panel-info">
                                                    <div class="panel-heading"></div>
                                                    <div class="panel-body">
                                                        <div class="row">
                                                            <div class="col-9 border-right border-info" style="height: 400px;">
                                                                <div class="d-flex justify-content-between" style="align-items: center; padding-bottom: 5px;">
                                                                    <div></div>
                                                                    <div>
                                                                        <input v-model="searchValue" type="text" name="filter" id="filter_no" class="form-control" autocomplete="off" placeholder="Search" />
                                                                    </div>
                                                                </div>
                                                                <div class="table-responsive" style="height: 400px;">
                                                                    <table class="table table-sm table-bordered table-hover text-center">
                                                                        <thead>
                                                                            <tr class="sticky-top">
                                                                                <th scope="col" style="background-color: #e5faff;">Style</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Order</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Country</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Date</th>
                                                                                <th scope="col" style="background-color: #e5faff;" v-if="inputField.buyer==49">Store Location</th>
                                                                                <th scope="col" style="background-color: #e5faff;">PO NO</th>
                                                                                <th scope="col" style="background-color: #e5faff;">PO Qty</th>
                                                                                <th scope="col" style="width: 5% !important; background-color: #e5faff;">
                                                                                    <input v-if="po_data.length != 0" type="checkbox" v-model="po_all_check" @change="checkAll()" :id="'checkAll'" />
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr v-if="po_data.length != 0" v-for="( po, index ) in filteredPoData" :key="index">
                                                                                <td>{{ po.stl_no}}</td>
                                                                                <td>{{ po.order_code}}</td>
                                                                                <td>{{ po.po_delivery_country !=null?data.getCountry[po.po_delivery_country]:'' }}</td>
                                                                                <td>{{ po.clr_id !=null?data.getColor[po.clr_id]:'' }}</td>
                                                                                <td>{{ po.po_ex_fty}}</td>
                                                                                <td v-if="inputField.buyer==49">{{ po.country_address?po.country_address.split(",")[1]:''}}</td>
                                                                                <td>{{ po.po_no }}</td>
                                                                                <td>{{ po.po_qty }}</td>
                                                                                <td>
                                                                                    <input type="checkbox" v-model="select_po_data" :id="'po-'+index" :value="po" @change="selectedPo()" />
                                                                                </td>
                                                                            </tr>
                                                                            <tr v-if="po_data.length == 0">
                                                                                <td colspan="9" v-if="inputField.buyer==49">No Record Found</td>
                                                                                <td colspan="9" v-else>No Record Found</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 text-center">
                                                                <form enctype="multipart/form-data">
                                                                    <div class="row">
                                                                        <div class="col-12 pb-0">
                                                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                                <input type="date" class="form-control" id="good_handover_date" v-model="fields.good_handover_date" placeholder="Good Handover Date" autocomplete="off" />
                                                                                <label for="good_handover_date">Good Handover Date</label>
                                                                                <small v-if="errors.good_handover_date" class="text-danger">{{ errors.good_handover_date[0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 pb-0">
                                                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                                <input type="text" class="form-control" id="shipping_name" v-model="fields.shipping_name" placeholder="Shipping Name" autocomplete="off" />
                                                                                <label for="shipping_name">Shipping Name</label>
                                                                                <small v-if="errors.shipping_name" class="text-danger">{{ errors.shipping_name[0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 pb-0">
                                                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                                <input type="text" class="form-control" id="shipping_line" v-model="fields.shipping_line" placeholder="Shipping Line" autocomplete="off" />
                                                                                <label for="shipping_line">Shipping Line</label>
                                                                                <small v-if="errors.shipping_line" class="text-danger">{{ errors.shipping_line[0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                                <input type="number" class="form-control" id="booking_qty" v-model="fields.booking_qty" placeholder="Booking Qty" autocomplete="off" readonly />
                                                                                <label for="booking_qty">Booking Qty</label>
                                                                                <small v-if="errors.booking_qty" class="text-danger">{{ errors.booking_qty[0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                                <input type="numer" class="form-control" id="total_po" v-model="fields.total_po" placeholder="Total PO Qty" autocomplete="off" readonly />
                                                                                <label for="total_po">Total PO</label>
                                                                                <small v-if="errors.total_po" class="text-danger">{{ errors.total_po[0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mr-3">
                                                                            <div class="col-12">
                                                                                <div class="form-group text-center pull-right">
                                                                                    <button type="button" class="btn btn-success btn-sm" @click="save"><i class="fa fa-floppy-o"></i> Save</button>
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
        name: "poWiseVesselBooking",
        data() {
            return {
                url: window.location.origin,
                resultData: null,
                enableReport: false,
                increment: 1,
                searchValue: "",
                vesselBookingModal: false,
                dialogDelete: false,
                dialog: false,
                dialogEdit: false,
                dialogView: false,
                modalType: "Add",
                modalTitle: "",
                po_data: [],
                select_po_data: [],
                line_status:0,
                fields: {
                    good_handover_date: "",
                    shipping_name: "",
                    shipping_line: "",
                    booking_qty: "",
                    total_po: "",
                },
                fieldsEdit: {
                    good_handover_date: "",
                    shipping_name: "",
                    shipping_line: "",
                    booking_qty: "",
                    total_po: "",
                },
                info: {
                    po_id: "",
                    po_no: "",
                    order_code: "",
                    po_delivery_date: "",
                    po_qty: "",
                    qty: "",
                },
                inputField: {
                    unit: null,
                    buyer: null,
                    date_type: "1",
                    week_no: "",
                    from_date: "",
                    to_date: "",
                    po_no: [],
                },
                po_all_check: false,

                inputFieldExcel: {
                    excel_from_date: "",
                    excel_to_date: "",
                },

                viewField: {
                    total_po: "",
                    booking_qty: "",
                    details: [],
                },
                editField: {
                    details: [],
                },

                poDetails: {
                    po_delivery_country: "",
                    clr_id: "",
                    po_no: "",
                    po_qty: "",
                    line_no:"",
                    line_status:0,
                    booking_no: "",
                    good_handover_date: "",
                    line_booking_no:[{
                        key:'',
                        value:''
                    }]
                },
                line_status:[{'key':0,'value':'Without Line'},{'key':1,'value':'With Line'}],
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
                        value: "unit",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Buyer",
                        value: "buyer",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Country",
                        value: "country",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "PO No",
                        value: "po.po_no",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "PO Ex-factory Date",
                        value: "po_ex_fty",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Good Handover Date",
                        value: "vessel_booking.good_handover_date",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shipping Name",
                        value: "vessel_booking.shipping_name",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shipping Line",
                        value: "vessel_booking.shipping_line",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "PO Qty",
                        value: "po.po_qty",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Booking No",
                        value: "booking_no",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Booking Date",
                        value: "booking_date",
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
                filteredData:[],
                errors: {},
            };
        },
        props: ["data"],
        watch: {
            // "inputFieldExcel.excel_from_date": function () {
              
            //    if (this.inputFieldExcel.excel_from_date === "") {
            //         $.notify("From date is required", "error");
            //         this.inputFieldExcel.excel_to_date = null;
            //     } else if (this.inputFieldExcel.excel_from_date && this.inputFieldExcel.excel_to_date) {
            //         if (Date.parse(this.inputFieldExcel.excel_to_date) < Date.parse(this.inputFieldExcel.excel_from_date)) {
            //             $.notify("To date must be greater than or equal from date", "error");
            //             self.enableReport = false;
            //         } else {

            //             var startDate = new Date(this.inputFieldExcel.excel_from_date);
            //             var endDate = new Date(this.inputFieldExcel.excel_to_date);
            //             var filterData = this.tableData;

            //             this.filteredData = filterData.filter(a => {
            //                    console.log(a.vessel_booking.good_handover_date,'Hi...');
            //                    var date = new Date(a.vessel_booking.good_handover_date);
            //                    if(date >= startDate && date <= endDate){
            //                     return a;
            //                    }
                                
            //                     });

            //         }
            //     }
            // },
        },

        created() {
            this.resultData = this.data;
            this.tableData = this.data.vesselBooking;
            this.filteredData = this.tableData;
            // console.log (this.tableData[0]);
            // current week number calculation
            let currentDate = new Date();
            let startDate = new Date(currentDate.getFullYear(), 0, 1);
            let days = Math.floor((currentDate - startDate) / (24 * 60 * 60 * 1000));
            let weekNumber = Math.ceil(days / 7);
        },
        computed: {
            filteredPoData: function () {
                let filteredPo = this.po_data;
                if (this.searchValue && this.searchValue.lenght != 0) {
                    filteredPo = filteredPo.filter((value) => {
                        return (
                            value.stl_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                            value.order_code?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                            value.po_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                            this.data.getCountry[value.po_delivery_country]?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                            this.data.getColor[value.clr_id]?.toLowerCase().includes(this.searchValue.toLowerCase().trim())
                        );
                    });
                }
                return filteredPo;
            },
        },
        methods: {
            setExcelFromDate() {
                this.inputFieldExcel.excel_to_date = null;
                this.enableReport = false;
                this.filteredData = this.tableData;
            },
            setExcelToDate() {
                let self = this;
                if (this.inputFieldExcel.excel_from_date === "") {
                    $.notify("From date is required", "error");
                    this.inputFieldExcel.excel_to_date = null;
                    this.filteredData = this.tableData;
                } else if (this.inputFieldExcel.excel_from_date && this.inputFieldExcel.excel_to_date) {
                    if (Date.parse(this.inputFieldExcel.excel_to_date) < Date.parse(this.inputFieldExcel.excel_from_date)) {
                        $.notify("To date must be greater than or equal from date", "error");
                        self.enableReport = false;
                        this.filteredData = this.tableData;
                    } else {

                        var query = $.param(self.inputFieldExcel);
                        self.enableReport = true;
                        self.urldata = this.url + "/commercial/export/excel?" + query;
                        var startDate = new Date(this.inputFieldExcel.excel_from_date);
                        var endDate = new Date(this.inputFieldExcel.excel_to_date);

                        this.filteredData = this.tableData.filter(a => {
                               console.log(a.vessel_booking.good_handover_date,'Hi...');
                               var date = new Date(a.vessel_booking.good_handover_date);
                               if(date >= startDate && date <= endDate)
                               {
                               console.log(a);
                               return a;
                            }
                              
                               }
                            );
                            console.log(this.filteredData);
                    }
                }
            },
            closeModel() {
                this.fields = {
                    good_handover_date: new Date().toJSON().slice(0, 10).replace(/-/g, "-"),
                    shipping_name: "",
                    shipping_line: "",
                    booking_qty: 0,
                    total_po: 0,
                };
                (this.info = {
                    po_id: "",
                    po_no: "",
                    order_code: "",
                    po_delivery_date: "",
                    po_qty: "",
                    qty: "",
                }),
                    (this.inputField = {
                        unit: null,
                        buyer: null,
                        date_type: "1",
                        week_no: "",
                        from_date: "",
                        to_date: "",
                        po_no: [],
                    }),
                    (this.poDetails= {
                    po_delivery_country: "",
                    clr_id: "",
                    po_no: "",
                    po_qty: "",
                    line_no:"",
                    line_status:0,
                    booking_no: "",
                    good_handover_date: "",
                    line_booking_no:[{
                        key:'',
                        value:''
                    }]
                }),
                    (this.po_data = []);
                this.select_po_data = [];

                this.vesselBookingModal = false;
                this.dialogEdit= false;
            },
            editVesselBooking(data, k) {
                this.poDetails.po_delivery_country = data.po.po_delivery_country;
                    this.poDetails.clr_id = data.po.clr_id;
                    this.poDetails.po_no = data.po.po_no;
                    this.poDetails.po_qty = data.po.po_qty;
                    this.poDetails.booking_no = data.booking_no;
                    this.poDetails.line_status = parseInt(data.line_status);

                    if(data.line_booking_no != null)
                    {
                        this.poDetails.line_booking_no = data.line_booking_no;
                    }
                   
                
                this.poDetails.good_handover_date = data.vessel_booking.good_handover_date;
                this.fields.id = data.id;
                this.fields.index = k;
                this.dialogEdit = true;
            },
            addVesselBooking() {
                this.fields = {
                    good_handover_date: new Date().toJSON().slice(0, 10).replace(/-/g, "-"),
                    shipping_name: "",
                    shipping_line: "",
                    booking_qty: 0,
                    total_po: 0,
                };
                this.vesselBookingModal = true;
                this.modalType = "Add";
                this.modalTitle = `Vessel Booking`;
            },
            viewVesselBooking(data, k) {
                this.viewField.total_po = data.total_po;
                this.viewField.booking_qty = data.booking_qty;
                this.viewField.details = data.vessel_booking_details;
                this.dialogView = true;
            },
            deleteVesselBooking(data, k) {
                this.dialogDelete = true;
                this.fields.id = data.id;
                this.fields.booking_no = data.booking_no;
                this.fields.index = k;
            },
            deleteConfirm() {
                try {
                    axios.delete("/commercial/export/vessel_booking/" + this.fields.id).then((response) => {
                        if (response.data.type === "success") {
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.message, response.data.type);
                    });
                } catch (e) {
                    console.log(e);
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
                    if (Date.parse(this.inputField.to_date) < Date.parse(this.inputField.from_date)) {
                        $.notify("To date must be greater than or equal from date", "error");
                    }
                }
            },
            generate() {
                if (!this.inputField.buyer) {
                    $.notify("Buyer is required", "error");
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
                                po_no: this.inputField.po_no,
                            },
                        })
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.fields = {
                                    good_handover_date: new Date().toJSON().slice(0, 10).replace(/-/g, "-"),
                                    shipping_name: "",
                                    shipping_line: "",
                                    booking_qty: 0,
                                    total_po: 0,
                                };
                                this.po_all_check = false;
                                this.po_data = [];
                                this.po_data = response.data.value;
                                if (response.data.value.length == 0) {
                                    $.notify("No Record Find", "error");
                                }
                            } else {
                                this.po_data = [];
                                this.closeModel();
                            }
                        });
                }
            },
            checkAll() {
                if (this.po_all_check) {
                    this.select_po_data = [];
                    Object.values(this.po_data).forEach((item) => {
                        item.checked = "1";
                        this.select_po_data.push(item);
                    });
                } else {
                    Object.values(this.po_data).forEach((item) => {
                        item.checked = "0";
                    });
                    this.select_po_data = [];
                }
                this.selectedPOSum();
            },
            selectedPo() {
                if (Object.values(this.po_data).length == Object.values(this.select_po_data).length) {
                    this.po_all_check = true;
                } else {
                    this.po_all_check = false;
                }
                this.selectedPOSum();
            },
            selectedPOSum() {
                this.fields.booking_qty = 0;
                this.fields.total_po = 0;
                Object.values(this.select_po_data).forEach((item) => {
                    this.fields.booking_qty = parseInt(parseInt(this.fields.booking_qty) + parseInt(item.po_qty));
                    this.fields.total_po = parseInt(parseInt(this.fields.total_po) + parseInt(1));
                });
            },
            save() {
                if (!this.fields.good_handover_date) {
                    $.notify("Good handover Date is required", "error");
                } else if (!this.fields.shipping_name) {
                    $.notify("Shipping Name is required", "error");
                } else if (!this.fields.shipping_line) {
                    $.notify("Shipping line is required", "error");
                } else if (this.fields.booking_qty == 0) {
                    $.notify("Booking qty is required", "error");
                } else if (this.fields.total_po == 0) {
                    $.notify("Total PO is required", "error");
                } else {
                    const config = {
                        headers: {
                            "content-type": "multipart/form-data",
                        },
                    };
                    let formData = new FormData();
                    formData.append("booking", JSON.stringify(this.fields));
                    formData.append("po", JSON.stringify(this.select_po_data));
                    formData.append("inputField", JSON.stringify(this.inputField));
                    this.errors = {};
                    axios.post("/commercial/export/vessel_booking", formData, config).then((response) => {
                        console.log(this.filteredData);
                        if (response.data.status === true) {
                            window.location.reload();
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                }
            },
            update() {
                try {
                    axios.patch("/commercial/export/po_wise_booking/" + this.fields.id, this.poDetails).then((response) => {
                        var k = this.fields.index;
                        if (response.data.status === true) {
                            this.filteredData[k].booking_no = response.data.value.booking_no;
                            this.filteredData[k].key_value = response.data.value.key_value;
                            this.filteredData[k].line_status = response.data.value.line_status;
                            this.filteredData[k].vessel_booking.good_handover_date = response.data.value.vessel_booking.good_handover_date;
                            this.dialogEdit = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            addLineBooking() {
                this.poDetails.line_booking_no.push({key:'',value:''});
            },
            removeLineBooking(index) {
                console.log(index);
                if (this.poDetails.line_booking_no.length !== 1) {
                    this.poDetails.line_booking_no.splice(index, 1);
                }
            },
            poFiltter(){

                axios
                        .get("/commercial/export/po_data_filter", {
                            params: {
                                buyer: this.inputField.buyer,
                            },
                        })
                        .then((response) => {
                            this.resultData.po_list =  Object.values(response.data);
                        });

            }

        },
    };
</script>
<style scoped>
    .vs__search,
    .vs__search:focus {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background: none;
        border: 1px solid transparent;
        border-left: none;
        box-shadow: none;
        color: var(--vs-search-input-color);
        flex-grow: 1;
        font-size: var(--vs-font-size);
        line-height: var(--vs-line-height);
        margin: 4px 0 0;
        max-width: 100%;
        outline: none;
        padding: 0 7px;
        width: 0;
        z-index: 1;
        height: 20px;
    }
    td {
        white-space: nowrap !important;
    }
</style>
