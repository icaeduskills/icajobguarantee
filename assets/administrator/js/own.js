$(function () {
    "use strict";
    $('#searchMedia').on('keyup', function () {
        let keyword = $(this).val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: `${globalUrl}administrator/search-media`,
            type: "post",
            data: {
                keyword: keyword,
            },
            success: function (result) {
                console.log(result);

                $(".image-thumbnail-container").html(result);

            }
        });
    });

    $(document).on("click", ".addLecture", function () {
        lectureField = $(this).parent().parent().clone();
        $(this).parents(".lecturelist").append(lectureField);
    })

    $(document).on("click", ".removeLecture", function () {
        lectureField = $(this).parent().parent().remove();
    })

});