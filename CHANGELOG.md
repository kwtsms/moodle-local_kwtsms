# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

### Fixed
- No deprecation notice on PHP 8.5 and later.

## [Unreleased]

### Changed
- A notice shows on the dashboard and the Gateway tab when kwtSMS refuses the saved API username or API password.
- The template editor counts SMS parts.

### Fixed
- Bug fixes.

## [1.0.5] - 2026-12-24

Please update: with grade SMS switched on, earlier versions could send a grade that was hidden in the gradebook.

### Changed
- Clear messages for error codes ERR034 (banned proxy or VPN), ERR035 (daily international SMS limit) and ERR036 (emoji not supported).
- Arabic: test mode, Sender ID and queue use the same words as the kwtSMS account.

### Fixed
- Hidden grades, and grades in a hidden course, are not sent by SMS. A grade that is shown later does not send an SMS.
- Names in SMS are sent without links and are cut to 30 characters.
- The low balance SMS is sent once, until the balance is back above the limit.
- Bug fixes.

## [1.0.4] - 2026-12-20

### Changed
- Error code ERR037 (HTTPS required).
- Arabic: Sender ID wording matches the kwtSMS portal, including the public sender KWT-SMS.
- The admin pages follow Moodle's light or dark colour mode by themselves (Moodle 5.x Boost colour mode); older Moodle versions keep today's look.
- Tested on Moodle 4.3 to 5.3.
- Small code clean-ups for the latest Moodle coding checks. No change to how the plugin works.

### Fixed
- Decimal credit values from the kwtSMS API are kept (balance, credits charged, SMS log); before, a balance of 0.5 read as 0 and stopped sending. The Moodle upgrade changes the log column.

## [1.0.3] - 2026-11-07

### Added
- Integration name and version sent with requests.

## [1.0.2] - 2026-04-19

### Approved
- 2026-04-20: Plugin approved on the Moodle Plugins Directory and published at https://moodle.org/plugins/local_kwtsms.

### Added
- Automated tests on supported PHP and Moodle versions.

### Changed
- Bug fixes.

## [1.0.1] - 2026-04-19

### Changed
- Admin pages and strings reworked for Moodle Plugins Directory guidelines.
- Bug fixes.

## [1.0.0] - Unreleased

### Added
- Initial release.
- SMS notifications for 7 Moodle events (enrollment, unenrollment, grade, completion, quiz, assignment, new user).
- Admin UI with dashboard, settings, gateway, templates, integrations, logs and help.
- English and Arabic templates.
- Gateway login with balance, sender ID and coverage.
- SMS logs with filtering and CSV export.
- Daily sync and low balance alert.
- Privacy API support.
