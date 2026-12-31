// Legacy browsers may expose Flash via ActiveX only. Leave unknown runtimes alone.
(function(){
 var frames=document.getElementsByTagName('iframe'),i,need=0;
 for(i=0;i<frames.length;i++)if(frames[i].className==='flashFrame')need=/flash10\.php/.test(frames[i].src)?10:8;
 if(!need||/[?&]player=html(?:&|$)/.test(location.search))return;
 var info='',plugin=navigator.plugins&&navigator.plugins['Shockwave Flash'];
 if(plugin)info=plugin.description;
 else if(window.ActiveXObject){try{info=new ActiveXObject('ShockwaveFlash.ShockwaveFlash').GetVariable('$version');}catch(ignore){}}
 else if(!navigator.plugins)return;
 var v=String(info).match(/[0-9]+/);
 if(v&&Number(v[0])>=need)return;
 var parts=location.search.slice(1).split('&'),keep=[];
 for(i=0;i<parts.length;i++)if(parts[i]&&!/^player=/.test(parts[i]))keep.push(parts[i]);
 var query=keep.length?'?'+keep.join('&'):'';
 location.replace(location.pathname+query+(query?'&':'?')+'player=html'+location.hash);
}());
