<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        .page-break {
            page-break-after: always;
        }
        body{
           margin: 16px;
        }
        .pagenum {
            position: absolute;
            bottom: 2px;
            right: 21px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8;
            font-style: italic;
        }
        .header .logo {
            position: absolute;
            top: 3px;
            left: 99px;
        }
        .title {
            padding-left: 100px;
        }
        .header .title{
            line-height: 0.2;
            text-align: center;
        }
        .title h2 {
            font-size: 16;
        }
        hr {
            margin-top: -2px;
            border: none;
            border-top: 1px solid black;
            width: 935px;
        }
        .container {
            margin: auto;
            width: 835px;
            border: 1px solid black;
        }
        .subtitle-container {
            margin: auto;
            margin-top: 5px;
            padding-top: 2px;
            padding-left: 20px;
            width: 795px;
            border: 1px solid black;
            background-color: #f2f2f2;
        }
        .subtitle-container h4 {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }

        /* Ordered List */
        /* Reset counters for the main ordered list */
        ol {
            counter-reset: section 2;
            list-style-type: none;
        }

        /* Increment and style counters for main list items */
        ol > li {
            margin-top: 10px;
            counter-increment: section;
        }

        ol > li:before {
            margin-right: 20px; 
            content: counter(section, upper-alpha) ". ";
            font-weight: bold;
        }

        /* Reset and style counters for nested ordered list */
        ol ol {
            counter-reset: subsection;
            list-style-type: none;
        }

        ol ol > li {
            counter-increment: subsection;
        }

        ol ol > li:before {
            content: counter(section, upper-alpha) "." counter(subsection) ". ";
            font-weight: 400;
        }

        /* Style for unordered list */
        ul {
            list-style-type: disc;
        }

        ul li {
            margin-top: 10px;
        }
        ul li div {
            margin-left: 0.1in;
        }

        .message-body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10;
        }
        .no-margin {
            margin: 0;
        }
        .indent-50 {
            margin-left: 0.5in;
        }
        .indent-75 {
            margin-left: 0.75in;
        }
        .table-3c td {
            line-height: .8;         
            padding-right: 15px;
        }
        .table-plain {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5;
            border-collapse: collapse;
            margin-left: 30px;
        }
        .table-plain th, .table-plain td{
            vertical-align: middle;
            border: 1px solid #707070;
            margin: 0;
            padding: 0 10px;
        }
        .table-plain th {
            text-align: center;
        }
        /* .table-plain td {
            width: 480px;
        } */
    </style>
</head>
    {{-- Page Number --}}
    @php
        $pageCount = $pageCount ?? 1; // Initialize if not set
        $pages = $pages ?? 1; // Initialize pages if not set
    @endphp
    <!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->

    {{-- Header --}}
    <div class="header">
        <div class="logo">
            @include('pdf.logo')
        </div>
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3>{{ $header['cy'] }}</h3>
        </div>
        <hr>
    </div>
<body>
    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol>
                <li>
                    <b>SUMMARY OF INVESTMENTS</b>
                </li>
            </ol>
            <table class="table-plain">
                <tr>
                    <th rowspan="2" style="width: 317px;">ITEM (Allotment Class/Object of Expenditures)</th>
                    @php $width = ((360 - (($header['years'] + 1) * 40)) / ($header['years'] + 1) / 2)@endphp
                    @php 
                        $yearCount = $header['yearStart'];
                    @endphp
                    @for ($year = 1; $year < $header['years'] + 2; $year++)
                        <th colspan="2" style="width: {{ $width }}px;">{{ $yearCount++ }}</th>
                    @endfor
                </tr>
                <tr>
                    @for ($year = 1; $year < $header['years'] + 2; $year++)
                        <th style="width: {{ $width }}px;">PHYSICAL TARGETS</th>
                        <th style="width: {{ $width }}px;">COST</th>
                    @endfor
                </tr>

                
                @php
                    $totalCOQuantity = [];
                    $totalCOCost = [];
                    $totalMOOEQuantity = [];
                    $totalMOOECost = [];
                    $totalQuantity = [];
                    $totalCost = [];
                @endphp


                {{-- Office Productivity --}}

                @php
                    $groupedOfficeProductivity = [];
                    foreach ($part5c['resourceRequirements']['officeProductivity'] as $requirement) {
                        $groupedOfficeProductivity[$requirement->res_id]['name'] = $requirement->res_name;
                        $groupedOfficeProductivity[$requirement->res_id]['ofc_id'] = $requirement->res_ofc_id;
                        $groupedOfficeProductivity[$requirement->res_id]['office'] = $requirement->ofc_name;
                        $groupedOfficeProductivity[$requirement->res_id]['quantities'][$requirement->dst_year] = $requirement->total_qty;
                        $groupedOfficeProductivity[$requirement->res_id]['cost'][$requirement->dst_year] = $requirement->total_cost;
                        $groupedOfficeProductivity[$requirement->res_id]['aclass'] = $requirement->res_aclass; 
                        $groupedOfficeProductivity[$requirement->res_id]['category_name'] = $requirement->cat_name; 
                        $groupedOfficeProductivity[$requirement->res_id]['item_name'] = $requirement->itm_name; 
                        $groupedOfficeProductivity[$requirement->res_id]['category'] = $requirement->res_category;
                    }
                @endphp

                @php
                    // Initialize flags to check the presence of categories
                    $hasCapitalOutlay = false;
                    $hasMOOE = false;

                    // Check if Capital Outlay (aclass = 1) and MOOE (aclass = 2) exist
                    foreach($groupedOfficeProductivity as $requirement) {
                        if ($requirement['aclass'] == 1) {
                            $hasCapitalOutlay = true;
                        }
                        if ($requirement['aclass'] == 2) {
                            $hasMOOE = true;
                        }
                    }

                    // Determine which label to use for each category
                    $capitalOutlayLabel = $hasCapitalOutlay ? 'A' : '';
                    $MOOELabel = ($hasCapitalOutlay && $hasMOOE) ? 'B' : 'A';
                @endphp

                <tr>
                    <td>
                        <p>1. Office Productivity</p>
                        @foreach($groupedOfficeProductivity as $requirement)
                            @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY--}}
                                <p style="padding-left: 10px; margin-top: -10px;">{{ $capitalOutlayLabel }}. CAPITAL OUTLAY <br>
                                    <span style="padding-left: 21px;"><b><i>{{ $requirement['category_name'] }}</i></b></span><br>
                                    <span style="padding-left: 5px;">• <i>{{ $requirement['item_name'] }}</i></span>
                                </p>
                            @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES (MOOE) --}}
                                <p style="padding-left: 10px; margin-top: -10px;">{{ $MOOELabel }}. MAINTENANCE AND OTHER OPERATING EXPENSES <br>
                                    <span style="padding-left: 21px;"><b><i>{{ $requirement['category_name'] }}</i></b></span><br>
                                    <span style="padding-left: 5px;">• <i>{{ $requirement['item_name'] }}</i></span>
                                </p>
                            @endif
                        @endforeach

                    </td>
                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                        <td>
                            <p></p>
                            @foreach($groupedOfficeProductivity as $requirement)
                                    @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY --}}
                                        <p style="margin-top: -10px;"><br>
                                            <span><b><i></i></b></span><br>
                                            <span style="text-align: center; display: block;">{{ $requirement['quantities'][$year] ?? '' }}</span>
                                        </p>
                                        @php
                                            $totalCOQuantity[$year] = ($totalCOQuantity[$year] ?? 0) + ($requirement['quantities'][$year] ?? 0);
                                        @endphp
                                    @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                        <p style="margin-top: -10px;"> <br>
                                            <span><b><i></i></b></span><br>
                                            <span style="text-align: center; display: block;">{{ $requirement['quantities'][$year] ?? '' }}</span>
                                        </p>
                                        @php
                                            $totalMOOEQuantity[$year] = ($totalMOOEQuantity[$year] ?? 0) + ($requirement['quantities'][$year] ?? 0);
                                        @endphp
                                    @endif
                            @endforeach
                        </td>
                        <td>
                            <p></p>
                            @foreach($groupedOfficeProductivity as $requirement)
                                    @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY --}}
                                        <p style="margin-top: -10px;"><br>
                                            <span><b><i></i></b></span><br>
                                            <span style="text-align: center; display: block;">
                                                {{ isset($requirement['cost'][$year]) ? number_format($requirement['cost'][$year], 2, '.', ',') : '' }}          
                                            </span>
                                        </p>
                                        @php
                                            $totalCOCost[$year] = ($totalCOCost[$year] ?? 0) + ($requirement['cost'][$year] ?? 0);
                                        @endphp
                                    @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                        <p style="margin-top: -10px;"> <br>
                                            <span><b><i></i></b></span><br>
                                            <span style="text-align: center; display: block;">
                                                {{ isset($requirement['cost'][$year]) ? number_format($requirement['cost'][$year], 2, '.', ',') : '' }}
                                            </span>
                                        </p>
                                        @php
                                            $totalMOOECost[$year] = ($totalMOOECost[$year] ?? 0) + ($requirement['cost'][$year] ?? 0);
                                        @endphp
                                    @endif
                            @endforeach
                        </td>
                    @endforeach
                </tr>

                {{-- Internal ICT Projects --}}

                @php
                    $numbering = 2; // Start numbering for the next categories after Office Productivity
                    $hasInternalICTProjects = count($part5c['equipmentServices']['internalICTProjects']) > 0;
                    $hasCrossAgencyProjects = count($part5c['equipmentServices']['crossAgencyICTProjects']) > 0;
                @endphp

                
                @if($hasInternalICTProjects)
                    @foreach($part5c['equipmentServices']['internalICTProjects'] as $project)
                        @php
                            $groupedInternalICTProjects = [];
                            foreach ($part5c['equipmentServices']['internalICTProjects'] as $internalICTProject) {
                                if($internalICTProject->prj_id == $project->prj_id){
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['name'] = $internalICTProject->ict_name;
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['ofc_id'] = $internalICTProject->ofc_id;
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['office'] = $internalICTProject->ofc_name;
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['quantities'][$internalICTProject->dst_year] = $internalICTProject->total_qty;
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['cost'][$internalICTProject->dst_year] = $internalICTProject->total_cost;
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['aclass'] = $internalICTProject->ict_aclass; 
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['category_name'] = $internalICTProject->cat_name; 
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['item_name'] = $internalICTProject->itm_name; 
                                    $groupedInternalICTProjects[$internalICTProject->dst_ict_id]['category'] = $internalICTProject->ict_category;
                                }
                            }
                        @endphp

                        @php
                            // Initialize flags to check the presence of categories
                            $hasCapitalOutlay = false;
                            $hasMOOE = false;

                            // Check if Capital Outlay (aclass = 1) and MOOE (aclass = 2) exist
                            foreach($groupedInternalICTProjects as $internalICTProject) {
                                if ($internalICTProject['aclass'] == 1) {
                                    $hasCapitalOutlay = true;
                                }
                                if ($internalICTProject['aclass'] == 2) {
                                    $hasMOOE = true;
                                }
                            }

                            // Determine which label to use for each category
                            $capitalOutlayLabel = $hasCapitalOutlay ? 'A' : '';
                            $MOOELabel = ($hasCapitalOutlay && $hasMOOE) ? 'B' : 'A';
                        @endphp

                        <tr>
                            <td>
                                <p>{{ $numbering }}. {{ $project->prj_name }}</p>
                                @php $numbering++; @endphp
                                @foreach($groupedInternalICTProjects as $internalICTProject)
                                        @if ($internalICTProject['aclass'] == 1) {{-- Capital Outlay --}}                                {{-- Capital Outlay --}}
                                            <p style="padding-left: 10px; margin-top: -10px;">{{ $capitalOutlayLabel }}. CAPITAL OUTLAY <br>
                                                <span style="padding-left: 21px;"><b><i>{{ $internalICTProject['category_name'] }}</i></b></span><br>
                                                <span style="padding-left: 5px;">• <i>{{ $internalICTProject['item_name'] }}</i></span>
                                            </p>
                                        @elseif ($internalICTProject['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                            <p style="padding-left: 10px; margin-top: -10px;">{{ $MOOELabel }}. MAINTENANCE AND OTHER OPERATING EXPENSES <br>
                                                <span style="padding-left: 21px;"><b><i>{{ $internalICTProject['category_name'] }}</i></b></span><br>
                                                <span style="padding-left: 5px;">• <i>{{ $internalICTProject['item_name'] }}</i></span>
                                            </p>
                                        @endif
                                @endforeach
                            </td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    <p></p>
                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                            @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY --}}
                                                <p style="margin-top: -10px;"><br>
                                                    <span><b><i></i></b></span><br>
                                                    <span style="text-align: center; display: block;">{{ $internalICTProject['quantities'][$year] ?? '' }}</span>
                                                </p>
                                                @php
                                                    $totalCOQuantity[$year] = ($totalCOQuantity[$year] ?? 0) + ($internalICTProject['quantities'][$year] ?? 0);
                                                @endphp
                                            @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                                <p style="margin-top: -10px;"> <br>
                                                    <span><b><i></i></b></span><br>
                                                    <span style="text-align: center; display: block;">{{ $internalICTProject['quantities'][$year] ?? '' }}</span>
                                                </p>
                                                @php
                                                    $totalMOOEQuantity[$year] = ($totalMOOEQuantity[$year] ?? 0) + ($internalICTProject['quantities'][$year] ?? 0);
                                                @endphp
                                            @endif
                                    @endforeach
                                </td>
                                <td>
                                    <p></p>
                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                            @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY --}}
                                                <p style="margin-top: -10px;"><br>
                                                    <span><b><i></i></b></span><br>
                                                    <span style="text-align: center; display: block;">
                                                        {{ isset($internalICTProject['cost'][$year]) ? number_format($internalICTProject['cost'][$year], 2, '.', ',') : '' }}
                                                    </span>
                                                </p>
                                                @php
                                                    $totalCOCost[$year] = ($totalCOCost[$year] ?? 0) + ($internalICTProject['cost'][$year] ?? 0);
                                                @endphp
                                            @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                                <p style="margin-top: -10px;"> <br>
                                                    <span><b><i></i></b></span><br>
                                                    <span style="text-align: center; display: block;">
                                                        {{ isset($internalICTProject['cost'][$year]) ? number_format($internalICTProject['cost'][$year], 2, '.', ',') : '' }}
                                                    </span>
                                                </p>
                                                @php
                                                    $totalMOOECost[$year] = ($totalMOOECost[$year] ?? 0) + ($internalICTProject['cost'][$year] ?? 0);
                                                @endphp
                                            @endif
                                    @endforeach
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endif

                {{-- Cross Agency Projects --}}

                
                @if($hasCrossAgencyProjects)
                    @foreach($part5c['equipmentServices']['crossAgencyICTProjects'] as $proj)
                        @php
                            $groupedCrossAgencyICTProjects = [];
                            foreach ($part5c['equipmentServices']['crossAgencyICTProjects'] as $crossAgencyICTProject) {
                                if($crossAgencyICTProject->prj_id == $proj->prj_id){
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['name'] = $crossAgencyICTProject->ict_name;
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['ofc_id'] = $crossAgencyICTProject->ofc_id;
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['office'] = $crossAgencyICTProject->ofc_name;
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['quantities'][$crossAgencyICTProject->dst_year] = $crossAgencyICTProject->total_qty;
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['cost'][$crossAgencyICTProject->dst_year] = $crossAgencyICTProject->total_cost;
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['aclass'] = $crossAgencyICTProject->ict_aclass; 
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['category_name'] = $crossAgencyICTProject->cat_name; 
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['item_name'] = $crossAgencyICTProject->itm_name; 
                                    $groupedCrossAgencyICTProjects[$crossAgencyICTProject->dst_ict_id]['category'] = $crossAgencyICTProject->ict_category;
                                }
                            }
                        @endphp

                        @php
                            // Initialize flags to check the presence of categories
                            $hasCapitalOutlay = false;
                            $hasMOOE = false;

                            // Check if Capital Outlay (aclass = 1) and MOOE (aclass = 2) exist
                            foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject) {
                                if ($crossAgencyICTProject['aclass'] == 1) {
                                    $hasCapitalOutlay = true;
                                }
                                if ($crossAgencyICTProject['aclass'] == 2) {
                                    $hasMOOE = true;
                                }
                            }

                            // Determine which label to use for each category
                            $capitalOutlayLabel = $hasCapitalOutlay ? 'A' : '';
                            $MOOELabel = ($hasCapitalOutlay && $hasMOOE) ? 'B' : 'A';
                        @endphp

                        <tr>
                            <td>
                                <p>{{ $numbering }}. {{ $proj->prj_name }}</p>
                                @php $numbering++; @endphp
                                @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                        @if ($crossAgencyICTProject['aclass'] == 1) {{-- Capital Outlay --}}                                {{-- Capital Outlay --}}
                                            <p style="padding-left: 10px; margin-top: -10px;">{{ $capitalOutlayLabel }}. CAPITAL OUTLAY <br>
                                                <span style="padding-left: 21px;"><b><i>{{ $crossAgencyICTProject['category_name'] }}</i></b></span><br>
                                                <span style="padding-left: 5px;">• <i>{{ $crossAgencyICTProject['item_name'] }}</i></span>
                                            </p>
                                        @elseif ($crossAgencyICTProject['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                            <p style="padding-left: 10px; margin-top: -10px;">{{ $MOOELabel }}. MAINTENANCE AND OTHER OPERATING EXPENSES <br>
                                                <span style="padding-left: 21px;"><b><i>{{ $crossAgencyICTProject['category_name'] }}</i></b></span><br>
                                                <span style="padding-left: 5px;">• <i>{{ $crossAgencyICTProject['item_name'] }}</i></span>
                                            </p>
                                        @endif
                                @endforeach
                            </td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    <p></p>
                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY --}}
                                                <p style="margin-top: -10px;"><br>
                                                    <span><b><i></i></b></span><br>
                                                    <span style="text-align: center; display: block;">{{ $crossAgencyICTProject['quantities'][$year] ?? '' }}</span>
                                                </p>
                                                @php
                                                    $totalCOQuantity[$year] = ($totalCOQuantity[$year] ?? 0) + ($crossAgencyICTProject['quantities'][$year] ?? 0);
                                                @endphp
                                            @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                                <p style="margin-top: -10px;"> <br>
                                                    <span><b><i></i></b></span><br>
                                                    <span style="text-align: center; display: block;">{{ $crossAgencyICTProject['quantities'][$year] ?? '' }}</span>
                                                </p>
                                                @php
                                                    $totalMOOEQuantity[$year] = ($totalMOOEQuantity[$year] ?? 0) + ($crossAgencyICTProject['quantities'][$year] ?? 0);
                                                @endphp
                                            @endif
                                    @endforeach
                                </td>
                                <td>
                                    <p></p>
                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY --}}
                                                <p style="margin-top: -10px;"><br>
                                                    <span><b><i></i></b></span><br>
                                                    <span style="text-align: center; display: block;">
                                                        {{ isset($crossAgencyICTProject['cost'][$year]) ? number_format($crossAgencyICTProject['cost'][$year], 2, '.', ',') : '' }}                                                    </span>
                                                </p>
                                                @php
                                                    $totalCOCost[$year] = ($totalCOCost[$year] ?? 0) + ($crossAgencyICTProject['cost'][$year] ?? 0);
                                                @endphp
                                            @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                                <p style="margin-top: -10px;"> <br>
                                                    <span><b><i></i></b></span><br>
                                                    <span style="text-align: center; display: block;">
                                                        {{ isset($crossAgencyICTProject['cost'][$year]) ? number_format($crossAgencyICTProject['cost'][$year], 2, '.', ',') : '' }}         
                                                    </span>
                                                </p>
                                                @php
                                                    $totalMOOECost[$year] = ($totalMOOECost[$year] ?? 0) + ($crossAgencyICTProject['cost'][$year] ?? 0);
                                                @endphp
                                            @endif
                                    @endforeach
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endif

                {{-- Continuing Costs --}}

                @php
                    $groupedContinuingCosts = [];
                    foreach ($part5c['resourceRequirements']['continuingCosts'] as $cost) {
                        $groupedContinuingCosts[$cost->res_id]['name'] = $cost->res_name;
                        $groupedContinuingCosts[$cost->res_id]['ofc_id'] = $cost->res_ofc_id;
                        $groupedContinuingCosts[$cost->res_id]['office'] = $cost->ofc_name;
                        $groupedContinuingCosts[$cost->res_id]['quantities'][$cost->dst_year] = $cost->total_qty;
                        $groupedContinuingCosts[$cost->res_id]['cost'][$cost->dst_year] = $cost->total_cost;
                        $groupedContinuingCosts[$cost->res_id]['aclass'] = $cost->res_aclass;
                        $groupedContinuingCosts[$cost->res_id]['category_name'] = $cost->cat_name; 
                        $groupedContinuingCosts[$cost->res_id]['item_name'] = $cost->itm_name; 
                        $groupedContinuingCosts[$cost->res_id]['is1'] = $cost->res_ict_ongoing; 
                    }
                @endphp

                @php
                    // Initialize flags to check the presence of categories
                    $hasCapitalOutlay = false;
                    $hasMOOE = false;

                    // Check if Capital Outlay (aclass = 1) and MOOE (aclass = 2) exist
                    foreach($groupedContinuingCosts as $cost) {
                        if ($cost['aclass'] == 1) {
                            $hasCapitalOutlay = true;
                        }
                        if ($cost['aclass'] == 2) {
                            $hasMOOE = true;
                        }
                    }

                    // Determine which label to use for each category
                    $capitalOutlayLabel = $hasCapitalOutlay ? 'A' : '';
                    $MOOELabel = ($hasCapitalOutlay && $hasMOOE) ? 'B' : 'A';
                @endphp
                
                <tr>
                    <td>
                        <p>{{ $numbering }}. Continuing Costs</p>
                        @foreach($groupedContinuingCosts as $cost)
                            @if ($cost['aclass'] == 1) {{-- CAPITAL OUTLAY--}}
                                <p style="padding-left: 10px; margin-top: -10px;">{{ $cost['is1'] }} <br>
                                <p style="padding-left: 10px; margin-top: -10px;">{{ $capitalOutlayLabel }}. CAPITAL OUTLAY <br>
                                    <span style="padding-left: 21px;"><b><i>{{ $cost['category_name'] }}</i></b></span><br>
                                    <span style="padding-left: 5px;">• <i>{{ $cost['item_name'] }}</i></span>
                                </p>
                            @elseif ($cost['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES (MOOE) --}}
                                <p style="padding-left: 10px; margin-top: -10px;">{{ $cost['is1'] }} <br>
                                <p style="padding-left: 10px; margin-top: -10px;">{{ $MOOELabel }}. MAINTENANCE AND OTHER OPERATING EXPENSES <br>
                                    <span style="padding-left: 21px;"><b><i>{{ $cost['category_name'] }}</i></b></span><br>
                                    <span style="padding-left: 5px;">• <i>{{ $cost['item_name'] }}</i></span>
                                </p>
                            @endif
                        @endforeach

                    </td>
                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                        <td>
                            <p></p>
                            @foreach($groupedContinuingCosts as $cost)
                                    @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY --}}
                                        <p style="padding-left: 10px; margin-top: -10px;"><br></p>
                                        <p style="margin-top: -10px;"><br>
                                            <span><b><i></i></b></span><br>
                                            <span style="text-align: center; display: block;">{{ $cost['quantities'][$year] ?? '' }}</span>
                                        </p>
                                        @php
                                            $totalCOQuantity[$year] = ($totalCOQuantity[$year] ?? 0) + ($cost['quantities'][$year] ?? 0);
                                        @endphp
                                    @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                        <p style="padding-left: 10px; margin-top: -10px;"><br></p>
                                        <p style="margin-top: -10px;"> <br>
                                            <span><b><i></i></b></span><br>
                                            <span style="text-align: center; display: block;">{{ $cost['quantities'][$year] ?? '' }}</span>
                                        </p>
                                        @php
                                            $totalMOOEQuantity[$year] = ($totalMOOEQuantity[$year] ?? 0) + ($cost['quantities'][$year] ?? 0);
                                        @endphp
                                    @endif
                            @endforeach
                        </td>
                        <td>
                            <p></p>
                            @foreach($groupedContinuingCosts as $cost)
                                    @if ($requirement['aclass'] == 1) {{-- CAPITAL OUTLAY --}}
                                        <p style="padding-left: 10px; margin-top: -10px;"><br></p>
                                        <p style="margin-top: -10px;"><br>
                                            <span><b><i></i></b></span><br>
                                            <span style="text-align: center; display: block;">
                                                {{ isset($cost['cost'][$year]) ? number_format($cost['cost'][$year], 2, '.', ',') : '' }}          
                                            </span>
                                        </p>
                                        @php
                                            $totalCOCost[$year] = ($totalCOCost[$year] ?? 0) + ($cost['cost'][$year] ?? 0);
                                        @endphp
                                    @elseif ($requirement['aclass'] == 2) {{-- MAINTENANCE AND OTHER OPERATING EXPENSES --}}
                                        <p style="padding-left: 10px; margin-top: -10px;"><br></p>
                                        <p style="margin-top: -10px;"> <br>
                                            <span><b><i></i></b></span><br>
                                            <span style="text-align: center; display: block;">
                                                {{ isset($cost['cost'][$year]) ? number_format($cost['cost'][$year], 2, '.', ',') : '' }}
                                            </span>
                                        </p>
                                        @php
                                            $totalMOOECost[$year] = ($totalMOOECost[$year] ?? 0) + ($cost['cost'][$year] ?? 0);
                                        @endphp
                                    @endif
                            @endforeach
                        </td>
                    @endforeach
                </tr>

                {{-- Totals row for Capital Outlay --}}
                <tr>
                    <td style="text-align: right;"><strong>Total CO</strong></td>
                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                        <td style="text-align: center;">
                            {{ $totalCOQuantity[$year] ?? '' }}
                        </td>
                        <td style="text-align: center;">
                            {{ isset($totalCOCost[$year]) ? number_format($totalCOCost[$year], 2, '.', ',') : '' }} 
                        </td>
                    @endforeach
                </tr>

                {{-- Totals row for MOOE --}}
                <tr>
                    <td style="text-align: right;"><strong>Total MOOE</strong></td>
                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                        <td style="text-align: center;">
                            {{ $totalMOOEQuantity[$year] ?? '' }}
                        </td>
                        <td style="text-align: center;">
                            {{ isset($totalMOOECost[$year]) ? number_format($totalMOOECost[$year], 2, '.', ',') : '' }}
                        </td>
                    @endforeach
                </tr>

                {{-- Grand Total row --}}
                <tr>
                    <td style="text-align: right;"><strong>TOTAL</strong></td>
                    @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                        <td style="text-align: center;">
                            @php
                                $totalQuantity[$year] = ($totalCOQuantity[$year] ?? 0) + ($totalMOOEQuantity[$year] ?? 0);
                                echo $totalQuantity[$year];
                            @endphp
                        </td>
                        <td style="text-align: center;">
                            @php
                                $totalCost[$year] = ($totalCOCost[$year] ?? 0) + ($totalMOOECost[$year] ?? 0);
                            @endphp
                            {{ isset($totalCost[$year]) ? number_format($totalCost[$year], 2, '.', ',') : '' }}
                        </td>
                    @endforeach
                </tr>

                <div style="page-break-after: always;"></div>
    
            </table>    
            <div style="margin-bottom: 21px"></div>
        </div>
    </div>
</body>
</html>