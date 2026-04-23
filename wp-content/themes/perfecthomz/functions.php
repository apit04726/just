<?php

// theme support
require_once("library/theme-support.php");

// script and styles
require_once("library/enqueue-scripts.php");

// add_action('wpcf7_before_send_mail', 'send_contact_form_data_to_crm');

// function send_contact_form_data_to_crm($contact_form)
// {
//     // Get the submitted data
//     $submission = WPCF7_Submission::get_instance();
//     if ($submission) {
//         $data = $submission->get_posted_data();

//         // Extract the relevant fields
//         $name = isset($data['your-name']) ? sanitize_text_field($data['your-name']) : '';
//         $email = isset($data['your-email']) ? sanitize_email($data['your-email']) : '';
//         $phone = isset($data['your-phone']) ? sanitize_text_field($data['your-phone']) : '';
//         $project_name = isset($data['your-project']) ? sanitize_text_field($data['your-project']) : '';

//         // Check if required fields are not empty
//         if (empty($name) || empty($email) || empty($phone) || empty($project_name)) {
//             return; // You can handle errors if needed
//         }

//         // Prepare the API endpoint
//         $url = 'https://crmlanding.digitizeinfo.in/apis/leads/add.php';

//         // Prepare the data for API request
//         $args = array(
//             'body' => json_encode(array(
//                 'name' => $name,
//                 'phone' => $phone,
//                 'email' => $email,
//                 'project_name' => $project_name,
//             )),
//             'headers' => array('Content-Type' => 'application/json'),
//             'timeout' => 45,
//             'sslverify' => false
//         );

//         // Make the API request
//         $response = wp_remote_post($url, $args);

//         // Optional: Log the response for debugging
//         if (is_wp_error($response)) {
//             error_log('CRM API error: ' . $response->get_error_message());
//         } else {
//             error_log('CRM API response: ' . wp_remote_retrieve_body($response));
//         }
//     }
// }


// add_action('wpcf7_mail_sent', 'crazy_cf7_api_sender');

// function crazy_cf7_api_sender( $contact_form ){
//     $title = $contact_form -> title;

//     var_dump($contact_form);
//     echo "Test";
// //     if( $title == 'Committee Club'){

// //         $submission = WPCF7_Submission::get_instance();


// //         if( $submission ){
// //             $posted_data = $submission->get_posted_data();
// //                 $committee_club = $posted_data['committee-club'];
// //                 $language = $posted_data['language'];
// //                 $Intrest = $posted_data['Intrest'];


// //                 $url = 'https://staging.walee.pk/api/tracking/newWordPressHook';

// //         $args = array(
// // 'method' => 'POST',
// // 'orderId' => 220,
// // );

// // $response = wp_remote_post( $url, $args );

// // // error check
// // if ( is_wp_error( $response ) ) {
// //    $error_message = $response->get_error_message();
// //    echo "Something went wrong: $error_message";
// // }
// // else {
// //    echo 'Response: <pre>';
// //    print_r( $response );
// //    echo '</pre>';
// // }
// //         }
// //     }
// }

// add_action('wpcf7_before_send_mail', 'send_contact_form_data_to_api');

// function send_contact_form_data_to_api($contact_form)
// {
//     $submission = WPCF7_Submission::get_instance();

//     if ($submission) {
//         $data = $submission->get_posted_data();

//         $api_data = array(
//             'name' => "hiren",
//             'email' => "test@example.com", // Make sure this is a valid email
//             'phone' => "123567",
//             'project_name' => "Nikoo Homes 5",
//             'ip' => $_SERVER['REMOTE_ADDR'], // Capture the user's IP address
//             'url' => get_site_url(), // Get the current site URL
//             'client_id' => "75462053",
//         );

//         // Optional: Check for required fields
//         if (empty($api_data['name']) || empty($api_data['email']) || empty($api_data['phone'])) {
//             return;
//         }

//         $response = send_data_to_api($api_data); // Call the send_data_to_api function

//         // Optional: Log the response for debugging
//         if ($response) {
//             error_log('Data sent successfully: ' . print_r($response, true));
//         } else {
//             error_log('Failed to send data.');
//         }
//     }
// }

// function send_data_to_api($data)
// {
//     $url = 'https://crmlanding.digitizeinfo.in/apis/leads/add.php'; // Replace with your API URL

//     $args = array(
//         'body' => json_encode($data), // The data you want to send
//         'headers' => array(
//             'Content-Type' => 'application/json',
//         ),
//         'timeout' => 45,
//         'sslverify' => false, // Set to true if you're using a valid SSL certificate
//     );

//     $response = wp_remote_post($url, $args);

//     if (is_wp_error($response)) {
//         // Handle error
//         error_log('Error sending data: ' . $response->get_error_message());
//         return null;
//     }

//     // Get the response body
//     $body = wp_remote_retrieve_body($response);

//     // Decode the JSON response into an array
//     $data = json_decode($body, true);

//     return $data;
// }


// add_action('wpcf7_mail_sent', 'set_brochure_download_cookie');

// function set_brochure_download_cookie($contact_form)
// {
//     // Set the cookie for brochure download
//     setcookie('brochure_downloaded', 'true', time() + 60, "/");
// }


// add_filter('wpcf7_ajax_loader', '__return_false');
