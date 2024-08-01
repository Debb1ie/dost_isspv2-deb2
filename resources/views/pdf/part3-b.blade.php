{{-- Page Number --}}
@php
    if(!isset($pages)) {
        $pages = 1;
    }
@endphp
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