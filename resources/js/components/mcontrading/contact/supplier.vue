<template>
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info">
        <div class="card-header">
          <h4 class="card-title">MCON Trading Supplier List</h4>
        </div>
        <div class="card-body">
          <!-- Top Controls -->
          <div class="row filter-form-custom-container">
            <div class="col-md-4">
              <div class="btn-group" role="group">
                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle"
                  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                </button>
                <div class="dropdown-menu">
                  <a v-for="(show_per_page, index) in showPerPage" :key="index" class="dropdown-item"
                    @click.prevent="loadPerPageData(show_per_page)">
                    {{ show_per_page }}
                  </a>
                </div>
              </div>
              <a href="#" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2">
                <i class="la la-refresh"></i> Refresh
              </a>
            </div>

            <div class="col-md-4">
              <div class="form-group has-float-label">
                <label>Supplier Name</label>
                <input class="form-control" type="text" placeholder="Supplier Name"
                  v-model.lazy="options.filter.name" />
              </div>
            </div>

            <div class="col-md-4 text-right">
              <a class="btn btn-sm btn-primary text-white" href="#" @click.prevent="showSupplierModal()">
                <i class="las la-plus"></i> Create New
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
                    <th>Code</th>
                    <th>Email</th>
                    <th>Mobile Number</th>
                    <th>Corporate Address</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(supplier, index) in supplierData" :key="index" class="text-center">
                    <td>{{ index + 1 + (currentPage - 1) * perPage }}</td>
                    <td>{{ supplier.name }}</td>
                    <td>{{ supplier.code }}</td>
                    <td>{{ supplier.email }}</td>
                    <td>{{ supplier.mobile_no }}</td>
                    <td>{{ supplier.corporate_address }}</td>
                    <td>
                      <a href="#" @click.prevent="showSupplierModal(supplier, index)" class="btn btn-sm btn-primary">
                        <i class="las la-edit"></i>
                      </a>
                      <a href="#" @click.prevent="deleteSupplier(index)" class="btn btn-sm btn-danger">
                        <i class="las la-trash"></i>
                      </a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer">
          <nav>
            <ul class="pagination justify-content-center">
              <li class="page-item" :class="{ disabled: currentPage === 1 }">
                <a class="page-link" href="#" @click.prevent="changePage(1)">First</a>
              </li>
              <li class="page-item" :class="{ disabled: currentPage === 1 }">
                <a class="page-link" href="#" @click.prevent="changePage(currentPage - 1)">Prev</a>
              </li>
              <li class="page-item" v-for="page in totalPages" :key="page" :class="{ active: currentPage === page }">
                <a class="page-link" href="#" @click.prevent="changePage(page)">{{ page }}</a>
              </li>
              <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                <a class="page-link" href="#" @click.prevent="changePage(currentPage + 1)">Next</a>
              </li>
              <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                <a class="page-link" href="#" @click.prevent="changePage(totalPages)">Last</a>
              </li>
            </ul>
          </nav>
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
                  <label for="name">Name</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="owner_name" v-model="newSupplier.owner_name" placeholder="Contact Name"
                    autocomplete="off" />
                  <label for="owner_name">Contact Name</label>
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
                    placeholder="Corporate Address" autocomplete="off"/>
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
            <button type="button" class="btn btn-primary" @click="saveSupplier">Save</button>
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
      supplierModal: false,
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
      showPerPage: [5, 10, 20, "All"],
      options: {
        request: {
          per_page: 10,
        },
        filter: {
          name: "",
        },
      },
      supplierData: [],
      currentPage: 1,
      perPage: 10, // Changed default to match initial request
      totalItems: 0, // Added for proper pagination
    };
  },
  mounted() {
    this.getSupplierList();
  },
  computed: {
    totalPages() {
      return Math.ceil(this.totalItems / this.perPage);
    },
  },
  methods: {
    async getSupplierList() {
      try {
        const response = await axios.get("/mcontrading/supplierData", {
          params: {
            per_page: this.perPage,
            page: this.currentPage,
            name: this.options.filter.name
          }
        });
        this.supplierData = response.data.data; // Assuming Laravel pagination structure
        this.totalItems = response.data.total;
      } catch (err) {
        console.error("Error fetching suppliers:", err);
      }
    },
    changePage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page;
        this.getSupplierList();
      }
    },
    showSupplierModal(supplier = null, index = null) {
      this.isEditing = !!supplier;
      this.editIndex = index;
      this.newSupplier = supplier ? { ...supplier } : { name: "", owner_name: "", email: "", mobile_no: "", corporate_address: "", factory_address: "" };
      this.supplierModal = true;
    },
    async saveSupplier() {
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
        this.getSupplierList(); // Refresh the list after saving
      } catch (error) {
        console.error("Error saving supplier:", error);
        alert("An error occurred while saving the supplier.");
      }
    },
    async deleteSupplier(index) {
      if (confirm("Are you sure you want to delete this supplier?")) {
        try {
          await axios.delete(`/mcontrading/suppliers/${this.supplierData[index].id}`);
          this.getSupplierList(); // Refresh the list after deletion
        } catch (error) {
          console.error("Error deleting supplier:", error);
          alert("An error occurred while deleting the supplier.");
        }
      }
    },
    refreshTable() {
      this.currentPage = 1;
      this.getSupplierList();
    },
    loadPerPageData(value) {
      this.checkPerPage = value;
      this.perPage = value === "All" ? this.totalItems : parseInt(value);
      this.currentPage = 1;
      this.getSupplierList();
    },
  },
  watch: {
    'options.filter.name': function () {
      this.refreshTable();
    }
  }
};
</script>

<style scoped>
.modal.show {
  display: block;
  background-color: rgba(0, 0, 0, 0.5);
}
</style>