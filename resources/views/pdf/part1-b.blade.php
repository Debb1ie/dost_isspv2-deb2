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
                    <li>Organizational Structure
                        <ul style="margin-left: 20px;">
                            <li class="no-margin">
                                <div>
                                    @if ($part1b['agencies'] != '')
                                        {{ $part1b['org_structure']['total_employee']}}
                                    @else
                                        {{ $part1b['own_agency']->total_employee ?? 0}}
                                    @endif
                                    Total Employees
                                </div>
                            <li class="no-margin">
                                <div>
                                    @if ($part1b['agencies'] != '')
                                        {{ $part1b['org_structure']['regional']}}
                                    @else
                                        {{ $part1b['own_agency']->regional ?? 0}}
                                    @endif
                                    Regional/Extension Offices
                                </div>
                            </li>
                            <li class="no-margin">
                                <div>
                                    @if ($part1b['agencies'] != '')
                                        {{ $part1b['org_structure']['provincial']}}
                                    @else
                                        {{ $part1b['own_agency']->provincial ?? 0}}
                                    @endif
                                    Provincial Offices
                                </div>
                            </li>
                            <li class="no-margin">
                                <div>
                                    @if ($part1b['agencies'] != '')
                                        {{ $part1b['org_structure']['other_offices']}}
                                    @else
                                        {{ $part1b['own_agency']->other_offices ?? 0}}
                                    @endif
                                    Other Offices
                                </div>
                            </li>
                        </ul>
                    </li>
                </ol>
            </li>
        </ol>
    </div>
</div>

{{-- PART 1-B-1 --}}
@if ($part1b['agencies'] != '')
    @php
        $agency_count = count($part1b['agencies']);
        $current_agency = 0;
        $iteration = 0;
        $agency = $part1b['agencies'];
    @endphp
    @while ($iteration++ != (int) ($agency_count / 25) + 1)
        @php
            $counter = 0;
        @endphp
        <div class="page-break"></div>
        {{-- Page Number --}}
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
                <p style="margin-left: 10px;"><b>TABLE B-1 (FOR DEPARTMENT-WIDE ORGANIZATIONS ONLY)</b></p>
                <table class="part1b-table" style="margin-bottom: 50px;">
                    <tr>
                        <th rowspan="2" style="width: 121px;">ORGANIZATIONAL UNIT</th>
                        <th rowspan="2" style="width: 85px;">NAME OF AGENCY HEAD</th>
                        <th colspan="4">DESIGNATED IS PLANNER</th>
                        <th rowspan="2" style="width: 68px;">NUMBER OF EMPLOYEES</th>
                        <th rowspan="2" style="width: 79px;">CURRENT ANNUAL ICT BUDGET</th>
                    </tr>
                    <tr>
                        <th style="width: 91px;">NAME</th>
                        <th style="width: 57px;">PLANTILLA POSITION</th>
                        <th style="width: 57px;">EMAIL ADDRESS</th>
                        <th style="width: 57px;">CONTACT NUMBER</th>
                    </tr>
                    @if (($agency_count - $current_agency) >= 25)
                        @for ($i = 0; $i < 25; $i++) {
                            <tr>
                                <td>{{ $agency[$current_agency + $i]->agn_name }}</td>
                                <td>{{ $agency[$current_agency + $i]->head_fname . ' ' . $agency[$current_agency + $i]->head_mi . ' ' . $agency[$current_agency + $i]->head_lname . ($agency[$current_agency + $i]->head_sfx ? $agency[$current_agency + $i]->head_sfx : '' ) }}</td>
                                <td>{{ $agency[$current_agency + $i]->isp_fname . ' ' . $agency[$current_agency + $i]->isp_mi . ' ' . $agency[$current_agency + $i]->isp_lname . ($agency[$current_agency + $i]->isp_sfx ? $agency[$current_agency + $i]->isp_sfx : '' ) }}</td>
                                <td>{{ $agency[$current_agency + $i]->isp_position }}</td>
                                <td>{{ $agency[$current_agency + $i]->isp_email }}</td>
                                <td>{{ $agency[$current_agency + $i]->isp_contact }}</td>
                                <td>{{ $agency[$current_agency + $i]->total_employee ?? 0 }}</td>
                                <td></td>
                            </tr>
                            @php
                                $current_agency++;
                            @endphp
                        }
                        @endfor 
                    @else
                        @for ($i = 0; $i < $agency_count - $current_agency; $i++) {
                            <tr>
                                <td>{{ $agency[$current_agency + $i]->agn_name }}</td>
                                <td>{{ $agency[$current_agency + $i]->head_fname . ' ' . $agency[$current_agency + $i]->head_mi . ' ' . $agency[$current_agency + $i]->head_lname . ($agency[$current_agency + $i]->head_sfx ? $agency[$current_agency + $i]->head_sfx : '' ) }}</td>
                                <td>{{ $agency[$current_agency + $i]->isp_fname . ' ' . $agency[$current_agency + $i]->isp_mi . ' ' . $agency[$current_agency + $i]->isp_lname . ($agency[$current_agency + $i]->isp_sfx ? $agency[$current_agency + $i]->isp_sfx : '' ) }}</td>
                                <td>{{ $agency[$current_agency + $i]->isp_position }}</td>
                                <td>{{ $agency[$current_agency + $i]->isp_email }}</td>
                                <td>{{ $agency[$current_agency + $i]->isp_contact }}</td>
                                <td>{{ $agency[$current_agency + $i]->total_employee ?? 0 }}</td>
                                <td></td>
                            </tr>
                            @php
                                $counter = $i;
                            @endphp
                        }
                        @endfor 
                        @php
                            $current_agency += $counter;
                        @endphp
                        @while(($current_agency % 25) != 24)
                            @php $current_agency++ @endphp
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                        @endwhile
                    @endif
                </table>
            </div>
        </div>
    @endwhile
@endif