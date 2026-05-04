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
                    <div class="col-md-12 p-0"  style="height: calc(100vh - 100px);overflow: scroll;">
                        <table class="table table-bordered table-sm w-100 itemTable m-0">
                            <thead  class="bg-primary">
                                <tr class="text-center sticky-head">
                                    <th>SL</th>
                                    <th>Prod Unit</th>
                                    <th>Buyer</th>
                                    <th>Style</th>
                                    <th>Order Code</th>
                                    <th>Color</th>
                                    <th>PO NO</th>
                                    <th>Country</th>
                                    <th>PO Ex-Fty</th>
                                    <th>PO Qty</th>
                                    <th>Sewing Qty</th>
                                    <th>Wash Send Qty</th>
                                    <th>Wash Rcvd Qty</th>
                                    <th>Wash WIP</th>
                                    <th>Rhinestone Send Qty</th>
                                    <th>Rhinestone Rcvd Qty</th>
                                    <th>Rhinestone WIP</th>
                                    <th>Action</th>
                                </tr>
                                <tr class="sticky-head2">
                                    <td></td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.prod_unit"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.b_name"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.stl_no"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.order_code"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.clr_name"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.po_no"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.cnt_name"
                                            placeholder="Search...">
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group column-hide-show" role="group">
                                            <a id="per-page-dropdown" type="button"
                                                class="dropdown-toggle bg-white text-primary" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-calendar"></i>
                                            </a>
                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                                                style="padding: 25px;width:250px;">
                                                <div class="dropdown-item p-0">
                                                    <div class="row">
                                                        <div class="col-md-6 pl-0">
                                                            <div class="form-group has-float-label">
                                                                <input type="date" class="form-control form-control-sm"
                                                                    v-model="search.from_date">
                                                                <label for="from" class="text-dark"
                                                                    style="font-weight: bold;">From</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pl-1 pr-0">
                                                            <div class="form-group has-float-label">
                                                                <input type="date" class="form-control form-control-sm"
                                                                    v-model="search.to_date">
                                                                <label for="from" class="text-dark"
                                                                    style="font-weight: bold;">To</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 p-0 text-right">
                                                            <button class="btn btn-sm btn-danger" type="button"
                                                                @click="search.from_date=null;search.to_date=null;">Clear</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td colspan="9" class="text-right">
                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="resetFilter()"><i class="fa fa-undo"></i></button>
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loader">
                                    <tr>
                                        <td class="text-center" colspan="17"><i
                                                class="fa fa-spinner fa-spin fa-2x text-primary"></i></td>
                                    </tr>
                                </template>
                                <template v-else>
                                <template v-if="washItem.length > 0">
                                        <tr v-for="(po,i) in washItem" :key="`${i}`" class="text-center">
                                            <td>{{ i+1 }}</td>
                                            <td>{{ po.prod_unit }}</td>
                                            <td>{{ po.b_name }}</td>
                                            <td>{{ po.stl_no }}</td>
                                            <td>{{ po.order_code }}</td>
                                            <td>{{ po.clr_name }}</td>
                                            <td>{{ po.po_no }}</td>
                                            <td>{{ po.cnt_name }}</td>
                                            <td>{{ po.po_ex_fty }}</td>
                                            <td>{{ po.po_qty }}</td>
                                            <td :class="Number(po.wash_receive_qty) > Number(po.cut_qty) || Number(po.wash_delivery_qty) > Number(po.cut_qty) ? 'bg-danger' : ''">{{ po.cut_qty }}</td>
                                            <td class="table-success">
                                                <input type="text" v-model="po.wash_receive_qty" @input="rowWipCalculate(po,'wash')" class="form-control form-control-sm text-center bg-white">
                                            </td>
                                            <td  class="table-info">
                                                <input type="text" v-model="po.wash_delivery_qty" @input="rowWipCalculate(po,'wash')"  class="form-control form-control-sm text-center bg-white">
                                            </td>
                                            <td :class="Number(po.wash_wip || 0) < 0 ? 'bg-danger' : ''">{{ po.wash_wip }}</td>
                                            <td class="table-warning">
                                                <input type="text" v-model="po.reinstone_receive_qty" @input="rowWipCalculate(po,'stone')"  class="form-control form-control-sm text-center bg-white">
                                            </td>
                                            <td  class="table-info">
                                                <input type="text" v-model="po.reinstone_delivery_qty" @input="rowWipCalculate(po,'stone')" class="form-control form-control-sm text-center bg-white">
                                            </td>
                                            <td :class="Number(po.stone_wip || 0) < 0 ? 'bg-danger' : ''">{{ po.stone_wip }}</td>
                                            <td>
                                                <button type="button" class="btb btn-sm btn-success" @click="saveInfo(po,i)" :disabled="btnLoader  && po_index === i"><i 
                                                :class="btnLoader && po_index === i ? 'fa fa-spinner fa-spin' : 'fa fa-save'"></i> Save</button>
                                            </td>
                                        </tr>
                                        <tr  class="text-center sticky-footer">
                                            <td colspan="9"><b>Total</b></td>
                                            <td><b>{{ totalCutQty }}</b></td>
                                            <td><b>{{ totalWashSendQty }}</b></td>
                                            <td><b>{{ totalWashRcvQty }}</b></td>
                                            <td><b :class="Number(totalWashWIP) < 0 ? 'text-danger' : ''">{{ totalWashWIP }}</b></td>
                                            <td><b>{{ totalStoneSendQty }}</b></td>
                                            <td><b>{{ totalStoneRcvQty }}</b></td>
                                            <td><b :class="Number(totalStoneWIP) < 0 ? 'text-danger' : ''">{{ totalStoneWIP }}</b></td>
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
export default {
    name: "WashProduction",
    data() {
        return {
            loader: true,
            btnLoader: false,
            po_index:null,
            wash_data:[],
            search:{
                prod_unit:null,
                order_code:null,
                from_date:null,
                to_date:null,
                stl_no:null,
                b_name:null,
                clr_name:null,
                po_no:null,
                cnt_name:null
            },
        };
    },
    created() {
       this.fetchData();

    },
    computed:{
        washItem()
        {
            let list = Object.values(this.wash_data);
            if(list.length === 0) return [];
            list = list.filter(item => {
                return Object.entries(this.search).every(([key, conditionValue]) => {
                    if (['from_date', 'to_date'].includes(key)) return true;

                    if (typeof conditionValue !== "string") {
                        conditionValue = conditionValue ? conditionValue.toString() : "";
                    }
                    if (!conditionValue.trim()) return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });
            if (this.search.from_date || this.search.to_date) {
                const start = this.search.from_date ? new Date(this.search.from_date) : null;
                const end = this.search.to_date ? new Date(this.search.to_date) : null;

                list = list.filter(item => {
                    const dates = (item.po_ex_fty || '').split(',').map(d => new Date(d.trim()));
                    return dates.some(date => (!start || date >= start) && (!end || date <= end));
                });
            }
            return list;
        },
        totalCutQty()
        {
            return this.washItem.length ? this.washItem.reduce((total,{cut_qty}) => parseFloat(total)+parseFloat(cut_qty||0),0) : 0;
        },
        totalWashSendQty()
        {
            return this.washItem.length ? this.washItem.reduce((total,{wash_receive_qty}) => parseFloat(total)+parseFloat(wash_receive_qty||0),0) : 0;
        },
        totalWashRcvQty()
        {
            return this.washItem.length ? this.washItem.reduce((total,{wash_delivery_qty}) => parseFloat(total)+parseFloat(wash_delivery_qty||0),0) : 0;
        },
        totalWashWIP()
        {
            return this.totalWashSendQty - this.totalWashRcvQty;
        },
        totalStoneSendQty()
        {
            return this.washItem.length ? this.washItem.reduce((total,{reinstone_receive_qty}) => parseFloat(total)+parseFloat(reinstone_receive_qty||0),0) : 0;
        },
        totalStoneRcvQty()
        {
            return this.washItem.length ? this.washItem.reduce((total,{reinstone_delivery_qty}) => parseFloat(total)+parseFloat(reinstone_delivery_qty||0),0) : 0;
        },
        totalStoneWIP()
        {
            return this.totalStoneSendQty - this.totalStoneRcvQty;
        }
    },
    methods: {
        rowWipCalculate(po,type)
        {
            if(type === 'wash')
            {
                po.wash_wip = parseInt(po.wash_receive_qty||0) - parseInt(po.wash_delivery_qty||0);

                console.log(po.wash_wip);
                
            }else{
                po.stone_wip = parseInt(po.reinstone_receive_qty||0) - parseInt(po.reinstone_delivery_qty||0);
            }
        },
        resetFilter()
        {
            this.search = {
                order_code:null,
                from_date:null,
                to_date:null,
                stl_no:null,
                b_name:null,
                clr_name:null,
                po_no:null,
                cnt_name:null
            };
        },
        async fetchData()
        {
            await axios
            .get("/production/newchallan/wash-production")
            .then((res) => {
                this.wash_data = res.data;
                this.loader = false;
            });
        },
        saveInfo(po,index)
        {

            if(this.btnLoader) return;
            if(Number(po.wash_receive_qty) > Number(po.cut_qty))
            {
                $.notify("Wash send qty must be less than or equal sewing qty","error");
                return;
            }
            
            if(Number(po.wash_delivery_qty) > Number(po.cut_qty))
            {
                $.notify("Wash receive qty must be less than or equal sewing qty","error");
                return;
            }

            if(Number(po.wash_delivery_qty) > Number(po.wash_receive_qty))
            {
                $.notify("Wash receive qty must be less than or equal send qty","error");
                return;
            }

            if(Number(po.reinstone_receive_qty) > Number(po.wash_delivery_qty))
            {
                $.notify("Reenstone send qty must be less than or equal wash receive qty","error");
                return;
            }
            if(Number(po.reinstone_delivery_qty) > Number(po.reinstone_receive_qty))
            {
                $.notify("Reenstone receive qty must be less than or equal send qty","error");
                return;
            }

            this.po_index = index;
            this.btnLoader = true;

             axios
            .post("/production/newchallan/wash-production-update",po)
            .then((res) => {
                $.notify(res.data.message,res.data.status);
                this.btnLoader = false;
                this.po_index = null;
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
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 9999;
    background: #0baabc;
    
}
.sticky-head2{
    position: sticky;
    top: 30px;
    background: white;
    z-index: 9999;
    box-shadow: 0px 1px 10px 0px rgba(0, 0, 0, 0.2);
}
.form-control-sm {
    height: 25px !important;
    line-height: 25px !important;
    min-width: 65px !important;
    border-radius: 4px !important;
}
.sticky-head2 .form-control-sm{
    min-width: 65px !important;
}
.itemTable th{font-size: 11px !important;white-space: nowrap;vertical-align: middle;}
.itemTable tbody td{
    white-space: nowrap;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 11px !important;
    padding: 2px !important;
    vertical-align: middle;
}
.itemTable tbody td:nth-child(6) {
  white-space: nowrap;
  max-width: none;
  overflow: visible;
  text-overflow: unset;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 9999;
    background: white;
}
</style>
