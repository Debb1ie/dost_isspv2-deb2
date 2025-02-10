{{-- Header --}}
<div class="header-container-cover t-c">
    @include('pdf.cover-logo')
    <div style="text-align: center;">
        <p class="f-8" style="margin-top: 35px;">Website: <span class="underline" style="width:auto"> {{ $cover['website'] }} </span></p>
    </div>
</div>
{{-- Body --}}
<div class="container-cover t-c">
    <h3 class="m-0 f-16">INFORMATION SYSTEMS STRATEGIC PLAN (ISSP)</h3>
    <p class="f-10 m-0">For the Period <span class="underline w-75"> {{ $header['yearStart'] }} </span> to <span class="underline w-75"> {{ $header['yearEnd'] }} </span> </p>
    <p class="m-0" style="margin-top: 32px; margin-bottom: 2px; text-transform: uppercase"> {{ $cover['agency_name'] }} </p>
    <hr class="m-0" style="margin:auto; width: 290px; ">
    <p class="f-8 m-0">Name of Department/Agency</p>
    <div class="col" style="margin-top: 20px;">
        <div class="col-2 t-l">
            <p class="f-8" style="margin-bottom: 30px;">Prepared by:</p>
            <p class="f-8">
                Signature:
                <span class="underline" style="width: 300px;"></span>
            </p>
            <p class="f-8">
                Name in Print:
                <span class="underline" style="width: 260px; text-transform: uppercase; padding-left: 20px">
                    <span> {{ $cover['name'] }} </span>
                </span>
            </p>
            <p class="f-8">
                Position:
                <span class="underline" style="width: 289px; padding-left: 20px">
                    <span> {{ $cover['position'] }} </span>
                </span>
            </p>
            <p class="f-8">
                Tel. No.:
                <span class="underline" style="width: 115px; padding-left: 20px">
                    <span>{{ $cover['telephone'] }} </span>
                </span>
                Fax No.:
                <span class="underline" style="width: 105px; padding-left: 20px">
                    <span>  </span>
                </span>
            </p>
            <p class="f-8">
                E-Mail Address:
                <span class="underline" style="width: 255px; padding-left: 20px">
                    <span> {{ $cover['email'] }} </span>
                </span>
            </p>
        </div>
        <div class="col-2 t-l" style="padding-left: 150px;">
            <p class="f-8">Scope</p>
            <p class="f-8">[ &nbsp;&nbsp;&nbsp; ] &nbsp;&nbsp;&nbsp; Department-Wide</p>
            <p class="f-8">[ &nbsp;&nbsp;&nbsp; ] &nbsp;&nbsp;&nbsp; Department - Central Office/Head Office</p>
            <div class="indent-50">
                <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] Central office only</p>
                <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] With Regional Offices/Field Offices</p>
                <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] With Bureaus</p>
            </div>
            <p class="f-8">[ &nbsp;&nbsp;&nbsp; ] &nbsp;&nbsp;&nbsp; Agency-Wide</p>
            <div class="indent-50">
                <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] Central office only</p>
                <p class="f-8 m-0">[ &nbsp;&nbsp;&nbsp; ] With Regional Offices/Field Offices</p>
            </div>
        </div>
    </div>
    <div class="t-c">
        <p class="f-8">APPROVED BY:</p>
        <p class="m-0 f-10" style="margin-top: 25px; margin-bottom: 2px; text-transform: uppercase"> {{ $cover['agency_head'] }} </p>
        <hr style="margin:auto; width: 200px;">
        <p class="m-0 f-8">Name & Signature of Agency Head</p>
    </div>
</div>