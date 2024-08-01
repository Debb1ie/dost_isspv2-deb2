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
        <h4>PART IV. RESOURCE REQUIREMENTS</h4>
    </div>
    {{-- Content --}}
    <div class="message-body">
        <ol class="A">
            <li><b>DEPLOYMENT OF ICT EQUIPMENT AND SERVICES</b>
                <!-- Table starts here -->
                <table class="part4a">
                    <colgroup>
                        <col style="width: 30%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                    </colgroup> 
                    <tr>
                        <th>I T E M 1 
                            (Allotment Class/ Object of Expenditures)</th>
                        <th>NAME OF OFFICE/ 
                            ORGANIZATIONAL UNITS</th>
                        <th colspan="3">PROPOSED NUMBER
                            OF UNITS</th>
                    </tr>
                    <tr>
                        <td><i>Examples</i></td>
                        <td></td>
                        @php
                            // Group the data by dst_year
                            $groupedByYear = $part4a['resourceRequirements']->groupBy('dst_year');
                        @endphp
                        <th>Year {{ $part4a['year1'] }}</th>
                        <th>Year {{ $part4a['year2'] }}</th>
                        <th>Year {{ $part4a['year3'] }}</th>
                    </tr>
                    @php
                        $CATEGORY = [
                            0 => '',
                            1 => 'Office Productivity',
                            2 => 'Continuing Costs'
                        ];
                    @endphp
                    @if ($part4a['resourceRequirements']->isNotEmpty())
                        <tr>
                            <td>1.<i>{{ $CATEGORY[$part4a['resourceRequirements']->first()->res_category] ?? '' }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endif
                    @foreach ($part4a['ictClass1'] as $class1)
                        <tr>
                            <td><i>A. {{ $class1->ict_aclass }}</i></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforeach
                    @foreach ($part4a['equipmentServices'] as $service)
                        <tr>
                            <td><b><i>{{ $service->ict_name }}</i></b></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforeach
                    @if ($part4a['resourceRequirements']->isNotEmpty())
                        <tr>
                            <td><ul><li><i>{{ $part4a['resourceRequirements']->first()->res_name ?? 'N/A' }}</i></li></ul></td>
                            <td><i>OSEC</i></td>
                            <td><i>
                                @if ($groupedByYear->has($part4a['year1']))
                                    @foreach ($groupedByYear[$part4a['year1']] as $requirement)
                                        <div>
                                            <p>{{ $requirement->dst_qty }}</p>
                                        </div>
                                    @endforeach
                                @else
                                    <p>No data available for Year {{ $part4a['year1'] }}</p>
                                @endif
                            </i></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td><i>Regional Office I</i></td>
                            <td><i>
                                @if ($groupedByYear->has($part4a['year1']))
                                    @foreach ($groupedByYear[$part4a['year1']] as $requirement)
                                        <div>
                                            <p>{{ $requirement->dst_qty }}</p>
                                        </div>
                                    @endforeach
                                @else
                                    <p>No data available for Year {{ $part4a['year1'] }}</p>
                                @endif
                            </i></td>
                            <td></td>
                            <td></td>
                        </tr>
                        @foreach ($part4a['equipmentServices'] as $service)
                            <tr>
                                <td><b><i>{{ $service->ict_name }}</i></b></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td><ul><li><i>{{ $part4a['resourceRequirements']->first()->res_name ?? 'N/A' }}</i></li></ul></td>
                            <td><i>Monitoring Office</i></td>
                            <td><i>
                                @if ($groupedByYear->has($part4a['year1']))
                                    @foreach ($groupedByYear[$part4a['year1']] as $requirement)
                                        <div>
                                            <p>{{ $requirement->dst_qty }}</p>
                                        </div>
                                    @endforeach
                                @else
                                    <p>No data available for Year {{ $part4a['year1'] }}</p>
                                @endif
                            </i></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endif
                </table>
                <!-- Table ends here -->
            </li>
        </ol>
    </div>
</div>