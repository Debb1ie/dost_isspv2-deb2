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

                    <table class="table-plain">
                        <tr>
                            <th style="width: 340px;">NAME OF ICT PROJECT/S</th>
                            @php
                                $width = (370 - (($header['years'] + 1) * 20)) / ($header['years'] + 1);
                                $yearCount = $header['yearStart'];
                                $buffer -= $MARGIN + $CELL;
                            @endphp
                            @for ($year = 1; $year < $header['years'] + 2; $year++)
                                <th style="width: {{ $width }}px;">{{ $yearCount++ }}</th>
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
                                    @for ($year = 1; $year < $header['years'] + 2; $year++)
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
        @include('pdf.cover-logo')
    </div>
@endif

    <div class="container">
        <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        <div class="message-body">
            <ol class="A">
                <li><b>ICT PROJECTS IMPLEMENTATION SCHEDULE</b></li>
            </ol>

            <table class="table-plain">
                <tr>
                    <th style="width: 340px;">NAME OF ICT PROJECT/S</th>
                    @php
                        $width = (370 - (($header['years'] + 1) * 20)) / ($header['years'] + 1);
                        $yearCount = $header['yearStart'];
                    @endphp
                    @for ($year = 1; $year < $header['years'] + 2; $year++)
                        <th style="width: {{ $width }}px;">{{ $yearCount++ }}</th>
                    @endfor
                </tr>

                @foreach($part5a as $project)
                    <tr>
                        <td>{{ $project->prj_name }}</td>
                        @for ($year = 1; $year < $header['years'] + 2; $year++)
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
