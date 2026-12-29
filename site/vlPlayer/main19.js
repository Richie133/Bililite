// MidLii main19.js, HTML5 only. View tracking removed, skin preloaded.
if (!window.vlpflash) var vlpflash = [];

function VLPlayer(e) {
    var lastVtoken = new Date();
    var t, n, a, o, i, l, s, r, u, c, d, f, h, p, v, g, m, y, w, C, b, k, B, S, E;
    l = this, u = 0, c = 1, S = [], n = $("<video></video>"), a = n[0], d = 'video/mp4; codecs="avc1.42E01E, mp4a.40.2"', h = e.mode ? e.mode : "html5", o = e.src ? e.src : "", (t = e.id ? e.id : $(".vlPlayer:last")).empty(), $("head").append("<style>\t\t.vlPlayer{position:relative;overflow:hidden;width:100%;height:100%}\t\t.vlPlayer.error{display:table;table-layout:fixed;background:#000;text-align:center}\t\t.vlPlayer.error>span{display:table-cell!important;vertical-align:middle;text-align:center;color:#fff;font-family:Arial;font-size:16px;width:70%}\t</style>"); this.obj = t, this.video = n, this.videoObj = a, this.mouseX = 0, this.mouseY = 0, this.initialize = function() {
        y = !0, l.autoplay && l.play(), F && F(), l.setVolume(0.65), i.changePreview(l.preview), i.setIntervals(), i.resize()
    }, this.setCookie = function(e, t) {
        var n = new Date;
        n.setFullYear(n.getFullYear() + 10), document.cookie = e + "=" + t + "; expires=" + n.toGMTString() + "; path=/"
    }, this.getCookie = function(e) {
        for (var t = e + "=", n = document.cookie.split(";"), a = 0; a < n.length; a++) {
            for (var o = n[a];
                 " " == o.charAt(0);) o = o.substring(1);
            if (0 == o.indexOf(t)) return o.substring(t.length, o.length)
        }
        return ""
    }, this.toggle = function() {
        t.hasClass("playing") ? l.pause() : l.play()
    }, this.play = function() {
        $(document).mousemove(), y && (t.hasClass("ended") && l.seek(0), t.addClass("playing started"), t.focus(), l.changeURL(o), m = a.play(),m && m.catch && m.catch(function(){ t.removeClass("playing"); if(!a.currentTime)t.removeClass("started"); }))
    }, this.pause = function() {
        $(document).mousemove(), t.removeClass("playing"), y && (void 0 !== m ? m.then(function(e) {
            a.pause()
        }).catch(function(e) {}) : a.pause())
    }, this.stop = function() {
        t.removeClass("started"), l.pause(), l.seek(0)
    }, this.changeURL = function(e) {
        if(y && a.getAttribute("src")!==e) {
            if(h === "flash")
                a.setSource(e)
            else
                n.attr("src", e)
            o = e
        }
    }, this.change = function(n) {
        y && (l.videoUrl = n.videoUrl ? n.videoUrl : null, l.duration = n.duration ? n.duration : 0, l.preview = n.preview ? n.preview : "", l.start = n.start ? n.start : 0, l.hd = !!n.hdsrc, i.changeBuffer(0), i.changeElapsed(0), i.changeDuration(l.duration), i.changePreview(l.preview), w = null, e.hdsrc = n.hdsrc ? n.hdsrc : null, e.src = n.src, l.hd && t.hasClass("hd720p") ? (t.addClass("hdsrc"), l.changeURL(n.hdsrc)) : (t.removeClass("hdsrc"), l.changeURL(n.src)), n.autoplay && l.play())
    }, this.seek = function(e) {
        w ? (e < 0 && (e = 0), e > l.duration && (e = l.duration), t.removeClass("ended"), i.changeElapsed(e), "flash" == h ? a.seek(e) : a.currentTime = e) : l.start = e
    }, this.setVolume = function(e) {
        y && (e < 0 && (e = 0), e > 1 && (e = 1), "flash" == h ? a.setVolume(e) : a.volume = e, i.changeVolume(e), t.removeClass("vol25 vol50 vol75 muted"), 0 == e ? t.addClass("muted") : e < .25 ? t.addClass("vol25") : e < .5 ? t.addClass("vol50") : e < .75 && t.addClass("vol75"))
    }, this.mute = function() {
        t.addClass("muted"), u = a.volume, l.setVolume(0)
    }, this.unmute = function() {
        t.removeClass("muted"), 0 == u && (u = 1), l.setVolume(u)
    }, this.toggleMute = function() {
        t.hasClass("muted") ? l.unmute() : l.mute()
    }, this.toggleHD = function() {
        l.hd && (E || (l.start = a.currentTime), t.toggleClass("hd720p"), t.hasClass("hd720p") ? (t.addClass("hdsrc"), l.changeURL(e.hdsrc), l.setCookie("vlphd", "1")) : (t.removeClass("hdsrc"), l.changeURL(e.src), l.setCookie("vlphd", "0")), t.hasClass("started") || l.play(), E = !0, n.css("opacity", 0))
    }, this.setRate = function(e) {
        e < .25 || e > 4 || "flash" != h && (i.rateChange && i.rateChange(e), a.playbackRate = e, c = e)
    }, this.toggleFull = function(e) {
        var n, a, o;
        t.hasClass("full") ? (n = ["exitFullscreen", "mozCancelFullScreen", "webkitExitFullscreen", "msExitFullscreen"], o = !0) : (n = ["requestFullscreen", "mozRequestFullScreen", "webkitRequestFullscreen", "msRequestFullscreen"], o = !1), a = t[0];
        for (var i = 0; i < n.length; i++)
            if (o) {
                if (n[i] in document) return !0 !== e && document[n[i]](), !0
            } else if (n[i] in a) return !0 !== e && a[n[i]](), !0;
        return !1
    }, this.changeButtonColor = function(e) {
        t.removeClass("redBt orangeBt goldBt oliveBt greenBt tealBt blueBt violetBt pinkBt magentaBt whiteBt"), t.addClass(e + "Bt")
    }, this.changeBackground = function(e) {
        t.removeClass("redBg orangeBg goldBg oliveBg greenBg tealBg blueBg violetBg pinkBg magentaBg whiteBg blackBg"), t.addClass(e + "Bg")
    }, this.changeDuration = function() {
        S = [], w = a.duration, l.duration = w, i.changeDuration(l.duration), l.start && (l.seek(l.start),l.start=0)
    }, this.playerKey = function(e) {
        var n = a.currentTime,
            o = a.volume;
        return 37 == e.keyCode ? (l.seek(n - 1), !1) : 39 == e.keyCode ? (l.seek(n + 1), !1) : 38 == e.keyCode ? (l.setVolume(o + .1), !1) : 40 == e.keyCode ? (l.setVolume(o - .1), !1) : 188 == e.keyCode ? t.hasClass("playing") ? (l.setRate(c / 2), !1) : (l.seek(n - .0333333333), !1) : 190 == e.keyCode ? t.hasClass("playing") ? (l.setRate(2 * c), !1) : (l.seek(n + .0333333333), !1) : 77 == e.keyCode ? (l.toggleMute(), !1) : 32 == e.keyCode ? (l.toggle(), !1) : 13 == e.keyCode ? (l.toggleFull(), !1) : void 0
    }, this.bufferUpdate = function() {
        var e, t = a.currentTime,
            n = a.buffered,
            o = n.length;
        if (0 != o)
            if (Math.round(n.end(0)) != Math.round(l.duration)) {
                for (var s = o - 1; s >= 0; s--)
                    if (t >= n.start(s) && t <= n.end(s)) {
                        e = n.end(s) / l.duration * 100, i.changeBuffer(e + "%");
                        break
                    }
            } else i.changeBuffer("100%")
    }, this.seeked = function() {
        n.css("opacity", ""), E = !1
    }, this.ended = function() {
        l.onended && l.onended(), t.hasClass("loop") ? (l.seek(0), l.play()) : (l.seek(l.duration), i.changeElapsed(l.duration), t.addClass("ended"), l.pause())
    }, this.error = function(e) {}, this.fullChange = function() {
        var e;
        e = ["fullscreenElement", "mozFullScreenElement", "webkitFullscreenElement", "msFullscreenElement"];
        for (var n = 0; n < e.length; n++)
            if (e[n] in document) {
                document[e[n]] ? t.addClass("full") : t.removeClass("full");
                break
            }
        t.hasClass("full") && $(document).mousemove()
    }, this.mouseMove = function(e) {
        e.pageX && (l.mouseX = e.pageX, l.mouseY = e.pageY), t.hasClass("full") && (null != s && clearTimeout(s), t.removeClass("hidemouse"), i.mouseHide && i.mouseHide(), s = setTimeout(function() {
            t.hasClass("playing") ? t.addClass("hidemouse") : t.removeClass("hidemouse"), s = null, i.mouseHide && i.mouseHide()
        }, 2e3))
    }, this.mouseDown = function(e) {
        if (t.focus(), !$(e.target).is("object")) return !1
    }, this.mouseUp = function(e) {
        $(e.target).is("object") && (n.trigger("click"), g ? (n.trigger("dblclick"), g = clearTimeout(g)) : g = setTimeout(function() {
            g = void 0
        }, 500))
    }, this.mouseDownBtn = function() {
        return t.focus(), $(this).addClass("active"), !1
    }, this.context = function(e) {
        null != f && f.remove();
        var n = e.clientX,
            o = e.clientY,
            s = -1,
            r = {
                copy: "Copy URL",
                copyT: "Copy URL at current time",
                efull: "Enter Full Screen",
                cfull: "Exit Full Screen",
                thd: "HD Quality",
                loop: "Loop",
                mute: "Mute",
                vlp: "VLPlayer 2"
            };
        (f = $('<ul class="vlPlayerMenu" tabindex="0"></ul>')).css({
            left: n,
            top: o
        });
        for (var u in r) r[u] = $('<li tabindex="-1">' + r[u] + "</li>"), f.append(r[u]);
        return f.blur(function() {
            null != f && (f.remove(), f = null)
        }), f.contextmenu(function() {
            return f.remove(), f = null, !1
        }), f.children().mouseenter(function() {
            f.trigger("mouseleave"), $(this).addClass("hover")
        }), f.mouseleave(function() {
            f.children().removeClass("hover")
        }), f.keydown(function(e) {
            var n = e.keyCode,
                a = f.children().length;
            switch (n) {
                case 27:
                    f.blur(), t.focus();
                    break;
                case 32:
                    f.children().eq(s).click();
                    break;
                case 38:
                    (--s < 0 || s >= a) && (s = a - 1), f.trigger("mouseleave"), f.children().eq(s).addClass("hover");
                    break;
                case 40:
                    (++s < 0 || s >= a) && (s = 0), f.trigger("mouseleave"), f.children().eq(s).addClass("hover")
            }
            return !1
        }), r.copy.click(function() {
            i.hiddenUrl.val(l.videoUrl), i.hiddenUrl.focus().select(), document.execCommand("copy"), i.hiddenUrl.blur(), t.focus()
        }), r.copyT.click(function() {
            var e = Math.round(a.currentTime);
            i.hiddenUrl.val(l.videoUrl + "#t=" + e), i.hiddenUrl.focus().select(), document.execCommand("copy"), i.hiddenUrl.blur(), t.focus()
        }), r.loop.click(function() {
            t.toggleClass("loop"), i.loopChange && i.loopChange(), f.blur(), t.focus()
        }), r.mute.click(function() {
            l.toggleMute(), f.blur(), t.focus()
        }), r.efull.click(function() {
            l.toggleFull(), f.blur(), t.focus()
        }), r.cfull.click(function() {
            l.toggleFull(), f.blur(), t.focus()
        }), r.thd.click(function() {
            f.blur(), t.focus(), i.toggleHD()
        }), t.hasClass("loop") && r.loop.addClass("checked"), t.hasClass("muted") && r.mute.addClass("checked"), t.hasClass("hd720p") && r.thd.addClass("checked"), l.hd || r.thd.remove(), t.hasClass("full") ? r.efull.remove() : r.cfull.remove(), l.videoUrl || (r.copy.remove(), r.copyT.remove()), f.mousedown(!1), f.animate({
            opacity: 1
        }, 250), t.append(f), n + f.width() > $(window).width() && ((n -= f.width()) < 0 && (n = 0), f.css("left", n)), o + f.height() > $(window).height() && ((o -= f.height()) < 0 && (o = 0), f.css("top", o)), f.focus(), !1
    }, C = function(){}, b = function(){}, this.hd = !!e.hdsrc, this.preview = "preview" in e ? e.preview : "", this.duration = "duration" in e ? e.duration : 0, this.start = "start" in e ? e.start : 0, this.autoplay = !!e.autoplay, this.adjust = !!e.adjust, this.videoUrl = e.videoUrl ? e.videoUrl : null, this.skinPath = e.skin, this.buttonColor = e.btcolor ? e.btcolor : "teal", this.background = e.bgcolor ? e.bgcolor : "white", this.onended = e.ended ? e.ended : null;
    var F = e.complete;
    "1" == l.getCookie("vlphd") && e.hdsrc && (t.addClass("hdsrc"), t.addClass("hd720p"), o = e.hdsrc), (function() {
        i = new VLPSkin(l, e.expand, function() {
            t.on("keydown", l.playerKey), t.on("contextmenu", l.context), t.on("mousedown", l.mouseDown), t.on("mousedown", ".vlButton", l.mouseDownBtn), n.on("playing", C), n.on("waiting pause ended", b), n.on("durationchange", l.changeDuration), n.on("progress", l.bufferUpdate), n.on("seeked", l.seeked), n.on("error", l.error), $(document).on("webkitfullscreenchange mozfullscreenchange MSFullscreenChange fullscreenchange", l.fullChange), $(document).on("keydown mousemove", l.mouseMove), $(document).on("mouseup", l.mouseUp), l.duration > 0 && (i.changeElapsed(0), i.changeDuration(l.duration)), "flash" == h ? l.initializeFlash() : l.initialize()



        })
    })();
}
