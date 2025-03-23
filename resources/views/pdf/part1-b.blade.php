{{-- Page Number --}}
@php
    if(!isset($pages)) {
        $pages = 1;
    }
    $CELL = 13;
    $MARGIN = 4;
@endphp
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
        <h4>PART I. ORGANIZATIONAL PROFILE</h4>
    </div>
    <div style="margin-bottom: 20px"></div>
    {{-- Content --}}
    <div class="message-body"><b>
        
        <div style="margin-left: 25px;"><b>B. DEPARTMENT / AGENCY PROFILE</b></div>
        <br>
        <div>

            <p style="margin-left: 40px;">
                B.1 Name of Designated IS Planner
            </p>
        <div style="margin-left: 60px;">
            @if ($part1b['own_agency']->isp_fname != null && $part1b['own_agency']->isp_lname != null)
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Name</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">{{ $part1b['own_agency']->isp_fname . ' ' . $part1b['own_agency']->isp_mi . ' ' . $part1b['own_agency']->isp_lname . ($part1b['own_agency']->isp_sfx ? $part1b['own_agency']->isp_sfx : '') }}</span>
                </div>
            @else
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Name</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">No Designated IS Planner</span>
                </div>
            @endif
        </div>
        @if ($part1b['own_agency']->isp_position != null)
            <div style="margin-left: 60px;">
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Plantilla Position</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">{{ $part1b['own_agency']->isp_position }}</span>
                </div>
            </div>
        @else
            <div style="margin-left: 60px;">
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Plantilla Position</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">No Position</span>
                </div>
            </div>
        @endif
        @if ($part1b['own_agency']->isp_office != null)
            <div style="margin-left: 60px;">
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Organizational Unit</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">{{ $part1b['own_agency']->isp_office }}</span>
                </div>
            </div>
        @else
            <div style="margin-left: 60px;">
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Organizational Unit</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">No Office</span>
                </div>
            </div>
        @endif
        @if ($part1b['own_agency']->isp_email != null)
            <div style="margin-left: 60px;">
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Email Address</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">{{ $part1b['own_agency']->isp_email }}</span>
                </div>
            </div>
        @else
            <div style="margin-left: 60px;">
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Email Address</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">No Email</span>
                </div>
            </div>
        @endif
        @if ($part1b['own_agency']->isp_contact != null)
            <div style="margin-left: 60px;">
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 150px;">Contact Number/s</span>
                    <span style="display: inline-block; width: 30px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">{{ $part1b['own_agency']->isp_contact }}</span>
                </div>
            </div>
        @else
            <div style="margin-left: 60px;">
                <div style="display: flex; align-items: flex-start;">
                    <span style="display: inline-block; width: 200px;">Contact Number/s</span>
                    <span style="display: inline-block; width: 100px;">:</span>
                    <span style="display: inline-block; padding-left: 10px;">No Contact</span>
                </div>
            </div>
        @endif
        </div>
                    <div>
                        
                        <p style="margin-left: 40px;">
                            B.2 Current Annual ICT Budget
                        </p>

                        @if ($agencyFunding)
                        @foreach ($agencyFunding as $funding)
                        <p style="margin-left: 60px;">{{ $funding['name'] }} ({{ $funding['code'] }}) : Php {{ $funding['amount'] }}</p>
                        @endforeach
                        @else
                            <p>No funding sources available.</p>
                        @endif



                    </div>
                    <div>
                        
                        <p style="margin-left: 40px;">
                            B.3 Organizational Structure
                        </p>
                        @if(!empty($human_resources) && isset($human_resources['success']) && $human_resources['success'] && count($human_resources['data']) > 0)
                        <div style="margin-left: 150px; padding: 5px;">
                            <table style="width: 80%; border-collapse: collapse; border: 1px solid black; font-size: 12px;">
                                <thead style="background-color: #333; color: white;">
                                    <tr>
                                        <td style="border: 1px solid black; padding: 3px; text-align: center;">
                                            <b class="uppercase">{{ $currentAgency['agn_name'] ?? 'N/A' }}</b>
                                        </td>
                                        <td style="border: 1px solid black; padding: 3px; text-align: center;"><b>MALE</b></td>
                                        <td style="border: 1px solid black; padding: 3px; text-align: center;"><b>FEMALE</b></td>
                                        <td style="border: 1px solid black; padding: 3px; text-align: center;"><b>TOTAL</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($human_resources['data'] as $hr)
                                        <tr>
                                            <td style="border: 1px solid black; padding: 3px; font-weight: bold; background-color: #ddd;">NO. OF ACTUAL PLANTILLA POSITIONS</td>
                                            <td style="border: 1px solid black; text-align: center;"></td>
                                            <td style="border: 1px solid black; text-align: center;"></td>
                                            <td style="border: 1px solid black; font-weight: bold; text-align: center;">{{$agencyPlantilla}}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black; padding: 3px; font-weight: bold; background-color: #ddd;">FILLED-UP PLANTILLA POSITIONS</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $hr['ssp_prmnt_male'] ?? 0 }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $hr['ssp_prmnt_female'] ?? 0 }}</td>
                                            <td style="border: 1px solid black; font-weight: bold; text-align: center;">{{ ($hr['ssp_prmnt_male'] ?? 0) + ($hr['ssp_prmnt_female'] ?? 0) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black; padding: 3px; font-weight: bold; background-color: #ddd;">CONTRACTUAL</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $hr['ssp_cos_male'] ?? 0 }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $hr['ssp_cos_female'] ?? 0 }}</td>
                                            <td style="border: 1px solid black; font-weight: bold; text-align: center;">{{ ($hr['ssp_cos_male'] ?? 0) + ($hr['ssp_cos_female'] ?? 0) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black; padding: 3px; font-weight: bold; background-color: #ddd;">NON-PERMANENT</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $hr['ssp_nprmnt_male'] ?? 0 }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $hr['ssp_nprmnt_female'] ?? 0 }}</td>
                                            <td style="border: 1px solid black; font-weight: bold; text-align: center;">{{ ($hr['ssp_nprmnt_male'] ?? 0) + ($hr['ssp_nprmnt_female'] ?? 0) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black; padding: 3px; font-weight: bold; background-color: #ddd;">TOTAL NUMBER OF EMPLOYEES</td>
                                            <td style="border: 1px solid black; text-align: center; font-weight: bold;">{{ ($hr['ssp_prmnt_male'] ?? 0) + ($hr['ssp_cos_male'] ?? 0) + ($hr['ssp_nprmnt_male'] ?? 0) }}</td>
                                            <td style="border: 1px solid black; text-align: center; font-weight: bold;">{{ ($hr['ssp_prmnt_female'] ?? 0) + ($hr['ssp_cos_female'] ?? 0) + ($hr['ssp_nprmnt_female'] ?? 0) }}</td>
                                            <td style="border: 1px solid black; text-align: center; font-weight: bold;">
                                                {{ ($hr['ssp_prmnt_male'] ?? 0) + ($hr['ssp_prmnt_female'] ?? 0) + 
                                                   ($hr['ssp_cos_male'] ?? 0) + ($hr['ssp_cos_female'] ?? 0) + 
                                                   ($hr['ssp_nprmnt_male'] ?? 0) + ($hr['ssp_nprmnt_female'] ?? 0) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        
                        @else
                            <p style="margin-left: 40px;">No human resource data available.</p>
                        @endif
                    </div>
                    
                    <div style="margin-left: 40px;">
                        No. of Regional/Extension Offices: 
                        @if ($part1b['agencies'] != '')
                            {{ $part1b['org_structure']['regional'] }}
                        @else
                            {{ $part1b['own_agency']->regional ?? 0 }}
                        @endif
                    </div>
                    <div style="margin-left: 40px;">
                        No. of Provincial Offices: 
                        @if ($part1b['agencies'] != '')
                            {{ $part1b['org_structure']['provincial'] }}
                        @else
                            {{ $part1b['own_agency']->provincial ?? 0 }}
                        @endif
                    </div>
                    <div style="margin-left: 40px;">
                        No. of Other Offices: 
                        @if ($part1b['agencies'] != '')
                            {{ $part1b['org_structure']['other_offices'] }}
                        @else
                            {{ $part1b['own_agency']->other_offices ?? 0 }}
                        @endif
                    </div>
                    
                    <div style="margin-bottom: 40px;"></div>
                    
                    <div>
                        <p style="margin-left: 40px;">
                            B.4 Organizational Chart
                        </p>
                    
                        @if (!empty($agencyOrgChart))
                            @php
                                // Get the full path for the image
                                $imagePath = public_path('storage/file_uploads/' . $agencyOrgChart);
                            @endphp
                    
                            @if (file_exists($imagePath))
                                <div style="text-align: center;">
                                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents($imagePath)) }}" 
                                         alt="Org Chart"
                                         style="width: 600px; height: 400px; object-fit: contain; border: 1px solid #ccc; display: block; margin: 0 auto; background-color: white;">
                                </div>
                            @else
                                <p style="text-align: center;">No organizational chart available (File Not Found).</p>
                            @endif
                        @else
                            <p style="text-align: center;">No organizational chart available.</p>
                        @endif
                    </div>
                    
                    <div style="margin-bottom: 40px;"></div>
                    
                    <div style="margin-left: 40px;">
                        @if (!empty($agencyOffices))
                            <div class="mt-5">
                                @foreach ($agencyOffices as $office)
                                    <div class="mt-4">
                                        <p class="font-bold">{{ $office['ofc_name'] }}</p>
                                        <p style="text-indent: 40px;">{{ $office['ofc_function'] }}</p> <!-- Indents first line -->
                                        <br><br> <!-- Space between different offices -->
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p style="margin-left: 40px;">No offices found.</p>
                        @endif
                    </div>                    
    </b>
    </div>
</div>

{{-- PART 1-B-1 --}}
@if ($part1b['agencies'] != '')
    @php
        $agencyCount = count($part1b['agencies']);
        $counter = 0;
        $agency = $part1b['agencies'];
        
    @endphp
    @while ($counter < $agencyCount)
        @php
            $buffer = 408;
        @endphp
        <div class="page-break"></div>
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
        <div class="container" style="width: 900px">
            {{-- Subtitle --}}
            <div class="subtitle-container" style="width: 860px">
                <h4>PART I. ORGANIZATIONAL PROFILE</h4>
            </div>
            {{-- Content --}}
            <div class="message-body">
                <p style="margin-left: 10px;"><b>TABLE B-1 (FOR DEPARTMENT-WIDE ORGANIZATIONS ONLY)</b></p>
                <table class="part1b-table" style="margin-bottom: 20px;">
                    <tr>
                        <th rowspan="2" style="width: 121px;">ORGANIZATIONAL UNIT</th>
                        <th rowspan="2" style="width: 130px;">NAME OF AGENCY HEAD</th>
                        <th colspan="4">DESIGNATED IS PLANNER</th>
                        <th rowspan="2" style="width: 63px; font-size: 7.5">NUMBER OF EMPLOYEES</th>
                        <th rowspan="2" style="width: 90px;">CURRENT ANNUAL ICT BUDGET</th>
                    </tr>
                    <tr>
                        <th style="width: 120px;">NAME</th>
                        <th style="width: 70px;">PLANTILLA POSITION</th>
                        <th style="width: 120px;">EMAIL ADDRESS</th>
                        <th style="width: 65px;">CONTACT NUMBER</th>
                    </tr>
                    @while ($buffer > 0 && $counter < $agencyCount)
                        @php
                            $lineCount = 1;
                            $ignore = [
                                'head_mi',
                                'head_lname',
                                'head_sfx',
                                'isp_mi',
                                'isp_lname',
                                'isp_sfx',
                                'total_employee'
                            ];
                            $headName = $agency[$counter]->head_fname . ' ' . $agency[$counter]->head_mi . ' ' . $agency[$counter]->head_lname . ($agency[$counter]->head_sfx ? ' ' . $agency[$counter]->head_sfx : '' );
                            $ispName = $agency[$counter]->isp_fname . ' ' . $agency[$counter]->isp_mi . ' ' . $agency[$counter]->isp_lname . ($agency[$counter]->isp_sfx ? ' ' . $agency[$counter]->isp_sfx : '' ); 
                            foreach ($agency[$counter] as $key => $value) {
                                if (in_array($key, $ignore)) {
                                    continue;
                                }
                                if ($key == 'head_fname') {
                                    $charCount = Str::length($headName);
                                } else if ($key == 'isp_fname') {
                                    $charCount = Str::length($ispName);
                                } else {
                                    $charCount = Str::length($value);
                                }

                                if ($key == 'agn_name') {
                                    $lineCount = ceil($charCount / 21) > $lineCount ? ceil($charCount / 21) : $lineCount;
                                }
                                if ($key == 'head_fname') {
                                    $lineCount = ceil($charCount / 24) > $lineCount ? ceil($charCount / 24) : $lineCount;
                                }
                                if ($key == 'isp_fname') {
                                    $lineCount = ceil($charCount / 24) > $lineCount ? ceil($charCount / 24) : $lineCount;
                                }
                                if ($key == 'isp_position') {
                                    $lineCount = ceil($charCount / 11) > $lineCount ? ceil($charCount / 11) : $lineCount;
                                }
                                if ($key == 'isp_email') {
                                    $lineCount = ceil($charCount / 25) > $lineCount ? ceil($charCount / 25) : $lineCount;
                                }
                                if ($key == 'isp_contact') {
                                    $lineCount = ceil($charCount / 12) > $lineCount ? ceil($charCount / 12) : $lineCount;
                                }
                            }
                            $buffer -= ($lineCount * $CELL) + $MARGIN;
                        @endphp
                        @if ($buffer < 0)
                            @break
                        @endif
                        <tr>
                            <td>{{ $agency[$counter]->agn_name }}</td>
                            <td>{{ $headName }}</td>
                            <td>{{ $ispName }}</td>
                            <td>{{ $agency[$counter]->isp_position }}</td>
                            <td style="font-size: 7">{{ $agency[$counter]->isp_email }}</td>
                            <td style="font-size: 7">{{ $agency[$counter]->isp_contact }}</td>
                            <td style="text-align: center">{{ $agency[$counter]->total_employee ?? 0 }}</td>
                            <td style="font-size: 7; text-align: center"></td>
                        </tr>
                        @php
                            $counter++;
                        @endphp
                    @endwhile
                    @while ($buffer > 0)
                        <tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td></td>
                        </tr>
                        @php
                            $buffer -= $CELL + $MARGIN;
                        @endphp
                    @endwhile
                </table>
            </div>
        </div>
    @endwhile
@endif