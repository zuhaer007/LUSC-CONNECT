<?php
session_start();
require 'database.php';

// ADMIN SECURITY CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: index.php");
    exit();
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/PHPMailer/src/Exception.php';
require 'PHPMailer/PHPMailer/src/PHPMailer.php';
require 'PHPMailer/PHPMailer/src/SMTP.php';

$settings_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // HANDLE ADMIN ACTIONS (Approve, Reject, Ban)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['user_id']) && isset($_POST['action'])) {
            $target_user_id = $_POST['user_id'];
            $action = $_POST['action'];

            if ($action === 'approve') {
                $stmt = $conn->prepare("SELECT full_name, email, user_type, student_id, batch, section FROM users WHERE id = ?");
                $stmt->execute([$target_user_id]);
                $user_to_approve = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user_to_approve) {
                    $u_type = $user_to_approve['user_type'];
                    $u_email = $user_to_approve['email'];
                    $u_name = $user_to_approve['full_name'];

                    if ($u_type === 'new_member') {
                        $update = $conn->prepare("UPDATE users SET status = 'active', user_type = 'regular' WHERE id = ?");
                    } else {
                        $update = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
                    }
                    $update->execute([$target_user_id]);

                    $mail = new PHPMailer(true);
                    try {
                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com';
                        $mail->SMTPAuth = true;
                        $mail->Username = 'zuhaertanjim889@gmail.com';
                        $mail->Password = 'nvwwxsncwhojgivb';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                        $mail->Port = 465;
                        $mail->SMTPOptions = array('ssl' => array('verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true));

                        $mail->setFrom('zuhaertanjim889@gmail.com', 'LUSC Admin');
                        $mail->addAddress($u_email, $u_name);
                        $mail->isHTML(true);

                        if ($u_type === 'new_member') {
                            $mail->Subject = 'Welcome to Leading University Sports Club!';
                            $mail->Body = "
                            <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;'>
                                <div style='background-color: #1C2A48; padding: 20px; text-align: center;'>
                                    <h2 style='color: #ffffff; margin: 0;'>Welcome to LUSC!</h2>
                                </div>
                                <div style='padding: 30px;'>
                                    <p style='font-size: 16px;'>Dear <strong>{$u_name}</strong>,</p>
                                    <p style='font-size: 16px;'>Congratulations! Your membership payment has been verified and your account is now <strong>Approved</strong>.</p>
                                    
                                    <div style='background-color: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #DD282E; margin: 25px 0;'>
                                        <h4 style='margin-top: 0; color: #1C2A48; border-bottom: 1px solid #ddd; padding-bottom: 10px;'>Your Membership Details</h4>
                                        <table style='width: 100%; font-size: 15px;'>
                                            <tr><td style='padding: 5px 0;'><strong>Name:</strong></td><td>{$u_name}</td></tr>
                                            <tr><td style='padding: 5px 0;'><strong>Student ID:</strong></td><td>{$user_to_approve['student_id']}</td></tr>
                                            <tr><td style='padding: 5px 0;'><strong>Batch:</strong></td><td>{$user_to_approve['batch']}</td></tr>
                                            <tr><td style='padding: 5px 0;'><strong>Section:</strong></td><td>{$user_to_approve['section']}</td></tr>
                                        </table>
                                    </div>
                                    
                                    <p style='font-size: 16px;'>You can now log in to the portal to view your dashboard, register for events, and connect with the community.</p>
                                    <br>
                                    <p style='font-size: 16px; margin-bottom: 0;'>Best Regards,</p>
                                    <p style='font-size: 16px; font-weight: bold; color: #1C2A48; margin-top: 5px;'>LUSC Admin Team</p>
                                </div>
                            </div>
                        ";
                        }

                        elseif ($u_type === 'alumni') {
                            $mail->Subject = 'Your LUSC Alumni Account is Approved!';
                            $mail->Body = "
                            <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;'>
                                <div style='background-color: #1C2A48; padding: 20px; text-align: center;'>
                                    <h2 style='color: #ffffff; margin: 0;'>Welcome Back to LUSC!</h2>
                                </div>
                                <div style='padding: 30px;'>
                                    <p style='font-size: 16px;'>Dear <strong>{$u_name}</strong>,</p>
                                    <p style='font-size: 16px;'>We are thrilled to let you know that your Alumni account has been successfully <strong>Approved</strong>.</p>
                                    <p style='font-size: 16px;'>Thank you for continuing to be a part of the Leading University Sports Club legacy. Your guidance and presence mean a lot to the current members.</p>
                                    <p style='font-size: 16px;'>You can now log in to the portal to update your profile, check the gallery, and see what the club is up to!</p>
                                    <br>
                                    <p style='font-size: 16px; margin-bottom: 0;'>Best Regards,</p>
                                    <p style='font-size: 16px; font-weight: bold; color: #1C2A48; margin-top: 5px;'>LUSC Admin Team</p>
                                </div>
                            </div>
                        ";
                        }

                        $mail->send();
                    } catch (Exception $e) {
                        error_log("Approval email failed to send: " . $mail->ErrorInfo);
                    }
                }

            } elseif ($action === 'reject' || $action === 'ban') {
                $update = $conn->prepare("UPDATE users SET status = 'banned' WHERE id = ?");
                $update->execute([$target_user_id]);
            }

            header("Location: admindashboard.php");
            exit();
        }
    }

    // WEBSITE SETTINGS 
    if (isset($_POST['update_settings'])) {
        $desc = trim($_POST['short_description']);
        $addr = trim($_POST['address']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $fb = trim($_POST['facebook']);
        $in = trim($_POST['linkedin']);
        $ig = trim($_POST['instagram']);
        $dc = trim($_POST['discord']);

        $sql = "UPDATE website_settings SET short_description=?, address=?, phone=?, email=?, facebook=?, linkedin=?, instagram=?, discord=? WHERE id=1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$desc, $addr, $phone, $email, $fb, $in, $ig, $dc]);

        $settings_success = "Website settings updated successfully!";
    }
}

// FETCH DATA FOR DASHBOARD
$stmtPending = $conn->prepare("SELECT * FROM users WHERE status = 'pending_approval' ORDER BY created_at DESC");
$stmtPending->execute();
$pendingUsers = $stmtPending->fetchAll(PDO::FETCH_ASSOC);

$stmtActive = $conn->prepare("SELECT * FROM users WHERE status = 'active' AND user_type != 'admin' ORDER BY created_at DESC");
$stmtActive->execute();
$activeUsers = $stmtActive->fetchAll(PDO::FETCH_ASSOC);

// Fetch current website settings
$stmtSettings = $conn->prepare("SELECT * FROM website_settings WHERE id = 1");
$stmtSettings->execute();
$settings = $stmtSettings->fetch(PDO::FETCH_ASSOC);

$admin_name = $_SESSION['full_name'] ?? 'Super Admin';
$admin_photo = !empty($_SESSION['profile_photo']) ? $_SESSION['profile_photo'] : 'https://ui-avatars.com/api/?name=' . urlencode($admin_name) . '&background=1C2A48&color=fff';



// HANDLE CONTACT MESSAGE ACTIONS (Delete & Reply)
if (isset($_POST['delete_msg_id'])) {
    $del_id = $_POST['delete_msg_id'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: admindashboard.php");
    exit();
}

if (isset($_POST['send_reply'])) {
    $msg_id = $_POST['msg_id'];
    $to_email = $_POST['to_email'];
    $to_name = $_POST['to_name'];
    $subject = $_POST['reply_subject'];
    $reply_body = $_POST['reply_body'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'zuhaertanjim889@gmail.com';
        $mail->Password = 'nvwwxsncwhojgivb';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        $mail->SMTPOptions = array('ssl' => array('verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true));

        $mail->setFrom('zuhaertanjim889@gmail.com', 'LUSC Admin');
        $mail->addAddress($to_email, $to_name);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br(htmlspecialchars($reply_body));

        $mail->send();

        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = ?");
        $stmt->execute([$msg_id]);

        $settings_success = "Reply sent successfully!";
    } catch (Exception $e) {
        $error = "Reply could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Fetch Messages
$stmtMessages = $conn->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
$stmtMessages->execute();
$messages = $stmtMessages->fetchAll(PDO::FETCH_ASSOC);


// --- HANDLE BANNER ACTIONS (Add, Update, Delete) ---
// ADD BANNER
if (isset($_POST['add_banner'])) {
    $b_title = trim($_POST['banner_title']);
    $b_desc = trim($_POST['banner_desc']);

    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/banners/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['banner_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $file_name = uniqid('banner_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $destination)) {
                $stmt = $conn->prepare("INSERT INTO home_banners (title, description, image_path) VALUES (?, ?, ?)");
                $stmt->execute([$b_title, $b_desc, $destination]);
                $settings_success = "Banner added successfully!";
            }
        }
    }
}

// DELETE BANNER
if (isset($_POST['delete_banner_id'])) {
    $del_id = $_POST['delete_banner_id'];

    $stmt = $conn->prepare("SELECT image_path FROM home_banners WHERE id = ?");
    $stmt->execute([$del_id]);
    $img_path = $stmt->fetchColumn();

    if ($img_path && file_exists($img_path)) {
        unlink($img_path); 
    }

    $stmt = $conn->prepare("DELETE FROM home_banners WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: admindashboard.php");
    exit();
}

// EDIT BANNER
if (isset($_POST['edit_banner'])) {
    $e_id = $_POST['banner_id'];
    $e_title = trim($_POST['edit_title']);
    $e_desc = trim($_POST['edit_desc']);

    if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] === UPLOAD_ERR_OK) {

        $upload_dir = 'uploads/banners/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['edit_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {

            $stmt = $conn->prepare("SELECT image_path FROM home_banners WHERE id = ?");
            $stmt->execute([$e_id]);
            $old_path = $stmt->fetchColumn();
            if ($old_path && file_exists($old_path))
                unlink($old_path);


            $file_name = uniqid('banner_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;
            move_uploaded_file($_FILES['edit_image']['tmp_name'], $destination);

            $stmt = $conn->prepare("UPDATE home_banners SET title=?, description=?, image_path=? WHERE id=?");
            $stmt->execute([$e_title, $e_desc, $destination, $e_id]);
        }
    } else {
        $stmt = $conn->prepare("UPDATE home_banners SET title=?, description=? WHERE id=?");
        $stmt->execute([$e_title, $e_desc, $e_id]);
    }
    header("Location: admindashboard.php");
    exit();
}

// Fetch Banners
$stmtBanners = $conn->prepare("SELECT * FROM home_banners ORDER BY created_at DESC");
$stmtBanners->execute();
$banners = $stmtBanners->fetchAll(PDO::FETCH_ASSOC);


// HANDLE EVENT ACTIONS (Add, Update, Delete)

// ADD EVENT
if (isset($_POST['add_event'])) {
    $e_title = trim($_POST['event_title']);
    $e_link = trim($_POST['event_link']);

    if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/events/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['event_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $file_name = uniqid('event_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['event_image']['tmp_name'], $destination)) {
                $stmt = $conn->prepare("INSERT INTO events (title, image_path, social_link) VALUES (?, ?, ?)");
                $stmt->execute([$e_title, $destination, $e_link]);
                $settings_success = "Event added successfully!";
            }
        }
    }
}

// DELETE EVENT
if (isset($_POST['delete_event_id'])) {
    $del_id = $_POST['delete_event_id'];

    $stmt = $conn->prepare("SELECT image_path FROM events WHERE id = ?");
    $stmt->execute([$del_id]);
    $img_path = $stmt->fetchColumn();

    if ($img_path && file_exists($img_path)) {
        unlink($img_path);
    }

    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: admindashboard.php");
    exit();
}

// EDIT EVENT
if (isset($_POST['edit_event'])) {
    $e_id = $_POST['event_id'];
    $e_title = trim($_POST['edit_event_title']);
    $e_link = trim($_POST['edit_event_link']);

    if (isset($_FILES['edit_event_image']) && $_FILES['edit_event_image']['error'] === UPLOAD_ERR_OK) {

        $upload_dir = 'uploads/events/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['edit_event_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {

            $stmt = $conn->prepare("SELECT image_path FROM events WHERE id = ?");
            $stmt->execute([$e_id]);
            $old_path = $stmt->fetchColumn();
            if ($old_path && file_exists($old_path))
                unlink($old_path);


            $file_name = uniqid('event_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;
            move_uploaded_file($_FILES['edit_event_image']['tmp_name'], $destination);

            $stmt = $conn->prepare("UPDATE events SET title=?, image_path=?, social_link=? WHERE id=?");
            $stmt->execute([$e_title, $destination, $e_link, $e_id]);
        }
    } else {

        $stmt = $conn->prepare("UPDATE events SET title=?, social_link=? WHERE id=?");
        $stmt->execute([$e_title, $e_link, $e_id]);
    }
    header("Location: admindashboard.php");
    exit();
}

// Fetch Events
$stmtEvents = $conn->prepare("SELECT * FROM events ORDER BY created_at DESC");
$stmtEvents->execute();
$events_list = $stmtEvents->fetchAll(PDO::FETCH_ASSOC);


// HANDLE GALLERY ACTIONS (Upload, Delete)

$settings_error = ''; 

// ADD GALLERY IMAGES
if (isset($_POST['upload_gallery'])) {
    $uploaded_files = $_FILES['gallery_files'];
    $file_count = count($uploaded_files['name']);

    if ($file_count > 20) {
        $settings_error = "You can only upload a maximum of 20 images at a time.";
    } else {
        $upload_dir = 'uploads/gallery/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $success_count = 0;

        for ($i = 0; $i < $file_count; $i++) {
            if ($uploaded_files['error'][$i] === UPLOAD_ERR_OK) {
                $file_ext = strtolower(pathinfo($uploaded_files['name'][$i], PATHINFO_EXTENSION));

                if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {

                    $file_name = uniqid('gallery_') . '_' . $i . '.' . $file_ext;
                    $destination = $upload_dir . $file_name;

                    if (move_uploaded_file($uploaded_files['tmp_name'][$i], $destination)) {
                        $stmt = $conn->prepare("INSERT INTO gallery (image_path) VALUES (?)");
                        $stmt->execute([$destination]);
                        $success_count++;
                    }
                }
            }
        }
        if ($success_count > 0) {
            $settings_success = "$success_count image(s) successfully added to the gallery!";
        }
    }
}

// DELETE GALLERY IMAGE
if (isset($_POST['delete_gallery_id'])) {
    $del_id = $_POST['delete_gallery_id'];

    $stmt = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
    $stmt->execute([$del_id]);
    $img_path = $stmt->fetchColumn();

    if ($img_path && file_exists($img_path)) {
        unlink($img_path);
    }


    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: admindashboard.php");
    exit();
}

// Fetch Gallery Images
$stmtGallery = $conn->prepare("SELECT * FROM gallery ORDER BY created_at DESC");
$stmtGallery->execute();
$gallery_images = $stmtGallery->fetchAll(PDO::FETCH_ASSOC);


// HANDLE ANNOUNCEMENT ACTIONS (Add, Update, Delete)

// ADD ANNOUNCEMENT
if (isset($_POST['add_announcement'])) {
    $a_title = trim($_POST['title']);
    $a_date = $_POST['event_date'];
    $a_time = $_POST['event_time'];
    $a_venue = trim($_POST['venue']);
    $a_link = trim($_POST['form_link']);
    $a_desc = trim($_POST['description']);
    $image_path = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/announcements/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $file_name = uniqid('announce_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image_path = $destination;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO announcements (title, event_date, event_time, venue, description, form_link, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$a_title, $a_date, $a_time, $a_venue, $a_desc, $a_link, $image_path]);
    $settings_success = "Announcement posted successfully!";
}

// DELETE ANNOUNCEMENT
if (isset($_POST['delete_announcement_id'])) {
    $del_id = $_POST['delete_announcement_id'];

    $stmt = $conn->prepare("SELECT image_path FROM announcements WHERE id = ?");
    $stmt->execute([$del_id]);
    $img_path = $stmt->fetchColumn();
    if ($img_path && file_exists($img_path))
        unlink($img_path);

    $stmt = $conn->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: admindashboard.php");
    exit();
}

// EDIT ANNOUNCEMENT
if (isset($_POST['edit_announcement'])) {
    $e_id = $_POST['announcement_id'];
    $e_title = trim($_POST['edit_title']);
    $e_date = $_POST['edit_date'];
    $e_time = $_POST['edit_time'];
    $e_venue = trim($_POST['edit_venue']);
    $e_link = trim($_POST['edit_link']);
    $e_desc = trim($_POST['edit_desc']);

    if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/announcements/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['edit_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {

            $stmt = $conn->prepare("SELECT image_path FROM announcements WHERE id = ?");
            $stmt->execute([$e_id]);
            $old_path = $stmt->fetchColumn();
            if ($old_path && file_exists($old_path))
                unlink($old_path);

            $file_name = uniqid('announce_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;
            move_uploaded_file($_FILES['edit_image']['tmp_name'], $destination);

            $stmt = $conn->prepare("UPDATE announcements SET title=?, event_date=?, event_time=?, venue=?, description=?, form_link=?, image_path=? WHERE id=?");
            $stmt->execute([$e_title, $e_date, $e_time, $e_venue, $e_desc, $e_link, $destination, $e_id]);
        }
    } else {
        $stmt = $conn->prepare("UPDATE announcements SET title=?, event_date=?, event_time=?, venue=?, description=?, form_link=? WHERE id=?");
        $stmt->execute([$e_title, $e_date, $e_time, $e_venue, $e_desc, $e_link, $e_id]);
    }
    header("Location: admindashboard.php");
    exit();
}

// Fetch Announcements
$stmtAnnouncements = $conn->prepare("SELECT * FROM announcements ORDER BY event_date DESC, event_time DESC");
$stmtAnnouncements->execute();
$announcements = $stmtAnnouncements->fetchAll(PDO::FETCH_ASSOC);


// HANDLE COMMITTEE ACTIONS (Add, Delete)

// ADD COMMITTEE MEMBER
if (isset($_POST['add_committee'])) {
    $c_type = $_POST['committee_type'];
    $c_name = trim($_POST['name']);
    $c_desig = trim($_POST['designation']);

    $c_uni_desig = trim($_POST['university_designation'] ?? '');
    $c_term = trim($_POST['term'] ?? '');
    $c_priority = !empty($_POST['priority']) ? (int) $_POST['priority'] : 99; 

    $c_fb = trim($_POST['facebook'] ?? '');
    $c_li = trim($_POST['linkedin'] ?? '');
    $c_email = trim($_POST['email'] ?? '');
    $c_wa = trim($_POST['whatsapp'] ?? '');
    $image_path = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/committee/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $file_name = uniqid('comm_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image_path = $destination;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO committee (name, designation, university_designation, term, committee_type, priority, facebook, linkedin, email, whatsapp, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$c_name, $c_desig, $c_uni_desig, $c_term, $c_type, $c_priority, $c_fb, $c_li, $c_email, $c_wa, $image_path]);
    $settings_success = "Committee member added successfully!";
}

// DELETE COMMITTEE MEMBER
if (isset($_POST['delete_committee_id'])) {
    $del_id = $_POST['delete_committee_id'];

    $stmt = $conn->prepare("SELECT image_path FROM committee WHERE id = ?");
    $stmt->execute([$del_id]);
    $img_path = $stmt->fetchColumn();
    if ($img_path && file_exists($img_path))
        unlink($img_path);

    $stmt = $conn->prepare("DELETE FROM committee WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: admindashboard.php");
    exit();
}

// FETCH COMMITTEE MEMBERS
$stmtAdv = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'advisory' ORDER BY priority ASC, created_at ASC");
$stmtAdv->execute();
$advisory_members = $stmtAdv->fetchAll(PDO::FETCH_ASSOC);

$stmtSteer = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'steering' ORDER BY priority ASC, created_at ASC");
$stmtSteer->execute();
$steering_members = $stmtSteer->fetchAll(PDO::FETCH_ASSOC);

// Mid & Exec
$stmtMid = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'mid_level' ORDER BY created_at ASC");
$stmtMid->execute();
$mid_members = $stmtMid->fetchAll(PDO::FETCH_ASSOC);

$stmtExec = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'executive' ORDER BY created_at ASC");
$stmtExec->execute();
$exec_members = $stmtExec->fetchAll(PDO::FETCH_ASSOC);


// HANDLE REVIEW ACTIONS (Approve, Reject, Delete)
if (isset($_POST['review_action']) && isset($_POST['review_id'])) {
    $r_id = $_POST['review_id'];
    $r_action = $_POST['review_action'];

    if ($r_action === 'approve') {
        $stmt = $conn->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
        $stmt->execute([$r_id]);
    } elseif ($r_action === 'reject') {
        $stmt = $conn->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$r_id]);
    }
    header("Location: admindashboard.php");
    exit();
}

// Delete Review
if (isset($_POST['delete_review_id'])) {
    $stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$_POST['delete_review_id']]);
    header("Location: admindashboard.php");
    exit();
}

// Fetch all reviews
$stmtReviews = $conn->prepare("
    SELECT r.*, u.full_name, u.profile_photo, u.user_type 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    ORDER BY r.created_at DESC
");
$stmtReviews->execute();
$all_reviews = $stmtReviews->fetchAll(PDO::FETCH_ASSOC);


// HANDLE COMMITTEE SPEECHES (Add, Update, Delete)

// ADD SPEECH
if (isset($_POST['add_speech'])) {
    $s_name = trim($_POST['speaker_name']);
    $s_desig = trim($_POST['speaker_designation']);
    $s_speech = trim($_POST['speaker_speech']);

    if (isset($_FILES['speaker_image']) && $_FILES['speaker_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/speeches/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['speaker_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $file_name = uniqid('speech_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['speaker_image']['tmp_name'], $destination)) {
                $stmt = $conn->prepare("INSERT INTO committee_speeches (name, designation, speech, image_path) VALUES (?, ?, ?, ?)");
                $stmt->execute([$s_name, $s_desig, $s_speech, $destination]);
                $settings_success = "Message added successfully!";
            }
        }
    }
}

// DELETE SPEECH
if (isset($_POST['delete_speech_id'])) {
    $del_id = $_POST['delete_speech_id'];

    $stmt = $conn->prepare("SELECT image_path FROM committee_speeches WHERE id = ?");
    $stmt->execute([$del_id]);
    $img_path = $stmt->fetchColumn();
    if ($img_path && file_exists($img_path))
        unlink($img_path);

    $stmt = $conn->prepare("DELETE FROM committee_speeches WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: admindashboard.php");
    exit();
}

// EDIT SPEECH
if (isset($_POST['edit_speech'])) {
    $e_id = $_POST['speech_id'];
    $e_name = trim($_POST['edit_speaker_name']);
    $e_desig = trim($_POST['edit_speaker_desig']);
    $e_speech = trim($_POST['edit_speaker_speech']);

    if (isset($_FILES['edit_speaker_image']) && $_FILES['edit_speaker_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/speeches/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['edit_speaker_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {

            $stmt = $conn->prepare("SELECT image_path FROM committee_speeches WHERE id = ?");
            $stmt->execute([$e_id]);
            $old_path = $stmt->fetchColumn();
            if ($old_path && file_exists($old_path))
                unlink($old_path);

            $file_name = uniqid('speech_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;
            move_uploaded_file($_FILES['edit_speaker_image']['tmp_name'], $destination);

            $stmt = $conn->prepare("UPDATE committee_speeches SET name=?, designation=?, speech=?, image_path=? WHERE id=?");
            $stmt->execute([$e_name, $e_desig, $e_speech, $destination, $e_id]);
        }
    } else {
        $stmt = $conn->prepare("UPDATE committee_speeches SET name=?, designation=?, speech=? WHERE id=?");
        $stmt->execute([$e_name, $e_desig, $e_speech, $e_id]);
    }
    header("Location: admindashboard.php");
    exit();
}

// Fetch Speeches
$stmtSpeeches = $conn->prepare("SELECT * FROM committee_speeches ORDER BY created_at ASC");
$stmtSpeeches->execute();
$speeches = $stmtSpeeches->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LUSC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light admin-body">

    <div class="d-flex" id="admin-wrapper">

        <aside class="admin-sidebar bg-primary text-white shadow-sm" id="sidebar">
            <div
                class="sidebar-header d-flex align-items-center justify-content-center py-4 border-bottom border-light border-opacity-25">
                <img src="img/logo.png" alt="Logo" class="admin-logo bg-white p-1 rounded">
                <h5 class="ms-2 mb-0 fw-bold d-none d-md-block">Admin Panel</h5>
            </div>

            <div class="sidebar-nav py-3">
                <div class="nav flex-column nav-pills me-3 w-100 px-2" id="v-pills-tab" role="tablist"
                    aria-orientation="vertical">

                    <button class="nav-link active admin-nav-link text-start mb-2" id="v-pills-users-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-users" type="button" role="tab">
                        <i class="fas fa-users fa-fw me-2"></i><span class="d-none d-md-inline">User Management</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-settings-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab">
                        <i class="fas fa-cogs fa-fw me-2"></i><span class="d-none d-md-inline">Website Info</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-banner-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-banner" type="button" role="tab">
                        <i class="fas fa-images fa-fw me-2"></i><span class="d-none d-md-inline">Home Banners</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-events-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-events" type="button" role="tab">
                        <i class="fas fa-trophy fa-fw me-2"></i><span class="d-none d-md-inline">Events
                            Management</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-committee-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-committee" type="button" role="tab">
                        <i class="fas fa-sitemap fa-fw me-2"></i><span class="d-none d-md-inline">Committee</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-alumni-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-alumni" type="button" role="tab">
                        <i class="fas fa-star fa-fw me-2"></i><span class="d-none d-md-inline">Member Reviews</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-announcement-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-announcement" type="button" role="tab">
                        <i class="fas fa-bullhorn fa-fw me-2"></i><span class="d-none d-md-inline">Announcements</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-gallery-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-gallery" type="button" role="tab">
                        <i class="fas fa-photo-video fa-fw me-2"></i><span class="d-none d-md-inline">Gallery
                            Uploads</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-contact-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-contact" type="button" role="tab">
                        <i class="fas fa-envelope-open-text fa-fw me-2"></i><span class="d-none d-md-inline">Contact
                            Messages</span>
                    </button>

                    <button class="nav-link admin-nav-link text-start mb-2" id="v-pills-speeches-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-speeches" type="button" role="tab">
                        <i class="fas fa-bullhorn fa-fw me-2"></i><span class="d-none d-md-inline">Panel Messages</span>
                    </button>

                </div>
            </div>

            <div class="sidebar-footer mt-auto p-3 text-center border-top border-light border-opacity-25">
                <a href="index.php" class="btn btn-sm btn-outline-light w-100"><i class="fas fa-globe me-2"></i><span
                        class="d-none d-md-inline">View Site</span></a>
            </div>
        </aside>

        <main class="admin-main w-100" id="main-content">

            <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm px-4 py-3">
                <button class="btn btn-primary d-md-none me-3" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold text-primary">Dashboard</h5>

                <div class="ms-auto d-flex align-items-center">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                            id="adminProfileDrop" data-bs-toggle="dropdown">
                            <img src="<?php echo htmlspecialchars($admin_photo); ?>" alt="Admin" width="32" height="32"
                                class="rounded-circle border border-primary" style="object-fit: cover;">
                            <span
                                class="ms-2 fw-semibold d-none d-sm-inline"><?php echo htmlspecialchars($admin_name); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4 tab-content" id="v-pills-tabContent">
                <div class="tab-pane fade show active" id="v-pills-users" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold text-primary">User Management</h3>
                    </div>

                    <div class="card border-0 shadow-sm mb-5">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-bold text-warning"><i class="fas fa-user-clock me-2"></i>Pending
                                Approvals</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Type</th>
                                        <th>Transaction ID / Designation</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($pendingUsers)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No pending approvals at the
                                                moment.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($pendingUsers as $user):
                                            $photo = !empty($user['profile_photo']) ? $user['profile_photo'] : 'https://ui-avatars.com/api/?name=' . urlencode($user['full_name']);
                                            ?>
                                            <tr>
                                                <td><img src="<?php echo htmlspecialchars($photo); ?>"
                                                        class="rounded-circle me-2 admin-table-avatar"
                                                        alt="Avatar"><?php echo htmlspecialchars($user['full_name']); ?></td>
                                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                <td>
                                                    <?php if ($user['user_type'] === 'alumni'): ?>
                                                        <span class="badge bg-info">Alumni</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">New Member</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if ($user['user_type'] === 'alumni') {
                                                        echo htmlspecialchars($user['designation'] . " (" . $user['committee_term'] . ")");
                                                    } else {
                                                        echo htmlspecialchars(ucfirst($user['payment_platform']) . ": " . $user['transaction_id']);
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <input type="hidden" name="action" value="approve">
                                                        <button type="submit" class="btn btn-sm btn-success shadow-sm me-1"><i
                                                                class="fas fa-check"></i> Approve</button>
                                                    </form>
                                                    <form method="POST" class="d-inline"
                                                        onsubmit="return confirm('Are you sure you want to reject this request?');">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <input type="hidden" name="action" value="reject">
                                                        <button type="submit" class="btn btn-sm btn-danger shadow-sm"><i
                                                                class="fas fa-times"></i> Reject</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-bold text-success"><i class="fas fa-users-cog me-2"></i>Active Registered
                                Users</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Student ID</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($activeUsers)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No active users found.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($activeUsers as $user): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                                <td><?php echo htmlspecialchars($user['student_id'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars(ucfirst($user['user_type'])); ?></td>
                                                <td><span class="badge bg-success">Active</span></td>
                                                <td>
                                                    <form method="POST"
                                                        onsubmit="return confirm('Are you sure you want to ban this user?');">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <input type="hidden" name="action" value="ban">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm"><i
                                                                class="fas fa-ban me-1"></i> Ban User</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-settings" role="tabpanel">
                    <h3 class="fw-bold text-primary mb-4">Website Basic Information</h3>

                    <?php if ($settings_success): ?>
                        <div class="alert alert-success fw-bold"><i
                                class="fas fa-check-circle me-2"></i><?php echo $settings_success; ?></div>
                    <?php endif; ?>

                    <div class="card border-0 shadow-sm p-4">
                        <form method="POST" action="admindashboard.php" class="row g-3">
                            <input type="hidden" name="update_settings" value="1">

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted">Club Short Description</label>
                                <textarea name="short_description" class="form-control custom-input" rows="3"
                                    required><?php echo htmlspecialchars($settings['short_description'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Club Address</label>
                                <input type="text" name="address" class="form-control custom-input"
                                    value="<?php echo htmlspecialchars($settings['address'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Contact Phone</label>
                                <input type="text" name="phone" class="form-control custom-input"
                                    value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Contact Email</label>
                                <input type="email" name="email" class="form-control custom-input"
                                    value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>" required>
                            </div>

                            <h6 class="mt-4 border-bottom pb-2 text-secondary fw-bold">Social Links</h6>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary"><i
                                            class="fab fa-facebook-f"></i></span>
                                    <input type="url" name="facebook" class="form-control custom-input"
                                        placeholder="Facebook URL"
                                        value="<?php echo htmlspecialchars($settings['facebook'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-info"><i
                                            class="fab fa-linkedin-in"></i></span>
                                    <input type="url" name="linkedin" class="form-control custom-input"
                                        placeholder="LinkedIn URL"
                                        value="<?php echo htmlspecialchars($settings['linkedin'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-danger"><i
                                            class="fab fa-instagram"></i></span>
                                    <input type="url" name="instagram" class="form-control custom-input"
                                        placeholder="Instagram URL"
                                        value="<?php echo htmlspecialchars($settings['instagram'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light" style="color: #5865F2;"><i
                                            class="fab fa-discord"></i></span>
                                    <input type="url" name="discord" class="form-control custom-input"
                                        placeholder="Discord URL"
                                        value="<?php echo htmlspecialchars($settings['discord'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary px-5 fw-bold"><i
                                        class="fas fa-save me-2"></i>Save Information</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-banner" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold text-primary">Home Banners</h3>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h6 class="fw-bold mb-3">Add New Banner</h6>
                        <form method="POST" action="admindashboard.php" enctype="multipart/form-data" class="row g-3">
                            <input type="hidden" name="add_banner" value="1">
                            <div class="col-md-6">
                                <input type="text" name="banner_title" class="form-control custom-input"
                                    placeholder="Banner Title" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="banner_desc" class="form-control custom-input"
                                    placeholder="Short Description">
                            </div>
                            <div class="col-12">
                                <input type="file" name="banner_image" class="form-control custom-input bg-white"
                                    accept="image/*" required>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary fw-bold">Upload Banner</button>
                            </div>
                        </form>
                    </div>

                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        <?php if (empty($banners)): ?>
                            <div class="col-12">
                                <p class="text-muted">No banners uploaded yet. Add one above!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($banners as $banner): ?>
                                <div class="col">
                                    <div class="card shadow-sm border-0 position-relative h-100">
                                        <img src="<?php echo htmlspecialchars($banner['image_path']); ?>"
                                            class="card-img-top admin-img-preview" alt="Banner">
                                        <div class="card-body">
                                            <h6 class="fw-bold text-primary"><?php echo htmlspecialchars($banner['title']); ?>
                                            </h6>
                                            <p class="small text-muted mb-3">
                                                <?php echo htmlspecialchars($banner['description']); ?>
                                            </p>

                                            <div class="d-flex gap-2">
                                                <button class="btn btn-sm btn-outline-primary flex-grow-1"
                                                    data-bs-toggle="modal" data-bs-target="#editBannerModal"
                                                    data-id="<?php echo $banner['id']; ?>"
                                                    data-title="<?php echo htmlspecialchars($banner['title']); ?>"
                                                    data-desc="<?php echo htmlspecialchars($banner['description']); ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger flex-grow-1"
                                                    data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                    data-delete-id="<?php echo $banner['id']; ?>" data-delete-type="banner"><i
                                                        class="fas fa-trash"></i> Delete</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-events" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold text-primary">Event Highlights</h3>
                        <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addEventModal">
                            <i class="fas fa-plus me-2"></i>Add New Event
                        </button>
                    </div>

                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <?php if (empty($events_list)): ?>
                            <div class="col-12">
                                <p class="text-muted">No events added yet.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($events_list as $ev): ?>
                                <div class="col">
                                    <div class="card event-card shadow-sm border-0 h-100">
                                        <img src="<?php echo htmlspecialchars($ev['image_path']); ?>"
                                            class="card-img-top admin-img-preview" alt="Event">
                                        <div class="card-body text-center d-flex flex-column">
                                            <h6 class="fw-bold mb-3"><?php echo htmlspecialchars($ev['title']); ?></h6>
                                            <div class="mt-auto d-flex justify-content-center gap-2">
                                                <button class="btn btn-sm btn-outline-primary shadow-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editEventModal" data-id="<?php echo $ev['id']; ?>"
                                                    data-title="<?php echo htmlspecialchars($ev['title']); ?>"
                                                    data-link="<?php echo htmlspecialchars($ev['social_link'] ?? ''); ?>">
                                                    <i class="fas fa-edit"></i> Update
                                                </button>

                                                <button type="button" class="btn btn-sm btn-danger shadow-sm"
                                                    data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                    data-delete-id="<?php echo $ev['id']; ?>" data-delete-type="event">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-committee" role="tabpanel">
                    <h3 class="fw-bold text-primary mb-4">Committee Management</h3>

                    <div class="custom-tabs-container mb-4">
                        <ul class="nav nav-pills nav-justified w-100" id="committeeInnerTab" role="tablist">
                            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill"
                                    data-bs-target="#advisoryPanel">Advisory Panel</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill"
                                    data-bs-target="#steeringPanel">Steering Comm.</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill"
                                    data-bs-target="#midPanel">Mid Level</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill"
                                    data-bs-target="#execPanel">Executive Comm.</button></li>
                        </ul>
                    </div>

                    <div class="tab-content">

                        <div class="tab-pane fade show active" id="advisoryPanel">
                            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                                <h6 class="fw-bold mb-3 text-secondary">Add Advisor / Co-Advisor</h6>
                                <form method="POST" action="admindashboard.php" enctype="multipart/form-data"
                                    class="row g-3">
                                    <input type="hidden" name="add_committee" value="1">
                                    <input type="hidden" name="committee_type" value="advisory">

                                    <div class="col-md-3"><label class="small fw-bold">Name <span
                                                class="text-danger">*</span></label><input type="text" name="name"
                                            class="form-control custom-input" required></div>
                                    <div class="col-md-3"><label class="small fw-bold">Club Designation <span
                                                class="text-danger">*</span></label><input type="text"
                                            name="designation" class="form-control custom-input"
                                            placeholder="e.g. Chief Advisor" required></div>
                                    <div class="col-md-4"><label class="small fw-bold">University
                                            Designation</label><input type="text" name="university_designation"
                                            class="form-control custom-input" placeholder="e.g. Head of CSE"></div>
                                    <div class="col-md-2"><label class="small fw-bold">Priority (1 = Top)</label><input
                                            type="number" name="priority" class="form-control custom-input"
                                            placeholder="e.g. 1"></div>

                                    <div class="col-md-3"><label class="small fw-bold">Email</label><input type="email"
                                            name="email" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">WhatsApp</label><input type="tel"
                                            name="whatsapp" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">Facebook Link</label><input
                                            type="url" name="facebook" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">LinkedIn Link</label><input
                                            type="url" name="linkedin" class="form-control custom-input"></div>

                                    <div class="col-md-12"><label class="small fw-bold">Profile Image</label><input
                                            type="file" name="image" class="form-control custom-input bg-white"
                                            accept="image/*"></div>
                                    <div class="col-12 text-end"><button type="submit"
                                            class="btn btn-primary fw-bold">Add to Advisory Panel</button></div>
                                </form>
                            </div>
                            <div class="row g-3">
                                <?php foreach ($advisory_members as $member):
                                    $photo = !empty($member['image_path']) ? $member['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']);
                                    ?>
                                    <div class="col-md-3">
                                        <div class="card shadow-sm border-0 text-center p-3 h-100">
                                            <img src="<?php echo htmlspecialchars($photo); ?>"
                                                class="committee-member-img admin-avatar mx-auto mb-2" alt="Avatar"
                                                style="object-fit: cover;">
                                            <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($member['name']); ?></h6>
                                            <p class="small text-primary fw-bold mb-1">
                                                <?php echo htmlspecialchars($member['designation']); ?>
                                            </p>
                                            <span class="badge bg-light text-dark mb-3 border">Priority:
                                                <?php echo htmlspecialchars($member['priority']); ?></span>
                                            <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-auto"
                                                data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                data-delete-id="<?php echo $member['id']; ?>"
                                                data-delete-type="committee"><i class="fas fa-trash"></i> Remove</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="steeringPanel">
                            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                                <h6 class="fw-bold mb-3 text-secondary">Add Steering Committee Member</h6>
                                <form method="POST" action="admindashboard.php" enctype="multipart/form-data"
                                    class="row g-3">
                                    <input type="hidden" name="add_committee" value="1">
                                    <input type="hidden" name="committee_type" value="steering">

                                    <div class="col-md-4"><label class="small fw-bold">Name <span
                                                class="text-danger">*</span></label><input type="text" name="name"
                                            class="form-control custom-input" required></div>
                                    <div class="col-md-3"><label class="small fw-bold">Designation <span
                                                class="text-danger">*</span></label><input type="text"
                                            name="designation" class="form-control custom-input"
                                            placeholder="e.g. President" required></div>
                                    <div class="col-md-3"><label class="small fw-bold">Term</label><input type="text"
                                            name="term" class="form-control custom-input" placeholder="e.g. 2025-2026">
                                    </div>
                                    <div class="col-md-2"><label class="small fw-bold">Priority (1 = Top)</label><input
                                            type="number" name="priority" class="form-control custom-input"
                                            placeholder="e.g. 1"></div>

                                    <div class="col-md-3"><label class="small fw-bold">Email</label><input type="email"
                                            name="email" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">WhatsApp</label><input type="tel"
                                            name="whatsapp" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">Facebook Link</label><input
                                            type="url" name="facebook" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">LinkedIn Link</label><input
                                            type="url" name="linkedin" class="form-control custom-input"></div>

                                    <div class="col-md-12"><label class="small fw-bold">Profile Image</label><input
                                            type="file" name="image" class="form-control custom-input bg-white"
                                            accept="image/*"></div>
                                    <div class="col-12 text-end"><button type="submit"
                                            class="btn btn-primary fw-bold">Add to Steering Panel</button></div>
                                </form>
                            </div>
                            <div class="row g-3">
                                <?php foreach ($steering_members as $member):
                                    $photo = !empty($member['image_path']) ? $member['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']);
                                    ?>
                                    <div class="col-md-3">
                                        <div class="card shadow-sm border-0 text-center p-3 h-100">
                                            <img src="<?php echo htmlspecialchars($photo); ?>"
                                                class="committee-member-img admin-avatar mx-auto mb-2" alt="Avatar"
                                                style="object-fit: cover;">
                                            <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($member['name']); ?></h6>
                                            <p class="small text-primary fw-bold mb-1">
                                                <?php echo htmlspecialchars($member['designation']); ?>
                                            </p>
                                            <span class="badge bg-light text-dark mb-3 border">Priority:
                                                <?php echo htmlspecialchars($member['priority']); ?></span>
                                            <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-auto"
                                                data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                data-delete-id="<?php echo $member['id']; ?>"
                                                data-delete-type="committee"><i class="fas fa-trash"></i> Remove</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="midPanel">
                            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                                <h6 class="fw-bold mb-3 text-secondary">Add Mid Level Member</h6>
                                <form method="POST" action="admindashboard.php" enctype="multipart/form-data"
                                    class="row g-3">
                                    <input type="hidden" name="add_committee" value="1">
                                    <input type="hidden" name="committee_type" value="mid_level">

                                    <div class="col-md-4"><label class="small fw-bold">Name <span
                                                class="text-danger">*</span></label><input type="text" name="name"
                                            class="form-control custom-input" required></div>
                                    <div class="col-md-4"><label class="small fw-bold">Designation <span
                                                class="text-danger">*</span></label><input type="text"
                                            name="designation" class="form-control custom-input" required></div>
                                    <div class="col-md-4"><label class="small fw-bold">Term</label><input type="text"
                                            name="term" class="form-control custom-input" placeholder="e.g. 2025-2026">
                                    </div>

                                    <div class="col-md-3"><label class="small fw-bold">Email</label><input type="email"
                                            name="email" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">WhatsApp</label><input type="tel"
                                            name="whatsapp" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">Facebook Link</label><input
                                            type="url" name="facebook" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">LinkedIn Link</label><input
                                            type="url" name="linkedin" class="form-control custom-input"></div>

                                    <div class="col-md-12"><label class="small fw-bold">Profile Image</label><input
                                            type="file" name="image" class="form-control custom-input bg-white"
                                            accept="image/*"></div>
                                    <div class="col-12 text-end"><button type="submit"
                                            class="btn btn-primary fw-bold">Add to Mid Level</button></div>
                                </form>
                            </div>
                            <div class="row g-3">
                                <?php foreach ($mid_members as $member):
                                    $photo = !empty($member['image_path']) ? $member['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']);
                                    ?>
                                    <div class="col-md-3">
                                        <div class="card shadow-sm border-0 text-center p-3 h-100">
                                            <img src="<?php echo htmlspecialchars($photo); ?>"
                                                class="committee-member-img admin-avatar mx-auto mb-2" alt="Avatar"
                                                style="object-fit: cover;">
                                            <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($member['name']); ?></h6>
                                            <p class="small text-primary fw-bold mb-3">
                                                <?php echo htmlspecialchars($member['designation']); ?>
                                            </p>
                                            <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-auto"
                                                data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                data-delete-id="<?php echo $member['id']; ?>"
                                                data-delete-type="committee"><i class="fas fa-trash"></i> Remove</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="execPanel">
                            <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                                <h6 class="fw-bold mb-3 text-secondary">Add Executive Member</h6>
                                <form method="POST" action="admindashboard.php" enctype="multipart/form-data"
                                    class="row g-3">
                                    <input type="hidden" name="add_committee" value="1">
                                    <input type="hidden" name="committee_type" value="executive">

                                    <div class="col-md-4"><label class="small fw-bold">Name <span
                                                class="text-danger">*</span></label><input type="text" name="name"
                                            class="form-control custom-input" required></div>
                                    <div class="col-md-4"><label class="small fw-bold">Designation <span
                                                class="text-danger">*</span></label><input type="text"
                                            name="designation" class="form-control custom-input" required></div>
                                    <div class="col-md-4"><label class="small fw-bold">Term</label><input type="text"
                                            name="term" class="form-control custom-input" placeholder="e.g. 2025-2026">
                                    </div>

                                    <div class="col-md-3"><label class="small fw-bold">Email</label><input type="email"
                                            name="email" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">WhatsApp</label><input type="tel"
                                            name="whatsapp" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">Facebook Link</label><input
                                            type="url" name="facebook" class="form-control custom-input"></div>
                                    <div class="col-md-3"><label class="small fw-bold">LinkedIn Link</label><input
                                            type="url" name="linkedin" class="form-control custom-input"></div>

                                    <div class="col-md-12"><label class="small fw-bold">Profile Image</label><input
                                            type="file" name="image" class="form-control custom-input bg-white"
                                            accept="image/*"></div>
                                    <div class="col-12 text-end"><button type="submit"
                                            class="btn btn-primary fw-bold">Add to Executive</button></div>
                                </form>
                            </div>
                            <div class="row g-3">
                                <?php foreach ($exec_members as $member):
                                    $photo = !empty($member['image_path']) ? $member['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']);
                                    ?>
                                    <div class="col-md-3">
                                        <div class="card shadow-sm border-0 text-center p-3 h-100">
                                            <img src="<?php echo htmlspecialchars($photo); ?>"
                                                class="committee-member-img admin-avatar mx-auto mb-2" alt="Avatar"
                                                style="object-fit: cover;">
                                            <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($member['name']); ?></h6>
                                            <p class="small text-primary fw-bold mb-3">
                                                <?php echo htmlspecialchars($member['designation']); ?>
                                            </p>
                                            <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-auto"
                                                data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                data-delete-id="<?php echo $member['id']; ?>"
                                                data-delete-type="committee"><i class="fas fa-trash"></i> Remove</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-alumni" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold text-primary">Member Reviews</h3>
                    </div>

                    <div class="card border-0 shadow-sm table-responsive p-3">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 25%;">Member</th>
                                    <th style="width: 45%;">Review</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($all_reviews)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No reviews submitted yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($all_reviews as $rev):
                                        $photo = !empty($rev['profile_photo']) ? $rev['profile_photo'] : 'https://ui-avatars.com/api/?name=' . urlencode($rev['full_name']);
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo htmlspecialchars($photo); ?>"
                                                        class="rounded-circle me-2 admin-table-avatar" alt="Avatar">
                                                    <div>
                                                        <h6 class="mb-0 fw-bold small">
                                                            <?php echo htmlspecialchars($rev['full_name']); ?>
                                                        </h6>
                                                        <span class="text-muted"
                                                            style="font-size: 0.7rem;"><?php echo date("M d, Y", strtotime($rev['created_at'])); ?></span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <p class="small mb-0 text-muted fst-italic">
                                                    "<?php echo htmlspecialchars($rev['review_text']); ?>"</p>
                                            </td>

                                            <td>
                                                <?php if ($rev['status'] === 'approved'): ?>
                                                    <span class="badge bg-success">Approved</span>
                                                <?php elseif ($rev['status'] === 'rejected'): ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if ($rev['status'] === 'pending'): ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="review_id" value="<?php echo $rev['id']; ?>">
                                                        <button type="submit" name="review_action" value="approve"
                                                            class="btn btn-sm btn-success shadow-sm me-1" title="Approve"><i
                                                                class="fas fa-check"></i></button>
                                                        <button type="submit" name="review_action" value="reject"
                                                            class="btn btn-sm btn-warning shadow-sm me-1" title="Reject"><i
                                                                class="fas fa-times"></i></button>
                                                    </form>
                                                <?php endif; ?>

                                                <button type="button" class="btn btn-sm btn-outline-danger shadow-sm"
                                                    data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                    data-delete-id="<?php echo $rev['id']; ?>" data-delete-type="review"
                                                    title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-announcement" role="tabpanel">
                    <h3 class="fw-bold text-primary mb-4">Announcements / Upcoming Events</h3>

                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <form method="POST" action="admindashboard.php" enctype="multipart/form-data" class="row g-3">
                            <input type="hidden" name="add_announcement" value="1">
                            <div class="col-md-6">
                                <input type="text" name="title" class="form-control custom-input"
                                    placeholder="Event Title" required>
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="event_date" class="form-control custom-input" required>
                            </div>
                            <div class="col-md-3">
                                <input type="time" name="event_time" class="form-control custom-input" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="venue" class="form-control custom-input" placeholder="Venue"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <input type="url" name="form_link" class="form-control custom-input"
                                    placeholder="Registration Form Link (Optional)">
                            </div>
                            <div class="col-12">
                                <textarea name="description" class="form-control custom-input"
                                    placeholder="Short Description" rows="2" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="small text-muted fw-bold">Event Image (Optional)</label>
                                <input type="file" name="image" class="form-control custom-input bg-white"
                                    accept="image/*">
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary fw-bold">Post Announcement</button>
                            </div>
                        </form>
                    </div>

                    <div class="card shadow-sm border-0 table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Date & Time</th>
                                    <th>Venue</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($announcements)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No announcements posted yet.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($announcements as $anc): ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo htmlspecialchars($anc['title']); ?></td>
                                            <td>
                                                <?php
                                                echo date("M d, Y", strtotime($anc['event_date'])) . " - " . date("h:i A", strtotime($anc['event_time']));
                                                ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($anc['venue']); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-primary shadow-sm me-1" data-bs-toggle="modal"
                                                    data-bs-target="#editAnnouncementModal" data-id="<?php echo $anc['id']; ?>"
                                                    data-title="<?php echo htmlspecialchars($anc['title']); ?>"
                                                    data-date="<?php echo $anc['event_date']; ?>"
                                                    data-time="<?php echo $anc['event_time']; ?>"
                                                    data-venue="<?php echo htmlspecialchars($anc['venue']); ?>"
                                                    data-link="<?php echo htmlspecialchars($anc['form_link']); ?>"
                                                    data-desc="<?php echo htmlspecialchars($anc['description']); ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button type="button" class="btn btn-sm btn-danger shadow-sm"
                                                    data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                    data-delete-id="<?php echo $anc['id']; ?>" data-delete-type="announcement">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-gallery" role="tabpanel">
                    <h3 class="fw-bold text-primary mb-4">Gallery Management</h3>

                    <?php if (!empty($settings_error)): ?>
                        <div class="alert alert-danger fw-bold"><i
                                class="fas fa-exclamation-triangle me-2"></i><?php echo $settings_error; ?></div>
                    <?php endif; ?>

                    <div class="card border-0 shadow-sm p-5 text-center mb-5 border border-primary border-dashed">
                        <i class="fas fa-cloud-upload-alt fa-3x text-secondary mb-3"></i>
                        <h5>Bulk Image Upload</h5>
                        <p class="text-muted small">Select up to 20 images at a time.</p>

                        <form id="galleryUploadForm" method="POST" action="admindashboard.php"
                            enctype="multipart/form-data">
                            <input type="hidden" name="upload_gallery" value="1">
                            <input type="file" id="galleryFiles" name="gallery_files[]"
                                class="form-control custom-input w-50 mx-auto mb-3 bg-white" multiple accept="image/*">
                            <button type="submit" class="btn btn-primary fw-bold">
                                <i class="fas fa-upload me-2"></i>Upload to Gallery
                            </button>
                        </form>
                    </div>

                    <h5 class="fw-bold mb-3">Existing Photos</h5>
                    <div class="row row-cols-3 row-cols-md-5 g-2">
                        <?php if (empty($gallery_images)): ?>
                            <div class="col-12">
                                <p class="text-muted">No images in the gallery yet.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($gallery_images as $img): ?>
                                <div class="col position-relative admin-gallery-item">
                                    <img src="<?php echo htmlspecialchars($img['image_path']); ?>"
                                        class="img-fluid rounded shadow-sm" alt="Gallery"
                                        style="height: 150px; width: 100%; object-fit: cover;">

                                    <button type="button"
                                        class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 delete-overlay-btn shadow"
                                        data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                        data-delete-id="<?php echo $img['id']; ?>" data-delete-type="gallery">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-contact" role="tabpanel">
                    <h3 class="fw-bold text-primary mb-4">Contact Messages</h3>
                    <div class="card border-0 shadow-sm table-responsive p-3">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($messages)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No messages found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($messages as $msg): ?>
                                        <tr>
                                            <td>
                                                <?php if ($msg['status'] === 'replied'): ?>
                                                    <span class="badge bg-success">Replied</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">Unreplied</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="small text-muted">
                                                <?php echo date("M d, Y", strtotime($msg['created_at'])); ?>
                                            </td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($msg['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                            <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal"
                                                    data-bs-target="#replyMessageModal" data-id="<?php echo $msg['id']; ?>"
                                                    data-email="<?php echo htmlspecialchars($msg['email']); ?>"
                                                    data-name="<?php echo htmlspecialchars($msg['full_name']); ?>"
                                                    data-subject="<?php echo htmlspecialchars($msg['subject']); ?>"
                                                    data-message="<?php echo htmlspecialchars($msg['message']); ?>">
                                                    <i class="fas fa-reply me-1"></i> Read / Reply
                                                </button>

                                                <form method="POST" class="d-inline"
                                                    onsubmit="return confirm('Delete this message permanently?');">
                                                    <input type="hidden" name="delete_msg_id" value="<?php echo $msg['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm"><i
                                                            class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-speeches" role="tabpanel">
                    <h3 class="fw-bold text-primary mb-4">Advisory/Steering Panel Messages</h3>

                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h6 class="fw-bold mb-3">Add New Message</h6>
                        <form method="POST" action="admindashboard.php" enctype="multipart/form-data" class="row g-3">
                            <input type="hidden" name="add_speech" value="1">
                            <div class="col-md-4">
                                <label class="small fw-bold">Name</label>
                                <input type="text" name="speaker_name" class="form-control custom-input"
                                    placeholder="e.g. Prof. John Doe" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold">Designation</label>
                                <input type="text" name="speaker_designation" class="form-control custom-input"
                                    placeholder="e.g. Chief Advisor" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold">Image</label>
                                <input type="file" name="speaker_image" class="form-control custom-input bg-white"
                                    accept="image/*" required>
                            </div>
                            <div class="col-12">
                                <label class="small fw-bold">Speech / Message</label>
                                <textarea name="speaker_speech" class="form-control custom-input" rows="4"
                                    placeholder="Type their message here..." required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary fw-bold">Post Message</button>
                            </div>
                        </form>
                    </div>

                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        <?php if (empty($speeches)): ?>
                            <div class="col-12">
                                <p class="text-muted">No panel messages added yet.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($speeches as $sp): ?>
                                <div class="col">
                                    <div class="card shadow-sm border-0 h-100">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-3">
                                                <img src="<?php echo htmlspecialchars($sp['image_path']); ?>"
                                                    class="rounded-circle me-3" alt="Speaker"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-primary">
                                                        <?php echo htmlspecialchars($sp['name']); ?></h6>
                                                    <small
                                                        class="text-muted"><?php echo htmlspecialchars($sp['designation']); ?></small>
                                                </div>
                                            </div>
                                            <p class="small text-muted fst-italic">
                                                "<?php echo htmlspecialchars(substr($sp['speech'], 0, 100)) . '...'; ?>"</p>

                                            <div class="d-flex gap-2 mt-3">
                                                <button class="btn btn-sm btn-outline-primary flex-grow-1"
                                                    data-bs-toggle="modal" data-bs-target="#editSpeechModal"
                                                    data-id="<?php echo $sp['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($sp['name']); ?>"
                                                    data-desig="<?php echo htmlspecialchars($sp['designation']); ?>"
                                                    data-speech="<?php echo htmlspecialchars($sp['speech']); ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>

                                                <button type="button" class="btn btn-sm btn-outline-danger flex-grow-1"
                                                    data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                                    data-delete-id="<?php echo $sp['id']; ?>" data-delete-type="speech">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </main>
    </div>

 
    <div class="modal fade" id="editBannerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-primary">Edit Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admindashboard.php" enctype="multipart/form-data">
                    <input type="hidden" name="edit_banner" value="1">
                    <input type="hidden" name="banner_id" id="modal_banner_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="small fw-bold">Banner Title</label>
                            <input type="text" name="edit_title" id="modal_banner_title"
                                class="form-control custom-input" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Short Description</label>
                            <input type="text" name="edit_desc" id="modal_banner_desc"
                                class="form-control custom-input">
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Update Image (Optional)</label>
                            <input type="file" name="edit_image" class="form-control custom-input bg-white"
                                accept="image/*">
                            <small class="text-muted">Leave empty to keep the current image.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteConfirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admindashboard.php">
                    <input type="hidden" id="modal_delete_id" value="">

                    <div class="modal-body text-center py-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                        </div>
                        <h4 class="fw-bold">Are you sure?</h4>
                        <p class="text-muted mb-0">This action cannot be undone. The item will be permanently deleted
                            from the system.</p>
                    </div>

                    <div class="modal-footer border-0 justify-content-center bg-light">
                        <button type="button" class="btn btn-secondary px-4 fw-bold"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger px-4 fw-bold">Yes, Delete it</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addEventModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-primary">Add Event Highlight</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admindashboard.php" enctype="multipart/form-data">
                    <input type="hidden" name="add_event" value="1">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="small fw-bold">Event Title</label>
                            <input type="text" name="event_title" class="form-control custom-input" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Event Image</label>
                            <input type="file" name="event_image" class="form-control custom-input bg-white"
                                accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Social Link / Form Link</label>
                            <input type="url" name="event_link" class="form-control custom-input"
                                placeholder="https://...">
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold">Add Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editEventModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-primary">Update Event Highlight</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admindashboard.php" enctype="multipart/form-data">
                    <input type="hidden" name="edit_event" value="1">
                    <input type="hidden" name="event_id" id="modal_event_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="small fw-bold">Event Title</label>
                            <input type="text" name="edit_event_title" id="modal_event_title"
                                class="form-control custom-input" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Update Image (Optional)</label>
                            <input type="file" name="edit_event_image" class="form-control custom-input bg-white"
                                accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Social Link</label>
                            <input type="url" name="edit_event_link" id="modal_event_link"
                                class="form-control custom-input">
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold">Save Updates</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editAnnouncementModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-primary">Edit Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admindashboard.php" enctype="multipart/form-data">
                    <input type="hidden" name="edit_announcement" value="1">
                    <input type="hidden" name="announcement_id" id="modal_anc_id">

                    <div class="modal-body row g-3">
                        <div class="col-md-12">
                            <label class="small fw-bold">Title</label>
                            <input type="text" name="edit_title" id="modal_anc_title" class="form-control custom-input"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Date</label>
                            <input type="date" name="edit_date" id="modal_anc_date" class="form-control custom-input"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Time</label>
                            <input type="time" name="edit_time" id="modal_anc_time" class="form-control custom-input"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Venue</label>
                            <input type="text" name="edit_venue" id="modal_anc_venue" class="form-control custom-input"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Form Link</label>
                            <input type="url" name="edit_link" id="modal_anc_link" class="form-control custom-input">
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold">Description</label>
                            <textarea name="edit_desc" id="modal_anc_desc" class="form-control custom-input" rows="3"
                                required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold">Update Image (Optional)</label>
                            <input type="file" name="edit_image" class="form-control custom-input bg-white"
                                accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="replyMessageModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-primary"><i class="fas fa-reply me-2"></i>Message Details &
                        Reply</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admindashboard.php">
                    <input type="hidden" name="send_reply" value="1">
                    <input type="hidden" name="msg_id" id="modal_msg_id">
                    <input type="hidden" name="to_name" id="modal_to_name">

                    <div class="modal-body">
                        <div class="p-3 bg-light rounded border border-secondary border-opacity-25 mb-4">
                            <h6 class="fw-bold text-dark border-bottom pb-2">Original Message:</h6>
                            <p class="text-muted small mb-0" id="modal_original_msg" style="white-space: pre-wrap;"></p>
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold">To:</label>
                            <input type="email" name="to_email" id="modal_to_email"
                                class="form-control custom-input bg-light" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Subject:</label>
                            <input type="text" name="reply_subject" id="modal_reply_subject"
                                class="form-control custom-input">
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Your Reply:</label>
                            <textarea name="reply_body" class="form-control custom-input" rows="6"
                                placeholder="Type your response here..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary fw-bold"><i
                                class="fas fa-paper-plane me-2"></i>Send Reply Email</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editSpeechModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-primary">Edit Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admindashboard.php" enctype="multipart/form-data">
                    <input type="hidden" name="edit_speech" value="1">
                    <input type="hidden" name="speech_id" id="modal_speech_id">
                    
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold">Name</label>
                            <input type="text" name="edit_speaker_name" id="modal_speech_name" class="form-control custom-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Designation</label>
                            <input type="text" name="edit_speaker_desig" id="modal_speech_desig" class="form-control custom-input" required>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold">Speech / Message</label>
                            <textarea name="edit_speaker_speech" id="modal_speech_text" class="form-control custom-input" rows="5" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold">Update Image (Optional)</label>
                            <input type="file" name="edit_speaker_image" class="form-control custom-input bg-white" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>