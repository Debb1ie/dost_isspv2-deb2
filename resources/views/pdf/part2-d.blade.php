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
        <h4>PART II. INFORMATION SYSTEMS (ISs) STRATEGY</h4>
    </div>
    {{-- Content --}}
    <div class="message-body">
        <ol class="D">
            <li>
                <b>NETWORK LAYOUT</b>
            </li>
        </ol>
        @if ($part2d && $part2d->ntwrklayout && $part2d->existing_ntwrklayout)
            <p>Existing Network Layout</p>
            <div style="text-align: center;">
                <img class="chart" src="{{ public_path('storage/file_uploads/' . $part2d->existing_ntwrklayout) }}"
                    alt="Network Layout">
            </div>
            <p>Proposed Network Layout</p>
            <div style="text-align: center;">
                <img class="chart" src="{{ public_path('storage/file_uploads/' . $part2d->ntwrklayout) }}"
                    alt="Network Layout">
            </div>
        @else
            <div style="margin-bottom: 100px"></div>
            <h3 class="t-c">No entry found on the database</h3>
            <div style="margin-bottom: 250px"></div>
        @endif
    </div>
</div>
