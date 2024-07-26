<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $header['title'] }} </title>
    @include('pdf.style')
</head>
<body>

    @include('pdf.cover')


    {{-- REPORT CONTENT --}}

    {{-- PAGE BREAK --}}
    <div class="page-break"></div>

    {{-- PART 1-A --}}
    {{-- Page Number --}}
    @php $pageCount = 1  @endphp
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
    {{-- Header --}}
    <div class="header">
        <div class="logo">
            @include('pdf.logo')
        </div>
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