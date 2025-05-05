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
                <label>Customer Name</label>
                <input class="form-control" type="text" placeholder="Customer Name"
                  v-model.lazy="options.filter.name" />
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
                    <th>Code</th>
                    <th>Email</th>
                    <th>Mobile Number</th>
                    <th>Address</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(customer, index) in customerData" :key="index" class="text-center">
                    <td>{{ index + 1 + (currentPage - 1) * perPage }}</td>
                    <td>{{ customer.name }}</td>
                    <td>{{ customer.code }}</td>
                    <td>{{ customer.email }}</td>
                    <td>{{ customer.mobile_no }}</td>
                    <td>{{ customer.address }}</td>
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
    <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: customerModal }"
      :style="{ display: customerModal ? 'block' : 'none' }">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ isEditing ? 'Edit Customer' : 'Add New Customer' }}</h5>
            <button type="button" class="close" @click="customerModal = false">
              <span>&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="name" v-model="newCustomer.name" placeholder="Name"
                    autocomplete="off" />
                  <label for="name">Name</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="owner_name" v-model="newCustomer.owner_name" placeholder="Contact Name"
                    autocomplete="off" />
                  <label for="owner_name">Contact Name</label>
                </div>
              </div>
              
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="email" v-model="newCustomer.email" placeholder="Email"
                    autocomplete="off" />
                  <label for="email">Email</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="mobile_no" v-model="newCustomer.mobile_no"
                    placeholder="Mobile Number" autocomplete="off" />
                  <label for="mobile_no">Mobile Number</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required">
                  <textarea class="form-control" id="address" v-model="newCustomer.address"
                    placeholder="Address" autocomplete="off"/>
                  <label for="address">Address</label>
                </div>
              </div>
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
import axios from 'axios'; // Add this import

export default {
  name: "CustomerList",
  data() {
    return {
      customerModal: false,
      isEditing: false,
      editIndex: null,
      newCustomer: {
        name: "",
        owner_name: "",
        email: "",
        mobile_no: "",
        address: ""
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
      customerData: [],
      currentPage: 1,
      perPage: 10, // Changed default to match initial request
      totalItems: 0, // Added for proper pagination
    };
  },
  mounted() {
    this.getCustomerList();
  },
  computed: {
    totalPages() {
      return Math.ceil(this.totalItems / this.perPage);
    },
  },
  methods: {
    async getCustomerList() {
      try {
        const response = await axios.get("/mcontrading/customerData", {
          params: {
            per_page: this.perPage,
            page: this.currentPage,
            name: this.options.filter.name
          }
        });
        this.customerData = response.data.data; // Assuming Laravel pagination structure
        this.totalItems = response.data.total;
      } catch (err) {
        console.error("Error fetching customers:", err);
      }
    },
    changePage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page;
        this.getCustomerList();
      }
    },
    showCustomerModal(customer = null, index = null) {
      this.isEditing = !!customer;
      this.editIndex = index;
      this.newCustomer = customer ? { ...customer } : { name: "", owner_name: "", email: "", mobile_no: "", address: "" };
      this.customerModal = true;
    },
    async saveCustomer() {
      if (!this.newCustomer.name || !this.newCustomer.owner_name || !this.newCustomer.email || !this.newCustomer.mobile_no || !this.newCustomer.address) {
        alert("Please fill in all required fields.");
        return;
      }

      try {
        if (this.isEditing) {
          await axios.put(`/mcontrading/customers/${this.newCustomer.id}`, this.newCustomer);
        } else {
          await axios.post('/mcontrading/customers', this.newCustomer);
        }
        this.customerModal = false;
        this.getCustomerList(); // Refresh the list after saving
      } catch (error) {
        console.error("Error saving customer:", error);
        alert("An error occurred while saving the customer.");
      }
    },
    async deleteCustomer(index) {
      if (confirm("Are you sure you want to delete this customer?")) {
        try {
          await axios.delete(`/mcontrading/customers/${this.customerData[index].id}`);
          this.getCustomerList(); // Refresh the list after deletion
        } catch (error) {
          console.error("Error deleting customer:", error);
          alert("An error occurred while deleting the customer.");
        }
      }
    },
    refreshTable() {
      this.currentPage = 1;
      this.getCustomerList();
    },
    loadPerPageData(value) {
      this.checkPerPage = value;
      this.perPage = value === "All" ? this.totalItems : parseInt(value);
      this.currentPage = 1;
      this.getCustomerList();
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