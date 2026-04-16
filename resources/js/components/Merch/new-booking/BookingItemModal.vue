<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content" style="overflow: hidden;">
                <div class="modal-header pb-1 d-flex">
                    <div class="col-md-3 d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title=""
                            data-original-title="Back">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Booking Item
                        </h5>
                    </div>
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="form-group custom-label mb-0" v-if="checkThreadItemSelected">
                                    <label class="font-weight-bold main-label" style="color: black !important;">Thread Library Type</label>

                                    <div class="col-xs-12 mt-2">
                                        <div class="switch">
                                        <template v-for="(item, i) in thread_library_types">
                                            <input
                                            class="switch-input"
                                            type="radio"
                                            name="thread_library_type"
                                            :id="'thread_switch_' + i"
                                            v-model="$parent.fields.thread_library_type"
                                            :value="item.value"
                                            />
                                            <label
                                            class="switch-label"
                                            :for="'thread_switch_' + i"
                                            :class="'switch-label-' + item.classKey"
                                            >
                                            {{ item.key }}
                                            </label>
                                        </template>
                                        <span class="switch-selector"></span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-2 text-right">
                                <button type="button" class="btn btn-md btn-outline-success" :disabled="confirmBtnLoader" @click="confirmItem()"><i  class="fa " :class="confirmBtnLoader ? 'fa-spinner fa-spin' : 'fa-check-circle'"></i>Confirm</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding: 10px 0 0 0;">
                    <div class="col-md-12" v-if="error_msg.length">
                        <ol class="pl-4">
                            <li v-for="(msg,i) in error_msg" class="text-danger font-weight-bold"> {{ msg }}</li>
                        </ol>
                    </div>
                    <div class="col-md-12" style="height: calc(100vh - 100px);overflow: scroll;">
                        <table class="table table-bordered table-sm w-100 itemTable">
                            <thead class="bg-primary">
                                <tr class="text-center sticky-head">
                                    <th>
                                        <div class="form-check form-check-inline">
                                        <input class="form-check-input checkbox" type="checkbox" id="check_all" v-model="check_all" @change="checkAll()">
                                        <label class="form-check-label" for="check_all"></label>
                                        </div>
                                    </th>
                                    <th>Order No.</th>
                                    <th>Del. Date</th>
                                    <th>Style No.</th>
                                    <th>Season</th>
                                    <th>Item</th>
                                    <th>Supplier</th>
                                    <th>Article</th>
                                    <th>Depends On</th>
                                    <th>Unit Cons.</th>
                                    <th>CAD Cons.</th>
                                    <th>UOM</th>
                                    <th>Garments Qty</th>
                                    <th>Required Qty</th>
                                    <th>Booked Qty</th>
                                    <th>Balance Qty</th>
                                    <th>Unit Price ($)</th>
                                    <th>Sales Contract</th>
                                    <th>Order Type</th>
                                </tr>
                                <tr class="sticky-head2">
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="resetFilter()"><i class="fa fa-undo"></i></button>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" v-model="search.order_code"
                                            placeholder="Search...">
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group column-hide-show" role="group">
                                            <a id="per-page-dropdown" type="button"
                                                class="dropdown-toggle bg-white text-custom" data-toggle="dropdown"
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
                                    <td>
                                        <input type="text" class="form-control form-control-sm" v-model="search.stl_no"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" v-model="search.se_name"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" v-model="search.item"
                                            placeholder="Search...">
                                    </td>
                                    <td></td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" v-model="search.art_name"
                                            placeholder="Search...">
                                    </td>
                                    <td colspan="4"></td>
                                    <td class="font-weight-bold text-center text-black">{{ total_garments_qty }}</td>
                                    <td class="font-weight-bold text-center text-black">{{ total_required_qty }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" v-model="search.lc_contract_no"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" v-model="search.order_type_data"
                                            placeholder="Search...">
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <template v-if="tableLoader">
                                    <tr>
                                        <td class="text-center" colspan="17"><i
                                                class="fa fa-spinner fa-spin fa-2x text-primary"></i></td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr v-for="(item,i) in bookingItem" :key="i" class="text-center" :class="selectBomIds.includes(item.bom_id) ? 'table-success' : ''">
                                        <td>
                                            <div class="form-check form-check-inline">
                                            <input class="form-check-input checkbox" type="checkbox" :id="`bom_id_${i}`" v-model="selectBomIds" :value="item.bom_id">
                                            <label class="form-check-label" :for="`bom_id_${i}`"></label>
                                            </div>
                                        </td>
                                        <td>{{ item.order_code }}</td>
                                        <td>{{ dateFormat(item.order_delivery_date) }}</td>
                                        <td :title="item.stl_no">{{ item.stl_no }}</td>
                                        <td>{{ item.se_name }}</td>
                                        <td>{{ item.item }}</td>
                                        <td :title="$parent.suppliers[item.sup_id]?.name">{{ $parent.suppliers[item.sup_id]?.name }}</td>
                                        <td>{{ item.art_name ?? 'N/A' }}</td>
                                        <td>{{ dependsOn(item.depends_on) }}</td>
                                        <td>{{ item.unit_consumption }}</td>
                                        <td 
                                          :class="{ 'bg-danger': item.mr_cat_item_mcat_id == '1' && Number(item.cad_consumption || 0) === 0 }"
                                        >
                                          {{ Number(item.cad_consumption || 0).toFixed(2) }}
                                        </td>
                                        <td>{{ item.costing_uom }}</td>
                                        <td>{{ item.order_qty }}</td>
                                        <td>{{ item.required_qty }}</td>
                                        <td>{{ item.item_booked_qty }}</td>
                                        <td>{{ (Number(item.required_qty || 0) - Number(item.item_booked_qty ||0)).toFixed(2) }}</td>
                                        <td>{{ item.unit_price }}</td>
                                        <td>{{ item.lc_contract_no }}</td>
                                        <td><span :class="order_type_badge[item.order_type_data]">{{ item.order_type_data }}</span></td>
                                    </tr>
                                    <tr v-if="bookingItem.length == 0">
                                        <td colspan="18" class="text-center"><h4>No data found!</h4></td>
                                    </tr>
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
import moment from 'moment-timezone';

export default {
    name:"BookingItemModal",
    data() {
        return {
            tableLoader:false,
            confirmBtnLoader:false,
            zipper_library_types:[{key:'PO Wise',value:1},{key:'All',value:2}],
            thread_library_types:[{ key: 'Custom Library', value: 1, classKey: 'y' },{ key: 'Manual', value: 2, classKey: 'i' },{ key: 'IE Library', value: 3, classKey: 'n' }],
            order_items:[],
            selectBomIds:[],
            check_all:false,
            search:{
                order_code:null,
                from_date:null,
                to_date:null,
                stl_no:null,
                se_name:null,
                item:null,
                art_name:null,
                lc_contract_no:null,
                order_type_data:null,
            },
            dependencyColumn: {
            	'1': 'Color',
            	'2': 'Size',
            	'3': 'Color & Size',
            	'4': 'Country',
            	'5': 'PO & Color & Size',
            	'6': 'Waist Wise',
                '7': 'PO No',
                '8': 'PO',
                '9': 'Custom',
            	'0': 'None',
            },
            
            order_type_badge:{
                "Bulk":"badge badge-primary",
                "Sample":"badge badge-warning",
                "Bulk & Sample":"badge badge-success",
                "SMS":"badge badge-danger",
            },
            error_msg:[]
        }
    },
    created() {
        this.selectBomIds = this.$parent.fields.items.length ? this.$parent.fields.items.map(item => item.bom_id) : [];
        this.bookingItemFilter();
    },
    computed:
    {
        total_garments_qty()
        {
            return this.order_items.filter(item => this.selectBomIds.includes(item.bom_id)).reduce((total,{garments_qty}) => parseFloat(total)+parseFloat(garments_qty||0),0);
        },
        total_required_qty()
        {
            return this.order_items.filter(item => this.selectBomIds.includes(item.bom_id)).reduce((total,{required_qty}) => parseFloat(total)+parseFloat(required_qty||0),0).toFixed(4);
        },
        checkThreadItemSelected()
        {
            return this.order_items
            .filter(item => this.selectBomIds.includes(item.bom_id))
            .some(item => this.$parent.threadItemIds.includes(Number(item.mr_cat_item_id)));
        },
        checkZipperItemSelected()
        {
           return this.order_items
            .filter(item => this.selectBomIds.includes(item.bom_id))
            .some(item => this.$parent.zipperItemIds.includes(Number(item.mr_cat_item_id)));
        },
        bookingItem()
        {
            let list = JSON.parse(JSON.stringify(Object.values(this.order_items)));
            if(list.length === 0) return [];
            list = list.filter(item => {
                return Object.entries(this.search).every(([key, conditionValue]) => {
                    if ([  'from_date', 'to_date'].includes(key)) return true;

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
                    const dates = (item.order_delivery_date || '').split(',').map(d => new Date(d.trim()));
                    return dates.some(date => (!start || date >= start) && (!end || date <= end));
                });
            }
            return list;
        }
    },
    methods: {
        dependsOn(depends_on)
        {
            if (!depends_on) return 'N/A';
            return depends_on
                .toString()                // ensure string
                .split(',')                // explode
                .map(k => this.dependencyColumn[k]?.trim())
                .filter(Boolean)           // remove undefined/null
                .join(' & ');
        },
        dateFormat(value)
        {
            return value ? moment(value).format('DD-MMM-YYYY') : null;
        },
        async bookingItemFilter()
        {
            const inputs = JSON.parse(JSON.stringify(this.$parent.fields));
            delete inputs.items;
            this.tableLoader = true;
            await axios.get('/merch/new-booking/order-wise-item-list', {
                params: inputs,
            })
            .then(response => {
                this.tableLoader = false;
                this.order_items = response.data;
            })
            .catch(error => {
                this.tableLoader = false;
                console.log(error);
            })
        },
        resetFilter()
        {
            this.search = {
                order_code:null,
                from_date:null,
                to_date:null,
                stl_no:null,
                se_name:null,
                item:null,
                art_name:null,
                lc_contract_no:null,
                order_type_data:null,
            };
        },
        checkAll()
        {
            this.selectBomIds = this.check_all ? this.bookingItem.map(item => item.bom_id) : [];
        },
        async confirmItem()
        {
            if(this.confirmBtnLoader) return;
            if(!this.selectBomIds.length) return $.notify("Please choose any item","warning");

            const selectedBomIds = new Set(this.selectBomIds);
            const alreadySelected = new Set(this.$parent.fields.items.map(item => item.bom_id));

            const new_items = this.order_items.filter(
                item => selectedBomIds.has(item.bom_id) && !alreadySelected.has(item.bom_id)
            );

            this.error_msg = [];
            this.confirmBtnLoader = true;
            await axios.post('/merch/new-booking/generate-item-booking-data', {
                items:new_items,
                unit_id:this.$parent.fields.unit_id,
                buyer_id:this.$parent.fields.mr_buyer_b_id,
                supplier_id:this.$parent.fields.booking_supplier_id,
                thread_library_type:this.$parent.fields.thread_library_type,
            })
            .then(response => {
                this.confirmBtnLoader = false;
                if(response.data.status === 'success')
                {
                    if(response.data.items.length > 0)
                    {
                        response.data.items.forEach(item => {
                            this.$parent.fields.items.push(item);
                        });
                    }
                    // this.$parent.articles = response.data.articles;
                    this.$parent.tape_colors = {...this.$parent.tape_colors, ...response.data.tape_colors};
                    this.$parent.article_measurements = {...this.$parent.article_measurements, ...response.data.article_measurements};
                    this.$parent.shades = {...this.$parent.shades, ...response.data.shades};
                    this.$parent.brands = {...this.$parent.brands, ...response.data.brands};
                    this.$parent.texes = {...this.$parent.texes, ...response.data.texes};
                    if(!this.$parent.fields.notify_unit_id)
                    {
                         this.$parent.fields.notify_unit_id = this.$parent.fields.unit_id;
                    }
                   
                    // if(Object.values(this.$parent.buyer_items).length === 0)
                    // {
                    //     this.$parent.buyer_items = response.data.buyer_items;
                    // }
                    if (response.data.zipper_booked_data && Object.keys(response.data.zipper_booked_data).length > 0)
                    {
                        this.$parent.zipper_booked_data = {
                            ...this.$parent.zipper_booked_data,
                            ...response.data.zipper_booked_data
                        };

                    }
                    // if (response.data.other_items_booked_data && Object.keys(response.data.other_items_booked_data).length > 0)
                    // {
                    //     this.$parent.other_items_booked_data = {
                    //         ...this.$parent.other_items_booked_data,
                    //         ...response.data.other_items_booked_data
                    //     };

                    // }
                    
                    this.$emit('hideModal');
                }else{
                    this.error_msg = response.data.message;
                }
            })
            .catch(error => {
                this.confirmBtnLoader = false;
                console.log(error);
            });
        }
    },
}
</script>
<style scoped>
.itemTable th{white-space: nowrap;}
.itemTable tbody td{
    white-space: nowrap;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
}
.itemTable tbody td:nth-child(15) {
  white-space: nowrap;
  max-width: none;
  overflow: visible;
  text-overflow: unset;
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 9999;
    background: #0baabc;
    
}
.sticky-head2{
    position: sticky;
    top: 33px;
    background: white;
    z-index: 9999;
    box-shadow: 0px 1px 10px 0px rgba(0, 0, 0, 0.2);
}
.modal-header{
    position: sticky;
    top: 0;
    z-index: 99999;
    background: white;
}
.form-control-sm {
    height: 30px !important;
    line-height: 30px !important;
}
.sticky-head2 .form-control-sm{
    min-width: 60px !important;
}
.form-check-inline{margin-right: 0 !important;}
table th input[type="checkbox"]
{
    height:20px !important;
}

.custom-section{
    border: 1px solid rgb(209, 209, 209);
    padding: 4px 5px;
    border-radius: 5px;
    display: flex;
    align-items: center;
}

.switch {
    position: relative;
    height: 25px;
    width: 300px;
    margin: 0px auto;
    background: #efeeee;
    border-radius: 32px;
}
.switch-label {
  font-weight: bold;
  position: relative;
  z-index: 2;
  float: left;
  width: 100px;
  line-height: 25px;
  font-size: 10px;
  color: #000;
  text-align: center;
  cursor: pointer;
}
.switch-input {
  display: none;
}
.switch-input:checked + .switch-label {
  color: #fff;
  transition: 0.15s ease-out;
  transition-property: color, text-shadow;
}
.switch-input:checked + .switch-label-y ~ .switch-selector {
  transform: translateX(0%);
  background-color: #1ab394;
}
.switch-input:checked + .switch-label-i ~ .switch-selector {
  transform: translateX(100%);
  background-color: #f8ac59;
}
.switch-input:checked + .switch-label-n ~ .switch-selector {
  transform: translateX(200%);
  background-color: #ed5565;
}
.switch-selector {
  position: absolute;
  z-index: 1;
  top: 0;
  left: 0;
  display: block;
  width: 100px;
  height: 25px;
  border-radius: 32px;
  background-color: #1ab394;
  transition: all 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28);
}

.custom-label label.main-label{
    position: absolute;
    cursor: text;
    line-height: 1;
    padding: 0 1px;
    color: black !important;
    top: -10px !important;
    left: 45% !important;
}
</style>