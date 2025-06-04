@if (count($part5a) > 0 && auth()->user()->usr_level <= 1)
    {{-- Page Number --}}
    @php
    if(!isset($pages)) {
        $pages = 1;
    }
    $MARGIN = 32;
    $CELL = 17;
    $EXTRA_LINE = 14;
    $agencies = $part5a->pluck('prj_agn_id')->unique()->values();
    $agencyCount = count($agencies);
    $counter = 0;
    @endphp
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
                <ol class="A">
                    <li>
                        <b>ICT PROJECTS IMPLEMENTATION SCHEDULE</b>
                    </li>
                </ol>
                @while ($buffer > 0 && $counter < $agencyCount)
                    @php
                        $projectCount = $part5a->where('prj_agn_id', $agencies[$counter])->count();
                            if ($buffer < ($projectCount * $CELL) + $MARGIN) {
                                break;
                            }
                    @endphp
                    @if ($agencyNames != null)
                        <h4 class="m-0 indent-75" style="margin-bottom: 8px;">{{ $agencyNames[$agencies[$counter]] }}</h4>
                    @endif
                    <table class="table-plain">
                        <tr>
                            <th style="width: 340px;">NAME OF ICT PROJECT/S</th>
                            @php 
                                $width = ((370 - (($header['years'] + 1) * 20)) / ($header['years'] + 1));
                                $yearCount = $header['yearStart'];
                                $buffer -= $MARGIN + $CELL;
                            @endphp
                            @for ($year = 1; $year < $header['years'] + 2; $year++)
                                <th style="width: {{ $width }}px;">{{ $yearCount++ }}</th>
                            @endfor
                        </tr>
                        @php
                            $parent = 1;
                        @endphp
                        @foreach($part5a as $project)
                            @if ($project->prj_agn_id == $agencies[$counter])
                                <tr>
                                    <td style="padding: 2px 10px;">
                                        <span style="margin-right: 3px; font-style: italic;"> {{ $parent++ . "." }} </span> 
                                        {{ $project->prj_name }}
                                        @php
                                            $charCount = Str::length($project->prj_name);
                                            $lineCount = $charCount < 60 ? 0 : ceil($charCount / 60);
                                            $buffer -= $CELL + ($lineCount * $EXTRA_LINE);
                                        @endphp
                                    </td>
                                    @for ($year = 1; $year < $header['years'] + 2; $year++)
                                        <td @class([
                                            'greyed' => ($header['yearStart'] + $year - 1 >= $project->prj_yr_start) && ($header['yearStart'] + $year - 1 <= $project->prj_yr_end)
                                        ])>
                                            &nbsp;
                                        </td>
                                    @endfor
                                </tr>
                            @endif
                        @endforeach
                    </table>
                    <div style="margin-bottom: 10px"></div>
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
            <ol class="A">
                <li>
                    <b>ICT PROJECTS IMPLEMENTATION SCHEDULE</b>
                </li>
            </ol>
            <table class="table-plain">
                <tr>
                    <th style="width: 340px;">NAME OF ICT PROJECT/S</th>
                    @php 
                        $width = ((370 - (($header['years'] + 1) * 20)) / ($header['years'] + 1));
                        $yearCount = $header['yearStart'];
                    @endphp
                    @for ($year = 1; $year < $header['years'] + 2; $year++)
                        <th style="width: {{ $width }}px;">{{ $yearCount++ }}</th>
                    @endfor
                </tr>
                @for ($i = 0; $i < 10; $i++)
                    <tr>
                        <td>&nbsp;</td>
                        @for ($year = 1; $year < $header['years'] + 2; $year++)
                            <td>&nbsp;</td>
                        @endfor
                    </tr>
                @endfor
            </table>
            <div style="margin-bottom: 50px"></div>
        </div>
    </div>
@endif