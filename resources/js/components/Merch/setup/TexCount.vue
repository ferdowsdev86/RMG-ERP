<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addTexCount"><i class="las la-plus-circle"></i> Add
                        New
                    </button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Tex Count List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                                      label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15"
                                                  :search="search" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white"
                                               @click="editTexCount(item, tableData.indexOf(item))"><i
                                                class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <!-- <a class="btn btn-xs btn-danger text-white"
                                               @click="deleteTexCount(item, tableData.indexOf(item))"><i
                                                class="fa fa-trash"></i></a> -->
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
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete
                                {{ fields.tex_name }}?
                            </v-card-title>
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
        <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ modalTitle }}</h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                           data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i
                            class="fa fa-window-close text-white"></i></a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <v-select v-model="fields.b_id" :options="buyerList" label="b_shortname"
                                                      :reduce="buyer=>buyer.b_id" id="buyer"></v-select>
                                            <label for="buyer">Buyer</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <v-select v-model="fields.supplier_id" :options="supplierList"
                                                      label="sup_name" :reduce="supplier=>supplier.sup_id"
                                                      id="supplier"></v-select>
                                            <label for="supplier">Supplier</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" id="name" v-model="fields.tex_name"
                                                   placeholder="Tex Name" autocomplete="off"/>
                                            <label for="name">Tex Name</label>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" id="length" v-model="fields.length"
                                                   placeholder="Length" autocomplete="off"/>
                                            <label for="length">Length</label>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <input type="number" class="form-control" id="price" v-model="fields.price"
                                                   placeholder="Price" autocomplete="off"/>
                                            <label for="price">Price</label>
                                        </div>
                                    </div>

                                    <!--                                    <div class="col-6">-->
                                    <!--                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">-->
                                    <!--                                            <input type="number" class="form-control" id="dcore_price" v-model="fields.dcore_price" placeholder="dcore Price" autocomplete="off" />-->
                                    <!--                                            <label for="dcore_price">dcore Price</label>-->
                                    <!--                                        </div>-->
                                    <!--                                    </div>-->
                                    <div class="col-6">
                                        <div class="mt-1">
                                            <div class="form-check form-check-inline">
                                                <input v-model="fields.tex_type" class="form-check-input" type="radio"
                                                       id="thread" value="Thread" checked>
                                                <label class="form-check-label" for="thread">Thread</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input v-model="fields.tex_type" class="form-check-input" type="radio"
                                                       id="d-core" value="D-CORE">
                                                <label class="form-check-label" for="d-core">D-CORE</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2"
                                    @click="modalType === 'Add' ? save() : update()">
                                {{ modalType === 'Add' ? 'Save' : 'Update' }}
                            </button>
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
    name: "texCount",
    data() {
        return {
            dialogDelete: false,
            dialog: false,
            modalType: "Add",
            modalTitle: "",
            key: "",
            fields: {
                supplier_id: "",
                b_id: "",
                tex_name: "",
                length: "",
                price: "",
                tex_type: "Thread",
            },
            fieldsEdit: {
                supplier_id: "",
                b_id: "",
                tex_name: "",
                length: "",
                price: "",
                tex_type: "",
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
                    text: "Supplier",
                    value: "supplier.sup_name",
                    align: "center",
                    //   width: "20%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Name",
                    value: "tex_name",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Length",
                    value: "length",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Price",
                    value: "price",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Tex Type",
                    value: "tex_type",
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
            supplierList: [],
            buyerList: [],
            errors: {},
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.texCount;
        this.supplierList = this.attributes.supplier;
        this.buyerList = this.attributes.buyer;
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
        addTexCount() {
            this.fields = {
                supplier_id: "",
                b_id: "",
                tex_name: "",
                length: "",
                price: "",
                tex_type: "Thread",
            };
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `Tex Count`;
        },
        deleteTexCount(data, k) {
            this.fields = {
                supplier_id: "",
                b_id: "",
                tex_name: "",
                length: "",
                price: "",
                tex_type: "Thread",
            };
            this.dialogDelete = true;
            this.fields.id = data.id;
            this.fields.tex_name = data.tex_name;
            this.fields.index = k;
        },
        deleteConfirm() {
            try {
                axios
                    .delete("/merch/setup/tex_count/" + this.fields.id)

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
        editTexCount(data, k) {
            this.fields.supplier_id = parseInt(data.supplier_id);
            this.fields.b_id = parseInt(data.b_id);
            this.fields.id = data.id;
            this.fields.tex_name = data.tex_name;
            this.fields.length = data.length;
            this.fields.price = data.price;
            this.fields.dcore_price = data.dcore_price;
            this.fields.tex_type = data.tex_type;
            this.fields.index = k;
            this.dialog = true;
            this.modalType = "Update";
            this.modalTitle = `Edit`;
        },

        update() {
            try {
                axios.patch("/merch/setup/tex_count/" + this.fields.id, this.fields).then((response) => {
                    var k = this.fields.index;
                    console.log(response.data.value);
                    if (response.data.status === true) {
                        this.filteredData[k].id = response.data.value.id;
                        this.filteredData[k].price = response.data.value.price;
                        this.filteredData[k].length = response.data.value.length;
                        this.filteredData[k].tex_name = response.data.value.tex_name;
                        this.filteredData[k].supplier = response.data.value.supplier;
                        this.filteredData[k].buyer = response.data.value.buyer;
                        this.filteredData[k].b_id = response.data.value.b_id;
                        this.filteredData[k].supplier_id = response.data.value.supplier_id;
                        this.filteredData[k].dcore_price = response.data.value.dcore_price;
                        this.filteredData[k].tex_type = response.data.value.tex_type;
                        this.fields = {
                            supplier_id: "",
                            b_id: "",
                            tex_name: "",
                            length: "",
                            price: "",
                            tex_type: "Thread",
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
            axios.post("/merch/setup/tex_count", this.fields).then((response) => {
                console.log(this.filteredData);
                if (response.data.status === true) {
                    this.filteredData.unshift(response.data.value);
                    this.dialog = false;
                }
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
