# Optional Bilibili account connection

The site runs without developer credentials. Unconfigured hosts show guest mode. To enable the BiliLite profile session, use an approved website application on the [Bilibili Open Platform](https://open.bilibili.com/) with public profile access (`USER_INFO`).

1. Configure HTTPS and persistent PHP session storage. Register your deployment’s callback domain and use the exact URL ending in `/auth.php`. Keep a single canonical hostname.
2. Set `BILI_CLIENT_ID`, `BILI_CLIENT_SECRET` and `BILI_REDIRECT_URI` on the server. If the host supports a private PHP file, you can put the following in `bililite-settings.php` one directory above the web root instead. Fill in the two empty fields and change the domain on the server only.
3. Visit **Sign In**. Desktop authorization opens a separate tab. Approve access on Bilibili, then return to the original tab. The mobile option returns to BiliLite in the same browser. Complete authorization within ten minutes. A later attempt replaces a pending one.

```php
<?php
defined('BL') or exit;
return [
    'client_id' => '',
    'secret' => '',
    'callback' => 'https://your-domain.example/auth.php'
];
```

If your host cannot store a file above the web root, the loader also recognizes the same guarded PHP file in `app/private.php` on a server configured to execute PHP. Keep secrets, session data, logs, configuration backups and private files out of Git and uploads. If the host cannot protect credentials, leave this feature off. Never share authorization callback URLs, one-time codes or sign-in QR images.

The application checks the returned profile and discards provider access and refresh tokens. It keeps the display name, avatar URL and a hashed identifier in the server session for up to 30 minutes. Sign out ends that local session. Revoke provider access on Bilibili separately. The mobile option is a web flow. It cannot guarantee a native app launch.

## Pair a phone with a computer

When the host has an approved web application, HTTPS, PHP Sodium and a writable private temporary directory outside the document root, the Sign In screen shows a QR code. It contains the ordinary phone sign-in URL. Scan it with the phone camera, choose mobile authorization and approve the profile request. On returning to BiliLite choose **Get pairing code**. Type the code into your own computer's Sign In screen. It expires after three minutes and can be redeemed once. Never send this code to another person.

Only the verified public profile is transferred. Pairing uses an encrypted temporary file. Redeeming, issuing a replacement or signing out on the issuing device removes the outstanding file. Expired records are rejected and cleaned during subsequent issuance. Separate servers need shared session and temporary storage. If pairing is unavailable, use desktop authorization.

## Hosting checks

- Use the existing domain’s htdocs. A nested site folder can leave the root without an index. Check for an old placeholder index page before switching.
- For the classic interface keep JavaScript enabled. An older browser may lack current certificate support, MP4 decoding or support for the official embed.
- Home can show the included catalog even when the host cannot reach Bilibili. Test search, a video and timed comments separately. The public comment feed uses api.bilibili.com or comment.bilibili.com. Video delivery goes directly to the user's browser.
- If a client ID or secret changes, replace it only in the private server configuration.

## Upgrading to the 2010 layout

Back up any site-specific account settings and local media. Extract the InfinityFree archive directly into the domain's existing htdocs folder. The root must contain index.php, testlii.php and Console8.swf alongside app, css, js and vlPlayer. Replace the old scripts and SWF together. Preserve any host-specific account configuration. Reload TestLii. Under Player style choose a year separately for HTML5 and Flash 8 and click Save player styles. Automatic follows the current layout. Site layout controls the page design. Use Switch to Flash only on a compatible legacy installation. No database migration or server build is needed.
