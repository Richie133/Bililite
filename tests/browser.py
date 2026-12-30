"""Offline browser smoke test. Run from project root with PHP, FFmpeg and Playwright Chromium installed."""
from pathlib import Path
import subprocess, os, tempfile
from playwright.sync_api import sync_playwright
tmp = tempfile.TemporaryDirectory()
w = Path(tmp.name)
(w/'v34').mkdir()
(w/'offline.php').write_text("<?php $GLOBALS['offline']=true;")
subprocess.run(['ffmpeg','-loglevel','error','-f','lavfi','-i','testsrc2=d=6:size=320x180:rate=12','-c:v','libvpx','-threads','2',str(w/'v34/fixture.webm')],check=True)
base='http://127.0.0.1:8481/';lan='http://127.0.0.1:8482/'
def serve(port,extra):
 return subprocess.Popen([os.environ.get('PHP','php'),'-d','auto_prepend_file='+str(w/'offline.php'),'-S','127.0.0.1:'+str(port),'-t','site']+extra,stdout=open(w/('log'+str(port)),'w'),stderr=subprocess.STDOUT)
ss=[serve(8481,[]),serve(8482,['console/router.php'])]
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
   assert t.evaluate('document.documentElement.scrollWidth<=document.documentElement.clientWidth+1'),name
   print(name,t.evaluate('document.documentElement.scrollWidth'),t.evaluate('document.documentElement.clientWidth'),flush=True)
  def press(text):
   with t.expect_navigation():t.get_by_text(text,exact=True).first.click()
  import json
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
  for layout in ['2010','2009','Classic']:
   print('Testing',layout,flush=True)
   t.goto(base+'testlii.php')
   press('Switch to BitView '+layout if layout!='Classic' else 'Restore classic layout')
   if layout=='2010':snap('settings',True)
   t.goto(base);t.evaluate("localStorage.clear()");t.reload();snap(layout+'home')
   if layout=='Classic':
    icons=t.locator('.links i')
    assert icons.count()==5
    assert icons.evaluate_all('''els=>els.every((el,i)=>{
     const r=el.getBoundingClientRect(), a=el.parentNode.getBoundingClientRect();
     return r.width===20&&r.height===18&&r.x===els[0].getBoundingClientRect().x&&
      Math.abs((r.top+r.bottom)-(a.top+a.bottom))<=1&&parseInt(getComputedStyle(el).backgroundPositionY)===-18*i;
    })''')
   t.click('#trendsTab')
   assert t.get_attribute('#trendsTab','aria-pressed')=='true'
   clips=t.locator('#recommended [data-queue],#homepage-content-block-h_recommended [data-queue]')
   assert clips.count()==8
   first=clips.first.get_attribute('data-queue')
   t.click('.pickTools button')
   assert clips.first.get_attribute('data-queue')!=first
   t.click('#picksTab');assert t.get_attribute('#picksTab','aria-pressed')=='true'
   t.goto(url);snap(layout+'watch')
   assert t.evaluate("localStorage.getItem('bl34.played')")==None
   print('video',t.locator('video').count(),'errors',errors,flush=True)
   t.locator('.vlPlayScreen' if layout=='2010' else '.vlPlay').first.click()
   until("localStorage.getItem('bl34.played')!==null")
   until("document.querySelector('video').currentTime>0")
   if layout=='2010':
    t.locator('.vlPlay').click();until("document.querySelector('video').paused")
    t.locator('.vlMute').click();assert t.evaluate("document.querySelector('video').volume===0")
    t.locator('.vlExpand').click();t.locator('.vlExpand').click()
    t.locator('.vlProgressAll').click();print(t.evaluate("var v=document.querySelector('video');[v.duration,v.currentTime,v.seekable.length,document.querySelector('.vlProgress>b').style.width]"),flush=True);until("document.querySelector('video').currentTime>1")
    t.locator('#showShare').click();assert t.locator('#share').is_visible()
   t.goto(base);snap(layout+'learned')
   assert t.locator('.because').count()==1
   assert t.locator('#recommended [data-queue], #homepage-content-block-h_recommended [data-queue]').count()==8
   assert t.locator('#recommended a[href*="'+clip+'"],#homepage-content-block-h_recommended a[href*="'+clip+'"]').count()==0
   search=t.locator('input[name=q]').first;search.fill('game');t.wait_for_timeout(550);snap(layout+'sugg')
   assert not any('kind=suggest' in u for u in requests)
   assert t.locator('.suggestMenu:visible').count()
   search.press('ArrowDown');search.press('Escape');assert search.input_value()=='game'
   search.fill('崩坏');assert t.locator('.suggestMenu:visible').count()
   search.press('ArrowDown');search.press('Enter');t.wait_for_url('**view=search*')
   snap(layout+'results')
   assert t.locator('#searchRelated a').count()
   if layout=='2010':
    t.set_viewport_size({'width':375,'height':812})
    for name,uri in [('mobile',''),('mobilewatch',url),('mobileprefs',base+'?view=testlii')]:
     t.goto(uri or base);snap(name)
    t.set_viewport_size({'width':1280,'height':884})
    t.goto(base);t.locator('#theme').click();t.wait_for_timeout(350);snap('dark')
    t.locator('#theme').click();t.wait_for_timeout(350)
  t.goto(base+'?view=testlii')
  t.locator('#forgetPlayed').click();assert t.evaluate("localStorage.getItem('bl34.played')")==None
  t.locator('input[name=pause]').check();t.locator('select[name=suggest]').select_option('online')
  t.locator('input[name=words]').fill('game, salt')
  press('Save settings')
  assert t.locator('input[name=pause]').is_checked()
  t.goto(base);t.locator('input[name=q]').first.fill('star');t.wait_for_timeout(800)
  assert any('kind=suggest' in u for u in requests)
  t.goto(url);t.locator('.vlPlay').first.click();t.wait_for_timeout(700);assert not t.evaluate("localStorage.getItem('bl34.played')")
  t.goto(base+'?view=testlii');press('Restore defaults')
  assert not t.locator('input[name=pause]').is_checked()
  press('Switch to BitView 2010')
  t.locator('select[name=captions]').select_option('manual')
  t.locator('input[name=guest]').fill('Guest <b> test')
  for option in ['storyboard','lights','recent','visited','avatars','attachments','chapters','redirect','neutral','noBanner','oldFirst','shortcuts','stay']:
   t.locator('input[name='+option+']').check()
  press('Save settings')
  assert t.locator('.guestProfile').inner_text().startswith('Guest <b> test')
  t.route('**/data.php?kind=captions*',lambda r:r.fulfill(json={'label':'English','rows':[[0,5,'Test <b>'],[5,6,'Second']]}))
  t.route('**/data.php?kind=comments*',lambda r:r.fulfill(json={'rows':[{'user':'User 1','text':'0:02 https://www.bilibili.com/video/BV16io9YTEqH','likes':0}]}))
  t.route('**/data.php?kind=shots*',lambda r:r.fulfill(json={'images':['covers/'+clip+'.jpg'],'times':[0],'x':1,'y':1}))
  t.goto(url);t.locator('.vlProgressAll').hover()
  t.wait_for_selector('.seekShot:visible')
  t.locator('#ccShow').click();t.locator('#ccRead').click();t.locator('#ccList button').first.click()
  t.wait_for_selector('#curtain');assert t.locator('.ccLayer').inner_text()=='Test <b>'
  t.locator('#curtain').click(position={'x':15,'y':20});t.locator('#loadReplies').click()
  t.wait_for_selector('#replies .stamp')
  assert t.locator('#replies a').first.get_attribute('href')=='?view=watch&v='+clip
  t.goto(base);assert t.locator('.localRecent').count()==1
  t.goto(base+'?view=channel&mid=1340190821');t.goto(base+'?view=channels');assert t.locator('.localRecent').count()==1
  t.goto(base+'?view=testlii')
  key=t.locator('#labForm [name=key]').input_value()
  assert t.request.post(base+'testlii.php',form={'pref':'labs','key':key,'quality':'999'}).status==400
  assert t.request.post(base+'testlii.php',form={'pref':'labs','key':'bad','quality':'16'}).status==403
  assert t.request.post(base+'testlii.php',form={'pref':'blbitview','key':key,'value':'3'}).status==400
  print('PASS captions, recent videos and channels, comments, preferences',flush=True)
  t=make(640,480,user_agent='Mozilla/5.0 (PLAYSTATION 3 4.21)',java_script_enabled=False)
  t.goto(lan+'testlii.php');press('Switch to BitView 2010');press('Switch to Flash')
  t.goto(lan+'flash.php?v=BV17WZ4YsEiX&p=1');assert 'skin=bv10' in t.content()
  print('PASS',errors);assert not errors
  b.close()
finally:
 for s in ss:s.terminate();s.wait()
 tmp.cleanup()
