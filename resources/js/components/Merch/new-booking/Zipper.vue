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
              <!-- Delete Icon -->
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
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <v-select v-model="bookingItem.uom" :options="Object.values($parent.uoms)" label="name"
                            :reduce="uom => Number(uom.id)" @input="bookingItem.change_status = true" placeholder="Choose UOM..." id="uom"></v-select>
                        <label for="uom">Booking UOM</label>
                    </div>

                    <!-- Article -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3">
                        <v-select v-model="bookingItem.mr_article_id" :options="Object.values($parent.articles)" @input="handleInputChange()"
                            label="name" :reduce="art => Number(art.id)"  placeholder="Choose Article..." id="mr_article_id">
                        </v-select>
                        <label for="mr_article_id">Article</label>
                    </div>

                    <!-- Remarks -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3">
                        <input type="text" v-model="bookingItem.remarks" @input="bookingItem.change_status = true" class="form-control" id="remarks"
                            placeholder="Enter Remarks...">
                        <label for="remarks">Remarks</label>
                    </div>

                    <!-- Upload Button -->
                    <div class="form-group col-md-2 col-12 mb-3 d-flex justify-content-center align-items-center text-md-right">
                        <button type="button" class="btn btn-outline-primary btn-sm" @click="$emit('open-upload', bookingItem)" title="Upload File">
                            <i class="fa fa-cloud-upload"></i>
                        </button>
                        <span class="ml-2">{{ bookingItem.uploadedFiles ? bookingItem.uploadedFiles.length : 0 }} file(s) uploaded</span>
                    </div>
                    <div class="col-sm-2 mb-3">
                        <div class="form-group has-float-label">
                            <input type="text" class="form-control text-right" id="standard_size" autocomplete="off"
                                v-model="bookingItem.standard_size" @input="setSizeWiseIncreasePrice()"/>
                            <label for="standard_size">Standard Size</label>
                        </div>
                    </div>
                    <div class="col-sm-2 mb-3">
                        <div class="form-group has-float-label">
                            <input type="text" class="form-control text-right" id="standard_price" autocomplete="off"
                                v-model="bookingItem.standard_price" @input="setSizeWiseStandardPrice()"/>
                            <label for="standard_price">Standard Price</label>
                        </div>
                    </div>
                    <div class="col-sm-2 mb-3">
                        <div class="form-group has-float-label">
                            <input type="text" class="form-control text-right" id="increase_price" autocomplete="off"
                                v-model="bookingItem.increase_price" @input="setSizeWiseIncreasePrice()"/>
                            <label for="increase_price">Increment Price (cm)</label>
                        </div>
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
                        <tr class="bg-primary">
                            <th>Tape Color</th>
                            <th>Size</th>
                            <th>Measurements</th>
                            <th>{{ Number($parent.fields.mr_buyer_b_id) === 49 ? 'Teeth Color Reference' : 'Teeth Color' }}</th>
                            <th>{{ Number($parent.fields.mr_buyer_b_id) === 49 ? 'Puller Color Reference' : 'Puller Color' }}</th>
                            <th>Garments Qty</th>
                            <th>Unit Consumption</th>
                            <th class="text-capitalize">Unit Price ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">Total Price ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th>Price Variation</th>
                            <th>Extra (%)</th>
                            <th class="text-capitalize">Booked Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">Required Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">Booking Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th>Booking Value ({{ $parent.fields.currency_id ? $parent.currencies[$parent.fields.currency_id].currency_symbol : '$' }})</th>
                        </tr>
                        <tr class="text-primary font-weight-bold">
                          <th colspan="5"></th>
                          <th>{{ bookingItem.garments_qty }}</th>
                          <th>{{ bookingItem.unit_consumption }}</th>
                          <th>{{ bookingItem.unit_price }}</th>
                          <th>{{ bookingItem.total_price }}</th>
                          <th colspan="2"></th>
                          <th>{{ bookingItem.booked_qty }}</th>
                          <th>{{ bookingItem.required_qty }}</th>
                          <th></th>
                          <th>{{ bookingItem.total_value }}</th>
                        </tr>
                        <tr v-show="global_fields" class="table-success">
                            <th colspan="3"></th>
                            <template v-if="Number($parent.fields.mr_buyer_b_id) === 49">
                                <td><input type="text" v-model="teeth_color_reference" @input="setTeethColor()" class="form-control form-control-sm text-center font-weight-bold bg-white"></td>
                                <td><input type="text" v-model="puller_color_reference" @input="setPullerColor()" class="form-control form-control-sm text-center font-weight-bold bg-white"></td>
                            </template>
                            <template v-else>
                                <td><input type="text" v-model="teeth_color" @input="setTeethColor()" class="form-control form-control-sm text-center font-weight-bold bg-white"></td>
                                <td><input type="text" v-model="puller_color" @input="setPullerColor()" class="form-control form-control-sm text-center font-weight-bold bg-white"></td>
                            </template>
                            
                            <th>{{ bookingItem.garments_qty }}</th>
                            <th>
                                <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                    v-model.number="global_unit_consumption">
                            </th>
                            <th>
                                <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                v-model.number="global_unit_price">
                            </th>
                            <th colspan="2"></th>
                            <th>
                                <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                    v-model.number="global_percentage">
                            </th>
                            <th colspan="2"></th>
                            <th>
                            <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                v-model.number="global_booking_qty">
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-for="(bk_item,i) in bookingItem.booking_data">
                            <tr class="text-center" :key="i">
                                <td colspan="5" class="text-left" style="white-space: nowrap;">
                                    <button type="button" class="btn btn-xs mr-2" style="padding: 3px 5px !important;"
                                        @click="bk_item.expand = !bk_item.expand"
                                        :class="bk_item.expand ? 'btn-outline-danger' : 'btn-outline-success'">
                                        <i :class="bk_item.expand ? 'fa fa-angle-up' : 'fa fa-angle-down'"></i>
                                    </button>
                                    <strong class="text-primary">{{ bk_item.color_text }}</strong>
                                </td>
                                <td class=" font-weight-bold text-primary">{{ bk_item.garments_qty }}</td>
                                <td><input type="text" v-model="bk_item.global_consumption" @input="first_layer_global_unit_consumption(bk_item)" class="form-control form-control-sm text-center font-weight-bold text-primary"></td>
                                <td><input type="text" v-model="bk_item.global_price" @input="first_layer_global_unit_price(bk_item)" class="form-control form-control-sm text-center font-weight-bold text-primary"></td>
                                <td class="font-weight-bold text-primary">{{ bk_item.total_price }}</td>
                                <td></td>
                                <td>
                                  <input type="number" class="form-control form-control-sm text-center font-weight-bold text-primary"
                                    v-model.number="bk_item.percentage" @input="first_layer_global_percentage(bk_item)">
                                </td>
                                <td colspan="2"></td>
                                <td>
                                  <input type="number" class="form-control form-control-sm text-center font-weight-bold text-primary"
                                    v-model.number="bk_item.global_booking_qty" @input="first_layer_global_booking_qty(bk_item)">
                                </td>
                                <td></td>
                            </tr>
                            <tr v-for="(size,j) in bk_item.sizes" :key="`${i}_${j}`" class="text-center" v-show="bk_item.expand">
                                <td style="vertical-align: top;" :rowspan="bk_item.sizes.length"  v-if="j === 0">
                                    <v-select v-model="bk_item.tape_id" @input="setBookedData(bk_item,size)" :options="Object.values($parent.tape_colors)" label="name"
                                              :reduce="(tape) => tape.id" placeholder="Choose Tape Color..."
                                              :id="`${i}_${j}_tape_id`" style="width: 150px; background: white;">
                                    </v-select>
                                </td>
                                <td><strong>{{ size.size_name }}</strong></td>
                                <td><input type="text" v-model="size.size_length" class="form-control form-control-sm text-center"></td>
                                <template v-if="Number($parent.fields.mr_buyer_b_id) === 49">
                                    <td><input type="text" v-model="size.teeth_color_reference" @input="bookingItem.change_status = true" class="form-control form-control-sm text-center"></td>
                                    <td><input type="text" v-model="size.puller_color_reference" @input="bookingItem.change_status = true" class="form-control form-control-sm text-center"></td>
                                </template>
                                <template v-else>
                                    <td><input type="text" v-model="size.teeth_color" @input="bookingItem.change_status = true" class="form-control form-control-sm text-center"></td>
                                    <td><input type="text" v-model="size.puller_color" @input="bookingItem.change_status = true" class="form-control form-control-sm text-center"></td>
                                </template>
                                <td>
                                  <template v-if="Number(size.garments_qty) > 0">
                                    {{ size.garments_qty }}
                                </template>
                                <template v-else>
                                    <input type="text" v-model="size.garments_qty" @input="calculateRow(size)" class="form-control form-control-sm text-center">
                                </template>
                                </td>
                                <td><input type="text" v-model="size.unit_consumption" @input="calculateRow(size)" class="form-control form-control-sm text-center"></td>
                                <td><input type="text" v-model="size.unit_price" @input="calculateRowTotal(size)" class="form-control form-control-sm text-center"></td>
                                <td>{{ size.total_price }}</td>
                                <td>{{ size.price_variation }}</td>
                                 <td>
                                  <input type="number" class="form-control form-control-sm text-center"  @input="calculateRow(size)"
                                    v-model.number="size.percentage" >
                                </td>
                                <td class="table-danger">{{ size.booked_qty }}</td>
                                <td class="table-primary">{{ size.required_qty }}</td>
                                
                                <td class="table-warning"><input type="text" v-model="size.booking_qty" @input="calculateRowTotal(size)" class="form-control form-control-sm bg-white text-center"></td>
                                <td class="table-info text-right">{{ size.booking_value }}</td>
                            </tr>
                            <tr class="text-center font-weight-bold" :key="i+'_subtotal'">
                                <td class="text-left" style="white-space: nowrap;" colspan="5">Sub Total</td>
                                <td>{{ bk_item.garments_qty }}</td>
                                <td>{{ bk_item.unit_consumption }}</td>
                                <td>{{ bk_item.unit_price }}</td>
                                <td>{{ bk_item.total_price }}</td>
                                <td>{{ bk_item.price_variation }}</td>
                                <td></td>
                                <td class="table-danger"></td>
                                <td class="table-primary">{{ bk_item.required_qty }}</td>
                                
                                <td class="table-warning">{{ bk_item.booking_qty }}</td>
                                <td class="table-info text-right">{{ bk_item.booking_value }}</td>
                            </tr>
                        </template>
                        
                    </tbody>
                    <tfoot>
                        <tr class="text-center">
                            <th colspan="5" class="text-left pl-3">Total</th>
                            <th>{{ bookingItem.total_garments_qty }}</th>
                            <th>{{ bookingItem.total_booking_consumption }}</th>
                            <th>{{ bookingItem.total_unit_price }}</th>
                            <th>{{ bookingItem.total_booking_price }}</th>
                            <th>{{ bookingItem.total_booking_price_variation }}</th>
                            <th></th>
                            <th>{{ bookingItem.total_booked_qty }}</th>
                            <th>{{ bookingItem.total_booking_required_qty }}</th>
                            
                            <th>{{ bookingItem.total_booking_qty }}</th>
                            <th class="text-right">{{ bookingItem.total_booking_value }}</th>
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
    name: "ZipperItem",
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
            bookingItem: this.item,
            showUploadModal: false,
            booking_qty: null,
            unit_consumption: null,
            unit_price: null,
            teeth_color_reference:null,
            teeth_color:null,
            puller_color_reference:null,
            puller_color:null,
            priceFlag:false,
            comsumptionFlag:false,
            showModal: false,
            searchText: "",
            selectAll: false,
            selectedPOs: [],
            global_fields: false,
            global_percentage: null,
            global_unit_consumption: null,
            global_unit_price: null,
            global_booking_qty: null,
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
        filteredPOs() {
            if (this.selectedPOs.length !== this.filteredPOs.length) {
                this.selectAll = false;
            }
        },
        global_percentage(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                bk_item.percentage = val;
                this.first_layer_global_percentage(bk_item);
            });
        },

        global_unit_consumption(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                bk_item.global_consumption = val;
                this.first_layer_global_unit_consumption(bk_item);
            });
        },

        global_unit_price(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                bk_item.global_unit_price = val;
                this.first_layer_global_unit_consumption(bk_item);
            });
        },

        global_booking_qty(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                bk_item.global_booking_qty = val;
                this.first_layer_global_booking_qty(bk_item);
            });
        }
    },
    created() {
        // Ensure uploadedFiles exists reactively on mount
        if (!this.bookingItem.uploadedFiles) {
            this.$set(this.bookingItem, 'uploadedFiles', []);
        }
    },
    mounted() {
        this.unit_consumption = this.bookingItem.unit_consumption;
        this.unit_price = this.bookingItem.unit_price;
        if (Number(this.$parent.fields.mr_buyer_b_id) === 68 && !this.bookingItem.hasOwnProperty('booking_id')) {
            this.autoStandardSizeIncrement();
        }
    },
    methods: {
        handleInputChange() {
            if (Number(this.$parent.fields.mr_buyer_b_id) === 68) {
                this.autoStandardSizeIncrement();
            }
            this.bookingItem.change_status = true;
        },
        first_layer_global_percentage(bk_item) {
            bk_item.sizes.forEach(size => {
                size.percentage = bk_item.percentage;
                this.calculateRow(size);
            });
        },

        first_layer_global_unit_consumption(bk_item) {
            bk_item.sizes.forEach(size => {
                size.unit_consumption = bk_item.global_consumption;
                this.calculateRow(size);
            });
        },

        first_layer_global_unit_price(bk_item) {
            bk_item.sizes.forEach(size => {
                size.unit_price = bk_item.global_unit_price;
                this.calculateRowTotal(size);
            });
        },

        first_layer_global_booking_qty(bk_item) {
            bk_item.sizes.forEach(size => {
                size.booking_qty = bk_item.global_booking_qty;
                this.calculateRowTotal(size);
            });
        },
        // Filter Modal
        toggleFilterModal() {
            this.showModal = !this.showModal;
        },
        //Select All PO
        toggleSelectAll() {
            if (this.selectAll) {
                this.selectedPOs = this.filteredPOs.map(po => po.po_id);
            } else {
                this.selectedPOs = [];
            }
        },
        //Filter PO Wise Data
        applyFilter() {
            this.showModal = false;
            console.log("Selected PO IDs:", this.selectedPOs);
        },
        autoStandardSizeIncrement() {
            const measurement = this.bookingItem.mr_article_id ? (this.$parent.article_measurements[this.bookingItem.mr_article_id] ?? null) : null;
            this.bookingItem.standard_size = measurement ? measurement.standard_size : '';
            this.bookingItem.standard_price = measurement ? measurement.standard_price : '';
            this.bookingItem.increase_price = measurement ? measurement.increment_price : '';
            this.bookingItem.change_status = true;
            this.setSizeWiseStandardPrice();
            this.setSizeWiseIncreasePrice();
        },
        setSizeWiseStandardPrice() {
            let price = parseFloat(this.bookingItem.standard_price) > 0 ? parseFloat(this.bookingItem.standard_price) : 0;
            this.bookingItem.booking_data.map(item => {
                
                Object.values(item.sizes).forEach((size) => {
                    if (size.size_length) {
                        if (parseFloat(size.unit_consumption) > 0) {
                            if (parseFloat(size.size_length) === parseFloat(this.bookingItem.standard_size)) {
                                size.unit_price = parseFloat(price).toFixed(2);
                                size.total_price = (parseFloat(size.unit_consumption||0) * parseFloat(size.unit_price||0)).toFixed(2);
                                size.price_variation = (parseFloat(this.bookingItem.total_price||0) - parseFloat(size.total_price||0)).toFixed(2);
                                size.booking_value = parseFloat(parseFloat(size.unit_price) * parseInt(size.booking_qty)).toFixed(2);
                            }
                        }
                    }
                });
            });
            this.bookingItem.change_status = true;
            this.calculateAll();
        },
        setSizeWiseIncreasePrice() {
            this.bookingItem.booking_data.map(item => {
                if (parseFloat(this.bookingItem.standard_price) > 0 && this.bookingItem.standard_size) {
                    let increment_value = parseFloat(this.bookingItem.increase_price||0).toFixed(2);
                    let price = parseFloat(this.bookingItem.standard_price||0);
                    if (increment_value > 0) {
                        Object.values(item.sizes).forEach((size) => {
                            if (size.size_length) {
                                if (parseFloat(size.unit_consumption) > 0) {
                                    if (parseFloat(size.size_length) !== parseFloat(this.bookingItem.standard_size) && (parseFloat(size.size_length) > parseFloat(this.bookingItem.standard_size))) {
                                        let size_difference = (parseFloat(size.size_length||0) - parseFloat(this.bookingItem.standard_size||0)).toFixed(2);
                                        size.unit_price = (parseFloat(price) + (parseFloat(size_difference) * parseFloat(increment_value))).toFixed(2);
                                        size.total_price = parseFloat(parseFloat(size.unit_consumption||0) * parseFloat(size.unit_price||0)).toFixed(2);
                                        size.price_variation = (parseFloat(this.bookingItem.total_price||0) - parseFloat(size.total_price||0)).toFixed(2);
                                        size.booking_value = (parseFloat(size.unit_price||0) * parseInt(size.booking_qty||0)).toFixed(2);
                                    }
                                }
                            }
                        });
                        this.calculateAll();
                    } else {
                        this.setSizeWiseStandardPrice();
                    }
                }
            });
            this.bookingItem.change_status = true;
        },
        setTeethColor() {
            this.bookingItem.booking_data.map(item => {
                Object.values(item.sizes).forEach((size) => {
                    if(Number(this.$parent.mr_buyer_b_id) === 49)
                    {
                        size.teeth_color_reference = this.teeth_color_reference;
                    }else{
                        size.teeth_color = this.teeth_color;
                    }
                });
            });
            this.bookingItem.change_status = true;
        },
        setPullerColor() {
            this.bookingItem.booking_data.map(item => {
                Object.values(item.sizes).forEach((size) => {
                    if(Number(this.$parent.mr_buyer_b_id) === 49)
                    {
                        size.puller_color_reference = this.puller_color_reference;
                    }else{
                        size.puller_color = this.puller_color;
                    }
                });
            });
            this.bookingItem.change_status = true;
        },
        setBookedData(bk_item,size)
        {
            bk_item.sizes.forEach(size => {
                 const booking_key = `${bk_item.po_id}-${bk_item.clr_id}-${bk_item.tape_id}-${size.size_length}`;
                size.booked_qty = this.$parent.zipper_booked_data.hasOwnProperty(this.bookingItem.bom_id) ? (this.$parent.zipper_booked_data[this.bookingItem.bom_id]?.[booking_key] ?? 0) : 0;
                this.calculateRow(size);
            });
           this.bookingItem.change_status = true;
        },
        // setGlobalValue(key)
        // {
        //     const value = this[key];
        //     this.bookingItem.booking_data.map(item => {
        //         Object.values(item.sizes).forEach((size) => {
        //             size[key] = value ?? 0;
        //         });
        //     });
        // },
        calculateRow(size) {
            // Calculate Required Qty
            const garmentsQty       = parseFloat(size.garments_qty) || 0;
            const unitConsumption   = parseFloat(size.unit_consumption) || 0;
            size.required_qty       = Math.round(garmentsQty * unitConsumption);
            
            if(Number(size.percentage) > 0)
            {
                let extra_qty       = parseFloat(size.required_qty) * (parseFloat(size.percentage)/100);
                extra_qty           = extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
                size.required_qty   = parseFloat(size.required_qty) + parseFloat(extra_qty);
                size.extra_qty      = extra_qty;
            }else{
                if(Number(this.bookingItem.zipper_type) === 1)
                {
                    if (Number(size.garments_qty) > 100) {
                        size.required_qty = Math.ceil(size.garments_qty * unitConsumption);
                    } else if (size.garments_qty >= 1 && size.garments_qty <= 30) {
                        size.required_qty = Math.ceil(size.garments_qty + 3);
                    } else if (size.garments_qty > 30 && size.garments_qty <= 100) {
                        size.required_qty = Math.ceil(size.garments_qty + 5);
                    }else{
                        size.required_qty = Math.ceil(size.garments_qty);
                    }
                }
                
            }
            size.required_qty -= parseFloat(size.booked_qty||0);
            if(parseFloat(size.required_qty) < 0)
            {
                size.required_qty = 0;
            }
            // Calculate Booking Value
            size.booking_qty        = parseFloat(size.required_qty || 0);
            const unitPrice         = parseFloat(size.unit_price) || 0;
            size.price_variation    = (parseFloat(size.unit_price||0) - parseFloat(this.bookingItem.total_price||0)).toFixed(4);
            size.required_value     = parseFloat(size.required_qty * unitPrice).toFixed(2);
            size.booking_value      = parseFloat(size.booking_qty * unitPrice).toFixed(2);
            this.bookingItem.change_status = true;
            this.calculateAll();
        },
        calculateRowTotal(size) {
            // Calculate Booking Value
            const bookingQty = parseFloat(size.booking_qty||0);
            const unitPrice = parseFloat(size.unit_price||0);
            size.price_variation = (parseFloat(size.unit_price||0) - parseFloat(this.bookingItem.total_price||0)).toFixed(4);
            size.booking_value = parseFloat(bookingQty * unitPrice).toFixed(2);
            this.bookingItem.change_status = true;
            this.calculateAll();
        },
        calculateAll(){
            let [total_garments_qty,total_booking_required_qty,total_booking_qty,total_booking_value,total_booking_consumption] = [0,0,0,0,0];

            this.bookingItem.booking_data.forEach((bk_item) => {
                bk_item.sizes.forEach((size) => {
                    total_garments_qty            += parseFloat(size.garments_qty||0);
                    total_booking_required_qty    += parseFloat(size.required_qty||0);
                    total_booking_qty             += parseFloat(size.booking_qty||0);
                    total_booking_value           += parseFloat(size.booking_value||0);
                    total_booking_consumption     += parseFloat(size.unit_consumption||0);
                });
                bk_item.garments_qty        = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.garments_qty) || 0), 0));
                bk_item.required_qty        = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.required_qty) || 0), 0));
                bk_item.booking_qty         = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.booking_qty) || 0), 0));
                bk_item.booking_value       = parseFloat(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.booking_value) || 0), 0)).toFixed(2);
                bk_item.unit_consumption    = bk_item.sizes.length > 0 ? (parseFloat(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.unit_consumption) || 0), 0))/bk_item.sizes.length).toFixed(4) : 0;
                bk_item.unit_price          = parseFloat(bk_item.booking_qty) > 0 ? parseFloat(bk_item.booking_value/bk_item.booking_qty).toFixed(4) : 0;
                bk_item.price_variation     = (parseFloat(bk_item.unit_price ||0) -  parseFloat(this.bookingItem.total_price ||0)).toFixed(4);
            });

            this.bookingItem.total_garments_qty               = parseInt(total_garments_qty);
            this.bookingItem.total_booking_required_qty       = parseInt(total_booking_required_qty);
            this.bookingItem.total_booking_qty                = parseInt(total_booking_qty);
            this.bookingItem.total_booking_value              = parseFloat(total_booking_value).toFixed(2);
            this.bookingItem.total_unit_price                 = parseInt(total_booking_qty) > 0 ? parseFloat(total_booking_value/total_booking_qty).toFixed(2) : 0;
            this.bookingItem.total_booking_price_variation    = (parseFloat(this.bookingItem.total_unit_price ||0) -  parseFloat(this.bookingItem.total_booking_price ||0)).toFixed(4);
            const total_size                                  = this.bookingItem.booking_data.flatMap(item => item.sizes).filter(size => Number(size.booked_qty) > 0).length;
            this.bookingItem.total_booking_consumption        = Number(total_size) > 0 ? parseFloat(total_booking_consumption/total_size).toFixed(4) : 0;
            this.error_msg                                    = [];
            if (parseFloat(this.bookingItem.total_booking_consumption) > parseFloat(this.bookingItem.unit_consumption)) {
                this.error_msg.push("Booking unit consumption must less than or equal to order unit consumption!");
            } 
            if (parseFloat(this.bookingItem.total_garments_qty) > parseFloat(this.bookingItem.garments_qty)) {
                this.error_msg.push("Booking garments quantity must less than or equal to order garments quantity!");
            } 
            if (parseFloat(this.bookingItem.total_booking_value) > (parseFloat(this.bookingItem.remaining_value)+1)) {
                this.error_msg.push("Booking value must less than or equal to remaining value!");
            }
        }
    },
    computed: {

        isAll: {
            get() {
            // If zipper_library_type is 2, toggle is ON (ALL)
                return this.$parent.fields.zipper_library_type === 2;
            },
            set(value) {
            // Checkbox ON = ALL (2), OFF = PO (1)
                this.$parent.fields.zipper_library_type = value ? 2 : 1;
            }
        },
        filteredPOs() {
            if(this.bookingItem.po_data.length === 0) return [];
            const text = this.searchText.toLowerCase();
            return this.bookingItem.po_data.filter(po => po.po_no.toLowerCase().includes(text));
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

.upload-box {
  cursor: pointer;
  border: 2px dashed #cfd8dc;
  background-color: #fafafa;
  transition: all 0.25s ease;
}
.upload-box:hover {
  border-color: #0cafc2 !important;
  box-shadow: 0 0 6px rgba(0, 123, 255, 0.2);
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

.gd .toggle-button {
  position: relative;
  height: 100px;
  margin: 20px;
  background-color: #fff;
  box-shadow: 0 10px 20px -8px #c5d6d6;
  border-radius: 4px;
}

.gd .toggle-button:before {
  counter-increment: button-counter;
  content: counter(button-counter);
  position: absolute;
  right: 0;
  bottom: 0;
  color: #d7e3e3;
  font-size: 12px;
  line-height: 1;
  padding: 5px;
}

.gd .knob,
.gd .btn-bg {
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
}

.gd .btn {
  position: relative;
  width: 80px;
  height: 36px;
  margin: 0;
  overflow: hidden;
}

.gd .btn.btn-rect {
  border-radius: 2px;
}

.gd .checkbox {
  position: relative;
  width: 100%;
  height: 100%;
  padding: 0;
  margin: 0;
  opacity: 0;
  cursor: pointer;
  z-index: 3;
}

.knob {
  z-index: 2;
}
.btn-bg {
  width: 100%;
  background-color: #ebf7fc;
  transition: 0.3s ease all;
  z-index: 1;
}

#button-11 .knob:before,
#button-11 .knob:after {
  position: absolute;
  top: 4px;
  width: 30px;
  height: 27px;
  color: #fff;
  font-size: 10px;
  font-weight: bold;
  text-align: center;
  line-height: 1;
  padding: 9px 4px;
  opacity: 1;
  border-radius: 2px;
  transform: scale(1);
  transition: 0.3s cubic-bezier(0.18, 0.89, 0.35, 1.15) all;
}

#button-11 .knob:before {
  content: "PO";
  left: 4px;
  background-color: #38c172;
}

#button-11 .knob:after {
  content: "ALL";
  right: 4px;
  opacity: 0;
  transform: scale(4);
  background-color: #f44336;
}

#button-11 .checkbox:checked + .knob:before {
  opacity: 0;
  transform: scale(4);
}

#button-11 .checkbox:checked + .knob:after {
  opacity: 1;
  transform: scale(1);
}
#button-11 .checkbox:checked ~ .btn-bg {
  background-color: #fcebeb;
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
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
.style_text{
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 125px;
    white-space: nowrap;
}
</style>