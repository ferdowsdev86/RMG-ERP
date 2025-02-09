<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-sm right-modal-width" style="max-width: 30%;" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to Foc List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row" v-if="loader">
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
                                <div v-else>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group has-required has-float-label mb-4">
                                                <v-select class="select-data" id="unit" v-model="fields.hr_unit_id"
                                                    @input="onChangeUnit" :options="unit" label="hr_unit_name"
                                                    :reduce="(unit) => unit.hr_unit_id" placeholder="Select Unit Name">
                                                </v-select>
                                               
                                           
                                                <label for="unit">Unit Name</label>
                                            </div>
                                            <div class="form-group has-required has-float-label mb-4">
                                                <v-select class="select-data" id="buyer" v-model="fields.b_id"
                                                    :options="buyerList" label="b_name" :reduce="(buyer) => buyer.b_id"
                                                    placeholder="Select Buyer Name" @input="onChangeBuyer">
                                                </v-select>
                                                <label for="buyer">Buyer Name</label>
                                            </div>
                                            <div class="form-group has-required has-float-label mb-4">
                                                <v-select class="select-data" id="ProductType" v-model="fields.prd_type_id"
                                                    :options="prdtypList" label="prd_type_name" :reduce="(prd) => prd.prd_type_id"
                                                    placeholder="Select Product Type Name" @input="onChangeProductType">
                                                </v-select>
                                                <label for="ProductType">Product Type Name</label>
                                            </div>
                                            <div class="form-group has-required has-float-label mb-4">
                                                <input type="month" class="form-control" id="res-year-month" v-model="fields.res_year_month" name="res_year_month" placeholder=" Month-Year"required="required" autocomplete="off" />
				                                <label for="res-year-month" >Reservation Year-Month </label>
                                            </div>
                                            <div class="form-group has-required has-float-label mb-4">
                                                <input type="number" v-model="fields.res_quantity" @keyup="sahcalculator()"  class="form-control"
                                                    id="resQuantity" placeholder="0" />
                                                <label for="resQuantity">Quantity</label>
                                            </div>
                                           
                                            <div class="form-group has-required has-float-label mb-4">
                                                <input type="number" v-model="fields.res_sewing_smv" @keyup="sahcalculator()" class="form-control"
                                                    id="resSewingSmv" placeholder="0" />
                                                <label for="resSewingSmv">Sewing SMV</label>
                                            </div>
                                            <div class="form-group has-required has-float-label mb-4">
                                                <input type="text" v-model="fields.res_sah" required readonly class="form-control"
                                                    id="resSah" placeholder="0" />
                                                <label for="resSah">SAH</label>
                                            </div>
                                           
                                        </div>
                                        
                                        
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Cancel
                    </a>
                    <button type="button" @click="store" :disabled="loader" class="btn btn-primary btn-sm" tabindex="0">
                        <i class="fa fa-save"></i> Save
                    </button>
                    <!-- <button type="button" id="splTrackDone" :disabled="btnDisable" class="btn btn-primary btn-sm text-white" @click="save()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button> -->
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "reservation-create",
    data() {
        return {
            today_date: new Date(),
            loader: true,
            costCenterList:[],
            fields: {
                // hr_unit_id: null,
                // res_year_month: null,
                // b_id: null,
                res_quantity: 0,
                res_sewing_smv: 0,
                // prd_type_id: null,
                res_sah: 0,
            },
            selected_index: 0,
            selected: {},
            suggestions: [],
            exist_sales_contract: true,
        };
    },


    mounted() {
    },

    created() {
        axios
            .get("/merch/reservation-create")
            .then((response) => {
                // if (response.data.type === "success") {
                    this.unit = Object.values(response.data.unit);
                    this.buyerList = Object.values(response.data.buyerList);
                    this.prdtypList = Object.values(response.data.prdtypList);
                    this.fields.res_quantity = response.data.res_quantity;
                    this.fields.res_sewing_smv = response.data.res_sewing_smv;
                    this.fields.res_sah = response.data.res_sah;
                    this.fields.res_year_month = response.data.res_year_month;
                    this.loader = false;
                    // this.fields.b_id = '';
                    // this.fields.hr_unit_id = '';
                    // this.fields.prd_type_id = '';
                // }
            });
    },
    computed: {
        filteredOptions() {
            let stl_no = '';
            if (typeof this.inputField.style[this.selected_index] != 'undefined') {
                stl_no = this.inputField.style[this.selected_index].stl_no;
            }
            return [
                {
                    data: this.suggestions.filter(option => {
                        return option.stl_no.toLowerCase().indexOf(stl_no.toLowerCase()) > -1;
                    })
                }
            ];
        }
    },
    methods: {


        onChangeBuyer(option) {
            // alert(value);
            // console.log(option);
            // this.fields.b_id = value;
        },
        onChangeUnit(value) {
            // this.fields.hr_unit_id = value;
        },
        onChangeProductType(value){
            // this.fields.prd_type_id = value;
        },
        sahcalculator(){
            var res_sewing_smv = parseInt(this.fields.res_sewing_smv);
            var res_quantity = parseInt(this.fields.res_quantity);
            this.fields.res_sah = parseFloat((res_sewing_smv*res_quantity)/60).toFixed(2);
            
        },
        store(e){
            if(this.btnDisable) return;
            let flag = false;
            if(!this.fields.hr_unit_id)
            {
            $.notify('Unit Name is required','error');
            flag = true;
            }
            if(!this.fields.b_id)
            {
            $.notify('Buyer Name is required','error');
            flag = true;
            }
            if(!this.fields.prd_type_id)
            {
            $.notify('Product Type Name is required','error');
            flag = true;
            }
            if(!this.fields.res_year_month)
            {
            $.notify('Reservation Year-Month is required','error');
            flag = true;
            }
            if(!this.fields.res_quantity)
            {
            $.notify('Quantity is required','error');
            flag = true;
            }
            if(!this.fields.res_sewing_smv)
            {
            $.notify('Sewing SMV is required','error');
            flag = true;
            }
            if(!this.fields.res_sah)
            {
            $.notify('SAH is required','error');
            flag = true;
            }

            if(!flag){
            this.btnDisable = this.btnLoader = true;
            axios.post('reservation-store',this.fields)
            .then(res => {
                this.btnDisable = this.btnLoader = false;
                
                $.notify(res.data.message,res.data.status);
               
                this.dialog=false;
                this.createModal = false;
                this.$refs.inside.getListData();
                
            })
            .catch(err=>{
                console.log(err);
            });
            }
        },
        

        // store(e) {
        //     let style_empty = false;
        //     let item_empty_found = false;
        //     let item_id_empty_found = false;
        //     let item_qty_empty_found = false;
        //     let item_garments_qty_empty_found = false;
        //     let item_unit_price_empty_found = false;

        //     this.inputField.style.forEach((val) => {
        //         if (val.stl_no == null || val.stl_no == "" || val.stl_no.trim().length == "") {
        //             style_empty = true;
        //         }
        //         if (val.items.length == 0) {
        //             item_empty_found = true;
        //         } else {
        //             val.items.forEach(item => {
        //                 if (item.item_id == null) {
        //                     item_id_empty_found = true;
        //                 }
        //                 if (item.garments_qty == null || item.garments_qty == '') {
        //                     item_garments_qty_empty_found = true;
        //                 }
        //                 if (item.unit_price == null || item.unit_price == '') {
        //                     item_unit_price_empty_found = true;
        //                 }
        //                 if (item.qty == null || item.qty == '') {
        //                     item_qty_empty_found = true;
        //                 }
        //             });
        //         }

        //     });
        //     if (this.inputField.tt == 'No') {
        //         this.inputField.payment = null;
        //     }

        //     if (!this.inputField.buyer) {
        //         $.notify("Buyer is required!", "error");
        //     } else if (!this.inputField.supplier) {
        //         $.notify("Supplier is required!", "error");
        //     } else if (!this.inputField.unit) {
        //         $.notify("Unit is required!", "error");
        //     } else if (!this.inputField.contract_id) {
        //         $.notify("Contract is required!", "error");
        //     } else if (!this.inputField.tt) {
        //         $.notify("TT is required!", "error");
        //     } else if (this.inputField.tt == 'Yes' && !this.inputField.payment) {
        //         $.notify("Payment is required!", "error");
        //     }
          
        //     else if (this.inputField.style.length == 0) {
        //         $.notify("Please select At least one style and Item", "error");
        //     } else if (style_empty) {
        //         $.notify("Style No. is required!", "error");
        //     } else if (item_empty_found) {
        //         $.notify("Please select At least one Item!", "error");
        //     } else if (item_id_empty_found) {
        //         $.notify("Please select Item!", "error");
        //     } else if (item_garments_qty_empty_found) {
        //         $.notify("Please Enter Garment's Qty!", "error");
        //     } else if (item_unit_price_empty_found) {
        //         $.notify("Please Enter Unit Price!", "error");
        //     } else if (item_qty_empty_found) {
        //         $.notify("Please Enter QTY!", "error");
        //     } else if (this.inputField.tt == 'Yes' && !this.inputField.remarks) {
        //         $.notify("Please Enter Remarks!");
        //     } else {
        //         e.preventDefault();
        //         axios
        //             .post("/merch/foc-tracking", this.inputField)
        //             .then(function (response) {
        //                 if (response.data.type === "success") {
        //                     setTimeout(function () {
        //                         window.location.href = window.location.origin + "/merch/foc-tracking";
        //                     }, 500);
        //                 }

        //                 $.notify(response.data.message, response.data.type);
        //             });
        //     }
        // }
    },
};
</script>

<style scoped>
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}

.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit;
    /* [1] */
    z-index: 1055;
    /* [2] */
}

span {
    font-size: 12px;
}

.demo {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}

input {
    /* width: 260px; */
    padding: 0.5rem;
}

ul {
    width: 100%;
    color: rgba(30, 39, 46, 1.0);
    list-style: none;
    margin: 0;
    padding: 0.5rem 0 .5rem 0;
}

li {
    margin: 0 0 0 0;
    border-radius: 5px;
    padding: 0.75rem 0 0.75rem 0.75rem;
    display: flex;
    align-items: center;
}

li:hover {
    cursor: pointer;
}

.autosuggest-container {
    display: flex;
    justify-content: center;
    width: 280px;
}

#autosuggest {
    width: 100%;
    display: block;
}

.autosuggest__results-item--highlighted {
    background-color: rgba(51, 217, 178, 0.2);
}
</style>
