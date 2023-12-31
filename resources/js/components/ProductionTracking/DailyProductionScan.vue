<template>
    <div class="container-fluid" style="z-index: 99;">
        <div class="row">
            <div :class="scan_category === 'camera'?'col-sm-5':'col-sm-7'">
                <div class="panel iq-card-block iq-card-stretch iq-card-height">
                    <div class="panel-heading d-flex justify-content-between pb-0">
                        <h4 class="card-title text-primary mb-1">
                            <em style="font-size: 18px; font-weight:bold" v-if="opr_id == '2'">Sewing</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="opr_id == '3'">Finishing</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="opr_id == '9'">Wash</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="status == 'Out'"> Production</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="status == 'In'"> In</em>

                        </h4>
                        <a v-if="scan_category === 'machine'" class="btn btn-sm btn-primary pull-right" @click="singleDefect()"><i class="fa fa-exclamation-circle"></i> Defect / Reject </a>
                    </div> 
                    <div class="panel-body">
                        <table class="table table-bordered mb-0" style="width: 100%;" v-if="po_info !== null && po_info !== '' && scan_category === 'camera'">
                            <tbody>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="width: 20%; font-size: 15px;">Style </th>
                                    <td>
                                        <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.stl_no }} </span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="width: 20%; font-size: 15px;">Order </th>
                                    <td>
                                        <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.order_code }} </span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 15px;">
                                        PO
                                    </th>
                                    <td>
                                        <span class="text-success" style="font-size: 26px;">{{ po_info.po_no }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 15px;">Color</th>
                                    <td>
                                        <span style="font-size: 22px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.color_name }} </span>
                                    </td>
                                </tr>
                                <!-- <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Production</th>
                                    <td>
                                        <span style="font-size: 40px;" class="text-danger" >{{ po_info.prod_count }} / {{ po_info.po_qty }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Defect</th>
                                    <td>
                                        <span style="font-size: 40px;" class="text-danger" >{{ po_info.defect_count }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Reject</th>
                                    <td>
                                        <span style="font-size: 40px;" class="text-danger" >{{ po_info.reject_count }}</span>
                                    </td>
                                </tr> -->
                            </tbody>
                        </table>
                        <table class="table table-bordered mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th> &nbsp; </th>
                                    <th style="font-size: 13px;">PO Info</th>
                                    <th style="font-size: 13px;"> {{ opr_id == '9'?'Wash':'Line'}} Info ({{ attributes.fields.line_name }})</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="font-size: 15px;">Production</td>
                                    <td>
                                        <span style="font-size: 25px;" class="text-danger" >{{ po_info.prod_count }}</span>
                                    </td>
                                    <td>
                                        <span style="font-size: 25px;" class="text-danger" >{{ po_info.total_prod_count }} / {{ po_info.target_qty }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 15px;">Defect</td>
                                    <td>
                                        <span style="font-size: 25px;" class="text-danger" >{{ po_info.defect_count }}</span>
                                    </td>
                                    <td>
                                        <span style="font-size: 25px;" class="text-danger" >{{ po_info.total_defect_count }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 15px;">Reject</td>
                                    <td>
                                        <span style="font-size: 25px;" class="text-danger" >{{ po_info.reject_count }}</span>
                                    </td>
                                    <td>
                                        <span style="font-size: 25px;" class="text-danger" >{{ po_info.total_reject_count }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> 
            </div>
            <div :class="scan_category === 'camera'?'col-sm-7':'col-sm-5'">
                <div class="panel panel-info p-0 m-0" style="height:100%;width:100%;">
                    <qrcode-stream @init="onInit" :camera="camera" @decode="onDecode" :key="_uid" :track="paintBoundingBox" :torch="torchActive"  v-if="!destroyed && scan_category === 'camera'">
                        <div v-show="showScanConfirmation" class="scan-confirmation">
                            <img :src="`${url}/assets/images/icons/checkmark.png`" alt="Checkmark" style="height:100px;" />
                        </div>
                        <div class="loading-indicator" v-if="loading">
                            Loading...
                        </div>
                        <div class="icon-group">
                            <!-- <a @click="torchActive = !torchActive" :disabled="torchNotSupported" >
                                <img :src="icon" alt="toggle torch" >
                            </a> -->
                            <a @click="switchCamera" style="margin: 0 15px;">
                                <img :src="`${url}/assets/images/icons/camera-switch.png`" alt="switch camera" >
                            </a>
                            <a @click="resetAll" style="margin-right:15px;">
                                <img :src="`${url}/assets/images/icons/refresh.png`" alt="switch camera" >
                            </a>
                            <a @click="showNavBar" class="showmenu">
                                <img :src="`${url}/assets/images/icons/hamburger.png`" alt="hamburger menu" >
                            </a>
                        </div>
                    </qrcode-stream>
                    <div v-else-if="scan_category === 'machine'" class="p-5" style="    padding-top: 15px !important;">
                        <div class="form-group has-float-label mb-0">
                            <input v-model="qrcodedata" id="qrcode-box" v-on:keyup.enter="onEnterQrcode" class="form-control qrcode-box" autofocus  ref="qrcodedata">
                            <label for="qrcode-box"> QrCode Input </label>
                        </div>
                        <table class="table table-bordered mb-0 mt-1" style="width: 100%;" v-if="po_info !== null && po_info !== ''">
                            <tbody>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="width: 20%; font-size: 13px; padding: 5px;">Style </th>
                                    <td>
                                        <span style="font-size: 16px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.stl_no }} </span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="width: 20%;  font-size: 13px; padding: 5px;">Order </th>
                                    <td>
                                        <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.order_code }} </span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 13px; padding: 5px;">
                                        PO
                                    </th>
                                    <td>
                                        <span class="text-success" style="font-size: 26px;">{{ po_info.po_no }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 13px; padding: 5px;">Color</th>
                                    <td>
                                        <span style="font-size: 22px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.color_name }} </span>
                                    </td>
                                </tr>
                                <!-- <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Production</th>
                                    <td>
                                        <span style="font-size: 40px;" class="text-danger" >{{ po_info.prod_count }} / {{ po_info.po_qty }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Defect</th>
                                    <td>
                                        <span style="font-size: 40px;" class="text-danger" >{{ po_info.defect_count }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Reject</th>
                                    <td>
                                        <span style="font-size: 40px;" class="text-danger" >{{ po_info.reject_count }}</span>
                                    </td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- modal -->
        <div class="modal fade apps-modal" id="file-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="min-height: 100px; width: 99%; left: 2%; top: 0px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
                    
                    <div class="panel">
                        <div class="panel-heading">
                            <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button> -->
                            <h4 class="font-weight-bold text-left mt-2">PO Info</h4>
                        </div>
                        <div class="panel-body">
                            <form>
                                <div class="alert alert-danger alert-dismissible" role="alert" id="alert-section" style="display:none;"><button type="button" class="close text-black" data-dismiss="alert" aria-label="Close" @click="onClickClose" style="top:0"><span aria-hidden="true">&times;</span></button> <p id="alert-message"></p></div>
                                
                                <div class="row justify-content-center">
                                    <div class="col pb-0 pt-1">
                                        <!-- po information -->
                                        <div class="po_section invoiceBody">
                                            <div class="invoice-details mt25 row">
                                                <div class="well col-6 pb-0">
                                                    <ul class="list-unstyled mb0">
                                                        <li><h4><strong class="fz-20">Style :</strong> {{ po_info.stl_no }}</h4></li>
                                                        <li><h4><strong class="fz-20">PO :</strong> {{ po_info.po_no }}</h4></li>
                                                        <li><h4><strong class="fz-20">Color :</strong> {{ po_info.color_name }}</h4></li>
                                                    </ul>
                                                </div>
                                                <div class="col-6 pb-0">
                                                    <ul class="list-unstyled mb0 pull-right issue-right">
                                                        <li><h4><strong class="fz-20">Order :</strong> {{ po_info.order_code }}</h4></li>
                                                        <li><h4><strong class="fz-20">Ex-factory :</strong> {{ po_info.po_ex_fty }}</h4></li>
                                                        <li><h4><strong class="fz-20">Qty :</strong> {{ po_info.prod_count }} / {{ po_info.po_qty }}</h4></li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="other_section_content">
                                            <!-- other -->
                                            <div class="action_section mt-3" v-if="!defectFlag">
                                                <div class="row">
                                                    <div class="col">
                                                        <a class="btn btn-md btn-primary pull-left ml-2" @click="defectBtn"><i class="fa fa-exclamation-circle"></i> Defect &nbsp; </a>
                                                    </div>
                                                    <div class="col text-center">
                                                        <a class="btn btn-md btn-danger pull-center mr-2" @click="increment('2')"><i class="fa fa-times-circle"></i> Reject &nbsp; &nbsp;</a>
                                                    </div>
                                                    <div class="col">
                                                        <a class="btn btn-md btn-success pull-right mr-2" @click="increment('0')"><i class="fa fa-check-circle"></i> Pass &nbsp; &nbsp;</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="defect_section" v-if="defectFlag">
                                                <div class="mb-2" style="overflow: auto;">
                                                    <a class="btn btn-sm btn-primary pull-left" @click="prevBtn"><i class="fa fa-angle-double-left"></i> Prev </a>
                                                    <button @click="saveDefect" class="btn btn-success pull-right btn-sm" id="upload" type="button">
                                                        <i class="fa fa-save"></i> Submit
                                                    </button>
                                                </div>
                                                <!-- <div class="defect_action text-center pt-3">
                                                    <button @click="saveDefect" class="btn btn-success" id="upload" type="button">
                                                        <i class="fa fa-save"></i> Submit
                                                    </button>
                                                </div> -->
                                                <hr>
                                                <div class="defect_list" style="overflow: auto; height: calc(100vh - 350px);">
                                                    <div class="row" style="width:99%">
                                                        <div class="col-sm-3 pt-2 pb-0" v-for="(lis,k) in attributes.defect_list">
                                                            <!-- <div class="form-check list-group-item align-items-center pt-1 pb-1" style="padding-left: 30px;">
                                                                <input class="form-check-input" type="checkbox" :id="'gridCheck'+k" style="width: 27px; height: 27px;" v-model="select_issue" :value="lis.id">
                                                                <label class="form-check-label" :for="'gridCheck'+k" style="padding-left: 5px;font-size: 25px;">
                                                                  <i class="las la-grip-lines-vertical" style="font-size: 30px;"></i>{{ lis.name }}
                                                                </label>
                                                              </div> -->

                                                            <div class="form-check list-group-item align-items-center pt-1 pb-1" style="padding-left: 30px;">
                                                                <input class="form-check-input" type="checkbox" :id="'gridCheck'+k" style="width: 15px; height: 15px;" v-model="select_issue" :value="lis.id">
                                                                <label class="form-check-label" :for="'gridCheck'+k" style="padding-left: 0px;font-size: 15px;">
                                                                  <i class="las la-grip-lines-vertical" style="font-size: 16px;"></i>{{ lis.name }}
                                                                </label>
                                                              </div>
                                                        </div>
                                                    </div>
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
        <!-- modal for defect -->
        <div class="modal fade apps-modal" id="defect-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="min-height: 100px; width: 98%; left: 1%; top: 0px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;">
                    <div class="panel">
                        <div class="panel-heading">
                            <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button> -->
                            <!-- <h4 class="font-weight-bold text-left mt-2">PO Info</h4> -->
                            <div class="row">
                                <div class="col-4 pr-0">
                                    <div class="form-group has-float-label mb-0">
                                        <input v-model="modalqrcodedata" id="qrcode-box-modal" @keyup.enter="onEnterQrcodeModal" class="form-control qrcode-box" autofocus ref="modalqrcodedata">
                                        <label for="qrcode-box-moal"> QrCode Input </label>
                                    </div>
                                </div>
                                <div class="col-7 pr-0">
                                    <div class="po_section invoiceBody">
                                        <div class="po_invoice-details mt25 row">
                                            <div class="well col-6 pb-0">
                                                <ul class="list-unstyled mb0">
                                                    <li><h4><strong class="fz-12">Style :</strong> {{ po_info.stl_no }}</h4></li>
                                                    <li><h4><strong class="fz-12">PO/Color :</strong> {{ po_info.po_no }}/{{ po_info.color_name }}</h4></li>
                                                </ul>
                                            </div>
                                            <!-- <div class="well col-4 pb-0">
                                                <ul class="list-unstyled mb0">
                                                    <li><h4><strong class="fz-12">Color :</strong> {{ po_info.color_name }}</h4></li>
                                                    <li><h4><strong class="fz-12">Ex-factory :</strong> {{ po_info.po_ex_fty }}</h4></li>
                                                </ul>
                                            </div> -->
                                            <div class="col-6 pb-0">
                                                <ul class="list-unstyled mb0 pull-right issue-right">
                                                    <li><h4><strong class="fz-12">Order :</strong> {{ po_info.order_code }}</h4></li>
                                                    <li><h4><strong class="fz-12">Qty :</strong> {{ po_info.prod_count }} / {{ po_info.po_qty }}</h4></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1">
                                    <button type="button" class="btn btn-sm btn-danger close text-black" data-dismiss="alert" aria-label="Close" @click="onClickClose" style="font-size: 15px; padding: 5px 10px;"><span aria-hidden="true">&times;</span></button>
                                </div>
                            </div>
                            
                        </div>
                        <div class="panel-body">
                            <form>
                                <div class="alert alert-danger alert-dismissible" role="alert" id="alert-section" style="display:none;"><button type="button" class="close text-black" data-dismiss="alert" aria-label="Close" @click="onClickClose" style="top:0"><span aria-hidden="true">&times;</span></button> <p id="alert-message"></p></div>
                                
                                <div class="row justify-content-center">
                                    <div class="col pb-0 pt-1 defect-section-part">
                                        <div class="non-scan-part">
                                            <!-- <div class="po_section invoiceBody">
                                                <div class="po_invoice-details mt25 row">
                                                    <div class="well col-4 pb-0">
                                                        <ul class="list-unstyled mb0">
                                                            <li><h4><strong class="fz-12">Style :</strong> {{ po_info.stl_no }}</h4></li>
                                                            <li><h4><strong class="fz-12">PO :</strong> {{ po_info.po_no }}</h4></li>
                                                        </ul>
                                                    </div>
                                                    <div class="well col-4 pb-0">
                                                        <ul class="list-unstyled mb0">
                                                            <li><h4><strong class="fz-12">Color :</strong> {{ po_info.color_name }}</h4></li>
                                                            <li><h4><strong class="fz-12">Ex-factory :</strong> {{ po_info.po_ex_fty }}</h4></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-4 pb-0">
                                                        <ul class="list-unstyled mb0 pull-right issue-right">
                                                            <li><h4><strong class="fz-12">Order :</strong> {{ po_info.order_code }}</h4></li>
                                                            <li><h4><strong class="fz-12">Qty :</strong> {{ po_info.prod_count }} / {{ po_info.po_qty }}</h4></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <div class="other_defect_section">
                                                <div class="mb-2" style="overflow: auto;">
                                                    <a class="btn btn-sm btn-success pull-left ml-2" @click="saveDefect"><i class="fa fa-exclamation-circle"></i> Defect &nbsp; </a>
                                                    <button type="button" class="btn btn-sm ml-5 iq-bg-primary text-center pull-center">
                                                       Defect Count <span class="badge badge-primary ms-2">{{ select_issue.length }}</span>
                                                       </button>
                                                    <a class="btn btn-sm btn-danger pull-right mr-2" @click="increment('2')"><i class="fa fa-times-circle"></i> Reject &nbsp; &nbsp;</a>
                                                </div>
                                                
                                                <hr>
                                                <div class="defect_list" style="overflow: auto; height: calc(100vh - 300px);">
                                                    <!-- <div class="row" style="width:99%">
                                                        <div class="col-sm-3 pt-2 pb-0" v-for="(lis,k) in attributes.defect_list">
                                                            
                                                            <div class="form-check list-group-item align-items-center pt-1 pb-1" style="padding-left: 30px;">
                                                                <input class="form-check-input" type="checkbox" :id="'gridCheck'+k" style="width: 15px; height: 15px;" v-model="select_issue" :value="lis.id">
                                                                <label class="form-check-label" :for="'gridCheck'+k" style="padding-left: 0px;font-size: 15px;">
                                                                  <i class="las la-grip-lines-vertical" style="font-size: 16px;"></i>{{ lis.name }}
                                                                </label>
                                                              </div>
                                                        </div>
                                                    </div> -->
                                                    <!-- <table class="table table-bordered table-hover table-fixed table-head table-row-hightlight item-table-head table-quick">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:2%">&nbsp;</th>
                                                                <th v-for="(part,pk) in attributes.defect_parts"> <span class="fz-8" >{{ part.name }}</span></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(lis,lk) in attributes.defect_process">
                                                                <td><span class="fz-9">{{ lis.name }}</span></td>
                                                                <td v-for="(p,lpk) in attributes.defect_parts">
                                                                    <input class="" type="checkbox" :id="'grid'+lk+'_'+lpk" style="width: 15px; height: 15px;" v-model="select_issue" :value="lis.id+'-'+p.id">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table> -->
                                                    <div class="row" style="width:99%">
                                                      <div class="col-2">
                                                        <div class="list-group" id="list-tab" role="tablist" style="height: calc(100vh - 315px); overflow:auto;">
                                                          <a v-for="(lis,lk) in attributes.defect_process" class="list-group-item list-group-item-action" :class="lk===0?'active':''" :id="'list-'+lk+'-list'" data-toggle="list" :href="'#list-'+lk" role="tab" :aria-controls="lk" style="padding: 4px;">{{ lis.name }}</a>
                                                        </div>
                                                      </div>
                                                      <div class="col-10">
                                                        <div class="tab-content" id="nav-tabContent">
                                                            <div v-for="(lis,lk) in attributes.defect_process" class="tab-pane fade" :class="lk===0?'show active':''" :id="'list-'+lk" role="tabpanel" :aria-labelledby="'list-'+lk+'-list'">
                                                                <div class="row">
                                                                    <div class="col-3 mb-0 pb-0" v-for="(p,lpk) in attributes.defect_parts">
                                                                        <ul class="list-group">
                                                                            <li class="list-group-item" style="padding: 8px; padding-right: 0px;">
                                                                                <div class="custom-control custom-checkbox">
                                                                                    <input type="checkbox" class="custom-control-input" :id="'grid'+lk+'_'+lpk" v-model="select_issue" :value="lis.id+'-'+p.id">
                                                                                    <label class="custom-control-label w-100" :for="'grid'+lk+'_'+lpk">{{ p.name }}</label>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>  
                                                            </div>
                                                        </div>
                                                      </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="modal_po" class="overlay-defect"></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div><!-- /.page-content -->
</template>
<script>
// 
var start = 0;
// voice system
/*try {
    var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    var recognition = new SpeechRecognition();
}
catch(e) {
    console.log(e);
}*/

import QrcodeVue from 'qrcode.vue';
import { QrcodeStream } from 'vue-qrcode-reader'
export default {
    name: "ProductionQRCodeScan",
    components: { QrcodeStream,QrcodeVue },
    data() {
        return {
            url: window.location.origin,
            camera: 'front',
            loading: false,
            destroyed: false,
            error: '',
            qrcodedata: '',
            modalqrcodedata:'',
            decodedString: '',
            torchActive: false,
            torchNotSupported: false,
            showScanConfirmation: false,
            noRearCamera: false,
            noFrontCamera: false,
            po_info:{},
            info:[],
            viewModal:false,
            QRValue: null,
            defectFlag: false,
            causes_defect:['Hem Pleat', 'Cuff Pleat', 'Wrong Grain Line', 'Process Missing', 'Lob Uneven', 'Nose up down', 'Slanted Bartack', 'Hi-low', 'Raw Edge', 'Skip Stitch', 'Collar Downstitch'],
            select_issue:[],
            noteContent: '',
            isRecording:false,
            check_rec: '',
            opr_id: 2,
            status: 'Out',
            scan_category: 'camera',
            select_category: 'front',
            modal_po: true
        };
    },
    props:['attributes'],
    mounted() {
        if(this.scan_category === 'machine'){
            this.$refs.qrcodedata.focus();
        }     
        /*recognition.continuous = true
        recognition.interimResults = true
        recognition.onstart = () => {
            // console.log('SR Started')
            this.isRecording = true
        }

        recognition.onend = () => {
            // console.log('SR Stopped')
            this.isRecording = false
        }

        recognition.onresult = (event) => {
            
            var current = event.resultIndex;
            var transcript = event.results[current][0].transcript;
            var mobileRepeatBug = (current == 1 && transcript == event.results[0][0].transcript);
            if(!mobileRepeatBug) {
                // this.noteContent = transcript;
                if(transcript == 'okay' || transcript == 'ok' || transcript == 'oky'){
                    this.increment();
                    
                }
                // console.log(transcript)
            }
        }*/

    },
    created() {
        if(typeof this.attributes.fields.scan_category != 'undefined' && this.attributes.fields.scan_category != 'camera'){
            this.scan_category = 'machine';
        }else{
            this.scan_category = 'camera';
        }
        if(typeof this.attributes.fields.opr_id != 'undefined' && typeof this.attributes.fields.status != 'undefined'){
            this.opr_id = this.attributes.fields.opr_id;
            this.status = this.attributes.fields.status;
        }
        if(typeof this.attributes.prod_data != 'undefined'){
            this.po_info.total_prod_count = this.attributes.prod_data.prod_qty;
            this.po_info.total_defect_count = this.attributes.prod_data.defect_qty;
            this.po_info.total_reject_count = this.attributes.prod_data.reject_qty;
            this.po_info.target_qty = this.attributes.prod_data.target_qty;
        }
    },
    watch: {

    },
    computed: {
        icon() {
            if (this.torchActive){
                return `${this.url}/assets/images/icons/torch-on.png`;
            }else{
                return `${this.url}/assets/images/icons/torch-off.png`;
            }    
        }

    },
    methods: {
        defectBtn(){
            this.defectFlag = true;
        },
        prevBtn(){
            this.defectFlag = false;
        },
        onChangeList(data){
            console.log(data)
            // this.select_issue.push(data)
        },
        async increment(action_type) {
            // console.log(action_type)
            if(this.check_rec == this.po_info.po_id+'-'+this.po_info.sl){
                // console.log('duplicate');
                return ;
            }else{
                let flag = 0;
                if(action_type == '2'){
                    if (!confirm("Are you sure you rejected the product?")) {
                        flag = 1;
                    }
                }
                if(flag == 0){
                    this.check_rec = this.po_info.po_id+'-'+this.po_info.sl;
                    $(".app-loader").show();
                    await axios.post(`${this.url}/production-tracking/hourly-production-outputs/increment`, { daily_production_id: this.po_info.daily_production_id, production_date: this.po_info.production_date, line_id: this.po_info.line_id, type: action_type, po_id:this.po_info.po_id, group_key:this.po_info.sl, wash_prod_id: this.po_info.wash_production_id,opr_id:this.opr_id, status:this.status })
                        .then(response => {
                            $(".app-loader").hide();
                            // console.log(response.data)
                            if (response.data.type && response.data.type == 'success') {
                                
                                this.po_info.prod_count = response.data.prod_count;
                                this.po_info.defect_count = response.data.defect_count;
                                this.po_info.reject_count = response.data.reject_count;
                                this.po_info.total_prod_count = response.data.total_prod_count;
                                this.po_info.total_defect_count = response.data.total_defect_count;
                                this.po_info.total_reject_count = response.data.total_reject_count;
                                this.resetAll();

                                $.notify("Increment operation successful!", "success");
                            }
                            $('#file-details').modal('hide');
                            $('#defect-details').modal('hide');
                            if(this.scan_category === 'machine'){
                                this.resetQrCode();
                            }
                            
                        })
                        .catch(err => {
                            if (err.response && err.response.status == 400) {
                                $.notify(err.response.data.message, "error");
                                
                                // console.log("Increment operation failed!")
                            }
                            this.resetAll();
                            $(".app-loader").hide();
                            $('#file-details').modal('hide');
                            $('#defect-details').modal('hide');
                            this.isRequestOpen = true;
                            if(this.scan_category === 'machine'){
                                this.resetQrCode();
                            }
                        })
                }
                
            }
            
            
        },
        saveDefect(){
            let flag = 0;
            if(this.select_issue.length === 0){
                $.notify('No Defect Point found!', 'error');
                flag = 1;
            }
            if(flag === 1){
                return ;
            }
            $(".app-loader").show();
            axios.post(`${this.url}/production-tracking/hourly-production-outputs/defect`, { daily_production_id: this.po_info.daily_production_id, production_date: this.po_info.production_date, po_id: this.po_info.po_id, defect_point: this.select_issue, type: 1, group_key:this.po_info.sl })
                .then(response => {
                    $(".app-loader").hide();
                    // console.log(response.data)
                    if (response.data.type && response.data.type == 'success') {
                        this.po_info.defect_count = response.data.defect_count;
                        this.po_info.total_prod_count = response.data.total_prod_count;
                        this.po_info.total_defect_count = response.data.total_defect_count;
                        this.po_info.total_reject_count = response.data.total_reject_count;
                        this.select_issue = [];
                        this.check_rec = '';
                        this.resetAll();
                        $('#file-details').modal('hide');
                        $('#defect-details').modal('hide');
                        this.resetQrCode();
                    }
                    $.notify(response.data.message, response.data.type);
                    
                })
                .catch(err => {
                    console.log(err.response);
                    if (err.response && err.response.status == 400) {
                        $(".app-loader").hide();
                        $('#file-details').modal('hide');
                        $.notify(err.response.data.message, "error");
                        this.resetAll();
                        this.resetQrCode();
                        // console.log("Increment operation failed!")
                    }

                    this.isRequestOpen = true;
                })
        },
        async onInit( promise ) {
            this.loading = true;
            try {
                const { capabilities } = await promise;

                this.torchNotSupported = !capabilities.torch
            // successfully initialized
            } catch (error) {
                if (error.name === 'NotAllowedError') {
                    this.error = "user denied camera access permission"
                } else if (error.name === 'NotFoundError') {
                    this.error = "no suitable camera device installed"
                } else if (error.name === 'NotSupportedError') {
                    this.error = "page is not served over HTTPS (or localhost)"
                } else if (error.name === 'NotReadableError') {
                    this.error = "maybe camera is already in use"
                } else if (error.name === 'OverconstrainedError') {
                    this.error = " did you requested the front camera although there is none?"
                } else if (error.name === 'StreamApiNotSupportedError') {
                    this.error = "browser seems to be lacking features"
                }
            } finally {
                this.loading = false;
                this.showScanConfirmation = this.camera === "off"
            }
        },
        async onDecode(decodedString) {
            this.decodedString = decodedString;
            this.pause();
            // await this.timeout(500);
            // this.unpause();
            this.showScanConfirmation = true;
            // console.log(this.decodedString);
            // this.resetAll();
            await this.getPoData(this.decodedString, 'camera', 'front');
        //window.location.replace(decodedString)
        },
        async singleDefect() {
            // console.log('defect');
            $('#defect-details').modal('show');
            this.select_category = 'modal';
            this.modal_po = true;
            // this.modalqrcodedata
            this.po_info = {};
            setTimeout(() => {
                this.$refs.modalqrcodedata.focus();
            }, 800);
            
        },
        async onEnterQrcodeModal() {
            // console.log(this.modalqrcodedata);
            let qrCodeX = this.modalqrcodedata;
            if(this.modalqrcodedata !== null && this.modalqrcodedata !== ''){
                await this.getPoData(qrCodeX, 'machine', 'modal');
            }
            this.modalqrcodedata = '';
        },
        async onEnterQrcode() {
            // console.log(this.qrcodedata);
            let qrCode = this.qrcodedata;
            if(this.qrcodedata !== null && this.qrcodedata !== ''){
                $('.app-loader').show();
                await this.getPoData(qrCode, 'machine', 'front');
            }
            this.qrcodedata = '';
        },
        getPoData(data, type, cat)
        {
            axios.get(this.url+'/production/po-qrcode-scan-data/',{
                params: {data:data,opr_id:this.opr_id, status:this.status, scan_type:type}
            })
            .then(response => {
                $('.app-loader').hide();
                if(response.data.type == 'success')
                {
                    if(this.check_rec === response.data.value.po_id+'-'+response.data.value.sl){
                        $.notify('Duplicate Entry!','error');
                        this.qrcodedata = '';
                        this.modalqrcodedata = '';
                        if(cat === 'modal'){
                            setTimeout(() => {
                                this.$refs.modalqrcodedata.focus();
                            }, 800);
                        }
                        if(type === 'machine'){
                            this.resetQrCode();
                        }else{
                            this.resetAll();
                        }
                    }else{
                        this.po_info = response.data.value;
                        if(cat === 'modal'){
                            this.modal_po = false;
                        }else{
                            if(type === 'machine'){
                                this.increment('0');
                            }else{
                                $('#file-details').modal('show');
                            }
                        }
                        // recognition.start();
                    }
                    
                }else{
                    $.notify(response.data.message,response.data.type);
                    if(type === 'machine'){
                        if(cat === 'modal'){
                            $('#defect-details').modal('hide');
                        }
                        this.resetQrCode();
                    }else{
                        this.resetAll();
                    }
                }
                
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            });
        },
        paintBoundingBox (detectedCodes, ctx) {
            for (const detectedCode of detectedCodes) {
                const { boundingBox: { x, y, width, height } } = detectedCode

                ctx.lineWidth = 2
                ctx.strokeStyle = '#007bff'
                ctx.strokeRect(x, y, width, height)
            }
        },
        async reload () {
            this.destroyed = true

            await this.$nextTick()

            this.destroyed = false
        },
        unpause () {
            this.camera = 'auto';
        },

        pause () {
            this.camera = 'off';
        },

        timeout (ms) {
            return new Promise(resolve => {
                window.setTimeout(resolve, ms)
            })
        },
        switchCamera () {
            switch (this.camera) {
                case 'auto':
                this.camera = 'front'
                break
                case 'front':
                this.camera = 'rear'
                break
                case 'rear':
                this.camera = 'front'
                break
            }
            console.log(this.camera)
        },
        resetAll()
        {
            this.defectFlag = false;
            // recognition.stop();
            this.decodedString = '';
            this.unpause();
            this.reload();
            this.viewModal = false;
        },
        resetQrCode()
        {
            this.reload();
            this.viewModal = false;
            this.qrcodedata = '';
            this.modalqrcodedata = '';
            this.$refs.qrcodedata.focus();
        },
        onClickClose(){
            $("#defect-details").modal('hide');
            setTimeout(() => {
                this.resetQrCode();
            }, 500);
        },
        showNavBar()
        {
            $('body').toggleClass('sidebar-main');
        }

    }
};
window.addEventListener('keydown', function(e) {
    // console.log(e.code);
    if(e.code === 'Escape' || e.code === 'Tab'){
        $("#qrcode-box").val('').focus();
    }
});
</script>

<style scoped>
.table.item-table-head th {
    background: #eaeaea;
}
.fz-9{
    font-size:9px;
}
.fz-8{
    font-size:8px;
}
.defect-section-part{
    position: relative;
}
.overlay-defect{
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: .7;
    background: #767676;
    border-radius: 10px;
    z-index: 2;
}
.modal-open .apps-modal .modal-dialog{
    max-width:100%;
}
.qrcode-box{
    height:70px !important;
}
.qrcode-box:focus{
    outline: none !important;
    border: 2px solid #3ae702;
    box-shadow: 0 0 30px #53c823;
}
.fz-20{
    font-size:20px;
}
.modal-open .apps-modal .modal-dialog {
    left: unset;
}
.invoiceBody {
    background: #eee;
    padding: 10px;
}
.icon-group{
    position: absolute;
    bottom: 25px;
    margin:0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    left: 40%;
    width: 20%;
}
.icon-group a {
    background: rgba(255,255,255,0.8);
    border-radius: 5px;
    border: none;
    padding: 2px;
}
.icon-group img {
    width:40px;height:40px;
}
.loading-indicator {
  font-weight: bold;
  font-size: 2rem;
  text-align: center;
}
.scan-confirmation {
    position: absolute;
    top:0;left:0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, .8);
    display: flex;
    flex-flow: row nowrap;
    justify-content: center;
    align-items: center;
}
.scan-confirmation img{
    align-items: center;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
.modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
}
.modal-footer {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
  z-index: 99999;
}
</style>