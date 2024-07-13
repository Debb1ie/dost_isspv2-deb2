<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $data['title'] }} </title>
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

        /* Table styling */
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
        /* Column width styling */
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
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $data['cy'] }} </h3>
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
                                $groupedByYear = $resourceRequirements->groupBy('dst_year');
                            @endphp
                            <th>Year {{ $year1 }}</th>
                            <th>Year {{ $year2 }}</th>
                            <th>Year {{ $year3 }}</th>
                        </tr>
                        <tr>
                            <td>1.<i>
                                @php
                                $CATEGORY = [
                                    0 => '',
                                    1 => 'Office Productivity',
                                    2 => 'Continuing Costs'
                                ]
                                @endphp
                                {{ $CATEGORY[$resourceRequirements['res_category']] }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><i>A. {{ $ictClass1->ict_aclass }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><b><i>{{ $equipmentServices->ict_name }}</i></b></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><ul><li><i>{{ $resourceRequirements->res_name }}</i></li></ul></td>
                            <td><i>OSEC</i></td>
                            <td><i>
                                @if ($groupedByYear->has($year1))
                                @foreach ($groupedByYear[$year1] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year1 }}</p>
                                @endif
                            </i></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td><i>Regional Office I</i></td>
                            <td><i>
                                @if ($groupedByYear->has($year1))
                                @foreach ($groupedByYear[$year1] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year1 }}</p>
                                @endif
                            </i></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><b><i>{{ $equipmentServices->ict_name }}</i></b></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>      
                        <tr>
                            <td><ul><li><i> {{ $resourceRequirements->res_name }}</i></li></ul></td>
                            <td><i>Monitoring Office</i></td>
                            <td><i>
                                @if ($groupedByYear->has($year1))
                                @foreach ($groupedByYear[$year1] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year1 }}</p>
                                @endif    
                            </i></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><b><i>{{ $equipmentServices->ict_name }}</i></b></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr> 
                        <tr>
                            <td><ul><li><i>{{ $resourceRequirements->res_name }}</i></li></ul></td>
                            <td><i>OSEC</i></td>
                            <td><i>
                                @if ($groupedByYear->has($year1))
                                @foreach ($groupedByYear[$year1] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year1 }}</p>
                                @endif
                            </i></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><i>B. {{ $ictClass2->ict_aclass }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><b><i>{{ $equipmentServices->ict_name }}</i></b></td>
                            <td></td>
                            <td><i>
                                @if ($groupedByYear->has($year1))
                                @foreach ($groupedByYear[$year1] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year1 }}</p>
                                @endif
                            </i></td>
                            <td><i>
                                @if ($groupedByYear->has($year2))
                                @foreach ($groupedByYear[$year2] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year2 }}</p>
                                @endif
                            </i></td>
                            <td><i>
                                @if ($groupedByYear->has($year3))
                                @foreach ($groupedByYear[$year3] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year3 }}</p>
                                @endif</i></td>
                        </tr>
                        
                        <tr>
                            <td>2.<i>
                                @php
                                $CATEGORY = [
                                    0 => '',
                                    1 => 'Internal ICT Projects',
                                    2 => 'GIA Projects',
                                    3 => 'Cross-Agency Projects'
                                ]
                                @endphp
                                {{ $CATEGORY[$equipmentServices['ict_category']] }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><i>A. {{ $ictClass1->ict_aclass }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><b><i>{{ $equipmentServices->ict_name }}</i></b></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><ul><li><i>{{ $resourceRequirements->res_name }}</i></li></ul></td>
                            <td><i></i></td>
                            <td><i>
                                @if ($groupedByYear->has($year1))
                                @foreach ($groupedByYear[$year1] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year1 }}</p>
                                @endif    
                            </i></td>
                            <td><i>
                                @if ($groupedByYear->has($year2))
                                @foreach ($groupedByYear[$year2] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year2 }}</p>
                                @endif    
                            </i></td>
                            <td><i>
                                @if ($groupedByYear->has($year3))
                                @foreach ($groupedByYear[$year3] as $requirement)
                                    <div>
                                        <p>Quantity: {{ $requirement->dst_qty }}</p>
                                    </div>
                                @endforeach
                                @else
                                    <p>No data available for Year {{ $year3 }}</p>
                                @endif    
                            </i></td>
                        </tr>
                        <tr>
                            <td><b><i>{{ $equipmentServices->ict_name }}</i></b></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>      
                        <tr>
                            <td><i>B. {{ $ictClass2->ict_aclass }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><b><i>{{ $equipmentServices->ict_name }}</i></b></td>
                            <td></td>
                            <td><i></i></td>
                            <td><i></i></td>
                            <td><i></i></td>
                        </tr>
                        <tr>
                            <td>3.<i>
                                @php
                                $CATEGORY = [
                                    0 => '',
                                    1 => 'Internal ICT Projects',
                                    2 => 'GIA Projects',
                                    3 => 'Cross-Agency Projects'
                                ]
                                @endphp
                                {{ $CATEGORY[$equipmentServices['ict_category']] }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><i>A. {{ $ictClass1->ict_aclass }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><i>B. {{ $ictClass2->ict_aclass }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>4.<i>
                                @php
                                $CATEGORY = [
                                    0 => '',
                                    1 => 'Office Productivity',
                                    2 => 'Continuing Costs'
                                ]
                                @endphp
                                {{ $CATEGORY[$resourceRequirements['res_category']] }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    
                    </table>
                    <!-- Table ends here -->
                </li>
            </ol>
        </div>
    </div>
</body>
</html>
