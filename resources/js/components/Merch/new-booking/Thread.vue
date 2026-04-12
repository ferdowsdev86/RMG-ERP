<template>
    <div class="card mb-5 booking-card border-dashed" :style="{ zIndex: Number(999) - Number(index) }">
        <!-- Header Row -->
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap border-bottom-dashed">
            
            <div class="d-flex align-items-center flex-wrap">
                <!-- Chevron -->
                <button type="button" class="btn btn-xs mr-2" style="padding: 3px 5px !important;"
                    @click="bookingItem.expand = !bookingItem.expand"
                    :class="bookingItem.expand ? 'btn-outline-danger' : 'btn-outline-success'">
                    <i :class="bookingItem.expand ? 'fa fa-chevron-up' : 'fa fa-chevron-down'"></i>
                </button>

                <!-- Summary Info -->
                <div class="summary-info d-flex flex-wrap align-items-center">
                    <span class="font-weight-bold mr-3">Item:</span>
                    <span class="mr-4 ">{{ bookingItem.item || '-' }}</span>

                    <span class="font-weight-bold mr-3">Order:</span>
                    <span class="mr-4 ">{{ bookingItem.order_code || '-' }}</span>

                    <span class="font-weight-bold mr-3">Style:</span>
                    <span class="mr-4 style_text" :title="bookingItem.stl_no || '-'">{{ bookingItem.stl_no || '-' }}</span>

                    <span class="font-weight-bold mr-3">Costing UOM:</span>
                    <span class="mr-4 ">{{ bookingItem.costing_uom || '-' }}</span>

                    <span class="font-weight-bold mr-3">Prev. Booking Value:</span>
                    <span class="mr-4 ">{{ bookingItem.booked_value || '0.00' }}</span>

                    <span class="font-weight-bold mr-3">Remaining Booking Value:</span>
                    <span :class="Number(bookingItem.remaining_value) === 0 ? 'text-danger' : 0">{{ bookingItem.remaining_value || '0.00' }}</span>
                </div>
            </div>

           <div>
              <b>Global Fields</b>
              <div class="pill-toggle mr-3" @click="global_fields = !global_fields">
                <span :class="{ active: !global_fields }">OFF</span>
                <span :class="{ active: global_fields }">ON</span>
              </div>
              <button type="button" class="btn btn-sm btn-outline-warning mr-3" @click="toggleFilterModal($event)"><i class="fa fa-filter"></i></button>
              <div v-if="showFilterModal" class="po-modal shadow rounded bg-white border position-absolute mt-2 p-2"
                  style="z-index: 999; width: 260px; right: 0;">
                  <!-- Search Box -->
                  <input type="search" class="form-control form-control-sm mb-2"  v-model="searchText" placeholder="Search Color" />

                  <!-- Select All -->
                  <div class="form-check text-left border-top-dashed pl-4">
                      <input type="checkbox" class="form-check-input" id="selectAll" v-model="selectAll" @change="toggleSelectAll" />
                      <label class="form-check-label font-weight-bold text-dark" for="selectAll">Select All</label>
                  </div>

                  <!-- PO List -->
                  <div style="max-height: 200px; overflow-y: auto;">
                      <div v-for="clr in filteredColors" :key="clr.clr_id"  class="form-check filter-option text-left pl-4">
                          <input type="checkbox" class="form-check-input" :id="'clr_'+clr.clr_id" v-model="selectedColors" :value="clr.clr_id">
                          <label class="form-check-label font-weight-bold text-dark" :id="'clr_'+clr.clr_id">{{ clr.clr_name || 'Additional' }}<span v-if="clr.clr_addt_name"> | {{ clr.clr_addt_name }}</span></label>
                      </div>
                  </div>

                  <!-- Close -->
                  <div class="text-right mt-2 border-top-dashed pt-2">
                      <button class="btn btn-sm btn-outline-success mr-3" @click="applyFilter"><i class="fa fa-check"></i>Apply</button>
                      <button class="btn btn-sm btn-outline-danger" @click="showFilterModal = false"><i class="fa fa-times"></i>Close</button>
                  </div>
              </div>
              <button type="button" class="btn btn-xs btn-outline-danger ml-auto" style="padding: 3px 5px !important;"
                  @click="$emit('delete', bookingItem)">
                  <i class="fa fa-trash"></i>
              </button>
            </div>
           
        </div>
        <transition name="fade">
            <div v-show="bookingItem.expand" class="card-body pt-3 pb-2">
                <div class="form-row">
                    <!-- Booking UOM -->
                    <div class="form-group col-md-2 col-12 has-float-label mb-3 has-required">
                        <v-select v-model="bookingItem.uom" :options="Object.values($parent.uoms)" label="name"
                            :reduce="uom => Number(uom.id)" @input="bookingItem.change_status = true" placeholder="Choose UOM..." id="uom"></v-select>
                        <label for="uom">Booking UOM</label>
                    </div>

                    <!-- Article -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3 has-required">
                        <v-select v-model="bookingItem.mr_article_id" :options="Object.values($parent.articles)"
                            label="name" :reduce="art => Number(art.id)" @input="bookingItem.change_status = true" placeholder="Choose Article..." id="mr_article_id">
                        </v-select>
                        <label for="mr_article_id">Article</label>
                    </div>

                    <!-- Remarks -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3">
                        <input type="text" v-model="bookingItem.remarks" @input="bookingItem.change_status = true" class="form-control form-control-sm" id="remarks"
                            placeholder="Enter Remarks...">
                        <label for="remarks">Remarks</label>
                    </div>

                    <!-- Upload Button -->
                    <div class="form-group col-md-2 col-12 mb-3 d-flex justify-content-center align-items-center text-md-right" v-if="!$parent.fields.hasOwnProperty('pi_no')">
                        <button type="button" class="btn btn-outline-primary btn-sm" @click="$emit('open-upload', bookingItem)" title="Upload File">
                            <i class="fa fa-cloud-upload"></i>
                        </button>
                        <span class="ml-2">{{ bookingItem.uploadedFiles ? bookingItem.uploadedFiles.length : 0 }} file(s) uploaded</span>
                    </div>

                </div>
                <div class="col-md-12" v-if="error_msg.length">
                  <ol class="pl-4">
                    <li v-for="(msg,i) in error_msg" class="text-danger font-weight-bold"> {{ msg }}</li>
                  </ol>
                </div>
                <div class="col-md-12 my-scroll px-0 pb-2">
                    <table class="table table-sm table-bordered w-100">
                        <thead class="text-center">
                            <tr class="text-center sticky-head bg-primary">
                              <th></th>
                              <th>Garments <br>Qty</th>
                             
                              <th>Shade</th>
                              <template v-if="[68,196].includes(Number($parent.fields.mr_buyer_b_id))">
                              <th>Remarks</th>
                              </template>
                               <th>Brand</th>
                              <th>Tex</th>
                              <th>Consumption <br>(Meter)</th>
                              <th>Extra (%)</th>
                              <th>Unit Price</th>
                              <th>Required <br>Cone Qty</th>
                              <th>Stock Available<br> Cone Qty</th>
                              <th>Stock <br>Adjusted Qty</th>
                              <th>Actual <br>Booking Qty</th>
                              <th>Value</th>
                              <th>Stitch Position</th>
                              <template v-if="![68,196].includes(Number($parent.fields.mr_buyer_b_id))">
                              <th>Remarks</th>
                              </template>
                          </tr>
                          <tr v-show="global_fields" class="table-success">
                            <td colspan="2"></td>
                           
                            <td></td>
                            <td v-if="[68,196].includes(Number($parent.fields.mr_buyer_b_id))">
                              <input type="text" v-model="remarks" @input="setGlobalRemarks()" class="form-control text-left bg-white"></input>
                            </td>
                             <td class="text-center" style="background: #dfffdf;border-right: 1px solid white;">
                              <v-select v-model="brand" :options="Object.values($parent.brands)" label="name"
                                  :reduce="(brand) => Number(brand.id)" @input="setGlobalBrand()"
                                  placeholder="Choose Brand..."
                                  style="width:100px;background:white;">
                              </v-select>
                            </td>
                             <td></td>
                            <td>
                              <input type="text" v-model="unit_consumption" @input="setGlobalUnitConsumption()" class="form-control text-right bg-white"></input>
                            </td>
                            <td>
                              <input type="text" v-model="extra_pct" @input="setGlobalExtraPct()" class="form-control text-center bg-white"></input>
                            </td>
                            <td colspan="6"></td>
                            <td>
                              <input type="text" v-model="stitch_position" @input="setGlobalStitchPosition()" class="form-control text-left bg-white"></input>
                            </td>
                            <td v-if="![68,196].includes(Number($parent.fields.mr_buyer_b_id))">
                              <input type="text" v-model="remarks" @input="setGlobalRemarks()" class="form-control text-left bg-white"></input>
                            </td>
                          </tr>
                        </thead>
                        <tbody>
                          <template v-for="(color,c) in bookingItem.booking_data">
                            <template v-if="color.checked">
                              <tr>
                                <td>
                                  <button type="button" class="btn btn-xs mr-2" style="padding: 3px 5px !important;"
                                        @click="color.expand = !color.expand"
                                        :class="color.expand ? 'btn-outline-danger' : 'btn-outline-success'">
                                        <i :class="color.expand ? 'fa fa-angle-up' : 'fa fa-angle-down'"></i>
                                    </button>
                                </td>
                                <td style="white-space: nowrap;" colspan="14">
                                  <strong class="text-primary" style="font-size: 13px !important;">Color: {{ color.color_text || 'Additional' }}</strong> <b class="text-danger" v-if="color.error_msg">({{ color.error_msg }})</b>
                                </td>
                              </tr>
                              <template v-for="(shade,s) in color.shades">
                                <template v-for="(tex, t) in Object.values(shade.texes)">
                                  <tr :key="`${c}_${s}_${t}`" v-show="color.expand">
                                    <td v-if="s===0&&t===0" :rowspan="colorRowspan(color)" :style="colorRowspan(color) > 1 ? 'vertical-align: top;' : ''"></td>
                                    <td v-if="s===0&&t===0" :rowspan="colorRowspan(color)" :style="colorRowspan(color) > 1 ? 'vertical-align: top;' : ''" class="text-center">
                                        
                                      <input type="number" v-model.number="color.garments_qty" @input="gmtCalculation(color)" :id="`garment_qty_${c+'_'+s+'_'+t}`" style="width: 100px;" class="form-control form-control-sm text-center">
                                        
                                    </td>
                                   
                                    <td v-if="t===0" :rowspan="shade.texes.length" :style="shade.texes.length > 1 ? 'vertical-align: top;position: relative;' : 'position: relative;'">
                                        <button type="button" class="btn btn-sm btn-outline-success add-more-icon" v-if="s === 0" :disabled="Number(color.garments_qty) <= 0" @click="addShade(color)">
                                            <i class="fa fa-plus-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger add-more-icon" v-if="s !== 0"  @click="removeShade(color,s)">
                                            <i class="fa fa-minus-square"></i>
                                        </button>
                                        <v-select v-model="shade.shade_id" :disabled="Number(color.garments_qty) <= 0" :options="Object.values($parent.shades)"
                                            label="name" :reduce="shade => Number(shade.id)"  @input="bookingItem.change_status = true"
                                            placeholder="Choose Shade..." :id="`item-thread-shade-${c+'_'+s+'_'+t}`"
                                            style="width:100px;background:white;margin-left: 30px;">
                                        </v-select>
                                    </td>
                                    <template v-if="[68,196].includes(Number($parent.fields.mr_buyer_b_id))">
                                    <td v-if="t===0" :rowspan="shade.texes.length" :style="shade.texes.length > 1 ? 'vertical-align: top;position: relative;' : 'position: relative;'">
                                      <input type="text" v-model.trim="shade.remarks"  @input="bookingItem.change_status = true" style="width: 100px !important;"  autocomplete="off" :id="`shade_remarks_${c+'_'+s+'_'+t}`" class="form-control form-control-sm text-center">
                                    </td>
                                    </template>
                                     <td  class="text-center">
                                        <v-select v-model="tex.brand" :disabled="Number(color.garments_qty) <= 0" :options="Object.values($parent.brands)" label="name"
                                        :reduce="(brand) => Number(brand.id)"  @input="bookingItem.change_status = true"
                                        placeholder="Choose Brand..." :id="`item-thread-brand-${c+'_'+s+'_'+t}`"
                                        style="width:100px;background:white;">
                                        </v-select>
                                    </td>
                                    <td style="position: relative;">

                                        <button type="button" class="btn btn-sm btn-outline-success add-more-icon" v-if="t === 0" :disabled="Number(color.garments_qty) <= 0" @click="addTex(shade)">
                                            <i class="fa fa-plus-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger add-more-icon" v-if="t !== 0"  @click="removeTex(shade,t)">
                                            <i class="fa fa-minus-square"></i>
                                        </button>
                                        <v-select v-model="tex.tex_id" :disabled="tex.brand && Number(color.garments_qty) > 0 ? false : true" :options="Object.values($parent.texes)" label="tex_length"
                                        :reduce="(tx) => Number(tx.id)" @input="setTexData(color,tex,shade)"
                                        placeholder="Choose Tex..." :id="`item-tex-${c+'_'+s+'_'+t}`"
                                        style="min-width: 150px;background:white;margin:0 30px;">

                                        </v-select>
                                        <button type="button" class="btn btn-sm btn-warning add-more-icon" data-toggle="tooltip" :disabled="tex.tex_id && Number(color.garments_qty) > 0 ? false : true" data-placement="top"
                                        title="" data-original-title="Clone Tex" @click="cloneTex(shade,tex)" style="position: absolute;top: 4px;left: 230px;">
                                            <i class="fa fa-clone"></i>
                                        </button>
                                    </td>
                                    
                                    <td>
                                        <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.unit_consumption" @input="setTexUnitConsumption(color,tex)" class="form-control text-right bg-white form-control-sm"
                                                :id="`item-unit-consumption_${c+'_'+s+'_'+t}`">
                                    </td>
                                    <td>
                                        <input type="text" :disabled="tex.tex_id && tex.unit_consumption ? false: true" v-model="tex.percentage" @input="setTexPercentage(color,tex)" class="form-control text-center bg-white form-control-sm"
                                                :id="`item-percentage_${c+'_'+s+'_'+t}`" style="width: 60px;" autocomplete="off">
                                    </td>
                                    <td>
                                        <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.price" @input="setTexPrice(tex)" class="form-control text-right bg-white form-control-sm"
                                                :id="`item-price_${c+'_'+s+'_'+t}`" style="width: 60px;" autocomplete="off">
                                    </td>
                                    <td class="text-center table-primary">{{ tex.required_qty }}</td>
                                    <td class="text-center" :class="Number(tex.stock_qty) > 0 ? 'table-success' : ''">{{ tex.stock_qty }}</td>
                                    <td>
                                        <input type="text" :disabled="tex.tex_id && tex.unit_consumption && Number(tex.stock_qty) > 0 ? false: true" v-model="tex.stock_booking_qty" @input="stockBookingQty(tex,shade)" class="form-control text-center bg-white form-control-sm"
                                                :id="`stock_booking_qty_${c+'_'+s+'_'+t}`" style="width: 80px;" autocomplete="off">
                                    </td>
                                    <td class="table-warning">
                                        <input type="text" :disabled="tex.tex_id && tex.unit_consumption ? false: true" v-model="tex.booking_qty" @input="setTexQty(tex)" class="form-control text-center bg-white form-control-sm"
                                                :id="`item-req-qty_${c+'_'+s+'_'+t}`" style="width: 80px;" autocomplete="off">
                                    </td>
                                    <td class="text-right table-info">{{ tex.total_value }}</td>
                                    <td>
                                        <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.stitch_position" @input="bookingItem.change_status = true" class="form-control text-left bg-white form-control-sm"
                                        :id="`stitch_position_${c+'_'+s+'_'+t}`" style="width:100px !important;" autocomplete="off">
                                    </td>
                                    <template v-if="![68,196].includes(Number($parent.fields.mr_buyer_b_id))">
                                    <td>
                                        <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.remarks" @input="bookingItem.change_status = true"  class="form-control text-left bg-white form-control-sm"
                                        :id="`remarks_${c+'_'+s+'_'+t}`" style="width:100px !important;" autocomplete="off">
                                    </td>
                                    </template>
                                  </tr>
                                </template>
                              </template>
                            </template>
                          </template>
                        </tbody>
                        <tfoot>
                          <tr class="text-center">
                            <th>
                                
                                <span style="float:right;" :style="[68,196].includes(Number($parent.fields.mr_buyer_b_id)) ? 'margin-top:4px' : ''">Total</span>
                            </th>
                            
                            <th class="text-center">{{bookingItem.total_garments_qty }}</th>
                            <th></th>
                            <th :colspan="![68,196].includes(Number($parent.fields.mr_buyer_b_id)) ? 5 : 6"></th>
                            <th class="text-center">{{ bookingItem.total_booking_required_qty }}</th>
                            <th></th>
                            <th class="text-center">{{ total_stock_adjusted_qty() }}</th>
                            <th class="text-center">{{ bookingItem.total_booking_qty }}</th>
                            <th class="text-right">{{ bookingItem.total_booking_value }}</th>
                            <template v-if="![68,196].includes(Number($parent.fields.mr_buyer_b_id))"><th></th></template>
                          </tr>
                        </tfoot>
                    </table>
                </div>
                <button v-if="[68,196].includes(Number($parent.fields.mr_buyer_b_id))" type="button" class="btn btn-sm btn-outline-success" style="float: left;" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Additional" @click="addMoreRow()">
                                    <i class="fa fa-plus-square"></i>
                                </button>
            </div>
        </transition>
    </div>
</template>
<script>
export default {
    name: "Thread",
    props: {
        item: {
            type: Object,
            required: true
        },
        index: {
            type: Number,
            required: true
        },
        threadStockData:Object,
        usedThreadStock:Object
    },
    data() {
        return {
          bookingItem: this.item,
          showUploadModal: false,
          showStock:false,
          useStock:false,
          showFilterModal:false,
          searchText: "",
          selectAll: false,
          selectedColors: [],
          remarks:null,
          brand:null,
          unit_consumption:null,
          extra_pct:null,
          stitch_position:null,
          global_fields: false,
          allStockData:[],
          gstar_range:[
            {min:1,max:500,pct:0.35},
            {min:501,max:1000,pct:0.25},
            {min:1001,max:2000,pct:0.22},
            {min:2001,max:3000,pct:0.20},
            {min:3001,max:5000,pct:0.18},
            {min:5001,max:null,pct:0.18},
          ],
          error_msg:[]
        }
    },
    watch: {
        bookingItem: {
            deep: true,
            handler(newVal) {
              this.$emit('update:item', newVal); // updates parent instantly
            }
        },
        filteredColors() {
          if (this.selectedColors.length !== this.filteredColors.length) {
            this.selectAll = false;
          }
        },
        usedThreadStock: {
          deep: true,
          handler() {
            this.calculateAll();
          }
        }
    },
    created() {
      setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
      if([68,196].includes(Number(this.$parent.fields.mr_buyer_b_id)) && !this.bookingItem.hasOwnProperty('booking_id')){
        this.addMoreRow(true);
      }
      this.calculateAll();
    },
    methods: {
      toggleFilterModal() {
          this.showFilterModal = !this.showFilterModal;
          this.selectedColors = [];
          if(this.showFilterModal)
          {
            this.bookingItem.booking_data.forEach(clr => {
              if(clr.checked)
              {
                this.selectedColors.push(clr.clr_id);
              }
            });
          }
      },
      //Select All PO
      toggleSelectAll() {
        if (this.selectAll) {
          this.selectedColors = this.filteredColors.map(clr => clr.clr_id);
          this.selectAll = this.selectedColors.length !== this.filteredColors.length ? false : true;
        } else {
          this.selectedColors = [];
        }
      },
      //Filter PO Wise Data
      applyFilter() {
        this.showFilterModal = false;
        this.bookingItem.booking_data.forEach(clr => {
          clr.checked = this.selectedColors.includes(clr.clr_id) ? true : false;
        });
        this.bookingItem.change_status = true;
      },
      colorRowspan(color)
      {
        return color.shades.flatMap(shade => shade.texes).length;
      },

      addMoreRow(oldValue=false){
        let color = {}
        if([68,196].includes(Number(this.$parent.fields.mr_buyer_b_id))){
          
          if (oldValue) {
            for (let inx = 0; inx < this.bookingItem.booking_data.length; inx++) {
              if (this.bookingItem.booking_data[inx].clr_id && this.bookingItem.booking_data[inx].additional_shades[0]?.shade_id && this.bookingItem.booking_data[inx].checked) {
                  color = JSON.parse(JSON.stringify(this.bookingItem.booking_data[inx]));
                  break;
              }
            }
            if(Object.keys(color).length) {
              color.additional_shades.forEach(shade => {
                shade.texes.forEach(tex => {
                  tex.required_qty = null;
                  tex.booking_qty = null;
                  tex.stock_booking_qty = null;
                  tex.total_value = null;
                  tex.stock_data = [];
                });
              });
              this.bookingItem.booking_data.push(this.blankColorObject(color.additional_shades));
            }
          }else{
            for (let inx = 0; inx < this.bookingItem.booking_data.length; inx++) {
              if (this.bookingItem.booking_data[inx].clr_id && this.bookingItem.booking_data[inx].shades[0]?.shade_id && this.bookingItem.booking_data[inx].checked) {
                  color = JSON.parse(JSON.stringify(this.bookingItem.booking_data[inx]));
                  break;
              }
            }
            if(Object.keys(color).length) {
              color.shades.forEach(shade => {
                shade.texes.forEach(tex => {
                  tex.required_qty = null;
                  tex.booking_qty = null;
                  tex.stock_booking_qty = null;
                  tex.total_value = null;
                  tex.stock_data = [];
                });
              });
              this.bookingItem.booking_data.push(this.blankColorObject(color.shades));
            }
            
          }
          this.bookingItem.change_status = true;
        }
      },
      blankColorObject(shades)
      {
        return {
          po_id          : null,
          po_no          : null,
          clr_id         : null,
          clr_name       : null,
          clr_addt_name  : null,
          color_text     : null,
          po_text        : null,
          garments_qty   : null,
          unit_price     : null,
          total_price    : null,
          checked        : true,
          shades         : shades,    
          additional_shades : [],
          required_qty   : null,
          booked_qty     : null,
          booking_qty    : null,
          booking_value  : null,
          expand         : true,
          po_info        : null,
          clr_info       : null,
        }
      },
      setGlobalRemarks(){
        this.bookingItem.booking_data.forEach(clr => {
          if(clr.checked)
          {
            clr.shades.forEach(shade => {
              if([68,196].includes(Number(this.$parent.fields.mr_buyer_b_id)))
              {
                shade.remarks = this.remarks;
              }else{
                shade.texes.forEach(tex => {
                  tex.remarks = this.remarks;
                });
              }
              
            });
          }
        });
        this.bookingItem.change_status = true;
      },
      setGlobalBrand(){
        this.bookingItem.booking_data.forEach(clr => {
          if(clr.checked)
          {
            clr.shades.forEach(shade => {
              shade.texes.forEach(tex => {
                tex.brand = this.brand;
              });
            });
          }
        });
        this.bookingItem.change_status = true;
      },
      
      setGlobalUnitConsumption(){
        this.bookingItem.booking_data.forEach(color => {
          if(color.checked)
          {
            color.shades.forEach(shade => {
              shade.texes.forEach(tex => {
                tex.unit_consumption = Number(this.unit_consumption||0);
                this.texRowCalculation(color,tex);
              });
            });
          }
        });
        this.bookingItem.change_status = true;
      },
      setGlobalExtraPct(){
        this.bookingItem.booking_data.forEach(color => {
          if(color.checked)
          {
            color.shades.forEach(shade => {
              shade.texes.forEach(tex => {
                tex.percentage = Number(this.extra_pct||0);
                this.texRowCalculation(color,tex);
              });
            });
          }
        });
        this.bookingItem.change_status = true;
      },
      setGlobalStitchPosition(){
        this.bookingItem.booking_data.forEach(clr => {
          if(clr.checked)
          {
            clr.shades.forEach(shade => {
              shade.texes.forEach(tex => {
                tex.stitch_position = this.stitch_position;
              });
            });
          }
        });
        this.bookingItem.change_status = true;
      },
      addShade(color){
        color.shades.push({
          shade_id:null,
          remarks:[68,196].includes(Number(this.$parent.fields.mr_buyer_b_id)) ? this.remarks : null,
          texes: [{
            brand               :this.brand,
            tex_id              :null,
            length              :null,
            unit_consumption    :this.unit_consumption,
            stitch_position     :this.stitch_position,
            percentage          :this.extra_pct,
            required_qty        :null,
            booked_qty          :null,
            booking_qty         :null,
            extra_qty           :null,
            price               :null,
            total_value         :null,
            stock_data          :[],
            stock_qty           :null,
            stock_booking_qty   :null,
            remarks             : ![68,196].includes(Number(this.$parent.fields.mr_buyer_b_id)) ? this.remarks : null
          }]
        });
        this.bookingItem.change_status = true;
      },
      removeShade(color,intex){
        if(confirm("Are you sure to remove this shade?"))
        {
          color.shades.splice(intex,1);
          this.bookingItem.change_status = true;
          this.calculateAll();
        }
      },
      addTex(shade){
        shade.texes.push({
          brand               :this.brand,
          tex_id              :null,
          length              :null,
          unit_consumption    :this.unit_consumption,
          stitch_position     :this.stitch_position,
          percentage          :this.extra_pct,
          required_qty        :null,
          booked_qty          :null,
          booking_qty         :null,
          extra_qty           :null,
          price               :null,
          total_value         :null,
          stock_data          :[],
          stock_qty           :null,
          stock_booking_qty   :null,
          remarks             : ![68,196].includes(Number(this.$parent.fields.mr_buyer_b_id)) ? this.remarks : null
        });
        this.bookingItem.change_status = true;
      },
      removeTex(shade,index){
        if(confirm("Are you sure to remove this tex?"))
        {
          shade.texes.splice(index, 1);
          this.bookingItem.change_status = true;
          this.calculateAll();
        }
      },
      cloneTex(shade,tex){
        let clone_tex = JSON.parse(JSON.stringify(tex));
        clone_tex.tex_id = null;
        clone_tex.booking_qty = null;
        clone_tex.stock_qty = null;
        clone_tex.stock_booking_qty = null;
        clone_tex.total_value = null;
        shade.texes.push(clone_tex);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },

      texRowCalculation(color,tex)
      {
        let qty = parseFloat(color.garments_qty||0);
        const bk_qty = parseInt(tex.length) > 0 ? ((parseFloat(qty) * parseFloat(tex.unit_consumption||0)) / parseInt(tex.length)) : 0;
        
        tex.required_qty = Number(bk_qty) < 1 && Number(bk_qty) > 0 ? 1 : Math.round(bk_qty);

        if(Number(tex.percentage) > 0)
        {
          let extra_qty = parseFloat(tex.required_qty) * (parseFloat(tex.percentage)/100);
          extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
          tex.required_qty = parseFloat(tex.required_qty) + parseFloat(extra_qty);
          tex.extra_qty = extra_qty;
        }
        tex.booking_qty  = parseFloat(tex.required_qty) - parseFloat(tex.stock_booking_qty||0);
        tex.total_value = (parseFloat(tex.booking_qty) * parseFloat(tex.price||0)).toFixed(2);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      setTexUnitConsumption(color,tex){
        if(Number(tex.unit_consumption) < 0)
        {
          tex.unit_consumption = null;
          $.notify("Unit consumption must be greater than zero","error");
        }
        this.texRowCalculation(color,tex);
      },
      setTexPercentage(color,tex){
        if(Number(tex.percentage) < 0)
        {
          tex.percentage = null;
          $.notify("Percentage must be greater than zero","error");
        }
        this.texRowCalculation(color,tex);
      },
      setTexPrice(tex){
        if(Number(tex.price) < 0)
        {
          tex.price = null;
          $.notify("Price must be greater than zero","error");
        }
        tex.total_value = (parseFloat(tex.booking_qty||0) * parseFloat(tex.price||0)).toFixed(2);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      setTexQty(tex){
        if(Number(tex.booking_qty) < 0)
        {
          tex.booking_qty = null;
          $.notify("Booking qty must be greater than zero","error");
        }
        tex.total_value = (parseFloat(tex.booking_qty||0) * parseFloat(tex.price||0)).toFixed(2);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      stockBookingQty(tex, shade){

        if(!tex.tex_id || !tex.brand) return;

        if(Number(tex.stock_booking_qty) > Number(tex.stock_qty)){
            tex.stock_booking_qty = null;
            $.notify("Stock not available","error");
        }

        tex.booking_qty =
            Number(tex.required_qty || 0) -
            Number(tex.stock_booking_qty || 0);

        tex.total_value =
            (Number(tex.booking_qty) * Number(tex.price || 0)).toFixed(2);

        this.bookingItem.change_status = true;

                // send updated item to parent
        this.$emit("update:item", this.bookingItem);

        // wait for parent computed to refresh
        this.$nextTick(() => {
          this.calculateAll();
        });
      },
      setTexData(color,tex,shade){
        // const texData = Object.values(this.$parent.texes).find(tx => Number(tx.id) === Number(tex.tex_id));
        const texData = this.$parent.texMap?.[tex.tex_id];
        tex.unit_consumption = tex.unit_consumption ? tex.unit_consumption : '';
        tex.length = texData?.length || null;
        tex.price = Number(this.bookingItem.mr_cat_item_id) == 632 ? parseFloat(texData?.dcore_price||0) : parseFloat(texData?.price||0);
      
        if(tex.unit_consumption > 0)
        {
            this.setTexUnitConsumption(color,tex);
        }
        this.bookingItem.change_status = true;
        // send updated item to parent
        this.$emit("update:item", this.bookingItem);

        // wait for parent computed to refresh
        this.$nextTick(() => {
          this.calculateAll();
        });
      },
      calculateAll(){

        let [
          total_garments_qty,
          total_booking_required_qty,
          total_booking_qty,
          total_booking_value,
          total_booking_consumption,
          total_tex
        ] = [0,0,0,0,0,0];

        let usedStock = {};

        this.bookingItem.booking_data.forEach((clr) => {

          if(!clr.checked) return;

          total_garments_qty += clr.clr_id ? parseFloat(clr.garments_qty||0) : 0;

          clr.required_qty = 0;
          clr.booking_qty = 0;
          clr.booking_value = 0;

          clr.shades.forEach((shade)=>{

            shade.texes.forEach((tex)=>{

              if(!tex.tex_id) return;
              total_tex++;
              total_booking_required_qty += parseFloat(tex.required_qty||0);
              total_booking_qty += parseFloat(tex.booking_qty||0);
              total_booking_value += parseFloat(tex.total_value||0);
              total_booking_consumption += parseFloat(tex.unit_consumption||0);

              clr.required_qty += parseFloat(tex.required_qty||0);
              clr.booking_qty += parseFloat(tex.booking_qty||0);
              clr.booking_value += parseFloat(tex.total_value||0);

              // --- GLOBAL STOCK CALCULATION ---
          const key = `${shade.shade_id}_${tex.tex_id}_${tex.brand}`;

          const mainStock = this.threadStockData?.[key]?.stock_qty || 0;
          const totalUsed = this.usedThreadStock?.[key] || 0;
          const currentRowUsed = Number(tex.stock_booking_qty || 0);

          tex.stock_qty = Math.max(0, mainStock - (totalUsed - currentRowUsed));

            });

          });

        });

        this.bookingItem.total_garments_qty = parseInt(total_garments_qty);
        this.bookingItem.total_booking_required_qty = parseInt(total_booking_required_qty);
        this.bookingItem.total_booking_qty  = parseInt(total_booking_qty);
        this.bookingItem.total_booking_value = parseFloat(total_booking_value).toFixed(2);

        this.bookingItem.total_booking_price =
          total_booking_qty > 0
            ? parseFloat(total_booking_value/total_booking_qty).toFixed(2)
            : 0;

        this.bookingItem.total_booking_consumption =
          total_tex > 0
            ? parseFloat(total_booking_consumption/total_tex).toFixed(4)
            : 0;
            this.error_msg = [];
              if (parseFloat(this.bookingItem.total_garments_qty) > parseFloat(this.bookingItem.garments_qty)) {
                this.error_msg.push("Booking garments quantity must less than or equal to order garments quantity!");
              } 
              if (parseFloat(this.bookingItem.total_booking_value) > (parseFloat(this.bookingItem.remaining_value)+1)) {
                this.error_msg.push("Booking value must less than or equal to remaining value!");
              } 
      },
      // calculateAll()
      // {
      //   let [total_garments_qty,total_booking_required_qty,total_booking_qty,total_booking_value,total_booking_consumption,total_tex] = [0,0,0,0,0,0];

      //   let usedStock = {};
      //   this.bookingItem.booking_data.forEach((clr) => {
      //     if (clr.checked) {
      //       total_garments_qty += clr.clr_id ? parseFloat(clr.garments_qty||0) : 0; 
      //       clr.required_qty = 0;
      //       clr.booking_qty = 0;
      //       clr.booking_value = 0;
      //       Object.values(clr.shades).forEach((shade) => {
      //         Object.values(shade.texes).forEach((tex) => {
      //           if(tex.tex_id){
      //             total_tex++;
      //             total_booking_required_qty += parseFloat(tex.required_qty||0);
      //             total_booking_qty  += parseFloat(tex.booking_qty||0);
      //             total_booking_value += parseFloat(tex.total_value||0);
      //             total_booking_consumption += parseFloat(tex.unit_consumption||0);

      //             clr.required_qty += parseFloat(tex.required_qty||0);
      //             clr.booking_qty += parseFloat(tex.booking_qty||0);
      //             clr.booking_value += parseFloat(tex.total_value||0);

      //             const key = `${shade.shade_id}_${tex.tex_id}_${tex.brand}`;
      //             const mainStock = this.threadStockData?.[key]?.stock_qty || 0;
      //             const totalUsed = this.usedThreadStock?.[key] || 0;
      //             const currentRowUsed = Number(tex.stock_booking_qty || 0);
      //             tex.stock_qty = Math.max(0, mainStock - (totalUsed - currentRowUsed));

      //           }
      //         });
      //       });
      //     }
      //   });

      //   this.bookingItem.total_garments_qty = parseInt(total_garments_qty);
      //   this.bookingItem.total_booking_required_qty = parseInt(total_booking_required_qty);
      //   this.bookingItem.total_booking_qty  = parseInt(total_booking_qty);
      //   this.bookingItem.total_booking_value        = parseFloat(total_booking_value).toFixed(2);
      //   this.bookingItem.total_booking_price        = parseFloat(total_booking_value/total_booking_qty).toFixed(2);
      //   this.bookingItem.total_booking_consumption = Number(total_tex) > 0 ? parseFloat(total_booking_consumption/total_tex).toFixed(4) : 0;
      //   this.error_msg = [];
      //   if (parseFloat(this.bookingItem.total_garments_qty) > parseFloat(this.bookingItem.garments_qty)) {
      //     this.error_msg.push("Booking garments quantity must less than or equal to order garments quantity!");
      //   } 
      //   if (parseFloat(this.bookingItem.total_booking_value) > (parseFloat(this.bookingItem.remaining_value)+1)) {
      //     this.error_msg.push("Booking value must less than or equal to remaining value!");
      //   } 
      // },
      total_stock_adjusted_qty(){
        let total_stock_adjusted_qty = 0;
        this.bookingItem.booking_data.forEach(clr => {
          if(clr.checked)
          {
            clr.shades.forEach(shade => {
              shade.texes.forEach(tex => {
                total_stock_adjusted_qty += parseFloat(tex.stock_booking_qty||0);
              });
            });
          }
        });
        return total_stock_adjusted_qty;
      },
      gmtCalculation(color)
      {
        // let stock_data = JSON.parse(JSON.stringify(this.allStockData));
        if (color.checked) {
          Object.values(color.shades).forEach((shade) => {
            Object.values(shade.texes).forEach((tex) => {
              if(tex.tex_id){
                this.texRowCalculation(color,tex);
                // let stock = stock_data?.[`${shade.shade_id}_${tex.tex_id}_${tex.brand}`] || [];
                // const stock_qty = stock?.stock_qty || 0;
                // tex.stock_qty = stock_qty;
                // tex.stock_data = stock?.stock_data || [];
                // if(parseFloat(stock_qty) > 0 && parseFloat(tex.stock_booking_qty) > 0)
                // {
                //     stock_data[`${shade.shade_id}_${tex.tex_id}_${tex.brand}`].stock_qty = parseFloat(stock_qty) - parseFloat(tex.stock_booking_qty);
                // }
              }
            });
          });
        }
        this.bookingItem.change_status = true;
        this.calculateAll();
      },

      addNewLine(text){
          // Split the invoices string by ', '
          let parts = text.split(',');

          // Define the threshold for new line insertion
          // let threshold = containsMBLorHBL ? 2 : 3;
          let threshold = 2;

          // Join the parts array, adding a newline after every threshold element
          let result = parts.reduce((acc, cur, index) => {
          // Add current part to the accumulator
            acc += cur.trim();

            // Add newline after every threshold element
            if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                acc += '<br>';
            } else {
                acc += ',';
            }

            return acc;
          }, '');

          return result.replace(/,$/, '');
      }
    },
    computed:{
      filteredColors() {
        if(this.bookingItem.booking_data.length === 0) return [];
        const text = this.searchText.toLowerCase();
        return this.bookingItem.booking_data.filter(clr => !clr.clr_id || clr.clr_id.toLowerCase().includes(text));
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
table th{vertical-align: middle !important;}
table th,table td{font-size: 10.5px !important;}

.add-more-icon {
    position: absolute;
    top: 4px;
    left: 3px;
    padding: 0.12rem 0.3rem !important;
}

.sticky-head{
    position: sticky;
    top: 0;
    background: #089bab;
}
.sticky-head2{
    position: sticky;
    top: 50px;
    background: #dfffdf;
    z-index: 999;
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
::v-deep .vs__selected {
    max-width: 150px !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
.table-bordered input {font-size: 10.5px !important;width: 60px !important;height: 25px !important;}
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
.style_text{
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 125px;
    white-space: nowrap;
}
</style>