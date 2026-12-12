=== Bangla Date Display ===
Contributors: imran2w
Donate link: https://imran.link/
Tags: bangla, bangla date, bangla calendar, hijri date, archive calendar
Requires at least: 5.3
Tested up to: 7.2
Stable tag: 10.2.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show Bangla, Gregorian and Hijri dates, time, day and season in Bangla, plus an archive calendar, with widgets and shortcodes.

== Description ==

Bangla Date Display shows today's date from the Bangla calendar (Bangladesh or India), the Gregorian date and the Hijri date, the time, the name of the day and the current season, all in Bangla. It also adds an archive calendar in Bangla or English, and can show your posts' dates, times and comment counts in Bangla.

The dates are worked out in the visitor's browser, so they stay correct on sites that use page caching.

= Features =

* **Bangla date:** the Bangladesh calendar (revised) or the Indian (West Bengal) calendar.
* **Hijri date:** Umm al-Qura (Saudi Arabia), tabular (astronomical) or civil calendar. Move it by up to 3 days to match the local moon sighting, choose the time of day it changes, and use your own spelling of the month names.
* **Gregorian date** in Bangla.
* **Time, day and season** in Bangla.
* **Archive calendar** widget and shortcode, in Bangla or English, to browse posts by date.
* **Your posts in Bangla:** show post, page and comment dates and times, and comment counts, in Bangla.
* **Date style:** comma or space between parts, ordinal suffix (১লা, ২রা) and the last word (খ্রিস্টাব্দ, বঙ্গাব্দ, হিজরি).
* **Live preview** on the settings page, and a dashboard widget with today's three dates.
* Nothing is loaded from other sites on your visitors' pages.

= Shortcodes =

* `[bangla_date]` – the Bangla date.
* `[gregorian_date]` – the Gregorian date in Bangla. The old `[english_date]` still works.
* `[hijri_date]` – the Hijri date in Bangla.
* `[bangla_day]` – the name of the day.
* `[bangla_time]` – the current time.
* `[bangla_season]` – the current season.
* `[ajax_calendar]` – the archive calendar. Options: `language` (`bn` or `en`, default `en`) and `start_year` (the first year in the list, default 10 years ago). Example: `[ajax_calendar language="bn" start_year="2020"]`

In a theme template, use `do_shortcode()`, for example: `<?php echo do_shortcode( '[bangla_date]' ); ?>`

= Widgets =

* **Bangla Date Display** – choose any of the day, time, Gregorian, Hijri and Bangla dates and the season.
* **Ajax Archive Calendar** – the archive calendar, with a title, language and start year.

= Credits =

* Developer: [ALI IMRAN](https://imran.link/)
* E-mail: imran4dev@gmail.com
* Time picker on the settings page: [Flatpickr](https://flatpickr.js.org) 4.6.13 (MIT License), included with the plugin.

== Installation ==

1. In your dashboard go to Plugins > Add New, search for "Bangla Date Display", then install and activate it.
2. Go to Settings > Bangla Date Display to choose the calendars and the date style.
3. Add the widgets in Appearance > Widgets, or use the shortcodes.

== Frequently Asked Questions ==

= The Hijri date is a day off. =

The start of a Hijri month depends on the moon being sighted, which differs between countries. In Settings > Bangla Date Display, use "Adjust Hijri Date" to move it by up to 3 days.

= Which Bangla calendar should I choose? =

"Bangladesh" follows the revised calendar used in Bangladesh, where Pohela Boishakh is always 14 April. "India" follows the calendar used in West Bengal.

= Will the date be wrong on a cached page? =

No. The dates and time are filled in by the visitor's browser, so a cached page still shows today's date.

= How do I show my posts' dates in Bangla? =

In Settings > Bangla Date Display, tick "Show post/page/comment's date and time in Bangla language". The comment count has its own tick box.

== Screenshots ==

1. The Bangla Date Display widget: day and time, Gregorian, Hijri and Bangla dates, and the season.
2. What each shortcode shows.
3. The archive calendar in Bangla. Days with posts are links.
4. Settings > Bangla Date Display, with the live preview.
5. The dashboard widget with today's three dates.

== Changelog ==

= 10.2.0 =
* Added option to set custom Hijri month names (your preferred spelling).
* Redesigned settings page with a live preview of the dates.
* Added a dashboard widget showing today's Bangla, Gregorian and Hijri dates.
* The time picker (Flatpickr) is now included with the plugin instead of being loaded from another site.

= 10.1.0 =
* Added option for Hijri date roll over time.
* Ongoing improvements.

= 10.0.0 =
* Core features are rewritten in JS instead of PHP.
* Will work properly on Cache-enabled sites.
* Both Bangladesh and Indian calendar support.
* Redesigned Archive Calendar Widget.
* Optimized for improved performance.
* Fixed security issues.
* Compatible with WP 7.0

= 1.0 - 9.4 =
* Many changes and improvements.
