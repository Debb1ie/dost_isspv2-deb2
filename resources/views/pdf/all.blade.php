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
    
    @include('pdf.cover')
    
    {{-- Page Break --}}

    <div class="page-break"></div>
    
    @include('pdf.table_of_contents')

    <div class="page-break"></div>
    @php $pageCount = 1; @endphp
    @include('pdf.part1-a')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part1b-start']; @endphp
    @include('pdf.part1-b')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part1c']; @endphp
    @include('pdf.part1-c')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part1d-start']; @endphp
    @include('pdf.part1-d')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part1e-start']; @endphp
    @include('pdf.part1-e')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part2a']; @endphp
    @include('pdf.part2-a')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part2b-start']; @endphp
    @include('pdf.part2-b')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part2c-start']; @endphp
    @include('pdf.part2-c')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part2d']; @endphp
    @include('pdf.part2-d')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part3a']; @endphp
    @include('pdf.part3-a')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part3b']; @endphp
    @include('pdf.part3-b')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part3c']; @endphp
    @include('pdf.part3-c')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part4a']; @endphp
    @include('pdf.part4-a')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part4b']; @endphp
    @include('pdf.part4-b')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part5a-start']; @endphp
    @include('pdf.part5-a')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part5b-start']; @endphp
    @include('pdf.part5-b')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part5c']; @endphp
    @include('pdf.part5-c')
    
    <div class="page-break"></div>
    @php $pageCount = $content_pages['part5d']; @endphp
    @include('pdf.part5-d')
   

</body>
</html>