@php
$financial_update = App\Models\FinancialUpdate::first();
$financial_update_list_items = App\Models\FinancialUpdateListItem::latest()->get();
@endphp

<div class="lonyo-section-padding4 position-relative">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 order-lg-2">
                <div class="lonyo-content-thumb" data-aos="fade-up" data-aos-duration="700">
                    <img src="{{ asset($financial_update->image) }}" alt="">
                </div>
            </div>
            <div class="col-lg-7 d-flex align-items-center">
                <div class="lonyo-default-content pr-50" data-aos="fade-right" data-aos-duration="700">
                    <h2>{{$financial_update->title}}</h2>
                    <p class="data">{{$financial_update->description}}</p>


                    <div class="mt-50">

                        <!-- Tabs -->
                        <ul class="tabs">
                            @foreach($financial_update_list_items as $index => $item)
                            <li class="{{ $index === 0 ? 'active-tab' : '' }}">
                                <img src="{{ asset('frontend/assets/images/v1/'.$item->icon.'.svg') }}" alt="">
                                <h4>{{ $item->title }}</h4>
                            </li>
                            @endforeach
                        </ul>

                        <!-- Tabs Content -->
                        <ul class="tabs-content">
                            @foreach($financial_update_list_items as $index => $item)
                            <li class="{{ $index === 0 ? 'active-tab' : '' }}">
                                {{ $item->description }}
                            </li>
                            @endforeach
                        </ul>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="lonyo-content-shape2"></div>
</div>
