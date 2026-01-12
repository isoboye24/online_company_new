@extends('home.home_master')
@section('home')


<div class="breadcrumb-wrapper light-bg">
    <div class="container">

        <div class="breadcrumb-content">
            <h1 class="breadcrumb-title pb-0">Contact Us</h1>
            <div class="breadcrumb-menu-wrapper">
                <div class="breadcrumb-menu-wrap">
                    <div class="breadcrumb-menu">
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li><img src="{{ asset('frontend/assets/images/blog/right-arrow.svg') }}" alt="right-arrow">
                            </li>
                            <li aria-current="page">Contact Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- End breadcrumb -->

<div class="lonyo-section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="lonyo-default-content">
                    <h2 class="editText-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-id="{{ $contactTexts->id }}">{{$contactTexts->title}}</h2>
                    <p class="editText-description max-w616" contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-id="{{ $contactTexts->id }}">{{$contactTexts->description}}</p>


                    <div class="mt-50">
                        @foreach ($contactInfos as $item)

                        @php
                        if ($item->icon === 'email') {
                        $link = 'mailto:' . $item->info;
                        } elseif ($item->icon === 'phone') {
                        $link = 'tel:' . $item->info;
                        } elseif ($item->icon === 'location') {
                        $link = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($item->info);
                        } else {
                        $link = '#';
                        }
                        @endphp

                        <div class="lonyo-contact-us-info-item">
                            <div class="lonyo-contact-us-icon">
                                <a href="{{ $link }}" target="_blank">
                                    <img src="{{ asset('frontend/assets/images/contact-us/' . $item->icon . '.svg') }}"
                                        alt="">
                                </a>
                            </div>

                            <div class="lonyo-contact-us-content">
                                <a href="{{ $link }}" target="_blank">
                                    <h4>{{ $item->title }}</h4>
                                    <p>{{ $item->info }}</p>
                                </a>
                            </div>
                        </div>

                        @endforeach
                    </div>

                </div>
            </div>
            <div class="col-lg-5">
                <div class="lonyo-contact-box box2" data-aos="fade-up" data-aos-duration="700">
                    <h4>Fill the form below</h4>

                    <form action="{{ route('admin.backend.contact_us.store') }}" method="post">

                        @csrf

                        <div class="lonyo-main-field">
                            <p>Full name*</p>
                            <input type="text" name="name" placeholder="Enter your name">
                        </div>
                        <div class="lonyo-main-field">
                            <p>Email address*</p>
                            <input type="email" name="email" placeholder="Your email address">
                        </div>
                        <p>Message</p>
                        <div class="lonyo-main-field-textarea">
                            <textarea class="button-text" name="message"
                                placeholder="Write your message here..."></textarea>
                        </div>
                        <button class="lonyo-default-btn extra-btn d-block" type="submit">Send your message</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<div class="responsive-map mb-5">

    <iframe class="lonyo-contact-us-map"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4992.889871081851!2d9.41736747686753!3d51.26612852829998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47bb4055bf33639b%3A0xfb32c1c85191b683!2sAkazienallee%2068%2C%2034225%20Baunatal!5e0!3m2!1sen!2sde!4v1768255778592!5m2!1sen!2sde"
        width="600" height="450" allowfullscreen=""></iframe>
</div>


@include("home.home_layout.answers")
<!-- end FAQ -->

<div class="lonyo-content-shape">
    <img src="{{ asset('frontend/assets/images/shape/shape2.svg') }}" alt="">
</div>

@include("home.home_layout.apps")
<!-- end cta -->

@endsection


{{-- CSRF Token  --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
document.addEventListener("DOMContentLoaded", function() {

    function saveCoreValue(el) {
        if (!el.dataset.id) return;

        let field = el.classList.contains("editText-title") ?
            "title" :
            "description";

        fetch(`/edit-contact-texts/${el.dataset.id}`, {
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

    document.querySelectorAll(".editText-title, .editText-description").forEach(el => {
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