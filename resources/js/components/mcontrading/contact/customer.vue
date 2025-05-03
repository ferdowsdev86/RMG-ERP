<template>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-info">
          <div class="card-header">
            <h4 class="card-title">MCON Trading Customer List</h4>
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
                  <label>Customer Name</label>
                  <input
                    class="form-control"
                    type="text"
                    placeholder="Customer Name"
                    v-model.lazy="options.filter.name"
                  />
                </div>
              </div>
  
              <div class="col-md-4 text-right">
                <a class="btn btn-sm btn-primary text-white" href="#" @click.prevent="showCustomerModal()">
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
                    <tr v-for="(customer, index) in paginatedData" :key="index" class="text-center">
                      <td>{{ index + 1 + (currentPage - 1) * perPage }}</td>
                      <td>{{ customer.name }}</td>
                      <td>{{ customer.email }}</td>
                      <td>{{ customer.code }}</td>
                      <td>{{ customer.phone }}</td>
                      <td>
                        <a href="#" @click.prevent="showCustomerModal(customer, index)" class="btn btn-sm btn-primary">
                          <i class="las la-edit"></i>
                        </a>
                        <a href="#" @click.prevent="deleteCustomer(index)" class="btn btn-sm btn-danger">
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
        :class="{ show: customerModal }"
        :style="{ display: customerModal ? 'block' : 'none' }"
      >
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">{{ isEditing ? 'Edit Customer' : 'Add New Customer' }}</h5>
              <button type="button" class="close" @click="customerModal = false">
                <span>&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label>Name</label>
                <input v-model="newCustomer.name" type="text" class="form-control" placeholder="Customer Name" />
              </div>
              <div class="form-group">
                <label>Email Address</label>
                <input v-model="newCustomer.email" type="text" class="form-control" placeholder="Address" />
              </div>
              <div class="form-group">
                <label>Code</label>
                <input v-model="newCustomer.code" type="text" class="form-control" placeholder="Customer Code" />
              </div>
              <div class="form-group">
                <label>Phone</label>
                <input v-model="newCustomer.phone" type="text" class="form-control" placeholder="Phone Number" />
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="customerModal = false">Close</button>
              <button type="button" class="btn btn-primary" @click="saveCustomer">Save</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: "CustomerList",
    data() {
      return {
        customerModal: false,
        isEditing: false,
        editIndex: null,
        newCustomer: {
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
        customerData: [
          { name: "ABC Trading", email: "Dhaka@gmail.com", code: "SUP001", phone: "01700000001" },
          { name: "XYZ", email: "Chittagong@gmail.com", code: "SUP002", phone: "01700000002" },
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
        return Math.ceil(this.customerData.length / this.perPage);
      },
      paginatedData() {
        const start = (this.currentPage - 1) * this.perPage;
        const end = start + this.perPage;
        return this.customerData.slice(start, end);
      },
    },
    methods: {
      changePage(page) {
        if (page >= 1 && page <= this.totalPages) {
          this.currentPage = page;
        }
      },
      showCustomerModal(customer = null, index = null) {
        this.isEditing = !!customer;
        this.editIndex = index;
        this.newCustomer = customer ? { ...customer } : { name: "", email: "", code: "", phone: "" };
        this.customerModal = true;
      },
      saveCustomer() {
        if (
          this.newCustomer.name &&
          this.newCustomer.email &&
          this.newCustomer.code &&
          this.newCustomer.phone
        ) {
          if (this.isEditing && this.editIndex !== null) {
            this.$set(this.customerData, this.editIndex, { ...this.newCustomer });
          } else {
            this.customerData.push({ ...this.newCustomer });
          }
          this.customerModal = false;
        } else {
          alert("Please fill out all fields.");
        }
      },
      deleteCustomer(index) {
        if (confirm("Are you sure you want to delete this customer?")) {
          this.customerData.splice(index, 1);
        }
      },
      refreshTable() {
        this.currentPage = 1;
      },
      loadPerPageData(value) {
        this.checkPerPage = value;
        this.perPage = value === "All" ? this.customerData.length : parseInt(value);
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
  