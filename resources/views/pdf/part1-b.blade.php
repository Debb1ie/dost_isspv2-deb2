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
    {{-- Content --}}
    <div class="message-body">
        <ol class="B">
            <li><b>DEPARTMENT / AGENCY PROFILE</b>
                <ol>
                    <li>@if ($part1b['own_agency']->isp_fname != null && $part1b['own_agency']->isp_lname != null)
{{ $part1b['own_agency']->isp_fname . ' ' . $part1b['own_agency']->isp_mi . ' ' . $part1b['own_agency']->isp_lname . ($part1b['own_agency']->isp_sfx ? $part1b['own_agency']->isp_sfx : '') }}
                        @else
No Designated IS Planner
                        @endif
                        <ul style="margin-left: 20px;">
                            @if ($part1b['own_agency']->isp_position != null)
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b['own_agency']->isp_position }}
                                    </div>
                                </li>
                            @else
                                <li class="no-margin">
                                    <div>No Position</div>
                                </li>
                            @endif
                            @if ($part1b['own_agency']->isp_office != null)
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b['own_agency']->isp_office }}
                                    </div>
                                </li>
                            @else
                                <li class="no-margin">
                                    <div>No Office</div>
                                </li>
                            @endif
                            @if ($part1b['own_agency']->isp_email != null)
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b['own_agency']->isp_email }}
                                    </div>
                                </li>
                            @else
                                <li class="no-margin">
                                    <div>No Email</div>
                                </li>
                            @endif
                            @if ($part1b['own_agency']->isp_contact != null)
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b['own_agency']->isp_contact }}
                                    </div>
                                </li>
                            @else
                                <li class="no-margin">
                                    <div>No Contact</div>
                                </li>
                            @endif
                        </ul>
                    </li>
                    <li>Current Annual ICT Budget
                        <ul style="margin-left: 20px;">
                            <li class="no-margin">
                                <div>
                                    Other Sources of Funds
                                </div>
                            </li>
                        </ul>
                    </li>
                    <div class="subtitle-container">
                        <h4>B.3 ORGANIZATIONAL STRUCTURE</h4>
                    </div>
                    <table class="org-structure-table" border="1" cellspacing="0" cellpadding="5">
                        <tr>
                            <th></th>
                            <th>Male</th>
                            <th>Female</th>
                            <th>Total</th>
                        </tr>
                        <tr>
                            <td>Actual Plantilla Positions</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Filled-up Plantilla Positions</td>
                            <td>{{ $org_structure?->ssp_prmnt_male ?? 'No Data' }}</td>
                            <td>{{ $org_structure?->ssp_prmnt_female ?? 'No Data' }}</td>
                            <td>{{ ($org_structure?->ssp_prmnt_male ?? 0) + ($org_structure?->ssp_prmnt_female ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td>Contractual</td>
                            <td>{{ $org_structure?->ssp_cos_male ?? 'No Data' }}</td>
                            <td>{{ $org_structure?->ssp_cos_female ?? 'No Data' }}</td>
                            <td>{{ ($org_structure?->ssp_cos_male ?? 0) + ($org_structure?->ssp_cos_female ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td>Non-Permanent</td>
                            <td>{{ $org_structure?->ssp_nprmnt_male ?? 'No Data' }}</td>
                            <td>{{ $org_structure?->ssp_nprmnt_female ?? 'No Data' }}</td>
                            <td>{{ ($org_structure?->ssp_nprmnt_male ?? 0) + ($org_structure?->ssp_nprmnt_female ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td><b>Total No. Of Employees</b></td>
                            <td><b>{{ ($org_structure?->ssp_prmnt_male ?? 0) + ($org_structure?->ssp_cos_male ?? 0) + ($org_structure?->ssp_nprmnt_male ?? 0) }}</b></td>
                            <td><b>{{ ($org_structure?->ssp_prmnt_female ?? 0) + ($org_structure?->ssp_cos_female ?? 0) + ($org_structure?->ssp_nprmnt_female ?? 0) }}</b></td>
                            <td><b>{{ ($org_structure?->ssp_prmnt_male ?? 0) + ($org_structure?->ssp_prmnt_female ?? 0) + ($org_structure?->ssp_cos_male ?? 0) + ($org_structure?->ssp_cos_female ?? 0) + ($org_structure?->ssp_nprmnt_male ?? 0) + ($org_structure?->ssp_nprmnt_female ?? 0) }}</b></td>
                        </tr>
                    </table>
                    
                    <div>
                        Regional/Extension Offices: 
                        @if ($part1b['agencies'] != '')
                            {{ $part1b['org_structure']['regional'] }}
                        @else
                            {{ $part1b['own_agency']->regional ?? 0 }}
                        @endif
                    </div>
                    <div>
                        Provincial Offices: 
                        @if ($part1b['agencies'] != '')
                            {{ $part1b['org_structure']['provincial'] }}
                        @else
                            {{ $part1b['own_agency']->provincial ?? 0 }}
                        @endif
                    </div>
                    <div>
                        Other Offices: 
                        @if ($part1b['agencies'] != '')
                            {{ $part1b['org_structure']['other_offices'] }}
                        @else
                            {{ $part1b['own_agency']->other_offices ?? 0 }}
                        @endif
                    </div>
                    

                </ol>
            </li>
        </ol>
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