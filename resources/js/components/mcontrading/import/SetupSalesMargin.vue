<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Sales Margin Setup</h3>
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
                                    <th>Item Name</th>
                                    <th>Landed Cost</th>
                                    <th>Sales Margin</th>
                                    <th>Selling Price</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="dataLoading">
                                    <th colspan="6" class="text-center text-warning"><i class="fa fa-spin fa-spinner"></i> Loading...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.mcon_items?.name }}</td>
                                    <td>{{ dt.landed_cost }}</td>
                                    <td>{{ dt.sales_margin }} @ {{ dt.sales_margin_p }}</td>
                                    <td>{{ dt.selling_price }} @ {{ dt.selling_price_p }}</td>
                                    <td class="text-center">
                                        <a @click="getItemInfo(dt.id)" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                        <!-- <a :href="`/commercial/import/local_chalan/dispatch/${dt.id}?terms=mcon`">Challan Generate</a> -->
                                    </td>
                                </tr>
                                <tr v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="6" class="text-center text-danger"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: modalDataLoading }"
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
        </div> -->
    </div> 
</template> 
 
<script>
export default {
    name: "MConTradingPriceSetupList",
    data() {
        return {
            dataLoading: false,
            modalDataLoading: false,
            rspData: [],
            itemData: {},
            checkPerPage: "",
            showPerPage: [50, 150, 250, 500, 1000, "All"],
            dataUrl: window.location.origin + "/mcontrading/sales-margin-setup-data",
            options: {
                loader: false,
                meta: {},
                links: {},
                request: {
                    per_page: 50,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                    get_data: 1
                },
                filter: {
                    sup_name:'',
                    file_no:'',
                    bank_name:'',
                    unit_id:'',
                    from_date:'',
                    to_date:'',
                    tt_no:'',
                    pi_no: ''
                },
            }
        }
    },
    props: [],
    created() { 
        
    },
    mounted() {
        this.getListData();
    },
    computed: {
        
    },
    methods: {
        async getListData(url) {
            this.rspData = [];
            this.options.meta = {};
            this.options.links = {};
            this.dataLoading = true;
            await axios.get(url ?? this.dataUrl, { 
                params: Object.assign(this.options.request, this.options.filter) 
            }).then((rsp) => {
                // console.log(rsp);
                this.rspData = rsp.data;
                console.log(this.rspData);
                // this.options.links = rsp.data.links;
                // this.options.meta = rsp.data.meta;
                this.dataLoading = false;
            }).catch((err) => {
                console.log(err);
            });
        },
        async getItemInfo(id){
            this.modalDataLoading = true;
            this.itemData = {};
            await axios.get('/mcontrading/sales-margin-setup/get-item-info/'+id)
            .then((rsp) => {
                console.log(rsp);
                this.itemData = rsp.data;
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