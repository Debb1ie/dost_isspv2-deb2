{{-- Page Number --}}
<div class="pagenum"></div>
{{-- Header --}}
<div class="header">
    <img class="logo" src="{{public_path('storage/assets/dict_logo.jpg')}}" alt="DICT Logo">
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
        <ol class="B">
            <li>
                <b>INFORMATION SYSTEMS (IS) IMPLEMENTATION SCHEDULE</b>
            </li>
        </ol>
        <table class="table-plain">
            <tr>
                <th style="width: 340px;">NAME OF INFORMATION SYSTEMS/ SUB-SYSTEMS OR MODULES</th>
                @php $width = ((370 - (($header['years'] + 1) * 20)) / ($header['years'] + 1))@endphp
                @for ($year = 1; $year < $header['years'] + 2; $year++)
                    <th style="width: {{ $width }}px;">Year {{ $year}}</th>
                @endfor
            </tr>
            @php
                $parent = 1;
            @endphp
            @foreach ($systems as $system)
                @if ($system->sys_parent == null)
                    <tr>
                        <td>
                            <span style="margin-right: 3px; font-style: italic;"> {{ $parent . "." }} </span> 
                            {{ $system->sys_name }} 
                        </td>
                        @for ($year = 1; $year < $header['years'] + 2; $year++)
                            <td @class([
                                'greyed' => ($header['yearStart'] + $year - 1 >= $system->sys_yr_start) && ($header['yearStart'] + $year - 1 <= $system->sys_yr_end)
                            ])>
                                &nbsp;
                            </td>
                        @endfor
                    </tr>
                    @php
                        $sub = 1;
                    @endphp
                    @foreach ($systems as $subsystem)
                        @if ($subsystem->sys_parent == $system->sys_id)
                            <tr>
                                <td style="padding-left: 35px; "> 
                                    <span style="margin-right: 3px; font-style: italic;"> {{ $parent . "." . $sub++ . "." }} </span>
                                    {{$subsystem->sys_name }} 
                                </td>
                                @for ($year = 1; $year < $header['years'] + 2; $year++)
                                    <td @class([
                                        'greyed' => ($header['yearStart'] + $year - 1 >= $subsystem->sys_yr_start) && ($header['yearStart'] + $year - 1 <= $subsystem->sys_yr_end)
                                    ])>
                                        &nbsp;
                                    </td>
                                @endfor
                            </tr>
                        @endif
                        
                    @endforeach
                    @php
                        $parent++;
                    @endphp
                @endif
            @endforeach
        </table>
        <div style="margin-bottom: 50px"></div>
    </div>
</div>