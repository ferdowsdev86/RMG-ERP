
<table border="1">
    @foreach ($data as $unit => $_data)
    <thead>
        <!-- <tr>
            <th colspan="10" rowspan="2">{{ $unit }}</th>
            <th colspan="31" rowspan="2">&nbsp;</th>
        </tr> -->
        <tr>
            <th colspan="6" style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Order Details</th>
            <th colspan="4" style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Order Details</th>
            <th colspan="2" style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">SMV</th>
            <th colspan="7" style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Plan</th>
            <th colspan="4" style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Total Worker Present</th>
            <th colspan="12" style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Productivity & Efficiency</th>
            <th colspan="5" style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Budgeted Profit/ Loss</th>
        </tr>
        <tr>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Unit</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Production Date</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Floor</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Line</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Order No./ Style</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">MBM Order No.</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">PO No.</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Color</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Buyer</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Product Category</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">FOB</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Costing SMV</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Sewing SMV</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Plan MP</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Plan Target</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Plan WH</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Plan Man Hour</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Plan SAH</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Plan Target Effi %</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Precost CM ($)</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">MO</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">HP</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">IM</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Total Manpower</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Plan Vs Present MP</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Day Working Hour</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Input Qty (Pcs)</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Total Output Qty (Pcs)</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">WIP</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Sewing Start Date</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Running Days</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Man Hours Per(PO)</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Total Day Man Hour</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Day SAH</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Efficiency %</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Line Efficiency %</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">CPM ($)</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Line Cost as Per CPM</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Line Earn as Per CM</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Profit/ Loss</th>
            <th style="text-align: center; font-weight: 700; background-color: #4b476d; color: #ffffff;">Remarks</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($_data as $key => $dateWise)
            @if($dateWise->details->count() > 0)
                @foreach ($dateWise->details as $item)
                <tr>
                    @if ($item->type == 1)
                    <td>{{ $unit }}</td>
                    <td>{{ $dateWise->report_date }}</td>
                    @else
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC;' : '' }}">&nbsp;</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC;' : '' }}">&nbsp;</td>
                    @endif
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->floor_name }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->line_name }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->style_no }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->order_code }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->po_no }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->color_name }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->buyer }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->product_category }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->fob }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->costing_smv }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->sewing_smv }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->plan_manpower }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->plan_target }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->plan_working_hour }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->plan_man_hour }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->plan_sah }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->plan_target_efficiency }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->precost_cm }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->manpower }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->helper }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->iron_man }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->total_manpower }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->plan_vs_present_manpower }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->day_working_hour }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->input_qty }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->output_qty }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->wip }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->sewing_start_date }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->running_days }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->man_hours_per_po }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->total_day_man_hrs }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->day_sah }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->efficiency }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->line_efficiency }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->cpm }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->line_cost_as_per_cm }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->line_earn_as_per_cm }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->profit_vs_loss }}</td>
                    <td style="{{ $item->type == 2 ? 'background-color: #FFF8DC; font-weight: 700;' : '' }}">{{ $item->remarks }}</td>
                </tr>
                @endforeach
            @endif
        @endforeach
    </tbody>
    @endforeach
</table>