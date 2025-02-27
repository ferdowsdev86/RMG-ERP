<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="create"><i class="las la-plus-circle"></i> Add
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
                                        Thread Tex Consumption List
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
                                            <a class="btn btn-xs btn-warning text-white"
                                               @click="copy(item, tableData.indexOf(item))">
                                                <i class="ace-icon fa fa-files-o bigger-120"></i></a>
                                            <a class="btn btn-xs btn-info text-white"
                                               @click="edit(item, tableData.indexOf(item))"><i
                                                class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white"
                                               @click="destroy(item, tableData.indexOf(item))"><i
                                                class="fa fa-trash"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                </v-app>
            </div>
        </div>

        <!-- Start :: Add Edit Modal -->


        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
             class="modal right fade show" aria-modal="true" style="display: block">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false ;duplicateThread = {}" data-toggle="tooltip"
                           data-dismiss="modal"
                           data-placement="top" title="" data-original-title="Freight Certificate">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                        <button type="button" class="close" @click="dialog = false;duplicateThread = {}"
                                data-dismiss="modal"
                                aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result content-result" id="body_result_section">
                            <div class="panel">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <v-select @input="checkColorAndSupplierExistence"
                                                          v-model="fields.clr_id"
                                                          :options="colors" placeholder="Choose Color..."
                                                          label="clr_name"
                                                          :reduce="color => color.clr_id" id="color">
                                                </v-select>
                                                <label for="color">Color</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <v-select v-model="all_brand" :options="thread_brands"
                                                          @input="select_all_brand" placeholder="Brand..." label="name"
                                                          :reduce="brand => brand.id">
                                                </v-select>
                                                <label for="all_brand">Brand</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0">
                                                <v-select v-model="supplier_shade_fields.supplier_id"
                                                          @input="filterShadesHandler"
                                                          :options="supplierList" label="sup_name"
                                                          placeholder="Choose Supplier..."
                                                          :reduce="supplier => supplier.sup_id" id="supplier">
                                                </v-select>
                                                <label for="supplier">Supplier</label>
                                            </div>
                                        </div>
                                        <div class="col-3 text-right">
                                            <button class="btn btn-xs btn-outline-success"
                                                    @click="supplier_shade_dialog = true">
                                                <i class="las la-plus-circle"></i>
                                                Add Supplier Shade
                                            </button>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between pt-3">
                                        <div><b> Common:</b></div>
                                        <button class="btn btn-xs btn-outline-success"
                                                @click="addCommonShade(1)">
                                            <i class="ace-icon fa fa-plus"></i>Add
                                        </button>
                                    </div>
                                    <hr class="mt-0"/>
                                    <div>
                                        <div v-for="(c_item, c_index) in fields.commons" :key="c_index">
                                            <div class="row mt-1">
                                                <div class="col-6">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select :disabled="!supplier_shade_fields.supplier_id"
                                                                  v-model="c_item.shade_id" :options="filterShades"
                                                                  placeholder="Choose Shade..." label="shade_name"
                                                                  :reduce="shade => shade.id" id="shade">
                                                        </v-select>
                                                        <label for="shade">Shade</label>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group has-float-label">
                                                        <v-select v-model="c_item.remarks"
                                                                  :options="thread_remarks"
                                                                  placeholder="Choose remarks..." id="remarks">
                                                        </v-select>

                                                        <label for="remarks">Remarks</label>
                                                    </div>
                                                    <a @click="remarkModal=true;new_remarks=null;" class="text-success" style="position:absolute;right:20px;top:-7px;">Add New</a>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group text-center pull-right">
                                                        <button type="button" class="btn btn-xs btn-danger text-white"
                                                                @click="removeCommonShade(c_index, 1)">
                                                            <i class="ace-icon fa fa-trash"> </i> Remove
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="  ">
                                                <table class="table table-hover table-sm table-bordered"
                                                       style="text-align: center">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">SL.</th>

                                                        <th scope="col" style="width: 45%">Tex</th>
                                                        <th scope="col" style="width: 15%">Brand</th>
                                                        <th scope="col">Consumption</th>
                                                        <th scope="col" style="width: 50px">
                                                            <a class="btn btn-xs btn-outline-success"
                                                               @click="addCommonRow(c_index, 1)">
                                                                <i class="ace-icon fa fa-plus"></i>
                                                            </a>
                                                        </th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    <tr v-for="( value, index ) in c_item.tex_and_consumptions"
                                                        :key="index">
                                                        <td>
                                                            {{ index + 1 }}
                                                        </td>
                                                        <td>
                                                            <v-select v-model="value.tex_id" :options="tex_list"
                                                                      placeholder="Tex..." label="tex_name"
                                                                      :reduce="tex => tex.id">
                                                            </v-select>
                                                        </td>
                                                        <td>
                                                            <v-select v-model="value.thread_brand_id"
                                                                      :options="thread_brands" placeholder="Brand..."
                                                                      label="name" :reduce="brand => brand.id">
                                                            </v-select>
                                                        </td>
                                                        <td>
                                                            <input type="number" v-model="value.consumption"
                                                                   class="form-control" autocomplete="off"/>
                                                        </td>
                                                        <td>
                                                            <a class="btn btn-xs btn-outline-danger" @click="
                                                                    removeCommonRow(c_index, index, 1)
                                                                ">
                                                                <i class="ace-icon fa fa-trash">
                                                                </i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <br/>
                                    <div class="d-flex justify-content-between">
                                        <div><b> Additional:</b></div>
                                        <div>
                                            <a class="btn btn-xs btn-outline-success" @click="addCommonShade(2)">
                                                <i class="ace-icon fa fa-plus"></i>Add
                                            </a>
                                        </div>
                                    </div>
                                    <hr class="mt-0"/>
                                    <div>
                                        <div v-for="(a_item, a_index) in fields.additional" :key="a_index">
                                            <div class="row mt-1">
                                                <div class="col-3">
                                                    <div class="form-group has-float-label "
                                                         style="margin-bottom: 0px;">
                                                        <v-select :disabled="!supplier_shade_fields.supplier_id"
                                                                  v-model="a_item.shade_id" :options="filterShades"
                                                                  placeholder="Choose Shade..." label="shade_name"
                                                                  :reduce="shade => shade.id" id="shade">
                                                        </v-select>
                                                        <label for="shade">Shade</label>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group has-float-label">
                                                        <v-select v-model="a_item.remarks"
                                                                  :options="thread_remarks"
                                                                  placeholder="Choose remarks..." id="remarks">
                                                        </v-select>
                                                        <!-- <textarea id="remarks" v-model="a_item.remarks"
                                                            placeholder="Enter Remarks..."
                                                            style="  border-radius: 6px; border: 1px solid #d7dbda;  height: 35px; border-color: #d7dbda; width: 100%; padding: 5px 12px; "
                                                            autocomplete="off" rows="1"></textarea> -->
                                                        <label for="remarks">Remarks</label>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group text-center pull-right">
                                                        <button type="button" class="btn btn-xs btn-danger text-white"
                                                                @click="removeCommonShade(a_index, 2)">
                                                            <i class="ace-icon fa fa-trash"> </i> Remove
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="  ">
                                                <table class="table table-hover table-sm table-bordered"
                                                       style="text-align: center">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">SL.</th>

                                                        <th scope="col" style="width: 45%">Tex</th>
                                                        <th scope="col" style="width: 15%">Brand</th>
                                                        <th scope="col">Consumption</th>
                                                        <th scope="col" style="width: 50px">
                                                            <a class="btn btn-xs btn-outline-success"
                                                               @click="addCommonRow(a_index, 2)">
                                                                <i class="ace-icon fa fa-plus"></i>
                                                            </a>
                                                        </th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    <tr v-for="( value, index ) in a_item.tex_and_consumptions"
                                                        :key="index">
                                                        <td>
                                                            {{ index + 1 }}
                                                        </td>
                                                        <td>
                                                            <v-select v-model="value.tex_id" :options="tex_list"
                                                                      placeholder="Tex..." label="tex_name"
                                                                      :reduce="tex => tex.id">
                                                            </v-select>
                                                        </td>
                                                        <td>
                                                            <v-select v-model="value.thread_brand_id"
                                                                      :options="thread_brands" placeholder="Brand..."
                                                                      label="name" :reduce="brand => brand.id">
                                                            </v-select>
                                                        </td>
                                                        <td>
                                                            <input type="number" v-model="value.consumption"
                                                                   class="form-control" autocomplete="off"/>
                                                        </td>
                                                        <td>
                                                            <a class="btn btn-xs btn-outline-danger" @click="
                                                                    removeCommonRow(a_index, index, 2)
                                                                ">
                                                                <i class="ace-icon fa fa-trash">
                                                                </i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                           @click="dialog = false"><i class="las la-times"></i> Cancel
                        </a>
                        <button type="button" class="btn btn-primary btn-sm" style="color: white;"
                                @click="modalType === 'Add' ? store() : update()"
                                tabindex="0"
                                title="If the button is disabled. Please change the Color & Supplier."
                        >
                            <i class="fa fa-print"></i>
                            {{ modalType === 'Add' ? 'Save' : 'Update' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
        <!-- Start :: Add Edit Modal -->
        <div id="splTrack-modal" v-if="supplier_shade_dialog" role="dialog" aria-labelledby="sizeLabel"
             class="modal fade show"
             style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Supplier Shade</h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                           data-original-title="Back" class="btn btn-danger btn-sm"
                           @click="supplier_shade_dialog = false"><i class="fa fa-window-close text-white"></i></a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 ">
                                        <div class="row">
                                            <div class="col-12 ">
                                                <div class="form-group has-float-label has-required"
                                                     style="margin-bottom: 0px">
                                                    <v-select v-model="supplier_shade_fields.supplier_id"
                                                              :options="supplierList" label="sup_name"
                                                              placeholder="Choose Supplier..."
                                                              :reduce="supplier => supplier.sup_id" id="supplier">
                                                    </v-select>
                                                    <label for="supplier">Supplier</label>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="row" v-for="(shade, index) in supplier_shade_fields.shade"
                                                     :key="index">

                                                    <div class="col-11">
                                                        <div class="form-group has-float-label has-required"
                                                             style="margin-bottom: 0px">
                                                            <input type="text" class="form-control"
                                                                   :id="'shade_name-' + index"
                                                                   v-model="shade.shade_name"
                                                                   placeholder="Shade Name" autocomplete="off"/>
                                                            <label :for="'shade_name-' + index">Shade Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1" v-if="index == 0">
                                                        <button type="button"
                                                                class="btn btn-xs btn-success text-white mt-2"
                                                                @click="addSupplierShadeRow">
                                                            <i class="ace-icon fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-1 " v-if="index !== 0">
                                                        <button class="btn btn-xs btn-danger text-white mt-2"
                                                                @click.prevent="removeSupplierShadeRow(index)">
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
                            <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2"
                                    @click="storeSupplierShade()"> Add
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
        <div class="modal fade show" v-if="remarkModal" id="smallModal"  aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="smallModalLabel">Add New Remarks</h5>
                        <button type="button" @click="remarkModal=false">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12">
                            <div class="form-group has-float-label has-required">
                                <input type="text" v-model="new_remarks" class="form-control" id="remarks"
                                       placeholder="Enter Remarks..." autocomplete="off"/>
                                <label for="remarks">Remarks</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer text-right">
                        <button @click="remarkModal=false;" type="button" class="btn btn-sm btn-outline-danger">Close</button>
                        <button @click="saveNewRemarks()" type="button" class="btn btn-sm btn-outline-success ml-2">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "ThreadTexConsumption",
    data() {
        return {
            dialog: false,
            supplier_shade_dialog: false,
            modalType: null,
            modalTitle: null,
            all_brand: null,
            fields: {},
            supplierList: [],
            supplier_shade_fields: {},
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
                    text: "Supplier Name",
                    value: "mr_supplier_name",
                    align: "center",
                    //   width: "20%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Color",
                    value: "clr_name",
                    align: "center",
                    //   width: "20%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Shade",
                    value: "shade_name",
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
            colors: [],
            shades: [],
            filterShades: [],
            tex_list: [],
            thread_brands: [],
            thread_remarks: [],
            errors: {},
            duplicateThread: {},
            perviousFields: {},
            pervious_supplier_id : null,
            remarkModal: false,
            new_remarks: null,
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.items;
        this.colors = Object.values(this.attributes.colors);
        this.shades = Object.values(this.attributes.shades);
        this.filterShades = [];
        this.tex_list = [];
        this.filterTex = Object.values(this.attributes.tex_list);
        this.thread_brands = Object.values(this.attributes.thread_brands);
        this.thread_remarks = Object.values(this.attributes.remarks);

        this.getAllSupplier()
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
        saveNewRemarks()
        {
            if(this.new_remarks.length > 0)
            {
                axios.post("/merch/setup/thread_tex_consumption_remarks", {remarks: this.new_remarks}).then((response) => {
                    $.notify(response.data.message, response.data.status);
                    if (response.data.status === 'success') {
                        this.thread_remarks = Object.values(response.data.remarks);
                        this.new_remarks = null;
                        this.remarkModal = false;
                    }
                });
            }

        },
        // createSupplierShade() {
        //     this.supplier_shade_fields = {
        //         supplier_id: null,
        //         shade: [{ shade_name: '' }]
        //     };
        //     axios
        //         .get(
        //             "/merch/setup/get_supplier_by_id/"
        //         )
        //         .then((response) => {
        //             if (response.data.status === true) {
        //                 this.supplierList = Object.values(response.data.value);
        //                 this.supplier_shade_dialog = true;
        //
        //             } else {
        //                 this.supplierList = [];
        //             }
        //         });
        // },
        getAllSupplier() {
            this.supplier_shade_fields = {
                supplier_id: null,
                shade: [{shade_name: ''}]
            };
            axios
                .get(
                    "/merch/setup/get_supplier_by_id/"
                )
                .then((response) => {
                    if (response.data.status === true) {
                        this.supplierList = Object.values(response.data.value);
                    } else {
                        this.supplierList = [];
                    }
                });
        },
        filterShadesHandler() {

            this.checkColorAndSupplierExistence();
            this.filterShades = this.shades.filter(shade => shade.supplier_id == this.supplier_shade_fields.supplier_id);
            this.tex_list = this.filterTex.filter(tex => tex.sup_id == this.supplier_shade_fields.supplier_id);

            if( parseInt(this.supplier_shade_fields.supplier_id) != parseInt(this.pervious_supplier_id))
            {
                Object.values(this.fields.additional).forEach((currentElement) => {
                currentElement.shade_id = null;
                if(currentElement.tex_and_consumptions.length>0){
                 for (let i = 0; i < currentElement.tex_and_consumptions.length; i++)
                 {
                    currentElement.tex_and_consumptions[i].tex_id = null;
                 }
                }
            })

            Object.values(this.fields.commons).forEach((currentElement) => {
                currentElement.shade_id = null;
                if(currentElement.tex_and_consumptions.length>0){
                 for (let i = 0; i < currentElement.tex_and_consumptions.length; i++)
                 {
                    currentElement.tex_and_consumptions[i].tex_id = null;
                 }
                }
            })

            }
            else
            {
                this.fields.commons = JSON.parse(JSON.stringify(this.perviousFields.commons));
                this.fields.additional = JSON.parse(JSON.stringify(this.perviousFields.additional));
            }
        },
        addSupplierShadeRow() {
            this.supplier_shade_fields.shade.push({shade_name: ''});
        },
        removeSupplierShadeRow(index) {
            if (this.supplier_shade_fields.shade.length !== 1) {
                this.supplier_shade_fields.shade.splice(index, 1);
            }
        },
        storeSupplierShade() {
            axios.post("/merch/setup/supplier_shade", this.supplier_shade_fields)
                .then((response) => {
                    if (response.data.status === true) {
                        this.supplier_shade_dialog = false;
                        this.shades = Object.values(response.data.shades);
                        this.supplier_shade_fields.shade = [{shade_name: ''}]
                        this.filterShadesHandler();
                    }

                    $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                })

        },
        select_all_brand() {
            if (this.all_brand) {
                Object.values(this.fields.additional).forEach((additional) => {
                    Object.values(additional.tex_and_consumptions).forEach((t_a_c) => {
                        t_a_c.thread_brand_id = this.all_brand;
                    });
                });
                Object.values(this.fields.commons).forEach((common) => {
                    Object.values(common.tex_and_consumptions).forEach((t_a_c) => {
                        t_a_c.thread_brand_id = this.all_brand;
                    });
                });
            }
        },
        checkColorAndSupplierExistence() {
            if (this.modalType == "Add") {
                if (this.fields.clr_id && this.supplier_shade_fields.supplier_id) {
                    const payload = {
                        'clr_id': this.fields.clr_id,
                        'mr_supplier_id': this.supplier_shade_fields.supplier_id
                    }
                    return axios.post("/merch/setup/thread_tex_consumption_color_existence_check", payload).then((response) => {
                        if (response.data.status === true) {
                            $.notify(response.data.message, "error");
                            return true;
                        } else return false;
                    });
                }
            }
        },
        create() {
            this.fields = {
                clr_id: null,
                commons: [],
                additional: [],

            };
            this.supplier_shade_fields = {
                supplier_id: null,
                shade: [{shade_name: ''}]
            };
            this.all_brand = null
            this.duplicateThread = {};
            this.modalTitle = 'Create an item';
            this.modalType = "Add";
            this.dialog = true;
        },
        addCommonShade(type) {
            if (type == 1) {
                this.fields.commons.push({
                    shade_id: null,
                    remarks: null,
                    tex_and_consumptions: [],
                });
            } else {
                this.fields.additional.push({
                    shade_id: null,
                    remarks: null,
                    tex_and_consumptions: [],
                });
            }
        },
        removeCommonShade(index, type) {
            if (type == 1) {
                this.fields.commons.splice(index, 1);
            } else {
                this.fields.additional.splice(index, 1);

            }
        },
        addCommonRow(index, type) {
            if (type == 1) {
                this.fields.commons[index].tex_and_consumptions.push({
                    tex_id: null,
                    thread_brand_id: this.all_brand,
                    consumption: null,
                });
            } else {
                this.fields.additional[index].tex_and_consumptions.push({
                    tex_id: null,
                    thread_brand_id: this.all_brand,
                    consumption: null,
                });

            }
        },
        removeCommonRow(a_or_c_index, index, type) {
            if (type == 1) {
                this.fields.commons[a_or_c_index].tex_and_consumptions.splice(index, 1);
            } else {
                this.fields.additional[a_or_c_index].tex_and_consumptions.splice(index, 1);
            }
        },
        async store() {
            if ((this.duplicateThread.supplier_id == this.supplier_shade_fields.supplier_id) && (this.duplicateThread.clr_id == this.fields.clr_id)) {
                $.notify(`Same Color & Supplier can not be duplicate.`, "error");
            } else {
                if (!await this.checkColorAndSupplierExistence()) await this.storeThreadTex()
            }
        },

        storeThreadTex() {
            this.fields.mr_supplier_id = this.supplier_shade_fields.supplier_id;
            axios.post("/merch/setup/thread_tex_consumption", this.fields).then((response) => {
                if (response.data.status === true) {
                    this.tableData.unshift(response.data.value);
                    this.dialog = false;
                    this.duplicateThread = {};
                }
                $.notify(response.data.message, response.data.status === true ? "success" : "error");
            }).catch((e) => $.notify(e.data.message ?? 'error', "error"));
        },
        copy(data, k) {

            this.fields = {
                clr_id: data.clr_id.toString(),
                commons: [],
                additional: [],
                prev_clr_id: data.clr_id,
                index: k
            };
             console.log(data.clr_id,data.mr_supplier_id,data);
            // axios.get("/merch/setup/thread_tex_consumption/" + data.clr_id + "/edit").then((response) => {

             axios.get("/merch/setup/thread_tex_consumption_get",{
                params: {
                     clr_id: data.clr_id,
                     supplier_id: data.mr_supplier_id
                            },
                 }).then((response) => {

                if (response.data.status === true) {
                    this.fields.commons = Object.values(response.data.commons);
                    this.fields.additional = Object.values(response.data.additional);
                    this.all_brand = response.data.brand_id ? parseInt(response.data.brand_id) : null;
                    this.supplier_shade_fields.supplier_id = response.data.mr_supplier_id;

                    this.filterShades = this.shades.filter(shade => shade.supplier_id == this.supplier_shade_fields.supplier_id);
                    this.tex_list = this.filterTex.filter(tex => tex.sup_id == this.supplier_shade_fields.supplier_id);


                    this.duplicateThread.clr_id = data.clr_id;
                    this.duplicateThread.supplier_id = response.data.mr_supplier_id;
                    this.pervious_supplier_id = this.supplier_shade_fields.supplier_id;
                    this.perviousFields.commons = JSON.parse(JSON.stringify(response.data.commons));
                    this.perviousFields.additional = JSON.parse(JSON.stringify(response.data.additional));

                }

            });
            $.notify("Select a unique color", "error");
            this.modalTitle = 'Copy an item';
            this.modalType = "Add";
            this.dialog = true;
        },


        edit(data, k) {
            this.fields = {
                clr_id: data.clr_id.toString(),
                commons: [],
                additional: [],
                prev_clr_id: data.clr_id,
                index: k
            };

            // axios.get("/merch/setup/thread_tex_consumption/" + data.clr_id + "/edit").then((response) => {
                axios.get("/merch/setup/thread_tex_consumption_get",{
                params: {
                     clr_id: data.clr_id,
                     supplier_id: data.mr_supplier_id
                            },
                 }).then((response) => {


                if (response.data.status === true) {
                    this.fields.commons = Object.values(response.data.commons);
                    this.fields.additional = Object.values(response.data.additional);
                    this.all_brand = response.data.brand_id ? parseInt(response.data.brand_id) : null;
                    this.supplier_shade_fields.supplier_id = response.data.mr_supplier_id;

                    this.filterShades = this.shades.filter(shade => shade.supplier_id == this.supplier_shade_fields.supplier_id);
                    this.tex_list = this.filterTex.filter(tex => tex.sup_id == this.supplier_shade_fields.supplier_id);

                    this.pervious_supplier_id = this.supplier_shade_fields.supplier_id;
                    this.perviousFields.commons = JSON.parse(JSON.stringify(response.data.commons));
                    this.perviousFields.additional = JSON.parse(JSON.stringify(response.data.additional));
                }

            });
            this.modalTitle = 'Edit Item';
            this.modalType = "Update";
            this.dialog = true;
        },

        update() {

            this.fields.mr_supplier_id = this.supplier_shade_fields.supplier_id;
            try {
                axios.patch("/merch/setup/thread_tex_consumption/" + this.fields.id, this.fields).then((response) => {
                    var k = this.fields.index;
                    if (response.data.status === true) {

                        this.tableData[k].clr_name = response.data.value.clr_name;
                        this.tableData[k].shade_name = response.data.value.shade_name;
                        this.tableData[k].clr_id = response.data.value.clr_id;
                        this.tableData[k].mr_supplier_id = response.data.value.mr_supplier_id;
                        this.tableData[k].mr_supplier_name = response.data.value.mr_supplier_name;
                        this.dialog = false;
                    }
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            } catch (e) {
                console.log(e);
            }
        },
        destroy(data, k) {
            if (confirm("Want to delete?")) {
                try {
                    axios
                        .delete("/merch/setup/thread_tex_consumption/" + data.clr_id)

                        .then((response) => {
                            if (response.data.type === "success") {
                                this.tableData.splice(k, 1);
                                this.dialogDelete = false;
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }

            }

        },

    },
};
</script>
<style scoped>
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
