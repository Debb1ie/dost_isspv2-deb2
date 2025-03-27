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

            @php
                // Group MOOE items by category
                $mooeCategorized = [];
                foreach ($groupedOfficeProductivity as $requirement) {
                    if ($requirement['category'] == 1 && $requirement['aclass'] == 2) {
                        $categoryName = $requirement['category_name'];
                        if (!isset($mooeCategorized[$categoryName])) {
                            $mooeCategorized[$categoryName] = [];
                        }
                        if (!isset($mooeCategorized[$categoryName][$requirement['item_name']])) {
                            $mooeCategorized[$categoryName][$requirement['item_name']] = [];
                        }
                        $mooeCategorized[$categoryName][$requirement['item_name']][] = [
                            'office' => $requirement['office'],
                            'quantities' => $requirement['quantities'],
                        ];
                    }
                }
            @endphp

            @foreach ($mooeCategorized as $categoryName => $items)
                <tr style="background-color:#89c0de">
                    <td style="text-align: left;"><b>{{ $categoryName }}</b></td>
                    @if ($selectedAgency == null)
                        <td></td>
                    @endif
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>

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
            {{-- End of First Datas to be Display in tables --}}

            {{-- Internal ICT Projects --}}
            {{-- @php
                $numbering = 2; // Start numbering for the next categories after Office Productivity
                $hasInternalICTProjects = count($part4a['equipmentServices']['internalICTProjects']) > 0;
                $hasCrossAgencyProjects = count($part4a['equipmentServices']['crossAgencyICTProjects']) > 0;
            @endphp --}}

            {{-- Continuing Costs --}}
            <tr>
                <th style="text-align: left;">2. CONTINUING COSTS</th>
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                    <td></td>
                @endforeach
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
                $groupedContinuingCosts = [];
                foreach ($part4a['resourceRequirements']['continuingCosts'] as $cost) {
                    $groupedContinuingCosts[$cost->res_id]['name'] = $cost->res_name;
                    $groupedContinuingCosts[$cost->res_id]['ofc_id'] = $cost->res_ofc_id;
                    $groupedContinuingCosts[$cost->res_id]['office'] = $cost->ofc_name;
                    $groupedContinuingCosts[$cost->res_id]['quantities'][$cost->dst_year] = $cost->total_qty;
                    $groupedContinuingCosts[$cost->res_id]['aclass'] = $cost->res_aclass;
                    $groupedContinuingCosts[$cost->res_id]['category_name'] = $cost->cat_name;
                    $groupedContinuingCosts[$cost->res_id]['item_name'] = $cost->itm_name;
                    $groupedContinuingCosts[$cost->res_id]['category'] = $cost->res_category;
                }

                // Group by category first
                $categorizedContinuingCosts = [];
                foreach ($groupedContinuingCosts as $cost) {
                    if (!isset($categorizedContinuingCosts[$cost['category_name']])) {
                        $categorizedContinuingCosts[$cost['category_name']] = [];
                    }
                    if (!isset($categorizedContinuingCosts[$cost['category_name']][$cost['item_name']])) {
                        $categorizedContinuingCosts[$cost['category_name']][$cost['item_name']] = [];
                    }
                    $categorizedContinuingCosts[$cost['category_name']][$cost['item_name']][] = [
                        'office' => $cost['office'],
                        'quantities' => $cost['quantities'],
                    ];
                }
            @endphp

            {{-- Loop through categories --}}
            @foreach ($categorizedContinuingCosts as $categoryName => $items)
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

            @php
                // Group MOOE items by category
                $mooeContinuingCosts = [];
                foreach ($groupedContinuingCosts as $cost) {
                    if ($cost['aclass'] == 2) {
                        $categoryName = $cost['category_name'];
                        if (!isset($mooeContinuingCosts[$categoryName])) {
                            $mooeContinuingCosts[$categoryName] = [];
                        }
                        if (!isset($mooeContinuingCosts[$categoryName][$cost['item_name']])) {
                            $mooeContinuingCosts[$categoryName][$cost['item_name']] = [];
                        }
                        $mooeContinuingCosts[$categoryName][$cost['item_name']][] = [
                            'office' => $cost['office'],
                            'quantities' => $cost['quantities'],
                        ];
                    }
                }
            @endphp

            @foreach ($mooeContinuingCosts as $categoryName => $items)
                <tr style="background-color:#89c0de">
                    <td style="text-align: left;"><b>{{ $categoryName }}</b></td>
                    @if ($selectedAgency == null)
                        <td></td>
                    @endif
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>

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
        </table>

        {{-- Internal ICT Projects --}}
        @php
            $internalICTProjects = json_decode(json_encode($part4a['equipmentServices']['internalICTProjects']), true);
        @endphp

        @if (!empty($internalICTProjects))
            @php
                $pageCount = 1;
            @endphp

            @foreach ($internalICTProjects as $project)
                <div style="page-break-before: always;"></div>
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

                <div style="margin-top: 50px;">
                    <table class="table-plain">
                        <tr style="background-color: yellow">
                            <th style="width: 40%; text-align: left;"
                                colspan="{{ $selectedAgency == null ? $header['years'] + 3 : $header['years'] + 2 }}">
                                INTERNAL ICT PROJECTS {{$pageCount}}: {{ $project['prj_name'] }}
                            </th>
                        </tr>
                        {{-- Capital Outlay --}}
                        <tr style="background-color: #fce5cc">
                            <th style="width: 40%; text-align: left;"
                                colspan="{{ $selectedAgency == null ? $header['years'] + 3 : $header['years'] + 2 }}">
                                CAPITAL OUTLAY
                            </th>
                        </tr>
                        @if (isset($project['items']) && is_array($project['items']))
                            {{-- Display Capital Outlay items --}}
                            @foreach ($project['items'] as $item)
                                @if (isset($item['aclass']) && $item['aclass'] == 1)
                                    <tr>
                                        <td>{{ $item['itm_name'] }}</td>
                                        @if ($selectedAgency == null)
                                            @if (!isset($lastOffice) || $lastOffice != $item['ofc_name'])
                                                <?php $sameOfficeCount = count(array_filter($project['items'], function($i) use ($item) { 
                                                    return $i['ofc_name'] == $item['ofc_name'] && $i['aclass'] == 1; 
                                                })); ?>
                                                <td rowspan="{{ $sameOfficeCount }}" style="text-align: center;">{{ $item['ofc_name'] }}</td>
                                                <?php $lastOffice = $item['ofc_name']; ?>
                                            @endif
                                        @endif
                                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                            <td style="text-align: center;">
                                                {{ $item['quantities'][$year] ?? '0' }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endif
                            @endforeach

                            {{-- Add MOOE header after all Capital Outlay items --}}
                            <tr style="background-color: #89c0de">
                                <th style="width: 40%; text-align: left;"
                                    colspan="{{ $selectedAgency == null ? $header['years'] + 3 : $header['years'] + 2 }}">
                                    MAINTENANCE AND OTHER OPERATING EXPENSES
                                </th>
                            </tr>

                            {{-- Display MOOE items --}}
                            @php $lastOffice = null; @endphp
                            @foreach ($project['items'] as $item)
                                @if ($item['aclass'] == 2)
                                    <tr>
                                        <td>{{ $item['itm_name'] }}</td>
                                        @if ($selectedAgency == null)
                                            @if (!isset($lastOffice) || $lastOffice != $item['ofc_name'])
                                                <?php $sameOfficeCount = count(array_filter($project['items'], function($i) use ($item) { 
                                                    return $i['ofc_name'] == $item['ofc_name'] && $i['aclass'] == 2; 
                                                })); ?>
                                                <td rowspan="{{ $sameOfficeCount }}" style="text-align: center;">{{ $item['ofc_name'] }}</td>
                                                <?php $lastOffice = $item['ofc_name']; ?>
                                            @endif
                                        @endif
                                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                            <td style="text-align: center;">
                                                {{ $item['quantities'][$year] ?? '0' }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endif
                            @endforeach
                        @else
                            <tr>
                                <td colspan="{{ $header['years'] + 3 }}">No items available for this project</td>
                            </tr>
                        @endif
                    </table>
                </div>
                @php
                    $pageCount++;
                @endphp
            @endforeach
        @endif
    </div>
</div>
