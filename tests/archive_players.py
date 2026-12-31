"""Offline browser smoke test. Run from project root with PHP, FFmpeg and Playwright Chromium installed."""
from pathlib import Path
import subprocess, os, tempfile
from playwright.sync_api import sync_playwright
tmp = tempfile.TemporaryDirectory()
w = Path(tmp.name)
(w/'v34').mkdir()
(w/'offline.php').write_text("<?php $GLOBALS['offline']=true;")
subprocess.run(['ffmpeg','-loglevel','error','-f','lavfi','-i','testsrc2=d=6:size=320x180:rate=12','-c:v','libvpx','-threads','2',str(w/'v34/fixture.webm')],check=True)
base='http://127.0.0.1:8587/';lan='http://127.0.0.1:8588/'
def serve(port,extra):
 return subprocess.Popen([os.environ.get('PHP','php'),'-d','auto_prepend_file='+str(w/'offline.php'),'-S','127.0.0.1:'+str(port),'-t','site']+extra,stdout=open(w/('log'+str(port)),'w'),stderr=subprocess.STDOUT)
ss=[serve(8587,[]),serve(8588,['console/router.php'])]
try:
 with sync_playwright() as p:
  b=p.chromium.launch(executable_path=os.environ.get('CHROME'),args=['--disable-gpu'])
  errors=[]
  def make(width=1280,height=800,**kwargs):
   t=b.new_page(viewport={'width':width,'height':height},**kwargs);t.set_default_timeout(6000)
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
  import json,hashlib
  builds=json.loads(Path('site/vlPlayer/skins/bili/builds.json').read_text())
  assert len(builds)==19
  t.route('**/data.php?kind=danmu*',lambda r:r.fulfill(json={'rows':[
    [0,1,16777215,'MikuFans 2009',25],[180,5,65535,'弹幕测试',25],[3200,1,16777215,'BiliLite',25]]}))
  def cookie(**kw):
   t.context.add_cookies([dict(url=base,name=k,value=v) for k,v in kw.items()])
  t.goto(settings)
  assert t.locator('#tenYear option').count()==19
  assert t.locator('#htmlYear optgroup option').count()==19
  for x in ['#htmlYear','#flashYear']:t.select_option(x,'biliMiku')
  press('Save player styles')
  assert t.input_value('#htmlYear')==t.input_value('#flashYear')=='biliMiku'
  key=t.locator('#playerYears [name=key]').input_value()
  assert t.request.post(base+'testlii.php',form=dict(pref='players',key=key,htmlYear='auto',flashYear='auto',tenYear='biliMiku',runtime='10',archiveDm='scroll')).status==400
  for layout,choice in [('miku','biliMiku'),('bili10','bili20100601')]:
   cookie(blbitview=layout,blHtmlYear='auto')
   t.goto(url);t.wait_for_selector('#biDock #dmRows button')
   assert t.is_visible('.skin-'+choice+' #biStage')
   snap(layout+'-pad')
   if layout=='miku':
    assert t.locator('#biStage').bounding_box()['height']==500
   t.set_viewport_size({'width':375,'height':812});snap(layout+'-pad-mobile')
   t.set_viewport_size({'width':1280,'height':884})
  cookie(blbitview='0')
  for choice in ['biliMiku']+list(builds):
   cookie(blHtmlYear=choice,blflash='0')
   t.goto(url)
   t.wait_for_selector('#biDock #dmRows button')
   t.click('.vlPlayScreen')
   until("document.querySelector('video').currentTime>0")
   t.wait_for_selector('.biLayer > *')
   t.click('.vlPlay')
   t.click('.biToggle');assert t.input_value('#dmMode')=='off'
   t.click('.biToggle');assert t.input_value('#dmMode')=='scroll'
   t.fill('.biCompose input','Test local');t.click('.biSend')
   assert 'Test local' in t.inner_text('#dmRows')
   t.fill('#biFilter','Test local');assert 'Test local' not in t.inner_text('#dmRows')
   t.locator('#dmRows button[data-ms="3200"]').click()
   until("document.querySelector('video').currentTime>=3.1")
   if t.is_visible('.vlExpand'):
    t.click('.vlExpand');assert not t.is_visible('#biAside');t.click('.vlExpand')
   if choice in builds:
    cookie(blflash='10',blTenYear=choice)
    r=t.request.get(base+'flash10.php?movie='+choice)
    assert r.status==200 and hashlib.sha256(r.body()).hexdigest()==builds[choice]['sha256']
   print('PASS',choice,flush=True)
  assert t.request.get(base+'flash10.php?movie=biliMiku').status==404
  cookie(blTenYear='bili20100601',blHtmlYear='classic')
  t.goto(url);t.wait_for_selector('.skin-bili20100601 #biStage')
  assert 'player=html' in t.url
  cookie(blflash='1',blFlashYear='biliMiku')
  assert 'skin=biliMiku' in t.request.get(lan+'flash.php?v=BV17WZ4YsEiX&p=1').text()
  assert not errors,errors
  b.close()
finally:
 for s in ss:s.terminate();s.wait()
 tmp.cleanup()
