# Comprehensive System Development Plan for Aladdin Tech MLM Platform (WWP System)

This development plan outlines the creation of a web-based Multi-Level Marketing (MLM) platform for Aladdin Tech, centered around the Win Win Pay (WWP) token and compensation structure. The system will manage user registrations, package purchases, passive income calculations, referrals, rank advancements, withdrawals, and administrative controls. It will be built using procedural PHP for backend logic, MySQL with PDO for database interactions, and Bootstrap 5 for a responsive, mobile-ready frontend design. The index.php file will serve as the entry point: if a user is not logged in, it displays a plain login/registration form; otherwise, it redirects to the appropriate dashboard (user or admin).

The plan is divided into phases, where each phase is self-contained (delivering a functional, testable subset of the system that can run independently) and builds incrementally on the previous phase's foundation. Phases include objectives, key features, database schema additions, file structure updates, and testing criteria. No actual code is provided here—only the high-level plan. Development assumes a standard LAMP stack (Linux, Apache, MySQL, PHP) environment.

## Phase 1: Project Setup and Database Foundation

**Objective**: Establish the basic project structure, configure the environment, and set up the core database schema. This phase creates a minimal working skeleton with a homepage that checks session status.

**Key Features**:

- Create project directories and basic files (e.g., config.php for database constants, index.php as entry point).
- Set up MySQL database connection using PDO with error handling.
- Implement a simple Bootstrap 5 template for the index page (responsive layout with navbar, footer, and mobile-friendly grid).
- Index.php: Display a static welcome message if logged in (placeholder); otherwise, show a basic "Login/Register" prompt (no forms yet).

**Database Schema Additions**:

- Create database: `aladdin_wwp`.
- Tables: None yet (focus on connection); add a `settings` table for site-wide configs (e.g., site_name, exchange_rate).

**File Structure Updates**:

- /index.php (main entry).
- /config.php (PDO connection setup).
- /assets/css/bootstrap.min.css (Bootstrap 5 CDN or local).
- /assets/js/bootstrap.bundle.min.js.

**Testing Criteria**:

- Verify database connection succeeds without errors.
- Load index.php on desktop and mobile browsers: Ensure responsive design (e.g., navbar collapses on mobile).
- Phase complete when index.php loads with a session check (even if placeholder).

## Phase 2: User Authentication (Login and Registration)

**Objective**: Build secure user registration and login functionality. Builds on Phase 1 by integrating authentication into index.php.

**Key Features**:

- Add registration form: Collect username, email, password (hashed with password_hash), full name, and referral code (optional).
- Add login form: Validate credentials using PDO queries.
- Session management: Start PHP sessions; store user ID and role (user/admin) upon login.
- Index.php: If not logged in, display toggled login/registration forms (Bootstrap tabs); on success, redirect to a placeholder dashboard.
- Basic validation: Email uniqueness, password strength, CSRF token simulation.
- Logout functionality in a shared header.php.

**Database Schema Additions**:

- `users` table: id (auto-increment), username, email, password_hash, full_name, role (enum: 'user', 'admin'), referral_code, created_at.

**File Structure Updates**:

- /register.php (process registration POST).
- /login.php (process login POST).
- /logout.php.
- /includes/header.php and footer.php (Bootstrap navbar with login status).
- Update index.php to include forms conditionally.

**Testing Criteria**:

- Register a new user: Verify data saves to DB, email is unique.
- Login: Successful redirect; invalid credentials show errors.
- Mobile responsiveness: Forms adapt to screen size.
- Phase complete with multiple users able to log in/out independently.

## Phase 3: User Dashboard Basics

**Objective**: Create a basic user dashboard for profile management. Builds on Phase 2 by redirecting logged-in users to dashboard.php.

**Key Features**:

- Dashboard.php: Display user profile info (name, email, referral code) in a Bootstrap card layout.
- Allow profile updates (e.g., change password, update name).
- Responsive design: Use Bootstrap grid for sections (e.g., sidebar menu on desktop, collapsible on mobile).
- Index.php redirect: To dashboard.php if logged in as user.

**Database Schema Additions**:

- Add columns to `users`: last_login, profile_updated_at.

**File Structure Updates**:

- /user/dashboard.php.
- /user/profile.php (for updates).
- /includes/user_menu.php (Bootstrap sidebar/offcanvas for navigation).

**Testing Criteria**:

- Login as user: See dashboard with personal data.
- Update profile: Changes persist in DB.
- Mobile test: Menu collapses, content stacks vertically.
- Phase complete when users can view/edit profiles without affecting authentication.

## Phase 4: Admin Dashboard Basics

**Objective**: Introduce admin role with a separate dashboard for user management. Builds on Phase 3 by adding role-based redirects.

**Key Features**:

- Admin_dashboard.php: List all users in a Bootstrap table (searchable, paginated).
- Admin actions: View/edit user details, delete users.
- Role-based access: Index.php redirects admins to admin_dashboard.php.
- Responsive: Table uses Bootstrap's responsive class for horizontal scrolling on mobile.

**Database Schema Additions**:

- None major; use existing `users` table.

**File Structure Updates**:

- /admin/admin_dashboard.php.
- /admin/users.php (list and manage).
- /includes/admin_menu.php (Bootstrap sidebar).
- Update login.php to check role for redirect.

**Testing Criteria**:

- Login as admin: See user list; perform CRUD on users.
- Non-admins can't access /admin/ (redirect or 403).
- Mobile: Table scrolls horizontally.
- Phase complete with admins able to manage users fully.

## Phase 5: Package Purchases and Passive Income Calculation

**Objective**: Implement package buying and daily/monthly income tracking. Builds on Phase 4 by adding financial features to user dashboard.

**Key Features**:

- User dashboard: Display available packages (from DB); form to purchase (simulate payment, record transaction).
- Calculate passive income: Cron-like script (or on-page) to compute daily USDT/WWP based on package (11% USDT + 8% WWP).
- View income breakdown in Bootstrap accordion.
- Admin: Approve purchases, view package sales.

**Database Schema Additions**:

- `packages` table: id, amount, daily_income, monthly_income, usdt_percent, wwp_percent.
- `user_packages` table: id, user_id, package_id, purchase_date, active (bool).
- `incomes` table: id, user_id, date, usdt_amount, wwp_amount, type (daily/monthly).

**File Structure Updates**:

- /user/packages.php (list and buy).
- /user/income.php (view calculations).
- /admin/packages.php (manage packages).
- /scripts/calculate_income.php (procedural script for income calc).

**Testing Criteria**:

- User buys package: Record saved, income starts calculating.
- View income: Matches PPTX breakdowns (e.g., P25K → P141/day).
- Admin approves: Updates status.
- Phase complete with income accruing visibly.

## Phase 6: Referral System and Rank Advancements

**Objective**: Add MLM networking with referrals and ranks. Builds on Phase 5 by linking users via referrals for bonuses.

**Key Features**:

- Generate unique referral codes on registration.
- User dashboard: View referral tree (Bootstrap treeview or table), direct/indirect referrals.
- Calculate referral bonuses (e.g., 50% on directs at Gold).
- Rank progression: Check group sales for ranks (Gold to Diamond); update automatically.
- Admin: View full network trees, override ranks.

**Database Schema Additions**:

- Add to `users`: referrer_id, rank (enum: 'none', 'gold', 'platinum', etc.), group_sales.
- `referrals` table: id, referrer_id, referred_id, level.

**File Structure Updates**:

- /user/referrals.php (view network).
- /user/ranks.php (view/progress).
- /admin/network.php (manage trees).
- /scripts/update_ranks.php (procedural calc for ranks).

**Testing Criteria**:

- Register with referral: Tree updates.
- Achieve Gold: Bonuses apply (e.g., 50% indirects).
- View tree: Responsive collapse on mobile.
- Phase complete with multi-level bonuses calculating.

## Phase 7: Withdrawals and Transaction Management

**Objective**: Enable withdrawals of USDT/WWP to cash (simulate GCash). Builds on Phase 6 by handling financial outflows.

**Key Features**:

- User dashboard: Withdrawal form (amount, method); deduct fees (15% early, 2% WWP).
- Track transactions: History in Bootstrap table.
- Admin: Approve/reject withdrawals, view logs.

**Database Schema Additions**:

- `withdrawals` table: id, user_id, amount, currency (USDT/WWP), fee, status, date.
- `transactions` table: id, user_id, type (deposit/withdraw/income), amount, date.

**File Structure Updates**:

- /user/withdraw.php.
- /user/transactions.php.
- /admin/withdrawals.php (approve).

**Testing Criteria**:

- Request withdrawal: Balance updates post-approval.
- Fees apply correctly.
- Phase complete with secure transaction flows.

## Phase 8: Incentives, Reports, and Projections

**Objective**: Add travel incentives, reports, and token projections. Builds on Phase 7 for full user engagement.

**Key Features**:

- User: View eligible trips (based on sales), token value projections (Bootstrap charts).
- Reports: Income summaries, network growth.
- Admin: Manage incentives, generate reports.

**Database Schema Additions**:

- `incentives` table: id, name (e.g., 'Vietnam'), criteria, date.
- `user_incentives` table: user_id, incentive_id, qualified.

**File Structure Updates**:

- /user/incentives.php.
- /user/reports.php.
- /admin/reports.php.

**Testing Criteria**:

- Qualify for trip: Based on P750K sales.
- Projections match PPTX (e.g., WWP to $10).
- Phase complete with visual reports.

## Phase 9: Security, Optimization, and Enhancements

**Objective**: Harden the system and optimize. Builds on Phase 8 for production readiness.

**Key Features**:

- Add CAPTCHA, input sanitization, PDO prepared statements everywhere.
- Optimize queries, add indexes.
- Error logging, mobile optimizations (e.g., touch-friendly buttons).
- Admin: Backup/restore DB.

**Database Schema Additions**:

- `logs` table: For audits.

**File Structure Updates**:

- /includes/security.php (functions).
- /admin/backup.php.

**Testing Criteria**:

- SQL injection tests fail.
- Performance: Pages load <2s on mobile.
- Phase complete with secure, optimized system.

## Phase 10: Testing, Documentation, and Deployment

**Objective**: Finalize with comprehensive testing and deployment prep. Builds on Phase 9.

**Key Features**:

- Unit/integration tests (manual or scripted).
- User manual (PDF in app).
- Deployment script (e.g., to shared hosting).

**Database Schema Additions**:

- None.

**File Structure Updates**:

- /tests/ (placeholder files).
- /docs/.

**Testing Criteria**:

- End-to-end: From registration to withdrawal.
- Cross-browser/mobile compatibility.
- Phase complete: System ready for launch.
