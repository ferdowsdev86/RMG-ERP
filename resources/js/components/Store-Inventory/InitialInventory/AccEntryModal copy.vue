<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <div class="col-md-5 d-flex py-0">
                        <a class="view prev_btn-job" @click="$emit('hideModal')"><i class="las la-chevron-left"></i> </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" >Accessories Entry</h5>
                    </div>
                    <div class="col-md-7 py-0 text-right d-flex justify-content-end" style="align-items: center;">
                        <div class="form-check" v-if="parseInt(fields.bin_status) === 1">
                            <input class="form-check-input" type="checkbox" v-model="bin_status" id="defaultCheck1">
                            <label class="form-check-label" for="defaultCheck1">
                                Show Bin
                            </label>
                        </div>

                        
                        <template v-if="parseInt(gate_in_packing_status) >= 0">
                            <button v-if="parseInt(gate_in_packing_status) !== 2" type="button" class="btn btn-warning btn-sm mx-3" :disabled="btnLoader" @click="save(1)">
                                <i class="fa" :class="btnLoader && btn_type === 1 ? 'fa fa-spinner fa-spin' : 'fa-save'"></i> Draft 
                            </button>
                            <button v-if="parseInt(gate_in_packing_status) !== 2" type="button" class="btn btn-primary btn-sm" :disabled="btnLoader" @click="save(2)">
                                <i class="fa" :class="btnLoader && btn_type === 2 ? 'fa fa-spinner fa-spin' : 'fa-save'"></i> Save 
                            </button>
                            <button v-if="parseInt(gate_in_packing_status) === 2 && parseInt(fields.bin_status) === 1" type="button" @click="backToDraft()" class="prev_btn btn btn-warning btn-sm">
                                 <i class="fa" :class="draftBtnLoader ? 'fa fa-spinner fa-spin' : 'fa-arrow-circle-left'"></i>
                                Back To Draft</button>
                         </template>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="row" v-if="loading">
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
                            <div class="panel-body p-0" v-else>
                                <div class="col-md-12 p-0">
                                    <form>
                                    <table class="table table-bordered table-sm w-100">
                                        <tbody>
                                            <tr>
                                                <th>Unit</th>
                                                <td>{{ $parent.attributes.units[fields.unit_id]?.hr_unit_name  }}</td>
                                                <th>Supplier</th>
                                                <td>{{ fields.sup_name  }}</td>
                                                <th>Gate In Code</th>
                                                <td>{{ fields.gate_in_code }}</td>
                                                <th>Challan No.</th>
                                                <td>{{ fields.challan_no }}</td>
                                               
                                            </tr>
                                            <tr>
                                                 <th>Receive Date</th>
                                                <td>{{ fields.receive_date }}</td>
                                                <th>Invoice No.</th>
                                                <td>{{ fields.inv_no  }}</td>
                                                <th>Package</th>
                                                <td>
                                                    <input type="text" v-model="fields.package" class="form-control">
                                                </td>
                                                <th>Package UOM</th>
                                                <td>
                                                    <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" id="pkg_uom" v-model="fields.pkg_uom_id" :options="Object.entries($parent.attributes.uom).map(([key, value]) => ({ id: key, name: value }))" label="name"
                                                    :reduce="(uom) => uom.id" >
                                                    </v-select>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <template v-for="(pi,i) in fields.pi_data">
                                        <div class="card border" style="z-index:999;overflow: visible !important;">
                                            <div class="card-header bg-white py-1 border d-flex justify-content-between">
                                                <strong>PI NO. : <a target="_blank" :href="base_url+'/merch/proforma_invoice/pi_report/'+pi.pi_id">{{ pi.pi_no }}</a></strong>
                                                <button @click="pi.expand = !pi.expand" type="button" class="btn btn-sm" :class="pi.expand ? 'btn-outline-danger' : 'btn-outline-success'"><i class="fa" :class="pi.expand ? 'fa-angle-up' : 'fa-angle-down'"></i></button>
                                            </div>
                                            <div class="card-body p-2" v-show="pi.expand">
                                                <template v-if="pi.pi_details.length > 0">
                                                    <template v-for="(details,j) in pi.pi_details">
                                                        <template v-if="thread_list.includes(details.item_name)">
                                                            <div class="row" :class="j!==0 ? 'mt-3' : ''">
                                                                <div class="col-md-6"><b>Order Code: </b>{{ details.order_code }}&nbsp;&nbsp;<b>Style: </b>{{ styles[details.stl_id] || '' }}&nbsp;&nbsp;<b>Item: </b>{{ details.item_name }}</div>
                                                                <div class="col-md-2">
                                                                    <div class="form-group has-float-label select-search-group has-required">
                                                                        <label for="unit"> Color Source </label>
                                                                        <div class="bg-white custom-input-div">
                                                                            <template v-for="(source,m) in color_source">
                                                                                <input type="radio" :id="`color_source_${i+'_'+j+'_'+m}`" :style="m !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                                                    v-model.number="details.clr_source" :value="source.value" :key="`color_source_${i+'_'+j+'_'+m}`">
                                                                                {{ source.key }}
                                                                            </template>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <div class="form-group has-float-label">
                                                                        <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`art_id_${i+'_'+j}`" v-model="details.art_id" @input="setArticleToSizeDetails(details)" :options="articles"
                                                                        label="name" :reduce="(item) => item.id" >
                                                                        </v-select>
                                                                        <label :for="`art_id_${i+'_'+j}`">Article</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <div class="form-group has-float-label"v-show="bin_status || parseInt(fields.bin_status) === 2">
                                                                        <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`bin_id_${i+'_'+j}`" v-model="details.bin_id" :options="bins"
                                                                        label="name" :reduce="(item) => item.id" >
                                                                        </v-select>
                                                                        <label :for="`bin_id_${i+'_'+j}`">Bin</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <table class="table table-bordered table-sm w-100 m-0">
                                                                <thead>
                                                                    <tr class="text-center bg-primary text-white">
                                                                        <th>Action</th>
                                                                        <th>SL</th>
                                                                        <th>PO</th>
                                                                        <th>Color</th>
                                                                        <th>Shade</th>
                                                                        <th>Brand</th>
                                                                        <th>Tex</th>
                                                                        <th>UOM</th>
                                                                        <th>PI Qty</th>
                                                                        <th>Receive Qty <i class="fa fa-clone cursor-pointer" title="Copy PI Qty" @click="copyPIQty(details,'size_details')"></i></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <th colspan="2" class="text-right"><b>Total</b></th>
                                                                        <td>
                                                                            <v-select @input="setValueToSizeDetails(details,'po_id')" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`po_${i+'_'+j+'_'+l}`" v-model="details.po_id" :options="(order_po[details.order_id] || [])"
                                                                                            label="po_no" :reduce="(item) => item.po_id" >
                                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select @input="setValueToSizeDetails(details,'clr_id')" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`color_${i+'_'+j}`" v-model="details.clr_id" :options="parseInt(details.clr_source) === 1 ? colors : all_colors"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select @input="setValueToSizeDetails(details,'shade_id')" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`shade_${i+'_'+j}`" v-model="details.shade_id" :options="shades"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select @input="setValueToSizeDetails(details,'brand')" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`brand_${i+'_'+j}`" v-model="details.brand" :options="brands"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select @input="setValueToSizeDetails(details,'tex_id')" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`texe_${i+'_'+j}`" v-model="details.tex_id" :options="texes"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <th class="text-center">
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`uom_id_${i+'_'+j}`" v-model="details.uom_id" @input="setUOMToSizeDetails(details)" :options="uoms"
                                                                                label="name" :reduce="(item) => item.id" >
                                                                                </v-select>
                                                                        </th>
                                                                        <th class="text-center"><b>{{ details.size_details.reduce((total,{pi_qty}) => parseFloat(total) + parseFloat(pi_qty||0),0) }}</b></th>
                                                                        <th class="text-center"><b>{{ details.size_details.reduce((total,{receive_qty}) => parseFloat(total) + parseFloat(receive_qty||0),0) }}</b></th>
                                                                    </tr>
                                                                    <tr v-for="(sd,k) in details.size_details" :key="`${i+'_'+j+'_'+k}`">
                                                                        <td class="text-center"><button :disabled="parseInt(gate_in_packing_status)===2" type="button" v-if="k!==0" class="btn btn-sm btn-outline-danger" @click="details.size_details.splice(k,1)"><i class="fa fa-minus-square"></i></button></td>
                                                                        <td class="text-center">{{ k+1 }}</td>
                                                                        <td>
                                                                             <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`po_id_${i+'_'+j+'_'+k}`" v-model="sd.po_id" :options="(order_po[details.order_id] || [])"
                                                                                            label="po_no" :reduce="(item) => item.po_id" >
                                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`color_${i+'_'+j+'_'+k}`" v-model="sd.clr_id" :options="colors"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`shade_${i+'_'+j+'_'+k}`" v-model="sd.shade_id" :options="shades"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`brand_${i+'_'+j+'_'+k}`" v-model="sd.brand" :options="brands"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`texe_${i+'_'+j+'_'+k}`" v-model="sd.tex_id" :options="texes"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`uom_id_${i+'_'+j+'_'+k}`" v-model.number="sd.uom_id" :options="uoms"
                                                                                            label="name" :reduce="(item) => Number(item.id)" >
                                                                                            </v-select>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <input :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`pi_qty_${i+'_'+j+'_'+k}`" v-model="sd.pi_qty" class="form-control text-center">
                                                                        </td>
                                                                        <td :class="parseFloat(sd.receive_qty) > 0 ? 'table-success' : 'table-danger'">
                                                                            <input :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`rcv_qty_${i+'_'+j+'_'+k}`" v-model="sd.receive_qty" class="form-control bg-white text-center">
                                                                        </td>
                                                                    </tr>
                                                                    <tr v-if="parseInt(gate_in_packing_status)!==2">
                                                                        <td class="text-center">
                                                                            <button type="button" class="btn btn-sm btn-outline-success" @click="addNewSizeDetails(details)"><i class="fa fa-plus-square"></i></button>
                                                                        </td>
                                                                        <td colspan="9"></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </template>
                                                        <template v-else-if="zipper_list.includes(details.item_name)">
                                                             <div class="row" :class="j!==0 ? 'mt-3' : ''">
                                                                <div class="col-md-6"><b>Order Code: </b>{{ details.order_code }}&nbsp;&nbsp;<b>Style: </b>{{ styles[details.stl_id] || '' }}&nbsp;&nbsp;<b>Item: </b>{{ details.item_name }}</div>
                                                                <div class="col-md-2">
                                                                    <div class="form-group has-float-label select-search-group has-required">
                                                                        <label for="unit"> Color Source </label>
                                                                        <div class="bg-white custom-input-div">
                                                                            <template v-for="(source,m) in color_source">
                                                                                <input type="radio" :id="`color_source_${i+'_'+j+'_'+m}`" :style="m !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                                                    v-model.number="details.clr_source" :value="source.value" :key="`color_source_${i+'_'+j+'_'+m}`">
                                                                                {{ source.key }}
                                                                            </template>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <div class="form-group has-float-label">
                                                                        <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`art_id_${i+'_'+j}`" v-model="details.art_id" @input="setArticleToSizeDetails(details)" :options="articles"
                                                                        label="name" :reduce="(item) => item.id" >
                                                                        </v-select>
                                                                        <label :for="`art_id_${i+'_'+j}`">Article</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <div class="form-group has-float-label"v-show="bin_status || parseInt(fields.bin_status) === 2">
                                                                        <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`bin_id_${i+'_'+j}`" v-model="details.bin_id" :options="bins"
                                                                        label="name" :reduce="(item) => item.id" >
                                                                        </v-select>
                                                                        <label :for="`bin_id_${i+'_'+j}`">Bin</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <table class="table table-bordered table-sm w-100 m-0">
                                                                <thead>
                                                                    <tr class="text-center bg-primary text-white">
                                                                        <th>Action</th>
                                                                        <th>SL</th>
                                                                        <th>PO</th>
                                                                        <th>Color</th>
                                                                        <th>Tape Color</th>
                                                                        <th>Size</th>
                                                                        <th>Measurement</th>
                                                                        <th>UOM</th>
                                                                        <th>PI Qty</th>
                                                                        <th>Receive Qty <i class="fa fa-clone cursor-pointer" title="Copy PI Qty" @click="copyPIQty(details,'size_details')"></i></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <th colspan="2" class="text-right"><b>Total</b></th>
                                                                        <td>
                                                                            <v-select @input="setValueToSizeDetails(details,'po_id')" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`po_${i+'_'+j+'_'+l}`" v-model="details.po_id" :options="(order_po[details.order_id] || [])"
                                                                                            label="po_no" :reduce="(item) => item.po_id" >
                                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select @input="setValueToSizeDetails(details,'clr_id')" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`color_${i+'_'+j}`" v-model="details.clr_id" :options="parseInt(details.clr_source) === 1 ? colors : all_colors"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select @input="setValueToSizeDetails(details,'tape_id')" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`tape_${i+'_'+j}`" v-model="details.tape_id" :options="tape_colors"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <th colspan="2"></th>
                                                                        <th class="text-center">
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`uom_id_${i+'_'+j}`" v-model="details.uom_id" @input="setUOMToSizeDetails(details)" :options="uoms"
                                                                                label="name" :reduce="(item) => item.id" >
                                                                                </v-select>
                                                                        </th>
                                                                        <th class="text-center"><b>{{ details.size_details.reduce((total,{pi_qty}) => parseFloat(total) + parseFloat(pi_qty||0),0) }}</b></th>
                                                                        <th class="text-center"><b>{{ details.size_details.reduce((total,{receive_qty}) => parseFloat(total) + parseFloat(receive_qty||0),0) }}</b></th>
                                                                    </tr>
                                                                    <tr v-for="(sd,k) in details.size_details" :key="`${i+'_'+j+'_'+k}`">
                                                                        <td class="text-center"><button :disabled="parseInt(gate_in_packing_status)===2" v-if="k!==0" type="button" class="btn btn-sm btn-outline-danger" @click="details.size_details.splice(k,1)"><i class="fa fa-minus-square"></i></button></td>
                                                                        <td class="text-center">{{ k+1 }}</td>
                                                                        <td>
                                                                             <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`po_id_${i+'_'+j+'_'+k}`" v-model="sd.po_id" :options="(order_po[details.order_id] || [])"
                                                                                            label="po_no" :reduce="(item) => item.po_id" >
                                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`color_${i+'_'+j+'_'+k}`" v-model="sd.clr_id" :options="colors"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`tape_${i+'_'+j+'_'+k}`" v-model="sd.tape_id" :options="tape_colors"
                                                                            label="name" :reduce="(item) => item.id" >
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                        <input :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`size_name_${i+'_'+j+'_'+k}`" v-model="sd.size_name" class="form-control text-center">
                                                                        </td>
                                                                        <td>
                                                                        <input :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`size_length_${i+'_'+j+'_'+k}`" v-model="sd.size_length" class="form-control text-center">
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`uom_id_${i+'_'+j+'_'+k}`" v-model.number="sd.uom_id" :options="uoms"
                                                                                            label="name" :reduce="(item) => item.id.toString()" >
                                                                                            </v-select>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <input :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`pi_qty_${i+'_'+j+'_'+k}`" v-model="sd.pi_qty" class="form-control text-center">
                                                                        </td>
                                                                        <td :class="parseFloat(sd.receive_qty) > 0 ? 'table-success' : 'table-danger'">
                                                                            <input :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`rcv_qty_${i+'_'+j+'_'+k}`" v-model="sd.receive_qty" class="form-control bg-white text-center">
                                                                        </td>
                                                                    </tr>
                                                                    <tr v-if="parseInt(gate_in_packing_status)!==2">
                                                                        <td class="text-center">
                                                                            <button type="button" class="btn btn-sm btn-outline-success" @click="addNewSizeDetails(details)"><i class="fa fa-plus-square"></i></button>
                                                                        </td>
                                                                        <td colspan="9"></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </template>
                                                        <template v-else>
                                                            <template v-if="details.size_details.length > 0">
                                                                <div class="card border" :class="j!==0 ? 'mt-3' : ''" :style="{zIndex: activeCard===j ? 1000 : 999}">
                                                                    <div class="card-header bg-light py-2 border-bottom">
                                                                        <div class="row">
                                                                            <div class="col-md-2 pb-2">
                                                                                <div class="btn-group column-hide-show bg-white" role="group" style="margin-left:15px;">
                                                                                    <button id="per-page-dropdown" type="button"
                                                                                        class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius:5px !important;" @click="activeCard=j">
                                                                                        <i class="lar la-eye-slash"></i> Column
                                                                                    </button>
                                                                                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                                                                                        style="padding: 25px">
                                                                                        <div class="dropdown-item">
                                                                                            <h6 class="bold">
                                                                                                You can show or hide your specific column
                                                                                            </h6>
                                                                                        </div>
                                                                                        <hr>
                                                                                        <div class="dropdown-item scroll">
                                                                                            <div class="row pt-2">
                                                                                            <div class="col-12 d-flex justify-content-between"
                                                                                                        v-for="(column, column_index) in details.columns"
                                                                                                        :key="column_index"
                                                                                                        style="padding-bottom: 0px; padding-top: 3px">

                                                                                                    <h6>{{ column.value }}</h6>

                                                                                                    <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                                                                        <input type="checkbox"
                                                                                                            class="custom-control-input bg-primary float-right"
                                                                                                            :id="`${column.key+'_'+i+'_'+j+'_'+column_index}`"
                                                                                                            v-model="column.visible">
                                                                                                        <label class="custom-control-label" style="min-width: 0px;" :for="`${column.key+'_'+i+'_'+j+'_'+column_index}`"></label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <hr>
                                                                                        <div class="dropdown-item">
                                                                                            <button class="btn btn-sm btn-default float-right" type="button"
                                                                                                @click="resetColumnHide(details)">Clear
                                                                                            </button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-5 pb-2"><b>Order Code: </b>{{ details.order_code }}&nbsp;&nbsp;<b>Style: </b>{{ styles[details.stl_id] || '' }}&nbsp;&nbsp;<b>Item: </b>{{ details.item_name }}</div>
                                                                            <div class="col-md-1 pb-2">
                                                                                 <div class="form-group has-float-label select-search-group has-required">
                                                                                    <label for="unit"> PO Source </label>
                                                                                    <div class="bg-white custom-input-div">
                                                                                        <template v-for="(source,m) in po_source">
                                                                                            <input type="radio" :id="`po_source${i+'_'+j+'_'+m}`" :style="m !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                                                                v-model.number="details.po_source" :value="source.value" :key="`po_source${i+'_'+j+'_'+m}`">
                                                                                            {{ source.key }}
                                                                                        </template>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-1 pb-2">
                                                                                 <div class="form-group has-float-label select-search-group has-required">
                                                                                    <label for="unit"> Clr Source </label>
                                                                                    <div class="bg-white custom-input-div">
                                                                                        <template v-for="(source,m) in color_source">
                                                                                            <input type="radio" :id="`color_source_${i+'_'+j+'_'+m}`" :style="m !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                                                                v-model.number="details.clr_source" :value="source.value" :key="`color_source_${i+'_'+j+'_'+m}`">
                                                                                            {{ source.key }}
                                                                                        </template>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-2 pb-2">
                                                                                <div class="form-group has-float-label">
                                                                                    <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`art_id_${i+'_'+j}`" v-model="details.art_id" @input="setArticleToSizeDetails(details)" :options="articles"
                                                                                    label="name" :reduce="(item) => item.id" >
                                                                                    </v-select>
                                                                                    <label :for="`art_id_${i+'_'+j}`">Article</label>
                                                                                </div>
                                                                            </div>
                                                                             <div class="col-md-2 pb-2">
                                                                                <div class="form-group has-float-label"v-show="bin_status || parseInt(fields.bin_status) === 2">
                                                                                    <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`bin_id_${i+'_'+j}`" v-model="details.bin_id" :options="bins"
                                                                                    label="name" :reduce="(item) => item.id" >
                                                                                    </v-select>
                                                                                    <label :for="`bin_id_${i+'_'+j}`">Bin</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="card-body py-0 pt-3">
                                                                         <table class="table table-bordered table-sm w-100" >
                                                                            <thead>
                                                                                <tr class="text-center bg-primary text-white">
                                                                                    <th>Action</th>
                                                                                    <th>SL</th>
                                                                                    <th v-for="(column,l) in details.columns" :key="l" v-show="column.visible">{{ column.value }}</th>
                                                                                    <th>UOM</th>
                                                                                    <th>PI Qty</th>
                                                                                    <th>Receive Qty <i class="fa fa-clone cursor-pointer" title="Copy PI Qty" @click="copyPIQty(details,'size_details')"></i></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr class="table-success">
                                                                                    <th colspan="2"></th>
                                                                                    <template v-for="(column,l) in details.columns" >
                                                                                        <td v-show="column.visible" :key="`${i+'_'+j+'_'+l}`">
                                                                                            <v-select v-if="column.key === 'po_id' && details.po_source == 1" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.po_id" :options="(order_po[details.order_id] || [])"
                                                                                            label="po_no" :reduce="(item) => item.po_id" >
                                                                                            </v-select>
                                                                                            <template v-if="column.key === 'po_id' && details.po_source == 2">
                                                                                                <v-select v-model="details.po_id" :filterable="false" :options="details.po_list" label="label"
                                                                                                    :reduce="(item) => item.value" :id="`po_${i+'_'+j+'_'+l}`" @search="(search, loading) => onPOSearch(search, loading, details)" @input="setValueToSizeDetails(details,column.key)" placeholder="Search PO">
                                                                                                    <template slot="no-options">
                                                                                                        Type to search PO No. ...
                                                                                                    </template>
                                                                                                </v-select>
                                                                                            </template>
                                                                                    
                                                                                            <v-select v-if="column.key === 'cnt_id'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.cnt_id" :options="countries"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                       
                                                                                            <v-select v-if="column.key === 'clr_id'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.clr_id" :options="parseInt(details.clr_source) === 1 ? colors : all_colors"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>

                                                                                            <v-select v-if="column.key === 'tape_id'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.tape_id" :options="tape_colors"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                       
                                                                                            <v-select  v-if="column.key === 'size_id'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.size_id" :options="sizes"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                       
                                                                                            <input v-if="column.key === 'size_name'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" type="text" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.size_name" class="form-control text-center">
                                                                                     
                                                                                            <input v-if="column.key === 'size_length'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" type="text" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.size_length" class="form-control text-center">
                                                                                      
                                                                                            <v-select v-if="column.key === 'shade_id'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.shade_id" :options="shades"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                     
                                                                                            <v-select v-if="column.key === 'brand'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.brand" :options="brands"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                       
                                                                                            <v-select v-if="column.key === 'tex_id'" :disabled="parseInt(gate_in_packing_status)===2" @input="setValueToSizeDetails(details,column.key)" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+l}`" v-model="details.tex_id" :options="texes"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                        </td>
                                                                                    </template>
                                                                                    <td class="text-center">
                                                                                        <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`uom_id_${i+'_'+j}`" v-model="details.uom_id" @input="setUOMToSizeDetails(details)" :options="uoms"
                                                                                        label="name" :reduce="(item) => item.id" >
                                                                                        </v-select>
                                                                                    </td>
                                                                                    <th class="text-center"><b>{{ details.size_details.reduce((total,{pi_qty}) => parseFloat(total) + parseFloat(pi_qty||0),0) }}</b></th>
                                                                                    <th class="text-center"><b>{{ details.size_details.reduce((total,{receive_qty}) => parseFloat(total) + parseFloat(receive_qty||0),0) }}</b></th>
                                                                                </tr>
                                                                                <tr v-for="(sd,k) in details.size_details" :key="`${i+'_'+j+'_'+k}`">
                                                                                    <td class="text-center"><button :disabled="parseInt(gate_in_packing_status)===2" v-if="k!==0" type="button" class="btn btn-sm btn-outline-danger" @click="details.size_details.splice(k,1)"><i class="fa fa-minus-square"></i></button></td>
                                                                                    <td class="text-center">{{ k+1 }}</td>
                                                                                    <template v-for="(column,l) in details.columns" >
                                                                                        <td v-show="column.visible">
                                                                                            <v-select v-if="column.key === 'po_id' && details.po_source == 1" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.po_id" :options="(order_po[details.order_id] || [])"
                                                                                            label="po_no" :reduce="(item) => item.po_id" >
                                                                                            </v-select>

                                                                                            <template v-if="column.key === 'po_id' && details.po_source == 2">
                                                                                                <v-select v-model="sd.po_id" :filterable="false" :options="details.po_list" label="label"
                                                                                                    :reduce="(item) => item.value" :id="`${column.key}_${i+'_'+j+'_'+k+'_'+l}`" @search="onPOSearch" @input="setData()" placeholder="Search PO">
                                                                                                    <template slot="no-options">
                                                                                                        Type to search PO No. ...
                                                                                                    </template>
                                                                                                </v-select>
                                                                                            </template>
                                                                                    
                                                                                            <v-select v-if="column.key === 'cnt_id'" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.cnt_id" :options="countries"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                       
                                                                                            <v-select v-if="column.key === 'clr_id'" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.clr_id" :options="parseInt(details.clr_source) === 1 ? colors : all_colors"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>

                                                                                            <v-select v-if="column.key === 'art_id'" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.art_id" :options="articles"
                                                                                                label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                      
                                                                                            <v-select v-if="column.key === 'tape_id'" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`tape_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.tape_id" :options="tape_colors"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                       
                                                                                            <v-select  v-if="column.key === 'size_id'" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`${column.key}_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.size_id" :options="sizes"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                       
                                                                                            <input v-if="column.key === 'size_name'" :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`size_name_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.size_name" class="form-control text-center">
                                                                                     
                                                                                            <input v-if="column.key === 'size_length'" :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`size_length_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.size_length" class="form-control text-center">
                                                                                      
                                                                                            <v-select v-if="column.key === 'shade_id'" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`shade_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.shade_id" :options="shades"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                     
                                                                                            <v-select v-if="column.key === 'brand'" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`brand_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.brand" :options="brands"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                       
                                                                                            <v-select v-if="column.key === 'tex_id'" :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`texe_${i+'_'+j+'_'+k+'_'+l}`" v-model="sd.tex_id" :options="texes"
                                                                                            label="name" :reduce="(item) => item.id" >
                                                                                            </v-select>
                                                                                        </td>
                                                                                    </template>
                                                                                    <td>
                                                                                        <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" :id="`uom_id_${i+'_'+j+'_'+k}`" v-model.number="sd.uom_id" :options="uoms"
                                                                                            label="name" :reduce="(item) => Number(item.id)" >
                                                                                            </v-select>
                                                                                    </td>
                                                                                    <td class="text-center">
                                                                                        <input :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`pi_qty_${i+'_'+j+'_'+k}`" v-model="sd.pi_qty" class="form-control text-center">
                                                                                    </td>
                                                                                    <td  :class="parseFloat(sd.receive_qty) > 0 ? 'table-success' : 'table-danger'">
                                                                                        <input :disabled="parseInt(gate_in_packing_status)===2" type="text" :id="`rcv_qty_${i+'_'+j+'_'+k}`" v-model="sd.receive_qty" class="form-control bg-white text-center">
                                                                                    </td>
                                                                                </tr>
                                                                                <tr v-if="parseInt(gate_in_packing_status)!==2">
                                                                                    <td class="text-center">
                                                                                        <button type="button" class="btn btn-sm btn-outline-success" @click="addNewSizeDetails(details)"><i class="fa fa-plus-square"></i></button>
                                                                                    </td>
                                                                                    <td :colspan="details.columns.filter(col => col.visible).length+2"></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                               
                                                            </template>
                                                            
                                                        </template>
                                                    </template>
                                                </template>
                                            </div>
                                        </div>
                                        
                                    </template>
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
import { template } from 'lodash';

export default {
    name: "AccessoriesEntry",
    props:['gate_id'],
    components: {
       
    },
    data() {
        return {
            base_url: window.location.origin,
            loading:true,
            btnLoader:false,
            shades:[],
            texes:[],
            brands:[],
            tape_colors:[],
            sizes:[],
            colors:[],
            order_po:[],
            countries:[],
            uoms:[],
            articles:[],
            bins:[],
            styles:[],
            all_colors:[],
            all_po: [],
            fields:{},
            po_source:[{key:'PO',value:1},{key:'All',value:2}],
            color_source:[{key:'PO',value:1},{key:'All',value:2}],
            thread_list:['Thread', 'D-CORE'],
            zipper_list:['Zipper', 'Hidden Zipper','Drawcord','Draw Cord'],
            btn_type:null,
            gate_in_packing_status:null,
            bin_status:false,
            draftBtnLoader:false,
            activeCard:null
        };
    },
    created() {
        this.fetchData();
    },
    mounted() {},
    methods: {
        async onPOSearch (search, loading, details) {
            if (search.length && search.length > 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = await setTimeout(() => {
                    loading(true);
                    details.po_list = [];
                    axios.get(`/store_inventory/initial_inventory/acc-po-search?search_text=${search}&gate_in=${this.gate_id}`)
                        .then((response) => {
                            details.po_list = response.data;
                            console.log(details);
                            
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        async backToDraft()
        {
            if(this.draftBtnLoader) return;
            if(confirm(`Are you sure to return draft stage?`))
            {
                this.draftBtnLoader = true;
                await axios
                    .get(`/store_inventory/initial_inventory/return-to-draft-stage/${this.gate_id}`)
                    .then((response) => {
                        this.draftBtnLoader = false;
                        $.notify(response.data.message,response.data.status);
                        if(response.data.status === 'success')
                        {
                            this.fields.packing_status = 1;
                            this.gate_in_packing_status = 1;
                        }
                    });
            }
        },
        async fetchData()
        {
            await axios
                .get(`/store_inventory/initial_inventory/get_pi_info/${this.gate_id}`)
                .then((response) => {
                    this.loading = false;
                    this.draftBtnLoader = false;
                    let data = response.data;
                    this.gate_in_packing_status = data.gate_in.packing_status;
                    this.fields = {...(data.gate_in||{}),pi_data: data.pi_data || []};
                    const keys = ['shades', 'texes', 'brands', 'tape_colors', 'sizes', 'colors', 'order_po','countries','uoms','articles','bins','styles','all_colors'];
                    Object.assign(this, Object.fromEntries(keys.map(k => [k, data[k] || []])));
                    
                });
        },

        focusNext(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                inputs[index + 1].focus();
            }
        },
        focusPrevious(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                inputs[index - 1].focus();
            }
        },
        save(type) {
            this.btn_type = type;
            if(this.btnLoader) return;
            if(confirm(`Are you sure to ${type === 1 ? 'draft' : 'save'} this data?`))
            {
                let bin_count = 0;
                let uom_count = 0;
                let receive_qty = 0;
                this.fields.pi_data.forEach(pi => {
                    pi.pi_details.forEach(details => {
                        const details_receive_qty = parseFloat(details.size_details.reduce((total,{receive_qty}) => parseFloat(total) + parseFloat(receive_qty||0),0));
                        receive_qty += parseFloat(details_receive_qty||0);
                        if(type === 2 && parseFloat(details_receive_qty) > 0)
                        {
                            if(!details.bin_id)
                            {
                                bin_count++;
                                $.notify(`${details.order_code} bin is required`,'error');
                            }
                            details.size_details.forEach(sz => {
                                if(!sz.uom_id && parseFloat(sz.receive_qty) > 0)
                                {
                                    uom_count++;
                                }
                            })
                        }
                    });
                });
                if(this.bin_status === true && bin_count === 0 && type === 1)
                {
                    $.notify("You can't bin in draft stage",'error');
                    return;
                }
                if(this.bin_status === true && uom_count > 0)
                {
                    $.notify("UOM is required for bin",'error');
                    return;
                }
                if(bin_count > 0)
                {
                    return;
                }
                if(receive_qty === 0)
                {
                    $.notify("Please insert receive qty at least on record",'error');
                    return;
                }
                this.btnLoader = true;
                if(parseInt(this.fields.packing_status) > 0)
                {
                    this.fields.packing_status = type;
                    axios
                        .put(`/store_inventory/initial_inventory/${this.fields.id}`,this.fields)
                        .then((response) => {
                            this.btnLoader = false;
                            $.notify(response.data.message,response.data.status);
                            if (response.data.status === "success") {
                                this.$emit('hideModal');
                            }
                        })
                        .catch((err) => {
                            console.log(err);
                        });
                }else{
                    this.fields.packing_status = type;
                    axios
                        .post("/store_inventory/initial_inventory",this.fields)
                        .then((response) => {
                            this.btnLoader = false;
                            $.notify(response.data.message,response.data.status);
                            if (response.data.status === "success") {
                                this.$emit('hideModal');
                            }
                        })
                        .catch((err) => {
                            console.log(err);
                        });
                }
                
            }
        },
        copyPIQty(details,type)
        {
            if(type === 'size_details')
            {
                details.size_details.forEach(sd => {
                    sd.receive_qty = sd.pi_qty;
                });
            }
        },
        setUOMToSizeDetails(details)
        {
            details.size_details.forEach(sd => {
                sd.uom_id = details.uom_id;
            });
        },
        setArticleToSizeDetails(details)
        {
            details.size_details.forEach(sd => {
                sd.art_id = details.art_id;
            });
        },
        setValueToSizeDetails(details,key)
        {
            details.size_details.forEach(sd => {
                sd[key] = details[key];
            });
        },
        resetColumnHide(details)
        {
            details.columns.forEach(col => {
                col.visible = false;
            });
        },
        addNewSizeDetails(details)
        {
            const original = details.size_details[0];
            const size_details = Object.fromEntries(
                Object.entries(original).map(([key, value]) =>
                    [key, (key === 'pi_id' || key === 'pi_details_id') ? value : null]
                )
            );
            details.size_details.push(size_details);
        },


    },
};
</script>

<style scoped>
.cursor-pointer{cursor: pointer;}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
</style>