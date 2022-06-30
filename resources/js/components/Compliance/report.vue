<template>
    <div class="row">
        <div class="col-sm-5">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-12">
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    v-model="itemSearch.unit"
                                    :options="unit"
                                    label="hr_unit_short_name"
                                    placeholder="Choose Items..."
                                    :reduce="(unit) => unit.hr_unit_short_name"
                                    @input="changeRoute"
                                >
                                </v-select>
                                <label for="Item">Unit</label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col text-start">
                            <h4 class="text-success fw-bold">
                                Item Information
                            </h4>
                        </div>
                        <div class="col text-end"></div>

                        <table class="table table-sm mt-2" id="print">
                            <thead>
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="unitList1 in unitList"
                                    :key="unitList1.id"
                                >
                                    <td>{{ unitList1.name }}</td>
                                    <td v-if="unitList1.status == 1">
                                        <a
                                            type="button"
                                            class="btn btn-xs btn-success"
                                            >Active</a
                                        >
                                    </td>
                                    <td v-if="unitList1.status == 0">
                                        <a
                                            type="button"
                                            class="btn btn-xs btn-danger"
                                            >Inactive</a
                                        >
                                    </td>
                                    <td>
                                        <a
                                            type="button"
                                            class="btn btn-xs btn-link"
                                            @click="
                                                moreInformation(
                                                    unitList1.id,
                                                    unitList1
                                                )
                                            "
                                            >Select</a
                                        >
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-7 text-center">
            <div class="panel panel-info p-3">
                <div class="row">
                    <div class="col text-start">
                        <h4 class="text-success fw-bold">Master Information</h4>
                    </div>
                    <div class="col text-end">
                        <a type="button" class="btn btn-xs btn-success"
                            >Print</a
                        >
                    </div>
                </div>

                <table class="table table-sm mt-4" id="print">
                    <thead>
                        <tr>
                            <th scope="col">Unit</th>
                            <th scope="col">File</th>
                            <th scope="col">Item</th>
                            <th scope="col">Expiry Date</th>
                            <th scope="col">Renewal Date</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="moreData1 in moreInfo1" :key="moreData1.id">
                            <td>{{ moreData1.unit }}</td>
                            <td>
                                <a
                                    :href="
                                        '/storage/fileUploadMasterReport/' +
                                        moreData1.file
                                    "
                                    >{{ moreData1.file }}</a
                                >
                            </td>
                            <td>{{ moreData1.item }}</td>
                            <td>{{ moreData1.expiry_date }}</td>
                            <td>{{ moreData1.renewal_date }}</td>
                            <td v-if="moreData1.status == 1">
                                <a type="button" class="btn btn-xs btn-success"
                                    >Active</a
                                >
                            </td>
                            <td v-if="moreData1.status == 0">
                                <a type="button" class="btn btn-xs btn-danger"
                                    >Inactive</a
                                >
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <v-row>
            <div class="col-5"></div>
        </v-row>

        <div
            class="modal fade"
            id="viewModal2"
            tabindex="-1"
            aria-labelledby="viewModal2"
            aria-hidden="true"
        >
            <div class="modal-dialog">
                <div class="modal-content border border-primary">
                    <div class="modal-header">
                        <h5
                            class="modal-title text-primary fw-bold p-1"
                            id="viewModal2"
                        >
                            Data View
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-1">
                                    <label
                                        for="name"
                                        class="col-form-label text-dark fw-bold"
                                        ><b>Unit :</b>{{ dataView.unit }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-1">
                                    <label
                                        for="address"
                                        class="col-form-label text-dark fw-bold"
                                        ><b>Item :</b>{{ dataView.item }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-1">
                                    <label
                                        for="Phone"
                                        class="col-form-label text-dark fw-bold"
                                        >Expiry Date :
                                        {{ dataView.expiry_date }}</label
                                    >
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-1">
                                    <label
                                        for="quantity"
                                        class="col-form-label text-dark fw-bold"
                                        >Renewal Date :{{
                                            dataView.renewal_date
                                        }}</label
                                    >
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-1">
                                    <label
                                        for="product"
                                        class="col-form-label text-dark fw-bold"
                                        >Status :{{ dataView.status }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div
                                    class="mb-1"
                                    @click="downloadItem(dataView.id, dataView)"
                                >
                                    <label
                                        for="amount"
                                        class="col-form-label text-dark fw-bold"
                                        >File :</label
                                    >
                                    <img
                                        v-bind:src="
                                            '/storage/fileUploadMasterReport/' +
                                            dataView.id +
                                            '.png'
                                        "
                                        width="80px"
                                        height="80px"
                                        download
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "itemList",
    data() {
        return {
            img: {},
            unitList: [],
            moreData: [],
            checked: [],
            itemSearch: {
                unit: "",
            },
            moreInfo1: [],
            selectMaster1: [],
            dataChecker: [],
            dataInfor: [],
            status: "not_accepted",
            filterNameInput: "",
            filterCategoryInput: "",
            filterRemarksInput: "",
            dialogDelete: false,
            dialogView: false,
            dialog: false,
            fields: {
                unit: [],
                item_name: "",
            },
            dataView: {},
            fieldsEdit: {
                id: "",
                name: "",
                category: "",
                remarks: "",
            },
            search: "",
            headers: [
                {
                    text: "Category",
                    value: "sub_category.category.category_name",
                    align: "center",
                    width: "23%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Sub Category",
                    value: "sub_category.sub_category_name",
                    align: "center",
                    width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Item",
                    value: "name",
                    align: "center",
                    width: "20%",
                    filterable: true,
                    divider: true,
                },
            ],
            master1: {
                item: "",
            },

            tableData: [],
        };
    },
    props: ["itemlist", "unit"],

    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();
    },
    created() {
        //this.tableData = this.subcategory;
        this.tableData = this.itemlist;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterCategoryInput) {
                conditions.push(this.filterCategory);
            }
            if (this.filterRemarksInput) {
                conditions.push(this.filterRemarks);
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
        viewData(k, data) {
            //console.log(data.unit);

            this.dataView = data;

            $("#viewModal2").modal("show");

            // this.dialogDelete = true
        },

        downloadItem(url, label) {
            axios
                .get(
                    "http://127.0.0.1:8000/storage/fileUploadMasterReport/" +
                        url +
                        ".png",
                    { responseType: "blob" }
                )
                .then((response) => {
                    const blob = new Blob([response.data], {
                        type: "image/png",
                    });
                    const link = document.createElement("a");
                    link.href = URL.createObjectURL(blob);
                    link.download = label.item;
                    link.click();
                    URL.revokeObjectURL(link.href);
                })
                .catch(console.error);
        },
        changeRoute() {
            axios
                .post("complianceItemListSearch", this.itemSearch)
                .then((response) => {
                    console.log(response.data);
                    this.unitList = response.data;

                    this.moreInfo1 = [];
                });
        },
        multiple_unit_data() {
            axios
                .post("complianceItemListSearch", this.itemSearch)
                .then((response) => {
                    console.log(response.data);
                    this.unitList = response.data;
                });
        },
        report_item(data, k) {
            (this.fields.unit = this.checked),
                (this.fields.item_name = data.name),
                axios.post("mbmUnit", this.fields).then((response) => {
                    console.log(response.data);
                    this.selectMaster1 = response.data;

                    if (response.data.type === "success") {
                        this.filteredData.unshift(response.data.value);
                        this.fields = {
                            unit: [],
                            item_name: "",
                        };
                    }
                });
        },
        moreInformation(k, data) {
            this.master1.item = data.id;
            this.master1.unit = this.itemSearch.unit;
            console.log(this.master1.unit);

            axios.post("masterData", this.master1).then((response) => {
                console.log(response.data);

                // this.moreInfo1.push(response.data);

                this.moreInfo1 = response.data;

                //console.log(this.moreInfo1[0]..);
            });
        },
        editSubCategory() {},
        filterName(item) {
            return item.name
                ?.toLowerCase()
                .includes(this.filterNameInput.toLowerCase());
        },
        filterCategory(item) {
            return item.category.category_name
                ?.toLowerCase()
                .includes(this.filterCategoryInput.toLowerCase());
        },
        filterRemarks(item) {
            return item.description
                ?.toLowerCase()
                .includes(this.filterRemarksInput.toLowerCase());
        },
        save() {
            console.log(this.fields);
            try {
                axios
                    .post("compliance-subCategory", this.fields)

                    .then((response) => {
                        console.log(response.data);
                        if (response.data.type === "success") {
                            this.filteredData.unshift(response.data.value);
                            this.fields = {
                                name: "",
                                category: "",
                                remarks: "",
                            };
                        }
                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        editSubCategory(data, k) {
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.sub_category_name = data.sub_category_name;
            this.fieldsEdit.category = data.category_id;
            this.fieldsEdit.remarks = data.remarks;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },
        update() {
            try {
                axios
                    .patch(
                        "/compliance-subCategory/" + this.fieldsEdit.id,
                        this.fieldsEdit
                    )

                    .then((response) => {
                        // console.log(response.data);
                        if (response.data.type === "success") {
                            var k = this.fieldsEdit.index;
                            // console.log(this.filteredData[k]);
                            this.filteredData[k].name =
                                response.data.value.name;
                            this.filteredData[k].category.category_name =
                                response.data.value.category.category_name;
                            this.filteredData[k].description =
                                response.data.value.description;
                            this.fieldsEdit = {
                                id: "",
                                name: "",
                                category: "",
                                remarks: "",
                            };
                            this.dialog = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        deleteSubCategory(data, k) {
            this.dialogDelete = true;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.name = data.name;
            this.fieldsEdit.index = k;
        },

        deleteConfirm() {
            try {
                axios
                    .delete("/compliance-subCategory/" + this.fieldsEdit.id)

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
    },
};
</script>

<style></style>
