<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="create"><i class="las la-plus-circle"></i> Add
                        New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Zipper Standard Size List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                            label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15"
                                        :search="search" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-info text-white"
                                                @click="edit(item, tableData.indexOf(item))"><i
                                                    class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white"
                                                @click="destroy(item, tableData.indexOf(item))"><i
                                                    class="fa fa-trash"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                </v-app>
            </div>
        </div>

        <!-- Start :: Add Edit Modal -->
        <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
            style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
            aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ modalTitle }}</h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                            data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i
                                class="fa fa-window-close text-white"></i></a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group has-float-label has-required"
                                                    style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.article_id" :options="articles"
                                                        placeholder="Choose Article..." label="art_name"
                                                        :reduce="article => article.id" id="article">
                                                    </v-select>
                                                    <label for="article">Article</label>
                                                </div>
                                                <div class="form-group has-float-label mt-2">
                                                    <input type="number" v-model="fields.standard_price"
                                                        placeholder="Enter Standard Price" class="form-control"
                                                        id="standard_price" autocomplete="off" />
                                                    <label for="standard_price">Standard Price</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group has-float-label">
                                                    <input type="number" v-model="fields.standard_size"
                                                        placeholder="Enter Standard Size" class="form-control"
                                                        id="standard_size" autocomplete="off" />
                                                    <label for="standard_size">Standard Size</label>
                                                </div>
                                                <div class="form-group has-float-label mt-2">
                                                    <input type="number" v-model="fields.increment_price"
                                                        placeholder="Enter Increment Price" class="form-control"
                                                        id="increment_price" autocomplete="off" />
                                                    <label for="increment_price">Increment Price</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2"
                                @click="modalType === 'Add' ? store() : update()">
                                {{ modalType === 'Add' ? 'Save' : 'Update' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
    </div>
</template>
<script>
export default {
    name: "ZipperStandardSize",
    data() {
        return {
            dialog: false,
            modalType: null,
            modalTitle: null,
            fields: {
                article_id: null,
                standard_price: null,
                standard_size: null,
                increment_price: null
            },

            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    //   width: "7%",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Article",
                    value: "art_name",
                    align: "center",
                    //   width: "20%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Standard Size",
                    value: "standard_size",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Standard Price",
                    value: "standard_price",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Increment Price",
                    value: "increment_price",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Actions",
                    value: "actions",
                    //   width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            articles: [],
            errors: {},
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.items;
        this.articles = Object.values(this.attributes.articles);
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
        create() {
            this.fields = {
                article_id: null,
                standard_price: null,
                standard_size: null,
                increment_price: null
            };
            this.modalTitle = 'Create an item';
            this.modalType = "Add";
            this.dialog = true;
        },
        store() {
            axios.post("/merch/setup/zipper_standard_size", this.fields).then((response) => {
                if (response.data.status === true) {
                    this.tableData.unshift(response.data.value);
                    this.dialog = false;
                }

                $.notify(response.data.message, response.data.status === true ? "success" : "error");
            });
        },


        edit(data, k) {
            this.fields = {
                id: data.id,
                article_id: data.mr_article_id,
                standard_price: data.standard_price,
                standard_size: data.standard_size,
                increment_price: data.increment_price,
                index: k
            };

            this.modalTitle = 'Edit Item';
            this.modalType = "Update";
            this.dialog = true;
        },

        update() {
            try {
                axios.patch("/merch/setup/zipper_standard_size/" + this.fields.id, this.fields).then((response) => {
                    var k = this.fields.index;
                    if (response.data.status === true) {
                        this.tableData[k].id = response.data.value.id;
                        this.tableData[k].mr_article_id = response.data.value.mr_article_id;
                        this.tableData[k].standard_price = response.data.value.standard_price;
                        this.tableData[k].standard_size = response.data.value.standard_size;
                        this.tableData[k].increment_price = response.data.value.increment_price;
                        this.dialog = false;
                    }
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            } catch (e) {
                console.log(e);
            }
        },
        destroy(data, k) {
            if (confirm("Want to delete?")) {
                try {
                    axios
                        .delete("/merch/setup/zipper_standard_size/" + data.id)

                        .then((response) => {
                            if (response.data.type === "success") {
                                var k = this.fields.index;
                                this.tableData.splice(k, 1);
                                this.dialogDelete = false;
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }

            }

        },

    },
};
</script>
<style>
.vs__search,
.vs__search:focus {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: none;
    border: 1px solid transparent;
    border-left: none;
    box-shadow: none;
    color: var(--vs-search-input-color);
    flex-grow: 1;
    font-size: var(--vs-font-size);
    line-height: var(--vs-line-height);
    margin: 4px 0 0;
    max-width: 100%;
    outline: none;
    padding: 0 7px;
    width: 0;
    z-index: 1;
    height: 20px;
}
</style>
