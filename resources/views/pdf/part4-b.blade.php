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
                <h3> {{ $header['cy'] }} </h3>
            </div>
            <hr>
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
        <h4>PART IV. RESOURCE REQUIREMENTS</h4>
    </div>
    {{-- Content --}}
    <div class="message-body">
        <h3 style="margin-left: 90px"><b>B.  ICT ORGANIZATIONAL STRUCTURE</b></h1>
        <p style="margin-left: 120px">B.1 EXISTING ICT ORGANIZATIONAL STRUCTURE</p>
        {{-- Existing ICT Organizational Structure --}}
        @if ($part4b['agency_profile'] && $part4b['agency_profile']->agn_ict_orgchart)
            <img style="margin-left: 120px;max-width:720px;height:420px" src="{{public_path('storage/file_uploads/' . $part4b['agency_profile']->agn_ict_orgchart)}}" alt="">
        @else
            <h4 class="t-c">No entry found on the database</h4>
        @endif
        <div class="indent-100">
            {{-- Proposed ICT Organizational Structure --}}
            @if ($part4b['diagrams'] && $part4b['diagrams']->ssp_ict_orgchart)
                <div class="page-break"></div> <!-- Add page break for separation -->
                <p style="margin-left: 20px">
                    B.2 PROPOSED ICT ORGANIZATIONAL STRUCTURE
                </p>
                <img style="margin-left: 20px;max-width:720px;height:420px" src="{{public_path('storage/file_uploads/' . $part4b['diagrams']->ssp_ict_orgchart)}}" alt="">
            @else
                <p style="margin-left: 20px">
                    B.2 PROPOSED ICT ORGANIZATIONAL STRUCTURE
                </p>
                <h4 class="t-c">No entry found on the database</h4>
            @endif
            {{-- Placement in Agency Organizational Chart --}}
            @if ($part4b['diagrams'] && $part4b['diagrams']->ssp_ict_orgplcmnt)
                <div class="page-break"></div> <!-- Add page break for separation -->
                <p style="margin-left: 20px">
                    B.3 PLACEMENT OF THE PROPOSED ICT ORGANIZATIONAL STRUCTURE IN THE AGENCY ORGANIZATIONAL CHART
                </p>
                <img style="margin-left: 20px;max-width:720px;height:420px" src="{{public_path('storage/file_uploads/' . $part4b['diagrams']->ssp_ict_orgplcmnt)}}" alt="">
            @else
                 <p style="margin-left: 20px">
                    B.3 PLACEMENT OF THE PROPOSED ICT ORGANIZATIONAL STRUCTURE IN THE AGENCY ORGANIZATIONAL CHART
                </p>
                <h4 class="t-c">No entry found on the database</h4>
            @endif
        </div>
        <div></div>
    </div>
</div>