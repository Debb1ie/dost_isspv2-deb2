<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $header['title'] }} </title>
    <style>
        .bordered, .bordered * {
            border: 1px solid red;
        }

        .page-break {
            page-break-after: always;
        }

        .cover-num {
            position: absolute;
            bottom: 2px;
            right: 50px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8;
            font-style: italic;
        }
        .pagenum {
            position: absolute;
            bottom: 2px;
            right: 50px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8;
            font-style: italic;
        }

        .header-container-cover {
            margin: auto;
            margin-top: 18px;
            width: 472px;
            margin-bottom: 30px;
        }

        .container-cover {
            margin: auto;
            width: 830px;
        }

        .f-8 {
            font-size: 8.5;
        }

        .f-10 {
            font-size: 10;
        }

        .f-16 {
            font-size: 16;
        }

        .m-0 {
            margin: 0px;
        }

        .p-0 {
            padding: 0;
        }

        .t-c {
            text-align: center;
        }

        .t-l {
            text-align: left;
        }

        .t-j {
            text-align: justify;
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

        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 16px;
        }

        .col {
            display: table;
            width: 100%;
        }

        .col-2 {
            display: table-cell;
            width: 50%;
        }

        hr {
            margin-top: -2px;
            border: none;
            height: 1px;
            color: black;
            background-color: black;
            border-top: 1px solid black;
            width: 935px;
        }

        .lh-95 {
            line-height: 0.95;
        }

        .roman {
            line-height: 0.95;
        }

        .roman td:nth-child(2) {
            padding-left: 8px;
        }

        .roman td {
            font-weight: bold;
            font-style: italic;
            margin: 0;
            padding: 0;
        }

        .table-of-contents, .table-list {
            width: 100%;
            font-size: 8.5;
            border-collapse: collapse;
        }

        .table-of-contents td:last-child {
            text-align: left;
            padding-left: 30px;
        }

        .dotted {
            overflow: hidden;
        }

        .dotted:after {
            content: "..............................................................................................................................................................................................................................................";
            position: absolute;
            padding-left: 5px;
        }

        .table-of-contents .part-i {
            width: 75px;
        }

        .section-a {
            width: 27px;
        }

        .section-a-1 {
            width: 25px;
        }

        .section-a > td, .section-a > th {
            padding-top: 12px;
        }

        .snippet {
            font-style: italic;
            font-family: 'Times New Roman', Times, serif;
            font-size: 8;
        }

        .bulleted {
            line-height: 0.75;
            margin: 0;
            padding: 0;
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
            font-size: 16;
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

        .table-plain th, .table-plain td {
            vertical-align: middle;
            border: 1px solid #707070;
            margin: 0;
            padding: 0 10px;
        }

        .part2 th {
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
        /* Styling for Tables from 3A to 4B */
        /* Table styling */
        table.part3a {
            width: 95%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-right: 0.1in;
            margin-left: 0.1in;
        }
        table.part3a, .part3a th, .part3a td {
            border: 1px solid black;
        }
        .part3a th, .part3a td {
            padding: 8px;
            text-align: left;
        }
        /* Column width styling */
        .part3a colgroup col:nth-child(1) {
            width: 25%;
        }
        .part3a colgroup col:nth-child(2) {
            width: 75%;
        }

        /* Enforce column widths */
        .part3a th:nth-child(1), .part3a td:nth-child(1) {
            width: 40%;
        }
        .part3a th:nth-child(2), .part3a td:nth-child(2) {
            width: 60%;
        }

        /* Table styling */
        table.part3c {
            width: 95%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-right: 0.1in;
            margin-left: 0.1in;
        }
        table.part3c, .part3c th, .part3c td {
            border: 1px solid black;
        }
        .part3c th, .part3c td {
            padding: 8px;
            text-align: left;
        }
        /* Column width styling */
        .part3c colgroup col:nth-child(1) {
            width: 30%;
        }
        .part3c colgroup col:nth-child(2),
        .part3c colgroup col:nth-child(3),
        .part3c colgroup col:nth-child(4),
        .part3c colgroup col:nth-child(5),
        .part3c colgroup col:nth-child(6) {
            width: 14%;
        }
        .part3c th {
            text-align: center;
        }
        table.part4a {
            width: 95%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-right: 0.1in;
            margin-left: 0.1in;
        }
        table.part4a, .part4a th, .part4a td {
            border: 1px solid black;
        }
        .part4a th, .part4a td {
            padding: 8px;
            text-align: left;
        }
        .part4a colgroup col:nth-child(1),
        .part4a colgroup col:nth-child(2) {
            width: 30%;
        }
        .part4a colgroup col:nth-child(3),
        .part4a colgroup col:nth-child(4),
        .part4a colgroup col:nth-child(5) {
            width: 20%;
        }
    </style>

</head>
<body>

    {{-- Cover --}}

    {{-- Header --}}
    <div class="header-container-cover t-c">
        <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
        <div>
            <p class="f-8" style="margin-top: 35px;">Website: ____________________</p>
        </div>
    </div>
    {{-- Body --}}
    <div class="container-cover t-c">
        <h3 class="m-0 f-16">INFORMATION SYSTEMS STRATEGIC PLAN (ISSP)</h3>
        <p class="f-10 m-0">For the Period ________ to _________</p>
        <hr class="m-0" style="margin:auto; margin-top: 38px; width: 290px; ">
        <p class="f-8 m-0">Name of Department/Agency</p>
        <div class="col" style="margin-top: 20px;">
            <div class="col-2 t-l">
                <p class="f-8" style="margin-bottom: 30px;">Prepared by:</p>
                <p class="f-8">
                    Signature:
                    <span style="text-decoration: underline; white-space: pre;">                                                                                         </span>
                </p>
                <p class="f-8">
                    Name in Print:
                    <span style="text-decoration: underline; white-space: pre;">                                                                                   </span>
                </p>
                <p class="f-8">
                    Position:
                    <span style="text-decoration: underline; white-space: pre;">                                                                                            </span>
                </p>
                <p class="f-8">
                    Tel. No.:
                    <span style="text-decoration: underline; white-space: pre;">                                    </span>
                    Fax No.:
                    <span style="text-decoration: underline; white-space: pre;">                                         </span>
                </p>
                <p class="f-8">
                    E-Mail Address:
                    <span style="text-decoration: underline; white-space: pre;">                                                                                 </span>
                </p>
            </div>
            <div class="col-2 t-l" style="padding-left: 150px;">
                <p class="f-8">Scope</p>
                <p class="f-8">[ &nbsp;&nbsp;&nbsp; ] &nbsp;&nbsp;&nbsp; Department-Wide</p>
                <p class="f-8">[ &nbsp;&nbsp;&nbsp; ] &nbsp;&nbsp;&nbsp; Department - Central Office/Head Office</p>
                <div class="indent-50">
                    <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] Central office only</p>
                    <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] With Regional Offices/Field Offices</p>
                    <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] With Bureaus</p>
                </div>
                <p class="f-8">[ &nbsp;&nbsp;&nbsp; ] &nbsp;&nbsp;&nbsp; Agency-Wide</p>
                <div class="indent-50">
                    <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] Central office only</p>
                    <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] With Regional Offices/Field Offices</p>
                </div>
            </div>
        </div>
        <div class="t-c">
            <p class="f-8">APPROVED BY:</p>
            <hr style="margin:auto; margin-top: 50px; width: 200px;">
            <p class="m-0 f-8">Name & Signature of Agency Head</p>
        </div>
    </div>

    {{-- Page Break --}}
    <div class="page-break"></div>

    {{-- TABLE OF CONTENTS PAGE 1 --}}
    <div class="header-container-cover t-c">
        <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
    </div>
    <div class="container-cover">
        <h3 class="m-0 f-16 t-c">TABLE OF CONTENTS</h3>
        <table class="roman f-8">
            <tr>
                <td>i.</td>
                <td>COVER PAGE</td>
            </tr>
            <tr>
                <td>ii.</td>
                <td>DEFINITION OF TERMS</td>
            </tr>
            <tr>
                <td>iii.</td>
                <td>ISSP PROCESS FLOW</td>
            </tr>
            <tr>
                <td>iv.</td>
                <td>GENERAL INSTRUCTIONS</td>
            </tr>
        </table>
        {{-- Table of Contents --}}
        <table class="table-of-contents">
            <tr>
                <th colspan="4" class="t-l part-i" >THE ISSP TEMPLATE</th>
                <th class="t-c" style="width: 75px">PAGE-/S</th>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            {{-- PART I. ORGANIZATIONAL PROFILE --}}
            <tr>
                <th class="t-l part-i" >PART I.</th>
                <th colspan="3" class="t-l">ORGANIZATIONAL PROFILE</th>
                <th></th>
            </tr>
            {{-- A. DEPARTMENT/AGENCY VISION/MISSION STATEMENT --}}
            <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">A.</td>
                <td colspan="2" class="dotted">Department/Agency Vision/Mission Statement</td>
                <td>{{ $content_pages['part1a'] }}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">A.1</td>
                <td>Mandate</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">A.2</td>
                <td>Vision Statement</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">A.3</td>
                <td>Mission Statement</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">A.4</td>
                <td>Major Final Outputs</td>
                <td></td>
            </tr>
            {{-- B. DEPARTMENT/AGENCY PROFILE --}}
            <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">B.</td>
                <td colspan="2" class="dotted">Department/Agency Profile</td>
                <td>{{ $content_pages['part1b'] }}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">B.1</td>
                <td>Name of Designated IS Planner</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">B.2</td>
                <td>Current Annual ICT Budget</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">B.3</td>
                <td>Organizational Structure</td>
                <td></td>
            </tr>
            {{-- C. Functional Interface Chart --}}
            <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">C.</td>
                <td colspan="2" class="dotted">The Department/Agency and its Environment (Functional Interface Chart)</td>
                <td>{{ $content_pages['part1c'] }}</td>
            </tr>
            {{-- D. STRATEGIC CHALLENGES --}}
            <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">D.</td>
                <td colspan="2" class="dotted">Present ICT Situation (Strategic Challenges)</td>
                <td>{{ $content_pages['part1d'] }}</td>
            </tr>
             {{-- E. ICT USE --}}
             <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">E.</td>
                <td colspan="2" class="dotted">Strategic Concerns for ICT Use</td>
                <td>{{ $content_pages['part1e'] }}</td>
            </tr>
            {{-- PART II. INFORMATION SYSTEMS STRATEGY --}}
            <tr class="section-a">
                <th class="t-l part-i" >PART II.</th>
                <th colspan="3" class="t-l">INFORMATION SYSTEMS STRATEGY</th>
                <th></th>
            </tr>
            <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">A.</td>
                <td colspan="2" class="dotted">Conceptual Framework for Information Systems (Diagram of IS Interface) </td>
                <td>{{ $content_pages['part2a'] }}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td class="section-a">B.</td>
                <td colspan="2" class="dotted">Detailed Description of Proposed Information Systems</td>
                <td>
                    @if ($content_pages['part2b-start'] == $content_pages['part2b-end'])
                        {{ $content_pages['part2b-start'] }}
                    @else
                        {{ $content_pages['part2b-start'] }} - {{ $content_pages['part2b-end'] }}
                    @endif
                </td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td class="section-a">C.</td>
                <td colspan="2" class="dotted">Databases Required</td>
                <td>
                    @if ($content_pages['part2c-start'] == $content_pages['part2c-end'])
                        {{ $content_pages['part2c-start'] }}
                    @else
                        {{ $content_pages['part2c-start'] }} - {{ $content_pages['part2c-end'] }}
                    @endif
                </td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td class="section-a">D.</td>
                <td colspan="2" class="dotted">Network Layout</td>
                <td>{{ $content_pages['part2d'] }}</td>
            </tr>
        </table>
    </div>

    {{-- Page Break --}}
    <div class="page-break"></div>
    
    {{-- TABLE OF CONTENTS PAGE 2 --}}
    <div class="header-container-cover t-c">
        <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
    </div>
    <div class="container-cover">
        {{-- Table of Contents --}}
        <table class="table-of-contents">
            {{-- PART III. DETAILED DESCRIPTION OF ICT PROJECTS --}}
            <tr>
                <th class="t-l part-i">PART III.</th>
                <th colspan="3" class="t-l">DETAILED DESCRIPTION OF ICT PROJECTS</th>
                <th style="width: 75px"></th>
            </tr>
            <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">A.</td>
                <td colspan="2" class="dotted">Internal ICT Projects</td>
                <td>{{ $content_pages['part3a'] }}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td class="section-a">B.</td>
                <td colspan="2" class="dotted">Cross-Agency ICT Projects</td>
                <td>{{ $content_pages['part3b'] }}</td>
            </tr>
             <tr>
                <td>&nbsp;</td>
                <td class="section-a">C.</td>
                <td colspan="2" class="dotted">Performance Measurement Framework</td>
                <td>{{ $content_pages['part3c'] }}</td>
            </tr>
            {{-- PART IV. RESOURCE REQUIREMENTS --}}
            <tr class="section-a">
                <th class="t-l part-i" >PART IV.</th>
                <th colspan="3" class="t-l">RESOURCE REQUIREMENTS</th>
                <th></th>
            </tr>
            <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">A.</td>
                <td colspan="2" class="dotted">Deployment of ICT Equipment and Services</td>
                <td>{{ $content_pages['part4a'] }}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td class="section-a">B.</td>
                <td colspan="2">ICT Organizational Structure</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">B.1</td>
                <td class="dotted">Existing ICT Organizational Structure </td>
                <td>{{ $content_pages['part4b'] }}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">B.2</td>
                <td class="dotted">Proposed ICT Organizational Structure</td>
                <td>{{ $content_pages['part4b'] }}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td class="section-a-1">B.3</td>
                <td class="dotted">Placement of the Proposed ICT Organizational Structure In the Agency Organizational Chart</td>
                <td>{{ $content_pages['part4b'] }}</td>
            </tr>
            {{-- PART V. DEVELOPMENT AND INVESTMENT PROGRAM --}}
            <tr class="section-a">
                <th class="t-l part-i">PART V.</th>
                <th colspan="3" class="t-l">DEVELOPMENT AND INVESTMENT PROGRAM</th>
                <th></th>
            </tr>
            <tr class="section-a">
                <td>&nbsp;</td>
                <td class="section-a">A.</td>
                <td colspan="2" class="dotted">ICT Projects Implementation Schedule</td>
                <td>{{ $content_pages['part5a'] }}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td class="section-a">B.</td>
                <td colspan="2" class="dotted">IS Implementation Schedule</td>
                <td>{{ $content_pages['part5b'] }}</td>
            </tr>
             <tr>
                <td>&nbsp;</td>
                <td class="section-a">C.</td>
                <td colspan="2" class="dotted">Summary of Investments</td>
                <td>1</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td class="section-a">D.</td>
                <td colspan="2" class="dotted">Year 1 to 3 Cost Breakdown </td>
                <td>1</td>
            </tr>
            {{-- ANNEXES --}}
            <tr class="section-a">
                <th class="t-l part-i">ANNEXES</th>
                <th colspan="3" class="t-l"></th>
                <th></th>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td colspan="2" class="section-a-1 lh-95">A-1 – Sample Diagram of a Department/Agency and its Environment</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td colspan="2" class="section-a-1 lh-95">A-2 – Sample Conceptual Framework of Information Systems</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td colspan="2" class="section-a-1 lh-95">A-3 – Catalogue of Shared Services</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td colspan="2" class="section-a-1 lh-95">A-4 – Sample Network Layout</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td colspan="2" class="section-a-1 lh-95">A-5 – ICT Infrastructure Inventory</td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td colspan="2" class="section-a-1 lh-95">A-6 – ICT-Pertinent Expenditure Items </td>
                <td></td>
            </tr>
        </table>
    </div>

     {{-- Page Break --}}
     <div class="page-break"></div>
    
    {{-- DEFINITION OF TERMS PAGE 1 --}}
    <div class="cover-num">ii-a</div>
    <div class="header-container-cover t-c">
        <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
    </div>
    <div class="container-cover">
        <h3 class="m-0">DEFINITION OF TERMS:</h3>
        <table class="table-list">
            <tr>
                <td style="width: 25px;">&nbsp;</td>
                <td style="width: 25px;">&nbsp;</td>
                <td style="width: 33px;">&nbsp;</td>
                <td style="width: 41px;">&nbsp;</td>
                <td style="width: 41px;">&nbsp;</td>
                <td style="width: 30px;">&nbsp;</td>
                <td style="width: 25px;">&nbsp;</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="8">The terms and phrases used in the ISSP Template shall be understood to mean as follows:</td>
            </tr>
            <tr class="section-a">
                <td valign="top">1.</td>
                <td valign="top" colspan="7" class="t-j">
                    Agency – refers to any bureau, office, commission, authority, or instrumentality of the national government, including government-owned or–controlled corporations
                    (GOCC), authorized by law or by their respective charters to contract for or undertake information and communications technology networks and databases,
                    infrastructure or development projects. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">2.</td>
                <td valign="top" colspan="7" class="t-j">
                    Application System - refers to a group of related activities or processes designed to support a very specific function (e.g. Payroll System, Accounting System, etc.). It is
                    referred to as “computer-based information system” prepared for the organization to process tasks that are unique to the particular needs or “tailor fit” for the particular
                    operation.
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">3.</td>
                <td valign="top" colspan="7" class="t-j">
                    Biometrics - the science and technology of measuring and statistically analyzing biological data. In ICT, it refers to technologies for measuring and analyzing human
                    body characteristics such as fingerprints, eye retinas and irises, voice patterns, facial patterns and hand measurements, especially for the authentication of someone.
                    <span class="snippet">(“What is?Com’s Encyclopedia of technology Terms; Que Publishing 2002)</span>
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">4.</td>
                <td valign="top" colspan="7" class="t-j">
                    Business Process- a collection of business transactions between business partners and/or internal activities within one business. These transactions and/or activities
                    together support the objective of the business process. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">5.</td>
                <td valign="top" colspan="7" class="t-j">
                    Computing Scheme - may be classified into two, namely stand-alone or independent systems, and networked systems.
                </td>
            </tr>
            <tr class="section-a">
                <td></td>
                <td valign="top">A.</td>
                <td valign="top" colspan="6" class="t-j">
                    Stand-alone or Independent Systems – a computing scenario wherein a computer system runs an application system or IS independent of other systems. The
                    operating system, application program and database are resident in the same computer and not dependent on other computer systems. 
                </td>
            </tr>
            <tr class="section-a">
                <td></td>
                <td valign="top">B.</td>
                <td valign="top" colspan="6" class="t-j">
                    Networked Systems – a computing scenario wherein computers, printers and other devices are linked together, allowing users to exchange and share information
                    and resources. Networking is classified as follows:
                </td>
            </tr>
            <tr class="section-a">
                <td colspan="2"></td>
                <td valign="top">B.1.</td>
                <td valign="top" colspan="5" class="t-j">
                    Local Area Networking (LAN) – which is confined to moderate sized geographic areas such as one office, building, warehouse or campus. LAN can operate in
                    different computing scenarios, namely: 
                </td>
            </tr>
            <tr class="section-a">
                <td colspan="3"></td>
                <td valign="top">B.1.1</td>
                <td valign="top" colspan="4" class="t-j">
                    Centralized - is a networking characterized by:
                </td>
            </tr>
            <tr class="bulleted">
                <td colspan="5"></td>
                <td valign="middle" style="font-size: 12; text-align: center">•</td>
                <td valign="middle" colspan="2" class="t-j">
                    One site supplying all information processing 
                </td>
            </tr>
            <tr class="bulleted">
                <td colspan="5"></td>
                <td valign="middle" style="font-size: 12; text-align: center">•</td>
                <td valign="middle" colspan="2" class="t-j">
                    Information integrated at one location
                </td>
            </tr>
            <tr class="bulleted">
                <td colspan="5"></td>
                <td valign="middle" style="font-size: 12; text-align: center">•</td>
                <td valign="middle" colspan="2" class="t-j">
                    Development of software and control are integrated at one location
                </td>
            </tr>
            <tr class="section-a">
                <td colspan="3"></td>
                <td valign="top">B.1.2</td>
                <td valign="top" colspan="4" class="t-j">
                    Centralized-Distributed – where the database in a central server is divided into disjoint (non-overlapping) partitions. Each partition (also called a
                    fragment) is assigned to a particular remote site. In this scenario, the data is moved closer to local users and is more accessible. 
                </td>
            </tr>
        </table>
    </div>

    {{-- Page Break --}}
    <div class="page-break"></div>

    {{-- DEFINITION OF TERMS PAGE 2 --}}
    <div class="cover-num">ii-b</div>
    <div class="header-container-cover t-c" style="margin-bottom: 15px">
        <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
    </div>
    <div class="container-cover">
        <table class="table-list">
            <tr>
                <td style="width: 25px; height:"></td>
                <td style="width: 25px; height:"></td>
                <td style="width: 33px; height:"></td>
                <td style="width: 41px; height:"></td>
                <td style="width: 41px; height:"></td>
                <td style="width: 30px; height:"></td>
                <td style="width: 25px; height:"></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="3"></td>
                <td valign="top">B.1.3</td>
                <td valign="top" colspan="4" class="t-j">
                    Open Systems - can be ported across a wide range of systems and inter-operate with other application on local and remote systems and interact with
                    other users, which facilitates user portability. 
                </td>
            </tr>
            <tr class="section-a">
                <td colspan="3"></td>
                <td valign="top">B.1.4</td>
                <td valign="top" colspan="4" class="t-j">
                    Client-Server – the most recent approach in networking wherein the logic of the application is divided between a front-end computer (called the client)
                    and a back-end computer (called a server). The client generally provides and uses information while the server retrieves, selects, sorts, calculates,
                    sends only needed data and manages the database. 
                </td>
            </tr>
            <tr class="section-a">
                <td colspan="2"></td>
                <td valign="top">B.2.</td>
                <td valign="top" colspan="5" class="t-j">
                    Wide Area Networking (WAN) – which usually consists of a series of complex packet switches interconnected by communication lines and spans large
                    geographical distances. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">6.</td>
                <td valign="top" colspan="7" class="t-j">
                    Content Management Software – a software used to manage the content of the website and consists of two (2) elements: the content management application (CMA)
                    and the content delivery application (CDA). It enables one to add/or manipulate content on a website. <i style="font-size: 8">(p.5 NCC Government Website Workshop Manual)</i>
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">7.</td>
                <td valign="top" colspan="7" class="t-j">
                    Data Warehouse - stores data from current and previous years that has been extracted from the various operational and management databases of an organization.
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">8.</td>
                <td valign="top" colspan="7" class="t-j">
                    Data Archiving - an effort to avoid database chaos, intended to let organizations cull old data from their rational databases in a way that allows it to be easily restored if
                    necessary. This could be in the form of: (1) print media like records, photos, films and negatives; (2) electronic media like videos, diskettes, magnetic tape, databases,
                    CD-ROM and Web page snap shots. Archiving, in general, is a process that will ensure that information is preserved against technological obsolescence and physical
                    damage. It will also help conserve very expensive resources and ensure that the research potential of the information is fully exploited. In the Philippines Statistical
                    System (PSS), the adoption of archiving measures has been identified by the NSCB through Resolution No. 11 (s. 1997) as a key policy to ensure the preservation,
                    systematic storage and retrieval of statistical data including records on their methodology, concepts and other metadata. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">9.</td>
                <td valign="top" colspan="7" class="t-j">
                    Database Management System (DBMS) - viewed as a system software package that controls the development, use, and maintenance of the databases of computer–
                    using organizations. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">10.</td>
                <td valign="top" colspan="7" class="t-j">
                    Database (DB) - an organized group or set of inter-related information about a subject that can be processed, retrieved, analyzed and used in drawing conclusions and
                    making decisions. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">11.</td>
                <td valign="top" colspan="7" class="t-j">
                    Firewall – a system designed to prevent unauthorized access to or from a network. Firewalls can be implemented in both hardware and software, or a combination of
                    both. Firewalls are frequently used to prevent unauthorized Internet users from accessing private networks connected to the Internet, especially Intranets. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">12.</td>
                <td valign="top" colspan="7" class="t-j">
                    Hardware - the electronic and physical components, boards, peripherals and equipment that make up a computer system as distinguished from the programs (software)
                    that tell these components what to do. It is the physical component consisting of the input devices, central processor, output devices and storage devices.
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">13.</td>
                <td valign="top" colspan="7" class="t-j">
                    Hub – a central connecting device in a star topology network that allows the network to add workstations by extending the transmission signal. A central point of
                    connection between media segment that organizes and transmits incoming signals to the other media segments. 
                </td>
            </tr>
        </table>
    </div>

    {{-- Page Break --}}
    <div class="page-break"></div>

    {{-- DEFINITION OF TERMS PAGE 3 --}}
    <div class="cover-num">ii-c</div>
    <div class="header-container-cover t-c" style="margin-bottom: 15px">
        <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
    </div>
    <div class="container-cover">
        <table class="table-list">
            <tr>
                <td style="width: 25px; height:"></td>
                <td style="width: 25px; height:"></td>
                <td style="width: 33px; height:"></td>
                <td style="width: 41px; height:"></td>
                <td style="width: 41px; height:"></td>
                <td style="width: 30px; height:"></td>
                <td style="width: 25px; height:"></td>
                <td></td>
            </tr>
            <tr>
                <td valign="top">14.</td>
                <td valign="top" colspan="7" class="t-j">
                    Information and Communications Technology (ICT) - is the totality of the electronic means employed to systematically collect, process, store, present and share
                    information to end-users in support of their activities. It consists of computer systems, office systems, consumer electronics and telecommunications technologies, as 
                    well as networked information infrastructure the components of which include the telephone system, the Internet, fax machines, computers and its accompanying
                    methodologies, processes, rules and conventions. A combination of computer technology, microelectronics applications, and communications and information
                    techniques and methods. It encompasses the use of computers, data communications, office systems technologies, as well as any technology that deals with modern
                    day application of computing and/or communication. It can also be seen as the marriage of information technology and data communication. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">15.</td>
                <td valign="top" colspan="7" class="t-j">
                    ICT Solutions - the various ICT technologies that are currently existing or will be proposed to run the information systems. Examples of ICT solutions are: for Network –
                    Virtual Private Network, Thin Client; Wireless; for Security – Firewall, Public Key Infrastructure (PKI); for Storage – Storage Attached Network (SAN), Imaging,
                    Warehousing; for Data Capture – Biometrics, Finger Scan, Optical Scan, Optical Mark Reader (OMR), Optical Character Recognition (OCR). 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">16.</td>
                <td valign="top" colspan="7" class="t-j">
                    Information System (IS) - a system of major processes or operations which facilitates the storage, processing, retrieval and generation of information for decisionmaking, planning, controlling and monitoring purposes. It also refers to a group of related processes (manual or computerized) designed to generate information for the
                    exclusive support of a major functional area of an organization (e.g. Personnel Management Information System, Logistics Management Information System, Financial
                    Management Information System, etc.).                     
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">17.</td>
                <td valign="top" colspan="7" class="t-j">
                    Information System (IS) - a system of major processes or operations which facilitates the storage, processing, retrieval and generation of information for decisionmaking, planning, controlling and monitoring purposes. It also refers to a group of related processes (manual or computerized) designed to generate information for the
                    exclusive support of a major functional area of an organization (e.g. Personnel Management Information System, Logistics Management Information System, Financial
                    Management Information System, etc.).                     
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">18.</td>
                <td valign="top" colspan="7" class="t-j">
                    Information Systems Strategic Plan (ISSP) - refers to a three (3) to five (5) year computerization framework of an agency which describes how the organization intends
                    to strategically use ICT in pursuit of its mission and functions. A written expression of how an agency intends to use ICT to support its data processing and decisionmaking processes. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">19.</td>
                <td valign="top" colspan="7" class="t-j">
                    In-house Development - the user (within the agency) is involved in the design and operations of IS, actively participates in the change process and the user’s knowledge
                    and expertise is incorporated. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">20.</td>
                <td valign="top" colspan="7" class="t-j">
                    Internet - a worldwide interconnection of millions of computer networks and databases. It is popularly referred to as the Information Superhighway, the Web, or simply as
                    the Net.
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">21.</td>
                <td valign="top" colspan="7" class="t-j">
                    Internet Service Provider (ISP) – an entity or company that provides connection services to the Internet. Access to the Internet is provided through its facility linked to
                    the Internet. Such service provider may be a commercial entity, an institution, a university, or any other entity that has already a link to the Internet. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">22.</td>
                <td valign="top" colspan="7" class="t-j">
                    Management Information Systems – information systems which include external information in addition to the internal information about the agency's operation. This
                    information will be used for goal setting, and decision-making purposes of the different levels of management in the organization. 
                </td>
            </tr>
        </table>
    </div>

    {{-- Page Break --}}
    <div class="page-break"></div>

     {{-- DEFINITION OF TERMS PAGE 4 --}}
     <div class="cover-num">ii-d</div>
     <div class="header-container-cover t-c" style="margin-bottom: 15px">
         <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
     </div>
     <div class="container-cover">
         <table class="table-list">
             <tr>
                 <td style="width: 25px; height:"></td>
                 <td style="width: 25px; height:"></td>
                 <td style="width: 33px; height:"></td>
                 <td style="width: 41px; height:"></td>
                 <td style="width: 41px; height:"></td>
                 <td style="width: 30px; height:"></td>
                 <td style="width: 25px; height:"></td>
                 <td></td>
             </tr>
             <tr>
                <td valign="top">23.</td>
                <td valign="top" colspan="7" class="t-j">
                    Mission-Critical Frontline Services - basically transactional, customer-driven business processes designed to provide direct public access to government services,
                    reduce the processing and approval time of government transactions with the public, electronically organize and store vital data/information for easy retrieval or updating,
                    processing, and sharing with government monitoring or statistical agencies; and ensure greater transparency, accountability and integrity of government operations and
                    transactions.                     
                </td>
            </tr>
             <tr class="section-a">
                 <td valign="top">24.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Modem – a device that converts digital signals from the computer into analog signals to be transmitted over communication media to be transmitted back to digital
                     signals read by computer. It can be either external or internal. It is an electronic device that makes possible the transmission of data to or from a computer via
                     telephone or other communication lines.                    
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">25.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Network - a computer-based communication and data exchange systems created by electronically connecting two or more computers/workstations. It is composed of
                     two or more computers that can communicate with each other.                   
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">26.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Network Layout – the logical or physical diagram of both the existing and proposed interconnection of computers and associated devices to provide end-users with a
                     means of communicating and receiving information electronically without being limited by geographical distance. 
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">27.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Office Automation System (OAS) – collect, process, store and transmit information in the form of electronic office communications. 
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">28.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Online Systems – real-time processing systems that process data immediately after they are generated and can provide immediate output to users.
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">29.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Operating System – software that supervises and controls tasks on a computer. The software that directs a computer’s operations, as by controlling and scheduling the
                     execution of other programs and managing storage and input/output. 
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">30.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Outsource – an arrangement in which one company provides services for another company. <i style="font-size: 8">(“What is?Com’s Encyclopedia of Technology Terms; Que Publishing 2002)</i>
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">31.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Personal Digital Assistant (PDA) – refers to wide variety of handheld and palm-sized PCs, electronic organizers, and smart phones. 
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">32.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Printer – a device that prints text or illustrations on paper. There are many different types of printers. In terms of technology utilized, printers are categorized into the
                     following: (1) daisy wheel, (2) dot matrix, (3) ink-jet, (4) laser, (5) line printer, and (6) thermal printer. 
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">33.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Router – a device that physically connects two networks, or a network to the Internet, converting address and sending on only the message that need to pass to other
                     network. 
                 </td>
             </tr>
             <tr class="section-a">
                 <td valign="top">34.</td>
                 <td valign="top" colspan="7" class="t-j">
                     Server – a computer that shares its resources, such as printers and files, with other computers on the network, an example of this is a Novell Network Server which
                     shares its disc space with a workstation that does not have a disk drive of its own. A computer that makes services, as access to data files, programs and peripheral
                     devices, available to workstations on a network. 
                 </td>
             </tr>
         </table>
     </div>

    {{-- Page Break --}}
    <div class="page-break"></div>


     {{-- DEFINITION OF TERMS PAGE 5 --}}
    <div class="cover-num">ii-e</div>
    <div class="header-container-cover t-c" style="margin-bottom: 15px">
        <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
    </div>
    <div class="container-cover">
        <table class="table-list">
            <tr>
                <td style="width: 25px; height:"></td>
                <td style="width: 25px; height:"></td>
                <td style="width: 33px; height:"></td>
                <td style="width: 41px; height:"></td>
                <td style="width: 41px; height:"></td>
                <td style="width: 30px; height:"></td>
                <td style="width: 25px; height:"></td>
                <td></td>
            </tr>
            <tr>
                <td valign="top">35.</td>
                <td valign="top" colspan="7" class="t-j">
                    Software - a set of instructions to a computer (and its peripheral equipment) to execute a command or process data. It uses a computer-understandable language. The
                    non-physical components, which maybe an operating system, a development language, database management system, network management software, set of computer
                    tools and utilities, or an application package, as well as the machine coded instructions that direct and control the different hardware facilities. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">36.</td>
                <td valign="top" colspan="7" class="t-j">
                    Software License - agreement between a user and a software house, giving details of the rights of the user to use or copy software (<i><a href="www.petercollin.com" style="font-size: 8">www.petercollin.com</a></i>); a legal right
                    granted for a company/agency to run a software program. For every software program used, a license is needed and granted to the user (company or agency) and is
                    documented in a license agreement (<i style="font-size: 8">www.microsoft.com/indic/licensing</i>). 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">37.</td>
                <td valign="top" colspan="7" class="t-j">
                    Software Packages – or “canned program” is a set of programs prepared for applications that are common to the needs of many organizations. This is made
                    available to users by the software manufacturer to include the operating instructions and documentation of the programs as part of the packages.               
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">38.</td>
                <td valign="top" colspan="7" class="t-j">
                    Telecommunication – refers to the transmission of electronic signals; electronic transmission of any type of electronic information (voice, image, video, data, etc.). The
                    movement of information in the form of voice, text, image, video or all of these multimedia using electrical, electromagnetic wave and light technology. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">39.</td>
                <td valign="top" colspan="7" class="t-j">
                    Web Hosting – the business of housing, serving, and maintaining files for one or more websites <i style="font-size: 8">(“What is?Com’s Encyclopedia of Technology Terms; Que Publishing 2002)</i>.
                                       
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">40.</td>
                <td valign="top" colspan="7" class="t-j">
                    Workstation – a networked personal computing device with more power than a standard IBM PC or Macintosh. Typically, a workstation has an operating system such as
                    UNIX that is capable of running several tasks at the same time. It has several megabytes of memory and a large high-resolution display.                   
                </td>
            </tr>
        </table>
    </div>

    {{-- PAGE BREAK --}}
    <div class="page-break"></div>

    {{-- GENERAL INSTRUCTIONS--}}
    <div class="cover-num">iv</div>
    <div class="header-container-cover t-c">
        <img src="{{public_path('storage/assets/dict_logo_cover.jpg')}}" alt="Agency Logo" height="80px">
    </div>
    <div class="container-cover" style="border: 2px black solid; width: 900px;">
        <h3 class="t-c">GENERAL INSTRUCTIONS</h3>
        <table class="table-list" style="margin-left: 10px; margin-right: 10px; margin-bottom: 20px; width: 96%; font-size: 9.5;">
            <tr>
                <td style="width: 25px;"></td>
                <td style="width: 25px;"></td>
                <td style="width: 33px;"></td>
                <td style="width: 41px;"></td>
                <td style="width: 41px;"></td>
                <td style="width: 30px;"></td>
                <td style="width: 25px;"></td>
                <td></td>
            </tr>
            <tr class="section-a">
                <td valign="top">1.</td>
                <td valign="top" colspan="7" class="t-j">
                    This Template is prescribed primarily to guide government agencies to formulate and present its ISSP in brief. Government agencies may
                    provide information that could add better clarity to the ISSP. The ISSP Template Revised 2014 contains the basic information that is required by
                    the government and therefore does not inhibit the agency from making their ISSPs more complex for other purposes.                     
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">2.</td>
                <td valign="top" colspan="7" class="t-j">
                    The agency must submit one hard copy of the initial ISSP to DICT for review and evaluation, together with a transmittal letter signed by the
                    agency head and addressed to the Secretary, Department of Information and Communications Technology, DICT Bldg., C.P. Garcia Ave., U.P.
                    Campus, Diliman, Quezon City. The ISSP shall also be emailed to a issp@dict.gov.ph/secretariat@mithi.gov.ph.                     
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">3.</td>
                <td valign="top" colspan="7" class="t-j">
                    In the cover page: 
                </td>
            </tr>
            <tr class="section-a">
                <td></td>
                <td valign="top">3.1</td>
                <td valign="top" colspan="6" class="t-j">
                    State full name of the agency if the ISSP covers only an attached agency/bureau.  
                </td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">3.2</td>
                <td valign="top" colspan="6" class="t-j">
                    State full name of the person who actually prepared the ISSP. If it is a technical working group or committee, state the name of the
                    group/committee head. Indicate his/her e-mail address. 
                </td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">3.3</td>
                <td valign="top" colspan="6" class="t-j">
                    The ISSP must be approved and signed by the Head of Agency, or Chairman of the Board, or SUC President, as the case maybe. 
                </td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">3.4</td>
                <td valign="top" colspan="6" class="t-j">
                    Indicate the URL/website of the agency. 
                </td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">3.5</td>
                <td valign="top" colspan="6" class="t-j">
                    Please check appropriate box to describe the scope of the ISSP. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">4.</td>
                <td valign="top" colspan="7" class="t-j">
                    Once the ISSP is complete and complied with requirements as per review and evaluation of DICT, then the agency must submit two (2) hard
                    copies of the final ISSP to the DICT for endorsement and a soft copy in CD (pdf or doc file).                                  
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">5.</td>
                <td valign="top" colspan="7" class="t-j">
                    Once the ISSP is complete and complied with requirements as per review and evaluation of DICT, then the agency must submit two (2) hard
                    copies of the final ISSP to the DICT for endorsement and a soft copy in CD (pdf or doc file).                                  
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">6.</td>
                <td valign="top" colspan="7" class="t-j">
                    The ISSP Template Revised 2014 can be downloaded from the DICT website: http://www.dict.gov.ph. 
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">7.</td>
                <td valign="top" colspan="7" class="t-j">
                    For clarifications, please contact DICT at telephone nos. 920-01-01 local 3912 or 920-74-21 or send e-mail messages to <i><a href="issp@dict.gov.ph">issp@dict.gov.ph</a></i>;
                    secretariat@mithi.gov.ph.                                                   
                </td>
            </tr>
            <tr class="section-a">
                <td valign="top">8.</td>
                <td valign="top" colspan="7" class="t-j">
                    DICT may release ICT Advisories on any updates to this Template.                                 
                </td>
            </tr>
        </table>
    </div>


    {{-- REPORT CONTENT --}}

    {{-- PAGE BREAK --}}
    <div class="page-break"></div>

    {{-- PART 1-A --}}
    {{-- Page Number --}}
    @php $pageCount = 1  @endphp
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
                                            {{ $part1a['agency_profile']->legal ?? ''}}
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <div>
                                        Functions
                                        <p class="no-margin">
                                            {{ $part1a['agency_profile']->function ?? ''}}
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li>
                            Vision Statement
                            <div>
                                <p class="indent-75 no-margin">
                                    {{ $part1a['agency_profile']->vision ?? ''}}
                                </p>
                            </div>
                        </li>
                        <li>
                            Mission Statement
                            <div class="indent-75">
                                <p class="no-margin">
                                    {{ $part1a['agency_profile']->mission ?? ''}}
                                </p>
                            </div>
                        </li>
                        <li>Major Final Outputs</li>
                        <div>
                            <table class="table-3c indent-50">
                                @php $counter = 1; @endphp
                                    @foreach ($part1a['mfo'] as $item)
                                       @if ($item->mfo != null)
                                        <tr>
                                                <td>MFO {{ $counter++ }}</td>
                                                <td>:</td>
                                                <td>{{ $item->mfo }}</td>
                                            </tr>
                                       @endif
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
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
                                @if ($part1b->isp_position != null)
                                    <li class="no-margin">
                                        <div>
                                            {{ $part1b->isp_position }}
                                        </div>
                                    </li>
                                @endif
                                @if ($part1b->isp_office != null)
                                    <li class="no-margin">
                                        <div>
                                            {{ $part1b->isp_office }}
                                        </div>
                                    </li>
                                @endif
                                @if ($part1b->isp_email != null)
                                    <li class="no-margin">
                                        <div>
                                            {{ $part1b->isp_email }}
                                        </div>
                                    </li>
                                @endif
                                @if ($part1b->isp_contact != null)
                                    <li class="no-margin">
                                        <div>
                                            {{ $part1b->isp_contact }}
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
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
        <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
            <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
        <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
            <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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

    {{-- PART 3-A --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum"> Page {{ $pageCount++ }} of {{ $pages }} </div>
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
            <ol class="A">
                <li><b>INTERNAL ICT PROJECTS</b>
                    @if($part3a->isEmpty())
                        <p>No projects found.</p>
                    @else
                        @foreach($part3a as $project)
                            <table class="part3a">
                                <colgroup>
                                    <col>
                                    <col>
                                </colgroup>
                                <tr>
                                    <th>1 {{ $project->prj_name }}</th>
                                    <th>RANK: {{ $project->prj_rank }}</th>
                                </tr>
                                <tr>
                                    <th>2 OBJECTIVES</th>
                                    <td>{{ $project->prj_objectives }}</td>
                                </tr>
                                <tr>
                                    <th>3 DURATION</th>
                                    <td>{{ $project->prj_yr_start }} - {{ $project->prj_yr_end }}</td> 
                                </tr>
                                <tr>
                                    <th>4 DELIVERABLES</th>
                                    <td>{{ $project->prj_deliverables }}</td>
                                </tr>
                            </table>
                        @endforeach
                    @endif
                </li>
            </ol>
        </div>
    </div>

    {{-- PART 3-B --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum"> Page {{ $pageCount++ }} of {{ $pages }} </div>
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
            <ol class="B">
                <li><b>CROSS-AGENCY ICT PROJECTS</b>
                    @if($part3b->isEmpty())
                    <p>No projects found.</p>
                    @else
                        @foreach($part3b as $project)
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

    {{-- PART 3-C --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum"> Page {{ $pageCount++ }} of {{ $pages }} </div>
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
            <ol class="C">
                <li><b>PERFORMANCE MEASUREMENT FRAMEWORK</b>
                    <table class="part3c">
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
                        @foreach ($part3c as $item)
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
                        @foreach ($part3c as $item)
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
                        @foreach ($part3c as $item)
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

    {{-- PART 4-A --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum"> Page {{ $pageCount++ }} of {{ $pages }} </div>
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
            <ol class="A">
                <li><b>DEPLOYMENT OF ICT EQUIPMENT AND SERVICES</b>
                    <!-- Table starts here -->
                    <table class="part4a">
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

    {{-- PART 4-B --}}
    <div class="page-break"></div>
        {{-- Page Number --}}
        <div class="pagenum"> Page {{ $pageCount++ }} of {{ $pages }} </div>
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
                <h4>PART IV. RESOURCE REQUIREMENTS</h4>
            </div>
            {{-- Content --}}
            <div class="message-body">
                <ol class="B">
                    <li><b>ICT ORGANIZATIONAL STRUCTURE</b>
                        <ol>
                            <li>EXISTING ICT ORGANIZATIONAL STRUCTURE
                            </li>
                            @if ($part4b['agency_profile']->agn_ict_orgchart != null)
                            <img class="chart" src="{{public_path('storage/file_uploads/' . $part4b['agency_profile']->agn_ict_orgchart)}}" alt="">
                            @endif
                            <li>
                                PROPOSED ICT ORGANIZATIONAL STRUCTURE
                            </li>
                            @if ($part4b['diagrams']->ssp_ict_orgchart != null)
                            <img class="chart" src="{{public_path('storage/file_uploads/' . $part4b['diagrams']->ssp_ict_orgchart)}}" alt="">
                            @endif
                            <li>
                                PLACEMENT OF THE PROPOSED ICT ORGANIZATIONAL STRUCTURE IN THE AGENCY ORGANIZATIONAL CHART
                            </li>
                            @if ($part4b['diagrams']->ssp_ict_orgplcmnt != null)
                            <img class="chart" src="{{public_path('storage/file_uploads/' . $part4b['diagrams']->ssp_ict_orgplcmnt)}}" alt="">
                            @endif
                        </ol>
                        
                    </li>
    
                </ol>
            </div>
        </div>


    {{-- PART 5-A --}}
    <div class="page-break"></div>
    {{-- Page Number --}}
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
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