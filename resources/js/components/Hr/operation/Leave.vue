<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pi-list">
                <DataTable
                    :dataUrl="dataUrl"
                    :columns="columns"
                    ref="inside"
                    :exports="exports"
                />
            </div>
        </div>
    </div>
</template>
<script>
import moment from 'moment';
import DataTable from '../../DataTable.vue';

export default {
    name: "Leave",
    components: {
        DataTable
    },
    props: [
        'units',
        'departments',
        'names'
    ],
    data() {
        return {
			fabricInspectionModal: false,
            fabricInspectionData: null,
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            translation: false,
            fields: {
                name:""
            },
            dataUrl: "/hr/operation/leaves-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '12px',
                },
                {
                    title: "ID",
                    type: "text",
                    key: "associate_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '70px',
                },
                {
                    title: "Name",
                    type: "text",
                    key: "as_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Unit",
                    type: "text",
                    key: "hr_unit_short_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Department",
                    type: "text",
                    key: "hr_department_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Leave Type",
                    type: "text",
                    key: "leave_type",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Applied Date",
                    type: "text",
                    key: "leave_applied_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Leave From",
                    type: "text",
                    key: "leave_from",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Leave To",
                    type: "text",
                    key: "leave_to",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "File",
                    type: "text",
                    key: "file",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderFile
                },
                {
                    title: "Status",
                    type: "text",
                    key: "leave_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderStatus
                },

            ],
            exports: {
                csv: "",
                excel: "",
                pdf: "",
                print: "",
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
        };
    },
    created() { },
    computed: { },
    methods: {
        renderStatus(row) {
            let html = '';
            if(row.leave_status == 1){
                html += `<span class="badge badge-pill badge-primary">Approved</span>`;
            }else if(row.leave_status == 2){
                html += `<span class="badge badge-pill badge-danger">Declined</span>`;
            }else if(row.leave_status == 3){
                html += `<span class="badge badge-pill badge-warning">Processing</span>`;
            }else{
                html += `<span class="badge badge-pill badge-warning">Applied</span>`;
            }
            return html;
        },
        renderFile(row){
            let html = '';
            if(row.file){
                html = `<a :href='${row.file}' download><i class="fa fa-file bigger-200"></i></a>`;
            }
        }
    }
};
</script>
<style scoped>
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
</style>
