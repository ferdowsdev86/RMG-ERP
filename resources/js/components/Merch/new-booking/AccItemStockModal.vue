<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content" style="overflow: hidden;">
                <div class="modal-header pb-1 d-flex justify-content-start">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title=""
                            data-original-title="Back">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize font-weight-bold" id="modal-title-right">
                            Stock List
                        </h5>
                </div>
                <div class="modal-body" style="padding: 10px 0 0 0;">
                    <div class="col-md-12" style="height: calc(100vh - 100px);overflow: scroll;">
                        <table class="table table-bordered table-sm table-head w-100 itemTable">
                        <thead>
                            <tr class="text-center">
                                <th class="bg-primary text-white">Sl</th>
                                <th class="bg-primary text-white">Item</th>
                                <th class="bg-primary text-white">Shade</th>
                                <th class="bg-primary text-white">Brand</th>
                                <th class="bg-primary text-white">Tex</th>
                                <th class="bg-primary text-white">Length</th>
                                <th class="bg-primary text-white">Type</th>
                                <th class="bg-primary text-white">UOM</th>
                                <th class="bg-primary text-white">Stock Qty</th>
                            </tr>
                            <tr>
                               <td class="text-right"><button type="button" class="btn btn-sm btn-outline-danger"
                                        @click="resetSearch()"><i class="fa fa-undo"></i></button></td>
                                
                                <td><input type="text" v-model="search_params.item_name" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.shade_name" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.thread_brand" class="form-control" /></td>
                                <td><input type="text" v-model="search_params.tex_name" class="form-control" /></td>
                                <td></td>
                                <td><input type="text" v-model="search_params.tex_type" class="form-control" /></td>
                                <td></td>
                                <td class="text-right font-weight-bold"><b>{{totalStockQty }}</b></td>
                            </tr>
                        </thead>
                        <tbody>
                                <template v-if="stockList.length > 0">
                                    <tr v-for="(stock, i) in stockList" :key="i">
                                        <td class="text-center">{{ i + 1 }}</td>
                                        <td class="text-center">{{ stock.item_name }}</td>
                                        <td class="text-center">{{ stock.shade_name }}</td>
                                        <td class="text-center">{{ stock.brand_name }}</td>
                                        <td class="text-center">{{ stock.tex_name }}</td>
                                        <td class="text-center">{{ stock.length }}M</td>
                                        <td class="text-center">{{ stock.tex_type }}</td>
                                        <td class="text-center">CONE</td>
                                        <td class="text-center"> {{ stock.stock_qty }}</td>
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
export default {
    name:"BookingItemModal",
    props:['items'],
    data() {
        return {
            search_params: {
                item_name: null,
                shade_name: null,
                tex_name: null,
                brand_name: null,
                tex_type: null
            },
            stock_data:[]
        }
    },
    created(){
        this.stock_data = this.items;
    },
    computed:
    {
        stockList() {
            let stock = Object.values(this.stock_data).length > 0 ? Object.values(this.stock_data).filter(item => {
                const anyConditionNonEmpty = Object.values(this.search_params).some(
                    value => value && value.trim() !== ''
                );

                if (!anyConditionNonEmpty) return true;

                return Object.entries(this.search_params).every(([key, conditionValue]) => {
                    const itemValue = (item[key] || '').toString().toLowerCase();
                    return conditionValue
                        ? itemValue.includes(conditionValue.toLowerCase().trim())
                        : true;
                });
            }) : [];
            return stock;
        },
        totalStockQty()
        {
            return this.stockList.reduce((total, { stock_qty }) => Number(total)+Number(stock_qty||0),0);
        }
    },
    methods: {
        resetSearch()
        {
            this.search_params =  {
                item_name: null,
                shade_name: null,
                tex_name: null,
                brand_name: null,
                tex_type: null
            };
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