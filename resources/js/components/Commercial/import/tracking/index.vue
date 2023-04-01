<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Tracking List
                                    <v-spacer></v-spacer>
                                    <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                        label="Search" single-line hide-details></v-text-field>
                                </v-card-title>
                            </div>
                            <div class="panel-body">
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search"
                                    class="elevation-2" >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template #item.order_no="{ item }" >
                                        <td v-html="item.order_no" style="word-wrap: break-word;border: thin solid rgba(0,0,0,.12); text-align: center;"></td>
                                    </template>
                                    <template #item.item_name="{ item }" >
                                        <td v-html="item.item_name" style="word-wrap: break-word;border: thin solid rgba(0,0,0,.12); text-align: center;"></td>
                                    </template>
                                    
                                    

                                    <template v-slot:item.actions="{ item }">
                                        <div class="btn-group">
                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false" title="Action">
                                                <i class="las la-cog action-icon-group"></i>
                                            </a>
                                            <div class="dropdown-menu"
                                                style=" position: absolute;  will-change: transform; top: -15px; left: 0px; transform: translate3d( -150px, -52px, 0px  ); ">
                                                <a :href="'/commercial/import/tracking_view/' + item.mr_booking_id + '?view_type=commercial_view'"
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"><i
                                                        class="ace-icon fa fa-eye bigger-120"></i>
                                                    <span class="text-black">View</span>
                                                </a>
                                            </div>
                                        </div>
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>
            </v-app>
        </div>
        
    </div>
</template>

<script>


export default {
    name: "Tracking_List",

    data() {
        return {
            loader: true,
            search: null,
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Category",
                    value: "category",
                    align: "center",
                    // width: "20%",
                    divider: true,
                },
                {
                    text: "Tracking No",
                    value: "mr_booking_id",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Style",
                    value: "style_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Order",
                    value: "order_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Item",
                    value: "item_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "buyer_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "supplier_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Booking Qty",
                    value: "booking_qty",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Assort Date",
                    value: "created_at",
                    align: "center",
                    width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Delivery Date",
                    value: "order_delivery_date",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
        };
    },

    props: ["data"],

    mounted() { },
    created() {
        this.tableData = this.data;
    },
    computed: {
        filteredData() {
            let conditions = [];

            // if (this.filterIlcNbrInput) {
            //     conditions.push(this.filterIlcNbr);
            // }
            // if (this.filterItemNameInput) {
            //     conditions.push(this.filterItemName);
            // }
            // if (this.filterItemCodeInput) {
            //     conditions.push(this.filterItemCode);
            // }
            // if (this.filterDescriptionInput) {
            //     conditions.push(this.filterDescription);
            // }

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
    },
};
</script>
<style >

</style>
