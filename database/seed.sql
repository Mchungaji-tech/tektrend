-- ============================================================
-- Tek Trend Virtual Company Management System
-- Seed Data
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- DEPARTMENTS
-- ============================================================
TRUNCATE TABLE departments;
INSERT INTO departments (id, name, slug, description, color, status) VALUES
(1, 'Executive Board', 'executive', 'Executive leadership, strategic direction and consulting oversight', '#4f46e5', 'active'),
(2, 'Solutions & Engineering', 'engineering', 'Enterprise software development, cloud systems and AI solutions', '#2563eb', 'active'),
(3, 'Sales & Client Growth', 'sales', 'Global sales, client partnerships and deal pipeline', '#059669', 'active'),
(4, 'Design & UI/UX Studio', 'design', 'Award-winning digital experience design and branding', '#d97706', 'active'),
(5, 'Finance & Contracts', 'finance', 'Financial planning, accounting, invoicing and client agreements', '#7c3aed', 'active'),
(6, 'Customer Success & Support', 'support', 'Client consulting delivery, technical support and onboarding', '#0891b2', 'active');

-- ============================================================
-- USERS & TEAM
-- ============================================================
TRUNCATE TABLE users;
INSERT INTO users (id, department_id, employee_id, first_name, last_name, email, phone, password, role, position, status, is_online, work_status, created_at) VALUES
(1, 1, 'EMP-001', 'David', 'Kimani', 'ceo@tektrend.com', '+254707246273', '$2y$12$npYX0ZIuU5UKVj5amKd/u.MToAK/U7KZBkBSMXEyBBZ7Msx1VAfDW', 'admin', 'Chief Executive Officer & Principal Consultant', 'active', 1, 'working', NOW()),
(2, 1, 'EMP-002', 'TekTrend', 'Administrator', 'tektrend.softwares@gmail.com', '+254707246273', '$2y$12$npYX0ZIuU5UKVj5amKd/u.MToAK/U7KZBkBSMXEyBBZ7Msx1VAfDW', 'admin', 'Head of System Administration & Operations', 'active', 1, 'working', NOW()),
(3, 3, 'EMP-003', 'Sarah', 'Johnson', 'sales@tektrend.com', '+254707246274', '$2y$12$npYX0ZIuU5UKVj5amKd/u.MToAK/U7KZBkBSMXEyBBZ7Msx1VAfDW', 'sales', 'VP of Global Sales & Client Relations', 'active', 1, 'working', NOW()),
(4, 2, 'EMP-004', 'Alex', 'Morgan', 'engineering@tektrend.com', '+254707246275', '$2y$12$npYX0ZIuU5UKVj5amKd/u.MToAK/U7KZBkBSMXEyBBZ7Msx1VAfDW', 'manager', 'Chief Technology & Solutions Architect', 'active', 1, 'working', NOW()),
(5, 5, 'EMP-005', 'Emily', 'Davis', 'finance@tektrend.com', '+254707246276', '$2y$12$npYX0ZIuU5UKVj5amKd/u.MToAK/U7KZBkBSMXEyBBZ7Msx1VAfDW', 'accountant', 'Director of Financial Operations & Contracts', 'active', 0, 'offline', NOW()),
(6, 4, 'EMP-006', 'Liam', 'Vance', 'design@tektrend.com', '+254707246277', '$2y$12$npYX0ZIuU5UKVj5amKd/u.MToAK/U7KZBkBSMXEyBBZ7Msx1VAfDW', 'employee', 'Principal UI/UX & Awwwards Design Lead', 'active', 0, 'offline', NOW());

-- Update department heads
UPDATE departments SET head_id = 1 WHERE id = 1;
UPDATE departments SET head_id = 4 WHERE id = 2;
UPDATE departments SET head_id = 3 WHERE id = 3;
UPDATE departments SET head_id = 6 WHERE id = 4;
UPDATE departments SET head_id = 5 WHERE id = 5;

-- ============================================================
-- LEAD SOURCES
-- ============================================================
TRUNCATE TABLE lead_sources;
INSERT INTO lead_sources (name, type, description, status) VALUES
('Direct Website & Video Booking', 'online', 'Direct consultation booking via website', 'active'),
('WhatsApp Direct Inquiries', 'online', 'Instant WhatsApp consultation messages', 'active'),
('Awwwards Design Marketplace', 'online', 'Bids & inquiries from design showcase', 'active'),
('Google Search & Organic SEO', 'online', 'Organic search engine traffic', 'active'),
('Executive Referral', 'referral', 'Referrals from enterprise clients', 'active'),
('Tech Conferences & Keynotes', 'offline', 'Speaking engagements & summits', 'active');

-- ============================================================
-- LEADS & PIPELINE DEALS
-- ============================================================
TRUNCATE TABLE leads;
INSERT INTO leads (id, source_id, assigned_to, first_name, last_name, email, phone, company, position, value, status, priority, notes, next_followup, created_at) VALUES
(1, 1, 3, 'James', 'Rotich', 'j.rotich@safariholding.com', '+254711223344', 'Safari Holdings Ltd', 'Managing Director', 18500.00, 'proposal', 'urgent', 'Needs enterprise ERP + Google Workspace workflow automation', DATE_ADD(NOW(), INTERVAL 1 DAY), NOW()),
(2, 2, 3, 'Grace', 'Mwangi', 'grace@peakfintech.co.ke', '+254722334455', 'Peak Fintech Kenya', 'Head of Product', 12000.00, 'qualified', 'high', 'Video consultation completed. Preparing custom API architecture scope.', DATE_ADD(NOW(), INTERVAL 2 DAY), NOW()),
(3, 3, 3, 'Arthur', 'Pendleton', 'arthur@vanguard-us.com', '+14155552671', 'Vanguard Global Real Estate', 'CEO', 25000.00, 'negotiation', 'urgent', 'Bidding on Apex Luxury Portal + Custom CRM backend integration.', DATE_ADD(NOW(), INTERVAL 1 DAY), NOW()),
(4, 1, 3, 'Fatima', 'Al-Mansoor', 'fatima@dubaiventures.ae', '+971501234567', 'Al-Mansoor Ventures', 'VP Innovation', 34000.00, 'contacted', 'high', 'Booked video consultation on AI Chatbot + Customer Portal.', DATE_ADD(NOW(), INTERVAL 3 DAY), NOW()),
(5, 5, 3, 'Marcus', 'Chen', 'm.chen@novatech.sg', '+6591234567', 'NovaTech Singapore', 'COO', 45000.00, 'closed_won', 'high', 'Signed enterprise contract for 12-month tech consulting partnership.', NULL, NOW()),
(6, 4, 3, 'Elena', 'Rostova', 'elena@nordicconsulting.se', '+46812345678', 'Nordic Horizon Media', 'Creative Director', 8500.00, 'new', 'medium', 'Inquired about Awwwards-style interactive agency template.', DATE_ADD(NOW(), INTERVAL 2 DAY), NOW());

-- ============================================================
-- CUSTOMERS
-- ============================================================
TRUNCATE TABLE customers;
INSERT INTO customers (id, first_name, last_name, email, phone, company, address, city, state, zip_code, country, tax_id, notes, status, created_at) VALUES
(1, 'Marcus', 'Chen', 'm.chen@novatech.sg', '+6591234567', 'NovaTech Singapore', '79 Anson Road #14-01', 'Singapore', 'Singapore', '079906', 'Singapore', 'SG-20239481A', 'Enterprise client on retainer.', 'active', NOW()),
(2, 'Arthur', 'Pendleton', 'arthur@vanguard-us.com', '+14155552671', 'Vanguard Global Real Estate', '555 California Street, Suite 3200', 'San Francisco', 'CA', '94104', 'United States', 'US-94812390', 'High-value digital estate platform.', 'active', NOW()),
(3, 'Grace', 'Mwangi', 'grace@peakfintech.co.ke', '+254722334455', 'Peak Fintech Kenya', 'Delta Corner Annex, Westlands', 'Nairobi', 'Nairobi', '00100', 'Kenya', 'P051239481Z', 'Fintech integration & dashboard client.', 'active', NOW());

-- ============================================================
-- CONSULTATIONS & VIDEO MEETING SESSIONS
-- ============================================================
TRUNCATE TABLE consultations;
INSERT INTO consultations (id, name, email, phone, company, service_type, preferred_date, preferred_time, duration_minutes, meeting_link, meeting_id, status, notes, created_at) VALUES
(1, 'Fatima Al-Mansoor', 'fatima@dubaiventures.ae', '+971501234567', 'Al-Mansoor Ventures', 'AI & Enterprise Automation', CURDATE(), '03:00 PM', 45, 'https://meet.google.com/fat-almn-sor', '948-201-3375', 'confirmed', 'Exploring automated AI customer service & lead intake workflow.', NOW()),
(2, 'Dr. Samuel Kariuki', 'samuel@medicareplus.org', '+254733445566', 'MediCare Plus Africa', 'Full Stack PHP Architecture', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00 AM', 60, 'https://meet.google.com/sam-kar-iuk', '311-774-9028', 'confirmed', 'Consultation on scaling clinic management system across 8 branches.', NOW()),
(3, 'Sophie Dubois', 'sophie@luxeparis.fr', '+33140506070', 'Luxe Paris Digital', 'UI/UX & Awwwards Web Design', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '02:30 PM', 45, NULL, '605-118-2743', 'pending', 'Interested in custom bidding for brand launch web platform.', NOW());

-- ============================================================
-- E-COMMERCE DESIGN MARKETPLACE & AWWWARDS BIDDING ITEMS
-- ============================================================
TRUNCATE TABLE design_items;
INSERT INTO design_items (id, title, slug, category, award_badge, description, short_description, image, demo_url, sale_type, starting_bid, current_bid, buy_now_price, bid_end_date, total_bids, views_count, status, created_by, created_at) VALUES
(1, 'Apex Luxury Real Estate Portal', 'apex-luxury-real-estate', 'Real Estate & Architecture', 'Site of the Day', 'Ultra-modern real estate platform with 3D virtual tour support, interactive map filters, agent matrix, and high-conversion lead generation architecture.', 'Luxury property showcase with 3D tours & real-time valuation.', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80', 'https://tektrend.com/demos/apex-real-estate', 'both', 1200.00, 2400.00, 4500.00, DATE_ADD(NOW(), INTERVAL 5 DAY), 8, 1420, 'active', 6, NOW()),
(2, 'Horizon Cloud SaaS & Analytics', 'horizon-saas-analytics', 'Fintech & SaaS', 'Developer Award', 'Dark/Light adaptive dashboard system built for high-scale metrics, subscription billing, API rate monitoring, and automated report generators.', 'Fintech analytics engine with live metric streams.', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80', 'https://tektrend.com/demos/horizon-saas', 'both', 950.00, 1850.00, 3800.00, DATE_ADD(NOW(), INTERVAL 3 DAY), 6, 980, 'active', 6, NOW()),
(3, 'Aura Creative Studio & Agency Showcase', 'aura-creative-studio', 'Creative & Agency', 'Site of the Month', 'Award-winning smooth kinetic typography, magnetic hover effects, interactive 3D WebGL hero showcases, and instant project booking.', 'High-end agency portfolio with WebGL interactions.', 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=1200&q=80', 'https://tektrend.com/demos/aura-studio', 'both', 800.00, 1600.00, 3200.00, DATE_ADD(NOW(), INTERVAL 7 DAY), 5, 1150, 'active', 6, NOW()),
(4, 'Vanguard Freight & Fleet Enterprise ERP', 'vanguard-freight-erp', 'Logistics & Supply Chain', 'Honorable Mention', 'Comprehensive enterprise logistics suite featuring real-time driver tracking, cargo manifest generators, automated route fuel billing, and client tracking.', 'Supply chain ERP with live dispatch & GPS routing.', 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80', 'https://tektrend.com/demos/vanguard-erp', 'both', 1500.00, 3100.00, 5800.00, DATE_ADD(NOW(), INTERVAL 4 DAY), 9, 870, 'active', 6, NOW());

-- ============================================================
-- DESIGN BIDS
-- ============================================================
TRUNCATE TABLE design_bids;
INSERT INTO design_bids (id, design_item_id, bidder_name, bidder_email, bidder_phone, bid_amount, message, status, created_at) VALUES
(1, 1, 'Arthur Pendleton', 'arthur@vanguard-us.com', '+14155552671', 2400.00, 'We want this for our high-end Beverly Hills listing portal.', 'pending', NOW()),
(2, 1, 'Julian Rossi', 'julian@milanorealestate.it', '+39021234567', 2100.00, 'Placing bid for European rollout.', 'outbid', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 2, 'Peak Fintech Group', 'invest@peakfintech.co.ke', '+254722334455', 1850.00, 'Integrating with our micro-lending API system.', 'pending', NOW()),
(4, 3, 'Sophie Dubois', 'sophie@luxeparis.fr', '+33140506070', 1600.00, 'Perfect branding foundation for our Paris fashion studio.', 'pending', NOW());

-- ============================================================
-- CONTRACTS
-- ============================================================
TRUNCATE TABLE contracts;
INSERT INTO contracts (id, contract_number, title, customer_id, lead_id, value, start_date, end_date, terms, status, signed_at, signed_by_name, created_by, created_at) VALUES
(1, 'CNT-2026-001', 'Enterprise Technology & AI Architecture Advisory', 1, 5, 45000.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 YEAR), 'Tek Trend Innovations shall provide dedicated technology advisory, full-stack PHP architecture oversight, automated CI/CD pipelines, and cloud optimization for NovaTech Singapore.', 'signed', NOW(), 'Marcus Chen', 1, NOW()),
(2, 'CNT-2026-002', 'Digital Real Estate Bidding Platform Delivery', 2, 3, 25000.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 MONTH), 'Development, customization, deployment, and 6-month support of the Apex Luxury Estate portal including CRM lead integration.', 'active', NOW(), 'Arthur Pendleton', 1, NOW()),
(3, 'CNT-2026-003', 'Fintech Payment Gateway & Workflow Automation', 3, 2, 12000.00, DATE_ADD(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 3 MONTH), 'Custom integration of M-Pesa, card processing, automated receipt generation, and Google Sheets reconciliation system.', 'draft', NULL, NULL, 1, NOW());

-- ============================================================
-- INVOICES & ITEMS
-- ============================================================
TRUNCATE TABLE invoices;
INSERT INTO invoices (id, customer_id, invoice_number, issue_date, due_date, subtotal, tax_amount, discount_amount, total, tax_rate_id, status, notes, created_by, created_at) VALUES
(1, 1, 'INV-2026-001', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 15000.00, 2400.00, 0.00, 17400.00, 1, 'paid', 'First retainer tranche for Enterprise Tech Architecture.', 1, NOW()),
(2, 2, 'INV-2026-002', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 12500.00, 2000.00, 500.00, 14000.00, 1, 'sent', '50% initial milestone for Apex Platform delivery.', 1, NOW()),
(3, 3, 'INV-2026-003', DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 6000.00, 960.00, 0.00, 6960.00, 1, 'sent', 'Milestone 1 for Fintech automation workflows.', 1, NOW());

TRUNCATE TABLE invoice_items;
INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, tax_rate, line_total, sort_order) VALUES
(1, 'Enterprise Advisory Retainer (Q1 2026)', 1.00, 15000.00, 16.00, 15000.00, 1),
(2, 'Apex Luxury Estate Template & Backend Core', 1.00, 10000.00, 16.00, 10000.00, 1),
(2, 'Custom Google Sheets & CRM Webhook Integration', 1.00, 2500.00, 16.00, 2500.00, 2),
(3, 'Fintech Payment Gateway & M-Pesa Integration', 1.00, 6000.00, 16.00, 6000.00, 1);

-- ============================================================
-- FINANCES & TRANSACTIONS
-- ============================================================
TRUNCATE TABLE tax_rates;
INSERT INTO tax_rates (id, name, rate, type, country, state, status) VALUES
(1, 'VAT Standard (Kenya)', 16.00, 'percentage', 'Kenya', NULL, 'active'),
(2, 'Corporate Services Tax (US)', 8.25, 'percentage', 'USA', 'California', 'active'),
(3, 'GST Digital Services', 8.00, 'percentage', 'Singapore', NULL, 'active'),
(4, 'Withholding Tax (Consulting)', 5.00, 'percentage', 'Kenya', NULL, 'active');

TRUNCATE TABLE finance_transactions;
INSERT INTO finance_transactions (type, category, department_id, customer_id, invoice_id, title, description, amount, tax_amount, tax_rate_id, payment_method, reference, transaction_date, created_by) VALUES
('income', 'Consulting Retainer', 1, 1, 1, 'Client Retainer Payment - NovaTech SG', 'Q1 Advisory tranche settled via wire transfer.', 17400.00, 2400.00, 1, 'bank', 'WIRE-SG-98214', CURDATE(), 1),
('income', 'Design Marketplace Sale', 4, 2, NULL, 'Design Template Deposit - Vanguard US', 'Downpayment on Apex Luxury Portal.', 5000.00, 800.00, 1, 'bank', 'WIRE-US-11204', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 1),
('expense', 'Cloud Infrastructure & AWS', 2, NULL, NULL, 'AWS Cloud & Dedicated Server Cluster', 'Monthly server hosting, AI endpoints and GPU instances.', 850.00, 0.00, NULL, 'card', 'CARD-AWS-902', CURDATE(), 1),
('expense', 'Video Conferencing & Meeting API', 1, NULL, NULL, 'Enterprise Teleconferencing & Video API', 'Annual video consultation licenses.', 240.00, 0.00, NULL, 'card', 'VIDEO-ANN-2026', DATE_SUB(CURDATE(), INTERVAL 10 DAY), 1),
('expense', 'Design & Typography Licenses', 4, NULL, NULL, 'Awwwards / Foundry Font Licenses', 'Commercial font and 3D asset library pack.', 420.00, 0.00, NULL, 'card', 'FONT-FOUNDRY-33', DATE_SUB(CURDATE(), INTERVAL 15 DAY), 1);

-- ============================================================
-- BUDGETS
-- ============================================================
TRUNCATE TABLE budgets;
INSERT INTO budgets (department_id, name, category, planned_amount, spent_amount, period, start_date, end_date, status, created_by) VALUES
(2, 'Cloud AI & Server Infrastructure', 'Technology', 12000.00, 2850.00, 'quarterly', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'active', 1),
(3, 'Global Growth & Client Acquisition', 'Marketing & Sales', 15000.00, 4200.00, 'quarterly', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'active', 1),
(4, 'Awwwards Submissions & Studio Assets', 'Design & UI/UX', 8000.00, 1650.00, 'quarterly', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'active', 1);

-- ============================================================
-- TASKS
-- ============================================================
TRUNCATE TABLE tasks;
INSERT INTO tasks (id, title, description, department_id, created_by, priority, status, due_date, start_date, estimated_hours, spent_hours, progress) VALUES
(1, 'Deploy Apex Real Estate Live Bidding Demo', 'Finalize interactive 3D floor plan viewer and connect bid modal webhook.', 4, 1, 'high', 'in_progress', DATE_ADD(CURDATE(), INTERVAL 2 DAY), CURDATE(), 12.00, 8.00, 75),
(2, 'Host Video Consultation with Fatima (Dubai Ventures)', 'Prepare custom deck on AI Chatbot customer intake architecture.', 1, 1, 'urgent', 'in_progress', CURDATE(), CURDATE(), 2.00, 1.00, 50),
(3, 'Draft Scope Agreement for Safari Holdings ERP', 'Breakdown milestones for Google Sheets + PHP custom logistics ERP.', 3, 1, 'medium', 'todo', DATE_ADD(CURDATE(), INTERVAL 3 DAY), CURDATE(), 6.00, 0.00, 0);

TRUNCATE TABLE task_assignments;
INSERT INTO task_assignments (task_id, user_id, assigned_by) VALUES
(1, 6, 1),
(2, 1, 1),
(2, 3, 1),
(3, 3, 1);

-- ============================================================
-- CHAT ROOMS & MESSAGES
-- ============================================================
TRUNCATE TABLE chat_rooms;
INSERT INTO chat_rooms (id, name, type, created_by) VALUES
(1, 'General & Strategic Overview', 'broadcast', 1),
(2, 'Consulting & Client Delivery', 'department', 1),
(3, 'Sales Pipeline & Design Bids', 'department', 3);

TRUNCATE TABLE chat_room_members;
INSERT INTO chat_room_members (room_id, user_id, role) VALUES
(1, 1, 'admin'), (1, 2, 'member'), (1, 3, 'member'), (1, 4, 'member'), (1, 5, 'member'), (1, 6, 'member'),
(2, 1, 'admin'), (2, 4, 'member'), (2, 6, 'member'),
(3, 1, 'admin'), (3, 3, 'admin'), (3, 6, 'member');

TRUNCATE TABLE chat_messages;
INSERT INTO chat_messages (room_id, user_id, message, type, created_at) VALUES
(1, 1, 'Welcome to Tek Trend Virtual Office. All client consultations, design marketplace bids, and contracts are active.', 'text', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(3, 3, 'Arthur from Vanguard US just placed a $2,400 bid on the Apex Luxury Estate portal. Following up on a video call.', 'text', DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(2, 4, 'Cloud AI demo endpoints are live and integrated on the consultancy frontend.', 'text', DATE_SUB(NOW(), INTERVAL 30 MINUTE));

-- ============================================================
-- SETTINGS
-- ============================================================
TRUNCATE TABLE settings;
INSERT INTO settings (`key`, `value`, `type`, `group`, `description`) VALUES
('company_name', 'Tek Trend Innovations', 'string', 'general', 'Company full brand name'),
('company_tagline', 'World-Class Software Architecture, AI & Design Consultancy', 'string', 'general', 'Company slogan'),
('company_email', 'tektrend.softwares@gmail.com', 'string', 'general', 'Primary company email'),
('company_phone', '0707246273', 'string', 'general', 'Direct call phone number'),
('company_whatsapp', '254707246273', 'string', 'general', 'Official WhatsApp number (international without +)'),
('company_address', 'Tek Cyber, Roadblock, Eldoret', 'string', 'general', 'Physical office address'),
('currency_symbol', '$', 'string', 'finance', 'Default display currency symbol'),
('currency_code', 'USD', 'string', 'finance', 'Default ISO currency code'),
('timezone', 'Africa/Nairobi', 'string', 'general', 'System timezone'),
('google_api_key', '', 'password', 'ai', 'Google Gemini Generative AI API Key for Live AI Assistant');

-- ============================================================
-- CMS CONTENT
-- ============================================================
TRUNCATE TABLE content;
INSERT INTO content (`key`, `title`, `content`, `type`, `page`, `section`, `is_active`, `created_at`) VALUES
('hero_eyebrow', 'Hero Eyebrow Tag', '[ SOFTWARE ARCHITECTURE & DIGITAL INNOVATION ]', 'text', 'home', 'hero', 1, NOW()),
('hero_tag_live', 'Hero Live Status Tag', 'ACCEPTING Q4 / 2026 COMMISSIONS', 'text', 'home', 'hero', 1, NOW()),
('hero_brand_letters', 'Hero Brand Mark Letters', 'TEKTREND', 'text', 'home', 'hero', 1, NOW()),
('hero_headline', 'Hero Main Headline Paragraph', 'We are Tektrend Softwares. We architect world-class web systems, cloud dashboards, and turnkey production platforms based in Eldoret, Kenya.', 'text', 'home', 'hero', 1, NOW()),
('hero_featured_btn_text', 'Hero Featured Project Button Text', '01 / Featured Project', 'text', 'home', 'hero', 1, NOW()),
('hero_explore_btn_text', 'Hero Explore Works Button Text', 'Explore Works', 'text', 'home', 'hero', 1, NOW()),
('hero_image', 'Hero Showcase Photo', 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=1200&q=85', 'image', 'home', 'hero', 1, NOW()),
('hero_discipline_1', 'Hero Discipline #1', 'PHP 8 MVC Architecture', 'text', 'home', 'hero', 1, NOW()),
('hero_discipline_2', 'Hero Discipline #2', 'Google Workspace ERP', 'text', 'home', 'hero', 1, NOW()),
('hero_discipline_3', 'Hero Discipline #3', 'Real-time Dashboards', 'text', 'home', 'hero', 1, NOW()),
('hero_discipline_4', 'Hero Discipline #4', 'Turnkey Codebases', 'text', 'home', 'hero', 1, NOW()),
('services_badge', 'Services Section Badge', '[ SYSTEM CAPABILITIES & EXPERTISE ]', 'text', 'home', 'services', 1, NOW()),
('services_title', 'Services Section Title', 'What We Architect', 'text', 'home', 'services', 1, NOW()),
('services_subtitle', 'Services Section Subtitle', 'We blend uncompromising engineering standards with French creative agency aesthetics to build systems that scale effortlessly.', 'text', 'home', 'services', 1, NOW()),
('service_1_num', 'Service 1 Number', '00', 'text', 'home', 'services', 1, NOW()),
('service_1_title', 'Service 1 Title', 'Enterprise Software Architecture', 'text', 'home', 'services', 1, NOW()),
('service_1_desc', 'Service 1 Description', 'Custom PHP 8.x MVC backends, relational schema design, role hierarchies, audit logging, and resilient micro-framework foundations.', 'text', 'home', 'services', 1, NOW()),
('service_1_image', 'Service 1 Preview Photo', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80', 'image', 'home', 'services', 1, NOW()),
('service_2_num', 'Service 2 Number', '01', 'text', 'home', 'services', 1, NOW()),
('service_2_title', 'Service 2 Title', 'Google Workspace & Cloud Automation', 'text', 'home', 'services', 1, NOW()),
('service_2_desc', 'Service 2 Description', 'Google Apps Script enterprise ERPs, automated Sheets-to-Docs reporting, Gmail outreach pipelines, and zero-maintenance cloud workflows.', 'text', 'home', 'services', 1, NOW()),
('service_2_image', 'Service 2 Preview Photo', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80', 'image', 'home', 'services', 1, NOW()),
('service_3_num', 'Service 3 Number', '02', 'text', 'home', 'services', 1, NOW()),
('service_3_title', 'Service 3 Title', 'Real-time Dashboards & School Systems', 'text', 'home', 'services', 1, NOW()),
('service_3_desc', 'Service 3 Description', 'Interactive metric suites with Chart.js, attendance tracking, automated grading pipelines, financial ledgers, and teleconferencing.', 'text', 'home', 'services', 1, NOW()),
('service_3_image', 'Service 3 Preview Photo', 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=600&q=80', 'image', 'home', 'services', 1, NOW()),
('service_4_num', 'Service 4 Number', '03', 'text', 'home', 'services', 1, NOW()),
('service_4_title', 'Service 4 Title', 'Turnkey Web Templates & Source Code', 'text', 'home', 'services', 1, NOW()),
('service_4_desc', 'Service 4 Description', 'Award-caliber HTML5/CSS3 prototypes, accessible typography, fluid scroll physics, and instant deployment packs for founders and businesses.', 'text', 'home', 'services', 1, NOW()),
('service_4_image', 'Service 4 Preview Photo', 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80', 'image', 'home', 'services', 1, NOW()),
('metric_1_val', 'Metric 1 Value', '99.9%', 'text', 'home', 'metrics', 1, NOW()),
('metric_1_lbl', 'Metric 1 Label', 'System Uptime Architecture', 'text', 'home', 'metrics', 1, NOW()),
('metric_2_val', 'Metric 2 Value', '< 85ms', 'text', 'home', 'metrics', 1, NOW()),
('metric_2_lbl', 'Metric 2 Label', 'Server Response Latency', 'text', 'home', 'metrics', 1, NOW()),
('metric_3_val', 'Metric 3 Value', '15+', 'text', 'home', 'metrics', 1, NOW()),
('metric_3_lbl', 'Metric 3 Label', 'Enterprise Deployments', 'text', 'home', 'metrics', 1, NOW()),
('metric_4_val', 'Metric 4 Value', '100%', 'text', 'home', 'metrics', 1, NOW()),
('metric_4_lbl', 'Metric 4 Label', 'Turnkey Delivery Guarantee', 'text', 'home', 'metrics', 1, NOW()),
('consult_badge', 'Consultation Eyebrow Badge', '[ FREE 45-MINUTE ARCHITECTURAL SCOPING ]', 'text', 'home', 'consultation', 1, NOW()),
('consult_title', 'Consultation Headline', 'Book 1-on-1 Video Consultation', 'text', 'home', 'consultation', 1, NOW()),
('consult_desc', 'Consultation Pitch Description', 'Discuss your enterprise software scope, cloud automation needs, or turnkey prototype deployment directly with our Principal Solutions Architect.', 'text', 'home', 'consultation', 1, NOW()),
('consult_btn_text', 'Consultation Button Text', 'Schedule a Free Consultation', 'text', 'home', 'consultation', 1, NOW()),
('consult_modal_title', 'Consultation Modal Title', 'Book Scoping Consultation', 'text', 'home', 'consultation', 1, NOW()),
('consult_modal_subtitle', 'Consultation Modal Subtitle', 'Select your preferred slot to receive an instant embedded video meeting room & calendar invite.', 'text', 'home', 'consultation', 1, NOW()),
('invest_badge', 'Investor Eyebrow Badge', 'Investor Relations & Growth Capital', 'text', 'home', 'investor', 1, NOW()),
('invest_title', 'Investor Modal Title', 'Invest in Tektrend Softwares', 'text', 'home', 'investor', 1, NOW()),
('invest_subtitle', 'Investor Modal Subtitle', 'We are Tektrend Softwares based in Eldoret, Kenya. Partner with East Africa\'s elite software architecture and turnkey digital systems powerhouse.', 'text', 'home', 'investor', 1, NOW()),
('invest_stat_1_val', 'Investor Stat 1 Value', '11+', 'text', 'home', 'investor', 1, NOW()),
('invest_stat_1_lbl', 'Investor Stat 1 Label', 'Live Turnkey Platforms', 'text', 'home', 'investor', 1, NOW()),
('invest_stat_2_val', 'Investor Stat 2 Value', 'Eldoret, KE', 'text', 'home', 'investor', 1, NOW()),
('invest_stat_2_lbl', 'Investor Stat 2 Label', 'East Africa Tech Hub', 'text', 'home', 'investor', 1, NOW()),
('invest_stat_3_val', 'Investor Stat 3 Value', '78%+', 'text', 'home', 'investor', 1, NOW()),
('invest_stat_3_lbl', 'Investor Stat 3 Label', 'SaaS Software Margin', 'text', 'home', 'investor', 1, NOW()),
('footer_brand_title', 'Footer Brand Title', 'Tektrend Softwares', 'text', 'home', 'footer', 1, NOW()),
('footer_tagline', 'Footer Corporate Bio', 'We are Tektrend Softwares. Bespoke software architecture, digital systems, and cloud engineering based in Eldoret, Kenya.', 'text', 'home', 'footer', 1, NOW()),
('footer_headquarters', 'Footer Office Location', 'Tektrend Softwares, Eldoret, Kenya\nGlobal Engineering Retainers', 'text', 'home', 'footer', 1, NOW()),
('footer_big_mark', 'Footer Stamped Big Mark', 'TEKTREND', 'text', 'home', 'footer', 1, NOW()),
('footer_copyright', 'Footer Copyright Line', 'Tektrend Softwares · Eldoret, Kenya · We are Tektrend Softwares', 'text', 'home', 'footer', 1, NOW()),
('nav_teaser_img', 'Nav Drawer Teaser Photo', 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80', 'image', 'home', 'navigation', 1, NOW()),
('nav_teaser_title', 'Nav Drawer Teaser Title', 'Nexus Commercial ERP', 'text', 'home', 'navigation', 1, NOW()),
('meta_title', 'Browser Title Tag', 'Tektrend Softwares · Eldoret, Kenya · Software Architecture & Creative Studio', 'text', 'home', 'seo', 1, NOW()),
('meta_description', 'Meta Description Tag', 'Tektrend Softwares · Enterprise software architecture, digital innovation, cloud dashboards, and turnkey production platforms based in Eldoret, Kenya. We are Tektrend Softwares.', 'text', 'home', 'seo', 1, NOW()),
('meta_keywords', 'Meta Keywords Tag', 'Tektrend Softwares, Tektrend Softwares Eldoret Kenya, We are Tektrend Softwares, software architecture, web development, custom software, PHP 8 MVC, Google Apps Script, dashboards, Eldoret, Kenya, creative agency', 'text', 'home', 'seo', 1, NOW()),
('og_image', 'OpenGraph Sharing Photo', 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=1200&q=85', 'image', 'home', 'seo', 1, NOW());

-- ============================================================
-- PORTFOLIO DEMOS & LIVE TEMPLATES
-- ============================================================
INSERT INTO portfolio_demos (id, title, category, short_description, icon, demo_type, demo_url, hosting_domain, tech_stack, preview_image, award_badge, price, is_featured, sort_order, created_at) VALUES
(1, 'Studio Maven · Creative Studio', 'Creative & Design', 'Minimalist luxury branding portfolio with case studies, smooth motion reels, interactive typography, and instant project booking.', 'fas fa-palette', 'local', '/live_demo/graphic.html', 'Turnkey Template', 'HTML5, CSS3, GSAP, Responsive', 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80', 'Site of the Day', 49.00, 1, 1, NOW()),
(2, 'GrowthPulse · Marketing Agency', 'Marketing & SEO', 'Growth-driven marketing agency portal featuring live campaign tracking, analytics metrics, interactive ROI calculator, and lead generation.', 'fas fa-chart-line', 'local', '/live_demo/digital_markting.html', 'Turnkey Template', 'HTML5, Bootstrap, CSS3, Chart.js', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80', 'Top Conversion', 59.00, 1, 2, NOW()),
(3, 'LuxeCart · Modern E-Commerce', 'E-Commerce & Retail', 'High-speed storefront with dynamic category filtering, cart management, instant checkout flow, customer wishlist, and payment readiness.', 'fas fa-store', 'local', '/live_demo/e-commerce.html', 'Turnkey Template', 'HTML5, CSS3, JavaScript, eCommerce UI', 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?auto=format&fit=crop&w=800&q=80', 'Best Architecture', 79.00, 1, 3, NOW()),
(4, 'Vanguard & Sterling · Law Firm', 'Legal & Corporate', 'High-trust legal advisory platform with practice areas directory, attorney profiles, consultation booking vaults, and case study breakdowns.', 'fas fa-scale-balanced', 'local', '/live_demo/law_firm.html', 'Turnkey Template', 'HTML5, Modern CSS, JavaScript, Legal Portal', 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80', 'Corporate Elite', 69.00, 1, 4, NOW()),
(5, 'Grace Fellowship · Community Hub', 'Non-Profit & Community', 'Welcoming community portal with sermon live broadcast layout, event timetables, online donation workflows, and member connection registry.', 'fas fa-church', 'local', '/live_demo/church.html', 'Turnkey Template', 'HTML5, CSS3, Audio Stream UI, Grid', 'https://images.unsplash.com/photo-1548625361-195b0662d083?auto=format&fit=crop&w=800&q=80', 'Community Choice', 39.00, 1, 5, NOW()),
(6, 'Titan Engineering · Industrial Systems', 'Engineering & Tech', 'Industrial automation showcase with technical specification viewers, interactive blueprint galleries, equipment catalogs, and RFQ request forms.', 'fas fa-cogs', 'local', '/live_demo/engineering.html', 'Turnkey Template', 'HTML5, Canvas, WebGL, Industrial CSS', 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80', 'Industry Benchmark', 79.00, 1, 6, NOW()),
(7, 'Le Jardin · Gourmet Restaurant', 'Hospitality & Dining', 'Atmospheric dining experience platform with seasonal menu showcases, chef stories, interactive table reservation system, and food gallery.', 'fas fa-utensils', 'local', '/live_demo/restaurant.html', 'Turnkey Template', 'HTML5, Playfair Display, CSS Animations', 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80', 'Michelin Aesthetic', 49.00, 1, 7, NOW()),
(8, 'Verve · Modern Tech Magazine', 'Publishing & Media', 'Ultra-sleek editorial platform designed for high readership with dark-mode aesthetic, typography hierarchy, category tabs, and newsletter forms.', 'fas fa-newspaper', 'local', '/live_demo/magazine.html', 'Turnkey Template', 'HTML5, Modern Typography, Responsive Grid', 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=800&q=80', 'Editorial Pick', 39.00, 1, 8, NOW()),
(9, 'Nexus Commercial · Enterprise SaaS', 'Fintech & SaaS', 'Enterprise-grade technology portal with interactive software feature matrices, live pricing tiers, API doc viewer, and sales funnel.', 'fas fa-network-wired', 'local', '/live_demo/nexus.html', 'Turnkey Template', 'HTML5, CSS3, Inter Font, SaaS UI', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80', 'Developer Award', 89.00, 1, 9, NOW()),
(10, 'FORMA · Independent Creative Studio', 'Creative & Design', 'Award-site inspired studio showcase with inertia scrolling, split-text reveals, pinned horizontal work gallery, cursor-following case index and magnetic interactions.', 'fas fa-feather-pointed', 'local', '/live_demo/agency.html', 'Turnkey Template', 'HTML5, MM Motion Engine, Scroll Pinning, Editorial Type', 'https://images.unsplash.com/photo-1618005182384-a81a0e104d95?auto=format&fit=crop&w=800&q=80', 'Awwwards Aesthetic', 69.00, 1, 10, NOW()),
(11, 'Arbor Living · Signature Residences', 'Real Estate & Architecture', 'Cinematic property experience with Ken Burns hero, sticky philosophy section, full-bleed parallax image breaks and horizontal typology collection.', 'fas fa-building', 'local', '/live_demo/residence.html', 'Turnkey Template', 'HTML5, MM Motion Engine, Parallax Layers, Scroll Counters', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80', 'Design Award Nominee', 79.00, 1, 11, NOW()),
(12, 'Casa Sala · Boutique Heritage Hotel', 'Hospitality & Travel', 'Editorial hotel storysite with wipe-in ritual rows, pinned suite carousel, destination walk-times, marquee bands and direct booking strip.', 'fas fa-hotel', 'local', '/live_demo/hotel.html', 'Turnkey Template', 'HTML5, MM Motion Engine, Scroll-Pin, Warm Editorial CSS', 'https://images.unsplash.com/photo-1564501049405-7bbd324bf842?auto=format&fit=crop&w=800&q=80', 'Travel Aesthetic Award', 59.00, 1, 12, NOW())
ON DUPLICATE KEY UPDATE title = VALUES(title), price = VALUES(price);

-- ============================================================
-- LAPS SALES METHODOLOGY (GOLF BAG & DEFAULT SCORECARD)
-- ============================================================

INSERT INTO sales_golf_bag (id, title, type, category, summary, talking_points, example_script) VALUES
(1, 'Founder-Led Growth & The Entrepreneurial Journey', 'insight', 'scaling', 
 'Moving from $500k to $5M requires transitioning from personal hustle to systemized founder authority where current revenue becomes smaller than future profit.',
 '- Businesses stall when they skip big-picture insights and jump straight to selling products.\n- Founder-led growth aligns personal influence with scalable assets.\n- Predictable rhythm beats seasonal sporadic spikes every time.',
 'When we look at founder-led growth, the reason companies stall at the $500k mark is not lack of effort; it is that their current operational model cannot convert attention into repeatable pipeline without the founder manually touching every deal.'),

(2, 'The 5 Ps to Becoming a Key Person of Influence', 'method', 'authority', 
 'The 5-step framework to establish market dominance: Pitch, Publish, Product, Profile, and Partnerships.',
 '- Pitch: Communicate value with a 30-second hook pitch (Name, Same, Fame, Pain, Aim, Game).\n- Publish: Long-form content, books, and diagnostic reports to clock 2-7 hours of trust.\n- Product: Turn skills into Bronze, Silver, Gold structured packages.\n- Profile: Consistent social visibility (11 touches in 90 days).\n- Partnerships: Collaborations with non-competing complementary brands.',
 'To break through noise, you do not just run ads. You execute the 5 Ps: Craft a sharp hook pitch, publish long-form assets that build deep trust, productize into 3 tiers, raise your public profile, and form strategic partnerships.'),

(3, 'The 11 Touches in 90 Days Visibility Law', 'insight', 'marketing', 
 'Research proves people only notice you for the 1st time when they have seen you for the 11th time. The clock resets every 90 days.',
 '- Posting once a week means prospects never reach the 11-touch threshold before the 90-day clock resets.\n- Daily or frequent short-form content drives traffic into high-converting long-form content.\n- Consistency builds familiarity and authority.',
 'The harsh reality is that prospects only register your brand after seeing you 11 times within a rolling 90-day window. If you go quiet, the counter resets to zero and you leave money on the table.'),

(4, 'The 2-to-7 Hours Trust Threshold (Robin Dunbar)', 'insight', 'trust', 
 'Prospects require between 2 and 7 hours of content consumption before feeling authentic trust and readiness to buy high-ticket services.',
 '- Short-form (1-3 min) hooks attention.\n- Long-form (10 min to 2 hr workshops, webinars, podcasts, books) clocks the necessary 2-7 hours.\n- Signals of interest occur naturally once this threshold is crossed.',
 'According to research by Professor Robin Dunbar, trust requires between 2 and 7 hours of meaningful exposure. Short-form reels get you noticed; long-form deep dives build the trust required to sign contracts.'),

(5, 'The 3 Baskets Discovery Framework', 'method', 'sales_call', 
 'In every sales presentation, fill three baskets completely before pitching any product: Present Situation, The Prize, and The Problems/Criteria.',
 '- Basket 1: Present Situation - Current state, limitations, and operational friction.\n- Basket 2: The Prize - The desired outcome and movie they play in their mind.\n- Basket 3: The Problem - Obstacles, past failures, and decision criteria.\n- Never reveal your solution until all three baskets are full to the brim.',
 'Before we look at software or architectures, I want to make sure I completely understand where you are today, the exact prize and milestone you envision achieving, and what specific roadblocks have stood in your way.'),

(6, 'Gold, Silver & Bronze Solution Packaging', 'method', 'pricing', 
 'Package solutions into three tiers anchored by visual brochures or decks to align with different buyer appetites.',
 '- Bronze: Entry-level foundation or self-service.\n- Silver: Comprehensive growth package with hands-on implementation.\n- Gold: All-in high-touch transformation with VIP speed and dedicated architecture.\n- 50%+ of human brain processes visual information: always use a visual deck/aid.',
 'We structure our engagements in Bronze, Silver, and Gold tiers. Bronze gets you up and running; Silver gives you the complete managed system; and Gold gives you enterprise-grade full-scale acceleration with dedicated architects.'),

(7, 'The Ball-Boy Technique for Objections', 'objection_handler', 'objections', 
 'Never play conversational tennis (volleying answers back and forth). Instead, act like a ball-boy: catch each objection, write it down, ask if there is anything else, and answer in batch.',
 '- Stop conversational tennis: It exhausts the prospect and creates defensive tension.\n- Catch and acknowledge: Note down price, timing, scope, or team buy-in without arguing.\n- Confirm: "Is there anything else beside these?"\n- Address all bundled concerns holistically with clarity.',
 'That is a very fair point regarding timing. Let me make a note of that alongside price and scope. Is there anything else on your mind before we address the whole picture together?'),

(8, 'The "Have You Given Up on [X]?" Reactivation Email', 'objection_handler', 'reactivation', 
 'High-response reactivation email for stale leads that gently provokes a decision while inviting them to retake a diagnostic scorecard.',
 '- 9-word style provocation: "Have you given up on [achieving X]?"\n- Unsubscribes uncommitted leads cleanly and reactivates warm prospects.\n- Directs them to a diagnostic assessment or calculator to restart the LAPS cycle.',
 'Subject: Have you given up on [Business Growth / Scaling Systems]?\nHi [Name],\nWe haven\'t connected in a while. Are you still focused on solving this, or has this project taken a back seat? If you\'re still exploring solutions, take 2 minutes to complete our updated Growth Scorecard here: [Link]. Otherwise, let me know and I will stop following up.')
ON DUPLICATE KEY UPDATE title = VALUES(title), summary = VALUES(summary);

-- Default ScoreApp-Style Diagnostic Assessment
INSERT INTO assessments (id, title, slug, subtitle, description, target_audience, status, created_at) VALUES
(1, 'Business Growth & Sales Readiness Scorecard', 'growth-readiness', 
 'Discover Your Sales Pipeline & Systems Bottlenecks in 2 Minutes',
 'Benchmark your lead generation, sales presentation, and follow-up rhythm against high-performing companies using the LAPS methodology.',
 'Founders, Executives, Sales Leaders, and Business Owners', 'active', NOW())
ON DUPLICATE KEY UPDATE title = VALUES(title), subtitle = VALUES(subtitle);

INSERT INTO assessment_questions (id, assessment_id, question_text, basket, sort_order) VALUES
(1, 1, 'Which statement best describes your current lead generation consistency?', 'situation', 1),
(2, 1, 'What is your primary desired outcome (your prize) for the next 12 months?', 'prize', 2),
(3, 1, 'What is the biggest roadblock preventing your sales conversions right now?', 'problem', 3),
(4, 1, 'How structured is your sales presentation and follow-up process today?', 'solution', 4)
ON DUPLICATE KEY UPDATE question_text = VALUES(question_text);

INSERT INTO assessment_options (id, question_id, option_text, score, insight_hint) VALUES
(1, 1, 'Sporadic: We rely on occasional word-of-mouth with no predictable rhythm.', 3, 'Needs 11 Touches in 90 Days visibility system.'),
(2, 1, 'Moderate: We post content occasionally, but few leads book appointments.', 6, 'Needs Signal of Interest landing pages & scorecards.'),
(3, 1, 'Consistent: We generate predictable weekly leads into our sales pipeline.', 10, 'Strong lead foundation, ready for presentation optimization.'),

(4, 2, 'Stabilize cash flow and reach baseline profitability.', 5, 'Focus on rapid 1-minute speed-to-lead and hook pitching.'),
(5, 2, 'Double our annual revenue and scale into multi-tier high-ticket services.', 9, 'Target Founder-Led Growth & 3-tier Gold/Silver/Bronze packaging.'),
(6, 2, 'Build an autonomous, asset-driven virtual enterprise that operates without founder burnout.', 10, 'Ready for full systems automation & Key Person of Influence status.'),

(7, 3, 'Prospects stall, delay decisions, or disappear after receiving our proposal.', 4, 'Lack of 3 Baskets discovery and 48-hour 7-touch cadence.'),
(8, 3, 'We experience price resistance and get stuck in conversational tennis.', 5, 'Apply the Ball-Boy technique & Gold/Silver/Bronze anchoring.'),
(9, 3, 'Our pipeline drops off because our follow-up is ad-hoc or feels uncomfortable.', 4, 'Automate the 7-touch follow-up and reactivation sequence.'),

(10, 4, 'No formal script: We just chat with prospects and wing our meetings.', 2, 'Implement the 10-Step Sales Presentation framework immediately.'),
(11, 4, 'We have a pitch deck, but close rates are unpredictable.', 6, 'Upgrade from Product pitch to Insight -> Method -> Solution model.'),
(12, 4, 'Fully documented 10-step process with structured objection handling.', 10, 'Optimized presentation rhythm, focus on weekly LAPS metrics.')
ON DUPLICATE KEY UPDATE option_text = VALUES(option_text), score = VALUES(score);

SET FOREIGN_KEY_CHECKS = 1;
