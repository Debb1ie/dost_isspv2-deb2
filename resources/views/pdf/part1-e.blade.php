{{-- Page Number --}}
@php
    if(!isset($pages)){
        $pages = 1;
    }
    $MARGIN = 10; 
    $NEW_ITEM = 6;
    $EXTRA_LINE = 13;

    $mfoCount = count($part1e);
    $counter = 0;
@endphp
@while ($counter < $mfoCount)
    @if ($counter > 0)
        <div class="page-break"></div>
    @endif
    @php
        $buffer = 391;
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
            <hr>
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
            <ol class="E">
                <li>
                    <b>STRATEGIC CONCERNS FOR ICT USE</b>
                </li>
            </ol>
            <table class="table-plain part1e">
                <tr>
                    <th style="width: 150px;">MAJOR FINAL OUTPUT/ ORGANIZATIONAL OUTCOME</th>
                    <th style="width: 170px;">CRITICAL MANAGEMENT/OPERATING/ BUSINESS SYSTEMS</th>
                    <th style="width: 170px;">PROBLEMS</th>
                    <th style="width: 170px;">INTENDED USE OF ICT</th>
                </tr>
                {{-- @foreach ($part1e as $item)
                    <tr>
                        <td>{{ $item['mfo'] }}</td>
                        <td>{{ $item['operation'] }}</td>
                        <td>
                            <ul>
                                @foreach ($item['concerns'] as $concern)
                                    <li> {{ $concern }} </li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ($item['ict_use'] as $ict)
                                    <li> {{ $ict }} </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endforeach --}}
                @while ($buffer > 0 && $counter < $mfoCount )
                    <tr>
                        @php
                            $usedSpaceTemp = 0;
                            $usedSpace = 23;
                            $charCount = Str::length($part1e[$counter]['mfo']);
                            $lineCount = $charCount < 27 ? 1 : ceil($charCount / 27);
                            $usedSpace = $usedSpace > ($lineCount * $EXTRA_LINE) ? $usedSpace : ($lineCount * $EXTRA_LINE);

                            $charCount = Str::length($part1e[$counter]['operation']);
                            $lineCount = $charCount < 27 ? 1 : ceil($charCount / 27);
                            $usedSpace = $usedSpace > ($lineCount * $EXTRA_LINE) ? $usedSpace : ($lineCount * $EXTRA_LINE);
                        @endphp
                        <td>{{ $part1e[$counter]['mfo'] }}</td>
                        <td>{{ $part1e[$counter]['operation'] }}</td>
                        <td style="vertical-align: top">
                            <ul>
                                @foreach ($part1e[$counter]['concerns'] as $concern)
                                    <li> {{ $concern }} </li>
                                    @php
                                        $charCount = Str::length($concern);
                                        $lineCount = $charCount < 27 ? 1 : ceil($charCount / 27);
                                        $usedSpaceTemp += ($lineCount * $EXTRA_LINE);
                                    @endphp
                                    @if (!$loop->first)
                                        @php $usedSpaceTemp += $NEW_ITEM  @endphp
                                    @endif
                                @endforeach
                                @php
                                    $usedSpace = $usedSpace > $usedSpaceTemp  ? $usedSpace : $usedSpaceTemp;
                                    $usedSpaceTemp = 0;
                                @endphp
                            </ul>
                        </td>
                        <td style="vertical-align: top">
                            <ul>
                                @foreach ($part1e[$counter]['ict_use'] as $ict)
                                    <li> {{ $ict }} </li>
                                    @php
                                        $charCount = Str::length($ict);
                                        $lineCount = $charCount < 27 ? 1 : ceil($charCount / 27);
                                        $usedSpaceTemp += ($lineCount * $EXTRA_LINE);
                                    @endphp
                                    @if (!$loop->first)
                                        @php $usedSpaceTemp += $NEW_ITEM  @endphp
                                    @endif
                                @endforeach
                                @php
                                    $usedSpace = $usedSpace > $usedSpaceTemp  ? $usedSpace : $usedSpaceTemp;
                                    $usedSpace = $usedSpace == 23 ? $usedSpace : $usedSpace + $MARGIN;
                                @endphp
                            </ul>
                        </td>
                    </tr>
                    @php
                        $buffer -= $usedSpace;
                        $counter++;
                    @endphp
                @endwhile
            </table>
            <div style="margin-bottom: 30px"></div>
        </div>
    </div>
@endwhile