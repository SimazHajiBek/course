<x-layouts.app-layout title="show all offers that we have">
    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 500px; margin:auto; display: none;">
        deleted successfully
    </div>

    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 500px; margin:auto;">
        <h3 class="mb-4 text-center text-primary fw-bold">{{__('messages.newoffer')}}</h3>

        {{-- عرض رسالة النجاح إن وجدت --}}
        @if(Session::has('success'))
        <div class="alert alert-success" role="alert">
            {{ Session::get('success') }}
        </div>
        @endif

        <div class="container py-5">


            <table class="table">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Offer name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Photo</th>

                        <th scope="col">Operation</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($offers as $offer)
                    <!-- <tr class="offerRow{{$offer -> id}}"> -->
                    <tr class="offerRow" data-id="{{$offer->id}}">

                        <th scope="row">{{$offer -> id}}</th>
                        <td>{{$offer -> name}}</td>
                        <td>{{$offer -> price}}</td>
                        <td>
                            <img src="{{ asset('images/offers/' . $offer->photo) }}"
                                alt="{{ $offer->name }}"
                                width="100"
                                class="img-thumbnail">
                        </td>

                        <td><a href="{{ url('offer/edit', $offer->id) }}">{{ __('messages.update') }}</a></td>
                        <td><a href="{{url('offer/delete', $offer->id) }}">{{ __('messages.delete') }}</a></td>

                        <td>
                            <!-- <a data_id="{{$offer->id}}" class="delete_btn" href="">AJAX DELETE</a> -->
                            <a data-id="{{$offer->id}}" class="delete_btn" href="#">AJAX DELETE</a>

                        </td>
                        <td><a href="{{route('ajax.offer.edit', $offer->id)}}">Edit</a></td>

                    </tr>
                    @endforeach

                </tbody>
        </div>
        </table>
    </div>

    {{-- سكربتات AJAX --}}
    <!-- <x-slot:scripts>
        <script>
            $(document).ready(function() {


                $(document).on('click', '.delete_btn', function(e) {
                    e.preventDefault();
                    let offer_id = $(this).data('id');

                    //هنا لا استخدم formData لان البيانات لا أجلبهم من فورم 

                    $.ajax({
                        type: 'POST',
                        url: "{{ route('ajax.offer.delete') }}",
                        data: {

                            'id': offer_id,

                        },
                        //processData: false, // مهم: لا يحول البيانات إلى نص
                        //contentType: false, // مهم: يستخدم multipart/form-data تلقائيًا 
                        //contentType: false jQuery يترك FormData يحدد نوع المحتوى تلقائيًا
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function(data) {

                            // التحقق من status المرسل من السيرفر
                            if (data.status === 'success') {
                                $('#success_msg').show();
                                $('.offerRow[data-id="' + data.id + '"]').remove();

                                // alert(data.message);
                            }

                            //$('.offerRow' + data.id).remove();
                            //$('.offerRow[data-id="' + data.id + '"]').remove();

                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('حدث خطأ أثناء الإرسال ❌');
                        }
                    });
                });
            });
        </script>
    </x-slot:scripts> -->
    <x-slot:scripts>
        <script>
            $(document).ready(function() {

                $(document).on('click', '.delete_btn', function(e) {
                    e.preventDefault();

                    // جلب id العرض
                    let offer_id = $(this).data('id');

                    $.ajax({
                        type: 'POST',
                        url: "{{ route('ajax.offer.delete') }}",
                        data: {
                            id: offer_id
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function(data) {
                            if (data.status === 'success') {
                                // إظهار رسالة النجاح
                                $('#success_msg').fadeIn().delay(1000).fadeOut();

                                // حذف الصف من الجدول بشكل سلس
                                $('tr[data-id="' + data.id + '"]').fadeOut(500, function() {
                                    $(this).remove();
                                });
                            } else {
                                alert(data.message);
                            }
                        },

                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('حدث خطأ أثناء الإرسال ❌');
                        }
                    });
                });
            });
        </script>
    </x-slot:scripts>

</x-layouts.app-layout>