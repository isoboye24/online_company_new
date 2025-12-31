@php
$clarify = App\Models\Clarify::first();
$clarify_list_items = App\Models\ClarifyListItems::latest()->get();
@endphp

<section class="lonyo-section-padding6">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="lonyo-content-thumb" data-aos="fade-up" data-aos-duration="700">

                    <img id="appImage" data-id="{{ $clarify->id }}" src="{{ asset($clarify->image) }}" alt=""
                        style="cursor: pointer; width:100%; max-width:300px;">
                    @if (auth()->check())
                    <input type="file" id="uploadImage" style="display: none" @auth data-auth="1" @endauth>
                    @endif
                </div>
            </div>
            <div class="col-lg-7 d-flex align-items-center">
                <div class="lonyo-default-content pl-50" data-aos="fade-up" data-aos-duration="700">
                    <h2 class="editable-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-id="{{ $clarify->id }}">{{$clarify->title}}</h2>
                    <p class="data mt-3 editable-description" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-id="{{ $clarify->id }}"> {{$clarify->description}}</p>


                    @foreach($clarify_list_items as $item)
                    <div class="lonyo-faq-wrap1 mt-50">
                        <div class="lonyo-faq-item open" data-aos="fade-up" data-aos-duration="500">
                            <div class="lonyo-faq-header">
                                <h4>{{$item->title}}</h4>
                                <div class="lonyo-active-icon">
                                    <img class="plasicon" src="{{ asset('frontend/assets/images/v1/mynus.svg') }}"
                                        alt="">
                                    <img class="mynusicon" src="{{ asset('frontend/assets/images/v1/plas.svg') }}"
                                        alt="">
                                </div>
                            </div>
                            <div class="lonyo-faq-body">
                                <p>{{$item->description}}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>


{{-- CSRF Token  --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
document.addEventListener("DOMContentLoaded", function() {

    function saveClarify(el) {
        if (!el.dataset.id) return;

        let field = el.classList.contains("editable-title") ?
            "title" :
            "description";

        fetch(`/edit-clarifies/${el.dataset.id}`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                [field]: el.innerText.trim()
            })
        });
    }

    document.querySelectorAll(".editable-title, .editable-description").forEach(el => {
        el.addEventListener("blur", () => saveClarify(el));
        el.addEventListener("keydown", e => {
            if (e.key === "Enter") {
                e.preventDefault();
                saveCoreValue(el);
                el.blur();
            }
        });
    });


    /// IMAGE UPLOADED FUNCTION START
    let imageElement = document.getElementById("appImage");
    let uploadInput = document.getElementById("uploadImage");

    if (uploadInput) {
        imageElement.addEventListener("click", function() {
            uploadInput.click();
        });
    }

    uploadInput.addEventListener("change", function() {
        let file = this.files[0];
        if (!file) return;

        let formData = new FormData();
        formData.append("image", file);
        formData.append("_token", document.querySelector('meta[name="csrf-token"]').getAttribute(
            "content"));

        fetch(`/edit-clarifies-image/${imageElement.dataset.id}`, {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    imageElement.src = data.image_url;
                    console.log(`Image updated successfully`);
                }
            })
            .catch(error => console.error("Error:", error));

    });

});
</script>