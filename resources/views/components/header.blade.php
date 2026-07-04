<header>
    <div class="container header-top d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
      <button class="donate-btn">News & Updates</button>
      </div>
      <div class="flex-grow-1 mx-3">
        <div class="marquee-box d-flex align-items-center">
          <marquee behavior="scroll" direction="left">
           {{$ctmessage}}
          </marquee>
        </div>
      </div>
      <div class="d-flex align-items-center">
        <a href="tel:+919455588709" class="text-white fw-semibold me-3">
        <i class="fa-solid fa-phone"></i> +91 9455588709
        </a>
      </div>
    </div>
   
    <div class="layer bg-white">
     <div class="container d-flex align-items-center justify-content-between py-2">
      <div class="logo d-flex align-items-center">
        <img src="/assets/imgs/logo.webp" alt="Main Logo">
        <p class="logo-tagline">
          Zenial Urban and Rural Development Society
        </p>
      </div>
      <div>
        <button class="donate-btn">Donate Us</button>
      </div>
      </div>
    </div>
 
    <div class="layer-2">
    <div class="container">
    <nav class="navbar navbar-expand-lg d-flex align-items-center justify-content-center">
      <div class="maincontainer">
        <div class="d-flex align-items-center justify-content-center" id="navbarNav">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('about')}}">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('whatwedo')}}">What We Do</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('gallery')}}">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('blog')}}">News & Articles</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Careers</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contact Us</a></li>
          </ul>
        </div>
      </div>
    </nav>
    </div>
    </div>
  </header>
