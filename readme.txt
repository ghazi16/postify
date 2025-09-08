=== Postify AI ===
Contributors: postify
Requires at least: 6.4
Tested up to: 6.6
Requires PHP: 8.1
Stable tag: 1.35.1
License: GPLv2 or later

== 1.35.0 ==
- Renamed OQS → CQS (Content Quality Score); default publish target now 75 for new installs.
- Added Brand Identity (safe prompt injection) + "Derive from my posts" (local-only).
- Suggestions panel (read-only by default). Smart Fix exists but is OFF by default (one constrained pass).
- Admin progress bar + Live Log Tail (read-only).
- Indonesian robustness retained and strengthened (E-U-S synonyms, density cleanup).
- Yoast & RankMath write-through (OFF by default).
- GSC sitemap autosubmit via manual token (OFF until configured). No misuse of Indexing API.
- Safe Mode master toggle disables all add-ons if needed.
- Inline images per H2 supported (OFF by default) and never block publishing.
