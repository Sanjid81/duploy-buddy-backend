<?php





function contact_endpoint()

{

    register_rest_route('nh/v1', '/contact-form/', array(

        'methods' => WP_REST_Server::CREATABLE,

        'callback' => 'nh_handle_contact_submission',

        'permission_callback' => '__return_true', // Publicly accessible

    ));

}

add_action('rest_api_init', 'contact_endpoint');



/**

 * Handle contact form submission

 *

 * @param WP_REST_Request $request

 * @return WP_Error|WP_REST_Response

 */



function nh_handle_contact_submission(WP_REST_Request $request)

{

    $params = $request->get_json_params();



    if (empty($params)) {

        return new WP_Error('no_data', 'No data received', array('status' => 400));

    }



    $admin_email = carbon_get_theme_option('smtp-email');



    if (empty($admin_email) || !is_email($admin_email)) {

        return new WP_Error(

            'missing_admin_email',

            'Contact form is not configured. Set the admin email in Theme Options.',

            array('status' => 503)

        );

    }



    $form_type = isset($params['formType'])

        ? sanitize_text_field($params['formType'])

        : (isset($params['form_type']) ? sanitize_text_field($params['form_type']) : 'contact');

    $is_newsletter = ($form_type === 'newsletter');



    $name = isset($params['fullName'])

        ? sanitize_text_field($params['fullName'])

        : (isset($params['name']) ? sanitize_text_field($params['name']) : '');

    $user_email = isset($params['email']) ? sanitize_email($params['email']) : '';

    $referral_source = isset($params['referralSource']) ? sanitize_text_field($params['referralSource']) : '';

    $project_goals = isset($params['projectGoals']) ? sanitize_text_field($params['projectGoals']) : '';

    $organization = isset($params['organization']) ? sanitize_text_field($params['organization']) : '';

    $phone = isset($params['phone']) ? sanitize_text_field($params['phone']) : '';



    if (empty($user_email) || !is_email($user_email)) {

        return new WP_Error('invalid_email', 'A valid email is required.', array('status' => 400));

    }



    if ($is_newsletter) {

        if (empty($name)) {

            $name = __('Newsletter subscriber', 'headless');

        }



        $admin_subject = __('New Newsletter Subscription', 'headless');

        $admin_message = __("You have a new newsletter subscription:\n\n", 'headless') .

            "Email: $user_email\n";



        $user_subject = __('Thanks for subscribing to DeployBuddy', 'headless');

        $user_message = __("Hi,\n\n", 'headless') .

            __("Thanks for joining the DeployBuddy newsletter. You'll receive product updates, guides, and release notes in your inbox.\n\n", 'headless') .

            "Email: $user_email\n";

    } else {

        if (empty($name)) {

            return new WP_Error('missing_name', 'Name is required.', array('status' => 400));

        }



        $admin_subject = 'New Contact Form Submission';

        $admin_message = "You have a new contact form submission:\n\n" .

            "Name: $name\n" .

            "Email: $user_email\n";



        if (!empty($organization)) {

            $admin_message .= "Organization: $organization\n";

        }

        if (!empty($phone)) {

            $admin_message .= "Phone: $phone\n";

        }

        if (!empty($referral_source)) {

            $admin_message .= "Referral Source: $referral_source\n";

        }

        if (!empty($project_goals)) {

            $admin_message .= "Project/Goals:\n$project_goals\n";

        }



        $user_subject = 'Thank you for contacting us';

        $user_message = "Hi $name,\n\n" .

            "Thank you for reaching out. We have received your message and will get back to you soon.\n\n" .

            "Here is a copy of your submission details:\n" .

            "Name: $name\n" .

            "Email: $user_email\n";



        if (!empty($organization)) {

            $user_message .= "Organization: $organization\n";

        }

        if (!empty($phone)) {

            $user_message .= "Phone: $phone\n";

        }

        if (!empty($referral_source)) {

            $user_message .= "Referral Source: $referral_source\n";

        }

        if (!empty($project_goals)) {

            $user_message .= "Project/Goals:\n$project_goals\n";

        }

    }



    $admin_headers = array();

    if (!empty($user_email)) {

        $admin_headers[] = 'Reply-To: ' . $user_email;

    }



    $user_headers = array();

    if (!empty($admin_email)) {

        $user_headers[] = 'Reply-To: ' . $admin_email;

    }



    $admin_sent = wp_mail($admin_email, $admin_subject, $admin_message, $admin_headers);



    $user_sent = true;

    if (!empty($user_email)) {

        $user_sent = wp_mail($user_email, $user_subject, $user_message, $user_headers);

    }



    if (!$admin_sent) {

        return new WP_Error(

            'mail_failed',

            'Unable to send the notification email. Please try again later.',

            array('status' => 500)

        );

    }



    $success_message = $is_newsletter

        ? __('Thanks for subscribing! Check your inbox for a confirmation email.', 'headless')

        : __('Data received and emails sent successfully. Thanks for contacting us.', 'headless');



    return new WP_REST_Response(array(

        'success' => true,

        'message' => $success_message,

        'data' => array(

            'email' => $user_email,

            'formType' => $form_type,

            'userEmailSent' => $user_sent,

        ),

    ), 200);

}

