@extends('templates.front.main')
@section('customcss')
<link rel="stylesheet" href="/assets/css/front/home.css">

@endsection

@section('body')

<section class="herosection desktop-hero-section p-0">
    @foreach($homepage as $homepage)
    <div class="main-container">
     <div class="hero-section-slider left-big-banner">
        @if($homepage->slide1)
        <div class="for-desktop-slides">
            <img src="/home/{{$homepage->slide1}}" alt="{{$homepage->slide1}}"
                width="100%">
        </div>
        @endif
        @if($homepage->slide2)
        <div class="for-desktop-slides">
            <img src="/home/{{$homepage->slide2}}" alt="{{$homepage->slide2}}"
                width="100%">
        </div>
        @endif
        @if($homepage->slide3)
        <div class="for-desktop-slides">
            <img src="/home/{{$homepage->slide3}}" alt="{{$homepage->slide1}}"
                width="100%">
        </div>
        @endif
        @if($homepage->slide4)
        <div class="for-desktop-slides">
            <img src="/home/{{$homepage->slide4}}" alt="{{$homepage->slide2}}"
                width="100%">
        </div>
        @endif
        @if($homepage->slide5)
        <div class="for-desktop-slides">
            <img src="/home/{{$homepage->slide5}}" alt="{{$homepage->slide1}}"
                width="100%">
        </div>
        @endif
        @if($homepage->slide6)
        <div class="for-desktop-slides">
            <img src="/home/{{$homepage->slide6}}" alt="{{$homepage->slide2}}"
                width="100%">
        </div>
        @endif
        
    </div>
    </div>
    @endforeach
</section>
<hr class="linehr">

<section class="herosection mt-4 mobile-hero-section">
    <div class="container-fluid px-2 px-md-5">
        <div class="row">
            <div class="col-12 col-md-8">
    @foreach($mbhomepage1 as $mbhomepage)
    <div class="main-container" style="margin-top:-5px">
    <div class="hero-section-slider-mb">
        @if($mbhomepage->mbslide1)
        <div class="for-mb-slides">
            <img src="/home/{{$mbhomepage->mbslide1}}" alt="{{$mbhomepage->mbslide1}}"
                width="100%">
        </div>
        @endif
        @if($mbhomepage->mbslide2)
        <div class="for-mb-slides">
            <img src="/home/{{$mbhomepage->mbslide2}}" alt="{{$mbhomepage->mbslide2}}"
                width="100%">
        </div>
        @endif
        @if($mbhomepage->mbslide3)
        <div class="for-mb-slides">
            <img src="/home/{{$mbhomepage->mbslide3}}" alt="{{$mbhomepage->mbslide3}}"
                width="100%">
        </div>
        @endif
        @if($mbhomepage->mbslide4)
        <div class="for-mb-slides">
            <img src="/home/{{$mbhomepage->mbslide4}}" alt="{{$mbhomepage->mbslide4}}"
                width="100%">
        </div>
        @endif
        @if($mbhomepage->mbslid5)
        <div class="for-mb-slides">
            <img src="/home/{{$mbhomepage->mbslide5}}" alt="{{$mbhomepage->mbslide5}}"
                width="100%">
        </div>
        @endif
        @if($mbhomepage->mbslide6)
        <div class="for-mb-slides">
            <img src="/home/{{$mbhomepage->mbslide6}}" alt="{{$mbhomepage->mbslide6}}"
                width="100%">
        </div>
        @endif
        </div>
        </div>
    @endforeach
    </div>
    
    </div>
    </div>
</section>

<section class="bg-layer">
    <img src="/assets/imgs/layer-1.png" alt="" width="100%">
</section>

<!-- <section class="first-section py-5">
    <div class="container">
        <div class="row">
            <h2>We’ve been there for children for over 100 years, and our work continues.</h2>
            <p>Save the Children saves lives and makes every dollar count — 84% of each donation directly supports our mission to help children in need.</p>
            <ul>
                <li>Across the globe, we deliver essential newborn care, screen and treat malnutrition, and work to prevent disease.</li>
                <li>When disaster strikes, Save the Children acts swiftly to meet the unique needs of children and protect their survival.</li>
                <li>We maintain a strong partnership with the U.S. Government, collaborating with multiple administrations to ensure every child has the best possible start in life.</li>
            </ul>
            <p>With your support, we can continue our mission to keep children in India, the U.S., and around the world healthy, educated, and safe — giving every child the chance to thrive and build a brighter future.</p>
        </div>
    </div>
</section> -->


<section class="second-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 d-flex align-items-center justify-content-start">
                <div class="content">
                <h2>Our approach is modeled around bringing change at all levels</h2>
                <p class="mb-2">With your support, we address children’s critical needs by working with parents, teachers, Anganwadi workers, communities, district and state level governments as well as the children themselves.</p>
                <p>We focus on changing behaviours and practices at the grassroots level and influencing public policy at a systemic level – thereby creating an ecosystem where children are made the nation’s priority.</p>
                <a href="javascript:void(0)" class="btn-donate">Donate Now</a>
                </div>
            </div>
            <div class="col-12 col-md-6 d-flex align-items-center justify-content-end">
            <img src="/assets/imgs/1.png" alt="">
            </div>
        </div>
    </div>
</section>

<section class="bg-layer">
    <img src="/assets/imgs/6.webp" alt="" width="100%">
</section>

<section class="slider-section py-5">
  <div class="container py-5">
    <div class="row">
        <div class="col-12 col-md-4 pe-md-3">
            <h2>How would you like to make a difference in children’s lives today?</h2>
            <p>Even the smallest contribution can make a lasting difference in a child’s life. Your generosity helps us bring real and lasting change to children across India!</p>
        </div>
        <div class="col-12 col-md-8">
            <div class="slider-1">
                <div class="ctcards">
                    <div class="imgbox">
                        <img src="/assets/imgs/7.webp" alt="5" width="100%">
                        <p class="head"><b>POORI PADHAI, DESH KI BHALAI</b></p>
                        <p class="para">Help girls complete their education</p>
                    </div>
                </div>
                <div class="ctcards">
                    <div class="imgbox">
                        <img src="/assets/imgs/9.webp" alt="5" width="100%">
                        <p class="head"><b>POORI PADHAI, DESH KI BHALAI</b></p>
                        <p class="para">Help girls complete their education</p>
                    </div>
                </div>
                <div class="ctcards">
                    <div class="imgbox">
                        <img src="/assets/imgs/8.webp" alt="5" width="100%">
                        <p class="head"><b>POORI PADHAI, DESH KI BHALAI</b></p>
                        <p class="para">Help girls complete their education</p>
                    </div>
                </div>
                <div class="ctcards">
                    <div class="imgbox">
                        <img src="/assets/imgs/7.webp" alt="5" width="100%">
                        <p class="head"><b>POORI PADHAI, DESH KI BHALAI</b></p>
                        <p class="para">Help girls complete their education</p>
                    </div>
                </div>
                <div class="ctcards">
                    <div class="imgbox">
                        <img src="/assets/imgs/10.webp" alt="5" width="100%">
                        <p class="head"><b>POORI PADHAI, DESH KI BHALAI</b></p>
                        <p class="para">Help girls complete their education</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</section>

<section class="bg-layer">
    <img src="/assets/imgs/12.jpg" alt="12" width="100%">
</section>

<section class="bg-layer what-we-do-section pb-5">
    <img src="/assets/imgs/layer-1.png" alt="" width="100%">
    <div class="container">
        <div class="row">
            <h2 class="text-center">What We Do</h2>
            <div class="col-12 col-md-3">
                <div class="ctcards">
                    <img src="/assets/imgs/1.gif" alt="1" width="100%">
                    <p class="text-center head"><b>Education</b></p>
                    <p class="text-center">Making sure every child goes to school and completes their education</p>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="ctcards">
                    <img src="/assets/imgs/2.gif" alt="1" width="100%">
                    <p class="text-center head"><b>Health & Nutrition</b></p>
                    <p class="text-center">Expanding access to proper nutrition and quality healthcare for every child</p>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="ctcards">
                    <img src="/assets/imgs/3.gif" alt="1" width="100%">
                    <p class="text-center head"><b>Child Participation</b></p>
                    <p class="text-center">Building an environment where children’s voices are heard and valued</p>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="ctcards">
                    <img src="/assets/imgs/4.gif" alt="1" width="100%">
                    <p class="text-center head"><b>Safety & Protection</b></p>
                    <p class="text-center">Tackling issues such as child labour, child marriage, trafficking, and abuse</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="third-section py-5">
    <div class="container">
        <h2 class="text-center mb-4">This is the impact YOU helped us achieve in 2024-25</h2>
        <div class="row g-4 justify-content-center">
          <div class="col-md-4">
            <div class="stat-card">
              <img src="/assets/imgs/1.webp" alt="children">
              <h3>22,63,435</h3>
              <p>A total of 22,63,435 children have been positively impacted through various initiatives, leading to improved education, health, and protection outcomes across all project areas.</p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="stat-card">
              <img src="/assets/imgs/2.webp" alt="education">
              <h3>95%</h3>
              <p>Children in project areas between the ages of 6–18 years are in school. In the 15–18 age group, the enrolment and retention rate is 18% higher than the national average enrolment status (UDISE+ 2023–24).</p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="stat-card">
              <img src="/assets/imgs/3.webp" alt="nutrition">
              <h3>98%</h3>
              <p>Children in project areas under the age of 5 years are protected from undernourishment. Only 2% of children in these areas are underweight, compared to 32% at the national level (NFHS 5).</p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="stat-card">
              <img src="/assets/imgs/4.webp" alt="child marriage">
              <h3>99%</h3>
              <p>Adolescent girls in project areas between the ages of 11–18 years are protected from child marriage, ensuring their right to education and a safe childhood.</p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="stat-card">
              <img src="/assets/imgs/5.webp" alt="child labour">
              <h3>85%</h3>
              <p>children, in CRY project areas, between the ages of 6–18 years, protected from child labour</p>
            </div>
          </div>

        </div>
    </div>
</section>


<section class="bg-layer">
   <img src="/assets/imgs/1.jpg" alt="1" width="100%">
</section>


<section class="site-section fund-raisers py-5 latest-donations">
    <div class="container">
      <div class="row mb-3 justify-content-center">
        <div class="col-md-8 text-center">
          <h2>Latest Donations</h2>
          <p class="lead">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 col-lg-3 mb-5">
          <div class="person-donate text-center">
            <img src="images/person_1.jpg" alt="Image placeholder" class="img-fluid">
            <div class="donate-info">
              <h3>Jorge Smith</h3>
              <p>Donated <span class="text-success">$252</span> </p><p class="forinfo"><em>for</em> Water Is Life. Clean Water In Urban Area</p>
            </div>
          </div>    
        </div>

        <div class="col-md-6 col-lg-3 mb-5">
          <div class="person-donate text-center">
            <img src="images/person_2.jpg" alt="Image placeholder" class="img-fluid">
            <div class="donate-info">
              <h3>Christine Charles</h3>
              <p>Donated <span class="text-success">$400</span> </p><p class="forinfo"><em>for</em> Children Needs Education</p>
            </div>
          </div>    
        </div>

        <div class="col-md-6 col-lg-3 mb-5">
          <div class="person-donate text-center">
            <img src="images/person_3.jpg" alt="Image placeholder" class="img-fluid">
            <div class="donate-info">
              <h3>Albert Sluyter</h3>
              <p>Donated <span class="text-success">$1,200</span> </p><p class="forinfo"><em>for</em> Need Shelter for Children in Africa</p>
            </div>
          </div>    
        </div>

        <div class="col-md-6 col-lg-3 mb-5">
          <div class="person-donate text-center">
            <img src="images/person_4.jpg" alt="Image placeholder" class="img-fluid">
            <div class="donate-info">
              <h3>Andrew Holloway</h3>
              <p>Donated <span class="text-success">$100</span> </p><p class="forinfo"><em>for</em> Water Is Life. Clean Water In Urban Area</p>
            </div>
          </div>    
        </div>
      </div>
    </div>
</section>

<section class="success-stories featured-section" style="background-image: url('images/bg_3.jpg');">
  <div class="overlay-color-2">
    
    <div class="container">
      <div class="row">

        <div class="col-md-6">
          <img src="images/bg_3.jpg" alt="Image placeholder" class="img-fluid">
        </div>

        <div class="col-md-6 pl-md-5">
          <span class="featured-text d-block mb-2">Success Stories</span>
          <h2>Water Is Life. We Successfuly Provide Clean Water in South East Asia</h2>
          <p class="mb-3">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
          <span class="fund-raised d-block mb-5">We have raised $100,000</span>

          <p><a href="#" class="btn btn-success btn-hover-white py-3 btn-ct px-5">Read The Full Story</a></p>
        </div>
        
      </div>
    </div>

  </div>
</section>

<section class="site-section bg-light latest-news py-5">
    <div class="container pb-5">
      <div class="row">
        <div class="col-md-12 text-center mb-2">
          <h2>Latest News & Articles</h2>
        </div>
      </div>

      <div class="row">
        <div class="col-12 col-sm-6 col-md-6 col-lg-4 mb-4 mb-lg-0">
          <div class="post-entry">
            <a href="#" class="mb-3 img-wrap">
              <img src="images/img_4.jpg" alt="Image placeholder" class="img-fluid">
            </a>
            <h3><a href="#">Be A Volunteer Today</a></h3>
            <span class="date mb-2 d-block text-muted">July 26, 2018</span>
            <p class="info">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p>
            <p><a href="#" class="btn-ct">Read More</a></p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-lg-4 mb-4 mb-lg-0">
          <div class="post-entry">
            <a href="#" class="mb-3 img-wrap">
              <img src="images/img_5.jpg" alt="Image placeholder" class="img-fluid">
            </a>
            <h3><a href="#">You May Save The Life</a></h3>
            <span class="date mb-2 d-block text-muted">July 26, 2018</span>
            <p class="info">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p>
            <p><a href="#" class="btn-ct">Read More</a></p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-lg-4 mb-4 mb-lg-0">
          <div class="post-entry">
            <a href="#" class="mb-3 img-wrap">
              <img src="images/img_6.jpg" alt="Image placeholder" class="img-fluid">
            </a>
            <h3><a href="#">Children That Needs Care</a></h3>
            <span class="date mb-2 d-block text-muted">July 26, 2018</span>
            <p class="info">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p>
            <p><a href="#" class="btn-ct">Read More</a></p>
          </div>
        </div>
      </div>
    </div>
</section>

<section class="bg-layer">
    <img src="/assets/imgs/13.jpg" alt="12" width="100%">
    <!-- <img src="/assets/imgs/layer-1.png" alt="" width="100%"> -->
</section>

<section class="volunteer-section" style="background-image: url('images/bg_2.jpg');">
  <div class="featured-section overlay-color-2">
    
    <div class="container">
      <div class="row">

        <div class="col-md-6 mb-5 mb-md-0">
          <img src="images/bg_2.jpg" alt="Image placeholder" class="img-fluid">
        </div>

        <div class="col-md-6 pl-md-5">

          <div class="form-volunteer">
            
            <h2>Be A Volunteer Today</h2>
            <form action="#" method="post" id="contactform">
              @csrf
              <div class="form-group">
                <input type="text" class="form-control py-2" id="name" placeholder="Enter your name" name="name" autocomplete="off" required>
              </div>
              <div class="form-group">
                <input type="text" class="form-control py-2" id="email" placeholder="Enter your email" name="email" autocomplete="off" required>
              </div>
              <div class="form-group">
                <input type="text" class="form-control py-2" id="phone" name="phone" placeholder="Phone Number" onchange="validphone()" autocomplete="off" required>
                <span id="error" style="color: white;font-weight:bold; font-size: 12px;margin-bottom:20px!important; margin-top: -5px!important;   display: block;"></span>
              </div>
              <div class="form-group">
                <textarea name="v_message" id="" cols="30" rows="3" class="form-control py-2" placeholder="Write your message" name="message" required></textarea>
              </div>
              <div class="form-group">
                <input type="submit" class="btn btn-white px-5 py-2 btn-ct" value="Send">
                <img src="/assets/imgs/spinner.gif" alt="" width="22px" id="CtSpinner">
                <p id="messagehere" class="text-bold text-white">Thank you for your submission.</p>
              </div>
            </form>
          </div>
        </div>
        
      </div>
    </div>

  </div> 
</section>

@endsection

@section('customjs')
<script>
$('.hero-section-slider').slick({
    dots: false,
    arrows: false,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 2000,
    speed: 300,
    slidesToShow: 1,
    slidesToScroll: 1,
    prevArrow: '<button class="slide-arrow prev-arrow"><i class="fa-solid fa-arrow-left"></i></button>',
    nextArrow: '<button class="slide-arrow next-arrow"><i class="fa-solid fa-arrow-right"></i></button>',
    responsive: [{
            breakpoint: 1024,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 3,
                infinite: true,
                dots: true
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
    ]

});
</script>

<script>
$('.hero-section-slider-mb').slick({
    dots: false,
    arrows: false,
    infinite: true,
    speed: 300,
    slidesToShow: 1,
    slidesToScroll: 1,
    prevArrow: '<button class="slide-arrow prev-arrow"><i class="fa-solid fa-arrow-left"></i></button>',
    nextArrow: '<button class="slide-arrow next-arrow"><i class="fa-solid fa-arrow-right"></i></button>',
    responsive: [{
            breakpoint: 1024,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 3,
                infinite: true,
                dots: true
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
    ]

});
</script>


<script>
$('.slider-1').slick({
    dots: false,
    arrows: true,
    infinite: true,
    speed: 300,
    slidesToShow: 2,
    slidesToScroll: 1,
    prevArrow: '<button class="slide-arrow prev-arrow"><i class="fa-solid fa-arrow-left"></i></button>',
    nextArrow: '<button class="slide-arrow next-arrow"><i class="fa-solid fa-arrow-right"></i></button>',
    responsive: [{
            breakpoint: 1024,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1,
                infinite: true,
                dots: true
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
    ]

});
</script>
<script>
function validphone() {
    const phoneInput = document.getElementById('phone');
    const errorSpan = document.getElementById('error');
    const phone = phoneInput.value.trim();

    // Check if input is only digits
    const numberRegex = /^[0-9]+$/;

    // Optional: check phone number length (5 to 15 digits)
    if (!numberRegex.test(phone)) {
        errorSpan.textContent = 'Phone number must contain only digits';
        phoneInput.value = '';
        phoneInput.focus();
    } else if (phone.length < 5 || phone.length > 15) {
        errorSpan.textContent = 'Phone number must be between 5 and 15 digits';
        phoneInput.value = '';
        phoneInput.focus();
    } else {
        errorSpan.textContent = '';
    }
}
</script>

<script>
    $(document).ready(function() {
    $("#contactform").submit(function(event) {
        event.preventDefault();
        document.querySelector("#CtSpinner").style.display="inline-block";

        var formData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "/contact-us",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                if (res == true) {
                    $("#contactform")[0].reset();
                    document.querySelector("#CtSpinner").style.display="none";
                    document.querySelector("#messagehere").style.display="block";
                } else {
                    alert("Error!" + res);
                }
            }
        });
    });
});
</script>

<script src="/assets/js/front/home.js"></script>
@endsection