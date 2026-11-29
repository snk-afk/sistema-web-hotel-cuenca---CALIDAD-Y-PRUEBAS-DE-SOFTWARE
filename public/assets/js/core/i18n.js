/* internacionalización local de presentación; el español permanece como fuente */
(function () {
    'use strict';
    const STORAGE_KEY = 'cs-hotel-language';
    const supported = ['es', 'en', 'fr'];
    const messages = new WeakMap();
    const attributes = new WeakMap();
    const dictionaries = {};
    const marker = Symbol('interface-message');
    let language = 'es';
    let request = 0;
    let observer;

    function parts(source) {
        const normalized = String(source).replace(/\s+/g, ' ').trim();
        const match = normalized.match(/^([^\p{L}\p{N}{]*)(.*?)([\s:.*()#%!?…−+—-]*)$/u);
        return { prefix: match[1], key: match[2].toLocaleLowerCase('es'), suffix: match[3], core: match[2] };
    }

    function message(source, values = []) {
        if (source?.[marker]) return source;
        return { [marker]: true, source: String(source), values };
    }

    function translate(source) {
        if (language === 'es') return String(source);
        if (String(source).endsWith(' - CS-Hotel')) return translate(String(source).slice(0, -11)) + ' - CS-Hotel';
        const p = parts(source);
        let translated = dictionaries[language]?.[p.key];
        // los mensajes creados por php o javascript heredado pueden incluir parámetros
        // compara una plantilla completa y mantiene opacos los valores capturados
        if (translated === undefined) {
            for (const [key, value] of Object.entries(dictionaries[language] || {})) {
                if (!/\{\d+\}/.test(key)) continue;
                const indexes = [];
                const expression = key.split(/(\{\d+\})/).map(part => {
                    if (/^\{\d+\}$/.test(part)) { indexes.push(part); return '(.+?)'; }
                    return part.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                }).join('');
                const match = p.core.match(new RegExp(`^${expression}$`, 'iu'));
                if (match) {
                    translated = value.replace(/\{\d+\}/g, token => match[indexes.indexOf(token) + 1] ?? token);
                    break;
                }
            }
        }
        if (translated === undefined) return String(source);
        const core = p.core === p.core.toUpperCase() && /\p{L}/u.test(p.core)
            ? translated.toUpperCase() : translated;
        const leading = String(source).match(/^\s*/)[0];
        const trailing = String(source).match(/\s*$/)[0];
        return leading + p.prefix.replace(/[¿¡]/g, '') + core + p.suffix + trailing;
    }

    function render(value) {
        if (!value?.[marker]) return String(value ?? '');
        return translate(value.source).replace(/\{(\d+)\}/g, (token, index) =>
            index < value.values.length ? render(value.values[index]) : token);
    }

    function setText(element, value) {
        if (value?.[marker]) {
            messages.set(element, value);
            element.setAttribute('data-i18n', '');
        } else {
            messages.delete(element);
            element.removeAttribute('data-i18n');
        }
        const text = render(value);
        if (element.textContent !== text) element.textContent = text;
        return text;
    }

    function applyElement(element) {
        if (element.closest('[translate="no"], script, style, textarea, [contenteditable="true"]')) return;
        if (element.hasAttribute('data-i18n')) {
            if (element.children.length) {
                messages.delete(element);
                element.removeAttribute('data-i18n');
                return;
            }
            // las marcas pertenecen a nodos hoja y no reemplazan controles ni datos del usuario
            let value = messages.get(element);
            if (!value) {
                // An option without an explicit value submits its original text.
                if (element.tagName === 'OPTION' && !element.hasAttribute('value')) {
                    element.setAttribute('value', element.textContent);
                }
                value = message(element.textContent); messages.set(element, value);
            }
            const text = render(value);
            if (element.textContent !== text) element.textContent = text;
        }
        const names = (element.getAttribute('data-i18n-attrs') || '').split(' ').filter(Boolean);
        if (names.length) {
            let saved = attributes.get(element);
            if (!saved) { saved = {}; attributes.set(element, saved); }
            names.forEach(name => {
                const current = element.getAttribute(name);
                if (current === null) return;
                if (!saved[name] || current !== saved[name].rendered) saved[name] = { source: current };
                const text = translate(saved[name].source);
                saved[name].rendered = text;
                if (current !== text) element.setAttribute(name, text);
            });
        }
    }

    function sourceText(element) {
        const saved = messages.get(element);
        if (saved) return saved.source;
        return Array.from(element.childNodes).map(node => node.nodeType === 3 ? node.textContent : sourceText(node)).join('');
    }

    function apply(scope = document) {
        if (scope.nodeType === 1) applyElement(scope);
        scope.querySelectorAll?.('[data-i18n], [data-i18n-attrs]').forEach(applyElement);
    }

    async function setLanguage(next) {
        if (!supported.includes(next)) next = 'es';
        const currentRequest = ++request;
        if (next !== 'es' && !dictionaries[next]) {
            const response = await fetch(`/assets/i18n/${next}.json`, { credentials: 'same-origin' });
            if (!response.ok) throw new Error('Language dictionary unavailable');
            const data = await response.json();
            if (!data || typeof data !== 'object' || Object.values(data).some(v => typeof v !== 'string')) {
                throw new Error('Invalid language dictionary');
            }
            dictionaries[next] = data;
        }
        if (currentRequest !== request) return;
        language = next;
        document.documentElement.lang = next;
        try { localStorage.setItem(STORAGE_KEY, next); } catch { /* el almacenamiento es opcional */ }
        apply();
        document.dispatchEvent(new CustomEvent('hotel:languagechange', { detail: { language: next } }));
    }

    function start() {
        apply();
        observer = new MutationObserver(records => {
            const scopes = new Set();
            records.forEach(record => {
                if (record.type === 'attributes') scopes.add(record.target);
                else if (record.type === 'characterData') scopes.add(record.target.parentElement);
                else {
                    scopes.add(record.target);
                    record.addedNodes.forEach(node => { if (node.nodeType === 1) scopes.add(node); });
                }
            });
            scopes.forEach(scope => { if (scope?.isConnected) apply(scope); });
        });
        observer.observe(document.documentElement, {
            childList: true, subtree: true, characterData: true, attributes: true,
            attributeFilter: ['placeholder', 'title', 'aria-label']
        });
        let saved = 'es';
        try { saved = localStorage.getItem(STORAGE_KEY) || 'es'; } catch { /* usa español por defecto */ }
        setLanguage(saved).catch(() => {
            document.dispatchEvent(new CustomEvent('hotel:languageerror'));
        });
    }

    window.HotelI18n = { message, setText, render, translate, setLanguage, apply, parts, sourceText,
        get language() { return language; } };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
}());
