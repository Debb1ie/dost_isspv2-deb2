<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        body {
            margin: 16px;
        }
        .page-break {
            page-break-after: always;
        }
        .pagenum {
            position: absolute;
            bottom: 2px;
            right: 50px;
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
        .header .title {
            line-height: 0.2;
            text-align: center;
        }
        .title h2 {
            font-size: 16px;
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
        ol {
            counter-reset: section;
            list-style-type: none;
        }
        ol > li {
            margin-top: 10px;
            counter-increment: section;
        }
        ol > li:before {
            margin-right: 20px;
            content: counter(section, upper-alpha) ". ";
            font-weight: bold;
        }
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
            font-size: 10px;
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

        /* Table styling */
        table {
            width: 95%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-left: 15px;
            table-layout: fixed; 
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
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

        @php
            // Determine the first year
            $firstYear = $header['yearStart'];
        @endphp
        <div class="message-body">
                <p style="margin-left: 30px; margin-top: 20px;"><b>D.   YEAR {{$firstYear}} COST BREAKDOWN</b></p>
                    @php
                        // Initialize and group Office Productivity
                        $groupedOfficeProductivity = [];
                        foreach ($part5d['resourceRequirements']['officeProductivity'] as $requirement) {
                            if ($requirement->dst_year == $firstYear) { // Filter by first year
                                $groupedOfficeProductivity[$requirement->res_id] = [
                                    'name' => $requirement->res_name,
                                    'ofc_id' => $requirement->res_ofc_id,
                                    'office' => $requirement->ofc_name,
                                    'quantities' => $requirement->dst_year ? [$requirement->dst_year => $requirement->total_qty] : [],
                                    'cost' => $requirement->dst_year ? [$requirement->dst_year => $requirement->total_cost] : [],
                                    'aclass' => $requirement->res_aclass,
                                    'category_name' => $requirement->cat_name,
                                    'item_name' => $requirement->itm_name,
                                    'item_id' => $requirement->itm_id,
                                    'category' => $requirement->res_category
                                ];
                            }
                        }

                        // Initialize and group Internal ICT Projects
                        $groupedInternalICTProjects = [];
                        foreach ($part5d['equipmentServices']['internalICTProjects'] as $project) {
                            if ($project->dst_year == $firstYear) {
                                $groupedInternalICTProjects[$project->dst_ict_id] = [
                                    'name' => $project->ict_name,
                                    'ofc_id' => $project->ofc_id,
                                    'office' => $project->ofc_name,
                                    'quantities' => $project->dst_year ? [$project->dst_year => $project->total_qty] : [],
                                    'cost' => $project->dst_year ? [$project->dst_year => $project->total_cost] : [],
                                    'aclass' => $project->ict_aclass,
                                    'category_name' => $project->cat_name,
                                    'item_name' => $project->itm_name,
                                    'item_id' => $project->itm_id,
                                    'category' => $project->ict_category,
                                    'prj_name' => $project->prj_name
                                ];
                            }
                        }

                        // Initialize and group Cross Agency ICT Projects
                        $groupedCrossAgencyICTProjects = [];
                        foreach ($part5d['equipmentServices']['crossAgencyICTProjects'] as $proj) {
                            if ($proj->dst_year == $firstYear) {
                                $groupedCrossAgencyICTProjects[$proj->dst_ict_id] = [
                                    'name' => $proj->ict_name,
                                    'ofc_id' => $proj->ofc_id,
                                    'office' => $proj->ofc_name,
                                    'quantities' => $proj->dst_year ? [$proj->dst_year => $proj->total_qty] : [],
                                    'cost' => $proj->dst_year ? [$proj->dst_year => $proj->total_cost] : [],
                                    'aclass' => $proj->ict_aclass,
                                    'category_name' => $proj->cat_name,
                                    'item_name' => $proj->itm_name,
                                    'item_id' => $proj->itm_id,
                                    'category' => $proj->ict_category,
                                    'prj_name' => $proj->prj_name
                                ];
                            }
                        }

                        // Initialize and group Continuing Costs
                        $groupedContinuingCosts = [];
                        foreach ($part5d['resourceRequirements']['continuingCosts'] as $cost) {
                            if ($cost->dst_year == $firstYear) {
                                $groupedContinuingCosts[$cost->res_id] = [
                                    'name' => $cost->res_name,
                                    'ofc_id' => $cost->res_ofc_id,
                                    'office' => $cost->ofc_name,
                                    'quantities' => $cost->dst_year ? [$cost->dst_year => $cost->total_qty] : [],
                                    'cost' => $cost->dst_year ? [$cost->dst_year => $cost->total_cost] : [],
                                    'aclass' => $cost->res_aclass,
                                    'category_name' => $cost->cat_name,
                                    'item_name' => $cost->itm_name,
                                    'item_id' => $cost->itm_id,
                                    'is1' => $cost->res_ict_ongoing
                                ];
                            }
                        }

                        // Determine dynamic columns
                        $dynamicColumns = array_merge(
                            array_keys($groupedOfficeProductivity),
                            array_keys($groupedInternalICTProjects),
                            array_keys($groupedCrossAgencyICTProjects),
                            array_keys($groupedContinuingCosts)
                        );

                        // Chunk dynamic columns
                        $columnChunks = array_chunk($dynamicColumns, 6);
                    @endphp

                    @php
                        $maxColumnsPerPage = 7;
                        $currentColumnCount = 0; // Counter for the current number of columns
                    @endphp

                    @foreach($columnChunks as $chunkIndex => $columnChunk)
                        <table>
                            <colgroup>
                                <col style="width: 40%;"> <!-- First column width -->
                                @foreach($columnChunk as $column)
                                    <col style="width: calc(60% / 6);"> <!-- Dynamic column width -->
                                @endforeach
                            </colgroup>

                            <thead>
                                <tr>
                                    <th style="text-align: center;">DETAILED COST ITEMS</th> <!-- First column always present -->
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);

                                        $maxCount = 1;
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <th style="text-align: center;">OFFICE PRODUCTIVITY</th>
                                        @php
                                            $maxCount++;
                                        @endphp
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <th style="text-align: center;">{{ $internalICTProject['prj_name'] }}</th>
                                            @php
                                                $maxCount++;
                                            @endphp
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <th style="text-align: center;">{{ $crossAgencyICTProject['prj_name'] }}</th>
                                            @php
                                                $maxCount++;
                                            @endphp
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <th style="text-align: center;">CONTINUING COSTS</th>
                                        @php
                                            $maxCount++;
                                        @endphp
                                    @endif
                                </tr>
                            </thead>
                            @php
                                $totalOPCost = []; // Total Office Productivity Cost
                                $totalIPCost = []; // Total Internal ICT Projects Cost
                                $totalCPCost = []; // Total Cross Agency Projects Cost
                                $totalCOCost = []; // Total Continuing Costs Cost
                                $totalCost = []; // Overall Cost
                            @endphp

                            <tbody>
                                <tr>
                                    <td><i><b>CAPITAL OUTLAY</b></i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <td></td>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <td></td>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <td></td>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <td></td>
                                    @endif
                                </tr>

                                @php
                                    $counter_co = 1;
                                @endphp

                                @php
                                    $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                    $hasContinuingCosts = !empty($groupedContinuingCosts);
                                    $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                    $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                @endphp

                                @foreach($groupedOfficeProductivity as $requirement)
                                        @if ($requirement['aclass'] == 1) {{-- Capital Outlay --}}
                                            <tr>
                                                <td style="padding-left: 20px;"><i>{{ $counter_co++ . '. ' . $requirement['category_name'] }}</i></td>

                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td style="padding-left: 25px;"><i> {{ $requirement['item_name'] }}</i></td>

                                                @if($hasOfficeProductivity)
                                                    <td style="text-align: center">{{ isset($requirement['cost'][$firstYear]) ? number_format($requirement['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                                    @php
                                                        $totalOPCost[$firstYear] = ($totalOPCost[$firstYear] ?? 0) + ($requirement['cost'][$firstYear] ?? 0);
                                                    @endphp
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                @endforeach

                                @foreach($groupedInternalICTProjects as $internalICTProject)
                                        @if ($internalICTProject['aclass'] == 1) {{-- Capital Outlay --}}
                                            <tr>
                                                <td style="padding-left: 20px;"><i>{{ $counter_co++ . '. ' . $internalICTProject['category_name'] }}</i></td>
                                                
                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td style="padding-left: 25px;"><i>{{ $internalICTProject['item_name'] }}</i></td> 

                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        @if ($internalICTProject['aclass'] == 1)
                                                            <td style="text-align: center">{{ isset($internalICTProject['cost'][$firstYear]) ? number_format($internalICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                                            @php
                                                                $totalIPCost[$firstYear] = ($totalIPCost[$firstYear] ?? 0) + ($internalICTProject['cost'][$firstYear] ?? 0);
                                                            @endphp
                                                        @else
                                                            <td></td>
                                                        @endif
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                @endforeach

                                @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                        @if ($crossAgencyICTProject['aclass'] == 1) {{-- Capital Outlay --}}
                                            <tr>
                                                <td style="padding-left: 20px;"><i>{{ $counter_co++ . '. ' . $crossAgencyICTProject['category_name'] }}</i></td>

                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td style="padding-left: 25px;"><i>{{ $crossAgencyICTProject['item_name'] }}</i></td>
                                                
                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        @if ($crossAgencyICTProject['aclass'] == 1)
                                                            <td style="text-align: center">{{ isset($crossAgencyICTProject['cost'][$firstYear]) ? number_format($crossAgencyICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                                            @php
                                                                $totalCPCost[$firstYear] = ($totalCPCost[$firstYear] ?? 0) + ($crossAgencyICTProject['cost'][$firstYear] ?? 0);
                                                            @endphp
                                                        @else
                                                            <td></td>
                                                        @endif
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                @endforeach

                                @foreach($groupedContinuingCosts as $cost)
                                    @if ($cost['aclass'] == 1) {{-- Capital Outlay --}}
                                        <tr>
                                            <td style="padding-left: 20px;"><i>{{ $counter_co++ . '. ' . $cost['category_name'] }}</i></td>

                                            @if($hasOfficeProductivity)
                                                <td></td>
                                            @endif

                                            @if($hasInternalICTProjects)
                                                @foreach($groupedInternalICTProjects as $internalICTProject)
                                                    <td></td>
                                                @endforeach
                                            @endif

                                            @if($hasCrossAgencyProjects)
                                                @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                    <td></td>
                                                @endforeach
                                            @endif

                                            @if($hasContinuingCosts)
                                                <td></td>
                                            @endif
            
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 25px;"><i>{{ $cost['item_name'] }}</i></td> 

                                            @if($hasOfficeProductivity)
                                                <td></td>
                                            @endif

                                            @if($hasInternalICTProjects)
                                                @foreach($groupedInternalICTProjects as $internalICTProject)
                                                    <td></td>
                                                @endforeach
                                            @endif

                                            @if($hasCrossAgencyProjects)
                                                @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                    <td></td>
                                                @endforeach
                                            @endif

                                            @if($hasContinuingCosts)
                                                <td style="text-align: center">{{ isset($cost['cost'][$firstYear]) ? number_format($cost['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                                @php
                                                    $totalCOCost[$firstYear] = ($totalCOCost[$firstYear] ?? 0) + ($cost['cost'][$firstYear] ?? 0);
                                                @endphp
                                            @endif
                                        </tr>
                                    @endif
                                @endforeach

                                <tr>
                                    <td><i><b>MOOE</b></i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <td></td>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <td></td>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <td></td>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <td></td>
                                    @endif
                                </tr>

                                @php
                                    $counter_mooe = 1;
                                @endphp


                                @php
                                    $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                    $hasContinuingCosts = !empty($groupedContinuingCosts);
                                    $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                    $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                @endphp

                                @foreach($groupedOfficeProductivity as $requirement)
                                        @if ($requirement['aclass'] == 2) {{-- MOOE --}}
                                            <tr>
                                                <td style="padding-left: 20px;"><i>{{ $counter_mooe++ . '. ' . $requirement['category_name'] }}</i></td>

                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td style="padding-left: 25px;"><i> {{ $requirement['item_name'] }}</i></td>

                                                @if($hasOfficeProductivity)
                                                    <td style="text-align: center">{{ isset($requirement['cost'][$firstYear]) ? number_format($requirement['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                                    @php
                                                        $totalOPCost[$firstYear] = ($totalOPCost[$firstYear] ?? 0) + ($requirement['cost'][$firstYear] ?? 0);
                                                    @endphp
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                @endforeach

                                @foreach($groupedInternalICTProjects as $internalICTProject)
                                        @if ($internalICTProject['aclass'] == 2) {{-- MOOE --}}
                                            <tr>
                                                <td style="padding-left: 20px;"><i>{{ $counter_mooe++ . '. ' . $internalICTProject['category_name'] }}</i></td>
                                                
                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td style="padding-left: 25px;"><i>{{ $internalICTProject['item_name'] }}</i></td> 

                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        @if ($internalICTProject['aclass'] == 2) 
                                                            <td style="text-align: center">{{ isset($internalICTProject['cost'][$firstYear]) ? number_format($internalICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                                            @php
                                                                $totalIPCost[$firstYear] = ($totalIPCost[$firstYear] ?? 0) + ($internalICTProject['cost'][$firstYear] ?? 0);
                                                            @endphp
                                                        @else
                                                            <td></td>
                                                        @endif
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                @endforeach

                                @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                        @if ($crossAgencyICTProject['aclass'] == 2) {{-- MOOE --}}
                                            <tr>
                                                <td style="padding-left: 20px;"><i>{{ $counter_mooe++ . '. ' . $crossAgencyICTProject['category_name'] }}</i></td>

                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td style="padding-left: 25px;"><i>{{ $crossAgencyICTProject['item_name'] }}</i></td>
                                                
                                                @if($hasOfficeProductivity)
                                                    <td></td>
                                                @endif

                                                @if($hasInternalICTProjects)
                                                    @foreach($groupedInternalICTProjects as $internalICTProject)
                                                        <td></td>
                                                    @endforeach
                                                @endif

                                                @if($hasCrossAgencyProjects)
                                                    @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                        @if ($crossAgencyICTProject['aclass'] == 2)
                                                            <td style="text-align: center">{{ isset($crossAgencyICTProject['cost'][$firstYear]) ? number_format($crossAgencyICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                                            @php
                                                                $totalCPCost[$firstYear] = ($totalCPCost[$firstYear] ?? 0) + ($crossAgencyICTProject['cost'][$firstYear] ?? 0);
                                                            @endphp
                                                        @else
                                                            <td></td>
                                                        @endif
                                                    @endforeach
                                                @endif

                                                @if($hasContinuingCosts)
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                @endforeach

                                @foreach($groupedContinuingCosts as $cost)
                                    @if ($cost['aclass'] == 2) {{-- MOOE --}}
                                        <tr>
                                            <td style="padding-left: 20px;"><i>{{ $counter_mooe++ . '. ' . $cost['category_name'] }}</i></td>

                                            @if($hasOfficeProductivity)
                                                <td></td>
                                            @endif

                                            @if($hasInternalICTProjects)
                                                @foreach($groupedInternalICTProjects as $internalICTProject)
                                                    <td></td>
                                                @endforeach
                                            @endif

                                            @if($hasCrossAgencyProjects)
                                                @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                    <td></td>
                                                @endforeach
                                            @endif

                                            @if($hasContinuingCosts)
                                                <td></td>
                                            @endif
            
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 25px;"><i>{{ $cost['item_name'] }}</i></td> 

                                            @if($hasOfficeProductivity)
                                                <td></td>
                                            @endif

                                            @if($hasInternalICTProjects)
                                                @foreach($groupedInternalICTProjects as $internalICTProject)
                                                    <td></td>
                                                @endforeach
                                            @endif

                                            @if($hasCrossAgencyProjects)
                                                @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                                    <td></td>
                                                @endforeach
                                            @endif

                                            @if($hasContinuingCosts)
                                                <td style="text-align: center">{{ isset($cost['cost'][$firstYear]) ? number_format($cost['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                                @php
                                                    $totalCOCost[$firstYear] = ($totalCOCost[$firstYear] ?? 0) + ($cost['cost'][$firstYear] ?? 0);
                                                @endphp
                                            @endif
                                        </tr>
                
                                    @endif
                                @endforeach

                                {{-- <tr>
                                    <td style="text-align:right;"><b>TOTAL COST</b></td> 

                                    @if($hasOfficeProductivity)
                                        <td>{{ isset($totalOPCost[$firstYear]) ? number_format($totalOPCost[$firstYear], 2, '.', ',') : '' }}</td>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <td>{{ isset($totalIPCost[$firstYear]) ? number_format($totalIPCost[$firstYear], 2, '.', ',') : '' }}</td>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <td>{{ isset($totalCPCost[$firstYear]) ? number_format($totalCPCost[$firstYear], 2, '.', ',') : '' }}</td>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <td style="text-align: center">{{ isset($totalCOCost[$firstYear]) ? number_format($totalCOCost[$firstYear], 2, '.', ',') : '' }}</td>
                                    @endif
                                </tr> --}}
                            </tbody>
                        </table>
                        @if($maxCount >= 6)
                            <!-- Page break after each table, except the last one -->
                            <div style="page-break-after: always;"></div>
                        @endif
                        @php
                            echo $maxCount;
                        @endphp
                        
                    @endforeach    
  
        </div>
    </div>
   
</body>
</html>
