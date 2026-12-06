# Usertick for Matomo

## Description

Usertick shows short website surveys on your site, such as an NPS question or "Was this page helpful?", and collects every answer in one place. This plugin adds a **Usertick** tag to Matomo Tag Manager, so you add Usertick to your site from the container you already publish, without editing the site's code.

1. In Usertick, go to **Settings → Sites** and open **Install code**. Copy the site ID, or the whole install code.
2. In Matomo, open your container in Tag Manager and select **Create New Tag**, then **Usertick**.
3. Paste the site ID or the install code. The tag keeps the site ID.
4. Attach a **Pageview** trigger, then create a version and publish it.

Which survey shows on which page, and when, is set in Usertick, so a new survey doesn't need a new container version.

On the pages it fires on, the tag adds one asynchronous script, `https://cdn.usertick.com/s/<site ID>.js`, the same file as Usertick's install code. The plugin adds no database table and no tracker code, and Matomo sends nothing to Usertick. You need a Usertick account; the [installation guide](https://docs.usertick.com/installation?platform=matomo) has the details.

## Develop

- `Usertick.php`: the plugin. Tag Manager finds the tag in `Template/Tag/` of every active plugin.
- `Template/Tag/UsertickTag.php`: the tag, in the Analytics category, with one parameter, the site ID (required; the site ID, the whole install code or a variable).
- `Template/Tag/UsertickTag.web.js`: on fire, adds the site's Usertick file, async, with the ID in lower case, unless the page already loads Usertick.
- `SiteId.php`: reads the site ID from the site ID or the install code.

```sh
node --test tests/tag.test.mjs
docker run --rm -v "$PWD:/app" -w /app php:8.3-cli php tests/SiteIdTest.php
```

Releases: raise `version` in `plugin.json` and add the entry to `CHANGELOG.md`, then push a tag; the Matomo Marketplace publishes the version in `plugin.json` once it has reviewed it.

## License

GPL-3.0-or-later.
