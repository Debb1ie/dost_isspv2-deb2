{{-- PART 1-A --}}
{{-- Page Number --}}
@php
    if(!isset($pages)) {
        $pages = 1;
    }
    $buffer = 21;
@endphp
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
        <ol class="A">
            <li><b>DEPARTMENT / AGENCY VISION / MISSION STATEMENT</b>
                <ol>
                    <li>Mandate
                        <ul style="margin-left: 20px;">
                            <li>
                                <div>
                                    Legal Basis
                                    <p class="no-margin">
                                        @php
                                            $charCount = Str::length($part1a['agency_profile']->legal);
                                            $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                            $buffer -= $lineCount;
                                        @endphp
                                        {{ (Str::length($part1a['agency_profile']->legal) != 0) ? $part1a['agency_profile']->legal : 'No entry found on the database' }}
                                    </p>
                                </div>
                            </li>
                            <li>
                                <div>
                                    Functions
                                    <p class="no-margin">
                                        @php
                                            $charCount = Str::length($part1a['agency_profile']->function);
                                            $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                            $buffer -= $lineCount;
                                        @endphp
                                        {{ (Str::length($part1a['agency_profile']->function) != 0) ? $part1a['agency_profile']->function : 'No entry found on the database' }}
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        Vision Statement
                        <div class="indent-75">
                            <p class="no-margin">
                                @php
                                    $charCount = Str::length($part1a['agency_profile']->vision);
                                    $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                    $buffer -= $lineCount;
                                @endphp
                                {{ (Str::length($part1a['agency_profile']->vision) != 0) ? $part1a['agency_profile']->vision : 'No entry found on the database' }}
                            </p>
                        </div>
                    </li>
                    <li>
                        Mission Statement
                        <div class="indent-75">
                            <p class="no-margin">
                                @php
                                    $charCount = Str::length($part1a['agency_profile']->mission);
                                    $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                    $buffer -= $lineCount;
                                @endphp
                                {{(Str::length($part1a['agency_profile']->mission) != 0) ? $part1a['agency_profile']->mission : 'No entry found on the database' }}
                            </p>
                        </div>
                    </li>
                    <li>Major Final Outputs</li>
                    <div>
                        <table class="table-3c indent-50">
                            @php 
                                $counter = 0; 
                                $mfoCount = count($part1a['mfo']);
                            @endphp
                            @if ($mfoCount > 0)
                                @while ($buffer != 0 && $counter < $mfoCount)
                                    @if ($part1a['mfo'][$counter]->mfo != null)
                                        <tr>  
                                            <td>MFO {{ $counter + 1 }}</td>
                                            <td>:</td>
                                            <td>{{ $part1a['mfo'][$counter]->mfo }}</td>
                                            @php
                                                $charCount = Str::length($part1a['mfo'][$counter++]->mfo);
                                                $lineCount = $charCount == 0 ? 1 : ceil($charCount / 75);
                                                $buffer -= $lineCount;
                                            @endphp
                                        </tr>
                                    @endif
                                @endwhile
                            @endif
                        </table>
                    </div>
                </ol>
            </li>
        </ol>
    </div>
</div>


{{-- ANOTHER PAGE IF NEEDED --}}
@while ( $counter < $mfoCount - 1)
    <div class="page-break"></div>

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
            <ol class="A">
                <li><b>DEPARTMENT / AGENCY VISION / MISSION STATEMENT</b>
                    <p class="indent-25"><span style="margin-right: 0.25in">A.4</span> Major Final Outputs</p>
                    <div>
                        <table class="table-3c indent-75">
                            @php 
                                $buffer = 26;
                            @endphp
                            @while ($buffer != 0 && $counter < $mfoCount - 1)
                                @if ($part1a['mfo'][$counter]->mfo != null)
                                    <tr>  
                                        <td>MFO {{ $counter + 1 }}</td>
                                        <td>:</td>
                                        <td>{{ $part1a['mfo'][$counter]->mfo }}</td>
                                        @php
                                            $charCount = Str::length($part1a['mfo'][$counter++]->mfo);
                                            $lineCount = $charCount == 0 ? 1 : ceil($charCount / 75);
                                            $buffer -= $lineCount;
                                        @endphp
                                    </tr>
                                @endif
                            @endwhile
                        </table>
                    </div>
                </li>
            </ol>
        </div>
    </div
@endwhile