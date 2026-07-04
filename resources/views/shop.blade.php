@extends('templates.front.main')
@section('customcss')
<link rel="stylesheet" href="/assets/css/front/style.css">
<link rel="stylesheet" href="/assets/css/front/home.css">
<link rel="stylesheet" href="/assets/css/front/shop.css">
@endsection

@php
 if(isset($_REQUEST['category'])){
    $CurrentCatName = $_REQUEST['category'];
 }
 @endphp
 @section('body')
<div class="container-fluid breadcrumbs">
    <div class="row row-2">
        <div class="col-12">
            @foreach($productcats as $productcats)  
            @if(isset($CurrentCatName) && $CurrentCatName == $productcats['slug'])
            <p style="margin:0px" class="py-1"><a href="/">Home</a> » <a href="#">Shop » {{ $productcats['category_name'] }}</a></p>
            @endif
            @endforeach
        </div>
    </div>
</div>

<div class="container shop2 py-5">
    
    <div class="row row-2">
        <div class="col-12 col-md-12">
            <div class="row mt-3">
                @foreach($products as $product)
                <div class="col-6 col-md-3 mb-md-4">
                    <div class="productcard2 scard">
                            <img src="/products/{{ $product->pimages }}" alt="" width="100%" class="hover-first-img">
                            <img src="/products/{{ $product->pimagefirst }}" alt="" width="100%" class="hover-second-img">
                         <div class="contents">
                            <div class="heading-price d-block d-md-flex justify-content-between">
                                <p class="title me-2 product-name">{{ $product->pname }}</p>
                                <p class="title price">₹{{ $product->rprice }}</p>
                            </div>
                            <p class="category">{{ $product->categoryname }}</p>
                            <?php
                                  $items = $product->variant;
                                  $item = explode(",",$items);
                                ?>
                                <select name="" class="variants">
                                    @foreach($item as $item)
                                    <option value="{{$item}}">{{$item}}</option>
                                    @endforeach
                            </select>
                            <a href="/shop/{{ $product->productslug }}"><div class="btn-div">Get Now</div></a>
                         </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
<script>
    function submitForm() {
        document.getElementById("dropDownForm").submit();
    }

    function catForm(val) {
        window.location="?category="+val;
        
    }

</script>
@endsection