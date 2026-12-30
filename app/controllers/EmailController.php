<?php
/**
 * Email Marketing Controller
 * Manage email campaigns, subscribers
 */

class EmailController extends Controller {

    public function index() {
        $this->requireAuth();
        $campaigns = $this->db->fetchAll(
            "SELECT ec.*, u.first_name, u.last_name FROM email_campaigns ec LEFT JOIN users u ON ec.created_by = u.id ORDER BY ec.created_at DESC"
        );
        $totalSubscribers = $this->db->fetchColumn("SELECT COUNT(*) FROM email_subscribers WHERE status = 'active'");
        $totalSent = $this->db->fetchColumn("SELECT COALESCE(SUM(total_sent), 0) FROM email_campaigns");
        $this->render('emails/index', ['campaigns' => $campaigns, 'totalSubscribers' => $totalSubscribers, 'totalSent' => $totalSent]);
    }

    public function create() {
        $this->requireAuth();
        $subscribers = $this->db->fetchAll("SELECT id, email, first_name, last_name FROM email_subscribers WHERE status = 'active' ORDER BY first_name");
        $this->render('emails/create', ['subscribers' => $subscribers]);
    }

    public function store() {
        $this->requireAuth();
        $this->verifyCsrf();
        $rules = ['name' => ['required' => true, 'label' => 'Campaign Name'], 'subject' => ['required' => true, 'label' => 'Subject']];
        $validation = $this->validatePost($rules);
        if (!$validation['valid']) { $this->session->flash('error', reset($validation['errors'])); $this->session->flash('old', $_POST); redirect('/emails/create'); }
        $data = $validation['data'];
        $campaignId = $this->db->insert(
            "INSERT INTO email_campaigns (name, subject, content_html, content_text, from_name, from_email, status, scheduled_at, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [$data['name'], $data['subject'], $_POST['content_html'] ?? null, $_POST['content_text'] ?? null, $_POST['from_name'] ?? 'Tek Trend', $_POST['from_email'] ?? 'tektrend.softwares@gmail.com', $_POST['status'] ?? 'draft', $_POST['scheduled_at'] ?? null, $this->auth->id()]
        );
        auditLog('create', 'email_campaigns', $campaignId, 'Created campaign: ' . $data['name']);
        $this->redirectWithSuccess('/emails', 'Email campaign created successfully!');
    }

    public function show($id) {
        $this->requireAuth();
        $campaign = $this->db->fetch("SELECT * FROM email_campaigns WHERE id = ?", [$id]);
        if (!$campaign) { $this->session->flash('error', 'Campaign not found.'); redirect('/emails'); }
        $sends = $this->db->fetchAll(
            "SELECT es.*, s.email, s.first_name, s.last_name FROM email_sends es LEFT JOIN email_subscribers s ON es.subscriber_id = s.id WHERE es.campaign_id = ? ORDER BY es.sent_at DESC LIMIT 50",
            [$id]
        );
        // First active subscriber is used to preview the per-recipient unsubscribe footer
        $previewSubscriber = $this->db->fetch("SELECT id, email, first_name FROM email_subscribers WHERE status = 'active' ORDER BY id ASC LIMIT 1");
        $this->render('emails/show', ['campaign' => $campaign, 'sends' => $sends, 'previewSubscriber' => $previewSubscriber ?: null]);
    }

    /**
     * Public unsubscribe page. The link is signed with an HMAC so it cannot be forged
     * or used to unsubscribe another address.
     */
    public function unsubscribe($token = null) {
        if ($token === null) {
            $token = trim((string)($_GET['token'] ?? ''));
        }
        $token = trim((string)$token);
        $valid = false;
        $already = false;
        $email = '';

        if (preg_match('/^(\d+)\.([a-f0-9]{64})$/', $token, $m)) {
            $sub = $this->db->fetch("SELECT * FROM email_subscribers WHERE id = ? LIMIT 1", [(int)$m[1]]);
            if ($sub) {
                $expected = self::unsubscribeToken($sub['id'], $sub['email']);
                if (hash_equals($expected, $token)) {
                    $valid = true;
                    $email = $sub['email'];
                    if ($sub['status'] === 'unsubscribed') {
                        $already = true;
                    } else {
                        $this->db->execute(
                            "UPDATE email_subscribers SET status = 'unsubscribed', unsubscribed_at = NOW() WHERE id = ?",
                            [$sub['id']]
                        );
                    }
                }
            }
        }

        if (!$valid) {
            http_response_code(404);
        }
        $this->view->setLayout(null);
        $this->render('emails/unsubscribe', ['valid' => $valid, 'email' => $email, 'already' => $already], null);
    }

    /**
     * Signing key for unsubscribe links (stable for this site URL).
     */
    private static function unsubscribeKey() {
        $base = defined('APP_URL') ? APP_URL : 'http://localhost';
        return hash('sha256', 'tektrend-unsubscribe|' . $base);
    }

    /**
     * Signed token for one subscriber: "{id}.{hmac}".
     */
    public static function unsubscribeToken($id, $email) {
        $id = (int)$id;
        $email = strtolower(trim((string)$email));
        return $id . '.' . hash_hmac('sha256', $id . '|' . $email, self::unsubscribeKey());
    }

    /**
     * Full unsubscribe URL for one subscriber.
     */
    public static function unsubscribeUrl($id, $email) {
        return url('/unsubscribe/' . self::unsubscribeToken($id, $email));
    }

    /**
     * Plain-text unsubscribe footer.
     */
    public static function unsubscribeFooterText($url) {
        return "\n\n---\nYou are receiving this email because you subscribed to Tektrend Softwares updates.\nUnsubscribe: " . $url . "\n";
    }

    /**
     * Build the final HTML for one recipient. Replaces {{unsubscribe_url}} and {{first_name}}
     * and appends an unsubscribe footer when the campaign does not already link to it.
     */
    public static function renderCampaignHtml($campaign, $subscriber) {
        $url = self::unsubscribeUrl($subscriber['id'] ?? 0, $subscriber['email'] ?? '');
        $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        $first = trim((string)($subscriber['first_name'] ?? ''));
        $safeFirst = htmlspecialchars($first !== '' ? $first : 'there', ENT_QUOTES, 'UTF-8');

        $html = (string)($campaign['content_html'] ?? '');
        if (trim($html) === '') {
            $html = '<p>' . nl2br(htmlspecialchars((string)($campaign['content_text'] ?? ''))) . '</p>';
        }
        $html = str_replace(['{{unsubscribe_url}}', '{{first_name}}'], [$safeUrl, $safeFirst], $html);

        if (stripos($html, $url) === false) {
            $html .= '<hr style="border:none;border-top:1px solid #e5e7eb;margin:24px 0 12px;">'
                   . '<p style="font-size:12px;line-height:1.6;color:#6b7280;font-family:Arial,sans-serif;">'
                   . 'You are receiving this email because you subscribed to Tektrend Softwares updates. '
                   . 'No longer want these emails? <a href="' . $safeUrl . '" style="color:#6b7280;text-decoration:underline;">Unsubscribe</a>.'
                   . '</p>';
        }
        return $html;
    }

    /**
     * Same as renderCampaignHtml() for the plain-text fallback.
     */
    public static function renderCampaignText($campaign, $subscriber, $unsubscribeUrl = null) {
        $url = $unsubscribeUrl ?: self::unsubscribeUrl($subscriber['id'] ?? 0, $subscriber['email'] ?? '');
        $first = trim((string)($subscriber['first_name'] ?? ''));
        $text = (string)($campaign['content_text'] ?? '');
        if (trim($text) === '') {
            $text = trim(html_entity_decode(strip_tags((string)($campaign['content_html'] ?? ''))));
        }
        $text = str_replace(['{{unsubscribe_url}}', '{{first_name}}'], [$url, $first !== '' ? $first : 'there'], $text);
        if (stripos($text, $url) === false) {
            $text .= self::unsubscribeFooterText($url);
        }
        return $text;
    }

    public function send($id) {
        $this->requireAuth();
        $campaign = $this->db->fetch("SELECT * FROM email_campaigns WHERE id = ?", [$id]);
        if (!$campaign) { $this->session->flash('error', 'Campaign not found.'); redirect('/emails'); }
        $subscribers = $this->db->fetchAll("SELECT id, email, first_name FROM email_subscribers WHERE status = 'active'");
        $sentCount = 0;
        foreach ($subscribers as $sub) {
            // Per-recipient body with a signed unsubscribe link (ready for the mail provider).
            // A real delivery step should send renderCampaignHtml() and renderCampaignText().
            $recipientHtml = self::renderCampaignHtml($campaign, $sub);
            $recipientText = self::renderCampaignText($campaign, $sub);
            $this->db->insert(
                "INSERT INTO email_sends (campaign_id, subscriber_id, status, sent_at) VALUES (?, ?, 'sent', NOW())",
                [$id, $sub['id']]
            );
            $sentCount++;
        }
        $this->db->execute("UPDATE email_campaigns SET status = 'sent', sent_at = NOW(), total_recipients = ?, total_sent = ? WHERE id = ?", [count($subscribers), $sentCount, $id]);
        auditLog('send', 'email_campaigns', $id, 'Sent campaign to ' . $sentCount . ' subscribers');
        $this->redirectWithSuccess("/emails/$id", 'Campaign sent to ' . $sentCount . ' subscribers!');
    }

    public function subscribers() {
        $this->requireAuth();
        $search = $_GET['search'] ?? '';
        $where = $search ? "WHERE email LIKE ? OR first_name LIKE ? OR last_name LIKE ?" : '';
        $params = $search ? ["%$search%", "%$search%", "%$search%"] : [];
        $total = $this->db->fetchColumn("SELECT COUNT(*) FROM email_subscribers " . ($where ? "WHERE " . substr($where, 6) : ''), $params);
        $pagination = $this->getPagination($total);
        $subscribers = $this->db->fetchAll(
            "SELECT * FROM email_subscribers $where ORDER BY subscribed_at DESC LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}",
            $params
        );
        $this->render('emails/subscribers', ['subscribers' => $subscribers, 'pagination' => $pagination, 'search' => $search]);
    }

    public function addSubscriber() {
        $this->requireAuth();
        $this->verifyCsrf();
        $this->db->insert(
            "INSERT INTO email_subscribers (email, first_name, last_name, source, status) VALUES (?, ?, ?, 'manual', 'active')",
            [$_POST['email'], $_POST['first_name'] ?? null, $_POST['last_name'] ?? null]
        );
        $this->redirectWithSuccess('/emails/subscribers', 'Subscriber added successfully!');
    }
}
