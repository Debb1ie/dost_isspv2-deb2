<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PDF Viewer</title>
</head>
<body>
  <div id="app">
    <pdf-viewer :pdf-url="'{{ request('pdfUrl') }}'" :page-number="{{ request('pageNumber') ?? 'null' }}"></pdf-viewer>
  </div>
  <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
