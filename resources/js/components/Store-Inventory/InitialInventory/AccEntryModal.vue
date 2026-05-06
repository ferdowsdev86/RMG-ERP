<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <div class="col-md-5 d-flex py-0">
                        <a class="view prev_btn-job" @click="$emit('hideModal')"><i class="las la-chevron-left"></i> </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" >Accessories Entry</h5>
                    </div>
                    <div class="col-md-7 py-0 text-right d-flex justify-content-end" style="align-items: center;">
                        <div class="form-check" v-if="parseInt(fields.bin_status) === 1">
                            <input class="form-check-input" type="checkbox" v-model="bin_status" id="defaultCheck1">
                            <label class="form-check-label" for="defaultCheck1">
                                Show Bin
                            </label>
                        </div>

                        <div class="form-group has-float-label ml-3" v-if="parseInt(gate_in_packing_status) !== 2">
                            <input type="text" v-model="total_rcv_input_qty" class="form-control form-control-sm text-right" readonly>
                            <label>Total Receive Input Qty</label>
                        </div>
                       
                        
                        <template v-if="parseInt(gate_in_packing_status) >= 0">
                            <button v-if="parseInt(gate_in_packing_status) !== 2" type="button" class="btn btn-warning btn-sm mx-3" :disabled="btnLoader" @click="save(1)">
                                <i class="fa" :class="btnLoader && btn_type === 1 ? 'fa fa-spinner fa-spin' : 'fa-save'"></i> Draft 
                            </button>
                            <button v-if="parseInt(gate_in_packing_status) !== 2" type="button" class="btn btn-primary btn-sm" :disabled="btnLoader" @click="save(2)">
                                <i class="fa" :class="btnLoader && btn_type === 2 ? 'fa fa-spinner fa-spin' : 'fa-save'"></i> Save 
                            </button>
                            <button v-if="parseInt(gate_in_packing_status) === 2 && $parent.back_to_draft" type="button" @click="backToDraft()" class="prev_btn btn btn-warning btn-sm">
                                 <i class="fa" :class="draftBtnLoader ? 'fa fa-spinner fa-spin' : 'fa-arrow-circle-left'"></i>
                                Back To Draft</button>
                         </template>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="row" v-if="loading">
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
                            <div class="panel-body p-0" v-else>
                                <div class="col-md-12 p-0">
                                    <form>
                                    <table class="table table-bordered table-sm w-100">
                                        <tbody>
                                            <tr>
                                                <th>Unit</th>
                                                <td>{{ $parent.attributes.units[fields.unit_id]?.hr_unit_name  }}</td>
                                                <th>Supplier</th>
                                                <td>{{ fields.sup_name  }}</td>
                                                <th>Gate In Code</th>
                                                <td>{{ fields.gate_in_code }}</td>
                                                <th>Challan No.</th>
                                                <td>{{ fields.challan_no }}</td>
                                               
                                            </tr>
                                            <tr>
                                                 <th>Receive Date</th>
                                                <td>{{ fields.receive_date }}</td>
                                                <th>Invoice No.</th>
                                                <td>{{ fields.inv_no  }}</td>
                                                <th>Package</th>
                                                <td>
                                                    <input type="number" v-model.number="fields.package" class="form-control text-right">
                                                </td>
                                                <th>Package UOM</th>
                                                <td>
                                                    <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" id="pkg_uom" v-model="fields.pkg_uom_id" :options="Object.entries($parent.attributes.uom).map(([key, value]) => ({ id: key, name: value }))" label="name"
                                                    :reduce="(uom) => uom.id" >
                                                    </v-select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Challan Qty</th>
                                                <td>
                                                    <input type="number" v-model.number="fields.challan_qty" class="form-control text-right">
                                                </td>
                                                <th>Received Qty</th>
                                                <td>
                                                    <input type="number" :value="fields.inventory_qty" class="form-control text-right" readonly>
                                                </td>
                                                <th>Global Bin</th>
                                                <td>
                                                <div class="form-group has-float-label mb-0" v-show="bin_status || parseInt(fields.bin_status) === 2">
                                                    <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" id="bin_id" v-model="global_bin_id" :options="bins"
                                                    label="name" :reduce="(item) => Number(item.id)" >
                                                    </v-select>
                                                </div>
                                                </td>
                                                <th>PI Filter</th>
                                                <td class="text-right"><button type="button" class="btn btn-sm btn-outline-warning mr-3 active" @click="toggleFilterModal($event)"><i class="fa fa-filter"></i></button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="ccol-md-12 p-0 mb-2" v-if="order_details.length > 0">
                                        <div class="card">
                                            <div class="card-head border-dashed d-flex justify-content-between p-2">
                                                <h4><b class="text-primary">PI Wise Order Item Details</b></h4>
                                                <button type="button" class="btn btn-sm" :class="expand ? 'btn-danger' : 'btn-success'" @click="expand = !expand"><i :class="expand ? 'fa fa-minus-square' : 'fa fa-plus-square'"></i></button>
                                            </div>
                                            <div class="card-body border-dashed p-2" style="max-height:280px;overflow: auto;" v-show="expand">
                                                <table class="table table-bordered table-sm w-100 m-0 invoice-table">
                                                    <thead>
                                                        <tr class="text-center sticky-head">
                                                            <th class="bg-primary text-white">SL</th>
                                                            <th class="bg-primary text-white">PI NO</th>
                                                            <th class="bg-primary text-white">Order No</th>
                                                            <th class="bg-primary text-white">Item</th>
                                                            <th class="bg-primary text-white">UOM</th>
                                                            <th class="bg-primary text-white">Style</th>
                                                            <th class="bg-primary text-white">Article</th>
                                                            <th class="bg-primary text-white">PI Qty</th>
                                                            <th class="bg-primary text-white">Receive Qty</th>
                                                        </tr>
                                                        <tr class="sticky-head2">
                                                            <td class="text-center">
                                                                <button type="button" class="btn btn-sm btn-outline-danger" @click="resetFilter()"><i class="fa fa-undo"></i></button>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control form-control-sm" v-model="order_search.ref_no"
                                                                    placeholder="Search...">
                                                            </td>
                                                        
                                                            <td>
                                                            <input type="text" class="form-control form-control-sm" v-model="order_search.order_code"
                                                                    placeholder="Search...">
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control form-control-sm" v-model="order_search.item_name"
                                                                    placeholder="Search...">
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control form-control-sm" v-model="order_search.uom_name"
                                                                    placeholder="Search...">
                                                            </td>
                                                        
                                                            <td>
                                                                <input type="text" class="form-control form-control-sm" v-model="order_search.stl_no"
                                                                    placeholder="Search...">
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control form-control-sm" v-model="order_search.art_name"
                                                                    placeholder="Search...">
                                                            </td>
                                                            <td></td>
                                                            <td></td>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(ord,i) in piOrderDetails" :key="i">
                                                            <td class="text-center">{{ i + 1 }}</td>
                                                            <td class="text-center"><b class="text-primary cursor-pointer" @click="findTab(ord)">{{ ord.ref_no }}</b></td>
                                                            <td class="text-center">{{ ord.order_code }}</td>
                                                            <td class="text-center">{{ ord.item_name }}</td>
                                                            <td class="text-center">{{ ord.uom_name }}</td>
                                                            <td class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="ord.stl_no">{{ ord.stl_no }}</td>
                                                            <td class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="ord.art_name">{{ ord.art_name }}</td>
                                                            <td class="text-center">{{ ord.imp_qty }}</td>
                                                            <td class="text-center">{{ ord.receive_qty }}</td>
                                                        </tr>
                                                            
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>    
                                    <div v-if="showFilterModal" class="po-modal shadow rounded bg-white border position-absolute mt-2 p-2"
                                        style="z-index: 9999; width: 500px; right: 0;">
                                        <!-- Search Box -->
                                        <input type="search" class="form-control form-control-sm mb-2"  v-model.trim="searchText" placeholder="Search..." />

                                        <!-- Select All -->
                                        <div class="form-check text-left border-top-dashed pl-4">
                                            <input type="checkbox" class="form-check-input" id="selectAll" :checked="isAllSelected" @change="toggleSelectAll" />
                                            <label class="form-check-label font-weight-bold text-dark" for="selectAll">Select All</label>
                                        </div>

                                        <!-- PO List -->
                                        <div style="max-height: 200px; overflow-y: auto;">
                                            <div v-for="pi in filteredItems" :key="pi.ref_id"  class="form-check filter-option text-left pl-4">
                                                <input type="checkbox" class="form-check-input" :id="'pi_'+pi.ref_id" v-model="selectedItems" :value="pi.ref_id">
                                                <label class="form-check-label font-weight-bold text-dark" :id="'pi_'+pi.ref_id">{{ pi.ref_no }}</label>
                                            </div>
                                        </div>

                                        <!-- Close -->
                                        <div class="text-right mt-2 border-top-dashed pt-2">
                                            <button class="btn btn-sm btn-outline-success mr-3" @click="applyFilter"><i class="fa fa-check"></i>Apply</button>
                                            <button class="btn btn-sm btn-outline-danger" @click="showFilterModal = false"><i class="fa fa-times"></i>Close</button>
                                        </div>
                                    </div>
                                    <template v-if="Object.keys(fields).length">
                                        <!-- <template v-for="(item,i) in fields.pi_data">
                                            <acc-item v-show="item.checked" :index="i" :item="item" @update:item="fields.pi_data[i] = $event" />
                                        </template> -->
                                       <div class="pi-tab-scroll-box mb-2">

                                            <!-- LEFT BUTTON -->
                                            <button
                                                v-show="canScrollLeft"
                                                type="button"
                                                class="pi-scroll-btn left"
                                                @click="scrollPiTabs('left')"
                                            >
                                                <i class="fa fa-chevron-left"></i>
                                            </button>

                                            <!-- TAB AREA -->
                                            <div class="pi-tab-area">

                                                <!-- GRADIENT -->
                                                <div v-show="canScrollLeft" class="pi-fade pi-fade-left"></div>
                                                <div v-show="canScrollRight" class="pi-fade pi-fade-right"></div>

                                                <!-- SCROLL WRAPPER -->
                                                <div
                                                    class="pi-tab-wrapper"
                                                    ref="piTabWrapper"
                                                    @scroll="updatePiScrollState"
                                                    @wheel.prevent="onWheelScroll"
                                                    @mousedown="startDrag"
                                                    @mousemove="onDrag"
                                                    @mouseup="stopDrag"
                                                    @mouseleave="stopDrag"
                                                >

                                                    <button
                                                        v-for="(item, i) in fields.pi_data"
                                                        :key="item.source + '_' + item.ref_id"
                                                        :data-tab-key="item.source + '_' + item.ref_id"
                                                        v-show="item.checked"
                                                        type="button"
                                                        class="btn btn-sm pi-tab-btn"
                                                        :class="activePiIndex === i ? 'btn-primary' : 'btn-outline-primary'"
                                                        @click="changePiTab(item, i)"
                                                    >
                                                        {{ item.ref_no }}

                                                        <span
                                                            v-if="Number(item.total_receive_qty || 0) > 0"
                                                            class="badge ml-1"
                                                            :class="activePiIndex === i ? 'badge-light' : 'badge-primary'"
                                                        >
                                                            {{ item.total_receive_qty }}
                                                        </span>
                                                    </button>

                                                </div>
                                            </div>

                                            <!-- RIGHT BUTTON -->
                                            <button
                                                v-show="canScrollRight"
                                                type="button"
                                                class="pi-scroll-btn right"
                                                @click="scrollPiTabs('right')"
                                            >
                                                <i class="fa fa-chevron-right"></i>
                                            </button>
                                        </div>

                                        <!-- Active Tab Data -->
                                        <template v-if="activePiItem">

                                            <div class="position-relative">

                                                <!-- Loader -->
                                               <div v-if="activePiLoading" class="pi-skeleton-wrapper">
                                                    <div class="pi-skeleton-card" v-for="i in 1" :key="i">
                                                        <!-- Header -->
                                                        <div class="d-flex mb-2">
                                                            <div class="skeleton skeleton-text w-25 mr-2"></div>
                                                            <div class="skeleton skeleton-text w-50"></div>
                                                        </div>

                                                        <!-- Table -->
                                                        <table class="table table-sm table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th v-for="i in 6" :key="'head'+i">
                                                                        <div class="skeleton skeleton-text"></div>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="r in 5" :key="'row'+r">
                                                                    <td v-for="c in 6" :key="'col'+c">
                                                                        <div class="skeleton skeleton-box"></div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <!--Data -->
                                                <template v-if="activePiItem.data && activePiItem.data.length">
                                                    <template v-if="activePiItem && !activePiLoading && renderActiveTab">
                                                    <acc-item
                                                        v-for="(item, i) in activePiItem.data"
                                                        :key="item.filter_key || i"
                                                        :index="i"
                                                        :item="item"
                                                        @update:item="updateAccItemData(i, $event)"
                                                        @delete-item="deleteAccItem(i, $event)"
                                                    />
                                                    </template>
                                                </template>

                                            </div>

                                        </template>
                                    </template>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</template>

<script>
import AccItem from './AccItem.vue';

export default {
    name: "AccessoriesEntry",
    props:['gate_id'],
    components: {
       AccItem
    },
    data() {
        return {
            base_url: window.location.origin,
            loading:true,
            btnLoader:false,
            expand:false,
            shades:[],
            texes:[],
            brands:[],
            tape_colors:[],
            sizes:[],
            colors:[],
            order_wise_po:[],
            countries:[],
            uoms:[],
            articles:[],
            bins:[],
            styles:[],
            all_colors:[],
            style_wise_po: [],
            activePiIndex: 0,
            activePiLoading: false,
            renderActiveTab: true,
            canScrollLeft: false,// scroll state
            canScrollRight: false,
            isDraggingPiTab: false,// drag
            piTabStartX: 0,
            piTabScrollLeft: 0,
            total_rcv_input_qty:0,
            fields:{},
            po_source:[{key:'PO',value:1},{key:'All',value:2}],
            color_source:[{key:'PO',value:1},{key:'All',value:2}],
            thread_list:['Thread', 'D-CORE'],
            zipper_list:['Zipper', 'Hidden Zipper','Drawcord','Draw Cord'],
            btn_type:null,
            gate_in_packing_status:null,
            bin_status:false,
            draftBtnLoader:false,
            activeCard:null,
            showFilterModal:false,
            searchText: "",
            selectAll: false,
            global_bin_id:null,
            selectedItems: [],
            order_details:[],
            order_search:{
                order_code:null,
                item_name:null,
                uom_name:null,
                stl_no:null,
                art_name:null,
                ref_no:null
            }
        };
    },
    created() {
        this.fetchData();
    },
    watch: {

        global_bin_id(val)
        {
            this.fields.pi_data.forEach(pi => {
                if(pi.data.length > 0){
                    pi.data.forEach(item => {
                        item.bin_id = pi.checked ? Number(val) : null;
                    });
                }
            });
        }
    },
    computed:{
        filteredItems() {
            if((this.fields.pi_data ?? []).length === 0) return [];
            const text = this.searchText.toLowerCase();
            return this.fields?.pi_data.filter(pi => pi.ref_id && pi.ref_no.toLowerCase().includes(text));
        },
        isAllSelected() {
            return (
                this.filteredItems.length > 0 &&
                this.filteredItems.every(pi =>
                    this.selectedItems.includes(pi.ref_id)
                )
            );
        },
        activePiItem() {
            return this.fields.pi_data?.[this.activePiIndex] || null;
        },
        piOrderDetails()
        {
            let list = this.order_details ?? [];
            if(list.length === 0) return [];
            list = list.filter(item => {
                return Object.entries(this.order_search).every(([key, conditionValue]) => {
                    if (['from_vessel_sail_date','to_vessel_sail_date'].includes(key)) return true;
                    if (typeof conditionValue !== "string") {
                        conditionValue = conditionValue ? conditionValue.toString() : "";
                    }
                    if (!conditionValue.trim()) return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });
            return list;
        }
    },
    methods: {
        //Start :: Tab Scroll
        // scroll button
        scrollPiTabs(direction) {
            const wrapper = this.$refs.piTabWrapper;
            if (!wrapper) return;
            wrapper.scrollBy({
                left: direction === 'left' ? -300 : 300,
                behavior: 'smooth'
            });
            setTimeout(this.updatePiScrollState, 300);
        },

        // wheel scroll (YouTube style)
        onWheelScroll(e) {
            const wrapper = this.$refs.piTabWrapper;
            if (!wrapper) return;
            wrapper.scrollLeft += e.deltaY;
            this.updatePiScrollState();
        },

        // detect scroll
        updatePiScrollState() {
            const wrapper = this.$refs.piTabWrapper;
            if (!wrapper) return;
            this.canScrollLeft = wrapper.scrollLeft > 5;
            this.canScrollRight = wrapper.scrollLeft + wrapper.clientWidth < wrapper.scrollWidth - 5;
        },

        // drag start
        startDrag(e) {
            const wrapper = this.$refs.piTabWrapper;
            if (!wrapper) return;

            this.isDraggingPiTab = true;
            this.piTabStartX = e.pageX - wrapper.offsetLeft;
            this.piTabScrollLeft = wrapper.scrollLeft;
            wrapper.classList.add('dragging');
        },

        // dragging
        onDrag(e) {
            if (!this.isDraggingPiTab) return;

            e.preventDefault();

            const wrapper = this.$refs.piTabWrapper;
            const x = e.pageX - wrapper.offsetLeft;
            const walk = (x - this.piTabStartX) * 1.5;

            wrapper.scrollLeft = this.piTabScrollLeft - walk;
        },

        // drag end
        stopDrag() {
            this.isDraggingPiTab = false;

            const wrapper = this.$refs.piTabWrapper;
            if (wrapper) wrapper.classList.remove('dragging');
        },
        //End :: Tab Scroll

        //Start :: Tab Filter
        toggleFilterModal() {
          this.showFilterModal = !this.showFilterModal;
          this.selectedItems = [];
          if(this.showFilterModal)
          {
            this.fields.pi_data.forEach(pi => {
              if(pi.checked)
              {
                this.selectedItems.push(pi.ref_id);
              }
            });
          }
        },
        //Select All PO
        toggleSelectAll() {
            if (this.isAllSelected) {
                // Unselect all visible items
                const keys = this.filteredItems.map(pi => pi.ref_id);
                this.selectedItems = this.selectedItems.filter(
                    key => !keys.includes(key)
                );
            } else {
                // Select all visible items
                const keys = this.filteredItems.map(pi => pi.ref_id);
                this.selectedItems = Array.from(new Set([
                    ...this.selectedItems,
                    ...keys
                ]));
            }
        },

        //Filter PO Wise Data
        applyFilter() {
            this.showFilterModal = false;
            this.fields.pi_data.forEach(pi => {
                pi.checked = this.selectedItems.includes(pi.ref_id) ? true : false;
            });
        },
        //End :: Tab Filter
        
        async fetchData()
        {
            await axios
                .get(`/store_inventory/initial_inventory/get_pi_info/${this.gate_id}`)
                .then((response) => {
                    this.loading = false;
                    this.draftBtnLoader = false;
                    let data = response.data;
                    this.gate_in_packing_status = data.gate_in.packing_status;
                    this.order_details = data.order_data;
                    this.fields = {...(data.gate_in||{}),pi_data: data.pi_data || []};
                    const keys = ['shades', 'texes', 'brands', 'tape_colors', 'sizes', 'colors', 'order_wise_po','style_wise_po','countries','uoms','articles','bins','styles','all_colors'];
                    Object.assign(this, Object.fromEntries(keys.map(k => [k, data[k] || []])));
                    this.fields.pi_data.forEach(pi => {
                        if(pi.checked)
                        {
                            this.selectedItems.push(pi.ref_id);
                        }
                    });
                    this.activePiIndex = this.fields.pi_data.length > 0 ? 0 : null;
                    this.$nextTick(() => {
                        this.updatePiScrollState();

                        if (this.activePiIndex !== null) {
                            this.changePiTab(
                                this.fields.pi_data[this.activePiIndex],
                                this.activePiIndex
                            );
                        }
                    });
                });
        },
        findTab(ord)
        {
            const index = this.fields.pi_data.findIndex(pi => Number(pi.ref_id) === Number(ord.ref_id) && pi.source === ord.source);
            if(index !== -1)
            {
                if(this.fields.pi_data[index].checked)
                {
                    this.changePiTab(this.fields.pi_data[index], index);
                }else{
                    $.notify('Please check the PI to show in tab','error');
                }
                
            }
        },
        async changePiTab(item, index) {
            this.renderActiveTab = false;
            this.activePiIndex = index;
             
            this.$nextTick(() => {
                this.renderActiveTab = true;
                const wrapper = this.$refs.piTabWrapper;
                const btn = wrapper?.querySelector(
                    `[data-tab-key="${item.source}_${item.ref_id}"]`
                );

                if (btn) {
                    btn.scrollIntoView({
                        behavior: "smooth",
                        inline: "center",
                        block: "nearest"
                    });
                }
            });

            if (item.data && item.data.length > 0) {
                return;
            }

            this.activePiLoading = true;

            try {
                const res = await axios.get('/store_inventory/initial_inventory/get_pi_item_data', {
                    params: {
                        gate_id: this.fields.id,
                        import_master_id: this.fields.import_master_id,
                        ref_id: item.ref_id,
                        source: item.source,
                    }
                });

                const rows = res.data || [];

                this.$set(this.fields.pi_data[index], 'data', rows);

                this.$set(
                    this.fields.pi_data[index],
                    'total_receive_qty',
                   this.getPiReceiveQty(rows)
                );
                this.updateInventoryQty();

            } catch (error) {
                console.log(error);
                $.notify('Failed to load PI data', 'error');
            } finally {
                this.activePiLoading = false;
            }
        },

        getPiReceiveQty(rows) {
            return (rows || []).reduce((piTotal, item) => {
                if (item.total_receive_qty !== undefined && item.total_receive_qty !== null) {
                    return piTotal + Number(item.total_receive_qty || 0);
                }

                return piTotal + (item.size_details || []).reduce((total, row) => {
                    return total + Number(row.receive_qty || 0);
                }, 0);
            }, 0);
        },

        updateInventoryQty() {
            let inventoryQty = 0;

            this.fields.pi_data.forEach(pi => {
                const piReceiveQty = (pi.data || []).reduce((piTotal, item) => {
                    return piTotal + Number(item.total_receive_qty || 0);
                }, 0);

                this.$set(pi, 'total_receive_qty', piReceiveQty);

                inventoryQty += piReceiveQty;
            });
            this.total_rcv_input_qty = inventoryQty;
            // this.$set(this.fields, 'inventory_qty', inventoryQty);
        },

        updateAccItemData(index, item) {
            this.$set(this.activePiItem.data, index, item);
            this.updateInventoryQty();
        },

        async deleteAccItem(index, item) {
            
            // If DB id exists, delete from backend first
            if (item.gi_details_id) {
                if (!confirm(`আপনি কি নিশ্চিত যে ${item.filter_name} ডিলিট করবেন? এই ডাটা সিস্টেমে সংরক্ষিত আছে, তাই একবার ডিলিট করলে এটি স্থায়ীভাবে মুছে যাবে এবং পরে আর পুনরুদ্ধার করা যাবে না।`)) return;

                try {
                    const res = await axios.delete('/store_inventory/initial_inventory/delete-acc-item', {
                        data: {
                            gi_details_id: item.gi_details_id,
                            gate_id: this.fields.id
                        }
                    });

                    $.notify(res.data.message, res.data.status);

                    if (res.data.status !== 'success') return;

                    this.activePiItem.data.splice(index, 1);

                    this.updateInventoryQty();

                } catch (error) {
                    console.log(error);
                    $.notify('আইটেমটি ডিলিট করা যায়নি। অনুগ্রহ করে আবার চেষ্টা করুন।', 'error');
                    return;
                }
            }else{
                if (!confirm(`আপনি কি নিশ্চিত যে ${item.filter_name} ডিলিট করবেন?`)) return;

                this.activePiItem.data.splice(index, 1);
                this.updateInventoryQty();
            }
            
        },

        async backToDraft()
        {
            if(this.draftBtnLoader) return;
            if(confirm(`আপনি কি নিশ্চিত যে এই ডাটা পুনরায় ড্রাফট স্টেজে ফেরত পাঠাতে চান?`))
            {
                this.draftBtnLoader = true;
                await axios
                    .get(`/store_inventory/initial_inventory/return-to-draft-stage/${this.gate_id}`)
                    .then((response) => {
                        this.draftBtnLoader = false;
                        $.notify(response.data.message,response.data.status);
                        if(response.data.status === 'success')
                        {
                            this.fetchData();
                        }
                    });
            }
        },

        focusNext(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                inputs[index + 1].focus();
            }
        },
        focusPrevious(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                inputs[index - 1].focus();
            }
        },
        save(type) {
            this.btn_type = type;
            if(this.btnLoader) return;
            this.fields.packing_status = this.gate_in_packing_status;
            if(confirm(`Are you sure to ${type === 1 ? 'draft' : 'save'} this data?`))
            {
                let bin_count = 0;
                let uom_count = 0;
                let receive_qty = 0;
                if(!this.fields.package)
                {
                    $.notify('Package qty is required','error');
                    return;
                }
                if(!this.fields.pkg_uom_id)
                {
                    $.notify('Package uom is required','error');
                    return;
                }
                this.fields.pi_data.forEach(accItem => {
                    if(accItem.checked)
                    {
                        if(Number(accItem.total_receive_qty) <= 0)
                        {
                            receive_qty++;
                        }
                        accItem.data.forEach(item => {
                            if(!item.uom && Number(item.total_receive_qty) > 0)
                            {
                                $.notify(`${item.order_code} uom is required`,'error');
                                uom_count++;
                            }
                           
                            if(type === 2)
                            {
                                if(!item.bin_id && Number(item.total_receive_qty) > 0)
                                {
                                    bin_count++;
                                    $.notify(`${item.order_code} bin is required`,'error');
                                }
                            }
                        });
                        
                    }
                });
                if(bin_count > 0 && type === 1)
                {
                    $.notify("You can't bin in draft stage",'error');
                    return;
                }

                if(bin_count > 0 || uom_count > 0)
                {
                    return;
                }
                if(receive_qty === this.fields.pi_data.length)
                {
                    $.notify("Add at least one item receive qty",'error');
                    return;
                }
                // this.fields.pi_data = this.fields.pi_data.filter(item => item.checked && item.data.length > 0);
                let payload = {
                    ...this.fields,
                    global_bin_id: this.global_bin_id,
                    pi_data: this.fields.pi_data
                        .filter(item => item.checked && item.data && item.data.length > 0)
                        .map(item => ({
                            ...item,
                            data: item.data.map(row => {
                                const { columns, ...rowWithoutColumns } = row;
                                return rowWithoutColumns;
                            })
                        }))
                };
                this.btnLoader = true;
                if(parseInt(this.fields.packing_status) > 0)
                {
                    payload.packing_status = type;
                    axios
                        .put(`/store_inventory/initial_inventory/${this.fields.id}`,payload)
                        .then((response) => {
                            this.btnLoader = false;
                            $.notify(response.data.message,response.data.status);
                            if (response.data.status === "success") {
                                this.$parent.getListData();
                                this.$emit('hideModal');
                            }
                        })
                        .catch((err) => {
                            this.btnLoader = false;
                            console.log(err);
                        });
                }else{
                    payload.packing_status = type;
                    axios
                        .post("/store_inventory/initial_inventory",payload)
                        .then((response) => {
                            this.btnLoader = false;
                            $.notify(response.data.message,response.data.status);
                            if (response.data.status === "success") {
                                this.$parent.getListData();
                                this.$emit('hideModal');
                            }
                        })
                        .catch((err) => {
                            this.btnLoader = false;
                            console.log(err);
                        });
                }
                
            }
        },


    },
};
</script>

<style scoped>
.sticky-head2{
    position:sticky;
    top:30px;
    background: white;
}
.cursor-pointer{cursor: pointer;}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.pi-tab-scroll-box {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #f8f9fa;
    border: 1px dashed #e2e6ea;
    border-radius: 8px;
    padding: 6px;
}

.pi-tab-area {
    position: relative;
    flex: 1;
    min-width: 0;
}

.pi-tab-wrapper {
    display: flex;
    gap: 6px;
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    scroll-behavior: smooth;
    cursor: grab;
    scrollbar-width: none;
}

.pi-tab-wrapper::-webkit-scrollbar {
    display: none;
}

.pi-tab-wrapper.dragging {
    cursor: grabbing;
    user-select: none;
}

.pi-tab-btn {
    flex: 0 0 auto;
    border-radius: 8px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 600;
}

.pi-scroll-btn {
    width: 28px;
    height: 28px;
    border: none;
    border-radius: 50%;
    background: #fff;
    color: #333;
    box-shadow: 0 1px 4px rgba(0,0,0,0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 3;
}

.pi-scroll-btn:hover {
    background: #007bff;
    color: #fff;
}

/* gradient */
.pi-fade {
    position: absolute;
    top: 0;
    bottom: 0;
    width: 35px;
    z-index: 2;
    pointer-events: none;
}

.pi-fade-left {
    left: 0;
    background: linear-gradient(to right, #f8f9fa, rgba(248,249,250,0));
}

.pi-fade-right {
    right: 0;
    background: linear-gradient(to left, #f8f9fa, rgba(248,249,250,0));
}
.pi-skeleton-wrapper {
    padding: 10px;
}

.pi-skeleton-card {
    background: #fff;
    border: 1px dashed #d8d8d8;
    border-radius: 8px;
    padding: 10px;
    margin-bottom: 15px;
}

.skeleton {
    position: relative;
    overflow: hidden;
    background: #eee;
    border-radius: 4px;
}

.skeleton::after {
    content: "";
    position: absolute;
    top: 0;
    left: -150px;
    height: 100%;
    width: 150px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
    animation: shimmer 1.2s infinite;
}

@keyframes shimmer {
    100% {
        left: 100%;
    }
}

.skeleton-text {
    height: 12px;
    margin: 4px 0;
}

.skeleton-box {
    height: 20px;
}

.w-25 { width: 25%; }
.w-50 { width: 50%; }
</style>