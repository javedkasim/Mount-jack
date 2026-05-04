@extends('component.layout')
@section('content')
  <link rel="stylesheet" href="{{ asset('public/front/css/contact-new.css') }}">


  <section class="contact_wrapper">
    <div class="contact_info">
      <h1 class="title">
        Contact Info
      </h1>

      <ul class="icons_wrapp">
        <li>
          <div class="icon">
            <i class="fa-solid fa-location-dot" style="font-size:20px"></i>
          </div>
          <div class="text">
            No.63, MhavishnuNagar, Near FCI Godown,Angerplayam Road, Tirupur, 641602
          </div>
        </li>
        <li>
          <div class="icon">
           <a href="mailto:support@mountjack.com" style="color:white; text-decoration:none">
            <i class="fa-regular fa-envelope" style="font-size:20px"></i></a>
          </div>
          <div class="text">
            <a href="mailto:support@mountjack.com" style="color:white; text-decoration:none">support@mountjack.com</a>
          </div>
        </li>
        <li>
          <div class="icon">
            <a href="tel:+91-96299-92434" style="color:white; text-decoration:none">
            <i class="fa-solid fa-phone" style="font-size:20px"></i></a>
          </div>
          <div class="text">
            <a href="tel:+91-96299-92434" style="color:white; text-decoration:none">+91-96299-92434</a> 
          </div>
        </li>
      </ul>

      <ul class="soci_wrap">
        <li>
          <a href="#">
            <i class="fa-brands fa-facebook" style="font-size: 27px;"></i>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fa-brands fa-instagram" style="font-size: 27px;"></i>

          </a>
        </li>
        <li>
          <a href="#">
            <i class="fa-brands fa-whatsapp" style="font-size:27px;"></i>

          </a>
        </li>
        <li>
          <a href="#">
            <i class="fa-brands fa-youtube" style="font-size:27px"></i>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fa-brands fa-linkedin" style="font-size: 27px;"></i>

          </a>
        </li>
      </ul>
    </div>

    <div class="contact_msg">
      <h2 class="title">
        Send a Message
      </h2>

      <div class="form_fild">
        <div class="input_group w_50">
          <input type="text" class="input" required />
          <label class="placeholder">First Name</label>
        </div>

        <div class="input_group w_50">
          <input type="text" class="input" required />
          <label class="placeholder">Last Name</label>
        </div>

        <div class="input_group w_50">
          <input type="text" class="input" required />
          <label class="placeholder">Email Address</label>
        </div>

        <div class="input_group w_50">
          <input type="tel" class="input" required />
          <label class="placeholder">Mobile Number</label>
        </div>

        <div class="input_group w_100">
          <textarea class="input input_textarea " rows="6" required></textarea>
          <label class="placeholder textarea">Write your message here...</label>
        </div>

        <div class="input_group">
          <input type="submit" class="btn" value="Send" />
        </div>

      </div>

    </div>

  </section>

  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3914.675443900055!2d77.33103197481046!3d11.137531789034025!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba907001b251b05%3A0x38fcb026fecd8e75!2sSDS%20EXPORTS%20MOUNT%20JACK!5e0!3m2!1sen!2sin!4v1776148384395!5m2!1sen!2sin"
    width="100%" height="450" style="border:0; border-radius: 10px" allowfullscreen="" loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"></iframe>

  <script src="https://kit.fontawesome.com/225391780a.js" crossorigin="anonymous"></script>


@endsection