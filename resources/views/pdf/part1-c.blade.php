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
        <!-- <hr> -->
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
        <h4>PART I. ORGANIZATIONAL PROFILE</h4>
    </div>
    {{-- Content --}}
    <div class="message-body">
        <ol class="C">
            <li>
                <b>THE DEPARTMENT/ AGENCY AND ITS ENVIRONMENT (FUNCTIONAL INTERFACE CHART)</b>
            </li>
        </ol>
        @if ($part1c->func_chart)
            <div style="text-align:center">
                <img class="chart" src="{{public_path('storage/file_uploads/' . $part1c->func_chart)}}" alt="Functional Interface Chart">
            </div>
            <!-- <div style="margin-bottom: 450px"></div> -->
        @else
            <div style="margin-bottom: 100px"></div>
            <h3 class="t-c">No entry found on the database</h3>
            <div style="margin-bottom: 250px"></div>
        @endif
    </div>
</div>