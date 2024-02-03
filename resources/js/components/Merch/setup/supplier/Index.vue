<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button v-if="attributes.add" class="btn btn-primary btn-sm" @click="addSupplier"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Supplier List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify"
                                            v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body ">

                                    <v-data-table
                                    :headers="headers"
                                    :options.sync="options"
                                    :items="filteredData"
                                    :items-per-page="10"
                                    :search="search"
                                    :server-items-length="totalDesserts"
                                    :loading="loading"
                                    class="elevation-2"
                                    >

                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) +1 }}
                                    </template>
                                    <template #item.status="{ item }" v-if="attributes.status_edit">
                                        <a v-if="item.status == 0" data-toggle="tooltip" data-placement="top" data-original-title="Inactive" @click="statusChange(item, tableData.indexOf(item))">
                                                <i class="lar la-times-circle text-red f-25"></i>
                                        </a>
                                        <a v-if="item.status == 1" data-toggle="tooltip" data-placement="top" data-original-title="Active" @click="statusChange(item, tableData.indexOf(item))">
                                                <i class="las la-check-circle text-green f-25"></i>
                                         </a>
                                    </template>
                                    <template #item.status="{ item }" v-else>
                                        <a v-if="item.status == 0" data-toggle="tooltip" data-placement="top" data-original-title="Inactive">
                                                <i class="lar la-times-circle text-red f-25"></i>
                                        </a>
                                        <a v-if="item.status == 1" data-toggle="tooltip" data-placement="top" data-original-title="Active">
                                                <i class="las la-check-circle text-green f-25"></i>
                                         </a>
                                    </template>
                                    <template v-slot:item.actions="{ item }">
                                        <a v-if="attributes.edit" class='btn btn-xs btn-primary text-white'  @click="editItem(item, tableData.indexOf(item))" ><i class="fa fa-edit"></i></a>
                                        <!-- <a  class='btn btn-xs btn-warning text-white'  @click="viewItem(item)" ><i class="fa fa-eye"></i></a> -->
                                        <!-- <a  class='btn btn-xs btn-danger text-white'  @click="deleteItem(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a> -->
                                    </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <div id="right_modal_item" v-if="supplierModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="supplierModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close"  @click="supplierModal=false" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="stepwizard">
                                            <div class="stepwizard-row setup-panel require-section"
                                                id="top-tabbar-vertical-section">
                                                <div id="user" class="wizard-step" :class="step1 === true ? 'active' : ''">
                                                    <a  class="btn" :class="step1 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-address-book"></i><span>Basic</span>
                                                    </a>
                                                </div>
                                                <div id="document" class="wizard-step"  :class="step2 === true ? 'active' : ''">
                                                    <a  class="btn btn-default" :class="step2 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-id-card-o"></i><span>Address</span>
                                                    </a>
                                                </div>
                                                <div id="confirm" class="wizard-step" :class="step3 === true ? 'active' : ''">
                                                    <a  class="btn btn-default" :class="step3 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-envelope"></i><span>Contact Person</span>
                                                    </a>
                                                </div>
                                                <div id="confirm" class="wizard-step" :class="step4 === true ? 'active' : ''">
                                                    <a class="btn btn-default" :class="step4 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-university"></i><span>Bank Account</span>
                                                    </a>
                                                </div>
                                                <div id="user" class="wizard-step" :class="step5 === true ? 'active' : ''">
                                                    <a class="btn btn-default" :class="step5 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-sitemap"></i><span>Item</span>
                                                    </a>
                                                </div>
                                                <div id="user" class="wizard-step" :class="step6 === true ? 'active' : ''">
                                                    <a class="btn btn-default" :class="step6 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-leanpub"></i><span>Ledgers</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-9">
                                        <form  enctype="multipart/form-data">
                                            <div class="row setup-content" id="basic-info" v-if="step1" style="">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Organization Information:
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-3 p-1" v-if="attributes.supplier_name_edit">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_name" v-model="fields.sup_name"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label for="name">Name</label>
                                                                        <small v-if="errors.sup_name" class="text-danger">{{ errors.sup_name[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1" v-else>
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_name" v-model="fields.sup_name"
                                                                            placeholder="Name" autocomplete="off" readonly/>
                                                                        <label for="name">Name</label>
                                                                        <small v-if="errors.sup_name" class="text-danger">{{ errors.sup_name[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="Phone" v-model="fields.phone"
                                                                            placeholder="Phone" autocomplete="off" />
                                                                        <label for="o_i_phone">Phone</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_mobile"
                                                                            v-model="fields.mobile"
                                                                            placeholder="format: 01700000000"
                                                                            autocomplete="off" />
                                                                        <label for="o_i_mobile">Mobile No</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="
                                                                        form-group
                                                                        has-float-label
                                                                        select-search-group
                                                                    " style="margin-bottom: 0px">
                                                                        <input type="email" class="form-control"
                                                                            id="email" v-model="fields.sup_email"
                                                                            placeholder="email" autocomplete="off" />
                                                                        <label class="email"
                                                                            for="o_i_email">Email</label>
                                                                            <small v-if="errors.sup_email" class="text-danger">{{ errors.sup_email[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_tin" v-model="fields.tin"
                                                                            placeholder="tin" autocomplete="off" />
                                                                        <label for="o_i_tin">Tin</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_trade" v-model="fields.trade"
                                                                            placeholder="trade" autocomplete="off" />
                                                                        <label for="o_i_trade">Trade</label>
                                                                        <small v-if="errors.trade" class="text-danger">{{ errors.trade[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_bin" v-model="fields.bin"
                                                                            placeholder="bin" autocomplete="off" />
                                                                        <label for="o_i_bin">Bin</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_vat" v-model="fields.vat"
                                                                            placeholder="vat" autocomplete="off" />
                                                                        <label for="o_i_vat">Vat</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="website" v-model="fields.website"
                                                                            placeholder="website" autocomplete="off" />
                                                                        <label for="website">Website</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="city" v-model="fields.tenor_day"
                                                                            placeholder="Tenor day" autocomplete="off" />
                                                                        <label for="tenor_day">Tenor Day</label>
                                                                        <small v-if="errors.tenor_day" class="text-danger">{{ errors.tenor_day[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-required has-float-label" style="margin-bottom: 0px">
                                                                        <v-select v-model="fields.sup_type" :options="types" id="sup_type">
                                                                        </v-select>
                                                                        <label for="sup_type">Type</label>
                                                                        <small v-if="errors.sup_type" class="text-danger">{{ errors.sup_type[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-required has-float-label" style="margin-bottom: 0px">
                                                                        <v-select v-model="fields.cnt_id" :options="countryList" label="cnt_name" :reduce="country=>country.cnt_id" id="country">
                                                                        </v-select>
                                                                        <label for="country">Country</label>
                                                                        <small v-if="errors.cnt_id" class="text-danger">{{ errors.cnt_id[0] }}</small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="mb-1 border-left-heading">
                                                                        Owner Information:
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="owner_name"
                                                                            v-model="fields.owner_name"
                                                                            placeholder="Owner Name"
                                                                            autocomplete="off" />
                                                                        <label for="owner_name">Owner Name</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="owner_nid" v-model="fields.owner_nid"
                                                                            placeholder="Owner NID"
                                                                            autocomplete="off" />
                                                                        <label for="owner_nid">Owner NID</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="owner_contact"
                                                                            v-model="fields.owner_contact"
                                                                            placeholder="Owner Contact No"
                                                                            autocomplete="off" />
                                                                        <label for="owner_contact">Contact No</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="file" class="form-control"
                                                                            id="owner_photo1"
                                                                            v-on:change="onPhotoChange"
                                                                            placeholder="Owner Photo"
                                                                            autocomplete="off" />
                                                                        <label class="owner_photo"
                                                                            for="owner_photo1">Photo</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row pb-5">
                                                                <div class="col-12">
                                                                    <h3 class="mb-1 border-left-heading">
                                                                        Terms & Conditions:
                                                                    </h3>
                                                                </div>
                                                                <div class="col-12 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                                        style="margin-bottom: 0px">
                                                                                        <editor v-model="fields.terms_conditions"
                                                                                                    api-key="3ph1nqg7lqyxipz839b0mv0hd8e9n7cmjx0bvk3qpxmccyrv"
                                                                                                    :init="{
                                                                                                        height: 500,
                                                                                                        menubar: false,
                                                                                                        plugins: [
                                                                                                        'advlist autolink lists link charmap print preview anchor',
                                                                                                        'searchreplace visualblocks code fullscreen',
                                                                                                        'insertdatetime media table paste code help wordcount','table advtable tableofcontents'
                                                                                                        ],
                                                                                                        toolbar:
                                                                                                        'undo redo | formatselect | bold italic backcolor | \
                                                                                                        alignleft aligncenter alignright alignjustify | \
                                                                                                        bullist numlist outdent indent | removeformat | help | table tableofcontents'
                                                                                                    }"
                                                                                                    />
                                                                                <!-- <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="fields.terms_conditions_one"
                                                                                   ></textarea> -->
                                                                        <label for="address">Terms & Conditions</label>
                                                                        <small v-if="errors.terms_conditions" class="text-danger">{{ errors.terms_conditions[0] }}</small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="mb-1 border-left-heading">
                                                                        Payment Terms:
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="item_section">
                                                                        <table class="
                                                            table
                                                            table-bordered
                                                            table-hover
                                                            table-fixed
                                                            table-head
                                                            " id="itemList">
                                                                            <thead>
                                                                                <tr class="text-center active">
                                                                                    <th width="2%">
                                                                                        <button type="button" class="btn btn-xs btn-success text-white"
                                                                                            @click="addPaymentTermRow">
                                                                                            <i class="ace-icon fa fa-plus"></i>
                                                                                        </button>
                                                                                    </th>
                                                                                    <th width="110"
                                                                                        class="vertical-align">
                                                                                        Payment Term
                                                                                    </th>
                                                                                    <th width="70"
                                                                                        class="vertical-align">
                                                                                        Payment Percent
                                                                                    </th>
                                                                                    <th width="70"
                                                                                        class="vertical-align">
                                                                                        Day Duration
                                                                                    </th>
                                                                                    <th width="80"
                                                                                        class="vertical-align">
                                                                                        Type
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody class="xyz-body">
                                                                                <tr v-for="(item, k) in fields.payment_term"
                                                                                    :key="k" class="text-center active">
                                                                                    <td>
                                                                                        <button type="button" v-if="k !== 0"
                                                                                            class="btn btn-xs btn-danger text-white"
                                                                                            @click="removePaymentTermRow(k)">
                                                                                            <i
                                                                                                class="ace-icon fa fa-trash"></i>
                                                                                        </button>
                                                                                    </td>
                                                                                    <td>
                                                                                        <!-- <div class="form-group has-required has-float-label" style="margin-bottom: 0px"> -->
                                                                        <v-select v-model="item.term" :options="paymentTermList" label="term" :reduce="term=>term.id" @input="setPaymentTermValue(k)" :id="'term' + k">
                                                                        </v-select>
                                                                        <!-- <label for="country">Country</label>
                                                                    </div> -->
                                                                                        <!-- <input type="text"
                                                                                            class="form-control"
                                                                                            :id="'term' + k"
                                                                                            v-model="item.term"/> -->
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="phone"
                                                                                            class="form-control"
                                                                                            :id="'payment_percent' + k"
                                                                                            v-model="item.percentage"
                                                                                            placeholder="Payment Percent"
                                                                                            autocomplete="off" />
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            :id="'day_duration' + k"
                                                                                            v-model="item.days"
                                                                                            placeholder="Day Duration"
                                                                                            autocomplete="off" />
                                                                                    </td>
                                                                                    <td>
                                                                                        <v-select v-model="item.type" :options="payment_type" label="value" :reduce="type=>type.key" :id="'type' + k">
                                                                        </v-select>
                                                                                        <!-- <input type="text"
                                                                                            class="form-control"
                                                                                            :id="'type' + k"
                                                                                            v-model="item.type"
                                                                                            placeholder="Type"
                                                                                            autocomplete="off" /> -->
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-md-12 pt-3">
                                                            <button class="btn btn-success btn-sm pull-left text-white" type="button" @click="modalType === 'Add' ? save() : update() ">
                                                                <i class="fa fa-save"></i>
                                                                Save Now
                                                            </button>
                                                            &nbsp; &nbsp;
                                                            <button class="
                                                                btn btn-primary
                                                                nextBtn
                                                                btn-sm
                                                                pull-right
                                                                btn-sm text-white
                                                            " type="button" @click="nextStep(2)">
                                                                Continue
                                                                <i class="las la-angle-double-right f-18"></i>
                                                            </button>
                                                        </div>
                                                </div>
                                            </div>
                                            <div class="row setup-content" id="address" v-if="step2">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">

                                                            <div class="row" v-for="(address,i) in fields.supllier_address" :key="i">
                                                                <div class="col-md-10">
                                                                    <div class="row">
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="address_type"
                                                                                    v-model="address.type"
                                                                                    placeholder="Address Type" autocomplete="off" />
                                                                                <label for="address_type">Address Type</label>
                                                                                <small v-if="errors[`supllier_address.${i}.type`]" class="text-danger">{{ errors[`supllier_address.${i}.type`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="road"
                                                                                    v-model="address.road"
                                                                                    placeholder="Road" autocomplete="off" />
                                                                                <label for="road">Road</label>
                                                                                <!-- <small v-if="errors[`supllier_address.${i}.road`]" class="text-danger">{{ errors[`supllier_address.${i}.road`][0] }}</small> -->
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="village"
                                                                                    v-model="address.village"
                                                                                    placeholder="Village" autocomplete="off" />
                                                                                <label for="village">Village</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="city"
                                                                                    v-model="address.city"
                                                                                    placeholder="City" autocomplete="off" />
                                                                                <label for="city">City</label>
                                                                                <small v-if="errors[`supllier_address.${i}.city`]" class="text-danger">{{ errors[`supllier_address.${i}.city`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control" id="zip"
                                                                                    v-model="address.zip"
                                                                                    placeholder="Zip" autocomplete="off" />
                                                                                <label for="zip">Zip</label>
                                                                                <small v-if="errors[`supllier_address.${i}.zip`]" class="text-danger">{{ errors[`supllier_address.${i}.zip`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <v-select v-model="address.country_id" :options="countryList" label="cnt_name" :reduce="country=>country.cnt_id" id="country">
                                                                        </v-select>
                                                                                <label for="country">Country</label>
                                                                                <small v-if="errors[`supllier_address.${i}.country`]" class="text-danger">{{ errors[`supllier_address.${i}.country`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 p-1">
                                                                            <div class="form-group has-float-label  has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="address.address"></textarea>
                                                                                <label for="address">Address</label>
                                                                                <small v-if="errors[`buyer_address.${i}.address`]" class="text-danger">{{ errors[`buyer_address.${i}.address`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeAddressRow(i)">
                                                                        <i
                                                                            class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <button type="button" class="btn btn-xs btn-success text-white"
                                                                                            @click="addAddressRow">
                                                                                            <i class="ace-icon fa fa-plus"></i>
                                                                                        </button>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"  @click="modalType === 'Add' ? save() : update() ">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        
                                                        <button class="btn btn-primary nextBtn btn-sm text-white pull-right"
                                                            type="button" @click="nextStep(3)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>
                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
                                                            type="button" @click="backStep(1)">
                                                            <i class="las la-angle-double-left f-18"></i> Back
                                                            
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row setup-content" id="contact_person" v-if="step3">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">
                                                            <div class="row">
                                                                <div class="col-8 p-1 d-flex justify-content-between" v-for="(contact_person,i) in fields.supllier_contact_person" :key="i">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'contact'+i"
                                                                            v-model="contact_person.scp_details"
                                                                            placeholder="name" autocomplete="off" />
                                                                        <label :for="'contact'+i">Contact Person Name</label>
                                                                        <small v-if="errors[`supllier_contact_person.${i}.scp_details`]" class="text-danger">{{ errors[`supllier_contact_person.${i}.scp_details`][0] }}</small>
                                                                    </div>
                                                                    <div class="form-group mx-3 has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'contact_no'+i"
                                                                            v-model="contact_person.contact_no"
                                                                            placeholder="contact no" autocomplete="off" />
                                                                        <label :for="'contact_no'+i">Contact No.</label>
                                                                        <small v-if="errors[`supllier_contact_person.${i}.contact_no`]" class="text-danger">{{ errors[`supllier_contact_person.${i}.contact_no`][0] }}</small>
                                                                    </div>
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeContactRow(i)">
                                                                        <i
                                                                            class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <button type="button" class="btn btn-xs btn-success text-white"
                                                                                            @click="addContactRow">
                                                                                            <i class="ace-icon fa fa-plus"></i>
                                                                                        </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center pull-left text-white"
                                                            type="button"  @click="modalType === 'Add' ? save() : update() ">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        
                                                        <button class="btn btn-primary nextBtn btn-sm pull-right btn-sm text-white"
                                                            type="button" @click="nextStep(4)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>
                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
                                                            type="button" @click="backStep(2)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row setup-content" id="bank_account" v-if="step4">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="mb-1 border-left-heading">
                                                                        Bank Account:
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                            <div class="row pb-5">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="associate-name"
                                                                            v-model="fields.supllier_bank_account.account_name"
                                                                            placeholder="Account Name"
                                                                            autocomplete="off" />
                                                                        <label for="associate-name">Account Name</label>
                                                                        <small v-if="errors.account_name" class="text-danger">{{ errors.account_name[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="account_no"
                                                                            v-model="fields.supllier_bank_account.account_no"
                                                                            placeholder="Account Number"
                                                                            autocomplete="off" />
                                                                        <label for="account_no">Account Number</label>
                                                                         <small v-if="errors.account_no" class="text-danger">{{ errors.account_no[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select v-model="fields.supllier_bank_account.bank_id" @input="branchList()" :options="bankList"  label="bank_name" :reduce="bank=>bank.id" placeholder="Select bank" class="wd100"></v-select>
                                                                        <label class="bank_id" for="bank_id">Bank Name</label>
                                                                             <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select v-model="fields.supllier_bank_account.bank_branch_id" :options="bankBranchList"  label="branch_name" :reduce="branch=>branch.id" placeholder="Select branch" class="wd100"></v-select>
                                                                        <label class="branch"
                                                                            for="branch">Branch</label>
                                                                             <!-- <small v-if="errors.branch" class="text-danger">{{ errors.branch[0] }}</small> -->
                                                                    </div>
                                                                </div>
                                                                <!-- <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="Photo" v-model="fields.supllier_bank_account.bank_name"
                                                                            placeholder="Bank Name"
                                                                            autocomplete="off" />
                                                                        <label class="gender" for="gender">Bank
                                                                            Name</label>
                                                                             <small v-if="errors.bank_name" class="text-danger">{{ errors.bank_name[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="Photo" v-model="fields.supllier_bank_account.branch"
                                                                            placeholder="Bank Name"
                                                                            autocomplete="off" />
                                                                        <label class="gender"
                                                                            for="gender">Branch</label>
                                                                             <small v-if="errors.branch" class="text-danger">{{ errors.branch[0] }}</small>
                                                                    </div>
                                                                </div> -->
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select v-model="fields.supllier_bank_account.currency_id" :options="currencyList"  label="currency_name" :reduce="currency=>currency.id" placeholder="Select Currency" class="wd100">

                                                                </v-select>
                                                                    
                                                                        <label class="currency"
                                                                            for="currency">Currency</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="file" class="form-control"
                                                                            id="bank_guarantee" ref="file2"
                                                                            v-on:change="onBankGuaranteeChange"
                                                                            placeholder="bank_guarantee"
                                                                            autocomplete="off" />
                                                                        <label class="bank_guarantee"
                                                                            for="bank_guarantee">Bank Guarantee</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"  @click="modalType === 'Add' ? save() : update() ">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        
                                                        <button class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(5)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
                                                            type="button" @click="backStep(3)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row setup-content" id="item_add" v-if="step5"
                                                style="overflow: scroll; overflow-x: hidden; height: 350px">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="mb-1 border-left-heading">Item:</h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12 form-check" v-for="(item,i) in itemList"
                                                                    :key="i">
                                                                    <input type="checkbox" v-model="fields.supplier_item"
                                                                        :id="'item-' + item.mcat_id" :value="item.mcat_id" />
                                                                    <span class="checkbox-label">{{ item.mcat_name }}</span>
                                                                    <br />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"  @click="modalType === 'Add' ? save() : update() ">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        <button class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(6)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>
                                                        <!-- <button class="btn btn-success btn-sm pull-left text-white" type="button" @click="modalType === 'Add' ? save() : update() ">
                                                            <i class="fa fa-save"></i> Save and Confirm
                                                        </button> -->
                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="backStep(4)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row setup-content" id="ledger" v-if="step6"
                                                style="overflow: scroll; overflow-x: hidden; height: 350px">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="mb-1 border-left-heading">Ledgers:</h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group has-float-label">
                                                                        <v-select
                                                                            v-model="fields.payable_account_id"
                                                                            :options="payable_account" label="value" 
                                                                            :reduce="(acc) => acc.id"
                                                                            :selectable="acc => acc.selectable"
                                                                            placeholder="Select Payable Account..."
                                                                        />
                                                                        <label for="payable_account">Payable Account:</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="form-group has-float-label">
                                                                        <v-select
                                                                            v-model="fields.advance_account_id"
                                                                            :options="advance_account" label="value" 
                                                                            :reduce="(acc) => acc.id"
                                                                            :selectable="acc => acc.selectable"
                                                                            placeholder="Select Advance Account..."
                                                                        />
                                                                        <label for="advance_account">Advance Account:</label>
                                                                    </div>
                                                                </div>
                                                                

                                                                <!-- <div class="col-md-12">
                                                                    <label for="payable_account_id"><strong>Payable Account:<span class="text-danger">&nbsp;*</span></strong></label>
                                                                    <div class="input-group input-group-md mb-3 d-" v-html="payable_account">
                                                                    </div>
                                                                </div> -->
                                                                <!-- <div class="col-md-12">
                                                                    <label for="advance_account_id"><strong>Advance Account:<span class="text-danger">&nbsp;*</span></strong></label>
                                                                    <div class="input-group input-group-md mb-3 d-" v-html="advance_account">
                                                                    </div>
                                                                </div> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm pull-left text-white" type="button" @click="modalType === 'Add' ? save() : update() ">
                                                            <i class="fa fa-save"></i> Save and Confirm
                                                        </button>
                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="backStep(5)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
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

        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"><h6 class="delete_title">Are you sure you want to delete <br> {{ fields.sup_name }}?</h6></v-card-title>
                <v-card-actions>
                <v-spacer></v-spacer>
                <button text @click="dialogDelete = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                <button text @click="deleteConfirm" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
        
         <!-- Start :: Journal Confirm Dialog Modal -->
         <div id="splTrack-modal" v-if="editStatusDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Edit Status</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                   
                                    <div class="col-12">
                                        <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                            <v-select
                                                v-model="fieldsConfirm.status"
                                                :options="statusList"
                                                label="value"
                                                :reduce="(status) => status.key"
                                                placeholder="Choose Status..."
                                            ></v-select>
                                            <label :for="'status'">Status</label>
                                        </div>
                                    </div>
                                 
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Confirm" class="btn btn-success btn-sm" @click="statusChangeMethod">Confirm</a>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Close" class="btn btn-danger btn-sm" @click="editStatusDialog = false">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Journal Confirm Dialog Modal -->
    </div>
</template>
<script>
import Editor from '@tinymce/tinymce-vue'
export default {
    name: "MerchSupplier",
    components: {
     'editor': Editor
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            options: {},
            supplierModal: false,
            dialogDelete: false,
            dialog: false,
            editStatusDialog:false,
            modalType:'Add',
            modalTitle:'',
            step1:true,
            step2:false,
            step3:false,
            step4:false,
            step5:false,
            step6:false,
            fieldsConfirm:{
              status:'',
              id:'',
              sup_name:'',
              index:''
            },
            fields: {
                id: "",
                cnt_id:"",
                sup_name:"",
                sup_email:"",
                sup_address:"",
                sup_type:"",
                tenor_day:"",
                phone:"",
                mobile:"",
                tin:"",
                trade:"",
                bin:"",
                vat:"",
                website:"",
                owner_name:"",
                owner_nid:"",
                owner_contact:"",
                terms_conditions:"",
                payment_term:[
                    {id:'',term:'', percentage:'', days:'', type:''}
                ],
                supllier_address: [
                    {id:'',mr_supplier_id:'',type:'',road:'',village:'',city:'',village:'',zip:'',country_id:'',address:''}
                ],
                supllier_contact_person:[
                    {scp_id:'',sup_id:'',scp_details:'',contact_no:''}
                ],
                supllier_bank_account:{id:'',mr_supplier_id:'',account_name:'',account_no:'',bank_id:'',bank_branch_id:'',currency_id:''},
                supplier_item:[],
                payable_account_id: '',
                advance_account_id: '',
            },
            
            bankList: [],
            bankBranchList:[],
            itemList: [],
            currencyList: [],
            countryList: [],
            paymentTermList:[],
            supplier_photo: "",
            bank_guarantee: "",
            types: ["Foreign", "Local"],
            search: "",
            statusList: [
                    { key: 1, value: "Active" },
                    { key: 0, value: "Inactive" }
                ],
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
                    text: "Name",
                    value: "sup_name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Email",
                    value: "sup_email",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Phone",
                    value: "phone",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Mobile",
                    value: "mobile",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier Type",
                    value: "sup_type",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Country",
                    value: "cnt_name",
                    align: "center",
                //   width: "25%",
                    filterable: false,
                    divider: true,
                },
                {
                    text: "Status",
                    value: "status",
                    align: "center",
                //   width: "20%",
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
            payment_type:[{'key':1,'value':'paid'},{'key':2,'value':'Due'}],
            errors:{},
            viewData:{},
            advance_account: [],
            payable_account: [],
        };
    },
    props: ["attributes"],
    created() {
        // this.tableData = this.attributes.suppliers;    
        this.itemList = this.attributes.items;    
        this.currencyList = this.attributes.currencies;    
        this.countryList = this.attributes.countries;    
        this.bankList = this.attributes.banks;  
        this.paymentTermList = this.attributes.payment_terms;    
    },
    watch: {
        options: {
            handler () {
              this.getDataLoad()
            },
            deep: true,
        },
        search() {
		this.getDataLoad();
	},
    },
    computed: {
        filteredData() {

            let conditions = [];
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
        getDataLoad(){
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options
            axios.get(this.url+'/merch/setup/supplier-list',{
                params: {
                    search: self.search,
                    columns: self.headers,
                    sortBy: sortBy[0],
                    sortDesc: sortDesc[0],
                    page: page,
                    itemsPerPage: itemsPerPage,
                },
            })
            .then(response => {
                // console.log(response.data);
                self.tableData = response.data.data;
                self.totalDesserts = response.data.total;
                self.loading = false
            })
            .catch(error => {
                $('.app-loader').hide();
                $.notify("Something wrong, please try again!", 'error');
                console.log(error)
            })
        },
        addSupplier()
        {
            this.fields= {
                id: "",
                cnt_id:"",
                sup_name:"",
                sup_email:"",
                sup_address:"",
                sup_type:"",
                tenor_day:"",
                phone:"",
                mobile:"",
                tin:"",
                trade:"",
                bin:"",
                vat:"",
                website:"",
                owner_name:"",
                owner_nid:"",
                owner_contact:"",
                terms_conditions:"",
                payment_term:[
                    {id:'',term:'', percentage:'', days:'', type:''}
                ],
                supllier_address: [
                    {id:'',mr_supplier_id:'',type:'',road:'',village:'',city:'',village:'',zip:'',country_id:'',address:''}
                ],
                supllier_contact_person:[
                    {scp_id:'',sup_id:'',scp_details:'',contact_no:''}
                ],
                supllier_bank_account:{id:'',mr_supplier_id:'',account_name:'',account_no:'',bank_id:'',bank_branch_id:'',currency_id:''},
                supplier_item:[],
                payable_account_id: '',
                advance_account_id: '',
            };
            this.advance_account= [];
            this.payable_account= [];
            this.bankBranchList = [];
            this.supplier_photo= "";
            this.bank_guarantee= "";
            this.supplierModal = true;
            this.step1=true;
            this.step2=false;
            this.step3=false;
            this.step4=false;
            this.step5=false;
            this.step6=false;
            this.modalType = 'Add';
            this.modalTitle = `Add New Supplier`;
            this.errors = {};
            try {
                axios.get('/merch/setup/supplier/create')
                    .then(response => {
                        if (response.data.status === true) {
                            this.payable_account = response.data.payable_account;
                            this.advance_account = response.data.advance_account;
                        } else {
                            $.notify(response.data.message, 'error');
                        }
                    })
            } catch (e) {
                console.log(e)
            }
        },

        branchList(){
            let bankList = this.bankList.filter((bank) => {
                return parseInt(bank.id) == parseInt(this.fields.supllier_bank_account.bank_id)
            });
            if(bankList.length)
            {
                this.bankBranchList = bankList[0].branches;
            }else{
                this.bankBranchList = [];
            }
            // console.log(this.bankBranchList);
  
        },
        onPhotoChange(e) {
            this.supplier_photo = e.target.files[0];
        },

        onBankGuaranteeChange(e) {
            this.bank_guarantee = e.target.files[0];
        },

        addPaymentTermRow()
        {
            this.fields.payment_term.push({id:'',term:'', percentage:'', days:'', type:''});
        },
        removePaymentTermRow(index)
        {
            if (this.fields.payment_term.length !== 1) {
                this.fields.payment_term.splice(index, 1);
            }
        },
        addAddressRow()
        {
            this.fields.supllier_address.push({id:'',mr_supplier_id:'',type:'',road:'',village:'',city:'',village:'',zip:'',country_id:'',address:''});
        },
        removeAddressRow(index)
        {
            if (this.fields.supllier_address.length !== 1) {
                this.fields.supllier_address.splice(index, 1);
            }
        },
        addContactRow()
        {
            this.fields.supllier_contact_person.push({scp_id:'',sup_id:'',scp_details:'',contact_no:''});
        },
        removeContactRow(index)
        {
            if (this.fields.supllier_contact_person.length !== 1) {
                this.fields.supllier_contact_person.splice(index, 1);
            }
        },
        setPaymentTermValue(i)
        {
            const term = this.fields.payment_term[i].term;
            const payment_term = this.paymentTermList.filter(item => item.id === term);
            if(payment_term.length > 0)
            {
                this.fields.payment_term[i].percentage = payment_term[0].percentage;
                this.fields.payment_term[i].days = payment_term[0].days;
                this.fields.payment_term[i].type = parseInt(payment_term[0].type);
            }
        },
        save()
        {
            // this.fields.advance_account_id = $("#advance_account_id :selected").val()||this.fields.advance_account_id;
            // this.fields.payable_account_id = $("#payable_account_id :selected").val()||this.fields.payable_account_id;
            const config = {
                headers: {
                'content-type': 'multipart/form-data',
                }
            }
            let formData = new FormData();
            formData.append('supplier_photo', this.supplier_photo);
            formData.append('authorization_letter', this.authorization_letter);
            formData.append('bank_guarantee', this.bank_guarantee);
            formData.append('supplier_info',JSON.stringify(this.fields));
            formData.append('step',JSON.stringify({
                step1:this.step1,
                step2:this.step2,
                step3:this.step3,
                step4:this.step4,
                step5:this.step5,
                step6:this.step6
            }));

            this.errors = {};
            axios.post("/merch/setup/supplier",formData, config)
                   .then((response) => {
                       if(response.data.status === true)
                       {
                            this.filteredData.unshift(response.data.value);
                            $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                            this.supplierModal=false;
                       }else{
                        this.errors = response.data.errors;
                        console.log(this.errors);
                       }
                   })
                   .catch(err => console.log(err));
        },

       // Route::get('supplier_status_change/{id}', 'SupplierController@statusChange');
       statusChange(data,k){
           this.fieldsConfirm.id = data.sup_id;
           
           this.fieldsConfirm.status = parseInt(data.status);
           this.fieldsConfirm.sup_name = data.sup_name;
           this.fieldsConfirm.index = k;
           this.editStatusDialog=true;
           
       },
        statusChangeMethod(){

            
            try{
                axios.patch("/merch/setup/supplier_status_change/"+this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    if(response.data.status === true)
                    {
                        this.filteredData[this.fieldsConfirm.index].status = response.data.value.status;
                        this.editStatusDialog=false;
                        $.notify('Successfully Status Updated !!', 'success');
                     }else{
                            $.notify('Something Worng..!!!', 'error');
                        }
                     
                    })
            } catch (e){
                console.log(e)
            }

        },
        editItem(data, k)
        {
             this.errors = {};
            try{
                axios.get('/merch/setup/supplier/'+data.sup_id+'/edit')
                .then(response => {
                        if(response.data.status === true){
                            this.payable_account = response.data.payable_account;
                            this.advance_account = response.data.advance_account;
                            // this.fields.index = k;
                            this.fields= {
                                id: response.data.supplier.id,
                                cnt_id:parseInt(response.data.supplier.cnt_id),
                                sup_name:response.data.supplier.sup_name,
                                sup_email:response.data.supplier.sup_email,
                                sup_address:response.data.supplier.sup_address,
                                sup_type:response.data.supplier.sup_type,
                                tenor_day:response.data.supplier.tenor_day,
                                phone:response.data.supplier.phone,
                                mobile:response.data.supplier.mobile,
                                tin:response.data.supplier.tin,
                                trade:response.data.supplier.trade,
                                bin:response.data.supplier.bin,
                                vat:response.data.supplier.vat,
                                website:response.data.supplier.website,
                                owner_name:response.data.supplier.owner_name,
                                owner_nid:response.data.supplier.owner_nid,
                                owner_contact:response.data.supplier.owner_contact,
                                terms_conditions:response.data.supplier.terms_conditions,
                                payment_term: response.data.supplier_payment_term.length > 0 ? response.data.supplier_payment_term : [{id:'',term:'', percentage:'', days:'', type:''}],
                                supllier_address: response.data.supplier_address.length > 0 ? response.data.supplier_address : [{id:'',mr_supplier_id:'',type:'',road:'',village:'',city:'',village:'',zip:'',country_id:'',address:''}],
                                supllier_contact_person: response.data.supplier_contact.length > 0 ? response.data.supplier_contact : [{scp_id:'',sup_id:'',scp_details:'',contact_no:''}],
                                supllier_bank_account: response.data.supplier_bank ? response.data.supplier_bank : {id:'',mr_supplier_id:'',account_name:'',account_no:'',bank_id:'',bank_branch_id:'',currency_id:''},
                                supplier_item:response.data.supplier_item,
                                index:k,
                                payable_account_id: response.data.supplier.payable_account_id ? parseInt(response.data.supplier.payable_account_id) : '',
                                advance_account_id: response.data.supplier.advance_account_id ? parseInt(response.data.supplier.advance_account_id) : '' ,
                            };
                            if(response.data.supplier_bank)
                            {
                                this.branchList(); 
                            }
                                 
                            this.supplier_photo= "";
                            this.bank_guarantee= "";
                            this.step1=true;
                            this.step2=false;
                            this.step3=false;
                            this.step4=false;
                            this.step5=false;
                            this.step6=false;
                            this.modalType = 'Edit';
                            this.modalTitle = `Edit ${this.fields.sup_name}`;
                            this.supplierModal = true;
                        }else{
                            $.notify(response.data.message, 'error');
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },
        update()
        {
            // this.fields.advance_account_id = $("#advance_account_id :selected").val() || this.fields.advance_account_id;
            // this.fields.payable_account_id = $("#payable_account_id :selected").val() || this.fields.payable_account_id;
            const config = {
                headers: {
                'content-type': 'multipart/form-data',
                }
            }
            let formData = new FormData();
            formData.append('supplier_photo', this.supplier_photo);
            // formData.append('authorization_letter', this.authorization_letter);
            formData.append('bank_guarantee', this.bank_guarantee);
            formData.append('supplier_info',JSON.stringify(this.fields));
            formData.append('step',JSON.stringify({
                step1:this.step1,
                step2:this.step2,
                step3:this.step3,
                step4:this.step4,
                step5:this.step5,
                step6:this.step6
            }));

            this.errors = {};
            
            axios.post("/merch/setup/supplier-update",formData, config)
                   .then((response) => {
                       if(response.data.status === true)
                       {
                            var k = this.fields.index;
                            this.filteredData[k].sup_name = response.data.value.sup_name;
                            this.filteredData[k].sup_email = response.data.value.sup_email;
                            this.filteredData[k].phone = response.data.value.phone;
                            this.filteredData[k].mobile = response.data.value.mobile;
                            this.filteredData[k].sup_type = response.data.value.sup_type;
                            this.filteredData[k].cnt_name = response.data.value.cnt_name;
                            // this.filteredData[k].tin = response.data.value.tin;
                            // this.filteredData[k].trade = response.data.value.trade;
                            // this.filteredData[k].bin = response.data.value.bin;
                            // this.filteredData[k].vat = response.data.value.vat;
                            $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                            this.supplierModal=false;
                       }else{
                        this.errors = response.data.errors;
                        console.log(this.errors);
                       }
                   })
                   .catch(err => console.log(err));
        },
        viewItem(data)
        {
            try{
                axios.get('/merch/setup/supplier/'+data.sup_id)
                .then(response => {
                    if(response.data.status === true){
                        this.viewData = response.data.value;
                    }
                })
                .catch(err => console.log(err));
            } catch (e){
                console.log(e)
            }
        },
        deleteItem(data, k)
        {
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.sup_name = data.sup_name;
            this.fields.index = k;
        },
      
        deleteConfirm(){
            try{
                axios.delete('/merch/setup/supplier/delete/'+this.fields.id)
                .then(response => {
                        if(response.data.status === true){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                console.log(e)
            }
        },
        nextStep(step)
        {
            this.errors = {};
            if(step === 2)
            {
                this.errors = {
                    sup_name:[],
                    trade:[],
                    tenor_day:[],
                    sup_type:[],
                    cnt_id:[],
                    terms_conditions:[],
                };
                if(!this.fields.sup_name)
                {
                    this.errors.sup_name=["The supplier name field is required"];
                }
                if(!this.fields.trade){
                    this.errors.trade=["The trade field is required"];
                }
                if(!this.fields.tenor_day){
                    this.errors.tenor_day=["The tenor day field is required"];
                }
                if(!this.fields.sup_type){
                    this.errors.sup_type=["The supplier type field is required"];
                }
                if(!this.fields.cnt_id){
                    this.errors.cnt_id=["The country field is required"];
                }
                if(!this.fields.terms_conditions){
                    this.errors.terms_conditions=["The terms conditions field is required"];
                }
                if(this.fields.sup_name && this.fields.trade && this.fields.tenor_day && this.fields.sup_type && this.fields.cnt_id && this.fields.terms_conditions){
                    this.step1=false;
                    this.step2=true;
                }
            }
            if(step === 3)
            {
                this.errors = {
                    [`supllier_address.0.type`]:[],
                    [`supllier_address.0.city`]:[],
                    [`supllier_address.0.zip`]:[],
                    [`supllier_address.0.country_id`]:[],
                    [`supllier_address.0.address`]:[],
                };
                if(!this.fields.supllier_address[0].type)
                {
                    this.errors[`supllier_address.0.type`] = ["The address type field is required"];
                }
                if(!this.fields.supllier_address[0].city){
                    this.errors[`supllier_address.0.city`] = ["The city field is required"];
                }
                if(!this.fields.supllier_address[0].zip){
                   this.errors[`supllier_address.0.zip`] = ["The zip field is required"];
                }
                if(!this.fields.supllier_address[0].country_id){
                   this.errors[`supllier_address.0.country_id`] = ["The country field is required"];
                }
                if(!this.fields.supllier_address[0].address){
                   this.errors[`supllier_address.0.address`] = ["The address field is required"];
                }
                if(this.fields.supllier_address[0].type && this.fields.supllier_address[0].address && this.fields.supllier_address[0].city 
                && this.fields.supllier_address[0].zip && this.fields.supllier_address[0].country_id){
                    this.step2=false;
                    this.step3=true;
                }
            }
            if(step === 4)
            {
                this.errors = {
                    [`supllier_contact_person.0.scp_details`]:[],
                    [`supllier_contact_person.0.contact_no`]:[],
                };
                if(!this.fields.supllier_contact_person[0].scp_details)
                {
                    this.errors[`supllier_contact_person.0.scp_details`] = ["The contact person field is required"];
                }

                if(!this.fields.supllier_contact_person[0].contact_no)
                {
                    this.errors[`supllier_contact_person.0.contact_no`] = ["The contact no field is required"];
                }
                
                if(this.fields.supllier_contact_person[0].scp_details && this.fields.supllier_contact_person[0].contact_no){
                    this.step3=false;
                    this.step4=true;
                }
            }
            if(step === 5)
            {
                this.errors = {
                    account_name:[],
                    account_no:[],
                    bank_id:[],
                };
                if(!this.fields.supllier_bank_account.account_name)
                {
                    this.errors.account_name=["The account name field is required"];
                }
                if(!this.fields.supllier_bank_account.account_no){
                    this.errors.account_no=["The account no field is required"];
                }
                if(!this.fields.supllier_bank_account.bank_id){
                    this.errors.bank_id=["The bank name field is required"];
                }

                if(this.fields.supllier_bank_account.account_name && this.fields.supllier_bank_account.account_no
                && this.fields.supllier_bank_account.bank_id){
                    this.step4=false;
                    this.step5=true;
                }
            }
            if(step === 6)
            {
                // this.errors = {
                //     [`supllier_address.0.type`]:[],
                //     [`supllier_address.0.city`]:[],
                //     [`supllier_address.0.zip`]:[],
                //     [`supllier_address.0.country_id`]:[],
                //     [`supllier_address.0.address`]:[],
                // };
                // if(!this.fields.supllier_address[0].type)
                // {
                //     this.errors[`supllier_address.0.type`] = ["The address type field is required"];
                // }
                // if(!this.fields.supllier_address[0].city){
                //     this.errors[`supllier_address.0.city`] = ["The city field is required"];
                // }
                // if(!this.fields.supllier_address[0].zip){
                //    this.errors[`supllier_address.0.zip`] = ["The zip field is required"];
                // }
                // if(!this.fields.supllier_address[0].country_id){
                //    this.errors[`supllier_address.0.country_id`] = ["The country field is required"];
                // }
                // if(!this.fields.supllier_address[0].address){
                //    this.errors[`supllier_address.0.address`] = ["The address field is required"];
                // }
                // if(this.fields.supllier_address[0].type && this.fields.supllier_address[0].address && this.fields.supllier_address[0].city 
                // && this.fields.supllier_address[0].zip && this.fields.supllier_address[0].country_id){
                    this.step5=false;
                    this.step6=true;
                // }
            }
        },
        backStep(step)
        {
            this.errors = {};
            if(step === 1)
            {
                this.step1=true;
                this.step2=false;
            }
            if(step === 2)
            {
                this.step2=true;
                this.step3=false;
            }
            if(step === 3)
            {
                this.step3=true;
                this.step4=false;
            }
            if(step === 4)
            {
                this.step4=true;
                this.step5=false;
            }
            if(step === 5)
            {
                this.step5=true;
                this.step6=false;
            }
        }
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