<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $header['title'] }} </title>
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
        colgroup col:nth-child(1) {
            width: 30%;
        }
        colgroup col:nth-child(2),
        colgroup col:nth-child(3),
        colgroup col:nth-child(4),
        colgroup col:nth-child(5),
        colgroup col:nth-child(6) {
            width: 14%;
        }

        th {
            text-align: center;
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
            <h3> {{ $header['cy'] }} </h3>
        </div>
    </div>
    <hr>

    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART III. DETAILED DESCRIPTION OF ICT PROJECTS</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol type="A" start="3">
                <li><b>PERFORMANCE MEASUREMENT FRAMEWORK</b>
                    <table>
                        <colgroup>
                            <col>
                            <col>
                            <col>
                            <col>
                            <col>
                            <col>
                        </colgroup>
                        <tr>
                            <th style="width: 30%;">Hierarchy of targeted results</th>
                            <th style="width: 14%;">Objectively verifiable indicators (OVI) 2</th>
                            <th style="width: 14%;">Baseline data</th>
                            <th style="width: 14%;">Targets</th>
                            <th style="width: 14%;">Data collection methods</th>
                            <th style="width: 14%;">Responsibility to collect data</th>
                        </tr>
                        @foreach ($data as $item)
                        <tr>
                            <td>{{ $item->hierarchy }} {{ $item->outcome }}</td>
                            <td><i>{{ $item->indicator }}% of delinquent 
                                taxpayers<br><br> 
                                {{ $item->indicator }}% of taxpayers filing 
                                online</i></td>
                            <td><i>{{ $item->baseline }}% of 
                                delinquent taxpayers<br><br>
                                {{ $item->baseline }}% of 
                                taxpayers filing 
                                online to total 
                                taxpayers</i></td>
                            <td>{{ $item->target }}% decrease in 
                                delinquent taxpayers<br><br>
                                <i>{{ $item->target }}% increase of 
                                taxpayers filing online</i></td>
                            <td>{{ $item->method}}</td>
                            <td>{{ $item->responsibility}}</td>
                        </tr>
                        @endforeach
                        @foreach ($data as $item)
                        <tr>
                            <td>{{ $item->hierarchy }} {{ $item->outcome }}</td>
                            <td><i>{{ $item->indicator }} Tax revenue-to-GDP 
                                ratio<br><br> 
                                {{ $item->indicator }} No. of personal 
                                contact fortax 
                                transactions</i></td>
                            <td>{{ $item->baseline }} tax 
                                revenue-GDP ratio<br><br> 
                                {{ $item->baseline }} no. of 
                                personal contact for 
                                tax transactions</td>
                            <td><i>{{ $item->target }} Tax revenue-to-GDP 
                                ratio improved to 
                                15.6% by 2016<br><br>
                                Reduced no. of 
                                personal contact to {{ $item->target }}</i></td>
                            <td>{{ $item->method}}</td>
                            <td>{{ $item->responsibility}}</td>
                        </tr>
                        @endforeach
                        @foreach ($data as $item)
                        <tr>
                            <td>{{ $item->hierarchy }} {{ $item->outcome }}</td>
                            <td><i>{{ $item->indicator }} No. of simplified 
                                forms<br><br> 
                                {{ $item->indicator }} No. of processes<br><br> 
                                {{ $item->indicator }} No. of policies issued</i></td>
                            <td>{{ $item->baseline }} No. of forms to be 
                                simplified<br><br> 
                                {{ $item->baseline }} No. of 
                                processes<br><br> 
                                {{ $item->baseline }} of policies for 
                                revision or issuance</td>
                            <td>{{ $item->target }} of simplified 
                                forms<br><br>
                                Reduced no. of 
                                processes to {{ $item->target }}<br><br> 
                                Issued {{ $item->target }} policies</td>
                            <td>{{ $item->method}}</td>
                            <td>{{ $item->responsibility}}</td>
                        </tr>
                        @endforeach
                    </table>
                </li>
            </ol>
        </div>
    </div>
</body>
</html>
