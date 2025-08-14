<style>
    @page {
        size: A4 landscape;
        margin: 0;
        margin-top: 50px;
        /* Adjust as needed */
        header: html_pdfHeader;
    }

    @font-face {
        font-family: 'Palatino Linotype';
        src: url('../fonts/PalatinoLinotype/palatinolinotype_roman.ttf') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'Palatino Linotype';
        src: url('../fonts/PalatinoLinotype/palatinolinotype_bold.ttf') format('truetype');
        font-weight: bold;
        font-style: normal;
    }

    @font-face {
        font-family: 'Palatino Linotype';
        src: url('../fonts/PalatinoLinotype/palatinolinotype_italic.ttf') format('truetype');
        font-weight: normal;
        font-style: italic;
    }

    @font-face {
        font-family: 'Palatino Linotype';
        src: url('../fonts/PalatinoLinotype/palatinolinotype_bolditalic.ttf') format('truetype');
        font-weight: bold;
        font-style: italic;
    }

    .bordered,
    .bordered * {
        border: 1px solid red;
    }

    hr {
        margin-top: -2px;
        border: none;
        height: 1px;
        color: black;
        /* background-color: black; */
        border-top: 1px solid black;
        width: 935px;
    }

    .page-break {
        page-break-before: always;
    }

    .cover-logo {
        margin: auto;
        display: table;
    }

    .cover-logo .logo {
        display: table-cell;
        width: 85px;
        vertical-align: middle;
    }

    .cover-logo .logo img {
        width: 80px;
    }

    .cover-logo .logo-title {
        display: table-cell;
        width: 300px;
        padding-left: 5px;
        vertical-align: middle;
        /* text-align: center; */
    }

    .cover-logo .logo-title .line {
        width: inherit;
        height: 1px;
        background-color: #17468f;
        margin: 3px 0;
    }

    .cover-logo .logo-title p.republic {
        font-size: 10;
        /* font-family: 'Palatino Linotype', serif; */
        color: #17468f;
        letter-spacing: 2px;
    }

    .cover-logo .logo-title p.department {
        font-size: 10;
        color: #17468f;
        /* font-family: 'Palatino Linotype', serif; */
        letter-spacing: 1px;
        font-weight: bold
    }

    .report-logo {
        margin: auto;
        display: table;
        width: 250px;
        /* border: 1px solid red; */
    }

    .report-logo .logo {
        display: table-cell;
        width: 45px;
        vertical-align: middle;
    }

    .mr-2 {
        margin-right: 8px;
    }

    .report-logo .logo img {
        width: 45px;
    }

    .report-logo .logo-title {
        display: table-cell;
        width: 150px;
        padding-right: 30px;
        padding-top: 10px;
        vertical-align: middle;
        text-align: center;
    }

    .report-logo .logo-title .line {
        width: inherit;
        height: 1px;
        background-color: #17468f;
        margin: 1px 0;
    }

    .report-logo .logo-title p.republic {
        font-size: 5;
        /* font-family: 'Palatino Linotype', serif; */
        color: #17468f;
        letter-spacing: 1px;
        margin: 15px 0 0 0; 
    }

    .report-logo .logo-title p.department {
        font-size: 5;
        color: #17468f;
        /* font-family: 'Palatino Linotype', serif; */
        letter-spacing: 1px;
        font-weight: bold;
        margin: 3px 0 0 0; 
    }

    .cover-num {
        position: absolute;
        bottom: 20px;
        right: 50px;
        /* font-family: 'Palatino Linotype', serif; */
        font-size: 8;
        font-style: italic;
    }

    .pagenum {
        position: absolute;
        bottom: 2px;
        right: 50px;
        /* font-family: 'Palatino Linotype', serif; */
        font-size: 8;
        font-style: italic;
    }

    .header-container-cover {
        margin: auto;
        width: 472px;
        padding-bottom: 25px;
        /* border:1px solid red; */
    }

    .container-cover {
        margin: auto;
        width: 835px;
    }

    .underline {
        display: inline-block;
        border-bottom: 1px solid black;
        transform: translateY(3px);
    }

    .w-50 {
        width: 50px;
    }

    .w-75 {
        width: 75px;
    }

    .w-100 {
        width: 100px;
    }

    .w-125 {
        width: 125px;
    }

    .w-150 {
        width: 150px;
    }

    .w-200 {
        width: 200px;
    }

    .w-250 {
        width: 250px;
    }

    .w-300 {
        width: 300px;
    }

    .f-8 {
        font-size: 8.5;
    }

    .f-10 {
        font-size: 10;
    }

    .f-16 {
        font-size: 16;
    }

    .m-0 {
        margin: 0px;
    }

    .p-0 {
        padding: 0;
    }

    .t-c {
        text-align: center;
    }

    .t-l {
        text-align: left;
    }

    .t-j {
        text-align: justify;
    }

    .indent-25 {
        margin-left: 0.25in;
    }

    .indent-50 {
        margin-left: 0.5in;
    }

    .indent-75 {
        margin-left: 0.75in;
    }

    .indent-100 {
        margin-left: 1in;
    }

    body {
        /* font-family: 'Palatino Linotype', serif;  */
        text-align: justify;
        margin-top: 80px;
        margin-right: 50px;
        margin-left: 50px;
        margin-bottom: 50px;
        overflow-wrap: break-word;
        /* border:1px solid red; */
        /* height: 100vh; */
    }

    .col {
        display: table;
        width: 100%;
    }

    .col-2 {
        display: table-cell;
        width: 50%;
    }

    .lh-95 {
        line-height: 0.95;
    }

    .roman {
        line-height: 0.95;
    }

    .roman td:nth-child(2) {
        padding-left: 8px;
    }

    .roman td {
        font-weight: bold;
        font-style: italic;
        margin: 0;
        padding: 0;
    }

    .table-of-contents,
    .table-list {
        width: 100%;
        font-size: 8.5;
        border-collapse: collapse;
    }

    .table-of-contents td:last-child {
        text-align: left;
        padding-left: 30px;
    }

    .dotted {
        overflow: hidden;
    }

    .dotted:after {
        content: "..............................................................................................................................................................................................................................................";
        position: absolute;
        padding-left: 5px;
    }

    .table-of-contents .part-i {
        width: 75px;
    }

    .section-a {
        width: 27px;
    }

    .section-a-1 {
        width: 25px;
    }

    .section-a>td,
    .section-a>th {
        padding-top: 12px;
    }

    .snippet {
        font-style: italic;
        /* font-family: 'Palatino Linotype', serif; */
        font-size: 8;
    }

    .bulleted {
        line-height: 0.75;
        margin: 0;
        padding: 0;
    }

    .header .logo {
        display: flex;
        align-items: center;
        position: absolute;
        left: 10px;
        /* Adjust left positioning */
    }

    .header {
        display: flex;
        align-items: center;
        justify-content: center;

        /* height: 80px;  */
        /* border: 1px solid red; */
        position: fixed;
        top: 0;
        left: 50;
        right: 0;
        height: 100px;
        /* Adjust height as needed */
        padding-bottom: 20px;
    }

    .header-hr {
        position: fixed;
        z-index: 100;
        margin-top: 70px;
    }

    .title {
        /* padding-left: 95px; */
        text-align: center;
    }

    .header .title {
        line-height: 0.2;
        text-align: center;
        /* font-family: 'Palatino Linotype', serif; */
    }

    .title h2 {
        font-size: 16;
        /* font-family: 'Palatino Linotype', serif; */
    }

    .container {
    
        /* margin-left: auto;
        margin-right: auto; */
        /* margin-bottom: auto; */
        margin-top: -25px;
        width: auto;
        padding: 15px;
        /* page-break-inside: auto; */
        /* min-height:93%; */
        /* page-break-before: always;  */
        /* border: 1px solid blue; */
    }

    .header-hr {
        position: fixed;
        margin-top: 50px;
        /* Ensures hr is placed directly below the header */
        margin-bottom: 5px;
        /* Adds space between hr and content */
        border: none;
        border-top: 2px solid black;
        /* Styling the hr line */
        width: 92%;
    }

    .subtitle-container {
        margin: auto;
        margin-top: 5px;
        padding: 5px;
        /* padding-top: 2px;
        padding-left: 20px; */
        /* width: 795px; */
        width: 97%;
    }

    .subtitle-container h4 {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12;
        margin: 0 0 15px 20px;
        text-align: auto;
        text-transform: capitalize;
    }

    /* Ordered List */
    /* Reset counters for the main ordered list */
    /* Updated CSS for .GIA */
    ol.GIA {
        counter-reset: section;
        list-style-type: none;
        margin: 15px 0 15px 50px;
        padding: 0;
        /* Remove display:none to make it visible */
    }

    /* Remove list-item marker and numbering */
    ol.GIA > li {
        list-style-type: none;
        counter-increment: none;
        padding: 0;
        margin: 0;
    }

    /* Remove the numbering before the list item */
    ol.GIA > li:before {
        content: '';
    }

    /* Add spacing between the text */
    ol.GIA > li b {
        margin-top: 10px; /* Add top margin */
        margin-bottom: 10px; /* Add bottom margin */
    }

    /* Updated CSS for .GIA */
    ol.GAA {
        counter-reset: section;
        list-style-type: none;
        margin: 15px 0 15px 50px;
        padding: 0;
        /* Remove display:none to make it visible */
    }

    /* Remove list-item marker and numbering */
    ol.GAA > li {
        list-style-type: none;
        counter-increment: none;
        padding: 0;
        margin: 0;
    }

    /* Remove the numbering before the list item */
    ol.GAA > li:before {
        content: '';
    }

    /* Add spacing between the text */
    ol.GAA > li b {
        margin-top: 10px; /* Add top margin */
        margin-bottom: 10px; /* Add bottom margin */
    }

    ol.A {
        counter-reset: section;
        list-style-type: none;
        margin: 0 0 15px 35px;
        padding: 0;
        /* border:1px solid red;/ */

    }

    ol.B {
        counter-reset: section 1;
        list-style-type: none;

        margin: 0 0 15px 35px;
        padding: 0;
    }

    ol.C {
        counter-reset: section 2;
        list-style-type: none;
        margin: 0 0px 15px 35px;
        padding: 0;
    }

    ol.D {
        counter-reset: section 3;
        list-style-type: none;

        margin: 0 0 15px 35px;
        padding: 0;
    }

    ol.E {
        counter-reset: section 4;
        list-style-type: none;

        margin: 0 0 15px 10px;
        padding: 0;
    }

    /* Increment and style counters for main list items */
    ol>li {
        margin-top: 10px;
        counter-increment: section;
    }

    ol>li:before {
        margin-right: 20px;
        content: counter(section, upper-alpha) ". ";
        font-weight: bold;
    }

    /* Reset and style counters for nested ordered list */
    ol ol {
        counter-reset: subsection;
        list-style-type: none;
    }

    ol ol>li {
        counter-increment: subsection;
    }

    ol ol>li:before {
        content: counter(section, upper-alpha) "." counter(subsection) ". ";
        font-weight: 400;
    }

    /* Style for unordered list */
    ul {
        list-style-type: disc;
    }

    ul li {
        margin-top: 10px;
    }

    ul li div {
        margin-left: 0.1in;
    }

    .message-body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12;
        /* margin-top:15px; */
        /* border: 1px solid red;
        margin:0;
        padding:0; */
    }

    .with-margin {
        margin: 4px;
    }

    .table-3c tr td:last-child {
        width: 580px;
    }

    .table-3c td {
        line-height: 1;
        padding-right: 15px;
    }

    .chart {
        /* position: absolute;
        left: 175px; */
        height: 420px;
        max-width: 720px;
        width: auto;
        margin-top: 25px;
    }

    /* Table Formatting */
    .part1b-table {
        /* font-family: Arial, Helvetica, sans-serif; */
        font-size: 8.5;
        border-collapse: collapse;
        margin-left: 25px;
    }

    .part1b-table th,
    .part1b-table td {
        vertical-align: middle;
        border: 1px solid #707070;
        margin: 0;
        padding: 2px 5px;
        overflow-wrap: anywhere;
    }

    .part1b-table td {
        font-size: 8;
    }

    table {
        width: 100%;
        border-collapse: collapse !important;
    }

    tr {
        page-break-inside: avoid !important;
        /* Prevent rows from breaking across pages */
    }

    th,
    td {
        padding: 5px;
        text-align: left;
        border: 1px solid #ddd;
        /* Optional: Add borders for better readability */
    }

    .table-plain {
        /* font-family: 'Palatino Linotype', serif; */
        /* font-size: 8.5; */
        border-collapse: collapse;
        margin-top: 20px;
        margin-left: 35px;
        width: 95%;
    }

    .table-plain th,
    .table-plain td {
        vertical-align: middle;
        /* border: 1px solid #707070; */
        border: 1px solid black;
        /* margin: 0; */
        /* padding: 0 10px; */
        padding: 8px;
    }

    .part1e td {
        padding: 5px 10px;
    }

    .part1e td ul {
        margin: 0;
        padding: 0;
        padding-left: 10px;
    }

    .part1e ul li {
        margin: 0;
        margin-top: 5px;
    }

    .part1e ul li:first-of-type {
        margin: 0;
    }


    .part2 th {
        text-align: left;
        width: 89px;
        height: 25px;
    }

    .part2 td {
        width: 480px;
    }

    .part5 th {
        text-align: center;
        height: 25px;
    }

    .greyed {
        background: #b3b3b3;
    }

    /* Styling for Tables from 3A to 4B */
    /* Table styling */
    .table_cover {
        border: transparent !important;
    }

    .fs_cover {
        font-family: 'Calibri', serif;
    }

    table.part3a {
        width: 95%;
        border-collapse: collapse;
        margin-top: 15px;
        margin-left: 35px;
        /* margin-right: 0.1in;
        margin-left: 0.1in; */
    }

    table.part3a,
    .part3a th,
    .part3a td {
        border: 1px solid black;
    }

    .part3a th {
    padding: 10px; /* Keep the padding for better spacing */
    text-align: left; /* Center-align header text */
    font-weight: bold; /* Make header text bold */
    font-size: 14px; /* Increase font size for headers */
    transform: capitalize; /* Transform text to uppercase */ 
    vertical-align: middle; /* Align text to the top */
    background-color: #f2f2f2; /* Optional: Add background color to header */
}


    .part3a td {
    padding: 10px; /* Keep the padding for better spacing */
    text-align: left; /* Keep text left-aligned for readability */
    font-size: 14px; /* Set font size for table cells */
    vertical-align: top; /* Align text to the top */
}

    /* Column width styling */
    .part3a colgroup col:nth-child(1) {
        width: 15%;
    }

    .part3a colgroup col:nth-child(2) {
        width: 85%;
    }

    /* Enforce column widths */
    .part3a th:nth-child(1),
    .part3a td:nth-child(1) {
        width: 15%;
    }

    .part3a th:nth-child(2),
    .part3a td:nth-child(2) {
        width: 85%;
    }

    table.part3b {
        width: 95%;
        border-collapse: collapse;
        margin-top: 15px;
        margin-left: 0px;
        /* margin-right: 0.1in;
        margin-left: 0.1in; */
    }

    table.part3b,
    .part3b th,
    .part3b td {
        border: 1px solid black;
    }

    .part3b th,
    .part3b td {
        padding: 8px;
        text-align: left;
    }

    /* Column width styling */
    .part3b colgroup col:nth-child(1) {
        width: 15%;
    }

    .part3b colgroup col:nth-child(2) {
        width: 85%;
    }

    /* Enforce column widths */
    .part3b th:nth-child(1),
    .part3b td:nth-child(1) {
        width: 15%;
    }

    .part3b th:nth-child(2),
    .part3b td:nth-child(2) {
        width: 85%;
    }

    /* Table styling */
    table.part3c {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0px;
        margin-left: 0px;
        font-size: 16px;
    }

    .small-font {
    font-size: 12px; /* Adjust the size as needed */
    }

    .uppercase-text {
    font-size: 16px; /* Adjust the size as needed */
    text-transform: uppercase; /* Transform text to uppercase */
    }

    table.part3c,
    .part3c th,
    .part3c td {
        border: 1px solid black;
    }

   .part3c th {
    text-align: center; /* Center-align header text */
    font-weight: bold; /* Make header text bold */
    font-size: 16px; /* Increase font size for headers */
    vertical-align: middle; /* Align text to the top */
    background-color: #f2f2f2; /* Optional: Add background color to header */
}

    .part3c td {
    padding: 10px; /* Keep the padding for better spacing */
    text-align: left; /* Keep text left-aligned for readability */
    font-size: 16px; /* Set font size for table cells */
    vertical-align: top; /* Align text to the top */
}

    /* Column width styling */
    .part3c colgroup col:nth-child(1) {
        width: 20%;
    }

    .part3c colgroup col:nth-child(2),
    .part3c colgroup col:nth-child(3),
    .part3c colgroup col:nth-child(4),
    .part3c colgroup col:nth-child(5),
    .part3c colgroup col:nth-child(6) {
        width: 16%;
    }

    /*.part3c th {
        text-align: center;
        font-weight: bold;
        font-size: 16px;
        vertical-align: top;

    }*/

    table.part4a {
        width: 95%;
        border-collapse: collapse;
        margin-top: 10px;
        margin-left: 0.1in;
    }

    table.part4a,
    .part4a th,
    .part4a td {
        border: 1px solid black;
    }

    .part4a th,
    .part4a td {
        padding: 8px;
        text-align: left;
    }

    .part4a colgroup col:nth-child(1),
    .part4a colgroup col:nth-child(2) {
        width: 30%;
    }

    .part4a colgroup col:nth-child(3),
    .part4a colgroup col:nth-child(4),
    .part4a colgroup col:nth-child(5) {
        width: 20%;
    }

    .exponent-degree {
        display: inline-block;
        font-size: 8px;
        /* Reduce font size for subscript */
        vertical-align: sub;
        /* Align text to subscript position */
        margin-left: 2px;
        /* Small spacing from the text */
    }
</style>
