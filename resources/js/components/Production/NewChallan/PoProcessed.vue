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
                        
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <div id="sampleModal">
                        <div class="container-fluid">
                            <div class="row">
                                
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="unit" class="select-data" v-model="inputField.unit"
                                            :options="Object.values($parent.attributes.prod_unit)" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..." @input="loadUnitBuyer()"></v-select>
                                        <label for="unit">Unit</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 pb-1" >
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="buyer" class="select-data" v-model="inputField.buyer"
                                           :options="Object.values($parent.attributes.buyer)" label="label" :reduce="(buyer) => buyer.value"
                                            placeholder="Select Buyer..." @input="onChangeBuyer()"></v-select>
                                        <label for="buyer">Buyer</label>
                                    </div>
                                </div>

                                <div class="col-md-2 text-right">
                                    <a class="btn btn-primary btn-sm" @click="addPo" style="color: white">
                                        <i class="las la-plus-circle"></i> Add PO
                                    </a>
                                </div>
                            </div>
                            <hr>
                            <template v-if="buyerListFlag">
                                <div class="panel panel-info border-panel" v-if="inputField.unit != null">
                                    <div class="panel-heading">Buyer List</div>
                                    <div class="panel-body p-1">
                                        <template v-for="(buyer, i) in buyerList">
                                            <div class="nav-year nowrap" :class="inputField.buyer == i?'nav-year-active':'nav-year'" @click="onClickBuyer(i)">
                                                <a style="text-wrap: auto; cursor: pointer;">
                                                    {{ buyer.length > 30 ? buyer.slice(0, 30) + '…' : buyer }}
                                                    <!-- {{ buyer }} -->
                                                </a>
                                            </div>
                                        </template>
                                    </div>
                                </div>    
                            </template>
                        </div>
                    </div>
                    <div class="row" v-if="checkedPOs.length > 0">
                        <hr>
                        <div class="w-100 text-center">
                            <div v-for="(po, i) in checkedPOs" class="nav-year nowrap mr-0" :class="po.po_id == selectedPo?'nav-year-active':'nav-year'" @click="onClickSelected(po)" style="width: 200px">
                                <a style="text-wrap: auto; cursor: pointer;">
                                    {{ po.po_no }} <br> {{ po.clr_name }}
                                </a>
                            </div>
                        </div>
                        <hr>
                        <template v-if="po.po_id == selectedPo"  v-for="(po, groupIndex) in checkedPOs">
                            <div class="row pl-2 pr-2">
                                <div class="col">
                                    <h4>
                                        Style: <b class="fz-15">{{ po.stl_no }}</b>, Order: <b class="fz-15">{{ po.order_code }}</b>, PO: <b class="fz-15">{{ po.po_no }}</b>,
                                        Color: <b class="fz-15">{{ po.clr_name }}(<small class="text-muted">{{ po.clr_addt_name || '' }}</small>)</b>,
                                        PO Qty: <b class="fz-15">{{ po.po_qty }}</b>,
                                        PO Type: <b class="fz-15">{{ po.po_type }}</b>,
                                    </h4>
                                </div>
                            </div>  
                            <hr>
                            <div class="px-3 w-100 table-responsive" style="max-height: calc(100vh - 345px);">
                                <table class="table table-sm table-bordered table-hover">
                                    <thead>
                                        <tr class="sticky-top text-center">
                                            <th class="bg-primary">Serial</th>
                                            <th class="bg-primary">Size</th>
                                            <th class="bg-primary">Size Qty.</th>
                                            <!-- <th class="bg-primary">Prod Qty</th> -->
                                            <th class="bg-primary">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(sizeData, sizeName) in po.sizes" :key="`${groupIndex}_${sizeName}`">
                                            <td class="text-center align-middle">
                                                {{ groupIndex + 1 }}
                                            </td>
                                            <td class="text-center font-weight-bold fz-25">{{ sizeData.mr_product_pallete_name }}</td>
                                            <td class="text-center">{{ sizeData.qty }}</td>
                                            <td nowrap class="text-center">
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
                                                  <span class="fz-25 fwb">{{ sizeData.prod_qty || 0 }}</span>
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
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                </div>

                <div id="po-modal" v-if="displayPoModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll; z-index:1056" aria-modal="true">
                    <div role="document" class="modal-dialog modal-lg fixed-modal" style="width:100%">
                        <div class="modal-content">
                            <div class="modal-header pb-0">
                                <div class="col-md-5 d-flex pt-0">
                                    <a class="view prev_btn-job" @click="displayPoModal=false; buyerListFlag=true;" data-toggle="tooltip" data-dismiss="modal"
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
                                                    <tr class="sticky-top table-white">
                                                        <th colspan="2">&nbsp;</th>
                                                        <th><input type="text" v-model="finishInput.style" placeholder="Please enter style"></th>
                                                        <th><input type="text" v-model="finishInput.order" placeholder="Please enter order"></th>
                                                        <th></th>
                                                        <th><input type="text" v-model="finishInput.po" placeholder="Please enter po"></th>
                                                        <th><input type="text" v-model="finishInput.color" placeholder="Please enter color"></th>
                                                        <th><button class="btn btn-sm btn-primary" @click="getFinishPo"><i class="fa fa-search"></i> Search</button></th>
                                                    </tr>
                                                    <tr class="text-center sticky-sec table-info">
                                                        <th>&nbsp;</th>
                                                        <th>Serial</th>
                                                        <th>Style</th>
                                                        <th>Order</th>
                                                        <th>PO Type</th>
                                                        <th>PO</th>
                                                        <th>Color</th>
                                                        <th>PO Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="dataLoading">
                                                        <tr>
                                                            <td colspan="8" class="text-center text-muted py-4"><h4>Loading...</h4></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <template v-for="(row, groupIndex) in poDataForFinishProduction">
                                                            <tr :key="`${groupIndex}`">

                                                                <td class="text-center align-middle" style="padding: 5px 12px;">
                                                                    <!-- <input type="checkbox" v-model="row.checked" class="form-check-input" /> -->
                                                                    <input type="checkbox" v-model="row.checked" :id="'checkbox_'+groupIndex" @change="onChangeChecked(row)" style="width:25px; height: 25px;">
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
                                                                <td class="align-middle">
                                                                    {{ row.po_type }}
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
                                                                <td class="align-middle text-center font-weight-bold">
                                                                    {{ row.po_qty }}
                                                                </td>
                                                            </tr>
                                                        </template>

                                                        <!-- Empty State -->
                                                        <tr v-if="!poDataForFinishProduction || poDataForFinishProduction.length === 0">
                                                            <td colspan="9" class="text-center text-muted py-4">No data available</td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-12"  style=" position: fixed;bottom: 0;left: 0;width: 100%;text-align: right;background: white;">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="displayPoModal=false">
                                            <i class="fa fa-times-circle"></i> Close
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm text-white" @click="onClickSubmit">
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
            dataLoading: false,
            btnDisable: false,
            btnQtyDisable: false,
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
            selectedPo:null,
            buyerList: [],
            buyerListFlag: false,
            dialog: false,
            order: [],
            checkedPOs: []
        };
    },
    created() {
        this.loader = false;

        if(this.$parent.attributes.user_unit_id != null) {
            this.inputField.unit = parseInt(this.$parent.attributes.user_unit_id);
            this.loadUnitBuyer();
        }
    },
    computed: {
        filteredPoData: function () {
            let filteredPo = this.order;
            return filteredPo;
        },
        // checkedPOs() {
        //     return this.poDataForFinishProduction.filter(po => po.checked);
        // }
    },
    methods: {
        loadUnitBuyer() {
            this.loader = true;
            axios.get('/production/newchallan/get-buyer-details', { 
                params: {
                ...this.inputField
                }
            })
            .then(response => {
                if(response.data.type === 'success') {
                    this.buyerList = response.data.data;
                    this.loader = false;
                    this.buyerListFlag = true;
                }
            })
            .catch(err => {
                console.log(err);
                this.$toast.error("Failed to load buyer");
            });
        },
        onChangeBuyer() {
            this.onClickBuyer(this.inputField.buyer);
        },
        onClickBuyer(buyer) {
            this.inputField.buyer = buyer;
            this.checkedPOs = [];
            this.addPo();
            this.buyerListFlag = false;
        },
        onClickSelected(po) {
            this.selectedPo = po.po_id;
        },
        getFinishPo() {
            this.dataLoading = true;
            axios.get('/production/newchallan/get-buyer-po-details', { 
                params: {
                ...this.inputField,
                ...this.finishInput
                }
            })
            .then(res => {
                const newPOs = res.data;

                const checkedPoIds = new Set(
                  this.checkedPOs.map(po => po.po_id)
                );

                this.poDataForFinishProduction = newPOs.map(po => {
                  this.$set(po, 'checked', checkedPoIds.has(po.po_id));
                  return po;
                });
                this.dataLoading = false;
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
        onChangeChecked(row) {
          if (row.checked) {
            if (!this.checkedPOs.some(po => po.po_id === row.po_id)) {
              this.checkedPOs.push(row);
            }
          } else {
            this.checkedPOs = this.checkedPOs.filter(
              po => po.po_id !== row.po_id
            );

            // Auto clear selected PO
            if (this.selectedPo === row.po_id) {
              this.selectedPo = this.checkedPOs[0]?.po_id ?? null;
            }
          }
        },
        
        onClickSubmit() {
            this.displayPoModal = false;
            this.selectedPo = this.checkedPOs.length
                ? this.checkedPOs[0].po_id
                : null;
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
    top: 35px;
    z-index: 1020;
    background: #d0d0d0;
}
.nav-year{
    width: 125px;
    text-align: center;
    margin: 10px 14px;
    padding: 6px;
    min-height: 55px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 17px;
}


.nav-year-active {
    background: #0db5c8;
    background: -moz-linear-gradient(left,#0db5c8 0,#089bab 100%);
    background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
    background: -webkit-linear-gradient(left, #0db5c8 0, #089bab 100%);
    background: -o-linear-gradient(left,#0db5c8 0,#089bab 100%);
    background: -ms-linear-gradient(left,#0db5c8 0,#089bab 100%);
    background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
    color: #fff !important;
}
.table-white{
    background: #fff;
}
.fz-25 {
    font-size: 25px;
}
.fz-15 {
    font-size: 15px;
}
</style>
