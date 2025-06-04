<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $header['title'] }} </title>
    @include('pdf.style')
</head>
<body>
    @php
        $pageCount = 1;
    @endphp
    @switch($header['id'])
        @case(1)
            @include('pdf.part1-a')
            @break
        @case(2)
            @include('pdf.part1-b')
            @break
        @case(3)
            @include('pdf.part1-c')
            @break
        @case(4)
            @include('pdf.part1-d')
            @break
        @case(5)
            @include('pdf.part1-e')
            @break
        @case(6)
            @include('pdf.part2-a')
            @break
        @case(7)
            @include('pdf.part2-b')
            @break
        @case(8)
            @include('pdf.part2-c')
            @break
        @case(9)
            @include('pdf.part2-d')
            @break
        @case(10)
            @include('pdf.part3-a')
            @break
        @case(11)
            @include('pdf.part3-b')
            @break
        @case(12)
            @include('pdf.part3-c')            
            @break
        @case(13)
            @include('pdf.part4-a')    
            @break
        @case(14)
            @include('pdf.part4-b')  
            @break
        @case(15)
            @include('pdf.part5-a')
            @break
        @case(16)
            @include('pdf.part5-b')
            @break
        @case(17)
            @include('pdf.part5-c')
            @break
        @case(18)
            @include('pdf.part5-d')
            @break
        @case('null')
            
            @break
                            
        @default
            
    @endswitch
</body>
</html>