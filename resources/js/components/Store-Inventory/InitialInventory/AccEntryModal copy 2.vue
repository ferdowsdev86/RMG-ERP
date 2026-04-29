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

                        
                        <template v-if="parseInt(gate_in_packing_status) >= 0">
                            <button v-if="parseInt(gate_in_packing_status) !== 2" type="button" class="btn btn-warning btn-sm mx-3" :disabled="btnLoader" @click="save(1)">
                                <i class="fa" :class="btnLoader && btn_type === 1 ? 'fa fa-spinner fa-spin' : 'fa-save'"></i> Draft 
                            </button>
                            <button v-if="parseInt(gate_in_packing_status) !== 2" type="button" class="btn btn-primary btn-sm" :disabled="btnLoader" @click="save(2)">
                                <i class="fa" :class="btnLoader && btn_type === 2 ? 'fa fa-spinner fa-spin' : 'fa-save'"></i> Save 
                            </button>
                            <!-- <button v-if="parseInt(gate_in_packing_status) === 2 && parseInt(fields.bin_status) === 1" type="button" @click="backToDraft()" class="prev_btn btn btn-warning btn-sm">
                                 <i class="fa" :class="draftBtnLoader ? 'fa fa-spinner fa-spin' : 'fa-arrow-circle-left'"></i>
                                Back To Draft</button> -->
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
                                                    <input type="text" v-model="fields.package" class="form-control">
                                                </td>
                                                <th>Package UOM</th>
                                                <td>
                                                    <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" id="pkg_uom" v-model="fields.pkg_uom_id" :options="Object.entries($parent.attributes.uom).map(([key, value]) => ({ id: key, name: value }))" label="name"
                                                    :reduce="(uom) => uom.id" >
                                                    </v-select>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="col-md-12 d-flex justify-content-end" v-if="Number(gate_in_packing_status) !== 2">
                                        <div class="col-md-2" >
                                            <div class="form-group has-float-label mb-0" v-show="bin_status || parseInt(fields.bin_status) === 2">
                                                <v-select :disabled="parseInt(gate_in_packing_status)===2" class="select-data" id="bin_id" v-model="global_bin_id" :options="bins"
                                                label="name" :reduce="(item) => Number(item.id)" >
                                                </v-select>
                                                <label for="bin_id font0weight-bold">Global Bin <i class="fa fa-info-circle text-primary" title="By Selecting This It Will Set To ALl Checked Item Bin"></i></label>
                                            </div>
                                        </div>
                                        <div class="col-md-1 text-right" >

                                       
                                            <button type="button" class="btn btn-sm btn-outline-warning mr-3 active" @click="toggleFilterModal($event)"><i class="fa fa-filter"></i></button>
                                            <div v-if="showFilterModal" class="po-modal shadow rounded bg-white border position-absolute mt-2 p-2"
                                                style="z-index: 9999; width: 500px; right: 0;">
                                                <!-- Search Box -->
                                                <input type="search" class="form-control form-control-sm mb-2"  v-model.trim="searchText" placeholder="Search Item" />

                                                <!-- Select All -->
                                                <div class="form-check text-left border-top-dashed pl-4">
                                                    <input type="checkbox" class="form-check-input" id="selectAll" :checked="isAllSelected" @change="toggleSelectAll" />
                                                    <label class="form-check-label font-weight-bold text-dark" for="selectAll">Select All</label>
                                                </div>

                                                <!-- PO List -->
                                                <div style="max-height: 200px; overflow-y: auto;">
                                                    <div v-for="bom in filteredItems" :key="bom.filter_key"  class="form-check filter-option text-left pl-4">
                                                        <input type="checkbox" class="form-check-input" :id="'bom_'+bom.filter_key" v-model="selectedItems" :value="bom.filter_key">
                                                        <label class="form-check-label font-weight-bold text-dark" :id="'bom_'+bom.filter_key">{{ bom.filter_name }}</label>
                                                    </div>
                                                </div>

                                                <!-- Close -->
                                                <div class="text-right mt-2 border-top-dashed pt-2">
                                                    <button class="btn btn-sm btn-outline-success mr-3" @click="applyFilter"><i class="fa fa-check"></i>Apply</button>
                                                    <button class="btn btn-sm btn-outline-danger" @click="showFilterModal = false"><i class="fa fa-times"></i>Close</button>
                                                </div>
                                            </div>
                                         </div>
                                    </div>
                                    <template v-if="Object.keys(fields).length">
                                        <template v-for="(item,i) in fields.pi_data">
                                            <acc-item v-show="item.checked" :index="i" :item="item" @update:item="fields.pi_data[i] = $event" />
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
            fields:{

            },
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
        };
    },
    created() {
        this.fetchData();
    },
    watch: {
        // filteredItems() {
        //   if (this.selectedItems.length !== this.filteredItems.length) {
        //     this.selectAll = false;
        //   }else{
        //     this.selectAll = true;
        //   }
        // },
        global_bin_id(val)
        {
            this.fields.pi_data.forEach(pi => {
                pi.bin_id = pi.checked ? Number(val) : null;
            });
        }
    },
    computed:{
        filteredItems() {
            if((this.fields.pi_data ?? []).length === 0) return [];
            const text = this.searchText.toLowerCase();
            return this.fields?.pi_data.filter(bom => bom.filter_key && bom.filter_name.toLowerCase().includes(text));
        },
        isAllSelected() {
            return (
                this.filteredItems.length > 0 &&
                this.filteredItems.every(bom =>
                    this.selectedItems.includes(bom.filter_key)
                )
            );
        },
        checkedItems() {
            return this.fields.pi_data
                .map((item, index) => ({ item, index }))
                .filter(x => x.item.checked);
        },

        visibleItems() {
            return this.checkedItems.slice(0, this.visibleCount);
        }
    },
    methods: {
        toggleFilterModal() {
          this.showFilterModal = !this.showFilterModal;
          this.selectedItems = [];
          if(this.showFilterModal)
          {
            this.fields.pi_data.forEach(bom => {
              if(bom.checked)
              {
                this.selectedItems.push(bom.filter_key);
              }
            });
          }
        },
        //Select All PO
        toggleSelectAll() {
            if (this.isAllSelected) {
                // Unselect all visible items
                const keys = this.filteredItems.map(bom => bom.filter_key);
                this.selectedItems = this.selectedItems.filter(
                    key => !keys.includes(key)
                );
            } else {
                // Select all visible items
                const keys = this.filteredItems.map(bom => bom.filter_key);
                this.selectedItems = Array.from(new Set([
                    ...this.selectedItems,
                    ...keys
                ]));
            }
        },

        //Filter PO Wise Data
        applyFilter() {
            this.showFilterModal = false;
            this.fields.pi_data.forEach(bom => {
                bom.checked = this.selectedItems.includes(bom.filter_key) ? true : false;
            });
        },
        async backToDraft()
        {
            if(this.draftBtnLoader) return;
            if(confirm(`Are you sure to return draft stage?`))
            {
                this.draftBtnLoader = true;
                await axios
                    .get(`/store_inventory/initial_inventory/return-to-draft-stage/${this.gate_id}`)
                    .then((response) => {
                        this.draftBtnLoader = false;
                        $.notify(response.data.message,response.data.status);
                        if(response.data.status === 'success')
                        {
                            this.fields.packing_status = 1;
                            this.gate_in_packing_status = 1;
                        }
                    });
            }
        },
        async fetchData()
        {
            await axios
                .get(`/store_inventory/initial_inventory/get_pi_info/${this.gate_id}`)
                .then((response) => {
                    this.loading = false;
                    this.draftBtnLoader = false;
                    let data = response.data;
                    this.gate_in_packing_status = data.gate_in.packing_status;
                    this.fields = {...(data.gate_in||{}),pi_data: data.pi_data || []};
                    const keys = ['shades', 'texes', 'brands', 'tape_colors', 'sizes', 'colors', 'order_wise_po','style_wise_po','countries','uoms','articles','bins','styles','all_colors'];
                    Object.assign(this, Object.fromEntries(keys.map(k => [k, data[k] || []])));
                    this.fields.pi_data.forEach(bom => {
                        if(bom.checked)
                        {
                            this.selectedItems.push(bom.filter_key);
                        }
                    });
                });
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
                        if(!accItem.uom && Number(accItem.total_receive_qty) > 0)
                        {
                            $.notify(`${accItem.order_code} uom is required`,'error');
                            uom_count++;
                        }
                        if(Number(accItem.total_receive_qty) <= 0)
                        {
                            receive_qty++;
                        }
                        if(type === 2)
                        {
                            if(!accItem.bin_id && Number(accItem.total_receive_qty) > 0)
                            {
                                bin_count++;
                                $.notify(`${accItem.order_code} bin is required`,'error');
                            }
                        }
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
                this.fields.pi_data = this.fields.pi_data.filter(item => item.checked);
                this.btnLoader = true;
                if(parseInt(this.fields.packing_status) > 0)
                {
                    this.fields.packing_status = type;
                    axios
                        .put(`/store_inventory/initial_inventory/${this.fields.id}`,this.fields)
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
                    this.fields.packing_status = type;
                    axios
                        .post("/store_inventory/initial_inventory",this.fields)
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
.cursor-pointer{cursor: pointer;}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
</style>