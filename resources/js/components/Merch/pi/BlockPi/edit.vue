<template>
    <div>

        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">Block PI</div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-3">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" v-model="inputField.pi_no" class="form-control " id="pi_no"
                                        placeholder="PI NO." />
                                    <label for="pi_no">PI NO :</label>
                                </div>
                                <div class="form-group has-float-label has-required">
                                    <v-select class="select-data" v-model="inputField.contract_id" @input="contract_select"
                                        :options="Object.values(data.sales_contract)" label="lc_contract_no"
                                        :reduce="(sales_contract) => sales_contract.id"
                                        placeholder="Choose Sales Contract..."></v-select>

                                    <label for="sales_contract"> Sales Contract </label>
                                </div>
                                <div class="form-group has-float-label has-required">
                                    <v-select class="select-data" v-model="inputField.order_ids" multiple :options="order"
                                        label="order_code" :reduce="(order) => order.order_id"
                                        placeholder="Choose Order..."></v-select>

                                    <label for="order"> Order </label>
                                </div>

                            </div>
                            <div class="col-3">
                                <div class="form-group has-float-label has-required">
                                    <v-select class="select-data " v-model="inputField.unit_id"
                                        :options="Object.values(data.unit)" label="hr_unit_short_name"
                                        :reduce="(unit) => unit.hr_unit_id" placeholder="Choose Unit..."></v-select>

                                    <label for="unit"> Unit </label>
                                </div>
                                <div class="form-group has-float-label">
                                    <v-select class="select-data" v-model="inputField.item_ids" multiple
                                        :options="Object.values(data.item)" label="item_name" :reduce="(item) => item.id"
                                        placeholder="Choose Item..."></v-select>

                                    <label for="item"> Item </label>
                                </div>
                                <div class="form-group file-zone">
                                    <label>PI Upload</label>
                                    <input @change="onFileChange($event)" type="file" id="files" ref="files"
                                        multiple="multiple" />
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group has-float-label has-required">
                                    <v-select class="select-data" v-model="inputField.buyer_id"
                                        :options="Object.values(data.buyer)" label="b_name" :reduce="(buyer) => buyer.b_id"
                                        placeholder="Choose Buyer..."></v-select>

                                    <label for="buyer"> Buyer </label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="number" v-model="inputField.total_qty" class="form-control" id="total_qty"
                                        placeholder="Total Qty" />
                                    <label for="total_qty">Total Qty :</label>
                                </div>

                            </div>
                            <div class="col-3">
                                <div class="form-group has-float-label has-required">
                                    <v-select class="select-data" v-model="inputField.supplier_id"
                                        :options="Object.values(data.supplier)" label="sup_name"
                                        :reduce="(supplier) => supplier.sup_id" placeholder="Choose Supplier..."></v-select>

                                    <label for="supplier"> Supplier </label>
                                </div>
                                <div class="form-group has-float-label has-required">
                                    <input type="number" v-model="inputField.total_value" class="form-control"
                                        id="total_value" placeholder="Total Value" />
                                    <label for="total_value">Total Value :</label>
                                </div>
                            </div>
                        </div>
                        <div class="row my-0">
                            <div class="col-sm-12 py-0">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="update">
                                        <i class="fa fa-save"></i> Update
                                    </button>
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

export default {
    name: "edit",

    props: ['data'],
    data() {
        return {
            order: [],
            inputField: {
                id: null,
                unit_id: null,
                buyer_id: null,
                supplier_id: null,
                pi_no: null,
                item_ids: null,
                order_ids: null,
                contract_id: null,
                files: [],
            }
        }
    },

    created() {
        this.inputField.id = this.data.pi.id;
        this.inputField.pi_no = this.data.pi.pi_no;
        this.inputField.unit_id = this.data.pi.unit_id;
        this.inputField.unit_id = this.data.pi.unit_id ? parseInt(this.data.pi.unit_id) : null;
        this.inputField.buyer_id = this.data.pi.mr_buyer_b_id;
        this.inputField.supplier_id = this.data.pi.mr_supplier_sup_id;
        this.inputField.contract_id = this.data.pi.contract_id;
        this.inputField.total_qty = this.data.pi.total_pi_qty;
        this.inputField.total_value = this.data.pi.total_pi_value;
        this.contract_select();
        this.inputField.order_ids = Object.values(this.data.order_ids);
        this.inputField.item_ids = Object.values(this.data.item_ids);
    },
    methods: {
        contract_select() {
            if (this.inputField.contract_id) {
                axios
                    .get(
                        "/merch/get_contract_wise_order/" + this.inputField.contract_id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.order = Object.values(response.data.order);
                        } else {
                            this.order = [];
                        }
                    });
            }
        },
        onFileChange(event) {
            this.inputField.files = event.target.files;
        },
        update(e) {
            e.preventDefault();
            this.inputField.pi_no = this.inputField.pi_no ? this.inputField.pi_no.trim() : null;
            let formData = new FormData();

            for (var i = 0; i < this.inputField.files.length; i++) {
                let file = this.inputField.files[i];

                formData.append("files[" + i + "]", file);
            }
            formData.append(
                "inputField",
                JSON.stringify(this.inputField)
            );
            axios
                .post("/merch/block_pi_update/" + this.inputField.id, formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                })
                .then(function (response) {
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            window.location.href = window.location.origin + "/merch/proforma_invoice";
                        }, 500);
                    }

                    $.notify(response.data.message, response.data.type);
                });
        },


    },
    mounted() {
    }
}
</script>
<style scoped></style>
