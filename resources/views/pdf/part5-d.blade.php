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

        table colgroup col:first-child {
            width: 30%; 
        }
        table colgroup col:nth-child(n+2):nth-child(-n+6) {
            width: calc(70% / 6);
        }
    </style>
</head>
    {{-- Page Number --}}
    @php
        $pageCount = $pageCount ?? 1; // Initialize if not set
        $pages = $pages ?? 1; // Initialize pages if not set
    @endphp
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>

    {{-- Header --}}
    <div class="header">
        <div class="logo">
            @include('pdf.logo')
        </div>
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3>{{ $header['cy'] }}</h3>
        </div>
    </div>
    <hr>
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
                <li><b>YEAR 1 COST BREAKDOWN</b>
                    @php
                        // Initialize and group Office Productivity
                        $groupedOfficeProductivity = [];
                        foreach ($part5d['resourceRequirements']['officeProductivity'] as $requirement) {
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

                        // Initialize and group Internal ICT Projects
                        $groupedInternalICTProjects = [];
                        foreach ($part5d['equipmentServices']['internalICTProjects'] as $project) {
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

                        // Initialize and group Cross Agency ICT Projects
                        $groupedCrossAgencyICTProjects = [];
                        foreach ($part5d['equipmentServices']['crossAgencyICTProjects'] as $proj) {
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

                        // Initialize and group Continuing Costs
                        $groupedContinuingCosts = [];
                        foreach ($part5d['resourceRequirements']['continuingCosts'] as $cost) {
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
                        // Determine the first year
                        $firstYear = $header['yearStart'];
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
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <th style="text-align: center;">OFFICE PRODUCTIVITY</th>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <th style="text-align: center;">{{ $internalICTProject['prj_name'] }}</th>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <th style="text-align: center;">{{ $crossAgencyICTProject['prj_name'] }}</th>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <th style="text-align: center;">CONTINUING COSTS</th>
                                    @endif
                                </tr>
                            </thead>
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
                                <tr>
                                    <td><i>1. ICT Machinery and Equipment</i></td>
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

                                <tr>
                                    <td><i>Desktops</i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        @foreach($groupedOfficeProductivity as $requirement)
                                            @if ($requirement['aclass'] == 1 && $requirement['item_id'] == 1 )
                                                <td style="text-align: center;">{{ isset($requirement['cost'][$firstYear]) ? number_format($requirement['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            @if ($internalICTProject['aclass'] == 1 && $internalICTProject['item_id'] == 1)
                                                <td style="text-align: center;">{{ isset($internalICTProject['cost'][$firstYear]) ? number_format($internalICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            @if ($crossAgencyICTProject['aclass'] == 1 && $crossAgencyICTProject['item_id'] == 1)
                                                <td style="text-align: center;">{{ isset($crossAgencyICTProject['cost'][$firstYear]) ? number_format($crossAgencyICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        @foreach($groupedContinuingCosts as $cost)
                                            @if ($cost['aclass'] == 1 && $cost['item_id'] == 1 )
                                                <td style="text-align: center;">{{ isset($cost['cost'][$firstYear]) ? number_format($cost['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @endif
                                        @endforeach
                                    @endif
                                </tr>

                        
                                <tr>
                                    <td><i>2. Printing Equipment</i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <th></th>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <th></th>
                                    @endif
                                </tr>
                                <tr>
                                    <td><i>Heavy Duty Printer</i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        @foreach($groupedOfficeProductivity as $requirement)
                                            @if ($requirement['aclass'] == 1 && $requirement['item_id'] == 2 )
                                                <td style="text-align: center;">{{ isset($requirement['cost'][$firstYear]) ? number_format($requirement['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            @if ($internalICTProject['aclass'] == 1 && $internalICTProject['item_id'] == 2)
                                                <td style="text-align: center;">{{ isset($internalICTProject['cost'][$firstYear]) ? number_format($internalICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            @if ($crossAgencyICTProject['aclass'] == 1 && $crossAgencyICTProject['item_id'] == 2)
                                                <td style="text-align: center;">{{ isset($crossAgencyICTProject['cost'][$firstYear]) ? number_format($crossAgencyICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        @foreach($groupedContinuingCosts as $cost)
                                            @if ($cost['aclass'] == 1 && $cost['item_id'] == 2 )
                                                <td style="text-align: center;">{{ isset($cost['cost'][$firstYear]) ? number_format($cost['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @endif
                                        @endforeach
                                    @endif
                                </tr>
                                <tr>
                                    <td><i>3. Software</i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <th></th>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <th></th>
                                    @endif
                                </tr>
                                <tr>
                                    <td><i><b>MOOE</b></i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <th></th>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <th></th>
                                    @endif
                                </tr>
                                <tr>
                                    <td><i>1. Professional Services</i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <th></th>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <th></th>
                                    @endif
                                </tr>
                                <tr>
                                    <td><i>Office Productivity Tool</i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        @foreach($groupedOfficeProductivity as $requirement)
                                            @if ($requirement['aclass'] == 2 && $requirement['item_id'] == 3 )
                                                <td style="text-align: center;">{{ isset($requirement['cost'][$firstYear]) ? number_format($requirement['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            @if ($internalICTProject['aclass'] == 2 && $internalICTProject['item_id'] == 3)
                                                <td style="text-align: center;">{{ isset($internalICTProject['cost'][$firstYear]) ? number_format($internalICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            @if ($crossAgencyICTProject['aclass'] == 2 && $crossAgencyICTProject['item_id'] == 3)
                                                <td style="text-align: center;">{{ isset($crossAgencyICTProject['cost'][$firstYear]) ? number_format($crossAgencyICTProject['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        @foreach($groupedContinuingCosts as $cost)
                                            @if ($cost['aclass'] == 2 && $cost['item_id'] == 3 )
                                                <td style="text-align: center;">{{ isset($cost['cost'][$firstYear]) ? number_format($cost['cost'][$firstYear], 2, '.', ',') : '' }}</td>
                                            @endif
                                        @endforeach
                                    @endif
                                </tr>
                                
                                <tr>
                                    <td><i>2. Training</i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <th></th>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <th></th>
                                    @endif
                                </tr>
                                <tr>
                                    <td><i>3. Communication Expenses</i></td>
                                    @php
                                        $hasOfficeProductivity = !empty($groupedOfficeProductivity);
                                        $hasContinuingCosts = !empty($groupedContinuingCosts);
                                        $hasInternalICTProjects = !empty($groupedInternalICTProjects);
                                        $hasCrossAgencyProjects = !empty($groupedCrossAgencyICTProjects);
                                    @endphp

                                    @if($hasOfficeProductivity)
                                        <th></th>
                                    @endif

                                    @if($hasInternalICTProjects)
                                        @foreach($groupedInternalICTProjects as $internalICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasCrossAgencyProjects)
                                        @foreach($groupedCrossAgencyICTProjects as $crossAgencyICTProject)
                                            <th></th>
                                        @endforeach
                                    @endif

                                    @if($hasContinuingCosts)
                                        <th></th>
                                    @endif
                                </tr>
                            </tbody>
                        </table>
                        @if(!$loop->last)
                            <!-- Page break after each table, except the last one -->
                            <div style="page-break-after: always;"></div>
                        @endif
                    @endforeach
                </li>
            </ol>
        </div>
    </div>
</body>
</html>
