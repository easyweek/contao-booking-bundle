# Contao extension directory: EasyWeek Booking

How the bundle gets into the Contao Manager search and onto https://extensions.contao.org. Source: https://docs.contao.org/5.x/dev/guides/publishing-bundles/ and https://github.com/contao/package-metadata.

## Listing

1. The package `easyweek/contao-booking-bundle` is public on Packagist, type `contao-bundle`, with a version tag and the Contao Manager Plugin in `extra.contao-manager-plugin`. The indexer picks it up within 30 minutes.
2. The catalog shows `homepage` from `composer.json` (https://easyweek.io/business) as the Homepage button, plus the support links.
3. Title, description in English and German, keywords and the logo come from a pull request to https://github.com/contao/package-metadata with the files of `catalog/package-metadata/meta/easyweek/contao-booking-bundle/` (`en.yml`, `de.yml`, `logo.svg`). The pull request is checked by a linter (YAML, spelling) and merged by the Contao review team.

No fee, no contract, no review of the code by Contao.

## Texts

The descriptions are the files `en.yml` and `de.yml`. The repository description on GitHub:

Contao bundle for EasyWeek online booking: a floating Book now button on every page and a content element with the booking form. Contao 5.7 and 6.0.
