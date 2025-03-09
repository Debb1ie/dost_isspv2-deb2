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

            {{-- Office Productivity --}}
            {{-- <tr>
                <td>1. Office Productivity</td>
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @for ($year = 0; $year < $header['years'] + 1; $year++)
                    <td></td>
                @endfor
            </tr> --}}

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
            @endphp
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
                    <td style="padding-left: 40px;"><b>{{ $categoryName }}</b></td>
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
                        <td style="padding-left: 60px;" rowspan="{{ count($offices) + 1 }}">• {{ $itemName }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $offices[0]['office'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                {{ $offices[0]['quantities'][$year] ?? '' }}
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
                                        {{ $officeData['quantities'][$year] ?? '' }}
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
                @if ($requirement['category'] == 1)
                    @if ($requirement['aclass'] == 2)
                        {{-- MOOE --}}
                        <tr style="background-color:#89c0de">
                            <td style="padding-left: 40px;"><b>{{ $requirement['category_name'] }}</b></td>
                            @if ($selectedAgency == null)
                                <td></td>
                            @endif
                            @for ($year = 0; $year < $header['years'] + 1; $year++)
                                <td></td>
                            @endfor
                        </tr>
                        <tr>
                            <td style="padding-left: 60px;">• {{ $requirement['item_name'] }}</td>
                            @if ($selectedAgency == null)
                                <td>{{ $requirement['office'] }}</td>
                            @endif
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td style="text-align: center;">
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $requirement['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endif
            @endforeach

            @php
                $numbering = 2; // Start numbering for the next categories after Office Productivity
                $hasInternalICTProjects = count($part4a['equipmentServices']['internalICTProjects']) > 0;
                $hasCrossAgencyProjects = count($part4a['equipmentServices']['crossAgencyICTProjects']) > 0;
            @endphp

            {{-- Internal ICT Projects --}}
            @if ($hasInternalICTProjects)
                @foreach ($part4a['equipmentServices']['internalICTProjects'] as $project)
                    {{-- Project Name --}}
                    <tr>
                        <td>{{ $numbering }}. {{ $project->prj_name }}</td>
                        @php $numbering++; @endphp
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>

                    {{-- A. Capital Outlay --}}
                    <tr>
                        <td style="padding-left: 21px;">A. Capital Outlay</td>
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>

                    @php
                        $groupedInternalICTProjects = [];
                        foreach ($part4a['equipmentServices']['internalICTProjects'] as $internalICTProject) {
                            if ($internalICTProject->prj_id == $project->prj_id) {
                                $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['name'] =
                                    $internalICTProject->ict_name;
                                $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['ofc_id'] =
                                    $internalICTProject->ofc_id;
                                $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['office'] =
                                    $internalICTProject->ofc_name;
                                $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['quantities'][
                                    $internalICTProject->dst_year
                                ] = $internalICTProject->total_qty;
                                $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['aclass'] =
                                    $internalICTProject->ict_aclass;
                                $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['category_name'] =
                                    $internalICTProject->cat_name;
                                $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['item_name'] =
                                    $internalICTProject->itm_name;
                                $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['category'] =
                                    $internalICTProject->ict_category;
                            }
                        }
                    @endphp

                    @foreach ($groupedInternalICTProjects as $internalICTProject)
                        @if ($internalICTProject['category'] == 3)
                            @if ($internalICTProject['aclass'] == 1)
                                {{-- Capital Outlay --}}
                                <tr style="background-color: yellow">
                                    <td style="padding-left: 40px;"><b>{{ $internalICTProject['category_name'] }}</b>
                                    </td>
                                    @if ($selectedAgency == null)
                                        <td></td>
                                    @endif
                                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                                        <td></td>
                                    @endfor
                                </tr>
                                <tr>
                                    <td style="padding-left: 60px;">• {{ $internalcICTProject['item_name'] }}</td>
                                    @if ($selectedAgency == null)
                                        <td>{{ $internalICTProject['office'] }}</td>
                                    @endif
                                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                        <td style="text-align: center;">
                                            {{-- Display the quantity for the year, if it exists --}}
                                            {{ $internalICTProject['quantities'][$year] ?? '' }}
                                        </td>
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
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>

                    @foreach ($groupedInternalICTProjects as $internalICTProject)
                        @if ($internalICTProject['category'] == 3)
                            @if ($internalICTProject['aclass'] == 2)
                                {{-- MOOE --}}
                                <tr style="background-color:#89c0de">
                                    <td style="padding-left: 40px;"><b>{{ $internalICTProject['category_name'] }}</b>
                                    </td>
                                    @if ($selectedAgency == null)
                                        <td></td>
                                    @endif
                                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                                        <td></td>
                                    @endfor
                                </tr>
                                <tr>
                                    <td style="padding-left: 60px;">• {{ $internalcICTProject['item_name'] }}</td>
                                    @if ($selectedAgency == null)
                                        <td>{{ $internalICTProject['office'] }}</td>
                                    @endif
                                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                        <td style="text-align: center;">
                                            {{-- Display the quantity for the year, if it exists --}}
                                            {{ $internalICTProject['quantities'][$year] ?? '' }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endif
                        @endif
                    @endforeach
                @endforeach
            @endif

            {{-- Cross Agency ICT Projects --}}
            @if ($hasCrossAgencyProjects)
                @foreach ($part4a['equipmentServices']['crossAgencyICTProjects'] as $proj)
                    {{-- Project Name --}}
                    <tr>
                        <td>{{ $numbering }}. {{ $proj->prj_name }}</td>
                        @php $numbering++; @endphp
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>

                    {{-- A. Capital Outlay --}}
                    <tr>
                        <td style="padding-left: 21px;">A. Capital Outlay</td>
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>

                    @php
                        $groupedCrossAgencyICTProjects = [];
                        foreach ($part4a['equipmentServices']['crossAgencyICTProjects'] as $crossAgencyICTProject) {
                            if ($crossAgencyICTProject->prj_id == $proj->prj_id) {
                                $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['name'] =
                                    $crossAgencyICTProject->ict_name;
                                $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['ofc_id'] =
                                    $crossAgencyICTProject->ofc_id;
                                $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['office'] =
                                    $crossAgencyICTProject->ofc_name;
                                $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['quantities'][
                                    $crossAgencyICTProject->dst_year
                                ] = $crossAgencyICTProject->total_qty;
                                $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['aclass'] =
                                    $crossAgencyICTProject->ict_aclass;
                                $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['category_name'] =
                                    $crossAgencyICTProject->cat_name;
                                $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['item_name'] =
                                    $crossAgencyICTProject->itm_name;
                                $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['category'] =
                                    $crossAgencyICTProject->ict_category;
                            }
                        }
                    @endphp

                    @foreach ($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                        @if ($crossAgencyICTProject['category'] == 3)
                            @if ($crossAgencyICTProject['aclass'] == 1)
                                {{-- Capital Outlay --}}
                                <tr style="background-color: yellow;">
                                    <td style="padding-left: 40px;">
                                        <b>{{ $crossAgencyICTProject['category_name'] }}</b></td>
                                    @if ($selectedAgency == null)
                                        <td></td>
                                    @endif
                                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                                        <td></td>
                                    @endfor
                                </tr>
                                <tr>
                                    <td style="padding-left: 60px;">• {{ $crossAgencyICTProject['item_name'] }}</td>
                                    @if ($selectedAgency == null)
                                        <td>{{ $crossAgencyICTProject['office'] }}</td>
                                    @endif
                                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                        <td style="text-align: center;">
                                            {{-- Display the quantity for the year, if it exists --}}
                                            {{ $crossAgencyICTProject['quantities'][$year] ?? '' }}
                                        </td>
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
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>

                    @foreach ($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                        @if ($crossAgencyICTProject['category'] == 3)
                            @if ($crossAgencyICTProject['aclass'] == 2)
                                {{-- MOOE --}}
                                <tr style="background-color:#89c0de">
                                    <td style="padding-left: 40px;">
                                        <b>{{ $crossAgencyICTProject['category_name'] }}</b></td>
                                    @if ($selectedAgency == null)
                                        <td></td>
                                    @endif
                                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                                        <td></td>
                                    @endfor
                                </tr>
                                <tr>
                                    <td style="padding-left: 60px;">• {{ $crossAgencyICTProject['item_name'] }}</td>
                                    @if ($selectedAgency == null)
                                        <td>{{ $crossAgencyICTProject['office'] }}</td>
                                    @endif
                                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                        <td style="text-align: center;">
                                            {{-- Display the quantity for the year, if it exists --}}
                                            {{ $crossAgencyICTProject['quantities'][$year] ?? '' }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endif
                        @endif
                    @endforeach
                @endforeach
            @endif


            {{-- Continuing Costs --}}
            <tr>
                <td>{{ $numbering }}. Continuing Costs</td>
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
                    $groupedContinuingCosts[$cost->res_id]['is1'] = $cost->res_ict_ongoing;
                }
            @endphp

            <tr>
                @foreach ($groupedContinuingCosts as $cost)
                    @if ($cost['aclass'] == 1)
                        <td style="padding-left: 21px;">{{ $cost['is1'] ?? 'NO EXISTING IS1' }}</td>
                    @endif
                @endforeach
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @for ($year = 0; $year < $header['years'] + 1; $year++)
                    <td></td>
                @endfor
            </tr>

            {{-- A. Capital Outlay --}}
            <tr>
                <td style="padding-left: 21px;">A. Capital Outlay</td>
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @for ($year = 0; $year < $header['years'] + 1; $year++)
                    <td></td>
                @endfor
            </tr>


            @foreach ($groupedContinuingCosts as $cost)
                @if ($cost['aclass'] == 1)
                    {{-- Capital Outlay --}}
                    <tr style="background-color: yellow;">
                        <td style="padding-left: 40px;"><b>{{ $cost['category_name'] }}</b></td>
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>
                    <tr>
                        <td style="padding-left: 60px;">• {{ $cost['item_name'] }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $cost['office'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                {{-- Display the quantity for the year, if it exists --}}
                                {{ $cost['quantities'][$year] ?? '' }}
                            </td>
                        @endforeach
                    </tr>
                @endif
            @endforeach

            <tr>
                @foreach ($groupedContinuingCosts as $cost)
                    @if ($cost['aclass'] == 2)
                        <td style="padding-left: 21px;">{{ $cost['is1'] ?? 'NO EXISTING IS1' }}</td>
                    @endif
                @endforeach
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @for ($year = 0; $year < $header['years'] + 1; $year++)
                    <td></td>
                @endfor
            </tr>

            {{-- B. MOOE --}}
            <tr>
                <td style="padding-left: 21px;">B. MOOE</td>
                @if ($selectedAgency == null)
                    <td></td>
                @endif
                @for ($year = 0; $year < $header['years'] + 1; $year++)
                    <td></td>
                @endfor
            </tr>

            @foreach ($groupedContinuingCosts as $cost)
                @if ($cost['aclass'] == 2)
                    {{-- MOOE --}}
                    <tr style="background-color:#89c0de">
                        <td style="padding-left: 40px;"><b>{{ $cost['category_name'] }}</b></td>
                        @if ($selectedAgency == null)
                            <td></td>
                        @endif
                        @for ($year = 0; $year < $header['years'] + 1; $year++)
                            <td></td>
                        @endfor
                    </tr>
                    <tr>
                        <td style="padding-left: 60px;">• {{ $cost['item_name'] }}</td>
                        @if ($selectedAgency == null)
                            <td>{{ $cost['office'] }}</td>
                        @endif
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td style="text-align: center;">
                                {{-- Display the quantity for the year, if it exists --}}
                                {{ $cost['quantities'][$year] ?? '' }}
                            </td>
                        @endforeach
                    </tr>
                @endif
            @endforeach
        </table>
    </div>
</div>
