{{-- Page Number --}}
@php
    if (!isset($pages)) {
        $pages = 1;
    }

    function getHierarchy($id) {
        return $id == 1 ? 'Intermediate Outcome' : ($id == 2 ? 'Immediate Outcome' : 'Outputs');
    }
@endphp

@if ($is_generate_all == false)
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
@else
    <div class="header-container-cover t-c">
        @include('pdf.cover-logo')
    </div>
@endif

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
                @php
                    // Decode JSON data back to an array
                    $pmfArray = json_decode($part3c, true);

                    // Group PMF entries by project type
                    $groupedPmf = collect($pmfArray)->groupBy('project_type');

                    // Extract Internal ICT Projects and GAA Projects
                    $internalICTProjects = $groupedPmf->get('Internal ICT Projects', collect());
                    $gaaProjects = $groupedPmf->get('GAA Projects', collect());
                    $otherProjects = $groupedPmf->except(['Internal ICT Projects', 'GAA Projects']);

                    // Combine the projects in the desired order
                    $sortedPmf = $internalICTProjects->merge($gaaProjects)->merge($otherProjects);
                @endphp

                @if ($sortedPmf->isEmpty())
                    <p>No entry found on the database</p>
                @else
                    @foreach ($sortedPmf as $type => $projects)
                        <h5>{{ strtoupper($type) }}</h5> {{-- Add section header for each project type --}}
                        @php $rank = 1; @endphp {{-- Initialize rank variable --}}
                        @foreach ($projects as $item)
                        <h4 class="uppercase-text">{{ $rank }}. {{ $item['category_name'] ?? 'N/A' }} : {{ $item['project_name'] ?? 'N/A' }}</h4>
                        <table class="part3c">
                                <colgroup>
                                    <col>
                                    <col>
                                    <col>
                                    <col>
                                    <col>
                                    <col>
                                    <col>
                                </colgroup>
                                <tr>
                                    <th style="width: 17%;">Hierarchy of Targeted Results</th>
                                    <th style="width: 19%;">Objectively Verifiable Indicators (OVI)</th>
                                    <th style="width: 16%;">Baseline Data</th>
                                    <th style="width: 16%;">Targets</th>
                                    <th style="width: 16%;">Data Collection Methods</th>
                                    <th style="width: 16%;">Responsibility To Collect Data</th>
                                </tr>
                                <tr>
                                    <td><b>{{ getHierarchy($item['hierarchy']) }}</b> of {{ $item['outcome'] }}</td>
                                    <td>
                                        @foreach ($item['indicator'] as $ovi)
                                            {{ $ovi['ovi_indicator'] }}<br><br>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($item['baseline'] as $base)
                                            {{ $base['ovi_baseline'] }}<br><br>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($item['targets'] as $target)
                                            {{ $target['ovi_target'] }}<br><br>
                                        @endforeach
                                    </td>
                                    <td>{{ $item['methods'] }}</td>
                                    <td>{{ $item['responsibility'] }}</td>
                                </tr>
                            </table>
                            @php $rank++; @endphp {{-- Increment rank variable --}}
                        @endforeach
                    @endforeach
                @endif
            </li>
        </ol>
    </div>
</div>