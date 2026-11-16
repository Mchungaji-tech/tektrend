<?php
/**
 * Assessment Controller (Signals of Interest / ScoreApp Engine)
 * Implements Daniel Priestley's methodology:
 * - Dynamic diagnostic landing pages where prospects signal interest
 * - Scores prospect readiness across 4 key growth dimensions
 * - Captures qualified leads directly into the LAPS pipeline
 * - Populates the 3 Baskets (Situation, Prize, Problem) automatically
 */

class AssessmentController extends Controller {

    /**
     * Public Diagnostic Assessment Landing Page
     * e.g. /assessment/growth-readiness
     */
    public function show($slug = 'growth-readiness') {
        $slug = trim($slug);
        $assessment = $this->db->fetch(
            "SELECT * FROM assessments WHERE slug = ? AND status = 'active'",
            [$slug]
        );

        if (!$assessment) {
            // Fallback to first active assessment
            $assessment = $this->db->fetch("SELECT * FROM assessments WHERE status = 'active' ORDER BY id ASC LIMIT 1");
            if (!$assessment) {
                http_response_code(404);
                echo "Assessment not found.";
                exit;
            }
        }

        // Fetch questions with their options
        $questions = $this->db->fetchAll(
            "SELECT * FROM assessment_questions WHERE assessment_id = ? ORDER BY sort_order ASC, id ASC",
            [$assessment['id']]
        );

        foreach ($questions as &$q) {
            $q['options'] = $this->db->fetchAll(
                "SELECT * FROM assessment_options WHERE question_id = ? ORDER BY id ASC",
                [$q['id']]
            );
        }

        $this->view->setLayout(null);
        $this->render('assessment/show', [
            'pageTitle'   => $assessment['title'] . ' · ScoreApp Diagnostic',
            'assessment'  => $assessment,
            'questions'   => $questions
        ]);
    }

    /**
     * Submit Assessment and generate qualified LAPS lead
     */
    public function submit($slug = 'growth-readiness') {
        $assessment = $this->db->fetch(
            "SELECT * FROM assessments WHERE slug = ? AND status = 'active'",
            [$slug]
        );

        if (!$assessment) {
            redirect('/');
        }

        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $answers = $_POST['answers'] ?? [];

        if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->flash('error', 'Please provide a valid name and email address to calculate your scorecard.');
            redirect('/assessment/' . $slug);
        }

        // Calculate score & compile 3 baskets
        $totalScore = 0;
        $maxPossible = 0;
        $basketNotes = [
            'situation' => '',
            'prize'     => '',
            'problem'   => '',
            'solution'  => ''
        ];
        $detailedAnswers = [];

        foreach ($answers as $qId => $optId) {
            $q = $this->db->fetch("SELECT * FROM assessment_questions WHERE id = ?", [$qId]);
            $opt = $this->db->fetch("SELECT * FROM assessment_options WHERE id = ?", [$optId]);
            if ($q && $opt) {
                $score = (int)($opt['score'] ?? 5);
                $totalScore += $score;
                $maxPossible += 10;

                $basketType = $q['basket'] ?? 'situation';
                $basketNotes[$basketType] .= $q['question_text'] . "\n-> " . $opt['option_text'] . "\n\n";

                $detailedAnswers[] = [
                    'question' => $q['question_text'],
                    'answer'   => $opt['option_text'],
                    'score'    => $score,
                    'basket'   => $basketType,
                    'hint'     => $opt['insight_hint'] ?? ''
                ];
            }
        }

        $scorePercentage = $maxPossible > 0 ? (int)round(($totalScore / $maxPossible) * 100) : 50;

        // Split name into first and last
        $nameParts = explode(' ', $name, 2);
        $firstName = $nameParts[0];
        $lastName  = $nameParts[1] ?? 'Lead';

        // 1. Create or update Lead directly in Tek Trend LAPS Engine
        $existingLead = $this->db->fetch("SELECT id FROM leads WHERE email = ?", [$email]);
        $leadId = null;

        if ($existingLead) {
            $leadId = $existingLead['id'];
            $this->db->execute(
                "UPDATE leads SET 
                    assessment_score = ?,
                    signal_type = 'assessment',
                    present_situation = COALESCE(NULLIF(present_situation, ''), ?),
                    prize_outcome = COALESCE(NULLIF(prize_outcome, ''), ?),
                    problem_criteria = COALESCE(NULLIF(problem_criteria, ''), ?),
                    notes = CONCAT(COALESCE(notes,''), '\n[Scorecard completed: ', ?, '% on ', NOW(), ']'),
                    updated_at = NOW()
                 WHERE id = ?",
                [$scorePercentage, $basketNotes['situation'], $basketNotes['prize'], $basketNotes['problem'], $scorePercentage, $leadId]
            );
        } else {
            $this->db->insert(
                "INSERT INTO leads (first_name, last_name, email, phone, company, status, laps_stage, signal_type, assessment_score, present_situation, prize_outcome, problem_criteria, value, priority, notes)
                 VALUES (?, ?, ?, ?, ?, 'new', 'lead', 'assessment', ?, ?, ?, ?, 1500.00, 'high', ?)",
                [
                    $firstName, $lastName, $email, $phone, $company,
                    $scorePercentage,
                    $basketNotes['situation'],
                    $basketNotes['prize'],
                    $basketNotes['problem'],
                    "Lead generated via ScoreApp Diagnostic [{$assessment['title']}]. Score: {$scorePercentage}%"
                ]
            );
            $leadId = $this->db->lastInsertId();
        }

        // 2. Save submission record
        $this->db->insert(
            "INSERT INTO assessment_submissions (assessment_id, lead_id, name, email, phone, company, score_percentage, answers_json)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $assessment['id'],
                $leadId,
                $name,
                $email,
                $phone,
                $company,
                $scorePercentage,
                json_encode($detailedAnswers, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
            ]
        );

        // Render scorecard results page
        $this->view->setLayout(null);
        $this->render('assessment/results', [
            'pageTitle'       => 'Your Scorecard Results · ' . $assessment['title'],
            'assessment'      => $assessment,
            'name'            => $name,
            'scorePercentage' => $scorePercentage,
            'answers'         => $detailedAnswers,
            'leadId'          => $leadId
        ]);
    }

    /**
     * Admin view to manage Assessments & Submissions
     */
    public function manage() {
        $this->requireAuth();

        $assessments = $this->db->fetchAll(
            "SELECT a.*, 
                    (SELECT COUNT(*) FROM assessment_submissions WHERE assessment_id = a.id) as submission_count,
                    (SELECT AVG(score_percentage) FROM assessment_submissions WHERE assessment_id = a.id) as avg_score
             FROM assessments a 
             ORDER BY a.created_at DESC"
        );

        $recentSubmissions = $this->db->fetchAll(
            "SELECT s.*, a.title as assessment_title, l.id as lead_id, l.laps_stage
             FROM assessment_submissions s
             LEFT JOIN assessments a ON s.assessment_id = a.id
             LEFT JOIN leads l ON s.lead_id = l.id
             ORDER BY s.created_at DESC
             LIMIT 25"
        );

        $this->render('assessment/manage', [
            'pageTitle'         => 'Signals of Interest & Scorecards (ScoreApp Engine)',
            'currentPage'       => 'assessments',
            'assessments'       => $assessments,
            'recentSubmissions' => $recentSubmissions
        ]);
    }

    /**
     * View detailed answers for a specific submission
     */
    public function responses($id) {
        $this->requireAuth();

        $submission = $this->db->fetch(
            "SELECT s.*, a.title as assessment_title, l.first_name, l.last_name, l.laps_stage
             FROM assessment_submissions s
             LEFT JOIN assessments a ON s.assessment_id = a.id
             LEFT JOIN leads l ON s.lead_id = l.id
             WHERE s.id = ?",
            [$id]
        );

        if (!$submission) {
            $this->session->flash('error', 'Submission record not found.');
            redirect('/assessments');
        }

        $answers = json_decode($submission['answers_json'] ?? '[]', true) ?: [];

        $this->render('assessment/response_detail', [
            'pageTitle'   => 'Scorecard Submission: ' . htmlspecialchars($submission['name']),
            'currentPage' => 'assessments',
            'submission'  => $submission,
            'answers'     => $answers
        ]);
    }
}
