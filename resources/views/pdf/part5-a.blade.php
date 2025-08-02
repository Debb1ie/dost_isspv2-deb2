@if (count($part5a) > 0 && auth()->user()->usr_level <= 1)
    @php
        $pages = $pages ?? 1;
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

        @php $buffer = 390; @endphp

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
                
            </div>
        @endif

        <div class="container">
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
            <div class="message-body">
                <ol class="A">
                    <li><b>ICT PROJECTS IMPLEMENTATION SCHEDULE</b></li>
                </ol>

                @while ($buffer > 0 && $counter < $agencyCount)
                    @php
                        $projectCount = $part5a->where('prj_agn_id', $agencies[$counter])->count();
                        if ($buffer < ($projectCount * $CELL) + $MARGIN) break;
                    @endphp

                    @if ($agencyNames)
                        <h4 class="indent-75">{{ $agencyNames[$agencies[$counter]] }}</h4>
                    @endif
                    @php
                        $maxTableWidthPx = 930;
                        $fixedProjectColPx = 340;
                        $yearColCount = $header['years'] + 1;
                        $remainingWidth = 100 - (($fixedProjectColPx / $maxTableWidthPx) * 100);
                        $yearColWidth = $remainingWidth / $yearColCount;

                        $baseFontSize = 16;
                        $fontSize = $yearColCount > 12 ? max(8, $baseFontSize - ($yearColCount - 12)) : $baseFontSize;

                        $yearCount = $header['yearStart'];
                    @endphp
                    <table class="table-plain" style="width: {{ $maxTableWidthPx }}px; font-size: {{ $fontSize }}px; table-layout: fixed; border-collapse: collapse;">
                        <tr>
                            <th style="width: {{ $fixedProjectColPx }}px;">NAME OF ICT PROJECT/S</th>
                            @for ($year = 1; $year < $yearColCount; $year++)
                                <th style="width: {{ $yearColWidth }}%; text-align: center;">{{ $yearCount++ }}</th>
                            @endfor
                        </tr>

                        @foreach($part5a as $project)
                            @if ($project->prj_agn_id == $agencies[$counter])
                                <tr>
                                    <td>{{ $project->prj_name }}</td>
                                    @php
                                        $charCount = Str::length($project->prj_name);
                                        $lineCount = ceil($charCount / 60);
                                        $buffer -= $CELL + ($lineCount * $EXTRA_LINE);
                                    @endphp
                                    @for ($year = 1; $year < $yearColCount; $year++)
                                        <td class="{{ ($header['yearStart'] + $year - 1 >= $project->prj_yr_start) && ($header['yearStart'] + $year - 1 <= $project->prj_yr_end) ? 'greyed' : '' }}">
                                            &nbsp;
                                        </td>
                                    @endfor
                                </tr>
                            @endif
                        @endforeach
                    </table>

                    @php $counter++; @endphp
                @endwhile
            </div>
        </div>
    @endwhile
@else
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
       
    </div>
@endif

    <div class="container">
        <div class="subtitle-container">
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        </div>
        <div class="message-body">
            <ol class="A">
                <li><b>ICT PROJECTS IMPLEMENTATION SCHEDULE</b></li>
            </ol>
            @php
                $maxTableWidthPx = 930;
                $fixedProjectColPx = 340;
                $yearColCount = $header['years'] + 1;
                $remainingWidth = 100 - (($fixedProjectColPx / $maxTableWidthPx) * 100);
                $yearColWidth = $remainingWidth / $yearColCount;

                $baseFontSize = 16;
                $fontSize = $yearColCount > 12 ? max(8, $baseFontSize - ($yearColCount - 9)) : $baseFontSize;

                $yearCount = $header['yearStart'];
            @endphp
            <table class="table-plain" style="font-size: {{ $fontSize }}px; table-layout: fixed; border-collapse: collapse;">
                <tr>
                    <th style="width: {{ $fixedProjectColPx }}px;">NAME OF ICT PROJECT/S</th>
                    @for ($year = 1; $year < $yearColCount; $year++)
                        <th style="width: {{ $yearColWidth }}%; text-align: center;">{{ $yearCount++ }}</th>
                    @endfor
                </tr>

                @foreach($part5a as $project)
                    <tr>
                        <td>{{ $project->prj_name }}</td>
                        @for ($year = 1; $year < $yearColCount; $year++)
                            <td class="{{ ($header['yearStart'] + $year - 1 >= $project->prj_yr_start) && ($header['yearStart'] + $year - 1 <= $project->prj_yr_end) ? 'greyed' : '' }}">
                                &nbsp;
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
@endif
