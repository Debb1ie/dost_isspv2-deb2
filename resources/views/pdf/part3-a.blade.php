{{-- Page Number --}}
@php
    if(!isset($pages)) {
        $pages = 1;
    }
@endphp
<!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->
@if($is_generate_all == false)
{{-- Header --}}
<div class="header">
    <div class="logo">
        @include('pdf.logo')
    </div>
    <div class="title">
        <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
        <h3>{{ $header['cy'] }}</h3>
    </div>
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
        <h4>PART III. DETAILED DESCRIPTION OF ICT PROJECTS</h4>
    </div>
    {{-- Content --}}
    <div class="message-body">
        {{-- Internal ICT Projects Section --}}
        <ol class="A">
            <li><b>INTERNAL ICT PROJECTS</b></li>
        </ol>

        @if($part3a->isEmpty())
        <p style="margin-left:35px">No Internal ICT projects found.</p>
        @else
            @php
                $agencyName = null;
            @endphp
            @foreach($part3a as $project)
                @if ($project->prj_category == '1') <!-- Internal ICT Projects -->
                    @if ($agencyNames != null && $agencyName != $agencyNames[$project->prj_agn_id] && auth()->user()->usr_level <= 1)
                    <h4 class="m-0" style="margin-bottom: 8px; margin-left: 10px; margin-top: 12px;">{{ $agencyNames[$project->prj_agn_id] }}</h4>
                    @php
                        $agencyName = $agencyNames[$project->prj_agn_id];
                    @endphp
                    @endif
                    <table class="part3a">
                        <colgroup>
                            <col>
                            <col>
                        </colgroup>
                        <tr>
                            <th>NAME / TITLE</th>
                            <td><b>{{ $project->prj_rank }} {{ $project->prj_name }}</b></td>
                        </tr>
                        <tr>
                            <th>OBJECTIVES</th>
                            <td>{{ $project->prj_objectives }}</td>
                        </tr>
                        <tr>
                            <th>DURATION</th>
                            <td>{{ $project->prj_yr_start }} - {{ $project->prj_yr_end }}</td>
                        </tr>
                        <tr>
                            <th>DELIVERABLES</th>
                            <td>{{ $project->prj_deliverables }}</td>
                        </tr>
                    </table>
                @endif
            @endforeach
        @endif

        {{-- GIA Projects Section --}}
        <ol class="GIA">
            <li><b>GRANTS-IN-AID (GIA) PROJECTS</b></li>
        </ol>

        @if($part3a->where('prj_category', '2')->isEmpty())
        <p style="margin-left:35px">No GIA projects found.</p>
        @else
            @foreach($part3a as $project)
                @if ($project->prj_category == '2') <!-- GIA Projects -->
                    <table class="part3a">
                        <colgroup>
                            <col>
                            <col>
                        </colgroup>
                        <tr>
                            <th>NAME/TITLE</th>
                            <td><b>{{ $project->prj_rank }} {{ $project->prj_name }}</b></td>
                        </tr>
                        <tr>
                            <th>OBJECTIVES</th>
                            <td>{{ $project->prj_objectives }}</td>
                        </tr>
                        <tr>
                            <th>DURATION</th>
                            <td>{{ $project->prj_yr_start }} - {{ $project->prj_yr_end }}</td>
                        </tr>
                        <tr>
                            <th>DELIVERABLES</th>
                            <td>{{ $project->prj_deliverables }}</td>
                        </tr>
                    </table>
                @endif
            @endforeach
        @endif

        {{-- GAA Projects Section --}}
        <ol class="GAA">
            <li><b>GENERAL APPROPRIATIONS ACT(GAA) PROJECTS</b></li>
        </ol>

        @if($part3a->where('prj_category', '4')->isEmpty())
        <p style="margin-left:35px">No GAA projects found.</p>
        @else
            @foreach($part3a as $project)
                @if ($project->prj_category == '4') <!-- The GAA Projects -->
                    <table class="part3a">
                        <colgroup>
                            <col>
                            <col>
                        </colgroup>
                        <tr>
                            <th>NAME/TITLE</th>
                            <td><b>{{ $project->prj_rank }} {{ $project->prj_name }}</b></td>
                        </tr>
                        <tr>
                            <th>OBJECTIVES</th>
                            <td>{{ $project->prj_objectives }}</td>
                        </tr>
                        <tr>
                            <th>DURATION</th>
                            <td>{{ $project->prj_yr_start }} - {{ $project->prj_yr_end }}</td>
                        </tr>
                        <tr>
                            <th>DELIVERABLES</th>
                            <td>{{ $project->prj_deliverables }}</td>
                        </tr>
                    </table>
                @endif
            @endforeach
        @endif
    </div>
</div>
