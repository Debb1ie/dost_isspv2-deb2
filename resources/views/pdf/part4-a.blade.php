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
                            'quantities' => $requirement['quantities']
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
                                    {{ array_sum(array_map(function($office) use ($year) {
                                        return $office['quantities'][$year] ?? 0;
                                    }, $offices)) }}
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
                            'quantities' => $cost['quantities']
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
                                    {{ array_sum(array_map(function($office) use ($year) {
                                        return $office['quantities'][$year] ?? 0;
                                    }, $offices)) }}
                                </strong>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach
        </table>

        {{-- End of Continuing Costs --}}
        {{-- ICT Projects --}}
        {{-- @php
            $groupedICTProjects = [];
            if (isset($part4a['resourceRequirements']['ictProjects']) && is_array($part4a['resourceRequirements']['ictProjects'])) {
                foreach ($part4a['resourceRequirements']['ictProjects'] as $project) {
                    $groupedICTProjects[$project->res_id]['name'] = $project->res_name;
                    $groupedICTProjects[$project->res_id]['ofc_id'] = $project->res_ofc_id;
                    $groupedICTProjects[$project->res_id]['office'] = $project->ofc_name;
                    $groupedICTProjects[$project->res_id]['quantities'][$project->dst_year] = $project->total_qty;
                    $groupedICTProjects[$project->res_id]['aclass'] = $project->res_aclass;
                    $groupedICTProjects[$project->res_id]['category_name'] = $project->cat_name;
                    $groupedICTProjects[$project->res_id]['item_name'] = $project->itm_name;
                    $groupedICTProjects[$project->res_id]['category'] = $project->res_category;
                    $groupedICTProjects[$project->res_id]['rank'] = $project->rnk_name; // Add rank name
                }
            }
        @endphp

        @if (!empty($groupedICTProjects))
            <table>
                <tr>
                    <th style="width: 40%; text-align: left;" colspan="{{ $selectedAgency == null ? $header['years'] + 3 : $header['years'] + 2 }}">
                        ICT PROJECT {{ $project->rnk_name ?? '' }}: {{ $project->prj_name ?? '' }}
                    </th>
                </tr>
            </table>
        @endif --}}

        {{-- Internal ICT Projects --}}
        @php
            $groupedInternalICTProjects = [];
            if (isset($part4a['equipmentServices']['internalICTProjects']) && is_array($part4a['equipmentServices']['internalICTProjects'])) {
                foreach ($part4a['equipmentServices']['internalICTProjects'] as $project) {
                    $groupedInternalICTProjects[$project->res_id]['name'] = $project->res_name;
                    $groupedInternalICTProjects[$project->res_id]['ofc_id'] = $project->res_ofc_id;
                    $groupedInternalICTProjects[$project->res_id]['office'] = $project->ofc_name;
                    $groupedInternalICTProjects[$project->res_id]['quantities'][$project->dst_year] = $project->total_qty;
                    $groupedInternalICTProjects[$project->res_id]['aclass'] = $project->res_aclass;
                    $groupedInternalICTProjects[$project->res_id]['category_name'] = $project->cat_name;
                    $groupedInternalICTProjects[$project->res_id]['item_name'] = $project->itm_name;
                    $groupedInternalICTProjects[$project->res_id]['category'] = $project->res_category;
                    $groupedInternalICTProjects[$project->res_id]['rank'] = $project->rnk_name; // Add rank name
                }
            }
        @endphp

        @if (!empty($groupedInternalICTProjects))
            <table>
                <tr>
                    <th style="width: 40%; text-align: left;" colspan="{{ $selectedAgency == null ? $header['years'] + 3 : $header['years'] + 2 }}">
                        INTERNAL ICT PROJECTS
                    </th>
                </tr>
                @foreach ($groupedInternalICTProjects as $project)
                    <tr>
                        <td style="padding-left: 20px;">{{ $project['item_name'] }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $project['office'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                {{ $project['quantities'][$year] ?? '0' }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </table>
        @endif

        @php
            $internalICTProjects = json_decode(json_encode($part4a['equipmentServices']['internalICTProjects']), true);
        @endphp

        @if (!empty($internalICTProjects))
            <table>
                <tr>
                    <th style="width: 40%; text-align: left;" colspan="{{ $selectedAgency == null ? $header['years'] + 3 : $header['years'] + 2 }}">
                        INTERNAL ICT PROJECTS
                    </th>
                </tr>
                @foreach ($internalICTProjects as $project)
                    <tr>
                        <td style="padding-left: 20px;">{{ $project['prj_name'] }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $project['ofc_name'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                {{ $project['quantities'][$year] ?? '0' }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </table>
        @endif
    </div>
</div>
