{{-- Page Number --}}
@php
    $pageCount = $pageCount ?? 1; // Initialize if not set
    $pages = $pages ?? 1; // Initialize pages if not set
    $selectedAgency = '';

    // Initialize header array with default values if not set
    $header = $header ?? [];
    $header['cy'] = $header['cy'] ?? '';
    $header['years'] = $header['years'] ?? 1;
    $header['yearStart'] = $header['yearStart'] ?? date('Y');

    // Calculate how many 3-year tables we need
    $totalYears = $header['years'] + 1;
    $tableCount = ceil($totalYears / 3);
@endphp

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
    </div>
@else
    <div class="header-container-cover t-c">
        @include('pdf.cover-logo')
    </div>
@endif

<htmlpageheader name="pdfHeader">
    <div class="header">
        <div class="logo">
            @include('pdf.logo')
        </div>
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3>{{ $header['cy'] }}</h3>
        </div>
    </div>
</htmlpageheader>

{{-- Body --}}
<div class="container">
    {{-- Subtitle --}}
    <div class="subtitle-container">
        <h4>PART IV. RESOURCES REQUIREMENTS</h4>
    </div>

    {{-- Content --}}
    <div class="message-body">
        <ol class="A">
            <li>
                <b>DEPLOYMENT OF ICT EQUIPMENT AND SERVICES</b>
            </li>
        </ol>

        @for ($tableIndex = 0; $tableIndex < $tableCount; $tableIndex++)
            @php
                $startYear = $header['yearStart'] + $tableIndex * 3;
                $endYear = min($startYear + 2, $header['yearStart'] + $header['years']);
                $yearsInThisTable = $endYear - $startYear + 1;
            @endphp

            <table class="table-plain">
                {{-- First Row --}}
                <tr>
                    <th style="width: 40%; text-align: center;">ITEM</th>
                    @if ($selectedAgency == null)
                        <th style="width: 25%; text-align: center;">NAME OF OFFICE<br>ORGANIZATIONAL UNIT</th>
                    @endif
                    <th colspan="{{ $yearsInThisTable }}" style="text-align: center;">PROPOSED NUMBER OF UNITS</th>
                </tr>

                {{-- Second Row --}}
                <tr>
                    <th style="text-align: left;">1. OFFICE PRODUCTIVITY</th>
                    @if ($selectedAgency == null)
                        <th></th>
                    @endif
                    @for ($year = $startYear; $year <= $endYear; $year++)
                        <th style="width: 10%; text-align: center;">{{ $year }}</th>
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

                    // Check if there are any Capital Outlay items
                    $hasCapitalOutlay = false;
                    foreach ($groupedOfficeProductivity as $requirement) {
                        if ($requirement['category'] == 1 && $requirement['aclass'] == 1) {
                            $hasCapitalOutlay = true;
                            break;
                        }
                    }

                    // Check if there are any MOOE items
                    $hasMOOE = false;
                    foreach ($groupedOfficeProductivity as $requirement) {
                        if ($requirement['category'] == 1 && $requirement['aclass'] == 2) {
                            $hasMOOE = true;
                            break;
                        }
                    }
                @endphp

                @if($hasCapitalOutlay)
                    {{-- A. Capital Outlay --}}
                    <tr>
                        <th style="text-align: left;">A. CAPITAL OUTLAY</th>
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = $startYear; $year <= $endYear; $year++)
                            <td></td>
                        @endfor
                    </tr>

                    @php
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
                            @for ($year = $startYear; $year <= $endYear; $year++)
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
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                    <td style="text-align: center;">
                                        {{ $offices[0]['quantities'][$year] ?? '0' }}
                                    </td>
                                @endfor
                            </tr>
                            @foreach ($offices as $index => $officeData)
                                @if ($index > 0)
                                    <tr>
                                        @if ($selectedAgency == null)
                                            <td>{{ $officeData['office'] }}</td>
                                        @endif
                                        @for ($year = $startYear; $year <= $endYear; $year++)
                                            <td style="text-align: center;">
                                                {{ $officeData['quantities'][$year] ?? '0' }}
                                            </td>
                                        @endfor
                                    </tr>
                                @endif
                            @endforeach
                            <tr style="background-color: #D3D3D3">
                                @if ($selectedAgency == null)
                                    <td><strong>SUB TOTAL</strong></td>
                                @endif
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                    <td style="text-align: center;">
                                        <strong>
                                            {{ array_sum(
                                                array_map(function ($office) use ($year) {
                                                    return $office['quantities'][$year] ?? 0;
                                                }, $offices),
                                            ) }}
                                        </strong>
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    @endforeach
                @endif

                @if($hasMOOE)
                    {{-- B. MOOE --}}
                    <tr>
                        <th style="text-align: left; background-color:#89c0de"
                            colspan="{{ $selectedAgency == null ? $yearsInThisTable + 2 : $yearsInThisTable + 1 }}">B.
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
                            @for ($year = $startYear; $year <= $endYear; $year++)
                                <td></td>
                            @endfor
                        </tr>

                        @foreach ($items as $itemName => $offices)
                            <tr>
                                <td style="padding-left: 60px;" rowspan="{{ count($offices) + 1 }}">{{ $itemName }}
                                </td>
                                @if ($selectedAgency == null)
                                    <td>{{ $offices[0]['office'] }}</td>
                                @endif
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                    <td style="text-align: center;">
                                        {{ $offices[0]['quantities'][$year] ?? '0' }}
                                    </td>
                                @endfor
                            </tr>
                            @foreach ($offices as $index => $officeData)
                                @if ($index > 0)
                                    <tr>
                                        @if ($selectedAgency == null)
                                            <td>{{ $officeData['office'] }}</td>
                                        @endif
                                        @for ($year = $startYear; $year <= $endYear; $year++)
                                            <td style="text-align: center;">
                                                {{ $officeData['quantities'][$year] ?? '0' }}
                                            </td>
                                        @endfor
                                    </tr>
                                @endif
                            @endforeach
                            <tr style="background-color: #D3D3D3">
                                @if ($selectedAgency == null)
                                    <td><strong>SUB TOTAL</strong></td>
                                @endif
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                    <td style="text-align: center;">
                                        <strong>
                                            {{ array_sum(
                                                array_map(function ($office) use ($year) {
                                                    return $office['quantities'][$year] ?? 0;
                                                }, $offices),
                                            ) }}
                                        </strong>
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    @endforeach
                @endif

                {{-- Continuing Costs --}}
                @php
                    // Process continuing costs data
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

                    // Check if there are any Capital Outlay items
                    $hasCapitalOutlay = false;
                    foreach ($groupedContinuingCosts as $cost) {
                        if ($cost['aclass'] == 1) {
                            $hasCapitalOutlay = true;
                            break;
                        }
                    }

                    // Check if there are any MOOE items
                    $hasMOOE = false;
                    foreach ($groupedContinuingCosts as $cost) {
                        if ($cost['aclass'] == 2) {
                            $hasMOOE = true;
                            break;
                        }
                    }

                    // Only show continuing costs section if there are any items
                    if ($hasCapitalOutlay || $hasMOOE) {
                @endphp

                <tr>
                    <th style="text-align: left;">2. CONTINUING COSTS</th>
                    @if ($selectedAgency == null)
                        <td></td>
                    @endif
                    @for ($year = $startYear; $year <= $endYear; $year++)
                        <td></td>
                    @endfor
                </tr>

                @if($hasCapitalOutlay)
                    {{-- A. Capital Outlay --}}
                    <tr>
                        <th style="text-align: left;">A. CAPITAL OUTLAY</th>
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = $startYear; $year <= $endYear; $year++)
                            <td></td>
                        @endfor
                    </tr>

                    @php
                        // Group by category first
                        $categorizedContinuingCosts = [];
                        foreach ($groupedContinuingCosts as $cost) {
                            if ($cost['aclass'] == 1) {  // Only Capital Outlay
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
                        }
                    @endphp

                    {{-- Loop through categories --}}
                    @foreach ($categorizedContinuingCosts as $categoryName => $items)
                        <tr style="background-color:yellow">
                            <td style="text-align: left"><b>{{ $categoryName }}</b></td>
                            @if ($selectedAgency == null)
                                <td></td>
                            @endif
                            @for ($year = $startYear; $year <= $endYear; $year++)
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
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                    <td style="text-align: center;">{{ $offices[0]['quantities'][$year] ?? '0' }}</td>
                                @endfor
                            </tr>
                            @foreach ($offices as $index => $officeData)
                                @if ($index > 0)
                                    <tr>
                                        @if ($selectedAgency == null)
                                            <td>{{ $officeData['office'] }}</td>
                                        @endif
                                        @for ($year = $startYear; $year <= $endYear; $year++)
                                            <td style="text-align: center;">{{ $officeData['quantities'][$year] ?? '0' }}</td>
                                        @endfor
                                    </tr>
                                @endif
                            @endforeach
                            <tr style="background-color: #D3D3D3">
                                @if ($selectedAgency == null)
                                    <td><strong>SUB TOTAL</strong></td>
                                @endif
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                    <td style="text-align: center;">
                                        <strong>
                                            {{ array_sum(array_map(function ($office) use ($year) {
                                                return $office['quantities'][$year] ?? 0;
                                            }, $offices)) }}
                                        </strong>
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    @endforeach
                @endif

                @if($hasMOOE)
                    {{-- B. MOOE --}}
                    <tr>
                        <th style="text-align: left; background-color:#89c0de"
                            colspan="{{ $selectedAgency == null ? $yearsInThisTable + 2 : $yearsInThisTable + 1 }}">
                            B. MAINTENANCE AND OTHER OPERATING EXPENSES
                        </th>
                    </tr>

                    @php
                        // Group MOOE items by category
                        $mooeContinuingCosts = [];
                        foreach ($groupedContinuingCosts as $cost) {
                            if ($cost['aclass'] == 2) {  // Only MOOE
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
                            @for ($year = $startYear; $year <= $endYear; $year++)
                                <td></td>
                            @endfor
                        </tr>

                        @foreach ($items as $itemName => $offices)
                            <tr>
                                <td style="padding-left: 60px;" rowspan="{{ count($offices) + 1 }}">{{ $itemName }}</td>
                                @if ($selectedAgency == null)
                                    <td>{{ $offices[0]['office'] }}</td>
                                @endif
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                    <td style="text-align: center;">{{ $offices[0]['quantities'][$year] ?? '0' }}</td>
                                @endfor
                            </tr>
                            @foreach ($offices as $index => $officeData)
                                @if ($index > 0)
                                    <tr>
                                        @if ($selectedAgency == null)
                                            <td>{{ $officeData['office'] }}</td>
                                        @endif
                                        @for ($year = $startYear; $year <= $endYear; $year++)
                                            <td style="text-align: center;">{{ $officeData['quantities'][$year] ?? '0' }}</td>
                                        @endfor
                                    </tr>
                                @endif
                            @endforeach
                            <tr style="background-color: #D3D3D3">
                                @if ($selectedAgency == null)
                                    <td><strong>SUB TOTAL</strong></td>
                                @endif
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                    <td style="text-align: center;">
                                        <strong>
                                            {{ array_sum(array_map(function ($office) use ($year) {
                                                return $office['quantities'][$year] ?? 0;
                                            }, $offices)) }}
                                        </strong>
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    @endforeach
                @endif

                @php
                    }  // End of if ($hasCapitalOutlay || $hasMOOE)
                @endphp

            </table>

            @if ($tableIndex < $tableCount - 1)
                <div style="page-break-before: always;"></div>
                <ol class="A">
                    <li>
                        <b>DEPLOYMENT OF ICT EQUIPMENT AND SERVICES (Continued)</b>
                    </li>
                </ol>
            @endif
        @endfor

        <div style="page-break-before: always;"></div>

        {{-- Internal ICT Projects --}}
        @for ($tableIndex = 0; $tableIndex < $tableCount; $tableIndex++)
            @php
            $startYear = $header['yearStart'] + $tableIndex * 3;
            $endYear = min($startYear + 2, $header['yearStart'] + $header['years']);
            $yearsInThisTable = $endYear - $startYear + 1;
            @endphp

            @foreach ($part4a['equipmentServices']['internalICTProjects'] as $project)
            @php
                // Check if project has any Capital Outlay or MOOE items
                $hasCapitalOutlay = false;
                $hasMOOE = false;
                foreach ($project['categories'] as $category) {
                foreach ($category['items'] as $item) {
                    if ($item['aclass'] == 1) {
                    $hasCapitalOutlay = true;
                    } elseif ($item['aclass'] == 2) {
                    $hasMOOE = true;
                    }
                }
                }
            @endphp

            @if($hasCapitalOutlay || $hasMOOE)
                <table class="table-plain">
                <tr>
                    <th colspan="{{ $selectedAgency == null ? $yearsInThisTable + 2 : $yearsInThisTable + 1 }}"
                    style="text-align: left; background-color: yellow">ICT
                    PROJECT {{ $loop->iteration }}: {{ $project['prj_name'] }}</th>
                </tr>
                <tr>
                    <th style="text-align: center">ITEM</th>
                    <th style="width: 25%;text-align: center">NAME OF OFFICE ORGANIZATIONAL UNIT</th>
                    @for ($year = $startYear; $year <= $endYear; $year++)
                    <th style="width: 10%; text-align: center;">{{ $year }}</th>
                    @endfor
                </tr>

                @if($hasCapitalOutlay)
                    {{-- Capital Outlay --}}
                    <tr>
                    <th colspan="{{ $selectedAgency == null ? $yearsInThisTable + 2 : $yearsInThisTable + 1 }}"
                        style="text-align: left; background-color: #fce5cc">CAPITAL OUTLAY</th>
                    </tr>

                    @foreach ($project['categories'] as $category)
                    @php
                        // Check if category has any Capital Outlay items
                        $hasCapitalOutlayItems = false;
                        foreach ($category['items'] as $item) {
                        if ($item['aclass'] == 1) {
                            $hasCapitalOutlayItems = true;
                            break;
                        }
                        }
                    @endphp

                    @if ($hasCapitalOutlayItems)
                        <tr>
                        <th style="text-align: left; background-color: yellow"
                            colspan="{{ $selectedAgency == null ? $yearsInThisTable + 2 : $yearsInThisTable + 1 }}">
                            {{ $category['cat_name'] }}
                        </th>
                        </tr>
                        @php
                        // Group items by office
                        $itemsByOffice = [];
                        foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 1) {
                            $officeName = $item['ofc_name'];
                            if (!isset($itemsByOffice[$officeName])) {
                                $itemsByOffice[$officeName] = [];
                            }
                            $itemsByOffice[$officeName][] = $item;
                            }
                        }
                        @endphp

                        @foreach ($itemsByOffice as $officeName => $items)
                        @foreach ($items as $index => $item)
                            <tr>
                            @if ($index === 0)
                                <td style="padding-left: 20px;" rowspan="{{ count($items) + 1 }}">
                                {{ $item['itm_name'] }}</td>
                            @endif
                            @if ($selectedAgency == null)
                                @if ($index === 0)
                                <td rowspan="{{ count($items) }}">{{ $officeName }}</td>
                                @endif
                            @endif
                            @for ($year = $startYear; $year <= $endYear; $year++)
                                <td style="text-align: center;">{{ $item['quantities'][$year] ?? '0' }}</td>
                            @endfor
                            </tr>
                        @endforeach
                        <tr style="background-color: #D3D3D3">
                            @if ($selectedAgency == null)
                            <td><strong>SUB TOTAL</strong></td>
                            @endif
                            @for ($year = $startYear; $year <= $endYear; $year++)
                            <td style="text-align: center;">
                                <strong>
                                {{ array_sum(array_map(function ($item) use ($year) {
                                    return $item['quantities'][$year] ?? 0;
                                }, $items)) }}
                                </strong>
                            </td>
                            @endfor
                        </tr>
                        @endforeach
                    @endif
                    @endforeach
                @endif

                @if($hasMOOE)
                    {{-- MOOE --}}
                    <tr>
                    <th colspan="{{ $selectedAgency == null ? $yearsInThisTable + 2 : $yearsInThisTable + 1 }}"
                        style="text-align: left; background-color: #89c0de; border-bottom: none;">MAINTENANCE AND
                        OTHER OPERATING EXPENSES</th>
                    </tr>

                    @foreach ($project['categories'] as $category)
                    @php
                        $hasMOOEItems = false;
                        foreach ($category['items'] as $item) {
                        if ($item['aclass'] == 2) {
                            $hasMOOEItems = true;
                            break;
                        }
                        }
                    @endphp

                    @if ($hasMOOEItems)
                        <tr>
                        <th style="text-align: left; background-color: yellow"
                            colspan="{{ $selectedAgency == null ? $yearsInThisTable + 2 : $yearsInThisTable + 1 }}">
                            {{ $category['cat_name'] }}
                        </th>
                        </tr>

                        @php
                        // Group MOOE items by office
                        $mooeItemsByOffice = [];
                        foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 2) {
                            $officeName = $item['ofc_name'];
                            if (!isset($mooeItemsByOffice[$officeName])) {
                                $mooeItemsByOffice[$officeName] = [];
                            }
                            $mooeItemsByOffice[$officeName][] = $item;
                            }
                        }
                        @endphp

                        @foreach ($mooeItemsByOffice as $officeName => $items)
                        @foreach ($items as $index => $item)
                            <tr>
                            @if ($index === 0)
                                <td style="padding-left: 20px;" rowspan="{{ count($items) + 1 }}">
                                {{ $item['itm_name'] }}</td>
                            @endif
                            @if ($selectedAgency == null)
                                @if ($index === 0)
                                <td rowspan="{{ count($items) }}">{{ $officeName }}</td>
                                @endif
                            @endif
                            @for ($year = $startYear; $year <= $endYear; $year++)
                                <td style="text-align: center;">{{ $item['quantities'][$year] ?? '0' }}</td>
                            @endfor
                            </tr>
                        @endforeach
                        <tr style="background-color: #D3D3D3">
                            @if ($selectedAgency == null)
                            <td><strong>SUB TOTAL</strong></td>
                            @endif
                            @for ($year = $startYear; $year <= $endYear; $year++)
                            <td style="text-align: center;">
                                <strong>
                                {{ array_sum(array_map(function ($item) use ($year) {
                                    return $item['quantities'][$year] ?? 0;
                                }, $items)) }}
                                </strong>
                            </td>
                            @endfor
                        </tr>
                        @endforeach
                    @endif
                    @endforeach
                @endif
                </table>
                <div style="page-break-before: always;"></div>
            @endif
            @endforeach
        @endfor
        {{-- End of Internal ICT Projects --}}

        {{-- GIA Projects --}}
        @for ($tableIndex = 0; $tableIndex < $tableCount; $tableIndex++)
            @php
            $startYear = $header['yearStart'] + $tableIndex * 3;
            $endYear = min($startYear + 2, $header['yearStart'] + $header['years']);
            $yearsInThisTable = $endYear - $startYear + 1;

            // Check if there are any Capital Outlay or MOOE items for all projects
            $hasAnyCapitalOutlay = false;
            $hasAnyMOOE = false;
            foreach ($part4a['equipmentServices']['giaProjects'] as $project) {
                foreach ($project['categories'] as $category) {
                foreach ($category['items'] as $item) {
                    if ($item['aclass'] == 1) {
                    $hasAnyCapitalOutlay = true;
                    } elseif ($item['aclass'] == 2) {
                    $hasAnyMOOE = true;
                    }
                }
                }
            }
            @endphp

            @if ($hasAnyCapitalOutlay || $hasAnyMOOE)
            @if ($tableIndex == 0)
                <b style="margin: 0 0 15px 50px; display: block; padding-bottom: 5px;">ICT Items chargeable against
                GRANTS-IN-AID (GIA) PROJECTS</b>
            @endif

            @foreach ($part4a['equipmentServices']['giaProjects'] as $project)
                @php
                // Check if this specific project has any Capital Outlay or MOOE items
                $projectHasCapitalOutlay = false;
                $projectHasMOOE = false;
                foreach ($project['categories'] as $category) {
                    foreach ($category['items'] as $item) {
                    if ($item['aclass'] == 1) {
                        $projectHasCapitalOutlay = true;
                    } elseif ($item['aclass'] == 2) {
                        $projectHasMOOE = true;
                    }
                    }
                }
                @endphp

                @if ($projectHasCapitalOutlay || $projectHasMOOE)
                <table class="table-plain">
                    <tr>
                    <th rowspan="2" style="text-align: center;">BUDGET ITEM/ACCOUNT</th>
                    @for ($year = $startYear; $year <= $endYear; $year++)
                        <th style="text-align: center;">{{ $year }}</th>
                    @endfor
                    </tr>
                    <tr>
                    @for ($year = $startYear; $year <= $endYear; $year++)
                        <th style="text-align: center;">PHYSICAL TARGETS</th>
                    @endfor
                    </tr>

                    <tr>
                    <th colspan="{{ $yearsInThisTable + 1 }}" style="text-align: left; background-color: yellow">
                        GIA PROJECT: {{ $project['prj_name'] }}</th>
                    </tr>
                    <tr>
                    <th colspan="{{ $yearsInThisTable + 1 }}" style="text-align: left;">
                        FUNDING SOURCE: GRANTS-IN-AID (GIA)
                    </th>
                    </tr>

                    @if($projectHasCapitalOutlay)
                    <tr>
                        <th colspan="{{ $yearsInThisTable + 1 }}" style="text-align: left; background-color: #fce5cc">
                        CAPITAL OUTLAY</th>
                    </tr>

                    @foreach ($project['categories'] as $category)
                        @php
                        $hasCapitalOutlayItems = false;
                        foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 1) {
                            $hasCapitalOutlayItems = true;
                            break;
                            }
                        }
                        @endphp

                        @if ($hasCapitalOutlayItems)
                        <tr>
                            <th style="text-align: left;" colspan="{{ $yearsInThisTable + 1 }}">
                            {{ $category['cat_name'] }}
                            </th>
                        </tr>

                        @foreach ($category['items'] as $item)
                            @if ($item['aclass'] == 1)
                            <tr>
                                <td style="padding-left: 20px;">{{ $item['itm_name'] }}</td>
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                <td style="text-align: center;">{{ $item['quantities'][$year] ?? '0' }}</td>
                                @endfor
                            </tr>
                            @endif
                        @endforeach
                        @endif
                    @endforeach
                    @endif

                    @if($projectHasMOOE)
                    <tr>
                        <th colspan="{{ $yearsInThisTable + 1 }}" 
                        style="text-align: left; background-color: #89c0de">MAINTENANCE AND OTHER
                        OPERATING EXPENSES</th>
                    </tr>

                    @foreach ($project['categories'] as $category)
                        @php
                        $hasMOOEItems = false;
                        foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 2) {
                            $hasMOOEItems = true;
                            break;
                            }
                        }
                        @endphp

                        @if ($hasMOOEItems)
                        <tr>
                            <th style="text-align: left;" colspan="{{ $yearsInThisTable + 1 }}">
                            {{ $category['cat_name'] }}
                            </th>
                        </tr>

                        @foreach ($category['items'] as $item)
                            @if ($item['aclass'] == 2)
                            <tr>
                                <td style="padding-left: 20px;">{{ $item['itm_name'] }}</td>
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                <td style="text-align: center;">{{ $item['quantities'][$year] ?? '0' }}</td>
                                @endfor
                            </tr>
                            @endif
                        @endforeach
                        @endif
                    @endforeach
                    @endif
                </table>
                <div style="page-break-before: always;"></div>
                @endif
            @endforeach
            @endif
        @endfor
        {{-- End of GIA Projects --}}


        {{-- Cross-Agency Projects --}}
        @for ($tableIndex = 0; $tableIndex < $tableCount; $tableIndex++)
            @php
            $startYear = $header['yearStart'] + $tableIndex * 3;
            $endYear = min($startYear + 2, $header['yearStart'] + $header['years']);
            $yearsInThisTable = $endYear - $startYear + 1;

            // Check if there are any Capital Outlay or MOOE items for all projects
            $hasAnyCapitalOutlay = false;
            $hasAnyMOOE = false;
            foreach ($part4a['equipmentServices']['crossAgencyProjects'] as $project) {
                foreach ($project['categories'] as $category) {
                foreach ($category['items'] as $item) {
                    if ($item['aclass'] == 1) {
                    $hasAnyCapitalOutlay = true;
                    } elseif ($item['aclass'] == 2) {
                    $hasAnyMOOE = true;
                    }
                }
                }
            }
            @endphp

            @if ($hasAnyCapitalOutlay || $hasAnyMOOE)
            @if ($tableIndex == 0)
                <b style="margin: 0 0 15px 50px; display: block; padding-bottom: 5px;">ICT Items chargeable against
                CROSS-AGENCY PROJECTS</b>
            @endif

            @foreach ($part4a['equipmentServices']['crossAgencyProjects'] as $project)
                @php
                // Check if this specific project has any Capital Outlay or MOOE items
                $projectHasCapitalOutlay = false;
                $projectHasMOOE = false;
                foreach ($project['categories'] as $category) {
                    foreach ($category['items'] as $item) {
                    if ($item['aclass'] == 1) {
                        $projectHasCapitalOutlay = true;
                    } elseif ($item['aclass'] == 2) {
                        $projectHasMOOE = true;
                    }
                    }
                }
                @endphp

                @if ($projectHasCapitalOutlay || $projectHasMOOE)
                <table class="table-plain">
                    <tr>
                    <th rowspan="2" style="text-align: center;">BUDGET ITEM/ACCOUNT</th>
                    @for ($year = $startYear; $year <= $endYear; $year++)
                        <th style="text-align: center;">Year {{ $year - $header['yearStart'] + 1 }}</th>
                    @endfor
                    </tr>
                    <tr>
                    @for ($year = $startYear; $year <= $endYear; $year++)
                        <th style="text-align: center;">PHYSICAL TARGETS</th>
                    @endfor
                    </tr>

                    <tr>
                    <th colspan="{{ $yearsInThisTable + 1 }}" style="text-align: left; background-color: yellow">
                        CROSS-AGENCY PROJECT: {{ $project['prj_name'] }}</th>
                    </tr>
                    <tr>
                    <th colspan="{{ $yearsInThisTable + 1 }}" style="text-align: left;">
                        FUNDING SOURCE: CROSS-AGENCY
                    </th>
                    </tr>

                    @if($projectHasCapitalOutlay)
                    {{-- Capital Outlay --}}
                    <tr>
                        <th colspan="{{ $yearsInThisTable + 1 }}"
                        style="text-align: left; background-color: #fce5cc">
                        CAPITAL OUTLAY</th>
                    </tr>

                    @foreach ($project['categories'] as $category)
                        @php
                        $hasCapitalOutlayItems = false;
                        foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 1) {
                            $hasCapitalOutlayItems = true;
                            break;
                            }
                        }
                        @endphp

                        @if ($hasCapitalOutlayItems)
                        <tr>
                            <th style="text-align: left;" colspan="{{ $yearsInThisTable + 1 }}">
                            {{ $category['cat_name'] }}
                            </th>
                        </tr>

                        @foreach ($category['items'] as $item)
                            @if ($item['aclass'] == 1)
                            <tr>
                                <td style="padding-left: 20px;">{{ $item['itm_name'] }}</td>
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                <td style="text-align: center;">{{ $item['quantities'][$year] ?? '0' }}
                                </td>
                                @endfor
                            </tr>
                            @endif
                        @endforeach
                        @endif
                    @endforeach
                    @endif

                    @if($projectHasMOOE)
                    {{-- MOOE --}}
                    <tr>
                        <th colspan="{{ $yearsInThisTable + 1 }}"
                        style="text-align: left; background-color: #89c0de">MAINTENANCE AND OTHER
                        OPERATING EXPENSES</th>
                    </tr>

                    @foreach ($project['categories'] as $category)
                        @php
                        $hasMOOEItems = false;
                        foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 2) {
                            $hasMOOEItems = true;
                            break;
                            }
                        }
                        @endphp

                        @if ($hasMOOEItems)
                        <tr>
                            <th style="text-align: left;" colspan="{{ $yearsInThisTable + 1 }}">
                            {{ $category['cat_name'] }}
                            </th>
                        </tr>

                        @foreach ($category['items'] as $item)
                            @if ($item['aclass'] == 2)
                            <tr>
                                <td style="padding-left: 20px;">{{ $item['itm_name'] }}</td>
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                <td style="text-align: center;">{{ $item['quantities'][$year] ?? '0' }}
                                </td>
                                @endfor
                            </tr>
                            @endif
                        @endforeach
                        @endif
                    @endforeach
                    @endif
                </table>
                @if (!$loop->last || $tableIndex < $tableCount - 1)
                    <div style="page-break-before: always;"></div>
                @endif
                @endif
            @endforeach
            @endif
        @endfor
        {{-- End of Cross-Agency Projects --}}

        {{-- GAA Projects --}}
        @for ($tableIndex = 0; $tableIndex < $tableCount; $tableIndex++)
            @php
            $startYear = $header['yearStart'] + $tableIndex * 3;
            $endYear = min($startYear + 2, $header['yearStart'] + $header['years']);
            $yearsInThisTable = $endYear - $startYear + 1;

            // Check if there are any Capital Outlay or MOOE items for all projects
            $hasAnyCapitalOutlay = false;
            $hasAnyMOOE = false;
            foreach ($part4a['equipmentServices']['gaaProjects'] as $project) {
                foreach ($project['categories'] as $category) {
                foreach ($category['items'] as $item) {
                    if ($item['aclass'] == 1) {
                    $hasAnyCapitalOutlay = true;
                    } elseif ($item['aclass'] == 2) {
                    $hasAnyMOOE = true;
                    }
                }
                }
            }
            @endphp

            @if ($hasAnyCapitalOutlay || $hasAnyMOOE)
            @if ($tableIndex == 0)
                <div style="page-break-before: always;"></div>
                <b style="margin: 0 0 15px 50px; display: block; padding-bottom: 5px;">ICT Items chargeable against
                GENERAL APPROPRIATIONS ACT (GAA) PROJECTS</b>
            @endif

            @foreach ($part4a['equipmentServices']['gaaProjects'] as $project)
                @php
                // Check if this specific project has any Capital Outlay or MOOE items
                $projectHasCapitalOutlay = false;
                $projectHasMOOE = false;
                foreach ($project['categories'] as $category) {
                    foreach ($category['items'] as $item) {
                    if ($item['aclass'] == 1) {
                        $projectHasCapitalOutlay = true;
                    } elseif ($item['aclass'] == 2) {
                        $projectHasMOOE = true;
                    }
                    }
                }
                @endphp

                @if ($projectHasCapitalOutlay || $projectHasMOOE)
                <table class="table-plain">
                    <tr>
                    <th rowspan="2" style="text-align: center;">BUDGET ITEM/ACCOUNT</th>
                    <th rowspan="2" style="text-align: center;">OFFICE</th>
                    @for ($year = $startYear; $year <= $endYear; $year++)
                        <th style="text-align: center;">{{ $year }}</th>
                    @endfor
                    </tr>
                    <tr>
                    @for ($year = $startYear; $year <= $endYear; $year++)
                        <th style="text-align: center;">PHYSICAL TARGETS</th>
                    @endfor
                    </tr>

                    <tr>
                    <th colspan="{{ $yearsInThisTable + 2 }}" style="text-align: left; background-color: yellow">
                        GAA PROJECT: {{ $project['prj_name'] }}</th>
                    </tr>

                    @if($projectHasCapitalOutlay)
                    {{-- Capital Outlay --}}
                    <tr>
                        <th colspan="{{ $yearsInThisTable + 2 }}"
                        style="text-align: left; background-color: #fce5cc">CAPITAL OUTLAY</th>
                    </tr>

                    @foreach ($project['categories'] as $category)
                        @php
                        // Check if category has any Capital Outlay items
                        $hasCapitalOutlayItems = false;
                        $categoryTotals = array_fill($startYear, $yearsInThisTable, 0);
                        foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 1) {
                            $hasCapitalOutlayItems = true;
                            foreach (range($startYear, $endYear) as $year) {
                                $categoryTotals[$year] += $item['quantities'][$year] ?? 0;
                            }
                            }
                        }
                        @endphp

                        @if ($hasCapitalOutlayItems)
                        <tr>
                            <th style="text-align: left;" colspan="{{ $yearsInThisTable + 2 }}">
                            {{ $category['cat_name'] }}
                            </th>
                        </tr>

                        @php
                            // Group items by item name and office
                            $groupedItems = [];
                            foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 1) {
                                $itemName = $item['itm_name'];
                                if (!isset($groupedItems[$itemName])) {
                                $groupedItems[$itemName] = [];
                                }
                                $groupedItems[$itemName][] = $item;
                            }
                            }
                        @endphp

                        @foreach ($groupedItems as $itemName => $items)
                            @foreach ($items as $index => $item)
                            <tr>
                                @if ($index === 0)
                                <td style="padding-left: 20px;" rowspan="{{ count($items) }}">
                                    {{ $itemName }}</td>
                                @endif
                                <td>{{ $item['ofc_name'] }}</td>
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                <td style="text-align: center;">{{ $item['quantities'][$year] ?? '0' }}
                                </td>
                                @endfor
                            </tr>
                            @endforeach
                        @endforeach
                        @endif
                    @endforeach
                    @endif

                    @if($projectHasMOOE)
                    {{-- MOOE --}}
                    <tr>
                        <th colspan="{{ $yearsInThisTable + 2 }}"
                        style="text-align: left; background-color: #89c0de">MAINTENANCE AND OTHER
                        OPERATING EXPENSES</th>
                    </tr>

                    @foreach ($project['categories'] as $category)
                        @php
                        // Check if category has any MOOE items
                        $hasMOOEItems = false;
                        $categoryTotals = array_fill($startYear, $yearsInThisTable, 0);
                        foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 2) {
                            $hasMOOEItems = true;
                            foreach (range($startYear, $endYear) as $year) {
                                $categoryTotals[$year] += $item['quantities'][$year] ?? 0;
                            }
                            }
                        }
                        @endphp

                        @if ($hasMOOEItems)
                        <tr>
                            <th style="text-align: left;" colspan="{{ $yearsInThisTable + 2 }}">
                            {{ $category['cat_name'] }}
                            </th>
                        </tr>

                        @php
                            // Group items by item name and office
                            $groupedItems = [];
                            foreach ($category['items'] as $item) {
                            if ($item['aclass'] == 2) {
                                $itemName = $item['itm_name'];
                                if (!isset($groupedItems[$itemName])) {
                                $groupedItems[$itemName] = [];
                                }
                                $groupedItems[$itemName][] = $item;
                            }
                            }
                        @endphp

                        @foreach ($groupedItems as $itemName => $items)
                            @foreach ($items as $index => $item)
                            <tr>
                                @if ($index === 0)
                                <td style="padding-left: 20px;" rowspan="{{ count($items) }}">
                                    {{ $itemName }}</td>
                                @endif
                                <td>{{ $item['ofc_name'] }}</td>
                                @for ($year = $startYear; $year <= $endYear; $year++)
                                <td style="text-align: center;">{{ $item['quantities'][$year] ?? '0' }}
                                </td>
                                @endfor
                            </tr>
                            @endforeach
                        @endforeach
                        @endif
                    @endforeach
                    @endif
                </table>
                @if (!$loop->last || $tableIndex < $tableCount - 1)
                    <div style="page-break-before: always;"></div>
                @endif
                @endif
            @endforeach
            @endif
        @endfor
        {{-- End of GAA Projects --}}

        @php
            $pageCount++;
        @endphp
    </div>
</div>