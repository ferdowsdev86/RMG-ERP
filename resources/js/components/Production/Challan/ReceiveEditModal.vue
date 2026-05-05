<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Challan View
                    </h5>
                    <v-spacer></v-spacer>
                    <button :disabled="resultData ? (parseInt(totalReceivedQty) > 0 ? btnDisable : true) : false" type="button" class="btn btn-sm btn-primary" @click="save()" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px">
                        <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Save
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 10px">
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
                    <div class="px-4" v-else id="printArea">
                        <div class="d-flex flex-row-reverse">
                            <div>
                                <img class="unit-logo" style="height: 80px"
                                    :src="'../../..' + resultData.master_data.factory_information.hr_unit_logo"
                                    :alt="resultData.master_data.factory_information.hr_unit_short_name" />
                            </div>
                        </div>

                        <table class="w-100"
                            style="display: table; line-height: 19px; font-weight: 600; font-size: 14px;">
                            <tr>
                                <td style="width: 50%">
                                    Factory Address :<br />
                                    {{
                                            resultData.master_data.factory_information.hr_unit_name
                                    }}
                                    <br />
                                    {{
                                            resultData.master_data.factory_information.hr_unit_address
                                    }}
                                    <br />
                                    {{
                                            resultData.master_data.factory_information.hr_unit_telephone
                                    }}
                                </td>
                                <td style="
                                        width: 50%;
                                        border-left: 1px solid;
                                        padding-left: 35px;
                                    ">
                                    <template v-if="[2,4,5].includes(parseInt(resultData.master_data.challan_type))">
                                        To Address : <br />
                                        {{
                                            resultData.master_data.destination_unit
                                    }}
                                    <br />
                                    {{
                                            resultData.master_data.destination_address
                                    }}
                                    <br />
                                    {{
                                            resultData.master_data.destination_telephone
                                    }}
                                    </template>
                                    <template v-else>
                                        To Address : <br />
                                      {{ resultData.master_data.to_address }}
                                    </template>

                                </td>
                            </tr>
                        </table>
                        <div id="excelArea">

                        <p style="
                                text-align: center;
                                margin-top: 12px;
                                font-weight: 800;
                                font-size: large;
                            ">
                            {{ parseInt(resultData.master_data.challan_type) === 2 || parseInt(resultData.master_data.challan_type) === 5 ? 'Wash Received Challan' : 'Rewash Received Challan' }}
                        </p>
                        <table class="w-100 border-none" style="display: table; line-height: 19px" :border="view_type=='excel' ? 1 : 0 ">
                            <tr>
                                <td style="font-weight: 800;">
                                    Challan No :
                                    {{ resultData.master_data.challan_no }}
                                </td>
                                <td>
                                    Driver Name :
                                    {{ resultData.master_data.driver_name }}
                                </td>
                                <td>
                                    Shiping Mode :
                                    {{
                                            resultData.master_data
                                                .shipping_mode_name
                                    }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Transport Name :
                                    {{ resultData.master_data.transport_name }}
                                </td>
                                <td>
                                    Drever Licence No :
                                    {{ resultData.master_data.licence_no }}
                                </td>
                                <td>
                                    Challan Date :
                                {{ resultData.master_data.challan_date }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Lock No :
                                    {{ resultData.master_data.lock_no }}
                                </td>
                                <td>
                                    Driver Contact No :
                                    {{ resultData.master_data.contact }}
                                </td>
                                <td>
                                    Transport In Date :
                                    {{ resultData.master_data.transport_in_date }}
                                </td>

                            </tr>
                            <tr>
                                <td>
                                    Destination :
                                    {{ resultData.master_data.destination }}
                                </td>
                                <td>
                                        <template v-if="resultData.master_data.wash_type && parseInt(resultData.master_data.wash_type) > 0">
                                        Type:   {{ parseInt(resultData.master_data.wash_type) === 1 ? 'Wash' : parseInt(resultData.master_data.wash_type) === 2 ? 'Rewash' : 'Rhinestone' }}
                                         <span v-if="[1,2].includes(Number(resultData.master_data.wash_return_type))" >Return</span>
                                        </template> 
                                    </td>
                                <td>
                                    Vechicle No  :
                                    {{ resultData.master_data.vehicle_no }}
                                </td>
                            </tr>
                        </table>
                        <template v-if="resultData.child_general_data.length">
                            <table class="table table-sm table-bordered table-hover mt-2" style="display: table" >
                                <thead>
                                    <tr style="background: aliceblue">
                                        <th scope="col" style="text-align: center;">SL</th>
                                        <th scope="col" style="text-align: center;">Buyer</th>
                                        <th scope="col" style="text-align: center;">Style No</th>
                                        <th scope="col" style="text-align: center;">Order No</th>
                                        <th scope="col" style="text-align: center;">Color</th>
                                        <th scope="col" style="text-align: center;">Po No</th>
                                        <th scope="col" style="text-align: center;">Country</th>
                                        <th scope="col" style="text-align: center;">Ex-Fty</th>
                                        <th scope="col" style="text-align: center;">Qty</th>
                                        <th scope="col" style="text-align: center;">Challan Qty</th>
                                        <th scope="col" style="text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">Reject Qty</th>
                                        <th scope="col" style="text-align: center;">Received Qty <button class="btn btn-sm btn-warning" @click="copyShiftQty" title="Received All Challan Qty"><i class="fa fa-copy"></i></button></th>
                                        <th scope="col" style="text-align: center;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(
                                            order_item, index
                                        ) in resultData.child_general_data" :key="index">
                                        <td style="text-align: center;">{{ index + 1 }}</td>
                                        <td style="text-align: center;">
                                            {{ order_item.b_name }}
                                        </td>
                                         <td style="text-align: center;">{{ order_item.stl_no }}</td>
                                        <td style="text-align: center;">
                                            {{ order_item.order_code }}
                                        </td>
                                       <td style="text-align: center;">
                                            {{ order_item.clr_name }}
                                        </td>
                                        <td style="text-align: center;">{{ order_item.po_no }}</td>
                                        <td style="text-align: center;">
                                            {{ order_item.cnt_name }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ order_item.po_ex_fty }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ order_item.po_qty }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ order_item.shift_qty }}
                                        </td>
                                        <td style="text-align: center;"  v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">
                                            {{ order_item.reject_qty || 0 }}
                                        </td>
                                        <td style="text-align: center;">
                                        <input type="number" v-model="order_item.received_qty" min="0" :max="order_item.shift_qty" @input="checkQty(order_item)" class="form-control text-center">
                                        </td>
                                        <td style="text-align: center;">
                                            {{ order_item.remarks}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight: 600 !important;text-align: right;" colspan="8">Total</td>
                                        <td style="font-weight: 600 !important;text-align: center;">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.po_qty||0),0) }}</td>
                                        <td style="font-weight: 600 !important;text-align: center;">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.shift_qty||0),0) }}</td>
                                        <td style="font-weight: 600 !important;text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.reject_qty||0),0) }}</td>
                                        <td style="font-weight: 600 !important;text-align: center;">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.received_qty||0),0) }}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                            
                        </template>
                        <template v-else>
                            <table class="table table-sm table-bordered table-hover mt-2" style="display: table" >
                                <thead>
                                    <tr style="background: aliceblue">
                                        <th scope="col" style="text-align: center;">SL</th>
                                        <th scope="col" style="text-align: center;">Buyer</th>
                                        <th scope="col" style="text-align: center;">Order No</th>
                                        <th scope="col" style="text-align: center;">Style No</th>
                                        <th scope="col" style="text-align: center;">Color</th>
                                        <th scope="col" style="text-align: center;">Qty</th>
                                        <th scope="col" style="text-align: center;">Challan Qty</th>
                                        <th scope="col" style="text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">Reject Qty</th>
                                        <th scope="col" style="text-align: center;">Received Qty <button class="btn btn-sm btn-warning" @click="copyShiftQty" title="Received All Challan Qty"><i class="fa fa-copy"></i></button></th>
                                         <th scope="col" style="text-align: center;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="9" style="text-align: center"
                                            v-if="resultData.wash_colors.length == 0">
                                            No Po Found
                                        </td>
                                    </tr>
                                    <tr v-for="(
                                            order_item, index
                                        ) in resultData.wash_colors" :key="index">
                                        <td style="text-align: center;">{{ index + 1 }}</td>
                                        <td style="text-align: center;">
                                            {{ order_item.b_name }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ order_item.order_code }}
                                        </td>
                                        <td style="text-align: center;">{{ order_item.stl_no }}</td>
                                        <td style="text-align: center;">
                                            {{ order_item.clr_name }}
                                        </td>


                                        <td style="text-align: center;">
                                            {{ order_item.clr_qty }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ order_item.shift_qty }}
                                        </td>
                                        <td style="text-align: center;"  v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">
                                            {{ order_item.reject_qty || 0 }}
                                        </td>
                                        <td style="text-align: center;">
                                        <input type="text" v-model="order_item.received_qty" class="form-control text-center">
                                        </td>
                                        <td style="text-align: center;"  v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">
                                            {{ order_item.remarks}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight: 600 !important;text-align: right;" colspan="5">Total</td>
                                        <td style="font-weight: 600 !important;text-align: center;">{{ resultData.wash_colors.reduce((total,item) => parseInt(total)+parseInt(item.clr_qty||0),0) }}</td>
                                        <td style="font-weight: 600 !important;text-align: center;">{{ resultData.wash_colors.reduce((total,item) => parseInt(total)+parseInt(item.shift_qty||0),0) }}</td>
                                        <td style="font-weight: 600 !important;text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">{{ resultData.wash_colors.reduce((total,item) => parseInt(total)+parseInt(item.reject_qty||0),0) }}</td>
                                        <td style="font-weight: 600 !important;text-align: center;">{{ resultData.wash_colors.reduce((total,item) => parseInt(total)+parseInt(item.received_qty||0),0) }}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        
                            
                        </template>
                       </div>


                    </div>
                </div>
            </div>
        </div>
        <v-app> </v-app>
    </div>
</template>

<script>
import SimplePrint from "simple-print";

export default {
    name: "ReceiveChallanEdit",
    props: ["data", "challan_id"],
    data() {
        return {
            loader: true,
            btnLoader: false,
            btnDisable: false,
            resultData: null,
            total_shift_qty: null,
            total_carton_qty: null,
            view_type:'print'
        };
    },
    created() {
        axios
            .get("/production/newchallan/list/" + this.challan_id)
            .then((response) => {
                if (response.data.type === "success") {
                    this.resultData = response.data.value;
                    if(this.resultData.wash_colors.length)
                {
                    this.resultData.wash_colors.forEach(val => {
                        val.received_qty = null;
                    });
                    this.total_shift_qty = this.resultData.wash_colors.reduce((total,{shift_qty}) => parseInt(total)+parseInt(shift_qty||0),0);
                }else{
                    Object.entries(this.resultData.child_general_data).forEach(
                        ([key, value]) => {
                            this.resultData.child_data.push({
                                id: value.id,
                                item: value.mr_cat_item_id,
                                item_name: value.item_name,
                                po_no: value.po_no,
                                order_code: value.order_code,
                                stl_no: value.stl_no,
                                stl_description: value.stl_description,
                                clr_name: value.clr_name,
                                po_qty: value.po_qty,
                                shift_qty: value.shift_qty,
                                shift_uom_name: value.shift_uom_name,
                                carton_qty: value.carton_qty,
                                carton_uom_name: value.carton_uom_name,
                                invoice: value.invoice,
                                remarks: value.remarks,
                            });
                        }
                    );
                    if (this.resultData.child_data.length != 0) {
                        Object.entries(this.resultData.child_data).forEach(
                            ([key, value]) => {
                                if (value.shift_qty) {
                                    this.total_shift_qty += parseFloat(value.shift_qty);
                                }
                                if (value.carton_qty) {
                                    this.total_carton_qty += parseFloat(value.carton_qty);
                                }
                            }
                        );
                    }
                }
                    
                    this.loader = false;
                }
            });
    },
    computed: {
        totalReceivedQty()
        {

            const color_received_qty = this.resultData.wash_colors.reduce((total,{received_qty}) => parseInt(total) + parseInt(received_qty||0),0);
            const po_received_qty = this.resultData.child_general_data.reduce((total,{received_qty}) => parseInt(total) + parseInt(received_qty||0),0);
            
            return color_received_qty || po_received_qty;
        }
    },
    methods: {
        checkQty(order_item)
        {
            if(Number(order_item.received_qty) > Number(order_item.shift_qty))
            {
                $.notify("Receive qty cannot excedd shift qty","error");
                order_item.received_qty = order_item.shift_qty;
            }
        },
        copyShiftQty()
        {
            this.resultData.wash_colors.forEach(val => {
                val.received_qty = val.shift_qty;
            });
            this.resultData.child_general_data.forEach(item => {
                item.received_qty = item.shift_qty;
            });
        },
        save()
        {
            if(this.btnDisable)
            {
                return;
            }
            if(parseInt(this.totalReceivedQty) > 0)
            {
                this.btnDisable=true;
                this.btnLoader=true;
                axios
                .post("/production/challan/receive-list-acknowledge",this.resultData)
                .then((response) => {
                    this.btnDisable=false;
                    this.btnLoader=false;
                    $.notify(response.data.message,response.data.status);
                    if (response.data.status === "success") {
                        this.$parent.getListData();
                        this.$emit('hideModal');
                    }
                }).catch((error) => {
                    this.btnDisable=false;
                    this.btnLoader=false;
                    console.log(error);
                });
            }
        },
        printFunction() {
            this.view_type= 'print';
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/fontawesome.css",
                    base_url + "/assets/css/print/production/challanview.css",
                ],
            });

            if (this.resultData.master_data.challan_type == 1) {
                var combined = document.createElement('div');
                combined.innerHTML = document.getElementById("printArea").outerHTML + '<br/> <p style="white-space: nowrap;text-align:center;"><i class="fa fa-scissors" aria-hidden="true" style="font-size:16px"></i>--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</p> <br/><br/>' + document.getElementById("printArea").outerHTML;
                combined.id = 'new';
                print.render(combined);
            } else {

                print.render(document.getElementById("printArea"));
            }


        },

        printExcelFunction()
        {
            this.view_type= 'excel';
            var location = 'data:application/vnd.ms-excel;base64,';
            var excelTemplate = '<html> ' +
                '<head> ' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
                '</head> ' +
                '<body> ' +
                document.getElementById("excelArea").innerHTML +
                '</body> ' +
                '</html>'
            window.location.href = location + window.btoa(excelTemplate);

            this.view_type= 'print';

        },

    },
};
</script>

<style scoped>
/* table.border-none {
    border-color: transparent; */
/* } */
</style>
