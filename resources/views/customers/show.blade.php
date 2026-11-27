@extends('layouts.app')
@section('title', 'Customer Details')
@section('content')
<a class="text-link" href="{{ route('customers.index', [], false) }}">← Back to customers</a><div class="page-heading detail-heading"><p class="eyebrow">CUSTOMER #{{ $customer->id }}</p><h1>{{ $customer->full_name }}</h1></div><section class="panel prose"><dl class="details"><div><dt>Email</dt><dd>{{ $customer->email }}</dd></div><div><dt>Phone</dt><dd>{{ $customer->phone ?? 'Not provided' }}</dd></div></dl><div class="actions"><a class="button button-primary" href="{{ route('customers.edit', $customer, false) }}">Edit Customer</a><form method="POST" action="{{ route('customers.destroy', $customer, false) }}" data-confirm="Delete this customer? This action cannot be undone.">@csrf @method('DELETE')<button class="button button-secondary danger" type="submit">Delete Customer</button></form></div></section>
@endsection
