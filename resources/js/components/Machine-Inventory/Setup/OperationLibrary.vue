<template>
    <div class="row">
        <div class="col-sm-3 pl-2 pr-2">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6>Operation Library</h6>
                        </div>
                        <div class="panel-body px-0">
                            <form class="form-horizontal" >
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="operation_name" v-model="fields.name" class="form-control"/>
                                    <label for="operation_name">Operation Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                    <label>Operation Type</label>
                                    <div class="custom-input-div">
                                        <input type="radio" class="mr-2" name="type_1" id="type_1" value="1" v-model="fields.type" /> Critical
                                        <input type="radio" class="ml-3 mr-2" name="type_2" id="type_2" value="2" v-model="fields.type" /> Non Critical
                                    </div>
                                </div>

                                <div class="form-group text-right">
                                    <button class="btn btn-outline-danger mr-3" type="button" @click="clearForm()">
                                        <i class="fa fa-refresh"></i> Clear
                                    </button>

                                    <button class="btn btn-outline-success" type="button" @click="save()">
                                        <i :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'" class="fa"></i> {{ fields.id ? 'Update' : 'Save' }}
                                    </button>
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
export default {
    name: "OperationLibrary",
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
            dataUrl: "/industrial_engineering/new-operation-library-list",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                // {
                //     title: "Code",
                //     type: "text",
                //     key: "code",
                //     isVisible: true,
                //     isFilter: true,
                //     orderable: true,
                //     textAlign: 'center',
                // },
                {
                    title: "Name",
                    type: "text",
                    key: "name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Type",
                    type: "text",
                    key: "type",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: this.operationType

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
                process_name: "",
                elc_status: "2",
                elc_head_mail_time: "",
                factory_head_mail_time: "",
            },
        };
    },
    created() {
        // this.dataListGet(); 103.233.65.150:8050
    },
    computed: { },
    methods: {
        operationType(row)
        {
            let styleStatus = null;
            let backgroundColor = null;
            if(parseInt(row.type) === 1)
            {
                styleStatus = 'Critical';
                backgroundColor = 'badge-danger';
            }else{
                styleStatus = 'Non Critical';
                backgroundColor = 'badge-success';
            }

            return `<span class="badge ${backgroundColor}">
                        ${styleStatus}
                    </span>`;
        },

        save(){
            if(this.btnDisable) return;
            if(!this.fields.name)
            {
                $.notify('Operation Name is required','error');
                return
            }
            if(!this.fields.type)
            {
                $.notify('Operation type is required','error');
                return
            }
            this.btnDisable = this.btnLoader = true;
            axios.post('new-operation-library',this.fields)
            .then(res => {
                this.btnDisable = this.btnLoader = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.$refs.inside.getListData();
                    this.clearForm();
                }
            })
            .catch(err=>{
                console.log(err);
            });
        },
        editData(data)
        {
            this.fields = {
                id:data.id,
                name:data.name,
                type: data.type
            };
        },

        clearForm(){
            this.fields = {
                id: null,
                name: "",
                type: "",
            };
        }
    }
};
</script>
<style scoped>
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
</style>
