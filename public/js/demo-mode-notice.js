(function () {
    function showDemoModeNotice(message) {
        var notice = document.createElement('div');
        notice.setAttribute('role', 'alert');
        notice.style.cssText = 'position:fixed;top:16px;right:16px;z-index:2147483647;background:#e62e43;color:#fff;padding:15px 20px;border-radius:3px;box-shadow:0 4px 14px #0003;font:600 15px sans-serif;max-width:calc(100vw - 32px)';
        notice.appendChild(document.createTextNode(message));
        var close = document.createElement('button');
        close.type = 'button';
        close.setAttribute('aria-label', 'Close');
        close.textContent = ' ×';
        close.style.cssText = 'border:0;background:none;color:inherit;font-size:20px;cursor:pointer;margin-left:8px';
        close.onclick = function () { notice.remove(); };
        notice.appendChild(close);
        document.body.appendChild(notice);
        setTimeout(function () { notice.remove(); }, 5000);
    }
    window.showDemoModeNotice = showDemoModeNotice;

    var send = XMLHttpRequest.prototype.send;
    XMLHttpRequest.prototype.send = function () {
        this.addEventListener('loadend', function () {
            if (this.status !== 403) return;
            try {
                var result = this.responseType === 'json' ? this.response : JSON.parse(this.responseText);
                if (result && result.demo_mode === true) showDemoModeNotice(result.message);
            } catch (error) { /* Ignore non-JSON responses. */ }
        });
        return send.apply(this, arguments);
    };

    if (window.fetch) {
        var originalFetch = window.fetch;
        window.fetch = function () {
            return originalFetch.apply(this, arguments).then(function (response) {
                if (response.status === 403) {
                    response.clone().json().then(function (result) {
                        if (result && result.demo_mode === true) showDemoModeNotice(result.message);
                    }).catch(function () {});
                }
                return response;
            });
        };
    }
}());
