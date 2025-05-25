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
                                    <input type="text" id="operation_name" v-model="fields.operation_name" class="form-control"/>
                                    <label for="operation_name">Operation Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                    <v-select
                                        v-model="fields.operation_type"
                                        :options="operation_types"
                                        label="key" id="operation_type"
                                        :reduce="(ot) => ot.value"
                                        placeholder="Choose type...">
                                    </v-select>
                                    <label for="operation_type">Operation Type</label>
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
                    title: "Operation Name",
                    type: "text",
                    key: "operation_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Type",
                    type: "text",
                    key: "operation_type",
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
                operation_name: "",
                operation_type: "",
            },
            operation_types:[
                { key: 'Very Critical', value: 1 },
                { key: 'Critical', value: 2 },
                { key: 'Semi Critical', value: 3 },
                { key: 'Basic', value: 4 }
            ]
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
            if(parseInt(row.operation_type) === 1)
            {
                styleStatus = 'Very Critical';
                backgroundColor = 'badge-danger';
            }else if(parseInt(row.operation_type) === 2)
            {
                styleStatus = 'Critical';
                backgroundColor = 'badge-warning';
            }else if(parseInt(row.operation_type) === 3)
            {
                styleStatus = 'Semi Critical';
                backgroundColor = 'badge-info';
            }else{
                styleStatus = 'Basic';
                backgroundColor = 'badge-primary';
            }

            return `<span class="badge ${backgroundColor}">
                        ${styleStatus}
                    </span>`;
        },

        save(){
            if(this.btnDisable) return;
            if(!this.fields.operation_name)
            {
                $.notify('Operation Name is required','error');
                return
            }
            if(!this.fields.operation_type)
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
                operation_name:data.operation_name,
                operation_type: data.operation_type ? parseInt(data.operation_type) : "",
            };
        },

        clearForm(){
            this.fields = {
                id: null,
                operation_name: "",
                operation_type: "",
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
