<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $header['title'] }}</title>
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
            font-size: 8px;
            font-style: italic;
        }
        .pagenum:before {
            content: "Page " counter(page) " of 1"; /* Set total page manually */
        }
        .header .logo {
            position: absolute;
            top: 3px;
            left: 99px;
        }
        .title {
            padding-left: 100px;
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
            font-family: Arial, Helvetica, sans-serif;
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
        table {
            width: 95%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-right: 0.1in;
            margin-left: 0.1in;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        colgroup col:nth-child(1),
        colgroup col:nth-child(2) {
            width: 30%;
        }
        colgroup col:nth-child(3),
        colgroup col:nth-child(4),
        colgroup col:nth-child(5) {
            width: 20%;
        }
    </style>
</head>
<body>
    {{-- Page Number --}}
    <div class="pagenum"></div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{ public_path('storage/assets/dict_logo.jpg') }}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3>{{ $header['cy'] }}</h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART IV. RESOURCE REQUIREMENTS</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol>
                <li><b>DEPLOYMENT OF ICT EQUIPMENT AND SERVICES</b>
                    <!-- Table starts here -->
                    <table>
                        <colgroup>
                            <col style="width: 30%;">
                            <col style="width: 20%;">
                            <col style="width: 20%;">
                            <col style="width: 20%;">
                            <col style="width: 20%;">
                        </colgroup>
                        <tr>
                            <th>I T E M 1 
                                (Allotment Class/ Object of Expenditures)</th>
                            <th>NAME OF OFFICE/ 
                                ORGANIZATIONAL UNITS</th>
                            <th colspan="3">PROPOSED NUMBER
                                OF UNITS</th>
                        </tr>
                        <tr>
                            <td><i>Examples</i></td>
                            <td></td>
                            @php
                                // Group the data by dst_year
                                $groupedByYear = $part4a['resourceRequirements']->groupBy('dst_year');
                            @endphp
                            <th>Year {{ $part4a['year1'] }}</th>
                            <th>Year {{ $part4a['year2'] }}</th>
                            <th>Year {{ $part4a['year3'] }}</th>
                        </tr>
                        @php
                            $CATEGORY = [
                                0 => '',
                                1 => 'Office Productivity',
                                2 => 'Continuing Costs'
                            ];
                        @endphp
                        @if ($part4a['resourceRequirements']->isNotEmpty())
                            <tr>
                                <td>1.<i>{{ $CATEGORY[$part4a['resourceRequirements']->first()->res_category] ?? '' }}</i></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endif
                        @foreach ($part4a['ictClass1'] as $class1)
                            <tr>
                                <td><i>A. {{ $class1->ict_aclass }}</i></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                        @foreach ($part4a['equipmentServices'] as $service)
                            <tr>
                                <td><b><i>{{ $service->ict_name }}</i></b></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                        @if ($part4a['resourceRequirements']->isNotEmpty())
                            <tr>
                                <td><ul><li><i>{{ $part4a['resourceRequirements']->first()->res_name ?? 'N/A' }}</i></li></ul></td>
                                <td><i>OSEC</i></td>
                                <td><i>
                                    @if ($groupedByYear->has($part4a['year1']))
                                        @foreach ($groupedByYear[$part4a['year1']] as $requirement)
                                            <div>
                                                <p>Quantity: {{ $requirement->dst_qty }}</p>
                                            </div>
                                        @endforeach
                                    @else
                                        <p>No data available for Year {{ $part4a['year1'] }}</p>
                                    @endif
                                </i></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><i>Regional Office I</i></td>
                                <td><i>
                                    @if ($groupedByYear->has($part4a['year1']))
                                        @foreach ($groupedByYear[$part4a['year1']] as $requirement)
                                            <div>
                                                <p>Quantity: {{ $requirement->dst_qty }}</p>
                                            </div>
                                        @endforeach
                                    @else
                                        <p>No data available for Year {{ $part4a['year1'] }}</p>
                                    @endif
                                </i></td>
                                <td></td>
                                <td></td>
                            </tr>
                            @foreach ($part4a['equipmentServices'] as $service)
                                <tr>
                                    <td><b><i>{{ $service->ict_name }}</i></b></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            @endforeach
                            <tr>
                                <td><ul><li><i>{{ $part4a['resourceRequirements']->first()->res_name ?? 'N/A' }}</i></li></ul></td>
                                <td><i>Monitoring Office</i></td>
                                <td><i>
                                    @if ($groupedByYear->has($part4a['year1']))
                                        @foreach ($groupedByYear[$part4a['year1']] as $requirement)
                                            <div>
                                                <p>Quantity: {{ $requirement->dst_qty }}</p>
                                            </div>
                                        @endforeach
                                    @else
                                        <p>No data available for Year {{ $part4a['year1'] }}</p>
                                    @endif
                                </i></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endif
                    </table>
                    <!-- Table ends here -->
                </li>
            </ol>
        </div>
    </div>
</body>
</html>
