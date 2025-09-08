<template>
    <div>
        <div class="panel">
            <div class="panel-body">
                <DataTable
                    :dataUrl="dataUrl"
                    :columns="columns"
                    ref="inside"
                    :exports="exports"
                />
            </div>
        </div>
        <StatementView v-if="statementModal" :statement="single_statement" @hideModal="statementModal = false" />
    </div>
</template>

<script>
import StatementView from './StView.vue';
import DataTable from '../../DataTable.vue';
export default {
    name:'BundleStatement',
    components: {
        StatementView,DataTable
    },
    data() {
        return {
            base_url:window.location.origin,
            statementModal: false,
            dataUrl: "/production/bundle-statement-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '40px',
                },
                {
                    title: "Code",
                    type: "custom-html",
                    key: "code",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '60px',
                    render: this.renderStNo,
                },
                {
                    title: "Unit",
                    type: "select",
                    options: [],
                    key: "unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.attributes.unit_list[row.unit_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Order No",
                    type: "text",
                    key: "order_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '110px',
                },
                {
                    title: "Color",
                    type: "text",
                    key: "clr_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                },
                {
                    title: "Cut No",
                    type: "text",
                    key: "cut_marker",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '50px',
                },
                {
                    title: "St. Date",
                    type: "date",
                    key: "statement_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '110px',
                },
                {
                    title: "Line",
                    type: "text",
                    key: "line_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Qty",
                    type: "text",
                    key: "total_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '50px',
                },
                {
                    title: "Created By",
                    type: "text",
                    key: "created_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '70px',
                },
                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    width: '50px',
                    actions: [
                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.st_view,
                            disabled: () => false
                        },
                    ],
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            single_statement: {},
            units:[]
        };
    },
    props: ['attributes'],
    mounted() {
        //
    },
    created() {
        this.loadHeaderItem();
        this.units =  Object.entries(this.attributes.unit_list).map(([id, name]) => ({id:parseInt(id),name}));
    },
    watch: {
        // 
    },

    methods: {
        loadHeaderItem(){
            const unitOptions = Object.keys(this.attributes.unit_list).map(key => ({ value: key, label: this.attributes.unit_list[key] }));
            const unitColumn = this.columns.find(column => column.key === 'unit_id');
            if (unitColumn) {
                unitColumn.options = unitOptions;
            }
        },
        renderStNo(row) {
            return `<a class="add-new" data-type="StatementView"
             data-toggle="tooltip" data-placement="top" title="Statement View">
                 ${row.code}
            </a>`;
        },
        st_view(row) {
            this.single_statement = row;
            this.statementModal = true;   
        }
    }
}
</script>

<style scoped>

</style>
