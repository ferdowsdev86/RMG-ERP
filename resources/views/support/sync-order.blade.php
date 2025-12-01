{{-- @extends('accounting.backend.layouts.master-layout') --}}
@extends('store_inventory.layout')

@section('title', $title)

@section('page-css')
<style>
    :root {
        --primary-color: #4361ee;
        --success-color: #06d6a0;
        --warning-color: #ffd166;
        --danger-color: #ef476f;
        --light-bg: #f8fafc;
        --border-color: #e2e8f0;
        --text-muted: #64748b;
    }

    .card-box {
        background: #ffffff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid var(--border-color);
        margin-bottom: 24px;
    }

    .summary-card {
        border-left: 4px solid var(--primary-color);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .order-summary-item {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        transition: all 0.3s ease;
        border-radius: 8px;
        margin-bottom: 8px;
        background: #ffffff;
    }

    .order-summary-item:hover {
        background-color: #f1f5f9;
        transform: translateX(4px);
    }

    .order-summary-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .status-badge {
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    .progress {
        height: 10px;
        border-radius: 10px;
        background-color: #e2e8f0;
        overflow: hidden;
    }

    .progress-bar {
        border-radius: 10px;
        transition: width 0.6s ease;
    }

    .orders-list {
        max-height: 500px;
        overflow-y: auto;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0;
        background: #ffffff;
    }

    .order-checkbox-item {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        transition: all 0.2s ease;
    }

    .order-checkbox-item:hover {
        background-color: #f8fafc;
    }

    .order-checkbox-item:last-child {
        border-bottom: none;
    }

    .search-box {
        position: sticky;
        top: 0;
        background: white;
        padding: 16px 0;
        z-index: 10;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 0;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 16px;
        opacity: 0.7;
    }

    .selection-info {
        background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
        border: 1px solid #bae6fd;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .form-check-label {
        cursor: pointer;
        user-select: none;
    }

    .btn {
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 20px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: var(--primary-color);
        border: none;
    }

    .btn-primary:hover {
        background: #3a56d4;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
    }

    .input-group .form-control {
        border-radius: 8px 0 0 8px;
        border: 1px solid var(--border-color);
        padding: 12px 16px;
    }

    .input-group .btn {
        border-radius: 0 8px 8px 0;
    }

    .card-title {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .card-text {
        color: var(--text-muted);
        font-weight: 500;
    }

    .summary-section {
        animation: fadeInUp 0.5s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .spinner-border {
        width: 2rem;
        height: 2rem;
    }

    .selection-count-badge {
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        margin-left: 8px;
    }

    .order-code {
        font-weight: 600;
        color: #1e293b;
    }

    .order-meta {
        color: var(--text-muted);
        font-size: 0.875rem;
    }

    /* Custom scrollbar */
    .orders-list::-webkit-scrollbar {
        width: 6px;
    }

    .orders-list::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 0 12px 12px 0;
    }

    .orders-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    .orders-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .section-title {
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f1f5f9;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .selection-actions {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    /* Loading States */
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        z-index: 100;
    }

    .pulse-loading {
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
        100% {
            opacity: 1;
        }
    }

    @media (max-width: 768px) {
        .card-box {
            padding: 16px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
        }

        .selection-actions {
            flex-direction: column;
            width: 100%;
        }

        .selection-actions .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home"></i>
                    <a href="{{ route('pms.dashboard') }}">Home</a>
                </li>
                <li class="active">{{ $title }}</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="card-box mb-4 position-relative">
                <h4 class="section-title">Sync Order Selection</h4>

                <div class="selection-info" id="selectionInfo" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-primary me-2 fs-5"></i>
                            <div>
                                <span class="fw-bold" id="selectedInfoText">
                                    <span id="selectedCount">0</span> orders selected across all searches
                                </span>
                                <span class="selection-count-badge" id="selectedBadge">0</span>
                            </div>
                        </div>
                        <div class="selection-actions">
                            <button id="submitSelected" class="btn btn-primary" disabled>
                                <i class="fas fa-sync-alt me-2"></i> Process Selected Orders
                                <span class="badge bg-light text-dark ms-2" id="processBadge">0</span>
                            </button>
                            <button id="clearAllSelections" class="btn btn-outline-danger">
                                <i class="fas fa-times me-1"></i> Clear All
                            </button>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label fw-bold fs-6 text-dark">Select Multiple Orders</label>
                            <p class="text-muted mb-3">Search for orders and select multiple items to process in batch</p>
                        </div>

                        <div class="search-box">
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fa fa-search text-muted"></i>
                                </span>
                                <input type="text" id="orderSearch" class="form-control border-start-0" placeholder="Search by order code, ID, or items..." style="height:45px">
                                <button class="btn btn-light border" type="button" id="clearSearch">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">
                                    <span id="visibleCount">0</span> orders in current search
                                </small>
                                <div class="action-buttons">
                                    <button id="selectAllVisible" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-check-double me-1"></i> Select All Visible
                                    </button>
                                    <button id="deselectAllVisible" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-times-circle me-1"></i> Deselect Visible
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="orders-list position-relative" id="ordersList">
                            <div class="empty-state">
                                <i class="fa fa-search fa-3x mb-3"></i>
                                <h5 class="mb-2">Search for Orders</h5>
                                <p class="mb-0">Start typing to search and select orders for processing</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="summarySection" class="card-box summary-section" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="section-title mb-0">Processing Summary</h4>
                    <button id="closeSummary" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times me-1"></i> Close Summary
                    </button>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card summary-card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="card-title text-primary mb-0" id="totalOrders">0</h5>
                                        <p class="card-text">Total Orders</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-clipboard-list fa-2x text-primary opacity-25"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card summary-card h-100" style="border-left-color: var(--success-color);">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="card-title text-success mb-0" id="successOrders">0</h5>
                                        <p class="card-text">New Created</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-plus-circle fa-2x text-success opacity-25"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card summary-card h-100" style="border-left-color: var(--warning-color);">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="card-title text-warning mb-0" id="updatedOrders">0</h5>
                                        <p class="card-text">Updated</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-edit fa-2x text-warning opacity-25"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card summary-card h-100" style="border-left-color: var(--danger-color);">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="card-title text-danger mb-0" id="failedOrders">0</h5>
                                        <p class="card-text">Failed</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-exclamation-triangle fa-2x text-danger opacity-25"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark">Processing Progress</span>
                        <span id="progressText" class="fw-bold text-primary">0%</span>
                    </div>
                    <div class="progress">
                        <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5 class="fw-bold text-dark mb-3">Order Details</h5>
                    <div id="orderDetails" class="mt-3">
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('page-script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    let allOrders = [];
    let selectedOrders = new Set();
    let currentVisibleOrders = new Set();

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    let searchTimeout;
    $('#orderSearch').on('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = $(this).val().trim();

        if (searchTerm.length === 0) {
            showEmptyState();
            currentVisibleOrders.clear();
            updateVisibleCount();
            return;
        }

        if (searchTerm.length < 1) {
            showEmptyState('Type at least 1 character to search');
            currentVisibleOrders.clear();
            updateVisibleCount();
            return;
        }

        $('#ordersList').html(`
            <div class="loading-overlay">
                <div class="text-center">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden"></span>
                    </div>
                </div>
            </div>
            <div class="empty-state pulse-loading">
                <div class="spinner-border text-primary mb-3" role="status"></div>
            </div>
        `);

        searchTimeout = setTimeout(() => {
            searchOrders(searchTerm);
        }, 500);
    });

    $('#clearSearch').on('click', function() {
        $('#orderSearch').val('');
        showEmptyState();
        currentVisibleOrders.clear();
        updateVisibleCount();
    });

    $('#clearAllSelections').on('click', function() {
        if (selectedOrders.size > 0) {
            Swal.fire({
                title: 'Clear All Selections?',
                text: `Are you sure you want to clear ${selectedOrders.size} selected orders?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, clear all!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    selectedOrders.clear();
                    $('.order-checkbox').prop('checked', false);
                    updateSelectionInfo();
                    updateVisibleCount();
                    renderOrdersList();

                    Toast.fire({
                        icon: 'success',
                        title: 'All selections cleared'
                    });
                }
            });
        }
    });

    function searchOrders(searchTerm) {
        $.ajax({
            url: "{{ url('/support/sync-order/list') }}",
            dataType: 'json',
            data: { search: searchTerm },
            beforeSend: function() {
                // Loading
            },
            success: function(response) {
                allOrders = response;
                renderOrdersList();
            },
            error: function(xhr) {
                $('#ordersList').html(`
                    <div class="empty-state">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3 text-danger"></i>
                        <h5 class="text-danger">Failed to load orders</h5>
                        <p class="text-muted">Please try again later</p>
                        <button class="btn btn-outline-primary btn-sm mt-2" onclick="searchOrders('${searchTerm}')">
                            <i class="fas fa-redo me-1"></i> Retry
                        </button>
                    </div>
                `);
                currentVisibleOrders.clear();
                updateVisibleCount();

                Toast.fire({
                    icon: 'error',
                    title: 'Failed to search orders'
                });
            }
        });
    }

    function renderOrdersList() {
        if (allOrders.length === 0) {
            showEmptyState('No orders found matching your search');
            currentVisibleOrders.clear();
            updateVisibleCount();
            return;
        }

        let html = '';
        currentVisibleOrders.clear();

        const uniqueOrders = [];
        const seenIds = new Set();

        allOrders.forEach(order => {
            const id = order.id || order.order_id;
            if (!seenIds.has(id)) {
                seenIds.add(id);
                uniqueOrders.push({
                    id: id.toString(),
                    text: order.text || `${order.order_code} (Items: ${order.order_qty})`,
                    order_code: order.order_code,
                    order_qty: order.order_qty
                });
                currentVisibleOrders.add(id.toString());
            }
        });

        uniqueOrders.forEach(order => {
            const isChecked = selectedOrders.has(order.id);
            html += `
            <div class="order-checkbox-item">
                <div class="form-check">
                    <input class="form-check-input order-checkbox" type="checkbox"
                           value="${order.id}" id="order_${order.id}"
                           ${isChecked ? 'checked' : ''}>
                    <label class="form-check-label w-100" for="order_${order.id}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="order-code">${order.order_code || order.text}</span>
                                <span class="order-meta ms-2">${order.order_qty} items</span>
                            </div>
                            ${isChecked ?
                                '<span class="badge bg-success status-badge"><i class="fas fa-check me-1"></i>Selected</span>' :
                                ''}
                        </div>
                    </label>
                </div>
            </div>
            `;
        });

        $('#ordersList').html(html);
        updateVisibleCount();
        updateSelectionInfo();
    }

    function showEmptyState(message = 'Start typing to search for orders') {
        $('#ordersList').html(`
            <div class="empty-state">
                <i class="fa fa-search fa-3x mb-3"></i>
                <h5 class="mb-2">Search for Orders</h5>
                <p>${message}</p>
            </div>
        `);
        currentVisibleOrders.clear();
        updateVisibleCount();
    }

    $('#selectAllVisible').on('click', function() {
        $('.order-checkbox').each(function() {
            const orderId = $(this).val();
            selectedOrders.add(orderId);
            $(this).prop('checked', true);
        });
        updateSelectionInfo();
        renderOrdersList();

        Toast.fire({
            icon: 'success',
            title: 'All visible orders selected'
        });
    });

    $('#deselectAllVisible').on('click', function() {
        $('.order-checkbox').each(function() {
            const orderId = $(this).val();
            selectedOrders.delete(orderId);
            $(this).prop('checked', false);
        });
        updateSelectionInfo();
        renderOrdersList();

        Toast.fire({
            icon: 'info',
            title: 'Visible orders deselected'
        });
    });

    function updateVisibleCount() {
        $('#visibleCount').text(currentVisibleOrders.size);
    }

    function updateSelectionInfo() {
        const selectedCount = selectedOrders.size;
        $('#selectedCount').text(selectedCount);
        $('#selectedBadge').text(selectedCount);
        $('#processBadge').text(selectedCount);

        if (selectedCount > 0) {
            $('#selectionInfo').show();
            $('#submitSelected').prop('disabled', false);
            $('#selectedInfoText').html(`<strong>${selectedCount}</strong> orders selected across all searches`);
        } else {
            $('#selectionInfo').hide();
            $('#submitSelected').prop('disabled', true);
        }
    }

    $(document).on('change', '.order-checkbox', function() {
        const orderId = $(this).val();

        if ($(this).is(':checked')) {
            selectedOrders.add(orderId);
        } else {
            selectedOrders.delete(orderId);
        }

        updateSelectionInfo();
        renderOrdersList();
    });

    $('#submitSelected').on('click', function () {
        const selected = Array.from(selectedOrders);

        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Orders Selected',
                text: 'Please select at least one order to process.',
                confirmButtonColor: '#3085d6',
            });
            return;
        }

        Swal.fire({
            title: 'Process Selected Orders?',
            html: `You are about to process <strong>${selected.length}</strong> orders.<br><br>This action will sync them with the accounting system.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, process them!',
            cancelButtonText: 'Cancel',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const $button = $('#submitSelected');
                $button.prop('disabled', true).html('<span class="loading-spinner me-2"></span> Processing...');

                return $.post(
                    "{{ url('/support/sync-order/process') }}",
                    { order_ids: selected }
                ).then(function (response) {
                    if (response.status) {
                        displaySummary(response.data);
                        selectedOrders.clear();
                        updateSelectionInfo();
                        renderOrdersList();

                        return response;
                    } else {
                        throw new Error(response.message || "Unknown error occurred");
                    }
                }).fail(function (xhr) {
                    let msg = 'Request failed';
                    if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;
                    throw new Error(msg);
                }).always(() => {
                    $button.prop('disabled', false).html('<i class="fas fa-sync-alt me-2"></i> Process Selected Orders');
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Toast.fire({
                    icon: 'success',
                    title: 'Orders processed successfully'
                });
            }
        }).catch((error) => {
            Swal.fire({
                icon: 'error',
                title: 'Processing Failed',
                text: error.message,
                confirmButtonColor: '#3085d6',
            });
        });
    });

    $('#closeSummary').on('click', function() {
        $('#summarySection').hide();
    });

    function displaySummary(data) {
        $('#totalOrders').text(data.summary.total_orders);
        $('#successOrders').text(data.summary.successful);
        $('#updatedOrders').text(data.summary.updated);
        $('#failedOrders').text(data.summary.failed || 0);

        const progressPercentage = data.summary.total_orders > 0 ?
            Math.round((data.summary.successful / data.summary.total_orders) * 100) : 0;
        $('#progressBar').css('width', progressPercentage + '%');
        $('#progressText').text(progressPercentage + '%');

        if (progressPercentage === 100) {
            $('#progressBar').removeClass('bg-warning').addClass('bg-success');
        } else {
            $('#progressBar').removeClass('bg-success').addClass('bg-warning');
        }

        let orderDetailsHtml = '';

        if (data.orders && data.orders.length > 0) {
            data.orders.forEach(order => {
                let statusBadge = '';
                let statusText = '';
                let textColor = '';
                let icon = '';

                if (order.status === 'success') {
                    statusBadge = 'success';
                    statusText = 'Successfully Processed';
                    textColor = 'text-success';
                    icon = 'fa-check-circle';
                } else if (order.status === 'updated') {
                    statusBadge = 'warning';
                    statusText = 'Updated Existing Record';
                    textColor = 'text-warning';
                    icon = 'fa-edit';
                } else {
                    statusBadge = 'danger';
                    statusText = 'Failed to Process';
                    textColor = 'text-danger';
                    icon = 'fa-exclamation-triangle';
                }

                orderDetailsHtml += `
                <div class="order-summary-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 ${textColor}">
                                <i class="fas ${icon} me-2"></i>${order.order_code}
                            </h6>
                            <p class="mb-0 order-meta">Order ID: ${order.order_id} | Items: ${order.items_processed}</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-${statusBadge} status-badge">${statusText}</span>
                            ${order.message ? `<p class="mb-0 small mt-2 text-muted">${order.message}</p>` : ''}
                        </div>
                    </div>
                </div>
                `;
            });
        } else {
            orderDetailsHtml = '<div class="text-center text-muted py-5"><i class="fas fa-inbox fa-3x mb-3"></i><p>No order details available</p></div>';
        }

        $('#orderDetails').html(orderDetailsHtml);
        $('#summarySection').show();

        $('html, body').animate({
            scrollTop: $('#summarySection').offset().top - 20
        }, 500);
    }

    updateSelectionInfo();
});
</script>
@endsection