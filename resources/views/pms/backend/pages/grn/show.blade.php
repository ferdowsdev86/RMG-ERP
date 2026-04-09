@if (isset($grn))

    <div class="row">

        <?php
        $TS = systemDoubleValue($grn->relPurchaseOrder->relQuotation->relSuppliers->SupplierRatings->sum('total_score'), 2);
        $TC = $grn->relPurchaseOrder->relQuotation->relSuppliers->SupplierRatings->count();
        
        $totalScore = isset($TS) ? $TS : 0;
        $totalCount = isset($TC) ? $TC : 0;
        ?>

        <div class="col-md-12">
            <div class="panel panel-info">

                <div class="col-lg-12 invoiceBody">
                    <div class="invoice-details mt25 row">

                        <div class="well col-4">
                            <ul class="list-unstyled mb0">
                                <li>
                                    <div class="ratings">
                                        <a href="{{ route('pms.supplier.profile', $grn->relPurchaseOrder->relQuotation->relSuppliers->sup_id) }}"
                                            target="_blank"><span>Rating:</span></a> {!! ratingGenerate($totalScore, $totalCount) !!}
                                    </div>
                                    <h5 class="review-count"></h5>
                                </li>
                                <li><strong>{{ __('Supplier') }} :</strong>
                                    {{ isset($grn->relPurchaseOrder->relQuotation->relSuppliers->sup_name) ? $grn->relPurchaseOrder->relQuotation->relSuppliers->sup_name : '' }}
                                </li>
                                <li><strong>{{ __('Email') }} :</strong>
                                    {{ isset($grn->relPurchaseOrder->relQuotation->relSuppliers->email) ? $grn->relPurchaseOrder->relQuotation->relSuppliers->email : '' }}
                                </li>
                                <li><strong>{{ __('Phone') }} :</strong>
                                    {{ isset($grn->relPurchaseOrder->relQuotation->relSuppliers->phone) ? $grn->relPurchaseOrder->relQuotation->relSuppliers->phone : '' }}
                                </li>
                                <li><strong>{{ __('Address') }}:</strong>
                                    {{ isset($grn->relPurchaseOrder->relQuotation->relSuppliers->sup_address) ? $grn->relPurchaseOrder->relQuotation->relSuppliers->sup_address : '' }}
                                </li>

                            </ul>
                        </div>
                        <div class="col-4">
                            <ul class="list-unstyled mb0 pull-right">
                                <li><strong>{{ __('Date') }} :</strong>
                                    {{ date('d-M-Y', strtotime($grn->created_at)) }}</li>
                                <li><strong>{{ __('Gate In No') }}:</strong> {{ $grn->reference_no }}</li>
                                <li><strong>{{ __('Challan No.') }}:</strong> {{ $grn->challan }}</li>
                                <li><strong>{{ __('Challan Qty.') }}:</strong>
                                    {{ $grn->relGoodsReceivedItems->sum('challan_qty') }}</li>
                            </ul>
                        </div>
                        <div class="col-4">
                            <ul class="list-unstyled mb0 pull-right">
                                <li><strong>{{ __('Received Qty.') }}:</strong> <span class="capitalize">
                                        {{ $grn->received_status }}</span></li>
                                <li><strong>{{ __('Received Status') }}:</strong> <span class="capitalize">
                                        {{ $grn->received_status }}</span></li>
                                <li><strong>{{ __('Received By') }}:</strong> <span class="capitalize">
                                        {{ $grn->relUsersList->name }}</span></li>
                                <li><strong>{{ __('Received Unit') }}:</strong> <span class="capitalize">
                                        {{ $grn->relPurchaseOrder->unit->hr_unit_name }}</span></li>
                            </ul>
                        </div>

                    </div>
                </div>
                <div class="table-responsive">

                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="text-center">
                                <th>SL</th>
                                <th>Category</th>
                                <th>Product</th>
                                <th>UOM</th>
                                @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
                                    @if ($without_price == 0)
                                        <th>Unit Price
                                            ({{ isset($grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code) ? $grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code : '' }})
                                        </th>
                                    @endif
                                    <th>Challan Qty</th>
                                    <th>Received Qty</th>
                                    @if ($without_price == 0)
                                        <th>Subtotal
                                            ({{ isset($grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code) ? $grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code : '' }})
                                        </th>
                                    @endif
                                @else
                                    @if (!auth()->user()->hasRole('Gate Permission'))
                                        @if ($without_price == 0)
                                            <th>Unit Price
                                                ({{ isset($grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code) ? $grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code : '' }})
                                            </th>
                                        @endif
                                        <th>Challan Qty</th>
                                        <th>Received Qty</th>
                                        @if ($without_price == 0)
                                            <th>Subtotal
                                                ({{ isset($grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code) ? $grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code : '' }})
                                            </th>
                                        @endif
                                    @else
                                        <th>Challan Qty</th>
                                    @endif
                                @endif

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($grn->relGoodsReceivedItems as $key => $item)
                                @php
                                    $isMaterial = optional($requisition)->type == 3;

                                    // Category
                                    $category = $isMaterial
                                        ? $item->relMaterial->category->mcat_name ?? ''
                                        : $item->relProduct->category->name ?? '';

                                    // Name
                                    $name = $isMaterial
                                        ? $item->relMaterial->item_name ?? ''
                                        : $item->relProduct->name ?? '';

                                    // Unit
                                    $unit = $isMaterial
                                        ? $item->relMaterial->item_uom->uom->measurement_name ?? ''
                                        : $item->relProduct->productUnit->unit_name ?? '';
                                @endphp

                                <tr>
                                    <td class="text-center">{{ $key + 1 }}</td>

                                    <td>{{ $category }}</td>

                                    <td>
                                        {{ $name }}
                                        @if (!$isMaterial)
                                            {{ getProductAttributesFaster($item->relProduct) }}
                                        @endif
                                    </td>

                                    <td>{{ $unit }}</td>

                                    @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
                                        @if ($without_price == 0)
                                            <td class="text-right">{{ systemMoneyFormat($item->unit_amount) }}</td>
                                        @endif

                                        <td class="text-center">{{ systemDoubleValue($item->challan_qty, 2) }}</td>
                                        <td class="text-center">{{ systemDoubleValue($item->qty, 2) }}</td>

                                        @if ($without_price == 0)
                                            <td class="text-right">{{ systemMoneyFormat($item->sub_total) }}</td>
                                        @endif
                                    @else
                                        @if (!auth()->user()->hasRole('Gate Permission'))
                                            @if ($without_price == 0)
                                                <td class="text-right">{{ systemMoneyFormat($item->unit_amount) }}</td>
                                            @endif

                                            <td class="text-center">{{ systemDoubleValue($item->challan_qty, 2) }}</td>
                                            <td class="text-center">{{ systemDoubleValue($item->qty, 2) }}</td>

                                            @if ($without_price == 0)
                                                <td class="text-right">{{ systemMoneyFormat($item->sub_total) }}</td>
                                            @endif
                                        @else
                                            <td class="text-center">{{ systemDoubleValue($item->challan_qty, 2) }}</td>
                                        @endif
                                    @endif

                                </tr>
                            @endforeach

                            <tr>
                                @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
                                    <td colspan="{{ 5 - ($without_price == 1 ? 1 : 0) }}" class="text-right">Total</td>
                                    <td class="text-right">
                                        {{ systemDoubleValue($grn->relGoodsReceivedItems->sum('challan_qty'), 2) }}
                                    </td>
                                    <td class="text-center">
                                        {{ systemDoubleValue($grn->relGoodsReceivedItems->sum('qty'), 2) }}</td>
                                    @if ($without_price == 0)
                                        <td class="text-right">
                                            {{ systemMoneyFormat($grn->relGoodsReceivedItems->sum('sub_total')) }}</td>
                                    @endif
                                @else
                                    @if (!auth()->user()->hasRole('Gate Permission'))
                                        <td colspan="{{ 5 - ($without_price == 1 ? 1 : 0) }}" class="text-right">Total
                                        </td>
                                        <td class="text-center">
                                            {{ systemDoubleValue($grn->relGoodsReceivedItems->sum('challan_qty'), 2) }}
                                        </td>
                                        <td class="text-center">
                                            {{ systemDoubleValue($grn->relGoodsReceivedItems->sum('qty'), 2) }}</td>
                                        @if ($without_price == 0)
                                            <td class="text-right">
                                                {{ systemMoneyFormat($grn->relGoodsReceivedItems->sum('sub_total')) }}
                                            </td>
                                        @endif
                                    @else
                                        <td class="text-center">
                                            {{ systemDoubleValue($grn->relGoodsReceivedItems->sum('challan_qty'), 2) }}
                                        </td>
                                    @endif
                                @endif
                            </tr>
                            @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
                                @if ($without_price == 0)
                                    <tr>
                                        <td colspan="7" class="text-right">(+) Vat</td>
                                        <td class="text-right">{{ systemMoneyFormat($grn->vat) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="7" class="text-right"><strong>Total Amount</strong></td>
                                        <td class="text-right">
                                            <strong>{{ systemMoneyFormat($grn->gross_price) }}</strong>
                                        </td>
                                    </tr>
                                @endif
                            @else
                                @if (!auth()->user()->hasRole('Gate Permission'))
                                    @if ($without_price == 0)
                                        <tr>
                                            <td colspan="7" class="text-right">(+) Vat</td>
                                            <td class="text-right">{{ systemMoneyFormat($grn->vat) }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="7" class="text-right"><strong>Total Amount</strong></td>
                                            <td class="text-right">
                                                <strong>{{ systemMoneyFormat($grn->gross_price) }}</strong>
                                            </td>
                                        </tr>
                                    @endif
                                @endif
                            @endif

                        </tbody>
                    </table>

                </div>
                <div class="form-group">
                    <label for="remarks"><strong>Notes</strong>:</label>
                    <span>{!! $grn->note ? $grn->note : '' !!}</span>
                </div>

            </div>
        </div>

    </div>
@endif
