<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/countries.php';
require_once __DIR__ . '/../lib/View.php';
require_once __DIR__ . '/../lib/PageRepository.php';
require_once __DIR__ . '/../lib/Mailer.php';
require_once __DIR__ . '/../lib/InquiryRepository.php';
require_once __DIR__ . '/../lib/SettingsRepository.php';

$pdo = $GLOBALS['pdo'];
$view = new App\Lib\View($pdo);
$pageRepo = new App\Lib\PageRepository($pdo);
$inquiryRepo = new App\Lib\InquiryRepository($pdo);
$settingsRepo = new App\Lib\SettingsRepository($pdo);

$error_message = '';
$success_message = '';
$debug_output = '';

// Dynamic content from admin panel
$contact_page_content = $pageRepo->findPublishedBySlug('contact');
$contact_page_title = $contact_page_content['title'] ?? 'Contact Us';
$contact_page_intro_content = $contact_page_content['content'] ?? '<p class="text-center text-gray-600 mb-12 max-w-2xl mx-auto">Experience the perfect blend of luxury and comfort at Hotel Vicenza Istanbul. We are here to assist you with reservations, inquiries, and any questions you may have.</p>';

// Dynamic settings
$contact_settings = $settingsRepo->getContactSettings();
$whatsapp_number = preg_replace('/[^0-9+]/', '', $contact_settings['whatsapp_number'] ?? '+905551234567');
$map_iframe_code = $contact_settings['contact_map_iframe'] ?? '';
$contact_phone = $contact_settings['contact_phone'] ?? '+90 (212) 555 12 34';
$contact_email = $settingsRepo->getSetting('contact_email') ?? 'info@hotelvicenza.com';
$hotel_name = $settingsRepo->getSetting('site_name') ?? 'Hotel Vicenza Istanbul';

// WhatsApp message with dynamic subject
$whatsapp_message_subject = $_GET['subject'] ?? ($_POST['subject'] ?? 'General Inquiry');
$whatsapp_message = "Hello " . $hotel_name . ", I would like to get information about '" . htmlspecialchars($whatsapp_message_subject) . "'.";

// Form processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $country_code = trim($_POST['country_code'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? 'General Inquiry');
    $message = trim($_POST['message'] ?? '');

    // Form validation
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = "Name, Email address and Message are required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } elseif (strlen($name) < 2) {
        $error_message = "Name must be at least 2 characters long.";
    } elseif (strlen($message) < 10) {
        $error_message = "Message must be at least 10 characters long.";
    } else {
        // Determine inquiry type
        $inquiryType = 'contact';
        $inquirySourceId = null;

        if (isset($_POST['tour_id']) && !empty($_POST['tour_id'])) {
            $inquiryType = 'event';
            $inquirySourceId = (int)$_POST['tour_id'];
        } elseif (isset($_POST['service_id']) && !empty($_POST['service_id'])) {
            $inquiryType = 'service';
            $inquirySourceId = (int)$_POST['service_id'];
        }

        $inquiryData = [
            'name' => $name,
            'email' => $email,
            'country_code' => $country_code,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message,
            'type' => $inquiryType,
            'source_id' => $inquirySourceId
        ];

        try {
            if ($inquiryRepo->createInquiry($inquiryData)) {
                $success_message = "Thank you for contacting us! Your inquiry has been received successfully. The " . $hotel_name . " team will get back to you as soon as possible.";

                // Send email to admin
                $mail_to_admin = new App\Lib\Mailer($pdo);
                $mail_to_user = new App\Lib\Mailer($pdo);

                // Admin email settings
                $admin_notification_email = $settingsRepo->getSetting('mail_notification_address');

                if ($admin_notification_email && filter_var($admin_notification_email, FILTER_VALIDATE_EMAIL)) {
                    $admin_email_subject = "[" . $hotel_name . "] New Contact Inquiry: " . $subject;
                    $admin_email_body = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px;'>
                        <div style='background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                            <h2 style='margin: 0; font-size: 24px; color: #D4AF37;'>🏨 " . htmlspecialchars($hotel_name) . "</h2>
                            <p style='margin: 5px 0 0 0; opacity: 0.9;'>New Contact Inquiry</p>
                        </div>
                        <div style='padding: 30px;'>
                            <div style='background: #f8fafc; padding: 20px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #D4AF37;'>
                                <h3 style='color: #1e3a8a; margin: 0 0 15px 0; font-size: 18px;'>👤 Guest Information</h3>
                                <table style='width: 100%; border-collapse: collapse;'>
                                    <tr><td style='padding: 8px 0; font-weight: bold; color: #374151;'>Full Name:</td><td style='padding: 8px 0; color: #6b7280;'>" . htmlspecialchars($name) . "</td></tr>
                                    <tr><td style='padding: 8px 0; font-weight: bold; color: #374151;'>Email:</td><td style='padding: 8px 0; color: #6b7280;'>" . htmlspecialchars($email) . "</td></tr>
                                    <tr><td style='padding: 8px 0; font-weight: bold; color: #374151;'>Phone:</td><td style='padding: 8px 0; color: #6b7280;'>" . htmlspecialchars($country_code . ' ' . $phone) . "</td></tr>
                                    <tr><td style='padding: 8px 0; font-weight: bold; color: #374151;'>Subject:</td><td style='padding: 8px 0; color: #6b7280;'>" . htmlspecialchars($subject) . "</td></tr>
                                </table>
                            </div>
                            <div style='background: #ffffff; border: 1px solid #e5e7eb; padding: 20px; border-radius: 6px;'>
                                <h3 style='color: #1e3a8a; margin: 0 0 15px 0; font-size: 18px;'>💬 Message Content</h3>
                                <p style='line-height: 1.6; color: #374151; margin: 0;'>" . nl2br(htmlspecialchars($message)) . "</p>
                            </div>
                            <div style='margin-top: 20px; padding: 15px; background: #fef3c7; border-radius: 6px; text-align: center; border-left: 4px solid #D4AF37;'>
                                <p style='margin: 0; color: #92400e; font-size: 14px;'>This inquiry was submitted on " . date('F j, Y \a\t g:i A') . " via the website contact form.</p>
                            </div>
                        </div>
                    </div>";
                    
                    if (!$mail_to_admin->send($admin_notification_email, $admin_email_subject, $admin_email_body)) {
                        error_log("Admin email sending error: " . $mail_to_admin->getErrorInfo());
                        $debug_output .= "Admin email error: " . $mail_to_admin->getErrorInfo() . "\n";
                    }
                } else {
                    error_log("Admin notification address is invalid or not configured.");
                }

                // Send confirmation email to user
                if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $user_email_subject = $hotel_name . " - Your Inquiry Has Been Received ✓";
                    $user_email_body = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px;'>
                        <div style='background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                            <h2 style='margin: 0; font-size: 24px; color: #1e3a8a;'>🏨 " . htmlspecialchars($hotel_name) . "</h2>
                            <p style='margin: 5px 0 0 0; opacity: 0.9;'>Thank You For Contacting Us</p>
                        </div>
                        <div style='padding: 30px;'>
                            <h3 style='color: #D4AF37; margin: 0 0 20px 0;'>Dear " . htmlspecialchars($name) . ",</h3>
                            <p style='line-height: 1.6; color: #374151; margin-bottom: 20px;'>
                                Thank you for your interest in " . $hotel_name . ". We have successfully received your inquiry and our expert team will respond to you as soon as possible.
                            </p>
                            
                            <div style='background: #f0f9ff; padding: 20px; border-radius: 6px; border-left: 4px solid #1e3a8a; margin: 20px 0;'>
                                <h4 style='color: #1e3a8a; margin: 0 0 10px 0;'>📋 Your Inquiry Details:</h4>
                                <ul style='margin: 0; padding-left: 20px; line-height: 1.6; color: #374151;'>
                                    <li><strong>Subject:</strong> " . htmlspecialchars($subject) . "</li>
                                    <li><strong>Date:</strong> " . date('F j, Y \a\t g:i A') . "</li>
                                    <li><strong>Message:</strong> " . htmlspecialchars(mb_strimwidth($message, 0, 100, '...')) . "</li>
                                </ul>
                            </div>
                            
                            <div style='background: #fef7e7; padding: 20px; border-radius: 6px; text-align: center; margin: 20px 0; border-left: 4px solid #D4AF37;'>
                                <h4 style='color: #B8860B; margin: 0 0 10px 0;'>🚀 Quick Contact</h4>
                                <p style='margin: 0 0 15px 0; color: #374151;'>For urgent matters, you can reach us through the following channels:</p>
                                <div style='margin: 15px 0;'>
                                    <a href='tel:" . htmlspecialchars($contact_phone) . "' style='display: inline-block; background: #1e3a8a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>📞 " . htmlspecialchars($contact_phone) . "</a>
                                    <a href='https://wa.me/" . htmlspecialchars(str_replace([' ', '+'], '', $whatsapp_number)) . "' style='display: inline-block; background: #25D366; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>💬 WhatsApp</a>
                                </div>
                            </div>
                            
                            <p style='line-height: 1.6; color: #6b7280; margin: 20px 0 0 0; font-size: 14px; text-align: center;'>
                                We look forward to welcoming you to the heart of historical Istanbul in Laleli.<br>
                                <strong>" . htmlspecialchars($hotel_name) . " Team</strong>
                            </p>
                        </div>
                    </div>";

                    if (!$mail_to_user->send($email, $user_email_subject, $user_email_body)) {
                        error_log("User confirmation email error: " . $mail_to_user->getErrorInfo());
                        $debug_output .= "User email error: " . $mail_to_user->getErrorInfo() . "\n";
                    }
                }

                // Clear form data after successful submission
                $_POST = [];
                
            } else {
                $error_message = "An unexpected error occurred while saving your inquiry. Please try again.";
            }
        } catch (\PDOException $e) {
            $error_message = "A database error occurred. Please try again later.";
            error_log("Database error while saving inquiry: " . $e->getMessage());
            $debug_output .= "PDO Error: " . $e->getMessage() . "\n";
        } catch (\Exception $e) {
            $error_message = "An unexpected error occurred while sending your message. Please try again later.";
            error_log("General error (likely Mailer): " . $e->getMessage());
            $debug_output .= "General Error: " . $e->getMessage() . "\n";
        }
    }
}

// Get menu pages
$menu_pages = $pageRepo->getMenuPages();

// Form default values
$form_name = $_POST['name'] ?? '';
$form_email = $_POST['email'] ?? '';
$form_country_code = $_POST['country_code'] ?? '+90';
$form_phone = $_POST['phone'] ?? '';
$form_subject = $_GET['subject'] ?? ($_POST['subject'] ?? '');
$form_message = $_POST['message'] ?? '';

// URL parameters
$tour_id_param = $_GET['tour_id'] ?? null;
$service_id_param = $_GET['service_id'] ?? null;

// Data to send to template
$data = [
    'title' => $contact_page_title,
    'intro_content' => $contact_page_intro_content,
    'menu_pages' => $menu_pages,
    'error_message' => $error_message,
    'success_message' => $success_message,
    'form_name' => $form_name,
    'form_email' => $form_email,
    'form_country_code' => $form_country_code,
    'form_phone' => $form_phone,
    'form_subject' => $form_subject,
    'form_message' => $form_message,
    'tour_id_param' => $tour_id_param,
    'service_id_param' => $service_id_param,
    'whatsapp_number' => $whatsapp_number,
    'map_iframe_code' => $map_iframe_code,
    'contact_phone' => $contact_phone,
    'contact_email' => $contact_email,
    'hotel_name' => $hotel_name,
    'whatsapp_message' => $whatsapp_message,
    'debug_output' => $debug_output
];

$view->render('pages/iletisim_form.php', $data);