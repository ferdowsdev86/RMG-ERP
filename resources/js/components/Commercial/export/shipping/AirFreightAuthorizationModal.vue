<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                        data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        AIR Freight Authorization
                    </h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"
                        @click="$emit('hideModal')">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 40px">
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
                    <div v-else class="row">
                        <div class="col-md-12" v-if="parseInt(item.status) !== 1">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="item.merchant_user_id" @search="onSearchUser" :filterable="true"
                                            :options="userList" label="name" :reduce="user=>user.id" id="user_id"
                                            placeholder="Type to search merchandiser ...">
                                            <template slot="no-options">
                                                Type to search merchandiser ...
                                            </template>
                                        </v-select>
                                        <label for="user_id">Merchandiser</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" id="send_date" v-model="item.send_date" class="form-control"/>
                                        <label for="send_date">Date</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <button type="button" @click="save()" class="btn btn-sm btn-outline-success" :disabled="btnDisable"><i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-check-circle'"></i> Send</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-bordered table-hover" style="width:100%;">
                            <tbody>
                                <tr>
                                    <td style="width:28%;"><b>Buyer Name</b></td>
                                    <td style="width:20%;">{{item.b_name}}</td>
                                    <td style="width:6%;border:none;border-top: 1px solid white;"></td>
                                    <td style="width:28%;"><b>Order Confirmation Date</b></td>
                                    <td  style="width:20%;">
                                        <template v-if="parseInt(item.status) === 1">
                                            {{item.order_confirmation_date}}
                                        </template>
                                        <template v-else>
                                            <input type="date" v-model="item.order_confirmation_date" class="form-control text-right"/>
                                        </template>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:28%;"><b>Style No.</b></td>
                                    <td style="width:20%;">{{item.stl_no}}</td>
                                    <td style="width:6%;border:none;"></td>
                                    <td style="width:28%;"><b>Fabric Booking Date</b></td>
                                    <td  style="width:20%;">
                                        <template v-if="parseInt(item.status) === 1">
                                            {{item.fabric_booking_date}}
                                        </template>
                                        <template v-else>
                                            <input type="date" v-model="item.fabric_booking_date" class="form-control text-right"/>
                                        </template>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:28%;"><b>PO No.</b></td>
                                    <td style="width:20%;">{{item.po_no}}</td>
                                    <td style="width:6%;border:none;"></td>
                                    <td style="width:28%;"><b>Fabric Delivery Date</b></td>
                                    <td  style="width:20%;">
                                        <template v-if="parseInt(item.status) === 1">
                                            {{item.fabric_delivery_date}}
                                        </template>
                                        <template v-else>
                                            <input type="date" v-model="item.fabric_delivery_date" class="form-control text-right"/>
                                        </template>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:28%;"><b>Job No/Order Number</b></td>
                                    <td style="width:20%;">{{item.order_code}}</td>
                                    <td style="width:6%;border:none;"></td>
                                    <td style="width:28%;"><b>File Handover Date</b></td>
                                    <td  style="width:20%;">
                                        <template v-if="parseInt(item.status) === 1">
                                            {{item.file_handover_date}}
                                        </template>
                                        <template v-else>
                                            <input type="date" v-model="item.file_handover_date" class="form-control text-right"/>
                                        </template>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:28%;"><b>Garments Description</b></td>
                                    <td style="width:20%;">{{item.item}}</td>
                                    <td style="width:6%;border:none;"></td>
                                    <td style="width:28%;"><b>Scheduled/Sea Shipment Date</b></td>
                                    <td  style="width:20%;">
                                        <template v-if="parseInt(item.status) === 1">
                                            {{item.shipment_date}}
                                        </template>
                                        <template v-else>
                                            <input type="date" v-model="item.shipment_date" class="form-control text-right"/>
                                        </template>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:28%;"><b>Order Qty. (Pcs.)</b></td>
                                    <td style="width:20%;">{{item.total_invoice_qty}}</td>
                                    <td style="width:6%;border:none;"></td>
                                    <td style="width:28%;"><b>Air Shipment Day</b></td>
                                    <td  style="width:20%;">{{item.ex_factory_date}}</td>
                                </tr>
                                <tr>
                                    <td style="width:28%;"><b>Air-Freight Portion</b></td>
                                    <td style="width:20%;">{{item.total_invoice_qty}}</td>
                                    <td style="width:6%;border:none;"></td>
                                    <td style="width:28%;"><b>Difference</b></td>
                                    <td  style="width:20%;">{{ item.shipment_date && item.ex_factory_date ?  date_difference(item.shipment_date,item.ex_factory_date) : null }}</td>
                                </tr>
                                <tr>
                                    <td style="width:28%;"><b>Total LC Value: Air Portion</b></td>
                                    <td style="width:20%;">$ {{item.total_invoice_value}}</td>
                                    <td style="width:6%;border:none;"></td>
                                    <td style="width:28%;"><b>File & Invoice No.</b></td>
                                    <td  style="width:20%;">{{item.invoice_no}}</td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="height: 50px;border: none;border-left: 1px solid white;border-right: 1px solid white;"></td>
                                </tr>
                                <tr>
                                    <td style="width:28%;" rowspan="2"><b>Air-Freight Details</b></td>
                                    <td style="width:20%;text-align: right;"><b>Air-Freight/Kg. ($)</b></td>
                                    <td style="width:6%;border:none;"></td>
                                    <td style="width:28%;text-align: right;"><b>Goods Weight (Kg.)</b></td>
                                    <td  style="width:20%;text-align: right;"><b>Total Air-Freight Value ($)</b></td>
                                </tr>
                                <tr>
                                    <td style="width:20%;text-align: right;">{{ item.per_kg_freight_charge }}</td>
                                    <td style="width:6%;border:none;border-bottom: 1px solid white;"></td>
                                    <td style="width:28%;text-align: right;">{{item.gross_weight}}</td>
                                    <td  style="width:20%;text-align: right;">{{item.feeder_dollar_amount}}</td>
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
    name: "AirFreightAuthorizationModal",
    props: ["data"],
    data() {
        return {
            base_url: window.location.origin,
            loader: false,
            btnDisable: false,
            btnLoader: false,
            item:{},
            delayTimeout: null,
            userList:[]
        };
    },
    created() {
        this.fetchData();
    },
    props: ['id'],
    methods: {
        fetchData() {
            this.loader = true;
            axios
                .get("/commercial/export/air-freight-authorization-data/" + this.id)
                .then((response)  => {
                    this.item = response.data;
                    this.loader = false;
                });
        },
        onSearchUser(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.userList = [];
                    axios.get(`/commercial/export/merchant-user-list?search_text=${search}`)
                        .then((response) => {
                            this.userList = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        save() {

            if(this.btnDisable) return;
            this.btnLoader = this.btnDisable = true;
            if(!this.item.merchant_user_id){
                $.notify("Merchandiser is required", "error");
                return;
            }
            if(!this.item.send_date){
                $.notify("Date is required", "error");
                return;
            }
            try {
                axios
                    .post(
                        "/commercial/export/store-air-freight-authorization",this.item)
                    .then((response) => {
                        this.btnLoader = this.btnDisable = false;
                        $.notify(response.data.message, response.data.status);
                        if (response.data.status === "success") {
                            this.$emit("hideModal");
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        date_difference(from_date, to_date) {
            let date1 = new Date(from_date);
            let date2 = new Date(to_date);
            let diffTime = Math.abs(date2 - date1);
            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return diffDays;
        },
    },
};
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}


</style>
