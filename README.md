<p align="center">
  <img src=".wordpress-org/banner-772x250.jpg" alt="Bangla Date Display">
</p>

# Bangla Date Display

A WordPress plugin that shows the Bangla, Gregorian and Hijri dates, the time, the day and the season in Bangla. It also adds a Bangla archive calendar, and can show your posts' dates and comment counts in Bangla.

[![WordPress plugin](https://img.shields.io/badge/WordPress.org-bangla--date--display-21759b?logo=wordpress)](https://wordpress.org/plugins/bangla-date-display/)
![Version](https://img.shields.io/badge/version-10.2.1-blue)
![WordPress](https://img.shields.io/badge/WordPress-5.3%2B-21759b)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
![License](https://img.shields.io/badge/license-GPLv2%2B-green)

<p align="center">
  <img src=".wordpress-org/screenshot-1.png" alt="The Bangla Date Display widget" width="330">
  &nbsp;&nbsp;
  <img src=".wordpress-org/screenshot-3.png" alt="The archive calendar in Bangla" width="330">
</p>

## Features

- **Bangla date** from the Bangladesh (revised) or the Indian (West Bengal) calendar.
- **Hijri date** from the Umm al-Qura, tabular or civil calendar. You can shift it by up to 3 days to match the local moon sighting, choose the time of day it changes, and set your own spelling of the month names.
- **Gregorian date, time, day and season**, all in Bangla.
- **Archive calendar** widget and shortcode, in Bangla or English.
- **Your posts in Bangla:** post, page and comment dates and times, and comment counts.
- **Date style:** comma or space between parts, ordinal suffix (১লা, ২রা) and the closing word (খ্রিস্টাব্দ, বঙ্গাব্দ, হিজরি).
- **Works with page caching:** the dates are filled in by the visitor's browser.
- **Live preview** on the settings page, and a **dashboard widget** with today's three dates.
- Nothing is loaded from other sites on your visitors' pages.

## Installation

**From WordPress.org:** in your dashboard go to Plugins > Add New, search for "Bangla Date Display", then install and activate it.

**From this repository:** download the repository as a ZIP file and upload it in Plugins > Add New > Upload Plugin. Or copy the folder to `wp-content/plugins/bangla-date-display/` and activate it.

Then go to **Settings > Bangla Date Display**.

## Usage

### Widgets

In Appearance > Widgets, add:

- **Bangla Date Display:** choose any of the day, time, Gregorian, Hijri and Bangla dates and the season.
- **Ajax Archive Calendar:** the archive calendar, with a title, language and start year.

### Shortcodes

| Shortcode | Shows |
| --- | --- |
| `[bangla_date]` | The Bangla date |
| `[gregorian_date]` | The Gregorian date in Bangla (the old `[english_date]` still works) |
| `[hijri_date]` | The Hijri date in Bangla |
| `[bangla_day]` | The name of the day |
| `[bangla_time]` | The current time |
| `[bangla_season]` | The current season |
| `[ajax_calendar]` | The archive calendar |

`[ajax_calendar]` options:

- `language`: `bn` or `en`. Default `en`.
- `start_year`: the first year in the year list. Default 10 years ago.

```text
[ajax_calendar language="bn" start_year="2020"]
```

In a theme template:

```php
<?php echo do_shortcode( '[bangla_date]' ); ?>
```

<p align="center">
  <img src=".wordpress-org/screenshot-2.png" alt="What each shortcode shows" width="560">
</p>

## Settings

<p align="center">
  <img src=".wordpress-org/screenshot-4.png" alt="The settings page with a live preview" width="760">
</p>

| Setting | What it does |
| --- | --- |
| Language settings | Show post, page and comment dates and times, and comment counts, in Bangla |
| Bangla Calendar | Bangladesh (Pohela Boishakh on 14 April) or India |
| Hijri Calendar | Umm al-Qura (Saudi Arabia), tabular (astronomical) or civil |
| Adjust Hijri Date | Shift the Hijri date from −3 to +3 days |
| Hijri Date Change Time | The time of day the Hijri date changes (default midnight) |
| Hijri Month Names | Your own spelling for each month |
| Date separator | Comma or space |
| More options | Ordinal suffix and the closing word |

The plugin also adds a **dashboard widget** with today's Bangla, Gregorian and Hijri dates:

<p align="center">
  <img src=".wordpress-org/screenshot-5.png" alt="The dashboard widget with today's three dates" width="420">
</p>

## Project structure

```text
bangla-date-display.php     Main plugin file: options, shortcodes, post date filters
ajax-archive-calendar.php   Archive calendar shortcode and its AJAX endpoint
widgets.php                 The two widgets
bddp-admin.php              Settings page and dashboard widget
uninstall.php               Removes the plugin's options when it is deleted
assets/js/date-time.js      Works out the dates and time in the browser
assets/js/calendar.js       Archive calendar
assets/js/admin-preview.js  Live preview on the settings page
assets/css/admin.css        Settings page styles
assets/css/calendar.css     Archive calendar styles
assets/vendor/flatpickr/    Time picker for the settings page (MIT)
.wordpress-org/             Banner, icons and screenshots for WordPress.org
.github/workflows/          Deploy to WordPress.org, and sync readme.txt
```

There is no build step: the files in this repository are the files that run.

## Requirements

- WordPress 5.3 or later (tested up to 7.2)
- PHP 7.4 or later

## Contributing

Bug reports and pull requests are welcome. Please describe the steps to reproduce a problem, and include your WordPress and PHP versions. For help with using the plugin, use the [support forum](https://wordpress.org/support/plugin/bangla-date-display/).

## Changelog

See [readme.txt](readme.txt) for the full history. The latest releases:

**10.2.1**

- Updated screenshots and readme.
- Shorter settings page title.

**10.2.0**

- Your own spelling for the Hijri month names.
- Redesigned settings page with a live preview.
- Dashboard widget with today's Bangla, Gregorian and Hijri dates.
- The time picker (Flatpickr) is now included with the plugin instead of being loaded from another site.

## Credits

- Developer: [ALI IMRAN](https://imran.link/) ([WordPress.org](https://profiles.wordpress.org/imran2w/), [GitHub](https://github.com/imran2w))
- E-mail: imran4dev@gmail.com
- Time picker: [Flatpickr](https://flatpickr.js.org) 4.6.13, MIT License

## License

[GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html)
