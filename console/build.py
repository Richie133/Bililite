"""Build the Flash 8 player with MTASC 1.14, Python and ImageMagick."""
import os, struct, subprocess, tempfile, zlib
from pathlib import Path
root=Path(__file__).resolve().parents[1]
player=root/'site/vlPlayer'
assets=player/'skins/2009HD/img'
def tag(n,data):
    return struct.pack('<HI',(n<<6)|63,len(data))+data
def ui(*a): return struct.pack('<'+'H'*len(a),*a)
def bitmap(num,name,file,args,width,height):
    pixels=bytearray(subprocess.check_output(['convert',str(assets/file),*args,'-depth','8','rgba:-']))
    assert len(pixels)==width*height*4
    for i in range(0,len(pixels),4):
        r,g,b,a=pixels[i:i+4]
        pixels[i:i+4]=bytes([a,r*a//255,g*a//255,b*a//255])
    return tag(36,ui(num)+bytes([5])+ui(width,height)+zlib.compress(pixels,9))+tag(56,ui(1,num)+name.encode()+b'\0')
with tempfile.TemporaryDirectory() as tmp:
    target=Path(tmp)/'player.swf'
    subprocess.run([os.environ.get('MTASC','mtasc'),'-version','8','-main','-swf',str(target),'-header','640:400:15:000000',str(root/'console/ConsolePlayer.as')],check=True)
    data=target.read_bytes()
    assert data[3]==8
    body=zlib.decompress(data[8:]) if data[:3]==b'CWS' else data[8:]
    offset=(5+4*(body[0]>>3)+7)//8+4
    # Preserve FileAttributes as the first tag. Place a blank streaming Video on stage.
    if int.from_bytes(body[offset:offset+2],'little')>>6==69:
        offset+=6 if body[offset]&63!=63 else 10
    stage=tag(60,ui(1,0,640,360)+bytes([0,0]))+tag(26,bytes([38])+ui(1,1)+b'\x00screen\x00')
    stage+=bitmap(10,'start','play.png',['-resize','106x79!'],106,79)
    for i,(name,x,y) in enumerate([('play',0,0),('pause',30,0),('volume',90,0),('mute',120,25)]):
        stage+=bitmap(11+i,name,'buttonshd.png',['-crop',f'120x100+{x*4}+{y*4}','+repage','-resize','42x35!'],42,35)
    # BitView 2009 uses a separate set of small, embedded bitmaps.
    assets=root/'site/img'
    stage+=bitmap(20,'bvstart','bvplay.png',['-resize','106x84!'],106,84)
    stage+=bitmap(25,'bvlogo','bitlite.png',['-resize','130x50!'],130,50)
    for i,(name,x,y) in enumerate([('play',0,0),('pause',30,0),('volume',90,0),('mute',120,25)]):
        stage+=bitmap(21+i,'bv'+name,'bvbuttons.png',['-crop',f'60x50+{x*2}+{y*2}','+repage','-resize','42x35!'],42,35)
    # The 2010 source's sprite sheet is rasterized for Flash 8 and old browsers.
    assets=player/'skins/2010/img'
    for i,(name,y) in enumerate([('play',0),('pause',24),('volume',48),('mute',120)]):
        stage+=bitmap(31+i,'ten'+name,'sprites.png',['-crop',f'29x24+0+{y}','+repage','-resize','34x28!'],34,28)
    stage+=bitmap(35,'tenstart','play.png',['-resize','112x77!'],112,77)
    stage+=bitmap(36,'tenknob','sprites.png',['-crop','16x16+107+408','+repage'],16,16)
    assets=player/'skins/nico11'
    for i,(name,row,width) in enumerate([
        ('play',0,32),('pause',3,32),('back',6,24),('volume',9,17),('mute',10,17),
        ('on',11,21),('off',12,21),('repeat',15,21),('repeating',16,21),('four',17,21),
        ('wide',18,21),('full',19,21),('exit',20,21),('handle',21,6),('submit',24,50),
        ('skip',27,24),('ng',13,21)]):
        height=17 if width==17 else 21
        stage+=bitmap(40+i,'nc'+name,'panel.png',['-crop',f'{width}x{height}+0+{row*21}','+repage'],width,height)
    body=body[:offset]+stage+body[offset:]
    (root/'site/Console8.swf').write_bytes(b'CWS\x08'+struct.pack('<I',len(body)+8)+zlib.compress(body,9))
