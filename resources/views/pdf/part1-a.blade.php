{{-- PART 1-A --}}
{{-- Page Number --}}
@php
    if(!isset($pages)){
        $pages = 1;
    }
    $pageCount = 1  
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
                                        {{ $part1a['agency_profile']->legal ?? ''}}
                                    </p>
                                </div>
                            </li>
                            <li>
                                <div>
                                    Functions
                                    <p class="no-margin">
                                        {{ $part1a['agency_profile']->function ?? ''}}
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        Vision Statement
                        <div>
                            <p class="indent-75 no-margin">
                                {{ $part1a['agency_profile']->vision ?? ''}}
                            </p>
                        </div>
                    </li>
                    <li>
                        Mission Statement
                        <div class="indent-75">
                            <p class="no-margin">
                                {{ $part1a['agency_profile']->mission ?? ''}}
                            </p>
                        </div>
                    </li>
                    <li>Major Final Outputs</li>
                    <div>
                        <table class="table-3c indent-50">
                            @php $counter = 1; @endphp
                                @foreach ($part1a['mfo'] as $item)
                                    @if ($item->mfo != null)
                                    <tr>
                                            <td>MFO {{ $counter++ }}</td>
                                            <td>:</td>
                                            <td>{{ $item->mfo }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                        </table>
                    </div>
                </ol>
            </li>
        </ol>
    </div>
</div>