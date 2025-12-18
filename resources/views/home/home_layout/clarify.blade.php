@php
$clarify = App\Models\Clarify::first();
$clarify_list_items = App\Models\ClarifyListItems::latest()->get();
@endphp

<section class="lonyo-section-padding6">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="lonyo-content-thumb" data-aos="fade-up" data-aos-duration="700">
                    <img src="{{ asset($clarify->image) }}" alt="">
                </div>
            </div>
            <div class="col-lg-7 d-flex align-items-center">
                <div class="lonyo-default-content pl-50" data-aos="fade-up" data-aos-duration="700">
                    <h2>{{$clarify->title}}</h2>
                    <p class="data mt-3"> {{$clarify->description}}</p>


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
