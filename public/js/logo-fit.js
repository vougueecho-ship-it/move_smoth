/**
 * Auto-scale company logos that have heavy white/transparent padding
 * so they fill their square boxes more consistently site-wide.
 */
(function () {
    var SELECTOR = [
        '.ms-rev-logo img',
        '.ms-mover-logo img',
        '.ms-find-page .logo img',
        '.mover-directory-card-logo-area img',
        '.sr-pc-logo img',
        '.sr-dc-logo img',
        '.sr-dc2-logo img',
        '.sm-pc-logo img',
        '.sm-dc-logo img',
        '.sm-mx-logo img',
        '.sm-dos-logo img',
        '.sm-gr-logo img',
        '.sm-rc-logo img',
        '.cty-sc-logo img',
        '.cty-di-logo img',
        '.cm-comp-logo img',
        '.cmp-m-logo img',
        '.cmp-dd-thumb img',
        '.ms-rf-logo img',
        '.ms-cp-mark img',
        '.listing-logo img',
        '.company-logo-img img'
    ].join(', ');

    function fitCardLogo(img) {
        if (!img || img.dataset.logoFitDone === '1') return;
        var w = img.naturalWidth;
        var h = img.naturalHeight;
        if (!w || !h) return;

        var canvas = document.createElement('canvas');
        var maxSide = 160;
        var scale = Math.min(1, maxSide / Math.max(w, h));
        var cw = Math.max(1, Math.round(w * scale));
        var ch = Math.max(1, Math.round(h * scale));
        canvas.width = cw;
        canvas.height = ch;

        var ctx = canvas.getContext('2d', { willReadFrequently: true });
        if (!ctx) return;
        ctx.drawImage(img, 0, 0, cw, ch);

        var data;
        try {
            data = ctx.getImageData(0, 0, cw, ch).data;
        } catch (e) {
            return;
        }

        var minX = cw, minY = ch, maxX = 0, maxY = 0, found = false;
        for (var y = 0; y < ch; y++) {
            for (var x = 0; x < cw; x++) {
                var i = (y * cw + x) * 4;
                var r = data[i], g = data[i + 1], b = data[i + 2], a = data[i + 3];
                var empty = a < 18 || (r > 246 && g > 246 && b > 246);
                if (!empty) {
                    found = true;
                    if (x < minX) minX = x;
                    if (y < minY) minY = y;
                    if (x > maxX) maxX = x;
                    if (y > maxY) maxY = y;
                }
            }
        }
        if (!found) return;

        var fillX = (maxX - minX + 1) / cw;
        var fillY = (maxY - minY + 1) / ch;
        var fill = Math.min(fillX, fillY);
        img.classList.remove('is-fit-sm', 'is-fit-md', 'is-fit-lg');
        if (fill < 0.42) img.classList.add('is-fit-lg');
        else if (fill < 0.68) img.classList.add('is-fit-md');
        else img.classList.add('is-fit-sm');
        img.dataset.logoFitDone = '1';
    }

    function runFit(root) {
        var scope = root && root.querySelectorAll ? root : document;
        scope.querySelectorAll(SELECTOR).forEach(function (img) {
            if (img.dataset.logoFitDone === '1') return;
            if (img.complete && img.naturalWidth) fitCardLogo(img);
            else img.addEventListener('load', function () { fitCardLogo(img); }, { once: true });
        });
    }

    window.MoveSmoothFitLogos = runFit;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { runFit(document); });
    } else {
        runFit(document);
    }

    // Re-fit when list cards are rendered dynamically (Find Movers map/list)
    var observer = new MutationObserver(function (mutations) {
        var needs = false;
        for (var i = 0; i < mutations.length; i++) {
            if (mutations[i].addedNodes && mutations[i].addedNodes.length) {
                needs = true;
                break;
            }
        }
        if (needs) runFit(document);
    });

    if (document.body) {
        observer.observe(document.body, { childList: true, subtree: true });
    } else {
        document.addEventListener('DOMContentLoaded', function () {
            observer.observe(document.body, { childList: true, subtree: true });
        });
    }
})();
