<template>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0"><i class="fa fa-users"></i> Category List</h3>
                    <div class="card-tool">
                        <a class="btn btn-sm btn-primary text-white" @click.prevent="showCategoryModal()">
                            <i class="fa fa-plus-circle"></i> Add New
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Top Controls -->
                    <div class="row filter-form-custom-container">

                        <div class="col-md-4">
                            <div class="form-group has-float-label">
                                <label>Category Name</label>
                                <input class="form-control" type="text" placeholder="Category Name"
                                    v-model.lazy="options.filter.name" />
                            </div>
                        </div>

                        <div class="col-md-8 text-right">
                            <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupDrop1" type="button"
                                        class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                            :key="show_per_page_index" class="dropdown-item"
                                            @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable"
                                class="btn btn-primary btn-sm ml-2">
                                <i class="la la-refresh"></i> Refresh
                            </a>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover table-striped mb-0">
                                <thead>
                                    <tr class="text-center">
                                        <th>Sl</th>
                                        <th>Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center" v-if="dataLoading">
                                        <th colspan="10">Data Loading. Please wait...</th>
                                    </tr>
                                    <tr v-else v-for="(category, index) in categoryData" :key="index"
                                        class="text-center">
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ category.name }}</td>
                                        <td>
                                            <a href="#" @click.prevent="showCategoryModal(category, index)"
                                                class="btn btn-sm btn-primary">
                                                <i class="las la-edit"></i>
                                            </a>
                                            <!-- <a href="#" @click.prevent="deleteCategory(index)"
                                                class="btn btn-sm btn-danger">
                                                <i class="las la-trash"></i>
                                            </a> -->
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="card-footer">
                    <div class="row row-pagination pt-3" v-if="dataLoading === false">
                        <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end">
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getCategoryList(options.links.first)"> <i
                                                class="las la-angle-double-left"></i> First </a>
                                    </li>
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getCategoryList(options.links.prev)"
                                            title="Previous">
                                            <i class="las la-angle-left"></i>
                                        </a>
                                    </li>

                                    <tr v-for="(pagination, index) in options.links.pagination_links" :key="index"
                                        class="text-center">
                                        <li class="page-item1"
                                            :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                            <a class="page-link" @click.prevent="getCategoryList(pagination.url)">
                                                {{ pagination.label }}
                                            </a>
                                        </li>
                                    </tr>

                                    <li class="page-item"
                                        :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                        <a class="page-link" title="Next"
                                            @click.prevent="getCategoryList(options.links.next)">
                                            <i class="las la-angle-right"></i>
                                        </a>
                                    </li>
                                    <li class="page-item"
                                        :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getCategoryList(options.links.last)"> Last
                                            <i class="las la-angle-double-right"></i> </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: categoryModal }"
            :style="{ display: categoryModal ? 'block' : 'none' }">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ isEditing ? 'Edit Category' : 'Add New Category' }}</h5>
                        <button type="button" class="close" @click="categoryModal = false">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group has-float-label has-required" style="">
                            <input type="text" class="form-control" id="name" v-model="newCategory.name"
                                placeholder="Name" autocomplete="off" />
                            <label for="name">Name</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="categoryModal = false">Close</button>
                        <button type="button" class="btn btn-primary" @click="saveCategory">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "CategoryList",
    data() {
        return {
            categoryModal: false,
            dataLoading: false,
            isEditing: false,
            editIndex: null,
            newCategory: {
                name: ""
            },
            checkPerPage: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options: {
                meta: {},
                links: {},
                request: {
                    per_page: 10,
                    search: "",
                },
                filter: {
                    name: "",
                },
            },
            categoryData: [],
        };
    },
    mounted() {
        this.getCategoryList();
    },
    methods: {
        async getCategoryList(url) {
            this.dataLoading = true;

            this.categoryData = [];

            await axios.get((url ? url : '/mcontrading/categoryData'), {
                params: Object.assign(this.options.request, this.options.filter)
            })
                .then((rsp) => {
                    console.log(rsp);
                    this.dataLoading = false;
                    this.categoryData = rsp.data.data;
                    this.options.links = rsp.data.links;
                    this.options.meta = rsp.data.meta;
                    console.log(this.categoryData);
                })
        },
        showCategoryModal(category = null, index = null) {
            this.isEditing = !!category;
            this.editIndex = index;
            this.newCategory = category ? { ...category } : { name: "" };
            this.categoryModal = true;
        },
        async saveCategory() {
            if (!this.newCategory.name) {
                alert("Please fill in all required fields.");
                return;
            }

            try {
                if (this.isEditing) {
                    await axios.put(`/mcontrading/categories/${this.newCategory.id}`, this.newCategory);
                } else {
                    await axios.post('/mcontrading/categories', this.newCategory);
                }
                this.categoryModal = false;
                this.getCategoryList(); // Refresh the list after saving
            } catch (error) {
                console.error("Error saving category:", error);
                alert("An error occurred while saving the category.");
            }
        },
        async deleteCategory(index) {
            if (confirm("Are you sure you want to delete this category?")) {
                try {
                    await axios.delete(`/mcontrading/categories/${this.categoryData[index].id}`);
                    this.getCategoryList(); // Refresh the list after deletion
                } catch (error) {
                    console.error("Error deleting category:", error);
                    alert("An error occurred while deleting the category.");
                }
            }
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        refreshTable() {
            this.options.request.search = "";
            this.options.filter = {
                name: "",
            },
                this.getCategoryList();
        }
    },
    watch: {
        'options.filter.name': function () {
            this.getCategoryList();
        },
        "options.request.per_page": function () {
            this.getCategoryList();
        },
    }
};
</script>

<style scoped>
.modal.show {
    display: block;
    background-color: rgba(0, 0, 0, 0.5);
}

.page-item1.active .page-link {
    z-index: 3;
    color: #fff;
    background-color: #089bab;
    border-color: #089bab;
}
</style>