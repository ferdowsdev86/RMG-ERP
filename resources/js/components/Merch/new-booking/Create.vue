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
                    <div class="col-lg-2 col-md-2 col-sm-12">
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.unit_id" :disabled="fields.items.length ? true : false" :options="Object.values(units)" label="name" :reduce="hr_unit_short_name=>hr_unit_short_name.id" placeholder="Choose Unit..." id="unit">
                            </v-select>
                            <label for="unit">Unit </label>
                        </div>
                    </div>
                    <div class='col-lg-2 col-md-2  col-sm-12'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.mr_buyer_b_id" :disabled="fields.items.length ? true : false" :options="Object.values(buyers)" label="name" :reduce="b_name=>b_name.id" placeholder="Choose Buyer..." id="buyer">
                            </v-select>
                            <label for="buyer">Buyer</label>
                        </div>
                    </div>
                    <div class='col-lg-3 col-md-3  col-sm-12'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.mr_supplier_sup_id" :disabled="fields.items.length ? true : false" multiple :options="Object.values(suppliers)" label="name" :reduce="sup_name=>sup_name.id"
                                placeholder="Choose Supplier..." id="supplier" @input="changeSupplier()">
                            </v-select>
                            <label for="supplier">Costing Supplier</label>
                        </div>
                    </div>
                    <div class='col-lg-3 col-md-3  col-sm-12' v-if="fields.mr_supplier_sup_id">
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="fields.booking_supplier_id" :disabled="fields.items.length ? true : false" :options="Object.values(suppliers)" label="name" :reduce="sup_name=>sup_name.id" 
                                placeholder="Choose Supplier..." id="supplier">
                            </v-select>
                            <label for="supplier">Booking Supplier </label>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2  col-sm-12 text-right">
                        <button type="button" class="btn btn-outline-success btn-md mr-3" @click="bookingFilter()"><i class="fa fa-search"></i> </button>
                        <button type="button" class="btn btn-outline-danger btn-md" @click="resetFilter()"><i class="fa fa-undo"></i> </button>
                    </div>
                </div>
            </div>
            
            <div class="card-body px-0" style="min-height: 500px;">
                <template v-if="fields.items.length">
                    <div class="col-md-12 p-0" v-for="(item,i) in fields.items" :key="item.bom_id">
                        <Thread v-if="threadItemIds.includes(Number(item.mr_cat_item_id))" @open-upload="openUpload(item)" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <Zipper v-else-if="zipperItemIds.includes(Number(item.mr_cat_item_id))" @open-upload="openUpload(item)" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <CustomItem v-else-if="Number(item.depends_on) === 8" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <NoneItem v-else-if="item.depends_on == '0' " @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <ColorSizeItem v-else-if="color_size_group_key.includes(item.group_key)" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <ColorItem v-else-if="item.group_key === 'clr_name'" @open-upload="openUpload(item)" :index="i" :item="item" @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
                        <OtherItem v-else  @open-upload="openUpload(item)" :index="i" :item="item"  @update:item="fields.items[i] = $event" @delete="removeItem(i)" />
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
import NoneItem from './NoneItem';
import ColorSizeItem from './ColorSizeItem';
import ColorItem from './ColorItem';
import OtherItem from './OtherItem';
import FileUploadModal from "./FileUploadModal.vue";
export default {
    name:"CreateNewBooking",
    components:{BookingItemModal,Thread,Zipper,CustomItem,NoneItem,ColorSizeItem,ColorItem,OtherItem,FileUploadModal},
    data() {
        return {
            pageLoader:false,
            itemModal:false,
            units:[],
            buyers:[],
            suppliers:[],
            uoms:[],
            articles:[],
            texes:[],
            brands:[],
            shades:[],
            tape_colors:[],
            article_measurements:[],
            fields:{
                category:'Assort',
                unit_id:null,
                mr_buyer_b_id:null,
                mr_supplier_sup_id:null,
                booking_supplier_id:null,
                items:[],
                zipper_library_type:2,
                thread_library_type:1,
                total_booking_qty:null,
                total_booking_value:null,
            },
            threadItemIds:[38,167,632],
            zipperItemIds:[26,189,586,636],
            color_size_group_key:['clr_name_size_name','po_id_clr_name_size_name','po_no_clr_name_size_name'],
            showUploadModal: false,
            activeFiles: [],
            activeItem: null,
        }
    },
    computed:{

    },
    watch:{

    },
    created() {
        this.loadAttributes();
    },
    methods: {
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
            axios.get(`/merch/new-booking/attributes`)
            .then((response) => {
                this.pageLoader = false;
                this.units = response.data.units ?? [];
                this.buyers = response.data.buyers ?? [];
                this.suppliers = response.data.suppliers ?? [];
                this.uoms = response.data.uoms ?? [];
            })
            .catch((error) => {
                this.pageLoader = false;
                console.error(error);
            });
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
            
            
        }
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
</style>