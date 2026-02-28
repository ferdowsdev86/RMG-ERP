<template>
    <div class="row">
        <div class="col-sm-3 pl-2 pr-2">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6>Color</h6>
                        </div>
                        <div class="panel-body">
                            <form class="form-horizontal" >
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="march_color" value=""
                                            name="march_color" v-model="fields.march_color"  placeholder=""
                                            class="form-control" autocomplete="off"/>
                                    <label for="march_color"> Main Reference </label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="text" id="march_color_code"
                                            value="" v-model="fields.march_color_code" name="march_color_code"
                                            placeholder="" class="form-control"
                                            autocomplete="off"/>
                                    <label for="march_color_code">Second Reference</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="text" id="march_additional_name"
                                            value="" v-model="fields.march_additional_name"
                                            name="march_additional_name" placeholder=""
                                            class="form-control" autocomplete="off"/>
                                    <label for="march_additional_name">Additional Reference</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.tape_color"
                                        :options="tapeColors" @input="articlesList"
                                        label="tape_color" id="id"
                                        :reduce="(color) => color.id"
                                        placeholder="Select Please..."
                                    ></v-select>
                                    <label for="tape_color_id">Tape Color</label>
                                </div>
                                <div class="form-group has-float-label select-search-group mb-10">
                                    <v-select
                                        v-model="fields.art_name"
                                        :options="articles" @input="articlesList"
                                        label="art_name" id="id"
                                        :reduce="(art) => art.id"
                                        placeholder="Select Please..."
                                    ></v-select>
                                    <label for="march_article_id">Article</label>
                                </div>

                                <!-- Omee -->

                                <div class="form-group has-float-label">
                                    <input type="text" id="fabric_composition"
                                            value="" v-model="fields.fabric_composition" name="fabric_composition"
                                            placeholder="" class="form-control"
                                            autocomplete="off"/>
                                    <label for="fabric_composition">Fabric Composition</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="text" id="description_of_goods"
                                            value="" v-model="fields.description_of_goods" name="description_of_goods"
                                            placeholder="" class="form-control"
                                            autocomplete="off"/>
                                    <label for="description_of_goods">Description of Goods</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.hs_code"
                                        :options="hsCodes"
                                        label="hs_code" id="id"
                                        :reduce="(hsCodes) => hsCodes.id"
                                        placeholder="Select Please..."
                                    ></v-select>
                                    <label for="hs_code">HS Codes</label>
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
    name: "colorList",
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
            buttonType:'Add',
            dataUrl: "/merch/setup/colors-data",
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
                    title: "Main Reference",
                    type: "text",
                    key: "clr_name",
                    isVisible: true,
                    // isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Second Reference",
                    type: "text",
                    key: "clr_code",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Additional Reference",
                    type: "text",
                    key: "clr_addt_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Tape Color",
                    type: "text",
                    key: "tape_color",
                    isVisible: true,
                    isFilter: false,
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
                    textAlign: 'center',
                },
                {
                    title: "Fabric Composition",
                    type: "text",
                    key: "fabric_composition",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Description of Goods",
                    type: "text",
                    key: "description_of_goods",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "HS Code",
                    type: "text",
                    key: "hs_code",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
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
            fields: {
                id: null,
                mainReference: "",
                secondReference: "",
                additionalReference: "",
                tapeColor: null,
                article: null,
                fabricComposition: "",
                descriptionOfGoods: "",
                hsCode: null,
            },

            tapeColors: [],
            articles: [],
            hsCodes: [],
        };
    },
    created() {
        this.dataListGet();
    },
    computed: { },
    methods: {

        dataListGet(){
            let url = '/merch/setup/color-index';
            axios.get(url)
            .then(res => {
                this.tapeColors = res.data.tape_color;
                this.articles = res.data.article;
                this.hsCodes = res.data.hs_codes;
            })
            .catch(err=>{
                console.log(err);
            });
        },
        articlesList(selectedId){
            //
        },

        addData(){
            alert('sss');
            // this.ledgerList();
            // this.unitList();
            this.fields = {
                id:"",
                name:"",
                payable_ledger_id:"",
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Utilitie Add`;
            this.editIndex = '';
        },

        updateColor() {
            axios.post('/merch/setup/item_update-ajax', {
                clr_id: this.fields.id,
                main_reference: this.fields.mainReference,
                second_reference: this.fields.secondReference,
                additional_reference: this.fields.additionalReference,
                tape_color: this.fields.tapeColor,
                march_article: this.fields.article,
                fabric_composition: this.fields.fabricComposition,
                description_of_goods: this.fields.descriptionOfGoods,
                hs_code: this.fields.hsCode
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
            if(!this.fields.march_color)
            {
                $.notify('Main Reference is required','error');
                flag = true;
            }
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                axios.post('colorstore',this.fields)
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
            console.log(data);
            // this.dataListGet();
            this.fields = {
                id:data.id,
                clr_id:data.clr_id,
                march_color:data.clr_name,
                march_color_code:data.clr_code,
                march_additional_name:data.clr_addt_name,
                tape_color:parseInt(data.tape_clr_id),
                art_name:parseInt(data.article),
                fabric_composition:data.fabric_composition,
                description_of_goods:data.description_of_goods,
                hs_code:data.hs_code
            };
            this.dialog = true;
            this.buttonType = 'Edit';
        },
        clearForm(){
            this.fields = {
                march_color:"",
                march_color_code:"",
                march_additional_name:"",
                tape_color_id:"",
                article_id:"",
                fabric_composition:"",
                description_of_goods:"",
                hs_code:""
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
