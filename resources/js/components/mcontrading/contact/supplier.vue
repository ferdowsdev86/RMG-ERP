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
                  <button
                    id="per-page-dropdown"
                    type="button"
                    class="btn btn-outline-primary btn-sm dropdown-toggle"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                  >
                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                  </button>
                  <div class="dropdown-menu">
                    <a
                      v-for="(show_per_page, index) in showPerPage"
                      :key="index"
                      class="dropdown-item"
                      @click.prevent="loadPerPageData(show_per_page)"
                    >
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
                  <input
                    class="form-control"
                    type="text"
                    placeholder="Supplier Name"
                    v-model.lazy="options.filter.name"
                  />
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
                      <th>Email</th>
                      <th>Code</th>
                      <th>Phone</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(supplier, index) in paginatedData" :key="index" class="text-center">
                      <td>{{ index + 1 + (currentPage - 1) * perPage }}</td>
                      <td>{{ supplier.name }}</td>
                      <td>{{ supplier.email }}</td>
                      <td>{{ supplier.code }}</td>
                      <td>{{ supplier.phone }}</td>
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
      <div
        class="modal fade"
        tabindex="-1"
        role="dialog"
        :class="{ show: supplierModal }"
        :style="{ display: supplierModal ? 'block' : 'none' }"
      >
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">{{ isEditing ? 'Edit Supplier' : 'Add New Supplier' }}</h5>
              <button type="button" class="close" @click="supplierModal = false">
                <span>&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label>Name</label>
                <input v-model="newSupplier.name" type="text" class="form-control" placeholder="Supplier Name" />
              </div>
              <div class="form-group">
                <label>Email Address</label>
                <input v-model="newSupplier.email" type="text" class="form-control" placeholder="Address" />
              </div>
              <div class="form-group">
                <label>Code</label>
                <input v-model="newSupplier.code" type="text" class="form-control" placeholder="Supplier Code" />
              </div>
              <div class="form-group">
                <label>Phone</label>
                <input v-model="newSupplier.phone" type="text" class="form-control" placeholder="Phone Number" />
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
  export default {
    name: "SupplierList",
    data() {
      return {
        supplierModal: false,
        isEditing: false,
        editIndex: null,
        newSupplier: {
          name: "",
          address: "",
          code: "",
          phone: "",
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
        supplierData: [
          { name: "ABC Trading", email: "Dhaka@gmail.com", code: "SUP001", phone: "01700000001" },
          { name: "XYZ Supplies", email: "Chittagong@gmail.com", code: "SUP002", phone: "01700000002" },
          { name: "Global Ltd", email: "Khulna@gmail.com", code: "SUP003", phone: "01700000003" },
          { name: "Delta Corp", email: "Sylhet@gmail.com", code: "SUP004", phone: "01700000004" },
          { name: "Nova Traders", email: "Rajshahi@gmail.com", code: "SUP005", phone: "01700000005" },
          { name: "Sunrise Co", email: "Barisal@gmail.com", code: "SUP006", phone: "01700000006" },
        ],
        currentPage: 1,
        perPage: 5,
      };
    },
    computed: {
      totalPages() {
        return Math.ceil(this.supplierData.length / this.perPage);
      },
      paginatedData() {
        const start = (this.currentPage - 1) * this.perPage;
        const end = start + this.perPage;
        return this.supplierData.slice(start, end);
      },
    },
    methods: {
      changePage(page) {
        if (page >= 1 && page <= this.totalPages) {
          this.currentPage = page;
        }
      },
      showSupplierModal(supplier = null, index = null) {
        this.isEditing = !!supplier;
        this.editIndex = index;
        this.newSupplier = supplier ? { ...supplier } : { name: "", email: "", code: "", phone: "" };
        this.supplierModal = true;
      },
      saveSupplier() {
        if (
          this.newSupplier.name &&
          this.newSupplier.email &&
          this.newSupplier.code &&
          this.newSupplier.phone
        ) {
          if (this.isEditing && this.editIndex !== null) {
            this.$set(this.supplierData, this.editIndex, { ...this.newSupplier });
          } else {
            this.supplierData.push({ ...this.newSupplier });
          }
          this.supplierModal = false;
        } else {
          alert("Please fill out all fields.");
        }
      },
      deleteSupplier(index) {
        if (confirm("Are you sure you want to delete this supplier?")) {
          this.supplierData.splice(index, 1);
        }
      },
      refreshTable() {
        this.currentPage = 1;
      },
      loadPerPageData(value) {
        this.checkPerPage = value;
        this.perPage = value === "All" ? this.supplierData.length : parseInt(value);
        this.currentPage = 1;
      },
    },
  };
  </script>
  
  <style scoped>
  .modal.show {
    display: block;
    background-color: rgba(0, 0, 0, 0.5);
  }
  </style>
  