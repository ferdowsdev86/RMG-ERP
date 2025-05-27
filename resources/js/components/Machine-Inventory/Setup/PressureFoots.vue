<template>
    <div class="row">
        <div class="col-sm-3 pl-2 pr-2">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6>Pressure Foots Library</h6>
                        </div>
                        <div class="panel-body px-0">
                            <form class="form-horizontal" >
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="name" v-model="fields.name" class="form-control"/>
                                    <label for="name">Name </label>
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
    name: "PressureFoots",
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
            dataUrl: "/industrial_engineering/pressure-foots-list",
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
                    title: "Name",
                    type: "text",
                    key: "name",
                    isVisible: true,
                    isFilter: true,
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
                name: ""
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
            if(!this.fields.name)
            {
                $.notify('Name is required','error');
                return
            }

            this.btnDisable = this.btnLoader = true;
            axios.post('pressure-foots',this.fields)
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
            };
        },

        clearForm(){
            this.fields = {
                id: null,
                name: "",
            };
        }
    }
};
</script>

