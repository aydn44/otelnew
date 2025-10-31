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

// Sayfa içeriğini çek
$contact_page_content = $pageRepo->findPublishedBySlug('iletisim');
$contact_page_title = $contact_page_content['title'] ?? 'İletişim';
$contact_page_intro_content = $contact_page_content['content'] ?? '<p class="text-center text-gray-600 mb-12 max-w-2xl mx-auto">Sorularınız, önerileriniz veya rezervasyon talepleriniz için bizimle iletişime geçmekten çekinmeyin. Size yardımcı olmaktan mutluluk duyarız.</p>';

// İletişim ayarlarını çek
$contact_settings = $settingsRepo->getContactSettings();
$whatsapp_number = preg_replace('/[^0-9+]/', '', $contact_settings['whatsapp_number'] ?? '+905551234567');
$map_iframe_code = $contact_settings['contact_map_iframe'] ?? '';
$contact_phone = $contact_settings['contact_phone'] ?? '+90 (212) 555 12 34';
$contact_email = $contact_settings['contact_email'] ?? 'info@hotel.com';
$contact_address = $contact_settings['contact_address'] ?? 'İstanbul, Türkiye';
$hotel_name = $settingsRepo->getSetting('site_name') ?? 'Hotel';

// WhatsApp mesajı
$whatsapp_message_subject = $_GET['subject'] ?? ($_POST['subject'] ?? 'Genel Bilgi Talebi');
$whatsapp_message = "Merhaba, '" . htmlspecialchars($whatsapp_message_subject) . "' hakkında bilgi almak istiyorum.";

// Form işleme
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $country_code = trim($_POST['country_code'] ?? '+90');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? 'Genel Bilgi Talebi');
    $message = trim($_POST['message'] ?? '');

    // Validasyon
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = "Adınız, E-posta adresiniz ve Mesajınız zorunludur.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Geçerli bir e-posta adresi giriniz.";
    } elseif (strlen($name) < 2) {
        $error_message = "Ad Soyad en az 2 karakter olmalıdır.";
    } elseif (strlen($message) < 10) {
        $error_message = "Mesaj en az 10 karakter olmalıdır.";
    } else {
        // Talep tipini belirle
        $inquiryType = 'contact';
        $inquirySourceId = null;

        if (isset($_POST['tour_id']) && !empty($_POST['tour_id'])) {
            $inquiryType = 'event';
            $inquirySourceId = (int)$_POST['tour_id'];
        } elseif (isset($_POST['service_id']) && !empty($_POST['service_id'])) {
            $inquiryType = 'service';
            $inquirySourceId = (int)$_POST['service_id'];
        }

        // DOĞRU: Array olarak hazırla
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
            // DOĞRU: Array'i gönder
            if ($inquiryRepo->createInquiry($inquiryData)) {
                $success_message = "Bilgi talebiniz başarıyla alınmıştır. " . $hotel_name . " ekibimiz en kısa sürede size geri dönüş yapacaktır.";

                // Admin'e mail gönder
                $admin_notification_email = $settingsRepo->getSetting('mail_notification_address');

                if ($admin_notification_email && filter_var($admin_notification_email, FILTER_VALIDATE_EMAIL)) {
                    try {
                        $mail_to_admin = new App\Lib\Mailer($pdo);
                        
                        $admin_email_subject = "[" . $hotel_name . "] Yeni İletişim Talebi: " . $subject;
                        $admin_email_body = "
                        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px;'>
                            <div style='background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                                <h2 style='margin: 0; font-size: 24px;'>🏨 " . htmlspecialchars($hotel_name) . "</h2>
                                <p style='margin: 10px 0 0 0; font-size: 14px; opacity: 0.9;'>Yeni İletişim Talebi</p>
                            </div>
                            
                            <div style='padding: 30px; background-color: #ffffff;'>
                                <h3 style='color: #1e40af; margin-top: 0; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;'>📋 Talep Detayları</h3>
                                
                                <table style='width: 100%; border-collapse: collapse;'>
                                    <tr style='border-bottom: 1px solid #f3f4f6;'>
                                        <td style='padding: 12px 0; font-weight: bold; color: #4b5563; width: 35%;'>👤 Gönderen:</td>
                                        <td style='padding: 12px 0; color: #1f2937;'>" . htmlspecialchars($name) . "</td>
                                    </tr>
                                    <tr style='border-bottom: 1px solid #f3f4f6;'>
                                        <td style='padding: 12px 0; font-weight: bold; color: #4b5563;'>📧 E-posta:</td>
                                        <td style='padding: 12px 0;'><a href='mailto:" . htmlspecialchars($email) . "' style='color: #2563eb; text-decoration: none;'>" . htmlspecialchars($email) . "</a></td>
                                    </tr>
                                    <tr style='border-bottom: 1px solid #f3f4f6;'>
                                        <td style='padding: 12px 0; font-weight: bold; color: #4b5563;'>📱 Telefon:</td>
                                        <td style='padding: 12px 0; color: #1f2937;'>" . htmlspecialchars($country_code . ' ' . $phone) . "</td>
                                    </tr>
                                    <tr style='border-bottom: 1px solid #f3f4f6;'>
                                        <td style='padding: 12px 0; font-weight: bold; color: #4b5563;'>🏷️ Konu:</td>
                                        <td style='padding: 12px 0; color: #1f2937;'>" . htmlspecialchars($subject) . "</td>
                                    </tr>
                                    <tr style='border-bottom: 1px solid #f3f4f6;'>
                                        <td style='padding: 12px 0; font-weight: bold; color: #4b5563;'>📂 Talep Tipi:</td>
                                        <td style='padding: 12px 0; color: #1f2937;'>" . htmlspecialchars(ucfirst($inquiryType)) . "</td>
                                    </tr>
                                </table>
                                
                                <h3 style='color: #1e40af; margin-top: 25px; margin-bottom: 15px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;'>💬 Mesaj</h3>
                                <div style='background-color: #f9fafb; padding: 20px; border-radius: 8px; border-left: 4px solid #3b82f6;'>
                                    <p style='margin: 0; line-height: 1.6; color: #374151; white-space: pre-wrap;'>" . htmlspecialchars($message) . "</p>
                                </div>
                                
                                <div style='margin-top: 30px; padding: 20px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-radius: 8px; text-align: center;'>
                                    <p style='margin: 0 0 15px 0; color: #1e40af; font-size: 14px;'>🔔 Admin panelinden tüm talepleri görüntüleyebilirsiniz</p>
                                    <a href='" . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . "://" . $_SERVER['HTTP_HOST'] . "/admin/inquiries.php' 
                                       style='display: inline-block; padding: 12px 30px; background-color: #2563eb; color: white; text-decoration: none; border-radius: 6px; font-weight: bold;'>
                                        Admin Paneline Git
                                    </a>
                                </div>
                            </div>
                            
                            <div style='background-color: #f9fafb; padding: 20px; text-align: center; border-radius: 0 0 8px 8px; border-top: 1px solid #e5e7eb;'>
                                <p style='margin: 0; color: #6b7280; font-size: 12px;'>Bu e-posta otomatik olarak gönderilmiştir.</p>
                            </div>
                        </div>";

                        $mail_to_admin->send($admin_notification_email, $admin_email_subject, $admin_email_body);
                    } catch (\Exception $e) {
                        error_log("Admin bildirim e-postası gönderilemedi: " . $e->getMessage());
                    }
                }

                // Kullanıcıya onay maili gönder
                try {
                    $mail_to_user = new App\Lib\Mailer($pdo);
                    $user_email_subject = "Mesajınız Alındı - " . $hotel_name;
                    $user_email_body = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                        <div style='background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                            <h2 style='margin: 0;'>🏨 " . htmlspecialchars($hotel_name) . "</h2>
                        </div>
                        <div style='padding: 30px; background-color: #ffffff;'>
                            <p>Sayın " . htmlspecialchars($name) . ",</p>
                            <p>Mesajınız tarafımıza ulaşmıştır. En kısa sürede size geri dönüş yapacağız.</p>
                            <p><strong>Mesajınızın özeti:</strong></p>
                            <p style='background-color: #f3f4f6; padding: 15px; border-radius: 5px;'>" . nl2br(htmlspecialchars($message)) . "</p>
                            <p>Teşekkür ederiz,<br><strong>" . htmlspecialchars($hotel_name) . " Ekibi</strong></p>
                        </div>
                    </div>";

                    $mail_to_user->send($email, $user_email_subject, $user_email_body);
                } catch (\Exception $e) {
                    error_log("Kullanıcı onay e-postası gönderilemedi: " . $e->getMessage());
                }

                // Formu temizle
                $_POST = [];
                
            } else {
                $error_message = "Talep kaydedilirken bir hata oluştu. Lütfen tekrar deneyiniz.";
            }
        } catch (\PDOException $e) {
            $error_message = "Veritabanı hatası oluştu. Lütfen daha sonra tekrar deneyiniz.";
            error_log("Veritabanı hatası: " . $e->getMessage());
        } catch (\Exception $e) {
            $error_message = "Bir hata oluştu. Lütfen daha sonra tekrar deneyiniz.";
            error_log("Genel hata: " . $e->getMessage());
        }
    }
}

// Menü sayfaları
$menu_pages = $pageRepo->getMenuPages();

// Form varsayılan değerleri
$form_name = $_POST['name'] ?? '';
$form_email = $_POST['email'] ?? '';
$form_country_code = $_POST['country_code'] ?? '+90';
$form_phone = $_POST['phone'] ?? '';
$form_subject = $_GET['subject'] ?? ($_POST['subject'] ?? '');
$form_message = $_POST['message'] ?? '';

// URL parametreleri
$tour_id_param = $_GET['tour_id'] ?? null;
$service_id_param = $_GET['service_id'] ?? null;

// View'e gönderilecek veri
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
    'contact_address' => $contact_address,
    'hotel_name' => $hotel_name,
    'whatsapp_message' => $whatsapp_message,
];

$view->render('pages/iletisim_form.php', $data);