<template>
    <div class="row">
        <div class="col-sm-3 pl-2 pr-2">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6>Process Grades</h6>
                        </div>
                        <div class="panel-body px-0">
                            <form class="form-horizontal" >
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="process_name" v-model="fields.process_name" class="form-control"/>
                                    <label for="process_name">Process Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                    <label>Need Electrician?</label>
                                    <div class="custom-input-div">
                                        <input type="radio" class="mr-2" name="elc_status_1" id="elc_status_1" value="1" v-model="fields.elc_status" /> Yes
                                        <input type="radio" class="ml-3 mr-2" name="elc_status_2" id="elc_status_2" value="2" @change="fields.elc_head_mail_time=null;fields.factory_head_mail_time=null;" v-model="fields.elc_status" /> No
                                    </div>
                                </div>
                                <template v-if="fields.elc_status === '1'">
                                    <div class="form-group has-required has-float-label" >
                                        <input type="text" id="elc_head_mail_time" v-model="fields.elc_head_mail_time" class="form-control"/>
                                        <label for="elc_head_mail_time">Sent Email to Head Electrician After (Minutes)</label>
                                    </div>
                                    <div class="form-group has-required has-float-label" >
                                        <input type="text" id="factory_head_mail_time" v-model="fields.factory_head_mail_time" class="form-control"/>
                                        <label for="factory_head_mail_time">Sent Email to Factory Head After (Minutes)</label>
                                    </div>
                                </template>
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
    name: "NptProcessLibrary",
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
            dataUrl: "/industrial_engineering/npt-process-library-list",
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
                    title: "Process Name",
                    type: "text",
                    key: "process_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Electrician Status",
                    type: "text",
                    key: "elc_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: this.elcStatus

                },
                {
                    title: "Electrician Head Mail Time (Minutes)",
                    type: "text",
                    key: "elc_head_mail_time",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',

                },
                {
                    title: "Factory Head Mail Time (Minutes)",
                    type: "text",
                    key: "factory_head_mail_time",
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
        elcStatus(row)
        {
            let styleStatus = null;
            let backgroundColor = null;
            if(parseInt(row.elc_status) === 1)
            {
                styleStatus = 'Yes';
                backgroundColor = 'btn-success';
            }else{
                styleStatus = 'No';
                backgroundColor = 'btn-danger';
            }


            return `<button class="btn btn-xs p-2 ${backgroundColor}">
                        ${styleStatus}
                    </button>`;
        },

        save(){
            if(this.btnDisable) return;
            if(!this.fields.process_name)
            {
                $.notify('Process Name is required','error');
                return
            }
            if(!this.fields.elc_status)
            {
                $.notify('Electrician Status is required','error');
                return
            }
            if(this.fields.elc_status === '1')
            {
                if(!this.fields.elc_head_mail_time)
                {
                    $.notify('Electrician Head Mail Time is required','error');
                    return
                }
                if(!this.fields.factory_head_mail_time)
                {
                    $.notify('Factory Head Mail Time is required','error');
                    return
                }
            }


            this.btnDisable = this.btnLoader = true;
            axios.post('npt-process-library',this.fields)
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
                process_name:data.process_name,
                elc_status: data.elc_status,
                elc_head_mail_time: data.elc_head_mail_time,
                factory_head_mail_time: data.factory_head_mail_time,
            };
        },

        clearForm(){
            this.fields = {
                id: null,
                process_name: "",
                elc_status: "2",
                elc_head_mail_time: "",
                factory_head_mail_time: "",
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
