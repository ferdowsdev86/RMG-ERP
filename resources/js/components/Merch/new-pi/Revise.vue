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
            
            <div class="card-header bg-white border-bottom-dashed" v-if="error_msg.length">
                <ol class="pl-4">
                    <li v-for="(msg,i) in error_msg" class="text-danger font-weight-bold"> {{ msg }}</li>
                </ol>
            </div>
            
            <div class="card-body px-0" style="min-height: 500px;">
                <div class="row booking-info">
                    <div class="col-xs-12 col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <input type="text" class="form-control" id="pi-no"
                                @keydown.space.prevent :disabled="true"
                                placeholder="Enter PI Number..." v-model.trim="fields.pi_no" required
                                autocomplete="off"/>
                            <label for="pi-no">PI No.</label>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <input type="date" class="form-control" id="piDate" placeholder="PI Date" :disabled="true"
                                v-model="fields.pi_date" required/>
                            <label for="piDate">PI Date</label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.pi_category" :options="pi_categories" :disabled="true"
                                    placeholder="Choose PI Category..." id="pi-category"></v-select>
                            <label for="pi-category">PI Category </label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.ship_mode" :options="Object.values(shipping_modes)"
                                    label="name" :disabled="true"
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
                            <v-select v-model="fields.unit_id" :disabled="true" readonly :options="Object.values(units)" label="name" :reduce="hr_unit_short_name=>hr_unit_short_name.id" placeholder="Choose Unit..." id="unit">
                            </v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class='col-lg-2 col-md-2 col-sm-12'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.mr_buyer_b_id" :disabled="true" readonly :options="Object.values(buyers)" label="name" :reduce="b_name=>b_name.id" placeholder="Choose Buyer..." id="buyer">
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
                                <v-select id="tt_type" class="select-data" v-model="fields.tt_foc_type" :disabled="true" :options="pi_types" label="name" :reduce="(type) => Number(type.value)" placeholder="Choose PI Type..."></v-select>
                                <label for="tt_type">PI Type</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-12">
                        <div class="form-group has-float-label">
                            <v-select id="payment_type" class="select-data" v-model="fields.tt_payment_type" :disabled="true" :options="pi_payment_types" label="name" :reduce="(type) => Number(type.value)" placeholder="Choose PI Payment Type..."></v-select>
                            <label for="payment_type">PI Payment Type</label>
                        </div>
                    </div>
                    <div class='col-lg-2 col-md-2  col-sm-12'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.notify_unit_id" :options="Object.values(units)" :disabled="true" label="name" :reduce="hr_unit_short_name=>hr_unit_short_name.id" placeholder="Choose Unit..." id="unit">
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
                            <v-select v-model="fields.currency_id" :disabled="true" :options="Object.values(currencies)" label="name" :reduce="crn => Number(crn.id)" placeholder="Choose Currency..." id="currency">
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
                            <button type="button" class="btn btn-outline-success btn-md mr-3" @click="itemModal = true">
                                <i class="fa fa-plus-square"></i> New Item
                            </button>
                            <button type="button" :disabled="btnLoader" class="btn btn-outline-primary btn-md" @click="save()">
                                <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i> Save
                            </button>
                        </div>
                    </div>
                </div>
                <template v-if="fields.items.length">
                    <div class="col-md-12 p-0" v-for="(item,i) in fields.items" :key="item.bom_id">
                        <template v-if="item.hasOwnProperty('cm_pi_details_id')">
                            <Thread v-if="threadItemIds.includes(Number(item.mr_cat_item_id))" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                            <Zipper v-else-if="zipperItemIds.includes(Number(item.mr_cat_item_id))" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                            <CustomItem v-else-if="item.group_key === 'custom'" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                            <SingleLayerItem v-else-if="Number(item.layers) === 1" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                            <MultiLayerItem v-else-if="Number(item.layers) === 2" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        </template>
                        <template v-else>
                            <ThreadBooking v-if="threadItemIds.includes(Number(item.mr_cat_item_id))" @open-upload="openUpload(item)" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                            <ZipperBooking v-else-if="zipperItemIds.includes(Number(item.mr_cat_item_id))" @open-upload="openUpload(item)" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                            <CustomItemBooking v-else-if="item.group_key === 'custom'" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                            <SingleLayerItemBooking v-else-if="Number(item.layers) === 1" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                            <MultiLayerItemBooking v-else-if="Number(item.layers) === 2" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        </template>
                        
                    </div>
                </template>
            </div>
        </div>
        <PiItemModal v-if="itemModal" @hideModal="itemModal = false" />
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
import PiItemModal from "./PiItemModal.vue";
import ThreadBooking from "../new-booking/Thread.vue";
import ZipperBooking from "../new-booking/Zipper.vue";
import CustomItemBooking from "../new-booking/CustomItem.vue";
import MultiLayerItemBooking from "../new-booking/MultiLayerItem.vue";
import SingleLayerItemBooking from "../new-booking/SingleLayerItem.vue";

import moment from 'moment';
export default {
    name:"ReviseNewPI",
    components:{
       Thread,Zipper,CustomItem,FileUploadModal, MultiLayerItem, SingleLayerItem, PiItemModal,
       ThreadBooking,ZipperBooking,CustomItemBooking,MultiLayerItemBooking,SingleLayerItemBooking
    },
    props: {
        pi_master: {
            type: Object,
            default: () => ({}),
        },
    },
    data() {
        return {
            pageLoader:false,
            btnLoader:false,
            itemModal:false,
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
                items:[],
                total_pi_qty:null,
                total_pi_value:null,
                ref_pi_id:null,
                ref_pi_value:null,
                last_shipment_date:null,
                tt_foc_type:null,
                tt_payment_type:null,
                currency_id:null,
                freight_charge:null,
                zipper_library_type:2,
                thread_library_type:1,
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
            url:'/merch/new-pi',
            colors:[]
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
            const total_pi_qty = this.fields.items.reduce((total,{pi_qty}) => parseFloat(total) + parseFloat(pi_qty||0),0);
            const total_booking_qty = this.fields.items.filter(item => !item.hasOwnProperty('cm_pi_details_id')).reduce((total,{total_booking_qty}) => parseFloat(total) + parseFloat(total_booking_qty||0),0);
            this.fields.total_pi_qty = Number(total_pi_qty) + Number(total_booking_qty);
            return this.fields.total_pi_qty;
        },
        total_pi_value()
        {
            const total_pi_value = parseFloat(this.fields.items.reduce((total,{pi_value}) => parseFloat(total) + parseFloat(pi_value||0),0)).toFixed(2);
            const total_booking_value = this.fields.items.filter(item => !item.hasOwnProperty('cm_pi_details_id')).reduce((total,{total_booking_value}) => parseFloat(total) + parseFloat(total_booking_value||0),0);
            this.fields.total_pi_value = (Number(total_pi_value) + Number(total_booking_value)).toFixed(2);
            return this.fields.total_pi_value;
        }
    },
    created() {
        this.setDefaultData();
        this.loadAttributes();
        this.colorList();
        this.currentDate = moment().format('YYYY-MM-DD');

    },
    methods: {
        colorList(){
            axios.get(`/merch/new-booking/color-list`)
            .then((response) => {
                this.colors = response.data ?? [];
            })
            .catch((error) => {
                console.error(error);
            });
        },
        setDefaultData(){
            this.fields.ref_pi_id             = this.pi_master.id;
            this.fields.unit_id               = this.pi_master.unit_id;
            this.fields.notify_unit_id        = this.pi_master.notify_unit_id;
            this.fields.mr_buyer_b_id         = this.pi_master.mr_buyer_b_id;
            this.fields.mr_supplier_sup_id    = this.pi_master.mr_supplier_sup_id;
            this.fields.contract_id           = this.pi_master.contract_id;
            this.fields.sc_amend_id           = this.pi_master.sc_amend_id;
            this.fields.pi_no                 = this.pi_master.pi_no+'-REVISE';
            this.fields.ship_mode             = this.pi_master.ship_mode;
            this.fields.pi_date               = this.pi_master.pi_date;
            this.fields.pi_category           = this.pi_master.pi_category;
            this.fields.total_pi_qty          = this.pi_master.total_pi_qty;
            this.fields.total_pi_value        = this.pi_master.total_pi_value;
            this.fields.ref_pi_value          = this.pi_master.total_pi_value;
            this.fields.last_shipment_date    = this.pi_master.last_shipment_date;
            this.fields.zipper_library_type   = this.pi_master.zipper_library_type;
            this.fields.thread_library_type   = this.pi_master.thread_library_type;
            this.fields.tt_foc_type           = parseInt(this.pi_master.tt_foc_type);
            this.fields.tt_payment_type       = parseInt(this.pi_master.tt_payment_type);
            this.fields.currency_id           = this.pi_master.currency_id;
            this.fields.freight_charge        = this.pi_master.freight_charge;
            this.fetchPiItems();
            this.fetchBuyerItems();
            this.fetchSupplierArticles();
        },
        async fetchPiItems() {
            this.pageLoader = true;
            await axios.get(`${this.url}/items/${this.pi_master.id}`,)
            .then((response) => {
                this.pageLoader = false;
                this.fields.items                 = response.data.items;
                this.sales_contracts              = response.data.sales_contracts;
            })
            .catch((error) => {
                this.pageLoader = false;
                console.error(error);
            });
        },
        fetchBuyerItems(){
            if(!this.fields.mr_buyer_b_id) return;
            axios.get(`/merch/new-booking/buyer-items/${this.fields.mr_buyer_b_id}`)
            .then((response) => {
                this.buyer_items = response.data ?? {};
            })
            .catch((error) => {
                console.error(error);
            });
        },
        fetchSupplierArticles(){
            if(!this.fields.mr_supplier_sup_id) return;
            axios.get(`/merch/new-booking/supplier-articles/${this.fields.mr_supplier_sup_id}`)
            .then((response) => {
                this.articles = response.data ?? [];
            })
            .catch((error) => {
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
            // this.pageLoader = true;
            axios.get(`${this.url}/attributes`)
            .then((response) => {
                // this.pageLoader = false;
                this.units = response.data.units ?? [];
                this.buyers = response.data.buyers ?? [];
                this.suppliers = response.data.suppliers ?? [];
                this.uoms = response.data.uoms ?? [];
                this.currencies = response.data.currencies ?? [];
                this.shipping_modes = response.data.shipping_modes ?? [];
                this.fields.currency_id = 1;//1=USD
            })
            .catch((error) => {
                // this.pageLoader = false;
                console.error(error);
            });
        },

        async save()
        {
            if(this.btnLoader) return;
            
            if(!this.fields.pi_no){
                $.notify("PI no is required","error");
                return;
            }
            if(!this.fields.pi_date){
                $.notify("PI date is required","error");
                return;
            }
            if(!this.fields.pi_category){
                $.notify("PI category is required","error");
                return;
            }
            if(!this.fields.ship_mode){
                $.notify("Ship mode is required","error");
                return;
            }
            if(!this.fields.unit_id){
                $.notify("Unit is required","error");
                return;
            }
            if(!this.fields.mr_buyer_b_id){
                $.notify("Buyer is required","error");
                return;
            }
            if(!this.fields.mr_supplier_sup_id){
                $.notify("Supplier is required","error");
                return;
            }
            if(!this.fields.notify_unit_id){
                $.notify("Notify unit is required","error");
                return;
            }
            if(!this.fields.contract_id){
                $.notify("Sales contract is required","error");
                return;
            }
            if(this.fields.tt_foc_type < 0){
                $.notify("PI type is required","error");
                return;
            }
            if(!this.fields.currency_id){
                $.notify("Currency is required","error");
                return;
            }
            if(Number(this.fields.total_pi_qty) < 0){
                $.notify("Total pi qty is required","error");
                return;
            }
            if(Number(this.fields.total_pi_value) < 0){
                $.notify("Total pi value is required","error");
                return;
            }
            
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
            // formData.append('random_code',this.generateRandomCode());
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
            axios.post(`/merch/new-pi/revise`,formData,contentType)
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
.form-control:disabled, .form-control[readonly] {
    background-color: #f8f8f8;
    opacity: 1;
}
</style>