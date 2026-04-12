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
                    <span class="mr-4 ">{{ bookingItem.stl_no || '-' }}</span>

                    <span class="font-weight-bold mr-3">Booking No:</span>
                    <span class="mr-4 ">{{ bookingItem.mr_booking_id.join(', ') || '-' }}</span>
                </div>
            </div>

           <div>
              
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
                          <label class="form-check-label font-weight-bold text-dark" :id="'clr_'+clr.clr_id">{{ clr.clr_name }}<span v-if="clr.clr_addt_name"> | {{ clr.clr_addt_name }}</span></label>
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
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <input type="text" class="form-control" :value="$parent.uoms[bookingItem.uom]?.name || '-'" readonly>
                        <label for="uom">UOM</label>
                    </div>
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <input type="text" class="form-control" :value="bookingItem.art_name || '-'" readonly>
                        <label for="uom">Article</label>
                    </div>
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <input type="text" class="form-control" :value="bookingItem.lc_contract_no || '-'" readonly>
                        <label for="uom">Contract No.</label>
                    </div>
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <input type="text" class="form-control" v-model="bookingItem.hs_code">
                        <label for="uom">H.S. Code</label>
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
                              <template v-if="Number(bookingItem.thread_library_type) === 1">
                              <th>Remarks</th>
                              </template>
                              <th>Brand</th>
                              <th>Tex</th>
                              <th>Consumption <br>(Meter)</th>
                              <th>Unit Price</th>
                              <th>Booking Qty</th>
                              <th>PI Qty</th>
                              <th>Value</th>
                              <th>Stitch Position</th>
                              <template v-if="Number(bookingItem.thread_library_type) !== 1">
                              <th>Remarks</th>
                              </template>
                          </tr>
                        </thead>
                        <tbody>
                          <template v-for="(color,c) in bookingItem.pi_data">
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
                                  <strong class="text-primary" style="font-size: 13px !important;">Color: {{ color.color_text }}</strong> 
                                </td>
                              </tr>
                              <template v-for="(shade,s) in color.shades">
                                <template v-for="(tex, t) in Object.values(shade.texes)">
                                  <tr :key="`${c}_${s}_${t}`" v-show="color.expand">
                                    <td v-if="s===0&&t===0" :rowspan="colorRowspan(color)" :style="colorRowspan(color) > 1 ? 'vertical-align: top;' : ''"></td>
                                    <td v-if="s===0&&t===0" :rowspan="colorRowspan(color)" :style="colorRowspan(color) > 1 ? 'vertical-align: top;' : ''" class="text-center">
                                        
                                      <input type="text" v-model.number="color.pi_garments_qty" @input="gmtCalculation(color)" :id="`garment_qty_${c+'_'+s+'_'+t}`" class="form-control form-control-sm text-center">
                                        
                                    </td>
                                   
                                    <td v-if="t===0" :rowspan="shade.texes.length" :style="shade.texes.length > 1 ? 'vertical-align: top;position: relative;' : 'position: relative;'">
                                        {{ shade.shade_name || '-' }}
                                    </td>
                                    <template v-if="Number(bookingItem.thread_library_type) === 1">
                                    <td v-if="t===0" :rowspan="shade.texes.length" :style="shade.texes.length > 1 ? 'vertical-align: top;position: relative;' : 'position: relative;'">
                                      <input type="text" v-model.trim="shade.remarks" @input="bookingItem.change_status = true" :id="`shade_remarks_${c+'_'+s+'_'+t}`" class="form-control form-control-sm text-center">
                                    </td>
                                    </template>
                                     <td  class="text-center">
                                        {{ tex.brand_name || '-' }}
                                    </td>
                                    <td style="position: relative;">
                                        <!-- <button type="button" class="btn btn-sm btn-outline-danger add-more-icon" v-if="t !== 0"  @click="removeTex(shade,t)">
                                            <i class="fa fa-minus-square"></i>
                                        </button> -->
                                        {{ tex.tex_name || '-' }}
                                    </td>
                                    
                                    <td>
                                        <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.pi_unit_consumption" @input="setTexUnitConsumption(color,tex)" class="form-control text-right bg-white form-control-sm"
                                                :id="`item-unit-consumption_${c+'_'+s+'_'+t}`">
                                    </td>
                                    <td>
                                        <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.unit_price" @input="setTexPrice(tex)" class="form-control text-right bg-white form-control-sm"
                                                :id="`item-price_${c+'_'+s+'_'+t}`" >
                                    </td>
                                    <td class="text-center table-primary">{{ tex.booking_qty }}</td>

                                    <td class="table-warning">
                                        <input type="text" :disabled="tex.tex_id && tex.pi_unit_consumption ? false: true" v-model="tex.pi_qty" @input="setTexQty(tex)" class="form-control text-center bg-white form-control-sm"
                                                :id="`item-req-qty_${c+'_'+s+'_'+t}`">
                                    </td>
                                    <td class="text-right table-info">
                                      <input type="text" :disabled="tex.tex_id && tex.pi_unit_consumption ? false: true" v-model="tex.pi_value" @input="setTexValue(tex)" class="form-control text-center bg-white form-control-sm"
                                                :id="`item-value_${c+'_'+s+'_'+t}`">
                                    </td>
                                    <td>
                                        <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.stitch_position" @input="bookingItem.change_status = true" class="form-control text-left bg-white form-control-sm"
                                        :id="`stitch_position_${c+'_'+s+'_'+t}`">
                                    </td>
                                    <template v-if="Number(bookingItem.thread_library_type) !== 1">
                                    <td>
                                        <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.remarks"  @input="bookingItem.change_status = true"  class="form-control text-left bg-white form-control-sm"
                                        :id="`remarks_${c+'_'+s+'_'+t}`">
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
                                
                                <span style="float:right;">Total</span>
                            </th>
                            
                            <th class="text-center">{{bookingItem.pi_garments_qty }}</th>
                            
                            <th :colspan="Number(bookingItem.thread_library_type) !== 1 ? 5 : 6"></th>
                            <th class="text-center">{{ bookingItem.booking_qty }}</th>
                            <th class="text-center">{{ bookingItem.pi_qty }}</th>
                            <th class="text-right">{{ bookingItem.pi_value }}</th>
                            <th></th>
                            <template v-if="Number(bookingItem.thread_library_type) !== 1"><th></th></template>
                          </tr>
                        </tfoot>
                    </table>
                </div>
     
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
          pi_unit_consumption:null,
          extra_pct:null,
          stitch_position:null,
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
        }
    },
    created() {
      setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
      this.calculateAll();
    },
    methods: {
      toggleFilterModal() {
          this.showFilterModal = !this.showFilterModal;
          this.selectedColors = [];
          if(this.showFilterModal)
          {
            this.bookingItem.pi_data.forEach(clr => {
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
        this.bookingItem.pi_data.forEach(clr => {
          clr.checked = this.selectedColors.includes(clr.clr_id) ? true : false;
        });
      },
      colorRowspan(color)
      {
        return color.shades.flatMap(shade => shade.texes).length;
      },

      removeTex(shade,index){
        if(confirm("Are you sure to remove this tex?"))
        {
          shade.texes.splice(index, 1);
          this.bookingItem.change_status = true;
          this.calculateAll();
        }
      },


      texRowCalculation(color,tex)
      {
        let qty = parseFloat(color.pi_garments_qty||0);
        const pi_qty = parseInt(tex.length) > 0 ? ((parseFloat(qty) * parseFloat(tex.pi_unit_consumption||0)) / parseInt(tex.length)) : 0;
        tex.pi_qty = Number(pi_qty) < 1 && Number(pi_qty) > 0 ? 1 : Math.round(pi_qty);
        tex.pi_value = (parseFloat(tex.pi_qty) * parseFloat(tex.unit_price||0)).toFixed(2);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      setTexUnitConsumption(color,tex){
        if(Number(tex.pi_unit_consumption) < 0)
        {
          tex.pi_unit_consumption = null;
          $.notify("Unit consumption must be greater than zero","error");
        }
        this.texRowCalculation(color,tex);
      },
      setTexPrice(tex){
        if(Number(tex.unit_price) < 0)
        {
          tex.unit_price = null;
          $.notify("Price must be greater than zero","error");
        }
        tex.pi_value = (parseFloat(tex.pi_qty||0) * parseFloat(tex.unit_price||0)).toFixed(2);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      setTexValue(tex){
        if(Number(tex.pi_value) < 0)
        {
          tex.pi_value = null;
          $.notify("Value must be greater than zero","error");
        }
        const piQty = parseFloat(tex.pi_qty||0);
        const piValue = parseFloat(tex.pi_value||0);
        tex.unit_price = piQty > 0 && piValue > 0 ? (piValue/piQty).toFixed(4) : 0;
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      setTexQty(tex){
        if(Number(tex.pi_qty) < 0)
        {
          tex.pi_qty = null;
          $.notify("Booking qty must be greater than zero","error");
        }
        tex.pi_value = (parseFloat(tex.pi_qty||0) * parseFloat(tex.unit_price||0)).toFixed(2);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      calculateAll()
      {
        let [pi_garments_qty,pi_qty,pi_value,pi_unit_consumption,total_tex] = [0,0,0,0,0];
        // let stock_data = JSON.parse(JSON.stringify(this.allStockData));
        this.bookingItem.pi_data.forEach((clr) => {
          if (clr.checked) {
            pi_garments_qty += clr.clr_id ? parseFloat(clr.pi_garments_qty||0) : 0; 
            clr.pi_qty = 0;
            clr.pi_value = 0;
            Object.values(clr.shades).forEach((shade) => {
              Object.values(shade.texes).forEach((tex) => {
                if(tex.tex_id){
                  total_tex++;
                  pi_qty += parseFloat(tex.pi_qty||0);
                  pi_value += parseFloat(tex.pi_value||0);
                  pi_unit_consumption += parseFloat(tex.pi_unit_consumption||0);

                  clr.pi_qty += parseFloat(tex.pi_qty||0);
                  clr.pi_value += parseFloat(tex.pi_value||0);
                }
              });
            });
          }
        });

        this.bookingItem.pi_garments_qty = parseInt(pi_garments_qty);
        this.bookingItem.pi_qty = parseInt(pi_qty);
        this.bookingItem.pi_value        = parseFloat(pi_value).toFixed(2);
        this.bookingItem.unit_price        = parseFloat(pi_value/pi_qty).toFixed(2);
        this.bookingItem.pi_unit_consumption = Number(total_tex) > 0 ? parseFloat(pi_unit_consumption/total_tex).toFixed(4) : 0;
        this.error_msg = [];
        if (parseFloat(this.bookingItem.pi_garments_qty) > parseFloat(this.bookingItem.booking_garments_qty)) {
          this.error_msg.push("PI garments quantity must less than or equal to booking garments quantity!");
        } 
        if (parseFloat(this.bookingItem.pi_value) > parseFloat(this.bookingItem.booking_value)) {
          this.error_msg.push("PI value must less than or equal to booking value!");
        } 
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
        if(this.bookingItem.pi_data.length === 0) return [];
        const text = this.searchText.toLowerCase();
        return this.bookingItem.pi_data.filter(clr => clr.clr_id && clr.clr_id.toLowerCase().includes(text));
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

.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
.table-bordered input {font-size: 10.5px !important;height: 25px !important;}
.table-bordered td {white-space: nowrap !important;}
</style>