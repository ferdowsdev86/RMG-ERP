<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addSupplier"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        List Of Buyer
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

                                    <template v-slot:header.b_name="{ header }">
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
                                            label="Enter the search term"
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

                                    <template v-slot:header.phone="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterPhoneInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterPhoneInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the search term"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterPhoneInput = ''"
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
                                            <v-icon small :color="filterMobileInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 200px">
                                            <v-text-field
                                            v-model="filterMobileInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the search term"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterMobileInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.buyer_email="{ header }">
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
                                            label="Enter the search term"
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
                                    <template v-slot:header.buyer_type="{ header }">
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
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) +1 }}
                                    </template>
                                    <template v-slot:item.actions="{ item }">
                                        <a  class='btn btn-xs btn-danger text-white'  ><i class="fa fa-trash"></i></a>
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
                                                  <div id="user" class="wizard-step" :class="step3 === true ? 'active' : ''">
                                                    <a  class="btn btn-default" :class="step3 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-snowflake-o" ></i><span>Brand</span>
                                                    </a>
                                                </div>
                                                <div id="confirm" class="wizard-step" :class="step4 === true ? 'active' : ''">
                                                    <a  class="btn btn-default" :class="step4 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-envelope"></i><span>Contact Person</span>
                                                    </a>
                                                </div>
                                                <div id="user" class="wizard-step" :class="step5 === true ? 'active' : ''">
                                                    <a class="btn btn-default" :class="step5 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-gavel" aria-hidden="true"></i><span>Terms & Conditions</span>
                                                    </a>
                                                </div>
                                                <div id="document" class="wizard-step" :class="step6 === true ? 'active' : ''">
                                                    <a class="btn btn-default" :class="step6 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-cubes"></i><span>Sample</span>
                                                    </a>
                                                </div>
                                                  <div id="user" class="wizard-step" :class="step7 === true ? 'active' : ''">
                                                    <a class="btn btn-default" :class="step7 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-balance-scale" aria-hidden="true"></i><span>Size Group</span>
                                                    </a>
                                                </div>

                                                <div id="confirm" class="wizard-step" :class="step8 === true ? 'active' : ''">
                                                    <a class="btn btn-default" :class="step8 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-clock-o" aria-hidden="true"></i><span>Season</span>
                                                    </a>
                                                </div>

                                                 <div id="user" class="wizard-step" :class="step9 === true ? 'active' : ''">
                                                    <a class="btn btn-default" :class="step9 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-university"></i><span>Bank Info</span>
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
                                                                            id="name" v-model="fields.b_name"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label for="name">Name</label>
                                                                        <small v-if="errors.b_name" class="text-danger">{{ errors.b_name[0] }}</small>
                                                                    </div>
                                                                </div>

                                                            <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="short_name" v-model="fields.buyer_short_name"
                                                                            placeholder="Short Name" autocomplete="off" />
                                                                        <label for="short_name">Short Name</label>
                                                                         <small v-if="errors.buyer_short_name" class="text-danger">{{ errors.buyer_short_name[0] }}</small>
                                                                    </div>
                                                                </div>




                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="Phone" v-model="fields.buyer_phone"
                                                                            placeholder="Phone" autocomplete="off" />
                                                                        <label for="phone">Phone</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="mobile"
                                                                            v-model="fields.buyer_mobile"
                                                                            placeholder="format: 01700000000"
                                                                            autocomplete="off" />
                                                                        <label for="mobile">Mobile No</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="
                                                                        form-group
                                                                        has-float-label
                                                                        select-search-group
                                                                    " style="margin-bottom: 0px">
                                                                        <input type="email" class="form-control"
                                                                            id="email" v-model="fields.buyer_email"
                                                                            placeholder="Email" autocomplete="off" />
                                                                        <label class="email"
                                                                            for="email">Email</label>
                                                                            <small v-if="errors.buyer_email" class="text-danger">{{ errors.buyer_email[0] }}</small>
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
                                                                            placeholder="Vat" autocomplete="off" />
                                                                        <label for="o_i_vat">Vat</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="website" v-model="fields.website"
                                                                            placeholder="Website" autocomplete="off" />
                                                                        <label for="website">Website</label>
                                                                    </div>
                                                                </div>
             
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                         <v-select v-model="fields.cnt_id" :options="countryList" label="cnt_name" :reduce="country=>country.cnt_id" id="country">
                                                                        </v-select>
                                                                        <label for="country">Country</label>
                                                                        <small v-if="errors.cnt_id" class="text-danger">{{ errors.cnt_id[0] }}</small>
                                                                    </div>
                                                                </div>


                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label" style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="agent" v-model="fields.agent"
                                                                            placeholder="Agent" autocomplete="off" />
                                                                        <label for="agent">Agent</label>
                                                                      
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
                                                            <button class="btn btn-success btn-sm pull-left text-white" type="button" @click="save()">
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

                                                            <div class="row" v-for="(address,i) in fields.buyer_address" :key="i">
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
                                                                                <small v-if="errors[`buyer_address.${i}.type`]" class="text-danger">{{ errors[`buyer_address.${i}.type`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="road"
                                                                                    v-model="address.road"
                                                                                    placeholder="Road" autocomplete="off" />
                                                                                <label for="road">Road</label>
                                                                                <small v-if="errors[`buyer_address.${i}.road`]" class="text-danger">{{ errors[`buyer_address.${i}.road`][0] }}</small>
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
                                                                                <small v-if="errors[`buyer_address.${i}.city`]" class="text-danger">{{ errors[`buyer_address.${i}.city`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control" id="zip"
                                                                                    v-model="address.zip"
                                                                                    placeholder="Zip" autocomplete="off" />
                                                                                <label for="zip">Zip</label>
                                                                                <small v-if="errors[`buyer_address.${i}.zip`]" class="text-danger">{{ errors[`buyer_address.${i}.zip`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="country"
                                                                                    v-model="address.country"
                                                                                    placeholder="Country" autocomplete="off" />
                                                                                <label for="country">Country</label>
                                                                                <small v-if="errors[`buyer_address.${i}.country`]" class="text-danger">{{ errors[`buyer_address.${i}.country`][0] }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 p-1">
                                                                            <div class="form-group has-float-label"
                                                                                style="margin-bottom: 0px">
                                                                                <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="address.address"></textarea>
                                                                                <label for="address">Address (If Necessary)</label>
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
                                                            type="button"  @click="save()">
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
                                                                <div class="col-8 p-1 d-flex justify-content-between" v-for="(brand_name,i) in fields.buyer_brand_name" :key="i">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'brand_name'+i"
                                                                            v-model="brand_name.br_name"
                                                                            placeholder="Brand name" autocomplete="off" />
                                                                        <label :for="'brand'+i">Brand Name</label>
                                                                        <small v-if="errors[`buyer_brand_name.${i}.br_name`]" class="text-danger">{{ errors[`buyer_brand_name.${i}.br_name`][0] }}</small>
                                                                    </div>
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeBrandNameRow(i)">
                                                                        <i
                                                                            class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <button type="button" class="btn btn-xs btn-success text-white"
                                                                                            @click="addBrandNameRow">
                                                                                            <i class="ace-icon fa fa-plus"></i>
                                                                                        </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center pull-left text-white"
                                                            type="button"  @click="save()">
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

                                              <div class="row setup-content" id="contact_person" v-if="step4">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">
                                                            <div class="row">
                                                                <div class="col-8 p-1 d-flex justify-content-between" v-for="(contact_person,i) in fields.buyer_contact_person" :key="i">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'contact'+i"
                                                                            v-model="contact_person.bcontact_person"
                                                                            placeholder="name" autocomplete="off" />
                                                                        <label :for="'contact'+i">Contact Person Name</label>
                                                                        <small v-if="errors[`buyer_contact_person.${i}.bcontact_person`]" class="text-danger">{{ errors[`buyer_contact_person.${i}.bcontact_person`][0] }}</small>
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
                                                            type="button"  @click="save()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        
                                                        <button class="btn btn-primary nextBtn btn-sm pull-right btn-sm text-white"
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

                                            <div class="row setup-content" id="terms_conditions" v-if="step5">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left">
                                                          
                                                            <div class="row pb-5">
                                                           <div class="col-12 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="fields.terms_conditions_one"
                                                                                   ></textarea>
                                                                                   <label for="address">Terms & Conditions One</label>
                                                                                   <small v-if="errors.terms_conditions_one" class="text-danger">{{ errors.terms_conditions_one[0] }}</small>
                                                                            </div>
                                                                        </div>
                                                            </div>
                                                        </div>
                                                    </div>
													
													     <div class="col-md-12 p-0">
                                                        <div class=" text-left">
                                                           
                                                            <div class="row pb-5">
                                                         <div class="col-12 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="fields.terms_conditions_two"
                                                                                    ></textarea>
                                                                                    <label for="address">Terms & Conditions Two</label>
                                                                                    <small v-if="errors.terms_conditions_two" class="text-danger">{{ errors.terms_conditions_two[0] }}</small>
                                                                            </div>
                                                                        </div>
                                                            </div>
                                                        </div>
                                                    </div>
													
													     <div class="col-md-12 p-0">
                                                        <div class=" text-left">
                                                        
                                                            <div class="row pb-5 ">
                                                         <div class="col-12 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="fields.terms_conditions_three"
                                                                                    ></textarea>
                                                                            <label for="address">Terms & Conditions Three</label>
                                                                            <small v-if="errors.terms_conditions_three" class="text-danger">{{ errors.terms_conditions_three[0] }}</small>
                                                                    </div>
                                                         </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"  @click="save()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        
                                                        <button class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(6)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
                                                            type="button" @click="backStep(4)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>


											<div class="row setup-content" id="buyer_sample_type" v-if="step6">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                          <div class=" text-left pb-3">
                                                            <div class="row">
                                                                <div class="col-8 p-1 d-flex justify-content-between" v-for="(buyer_sample,i) in fields.buyer_sample" :key="i">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'buyer_sample'+i"
                                                                            v-model="buyer_sample.scp_details"
                                                                            placeholder="name" autocomplete="off" />
                                                                        <label :for="'buyer_sample'+i">Buyer Sample Type</label>
                                                                        <small v-if="errors[`buyer_sample.${i}.scp_details`]" class="text-danger">{{ errors[`buyer_sample.${i}.scp_details`][0] }}</small>
                                                                    </div>
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeBuyerRow(i)">
                                                                        <i
                                                                            class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <button type="button" class="btn btn-xs btn-success text-white"
                                                                                            @click="addBuyerRow">
                                                                                            <i class="ace-icon fa fa-plus"></i>
                                                                                        </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"  @click="save()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        
                                                        <button class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(7)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
                                                            type="button" @click="backStep(5)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
											<div class="row setup-content" id="size_group" v-if="step7">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class="row">
                                                          <div class="col-12">
                                                                <h3 class="mb-1 border-left-heading">
                                                                        Add Size Group:
                                                                </h3>
                                                          </div>
                                                        </div>
                                                           <div class="row">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select v-model="fields.product_type" :options="productType" label="prd_type_name" :reduce="product=>product.prd_type_id" id="product"> </v-select>
                                                                        <label for="name">Product Type</label>
                                                                         <small v-if="errors.product_type" class="text-danger">{{ errors.product_type[0] }}</small>
                                                                    </div>
                                                                </div>

                                                                        

                                                                 <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select v-model="fields.gender" :options="gender" label="gender" :reduce="gender=>gender" id="gender"></v-select>
                                                                        <label for="name">Gender</label>
                                                                        <small v-if="errors.gender" class="text-danger">{{ errors.gender[0] }}</small>
                                                                    </div>
                                                                </div>

                                                                 <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="name" v-model="fields.size_group"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label for="name">Size Group</label>
                                                                         <small v-if="errors.size_group" class="text-danger">{{ errors.size_group[0] }}</small>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                          <div class="col-2">
                                                                <h5 class="mb-1 ">
                                                                        Select Size Group:
                                                                </h5>
                                                          </div>
                                                          <div class="col-7">
                                                            <div class="row">
                                                              <div class="col"><button class="btn btn-light btn-sm text-center text-success " @click="sizeGroupStep('step_size1')" type="button">M</button></div>
                                                              <div class="col"><button class="btn btn-light btn-sm text-center text-success " @click="sizeGroupStep('step_size2')" type="button">Y</button></div>
                                                              <div class="col"><button class="btn btn-light btn-sm text-center text-success " @click="sizeGroupStep('step_size3')" type="button">D/L</button></div>
                                                              <div class="col"><button class="btn btn-light btn-sm text-center text-success " @click="sizeGroupStep('step_size4')" type="button">DL</button></div>
                                                              <div class="col"><button class="btn btn-light btn-sm text-center text-success " @click="sizeGroupStep('step_size5')" type="button">D/D</button></div>
                                                              <div class="col"><button class="btn btn-light btn-sm text-center text-success " @click="sizeGroupStep('step_size6')" type="button">DxD</button></div>
                                                              <div class="col"><button class="btn btn-light btn-sm text-center text-success " @click="sizeGroupStep('step_size7')" type="button">L</button></div>
                                                              <div class="col"><button class="btn btn-light btn-sm text-center text-success " @click="sizeGroupStep('step_size8')" type="button">Digit</button></div>
                                                            </div>
                                                            
                                                          </div>
                                                        </div>
                                                         
                                                         <div class="row border" v-if="step_size1">
                                                             <span class="col-2 form-check"   v-for="(sizeGroup0,j) in sizeGroup[0]" :key="j">
                                                            <input type="checkbox" />
                                                             <span class="checkbox-label">{{ sizeGroup0.size}}</span>
                                                            </span>
                                                        </div>

                                                         <div class="row border" v-if="step_size2">
                                                             <span class="col-2 form-check"   v-for="(sizeGroup1,j1) in sizeGroup[1]" :key="j1">
                                                            <input type="checkbox" />
                                                             <span class="checkbox-label">{{ sizeGroup1.size}}</span>
                                                            </span>
                                                        </div>
                                                         <div class="row m-2 border" v-if="step_size3">
                                                             <span class="col-2 form-check"   v-for="(sizeGroup2,j2) in sizeGroup[2]" :key="j2">
                                                            <input type="checkbox" />
                                                             <span class="checkbox-label">{{ sizeGroup2.size}}</span>
                                                            </span>
                                                        </div>

                                                         <div class="row m-2 border" v-if="step_size4">
                                                             <span class="col-2 form-check"   v-for="(sizeGroup3,j3) in sizeGroup[3]" :key="j3">
                                                            <input type="checkbox" />
                                                             <span class="checkbox-label">{{ sizeGroup3.size}}</span>
                                                            </span>
                                                        </div>

                                                         <div class="row m-2 border" v-if="step_size5">
                                                             <span class="col-2 form-check"   v-for="(sizeGroup5,j5) in sizeGroup[4]" :key="j5">
                                                            <input type="checkbox" />
                                                             <span class="checkbox-label">{{ sizeGroup5.size}}</span>
                                                            </span>
                                                        </div>

                                                         <div class="row border" v-if="step_size6">
                                                             <span class="col-2 form-check"   v-for="(sizeGroup6,j6) in sizeGroup[5]" :key="j6">
                                                            <input type="checkbox" />
                                                             <span class="checkbox-label">{{ sizeGroup6.size}}</span>
                                                            </span>
                                                        </div>

                                                         <div class="row m-2 border" v-if="step_size7">
                                                             <span class="col-2 form-check"   v-for="(sizeGroup7,j7) in sizeGroup[6]" :key="j7">
                                                            <input type="checkbox" />
                                                             <span class="checkbox-label">{{ sizeGroup7.size}}</span>
                                                            </span>
                                                        </div>

                                                         <div class="row m-2 border" v-if="step_size8">
                                                             <span class="col-2 form-check"   v-for="(sizeGroup8,j8) in sizeGroup[7]" :key="j8">
                                                            <input type="checkbox" />
                                                             <span class="checkbox-label">{{ sizeGroup8.size}}</span>
                                                            </span>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"  @click="save()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        
                                                        <button class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(8)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
                                                            type="button" @click="backStep(6)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
											<div class="row setup-content" id="season" v-if="step8">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                            <div class="row">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="name" v-model="fields.season_name"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label for="name">Season Name</label>
                                                                         <small v-if="errors.season_name" class="text-danger">{{ errors.season_name[0] }}</small>
                                                                    </div>
                                                                </div>

                                                        
                                                                 <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="month" class="form-control"
                                                                            id="name" v-model="fields.start_month_year"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label for="name">Start Month Year</label>
                                                                         <small v-if="errors.start_month_year" class="text-danger">{{ errors.start_month_year[0] }}</small>
                                                                      
                                                                    </div>
                                                                </div>

                                                                 <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="month" class="form-control"
                                                                            id="name" v-model="fields.end_month_year"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label for="name">End Month Year</label>
                                                                         <small v-if="errors.end_month_year" class="text-danger">{{ errors.end_month_year[0] }}</small>
                                                                       
                                                                    </div>
                                                                </div>
                                                            </div>
                                                      
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"  @click="save()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        
                                                        <button class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(9)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
                                                            type="button" @click="backStep(7)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row setup-content" id="bank_account" v-if="step9"
                                                style="overflow: scroll; overflow-x: hidden; height: 350px">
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
                                                                            v-model="fields.buyer_bank_account.account_name"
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
                                                                            v-model="fields.buyer_bank_account.account_no"
                                                                            placeholder="Account Number"
                                                                            autocomplete="off" />
                                                                        <label for="account_no">Account Number</label>
                                                                         <small v-if="errors.account_no" class="text-danger">{{ errors.account_no[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="mobileNo"
                                                                            v-model="fields.buyer_bank_account.swift_code"
                                                                            placeholder="Swift Code"
                                                                            autocomplete="off" />
                                                                        <label for="contactNo">Swift Code</label>
                                                                         <small v-if="errors.swift_code" class="text-danger">{{ errors.swift_code[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="Photo" v-model="fields.buyer_bank_account.bank_name"
                                                                            placeholder="Bank Name"
                                                                            autocomplete="off" />
                                                                        <label class="gender" for="gender">Bank Name</label>
                                                                             <small v-if="errors.bank_name" class="text-danger">{{ errors.bank_name[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="Photo" v-model="fields.buyer_bank_account.branch"
                                                                            placeholder="Bank Name"
                                                                            autocomplete="off" />
                                                                        <label class="gender"
                                                                            for="gender">Branch</label>
                                                                             <small v-if="errors.branch" class="text-danger">{{ errors.branch[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select v-model="fields.buyer_bank_account.currency_id" :options="currencyList"  label="currency_name" :reduce="currency=>currency.id" placeholder="Select Currency" class="wd100">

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
                                                        <button class="btn btn-success btn-sm pull-left text-white" type="button" @click="save()">
                                                            <i class="fa fa-save"></i> Save and Confirm
                                                        </button>
                                                        <button class="btn btn-warning nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="backStep(8)">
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
    </div>
</template>
<script>
export default {
    name: "MerchSupplier",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterMobileInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            supplierModal: false,
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            step1:true,
            step2:false,
            step3:false,
            step4:false,
            step5:false,
            step6:false,
            step7:false,
            step8:false,
            step9:false,
            step_size1:true,
            step_size2:false,
            step_size3:false,
            step_size4:false,
            step_size5:false,
            step_size6:false,
            step_size7:false,
            step_size8:false,
            fields: {
                id: "",
                cnt_id:"",
                b_name:"",
                buyer_short_name:"",
                buyer_email:"",
                buyer_address:"",
                cnt_id:"",
                buyer_type:"",
                phone:"",
                mobile:"",
                tin:"",
                trade:"",
                bin:"",
                vat:"",
                website:"",
                owner_name:"",
                owner_nid:"",
                season_name:"",                                                            
                start_month_year:"",
                end_month_year:"",
                owner_contact:"",
                terms_conditions_one:"",
                terms_conditions_two:"",
                terms_conditions_three:"",
                payment_term:[
                    {id:'',term:'', percentage:'', days:'', type:''}
                ],
                buyer_address: [
                    {id:'',mr_supplier_id:'',type:'',road:'',village:'',city:'',village:'',zip:'',country:'',address:''}
                ],
                buyer_contact_person:[
                    {bcont_id:'',b_id:'',bcontact_person:''}
                ],
                buyer_brand_name:[
                    {br_id:'',b_id:'',br_name:''}
                ],
                buyer_sample:[
                    {bcont_id:'',buyer_id:'',scp_details:''}
                ],
                buyer_bank_account:{id:'',mr_supplier_id:'',account_name:'',account_no:'',swift_code:'',bank_name:'',branch:'',currency_id:''},
                
            },
            gender:["Men's", "Ladies","Boys/Girls", "Girls","Women's", "Men's & Ladies", "Baby Boys/Girls"],
            itemList: [],
            product_type:[],
            currencyList: [],
            countryList: [],
            paymentTermList:[],
            sizeGroup:[],
            supplier_photo: "",
            bank_guarantee: "",
            types: ["Foreign", "Local"],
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
                    text: "Buyer Name",
                    value: "b_name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                
                {
                    text: "Short Name",
                    value: "b_shortname",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer Agent",
                    value: "local_agent",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Address",
                    value: "b_address",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contact Persons",
                    value: "b_id",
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
            payment_type:[{'key':1,'value':'paid'},{'key':2,'value':'Due'}],
            errors:{}
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.buyers;    
        this.itemList = this.attributes.items;
        this.productType = this.attributes.productType;    
        this.currencyList = this.attributes.currencies;    
        this.countryList = this.attributes.countries;    
        this.paymentTermList = this.attributes.payment_terms;  
        this.sizeGroup = this.attributes.sizeModalData;  
    },
    computed: {
        filteredData() {

            let conditions = [];

            if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterPhoneInput) {
                conditions.push(this.filterPhone);
            }
            if (this.filterMobileInput) {
                conditions.push(this.filterMobile);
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
            return item.b_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterPhone(item) {
            return item.phone?.toLowerCase().includes(this.filterPhoneInput.toLowerCase());
        },
        filterMobile(item) {
            return item.mobile?.toLowerCase().includes(this.filterMobileInput.toLowerCase());
        },
        filterEmail(item) {
            return item.buyer_email?.toLowerCase().includes(this.filterEmailInput.toLowerCase());
        },
        filterType(item) {
            return item.buyer_type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
        addSupplier()
        {
            this.fields= {
                id: "",
                product_type:"",
                gender:"",
                size_group:"",
                b_name:"",
                buyer_short_name:"",
                buyer_email:"",
                buyer_address:"",
                buyer_type:"",
                phone:"",
                mobile:"",
                cnt_id:"",
                tin:"",
                trade:"",
                bin:"",
                vat:"",
                website:"",
                owner_name:"",
                owner_nid:"",
                owner_contact:"",
                season_name:"",                                                            
                start_month_year:"",
                end_month_year:"",
                terms_conditions_one:"",
                terms_conditions_two:"",
                terms_conditions_three:"",
                payment_term:[
                    {id:'',term:'', percentage:'', days:'', type:''}
                ],
                buyer_address: [
                    {id:'',mr_supplier_id:'',type:'',road:'',village:'',city:'',village:'',zip:'',country:'',address:''}
                ],
                buyer_contact_person:[
                    {bcont_id:'',b_id:'',bcontact_person:''}
                ],
                buyer_brand_name:[
                    {br_id:'',b_id:'',br_name:''}
                ],
                buyer_sample:[
                    {bcont_id:'',buyer_id:'',scp_details:''}
                ],
                buyer_bank_account:{id:'',mr_supplier_id:'',account_name:'',account_no:'',swift_code:'',bank_name:'',branch:'',currency_id:''},
                supplier_item:[],
            };

            this.supplier_photo= "";
            this.bank_guarantee= "";
            this.supplierModal = true;
            this.step1=true;
            this.step2=false;
            this.step3=false;
            this.step4=false;
            this.step5=false;
            this.step6=false,
            this.step7=false,
            this.step8=false,
            this.step9=false,
            this.step_size1=true,
            this.step_size2=false,
            this.step_size3=false,
            this.step_size4=false,
            this.step_size5=false,
            this.step_size6=false,
            this.step_size7=false,
            this.step_size8=false,
            this.modalType = 'Add';
            this.modalTitle = `Add New Buyer`;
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
            this.fields.buyer_address.push({id:'',mr_supplier_id:'',type:'',road:'',village:'',city:'',village:'',zip:'',country:'',address:''});
        },
        removeAddressRow(index)
        {
            if (this.fields.buyer_address.length !== 1) {
                this.fields.buyer_address.splice(index, 1);
            }
        },


        addContactRow()
        {
            this.fields.buyer_contact_person.push({bcont_id:'',b_id:'',bcontact_person:''});
        },
        removeContactRow(index)
        {
            if (this.fields.buyer_contact_person.length !== 1) {
                this.fields.buyer_contact_person.splice(index, 1);
            }
        },

        addBrandNameRow()
        {
            this.fields.buyer_brand_name.push({br_id:'',b_id:'',br_name:''});
        },
        removeBrandNameRow(index)
        {
            if (this.fields.buyer_brand_name.length !== 1) {
                this.fields.buyer_brand_name.splice(index, 1);
            }
        },

         addBuyerRow()
        {
            this.fields.buyer_sample.push({bcont_id:'',buyer_id:'',scp_details:''});
        },
        removeBuyerRow(index)
        {
            if (this.fields.buyer_sample.length !== 1) {
                this.fields.buyer_sample.splice(index, 1);
            }
        },
        sizeGroupStep(i){
            if (i == "step_size1") {
                    this.step_size1=true;
                    this.step_size2=false;
                    this.step_size3=false;
                    this.step_size4=false;
                    this.step_size5=false;
                    this.step_size6=false;
                    this.step_size7=false;
                    this.step_size8=false;
            }
            if (i == "step_size2") {
               this.step_size1=false;
                    this.step_size2=true;
                    this.step_size3=false;
                    this.step_size4=false;
                    this.step_size5=false;
                    this.step_size6=false;
                    this.step_size7=false;
                    this.step_size8=false;
            }
            if (i == "step_size3") {
                this.step_size1=false;
                    this.step_size2=false;
                    this.step_size3=true;
                    this.step_size4=false;
                    this.step_size5=false;
                    this.step_size6=false;
                    this.step_size7=false;
                    this.step_size8=false;
            }
            if (i == "step_size4") {
              this.step_size1=false;
                    this.step_size2=false;
                    this.step_size3=false;
                    this.step_size4=true;
                    this.step_size5=false;
                    this.step_size6=false;
                    this.step_size7=false;
                    this.step_size8=false;
            }
            if (i == "step_size5") {
               this.step_size1=false;
                    this.step_size2=false;
                    this.step_size3=false;
                    this.step_size4=false;
                    this.step_size5=true;
                    this.step_size6=false;
                    this.step_size7=false;
                    this.step_size8=false;
            }
            if (i == "step_size6") {
                this.step_size1=false;
                    this.step_size2=false;
                    this.step_size3=false;
                    this.step_size4=false;
                    this.step_size5=false;
                    this.step_size6=true;
                    this.step_size7=false;
                    this.step_size8=false;
            }
            if (i == "step_size7") {
                this.step_size1=false;
                    this.step_size2=false;
                    this.step_size3=false;
                    this.step_size4=false;
                    this.step_size5=false;
                    this.step_size6=false;
                    this.step_size7=true;
                    this.step_size8=false;
            }
            if (i == "step_size8") {
               this.step_size1=false;
                    this.step_size2=false;
                    this.step_size3=false;
                    this.step_size4=false;
                    this.step_size5=false;
                    this.step_size6=false;
                    this.step_size7=false;
                    this.step_size8=true;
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
            const config = {
                headers: {
                'content-type': 'multipart/form-data',
                }
            }
            let formData = new FormData();
            formData.append('supplier_photo', this.supplier_photo);
            formData.append('authorization_letter', this.authorization_letter);
            formData.append('bank_guarantee', this.bank_guarantee);
            formData.append('buyer_info',JSON.stringify(this.fields));
            formData.append('step',JSON.stringify({
                step1:this.step1,
                step2:this.step2,
                step3:this.step3,
                step4:this.step4,
                step5:this.step5,
                step6:this.step6,
                step7:this.step7,
                step8:this.step8,
                step9:this.step9,
            }));

            this.errors = {};
            axios.post("/merch/setup/buyer",formData, config)
                   .then((response) => {
                       if(response.data.status === true)
                       {

                       }else{
                        this.errors = response.data.errors;
                        console.log(this.errors);
                       }
                   })
                   .catch(err => console.log(err));
        },
        nextStep(step)
        {
            this.errors = {};
            if(step === 2)
            {
                this.errors = {
                    b_name:[],
                    trade:[],
                    country:[],
                    buyer_short_name:[]
                };
                if(this.fields.b_name == '')
                {
                    this.errors.b_name=["The buyer name field is required"];
                }
                 if(this.fields.buyer_short_name == '')
                {
                    this.errors.buyer_short_name=["The buyer short name field is required"];
                }
                if(this.fields.trade == ''){
                    this.errors.trade=["The trade field is required"];
                }
                if(this.fields.cnt_id == ''){
                    this.errors.cnt_id=["The country type field is required"];
                }
              
                if(this.fields.b_name && this.fields.trade && this.fields.cnt_id){
                    this.step1=false;
                    this.step2=true;
                }
            }
            if(step === 3)
            {
                this.errors = {
                    [`buyer_address.0.type`]:[],
                    [`buyer_address.0.road`]:[],
                    [`buyer_address.0.city`]:[],
                    [`buyer_address.0.zip`]:[],
                    [`buyer_address.0.country`]:[],
                };
                if(this.fields.buyer_address[0].type == '')
                {
                    this.errors[`buyer_address.0.type`] = ["The address type field is required"];
                }
                if(this.fields.buyer_address[0].road == ''){
                    this.errors[`buyer_address.0.road`] = ["The road field is required"];
                }
                if(this.fields.buyer_address[0].city == ''){
                    this.errors[`buyer_address.0.city`] = ["The city field is required"];
                }
                if(this.fields.buyer_address[0].zip == ''){
                   this.errors[`buyer_address.0.zip`] = ["The zip field is required"];
                }
                if(this.fields.buyer_address[0].country == ''){
                   this.errors[`buyer_address.0.country`] = ["The country field is required"];
                }
                if(this.fields.buyer_address[0].type && this.fields.buyer_address[0].road && this.fields.buyer_address[0].city && this.fields.buyer_address[0].zip && this.fields.buyer_address[0].country){
                    this.step2=false;
                    this.step3=true;
                }
            }
             if(step === 4)
            {
                this.errors = {
                    [`buyer_brand_name.0.br_name`]:[]
                };
                if(this.fields.buyer_brand_name[0].br_name == '')
                {
                    this.errors[`buyer_brand_name.0.br_name`] = ["The brand field is required"];
                }else{
                    this.step3=false;
                    this.step4=true;
                }
            }
            if(step === 5)
            {
                this.errors = {
                    [`buyer_contact_person.0.bcontact_person`]:[]
                };
                if(this.fields.buyer_contact_person[0].bcontact_person == '')
                {
                    this.errors[`buyer_contact_person.0.bcontact_person`] = ["The contact person field is required"];
                }else{
                    this.step4=false;
                    this.step5=true;
                }
            }
            if(step === 6)
            {
                this.errors = {
                    terms_conditions_one:[],
                    terms_conditions_two:[],
                    terms_conditions_three:[],
                  
                };
                if(this.fields.terms_conditions_one == '')
                {
                    this.errors.terms_conditions_one=["The terms conditions one field is required"];
                }
                 if(this.fields.terms_conditions_two == '')
                {
                    this.errors.terms_conditions_two=["The terms conditions two field is required"];
                }
                if(this.fields.terms_conditions_three == ''){
                    this.errors.terms_conditions_three=["The terms_conditions_three field is required"];
                }
                if(this.fields.terms_conditions_one && this.fields.terms_conditions_two && this.fields.terms_conditions_three){
                  this.step5=false;
                  this.step6=true;
                }
           
            }
            if(step === 7)
            {
             this.errors = {
                    [`buyer_sample.0.scp_details`]:[]
                };
                if(this.fields.buyer_sample[0].scp_details == '')
                {
                    this.errors[`buyer_sample.0.scp_details`] = ["The sample field is required"];
                }else{
                    this.step6=false;
                    this.step7=true;
                }

                  
            }
            if(step === 8)
            {
                this.errors = {
                      product_type:[],
                      gender:[],
                      size_group:[],
                };
                if(this.fields.product_type == ''){
                    this.errors.product_type=["The product type field is required"];
                }
                if(this.fields.gender == ''){
                    this.errors.gender=["The gender field is required"];
                }
                if(this.fields.size_group == ''){
                    this.errors.size_group=["The size group field is required"];
                }
              
                if(this.fields.product_type && this.fields.gender && this.fields.size_group){
                    this.step7=false;
                    this.step8=true;
                }

                    
            }
            if(step === 9)
            {
               this.errors = {
                      season_name:[],
                      start_month_year:[],
                      end_month_year:[],
                };
                if(this.fields.season_name == ''){
                    this.errors.season_name=["The season name field is required"];
                }
                if(this.fields.start_month_year == ''){
                    this.errors.start_month_year=["The start month year field is required"];
                }
                if(this.fields.end_month_year == ''){
                    this.errors.end_month_year=["The end month year field is required"];
                }
              
                if(this.fields.season_name && this.fields.start_month_year && this.fields.end_month_year){
                    this.step8=false;
                    this.step9=true;
                }



                    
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
            if(step === 6)
            {
                this.step6=true;
                this.step7=false;
            }
            if(step === 7)
            {
                this.step7=true;
                this.step8=false;
            }
             if(step === 8)
            {
                this.step8=true;
                this.step9=false;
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