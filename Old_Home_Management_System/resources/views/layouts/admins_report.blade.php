@extends('layouts.header_footer')

@section('title', Admins Report)

@section('content')
<div class="card">
    <form action="/admins_report" method="GET" id="adminsReportForm" >
        @csrf

        
    </form>
</div>
@endsection