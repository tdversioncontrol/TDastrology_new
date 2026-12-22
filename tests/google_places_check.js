const fs = require('fs');
const vm = require('vm');
const assert = require('assert');
class Element {
  constructor(tag) { this.tag=tag; this.dataset={}; this.listeners={}; this.children=[]; this.style={}; this.value=''; this.parentNode=null; }
  setAttribute() {} addEventListener(type, fn) { (this.listeners[type] ||= []).push(fn); }
  dispatchEvent(event) { (this.listeners[event.type] || []).forEach(fn => fn(event)); return true; }
  appendChild(child) { child.parentNode=this; this.children.push(child); return child; }
  insertBefore(child, existing) { const index=this.children.indexOf(existing); this.children.splice(index,0,child); child.parentNode=this; }
  replaceChildren() { this.children=[]; } contains(target) { return target===this || this.children.includes(target); }
}
const elements={}; const parent=new Element('div');
for (const id of ['boyaddress','boylatitude','boylongitude','girladdress','girllatitude','girllongitude']) { elements[id]=new Element('input'); parent.appendChild(elements[id]); }
const doc={getElementById:id=>elements[id],createElement:tag=>new Element(tag),addEventListener:()=>{}};
let requests=[];
class Token {}
const prediction={text:{toString:()=> 'Test city'},toPlace:()=>({formattedAddress:'Test city, Testland',location:{lat:()=>12.3,lng:()=>45.6},fetchFields:async()=>{}})};
const google={maps:{importLibrary:async()=>({AutocompleteSessionToken:Token,AutocompleteSuggestion:{fetchAutocompleteSuggestions:async request=>{requests.push(request); return {suggestions:[{placePrediction:prediction}]};}}})}};
const window={tdPlacesFields:[{id:'boyaddress',latitude:'boylatitude',longitude:'boylongitude'},{id:'girladdress',latitude:'girllatitude',longitude:'girllongitude'},{id:'missing'}]};
class Event { constructor(type, options) { this.type=type; Object.assign(this, options); } }
const context={window,document:doc,google,Event,CustomEvent:Event,console,setTimeout,clearTimeout};
vm.runInNewContext(fs.readFileSync('public/js/google-places.js','utf8'),context);
(async()=>{
 await window.initTdPlaces();
 const input=elements.boyaddress; input.value='Test'; input.dispatchEvent(new Event('input'));
 await new Promise(resolve=>setTimeout(resolve,400));
 assert.equal(requests.length,1); const list=input.parentNode.children[1]; assert.equal(list.children.length,2);
 list.children[0].dispatchEvent(new Event('click')); await new Promise(resolve=>setTimeout(resolve,0));
 assert.equal(input.value,'Test city, Testland'); assert.equal(elements.boylatitude.value,12.3); assert.equal(elements.boylongitude.value,45.6);
 assert.equal(elements.girllatitude.value,''); assert.equal(input.dataset.tdPlaceSelected,'true');
 input.value='Changed'; input.dispatchEvent(new Event('input')); assert.equal(elements.boylatitude.value,''); assert.equal(input.dataset.tdPlaceSelected,'');
 console.log('Google Places selection, coordinate isolation, and edit reset passed.');
})().catch(error=>{console.error(error);process.exitCode=1});
