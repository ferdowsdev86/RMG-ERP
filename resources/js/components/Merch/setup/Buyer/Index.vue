<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button v-if="attributes.add" class="btn btn-primary btn-sm" @click="addBuyer"><i
                            class="las la-plus-circle"></i> Add New</button>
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
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                            label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body ">

                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15"
                                        :search="search" class="elevation-2">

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
                                                    <v-text-field v-model="filterNameInput" autofocus class="pa-4"
                                                        type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterNameInput = ''" small text color="primary"
                                                        class="ml-2 mb-2">Clean</v-btn>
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
                                                    <v-text-field v-model="filterPhoneInput" autofocus class="pa-4"
                                                        type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterPhoneInput = ''" small text color="primary"
                                                        class="ml-2 mb-2">Clean</v-btn>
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
                                                    <v-text-field v-model="filterMobileInput" autofocus class="pa-4"
                                                        type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterMobileInput = ''" small text color="primary"
                                                        class="ml-2 mb-2">Clean</v-btn>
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
                                                    <v-text-field v-model="filterEmailInput" autofocus class="pa-4"
                                                        type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterEmailInput = ''" small text color="primary"
                                                        class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template v-if="attributes.edit || attributes.view"
                                            v-slot:item.actions="{ item }">
                                            <div class="btn-group">
                                                <a type="button" class="action-btn dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    title="Action">
                                                    <i class="las la-cog action-icon-group"></i>
                                                </a>
                                                <div class="dropdown-menu">
                                                    <a type="button" v-if="attributes.edit"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="editItem(item, tableData.indexOf(item))"><i
                                                            class="ace-icon fa fa-edit bigger-120"></i> <span
                                                            class="text-black">Edit</span>
                                                    </a>
                                                    <!-- <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="viewBTB(item)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                </a>
                                                <a class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="deleteBTB(item, tableData.indexOf(item))"><i class="fa fa-trash text-danger"></i> <span class="text-black">Delete</span>
                                                </a> -->
                                                </div>
                                            </div>
                                            <!-- <a  class='btn btn-xs btn-primary text-white'  @click="editItem(item, tableData.indexOf(item))" ><i class="fa fa-edit"></i></a>
                                        <a  class='btn btn-xs btn-danger text-white'  ><i class="fa fa-trash"></i></a> -->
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
        <div id="right_modal_item" v-if="buyerModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="buyerModal = false" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{
                            modalTitle
                        }} </h5>
                        <button type="button" class="close" @click="buyerModal = false" data-dismiss="modal"
                            aria-label="Close">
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
                                                <div id="user" class="wizard-step"
                                                    :class="step1 === true ? 'active' : ''">
                                                    <a class="btn" :class="step1 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-address-book"></i><span>Basic</span>
                                                    </a>
                                                </div>
                                                <div id="document" class="wizard-step"
                                                    :class="step2 === true ? 'active' : ''">
                                                    <a class="btn btn-default"
                                                        :class="step2 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-id-card-o"></i><span>Address</span>
                                                    </a>
                                                </div>
                                                <div id="user" class="wizard-step"
                                                    :class="step3 === true ? 'active' : ''">
                                                    <a class="btn btn-default"
                                                        :class="step3 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-snowflake-o"></i><span>Brand</span>
                                                    </a>
                                                </div>
                                                <div id="confirm" class="wizard-step"
                                                    :class="step4 === true ? 'active' : ''">
                                                    <a class="btn btn-default"
                                                        :class="step4 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-envelope"></i><span>Contact Person</span>
                                                    </a>
                                                </div>
                                                <div id="user" class="wizard-step"
                                                    :class="step5 === true ? 'active' : ''">
                                                    <a class="btn btn-default"
                                                        :class="step5 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-gavel" aria-hidden="true"></i><span>Terms &
                                                            Conditions</span>
                                                    </a>
                                                </div>
                                                <div id="document" class="wizard-step"
                                                    :class="step6 === true ? 'active' : ''">
                                                    <a class="btn btn-default"
                                                        :class="step6 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-cubes"></i><span>Sample</span>
                                                    </a>
                                                </div>
                                                <div id="user" class="wizard-step"
                                                    :class="step7 === true ? 'active' : ''">
                                                    <a class="btn btn-default"
                                                        :class="step7 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-balance-scale" aria-hidden="true"></i><span>Size
                                                            Group</span>
                                                    </a>
                                                </div>

                                                <div id="confirm" class="wizard-step"
                                                    :class="step8 === true ? 'active' : ''">
                                                    <a class="btn btn-default"
                                                        :class="step8 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-clock-o"
                                                            aria-hidden="true"></i><span>Season</span>
                                                    </a>
                                                </div>

                                                <div id="user" class="wizard-step"
                                                    :class="step9 === true ? 'active' : ''">
                                                    <a class="btn btn-default"
                                                        :class="step9 === true ? 'active' : 'disabled'">
                                                        <i class="fa fa-university"></i><span>Bank Info</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-9">
                                        <form enctype="multipart/form-data">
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
                                                                <div class="col-3 p-1" v-if="attributes.buyer_name">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="name" v-model="fields.b_name"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label for="name">Name</label>
                                                                        <small v-if="errors.b_name"
                                                                            class="text-danger">{{
                                                                                errors.b_name[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1" v-else>
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="name" v-model="fields.b_name"
                                                                            placeholder="Name" autocomplete="off"
                                                                            readonly />
                                                                        <label for="name">Name</label>
                                                                        <small v-if="errors.b_name"
                                                                            class="text-danger">{{
                                                                                errors.b_name[0] }}</small>
                                                                    </div>
                                                                </div>

                                                                <div class="col-3 p-1"
                                                                    v-if="attributes.buyer_short_name">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="short_name" v-model="fields.b_shortname"
                                                                            placeholder="Short Name"
                                                                            autocomplete="off" />
                                                                        <label for="short_name">Short Name</label>
                                                                        <small v-if="errors.b_shortname"
                                                                            class="text-danger">{{
                                                                                errors.b_shortname[0] }}</small>
                                                                    </div>
                                                                </div>

                                                                <div class="col-3 p-1" v-else>
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="short_name" v-model="fields.b_shortname"
                                                                            placeholder="Short Name" autocomplete="off"
                                                                            readonly />
                                                                        <label for="short_name">Short Name</label>
                                                                        <small v-if="errors.b_shortname"
                                                                            class="text-danger">{{
                                                                                errors.b_shortname[0] }}</small>
                                                                    </div>
                                                                </div>




                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="Phone" v-model="fields.phone"
                                                                            placeholder="Phone" autocomplete="off" />
                                                                        <label for="phone">Phone</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="mobile" v-model="fields.mobile"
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
                                                                        <label class="email" for="email">Email</label>
                                                                        <small v-if="errors.buyer_email"
                                                                            class="text-danger">{{
                                                                                errors.buyer_email[0] }}</small>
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
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="o_i_trade" v-model="fields.trade"
                                                                            placeholder="trade" autocomplete="off" />
                                                                        <label for="o_i_trade">Trade</label>
                                                                        <small v-if="errors.trade"
                                                                            class="text-danger">{{
                                                                                errors.trade[0] }}</small>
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
                                                                        <v-select v-model="fields.cnt_id"
                                                                            :options="countryList" label="cnt_name"
                                                                            :reduce="country => country.cnt_id"
                                                                            id="country">
                                                                        </v-select>
                                                                        <label for="country">Country</label>
                                                                        <small v-if="errors.cnt_id"
                                                                            class="text-danger">{{
                                                                                errors.cnt_id[0] }}</small>
                                                                    </div>
                                                                </div>


                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="agent" v-model="fields.local_agent"
                                                                            placeholder="Agent" autocomplete="off" />
                                                                        <label for="agent">Agent</label>

                                                                    </div>
                                                                </div>

                                                                <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control" id="o_b"
                                                                            v-model="fields.opening_balance"
                                                                            placeholder="Opening Balance"
                                                                            autocomplete="off" />
                                                                        <label for="o_b">Opening Balance</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1" style="padding: 0.25rem;">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px; position: relative;">
                                                                        <select class="form-control" id="dc_type"
                                                                            v-model="fields.balance_type"
                                                                            style="width: 100%; padding: 0.375rem 0.75rem; font-size: 0.8rem; line-height: 1.5; border: 1px solid #ced4da; border-radius: 0.25rem; background-color: #fff; appearance: none; color: #6c757d;">
                                                                            <option value="">Balance Type</option>
                                                                            <option value="D">Debit</option>
                                                                            <option value="C">Credit</option>
                                                                        </select>
                                                                        <label for="dc_type"
                                                                            style="position: absolute; top: -0.35rem; left: 0.75rem; background: #fff; padding: 0 0.25rem; font-size: 0.75rem; color: #6c757d; margin-bottom: 0;">
                                                                            Balance Type
                                                                        </label>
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
                                                                            id="owner_name" v-model="fields.owner_name"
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
                                                                                        <button type="button"
                                                                                            class="btn btn-xs btn-success text-white"
                                                                                            @click="addPaymentTermRow">
                                                                                            <i
                                                                                                class="ace-icon fa fa-plus"></i>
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
                                                                                        <button type="button"
                                                                                            v-if="k !== 0"
                                                                                            class="btn btn-xs btn-danger text-white"
                                                                                            @click="removePaymentTermRow(k)">
                                                                                            <i
                                                                                                class="ace-icon fa fa-trash"></i>
                                                                                        </button>
                                                                                    </td>
                                                                                    <td>
                                                                                        <!-- <div class="form-group has-required has-float-label" style="margin-bottom: 0px"> -->
                                                                                        <v-select v-model="item.term"
                                                                                            :options="paymentTermList"
                                                                                            label="term"
                                                                                            :reduce="term => term.id"
                                                                                            @input="setPaymentTermValue(k)"
                                                                                            :id="'term' + k">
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
                                                                                        <v-select v-model="item.type"
                                                                                            :options="payment_type"
                                                                                            label="value"
                                                                                            :reduce="type => type.key"
                                                                                            :id="'type' + k">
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
                                                        <button class="btn btn-success btn-sm pull-left text-white"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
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

                                                            <div class="row"
                                                                v-for="(address, i) in fields.buyer_address" :key="i">
                                                                <div class="col-md-10">
                                                                    <div class="row">
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="address_type"
                                                                                    v-model="address.type"
                                                                                    placeholder="Address Type"
                                                                                    autocomplete="off" />
                                                                                <label for="address_type">Address
                                                                                    Type</label>
                                                                                <small
                                                                                    v-if="errors[`buyer_address.${i}.type`]"
                                                                                    class="text-danger">{{
                                                                                        errors[`buyer_address.${i}.type`][0]
                                                                                    }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="road" v-model="address.road"
                                                                                    placeholder="Road"
                                                                                    autocomplete="off" />
                                                                                <label for="road">Road</label>
                                                                                <!-- <small v-if="errors[`buyer_address.${i}.road`]" class="text-danger">{{ errors[`buyer_address.${i}.road`][0] }}</small> -->
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="village"
                                                                                    v-model="address.village"
                                                                                    placeholder="Village"
                                                                                    autocomplete="off" />
                                                                                <label for="village">Village</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="city" v-model="address.city"
                                                                                    placeholder="City"
                                                                                    autocomplete="off" />
                                                                                <label for="city">City</label>
                                                                                <small
                                                                                    v-if="errors[`buyer_address.${i}.city`]"
                                                                                    class="text-danger">{{
                                                                                        errors[`buyer_address.${i}.city`][0]
                                                                                    }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <input type="text" class="form-control"
                                                                                    id="zip" v-model="address.zip"
                                                                                    placeholder="Zip"
                                                                                    autocomplete="off" />
                                                                                <label for="zip">Zip</label>
                                                                                <small
                                                                                    v-if="errors[`buyer_address.${i}.zip`]"
                                                                                    class="text-danger">{{
                                                                                        errors[`buyer_address.${i}.zip`][0]
                                                                                    }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <v-select v-model="address.country_id"
                                                                                    :options="countryList"
                                                                                    label="cnt_name"
                                                                                    :reduce="country => country.cnt_id"
                                                                                    id="country">
                                                                                </v-select>
                                                                                <!-- <input type="text" class="form-control"
                                                                                    id="country"
                                                                                    v-model="address.country"
                                                                                    placeholder="Country" autocomplete="off" /> -->
                                                                                <label for="country">Country</label>
                                                                                <small
                                                                                    v-if="errors[`buyer_address.${i}.country_id`]"
                                                                                    class="text-danger">{{
                                                                                        errors[`buyer_address.${i}.country_id`][0]
                                                                                    }}</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 p-1">
                                                                            <div class="form-group has-float-label has-required"
                                                                                style="margin-bottom: 0px">
                                                                                <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="address.address"></textarea>
                                                                                <label for="address">Address</label>
                                                                                <small
                                                                                    v-if="errors[`buyer_address.${i}.address`]"
                                                                                    class="text-danger">{{
                                                                                        errors[`buyer_address.${i}.address`][0]
                                                                                    }}</small>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeAddressRow(i)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <button type="button"
                                                                    class="btn btn-xs btn-success text-white"
                                                                    @click="addAddressRow">
                                                                    <i class="ace-icon fa fa-plus"></i>
                                                                </button>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-12">
                                                        <button
                                                            class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>

                                                        <button
                                                            class="btn btn-primary nextBtn btn-sm text-white pull-right"
                                                            type="button" @click="nextStep(3)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>
                                                        <button
                                                            class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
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
                                                                <div class="col-8 p-1 d-flex justify-content-between"
                                                                    v-for="(brand, i) in fields.buyer_brand" :key="i">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'brand' + i" v-model="brand.br_name"
                                                                            placeholder="Brand name"
                                                                            autocomplete="off" />
                                                                        <label :for="'brand' + i">Brand Name</label>
                                                                        <small v-if="errors[`buyer_brand.${i}.br_name`]"
                                                                            class="text-danger">{{
                                                                                errors[`buyer_brand.${i}.br_name`][0]
                                                                            }}</small>
                                                                    </div>
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeBrandNameRow(i)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <button type="button"
                                                                        class="btn btn-xs btn-success text-white"
                                                                        @click="addBrandNameRow">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-12">
                                                        <button
                                                            class="btn btn-success btn-sm text-center pull-left text-white"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>

                                                        <button
                                                            class="btn btn-primary nextBtn btn-sm pull-right btn-sm text-white"
                                                            type="button" @click="nextStep(4)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>
                                                        <button
                                                            class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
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
                                                                <div class="col-8 p-1 d-flex justify-content-between"
                                                                    v-for="(contact_person, i) in fields.buyer_contact_person"
                                                                    :key="i">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'contact' + i"
                                                                            v-model="contact_person.bcontact_person"
                                                                            placeholder="name" autocomplete="off" />
                                                                        <label :for="'contact' + i">Contact Person
                                                                            Name</label>
                                                                        <small
                                                                            v-if="errors[`buyer_contact_person.${i}.bcontact_person`]"
                                                                            class="text-danger">{{
                                                                                errors[`buyer_contact_person.${i}.bcontact_person`][0]
                                                                            }}</small>
                                                                    </div>
                                                                    <div class="form-group mx-3 has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'contact' + i"
                                                                            v-model="contact_person.contact_no"
                                                                            placeholder="name" autocomplete="off" />
                                                                        <label :for="'contact_no' + i">Contact
                                                                            No.</label>
                                                                        <small
                                                                            v-if="errors[`buyer_contact_person.${i}.contact_no`]"
                                                                            class="text-danger">{{
                                                                                errors[`buyer_contact_person.${i}.contact_no`][0]
                                                                            }}</small>
                                                                    </div>
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeContactRow(i)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <button type="button"
                                                                        class="btn btn-xs btn-success text-white"
                                                                        @click="addContactRow">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-12">
                                                        <button
                                                            class="btn btn-success btn-sm text-center pull-left text-white"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>

                                                        <button
                                                            class="btn btn-primary nextBtn btn-sm pull-right btn-sm text-white"
                                                            type="button" @click="nextStep(5)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>
                                                        <button
                                                            class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
                                                            type="button" @click="backStep(3)">
                                                            Back
                                                            <i class="las la-angle-double-left f-18"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row setup-content" id="terms_conditions" v-if="step5">
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 pb-4 font-weight-bold">
                                                        <p>
                                                            Keywords: {LC_CONTRACT_NO}, {CURRENCY_NAME},
                                                            {CURRENCY_CODE},
                                                            {CONTRACT_VALUE}, {CONTRACT_DATE}, {SHIPMENT_DATE},
                                                            {EXPIRY_DATE},
                                                            {UNIT_NAME}, {SHIPMENT_COUNTRY}, {BUYER_NOTIFY}
                                                        </p>
                                                        <small class="text-danger">Use the above keywords by copying
                                                            with curly
                                                            braces according to necessary fields </small>
                                                    </div>
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left">

                                                            <div class="row pb-5">
                                                                <div class="col-12 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <editor v-model="fields.terms_conditions_one"
                                                                            api-key="faf0twj1mmowjxpb93929wl92zrhfrz3fk7q13nb8546k86o"
                                                                            :init="{
                                                                                height: 500,
                                                                                menubar: false,
                                                                                plugins: [
                                                                                    'advlist autolink lists link charmap print preview anchor',
                                                                                    'searchreplace visualblocks code fullscreen',
                                                                                    'insertdatetime media table paste code help wordcount', 'table advtable tableofcontents'
                                                                                ],
                                                                                toolbar:
                                                                                    'undo redo | formatselect | bold italic backcolor | \
                                                                                                        alignleft aligncenter alignright alignjustify | \
                                                                                                        bullist numlist outdent indent | removeformat | help | table tableofcontents'
                                                                            }" />
                                                                        <!-- <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="fields.terms_conditions_one"
                                                                                   ></textarea> -->
                                                                        <label for="address">Terms & Conditions
                                                                            One</label>
                                                                        <small v-if="errors.terms_conditions_one"
                                                                            class="text-danger">{{
                                                                                errors.terms_conditions_one[0] }}</small>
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
                                                                        <editor v-model="fields.terms_conditions_two"
                                                                            api-key="faf0twj1mmowjxpb93929wl92zrhfrz3fk7q13nb8546k86o"
                                                                            :init="{
                                                                                height: 500,
                                                                                menubar: false,
                                                                                plugins: [
                                                                                    'advlist autolink lists link charmap print preview anchor',
                                                                                    'searchreplace visualblocks code fullscreen',
                                                                                    'insertdatetime media table paste code help wordcount', 'table advtable tableofcontents'
                                                                                ],
                                                                                toolbar:
                                                                                    'undo redo | formatselect | bold italic backcolor | \
           alignleft aligncenter alignright alignjustify | \
           bullist numlist outdent indent | removeformat | help | table tableofcontents'
                                                                            }" />
                                                                        <!-- <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="fields.terms_conditions_two"
                                                                                    ></textarea> -->
                                                                        <label for="address">Terms & Conditions
                                                                            Two</label>
                                                                        <small v-if="errors.terms_conditions_two"
                                                                            class="text-danger">{{
                                                                                errors.terms_conditions_two[0] }}</small>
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
                                                                        <editor v-model="fields.terms_conditions_three"
                                                                            api-key="faf0twj1mmowjxpb93929wl92zrhfrz3fk7q13nb8546k86o"
                                                                            :init="{
                                                                                height: 500,
                                                                                menubar: false,
                                                                                plugins: [
                                                                                    'advlist autolink lists link charmap print preview anchor',
                                                                                    'searchreplace visualblocks code fullscreen',
                                                                                    'insertdatetime media table paste code help wordcount', 'table advtable tableofcontents'
                                                                                ],
                                                                                toolbar:
                                                                                    'undo redo | formatselect | bold italic backcolor | \
           alignleft aligncenter alignright alignjustify | \
           bullist numlist outdent indent | removeformat | help | table tableofcontents'
                                                                            }" />
                                                                        <!-- <textarea class="form-control" rows="2"
                                                                                    id="address"
                                                                                    v-model="fields.terms_conditions_three"
                                                                                    ></textarea> -->
                                                                        <label for="address">Terms & Conditions
                                                                            Three</label>
                                                                        <small v-if="errors.terms_conditions_three"
                                                                            class="text-danger">{{
                                                                                errors.terms_conditions_three[0] }}</small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button
                                                            class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>

                                                        <button
                                                            class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(6)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button
                                                            class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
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
                                                                <div class="col-8 p-1 d-flex justify-content-between"
                                                                    v-for="(sample, i) in fields.buyer_sample" :key="i">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px;width: 80%;">
                                                                        <input type="text" class="form-control"
                                                                            :id="'sample' + i"
                                                                            v-model="sample.sample_name"
                                                                            placeholder="name" autocomplete="off" />
                                                                        <label :for="'sample' + i">Buyer Sample
                                                                            Type</label>
                                                                        <small v-if="errors[`sample.${i}.sample_name`]"
                                                                            class="text-danger">{{
                                                                                errors[`sample.${i}.sample_name`][0]
                                                                            }}</small>
                                                                    </div>
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeSampleRow(i)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <button type="button"
                                                                        class="btn btn-xs btn-success text-white"
                                                                        @click="addSampleRow">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-12">
                                                        <button
                                                            class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>

                                                        <button
                                                            class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(7)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button
                                                            class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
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
                                                                    <v-select
                                                                        v-model="fields.buyer_size_group.product_type"
                                                                        :options="productType" label="prd_type_name"
                                                                        :reduce="product => product.prd_type_name"
                                                                        id="product">
                                                                    </v-select>
                                                                    <label for="name">Product Type</label>
                                                                    <small v-if="errors.product_type"
                                                                        class="text-danger">{{
                                                                            errors.product_type[0] }}</small>
                                                                </div>
                                                            </div>


                                                            <div class="col-4 p-1">
                                                                <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <v-select v-model="fields.buyer_size_group.gender"
                                                                        :options="gender" label="gender"
                                                                        :reduce="gender => gender"
                                                                        id="gender"></v-select>
                                                                    <label for="name">Gender</label>
                                                                    <small v-if="errors.gender" class="text-danger">{{
                                                                        errors.gender[0] }}</small>
                                                                </div>
                                                            </div>

                                                            <div class="col-4 p-1">
                                                                <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <input type="text" class="form-control" id="name"
                                                                        v-model="fields.buyer_size_group.size_group"
                                                                        placeholder="Name" autocomplete="off" />
                                                                    <label for="name">Size Group</label>
                                                                    <small v-if="errors.size_group"
                                                                        class="text-danger">{{
                                                                            errors.size_group[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-12">
                                                                <h5 class="mb-1 ">
                                                                    Select Size Group:
                                                                </h5>
                                                            </div>
                                                            <div class="col-12">

                                                                <accordion class="mb-4" v-for="(size, i) in sizeGroup"
                                                                    :key="i">
                                                                    <template v-slot:title>
                                                                        <span class="font-semibold text-xl">{{ i
                                                                        }}</span>
                                                                    </template>
                                                                    <template v-slot:content>
                                                                        <template
                                                                            v-if="i === 'M' || i === 'Y' || i === 'L'">
                                                                            <ul class="checkbox row m-0 p-0"
                                                                                style="list-style:none;border: 1px solid #dddddd;">
                                                                                <div v-for="(s, si) in size" :key="si"
                                                                                    class="col-sm-2 col-xs-2 py-2">
                                                                                    <li>
                                                                                        <input type='checkbox'
                                                                                            v-model="fields.buyer_size_group.size_list"
                                                                                            class='group-input-size'
                                                                                            :id="'size_' + s"
                                                                                            :value="s" />
                                                                                        <label :for="'size_' + s">{{ s
                                                                                        }}</label>
                                                                                    </li>
                                                                                </div>
                                                                            </ul>
                                                                        </template>
                                                                        <template
                                                                            v-if="i === 'D/L' || i === 'DL' || i === 'D/D' || i === 'DxD'">
                                                                            <ul class="checkbox row m-0 p-0"
                                                                                style="list-style:none;border: 1px solid #dddddd;">
                                                                                <div class="col-md-12 px-3"
                                                                                    v-for="(ss, ssi) in size"
                                                                                    :key="ssi">
                                                                                    <div class="row m-0"
                                                                                        style="background: rgba(252, 219, 141,0.6);">
                                                                                        <div class="col-md-1 py-2">{{
                                                                                            ssi }}</div>
                                                                                        <div class="col-md-11 py-2">
                                                                                            <div class="row p-0 m-0">
                                                                                                <div v-for="(s, si) in ss"
                                                                                                    :key="ssi + si"
                                                                                                    class="col-sm-2 col-xs-2 py-0 bb-2">
                                                                                                    <li>
                                                                                                        <input
                                                                                                            type='checkbox'
                                                                                                            v-model="fields.buyer_size_group.size_list"
                                                                                                            class='group-input-size'
                                                                                                            :id="'size_' + ss"
                                                                                                            :value="s.size" />
                                                                                                        <label
                                                                                                            :for="'size_' + ss">{{
                                                                                                                s.size
                                                                                                            }}</label>
                                                                                                    </li>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                </div>
                                                                            </ul>
                                                                        </template>
                                                                        <template v-if="i === 'Digit'">
                                                                            <ul class="checkbox row m-0 p-0"
                                                                                style="list-style:none;border: 1px solid #dddddd;">
                                                                                <div class="col-md-12 px-3"
                                                                                    v-for="(ss, ssi) in size"
                                                                                    :key="ssi">
                                                                                    <template v-for="(s, si) in ss">
                                                                                        <div class="row m-0" :key="si"
                                                                                            style="background: rgba(252, 219, 141,0.6);">
                                                                                            <div class="col-md-1 py-2">
                                                                                                {{ si }}</div>
                                                                                            <div class="col-md-11 py-2">
                                                                                                <div
                                                                                                    class="row p-0 m-0">
                                                                                                    <div v-for="(sz, szi) in s"
                                                                                                        :key="szi"
                                                                                                        class="col-sm-2 col-xs-2 py-0 bb-2">
                                                                                                        <li>
                                                                                                            <input
                                                                                                                type='checkbox'
                                                                                                                v-model="fields.buyer_size_group.size_list"
                                                                                                                class='group-input-size'
                                                                                                                :id="'size_' + szi"
                                                                                                                :value="sz" />
                                                                                                            <label
                                                                                                                :for="'size_' + szi">{{
                                                                                                                    sz
                                                                                                                }}</label>
                                                                                                        </li>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </template>


                                                                                </div>
                                                                            </ul>
                                                                        </template>
                                                                    </template>
                                                                </accordion>

                                                                <!-- <accordion class="mb-8">
      <template v-slot:title>
        <span class="font-semibold text-xl">Accordion 2</span>
      </template>
      <template v-slot:content>
        <p>
          <b>Lorem</b>, ipsum dolor sit amet consectetur adipisicing elit. Quia,
          porro. Non a excepturi, voluptatibus ipsam magnam, eligendi,
          accusantium ipsa quae quis praesentium voluptate saepe ullam sint ea
          itaque consectetur impedit?
        </p>
      </template>
    </accordion> -->
                                                            </div>
                                                        </div>



                                                    </div>
                                                    <div class="col-md-12">
                                                        <button
                                                            class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>

                                                        <button
                                                            class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(8)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button
                                                            class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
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
                                                                    <input type="text" class="form-control" id="name"
                                                                        v-model="fields.buyer_season.se_name"
                                                                        placeholder="Name" autocomplete="off" />
                                                                    <label for="name">Season Name</label>
                                                                    <small v-if="errors.se_name" class="text-danger">{{
                                                                        errors.se_name[0] }}</small>
                                                                </div>
                                                            </div>


                                                            <div class="col-4 p-1">
                                                                <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <input type="month" class="form-control" id="name"
                                                                        v-model="fields.buyer_season.se_start"
                                                                        placeholder="Name" autocomplete="off" />
                                                                    <label for="name">Start Month Year</label>
                                                                    <small v-if="errors.se_start" class="text-danger">{{
                                                                        errors.se_start[0] }}</small>

                                                                </div>
                                                            </div>

                                                            <div class="col-4 p-1">
                                                                <div class="form-group has-float-label has-required"
                                                                    style="margin-bottom: 0px">
                                                                    <input type="month" class="form-control" id="name"
                                                                        v-model="fields.buyer_season.se_end"
                                                                        placeholder="Name" autocomplete="off" />
                                                                    <label for="name">End Month Year</label>
                                                                    <small v-if="errors.se_end" class="text-danger">{{
                                                                        errors.se_end[0]
                                                                    }}</small>

                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-12">
                                                        <button
                                                            class="btn btn-success btn-sm text-center text-white pull-left"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>

                                                        <button
                                                            class="btn btn-primary nextBtn btn-sm pull-right text-white"
                                                            type="button" @click="nextStep(9)">
                                                            Continue
                                                            <i class="las la-angle-double-right f-18"></i>
                                                        </button>

                                                        <button
                                                            class="btn btn-warning nextBtn btn-sm pull-right text-white mr-3"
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
                                                                        <small v-if="errors.account_name"
                                                                            class="text-danger">{{
                                                                                errors.account_name[0] }}</small>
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
                                                                        <small v-if="errors.account_no"
                                                                            class="text-danger">{{
                                                                                errors.account_no[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select
                                                                            v-model="fields.buyer_bank_account.bank_id"
                                                                            @input="branchList()" :options="bankList"
                                                                            label="bank_name" :reduce="bank => bank.id"
                                                                            placeholder="Select bank"
                                                                            class="wd100"></v-select>
                                                                        <!-- <input type="text" class="form-control"
                                                                            id="Photo" v-model="fields.buyer_bank_account.bank_id"
                                                                            placeholder="Bank Name"
                                                                            autocomplete="off" /> -->
                                                                        <label class="bank_id" for="bank_id">Bank
                                                                            Name</label>
                                                                        <small v-if="errors.bank_id"
                                                                            class="text-danger">{{
                                                                                errors.bank_id[0] }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select
                                                                            v-model="fields.buyer_bank_account.bank_branch_id"
                                                                            :options="bankBranchList"
                                                                            label="branch_name"
                                                                            :reduce="branch => branch.id"
                                                                            placeholder="Select branch"
                                                                            class="wd100"></v-select>
                                                                        <!-- <input type="text" class="form-control"
                                                                            id="Photo" v-model="fields.buyer_bank_account.branch"
                                                                            placeholder="Bank Name"
                                                                            autocomplete="off" /> -->
                                                                        <label class="branch"
                                                                            for="branch">Branch</label>
                                                                        <!-- <small v-if="errors.branch" class="text-danger">{{ errors.branch[0] }}</small> -->
                                                                    </div>
                                                                </div>
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <v-select
                                                                            v-model="fields.buyer_bank_account.currency_id"
                                                                            :options="currencyList"
                                                                            label="currency_name"
                                                                            :reduce="currency => currency.id"
                                                                            placeholder="Select Currency" class="wd100">

                                                                        </v-select>

                                                                        <label class="currency"
                                                                            for="currency">Currency</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="file" class="form-control"
                                                                            id="bank_guarantee" ref="file2"
                                                                            v-on:change="onBankGuaranteeChange"
                                                                            placeholder="bank_guarantee"
                                                                            autocomplete="off" />
                                                                        <label class="bank_guarantee"
                                                                            for="bank_guarantee">Bank
                                                                            Guarantee</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-12">
                                                        <button class="btn btn-success btn-sm pull-left text-white"
                                                            type="button"
                                                            @click="modalType === 'Add' ? save() : update()">
                                                            <i class="fa fa-save"></i> Save and Confirm
                                                        </button>
                                                        <button
                                                            class="btn btn-warning nextBtn btn-sm pull-right text-white"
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
import Editor from '@tinymce/tinymce-vue';
import Accordion from "./Accordion";
export default {
    name: "MerchSupplier",
    components: {
        'editor': Editor, 'accordion': Accordion,
    },
    data() {
        return {
            isOpen: false,
            filterNameInput: "",
            filterPhoneInput: "",
            filterMobileInput: "",
            filterEmailInput: "",
            buyerModal: false,
            dialogDelete: false,
            dialog: false,
            modalType: 'Add',
            modalTitle: '',
            step1: true,
            step2: false,
            step3: false,
            step4: false,
            step5: false,
            step6: false,
            step7: false,
            step8: false,
            step9: false,
            fields: {
                b_id: "",
                b_name: "",
                b_shortname: "",
                buyer_email: "",
                b_address: "",
                phone: "",
                mobile: "",
                cnt_id: "",
                tin: "",
                trade: "",
                bin: "",
                vat: "",
                opening_balance: "",
                balance_type: "",
                website: "",
                owner_name: "",
                owner_nid: "",
                owner_contact: "",
                terms_conditions_one: "",
                terms_conditions_two: "",
                terms_conditions_three: "",
                local_agent: "",

                payment_term: [
                    { id: '', term: '', percentage: '', days: '', type: '' }
                ],
                buyer_address: [
                    { id: '', mr_supplier_id: '', type: '', road: '', village: '', city: '', zip: '', country_id: '', address: '' }
                ],
                buyer_contact_person: [
                    { bcont_id: '', b_id: '', bcontact_person: '', contact_no: '' }
                ],
                buyer_brand: [
                    { br_id: '', b_id: '', br_name: '' }
                ],
                buyer_sample: [
                    { sample_id: '', b_id: '', sample_name: '' }
                ],
                buyer_size_group: {
                    product_type: "",
                    gender: "",
                    size_group: "",
                    size_list: []
                },
                buyer_season: { se_id: '', se_name: '', b_id: '', se_start: '', se_end: '' },
                buyer_bank_account: { id: '', mr_buyer_id: '', account_name: '', account_no: '', bank_id: '', bank_branch_id: '', currency_id: '' },
            },
            gender: ["Men's", "Ladies", "Boys/Girls", "Girls", "Women's", "Men's & Ladies", "Baby Boys/Girls"],
            bankList: [],
            bankBranchList: [],
            product_type: [],
            currencyList: [],
            countryList: [],
            paymentTermList: [],
            sizeGroup: [],
            buyer_photo: "",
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
                    text: "Email",
                    value: "buyer_email",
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
                    text: "TIN No.",
                    value: "tin",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Trade No.",
                    value: "trade",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "BIN No.",
                    value: "bin",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "VAT No.",
                    value: "vat",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Opening Balance",
                    value: "opening_balance",
                    align: "center",
                    filterable: false,
                    divider: true,
                },

                {
                    text: "Balance Type",
                    value: "balance_type",
                    align: "center",
                    filterable: false,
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
            payment_type: [{ 'key': 1, 'value': 'paid' }, { 'key': 2, 'value': 'Due' }],
            errors: {}
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.buyers;
        this.productType = this.attributes.productType;
        this.currencyList = this.attributes.currencies;
        this.countryList = this.attributes.countries;
        this.bankList = this.attributes.banks;
        this.paymentTermList = this.attributes.payment_terms;
        this.sizeGroup = this.attributes.size_group;
        console.log(this.attributes);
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

        addBuyer() {
            this.fields = {
                b_id: "",
                b_name: "",
                b_shortname: "",
                buyer_email: "",
                b_address: "",
                phone: "",
                mobile: "",
                cnt_id: "",
                tin: "",
                trade: "",
                bin: "",
                vat: "",
                website: "",
                owner_name: "",
                owner_nid: "",
                owner_contact: "",
                opening_balance: "",
                balance_type: "",
                terms_conditions_one: "",
                terms_conditions_two: "",
                terms_conditions_three: "",
                local_agent: "",

                payment_term: [
                    { id: '', term: '', percentage: '', days: '', type: '' }
                ],
                buyer_address: [
                    { id: '', mr_supplier_id: '', type: '', road: '', village: '', city: '', zip: '', country_id: '', address: '' }
                ],
                buyer_contact_person: [
                    { bcont_id: '', b_id: '', bcontact_person: '', contact_no: '' }
                ],
                buyer_brand: [
                    { br_id: '', b_id: '', br_name: '' }
                ],
                buyer_sample: [
                    { sample_id: '', b_id: '', sample_name: '' }
                ],
                buyer_size_group: {
                    product_type: "",
                    gender: "",
                    size_group: "",
                    size_list: []
                },
                buyer_season: { se_id: '', se_name: '', b_id: '', se_start: '', se_end: '' },
                buyer_bank_account: { id: '', mr_buyer_id: '', account_name: '', account_no: '', bank_id: '', bank_branch_id: '', currency_id: '' },
            };
            this.bankBranchList = [];
            this.buyer_photo = "";
            this.bank_guarantee = "";
            this.buyerModal = true;

            this.step1 = true;
            this.step2 = false;
            this.step3 = false;
            this.step4 = false;
            this.step5 = false;
            this.step6 = false,
                this.step7 = false,
                this.step8 = false,
                this.step9 = false,

                this.modalType = 'Add';
            this.modalTitle = `Add New Buyer`;
            this.errors = {};
        },
        onPhotoChange(e) {
            this.buyer_photo = e.target.files[0];
        },

        onBankGuaranteeChange(e) {
            this.bank_guarantee = e.target.files[0];
        },

        addPaymentTermRow() {
            this.fields.payment_term.push({ id: '', term: '', percentage: '', days: '', type: '' });
        },
        removePaymentTermRow(index) {
            if (this.fields.payment_term.length !== 1) {
                this.fields.payment_term.splice(index, 1);
            }
        },

        addAddressRow() {
            this.fields.buyer_address.push({ id: '', mr_supplier_id: '', type: '', road: '', village: '', city: '', zip: '', country_id: '', address: '' });
        },
        removeAddressRow(index) {
            if (this.fields.buyer_address.length !== 1) {
                this.fields.buyer_address.splice(index, 1);
            }
        },


        addContactRow() {
            this.fields.buyer_contact_person.push({ bcont_id: '', b_id: '', bcontact_person: '', contact_no: '' });
        },
        removeContactRow(index) {
            if (this.fields.buyer_contact_person.length !== 1) {
                this.fields.buyer_contact_person.splice(index, 1);
            }
        },

        addBrandNameRow() {
            this.fields.buyer_brand.push({ br_id: '', b_id: '', br_name: '' });
        },
        removeBrandNameRow(index) {
            if (this.fields.buyer_brand.length !== 1) {
                this.fields.buyer_brand.splice(index, 1);
            }
        },

        addSampleRow() {
            this.fields.buyer_sample.push({ sample_id: '', b_id: '', sample_name: '' });
        },
        removeSampleRow(index) {
            if (this.fields.buyer_sample.length !== 1) {
                this.fields.buyer_sample.splice(index, 1);
            }
        },


        setPaymentTermValue(i) {
            const term = this.fields.payment_term[i].term;
            const payment_term = this.paymentTermList.filter(item => item.id === term);
            if (payment_term.length > 0) {
                this.fields.payment_term[i].percentage = payment_term[0].percentage;
                this.fields.payment_term[i].days = payment_term[0].days;
                this.fields.payment_term[i].type = parseInt(payment_term[0].type);
            }
        },
        branchList() {

            let bankList = this.bankList.filter((bank) => {
                return parseInt(bank.id) == parseInt(this.fields.buyer_bank_account.bank_id)
            });
            if (bankList.length) {
                this.bankBranchList = bankList[0].branches;
            } else {
                this.bankBranchList = [];
            }
        },

        save() {
            const config = {
                headers: {
                    'content-type': 'multipart/form-data',
                }
            }
            let formData = new FormData();
            formData.append('buyer_photo', this.buyer_photo);
            // formData.append('authorization_letter', this.authorization_letter);
            formData.append('bank_guarantee', this.bank_guarantee);
            formData.append('buyer_info', JSON.stringify(this.fields));
            formData.append('step', JSON.stringify({
                step1: this.step1,
                step2: this.step2,
                step3: this.step3,
                step4: this.step4,
                step5: this.step5,
                step6: this.step6,
                step7: this.step7,
                step8: this.step8,
                step9: this.step9,
            }));

            this.errors = {};
            axios.post("/merch/setup/buyer", formData, config)
                .then((response) => {
                    if (response.data.status === true) {
                        this.filteredData.unshift(response.data.value);
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                        this.buyerModal = false;
                    } else {
                        this.errors = response.data.errors;
                        console.log(this.errors);
                    }
                })
                .catch(err => console.log(err));
        },
        editItem(data, k) {
            this.errors = {};
            try {
                axios.get('/merch/setup/buyer/' + data.b_id + '/edit')
                    .then(response => {
                        if (response.data.status === true) {
                            this.fields = {

                                b_id: response.data.buyer.b_id,
                                cnt_id: parseInt(response.data.buyer.cnt_id),
                                b_name: response.data.buyer.b_name,
                                b_shortname: response.data.buyer.b_shortname,
                                buyer_email: response.data.buyer.buyer_email,
                                b_address: response.data.buyer.b_address,
                                phone: response.data.buyer.phone,
                                mobile: response.data.buyer.mobile,
                                tin: response.data.buyer.tin,
                                trade: response.data.buyer.trade,
                                bin: response.data.buyer.bin,
                                vat: response.data.buyer.vat,
                                opening_balance: response.data.buyer.opening_balance,
                                balance_type: response.data.buyer.balance_type,
                                website: response.data.buyer.website,
                                owner_name: response.data.buyer.owner_name,
                                owner_nid: response.data.buyer.owner_nid,
                                owner_contact: response.data.buyer.owner_contact,
                                terms_conditions_one: response.data.buyer.terms_conditions_one,
                                terms_conditions_two: response.data.buyer.terms_conditions_two,
                                terms_conditions_three: response.data.buyer.terms_conditions_three,
                                local_agent: response.data.buyer.local_agent,

                                payment_term: response.data.buyer_payment_term.length > 0 ? response.data.buyer_payment_term : [{ id: '', term: '', percentage: '', days: '', type: '' }],
                                buyer_address: response.data.buyer_address.length > 0 ? response.data.buyer_address : [{ id: '', mr_supplier_id: '', type: '', road: '', village: '', city: '', zip: '', country_id: '', address: '' }],
                                buyer_brand: response.data.buyer_brand.length > 0 ? response.data.buyer_brand : [{ br_id: '', b_id: '', br_name: '' }],
                                buyer_contact_person: response.data.buyer_contact.length > 0 ? response.data.buyer_contact : [{ bcont_id: '', b_id: '', bcontact_person: '', contact_no: '' }],
                                buyer_sample: response.data.buyer_sample.length > 0 ? response.data.buyer_sample : [{ sample_id: '', b_id: '', sample_name: '' }],
                                buyer_season: response.data.buyer_season ? response.data.buyer_season : { se_id: '', se_name: '', b_id: '', se_start: '', se_end: '' },
                                buyer_bank_account: response.data.buyer_bank ? response.data.buyer_bank : { id: '', mr_buyer_id: '', account_name: '', account_no: '', bank_id: '', bank_branch_id: '', currency_id: '' },
                                buyer_size_group: response.data.buyer_size_group.size_group ? response.data.buyer_size_group : { id: "", product_type: "", gender: "", size_group: "", size_list: [] },
                                index: k
                            };
                            if (response.data.buyer_bank) {
                                this.branchList();
                            }

                            this.buyer_photo = "";
                            this.bank_guarantee = "";
                            this.step1 = true;
                            this.step2 = false;
                            this.step3 = false;
                            this.step4 = false;
                            this.step5 = false;
                            this.step6 = false;
                            this.step7 = false;
                            this.step8 = false;
                            this.step9 = false;
                            this.modalType = 'Edit';
                            this.modalTitle = `Edit ${this.fields.b_name}`;
                            this.buyerModal = true;
                        } else {
                            $.notify(response.data.message, 'error');
                        }
                    })
            } catch (e) {
                console.log(e)
            }
        },
        update() {
            const config = {
                headers: {
                    'content-type': 'multipart/form-data',
                }
            }
            let formData = new FormData();
            formData.append('buyer_photo', this.buyer_photo);
            // formData.append('authorization_letter', this.authorization_letter);
            formData.append('bank_guarantee', this.bank_guarantee);
            formData.append('buyer_info', JSON.stringify(this.fields));
            formData.append('step', JSON.stringify({
                step1: this.step1,
                step2: this.step2,
                step3: this.step3,
                step4: this.step4,
                step5: this.step5,
                step6: this.step6,
                step7: this.step7,
                step8: this.step8,
                step9: this.step9,
            }));

            this.errors = {};

            axios.post("/merch/setup/buyer-update", formData, config)
                .then((response) => {
                    if (response.data.status === true) {
                        var k = this.fields.index;
                        this.filteredData[k].b_name = response.data.value.b_name;
                        this.filteredData[k].b_shortname = response.data.value.b_shortname;
                        this.filteredData[k].local_agent = response.data.value.local_agent;
                        this.filteredData[k].buyer_email = response.data.value.buyer_email;
                        this.filteredData[k].phone = response.data.value.phone;
                        this.filteredData[k].tin = response.data.value.tin;
                        this.filteredData[k].trade = response.data.value.trade;
                        this.filteredData[k].bin = response.data.value.bin;
                        this.filteredData[k].vat = response.data.value.vat;
                        this.filteredData[k].opening_balance = response.data.value.opening_balance;
                        this.filteredData[k].balance_type = response.data.value.balance_type;
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                        this.buyerModal = false;
                    } else {
                        this.errors = response.data.errors;
                        console.log(this.errors);
                    }
                })
                .catch(err => console.log(err));
        },
        nextStep(step) {
            this.errors = {};
            if (step === 2) {
                this.errors = {
                    b_name: [],
                    country: [],
                    b_shortname: []
                };
                if (!this.fields.b_name) {
                    this.errors.b_name = ["The buyer name field is required"];
                }
                if (!this.fields.b_shortname) {
                    this.errors.b_shortname = ["The buyer short name field is required"];
                }
                if (!this.fields.cnt_id) {
                    this.errors.cnt_id = ["The country type field is required"];
                }

                if (this.fields.b_name && this.fields.b_shortname && this.fields.cnt_id) {
                    this.step1 = false;
                    this.step2 = true;
                }
            }
            if (step === 3) {
                this.errors = {
                    [`buyer_address.0.type`]: [],
                    [`buyer_address.0.address`]: [],
                    [`buyer_address.0.city`]: [],
                    [`buyer_address.0.zip`]: [],
                    [`buyer_address.0.country_id`]: [],
                };
                if (!this.fields.buyer_address[0].type) {
                    this.errors[`buyer_address.0.type`] = ["The address type field is required"];
                }
                if (!this.fields.buyer_address[0].address) {
                    this.errors[`buyer_address.0.address`] = ["The address field is required"];
                }
                if (!this.fields.buyer_address[0].city) {
                    this.errors[`buyer_address.0.city`] = ["The city field is required"];
                }
                if (!this.fields.buyer_address[0].zip) {
                    this.errors[`buyer_address.0.zip`] = ["The zip field is required"];
                }
                if (!this.fields.buyer_address[0].country_id) {
                    this.errors[`buyer_address.0.country_id`] = ["The country field is required"];
                }
                if (this.fields.buyer_address[0].type && this.fields.buyer_address[0].address &&
                    this.fields.buyer_address[0].city && this.fields.buyer_address[0].zip && this.fields.buyer_address[0].country_id) {
                    this.step2 = false;
                    this.step3 = true;
                }
            }
            if (step === 4) {
                this.errors = {
                    [`buyer_brand.0.br_name`]: []
                };
                if (!this.fields.buyer_brand[0].br_name) {
                    this.errors[`buyer_brand.0.br_name`] = ["The brand field is required"];
                } else {
                    this.step3 = false;
                    this.step4 = true;
                }
            }
            if (step === 5) {
                this.errors = {
                    [`buyer_contact_person.0.bcontact_person`]: [],
                    [`buyer_contact_person.0.contact_no`]: [],
                };
                if (!this.fields.buyer_contact_person[0].bcontact_person) {
                    this.errors[`buyer_contact_person.0.bcontact_person`] = ["The contact person field is required"];
                }
                if (!this.fields.buyer_contact_person[0].contact_no) {
                    this.errors[`buyer_contact_person.0.contact_no`] = ["The contact no field is required"];
                }

                if (this.fields.buyer_contact_person[0].bcontact_person && this.fields.buyer_contact_person[0].contact_no) {
                    this.step4 = false;
                    this.step5 = true;
                }
            }
            if (step === 6) {
                this.errors = {
                    terms_conditions_one: [],
                    terms_conditions_two: [],
                    terms_conditions_three: [],

                };
                if (!this.fields.terms_conditions_one) {
                    this.errors.terms_conditions_one = ["The terms conditions one field is required"];
                }
                if (!this.fields.terms_conditions_two) {
                    this.errors.terms_conditions_two = ["The terms conditions two field is required"];
                }
                if (!this.fields.terms_conditions_three) {
                    this.errors.terms_conditions_three = ["The terms conditions three field is required"];
                }
                if (this.fields.terms_conditions_one && this.fields.terms_conditions_two && this.fields.terms_conditions_three) {
                    this.step5 = false;
                    this.step6 = true;
                }

            }
            if (step === 7) {
                this.errors = {
                    [`buyer_sample.0.sample_name`]: []
                };
                if (!this.fields.buyer_sample[0].sample_name) {
                    this.errors[`buyer_sample.0.sample_name`] = ["The sample name field is required"];
                } else {
                    this.step6 = false;
                    this.step7 = true;
                }


            }
            if (step === 8) {
                this.errors = {
                    product_type: [],
                    gender: [],
                    size_group: [],
                };
                if (!this.fields.buyer_size_group.product_type) {
                    this.errors.product_type = ["The product type field is required"];
                }
                if (!this.fields.buyer_size_group.gender) {
                    this.errors.gender = ["The gender field is required"];
                }
                if (!this.fields.buyer_size_group.size_group) {
                    this.errors.size_group = ["The size group field is required"];
                }

                if (this.fields.buyer_size_group.product_type && this.fields.buyer_size_group.gender && this.fields.buyer_size_group.size_group) {
                    this.step7 = false;
                    this.step8 = true;
                }


            }
            if (step === 9) {
                this.errors = {
                    se_name: [],
                    se_start: [],
                    se_end: [],
                };
                if (!this.fields.buyer_season.se_name) {
                    this.errors.se_name = ["The season name field is required"];
                }
                if (!this.fields.buyer_season.se_start) {
                    this.errors.se_start = ["The start month year field is required"];
                }
                if (!this.fields.buyer_season.se_end) {
                    this.errors.se_end = ["The end month year field is required"];
                }

                if (this.fields.buyer_season.se_name && this.fields.buyer_season.se_start && this.fields.buyer_season.se_end) {
                    this.step8 = false;
                    this.step9 = true;
                }

            }
        },
        backStep(step) {
            this.errors = {};
            if (step === 1) {
                this.step1 = true;
                this.step2 = false;
            }
            if (step === 2) {
                this.step2 = true;
                this.step3 = false;
            }
            if (step === 3) {
                this.step3 = true;
                this.step4 = false;
            }
            if (step === 4) {
                this.step4 = true;
                this.step5 = false;
            }
            if (step === 5) {
                this.step5 = true;
                this.step6 = false;
            }
            if (step === 6) {
                this.step6 = true;
                this.step7 = false;
            }
            if (step === 7) {
                this.step7 = true;
                this.step8 = false;
            }
            if (step === 8) {
                this.step8 = true;
                this.step9 = false;
            }
        }
    }

};
</script>
<style>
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

.action-btn::after {
    display: none !important;
}
</style>