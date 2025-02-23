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
        @if ($part2d)
            <!-- Existing Network Layout -->
            <ol class="D">
                <li><b>NETWORK LAYOUT (Existing Network Layout)</b></li>
            </ol>

            <div style="text-align: center;">
                @if (!empty($part2d->existing_ntwrklayout))
                    <img class="chart" src="{{ public_path('storage/file_uploads/' . $part2d->existing_ntwrklayout) }}"
                        alt="Existing Network Layout">
                @else
                    <h3 class="t-c">No entry found in the database</h3>
                @endif
            </div>

            <div style="page-break-after: always;"></div>

            <!-- Proposed Network Layout -->
            <ol class="D">
                <li><b>NETWORK LAYOUT (Proposed Network Layout)</b></li>
            </ol>

            <div style="text-align: center;">
                @if (!empty($part2d->ntwrklayout))
                    <img class="chart" src="{{ public_path('storage/file_uploads/' . $part2d->ntwrklayout) }}"
                        alt="Proposed Network Layout">
                @else
                    <h3 class="t-c">No entry found in the database</h3>
                @endif
            </div>
        @else
            <div style="margin-bottom: 100px;"></div>
            <h3 class="t-c">No entry found in the database</h3>
            <div style="margin-bottom: 250px;"></div>
        @endif
    </div>

</div>
