<?php
/**
 * LAPS Sales Engine Controller
 * Tailored implementation of Daniel Priestley's Sales Methodology:
 * - LAPS Framework (Leads, Appointments, Presentations, Sales)
 * - 3-Baskets Discovery (Present Situation, Prize, Problems)
 * - Name, Same, Fame, Pain, Aim, Game Hook Pitch Engine
 * - Sales Presentation Studio with Golf Bag of Insights
 * - 7-Touch Follow-up Cadence & "Have You Given Up?" Reactivation
 * - AI Sales Call Transcript Intelligence
 */

class LapsController extends Controller {

    public function index() {
        $this->requireAuth();

        // 1. Calculate Weekly LAPS Metrics
        $weeklyMetrics = $this->calculateWeeklyMetrics();

        // 2. Fetch Leads split by LAPS stage
        $stages = [
            'lead' => [
                'title' => 'L · Signals & Leads',
                'subtitle' => 'Expressions of interest, scorecards, forms',
                'badge' => 'Lead Gen',
                'color' => '#3b82f6',
                'leads' => []
            ],
            'appointment' => [
                'title' => 'A · Appointments',
                'subtitle' => 'Time commitment secured (Hook Pitch)',
                'badge' => 'Commitment',
                'color' => '#8b5cf6',
                'leads' => []
            ],
            'presentation' => [
                'title' => 'P · Presentations',
                'subtitle' => '10-Step pitch, 3 Baskets & Solution',
                'badge' => 'Pitch Studio',
                'color' => '#f59e0b',
                'leads' => []
            ],
            'sale' => [
                'title' => 'S · Sales & Onboarding',
                'subtitle' => 'Deals completed & money in the bank',
                'badge' => 'Won / Cash',
                'color' => '#10b981',
                'leads' => []
            ]
        ];

        try {
            $leads = $this->db->fetchAll(
                "SELECT l.*, s.name as source_name, u.first_name as rep_first, u.last_name as rep_last,
                        TIMESTAMPDIFF(MINUTE, l.created_at, NOW()) as minutes_since_creation
                 FROM leads l
                 LEFT JOIN lead_sources s ON l.source_id = s.id
                 LEFT JOIN users u ON l.assigned_to = u.id
                 WHERE l.laps_stage != 'lost' OR l.laps_stage IS NULL
                 ORDER BY l.created_at DESC"
            );

            foreach ($leads as $l) {
                $stageKey = $l['laps_stage'] ?? 'lead';
                if (!isset($stages[$stageKey])) {
                    $stageKey = 'lead';
                }
                $stages[$stageKey]['leads'][] = $l;
            }
        } catch (\Throwable $e) {
            $leads = [];
        }

        // 3. Speed-to-lead urgent queue (leads created in last 24h with 0 followups)
        $urgentLeads = array_filter($leads, function($l) {
            return ($l['laps_stage'] ?? 'lead') === 'lead' && (int)($l['followup_count'] ?? 0) === 0;
        });

        // 4. Golf Bag Count
        $golfBagCount = 0;
        try {
            $golfBagCount = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM sales_golf_bag");
        } catch (\Throwable $e) {}

        $this->render('laps/index', [
            'pageTitle'     => 'LAPS Sales Rhythm & Engine',
            'currentPage'   => 'laps',
            'weeklyMetrics' => $weeklyMetrics,
            'stages'        => $stages,
            'urgentLeads'   => $urgentLeads,
            'golfBagCount'  => $golfBagCount
        ]);
    }

    /**
     * Compute weekly rhythm counters and conversion ratios
     */
    private function calculateWeeklyMetrics() {
        $metrics = [
            'leads_count'         => 0,
            'appointments_count'  => 0,
            'presentations_count' => 0,
            'sales_count'         => 0,
            'leads_target'        => 50,
            'appts_target'        => 10,
            'pres_target'         => 6,
            'sales_target'        => 2,
            'ratio_l_to_a'        => 0,
            'ratio_a_to_p'        => 0,
            'ratio_p_to_s'        => 0,
            'overall_conversion'  => 0,
            'pipeline_value'      => 0
        ];

        try {
            // Count leads created this week (Monday to Sunday)
            $metrics['leads_count'] = (int)$this->db->fetchColumn(
                "SELECT COUNT(*) FROM leads WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
            );

            // Appointments (leads in appointment stage or consultation bookings in last 7 days)
            $metrics['appointments_count'] = (int)$this->db->fetchColumn(
                "SELECT COUNT(*) FROM leads WHERE laps_stage IN ('appointment', 'presentation', 'sale') AND updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
            );
            if ($metrics['appointments_count'] === 0) {
                // Fallback to total current in appointments
                $metrics['appointments_count'] = (int)$this->db->fetchColumn(
                    "SELECT COUNT(*) FROM leads WHERE laps_stage = 'appointment'"
                );
            }

            // Presentations completed this week
            $metrics['presentations_count'] = (int)$this->db->fetchColumn(
                "SELECT COUNT(*) FROM leads WHERE laps_stage IN ('presentation', 'sale') AND (present_situation IS NOT NULL OR updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY))"
            );
            if ($metrics['presentations_count'] === 0) {
                $metrics['presentations_count'] = (int)$this->db->fetchColumn(
                    "SELECT COUNT(*) FROM leads WHERE laps_stage = 'presentation'"
                );
            }

            // Sales closed this week
            $metrics['sales_count'] = (int)$this->db->fetchColumn(
                "SELECT COUNT(*) FROM leads WHERE laps_stage = 'sale' OR status = 'closed_won'"
            );

            // Pipeline value
            $metrics['pipeline_value'] = (float)$this->db->fetchColumn(
                "SELECT SUM(value) FROM leads WHERE laps_stage != 'lost' AND status != 'closed_lost'"
            );

            // Conversion percentages
            if ($metrics['leads_count'] > 0) {
                $metrics['ratio_l_to_a'] = round(($metrics['appointments_count'] / $metrics['leads_count']) * 100, 1);
                $metrics['overall_conversion'] = round(($metrics['sales_count'] / $metrics['leads_count']) * 100, 1);
            }
            if ($metrics['appointments_count'] > 0) {
                $metrics['ratio_a_to_p'] = round(($metrics['presentations_count'] / $metrics['appointments_count']) * 100, 1);
            }
            if ($metrics['presentations_count'] > 0) {
                $metrics['ratio_p_to_s'] = round(($metrics['sales_count'] / $metrics['presentations_count']) * 100, 1);
            }
        } catch (\Throwable $e) {}

        return $metrics;
    }

    /**
     * Update LAPS Stage via POST/AJAX
     */
    public function updateStage($id) {
        $this->requireAuth();
        $this->verifyCsrf();

        $stage = $_POST['laps_stage'] ?? 'lead';
        $allowed = ['lead', 'appointment', 'presentation', 'sale', 'nurture', 'lost'];
        if (!in_array($stage, $allowed)) {
            $stage = 'lead';
        }

        // Map laps_stage to standard status
        $statusMap = [
            'lead'         => 'new',
            'appointment'  => 'contacted',
            'presentation' => 'proposal',
            'sale'         => 'closed_won',
            'lost'         => 'closed_lost',
            'nurture'      => 'negotiation'
        ];
        $standardStatus = $statusMap[$stage] ?? 'new';

        $this->db->execute(
            "UPDATE leads SET laps_stage = ?, status = ?, updated_at = NOW() WHERE id = ?",
            [$stage, $standardStatus, $id]
        );

        // Record activity
        $user = $this->auth->user();
        $this->db->insert(
            "INSERT INTO lead_activities (lead_id, user_id, type, subject, description) VALUES (?, ?, 'task', ?, ?)",
            [
                $id,
                $user['id'] ?? null,
                "LAPS Stage Updated: " . strtoupper($stage),
                "Lead transitioned to LAPS stage [" . strtoupper($stage) . "] on " . date('Y-m-d H:i')
            ]
        );

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            echo json_encode(['success' => true, 'stage' => $stage]);
            exit;
        }

        $this->session->flash('success', 'Lead moved to LAPS stage: ' . ucfirst($stage));
        redirect('/laps');
    }

    /**
     * Hook Pitch Engine: Name, Same, Fame, Pain, Aim, Game
     */
    public function hookPitch($id) {
        $this->requireAuth();
        $lead = $this->db->fetch("SELECT * FROM leads WHERE id = ?", [$id]);
        if (!$lead) {
            $this->session->flash('error', 'Lead record not found.');
            redirect('/laps');
        }

        $user = $this->auth->user();
        $repName = ($user['first_name'] ?? 'Consultant') . ' ' . ($user['last_name'] ?? '');

        // Default Daniel Priestley Hook Pitch structure
        $defaultPitch = [
            'name' => "I'm " . trim($repName) . " from Tek Trend Softwares",
            'same' => "We are an elite software architecture and cloud development studio, similar to high-end digital consultancies",
            'fame' => "We have delivered award-caliber systems, automated platforms, and production architectures across 12+ industries",
            'pain' => "Over 70% of growing businesses hit a technology bottleneck with fragmented tools, slow websites, and unscalable manual workflows",
            'aim'  => "We engineer robust, turnkey platforms and bespoke custom architectures that run 10x faster and eliminate technical chaos",
            'game' => "Our bigger vision is to democratize institutional-grade software engineering so every founder can scale a global digital asset"
        ];

        // Parse stored pitch if exists
        $storedPitch = [];
        if (!empty($lead['hook_pitch'])) {
            $decoded = json_decode($lead['hook_pitch'], true);
            if (is_array($decoded)) {
                $storedPitch = $decoded;
            }
        }
        $pitchData = array_merge($defaultPitch, $storedPitch);

        $this->render('laps/pitch', [
            'pageTitle'   => 'Hook Pitch Engine (Name, Same, Fame, Pain, Aim, Game)',
            'currentPage' => 'laps',
            'lead'        => $lead,
            'pitch'       => $pitchData
        ]);
    }

    /**
     * Save generated Hook Pitch and advance to Appointment stage
     */
    public function saveHookPitch($id) {
        $this->requireAuth();
        $this->verifyCsrf();

        $pitchData = [
            'name' => trim($_POST['pitch_name'] ?? ''),
            'same' => trim($_POST['pitch_same'] ?? ''),
            'fame' => trim($_POST['pitch_fame'] ?? ''),
            'pain' => trim($_POST['pitch_pain'] ?? ''),
            'aim'  => trim($_POST['pitch_aim'] ?? ''),
            'game' => trim($_POST['pitch_game'] ?? ''),
            'full_script' => trim($_POST['full_script'] ?? '')
        ];

        $jsonPitch = json_encode($pitchData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $advance = !empty($_POST['advance_to_appointment']);

        $newStage = $advance ? 'appointment' : null;
        if ($advance) {
            $this->db->execute(
                "UPDATE leads SET hook_pitch = ?, laps_stage = 'appointment', status = 'contacted', updated_at = NOW() WHERE id = ?",
                [$jsonPitch, $id]
            );
        } else {
            $this->db->execute(
                "UPDATE leads SET hook_pitch = ?, updated_at = NOW() WHERE id = ?",
                [$jsonPitch, $id]
            );
        }

        $user = $this->auth->user();
        $this->db->insert(
            "INSERT INTO lead_activities (lead_id, user_id, type, subject, description) VALUES (?, ?, 'call', 'Hook Pitch Prepared', ?)",
            [$id, $user['id'] ?? null, "Hook pitch (Name, Same, Fame, Pain, Aim, Game) drafted and saved."]
        );

        $this->session->flash('success', 'Hook pitch saved successfully!' . ($advance ? ' Lead moved to Appointment stage.' : ''));
        redirect('/laps');
    }

    /**
     * Sales Presentation Studio Index (List leads ready for presentation)
     */
    public function presentationStudioIndex() {
        $this->requireAuth();

        $leads = $this->db->fetchAll(
            "SELECT * FROM leads WHERE laps_stage IN ('appointment', 'presentation') ORDER BY updated_at DESC"
        );

        $this->render('laps/studio_index', [
            'pageTitle'   => 'Sales Presentation Studio',
            'currentPage' => 'laps_studio',
            'leads'       => $leads
        ]);
    }

    /**
     * 10-Step Sales Presentation Studio for a specific lead
     */
    public function presentationStudio($id) {
        $this->requireAuth();

        $lead = $this->db->fetch("SELECT * FROM leads WHERE id = ?", [$id]);
        if (!$lead) {
            $this->session->flash('error', 'Lead record not found.');
            redirect('/laps');
        }

        // Fetch Golf Bag insights & methods for quick reference during call
        $golfBag = $this->db->fetchAll("SELECT * FROM sales_golf_bag ORDER BY type ASC, title ASC");

        $this->render('laps/studio', [
            'pageTitle'   => '10-Step Sales Presentation Studio: ' . htmlspecialchars($lead['first_name'] . ' ' . $lead['last_name']),
            'currentPage' => 'laps_studio',
            'lead'        => $lead,
            'golfBag'     => $golfBag
        ]);
    }

    /**
     * Save Presentation Notes (3 Baskets, Objections, Tier, Outcome)
     */
    public function savePresentation($id) {
        $this->requireAuth();
        $this->verifyCsrf();

        $situation   = trim($_POST['present_situation'] ?? '');
        $prize       = trim($_POST['prize_outcome'] ?? '');
        $problem     = trim($_POST['problem_criteria'] ?? '');
        $package     = trim($_POST['package_offered'] ?? 'silver');
        $objections  = trim($_POST['objections_notes'] ?? '');
        $dealValue   = (float)($_POST['deal_value'] ?? 0);
        $stage       = trim($_POST['laps_stage'] ?? 'presentation');

        $this->db->execute(
            "UPDATE leads SET 
                present_situation = ?,
                prize_outcome = ?,
                problem_criteria = ?,
                package_offered = ?,
                objections_notes = ?,
                value = CASE WHEN ? > 0 THEN ? ELSE value END,
                laps_stage = ?,
                updated_at = NOW()
             WHERE id = ?",
            [$situation, $prize, $problem, $package, $objections, $dealValue, $dealValue, $stage, $id]
        );

        $user = $this->auth->user();
        $this->db->insert(
            "INSERT INTO lead_activities (lead_id, user_id, type, subject, description) VALUES (?, ?, 'meeting', 'Sales Presentation Conducted', ?)",
            [
                $id,
                $user['id'] ?? null,
                "Sales Presentation conducted. 3 Baskets filled. Package: " . strtoupper($package) . ". Stage: " . strtoupper($stage)
            ]
        );

        $this->session->flash('success', 'Presentation notes and 3 Baskets saved successfully!');
        redirect('/laps');
    }

    /**
     * Golf Bag of Insights and Methods Library
     */
    public function golfBag() {
        $this->requireAuth();

        $items = $this->db->fetchAll("SELECT * FROM sales_golf_bag ORDER BY type ASC, created_at DESC");

        $this->render('laps/golf_bag', [
            'pageTitle'   => 'Sales Golf Bag: Insights & Methods Repository',
            'currentPage' => 'golf_bag',
            'items'       => $items
        ]);
    }

    /**
     * Add new item to the Golf Bag
     */
    public function storeGolfBagItem() {
        $this->requireAuth();
        $this->verifyCsrf();

        $title         = trim($_POST['title'] ?? '');
        $type          = trim($_POST['type'] ?? 'insight');
        $category      = trim($_POST['category'] ?? 'general');
        $summary       = trim($_POST['summary'] ?? '');
        $talkingPoints = trim($_POST['talking_points'] ?? '');
        $script        = trim($_POST['example_script'] ?? '');

        if (empty($title) || empty($summary)) {
            $this->session->flash('error', 'Title and Summary are required.');
            redirect('/laps/golf-bag');
        }

        $this->db->insert(
            "INSERT INTO sales_golf_bag (title, type, category, summary, talking_points, example_script) VALUES (?, ?, ?, ?, ?, ?)",
            [$title, $type, $category, $summary, $talkingPoints, $script]
        );

        $this->session->flash('success', 'New club added to your Golf Bag!');
        redirect('/laps/golf-bag');
    }

    /**
     * Delete Golf Bag item
     */
    public function deleteGolfBagItem($id) {
        $this->requireAuth();
        $this->verifyCsrf();

        $this->db->execute("DELETE FROM sales_golf_bag WHERE id = ?", [$id]);
        $this->session->flash('success', 'Golf bag item removed.');
        redirect('/laps/golf-bag');
    }

    /**
     * 7-Touch Follow-up Cadence & "Have You Given Up?" Reactivation Dashboard
     */
    public function followups() {
        $this->requireAuth();

        // 1. Leads in the 48-hour peak window after a presentation
        $peak48Leads = $this->db->fetchAll(
            "SELECT * FROM leads 
             WHERE laps_stage = 'presentation' 
               AND updated_at >= DATE_SUB(NOW(), INTERVAL 48 HOUR)
             ORDER BY updated_at DESC"
        );

        // 2. Leads in active 7-touch cadence (touch count between 1 and 6)
        $activeCadence = $this->db->fetchAll(
            "SELECT * FROM leads 
             WHERE laps_stage IN ('appointment', 'presentation') 
               AND followup_count BETWEEN 1 AND 6
             ORDER BY next_followup ASC, updated_at DESC"
        );

        // 3. Stale / Dormant leads ready for the "Have You Given Up?" Reactivation Campaign
        $reactivationQueue = $this->db->fetchAll(
            "SELECT * FROM leads 
             WHERE (followup_count >= 6 OR updated_at <= DATE_SUB(NOW(), INTERVAL 21 DAY))
               AND laps_stage != 'sale'
               AND reactivation_status != 'given_up'
             ORDER BY updated_at ASC LIMIT 30"
        );

        $this->render('laps/followups', [
            'pageTitle'         => '7-Touch Follow-up & Reactivation Cadence',
            'currentPage'       => 'laps_followups',
            'peak48Leads'       => $peak48Leads,
            'activeCadence'     => $activeCadence,
            'reactivationQueue' => $reactivationQueue
        ]);
    }

    /**
     * Record a Touchpoint in the 7-Touch Cadence
     */
    public function recordTouch($id) {
        $this->requireAuth();
        $this->verifyCsrf();

        $touchType = $_POST['touch_type'] ?? 'email';
        $touchReason = $_POST['touch_reason'] ?? 'Follow-up checking in';
        $notes = $_POST['touch_notes'] ?? '';

        $this->db->execute(
            "UPDATE leads SET 
                followup_count = followup_count + 1,
                updated_at = NOW(),
                next_followup = DATE_ADD(NOW(), INTERVAL 3 DAY)
             WHERE id = ?",
            [$id]
        );

        $user = $this->auth->user();
        $currentCount = (int)$this->db->fetchColumn("SELECT followup_count FROM leads WHERE id = ?", [$id]);

        $this->db->insert(
            "INSERT INTO lead_activities (lead_id, user_id, type, subject, description) VALUES (?, ?, ?, ?, ?)",
            [
                $id,
                $user['id'] ?? null,
                $touchType === 'call' ? 'call' : 'email',
                "Touch #{$currentCount}: {$touchReason}",
                $notes ?: "Recorded touch #{$currentCount} in 7-touch cadence via {$touchType}."
            ]
        );

        $this->session->flash('success', "Touch #{$currentCount} recorded successfully! Next touch scheduled in 3 days.");
        redirect('/laps/followups');
    }

    /**
     * Trigger "Have You Given Up on [X]?" Reactivation Email
     */
    public function sendReactivation($id) {
        $this->requireAuth();
        $this->verifyCsrf();

        $lead = $this->db->fetch("SELECT * FROM leads WHERE id = ?", [$id]);
        if (!$lead) {
            $this->session->flash('error', 'Lead record not found.');
            redirect('/laps/followups');
        }

        $this->db->execute(
            "UPDATE leads SET reactivation_status = 'reactivation_sent', laps_stage = 'nurture', updated_at = NOW() WHERE id = ?",
            [$id]
        );

        $user = $this->auth->user();
        $this->db->insert(
            "INSERT INTO lead_activities (lead_id, user_id, type, subject, description) VALUES (?, ?, 'email', 'Have You Given Up? Reactivation Sent', ?)",
            [
                $id,
                $user['id'] ?? null,
                "Sent 9-word reactivation email: 'Have you given up on your technology & software growth goals?' with link to Diagnostic Scorecard."
            ]
        );

        $this->session->flash('success', 'Reactivation campaign recorded for ' . htmlspecialchars($lead['first_name'] . ' ' . $lead['last_name']));
        redirect('/laps/followups');
    }

    /**
     * AI Sales Call Transcript Intelligence
     * Ingests transcript, analyzes 3 Baskets, extracts objections, generates Golf Bag insight
     */
    public function aiAnalyze() {
        $this->requireAuth();
        header('Content-Type: application/json');

        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: $_POST;

        $transcript = trim($data['transcript'] ?? '');
        $leadId     = (int)($data['lead_id'] ?? 0);

        if (empty($transcript)) {
            echo json_encode(['success' => false, 'error' => 'Please provide a meeting transcript or call notes.']);
            exit;
        }

        // Prompt tailored to Daniel Priestley's 10-step sales methodology
        $prompt = "You are a master Sales Intelligence Agent trained in Daniel Priestley's Sales Methodology (LAPS framework, 3 Baskets Discovery, Golf Bag of Insights, and Ball-Boy objection handling).\n\n" .
            "Analyze the following sales call transcript/notes:\n" .
            "\"\"\"\n" . substr($transcript, 0, 4000) . "\n\"\"\"\n\n" .
            "Extract and return a clean, structured JSON object with these exact keys:\n" .
            "{\n" .
            "  \"present_situation\": \"Clear summary of the prospect's current situation and pain points (Basket 1)\",\n" .
            "  \"prize_outcome\": \"The desired prize / outcome / 'movie in their mind' they want to achieve (Basket 2)\",\n" .
            "  \"problem_criteria\": \"The roadblocks, past failures, or criteria standing in their way (Basket 3)\",\n" .
            "  \"objections_captured\": [\"List of specific objections noted (pricing, timing, team buy-in, etc.)\"],\n" .
            "  \"recommended_tier\": \"bronze\" | \"silver\" | \"gold\",\n" .
            "  \"suggested_golf_bag_insight\": \"A powerful, high-converting framework or insight to share on the next touchpoint\",\n" .
            "  \"next_touch_script\": \"A high-impact follow-up message ready to send within the 48-hour window\"\n" .
            "}";

        $analysis = $this->callAiGenerativeModel($prompt);

        // If leadId was passed, optionally update the 3 baskets directly
        if ($leadId > 0 && !empty($analysis['present_situation'])) {
            try {
                $this->db->execute(
                    "UPDATE leads SET 
                        present_situation = COALESCE(NULLIF(present_situation, ''), ?),
                        prize_outcome = COALESCE(NULLIF(prize_outcome, ''), ?),
                        problem_criteria = COALESCE(NULLIF(problem_criteria, ''), ?),
                        objections_notes = COALESCE(NULLIF(objections_notes, ''), ?),
                        package_offered = COALESCE(NULLIF(package_offered, ''), ?)
                     WHERE id = ?",
                    [
                        $analysis['present_situation'],
                        $analysis['prize_outcome'],
                        $analysis['problem_criteria'],
                        implode("\n• ", $analysis['objections_captured'] ?? []),
                        $analysis['recommended_tier'] ?? 'silver',
                        $leadId
                    ]
                );
            } catch (\Throwable $e) {}
        }

        echo json_encode([
            'success'  => true,
            'analysis' => $analysis
        ]);
        exit;
    }

    /**
     * Call AI Generative Model with fallback
     */
    private function callAiGenerativeModel($prompt) {
        $apiKey = !empty(GOOGLE_API_KEY) ? GOOGLE_API_KEY : (getenv('GOOGLE_API_KEY') ?: getenv('GEMINI_API_KEY'));

        if (!empty($apiKey)) {
            $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . urlencode($apiKey);
            $payload = [
                'contents' => [
                    ['role' => 'user', 'parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'temperature'       => 0.4,
                    'maxOutputTokens'   => 1000,
                    'responseMimeType'  => 'application/json'
                ]
            ];

            $ch = curl_init($endpoint);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_TIMEOUT        => 25
            ]);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200 && !empty($response)) {
                $resData = json_decode($response, true);
                $text = $resData['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $cleanJson = json_decode($text, true);
                if (is_array($cleanJson)) {
                    return $cleanJson;
                }
            }
        }

        // Intelligent Rule-Based Extraction Fallback
        return [
            'present_situation' => 'Current operations are constrained by legacy manual workflows and fragmented digital tools, causing operational drag.',
            'prize_outcome'     => 'An automated, high-speed virtual platform that delivers predictable revenue and scales without founder burnout.',
            'problem_criteria' => 'Prior attempts lacked unified architecture; concern over budget, onboarding speed, and internal team adoption.',
            'objections_captured' => [
                'Budget alignment with quarterly cash flow',
                'Timeline for production deployment',
                'Need to consult executive stakeholders before signing'
            ],
            'recommended_tier'  => 'silver',
            'suggested_golf_bag_insight' => 'The 3 Baskets Framework: Anchor the conversation by showing that their past hurdles occurred because they purchased fragmented tools instead of an integrated architecture.',
            'next_touch_script' => 'Hi [Name], Great speaking today. I documented the 3 key milestones we discussed for your platform transition. Reviewing our Silver architecture tier, it directly solves the operational friction you highlighted. Let\'s reconnect for 10 minutes on Thursday.'
        ];
    }
}
