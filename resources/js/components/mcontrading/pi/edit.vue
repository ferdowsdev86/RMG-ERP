<template>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h4 class="card-title">Edit Booking - {{ form.booking_id }}</h4>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-md-3">
                            <label>Date and Time *</label>
                            <input type="datetime-local" v-model="form.dateTime" class="form-control" />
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
                                            <v-select :options="attrs.products" :reduce="(i) => i.id" label="name"
                                                v-model="item.product_id" @input="onProductSelect(index)"
                                                placeholder="Select Product"></v-select>
                                        </td>
                                        <td>
                                            <input v-model="item.category" class="form-control" readonly>
                                        </td>
                                        <td>
                                            <input v-model="item.uom" class="form-control" readonly>
                                        </td>
                                        <td>
                                            <input v-model="item.quantity" type="number" class="form-control"
                                                placeholder="Quantity *">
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
                            <button class="btn btn-info mr-2" @click="updateBooking">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "BookingEdit",
    props: ["attrs"],
    data() {
        return {
            form: {
                id: null,
                booking_id: "",
                dateTime: "",
                supplier_id: null,
                notes: "",
                items: []
            }
        };
    },
    created() {
        this.loadBookingData();
    },
    methods: {
        loadBookingData() {
            if (this.attrs.booking) {
                this.form.id = this.attrs.booking.id;
                this.form.booking_id = this.attrs.booking.booking_id;
                this.form.dateTime = this.formatDateTimeForInput(this.attrs.booking.date_time);
                this.form.supplier_id = parseInt(this.attrs.booking.supplier_id);
                this.form.notes = this.attrs.booking.remarks || "";

                // Load booking items
                this.form.items = this.attrs.booking.booking_child.map(item => {
                    const product = this.attrs.products.find(p => p.id === parseInt(item.product_id));
                    return {
                        product_id: parseInt(item.product_id),
                        category: product ? product.category_name : "",
                        uom: product ? product.uom_name : "",
                        quantity: item.qty
                    };
                });
            }
        },
        formatDateTimeForInput(dateTimeString) {
            if (!dateTimeString) {
                return new Date(new Date().getTime() - new Date().getTimezoneOffset() * 60000)
                    .toISOString()
                    .slice(0, 16);
            }
            const date = new Date(dateTimeString);
            return date.toISOString().slice(0, 16);
        },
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
                this.form.items[index].category = selectedProduct.category_name || "";
                this.form.items[index].uom = selectedProduct.uom_name || "";
            } else {
                this.form.items[index].category = "";
                this.form.items[index].uom = "";
            }
        },
        async updateBooking() {
            try {
                const payload = {
                    date_time: this.form.dateTime,
                    supplier_id: this.form.supplier_id,
                    notes: this.form.notes,
                    items: this.form.items
                        .filter(item => item.product_id && item.quantity)
                        .map(item => ({
                            product_id: item.product_id,
                            quantity: item.quantity
                        }))
                };
                const res = await axios.put(`/mcontrading/bookings/${this.form.id}`, payload);

                if (res.data.success) {
                    window.location.href = '/mcontrading/bookings';
                    // Optional: redirect or refresh
                } else {
                    console.error("Update error:", res.data.message);
                }
            } catch (error) {
                console.error("Update error:", error);
            }
        }
    }
};
</script>
