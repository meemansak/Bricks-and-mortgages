# Install on Hostinger

Both packages are published in the [GitHub release](https://github.com/meemansak/Bricks-and-mortgages/releases/tag/v0.2.0). The [live homepage preview](https://meemansak.github.io/Bricks-and-mortgages/) uses the same static files as the HTML package.

## WordPress package

1. Open **WP Admin** for a WordPress staging site in Hostinger. The theme declares WordPress 6.6 or newer. The release was tested locally on WordPress 6.9.4 and PHP 8.3.36. Hostinger selects PHP 8.3 by default for new websites. [Hostinger WordPress setup](https://www.hostinger.com/support/6640339-how-to-add-a-wordpress-website-in-hostinger/) · [Hostinger PHP versions](https://www.hostinger.com/support/1575755-how-to-change-the-php-version-of-your-hostinger-hosting-plan/)
2. Download `bricks-mortgages-preview-0.2.0.zip`. In WordPress, choose **Appearance → Themes → Add New Theme → Upload Theme**, then install and activate the ZIP. [Hostinger WordPress staging](https://www.hostinger.com/support/5720286-how-to-create-a-wordpress-staging-environment-in-hostinger/)
3. Add and publish a page with the slug `first-home-advice` to enable the editable first-home service page and its homepage link. Edit the homepage under **Appearance → Editor → Templates → Front Page**. Header and footer controls are in the Site Editor’s template parts. Set the site language to English (New Zealand) and remove the default sample post on a fresh preview install.
4. On an existing WordPress site, check the front-page assignment, Site Editor overrides, menus and resource links before activating the theme on the primary domain. This package contains the homepage prototype and editable blocks. Content migration and live integrations are separate from theme installation.

## Static HTML package

1. Create or select a Custom PHP/HTML website on Hostinger. For a review, use a temporary domain or subdomain with an empty document root. [Hostinger website setup](https://www.hostinger.com/support/1583214-how-to-add-a-website-in-hostinger/)
2. Download `bricks-mortgages-static-0.2.0.zip`. In **hPanel → Websites → Manage site → File Manager**, upload the archive to that website’s `public_html` and select **Extract here**. Ensure `index.html` and the `theme/` folder sit directly in `public_html`. If an existing site uses that document root, back it up before replacing any files. [Hostinger archive extraction](https://www.hostinger.com/support/1583613-how-to-extract-archives-using-the-file-manager-in-hostinger/)
3. Open the website’s HTTPS URL and check the homepage, mobile menu and asset loading. The package includes the CSS, JavaScript, fonts and images. The demo links lead to the existing public destinations.

The portrait and guide cover are labelled placeholders in both packages. See the release’s `SHA256SUMS.txt` for the archive checksums.
