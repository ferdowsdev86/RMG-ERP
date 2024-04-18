<template>
    <div class="panel panel-info"> 
        <div class="panel-body">
            <DataTable
                :dataUrl="dataUrl"
                :columns="columns"
                ref="inside"
                :exports="exports"
            />
        </div> 
        <FabricInspectionModal v-if="fabricInspectionModal" :item="fabricInspectionData"
            @hideModal="fabricInspectionModal = false" />
    </div>
</template>

<script>
import DataTable from '../../DataTable.vue';
import FabricInspectionModal from "./FabricInspectionModal";

export default {
    name: "fabric_inspection_List",
    components: {
        DataTable,
        FabricInspectionModal
    },
    data() {
        return {
            fabricInspectionModal: false,
            fabricInspectionData: null,
            search: null,
            dataUrl: "/store_inventory/inspection/fabric-inspection-data",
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
                    title: "Invoice No.",
                    type: "text",
                    key: "inv_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Challan No",
                    type: "text",
                    key: "challan_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Color",
                    type: "text",
                    key: "ref_clr_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Article",
                    type: "text",
                    key: "art_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.data.articles[row.art_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: "85px",
                    render: row => this.data.buyers[row.mr_buyer_b_id]
                },
                {
                    title: "Supplier",
                    type: "text",
                    key: "mr_supplier_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.data.suppliers[row.mr_supplier_id]
                },
                {
                    title: "Package Qty",
                    type: "text",
                    key: "package",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Total Roll",
                    type: "text",
                    key: "total_roll",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Total Inv Yds",
                    type: "text",
                    key: "total_inv_yds",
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
                    render: row => 'inspection_fabric',
                    icon: row => row.inspection_entry_status == '1' ? 'las la-clipboard-list f-25 btn text-green':'las la-clipboard-list f-25 btn text-yellow',
                    action: row => this.inspectionAction(row),
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
        };
    },

    props: ["data"],

    mounted() { },
    created() {
        this.tableData = this.data.tableData;
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }
            return this.tableData;
        },
    },
    methods: {
        inspectionAction(item) {
            this.fabricInspectionModal = true;
            this.fabricInspectionData = item;
        },
    },
};
</script>
<style scoped>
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