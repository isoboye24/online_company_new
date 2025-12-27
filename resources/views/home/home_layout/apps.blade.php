@php
$money_management = App\Models\MoneyManagement::first();
@endphp

<section class="lonyo-cta-section bg-heading">
    <div class="container">
        @if($money_management)
        <div class="row">
            <div class="col-lg-6">
                <div class="lonyo-cta-thumb" data-aos="fade-up" data-aos-duration="500">
                    <img src="{{ asset($money_management->image ) }}" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="lonyo-default-content lonyo-cta-wrap" data-aos="fade-up" data-aos-duration="700">
                    <h2 id="editable-title" contenteditable="{{ auth()->check() ? 'true': 'false' }}"
                        data-id="{{ $money_management->id }}">{{ $money_management->title }}
                    </h2>
                    <p id="editable-description" contenteditable="{{ auth()->check() ? 'true': 'false' }}"
                        data-id="{{ $money_management->id }}">{{ $money_management->description }}
                    </p>
                    <div class="lonyo-cta-info mt-50" data-aos="fade-up" data-aos-duration="900">
                        <ul>
                            <li>
                                <a href="https://www.apple.com/app-store/"><img
                                        src="{{ asset('frontend/assets/images/v1/app-store.svg') }}" alt=""></a>
                            </li>
                            <li>
                                <a href="https://playstore.com/"><img
                                        src="{{ asset('frontend/assets/images/v1/play-store.svg') }}" alt=""></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>


<script>
document.addEventListener("DOMContentLoaded", function() {
    const titleElement = document.getElementById("editable-title");
    const descElement = document.getElementById("editable-description");

    function saveChanges(element) {
        let sliderId = element.dataset.id;
        let field = element.id === "editable-title" ? "title" : "description";
        let newValue = element.innerText.trim();

        fetch(`/update-money-management/${sliderId}`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute(
                        "content"),
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    [field]: newValue
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log(`${field} updated successfully`);
                }
            })
            .catch(error => console.error("Error:", error));
    }

    // Auto save on Enter Key
    document.addEventListener("keydown", function(e) {
        if (e.key === "Enter") {
            e.preventDefault();
            saveChanges(e.target);
        }
    });

    // Auto save on losing foucs
    titleElement.addEventListener("blur", function() {
        saveChanges(titleElement);
    });

    descElement.addEventListener("blur", function() {
        saveChanges(descElement);
    });
});
</script>
