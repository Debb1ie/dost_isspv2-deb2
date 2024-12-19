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
        <h4>PART IV. RESOURCE REQUIREMENTS</h4>
    </div>
    {{-- Content --}}
    <div class="message-body">
        <h3 style="margin-left: 90px"><b>B.  ICT ORGANIZATIONAL STRUCTURE</b></h1>
        <p style="margin-left: 120px">B.1 EXISTING ICT ORGANIZATIONAL STRUCTURE
        </p>
        @if ($part4b['agency_profile'] && $part4b['agency_profile']->agn_ict_orgchart)
            <img style="margin-left: 120px" class="chart" src="{{public_path('storage/file_uploads/' . $part4b['agency_profile']->agn_ict_orgchart)}} " alt="">
            <!-- <div style="margin-bottom: 250px"></div> -->
        @else
            <div style="margin-bottom: 120px"></div>
            <h3 class="t-c">No entry found on the database</h3>
            <!-- <div style="margin-bottom: 250px"></div> -->
        @endif  
        <p style="margin-left: 120px">
            B.2 PROPOSED ICT ORGANIZATIONAL STRUCTURE
        </p>
        @if ($part4b['diagrams'] && $part4b['diagrams']->ssp_ict_orgchart)
            <img style="margin-left: 120px" class="chart" src="{{public_path('storage/file_uploads/' . $part4b['diagrams']->ssp_ict_orgchart)}} " alt="">
            <!-- <div style="margin-bottom: 250px"></div> -->
        @else
            <div style="margin-bottom: 120px"></div>
            <h3 class="t-c">No entry found on the database</h3>
            <!-- <div style="margin-bottom: 250px"></div> -->
        @endif 
        <p style="margin-left: 120px">
            B.3 PLACEMENT OF THE PROPOSED ICT ORGANIZATIONAL STRUCTURE IN THE AGENCY ORGANIZATIONAL CHART
        </p>
        @if ($part4b['diagrams'] && $part4b['diagrams']->ssp_ict_orgplcmnt)
            <img style="margin-left: 120px" class="chart" src="{{public_path('storage/file_uploads/' . $part4b['diagrams']->ssp_ict_orgplcmnt)}} " alt="">
            <!-- <div style="margin-bottom: 250px"></div> -->
        @else
            <div style="margin-bottom: 120px"></div>
            <h3 class="t-c">No entry found on the database</h3>
            <!-- <div style="margin-bottom: 250px"></div> -->
        @endif
    </div>
</div>