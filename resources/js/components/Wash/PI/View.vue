<template>
    <div>
        <div class="card card-info">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-eye"></i> PI Details View</h3>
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
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <tr>
                                        <th class="bg-aliceblue py-1">PO No</th>
                                        <td class="py-1">{{ fields.pi_no }}</td>
                                        <th class="bg-aliceblue py-1">PI Date</th>
                                        <td class="py-1">{{ fields.pi_date }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-aliceblue py-1">PI Category</th>
                                        <td class="py-1">{{ fields.pi_category }}</td>
                                        <th class="bg-aliceblue py-1">Unit</th>
                                        <td class="py-1">{{ fields.unit_id }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-aliceblue py-1">Supplier</th>
                                        <td class="py-1">{{ fields.supplier_id }}</td>
                                        <th class="bg-aliceblue py-1">Ship Mode</th>
                                        <td class="py-1">{{ fields.ship_mode }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-aliceblue py-1">PI Type</th>
                                        <td class="py-1">{{ fields.tt_status }}</td>
                                        <th class="bg-aliceblue py-1">PI Payment Type</th>
                                        <td class="py-1">{{ fields.tt_payment_type }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-aliceblue py-1">Last Shipment Date</th>
                                        <td class="py-1">{{ fields.last_shipment_date }}</td>
                                        <th class="bg-aliceblue py-1">Remarks</th>
                                        <td class="py-1">{{ fields.remarks }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </template>

                    <template v-if="oldFiles && oldFiles.length > 0">
                        <h4 class="font-weight-bold">Uploaded Files</h4>
                        <ul>
                            <li v-for="(dt, i) in oldFiles" :key="i">
                                <a :href="dt.file" target="_blank" class="text-primary">{{ dt.original_file }}</a>
                            </li>
                        </ul>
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
                                        <th class="py-1" rowspan="2">HS Code</th>
                                        <th class="py-1 bg-success" colspan="2">Booking Info</th>
                                        <th class="py-1 bg-primary" width="200" colspan="3">PI</th>
                                    </tr>
                                    <tr class="text-center bg-aliceblue">                                        
                                        <th class="py-1" width="150">Qty</th>
                                        <th class="py-1" width="200">UOM</th>
                                        <th class="py-1" width="150">Qty</th>
                                        <th class="py-1" width="150">Price</th>
                                        <th class="py-1" width="150">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dt, i) in fields.bookings" :key="i">
                                        <template v-if="parseFloat(dt.qty) > 0 || parseFloat(dt.pi_qty) > 0">
                                            <td width="100" class="text-center">{{ i+1 }}</td>
                                            <td>{{ dt.item?.mr_material_sub_category?.msubcat_name }}</td>
                                            <td>{{ dt.item?.item_name }}</td>
                                            <td>{{ dt.hs_code }}</td>
                                            <td width="150" class="text-center">{{ dt.qty }}</td>
                                            <td width="200" class="text-center"></td>
                                            <td width="150" class="text-center">{{ dt.pi_qty }}</td>
                                            <td width="150" class="text-right">{{ dt.pi_unit_price }}</td>
                                            <td width="150" class="text-right">{{ parseFloat(dt.pi_qty * dt.pi_unit_price).toFixed(2) }}</td>    
                                        </template>                                        
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="font-weight-bold">Freight Charge</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">{{ fields.freight_charge }}</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="font-weight-bold">Total</td>
                                        <td></td>
                                        <td class="text-center">{{ booking_master.booking_qty }}</td>
                                        <td></td>
                                        <td class="text-center">{{ booking_master.pi_qty }}</td>
                                        <td class="text-right"></td>
                                        <td class="text-right">
                                            {{ parseFloat(booking_master.pi_value) + parseFloat(fields.freight_charge) }}
                                        </td>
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
                                        <th class="py-1" width="150" rowspan="2">HS Code</th>
                                        <th class="py-1 bg-success" rowspan="2">Booking Qty</th>
                                        <th class="py-1 bg-primary" colspan="3">PI</th>
                                    </tr>
                                    <tr class="text-center bg-aliceblue">
                                        <th class="py-1" width="100">Qty</th>
                                        <th class="py-1" width="100">Unit Price</th>
                                        <th class="py-1" width="150">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dt, k) in fields.booking_details" :key="k">
                                        <template v-if="parseFloat(dt.qty) > 0 || parseFloat(dt.pi_qty) > 0">
                                            <td width="100" class="text-center">{{ k+1 }}</td>
                                            <td>{{ dt.order?.style?.stl_no }}</td>
                                            <td class="text-center">{{ dt.order_qty }}</td>
                                            <td>{{ dt.order?.order_code }}</td>
                                            <td>{{ dt.item?.mr_material_sub_category?.msubcat_name }}</td>
                                            <td>{{ dt.item?.item_name }}</td>
                                            <td>{{ dt.hs_code }}</td>
                                            <td width="100" class="text-center">{{ dt.qty }}</td>
                                            <td width="100" class="text-center">{{ dt.pi_qty }}</td>
                                            <td width="100" class="text-right">{{ dt.pi_unit_price }}</td>
                                            <td width="150" class="text-right">{{ parseFloat(dt.pi_qty * dt.pi_unit_price).toFixed(2) }}</td>    
                                        </template>                                        
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="font-weight-bold">Freight Charge</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">{{ fields.freight_charge }}</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="font-weight-bold">Total</td>
                                        <td></td>
                                        <td class="text-center">{{ booking_master.booking_qty }}</td>
                                        <td class="text-center">{{ booking_master.pi_qty }}</td>
                                        <td class="text-right"></td>
                                        <td class="text-right">
                                            {{ parseFloat(booking_master.pi_value) + parseFloat(fields.freight_charge) }}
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
            total_qty: 0,
            total_pi_value: 0,
            total_freight: 0,
            total_value: 0,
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
                freight_charge: 0,
                bookings: [],
                booking_details: [],
                remarks: ''
            },
            files:[],
            oldFiles: [],
        }
    },
    created() {
        let info = this.attrs.info;
        this.booking_master = this.attrs.qry;
        if(info){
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
                freight_charge: info.freight_charge,
                remarks: info.remarks
            };

            this.oldFiles = info.mr_files;
            console.log(this.oldFiles);
        }
        
        this.dinfo = this.attrs.dinfo;
        this.fields.unit_id = parseFloat(this.booking_master.unit_id);
        this.fields.supplier_id = parseFloat(this.booking_master.supplier_id);
        this.fields.bookings = this.attrs.qry.bookings;
        this.fields.booking_details = this.attrs.qry.booking_details;
        this.ship_modes = this.attrs.ship_mode;
        this.units = this.attrs.unit;
        this.suppliers = this.attrs.supplier;
        this.uoms = this.attrs.uoms;
        this.order_qty = this.attrs.order_qty;
        
        let booking_lng = this.fields.bookings?.length;
        if(parseInt(booking_lng) > 0){
            this.pageLoader = false;
        }
    },
    methods:{
        onFileChange(event) {
            this.files = event.target.files;
            this.file_content = event.target.files ? event.target.files[0].name : 'PI Upload';
        },
        save(){

            const config = {
                headers: {
                    "content-type": "multipart/form-data",
                },
            };
            let formData = new FormData();
            if(this.files){
                for (var i = 0; i < this.files.length; i++) {
                    let file = this.files[i];
                    formData.append("files[" + i + "]", file);
                }
            }

            console.log(this.fields);
            formData.append("fields", JSON.stringify(this.fields));
            
            let baseUrl = '/wash/pi';
            this.saveBtnLoader = this.saveBtnDisable = true;
            axios.post(baseUrl, formData, config)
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
                        remarks: ''
                    };
                    this.files = [];
                    this.oldFiles = [];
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
                    el.uom_id = dt.uom_id,
                    el.hs_code = dt.hs_code
                }
            });
        },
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