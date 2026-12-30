"""Offline browser smoke test. Run from project root with PHP, FFmpeg and Playwright Chromium installed."""
from pathlib import Path
import subprocess, os, tempfile
from playwright.sync_api import sync_playwright
tmp = tempfile.TemporaryDirectory()
w = Path(tmp.name)
(w/'v34').mkdir()
(w/'offline.php').write_text("<?php $GLOBALS['offline']=true;")
subprocess.run(['ffmpeg','-loglevel','error','-f','lavfi','-i','testsrc2=d=6:size=320x180:rate=12','-c:v','libvpx','-threads','2',str(w/'v34/fixture.webm')],check=True)
base='http://127.0.0.1:8581/';lan='http://127.0.0.1:8582/'
def serve(port,extra):
 return subprocess.Popen([os.environ.get('PHP','php'),'-d','auto_prepend_file='+str(w/'offline.php'),'-S','127.0.0.1:'+str(port),'-t','site']+extra,stdout=open(w/('log'+str(port)),'w'),stderr=subprocess.STDOUT)
ss=[serve(8581,[]),serve(8582,['console/router.php'])]
try:
 with sync_playwright() as p:
  b=p.chromium.launch(executable_path=os.environ.get('CHROME'),args=['--disable-gpu'])
  errors=[]
  def make(width=1280,height=800,**kwargs):
   t=b.new_page(viewport={'width':width,'height':height},**kwargs);t.set_default_timeout(3400)
   t.route('https://**',lambda r:r.abort())
   t.on('pageerror',lambda e:errors.append(str(e)))
   return t
  def snap(name,full=False):
   t.mouse.move(0,0);t.wait_for_timeout(130)
   if os.environ.get('BL_SNAPSHOTS'):t.screenshot(path=str(Path(os.environ['BL_SNAPSHOTS'])/(name+'.png')),full_page=full)
   assert t.evaluate('document.documentElement.scrollWidth<=document.documentElement.clientWidth+1'),name
   print(name,t.evaluate('document.documentElement.scrollWidth'),t.evaluate('document.documentElement.clientWidth'),flush=True)
  def press(text):
   with t.expect_navigation():t.get_by_text(text,exact=True).first.click()
  def until(expr):
   for tick in range(55):
    if t.evaluate(expr):return
    t.wait_for_timeout(90)
   raise Exception((expr,errors,requests[-5:]))
  clip='BV16io9YTEqH';url=base+'?view=watch&v='+clip
  t=make(1280,884)
  requests=[]
  t.on('request',lambda r:requests.append(r.url))
  t.route('**/data.php?kind=media*',lambda r:r.fulfill(json={'src':'https://local.bilivideo.com/video.webm'}))
  def stream(r):
   data=(w/'v34/fixture.webm').read_bytes();pos=int(r.request.headers.get('range','bytes=0-').split('=')[1].split('-')[0])
   r.fulfill(status=206,body=data[pos:],headers={'Content-Type':'video/webm','Content-Range':'bytes '+str(pos)+'-'+str(len(data)-1)+'/'+str(len(data)),'Accept-Ranges':'bytes','Content-Length':str(len(data)-pos)})
  t.route('https://local.bilivideo.com/**',stream)
  t.add_init_script("var can=HTMLMediaElement.prototype.canPlayType;HTMLMediaElement.prototype.canPlayType=function(type){return type==='video/mp4'?'maybe':can.call(this,type)};")
  settings=base+'?view=testlii'
  t.goto(settings);press('Switch to BitView 2010');snap('settings')
  def styles(h,f):
   t.select_option('#htmlYear',h);t.select_option('#flashYear',f)
   press('Save player styles')
   assert t.input_value('#htmlYear')==h and t.input_value('#flashYear')==f
  styles('2009','2010')
  t.goto(settings);snap('playerchoice')
  assert '2010' in t.locator('#htmlYear option').first.inner_text()
  t.goto(url);snap('watch09')
  def vote(name,up,down):
   t.click('#watch-'+name)
   assert t.locator('#watch-like').get_attribute('aria-pressed')==str(up).lower()
   assert t.locator('#watch-unlike').get_attribute('aria-pressed')==str(down).lower()
  vote('like',True,False);t.reload()
  assert t.locator('#watch-like').get_attribute('aria-pressed')=='true'
  vote('unlike',False,True);vote('unlike',False,False)
  t.click('#watch-save');t.click('#watch-save-menu .qlButton');assert t.locator('#qlWatch').inner_text().find('(1)')>=0
  t.click('#watch-save');t.click('#embedShortcut');assert t.is_visible('#embedCode')
  t.click('#embedShortcut');assert not t.is_visible('#share')
  t.click('#showShare');assert t.is_visible('#share');t.click('#showShare')
  t.click('#watch-insight-button');assert t.is_visible('#watch-actions-stats')
  t.click('#moreDescription');assert t.is_visible('#description')
  t.click('#watch-video-count');assert t.is_visible('#watch-more-from-user')
  t.goto(base);snap('home');t.click('#listView');t.reload()
  assert t.locator('#listView').get_attribute('aria-pressed')=='true'
  snap('list');t.click('#gridView')
  t.goto(settings);styles('2010','2009')
  t.goto(url);vote('like',True,False);snap('watch')
  t.set_viewport_size({'width':375,'height':812});snap('mobile')
  t.goto(settings);snap('mobileprefs')
  t.set_viewport_size({'width':1280,'height':884})
  t.click('#theme');t.wait_for_timeout(500)
  t.goto(url);snap('dark')
  t.click('#theme');t.wait_for_timeout(500)
  t.goto(settings);press('Switch to Flash')
  for layout in ['2010','2009','classic']:
   if layout=='2009':
    t.goto(settings);press('Switch to BitView 2009')
   if layout=='classic':
    t.goto(settings);press('Restore classic layout')
   for h,f in [('2010','2009'),('2009','2010'),('2010','2010'),('2009','2009'),('auto','auto')]:
    t.goto(settings);styles(h,f);t.goto(url)
    assert 'skin-'+{'2009':'bv09','2010':'bv10','classic':'classic'}[layout if h=='auto' else h] in t.locator('body').get_attribute('class').split()
    assert t.locator('#watch-headline').count()==int(layout=='2010')
    assert t.locator('#bvMasthead').count()==int(layout=='2009')
    if layout=='2009' and h=='2010' and f=='2009':
     assert t.evaluate("JSON.parse(localStorage.getItem('bl2.rates'))['"+clip+"']")==5
     t.locator('.rate').nth(1).click()
    if layout=='classic' and h=='2010' and f=='2009':snap('classic10')
    use10=h=='2010' or (h=='auto' and layout=='2010')
    t.locator('.vlPlayScreen' if use10 else '.vlPlay').first.click()
    until("document.querySelector('video').currentTime>0")
    t.goto(lan+'flash.php?v=BV17WZ4YsEiX&p=1')
    expected={'2009':'bv09','2010':'bv10','classic':'classic'}[layout if f=='auto' else f]
    assert 'skin='+expected in t.content(),(t.content()[:180],expected)
    print('PASS',layout,h,f,flush=True)
  t.goto(settings);press('Switch to BitView 2010');t.goto(url)
  assert t.locator('#watch-unlike').get_attribute('aria-pressed')=='true'
  t.goto(settings);key=t.locator('#playerYears [name=key]').input_value()
  for h,f in [('2011','auto'),('2009','other')]:
   assert t.request.post(base+'testlii.php',form={'pref':'players','key':key,'htmlYear':h,'flashYear':f}).status==400
  # 3.6. Live search has separate PHP response-shape checks.
  t.goto(base+'xl.php')
  t.click('#xlFind');assert t.evaluate('document.activeElement.id')=='term'
  t.fill('#term','farming minecraft');t.press('#term','Enter')
  t.wait_for_selector('.xl-view-default-videolist')
  assert 'Minecraft farming' in t.locator('.xl-view-default-videolist').first.inner_text()
  t.locator('.xl-view-default-videolist').first.click();t.click('.xlControls a >> nth=0')
  assert t.input_value('#term')=='farming minecraft'
  t.fill('#term','NoMatchInCatalog');t.click('.xlSearch button')
  assert t.is_visible('.xlEmpty') and t.evaluate('document.activeElement.id')=='term'
  t.fill('#term','https://www.bilibili.com/video/'+clip+'/?p=2');t.press('#term','Enter')
  assert 'p=2' in t.locator('.xlPlay').get_attribute('href')
  t.route('**/data.php?kind=danmu*',lambda r:r.fulfill(json={'rows':[[0,5,16777215,'BiliLite'],[80,1,65535,'Testing scrolling danmu'],[3200,5,16777215,'After seek']]}))
  for choice,layout in [('2010','2'),('nicoMarch','1'),('nicoJune','2'),('nicoZero','0')]:
   t.context.add_cookies([dict(url=base,name='blbitview',value=layout),dict(url=base,name='bldark',value='1')])
   t.goto(settings);styles(choice,choice)
   if choice=='nicoJune':snap('styles36')
   t.goto(url)
   assert t.locator('#watch-headline').count()==int(layout=='2')
   if layout!='0':
    assert t.locator('.bvLogo>span').first.evaluate("el=>getComputedStyle(el).filter")=='invert(1)'
    t.click('#theme');assert t.locator('.bvLogo>span').first.evaluate("el=>getComputedStyle(el).filter")=='none'
    t.click('#theme')
   if choice!='2010':assert t.locator('.vlPlayScreen').evaluate('el=>el.offsetWidth===el.parentNode.offsetWidth')
   t.click('.vlDanmu')
   assert t.input_value('#dmMode')=='scroll'
   t.click('.vlPlayScreen')
   until("document.querySelector('video').currentTime>0.65")
   assert t.locator('.vlScreen .dmLayer span').count()==2
   snap(choice+'-dm')
   if choice!='2010':
    t.click('.nicoPlayer .vlPlay')
    assert t.is_visible('#ncDock #dmPane')
    if choice!='nicoZero':
     assert t.locator('#ncStage').evaluate('e=>e.offsetWidth===976&&e.offsetHeight===504')
     assert t.locator('#screen .vlScreen').evaluate('e=>e.offsetWidth===672&&e.offsetHeight===384')
    else:
     t.click('.vlExpand');assert t.is_visible('.ncWide') and t.is_visible('#dmSlot #dmPane')
     t.click('.vlExpand');assert t.is_visible('#ncDock #dmPane')
    assert t.input_value('#ncSelect')=='scroll'
    t.click('.ncLoop');assert t.get_attribute('.ncLoop','aria-pressed')=='true'
    t.click('.ncLoop')
    t.click('.ncAspect');assert t.is_visible('.nicoPlayer.nc43')
    t.click('.ncAspect')
    t.fill('.ncCmd','ue red')
    t.fill('.ncCompose .ncText','<b>Local</b>');t.press('.ncCompose .ncText','Enter')
    assert t.locator('.ncDraft').inner_text()=='<b>Local</b>' and not t.locator('.ncDraft b').count()
    assert t.locator('.ncDraft').evaluate('el=>el.style.color')=='red'
    t.click('.nicoPlayer button.ng');t.fill('.ncFilter input','BiliLite');t.click('.applyNg')
    assert t.locator('#dmRows button').count()==2
    t.click('.vlMute');assert t.evaluate("document.querySelector('video').volume===0")
   t.select_option('#dmMode','fixed')
   t.set_viewport_size({'width':360,'height':735});snap(choice+'-narrow')
   assert t.is_visible('#dmSlot #dmPane')
   t.click('#dmRows button:last-child')
   until("document.querySelector('video').currentTime>=3.2")
   t.locator('.dmLayer span',has_text='After seek').wait_for()
   t.click('.vlDanmu');assert t.input_value('#dmMode')=='off' and not t.locator('.dmLayer span').count()
   t.set_viewport_size({'width':1280,'height':884})
   t.goto(lan+'flash.php?v=BV17WZ4YsEiX&p=1')
   assert 'skin='+('bv10' if choice=='2010' else choice) in t.content()
   assert t.is_visible('.flashOptions a')
   print('PASS danmu',choice,flush=True)
  t.context.add_cookies([dict(url=base,name='blLabs',value='%7B%22danmu%22%3A%22fixed%22%7D')])
  t.goto(url)
  t.wait_for_selector('.dmLayer span')
  t.click('#official');assert 'danmaku=1' in t.locator('#screen iframe').get_attribute('src')
  t.route('**/data.php?kind=part*',lambda r:r.fulfill(json={'cid':'12345'}))
  t.goto(url+'&p=2')
  t.wait_for_selector('#dmRows button')
  assert any('kind=danmu&cid=12345' in r for r in requests)
  assert not errors,errors
  print('PASS mixed styles, ratings, controls and form checks')
  b.close()
finally:
 for s in ss:s.terminate();s.wait()
 tmp.cleanup()
