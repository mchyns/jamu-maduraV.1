@extends('layouts.admin')

@section('title', 'Orders - Jamu Madura Admin')
@section('page-title', 'Orders Management')

@section('content')
    @include('admin.partials.orders-table', ['orders' => [], 'totalOrders' => 24])
@endsection
