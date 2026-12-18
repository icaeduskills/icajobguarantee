<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Webinar;
class WebinerController extends Controller
{
    public function viewWebinar(){

        return view('webinar.view-webinar');
    }

    public function process(Request $request){
        $validatedData = $request->validate([
            'consumer.name' => ['required','regex:/^[A-Za-z\s]+$/', 'not_regex:/^\s+$/','max:20'],
            'consumer.email' => 'required|email:rfc,dns',
            'consumer.phone' => ['required','regex:/^[6-9]\d{9}$/'],
            'consumer.pincode' => ['required','digits:6'],
        ]);
        try {
            $data = $request->input('consumer');
            $order_id = 'order_'.random_strings(8);
            $data['order_id'] = $order_id;
            $merchant_data = "";
            $webinar = Webinar::create($data);
            $working_key = get_theme_setting("working_key"); 
            $access_code = get_theme_setting("access_code"); 
            $ccAvenueBillingData = [
                    "merchant_id" => get_theme_setting("merchant_id"),
                    "order_id" => $order_id,
                    "language" => "EN",
                    "amount" => base64_decode("MTk5"),
                    "currency" => "INR",
                    "redirect_url" => "https://www.icajobguarantee.com/index/payment-success",
                    "cancel_url" => "https://www.icajobguarantee.com/index/payment-failed",
                    "billing_name" => $data["name"],
                    "billing_address" =>
                        "Unit No. ECSL1401, EcoCentre Business Park, EM Block, Sector V, Salt Lake",
                    "billing_state" => "West Bengal",
                    "billing_city" => "Kolkata",
                    "billing_zip" => "700091",
                    "billing_country" => "India",
                    "billing_tel" => $data["phone"],
                    "billing_email" => $data["email"],
                ];


                foreach ($ccAvenueBillingData as $key => $value) {
                    $merchant_data .= $key . "=" . urlencode($value) . "&";
                }

                $encrypted_data = encryption($merchant_data, get_theme_setting("working_key"));
                ?>

                <form method="post" name="redirect" action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction"> 
                <?php
                echo "<input type=hidden name=encRequest value=$encrypted_data>";
                echo "<input type=hidden name=access_code value='$access_code'>";?>
                </form>
                </center>
                <script language='javascript'>document.redirect.submit();</script>
                <?php
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e);

            //throw $th;

            // return response()->json($response, $this->_statusErr);
        }
    }
}
