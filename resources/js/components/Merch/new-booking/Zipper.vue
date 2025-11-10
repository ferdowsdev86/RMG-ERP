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

                    <span class="font-weight-bold mr-3">Costing UOM:</span>
                    <span class="mr-4 ">{{ bookingItem.costing_uom || '-' }}</span>

                    <span class="font-weight-bold mr-3">Prev. Booking Value:</span>
                    <span class="mr-4 ">{{ bookingItem.booked_value || '0.00' }}</span>

                    <span class="font-weight-bold mr-3">Remaining Booking Value:</span>
                    <span>{{ bookingItem.remaining_value || '0.00' }}</span>
                </div>
            </div>

            <!-- Delete Icon -->
            <button type="button" class="btn btn-xs btn-outline-danger ml-auto" style="padding: 3px 5px !important;"
                @click="$emit('delete', bookingItem)">
                <i class="fa fa-trash"></i>
            </button>
        </div>
        <transition name="fade">
            <div v-show="bookingItem.expand" class="card-body pt-3 pb-2">
                <div class="form-row">
                    <!-- Booking UOM -->
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <v-select v-model="bookingItem.uom" :options="Object.values($parent.uoms)" label="name"
                            :reduce="uom => uom.id" placeholder="Choose UOM..." id="uom"></v-select>
                        <label for="uom">Booking UOM</label>
                    </div>

                    <!-- Article -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3">
                        <v-select v-model="bookingItem.mr_article_id" :options="Object.values($parent.articles)" @input="Number($parent.fields.mr_buyer_b_id) === 68 ? autoStandardSizeIncrement() : null"
                            label="name" :reduce="art => art.id" placeholder="Choose Article..." id="mr_article_id">
                        </v-select>
                        <label for="mr_article_id">Article</label>
                    </div>

                    <!-- Remarks -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3">
                        <input type="text" v-model="bookingItem.remarks" class="form-control" id="remarks"
                            placeholder="Enter Remarks...">
                        <label for="remarks">Remarks</label>
                    </div>

                    <!-- Upload Button -->
                    <div class="form-group col-md-2 col-12 mb-3 d-flex justify-content-center align-items-center text-md-right">
                        <button type="button" class="btn btn-outline-primary btn-sm" @click="showUploadModal = true" title="Upload File">
                            <i class="fa fa-cloud-upload"></i>
                        </button>
                        <span class="ml-2">{{ bookingItem.uploadedFiles.length }} file(s) uploaded</span>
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

                <div class="col-md-12 table-responsive px-0">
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
                            <th>Unit Price (Pc)</th>
                            <th>Total Price (Pc)</th>
                            <th>Price Variation</th>
                            <th>Required Qty (Pc)</th>
                            <th>Booked Qty (Pc)</th>
                            <th>Booking Qty (Pc)</th>
                            <th>Booking Value (Pc)</th>
                        </tr>
                        <tr class="table-success">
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
                                <input type="text" v-model="unit_consumption" @input="setGlobalValue('unit_consumption')" class="form-control text-center text-black font-weight-bold bg-white">
                            </th>
                           <th>
                                <input type="text" v-model="unit_price"  @input="setGlobalValue('unit_price')" class="form-control text-center text-black font-weight-bold bg-white">
                            </th>
                          <th>{{ bookingItem.total_price }}</th>
                          <th></th>
                          <th>{{ bookingItem.required_qty }}</th>
                          <th>{{ bookingItem.booked_qty }}</th>
                           <th>
                                <input type="text" v-model="booking_qty"  @input="setGlobalValue('booking_qty')" class="form-control text-center text-black font-weight-bold bg-white">
                            </th>
                          <th>{{ bookingItem.total_value }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-for="(color,i) in bookingItem.booking_data">
                            <tr class="text-center" :key="i">
                                <td colspan="5" class="text-left" style="white-space: nowrap;">
                                    <button type="button" class="btn btn-xs mr-2" style="padding: 3px 5px !important;"
                                        @click="color.expand = !color.expand"
                                        :class="color.expand ? 'btn-outline-danger' : 'btn-outline-success'">
                                        <i :class="color.expand ? 'fa fa-minus-square' : 'fa fa-plus-square'"></i>
                                    </button>
                                    <strong class="text-primary">{{ color.color_text }}</strong>
                                </td>
                                <td class=" font-weight-bold text-primary">{{ color.garments_qty }}</td>
                                <td><input type="text" v-model="color.unit_consumption" class="form-control form-control-sm text-center font-weight-bold text-primary"></td>
                                <td><input type="text" v-model="color.unit_price" class="form-control form-control-sm text-center font-weight-bold text-primary"></td>
                                <td class=" font-weight-bold text-primary">{{ color.total_price }}</td>
                                <td></td>
                                <td class="table-primary font-weight-bold text-primary">{{ color.required_qty }}</td>
                                <td class="table-danger font-weight-bold text-primary"></td>
                                <td class="table-warning font-weight-bold text-primary">{{ color.booking_qty }}</td>
                                <td class="table-info font-weight-bold text-primary">{{ color.booking_value }}</td>
                            </tr>
                            <tr v-for="(size,j) in color.sizes" :key="`${i}_${j}`" class="text-center" v-show="color.expand">
                                <td style="vertical-align: top;" :rowspan="color.sizes.length"  v-if="j === 0">
                                    <v-select v-model="size.tape_id" :options="$parent.tape_colors" label="name"
                                              :reduce="(tape) => tape.id" placeholder="Choose Tape Color..."
                                              :id="`${i}_${j}_tape_id`" style="width: 150px; background: white;">
                                    </v-select>
                                </td>
                                <td><strong>{{ size.size_name }}</strong></td>
                                <td><input type="text" v-model="size.size_length" class="form-control form-control-sm text-center"></td>
                                <template v-if="Number($parent.fields.mr_buyer_b_id) === 49">
                                    <td><input type="text" v-model="size.teeth_color_reference" class="form-control form-control-sm text-center"></td>
                                    <td><input type="text" v-model="size.puller_color_reference" class="form-control form-control-sm text-center"></td>
                                </template>
                                <template v-else>
                                    <td><input type="text" v-model="size.teeth_color" class="form-control form-control-sm text-center"></td>
                                    <td><input type="text" v-model="size.puller_color" class="form-control form-control-sm text-center"></td>
                                </template>
                                <td>
                                  <template v-if="Number(size.garments_qty) > 0">
                                    {{ size.garments_qty }}
                                </template>
                                <template v-else>
                                    <input type="text" v-model="size.garments_qty" class="form-control form-control-sm text-center">
                                </template>
                                </td>
                                <td><input type="text" v-model="size.unit_consumption" class="form-control form-control-sm text-center"></td>
                                <td><input type="text" v-model="size.unit_price" class="form-control form-control-sm text-center"></td>
                                <td>{{ size.total_price }}</td>
                                <td>{{ size.price_variation }}</td>
                                <td class="table-primary">{{ size.required_qty }}</td>
                                <td class="table-danger">{{ size.booked_qty }}</td>
                                <td class="table-warning"><input type="text" v-model="size.booking_qty" class="form-control form-control-sm bg-white text-center"></td>
                                <td class="table-info">{{ size.booking_value }}</td>
                            </tr>
                        </template>
                        
                    </tbody>
                    <tfoot>
                        <tr class="text-center table-success">
                            <th colspan="5">Total</th>
                            <th>{{ bookingItem.total_garments_qty }}</th>
                            <th>{{ bookingItem.total_unit_consumption }}</th>
                            <th>{{ bookingItem.total_unit_price }}</th>
                            <th>{{ bookingItem.total_booking_price }}</th>
                            <th>{{ bookingItem.total_booking_price_variation }}</th>
                            <th>{{ bookingItem.total_booking_required_qty }}</th>
                            <th>{{ bookingItem.total_booked_qty }}</th>
                            <th>{{ bookingItem.total_booking_qty }}</th>
                            <th>{{ bookingItem.total_booking_value }}</th>
                        </tr>
                    </tfoot>
                </table>
                </div>
            </div>
        </transition>

        <!-- Upload Modal -->
        <div class="modal fade show" tabindex="-1" role="dialog" v-if="showUploadModal" style="display:block;">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white font-weight-bold">Upload & Preview Files</h5>
                        <button type="button" class="close" @click="closeModal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body">
                        <!-- Upload Box with Preview Inside -->
                        <div class="upload-box text-center p-4 border rounded position-relative border-dashed"
                            @click="$refs.fileInput.click()" @dragover.prevent @drop.prevent="handleDrop">
                            <i class="fa fa-cloud-upload-alt fa-2x mb-2 text-primary"></i>
                            <p class="m-0 text-muted small mb-3">
                                <span class="d-block">Click or drag files here</span>
                                <small>(Multiple files allowed)</small>
                            </p>

                            <!-- Preview Thumbnails inside upload box -->
                            <div v-if="bookingItem.uploadedFiles.length"
                                class="d-flex flex-wrap justify-content-center">
                                <div v-for="(file, index) in bookingItem.uploadedFiles" :key="index"
                                    class="position-relative m-2">
                                    <img v-if="isImage(file)" :src="getPreview(file)" class="img-thumbnail"
                                        style="width: 100px; height: 100px; object-fit: cover;" />
                                    <div v-else
                                        class="d-flex align-items-center justify-content-center border rounded text-muted"
                                        style="width: 100px; height: 100px; background:#f8f9fa;">
                                        <i class="fa fa-file fa-lg"></i>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-link text-danger position-absolute"
                                        style="top:-5px; right:-5px;" @click.stop="removeFile(index)">
                                        <i class="fa fa-times-circle"></i>
                                    </button>
                                </div>
                            </div>

                            <input type="file" ref="fileInput" class="d-none" multiple @change="handleFilesUpload" />
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-sm" @click="closeModal">Close</button>
                    </div>
                </div>
            </div>
        </div>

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
            comsumptionFlag:false
        }
    },
    watch: {
        bookingItem: {
            deep: true,
            handler(newVal) {
                this.$emit('update:item', newVal); // updates parent instantly
            }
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
        if (Number(this.$parent.fields.mr_buyer_b_id) === 68) {
            this.autoStandardSizeIncrement();
        }
    },
    methods: {
        autoStandardSizeIncrement() {
            const measurement = this.bookingItem.mr_article_id ? (this.$parent.article_measurements[this.bookingItem.mr_article_id] ?? null) : null;
            this.bookingItem.standard_size = measurement ? measurement.standard_size : '';
            this.bookingItem.standard_price = measurement ? measurement.standard_price : '';
            this.bookingItem.increase_price = measurement ? measurement.increment_price : '';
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
            })
            this.calculateAllData();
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
                        this.calculateAllData();
                    } else {
                        this.setSizeWiseStandardPrice();
                    }
                }
            });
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
        },
        setGlobalValue(key)
        {
            const value = this[key];
            this.bookingItem.booking_data.map(item => {
                Object.values(item.sizes).forEach((size) => {
                    size[key] = value ?? 0;
                });
            });
        },

        calculateAllData() {
            
                // const order_consumption = parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty);
                let total_unit_consumption = 0;
                let total_unit_price = 0;
                let total_item = 0;
                let total_consumption_item = 0;
                let total_booking_qty = 0;
                let total_required_qty = 0;
                let total_booking_value = 0;

                this.bookingItem.booking_data.map(item => {
                    Object.values(item.sizes).forEach((size) => {
                        if (size.size_length && parseFloat(size.unit_consumption) > 0) {

                            if (parseFloat(size.unit_price) > 0 && parseInt(size.booking_qty) > 0) {
                                total_unit_consumption += parseFloat(size.unit_consumption);
                                total_consumption_item++;
                                total_unit_price += parseFloat(size.unit_price);
                                total_booking_value += parseFloat(size.booking_value);
                                total_item++;
                            }
                            total_booking_qty += size.booking_qty ? parseInt(size.booking_qty) : 0;
                            total_required_qty += size.required_qty ? parseInt(size.required_qty) : 0;
                        }
                    });
                });

                const total_booking_price = total_item > 0 ? total_unit_price / total_item : 0;
                const total_u_price = total_item > 0 ? total_unit_price / total_item : 0;
                const total_bk_consumption = total_consumption_item > 0 ? total_unit_consumption / total_consumption_item : 0;

                this.bookingItem.total_booking_price = parseFloat(total_booking_price).toFixed(2);
                this.bookingItem.total_unit_price = total_booking_qty > 0 ? parseFloat((total_booking_value > 0 ? parseFloat(total_booking_value) : 0) / parseInt(Math.round(total_booking_qty))).toFixed(2) : 0;
                this.bookingItem.total_booking_price_variation = (parseFloat(this.bookingItem.total_price||0) - parseFloat(total_booking_price||0)).toFixed(2);
                this.bookingItem.total_booking_required_qty = parseInt(Math.round(total_required_qty));
                this.bookingItem.total_booking_qty = parseInt(Math.round(total_booking_qty));
                this.bookingItem.total_booking_value = parseFloat(total_booking_value).toFixed(2);
                this.bookingItem.total_unit_consumption = parseFloat(total_bk_consumption).toFixed(4);

                // if (parseFloat(total_bk_price).toFixed(4) > parseFloat(total_order_price).toFixed(4)) {
                //     this.priceFlag = true;
                // } else {
                //     this.priceFlag = false;
                // }
                // if (parseFloat(total_bk_consumption).toFixed(4) > parseFloat(order_consumption).toFixed(4)) {
                //     this.comsumptionFlag = true;
                // } else {
                //     this.comsumptionFlag = false;
                // }

        },
        handleFilesUpload(event) {
            const files = Array.from(event.target.files || []);
            if (!files.length) return;

            // Ensure reactive property exists
            if (!this.bookingItem.uploadedFiles) {
                this.$set(this.bookingItem, 'uploadedFiles', []);
            }
            // files.forEach(f => this.bookingItem.uploadedFiles.push(f));
            files.forEach(file => {
            const previewUrl = URL.createObjectURL(file);
            // Store both file and its preview URL
            this.bookingItem.uploadedFiles.push({ file, name: file.name, type: file.type, previewUrl });
            });
            if (this.$refs.fileInput) this.$refs.fileInput.value = null;
        },
        handleDrop(e) {
            e.preventDefault();
            e.stopPropagation();

            const files = Array.from(e.dataTransfer.files || []);
            if (!files.length) return;
            if (!this.bookingItem.uploadedFiles) {
                this.$set(this.bookingItem, 'uploadedFiles', []);
            }
            // files.forEach(f => this.bookingItem.uploadedFiles.push(f));
            files.forEach(file => {
            const previewUrl = URL.createObjectURL(file);
            this.bookingItem.uploadedFiles.push({ file, name: file.name, type: file.type, previewUrl });
            });
        },
        removeFile(index) {
            if (!this.bookingItem.uploadedFiles || !this.bookingItem.uploadedFiles.length) return;
            this.bookingItem.uploadedFiles.splice(index, 1);
        },
        isImage(fileObj) {
            return fileObj.type && fileObj.type.startsWith("image/");
        },

        getPreview(fileObj) {
            return fileObj.previewUrl || URL.createObjectURL(fileObj.file || fileObj);
        },
        closeModal() {
            this.showUploadModal = false;
        }
    },
    computed: {
        totalGarmentQty() {
            this.bookingItem.total_garments_qty = parseInt(this.bookingItem.booking_data.reduce((total, {garments_qty}) => parseFloat(total) + parseFloat(garments_qty||0), 0));
            return this.bookingItem.total_garments_qty;
        },
        totalBookingQty() {
            this.bookingItem.total_booking_qty = parseInt(this.bookingItem.booking_data.reduce((total, {booking_qty}) => parseFloat(total) + parseFloat(booking_qty||0), 0));
            return this.bookingItem.total_booking_qty;
        },
        totalRequireQty() {
            this.bookingItem.total_required_qty = parseInt(this.bookingItem.booking_data.reduce((total, {required_qty}) => parseFloat(total) + parseFloat(required_qty||0), 0));
            return this.bookingItem.total_required_qty;
        },
        totalBookingValue() {
            this.bookingItem.total_booking_value = parseInt(this.bookingItem.booking_data.reduce((total, {booking_value}) => parseFloat(total) + parseFloat(booking_value||0), 0));
            return this.bookingItem.total_booking_value;
        },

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
  background-color: #f1f8ff;
  border-color: #007bff;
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
</style>