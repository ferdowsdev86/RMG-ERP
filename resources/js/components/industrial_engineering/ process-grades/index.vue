<template>
    <div class="row">
        <div class="col-sm-3 pl-2 pr-2">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6>Process Grades</h6>
                        </div>
                        <div class="panel-body">
                            <form class="form-horizontal" >
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="march_color" value=""
                                            name="march_color" v-model="fields.grade_name"  placeholder=""
                                            class="form-control" autocomplete="off"/>
                                    <label for="march_color">Grade Name </label>
                                </div>

                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.type"
                                        :options="processGradesType"
                                        label="text" id="id"
                                        :reduce="(color) => color.id"
                                        placeholder="Select Please..."
                                    ></v-select>
                                    <label for="tape_color_id">Type</label>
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
    name: "processGrades",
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
            processGradesType:[
                {id:1, text:'Top Process'},
                {id:2, text:'Bottom Process'}
            ],
            buttonType:'Add',
            dataUrl: "/industrial_engineering/process-grades-list",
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
                    title: "Grade Name",
                    type: "text",
                    key: "grade_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Type",
                    type: "text",
                    key: "type_name",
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
            fields: {
                id: null,
                grade_name: "",
                type: "",
            },
        };
    },
    created() {
        // this.dataListGet(); 103.233.65.150:8050
    },
    computed: { },
    methods: {


        save(){
            if(this.btnDisable) return;
            let flag = false;
            if(!this.fields.grade_name)
            {
                $.notify('Grade Name is required','error');
                flag = true;
            }
            if(!this.fields.type)
            {
                $.notify('Type is required','error');
                flag = true;
            }
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                axios.post('process-grades',this.fields)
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
                grade_name:data.grade_name,
                type:data.type,
                type:parseInt(data.type),
            };
            this.dialog = true;
            this.buttonType = 'Edit';
        },

        // product Category
        // opertion


        clearForm(){
            this.fields = {
                id: null,
                grade_name: "",
                type: "",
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
