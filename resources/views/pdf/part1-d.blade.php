
@php
    if(!isset($pages)){
        $pages = 1;
    }
    $agencyName = '';
@endphp
@if (is_countable($part1d))
    @foreach ($part1d as $item)
        @if (!($loop->first))
            <div class="page-break"></div>
        @endif
        {{-- Page Number --}}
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
                    @if ($agencyName != $item->agency)
                        <p class="m-0" style="font-style: bold"> {{ $item->agency }} </p>
                        @php 
                            $agencyName = $item->agency; 
                        @endphp    
                    @endif
                    @php echo $item->ict_situation ?? '' @endphp
                </div>
                <div></div>
            </div>
        </div>
    @endforeach
@else
    {{-- Page Number --}}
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
                @php echo $part1d->ict_situation ?? '' @endphp
            </div>
            <div></div>
        </div>
    </div>
@endif