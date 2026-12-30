<?php
/**
 * Home Controller
 * Serves the public consultancy platform, video consultation booking, Awwwards design bidding, AI chatbot demo & team showcase
 */
class HomeController extends Controller {

    /**
     * Display the public consultancy landing page
     */
    public function index() {
        // Fetch settings
        $settings = [];
        try {
            $rows = $this->db->fetchAll("SELECT `key`, `value` FROM settings");
            foreach ($rows as $row) {
                $settings[$row['key']] = $row['value'];
            }
        } catch (\Throwable $e) {
            $settings = [];
        }

        // Fetch active design bidding items (Awwwards-style)
        $designItems = [];
        try {
            $designItems = $this->db->fetchAll(
                "SELECT * FROM design_items WHERE status = 'active' ORDER BY id DESC"
            );
        } catch (\Throwable $e) {
            $designItems = [];
        }

        // Fetch leadership & team members
        $team = [];
        try {
            $team = $this->db->fetchAll(
                "SELECT u.first_name, u.last_name, u.position, u.role, u.email, u.avatar, d.name as department_name 
                 FROM users u 
                 LEFT JOIN departments d ON u.department_id = d.id 
                 WHERE u.status = 'active' 
                 ORDER BY u.id ASC"
            );
        } catch (\Throwable $e) {
            $team = [];
        }

        // Fetch CMS content
        $cms = [];
        try {
            $contentRows = $this->db->fetchAll("SELECT `key`, `content` FROM content WHERE is_active = 1");
            foreach ($contentRows as $cr) {
                $cms[$cr['key']] = $cr['content'];
            }
        } catch (\Throwable $e) {
            $cms = [];
        }

        // Fetch portfolio demos safely with auto-creation & sync fallback
        $this->ensurePortfolioDemosTable();
        $portfolioDemos = [];
        try {
            $portfolioDemos = $this->db->fetchAll(
                "SELECT * FROM portfolio_demos WHERE is_featured = 1 ORDER BY sort_order ASC, id DESC LIMIT 15"
            );
        } catch (\Throwable $e) {
            if ($this->ensurePortfolioDemosTable()) {
                try {
                    $portfolioDemos = $this->db->fetchAll(
                        "SELECT * FROM portfolio_demos WHERE is_featured = 1 ORDER BY sort_order ASC, id DESC LIMIT 15"
                    );
                } catch (\Throwable $ex) {
                    $portfolioDemos = [];
                }
            }
        }

        // Disable dashboard layout for standalone luxury landing page
        $this->view->setLayout(null);
        $this->render('home/index', [
            'settings'       => $settings,
            'designItems'    => $designItems,
            'portfolioDemos' => $portfolioDemos,
            'team'           => $team,
            'cms'            => $cms
        ]);
    }

    /**
     * Public Consultation Booking Handler (auto-creates a Google Meet join link)
     */
    public function bookConsultation() {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $serviceType = trim($_POST['service_type'] ?? 'Web Architecture');
        $preferredDate = trim($_POST['preferred_date'] ?? date('Y-m-d', strtotime('+1 day')));
        $preferredTime = trim($_POST['preferred_time'] ?? '10:00 AM');
        $notes = trim($_POST['notes'] ?? '');

        $botError = BotChallenge::verify('consultation');
        if ($botError !== null) {
            $this->session->flash('error', $botError);
            redirect('/#consultation');
            return;
        }

        if (empty($name) || empty($email)) {
            $this->session->flash('error', 'Please provide your name and email address to book a consultation.');
            redirect('/#consultation');
            return;
        }

        // Auto-create a Google Meet link for the booked slot (best-effort).
        $startTs = strtotime($preferredDate . ' ' . $preferredTime) ?: time();
        $start = date('Y-m-d H:i:s', $startTs);
        $end = date('Y-m-d H:i:s', $startTs + (45 * 60));
        $meetingLink = GoogleMeet::isConfigured()
            ? GoogleMeet::createMeeting('Consultation: ' . $name, $start, $end, array_values(array_filter([$email])), $notes)
            : null;
        $meetingId = substr(chunk_split((string)rand(1000000000, 9999999999), 3, '-'), 0, -1);

        // Insert Consultation
        $consultId = $this->db->insert(
            "INSERT INTO consultations (name, email, phone, company, service_type, preferred_date, preferred_time, duration_minutes, meeting_link, meeting_id, status, notes) 
             VALUES (?, ?, ?, ?, ?, ?, ?, 45, ?, ?, 'confirmed', ?)",
            [$name, $email, $phone, $company, $serviceType, $preferredDate, $preferredTime, $meetingLink, $meetingId, $notes]
        );

        // Auto-create lead in CRM
        $this->db->insert(
            "INSERT INTO leads (source_id, assigned_to, first_name, last_name, email, phone, company, value, status, priority, notes, next_followup) 
             VALUES (1, 3, ?, '', ?, ?, ?, 5000.00, 'contacted', 'urgent', ?, ?)",
            [$name, $email, $phone, $company, "Booked video consultation for $serviceType. Meet link: " . ($meetingLink ?: 'pending') . ". Notes: $notes", $preferredDate . ' ' . date('H:i:s', strtotime($preferredTime))]
        );

        BotChallenge::consume();
        $joinMsg = $meetingLink ? "Join link: $meetingLink" : 'Your Google Meet link will be emailed once the session is confirmed.';
        $this->session->flash('success', "🎉 Your consultation is booked for $preferredDate at $preferredTime! Booking code: $meetingId. $joinMsg");
        redirect('/#consultation');
    }

    /**
     * Public Design Bidding & Buy Now Handler
     */
    public function placeBid() {
        $itemId = (int)($_POST['design_item_id'] ?? 0);
        $bidderName = trim($_POST['bidder_name'] ?? '');
        $bidderEmail = trim($_POST['bidder_email'] ?? '');
        $bidderPhone = trim($_POST['bidder_phone'] ?? '');
        $bidAmount = (float)($_POST['bid_amount'] ?? 0);
        $message = trim($_POST['message'] ?? '');
        $isBuyNow = isset($_POST['buy_now']) && $_POST['buy_now'] == '1';

        $item = $this->db->fetch("SELECT * FROM design_items WHERE id = ? AND status = 'active' LIMIT 1", [$itemId]);

        if (!$item) {
            $this->session->flash('error', 'Design item not found or bidding has closed.');
            redirect('/#marketplace');
            return;
        }

        if (empty($bidderName) || empty($bidderEmail)) {
            $this->session->flash('error', 'Please enter your name and email to submit a bid.');
            redirect('/#marketplace');
            return;
        }

        if ($isBuyNow) {
            $bidAmount = $item['buy_now_price'];
        } else {
            if ($bidAmount <= $item['current_bid']) {
                $this->session->flash('error', 'Your bid must be greater than the current highest bid ($' . number_format($item['current_bid'], 2) . ').');
                redirect('/#marketplace');
                return;
            }
        }

        // Insert Bid
        $this->db->insert(
            "INSERT INTO design_bids (design_item_id, bidder_name, bidder_email, bidder_phone, bid_amount, message, status) 
             VALUES (?, ?, ?, ?, ?, ?, 'pending')",
            [$itemId, $bidderName, $bidderEmail, $bidderPhone, $bidAmount, $message]
        );

        // Update item current bid and count
        $newStatus = $isBuyNow ? 'sold' : 'active';
        $this->db->execute(
            "UPDATE design_items SET current_bid = ?, total_bids = total_bids + 1, status = ? WHERE id = ?",
            [$bidAmount, $newStatus, $itemId]
        );

        // Auto-create lead in CRM for sales rep follow-up
        $this->db->insert(
            "INSERT INTO leads (source_id, assigned_to, first_name, last_name, email, phone, company, value, status, priority, notes) 
             VALUES (3, 3, ?, '', ?, ?, 'Design Marketplace Bidder', ?, 'proposal', 'high', ?)",
            [$bidderName, $bidderEmail, $bidderPhone, $bidAmount, "Placed bid on '{$item['title']}' for " . formatCurrency($bidAmount) . ". Client message: $message"]
        );

        if ($isBuyNow) {
            $this->session->flash('success', "🚀 Congratulations! You initiated Buy Now for '{$item['title']}' at " . formatCurrency($bidAmount) . ". Our design team has reserved the code repository and will email the handover pack!");
        } else {
            $this->session->flash('success', "🔥 Bid of " . formatCurrency($bidAmount) . " successfully placed on '{$item['title']}'! You are currently the highest bidder.");
        }

        redirect('/#marketplace');
    }

    /**
     * Public AI Chatbot API Endpoint
     */
    public function apiAiChat() {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $input = json_decode($raw, true) ?: $_POST;
        $message = strtolower(trim($input['message'] ?? ''));

        if (empty($message)) {
            echo json_encode(['reply' => "Hello! I am TekTrend's AI Solutions Architect. Ask me about our software consulting, custom PHP systems, Google Workspace automation, Awwwards design bidding, or book a live video consultation!"]);
            exit;
        }

        $reply = "";
        if (str_contains($message, 'price') || str_contains($message, 'cost') || str_contains($message, 'quote') || str_contains($message, 'rate')) {
            $reply = "💡 **Instant Estimate Guide**: Custom Enterprise Web Apps range from KSh 150,000 to KSh 850,000 depending on complexity. Our Awwwards-caliber design templates start at KSh 65,000 on live bid. Consulting retainers start at KSh 120,000/mo. Would you like to schedule a free 45-min video consultation to scope your project?";
        } elseif (str_contains($message, 'zoom') || str_contains($message, 'consult') || str_contains($message, 'book') || str_contains($message, 'meet')) {
            $reply = "📅 **Schedule a Video Consultation**: You can book directly with David (CEO) or Alex (Chief Architect) right on this page! Simply scroll to the Consultation section, pick your preferred date and 45-minute slot, and you'll receive your instant secure video meeting room link.";
        } elseif (str_contains($message, 'whatsapp') || str_contains($message, 'call') || str_contains($message, 'phone') || str_contains($message, 'contact')) {
            $reply = "📱 **WhatsApp Quick Connect**: You can chat directly with our engineering team on WhatsApp at **+254 707 246 273** or click the green WhatsApp button in the corner for instant response.";
        } elseif (str_contains($message, 'bid') || str_contains($message, 'marketplace') || str_contains($message, 'awwwards') || str_contains($message, 'template') || str_contains($message, 'buy')) {
            $reply = "🏆 **Design Marketplace**: We showcase exclusive, award-winning website systems open for live bidding. Check out 'Apex Luxury Real Estate' and 'Horizon Cloud SaaS' in our Marketplace section to place a bid or choose Buy Now!";
        } elseif (str_contains($message, 'tech') || str_contains($message, 'stack') || str_contains($message, 'php') || str_contains($message, 'google') || str_contains($message, 'ai')) {
            $reply = "⚡ **Our Core Tech Specializations**: High-performance PHP 8.x MVC, Google Apps Script & Sheets Enterprise ERP, MySQL/MariaDB database architecture, WebRTC teleconferencing, and custom OpenAI/LLM API integrations.";
        } else {
            $reply = "Thank you for reaching out! Tek Trend Innovations delivers high-impact software systems, AI automation, and Awwwards-standard digital experiences. Would you like to book a 1-on-1 video consultation or explore our live design marketplace?";
        }

        echo json_encode([
            'reply'     => $reply,
            'timestamp' => date('H:i')
        ]);
        exit;
    }

    /**
     * XML Sitemap endpoint for Search Engines
     */
    public function sitemap() {
        header('Content-Type: application/xml; charset=UTF-8');
        header('X-Robots-Tag: noindex');

        $baseUrl = rtrim(url('/'), '/');
        $demos = [];
        try {
            $demos = $this->db->fetchAll("SELECT demo_url, updated_at FROM portfolio_demos WHERE is_featured = 1");
        } catch (\Throwable $e) {
            $demos = [];
        }

        $staticDemos = [
            '/live_demo/graphic.html',
            '/live_demo/digital_markting.html',
            '/live_demo/e-commerce.html',
            '/live_demo/law_firm.html',
            '/live_demo/church.html',
            '/live_demo/restaurant.html',
            '/live_demo/nexus.html',
            '/live_demo/engineering.html',
            '/live_demo/magazine.html',
            '/live_demo/agency.html',
            '/live_demo/residence.html',
            '/live_demo/hotel.html'
        ];

        $today = date('Y-m-d');

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        echo '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
        echo '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . "\n";

        // Home page
        echo "  <url>\n";
        echo "    <loc>" . htmlspecialchars($baseUrl . '/', ENT_XML1) . "</loc>\n";
        echo "    <lastmod>" . $today . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>1.0</priority>\n";
        echo "  </url>\n";

        // Live Demos Showcase
        echo "  <url>\n";
        echo "    <loc>" . htmlspecialchars($baseUrl . '/live-demos', ENT_XML1) . "</loc>\n";
        echo "    <lastmod>" . $today . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.9</priority>\n";
        echo "  </url>\n";

        // Blog / Insights hub + published articles
        echo "  <url>\n";
        echo "    <loc>" . htmlspecialchars($baseUrl . '/blog', ENT_XML1) . "</loc>\n";
        echo "    <lastmod>" . $today . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.9</priority>\n";
        echo "  </url>\n";
        $blogPosts = [];
        try {
            $blogPosts = $this->db->fetchAll("SELECT slug, updated_at FROM blog_posts WHERE status = 'published'");
        } catch (\Throwable $e) {
            $blogPosts = [];
        }
        foreach ($blogPosts as $bp) {
            $modDate = !empty($bp['updated_at']) ? date('Y-m-d', strtotime($bp['updated_at'])) : $today;
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($baseUrl . '/blog/' . $bp['slug'], ENT_XML1) . "</loc>\n";
            echo "    <lastmod>" . $modDate . "</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.7</priority>\n";
            echo "  </url>\n";
        }

        // Dynamic or static prototypes
        $seen = [];
        if (!empty($demos)) {
            foreach ($demos as $demo) {
                $rawUrl = $demo['demo_url'] ?? '';
                if (empty($rawUrl)) continue;
                $fullUrl = strpos($rawUrl, 'http') === 0 ? $rawUrl : ($baseUrl . '/' . ltrim($rawUrl, '/'));
                if (isset($seen[$fullUrl])) continue;
                $seen[$fullUrl] = true;
                $modDate = !empty($demo['updated_at']) ? date('Y-m-d', strtotime($demo['updated_at'])) : $today;
                echo "  <url>\n";
                echo "    <loc>" . htmlspecialchars($fullUrl, ENT_XML1) . "</loc>\n";
                echo "    <lastmod>" . $modDate . "</lastmod>\n";
                echo "    <changefreq>monthly</changefreq>\n";
                echo "    <priority>0.8</priority>\n";
                echo "  </url>\n";
            }
        }

        foreach ($staticDemos as $sDemo) {
            $fullUrl = $baseUrl . $sDemo;
            if (isset($seen[$fullUrl])) continue;
            $seen[$fullUrl] = true;
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($fullUrl, ENT_XML1) . "</loc>\n";
            echo "    <lastmod>" . $today . "</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.8</priority>\n";
            echo "  </url>\n";
        }

        echo '</urlset>';
        exit;
    }

    /**
     * robots.txt dynamic endpoint
     */
    public function robots() {
        header('Content-Type: text/plain; charset=UTF-8');
        $baseUrl = rtrim(url('/'), '/');
        echo "# Tek Trend Innovations - Robots Configuration\n";
        echo "# " . $baseUrl . "\n\n";
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Allow: /live-demos\n";
        echo "Allow: /live-demo\n";
        echo "Allow: /live_demo/\n";
        echo "Allow: /blog\n";
        echo "Allow: /sitemap.xml\n\n";
        echo "# Protected Back-office & Private Modules\n";
        echo "Disallow: /dashboard\n";
        echo "Disallow: /dashboard/\n";
        echo "Disallow: /leads\n";
        echo "Disallow: /finances\n";
        echo "Disallow: /invoices\n";
        echo "Disallow: /contracts\n";
        echo "Disallow: /marketplace\n";
        echo "Disallow: /consultations\n";
        echo "Disallow: /users\n";
        echo "Disallow: /settings\n";
        echo "Disallow: /tasks\n";
        echo "Disallow: /chat\n";
        echo "Disallow: /departments\n";
        echo "Disallow: /employees\n";
        echo "Disallow: /emails\n";
        echo "Disallow: /login\n";
        echo "Disallow: /register\n";
        echo "Disallow: /forgot-password\n";
        echo "Disallow: /reset-password\n";
        echo "Disallow: /blog-manage\n";
        echo "Disallow: /api/\n\n";
        echo "Sitemap: " . $baseUrl . "/sitemap.xml\n";
        exit;
    }

    /**
     * Public Investor Relations Inquiry Submission Handler
     */
    public function submitInvestment() {
        $this->ensureInvestmentsTable();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $investorType = trim($_POST['investor_type'] ?? 'Angel Investor');
        $investmentAmount = (float)($_POST['investment_amount'] ?? 1000);
        $notes = trim($_POST['notes'] ?? '');

        if (empty($name) || empty($email)) {
            $this->session->flash('error', 'Please provide your investor/firm name and email.');
            redirect('/#top');
            return;
        }

        try {
            // Store investment inquiry
            $this->db->insert(
                "INSERT INTO investments (investor_name, email, phone, investor_type, target_amount, notes, status, created_at) 
                 VALUES (?, ?, ?, ?, ?, ?, 'inquiry', NOW())",
                [$name, $email, $phone, $investorType, $investmentAmount, $notes]
            );

            // Auto-create VIP Lead in CRM
            $this->db->insert(
                "INSERT INTO leads (source_id, assigned_to, first_name, last_name, email, phone, company, value, status, priority, notes) 
                 VALUES (1, 1, ?, '', ?, ?, ?, ?, 'proposal', 'urgent', ?)",
                [$name, $email, $phone, "$investorType ($name)", $investmentAmount, "Investor Relations inquiry from $name for " . formatCurrency($investmentAmount) . " ($investorType). Notes: $notes"]
            );

            $this->session->flash('success', "💎 Thank you, $name! Your investment inquiry of " . formatCurrency($investmentAmount) . " has been received. Our executive leadership at Tektrend Softwares Eldoret will reach out with the investor pack & data room access.");
        } catch (\Throwable $e) {
            $this->session->flash('success', "💎 Thank you, $name! Your investment interest has been noted. Our team will contact you shortly.");
        }

        redirect('/#top');
    }

    /**
     * Ensure investments table exists in MySQL
     */
    private function ensureInvestmentsTable() {
        try {
            $this->db->execute("
                CREATE TABLE IF NOT EXISTS investments (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    investor_name VARCHAR(191) NOT NULL,
                    email VARCHAR(191) NOT NULL,
                    phone VARCHAR(50) DEFAULT NULL,
                    investor_type VARCHAR(100) DEFAULT 'Angel Investor',
                    target_amount DECIMAL(15,2) DEFAULT 1000.00,
                    status ENUM('inquiry', 'nda_sent', 'data_room_access', 'term_sheet', 'funded', 'archived') DEFAULT 'inquiry',
                    notes TEXT DEFAULT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Privacy Policy page
     */
    public function privacy() {
        $settings = $this->getSettings();
        $this->view->setLayout(null);
        $this->render('home/privacy', [
            'settings' => $settings,
            'pageTitle' => 'Privacy Policy · Tektrend Softwares'
        ], null);
    }

    /**
     * Frequently Asked Questions (FAQ) page
     */
    public function faq() {
        $settings = $this->getSettings();
        $this->view->setLayout(null);
        $this->render('home/faq', [
            'settings' => $settings,
            'pageTitle' => 'Frequently Asked Questions (FAQ) · Tektrend Softwares'
        ], null);
    }

    private function getSettings() {
        $settings = [];
        try {
            $rows = $this->db->fetchAll("SELECT `key`, `value` FROM settings");
            foreach ($rows as $row) {
                $settings[$row['key']] = $row['value'];
            }
        } catch (\Throwable $e) {}
        return $settings;
    }
}

