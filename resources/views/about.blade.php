@extends('layouts.app')
@section('title', 'About')
@section('content')
<div class="page-heading"><p class="eyebrow">ABOUT THIS PROJECT</p><h1>Your store, organized.</h1><p>A simple workspace for customer and team directories.</p></div><section class="panel prose"><h2>Account management</h2><p>POS Foundations keeps customer contact information and store usernames in one place. Once logged in, you can browse, create, view, edit, and delete directory records.</p><h2>Recognizable profiles</h2><p>Team profiles support JPEG, PNG, and WebP pictures up to 2 MB. Each picture is prepared as a square thumbnail. Profiles without a picture display a placeholder.</p><h2>Protected access</h2><p>Register a login account, then sign in to open the customer and user directories. Logging out closes access to management pages.</p><p>Prepared by {{ config('pos.student_name') }}@if(config('pos.section')) · {{ config('pos.section') }}@endif · IT0049 TFA8.</p></section>
@endsection
