@extends('templates.front.main')
@section('customcss')
    <link rel="stylesheet" href="/assets/css/front/header.css">
    <link rel="stylesheet" href="/assets/css/front/footer.css">

    <link rel="stylesheet" href="/assets/css/front/home.css">
 

    <link rel="stylesheet" type="text/css" href="/assets/css/front/single-product.css" />
    <style>
        textarea::placeholder {
            color: #0009!important;
            opacity: 1; 
        }

.faq-container {
  width: 100%;
  background: white;
  padding: 20px 30px;
}

.faq-container h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #333;
}

.faq-item {
  border-bottom: 1px solid #ddd;
  padding: 25px 0;
}

.faq-question {
  background: none;
  border: none;
  outline: none;
  width: 100%;
  text-align: left;
  font-size: 18px;
  font-weight: 600;
  cursor: pointer;
  position: relative;
  color: #445c32;
}

.faq-question::after {
  content: '+';
  position: absolute;
  right: 0;
  font-size: 20px;
  transition: transform 0.3s ease;
}

.faq-question.active::after {
  content: '-';
}

.faq-answer {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.3s ease;
}

.faq-answer p {
  margin: 12px 5px 0;
  color: #555;
  line-height: 1.5;
}

</style>
@endsection
@section('body')

<div class="single-product-page">
    <?php
     $valData = '0';
                if (isset($_GET['color'])) {
                    $valData = $_GET['color'];
                    if($valData == 3)
                    {
                        unset($mainimage);
                        $mainimage = $thirdimage;
                    }

                    if($valData == 1)
                    {
                        unset($mainimage);
                        $mainimage = $firstimage;
                    }
                    if($valData == 2)
                    {
                        unset($mainimage);
                        $mainimage = $secondimage;
                    }
                }
    ?>
    <div class="container-fluid pt-4 main-content">
        <form action="" id="singleProduct">
            @csrf
            <input type="hidden" value="{{ $product->slug }}" id="slug">
            <input type="hidden" name="color" value="{{ $valData }}">
            <input type="hidden" name="pid" value="{{ $product->id }}">
            <input type="hidden" name="pimg" value="{{ $product->p_image }}">
            <input type="hidden" name="catname" value="{{ $member->category_name}}">
            <div class="row row-2 mb-3">
                <div class="col-12">
                    <p><a href="#">Home</a> »<a href="#"> Shop » </a><a
                            href="#">{{ $product->p_name }}</a>{{ session('pcolor') }}</p>
                </div>
            </div>
            <div class="row row-2">
                <div class="col-12 col-md-6 order-1 order-md-1 px-2">

                    <div id='lens'></div>

                    <div id='slideshow-items-container'>

                        <img class='slideshow-items active' src='/products/{{ $product->p_image }}' />
                        <img class='slideshow-items' src='/products/{{ $product->p_image_first }}' />
                        <img class='slideshow-items' src='/products/{{ $product->p_image_second }}' />
                    </div>

                    <div id='result'></div>

                    <div class="slider-flex-colum">
                    <img src="/recent-products-thumb/{{ $product->p_image }}" alt="Main Image" id="mainImage"
                        class="slideshow-thumbnails active" width="100%">
                    <img src="/recent-products-thumb/{{ $product->p_image_first }}" alt="Main Image" id="mainImage"
                        class="slideshow-thumbnails" width="100%">
                    <img src="/recent-products-thumb/{{ $product->p_image_second }}" alt="Main Image" id="mainImage"
                        class="slideshow-thumbnails" width="100%">
                    </div>
                </div>

                <div class="col-12 col-md-6 order-3 order-md-3 right-product-information">
                    <h2 class="product-name product-name-2 text-black">{{ $product->p_name }}</h2>
                    <p class="product-category">{{ $member->category_name}}</p>
                    <p class="product-price">₹{{ $member->r_price}}/{{ $member->p_price}} <span>(inclusive of all taxes)</span></p>
                    <h2 class="product-name product-benefits text-black mt-4 mb-2">Benefits</h2>
                    <div class="product-benefits-desc"><p>{!! $product->benefits !!}</p></div> 
                    <div class="imgfeatured d-flex justify-content-between pe-md-4 pt-md-2">
                        <div class="cards">
                            <img src="/products/{{$member->image1}}" alt="{{ $member->image1}}">
                            <p>{{ $member->icon1}}</p>
                        </div>
                        <div class="cards">
                            <img src="/products/{{$member->image2}}" alt="{{ $member->image2}}">
                            <p>{{ $member->icon2}}</p>
                        </div>
                        <div class="cards">
                            <img src="/products/{{$member->image3}}" alt="{{ $member->image3}}">
                            <p>{{ $member->icon3}}</p>
                        </div>
                        <div class="cards">
                            <img src="/products/{{$member->image4}}" alt="{{ $member->image4}}">
                            <p>{{ $member->icon4}}</p>
                        </div>
                    </div>
                    


                    <?php
                        $items = $product->variant;
                        $item = explode(",",$items);
                    ?>
                    <input type="hidden" name="variant" id="variant" value="{{$item[0]}}">
                    @foreach($item as $item)
                     <div class="variant-card allvariants" data-value="{{$item}}" onclick="changevariant(this)">
                      {{$item}}
                      </div>
                    @endforeach

                    <div class="buttons d-flex justify-content-start mt-3 mb-3">
                        <button type="button" class="add-to-card button1 globalbtn globalbtn-2 me-3" id="addtocart"><i
                                class="fa-solid fa-bag-shopping pe-1"></i>
                            Add to Bag</button>
                        <a href="/faq" class="wishlist button2"><i class="fa-solid fa-circle-question pe-1"></i> F.A.Q</a>
                    </div>
                </div>
      
            </div>
        </form>
    </div>
    <!-- <hr class="mt-5"> -->

<section class="additional-info">
  <div class="container-fluid">
  <div class="faq-container">
  
    <div class="faq-item">
      <button class="faq-question">DESCRIPTION</button>
      <div class="faq-answer">
         <div><p>{!! $product->description !!}</p></div> 
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">INGREDIENTS</button>
      <div class="faq-answer">
         <div><p>{!! $product->ingredients !!}</p></div> 
      </div>
    </div>

    <!-- <div class="faq-item">
      <button class="faq-question">BENEFITS</button>
      <div class="faq-answer">
         <div><p>{!! $product->benefits !!}</p></div> 
      </div>
    </div> -->

    <div class="faq-item">
      <button class="faq-question">STORAGE INFO</button>
      <div class="faq-answer">
          <div><p>{!! $product->storageinfo !!}</p></div>    
      </div>
    </div>

    
  </div>
  </div>
</section>

<section class="additional-info">
  <div class="container-fluid">
  <h2 class="additional-heading text-center">FAQs</h2>
  <div class="faq-container">
  
    <div class="faq-item">
      <button class="faq-question">{!! $product->faqheading1 !!}</button>
      <div class="faq-answer">
        <p>{!! $product->faqdesc1 !!}</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">{!! $product->faqheading2 !!}</button>
      <div class="faq-answer">
        <p>{!! $product->faqdesc2 !!}</p>
      </div>
    </div>

    
  </div>
  </div>
</section>
<section class="bg-layer-similar-product">
    <div class="container similar-product">
        <div class="row row-2 mb-3 mt-5">
            <div class="col-12">
                <h2 class="additional-heading text-center">RECOMMENDED</h2>
            </div>
        </div>
      <div class="row row-2">
        @foreach($simproducts->where('category_name', $member->category_name)->take(4) as $simproduct)
        <div class="col-6 col-md-3 mb-4">
        <div class="productcard scard">
                @php
                    $image = json_decode($simproduct->p_image);
                @endphp
                <img src="/products/{{ $product->p_image }}" alt="" width="100%">
                <div class="contents">
                  <div class="heading-price d-block d-md-flex justify-content-between">
                    <p class="title me-2 product-name">{{ $simproduct->p_name }}</p>
                    <p class="title price">₹{{ $simproduct->r_price }}</p>
                  </div>
                  <p class="category">{{ $simproduct->category_name }}</p>
                  <?php
                    $items = $product->variant;
                    $item = explode(",",$items);
                   ?>
                  <select name="" class="variants">
                    @foreach($item as $item)
                    <option value="{{$item}}">{{$item}}</option>
                    @endforeach
                  </select>
                  <a href="/shop/{{ $simproduct->slug }}"><div class="btn-div">Get Now</div></a>
            </div>
        </div>
        </div>
        @endforeach
      </div>
    </div>
</section>
<div id="sidebarpopup" class="container container-sidebar-popup">
    <div id="getformdata"></div>
</div>

<div class="container">
    <h2 class="additional-heading text-center">TOP REVIEWS</h2>
    
    <div class="row">
        @foreach($reviewcal as $reviewcal)
        @if($reviewcal->id == $product->id)
        <?php
        $rating = $reviewcal->avg_rating;
        ?>
        @endif
        @endforeach

        @foreach($allreviews as $allreviews)
        @if($allreviews->productid === $product->id)
        <div class="col-12 col-md-4 py-3 py-md-3">
            <div class="mm-review">
                <div class="profile d-flex">
                    <img src="/assets/imgs/default.png" alt="" width="20px" style="object-fit: contain;">
                    <span class="name ms-2">{{$allreviews->rusername}}</span>
                </div>
                <div class="starrating d-flex align-items-center">
                    <svg width="68" height="30" viewBox="0 0 150 30" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <symbol id="star" viewBox="0 0 24 24">
                                <path
                                    d="M12 .587l3.668 7.433 8.208 1.193-5.938 5.793 1.402 8.187L12 18.897l-7.34 3.866 1.402-8.187-5.938-5.793 8.208-1.193z" />
                            </symbol>
                        </defs>
                        <use href="#star" x="0" y="0" width="30" height="30" @if($rating>0)
                            fill="orange"
                            @else
                            fill="none" stroke="orange" stroke-width="2"
                            @endif
                            />
                            <use href="#star" x="30" y="0" width="30" height="30" @if($rating>1)
                                fill="orange"
                                @else
                                fill="none" stroke="orange" stroke-width="2"
                                @endif
                                />
                                <use href="#star" x="60" y="0" width="30" height="30" @if($rating>2)
                                    fill="orange"
                                    @else
                                    fill="none" stroke="orange" stroke-width="2"
                                    @endif
                                    />
                                    <use href="#star" x="90" y="0" width="30" height="30" @if($rating>3)
                                        fill="orange"
                                        @else
                                        fill="none" stroke="orange" stroke-width="2"
                                        @endif
                                        />
                                        <use href="#star" x="120" y="0" width="30" height="30" @if($rating>4)
                                            fill="orange"
                                            @else
                                            fill="none" stroke="orange" stroke-width="2"
                                            @endif
                                            />

                    </svg> <br>
                    <span class="review-headline" style="font-weight: bold;margin-left: 10px;"> {{$allreviews->headline}}</span>
                </div>

                <div class="des">
                    <p>{{$allreviews->preview}}</p>
                </div>
                <div class="media">
                    @php
                    // Get the file extension
                    $extension = pathinfo($allreviews->mediafile, PATHINFO_EXTENSION);
                    @endphp

                    @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                    <!-- Display Image -->
                    <img src="/review/{{ $allreviews->mediafile }}" alt="{{ $allreviews->mediafile }}"
                        width="300px" class="mt-3">
                    @elseif(in_array($extension, ['mp4', 'ogg', 'webm']))
                    <!-- Display Video -->
                    <video width="320" height="240" controls>
                        <source src="/review/{{ $allreviews->mediafile }}" type="video/{{ $extension }}">
                        Your browser does not support the video tag.
                    </video>
                    @else
                    <!-- If file type is unsupported -->
                    <p></p>
                    @endif
                </div>

            </div>
        </div>

        @endif
        @endforeach
    </div>

</div>
    @if((session()->has('cusername') || session()->has('cemail')) && session()->has('cpassword'))
   
    <div class="container mt-5 review-container" id="writeReviews">
        <h2 style="color:#000;font-weight:bold" class="py-3">Write Review</h2>
        <form action="" id="reviewForm" method="POST">
            @csrf
            <input type="hidden" name="rusername" value="{{ session('cusername') }}" >
            <input type="hidden" name="rpassword" value="{{ session('cpassword') }}">
            <div class="imgbox d-flex align-items-center py-3">
                <img src="/recent-products-thumb/{{ $product->p_image }}" alt="{{ $product->p_image }}" width="40px"
                    style="margin-right:20px">
                <p class="fs-5">{{ $product->p_name }}</p>
                <input type="hidden" name="productid" value="{{ $product->id }}">
            </div>
            <hr>
            <label>Overall rating</label>
            <div class="mb-3" id="star-rating">
                <i class="far fa-star star" data-value="1"></i>
                <i class="far fa-star star" data-value="2"></i>
                <i class="far fa-star star" data-value="3"></i>
                <i class="far fa-star star" data-value="4"></i>
                <i class="far fa-star star" data-value="5"></i>
                <input type="hidden" name="starrating" id="starrating" value="">
            </div>

            <div class="my-4">
                <label for="headline" class="form-label">Add a headline</label>
                <input type="text" class="form-control" name="headline" id="headline"
                    placeholder="What's most important to know?" required>
            </div>

            <div class="mt-5">
                <label class="form-label">Add a photo or video</label>
                <div class="">
                    <input type="file" id="mediaUpload" class="form-control" accept="image/*,video/*" name="mediafile">
                    <br>
                    <img id="preview" src="image.png" class="me-2"
                        style="width: 80px; height: 80px; object-fit: cover; display: none;">
                    <video id="videoPreview" class="me-2" style="width: 80px; height: 80px; display: none;"
                        controls></video>
                    <br>
                </div>
            </div>

            <div class="mb-4">
                <label for="review" class="form-label">Add a written review</label>
                <textarea name="preview" class="form-control" id="review" rows="4"
                    placeholder="What did you like or dislike? What did you use this product for?" required></textarea>
            </div>

            <p class="text-muted">We will notify you via email as soon as your review is processed.</p>

            <button class="btn btn-warning mb-5 mt-3" type="button" id="productReview">Submit</button>
            <img src="/assets/imgs/spinner.gif" alt="" width="26px" id="CtSpinner">
            <p id="messagehere" class="text-success">Thank You for Review.</p>
        </form>
    </div>
    @else
     <div class="container py-5">
        <hr>
        <button class="btn btn-secondary py-2 px-3" onclick="window.location='/dashboard'">Write a Review</button>
     </div>
    @endif
    

    

</div>

<script src="/assets/js/front/productreview.js"></script>

<script>
    $(document).ready(function () {
    let $slideshowItems = $('.slideshow-items'),
        $slideshowThumbnails = $('.slideshow-thumbnails'),
        $lens = $('#lens'),
        $result = $('#result'),
        $activeImg = null,
        cx, cy;

    // Set initial active image
    function init() {
        let $firstSlide = $slideshowItems.first();
        $firstSlide.addClass('active');
        $slideshowThumbnails.first().addClass('active');
        $activeImg = $firstSlide;
        updateZoom();
    }

    // Optimize hover event with "mouseenter"
    $slideshowThumbnails.on('mouseenter', function () {
        changeSlide($(this));
    });

    if ($(window).width() > 768) {
        $(document).on('mousemove', function (e) {
            if (!$activeImg) return;

            let x = e.clientX,
                y = e.clientY,
                imgOffset = $activeImg.offset(),
                imgWidth = $activeImg.outerWidth(),
                imgHeight = $activeImg.outerHeight();

            if (x > imgOffset.left && x < imgOffset.left + imgWidth &&
                y > imgOffset.top && y < imgOffset.top + imgHeight) {
                $lens.show();
                $result.show();
                updateZoom();
                moveLens(e);
            } else {
                $lens.hide();
                $result.hide();
            }
        });

        function updateZoom() {
            if (!$activeImg) return;

            let imgWidth = $activeImg.innerWidth(),
                imgHeight = $activeImg.innerHeight();

            $result.css({
                width: imgWidth,
                height: imgHeight,
                backgroundImage: `url(${$activeImg.attr('src')})`,
                backgroundSize: `${imgWidth * cx}px ${imgHeight * cy}px`
            });

            $lens.css({
                width: imgWidth / 2,
                height: imgHeight / 2
            });

            let imgOffset = $activeImg.offset();
            $result.offset({
                top: imgOffset.top,
                left: imgOffset.left + $activeImg.outerWidth() + 50
            });

            cx = imgWidth / $lens.innerWidth();
            cy = imgHeight / $lens.innerHeight();
        }

        function moveLens(e) {
            let imgOffset = $activeImg.offset(),
                lensWidth = $lens.outerWidth(),
                lensHeight = $lens.outerHeight();

            let x = e.clientX - lensWidth / 2;
            let y = e.clientY - lensHeight / 2;

            x = Math.max(imgOffset.left, Math.min(x, imgOffset.left + $activeImg.outerWidth() - lensWidth));
            y = Math.max(imgOffset.top, Math.min(y, imgOffset.top + $activeImg.outerHeight() - lensHeight));

            $lens.offset({ top: y, left: x });

            $result.css('backgroundPosition', `-${(x - imgOffset.left) * cx}px -${(y - imgOffset.top) * cy}px`);
        }
    }

    function changeSlide(elm) {
        let index = elm.index();
        $slideshowItems.removeClass('active').eq(index).addClass('active');
        $slideshowThumbnails.removeClass('active').eq(index).addClass('active');

        // Update active image only once per change
        $activeImg = $('.slideshow-items.active');
        updateZoom();
    }

    // Initialize first image on page load
    init();
});

</script>


<script>
$(document).ready(function() {
    $("#addtocart").click(function() {
        var slug = $("#slug").val();
        var form = $("#singleProduct")[0];
        var formData = new FormData(form);


        $.ajax({
            type: "POST",
            url: "/shop/" + slug,
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                document.querySelector("#sidebarpopup").style.display = "block";
                $("#getformdata").html(res);
            }
        });
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const stars = document.querySelectorAll(".star");
    stars.forEach(star => {
        star.addEventListener("click", function() {
            let value = this.getAttribute("data-value");
            stars.forEach(s => s.classList.remove("selected"));
            for (let i = 0; i < value; i++) {
                stars[i].classList.add("selected");
            }
        });
    });

    document.getElementById("mediaUpload").addEventListener("change", function(event) {
        const file = event.target.files[0];
        if (file) {
            const previewImage = document.getElementById("preview");
            const previewVideo = document.getElementById("videoPreview");
            const reader = new FileReader();
            reader.onload = function(e) {
                if (file.type.startsWith("image")) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = "block";
                    previewVideo.style.display = "none";
                } else if (file.type.startsWith("video")) {
                    previewVideo.src = e.target.result;
                    previewVideo.style.display = "block";
                    previewImage.style.display = "none";
                }
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>

<script>
    const questions = document.querySelectorAll('.faq-question');

questions.forEach((q) => {
  q.addEventListener('click', () => {
    q.classList.toggle('active');
    const answer = q.nextElementSibling;
    
    if (q.classList.contains('active')) {
      answer.style.maxHeight = answer.scrollHeight + "px";
    } else {
      answer.style.maxHeight = null;
    }
  });
});

</script>
<script>
function changevariant(x) {
  const cvalue = x.getAttribute('data-value');
  document.querySelector("#variant").value = cvalue;
  const allvariants = document.querySelectorAll(".allvariants");
  allvariants.forEach((eachinvariant) => {
    eachinvariant.style.color = "#445c32"; 
    eachinvariant.style.background = "#fff"; 
  });
  x.style.color = "#000"; 
  x.style.background = "#b3ef866b"; 
}
</script>

@endsection