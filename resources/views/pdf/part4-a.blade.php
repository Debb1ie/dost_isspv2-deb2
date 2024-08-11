{{-- @if (count($part4a) > 1) --}}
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
                <li>
                    <b>DEPLOYMENT OF ICT EQUIPMENT AND SERVICE</b>
                </li>
            </ol>
            <table class="table-plain">
                <tr>
                    <th style="width: 340px;">I T E M 1 (Allotment Class/ Object of Expenditures)</th>
                    <th style="width: 200px;">NAME OF OFFICE/ ORGANIZATIONAL UNITS</th>
                    @php 
                        $width = ((370 - (($header['years'] + 1) * 20)) / ($header['years'] + 1));
                        $yearCount = $header['yearStart'];
                    @endphp
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <th style="width: {{ $width }}px;">{{ $yearCount++ }}</th>
                    @endfor
                </tr>

                {{-- Office Productivity --}}
                <tr>
                    <td>1. Office Productivity</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>

                {{-- A. Capital Outlay --}}
                <tr>
                    <td>A. Capital Outlay</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>
                @foreach ($part4a['resourceRequirements']['officeProductivity'] as $requirement)
                    <tr>
                        <td>- {{ $requirement->res_name }}</td>
                        <td>{{ $requirement->res_ofc_id == 1 ? 'OSEC' : ($requirement->res_ofc_id == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td>
                                {{-- Check if the year matches and display total_qty --}}
                                {{ $requirement->dst_year == $year ? $requirement->total_qty : 0 }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach

                {{-- B. MOOE --}}
                <tr>
                    <td>B. MOOE</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>
                @foreach ($part4a['resourceRequirements']['continuingCosts'] as $continuingCost)
                    <tr>
                        <td>- {{ $continuingCost->res_name }}</td>
                        <td>{{ $continuingCost->res_ofc_id == 1 ? 'OSEC' : ($continuingCost->res_ofc_id == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td>
                                {{-- Check if the year matches and display total_qty --}}
                                {{ $continuingCost->dst_year == $year ? $continuingCost->total_qty : 0 }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach

                {{-- Equipment Services --}}
                <tr>
                    <td>2. Equipment Services</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>

                {{-- A. Internal ICT Projects --}}
                <tr>
                    <td>A. Internal ICT Projects</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>
                @foreach ($part4a['equipmentServices']['internalICTProjects'] as $ictProject)
                    <tr>
                        <td>- {{ $ictProject->ict_name }}</td>
                        <td>{{ $ictProject->ict_ofc_id == 1 ? 'OSEC' : ($ictProject->ict_ofc_id == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td>
                                {{-- Check if the year matches and display total_qty --}}
                                {{ $ictProject->dst_year == $year ? $ictProject->total_qty : 0 }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach

                {{-- B. Cross-Agency ICT Projects --}}
                <tr>
                    <td>B. Cross-Agency ICT Projects</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>
                @foreach ($part4a['equipmentServices']['crossAgencyICTProjects'] as $crossAgencyProject)
                    <tr>
                        <td>- {{ $crossAgencyProject->ict_name }}</td>
                        <td>{{ $crossAgencyProject->ict_ofc_id == 1 ? 'OSEC' : ($crossAgencyProject->ict_ofc_id == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                        @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                            <td>
                                {{-- Check if the year matches and display total_qty --}}
                                {{ $crossAgencyProject->dst_year == $year ? $crossAgencyProject->total_qty : 0 }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
{{-- @endif --}}
