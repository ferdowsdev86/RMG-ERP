<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right">
                <a class="btn btn-primary btn-sm" @click="create">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Challan List
                                    <v-spacer></v-spacer>
                                    <v-text-field
                                        class="search-modify"
                                        v-model="search"
                                        append-icon="mdi-magnify"
                                        label="Search"
                                        single-line
                                        hide-details
                                    ></v-text-field>
                                </v-card-title>
                            </div>

                            <div class="panel-body">
                                <v-data-table
                                    :headers="headers"
                                    :items="filteredData"
                                    :items-per-page="5"
                                    :search="search"
                                    class="elevation-2"
                                >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <!-- <template v-slot:header.po_no="{ header }">
                                        {{ header.text }}
                                        <v-menu
                                            offset-y
                                            :close-on-content-click="false"
                                        >
                                            <template
                                                v-slot:activator="{ on, attrs }"
                                            >
                                                <v-btn
                                                    icon
                                                    v-bind="attrs"
                                                    v-on="on"
                                                >
                                                    <v-icon
                                                        small
                                                        :color="
                                                            filterPoNOInput
                                                                ? '#089bab'
                                                                : ''
                                                        "
                                                    >
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div
                                                style="
                                                    background-color: white;
                                                    width: 280px;
                                                "
                                            >
                                                <v-text-field
                                                    v-model="filterPoNOInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterPoNOInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template> -->

                                    <template v-slot:item.actions="{ item }">
                                        <div class="btn-group">
                                            <a
                                                type="button"
                                                class="action-btn dropdown-toggle"
                                                data-toggle="dropdown"
                                                aria-haspopup="true"
                                                aria-expanded="false"
                                                title="Action"
                                            >
                                                <i
                                                    class="las la-cog action-icon-group"
                                                ></i>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="view(item.id)"
                                                    ><i
                                                        class="ace-icon fa fa-eye bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >View</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="edit(item.id)"
                                                    ><i
                                                        class="ace-icon fa fa-pencil bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Edit</span
                                                    >
                                                </a>
                                                <a
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        deleteChallan(
                                                            item.id,
                                                            tableData.indexOf(
                                                                item
                                                            )
                                                        )
                                                    "
                                                    ><i
                                                        class="fa fa-trash text-danger"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Delete</span
                                                    >
                                                </a>
                                            </div>
                                        </div>
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>
                <!-- view -->
                <ViweModal
                    v-if="viewModal"
                    :data="viewData"
                    :challan_id="viewChallanId"
                    @hideModal="viewModal = false"
                />
                <!-- end view -->
                <!-- Create -->
                <CreateModal
                    v-if="createModal"
                    :data="createData"
                    @hideModal="createModal = false"
                />
                <!-- end Create -->
                <!-- edit -->
                <EditModal
                    v-if="editModal"
                    :data="editData"
                    :challan_id = "editChallanId"
                    @hideModal="editModal = false"
                />
                <!-- end edit -->
            </v-app>
        </div>
    </div>
</template>

<script>
import ViweModal from "./View";
import CreateModal from "./Create";
import EditModal from "./Edit";

export default {
    name: "Challan_List",
    components: {
        ViweModal,
        CreateModal,
        EditModal,
    },
    data() {
        return {
            viewChallanId: null,
            editChallanId: null,
            viewModal: false,
            viewData: {},
            createModal: false,
            createData: {},
            editModal: false,
            editData: {},
            filterPoNOInput: "",
            search: "",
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
                    text: "Challan NO",
                    value: "challan_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "hr_unit_short_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Ship Mode",
                    value: "shipping_mode_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Challan Type",
                    value: "challan_type_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Destination",
                    value: "destination",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Total Shipped Qty",
                    value: "total_shift_qty",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Total Carton Qty",
                    value: "total_carton_qty",
                    align: "center",
                    // width: "105px",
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
            tableData: [],
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data;
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (this.filterPoNOInput) {
                conditions.push(this.filterPoNO);
            }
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
        filterPoNO(item) {
            return item.po_no
                ?.toLowerCase()
                .includes(this.filterPoNOInput.toLowerCase());
        },
        create() {
            // axios.get("/production/challan/list/create").then((response) => {
            //     if (response.data.type === "success") {
            //         this.createData = response.data.value;
            //     } else {
            //         this.createData = [];
            //     }
            // });
            this.createModal = true;
        },
        edit(challan_id) {
            this.editChallanId = challan_id;
            this.editModal = true;
            // let self = this;
            // this.editData = [];
            // try {
            //     axios
            //         .get("/production/challan/list/" + challan_id + "/edit")
            //         .then((response) => {
            //             if (response.data.type === "success") {
            //                 this.editData = response.data;
            //                 self.editModal = true;
            //             }
            //         });
            // } catch (e) {
            //     console.log(e);
            // }
        },
        deleteChallan(challan_id, index) {
            if (confirm("are you sure?"))
                axios
                    .delete("/production/challan/list/" + challan_id)
                    .then((resp) => {
                        $.notify("SuccessFully Challan delete", "success");
                        this.tableData.splice(index, 1);
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },
        view(challan_id) {
            this.viewChallanId = challan_id;

            this.viewModal = true;

            let self = this;
            this.viewData = [];
            try {
                axios
                    .get("/production/challan/list/" + challan_id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewData = response.data;
                            self.viewModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
<style scoped></style>
