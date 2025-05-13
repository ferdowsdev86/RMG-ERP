<template>
    <div class="app-container">
        <!-- Left Side: Product Section -->
        <div class="left">
            <div class="form-group">
                <label>Warehouse</label>
                <select v-model="form.warehouse">
                    <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
                        {{ warehouse.name }}
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Search Product</label>
                <div class="autocomplete-container">
                    <input type="text" v-model="searchText" @input="searchProducts" @keydown.down="moveDown"
                        @keydown.up="moveUp" @keydown.enter="selectProduct" placeholder="Search by product name..."
                        class="autocomplete-input" />
                    <ul class="autocomplete-results" v-if="filteredProducts.length > 0 && searchText">
                        <li v-for="(product, index) in filteredProducts" :key="product.id"
                            @click="selectProductFromList(product)"
                            :class="{ 'highlighted': highlightedIndex === index }">
                            {{ product.name }} (Stock: {{ product.stock }} kg, Margin: {{ product.margin }})
                        </li>
                    </ul>
                </div>
            </div>

            <div class="product-list" v-if="form.products.length > 0">
                <h4>Added Products ({{ form.products.length }})</h4>
                <div style="max-height: 500px; overflow-y: auto; mt-4">
                    <div class="product-card" v-for="(product, index) in form.products" :key="index">
                        <div class="product-info">
                            <div class="product-header">
                                <span class="product-name">{{ product.name }}</span>
                                <span class="product-stock">Stock: {{ product.stock }} kg</span>
                                <span class="product-margin">Margin: {{ product.margin }}</span>
                            </div>
                            <div class="product-controls">
                                <div class="control-group">
                                    <label>Qty (kg)</label>
                                    <input type="number" v-model.number="product.qty" min="0" :max="product.stock"
                                        @change="validateQty(product)" />
                                </div>
                                <div class="control-group">
                                    <label>Price</label>
                                    <input type="number" v-model.number="product.price" min="0" step="0.01" />
                                </div>
                                <div class="control-group">
                                    <label>Discount %</label>
                                    <input type="number" v-model.number="product.discount" min="0" max="100" />
                                </div>
                                <button @click="removeProduct(index)" class="remove-btn">×</button>
                            </div>
                        </div>
                        <div class="product-subtotal">
                            Subtotal: {{ calculateProductSubtotal(product).toFixed(2) }}
                        </div>
                    </div>
                </div>

            </div>
            <div v-else class="empty-state">
                <p>No products added yet. Search and select products to add them.</p>
            </div>
        </div>

        <!-- Right Side: Customer and Summary -->
        <div class="right">
            <div class="form-section">
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" v-model="form.customerName" />
                </div>
                <div class="form-group">
                    <label>Customer Address</label>
                    <input type="text" v-model="form.customerAddress" />
                </div>
                <div class="form-group">
                    <label>BIN</label>
                    <input type="text" v-model="form.bin" />
                </div>
            </div>

            <div>
                <div class="totals">
                    <p class="line">
                        <span>Subtotal :</span>
                        <span>{{ subtotal.toFixed(2) }}</span>
                    </p>
                    <p class="line">
                        <span>(+) VAT :</span>
                        <span class="vat-input">
                            <input type="number" v-model.number="form.vat" min="0" max="100" /> %
                        </span>
                        <span>{{ vatAmount.toFixed(2) }}</span>
                    </p>
                    <p class="line">
                        <span>(-) Discount :</span>
                        <span class="discount-input">
                            <input type="number" v-model.number="form.totalDiscount" min="0"
                                :max="subtotal + vatAmount" />
                        </span>
                        <span>{{ totalDiscountAmount.toFixed(2) }}</span>
                    </p>
                    <hr />
                    <h4 class="line total-line">
                        <span>Total :</span>
                        <span>{{ total.toFixed(2) }}</span>
                    </h4>
                </div>


                <button class="checkout-btn" @click="checkout" :disabled="form.products.length === 0">
                    <i class="fa fa-cart-plus"></i> CHECKOUT ({{ total.toFixed(2) }})
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref, computed } from 'vue'

// Sample data (would come from API in real app)
const warehouses = [
    { id: 1, name: 'Warehouse 1' },
    { id: 2, name: 'Warehouse 2' },
    { id: 3, name: 'Warehouse 3' }
]

const allProducts = [
    { id: 1, name: 'Elam 109', stock: 3.4, margin: 320, price: 380 },
    { id: 2, name: 'Elam 110', stock: 5.2, margin: 350, price: 420 },
    { id: 3, name: 'Cotton 201', stock: 12.8, margin: 280, price: 320 },
    { id: 4, name: 'Silk 301', stock: 2.1, margin: 450, price: 520 },
    { id: 5, name: 'Wool 401', stock: 8.5, margin: 380, price: 450 }
]

const searchText = ref('')
const filteredProducts = ref([])
const highlightedIndex = ref(-1)

const form = reactive({
    warehouse: 1,
    customerName: '',
    customerAddress: '',
    bin: '',
    salesPersonName: '',
    remarks: '',
    vat: 0,
    totalDiscount: 0,
    products: []
})

function searchProducts() {
    if (!searchText.value) {
        filteredProducts.value = []
        highlightedIndex.value = -1
        return
    }
    filteredProducts.value = allProducts.filter(product =>
        product.name.toLowerCase().includes(searchText.value.toLowerCase())
    )
}

function selectProductFromList(product) {
    addProduct(product)
    searchText.value = ''
    filteredProducts.value = []
    highlightedIndex.value = -1
}

function moveDown() {
    if (highlightedIndex.value < filteredProducts.value.length - 1) {
        highlightedIndex.value++
    }
}

function moveUp() {
    if (highlightedIndex.value > 0) {
        highlightedIndex.value--
    }
}

function selectProduct() {
    if (highlightedIndex.value >= 0 && filteredProducts.value[highlightedIndex.value]) {
        selectProductFromList(filteredProducts.value[highlightedIndex.value])
    }
}

function addProduct(product) {
    const exists = form.products.some(p => p.id === product.id)
    if (exists) {
        alert('This product is already added')
        return
    }

    form.products.push({
        ...product,
        qty: 1,
        discount: 0
    })
}

function removeProduct(index) {
    form.products.splice(index, 1)
}

function validateQty(product) {
    if (product.qty > product.stock) {
        alert(`Cannot order more than available stock (${product.stock} kg)`)
        product.qty = product.stock
    }
}

function calculateProductSubtotal(product) {
    return product.qty * product.price * (1 - product.discount / 100)
}

const subtotal = computed(() => {
    return form.products.reduce((sum, product) => sum + calculateProductSubtotal(product), 0)
})

const vatAmount = computed(() => {
    return subtotal.value * (form.vat / 100)
})

const totalDiscountAmount = computed(() => {
    return Math.min(form.totalDiscount, subtotal.value + vatAmount.value)
})

const total = computed(() => {
    return subtotal.value + vatAmount.value - totalDiscountAmount.value
})

function checkout() {
    const orderData = {
        ...form,
        total: total.value,
        date: new Date().toISOString()
    }

    console.log('Order submitted:', orderData)
    alert(`Order submitted successfully!\nTotal: ${total.value.toFixed(2)}`)

    form.products = []
    form.vat = 0
    form.totalDiscount = 0
}
</script>

<style scoped>
.app-container {
    display: flex;
    justify-content: space-between;
    height: 100%;
    margin-bottom: 10px;
}

.left {
    flex: 2;
    background: #f6f8ff;
    padding: 20px;
    border-radius: 10px 0 0 10px;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
}

.right {
    background: #ffffff;
    padding: 20px;
    border-radius: 0 10px 10px 0;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

input,
select,
textarea {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
    box-sizing: border-box;
    margin-bottom: 10px;
}

.autocomplete-container {
    position: relative;
}

.autocomplete-input {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.autocomplete-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 200px;
    overflow-y: auto;
    background: white;
    border: 1px solid #ddd;
    border-radius: 0 0 6px 6px;
    z-index: 10;
    margin: 0;
    padding: 0;
    list-style: none;
}

.autocomplete-results li {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
}

.autocomplete-results li:hover,
.autocomplete-results li.highlighted {
    background-color: #f5f5f5;
}

.product-list {
    margin-top: 20px;
}

.product-card {
    border: 1px solid #ddd;
    padding: 15px;
    margin-top: 10px;
    border-radius: 8px;
    background: #fff;
}

.product-info {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.product-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.product-name {
    font-weight: bold;
    flex: 1;
    min-width: 120px;
}

.product-stock,
.product-margin {
    color: #666;
    font-size: 0.9em;
}

.product-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.control-group {
    display: flex;
    flex-direction: column;
    min-width: 80px;
    flex: 1;
}

.control-group label {
    font-size: 0.8em;
    color: #666;
    margin-bottom: 4px;
}

.control-group input {
    width: 100%;
    padding: 8px;
    margin-bottom: 0;
}

.remove-btn {
    background: #ff5252;
    color: white;
    border: none;
    border-radius: 4px;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 16px;
    flex-shrink: 0;
}

.remove-btn:hover {
    background: #ff0000;
}

.product-subtotal {
    margin-top: 10px;
    font-weight: bold;
    text-align: right;
    color: #0097a7;
    padding-top: 10px;
    border-top: 1px dashed #ddd;
}

.empty-state {
    text-align: center;
    padding: 20px;
    color: #666;
}

.checkout-btn {
    margin-top: 20px;
    background: #0097a7;
    color: white;
    padding: 12px;
    width: 100%;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
}

.checkout-btn:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.checkout-btn:hover:not(:disabled) {
    background: #0097a7;
}

.totals {
    font-size: 14px;
}

.form-section {
    align-self: flex-start;
}


.line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 8px 0;
}

.vat-input,
.discount-input {
    display: flex;
    align-items: center;
    gap: 4px;
}

.vat-input input,
.discount-input input {
    width: 100px;
    text-align: center;
    border: none;
    border-bottom: 1px solid #000;
    outline: none;
}

.total-line {
    font-weight: bold;
    font-size: 16px;
    margin-top: 12px;
}

hr {
    margin: 10px 0;
    border: none;
    border-top: 1px solid #ccc;
}


@media (max-width: 768px) {
    .app-container {
        flex-direction: column;
    }

    .left,
    .right {
        width: 100%;
    }
}
</style>