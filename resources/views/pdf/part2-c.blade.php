@php
    if (!isset($pages)) {
        $pages = 1;
    }
    $agencyName = '';
@endphp

@if (!isset($part2c) || count($part2c) == 0)
    <div class="container">
        <div class="subtitle-container">
            <h4>PART II. INFORMATION SYSTEMS STRATEGY</h4>
        </div>
        <div class="message-body">
            <ol class="C" style="margin-left: 50px">
                <li>
                    <b>DATABASES REQUIRED</b>
                </li>
            </ol>
            <h3 class="t-c">No Entry on the database</h3>
        </div>
    </div>
@else
    @foreach ($part2c as $item)
        @if (!$loop->first)
            <div class="page-break"></div>
        @endif
        <div class="header">
            <div class="logo">
                @include('pdf.logo')
            </div>
            <div class="title">
                <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
                <h3> {{ $header['cy'] }} </h3>
            </div>
        </div>
        <div class="container">
            <div class="subtitle-container">
                <h4>PART II. INFORMATION SYSTEMS (ISs) STRATEGY</h4>
            </div>
            <div class="message-body">
                <ol class="C">
                    <li><b>DATABASES REQUIRED</b></li>
                </ol>
                <table class="table-plain part2">
                    <tr>
                        <th colspan="2" style="height: 40px">NAME OF DATABASE</th>

                        {{-- add iteration before the name of the database --}}
                        <td><b>{{ $loop->iteration }}. {{ $item['name'] }}</b></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 95px">GENERAL CONTENTS/ DESCRIPTION</th>

                        {{-- add 'nl2br' function to display the data in exact format --}}
                        <td>{!! nl2br(e($item['description'])) !!}</td>
                    </tr>
                    <tr>
                        <th colspan="2">STATUS</th>
                        <td>
                            @php
                                $STATUS = [
                                    0 => '',
                                    1 => 'For Build-up',
                                    2 => 'For Conversion',
                                    3 => 'For Migration',
                                ];
                            @endphp
                            {{ $STATUS[$item['status']] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th colspan="2">INFORMATION SYSTEMS SERVED</th>
                        <td>
                            {{ implode(', ', $item['is_served']) }}
                        </td>
                    </tr>
                    <tr>
                        <th colspan="2">DATA ARCHIVING/STORAGE MEDIA</th>
                        <td>{{ $item['storage'] }}</td>
                    </tr>
                    <tr>
                        <th rowspan="2">USERS</th>
                        <th>INTERNAL</th>
                        <td>{{ $item['int_user'] }}</td>
                    </tr>
                    <tr>
                        <th>EXTERNAL</th>
                        <td>{{ $item['ext_user'] }}</td>
                    </tr>
                    <tr>
                        <th colspan="2" style="height: 32px">OWNER</th>
                        <td>{{ $item['owner'] }}</td>
                    </tr>
                </table>
            </div>
        </div>
    @endforeach
@endif
