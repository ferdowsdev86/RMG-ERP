<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                </tr>
                <tr class="text-center">
                    <td colspan="17" style="text-align: center; font-weight: bold;"><h3>{{ $attrs['title'] ?? '' }}</h3></td>
                </tr>

            </thead>
            <thead>
                <tr class="text-center">

                    <th style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">SL.NO</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Unit</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Employee ID</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Name</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Contact No</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Grade</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Process Grade</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Designation</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Section</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Sub Section</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">DOJ</th>

                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Avg. Efficiency</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Total Earn Point</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">No. Of Machine</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">No. Of Operation</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Line No.</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Last Update Date
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php $serial = 0; ?>
                @foreach ($data['data'] as $key => $row)

                <?php $serial += 1; ?>
                    <tr data-key="{{ $key }}">
                        <td style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $serial }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->hr_unit_short_name ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->employee_id ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->name ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->contract_no ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->grade_name ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->pg_name ?? 0 }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->hr_designation_name ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->section ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->sub_section ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">
                            {{ $row->doj ?? '' }}
                        </td>

                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->averageEfficiency ?? 0 }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->total_earn_point ?? 0 }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->noom ?? 0 }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->noop ?? 0 }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->line_no ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $row->employee_id && empty($row->temp_id) && $row->attendance == 'A' ? '#f8d7da' : '#fde9d9'}};">{{ $row->last_update_date ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
