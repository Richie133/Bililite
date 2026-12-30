# BiliLite link previews

The share pages are prepared in `docs/`. Publishing is off. The InfinityFree upload works independently.

## Why the original link can appear as plain text

The free host can give a crawler a [JavaScript browser check](https://forum.infinityfree.com/t/browser-security-system-features-and-limitations/49353) before the request reaches PHP. The new PHP pages include Open Graph and large image metadata for hosts that serve the page to bots. The original InfinityFree URL can still fail to show a card. Discord also needs link previews enabled in the client and Embed Links permission in the channel.

## Optional setup for public cards

1. In Richie133/Bililite, go to **Settings → Pages**. Under **Build and deployment**, choose **Deploy from a branch**. Select **main** and **/docs**, then **Save**. See [GitHub’s guide](https://docs.github.com/en/pages/getting-started-with-github-pages/configuring-a-publishing-source-for-your-github-pages-site). Keep the source and site directories outside the publishing root.
2. After publishing finishes, open `https://richie133.github.io/Bililite/` and `https://richie133.github.io/Bililite/BV1wFZ8YBEt4.html`. Verify that the covers appear and the buttons open the right BiliLite pages. If GitHub gives a different address, update cardRoot() in `site/app/previews.php`, regenerate the pages and upload docs again.
3. Share the new URL in Discord without surrounding angle brackets. Use a fresh message. A cached preview may not refresh immediately.
4. After verification, set the server environment variable `BILI_SHARE_PAGES=1` or change the final `false` in sharePagesReady() in the uploaded `app/previews.php` to `true`. The footer will show **Share BiliLite**. The watch page will offer **Copy preview link** for the 24 catalog videos, part 1. Other videos and later parts use their exact BiliLite watch links. **Copy link** still copies the original Bilibili link.

Static pages contain no sessions, credentials or server code. They provide a thumbnail, title and link. Discord decides which fields to display. Inline video playback in Discord is not guaranteed.

## Embed on websites

Open a video and use **Share → Embed**. Choose the Bilibili option on InfinityFree, then paste the iframe into a site that permits third-party frames. The BiliLite option requires a PHP host that allows its player to be framed and serves requests without a browser challenge. Ordinary watch, login and account pages keep their frame protections.

## Rebuilding

Run `php tools/cards.php` from the source root after updating the catalog. The generator reads the public catalog, the covers and the home preview. It uses publicRoot() and cardRoot() in `site/app/previews.php`. Check the generated files before publishing.
