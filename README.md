# BiliLite

A lightweight PHP front end for Bilibili on older computers, based on the classic VidLii layout. Includes a low-CPU player, timed comments (弹幕), dark mode, creator colors and a small offline browsing catalog.

![Classic player showing timed comments and a timestamped list](screenshots/danmu.png)

## BiliLite 3.9

**TestLii → Player style & playback** restores the 19 Bilibili builds from 2010–2019 and adds **MikuFans 2009 · PAD1** for HTML5 and Flash 8. Choose the playback mode and its matching style, then select **Save player styles**. The player works independently of the site layout. Automatic uses MikuFans on the 2009 MikuFans layout and the June 2010 PAD skin on Bilibili Autumn in HTML5.

![MikuFans PAD1 reconstruction with sample timed comments](screenshots/mikufans-player.jpg)

The 2009 SWF is missing. This reconstruction uses the archived embed dimensions and early PAD controls. HTML5 is recommended. Flash 8 requires compatible FLV media. Flash 10 offers the 19 historical SWFs for preservation. Old dependencies and retired services can prevent them from playing. [Details and sources](ARCHIVES.md#players).

## BiliLite 3.8

Open **TestLii → Site layout** for **MikuFans 2009** or **Bilibili 2010 Autumn**. Both have their own homepage, search, categories, watch pages, ranking, member spaces and directories. Change the layout again in TestLii. [Archive research, historical references and differences](ARCHIVES.md).

| MikuFans 2009 | Bilibili 2010 Autumn |
| --- | --- |
| ![MikuFans homepage](screenshots/mikuhome.jpg) | ![Bilibili autumn homepage](screenshots/bili10home.jpg) |
| ![MikuFans watch page](screenshots/mikuwatch.jpg) | ![Bilibili autumn watch page](screenshots/bili10watch.jpg) |

## BiliLite 3.7

Select **Trending** next to Recommendations on the Classic, BitView 2009 or BitView 2010 home page. It follows Bilibili’s popular ranking. **More trending** cycles through the results. By default, recommendations favor new popular uploads across categories and adapt to local playback history. TestLii’s manual sort options still apply.

The page starts with a saved selection from December 30, 2026. A same-origin request refreshes the default selection and Trending. Successful responses can be cached privately for 15 minutes. Low CPU mode waits until you select a tab. Watch history is never included in the request.

![Trending in Classic](screenshots/trending.jpg)

My Library now uses one centered icon strip across light and dark themes.

**TestLii → Player style** offers Niconico March 31, 2011, June 19, 2011 and Zero. Pick separate HTML5 and Flash 8 styles and save. The two 2011 choices use recovered Niconico button artwork and a 976 × 504 desktop frame. June adds a target time above the HTML5 seek bar and a lighter progress indicator. Zero adds a blue seek bar, a title strip and a playlist. These are recreations. See the [archive notes](site/SOURCE.md#niconico-references-for-bililite-37).

![June Niconico controls and sampled Bilibili danmu on the dark 2010 page](screenshots/nico-june.jpg)

[March](screenshots/nico-march.jpg) · [Zero](screenshots/nico-zero.jpg) · [Flash in Ruffle](screenshots/nico-flash.png) · [Player settings](screenshots/testlii-36.jpg)

- On a standard HTML5 watch page, click the speech bubble in Niconico or **DM** in BitView 2010. Choose **Fixed**, **Scrolling** or **List only** below the player. The TestLii preference applies before playback. Niconico's **NG** filter hides matching text for this page. Use the command field for options such as `ue red` or `shita small`. **コメント** or **Preview** shows a private test message. Click a timestamp to seek. Choosing another page pauses auto-scroll. The list moves below the picture on phones.
- With a compatible FLV, choose **Show danmu** beside or below the Flash movie. This reloads the clip with a sample of up to 60 timed comments. Niconico adds a scrolling option and an in-player speech bubble once the sample is loaded. The Flash preview field is local. In March and June, type a term and click **NG** to hide matching text in the overlay. An empty term clears the filter. Flash 8 enlarges the picture within its frame. BitView 2010 Flash uses fixed text. Public comments depend on Bilibili availability.
- XL search supports keywords, video IDs and Bilibili video links with part numbers. It tries two public search endpoints, then offers catalog matches or a retry link.
- The [2009](screenshots/dark-2009.jpg) and [2010](screenshots/dark-2010.jpg) mastheads adapt to dark mode. The 2010 play button also keeps the poster visible.

![XL search results](screenshots/xl-search.jpg)

## BitView 2010 and recommendations

Open **TestLii → Player style**. Choose **BitView 2009** or **BitView 2010** separately for HTML5 and Flash 8, then select **Save player styles**. A saved year stays in effect when you switch between Classic, BitView 2009 and BitView 2010. Choose **Automatic** for either player to make it follow the layout again. These settings last 90 days in this browser.

![Independent HTML5 and Flash 8 choices](screenshots/player-styles.jpg)

**Switch to Flash** selects the playback engine separately. Flash needs a compatible FLV and a legacy environment. See the [PC companion guide](console/README.md). Low CPU and Basic modes keep native controls. Public embeds, the TV HTML5 interface and the official Bilibili player have their own controls.

Choose **Switch to BitView 2010** for the 960-pixel page, Spotlight column, grid/list switch and watch toolbar. **Like** and **Dislike** record private votes in this browser. Click the selected thumb again to clear it. Existing ratings of 3–5 stars show as Like and 1–2 stars as Dislike. New votes map to five or one star in the other layouts. The Bilibili likes link shows the upstream count and opens the original video. BiliLite has no public dislike count.

Play a video using the local HTML5 player, then return to Home. Recommendations use viewing activity on this device without signing in. Use the arrow keys and Enter to choose search suggestions. In **TestLii → yt2009 experiments** you can pause learning, clear recommendations or choose online suggestions. [Feature coverage and limitations](YT2009.md) explains the three desktop layouts and their shared options.

Thanks to [AaBb2323](https://github.com/AaBb2323) for providing the BitView source code and [ftde0](https://github.com/ftde0/yt2009) for yt2009.

![2010 homepage with personalized picks](screenshots/bitview-2010.jpg)
![2010 watch page and HTML5 controls](screenshots/player-2010.jpg)
[2009 controls on the 2010 page](screenshots/2010-player-2009.jpg) · [2010 controls on Classic](screenshots/classic-player-2010.jpg)

![2010 Flash 8 port playing a test clip in Ruffle](screenshots/flash-2010.png)

[Search suggestions](screenshots/suggestions-2010.jpg) · [TestLii settings](screenshots/labs-2010.jpg) · [Classic picks](screenshots/recommended-classic.jpg) · [2009 picks](screenshots/recommended-2009.jpg)

## QuickList

Click **+** on a thumbnail. Both Classic and BitView show the same QuickList in this browser, separate from Watch Later. Open QuickList to reorder up to 100 entries, sort by title, copy selections to Favorites, remove entries or use **Play all**. The watch sidebar also has Previous and Next. Automatic advance depends on the local HTML5 player receiving the video end event. Official frames and Flash need manual navigation. Browsers can require a click to start playback.

![QuickList in the classic layout](screenshots/quicklist-classic.png)
![BitView queue management](screenshots/quicklist-bitview.png)

## BiliLite XL

Choose **TestLii → Switch to BiliLite XL** to make the TV layout your default. It uses the layout from [ftde0/yt2009](https://github.com/ftde0/yt2009) with BiliLite colors, five items per page, search and remote navigation. Flash 8 and HTML5 remain independent player settings.

![TV browser](screenshots/xl.jpg)

## Link previews and older browsers

[Share card setup](SHARE-PAGES.md) covers the optional static pages for Discord. They are prepared separately from the InfinityFree ZIP. [Account setup](SETUP.md) covers Bilibili authorization and phone pairing.

Chrome 6 uses a native basic player. IE 1–4 and Firefox 1.5–2 receive a simple HTML catalog and media links. The [PC companion](console/README.md) can provide WebM over a trusted LAN. These modes cannot add TLS or codecs to an old browser. Tests used Chromium with legacy browser identifiers, a local clip and an older Chromium 64 build. Physical consoles and the original IE, Firefox and Chrome 6 binaries were unavailable.

![Basic player with the salt video thumbnail](screenshots/basic-player.jpg)

## BitView 2009

Open **TestLii → Switch to BitView 2009** for the BiliLite wordmark, 2009 header and video lists. Choose **Restore classic layout** to switch back. Each browser remembers its layout and player separately for 90 days.

![BitView 2009 home page](screenshots/bitview-home.jpg)
![TestLii layout and player settings](screenshots/testlii.png)

Choose **Switch to Flash** to use the selected Flash 8 controls with compatible FLV files. This screenshot shows the SWF in an emulator.

![BiliLite Flash 8 start screen with the BitView skin](screenshots/bitview-flash.png)

## TestLii, console mode and embedding

Open **TestLii** in the footer or visit `testlii.php`. Switch between Flash and HTML5, or try the compact header. HTML5 is the default. The [PS3 and Wii guide](console/README.md) explains the console layout, optional PC companion and Flash 8 limitations.

Open a video and choose **Share → Embed**. Choose BiliLite or Bilibili, then **Copy code**. The iframe keeps the selected part. The BiliLite player waits for a click before making a media request. It uses no account session or watch history. The official option is preselected on bililite.gt.tc because [InfinityFree browser checks](https://forum.infinityfree.com/t/browser-security-system-features-and-limitations/49353) can block third-party frames.

Only `embed.php` permits external framing. The opt-in Flash container restricts framing to the same origin. Account and browsing pages deny framing. The PHP entry points reject ambiguous request parameters. Data lookups require the site AJAX header. Login checks include callback directory, POST origin when present, form token and single-use state. These checks are not a complete security audit.

## Watch with danmu

1. Open a watch page. Set **Danmu** below the video to **Scrolling**, **Fixed** or **List only**. The default is Off. To load comments automatically, save your preferred mode in TestLii under Timed comments.
2. Click a comment in the list to jump to its timestamp. **Current time** takes the list back to the current position. Use **Danmu list** to hide the panel.
3. Choose **Off** to clear the overlay and stop drawing. Use Bilibili to post a comment.

The classic player draws up to seven comments at once. It follows video time through pauses, buffering and seeks. Reduced-motion browsers get fixed text. The list shows a bounded sample of public comments for the selected video part. Some videos have no public comment feed. The official embedded player controls its own overlays.

## Older PCs

Click **Low CPU** beside the search box on an Atom, Celeron or Pentium Gold system. The page reloads and remembers the choice in a cookie. Try **List only** on particularly slow hardware. The separate **Text only** setting hides thumbnails.

| Watch feature | Classic | Low CPU |
| --- | --- | --- |
| Player | VidLii 2009HD controls | Browser video controls |
| Overlay | Scrolling or fixed | Fixed |
| Comments on screen | Up to 7 | Up to 2 |
| Comments loaded on demand | Up to 2,400 | Up to 600 |
| List rows per page | 24 | 12 |
| Background related-video lookup | Yes | No |

Both players request a low-resolution MP4 on play. A browser with working HTTPS, cookies, JavaScript and H.264/AAC playback is recommended. If Bilibili declines direct playback the page tries its official embed. The embed can require a newer browser and a second click. On devices that use system fullscreen for video, the browser may hide HTML overlays.

![Low CPU mode with fixed comments and native controls](screenshots/low-cpu.png)

## Install on InfinityFree

Download the repository ZIP and extract it locally. Back up your existing site, then upload the **contents of `site/`** into the domain’s existing `htdocs`. Check that `htdocs/index.php` and `htdocs/app/` exist directly there. Keep the case of `vlPlayer`. Leave screenshots, readme files, tests and your Git metadata out of the web root. Use PHP 8 with cURL and outbound HTTPS. GD is optional for sampling live profile images. No database, Node or build step is needed.

For a local preview, run these commands in the repository root.

```sh
php tests/check.php
php -S 127.0.0.1:8080 -t site
```

Open [the local homepage](http://127.0.0.1:8080/). The built-in server is for development. A single worker can queue concurrent API requests.

## Accounts and sharing

Phone pairing and desktop profile authorization use an approved Bilibili web application. See [account setup](SETUP.md). Never commit credentials. Public likes, posting and following take place on Bilibili. The private star ratings, history, saved channels and favorites use browser storage and remain on a shared device after logout.

Share an original video link through QQ, WeChat, Qzone or Weibo. WeChat QR codes are generated locally. On a supported phone, choose an installed app from the share sheet.

## Test notes

In clean local browser sessions at 1024 × 768, Low CPU mode reduced homepage JavaScript from about 125 KB to 13 KB and the number of HTML elements from 634 to 436. These figures measure page weight and structure. CPU usage and playback depend on the machine and its decoder.

Navigation, saved preferences and QR generation were checked in Chromium 64. Its Linux build lacked MP4 support. Both players, public timed comments and timestamp seeking were checked with the PC troubleshooting video in Chromium 92. Physical Atom, Celeron and Pentium Gold machines were unavailable. Login tests used a simulated provider.

## More screenshots

![Console catalog](screenshots/console.png)
![TestLii on a console-sized screen](screenshots/console-settings.png)
![MidLii-style Flash 8 controls in an emulator with a test pattern](screenshots/flash.png)


![Home and the New Year banner](screenshots/home.jpg)
![Videos in dark mode](screenshots/videos.jpg)
![A creator channel with avatar colors](screenshots/channel.png)

<img src="screenshots/mobile.png" alt="Mobile layout in Low CPU mode" width="350">

## Credits and limitations

Thanks to [AaBb2323](https://github.com/AaBb2323) for providing the BitView source code.

BiliLite is independent of Bilibili and VidLii. See [source notes](site/SOURCE.md) for the MidLii, Syugen, jQuery and QR generator credits. MidLii describes the project as intended for personal use. The upstream projects and creators retain the rights to their work. Public endpoints can change, require login or vary by region. BiliLite distributes no videos.
