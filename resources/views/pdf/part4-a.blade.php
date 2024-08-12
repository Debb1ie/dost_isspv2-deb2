{{-- @if (count($part4a) > 1) --}}
    {{-- Page Number --}}
    @php
        $pageCount = $pageCount ?? 1; // Initialize if not set
        $pages = $pages ?? 1; // Initialize pages if not set
    @endphp
    <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div>
    
    {{-- Header --}}
    <div class="header">
        <div class="logo">
            @include('pdf.logo')
        </div>
        <div class="title">
            <h2>INFORMATION SYSTEMS STRATEGIC PLAN</h2>
            <h3>{{ $header['cy'] }}</h3>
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
                    <th style="width: 250px;">I T E M 1 (Allotment Class/ Object of Expenditures)</th>
                    <th style="width: 200px;">NAME OF OFFICE/ ORGANIZATIONAL UNITS</th>
                    @php 
                        $width = ((200 - (($header['years'] + 1) * 20)) / ($header['years'] + 1));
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

                {{-- Group by res_id for Office Productivity --}}
                @php
                    $groupedOfficeProductivity = [];
                    foreach ($part4a['resourceRequirements']['officeProductivity'] as $requirement) {
                        $groupedOfficeProductivity[$requirement->res_id]['name'] = $requirement->res_name;
                        $groupedOfficeProductivity[$requirement->res_id]['ofc_id'] = $requirement->res_ofc_id;
                        $groupedOfficeProductivity[$requirement->res_id]['quantities'][$requirement->dst_year] = $requirement->total_qty;
                        $groupedOfficeProductivity[$requirement->res_id]['aclass'] = $requirement->res_aclass; // Store res_aclass
                    }
                @endphp
                @foreach ($groupedOfficeProductivity as $requirement)
                    @if ($requirement['aclass'] == 1) {{-- Capital Outlay --}}
                        <tr>
                            <td>- {{ $requirement['name'] }}</td>
                            <td>{{ $requirement['ofc_id'] == 1 ? 'OSEC' : ($requirement['ofc_id'] == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $requirement['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach

                {{-- B. MOOE --}}
                <tr>
                    <td>B. MOOE</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>

                @foreach ($groupedOfficeProductivity as $requirement)
                    @if ($requirement['aclass'] == 2) {{-- MOOE --}}
                        <tr>
                            <td>- {{ $requirement['name'] }}</td>
                            <td>{{ $requirement['ofc_id'] == 1 ? 'OSEC' : ($requirement['ofc_id'] == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $requirement['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach

                {{-- Internal ICT Projects --}}
                <tr>
                    <td>2. Internal ICT Projects</td>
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
                
                {{-- Group by ict_id for Internal ICT Projects --}}
                @php
                    $groupedInternalICTProjects = [];
                    foreach ($part4a['equipmentServices']['internalICTProjects'] as $ictProject) {
                        $groupedInternalICTProjects[$ictProject->ict_id]['name'] = $ictProject->ict_name;
                        $groupedInternalICTProjects[$ictProject->ict_id]['ofc_id'] = $ictProject->ict_ofc_id;
                        $groupedInternalICTProjects[$ictProject->ict_id]['quantities'][$ictProject->dst_year] = $ictProject->total_qty;
                        $groupedInternalICTProjects[$ictProject->ict_id]['aclass'] = $ictProject->ict_aclass; // Store ict_aclass
                    }
                @endphp
                @foreach ($groupedInternalICTProjects as $ictProject)
                    @if ($ictProject['aclass'] == 1) {{-- Capital Outlay --}}
                        <tr>
                            <td>- {{ $ictProject['name'] }}</td>
                            <td>{{ $ictProject['ofc_id'] == 1 ? 'OSEC' : ($ictProject['ofc_id'] == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $ictProject['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach

                {{-- B. MOOE --}}
                <tr>
                    <td>B. MOOE</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>
                
                @foreach ($groupedInternalICTProjects as $ictProject)
                    @if ($ictProject['aclass'] == 2) {{-- MOOE --}}
                        <tr>
                            <td>- {{ $ictProject['name'] }}</td>
                            <td>{{ $ictProject['ofc_id'] == 1 ? 'OSEC' : ($ictProject['ofc_id'] == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $ictProject['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach

                {{-- Cross-Agency ICT Projects --}}
                <tr>
                    <td>3. Cross-Agency ICT Projects</td>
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
                
                {{-- Group by ict_id for Cross-Agency ICT Projects --}}
                @php
                    $groupedCrossAgencyProjects = [];
                    foreach ($part4a['equipmentServices']['crossAgencyProjects'] as $crossProject) {
                        $groupedCrossAgencyProjects[$crossProject->ict_id]['name'] = $crossProject->ict_name;
                        $groupedCrossAgencyProjects[$crossProject->ict_id]['ofc_id'] = $crossProject->ict_ofc_id;
                        $groupedCrossAgencyProjects[$crossProject->ict_id]['quantities'][$crossProject->dst_year] = $crossProject->total_qty;
                        $groupedCrossAgencyProjects[$crossProject->ict_id]['aclass'] = $crossProject->ict_aclass; // Store ict_aclass
                    }
                @endphp
                @foreach ($groupedCrossAgencyProjects as $crossProject)
                    @if ($crossProject['aclass'] == 1) {{-- Capital Outlay --}}
                        <tr>
                            <td>- {{ $crossProject['name'] }}</td>
                            <td>{{ $crossProject['ofc_id'] == 1 ? 'OSEC' : ($crossProject['ofc_id'] == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $crossProject['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach

                {{-- B. MOOE --}}
                <tr>
                    <td>B. MOOE</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>
                
                @foreach ($groupedCrossAgencyProjects as $crossProject)
                    @if ($crossProject['aclass'] == 2) {{-- MOOE --}}
                        <tr>
                            <td>- {{ $crossProject['name'] }}</td>
                            <td>{{ $crossProject['ofc_id'] == 1 ? 'OSEC' : ($crossProject['ofc_id'] == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $crossProject['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach

                {{-- Continuing Costs --}}
                <tr>
                    <td>4. Continuing Costs</td>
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
                
                {{-- Group by res_id for Continuing Costs --}}
                @php
                    $groupedContinuingCosts = [];
                    foreach ($part4a['resourceRequirements']['continuingCosts'] as $cost) {
                        $groupedContinuingCosts[$cost->res_id]['name'] = $cost->res_name;
                        $groupedContinuingCosts[$cost->res_id]['ofc_id'] = $cost->res_ofc_id;
                        $groupedContinuingCosts[$cost->res_id]['quantities'][$cost->dst_year] = $cost->total_qty;
                        $groupedContinuingCosts[$cost->res_id]['aclass'] = $cost->res_aclass; // Store res_aclass
                    }
                @endphp
                @foreach ($groupedContinuingCosts as $cost)
                    @if ($cost['aclass'] == 1) {{-- Capital Outlay --}}
                        <tr>
                            <td>- {{ $cost['name'] }}</td>
                            <td>{{ $cost['ofc_id'] == 1 ? 'OSEC' : ($cost['ofc_id'] == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $cost['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach

                {{-- B. MOOE --}}
                <tr>
                    <td>B. MOOE</td>
                    <td></td>
                    @for ($year = 0; $year < $header['years'] + 1; $year++)
                        <td></td>
                    @endfor
                </tr>
                
                @foreach ($groupedContinuingCosts as $cost)
                    @if ($cost['aclass'] == 2) {{-- MOOE --}}
                        <tr>
                            <td>- {{ $cost['name'] }}</td>
                            <td>{{ $cost['ofc_id'] == 1 ? 'OSEC' : ($cost['ofc_id'] == 2 ? 'Regional Office I' : 'Monitoring Office') }}</td>
                            @foreach (range($header['yearStart'], $header['yearStart'] + $header['years']) as $year)
                                <td>
                                    {{-- Display the quantity for the year, if it exists --}}
                                    {{ $cost['quantities'][$year] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach
            </table>
        </div>
    </div>
{{-- @endif --}}
