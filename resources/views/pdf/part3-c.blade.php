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
                @endphp

                @if ($groupedPmf->isEmpty())
                    <p>No entry found on the database</p>
                @else
                    @foreach ($groupedPmf as $type => $projects)
                        <h5>{{ strtoupper($type) }}</h5> {{-- Add section header for each project type --}}
                        @foreach ($projects as $item)
                        <h4>{{ $item['category_name'] ?? 'N/A' }} : {{ $item['project_name'] ?? 'N/A' }}</h4>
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
                                    <th style="width: 25%;">HIERARCHY OF TARGETED RESULTS</th>
                                    <th style="width: 13%;">OBJECTIVELY VERIFIABLE INDICATORS (OVI)</th>
                                    <th style="width: 13%;">BASELINE DATA</th>
                                    <th style="width: 13%;">TARGETS</th>
                                    <th style="width: 13%;">DATA COLLECTION METHODS</th>
                                    <th style="width: 13%;">RESPONSIBILITY TO COLLECT DATA</th>
                                </tr>
                                <tr>
                                    <td><b>{{ getHierarchy($item['hierarchy']) }}</b> of {{ $item['outcome'] }}</td>
                                    <td>
                                        @foreach ($item['indicator'] as $ovi)
                                            <i>{{ $ovi['ovi_indicator'] }}</i><br><br>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($item['baseline'] as $base)
                                            <i>{{ $base['ovi_baseline'] }}</i><br><br>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($item['targets'] as $target)
                                            <i>{{ $target['ovi_target'] }}</i><br><br>
                                        @endforeach
                                    </td>
                                    <td>{{ $item['methods'] }}</td>
                                    <td>{{ $item['responsibility'] }}</td>
                                </tr>
                            </table>
                        @endforeach
                    @endforeach
                @endif
            </li>
        </ol>
    </div>
</div>
