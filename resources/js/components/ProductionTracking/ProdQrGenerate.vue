<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="qr-generate">
                    <div class="row">
                        <div class='col-sm-5 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select :filterable="false" @search="onSearchOrder" v-model="fields.order" :options="get_orders" label="order_stl" :reduce="(order) =>order" placeholder="type to search order ..." id="order" @input="onSearchPo();">
                                    <template slot="no-options">
                                        Type to search order ...
                                    </template>
                                </v-select>
                                <label for="order">Order </label>
                            </div>
                        </div>
                        <div class='col-sm-6 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.po" :options="get_po" label="po_clr" :reduce="(po) =>po" placeholder="Choose po..." id="po" :disabled="po_flag">
                                    <template slot="no-options">
                                        Type to search order ...
                                    </template>
                                </v-select>
                                <label for="po">PO </label>
                            </div>
                        </div>
                        <!-- <div class='col-sm-3 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.clr_id" :options="get_po" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose color..." id="color" :disabled="color_flag">
                                    <template slot="option.sup_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.sup_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                                <label for="color">Color </label>
                            </div>
                        </div> -->
                        <div class='col-sm-1 pr-0'>
                            <div class="form-group has-float-label mb-0">
                                <input id="line-no" type="text" class="form-control" v-model="fields.line_name">
                                <label for="line-no">Line </label>
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label mb-0">
                                <input id="cut-no" type="text" class="form-control" v-model="fields.cut_no">
                                <label for="cut-no">Cut No </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label mb-0">
                                <input id="bundle-no" type="text" class="form-control" v-model="fields.bundle_no">
                                <label for="bundle-no">Bundle No </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label mb-0">
                                <input id="size-no" type="text" class="form-control" v-model="fields.size">
                                <label for="size-no">Size </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label mb-0">
                                <input id="shade-no" type="text" class="form-control" v-model="fields.shade">
                                <label for="shade-no">Shade </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label mb-0">
                                <input id="shrinkage-no" type="text" class="form-control" v-model="fields.shrinkage">
                                <label for="shrinkage-no">Shrinkage </label>
                            </div>
                        </div>
                        <div class='col-sm-1 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <input id="qty" type="number" class="form-control" v-model="fields.qty">
                                <label for="qty">Qty </label>
                            </div>
                        </div>
                        
                        <div class="col-sm-1">
                            <button type="button" class="btn btn-outline-success btn-ms" @click="printPo"><i class="fa fa-search"></i> </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade apps-modal" id="poPrintModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto; width: 90%; left: 0; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <div class="modal-header">

                        <a> Bundle Cut </a>
                        <button class="btn btn-md btn-success" onclick="printMe('print-po-scan')" id="printMe" style="margin-right: 100px;"><i class="fa fa-print"></i> QR Code</button>
                        <!-- <h4 id="modal-title-right-extra" class="modal-title right-modal-title text-center"> Purchase Order</h4>  -->
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    </div>
                    <div class="modal-body">

                        <div class="content-area pl-2 pr-2 pt-0">
                            <div class="item_section quick-bom-table row justify-content-center" id="print-po-scan">
                                <template >
                                    <div v-for="(p, k) in po_info" class="col-2 p-0 border-1" style="margin-top:0px; margin-left:0px; page-break-after: always; border-bottom: 1px dashed #000; width:70px;">
                                        <div class="text-center" style="width:70px;">
                                            <p style="font-size:9px; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">{{ p.po_no }}</p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">
                                                {{ p.clr_name.length >= 11 ? p.clr_name.substring(0,11) + ".." : p.clr_name }}
                                            </p>

                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                {{ p.stl_no.length >= 9 ? p.stl_no.substring(0,9) + ".." : p.stl_no }}
                                            </p>
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center;line-height:1">{{ p.size }}({{ k+1 }})</p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;line-height:1">
                                                {{ p.cut_no }}-B#{{ p.bundle_no }}
                                            </p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                Line: {{ p.line_name == ''?'21':p.line_name }}
                                            </p>
                                            <img :src="p.url" rel="nofollow" alt="qr code" style=" height: 70px;text-align:center">
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;">
                                                {{ p.shrinkage }}-{{ p.shade }}
                                            </p>
                                        </div>
                                    </div>
                                </template>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name: "ProdQrGenerate",
    data() {
        return {
            isEdit: false,
            po_flag: true,
            color_flag: true,
            number_qty: 0,
            print_po: {},
            po_info: [],
            get_orders:[],
            get_po:[],
            get_colors:[],
            fields: {
                cut_no: '-',
                bundle_no: '-',
                size: '-',
                shade: '-',
                shrinkage: '-',
                line_name: '21',
                qty:0,
                order:{},
                po:{
                    po_id :'',
                    po_clr :''
                }
            }
        }
    },
    created() {
        
    },
    methods: {
        onSearchOrder(search, loading){
            // this.fields.po = {};
            if(search.length > 2) {
                loading(true);
                axios.get('/merch/search/mbm-order-no', {
                    params: {
                      keyword: search
                    }
                })
                .then(response => {
                    this.get_orders = response.data
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        onSearchPo(){
            this.fields.po.po_id = '';
            this.fields.po.po_clr = '';
            if(this.fields.order.order_id !== null) {
                axios.get('/merch/search/order-wise-po-color/'+this.fields.order.order_id)
                .then(response => {
                    this.get_po = response.data;
                    this.po_flag = false
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {

                })
            }
        },
        async printPo(){
            this.po_info = [];
            let noRange = _.range(parseInt(this.fields.qty));
            // console.log(this.fields, noRange);
            const today = new Date();
            let timekey = 'M'+today.getMonth()+1 +'' +today.getDate() + '' +today.getHours() + '' + today.getMinutes() + '' + today.getSeconds();
            var data = '';
            for (let i = 0; i < noRange.length; i++) {
                let d = [];
                d['ssid'] = 0;
                d['po_no'] = this.fields.po.po_no;
                d['clr_name'] = this.fields.po.clr_name;
                d['stl_no'] = this.fields.order.stl_no;
                d['cut_no'] = this.fields.cut_no;
                d['bundle_no'] = this.fields.bundle_no;
                d['line_name'] = this.fields.line_name;
                d['size'] = this.fields.size;
                d['shade'] = this.fields.shade;
                d['shrinkage'] = this.fields.shrinkage;
                data = 'ID%3A'+this.fields.po.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+d['ssid'];
                d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=70x70&choe=UTF-8&chld=L|2";
                this.po_info.push(d)
            }
            
            // console.log(this.po_info)
            if(this.po_info.length > 0){
               $("#poPrintModal").modal('show');
               setTimeout(() => {
                   $("#poPrintModal").modal('hide');
                   $("#printMe").click();
                }, 1500);
            }else{
                $.notify('No Record Found!', 'error');
            }
        },
    },


}
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.bg-printed{
    background: #dbfe9e;
}
</style>
