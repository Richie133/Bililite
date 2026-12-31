# MikuFans 2009 and Bilibili 2010

Open **TestLii → Site layout**. Select **Switch to MikuFans 2009** or **Switch to Bilibili 2010**. Choose **Restore classic layout** in the active section to undo it. The preference lasts up to 90 days in that browser. Choosing a desktop layout exits XL. The console and minimal legacy renderers have their own templates.

The two layouts open in Chinese unless the viewer already chose a language. The English link translates navigation and key controls. Some archive graphics contain Chinese lettering, some BiliLite settings retain English labels, and video titles use available metadata. The desktop reference sizes are 960 and 980 CSS pixels. Narrow screens reflow. Player skins, playback quality, dark mode, text only and local lists stay independent.

## What survived

| Reference | What it supplied |
| --- | --- |
| [MikuFans homepage, July 14, 2009](https://web.archive.org/web/20090714202042/http://mikufans.cn/) | DedeCMS header, four utility links, tag search, 700px left column, seven rows of five thumbnails, interaction center, recent uploads and links |
| [Animation, August 8](https://web.archive.org/web/20090808110735/http://mikufans.cn/html/anime/list_1_1.html) and [AV1, July 15](https://web.archive.org/web/20090715080555/http://mikufans.cn/html/anime/2009/0624/1.html) | List metadata, watch page hierarchy, uploader, voting and discussion |
| [Member login](https://web.archive.org/web/20090715121128/http://mikufans.cn/member/), [space](https://web.archive.org/web/20090720232922/http://mikufans.cn/member/index.php?uid=5557190), [tags](https://web.archive.org/web/20090715121134/http://mikufans.cn/tags.php), [site map](https://web.archive.org/web/20090715121022/http://mikufans.cn/data/sitemap.html) and [RSS](https://web.archive.org/web/20090715121018/http://mikufans.cn/data/rssmap.html) | Member navigation, category and directory structure |
| [MikuFans screenshot](https://i0.hdslb.com/bfs/article/b9c8eec9cd065ed9712ece4756b70fd7db298a22.jpg) and [historical overview](https://www.uzkk.net/p/5378/) | A later MikuFans masthead, illustrated logo, gray navigation and search reference. The July stylesheet and original logo file could not be recovered. |
| [Bilibili, January 24, 2010](https://web.archive.org/web/20100124090110/http://bilibili.us/) and [October 1, 2010](https://web.archive.org/web/20101001045011/http://bilibili.us/) | The site changed during 2010. The autumn version has the most complete artwork and CSS in the captures reviewed. |
| [October CSS](https://web.archive.org/web/20101005085015/http://bilibili.us/templets/style/public.css), [Animation](https://web.archive.org/web/20101002131108/http://bilibili.us/video/douga/list_1_1.html), [watch](https://web.archive.org/web/20100927131814/http://bilibili.us/video/av27857/), [ranking](https://web.archive.org/web/20101005091453/http://bilibili.us/ranking) | Header offsets and images, 720/250px columns, four highlighted videos, five-column sections, ranked sidebar, illustrated watch heading, uploader panel, category cards and ranking table |
| [Member space](https://web.archive.org/web/20100304184617/http://bilibili.us/member/index.php?uid=%87%E5%B0%A2%D0), [guestbook](https://web.archive.org/web/20100127050135/http://bilibili.us/plus/guestbook.php), [links](https://web.archive.org/web/20100523154342/http://bilibili.us/plus/flink.php), [playlist](https://web.archive.org/web/20101210035022/http://bilibili.us/mylist.html), [wallpapers](https://web.archive.org/web/20101226080610/http://bilibili.us/bizhi.html) | Secondary page references from other months of 2010 |

## Adaptations

This is a working layout reconstruction. No complete historical database or pixel comparison for every page is available. The 2009 grid is divided into recommendations and recent submissions. The 2010 artwork uses files preserved in October and November. Modern metadata replaces historical counts and comments. Rankings use the selected upload window and total views in the local catalog, falling back to the newest catalog date when necessary. The 2010 sidebar and first row use BiliLite popular and personalized data. Series and collections group catalog items. The Hall of Fame lists current creators.

Site map links reach the additional pages. The external forum becomes a directory of video discussions, the guestbook links to public project issues, the poll saves one local choice, and news explains the reconstruction. MyList uses QuickList. Wallpaper downloads offer surviving header art. RSS readers use rss.php with optional c=1, 3, 4 or 5. Configure publicRoot() in site/app/previews.php for a different installation. A hosting provider's browser verification can block feed readers.

Official Bilibili services handle account creation, recovery, following and comments. Sign-in still requires the existing app configuration. Personal posts, moderation records, old private account screens, administrative pages, trackers, obsolete plug-ins and original live services are excluded. The screenshots use offline catalog data. Playback, authentication and live updates depend on Bilibili and the installed configuration.

## Local checks

Run php tests/check.php and python tests/eras.py from the project root with PHP, Playwright and Chromium installed. PHP and CHROME can specify executable paths. The latter starts a loopback server with upstream requests disabled and exercises both layouts, form switching, the return to Classic, desktop/mobile navigation, language, theme, votes, embed controls, and five XML feeds.

## Players

The [July 2009 MikuFans watch page](https://web.archive.org/web/20090715080555/http://mikufans.cn/html/anime/2009/0624/1.html) embeds PAD1.swf with vid=21881811 at 950 × 500. We could not recover this SWF. Its BiliLite player is a reconstruction using early PAD symbols, a silver and teal toolbar and a timed comments panel. The Flash 8 version adapts BiliLite's compact 640 × 400 FLV transport.

The [October 2010 PADplayer.swf](https://web.archive.org/web/20101005090912id_/http://bilibili.us/PADplayer.swf) matches PADplayer_20100601.swf from [MikuFan039's archive](https://github.com/MikuFan039/BilibiliFlashPlayer). Both have SHA-256 92a2aedb956fbfd595b68907305671adb655868b141e61ba5628346b5afa990c. The HTML5 versions use recovered artwork with reconstructed controls. The Flash 10 menu serves the archived movies themselves. Auxiliary libraries are available upstream.

Run python tests/archive_players.py with FFmpeg, Playwright, PHP and Chromium installed. The test exercises the 20 HTML5 options using a local clip and sample comments, verifies Flash 10 responses by digest, and checks the Flash 8 selection and missing-plugin recovery.
