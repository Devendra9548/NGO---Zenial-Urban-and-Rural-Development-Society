@extends('templates.admin.admin-main')
@section('title')
Add Products
@endsection
@section('customcss')
<link rel="stylesheet" type="text/css" href="/assets/css/admin/rte_theme_default.css">
<link rel="stylesheet" type="text/css" href="/assets/css/admin/blogs.css">
<style>
    .hidecontainer
    {
      position: fixed;
      width: 50%;
      background: #000;
      bottom: -290px;
      right: 0px;
    }
</style>
<script>

function getSlug(slug) {
    var selectElement = document.getElementById("slugids");
    var options = selectElement.options;

    for (let i = 0; i < options.length; i++) {
        console.log(options[i].value);
        if(options[i].value == slug){
            document.querySelector("#errorslug").style.display="block";
            document.querySelector("#correctslug").style.display="none";
        }
        else{
            document.querySelector("#correctslug").style.display="block";
            document.querySelector("#errorslug").style.display="none";
            
        }
    }
}

</script>
@endsection

@section('body')
<x-admintopheader />
<div class="main-container">
    <x-productmenu />

    <!-- second section -->
    <div class="container mt-5">
        <div class="form">
            <h2>Add New Product</h2>
            <select id="slugids" hidden>
                @foreach($ps as $ps)
                <option value="{{ $ps['slug'] }}"> </option>
                @endforeach
            </select>
            <hr><br>
            <form id="addProduct" method="get" action="" enctype="multipart/form-data">
                @csrf
                <label for="p_name">Product Name</label>
                <input type="text" name="p_name" id="p_name" class="form-control py-3 h6" placeholder="Product Name...">
                <br>
                <label for="slug">Slug</label>
                <input type="text" name="slug" id="slug" class="form-control py-3 h6"
                    placeholder="Slug here... like: /slug/here.." onchange="getSlug(this.value)">
                <span id="errorslug" class="text-danger fw-bold" style="display:none">Slug Already Taken please Use Different Name</span>
                <span id="correctslug" class="text-success fw-bold" style="display:none">Valid Slug</span>
                <br>
                <label for="p_price">Regular Price</label>
                <input type="number" name="p_price" id="p_price" class="form-control py-3 h6"
                    placeholder="Regular Price">
                <br>
                <label for="r_price">Sale Price</label>
                <input type="number" name="r_price" id="r_price" class="form-control py-3 h6" placeholder="Sale Price">
                <br>
                <label for="p_price">Select Category</label>
                <select name="category_id" id="category" class="form-control py-3 h6" style="margin-bottom:15px">
                    <option value="">Select Category</option>
                    @foreach($members as $members)
                    <option value="{{ $members['id'] }}">{{ $members['category_name'] }}</option>
                    @endforeach
                </select><br>
                <!-- <label for="sizes">Select Sizes</label><br>
                <input type="hidden" class="sizes" name="sizes" id="sizes" value="fs"> -->
                <!-- <input type="checkbox" class="form-check-input p-1 border border-dark" id="fs" name="fs" value="fs"
                    checked> Free Size -->
                <!-- <input type="checkbox" class="form-check-input p-1 ms-3 border border-dark" id="s" name="s" value="s"
                    onchange="updateInput2(this.value)"> Small
                <input type="checkbox" class="form-check-input p-1 ms-3 border border-dark" id="m" name="m" value="m"
                    onchange="updateInput2(this.value)"> Medium
                <input type="checkbox" class="form-check-input p-1 ms-3 border border-dark" id="l" name="l" value="l"
                    onchange="updateInput2(this.value)"> Large
                <input type="checkbox" class="form-check-input p-1 ms-3 border border-dark" id="xl" name="xl" value="xl"
                    onchange="updateInput2(this.value)"> Extra Large
                <input type="checkbox" class="form-check-input p-1 ms-3 border border-dark" id="xxl" name="xxl"
                    value="xxl" onchange="updateInput2(this.value)"> Double Extra Large -->
                <!-- <br><br><br> -->

                <div class="container m-0 p-0 mb-3">
                  <div class="card shadow-sm p-4">
                   <div class="mb-3">
                   <label for="variant" class="form-label">Add Variant</label>
                   <div class="input-group">
                   <input type="text" id="variant" class="form-control py-3 h6 m-0 p-0 px-3" placeholder="Enter variant name">
                   <a id="addVariantBtn" class="btn btn-primary px-4 d-flex align-items-center">Add</a>
                   </div>
                   <input type="hidden" name="variant" id="variantHidden">
                   </div>
                   <ul id="variantList" class="list-group mt-3"></ul>
                   </div>
               </div>


                <label for="div_editor1">Description</label><br>
                <textarea id="div_editor1" name="description"></textarea><br>


                <label>INGREDIENTS</label><br> 
                <textarea name="ingredients" width="100%" style="width:100%;height:100px"></textarea><br><br>

                <label>BENEFITS</label><br>  
                <textarea name="benefits" width="100%" style="width:100%;height:100px"></textarea><br><br>

                <label>STORAGE INFO</label><br>  
                <textarea name="storageinfo" width="100%" style="width:100%;height:100px"></textarea><br><br>
               
                <label for="faqheading1">Faq first heading</label>
                <input type="text" name="faqheading1" id="faqheading1" class="form-control py-3 h6"
                    placeholder="Faq Heading">

                <label>Faq first description</label><br>  
                <textarea name="faqdesc1" width="100%" style="width:100%;height:100px"></textarea><br><br>

                <label for="faqheading2">Faq second heading</label>
                <input type="text" name="faqheading2" id="faqheading2" class="form-control py-3 h6"
                    placeholder="Faq Heading">

                <label>Faq second description</label><br>  
                <textarea name="faqdesc2" width="100%" style="width:100%;height:100px"></textarea><br><br>

                <label for="title" class="h6" style="font-size:22px">Feature Image: (500 * 500) / (only .webp
                    image)</label>
                <input type="file" class="form-control imageInput" name="file" id="featureImageInput" accept="image/*"
                    onchange="previewImage('featureImageInput', 'featurePreview')">
                <div id="featurePreview" style="width:100%;overflow:hidden;margin-top:20px"></div>
                <br>
                <label for="title" class="h6" style="font-size:22px">Gallery Images</label>
                <div class="d-flex">
                    <div class="filebox me-4 w-100">
                        <input type="file" class="form-control mb-3" name="fileg1" id="galleryImageInput1"
                            accept="image/*" onchange="previewImage('galleryImageInput1', 'galleryPreview1')">
                        <div id="galleryPreview1" class="mb-3" style="width:100%;overflow:hidden;margin-top:20px"></div>
                    </div>
                    <div class="filebox w-100">
                        <input type="file" class="form-control mb-3" name="fileg2" id="galleryImageInput2"
                            accept="image/*" onchange="previewImage('galleryImageInput2', 'galleryPreview2')">
                        <div id="galleryPreview2" class="mb-3" style="width:100%;overflow:hidden;margin-top:20px"></div>
                    </div>
                </div>
                <br>
                
                <hr>
                </div>
                <br>

                <input type="submit" class="btn btn-primary" value="Create New Product">
                <img src="/assets/imgs/spinner.gif" alt="" width="26px" id="CtSpinner">
                <p id="messagehere" class="text-success">Product Added Successfully</p>

            </form>
            <br><br><br><br><br><br>
        </div>
    </div>

</div>
</body>
@endsection
@section('customjs')
<script src="/assets/js/admin/all_plugins.js"></script>
<script src="/assets/js/admin/rte.js"></script>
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
var editor1cfg = {}
editor1cfg.toolbar = "basic";
var editor1 = new RichTextEditor("#div_editor1", editor1cfg);

function previewImage(inputId, previewId) {
    var input = document.getElementById(inputId);
    var preview = document.getElementById(previewId);
    var files = input.files;

    // Check if any file is selected
    if (files.length > 0) {
        preview.innerHTML = ''; // Clear previous previews

        for (var i = 0; i < files.length; i++) {
            var reader = new FileReader();
            var file = files[i];

            // Set up the reader onload event
            reader.onload = function(e) {
                // Create an image element
                var img = new Image();
                img.width = 100;
                img.src = e.target.result;

                // Append the image to the preview div
                preview.appendChild(img);
            };

            // Read the file as a data URL
            reader.readAsDataURL(file);
        }
    } else {
        // If no file is selected, clear the preview
        preview.innerHTML = '';
    }
}
</script>
<script>
$(document).ready(function() {
    $("#addProduct").submit(function(event) {
        event.preventDefault();
        document.querySelector("#CtSpinner").style.display = "block";
        var formData = new FormData(this);

        $.ajax({
            type: "POST",
            url: "/admin/add-product",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                if (res == true) {
                    $("#addProduct")[0].reset();
                    document.querySelector("#messagehere").style.display = "block";
                    window.location.reload('/admin/add-product');
                } else {
                    alert("Error!" + res);
                }
            }
        });
    });
});
</script>


<script>
    const variantInput = document.getElementById('variant');
    const addBtn = document.getElementById('addVariantBtn');
    const variantList = document.getElementById('variantList');
    const hiddenField = document.getElementById('variantHidden');
    let variants = [];

    addBtn.addEventListener('click', () => {
      const variantValue = variantInput.value.trim();

      if (variantValue === '') {
        alert('Please enter a variant name.');
        return;
      }

      // Add to array
      variants.push(variantValue);

      // Update hidden field
      hiddenField.value = variants.join(',');

      // Create list item
      const li = document.createElement('li');
      li.className = 'list-group-item d-flex justify-content-between align-items-center';
      li.textContent = variantValue;

      // Add remove button
      const removeBtn = document.createElement('button');
      removeBtn.textContent = 'Remove';
      removeBtn.className = 'btn btn-sm btn-danger';
      removeBtn.onclick = () => {
        variants = variants.filter(v => v !== variantValue);
        hiddenField.value = variants.join(',');
        li.remove();
      };

      li.appendChild(removeBtn);
      variantList.appendChild(li);

      // Clear input
      variantInput.value = '';
      variantInput.focus();
    });
  </script>
@endsection