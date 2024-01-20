<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content" id="booking-details">
            <div class="panel-section">
                <div class="row">
                    <div class=" col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <input type="text" class="form-control" id="pi-no"
                                placeholder="Enter PI Number..." v-model="getdata.pi_no" required
                                autocomplete="off" readonly />
                            <label for="pi-no">PI No.</label>
                        </div>
                    </div>
                    <div class=" col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                                :value="getdata.pi_date" readonly />
                            <label for="piDate">PI Date</label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <input type="text" class="form-control" id="pi-category" placeholder="PI Category" :value="getdata.pi_category" readonly />
                            <label for="pi-category">PI Category </label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group file-zone has-float-label mb-0">
                            <input @change="onFileChange($event)" type="file" id="files" ref="files" multiple="multiple" />
                            <label for="pi-file">PI Upload</label>
                        </div>
                    </div>
                    
                    <div class=" col-sm-4">
                        <table class="table table-borderless" style="margin-bottom: 0 !important">
                            <tbody>
                                <tr v-for="(items, index) in pi_rev_files" :key="index">
                                    <td v-for="(filedata, filedataindex) in items" :key="filedataindex">
                                        <a :href="'/commercial/import/pi-revision/downloadFile/' +filedata.id" target="blank" data-placement="bottom"
                                            data-toggle="tooltip" :title="filedata.filename">
                                            <i style="color: cadetblue" class="fa fa-file-pdf-o text-danger fa-2x"></i>
                                        </a>
                        
                                        <a style="vertical-align: 5px !important; border: 1px solid red; border-radius: 25px !important; background: red !important; color: #fff !important;"
                                            type="button" class="fa fa-times" @click="deleteFile(filedata.id, index, filedataindex)">
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- <div class="col-xs-12 col-sm-2">
                        <div class="form-group has-float-label mb-0">
                            <input type="text" class="form-control" id="hs_code"
                                v-model="inputs.hs_code" />
                            <label for="hs_code">HS Code</label>
                        </div>
                    </div> -->
                </div>
                <div class="item_section">
                    <div v-for="(details, f) in getdata.piDetails" :key="f">
                        <div class="panel border-1">
                            <div class="panel-body pb-0" :class="(details.depends_on === '2' || details.depends_on === '3')?'fixed_making':''">
                                <div class='row'>
                                    <div class="col-sm-9">
                                        <div class="row">
                                            <div class='col-xs-12 col-sm-2 pr-0'>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="order-no" :value="details.order_code" placeholder="Order No" autocomplete="off" readonly>
                                                    <label for="order-no">Order No</label>
                                                </div>
                                            </div>
                                            <div class='col-xs-12 col-sm-2 pr-0'>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="item-name" :value="details.item_name" placeholder="Item Name" readonly>
                                                    <label for="item-name">Item Name</label>
                                                </div>
                                            </div>

                                            <div class='col-sm-4 pr-0'>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="article" :value="details.article_name" placeholder="Article" readonly>
                                                    <label for="article">Article </label>
                                                </div>
                                            </div>
                                            <div class='col-xs-12 col-sm-2 pr-0'>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="uom" :value="details.uom_name" placeholder="UOM" autocomplete="off" readonly>
                                                    <label for="uom">UOM</label>
                                                </div>
                                            </div>

                                            <div class='col-xs-12 col-sm-2 pr-0'>
                                                <div class="form-group has-float-label" v-if="details.mr_cat_item_mcat_id === '1'">
                                                    <input type="text" class="form-control" id="width" :value="details.size" placeholder="Width" autocomplete="off" readonly>
                                                    <label for="width">Width</label>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="col-sm-3">
                                        
                                    </div>

                                </div>
                                <div class="row ">
                                    <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                        <thead class="top_fixed_area">

                                            <tr class="text-center active ">
                                                <th class="vertical-align" v-if="details.depends_on !== '0' && details.depends_on !== ''">
                                                    <p v-if="details.depends_on === '1' || details.depends_on === '3'">Color</p>
                                                    <p v-if="details.depends_on === '2' || details.depends_on === '3'">Size</p>
                                                </th>
                                                <template v-else>
                                                    <th class="vertical-align">Color</th>
                                                    <th class="vertical-align">Size</th>
                                                </template>
                                                <th class="vertical-align" width="120">Garments Qty</th>
                                                <th class="vertical-align" width="120">Unit Consumption</th>
                                                <th class="vertical-align" width="120">Unit Price</th>
                                                <!-- <th class="vertical-align" width="120">Revision Unit Price</th> -->
                                                <th class="vertical-align" width="120">Total Price</th>
                                                <th class="vertical-align" width="100">PI Qty</th>
                                                <th class="vertical-align" width="140">PI Value</th>
                                                <th class="vertical-align" width="120">PI Revision Value</th>
                                            </tr>
                                        </thead>
                                        <tbody class="xyz-body ">
                                            <template v-if="details.depends_on === '0'">
                                                <tr>
                                                    <td class="text-right"> {{ details.color_name }}</td>
                                                    <td class="text-right"> {{ details.size }}</td>

                                                    <td class="text-right">
                                                        {{ details.garments_qty }}
                                                    </td>

                                                    <td class="text-right">
                                                        {{ details.consumption }}
                                                    </td>
                                                    <td>{{ details.pi_unit_price }}</td>
                                                    <!-- <td class="table-warning" >
                                                        <input type="number" step="any" v-model="details.pi_unit_price" class="form-control cursor-pointer" @input="changeSinPrice(details)">
                                                    </td> -->
                                                    <td>{{ details.total_pi_price }}</td>
                                                    
                                                    <td class="text-right"> {{ details.pi_qty }}</td>
                                                    <td class="text-right"> {{ details.pi_value }}</td>
                                                    <td class="table-warning">
                                                        <input type="number" step="any" v-model="details.pi_revision_value" class="form-control cursor-pointer" @input="changeSinValue(details)">
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-if="details.depends_on === '1'" v-for="(item,k) in details.po_size_details">
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                            {{ item.clr_name }}
                                                            </a>
                                                        </p>
                                                        <p>
                                                            <a v-if="item.remarks !== null && inputs.buyer_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PC9"  class="number fwb">
                                                            {{ item.remarks }}  &nbsp; | &nbsp;
                                                            </a>
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Color Name"  class="number fwb">
                                                            {{ item.additional_color }}
                                                            </a>
                                                        </p>
                                                    </td>
                                                    <td class="text-right">
                                                        {{ item.garment_qty }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ item.pi_unit_consumption }}
                                                    </td>
                                                    <td>{{ item.pi_price }}</td>
                                                    <!-- <td class="table-warning" :class="item.price_status">
                                                        <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changePrice(k,details.po_size_details, details)">
                                                    </td> -->
                                                    <td>{{ item.total_pi_price }}</td>
                                                    
                                                    <td class="text-right"> {{ item.pi_qty }}</td>
                                                    <td class="text-right"> {{ item.pi_value }}</td>
                                                    <td class="table-warning text-right">
                                                        <input type="number" step="any" v-model="item.pi_revision_value" class="form-control cursor-pointer" @input="onChangeValue(k,details.po_size_details, details)">
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-if="details.depends_on === '2'" v-for="(item,k) in details.po_size_details">
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                                {{ item.size }}
                                                            </a>
                                                        </p>
                                                    </td>

                                                    <td class="text-right"> {{ item.garment_qty }}</td>
                                                    <td class="text-right"> {{ item.pi_unit_consumption }}</td>
                                                    <td>{{ item.pi_price }}</td>
                                                    <!-- <td class="table-warning" :class="item.price_status">
                                                        <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changePrice(k,details.po_size_details, details)">
                                                    </td> -->
                                                    <td>{{ item.total_pi_price }}</td>
                                                    <td class="text-right"> {{ item.pi_qty }}</td>
                                                    
                                                    <td class="text-right"> {{ item.pi_value }}</td>
                                                    <td class="table-warning text-right">
                                                        <input type="number" step="any" v-model="item.pi_revision_value" class="form-control cursor-pointer" @input="onChangeValue(k,details.po_size_details, details)">
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-if="details.depends_on === '3'" v-for="(po,k) in details.po_size_details">
                                                <tr class="type-active top_fixed_area">
                                                    <td colspan="8">
                                                        <h4 class="capilize" >
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                                {{ k }}
                                                            </a>
                                                        </h4>
                                                    </td>
                                                </tr>
                                                <template v-for="(item, k) in po">
                                                    <tr>
                                                        <td>
                                                            <p>
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Size"  class="number fwb">
                                                                    {{ item.size }}
                                                                </a>
                                                            </p>
                                                        </td>


                                                        <td class="text-right"> {{ item.garment_qty }}</td>
                                                        <td class="text-right"> {{ item.pi_unit_consumption }}</td>
                                                        <td>{{ item.pi_price }}</td>
                                                        <!-- <td class="table-warning" :class="item.price_status">
                                                            <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changeMultiPrice(k,details.po_size_details, details)">
                                                        </td> -->
                                                        <td>{{ item.total_pi_price }}</td>
                                                        <td class="text-right"> {{ item.pi_qty }}</td>
                                                        <td class="text-right"> {{ item.pi_value }}</td>
                                                        <td class="table-warning text-right"> 
                                                            <input type="number" step="any" v-model="item.pi_revision_value" class="form-control cursor-pointer" @input="changeMultiValue(k,details.po_size_details, details)">
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr v-if="details.depends_on !== '' && details.depends_on > 0 ">
                                                <td class="tsticky-bottom"><h4 class="capilize fwb">Total</h4></td>
                                                <td class="fwb tsticky-bottom text-right">
                                                    <p >{{ details.total_garments }}</p>
                                                </td>
                                                <td class="fwb tsticky-bottom text-right">
                                                    <p>{{ details.consumption }}</p>
                                                </td>
                                                <td class="fwb tsticky-bottom">{{ details.pi_unit_price }}</td>
                                                <!-- <td class="fwb tsticky-bottom">{{ details.pi_unit_price }}</td> -->
                                                <td class="fwb tsticky-bottom">
                                                    <p >{{ details.total_pi_price }}</p>
                                                </td>
                                                
                                                <td class="fwb text-right tsticky-bottom">
                                                    <p>{{ details.pi_qty }}</p>
                                                </td>
                                                <td class="fwb text-right tsticky-bottom">
                                                    <p>{{ details.pi_value }}</p>
                                                </td>
                                                <td class="fwb text-right tsticky-bottom">
                                                    <p>{{ details.pi_revision_value }}</p>
                                                </td>
                                                
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-xs-12 col-sm-4'>
                                <!-- <div class="form-group has-float-label mb-0">
                                    <textarea v-model="getdata.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div> -->
                            </div>
                            <div class='col-sm-2 pr-0'>
                                <!-- <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" step="any" class="form-control" id="total-garments" placeholder="Total Garments Qty" v-model="cal_summary.garment_qty" required readonly>
                                    <label for="total-garments"> Total Garments</label>
                                </div> -->
                            </div>
                            <div class='col-sm-2 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" step="any" class="form-control" id="total-value" placeholder="Total Value" v-model="getdata.total_pi_value" required readonly>
                                    <label for="total-value"> Total Pi Value</label>
                                </div>
                            </div>
                            <div class='col-sm-2 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" step="any" class="form-control" id="total-revi-value" placeholder="Total Value" v-model="getdata.pi_revision_value" required readonly style="background: yellow">
                                    <label for="total-revi-value"> Total Revision Value</label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-2 pr0'>

                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Update</button>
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
        name: "PiInfoRevision",
        data() {
            return {
                url: window.location.origin,
                booking_supplier_id : '',
                garmentFlag: true,
                comsumptionFlag: true,
                priceFlag: true,
                qtyFlag: true,
                attachments:"",
                cal_summary: {
                    qty: 0,
                    value: 0,
                    garment_qty: 0
                },
                inputField: { files: null },
                pi_rev_files: []

            }
        },
        props:['getdata', 'ship_modes', 'pi_categories', 'pi_revised_files', 'inputs'],
        created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            setTimeout(function(){
                $('html, body').animate({
                    scrollTop: $("#booking-details").offset().top
                }, 2000);
            }, 400);
            this.pi_rev_files = this.pi_revised_files;
            // this.summary.total_price = parseFloat(this.summary.unit_consumption * this.summary.precost_unit_price).toFixed(4);
            // this.fields.shipment_date = this.booking_master.delivery_date;
            this.summaryCalChange();
        },
        mounted() {

        },
        methods:{
            summaryCalChange(){
                let totalReviVa = 0;
                $.each(this.getdata.piDetails, function(index, details){
                    totalReviVa += parseFloat(details.pi_revision_value);
                });
                this.getdata.pi_revision_value = parseFloat(totalReviVa).toFixed(2);
            },
            changeSinValue(item){
                if(parseFloat(item.pi_revision_value) > 0){
                    item.pi_revision_price = parseFloat(item.pi_revision_value/item.pi_qty).toFixed(2);
                }else{
                    item.pi_revision_price = 0;
                }
                this.summaryCalChange()
            },
            onChangeValue(key, items, itemSum){
                let piValue = 0;
                $.each(items, function(index, val){
                    if(parseFloat(val.pi_revision_value) > 0){
                        val.pi_revision_price = parseFloat(val.pi_revision_value/val.pi_qty).toFixed(2);
                        piValue += parseFloat(val.pi_revision_value);
                    }
                });
                itemSum.pi_revision_value = parseFloat(piValue).toFixed(2);
                if(parseFloat(piValue) > 0){
                    itemSum.pi_revision_price = parseFloat(piValue/itemSum.pi_qty).toFixed(2);
                }else{
                    itemSum.pi_revision_price = 0;
                }
                this.summaryCalChange();
            },
            changeMultiValue(key, items, itemSum){
                let piValue = 0;
                $.each(items, function(index, sitem){
                    $.each(sitem, function(index, val){
                        if(parseFloat(val.pi_revision_value) > 0){
                            val.pi_revision_price = parseFloat(val.pi_revision_value/val.pi_qty).toFixed(2);
                            piValue += parseFloat(val.pi_revision_value);
                        }
                    });
                });
                itemSum.pi_revision_value = parseFloat(piValue).toFixed(2);
                if(parseFloat(piValue) > 0){
                    itemSum.pi_revision_price = parseFloat(piValue/itemSum.pi_qty).toFixed(2);
                }else{
                    itemSum.pi_revision_price = 0;
                }
                this.summaryCalChange();
            },
            onFileChange(event) {
                this.inputField.files = event.target.files;
            },
            formSubmit(){
                let flag = 0;
                
                if(flag === 0){
                    $('.app-loader').show();

                    let self = this;
                    let formData = new FormData();
                    if(this.inputField.files !== null){
                        for (var i = 0; i < this.inputField.files.length; i++) {
                            let file = this.inputField.files[i];

                            formData.append("files[" + i + "]", file);
                        }
                    }
                    formData.append(
                        "getdata",

                        JSON.stringify(this.getdata)
                        
                    );
                    
                    axios.post(this.url + '/commercial/import/pi-revision', formData, {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    })
                    .then(response => {
                        $('.app-loader').hide();
                        // console.log(response.data)
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type === 'success'){
                            window.location.href = response.data.url;
                        }
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    })
                }

            },
            deleteFile(pi_file_id, row, col) {
                let self = this;
                if (confirm("Want to delete?")) {
                    axios
                        .delete("/commercial/import/pi-revision/deleteFile/" + pi_file_id)
                        .then(function (response) {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                console.log(self.pi_rev_files,row,col);
                                self.pi_rev_files[row].splice(col, 1);
                            }
                        })
                        .catch(function () {
                            console.log("FAILURE!!");
                        });
                }
            },
        },
        mounted(){

        }
    }
</script>
<style scoped>
    .fixed_making{
        height: calc(45vh);
        overflow: auto;
    }
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(48vh);
        overflow: auto;
    }
    .icon-input {
      position: relative;
    }
    .icon-input i {
      position: absolute;
      top: 0;
      right: 0px;
      width: 30px;
      height: 35px;
      background: #0796a5;
      display: flex;
      justify-content: center;
      align-items: center;
      border-radius: 0 6px 6px 0;
      color: white;
    }
    .modal-content{
        position:relative;
    }
    .modal-header{
        position: fixed;
        top: 0;
        right: 0;
        width: 100%;
        z-index: 999999;
        background: white;
    }
    .modal-body{
        padding-top: 0px;
        margin-top: 60px;
        height: 100%;
        overflow: scroll;
    }
    .modal-footer{
        position: fixed;
        bottom: 0;
        right: 0;
        width: 100%;
        z-index: 999999;
        background: white;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 47px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -16px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
</style>
