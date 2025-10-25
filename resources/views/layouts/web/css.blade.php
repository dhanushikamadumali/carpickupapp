<link href="{{asset('assets/img/kaiadmin/favicon.png')}}" rel="shortcut icon" type="image/png">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-notify@1.0.4/dist/simple-notify.css" />
<link href="{{asset('account/img/logos/logo.png')}}" rel="shortcut icon" type="image/png">
<link href="{{asset('account/css/theme-1.min.css')}}" rel="stylesheet">
<link href="{{asset('account/css/theme-2.min.css')}}" rel="stylesheet">
<link href="{{asset('account/css/theme-3.min.css')}}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="sweetalert2.min.css">
  {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous"> --}}
<style>
        .headingtitle{
            font-size:30px;
            font-weight:bold;
        }
        .bookingheadingtitle{
            font-size:30px;
            font-weight:bold;
        }
        .cardtitle{
            font-size:1rem;
            font-weight:600;
        }
        .navbarlink{
            margin-left:380px;
        }
     @media (max-width: 1024px) {
        .nav-link.active span {
            color: #EBC51E; /* Set the color you want for mobile view */
        }
         .navbarlink{
            margin-left:0px;
        }
         .header-navbar .navbar .nav-link{
            font-size:20px;
        }

     }
       /* Media query for mobile view (up to 768px) */
    @media (max-width: 768px) {
        .nav-link.active span {
            color: #EBC51E; /* Set the color you want for mobile view */
        }
        .navbarlink {
            margin-left: 0; /* Remove margin on mobile view */
        }
        .header-navbar .navbar .nav-link{
            font-size:20px;
        }
    }
    /* Default styles for .bookingbtn */
    .bookingbtn {
        font-size: 12px; /* Default font size */
        border-radius: 30px;
        border-top-right-radius: 0;
        transition: 0.5s;
    }

    #toggleButton {
        display: none;
    }
    /* Desktop view: show both divs */
      @media (min-width: 769px) {
        #viewDiv, #hideDiv {
          display: block !important;
        }
    }
      /* Mobile view: only show the button initially, and one div at a time */
      @media (max-width: 768px) {
        #toggleButton {
          display: inline-flex;
        }

        #viewDiv, #hideDiv {
          display: none;
        }

        #viewDiv.active, #hideDiv.active {
          display: block;
        }
      }


     #form_view1 {
        display: none;
    }
    .mobilebtnrow{
        display:none;
    }
    #drop{
        display:none;
    }
    /* Show Form View button only on mobile */
    @media (max-width: 768px) {
        #form_view {
            display: block; /* Show on mobile */
        }
        .btntext{
            display:block;
        }
        .mobilebtnrow{
            display:block;
        }
        .defultbtn{
            display:none;
        }
         #drop{
            display:block;
        }
        /* Default hidden on mobile */
        #terminalview {
            display: block;
        }

        #booking_detailsform {
            display: none; /* Hide the booking form by default */
            margin-bottom:0px;
        }
         #form_view1 {
            display: block; /* Show on mobile */
        }
    }
    @media (min-width: 1200px) {
         /*home page booking form*/
         .bookingform{
        margin-bottom:0;
        margin-right:0;
         }
    }
    /* navbar font size*/

    /*navbar booking btn */
    {{-- .bookingbtn{
        font-size:12px;
        border-radius:30px;
        border-top-right-radius:0;
        transition:0.5s;

    } --}}
    .bookingbtn:hover{
        border-top-right-radius:30px;
        background-color:white;
        color:#fff;
    }
   .crouselheding1{
        animation:bottomIn 1s ease-in-out forwards;
        animation-delay: 0.2s;
        opacity:0;

   }
    .crouselheding2{
        font-weight:bold;
        animation:bottomIn 1.4s ease-in-out forwards;
        animation-delay: 0.2s;
        opacity:0;
    }
    .crouselheding3{
        font-weight:bold;
        animation:bottomIn 2s ease-in-out forwards;
        animation-delay: 0.2s;
        opacity:0;
    }
    .bookingform{
        animation:zoomIn 1.4s ease-in-out forwards;
        animation-delay:0.2s;
        opacity:0;
    }

    @keyframes leftIn{

         from {
            transform:translateX(-1000px);
        }
        to{
            transform:translateX(0);
            opacity:1;
        }
    }
     @keyframes rightIn{

         from {
            transform:translateX(1000px);
        }
        to{
            transform:translateX(0);
            opacity:1;
        }
    }
    @keyframes bottomIn{
        from {
            transform:translateY(500px);
        }
        to{
            transform:translateY(0);
            opacity:1;
        }
    }
    @keyframes zoomIn{
        from {
            transform:scale(0);
        }
        to{
            transform:scale(1);
            opacity:1;
        }
    }

    @keyframes flyAround {
        0% {
            transform: translate(-100%, 50%); /* Start at the bottom-left corner */
        }
        100% {
            transform: translate(100%, -100%); /* End at the top-right corner */
        }
    }

    .plain {
         animation: flyAround 10s linear infinite;
    }
    .cloud1 {
        position: absolute;
        top: 25rem;
        left: 0.5rem;
        animation: cloudMove 8s ease-in-out infinite;
    }

    @keyframes cloudMove {
        0% {
            transform: translateX(100vw); /* Start from the far right */
        }
        100% {
            transform: translateX(-100vw); /* Move to the far left */
        }
    }

    .cloud2 {
        position: absolute;
        top: 25rem;
        left: 0.5rem;
        animation: cloudMove2 8s ease-in-out infinite;
    }

    @keyframes cloudMove2 {
          0% {
            transform: translateX(100vw); /* Start from the far right */
        }
        100% {
            transform: translateX(-100vw); /* Move to the far left */
        }
    }

    .howitwork{
        animation: zoomIn 2s ease-in-out forwards;
        animation-timeline:view();
        animation-range: cover 25% cover 40%;
    }

    .headingtitle{
        animation: leftIn 2s ease-in-out forwards;

        animation-range: cover 25% cover 40%;
    }
    .sub-title{
         animation: rightIn 1s ease-in-out forwards;
        animation-range: cover 25% cover 40%;
    }

    .howitworktext{
        position:relative;
        transition:all 1s ease-in-out;
    }

   .descriptionpara{
    animation: rightIn 1s ease-in-out forwards;
   }

    /* Change the Bootstrap collapse arrow color to white */
    .accordion-button.collapsed::after {
        filter: brightness(0) invert(1); /* Makes the arrow white */
    }
    .accordion-button::after {
        filter: brightness(0) invert(1); /* Keeps it white for both collapsed and expanded states */
    }
    .navbar-nav .nav-item .nav-link.active {
         color: white;             /* Text color */

    }
    @media (max-width: 768px) {
        .bookingtitle{
            display: none;
        }
    }
     @media (min-width: 768px) {
        .choose-terminal{
            margin-left: 100px;
        }
    }

     .undelinetitle {
        position: relative;
        font-size: 24px; /* Adjust font size as needed */
        display: inline-block;
      }

      .undelinetitle::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -2px; /* Adjust position below the text */
        width: 100%;
        height: 5px; /* Adjust thickness of the underline */
        background: linear-gradient(to right, #ff7e5f, #feb47b); /* Define your gradient colors */
        transform-origin: left;
        transform: scaleX(1);
        transition: transform 0.3s ease;
        border-radius: 10px; /* Rounds both left and right ends */
      }

      .undelinetitle:hover::after {
        transform: scaleX(1.2); /* Add hover effect if desired */
      }


    @media (max-width: 768px) {
        /* Styles for mobile view */
         .header-topbar {
            padding-top: 28px;
            padding-bottom: 28px;
            text-align:center;
        }

    }

    /* Default (desktop) styles */
    .navbar-brand-logo {
        width: 200px;
        height: 70px;
    }

    /* Mobile-specific styles */
    @media (max-width: 768px) {
        .navbar-brand-logo {
            width: 170px;
            height: 50px;
        }
    }
    /* Extra small devices (if needed) */
    @media (max-width: 576px) {
        .navbar-brand-logo {
            width: 140px;
            height: 50px;
        }
    }


    /* Style for modal header with background image */
    .modal-header {
      background-image: url('{{asset('account/img/welcomeimg.jpg')}}'); /* Replace with your image URL */
      background-size: cover;
      background-position: center;
      color: white;
    }

    .modal-title {
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); /* Optional: for better readability */
    }

    /* Additional styling for the modal body */
    .modal-body {
      font-size: 16px;
    }
     .webview {
        display: block;
      }
      .mobileview {
        display: none;
      }

      /* For smaller screens (max-width: 768px) */
      @media (max-width: 768px) {
        .webview {
          display: none;
        }
        .mobileview {
          display: block;
        }
      }
    /* For the parking from date */
    input#parking_from_date:invalid+span::after {
        content: "Start Date";
        position: absolute;
        left: 50px;
        top: 10px;
        color: gray; /* You can change this */


        /* For mobile devices (max-width: 767px) */
        @media (max-width: 767px) {
             left: 20px;
        }
        /* For very small devices (max-width: 480px) */
        @media (max-width: 480px) {
             left: 20px;
        }
        /* For ultra-small devices (max-width: 320px) */
        @media (max-width: 320px) {
             left: 20px;
        }


    }
    /* For the parking till date */
    input#parking_till_date:invalid+span::after {
        content: "Return Date";
        position: absolute;
        left: 50px;
        top: 10px;
        color: gray; /* You can change this */

        /* For mobile devices (max-width: 767px) */
        @media (max-width: 767px) {
             left: 20px;
        }
        /* For very small devices (max-width: 480px) */
        @media (max-width: 480px) {
             left: 20px;
        }
        /* For ultra-small devices (max-width: 320px) */
        @media (max-width: 320px) {
             left: 20px;
        }

    }
     /* For the parking from date */
    input#flight_departure_date:invalid+span::after {
        content: "flight departure date";
        position: absolute;
        left: 50px;
        top: 10px;
        color: gray; /* You can change this */


        /* For mobile devices (max-width: 767px) */
        @media (max-width: 767px) {
             left: 20px;
        }
        /* For very small devices (max-width: 480px) */
        @media (max-width: 480px) {
             left: 20px;
        }
        /* For ultra-small devices (max-width: 320px) */
        @media (max-width: 320px) {
             left: 20px;
        }


    }
    /* For the parking till date */
    input#flight_arrival_date:invalid+span::after {
        content: "flight arrival date";
        position: absolute;
        left: 50px;
        top: 10px;
        color: gray; /* You can change this */

        /* For mobile devices (max-width: 767px) */
        @media (max-width: 767px) {
             left: 20px;
        }
        /* For very small devices (max-width: 480px) */
        @media (max-width: 480px) {
             left: 20px;
        }
        /* For ultra-small devices (max-width: 320px) */
        @media (max-width: 320px) {
             left: 20px;
        }

    }
    /* Hide the content when the input is focused and invalid */
    input[type="date"]:focus:invalid+span::after {
        display: none;
    }
    /* Make the placeholder text transparent when the field is not focused */
    input:not(:focus):invalid {
        color: transparent;
    }
    /* Label styling */
    label.wrapper {
        position: relative;
        padding-left: 20px; /* Adjust if needed to make space for the label */
        width: 290px;
        margin-left: -20px;
    }
    /* For mobile devices (max-width: 767px) */
    @media (max-width: 767px) {
        label.wrapper {
            width: 100%; /* Make label take full width on mobile */
            margin-left: 0; /* Reset margin */
            padding-left: 10px; /* Adjust padding for mobile */
        }
    }
    /* For very small devices (max-width: 480px) */
    @media (max-width: 480px) {
        label.wrapper {
            width: 100%; /* Ensure full width on small screens */
            margin-left: 0; /* Reset margin */
            padding-left: 5px; /* Further adjust padding on small devices */
        }
    }
    /* For ultra-small devices (max-width: 320px) */
    @media (max-width: 320px) {
        label.wrapper {
            width: 100%; /* Full width for smallest screens */
            margin-left: 0; /* Reset margin */
            padding-left: 3px; /* Reduce padding for very small screens */
        }
    }
    /* Label styling */
    label.bookingwrapper {
        position: relative;
        padding-left: 20px; /* Adjust if needed to make space for the label */
        width: 550px;
        margin-left: -20px;
    }
     /* For mobile devices (max-width: 767px) */
    @media (max-width: 767px) {
        label.bookingwrapper {
            width: 100%; /* Make label take full width on mobile */
            margin-left: 0; /* Reset margin */
            padding-left: 10px; /* Adjust padding for mobile */
        }
    }
    /* For very small devices (max-width: 480px) */
    @media (max-width: 480px) {
        label.bookingwrapper {
            width: 100%; /* Ensure full width on small screens */
            margin-left: 0; /* Reset margin */
            padding-left: 5px; /* Further adjust padding on small devices */
        }
    }
    /* For ultra-small devices (max-width: 320px) */
    @media (max-width: 320px) {
        label.bookingwrapper {
            width: 100%; /* Full width for smallest screens */
            margin-left: 0; /* Reset margin */
            padding-left: 3px; /* Reduce padding for very small screens */
        }
    }

    .plusiconhome_page{
        background-color:white;
       
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            border-radius: 50%;
            transition: 0.25s ease-in-out;
            border-width: 0px;
            border-style: initial;
            border-color: initial;
            border-image: initial;
        
    }
      .plusiconcheckout_page{
        background-color:#f5f5f0;
       
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            border-radius: 50%;
            transition: 0.25s ease-in-out;
            border-width: 0px;
            border-style: initial;
            border-color: initial;
            border-image: initial;
        
    }
    .plusiconcheckout_page {
        background-color: #f2f2f2;
        color: #000;
        border: none;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        margin: 0 5px;
        font-weight: bold;
      }

    

    .vehicle-card {
      border: 2px solid transparent;
      border-radius: 12px;
      transition: all 0.3s ease-in-out;
      cursor: pointer;
      background-color: #fff;
    }

    .vehicle-card.selected {
      border: 2px solid #ccc; /* light gray border */
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* subtle shadow */
    }

    .vehicle-card.disabled {
      opacity: 0.5;
      pointer-events: none;
    }
  
     
      .info-bar {
        display: flex;
        align-items: center;
       
        padding: 8px 16px;
        background-color: white;
        font-family: Arial, sans-serif;
        font-size: 1.2rem;
        color: #000;
        gap: 16px;
      }

      .info-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: bold;
      }

      .info-divider {
        height: 24px;
        width: 1px;
        background-color: #ccc;
      }

     .price-container {
        background-color: transparent;
        transition: background-color 0.3s ease;
        padding:10px;
    }

    .price-container:hover {
        background-color: #a9a9a9; /* or any color you want to appear on hover */
        
    }
    .bg-custom-gray {
    background-color: black;
    }

    .navbarlink .nav-link:hover span {
        color: var(--bs-secondary) !important;
    }

    .selected-card {
        border: 2px solid #007bff;
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
    }
     #booking:hover span,
    #booking:focus span,
    #booking:active span {
        color: #fff !important;
    }

    /* Optional: Keep icon color unchanged or adjust if needed */
    #booking:hover i,
    #booking:focus i,
    #booking:active i {
        color: #fff; /* Or set to black if you want the icon to be black too */
    }

    /* Optional: change background to gray as per your previous request */
    #booking:hover,
    #booking:focus,
    #booking:active {
        background-color: gray !important;
        border-color: gray !important;
    }
    
     #loginsignupbtn:hover span,
    #loginsignupbtn:focus span,
    #loginsignupbtn:active span {
        color: #fff !important;
    }

    /* Optional: Keep icon color unchanged or adjust if needed */
    #loginsignupbtn:hover i,
    #loginsignupbtn:focus i,
    #loginsignupbtn:active i {
        color: #fff; /* Or set to black if you want the icon to be black too */
    }

    /* Optional: change background to gray as per your previous request */
    #loginsignupbtn:hover,
    #loginsignupbtn:focus,
    #loginsignupbtn:active {
        background-color: gray !important;
        border-color: gray !important;
    }
   


     #btnSubmit:hover span,
     #btnSubmit:focus span,
    #btnSubmit:active span {
        color: #fff!important;
    }

    /* Optional: Keep icon color unchanged or adjust if needed */
    #btnSubmit:hover i,
     #btnSubmit:focus i,
         #btnSubmit:active i {
        color: #fff; /* Or set to black if you want the icon to be black too */
    }

    /* Optional: change background to gray as per your previous request */
     #btnSubmit:hover,
     #btnSubmit:focus,
         #btnSubmit:active {
        background-color: gray !important;
        border-color: gray !important;
    }

    .nav-link {
        transition: background-color 0.3s ease;
    }

    .nav-link:hover,
    .nav-link:focus,
    .nav-link:active,
    .nav-link.active {
     
        color: #999966	 !important;    /* make text black */
        border-radius: 5px;
    }

    .accordion-button:not(.collapsed) {
        background-color: #f0f0f0; /* light gray background when open */
        color: #000;
    }

    .accordion-button:focus {
        box-shadow: none;
    }

    /* Default button style */
    #booknow {
        background-color: white;
        border-color: white;
        color: black !important;
    }

    /* Default span and icon color */
    #booknow span,
    #booknow i {
        color: black !important;
    }

    /* Hover, focus, active state */
    #booknow:hover,
    #booknow:focus,
    #booknow:active {
        background-color: #ebebe0 !important; /* darker gray */
        border-color: #ebebe0 !important;
        color: black !important;
    }

    /* Hover, focus, active span and icon text color */
    #booknow:hover span,
    #booknow:focus span,
    #booknow:active span,
    #booknow:hover i,
    #booknow:focus i,
    #booknow:active i {
        color: black !important;
    }

    .footer-link a {
        color: white; /* default color */
        text-decoration: none; /* optional */
        transition: color 0.3s;
    }

    .footer-link a:hover,
    .footer-link a:active {
        color: gray; /* on hover or click */
    }
</style>
