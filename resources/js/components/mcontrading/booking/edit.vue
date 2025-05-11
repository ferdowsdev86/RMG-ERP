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
                            <v-select :options="attrs.suppliers" :reduce="(i) => i.id" label="name"
                                v-model="form.supplier_id" placeholder="Select Supplier" />
                        </div>
                    </div>

                    <table class="table table-bordered mt-3">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>S.No</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>UOM</th>
                                <th>Quantity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in form.items" :key="index">
                                <td>{{ index + 1 }}</td>
                                <td style="width: 40%;">
                                    <v-select :options="attrs.products" :reduce="(i) => i.id" label="name"
                                        v-model="item.product_id" @input="onProductSelect(index)"
                                        placeholder="Select Product" />
                                </td>
                                <td>
                                    <input v-model="item.category" class="form-control" readonly />
                                </td>
                                <td>
                                    <input v-model="item.uom" class="form-control" readonly />
                                </td>
                                <td>
                                    <input v-model="item.quantity" type="number" class="form-control"
                                        placeholder="Quantity *" />
                                </td>
                                <td>
                                    <button class="btn btn-danger btn-md" @click="removeRow(index)">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end mb-3">
                        <button class="btn btn-success mr-3 btn-md text-white" @click="addRow">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>

                    <div class="form-group">
                        <label>Notes:</label>
                        <textarea v-model="form.notes" rows="4" class="form-control"></textarea>
                    </div>

                    <div class="text-right">
                        <button class="btn btn-primary" @click="updateBooking">Update Booking</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "BookingEdit",
    data() {
        return {
            form: {
                booking_id: "",
                dateTime: "",
                supplier_id: null,
                notes: "",
                items: []
            }
        };
    },
    props: ["attrs"],
    created() {
        // console.log(this.attrs);
        console.log(this.form);
        this.loadBookingData();
    },
    methods: {
        loadBookingData() {
            if (this.attrs.booking) {
                this.form.booking_id = this.attrs.booking.booking_id;
                this.form.dateTime = this.formatDateTimeForInput(this.attrs.booking.date_time);
                this.form.supplier_id = parseInt(this.attrs.booking.supplier_id);
                this.form.notes = this.attrs.booking.notes || "";
                
                // Load booking items
                this.form.items = this.attrs.booking.booking_child.map(item => {
                    console.log("item",item);
                    const product = this.attrs.products.map(p => p.id).includes(parseInt(item.product_id)) ? this.attrs.products.find(p => p.id === parseInt(item.product_id)) : null;
                    console.log("p",product);
                    return {
                        product_id: parseInt(item.product_id),
                        category: product ? product?.category_name : "",
                        uom: product ? product?.uom_name : "",
                        quantity: item.qty
                    };
                });
            }
        },
        formatDateTimeForInput(dateTimeString) {
            if (!dateTimeString) return new Date(new Date().getTime() - new Date().getTimezoneOffset() * 60000)
                    .toISOString()
                    .slice(0, 16);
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
            const selectedProduct = this.attrs.products.find(p => p.product_id === selectedProductId);

            if (selectedProduct) {
                // If `product` has `category_name` and `uom_name`:
                this.form.items[index].category = selectedProduct.category_name || "";
                this.form.items[index].uom = selectedProduct.uom_name || "";
            }
        },
        async updateBooking() {
            try {
                const payload = {
                    date_time: this.form.dateTime,
                    supplier_id: this.form.supplier_id,
                    notes: this.form.notes,
                    items: this.form.items
                        .filter(item => item.product_id && item.quantity) // Filter out empty rows
                        .map(item => ({
                            product_id: item.product_id,
                            quantity: item.quantity
                        }))
                };

                const res = await axios.put(`/mcontrading/bookings/${this.booking_id}`, payload);

                if (res.data.success) {
                    alert("Booking updated successfully!");
                    // You might want to redirect or refresh data here
                } else {
                    alert("Failed to update booking: " + (res.data.message || ""));
                }
            } catch (error) {
                console.error("Update error:", error);
                alert("Error updating booking: " + (error.response?.data?.message || error.message));
            }
        }
    }
};
</script>