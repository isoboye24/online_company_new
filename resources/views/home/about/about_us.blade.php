@extends('home.home_master')
@section('home')

@php
$coreValue = App\Models\CoreValue::first();
$mission = App\Models\AboutMission::first();
$coreValueListItems = App\Models\CoreValueListItem::orderBy('id')->take(4)->get();

$counter = 1;
@endphp


<div class="breadcrumb-wrapper light-bg">
    <div class="container">

        <div class="breadcrumb-content">
            <h1 class="breadcrumb-title pb-0">About Us</h1>
            <div class="breadcrumb-menu-wrapper">
                <div class="breadcrumb-menu-wrap">
                    <div class="breadcrumb-menu">
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li><img src="{{ asset('frontend/assets/images/blog/right-arrow.svg') }} "
                                    alt="right-arrow"></li>
                            <li aria-current="page">About Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- End breadcrumb -->

<div class="lonyo-section-padding3 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="lonyo-about-us-thumb2 pr-51" data-aos="fade-up" data-aos-duration="700">
                    <img id="missionImage" data-id="{{ $mission->id }}" src="{{ asset($mission->image) }}" alt=""
                        style="cursor: pointer; width:100%; max-width:526px;">
                    @if (auth()->check())
                    <input type="file" id="uploadImage" style="display: none" @auth data-auth="1" @endauth>
                    @endif
                </div>
            </div>
            <div class="col-lg-7 d-flex align-items-center">
                <div class="lonyo-default-content pl-32" data-aos="fade-up" data-aos-duration="900">
                    <h2 class="mission-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-id="{{ $mission->id }}">{{$mission->title}}</h2>
                    <div class="mission-description" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-id="{{ $mission->id }}">
                        {!! $mission->description !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<section class="lonyo-section-padding3 position-relative">
    <div class="container">

        <div class="row">
            <div class="col-lg-7">
                <div class="lonyo-default-content pr-50 feature-wrap">
                    <h2 class="editable-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-id="{{ $coreValue->id }}">{{ $coreValue->title }}</h2>
                    <p class="editable-description max-w616" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-id="{{ $coreValue->id }}">{{ $coreValue->description }}</p>
                </div>
            </div>
            <div class="col-lg-5">

                @foreach($coreValueListItems as $item)
                <div class="lonyo-about-us-feature-wrap one" data-aos="fade-up"
                    data-aos-duration="{{500 + (1 * 200) }}">
                    <div class="lonyo-about-us-feature-icon">
                        <img src=" {{ asset('frontend/assets/images/about-us/icon' . $counter . '.svg') }}" alt="">
                    </div>
                    <div class="lonyo-about-us-feature-content">
                        <h4 class="list-editable-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                            data-id="{{ $item->id }}">{{$item->title}}</h4>
                        <p class="list-editable-description" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                            data-id="{{ $item->id }}">{{$item->description}}</p>
                    </div>
                </div>
                @php $counter++; @endphp
                @endforeach

            </div>
        </div>
    </div>
    <div class="lonyo-feature-shape shape2"></div>
</section>
<!-- end feature -->

<div class="lonyo-section-padding10 team-section">
    <div class="shape">
        <img src="assets/images/about-us/shape1.svg" alt="">
    </div>
    <div class="container">
        <div class="lonyo-section-title center max-width-750">
            <h2>We always believe in the strength of our team</h2>
        </div>

        @php
        $teams = App\Models\Team::limit(4)->get();
        @endphp

        <div class="row">
            @foreach($teams as $team)
            <div class="col-lg-3 col-md-6">
                <div class="lonyo-team-wrap" data-aos="fade-up" data-aos-duration="500">
                    <div class="lonyo-team-thumb">
                        <a href="single-team.html"><img src="{{ asset($team->image) }}" alt=""></a>
                    </div>
                    <div class="lonyo-team-content">
                        <a href="single-team.html">
                            <h6>{{$team->name}}</h6>
                        </a>
                        <p>{{$team->position}}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- end team -->

@include("home.home_layout.answers")
<!-- end faq -->

<div class="lonyo-content-shape">
    <img src="{{ asset('frontend/assets/images/shape/shape2.svg') }}" alt="">
</div>

@include("home.home_layout.apps")
<!-- end cta -->


@endsection




{{-- CSRF Token  --}}
<meta name="csrf-token" content="{{ csrf_token() }}">


<script>
document.querySelector('form').addEventListener('submit', function() {
    document.getElementById('description').value = quill.root.innerHTML;
    // document.getElementById('description').value = quill.getText(); - This is to store plain text (without formatting)
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {

    function saveCoreValue(el) {
        if (!el.dataset.id) return;

        let field = el.classList.contains("editable-title") ?
            "title" :
            "description";

        fetch(`/edit-core-values/${el.dataset.id}`, {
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
        el.addEventListener("blur", () => saveCoreValue(el));
        el.addEventListener("keydown", e => {
            if (e.key === "Enter") {
                e.preventDefault();
                saveCoreValue(el);
                el.blur();
            }
        });
    });

});
</script>


<script>
document.addEventListener("DOMContentLoaded", function() {

    function saveListItem(el) {
        if (!el.dataset.id) return;

        let field = el.classList.contains("list-editable-title") ?
            "title" :
            "description";

        fetch(`/edit-core-value-list-items/${el.dataset.id}`, {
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

    document.querySelectorAll(".list-editable-title, .list-editable-description").forEach(el => {
        el.addEventListener("blur", () => saveListItem(el));
        el.addEventListener("keydown", e => {
            if (e.key === "Enter") {
                e.preventDefault();
                saveListItem(el);
                el.blur();
            }
        });
    });
});
</script>


<script>
document.addEventListener("DOMContentLoaded", function() {

    function saveMission(el) {
        if (!el.dataset.id) return;

        let field = el.classList.contains("mission-title") ?
            "title" :
            "description";

        fetch(`/edit-about-mission/${el.dataset.id}`, {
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

    document.querySelectorAll(".mission-title, .mission-description").forEach(el => {
        el.addEventListener("blur", () => saveMission(el));
        el.addEventListener("keydown", e => {
            if (e.key === "Enter") {
                e.preventDefault();
                saveMission(el);
                el.blur();
            }
        });
    });


    /// IMAGE UPLOADED FUNCTION START
    let imageElement = document.getElementById("missionImage");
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

        fetch(`/edit-about-mission-image/${imageElement.dataset.id}`, {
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