{{-- Page Number --}}
@php
    if(!isset($pages)) {
        $pages = 1;
    }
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
        <h4>PART III. DETAILED DESCRIPTION OF ICT PROJECTS</h4>
    </div>
    {{-- Content --}}
    <div class="message-body">
        <ol class="C">
            <li><b>PERFORMANCE MEASUREMENT FRAMEWORK</b>
                <table class="part3c">
                    <colgroup>
                        <col>
                        <col>
                        <col>
                        <col>
                        <col>
                        <col>
                    </colgroup>
                    <tr>
                        <th style="width: 30%;">Hierarchy of targeted results</th>
                        <th style="width: 14%;">Objectively verifiable indicators (OVI) 2</th>
                        <th style="width: 14%;">Baseline data</th>
                        <th style="width: 14%;">Targets</th>
                        <th style="width: 14%;">Data collection methods</th>
                        <th style="width: 14%;">Responsibility to collect data</th>
                    </tr>
                    @foreach ($part3c as $item)
                    <tr>
                        <td>{{ $item->hierarchy }} {{ $item->outcome }}</td>
                        <td><i>{{ $item->indicator }}% of delinquent 
                            taxpayers<br><br> 
                            {{ $item->indicator }}% of taxpayers filing 
                            online</i></td>
                        <td><i>{{ $item->baseline }}% of 
                            delinquent taxpayers<br><br>
                            {{ $item->baseline }}% of 
                            taxpayers filing 
                            online to total 
                            taxpayers</i></td>
                        <td>{{ $item->target }}% decrease in 
                            delinquent taxpayers<br><br>
                            <i>{{ $item->target }}% increase of 
                            taxpayers filing online</i></td>
                        <td>{{ $item->method}}</td>
                        <td>{{ $item->responsibility}}</td>
                    </tr>
                    @endforeach
                    @foreach ($part3c as $item)
                    <tr>
                        <td>{{ $item->hierarchy }} {{ $item->outcome }}</td>
                        <td><i>{{ $item->indicator }} Tax revenue-to-GDP 
                            ratio<br><br> 
                            {{ $item->indicator }} No. of personal 
                            contact fortax 
                            transactions</i></td>
                        <td>{{ $item->baseline }} tax 
                            revenue-GDP ratio<br><br> 
                            {{ $item->baseline }} no. of 
                            personal contact for 
                            tax transactions</td>
                        <td><i>{{ $item->target }} Tax revenue-to-GDP 
                            ratio improved to 
                            15.6% by 2016<br><br>
                            Reduced no. of 
                            personal contact to {{ $item->target }}</i></td>
                        <td>{{ $item->method}}</td>
                        <td>{{ $item->responsibility}}</td>
                    </tr>
                    @endforeach
                    @foreach ($part3c as $item)
                    <tr>
                        <td>{{ $item->hierarchy }} {{ $item->outcome }}</td>
                        <td><i>{{ $item->indicator }} No. of simplified 
                            forms<br><br> 
                            {{ $item->indicator }} No. of processes<br><br> 
                            {{ $item->indicator }} No. of policies issued</i></td>
                        <td>{{ $item->baseline }} No. of forms to be 
                            simplified<br><br> 
                            {{ $item->baseline }} No. of 
                            processes<br><br> 
                            {{ $item->baseline }} of policies for 
                            revision or issuance</td>
                        <td>{{ $item->target }} of simplified 
                            forms<br><br>
                            Reduced no. of 
                            processes to {{ $item->target }}<br><br> 
                            Issued {{ $item->target }} policies</td>
                        <td>{{ $item->method}}</td>
                        <td>{{ $item->responsibility}}</td>
                    </tr>
                    @endforeach
                </table>
            </li>
        </ol>
    </div>
</div>