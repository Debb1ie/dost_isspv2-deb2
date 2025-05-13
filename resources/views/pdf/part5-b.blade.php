@php
    if(!isset($pages)) {
        $pages = 1;
    }
    $MARGIN = 32;
    $CELL = 17;
    $EXTRA_LINE = 14;
    $agencies = $part5b->pluck('sys_agn_id')->unique()->values();
    $agencyCount = count($agencies);
    $counter = 0;
    $buffer = 390; // Initialize buffer
@endphp
@if (empty($part5b))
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
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
                <ol class="B">
                    <li>
                        <b>INFORMATION SYSTEMS (IS) IMPLEMENTATION SCHEDULE</b>
                    </li>
                </ol>
            <div style="margin-bottom: 100px"></div>
            <h3 class="t-c">No Entry on the database</h3>
            <div style="margin-bottom: 250px"></div>
        </div>
    </div>
@else
    @if (count($part5b) > 0 && auth()->user()->usr_level <= 1)
        {{-- Page Number --}}
        @while ($counter < $agencyCount)
            @if ($counter > 0)
                <div class="page-break"></div>
            @endif
            @php 
                $buffer = 390;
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
                    <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
                </div>
                {{-- Content --}}
                <div class="message-body">
                    <ol class="B">
                        <li>
                            <b>INFORMATION SYSTEMS (IS) IMPLEMENTATION SCHEDULE</b>
                        </li>
                    </ol>
                    @while ($buffer > 0 && $counter < $agencyCount)
                        @php
                            $sysCount = $part5b->where('sys_agn_id', $agencies[$counter])->count();
                                if ($buffer < ($sysCount * $CELL) + $MARGIN) {
                                    break;
                                }
                        @endphp
                        @if ($agencyNames != null)
                            <h4 class="m-0 indent-75" style="margin-bottom: 8px;">{{ $agencyNames[$agencies[$counter]] }}</h4>
                        @endif
                        @php
                            $years = range($header['yearStart'], $header['yearStart'] + $header['years']);
                            $yearChunks = array_chunk($years, 3); // Split years into chunks of 3
                        @endphp

                        @foreach ($yearChunks as $chunkIndex => $yearChunk)
                            @if ($chunkIndex > 0)
                                <div class="page-break"></div>
                            @endif

                            <table class="table-plain">
                                <tr>
                                    <th style="width: 340px; text-align: center;">NAME OF INFORMATION SYSTEM/S <br> SUB-SYSTEMS OR MODULES</th>
                                    @php
                                        $width = (370 - (count($yearChunk) * 20)) / count($yearChunk);
                                    @endphp
                                    @foreach ($yearChunk as $year)
                                        <th style="width: {{ $width }}px; text-align: center;">{{ $year }}</th>
                                    @endforeach
                                </tr>

                                @foreach ($part5b as $system)
                                    @if ($system->sys_parent == null)
                                        <tr>
                                            <td>
                                                {{ $system->sys_name }}
                                                @php
                                                    $charCount = Str::length($system->sys_name);
                                                    $lineCount = $charCount < 60 ? 0 : ceil($charCount / 60);
                                                    $buffer -= $CELL + ($lineCount * $EXTRA_LINE);
                                                @endphp
                                            </td>
                                            @foreach ($yearChunk as $year)
                                                <td @class([
                                                    'greyed' => ($year >= $system->sys_yr_start) && ($year <= $system->sys_yr_end)
                                                ])>
                                                    &nbsp;
                                                </td>
                                            @endforeach
                                        </tr>
                                        @foreach ($part5b as $subsystem)
                                            @if ($subsystem->sys_parent == $system->sys_id)
                                                <tr>
                                                    <td style="padding-left: 35px;">
                                                        {{ $subsystem->sys_name }}
                                                        @php
                                                            $charCount = Str::length($subsystem->sys_name);
                                                            $lineCount = $charCount < 54 ? 0 : ceil($charCount / 54);
                                                            $buffer -= $CELL + ($lineCount * $EXTRA_LINE);
                                                        @endphp
                                                    </td>
                                                    @foreach ($yearChunk as $year)
                                                        <td @class([
                                                            'greyed' => ($year >= $subsystem->sys_yr_start) && ($year <= $subsystem->sys_yr_end)
                                                        ])>
                                                            &nbsp;
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            </table>
                            <div style="margin-bottom: 10px"></div>
                        @endforeach
                        @php
                            $counter++;
                        @endphp                
                    @endwhile
                    <div style="margin-bottom: 40px"></div>    
                </div>
            </div>
        @endwhile
    @else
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
                <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
            </div>
            {{-- Content --}}
            <div class="message-body">
                <ol class="B">
                    <li>
                        <b>INFORMATION SYSTEMS (IS) IMPLEMENTATION SCHEDULE</b>
                    </li>
                </ol>
                @php
                    $years = range($header['yearStart'], $header['yearStart'] + $header['years']);
                    $yearChunks = array_chunk($years, 3); // Split years into chunks of 3
                @endphp

                @foreach ($yearChunks as $chunkIndex => $yearChunk)
                    @if ($chunkIndex > 0)
                        <div class="page-break"></div>
                    @endif

                    <table class="table-plain">
                        <tr>
                            <th style="width: 340px; text-align: center;">NAME OF INFORMATION SYSTEM/S <br> SUB-SYSTEMS OR MODULES</th>
                            @php
                                $width = (370 - (count($yearChunk) * 20)) / count($yearChunk);
                            @endphp
                            @foreach ($yearChunk as $year)
                                <th style="width: {{ $width }}px; text-align: center;">{{ $year }}</th>
                            @endforeach
                        </tr>

                        @foreach ($part5b as $system)
                            @if ($system->sys_parent == null)
                                <tr>
                                    <td>
                                        {{ $system->sys_name }}
                                        @php
                                            $charCount = Str::length($system->sys_name);
                                            $lineCount = $charCount < 60 ? 0 : ceil($charCount / 60);
                                            $buffer -= $CELL + ($lineCount * $EXTRA_LINE);
                                        @endphp
                                    </td>
                                    @foreach ($yearChunk as $year)
                                        <td @class([
                                            'greyed' => ($year >= $system->sys_yr_start) && ($year <= $system->sys_yr_end)
                                        ])>
                                            &nbsp;
                                        </td>
                                    @endforeach
                                </tr>
                                @foreach ($part5b as $subsystem)
                                    @if ($subsystem->sys_parent == $system->sys_id)
                                        <tr>
                                            <td style="padding-left: 35px;">
                                                {{ $subsystem->sys_name }}
                                                @php
                                                    $charCount = Str::length($subsystem->sys_name);
                                                    $lineCount = $charCount < 54 ? 0 : ceil($charCount / 54);
                                                    $buffer -= $CELL + ($lineCount * $EXTRA_LINE);
                                                @endphp
                                            </td>
                                            @foreach ($yearChunk as $year)
                                                <td @class([
                                                    'greyed' => ($year >= $subsystem->sys_yr_start) && ($year <= $subsystem->sys_yr_end)
                                                ])>
                                                    &nbsp;
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    </table>
                    <div style="margin-bottom: 10px"></div>
                @endforeach
                <div style="margin-bottom: 50px"></div>
            </div>
        </div>
    @endif
@endif