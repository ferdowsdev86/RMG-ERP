<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-2 pr-0 pb-0">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col-sm-5 pr-0 pb-0">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.challan_id" :options="challans" :filterable="false" @search="onSearchInvoice" @input="getItem" label="label" :reduce="(challan) => challan.value" placeholder="Type To Search Challan No. ..."> <template slot="no-options">Type To Search Challan No....</template></v-select>
                            <label for="challan">Challan No</label>
                        </div>
                    </div>
                    <div class="col-sm-3 pr-0 pb-0">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.item" :options="items" label="label" :reduce="(type) => type" :placeholder="itemLoading?'Loading...':'Choose Type...'" id="item_type" :disable="itemLoading">
                            </v-select>
                            <label for="item">Item</label>
                        </div>
                    </div>
                    <div class="col-sm-1">
                        <button type="button" class="btn btn-outline-success btn-md" @click="onClickFilter()"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-info border-panel">
            <div class="panel-heading">
                <div class="row">
                    <div class="col">
                        Inventory Details 
                    </div>
                    <div class="col p-0">
                        <ul class="color-bar m-0 pl-0 pr-0">
                            <li><span class="color-label bg-default border-1"></span><span class="lib-label"> Not Bin </span></li>
                            <li><span class="color-label color-success"></span><span class="lib-label"> Already Bin </span></li>
                        </ul>
                    </div>
                    <div class="col">
                        <a @click="printAllSlip" style="float: right" id="slip" data-toggle="tooltip" data-placement="bottom" title="Slip Print" data-original-title="Slip Print" class="btn btn-sm btn-secondary hidden-print"><i aria-hidden="true" class="fa fa-barcode"></i></a>
                    </div>
                    <div class="col">
                        <span class="pull-right" v-if="selectedData.length > 0"> Total row: {{ selectedData.length }}, Total Qty: {{ total_qty }}</span>
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div v-if="resLoading">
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
                <div v-else-if="inv_data.length > 0">
                    <div class="panel border-1">
                        <div class="panel-body pb-0 fixed_making" >
                            <div class="row">
                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                    <thead class="top_fixed_area">
                                        <tr class="text-center active" v-if="fields.item.mr_cat_id === '1'">
                                            <th class="capitalize cursor-pointer text-center" width="50">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll($event)'>
                                            </th>
                                            <th class="vertical-align" width="120">
                                                <v-select v-model="search.sup_roll_no" :options="supplierRolls" :reduce="item=>item" id="supplier_rolls" placeholder="Supplier Roll"></v-select>
                                                <!-- Sup Roll                                             -->
                                            </th>
                                            <th class="vertical-align" width="120">
                                                <v-select v-model="search.factory_roll" :options="factoryRolls" :reduce="item=>item" id="factory_rolls" placeholder="Factory Roll"></v-select>
                                                <!-- Factory Roll -->
                                            </th>
                                            <th class="vertical-align" width="140">
                                                <v-select v-model="search.color" :options="colors" :reduce="item=>item" id="colors" placeholder="Color"></v-select>
                                            </th>
                                            <th class="vertical-align" width="80">Inv Yds</th>
                                            <th class="vertical-align" width="80">Act Width</th>
                                            <th class="vertical-align" width="120">
                                                <v-select v-model="search.style" :options="styles" :reduce="item=>item" id="styles" placeholder="Style"></v-select>
                                            </th>
                                            <th class="vertical-align" width="120">
                                                <v-select v-model="search.order" :options="orders" :reduce="item=>item" id="orders" placeholder="Order"></v-select>
                                            </th>
                                            <th class="vertical-align" width="80">
                                                <v-select v-model="search.article" :options="articles" :reduce="item=>item" id="articles" placeholder="articles"></v-select>
                                            </th>
                                            <th class="vertical-align" width="80">SG</th>
                                            <th class="vertical-align" width="80">Shade</th>
                                            <th class="vertical-align" width="80">Bin</th>
                                            <th class="vertical-align" width="20">Barcode</th>
                                        </tr>
                                        <tr class="text-center active" v-else>
                                            <th class="capitalize cursor-pointer text-center" width="50">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll($event)'>
                                            </th>
                                            <th class="vertical-align" width="120">Acc Code</th>
                                            <th class="vertical-align" width="120">Item</th>
                                            <th class="vertical-align" width="140">
                                                <!-- <input type="text" class="form-control" v-model="searchColor" id="color" placeholder="Color" @input="checkAll"> -->
                                                Color
                                            </th>
                                            <th class="vertical-align" width="120">Style</th>
                                            <th class="vertical-align" width="120">Order</th>
                                            <th class="vertical-align" width="80">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody class="xyz-body" v-if="fields.item.mr_cat_id === '1'">
                                        <template v-if="tableDataList.length > 0">
                                            <template v-for="value in tableDataList">
                                                <tr :class="value.already_bin?'table-success':''">
                                                    <td class="text-center">
                                                        <input type="checkbox" v-model="ids" :id="'checkbox_'+value.id" :value="value.id" @change='updateCheckall($event, value)' :disabled="value.already_bin">
                                                    </td>
                                                    <td>{{ value.sup_roll_no }}</td>
                                                    <td>{{ value.roll_no }}</td>
                                                    <td>{{ value.clr_add_name }}</td>
                                                    <td>{{ value.inv_yds }}</td>
                                                    <td>{{ value.act_yds }}</td>
                                                    <td>{{ value.stl_no }}</td>
                                                    <td>{{ value.order_code }}</td>
                                                    <td>{{ value.art_name }}</td>
                                                    <td>{{ value.shrinkage_group }}</td>
                                                    <td>{{ value.shade }}</td>
                                                    <td>{{ value.bin_name }}</td>
                                                    <td @click="printSlip(value.roll_no, value, value.ref_clr_name ? value.ref_clr_name : '' + value.clr_name ? value.clr_name : '');" class="text-center">
                                                        <barcode :value="value.roll_no" tag="svg"
                                                            :options="{ height: 15, width: 0.8, displayValue: false, }">
                                                        </barcode>
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="11" class="text-center">No result found!</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                    <tbody v-else>
                                        <template v-if="tableDataList.length > 0">
                                            <template v-for="value in tableDataList">
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox" v-model="ids" :id="'checkbox_'+value.id" :value="value.id" @change='updateCheckall($event, value)'>
                                                    </td>
                                                    <td>{{ value.acc_code }}</td>
                                                    <td>{{ fields.item.label }}</td>
                                                    <td>{{ value.clr_add_name }}</td>
                                                    <td>{{ value.stl_no }}</td>
                                                    <td>{{ value.order_code }}</td>
                                                    <td>{{ value.qty }}</td>
                                                </tr>
                                            </template>    
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="10" class="text-center">No result found!</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-info border-panel">
                        <div class="panel-body">
                            <div class='row'>
                                <div class='col-sm-2'>
                                    
                                </div>
                                <div class='col-sm-8'>
                                    <div class='row'>
                                        <div class="col-md-3 pr-0">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="warehouse" :options="wareHouseList" label="name" :reduce="sub_category=>sub_category" placeholder="Select Warehouse" @input="getBinInfoIdWise"> </v-select>
                                                <label for="sub_category">Ware House Name</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 pr-0">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.bin_id" :options="binList" label="name" :reduce="sub_category=>sub_category.id" placeholder="Select Bin" > </v-select>
                                                <label for="sub_category">Bin Name </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.receive_date" required>
                                                <label for="issueDate"> Receive Date</label>
                                            </div>
                                        </div>
                                        <div class='col-sm-3 pr0'>
                                            <div class="submit-invoice invoice-save-btn pull-right">
                                                <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <SlipPrint :data="slip_data" v-if="printDialog" class="slippart" style="display: none;"></SlipPrint>
        <AllSlipPrint :item="{rolls:filteredInspectionData}" v-if="allPrint" class="slippart" style="display: none;" />
    </div>
</template>
<script>
    import SlipPrint from './SlipPrint.vue';
    import AllSlipPrint from './AllSlipPrint.vue';

    import {http} from "@/http"

    export default {
        name: "storeInventoryBinAssign",
        components: {
            SlipPrint, 
            AllSlipPrint
        },
        data() {
            return {
                printDialog: false,
                allPrint: false,
                slip_data: {},
                filteredInspectionData: [],
                url: window.location.origin,
                errors:{},
                challans: [],
                items: [],
                inv_data: [],
                ids: [],
                selectedData: [],
                wareHouseList: [],
                binList: [],
                fields:{
                    challan_id: null,
                    item: null,
                    ware_house_id:null,
                    unit_id:null,
                    bin_id:null,
                    receive_date:null
                },
                total_qty:0,
                loading:false,
                itemLoading:false,
                resLoading:false,
                isCheckAll: false,
                searchSupRoll:'',
                searchFactoryRoll:'',
                searchColor:'',
                warehouse:null,
                colors: [],
                unitList: [],
                styles: [],
                orders: [],
                articles: [],
                factoryRolls: [],
                supplierRolls: [],
                search: {
                    color: null,
                    style: null,
                    order: null,
                    article: null,
                    factory_roll: null,
                    sup_roll_no: null,
                },
            };
        },
        props: ["attributes"],
        computed: {
            tableDataList()
            {
                let resultArray = $.map(
                    this.inv_data,
                    function (value, index) {
                        return [value];
                    }
                );

                if ((this.searchColor && this.searchColor.lenght != 0)) {
                    resultArray = resultArray.filter((item) => {
                        return ( 
                            (item.clr_add_name?.toLowerCase().includes(this.searchColor.toLowerCase().trim()))
                        );
                    });
                }

                if (this.search.color != null) {
                    resultArray = resultArray.filter((item) => {
                        return item.clr_name.includes(this.search.color)
                    });
                }

                if (this.search.style != null) {
                    resultArray = resultArray.filter((item) => {
                        return item.stl_no.includes(this.search.style)
                    });
                }

                if (this.search.order != null) {
                    resultArray = resultArray.filter((item) => {
                        return item.order_code.includes(this.search.order)
                    });
                }

                if (this.search.article != null) {
                    resultArray = resultArray.filter((item) => {
                        return item.art_name.includes(this.search.article)
                    });
                }

                if (this.search.factory_roll != null) {
                    resultArray = resultArray.filter((item) => {
                        return item.roll_no.includes(this.search.factory_roll)
                    });
                }

                if (this.search.sup_roll_no != null) {
                    resultArray = resultArray.filter((item) => {
                        return item.sup_roll_no.includes(this.search.sup_roll_no)
                    });
                }

                return resultArray;
            },
        },
        created() {
            this.unitList = this.attributes.unit;
            this.fields.receive_date = this.attributes.receive_date;
            this.loadWarehouse();
        },
        methods: {
            async loadWarehouse() {
                await axios.get(this.url + "/store_inventory/final_inventory/fabric_get_ware_house_list")
                    .then((response) => {
                        this.wareHouseList = response.data;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
                // this.getBinInfo();
            },
            getBinInfo() {
                axios.get(this.url + "/store_inventory/final_inventory/fabric_get_bin_list")
                    .then((response) => {
                        this.binList = response.data;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            getBinInfoIdWise() {
                this.fields.ware_house_id = this.warehouse.id;
                this.fields.unit_id = this.warehouse.unit_id;
                let wareHouseId = this.fields.ware_house_id;
                axios.get(this.url + "/store_inventory/final_inventory/fabric_get_bin_list_id_wise/" + wareHouseId)
                    .then((response) => {
                        this.binList = response.data;
                        this.fields.bin_id = null;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            onSearchInvoice(search, loading) {
                if(search != ''){
                    loading(true);
                    axios.get(`/store_inventory/reports/invoices?search_text=${search}`)
                    .then((response) => {
                        this.challans = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
                }
                
            },
            getItem(){
                this.itemLoading = true;
                this.fields.item = null;
                this.resetDetails();
                axios.get(this.url+'/store_inventory/reports/challan-item', {params:this.fields})
                .then((response) => {
                    if(response.data.type === 'error'){
                        $.notify(response.data.message, response.data.type);
                    } else {
                        if (response.data.value.length == 0) {
                            $.notify("No Item found against your selected challan. May be, `initial inventory` works is pending or not sent to inventory or there is no `four point` record.", 'error')
                        } else {
                            this.items = response.data.value;
                        }
                        this.itemLoading = false;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    this.itemLoading = false;
                });
            },
            resetDetails(){
                this.inv_data = [];
                // this.ids = [];
                // this.selectedData = [];
                // this.total_qty = 0;
                // this.inv_data = [];
                // this.checkAll();
            },
            onClickFilter(){
                if(this.fields.unit_id == null){
                    $.notify('Unit can not be null', 'error');
                    return ;
                }
                this.resLoading = true;
                axios.get(this.url+'/store_inventory/reports/challan-inventory', {params:this.fields})
                .then((response) => {
                    let data = response.data.value;
                    
                    let factoryRolls = [];
                    let supplierRolls = [];
                    let colors = [];
                    let styles = [];
                    let orders = [];
                    let articles = [];

                    data.map(item => {
                        colors[item.clr_id] = item.clr_name
                        styles[item.stl_id] = item.stl_no
                        orders[item.order_id] = item.order_code
                        articles[item.art_id] = item.art_name
                        factoryRolls[item.roll_no] = item.roll_no
                        supplierRolls[item.sup_roll_no] = item.sup_roll_no
                    });

                    this.colors = Object.values(colors);
                    this.styles = Object.values(styles);
                    this.orders = Object.values(orders);
                    this.articles = Object.values(articles);
                    this.factoryRolls = Object.values(factoryRolls);
                    this.supplierRolls = Object.values(supplierRolls);
                    
                    this.inv_data = response.data.value;
                    this.itemLoading = false;

                    this.resLoading = false;
                })
                .catch((error) => {
                    console.log(error);
                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, 'error');
                    }
                    this.errors = true;
                })
                .finally(() => {
                    this.itemLoading = false;
                });
            },
            checkAll(event){
                this.ids = [];
                this.selectedData = [];
                this.total_qty = 0;
                if (event.target.checked) {
                    this.isCheckAll = true;
                    if(this.tableDataList.length > 0){
                        Object.values(this.tableDataList).forEach((item) => {
                            if (item.already_bin == false) {
                                this.ids.push(item.id);
                                this.total_qty += parseInt(item.qty);
                                item.checked = "1";
                                this.selectedData.push(item);
                            }
                        });
                    }
                }
            },
            updateCheckall(event, value){
                // console.log(sPoId);
                this.total_qty = 0;
                if (event.target.checked) {
                    if(this.ids.length > 0)
                    {
                        Object.values(this.tableDataList).forEach((val1) => {
                            if(this.ids.includes(val1.id))
                            {
                                val1.checked = "1";
                                this.total_qty += parseInt(val1.qty);
                            }
                            else{
                                val1.checked = "0";
                            }
                        });
                    }
                    let listA = this.tableDataList.map((t) => t.id);
                    this.selectedData.push(value);
                    let allIncluded = listA.every((listA) => this.selectedData.includes(listA));
                    if(allIncluded){
                        this.isCheckAll = true;
                    }else{
                        this.isCheckAll = false;
                    }
                } else {
                    if (this.tableDataList.length != this.ids.length){
                        this.isCheckAll = false;
                    }else{
                        this.isCheckAll = true;
                    }
                    this.selectedData = this.selectedData.filter((v) => v !== value);
                    // if(this.searchOrder > 0) {
                    //     let selectedFilter = this.tableDataList.filter((val3) => val3.order_id === this.searchOrder);
                    //     if(selectedFilter.length === this.tableDataList.length){
                    //         this.isCheckAll = true;
                    //     }else{
                    //         this.isCheckAll = false;
                    //     }
                    // }
                    if(this.ids.length > 0)
                    {   
                        this.total_qty = 0;
                        Object.values(this.tableDataList).forEach((val5) => {
                            if(this.ids.includes(val5.id))
                            {
                                this.total_qty += parseInt(val5.qty);
                            }
                        });
                    }
                }
                // let listA = this.tableDataList.map((t) => t.id);
                // if(this.searchOrder || this.searchBrand || this.searchStyle || this.searchPO || this.searchSalesContract) {
                //     let allIncluded = listA.every((listA) => this.selectedData.includes(listA));
                //     if(allIncluded){
                //         this.isCheckAll = true;
                //     }else{
                //         this.isCheckAll = false;
                //     }
                // }
                if(this.tableDataList.length === 0) {
                    this.isCheckAll = false;
                }
            },
            formSubmit(){
                this.itemLoading = true;
                let flag = 0;
                let msg = '';
                if(this.fields.ware_house_id == null){
                    msg = 'Warehouse fields is required!';
                    flag = 1;
                }else if(this.fields.bin_id == null){
                    msg = 'Bin fields is required!';
                    flag = 1;
                }else if(this.ids.length === 0){
                    msg = 'No data selected!';
                    flag = 1;
                }
                if(flag === 0){
                    $(".app-loader").show();
                    this.fields.ids = this.ids;
                    this.fields.selectedData = this.selectedData;
                    axios.post(this.url+'/store_inventory/final_inventory/bin_inventory_store', this.fields)
                    .then((response) => {
                        $(".app-loader").hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type === 'success'){
                            location.reload();
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        $(".app-loader").hide();
                    });
                }else{
                    $.notify(msg, 'error');
                }
                
            },
            printSlip(roll_no, roll, color) {
                this.printDialog = false;
                roll.barcode_status = '1';

                http.get(`${this.url}/store_inventory/final_inventory/get_article_n_gate_in_data`, { params: { roll_no: roll_no } })
                    .then(response => {
                        this.slip_data.roll = roll;
                        this.slip_data.roll_no = roll_no;
                        this.slip_data.inv_yds = roll.inv_yds;
                        this.slip_data.sup_roll_no = roll.sup_roll_no;
                        this.slip_data.article = response.data.article;
                        this.slip_data.color = color;
                        this.slip_data.buyer = response.data.buyer;
                        this.slip_data.gate_in_data = response.data.gate_in_data;
                        this.printDialog = true;
                    })
            },
            printAllSlip() {
                let rolls = [];
                let y = [];
                this.tableDataList.map(x => {
                    rolls.push(x.roll_no)
                    y[x.roll_no] =  x;
                });

                // console.log(y)

                http.get(`${this.url}/store_inventory/final_inventory/get_article_n_gate_in_data`, { params: { roll_no: rolls } })
                    .then(response => {
                        let data = response.data
                        data = data.map(r => {
                            let roll = r.gate_in_data.roll_no;
                            
                            return {...r, ...y[roll]};
                        })

                        this.filteredInspectionData = data;

                        this.allPrint = true;

                        setTimeout(() => {
                            this.allPrint = false;
                        }, 10);
                    })
            }
        },
    };
</script>

<style scoped>
.fixed_making{
    height: calc(48vh);
    overflow: auto;
}
.form-group {
    margin-bottom: 5px;
}

.slider:before {
    height: 10px !important;
    width: 15px !important;
}

.type-active {
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}
.top_fixed_area td{
    background: #e5e5e5;
    position: sticky;
    top: 28px;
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

.border-panel {
    border-radius: 7px;
    border: 1px solid #ccc;
}
#autosuggest__input {
    outline: none;
    position: relative;
    display: block;
    border: 1px solid #616161;
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#autosuggest__input.autosuggest__input-open {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.autosuggest__results-container {
    position: relative;
    width: 100%;
}

.autosuggest__results {
    font-weight: 300;
    margin: 0;
    position: absolute;
    z-index: 10000001;
    width: 100%;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
    background: white;
    padding: 0px;
}

.autosuggest__results ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.autosuggest__results .autosuggest__results-item {
    cursor: pointer;
    padding: 15px;
}

#autosuggest ul:nth-child(1) > .autosuggest__results_title {
    border-top: none;
}

.autosuggest__results .autosuggest__results_title {
    color: gray;
    font-size: 11px;
    margin-left: 0;
    padding: 15px 13px 5px;
    border-top: 1px solid lightgray;
}

.autosuggest__results .autosuggest__results-item:active,
.autosuggest__results .autosuggest__results-item:hover,
.autosuggest__results .autosuggest__results-item:focus,
.autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}
.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}

.table-fiexed-section.table th {
    padding: 7px 5px;
    padding-bottom: 2px;
}
input::placeholder {
  font-weight: bold;
  opacity: 1;
  color: black;
}
.color-bar li {
    width: 50%;
}
.color-success{
    background:#c7eed8;
    color: #fff;
    border-color: #98dfb6;
}
</style>
