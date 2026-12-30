<?php
/**
 * Application Bootstrap
 * Initializes the application, loads dependencies, registers routes
 */

class App {
    private $router;
    private $middleware;

    public function __construct() {
        $this->router = new Router();
        $this->middleware = new Middleware();
    }

    /**
     * Bootstrap the application
     */
    public function bootstrap() {
        // Run middleware
        $this->middleware->handle();

        // Ensure role/portal schema exists (idempotent runtime migration)
        $this->ensureRoleSchema();
        $this->ensureLapsSchema();

        // Clean expired sessions (random chance to avoid overhead)
        if (rand(1, 100) <= 5) {
            $this->middleware->cleanExpiredSessions();
        }

        // Register all routes
        $this->registerRoutes();

        // Dispatch request
        $this->router->dispatch();
    }

    /**
     * Register all application routes
     */
    private function registerRoutes() {
        // Landing page & Public Live Demos
        $this->router->get('/', 'HomeController@index');
        $this->router->get('/live-demos', 'PortfolioController@showcase');
        $this->router->get('/live-demo', 'PortfolioController@showcase');
        $this->router->get('/live_demo', 'PortfolioController@showcase');
        $this->router->post('/live-demos/request', 'PortfolioController@requestSystem');
        $this->router->post('/demos/request-system', 'PortfolioController@requestSystem');
        $this->router->post('/book-consultation', 'HomeController@bookConsultation');
        $this->router->post('/place-bid', 'HomeController@placeBid');
        $this->router->post('/invest', 'HomeController@submitInvestment');
        $this->router->post('/api/ai/chat', 'AiChatController@chat');
        $this->router->post('/api/ai-chat', 'AiChatController@chat');

        // SEO discovery endpoints
        $this->router->get('/sitemap.xml', 'HomeController@sitemap');
        $this->router->get('/robots.txt', 'HomeController@robots');

        // Blog / Insights (public SEO content + admin CMS)
        $this->router->get('/blog', 'BlogController@index');
        $this->router->get('/blog-manage', 'BlogController@manage', ['staff']);
        $this->router->get('/blog-manage/create', 'BlogController@create', ['staff']);
        $this->router->post('/blog-manage', 'BlogController@store', ['staff']);
        $this->router->get('/blog-manage/{id}/edit', 'BlogController@edit', ['staff']);
        $this->router->post('/blog-manage/{id}', 'BlogController@update', ['staff']);
        $this->router->get('/blog-manage/{id}/delete', 'BlogController@destroy', ['staff']);
        $this->router->get('/blog/{slug}', 'BlogController@show');

        // Authentication routes
        $this->router->get('/login', 'AuthController@login', ['guest']);
        $this->router->post('/login', 'AuthController@authenticate');
        $this->router->get('/register', 'AuthController@register', ['admin']);
        $this->router->post('/register', 'AuthController@store', ['admin']);
        $this->router->get('/forgot-password', 'AuthController@forgotPassword', ['guest']);
        $this->router->post('/forgot-password', 'AuthController@sendReset');
        $this->router->get('/reset-password', 'AuthController@resetPassword', ['guest']);
        $this->router->post('/reset-password', 'AuthController@updatePassword');
        $this->router->get('/logout', 'AuthController@logout', ['staff']);

        // Google OAuth 2.0 (Sign in with Google & direct callbacks)
        $this->router->get('/auth/google', 'GoogleAuthController@redirect', ['guest']);
        $this->router->get('/auth/google/callback', 'GoogleAuthController@callback');
        $this->router->get('/callback.php', 'GoogleAuthController@callback');
        $this->router->get('/callback', 'GoogleAuthController@callback');

        // GitHub OAuth 2.0 (Sign in with GitHub)
        $this->router->get('/auth/github', 'GithubAuthController@redirect', ['guest']);
        $this->router->get('/auth/github/callback', 'GithubAuthController@callback', ['guest']);

        // Public Turnkey Software Shop & Legal / FAQ
        $this->router->get('/shop', 'PortfolioController@shop');
        $this->router->post('/checkout/initiate', 'CheckoutController@initiate');
        $this->router->get('/checkout/callback', 'CheckoutController@callback');
        $this->router->get('/checkout/success', 'CheckoutController@success');
        $this->router->get('/checkout/download/{token}', 'CheckoutController@download');
        $this->router->post('/webhook/paystack', 'CheckoutController@webhook');
        $this->router->get('/privacy', 'HomeController@privacy');
        $this->router->get('/privacy-policy', 'HomeController@privacy');
        $this->router->get('/faq', 'HomeController@faq');
        $this->router->get('/faqs', 'HomeController@faq');

        // Public email unsubscribe (signed link per subscriber)
        $this->router->get('/unsubscribe', 'EmailController@unsubscribe');
        $this->router->get('/unsubscribe/{token}', 'EmailController@unsubscribe');

        // Dashboard
        $this->router->get('/dashboard', 'DashboardController@index', ['staff']);
        $this->router->get('/dashboard/stats', 'DashboardController@stats', ['staff']);
        $this->router->get('/dashboard/online-users', 'DashboardController@onlineUsers', ['staff']);
        $this->router->get('/dashboard/work-status', 'DashboardController@workStatus', ['staff']);

        // Consultations & Video Meeting Booking
        $this->router->get('/consultations', 'ConsultationController@index', ['staff']);
        $this->router->get('/consultations/{id}', 'ConsultationController@show', ['staff']);
        $this->router->post('/consultations/{id}/status', 'ConsultationController@updateStatus', ['staff']);
        $this->router->get('/consultations/{id}/delete', 'ConsultationController@delete', ['staff']);
        // Consultations join via an auto-created Google Meet link (stored in meeting_link); no embedded room.

        // Investor Relations & Capital
        $this->router->get('/investments', 'InvestmentController@index', ['staff']);
        $this->router->get('/investments/{id}', 'InvestmentController@show', ['staff']);
        $this->router->post('/investments/{id}/status', 'InvestmentController@updateStatus', ['staff']);
        $this->router->get('/investments/{id}/delete', 'InvestmentController@delete', ['staff']);

        // Marketplace & Awwwards Bidding
        $this->router->get('/marketplace', 'MarketplaceController@index', ['staff']);
        $this->router->get('/marketplace/create', 'MarketplaceController@create', ['staff']);
        $this->router->post('/marketplace', 'MarketplaceController@store', ['staff']);
        $this->router->get('/marketplace/bids', 'MarketplaceController@bids', ['staff']);
        $this->router->post('/marketplace/bids/{id}/status', 'MarketplaceController@updateBidStatus', ['staff']);
        $this->router->get('/marketplace/{id}/edit', 'MarketplaceController@edit', ['staff']);
        $this->router->post('/marketplace/{id}', 'MarketplaceController@update', ['staff']);
        $this->router->get('/marketplace/{id}/delete', 'MarketplaceController@delete', ['staff']);

        // Contracts & Scope Agreements
        $this->router->get('/contracts', 'ContractController@index', ['staff']);
        $this->router->get('/contracts/create', 'ContractController@create', ['staff']);
        $this->router->post('/contracts', 'ContractController@store', ['staff']);
        $this->router->get('/contracts/{id}', 'ContractController@show', ['staff']);
        $this->router->get('/contracts/{id}/edit', 'ContractController@edit', ['staff']);
        $this->router->post('/contracts/{id}', 'ContractController@update', ['staff']);
        $this->router->get('/contracts/{id}/print', 'ContractController@printContract', ['staff']);
        $this->router->get('/contracts/{id}/delete', 'ContractController@delete', ['staff']);

        // Leads / CRM
        $this->router->get('/leads', 'LeadController@index', ['staff']);
        $this->router->get('/leads/pipeline', 'LeadController@pipeline', ['staff']);
        $this->router->post('/leads/{id}/stage', 'LeadController@updateStage', ['staff']);
        $this->router->get('/leads/create', 'LeadController@create', ['staff']);
        $this->router->post('/leads', 'LeadController@store', ['staff']);
        $this->router->get('/leads/{id}', 'LeadController@show', ['staff']);
        $this->router->get('/leads/{id}/edit', 'LeadController@edit', ['staff']);
        $this->router->post('/leads/{id}', 'LeadController@update', ['staff']);
        $this->router->get('/leads/{id}/delete', 'LeadController@delete', ['staff']);
        $this->router->post('/leads/{id}/activity', 'LeadController@addActivity', ['staff']);
        $this->router->get('/leads/followup', 'LeadController@followup', ['staff']);

        // LAPS Sales Engine (Daniel Priestley Methodology)
        $this->router->get('/laps', 'LapsController@index', ['staff']);
        $this->router->post('/laps/stage/{id}', 'LapsController@updateStage', ['staff']);
        $this->router->get('/laps/pitch/{id}', 'LapsController@hookPitch', ['staff']);
        $this->router->post('/laps/pitch/{id}', 'LapsController@saveHookPitch', ['staff']);
        $this->router->get('/laps/studio', 'LapsController@presentationStudioIndex', ['staff']);
        $this->router->get('/laps/studio/{id}', 'LapsController@presentationStudio', ['staff']);
        $this->router->post('/laps/studio/{id}', 'LapsController@savePresentation', ['staff']);
        $this->router->get('/laps/golf-bag', 'LapsController@golfBag', ['staff']);
        $this->router->post('/laps/golf-bag', 'LapsController@storeGolfBagItem', ['staff']);
        $this->router->post('/laps/golf-bag/{id}/delete', 'LapsController@deleteGolfBagItem', ['staff']);
        $this->router->get('/laps/followups', 'LapsController@followups', ['staff']);
        $this->router->post('/laps/followups/{id}/touch', 'LapsController@recordTouch', ['staff']);
        $this->router->post('/laps/followups/{id}/reactivate', 'LapsController@sendReactivation', ['staff']);
        $this->router->post('/laps/ai/analyze', 'LapsController@aiAnalyze', ['staff']);

        // ScoreApp-style Signals of Interest (Diagnostic Scorecards)
        $this->router->get('/assessment/{slug}', 'AssessmentController@show');
        $this->router->post('/assessment/{slug}/submit', 'AssessmentController@submit');
        $this->router->get('/assessments', 'AssessmentController@manage', ['staff']);
        $this->router->get('/assessments/{id}/responses', 'AssessmentController@responses', ['staff']);

        // Customers
        $this->router->get('/customers', 'CustomerController@index', ['staff']);
        $this->router->get('/customers/create', 'CustomerController@create', ['staff']);
        $this->router->post('/customers', 'CustomerController@store', ['staff']);
        $this->router->get('/customers/{id}', 'CustomerController@show', ['staff']);
        $this->router->get('/customers/{id}/edit', 'CustomerController@edit', ['staff']);
        $this->router->post('/customers/{id}', 'CustomerController@update', ['staff']);
        $this->router->get('/customers/{id}/delete', 'CustomerController@delete', ['staff']);

        // Invoices
        $this->router->get('/invoices', 'InvoiceController@index', ['staff']);
        $this->router->get('/invoices/create', 'InvoiceController@create', ['staff']);
        $this->router->post('/invoices', 'InvoiceController@store', ['staff']);
        $this->router->get('/invoices/{id}', 'InvoiceController@show', ['staff']);
        $this->router->get('/invoices/{id}/edit', 'InvoiceController@edit', ['staff']);
        $this->router->post('/invoices/{id}', 'InvoiceController@update', ['staff']);
        $this->router->get('/invoices/{id}/delete', 'InvoiceController@delete', ['staff']);
        $this->router->get('/invoices/{id}/pdf', 'InvoiceController@pdf', ['staff']);

        // Finances
        $this->router->get('/finances', 'FinanceController@index', ['staff']);
        $this->router->get('/finances/create', 'FinanceController@create', ['staff']);
        $this->router->post('/finances', 'FinanceController@store', ['staff']);
        $this->router->get('/finances/{id}/edit', 'FinanceController@edit', ['staff']);
        $this->router->post('/finances/{id}', 'FinanceController@update', ['staff']);
        $this->router->get('/finances/{id}/delete', 'FinanceController@delete', ['staff']);

        // Budgets
        $this->router->get('/budgets', 'FinanceController@budgets', ['staff']);
        $this->router->get('/budgets/create', 'FinanceController@createBudget', ['staff']);
        $this->router->post('/budgets', 'FinanceController@storeBudget', ['staff']);
        $this->router->get('/budgets/{id}/edit', 'FinanceController@editBudget', ['staff']);
        $this->router->post('/budgets/{id}', 'FinanceController@updateBudget', ['staff']);

        // Taxes
        $this->router->get('/taxes', 'FinanceController@taxes', ['staff']);
        $this->router->get('/taxes/create', 'FinanceController@createTax', ['staff']);
        $this->router->post('/taxes', 'FinanceController@storeTax', ['staff']);

        // Email Marketing
        $this->router->get('/emails', 'EmailController@index', ['staff']);
        $this->router->get('/emails/create', 'EmailController@create', ['staff']);
        $this->router->post('/emails', 'EmailController@store', ['staff']);
        $this->router->get('/emails/{id}', 'EmailController@show', ['staff']);
        $this->router->get('/emails/{id}/send', 'EmailController@send', ['staff']);
        $this->router->get('/emails/subscribers', 'EmailController@subscribers', ['staff']);
        $this->router->post('/emails/subscribers', 'EmailController@addSubscriber', ['staff']);

        // Events & Calendar
        $this->router->get('/events', 'EventController@index', ['staff']);
        $this->router->get('/events/calendar', 'EventController@calendar', ['staff']);
        $this->router->get('/events/create', 'EventController@create', ['staff']);
        $this->router->post('/events', 'EventController@store', ['staff']);
        $this->router->get('/events/{id}', 'EventController@show', ['staff']);
        $this->router->get('/events/{id}/edit', 'EventController@edit', ['staff']);
        $this->router->post('/events/{id}', 'EventController@update', ['staff']);
        $this->router->get('/events/{id}/delete', 'EventController@delete', ['staff']);

        // Timetable
        $this->router->get('/timetable', 'EventController@timetable', ['staff']);
        $this->router->post('/timetable', 'EventController@storeTimetable', ['staff']);

        // Tasks
        $this->router->get('/tasks', 'TaskController@index', ['staff']);
        $this->router->get('/tasks/create', 'TaskController@create', ['staff']);
        $this->router->post('/tasks', 'TaskController@store', ['staff']);
        $this->router->get('/tasks/{id}', 'TaskController@show', ['staff']);
        $this->router->get('/tasks/{id}/edit', 'TaskController@edit', ['staff']);
        $this->router->post('/tasks/{id}', 'TaskController@update', ['staff']);
        $this->router->get('/tasks/{id}/delete', 'TaskController@delete', ['staff']);
        $this->router->post('/tasks/{id}/comment', 'TaskController@addComment', ['staff']);

        // Chat / Virtual Office
        $this->router->get('/chat', 'ChatController@index', ['staff']);
        $this->router->get('/chat/room/{id}', 'ChatController@room', ['staff']);
        $this->router->post('/chat/room/{id}/message', 'ChatController@sendMessage', ['staff']);
        $this->router->post('/chat/room/{id}/send', 'ChatController@sendMessage', ['staff']);
        $this->router->post('/chat/room/{id}/typing', 'ChatController@typing', ['staff']);
        $this->router->get('/chat/messages/{id}', 'ChatController@getMessages', ['staff']);
        $this->router->get('/chat/online', 'ChatController@onlineUsers', ['staff']);

        // Meetings / Video Conferencing
        $this->router->get('/meetings', 'ChatController@meetings', ['staff']);
        $this->router->get('/meetings/create', 'ChatController@createMeeting', ['staff']);
        $this->router->post('/meetings', 'ChatController@storeMeeting', ['staff']);
        $this->router->post('/meetings/instant', 'ChatController@startInstantMeeting', ['staff']);
        $this->router->get('/meetings/{id}', 'ChatController@joinMeeting', ['staff']);
        $this->router->get('/meetings/{id}/join', 'ChatController@joinMeeting', ['staff']);
        $this->router->get('/meetings/{id}/start', 'ChatController@startMeeting', ['staff']);
        $this->router->get('/meetings/{id}/end', 'ChatController@endMeeting', ['staff']);

        // Employees
        $this->router->get('/employees', 'EmployeeController@index', ['staff']);
        $this->router->get('/employees/create', 'EmployeeController@create', ['staff']);
        $this->router->post('/employees', 'EmployeeController@store', ['staff']);
        $this->router->get('/employees/{id}', 'EmployeeController@show', ['staff']);
        $this->router->get('/employees/{id}/edit', 'EmployeeController@edit', ['staff']);
        $this->router->post('/employees/{id}', 'EmployeeController@update', ['staff']);
        $this->router->get('/employees/{id}/delete', 'EmployeeController@delete', ['staff']);

        // Departments
        $this->router->get('/departments', 'DepartmentController@index', ['staff']);
        $this->router->get('/departments/create', 'DepartmentController@create', ['staff']);
        $this->router->post('/departments', 'DepartmentController@store', ['staff']);
        $this->router->get('/departments/{id}/edit', 'DepartmentController@edit', ['staff']);
        $this->router->post('/departments/{id}', 'DepartmentController@update', ['staff']);
        $this->router->get('/departments/{id}/delete', 'DepartmentController@delete', ['staff']);

        // Demos & Hosting Projects (Public showcase for guests, management panel for admins)
        $this->router->get('/demos', 'PortfolioController@index');
        $this->router->get('/demos/create', 'PortfolioController@create', ['staff']);
        $this->router->post('/demos/store', 'PortfolioController@store', ['staff']);
        $this->router->get('/demos/{id}/edit', 'PortfolioController@edit', ['staff']);
        $this->router->post('/demos/{id}/update', 'PortfolioController@update', ['staff']);
        $this->router->post('/demos/{id}/delete', 'PortfolioController@destroy', ['staff']);
        $this->router->get('/demos/{id}/delete', 'PortfolioController@destroy', ['staff']);

        // Content Management
        $this->router->get('/content', 'ContentController@index', ['staff']);
        $this->router->post('/content/bulk-update', 'ContentController@bulkUpdate', ['staff']);
        $this->router->get('/content/{key}/edit', 'ContentController@edit', ['staff']);
        $this->router->post('/content/{key}', 'ContentController@update', ['staff']);

        // QR Code Studio & Business Cards (backend) + public QR rendering endpoints
        $this->router->get('/qr-studio', 'QrCodeController@index', ['staff']);
        $this->router->get('/qr/card', 'QrCodeController@card', ['staff']);
        $this->router->get('/qr/card/png', 'QrCodeController@cardPng', ['staff']);
        $this->router->get('/qr/card/pdf', 'QrCodeController@cardPdf', ['staff']);
        $this->router->post('/qr/upload-logo', 'QrCodeController@uploadLogo', ['staff']);
        $this->router->get('/qr/view', 'QrCodeController@view');
        $this->router->get('/qr/png', 'QrCodeController@png');
        $this->router->get('/qr/svg', 'QrCodeController@svg');
        $this->router->get('/qr/pdf', 'QrCodeController@pdf');

        // Settings
        $this->router->get('/settings', 'SettingController@index', ['staff']);
        $this->router->post('/settings', 'SettingController@update', ['staff']);

        // Users (Admin)
        $this->router->get('/users', 'UserController@index', ['staff']);
        $this->router->get('/users/create', 'UserController@create', ['staff']);
        $this->router->post('/users', 'UserController@store', ['staff']);
        $this->router->get('/users/{id}/edit', 'UserController@edit', ['staff']);
        $this->router->post('/users/{id}', 'UserController@update', ['staff']);
        $this->router->get('/users/{id}/delete', 'UserController@delete', ['staff']);

        // Work status update
        $this->router->post('/work-status', 'DashboardController@updateWorkStatus', ['staff']);

        // AJAX endpoints
        $this->router->get('/api/online-users', 'DashboardController@apiOnlineUsers', ['staff']);
        $this->router->get('/api/dashboard-stats', 'DashboardController@apiStats', ['staff']);
        $this->router->get('/api/chat/messages/{id}', 'ChatController@apiMessages', ['staff']);

        // ---- Staff console home (alias) ----
        $this->router->get('/admin', 'DashboardController@index', ['staff']);
        $this->router->get('/admin/register', 'AuthController@register', ['admin']);
        $this->router->post('/admin/register', 'AuthController@store', ['admin']);

        // ---- Admin: Partner applications & approval ----
        $this->router->get('/admin/partners', 'PartnerAdminController@index', ['staff']);
        $this->router->post('/admin/partners/{id}/approve', 'PartnerAdminController@approve', ['staff']);
        $this->router->post('/admin/partners/{id}/reject', 'PartnerAdminController@reject', ['staff']);

        // ---- Public: self-service registration ----
        $this->router->get('/signup', 'AuthController@signup', ['guest']);
        $this->router->post('/signup', 'AuthController@createClient');
        $this->router->get('/partner-apply', 'PartnerController@apply', ['guest']);
        $this->router->post('/partner-apply', 'PartnerController@storeApplication');

        // ---- Client portal (self-service) ----
        $this->router->get('/portal', 'ClientController@dashboard', ['client']);
        $this->router->get('/portal/invoices', 'ClientController@invoices', ['client']);
        $this->router->get('/portal/invoices/{id}', 'ClientController@invoice', ['client']);
        $this->router->get('/portal/projects', 'ClientController@projects', ['client']);
        $this->router->get('/portal/shop', 'ClientController@shop', ['client']);
        $this->router->get('/portal/profile', 'ClientController@profile', ['client']);
        $this->router->post('/portal/profile', 'ClientController@updateProfile', ['client']);
        $this->router->get('/portal/logout', 'AuthController@logout', ['client']);

        // ---- Partner portal ----
        $this->router->get('/partners/pending', 'PartnerController@pending', ['partner']);
        $this->router->get('/partners', 'PartnerController@dashboard', ['approved_partner']);
        $this->router->get('/partners/shop', 'PartnerController@shop', ['approved_partner']);
        $this->router->get('/partners/referrals', 'PartnerController@referrals', ['approved_partner']);
        $this->router->post('/partners/referrals/submit', 'PartnerController@submitReferral', ['approved_partner']);
        $this->router->get('/partners/payouts', 'PartnerController@payouts', ['approved_partner']);
        $this->router->get('/partners/profile', 'PartnerController@profile', ['partner']);
        $this->router->post('/partners/profile', 'PartnerController@updateProfile', ['partner']);
        $this->router->get('/partners/logout', 'AuthController@logout', ['partner']);
    }

    /**
     * Idempotent runtime migration for role/portal schema (client & partner areas).
     */
    private function ensureRoleSchema() {
        try {
            $db = Database::getInstance();
        } catch (\Throwable $e) {
            return; // No DB - skip silently
        }

        try {
            // Widen users.role to include client + partner (only if not already)
            $roleCol = $db->fetchAll("SHOW COLUMNS FROM `users` LIKE 'role'");
            $roleDef = $roleCol[0]['Type'] ?? '';
            if ($roleDef && stripos($roleDef, 'client') === false) {
                $db->execute("ALTER TABLE `users` MODIFY `role` ENUM('admin','manager','employee','accountant','sales','support','client','partner') DEFAULT 'employee'");
            }

            // Widen users.status to include pending
            $statusCol = $db->fetchAll("SHOW COLUMNS FROM `users` LIKE 'status'");
            $statusDef = $statusCol[0]['Type'] ?? '';
            if ($statusDef && stripos($statusDef, 'pending') === false) {
                $db->execute("ALTER TABLE `users` MODIFY `status` ENUM('active','inactive','suspended','pending') DEFAULT 'active'");
            }

            // Link customers to a login user
            $uidCol = $db->fetchAll("SHOW COLUMNS FROM `customers` LIKE 'user_id'");
            if (empty($uidCol)) {
                $db->execute("ALTER TABLE `customers` ADD COLUMN `user_id` INT UNSIGNED DEFAULT NULL AFTER `id`");
                $db->execute("ALTER TABLE `customers` ADD KEY `user_id` (`user_id`)");
            }

            // Partners table
            $db->execute("CREATE TABLE IF NOT EXISTS `partners` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `user_id` INT UNSIGNED NOT NULL,
                `company_name` VARCHAR(150) DEFAULT NULL,
                `website` VARCHAR(255) DEFAULT NULL,
                `about` TEXT DEFAULT NULL,
                `status` ENUM('pending','approved','rejected') DEFAULT 'pending',
                `commission_rate` DECIMAL(5,2) DEFAULT 10.00,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `user_id` (`user_id`),
                KEY `status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (\Throwable $e) {
            error_log('ensureRoleSchema: ' . $e->getMessage());
        }
    }

    /**
     * Idempotent runtime migration for LAPS Sales Engine and Scorecard schema (Daniel Priestley Sales Framework)
     */
    private function ensureLapsSchema() {
        try {
            $db = Database::getInstance();
        } catch (\Throwable $e) {
            return;
        }

        try {
            // Check leads table columns
            $cols = $db->fetchAll("SHOW COLUMNS FROM `leads`");
            $names = array_column($cols, 'Field');

            if (!in_array('laps_stage', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `laps_stage` ENUM('lead','appointment','presentation','sale','lost','nurture') DEFAULT 'lead' AFTER `status`");
            }
            if (!in_array('signal_type', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `signal_type` VARCHAR(50) DEFAULT 'form' AFTER `laps_stage`");
            }
            if (!in_array('assessment_score', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `assessment_score` INT DEFAULT NULL AFTER `signal_type`");
            }
            if (!in_array('hook_pitch', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `hook_pitch` TEXT DEFAULT NULL AFTER `notes`");
            }
            if (!in_array('present_situation', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `present_situation` TEXT DEFAULT NULL AFTER `hook_pitch`");
            }
            if (!in_array('prize_outcome', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `prize_outcome` TEXT DEFAULT NULL AFTER `present_situation`");
            }
            if (!in_array('problem_criteria', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `problem_criteria` TEXT DEFAULT NULL AFTER `prize_outcome`");
            }
            if (!in_array('package_offered', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `package_offered` ENUM('bronze','silver','gold') DEFAULT NULL AFTER `problem_criteria`");
            }
            if (!in_array('objections_notes', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `objections_notes` TEXT DEFAULT NULL AFTER `package_offered`");
            }
            if (!in_array('followup_count', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `followup_count` INT DEFAULT 0 AFTER `next_followup`");
            }
            if (!in_array('reactivation_status', $names)) {
                $db->execute("ALTER TABLE `leads` ADD COLUMN `reactivation_status` ENUM('active','nurture','reactivation_sent','reengaged','given_up') DEFAULT 'active' AFTER `followup_count`");
            }

            // Tables
            $db->execute("CREATE TABLE IF NOT EXISTS `sales_golf_bag` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `title` VARCHAR(255) NOT NULL,
                `type` ENUM('insight','method','case_study','objection_handler') NOT NULL DEFAULT 'insight',
                `category` VARCHAR(100) DEFAULT 'general',
                `summary` TEXT NOT NULL,
                `talking_points` TEXT NOT NULL,
                `example_script` TEXT DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `type` (`type`),
                KEY `category` (`category`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->execute("CREATE TABLE IF NOT EXISTS `assessments` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `title` VARCHAR(255) NOT NULL,
                `slug` VARCHAR(100) NOT NULL,
                `subtitle` VARCHAR(255) DEFAULT NULL,
                `description` TEXT DEFAULT NULL,
                `target_audience` VARCHAR(255) DEFAULT NULL,
                `status` ENUM('active','inactive') DEFAULT 'active',
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `slug` (`slug`),
                KEY `status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->execute("CREATE TABLE IF NOT EXISTS `assessment_questions` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `assessment_id` INT UNSIGNED NOT NULL,
                `question_text` TEXT NOT NULL,
                `basket` ENUM('situation','prize','problem','solution') NOT NULL DEFAULT 'situation',
                `sort_order` INT DEFAULT 0,
                PRIMARY KEY (`id`),
                KEY `assessment_id` (`assessment_id`),
                KEY `basket` (`basket`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->execute("CREATE TABLE IF NOT EXISTS `assessment_options` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `question_id` INT UNSIGNED NOT NULL,
                `option_text` VARCHAR(255) NOT NULL,
                `score` INT DEFAULT 1,
                `insight_hint` VARCHAR(255) DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `question_id` (`question_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->execute("CREATE TABLE IF NOT EXISTS `assessment_submissions` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `assessment_id` INT UNSIGNED NOT NULL,
                `lead_id` INT UNSIGNED DEFAULT NULL,
                `name` VARCHAR(100) NOT NULL,
                `email` VARCHAR(100) NOT NULL,
                `phone` VARCHAR(30) DEFAULT NULL,
                `company` VARCHAR(100) DEFAULT NULL,
                `score_percentage` INT DEFAULT 0,
                `answers_json` TEXT DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `assessment_id` (`assessment_id`),
                KEY `lead_id` (`lead_id`),
                KEY `email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            // Seed default Golf Bag items if empty
            $gbCount = (int)$db->fetchColumn("SELECT COUNT(*) FROM `sales_golf_bag`");
            if ($gbCount === 0) {
                $db->execute("INSERT INTO `sales_golf_bag` (`title`, `type`, `category`, `summary`, `talking_points`, `example_script`) VALUES
                ('Founder-Led Growth & The Entrepreneurial Journey', 'insight', 'scaling', 'Moving from $500k to $5M requires transitioning from personal hustle to systemized founder authority where current revenue becomes smaller than future profit.', '- Businesses stall when they skip big-picture insights and jump straight to selling products.\n- Founder-led growth aligns personal influence with scalable assets.\n- Predictable rhythm beats seasonal sporadic spikes every time.', 'When we look at founder-led growth, the reason companies stall at the $500k mark is not lack of effort; it is that their current operational model cannot convert attention into repeatable pipeline without the founder manually touching every deal.'),
                ('The 5 Ps to Becoming a Key Person of Influence', 'method', 'authority', 'The 5-step framework to establish market dominance: Pitch, Publish, Product, Profile, and Partnerships.', '- Pitch: Communicate value with a 30-second hook pitch (Name, Same, Fame, Pain, Aim, Game).\n- Publish: Long-form content, books, and diagnostic reports to clock 2-7 hours of trust.\n- Product: Turn skills into Bronze, Silver, Gold structured packages.\n- Profile: Consistent social visibility (11 touches in 90 days).\n- Partnerships: Collaborations with non-competing complementary brands.', 'To break through noise, you do not just run ads. You execute the 5 Ps: Craft a sharp hook pitch, publish long-form assets that build deep trust, productize into 3 tiers, raise your public profile, and form strategic partnerships.'),
                ('The 11 Touches in 90 Days Visibility Law', 'insight', 'marketing', 'Research proves people only notice you for the 1st time when they have seen you for the 11th time. The clock resets every 90 days.', '- Posting once a week means prospects never reach the 11-touch threshold before the 90-day clock resets.\n- Daily or frequent short-form content drives traffic into high-converting long-form content.\n- Consistency builds familiarity and authority.', 'The harsh reality is that prospects only register your brand after seeing you 11 times within a rolling 90-day window. If you go quiet, the counter resets to zero and you leave money on the table.'),
                ('The 2-to-7 Hours Trust Threshold (Robin Dunbar)', 'insight', 'trust', 'Prospects require between 2 and 7 hours of content consumption before feeling authentic trust and readiness to buy high-ticket services.', '- Short-form (1-3 min) hooks attention.\n- Long-form (10 min to 2 hr workshops, webinars, podcasts, books) clocks the necessary 2-7 hours.\n- Signals of interest occur naturally once this threshold is crossed.', 'According to research by Professor Robin Dunbar, trust requires between 2 and 7 hours of meaningful exposure. Short-form reels get you noticed; long-form deep dives build the trust required to sign contracts.'),
                ('The 3 Baskets Discovery Framework', 'method', 'sales_call', 'In every sales presentation, fill three baskets completely before pitching any product: Present Situation, The Prize, and The Problems/Criteria.', '- Basket 1: Present Situation - Current state, limitations, and operational friction.\n- Basket 2: The Prize - The desired outcome and movie they play in their mind.\n- Basket 3: The Problem - Obstacles, past failures, and decision criteria.\n- Never reveal your solution until all three baskets are full to the brim.', 'Before we look at software or architectures, I want to make sure I completely understand where you are today, the exact prize and milestone you envision achieving, and what specific roadblocks have stood in your way.'),
                ('Gold, Silver & Bronze Solution Packaging', 'method', 'pricing', 'Package solutions into three tiers anchored by visual brochures or decks to align with different buyer appetites.', '- Bronze: Entry-level foundation or self-service.\n- Silver: Comprehensive growth package with hands-on implementation.\n- Gold: All-in high-touch transformation with VIP speed and dedicated architecture.\n- 50%+ of human brain processes visual information: always use a visual deck/aid.', 'We structure our engagements in Bronze, Silver, and Gold tiers. Bronze gets you up and running; Silver gives you the complete managed system; and Gold gives you enterprise-grade full-scale acceleration with dedicated architects.'),
                ('The Ball-Boy Technique for Objections', 'objection_handler', 'objections', 'Never play conversational tennis. Instead, act like a ball-boy: catch each objection, write it down, ask if there is anything else, and answer in batch.', '- Stop conversational tennis: It exhausts the prospect and creates defensive tension.\n- Catch and acknowledge: Note down price, timing, scope, or team buy-in without arguing.\n- Confirm: Is there anything else beside these?\n- Address all bundled concerns holistically with clarity.', 'That is a very fair point regarding timing. Let me make a note of that alongside price and scope. Is there anything else on your mind before we address the whole picture together?'),
                ('The \"Have You Given Up on [X]?\" Reactivation Email', 'objection_handler', 'reactivation', 'High-response reactivation email for stale leads that gently provokes a decision while inviting them to retake a diagnostic scorecard.', '- 9-word style provocation: Have you given up on [achieving X]?\n- Unsubscribes uncommitted leads cleanly and reactivates warm prospects.\n- Directs them to a diagnostic assessment or calculator to restart the LAPS cycle.', 'Subject: Have you given up on [Business Growth / Scaling Systems]?\nHi [Name],\nWe haven\'t connected in a while. Are you still focused on solving this, or has this project taken a back seat? If you\'re still exploring solutions, take 2 minutes to complete our updated Growth Scorecard here: [Link]. Otherwise, let me know and I will stop following up.')");
            }

            // Seed assessment if empty
            $aCount = (int)$db->fetchColumn("SELECT COUNT(*) FROM `assessments`");
            if ($aCount === 0) {
                $db->execute("INSERT INTO `assessments` (`id`, `title`, `slug`, `subtitle`, `description`, `target_audience`, `status`) VALUES
                (1, 'Business Growth & Sales Readiness Scorecard', 'growth-readiness', 'Discover Your Sales Pipeline & Systems Bottlenecks in 2 Minutes', 'Benchmark your lead generation, sales presentation, and follow-up rhythm against high-performing companies using the LAPS methodology.', 'Founders, Executives, Sales Leaders, and Business Owners', 'active')");

                $db->execute("INSERT INTO `assessment_questions` (`id`, `assessment_id`, `question_text`, `basket`, `sort_order`) VALUES
                (1, 1, 'Which statement best describes your current lead generation consistency?', 'situation', 1),
                (2, 1, 'What is your primary desired outcome (your prize) for the next 12 months?', 'prize', 2),
                (3, 1, 'What is the biggest roadblock preventing your sales conversions right now?', 'problem', 3),
                (4, 1, 'How structured is your sales presentation and follow-up process today?', 'solution', 4)");

                $db->execute("INSERT INTO `assessment_options` (`question_id`, `option_text`, `score`, `insight_hint`) VALUES
                (1, 'Sporadic: We rely on occasional word-of-mouth with no predictable rhythm.', 3, 'Needs 11 Touches in 90 Days visibility system.'),
                (1, 'Moderate: We post content occasionally, but few leads book appointments.', 6, 'Needs Signal of Interest landing pages & scorecards.'),
                (1, 'Consistent: We generate predictable weekly leads into our sales pipeline.', 10, 'Strong lead foundation, ready for presentation optimization.'),
                (2, 'Stabilize cash flow and reach baseline profitability.', 5, 'Focus on rapid 1-minute speed-to-lead and hook pitching.'),
                (2, 'Double our annual revenue and scale into multi-tier high-ticket services.', 9, 'Target Founder-Led Growth & 3-tier Gold/Silver/Bronze packaging.'),
                (2, 'Build an autonomous, asset-driven virtual enterprise that operates without founder burnout.', 10, 'Ready for full systems automation & Key Person of Influence status.'),
                (3, 'Prospects stall, delay decisions, or disappear after receiving our proposal.', 4, 'Lack of 3 Baskets discovery and 48-hour 7-touch cadence.'),
                (3, 'We experience price resistance and get stuck in conversational tennis.', 5, 'Apply the Ball-Boy technique & Gold/Silver/Bronze anchoring.'),
                (3, 'Our pipeline drops off because our follow-up is ad-hoc or feels uncomfortable.', 4, 'Automate the 7-touch follow-up and reactivation sequence.'),
                (4, 'No formal script: We just chat with prospects and wing our meetings.', 2, 'Implement the 10-Step Sales Presentation framework immediately.'),
                (4, 'We have a pitch deck, but close rates are unpredictable.', 6, 'Upgrade from Product pitch to Insight -> Method -> Solution model.'),
                (4, 'Fully documented 10-step process with structured objection handling.', 10, 'Optimized presentation rhythm, focus on weekly LAPS metrics.')");
            }
        } catch (\Throwable $e) {
            error_log('ensureLapsSchema: ' . $e->getMessage());
        }
    }
}
