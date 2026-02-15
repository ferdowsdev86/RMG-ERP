<template>
    <div class="panel">
        <div class="card border-dashed"  v-if="pageLoader">
            <div class="row">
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
        </div>
        <div class="card border-dashed p-3" v-else>
            
            <div class="card-header bg-white border-bottom-dashed">
                <div class="row">
                    <div class="offset-2 col-md-8 pb-0" style="min-height: 60px;">
                        <div class="form-group has-float-label has-required select-search-group mb-0 booking_no">
                            <v-select ref="bookingSelect" class="auto-width-select" multiple taggable v-model="booking_list" placeholder="Enter Booking No..." @paste.native="handlePaste" />
                            <label for="booking-no font-weight-bold"> <b class="text-dark">Booking No</b> </label>
                        </div>
                    </div>
                    <div class="col-sm-2 pb-0">
                        <button type="button" :disabled="searchBtnLoader" class="btn btn-outline-success btn-md" @click="bookingSearch()"><i :class="searchBtnLoader ? 'fa fa-spinner fa-spin' : 'fa fa-search'"></i> Search</button>
                    </div>
                    <div class="col-md-12" v-if="error_msg.length">
                        <ol class="pl-4">
                            <li v-for="(msg,i) in error_msg" class="text-danger font-weight-bold"> {{ msg }}</li>
                        </ol>
                    </div>
                </div>
                
            </div>
            
            <div class="card-body px-0" style="min-height: 500px;">
                
                <template v-if="fields.items.length">
                    <div class="row booking-info">
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class="form-control" id="pi-no"
                                    @keydown.space.prevent
                                    placeholder="Enter PI Number..." v-model.trim="fields.pi_no" required
                                    autocomplete="off"/>
                                <label for="pi-no">PI No.</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                                    v-model="fields.pi_date" required/>
                                <label for="piDate">PI Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.pi_category" :options="pi_categories"
                                        placeholder="Choose PI Category..." id="pi-category"></v-select>
                                <label for="pi-category">PI Category </label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.ship_mode" :options="Object.values(shipping_modes)"
                                        label="name"
                                        :reduce="shipping_mode_name=>shipping_mode_name.id"
                                        placeholder="Select Please..." id="ship-mode">
                                </v-select>
                                <label for="ship-mode">Ship Mode</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div  class="form-group has-float-label has-required">
                                <v-select id="sales_contract" class="select-data" v-model="fields.contract_id" :options="Object.values(sales_contracts)" label="lc_contract_no" :reduce="contract => contract.id" placeholder="Select Please..."></v-select>
                                <label for="sales_contract">Sales Contract</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.unit_id" :disabled="true" :options="Object.values(units)" label="name" :reduce="hr_unit_short_name=>hr_unit_short_name.id" placeholder="Choose Unit..." id="unit">
                                </v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2 col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.mr_buyer_b_id" :disabled="true" :options="Object.values(buyers)" label="name" :reduce="b_name=>b_name.id" placeholder="Choose Buyer..." id="buyer">
                                </v-select>
                                <label for="buyer">Buyer</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2 col-sm-12' >
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.mr_supplier_sup_id" :disabled="true" :options="Object.values(suppliers)" label="name" :reduce="sup_name=>sup_name.id" 
                                    placeholder="Choose Supplier..." id="supplier">
                                </v-select>
                                <label for="supplier">Supplier</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-12">
                            <div class="form-group has-float-label mb-0">
                                <input type="date" class="form-control" id="last_shipment_date" placeholder="Last Shipment Date" v-model="fields.last_shipment_date"/>
                                <label for="last_shipment_date">Last Shipment Date</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-12">
                            <div class="form-group has-float-label has-required">
                                <div  class="form-group has-float-label has-required">
                                    <v-select id="tt_type" class="select-data" v-model="fields.tt_foc_type" :options="pi_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Type..."></v-select>
                                    <label for="tt_type">PI Type</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-12">
                            <div class="form-group has-float-label">
                                <v-select id="payment_type" class="select-data" v-model="fields.tt_payment_type" :options="pi_payment_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Payment Type..."></v-select>
                                <label for="payment_type">PI Payment Type</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.notify_unit_id" :options="Object.values(units)" label="name" :reduce="hr_unit_short_name=>hr_unit_short_name.id" placeholder="Choose Unit..." id="unit">
                                </v-select>
                                <label for="unit">Notify Unit </label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="number" :value="total_pi_qty" min="1" readonly class="form-control text-center font-weight-bold" />
                                <label for="buyer">Total PI Qty</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.currency_id" :options="Object.values(currencies)" label="name" :reduce="crn => Number(crn.id)" placeholder="Choose Currency..." id="currency">
                                </v-select>
                                <label for="currency">Currency</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="number" :value="total_pi_value" min="1" readonly class="form-control text-right font-weight-bold" />
                                <label for="buyer">Total PI Value</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label mb-0">
                                <input type="number" v-model="fields.freight_charge" class="form-control text-right font-weight-bold" />
                                <label for="freight_charge">Freight Charge</label>
                            </div>
                        </div>
                        <div class='col-lg-4 col-md-4  col-sm-12 text-right d-flex justify-content-between'>
                            <div class="form-group d-flex justify-content-center align-items-center text-md-right">
                                <button type="button" class="btn btn-outline-primary btn-sm" @click="showUploadModal = true" title="Upload File">
                                    <i class="fa fa-cloud-upload"></i>
                                </button>
                                <span class="ml-2"> {{ files.length }} file(s) uploaded</span>
                            </div>
                            <div class="form-group has-float-label has-required mb-0">
                                <button type="button" :disabled="btnLoader" class="btn btn-outline-primary btn-md" @click="save()">
                                    <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i> Save
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 p-0" v-for="(item,i) in fields.items" :key="item.bom_id">
                        <Thread v-if="threadItemIds.includes(Number(item.mr_cat_item_id))" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <Zipper v-else-if="zipperItemIds.includes(Number(item.mr_cat_item_id))" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <CustomItem v-else-if="item.group_key === 'custom'" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <SingleLayerItem v-else-if="Number(item.layers) === 1" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <MultiLayerItem v-else-if="Number(item.layers) === 2" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                    </div>
                </template>
            </div>
        </div>

        <FileUploadModal  v-if="showUploadModal" v-model="files" @close="showUploadModal = false" />
    </div>
</template>
<script>
import Thread from './Thread';
import Zipper from './Zipper';
import CustomItem from './CustomItem';
import MultiLayerItem from './MultiLayerItem';
import SingleLayerItem from './SingleLayerItem';
import FileUploadModal from "./FileUploadModal.vue";
import moment from 'moment';
export default {
    name:"CreateNewPI",
    components:{
       Thread,Zipper,CustomItem,FileUploadModal,
        MultiLayerItem, SingleLayerItem
    },
    props:['booking_no'],
    data() {
        return {
            pageLoader:false,
            btnLoader:false,
            searchBtnLoader:false,
            units:[],
            buyers:[],
            suppliers:[],
            uoms:[],
            currencies:[],
            articles:[],
            texes:[],
            brands:[],
            shades:[],
            tape_colors:[],
            article_measurements:[],
            shipping_modes:[],
            zipper_booked_data:[],
            all_stock_data:[],
            booking_ids:[],
            booking_list:[],
            error_msg:[],
            tags: [],
            fields:{
                unit_id:null,
                notify_unit_id:null,
                mr_buyer_b_id:null,
                mr_supplier_sup_id:null,
                contract_id:null,
                sc_amend_id:null,
                pi_no: '',
                ship_mode: '2',
                pi_date: '',
                pi_category: 'Foreign',
                hs_code:'',
                items:[],
                total_pi_qty:null,
                total_pi_value:null,
                last_shipment_date:null,
                tt_foc_type:null,
                tt_payment_type:null,
                currency_id:null,
                freight_charge:null
            },
            pi_categories: ['Foreign', 'Local'],
            pi_types:[{name:'Regular',value:0},{name:'TT',value:1},{name:'RTGS',value:3}],
            pi_payment_types:[{name:'No',value:0},{name:'Yes',value:1}],
            threadItemIds:[38,167,632],
            zipperItemIds:[26,189,586,636],
            showUploadModal: false,
            files: [],
            sales_contracts: [],
            activeItem: null,
            currentDate:null,
            url:'/merch/new-pi'
        }
    },
    watch:{
        "fields.contract_id"(newVal) {
            this.fields.sc_amend_id = this.sales_contracts[newVal]?.sc_amend_id;
        }
    },
    computed:{
        total_pi_qty()
        {
            this.fields.total_pi_qty = this.fields.items.reduce((total,{pi_qty}) => parseFloat(total) + parseFloat(pi_qty||0),0);
            return this.fields.total_pi_qty;
        },
        total_pi_value()
        {
            this.fields.total_pi_value = parseFloat(this.fields.items.reduce((total,{pi_value}) => parseFloat(total) + parseFloat(pi_value||0),0)).toFixed(2);
            return this.fields.total_pi_value;
        }
    },
    created() {
        this.loadAttributes();
        this.currentDate = moment().format('YYYY-MM-DD');
        if(this.booking_no)
        {
            this.booking_list.push(this.booking_no);
            this.bookingSearch();
        }
    },
    methods: {
    handlePaste(e) {
            e.preventDefault();

            const pastedText = (e.clipboardData || window.clipboardData).getData('text');

            const values = pastedText
                .split(/\r?\n|\t|,/)   // Excel row/column paste
                .map(v => v.trim())
                .filter(v => v);

            values.forEach(val => {
                if (!this.booking_list.includes(val)) {
                    this.booking_list.push(val);
                }
            });
        },
        async bookingSearch() {
            if(this.booking_list.length === 0)
            {
                $.notify("Booking no is required","error");
                return;
            }
            this.searchBtnLoader = true;
            this.fields.items = [];
             this.error_msg = [];
            await axios.get(`${this.url}/generate-item-pi-data`,{
                params: { mr_booking_id: this.booking_list}
            })
            .then((response) => {
                this.searchBtnLoader = false;
                if(response.data.status === 'error')
                {
                    this.error_msg = response.data.message;
                    return;
                }
                this.fields.items                 = response.data.items;
                this.fields.unit_id               = response.data.unit_id;
                this.fields.notify_unit_id        = response.data.notify_unit_id;
                this.fields.mr_buyer_b_id         = response.data.buyer_id;
                this.fields.mr_supplier_sup_id    = response.data.supplier_id;
                this.fields.currency_id           = response.data.currency_id ? Number(response.data.currency_id) : 1;
                this.sales_contracts              = response.data.sales_contracts;
                this.fields.contract_id           = this.sales_contracts.hasOwnProperty(response.data.default_contract_id) ? response.data.default_contract_id : null;
                this.fields.pi_category           = this.suppliers[this.fields.mr_supplier_sup_id]?.sup_type ?? 'Foreign';
                this.fields.pi_date               = moment().format('YYYY-MM-DD');
            })
            .catch((error) => {
                this.searchBtnLoader = false;
                console.error(error);
            });
        },
        openUpload(item) {
            this.activeItem = item;
            this.activeFiles = item.uploadedFiles || [];
            this.showUploadModal = true;
        },
        closeUpload() {
            if (this.activeItem) {
                this.$set(this.activeItem, "uploadedFiles", this.activeFiles);
            }
            this.showUploadModal = false;
            this.activeItem = null;
        },
        removeItem(i) {
            this.fields.items.splice(i, 1);
        },
        changeSupplier(){
            let supplierId = this.fields.mr_supplier_sup_id[0];
            this.fields.booking_supplier_id = supplierId;
        },
        removeItem(index) {
            const item = this.fields.items[index];
            if (!item) return;
            if (confirm(`Are you sure you want to delete "${item.item || 'this item'}" of order no ${item.order_code || '-'}?`)) {
                this.fields.items.splice(index, 1);
            }
        },
        async loadAttributes() {
            this.pageLoader = true;
            axios.get(`${this.url}/attributes`)
            .then((response) => {
                this.pageLoader = false;
                this.units = response.data.units ?? [];
                this.buyers = response.data.buyers ?? [];
                this.suppliers = response.data.suppliers ?? [];
                this.uoms = response.data.uoms ?? [];
                this.currencies = response.data.currencies ?? [];
                this.shipping_modes = response.data.shipping_modes ?? [];
                this.fields.currency_id = 1;//1=USD
            })
            .catch((error) => {
                this.pageLoader = false;
                console.error(error);
            });
        },

        async save()
        {
            if(this.btnLoader) return;
            
            // if(!this.fields.notify_unit_id){
            //     $.notify("Notify unit is required","error");
            //     return;
            // }
            // if(!this.fields.delivery_date){
            //     $.notify("Shipment date is required","error");
            //     return;
            // }
            // if(!this.fields.currency_id){
            //     $.notify("Currency is required","error");
            //     return;
            // }
            // if(Number(this.fields.total_booking_qty) < 0){
            //     $.notify("Total booking qty is required","error");
            //     return;
            // }
            // if(Number(this.fields.total_booking_value) < 0){
            //     $.notify("Total booking value is required","error");
            //     return;
            // }
            
            const contentType = {
                headers: {
                'Content-Type': 'multipart/form-data'
                }
            };
            const formData = new FormData();
            
            formData.append('data', JSON.stringify(this.fields));

            if (Array.isArray(this.files) && this.files.length) {
                this.files.forEach((fileObj, i) => {
                    if (fileObj?.file instanceof File) {
                        formData.append(`files[${i}]`, fileObj.file);
                    }
                });
            }
            formData.append('random_code',this.generateRandomCode());
            let error = 0;
            // this.fields.items.forEach((item, i) => {
            //     if(!item.uom)
            //     {
            //         $.notify(`Please select booking UOM for item ${item.item || ''} of order no ${item.order_code || '-'}`,"error");
            //         error++;
            //     }
            //     if(['fabric','pocketing','interlining'].includes(item.ref_item) && !item.mr_article_id)
            //     {
            //         $.notify(`Please select article for item ${item.item || ''} of order no ${item.order_code || '-'}`,"error");
            //         error++;
            //     }
            //     if(!item.total_booking_qty || Number(item.total_booking_qty) <= 0)
            //     {
            //         $.notify(`Total booking qty is required for item ${item.item || ''} of order no ${item.order_code || '-'}`,"error");
            //         error++;
            //     }
            //     if(!item.total_booking_value || Number(item.total_booking_value) <= 0)
            //     {
            //         $.notify(`Total booking value is required for item ${item.item || ''} of order no ${item.order_code || '-'}`,"error");
            //         error++;
            //     }
            //     if (parseFloat(item.total_booking_consumption) > parseFloat(item.unit_consumption)) {
            //         $.notify("Booking unit consumption must less than or equal to order unit consumption!","error");
            //         error++;
            //     } 
            //     if (parseFloat(item.total_garments_qty) > parseFloat(item.garments_qty)) {
            //         $.notify("Booking garments quantity must less than or equal to order garments quantity!","error");
            //         error++;
            //     } 
            //     if (parseFloat(item.total_booking_value) > parseFloat(item.remaining_value)) {
            //         $.notify("Booking value must less than or equal to remaining value!","error");
            //         error++;
            //     }
            //     if(this.zipperItemIds.includes(Number(item.mr_cat_item_id)))
            //     {
            //         item.booking_data.forEach(bk_item => {
            //             if(!bk_item.tape_id)
            //             {
            //                 $.notify(`Order No. ${item.order_code} color ${bk_item.color_text} tape color is required!`,"error");
            //                 error++;
            //             }
            //         });
            //     }
            //     if(this.threadItemIds.includes(Number(item.mr_cat_item_id)))
            //     {
            //         item.booking_data.forEach(color => {
            //             if(color.checked)
            //             {
            //                color.shades.forEach(shade => {
            //                     if(!shade.shade_id)
            //                     {
            //                         $.notify(`Order No. ${item.order_code} color ${bk_item.color_text} shade is required!`,"error");
            //                         error++;
            //                     }
            //                     shade.texes.forEach(tex => {
            //                         if(!tex.brand)
            //                         {
            //                             $.notify(`Order No. ${item.order_code} color ${bk_item.color_text} brand is required!`,"error");
            //                             error++;
            //                         }
            //                         if(!tex.tex_id)
            //                         {
            //                             $.notify(`Order No. ${item.order_code} color ${bk_item.color_text} tex is required!`,"error");
            //                             error++;
            //                         }
            //                         if(parseFloat(tex.unit_consumption) <= 0)
            //                         {
            //                             $.notify(`Order No. ${item.order_code} color ${bk_item.color_text} unit consumption is required!`,"error");
            //                             error++;
            //                         }
            //                         if(parseFloat(tex.booking_qty) <= 0)
            //                         {
            //                             $.notify(`Order No. ${item.order_code} color ${bk_item.color_text} booking quantity is required!`,"error");
            //                             error++;
            //                         }
            //                     });
            //                 });
            //             }
            //         });
            //     }
            //     (item.uploadedFiles || [])
            //         .filter(f => f.file instanceof File)
            //         .forEach((f, j) => {
            //             formData.append(`files[${i}][${j}]`, f.file);
            //     });
            // });
            if(Number(error) > 0){
                return;
            }
            this.btnLoader = true;
            axios.post('/merch/new-pi',formData,contentType)
                .then(res => {
                    this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        window.location.href = res.data.url;
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
        },
        generateRandomCode() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let randomPart = '';
            for (let i = 0; i < 15; i++) {
                randomPart += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            const now = new Date();
            const dateTimePart = now.getFullYear().toString()
                + String(now.getMonth() + 1).padStart(2, '0')
                + String(now.getDate()).padStart(2, '0')
                + String(now.getHours()).padStart(2, '0')
                + String(now.getMinutes()).padStart(2, '0')
                + String(now.getSeconds()).padStart(2, '0');

            return `${randomPart}-${dateTimePart}`;
        },
    },

}
</script>
<style scoped>
.border-dashed {
    border: 1px dashed #d8d8d8 !important;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #d8d8d8 !important;
}

.border-top-dashed{
  border-top: 1px dashed #d8d8d8 !important;
}

.form-control-sm {
    height: 30px !important;
    line-height: 30px !important;
}
.btn-outline-black {
    color: #212529 !important;
    background-color: #fff !important;
    border-color: #212529 !important;
}
.btn-outline-black:hover {
    color: #fff !important;
    background-color: #212529 !important;
    border-color: #212529 !important;
}

.booking-info{
    margin: 0 0 10px 0 !important;
}

::v-deep(.booking_no .vs__selected){
    background-color: #089bab !important;
    border: 1px solid #089bab !important;
    color: #fff !important;
}
::v-deep(.booking_no .vs__deselect){
    fill: #fff !important;
}
::v-deep .vs__selected {
    max-width: 130px !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}

/* dropdown toggle container */
::v-deep .vs__dropdown-toggle {
    overflow: hidden;
}

.auto-width-select .vs__selected-options {
    flex-wrap: wrap;
}

</style>