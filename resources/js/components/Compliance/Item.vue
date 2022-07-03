<template>
    <div class="row">
        <div class="col-sm-5">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h6>Item</h6>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    v-model="fields.sub_category"
                                    :options="sub_category"
                                    label="sub_category_name"
                                    :reduce="(sub_category) => sub_category.id"
                                    placeholder="Select Sub Category"
                                >
                                    <template
                                        slot="option.id"
                                        slot-scope="option"
                                    >
                                        <div
                                            style="
                                                display: flex;
                                                align-items: baseline;
                                            "
                                        >
                                            <p>{{ option.sub_category }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="sub_category">Sub Category </label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="text"
                                    id="item_name"
                                    placeholder="Enter Item Name"
                                    class="form-control"
                                    v-model="fields.name"
                                    autocomplete="off"
                                    required
                                />
                                <label for="item_name"> Item Name </label>
                            </div>

                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    id="description"
                                    placeholder="Enter Description"
                                    class="form-control"
                                    v-model="fields.description"
                                    autocomplete="off"
                                />
                                <label for="description"> Description </label>
                            </div>
                            <div class="form-group">
                                <button
                                    class="btn btn-outline-success pull-right"
                                    @click="save"
                                >
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-7">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Item List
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
                                        <template
                                            v-slot:header.sub_category.name="{
                                                header,
                                            }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterSubCategoryInput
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
                                                        v-model="
                                                            filterSubCategoryInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterSubCategoryInput =
                                                                ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template
                                            v-slot:header.item_name="{ header }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterItemNameInput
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
                                                        v-model="
                                                            filterItemNameInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterItemNameInput =
                                                                ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>
                                        <!-- <template
                                            v-slot:header.item_code="{ header }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterItemCodeInput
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
                                                        width: 200px;
                                                    "
                                                >
                                                    <v-text-field
                                                        v-model="
                                                            filterItemCodeInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterItemCodeInput =
                                                                ''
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
                                        <template
                                            v-slot:header.description="{
                                                header,
                                            }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterDescriptionInput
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
                                                        v-model="
                                                            filterDescriptionInput
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterDescriptionInput =
                                                                ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <a
                                                type="button"
                                                class="btn btn-xs btn-primary text-white article-update"
                                                @click="
                                                    editItem(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a>
                                            <a
                                                class="btn btn-xs btn-danger text-white"
                                                @click="
                                                    deleteItem(
                                                        item,
                                                        tableData.indexOf(item)
                                                    )
                                                "
                                                ><i class="fa fa-trash"></i
                                            ></a>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                    <!-- export button -->
                    <div class="table-footer-prepend d-flex pl-2 align-center">
                        <!-- <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="#089bab"
                                            v-on="on"

                                        >

                                        <i class="las la-print"></i>
                                    </v-btn>
                                    </template>
                                    <span>Print</span>
                                </v-tooltip>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="red"
                                            v-on="on"

                                        >

                                        <i class="fa fa-file-excel-o"></i>
                                    </v-btn>
                                    </template>
                                    <span>Excell</span>
                                </v-tooltip>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="green"
                                            v-on="on"

                                        >


                                        <i class="las la-file-csv"></i>
                                    </v-btn>
                                    </template>
                                    <span>CSV</span>
                                </v-tooltip> -->
                    </div>
                    <!-- export button -->
                </v-app>
            </div>
        </div>
        <!-- edit-modal -->
        <v-row justify="center">
            <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Edit Item Information
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="col">
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <v-select
                                        v-model="fieldsEdit.sub_category"
                                        :options="sub_category"
                                        label="sub_category_name"
                                        :reduce="
                                            (sub_category) => sub_category.id
                                        "
                                        placeholder="Select Sub Category"
                                    >
                                        <template
                                            slot="option.id"
                                            slot-scope="option"
                                        >
                                            <div
                                                style="
                                                    display: flex;
                                                    align-items: baseline;
                                                "
                                            >
                                                <p>{{ option.sub_category }}</p>
                                            </div>
                                        </template>
                                    </v-select>
                                    <label for="sub_category"
                                        >Sub Category
                                    </label>
                                </div>
                                <div
                                    class="form-group has-required has-float-label"
                                >
                                    <input
                                        type="text"
                                        id="item_name"
                                        placeholder="Enter Item Name"
                                        class="form-control"
                                        v-model="fieldsEdit.name"
                                        autocomplete="off"
                                        required
                                    />
                                    <label for="item_name"> Item Name </label>
                                </div>

                                <div class="form-group has-float-label">
                                    <input
                                        type="text"
                                        id="description"
                                        placeholder="Enter Description"
                                        class="form-control"
                                        v-model="fieldsEdit.description"
                                        autocomplete="off"
                                    />
                                    <label for="description">
                                        Description
                                    </label>
                                </div>
                            </div>
                        </v-container>
                        <small class="required-indicator-color"
                            >*indicates required field</small
                        >
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialog = false"
                        >
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" text @click="update()">
                            Update
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </v-row>
        <!-- edit-modal -->
        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"
                    >Are you sure you want to delete
                    {{ fieldsEdit.name }}?</v-card-title
                >
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn
                        color="blue darken-1"
                        text
                        @click="dialogDelete = false"
                        >Cancel</v-btn
                    >
                    <v-btn color="blue darken-1" text @click="deleteConfirm"
                        >OK</v-btn
                    >
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
    </div>
    <!-- /.page-content -->
</template>
<script>
import VueTagsInput from "@johmun/vue-tags-input";
export default {
    name: "Item",
    data() {
        return {
            filterSubCategoryInput: "",
            filterItemNameInput: "",
            filterItemCodeInput: "",
            filterDescriptionInput: "",
            dialogDelete: false,
            dialog: false,
            tags: [],
            fields: {
                name: "",
                sub_category: "",
                description: "",
            },
            fieldsEdit: {
                id: "",
                name: "",
                sub_category: "",
                description: "",
                // item_code: "",
            },
            input_tags: "",
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    width: "7%",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Sub Category",
                    value: "sub_category_name",
                    align: "center",
                    width: "23%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Item Name",
                    value: "name",
                    align: "center",
                    width: "20%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Description",
                    value: "description",
                    align: "center",
                    width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
        };
    },
    props: ["sub_category", "item"],
    components: {
        VueTagsInput,
    },
    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();
    },
    created() {
        // console.log(sub_category);
        this.tableData = this.item;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterSubCategoryInput) {
                conditions.push(this.filterSubCategory);
            }
            if (this.filterItemNameInput) {
                conditions.push(this.filterItemName);
            }
            if (this.filterItemCodeInput) {
                conditions.push(this.filterItemCode);
            }
            if (this.filterDescriptionInput) {
                conditions.push(this.filterDescription);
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
        filterSubCategory(item) {
            return item.sub_category.name
                ?.toLowerCase()
                .includes(this.filterSubCategoryInput.toLowerCase());
        },
        filterItemName(item) {
            return item.item_name
                ?.toLowerCase()
                .includes(this.filterItemNameInput.toLowerCase());
        },
        filterItemCode(item) {
            return item.item_code
                ?.toLowerCase()
                .includes(this.filterItemCodeInput.toLowerCase());
        },
        filterDescription(item) {
            return item.description
                ?.toLowerCase()
                .includes(this.filterDescriptionInput.toLowerCase());
        },
        save() {
            // this.fields.alternative_name = this.tags

            try {
                // this.fields.alternative_name = this.tags;
                axios.post("/compliance-item", this.fields).then((response) => {
                    console.log(this.fields);

                    if (response.data.type === "success") {
                        this.filteredData.unshift(response.data.value);
                        this.fields = {
                            name: "",
                            sub_category: "",
                            description: "",
                            // item_code: "",
                        };
                        this.tags = [];
                    }
                    $.notify(response.data.message, response.data.type);
                });
            } catch (e) {
                console.log(e);
            }
        },
        editItem(data, k) {
            console.log(data,k);
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.name = data.name;
            this.fieldsEdit.sub_category = parseInt(data.sub_category_id);
            this.fieldsEdit.description = data.description;

            this.fieldsEdit.index = k;
            this.dialog = true;
        },
        update() {
            try {
                axios
                    .patch(
                        "/compliance-item/" + this.fieldsEdit.id,
                        this.fieldsEdit
                    )

                    .then((response) => {
                        if (response.data.type === "success") {
                            // console.log(response.data.value.sub_category);
                            var k = this.fieldsEdit.index;
                        console.log(this.filteredData[k].sub_category_name);

                            console.log(response.data.value);
                            this.filteredData[k].name =
                                response.data.value.name;
                            this.filteredData[k].id =
                                response.data.value.sub_category_id;
                            this.filteredData[k].sub_category_name =
                                response.data.value.sub_category_name;

                            this.filteredData[k].description =
                                response.data.value.description;
                            this.fieldsEdit = {
                                id: "",
                                name: "",
                                sub_category: "",
                                description: "",
                                index:""
                            };
                            this.dialog = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        deleteItem(data, k) {
            this.dialogDelete = true;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.name = data.name;
            this.fieldsEdit.index = k;
        },
        deleteConfirm() {
            try {
                axios
                    .delete("/compliance-item/" + this.fieldsEdit.id)

                    .then((response) => {
                        if (response.data.type === "success") {
                            var k = this.fieldsEdit.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        updateOnSpace(tags) {
            this.$refs[tags].onEnterDown();
        },
    },
};
</script>

<style>
.v-tag-custom-style .vue-tags-input .ti-input {
    width: 102% !important;
    border-radius: 6px !important;
    height: 33px !important;
}
</style>
