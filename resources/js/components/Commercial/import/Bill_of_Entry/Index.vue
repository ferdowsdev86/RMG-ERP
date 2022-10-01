<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Bill Of Entry List
                                    <v-spacer></v-spacer>
                                    <v-text-field
                                        class="search-modify"
                                        v-model="search"
                                        append-icon="mdi-magnify"
                                        label="Search"
                                        single-line
                                        hide-details
                                    ></v-text-field>
                                </v-card-title>
                            </div>

                            <div class="panel-body">
                                <v-data-table
                                    :headers="headers"
                                    :items="filteredData"
                                    :items-per-page="15"
                                    :search="search"
                                    class="elevation-2"
                                >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template v-slot:header.file_no="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color=" filteFileNoInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style=" background-color: white;width: 280px;">
                                                <v-text-field
                                                    v-model="filteFileNoInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filteFileNoInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.lc_number="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color=" filterLCNumberInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style=" background-color: white;width: 280px;">
                                                <v-text-field
                                                    v-model="filterLCNumberInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterLCNumberInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.sup_name="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color=" filterSupplierNameInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style=" background-color: white;width: 280px;">
                                                <v-text-field
                                                    v-model="filterSupplierNameInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterSupplierNameInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template>

                                    <template v-slot:item.actions="{ item }">
                                        <button
                                            type="button"
                                            class="btn btn-xs btn-primary text-white"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Consignment Edit"
                                            @click="formData(item,tableData.indexOf(item))"
                                            ><i
                                                class="ace-icon fa fa-pencil bigger-120"
                                            ></i
                                        ></button>
                                        <button v-if="item.bill_id"
                                            type="button"
                                            class="btn btn-xs btn-warning text-white"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Consignment Edit"
                                            @click="viewData(item)"
                                            ><i
                                                class="ace-icon fa fa-eye bigger-120"
                                            ></i
                                        ></button>
                                    
                                        <button
                                            type="button"
                                            class="btn btn-xs btn-info"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Consignment Edit"
                                            @click="billOfEntryReport()"
                                            ><i class="fa fa-print" aria-hidden="true"></i>
                                        </button>
                                        <!-- <a
                                            type="button"
                                            class="btn btn-xs btn-info text-white"
                                            :href="`view/${item.id}`"
                                            ><i
                                                class="ace-icon fa fa-eye bigger-120"
                                            ></i
                                        ></a> -->
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>
            </v-app>
        </div>
        <div id="splTrack-modal" v-if="billEntryModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Bill Of Entry</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row pt-3">
                                    <div class="col-md-6">
                                        <div class="form-group m-0 has-required has-float-label">
                                        <input type="text" id="entry_no" class="form-control" v-model="fields.entry_no" autocomplete="off" required />
                                        <label for="entry_no" >Bill Of Entry</label>
                                        <small v-if="errors.entry_no" class="text-danger">{{ errors.entry_no[0] }}</small>
                                    </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-0 has-required has-float-label">
                                            <input type="date" id="entry_date" class="form-control" v-model="fields.entry_date" autocomplete="off" required />
                                            <label for="entry_date" >Bill Of Entry Date </label>
                                            <small v-if="errors.entry_date" class="text-danger">{{ errors.entry_date[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-0 has-float-label">
                                            <input type="text" id="bond" class="form-control" v-model="fields.bond" autocomplete="off" />
                                            <label for="bond" >Bond</label>
                                            <!-- <small v-if="errors.bond" class="text-danger">{{ errors.bond[0] }}</small> -->
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-0 has-float-label">
                                        <input type="date" id="bond_date" class="form-control" v-model="fields.bond_date" autocomplete="off" />
                                        <label for="bond_date" >Bond Date</label>
                                        <!-- <small v-if="errors.bond_date" class="text-danger">{{ errors.bond_date[0] }}</small> -->
                                    </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-0 has-float-label">
                                        <input type="date" id="trip_rcv_date" class="form-control" v-model="fields.trip_rcv_date" autocomplete="off" />
                                        <label for="trip_rcv_date" >Bill Of Entry Trip Receive Date</label>
                                        <!-- <small v-if="errors.trip_rcv_date" class="text-danger">{{ errors.trip_rcv_date[0] }}</small> -->
                                    </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-0 has-float-label">
                                        <input type="date" id="control_bank_sub_date" class="form-control" v-model="fields.control_bank_sub_date" autocomplete="off" />
                                        <label for="control_bank_sub_date" >Bill Of Entry Bank Sub Date</label>
                                        <!-- <small v-if="errors.control_bank_sub_date" class="text-danger">{{ errors.control_bank_sub_date[0] }}</small> -->
                                    </div>
                                    </div>
                                    <div class="col-md-6">
                                         <div class="form-group m-0 has-float-label">
                                        <input type="text" id="duty_amount" class="form-control text-right" v-model="fields.duty_amount" autocomplete="off" required />
                                        <label for="duty_amount" >Duty Amount Tk</label>
                                        <!-- <small v-if="errors.duty_amount" class="text-danger">{{ errors.duty_amount[0] }}</small> -->
                                    </div>
                                    </div>
                                    <div class="col-md-6">
                                         <div class="form-group m-0 has-float-label">
                                        <input type="text" id="hs_code" class="form-control" v-model="fields.hs_code" autocomplete="off" required />
                                        <label for="hs_code" >HS CODE</label>
                                        <!-- <small v-if="errors.hs_code" class="text-danger">{{ errors.hs_code[0] }}</small> -->
                                    </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-0 has-float-label">
                                        <input type="text" id="assesment_value" class="form-control text-right" v-model="fields.assesment_value" autocomplete="off" required />
                                        <label for="assesment_value" >Assesment Value</label>
                                        <!-- <small v-if="errors.assesment_value" class="text-danger">{{ errors.assesment_value[0] }}</small> -->
                                    </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="container">
                                <div class="row pt-3">
                                   
                                    <div class="form-group col-md-2 has-required has-float-label">
                                        <input type="text" id="file_no" class="form-control" v-model="file_no" autocomplete="off" readonly />
                                        <label for="file_no" >File No.</label>
                                    </div>
                                    <div class="form-group col-md-4 has-required has-float-label">
                                        <input type="text" id="lc_no" class="form-control" v-model="lc_no" autocomplete="off" readonly />
                                        <label for="lc_no" >L/C No.</label>
                                    </div>
                                    <div class="form-group col-md-3 has-required has-float-label">
                                        <input type="text" id="sup_name" class="form-control" v-model="sup_name" autocomplete="off" readonly />
                                        <label for="sup_name" >Supplier</label>
                                    </div>
                                    <div class="form-group col-md-3 has-required has-float-label">
                                        <input type="text" id="value" class="form-control text-right" v-model="value" autocomplete="off" readonly />
                                        <label for="value" >Value</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="billEntryModal = false">Close</button> 
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()"> {{ fields.id ? 'Update' : 'Save' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="billEntryModalView" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Bill Of Entry Details</h4>
                         <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printReport()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container" id="printArea" style="width:100%;">
                                <div class="row pt-3" style="width:100%;">
                                    
                                    <table class="table table-borderless show-print d-none" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;"><h3 style="margin:0 auto;font-weight:bold;">Bill Of Entry</h3></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-bordered" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;"><b>File No.</b></td>
                                                <td style="text-align:center;"><b>L/C No.</b></td>
                                                <td style="text-align:center;"><b>Supplier</b></td>
                                                <td style="text-align:center;"><b>Value</b></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">{{ file_no }}</td>
                                                <td style="text-align:center;">{{ lc_no }}</td>
                                                <td style="text-align:center;">{{ sup_name }}</td>
                                                <td style="text-align:right;">{{ parseFloat(value).toFixed(2) }}</td>
                                            </tr>

                                        </tbody>
                                   </table>
                                   <br>
                                    <table class="table table-bordered" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <td width="50%"><b>Bill Of Entry</b></td>
                                                <td width="50%">{{ fields.entry_no }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Bill Of Entry Date</b></td>
                                                <td>{{ fields.entry_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Bond</b></td>
                                                <td>{{ fields.bond }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Bond Date</b></td>
                                                <td>{{ fields.bond_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>B.E. Trip Rcv. Date</b></td>
                                                <td>{{ fields.trip_rcv_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>B.E. Control Copy Rcv. Date</b></td>
                                                <td>{{ fields.control_copy_rcv_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>B.E. Control Bank Sub Date</b></td>
                                                <td>{{ fields.control_bank_sub_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Duty Amount Tk</b></td>
                                                <td>{{ parseFloat(fields.duty_amount).toFixed(2) }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>HS CODE</b></td>
                                                <td>{{ fields.hs_code }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Assesment Value</b></td>
                                                <td>{{ parseFloat(fields.assesment_value).toFixed(2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="billEntryModalView = false">Close</button> 
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="splTrack-modal" v-if="BillOfEntryReport" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Bill Of Entry Report</h4>
                         <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printBillOfEntryReport()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container" id="printArea" style="width:100%;">
                                    <div class="row" id="printAreaOdc">
                                    <div class="col">
                                        <div class="row">
                                            <div class="col">
                                                <div
                                                    style="
                                                        text-align: right !important;
                                                    "
                                                >
                                                    <img
                                                        class=""
                                                        :src="image_src"
                                                        alt="Image Not Found"
                                                        style="max-height: 70px"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height">
                                            <div class="col">
                                                <p>MBM-89//CTB</p>
                                                <p>April 28, 2022</p>
                                                <br>
                                                <p>The Manager,</p>
                                                <p>CITIBANK, N.A</p>
                                                <p>Laila Tower, 1st Floor</p>
                                                <p>8 Gulshan Avenue, Gulshan-1</p>
                                                <p>Dhaka-1212</p>
                                               <br>
                                              
                                                <p>Dear Sir,</p>
                                                <br>
                                                <p> <b>Subject: </b>Submission of Photocopy Bills of Entry.
                                                </p>
                                                <br>
                                                <p>
                                                We are submitting herewith the foolowing photocopy of Bill of Entry for your onward submission to the exchange control dept. of Bangladesh Bank.
                                                </p>
                                                <table
                                                    class="table table-borderless "
                                                >
                                                    <tr>
                                                        <th>Sl. No</th>
                                                        <th>Import L/C No.</th>
                                                        <th>Invoice Value</th>
                                                        <th>Bills Of Entry No</th>
                                                        <th>Date</th>
                                                        <th>File No</th>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td  style="font-weight: bold;">
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </table>
                                                <p>Kindly acknowledge receipt.</p>
                                                <br />
                                                <p>Thanking you,</p>
                                                <br />
                                                <p>Yours faithfully,</p>
                                                <p>
                                                    For MBM Garments Ltd.
                                                </p>
                                                <br />
                                                <br />
                                                <br />
                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                                <p >
                                                   Encls 1(One) Bills of Entry
                                                </p>
                                                <p >
                                                 Alam
                                                </p>
                                            </div>
                                        </div>
                                        <div class="content-footer-part">
                                            <div
                                                class="row bb-2"
                                                style="font-style: italic"
                                            >
                                                <p>
                                                  
                                                </p>
                                            </div>
                                            <div
                                                class="row footer-address-section"
                                            >
                                                <div class="col br-2">
                                                    <p>
                                                    Factory : MBM Garments Ltd.
                                                    </p>
                                                    <p>
                                                     M 19 & M 14, Section-14, Mirpur, Dhaka-1206, Bangladesh. Phone :900 1357,805 5714 ,
                                                    </p>
                                                    <p>
                                                       805 5715 .Fax :(8802) 805 5038. Email:mbmcomm@mbmdhaka.com
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Corporate Office: Plot:
                                                        # 1358, Road # 50
                                                        (old),9 (new)
                                                    </p>
                                                     <p>
                                                        Avenue # 11, Mirpur
                                                        DOHS,Dhaka, PABX:
                                                        +8809611 411 411
                                                     </p>
                                                      <p>
                                                        Email:info@mbmdhaka.com
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                    
                                    </div>
                                
                              
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="billEntryModalView = false">Close</button> 
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Bill_Of_Entry_List",
    data() {
        return {
            filterLCNumberInput: "",
            filteFileNoInput: "",
            filterSupplierNameInput: "",
            billEntryModal:false,
            billEntryModalView:false,
            BillOfEntryReport:false,
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "L/C Number",
                    value: "lc_number",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Value $",
                    value: "value",
                    align: "right",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Package",
                    value: "package",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Ship Mode",
                    value: "shipping_mode_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                
                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            fields:{
                id:'',
                import_master_id:'',
                entry_no:'', 
                entry_date:'', 
                bond:'', 
                bond_date:'', 
                trip_rcv_date:'', 
                control_copy_rcv_date:'', 
                control_bank_sub_date:'', 
                duty_amount:'', 
                hs_code:'', 
                assesment_value:'',
            },
            file_no:'',
            lc_no:'',
            sup_name:'',
            value:'',
            errors:{},
            editIndex:'',
        };
    },

    props: ["attributes"],

    mounted() {},
    created() {
        this.tableData = this.attributes.bill_entry;
        this.fields.entry_date = this.attributes.entry_date;
        this.editIndex = '';
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
            }
            if (this.filteFileNoInput) {
                conditions.push(this.filterFileNo);
            }
            if (this.filterSupplierNameInput) {
                conditions.push(this.filterSupplierName);
            }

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
        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },
        filterFileNo(item) {
            return item.file_no
                ?.toLowerCase()
                .includes(this.filteFileNoInput.toLowerCase());
        },
        filterSupplierName(item) {
            return item.sup_name
                ?.toLowerCase()
                .includes(this.filterSupplierNameInput.toLowerCase());
        },
        formData(item,k)
        {
            this.fields = {
                id:'',
                import_master_id:'',
                entry_no:'', 
                entry_date:this.attributes.entry_date, 
                bond:'', 
                bond_date:'', 
                trip_rcv_date:'', 
                control_copy_rcv_date:'', 
                control_bank_sub_date:'', 
                duty_amount:'', 
                hs_code:'', 
                assesment_value:'',
            },
            this.editIndex = k;
            this.errors = {};
            this.file_no=item.file_no;
            this.lc_no=item.lc_number;
            this.sup_name = item.sup_name;
            this.value=item.value;
            this.fields.import_master_id = item.id;
            axios.get(`/commercial/import/bill-of-entry/${item.id}/data`)
                .then(response => {
                    if(response.data.status == true)
                    {
                        const data = response.data.value;
                        this.fields.id = data.id;
                        this.fields.entry_no = data.entry_no;
                        this.fields.entry_date = data.entry_date; 
                        this.fields.bond = data.bond;
                        this.fields.bond_date = data.bond_date;
                        this.fields.trip_rcv_date = data.trip_rcv_date; 
                        this.fields.control_copy_rcv_date = data.control_copy_rcv_date;
                        this.fields.control_bank_sub_date = data.control_copy_rcv_date;
                        this.fields.duty_amount = data.duty_amount;
                        this.fields.hs_code = data.hs_code; 
                        this.fields.assesment_value = data.assesment_value;
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });

            this.billEntryModal = true;

        },
        viewData(item)
        {
            this.fields = {
                id:'',
                import_master_id:'',
                entry_no:'', 
                entry_date:this.attributes.entry_date, 
                bond:'', 
                bond_date:'', 
                trip_rcv_date:'', 
                control_copy_rcv_date:'', 
                control_bank_sub_date:'', 
                duty_amount:'', 
                hs_code:'', 
                assesment_value:'',
            },
            axios.get(`/commercial/import/bill-of-entry/${item.id}/data`)
                .then(response => {
                    if(response.data.status == true)
                    {
                        this.file_no=item.file_no;
                        this.lc_no=item.lc_number;
                        this.sup_name = item.sup_name;
                        this.value=item.value;
                        this.fields.import_master_id = item.id;
                        const data = response.data.value;
                        this.fields.id = data.id;
                        this.fields.entry_no = data.entry_no;
                        this.fields.entry_date = data.entry_date; 
                        this.fields.bond = data.bond;
                        this.fields.bond_date = data.bond_date;
                        this.fields.trip_rcv_date = data.trip_rcv_date; 
                        this.fields.control_copy_rcv_date = data.control_copy_rcv_date;
                        this.fields.control_bank_sub_date = data.control_copy_rcv_date;
                        this.fields.duty_amount = data.duty_amount;
                        this.fields.hs_code = data.hs_code; 
                        this.fields.assesment_value = data.assesment_value;
                        this.billEntryModalView = true;
                    }else{
                        $.notify('No Data Found','error');
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });

            

        },
        save(){
            try{
                axios.post('/commercial/import/bill-of-entry/store', this.fields)
                .then(response => {
                        if(response.data.status === true){
                            this.tableData[this.editIndex].bill_id = response.data.value.id;
                            this.billEntryModal = false;
                        }else{
                            console.log(response.data.errors);
                            this.errors = response.data.errors;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                // console.log('ERROR');
                console.log(e);
            }
        },
        billOfEntryReport(){
            this.BillOfEntryReport=true;
        },
         printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/export-invoice.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        printBillOfEntryReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                base_url + "/assets/css/bootstrap-5-2-0.css",
                base_url + "/assets/css/print/commercial/bill-entry-report.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
    },
};
</script>
<style></style>
