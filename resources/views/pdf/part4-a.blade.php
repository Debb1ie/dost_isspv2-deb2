{{-- Page Number --}}
@php
    $pageCount = $pageCount ?? 1; // Initialize if not set
    $pages = $pages ?? 1; // Initialize pages if not set
    $selectedAgency = '';
@endphp
<!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->

@if ($is_generate_all == false)
    {{-- Header --}}
    <div class="header">
        <div class="logo">
            @include('pdf.logo')
        </div>
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
        <!-- <hr> -->
    </div>
@else
    <div class="header-container-cover t-c">
        @include('pdf.cover-logo')
    </div>
@endif

{{-- Body --}}
<div class="container">
    {{-- Subtitle --}}
    <div class="subtitle-container">
        <h4>PART IV. RESOURCE REQUIREMENTS</h4>
    </div>

    {{-- Content --}}
    <div class="message-body">
        <ol class="A">
            <li>
                <b>DEPLOYMENT OF ICT EQUIPMENT AND SERVICE</b>
            </li>
        </ol>

        <table class="table-plain" style="margin-bottom: 10px;">
            {{-- First Row --}}
            <tr>
                <th style="width: 40%">ITEM</th>
                @if ($selectedAgency == null)
                    <th style="width: 25%">NAME OF OFFICE<br>ORGANIZATIONAL UNIT</th>
                @endif
                <th colspan="{{ $header['years'] + 1 }}">PROPOSED NUMBER OF UNITS</th>
            </tr>

            {{-- Second Row --}}
            {{-- First Datas to be Display in tables --}}
            <tr>
                <th style="text-align: left;">1. OFFICE PRODUCTIVITY</th>
                @if ($selectedAgency == null)
                    <th></th>
                @endif
                @php
                    $yearCount = $header['yearStart'];
                @endphp
                @for ($year = 0; $year < $header['years'] + 1; $year++)
                    <th style="width: 10%">{{ $yearCount++ }}</th>
                @endfor
            </tr>

            {{-- A. Capital Outlay --}}
            <tr>
                <th style="text-align: left;">A. CAPITAL OUTLAY</th>
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @for ($year = 0; $year < $header['years'] + 1; $year++)
                    <td></td>
                @endfor
            </tr>

            @php
                $groupedOfficeProductivity = [];
                foreach ($part4a['resourceRequirements']['officeProductivity'] as $requirement) {
                    $groupedOfficeProductivity[$requirement->res_id]['name'] = $requirement->res_name;
                    $groupedOfficeProductivity[$requirement->res_id]['ofc_id'] = $requirement->res_ofc_id;
                    $groupedOfficeProductivity[$requirement->res_id]['office'] = $requirement->ofc_name;
                    $groupedOfficeProductivity[$requirement->res_id]['quantities'][$requirement->dst_year] =
                        $requirement->total_qty;
                    $groupedOfficeProductivity[$requirement->res_id]['aclass'] = $requirement->res_aclass;
                    $groupedOfficeProductivity[$requirement->res_id]['category_name'] = $requirement->cat_name;
                    $groupedOfficeProductivity[$requirement->res_id]['item_name'] = $requirement->itm_name;
                    $groupedOfficeProductivity[$requirement->res_id]['category'] = $requirement->res_category;
                }

                // Group by category first
                $categorizedItems = [];
                foreach ($groupedOfficeProductivity as $requirement) {
                    if ($requirement['category'] == 1 && $requirement['aclass'] == 1) {
                        $categoryName = $requirement['category_name'];
                        if (!isset($categorizedItems[$categoryName])) {
                            $categorizedItems[$categoryName] = [];
                        }
                        if (!isset($categorizedItems[$categoryName][$requirement['item_name']])) {
                            $categorizedItems[$categoryName][$requirement['item_name']] = [];
                        }
                        $categorizedItems[$categoryName][$requirement['item_name']][] = [
                            'office' => $requirement['office'],
                            'quantities' => $requirement['quantities'],
                        ];
                    }
                }
            @endphp

            {{-- Loop through categories --}}
            @foreach ($categorizedItems as $categoryName => $items)
                <tr style="background-color:yellow">
                    <td style="text-align: left"><b>{{ $categoryName }}</b></td>
                    @if ($selectedAgency == null)
                        <td></td>
                    @endif
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>

                {{-- Loop through items in each category --}}
                @foreach ($items as $itemName => $offices)
                    <tr>
                        <td style="padding-left: 60px;" rowspan="{{ count($offices) + 1 }}">{{ $itemName }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $offices[0]['office'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                {{ $offices[0]['quantities'][$year] ?? '0' }}
                            </td>
                        @endforeach
                    </tr>
                    @foreach ($offices as $index => $officeData)
                        @if ($index > 0)
                            <tr>
                                @if ($selectedAgency == null)
                                    <td>{{ $officeData['office'] }}</td>
                                @endif
                                @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                    <td style="text-align: center;">
                                        {{ $officeData['quantities'][$year] ?? '0' }}
                                    </td>
                                @endforeach
                            </tr>
                        @endif
                    @endforeach
                    <tr style="background-color: #D3D3D3">
                        @if ($selectedAgency == null)
                            <td><strong>SUB TOTAL</strong></td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                <strong>
                                    {{ array_sum(
                                        array_map(function ($office) use ($year) {
                                            return $office['quantities'][$year] ?? 0;
                                        }, $offices),
                                    ) }}
                                </strong>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach

            {{-- B. MOOE --}}
            <tr>
                <th style="text-align: left; background-color:#89c0de"
                    colspan="{{ $selectedAgency == null ? $header['years'] + 3 : $header['years'] + 2 }}">B.
                    MAINTENANCE AND OTHER OPERATING EXPENSES</th>
            </tr>

            @foreach ($groupedOfficeProductivity as $requirement)
                @if ($requirement['category'] == 1 && $requirement['aclass'] == 2)
                    {{-- MOOE --}}
                    <tr style="background-color:#89c0de">
                        <td style="text-align: left;"><b>{{ $requirement['category_name'] }}</b></td>
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>
                    <tr>
                        <td style="padding-left: 60px;">{{ $requirement['item_name'] }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $requirement['office'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                {{ $requirement['quantities'][$year] ?? '' }}
                            </td>
                        @endforeach
                    </tr>
                @endif
            @endforeach
            {{-- End of First Datas to be Display in tables --}}

            {{-- Internal ICT Projects --}}
            @php
                $numbering = 2; // Start numbering for the next categories after Office Productivity
                $hasInternalICTProjects = count($part4a['equipmentServices']['internalICTProjects']) > 0;
                $hasCrossAgencyProjects = count($part4a['equipmentServices']['crossAgencyICTProjects']) > 0;
            @endphp

            {{-- Continuing Costs --}}
            <tr>
                <th style="text-align: left;">{{ $numbering }}. Continuing Costsss</th>
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                    <td></td>
                @endforeach
            </tr>

            @php
                $groupedContinuingCosts = [];
                foreach ($part4a['resourceRequirements']['continuingCosts'] as $cost) {
                    $groupedContinuingCosts[$cost->res_id]['name'] = $cost->res_name;
                    $groupedContinuingCosts[$cost->res_id]['ofc_id'] = $cost->res_ofc_id;
                    $groupedContinuingCosts[$cost->res_id]['office'] = $cost->ofc_name;
                    $groupedContinuingCosts[$cost->res_id]['quantities'][$cost->dst_year] = $cost->total_qty;
                    $groupedContinuingCosts[$cost->res_id]['aclass'] = $cost->res_aclass;
                    $groupedContinuingCosts[$cost->res_id]['category_name'] = $cost->cat_name;
                    $groupedContinuingCosts[$cost->res_id]['item_name'] = $cost->itm_name;
                    $groupedContinuingCosts[$cost->res_id]['is1'] = $cost->res_ict_ongoing;
                }
            @endphp

            {{-- A. Capital Outlay --}}
            @php
                $currentCategory = null;
                $categoryQuantities = [];
            @endphp

            @php
                $currentIs1 = null;
            @endphp

            @foreach (array_reverse($groupedContinuingCosts) as $cost)
                @if ($cost['aclass'])
                    @if ($currentIs1 != $cost['is1'])
                        <tr>
                            <td>{{ $cost['is1'] }}</td>
                            @if ($selectedAgency == null)
                                <td></td>
                            @endif
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td></td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="padding-left: 21px;">A. Capital Outlay</td>
                            @if ($selectedAgency == null)
                                <td></td>
                            @endif
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td></td>
                            @endforeach
                        </tr>
                        @php
                            $currentIs1 = $cost['is1'];
                            $currentCategory = null;
                        @endphp
                    @endif

                    @if ($currentCategory != $cost['category_name'])
                        @if ($currentCategory !== null)
                            <tr style="background-color: #D3D3D3">
                                <td style="padding-left: 40px;"><strong>SUB TOTAL</strong></td>
                                @if ($selectedAgency == null)
                                    <td></td>
                                @endif
                                @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                    <td style="text-align: center;">
                                        <strong>{{ $categoryQuantities[$currentCategory][$year] ?? 0 }}</strong></td>
                                @endforeach
                            </tr>
                        @endif

                        <tr style="background-color: yellow;">
                            <td style="padding-left: 40px;"><b>{{ $cost['category_name'] }}</b></td>
                            @if ($selectedAgency == null)
                                <td></td>
                            @endif
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td></td>
                            @endforeach
                        </tr>
                        @php
                            $currentCategory = $cost['category_name'];
                            $categoryQuantities[$currentCategory] = [];
                        @endphp
                    @endif

                    <tr>
                        <td style="padding-left: 60px;">• {{ $cost['item_name'] }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $cost['office'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            @php
                                $quantity = $cost['quantities'][$year] ?? 0;
                                $categoryQuantities[$currentCategory][$year] =
                                    ($categoryQuantities[$currentCategory][$year] ?? 0) + $quantity;
                            @endphp
                            <td style="text-align: center;">{{ $quantity }}</td>
                        @endforeach
                    </tr>

                    @if ($currentCategory !== null)
                        <tr style="background-color: #D3D3D3">
                            <td style="padding-left: 40px;"><strong>SUB TOTAL</strong></td>
                            @if ($selectedAgency == null)
                                <td></td>
                            @endif
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td style="text-align: center;">
                                    <strong>{{ $categoryQuantities[$currentCategory][$year] ?? 0 }}</strong></td>
                            @endforeach
                        </tr>
                    @endif
                @endif
            @endforeach

            {{-- B. MOOE --}}
            <tr>
                <td style="padding-left: 21px;">B. MOOE</td>
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                    <td></td>
                @endforeach
            </tr>

            @foreach ($groupedContinuingCosts as $cost)
                @if ($cost['aclass'] == 2)
                    {{-- MOOE --}}
                    <tr style="background-color:#89c0de">
                        <td style="padding-left: 40px;"><b>{{ $cost['category_name'] }}</b></td>
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td style="padding-left: 60px;">• {{ $cost['item_name'] }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $cost['office'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                {{ $cost['quantities'][$year] ?? '' }}
                            </td>
                        @endforeach
                    </tr>
                @endif
            @endforeach
        </table>
    </div>
</div>
