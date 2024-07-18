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
        <ol class="E">
            <li>
                <b>STRATEGIC CONCERNS FOR ICT USE</b>
            </li>
        </ol>
        <table class="table-plain">
            <tr>
                <th style="width: 141px;">MAJOR FINAL OUTPUT/ ORGANIZATIONAL OUTCOME</th>
                <th style="width: 176px;">CRITICAL MANAGEMENT/OPERATING/ BUSINESS SYSTEMS</th>
                <th style="width: 162px;">PROBLEMS</th>
                <th style="width: 172px;">INTENDED USE OF ICT</th>
            </tr>
            @foreach ($part1e as $item)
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
            @endforeach
        </table>
        <div style="margin-bottom: 50px"></div>
    </div>
</div>