<template>
    <div class="row">
        <div class="col-sm-3 pl-2 pr-2">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6>Article Construction & Composition </h6>
                        </div>
                        <div class="panel-body">
                            <form class="form-horizontal" >
                                <div class="form-group  has-required has-float-label select-search-group mb-10">
                                    <v-select
                                        v-model="fields.supplier"
                                        :options="supplier"
                                        label="sup_name" id="supplier"
                                        :reduce="(sup) => sup.sup_id"
                                        placeholder="Select Please..."

                                    ></v-select>
                                    <label for="supplier">Supplier</label>
                                </div>

                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="art_name" value=""
                                            name="art_name" v-model="fields.art_name"  placeholder=""
                                            class="form-control" autocomplete="off"/>
                                    <label for="art_name">  Article Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="composition" value=""
                                            name="composition" v-model="fields.composition"  placeholder=""
                                            class="form-control" autocomplete="off"/>
                                    <label for="composition">  Composition </label>
                                </div>

                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="construction"
                                            value="" v-model="fields.construction" name="construction"
                                            placeholder="" class="form-control"
                                            autocomplete="off"/>
                                    <label for="construction">Construction</label>
                                </div>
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
            btnDisable:false,
            btnLoader:false,
            dialogDelete: false,
            dialog: false,
            buttonType:'Add',
            dataUrl: "/merch/setup/article-datas",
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
                    title: "Supplier",
                    type: "text",
                    key: "sup_name",
                    isVisible: true,
                    // isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Article",
                    type: "text",
                    key: "art_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Construction",
                    type: "text",
                    key: "construction",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Composition",
                    type: "text",
                    key: "composition",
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
                supplier:"",
                art_name: "",
                construction: "",
                composition: "",
            },

            supplier: [],

        };
    },
    created() {
        this.dataListGet();
    },
    computed: { },
    methods: {

        dataListGet(){

            let url = '/merch/setup/article-index';
            axios.get(url)
            .then(res => {
                this.supplier = res.data.supplier;
            })
            .catch(err=>{
                console.log(err);
            });
        },


        save(){

            if(this.btnDisable) return;
            let flag = false;

            if(!this.fields.supplier)
            {
                $.notify('Supplier is required','error');
                flag = true;
            }
            if(!this.fields.art_name)
            {
                $.notify('Article Name is required','error');
                flag = true;
            }
            if(!this.fields.construction)
            {
                $.notify('Construction is required','error');
                flag = true;
            }
            if(!this.fields.composition)
            {
                $.notify('Composition is required','error');
                flag = true;
            }
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                axios.post('/merch/setup/article-store-new',this.fields)
                .then(res => {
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
            this.fields = {
                id:data.id,
                supplier:data.mr_supplier_sup_id,
                art_name:data.art_name,
                construction:data.construction,
                composition:data.composition,
            };
            this.dialog = true;
            this.buttonType = 'Edit';
        },
        clearForm(){
            this.fields = {
                id: null,
                supplier:"",
                art_name: "",
                construction: "",
                composition: "",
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
