<?php
// Load configuration
require_once 'config.php';

// Start session
session_start();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: interface.php");
    exit();
}

// Check if user is logged in
$accessGranted = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$error = "";

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
    // Verify reCAPTCHA
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
    $recaptchaValid = false;
    
    if (!empty($recaptchaResponse)) {
        $recaptchaUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $recaptchaData = [
            'secret' => RECAPTCHA_SECRET_KEY,
            'response' => $recaptchaResponse,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];
        
        $recaptchaOptions = [
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/x-www-form-urlencoded',
                'content' => http_build_query($recaptchaData)
            ]
        ];
        
        $recaptchaContext = stream_context_create($recaptchaOptions);
        $recaptchaResult = @file_get_contents($recaptchaUrl, false, $recaptchaContext);
        
        if ($recaptchaResult) {
            $recaptchaJson = json_decode($recaptchaResult);
            $recaptchaValid = $recaptchaJson->success ?? false;
        }
    }
    
    if (!$recaptchaValid) {
        $error = "Please complete the reCAPTCHA verification";
    } else {
        $username = $conn->real_escape_string($_POST['username']);
        $password = $_POST['password'];
        
            $sql = "SELECT id, username, password_hash, email FROM admin_users WHERE username = '$username' LIMIT 1";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password_hash'])) {
                // Login successful
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_email'] = $user['email'];
                
                // Update last login time
                $update_sql = "UPDATE admin_users SET last_login = NOW() WHERE id = " . $user['id'];
                $conn->query($update_sql);
                
                $accessGranted = true;
            } else {
                $error = "Invalid username or password";
            }
        } else {
            $error = "Invalid username or password";
        }
    }
}

// If access not granted, show login form
if (!$accessGranted) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access - Cool Collect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00AA55',
                        'primary-light': '#00AFF2',
                        cyan: '#00AFF2',
                        yellow: '#EFD600',
                        orange: '#F34D01',
                        magenta: '#C428C9'
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 via-white to-blue-50 flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-3xl shadow-2xl p-10">
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-gradient-to-br from-primary to-cyan rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lock text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-black mb-2 bg-gradient-to-r from-primary to-cyan bg-clip-text text-transparent">
                    Admin Access
                </h1>
                <p class="text-gray-600">Enter access code to continue</p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="bg-red-50 border-2 border-red-500 rounded-xl p-4 mb-6">
                    <p class="text-red-800 font-semibold text-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </p>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 font-bold mb-3">
                        <i class="fas fa-user mr-2 text-primary"></i>
                        Username
                    </label>
                    <input type="text" id="username" name="username" required
                        class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300"
                        placeholder="Enter username">
                </div>
                
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 font-bold mb-3">
                        <i class="fas fa-lock mr-2 text-primary"></i>
                        Password
                    </label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300"
                        placeholder="Enter password">
                </div>
                
                <div class="mb-6 flex justify-center">
                    <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                </div>
                
                <button type="submit" 
                    class="w-full bg-gradient-to-r from-primary to-cyan text-white font-bold py-4 px-6 rounded-xl hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Login
                </button>
            </form>
        </div>
    </div>
</body>
</html>
<?php
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && isset($_POST['submission_id'])) {
    $submission_id = (int)$_POST['submission_id'];
    $new_status = $conn->real_escape_string($_POST['new_status']);
    
    $update_sql = "UPDATE website_requests SET status = '$new_status' WHERE id = $submission_id";
    if ($conn->query($update_sql)) {
        // Redirect to refresh the page
        header("Location: ?status=" . urlencode($_GET['status'] ?? '') . "&search=" . urlencode($_GET['search'] ?? '') . "&date_from=" . urlencode($_GET['date_from'] ?? '') . "&date_to=" . urlencode($_GET['date_to'] ?? '') . "&page=" . urlencode($_GET['page'] ?? '1'));
        exit();
    }
}

$records_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Search and filter parameters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : 'pending';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Build WHERE clause
$where_conditions = [];
if (!empty($search)) {
    $where_conditions[] = "(first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR email LIKE '%$search%' OR company LIKE '%$search%' OR project_name LIKE '%$search%' OR phone LIKE '%$search%')";
}
if (!empty($status_filter) && $status_filter !== 'all') {
    $where_conditions[] = "status = '$status_filter'";
}
if (!empty($date_from)) {
    $where_conditions[] = "DATE(created_at) >= '$date_from'";
}
if (!empty($date_to)) {
    $where_conditions[] = "DATE(created_at) <= '$date_to'";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get total count for pagination
$count_sql = "SELECT COUNT(*) as total FROM website_requests $where_clause";
$count_result = $conn->query($count_sql);
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Fetch all submissions with pagination
$sql = "SELECT * FROM website_requests $where_clause ORDER BY created_at DESC LIMIT $records_per_page OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submissions - Cool Collect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00AA55',
                        'primary-light': '#00AFF2',
                        cyan: '#00AFF2',
                        yellow: '#EFD600',
                        orange: '#F34D01',
                        magenta: '#C428C9'
                    }
                }
            }
        }
    </script>
    <style>
        .detail-row { display: grid; grid-template-columns: 200px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #f0f0f0; }
        .detail-label { font-weight: 700; color: #2c3e50; }
        .detail-value { color: #555; }
        .pagination-btn { transition: all 0.3s; }
        .pagination-btn:hover:not(:disabled) { transform: translateY(-2px); }
        .pagination-btn:disabled { opacity: 0.5; cursor: not-allowed; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 via-white to-blue-50">
    <!-- Header -->
    <div class="bg-white shadow-lg border-b-4 border-primary">
        <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-black bg-gradient-to-r from-primary to-cyan bg-clip-text text-transparent">
                        <i class="fas fa-chart-line mr-3"></i>
                        Form Submissions Dashboard
                    </h1>
                    <p class="text-gray-600 mt-2">Manage and view all website request submissions</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="bg-primary/10 text-primary px-4 py-2 rounded-lg font-bold">
                        <i class="fas fa-database mr-2"></i>
                        Total: <?php echo $total_records; ?>
                    </span>
                    <span class="text-gray-600">
                        <i class="fas fa-user-circle mr-1"></i>
                        <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </span>
                    <a href="?logout=1" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-bold transition-all duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 py-6">
        <form method="GET" action="" class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-search mr-1 text-primary"></i>
                        Search
                    </label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                        class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-primary transition-all"
                        placeholder="Name, email, company...">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-filter mr-1 text-cyan"></i>
                        Status
                    </label>
                    <select name="status" 
                        class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-cyan transition-all">
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Statuses</option>
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-1 text-orange"></i>
                        From Date
                    </label>
                    <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>"
                        class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-orange transition-all">
                </div>

                <!-- Date To -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-1 text-magenta"></i>
                        To Date
                    </label>
                    <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>"
                        class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-magenta transition-all">
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" 
                    class="bg-gradient-to-r from-primary to-cyan text-white font-bold py-2 px-6 rounded-lg hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-search mr-2"></i>
                    Apply Filters
                </button>
                <a href="interface.php" 
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-6 rounded-lg transition-all duration-300">
                    <i class="fas fa-redo mr-2"></i>
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Content -->
    <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 py-8">
        <?php if ($result->num_rows > 0): ?>
            <div class="space-y-6">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border-l-8 border-primary">
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-primary/5 to-cyan/5 p-6 border-b-2 border-gray-100">
                            <div class="flex justify-between items-start flex-wrap gap-4">
                                <div>
                                    <h2 class="text-2xl font-black text-gray-800 mb-2">
                                        <i class="fas fa-user-circle text-primary mr-2"></i>
                                        <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>
                                    </h2>
                                    <div class="flex gap-4 text-sm text-gray-600 flex-wrap">
                                        <span><i class="fas fa-envelope text-primary mr-1"></i> <?php echo htmlspecialchars($row['email']); ?></span>
                                        <span><i class="fas fa-phone text-cyan mr-1"></i> <?php echo htmlspecialchars($row['phone']); ?></span>
                                        <?php if ($row['company']): ?>
                                            <span><i class="fas fa-building text-orange mr-1"></i> <?php echo htmlspecialchars($row['company']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="bg-white px-4 py-2 rounded-lg shadow-sm border-2 border-primary/20">
                                        <div class="text-xs text-gray-500 uppercase tracking-wide">Request ID</div>
                                        <div class="text-xl font-black text-primary">#<?php echo $row['id']; ?></div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-2">
                                        <i class="fas fa-clock mr-1"></i>
                                        <?php echo date('M d, Y - H:i', strtotime($row['created_at'])); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Details -->
                        <div class="p-6">
                            <!-- Personal Information -->
                            <div class="mb-6">
                                <h3 class="text-lg font-black text-gray-800 mb-3 flex items-center">
                                    <span class="w-8 h-8 bg-gradient-to-br from-primary to-cyan rounded-lg flex items-center justify-center text-white text-sm mr-2">1</span>
                                    Personal Information
                                </h3>
                                <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                    <div class="detail-row">
                                        <div class="detail-label">Industry:</div>
                                        <div class="detail-value"><?php echo htmlspecialchars($row['industry']); ?></div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Preferred Contact:</div>
                                        <div class="detail-value"><?php echo htmlspecialchars($row['contact_method']); ?></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Project Details -->
                            <div class="mb-6">
                                <h3 class="text-lg font-black text-gray-800 mb-3 flex items-center">
                                    <span class="w-8 h-8 bg-gradient-to-br from-cyan to-magenta rounded-lg flex items-center justify-center text-white text-sm mr-2">2</span>
                                    Project Details
                                </h3>
                                <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                    <div class="detail-row">
                                        <div class="detail-label">Project Name:</div>
                                        <div class="detail-value font-bold text-gray-800"><?php echo htmlspecialchars($row['project_name']); ?></div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Website Type:</div>
                                        <div class="detail-value"><?php echo htmlspecialchars($row['website_type']); ?></div>
                                    </div>
                                    <?php if ($row['current_website']): ?>
                                    <div class="detail-row">
                                        <div class="detail-label">Current Website:</div>
                                        <div class="detail-value"><a href="<?php echo htmlspecialchars($row['current_website']); ?>" target="_blank" class="text-primary hover:underline"><?php echo htmlspecialchars($row['current_website']); ?></a></div>
                                    </div>
                                    <?php endif; ?>
                                    <div class="detail-row">
                                        <div class="detail-label">Description:</div>
                                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($row['description'])); ?></div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Target Audience:</div>
                                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($row['target_audience'])); ?></div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Business Goals:</div>
                                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($row['business_goals'])); ?></div>
                                    </div>
                                    <?php if ($row['competitors']): ?>
                                    <div class="detail-row">
                                        <div class="detail-label">Competitors:</div>
                                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($row['competitors'])); ?></div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Features & Budget -->
                            <div class="grid md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <h3 class="text-lg font-black text-gray-800 mb-3 flex items-center">
                                        <span class="w-8 h-8 bg-gradient-to-br from-magenta to-yellow rounded-lg flex items-center justify-center text-white text-sm mr-2">3</span>
                                        Features & Requirements
                                    </h3>
                                    <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                        <?php if ($row['features']): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">Features:</div>
                                            <div class="detail-value"><?php echo htmlspecialchars($row['features']); ?></div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($row['features_description']): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">Description:</div>
                                            <div class="detail-value"><?php echo nl2br(htmlspecialchars($row['features_description'])); ?></div>
                                        </div>
                                        <?php endif; ?>
                                        <div class="detail-row">
                                            <div class="detail-label">Number of Pages:</div>
                                            <div class="detail-value"><?php echo htmlspecialchars($row['pages']); ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h3 class="text-lg font-black text-gray-800 mb-3 flex items-center">
                                        <span class="w-8 h-8 bg-gradient-to-br from-yellow to-orange rounded-lg flex items-center justify-center text-white text-sm mr-2">4</span>
                                        Budget & Timeline
                                    </h3>
                                    <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                        <div class="detail-row">
                                            <div class="detail-label">Budget:</div>
                                            <div class="detail-value font-bold text-primary"><?php echo htmlspecialchars($row['budget']); ?></div>
                                        </div>
                                        <div class="detail-row">
                                            <div class="detail-label">Timeline:</div>
                                            <div class="detail-value font-bold text-cyan"><?php echo htmlspecialchars($row['timeline']); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Technical Requirements -->
                            <div class="mb-6">
                                <h3 class="text-lg font-black text-gray-800 mb-3 flex items-center">
                                    <span class="w-8 h-8 bg-gradient-to-br from-orange to-primary rounded-lg flex items-center justify-center text-white text-sm mr-2">5</span>
                                    Technical Requirements
                                </h3>
                                <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                    <div class="detail-row">
                                        <div class="detail-label">Design Ready:</div>
                                        <div class="detail-value"><?php echo htmlspecialchars($row['has_design']); ?></div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Domain Status:</div>
                                        <div class="detail-value"><?php echo htmlspecialchars($row['domain_status']); ?></div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Hosting Status:</div>
                                        <div class="detail-value"><?php echo htmlspecialchars($row['hosting_status']); ?></div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Content Ready:</div>
                                        <div class="detail-value"><?php echo htmlspecialchars($row['content_status']); ?></div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Languages:</div>
                                        <div class="detail-value"><?php echo htmlspecialchars($row['languages']); ?></div>
                                    </div>
                                    <?php if ($row['integrations']): ?>
                                    <div class="detail-row">
                                        <div class="detail-label">Integrations:</div>
                                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($row['integrations'])); ?></div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Post-Launch & Additional -->
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <h3 class="text-lg font-black text-gray-800 mb-3 flex items-center">
                                        <span class="w-8 h-8 bg-gradient-to-br from-magenta to-primary rounded-lg flex items-center justify-center text-white text-sm mr-2">6</span>
                                        Post-Launch

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="mt-8 flex justify-center items-center gap-2">
                    <!-- Previous Button -->
                    <a href="?page=<?php echo max(1, $page - 1); ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status_filter) ? '&status=' . urlencode($status_filter) : ''; ?><?php echo !empty($date_from) ? '&date_from=' . urlencode($date_from) : ''; ?><?php echo !empty($date_to) ? '&date_to=' . urlencode($date_to) : ''; ?>"
                        class="pagination-btn bg-white text-gray-700 font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg <?php echo $page <= 1 ? 'pointer-events-none opacity-50' : ''; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>

                    <!-- Page Numbers -->
                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                        <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status_filter) ? '&status=' . urlencode($status_filter) : ''; ?><?php echo !empty($date_from) ? '&date_from=' . urlencode($date_from) : ''; ?><?php echo !empty($date_to) ? '&date_to=' . urlencode($date_to) : ''; ?>"
                            class="pagination-btn <?php echo $i === $page ? 'bg-gradient-to-r from-primary to-cyan text-white' : 'bg-white text-gray-700'; ?> font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <!-- Next Button -->
                    <a href="?page=<?php echo min($total_pages, $page + 1); ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status_filter) ? '&status=' . urlencode($status_filter) : ''; ?><?php echo !empty($date_from) ? '&date_from=' . urlencode($date_from) : ''; ?><?php echo !empty($date_to) ? '&date_to=' . urlencode($date_to) : ''; ?>"
                        class="pagination-btn bg-white text-gray-700 font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg <?php echo $page >= $total_pages ? 'pointer-events-none opacity-50' : ''; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

                <!-- Page Info -->
                <div class="mt-4 text-center text-gray-600">
                    Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?> submissions
                </div>
            <?php endif; ?>
                                    </h3>
                                    <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                        <div class="detail-row">
                                            <div class="detail-label">Maintenance:</div>
                                            <div class="detail-value"><?php echo htmlspecialchars($row['maintenance_needed']); ?></div>
                                        </div>
                                        <div class="detail-row">
                                            <div class="detail-label">SEO Needed:</div>
                                            <div class="detail-value"><?php echo htmlspecialchars($row['seo_needed']); ?></div>
                                        </div>
                                        <?php if ($row['traffic_expectation']): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">Expected Traffic:</div>
                                            <div class="detail-value"><?php echo htmlspecialchars($row['traffic_expectation']); ?></div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div>
                                    <h3 class="text-lg font-black text-gray-800 mb-3 flex items-center">
                                        <span class="w-8 h-8 bg-gradient-to-br from-yellow to-magenta rounded-lg flex items-center justify-center text-white text-sm mr-2">7</span>
                                        Additional Info
                                    </h3>
                                    <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                        <?php if ($row['inspiration']): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">Inspiration:</div>
                                            <div class="detail-value"><?php echo nl2br(htmlspecialchars($row['inspiration'])); ?></div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($row['additional']): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">Notes:</div>
                                            <div class="detail-value"><?php echo nl2br(htmlspecialchars($row['additional'])); ?></div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($row['referral']): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">Referral:</div>
                                            <div class="detail-value"><?php echo htmlspecialchars($row['referral']); ?></div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="bg-gray-50 px-6 py-4 border-t-2 border-gray-100">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Status: <span class="font-bold text-<?php echo $row['status'] === 'pending' ? 'yellow' : 'primary'; ?>-600"><?php echo ucfirst($row['status']); ?></span>
                                </span>
                                <div class="flex gap-2">
                                    <?php if ($row['status'] === 'pending'): ?>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="submission_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="new_status" value="completed">
                                        <input type="hidden" name="update_status" value="1">
                                        <button type="submit" class="bg-gradient-to-r from-primary to-cyan hover:from-primary/90 hover:to-cyan/90 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                                            <i class="fas fa-check-circle mr-1"></i> Mark as Completed
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <button onclick="window.print()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300">
                                        <i class="fas fa-print mr-1"></i> Print
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-inbox text-gray-400 text-5xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-600 mb-2">No Submissions Yet</h2>
                <p class="text-gray-500">Form submissions will appear here once users start submitting requests.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
$conn->close();
?>
