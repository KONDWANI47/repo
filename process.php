<?php
session_start();

require_once 'config.php';

function sendEmailNotification($request_id, $formData) {
    $api_url = 'https://coolmail.cooldigital.net/api/email/send';
    $recipient = 'coolcollect@coolenterprisesmw.com';
    
    $html = buildEmailHTML($request_id, $formData);
    
    $emailData = [
        'to' => $recipient,
        'subject' => 'New Website Request - ' . $formData['projectName'] . ' (ID: #' . $request_id . ')',
        'html' => $html
    ];
    
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($emailData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($httpCode == 200) {
        $responseData = json_decode($response, true);
        if ($responseData && isset($responseData['success']) && $responseData['success']) {
            error_log("Email notification sent successfully for request #" . $request_id . ". Message ID: " . ($responseData['data']['messageId'] ?? 'N/A'));
        } else {
            error_log("Email API returned 200 but success=false for request #" . $request_id . ". Response: " . $response);
        }
    } else {
        $errorMsg = "Failed to send email notification for request #" . $request_id;
        $errorMsg .= ". HTTP Code: " . $httpCode;
        if ($curlError) {
            $errorMsg .= ". cURL Error: " . $curlError;
        }
        if ($response) {
            $errorMsg .= ". Response: " . $response;
        }
        error_log($errorMsg);
    }
}

function buildEmailHTML($request_id, $data) {
    $features = isset($data['features']) ? implode(', ', $data['features']) : 'None selected';
    
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 800px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #00AA55, #00AFF2); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .header h1 { margin: 0; font-size: 28px; }
            .header p { margin: 10px 0 0 0; font-size: 18px; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .section { background: white; margin-bottom: 20px; padding: 20px; border-radius: 8px; border-left: 4px solid #00AA55; }
            .section h2 { color: #00AA55; margin-top: 0; font-size: 20px; }
            .field { margin-bottom: 15px; }
            .field-label { font-weight: bold; color: #2c3e50; }
            .field-value { color: #555; margin-top: 5px; }
            .footer { text-align: center; margin-top: 30px; padding: 20px; color: #999; font-size: 12px; }
            .badge { display: inline-block; background: #00AA55; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🚀 New Website Request Submitted!</h1>
                <p>Request ID: <span class="badge">#' . htmlspecialchars($request_id) . '</span></p>
            </div>
            
            <div class="content">
                <div class="section">
                    <h2>👤 Personal Information</h2>
                    <div class="field">
                        <div class="field-label">Name:</div>
                        <div class="field-value">' . htmlspecialchars($data['firstName']) . ' ' . htmlspecialchars($data['lastName']) . '</div>
                    </div>
                    <div class="field">
                        <div class="field-label">Email:</div>
                        <div class="field-value"><a href="mailto:' . htmlspecialchars($data['email']) . '">' . htmlspecialchars($data['email']) . '</a></div>
                    </div>
                    <div class="field">
                        <div class="field-label">Phone:</div>
                        <div class="field-value">' . htmlspecialchars($data['phone']) . '</div>
                    </div>
                    ' . (!empty($data['company']) ? '<div class="field"><div class="field-label">Company:</div><div class="field-value">' . htmlspecialchars($data['company']) . '</div></div>' : '') . '
                    <div class="field">
                        <div class="field-label">Industry:</div>
                        <div class="field-value">' . htmlspecialchars($data['industry']) . '</div>
                    </div>
                    <div class="field">
                        <div class="field-label">Preferred Contact:</div>
                        <div class="field-value">' . htmlspecialchars($data['contactMethod']) . '</div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>🚀 Project Details</h2>
                    <div class="field">
                        <div class="field-label">Project Name:</div>
                        <div class="field-value"><strong>' . htmlspecialchars($data['projectName']) . '</strong></div>
                    </div>
                    <div class="field">
                        <div class="field-label">Website Type:</div>
                        <div class="field-value">' . htmlspecialchars($data['websiteType']) . '</div>
                    </div>
                    ' . (!empty($data['currentWebsite']) ? '<div class="field"><div class="field-label">Current Website:</div><div class="field-value"><a href="' . htmlspecialchars($data['currentWebsite']) . '">' . htmlspecialchars($data['currentWebsite']) . '</a></div></div>' : '') . '
                    <div class="field">
                        <div class="field-label">Description:</div>
                        <div class="field-value">' . nl2br(htmlspecialchars($data['description'])) . '</div>
                    </div>
                    <div class="field">
                        <div class="field-label">Target Audience:</div>
                        <div class="field-value">' . nl2br(htmlspecialchars($data['targetAudience'])) . '</div>
                    </div>
                    <div class="field">
                        <div class="field-label">Business Goals:</div>
                        <div class="field-value">' . nl2br(htmlspecialchars($data['businessGoals'])) . '</div>
                    </div>
                    ' . (!empty($data['competitors']) ? '<div class="field"><div class="field-label">Competitors:</div><div class="field-value">' . nl2br(htmlspecialchars($data['competitors'])) . '</div></div>' : '') . '
                </div>
                
                <div class="section">
                    <h2>⚙️ Features & Requirements</h2>
                    <div class="field">
                        <div class="field-label">Features:</div>
                        <div class="field-value">' . htmlspecialchars($features) . '</div>
                    </div>
                    ' . (!empty($data['featuresDescription']) ? '<div class="field"><div class="field-label">Additional Details:</div><div class="field-value">' . nl2br(htmlspecialchars($data['featuresDescription'])) . '</div></div>' : '') . '
                    <div class="field">
                        <div class="field-label">Number of Pages:</div>
                        <div class="field-value">' . htmlspecialchars($data['pages']) . '</div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>💰 Budget & Timeline</h2>
                    <div class="field">
                        <div class="field-label">Budget:</div>
                        <div class="field-value"><strong>' . htmlspecialchars($data['budget']) . '</strong></div>
                    </div>
                    <div class="field">
                        <div class="field-label">Timeline:</div>
                        <div class="field-value"><strong>' . htmlspecialchars($data['timeline']) . '</strong></div>
                    </div>
                    <div class="field">
                        <div class="field-label">Design Ready:</div>
                        <div class="field-value">' . htmlspecialchars($data['hasDesign']) . '</div>
                    </div>
                </div>
                
                <div class="section">
                    <h2>🔧 Technical Requirements</h2>
                    <div class="field">
                        <div class="field-label">Domain Status:</div>
                        <div class="field-value">' . htmlspecialchars($data['domainStatus']) . '</div>
                    </div>
                    <div class="field">
                        <div class="field-label">Hosting Status:</div>
                        <div class="field-value">' . htmlspecialchars($data['hostingStatus']) . '</div>
                    </div>
                    <div class="field">
                        <div class="field-label">Content Status:</div>
                        <div class="field-value">' . htmlspecialchars($data['contentStatus']) . '</div>
                    </div>
                    <div class="field">
                        <div class="field-label">Languages:</div>
                        <div class="field-value">' . htmlspecialchars($data['languages']) . '</div>
                    </div>
                    ' . (!empty($data['integrations']) ? '<div class="field"><div class="field-label">Integrations:</div><div class="field-value">' . nl2br(htmlspecialchars($data['integrations'])) . '</div></div>' : '') . '
                </div>
                
                <div class="section">
                    <h2>📈 Post-Launch</h2>
                    <div class="field">
                        <div class="field-label">Maintenance Needed:</div>
                        <div class="field-value">' . htmlspecialchars($data['maintenanceNeeded']) . '</div>
                    </div>
                    <div class="field">
                        <div class="field-label">SEO Needed:</div>
                        <div class="field-value">' . htmlspecialchars($data['seoNeeded']) . '</div>
                    </div>
                    ' . (!empty($data['trafficExpectation']) ? '<div class="field"><div class="field-label">Expected Traffic:</div><div class="field-value">' . htmlspecialchars($data['trafficExpectation']) . '</div></div>' : '') . '
                </div>
                
                ' . (!empty($data['inspiration']) || !empty($data['additional']) || !empty($data['referral']) ? '
                <div class="section">
                    <h2>💡 Additional Information</h2>
                    ' . (!empty($data['inspiration']) ? '<div class="field"><div class="field-label">Inspiration Websites:</div><div class="field-value">' . nl2br(htmlspecialchars($data['inspiration'])) . '</div></div>' : '') . '
                    ' . (!empty($data['additional']) ? '<div class="field"><div class="field-label">Additional Notes:</div><div class="field-value">' . nl2br(htmlspecialchars($data['additional'])) . '</div></div>' : '') . '
                    ' . (!empty($data['referral']) ? '<div class="field"><div class="field-label">Referral Source:</div><div class="field-value">' . htmlspecialchars($data['referral']) . '</div></div>' : '') . '
                </div>
                ' : '') . '
                
                <div style="text-align: center; margin-top: 30px;">
                    <p style="color: #999; font-size: 14px;">
                        📅 Submitted on ' . date('F j, Y') . ' at ' . date('g:i A') . '
                    </p>
                </div>
            </div>
            
            <div class="footer">
                <p>This is an automated notification from Cool Collect Website Request System</p>
                <p>Please login to the admin interface to manage this request</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

// Function to build plain text email content
function buildEmailText($request_id, $data) {
    $features = isset($data['features']) ? implode(', ', $data['features']) : 'None selected';
    
    $text = "NEW WEBSITE REQUEST SUBMITTED\n";
    $text .= "Request ID: #" . $request_id . "\n";
    $text .= str_repeat("=", 60) . "\n\n";
    
    $text .= "PERSONAL INFORMATION\n";
    $text .= "Name: " . $data['firstName'] . " " . $data['lastName'] . "\n";
    $text .= "Email: " . $data['email'] . "\n";
    $text .= "Phone: " . $data['phone'] . "\n";
    if (!empty($data['company'])) $text .= "Company: " . $data['company'] . "\n";
    $text .= "Industry: " . $data['industry'] . "\n";
    $text .= "Preferred Contact: " . $data['contactMethod'] . "\n\n";
    
    $text .= "PROJECT DETAILS\n";
    $text .= "Project Name: " . $data['projectName'] . "\n";
    $text .= "Website Type: " . $data['websiteType'] . "\n";
    if (!empty($data['currentWebsite'])) $text .= "Current Website: " . $data['currentWebsite'] . "\n";
    $text .= "Description: " . $data['description'] . "\n";
    $text .= "Target Audience: " . $data['targetAudience'] . "\n";
    $text .= "Business Goals: " . $data['businessGoals'] . "\n";
    if (!empty($data['competitors'])) $text .= "Competitors: " . $data['competitors'] . "\n";
    $text .= "\n";
    
    $text .= "FEATURES & REQUIREMENTS\n";
    $text .= "Features: " . $features . "\n";
    if (!empty($data['featuresDescription'])) $text .= "Additional Details: " . $data['featuresDescription'] . "\n";
    $text .= "Number of Pages: " . $data['pages'] . "\n\n";
    
    $text .= "BUDGET & TIMELINE\n";
    $text .= "Budget: " . $data['budget'] . "\n";
    $text .= "Timeline: " . $data['timeline'] . "\n";
    $text .= "Design Ready: " . $data['hasDesign'] . "\n\n";
    
    $text .= "TECHNICAL REQUIREMENTS\n";
    $text .= "Domain Status: " . $data['domainStatus'] . "\n";
    $text .= "Hosting Status: " . $data['hostingStatus'] . "\n";
    $text .= "Content Status: " . $data['contentStatus'] . "\n";
    $text .= "Languages: " . $data['languages'] . "\n";
    if (!empty($data['integrations'])) $text .= "Integrations: " . $data['integrations'] . "\n";
    $text .= "\n";
    
    $text .= "POST-LAUNCH\n";
    $text .= "Maintenance Needed: " . $data['maintenanceNeeded'] . "\n";
    $text .= "SEO Needed: " . $data['seoNeeded'] . "\n";
    if (!empty($data['trafficExpectation'])) $text .= "Expected Traffic: " . $data['trafficExpectation'] . "\n";
    $text .= "\n";
    
    if (!empty($data['inspiration']) || !empty($data['additional']) || !empty($data['referral'])) {
        $text .= "ADDITIONAL INFORMATION\n";
        if (!empty($data['inspiration'])) $text .= "Inspiration Websites: " . $data['inspiration'] . "\n";
        if (!empty($data['additional'])) $text .= "Additional Notes: " . $data['additional'] . "\n";
        if (!empty($data['referral'])) $text .= "Referral Source: " . $data['referral'] . "\n";
        $text .= "\n";
    }
    
    $text .= str_repeat("=", 60) . "\n";
    $text .= "Submitted on " . date('F j, Y') . " at " . date('g:i A') . "\n";
    $text .= "\nThis is an automated notification from Cool Collect Website Request System\n";
    
    return $text;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    function sanitize_input($data) {
        global $conn;
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $conn->real_escape_string($data);
    }
    $first_name = sanitize_input($_POST['firstName']);
    $last_name = sanitize_input($_POST['lastName']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $company = sanitize_input($_POST['company'] ?? '');
    $industry = sanitize_input($_POST['industry']);
    $contact_method = sanitize_input($_POST['contactMethod']);
    
    $project_name = sanitize_input($_POST['projectName']);
    $website_type = sanitize_input($_POST['websiteType']);
    $current_website = sanitize_input($_POST['currentWebsite'] ?? '');
    $description = sanitize_input($_POST['description']);
    $target_audience = sanitize_input($_POST['targetAudience']);
    $business_goals = sanitize_input($_POST['businessGoals']);
    $competitors = sanitize_input($_POST['competitors'] ?? '');
    
    $features = isset($_POST['features']) ? implode(', ', $_POST['features']) : '';
    $features_description = sanitize_input($_POST['featuresDescription'] ?? '');
    $pages = sanitize_input($_POST['pages']);

    $budget = sanitize_input($_POST['budget']);
    $timeline = sanitize_input($_POST['timeline']);
    
    $has_design = sanitize_input($_POST['hasDesign']);
    $domain_status = sanitize_input($_POST['domainStatus']);
    $hosting_status = sanitize_input($_POST['hostingStatus']);
    $content_status = sanitize_input($_POST['contentStatus']);
    $languages = sanitize_input($_POST['languages']);
    $integrations = sanitize_input($_POST['integrations'] ?? '');
    
    $maintenance_needed = sanitize_input($_POST['maintenanceNeeded']);
    $seo_needed = sanitize_input($_POST['seoNeeded']);
    $traffic_expectation = sanitize_input($_POST['trafficExpectation'] ?? '');
    
    // Additional Information
    $inspiration = sanitize_input($_POST['inspiration'] ?? '');
    $additional = sanitize_input($_POST['additional'] ?? '');
    $referral = sanitize_input($_POST['referral'] ?? '');
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format";
        header("Location: index.php");
        exit();
    }
    
    $sql = "INSERT INTO website_requests (
        first_name, last_name, email, phone, company, industry, contact_method,
        project_name, website_type, current_website, description, target_audience, 
        business_goals, competitors, features, features_description, pages,
        budget, timeline, has_design, domain_status, hosting_status, content_status,
        languages, integrations, maintenance_needed, seo_needed, traffic_expectation,
        inspiration, additional, referral
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, 
        ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?,
        ?, ?, ?
    )";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        $_SESSION['error'] = "Error preparing statement: " . $conn->error;
        header("Location: index.php");
        exit();
    }
    
    $stmt->bind_param("sssssssssssssssssssssssssssssss",
        $first_name, $last_name, $email, $phone, $company, $industry, $contact_method,
        $project_name, $website_type, $current_website, $description, $target_audience,
        $business_goals, $competitors, $features, $features_description, $pages,
        $budget, $timeline, $has_design, $domain_status, $hosting_status, $content_status,
        $languages, $integrations, $maintenance_needed, $seo_needed, $traffic_expectation,
        $inspiration, $additional, $referral
    );
    
    if ($stmt->execute()) {
        $request_id = $stmt->insert_id;
        $_SESSION['success'] = "Your request has been submitted successfully! Request ID: #" . $request_id;
        
        sendEmailNotification($request_id, $_POST);
        
        header("Location: success.php");
    } else {
        $_SESSION['error'] = "Error submitting request: " . $stmt->error;
        header("Location: index.php");
    }
    
    $stmt->close();
    $conn->close();
    
} else {
    header("Location: index.php");
    exit();
}
?>
