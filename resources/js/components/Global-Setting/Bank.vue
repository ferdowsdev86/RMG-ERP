<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button v-if="attributes.bank_add" class="btn btn-primary btn-sm" @click="addbank"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      Bank List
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

                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) +1 }}
                                    </template>
                                    <template v-slot:item.actions="{ item }">  
                                    <a v-if="attributes.bank_edit" class='btn btn-xs btn-info text-white' @click="editBank(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <a v-if="permission || attributes.bank_delete" class='btn btn-xs btn-danger text-white' @click="deleteBank(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                    <a v-if="attributes.bank_view" class='btn btn-xs btn-success text-white' @click="bankBranch(item, tableData.indexOf(item))" ><i class="fa fa-university"></i></a>
                                    <a v-if="attributes.bank_tc" class='btn btn-xs btn-primary text-white'  @click="editBankTermsConditions(item, tableData.indexOf(item))" ><i class="fa fa-info-circle"></i></a>
                                   
                                    </template>
                                    <template v-slot:item.type="{ item }">
                                     <p v-if="item.type==1">Local</p>
                                     <p v-if="item.type==2">Foreign</p>
                                    </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                       <!-- edit-modal -->
                <v-row justify="center">
                    <v-dialog
                    v-model="dialog"
                    persistent
                    max-width="700px"
                    >

                    <v-card>
                        <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">Edit Bank Information</h6>
                        </v-card-title>
                        <v-card-text class="card-padding">
                        <v-container>
                                   <div class="row">
                                    <div class="col">
                                        <form  enctype="multipart/form-data">

                                             <div class="row setup-content" id="address" >
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">
                                                                         <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Bank Account:
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="bank_name" v-model="fieldsEdit.bank_name"
                                                                            placeholder="Bank Name" autocomplete="off" />
                                                                        <label for="bank_name">Bank Name</label>
                                                                    </div>
                                                                </div>

                                                            <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="short_code" v-model="fieldsEdit.short_code"
                                                                            placeholder="Short Code" autocomplete="off" />
                                                                        <label for="short_code">Short Code</label>
                                                                    </div>
                                                             </div>

                                                                               <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                         <v-select v-model="fieldsEdit.type" 
                                                                         :options="types" label="value" 
                                                                         :reduce="(types)=>types.key"
                                                                          id="type">
                                                                        </v-select>
                                                                         <template slot="option.id" slot-scope="option">
                                                                           <div style="display: flex; align-items: baseline">
                                                                                <p>
                                                                            {{ option.type}}
                                                                                 </p>
                                                                             </div>
                                                                           </template>
                                                                        <label for="type">Type</label>
                                                                    </div>
                                                                </div>
                                                            </div>
															
															<div class="row">
                                                                 <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Branch:
                                                                    </h3>
                                                                 </div>
                                                            </div>
															
															    <div class="row" v-for="(branch,i) in fieldsEdit.branch_informtion" :key="i">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'branch_name-'+i" v-model="branch.branch_name"
                                                                            placeholder="Branch Name" autocomplete="off" 
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                        <label :for="'branch_name-'+i">Branch Name</label>
                                                                    
                                                                    </div>
                                                                </div>

                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'branch_code-'+i" v-model="branch.branch_code"
                                                                            placeholder="Branch Code" autocomplete="off" 
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                            
                                                                        <label :for="'branch_code-'+i">Branch Code</label>
                                                                        
                                                                    </div>
                                                             </div>
															 
															  <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'routing_no-'+i" v-model="branch.routing_no"
                                                                            placeholder="Routing No" autocomplete="off"
                                                                            :readonly="attributes.bank_branch == false"
                                                                             />
                                                                        <label :for="'routing_no-'+i">Routing No</label>
                                                                        
                                                                    </div>
                                                             </div>
															 
															 <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                             :id="'swift_code-'+i" v-model="branch.swift_code"
                                                                            placeholder="Swift Code" autocomplete="off" 
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                        <label :for="'swift_code-'+i">Swift Code</label>
                                                                         
                                                                    </div>
                                                             </div>
                                                             
															 <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'address-'+i"
                                                                             v-model="branch.address"
                                                                            placeholder="Address" autocomplete="off"
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                        <label :for="'address-'+i">Address</label>
                                                                         
                                                                    </div>
                                                             </div>

                                                                <div class="col-md-1">
                                                                    <button v-if="i !== 0 && permission"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeEditBankRow(i)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                               
                                                            </div>
                                                            <div class="col-md-6">
                                                                <button type="button" class="btn btn-xs btn-success text-white"
                                                                        @click="addEditBankRow">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                </button>
                                                            </div>
                                                             <div class="col-md-6">
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                        </v-container>
                        <small class="required-indicator-color">*indicates required field</small>
                        </v-card-text>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialog = false"
                        >
                            Close
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="update()"
                        >
                            Update
                        </v-btn>
                        </v-card-actions>
                    </v-card>
                    </v-dialog>
                </v-row>

                <!-- branch model-->
                <v-row justify="center">
                    <v-dialog
                    v-model="dialogBranch"
                    persistent
                    max-width="700px"
                    >

                    <v-card>

                        <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">Branch Information</h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                        <v-container>

                                   <div class="row">
                                    <div class="col">
                                             <div class="row setup-content" id="address" >
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">
                                                                         <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Bank Account:
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4 text-center p-0 m-0">
                                                                 <p class="m-0"><b>Bank Name :</b> {{fieldsEdit.bank_name}}</p>
                                                                </div>

                                                                 <div class="col-4 text-center p-0 m-0">
                                                                     <p class="m-0"><b>Short Code :</b> {{fieldsEdit.short_code}}</p>
                                                                 </div>

                                                                <div class="col-4 text-center p-0 m-0">
                                                                    <p class=" m-0" v-if="fieldsEdit.type==2"><b>Type :</b> Foreign</p>
                                                                    <p class=" m-0" v-if="fieldsEdit.type==1"><b>Type :</b> Local</p>
                                                                    <p class=" m-0" v-if="fieldsEdit.type==null"><b>Type :</b> </p>
                                                                </div>
                                                            </div>
															<div class="row">
                                                                 <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Branch:
                                                                    </h3>
                                                                 </div>
                                                            </div>
															<div class="row">
                                                                <div class="col">
                                                            <table class="table table-bordered table-sm text-center">
                                                                 <thead>
                                                                       <tr>
                                                                          <th scope="col">Branch Name</th>
                                                                          <th scope="col">Branch Code</th>
                                                                          <th scope="col">Routing No</th>
                                                                          <th scope="col">Swift Code</th>
                                                                          <th scope="col">Address</th>
                                                                      </tr>
                                                                  </thead>
                                                                 <tbody>
                                                                        <tr v-for="(branch,i) in fieldsEdit.branch_informtion" :key="i">
                                                                        <td>{{ branch.branch_name }}</td>
                                                                        <td>{{ branch.branch_code }}</td>
                                                                        <td>{{ branch.routing_no }}</td>
                                                                        <td>{{ branch.swift_code }}</td>
                                                                        <td>{{ branch.address }}</td>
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
                        </v-container>
                        </v-card-text>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialogBranch= false">
                            Close
                        </v-btn>
                     
                        </v-card-actions>
                    </v-card>
                    </v-dialog>
                </v-row>

                     <!-- delete modal -->
                <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.bank_name}}?</v-card-title>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- delete modal -->
                </v-app>
            </div>
        </div>
         <!-- bank modal -->
        <div id="right_modal_item" v-if="bankModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="bankModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close"  @click="bankModal=false" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col">
                                        <form  enctype="multipart/form-data">

                                             <div class="row setup-content" id="address" >
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">

                                                                         <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Bank Account:
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="name" v-model="fields.bank_name"
                                                                            placeholder="Bank Name" autocomplete="off" />
                                                                        <label for="bank_name">Bank Name</label>
                                                                        <small v-if="errors.bank_name" class="text-danger">{{ errors.bank_name[0] }}</small>
                                                                    </div>
                                                                </div>

                                                            <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="short_code" v-model="fields.short_code"
                                                                            placeholder="Short Code" autocomplete="off" />
                                                                        <label for="short_code">Short Code</label>
                                                                         <small v-if="errors.short_code" class="text-danger">{{ errors.short_code[0] }}</small>
                                                                    </div>
                                                             </div>

                                                                               <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                         <v-select v-model="fields.type" :options="types" label="value" :reduce="types=>types.key" id="type">
                                                                        </v-select>
                                                                        <label for="type">Type</label>
                                                                        <small v-if="errors.type" class="text-danger">{{ errors.type[0] }}</small>
                                                                    </div>
                                                                </div>
                                                            </div>
															
															<div class="row">
                                                                 <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Branch:
                                                                    </h3>
                                                                 </div>
                                                            </div>
															
															    <div class="row" v-for="(branch,i) in fields.branch_informtion" :key="i">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'branch_name-'+i"
                                                                            v-model="branch.branch_name"
                                                                            placeholder="Branch Name" autocomplete="off" 
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                        <label :for="'branch_name-'+i">Branch Name</label>
                                                                        <small v-if="errors[`branch_informtion.${i}.branch_name`]" class="text-danger">{{ errors[`branch_informtion.${i}.branch_name`][0] }}</small>
                                                                    </div>
                                                                </div>

                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'branch_code-'+i"
                                                                             v-model="branch.branch_code"
                                                                            placeholder="Branch Code" autocomplete="off"
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                        <label :for="'branch_code-'+i">Branch Code</label>
                                                                         <small v-if="errors[`branch_informtion.${i}.branch_code`]" class="text-danger">{{ errors[`branch_informtion.${i}.branch_code`][0] }}</small>
                                                                    </div>
                                                             </div>
															 
															  <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                           :id="'routing_no-'+i"
                                                                            v-model="branch.routing_no"
                                                                            placeholder="Routing No" autocomplete="off"
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                        <label :for="'routing_no-'+i">Routing No</label>
                                                                         <small v-if="errors[`branch_informtion.${i}.routing_no`]" class="text-danger">{{ errors[`branch_informtion.${i}.routing_no`][0] }}</small>
                                                                    </div>
                                                             </div>
															 
															 <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                           :id="'swift_code-'+i"
                                                                            v-model="branch.swift_code"
                                                                            placeholder="Swift Code" autocomplete="off"
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                        <label :for="'swift_code-'+i">Swift Code</label>
                                                                         <small v-if="errors[`branch_informtion.${i}.swift_code`]" class="text-danger">{{ errors[`branch_informtion.${i}.swift_code`][0] }}</small>
                                                                    </div>
                                                             </div>
                                                             
															 <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'address-'+i"
                                                                             v-model="branch.address"
                                                                            placeholder="Address" autocomplete="off" 
                                                                            :readonly="attributes.bank_branch == false"
                                                                            />
                                                                        <label :for="'address-'+i">Address</label>
                                                                          <small v-if="errors[`branch_informtion.${i}.address`]" class="text-danger">{{ errors[`branch_informtion.${i}.address`][0] }}</small>
                                                                    </div>
                                                             </div>

                                                                <div class="col-md-1">
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeBankRow(i)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                               
                                                            </div>
                                                            <div class="col-md-6">
                                                                <button type="button" class="btn btn-xs btn-success text-white"
                                                                        @click="addBankRow">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                </button>
                                                            </div>
                                                             <div class="col-md-6">
                                                            <button class="btn btn-success btn-sm text-center pull-left text-white"
                                                            type="button"  @click="save()">
                                                            <i class="fa fa-save"></i> Save Now
                                                        </button>
                                                        </div>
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
        <!-- bank modal -->

         <div id="right_modal_item" v-if="bankTermsConditionsModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="bankTermsConditionsModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Bank Terms &amp; Conditions </h5>
                        <button type="button" class="close"  @click="bankTermsConditionsModal=false" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col">
                                        <form  enctype="multipart/form-data">

                                             <div class="row setup-content" id="address" >
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">
                                                            <div class="row">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control"
                                                                            id="name" :value="bank_terms_conditions[0].bank_name"
                                                                            placeholder="Bank Name" autocomplete="off"  readonly>
                                                                        <label for="bank_name">Bank Name</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row" v-for="(tc,i) in bank_terms_conditions" :key="tc">
                                                                <div class="col-md-4 p-1">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control"
                                                                            id="name" v-model="tc.title"
                                                                            placeholder="Bank Name" autocomplete="off">
                                                                        <label for="bank_name">Title</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 p-1">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <textarea type="text" class="form-control"
                                                                            id="name" v-model="tc.description"
                                                                            placeholder="Bank Name" autocomplete="off" ></textarea>
                                                                        <label for="bank_name">Description</label>
                                                                    </div>
                                                                </div>
                                                           

                                                                <div class="col-md-2">
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeTCRow(i)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                               
                                                            </div>
                                                            <div class="col-md-12">
                                                                <button type="button" class="btn btn-xs btn-success text-white"
                                                                        @click="addTCRow">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                </button>
                                                            </div>
                                                             <div class="col-md-6">
                                                            <button class="btn btn-success btn-sm text-center pull-left text-white"
                                                                type="button"  @click="saveTC()">
                                                                <i class="fa fa-save"></i> Save Now
                                                            </button>
                                                        </div>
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
         <div id="right_modal_item" v-if="bankTermsConditionsModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="bankTermsConditionsModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Bank Terms &amp; Conditions </h5>
                        <button type="button" class="close"  @click="bankTermsConditionsModal=false" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col">
                                        <form  enctype="multipart/form-data">

                                             <div class="row setup-content" id="address" >
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">
                                                            <div class="row">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control"
                                                                            id="name" :value="bank_terms_conditions[0].bank_name"
                                                                            placeholder="Bank Name" autocomplete="off"  readonly>
                                                                        <label for="bank_name">Bank Name</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row" v-for="(tc,i) in bank_terms_conditions" :key="i">
                                                                <div class="col-md-4 p-1">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control"
                                                                            id="name" v-model="tc.title"
                                                                            placeholder="Bank Name" autocomplete="off">
                                                                        <label for="bank_name">Title</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 p-1">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <textarea type="text" class="form-control"
                                                                            id="name" v-model="tc.description"
                                                                            placeholder="Bank Name" autocomplete="off" ></textarea>
                                                                        <label for="bank_name">Description</label>
                                                                    </div>
                                                                </div>
                                                           

                                                                <div class="col-md-2">
                                                                    <button v-if="i !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeTCRow(i)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                               
                                                            </div>
                                                            <div class="col-md-12">
                                                                <button type="button" class="btn btn-xs btn-success text-white"
                                                                        @click="addTCRow">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                </button>
                                                            </div>
                                                             <div class="col-md-6">
                                                            <button class="btn btn-success btn-sm text-center pull-left text-white"
                                                                type="button"  @click="saveTC()">
                                                                <i class="fa fa-save"></i> Save Now
                                                            </button>
                                                        </div>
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
</template>
<script>
export default {
    name: "Bank",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            bankModal: false,
            bankTermsConditionsModal: false,
            bankTermsConditionsViewModal: false,
            dialogDelete: false,
            dialog: false,
            dialogBranch:false,
            permission:false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                bank_name: "",
                short_code: "",
                type: "",
                branch_informtion: [
                    {id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''}
                ]
            },
             fieldsEdit:{
                bank_name: "",
                short_code: "",
                type: "",
                branch_informtion: [
                        {id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''}
                ]
            },
            types:[{'key':1,'value':'Local'},{'key':2,'value':'Foreign'}],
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
                    text: "Bank Name",
                    value: "bank_name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                
                {
                    text: "Short Code",
                    value: "short_code",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Type",
                    value: "type",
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
            errors:{},
            bank_index:'',
            bank_terms_conditions:[],
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.bank;
        this.permission = this.attributes.superAdmin;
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
            if (this.filterShortCodeInput) {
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
        addbank()
        {
            this.fields= {
                bank_name: "",
                short_code: "",
                type: "",
                branch_informtion: [
                    {id:"",branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''}
                                  ]
            };
            this.bankModal = true;
            this.modalType = 'Add';
            this.modalTitle = `Add New Bank`;
        },
        deleteBank(data, k){
            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.bank_name = data.bank_name;
            this.fieldsEdit.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/bank_account/'+this.fieldsEdit.id)

                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            this.filteredData.splice(k, 1);
                             this.dialogDelete = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },

          editBank(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.bank_name = data.bank_name;
            this.fieldsEdit.short_code = data.short_code;
            this.fieldsEdit.type = parseInt(data.type);
            this.fieldsEdit.branch_informtion = data.branch;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },


        addBankRow()
        {
            this.fields.branch_informtion.push({id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''});
        },
        removeBankRow(index)
        {
            if (this.fields.branch_informtion.length !== 1) {
                this.fields.branch_informtion.splice(index, 1);
            }
        },
        update(){
            console.log(this.fieldsEdit);
            try{
                axios.patch('/bank_account/'+this.fieldsEdit.id, this.fieldsEdit)
                     .then(response => {
                          if(response.data.status === true)
                          {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].bank_name = response.data.value.bank_name;
                            this.filteredData[k].short_code = response.data.value.short_code;
                            this.filteredData[k].type = response.data.value.type;
                            this.filteredData[k].branch_informtion  = response.data.value.branch;

                            this.fieldsEdit={
                                id:"",
                                bank_name: "",
                                short_code: "",
                                type: "",
                                branch_informtion: [
                              {id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''}
                                        ]  };
                          }
                       this.dialog= false;
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },

        addEditBankRow()
        {
            this.fieldsEdit.branch_informtion.push({id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''});
        },
        removeEditBankRow(index)
        {
            if (this.fieldsEdit.branch_informtion.length !== 1) {
                this.fieldsEdit.branch_informtion.splice(index, 1);
            }
        },
        bankBranch(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.bank_name = data.bank_name;
            this.fieldsEdit.short_code = data.short_code;
            this.fieldsEdit.type = data.type;
            this.fieldsEdit.branch_informtion = data.branch;
            this.fieldsEdit.index = k;
            this.dialogBranch= true;
        },
        
        save()
        {

            this.errors = {
                    bank_name:[],
                    short_code:[],
                    type:[],
                    [`branch_informtion.0.branch_name`]:[],
                    [`branch_informtion.0.branch_code`]:[],
                    [`branch_informtion.0.routing_no`]:[],
                    [`branch_informtion.0.swift_code`]:[],
                    [`branch_informtion.0.address`]:[]
                };

            if(!this.fields.bank_name && !this.fields.short_code && !this.fields.type && !this.fields.branch_informtion[0].branch_name && 
            !this.fields.branch_informtion[0].branch_code && !this.fields.branch_informtion[0].routing_no && !this.fields.branch_informtion[0].swift_code && 
            !this.fields.branch_informtion[0].address){
                   this.errors[`bank_name`] = ["The bank name field is required"];
                   this.errors[`type`] = ["The type field is required"];
                   this.errors[`short_code`] = ["The short  code field is required"];
                   this.errors[`branch_informtion.0.branch_name`] = ["The branch name field is required"];
                   this.errors[`branch_informtion.0.branch_code`] = ["The branch code field is required"];
                   this.errors[`branch_informtion.0.routing_no`] = ["The routing no field is required"];
                   this.errors[`branch_informtion.0.swift_code`] = ["The swift code field is required"];
                   this.errors[`branch_informtion.0.address`] = ["The address field is required"];
                }
                else{
                  axios.post("/bank_account",this.fields)
                   .then((response) => {
                    console.log(this.filteredData);
                        if(response.data.status === true)
                        {
                            this.filteredData.unshift(response.data.value);
                            this.bankModal = false;
                        }
                        $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                   })
                }
                  
        },
        editBankTermsConditions(item,index)
        {
            this.bank_terms_conditions = [];
            try{
                axios.get('/bank_terms_conditions/'+item.id)
                .then(response => {
                    this.bank_index = index;
                    if(response.data.length > 0)
                    {
                        this.bank_terms_conditions = response.data;
                    }else{
                        this.bank_terms_conditions.push({
                            id:'',
                            bank_id:item.id,
                            bank_name:item.bank_name,
                            title:'',
                            description:''
                        });
                    }
                    
                    this.bankTermsConditionsModal = true;
                })
            } catch (e){
                console.log(e)
            }
        },
        addTCRow()
        {
            this.bank_terms_conditions.push({
                id:'',
                bank_id:this.bank_terms_conditions[0].bank_id,
                bank_name:this.bank_terms_conditions[0].bank_name,
                title:'',
                description:''
            });
        },
        removeTCRow(i)
        {
            this.bank_terms_conditions.splice(i, 1);
        },
        saveTC()
        {
            if(!this.bank_terms_conditions[0].description)
            {
                $.notify('Add Description!','error');
            }else{
                try{
                    axios.post('/bank_terms_conditions/store',this.bank_terms_conditions)
                    .then(response => {
                        if(response.data.type == 'success')
                        {
                            this.bankTermsConditionsModal = false;
                        }
                        $.notify(response.data.message,response.data.type);
                    })
                } catch (e){
                    console.log(e);
                }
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