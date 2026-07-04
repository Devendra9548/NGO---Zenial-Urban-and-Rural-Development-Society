@extends('templates.admin.admin-main')
@section('title')
Add Category
@endsection

@section('customcss')
<link rel="stylesheet" type="text/css" href="/assets/css/admin/blogs.css">
@endsection

@section('body')
<x-admintopheader />
<div class="main-container">
<x-productmenu />

    <!-- second section -->
    <div class="container mt-5">
        <div class="form">
            <h2>Add New Product Category</h2>
            <hr><br>
            <form action="" id="addProductCategory" enctype="multipart/form-data">
                @csrf
                <input type="text" name="category_name" class="form-control py-3 h6" placeholder="Category Name ...">
                <br>
                <input type="text" name="slug" class="form-control py-3 h6"
                    placeholder="Slug here... like: /slug/here..">
                <br>
                <label for="title" class="h6" style="font-size:22px">Upload Feature Image</label>
                <input type="file" class="form-control" name="image1" id="imageInput1" accept="image/*"
                    onchange="previewImage()">
                <div id="preview1" style="width:100%;overflow:hidden;margin-top:20px"></div><br>

                <label class="h6" style="font-size:22px">First Icon Name</label>
                <input type="text" placeholder="first icon name" name="icon1"  class="form-control py-3 h6">

                <label class="h6" style="font-size:22px">First Icon Image</label>
                <input type="file" class="form-control" name="image2" id="imageInput2" accept="image/*"
                    onchange="previewImage()">
                <div id="preview2" style="width:100%;overflow:hidden;margin-top:20px"></div><br>

                <label class="h6" style="font-size:22px">Second Icon Name</label>
                <input type="text" placeholder="Second icon name" name="icon2"  class="form-control py-3 h6">

                <label class="h6" style="font-size:22px">Second Icon Image</label>
                <input type="file" class="form-control" name="image3" id="imageInput3" accept="image/*"
                    onchange="previewImage()">
                <div id="preview3" style="width:100%;overflow:hidden;margin-top:20px"></div><br>

                
                <label class="h6" style="font-size:22px">Third Icon Name</label>
                <input type="text" placeholder="Third icon name" name="icon3"  class="form-control py-3 h6">

                <label class="h6" style="font-size:22px">Third Icon Image</label>
                <input type="file" class="form-control" name="image4" id="imageInput4" accept="image/*"
                    onchange="previewImage()">
                <div id="preview4" style="width:100%;overflow:hidden;margin-top:20px"></div><br>


                <label class="h6" style="font-size:22px">Fourth Icon Name</label>
                <input type="text" placeholder="Fourth icon name" name="icon4"  class="form-control py-3 h6">

                <label class="h6" style="font-size:22px">Fourth Icon Image</label>
                <input type="file" class="form-control" name="image5" id="imageInput5" accept="image/*"
                    onchange="previewImage()">
                <div id="preview5" style="width:100%;overflow:hidden;margin-top:20px"></div><br>
                
                <label for="select" class="h6" style="font-size:22px">Select Parent Category</label>
                <select name="p_category" id="select" class="form-control" placeholder="select">
                    <option value="">Select Parent Category</option>
                    @foreach($members as $members)
                    <option value="{{ $members['id'] }}">{{ $members['category_name'] }}</option>
                    @endforeach
                </select><br>
                <input type="submit" class="btn btn-primary" value="Create Category">

            </form>
            <br><br><br><br><br><br>
        </div>
    </div>

</div>
</body>
@endsection
@section('customjs')

<script>
function previewImage(inputId, previewId) {
    const preview = document.getElementById(previewId);
    const fileInput = document.getElementById(inputId);
    const file = fileInput.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.src = e.target.result;
            img.style.maxWidth = "200px"; // optional styling
            img.style.borderRadius = "8px";

            preview.innerHTML = '';
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}

// Automatically attach listeners for inputs 1–5
for (let i = 1; i <= 5; i++) {
    document.getElementById(`imageInput${i}`).addEventListener('change', function() {
        previewImage(`imageInput${i}`, `preview${i}`);
    });
}
</script>

<script>
    $(document).ready(function() {
        $("#addProductCategory").submit(function(event) {
            event.preventDefault();
            var formData = new FormData(this);
  
            $.ajax({
                type: "POST",
                url: "/admin/add-product-category",
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    if (res == true) {
                        $("#addProductCategory")[0].reset();
                        alert("Product Category added successfully!");
                        window.location.reload('/admin/add-product-category');
                    } else {
                        alert("Error!"+res);
                    }
                }
            });
        });
    });
    </script>       
@endsection