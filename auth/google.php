<?php
require_once __DIR__ . '/../config/helpers.php';

// ─── Google OAuth Credentials ────────────────────────────────────────────────
// Get these from https://console.cloud.google.com → APIs & Services → Credentials
// Replace the placeholders below with your real values to enable Google login.
define('GOOGLE_CLIENT_ID',     'YOUR_GOOGLE_CLIENT_ID');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET');
// Encode spaces in the folder name so Google accepts the redirect URI
define('GOOGLE_REDIRECT_URI',  str_replace(' ', '%20', BASE_URL) . 'auth/google.php');
// ─────────────────────────────────────────────────────────────────────────────

// If credentials are still placeholders, show a friendly error page
if (GOOGLE_CLIENT_ID === 'YOUR_GOOGLE_CLIENT_ID') {
    $page_title = "Google Login - Setup Required";
    require_once __DIR__ . '/../includes/header.php';
    require_once __DIR__ . '/../includes/navbar.php';
    ?>
    <div class="container py-5 my-5">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="text-center p-5 rounded-4 shadow-lg" style="background:#1a2332; border:1px solid #2d3748;">
            <div style="width:72px;height:72px;background:#fef3c7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
              <svg width="36" height="36" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.2l6.7-6.7C35.8 2.5 30.2 0 24 0 14.6 0 6.6 5.4 2.5 13.3l7.8 6C12.3 13 17.7 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v8.5h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8C43.6 37.5 46.5 31.4 46.5 24.5z"/>
                <path fill="#FBBC05" d="M10.3 28.7A14.6 14.6 0 0 1 9.5 24c0-1.6.3-3.2.8-4.7l-7.8-6A23.9 23.9 0 0 0 0 24c0 3.9.9 7.5 2.5 10.8l7.8-6.1z"/>
                <path fill="#34A853" d="M24 48c6.2 0 11.4-2 15.2-5.5l-7.5-5.8c-2 1.4-4.6 2.2-7.7 2.2-6.3 0-11.6-4.2-13.5-9.9l-7.8 6C6.5 42.5 14.6 48 24 48z"/>
              </svg>
            </div>
            <h4 class="fw-bold mb-2" style="color:#f1f5f9;">Google Login Not Configured</h4>
            <p class="mb-4" style="color:#94a3b8;">Google sign-in requires API credentials to be set up by the site administrator.</p>
            <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-gold w-100 mb-3">
              <i class="fa-solid fa-arrow-left me-2"></i> Back to Login
            </a>
            <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-outline-secondary w-100" style="color:#94a3b8;">
              Register with Email Instead
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$db = getDB();

// Step 1 – Build the Google OAuth authorization URL and redirect user there
if (isset($_GET['action']) && $_GET['action'] === 'login') {
    $params = http_build_query([
        'client_id'     => GOOGLE_CLIENT_ID,
        'redirect_uri'  => GOOGLE_REDIRECT_URI,
        'response_type' => 'code',
        'scope'         => 'openid email profile',
        'access_type'   => 'online',
        'prompt'        => 'select_account',
        'state'         => bin2hex(random_bytes(16)),
    ]);
    header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
    exit;
}

// Step 2 – Google redirects back here with ?code=...
if (isset($_GET['code'])) {

    // Exchange authorization code for an access token
    $tokenResponse = @file_get_contents('https://oauth2.googleapis.com/token', false,
        stream_context_create([
            'http' => [
                'method'          => 'POST',
                'header'          => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content'         => http_build_query([
                    'code'          => $_GET['code'],
                    'client_id'     => GOOGLE_CLIENT_ID,
                    'client_secret' => GOOGLE_CLIENT_SECRET,
                    'redirect_uri'  => GOOGLE_REDIRECT_URI,
                    'grant_type'    => 'authorization_code',
                ]),
                'ignore_errors'   => true,
            ],
        ])
    );

    $tokenData = json_decode($tokenResponse, true);

    if (empty($tokenData['access_token'])) {
        set_flash('error', 'Google authentication failed. Please try again.');
        redirect(BASE_URL . 'login.php');
    }

    // Fetch user info from Google
    $userInfo = json_decode(@file_get_contents(
        'https://www.googleapis.com/oauth2/v3/userinfo',
        false,
        stream_context_create([
            'http' => [
                'header'        => "Authorization: Bearer {$tokenData['access_token']}\r\n",
                'ignore_errors' => true,
            ],
        ])
    ), true);

    if (empty($userInfo['email'])) {
        set_flash('error', 'Could not retrieve your Google account details.');
        redirect(BASE_URL . 'login.php');
    }

    $email    = $userInfo['email'];
    $name     = $userInfo['name']  ?? $email;
    $googleId = $userInfo['sub']   ?? '';

    // Check if user already exists
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        if ($user['status'] === 'Inactive') {
            set_flash('error', 'Your account has been deactivated. Please contact support.');
            redirect(BASE_URL . 'login.php');
        }
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        log_activity('User', $user['id'], 'Google Login', 'Signed in via Google OAuth.');
        set_flash('success', 'Welcome back, ' . $user['name'] . '!');
        redirect(BASE_URL . 'dashboard.php');

    } else {
        // Add google_id column if it doesn't exist (silent migration)
        try {
            $db->exec("ALTER TABLE users ADD COLUMN google_id VARCHAR(100) DEFAULT NULL");
        } catch (Exception $e) { /* column already exists */ }

        $insert = $db->prepare(
            "INSERT INTO users (name, email, phone, password, google_id, status) VALUES (?, ?, '', '', ?, 'Active')"
        );
        $insert->execute([$name, $email, $googleId]);
        $newId = $db->lastInsertId();

        $_SESSION['user_id']   = $newId;
        $_SESSION['user_name'] = $name;
        log_activity('User', $newId, 'Google Register', 'Registered via Google OAuth.');
        set_flash('success', 'Welcome to GoDrive, ' . $name . '! Your account has been created.');
        redirect(BASE_URL . 'dashboard.php');
    }
}

// Fallback
set_flash('error', 'Invalid Google authentication request.');
redirect(BASE_URL . 'login.php');
