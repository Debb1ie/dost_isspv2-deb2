
@php
    if(!isset($pages)){
        $pages = 1;
    }
    $agencyName = '';
    $agency = '';
    $ictSituation = '';
@endphp

@if (is_countable($part1d) && auth()->user()->usr_level <= 1)
    @foreach ($part1d as $key => $value)
        @if (!($loop->first))
            <div class="page-break"></div>
        @endif
        {{-- Page Number --}}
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
        @if ($key === 'agency')
            @php $agency = $value; @endphp
        @elseif ($key === 'ict_situation')
            @php $ictSituation = $value; @endphp
        @endif
        {{-- Body --}}
        <div class="container">
            {{-- Subtitle --}}
            <div class="subtitle-container">
                <h4>PART I. ORGANIZATIONAL PROFILE</h4>
            </div>
            {{-- Content --}}
            <div class="message-body">
                <ol class="D">
                    <li>
                        <b>PRESENT ICT SITUATION (STRATEGIC CHALLENGES)</b>
                    </li>
                </ol>
                <div class="indent-100" style="margin-bottom: 50px; padding-right: 40px; text-align: justify;">
                    @if ($agencyName != $agency)
                        <p class="m-0" style="font-style: bold"> {{ $agency }} </p>
                        @php 
                            $agencyName = $agency; 
                        @endphp    
                    @endif
                    {!! $ictSituation !!}
                </div>
                <div></div>
            </div>
        </div>
    @endforeach
@else
    {{-- Page Number --}}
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
            <ol class="D">
                <li>
                    <b>PRESENT ICT SITUATION (STRATEGIC CHALLENGES)</b>
                </li>
            </ol>
            <div class="indent-100" style="margin-bottom: 50px; padding-right: 40px; text-align: justify;">
                @php echo $part1d['ict_situation'] ?? '' @endphp
            </div>
            <div></div>
        </div>
    </div>
@endif