<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">

        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div v-if="loader" class="modal-content">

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
            <div v-else class="modal-content">
                <div class="modal-header py-1">
                    <div class="col-md-2 text-left d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Challan List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Size Segregate
                        </h5>
                    </div>
                    <div class="col-md-7 text-right">
                        
                    </div>
                    <div class="col-md-3 text-right">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="$emit('hideModal')">
                            <i class="las la-times"></i> Close
                        </button>
                        <!-- <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            @click="save()" :disabled="btnDisable">
                            <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i><i v-else class="las la-check"></i> Save
                        </button> -->
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <form id="sampleModal">
                        <div class="container-fluid">
                            <div class="row">
                                
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="unit" class="select-data" v-model="inputField.unit"
                                            :options="Object.values($parent.attributes.unit)" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..."></v-select>
                                        <label for="unit">Unit</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 pb-1" >
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="buyer" class="select-data" v-model="inputField.buyer"
                                           :options="Object.values($parent.attributes.buyer)" label="label" :reduce="(buyer) => buyer.value"
                                            placeholder="Select Buyer..."></v-select>
                                        <label for="buyer">Buyer</label>
                                    </div>
                                </div>
                                <div class="col-md-2 text-right mb-4">
                                    <a class="btn btn-primary btn-sm" @click="addPo" style="color: white">
                                        <i class="las la-plus-circle"></i> Add PO
                                    </a>
                                </div>
                                
                            </div>
                            
                        </div>
                    </form>
                    <div class="row" v-if="checkedPOs.length > 0">
                        <div class="px-3 w-100 table-responsive"
                            style="max-height: calc(100vh - 345px);">
                            <table class="table table-sm table-bordered table-hover">
                                <thead>
                                    <tr class="sticky-top">
                                        <th class="bg-primary">Serial</th>
                                        <!-- <th class="bg-primary">Style</th> -->
                                        <!-- <th class="bg-primary">Order</th> -->
                                        <th class="bg-primary" style="width: 95px">PO</th>
                                        <th class="bg-primary">Color</th>
                                        <th class="bg-primary">Po Qty</th>
                                        <th class="bg-primary" style="width: 82px">Size</th>
                                        <th class="bg-primary">Size Qty.</th>
                                        <th class="bg-primary">Prod Qty</th>
                                        <th class="bg-primary">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Loop through only CHECKED POs -->
                                    <template v-for="(po, groupIndex) in checkedPOs">
                                        <tr class="sticky-sec bg-active">
                                            <td colspan="8" nowrap><h4>Style: {{ po.stl_no }}, Order: {{ po.order_code }}</h4></td>
                                        </tr>
                                        <tr v-for="(sizeData, sizeName) in po.sizes" :key="`${groupIndex}_${sizeName}`">

                                            <td class="text-center align-middle">
                                                {{ groupIndex + 1 }}
                                            </td>

                                            <!-- <td class="align-middle text-center font-weight-bold bg-light">
                                                {{ po.stl_no }}
                                            </td>

                                            <td>
                                                {{ po.order_code }}
                                            </td> -->

                                            <td class="text-center">
                                                {{ po.po_no }}
                                            </td>

                                            <td>
                                                {{ po.clr_name }}<br>
                                                <small class="text-muted">{{ po.clr_addt_name || '' }}</small>
                                            </td>

                                            <td class="text-center font-weight-bold text-primary">
                                                {{ po.po_qty }}
                                            </td>

                                            <td class="text-center font-weight-bold">{{ sizeData.mr_product_pallete_name }}</td>
                                            <td class="text-center">{{ sizeData.qty }}</td>
                                            <td>
                                                {{ sizeData.prod_qty }}
                                            </td>
                                            <td nowrap>
                                                <button
                                                    @click="onClickBtn(sizeData, 'decrement')"
                                                    type="button"
                                                    class="btn btn-outline-danger btn-md input-size pull-left"
                                                    :disabled="btnQtyDisable || sizeData.prod_qty <= 0"
                                                    title="Decrease"
                                                  >
                                                    ➖
                                                  </button>

                                                  &nbsp;&nbsp;

                                                  <button
                                                    @click="onClickBtn(sizeData, 'increment')"
                                                    type="button"
                                                    class="btn btn-outline-success btn-md input-size pull-right"
                                                    :disabled="btnQtyDisable"
                                                    title="Increase"
                                                  >
                                                    ➕
                                                  </button>
                                            </td>
                                            
                                        </tr>
                                    </template>

                                    <tr v-if="checkedPOs.length === 0">
                                        <td colspan="10" class="text-center text-muted py-4">
                                            No PO selected yet. Please check POs from the search table above.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="po-modal" v-if="displayPoModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll; z-index:1056" aria-modal="true">
                    <div role="document" class="modal-dialog modal-lg fixed-modal" style="width:100%">
                        <div class="modal-content">
                            <div class="modal-header pb-0">
                                <div class="col-md-5 d-flex pt-0">
                                    <a class="view prev_btn-job" @click="displayPoModal=false" data-toggle="tooltip" data-dismiss="modal"
                                    data-placement="top" title="" data-original-title="Challan List">
                                        <i class="las la-chevron-right"></i>
                                    </a>
                                    
                                    <h4 class="modal-title text-primary ml-2">PO Information</h4>
                                </div>
                                <div class="col-md-7">
                                    
                                </div>

                            </div>
                            <div class="modal-body" style="padding: 0px 5px;position: relative;">
                                <div class="container-fluid">
                                    <div class="col-md-12 pt-3" style="padding-bottom: 60px;">
                                        <div class="row">
                                        </div>

                                        <div class="w-100 table-responsive mt-4" style="height: 500px;">
                                            <table class="table table-bordered table-sm">
                                                <thead>
                                                    <tr>
                                                        <th colspan="2">&nbsp;</th>
                                                        <th><input type="text" v-model="finishInput.style" placeholder="Please enter style"></th>
                                                        <th><input type="text" v-model="finishInput.order" placeholder="Please enter order"></th>
                                                        <th><input type="text" v-model="finishInput.po" placeholder="Please enter po"></th>
                                                        <th><input type="text" v-model="finishInput.color" placeholder="Please enter color"></th>
                                                        <th><button class="btn btn-sm btn-primary" @click="getFinishPo">Search</button></th>
                                                    </tr>
                                                    <tr>
                                                        <th>&nbsp;</th>
                                                        <th>Serial</th>
                                                        <th>Style</th>
                                                        <th>Order</th>
                                                        <th>PO</th>
                                                        <th>Color</th>
                                                        <th>PO Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-for="(row, groupIndex) in poDataForFinishProduction">
                                                        <tr 
                                                            :key="`${groupIndex}`">

                                                            <td class="text-center align-middle">
                                                                <!-- <input type="checkbox" v-model="row.checked" class="form-check-input" /> -->
                                                                <input type="checkbox" v-model="row.checked" :id="'checkbox_'+groupIndex"  style="width:20px; height: 20px;">
                                                            </td>

                                                            <!-- Serial Number -->
                                                            <td class="text-center align-middle">
                                                                {{ groupIndex + 1 }}
                                                            </td>

                                                            <!-- Style – only show once per group -->
                                                            <td class="align-middle text-center font-weight-bold bg-light">
                                                                {{ row.stl_no }}
                                                            </td>

                                                            <!-- Order -->
                                                            <td class="align-middle">
                                                                {{ row.order_code }}
                                                            </td>

                                                            <!-- PO -->
                                                            <td class="align-middle text-center">
                                                                {{ row.po_no }}
                                                            </td>

                                                            <!-- Color -->
                                                            <td class="align-middle">
                                                                {{ row.clr_name }}
                                                                <br><small class="text-muted">{{ row.clr_addt_name || '' }}</small>
                                                            </td>

                                                            <!-- PO Qty -->
                                                            <td class="align-middle text-center font-weight-bold text-primary">
                                                                {{ row.po_qty }}
                                                            </td>
                                                        </tr>
                                                    </template>

                                                    <!-- Empty State -->
                                                    <tr v-if="!poDataForFinishProduction || poDataForFinishProduction.length === 0">
                                                        <td colspan="9" class="text-center text-muted py-4">No data available</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-12"  style=" position: fixed;bottom: 0;left: 0;width: 100%;text-align: right;background: white;">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="displayPoModal=false">
                                            <i class="fa fa-times-circle"></i> Close
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm text-white" @click="displayPoModal=false">
                                            <i class="fa fa-check-circle"></i> Done
                                        </button>
                                    </div>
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
import moment from 'moment-timezone';
export default {
    name: "PoProcessed",
    props: ["data"],
    data() {
        return {
            displayPoModal: false,
            poDataForFinishProduction: [],
            loader: true,
            btnLoader: false,
            btnDisable: false,
            btnQtyDisable: false,
            transports: [],
            transports_sl: [],
            resultData: null,
            finishInput: {
                style: null,
                order: null,
                po: null,
                color: null,
            },
            inputField: {
                unit: null,
                buyer: null,
            },
            poLoader: false,
            dialog: false,
            order: [],
            selectedOrder: [],
            cat_item: [],
            filter_po_no: "",
            search_po_no: "",
            search_style_no: "",
            search_clr: "",
            po_data:[],
            check_all:false
        };
    },
    created() {
        this.loader = false;
    },
    computed: {
        filteredPoData: function () {
            let filteredPo = this.order;
            return filteredPo;
        },
        checkedPOs() {
            return this.poDataForFinishProduction.filter(po => po.checked);
        }
    },
    methods: {
        /*checkAll()
        {
            this.check_all = !this.check_all;
            if(this.check_all)
            {
                this.filteredPoData.forEach(item => {
                    if(!item.check)
                    {
                        item.check = true;
                        this.inputField.order.push(item);
                    }
                });
            }else{
                let po_list = this.inputField.order.filter(o => !this.filteredPoData.some(data => data.po_id === o.po_id && data.check === true));
                this.inputField.order = [];
                this.inputField.order = po_list;
                this.filteredPoData.forEach(item => {
                    item.check = false;
                });
            }
        },
        toggleChk(order) {
            let index = this.selectedOrder.findIndex(odr => {
                return odr.po_id == order.po_id
            })

            if (index > -1) {
                this.selectedOrder.splice(index, 1);
                this.inputField.order.splice(index, 1);
            } else {
                order.check = true;
                this.selectedOrder.push(order);
                this.inputField.order.push(order);
            }
        },*/
        getFinishPo() {
            axios.get('/production/newchallan/get-po-details', { 
                params: {
                ...this.inputField,
                ...this.finishInput
                }
            })
            .then(res => {
                const newPOs = res.data;

                const checkedPoIds = this.poDataForFinishProduction
                .filter(row => row.checked)
                .map(row => row.po_id);

                this.poDataForFinishProduction = newPOs.map(po => {
                // Keep checked state across searches
                const wasChecked = checkedPoIds.includes(po.po_id);
                
                // Make each size reactive + add line_id & prod_qty
                const reactiveSizes = {};
                Object.entries(po.sizes).forEach(([sizeName, sizeObj]) => {
                    reactiveSizes[sizeName] = {
                    ...sizeObj,
                    line_id: null,      // for v-select
                    prod_qty: ''        // for input
                    };
                    // Make it reactive
                    this.$set(po.sizes, sizeName, reactiveSizes[sizeName]);
                });

                // Ensure checked is reactive
                this.$set(po, 'checked', wasChecked);

                return po;
                });
            })
            .catch(err => {
                console.log(err);
                this.$toast.error("Failed to load POs");
            });
        },
        addPo() {
            this.displayPoModal = true;

            this.getFinishPo();
        },

        done() {
            this.dialog = false;
        },
        
        dateFormat(value)
        {
            return moment(value).format('DD-MMM-YYYY');
        },
        async onClickBtn(sizeData, type) {
          if (this.btnQtyDisable) return;

          const currentQty = Number(sizeData.prod_qty) || 0;
          const delta = type === 'increment' ? 1 : -1;
          const newQty = currentQty + delta;

          // Prevent negative qty
          if (newQty < 0) {
            $.notify('Quantity cannot be negative', 'error');
            return;
          }

          const payload = {
            po_id: sizeData.po_id,
            size_id: sizeData.size_id,
            qty: newQty
          };

          try {
            this.btnQtyDisable = true;
            $('.app-loader').show();

            const { data } = await axios.post(
              "/production/challan/po-size-qty-update",
              payload
            );

            $.notify(data.message, data.type);

            if (data.type === "success") {
              sizeData.prod_qty = newQty;
            }

          } catch (error) {
            console.error(error);
            $.notify('Something went wrong', 'error');
          } finally {
            this.btnQtyDisable = false;
            $('.app-loader').hide();
          }
        }

    },
};
</script>

<style scoped>
.remarks {
    border-radius: 6px !important;
    border: 1px solid #d7dbda !important;
    height: 35px;
    border-color: #d7dbda !important;
}
.sticky-top{
    z-index: 999 !important;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    /* display: flex;
    align-items: flex-start;
    justify-content: space-between; */
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}

.form-control {
    height: 35px !important;
    width: 100% !important;
}

.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}

.sticky-head2 {
    position:sticky;
    top: 42px;
    background: white;
}
.input-size{
    font-size: 22px;
    padding: 10px 17px;
}
.sticky-sec{
    position: sticky;
    top: 30px;
    z-index: 1020;
    background: #d0d0d0;
}
</style>
