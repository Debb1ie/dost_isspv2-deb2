{{-- Page Number --}}
@php
    if (!isset($pages)) {
        $pages = 1;
    }
@endphp
<!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->
@if ($is_generate_all == false)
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
        
    </div>
@endif

{{-- Body --}}
<div class="container">
    {{-- Subtitle --}}
    {{-- <div class="subtitle-container">
        <h4>PART IV. RESOURCE REQUIREMENTS</h4>
    </div> --}}
    {{-- Content --}}
    <div class="message-body">
        <div>
            <div>
                <div class="subtitle-container">
                    <h4>B. ICT ORGANIZATIONAL STRUCTURE</h4>
                </div>

                {{-- Existing ICT Organizational Structure --}}
                @if ($part4b['agency_profile'] && $part4b['agency_profile']->agn_ict_orgchart)
                    <div class="subtitle-container">
                        <h4>B.1 EXISTING ICT ORGANIZATIONAL STRUCTURE</h4>
                    </div>
                    <div style="text-align: center;margin-top:15px; page-break-inside:avoid;">
                        <img style="max-width:720px;height:420px"
                            src="{{ public_path('storage/file_uploads/' . $part4b['agency_profile']->agn_ict_orgchart) }}"
                            alt="">
                    </div>

                    <div class="page-break"></div>

                    <div class="subtitle-container">
                        <h4>B.1 EXISTING ICT ORGANIZATIONAL STRUCTURE</h4>
                    </div>
                    <table class="table-plain">
                        <thead class="text-uppercase" style="background-color:#89c0de; text-transform:uppercase">
                            <th>Permanent Positions</th>
                            <th>Salary Grade</th>
                            <th>No. of Personnel</th>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach ($part4b['exisitingOrgStructure'] as $row)
                                @if ($row->type == 'permanent')
                                    @php $total += $row->pCount; @endphp
                                    <tr>
                                        <td>{{ $row->position }}</td>
                                        <td style="text-align: center;">{{ $row->sGrade }}</td>
                                        <td style="text-align: center;">{{ $row->pCount }}</td>
                                    </tr>
                                @endif
                            @endforeach
                            <tr style="background-color:#d5d5d5; text-transform:uppercase; font-weight:bold">
                                <td colspan="2" style="text-align: right">Total</td>
                                <td style="text-align: center;">{{ $total }}</td>
                            </tr>
                        </tbody>

                        <thead class="text-uppercase" style="background-color:#89c0de; text-transform:uppercase">
                            <th>Contractual Positions</th>
                            <th>Salary Grade</th>
                            <th>No. of Personnel</th>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach ($part4b['exisitingOrgStructure'] as $row)
                                @if ($row->type == 'contractual')
                                    @php $total += $row->pCount; @endphp
                                    <tr>
                                        <td>{{ $row->position }}</td>
                                        <td style="text-align: center;">{{ $row->sGrade }}</td>
                                        <td style="text-align: center;">{{ $row->pCount }}</td>
                                    </tr>
                                @endif
                            @endforeach
                            <tr style="background-color:#d5d5d5; text-transform:uppercase; font-weight:bold">
                                <td colspan="2" style="text-align: right">Total</td>
                                <td style="text-align: center;">{{ $total }}</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <h4 class="t-c">No entry found on the database</h4>
                @endif
                <div class="page-break"></div>
            </div>

            {{-- Div Proposed Organizational Structure --}}
            <div>
                <div class="subtitle-container">
                    <h4>B.2. PROPOSED ICT ORGANIZATIONAL STRUCTURE</h4>
                </div>
                {{-- Proposed ICT Organizational Structure --}}
                @if ($part4b['diagrams'] && $part4b['diagrams']->ssp_ict_orgchart)
                    <div style="text-align: center;margin-top:15px">
                        <img style="max-width:720px;height:420px"
                            src="{{ public_path('storage/file_uploads/' . $part4b['diagrams']->ssp_ict_orgchart) }}"
                            alt="">
                    </div>

                    <div class="page-break"></div>
                <div class="subtitle-container">
                    <h4>B.2. PROPOSED ICT ORGANIZATIONAL STRUCTURE</h4>
                </div>
                    <table class="table-plain">
                        <thead class="text-uppercase" style="background-color:#89c0de; text-transform:uppercase">
                            <th>Permanent Positions</th>
                            <th>Salary Grade</th>
                            <th>No. of Personnel</th>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach ($part4b['proposedOrgStructure'] as $row)
                                @if ($row->type == 'permanent')
                                    @php $total += $row->pCount; @endphp
                                    <tr>
                                        <td>{{ $row->position }}</td>
                                        <td style="text-align: center;">{{ $row->sGrade }}</td>
                                        <td style="text-align: center;">{{ $row->pCount }}</td>
                                    </tr>
                                @endif
                            @endforeach
                            <tr style="background-color:#d5d5d5; text-transform:uppercase; font-weight:bold">
                                <td colspan="2" style="text-align: right">Total</td>
                                <td style="text-align: center;">{{ $total }}</td>
                            </tr>
                        </tbody>

                        <thead class="text-uppercase" style="background-color:#89c0de; text-transform:uppercase">
                            <th>Contractual Positions</th>
                            <th>Salary Grade</th>
                            <th>No. of Personnel</th>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach ($part4b['proposedOrgStructure'] as $row)
                                @if ($row->type == 'contractual')
                                    @php $total += $row->pCount; @endphp
                                    <tr>
                                        <td>{{ $row->position }}</td>
                                        <td style="text-align: center;">{{ $row->sGrade }}</td>
                                        <td style="text-align: center;">{{ $row->pCount }}</td>
                                    </tr>
                                @endif
                            @endforeach
                            <tr style="background-color:#d5d5d5; text-transform:uppercase; font-weight:bold">
                                <td colspan="2" style="text-align: right">Total</td>
                                <td style="text-align: center;">{{ $total }}</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <h4 class="t-c">No entry found on the database</h4>
                @endif
                <div class="page-break"></div>
            </div>

            {{-- Div Placement in Agency Organizational Chart --}}
            <div>
                <div class="subtitle-container">
                    <h4>B.3. PLACEMENT OF THE PROPOSED ICT ORGANIZATIONAL STRUCTURE IN THE
                    AGENCY ORGANIZATIONAL CHART</h4>
                </div>
                {{-- Placement in Agency Organizational Chart --}}
                @if ($part4b['diagrams'] && $part4b['diagrams']->ssp_ict_orgplcmnt)
                    <div style="text-align: center;margin-top:15px">
                        <img style="max-width:720px;height:420px"
                            src="{{ public_path('storage/file_uploads/' . $part4b['diagrams']->ssp_ict_orgplcmnt) }}"
                            alt="">
                    </div>
                @else
                    <h4 class="t-c">No entry found on the database</h4>
                @endif
            </div>
        </div>
    </div>
</div>
