<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-3 col-sm-12">
                                <div class="form-group has-float-label">
                                    <v-select v-model="inputField.buyer" :options="buyerList" label="b_shortname" :reduce="(buyer) => buyer.b_id" @input="dataChange(1)" placeholder="Choose buyer..." id="buyer"></v-select>
                                    <label for="buyer">Buyer</label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-12">
                                <div class="form-group has-float-label">
                                    <v-select v-model="inputField.style" :options="styleList" label="stl_product_name" :reduce="(style) => style.stl_id" @input="dataChange(2)" placeholder="Choose Style..."></v-select>
                                    <label for="from_date">Style</label>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-12">
                                <div class="form-group has-float-label">
                                    <v-select v-model="inputField.order" :options="orderList" label="order_code" :reduce="(order) => order.order_id" @input="dataChange(3)" placeholder="Choose Order..."></v-select>
                                    <label for="from_date">Order</label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-12">
                                <div class="form-group has-float-label">
                                    <v-select v-model="inputField.po_id" :options="poList" @input="dataChange(4)" @search="onSearchInvoice" label="po_no" :reduce="(po) => po.po_id" placeholder="Choose PO..." id="po"></v-select>
                                    <label for="po">PO</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="item_section">
                                    <table class="table table-bordered table-hover table-fixed table-head" id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                                <th width="5%">
                                                    <button class="btn btn-xs btn-outline-success" @click="addItemRow"><i class="ace-icon fa fa-plus"></i></button>
                                                </th>
                                                <th width="5%" class="vertical-align">SL</th>
                                                <th width="35%" class="vertical-align">Item</th>
                                                <th width="20%" class="vertical-align">UOM</th>
                                                <th width="15%" class="vertical-align">Available Qty</th>
                                                <th width="15%" class="vertical-align">Qty</th>
                                            </tr>
                                        </thead>

                                        <tbody class="xyz-body">
                                            <tr v-for="(item,i) in fields.item_list" :key="i" class="text-center active">
                                                <td>
                                                    <button class="btn btn-xs btn-outline-danger" @click="removeItemRow(i)"><i class="ace-icon fa fa-trash"></i></button>
                                                </td>
                                                <td>{{i+1}}</td>
                                                <td>
                                                    <v-select
                                                        v-model="item.item_id"
                                                        :options="itemList"
                                                        label="item_name"
                                                        :reduce="(item) => item.id"
                                                        @input="onItemData(i,item.item_id)"
                                                        placeholder="Choose item..."
                                                        :id="'item-'+i"
                                                    ></v-select>
                                                </td>

                                                <td>
                                                    <v-select v-model="item.uom" :options="uomList" label="measurement_name" :reduce="(uom) => uom.id" placeholder="Choose UOM..." :id="'uom-'+i"></v-select>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control" v-model="item.available_qty" readonly />
                                                </td>
                                                <td><input type="number" class="form-control" v-model="item.qty" @input="qtyCheck(i)" /></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-8 pr0">
                                <div class="form-group has-float-label mb-0">
                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-2"></div>
                            <div class="col-xs-12 col-sm-2 pr0">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="saveInvoice"><i class="fa fa-save"></i> Save</button>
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
        name: "storeInventoryRequisitionCreate",
        data() {
            return {
                url: window.location.origin,
                fields: {
                    po_id: "",
                    remarks: "",
                    item_list: [{ item_id: "", uom: "", qty: "", available_qty: "" }],
                },
                inputField: [
                    {
                        po_id: "",
                        order: "",
                        style: "",
                        buyer: "",
                    },
                ],
                getItems: [],
                poList: [],
                styleList: [],
                orderList: [],
                buyerList: [],
                itemList: [],
                uomList: [],
                selectedKey: "",
            };
        },
        props: ["attributes"],
        created() {
            this.buyerList = this.attributes.buyerList;
            this.uomList = this.attributes.uomList;
            this.fields = {
                po_id: "",
                remarks: "",
                item_list: [{ item_id: "", uom: "", qty: "", available_qty: "" }],
            };
        },
        computed: {
            filteredOptionsItem() {
                return [
                    {
                        data: this.getItems.filter((option) => {
                            return option.item_name.toLowerCase();
                        }),
                    },
                ];
            },
        },

        methods: {
            qtyCheck(i) {
                var available_qty = this.fields.item_list[i].available_qty;
                var qty = this.fields.item_list[i].qty;

                if (parseFloat(qty) >= parseFloat(available_qty)) {
                    $.notify("Received qty must be less than or equal than available qty , please try again!", "error");
                    this.fields.item_list[i].qty = null;
                }
            },
            onSearchInvoice(search) {
                axios
                    .get(this.url + "/store_inventory/requisition/filter_data", {
                        params: {
                            buyer: this.inputField.buyer,
                            order: this.inputField.order,
                            style: this.inputField.style,
                            po_id: this.inputField.po_id,
                            stage: 5,
                            search: search,
                        },
                    })
                    .then((response) => {
                        this.poList = response.data.poList;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            onItemData(index, item) {
                console.log(item);
                axios
                    .get(this.url + "/store_inventory/requisition/filter_data", {
                        params: {
                            stage: 6,
                            item: item,
                        },
                    })
                    .then((response) => {
                        if (response.data.stockDetails) {
                            this.fields.item_list[index].available_qty = response.data.stockDetails.qty;
                        }
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            addItemRow() {
                this.fields.item_list.push({ item_id: "", uom: "", qty: "", remarks: "" });
            },
            removeItemRow(index) {
                if (this.fields.item_list.length !== 1) {
                    this.fields.item_list.splice(index, 1);
                }
            },

            dataChange(stage) {
                console.log(this.inputField.buyer);
                console.log(this.inputField.order);
                console.log(this.inputField.style);
                console.log(this.inputField.po_id);

                axios
                    .get(this.url + "/store_inventory/requisition/filter_data", {
                        params: {
                            buyer: this.inputField.buyer,
                            order: this.inputField.order,
                            style: this.inputField.style,
                            po_id: this.inputField.po_id,
                            stage: stage,
                        },
                    })
                    .then((response) => {
                        console.log(response.data);
                        if (stage == 1) {
                            this.styleList = response.data.styleList;
                            this.poList = response.data.poList;
                        } else if (stage == 2) {
                            this.orderList = response.data.orderList;
                            this.poList = response.data.poList;
                        } else if (stage == 3) {
                            this.poList = response.data.poList;
                        } else if (stage == 4) {
                            this.itemList = response.data.itemList;
                            this.poList = response.data.poList;
                            // console.log(po,this.poList);
                            //console.log(item,this.itemList);
                        } else {
                        }
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },

            saveInvoice() {
                this.fields.po_id = this.inputField.po_id;
                axios
                    .post(this.url + "/store_inventory/requisition/requisition-operation", this.fields)
                    .then((response) => {
                        console.log(response);
                        if (response.data.type === "success") {
                            $.notify("Data Successfully Done!", "success");
                            window.location.href = response.data.url;
                        }
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
        },
    };
</script>

<style>
    .border-panel {
        border-radius: 7px;
        border: 1px solid #ccc;
    }
    #autosuggest__input {
        outline: none;
        position: relative;
        display: block;
        border: 1px solid #616161;
        padding: 10px;
        width: 100%;
        box-sizing: border-box;
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
    }

    #autosuggest__input.autosuggest__input-open {
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
    }

    .autosuggest__results-container {
        position: relative;
        width: 100%;
    }

    .autosuggest__results {
        font-weight: 300;
        margin: 0;
        position: absolute;
        z-index: 10000001;
        width: 100%;
        border: 1px solid #e0e0e0;
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 4px;
        background: white;
        padding: 0px;
    }

    .autosuggest__results ul {
        list-style: none;
        padding-left: 0;
        margin: 0;
    }

    .autosuggest__results .autosuggest__results-item {
        cursor: pointer;
        padding: 15px;
    }

    #autosuggest ul:nth-child(1) > .autosuggest__results_title {
        border-top: none;
    }

    .autosuggest__results .autosuggest__results_title {
        color: gray;
        font-size: 11px;
        margin-left: 0;
        padding: 15px 13px 5px;
        border-top: 1px solid lightgray;
    }

    .autosuggest__results .autosuggest__results-item:active,
    .autosuggest__results .autosuggest__results-item:hover,
    .autosuggest__results .autosuggest__results-item:focus,
    .autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
        background-color: #f6f6f6;
    }
    .autosuggest__results ul {
        height: 200px;
        overflow: auto;
    }
</style>
