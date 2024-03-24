<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb align-center">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="javascript:void(0)">Store</a>
                </li>
                <li>
                    <a href="javascript:void(0)">Setup</a>
                </li>
                <li class="active">Shrinkage Group</li>
                <li class="top-nav-btn">
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Add New">
                        <i class="fa fa-plus"></i> Add New
                    </a>
                </li>
            </ul>
        </div>
        <v-spacer></v-spacer>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <v-app>
                        <v-main>
                            <div class="panel-body">
                                <DataTable
                                    :dataUrl="dataUrl"
                                    :columns="columns"
                                    ref="inside"
                                    :exports="exports"
                                />
                            </div>
                        </v-main>
                    </v-app>
                </div>
            </div> 
        </div>
    </div>
</template>
<script>
import DataTable from "../../DataTable.vue";
export default {
    name: "shrinkageGroup",
    components: {
        DataTable
    },
    data() {
        return {
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                name:""
            },
            dataUrl: "/store_inventory/setup/shrinkage_group_data_list",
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
                    title: "Unit",
                    type: "text",
                    key: "unit_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.attributes.unit[row.unit_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.attributes.buyer[row.buyer_id]
                },
                {
                    title: "Group",
                    type: "text",
                    key: "group",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Stage",
                    type: "select",
                    options: [
                        {
                            "label" : "All Cotton & Spandex",
                            "value" : "All Cotton & Spandex",
                        },
                        {
                            "label" : "Bi-stretch",
                            "value" : "Bi-stretch",
                        },
                        {
                            "label" : "Many",
                            "value" : "Many",
                        }
                    ],
                    selectedValue: "All Cotton & Spandex",
                    key: "stage",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '177px',
                },
                {
                    title: "Min Length",
                    type: "text",
                    key: "min_length_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Adjust Length",
                    type: "text",
                    key: "adjust_length_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Max Length",
                    type: "text",
                    key: "max_length_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Min Width",
                    type: "text",
                    key: "min_width_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Adjust Width",
                    type: "text",
                    key: "adjust_width_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Max Width",
                    type: "text",
                    key: "max_width_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                // {
                //     title: "Action",
                //     type: "action",
                //     key: "actions",
                //     isVisible: true,
                //     orderable: false,
                //     componentName: "action-button",
                //     textAlign: 'center',
                //     actions: [
                //         { label: "Edit", icon: "fa-pencil", action: this.editThreadBrand },
                //         { label: "Delete", icon: "fa-trash text-danger", action: this.deleteThreadBrand },
                //     ],
                // },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
        };
    },
    props: ["attributes"],
    created() {},
    computed: { },
    methods: {
       
    }

};
</script>
<style scoped type="text/css">
</style>