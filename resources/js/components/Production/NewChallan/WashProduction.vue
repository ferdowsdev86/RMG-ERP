<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div class="modal-content">
                <div class="modal-header py-1">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Challan List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Wash Production
                    </h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <div class="col-md-12">
                        <table class="table table-bordered table-sm w-100">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Order ID</th>
                                    <th>Order Code</th>
                                    <th>Order Wash Rcv</th>
                                    <th>Order Wash Del</th>
                                    <th>Color ID</th>
                                    <th>Color Name</th>
                                    <th>Color Wash Rcv</th>
                                    <th>Color Wash Del</th>
                                    <th></th>
                                    <th>PO ID</th>
                                    <th>PO NO</th>
                                    <th>PO Ex-Fty</th>
                                    <th>PO Qty</th>
                                    <th>Cut Qty</th>
                                    <th>Wash Rcv Qty</th>
                                    <th>Wash Del Qty</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <template v-for="(order,i) in wash_data">
                                    <template v-for="(clr,j) in order.colors">
                                        <tr v-for="(po,k) in clr.po_list" :key="`${i}_${j}_${k}`" class="text-center">
                                            <td v-if="j===0&&k===0" :rowspan="order.row+order.colors.length">
                                                <button type="button" @click="wash_data.splice(i,1)" class="btb btn-sm btn-danger">{{ i+1 }}</button>
                                                
                                            </td>
                                            <td v-if="j===0&&k===0" :rowspan="order.row+order.colors.length">{{ order.order_id }}</td>
                                            <td v-if="j===0&&k===0" :rowspan="order.row+order.colors.length">{{ order.order_code }}</td>
                                            <td v-if="j===0&&k===0" :rowspan="order.row+order.colors.length">{{ order.order_wash_rcv }}</td>
                                            <td v-if="j===0&&k===0" :rowspan="order.row+order.colors.length">{{ order.order_wash_del }}</td>
                                            <td v-if="k===0"  :rowspan="clr.row">{{ clr.clr_id }}</td>
                                            <td v-if="k===0"  :rowspan="clr.row">{{ clr.clr_name }}</td>
                                            <td v-if="k===0"  :rowspan="clr.row">{{ clr.clr_wash_rcv }}</td>
                                            <td v-if="k===0"  :rowspan="clr.row">{{ clr.clr_wash_del }}</td>
                                            <td>{{ k+1 }}</td>
                                            <td>{{ po.po_id }}</td>
                                            <td>{{ po.po_no }}</td>
                                            <td>{{ po.po_ex_fty }}</td>
                                            <td>{{ po.po_qty }}</td>
                                            <td :class="Number(po.wash_receive_qty) > Number(po.cut_qty) || Number(po.wash_delivery_qty) > Number(po.cut_qty) ? 'bg-danger' : ''">{{ po.cut_qty }}</td>
                                            <td class="table-success">
                                                <input type="text" v-model="po.wash_receive_qty" class="form-control text-center bg-white">
                                            </td>
                                            <td  class="table-info">
                                                <input type="text" v-model="po.wash_delivery_qty" class="form-control text-center bg-white">
                                            </td>
                                            <td>
                                                <button type="button" class="btb btn-sm btn-success" @click="saveInfo(po)">Save</button>
                                                
                                            </td>
                                        </tr>
                                        <tr  class="text-center">
                                            <td colspan="9"><b>Total</b></td>
                                            <td><b>{{ clr.po_list.reduce((total,{cut_qty}) => parseFloat(total)+parseFloat(cut_qty||0),0) }}</b></td>
                                            <td><b>{{ clr.po_list.reduce((total,{wash_receive_qty}) => parseFloat(total)+parseFloat(wash_receive_qty||0),0) }}</b></td>
                                            <td><b>{{ clr.po_list.reduce((total,{wash_delivery_qty}) => parseFloat(total)+parseFloat(wash_delivery_qty||0),0) }}</b></td>
                                            <td></td>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { template } from 'lodash';

export default {
    name: "WashProduction",
    data() {
        return {
            loader: true,
            wash_data:[]
        };
    },
    created() {
       this.fetchData();

    },

    methods: {
        async fetchData()
        {
            await axios
            .get("/production/newchallan/wash-production")
            .then((res) => {
                this.wash_data = res.data;
            });
        },
        saveInfo(po)
        {
             axios
            .post("/production/newchallan/wash-production-update",po)
            .then((res) => {
                $.notify(res.data.message,res.data.status);
            });
        }
    },
};
</script>

<style scoped>
.remarks {
    border-radius: 6px !important;
    border: 1px solid #d7dbda !important;
    height: 35px;
    border-color: #d7dbda !important;
}

.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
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
}

.form-control {
    height: 35px !important;
    width: 100% !important;
}

.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}
</style>
