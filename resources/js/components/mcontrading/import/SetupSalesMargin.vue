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
                                    <th>Challan No</th>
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
                                    <td class="text-center">{{ dt.challan_info?.challan_no }}</td>
                                    <td class="text-right">{{ dt.landed_cost }}</td>
                                    <td class="text-right">{{ dt.sales_margin }} @ {{ dt.sales_margin_p }}</td>
                                    <td class="text-right">{{ dt.selling_price }} @ {{ dt.selling_price_p }}</td>
                                    <td class="text-center">
                                        <a @click="getItemInfo(dt.mcon_items?.id, dt.id)" class="btn btn-sm btn-primary">
                                            <i class="fa fa-edit"></i>
                                        </a>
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

        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: landed_cost_details }"
      :style="{ display: landed_cost_details ? 'block' : 'none' }" id="LandedCostDetails" style="z-index: 99999">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Landed Cost Details</h5>
                        <button type="button" class="close" @click="landed_cost_details = false">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="overflow-x: scroll; height: 500px;">
                        <div class="row">
                            <label class="col-lg-6 font-weight-bold">Duty Amount TK</label>
                            <div class="col-lg-6 text-right">{{ itemData?.duty_amount_tk }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-6 font-weight-bold">Freigt Charge</label>
                            <div class="col-lg-6 text-right">{{ itemData?.freight_charge }}</div>
                        </div>
                        <template v-if="itemData?.bill_entry">
                            <div class="row">
                                <label class="col-lg-6 font-weight-bold">Duty Amount</label>
                                <div class="col-lg-6 text-right">{{ itemData.bill_entry.duty_amount }}</div>
                            </div>
                            <div class="row">
                                <label class="col-lg-6 font-weight-bold">Assesment Value</label>
                                <div class="col-lg-6 text-right">{{ itemData.bill_entry.assesment_value }}</div>
                            </div>
                            <div class="row">
                                <label class="col-lg-6 font-weight-bold">Transport Cost</label>
                                <div class="col-lg-6 text-right">{{ itemData.bill_entry.transport_cost }}</div>
                            </div>
                            <div class="row">
                                <label class="col-lg-6 font-weight-bold">Other Charge</label>
                                <div class="col-lg-6 text-right">{{ itemData.bill_entry.others_charge }}</div>
                            </div>
                            <div class="row">
                                <label class="col-lg-6 font-weight-bold">Other Cost</label>
                                <div class="col-lg-6 text-right">{{ itemData.bill_entry.other_cost }}</div>
                            </div>
                            <template v-if="itemData.bill_entry.custom_duty">
                                <div v-for="(dt, i) in itemData.bill_entry.custom_duty" :key="i">
                                    <div v-if="parseInt(dt.item_id) == parseInt(selected_item_id)">
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">Additional Price</label>
                                            <div class="col-lg-6 text-right">{{ dt.additional_price }}</div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">Adjustment</label>
                                            <div class="col-lg-6 text-right">{{ dt.adjustment }}</div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">Ass Unit Price</label>
                                            <div class="col-lg-6 text-right">{{ dt.ass_unit_price }}</div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">Ass Value</label>
                                            <div class="col-lg-6 text-right">{{ dt.ass_value }}</div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">Dec Unit Price</label>
                                            <div class="col-lg-6 text-right">{{ dt.dec_unit_price }}</div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">DF Vat</label>
                                            <div class="col-lg-6 text-right">{{ dt.df_vat }}</div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">Item Value</label>
                                            <div class="col-lg-6 text-right">{{ dt.item_value }}</div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">Total Duty Amount</label>
                                            <div class="col-lg-6 text-right">{{ dt.total_duty_amount }}</div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-6 font-weight-bold">Total Duty Rate</label>
                                            <div class="col-lg-6 text-right">{{ dt.total_duty_rate }}</div>
                                        </div>
                                        <div v-if="dt.chemical_duty">
                                            <div v-for="(dt2, i2) in dt.chemical_duty" :key="i2">
                                                <div class="row">
                                                    <label class="col-lg-6 font-weight-bold">{{ dt2.chemical_duty_info?.name }}</label>
                                                    <div class="col-lg-6 text-right">{{ dt2.amount }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </template>
                        <div class="row">
                            <label class="col-lg-9 font-weight-bold">TT Payment</label>
                            <div class="col-lg-3 text-right font-weight-bold">{{ fields.tt_payment }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-9 font-weight-bold">Total</label>
                            <div class="col-lg-3 text-right font-weight-bold"><hr><u>{{ fields.landed_cost }}</u></div>
                        </div>
                        <div class="row">
                            <label class="col-lg-9 font-weight-bold">Consignment Qty</label>
                            <div class="col-lg-3 text-right font-weight-bold">{{ fields.qty }}</div>
                        </div>
                        <div class="row">
                            <label class="col-lg-9 font-weight-bold">Unit Price</label>
                            <div class="col-lg-3 text-right font-weight-bold">{{ fields.unit_price }}</div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <a @click="landed_cost_details = false" class="btn btn-danger btn-sm btn-block">Close</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: modalDataLoading }"
      :style="{ display: modalDataLoading ? 'block' : 'none' }">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Sales Margin Setup</h5>
                        <button type="button" class="close" @click="modalDataLoading = false">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="overflow-x: scroll;">
                        <div class="row mb-2">
                            <label class="col-lg-6 font-weight-bold">Landed Cost</label>
                            <div class="col-lg-6 text-right">
                                <a class="text-primary" @click="landed_cost_details = true">{{ fields.unit_price }}</a>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-lg-6 font-weight-bold">Sales Margin (%)</label>
                            <div class="col-lg-6">
                                <input type="number" class="form-control text-right" @input="cost_calc(1)" v-model="fields.sales_margin_p">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-lg-6 font-weight-bold">Sales Margin Value</label>
                            <div class="col-lg-6">
                                <input type="number" class="form-control text-right" v-model="fields.sales_margin" disabled>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-lg-6 font-weight-bold">Selling Price (%)</label>
                            <div class="col-lg-6">
                                <input type="number" class="form-control text-right" @input="cost_calc(2)" v-model="fields.selling_price_p">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label class="col-lg-6 font-weight-bold">Selling Price Value</label>
                            <div class="col-lg-6">
                                <input type="number" class="form-control text-right" v-model="fields.selling_price" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 ml-auto text-right">
                                <button type="button" class="btn btn-primary" @click="save" :disabled="btnDisable">
                                    <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                                    <i v-else class="fa fa-save"></i> Submit
                                </button>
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
    name: "MConTradingPriceSetupList",
    data() {
        return {
            btnDisable: false,
            btnLoader: false,
            dataLoading: false,
            modalDataLoading: false,
            landed_cost_details: false,
            rspData: [],
            itemData: {},
            checkPerPage: "",
            showPerPage: [50, 150, 250, 500, 1000, "All"],
            dataUrl: window.location.origin + "/mcontrading/sales-margin-setup-data",
            selected_item_id: '',
            fields: {
                sales_margin: '',
                sales_margin_p: '',
                selling_price: '',
                selling_price_p: '',
                landed_cost: 0,
                unit_price: 0,
                qty: 0,
                challan_id: "",
                item_id: this.selected_item_id,
                tt_payment: 0
            },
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
        save(){
            this.btnDisable = this.btnLoader = true;
            // console.log(this.fields);
            axios.post('/mcontrading/save-landing-cost', {
                data: this.fields
            })
            .then(rsp => {
                console.log(rsp);
                this.btnDisable = this.btnLoader = false;
                this.modalDataLoading = false;
                this.getListData();
                // $.notify(rsp.data.msg, rsp.data.err);
                this.fields = {
                    sales_margin: '',
                    sales_margin_p: '',
                    selling_price: '',
                    selling_price_p: '',
                    landed_cost: 0,
                    unit_price: 0,
                    qty: 0,
                    challan_id: "",
                    item_id: "",
                    tt_payment: 0
                };
            })
            .catch(error => {
                this.btnDisable = this.btnLoader = false;
                $.notify(error, 'error');
                console.error(error);
            });
        },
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
        async getItemInfo(id, challan_id){
            // console.log(id, challan_id);
            this.modalDataLoading = true;
            this.itemData = {};
            this.selected_item_id = id;
            this.fields.challan_id = challan_id;
            this.fields.item_id = id;
            await axios.get('/mcontrading/sales-margin-setup/get-item-info/'+challan_id)
            .then((rsp) => {
                console.log(rsp);
                this.itemData = rsp.data.duties;
                this.fields.landed_cost = (this.itemData?.duty_amount_tk ? parseFloat(this.itemData?.duty_amount_tk) : 0) + (this.itemData?.freight_charge ? parseFloat(this.itemData?.freight_charge) : 0);
                // console.log('1 - '+this.fields.landed_cost);
                if(this.itemData?.bill_entry){
                    const bill_entry_var = this.itemData?.bill_entry;

                    const duty_amount = bill_entry_var.duty_amount;
                    const assesment_value = bill_entry_var.assesment_value;
                    const transport_cost = bill_entry_var.transport_cost;
                    const others_charge = bill_entry_var.others_charge;
                    const other_cost = bill_entry_var.other_cost;

                    this.fields.landed_cost += 
                        (duty_amount ? parseFloat(duty_amount) : 0) + 
                        (assesment_value ? parseFloat(assesment_value) : 0) + 
                        (transport_cost ? parseFloat(transport_cost) : 0) + 
                        (others_charge ? parseFloat(others_charge) : 0) + 
                        (other_cost ? parseFloat(other_cost) : 0);
                        
                    if(this.itemData.bill_entry.custom_duty){
                        this.itemData.bill_entry.custom_duty.forEach(el => {
                            if(parseInt(el.item_id) == parseInt(this.selected_item_id)){
                                // console.log(el.item_id, this.selected_item_id);
                                // console.log(parseInt(el.item_id), parseInt(this.selected_item_id));
                                this.fields.landed_cost += 
                                    (el.additional_price ? parseFloat(el.additional_price) : 0) + 
                                    (el.additional_price ? parseFloat(el.adjustment) : 0) + 
                                    (el.additional_price ? parseFloat(el.ass_unit_price) : 0) + 
                                    (el.additional_price ? parseFloat(el.ass_value) : 0) + 
                                    (el.additional_price ? parseFloat(el.dec_unit_price) : 0) + 
                                    (el.additional_price ? parseFloat(el.df_vat) : 0) + 
                                    (el.additional_price ? parseFloat(el.item_value) : 0) + 
                                    (el.additional_price ? parseFloat(el.total_duty_amount) : 0);
                                // console.log('3 - '+this.fields.landed_cost);
                                if(el.chemical_duty){
                                    el.chemical_duty.forEach(el2 => {
                                        this.fields.landed_cost += el2.amount ? parseFloat(el2.amount) : 0;
                                        // console.log('4 - '+this.fields.landed_cost);
                                    });
                                }
                            }                            
                        });
                    }
                }
                
                let iteminfo = rsp.data.info;
                // console.log(2);
                // console.log(iteminfo);
                if(iteminfo){
                    if(iteminfo.challan_info){

                        this.fields.sales_margin = parseFloat(iteminfo.sales_margin);
                        this.fields.sales_margin_p = parseFloat(iteminfo.sales_margin_p);
                        this.fields.selling_price = parseFloat(iteminfo.selling_price);
                        this.fields.selling_price_p = parseFloat(iteminfo.selling_price_p);
                        
                        console.log(this.fields.sales_margin);
                        console.log(this.fields.sales_margin_p);
                        console.log(this.fields.selling_price);
                        console.log(this.fields.selling_price_p);

                        if(iteminfo.challan_info.import_child){
                            let import_childs = iteminfo.challan_info.import_child;
                            let tt_payments = 0;
                            import_childs.forEach(el4 => {
                                if(el4.cm_pi_master){
                                    if(el4.cm_pi_master.tt_portion){
                                        tt_payments += el4.cm_pi_master.tt_portion.value ? parseFloat(el4.cm_pi_master.tt_portion.value) : 0;
                                    }
                                }
                            });
                            
                            if(iteminfo.challan_info.import_master){
                                let weight = iteminfo.challan_info.import_master.weight;
                                let vpackage = iteminfo.challan_info.import_master.package;
                                console.log(tt_payments, weight);
                                this.fields.tt_payment = tt_payments / (vpackage ? vpackage : weight);
                            }
                            // console.log(this.fields.tt_payment);
                        }
                        if(iteminfo.challan_info.import_master){
                            if(iteminfo.challan_info.import_master.import_child_item_details){
                                let import_child_item_details = iteminfo.challan_info.import_master.import_child_item_details;
                                import_child_item_details.forEach(el3 => {
                                    if(parseInt(el3.mr_cat_item_id) == id){
                                        // console.log(el3.mr_cat_item_id, id);
                                        this.fields.tt_payment = this.fields.tt_payment  * el3.qty;
                                        this.fields.landed_cost = this.fields.tt_payment ? parseFloat(this.fields.tt_payment) + this.fields.landed_cost : this.fields.landed_cost;
                                        this.fields.unit_price = this.fields.landed_cost / el3.qty;
                                        this.fields.qty = el3.qty;
                                    }
                                });
                            }
                        }
                    }
                }
                
                this.fields.landed_cost = parseFloat(this.fields.landed_cost).toFixed(2);
                this.fields.unit_price = this.fields.unit_price && parseFloat(this.fields.unit_price) > 0 ? parseFloat(this.fields.unit_price).toFixed(2) : parseFloat(iteminfo.landed_cost);
                this.fields.tt_payment = parseFloat(this.fields.tt_payment).toFixed(2);
                // console.log('5 - '+this.fields.landed_cost);
            })
            .catch((err) => {
                console.log(err);
            });
        },
        cost_calc(val){
            let unit_price = parseFloat(this.fields.unit_price);
            console.log(unit_price);
            if(val == 1){
                let sales_margin = unit_price + (unit_price * (this.fields.sales_margin_p/100));
                this.fields.sales_margin = parseFloat(sales_margin).toFixed(2);
            }

            if(val == 2){
                let selling_price = unit_price + (unit_price * (this.fields.selling_price_p/100));
                this.fields.selling_price = parseFloat(selling_price).toFixed(2);
            }
        }
    },
    watch: {
        
    }
}
</script>