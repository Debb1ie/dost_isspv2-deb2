@php
    if(!isset($pages)){
        $pages = 1;
    }
    $agencyName = '';
@endphp
@if (empty($part2c))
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
    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="C">
                <li>
                    <b>DATABASES REQUIRED</b>
                </li>
            </ol>
            <div style="margin-bottom: 100px"></div>
            <h3 class="t-c">No Entry on the database</h3>
            <div style="margin-bottom: 250px"></div>
        </div>
    </div>
@else
    @if (count($part2c) == 0 && auth()->user()->usr_level > 1)
        {{-- Page Number --}}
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
                <h4>PART II. INFORMATION SYSTEMS (ISs) STRATEGY</h4>
            </div>
            {{-- Content --}}
            <div class="message-body">
                <ol class="C">
                    <li>
                        <b>DATABASES REQUIRED</b>
                    </li>
                </ol>
                <table class="table-plain part2">
                    <tr>
                        <th colspan="2" style="height: 40px">NAME OF DATABASE</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 95px">GENERAL CONTENTS/ DESCRIPTION</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2">STATUS</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" >INFORMATION SYSTEMS SERVED</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" >DATA ARCHIVING/STORAGE MEDIA</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th rowspan="2">USERS</th>
                        <th >INTERNAL</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th >EXTERNAL</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 32px">OWNER</th>
                        <td></td>
                    </tr>
                </table>
                <div style="margin-bottom: 50px"></div>
            </div>
        </div>
    @else
        @foreach ($part2c as $item)
            @if (!($loop->first))
                <div class="page-break"></div>
            @endif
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
                    <h4>PART II. INFORMATION SYSTEMS (ISs) STRATEGY</h4>
                </div>
                {{-- Content --}}
                <div class="message-body">
                    <ol class="C">
                        <li>
                            <b>DATABASES REQUIRED</b>
                        </li>
                    </ol>
                    @if ($agencyNames != null && $agencyName != $agencyNames[$item['agency_id']])
                        <h4 class="m-0 indent-75" style="margin-bottom: 8px;">{{ $agencyNames[$item['agency_id']] }}</h4>
                        @php
                            $agencyName = $agencyNames[$item['agency_id']];
                        @endphp
                    @endif
                    <table class="table-plain part2">
                        <tr>
                            <th colspan="2" style="height: 40px">NAME OF DATABASE</th>
                            <td>{{$item['name']}}</td>
                        </tr>
                        <tr>
                            <th colspan="2" style="height: 95px">GENERAL CONTENTS/ DESCRIPTION</th>
                            <td>{{$item['description']}}</td>
                        </tr>
                        <tr>
                            <th colspan="2">STATUS</th>
                            <td>
                                @php
                                    $STATUS = [
                                        0 => '',
                                        1 => 'For Build-up',
                                        2 => 'For Conversion',
                                        3 => 'For Migration'
                                    ]
                                @endphp
                                {{ $STATUS[$item['status']] }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" >INFORMATION SYSTEMS SERVED</th>
                            <td>
                                @php
                                    $is_served = '';
                                    $lastKey = array_key_last($item['is_served']);
                                    foreach ($item['is_served'] as $key => $is) {
                                        $is_served .= $is;
                                        if ($key != $lastKey) {
                                            $is_served .= ', ';
                                        }
                                    }
                                @endphp
                                {{ $is_served }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" >DATA ARCHIVING/STORAGE MEDIA</th>
                            <td>{{$item['storage']}}</td>
                        </tr>
                        <tr>
                            <th rowspan="2">USERS</th>
                            <th >INTERNAL</th>
                            <td>{{$item['int_user']}}</td>
                        </tr>
                        <tr>
                            <th >EXTERNAL</th>
                            <td>{{$item['ext_user']}}</td>
                        </tr>
                        <tr>
                            <th colspan="2" style="height: 32px">OWNER</th>
                            <td>{{$item['owner']}}</td>
                        </tr>
                    </table>
                    <div style="margin-bottom: 50px"></div>
                </div>
            </div>
        @endforeach
    @endif
@endif