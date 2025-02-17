{{-- Page Number --}}
@php
    if (!isset($pages)) {
        $pages = 1;
    }
@endphp
<!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->
@if ($is_generate_all == false)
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
        <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
    </div>
    {{-- Content --}}
    <div class="message-body">
        <ol class="A" style="margin-left: 50px">
            <li>
                <b>CONCEPTUAL FRAMEWORK FOR INFORMATION SYSTEMS (DIAGRAM OF IS INTERFACE)</b>
            </li>
        </ol>
        @if ($part2a && $part2a->isdiagram)
            <div style="text-align: center;">
                <img class="chart" src="{{ public_path('storage/file_uploads/' . $part2a->isdiagram) }}"
                    alt="IS Interface Diagram">
            </div>
        @else
            <div style="margin-bottom: 100px"></div>
            <h3 class="t-c">No Entry on the database</h3>
            <div style="margin-bottom: 250px"></div>
        @endif

        {{-- Proposed Network Diagram Section --}}
        <div style="margin-top: 50px">
            <b style="margin-left: 50px">Proposed Network Diagram</b>

            @if ($part2a && $part2a->ntwrk_layout)
                <div style="text-align: center;">
                    <img class="chart" src="{{ public_path('storage/file_uploads/' . $part2a->ntwrk_layout) }}"
                        alt="Proposed Network Diagram">
                </div>
            @else
                <div style="margin-bottom: 100px"></div>
                <h3 class="t-c">No Entry on the database</h3>
                <div style="margin-bottom: 250px"></div>
            @endif
        </div>
    </div>
</div>
