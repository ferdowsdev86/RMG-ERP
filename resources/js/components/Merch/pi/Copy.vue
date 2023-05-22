<template>
    <div>
        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">
                        PI REVISE
                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Add New Items" class="btn btn-sm btn-outline-success pull-right" @click="addNewItems">
                            <i class="las la-plus-circle"></i> Items
                        </a>
                    </div>
                    <div class="panel-body">
                        <div class="row" v-if="dataLoading">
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
                        <div v-else class="item_section">
                            <!-- <div v-if="pidata.item_name === 'Thread' || pidata.item_name === 'D-CORE'">
                                <div class="panel panel-info border-panel">
                                    <div class="panel-body">
                                        <ThreadComponentEdit :inputs="inputs" :pidata="pidata" :ship_modes="ship_modes"
                                                             :pi_categories="pi_categories" />
                                    </div>
                                </div>
                            </div>
                            <div v-else-if="pidata.item_name === 'Zipper' || pidata.item_name === 'Hidden Zipper' || pidata.item_name === 'Drawcord'">
                                <div class="panel panel-info border-panel">
                                    <div class="panel-body">
                                        <ZipperComponentEdit :inputs="inputs" :pidata="pidata" :ship_modes="ship_modes"
                                                             :pi_categories="pi_categories" :suppliers="attributes.suppliers" :units="attributes.units" />
                                    </div>
                                </div>
                            </div> -->
                            <div v-if="total_others > 0">
                                <BookingDetailsCopy :pi="pi" :pi_details="pi_details.others" :attributes="attributes" :new_items="new_items"></BookingDetailsCopy>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- search load modal -->
            <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="allCheckedReset">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Items </h5>
                            </div>
                            <div class="col-4 p-0 text-center">
                                <ul class="color-bar1 m-0 p-0">
                                    <li><span class="color-label bg-warning"></span><span class="lib-label"> Sales Contract Missing </span></li>
                                    <li><span class="color-label bg-dark"></span><span class="lib-label"> Depends On Issue </span></li>
                                    
                                </ul>
                                 
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <div class="icon-input">
                                    <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." @input="allItemChecked"/>
                                    <i class="fa fa-search"></i>
                                </div>
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="allCheckedReset">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                          <div class="modal-content-result" id="content-result-common">
                            <div class="item_section">
                                <div class="panel">
                                    <div class="panel-body pl-0 pr-0">
                                        <table class="table table-borderless "  style= "width:100%;">
                                        <tr>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="orderSearch" type="text" class="text form-control " placeholder="Order" v-model="searchOrder" @input="allItemChecked" autocomplete="off">
                                                <label for="orderSearch" >Order: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchDeliveryDate" type="text" class="text form-control " placeholder="Delivery Date" v-model="searchDeliveryDate" @input="allItemChecked" >
                                                <label for="searchDeliveryDate" >Delivery Date: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchStyle" type="text" class="text form-control " placeholder="Style" v-model="searchStyle" @input="allItemChecked" autocomplete="off">
                                                <label for="searchStyle" >Style: </label>
                                            </div>
                                            </td>

                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="seasonSearch" type="text" class="text form-control" placeholder="Season" v-model="searchSeason" @input="allItemChecked" autocomplete="off">
                                                <label for="seasonSearch" >Season: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchItem" type="text" class="text form-control" placeholder="Item" v-model="searchItem" @input="allItemChecked" autocomplete="off">
                                                <label for="searchItem" >Item: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchArticle" type="text" class="text form-control" placeholder="Article" v-model="searchArticle" @input="allItemChecked" autocomplete="off">
                                                <label for="searchArticle" >Article: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchSalesContract" type="text" class="text form-control" placeholder="Sales Contract" v-model="searchSalesContract" @input="allItemChecked" autocomplete="off">
                                                <label for="searchSalesContract" >Sales Contract: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchOrderType" type="text" class="text form-control" placeholder="Order Type" v-model="searchOrderType" @input="allItemChecked" autocomplete="off">
                                                <label for="searchOrderType" >Order Type: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <!-- <div class="form-group has-float-label select-search-group" style="margin-bottom:0 !important;">
                                                <button type="button" class="btn btn-primary" id="searchFilter"><i class="fa fa-search"></i></button>
                                            </div> -->
                                            </td>
                                        </tr>
                                        </table>
                                        <div class="table-responsive"  style="max-height: calc(100vh - 190px)">
                                        <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                            <thead>
                                                <tr class="text-center sticky-top active">
                                                    <th style= " width:2% !important">
                                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                                                            <input type="checkbox" class="custom-control-input" :id="'itemAll'" v-model="fields.all_checked" @input="allChecked()">
                                                            <label class="custom-control-label control-labelbox" :for="'itemAll'" ></label>
                                                        </div>
                                                   </th>
                                                    <th class="vertical-align" style= " width:6% !important">Order No </th>
                                                    <th class="vertical-align" style= " width:6% !important">Order Delivery</th>
                                                    <th class="vertical-align" style= " width:6% !important">Style</th>
                                                    <th class="vertical-align" style= " width:6% !important">Season </th>
                                                    <th class="vertical-align" style= " width:6% !important">Item </th>
                                                    <!-- <th class="vertical-align" style= " width:6% !important">Item Description </th> -->
                                                    <th class="vertical-align" style= " width:6% !important">Supplier</th>
                                                    <th class="vertical-align" style= " width:6% !important">Article</th>
                                                    <!-- <th class="vertical-align">Color</th> -->
                                                    <th class="vertical-align" style= " width:6% !important">Depends On</th>
                                                    <th class="vertical-align" style= " width:6% !important">Unit Cons.</th>
                                                    <th class="vertical-align" style= " width:6% !important">UOM</th>
                                                    <th class="vertical-align" style= " width:6% !important">Garment Qty</th>
                                                    <th class="vertical-align" style= " width:6% !important">Required Qty</th>
                                                    <th class="vertical-align" style= " width:6% !important">Sales Contract</th>
                                                    <th class="vertical-align" style= " width:6% !important">Order Type</th>
                                                    <!-- <th class="vertical-align">Currency</th> -->
                                                    <th class="vertical-align" style= " width:6% !important">Unit Price</th>

                                                </tr>
                                            </thead>

                                            <tbody class="xyz-body">
                                                <tr v-for="(item, f) in orderList" :key="f" class="">
                                                    <td class="text-center" :class="item.lc_contract_no ==''?'bg-warning':''">
                                                        <template v-if="item.item_name === 'Thread' || item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper' || item.item_name === 'Drawcord' || item.item_name === 'D-CORE'">
                                                            <div v-if="item.item_name === 'Thread' || item.item_name === 'D-CORE'" class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                <input :disabled="parseInt(item.depends_on) === 0 || item.lc_contract_no==''" type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked" @change="itemOnChange(item, $event)">
                                                                <label class="custom-control-label control-labelbox" :class="parseInt(item.depends_on) === 0 ? 'disable-color' : ''" :for="'item-'+item.id"></label>
                                                            </div>
                                                            <div v-if="item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper' || item.item_name === 'Drawcord'" class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                <input :disabled="(parseInt(item.depends_on) === 2 || parseInt(item.depends_on) === 3) && item.lc_contract_no !=''? false : true" type="checkbox"  class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked" @change="itemOnChange(item, $event)">
                                                                <label class="custom-control-label control-labelbox" :class="parseInt(item.depends_on) === 2 || parseInt(item.depends_on) === 3  ? '' : 'disable-color'" :for="'item-'+item.id"></label>
                                                            </div>
                                                        </template>
                                                        <template v-else>
                                                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                <input :disabled="item.lc_contract_no ==''" type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked" @change="itemOnChange(item, $event)">
                                                                <label class="custom-control-label control-labelbox" :for="'item-'+item.id"></label>
                                                            </div>
                                                        </template>

                                                    </td>
                                                    <td> {{ item.order_code }} </td>
                                                    <td> {{ item.order_delivery_date }} </td>
                                                    <td> {{ item.stl_no }} </td>
                                                    <td> {{ item.season_name }} </td>
                                                    <td> {{ item.item_name }}</td>
                                                    <!-- <td>
                                                        {{ item .item_description }}
                                                        <br>
                                                        {{ item.composition }}, {{ item.construction }}
                                                    </td> -->
                                                    <td> {{ item.supplier_name }} </td>
                                                    <td> {{ item.article_name }}</td>
                                                    <td class="text-center">
                                                        <span v-if="parseInt(item.depends_on) === 0">None</span>
                                                         <span v-if="parseInt(item.depends_on) === 1">Color</span>
                                                         <span v-if="parseInt(item.depends_on) === 2">Size</span>
                                                         <span v-if="parseInt(item.depends_on) === 3">Color & Size</span>
                                                        <span v-if="parseInt(item.depends_on) === 4">Country</span>
                                                        <span v-if="parseInt(item.depends_on) === 5">PO</span>
                                                        <span v-if="parseInt(item.depends_on) === 6">Waist</span>
                                                    </td>
                                                    <!-- <td> {{ item.color_name }}</td> -->
                                                    <td> {{ item.unit_consumption }}</td>
                                                    <td> {{ item.uom }}</td>
                                                    <td> {{ item.garments_qty }} </td>
                                                    <td> {{ item.precost_req_qty }}</td>
                                                    <td> {{ item.lc_contract_no}}</td>
                                                    <td> {{ item.order_type_data}}</td>
                                                    <td> {{ item.precost_unit_price }}</td>

                                                </tr>
                                                <tr v-if="orderList.length === 0" >
                                                    <td colspan="14"> <h4 class="text-center"> No item found! </h4></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: flex; justify-content: center;">
                            <div class="info-box1 has-float-text">
                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Garments Qty"  class="number fwb">{{ check_garment_qty }}</a>
                                <p><b>Garments Qty</b></p>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: center;">
                            <div class="info-box1 has-float-text">
                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Require Qty"  class="number fwb">{{ parseFloat(check_req_qty).toFixed(2) }}</a>
                                <p><b>Require Qty</b></p>
                            </div>
                        </div>
                      <div class="inner_buttons">

                        <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                         <i class="las la-check"></i> Done
                        </button>
                        <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="allCheckedReset"><i class="las la-times"></i> Cancel </a>

                      </div>
                    </div>
                </div>
              </div>
            </div>
        </div>
    </div>
</template>
<script>
    import BookingDetailsCopy from './BookingDetailsCopy.vue';
    export default {
        name: "PICopy",
        components: {
            BookingDetailsCopy
        },
        props:['attributes'],
        data() {
            return {
                url: window.location.origin,
                dataLoading: true,
                pi: {},
                pi_details:{
                    others: [],
                    thread: [],
                    zipper: [],
                },
                // sales_contract: [],
                total_others: 0,
                total_thread: 0,
                total_zipper: 0,
                items_key: [],
                bom_items: [],
                searchValue:"",
                searchOrder:"",
                searchDeliveryDate:"",
                searchStyle:"",
                searchSeason:"",
                searchItem:"",
                searchArticle:"",
                searchSalesContract:"",
                searchOrderType:"",
                selectedItems: [],
                fields: {
                    all_checked:[]
                },
                check_garment_qty:0,
                check_req_qty:0,
                new_items:[]
            }
        },
        computed:{
            orderList() {
              let resultArray = $.map(
                this.bom_items,
                function (value, index) {
                    return [value];
                });

                if (this.searchValue != "" && this.searchValue) {
                    resultArray = resultArray.filter((item) => {
                    return (
                        item.item_name
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        item.order_code
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        item.article_name
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        item.season_name
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        item.stl_no
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        item.order_delivery_date
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        item.supplier_name
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        JSON.stringify(item.unit_consumption)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        JSON.stringify(item.precost_unit_price)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            ) ||
                        JSON.stringify(item.precost_req_qty)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            )
                        ||
                        JSON.stringify(item.order_type_data)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            )
                        ||
                        JSON.stringify(item.lc_contract_no)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                            )

                        );
                });
                }
                if ((this.searchOrder && this.searchOrder.lenght != 0) ||
                   (this.searchStyle && this.searchStyle.lenght != 0) ||
                   (this.searchSeason && this.searchSeason.lenght != 0) ||
                   (this.searchItem && this.searchItem.lenght != 0) ||
                   (this.searchArticle && this.searchArticle.lenght != 0) ||
                   (this.searchOrderType && this.searchOrderType.lenght != 0) ||
                   (this.searchSalesContract && this.searchSalesContract.lenght != 0) ||
                   (this.searchDeliveryDate && this.searchDeliveryDate.lenght != 0) ) {
                    resultArray = resultArray.filter((item) => {
                        return ( (item.order_code
                            ?.toLowerCase()
                            .includes(
                                this.searchOrder.toLowerCase().trim())) &&
                        (item.item_name
                            ?.toLowerCase()
                            .includes(
                                this.searchItem.toLowerCase().trim()))
                        &&
                        (item.article_name
                            ?.toLowerCase()
                            .includes(
                                this.searchArticle.toLowerCase().trim()))
                        &&
                        (item.season_name
                            ?.toLowerCase()
                            .includes(
                                this.searchSeason.toLowerCase().trim()))
                        &&
                        (item.stl_no
                            ?.toLowerCase()
                            .includes(
                                this.searchStyle.toLowerCase().trim()))
                        &&
                        (item.order_delivery_date
                            ?.toLowerCase()
                            .includes(
                                this.searchDeliveryDate.toLowerCase().trim()))
                        &&
                        (item.lc_contract_no
                            ?.toLowerCase()
                            .includes(
                                this.searchSalesContract.toLowerCase().trim()))
                        &&
                        (item.order_type_data
                            ?.toLowerCase()
                            .includes(
                                this.searchOrderType.toLowerCase().trim()))
                        );
                    });
                }
                return resultArray;
            },
        },
        created() {
            this.attributes.pi_categories = ['Foreign', 'Local'];
            this.piPreview();
        },
        methods:{
            piPreview(){
                let showUrl = this.url+'/merch/pi-copy-data/'+this.attributes.id;
                axios.get(showUrl)
                .then(response => {
                    console.log(response.data);
                    if(response.data.type === 'success'){
                        this.pi = response.data.pi;
                        this.pi_details = response.data.pi_details;
                        this.attributes.sales_contract = response.data.sales_contract;
                        this.total_others = response.data.pi_details.total_others;
                        this.total_thread = response.data.pi_details.total_thread;
                        this.total_zipper = response.data.pi_details.total_zipper;
                        this.items_key = response.data.pi_details.items_key;
                        this.bom_items = response.data.bom_items;
                        setTimeout(() => this.dataLoading = false, 200);
                        
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            addNewItems(){
                $("#right_modal_common").modal('show');
            },
            allItemChecked()
            {
                let self = this;
                let checkAll = false;
                Object.values(this.orderList).forEach(function callback(value, index) {
                    let x = 'item-'+value.id;
                    // console.log(x,document.getElementById(x));

                    if(document.getElementById(x) != null)
                    {
                        if(document.getElementById(x).checked == false && document.getElementById(x).disabled == false)
                        {
                            checkAll = true;
                        }
                    }
                });

                if(checkAll)
                {
                    document.getElementById('itemAll').checked = false;
                }
                else
                {
                    document.getElementById('itemAll').checked = true;
                }

                if(Object.values(this.orderList).length == 0)
                {
                    document.getElementById('itemAll').checked = false;
                }

                /*Object.values(self.selectedItems).forEach((item) => {
                    this.check_garment_qty += parseInt(item.garments_qty);
                });*/
            },
            itemOnChange(item, event){
                let qty = 0;
                if(item.garments_qty !== '' && item.garments_qty !== null){
                    qty = item.garments_qty;
                }
                let req_qty = item.precost_req_qty;
                if(event.target.checked){
                    this.check_garment_qty += parseInt(qty);
                    this.check_req_qty += parseFloat(req_qty);
                }else{
                    this.check_garment_qty -= parseInt(qty);
                    this.check_req_qty -= parseFloat(req_qty);
                }
            },
            allChecked() {
                this.check_garment_qty = 0;
                this.check_req_qty = 0;
                // let reQty = 0;
                if ( document.getElementById('itemAll').checked==true) {

                    for (let i = 0; i < Object.values(this.orderList).length; i++)
                    {
                        if(this.orderList[i].garments_qty !== '' && this.orderList[i].garments_qty !== null){
                            this.check_garment_qty += parseInt(this.orderList[i].garments_qty);
                            this.check_req_qty += parseFloat(this.orderList[i].precost_req_qty);
                        }

                        if(document.getElementById('item-'+this.orderList[i].id).disabled== false && document.getElementById('item-'+this.orderList[i].id).checked == false)
                        {
                            document.getElementById('item-'+this.orderList[i].id).checked = true;
                            this.selectedItems.push(this.orderList[i]);
                        }
                    }
                }
                if (document.getElementById('itemAll').checked==false) {
                    for (let i = 0; i < Object.values(this.orderList).length; i++)
                    {
                      if(document.getElementById('item-'+this.orderList[i].id).disabled== false)
                      {
                         document.getElementById('item-'+this.orderList[i].id).checked = false;
                      }

                      for (let j = 0; j < Object.values(this.selectedItems).length; j++)
                        {
                        if(this.selectedItems[j].id == this.orderList[i].id)
                        {
                         this.selectedItems.splice(j, 1);
                        }

                        }
                    }
                    this.check_garment_qty = 0;
                    this.check_req_qty = 0;
                   // this.selectedItems=[];
                }
                // this.check_req_qty = reQty;
            },
            selectedOk(){
                if(this.selectedItems.length > 0){
                    $('.app-loader').show();
                    let baseUrl = this.url+'/merch/selected-order-item-booking';
                    if(this.fields.booking_category === 'Greige'){
                        baseUrl = this.url+'/merch/selected-order-group-item-booking';
                    }
                    axios.post(baseUrl, {
                        booking_supplier_id:this.fields.booking_supplier_id,
                        buyer_id:this.fields.buyer_id,
                        po_status:this.fields.po_status,booking_category:this.fields.booking_category,items:this.selectedItems})
                    .then(response => {
                        $('.app-loader').hide();
                        if(this.fields.booking_category == 'Greige'){
                            this.bookingGreigeFlag = true;
                        }else{
                            this.bookingGreigeFlag = false;
                        }

                        // console.log(response.data)
                        if(response.data.type === 'success'){
                            this.dataLoading = false;
                            this.getdata = response.data.value;
                            this.singleBom = {};
                            this.editIndex = '';
                            this.fields.description = '';
                            if(this.fields.booking_category == 'Greige'){
                                this.summary = response.data.summary;
                            }else{
                                this.summary = response.data.summary.item;
                                this.fields.shipment_date = this.attributes.date;
                                if (response.data.summary.item[0].item_name === 'Thread' || response.data.summary.item[0].item_name === 'D-CORE') {
                                    this.editIndex = "";
                                    this.fields.description = response.data.summary.item_description;
                                    this.shades = response.data.shades;
                                    this.thread_brands = response.data.thread_brands;
                                    this.singleBom = response.data.summary.item;
                                } else if (response.data.summary.item[0].item_name === 'Zipper' || response.data.summary.item[0].item_name === 'Hidden Zipper' || response.data.summary.item[0].item_name === 'Drawcord') {
                                    this.editIndex = "";
                                    this.fields.description = response.data.summary.item_description;
                                    this.tapes = response.data.tapes;
                                    this.article_measurements = response.data.article_measurements;
                                    this.singleBom = response.data.summary.item;
                                    this.zipperOnLoadComponentCalcultation();
                                }else{
                                    this.dataLoading = true;
                                }

                            }
                            $('.close').click();
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error);
                        console.log('error');
                    })
                }else{
                    $.notify('No item choose!', 'error');
                }
            },
            allCheckedReset()
            {

                this.check_garment_qty = 0;
                this.check_req_qty = 0;
              // console.log(this.chooseItem);
                Object.values(this.chooseItem).forEach(function callback(value, index) {
                    let x = 'item-'+value.id;
                    value.selectedItems = false;
                    if(value.id != null){
                        document.getElementById(x).checked = false;
                    }

                });

                this.selectedItems=[];

                document.getElementById('itemAll').checked = false;

                // for (let i = 0; i <Object.values(this.orderList).length; i++)
                //     {
                //         // console.log(this.orderList[i].checked+'\n');
                //         console.log(this.orderList).indexOf(this.orderList[i]);
                //      document.getElementById('item-'+this.orderList[i].id).checked = false;

                //     }

            },
        },
    }
</script>
<style scoped>
    .color-bar1 li {
        display: inline-block;
        vertical-align: middle;
        width: auto;
        height: 20px;
        font-size: 14px;
    }
    .badge-dark, .bg-dark {
        background: linear-gradient(to right,#aaa 0,#aaa 100%);
    }
    .has-float-text p {
        top: 10px;
    }
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(45vh);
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

    .sticky-heading{
        position: sticky;
        top:62px;
        z-index: 999;
        background: #f0f0f0;
        box-shadow: 0 0.5px 1px 0px rgba(0,0,0,0.2);

    }
    .has-float-label label, .has-float-label > span
    {
        z-index: 0 !important;
    }
    .disable-color::after{
        background-color: #c8c8c8;
    }
</style>
