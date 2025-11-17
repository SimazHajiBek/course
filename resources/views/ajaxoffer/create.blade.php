<x-layouts.app-layout title="إضافة عرض جديد">
    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 500px; margin:auto; display: none;">
        تم الحفظ بنجاح ✅
    </div>

    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 500px; margin:auto;">
        <h3 class="mb-4 text-center text-primary fw-bold">{{__('messages.newoffer')}}</h3>

        {{-- عرض رسالة النجاح إن وجدت --}}
        @if(Session::has('success'))
        <div class="alert alert-success" role="alert">
            {{ Session::get('success') }}
        </div>
        @endif

        <form id="offerForm" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="photo" class="form-label">Choose photo</label>
                <input type="file" name="photo" class="form-control">
            </div>

            <div class="mb-3">
                <label for="name_ar" class="form-label">{{__('messages.offername1', [], 'ar')}}</label>
                <input type="text" name="name_ar" class="form-control" id="name_ar" placeholder="اكتب اسم العرض">
            </div>

            <div class="mb-3">
                <label for="name_en" class="form-label">{{__('messages.offername1', [], 'en')}}</label>
                <input type="text" name="name_en" class="form-control" id="name_en" placeholder="Offer name in English">
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">السعر</label>
                <input type="number" name="price" class="form-control" id="price" placeholder="اكتب السعر">
            </div>

            <button id="save_offer" class="btn btn-primary w-100">إضافة العرض</button>
        </form>
    </div>

    {{-- سكربتات AJAX --}}
    <x-slot:scripts>
        <script>
            $(document).ready(function() {

                $(document).on('click', '#save_offer', function(e) {
                    e.preventDefault();

                    // تعريف formData من الفورم الذي يحتوي على الحقول
                    let form = $('#offerForm')[0]; // اختر الفورم حسب id
                    let formData = new FormData(form);

                    $.ajax({
                        type: 'POST',
                        url: "{{ route('ajax.offer') }}",
                        data: formData,
                        processData: false, // مهم: لا يحول البيانات إلى نص
                        contentType: false, // مهم: يستخدم multipart/form-data تلقائيًا 
                        //contentType: false jQuery يترك FormData يحدد نوع المحتوى تلقائيًا
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(data) {
                            // التحقق من status المرسل من السيرفر
                            if (data.status === 'success') {

                                $('#success_msg').show();
                                //alert(data.message); // سيعرض: "saved"
                                // يمكن إعادة ضبط الفورم مثلاً
                                $('#offerForm')[0].reset();
                            } else if (data.status === 'failed') {
                                alert(data.message); // سيعرض: "not saved"
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('حدث خطأ أثناء الإرسال ❌');
                        }
                    });
                });
            });




            // $('#offerForm').on('submit', function(e) {
            // e.preventDefault();
            // let formData = new FormData(this);

            // });
        </script>
    </x-slot:scripts>

</x-layouts.app-layout>