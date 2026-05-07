
<div class="container newsletter-popup-container mfp-hide" id="newsletter-popup-form">
        <div class="row justify-content-center">
            <div class="col-10">
                <div class="row no-gutters bg-white newsletter-popup-content">
                    <div class="col-xl-3-5col col-lg-7 banner-content-wrap">
                        <div class="banner-content text-center">
                               <img src="{{ asset($logo->logo ?? 'upload/no_image.jpg') }}" class="logo" alt="logo" width="60" height="15">

                            <h2 class="banner-title">{{  $data->title }}</h2>
                            <p>{{ $data->subtitle }}</p>
                      <form id="newsletterForm">
                            @csrf
                            <div class="input-group input-group-round">
                                <input type="email" 
                                    name="email" 
                                    class="form-control form-control-white" 
                                    placeholder="Your Email Address" 
                                    required>

                                <div class="input-group-append">
                                    <button class="btn" type="submit">
                                        <span>Go</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        </div>
                    </div>
                    <div class="col-xl-2-5col col-lg-5 ">
                        <img src="{{ $data->image ? asset($data->image) : asset('frontend/assets/images/popup/newsletter/img-1.jpg')  }}" class="newsletter-img" alt="newsletter">
                    </div>
                </div>
            </div>
        </div>
    </div>












<!-- // newsletter-----------   -->

<script>
document.addEventListener('submit', function(e){

    if(!e.target.matches('#newsletterForm')) return;

    e.preventDefault();

    let form = e.target;
    let formData = new FormData(form);

    fetch("{{ route('newsletter.store') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        if(data.status === 'success'){

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            form.reset();

            $.magnificPopup.close();

        }
        else{
            Toast.fire({
                icon: 'error',
                title: data.message
            });
        }

    })
    .catch(error => {
        Toast.fire({
            icon: 'error',
            title: 'Something went wrong!'
        });
    });

});
</script>