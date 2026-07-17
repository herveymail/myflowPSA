-- Demo/reference data. Admin staff is auto-created by the app on first run
-- from ADMIN_EMAIL / ADMIN_PASSWORD env (see src/bootstrap.php).

INSERT INTO roles (name) VALUES ('Administrator'),('Technician'),('Billing');

INSERT INTO lead_statuses (name,color,position) VALUES
 ('New lead','#2f6fed',1),('Contacted','#e19a1a',2),('Proposal','#6d5bd0',3),
 ('Won','#2f9e57',4),('Lost','#d64545',5);

INSERT INTO sla_policies (name,response_mins,resolution_mins) VALUES
 ('Gold',30,240),('Silver',120,480),('Bronze',240,960);

INSERT INTO ticket_departments (name,email) VALUES
 ('Helpdesk','helpdesk@weststarmsp.com'),('Billing','billing@weststarmsp.com');

INSERT INTO canned_responses (title,body) VALUES
 ('Acknowledge','Thanks for reaching out — I''m looking into this now and will update you shortly.'),
 ('Resolved','This is resolved on our end. Please confirm it''s working and I''ll close the ticket.');

INSERT INTO customers (id,company,phone,status,contract_tier) VALUES
 (1,'Acme Corp','+1 312 555 0100','active','Managed · Gold'),
 (2,'Northwind','+1 415 555 0110','active','Managed · Silver'),
 (3,'Globex','+1 650 555 0120','active','Co-managed'),
 (4,'Initech','+1 312 555 0148','prospect','Break/fix'),
 (5,'Vandelay','+1 212 555 0133','active','Managed · Gold');

INSERT INTO contacts (customer_id,first_name,last_name,email,is_primary) VALUES
 (1,'Jane','Doe','jane@acme.com',1),
 (2,'Tom','Reed','tom@northwind.com',1),
 (3,'Maria','Cruz','maria@globex.com',1),
 (4,'Bill','Lumbergh','bill@initech.com',1),
 (5,'Art','Vandelay','art@vandelay.com',1);

INSERT INTO contracts (customer_id,name,type,monthly_cents,seats,active) VALUES
 (1,'Managed IT — Gold','managed',540000,42,1),
 (2,'Managed IT — Silver','managed',210000,18,1),
 (3,'Co-managed support','co_managed',780000,65,1),
 (5,'Managed IT — Gold','managed',490000,40,1);

INSERT INTO leads (status_id,name,company,email,source,value_cents,seats) VALUES
 (1,'Bill Lumbergh','Initech','bill@initech.com','Referral',1800000,25),
 (1,'Alice Wong','Umbrella Co','alice@umbrella.co','Web',900000,12),
 (3,'Gavin Belson','Hooli','gavin@hooli.com','Outbound',3400000,60),
 (2,'Rob Rhinehart','Soylent','rob@soylent.com','Web',5200000,90);

INSERT INTO invoices (id,customer_id,number,status,issued_date,due_date,recurring) VALUES
 (1,1,1044,'overdue','2026-07-01','2026-07-11','monthly'),
 (2,2,1043,'sent','2026-07-05','2026-07-20','monthly'),
 (3,3,1042,'paid','2026-06-28','2026-07-08','monthly'),
 (4,5,1041,'paid','2026-06-25','2026-07-05','none');

INSERT INTO invoice_items (invoice_id,description,qty,unit_cents) VALUES
 (1,'Managed IT — Gold (42 seats)',1,420000),
 (2,'Managed IT — Silver (18 seats)',1,162000),(2,'Extra project hours (4)',1,23000),
 (3,'Co-managed support',1,240000),
 (4,'Onboarding — one-time',1,350000),(4,'Managed IT — Gold (40 seats)',1,250000);

INSERT INTO payments (invoice_id,amount_cents,method) VALUES
 (3,240000,'stripe'),(4,600000,'ach');

INSERT INTO tickets (number,customer_id,contact_id,department_id,subject,status,priority,type,sla_policy_id) VALUES
 (318,1,1,1,'Email server down','open','urgent','Incident',1),
 (317,2,2,1,'VPN access request','open','medium','Request',2),
 (316,3,3,1,'New laptop setup','open','low','Request',3),
 (315,4,4,1,'Printer offline','new','low','Incident',3);

INSERT INTO ticket_replies (ticket_id,author_type,author_name,body) VALUES
 (1,'customer','Jane Doe','Nobody can send mail since 9am. Timeout errors on Outlook.'),
 (1,'staff','Casey Hervey','Looking now — checking mail flow on your M365 tenant.'),
 (2,'customer','Tom Reed','Can I get VPN set up on my new laptop? Working remote next week.');

INSERT INTO assets (customer_id,name,type,os) VALUES
 (1,'ACME-DC01','server','Windows Server 2022'),
 (1,'ACME-WS-014','workstation','Windows 11'),
 (3,'GLBX-FW01','network','pfSense');

INSERT INTO kb_articles (title,slug,body,public) VALUES
 ('Reset your password','reset-password','Steps to reset your account password...',1),
 ('Connect to VPN','connect-vpn','How to connect to the company VPN...',1);

-- ===== Seed for additional modules =====
INSERT INTO items (description,rate_cents,unit,tax_rate) VALUES
 ('Managed IT — per seat / month',12500,'seat',0),
 ('Onsite support — hourly',15000,'hour',0),
 ('After-hours support — hourly',22500,'hour',0),
 ('Microsoft 365 Business Premium',2200,'seat',0),
 ('Managed backup — per device',900,'device',0);

INSERT INTO payment_modes (name) VALUES ('Stripe (card)'),('ACH bank transfer'),('Check'),('Manual');
INSERT INTO taxes (name,rate) VALUES ('No Tax',0.00),('Sales Tax 8.25%',8.25);
INSERT INTO lead_sources (name) VALUES ('Web'),('Referral'),('Outbound'),('Google'),('Event');

INSERT INTO proposals (customer_id,lead_id,subject,total_cents,status,valid_until) VALUES
 (NULL,3,'Hooli — Gold managed plan (60 seats)',3400000,'sent','2026-07-31'),
 (NULL,4,'Soylent — Managed + MDR (90 seats)',5200000,'open','2026-08-05'),
 (4,NULL,'Initech — Backup + M365 migration',1800000,'draft','2026-08-10');

INSERT INTO estimates (customer_id,number,status,total_cents,expiry) VALUES
 (1,231,'sent',480000,'2026-07-30'),
 (3,232,'accepted',1250000,'2026-07-20'),
 (2,233,'draft',96000,'2026-08-01');

INSERT INTO credit_notes (customer_id,number,amount_cents,status,reason) VALUES
 (2,14,23000,'open','Overbilled project hours'),
 (3,13,50000,'closed','Service credit — SLA miss');

INSERT INTO expenses (customer_id,category,amount_cents,note,billable,spent_on) VALUES
 (1,'Hardware',129900,'Replacement SSD for ACME-WS-014',1,'2026-07-10'),
 (NULL,'Software',4900,'RMM agent licenses',0,'2026-07-01'),
 (3,'Travel',7800,'Onsite mileage — Globex',1,'2026-07-12');

INSERT INTO projects (id,customer_id,name,status,deadline) VALUES
 (1,3,'Globex network refresh','in_progress','2026-08-30'),
 (2,5,'Vandelay onboarding','in_progress','2026-07-25'),
 (3,1,'Acme M365 tenant hardening','not_started','2026-09-15');

INSERT INTO milestones (project_id,name,due_date,position) VALUES
 (1,'Site survey',NULL,1),(1,'Install core switches',NULL,2),(1,'Cutover',NULL,3),
 (2,'Asset inventory',NULL,1),(2,'Deploy RMM',NULL,2);

INSERT INTO tasks (project_id,ticket_id,assigned_staff,title,status,priority,due_date) VALUES
 (1,NULL,NULL,'Rack new switches','in_progress','high','2026-07-22'),
 (2,NULL,NULL,'Image 40 workstations','todo','medium','2026-07-23'),
 (NULL,1,NULL,'Restart Acme mail transport','in_progress','urgent','2026-07-17'),
 (3,NULL,NULL,'Enable Conditional Access','todo','high','2026-09-01');

INSERT INTO task_checklists (task_id,label,done) VALUES
 (2,'Standard app image',1),(2,'Domain join',0),(2,'BitLocker',0);

INSERT INTO goals (title,type,target_cents,achieved_cents,start_date,end_date) VALUES
 ('Q3 recurring revenue','income',7500000,6120000,'2026-07-01','2026-09-30'),
 ('New managed clients','customers',500,300,'2026-01-01','2026-12-31');

INSERT INTO announcements (title,body,show_to_staff,show_to_customers) VALUES
 ('Holiday coverage','On-call rotation posted for the long weekend.',1,0),
 ('New ticket portal','Clients can now submit tickets from the portal.',1,1);

INSERT INTO surveys (name,sent,responses,active) VALUES
 ('Post-ticket CSAT',412,268,1),('Quarterly account review',48,31,1);

INSERT INTO calendar_events (title,start_at,color) VALUES
 ('Globex cutover','2026-07-24 18:00:00','#e4572e'),
 ('Vandelay go-live','2026-07-25 09:00:00','#2f9e57'),
 ('Team standup','2026-07-20 09:15:00','#2f6fed');

INSERT INTO custom_fields (belongs_to,name,type) VALUES
 ('customers','Account manager','input'),('tickets','Affected site','input'),('leads','Budget','input');

INSERT INTO activity_log (description) VALUES
 ('Invoice #1042 marked paid'),('Ticket #318 reply sent via Google Workspace'),
 ('Lead "Hooli" moved to Proposal'),('New estimate #232 accepted by Globex');
