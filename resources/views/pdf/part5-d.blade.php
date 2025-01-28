<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>

        
        /* Table styling */
        table.table-cost {
            width: 99.9%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-left: 1px;
            table-layout: fixed; 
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
</head>
    {{-- Page Number --}}
    @php
        $pageCount = $pageCount ?? 1; // Initialize if not set
        $pages = $pages ?? 1; // Initialize pages if not set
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
    
<body>
    {{-- Body --}}
    <div class="container">
        {{-- Subtitle --}}
        <div class="subtitle-container">
            <h4>PART V. DEVELOPMENT AND INVESTMENT PROGRAM</h4>
        </div>
        {{-- Content --}}

        <div class="message-body"> 

            {{-- MITHI --}}

            @if($part5d['totalCost']  == 0)
            
                <ol class="D">
                    <li>
                        <b>COST BREAKDOWN</b>
                    </li>
                </ol> 
                
                <div class="no-data-found">
                    No data found.
                </div>
            @endif
        
            @if(count($part5d['mithi']) > 0)
                @foreach($part5d['mithi'] as $year => $categories)

                    @php if(isset($part5d['mithi'][$year]['Office Productivity'])) $officeProductivity = $part5d['mithi'][$year]['Office Productivity']; @endphp
                    @php if(isset($part5d['mithi'][$year]['Continuing Cost'])) $continuingCost = $part5d['mithi'][$year]['Continuing Cost']; @endphp

                    @php $isEmptyOP = true; @endphp
                    @php $isEmptyCC = true; @endphp
                    
                    @foreach($officeProductivity as $row)
                    
                        @foreach($row as $c)

                            @php 
                                if($c[0] != ''){
                                    $isEmptyOP = false;
                                    break 2;
                                }
                            @endphp
                            
                        @endforeach

                    @endforeach

                    @foreach($continuingCost as $row)
                    
                        @foreach($row as $c)

                            @php $isEmptyCC = true; @endphp
                            @php 
                                if($c[0] != ''){
                                    $isEmptyCC = false;
                                    break 2;
                                }
                            @endphp
                            
                        @endforeach

                    @endforeach

                    @if($isEmptyOP == 1 && $isEmptyCC == 1)
                        
                    @else
                        
                                
                        <p style="margin-left: 10px; margin-top: 20px;"><b>D.   YEAR {{$year}} MITHI COST BREAKDOWN</b></p>
                        @php $chunks = array_chunk($categories, 3, true); @endphp
                        @foreach($chunks as $chunk)
                            <table class="table-cost">
                                <thead>
                                    <tr>
                                    @foreach ($chunk as $categoryName => $subcategories)
                                        <th>
                                            <b>{{ $categoryName }}</b>
                                        </th>
                                    @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($chunk as $categoryName => $subcategories)
                                        <!-- Display detailed cost items only -->
                                        @if($categoryName === 'Detailed Cost Items')

                                        <!-- Grand Total -->
                                        @php $grandTotalCO = 0; @endphp
                                        @php $grandTotalCC = 0; @endphp

                                            @foreach ($subcategories as $subcategory => $itemCategories)
                                                    <tr>
                                                        @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                        <td colspan="3" style="font-weight:bold; text-transform: uppercase;background-color:<?= $bgColor?>">{{ $subcategory }}</td>
                                                    </tr>
                                                    @php $i = 1; @endphp
                                                    <!-- Total Office productiviy and Continuing cost -->
                                                    @php $totalCost_OP = 0; @endphp
                                                    @php $totalCost_CC = 0; @endphp

                                                    @foreach ($itemCategories as $itemCategory => $items)
                                                    
                                                        <!-- compute cost only -->
                                                        <!-- Get items separated in comma -->
                                                        @php $exp_items = explode(', ', $items[0]); @endphp
                                                        <!-- Get items costs separated in comma -->
                                                        @php $opCost = explode(', ', $officeProductivity[$subcategory][$itemCategory][0]); @endphp
                                                        @php $contCost = explode(', ', $continuingCost[$subcategory][$itemCategory][0]); @endphp
                                                        @php $itemCount = 0; @endphp
                                                        @php $totalOP = 0; @endphp
                                                        @php $totalCC = 0; @endphp

                                                        @if($items[0] != '')
                                                            @foreach($exp_items as $item)
                                                                @if($officeProductivity[$subcategory][$itemCategory][0])
                                                                    @php $totalOP += $opCost[$itemCount] ?? 0; @endphp
                                                                    @php $amount = number_format($opCost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                @else
                                                                @endif
                                                                
                                                                @if($continuingCost[$subcategory][$itemCategory][0])
                                                                @php $totalCC += $contCost[$itemCount] ?? 0; @endphp
                                                                @php $amount = number_format($contCost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                @else
                                                                @endif
                                                            @php $itemCount++; @endphp
                                                            @endforeach
                                                        @else
                                                        @endif

                                                        <!-- display data -->
                                                        @if($totalOP == 0 && $totalCC == 0)
                                                            <!-- no display if no data -->
                                                        @else
                                                            <!-- dispaly available data -->

                                                            @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                            <tr>
                                                                <td colspan="3" style="background-color:<?= $bgColor ?>">{{ $i++ }}. {{ $itemCategory }}</td>
                                                            </tr>
                                                            
                                                            <!-- Get items separated in comma -->
                                                            @php $exp_items = explode(', ', $items[0]); @endphp
                                                            <!-- Get items costs separated in comma -->
                                                            @php $opCost = explode(', ', $officeProductivity[$subcategory][$itemCategory][0]); @endphp
                                                            @php $contCost = explode(', ', $continuingCost[$subcategory][$itemCategory][0]); @endphp
                                                            @php $itemCount = 0; @endphp
                                                            @php $totalOP = 0; @endphp
                                                            @php $totalCC = 0; @endphp

                                                            @if($items[0] != '')
                                                                @foreach($exp_items as $item)

                                                                <tr>
                                                                    <td style="padding-left:2rem">{{ $item }}</td>

                                                                    @if($officeProductivity[$subcategory][$itemCategory][0])
                                                                        @php $totalOP += $opCost[$itemCount] ?? 0; @endphp
                                                                        @php $amount = number_format($opCost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                        <td style="text-align: right;">{{ $amount > 0 ? $amount : '' }}</td>
                                                                    @else
                                                                        <td></td>
                                                                    @endif
                                                                    
                                                                    @if($continuingCost[$subcategory][$itemCategory][0])
                                                                    @php $totalCC += $contCost[$itemCount] ?? 0; @endphp
                                                                    @php $amount = number_format($contCost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                    <td style="text-align: right;">{{ $amount > 0 ? $amount : '' }}</td>
                                                                    @else
                                                                        <td></td>
                                                                    @endif
                                                                </tr>
                                                                @php $itemCount++; @endphp
                                                                @endforeach
                                                            @else
                                                            @endif
                                                        
                                                            <tr style="background-color:#d5d5d5;font-weight:bold">
                                                                <td style="text-transform: uppercase">Total {{ $itemCategory }}</td>
                                                                <td style="text-align: right;">{{ ($totalOP > 0) ? number_format($totalOP, 2, '.', ',') : '-'}}</td>
                                                                <td style="text-align: right;">{{ ($totalCC > 0) ? number_format($totalCC, 2, '.', ',') : '-'}}</td>
                                                            </tr>

                                                        @endif

                                                        @php $totalCost_OP += $totalOP; @endphp
                                                        @php $totalCost_CC += $totalCC; @endphp

                                                    @endforeach
                                                    

                                                    @php $grandTotalCO += $totalCost_OP; @endphp
                                                    @php $grandTotalCC += $totalCost_CC; @endphp

                                                    <tr style="background-color:#a1a1a1;font-weight:bold">
                                                        <td style="text-transform: uppercase;"><b>Total {{ $subcategory }}</b></td>
                                                        <td style="text-align: right;">{{ ($totalCost_OP > 0) ? number_format($totalCost_OP, 2, '.', ',') : '-' }}</td>
                                                        <td style="text-align: right;">{{ ($totalCost_CC > 0) ? number_format($totalCost_CC, 2, '.', ',') : '-' }}</td>
                                                    </tr>
                                            @endforeach
                                        @else
                                        @endif
                                    @endforeach
                                    <tr style="background-color: #e9a600;font-weight: bold">
                                        <td>TOTAL</td>
                                        <td style="text-align: right;">{{ ($grandTotalCO > 0) ? number_format($grandTotalCO, 2, '.', ',') : '-' }}</td>
                                        <td style="text-align: right;">{{ ($grandTotalCC > 0) ? number_format($grandTotalCC, 2, '.', ',') : '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        @endforeach
                    @endif

                @endforeach 
            @endif
            

            {{-- INTERNAL --}}
            @if(count($part5d['internal']) > 1)
                @if(count($part5d['internal'][$year]) > 2)
                    @foreach($part5d['internal'] as $year => $categories)

                        @php $isEmpty = true; @endphp

                        @php $projectData = $part5d['internal'][$year]; @endphp

                        @foreach($projectData as $key => $data1)
                            @if($key !== 'Detailed Cost Items')
                                @foreach($data1 as $data2)
                                    @foreach($data2 as $data3)
                                        @php 
                                            if($data3[0] != ''){
                                                $isEmpty = false;
                                                break 3;
                                            }
                                        @endphp
                                    @endforeach
                                @endforeach
                            @endif
                        @endforeach
                
                        @if($isEmpty == 1)
                            
                        @else
                            
                            <p style="margin-left: 10px; margin-top: 20px;"><b>D.   YEAR {{$year}} INTERNAL ICT PROJECTS COST BREAKDOWN</b></p>

                            @php
                                // Get the first item (key-value pair)
                                $firstItemKey = array_key_first($categories); 
                                $firstItem = $categories[$firstItemKey] ?? null; 

                                // Initialize chunks array
                                $chunkedData = [];

                                // Loop through categories while maintaining the first item
                                while (!empty($categories)) {
                                    // Create a new chunk with the first item
                                    $chunk = [$firstItemKey => $firstItem]; 

                                    // Add up to 4 more items to the chunk
                                    $chunk += array_slice($categories, 0, 5, true); 

                                    // Add the chunk to the array
                                    $chunkedData[] = $chunk;

                                    // Remove the processed items from the categories array
                                    $categories = array_slice($categories, 5, null, true); 
                                }
                            @endphp
                            
                            @foreach($chunkedData as $chunk)

                                @if ($loop->iteration > 1)
                                    <!-- Add a page break before rendering the next chunk -->
                                    <div style="page-break-before: always;"></div>
                                @endif

                                @php $colspan = count($chunk); @endphp
                                
                                <table class="table-cost">
                                    <thead>
                                        <tr>
                                        @php $projCount = 0; $projects = []; @endphp
                                        @php $projectTotal = []; @endphp
                                        @php $projectSubTotal = []; @endphp
                                        @php $projectGrandTotal = []; @endphp

                                        @foreach ($chunk as $categoryName => $subcategories)
                                        
                                            <!-- Get project's item costs -->
                                            @if($categoryName != 'Detailed Cost Items')
                                                @php $projects[$projCount] = $part5d['internal'][$year][$categoryName]; @endphp
                                                @php $projCount++; @endphp
                                            @else
                                            @endif
                                            
                                            <th>
                                                {{ $categoryName }}
                                            </th>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        @php $projCount = 0; @endphp
                                        @foreach ($chunk as $categoryName => $subcategories)

                                        
                                            <!-- Display detailed cost items only -->
                                            @if($categoryName === 'Detailed Cost Items')
                                                @foreach ($subcategories as $subcategory => $itemCategories)
                                                    <tr>
                                                        @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                        <td colspan="{{ $colspan }}" style="font-weight:bold; text-transform: uppercase;background-color:<?= $bgColor?>">{{ $subcategory }}</td>
                                                    </tr>
                                                    @php $i = 1; @endphp
                                                    @php $subTotal = 0; @endphp
                                                
                                                    @foreach ($itemCategories as $itemCategory => $items)
                                                        <!-- compute data ony -->
                                                        <!-- Get items separated in comma -->
                                                        @php $exp_items = explode(', ', $items[0]); @endphp
                                                        <!-- Get items costs separated in comma -->
                                                        @php $itemCount = 0; @endphp
                                                        @php $grandTotal = 0; @endphp

                                                        @if($items[0] != '')
                                                            @foreach($exp_items as $item)
                                                                @foreach($projects as $key => $project)
                                                                    @php $currentCost = 0; @endphp
                                                                    @php $cost = explode(', ', $project[$subcategory][$itemCategory][0]); @endphp

                                                                    @if($project[$subcategory][$itemCategory][0])
                                                                        @php $currentCost = $cost[$itemCount] ?? 0; @endphp
                                                                        @php $amount = number_format($cost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                    @else
                                                                        @php $currentCost = 0; @endphp
                                                                    @endif

                                                                    @php $projectTotal[$key] = ($projectTotal[$key] ?? 0) + $currentCost; @endphp
                                                                @endforeach

                                                                @php $itemCount++; @endphp
                                                            @endforeach
                                                        @else
                                                            @for($x=0;$x<$colspan-1;$x++)
                                                            @php $projectTotal[$x] = 0; @endphp
                                                            @endfor
                                                        @endif

                                                        @foreach($projectTotal as $index => $total)
                                                            @php $projectSubTotal[$index] = ($projectSubTotal[$index] ?? 0) + $total; @endphp
                                                            @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                            @php $grandTotal += $total; @endphp
                                                        @endforeach


                                                        @php $projectTotal = []; @endphp
                                                        

                                                        <!-- display data -->
                                                        @if($grandTotal == 0)
                                                        @else

                                                            @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                            <tr>
                                                                <td colspan="{{ $colspan }}" style="background-color:<?= $bgColor?>">{{ $i++ }}. {{ $itemCategory }}</td>
                                                            </tr>

                                                            <!-- Get items separated in comma -->
                                                            @php $exp_items = explode(', ', $items[0]); @endphp
                                                            <!-- Get items costs separated in comma -->
                                                            @php $itemCount = 0; @endphp
                                                            @php $isHide = 0; @endphp
                                                            @if($items[0] != '')
                                                                @foreach($exp_items as $item)

                                                                    <!-- hide item if no amount -->
                                                                    @if($isHide == 1)
                                                                    @else
                                                                    <!-- show item if has amount -->
                                                                        <tr>
                                                                            <td style="padding-left:2rem">{{ $item }}</td>

                                                                            
                                                                            @foreach($projects as $key => $project)
                                                                                @php $currentCost = 0; @endphp
                                                                                @php $cost = explode(', ', $project[$subcategory][$itemCategory][0]); @endphp

                                                                                @if($project[$subcategory][$itemCategory][0])
                                                                                    @php $currentCost = $cost[$itemCount] ?? 0; @endphp
                                                                                    @php $amount = number_format($cost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                                    <td style="text-align: right;">{{ $amount > 0 ? $amount : '' }}</td>

                                                                                @else
                                                                                    @php $currentCost = 0; @endphp
                                                                                    @php $isHide = 1; @endphp
                                                                                    <td></td>
                                                                                @endif

                                                                                @php $projectTotal[$key] = ($projectTotal[$key] ?? 0) + $currentCost; @endphp
                                                                            @endforeach
                                                                        </tr>
                                                                    @endif

                                                                    @php $itemCount++; @endphp
                                                                @endforeach
                                                            @else
                                                                @for($x=0;$x<$colspan-1;$x++)
                                                                @php $projectTotal[$x] = 0; @endphp
                                                                @endfor
                                                            @endif

                                                            <!-- TOTAL ITEM CATEGORY -->
                                                            <tr style="background-color:#d5d5d5;font-weight:bold">
                                                                <td style="text-transform: uppercase">Total {{ $itemCategory }}</td>
                                                                @foreach($projectTotal as $index => $total)
                                                                    @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                                    <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                                                @endforeach
                                                                @php $projectTotal = []; @endphp
                                                            </tr>
                                                        @endif
                                                    @endforeach

                                                    <!-- TOTAL CO and CC -->
                                                    <tr style="background-color:#a1a1a1;font-weight:bold">
                                                        <td style="text-transform: uppercase;"><b>Total {{ $subcategory }}</b></td>
                                                        @foreach($projectSubTotal as $index => $total)
                                                        @php $projectGrandTotal[$index] = ($projectGrandTotal[$index] ?? 0) + $total; @endphp
                                                            @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                            <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                                        @endforeach
                                                        @php $projectSubTotal = []; @endphp
                                                    </tr>
                                                @endforeach
                                            @else
                                            @php $projCount++; @endphp
                                            @endif
                                        @endforeach
                                        <!-- GRAND TOTAL -->
                                        <tr style="background-color: #e9a600;font-weight: bold">
                                            <td>TOTAL</td>
                                            @foreach($projectGrandTotal as $index => $total)
                                                @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                                
                            @endforeach
                        @endif
                        
                    @endforeach   
                @endif    
            @endif

            {{-- GIA --}}
            @if(count($part5d['gia']) > 1)
                @if(count($part5d['gia'][$year]) > 2)
                    @foreach($part5d['gia'] as $year => $categories)

                        @php $isEmpty = true; @endphp

                        @php $projectData = $part5d['gia'][$year]; @endphp

                        @foreach($projectData as $key => $data1)
                            @if($key !== 'Detailed Cost Items')
                                @foreach($data1 as $data2)
                                    @foreach($data2 as $data3)
                                        @php 
                                            if($data3[0] != ''){
                                                $isEmpty = false;
                                                break 3;
                                            }
                                        @endphp
                                    @endforeach
                                @endforeach
                            @endif
                        @endforeach
                
                        @if($isEmpty == 1)
                            
                        @else
                            
                            <p style="margin-left: 10px; margin-top: 20px;"><b>D.   YEAR {{$year}} GRANTS-IN-AID (GAA) COST BREAKDOWN</b></p>

                            @php
                                // Get the first item (key-value pair)
                                $firstItemKey = array_key_first($categories); 
                                $firstItem = $categories[$firstItemKey] ?? null; 

                                // Initialize chunks array
                                $chunkedData = [];

                                // Loop through categories while maintaining the first item
                                while (!empty($categories)) {
                                    // Create a new chunk with the first item
                                    $chunk = [$firstItemKey => $firstItem]; 

                                    // Add up to 4 more items to the chunk
                                    $chunk += array_slice($categories, 0, 5, true); 

                                    // Add the chunk to the array
                                    $chunkedData[] = $chunk;

                                    // Remove the processed items from the categories array
                                    $categories = array_slice($categories, 5, null, true); 
                                }
                            @endphp
                            
                            @foreach($chunkedData as $chunk)

                                @if ($loop->iteration > 1)
                                    <!-- Add a page break before rendering the next chunk -->
                                    <div style="page-break-before: always;"></div>
                                @endif

                                @php $colspan = count($chunk); @endphp
                                
                                <table class="table-cost">
                                    <thead>
                                        <tr>
                                        @php $projCount = 0; $projects = []; @endphp
                                        @php $projectTotal = []; @endphp
                                        @php $projectSubTotal = []; @endphp
                                        @php $projectGrandTotal = []; @endphp

                                        @foreach ($chunk as $categoryName => $subcategories)
                                        
                                            <!-- Get project's item costs -->
                                            @if($categoryName != 'Detailed Cost Items')
                                                @php $projects[$projCount] = $part5d['internal'][$year][$categoryName]; @endphp
                                                @php $projCount++; @endphp
                                            @else
                                            @endif
                                            
                                            <th>
                                                {{ $categoryName }}
                                            </th>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        @php $projCount = 0; @endphp
                                        @foreach ($chunk as $categoryName => $subcategories)
                                            <!-- Display detailed cost items only -->
                                            @if($categoryName === 'Detailed Cost Items')
                                                @foreach ($subcategories as $subcategory => $itemCategories)
                                                    <tr>
                                                        @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                        <td colspan="{{ $colspan }}" style="font-weight:bold; text-transform: uppercase;background-color:<?= $bgColor?>">{{ $subcategory }}</td>
                                                    </tr>
                                                    @php $i = 1; @endphp
                                                    @php $subTotal = 0; @endphp
                                                
                                                    @foreach ($itemCategories as $itemCategory => $items)

                                                        @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                        <tr>
                                                            <td colspan="{{ $colspan }}" style="background-color:<?= $bgColor?>">{{ $i++ }}. {{ $itemCategory }}</td>
                                                        </tr>

                                                        <!-- Get items separated in comma -->
                                                        @php $exp_items = explode(', ', $items[0]); @endphp
                                                        <!-- Get items costs separated in comma -->
                                                        @php $itemCount = 0; @endphp
                                                        @if($items[0] != '')
                                                            @foreach($exp_items as $item)

                                                            <tr>
                                                                <td style="padding-left:2rem">{{ $item }}</td>

                                                                
                                                                @foreach($projects as $key => $project)
                                                                    @php $currentCost = 0; @endphp
                                                                    @php $cost = explode(', ', $project[$subcategory][$itemCategory][0]); @endphp

                                                                    @if($project[$subcategory][$itemCategory][0])
                                                                        @php $currentCost = $cost[$itemCount] ?? 0; @endphp
                                                                        @php $amount = number_format($cost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                        <td style="text-align: right;">{{ $amount > 0 ? $amount : '' }}</td>

                                                                    @else
                                                                        @php $currentCost = 0; @endphp
                                                                        <td></td>
                                                                    @endif

                                                                    @php $projectTotal[$key] = ($projectTotal[$key] ?? 0) + $currentCost; @endphp
                                                                @endforeach
                                                            </tr>

                                                            @php $itemCount++; @endphp
                                                            @endforeach
                                                        @else
                                                            @for($x=0;$x<$colspan-1;$x++)
                                                            @php $projectTotal[$x] = 0; @endphp
                                                            @endfor
                                                        @endif

                                                        <tr style="background-color:#d5d5d5;font-weight:bold">
                                                            <td style="text-transform: uppercase">Total {{ $itemCategory }}</td>
                                                            @foreach($projectTotal as $index => $total)
                                                                @php $projectSubTotal[$index] = ($projectSubTotal[$index] ?? 0) + $total; @endphp
                                                                @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                                <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                                            @endforeach
                                                            @php $projectTotal = []; @endphp
                                                        </tr>
                                                    @endforeach
                                                    
                                                    <tr style="background-color:#a1a1a1;font-weight:bold">
                                                        <td style="text-transform: uppercase;"><b>Total {{ $subcategory }}</b></td>
                                                        @foreach($projectSubTotal as $index => $total)
                                                        @php $projectGrandTotal[$index] = ($projectGrandTotal[$index] ?? 0) + $total; @endphp
                                                            @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                            <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                                        @endforeach
                                                        @php $projectSubTotal = []; @endphp
                                                    </tr>
                                                @endforeach
                                            @else
                                            @php $projCount++; @endphp
                                            @endif
                                        @endforeach
                                        <tr style="background-color: #e9a600;font-weight: bold">
                                            <td>TOTAL</td>
                                            @foreach($projectGrandTotal as $index => $total)
                                                @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                                
                            @endforeach
                        @endif
                        
                    @endforeach   
                @endif    
            @endif

            {{-- CROSS AGENCY --}}
            @if(count($part5d['cross']) > 1)
                @if(count($part5d['cross'][$year]) > 2)
                    @foreach($part5d['cross'] as $year => $categories)

                        @php $isEmpty = true; @endphp

                        @php $projectData = $part5d['cross'][$year]; @endphp

                        @foreach($projectData as $key => $data1)
                            @if($key !== 'Detailed Cost Items')
                                @foreach($data1 as $data2)
                                    @foreach($data2 as $data3)
                                        @php 
                                            if($data3[0] != ''){
                                                $isEmpty = false;
                                                break 3;
                                            }
                                        @endphp
                                    @endforeach
                                @endforeach
                            @endif
                        @endforeach
                
                        @if($isEmpty == 1)
                            
                        @else
                            
                            <p style="margin-left: 10px; margin-top: 20px;"><b>D.   YEAR {{$year}} CROSS-AGENCY COST BREAKDOWN</b></p>

                            @php
                                // Get the first item (key-value pair)
                                $firstItemKey = array_key_first($categories); 
                                $firstItem = $categories[$firstItemKey] ?? null; 

                                // Initialize chunks array
                                $chunkedData = [];

                                // Loop through categories while maintaining the first item
                                while (!empty($categories)) {
                                    // Create a new chunk with the first item
                                    $chunk = [$firstItemKey => $firstItem]; 

                                    // Add up to 4 more items to the chunk
                                    $chunk += array_slice($categories, 0, 5, true); 

                                    // Add the chunk to the array
                                    $chunkedData[] = $chunk;

                                    // Remove the processed items from the categories array
                                    $categories = array_slice($categories, 5, null, true); 
                                }
                            @endphp
                            
                            @foreach($chunkedData as $chunk)

                                @if ($loop->iteration > 1)
                                    <!-- Add a page break before rendering the next chunk -->
                                    <div style="page-break-before: always;"></div>
                                @endif

                                @php $colspan = count($chunk); @endphp
                                
                                <table class="table-cost">
                                    <thead>
                                        <tr>
                                        @php $projCount = 0; $projects = []; @endphp
                                        @php $projectTotal = []; @endphp
                                        @php $projectSubTotal = []; @endphp
                                        @php $projectGrandTotal = []; @endphp

                                        @foreach ($chunk as $categoryName => $subcategories)
                                        
                                            <!-- Get project's item costs -->
                                            @if($categoryName != 'Detailed Cost Items')
                                                @php $projects[$projCount] = $part5d['internal'][$year][$categoryName]; @endphp
                                                @php $projCount++; @endphp
                                            @else
                                            @endif
                                            
                                            <th>
                                                {{ $categoryName }}
                                            </th>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        @php $projCount = 0; @endphp
                                        @foreach ($chunk as $categoryName => $subcategories)
                                            <!-- Display detailed cost items only -->
                                            @if($categoryName === 'Detailed Cost Items')
                                                @foreach ($subcategories as $subcategory => $itemCategories)
                                                    <tr>
                                                        @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                        <td colspan="{{ $colspan }}" style="font-weight:bold; text-transform: uppercase;background-color:<?= $bgColor?>">{{ $subcategory }}</td>
                                                    </tr>
                                                    @php $i = 1; @endphp
                                                    @php $subTotal = 0; @endphp
                                                
                                                    @foreach ($itemCategories as $itemCategory => $items)

                                                        @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                        <tr>
                                                            <td colspan="{{ $colspan }}" style="background-color:<?= $bgColor?>">{{ $i++ }}. {{ $itemCategory }}</td>
                                                        </tr>

                                                        <!-- Get items separated in comma -->
                                                        @php $exp_items = explode(', ', $items[0]); @endphp
                                                        <!-- Get items costs separated in comma -->
                                                        @php $itemCount = 0; @endphp
                                                        @if($items[0] != '')
                                                            @foreach($exp_items as $item)

                                                            <tr>
                                                                <td style="padding-left:2rem">{{ $item }}</td>

                                                                
                                                                @foreach($projects as $key => $project)
                                                                    @php $currentCost = 0; @endphp
                                                                    @php $cost = explode(', ', $project[$subcategory][$itemCategory][0]); @endphp

                                                                    @if($project[$subcategory][$itemCategory][0])
                                                                        @php $currentCost = $cost[$itemCount] ?? 0; @endphp
                                                                        @php $amount = number_format($cost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                        <td style="text-align: right;">{{ $amount > 0 ? $amount : '' }}</td>

                                                                    @else
                                                                        @php $currentCost = 0; @endphp
                                                                        <td></td>
                                                                    @endif

                                                                    @php $projectTotal[$key] = ($projectTotal[$key] ?? 0) + $currentCost; @endphp
                                                                @endforeach
                                                            </tr>

                                                            @php $itemCount++; @endphp
                                                            @endforeach
                                                        @else
                                                            @for($x=0;$x<$colspan-1;$x++)
                                                            @php $projectTotal[$x] = 0; @endphp
                                                            @endfor
                                                        @endif

                                                        <tr style="background-color:#d5d5d5;font-weight:bold">
                                                            <td style="text-transform: uppercase">Total {{ $itemCategory }}</td>
                                                            @foreach($projectTotal as $index => $total)
                                                                @php $projectSubTotal[$index] = ($projectSubTotal[$index] ?? 0) + $total; @endphp
                                                                @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                                <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                                            @endforeach
                                                            @php $projectTotal = []; @endphp
                                                        </tr>
                                                    @endforeach
                                                    
                                                    <tr style="background-color:#a1a1a1;font-weight:bold">
                                                        <td style="text-transform: uppercase;"><b>Total {{ $subcategory }}</b></td>
                                                        @foreach($projectSubTotal as $index => $total)
                                                        @php $projectGrandTotal[$index] = ($projectGrandTotal[$index] ?? 0) + $total; @endphp
                                                            @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                            <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                                        @endforeach
                                                        @php $projectSubTotal = []; @endphp
                                                    </tr>
                                                @endforeach
                                            @else
                                            @php $projCount++; @endphp
                                            @endif
                                        @endforeach
                                        <tr style="background-color: #e9a600;font-weight: bold">
                                            <td>TOTAL</td>
                                            @foreach($projectGrandTotal as $index => $total)
                                                @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                                
                            @endforeach
                        @endif
                        
                    @endforeach   
                @endif    
            @endif

            {{-- GAA --}}
            @if(count($part5d['gaa']) > 1)
                @if(count($part5d['gaa'][$year]) > 2)
                    @foreach($part5d['gaa'] as $year => $categories)

                        @php $isEmpty = true; @endphp

                        @php $projectData = $part5d['gaa'][$year]; @endphp

                        @foreach($projectData as $key => $data1)
                            @if($key !== 'Detailed Cost Items')
                                @foreach($data1 as $data2)
                                    @foreach($data2 as $data3)
                                        @php 
                                            if($data3[0] != ''){
                                                $isEmpty = false;
                                                break 3;
                                            }
                                        @endphp
                                    @endforeach
                                @endforeach
                            @endif
                        @endforeach
                
                        @if($isEmpty == 1)
                            
                        @else
                            
                            <p style="margin-left: 10px; margin-top: 20px;"><b>D.   YEAR {{$year}} GENERAL APPROPRIATION ACT (GAA) COST BREAKDOWN</b></p>

                            @php
                                // Get the first item (key-value pair)
                                $firstItemKey = array_key_first($categories); 
                                $firstItem = $categories[$firstItemKey] ?? null; 

                                // Initialize chunks array
                                $chunkedData = [];

                                // Loop through categories while maintaining the first item
                                while (!empty($categories)) {
                                    // Create a new chunk with the first item
                                    $chunk = [$firstItemKey => $firstItem]; 

                                    // Add up to 4 more items to the chunk
                                    $chunk += array_slice($categories, 0, 5, true); 

                                    // Add the chunk to the array
                                    $chunkedData[] = $chunk;

                                    // Remove the processed items from the categories array
                                    $categories = array_slice($categories, 5, null, true); 
                                }
                            @endphp
                            
                            @foreach($chunkedData as $chunk)

                                @if ($loop->iteration > 1)
                                    <!-- Add a page break before rendering the next chunk -->
                                    <div style="page-break-before: always;"></div>
                                @endif

                                @php $colspan = count($chunk); @endphp
                                
                                <table class="table-cost">
                                    <thead>
                                        <tr>
                                        @php $projCount = 0; $projects = []; @endphp
                                        @php $projectTotal = []; @endphp
                                        @php $projectSubTotal = []; @endphp
                                        @php $projectGrandTotal = []; @endphp

                                        @foreach ($chunk as $categoryName => $subcategories)
                                        
                                            <!-- Get project's item costs -->
                                            @if($categoryName != 'Detailed Cost Items')
                                                @php $projects[$projCount] = $part5d['internal'][$year][$categoryName]; @endphp
                                                @php $projCount++; @endphp
                                            @else
                                            @endif
                                            
                                            <th>
                                                {{ $categoryName }}
                                            </th>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        @php $projCount = 0; @endphp
                                        @foreach ($chunk as $categoryName => $subcategories)
                                            <!-- Display detailed cost items only -->
                                            @if($categoryName === 'Detailed Cost Items')
                                                @foreach ($subcategories as $subcategory => $itemCategories)
                                                    <tr>
                                                        @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                        <td colspan="{{ $colspan }}" style="font-weight:bold; text-transform: uppercase;background-color:<?= $bgColor?>">{{ $subcategory }}</td>
                                                    </tr>
                                                    @php $i = 1; @endphp
                                                    @php $subTotal = 0; @endphp
                                                
                                                    @foreach ($itemCategories as $itemCategory => $items)

                                                        @php $bgColor = ($subcategory == 'CAPITAL OUTLAY') ? 'yellow' : '#89c0de'; @endphp
                                                        <tr>
                                                            <td colspan="{{ $colspan }}" style="background-color:<?= $bgColor?>">{{ $i++ }}. {{ $itemCategory }}</td>
                                                        </tr>

                                                        <!-- Get items separated in comma -->
                                                        @php $exp_items = explode(', ', $items[0]); @endphp
                                                        <!-- Get items costs separated in comma -->
                                                        @php $itemCount = 0; @endphp
                                                        @if($items[0] != '')
                                                            @foreach($exp_items as $item)

                                                            <tr>
                                                                <td style="padding-left:2rem">{{ $item }}</td>

                                                                
                                                                @foreach($projects as $key => $project)
                                                                    @php $currentCost = 0; @endphp
                                                                    @php $cost = explode(', ', $project[$subcategory][$itemCategory][0]); @endphp

                                                                    @if($project[$subcategory][$itemCategory][0])
                                                                        @php $currentCost = $cost[$itemCount] ?? 0; @endphp
                                                                        @php $amount = number_format($cost[$itemCount] ?? 0, 2, '.', ',');  @endphp
                                                                        <td style="text-align: right;">{{ $amount > 0 ? $amount : '' }}</td>

                                                                    @else
                                                                        @php $currentCost = 0; @endphp
                                                                        <td></td>
                                                                    @endif

                                                                    @php $projectTotal[$key] = ($projectTotal[$key] ?? 0) + $currentCost; @endphp
                                                                @endforeach
                                                            </tr>

                                                            @php $itemCount++; @endphp
                                                            @endforeach
                                                        @else
                                                            @for($x=0;$x<$colspan-1;$x++)
                                                            @php $projectTotal[$x] = 0; @endphp
                                                            @endfor
                                                        @endif

                                                        <tr style="background-color:#d5d5d5;font-weight:bold">
                                                            <td style="text-transform: uppercase">Total {{ $itemCategory }}</td>
                                                            @foreach($projectTotal as $index => $total)
                                                                @php $projectSubTotal[$index] = ($projectSubTotal[$index] ?? 0) + $total; @endphp
                                                                @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                                <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                                            @endforeach
                                                            @php $projectTotal = []; @endphp
                                                        </tr>
                                                    @endforeach
                                                    
                                                    <tr style="background-color:#a1a1a1;font-weight:bold">
                                                        <td style="text-transform: uppercase;"><b>Total {{ $subcategory }}</b></td>
                                                        @foreach($projectSubTotal as $index => $total)
                                                        @php $projectGrandTotal[$index] = ($projectGrandTotal[$index] ?? 0) + $total; @endphp
                                                            @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                            <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                                        @endforeach
                                                        @php $projectSubTotal = []; @endphp
                                                    </tr>
                                                @endforeach
                                            @else
                                            @php $projCount++; @endphp
                                            @endif
                                        @endforeach
                                        <tr style="background-color: #e9a600;font-weight: bold">
                                            <td>TOTAL</td>
                                            @foreach($projectGrandTotal as $index => $total)
                                                @php $amount = number_format($total ?? 0, 2, '.', ',');  @endphp
                                                <td style="text-align: right;">{{ $amount > 0 ? $amount : '-' }}</td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                                
                            @endforeach
                        @endif
                        
                    @endforeach   
                @endif    
            @endif

        </div>
    </div>
   
</body>
</html>
