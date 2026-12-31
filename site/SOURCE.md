# BiliLite 2027 source notes

This directory contains the deployable source. There is no build step. For
local testing with PHP 8 and cURL run this from the site directory.

    php -S 127.0.0.1:8080 -t .

Visit http://127.0.0.1:8080/index.php in a browser.

## Upstream

The starting tree was [MidLii/MidLii](https://github.com/MidLii/MidLii/tree/d2597b578847f374ea56e919ed603430a11133f4)
at d2597b578847f374ea56e919ed603430a11133f4. The upstream README specifies
personal use. Check permissions with the authors before public distribution.
The included BiliLite logo is adapted from the upstream Vidlii6.png wordmark.
The UI is an adaptation of the supplied reference screens. Brand names,
thumbnails, profile images and videos belong to their respective owners.

| MidLii source | BiliLite source |
| --- | --- |
| src/css/m.css and src/img | css/m.css, selected original icons and stars in img, new responsive overrides in css/lite.css |
| src/_templates/page_structure.php and _layout/header.php | index.php and app/Header.php |
| _pages/Home.php and home_widgets | app/Home.php and app/render.php |
| _pages/Videos.php and Channels.php | app/Browse.php |
| _pages/Watch.php, Community.php and channel layouts | app/Watch.php, app/Community.php and app/Channel.php |
| _layout/player.php, vlPlayer/main19.js, skins/2009HD | app/render.php, js/watch.js, vlPlayer/main19.js, vlPlayer/skins/2009HD |

The original account database, moderation backend, video uploads, conversion
service, view counters and Adobe runtime are omitted. TestLii reuses
the MidLii experiments layout and testlii1.png. Console8.swf is an optional
ActionScript 2 port with MidLii play and toolbar artwork. Its build source
and the separate private LAN companion are in the repository console folder. No upstream
database or administrator configuration should be uploaded.

[Syugen/bilibili-api](https://github.com/Syugen/bilibili-api) informed video
and user lookup. Its license is included. The old Node server has been
replaced by a small PHP adapter. jQuery 3.7.1 is included for VLPlayer under
its MIT license. It is loaded only on classic player pages.

## Data and playback

app/base.php normalizes the catalog, video details, homepage feed and
keyword searches. Browse and Channel use regional rankings, creator search
and profile cards. data.php supplies related videos, public comments,
trending terms and a low-resolution MP4 link to the client. These endpoints
may change. These public requests carry no user credentials. Only a single
public MP4 is accepted for the classic player, subject to the service's
normal delivery checks. The browser requests media directly from the CDN.
If no compatible MP4 is returned or playback fails, the site loads the
[official player](https://player.bilibili.com/) with comments and autoplay
requested off. Some videos need another press of Play.

The 24 bundled catalog entries and their covers are snapshots from public
Bilibili listings. View and like counts are not live on these entries.
Channel rankings reflect the current selection, not comprehensive creator
statistics. Creator profiles use live follower counts when available.

## BiliLite 2027 changes

app/Banner.php uses the channel banner and link structure in MidLii
src/_templates/_layout/banner.php. The seasonal illustration is img/newyear.svg.
css/edition.css adds the theme, banners and profile variants. The interface
preserves the classic header, modules, navigation and HTML5 player.

app/colors.php groups avatar pixels by hue, favoring stronger color and
discounting near-neutral pixels. app/colors.json covers the 24 bundled
profiles. For new profile images, PHP can sample a small JPEG using GD.
js/palette.js can sample the same public image in a browser if the CDN
permits it. Unavailable images fall back to a saved palette or a stable
UID-based color. Legacy browsers without CSS variables get default colors.

app/security.php applies shared request checks and headers. auth.php and
app/account.php implement optional Bilibili web authorization. BiliLite
retrieves the public profile only. See the separate setup guide before
enabling this on a host. The unconfigured upload contains no client keys.

## Video sharing

app/Share.php links to QQ, Qzone and Weibo. js/share.js opens the native
share sheet on supported devices or displays a local WeChat QR code with
the original Bilibili video URL and part. Copy link is available in both
cases. Browser support and each service's login rules may vary.

The QR script is loaded only on demand. js/qrcode.js is qrcode-generator
1.4.4 by Kazuhiko Arase, https://github.com/kazuhikoarase/qrcode-generator
under the MIT license. See QR-LICENSE.txt.

## Timed comments and reduced CPU mode

app/danmu.php reads ordinary public timed text from the Bilibili XML feed.
It keeps only time, display mode, color and message. Fixed numeric content IDs,
response limits, disabled redirects and restricted comment modes keep the
reader bounded. The browser only loads js/danmu.js when requested.
See [XML comment format](https://lxb007981.github.io/bilibili-API-collect/danmaku/danmaku_xml.html).

Low CPU mode omits jQuery, the custom player controls and the profile
canvas fallback. It uses the HTML video element and no scrolling timer.
The original player remains the default. Downloads, authorization and
account permissions are controlled by the provider.

## BitView 2009

BitView source code provided by [AaBb2323](https://github.com/AaBb2323).
The optional layout adapts the masthead, home, listings and watch design
from the supplied BitView archive. The BiliLite wordmark is a new design
based on the original logo. The player uses the 2009BV skin's play artwork
and a resized button sheet in both the HTML5 and Flash 8 players.
The supplied database dumps and backend are excluded.

## BiliLite XL and QuickList

BiliLite XL adapts the layout and proportions of xl/index.htm, xl-base and xl-default from [ftde0/yt2009](https://github.com/ftde0/yt2009/tree/fbc68e401c748603c5107290903421cb8e058386/xl). Its BiliLite branding, PHP menu, focus navigation, data sources and player integration are new. The Apache 2.0 license is in YT2009-LICENSE.txt. No upstream bridge SWFs, network scripts or login handlers are used.

The BitView layout uses the supplied masthead, watch, home_modules and my_quicklist templates and CSS as references. Thanks to [AaBb2323](https://github.com/AaBb2323) for the BitView source. QuickList uses browser storage in both BiliLite layouts. No upstream user database or SQL operations are included.

## BitView 2010

BitView source code provided by [AaBb2323](https://github.com/AaBb2323). The 2010 masthead, home and watch layouts adapt the supplied templates and styles for BiliLite. The HTML5 skin uses the 2010 controls CSS and local images, including the play overlay and a rasterized copy of the vector controls. BiliLite supplies the event bindings. The Flash 8 port embeds scaled artwork from that same skin. The supplied backend, database, remote end-screen scripts and account handling are excluded.

The shared experiments adapt features from [ftde0/yt2009](https://github.com/ftde0/yt2009). See YT2009-LICENSE.txt. The repository includes a feature guide in YT2009.md.

The 2010 toolbar, expander, byline, related videos and homepage grid/list switch adapt the supplied BitView watch and homepage modules. Local sprite sheets watch2010.png, master2010.png and home2010.png come from master_watch5-vfl155666, master-vflHTXKF3 and iyt-vfl105649 respectively. Thanks to [AaBb2323](https://github.com/AaBb2323) for the BitView source. The 2010 thumbs map the source rating threshold to BiliLite's private browser ratings. Public Bilibili statistics remain separate.

## Niconico references for BiliLite 3.7

The Niconico choices are independent BiliLite implementations. They use VLPlayer and the existing Flash 8 media path. No archived SWF, account client or remote executable is bundled. The following are Wayback capture dates.

- [March 31, 2011](https://web.archive.org/web/20110331080157/http://www.nicovideo.jp/swf/player/nicoplayer.swf) · SWF 10, Flex metadata dated March 29.
- [June 19, 2011](https://web.archive.org/web/20110619035812/http://www.nicovideo.jp/swf/player/nicoplayer.swf) · SWF 10, Flex metadata dated June 15.
- [Zero](https://web.archive.org/web/20221112120229/https://www.nicovideo.jp/swf/player_zero/nicoplayer.swf) · SWF 11, captured November 12, 2022.

Both 2011 loaders refer to external resources. The [Harajuku template captured on October 10, 2013](https://web.archive.org/web/20131010150944id_/http://res.nimg.jp/swf/player/nicoplayer_template.swf) supplies the 976 × 504 reference frame, the 674 × 26 transport, and the 288-pixel right pane. Its SHA-256 is `51225bd0375d30e44237b79a6ccca44beed84076d205a22a4112cf0bfcb1e248`. Niconico artwork belongs to its original owners.

The local files in `vlPlayer/skins/nico11` include decoded bitmap symbols. The 50 × 21 cells of `panel.png` follow symbols 541, 543, 545, 588, 590, 592, 548, 550, 552, 568, 564, 572, 576, 628, 641, 555, 560, 595, 599, 580, 584, 663, 520, 522, 500, 502, 504, 606, 608 and 610. The magenta masks render in white. The marquee in `trim.png` uses symbol 702. The Flash build reads the same cells. The original executable and its network services are excluded.

The [Harajuku and Zero screenshots](https://www.itmedia.co.jp/news/articles/1311/27/news127.html) guide the remaining details. Neither the original March and June templates nor the complete Zero UI could be verified. The two classic styles share the recovered layout, with a lighter played segment and an HTML5 hover timestamp in June. Zero's title, controls and playlist are reconstructed. The data, language, local preview, phone layout, and bounded comment pages are BiliLite adaptations. Flash 8 uses a reduced 640 × 400 transport. On the standard desktop page the surrounding HTML supplies the timeline. The console and XL views keep the compact player.

## Trending

The public [Bilibili popular list](https://api.bilibili.com/x/web-interface/popular?pn=1&ps=20) supplies the first 20 entries. The fallback in `app/popular.json` stores selected metadata, short English labels and BiliLite category mappings from December 30, 2026. Its 320 × 180 covers are supplied by Bilibili and the respective creators. This package contains no video streams.

## MikuFans and Bilibili archive layouts

The archive layouts are BiliLite reconstructions. Credit for the period identity, illustrations and artwork in img/era goes to MikuFans, Bilibili and the original artists. The MikuFans wordmark is cropped from a [period screenshot](https://i0.hdslb.com/bfs/article/b9c8eec9cd065ed9712ece4756b70fd7db298a22.jpg). The 2010 logo and template graphics come from the [bilibili.us archive](https://web.archive.org/web/20101001045011/http://bilibili.us/) and the paths in its [stylesheet](https://web.archive.org/web/20101005085015/http://bilibili.us/templets/style/public.css). The later surviving DedeCMS navigation and search sprites approximate the earlier MikuFans template. No archived scripts are loaded. Rights to third-party marks and artwork remain with their owners.

The additional 17 metadata entries in app/eraCatalog.json and their scaled covers come from the Bilibili public popular and ranking lists and their respective uploaders. No video or audio files were added. See [archive notes and source pages](https://github.com/Richie133/Bililite/blob/main/ARCHIVES.md) for the scope of the reconstruction.

## BiliLite 3.9 · TestLii and smart TVs

Upload the extracted site to a PHP 8 host with cURL and zlib. Upload the contents so index.php is directly inside htdocs.
The 19 archived movies are stored individually in vlPlayer/skins/bili/movies.
Flash 10 checks the selected file against its SHA-256 digest before serving it.
The HTML5 controls use separate local assets and
do not need a browser plugin. No video files or user credentials are bundled.

Open `index.php?view=testlii#players`, choose Playback, choose a style in
the matching row, and save. Settings are per browser. To try a TV layout
directly, use `xl.php`. Recognized smart TV browsers open XL automatically
unless the viewer has turned XL off. Low CPU, Basic and older console paths
keep their simpler controls. On a TV, press Down from the video to reach
Fullscreen and playback settings. Back returns to the list.

The asset source is [MikuFan039/BilibiliFlashPlayer](https://github.com/MikuFan039/BilibiliFlashPlayer/tree/f28f70e5102be1169d4bd8760229a0d1b8587763).
The manifest identifies the 19 archived players in PADplayer, play and play_v3.
For the auxiliary libraries see the source archive. The files and
artwork belong to their respective owners. Check distribution rights before
publishing them.

The HTML5 choices in `vlPlayer/skins/bili/builds.json` map builds to their
original filenames and recovered bitmap and vector symbols. The early PAD
controls, Mukio embedded toolbar and FlexLite icons are adapted to VLPlayer.
Six shared presentation families cover the 19 builds. Several releases have
identical recovered controls. Sizes, panel layout, typography, some graphics,
dynamic effects and behavior are reconstructed. The builds do not run ActionScript
in HTML5. This is not a pixel-verified replica of each original application.

Public danmu uses BiliLite's existing public XML lookup, retaining time, mode,
color and font size for text modes 1 through 6. Rendering uses the video clock.
Data is bounded to 2 MiB, 10,000 scanned rows and a 2,400-row timeline sample.
Busy lanes can omit overlays. Advanced scripts and user identifiers are excluded.
Send inserts a local comment for this page until reload, with a 100-entry limit.
It never posts to Bilibili. Public streams and comments depend on upstream
availability. When playback switches to the official iframe, its controls apply.

Flash 8 keeps Console8.swf and the existing prepared FLV or LAN setup.
Flash 10 loads the selected unmodified SWF with the part and content IDs.
The Flash 10 programs depend on retired endpoints, Flex libraries, domain
checks and browser bridges. Local file and danmaku parameters are best effort.
JavaScript bridge access is
disabled. Flash testing belongs on an isolated legacy setup. Missing plugins
trigger HTML5 recovery where browser detection is available. For a stalled
plugin use the HTML5 link or Basic in XL.

### MikuFans 2009

The 950 × 500 PAD1 embed survives in the July 2009 page. Its SWF has not been recovered.
The HTML5 reconstruction uses early PAD controls, timed comments, filtering and local posting.
The Flash 8 version uses BiliLite's compact FLV player and timed text.
Under Automatic, MikuFans selects this reconstruction and Bilibili Autumn selects the June 2010 PAD skin in HTML5.
See [archive notes](https://github.com/Richie133/Bililite/blob/main/ARCHIVES.md#players).
