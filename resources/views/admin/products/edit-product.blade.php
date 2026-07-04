@extends('templates.admin.admin-main')
@section('title')
All Products
@endsection

@section('customcss')
<link rel="stylesheet" type="text/css" href="/assets/css/admin/rte_theme_default.css">
<link rel="stylesheet" type="text/css" href="/assets/css/admin/blogs.css">
<style>
    .fixed-header
    {
       background:#fff;
       position: fixed;
       width:100%;
       top: 0px;
       padding: 10px 50px!important;
       z-index: 999;
    }
</style>
@endsection
<div class="container-fluid fixed-header">
<div class="d-flex justify-content-between">
<h2>Edit Product</h2>
<a href="/admin/all-products" class="btn btn-secondary pt-2">Back</a>
</div>
</div>
<br><br><br><br>
<form action="/admin/update-product" id="addBlog2" method="POST" enctype="multipart/form-data" class="edit-blogs edit-products">
    @csrf
    <input type="hidden" name="id" id="hiddenid" value="{{ $members->id }}">
    <label for="p_name">Product Name</label>
    <input type="text" name="p_name" id="p_name" class="form-control py-3 h6" placeholder="Product Name..."
        value="{{ $members->p_name }}">
    <br>
    <label for="slug">Slug</label>
    <input type="text" name="slug" id="slug" class="form-control py-3 h6" placeholder="Slug here... like: /slug/here.."
        value="{{ $members->slug }}">
    <br>
    <label for="r_price">Price</label>
    <input type="number" name="r_price" id="r_price" class="form-control py-3 h6" placeholder="Regular Price"  value="{{ $members->r_price }}"><br>
    
    <label for="p_price">Unit</label>
    <input type="text" name="p_price" id="p_price" class="form-control py-3 h6" placeholder="Offer Price"  value="{{ $members->p_price }}">
    <br>
    <div class="m-0 p-0 mb-3">
        <div class="card shadow-sm p-4">
                   <div class="mb-3">
                   <label for="variant" class="form-label">Add Variant</label>
                   <div class="input-group">
                   <input type="text" id="variant" class="form-control py-3 h6 m-0 p-0 px-3" placeholder="Enter variant name">
                   <a id="addVariantBtn" class="btn btn-primary px-4 d-flex align-items-center">Add</a>
                   </div>
                   <input type="hidden" name="variant" id="variantHidden" value="{{$members->variant}}">
                   </div>
                  <ul id="variantList" class="list-group mt-3">
                    <?php
                    $items = $members->variant;
                    $item = explode(",", $items);
                    ?>
                    @if(!empty($items))
                    @foreach($item as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center" onclick="editremoval(this)" >{{$item}}<a class="btn btn-sm btn-danger">Remove</a></li>
                    @endforeach
                    @endif
                  </ul>
        </div>
    </div>
    <br>
    <label for="div_editor1">Description</label><br>
    <textarea id="div_editor1" name="description">{{ $members->description }}</textarea><br><br>

    <label>Ingredients</label><br>
    <textarea name="ingredients" style="width:100%;height:100px">{{ $members->ingredients }}</textarea><br><br>

    <label>Benefits</label><br>
    <textarea name="benefits" style="width:100%;height:100px">{{ $members->benefits }}</textarea><br><br>

    <label>Storage Info</label><br>
    <textarea name="storageinfo" style="width:100%;height:100px">{{ $members->storageinfo }}</textarea><br><br>

    <label>Faq first heading</label><br>
    <textarea name="faqheading1" style="width:100%;height:100px">{{ $members->faqheading1 }}</textarea><br><br>

    <label>Faq first description</label><br>
    <textarea name="faqdesc1" style="width:100%;height:100px">{{ $members->faqdesc1 }}</textarea><br><br>

    <label>Faq second heading</label><br>
    <textarea name="faqheading2" style="width:100%;height:100px">{{ $members->faqheading2 }}</textarea><br><br>

    <label>Faq second description</label><br>
    <textarea name="faqdesc2" style="width:100%;height:100px">{{ $members->faqdesc2 }}</textarea><br><br>

    <label for="title" class="h6" style="font-size:22px">Feature Image: (500 * 500) </label>
    <input type="file" class="form-control imageInput" name="file" id="featureImageInput" accept="image/*"
        onchange="previewImage('featureImageInput', 'featurePreview')">
    <div id="featurePreview" style="width:100%;overflow:hidden;margin-top:20px">
      
    <input type="hidden" name="cfile1" value="{{ $members->p_image }}" />
    <img src="/recent-products-thumb/{{ $members->p_image }}" alt="">
    </div>

    <br>
    <label for="title" class="h6" style="font-size:22px">Gallery Images</label>
    <div class="d-flex">
        <div class="filebox me-4 w-100">
            <input type="file" class="form-control mb-3" name="fileg1" id="galleryImageInput1" accept="image/*"
                onchange="previewImage('galleryImageInput1', 'galleryPreview1')">
            <div id="galleryPreview1" class="mb-3" style="width:100%;overflow:hidden;margin-top:20px">
                <input type="hidden" name="cfile2" value="{{ $members->p_image_first }}" />
                <img src="/recent-products-thumb/{{ $members->p_image_first }}" alt="">
            </div>
        </div>
        <div class="filebox w-100">
            <input type="file" class="form-control mb-3" name="fileg2" id="galleryImageInput2" accept="image/*"
                onchange="previewImage('galleryImageInput2', 'galleryPreview2')">
            <div id="galleryPreview2" class="mb-3" style="width:100%;overflow:hidden;margin-top:20px">
                <input type="hidden" name="cfile3" value="{{ $members->p_image_second }}" />
                <img src="/recent-products-thumb/{{ $members->p_image_second }}" alt="">
            </div>
        </div>
    </div>
    
    <br>
    <hr>
    
    <label for="category" class="fw-bold fs-4 mb-2">Select Category</label>
    <select name="category_id" id="" class="form-control">
        <option value="{{ $members->category_id }}">
            @foreach($allcats as $allcats)
            @if($allcats['id'] == $members->category_id)
            {{ $allcats['category_name'] }}
            @endif
            @endforeach
        </option>
        @foreach($cats as $cat)
        <option value="{{ $cat['id'] }}">{{ $cat['category_name'] }}</option>
        @endforeach
    </select><br>
    <br><br><br><br>
    <div class="fixedbtn-2 d-flex">
        <input type="submit" class="btn btn-primary read-btn" value="Update Product">
        <img src="/assets/imgs/spinner.gif" alt="" width="26px" id="CtSpinner">
        <p id="messagehere" class="ps-3 text-success">Updated Product Successfully</p>
    </div>
</form>
<script src="/assets/js/admin/all_plugins.js"></script>
<script src="/assets/js/admin/rte.js"></script>
<script>
var editor1cfg = {}
editor1cfg.toolbar = "basic";
var editor1 = new RichTextEditor("#div_editor1", editor1cfg);
</script>
<script>
$(document).ready(function() {
    $("#addBlog").submit(function(event) {
        event.preventDefault();
        document.querySelector("#CtSpinner").style.display = "block";
        var formData = new FormData(this);
        var hiddenid = document.querySelector("#hiddenid").value;
        $.ajax({
            type: "POST",
            url: "/admin/update-product",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                if (res == true) {
                    document.querySelector("#messagehere").style.display = "block";
                } else {
                    alert("Error!" + res);
                }
            }
        });
    });
});
</script>

<script>
$(document).ready(function() {
    $("#yes1").click(function(event) {
        event.preventDefault();
        $(".hide-1").show();
        $('#featureImageInput5').attr('name', 'file1');
        $('#galleryImageInput6').attr('name', 'f1-g1');
        $('#galleryImageInput7').attr('name', 'f1-g2');
        $('#galleryImageInput8').attr('name', 'f1-g3');
        $('#galleryImageInput9').attr('name', 'f1-g4');
    });
    $("#no1").click(function(event) {
        event.preventDefault();
        $(".hide-1").hide();
        $('#featureImageInput5').attr('name', 'filedraft');
        $('#galleryImageInput6').attr('name', 'filedraft');
        $('#galleryImageInput7').attr('name', 'filedraft');
        $('#galleryImageInput8').attr('name', 'filedraft');
        $('#galleryImageInput9').attr('name', 'filedraft');
    });
    $("#yes2").click(function(event) {
        event.preventDefault();
        $(".hide-2").show();
        $('#featureImageInput10').attr('name', 'file2');
        $('#galleryImageInput11').attr('name', 'f2-g1');
        $('#galleryImageInput12').attr('name', 'f2-g2');
        $('#galleryImageInput13').attr('name', 'f2-g3');
        $('#galleryImageInput14').attr('name', 'f2-g4');
    });
    $("#no2").click(function(event) {
        event.preventDefault();
        $(".hide-2").hide();
        $('#featureImageInput10').attr('name', 'filedraft');
        $('#galleryImageInput11').attr('name', 'filedraft');
        $('#galleryImageInput12').attr('name', 'filedraft');
        $('#galleryImageInput13').attr('name', 'filedraft');
        $('#galleryImageInput14').attr('name', 'filedraft');
    });
    $("#yes3").click(function(event) {
        event.preventDefault();
        $('#featureImageInput15').attr('name', 'file3');
        $('#galleryImageInput16').attr('name', 'f3-g1');
        $('#galleryImageInput17').attr('name', 'f3-g2');
        $('#galleryImageInput18').attr('name', 'f3-g3');
        $('#galleryImageInput19').attr('name', 'f3-g4');
        $(".hide-3").show();
    });
    $("#no3").click(function(event) {
        event.preventDefault();
        $(".hide-3").hide();
        $('#featureImageInput15').attr('name', 'filedraft');
        $('#galleryImageInput16').attr('name', 'filedraft');
        $('#galleryImageInput17').attr('name', 'filedraft');
        $('#galleryImageInput18').attr('name', 'filedraft');
        $('#galleryImageInput19').attr('name', 'filedraft');
    });
});
</script>

<script>
$(document).ready(function() {
    $('#no1').on('click', function() {
        // Change the name attribute of the file input
        $('#featureImageInput5').attr('name', 'filedraft');
    });
});
</script>

<script>
function updateInput2(value) {
    // Get the sizes input element
    var sizesInput = document.getElementById('sizes');

    // Check if the value already exists in sizesInput
    var valuesArray = sizesInput.value.split(',').map(function(item) {
        return item.trim();
    });

    // If the value is not present, append with a comma
    if (!valuesArray.includes(value.trim())) {
        if (sizesInput.value.trim() !== '') {
            sizesInput.value += ', ' + value;
        } else {
            sizesInput.value = value;
        }
    } else {
        // If the value already exists and the user unticks the field, remove it
        var updatedValues = valuesArray.filter(function(item) {
            return item !== value.trim();
        });

        sizesInput.value = updatedValues.join(', ');
    }
}
</script>


<script>
  const variantInput = document.getElementById('variant');
  const addBtn = document.getElementById('addVariantBtn');
  const variantList = document.getElementById('variantList');
  const hiddenField = document.getElementById('variantHidden');

  // ✅ Initialize from existing hidden field
  let variants = hiddenField.value
    ? hiddenField.value.split(',').map(v => v.trim()).filter(v => v !== '')
    : [];

  // ✅ Add new variant (without touching old ones)
  addBtn.addEventListener('click', () => {
    const variantValue = variantInput.value.trim();

    if (variantValue === '') {
      alert('Please enter a variant name.');
      return;
    }

    if (variants.includes(variantValue)) {
      alert('This variant already exists.');
      return;
    }

    // Add to array and update hidden input
    variants.push(variantValue);
    hiddenField.value = variants.join(',');

    // Create new <li>
    const li = document.createElement('li');
    li.className = 'list-group-item d-flex justify-content-between align-items-center';
    li.textContent = variantValue;

    // Add remove button
    const removeBtn = document.createElement('a');
    removeBtn.textContent = 'Remove';
    removeBtn.className = 'btn btn-sm btn-danger';
    removeBtn.onclick = () => {
      variants = variants.filter(v => v !== variantValue);
      hiddenField.value = variants.join(',');
      li.remove();
    };

    li.appendChild(removeBtn);
    variantList.appendChild(li);

    variantInput.value = ''; // clear input
  });

  // ✅ Existing remove function for pre-rendered items
  function editremoval(element) {
    const variantName = element.childNodes[0].nodeValue.trim();

    // Remove from variants array
    variants = variants.filter(v => v !== variantName);
    hiddenField.value = variants.join(',');

    // Remove from UI
    element.remove();
  }
</script>
