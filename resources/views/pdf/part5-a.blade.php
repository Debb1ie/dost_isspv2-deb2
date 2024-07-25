@if (count($part5a) > 1)
    {{-- Page Number --}}
    <div class="pagenum"></div>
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
                @php
                    $parent = 1;
                @endphp
                @foreach ($part5a as $project)
                    <tr>
                        <td>
                            <span style="margin-right: 3px; font-style: italic;"> {{ $parent++ . "." }} </span> 
                            {{ $project->prj_name }} 
                        </td>
                        @for ($year = 1; $year < $header['years'] + 2; $year++)
                            <td @class([
                                'greyed' => ($header['yearStart'] + $year - 1 >= $project->prj_yr_start) && ($header['yearStart'] + $year - 1 <= $project->prj_yr_end)
                            ])>
                                &nbsp;
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </table>
            <div style="margin-bottom: 50px"></div>
        </div>
    </div>
@else
    {{-- Page Number --}}
    <div class="pagenum"></div>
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