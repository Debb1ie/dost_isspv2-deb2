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
        ol {
            counter-reset: section;
            list-style-type: none;
        }

        /* Increment and style counters for main list items */
        ol > li {
            margin-top: 10px;
            counter-increment: section 3;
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
            margin-left: 75px;
        }
        .table-plain th, .table-plain td{
            vertical-align: middle;
            border: 1px solid #707070;
            margin: 0;
            padding: 0 10px;
        }
        .table-plain th {
            text-align: left;
            width: 89px;
            height: 25px;
        }
        .table-plain td {
            width: 480px;
        }
    </style>

</head>
<body>
    @foreach ($data as $item)
        @if (!($loop->first))
            <div class="page-break"></div>
        @endif
        {{-- Page Number --}}
        <div class="pagenum">{{$pages}}</div>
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
                <ol>
                    <li>
                        <b>DATABASES REQUIRED</b>
                    </li>
                </ol>
                <table class="table-plain">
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
</body>
</html>