<template>
    <div>
        <div class="card card-info">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-edit"></i> {{ dinfo.title }}</h3>
                <div class="card-tool">
                    <a href="/wash/pi" class="btn btn-primary btn-sm">
                        <i class="fa fa-list"></i> List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div v-if="pageLoader" class="panel">
                    <div class="panel-body">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                </div>
                <div v-else>
                    <template>
                        <div class="row">
                            <div class="col-lg-12">
                                <h4 class="font-weight-bold">PI Info</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-2">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" class="form-control" id="pi-no"
                                        @keydown.space.prevent
                                        placeholder="Enter PI Number..." v-model="fields.pi_no"
                                        autocomplete="off"/>
                                    <label for="pi-no">PI No.</label>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                                        v-model="fields.pi_date" required/>
                                    <label for="piDate">PI Date</label>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="fields.pi_category" :options="pi_categories"
                                            placeholder="Choose PI Category..." id="pi-category"></v-select>
                                    <label for="pi-category">PI Category </label>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="fields.unit_id" :options="units"
                                    label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id"
                                    placeholder="Choose Unit..." id="unit">
                                    </v-select>
                                    <label for="unit">Unit </label>
                                </div>    
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.supplier_id" :options="suppliers"
                                        label="sup_name" :reduce="sup_name=> parseFloat(sup_name.sup_id)"
                                        placeholder="Choose Supplier..." id="supplier">
                                    </v-select>
                                    <label for="supplier">PI Supplier</label>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group has-float-label has-required">
                                    <div  class="form-group has-float-label has-required">
                                        <v-select id="tt_type" class="select-data" v-model="fields.tt_status" :options="tt_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Type..."></v-select>
                                        <label for="tt_type">PI Type</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-2">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="fields.ship_mode" :options="ship_modes"
                                        label="shipping_mode_name"
                                        :reduce="shipping_mode_name=>shipping_mode_name.id"
                                        placeholder="Choose shipping mode..." id="ship-mode">
                                    </v-select>
                                    <label for="ship-mode">Ship Mode </label>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="custom-file">
                                    <input type="file" multiple class="custom-file-input" id="pi-file" @change="fileChange">
                                    <label class="custom-file-label" for="pi-file" v-html="file_content"></label>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" class="form-control" placeholder="Enter HS Code..." v-model="fields.hs_code" autocomplete="off"/>
                                    <label>HS Code</label>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group has-float-label">
                                    <v-select id="payment_type" class="select-data" v-model="fields.tt_payment_type" :options="tt_payment_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Payment Type..."></v-select>
                                    <label for="payment_type">PI Payment Type</label>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group has-float-label">
                                    <input type="date" class="form-control" id="last_shipment_date" placeholder="Last Shipment Date" v-model="fields.last_shipment_date"/>
                                    <label for="last_shipment_date">Last Shipment Date</label>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="row" v-if="fields.bookings && parseFloat(fields.bookings.length) > 0">
                        <div class="col-lg-12">
                            <h4 class="font-weight-bold">{{ dinfo.summary }}</h4>
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center bg-aliceblue">
                                        <th class="py-1" width="100" rowspan="2">Sl</th>
                                        <th class="py-1" rowspan="2">Category</th>
                                        <th class="py-1" rowspan="2">Item Name</th>
                                        <th class="py-1 bg-success" colspan="2">Booking Info</th>
                                        <th class="py-1 bg-primary" width="200" colspan="3">PI</th>
                                    </tr>
                                    <tr class="text-center bg-aliceblue">                                        
                                        <th class="py-1" width="150">Qty</th>
                                        <!-- <th class="py-1" width="150">Price</th>
                                        <th class="py-1" width="150">Value</th> -->
                                        <th class="py-1" width="200">UOM</th>
                                        <th class="py-1" width="150">Qty</th>
                                        <th class="py-1" width="150">Price</th>
                                        <th class="py-1" width="150">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dt, i) in fields.bookings" :key="i">
                                        <td width="100" class="text-center">{{ i+1 }}</td>
                                        <td>{{ dt.item?.mr_material_sub_category?.msubcat_name }}</td>
                                        <td>{{ dt.item?.item_name }}</td>
                                        <td width="150" class="text-center">{{ dt.qty }}</td>
                                        <!-- <td width="150" class="text-right">{{ dt.unit_price }}</td>
                                        <td width="150" class="text-right">{{ dt.qty * dt.unit_price }}</td> -->
                                        <td width="200" class="text-center">
                                            <v-select v-model="dt.uom_id" :options="uoms" label="measurement_short_name" :reduce="uom=>uom.id" placeholder="Choose UoM..." id="uom_id">
                                            </v-select>
                                        </td>
                                        <td width="150">
                                            <input type="number" class="form-control text-center" v-model="dt.pi_qty" @input="getCalc(dt)" placeholder="Qty">
                                        </td>
                                        <td width="150">
                                            <input type="number" class="form-control text-right" v-model="dt.pi_unit_price" @input="getCalc(dt)" placeholder="Unit Price">
                                        </td>
                                        <td width="150" class="text-right">{{ dt.pi_qty * dt.pi_unit_price}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row" v-if="fields.booking_details && parseFloat(fields.booking_details.length) > 0">
                        <div class="col-lg-12">
                            <h4 class="font-weight-bold">{{ dinfo.details }}</h4>
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center bg-aliceblue">
                                        <th class="py-1" width="100" rowspan="2">Sl</th>
                                        <th class="py-1" rowspan="2">Style No</th>
                                        <th class="py-1" width="150" rowspan="2">Order Qty</th>
                                        <th class="py-1" width="150" rowspan="2">Order No</th>
                                        <th class="py-1" width="150" rowspan="2">Category</th>
                                        <th class="py-1" width="150" rowspan="2">Item</th>
                                        <th class="py-1 bg-success" rowspan="2">Booking Qty</th>
                                        <th class="py-1 bg-primary" colspan="3">PI</th>
                                    </tr>
                                    <tr class="text-center bg-aliceblue">
                                        <!-- <th class="py-1" width="100">Qty</th>
                                        <th class="py-1" width="100">Unit Price</th>
                                        <th class="py-1" width="150">Value</th> -->
                                        <th class="py-1" width="100">Qty</th>
                                        <th class="py-1" width="100">Unit Price</th>
                                        <th class="py-1" width="150">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dt, k) in fields.booking_details" :key="k">
                                        <td width="100" class="text-center">{{ k+1 }}</td>
                                        <td>{{ dt.order?.style?.stl_no }}</td>
                                        <td class="text-center">{{ dt.order_qty }}</td>
                                        <td>{{ dt.order?.order_code }}</td>
                                        <td>{{ dt.item?.mr_material_sub_category?.msubcat_name }}</td>
                                        <td>{{ dt.item?.item_name }}</td>
                                        <td width="100" class="text-center">{{ dt.qty }}</td>
                                        <!-- <td width="100" class="text-right">{{ dt.unit_price }}</td>
                                        <td width="150" class="text-right">{{ dt.qty * dt.unit_price }}</td> -->
                                        <td width="100" class="text-center">{{ dt.pi_qty }}</td>
                                        <td width="100" class="text-right">{{ dt.pi_unit_price }}</td>
                                        <td width="150" class="text-right">{{ dt.pi_qty * dt.pi_unit_price }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-2">
                            <button class="btn btn-sm btn-primary" @click="save" :disabled="saveBtnDisable">
                                <i class="fa fa-spin fa-spinner" v-if="saveBtnLoader"></i>
                                <i class="fa fa-save" v-else></i> {{ dinfo.status == 1 ? 'Update' : 'Save' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "PiCreate",
    props: ['attrs'],
    data() {
        return {
            saveBtnLoader: false,
            saveBtnDisable: false,
            pageLoader: true,
            booking_master: {},
            pi_categories: ['Foreign', 'Local'],
            tt_types:[{name:'Regular',value:0},{name:'TT',value:1},{name:'RTGS',value:3}],
            tt_payment_types:[{name:'No',value:0},{name:'Yes',value:1}],
            ship_modes:[],
            units:[],
            suppliers: [],
            uoms: [],
            order_qty: [],
            file_content: "PI Upload",
            dinfo: {},
            fields: {
                id: 0,
                unit_id: '',
                supplier_id: '',
                pi_no: '',
                pi_date: '',
                pi_category: '',
                ship_mode: '',
                tt_status: '',
                last_shipment_date: '',
                hs_code: '',
                tt_payment_type: '',
                bookings: [],
                booking_details: [],
                files: []
            },
        }
    },
    created() {
        this.booking_master = this.attrs.qry;
        this.dinfo = this.attrs.dinfo;
        // this.fields.unit_id = parseFloat(this.booking_master.unit_id);
        // this.fields.supplier_id = parseFloat(this.booking_master.supplier_id);
        // this.fields.bookings = this.attrs.qry.bookings;
        // this.fields.booking_details = this.attrs.qry.booking_details;
        this.ship_modes = this.attrs.ship_mode;
        this.units = this.attrs.unit;
        this.suppliers = this.attrs.supplier;
        this.uoms = this.attrs.uoms;
        this.order_qty = this.attrs.order_qty;
        let info = this.attrs.info;
        console.log(info);
        this.fields = {
            id: info.id ?? 0,
            unit_id: parseFloat(info.unit_id),
            supplier_id: parseFloat(info.mr_supplier_sup_id),
            pi_no: info.pi_no,
            pi_date: info.pi_date,
            pi_category: info.pi_category,
            ship_mode: info.ship_mode,
            tt_status: parseFloat(this.booking_master.tt_status),
            last_shipment_date: info.last_shipment_date,
            hs_code: info.hs_code,
            tt_payment_type: parseFloat(info.tt_payment_type),
            bookings: this.attrs.qry.bookings,
            booking_details: this.attrs.qry.booking_details,
            files: []
        };
        if(parseFloat(this.fields.bookings.length) > 0){
            this.pageLoader = false;
        }
    },
    methods:{
        fileChange(e) {
            this.fields.files = e.target.files;
            console.log(this.fields.files);
            this.file_content = e.target.files ? e.target.files[0].name : 'PI Upload';
        },
        save(){
            let baseUrl = '/wash/pi';
            this.saveBtnLoader = this.saveBtnDisable = true;
            axios.post(baseUrl, {
                params: this.fields
            })
            .then(rsp => {
                console.log(rsp);
                this.saveBtnLoader = this.saveBtnDisable = false;
                if(rsp.data.error == false){
                    this.fields = {
                        id: 0,
                        unit_id: this.booking_master.unit_id,
                        supplier_id: this.booking_master.supplier_id,
                        pi_no: '',
                        pi_date: '',
                        pi_category: '',
                        ship_mode: '',
                        tt_status: '',
                        pi_qty: 0,
                        pi_value: 0,
                        last_shipment_date: '',
                        hs_code: '',
                        tt_payment_type: '',
                        files: []
                    }
                    window.location = '/wash/pi';
                    $.notify(rsp.data.msg, 'success');
                } else {
                    $.notify(rsp.data.msg, 'error');
                }
            }).catch(error => {
                this.saveBtnLoader = this.saveBtnDisable = false;
                $.notify("Something wrong, please try again!", 'error');
                console.log(error);
                console.log('error');
            });
        },
        getCalc(dt){
            console.log(dt);
            let total = dt.pi_qty * dt.pi_unit_price;
            dt.pi_total_value = total ?? 0;
            let stone_id = parseFloat(dt.stone_type_id);
            let total_order_qty = this.order_qty[stone_id]['total_order_qty'];

            this.fields.booking_details.forEach(el => {
                if(parseFloat(el.stone_type_id) == stone_id){
                    const stone_qty = total_order_qty > 0 ? (dt.pi_qty / total_order_qty) * el.order_qty : 0;
                    el.pi_qty = parseFloat(stone_qty).toFixed(0),
                    el.pi_unit_price = dt.pi_unit_price ?? 0,
                    el.pi_total_value = parseFloat(el.pi_qty * el.pi_unit_price).toFixed(2),
                    el.uom_id = dt.uom_id
                    console.log(el.uom_id);
                }
            });
        }
    }
}
</script>
<style scoped>
.has-float-label .custom-file label::after, .has-float-label>span::after{
    background: #DDD;
    height: auto;
    top: auto;
    left: auto;
    right: inherit;
}
.btn{
    height: 30px;
    border-radius: 5px;
}
.form-control{
    height: 30px;
    border-radius: 5px;
    border: 1px solid #CCC;
}
.table td, .table th{
    vertical-align: middle;
}
</style>