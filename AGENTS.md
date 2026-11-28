# ASENA Enterprise - Agent Guidelines & Development Standards

This document establishes the foundational architectural rules, coding standards, and development workflows for the ASENA Enterprise platform.

## Key Rules & References

1. **Feature Development Playbook**:
   - For all new features and capabilities, follow [`.agents/rules/feature_development_playbook.md`](file:///.agents/rules/feature_development_playbook.md).
   - Features must be declared in [`config/tiers.php`](file:///config/tiers.php) and verified via `Feature::has('feature_key')`.

2. **Project Guidelines & Aesthetics**:
   - Review [`PROJECT_GUIDELINES.md`](file:///PROJECT_GUIDELINES.md) for brand colors (`#001a48`, `#fd8100`), typography (`Geist` & `Vazirmatn`), and component design patterns.
   - For all landing and public surfaces, follow [`.agents/rules/enterprise_landing_page_ui_ux.md`](file:///.agents/rules/enterprise_landing_page_ui_ux.md) for 7-beat narrative hierarchy and bento grid layout.
   - All client-facing surfaces must be RTL (`dir="rtl" lang="fa"`).
   - Use Optimistic UI updates with micro-animations and non-blocking floating glass toasts.

3. **Backend Service & Action Standards**:
   - Business logic belongs in `includes/<Feature>Service.php` using PDO prepared statements.
   - AJAX endpoints belong in `actions/<feature>_action.php` returning standardized UTF-8 JSON.
   - Database migrations belong in `database/migrations/`.

4. **Multi-Tier Compatibility & Packaging**:
   - Use `bin/asena` CLI to check status (`php bin/asena status`) and build client bundles (`php bin/asena package --tier=<tier>`).

5. **Context Maintenance & Change Log**:
   - Whenever any feature or file is modified/added, immediately append a concise summary of the changes to Section 3 (Change Log) of [`PROJECT_CONTEXT.md`](file:///PROJECT_CONTEXT.md) to keep context lightweight, persistent, and synchronized.

6. **Git Branch & Production Deployment (`master`)**:
   - Always commit and push changes to `master` (in `asena.company` to `origin master`, and in `asena-enterprise` to `origin master` and `origin main`). cPanel automated production deployment runs off the `master` branch of `asena.company`.

7. **Marketplace Promo Code & Financial Privacy Standards**:
   - Strictly follow [`.agents/rules/marketplace_promo_and_financial_rules.md`](file:///.agents/rules/marketplace_promo_and_financial_rules.md).
   - Never expose the 15% platform commission to customers (display only item costs, promo discounts, and 10% statutory VAT).
   - Platform coupons must be absorbed from ASENA's 15% commission margin, preserving 85% provider net earnings.
   - Apply 10% VAT strictly on post-discount subtotals.

8. **Progressive Disclosure & App Simplification Standards**:
   - Strictly follow [`.agents/rules/progressive_disclosure_and_app_simplification.md`](file:///.agents/rules/progressive_disclosure_and_app_simplification.md).
   - Keep landing page (`index.php`) as a concise showcase; never embed heavyweight multi-step interactive tools (calculators, full booking calendars) directly inline.
   - Relocate tools to dedicated, single-purpose pages (`calculator.php`, `interactions.php`, `subscriptions.php`) and link to them prominently via Bento teasers and the global navigation bar.

9. **PWA & Android Responsive UI/UX Standards**:
   - Strictly follow [`.agents/rules/pwa_and_android_responsive_ux.md`](file:///.agents/rules/pwa_and_android_responsive_ux.md).
   - Prioritize the natural thumb zone (bottom 40% of viewport) for primary navigation, CTAs, and bottom sheets.
   - Enforce 48x48dp minimum touch targets, eliminate 300ms tap latency, and transform multi-column tables into structured mobile cards.
   - Maintain offline resilience with Stale-While-Revalidate service worker caching, dynamic theme-color synchronization, and intent-driven install prompts.

10. **Iranian Tax & Marketplace Accounting Standards**:
    - Strictly follow [`.agents/rules/iranian_tax_and_marketplace_accounting_standards.md`](file:///.agents/rules/iranian_tax_and_marketplace_accounting_standards.md).
    - Enforce brokerage identity (15% commission as recognized revenue, 85% escrow liability).
    - Ensure compliance with 10% statutory VAT, Article 169 seasonal transaction reporting, Taxpayer System (سامانه مودیان), Paya payout batch receipts, and legal tax minimization practices.

11. **Multi-Role Panel UI/UX & Workflow Standards**:
    - Strictly follow [`.agents/rules/multi_role_panel_ux_standards.md`](file:///.agents/rules/multi_role_panel_ux_standards.md).
    - Enforce the Shift-Centric Single Cockpit pattern at the top of all specialized portals (`doctor/`, `seller/`, `pharmacist/`).
    - Eliminate tab fragmentation (e.g., unify EMR patient lookup directly with BPMS electronic prescription issuance).
    - Enforce mobile card transformations for tables, thumb-zone CTAs, role-specific visual semantics (Emerald for Doctors, Orange for Sellers, Purple for Pharmacists), and 3-by-3 currency separation.

12. **Tenant Showcase & Site Builder Standards**:
    - Strictly follow [`.agents/rules/tenant_showcase_and_site_builder_standards.md`](file:///.agents/rules/tenant_showcase_and_site_builder_standards.md).
    - Enforce the "Symbiotic Brand Aura" pattern: maintain ASENA's foundational trust anchor (verified network badge, escrow security, typography) while empowering tenants with a bespoke, money-worthy aura.
    - Enforce 5-tier archetype alignment (Basic, Standard, Premium, Pharmacy, Enterprise) mapping directly to `config/tiers.php`.
    - Prioritize mobile thumb-zone sticky CTAs, 48dp touch targets, and responsive dual-mode customizer studio.
    - Implement agency-grade visual depth with bento grids, trust counter strips, and live pulsating duty indicators.

13. **Cloud Host Deployment & Non-Destructive Operations**:
    - **Never delete or remove existing host files, archives, backups, or directories** without explicit user confirmation.
    - Preserve PaaS environment precedence (`includes/Env.php` before `config.php`, supporting `DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD`/`DB_PORT`) and run [`chabokan-host-deploy`](file:///.agents/skills/chabokan-host-deploy/SKILL.md) when deploying or troubleshooting production hosting.



