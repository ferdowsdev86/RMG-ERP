<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="add"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Bank Document Submission List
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
                                            <a class="btn btn-xs btn-info text-white" @click="edit(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-warning text-white" @click="view(item)"><i class="ace-icon fa fa-file-text bigger-120"></i></a>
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
                            <a class="view prev_btn-job" @click="dialog= false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                            <button type="button" class="close" @click="dialog= false" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="modal-body" style="padding: 20px 0 0 0;">
                                <div class="container-fluid pt-3">

                                    <div class="row">
                                        <div class="col">
                                            <div class="row mx-2" style="display: flex;justify-content: space-between;">
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label">
                                                        <v-select v-model="invoice_id" :filterable="false" @input="setInvoiceData"
                                                         :options="invoices" label="invoice_no" :reduce="(invoice) => invoice.id" @search="onSearch" id="invoice_no"
                                                                    placeholder="Search Invoice No. ... ...">
                                                                    <template slot="no-options">
                                                                        Type to
                                                                        search
                                                                        Invoice No.
                                                                        ...
                                                                    </template>
                                                                </v-select>
                                                        <label for="invoice_no">Invoice</label>
                                                    </div>
                                                </div>
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label has-required">
                                                        <input type="date" id="date" v-model="fields.date" class="form-control">
                                                        <label for="date">Date</label>
                                                    </div>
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
                                                                                    <th scope="col" class="bg-primary text-center">File No.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Bank</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice No</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice Date</th>
                                                                                    <th scope="col" class="bg-primary text-center">Exp No.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Exp Date</th>
                                                                                    <th scope="col" class="bg-primary text-center">Destination</th>
                                                                                    <th scope="col" class="bg-primary text-center">Notify Party</th>
                                                                                    <th scope="col" class="bg-primary text-center">Ship Mode</th>
                                                                                    <th scope="col" class="bg-primary text-center">Value</th>
                                                                                    <th scope="col" class="bg-primary text-center"><i class="ace-icon fa fa-trash text-white"></i></th>

                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="fields.invoices.length > 0">
                                                                                    <tr v-for="(invoice,i) in fields.invoices" :key="i">
                                                                                        <td class="text-center">{{ invoice.file_no }}</td>
                                                                                        <td>{{ invoice.bank_name }}</td>
                                                                                        <td class="text-center">{{ invoice.invoice_no }}</td>
                                                                                        <td class="text-center">{{ invoice.invoice_date }}</td>
                                                                                        <td class="text-center">{{ invoice.exp_no }}</td>
                                                                                        <td class="text-center">{{ invoice.exp_date }}</td>
                                                                                        <td class="text-center">{{ invoice.destination }}</td>
                                                                                        <td>{{ invoice.np_name }}</td>
                                                                                        <td>{{ invoice.shipping_mode_name }}</td>
                                                                                        <td class="text-right">{{ invoice.total_invoice_value }}</td>
                                                                                        <td class="text-center">
                                                                                            <button type="button" class="btn btn-danger btn-sm" @click="removeInvoice(i)"><i class="ace-icon fa fa-trash text-white"></i></button>
                                                                                        </td>
                                                                                    </tr>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <tr><td colspan="10" class="text-center text-danger">No Record Inserted</td></tr>
                                                                                </template>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    <br />
                                                                    <div class="row mb-2" style="display: flex;justify-content: space-between;">
                                                                        <div class="col-3"><h4 style="padding: 5px; font-weight: bold;">Document Heading List :</h4></div>
                                                                        <div class="col-3">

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
                                                                                <template v-if="doc_headings.length != 0" >
                                                                                    <tr v-for="( heading, index ) in doc_headings" :key="index">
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

                                                                                <tr v-if="doc_headings.length == 0">
                                                                                    <td colspan="3">No Record Found</td>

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
            <BankDocView v-if="bankDocView" :item="bankDocViewData" @hideModal="bankDocView = false" />
        </div>
    </div>
</template>
<script>
    import BankDocView from "./BankDocView.vue";
    export default {
        name: "declaration",
        components: {
            BankDocView,
        },
        data() {
            return {
                url: window.location.origin,
                bankDocViewData: {},
                bankDocView: false,
                dialog: false,
                loader:false,
                save_btn_loading:false,
                modalType: "Add",
                modalTitle: "",
                type:2,
                fields: {
                    date:"",
                    invoices: [],
                    heading_data: [],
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
                        text: "Code",
                        value: "code",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Bank",
                        value: "bank_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Invoice No",
                        value: "invoice_no",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Submission Date",
                        value: "date",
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
                errors: {},
                invoice_id:"",
                invoices:[],
                doc_headings:[],
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.doc_submissions;
            this.fields.date = this.attributes.date;
            this.doc_headings = this.attributes.doc_headings;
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
            onSearch(search, loading) {
                this.invoices = [];
                if (search.length) {
                    loading(true);
                    axios
                        .get(`/commercial/export/bank_document_submission/invoice_list/${search}`)
                        .then((response) => {
                            this.invoices = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }
            },
            setInvoiceData()
            {
                if (this.invoices.filter((invoice) => parseInt(invoice.id) === parseInt(this.invoice_id)).length > 0) {
                    let invoice = this.invoices.filter((invoice) => { return ( parseInt(invoice.id) == parseInt(this.invoice_id));})[0];
                    const found = this.fields.invoices.some(inv => inv.id === this.invoice_id);
                    if(found)
                    {
                        $.notify('This invoices is already enlisted','error');
                    }
                    if(!found)
                    {
                        this.fields.invoices.push(invoice);
                        this.invoice_id = "";
                        if(parseInt(invoice.ship_mode_id) === 1)
                        {
                            this.type = 1;
                        }
                        if(parseInt(invoice.ship_mode_id) === 2)
                        {
                            this.type = 2;
                        }
                        const headings = [1,2,3,4,5];
                        Object.values(this.doc_headings).forEach((item) => {
                            if(headings.includes(parseInt(item.id)))
                            {
                                if(parseInt(this.type) === 1 && parseInt(item.id) === 2)
                                {
                                    item.checked = false;
                                }else if(parseInt(this.type) === 2 && parseInt(item.id) === 5){
                                    item.checked = false;
                                }else{
                                    item.checked = true;
                                }
                                console.log(this.type+' === '+item.id+' === '+item.checked);
                            }
                        });
                    }


                }

            },
            addMoreHeading(){
                this.attributes.doc_headings.push({id:"",name:"",checked:false,copies:""});
            },
            setHeading()
            {
                this.fields.heading_data = [];
                Object.values(this.attributes.doc_headings).forEach((item) => {
                    if(item.checked === true)
                    {
                        this.fields.heading_data.push(item);
                    }

                });
            },
            removeInvoice(i)
            {
                this.fields.invoices.splice(i, 1);
            },
            view(item) {
                this.bankDocViewData = {};

                try {
                    axios
                        .get("/commercial/export/bank_document_submission/view/"+item.id)
                        .then((response) => {
                            this.bankDocViewData = response.data;
                            this.bankDocView = true;
                        });
                } catch (e) {
                    console.log(e);
                }
            },

            add() {
                this.type = 2;
                this.doc_headings = this.attributes.doc_headings;
                this.save_btn_loading = false;
                this.modalType = "Add";
                this.modalTitle = `Add Bank Document Submission`;
                this.dialog = true;
                const headings = [1,2,3,4,5];
                Object.values(this.doc_headings).forEach((item) => {
                    if(headings.includes(parseInt(item.id)))
                    {

                        if(parseInt(this.type) === 1 && parseInt(item.id) === 2)
                        {
                            item.checked = false;
                        }else if(parseInt(this.type) === 2 && parseInt(item.id) === 5){
                            item.checked = false;
                        }else{
                            item.checked = true;
                        }
                        console.log(this.type+' === '+item.id+' === '+item.checked);
                    }
                });
            },
            edit(data, k) {
                this.fields =  {
                    id:data.id,
                    date:data.date,
                    invoices: [],
                    heading_data: [],
                };
                this.save_btn_loading = false;
                this.fields.index = k;

                try {
                    axios
                        .get("/commercial/export/bank_document_submission/edit/"+data.id)
                        .then((response) => {
                            this.fields.invoices = response.data;
                            this.modalType = "Update";
                            this.modalTitle = `Edit Bank Document Submission`;
                            this.dialog = true;
                            this.doc_headings = this.attributes.doc_headings;
                            Object.values(this.doc_headings).forEach((item) => {
                                Object.values(JSON.parse(data.documents_headings)).forEach((head) => {
                                    if(parseInt(item.id) === parseInt(head.id))
                                    {
                                        item.copies = head.copies;
                                        item.checked = true;
                                    }

                                    console.log(item.name+'==='+item.checked);
                                });
                            });
                        });
                } catch (e) {
                    console.log(e);
                }
            },

            update() {
                if(this.fields.invoices.length === 0){
                    $.notify('Please Insert Invoice','error');
                }else if(!this.fields.date){
                    $.notify('Date field is required','error');
                }else{
                    this.save_btn_loading = true;
                    this.setHeading();

                    try {
                        axios.post("/commercial/export/bank_document_submission/update",this.fields).then((response) => {
                            if (response.data.status === true) {
                                this.dialog = false;
                                this.save_btn_loading = false;
                                var k = this.fields.index;
                                this.filteredData[k].bank_name = response.data.value.bank_name;
                                this.filteredData[k].code = response.data.value.code;
                                this.filteredData[k].invoice_no = response.data.value.invoice_no;
                                this.filteredData[k].date = response.data.value.date;
                            }

                            $.notify(response.data.message, response.data.status === true ? "success" : "error");
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }
            },

            save() {

                if(this.fields.invoices.length === 0){
                    $.notify('Please Insert Invoice','error');
                }else if(!this.fields.date){
                    $.notify('Date field is required','error');
                }else{
                    this.save_btn_loading = true;
                    this.setHeading();
                    axios.post("/commercial/export/bank_document_submission/store", this.fields).then((response) => {
                        this.save_btn_loading = false;
                        if (response.data.status === true) {
                            this.dialog = false;
                            this.save_btn_loading = false;
                            this.filteredData.unshift(response.data.value);
                        }

                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                }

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
