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
        <ol class="B">
            <li><b>DEPARTMENT / AGENCY PROFILE</b>
                <ol>
                    <li>{{ $part1b->isp_fname . ' ' . $part1b->isp_mi . ' ' . $part1b->isp_lname . ($part1b->isp_sfx ? $part1b->isp_sfx : '' ) }}
                        <ul style="margin-left: 20px;">
                            @if ($part1b->isp_position != null)
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->isp_position }}
                                    </div>
                                </li>
                            @endif
                            @if ($part1b->isp_office != null)
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->isp_office }}
                                    </div>
                                </li>
                            @endif
                            @if ($part1b->isp_email != null)
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->isp_email }}
                                    </div>
                                </li>
                            @endif
                            @if ($part1b->isp_contact != null)
                                <li class="no-margin">
                                    <div>
                                        {{ $part1b->isp_contact }}
                                    </div>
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
                                    {{ $part1b->total_employee ?? 0}} Total Employees
                                </div>
                            <li class="no-margin">
                                <div>
                                    {{ $part1b->regional ?? 0}} Regional/Extension Offices
                                </div>
                            </li>
                            <li class="no-margin">
                                <div>
                                    {{ $part1b->provincial ?? 0}} Provincial Offices
                                </div>
                            </li>
                            <li class="no-margin">
                                <div>
                                    {{ $part1b->other_offices ?? 0}} Other Offices
                                </div>
                            </li>
                        </ul>
                    </li>
                </ol>
            </li>
        </ol>
    </div>
</div>