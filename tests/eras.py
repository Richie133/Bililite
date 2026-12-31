"""Archive layouts, navigation, switching, XML, search and small screens. No external requests."""
import os, tempfile, subprocess, time, xml.etree.ElementTree as ET
from pathlib import Path
from playwright.sync_api import sync_playwright
base='http://127.0.0.1:8756/'
views=('home videos videos&c=1 search&q=Minecraft channels channel&mid=1340190821 community '
       'watch&v=BV16io9YTEqH login library quicklist testlii help tags sitemap rss ranking articles news '
       'hall forum guestbook register recover series collections poll links mylist wallpapers').split()
with tempfile.TemporaryDirectory() as folder:
    w=Path(folder)
    (w/'offline.php').write_text("<?php $GLOBALS['offline']=true;")
    log=(w/'server').open('w')
    server=subprocess.Popen([os.environ.get('PHP','php'),'-d','auto_prepend_file='+str(w/'offline.php'),
                             '-S','127.0.0.1:8756','-t','site'],stdout=log,stderr=log)
    try:
        with sync_playwright() as p:
            b=p.chromium.launch(executable_path=os.environ.get('CHROME'),args=['--disable-gpu'])
            t=b.new_page()
            t.set_default_timeout(4000)
            t.route('https://**',lambda r:r.abort())
            errors=[]
            t.on('pageerror',lambda e:errors.append(str(e)))
            t.on('response',lambda r:errors.append((r.status,r.url)) if r.status>=400 else None)
            def visit(view):
                t.goto(base+'index.php?view='+view)
            def choose(value):
                visit('testlii')
                with t.expect_navigation():
                    t.locator('.layoutChoice form').filter(has=t.locator('input[name=value][value="'+value+'"]')).locator('button').click()
                assert 'saved=1' in t.url
            for layout,count in [('miku',15),('bili10',4)]:
                choose(layout)
                for width in (1160,375):
                    t.set_viewport_size(dict(width=width,height=900))
                    for v in views:
                        visit(v)
                        assert t.locator('.era .eraHead').count()==1,(layout,v)
                        if t.evaluate('document.documentElement.scrollWidth>innerWidth+1'):
                            errors.append((layout,v,width,t.evaluate('document.documentElement.scrollWidth')))
                        if v=='home':
                            assert t.locator('#recommended .item').count()==count
                            assert t.locator('.ei-xinp' if layout=='bili10' else '.ei-forum').is_visible()
                            t.locator('#trendsTab').click()
                            assert t.locator('#trendsTab').get_attribute('aria-pressed')=='true'
                            t.locator('#picksTab').click()
                        if v=='search&q=Minecraft':assert t.locator('.eraEntry').count()>0
                        if v=='watch&v=BV16io9YTEqH':
                            assert t.locator('#screen').count()==1
                            if layout=='miku':
                                t.locator('#watch-like').click()
                                assert t.locator('#watch-like').get_attribute('aria-pressed')=='true'
                                t.locator('#watch-unlike').click()
                                assert t.locator('#watch-unlike').get_attribute('aria-pressed')=='true'
                            t.locator('#eraEmbed').click()
                            assert t.locator('#embedCode').is_visible()
                    print('Checked',layout,width,errors,flush=True)
                visit('home')
                t.locator('.eraSearch input[name=q]').fill('Minecraft')
                with t.expect_navigation():t.locator('.eraSearch button').click()
                assert t.locator('.eraEntry').count()>0
                t.locator('#theme').click()
                assert t.locator('html.dark').count()
                t.locator('#theme').click()
                with t.expect_navigation():t.locator('[data-pref=blcn]').click()
                assert t.locator('html').get_attribute('lang')=='en'
                with t.expect_navigation():t.locator('[data-pref=blcn]').click()
                assert t.locator('html').get_attribute('lang')=='zh-CN'
                for c in [0,1,3,4,5]:
                    assert ET.fromstring(t.request.get(base+'rss.php?c='+str(c)).body()).findall('./channel/item')
            choose('0')
            assert not t.locator('.eraHead').count()
            b.close()
        log.flush()
        errors.extend(s for s in (w/'server').read_text().splitlines() if 'PHP Warning' in s or 'Fatal error' in s)
        assert not errors,errors[:12]
        print('PASS',len(views),'routes, both layouts')
    finally:
        server.terminate()
        server.wait()
        log.close()
