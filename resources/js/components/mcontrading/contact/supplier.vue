<template>
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0"><i class="fa fa-users"></i> Supplier List</h3>
          <div class="card-tool">
            <a class="btn btn-sm btn-primary text-white" @click.prevent="showSupplierModal()">
              <i class="fa fa-plus-circle"></i> Add New
            </a>
          </div>
        </div>

        <div class="card-body">
          <!-- Top Controls -->
          <div class="row filter-form-custom-container">
            <div class="col-md-3">
              <div class="form-group has-float-label">
                <label>Supplier Name</label>
                <input class="form-control" type="text" placeholder="Supplier Name" v-model.lazy="options.filter.name" />
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group has-float-label">
                <label>Mobile</label>
                <input class="form-control" type="text" placeholder="Mobile" v-model.lazy="options.filter.mobile" />
              </div>
            </div>
            <div class="col-md-6 text-right">
              <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                <div class="btn-group" role="group">
                  <button id="btnGroupDrop1" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                  </button>
                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                  </div>
                </div>
              </div>
              <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2">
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
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="text-center" v-if="dataLoading">
                    <th colspan="6">Data Loading. Please wait...</th>
                  </tr>
                  <tr v-else v-for="(supplier, index) in rspData" :key="index">
                    <td class="text-center">{{ index + 1 }}</td>
                    <td>{{ supplier.name }}</td>
                    <td>{{ supplier.email }}</td>
                    <td class="text-center">{{ supplier.mobile_no }}</td>
                    <td>{{ supplier.corporate_address }}</td>
                    <td class="text-center">
                      <a href="#" @click.prevent="showSupplierModal(supplier, index)" class="btn btn-sm btn-primary">
                        <i class="las la-edit"></i>
                      </a>
                      <!-- <a href="#" @click.prevent="deleteSupplier(index)" class="btn btn-sm btn-danger">
                        <i class="las la-trash"></i>
                      </a> -->
                    </td>
                  </tr>
                  <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                    <th colspan="6"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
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
                    <a class="page-link" @click.prevent="getCategoryList(options.links.prev)" title="Previous">
                      <i class="las la-angle-left"></i>
                    </a>
                  </li>

                  <tr v-for="(pagination, index) in options.links.pagination_links" :key="index" class="text-center">
                    <li class="page-item1"
                      :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                      <a class="page-link" @click.prevent="getCategoryList(pagination.url)">
                        {{ pagination.label }}
                      </a>
                    </li>
                  </tr>

                  <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                    <a class="page-link" title="Next" @click.prevent="getCategoryList(options.links.next)">
                      <i class="las la-angle-right"></i>
                    </a>
                  </li>
                  <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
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
    <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: supplierModal }"
      :style="{ display: supplierModal ? 'block' : 'none' }">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ isEditing ? 'Edit Supplier' : 'Add New Supplier' }}</h5>
            <button type="button" class="close" @click="supplierModal = false">
              <span>&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="name" v-model="newSupplier.name" placeholder="Name"
                    autocomplete="off" />
                  <label for="name">Trade/Business Name</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="owner_name" v-model="newSupplier.owner_name"
                    placeholder="Contact Name" autocomplete="off" />
                  <label for="owner_name">Contact Person</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="email" v-model="newSupplier.email" placeholder="Email"
                    autocomplete="off" />
                  <label for="email">Email</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="mobile_no" v-model="newSupplier.mobile_no"
                    placeholder="Mobile Number" autocomplete="off" />
                  <label for="mobile_no">Mobile Number</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group has-float-label has-required">
                  <textarea class="form-control" id="corporate_address" v-model="newSupplier.corporate_address"
                    placeholder="Corporate Address" autocomplete="off" />
                  <label for="corporate_address">Corporate Address</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <textarea type="text" class="form-control" id="factory_address" v-model="newSupplier.factory_address"
                    placeholder="Factory Address" autocomplete="off" />
                  <label for="factory_address">Factory Address</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="supplierModal = false">Close</button>
            <button type="button" class="btn btn-primary" @click="save" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Save</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'; // Add this import

export default {
  name: "SupplierList",
  data() {
    return {
      btnLoader: false,
      btnDisable: false,
      supplierModal: false,
      dataLoading: false,
      isEditing: false,
      editIndex: null,
      newSupplier: {
        name: "",
        owner_name: "",
        email: "",
        mobile_no: "",
        corporate_address: "",
        factory_address: "",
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
          mobile: ""
        },
      },
      rspData: []
    };
  },
  mounted() {
    this.getSupplierList();
  },
  methods: {
    async getSupplierList(url) {
      this.dataLoading = true;
      this.rspData = [];
      await axios.get((url ? url : "/mcontrading/supplierData"), {
        params: Object.assign(this.options.request, this.options.filter)
      })
        .then((rsp) => {
          console.log(rsp);
          this.dataLoading = false;
          this.rspData = rsp.data.data;
          this.options.links = rsp.data.links;
          this.options.meta = rsp.data.meta;
          console.log(this.rspData);
        })
    },
    showSupplierModal(supplier = null, index = null) {
      this.isEditing = !!supplier;
      this.editIndex = index;
      this.newSupplier = supplier ? { ...supplier } : { name: "", owner_name: "", email: "", mobile_no: "", corporate_address: "", factory_address: "" };
      this.supplierModal = true;
    },
    async save() {
      this.btnDisable = this.btnLoader = true;
      if (!this.newSupplier.name || !this.newSupplier.owner_name || !this.newSupplier.email || !this.newSupplier.mobile_no || !this.newSupplier.corporate_address || !this.newSupplier.factory_address) {
        alert("Please fill in all required fields.");
        return;
      }

      try {
        if (this.isEditing) {
          await axios.put(`/mcontrading/suppliers/${this.newSupplier.id}`, this.newSupplier);
        } else {
          await axios.post('/mcontrading/suppliers', this.newSupplier);
        }
        this.supplierModal = false;
        this.btnDisable = this.btnLoader = false;
        this.getSupplierList(); // Refresh the list after saving
      } catch (error) {
        this.btnDisable = this.btnLoader = false;
        console.error("Error saving supplier:", error);
        alert("An error occurred while saving the supplier.");
      }
    },
    async deleteSupplier(index) {
      if (confirm("Are you sure you want to delete this supplier?")) {
        try {
          await axios.delete(`/mcontrading/suppliers/${this.rspData[index].id}`);
          this.getSupplierList(); // Refresh the list after deletion
        } catch (error) {
          console.error("Error deleting supplier:", error);
          alert("An error occurred while deleting the supplier.");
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
        this.getSupplierList();
    },
  },
  watch: {
    'options.filter.name': function () {
      this.getSupplierList();
    },
    "options.request.per_page": function () {
      this.getSupplierList();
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