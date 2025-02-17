{{-- PART 1-A --}}
{{-- Page Number --}}
@php
if(!isset($pages)) {
$pages = 1;
}
// Initialize variables for page management
$pageHeight = 26; // Total number of available lines per page
$buffer = $pageHeight; // Start with full page buffer
$counter = 0; // Tracks MFO processing
$mfoCount = count($part1a['mfo']);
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
        <ol class="A">
            <li><b>DEPARTMENT / AGENCY VISION / MISSION STATEMENT</b>
                <ol>
                    <li><b>Mandate</b>
                        <ul style="margin-left: 20px;">
                            <li>
                                <div>
                                    <b>Legal Basis</b>
                                    <p class="with-margin">
                                        @php
                                        $charCount = Str::length($part1a['agency_profile']->legal);
                                        $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                        $buffer -= $lineCount;
                                        @endphp
                                        {{ (Str::length($part1a['agency_profile']->legal) > 0) ? $part1a['agency_profile']->legal : 'No entry found on the database' }}
                                    </p>
                                </div>
                            </li>
                            <li>
                                <div>
                                    <b>Functions</b>
                                    <p class="with-margin">
                                        @php
                                        $charCount = Str::length($part1a['agency_profile']->function);
                                        $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                        $buffer -= $lineCount;
                                        @endphp
                                        {{ (Str::length($part1a['agency_profile']->function) > 0) ? $part1a['agency_profile']->function : 'No entry found on the database' }}
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <b>Vision Statement</b>
                        <div class="indent-75">
                            <p class="with-margin">
                                @php
                                $charCount = Str::length($part1a['agency_profile']->vision);
                                $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                $buffer -= $lineCount;
                                @endphp
                                {{ (Str::length($part1a['agency_profile']->vision) > 0) ? $part1a['agency_profile']->vision : 'No entry found on the database' }}
                            </p>
                        </div>
                    </li>
                    <li>
                        <b>Mission Statement</b>
                        <div class="indent-75">
                            <p class="with-margin">
                                @php
                                $charCount = Str::length($part1a['agency_profile']->mission);
                                $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                $buffer -= $lineCount;
                                @endphp
                                {{(Str::length($part1a['agency_profile']->mission) > 0) ? $part1a['agency_profile']->mission : 'No entry found on the database' }}
                            </p>
                        </div>
                    </li>
                    <li>Major Final Outputs</li>
                    <div>
                        <table class="table-3c indent-50">
                            @while ($buffer > 0 && $counter < $mfoCount) @php $mfo=$part1a['mfo'][$counter]->mfo;
                                $lineCount = ceil(Str::length($mfo) / 75);
                                $buffer -= $lineCount;
                                @endphp
                                <tr>
                                    <td>MFO {{ $counter + 1 }}</td>
                                    <td>:</td>
                                    <td>{{ $mfo }}</td>
                                </tr>
                                @php $counter++; @endphp
                                @endwhile
                        </table>
                    </div>
                </ol>
            </li>
        </ol>
    </div>
</div>


{{-- ANOTHER PAGE IF NEEDED --}}
@while ( $counter < $mfoCount) <div class="page-break">
    </div>

    {{-- Page Number --}}
    <!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->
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
                            @php $buffer = $pageHeight; @endphp
                            @while ($buffer > 0 && $counter < $mfoCount) @php $mfo=$part1a['mfo'][$counter]->mfo;
                                $lineCount = ceil(Str::length($mfo) / 75);
                                $buffer -= $lineCount;
                                @endphp
                                <tr>
                                    <td>MFO {{ $counter + 1 }}</td>
                                    <td>:</td>
                                    <td>{{ $mfo }}</td>
                                </tr>
                                @php $counter++; @endphp
                                @endwhile
                        </table>
                    </div>
                </li>
            </ol>
        </div>
    </div>
    @endwhile