<template>
    <div class="row">
        <div class="col-sm-5">
            <div class="panel panel-info">
                <div class="panel-body">
                    <!-- Start :: Unit Select Box -->
                    <div class="row" style="align-items: center">
                        <div class="col-sm-3">
                            <button
                                class="btn btn-sm w-100 btn-outline-primary"
                                :class="
                                    fields.unit.length > 0
                                        ? 'btn-outline-success'
                                        : 'btn-outline-primary'
                                "
                                @click="openNav('unit', 'click')"
                                @mouseover="openNav('unit', 'mouseover')"
                                @mouseleave="openNav('unit', 'mouseleave')"
                            >
                                Unit
                            </button>
                        </div>
                        <div class="col-sm-9 input-col">
                            <div id="unitShow" class="sidepanel">
                                <div
                                    class="row"
                                    style="padding-left: 15px"
                                    v-if="showAttributes.unit.show"
                                >
                                    <div
                                        class="col p-0 pr-1"
                                        v-for="(unit, key) in allunit"
                                        :key="key"
                                    >
                                        <div
                                            class="custom-control custom-checkbox custom-checkbox-color-check text-left"
                                        >
                                            <input
                                                type="checkbox"
                                                class="custom-control-input bg-primary unit"
                                                :id="'unit-' + key"
                                                v-model="fields.unit"
                                                :value="unit"
                                                @click="changeRoute()"
                                            />
                                            <label
                                                class="custom-control-label"
                                                :for="'unit-' + key"
                                            >
                                                <p>{{ unit }}</p>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End :: Unit Select Box -->
                    <div class="row" v-if="loader">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading">
                                            <div id="container-loader">
                                                <div id="one"></div>
                                                <div id="two"></div>
                                                <div id="three"></div>
                                            </div>
                                            <div id="four"></div>
                                            <div id="five"></div>
                                            <div id="six"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col text-start">
                            <h4 class="text-success fw-bold">
                                Item Information
                            </h4>
                        </div>
                        <div class="col text-end"></div>

                        <table
                            class="table table-sm mt-2"
                            style="text-align: center"
                            id="print"
                        >
                            <thead>
                                <tr>
                                    <th scope="col">Category</th>
                                    <th scope="col">Document type</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="unitList1 in unitList"
                                    :key="unitList1.id"
                                >
                                    <td>{{ unitList1.category }}</td>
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
                                            class="btn btn-xs text-white article-update btn-primary"
                                            @click="
                                                moreInformation(unitList1.id)
                                            "
                                            ><i
                                                class="ace-icon fa fa-arrow-right bigger-120"
                                            ></i
                                        ></a>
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
                    <div class="col text-left">
                        <h4 class="text-success fw-bold">Master Information</h4>
                    </div>
                    <div class="col text-right">
                        <a
                            type="button"
                            class="btn btn-sm btn-success"
                            @click="printReport" data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                            ><i class="las la-print"></i></a
                        >
                        <a
                        :href="urldata"
                        target="_blank"
                        class="btn btn-sm btn-info hidden-print"
                        id="excel"
                        data-toggle="tooltip"
                        data-placement="top"
                        title=""
                        data-original-title="Excel Download"
                        ><i class="fa fa-file-excel-o"></i
                    ></a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12"  id="printArea">
                        <div class="col-md-12" v-if="moreInfo1.length > 0">
                            <h4 class="show-print" style="font-weight:bold;text-align:center;margin:0;">Compliance Report</h4>
                            <h5 style="font-weight:bold;text-align:center;margin:0;">Unit:{{ unitlist }}</h5>
                        </div>
                        <table class="table table-bordered mt-4" style="width:100%;margin-top:20px;">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Category</th>
                                    <th>Document type</th>
                                    <th>Renewal Date</th>
                                    <th>Expiry Date</th>
                                    <th>Status</th>
                                    <th class="print-hide">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(moreData1,index) in moreInfo1" :key="moreData1.id">
                                    <td>{{ index+1 }}</td>
                                    <td>{{ moreData1.sub_category }}</td>
                                    <td>{{ moreData1.item_name }}</td>
                                    <td>{{ moreData1.renewal_date }}</td>
                                    <td :class="moreData1.bg_color" :style="moreData1.bg_color === 'bg-danger' ? 'background:red;color:white;' : ''">{{ moreData1.expiry_date }}</td>
                                    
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
                                    <td class="print-hide">
                                        <!-- {{moreData1.file}} -->
                                        <!-- :href="
                                                '/commercial/export/sales_contract/sales_contract_download/' +
                                                    moreData1.id

                                            " -->
                                        <a
                                            type="button"
                                            class="btn btn-xs text-white article-update btn-primary"
                                            :href="
                                                '/compliance/master/master_file_download/' +
                                                moreData1.id
                                            " target="_blank"
                                            ><i
                                                class="ace-icon fa fa-download bigger-120"
                                            ></i
                                        ></a>
                                        <!-- <a
                                            :href="
                                                '/storage/fileUploadMasterReport/' +
                                                moreData1.file
                                            "
                                            >{{ moreData1.file }}</a
                                        > -->
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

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
            loader: false,
            showAttributes: {
                unit: { show: false },
            },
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
            unitlist:"",
            tableData: [],
            urldata:""
        };
    },
    props: ["itemlist", "unit", "allunit"],

    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();
    },
    created() {
        //this.tableData = this.subcategory;
        this.tableData = this.itemlist;
        this.unitList = this.itemlist;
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
        //On Click, Mouse Over and Mouse Leave Show Hide Search Input Fields
        openNav(type, category) {
            let flag = 0;
            let set = 0;
            if (category === "click") {
                flag = 1;
            }
            if (this.showAttributes[type].flag === 1) {
                set = 1;
            }
            if (flag === 1 || set === 0) {
                if (flag === 1 && set === 0) {
                    this.showAttributes[type].show = true;
                } else {
                    if (category === "mouseover") {
                        this.showAttributes[type].show = true;
                    } else if (category === "mouseleave") {
                        this.showAttributes[type].show = false;
                    } else {
                        this.showAttributes[type].show = this.showAttributes[
                            type
                        ].show
                            ? false
                            : true;
                    }
                }

                if (category === "click") {
                    this.showAttributes[type].flag = this.showAttributes[type]
                        .show
                        ? 1
                        : 0;
                }
            }
        },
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
            setTimeout(() => {
                this.loader = true;
                if (this.fields.unit.length === 0) {
                    this.unitList = this.itemlist;
                    this.loader = false;
                } else {
                    axios
                        .post("complianceItemListSearch", {
                            unit: this.fields.unit,
                        })
                        .then((response) => {
                            this.unitList = response.data;
                            this.moreInfo1 = [];
                            this.loader = false;
                        });
                }
            }, 50);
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
        moreInformation(id) {
            this.master1.item_id = id;
            this.master1.unit = this.fields.unit;
            axios.post("masterData", this.master1).then((response) => {
                this.moreInfo1 = response.data.master;
                this.unitlist =  response.data.unit;
                this.urldata = "/masterData/excel-report?" +$.param(this.master1);
                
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
        printReport() {
            var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store/compliance.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
    },
};
</script>

<style scoped>
.show-print{display:none;}
</style>
