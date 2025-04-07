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
@if($part3a->where('prj_category', '1')->isNotEmpty())
    <ol class="A">
        <li><b>INTERNAL ICT PROJECTS</b></li>
    </ol>
    @foreach($part3a as $project)
        @if ($project->prj_category == '1') <!-- Internal ICT Projects -->
            <table class="part3a">
                <colgroup>
                    <col>
                    <col>
                </colgroup>
                <tr>
                    <th>NAME / TITLE</th>
                    <td><b>{{ $project->prj_rank }} </b> {{ $project->prj_name }}</td>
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
@else
    <p style="margin-left:35px"></p>
@endif

{{-- GIA Projects Section --}}
@if($part3a->where('prj_category', '2')->isNotEmpty())
    <ol class="GIA">
        <li><b>GRANTS-IN-AID (GIA) PROJECTS</b></li>
    </ol>
    @foreach($part3a as $project)
        @if ($project->prj_category == '2') <!-- GIA Projects -->
            <table class="part3a">
                <colgroup>
                    <col>
                    <col>
                </colgroup>
                <tr>
                    <th>NAME/TITLE</th>
                    <td><b>{{ $project->prj_rank }} </b> {{ $project->prj_name }}</td>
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
@else
    <p style="margin-left:35px"></p>
@endif

{{-- GAA Projects Section --}}
@if($part3a->where('prj_category', '4')->isNotEmpty())
    <ol class="GAA">
        <li><b>GENERAL APPROPRIATIONS ACT(GAA) PROJECTS</b></li>
    </ol>
    @foreach($part3a as $project)
        @if ($project->prj_category == '4') <!-- The GAA Projects -->
            <table class="part3a">
                <colgroup>
                    <col>
                    <col>
                </colgroup>
                <tr>
                    <th>NAME/TITLE</th>
                    <td><b>{{ $project->prj_rank }} </b> {{ $project->prj_name }}</td>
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
@else
    <p style="margin-left:35px">.</p>
@endif
    </div>
</div>
