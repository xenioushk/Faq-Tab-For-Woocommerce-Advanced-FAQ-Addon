## FAQ Tab For WooCommerce - Advanced FAQ Addon

**FAQ Tab For WooCommerce** allows you to convert your FAQ posts into WooCommerce product FAQ items within a minute. You can add an unlimited number of FAQ posts as product FAQ items and, using the drag-drop feature sort them according to you're choice.

Addon comes with Unique Searchable Accordion jQuery Plugin. So that the users can easily find their required content from the FAQ lists. Also, the pagination feature gives the flexibility to quickly present a large no of FAQ items.

![FAQ Tab For WooCommerce - Advanced FAQ Addon](https://xenioushk.github.io/docs-plugins-addon/baf-addon/ftfwc/img/addon_output/demo.png)

In the admin panel, Addon automatically integrates two custom columns(No of FAQs and FAQ Tab Display Status) with each WooCommerce product. This option gives you a quick overview of product FAQ status. you can easily show/hide the FAQ tab using the Quick and Bulk Edit options. You can also do this while adding/editing product information.

Addon also brings an extensive options panel that allows you to configure FAQ tabs according to your needs. You can set FAQ tab order, set TAB title, set Pagination & many more.

[Demo](https://projects.bluewindlab.net/wpplugin/baf/product/woo-single-2/) | [Download](https://bluewindlab.net/portfolio/faq-tab-for-woocommerce-advanced-faq-addon/) | [Documentation](https://xenioushk.github.io/docs-plugins-addon/baf-addon/ftfwc/index.html)

## Addon requirements

You need to install [BWL Advanced FAQ Manager Plugin](https://1.envato.market/baf-wp) to use **FAQ Tab For WooCommerce - Advanced FAQ Addon**. Minimum version **3.0.0** required.

You need at least WordPress version 6.0+ installed for this plugin to work properly. It is strongly recommended that you always use the latest stable version of WordPress to ensure all known bugs and security issues are fixed.

## Technical requirements

- WordPress 6.0 or greater.
- PHP version 8.2 or greater.

## Change log

- [Change log](https://xenioushk.github.io/docs-plugins-addon/baf-addon/ftfwc/index.html#changelog)

## Testing

Install the development dependencies with `composer install` and `npm ci`. Run the PHP checks with:

```bash
composer test:unit
composer lint:php
composer analyse
```

Run JavaScript unit tests with `npm run test:unit:ci`.

WordPress integration tests use a dedicated MySQL database in Docker and a WordPress core checkout. Copy
`.env.testing.example` to `.env.testing`, set `FTFWC_WP_CORE_DIR` to the absolute path of the core checkout, and run:

```bash
docker compose --env-file .env.testing -f compose.integration.yaml up -d --wait wordpress-test-db
composer test:integration
docker compose --env-file .env.testing -f compose.integration.yaml down --volumes --remove-orphans
```

The test configuration only accepts the dedicated `ftfwc_wordpress_tests` database. `.env.testing` is ignored by Git.

GitLab CI runs PHP quality, PHP unit, WordPress integration, and JavaScript unit jobs in the test stage before build
and deployment. These checks are blocking. PHPCS warnings remain visible, while PHPCS errors and PHPStan findings fail
the quality check. CI integration tests use WordPress 7.0 and an isolated database per pipeline.

## Acknowledgement

- [bluewindlab.net](https://bluewindlab.net)
- [BWL Advanced FAQ Manager WordPress plugin](https://1.envato.market/baf-wp)
