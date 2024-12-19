<style>
    table {
        width: 90%;
        border-collapse: collapse;
        margin-left: 20px;
    }
    th, td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #ffffff;
    }
    th:first-child, td:first-child {
        width: 35%; 
    }
    th:last-child, td:last-child {
        width: 65%; 
    }
</style>

{{-- Page Number --}}
@php
    if(!isset($pages)) {
        $pages = 1;
    }
@endphp
<!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->
{{-- Header --}}
<div class="header">
    <div class="logo">
        @include('pdf.logo')
    </div>
    <div class="title">
        <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
        <h3> {{ $header['cy'] }} </h3>
    </div>
    <hr>
</div>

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
                    @php
                        $agencyName = null; 
                    @endphp
                    @foreach($part3b as $project)
                        @if ($agencyNames != null && $agencyName != $agencyNames[$project->prj_agn_id] && auth()->user()->usr_level <= 1)
                            <h4 class="m-0" style="margin-bottom: 8px; margin-left: 20px; margin-top: 12px;">{{ $agencyNames[$project->prj_agn_id] }}</h4>
                            @php
                                $agencyName = $agencyNames[$project->prj_agn_id];
                            @endphp
                        @endif
                        <table>
                            <colgroup>
                                <col>
                                <col>
                            </colgroup>
                            <tr>
                                <th>1  NAME/TITLE</th>
                                <td><b>RANK: {{ $project->prj_rank }}</b><br>{{ $project->prj_name }}</td>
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
                                <td>{{ $project->lead_agency_description }}</td>
                            </tr>
                            <tr>
                                <th>6   IMPLEMENTING AGENCIES</th>
                                <td>{{ $project->implementing_agency_descriptions }}</td>
                            </tr>
                        </table>
                    @endforeach
                @endif
            </li>
        </ol>
    </div>
</div>