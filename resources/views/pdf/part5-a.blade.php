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
                @include('pdf.cover-logo')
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
                        $years = range($header['yearStart'], $header['yearStart'] + $header['years']);
                        $yearChunks = array_chunk($years, 3); // Split years into chunks of 3
                    @endphp

                    @foreach ($yearChunks as $chunkIndex => $yearChunk)
                        @if ($chunkIndex > 0)
                            <div class="page-break"></div>
                        @endif

                        <table class="table-plain">
                            <tr>
                                <th style="width: 340px;">NAME OF ICT PROJECT/S</th>
                                @php
                                    $width = (370 - (count($yearChunk) * 20)) / count($yearChunk);
                                @endphp
                                @foreach ($yearChunk as $year)
                                    <th style="width: {{ $width }}px;">{{ $year }}</th>
                                @endforeach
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
                                        @foreach ($yearChunk as $year)
                                            <td class="{{ ($year >= $project->prj_yr_start) && ($year <= $project->prj_yr_end) ? 'greyed' : '' }}">
                                                &nbsp;
                                            </td>
                                        @endforeach
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    @endforeach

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
        @include('pdf.cover-logo')
    </div>
@endif

    <div class="container">
        <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        <div class="message-body">
            <ol class="A">
                <li><b>ICT PROJECTS IMPLEMENTATION SCHEDULE</b></li>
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
                        <th style="width: 340px;">NAME OF ICT PROJECT/S</th>
                        @php
                            $width = (370 - (count($yearChunk) * 20)) / count($yearChunk);
                        @endphp
                        @foreach ($yearChunk as $year)
                            <th style="width: {{ $width }}px;">{{ $year }}</th>
                        @endforeach
                    </tr>

                    @foreach($part5a as $project)
                        <tr>
                            <td>{{ $project->prj_name }}</td>
                            @foreach ($yearChunk as $year)
                                <td class="{{ ($year >= $project->prj_yr_start) && ($year <= $project->prj_yr_end) ? 'greyed' : '' }}">
                                    &nbsp;
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            @endforeach
        </div>
    </div>
@endif
