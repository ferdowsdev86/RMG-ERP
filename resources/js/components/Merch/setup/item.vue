<template>
    <div class="row">
        <div class="col-sm-3 pl-2 pr-2">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6>Items</h6>
                        </div>
                        <div class="panel-body px-0">
                            <form class="form-horizontal" >
                                <div class="form-group has-float-label select-search-group mb-10">
                                    <v-select
                                        v-model="fields.mcat_id"
                                        :options="categoryList"
                                        label="mcat_name" id="Category_id"
                                        :reduce="(cat) => cat.mcat_id"
                                        placeholder="Select Please..."
                                        @input="categoryChange"
                                    ></v-select>
                                    <label for="Category_id">Main Category</label>
                                </div>
                                <div class="form-group has-float-label select-search-group mb-10">
                                    <v-select
                                        v-model="fields.msubcat_id"
                                        :options="subCategoryLists" @input="articlesList"
                                        label="msubcat_name" id="subCategory_id"
                                        :reduce="(scat) => scat.msubcat_id"
                                        placeholder="Select Please..."
                                    ></v-select>
                                    <label for="subCategory_id">Sub Category</label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="item_name" value=""
                                            name="item_name" v-model="fields.item_name"  placeholder=""
                                            class="form-control" autocomplete="off"/>
                                    <label for="item_name"> Item Name </label>
                                </div>
                                <div class="form-group has-float-label select-search-group mb-10">
                                    <v-select
                                        v-model="fields.uom"
                                        :options="uom" @input="articlesList"
                                        label="measurement_name" id="uom_id"
                                        :reduce="(u) => u.id"
                                        placeholder="Select Please..."
                                    ></v-select>
                                    <label for="uom_id">UOM</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="text" id="description"
                                            value="" v-model="fields.description" name="description"
                                            placeholder="" class="form-control"
                                            autocomplete="off"/>
                                    <label for="description">Description</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <v-select
                                        v-model="fields.depends"
                                        :options="dependsOn" @input="articlesList"
                                        label="name" id="depends"
                                        :reduce="(dn) => dn.id"
                                        placeholder="Select Please..."
                                    ></v-select>
                                    <label for="depends">Depends On</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.inventory_account_id"
                                        :options="Object.values(ledgers)" id="inventory_account_id" label="value"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please...">
                                    </v-select>
                                    <label for="inventory_account_id">Inventory Account</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.cwip_asset_account_id"
                                        :options="Object.values(ledgers)" id="cwip_asset_account_id" label="value"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please...">
                                    </v-select>
                                    <label for="cwip_asset_account_id">CWIP Account</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.expense_account_id"
                                        :options="Object.values(ledgers)" id="expense_account_id" label="value"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please...">
                                    </v-select>
                                    <label for="expense_account_id">Expense Account</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.asset_account_id"
                                        :options="Object.values(ledgers)" id="asset_account_id" label="value"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please...">
                                    </v-select>
                                    <label for="asset_account_id">Asset Account</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.asset_acc_dep_account_id"
                                        :options="Object.values(ledgers)" id="asset_acc_dep_account_id" label="value"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please...">
                                    </v-select>
                                    <label for="asset_acc_dep_account_id">Asset Accumulated Account</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.asset_dep_exp_account_id"
                                        :options="Object.values(ledgers)" id="asset_dep_exp_account_id" label="value"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please...">
                                    </v-select>
                                    <label for="asset_dep_exp_account_id">Asset Depreciation Expense Account</label>
                                </div>
                                <!-- <div class="form-group has-float-label select-search-group">
                                    <select v-model="selectedCategory">
                                        <option
                                            v-for="option in categories"
                                            :key="option.value"
                                            :value="option.value"
                                            :disabled="option.disabled"
                                            :style="{ color: option.disabled ? 'red' : 'black', paddingLeft: option.indent + 'px' }"
                                        >
                                            {{ option.label }}
                                        </option>
                                    </select>
                                    <label for="inventory_account_id">Inventory Account</label>
                                </div> -->
                                <!-- <div class="form-group has-float-label select-search-group">
                                    <select v-model="selectedCategory">
                                        <option
                                            v-for="option in categories"
                                            :key="option.value"
                                            :value="option.value"
                                            :disabled="option.disabled"
                                            :style="{ color: option.disabled ? 'red' : 'black', paddingLeft: option.indent + 'px' }"
                                        >
                                            {{ option.label }}
                                        </option>
                                    </select>
                                    <label for="inventory_account_id">Consumption Account</label>
                                </div> -->
                                <!-- <div class="form-group has-float-label select-search-group mb-10">
                                    <select id="debit_acc" name="debit_account" class="form-control" required>
                                        <option value="">Select Account</option>
                                        <option disabled style="color: red !important;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[1020103] Work-in-progress</option>
                                        <option data-closing-balance="0" value="102010301">
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010301] Cutting
                                        </option>
                                        <option data-closing-balance="0" value="102010302">
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010302] Sewing
                                        </option>
                                        <option data-closing-balance="0" value="102010303">
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010303] Washing
                                        </option>
                                        <option data-closing-balance="0" value="102010304">
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010304] Finishing
                                        </option>
                                        <option data-closing-balance="0" value="102010305">
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010305] Packing
                                        </option>
                                    </select>
                                    <label for="march_article_id">Debit Account</label>
                                </div> -->

                                <div class="row mt-3 pl-3">
                                    <div class="form-group  mr-3">
                                        <button class="btn btn-outline-danger" type="button" @click="clearForm()">
                                            <i class="fa fa-refresh"></i> Clear
                                        </button>
                                    </div>
                                    <div class="form-group ml-3">

                                        <button class="btn btn-outline-success" type="button" @click="save()">
                                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> {{ buttonType === 'Add' ? 'Save' : 'Update' }}
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-9">
            <div class="panel panel-info">
                <div class="panel-body color-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
import { http } from "@/http";
export default {
    name: "itemList",
    components: {
        DataTable
    },
    data() {
        return {
            // baseUrl: window.location,
            btnDisable:false,
            btnLoader:false,
            dialogDelete: false,
            dialog: false,
            ledgers:[],
            all_ledgers:[],
            buttonType:'Add',
            dataUrl: "/merch/setup/itemsDatas",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Main Category",
                    type: "text",
                    key: "mcat_name",
                    isVisible: true,
                    // isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Sub Category",
                    type: "text",
                    key: "msubcat_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Item Name",
                    type: "text",
                    key: "item_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "UOM",
                    type: "text",
                    key: "uom",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Depends On",
                    type: "text",
                    key: "dependent",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },

                {
                    title: "Action",
                    type: "custom-link",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: row => '<button type="button" class="btn btn-primary btn-sm"><i class="ace-icon fa fa-pencil bigger-120 text-white"></i></button>',
                    icon: row => 'ace-icon fa fa-pencil bigger-120',
                    action: row => this.editData(row),
                },
            ],
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            dialog: false,
            mcat_id:'',
            fields: {
                id: null,
                mcat_id:"",
                msubcat_id: "",
                item_name: "",
                uom: "",
                description: "",
                depends: "",
                debit_account:'',
                cogs_account_id:'',
                inventory_account_id:'',
                cwip_asset_account_id:'',
                expense_account_id:'',
                asset_account_id:'',
                asset_acc_dep_account_id:'',
                asset_dep_exp_account_id:''
            },

            groups: [],
            categoryList: [],
            cat_list: [],
            itemList: [],
            uom: [],
            buyerList: [],
            accounts: [],
            subCategoryList:[],
            subCategoryLists:[],
            dependsOn:[],
            // categories: [
            //         { value: null, label: "[10201] Inventories", disabled: true, indent: 10 },
            //         { value: 287, label: "[1020104] Finished goods", disabled: false, indent: 20 },
            //         { value: 288, label: "[1020105] Goods in transit-Export", disabled: false, indent: 20 },
            //         { value: 540, label: "[1020109] Building maintenance materials", disabled: false, indent: 20 },
            //         { value: 545, label: "[1020114] Stationery", disabled: false, indent: 20 },
            //         { value: null, label: "[1020102] Raw Materials", disabled: true, indent: 10 },
            //         { value: 177, label: "[102010201] Fabrics", disabled: false, indent: 30 },
            //         { value: 178, label: "[102010202] Trims & Accessories", disabled: false, indent: 30 },
            //         { value: null, label: "[1020103] Work-in-progress", disabled: true, indent: 10 },
            //         { value: 282, label: "[102010301] Cutting", disabled: false, indent: 30 },
            //         { value: 283, label: "[102010302] Sewing", disabled: false, indent: 30 },
            //     ],
        };
    },
    created() {
        this.ledgerList();
        this.dataListGet();
    },
    computed: { },
    methods: {
        async ledgerList()
        {
            this.all_ledgers = [];
            this.ledgers = [];
            await axios.get('/accounting/ledger-report-coa-list')
            .then((res) => {
                this.all_ledgers = res.data;
                this.ledgers = this.all_ledgers;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        dataListGet(){
            let url = '/merch/setup/items-index';
            axios.get(url)
            .then(res => {
                this.groups = res.data.groups;
                this.categoryList = res.data.categoryList;
                this.cat_list = res.data.cat_list;
                this.itemList = res.data.itemList;
                this.uom = res.data.uom;
                this.buyerList =  res.data.buyerList;
                this.accounts =  res.data.accounts;
                this.subCategoryList = res.data.subCategoryList;
                this.dependsOn = res.data.dependsOn;
            })
            .catch(err=>{
                console.log(err);
            });
        },
        articlesList(selectedId){
            //
        },
        categoryChange() {
            if (this.fields.mcat_id == 1) {
                this.fields.debit_account = 177;
                this.fields.cogs_account_id = 177;
                this.fields.inventory_account_id = 177;
            } else if(this.fields.mcat_id == 2 ) {
                this.fields.debit_account = 283;
                this.fields.cogs_account_id = 283;
                this.fields.inventory_account_id = 283;
            } else if(this.fields.mcat_id == 3) {
                this.fields.debit_account = 287;
                this.fields.cogs_account_id = 287;
                this.fields.inventory_account_id = 287;
            } else if(this.fields.mcat_id == 4 ) {
                this.fields.debit_account = 835;
                this.fields.cogs_account_id = 835;
                this.fields.inventory_account_id = 835;
            } else if(this.fields.mcat_id == 5) {
                this.fields.debit_account = 178;
                this.fields.cogs_account_id = 178;
                this.fields.inventory_account_id = 178;
            }
            this.subCategoryLists = this.subCategoryList[this.fields.mcat_id];

        },
        updateColor() {
            axios.post('/merch/setup/item_update-ajax', {
                clr_id: this.fields.id,
                main_reference: this.fields.mainReference,
                second_reference: this.fields.secondReference,
                additional_reference: this.fields.additionalReference,
                tape_color: this.fields.tapeColor,
                march_article: this.fields.article
            })
            .then(response => {
                $.notify(response.data.msg, response.data.type);
                if (response.data.type === 'success') {
                    $('#color-edit-modal').modal('show');
                }
            })
            .catch(error => {
                if (error.response && error.response.data.errors) {
                    Object.values(error.response.data.errors).forEach(errorMsg => {
                        $.notify( errorMsg, 'error');
                    });
                } else {
                    console.error(error);
                }
            });
        },

        save(){
            if(this.btnDisable) return;
            let flag = false;

            console.log(this.fields);

            if(!this.fields.mcat_id)
            {
                $.notify('Main Category is required','error');
                flag = true;
            }
            if(this.fields.mcat_id == 1 && !this.fields.msubcat_id)
            {
                $.notify('Sub Category is required','error');
                flag = true;
            }
            if(!this.fields.item_name)
            {
                $.notify('Item Name is required','error');
                flag = true;
            }
            if(!this.fields.uom)
            {
                $.notify('UOM is required','error');
                flag = true;
            }
            // if(!this.fields.depends)
            // {
            //     $.notify('UOM is required','error');
            //     flag = true;
            // }
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                axios.post('/merch/setup/item-store-new',this.fields)
                .then(res => {
                    console.log(res);
                    this.btnDisable = this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    this.dialog=false;
                    this.$refs.inside.getListData();
                    this.clearForm();
                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },
        editData(data)
        {
            // console.log(data);
            this.fields = {
                id:data.id,
                mcat_id:data.mcat_id,
                msubcat_id:data.mr_material_sub_cat_id,
                item_name:data.item_name,
                uom:data.uom,
                description:data.description,
                depends:data.depends,
                debit_account: data.debit_account ? parseInt(data.debit_account) : '',
                cogs_account_id: data.cogs_account_id ? parseInt(data.cogs_account_id) : '',
                inventory_account_id: data.inventory_account_id ? parseInt(data.inventory_account_id) : '',
                cwip_asset_account_id: data.cwip_asset_account_id ? parseInt(data.cwip_asset_account_id) : '',
                expense_account_id: data.expense_account_id ? parseInt(data.expense_account_id) : '',
                asset_account_id: data.asset_account_id ? parseInt(data.asset_account_id) : '',
                asset_acc_dep_account_id: data.asset_acc_dep_account_id ? parseInt(data.asset_acc_dep_account_id) : '',
                asset_dep_exp_account_id: data.asset_dep_exp_account_id ? parseInt(data.asset_dep_exp_account_id) : ''
                // description:data.description,
                // tape_color:parseInt(data.tape_clr_id),
                // art_name:parseInt(data.article),
            };
            // console.log(this.fields);
            this.categoryChange();
            this.dialog = true;
            this.buttonType = 'Edit';
        },
        clearForm(){
            this.fields = {
                mcat_id:"",
                subcategory_name: "",
                item_name: "",
                uom: "",
                description: "",
                depends:0,
                debit_account:'',
                cogs_account_id:'',
                inventory_account_id:'',
                cwip_asset_account_id:'',
                expense_account_id:'',
                asset_account_id:'',
                asset_acc_dep_account_id:'',
                asset_dep_exp_account_id:''
            };
            this.buttonType = 'Add';
        }
    }
};
</script>
<style>
    .color-list .col-sm-12.col-md-12 {
        padding-top: 0px;
    }
</style>
