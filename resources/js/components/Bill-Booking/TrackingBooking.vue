<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addTrackingBooking"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->

                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Tracking Booking List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template #item.amount="{ item }">
                                            <a class="btn btn-xs btn-link" @click="demurageAmount(item, tableData.indexOf(item))">{{item.amount?item.amount:''}}</a>

                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white" @click="editTrackingBooking(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteTrackingBooking(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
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
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.transport_name}}?</v-card-title>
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

         <!-- Start :: Expense Dialog Modal -->
         <div id="splTrack-modal" v-if="demurageAmountDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Demurage Amount</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control"  placeholder="demurage amount" v-model="demurageData.demurageAmount"  autocomplete="off"/>
                                        <label >Demurage Amount</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-success btn-sm" @click="demurageAmountChange">Confirm</a>

                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="closeButton">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Expense Dialog Modal -->

        <!-- Tracking Booking modal -->
        <div id="right_modal_item" v-if="trackingBookingDialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="trackingBookingDialog=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Tracking Booking">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                        <button type="button" class="close" @click="trackingBookingDialog=false" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="container">
                            <div class="row" v-if="modalType == 'Add'" v-for="(tracking_booking,i) in fields.tracking_booking" :key="i">
                                <div class="col-3">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select
                                            v-model="tracking_booking.production_unit_id"
                                            :options="unitList"
                                            label="hr_unit_short_name"
                                            :reduce="production_unit_id=>production_unit_id.hr_unit_id"
                                            :id="'production_unit_id'+i"
                                            :disabled="parseInt(fields.tracking_booking.length - 1) > parseInt(i) ? true : false"
                                        >
                                        </v-select>
                                        <label :for="'production_unit_id-'+i">Unit</label>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select
                                            v-model="tracking_booking.export_unit_id"
                                            :options="unitList"
                                            @input="resetRow(tracking_booking,i)"
                                            label="hr_unit_short_name"
                                            :reduce="export_unit_id=>export_unit_id.hr_unit_id"
                                            :id="'export_unit_id'+i"
                                            :disabled="parseInt(fields.tracking_booking.length - 1) > parseInt(i) ? true : false"
                                        >
                                        </v-select>
                                        <label :for="'export_unit_id-'+i">Export Unit</label>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="date" class="form-control" :id="'booking_date-'+i" v-model="tracking_booking.booking_date" @input="vehicle_sl(tracking_booking,i)" placeholder="booking date" autocomplete="off" />
                                        <label :for="'booking_date-'+i">Booking Date</label>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="tracking_booking.transport_name" :options="transportNameList" label="supplier" :reduce="transport=>transport.supplier" :id="'transport_name-'+i"> </v-select>
                                        <label :for="'transport_name-'+i">Transport Name</label>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'vehicle_sl-'+i" v-model="tracking_booking.vehicle_sl" placeholder="vehicle_sl" autocomplete="off" readonly />
                                        <label :for="'vehicle_sl-'+i">Vehicle SL.</label>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'destination-'+i" v-model="tracking_booking.destination" placeholder="Destination" autocomplete="off" />
                                        <label :for="'destination-'+i">Destination</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="number" class="form-control" :id="'amount-'+i" v-model="tracking_booking.amount" placeholder="Amount" autocomplete="off" />
                                        <label :for="'amount-'+i">Amount</label>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="row">
                                    <div class="col-10">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="1" :id="'remarks-'+i" v-model="tracking_booking.remarks"></textarea>
                                            <label :for="'remarks-'+i">Remarks</label>
                                        </div>
                                    </div>

                                    </div>
                                    <div class="col-2">
                                    <button v-if="i !== 0" type="button" class="btn btn-xs btn-danger text-white" @click="removeTrackingBookingRow(i)">
                                        <i class="ace-icon fa fa-trash"></i>
                                    </button>

                                    <button type="button" v-if="i == 0" class="btn btn-xs btn-success text-white" @click="addTrackingBookingRow">
                                        <i class="ace-icon fa fa-plus"></i>
                                    </button>

                                    </div>
                                </div>

                                </div>

                            </div>

                            <div class="row" v-if="modalType != 'Add'">
                                <div class="col">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fieldsEdit.production_unit_id" :options="unitList" label="hr_unit_short_name" :reduce="production_unit_id=>production_unit_id.hr_unit_id" :id="'production_unit_id'"> </v-select>
                                        <label :for="'production_unit_id'">Unit</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fieldsEdit.export_unit_id" :options="unitList" label="hr_unit_short_name" :reduce="export_unit_id=>export_unit_id.hr_unit_id" :id="'export_unit_id'"> </v-select>
                                        <label :for="'export_unit_id'">Export Unit</label>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="date" class="form-control" :id="'booking_date'" v-model="fieldsEdit.booking_date" placeholder="booking date" autocomplete="off" />
                                        <label :for="'booking_date'">Booking Date</label>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fieldsEdit.transport_name" :options="transportNameList" label="name" :reduce="transport=>transport.name" :id="'transport_name'"> </v-select>

                                        <label :for="'transport_name'">Transport Name</label>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'vehicle_sl'" v-model="fieldsEdit.vehicle_sl" placeholder="vehicle_sl" autocomplete="off" />
                                        <label :for="'vehicle_sl'">Vehicle SL.</label>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'destination'" v-model="fieldsEdit.destination" placeholder="Destination" autocomplete="off" />
                                        <label :for="'destination'">Destination</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="number" class="form-control" :id="'amount'" v-model="fieldsEdit.amount" placeholder="Amount" autocomplete="off" />
                                        <label :for="'amount'">Amount</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="1" :id="'remarks'" v-model="fieldsEdit.remarks"></textarea>
                                            <label :for="'remarks'">Remarks</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 text-right">
                                <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()">
                                    <i class="fa fa-floppy-o"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- bank modal -->
    </div>
</template>
<script>
    export default {
        name: "trackingBooking",
        data() {
            return {
                trackingBookingDialog: false,
                dialogDelete: false,
                dialog: false,
                demurageAmountDialog: false,
                previousInfomation: [],
                dialogBranch: false,
                permission: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    tracking_booking: [{ production_unit_id:"",export_unit_id: "", transport_name: "", booking_date: "", vehicle_sl: "", destination: "", amount: "", remarks: "" }],
                },
                fieldsEdit: {
                    id: "",
                    export_unit_id: "",
                    production_unit_id:"",
                    transport_name: "",
                    vehicle_sl: "",
                    booking_date: "",
                    destination: "",
                    amount: "",
                    remarks: "",
                },
                demurageData:{
                    id: "",
                    demurageAmount: "",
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
                        text: "Production Unit",
                        value: "production_unit.hr_unit_short_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Export Unit",
                        value: "export_unit.hr_unit_short_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Transport Name",
                        value: "transport_name",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Booking Date",
                        value: "booking_date",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Vehicle SL",
                        value: "vehicle_sl",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Vehicle No",
                        value: "vehicle_no",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Loading Date",
                        value: "truck_load_date",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Unloading Date",
                        value: "truck_unload_date",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Destination",
                        value: "destination",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Demurage",
                        value: "demurage_amount",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Amount",
                        value: "amount",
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
                unitList: [],
                supplierList: [],
                transportNameList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.trackingBooking;
            this.unitList = this.attributes.unitList;
            // this.transportNameList = this.attributes.transportName;
            this.supplierList = this.attributes.supplier;
            this.getTransportInfo()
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
            demurageAmountChange() {
                axios.post("tracking-booking/demurage-bill", this.demurageData).then((response) => {
                    if (response.data.type === "success")
                    {
                        this.filteredData[this.demurageData.index].demurage_amount = response.data.value.demurage_amount;

                        $.notify(response.data.message, response.data.type === "success" ? "success" : "error");
                        this.demurageAmountDialog=false;

                        this.demurageData = {
                                id: "",
                                demurageAmount: ""
                            };
                    }


                    })
                    .catch((error) => {
                        console.log(error);
                    });

            },
            demurageAmount(data,k) {
                this.demurageData.id = data.id;
                this.demurageData.index = k;
                this.demurageData.demurageAmount = data.demurage_amount;
                this.demurageAmountDialog=true;
            },
            filterName(item) {
                return item.bank_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
            },
            filterShortCode(item) {
                return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
            },
            filterType(item) {
                return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
            },
            addTrackingBooking() {
                this.fields = {
                    tracking_booking: [{ production_unit_id:"",export_unit_id: "", transport_name: "", booking_date: "", vehicle_sl: "", destination: "", amount: "", remarks: "" }],
                };
                this.trackingBookingDialog = true;
                this.modalType = "Add";
                this.modalTitle = `Tracking Booking`;
            },
            deleteTrackingBooking(data, k) {
                this.dialogDelete = true;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.transport_name = data.transport_name;
                this.fieldsEdit.index = k;
            },
            deleteConfirm() {
                try {
                    axios
                        .delete("/tracking-booking/" + this.fieldsEdit.id)

                        .then((response) => {
                            if (response.data.type === "success") {
                                var k = this.fieldsEdit.index;
                                this.filteredData.splice(k, 1);
                                this.dialogDelete = false;
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }
            },

            editTrackingBooking(data, k) {
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.transport_name = data.transport_name;
                this.fieldsEdit.booking_date = data.booking_date;
                this.fieldsEdit.export_unit_id = parseInt(data.export_unit_id);
                this.fieldsEdit.production_unit_id = parseInt(data.production_unit_id);
                this.fieldsEdit.destination = data.destination;
                this.fieldsEdit.amount = data.amount;
                this.fieldsEdit.vehicle_sl = data.vehicle_sl;
                this.fieldsEdit.remarks = data.remarks;

                this.fieldsEdit.index = k;
                this.trackingBookingDialog = true;

                this.modalType = "Update";
                this.modalTitle = `Edit Tracking Booking`;
            },
            addTrackingBookingRow() {
                var startlenght = this.fields.tracking_booking.length;
                //    console.log(startlenght-1);
                // document.getElementById('export_unit_id-'+(startlenght-1)).disabled = true;
                document.getElementById("booking_date-" + (startlenght - 1)).readOnly = true;
                this.fields.tracking_booking.push({ production_unit_id:"",export_unit_id: "", transport_name: "", booking_date: "", vehicle_sl: "", destination: "", amount: "", remarks: "" });
            },
            removeTrackingBookingRow(index) {
                document.getElementById("booking_date-" + (index - 1)).readOnly = false;
                if (this.fields.tracking_booking.length !== 1) {
                    this.fields.tracking_booking.splice(index, 1);
                }
            },
            update() {
                console.log(this.fieldsEdit);
                try {
                    axios.patch("/tracking-booking/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        if (response.data.status === true) {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].export_unit_id = response.data.value.export_unit_id;
                            this.filteredData[k].production_unit_id = response.data.value.production_unit_id;
                            this.filteredData[k].transport_name = response.data.value.transport_name;
                            this.filteredData[k].booking_date = response.data.value.booking_date;
                            this.filteredData[k].vehicle_sl = response.data.value.vehicle_sl;
                            this.filteredData[k].export_unit = response.data.value.export_unit;
                            this.filteredData[k].production_unit = response.data.value.production_unit;
                            this.filteredData[k].destination = response.data.value.destination;
                            this.filteredData[k].amount = response.data.value.amount;
                            this.filteredData[k].remarks = response.data.value.remarks;

                            this.fieldsEdit = {
                                id: "",
                                export_unit_id: "",
                                production_unit_id:"",
                                transport_name: "",
                                booking_date: "",
                                destination: "",
                                amount: "",
                                remarks: "",
                            };
                        }
                        this.trackingBookingDialog = false;
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            save() {
                axios.post("/tracking-booking", this.fields).then((response) => {
                    console.log(this.filteredData);
                    if (response.data.status === true) {
                        for (let i = 0; i < Object.values(response.data.value).length; i++) {
                            this.filteredData.unshift(response.data.value[i]);
                        }

                        this.fields = {
                            tracking_booking: [{ production_unit_id:"",export_unit_id: "", transport_name: "", booking_date: "", vehicle_sl: "", destination: "", amount: "", remarks: "" }],
                        };
                        this.trackingBookingDialog = false;
                    }

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },

            resetRow(data, key) {
                data.booking_date = null;
                data.vehicle_sl = null;
            },
            closeButton() {
                this.demurageAmountDialog = false;
            },
            vehicle_sl(data, key) {
                var dataF = Object.values(this.fields.tracking_booking);
                var filters = [{ export_unit_id: data.export_unit_id }, { booking_date: data.booking_date }];
                var matchData = filter(dataF, filters);
                function filter(dataF, filter) {
                    return dataF.filter(function (d) {
                        return filter.every(function (f) {
                            var k = Object.keys(f)[0];
                            return d[k] === f[k];
                        });
                    });
                }

                // if(data.vehicle_sl){
                //     console.log("hi");
                //      console.log(this.previousInfomation);

                // }
                // else{
                if (matchData.length == 1) {
                    this.dataGetFormDatabase(data);
                } else {
                    var length = matchData.length - 2;
                    data.vehicle_sl = parseInt(matchData[length].vehicle_sl) + 1;
                }

                //}
                this.previousInfomation = this.fields.tracking_booking;
            },
            dataGetFormDatabase(data) {
                axios
                    .post("tracking-booking/vechile-sl", data)
                    .then((response) => {
                        console.log(response.data);

                        if (response.data.vehicle_sl == null) {
                            data.vehicle_sl = 1;
                        } else {
                            data.vehicle_sl = parseInt(response.data.vehicle_sl) + 1;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },
            getTransportInfo() {
                axios.get(this.url + "/transport-info").then(res => {
                    this.transportNameList = res.data
                }).catch((err) => {
                    console.log(err)
                })

            }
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
