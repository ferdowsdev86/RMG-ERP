<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addqtySeg"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Buyer Wise Item List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editqtySeg(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteqtySeg(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                    <!-- delete modal -->
                    <v-dialog v-model="dialogDelete" max-width="500px">
                        <v-card>
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.tape_color}}?</v-card-title>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                                <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                                <v-spacer></v-spacer>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- delete modal -->
                </v-app>
            </div>
        </div>

        <!-- Start :: Add Edit Modal -->
        <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{modalTitle}}</h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i class="fa fa-window-close text-white"></i></a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.buyer_id" :options="buyerList" label="b_shortname" :reduce="buyer=>buyer.b_id" id="buyer"> </v-select>
                                                    <label for="buyer">Buyer</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.item_id" :options="itemList" label="item_name" :reduce="item=>item.id" id="item"> </v-select>
                                                    <label for="item">Item</label>
                                                </div>
                                            </div>

                                            <div class="col-12" v-if="modalType === 'Update'">
                                                <div class="row" v-for="(qtySeg,index) in fields.qtySeg" :key="index">
                                                    <div class="col">
                                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'form_qty-'+index" v-model="qtySeg.form_qty" placeholder="Form Qty" autocomplete="off" />
                                                            <label :for="'form_qty-'+index">Form Qty</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'to_qty-'+index" v-model="qtySeg.to_qty" placeholder="To Qty" autocomplete="off" />
                                                            <label :for="'to_qty-'+index">To Qty</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'extra_qty-'+index" v-model="qtySeg.extra_qty" placeholder="Extra Qty" autocomplete="off" />
                                                            <label :for="'extra_qty-'+index">Extra Qty</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12" v-if="modalType === 'Add'">
                                                <div class="row" v-for="(qtySeg,index) in fields.qtySeg" :key="index">
                                                    <div class="col">
                                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'form_qty-'+index" v-model="qtySeg.form_qty" placeholder="Form Qty" autocomplete="off" />
                                                            <label :for="'form_qty-'+index">Form Qty</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'to_qty-'+index" v-model="qtySeg.to_qty" placeholder="To Qty" autocomplete="off" />
                                                            <label :for="'to_qty-'+index">To Qty</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                            <input type="text" class="form-control" :id="'extra_qty-'+index" v-model="qtySeg.extra_qty" placeholder="Extra Qty" autocomplete="off" />
                                                            <label :for="'extra_qty-'+index">Extra Qty</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1" v-if="index == 0">
                                                        <button type="button" class="btn btn-xs btn-success text-white mt-2" @click="addqtySegRow">
                                                            <i class="ace-icon fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-1" v-if="index !== 0">
                                                        <button class="btn btn-xs btn-danger text-white mt-2" @click.prevent="removeqtySegRow(index)">
                                                            <i class="ace-icon fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()">{{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
    </div>
</template>
<script>
    export default {
        name: "buyerWiseItem",
        data() {
            return {
                dialogDelete: false,
                dialogExcel: false,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    buyer_id: "",
                    item_id: "",
                    qtySeg: [{ form_qty: "", to_qty: "", extra_qty: "" }],
                },
                fieldsEdit: {
                    supplier_id: "",
                    tape_color: "",
                },
                search: "",
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        //   width: "7%",
                        divider: true,
                        class: "custom-header",
                    },
                    {
                        text: "Buyer",
                        value: "buyer.b_shortname",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Item",
                        value: "item.item_name",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Actions",
                        value: "actions",
                        //   width: "25%",
                        align: "center",
                        sortable: false,
                        divider: true,
                    },
                ],
                tableData: [],
                buyerList: [],
                itemList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.buyerWiseItem;

            this.buyerList = Object.values(this.attributes.buyer);
            this.itemList = Object.values(this.attributes.item);
        },
        computed: {
            filteredData() {
                let conditions = [];

                if (conditions.length > 0) {
                    return this.tableData.filter((data) => {
                        return conditions.every((condition) => {
                            return condition(data);
                        });
                    });
                }
                return this.tableData;
            },
        },
        methods: {
            addqtySeg() {
                this.fields = {
                    buyer_id: "",
                    item_id: "",
                    qtySeg: [{ form_qty: 1, to_qty: "", extra_qty: "" }],
                };
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = `Buyer Wise Item`;
            },
            deleteqtySeg(data, k) {
                this.fields = {
                    buyer_id: "",
                    item_id: "",
                    qtySeg: [{ form_qty: "", to_qty: "", extra_qty: "" }],
                };
                this.dialogDelete = true;
                this.fields.id = data.id;
                this.fields.tape_color = data.tape_color;
                this.fields.index = k;
            },
            addqtySegRow() {
                if (isNaN(parseInt(this.fields.qtySeg[this.fields.qtySeg.length - 1]["to_qty"]))) {
                    $.notify("To Qty Null", "error");
                } else if (parseInt(this.fields.qtySeg[this.fields.qtySeg.length - 1]["to_qty"]) < parseInt(this.fields.qtySeg[this.fields.qtySeg.length - 1]["form_qty"])) {
                    $.notify("Form Qty greater than To Qty", "error");
                    this.fields.qtySeg[this.fields.qtySeg.length - 1]["to_qty"] = "";
                } else {
                    this.fields.qtySeg.push({ form_qty: "", to_qty: "", extra_qty: "" });
                    this.fields.qtySeg[this.fields.qtySeg.length - 1]["form_qty"] = parseInt(this.fields.qtySeg[this.fields.qtySeg.length - 2]["to_qty"]) + 1;
                }
            },
            removeqtySegRow(index) {
                if (this.fields.qtySeg.length !== 1) {
                    this.fields.qtySeg.splice(index, 1);
                }
            },
            deleteConfirm() {
                try {
                    axios
                        .delete("/merch/setup/buyer_wise_item/" + this.fields.id)

                        .then((response) => {
                            if (response.data.type === "success") {
                                var k = this.fields.index;
                                this.filteredData.splice(k, 1);
                                this.dialogDelete = false;
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }
            },
            editqtySeg(data, k) {
                this.fields.buyer_id = parseInt(data.buyer_id);
                this.fields.item_id = parseInt(data.item_id);
                this.fields.qtySeg = JSON.parse(data.qty_seg);
                this.fields.id = data.id;
                this.fields.index = k;
                this.dialog = true;
                this.modalType = "Update";
                this.modalTitle = `Edit`;
            },

            update() {
                try {
                    axios.patch("/merch/setup/buyer_wise_item/" + this.fields.id, this.fields).then((response) => {
                        var k = this.fields.index;
                        console.log(response.data.value);
                        if (response.data.status === true) {
                            this.filteredData[k].id = response.data.value.id;
                            this.filteredData[k].buyer = response.data.value.buyer;
                            this.filteredData[k].item = response.data.value.item;
                            this.filteredData[k].buyer_id = response.data.value.buyer_id;
                            this.filteredData[k].item_id = response.data.value.item_id;
                            this.filteredData[k].qty_seg = response.data.value.qty_seg;
                            this.fields = {
                                buyer_id: "",
                                item_id: "",
                                qtySeg: [{ form_qty: "", to_qty: "", extra_qty: "" }],
                            };
                        }
                        this.dialog = false;
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            save() {
                axios.post("/merch/setup/buyer_wise_item", this.fields).then((response) => {
                    console.log(this.filteredData);
                    if (response.data.status === true) {
                        for (let i = 0; i < Object.values(response.data.value).length; i++) {
                            this.filteredData.unshift(response.data.value[i]);
                        }
                        this.dialog = false;
                    }
                    this.fields = {
                        buyer_id: "",
                        item_id: "",
                        qtySeg: [{ form_qty: "", to_qty: "", extra_qty: "" }],
                    };

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },
        },
    };
</script>
<style>
    .vs__search,
    .vs__search:focus {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background: none;
        border: 1px solid transparent;
        border-left: none;
        box-shadow: none;
        color: var(--vs-search-input-color);
        flex-grow: 1;
        font-size: var(--vs-font-size);
        line-height: var(--vs-line-height);
        margin: 4px 0 0;
        max-width: 100%;
        outline: none;
        padding: 0 7px;
        width: 0;
        z-index: 1;
        height: 20px;
    }
</style>
