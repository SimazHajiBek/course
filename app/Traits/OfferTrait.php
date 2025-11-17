<?php

namespace App\Traits;

trait OfferTrait
{
    function saveImage($photo, $folder) // يمكن استخدامها في أي Controller
    {
        if ($photo) {
            // الحصول على امتداد الصورة
            $file_extension = $photo->getClientOriginalExtension();

            // إنشاء اسم فريد للملف
            $file_name = time() . '.' . $file_extension;

            // المسار النهائي لحفظ الصورة
            $path = public_path($folder);

            // حفظ الصورة في المجلد
            $photo->move($path, $file_name);

            return $file_name; // إرجاع اسم الصورة المحفوظة
        }

        return null; // إذا لم يكن هناك صورة
    }

    // function saveImage($photo, $folder) //نستطيع استخدامها بأي ال controller
    // {
    //     $fils_extension = $photo->getClientOriginalExtension();
    //     $file_name = time() . '.' . $fils_extension;
    //     //$path = 'images/offers';
    //     $path = public_path($folder);

    //     return $file_name;
    // }
}
