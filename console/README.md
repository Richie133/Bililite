# BiliLite on PS3 and Wii

Open `console.php` in the console browser. The front page also detects common PLAYSTATION 3 and Nintendo Wii user agents. Use Videos, Next, Search, Parts and Danmu without site JavaScript. Phone QR uses JavaScript and prints the original link as a fallback. Try MP4 depends on device support and the video provider.

**TestLii → Switch to Flash** saves the preference on that browser for 90 days. Use **Switch to HTML5** to undo it. The compact header experiment applies to the regular website. Cookies must be enabled.

In **TestLii → Player style**, select a BitView or Niconico style for **Flash 8**, then click **Save player styles**. Select **Switch to Flash** to enable playback. The console header can change independently. **Automatic** follows the layout. The same SWF includes both skins. Thanks to [AaBb2323](https://github.com/AaBb2323) for providing the BitView source code.

With BitView 2010 or Niconico, **Show danmu** below the movie loads up to 60 short public comments and restarts playback. Niconico offers fixed or scrolling text. After loading the sample, **DM ON/OFF** toggles it within the movie. Low CPU mode keeps comments fixed. Character display depends on the device fonts.

The experimental ActionScript 2 player supports the MidLii 2009HD controls, both BitView designs and three Niconico recreations. The 2010 Flash skin includes the source artwork, a turquoise full-width seek bar, volume slider and restart control. Browser-only pop-out and theater controls stay in HTML5. It has play, pause, restart, seek and mute. It uses a same-origin FLV and never takes a URL from the user. Seeking depends on buffered content and duration metadata. Danmu is a separate list in console mode. The public iframe always uses HTML5.

[Adobe retired Flash](https://www.adobe.com/products/flashplayer/end-of-life.html). The archive installer is not included. Avoid installing old plugins on a PC. Use an isolated console setup. The [Wii Internet Channel supports up to Flash 8](https://en-americas-support.nintendo.com/app/answers/detail/a_id/2621). Browser, firmware, TLS and hosting restrictions can still prevent playback.

## Private PC companion

For a trusted private network only. The console connects to your PC over local HTTP. No Bilibili account, cookies or passwords are needed. Keep this service off public networks and do not forward the port. Stop it after watching. A single PHP worker serves one viewer at a time.

1. Extract the full project on a PC. Keep the site and console directories together. Use PHP 8 with cURL enabled and a current FFmpeg with libmp3lame. Make both commands available on PATH.
2. Open PowerShell in the project folder. Replace the sample address below with the PC's private IPv4 address. Use the same address on both devices.
3. Start the companion with these commands.

```powershell
$env:BILILITE_LAN_IP = "192.168.1.25"
php -S "$($env:BILILITE_LAN_IP):8080" -t site console/router.php
```

4. Open `http://192.168.1.25:8080/` on the console. Select TestLii, switch to Flash, open Videos and select a title. Press the large play button. Use Ctrl+C on the PC to stop the server.

The router accepts private IPv4 clients and a matching Host. Use a firewall to limit access to your own console. For a PC-only test, omit the environment variable and run `php -S 127.0.0.1:8080 -t site console/router.php`. Only the console routes and selected static assets are available. Never put the companion in htdocs.

## Video sources

- For a prepared video you have permission to serve, place a Sorenson Spark FLV with MP3 audio at `site/media/VIDEOID-PART.flv`. Create the directory if needed. An example name is `BV17WZ4YsEiX-1.flv`. The standard website can play these with Flash enabled on a compatible server. Otherwise it keeps HTML5.
- The companion can also convert an authorized local MP4 at `console/input/VIDEOID-PART.mp4`. The output is 320 × 180, 15 fps, with mono MP3 where audio is available.
- Otherwise the companion requests an available public MP4 from Bilibili. It downloads to a temporary file before conversion. Limits are 128 MiB input, 90 seconds to download and one hour of output. The service may deny the request. Use Phone QR or open the original in that case. A provider HTTP 403 prevented live conversion in the development environment.

## Building and testing

The compiled `site/Console8.swf` ships in the project. To rebuild it, install MTASC 1.14 with its Flash 8 libraries, ImageMagick and Python 3. Run `python3 console/build.py`. MTASC can be set to a compiler wrapper path. The build reuses the MidLii play art and toolbar sprites.

Play, pause and mute were checked in a Flash emulator with a local test clip. Layout and navigation were checked with console user agents and site JavaScript disabled. Physical PS3 and Wii hardware was unavailable.

## BiliLite XL and Chrome 6

Open **TestLii → Switch to BiliLite XL** or preview `xl.php`. Use the arrows, Enter, and the page buttons. **TestLii → Turn off BiliLite XL** restores the previous site layout. Switch player separately in TestLii. XL plays prepared MP4 or WebM files, public MP4 streams and eligible Flash 8 FLV videos. The official iframe fallback needs a newer browser.

For older Chrome, choose **Basic player** below the video or open `console.php?v=BV1wFZ8YBEt4&compat=1` on the companion. FFmpeg needs libvpx and libvorbis for WebM. It converts a permitted local MP4 in `console/input/` or an available public stream to 320 × 180 VP8 and Vorbis on the PC. The companion serves one viewer at a time. Seeking in converted streams can be limited. A local file for a single part would be named `BV1wFZ8YBEt4-1.mp4`. Files in this directory are available to clients on the trusted network by video ID. Do not place private material there.

The public basic player tries a prepared same-origin WebM or MP4 and then a permitted public MP4. There is no server transcoding on InfinityFree. Modern TLS, blocked CDNs and codecs can still prevent playback. `legacy.php` offers simple HTML navigation and external player links for older browsers that can reach the host. Try the private companion when TLS or the hosting challenge prevents access. Keep obsolete browsers isolated from untrusted sites.

For the Chrome 6 report, the HTML fallback and the public video's ID were checked in Chromium with a Chrome 6 user agent. A separate local video played via FFmpeg WebM in Chromium 64. The original Chrome 6 build and live playback of that specific title remain unverified.
