
let screenCount = 0;
let stepCount = 1;

function enqueryFormValidate() {

	jQuery("#global_other_details_form").valid({
		rules: {
			"know_from[]": "required",
			"qualification[degree][]": "required",
			"qualification[board][]": "required",
		},
		messages: {
			name: {
				required: "Please enter full name",
			},
			email: {
				required: "Please enter valid email address",
			},
			mobile_number: {
				required: "Please enter valid mobile number",
				min: "Please enter valid mobile number",
				max: "Please enter valid mobile number",
			},
			center: {
				required: "Please enter center name",
			},
			location: {
				required: "Please select prefferd city",
			},
		},
		submitHandler: function (form) {
			globalFormSubmitProcess(form);
			return false; // required to block normal submit since you used ajax
		}
	});
}

jQuery("#global_other_details_form").on("submit", function () {
	enqueryFormValidate();
})

jQuery('.conversational_init-btn').click(function () {
	jQuery(this).parents(".wizerd_welcome_screen").hide();
	jQuery(this).parents(".wizerd_set").children(".wizerd_fieldset").show();
})

jQuery('.couse_input').on('change', function () {
	jQuery(".course_group").show();
	jQuery(".course_list").hide();
	jQuery(".course_list." + jQuery(this).val()).show();
	jQuery(this).parents(".wizerd_welcome_screen").hide();
	jQuery(this).parents(".wizerd_set").children(".wizerd_fieldset").show();
})

jQuery('.lead_prefference').on('change', function () {
	jQuery(".lead_preference_selection").removeClass('active');
	console.log(jQuery(this).attr("data-id"));
	jQuery("." + jQuery(this).attr("data-id")).addClass('active');
});
let fieldCount = 0;
jQuery(".add_more_role_btn").on("click", function () {
	fieldCount++;
	const fieldContainer = $('<div class="row"></div>');
	const input = $('<div class=col-md-7><input autocomplete=off type="text" class="job_role_elem wizard-required"id=formFieldJobRole name=job_role[' + fieldCount + '][name] placeholder="What is your job role?"></div><div class=col-md-3><input autocomplete=off class="job_role_elem wizard-required"id=formFieldJobRoleTimePeriod name=job_role[' + fieldCount + '][time] placeholder="Total Years" type=number>');
	const removeBtn = $('<div class=col-md-2><a class=remove_role_btn href=javascript:void(0)>Remove</a></div>');

	removeBtn.click(function () {
		fieldContainer.remove();
	});

	fieldContainer.append(input).append(removeBtn);
	jQuery('.add_more_job_role').append(fieldContainer);

});

jQuery('.hide_show_text_field').change(function () {
	if (jQuery(this).is(':checked')) {
		jQuery(this).parent().parent().parent().parent().children(".specify_field").show();
	} else {
		jQuery(this).parent().parent().parent().parent().children(".specify_field").hide();
	}
});

jQuery(".copy_mobile_no").change(function () {
	if (jQuery(this).is(':checked')) {
		let mobile = jQuery("#mobile_number").val();
		jQuery("#whatsapp_number").val(mobile);
	} else {
		jQuery("#whatsapp_number").val("");
	}
});

jQuery("#current_education_status").change(function () {
	let field = jQuery(this).attr("data-id");
	if (jQuery(this).val() == 'Yes' || jQuery(this).val() == 'Still pursuing post graduation program') {
		jQuery('.' + field).show();
	} else {
		jQuery('.' + field).hide();
		jQuery('.class_shift_field').hide();
	}
});

jQuery("#professional_course").change(function () {
	let field = jQuery(this).attr("data-id");
	if (jQuery(this).val() == 'Yes') {
		jQuery('.' + field).show();
	} else {
		jQuery('.' + field).hide();
	}
});


jQuery("#current_semester").change(function () {
	let field = jQuery(this).attr("data-id");
	jQuery('.' + field).show();
})

jQuery(".occupation").on("change", function () {
	if (jQuery(this).val() == "Other") {
		jQuery("." + jQuery(this).attr("data-id")).show();
	} else {
		jQuery("." + jQuery(this).attr("data-id")).hide();
		jQuery("." + jQuery(this).attr("data-id")).find("input").val("");
	}
});

jQuery(".guardian_identity").on("change", function () {
	var selected = jQuery(this).val();
	if (selected == "Other") {
		jQuery("." + jQuery(this).attr("data-id")).show();
	} else {
		jQuery("." + jQuery(this).attr("data-id")).hide();
		jQuery("." + jQuery(this).attr("data-id")).find("textarea, input").val("");
	}

	if (selected !== "") {
		jQuery(".guardian_details_fields").show();
		var labelPrefix = selected === "Other" ? "Guardian's" : selected + "'s";
		jQuery("#guardian_name").attr("placeholder", "Enter " + labelPrefix + " Name");
		jQuery("#parent_mobile_number").attr("placeholder", "Enter " + labelPrefix + " Mobile Number");
		jQuery("#guardian_occupation option:first").text("Select " + labelPrefix + " Occupation");
	} else {
		jQuery(".guardian_details_fields").hide();
	}
});

jQuery("#mobile_number").on("input", function () {
	if (typeof otp_state !== "undefined" && otp_state === 1) {
		otp_state = 0;
		jQuery(".responsed_otp").val("");
		jQuery(".verify_otp").val("");
		jQuery(".response_success").hide();
	}
});

var otpCountdownInterval = null;

function sendMobileOtp(formId) {
	var mobileNo = jQuery("#" + formId + " input[name='mobile_number']").val();
	var emailId = jQuery("#" + formId + " input[name='email_address']").val();
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});
	jQuery.ajax({
		url: `${globalUrl}submit-mobile-otp`,
		type: "post",
		data: {
			mobile: mobileNo,
			email_id: emailId,
		},
		success: function (result) {
			jQuery(".form-wizard-next-btn").prop('disabled', false);
			jQuery('.checkout_loader').hide();
			jQuery("#" + formId + " .response_success").show();
			if (result && result.status == "success") {
				jQuery("#" + formId + " .responsed_otp").val(result.otp_value);
				jQuery("#" + formId + " .response_status").html("OTP Has Been Sent Successfully");
				jQuery("#" + formId + " .response_status").css("color", "green");
				otp_state = 1;
				return true;
			} else {
				jQuery("#" + formId + " .response_status").html("OTP Sent Failed! Please Try Again Later");
				jQuery("#" + formId + " .response_status").css("color", "red");
				return false;
			}
		},
		error: function () {
			jQuery(".form-wizard-next-btn").prop('disabled', false);
			jQuery('.checkout_loader').hide();
			jQuery("#" + formId + " .response_success").show();
			jQuery("#" + formId + " .response_status").html("OTP Sent Failed! Please Try Again Later");
			jQuery("#" + formId + " .response_status").css("color", "red");
		}
	});
}

function countDown() {
	if (otpCountdownInterval) {
		clearInterval(otpCountdownInterval);
	}
	var timer2 = "0:59";
	jQuery('.countdown_label').removeClass("display-none");
	jQuery('.resendOtp').addClass("display-none");
	otpCountdownInterval = setInterval(function () {
		var timer = timer2.split(':');
		var minutes = parseInt(timer[0], 10);
		var seconds = parseInt(timer[1], 10);
		--seconds;
		minutes = (seconds < 0) ? --minutes : minutes;
		if (minutes < 0) {
			clearInterval(otpCountdownInterval);
			otpCountdownInterval = null;
			jQuery('.countdown_label').addClass("display-none");
			jQuery('.resendOtp').removeClass("display-none");
			return;
		}
		seconds = (seconds < 0) ? 59 : seconds;
		seconds = (seconds < 10) ? '0' + seconds : seconds;

		jQuery('.countdown').html(minutes + ':' + seconds);
		timer2 = minutes + ':' + seconds;
	}, 1000);
}

jQuery(".resendOtp").on('click', function () {
	jQuery(this).addClass('display-none');
	jQuery('.countdown_label').removeClass('display-none');
	let form = jQuery(this).closest("form");
	let formId = $(form).attr('id');
	jQuery("#" + formId + " .form-wizard-next-btn").prop('disabled', 'disabled');
	jQuery("#" + formId + " .checkout_loader").show();
	countDown();
	sendMobileOtp(formId);
});