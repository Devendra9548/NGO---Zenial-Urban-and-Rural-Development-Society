@extends('templates.front.main')
@section('customcss')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="/assets/css/front/header.css">
    <link rel="stylesheet" href="/assets/css/front/footer.css">
    <style>
    @media only screen and (max-width:768px) {
        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-container table {
            width: 100% !important;
            border-collapse: collapse !important;
            min-width: 700px !important;
        }
    }
    </style>
@endsection
@section('body')

<div class="single-product-page">
    <div class="container mt-5 single-cart-page mb-5">
        <div class="row my-5">
            @php
            $total = 0;
            @endphp
            @if(session()->has('cart') && count(session('cart')) > 0)
            <div class="col-12">
                <h2 class="text-center">Add To Cart</h2>
            </div>
            <div class="col-12 table-container">


                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th  style="width: 320px;">Product Name</th>
                            <th>Variant</th>
                            <th>Quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(session('cart') as $id=>$product)
                        <tr>
                            <td><img src="/recent-products-thumb/{{ $product['image'] }}"
                                    alt="{{ $product['image']}}" width="50px"></td>
                            <td class="pt-3">{{ $product['name'] }}<br><b>{{ $product['catname'] }}</b></td>
                            <td class="pt-3">{{ $product['variant'] }}</td>
                            <td class="pt-3">{{ $product['quantity'] }}</td>
                            <td class="pt-3"><a href="/add-to-cart/{{ $id }}" class="delete delete-cart" value="{{ $id }}">
                                    <i class="fa-solid fa-trash"></i></a></td>
                        </tr>
                        @endforeach

                        <?php
                        $cartcomplete = '';
                        ?>

                        @foreach(session('cart') as $ids=>$products)
                        <?php
                         $cartcomplete .= "*Product Name:* " . $products['name'] . "\n";
                         $cartcomplete .= "*Product Category:* " . $products['catname'] . "\n";
                         $cartcomplete .= "*Product Variant:* " . $products['variant'] . "\n";
                         $cartcomplete .= "*Product Quantity:* " . $products['quantity'] . "\n";
                         $cartcomplete .= "\n";
                        ?>

                        @endforeach

                    </tbody>
                </table>
                <?php
                $cartcomplete_encoded = urlencode($cartcomplete);
                ?>

            </div>
            <div class="col-12 col-md-6"></div>
            <div class="col-12 col-md-6 d-flex justify-content-end align-items-center mt-3 mt-md-0 mb-md-5">
                <a href="/shop" class="btn btn-secondary me-3">Back to Shop</a>
                <a href="https://wa.me/+919999947097?text=<?php echo $cartcomplete_encoded; ?>" class="btn btn-primary btn-checkout">Checkout Now!</a>
                <!-- <a href="/checkout" class="btn btn-primary">Checkout Now!</a> -->
            </div>
            @else
            <div class="text-center">
                <h2 class="">Cart is Empty</h2>
                <a href="/shop" class="btn btn-secondary me-3 mt-2">Back to Shop</a>
            </div>
            @endif

        </div>
    </div>


    <script type="text/javascript" src="/assets/js/front/footer.js"></script>
    <script>
    $(document).ready(function() {
        $(".delete").click(function(event) {
            event.preventDefault();
            var data = confirm("Are You Sure You Want to Delete It?");
            if (data == true) {
                var datas = $(this).attr('value');
                $.ajax({
                    type: "DELETE",
                    url: "/add-to-cart/" + datas,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // Include CSRF token for Laravel protection
                    },
                    success: function(data) {
                        alert("Deleted Successfully!")
                        location.reload();
                    },

                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        alert("Before Delete Please Remove Category From Blogs");
                    }
                });
            }
        });
    });
    </script>

</div>
@endsection