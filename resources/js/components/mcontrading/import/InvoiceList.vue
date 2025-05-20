<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Invoice List</h3>
                <div class="card-tool">

                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>LC Number</th>
                                    <th>Invoice No</th>
                                    <th>Package</th>
                                    <th>UOM</th>
                                    <th>Value</th>
                                    <th>Supplier</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="7"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td class="text-center">{{ dt.btb_master?.lc_number }}</td>
                                    <td class="text-center">
                                        <a class="text-primary" @click="getInvoiceInfo(dt.id)">
                                            {{ dt.inv_no }}
                                        </a>                                        
                                    </td>
                                    <td class="text-center">{{ dt.package }}</td>
                                    <td class="text-center">{{ dt.uom?.measurement_short_name }}</td>
                                    <td class="text-right">{{ dt.fab_value }}</td>
                                    <td>{{ dt.mcon_supplier?.name }}</td>
                                    <td class="text-center">
                                        <a :href="`/commercial/import/local_chalan/dispatch/${dt.id}?terms=mcon`">Challan Generate</a>
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="7"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: modalDataLoading }"
      :style="{ display: modalDataLoading ? 'block' : 'none' }">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Invoice# {{ import_master_data.inv_no }}</h5>
                        <button type="button" class="close" @click="modalDataLoading = false">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="overflow-x: scroll;">
                        <div class="row">
                            <label class="col-lg-3">Entry ID</label>
                            <div class="col-lg-3 text-right">{{ import_master_data.bill_entry?.entry_no }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-3">Entry Date</label>
                            <div class="col-lg-3 text-right">{{ import_master_data.bill_entry?.entry_date }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-3">Exchange Rate</label>
                            <div class="col-lg-3 text-right">{{ import_master_data.bill_entry?.exchange_rate }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-3">Assesment Value</label>
                            <div class="col-lg-3 text-right">{{ import_master_data.bill_entry?.assesment_value }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-3">Duty Amount</label>
                            <div class="col-lg-3 text-right">{{ import_master_data.bill_entry?.duty_amount }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-3">Other Cost</label>
                            <div class="col-lg-3 text-right">{{ import_master_data.bill_entry?.other_cost }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-3">Other Charges</label>
                            <div class="col-lg-3 text-right">{{ import_master_data.bill_entry?.others_charge }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-3">Transport Cost</label>
                            <div class="col-lg-3 text-right">{{ import_master_data.bill_entry?.transport_cost }}</div>
                        </div>
                        <div class="row" v-if="import_master_data.bill_entry">
                            <label class="col-lg-3 font-weight-bold">Total Amount</label>
                            <div class="col-lg-3 text-right font-weight-bold">{{ parseFloat(import_master_data.bill_entry?.assesment_value) + parseFloat(import_master_data.bill_entry?.duty_amount) + parseFloat(import_master_data.bill_entry?.other_cost) + parseFloat(import_master_data.bill_entry?.others_charge) + parseFloat(import_master_data.bill_entry?.transport_cost) }}</div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="bg-primary text-center">
                                            <td>Item Name</td>
                                            <td>Dec Unit Price</td>
                                            <td>Ass Unit Price</td>
                                            <td>Adjustment</td>
                                            <td>Ass Value</td>
                                            <td>Additional Price</td>
                                            <td>DF VAT</td>
                                            <td>Item Value</td>                                            
                                            <td v-for="(dt, dti) in attrs.duties" :key="dti">
                                                {{ dt.name }}
                                            </td>
                                            <td>Total</td>
                                        </tr>    
                                    </thead>
                                    <tbody>
                                        <tr v-for="(cd, cdi) in import_master_data.bill_entry?.custom_duty" :key="cdi">
                                            <td class="font-weight-bold">{{ cd.mcon_item?.name }}</td>
                                            <td class="text-right">{{ cd.dec_unit_price }}</td>
                                            <td class="text-right">{{ cd.ass_unit_price }}</td>
                                            <td class="text-right">{{ cd.adjustment }}</td>
                                            <td class="text-right">{{ cd.ass_value }}</td>
                                            <td class="text-right">{{ cd.additional_price }}</td>
                                            <td class="text-right">{{ cd.df_vat }}</td>
                                            <td class="text-right">{{ cd.item_value }}</td>
                                            <td class="text-right" v-for="(dt, dti) in attrs.duties" :key="dti">
                                                <span v-for="(cdt, cdti) in cd.chemical_duty" :key="cdti">
                                                    <label v-if="cdt.chemical_duty_info?.id == dt.id">
                                                        {{ cdt.amount }}
                                                    </label>
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                {{ parseFloat(cd.dec_unit_price) + parseFloat(cd.ass_unit_price) + parseFloat(cd.adjustment) + parseFloat(cd.ass_value) + parseFloat(cd.additional_price) + parseFloat(cd.df_vat) + parseFloat(cd.item_value) }}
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
    </div> 
</template> 
 
<script>
export default {
    name: "MConTradingInvoiceList",
    data() {
        return {
            dataLoading: false,
            modalDataLoading: false,
            rspData: [],
            import_master_data: {},
        }
    },
    props: ['attrs'],
    created() { 
        this.rspData = this.attrs.qry;
    },
    computed: {
        
    },
    methods: {
        async getInvoiceInfo(id){
            this.modalDataLoading = true;
            this.import_master_data = {};
            await axios.get('/mcontrading/get-invoice-info/'+id)
            .then((rsp) => {
                console.log(rsp);
                this.import_master_data = rsp.data;
                // this.modalDataLoading = false;
                // this.import_master_data = rsp.data.data;
            })
            .catch((err) => {
                console.log(err);
            });
        },
    },
    watch: {
        
    }
}
</script>