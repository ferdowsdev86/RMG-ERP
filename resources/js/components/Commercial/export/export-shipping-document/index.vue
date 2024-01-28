<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addShippingDocument"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Shipping Document List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2 table table-bordered masterTable">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editShippingDocument(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-warning text-white" @click="shippingDocumentReport(item)"><i class="ace-icon fa fa-file-text bigger-120"></i></a>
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

            <!-- Add modal -->
            <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="closeModel" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                            <button type="button" class="close" @click="closeModel" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="modal-body" style="padding: 20px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row" v-if="loader">
                                        <div class="col">
                                            <div class="panel">
                                                <div class="panel-body pt-5">
                                                    <div class="pageload report-section-fixed">
                                                        <div class="animationLoading">
                                                            <div id="container-loader">
                                                                <div id="one"></div>
                                                                <div id="two"></div>
                                                                <div id="three"></div>
                                                            </div>
                                                            <div id="four"></div>
                                                            <div id="five"></div>
                                                            <div id="six"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-else>
                                        <div class="col">
                                            <div class="row mx-2" style="display: flex;justify-content: space-between;">
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label has-required">
                                                        <v-select
                                                            id="exportForwarderId"
                                                            class="select-data"
                                                            v-model="fields.export_forwarder_id"
                                                            :options="Object.values(exportForwarderList)"
                                                            label="name"
                                                            :reduce="
                                                            (forwarder) =>
                                                            forwarder.id"
                                                            placeholder="Select Forwarder..."

                                                        ></v-select>
                                                        <label for="exportForwarderId">Export Forwarder</label>
                                                    </div>
                                                </div>
                                                <div class="col-5 pb-0">
                                                    <input v-model="fields.attention" type="text" name="filter" id="attention" class="form-control" autocomplete="off" placeholder="Attention" />
                                                </div>
                                                <div class="col-3 pb-0">
                                                    <input v-model="searchValue" type="text" name="filter" id="filter_no" class="form-control" autocomplete="off" placeholder="Search" />
                                                </div>
                                            </div>
                                            <div class="row mt-0">
                                                <div class="col-12">
                                                    <div class="panel panel-info">
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-12 border-right border-info">
                                                                    <div class="table-responsive" style="height: 250px; padding-bottom: 0px; margin-bottom: 0px;">
                                                                        <table class="table table-sm table-bordered table-hover text-center">
                                                                            <thead>
                                                                                <tr class="sticky-top bg-primary">
                                                                                    <th scope="col" class="bg-primary" style="width: 5% !important;padding: 0;">
                                                                                        <input v-if="totalData.length != 0" type="checkbox" v-model="invoice_all_check" @change="checkAll()" :id="'checkAll'" />
                                                                                    </th>
                                                                                    <th scope="col" class="bg-primary">File No</th>
                                                                                    <th scope="col" class="bg-primary">Buyer</th>
                                                                                    <th scope="col" class="bg-primary">Invoice No</th>
                                                                                    <th scope="col" class="bg-primary">Destination</th>
                                                                                    <th scope="col" class="bg-primary">BL No</th>
                                                                                    <th scope="col" class="bg-primary">Export Qty(Ctns)</th>

                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="totalData.length != 0">
                                                                                    <tr v-for="( inv, index ) in filteredInvoiceData" :key="index">
                                                                                        <td>
                                                                                            <input type="checkbox" v-model="select_invoice_data" :id="'inv-'+index" :value="inv.id" @change="selectedInvoice()" />
                                                                                        </td>
                                                                                        <td>{{ inv.file_no }}</td>
                                                                                        <td>{{ inv.b_name }}</td>
                                                                                        <td>{{ inv.invoice_no}}</td>
                                                                                        <td>{{ inv.destination }}</td>
                                                                                        <td>{{ inv.bl_no }}</td>
                                                                                        <td>{{ inv.export_qty}}</td>
                                                                                    </tr>
                                                                                </template>

                                                                                <tr v-if="totalData.length == 0">
                                                                                    <td colspan="8">No Record Found</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    <br />
                                                                    <div class="row mb-2" style="display: flex;justify-content: space-between;">
                                                                        <div class="col-3"><h4 style="padding: 5px; font-weight: bold;">Document Heading List :</h4></div>
                                                                        <div class="col-3">
                                                                            <input v-model="filterDocument" type="text" name="filter" id="filter_no" class="form-control" autocomplete="off" placeholder="Search" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="table-responsive" style="height: 250px; padding-bottom: 0px; margin-bottom: 0px;overflow-x: hidden;">


                                                                        <table class="table table-sm table-bordered table-hover text-center" style="width: 100%;">
                                                                            <thead>
                                                                                <tr class="sticky-heading">
                                                                                    <th class="bg-primary"></th>
                                                                                    <th class="bg-primary">Heading</th>
                                                                                    <th class="bg-primary">Copies</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="documentsHeadingList.length != 0" >
                                                                                    <tr v-for="( heading, index ) in documentsHeadingsList" :key="index">
                                                                                        <td style="width: 5%;">
                                                                                            <input type="checkbox" v-model="heading.checked" :id="'heading-'+index"  />
                                                                                        </td>

                                                                                        <td style="width: 65%; text-align: left;">
                                                                                            <input type="text" class="form-control" :readonly="heading.id ? true : false" v-model="heading.name" :id="'heading-'+index" style="margin:0 auto;" />
                                                                                        </td>
                                                                                        <td style="width: 30%; text-align: left;">
                                                                                            <input type="text" class="form-control" v-model="heading.copies" :id="'copies-'+index" style="margin:0 auto;" />
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="text-center"><button type="button" @click="addMoreHeading" class="btn btn-success btn-sm"> <i class="fa fa-plus-circle"></i> </button></td>
                                                                                        <td colspan="2"></td>
                                                                                    </tr>
                                                                                </template>

                                                                                <tr v-if="documentsHeadingList.length == 0">
                                                                                    <td>No Record Found</td>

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
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                        <i v-if="save_btn_loading" class="fa fa-spinner fa-spin"></i> <i class="fa fa-floppy-o"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- start add modal -->
            <shippingDocumentReport v-if="shippingDocumentReportModal" :item="shippingDocumentReportData" @hideModal="shippingDocumentReportModal = false" />
        </div>
    </div>
</template>
<script>
    import shippingDocumentReport from "./shippingDocumentReport.vue";
    export default {
        name: "declaration",
        components: {
            shippingDocumentReport,
        },
        data() {
            return {
                url: window.location.origin,
                invoice_all_check: false,
                select_invoice_data: [],
                select_heading_data: [],
                shippingDocumentReportData: {},
                shippingDocumentReportModal: false,
                dialog: false,
                loader:false,
                save_btn_loading:false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    export_forwarder_id: "",
                    attention: "",
                    select_invoice_data: [],
                    select_heading_data: [],
                },
                searchValue: "",
                filterDocument: "",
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
                        text: "Forwarder Name",
                        value: "name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Code",
                        value: "code",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Invoice No",
                        value: "invoice",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Submission Date",
                        value: "submit_date",
                        align: "center",
                        //   width: "20%",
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
                exportForwarderList: [],
                documentsHeadingList: [],
                totalData: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.shipping_document;
            this.exportForwarderList = this.attributes.export_forwarder;
        },
        computed: {
            filteredInvoiceData: function () {
                let filteredPo = this.totalData;
                if (this.searchValue.length != 0) {
                    filteredPo = filteredPo.filter((value) => {
                        return (
                            value.file_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                            value.b_name?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                            value.invoice_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                            value.destination?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                            value.bl_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim())
                        );
                    });
                }
                return filteredPo;
            },
            documentsHeadingsList()
            {
                let filterData = this.documentsHeadingList;
                if (this.filterDocument.length != 0) {
                    filterData = filterData.filter((value) => {
                        return (
                            value.name?.toLowerCase().includes(this.filterDocument.toLowerCase().trim())
                        );
                    });
                }
                return filterData;
            },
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
            addMoreHeading(){
                this.documentsHeadingList.push({id:"",name:"",checked:false,copies:""});
            },
            setHeading()
            {
                this.fields.select_heading_data = [];
                Object.values(this.documentsHeadingList).forEach((item) => {
                    if(item.checked === true)
                    {
                        this.fields.select_heading_data.push(item);
                    }

                });
            },
            shippingDocumentReport(item) {
                this.shippingDocumentReportData = {};

                try {
                    axios
                        .get("/commercial/export/export_shipping_document/view_data", {
                            params: {
                                shippingDocumentMasterId: item.id,
                            },
                        })
                        .then((response) => {
                            this.shippingDocumentReportData = response.data.value;
                            this.shippingDocumentReportModal = true;
                            this.viewWeightReportModal = false;
                        });
                } catch (e) {
                    console.log(e);
                }
            },
            checkAll() {
                if (this.invoice_all_check) {
                    this.select_invoice_data = [];
                    Object.values(this.totalData).forEach((item) => {
                        item.checked = "1";
                        this.select_invoice_data.push(item.id);
                    });
                } else {
                    Object.values(this.totalData).forEach((item) => {
                        item.checked = "0";
                    });
                    this.select_invoice_data = [];
                }
            },
            selectedInvoice() {
                if (Object.values(this.totalData).length == Object.values(this.select_invoice_data).length) {
                    this.invoice_all_check = true;
                } else {
                    this.invoice_all_check = false;
                }
            },

            addShippingDocument() {
                this.loader = true;
                this.save_btn_loading = false;
                this.select_invoice_data = [];
                this.select_heading_data = [];

                this.invoice_all_check = false;
                this.modalType = "Add";
                this.modalTitle = `Add Shipping Document`;
                this.dialog = true;
                axios
                    .get("/commercial/export/export_shipping_document/get_data", {
                        params: {
                            type: "add",
                        },
                    })

                    .then((response) => {
                        if (response.data.type === "success") {
                            this.loader = false;
                            this.totalData = response.data.value;
                            this.documentsHeadingList = response.data.documents_heading;
                            this.fields = {
                                export_forwarder_id: "",
                                attention:"",
                                select_invoice_data: [],
                                select_heading_data: [],
                            }
                            if (response.data.value.length == 0) {
                                $.notify("No Record Found", "error");
                            }
                        } else {
                        }
                    });
            },
            editShippingDocument(data, k) {
                this.loader = true;
                this.save_btn_loading = false;
                this.fields = {
                    index:k,
                    export_forwarder_id: "",
                    attention:"",
                    select_invoice_data: [],
                    select_heading_data: [],
                }
                this.select_invoice_data = [];
                this.select_heading_data = [];
                this.invoice_all_check = false;
                this.documentsHeadingList = [];
                this.modalType = "Update";
                this.modalTitle = `Edit Shipping Document`;
                this.dialog = true;

                axios
                    .get("/commercial/export/export_shipping_document/get_data", {
                        params: {
                            type: "edit",
                            masterId: data.id,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.loader = false;
                            this.totalData = response.data.value;
                            this.documentsHeadingList = response.data.documents_heading;
                            if (response.data.value.length == 0) {
                                $.notify("No Record Find", "error");
                            } else {
                                this.fields.id = data.id;
                                this.fields.export_forwarder_id = parseInt(data.export_forwarder_id);
                                this.fields.attention = data.attention;
                                console.log(this.totalData);
                                Object.values(this.totalData).forEach((item) => {
                                    if (item.export_forwarder_id) {
                                        console.log('ok');
                                        item.checked = "1";
                                        this.select_invoice_data.push(item.id);
                                    } else {
                                        console.log('else');
                                        item.checked = "0";
                                    }
                                });

                                // Object.values(this.documentsHeadingList).forEach((item) => {
                                //     if (item.selected == "1")
                                //     {
                                //         this.select_heading_data.push(item);
                                //         item.checked = "1";
                                //     }
                                //     else {
                                //         item.checked = "0";
                                //     }
                                // });
                                this.selectedInvoice();

                            }
                        } else {
                            $.notify("Something Worng", "error");
                        }
                    });
            },

            update() {
                if(!this.fields.export_forwarder_id){
                    $.notify('Please select forwarder','error');
                }else if( this.select_invoice_data.length === 0)
                {
                    $.notify('Please select at least one invoice','error');
                }else{
                    this.save_btn_loading = true;
                    this.setHeading();
                    this.fields.select_invoice_data = this.select_invoice_data;

                    try {
                        axios.patch("/commercial/export/export_shipping_document/" + this.fields.id, this.fields).then((response) => {
                            if (response.data.status === true) {
                                var k = this.fields.index;
                                this.filteredData[k].export_forwarder_id = response.data.value.export_forwarder_id;
                                this.filteredData[k].name = response.data.value.name;
                                this.filteredData[k].code = response.data.value.code;
                                this.filteredData[k].attention = response.data.value.attention;
                                this.filteredData[k].invoice = response.data.value.invoice;
                            }
                            this.closeModel();
                            $.notify(response.data.message, response.data.status === true ? "success" : "error");
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }
            },

            save() {

                if(!this.fields.export_forwarder_id){
                    $.notify('Please select forwarder','error');
                }else if( this.select_invoice_data.length === 0)
                {
                    $.notify('Please select at least one invoice','error');
                }else{
                    this.save_btn_loading = true;
                    this.setHeading();
                    this.fields.select_invoice_data = this.select_invoice_data;
                    axios.post("/commercial/export/export_shipping_document", this.fields).then((response) => {
                        this.save_btn_loading = false;
                        if (response.data.status === true) {
                            this.closeModel();
                            this.filteredData.unshift(response.data.value);
                        }

                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                }

            },
            closeModel() {
                (this.fields = {
                    export_forwarder_id: "",
                    select_invoice_data: [],
                    select_heading_data: [],
                }),
                    (this.totalData = []),
                    (this.select_invoice_data = []);
                this.select_heading_data = [];
                this.invoice_all_check = false;
                this.dialog = false;
            },
        },
    };
</script>
<style scoped>
    .v-tag-custom-style .vue-tags-input .ti-input {
        width: 102% !important;
        border-radius: 6px !important;
        height: auto !important;
    }
    .sticky-heading{
    position:sticky;
    top:0;
    background: #fff;
}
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
    .modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
}
.modal-footer {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
  z-index: 99999;
}
</style>
