{{-- Page Number --}}
    @php
        $pageCount = $pageCount ?? 1; // Initialize if not set
        $pages = $pages ?? 1; // Initialize pages if not set
    @endphp
    <!-- <div class="pagenum">Page {{ $pageCount++ }} of {{ $pages }}</div> -->

    <style>
        
        table.table-cost {
            width: 99.9%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-left: 1px;
            table-layout:auto;
        }
        table.table-cost, table.table-cost th, table.table-cost td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        .no-data-found{
            margin-top: 15px;
            margin-left: 50px;
            /* margin-bottom: 500px; */
        }
    </style>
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
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        </div>
        {{-- Content --}}
        <div class="message-body">
            <ol class="C">
                <li>
                    <b>SUMMARY OF INVESTMENTS</b>
                </li>
            </ol>          

            @if($part5c['grandTotal'] == 0)
                <div class="no-data-found">
                    No data found.
                </div>
            @else
                
                <!-- OFFICE PRODUCTIVITY -->
                @if($part5c['totalCostOP'] > 0)
                
                    @php $part5cData = $part5c['officeProductivity']; @endphp
                
                    @php
                            // Get the first item (key-value pair)
                        $firstItemKey = array_key_first($part5cData); 
                        $firstItem = $part5cData[$firstItemKey] ?? null; 

                        // Initialize chunks array
                        $chunkedData = [];

                        // Loop through part5cData while maintaining the first item
                        while (!empty($part5cData)) {
                            // Create a new chunk with the first item
                            $chunk = [$firstItemKey => $firstItem]; 

                            // Add up to 4 more items to the chunk
                            $chunk += array_slice($part5cData, 0, 4, true); 

                            // Add the chunk to the array
                            $chunkedData[] = $chunk;

                            // Remove the processed items from the part5cData array
                            $part5cData = array_slice($part5cData, 4, null, true); 
                        }
                    @endphp

                    @foreach($chunkedData as $chunk)

                        @if ($loop->iteration > 1)
                            <!-- Add a page break before rendering the next chunk -->
                            <div style="page-break-before: always;"></div>
                        @endif


                        <table class="table-cost">
                                    <thead>
                                        <tr >
                                            @php $years = []; @endphp
                                            @foreach($chunk as $category => $categories)
                                                @if($category == 'ITEM (Allotment Class/Object of Expenditures)')
                                                    <th rowspan="2" style="text-align:center;width:30%">
                                                        {{ $category }}
                                                    </th>
                                                @else
                                                    <th colspan="2" style="text-align:center">
                                                        {{ $category }}
                                                    </th>
                                                    @php $years[] = $category; @endphp
                                                @endif
                                            @endforeach
                                        </tr>
                                        <tr>

                                            @foreach($chunk as $category => $categories)
                                                
                                                @if($category != 'ITEM (Allotment Class/Object of Expenditures)')
                                                    <th style="text-align:center">Physical Targets</th>
                                                    <th style="text-align:center">Cost</th>
                                                @endif
                                            @endforeach
                                        </tr>
                            </thead>
                            <tbody>
                                @php $colspan = (count($chunk) * 2) - 1; @endphp
                                <tr style="background-color: #e9a600">
                                    <td colspan="{{ $colspan }}">OFFICE PRODUCTIVITY</td>
                                </tr>

                                @php $yearsGrandTotal = []; @endphp

                                @foreach($chunk as $category => $categories)

                                    @if($category === 'ITEM (Allotment Class/Object of Expenditures)')

                                        @foreach($categories as $subCategory => $subCategories)

                                            @php $bgColor = ($subCategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                            @php $i = 1; @endphp
                                            @php $grandTotal = 0; @endphp
                                            @php $yearsSubTotal = []; @endphp

                                            <tr style="background-color:<?= $bgColor ?>">
                                                <td colspan="{{ $colspan }}">
                                                    {{ $subCategory }}
                                                </td>
                                            </tr>

                                            @foreach($subCategories as $itemCategory => $items)

                                            @php $itemCount = 0; @endphp
                                            @php $yearsTotal = []; @endphp
                                            @php $totals = []; @endphp

                                            
                                                @if($items[0] != '')

                                                    <tr style="background-color:<?= $bgColor ?>">
                                                        <td colspan="{{ $colspan }}" >
                                                            {{ $i++ }}. {{ $itemCategory }}
                                                        </td>
                                                    </tr>
                                                    
                                                    @php $exp_items = explode(', ', $items[0]); @endphp


                                                    @foreach($exp_items as $item)
                                                        <tr>
                                                            <td style="padding-left:2rem">{{ $item }}</td>
                                                                @foreach($years as $year)
                                                                    @php $total = 0; @endphp
                                                                    @php $qtyCost = $chunk[$year][$subCategory][$itemCategory][0]; @endphp
                                                                    @php $qtyCost = $qtyCost[$itemCount] ?? 0; @endphp
                                                                    @php $total += $qtyCost->dst_cost ?? 0; @endphp
                                                                    @php $yearsTotal[$itemCategory][$year][] = $total; @endphp

                                                                    <td style="text-align: center;">{{ $qtyCost->dst_qty ?? '' }} </td>
                                                                    <td style="text-align: right;">{{ ($total > 0) ? number_format($qtyCost->dst_cost, 2, '.', ',') : '' }}  </td>

                                                                @endforeach
                                                        </tr>
                                                        
                                                        @php $itemCount++ @endphp

                                                    @endforeach

                                                    <tr style="background-color:#d5d5d5;font-weight:bold">
                                                        <td style="text-transform: uppercase;">TOTAL {{ $itemCategory }}</td>

                                                        @foreach($years as $year)

                                                            @php $categoryTotal = 0; @endphp
                                                            @php $subTotal = array_sum($yearsTotal[$itemCategory][$year]) ?? 0; @endphp
                                                            @php $categoryTotal += $subTotal; @endphp
                                                            @php $yearsSubTotal[$subCategory][$year][] = $categoryTotal; @endphp
                                                
                                                            <td></td>
                                                            <td style="text-align: right;">{{ ($subTotal > 0) ? number_format($subTotal, 2, '.', ',') : '-'  }}</td>
                                                        
                                                        @endforeach
                                                    </tr>
                                                @endif

                                            @endforeach

                                            <tr style="background-color: #a1a1a1; font-weight:bold">
                                                <td style="text-transform: uppercase;">TOTAL {{ $subCategory }}</td>

                                                @foreach($years as $year)

                                                    @php $grandTotal = 0; @endphp
                                                    @php $categoryTotal = array_sum($yearsSubTotal[$subCategory][$year]) ?? 0; @endphp
                                                    @php $grandTotal += $categoryTotal; @endphp
                                                    @php $yearsGrandTotal[$year][] = $grandTotal; @endphp

                                                    <td></td>
                                                    <td style="text-align: right;">{{ ($categoryTotal > 0) ? number_format($categoryTotal, 2, '.', ',') : '-'  }}</td>
                                                
                                                @endforeach
                                            </tr>

                                        @endforeach
                                    @endif
                                @endforeach


                                <tr style="background-color: #e9a600; font-weight:bold">
                                    <td style="text-transform: uppercase;">TOTAL OFFICE PRODUCTIVITY</td>

                                    @foreach($years as $year)
                                        @php $grandTotal = array_sum($yearsGrandTotal[$year]) ?? 0; @endphp

                                        <td></td>
                                        <td style="text-align: right;">{{ ($grandTotal > 0) ? number_format($grandTotal, 2, '.', ',') : '-'  }}</td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    @endforeach
                @endif

                <!-- CONTINUING COSTS -->
                @if($part5c['totalCostCC'] > 0)
                
                <div style="page-break-before: always;"></div>
                    @php $part5cData = $part5c['continuingCost']; @endphp
                    @php
                            // Get the first item (key-value pair)
                        $firstItemKey = array_key_first($part5cData); 
                        $firstItem = $part5cData[$firstItemKey] ?? null; 

                        // Initialize chunks array
                        $chunkedData = [];

                        // Loop through part5cData while maintaining the first item
                        while (!empty($part5cData)) {
                            // Create a new chunk with the first item
                            $chunk = [$firstItemKey => $firstItem]; 

                            // Add up to 4 more items to the chunk
                            $chunk += array_slice($part5cData, 0, 4, true); 

                            // Add the chunk to the array
                            $chunkedData[] = $chunk;

                            // Remove the processed items from the part5cData array
                            $part5cData = array_slice($part5cData, 4, null, true); 
                        }
                    @endphp

                    @foreach($chunkedData as $chunk)

                        @if ($loop->iteration > 1)
                            <!-- Add a page break before rendering the next chunk -->
                            <div style="page-break-before: always;"></div>
                        @endif


                        <table class="table-cost">
                                    <thead>
                                        <tr >
                                            @php $years = []; @endphp
                                            @foreach($chunk as $category => $categories)
                                                @if($category == 'ITEM (Allotment Class/Object of Expenditures)')
                                                    <th rowspan="2" style="text-align:center;width:30%">
                                                        {{ $category }}
                                                    </th>
                                                @else
                                                    <th colspan="2" style="text-align:center">
                                                        {{ $category }}
                                                    </th>
                                                    @php $years[] = $category; @endphp
                                                @endif
                                            @endforeach
                                        </tr>
                                        <tr>

                                            @foreach($chunk as $category => $categories)
                                                
                                                @if($category != 'ITEM (Allotment Class/Object of Expenditures)')
                                                    <th style="text-align:center">Physical Targets</th>
                                                    <th style="text-align:center">Cost</th>
                                                @endif
                                            @endforeach
                                        </tr>
                            </thead>
                            <tbody>
                                @php $colspan = (count($chunk) * 2) - 1; @endphp
                                <tr style="background-color: #e9a600">
                                    <td colspan="{{ $colspan }}">CONTINUNG COSTS</td>
                                </tr>

                                @php $yearsGrandTotal = []; @endphp

                                @foreach($chunk as $category => $categories)

                                    @if($category === 'ITEM (Allotment Class/Object of Expenditures)')

                                        @foreach($categories as $subCategory => $subCategories)

                                            @php $bgColor = ($subCategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                            @php $i = 1; @endphp
                                            @php $grandTotal = 0; @endphp
                                            @php $yearsSubTotal = []; @endphp

                                            <tr style="background-color:<?= $bgColor ?>">
                                                <td colspan="{{ $colspan }}">
                                                    {{ $subCategory }}
                                                </td>
                                            </tr>

                                            @foreach($subCategories as $itemCategory => $items)

                                            @php $itemCount = 0; @endphp
                                            @php $yearsTotal = []; @endphp
                                            @php $totals = []; @endphp

                                            
                                                @if($items[0] != '')

                                                    <tr style="background-color:<?= $bgColor ?>">
                                                        <td colspan="{{ $colspan }}" >
                                                            {{ $i++ }}. {{ $itemCategory }}
                                                        </td>
                                                    </tr>
                                                    
                                                    @php $exp_items = explode(', ', $items[0]); @endphp


                                                    @foreach($exp_items as $item)
                                                        <tr>
                                                            <td style="padding-left:2rem">{{ $item }}</td>
                                                                @foreach($years as $year)
                                                                    @php $total = 0; @endphp
                                                                    @php $qtyCost = $chunk[$year][$subCategory][$itemCategory][0]; @endphp
                                                                    @php $qtyCost = $qtyCost[$itemCount] ?? 0; @endphp
                                                                    @php $total += $qtyCost->dst_cost ?? 0; @endphp
                                                                    @php $yearsTotal[$itemCategory][$year][] = $total; @endphp

                                                                    <td style="text-align: center;">{{ $qtyCost->dst_qty ?? '' }} </td>
                                                                    <td style="text-align: right;">{{ ($total > 0) ? number_format($qtyCost->dst_cost, 2, '.', ',') : '' }}  </td>

                                                                @endforeach
                                                        </tr>
                                                        
                                                        @php $itemCount++ @endphp

                                                    @endforeach

                                                    <tr style="background-color:#d5d5d5;font-weight:bold">
                                                        <td style="text-transform: uppercase;">TOTAL {{ $itemCategory }}</td>

                                                        @foreach($years as $year)

                                                            @php $categoryTotal = 0; @endphp
                                                            @php $subTotal = array_sum($yearsTotal[$itemCategory][$year]) ?? 0; @endphp
                                                            @php $categoryTotal += $subTotal; @endphp
                                                            @php $yearsSubTotal[$subCategory][$year][] = $categoryTotal; @endphp
                                                
                                                            <td></td>
                                                            <td style="text-align: right;">{{ ($subTotal > 0) ? number_format($subTotal, 2, '.', ',') : '-'  }}</td>
                                                        
                                                        @endforeach
                                                    </tr>
                                                @endif

                                            @endforeach

                                            <tr style="background-color: #a1a1a1; font-weight:bold">
                                                <td style="text-transform: uppercase;">TOTAL {{ $subCategory }}</td>

                                                @foreach($years as $year)

                                                    @php $grandTotal = 0; @endphp
                                                    @php $categoryTotal = array_sum($yearsSubTotal[$subCategory][$year]) ?? 0; @endphp
                                                    @php $grandTotal += $categoryTotal; @endphp
                                                    @php $yearsGrandTotal[$year][] = $grandTotal; @endphp

                                                    <td></td>
                                                    <td style="text-align: right;">{{ ($categoryTotal > 0) ? number_format($categoryTotal, 2, '.', ',') : '-'  }}</td>
                                                
                                                @endforeach
                                            </tr>

                                        @endforeach
                                    @endif
                                @endforeach

                                <tr style="background-color: #e9a600; font-weight:bold">
                                    <td style="text-transform: uppercase;">TOTAL CONTINUING COSTS</td>

                                    @foreach($years as $year)
                                        @php $grandTotal = array_sum($yearsGrandTotal[$year]) ?? 0; @endphp

                                        <td></td>
                                        <td style="text-align: right;">{{ ($grandTotal > 0) ? number_format($grandTotal, 2, '.', ',') : '-'  }}</td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    @endforeach
                @endif

                <!-- INTERNAL -->
                @if($part5c ['totalCostInternal'] > 0)
                    
                    <div style="page-break-before: always;"></div>
                    @php $part5cData = $part5c['internal']; @endphp

                    @foreach($part5cData as $projectName => $data)
                        @php
                            $part5cData = $data;
                            // Get the first item (key-value pair)
                            $firstItemKey = array_key_first($part5cData); 
                            $firstItem = $part5cData[$firstItemKey] ?? null; 

                            // Initialize chunks array
                            $chunkedData = [];

                            // Loop through part5cData while maintaining the first item
                            while (!empty($part5cData)) {
                                // Create a new chunk with the first item
                                $chunk = [$firstItemKey => $firstItem]; 

                                // Add up to 4 more items to the chunk
                                $chunk += array_slice($part5cData, 0, 4, true); 

                                // Add the chunk to the array
                                $chunkedData[] = $chunk;

                                // Remove the processed items from the part5cData array
                                $part5cData = array_slice($part5cData, 4, null, true); 
                            }
                        @endphp

                        @foreach($chunkedData as $chunk)

                            @if ($loop->iteration > 1)
                                <!-- Add a page break before rendering the next chunk -->
                                <div style="page-break-before: always;"></div>
                            @endif


                            <table class="table-cost">
                                        <thead>
                                            <tr >
                                                @php $years = []; @endphp
                                                @foreach($chunk as $category => $categories)
                                                
                                                    @if($category == 'ITEM (Allotment Class/Object of Expenditures)')
                                                        <th rowspan="2" style="text-align:center;width:30%">
                                                            {{ $category }}
                                                        </th>
                                                    @else
                                                        <th colspan="2" style="text-align:center">
                                                            {{ $category }}
                                                        </th>
                                                        @php $years[] = $category; @endphp
                                                    @endif
                                                @endforeach
                                            </tr>
                                            <tr>

                                                @foreach($chunk as $category => $categories)
                                                    @if($category != 'ITEM (Allotment Class/Object of Expenditures)')
                                                        <th style="text-align:center">Physical Targets</th>
                                                        <th style="text-align:center">Cost</th>
                                                    @endif
                                                @endforeach
                                            </tr>
                                </thead>
                                <tbody>
                                    @php $colspan = (count($chunk) * 2) - 1; @endphp
                                    @php $yearsGrandTotal = []; @endphp

                                        <tr style="background-color: #e9a600"><td colspan="{{ $colspan }}">INTERNAL ICT PROJECTS</td></tr>
                                        <tr style="background-color: #e9a600">
                                            <td colspan="{{ $colspan }}">{{ $projectName }}</td>
                                        </tr>
                                        @foreach($chunk as $category => $categories)
                                            @foreach($categories as $subCategory => $projects)

                                                @if($category === 'ITEM (Allotment Class/Object of Expenditures)')
                                                    @php $bgColor = ($subCategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                    @php $i = 1; @endphp
                                                    @php $grandTotal = 0; @endphp
                                                    @php $yearsSubTotal = []; @endphp

                                                    <tr style="background-color:<?= $bgColor ?>">
                                                        <td colspan="{{ $colspan }}">
                                                            {{ $subCategory }}
                                                        </td>
                                                    </tr>

                                                    @foreach($projects as $itemCategory => $items)

                                                        @php $itemCount = 0; @endphp
                                                        @php $yearsTotal = []; @endphp
                                                        @php $totals = []; @endphp
                                    
                                                        @if($items[0] != '')
                                                            <tr style="background-color:<?= $bgColor ?>"><td colspan="{{ $colspan }}" >{{ $i++ }}. {{$itemCategory}}</td><tr>
                                                        
                                                            @php $exp_items = explode(', ', $items[0]); @endphp

                                                            @foreach($exp_items as $item)
                                                                <tr>
                                                                    <td style="padding-left:2rem">{{ $item }}</td>

                                                                    @foreach($years as $year)
                                                                    
                                                                        @php $newChunk = $chunk[$year]; @endphp
                                                                        @php $total = 0; @endphp
                                                                        @php $qtyCost = $newChunk[$subCategory][$itemCategory][0]; @endphp
                                                                        @php $qtyCost = $qtyCost[$itemCount] ?? 0; @endphp
                                                                        @php $total += $qtyCost->dst_cost ?? 0; @endphp
                                                                        @php $yearsTotal[$itemCategory][$year][] = $total; @endphp

                                                                        <td style="text-align: center;">{{ $qtyCost->dst_qty ?? '' }} </td>
                                                                        <td style="text-align: right;">{{ ($total > 0) ? number_format($qtyCost->dst_cost, 2, '.', ',') : '' }}  </td>

                                                                    @endforeach
                                                                
                                                                </tr>
                                                                
                                                                @php $itemCount++ @endphp
                                                            @endforeach

                                                            <tr style="background-color:#d5d5d5;font-weight:bold">
                                                                <td style="text-transform: uppercase;">TOTAL {{ $itemCategory }}</td>

                                                                @foreach($years as $year)

                                                                    @php $categoryTotal = 0; @endphp
                                                                    @php $subTotal = array_sum($yearsTotal[$itemCategory][$year]) ?? 0; @endphp
                                                                    @php $categoryTotal += $subTotal; @endphp
                                                                    @php $yearsSubTotal[$subCategory][$year][] = $categoryTotal; @endphp
                                                        
                                                                    <td></td>
                                                                    <td style="text-align: right;">{{ ($subTotal > 0) ? number_format($subTotal, 2, '.', ',') : '-'  }}</td>
                                                                
                                                                @endforeach
                                                            </tr>
                                                            
                                                        @endif
                                                    @endforeach

                                                <tr style="background-color: #a1a1a1; font-weight:bold">
                                                    <td style="text-transform: uppercase;">TOTAL {{ $subCategory }}</td>

                                                    @foreach($years as $year)

                                                        @php $grandTotal = 0; @endphp
                                                        @php $categoryTotal = array_sum($yearsSubTotal[$subCategory][$year]) ?? 0; @endphp
                                                        @php $grandTotal += $categoryTotal; @endphp
                                                        @php $yearsGrandTotal[$year][] = $grandTotal; @endphp

                                                        <td></td>
                                                        <td style="text-align: right;">{{ ($categoryTotal > 0) ? number_format($categoryTotal, 2, '.', ',') : '-'  }}</td>
                                                    
                                                    @endforeach
                                                </tr>

                                                @endif
                                            @endforeach
                                        @endforeach

                                        <tr style="background-color: #e9a600; font-weight:bold">
                                            <td style="text-transform: uppercase;">TOTAL</td>

                                            @foreach($years as $year)
                                                @php $grandTotal = array_sum($yearsGrandTotal[$year]) ?? 0; @endphp

                                                <td></td>
                                                <td style="text-align: right;">{{ ($grandTotal > 0) ? number_format($grandTotal, 2, '.', ',') : '-'  }}</td>
                                            @endforeach
                                        </tr>
                                </tbody>
                            </table>
                        @endforeach
                    @endforeach
                @endif

                <!-- GIA -->
                @if($part5c ['totalCostGia'] > 0)
                
                    <div style="page-break-before: always;"></div>
                    @php $part5cData = $part5c['gia']; @endphp

                    @foreach($part5cData as $projectName => $data)
                        @php
                            $part5cData = $data;
                            // Get the first item (key-value pair)
                            $firstItemKey = array_key_first($part5cData); 
                            $firstItem = $part5cData[$firstItemKey] ?? null; 

                            // Initialize chunks array
                            $chunkedData = [];

                            // Loop through part5cData while maintaining the first item
                            while (!empty($part5cData)) {
                                // Create a new chunk with the first item
                                $chunk = [$firstItemKey => $firstItem]; 

                                // Add up to 4 more items to the chunk
                                $chunk += array_slice($part5cData, 0, 4, true); 

                                // Add the chunk to the array
                                $chunkedData[] = $chunk;

                                // Remove the processed items from the part5cData array
                                $part5cData = array_slice($part5cData, 4, null, true); 
                            }
                        @endphp

                        @foreach($chunkedData as $chunk)

                            @if ($loop->iteration > 1)
                                <!-- Add a page break before rendering the next chunk -->
                                <div style="page-break-before: always;"></div>
                            @endif


                            <table class="table-cost">
                                        <thead>
                                            <tr >
                                                @php $years = []; @endphp
                                                @foreach($chunk as $category => $categories)
                                                
                                                    @if($category == 'ITEM (Allotment Class/Object of Expenditures)')
                                                        <th rowspan="2" style="text-align:center;width:30%">
                                                            {{ $category }}
                                                        </th>
                                                    @else
                                                        <th colspan="2" style="text-align:center">
                                                            {{ $category }}
                                                        </th>
                                                        @php $years[] = $category; @endphp
                                                    @endif
                                                @endforeach
                                            </tr>
                                            <tr>

                                                @foreach($chunk as $category => $categories)
                                                    @if($category != 'ITEM (Allotment Class/Object of Expenditures)')
                                                        <th style="text-align:center">Physical Targets</th>
                                                        <th style="text-align:center">Cost</th>
                                                    @endif
                                                @endforeach
                                            </tr>
                                </thead>
                                <tbody>
                                    @php $colspan = (count($chunk) * 2) - 1; @endphp
                                    @php $yearsGrandTotal = []; @endphp

                                        <tr style="background-color: #e9a600"><td colspan="{{ $colspan }}">GRANTS-IN-AID (GIA) PROJECTS</td></tr>
                                        <tr style="background-color: #e9a600">
                                            <td colspan="{{ $colspan }}">{{ $projectName }}</td>
                                        </tr>
                                        @foreach($chunk as $category => $categories)
                                            @foreach($categories as $subCategory => $projects)

                                                @if($category === 'ITEM (Allotment Class/Object of Expenditures)')
                                                    @php $bgColor = ($subCategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                    @php $i = 1; @endphp
                                                    @php $grandTotal = 0; @endphp
                                                    @php $yearsSubTotal = []; @endphp

                                                    <tr style="background-color:<?= $bgColor ?>">
                                                        <td colspan="{{ $colspan }}">
                                                            {{ $subCategory }}
                                                        </td>
                                                    </tr>

                                                    @foreach($projects as $itemCategory => $items)

                                                        @php $itemCount = 0; @endphp
                                                        @php $yearsTotal = []; @endphp
                                                        @php $totals = []; @endphp
                                    
                                                        @if($items[0] != '')
                                                            <tr style="background-color:<?= $bgColor ?>"><td colspan="{{ $colspan }}" >{{ $i++ }}. {{$itemCategory}}</td><tr>
                                                        
                                                            @php $exp_items = explode(', ', $items[0]); @endphp

                                                            @foreach($exp_items as $item)
                                                                <tr>
                                                                    <td style="padding-left:2rem">{{ $item }}</td>

                                                                    @foreach($years as $year)
                                                                    
                                                                        @php $newChunk = $chunk[$year]; @endphp
                                                                        @php $total = 0; @endphp
                                                                        @php $qtyCost = $newChunk[$subCategory][$itemCategory][0]; @endphp
                                                                        @php $qtyCost = $qtyCost[$itemCount] ?? 0; @endphp
                                                                        @php $total += $qtyCost->dst_cost ?? 0; @endphp
                                                                        @php $yearsTotal[$itemCategory][$year][] = $total; @endphp

                                                                        <td style="text-align: center;">{{ $qtyCost->dst_qty ?? '' }} </td>
                                                                        <td style="text-align: right;">{{ ($total > 0) ? number_format($qtyCost->dst_cost, 2, '.', ',') : '' }}  </td>

                                                                    @endforeach
                                                                
                                                                </tr>
                                                                
                                                                @php $itemCount++ @endphp
                                                            @endforeach

                                                            <tr style="background-color:#d5d5d5;font-weight:bold">
                                                                <td style="text-transform: uppercase;">TOTAL {{ $itemCategory }}</td>

                                                                @foreach($years as $year)

                                                                    @php $categoryTotal = 0; @endphp
                                                                    @php $subTotal = array_sum($yearsTotal[$itemCategory][$year]) ?? 0; @endphp
                                                                    @php $categoryTotal += $subTotal; @endphp
                                                                    @php $yearsSubTotal[$subCategory][$year][] = $categoryTotal; @endphp
                                                        
                                                                    <td></td>
                                                                    <td style="text-align: right;">{{ ($subTotal > 0) ? number_format($subTotal, 2, '.', ',') : '-'  }}</td>
                                                                
                                                                @endforeach
                                                            </tr>
                                                            
                                                        @endif
                                                    @endforeach

                                                <tr style="background-color: #a1a1a1; font-weight:bold">
                                                    <td style="text-transform: uppercase;">TOTAL {{ $subCategory }}</td>

                                                    @foreach($years as $year)

                                                        @php $grandTotal = 0; @endphp
                                                        @php $categoryTotal = array_sum($yearsSubTotal[$subCategory][$year]) ?? 0; @endphp
                                                        @php $grandTotal += $categoryTotal; @endphp
                                                        @php $yearsGrandTotal[$year][] = $grandTotal; @endphp

                                                        <td></td>
                                                        <td style="text-align: right;">{{ ($categoryTotal > 0) ? number_format($categoryTotal, 2, '.', ',') : '-'  }}</td>
                                                    
                                                    @endforeach
                                                </tr>

                                                @endif
                                            @endforeach
                                        @endforeach

                                        <tr style="background-color: #e9a600; font-weight:bold">
                                            <td style="text-transform: uppercase;">TOTAL</td>

                                            @foreach($years as $year)
                                                @php $grandTotal = array_sum($yearsGrandTotal[$year]) ?? 0; @endphp

                                                <td></td>
                                                <td style="text-align: right;">{{ ($grandTotal > 0) ? number_format($grandTotal, 2, '.', ',') : '-'  }}</td>
                                            @endforeach
                                        </tr>
                                </tbody>
                            </table>
                        @endforeach
                    @endforeach
                @endif

                <!-- CROSS -->
                @if($part5c ['totalCostCross'] > 0)

                    <div style="page-break-before: always;"></div>
                    @php $part5cData = $part5c['cross']; @endphp

                    @foreach($part5cData as $projectName => $data)
                        @php
                            $part5cData = $data;
                            // Get the first item (key-value pair)
                            $firstItemKey = array_key_first($part5cData); 
                            $firstItem = $part5cData[$firstItemKey] ?? null; 

                            // Initialize chunks array
                            $chunkedData = [];

                            // Loop through part5cData while maintaining the first item
                            while (!empty($part5cData)) {
                                // Create a new chunk with the first item
                                $chunk = [$firstItemKey => $firstItem]; 

                                // Add up to 4 more items to the chunk
                                $chunk += array_slice($part5cData, 0, 4, true); 

                                // Add the chunk to the array
                                $chunkedData[] = $chunk;

                                // Remove the processed items from the part5cData array
                                $part5cData = array_slice($part5cData, 4, null, true); 
                            }
                        @endphp

                        @foreach($chunkedData as $chunk)

                            @if ($loop->iteration > 1)
                                <!-- Add a page break before rendering the next chunk -->
                                <div style="page-break-before: always;"></div>
                            @endif


                            <table class="table-cost">
                                        <thead>
                                            <tr >
                                                @php $years = []; @endphp
                                                @foreach($chunk as $category => $categories)
                                                
                                                    @if($category == 'ITEM (Allotment Class/Object of Expenditures)')
                                                        <th rowspan="2" style="text-align:center;width:30%">
                                                            {{ $category }}
                                                        </th>
                                                    @else
                                                        <th colspan="2" style="text-align:center">
                                                            {{ $category }}
                                                        </th>
                                                        @php $years[] = $category; @endphp
                                                    @endif
                                                @endforeach
                                            </tr>
                                            <tr>

                                                @foreach($chunk as $category => $categories)
                                                    @if($category != 'ITEM (Allotment Class/Object of Expenditures)')
                                                        <th style="text-align:center">Physical Targets</th>
                                                        <th style="text-align:center">Cost</th>
                                                    @endif
                                                @endforeach
                                            </tr>
                                </thead>
                                <tbody>
                                    @php $colspan = (count($chunk) * 2) - 1; @endphp
                                    @php $yearsGrandTotal = []; @endphp

                                        <tr style="background-color: #e9a600"><td colspan="{{ $colspan }}">CROSS-AGENCY ICT PROJECTS</td></tr>
                                        <tr style="background-color: #e9a600">
                                            <td colspan="{{ $colspan }}">{{ $projectName }}</td>
                                        </tr>
                                        @foreach($chunk as $category => $categories)
                                            @foreach($categories as $subCategory => $projects)

                                                @if($category === 'ITEM (Allotment Class/Object of Expenditures)')
                                                    @php $bgColor = ($subCategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                    @php $i = 1; @endphp
                                                    @php $grandTotal = 0; @endphp
                                                    @php $yearsSubTotal = []; @endphp

                                                    <tr style="background-color:<?= $bgColor ?>">
                                                        <td colspan="{{ $colspan }}">
                                                            {{ $subCategory }}
                                                        </td>
                                                    </tr>

                                                    @foreach($projects as $itemCategory => $items)

                                                        @php $itemCount = 0; @endphp
                                                        @php $yearsTotal = []; @endphp
                                                        @php $totals = []; @endphp
                                    
                                                        @if($items[0] != '')
                                                            <tr style="background-color:<?= $bgColor ?>"><td colspan="{{ $colspan }}" >{{ $i++ }}. {{$itemCategory}}</td><tr>
                                                        
                                                            @php $exp_items = explode(', ', $items[0]); @endphp

                                                            @foreach($exp_items as $item)
                                                                <tr>
                                                                    <td style="padding-left:2rem">{{ $item }}</td>

                                                                    @foreach($years as $year)
                                                                    
                                                                        @php $newChunk = $chunk[$year]; @endphp
                                                                        @php $total = 0; @endphp
                                                                        @php $qtyCost = $newChunk[$subCategory][$itemCategory][0]; @endphp
                                                                        @php $qtyCost = $qtyCost[$itemCount] ?? 0; @endphp
                                                                        @php $total += $qtyCost->dst_cost ?? 0; @endphp
                                                                        @php $yearsTotal[$itemCategory][$year][] = $total; @endphp

                                                                        <td style="text-align: center;">{{ $qtyCost->dst_qty ?? '' }} </td>
                                                                        <td style="text-align: right;">{{ ($total > 0) ? number_format($qtyCost->dst_cost, 2, '.', ',') : '' }}  </td>

                                                                    @endforeach
                                                                
                                                                </tr>
                                                                
                                                                @php $itemCount++ @endphp
                                                            @endforeach

                                                            <tr style="background-color:#d5d5d5;font-weight:bold">
                                                                <td style="text-transform: uppercase;">TOTAL {{ $itemCategory }}</td>

                                                                @foreach($years as $year)

                                                                    @php $categoryTotal = 0; @endphp
                                                                    @php $subTotal = array_sum($yearsTotal[$itemCategory][$year]) ?? 0; @endphp
                                                                    @php $categoryTotal += $subTotal; @endphp
                                                                    @php $yearsSubTotal[$subCategory][$year][] = $categoryTotal; @endphp
                                                        
                                                                    <td></td>
                                                                    <td style="text-align: right;">{{ ($subTotal > 0) ? number_format($subTotal, 2, '.', ',') : '-'  }}</td>
                                                                
                                                                @endforeach
                                                            </tr>
                                                            
                                                        @endif
                                                    @endforeach

                                                <tr style="background-color: #a1a1a1; font-weight:bold">
                                                    <td style="text-transform: uppercase;">TOTAL {{ $subCategory }}</td>

                                                    @foreach($years as $year)

                                                        @php $grandTotal = 0; @endphp
                                                        @php $categoryTotal = array_sum($yearsSubTotal[$subCategory][$year]) ?? 0; @endphp
                                                        @php $grandTotal += $categoryTotal; @endphp
                                                        @php $yearsGrandTotal[$year][] = $grandTotal; @endphp

                                                        <td></td>
                                                        <td style="text-align: right;">{{ ($categoryTotal > 0) ? number_format($categoryTotal, 2, '.', ',') : '-'  }}</td>
                                                    
                                                    @endforeach
                                                </tr>

                                                @endif
                                            @endforeach
                                        @endforeach

                                        <tr style="background-color: #e9a600; font-weight:bold">
                                            <td style="text-transform: uppercase;">TOTAL</td>

                                            @foreach($years as $year)
                                                @php $grandTotal = array_sum($yearsGrandTotal[$year]) ?? 0; @endphp

                                                <td></td>
                                                <td style="text-align: right;">{{ ($grandTotal > 0) ? number_format($grandTotal, 2, '.', ',') : '-'  }}</td>
                                            @endforeach
                                        </tr>
                                </tbody>
                            </table>
                        @endforeach
                    @endforeach
                    
                @endif

                <!-- GAA -->
                    
                @if($part5c ['totalCostGaa'] > 0)

                    <div style="page-break-before: always;"></div>
                    @php $part5cData = $part5c['gaa']; @endphp

                    @foreach($part5cData as $projectName => $data)
                        @php
                            $part5cData = $data;
                            // Get the first item (key-value pair)
                            $firstItemKey = array_key_first($part5cData); 
                            $firstItem = $part5cData[$firstItemKey] ?? null; 

                            // Initialize chunks array
                            $chunkedData = [];

                            // Loop through part5cData while maintaining the first item
                            while (!empty($part5cData)) {
                                // Create a new chunk with the first item
                                $chunk = [$firstItemKey => $firstItem]; 

                                // Add up to 4 more items to the chunk
                                $chunk += array_slice($part5cData, 0, 4, true); 

                                // Add the chunk to the array
                                $chunkedData[] = $chunk;

                                // Remove the processed items from the part5cData array
                                $part5cData = array_slice($part5cData, 4, null, true); 
                            }
                        @endphp

                        @foreach($chunkedData as $chunk)

                            @if ($loop->iteration > 1)
                                <!-- Add a page break before rendering the next chunk -->
                                <div style="page-break-before: always;"></div>
                            @endif


                            <table class="table-cost">
                                        <thead>
                                            <tr >
                                                @php $years = []; @endphp
                                                @foreach($chunk as $category => $categories)
                                                
                                                    @if($category == 'ITEM (Allotment Class/Object of Expenditures)')
                                                        <th rowspan="2" style="text-align:center;width:30%">
                                                            {{ $category }}
                                                        </th>
                                                    @else
                                                        <th colspan="2" style="text-align:center">
                                                            {{ $category }}
                                                        </th>
                                                        @php $years[] = $category; @endphp
                                                    @endif
                                                @endforeach
                                            </tr>
                                            <tr>

                                                @foreach($chunk as $category => $categories)
                                                    @if($category != 'ITEM (Allotment Class/Object of Expenditures)')
                                                        <th style="text-align:center">Physical Targets</th>
                                                        <th style="text-align:center">Cost</th>
                                                    @endif
                                                @endforeach
                                            </tr>
                                </thead>
                                <tbody>
                                    @php $colspan = (count($chunk) * 2) - 1; @endphp
                                    @php $yearsGrandTotal = []; @endphp

                                        <tr style="background-color: #e9a600"><td colspan="{{ $colspan }}">GENERAL APPROPRIATIONS ACT (GAA) PROJECTS</td></tr>
                                        <tr style="background-color: #e9a600">
                                            <td colspan="{{ $colspan }}">{{ $projectName }}</td>
                                        </tr>
                                        @foreach($chunk as $category => $categories)
                                            @foreach($categories as $subCategory => $projects)

                                                @if($category === 'ITEM (Allotment Class/Object of Expenditures)')
                                                    @php $bgColor = ($subCategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                    @php $i = 1; @endphp
                                                    @php $grandTotal = 0; @endphp
                                                    @php $yearsSubTotal = []; @endphp

                                                    <tr style="background-color:<?= $bgColor ?>">
                                                        <td colspan="{{ $colspan }}">
                                                            {{ $subCategory }}
                                                        </td>
                                                    </tr>

                                                    @foreach($projects as $itemCategory => $items)

                                                        @php $itemCount = 0; @endphp
                                                        @php $yearsTotal = []; @endphp
                                                        @php $totals = []; @endphp
                                    
                                                        @if($items[0] != '')
                                                            <tr style="background-color:<?= $bgColor ?>"><td colspan="{{ $colspan }}" >{{ $i++ }}. {{$itemCategory}}</td><tr>
                                                        
                                                            @php $exp_items = explode(', ', $items[0]); @endphp

                                                            @foreach($exp_items as $item)
                                                                <tr>
                                                                    <td style="padding-left:2rem">{{ $item }}</td>

                                                                    @foreach($years as $year)
                                                                    
                                                                        @php $newChunk = $chunk[$year]; @endphp
                                                                        @php $total = 0; @endphp
                                                                        @php $qtyCost = $newChunk[$subCategory][$itemCategory][0]; @endphp
                                                                        @php $qtyCost = $qtyCost[$itemCount] ?? 0; @endphp
                                                                        @php $total += $qtyCost->dst_cost ?? 0; @endphp
                                                                        @php $yearsTotal[$itemCategory][$year][] = $total; @endphp

                                                                        <td style="text-align: center;">{{ $qtyCost->dst_qty ?? '' }} </td>
                                                                        <td style="text-align: right;">{{ ($total > 0) ? number_format($qtyCost->dst_cost, 2, '.', ',') : '' }}  </td>

                                                                    @endforeach
                                                                
                                                                </tr>
                                                                
                                                                @php $itemCount++ @endphp
                                                            @endforeach

                                                            <tr style="background-color:#d5d5d5;font-weight:bold">
                                                                <td style="text-transform: uppercase;">TOTAL {{ $itemCategory }}</td>

                                                                @foreach($years as $year)

                                                                    @php $categoryTotal = 0; @endphp
                                                                    @php $subTotal = array_sum($yearsTotal[$itemCategory][$year]) ?? 0; @endphp
                                                                    @php $categoryTotal += $subTotal; @endphp
                                                                    @php $yearsSubTotal[$subCategory][$year][] = $categoryTotal; @endphp
                                                        
                                                                    <td></td>
                                                                    <td style="text-align: right;">{{ ($subTotal > 0) ? number_format($subTotal, 2, '.', ',') : '-'  }}</td>
                                                                
                                                                @endforeach
                                                            </tr>
                                                            
                                                        @endif
                                                    @endforeach

                                                <tr style="background-color: #a1a1a1; font-weight:bold">
                                                    <td style="text-transform: uppercase;">TOTAL {{ $subCategory }}</td>

                                                    @foreach($years as $year)

                                                        @php $grandTotal = 0; @endphp
                                                        @php $categoryTotal = array_sum($yearsSubTotal[$subCategory][$year]) ?? 0; @endphp
                                                        @php $grandTotal += $categoryTotal; @endphp
                                                        @php $yearsGrandTotal[$year][] = $grandTotal; @endphp

                                                        <td></td>
                                                        <td style="text-align: right;">{{ ($categoryTotal > 0) ? number_format($categoryTotal, 2, '.', ',') : '-'  }}</td>
                                                    
                                                    @endforeach
                                                </tr>

                                                @endif
                                            @endforeach
                                        @endforeach

                                        <tr style="background-color: #e9a600; font-weight:bold">
                                            <td style="text-transform: uppercase;">TOTAL</td>

                                            @foreach($years as $year)
                                                @php $grandTotal = array_sum($yearsGrandTotal[$year]) ?? 0; @endphp

                                                <td></td>
                                                <td style="text-align: right;">{{ ($grandTotal > 0) ? number_format($grandTotal, 2, '.', ',') : '-'  }}</td>
                                            @endforeach
                                        </tr>
                                </tbody>
                            </table>
                        @endforeach
                    @endforeach
                @endif

            @endif

        </div>
    </div>