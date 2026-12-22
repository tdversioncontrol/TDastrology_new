const fs = require('fs');
const vm = require('vm');
const assert = require('assert');
class TestEvent {
  constructor(type, options={}) { this.type=type; Object.assign(this, options); this.defaultPrevented=false; this.stopped=false; }
  preventDefault() { this.defaultPrevented=true; }
  stopPropagation() { this.stopped=true; }
}
const documentListeners={};
class Element {
  constructor(tag) { this.tag=tag; this.dataset={}; this.listeners={}; this.children=[]; this.style={}; this.value=''; this.parentNode=null; this.attributes={}; this.classList={toggle:()=>{}}; }
  setAttribute(name,value) { this.attributes[name]=String(value); } removeAttribute(name) { delete this.attributes[name]; }
  addEventListener(type,fn) { (this.listeners[type] ||= []).push(fn); }
  dispatchEvent(event) {
    event.target=this; const path=[]; for(let node=this;node;node=node.parentNode) path.push(node);
    for(const node of path) { for(const fn of node.listeners[event.type] || []) fn(event); if(event.stopped) return !event.defaultPrevented; }
    for(const fn of documentListeners[event.type] || []) fn(event);
    return !event.defaultPrevented;
  }
  click() { this.dispatchEvent(new TestEvent('click')); } scrollIntoView() {}
  appendChild(child) { child.parentNode=this; this.children.push(child); return child; }
  insertBefore(child,existing) { const i=this.children.indexOf(existing); this.children.splice(i,0,child); child.parentNode=this; }
  replaceChildren() { this.children.forEach(child=>child.parentNode=null); this.children=[]; }
  contains(target) { return target===this || this.children.some(child=>child.contains(target)); }
  querySelectorAll(selector) { return selector==='.td-place-item' ? this.children.filter(child=>child.className==='td-place-item') : []; }
}
const elements={}; const parent=new Element('div');
for(const id of ['boyaddress','boylatitude','boylongitude','girladdress','girllatitude','girllongitude']) { elements[id]=new Element('input'); parent.appendChild(elements[id]); }
const doc={getElementById:id=>elements[id],createElement:tag=>new Element(tag),addEventListener:(type,fn)=>(documentListeners[type] ||= []).push(fn)};
let requests=[];
class Token {}
function prediction(name,lat,lng) { return {text:{toString:()=>name},toPlace:()=>({formattedAddress:name+', Testland',location:{lat:()=>lat,lng:()=>lng},fetchFields:async()=>{}})}; }
const google={maps:{importLibrary:async()=>({AutocompleteSessionToken:Token,AutocompleteSuggestion:{fetchAutocompleteSuggestions:async request=>{requests.push(request); return {suggestions:[{placePrediction:prediction('First',12.3,45.6)},{placePrediction:prediction('Second',21.3,54.6)}]};}}})}};
const window={tdPlacesFields:[{id:'boyaddress',latitude:'boylatitude',longitude:'boylongitude'},{id:'girladdress',latitude:'girllatitude',longitude:'girllongitude'},{id:'missing'}]};
const context={window,document:doc,google,Event:TestEvent,CustomEvent:TestEvent,console,setTimeout,clearTimeout};
vm.runInNewContext(fs.readFileSync('public/js/google-places.js','utf8'),context);
async function suggestions(input,text) { input.value=text; input.dispatchEvent(new TestEvent('input')); await new Promise(resolve=>setTimeout(resolve,400)); return input.parentNode.children[1]; }
(async()=>{
 await window.initTdPlaces(); const input=elements.boyaddress;
 let list=await suggestions(input,'Test'); assert.equal(list.children.length,3);
 list.children[0].click(); await new Promise(resolve=>setTimeout(resolve,0));
 assert.equal(input.value,'First, Testland'); assert.equal(elements.boylatitude.value,12.3); assert.equal(elements.boylongitude.value,45.6);
 assert.equal(elements.girllatitude.value,''); assert.equal(input.dataset.tdPlaceSelected,'true');
 list=await suggestions(input,'Again'); assert.equal(input.dataset.tdPlaceSelected,''); assert.equal(elements.boylatitude.value,'');
 const down=new TestEvent('keydown',{key:'ArrowDown'}); input.dispatchEvent(down); assert(down.defaultPrevented); assert.equal(list.children[0].attributes['aria-selected'],'true');
 input.dispatchEvent(new TestEvent('keydown',{key:'ArrowDown'})); assert.equal(list.children[1].attributes['aria-selected'],'true');
 const enter=new TestEvent('keydown',{key:'Enter'}); input.dispatchEvent(enter); assert(enter.defaultPrevented); await new Promise(resolve=>setTimeout(resolve,0));
 assert.equal(input.value,'Second, Testland'); assert.equal(elements.boylatitude.value,21.3);
 list=await suggestions(input,'Third'); input.dispatchEvent(new TestEvent('keydown',{key:'ArrowUp'})); assert.equal(list.children[1].attributes['aria-selected'],'true');
 input.dispatchEvent(new TestEvent('keydown',{key:'Escape'})); assert.equal(list.style.display,'none');
 console.log('Google Places click, keyboard navigation, coordinate isolation, and reset checks passed.');
})().catch(error=>{console.error(error);process.exitCode=1});
