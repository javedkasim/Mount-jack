@section('title') Refund Policy @endsection
@section('keywords') Refund Policy keywords @endsection
@section('description') Refund Policy Description @endsection
@section('canonical') Refund Policy canonical @endsection
@extends('component.layout')
@section('content')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>

    <link rel="stylesheet" href="{{ asset('public/front/css/refund.css') }}">


    <section class="refund-container">
        <img src="{{asset('public/front/img/refund.jpeg')}}" class="banner" alt="Refund Policy">

        <h1>Refund Policy</h1>
        <p>At Mount Jack, we strive to ensure that every customer is satisfied with their purchase of t-shirts through our
            online and offline stores. If you are not completely happy with your order, you may request a refund within 7
            days of receiving the product. To be eligible for a refund, the item must be unused, unworn, unwashed, and
            returned in its original condition with all tags and packaging intact. Any products that show signs of wear,
            damage, or alteration will not qualify for a refund.</p>

        <p>To initiate a refund, customers must contact our support team with their order details and reason for return.
            Once the request is approved, the product must be shipped back to us at the provided return address. Please note
            that shipping charges are non-refundable, and customers may be responsible for return shipping costs unless the
            item received was defective or incorrect.
        </p>

        <p>After we receive and inspect the returned product, we will notify you regarding the status of your refund. If
            approved, the refund will be processed within 5–10 business days and credited back to the original payment
            method. In case of cash on delivery (COD) orders, refunds will be issued via bank transfer or store credit,
            based on customer preference.</p>

        <p>Certain items may not be eligible for refunds, including products purchased on clearance, during special
            promotions, or marked as non-returnable at the time of purchase. Mount Jack reserves the right to modify or
            update this refund policy at any time without prior notice.</p>

    </section>
<br><br>
@endsection