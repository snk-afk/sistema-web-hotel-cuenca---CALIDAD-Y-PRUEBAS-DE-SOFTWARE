const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const root = path.resolve(__dirname, '../..');
const dictionaries = Object.fromEntries(['en', 'fr'].map(lang => [lang,
    JSON.parse(fs.readFileSync(path.join(root, 'public/assets/i18n', lang + '.json'), 'utf8'))]));
function files(directory) {
    return fs.readdirSync(directory,{withFileTypes:true}).flatMap(entry =>
        entry.isDirectory() ? files(path.join(directory,entry.name)) : [path.join(directory,entry.name)]);
}
function runtime() {
    const storage = new Map();
    const document = {readyState:'loading', documentElement:{lang:'es'},
        addEventListener(){}, dispatchEvent(){}, querySelectorAll(){return []}};
    const context = {window:{}, document, localStorage:{setItem:(k,v)=>storage.set(k,v)},
        CustomEvent:class {}, fetch:async url=>({ok:true,json:async()=>dictionaries[url.includes('/en.')?'en':'fr']})};
    vm.runInNewContext(fs.readFileSync(path.join(root,'public/assets/js/core/i18n.js'),'utf8'),context);
    return {i18n:context.window.HotelI18n,document,storage};
}
test('dictionaries have matching keys and preserve interpolation parameters',()=>{
    assert.deepEqual(Object.keys(dictionaries.en).sort(),Object.keys(dictionaries.fr).sort());
    const tokens=s=>[...new Set(s.match(/\{\d+\}/g)||[])].sort();
    for(const dictionary of Object.values(dictionaries)) for(const [key,value] of Object.entries(dictionary)) {
        assert.ok(value.trim(),key);
        assert.deepEqual(tokens(value),tokens(key),key);
    }
    assert.equal(fs.existsSync(path.join(root,'public/assets/i18n/es.json')),false);
});
test('language, persistence, exact Spanish restoration and opaque user data',async()=>{
    const {i18n,document,storage}=runtime();
    const source='  Habitaciones  ';
    assert.equal(i18n.translate(source),source);
    for(const lang of ['en','fr']) {
        await i18n.setLanguage(lang);
        assert.equal(document.documentElement.lang,lang);
        assert.equal(storage.get('cs-hotel-language'),lang);
        assert.notEqual(i18n.translate(source),source);
        const user='Habitaciones {0} <script> Reservas';
        assert.ok(i18n.render(i18n.message('Editar huésped: {0}',[user])).endsWith(user));
        assert.equal(i18n.render(user),user);
        assert.ok(i18n.render(i18n.message('Editar huésped Habitaciones {0}')).endsWith('Habitaciones {0}'));
    }
    await i18n.setLanguage('es');
    assert.equal(i18n.translate(source),source);
    await i18n.setLanguage('invalid');
    assert.equal(i18n.language,'es');
});
test('rapid selections keep the most recent language',async()=>{
    const {i18n}=runtime();
    await Promise.all([i18n.setLanguage('fr'),i18n.setLanguage('es')]);
    assert.equal(i18n.language,'es');
});
test('PHP notification literals are covered and templates contain no transformation markers',()=>{
    const {i18n}=runtime();
    for(const file of files(path.join(root,'src')).filter(f=>f.endsWith('.php'))) {
        const source=fs.readFileSync(file,'utf8');
        for(const match of source.matchAll(/(?:'message'\s*=>|throw new \w+Exception\()\s*'([^']+)'/g)) {
            const key=i18n.parts(match[1]).key;
            for(const dictionary of Object.values(dictionaries)) assert.ok(dictionary[key],file+': '+match[1]);
        }
    }
    for(const directory of ['views','public/assets/js']) for(const file of files(path.join(root,directory))) {
        if(!/\.(php|js)$/.test(file))continue;
        assert.doesNotMatch(fs.readFileSync(file,'utf8'),/[\uE000\uE001]/,file);
    }
});
