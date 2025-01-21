{{-- Page Number --}}
@php
    if(!isset($pages)) {
        $pages = 1;
    }

    function getHierarchy($id){
        return $id == 1 ? 'Intermediate Outcome' : ($id == 2 ? 'Immediate Outcome' : 'Outputs');
    }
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
            <!-- <hr> -->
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
                <table class="part3c">
                    <colgroup>
                        <col>
                        <col>
                        <col>
                        <col>
                        <col>
                        <col>
                    </colgroup>
                    <tr>
                        <th style="width: 31%;">Hierarchy of targeted results<span class="exponent-degree">1</span></th>
                        <th style="width: 13%;">Objectively verifiable indicators (OVI)<span class="exponent-degree">2</span></th>
                        <th style="width: 13%;">Baseline data<span class="exponent-degree">3</span></th>
                        <th style="width: 13%;">Targets<span class="exponent-degree">4</span></th>
                        <th style="width: 13%;">Data collection methods<span class="exponent-degree">5</span></th>
                        <th style="width: 13%;">Responsibility to collect data<span class="exponent-degree">6</span></th>
                    </tr>
                    @php
                        // Decode JSON back to an array
                        $pmfArray = json_decode($part3c, true);
                    @endphp
                    @if (empty($pmfArray))
                        <tr>
                            <td colspan="6">No entry found on the database</td>
                        </tr>
                    @else
                        @foreach ($pmfArray as $item)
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
                        @endforeach
                    @endif
                </table>
            </li>
        </ol>
    </div>
</div>