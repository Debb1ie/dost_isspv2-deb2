@php
    if (!isset($pages)) {
        $pages = 1;
    }
    $agencyName = '';
@endphp
@if (empty($part2b))
    @if ($is_generate_all == false)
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
    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="B" style="margin-left: 50px">
                <li>
                    <b>DETAILED DESCRIPTION OF PROPOSED INFORMATION SYSTEMS</b>
                </li>
            </ol>
            <div style="margin-bottom: 100px"></div>
            <h3 class="t-c">No Entry on the database</h3>
            <div style="margin-bottom: 250px"></div>
        </div>
    </div>
@else
    @if (count($part2b) == 0 && auth()->user()->usr_level > 1)
        {{-- Page Number --}}
        <!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->
        @if ($is_generate_all == false)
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

        {{-- Body --}}
        <div class="container">
            {{-- Subtitle --}}
            <div class="subtitle-container">
                <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
            </div>
            {{-- Content --}}
            <div class="message-body">
                <ol class="B" style="margin-left: 50px">
                    <li>
                        <b>DETAILED DESCRIPTION OF PROPOSED INFORMATION SYSTEMS</b>
                    </li>
                </ol>
                <table class="table-plain part2">
                    <tr>
                        <th colspan="2" style="height: 40px; width: 135px">NAME OF INFORMATION SYSTEM/ SUB-SYSTEM</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 95px; width: 135px">DESCRIPTION</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="width: 135px">STATUS</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="width: 135px">DEVELOPMENT STRATEGY</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="width: 135px">COMPUTING SCHEME</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th rowspan="2" style="width: 65px">USERS</th>
                        <th style="width: 65px">INTERNAL</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th style="width: 65px">EXTERNAL</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 32px; width: 135px">SYSTEM OWNER</th>
                        <td></td>
                    </tr>
                </table>
                <div style="margin-bottom: 50px"></div>
            </div>
        </div>
    @else
        @foreach ($part2b as $item)
            @if (!$loop->first)
                <div class="page-break"></div>
            @endif
            {{-- Page Number --}}
            <!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->
            @if ($is_generate_all == false)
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

            {{-- Body --}}
            <div class="container">
                {{-- Subtitle --}}
                <div class="subtitle-container">
                    <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
                </div>
                {{-- Content --}}
                <div class="message-body">
                    <ol class="B">
                        <li>
                            <b>DETAILED DESCRIPTION OF PROPOSED INFORMATION SYSTEMS</b>
                        </li>
                    </ol>
                    @if ($agencyNames != null && $agencyName != $agencyNames[$item->sys_agn_id])
                        <h4 class="m-0 indent-75" style="margin-bottom: 8px;">{{ $agencyNames[$item->sys_agn_id] }}</h4>
                        @php
                            $agencyName = $agencyNames[$item->sys_agn_id];
                        @endphp
                    @endif
                    <table class="table-plain part2">
                        <tr>
                            <th colspan="2" style="height: 40px; width: 135px">NAME OF INFORMATION SYSTEM/ SUB-SYSTEM</th>
                            <td><b>RANK: {{ $loop->iteration }}. {{ $item->sys_name }}</b></td>
                        </tr>
                        <tr>
                            <th colspan="2" style="height: 95px; width: 135px">DESCRIPTION</th>
                            {{-- add 'nl2br' function to display the data in exact format --}}
                            <td> {!! nl2br(e($item->sys_desc)) !!} </td>
                        </tr>
                        <tr>
                            <th colspan="2" style="width: 135px">STATUS</th>
                            <td>
                                @php
                                    $STATUS = [
                                        0 => '',
                                        1 => 'For Development',
                                        2 => 'For Enhancement',
                                    ];
                                @endphp
                                {{ $STATUS[$item->sys_status] }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" style="width: 135px">DEVELOPMENT STRATEGY</th>
                            <td>
                                @php
                                    $STRATEGY = [
                                        0 => '',
                                        1 => 'Adopt',
                                        2 => 'In-House',
                                        3 => 'Outsource',
                                        4 => 'In-House and Outsource',
                                    ];
                                @endphp
                                {{ $STRATEGY[$item->sys_strategy] }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" style="width: 135px">COMPUTING SCHEME</th>
                            <td> {{ $item->sys_scheme }} </td>
                        </tr>
                        <tr>
                            <th rowspan="2" style="width: 65px">USERS</th>
                            <th style="width: 65px">INTERNAL</th>
                            <td> {{ $item->sys_int_user }} </td>
                        </tr>
                        <tr>
                            <th style="width: 65px">EXTERNAL</th>
                            <td> {{ $item->sys_ext_user }} </td>
                        </tr>
                        <tr>
                            <th colspan="2" style="height: 32px; width: 135px">SYSTEM OWNER</th>
                            <td> {{ $item->sys_owner }} </td>
                        </tr>
                    </table>
                    <div style="margin-bottom: 50px"></div>
                </div>
            </div>
        @endforeach
    @endif
@endif
