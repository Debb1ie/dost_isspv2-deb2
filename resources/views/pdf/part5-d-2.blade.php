<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $data['title'] }}</title>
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
<body>
    {{-- Page Number --}}
    <div class="pagenum"></div>
    @if($is_generate_all == false)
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
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol>
                <li><b>YEAR 2 COST BREAKDOWN</b>
                    <table>
                        <colgroup>
                            <col style="width: 30%;"> <!-- First column width -->
                            <col style="width: calc(70% / 6);"> <!-- Second column width -->
                            <col style="width: calc(70% / 6);"> <!-- Third column width -->
                            <col style="width: calc(70% / 6);"> <!-- Fourth column width -->
                            <col style="width: calc(70% / 6);"> <!-- Fifth column width -->
                            <col style="width: calc(70% / 6);"> <!-- Sixth column width -->
                            <col style="width: calc(70% / 6);"> <!-- Seventh column width -->
                        </colgroup>
                        <thead>
                            <tr>
                                <th>DETAILED COST ITEMS</th>
                                <th>OFFICE 
                                    PRODUCTIVITY</th>
                                <th>INTERNAL ICT 
                                    PROJECT 1</th>
                                <th>INTERNAL ICT 
                                    PROJECT 2</th>
                                <th>CROSS-AGENCY 
                                    PROJECT 1</th>
                                <th>CROSS-AGENCY 
                                    PROJECT 2</th>
                                <th>CONTINUING 
                                    COSTS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i></i></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td><i></i></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td><i></i></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>   
                        </tbody>
                    </table>
                </li>
            </ol>
        </div>
    </div>
</body>
</html>
