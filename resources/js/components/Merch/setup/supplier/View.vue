<template>
<div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ supplier.sup_name }} Details</h5>
                        <button type="button" class="close"  @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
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
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_name" v-model="fields.sup_name"
                                                                            placeholder="Name" autocomplete="off" />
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
                                                                                                    api-key="8n3ryznpz7dtue6hgr66ismg7p18pvoy0tlnh4etam3bu0aw"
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
                                                        <button class="btn btn-success btn-sm pull-left text-white" type="button" @click="modalType === 'Add' ? save() : update() ">
                                                            <i class="fa fa-save"></i> Save and Confirm
                                                        </button>
                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="backStep(4)">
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
</template>

<script>
export default {
    name:"SupplierViewModal"
}
</script>

<style>

</style>