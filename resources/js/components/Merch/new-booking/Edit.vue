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
                    <div class='col-lg-2 col-md-2  col-sm-12'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.unit_id" :disabled="true" :options="Object.values(units)" label="name" :reduce="hr_unit_short_name=>hr_unit_short_name.id" placeholder="Choose Unit..." id="unit">
                            </v-select>
                            <label for="unit">Unit </label>
                        </div>
                    </div>
                    <div class='col-lg-2 col-md-2  col-sm-12'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.mr_buyer_b_id" :disabled="true" :options="Object.values(buyers)" label="name" :reduce="b_name=>b_name.id" placeholder="Choose Buyer..." id="buyer">
                            </v-select>
                            <label for="buyer">Buyer</label>
                        </div>
                    </div>
                    <div class='col-lg-3 col-md-3  col-sm-12'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.mr_supplier_sup_id" :disabled="true" multiple :options="Object.values(suppliers)" label="name" :reduce="sup_name=>sup_name.id"
                                placeholder="Choose Supplier..." id="supplier">
                            </v-select>
                            <label for="supplier">Costing Supplier</label>
                        </div>
                    </div>
                    <div class='col-lg-3 col-md-3  col-sm-12' v-if="fields.mr_supplier_sup_id">
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.booking_supplier_id" :disabled="true" :options="Object.values(suppliers)" label="name" :reduce="sup_name=>sup_name.id" 
                                placeholder="Choose Supplier..." id="supplier">
                            </v-select>
                            <label for="supplier">Booking Supplier </label>
                        </div>
                    </div>
                    <div class='col-lg-2 col-md-2  col-sm-12 pr-0'>
                        <button type="button" class="btn btn-outline-success btn-md mr-3" @click="bookingFilter()"><i class="fa fa-search"></i> </button>
                        <button type="button" class="btn btn-outline-danger btn-md" @click="resetFilter()"><i class="fa fa-undo"></i> </button>
                        <button type="button" class="btn btn-md btn-outline-black ml-3" @click="showAccStockModal=true" v-if="Object.values(threadStockData).length" style="padding: 3px 5px !important;float: right;">
                            <i class="fa fa-th-list"></i> Acc. Stock 
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card-body px-0" style="min-height: 500px;">
                <div class="row booking-info" >
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.notify_unit_id" :options="Object.values(units)" label="name" :reduce="hr_unit_short_name=>hr_unit_short_name.id" placeholder="Choose Unit..." id="unit">
                                </v-select>
                                <label for="unit">Notify Unit </label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="date" v-model="fields.delivery_date" :min="currentDate" class="form-control text-right" />
                                <label for="buyer">Shipment Date</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="number" :value="total_booking_qty" min="1" readonly class="form-control text-center font-weight-bold" />
                                <label for="buyer">Total Booking Qty</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.currency_id" :options="Object.values(currencies)" label="name" :reduce="crn=>Number(crn.id)" placeholder="Choose Currency..." id="currency">
                                </v-select>
                                <label for="currency">Currency</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12'>
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="number" :value="total_booking_value" min="1" readonly class="form-control text-right font-weight-bold" />
                                <label for="buyer">Total Booking Value</label>
                            </div>
                        </div>
                        <div class='col-lg-2 col-md-2  col-sm-12 text-right'>
                            <div class="form-group has-float-label has-required mb-0">
                               <button type="button" :disabled="btnLoader" class="btn btn-outline-primary btn-md" @click="update()">
                                    <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i> Update
                                </button>
                            </div>
                        </div>
                    </div>
                <template v-if="fields.items.length">
                    
                    <div class="col-md-12 p-0" v-for="(item,i) in fields.items" :key="item.bom_id">
                        <Thread v-if="threadItemIds.includes(Number(item.mr_cat_item_id))" @open-upload="openUpload(item)" :index="i" :item="item"  
                        @update:item="fields.items[i] = $event" @delete="removeItem(i)"  :thread-stock-data="threadStockData"
                            :used-thread-stock="usedThreadStock" @update-stock="updateStock" />
                        <Zipper v-else-if="zipperItemIds.includes(Number(item.mr_cat_item_id))" @open-upload="openUpload(item)" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <CustomItem v-else-if="item.group_key === 'custom'" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <SingleLayerItem v-else-if="Number(item.layers) === 1" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <MultiLayerItem v-else-if="Number(item.layers) === 2" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                    </div>
                </template>
            </div>
        </div>

        <BookingItemModal v-if="itemModal" @hideModal="itemModal = false" />
        <FileUploadModal v-model="activeFiles" v-if="showUploadModal" @close="closeUpload" />
    </div>
</template>
<script>
import BookingItemModal from './BookingItemModal';
import Thread from './Thread';
import Zipper from './Zipper';
import CustomItem from './CustomItem';
import MultiLayerItem from './MultiLayerItem';
import SingleLayerItem from './SingleLayerItem';
import FileUploadModal from "./FileUploadModal.vue";
import moment from 'moment';
export default {
    name:"EditNewBooking",
    components:{
        BookingItemModal,Thread,Zipper,CustomItem,FileUploadModal,
        MultiLayerItem, SingleLayerItem
    },
    props: {
        booking_master: {
            type: Object,
            default: () => ({}),
        },
    },
    data() {
        return {
            pageLoader:false,
            itemModal:false,
            btnLoader:false,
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
            zipper_booked_data:{},
            other_items_booked_data:{},
            all_stock_data:[],
            buyer_items:{},
            fields:{
                category:'Assort',
                unit_id:null,
                notify_unit_id:null,
                mr_buyer_b_id:null,
                mr_supplier_sup_id:null,
                booking_supplier_id:null,
                items:[],
                zipper_library_type:2,
                thread_library_type:1,
                total_booking_qty:null,
                total_booking_value:null,
                delivery_date:null,
                currency_id:null
            },
            threadItemIds:[38,167,632],
            zipperItemIds:[26,189,586,636],
            color_size_group_key:['clr_name_size_name','po_id_clr_name_size_name','po_no_clr_name_size_name'],
            showUploadModal: false,
            activeFiles: [],
            activeItem: null,
            currentDate:null,
            showAccStockModal: false,
            colors:[],
            threadStockData:[],
        }
    },
    computed:{
        total_booking_qty()
        {
            this.fields.total_booking_qty = this.fields.items.reduce((total,{total_booking_qty}) => parseFloat(total) + parseFloat(total_booking_qty||0),0);
            return this.fields.total_booking_qty;
        },
        total_booking_value()
        {
            this.fields.total_booking_value = parseFloat(this.fields.items.reduce((total,{total_booking_value}) => parseFloat(total) + parseFloat(total_booking_value||0),0)).toFixed(2);
            return this.fields.total_booking_value;
        },
        texMap(){
            const map = {}

            Object.values(this.texes).forEach(tex=>{
            map[tex.id] = tex
            })

            return map
        },
        shadeMap(){
            const map = {}

            Object.values(this.shades).forEach(shade=>{
            map[shade.id] = shade
            })

            return map
        },
        threadBrandMap(){
            const map = {}

            Object.values(this.brands).forEach(brand=>{
            map[brand.id] = brand
            })

            return map
        },
        usedThreadStock(){

            const used = {}

            this.fields.items.forEach(item => {

            if(!this.threadItemIds.includes(Number(item.mr_cat_item_id))) return

            if(!item.booking_data) return

            item.booking_data.forEach(color => {

                if(!color.checked) return

                color.shades.forEach(shade => {

                shade.texes.forEach(tex => {

                    if(!tex.tex_id || !tex.brand) return

                    const key = `${shade.shade_id}_${tex.tex_id}_${tex.brand}`

                    used[key] = (used[key] || 0) + Number(tex.stock_booking_qty || 0)

                })

                })

            })

            })

            return used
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
            this.fields.unit_id               = this.booking_master.unit_id;
            this.fields.notify_unit_id        = this.booking_master.notify_unit_id;
            this.fields.mr_buyer_b_id         = this.booking_master.mr_buyer_b_id;
            this.fields.mr_supplier_sup_id    = [this.booking_master.mr_supplier_sup_id];
            this.fields.booking_supplier_id   = this.booking_master.booking_supplier_id;
            this.fields.currency_id           = this.booking_master.currency_id || 1;
            this.fields.zipper_library_type   = this.booking_master.zipper_library_type || 2;
            this.fields.thread_library_type   = this.booking_master.thread_library_type || 1;
            this.fields.total_booking_qty     = this.booking_master.total_booking_qty || 0;
            this.fields.total_booking_value   = this.booking_master.total_booking_value || 0;
            this.fields.delivery_date         = this.booking_master.delivery_date || null;
            this.fetchThreadStockData();
            this.fetchBuyerItems();
            this.fetchSupplierArticles();
            this.fetchBookingItems();
        },
        fetchBookingItems(){
            this.pageLoader = true;
            axios.get(`/merch/new-booking/items/${this.booking_master.id}?buyer_id=${this.fields.mr_buyer_b_id}&supplier_id=${this.fields.booking_supplier_id}&zipper_library_type=${this.fields.zipper_library_type}&thread_library_type=${this.fields.thread_library_type}`)
            .then((response) => {
                this.pageLoader = false;
                this.fields.items = response.data.items ?? [];
                this.tape_colors = response.data.tape_colors;
                this.article_measurements = response.data.article_measurements;
                this.shades = response.data.shades;
                this.brands = response.data.brands;
                this.texes = response.data.texes;
                this.zipper_booked_data = response.data.zipper_booked_data;

                this.addCurrentStockBookingQtyWithStockData();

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
            axios.get(`/merch/new-booking/attributes`)
            .then((response) => {
                // this.pageLoader = false;
                this.units = response.data.units ?? [];
                this.buyers = response.data.buyers ?? [];
                this.suppliers = response.data.suppliers ?? [];
                this.uoms = response.data.uoms ?? [];
                this.currencies = response.data.currencies ?? [];
                this.fields.currency_id = 1;//1=USD
            })
            .catch((error) => {
                // this.pageLoader = false;
                console.error(error);
            });
        },
         async fetchThreadStockData() {
            this.threadStockData = [];
            if(this.fields.unit_id && this.fields.booking_supplier_id)
            {
                axios.get(`/merch/new-booking/thread-stock-data`,{
                    params: {
                        unit_id: this.fields.unit_id,
                        booking_supplier_id: this.fields.booking_supplier_id
                    }
                })
                .then((response) => {
                    this.threadStockData = response.data;
                })
                .catch((error) => {
                    console.error(error);
                });
            }
            
        },
        addCurrentStockBookingQtyWithStockData()
        {

                this.fields.items.forEach(item => {

                if(!this.threadItemIds.includes(Number(item.mr_cat_item_id))) return

                if(!item.booking_data) return

                item.booking_data.forEach(color => {

                    if(!color.checked) return

                    color.shades.forEach(shade => {

                    shade.texes.forEach(tex => {

                        if(Number(tex.stock_booking_qty) > 0)
                        {
                            const key = `${shade.shade_id}_${tex.tex_id}_${tex.brand}`
                            if(this.threadStockData.hasOwnProperty(key))
                            {
              
                                this.threadStockData[key].stock_qty = Number(this.threadStockData[key].stock_qty) + Number(tex.stock_booking_qty||0); 
                            }else{
                                this.threadStockData[key] = {
                                    shade_id: shade.shade_id,
                                    shade_name:this.shadeMap[shade.shade_id]?.name,
                                    brand_name:this.threadBrandMap[tex.brand]?.name,
                                    tex_id: tex.tex_id,
                                    tex_name: this.texMap[tex.tex_id]?.name,
                                    thread_brand: tex.brand,
                                    stock_qty: Number(tex.stock_booking_qty || 0),
                                    used_qty: 0,
                                    stock_key: key,
                                    item_name: "Thread"
                                };
                            }
                        }

                        

                      
                    })

                    })

                })

                })
            
        },
        updateStock({key, used}){

            if(!this.threadStockData[key]) return;

            this.threadStockData[key].stock_qty =
                Number(this.threadStockData[key].stock_qty) - Number(used);

        },
        bookingFilter()
        {
            if(!this.fields.unit_id){
                $.notify("Please select unit","error");
                return;
            }
            if(!this.fields.mr_buyer_b_id){
                $.notify("Please select unit","error");
                return;
            }
            if(this.fields.mr_supplier_sup_id.length === 0){
                 $.notify("Please select costing supplier","error");
                return;
            }
            if(!this.fields.booking_supplier_id){
                 $.notify("Please select booking supplier","error");
                return;
            }
            this.itemModal = true;
        },
        async update()
        {
            if(this.btnLoader) return;
            if(!this.fields.notify_unit_id){
                $.notify("Notify unit is required","error");
                return;
            }
            if(!this.fields.delivery_date){
                $.notify("Shipment date is required","error");
                return;
            }
            if(!this.fields.currency_id){
                $.notify("Currency is required","error");
                return;
            }
            if(Number(this.fields.total_booking_qty) < 0){
                $.notify("Total booking qty is required","error");
                return;
            }
            if(Number(this.fields.total_booking_value) < 0){
                $.notify("Total booking value is required","error");
                return;
            }
            
            const contentType = {
                headers: {
                'Content-Type': 'multipart/form-data'
                }
            };
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('data', JSON.stringify(this.fields));
            // formData.append('random_code',this.generateRandomCode());
            let error = 0;
            this.fields.items.forEach((item, i) => {
                if(!item.uom)
                {
                    $.notify(`Please select booking UOM for item ${item.item || ''} of order no ${item.order_code || '-'}`,"error");
                    error++;
                }
                // if(['fabric','pocketing','interlining'].includes(item.ref_item) && !item.mr_article_id)
                // {
                //     $.notify(`Please select article for item ${item.item || ''} of order no ${item.order_code || '-'}`,"error");
                //     error++;
                // }
                if(!item.total_booking_qty || Number(item.total_booking_qty) <= 0)
                {
                    $.notify(`Total booking qty is required for item ${item.item || ''} of order no ${item.order_code || '-'}`,"error");
                    error++;
                }
                if(!item.total_booking_value || Number(item.total_booking_value) <= 0)
                {
                    $.notify(`Total booking value is required for item ${item.item || ''} of order no ${item.order_code || '-'}`,"error");
                    error++;
                }
                if (parseFloat(item.total_booking_consumption) > parseFloat(item.unit_consumption)  && !this.threadItemIds.includes(Number(item.mr_cat_item_id))) {
                    $.notify(`${item.item || ''} of order no ${item.order_code || '-'} booking unit consumption must less than or equal to order unit consumption!`,"error");
                    error++;
                } 
                if (parseFloat(item.total_garments_qty) > parseFloat(item.garments_qty)) {
                    $.notify(`${item.item || ''} of order no ${item.order_code || '-'} booking garments quantity must less than or equal to order garments quantity!`,"error");
                    error++;
                } 
                if (parseFloat(item.total_booking_value) > (parseFloat(item.remaining_value)+1)) {
                    $.notify(`${item.item || ''} of order no ${item.order_code || '-'} booking value must less than or equal to remaining value!`,"error");
                    error++;
                }
                if(this.zipperItemIds.includes(Number(item.mr_cat_item_id)))
                {
                    item.booking_data.forEach(bk_item => {
                        if(!bk_item.tape_id)
                        {
                            $.notify(`Order No. ${item.order_code} color ${bk_item.color_text} tape color is required!`,"error");
                            error++;
                        }
                    });
                }
                if(this.threadItemIds.includes(Number(item.mr_cat_item_id)))
                {
                    item.booking_data.forEach(color => {
                        if(color.checked)
                        {
                           color.shades.forEach(shade => {
                                if(!shade.shade_id)
                                {
                                    $.notify(`Order No. ${item.order_code} color ${color.color_text} shade is required!`,"error");
                                    error++;
                                }
                                shade.texes.forEach(tex => {
                                    if(!tex.brand)
                                    {
                                        $.notify(`Order No. ${item.order_code} color ${color.color_text} brand is required!`,"error");
                                        error++;
                                    }
                                    if(!tex.tex_id)
                                    {
                                        $.notify(`Order No. ${item.order_code} color ${color.color_text} tex is required!`,"error");
                                        error++;
                                    }
                                    if(parseFloat(tex.unit_consumption) <= 0)
                                    {
                                        $.notify(`Order No. ${item.order_code} color ${color.color_text} unit consumption is required!`,"error");
                                        error++;
                                    }
                                    if(parseFloat(tex.booking_qty) <= 0 && parseFloat(tex.stock_booking_qty) <= 0)
                                    {
                                        $.notify(`Order No. ${item.order_code} color ${color.color_text} booking quantity is required!`,"error");
                                        error++;
                                    }
                                });
                            });
                        }
                    });
                }
                (item.uploadedFiles || [])
                    .filter(f => f.file instanceof File)
                    .forEach((f, j) => {
                        formData.append(`files[${i}][${j}]`, f.file);
                });
            });
            if(Number(error) > 0){
                return;
            }
            this.btnLoader = true;
            axios.post(`/merch/new-booking/${this.booking_master.id}`,formData,contentType)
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
</style>