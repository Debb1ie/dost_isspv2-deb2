<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $header['title'] }} </title>
    <style>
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
            width: 25%;
        }
        colgroup col:nth-child(2) {
            width: 75%;
        }

        /* Enforce column widths */
        th:nth-child(1), td:nth-child(1) {
            width: 40%;
        }
        th:nth-child(2), td:nth-child(2) {
            width: 60%;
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
            <ol type="A" start="2">
                <li><b>CROSS-AGENCY ICT PROJECTS</b>
                    @if($projects->isEmpty())
                    <p>No projects found.</p>
                    @else
                        @foreach($projects as $project)
                            <table>
                                <colgroup>
                                    <col>
                                    <col>
                                </colgroup>
                                <tr>
                                    <th>1   {{ $project->prj_name }}</th>
                                    <th>RANK: {{ $project->prj_rank }}</th>
                                </tr>
                                <tr>
                                    <th>2   OBJECTIVES</th>
                                    <td>{{ $project->prj_objectives }}</td>
                                </tr>
                                <tr>
                                    <th>3   DURATION</th>
                                    <td>{{ $project->prj_yr_start }} - {{ $project->prj_yr_end }}</td>
                                </tr>
                                <tr>
                                    <th>4   DELIVERABLES</th>
                                    <td>{{ $project->prj_deliverables }}</td>
                                </tr>
                                <tr>
                                    <th>5   LEAD AGENCY</th>
                                    <td>{{ $project->prj_lead_agn_id }}</td>
                                </tr>
                                <tr>
                                    <th>6   IMPLEMENTING AGENCIES</th>
                                    <td>{{ $project->prj_implmnt_agncy }}</td>
                                </tr>
                            </table>
                        @endforeach
                    @endif
                </li>
            </ol>
        </div>
    </div>
</body>
</html>
