# AI change log

## 2026-12-08 — Independent SEO audit fixes and commercial service targeting

- Correct the page/Service identity, legacy Blade context encoding and unsupported FAQ markup; verified solution, SEO and article FAQ data remains enabled.
- Load form validation on services, guard optional jQuery plugins, restore noindex blog search/category filters, deduplicate sitemap entries and correct the SEO lastmod.
- Retopicing clears a canonical only when it still names the same article's known old URL; external/custom canonicals are preserved. Original canonical fields are backed up before repair.
- Add a dry-run, backup-first British spelling command for public blog copy; URL slugs, HTML attributes, URLs and code samples are preserved. Deployment runs it after the existing editorial commands.
- Align seven service titles and headings with distinct UK commercial intents. Remove unverified numeric test/schedule counts and absolute migration-ranking wording.
- Add direct retired-article rules to .htaccess; a backup-first deployment sync maintains those two rules on the .com alias. Its public_html root was verified in cPanel. Hosting upgrades HTTP before these per-directory rules, so some HTTP variants still have an extra safe HTTPS hop.
- Validation: 38 tests passed; only the two documented PaymentFlowTest failures remain. Six new SEO regression tests cover identity/context, FAQ scope, filters, canonical repair, sitemap uniqueness and British copy safety. Local preview checks cover 390px and 1440px.
- Risk: shared SEO output and redirects; production text-only database changes are idempotent and backed up in storage/app. No schema/auth/payment logic changes.
- Keyword metrics: both Ahrefs connections returned Insufficient plan; no verified CPC, volume, difficulty or reach guarantee is claimed.
- Rollback: git revert this commit and deploy; restore any changed editorial fields from the named storage backups if required.
