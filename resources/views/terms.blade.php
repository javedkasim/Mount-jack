@section('title') Terms & Condition @endsection
@section('keywords') Terms & Condition Keywords @endsection
@section('description') Terms & Condition Description @endsection
@section('canonical') Terms & Condition canonical @endsection
@extends('component.layout')
@section('content')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>

    <link rel="stylesheet" href="{{ asset('public/front/css/terms.css') }}">

    <section class="terms-container">
        <img src="{{asset('public/front/img/terms.jpeg')}}" class="banner" alt="Terms & Conditions">

        <h1>Terms and Conditions</h1>
        <p>Welcome to our e-commerce platform. By accessing or using our website, you agree to comply with and be bound by
            these Terms and Conditions. These terms govern your use of our website and the purchase of products, including
            T-shirts, both online and offline. If you do not agree with any part of these terms, please do not use our
            services.</p>

        <h2>Products and Services</h2>
        <p>We specialize in selling T-shirts through our online platform and offline stores. We strive to ensure that all
            product descriptions, images, and prices are accurate. However, we do not guarantee that all information is
            error-free, complete, or current. We reserve the right to modify or discontinue products without prior notice.
        </p>

        <h2>Pricing and Payments</h2>
        <p>All prices listed on the website are subject to change without notice. Payments must be made in full at the time
            of purchase using the available payment methods. We are not responsible for any additional charges imposed by
            your bank or payment provider.</p>

        <h2>Orders and Acceptance</h2>
        <p>When you place an order, it is considered an offer to purchase a product. We reserve the right to accept or
            reject any order at our discretion. Once your order is confirmed, you will receive a notification via email or
            SMS.</p>

        <h2>Shipping and Delivery</h2>
        <p>We aim to deliver products within the estimated delivery time. However, delays may occur due to unforeseen
            circumstances such as logistics issues or natural events. We are not liable for delays beyond our control.</p>

        <h2>Returns and Refunds</h2>
        <p>Customers may request returns or exchanges within a specified period if the product is defective or incorrect.
            Items must be unused, in original condition, and with tags intact. Refunds will be processed according to our
            refund policy after inspection of the returned item.</p>

        <h2>User Responsibilities</h2>
        <p>By using our website, you agree to provide accurate and complete information. You must not misuse the platform,
            engage in fraudulent activities, or attempt to disrupt website operations.</p>

        <h2>Intellectual Property</h2>
        <p>All content on this website, including logos, images, text, and designs, is the property of the company and
            protected by intellectual property laws. Unauthorized use or reproduction is strictly prohibited.</p>

        <h2>Limitation of Liability</h2>
        <p>We are not liable for any indirect, incidental, or consequential damages arising from the use of our website or
            products. Our liability is limited to the amount paid for the purchased product.</p>

        <h3>Privacy Policy</h3>
        <p>Your personal information is handled in accordance with our Privacy Policy. We are committed to protecting your
            data and ensuring its security.</p>

        <h3>Changes to Terms</h3>
        <p>We reserve the right to update or modify these Terms and Conditions at any time without prior notice. Continued
            use of the website after changes indicates your acceptance of the updated terms.</p>

        <h3>Governing Law</h3>
        <p>These Terms and Conditions are governed by the laws of the applicable jurisdiction. Any disputes will be subject
            to the exclusive jurisdiction of the courts in that region.</p>

    </section>
<br><br>
@endsection