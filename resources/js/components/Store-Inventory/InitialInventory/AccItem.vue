<template>
    <div class="card mb-5 booking-card border-dashed" :style="{ zIndex: Number(999)   }">
        <!-- Header Row -->
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap border-bottom-dashed">
            <div class="d-flex align-items-center flex-wrap">
                <!-- Chevron -->
                <button type="button" class="btn btn-xs mr-2" style="padding: 3px 5px !important;"
                    @click="accItem.expand = !accItem.expand"
                    :class="accItem.expand ? 'btn-outline-danger' : 'btn-outline-success'">
                    <i :class="accItem.expand ? 'fa fa-chevron-up' : 'fa fa-chevron-down'"></i>
                </button>

                <!-- Summary Info -->
                <div class="summary-info d-flex flex-wrap align-items-center">
                    <span class="font-weight-bold mr-3">{{ accItem.cm_pi_master_id ? 'PI No' : 'Booking No' }}:</span>
                    <span class="mr-4 ">{{ accItem.pi_no || '-' }}</span>

                    <span class="font-weight-bold mr-3">Item:</span>
                    <span class="mr-4 ">{{ accItem.item_name || '-' }}</span>

                    <span class="font-weight-bold mr-3">Order:</span>
                    <span class="mr-4 ">{{ accItem.order_code || '-' }}</span>

                    <span class="font-weight-bold mr-3">Style:</span>
                    <span class="mr-4 ">{{ accItem.stl_no || '-' }}</span>
                </div>
            </div>
            <div>
                <div class="btn-group column-hide-show bg-white mr-3" role="group" v-show="Number($parent.gate_in_packing_status)!==2">
                    <button id="per-page-dropdown" type="button"
                        class="btn btn-outline-warning btn-sm rounded-pill dropdown-toggle active"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius:5px !important;">
                        <i class="lar la-eye-slash"></i> Column
                    </button>
                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                        style="padding: 25px;" @click.stop>
                        <div class="dropdown-item">
                            <h6 class="bold">
                                Choose Required Columns
                            </h6>
                        </div>
                        <hr>
                        <div class="dropdown-item scroll">
                            <div class="row pt-2">
                            <div class="col-12 d-flex justify-content-between"
                                        v-for="(column, column_index) in accItem.columns"
                                        :key="column_index+'_'+index"
                                        style="padding-bottom: 0px; padding-top: 3px">

                                    <h6>{{ column.title }}</h6>

                                    <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                        <input type="checkbox"
                                            class="custom-control-input bg-primary float-right"
                                            :id="`${column.key+'_'+column_index+'_'+index}`"
                                            v-model="column.visible" @click.stop>
                                        <label class="custom-control-label" style="min-width: 0px;" :for="`${column.key+'_'+column_index+'_'+index}`"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="dropdown-item">
                            <button class="btn btn-sm btn-outline-danger float-right" type="button"
                                @click="resetColumnHide()"> Reset
                            </button>
                        </div>
                    </div>
                </div>
                <b  v-show="Number($parent.gate_in_packing_status)!==2">Global Fields</b>
                <div v-show="Number($parent.gate_in_packing_status)!==2" class="pill-toggle mr-3" @click="global_fields = !global_fields">
                    <span :class="{ off: !global_fields }">OFF</span>
                    <span :class="{ on: global_fields }">ON</span>
                </div>
                <button
                    v-if="Number($parent.gate_in_packing_status) !== 2"
                    type="button"
                    class="btn btn-xs btn-outline-danger ml-auto"
                    style="padding: 3px 5px !important;"
                    @click="$emit('delete-item', accItem)"
                >
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
        <transition name="fade">
            <div v-show="accItem.expand" class="card-body pt-3 pb-2">
                <div class="form-row">
                    <!-- Booking UOM -->
                    <div class="col-md-2">
                        <div class="form-group has-float-label  mb-0 has-required">
                            <v-select v-model="accItem.uom" :options="Object.values($parent.uoms)" label="name"
                                :reduce="uom => Number(uom.id)" :disabled="Number($parent.gate_in_packing_status)===2" placeholder="Choose UOM..." id="uom"></v-select>
                            <label for="uom">UOM</label>
                        </div>
                    </div>
                    
                    <!-- Article -->
                    <div class="col-md-3">
                        <div class="form-group has-float-label  mb-0">
                            <v-select v-model="accItem.art_id" :options="Object.values($parent.articles)"
                                label="name" :reduce="art => Number(art.id)" :disabled="Number($parent.gate_in_packing_status)===2" placeholder="Choose Article..." id="mr_article_id">
                            </v-select>
                            <label for="mr_article_id">Article</label>
                        </div>
                    </div>
                  
                    <div class="col-md-2" >
                        <div class="form-group has-float-label mb-0" v-show="$parent.bin_status || parseInt($parent.fields.bin_status) === 2">
                            <v-select :disabled="parseInt($parent.gate_in_packing_status)===2" class="select-data" id="bin_id" v-model="accItem.bin_id" :options="$parent.bins"
                            label="name" :reduce="(item) => Number(item.id)" >
                            </v-select>
                            <label for="bin_id">Bin</label>
                        </div>
                    </div>
                    <div class="col-md-5 text-right" v-show="Number($parent.gate_in_packing_status)!==2">
                           
                         <b>Color Source</b>
                        <div class="pill-toggle mr-3" @click="accItem.clr_source = Number(accItem.clr_source) === 1 ? 2 : 1">
                            <span :class="{ active: Number(accItem.clr_source) === 1 }">PO</span>
                            <span :class="{ active: Number(accItem.clr_source) === 2 }">All</span>
                        </div>

                         <b>PO Source</b>
                        <div class="pill-toggle mr-3" @click="accItem.po_source = Number(accItem.po_source) === 1 ? 2 : 1">
                            <span :class="{ active: Number(accItem.po_source) === 1 }">PO</span>
                            <span :class="{ active: Number(accItem.po_source) === 2 }">All</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12" v-if="error_msg.length">
                  <ol class="pl-4">
                    <li v-for="(msg,i) in error_msg" class="text-danger font-weight-bold"> {{ msg }}</li>
                  </ol>
                </div>
                <div class="col-md-12 my-scroll p-0" style="max-height: 450px;min-height: 250px;overflow: auto;">
                    <table class="table table-sm table-bordered w-100 m-0">
                        <thead class="text-center sticky-head">
                            <tr class="bg-primary">
                                <th v-if="Number($parent.gate_in_packing_status)!==2"><i class="fa fa-trash" aria-hidden="true"></i></th>
                                <th>SL</th>
                                <th v-for="(column,l) in accItem.columns" :key="l" v-show="column.visible">
                                    {{ column.title }}
                                      <i v-show="Number($parent.gate_in_packing_status)!==2"
                                        class="fa fa-filter ml-2 cursor-pointer"
                                        :class="hasActiveColumnFilter(column) ? 'text-warning' : 'text-white'"
                                        @click.stop="openColumnFilterPopup($event, column)"
                                    ></i>
                                </th>
                                <th>PI Qty</th>
                                <th>Prev Receive Qty</th>
                                <th>Remaining Qty</th>
                                <th>Receive Qty <button type="button" class="btn btn-xs btn-warning"  @click="copyPIQty()"><i class="fa fa-clone cursor-pointer" title="Copy PI Qty"></i></button></th>
                            </tr>
                            <tr v-show="global_fields" class="table-success">
                                <th v-if="Number($parent.gate_in_packing_status) !==2"></th>  
                                <th></th>  
                                <th v-for="(column,l) in accItem.columns" :key="l" v-show="column.visible">
                                    <v-select v-if="column.key === 'po_id'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`"
                                    v-model="column.global_value" :options="(Number(accItem.po_source) === 1 ? $parent.order_wise_po[accItem.order_id] : Number(accItem.po_source) === 2 ? $parent.style_wise_po[accItem.stl_id] : [])"
                                    label="po_no" :reduce="(item) => item.po_id" >
                                    </v-select>

                                     <v-select v-if="column.key === 'art_id'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`" v-model="column.global_value" :options="Object.values($parent.articles)"
                                    label="name" :reduce="(item) => item.id" >
                                    </v-select>

                                    <v-select v-if="column.key === 'cnt_id'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`" v-model="column.global_value" :options="$parent.countries"
                                    label="name" :reduce="(item) => item.id" >
                                    </v-select>
                                
                                    <v-select v-if="column.key === 'clr_id'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`" v-model="column.global_value" :options="Number(accItem.clr_source) === 1 ? $parent.colors : $parent.all_colors"
                                    label="name" :reduce="(item) => item.id" >
                                    </v-select>

                                    <v-select v-if="column.key === 'tape_id'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`" v-model="column.global_value" :options="$parent.tape_colors"
                                    label="name" :reduce="(item) => item.id" >
                                    </v-select>
                                
                                    <v-select  v-if="column.key === 'size_id'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`" v-model="column.global_value" :options="$parent.sizes"
                                    label="name" :reduce="(item) => item.id" >
                                    </v-select>
                                
                                    <input v-if="column.key === 'size_name'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" type="text" :id="`${column.key}_${l}`" v-model="column.global_value" class="form-control text-center bg-white">
                                
                                    <input v-if="column.key === 'size_length'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" type="text" :id="`${column.key}_${l}`" v-model="column.global_value" class="form-control text-center bg-white">
                                
                                    <v-select v-if="column.key === 'shade_id'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`" v-model="column.global_value" :options="$parent.shades"
                                    label="name" :reduce="(item) => item.id" >
                                    </v-select>
                                
                                    <v-select v-if="column.key === 'brand'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`" v-model="column.global_value" :options="$parent.brands"
                                    label="name" :reduce="(item) => item.id" >
                                    </v-select>
                                
                                    <v-select v-if="column.key === 'tex_id'" :disabled="Number($parent.gate_in_packing_status)===2" @input="setValueToDetails(column)" class="select-data" :id="`${column.key}_${l}`" v-model="column.global_value" :options="$parent.texes"
                                    label="name" :reduce="(item) => item.id" >
                                    </v-select>
                                </th>
                                <th :colspan="4"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(acc_item,i) in filteredSizeDetails" class="text-center">
                                <td v-if="Number($parent.gate_in_packing_status)!==2">
                                    <button type="button" class="btn btn-xs btn-outline-danger" :disabled="Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0"  @click="removeRow(i)">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                                <td>{{ i + 1 }}</td>
                                <template v-for="(column,l) in accItem.columns" >
                                    <td v-show="column.visible" :key="`${i+'_'+l}`">
                                        <v-select v-if="column.key === 'po_id'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`${column.key}_${i+'_'+l}`" v-model="acc_item.po_id" :options="(Number(accItem.po_source) === 1 ? $parent.order_wise_po[accItem.order_id] : Number(accItem.po_source) === 2 ? $parent.style_wise_po[accItem.stl_id] : [])"
                                        label="po_no" :reduce="(item) => item.po_id" >
                                        </v-select>
                                
                                        <v-select v-if="column.key === 'art_id'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`${column.key}_${i+'_'+l}`" v-model="acc_item.art_id" :options="Object.values($parent.articles)"
                                        label="name" :reduce="(item) => item.id" >
                                        </v-select>

                                        <v-select v-if="column.key === 'cnt_id'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`${column.key}_${i+'_'+l}`" v-model="acc_item.cnt_id" :options="$parent.countries"
                                        label="name" :reduce="(item) => item.id" >
                                        </v-select>
                                    
                                        <v-select v-if="column.key === 'clr_id'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`${column.key}_${i+'_'+l}`" v-model="acc_item.clr_id" :options="Number(accItem.clr_source) === 1 ? $parent.colors : $parent.all_colors"
                                        label="name" :reduce="(item) => item.id" >
                                        </v-select>

                                        <v-select v-if="column.key === 'tape_id'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`tape_${i+'_'+l}`" v-model="acc_item.tape_id" :options="$parent.tape_colors"
                                        label="name" :reduce="(item) => item.id" >
                                        </v-select>
                                    
                                        <v-select  v-if="column.key === 'size_id'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`${column.key}_${i+'_'+l}`" v-model="acc_item.size_id" :options="$parent.sizes"
                                        label="name" :reduce="(item) => item.id" >
                                        </v-select>
                                    
                                        <input v-if="column.key === 'size_name'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" type="text" :id="`size_name_${i+'_'+l}`" v-model="acc_item.size_name" class="form-control text-center">
                                    
                                        <input v-if="column.key === 'size_length'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" type="text" :id="`size_length_${i+'_'+l}`" v-model="acc_item.size_length" class="form-control text-center">
                                    
                                        <v-select v-if="column.key === 'shade_id'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`shade_${i+'_'+l}`" v-model="acc_item.shade_id" :options="$parent.shades"
                                        label="name" :reduce="(item) => item.id" >
                                        </v-select>
                                    
                                        <v-select v-if="column.key === 'brand'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`brand_${i+'_'+l}`" v-model="acc_item.brand" :options="$parent.brands"
                                        label="name" :reduce="(item) => item.id" >
                                        </v-select>
                                    
                                        <v-select v-if="column.key === 'tex_id'" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="select-data" :id="`texe_${i+'_'+l}`" v-model="acc_item.tex_id" :options="$parent.texes"
                                        label="name" :reduce="(item) => item.id" >
                                        </v-select>
                                    </td>
                                </template>
                                <td>
                                    <input type="text" v-model="acc_item.pi_qty":disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0" class="form-control form-control-sm text-center" :ref="`pi_${i}_${index}`"
                                    @input="syncReceiveTotal"
                                    @keydown.enter.prevent="focusNext('pi',i)"
                                    @keydown.up.prevent="focusPrev('pi', i)"
                                    @keydown.down.prevent="focusNext('pi', i)"
                                    @keydown.left.prevent="focusSameRow('receive', i)"
                                    @keydown.right.prevent="focusSameRow('receive', i)"/>
                                </td>
                                <td class="text-center">{{ acc_item.prev_rcv_qty }}</td>
                                <td class="text-center">{{ (Number(acc_item.pi_qty||0) - Number(acc_item.prev_rcv_qty||0)).toFixed(2) }}</td>
                                <td>
                                    <input type="text" v-model="acc_item.receive_qty" :disabled="Number($parent.gate_in_packing_status)===2 || Number(acc_item.lock_status)===1 || Number(acc_item.issued_qty) > 0"  class="form-control form-control-sm text-center" :ref="`receive_${i}_${index}`"
                                    @input="syncReceiveTotal"
                                    @keydown.enter.prevent="focusNext('receive',i)"
                                    @keydown.up.prevent="focusPrev('receive', i)"
                                    @keydown.down.prevent="focusNext('receive', i)"
                                    @keydown.left.prevent="focusSameRow('pi', i)"
                                    @keydown.right.prevent="focusSameRow('pi', i)"/>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="text-center font-weight-bold sticky-footer">
                                <th :colspan="Number($parent.gate_in_packing_status)!==2 ? 2 : 1">Total</th>
                                <th v-for="(column,l) in accItem.columns" :key="l" v-show="column.visible"></th> 
                                <!-- <th>{{ total_pi_qty }}</th>
                                <th class="text-center">{{ (accItem.size_details.reduce((total,{prev_rcv_qty}) => Number(total)+Number(prev_rcv_qty||0),0)).toFixed(2) }}</th>
                                <th class="text-center">{{ (accItem.size_details.reduce((total,acc_item) => Number(total)+(Number(acc_item.pi_qty||0) - Number(acc_item.prev_rcv_qty||0)),0)).toFixed(2) }}</th>
                                <th>{{ total_receive_qty }}</th> -->
                                <th class="text-center">{{ totalPIQty }}</th>
                                <th class="text-center">{{ totalPrevRcvQty }}</th>
                                <th class="text-center">{{ totalRemainingQty }}</th>
                                <th class="text-center">{{ totalRcvQty }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    <div v-if="filterPopup.show" class="column-filter-popup shadow rounded bg-white border p-2" :style="{ top: filterPopup.top + 'px', left: filterPopup.left + 'px'}" @click.stop>
                        <h6 class="mb-2 font-weight-bold">{{ filterPopup.title }}</h6>

                        <input type="text" class="form-control form-control-sm mb-2" v-model="filterPopup.search"
                            placeholder="Search...">

                        <div class="form-check mb-1">
                            <input type="checkbox" class="form-check-input" :checked="isAllColumnFilterSelected"
                                @change="toggleAllColumnFilter">
                            <label class="form-check-label font-weight-bold">Select All</label>
                        </div>

                        <div style="max-height: 180px; overflow-y: auto;">
                            <div v-for="option in filteredColumnOptions" :key="option.id" class="form-check">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    :value="option.id"
                                    v-model="filterPopup.tempSelected"
                                />
                                <label class="form-check-label">{{ option.name }}</label>
                            </div>
                        </div>

                        <div class="text-right mt-2 border-top pt-2">
                            <button
                                type="button"
                                class="btn btn-xs btn-outline-success mr-2"
                                @click="applyColumnFilter"
                            >
                                Apply
                            </button>

                            <button
                                type="button"
                                class="btn btn-xs btn-outline-danger mr-2"
                                @click="clearColumnFilter"
                            >
                                Clear
                            </button>

                            <button
                                type="button"
                                class="btn btn-xs btn-outline-secondary"
                                @click="filterPopup.show = false"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                </div>
                <button v-if="Number($parent.gate_in_packing_status)!==2" type="button" class="btn btn-xs btn-outline-success mt-3" style="float: left;" data-toggle="tooltip" 
                data-placement="top" title="" data-original-title="Add Additional" @click="addMoreRow()">
                    <i class="fa fa-plus-square"></i>
                </button>

                
            </div>
        </transition>
    </div>
</template>
<script>
export default {
    name: "CustomItem",
    props: {
        item: {
            type: Object,
            required: true
        },
        index: {
            type: Number,
            required: true
        }
    },
    data() {
        return {
            accItem: this.item,
            global_fields:true,
            error_msg: [],
            filterPopup: {
                show: false,
                title: '',
                column: null,
                search: '',
                top: 0,
                left: 0,
                tempSelected: [],
            },
        }
    },
    watch: {
        accItem: {
            deep: true,
            handler(newVal) {
                this.$emit('update:item', newVal); // updates parent instantly
            }
        },
    },
    computed:{
        totalPIQty()
        {
            return this.filteredSizeDetails.reduce((total,{pi_qty}) => Number(total) + Number(pi_qty||0),0);
        },
        totalPrevRcvQty()
        {
            return this.filteredSizeDetails.reduce((total,{prev_rcv_qty}) => Number(total) + Number(prev_rcv_qty||0),0);
        },
        totalRemainingQty()
        {
            return this.totalPIQty - this.totalPrevRcvQty;
        },
        totalRcvQty()
        {
            return this.filteredSizeDetails.reduce((total,{receive_qty}) => Number(total) + Number(receive_qty||0),0);
        },
        // total_pi_qty()
        // {
        //     const qty = this.accItem.size_details.reduce((total,{pi_qty}) => Number(total) + Number(pi_qty||0),0);
        //     this.accItem.total_pi_qty = qty;
        //     return qty;
        // },
        // total_receive_qty()
        // {
        //     const qty = this.accItem.size_details.reduce((total,{receive_qty}) => Number(total) + Number(receive_qty||0),0);
        //     this.accItem.total_receive_qty = qty;
        //     return qty;
        // },
        totalPIQtyAll() {
            return this.accItem.size_details.reduce((total, { pi_qty }) => {
                return Number(total) + Number(pi_qty || 0);
            }, 0);
        },
        totalReceiveQtyAll() {
            return this.accItem.size_details.reduce((total, { receive_qty }) => {
                return Number(total) + Number(receive_qty || 0);
            }, 0);
        },
        filteredColumnOptions() {
            if (!this.filterPopup.column) return [];

            const text = String(this.filterPopup.search || '').toLowerCase();

            return (this.filterPopup.column.options || []).filter(option => {
                return String(option.name || '').toLowerCase().includes(text);
            });
        },

        isAllColumnFilterSelected() {
            if (!this.filterPopup.column) return false;

            const optionIds = this.filteredColumnOptions.map(o => o.id);

            return optionIds.length > 0 &&
                optionIds.every(id =>
                    this.filterPopup.tempSelected.map(String).includes(String(id))
                );
        },

        filteredSizeDetails() {
            return this.accItem.size_details.filter(row => {
                return this.accItem.columns.every(column => {
                    if (!column.visible) return true;
                    if (!column.selected || column.selected.length === 0) return true;

                    return column.selected.map(String).includes(String(row[column.key]));
                });
            });
        }
    },
    created() {

    },
    methods: {
        syncReceiveTotal() {
            this.$set(this.accItem, 'total_pi_qty', this.totalPIQtyAll);
            this.$set(this.accItem, 'total_receive_qty', this.totalReceiveQtyAll);
            this.$emit('update:item', this.accItem);
        },
        resetColumnHide()
        {
            this.accItem.columns.forEach(col => {
                col.visible = false;
            });
        },
        setValueToDetails(column) {
            const value = column.global_value ?? null;

            this.filteredSizeDetails.forEach(row => {
                this.$set(row, column.key, value);
            });
        },
        // setValueToDetails(key,index)
        // {
        //     const value = this.accItem.columns[index].global_value ?? null;
        //     this.accItem.size_details.forEach(sd => {
        //         sd[key] = value;
        //     });
        // },
        addMoreRow() {
            if(this.accItem.size_details.length)
            {
                const original = this.accItem.size_details[0];
                const size_details = Object.fromEntries(
                    Object.entries(original).map(([key, value]) =>
                        [key, null]
                    )
                );
                this.accItem.size_details.push(size_details);
            }else{
                this.accItem.size_details.push({
                    import_child_pi_id: null,
                    import_child_item_details_id: null,
                    pi_size_details_id: null,
                    pi_zipper_details_id: null,
                    tape_id: null,
                    shade_id: null,
                    brand: null,
                    tex_id: null,
                    art_id: null,
                    clr_id: null,
                    cnt_id: null,
                    size_length:null,
                    size_name: null,
                    mr_product_size_name: null,
                    pi_qty: null,
                    receive_qty: null,
                    garments_qty: null,
                    consumption: null,
                    po_id: null,
                    size_id: null,
                    booking_details_id: null,
                    booking_zipper_details_id: null
                });
            }
            
        },
        async removeRow(index) {
            const row = this.filteredSizeDetails[index];
            if (!row) return;
            
            if (row.id) {
                if (!confirm('আপনি কি নিশ্চিত এই রো ডিলিট করতে চান? এই ডাটা সিস্টেমে সংরক্ষিত আছে, তাই একবার ডিলিট করলে এটি স্থায়ীভাবে মুছে যাবে এবং পরে আর পুনরুদ্ধার করা যাবে না।')) return;
                try {
                    const res = await axios.delete('/store_inventory/initial_inventory/delete-size-row', {
                        data: {
                            id: row.id
                        }
                    });

                    if (res.data.status !== 'success') {
                        $.notify(res.data.message || 'ডিলিট ব্যর্থ হয়েছে', 'error');
                        return;
                    }

                    $.notify(res.data.message || 'সফলভাবে ডিলিট হয়েছে', 'success');
                    const realIndex = this.accItem.size_details.findIndex(
                        item =>
                            item === row ||
                            (row.id && item.id === row.id)
                    );

                    if (realIndex > -1) {
                        this.accItem.size_details.splice(realIndex, 1);
                    }
                    this.syncReceiveTotal();

                } catch (error) {
                    console.log(error);
                    $.notify('আইটেমটি ডিলিট করা যায়নি', 'error');
                    return;
                }
            }else{
                if (!confirm('আপনি কি নিশ্চিত এই রো ডিলিট করতে চান?')) return;
                const realIndex = this.accItem.size_details.findIndex(
                    item =>
                        item === row ||
                        (row.id && item.id === row.id)
                );

                if (realIndex > -1) {
                    this.accItem.size_details.splice(realIndex, 1);
                }
                this.syncReceiveTotal();
            }

            
        },
        copyPIQty()
        {
            // if(this.$parent.fields.import_master_id)
            // {
            //     this.accItem.size_details.forEach(acc_item => {
            //         acc_item.receive_qty = Number(acc_item.pi_qty||0) - Number(acc_item.prev_rcv_qty||0);
            //     });
            // }else{
            //     this.accItem.size_details.forEach(acc_item => {
            //         acc_item.receive_qty = acc_item.pi_qty;
            //     });
            // }
            this.filteredSizeDetails.forEach(row => {
                const rcv_value = (
                    Number(row.pi_qty || 0) - Number(row.prev_rcv_qty || 0)
                ).toFixed(2);

                this.$set(row, 'receive_qty', rcv_value);
            });

            this.syncReceiveTotal();
            
        },
        getRef(name) {
            return Array.isArray(name) ? name[0] : name;
        },

        // ↓ or Enter → next row same column
        focusNext(type, i) {
            this.$nextTick(() => {
            const el = this.$refs[`${type}_${i + 1}_${this.index}`];
            if (el) this.getRef(el).focus();
            });
        },

        // ↑ → previous row same column
        focusPrev(type, i) {
            if (i === 0) return;
            this.$nextTick(() => {
            const el = this.$refs[`${type}_${i - 1}_${this.index}`];
            if (el) this.getRef(el).focus();
            });
        },

        // ← or → same row other column
        focusSameRow(type, i) {
            this.$nextTick(() => {
            const el = this.$refs[`${type}_${i}_${this.index}`];
            if (el) this.getRef(el).focus();
            });
        },

        openColumnFilterPopup(event, column) {
            this.filterPopup.show = true;
            this.filterPopup.title = `${column.title} Filter`;
            this.filterPopup.column = column;
            this.filterPopup.search = '';

            // copy existing selected values
            this.filterPopup.tempSelected = [...(column.selected || [])];

            const rect = event.target.getBoundingClientRect();
            this.filterPopup.top = rect.bottom + window.scrollY + 6;
            this.filterPopup.left = rect.left + window.scrollX - 180;
        },

        hasActiveColumnFilter(column) {
            return column.selected && column.selected.length > 0;
        },

        // isAllColumnFilterSelected() {
        //     const optionIds = this.filteredColumnOptions.map(o => o.id);

        //     return optionIds.length > 0 &&
        //         optionIds.every(id => this.filterPopup.tempSelected.includes(id));
        // },

        toggleAllColumnFilter() {
            const optionIds = this.filteredColumnOptions.map(o => o.id);

            const tempSelectedStrings = this.filterPopup.tempSelected.map(String);

            if (this.isAllColumnFilterSelected) {
                this.filterPopup.tempSelected = this.filterPopup.tempSelected.filter(
                    id => !optionIds.map(String).includes(String(id))
                );
            } else {
                this.filterPopup.tempSelected = Array.from(new Set([
                    ...this.filterPopup.tempSelected,
                    ...optionIds
                ]));
            }
        },

        applyColumnFilter() {
            if (!this.filterPopup.column) return;

            this.filterPopup.column.selected = [...this.filterPopup.tempSelected];

            this.filterPopup.show = false;
        },

        clearColumnFilter() {
            if (!this.filterPopup.column) return;

            this.filterPopup.tempSelected = [];
            this.filterPopup.column.selected = [];
            this.filterPopup.search = '';
        }

    }
}
</script>
<style scoped>
.form-control-sm {
    height: 30px !important;
    line-height: 30px !important;
}
.booking-card {
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.fade-enter-active,
.fade-leave-active {
  transition: all 0.3s ease;
}
.fade-enter,
.fade-leave-to {
  opacity: 0;
  max-height: 0;
}

.summary-info {
  font-size: 0.9rem;
}

@media (max-width: 768px) {
  .summary-info span {
    display: block;
    margin-right: 0 !important;
    margin-bottom: 2px;
  }
}
.card-header{
  background: #fff;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}

.modal {
  background: rgba(0, 0, 0, 0.4);
}
.modal-dialog {
  margin-top: 5%;
}
.border-dashed {
  border: 1px dashed #d8d8d8 !important;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #d8d8d8 !important;
}

.border-top-dashed{
  border-top: 1px dashed #d8d8d8 !important;
}
.table-success{
  background: #d7f3e3 !important;
}
.table-danger{
  background: #FFEBEE !important;
}
.table-info{
  background: #EDE7F6 !important;
}
.table-primary{
  background: #E0F7FA !important;
}
::v-deep .vs__dropdown-toggle {
  height: 30px !important;
  padding: 1px 0 4px !important;
}
::v-deep(.table-bordered .vs__dropdown-toggle) {
  height: 30px !important;
  padding: 1px 0 4px !important;
}

::v-deep(.table-bordered .vs__selected) {
  font-size: 10px !important;
}
::v-deep(.vs--disabled .vs__clear),
::v-deep(.vs--disabled .vs__dropdown-toggle),
::v-deep(.vs--disabled .vs__open-indicator),
::v-deep(.vs--disabled .vs__search),
::v-deep(.vs--disabled .vs__selected) {
  background-color: transparent !important;
}
.table-bordered input {font-size: 10.5px !important;min-width: 60px !important;height: 28px !important;}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
::v-deep .vs__selected {
    max-width: 150px !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #089bab;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 998;
    background: white;
}
/* dropdown toggle container */
::v-deep .vs__dropdown-toggle {
    overflow: hidden;
}

.pill-toggle {
  display: inline-flex;
  border-radius: 4px;
  background: #e7e7e7;
  cursor: pointer;
  overflow: hidden;
  font-size: 10px;
  color: #000;
}

.pill-toggle span {
  padding: 2px 7px;
  transition: 0.3s;
}

.pill-toggle span.active {
  background: #38c172;
  color: #fff;
}
.pill-toggle span.on {
  background: #38c172;
  color: #fff;
}
.pill-toggle span.off {
  background: #ff3632;
  color: #fff;
}
.column-filter-popup {
    position: fixed;
    z-index: 99999;
    width: 260px;
    font-size: 12px;
}

.cursor-pointer {
    cursor: pointer;
}
</style>