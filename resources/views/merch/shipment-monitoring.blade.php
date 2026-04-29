@extends('user.home-layout')
@section('title', 'Shipment Monitoring')

@push('css')
<style>
    .sm-wrap { padding: 6px; }

    .sm-card {
        border: 1px solid #d6eaf0;
        border-radius: 16px;
        box-shadow: 0 10px 28px rgba(13, 139, 157, .12), 0 2px 8px rgba(15, 23, 42, .06);
        overflow: hidden;
        background: linear-gradient(180deg, #ffffff 0%, #fbfeff 100%);
    }
    .sm-card .card-body { padding: 14px 16px; }
    .sm-filter {
        position: relative;
    }
    .sm-filter::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 4px;
        background: linear-gradient(90deg, #0d8b9d 0%, #13a3ba 50%, #22c55e 100%);
    }
    .sm-filter::after {
        content: '';
        position: absolute;
        left: 16px;
        right: 16px;
        top: 54px;
        height: 0px;
        background: linear-gradient(90deg, rgba(13, 139, 157, .28) 0%, rgba(19, 163, 186, .18) 50%, rgba(34, 197, 94, .22) 100%);
    }

    .sm-filter .form-control {
        border-radius: 10px;
        border-color: #dbe3ea;
        height: 40px;
        font-size: 14px;
        font-weight: 600;
        background: #ffffff;
        color: #111827;
    }
    .sm-filter label { font-size: 13px; font-weight: 800; color: #1f2937; margin-bottom: 6px; }
    .sm-filter .form-control:focus {
        border-color: #13a3ba;
        box-shadow: 0 0 0 0.15rem rgba(19, 163, 186, .15);
    }
    .sm-btn {
        border-radius: 10px;
        height: 40px;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: .2px;
        background: #0b73c8;
        border: 1px solid #0b73c8;
        color: #ffffff;
    }
    .sm-filter-title {
        margin: 0 0 10px;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: .3px;
        line-height: 1.02;
        color: #0d8b9d;
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .sm-filter-title::after {
        content: '';
        display: inline-block;
        width: 58px;
        height: 4px;
        border-radius: 8px;
        background: linear-gradient(90deg, #0d8b9d 0%, #13a3ba 60%, #22c55e 100%);
        box-shadow: 0 2px 8px rgba(13, 139, 157, .28);
        margin-top: 2px;
    }

    .sm-unit-card {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        transition: all .2s ease;
        box-shadow: 0 6px 18px rgba(15, 23, 42, .06);
    }
    .sm-unit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(2, 132, 199, .18);
        border-color: #7dd3fc;
    }
    .sm-unit-card.active {
        border-color: #0ea5e9 !important;
        box-shadow: 0 10px 24px rgba(14, 165, 233, .2);
    }
    .sm-unit-tone-0 { background: linear-gradient(135deg, #eef6ff 0%, #dbeafe 100%); }
    .sm-unit-tone-1 { background: linear-gradient(135deg, #ecfeff 0%, #cffafe 100%); }
    .sm-unit-tone-2 { background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); }
    .sm-unit-tone-3 { background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); }
    .sm-unit-name { font-weight: 700; color: #0f172a; }
    .sm-metric { font-size: 12px; color: #475569; }
    .sm-metric strong { color: #0f172a; }
    .sm-unit-card .card-body {
        padding: 10px 12px !important;
    }
    .sm-unit-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    .sm-unit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }
    .sm-unit-kpi {
        background: rgba(255, 255, 255, .72);
        border: 1px solid rgba(148, 163, 184, .22);
        border-radius: 8px;
        padding: 6px 6px;
        text-align: center;
    }
    .sm-unit-kpi .k {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        line-height: 1;
        margin-bottom: 4px;
    }
    .sm-unit-kpi .v {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }
    .sm-unit-kpi.sm-unit-kpi-percent .v {
        color: #0b73c8;
    }

    .sm-details-head {
        background: linear-gradient(90deg, #0d8b9d 0%, #13a3ba 100%);
        border-bottom: 1px solid #0b7f8f;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        padding: 8px 12px;
        min-height: 38px;
        align-items: center;
    }
    .sm-details-title {
        font-size: 15px;
        font-weight: 700;
        letter-spacing: .15px;
        line-height: 1.1;
    }
    .sm-details-head .text-muted { color: rgba(255,255,255,.92) !important; }
    .sm-summary-text {
        font-size: 13px !important;
        font-weight: 600;
        color: rgba(255,255,255,.95) !important;
        line-height: 1.1;
    }
    .sm-summary-text strong {
        font-size: 15px;
        font-weight: 700;
        color: #ffffff;
    }

    .sm-table-wrap { max-height: 68vh; overflow: auto; }
    .sm-table { font-size: 11px; margin-bottom: 0; }
    .sm-details-filter-mini {
        padding: 8px 12px !important;
    }
    .sm-details-filter-mini label {
        font-size: 11px !important;
        margin-bottom: 4px !important;
    }
    .sm-details-filter-mini .form-control {
        height: 34px !important;
        font-size: 12px !important;
        padding-top: 4px;
        padding-bottom: 4px;
    }
    .sm-inline-filter-bar {
        display: grid;
        grid-template-columns: 90px 1fr 90px 1fr 90px 1fr 90px 1fr auto;
        gap: 0;
        border: 1px solid #cfd4da;
        background: #dcdcdc;
        align-items: stretch;
    }
    .sm-inline-filter-cell {
        border-right: 1px solid #c0c6ce;
        padding: 4px 8px;
        min-height: 34px;
        display: flex;
        align-items: center;
        background: #e5e5e5;
        font-size: 13px;
        font-weight: 700;
        color: #101010;
        white-space: nowrap;
    }
    .sm-inline-filter-value {
        background: #f4f4f4;
        padding: 0 6px;
    }
    .sm-inline-filter-value select {
        width: 100%;
        height: 30px !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 4px;
        font-size: 14px !important;
        font-weight: 600;
        color: #111;
    }
    .sm-inline-filter-actions {
        border-right: 0;
        background: #f4f4f4;
        justify-content: center;
        min-width: 120px;
    }
    .sm-inline-filter-actions .btn {
        height: 28px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 6px;
        padding: 0 10px;
    }
    @media (max-width: 1199px) {
        .sm-inline-filter-bar {
            grid-template-columns: 90px 1fr 90px 1fr;
            row-gap: 1px;
        }
        .sm-inline-filter-actions {
            grid-column: 1 / -1;
            justify-content: flex-end;
            border-top: 1px solid #c0c6ce;
        }
    }
    .sm-table thead th {
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: .2px;
        font-size: 10px;
        font-weight: 700;
        color: #0f172a;
        background: #f8fafc;
        border-color: #e5e7eb;
    }
    .sm-table tbody td {
        vertical-align: middle;
        border-color: #eef2f7;
    }
    .sm-table .sm-total-row td {
        background: #eef6ff;
        font-weight: 700;
        color: #0b2a5b;
        border-color: #cfe0ff;
    }
    .sm-table tbody tr:nth-child(even) { background: #fcfdff; }
    .sm-table tbody tr:hover { background: #f0f9ff; }
    .sm-table .group-head {
        background: linear-gradient(90deg, #0f172a 0%, #1d4ed8 60%, #0ea5e9 100%) !important;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        border-color: #1d4ed8;
    }
    .sm-table .group-order {
        background: linear-gradient(90deg, #7c2d12 0%, #ea580c 100%) !important;
        color: #fff !important;
        border-color: #c2410c !important;
    }
    .sm-table .group-production {
        background: linear-gradient(90deg, #14532d 0%, #16a34a 100%) !important;
        color: #fff !important;
        border-color: #15803d !important;
    }
    .sm-table .group-shipment {
        background: linear-gradient(90deg, #312e81 0%, #6366f1 100%) !important;
        color: #fff !important;
        border-color: #4f46e5 !important;
    }
    .sm-table .sm-sticky-top-2 th,
    .sm-table .sm-sticky-top-3 th {
        background: #e0ecff;
        color: #0b2a5b;
        border-color: #bfd6ff;
    }
    .sm-sticky-top-1 th { position: sticky; top: 0; z-index: 20; }
    .sm-sticky-top-2 th { position: sticky; top: 27px; z-index: 19; }
    .sm-sticky-top-3 th { position: sticky; top: 54px; z-index: 18; }
</style>
@endpush

@section('main-content')
<div class="container-fluid py-3 sm-wrap">
    <div class="card mb-3 sm-card sm-filter">
        <div class="card-body">
            <form method="GET" action="{{ url('merch/shipment-monitoring') }}">
                <div class="row align-items-center">
                    <div class="col-md-3 d-flex align-items-center">
                        <h6 class="sm-filter-title mb-0">Shipment Monitoring</h6>
                    </div>
                    <div class="col-md-2">
                        <label class="small mb-1">Order Month</label>
                        <input type="month" id="sm_month" name="month" class="form-control form-control-sm" value="{{ $filters['month'] }}">
                    </div>
                    <div class="col-md-2">
                        <label class="small mb-1">PO Ex-Factory From</label>
                        <input type="date" id="sm_from_date" name="from_date" class="form-control form-control-sm" value="{{ $filters['from_date'] }}">
                    </div>
                    <div class="col-md-2">
                        <label class="small mb-1">PO Ex-Factory To</label>
                        <input type="date" id="sm_to_date" name="to_date" class="form-control form-control-sm" value="{{ $filters['to_date'] }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-primary btn-block sm-btn">Search</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        @forelse($summary as $index => $item)
            <div class="col-md-3 mb-3">
                <a class="text-decoration-none" href="{{ url('merch/shipment-monitoring?' . http_build_query(array_merge($filters, [
                    'selected_unit_id' => $item->unit_id,
                    'detail_unit_id' => $item->unit_id,
                    'detail_buyer_id' => '',
                    'detail_style' => '',
                    'detail_order' => '',
                    'detail_des' => ''
                ]))) }}">
                    <div class="card h-100 sm-unit-card sm-unit-tone-{{ $index % 4 }} {{ (string) $filters['selected_unit_id'] === (string) $item->unit_id ? 'active' : '' }}">
                        <div class="card-body">
                            <div class="sm-unit-head">
                                <h6 class="mb-0 sm-unit-name">{{ $item->unit_short_name }}</h6>
                            </div>
                            <div class="sm-unit-grid">
                                <div class="sm-unit-kpi">
                                    <span class="k">Buyer</span>
                                    <span class="v">{{ $item->buyer_count }}</span>
                                </div>
                                <div class="sm-unit-kpi">
                                    <span class="k">PO Qty</span>
                                    <span class="v">{{ number_format($item->po_qty) }}</span>
                                </div>
                                <div class="sm-unit-kpi">
                                    <span class="k">Shipment Qty</span>
                                    <span class="v">{{ number_format($item->shipment_qty ?? 0) }}</span>
                                </div>
                                <div class="sm-unit-kpi sm-unit-kpi-percent" style="grid-column: span 3;">
                                    <span class="k">Shipment %</span>
                                    <span class="v">{{ number_format($item->shipment_percent ?? 0, 2) }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning mb-0">No summary data found.</div>
            </div>
        @endforelse
    </div>

    @if(!empty($filters['selected_unit_id']))
        <div class="card sm-card">
            <div class="card-header d-flex justify-content-between sm-details-head">
                <strong class="sm-details-title">Unit Details</strong>
                <span class="small text-muted sm-summary-text">
                    Order Qty: <strong>{{ number_format($detailSummary->order_qty ?? 0) }}</strong>
                    &nbsp;|&nbsp;
                    Production: <strong>{{ number_format($detailSummary->production_qty ?? 0) }}</strong>
                    &nbsp;|&nbsp;
                    Shipment: <strong>{{ number_format($detailSummary->shipment_qty ?? 0) }}</strong>
                    ({{ number_format($detailSummary->shipment_percent ?? 0, 2) }}%)
                </span>
            </div>
            <div class="card-body border-bottom sm-filter sm-details-filter-mini">
                <form method="GET" action="{{ url('merch/shipment-monitoring') }}">
                    <input type="hidden" name="month" value="{{ $filters['month'] }}">
                    <input type="hidden" name="from_date" value="{{ $filters['from_date'] }}">
                    <input type="hidden" name="to_date" value="{{ $filters['to_date'] }}">
                    <input type="hidden" name="selected_unit_id" value="{{ $filters['selected_unit_id'] }}">
                    <input type="hidden" name="detail_unit_id" value="{{ $filters['detail_unit_id'] ?: $filters['selected_unit_id'] }}">
                    <div class="sm-inline-filter-bar">
                        <div class="sm-inline-filter-cell">Buyer:</div>
                        <div class="sm-inline-filter-cell sm-inline-filter-value">
                            <select name="detail_buyer_id" onchange="this.form.submit()">
                                <option value="">All Buyer</option>
                                @foreach($detailBuyers as $buyer)
                                    <option value="{{ $buyer->b_id }}" {{ (string) $filters['detail_buyer_id'] === (string) $buyer->b_id ? 'selected' : '' }}>
                                        {{ $buyer->b_shortname ?: $buyer->b_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm-inline-filter-cell">Style :</div>
                        <div class="sm-inline-filter-cell sm-inline-filter-value">
                            <select name="detail_style" onchange="this.form.submit()">
                                <option value="">All Style</option>
                                @foreach($detailStyles as $style)
                                    <option value="{{ $style }}" {{ (string)($filters['detail_style'] ?? '') === (string)$style ? 'selected' : '' }}>
                                        {{ $style }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm-inline-filter-cell">Order :</div>
                        <div class="sm-inline-filter-cell sm-inline-filter-value">
                            <select name="detail_order" onchange="this.form.submit()">
                                <option value="">All Order</option>
                                @foreach($detailOrders as $order)
                                    <option value="{{ $order }}" {{ (string)($filters['detail_order'] ?? '') === (string)$order ? 'selected' : '' }}>
                                        {{ $order }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm-inline-filter-cell">DES:</div>
                        <div class="sm-inline-filter-cell sm-inline-filter-value">
                            <select name="detail_des" onchange="this.form.submit()">
                                <option value="">All Des</option>
                                @foreach($detailDescriptions as $des)
                                    <option value="{{ $des }}" {{ (string)($filters['detail_des'] ?? '') === (string)$des ? 'selected' : '' }}>
                                        {{ $des }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm-inline-filter-cell sm-inline-filter-actions">
                            <a href="{{ url('merch/shipment-monitoring/export-details?' . http_build_query([
                                'month' => $filters['month'],
                                'from_date' => $filters['from_date'],
                                'to_date' => $filters['to_date'],
                                'selected_unit_id' => $filters['selected_unit_id'],
                                'detail_unit_id' => $filters['detail_unit_id'] ?: $filters['selected_unit_id'],
                                'detail_buyer_id' => $filters['detail_buyer_id'],
                                'detail_style' => $filters['detail_style'] ?? '',
                                'detail_order' => $filters['detail_order'] ?? '',
                                'detail_des' => $filters['detail_des'] ?? ''
                            ])) }}" class="btn btn-sm btn-success sm-btn">
                                Export Excel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive sm-table-wrap">
                    <table class="table table-sm table-bordered sm-table">
                        <thead class="thead-light">
                            <tr class="group-head sm-sticky-top-1">
                                <th colspan="9" class="text-center group-order">Order History</th>
                                <th colspan="8" class="text-center group-production">Production</th>
                                <th colspan="3" class="text-center group-shipment">Shipment</th>
                            </tr>
                            <tr class="sm-sticky-top-2">
                                <th rowspan="2" class="text-center">#</th>
                                <th rowspan="2">Buyer</th>
                                <th rowspan="2">Style</th>
                                <th rowspan="2">Order</th>
                                <th rowspan="2">Des</th>
                                <th rowspan="2" class="text-right">Order Qty</th>
                                <th rowspan="2">PO No</th>
                                <th rowspan="2" class="text-right">PO Qty</th>
                                <th rowspan="2">PO Ex-Fty</th>
                                <th colspan="2" class="text-center">Cutting Qty</th>
                                <th colspan="2" class="text-center">Sewing Qty</th>
                                <th colspan="2" class="text-center">Wash Qty</th>
                                <th colspan="2" class="text-center">Finished Qty</th>
                                <th rowspan="2">Today Ship</th>
                                <th rowspan="2">Ship Qty</th>
                                <th rowspan="2">Shipment %</th>
                            </tr>
                            <tr class="sm-sticky-top-3">
                                <th class="text-center">Today</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Today</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Today</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Today</th>
                                <th class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $sumOrderQty      = (float) $details->sum('order_qty');
                                $sumPoQty         = (float) $details->sum('po_qty');
                                $sumCuttingToday  = (float) $details->sum('cutting_today');
                                $sumCuttingTotal  = (float) $details->sum('cutting_total');
                                $sumSewingToday   = (float) $details->sum('sewing_today');
                                $sumSewingTotal   = (float) $details->sum('sewing_total');
                                $sumWashToday     = (float) $details->sum('wash_today');
                                $sumWashTotal     = (float) $details->sum('wash_total');
                                $sumFinishedToday = (float) $details->sum('finished_today');
                                $sumFinishedTotal = (float) $details->sum('finished_total');
                                $sumShipToday     = (float) $details->sum('ship_today');
                                $sumShipQty       = (float) $details->sum('ship_qty');
                                $sumShipmentPercent = $sumPoQty > 0 ? (($sumShipQty / $sumPoQty) * 100) : 0;
                            @endphp
                            <tr class="sm-total-row">
                                <td class="text-center">-</td>
                                <td colspan="4">Total Summary</td>
                                <td class="text-right">{{ number_format($sumOrderQty) }}</td>
                                <td>-</td>
                                <td class="text-right">{{ number_format($sumPoQty) }}</td>
                                <td>-</td>
                                <td class="text-center">{{ number_format($sumCuttingToday) }}</td>
                                <td class="text-center">{{ number_format($sumCuttingTotal) }}</td>
                                <td class="text-center">{{ number_format($sumSewingToday) }}</td>
                                <td class="text-center">{{ number_format($sumSewingTotal) }}</td>
                                <td class="text-center">{{ number_format($sumWashToday) }}</td>
                                <td class="text-center">{{ number_format($sumWashTotal) }}</td>
                                <td class="text-center">{{ number_format($sumFinishedToday) }}</td>
                                <td class="text-center">{{ number_format($sumFinishedTotal) }}</td>
                                <td class="text-center">{{ number_format($sumShipToday) }}</td>
                                <td class="text-center">{{ number_format($sumShipQty) }}</td>
                                <td class="text-center {{ $sumShipmentPercent >= 100 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($sumShipmentPercent, 2) }}%
                                </td>
                            </tr>
                            @forelse($details as $index => $row)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $row->buyer }}</td>
                                    <td>{{ $row->style }}</td>
                                    <td>{{ $row->order }}</td>
                                    <td>{{ $row->description }}</td>
                                    <td class="text-right">{{ number_format($row->order_qty) }}</td>
                                    <td style="white-space:nowrap; font-weight:600;">{{ $row->po_no }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($row->po_qty) }}</td>
                                    <td style="white-space:nowrap; color:#1a7a4a; font-weight:600;">{{ $row->po_ex_fty }}</td>
                                    <td class="text-center">{{ number_format($row->cutting_today ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->cutting_total ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->sewing_today ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->sewing_total ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->wash_today ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->wash_total ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->finished_today ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->finished_total ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->ship_today ?? 0) }}</td>
                                    <td class="text-center">{{ number_format($row->ship_qty ?? 0) }}</td>
                                    <td class="text-center {{ ($row->shipment_percent ?? 0) >= 100 ? 'text-success font-weight-bold' : 'text-danger font-weight-bold' }}">
                                        {{ number_format($row->shipment_percent ?? 0, 2) }}%
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="20" class="text-center text-muted">No details found for selected unit.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('js')
<script>
    (function () {
        var monthInput = document.getElementById('sm_month');
        var fromInput = document.getElementById('sm_from_date');
        var toInput = document.getElementById('sm_to_date');

        if (!monthInput || !fromInput || !toInput) return;

        function clearMonthIfDateRangeSet() {
            if (fromInput.value && toInput.value) {
                monthInput.value = '';
            }
        }

        function clearDateRangeIfMonthSet() {
            if (monthInput.value) {
                fromInput.value = '';
                toInput.value = '';
            }
        }

        fromInput.addEventListener('change', clearMonthIfDateRangeSet);
        toInput.addEventListener('change', clearMonthIfDateRangeSet);
        monthInput.addEventListener('change', clearDateRangeIfMonthSet);
    })();
</script>
@endpush
