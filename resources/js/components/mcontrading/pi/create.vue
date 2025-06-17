<template>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0"><i class="fa fa-plus-circle"></i> PI Create</h4>
                    <div class="card-tools">
                        <div class="input-group">
                            <input placeholder="Booking ID" v-model="booking.search" class="form-control bg-white">
                            <div class="input-group-append">
                                <div class="input-group-text p-0">
                                    <a type="button" @click="bookingSearch" class="btn btn-sm btn-primary"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="form.supplier_id" :options="attrs.suppliers" :reduce="(i) => i.id" label="name"
                                    placeholder="Select Supplier" id="supplier"> </v-select>
                                <label for="supplier">Supplier </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="form.pi_category" :options="pi_categories"
                                    placeholder="Choose PI Category..." id="pi-category"> </v-select>
                                <label for="pi-category">PI Category </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="form.ship_mode" :options="attrs.ship_modes"
                                    label="shipping_mode_name" :reduce="shipping_mode_name=>shipping_mode_name.id"
                                    placeholder="Choose shipping mode..." id="ship-mode">
                                    <template slot="option.id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline;">
                                            <p>{{ option.shipping_mode_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="ship-mode">Ship Mode </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class="form-control" placeholder="Enter PI Number..." v-model="form.pi_no">
                                <label>PI No</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" class="form-control" id="pi-date" placeholder="PI Date" v-model="form.pi_date">
                                <label for="pi-date">PI Date</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label mb-0">
                                <input type="file" id="pi-file" placeholder="PI file" @change="fileChange">
                                <label for="pi-file">PI Upload</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-lg-12">
                            <table class="table table-bordered mt-3">
                                <thead class="bg-primary text-white">
                                    <tr class="text-center">
                                        <th></th>
                                        <th>Sl</th>
                                        <th>Product</th>
                                        <th>UOM</th>
                                        <th>Unit Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in form.items" :key="index">
                                        <td class="text-center">
                                            <a @click="removeRow(index)">
                                                <i class="fa fa-times-circle fa-2x text-danger"></i>
                                            </a>
                                        </td>
                                        <td class="text-center">{{ index + 1 }}</td>
                                        <td style="width: 40%;">
                                            <v-select :options="items" :reduce="(i) => i.id" label="name" v-model="item.product_id" @input="onProductSelect(index)" placeholder="Select Product"></v-select>
                                        </td>
                                        <td>
                                            <input v-model="item.uom" class="form-control" readonly>
                                        </td>                                        
                                        <td>
                                            <input v-model="item.unit_price" @input="price_calc(item)" step="0.01" type="number" class="form-control text-right" placeholder="Unit Price">
                                        </td>
                                        <td>
                                            <input v-model="item.qty" @input="price_calc(item)" type="number" step="0.01" class="form-control text-center" placeholder="Qty">
                                        </td>
                                        <td>
                                            <input v-model="item.total" type="number" class="form-control text-right" placeholder="Total" readonly>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4">
                                            <a @click="addRow" class="text-primary"> 
                                                <i class="fa fa-plus-circle"></i> Add More Item 
                                            </a>
                                        </th>
                                        <th class="text-right">Grand Total</th>
                                        <th class="text-center">{{ grandQty }}</th>
                                        <th class="text-right">{{ grandTotal }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <template v-if="grandTotal > 0">
                        <div class="form-group row">
                            <div class="col-lg-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">LC Portion</div>
                                    </div>
                                    <input type="number" class="form-control" v-model="form.pi_lc_portion" @input="calc_lc_cash_portion(1)">
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">TT Portion</div>
                                    </div>
                                    <input type="number" class="form-control" v-model="form.pi_cash_portion" @input="calc_lc_cash_portion(2)">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-6" v-if="form.pi_lc_portion > 0">
                                <h4>LC Portion</h4>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl</th>
                                            <th>Item</th>
                                            <th>Qty</th>
                                            <th>UOM</th>
                                            <th>Unit Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>                                        
                                        <template v-for="(dt, i) in form.items">
                                            <tr v-if="dt.item_name" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td>{{ dt.item_name }}</td>
                                                <td class="text-center">{{ dt.qty }}</td>
                                                <td class="text-center">{{ dt.uom }}</td>
                                                <td class="text-right">
                                                    <input type="text" step="0.01" class="form-control text-right" @input="onChangeUnit(dt, 1)" v-model="dt.unit_price_lc">
                                                </td>
                                                <td class="text-right">{{ parseFloat(dt.qty * dt.unit_price_lc).toFixed(2) }}</td>
                                            </tr>
                                        </template>
                                        <!-- <template v-for="(lcDt, lcDtI) in form.adjustedItems">
                                            <tr v-if="lcDt.item_name" :key="lcDtI">
                                                <td class="text-center">{{ lcDtI+1 }}</td>
                                                <td>{{ lcDt.item_name }}</td>
                                                <td class="text-center">{{ lcDt.qty }}</td>
                                                <td class="text-center">{{ lcDt.uom }}</td>
                                                <td class="text-right">
                                                    <input type="text" step="0.01" class="form-control text-right" @input="rowCalc(lcDt)" v-model="lcDt.unit_price">
                                                </td>
                                                <td class="text-right">{{ lcDt.total }}</td>
                                            </tr>
                                        </template> -->
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2" class="text-right">Total</th>
                                            <th></th>
                                            <th></th>
                                            <th class="text-right"></th>
                                            <th class="text-right">{{ form.pi_lc_portion }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="col-lg-6" v-if="form.pi_cash_portion > 0">
                                <h4>TT Portion</h4>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl</th>
                                            <th>Item</th>
                                            <th>Qty</th>
                                            <th>UOM</th>
                                            <th class="text-right">Unit Price</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(dt, i) in form.items">
                                            <tr v-if="dt.item_name" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td>{{ dt.item_name }}</td>
                                                <td class="text-center">{{ dt.qty }}</td>
                                                <td class="text-center">{{ dt.uom }}</td>
                                                <td class="text-right">
                                                    <input type="text" step="0.01" class="form-control text-right" @input="onChangeUnit(dt, 2)" v-model="dt.unit_price_tt">
                                                </td>
                                                <td class="text-right">{{ parseFloat(dt.qty * dt.unit_price_tt).toFixed(2) }}</td>
                                            </tr>
                                        </template>
                                        <!-- <template v-for="(lcTt, lcTtI) in form.adjustedItemsTT">
                                            <tr v-if="lcTt.item_name" :key="lcTtI">
                                                <td class="text-center">{{ lcTtI+1 }}</td>
                                                <td>{{ lcTt.item_name }}</td>
                                                <td class="text-center">{{ lcTt.qty }}</td>
                                                <td class="text-center">{{ lcTt.uom }}</td>
                                                <td class="text-right">
                                                    <input type="number" step="0.01" class="form-control text-right" @input="rowCalc(lcTt)" v-model="lcTt.unit_price">
                                                </td>
                                                <td class="text-right">{{ lcTt.total }}</td>
                                            </tr>    
                                        </template> -->
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2" class="text-right">Total</th>
                                            <th></th>
                                            <th></th>
                                            <th class="text-right"></th>
                                            <th class="text-right">{{ form.pi_cash_portion }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </template>
                    
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <label>Notes:</label>
                            <textarea v-model="form.notes" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <button class="btn btn-primary" @click="save">Submit</button>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "PICreate",
    props: ["attrs"],
    data() {
        return {
            pi_categories: ['Foreign', 'Local'],
            pi_types:[{name:'Direct PI',value:1},{name:'Chemical PI',value:2},{name:'Machinery PI',value:3},{name:'Others PI',value:4},{name:'MCon Trading PI',value:5}],
            items: [],
            booking: {
                search: ''
            },
            itemUnitPrice: 0,
            form: {
                attachments: "",
                supplier_id: null,
                pi_no: "",
                pi_date: "",
                notes: "",
                unit_id: 20,
                pi_type: 5,
                pi_category: "",
                ship_mode: "",
                total_qty: this.grandQty,
                total_value: this.grandTotal,
                pi_lc_portion: 0,
                pi_cash_portion: 0,
                adjustedItems: [],
                adjustedItemsTT: [],
                items: [
                    {
                        item_name: "",
                        product_id: "",
                        category_id: "",
                        category_name: "",
                        uom: "",
                        uom_id: "",
                        qty: "",
                        unit_price: "",
                        total: "",
                        unit_price_lc: "",
                        total_lc_val: "",
                        unit_price_tt: "",
                        total_tt_val: ""
                    }
                ]
            }
        };
    },

    mounted() {
        this.items = this.attrs.products;
        console.log(this.items);

        this.applyReducedTotal();
        this.applyReducedTotalTT();
    },
    
    computed: {
        grandQty() {
            return this.form.items.reduce((sum, item) => {
                return sum + parseFloat(item.qty || 0);
            }, 0);
        },
        grandTotal() {
            return this.form.items.reduce((sum, item) => {
                return sum + parseFloat(item.total || 0);
            }, 0);
        },
    },

    methods: {
        price_calc(row){
            row.total = row.qty * row.unit_price;
            this.calc_lc_cash_portion(2);
        },
        onChangeUnit(val, num){
            if(num === 1){
                val.unit_price_tt = parseFloat(val.unit_price - val.unit_price_lc);
            } else {
                val.unit_price_lc = parseFloat(val.unit_price - val.unit_price_tt);
            }

            this.form.pi_lc_portion = this.form.items.reduce((sum, item) => {
                console.log(parseFloat(item.unit_price_lc) * parseFloat(item.qty));
                return sum + parseFloat(item.unit_price_lc) * parseFloat(item.qty);
            }, 0);

            this.form.pi_cash_portion = this.form.items.reduce((sum, item) => {
                console.log(parseFloat(item.unit_price_tt) * parseFloat(item.qty));
                return sum + parseFloat(item.unit_price_tt) * parseFloat(item.qty);
            }, 0);
        },
        calc_lc_cash_portion(type){
            if(type == 1){
                this.form.pi_cash_portion = this.grandTotal - this.form.pi_lc_portion;
            } else {
                this.form.pi_lc_portion = this.grandTotal - this.form.pi_cash_portion;
            }

            const originalTotal = this.form.items.reduce((sum, item) => {
                return sum + parseFloat(item.unit_price) * parseFloat(item.qty);
            }, 0);
            
            this.form.items = this.form.items.map(item => {
                // console.log(k, ind); 
                const itemTotal = parseFloat(item.unit_price) * parseFloat(item.qty);
                const ratio = itemTotal / originalTotal;

                const newItemTotal = ratio * this.form.pi_lc_portion;
                const newUnitPrice = newItemTotal / parseFloat(item.qty);
                const newUnitPriceTT = item.unit_price - newUnitPrice;
                const newTotalPriceTT = newUnitPriceTT * item.qty;
                return {
                    ...item,
                    master_unit_price: item.unit_price,
                    unit_price_lc: parseFloat(newUnitPrice).toFixed(2),
                    total_lc_val: parseFloat(newItemTotal).toFixed(2),
                    unit_price_tt: parseFloat(newUnitPriceTT).toFixed(2),
                    total_tt_val: parseFloat(newTotalPriceTT).toFixed(2)
                };
            });

            console.log(this.form.items);

            // this.applyReducedTotal();
            // this.applyReducedTotalTT();
        },
        applyReducedTotal(i = null) {
            const originalTotal = this.form.items.reduce((sum, item) => {
                return sum + parseFloat(item.unit_price) * parseFloat(item.qty);
            }, 0);

            this.form.adjustedItems = this.form.items.map(item => {
                const itemTotal = parseFloat(item.unit_price) * parseFloat(item.qty);
                const ratio = itemTotal / originalTotal;

                const newItemTotal = ratio * this.form.pi_lc_portion;
                const newUnitPrice = newItemTotal / parseFloat(item.qty);
                return {
                    ...item,
                    master_unit_price: item.unit_price,
                    unit_price: newUnitPrice.toFixed(2),
                    total: newItemTotal.toFixed(2)
                };
            });
        },
        applyReducedTotalTT(i = null) {
            const originalTotal = this.form.items.reduce((sum, item) => {
                return sum + parseFloat(item.unit_price) * parseFloat(item.qty);
            }, 0);

            this.form.adjustedItemsTT = this.form.items.map(item => {
                const itemTotal = parseFloat(item.unit_price) * parseFloat(item.qty);
                const ratio = itemTotal / originalTotal;

                const newItemTotal = ratio * this.form.pi_cash_portion;
                const newUnitPrice = newItemTotal / parseFloat(item.qty);
                return {
                    ...item,
                    unit_price: newUnitPrice.toFixed(2),
                    total: newItemTotal.toFixed(2)
                };
            });
        },

        bookingSearch(){
            axios.get('/merch/booking/search', {
                params: {terms: this.booking.search}
            })
            .then(rsp => {
                console.log(rsp);
                if(rsp.data.type === 'success'){
                    let uoms = this.attrs.uoms;
                    rsp.data.data.forEach((row, index) => {
                        this.form.items.push({
                            item_name: row.name,
                            product_id: row.item_id,
                            category_id: row.category_id,
                            category_name: row.category_name,
                            uom: uoms[row.uom_id]?.unit_name,
                            uom_id: row.uom_id,
                            qty: row.qty,
                            unit_price: 0,
                            total: 0
                        });
                    });
                }else{
                    $.notify(rsp.data.msg, rsp.data.type);
                }
            });
        },        
        fileChange(e) {
            this.form.attachments = e.target.files[0];
        },
        addRow() {
            this.form.items.push({
                item_name: "",
                product_id: "",
                category_id: "",
                category_name: "",
                uom: "",
                uom_id: "",
                qty: "",
                unit_price: "",
                total: ""
            });
        },
        removeRow(index) {
            this.form.items.splice(index, 1);
            this.calc_lc_cash_portion(2);
        },
        onProductSelect(index) {
            // console.log(this.form.items[index]);
            const selectedId = this.form.items[index].product_id;
            const selectedProduct = this.items.find(i => i.id === selectedId);
            if (selectedProduct) {
                this.form.items[index].item_name = selectedProduct.name;
                this.form.items[index].product_id = selectedId;
                this.form.items[index].category_id = selectedProduct.category_id || "";
                this.form.items[index].category_name = selectedProduct.category_name || "";
                this.form.items[index].uom = selectedProduct.uom_name || "";
                this.form.items[index].uom_id = selectedProduct.uom_id || "";
                // console.log(this.form.items[index].item_name, selectedProduct.name);
            }
        },
        async save() {
            try {
                // Validate form
                // if (!this.form.supplier_id) {
                //     alert('Please select a supplier');
                //     // this.$toast.error('Please select a supplier');
                //     return;
                // }

                // if (this.form.items.length === 0) {
                //     this.$toast.error('Please add at least one product');
                //     return;
                // }

                // Validate each item
                // for (let item of this.form.items) {
                //     if (!item.product_id) {
                //         this.$toast.error('Please select a product for all items');
                //         return;
                //     }
                //     if (!item.qty || item.qty <= 0) {
                //         this.$toast.error('Please enter a valid qty for all items');
                //         return;
                //     }
                // }

                // Prepare payload
                const payload = {
                    supplier_id: this.form.supplier_id,
                    pi_no: this.form.pi_no,
                    pi_date: this.form.pi_date,
                    notes: this.form.notes,
                    unit_id: 20,
                    pi_type: 5,
                    pi_category: this.form.pi_category,
                    ship_mode: this.form.ship_mode,
                    total_qty: this.grandQty,
                    total_value: this.grandTotal,
                    pi_lc_portion: this.form.pi_lc_portion,
                    pi_cash_portion: this.form.pi_cash_portion,
                    adjustedItems: this.form.adjustedItems,
                    adjustedItemsTT: this.form.adjustedItemsTT,
                    items: this.form.items.map(item => ({                
                        product_id: item.product_id,
                        category_id: parseInt(item.category_id),
                        qty: parseFloat(item.qty),
                        unit_price: item.unit_price,
                        total: item.total,
                        uom_id: parseInt(item.uom_id)
                    }))
                };

                // Submit to backend
                const rsp = await axios.post('/mcontrading/pi', payload);
                console.log(rsp);
                if (rsp.data.type) {
                    console.log('Redirecting to listing page');
                    window.location.href = rsp.data.url;
                } else {
                    console.error('Failed to save booking:', rsp.data.message);
                }
            } catch (err) {
                console.error('Error saving booking:', err);
                // let message = 'Failed to save booking';
                // if (err.response && err.response.data && err.response.data.message) {
                //     message = err.response.data.message;
                // }
                // this.$toast.error(message);
            }
        }
    }
};
</script>

<style scoped>
.card-title {
    font-weight: bold;
}
input.form-control{
    border-radius: 3px;
}
</style>
