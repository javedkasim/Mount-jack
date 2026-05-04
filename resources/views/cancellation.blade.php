@section('title') Cancellation Policy @endsection
@section('keywords') Cancellation Policy keywords @endsection
@section('description') Cancellation Policy Description @endsection
@section('canonical') Cancellation Policy canonical @endsection
@extends('component.layout')
@section('content')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>

    <link rel="stylesheet" href="{{ asset('public/front/css/cancellation.css') }}">

    <section class="cancellation-container">
        <img src="{{asset('public/front/img/cancellation.jpeg')}}" class="banner" alt="Cancellations Policy">
        <h1>Cancellation Policy</h1>
        <p>At Mount Jack, we strive to provide a seamless shopping experience for our customers. We understand that
            sometimes you may need to cancel an order, and we aim to make this process as simple as possible. Orders can be
            cancelled within a limited time frame after placement, provided they have not yet been processed or shipped.
            Once an order is confirmed and moves into the processing stage, it may no longer be eligible for cancellation.
            Customers are encouraged to review their order details carefully before finalizing the purchase to avoid any
            inconvenience.</p>

        <p>If you wish to cancel your order, you must submit a cancellation request through our website or contact our
            customer support team promptly. In case the cancellation is successful, any payment made will be refunded to the
            original method of payment within a reasonable processing period. However, if the order has already been
            dispatched, cancellation requests will not be accepted, and customers may need to follow the return or exchange
            policy instead.
        </p>

        <p>Mount Jack reserves the right to cancel any order at its discretion due to reasons such as product
            unavailability, errors in pricing, or issues related to payment authorization. In such cases, customers will be
            notified immediately, and a full refund will be processed without delay. By placing an order on our platform,
            you agree to abide by the terms outlined in this cancellation policy.</p>

    </section>
<br><br>
@endsection