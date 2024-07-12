<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $header['title'] }} </title>
    <style>
        /* *{
            border: 1px solid red;
        } */
        body{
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
            content: "Page " counter(page) " of "; /* Set total page manually */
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
        ol.A {
            counter-reset: section;
            list-style-type: none;
        }
        ol.B {
            counter-reset: section 1;
            list-style-type: none;
        }
        ol.C {
            counter-reset: section 2;
            list-style-type: none;
        }
        ol.D {
            counter-reset: section 3;
            list-style-type: none;
        }
        ol.E {
            counter-reset: section 4;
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
        .indent-100 {
            margin-left: 1in;
        }
        .table-3c td {
            line-height: .8;         
            padding-right: 15px;
        }
        .chart {
            position: absolute;
            left: 175px;
            max-height: 420px;
            max-width: 720px;
            width: auto; 
            height: auto;
        }

        /* Table Formatting */
        .table-plain {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5;
            border-collapse: collapse;
            margin-left: 75px;
        }
        .table-plain th, .table-plain td{
            vertical-align: middle;
            border: 1px solid #707070;
            margin: 0;
            padding: 0 10px;
        }
        .part2  th {
            text-align: left;
            width: 89px;
            height: 25px;
        }
        .part2 td {
            width: 480px;
        }
        .part5 th {
            text-align: center;
            height: 25px;
        }
        .greyed {
            background: #b3b3b3;
        }

    </style>

</head>
<body>

    {{-- PART 1-A --}}
    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART I. ORGANIZATIONAL PROFILE</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="A">
                <li><b>DEPARTMENT / AGENCY VISION / MISSION STATEMENT</b>
                    <ol>
                        <li>Mandate
                            <ul style="margin-left: 20px;">
                                <li>
                                    <div>
                                        Legal Basis
                                        <p class="no-margin">
                                            {{ $agency_profile->legal ?? ''}}
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <div>
                                        Functions
                                        <p class="no-margin">
                                            {{ $agency_profile->function ?? ''}}
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li>
                            Vision Statement
                            <div>
                                <p class="indent-75 no-margin">
                                    {{ $agency_profile->vision ?? ''}}
                                </p>
                            </div>
                        </li>
                        <li>
                            Mission Statement
                            <div class="indent-75">
                                <p class="no-margin">
                                    {{ $agency_profile->mission ?? ''}}
                                </p>
                                
                            </div>
                        </li>
                        <li>Major Final Outputs</li>
                        <div>
                            <table class="table-3c indent-50">
                                @php $counter = 1; @endphp
                                    @foreach ($mfo as $item)
                                        <tr>
                                            <td>MFO {{ $counter++ }}</td>
                                            <td>:</td>
                                            <td>{{ $item->mfo }}</td>
                                        </tr>
                                    @endforeach
                            </table>
                        </div>
                    </ol>
                </li>
            </ol>
        </div>
    </div>

    
    {{-- PART 1-B --}}
    <div class="page-break"></div>

    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART I. ORGANIZATIONAL PROFILE</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="B">
                <li><b>DEPARTMENT / AGENCY PROFILE</b>
                    <ol>
                        <li>{{ $part1b->isp_fname . ' ' . $part1b->isp_mi . ' ' . $part1b->isp_lname . ($part1b->isp_sfx ? $part1b->isp_sfx : '' ) }}
                            <ul style="margin-left: 20px;">
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->isp_position }}
                                    </div>
                                </li>
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->isp_office }}
                                    </div>
                                </li>
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->isp_email }}
                                    </div>
                                </li>
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->isp_contact }}
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li>Current Annual ICT Budget
                            <ul style="margin-left: 20px;">
                                <li class="no-margin">
                                    <div>
                                        Other Sources of Funds
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li>Organizational Structure
                            <ul style="margin-left: 20px;">
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->total_employee ?? 0}} Total Employees
                                    </div>
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->regional ?? 0}} Regional/Extension Offices
                                    </div>
                                </li>
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->provincial ?? 0}} Provincial Offices
                                    </div>
                                </li>
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->other_offices ?? 0}} Other Offices
                                    </div>
                                </li>
                            </ul>
                        </li>
                    </ol>
                </li>
            </ol>
        </div>
    </div>

    
    {{-- PART 1-C --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART I. ORGANIZATIONAL PROFILE</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="C">
                <li>
                    <b>THE DEPARTMENT/ AGENCY AND ITS ENVIRONMENT (FUNCTIONAL INTERFACE CHART)</b>
                </li>
            </ol>
            @if ($part1c)
                <img class="chart" src="{{public_path('storage/file_uploads/' . $part1c->func_chart)}}" alt="Functional Interface Chart">
                <div style="margin-bottom: 450px"></div>
            @endif
        </div>
    </div>
    

    {{-- PART 1-D --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART I. ORGANIZATIONAL PROFILE</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="D">
                <li>
                    <b>PRESENT ICT SITUATION (STRATEGIC CHALLENGES)</b>
                </li>
            </ol>
            <div class="indent-100" style="margin-bottom: 50px; padding-right: 40px; text-align: justify;">
                @php echo $part1d->ict_situation ?? '' @endphp
            </div>
            <div></div>
        </div>
    </div>


    {{-- PART 1-E --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART I. ORGANIZATIONAL PROFILE</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="E">
                <li>
                    <b>STRATEGIC CONCERNS FOR ICT USE</b>
                </li>
            </ol>
            <table class="table-plain">
                <tr>
                    <th style="width: 141px;">MAJOR FINAL OUTPUT/ ORGANIZATIONAL OUTCOME</th>
                    <th style="width: 176px;">CRITICAL MANAGEMENT/OPERATING/ BUSINESS SYSTEMS</th>
                    <th style="width: 162px;">PROBLEMS</th>
                    <th style="width: 172px;">INTENDED USE OF ICT</th>
                </tr>
                @foreach ($part1e as $item)
                    <tr>
                        <td>{{ $item['mfo'] }}</td>
                        <td>{{ $item['operation'] }}</td>
                        <td>
                            <ul>
                                @foreach ($item['concerns'] as $concern)
                                    <li> {{ $concern }} </li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ($item['ict_use'] as $ict)
                                    <li> {{ $ict }} </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endforeach
            </table>
            <div style="margin-bottom: 50px"></div>
        </div>
    </div>


    {{-- PART 2-A --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="A">
                <li>
                    <b>CONCEPTUAL FRAMEWORK FOR INFORMATION SYSTEMS (DIAGRAM OF IS INTERFACE)</b>
                </li>
            </ol>
            @if ($part2a)
                <img class="chart" src="{{public_path('storage/file_uploads/' . $part2a->isdiagram)}}" alt="IS Interface Diagram">
                <div style="margin-bottom: 450px"></div>
            @endif
        </div>
    </div>


    {{-- PART 2-B --}}
    <div class="page-break"></div>
    @if (count($part2b) == 0)
        {{-- Page Number --}}
        <div class="pagenum">{{ $pages }}</div>
        {{-- Header --}}
        <div class="header">
            <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
            <div class="title">
                <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
                <h3> {{ $header['cy'] }} </h3>
            </div>
        </div>
        <hr>

        {{-- Body --}}
        <div class="container">
            {{-- Subtitle --}}
            <div class="subtitle-container">
                <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
            </div>
            {{-- Content --}}
            <div class="message-body">
                <ol class="B">
                    <li>
                        <b>DETAILED DESCRIPTION OF PROPOSED INFORMATION SYSTEMS</b>
                    </li>
                </ol>
                <table class="table-plain part2">
                    <tr>
                        <th colspan="2" style="height: 40px">NAME OF INFORMATION SYSTEM/ SUB-SYSTEM</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 95px">DESCRIPTION</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2">STATUS</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" >DEVELOPMENT STRATEGY</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" >COMPUTING SCHEME</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th rowspan="2">USERS</th>
                        <th>INTERNAL</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th>EXTERNAL</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 32px">SYSTEM OWNER</th>
                        <td></td>
                    </tr>
                </table>
                <div style="margin-bottom: 50px"></div>
            </div>
        </div>        
    @else
        @foreach ($part2b as $item)
            @if (!($loop->first))
                <div class="page-break"></div>
            @endif
            {{-- Page Number --}}
            <div class="pagenum">{{ $pages }}</div>
            {{-- Header --}}
            <div class="header">
                <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
                <div class="title">
                    <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
                    <h3> {{ $header['cy'] }} </h3>
                </div>
            </div>
            <hr>

            {{-- Body --}}
            <div class="container">
                {{-- Subtitle --}}
                <div class="subtitle-container">
                    <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
                </div>
                {{-- Content --}}
                <div class="message-body">
                    <ol class="B">
                        <li>
                            <b>DETAILED DESCRIPTION OF PROPOSED INFORMATION SYSTEMS</b>
                        </li>
                    </ol>
                    <table class="table-plain part2">
                        <tr>
                            <th colspan="2" style="height: 40px">NAME OF INFORMATION SYSTEM/ SUB-SYSTEM</th>
                            <td> {{ $item->sys_name }} </td>
                        </tr>
                        <tr>
                            <th colspan="2" style="height: 95px">DESCRIPTION</th>
                            <td> {{ $item->sys_desc }} </td>
                        </tr>
                        <tr>
                            <th colspan="2">STATUS</th>
                            <td>
                                @php
                                    $STATUS = [
                                        0 => '',
                                        1 => 'For Development',
                                        2 => 'For Enhancement'
                                    ]
                                @endphp
                                {{ $STATUS[$item->sys_status] }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" >DEVELOPMENT STRATEGY</th>
                            <td>
                                @php
                                $STRATEGY = [
                                    0 => '',
                                    1 => 'Adopt',
                                    2 => 'In-House',
                                    3 => 'Outsource',
                                    4 => 'In-House and Outsource'
                                ]
                                @endphp
                                {{ $STRATEGY[$item->sys_strategy] }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" >COMPUTING SCHEME</th>
                            <td> {{ $item->sys_scheme }} </td>
                        </tr>
                        <tr>
                            <th rowspan="2">USERS</th>
                            <th>INTERNAL</th>
                            <td> {{ $item->sys_int_user }} </td>
                        </tr>
                        <tr>
                            <th>EXTERNAL</th>
                            <td> {{ $item->sys_ext_user }} </td>
                        </tr>
                        <tr>
                            <th colspan="2" style="height: 32px">SYSTEM OWNER</th>
                            <td> {{ $item->sys_owner }} </td>
                        </tr>
                    </table>
                    <div style="margin-bottom: 50px"></div>
                </div>
            </div>
        @endforeach
    @endif


    {{-- PART 2-C --}}
    <div class="page-break"></div>
    @if (count($part2c) == 0)
        {{-- Page Number --}}
        <div class="pagenum">{{ $pages }}</div>
        {{-- Header --}}
        <div class="header">
            <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
            <div class="title">
                <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
                <h3> {{ $header['cy'] }} </h3>
            </div>
        </div>
        <hr>

        {{-- Body --}}
        <div class="container">
            {{-- Subtitle --}}
            <div class="subtitle-container">
                <h4>PART II. INFORMATION SYSTEMS (ISs) STRATEGY</h4>
            </div>
            {{-- Content --}}
            <div class="message-body">
                <ol class="C">
                    <li>
                        <b>DATABASES REQUIRED</b>
                    </li>
                </ol>
                <table class="table-plain part2">
                    <tr>
                        <th colspan="2" style="height: 40px">NAME OF DATABASE</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 95px">GENERAL CONTENTS/ DESCRIPTION</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2">STATUS</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" >INFORMATION SYSTEMS SERVED</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" >DATA ARCHIVING/STORAGE MEDIA</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th rowspan="2">USERS</th>
                        <th >INTERNAL</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th >EXTERNAL</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 32px">OWNER</th>
                        <td></td>
                    </tr>
                </table>
                <div style="margin-bottom: 50px"></div>
            </div>
        </div>
    @else
        @foreach ($part2c as $item)
            @if (!($loop->first))
                <div class="page-break"></div>
            @endif
            {{-- Page Number --}}
            <div class="pagenum">{{ $pages }}</div>
            {{-- Header --}}
            <div class="header">
                <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
                <div class="title">
                    <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
                    <h3> {{ $header['cy'] }} </h3>
                </div>
            </div>
            <hr>

            {{-- Body --}}
            <div class="container">
                {{-- Subtitle --}}
                <div class="subtitle-container">
                    <h4>PART II. INFORMATION SYSTEMS (ISs) STRATEGY</h4>
                </div>
                {{-- Content --}}
                <div class="message-body">
                    <ol class="C">
                        <li>
                            <b>DATABASES REQUIRED</b>
                        </li>
                    </ol>
                    <table class="table-plain part2">
                        <tr>
                            <th colspan="2" style="height: 40px">NAME OF DATABASE</th>
                            <td>{{$item['name']}}</td>
                        </tr>
                        <tr>
                            <th colspan="2" style="height: 95px">GENERAL CONTENTS/ DESCRIPTION</th>
                            <td>{{$item['description']}}</td>
                        </tr>
                        <tr>
                            <th colspan="2">STATUS</th>
                            <td>
                                @php
                                    $STATUS = [
                                        0 => '',
                                        1 => 'For Build-up',
                                        2 => 'For Conversion',
                                        3 => 'For Migration'
                                    ]
                                @endphp
                                {{ $STATUS[$item['status']] }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" >INFORMATION SYSTEMS SERVED</th>
                            <td>
                                @php
                                    $is_served = '';
                                    $lastKey = array_key_last($item['is_served']);
                                    foreach ($item['is_served'] as $key => $is) {
                                        $is_served .= $is;
                                        if ($key != $lastKey) {
                                            $is_served .= ', ';
                                        }
                                    }
                                @endphp
                                {{ $is_served }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" >DATA ARCHIVING/STORAGE MEDIA</th>
                            <td>{{$item['storage']}}</td>
                        </tr>
                        <tr>
                            <th rowspan="2">USERS</th>
                            <th >INTERNAL</th>
                            <td>{{$item['int_user']}}</td>
                        </tr>
                        <tr>
                            <th >EXTERNAL</th>
                            <td>{{$item['ext_user']}}</td>
                        </tr>
                        <tr>
                            <th colspan="2" style="height: 32px">OWNER</th>
                            <td>{{$item['owner']}}</td>
                        </tr>
                    </table>
                    <div style="margin-bottom: 50px"></div>
                </div>
            </div>
        @endforeach
        
    @endif


    {{-- PART 2-D --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART II. INFORMATION SYSTEMS (ISs) STRATEGY</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="D">
                <li>
                    <b>NETWORK LAYOUT</b>
                </li>
            </ol>
            @if ($part2d)
                <img class="chart" src="{{public_path('storage/file_uploads/' . $part2d->ntwrklayout)}}" alt="Network Layout">
                <div style="margin-bottom: 450px"></div>
            @endif
        </div>
    </div>


    {{-- PART 5-A --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="A">
                <li>
                    <b>ICT PROJECTS IMPLEMENTATION SCHEDULE</b>
                </li>
            </ol>
            <table class="table-plain part5">
                <tr>
                    <th style="width: 340px;">NAME OF ICT PROJECT/S</th>
                    @php $width = ((370 - (($header['years'] + 1) * 20)) / ($header['years'] + 1))@endphp
                    @for ($year = 1; $year < $header['years'] + 2; $year++)
                        <th style="width: {{ $width }}px;">Year {{ $year}}</th>
                    @endfor
                </tr>
                @foreach ($part5a as $project)
                    <tr>
                        <td> {{ $project->prj_name }} </td>
                        @for ($year = 1; $year < $header['years'] + 2; $year++)
                            <td @class([
                                'greyed' => ($header['yearStart'] + $year - 1 >= $project->prj_yr_start) && ($header['yearStart'] + $year - 1 <= $project->prj_yr_end)
                            ])>
                                &nbsp;
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </table>
            <div style="margin-bottom: 50px"></div>
        </div>
    </div>


    {{-- PART 5-B --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum">{{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>
    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="B">
                <li>
                    <b>INFORMATION SYSTEMS (IS) IMPLEMENTATION SCHEDULE</b>
                </li>
            </ol>
            <table class="table-plain">
                <tr>
                    <th style="width: 340px;">NAME OF INFORMATION SYSTEMS/ SUB-SYSTEMS OR MODULES</th>
                    @php $width = ((370 - (($header['years'] + 1) * 20)) / ($header['years'] + 1))@endphp
                    @for ($year = 1; $year < $header['years'] + 2; $year++)
                        <th style="width: {{ $width }}px;">Year {{ $year}}</th>
                    @endfor
                </tr>
                @foreach ($part5b as $system)
                    <tr>
                        <td> {{ $system->sys_name }} </td>
                        @for ($year = 1; $year < $header['years'] + 2; $year++)
                            <td @class([
                                'greyed' => ($header['yearStart'] + $year - 1 >= $system->sys_yr_start) && ($header['yearStart'] + $year - 1 <= $system->sys_yr_end)
                            ])>
                                &nbsp;
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </table>
            <div style="margin-bottom: 50px"></div>
        </div>
    </div>

</body>
</html>