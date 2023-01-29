<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">PO Code Update</h5>
                        </div>
                        <div class="col-md-4 text-right">


                        </div>
                    </div>

                </div>
                <div class="modal-body" id="printPOData">
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <div class="row">
                                <div class="col-md-3 offset-md-7">
                                    <div class="form-group">
                                        <input type="text" class="form-control" v-model="search" placeholder="Search PO No." />
                                    </div>
                                </div>
                                <div class="col-md-2 d-flex">
                                    <div class="form-group">
                                        <button class="btn btn-success mr-3" @click="searchPoData"><i class="fa fa-search"></i></button>
                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-danger" @click="resetData"><i class="fa fa-refresh"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="container" v-if="poList">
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
                        <div class="row" v-else>
                            <div class="col-md-12 px-0">
                                <table class="table table-bordered table-sm">
                                    <tbody>
                                        <tr>
                                            <!-- <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th> -->
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Quantity</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Delivery Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Code</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Color Code</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Color Qty</th>
                                        </tr>
                                        <template v-if="Object.values(merchandise_po).length > 0">
                                            <template v-for="(po_data,i) in Object.values(merchandise_po)">
                                                <template v-for="(po,j) in Object.values(po_data)">
                                                    <template v-if="Object.values(po.colors).length > 0">
                                                        <tr v-for="(color,k) in Object.values(po.colors)" :key="i+'_'+j+'_'+k">
                                                            <td v-if="k == 0" :rowspan="Object.values(po.colors).length" style="border: 1px solid #dee2e6;">{{ po.byr }}</td>
                                                            <td v-if="k == 0" :rowspan="Object.values(po.colors).length" style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                            <td v-if="k == 0" :rowspan="Object.values(po.colors).length" style="border: 1px solid #dee2e6;">{{ po.po_nbr }}</td>
                                                            <td v-if="k == 0" :rowspan="Object.values(po.colors).length" class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.qty }}</td>
                                                            <td v-if="k == 0" :rowspan="Object.values(po.colors).length" class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_delivery_date }}</td>
                                                            <td v-if="k == 0" :rowspan="Object.values(po.colors).length" class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_date }}</td>
                                                            <td v-if="k == 0" :rowspan="Object.values(po.colors).length" class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_code }}</td>
                                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ color.color_code }}</td>
                                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ color.color_qty }}</td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr :key="i+'_'+j">
                                                            <td style="border: 1px solid #dee2e6;">{{ po.byr }}</td>
                                                            <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                            <td style="border: 1px solid #dee2e6;">{{ po.po_nbr }}</td>
                                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.qty }}</td>
                                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_delivery_date }}</td>
                                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_date }}</td>
                                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_code }}</td>
                                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;"></td>
                                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;"></td>
                                                        </tr>
                                                    </template>

                                                </template>
                                            </template>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12 px-0">
                                <h4 class="text-center"><b style="font-size:18px;">Update List</b></h4>
                                <table class="table table-bordered table-sm">
                                    <tbody>
                                        <tr>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File NO</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice NO</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Color Code</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Quantity</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Code</th>
                                        </tr>
                                        <template v-if="Object.values(commercial_po).length > 0">
                                            <tr v-for="(po,i) in Object.values(commercial_po)" :key="i">
                                                <td class="text-center" style="border: 1px solid #dee2e6;">{{ i+1 }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.br4 ? po.br4 : febric_code }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.clrcd }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.exqty ? po.exqty : 0 }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.value ? parseFloat(po.value).toFixed(2) : 0 }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;width:220px;">
                                                    <input type="text" class="form-control" style="width:200px;margin: 0 auto;" v-model="po.po_code" />
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                                <div class="form-group text-right">
                                    <button class="btn btn-primary" @click="updatePoData"><i class="fa fa-spinner fa-spin" v-if="reload"></i> Update</button>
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
export default {
    name: "OraclePOCodeUpdate",
    data() {
      return {
        poList:false,
        loader:false,
        reload:false,
        search:"",
        merchandise_po:[],
        commercial_po:[]
      };
    },
    methods: {
        resetData(){
            this.merchandise_po = [];
            this.commercial_po = [];
            this.poList = false;
        },
        searchPoData()
        {
            let self = this;
            if(self.search)
            {
                self.loader = true;
                axios
                .get("budget-and-costing-order-report-po-search", {params:{
                    po_no: self.search,
                }})
                .then((response) => {
                    self.merchandise_po = [];
                    self.commercial_po = [];
                    if (response.data.type === "success") {
                        self.poList = true;
                        setTimeout(function () {
                            self.merchandise_po = response.data.merchandise_po;
                            self.commercial_po = response.data.commercial_po;
                            $(".app-loader").hide();
                            self.loader = false;
                        }, 1000);
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
            }else{
                $.notify('Enter PO Number!', 'error');
            }


        },
        updatePoData(){
            this.reload = true;
            axios.post("budget-and-costing-order-report-po-code-update", {commercial_po:this.commercial_po})
                .then((response) => {
                    if (response.data.type === "success") {
                        this.reload = false;
                    }
                    $.notify(response.data.message, response.data.type);
                })
                .catch((error) => {
                    console.log(error);
                });
        }
    },
}
</script>

<style scoped>
  .sticky-head2{
    position: sticky;
    top:0px;
    z-index: 999;
  }
</style>
