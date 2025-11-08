<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="accordion-title">
                        <div class="row">
                            <div class="col-2 pb-0 pr-0">
                                <span class="header-title"> PO Closing </span>
                            </div>
                            <div class="col-8 pb-0 pr-0">
                                &nbsp;
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <button @click="isNewPoCloseModalOpen = true" type="button" class="btn btn-sm btn-outline-primary float-right" style="margin-right: 20px; margin-bottom: 15px;">Close New PO</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-head"></div>
                    <div class="panel-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Serial</th>
                                    <th>Style</th>
                                    <th>Order</th>
                                    <th>PO</th>
                                    <th>Color</th>
                                    <th>PO Qty</th>
                                    <th>PO Ex Fty</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <div class="animationLoading">
                                        <div id="container-loader">
                                            <div id="one"></div>
                                            <div id="two"></div>
                                            <div id="three"></div>
                                        </div>
                                        <div id="four"></div>
                                        <div id="five"></div>
                                        <div id="six"></div>
                                        <div id="seven"></div>
                                    </div>
                                </template>
                                <template v-else>
                                    <template v-if="data.length > 0">
                                        <tr>
                                            <th>&nbsp;</th>
                                            <th style="position: relative;">
                                                <input style="padding-right: 24px;" type="text" name="style" id="style" v-model="fields.style" class="form-control" @keyup.enter="fields.page = 1; getPoOperationCloses()">
                                                <i v-if="fields.style != null" @click="fields.style = null;fields.page = 1; getPoOperationCloses()" style="position: absolute; top: 15px; right: 15px; font-size: 24px; color: red; background: white; cursor: pointer;" class="las la-times"></i>
                                            </th>
                                            <th style="position: relative;">
                                                <input type="text" name="order" id="order" v-model="fields.order" class="form-control" @keyup.enter="fields.page = 1; getPoOperationCloses()">
                                                <i v-if="fields.order != null" @click="fields.order = null;fields.page = 1; getPoOperationCloses()" style="position: absolute; top: 15px; right: 15px; font-size: 24px; color: red; background: white; cursor: pointer;" class="las la-times"></i>
                                            </th>
                                            <th style="position: relative;">
                                                <input type="text" name="po" id="po" v-model="fields.po" class="form-control" @keyup.enter="fields.page = 1; getPoOperationCloses()">
                                                <i v-if="fields.po != null" @click="fields.po = null;fields.page = 1; getPoOperationCloses()" style="position: absolute; top: 15px; right: 15px; font-size: 24px; color: red; background: white; cursor: pointer;" class="las la-times"></i>
                                            </th>
                                            <th style="position: relative;">
                                                <input type="text" name="color" id="color" v-model="fields.color" class="form-control" @keyup.enter="fields.page = 1; getPoOperationCloses()">
                                                <i v-if="fields.color != null" @click="fields.color = null;fields.page = 1; getPoOperationCloses()" style="position: absolute; top: 15px; right: 15px; font-size: 24px; color: red; background: white; cursor: pointer;" class="las la-times"></i>
                                            </th>
                                            <th></th>
                                            <th colspan="2" style="color: red;">
                                                <template v-if="searching">Searching ...</template>
                                            </th>
                                        </tr>
                                        <template v-for="(d, k) in data">
                                            <tr :key="k">
                                                <td>{{ ((meta.current_page - 1) * meta.per_page) + (k + 1) }}</td>
                                                <td>{{ d.stl_no }}</td>
                                                <td>{{ d.order_code }}</td>
                                                <td>{{ d.po_no }}</td>
                                                <td>{{ d.clr_name }}</td>
                                                <td>{{ d.po_qty }}</td>
                                                <td>{{ d.po_ex_fty }}</td>
                                                <td>
                                                    <ul style="list-style: none; display: inline-flex;">
                                                        <li style="border: 1px solid #a7a6a6; margin-right: 10px;">
                                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                                <img style="height: 30px;" src="/assets/images/operation/cutting-opr-clr.png" alt="cutting"/>
                                                                <!-- <i style="font-size: 20px;" class="las la-cut"></i>: -->
                                                                <label class="custom-checkbox">
                                                                    <input type="checkbox" v-model="d.is_cutting_close" @change="savePoOperationCloses(d, 'cutting')">
                                                                    <span class="checkmark" :class="{ checked: d.is_cutting_close }"></span>
                                                                </label>
                                                            </div>
                                                        </li>
                                                        <li style="border: 1px solid #a7a6a6; margin-right: 10px;">
                                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                                <img style="height: 30px;" src="/assets/images/operation/sewing-opr-clr.png" alt="sewing"/>
                                                                <!-- <i style="font-size: 20px;" class="las la-ruler-combined"></i>: -->
                                                                <label class="custom-checkbox">
                                                                    <input type="checkbox" v-model="d.is_sewing_close" @change="savePoOperationCloses(d, 'sewing')">
                                                                    <span class="checkmark" :class="{ checked: d.is_sewing_close }"></span>
                                                                </label>
                                                            </div>
                                                        </li>
                                                        <li style="border: 1px solid #a7a6a6; margin-right: 10px;">
                                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                                <img style="height: 30px;" src="/assets/images/operation/washing-opr-clr.png" alt="washing"/>
                                                                <!-- <i style="font-size: 20px;" class="las la-tint"></i>: -->
                                                                <label class="custom-checkbox">
                                                                    <input type="checkbox" v-model="d.is_washing_close" @change="savePoOperationCloses(d, 'washing')">
                                                                    <span class="checkmark" :class="{ checked: d.is_washing_close }"></span>
                                                                </label>
                                                            </div>
                                                        </li>
                                                        <li style="border: 1px solid #a7a6a6; margin-right: 10px;">
                                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                                <img style="height: 30px;" src="/assets/images/operation/finishing-opr-clr.png" alt="finishing"/>
                                                                <!-- <i style="font-size: 20px;" class="las la-tshirt"></i>: -->
                                                                <label class="custom-checkbox">
                                                                    <input type="checkbox" v-model="d.is_finishing_close" @change="savePoOperationCloses(d, 'finishing')">
                                                                    <span class="checkmark" :class="{ checked: d.is_finishing_close }"></span>
                                                                </label>
                                                            </div>
                                                        </li>
                                                        <li style="border: 1px solid #a7a6a6;">
                                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                                <img style="height: 30px;" src="/assets/images/operation/packing-opr-clr.png" alt="packing"/>
                                                                <!-- <i style="font-size: 20px;" class="las la-box-open"></i>: -->
                                                                <label class="custom-checkbox">
                                                                    <input type="checkbox" v-model="d.is_packing_close" @change="savePoOperationCloses(d, 'packing')">
                                                                    <span class="checkmark" :class="{ checked: d.is_packing_close }"></span>
                                                                </label>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    
                                                </td>
                                            </tr>
                                        </template>
                                        
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="11" class="text-center">No record found!</td>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table>
                        <!-- <template v-if="closed.length > 0">
                            <button type="button" class="btn btn-sm btn-success pull-right" @click="save()">Save</button>
                        </template> -->
                        <pagination v-if="data.length > 0" v-model="fields.page" :records="meta.total" :per-page="meta.per_page" @paginate="getPoOperationCloses"/>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="isNewPoCloseModalOpen" class="modal fade bd-example-modal-lg show" id="exampleModal" tabindex="-1" aria-modal="true" role="dialog" style="display: block;">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">PO Closing Modal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="isNewPoCloseModalOpen = false"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-horizontal cust-form-elements">
                            <div class="form-group row">
                                <label class="control-label col-sm-2 align-self-center mb-0" for="po_no">PO:</label>
                                <div class="col-sm-10 ">
                                    <input 
                                        v-model="newPo.po"
                                        @keyup.enter="getPoOperationClosingInformation"
                                        type="text" 
                                        style="width: 100%" 
                                        class="form-control my-2" 
                                        id="po_no" 
                                        placeholder="enter po no">
                                    <small><em>After Writting the PO, <span style="font-weight: 700; color: crimson;">Press Enter</span></em></small>
                                </div>
                            </div>
                            <div class="row" v-if="poSelectables.length > 0">
                                <em style="margin-left: 20px; font-weight: 700;">Please Select a PO</em>
                            </div>
                            <div v-if="poSelectables.length > 0" class="row" style="margin: 5px; height: 240px; overflow: auto; scroll-behavior: smooth; background-color: #efefef;">
                                <div :data-po-id="po.id" class="col-md-6 po-card" v-for="(po, p) in poSelectables" :key="p">
                                    <span v-if="po.selected" style="" class="text-success po-selection-badge">
                                        <i style="font-size: 30px;" class="las la-check-circle"></i>
                                    </span>
                                    <span v-else style="color: gray;" class="po-selection-badge">
                                        <i style="font-size: 30px;" class="las la-circle"></i>
                                    </span>
                                    <ul @click="setSelectionOfPo(po)" style="list-style: none; background: white; border: 1px solid #efefef; padding: 5px 10px; border-radius: 5px; cursor: pointer;">
                                        <li><b>Style: </b>{{ po.stl_no }}</li>
                                        <li><b>Order: </b>{{ po.order_code }}</li>
                                        <li><b>PO: </b>{{ po.po_no }}</li>
                                        <li><b>Color: </b>{{ po.clr_name }} | {{ po.clr_addt_name }}</li>
                                        <li><b>PO QTY: </b>{{ po.po_qty }}</li>
                                        <li><b>PO EX FTY: </b>{{ po.po_ex_fty }}</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="form-group row">
                                <table class="table table-borderless">
                                    <tr>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                <img src="/assets/images/operation/cutting-opr-clr.png" alt="cutting"/>
                                                <label class="custom-checkbox-lg">
                                                    <input type="checkbox" v-model="newPo.is_cutting_close">
                                                    <span class="checkmark" :class="{ checked: newPo.is_cutting_close }"></span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                <img src="/assets/images/operation/sewing-opr-clr.png" alt="sewing"/>
                                                <label class="custom-checkbox-lg">
                                                    <input type="checkbox" v-model="newPo.is_sewing_close">
                                                    <span class="checkmark" :class="{ checked: newPo.is_sewing_close }"></span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                <img src="/assets/images/operation/washing-opr-clr.png" alt="washing"/>
                                                <label class="custom-checkbox-lg">
                                                    <input type="checkbox" v-model="newPo.is_washing_close">
                                                    <span class="checkmark" :class="{ checked: newPo.is_washing_close }"></span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                <img src="/assets/images/operation/finishing-opr-clr.png" alt="finishing"/>
                                                <label class="custom-checkbox-lg">
                                                    <input type="checkbox" v-model="newPo.is_finishing_close">
                                                    <span class="checkmark" :class="{ checked: newPo.is_finishing_close }"></span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 6px; padding: 2px;">
                                                <img src="/assets/images/operation/packing-opr-clr.png" alt="packing"/>
                                                <label class="custom-checkbox-lg">
                                                    <input type="checkbox" v-model="newPo.is_packing_close">
                                                    <span class="checkmark" :class="{ checked: newPo.is_packing_close }"></span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                                
                            </div>
                        </div>
                        <hr />
                        <div class="row">
                            <div class="col">
                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" @click="closeModal">Close</button>
                            </div>
                            <div class="col">
                                <button @click="saveSinglePoClosing" type="button" class="btn btn-outline-success">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import Pagination from 'vue-pagination-2';
export default {
    name: "POClosing",
    props: ['attributes'],
    components: { Pagination },
    data() {
        return {
            url: window.location.origin,
            searching: false,
            fields: {
                unit_id: null,
                style: null,
                order: null,
                po: null,
                color: null,
                page: 1,
            },
            data: [],
            links: {},
            meta: {},
            loading: false,
            isNewPoCloseModalOpen: false,
            newPo: {
                po_id: null,
                po: null,
                is_cutting_close: false,
                is_sewing_close: false,
                is_washing_close: false,
                is_finishing_close: false,
                is_packing_close: false
            },
            selectedPo: null,
            poSelectables: [],
        }
    },
    computed: {
        closed() {
            let closed = [];
            this.data.map(d => { 
                // if (d.is_closed == true) {
                    closed.push({
                        po_id: d.po_id,
                        is_closed: d.is_closed,
                        closing_date: d.closing_date
                    })
                // }
            })

            return closed;
        }
    },
    mounted() {
        this.getPoOperationCloses();
    },
    methods: {
        setSelectionOfPo(po) {
            this.poSelectables = this.poSelectables.map(item => {
                item.selected = false;

                return item;
            });

            this.newPo = po;
            let idx = this.poSelectables.findIndex(item => item.po_id == po.po_id);

            console.log(idx)

            if (idx != -1) {
                this.poSelectables[idx].selected = true;
            }
        },
        async getPoOperationClosingInformation() {
            await axios.get(`/production-tracking/get-po-operation-closes/${this.newPo.po}`)
                .then(res => {
                    this.poSelectables = res.data;
                    console.log(res)
                })
                .catch(err => {
                    if (err && err.response && err.response.status && err.response.status == 400) {
                        $.notify(err.response.data.message, 'error');
                    }
                })
        },
        async saveSinglePoClosing() {
            await axios.post('/production-tracking/save-single-po-operation-closes', this.newPo)
                .then(res => {
                    if (res.status == 200 || res.status == 201) {
                        $.notify("Operation Successful!", "success");
                    }
                    this.poSelectables = false;

                    this.newPo = {
                        po_id: null,
                        po: null,
                        is_cutting_close: false,
                        is_sewing_close: false,
                        is_washing_close: false,
                        is_finishing_close: false,
                        is_packing_close: false
                    };

                    this.isNewPoCloseModalOpen = false;

                    // console.log(res.data);
                })
                .catch(err => {
                    if (err && err.response && err.response.status && err.response.status == 400) {
                        $.notify(err.response.data.message, 'error');
                    }
                })
        },

        closeModal() {
            this.poSelectables = false;

            this.newPo = {
                po_id: null,
                po: null,
                is_cutting_close: false,
                is_sewing_close: false,
                is_washing_close: false,
                is_finishing_close: false,
                is_packing_close: false
            };

            this.isNewPoCloseModalOpen = false;
        },
        async getPoOperationCloses() {
            this.searching = true;
            await axios.get('/production-tracking/get-po-operation-closes', {
                params: this.fields
            })
                .then(res => {
                    this.data = res.data.data
                    this.meta = res.data.meta
                    this.links = res.data.links
                })
                .finally(() => {
                    this.searching = false;
                })
        },
        async savePoOperationCloses(data, opr) {
            await axios.patch('/production-tracking/save-po-operation-closes', {
                'data': data,
                'opr': opr
            })
                .then(res => {
                    // console.log(res.data, res.status)
                    // if (res.status == 200) {
                        $.notify("Successful!", 'success');
                    // }
                })
                .catch(err => {
                    if (err && err.response && err.response.status && err.response.status == 400) {
                        $.notify(err.response.data.message, 'error');
                    }
                })
        },
        async getPo() {
            this.loading = true;
            await axios.get('po-closing/list', {
                params: Object.assign(this.fields)
            })
            .then(res => {
                let data = res.data.data;
                // data.map(function (d) {
                //     if (d.is_closed == true) {
                //         this.closed.push(d.po_id);
                //     }
                // });
                this.data = data;
                this.links = res.data.links;
                this.meta = res.data.meta
                this.loading = false;
            })
            .catch(err => {
                console.log(err)
                this.loading = false;
            })
        },

        // async save() {
        //     this.loading = true;

        //     await axios.post('po-closing', {
        //         po_ids: this.closed
        //     })
        //     .then(res => {
        //         if (res.status == 200) {
        //             $.notify(res.data.message, 'success');
                    
        //             this.getPo();
        //         }
        //     })
        //     .catch(err => {
        //         if (err && err.response && err.response.data && err.response.data.message) {
        //             $.notify(err.response.data.message, 'error');
        //             this.loading = false;
        //         }
        //     })
        // }
    }
}
</script>
<style scoped>

.custom-control-label::before {
    height: 34px !important;
    top: 0px !important;
    width: 70px !important;
    border-radius: 20px;
}
.custom-control-label::after {
    width: 25px !important;
    height: 25px !important;
    border-radius: 20px !important;
    top: 4px !important;
    left: 13px !important;
}

.modal-open .apps-modal .modal-dialog {
    max-width: 89%;
    left: 140px;
}

.add-new-line {
    padding-top: 4px !important;
}

.prod-relative {
    position: relative;
}

.prod-relative button {
    position: absolute;
    left: -8px;
    top: 7px;
    color: #089bab;
    cursor: pointer;
}

.table-quick thead tr th {
    position: sticky;
    top: 0;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}

.auto_fixed_sec {
    position: sticky;
    top: 45px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    background: #f9f9f9;
    z-index: 2;
    border-bottom: 1px solid #ccc;
}

.cost_making {
    height: calc(100vh - 305px);
    overflow: auto;
}

th {
    white-space: nowrap !important;
}

td {
    white-space: nowrap !important;
}

.flex-space-between {
    display: flex;
    justify-content: space-between;
}

.flex-space-between>span {
    line-height: 31px;
}
.sticky-head2{
    position: sticky;
    top: 30px;
    background: white;
    z-index: 999;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: white;
    z-index: 999;
}
@media print {
    .pagebreak {
        page-break-before: always !important;
    }
}

.custom-checkbox {
  position: relative;
  top: 5px;
  width: 24px;
  height: 24px;
  border: 2px solid #444;
  cursor: pointer;
  display: inline-block;
}

.custom-checkbox input {
  opacity: 0;
  width: 0;
  height: 0;
  position: absolute;
}

.checkmark {
  width: 100%;
  height: 100%;
  position: relative;
}

.checkmark::after {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: none;
}

.checkmark.checked {
    font-family: 'Line Awesome Free';
    font-weight: 900;
}

.checkmark.checked::after {
  content: "\f00d";
  font-size: 20px;
  color: red;
  display: block;
  line-height: 21px;
  top: 10px;
  right: 10px;
}

.custom-checkbox-lg {
  position: relative;
  top: 5px;
  width: 50px;
  height: 50px;
  border: 2px solid #444;
  cursor: pointer;
  display: inline-block;
}

.custom-checkbox-lg input {
  opacity: 0;
  width: 0;
  height: 0;
  position: absolute;
}

.custom-checkbox-lg > .checkmark {
  width: 100%;
  height: 100%;
  position: relative;
}

.custom-checkbox-lg > .checkmark::after {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: none;
}

.custom-checkbox-lg > .checkmark.checked {
    font-family: 'Line Awesome Free';
    font-weight: 900;
}

.custom-checkbox-lg > .checkmark.checked::after {
  content: "\f00d";
  font-size: 48px;
  color: red;
  display: block;
  line-height: 50px;
  top: 23px;
  right: 0px;
}

.po-card > .po-selection-badge {
    position: absolute; 
    top: 15px; 
    right: 10px;
}

.po-card:last-child > .po-selection-badge {
    position: absolute; 
    top: 15px; 
    right: 25px;
}

</style>
