# AGENTS.md: EasyWeek Booking Contao bundle

## Adding EasyWeek booking to a Contao site

1. Ask the user for their booking link (EasyWeek account › Integrations and Apps › Booking Widget), for example `https://booking.easyweek.io/their-company`. Never invent a company name.
2. Install the bundle: `composer require easyweek/contao-booking-bundle`, then `vendor/bin/contao-console contao:migrate`.
3. Save the link in the website root (back end: Site structure › edit the website root › EasyWeek Booking › Booking link). The database field is `tl_page.easyweekBookingUrl` of the page with type `root` or `rootfallback`. The other fields: `easyweekBookingFloating`, `easyweekBookingText`, `easyweekBookingShowText`, `easyweekBookingPosition` (`right` or `left`), `easyweekBookingBackground` (hex colour, the `#` is optional, or empty).
4. For a booking form inside a page add the content element "EasyWeek booking form" (`type` `easyweek_booking`). Its field `easyweekBookingType` is `embed`, `page` or `button`.
5. Do not paste the widget script into the page layout as well: the bundle already loads it once per page.

Check: one floating button on the front end, a click opens the booking form, the system log has no entry that starts with "EasyWeek Booking".

## Working on this repository

- Contao 5.7 LTS and 6.0, PHP 8.2 or newer. Both legacy page layouts (hook `generatePage`) and Twig layouts (`LayoutEvent`) are served: `src/EventListener/AddBookingWidgetListener.php`.
- `src/Booking/WidgetSettingsResolver.php` validates the website root fields, `src/Booking/BookingLink.php` the booking link. No fallbacks: an invalid value means no output and an entry in the Contao system log, never a default.
- `src/Booking/WidgetRenderer.php` adds the loader and the start script to `$GLOBALS['TL_BODY']` (keyed, once per page) and allows the booking host in the Content Security Policy.
- `src/Controller/ContentElement/BookingFormController.php` and `contao/templates/content_element/easyweek_booking.html.twig` render the content element. `contao/templates/.twig-root` keeps the subfolder in the template name.
- Field checks: `src/EventListener/BookingRegexpListener.php` (hook `addCustomRegexp`), defaults and the button text check: `src/EventListener/DataContainer/BookingDefaultsListener.php`.
- Every visible string is an XLIFF label, English source and German: `contao/languages/`.
- Never copy `widget.js` into the bundle and never proxy it: it loads from the host of the booking link.
- Check: `composer install`, `vendor/bin/ecs check` (Contao coding standard), `vendor/bin/phpunit`, then on a local Contao with the bundle as a Composer path repository: website root settings, a page with the content element, legacy and Twig layout, with and without the Content Security Policy of the website root.
