<template>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h4 class="card-title mb-0"><i class="fa fa-plus-circle"></i> Booking Create</h4>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-md-3">
                            <label>Date and Time *</label>
                            <input type="datetime-local" v-model="form.dateTime" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label>Supplier *</label>
                            <v-select :options="attrs.suppliers" :reduce="(i) => i.id" label="name" v-model="form.supplier_id" placeholder="Select Supplier"></v-select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-lg-12">
                            <table class="table table-bordered mt-3">
                                <thead class="bg-primary text-white">
                                    <tr class="text-center">
                                        <th>Sl</th>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>UOM</th>
                                        <th>Qty</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in form.items" :key="index">
                                        <td>{{ index + 1 }}</td>
                                        <td style="width: 40%;">
                                            <v-select :options="attrs.products" :reduce="(i) => i.id" label="name" v-model="item.product_id" @input="onProductSelect(index)" placeholder="Select Product"></v-select>
                                        </td>
                                        <td>
                                            <input v-model="item.category" class="form-control" readonly>
                                        </td>
                                        <td>
                                            <input v-model="item.uom" class="form-control" readonly>
                                        </td>
                                        <td>
                                            <input v-model="item.quantity" type="number" class="form-control" placeholder="Quantity *">
                                        </td>
                                        <td class="text-center">
                                            <a class="btn btn-sm btn-danger" @click="removeRow(index)">
                                                <i class="fa fa-times-circle"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <a @click="addRow" class="text-primary"> <i class="fa fa-plus-circle"></i> Add More Item </a>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <label>Notes:</label>
                            <textarea v-model="form.notes" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <button class="btn btn-info mr-2" @click="save(true)">Save & New Booking</button>
                            <button class="btn btn-primary" @click="save(false)">Save Booking</button>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "BookingCreate",
    props: ["attrs"],
    data() {
        return {
            form: {
                dateTime: new Date(new Date().getTime() - new Date().getTimezoneOffset() * 60000)
                    .toISOString()
                    .slice(0, 16),
                supplier_id: null,
                notes: "",
                items: [
                    {
                        product_id: null,
                        category: "",
                        uom: "",
                        quantity: ""
                    }
                ]
            }
        };
    },
    methods: {
        addRow() {
            this.form.items.push({
                product_id: null,
                category: "",
                uom: "",
                quantity: ""
            });
        },
        removeRow(index) {
            this.form.items.splice(index, 1);
        },
        onProductSelect(index) {
            const selectedProductId = this.form.items[index].product_id;
            const selectedProduct = this.attrs.products.find(p => p.id === selectedProductId);

            if (selectedProduct) {
                // If `product` has `category_name` and `uom_name`:
                this.form.items[index].category = selectedProduct.category_name || "";
                this.form.items[index].uom = selectedProduct.uom_name || "";
            }
        },
        async save(newBooking) {
            try {
                // Validate form
                if (!this.form.supplier_id) {
                    this.$toast.error('Please select a supplier');
                    return;
                }

                if (this.form.items.length === 0) {
                    this.$toast.error('Please add at least one product');
                    return;
                }

                // Validate each item
                for (let item of this.form.items) {
                    if (!item.product_id) {
                        this.$toast.error('Please select a product for all items');
                        return;
                    }
                    if (!item.quantity || item.quantity <= 0) {
                        this.$toast.error('Please enter a valid quantity for all items');
                        return;
                    }
                }

                // Prepare payload
                const payload = {
                    dateTime: this.form.dateTime,
                    supplier_id: this.form.supplier_id,
                    notes: this.form.notes,
                    items: this.form.items.map(item => ({
                        product_id: item.product_id,
                        quantity: parseFloat(item.quantity)
                    }))
                };


                // Submit to backend
                const response = await axios.post('/mcontrading/bookings', payload);

                if (response.data.success) {
                    if (newBooking) {
                        // Reset form for new booking
                        this.form = {
                            dateTime: new Date(new Date().getTime() - new Date().getTimezoneOffset() * 60000)
                                .toISOString()
                                .slice(0, 16),
                            supplier_id: null,
                            notes: "",
                            items: [
                                {
                                    product_id: null,
                                    category: "",
                                    uom: "",
                                    quantity: ""
                                }
                            ]
                        };
                    } else {
                        // Redirect to listing page or show page
                        console.log('Redirecting to listing page');
                        window.location.href = '/mcontrading/bookings';
                    }
                } else {
                    console.error('Failed to save booking:', response.data.message);
                }
            } catch (error) {
                console.error('Error saving booking:', error);
                let message = 'Failed to save booking';
                if (error.response && error.response.data && error.response.data.message) {
                    message = error.response.data.message;
                }
                this.$toast.error(message);
            }
        }
    }
};
</script>

<style scoped>
.card-title {
    font-weight: bold;
}
</style>
