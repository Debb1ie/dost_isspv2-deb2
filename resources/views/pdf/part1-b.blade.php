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
            counter-reset: section 1;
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
            margin-left: 25px;
        }
        .table-plain th, .table-plain td{
            vertical-align: middle;
            border: 1px solid #707070;
            margin: 0;
            padding: 0 10px;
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
            <h4>PART I. ORGANIZATIONAL PROFILE</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol>
                <li><b>DEPARTMENT / AGENCY PROFILE</b>
                    <ol>
                        <li>{{ $data->isp_fname . ' ' . $data->isp_mi . ' ' . $data->isp_lname . ($data->isp_sfx ? $data->isp_sfx : '' ) }}
                            <ul style="margin-left: 20px;">
                                @if ($data->isp_position != null)
                                    <li class="no-margin">
                                        <div>
                                            {{ $data->isp_position }}
                                        </div>
                                    </li>
                                @endif
                                @if ($data->isp_office != null)
                                    <li class="no-margin">
                                        <div>
                                            {{ $data->isp_office }}
                                        </div>
                                    </li>
                                @endif
                                @if ($data->isp_email != null)
                                    <li class="no-margin">
                                        <div>
                                            {{ $data->isp_email }}
                                        </div>
                                    </li>
                                @endif
                                @if ($data->isp_contact != null)
                                    <li class="no-margin">
                                        <div>
                                            {{ $data->isp_contact }}
                                        </div>
                                    </li>
                                @endif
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
                                        {{ $data->total_employee ?? 0}} Total Employees
                                    </div>
                                <li class="no-margin">
                                    <div>
                                        {{ $data->regional ?? 0}} Regional/Extension Offices
                                    </div>
                                </li>
                                <li class="no-margin">
                                    <div>
                                        {{ $data->provincial ?? 0}} Provincial Offices
                                    </div>
                                </li>
                                <li class="no-margin">
                                    <div>
                                        {{ $data->other_offices ?? 0}} Other Offices
                                    </div>
                                </li>
                            </ul>
                        </li>
                    </ol>
                </li>
            </ol>
        </div>
    </div>
</body>
</html>