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
    @php $pageCount = $content_pages['part1e']; @endphp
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
    @php $pageCount = $content_pages['part2d']; @endphp
    @include('pdf.part5-a')

    <div class="page-break"></div>
    @php $pageCount = $content_pages['part2d']; @endphp
    @include('pdf.part5-b')
</body>
</html>