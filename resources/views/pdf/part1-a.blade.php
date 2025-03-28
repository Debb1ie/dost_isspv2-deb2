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


@php
use Illuminate\Support\Str;

function formatTextWithNewLineBeforeNumbers($text) {
    return preg_replace('/(\d+\.)/', '<br>&nbsp;&nbsp;&nbsp;&nbsp;$1', e($text));
}
@endphp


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

    <div style="margin-bottom: 20px"></div>
    {{-- Content --}}
    <div class="message-body">
            <div style="margin-left: 25px;"><b>A. DEPARTMENT / AGENCY VISION / MISSION STATEMENT</b></div>
                
                    <p style="margin-left: 40px;"><b>A.1 Mandate</b></p>
                    <ul style="margin-left: 40px; padding-left: 0; list-style-type: disc;">
                            <li>
                                <div>
                                    <strong>Legal Basis</strong>
                                    <p style="margin-left: 20px; text-align: justify; text-indent: 20px;">
                                        @php
                                            $formattedLegal = formatTextWithNewLineBeforeNumbers($part1a['agency_profile']->legal);
                                            $charCount = Str::length(strip_tags($formattedLegal));
                                            $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                            $buffer -= $lineCount;
                                        @endphp
                                        {!! nl2br($formattedLegal) !!}
                                    </p>
                                </div>
                            </li>                            
                            
                            <li>
                                <div>
                                    <b>Functions</b>
                            
                                    @php
                                        $functionLines = explode("\n", $part1a['agency_profile']->function);
                                    @endphp
                            
                                    <table style="border-collapse: collapse; width: 100%;">
                                        @foreach ($functionLines as $line)
                                            @if (preg_match('/^(\d+\.)\s*(.*)/', trim($line), $matches))
                                                <tr>
                                                    <!-- Number column -->
                                                    <td valign="top" style="width: 3%; text-align: right; padding-right: 5px;">
                                                        {{ $matches[1] }}
                                                    </td>
                                                    <!-- Text column with space after the sentence -->
                                                    <td style="text-align: justify; padding-left: 5px;">
                                                        {{ $matches[2] }} &nbsp;
                                                    </td>
                                                </tr>
                                            @else
                                                <!-- Handle wrapped lines properly -->
                                                <tr>
                                                    <td></td>
                                                    <td style="text-align: justify; padding-left: 5px;">{{ $line }} &nbsp;</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </table>
                                </div>
                            </li>
                            
                            
                        </ul>
                    
                    
                        <p style="margin-left: 40px;"><b>A.2 Vision Statement</b></p>
                        <div class="indent-75">
                            <p class="with-margin"><b>
                                @php
                                    $charCount = Str::length($part1a['agency_profile']->vision);
                                    $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                    $buffer -= $lineCount;
                                @endphp
                                {{ (Str::length($part1a['agency_profile']->vision) > 0) ? $part1a['agency_profile']->vision : 'No entry found on the database' }}
                            </b>
                            </p>
                        </div>
                    </p>
                   
                        <p style="margin-left: 40px;"><b>A.3 Mission Statement</b></p>
                        <div class="indent-75">
                            <p class="with-margin"><b>
                                @php
                                    $charCount = Str::length($part1a['agency_profile']->mission);
                                    $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                                    $buffer -= $lineCount;
                                @endphp
                                {{(Str::length($part1a['agency_profile']->mission) > 0) ? $part1a['agency_profile']->mission : 'No entry found on the database' }}
                            </b>
                            </p>
                        </div>
                    

                    <p style="margin-left: 40px;"><b>A.4 Organizational Outcome</b></p>
                    <div>
                        <table class="table-3c indent-50">
                        @while ($buffer > 0 && $counter < $mfoCount)
                                @php
                                    $mfo = $part1a['mfo'][$counter]->mfo;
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
                
            
        
    </div>
</div>
